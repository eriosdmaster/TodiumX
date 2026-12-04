<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks\script;

use FFI;
use pocketmine\Server;
use pocketmine\behaviorpacks\script\api\GameplayApi;
use pocketmine\behaviorpacks\script\api\ScriptApiDispatcher;
use pocketmine\utils\Filesystem;
use Symfony\Component\Filesystem\Path;
use function class_exists;
use function count;
use function extension_loaded;
use function file_exists;
use function file_put_contents;
use function getenv;
use function is_dir;
use function is_string;
use function json_encode;
use function microtime;
use function mkdir;
use function preg_replace_callback;
use function strlen;
use function str_ends_with;
use function substr;
use function sys_get_temp_dir;
use function uniqid;
use const JSON_THROW_ON_ERROR;

/**
 * Behavior pack script runtime backed by QuickJS.
 *
 * QuickJS is embedded in the server process through PHP FFI — no external interpreter or child process. Each
 * script pack is extracted to a temporary directory and its entry point is evaluated as an ES module, so
 * `import` statements (both relative imports between the pack's own files and `@minecraft/*` modules) work.
 *
 * `@minecraft/*` imports are rewritten to bundled shim modules (see shims/): `system.run`/`runTimeout`/
 * `runInterval`/`clearRun` are driven by the server tick, `console.log` and friends are routed to the server
 * logger, and gameplay APIs throw informative errors until they are implemented.
 *
 * The library is loaded from (in order): the `TODIUMX_QUICKJS_LIB` environment variable,
 * `bin/quickjs/lib/libquickjs.so` inside the server directory, then the system loader. See
 * {@link self::locateLibrary()} and bin/quickjs/README.md.
 */
final class QuickJsScriptRuntime implements ScriptRuntime{
	private const EVAL_GLOBAL = 0;
	private const EVAL_MODULE = 1;

	/** JS_TAG_EXCEPTION in quickjs.h */
	private const JS_TAG_EXCEPTION = 6;

	/** Hard cap on script memory, to keep a runaway pack from exhausting the server. */
	private const MEMORY_LIMIT_BYTES = 256 * 1024 * 1024;
	/** Maximum stack for script execution. */
	private const STACK_LIMIT_BYTES = 1024 * 1024;
	/** Deadline applied to each evaluation / tick, in seconds. */
	private const EXECUTION_TIMEOUT_SECONDS = 10.0;
	/** Maximum promise jobs executed per tick. */
	private const MAX_JOBS_PER_TICK = 512;

	private const CDEF = <<<'C'
		typedef union JSValueUnion { int32_t int32; double float64; void *ptr; } JSValueUnion;
		typedef struct JSValue { JSValueUnion u; int64_t tag; } JSValue;
		typedef struct JSValue JSValueConst;
		typedef struct JSRuntime JSRuntime;
		typedef struct JSContext JSContext;
		typedef struct JSModuleDef JSModuleDef;
		typedef JSModuleDef *(*JSModuleLoaderFunc)(JSContext *ctx, const char *module_name, void *opaque);
		typedef char *(*JSModuleNormalizeFunc)(JSContext *ctx, const char *module_base_name, const char *module_name, void *opaque);
		typedef int (*JSInterruptHandler)(JSRuntime *rt, void *opaque);
		JSRuntime *JS_NewRuntime(void);
		void JS_FreeRuntime(JSRuntime *rt);
		void JS_RunGC(JSRuntime *rt);
		JSContext *JS_NewContext(JSRuntime *rt);
		void JS_FreeContext(JSContext *ctx);
		void JS_SetMemoryLimit(JSRuntime *rt, size_t limit);
		void JS_SetMaxStackSize(JSContext *ctx, size_t stack_size);
		void JS_SetInterruptHandler(JSRuntime *rt, JSInterruptHandler cb, void *opaque);
		typedef JSValue (*JSCFunctionData)(JSContext *ctx, JSValueConst this_val, int argc, JSValueConst *argv, int magic, JSValue *func_data);
		JSValue JS_Eval(JSContext *ctx, const char *input, size_t input_len, const char *filename, int eval_flags);
		JSValue JS_GetException(JSContext *ctx);
		JSValue JS_NewCFunctionData(JSContext *ctx, JSCFunctionData fn, const char *name, int length, int data_len, JSValueConst *data);
		JSValue JS_NewStringLen(JSContext *ctx, const char *buf, size_t len);
		JSValue JS_SetPropertyStr(JSContext *ctx, JSValue this_obj, const char *prop, JSValue val);
		JSValue JS_GetGlobalObject(JSContext *ctx);
		JSValue JS_GetPropertyStr(JSContext *ctx, JSValue this_obj, const char *prop);
		JSValue JS_GetPropertyUint32(JSContext *ctx, JSValue this_obj, uint32_t idx);
		void todiumx_free_value(JSContext *ctx, JSValue v);
		int todiumx_is_exception(JSValue v);
		const char *JS_ToCStringLen2(JSContext *ctx, size_t *plen, JSValue val, int cesu8);
		int JS_ToInt32(JSContext *ctx, int32_t *pres, JSValue val);
		void JS_SetModuleLoaderFunc(JSRuntime *rt, JSModuleNormalizeFunc module_normalize, JSModuleLoaderFunc module_loader, void *opaque);
		JSModuleDef *js_module_loader(JSContext *ctx, const char *module_name, void *opaque);
		int JS_ExecutePendingJob(JSRuntime *rt, JSContext **pctx);
		int JS_PromiseState(JSContext *ctx, JSValue promise);
		JSValue JS_PromiseResult(JSContext *ctx, JSValue promise);
	C;

	private ?FFI $ffi = null;

	/** @var \FFI\CData|resource|null JSRuntime* */
	private $runtime = null;
	/** @var \FFI\CData|resource|null JSContext* */
	private $context = null;

	private ?\Closure $moduleLoaderClosure = null;
	private ?\Closure $interruptHandlerClosure = null;
	private ?\Closure $bridgeClosure = null;
	private ?\Closure $bridgeFnPtrHolder = null;

	private ScriptApiDispatcher $dispatcher;

	private float $deadline = 0.0;
	private bool $timedOut = false;

	private ?string $libPath = null;
	private ?string $tempDir = null;
	private ?string $shimsDir = null;

	private bool $booted = false;

	private function __construct(
		string $libPath,
		private readonly \Logger $logger,
		private readonly ?Server $server = null
	){
		$this->libPath = $libPath;
		$this->dispatcher = new ScriptApiDispatcher($this->server);
		GameplayApi::register($this->dispatcher, $this->server);
	}

	/**
	 * Creates a runtime bound to an explicit libquickjs path.
	 *
	 * @throws \RuntimeException if the library cannot be loaded
	 */
	public static function create(string $libPath, \Logger $logger, ?Server $server = null) : self{
		return new self($libPath, $logger, $server);
	}

	/**
	 * Returns the runtime if QuickJS can be used, or null (with a debug log) if the FFI extension or the
	 * library is unavailable.
	 */
	public static function createIfAvailable(\Logger $logger, ?Server $server = null) : ?self{
		if(!extension_loaded("ffi") || !class_exists(\FFI::class)){
			$logger->debug("QuickJS script runtime unavailable: the ffi extension is not loaded");
			return null;
		}
		$lib = self::locateLibrary();
		if($lib === null){
			$logger->warning("QuickJS script runtime unavailable: libquickjs was not found. Build it with tools/build-quickjs.sh or set TODIUMX_QUICKJS_LIB.");
			return null;
		}
		try{
			return new self($lib, $logger, $server);
		}catch(\Throwable $e){
			$logger->warning("QuickJS script runtime could not be loaded from $lib: " . $e->getMessage());
			return null;
		}
	}

	/**
	 * Locates libquickjs, preferring the bundled build.
	 */
	public static function locateLibrary() : ?string{
		$env = getenv("TODIUMX_QUICKJS_LIB");
		if(is_string($env) && $env !== "" && file_exists($env)){
			return $env;
		}
		$bundled = Path::join(\pocketmine\PATH, "bin", "quickjs", "lib", "libquickjs.so");
		if(file_exists($bundled)){
			return $bundled;
		}
		if(extension_loaded("ffi")){
			//let the system loader resolve a distro-provided libquickjs
			try{
				FFI::cdef("int todiumx_is_exception(int v);", "libquickjs.so");
				return "libquickjs.so";
			}catch(\Throwable){
				return null;
			}
		}
		return null;
	}

	public function getName() : string{
		return "quickjs";
	}

	public function getLibraryPath() : ?string{
		return $this->libPath;
	}

	public function getDispatcher() : ScriptApiDispatcher{
		return $this->dispatcher;
	}

	/**
	 * Emits a gameplay event to subscribed script handlers (world.afterEvents.* / world.beforeEvents.*).
	 *
	 * @param array<string, mixed> $payload JSON-encodable payload; live objects as HandleRef wire markers
	 */
	public function emitEvent(string $eventName, array $payload) : void{
		if(!$this->booted){
			return;
		}
		try{
			$payloadJson = json_encode($payload, JSON_THROW_ON_ERROR);
			$this->evalSource(
				"__todiumx_emit_event(" . json_encode($eventName) . ", " . json_encode($payloadJson) . ");",
				"todiumx://event-" . $eventName . ".js",
				self::EVAL_GLOBAL
			);
			$this->drainJobs();
			$this->flushLogs();
		}catch(\Throwable $e){
			$this->logger->error("Script event handler for $eventName failed: " . $e->getMessage());
		}
	}

	/**
	 * Prepares the engine on first use: FFI bindings, runtime/context creation, module loader and bootstrap.
	 *
	 * @throws \RuntimeException
	 */
	private function boot() : void{
		if($this->booted){
			return;
		}

		$this->tempDir = sys_get_temp_dir() . "/todiumx_qjs_" . uniqid("", true);
		$this->shimsDir = $this->tempDir . "/shims";
		if(!@mkdir($this->tempDir, 0777, true) || !@mkdir($this->shimsDir, 0777, true)){
			throw new \RuntimeException("Could not create QuickJS working directory " . $this->tempDir);
		}
		$this->writeShims();

		try{
			$this->ffi = FFI::cdef(self::CDEF, $this->libPath);
		}catch(\Throwable $e){
			throw new \RuntimeException("Could not bind QuickJS from " . $this->libPath . ": " . $e->getMessage(), 0, $e);
		}

		$this->runtime = $this->ffi->JS_NewRuntime();
		if($this->runtime === null){
			throw new \RuntimeException("JS_NewRuntime() failed");
		}
		$this->ffi->JS_SetMemoryLimit($this->runtime, self::MEMORY_LIMIT_BYTES);
		$this->context = $this->ffi->JS_NewContext($this->runtime);
		if($this->context === null){
			$this->ffi->JS_FreeRuntime($this->runtime);
			$this->runtime = null;
			throw new \RuntimeException("JS_NewContext() failed");
		}
		$this->ffi->JS_SetMaxStackSize($this->context, self::STACK_LIMIT_BYTES);

		$this->interruptHandlerClosure = function(){
			if(microtime(true) >= $this->deadline){
				$this->timedOut = true;
				return 1;
			}
			return 0;
		};
		$this->ffi->JS_SetInterruptHandler($this->runtime, $this->interruptHandlerClosure, null);

		$this->moduleLoaderClosure = function($ctx, string $moduleName, $opaque){
			$this->logger->debug("QuickJS loading module: $moduleName");
			return $this->ffi->js_module_loader($ctx, $moduleName, $opaque);
		};
		$this->ffi->JS_SetModuleLoaderFunc($this->runtime, null, $this->moduleLoaderClosure, null);

		$this->installBridge();

		$this->evalSource($this->readShim("_bootstrap.js"), "todiumx://bootstrap.js", self::EVAL_GLOBAL);
		$this->flushLogs();

		$this->booted = true;
	}

	private function readShim(string $name) : string{
		$path = Path::join(__DIR__, "shims", $name);
		$contents = @file_get_contents($path);
		if($contents === false){
			throw new \RuntimeException("Missing QuickJS shim $name");
		}
		return $contents;
	}

	/**
	 * Writes the bundled shim modules to the temporary directory so the file-based module loader can serve them.
	 */
	private function writeShims() : void{
		$shimsPath = Path::join(__DIR__, "shims");
		$files = @scandir($shimsPath, SCANDIR_SORT_ASCENDING);
		if($files === false){
			throw new \RuntimeException("QuickJS shims directory is missing");
		}
		foreach($files as $file){
			if($file === "." || $file === ".." || !str_ends_with($file, ".js")){
				continue;
			}
			$contents = @file_get_contents(Path::join($shimsPath, $file));
			if($contents === false){
				throw new \RuntimeException("Could not read QuickJS shim $file");
			}
			Filesystem::safeFilePutContents(Path::join($this->shimsDir, $file), $contents);
		}

		//the generated @minecraft/server module (from the official TypeScript definitions) replaces any
		//hand-written shim for that module
		$generatedPath = Path::join(__DIR__, "generated", "minecraft-server.js");
		$generated = @file_get_contents($generatedPath);
		if($generated !== false){
			Filesystem::safeFilePutContents(Path::join($this->shimsDir, "minecraft-server.js"), $generated);
		}else{
			$this->logger->warning("Generated @minecraft/server shim is missing ($generatedPath); run tools/generate-script-shim.php");
		}
	}

	/**
	 * Registers the native __todiumx_bridge function: (handle, path, argsJson) => resultJson, dispatched
	 * synchronously into PHP. This single function serves the entire generated API surface.
	 *
	 * @throws \RuntimeException
	 */
	private function installBridge() : void{
		$bridge = function($ctx, $thisVal, int $argc, $argv, int $magic, $funcData){
			$handle = $this->ffi->JS_ToCStringLen2($ctx, null, $argv[0], 0) ?? "";
			$path = $this->ffi->JS_ToCStringLen2($ctx, null, $argv[1], 0) ?? "";
			$argsJson = $this->ffi->JS_ToCStringLen2($ctx, null, $argv[2], 0) ?? "[]";
			$selfJson = $argc > 3 ? ($this->ffi->JS_ToCStringLen2($ctx, null, $argv[3], 0) ?? null) : null;
			try{
				$result = $this->dispatcher->dispatch($handle, $path, $argsJson, $selfJson);
				$json = json_encode(ScriptApiDispatcher::serialize($result), JSON_THROW_ON_ERROR);
			}catch(\Throwable $e){
				$json = json_encode(["__todiumx_error" => $e->getMessage()]);
			}
			return $this->ffi->JS_NewStringLen($ctx, $json, strlen($json));
		};
		$this->bridgeClosure = $bridge;
		//the closure is assigned onto a C function pointer; keeping the holder alive keeps the trampoline valid
		$fnPtr = $this->ffi->new("JSCFunctionData");
		$fnPtr = $bridge;
		$this->bridgeFnPtrHolder = $fnPtr;

		$fnVal = $this->ffi->JS_NewCFunctionData($this->context, $fnPtr, "__todiumx_bridge", 4, 0, null);
		$global = $this->ffi->JS_GetGlobalObject($this->context);
		try{
			$this->ffi->JS_SetPropertyStr($this->context, $global, "__todiumx_bridge", $fnVal);
		}finally{
			$this->ffi->todiumx_free_value($this->context, $global);
		}
	}

	public function load(ScriptPack $pack) : void{
		$this->boot();

		$entryPath = $this->extractPackScripts($pack);

		$source = @file_get_contents($entryPath);
		if($source === false){
			throw new \RuntimeException("Could not read extracted script entry $entryPath");
		}
		$source = $this->rewriteModuleSpecifiers($source);

		$this->evalModule($source, $entryPath);
		$this->flushLogs();
	}

	/**
	 * Extracts the pack's script files to the working directory and returns the absolute path of the entry point.
	 *
	 * @throws \RuntimeException
	 */
	private function extractPackScripts(ScriptPack $pack) : string{
		$content = $pack->getPack()->getContent();
		$scripts = $content->getFiles("scripts");
		if(count($scripts) === 0){
			throw new \RuntimeException("Pack \"" . $pack->getPack()->getPackName() . "\" declares a script module but has no scripts/ directory");
		}

		$entryRelative = $pack->getEntryPath();
		$found = false;
		foreach($scripts as $relative){
			if(!str_starts_with($relative, "scripts/")){
				continue;
			}
			$target = Path::join($this->tempDir, $relative);
			$dir = Path::getDirectory($target);
			if(!is_dir($dir) && !@mkdir($dir, 0777, true) && !is_dir($dir)){
				throw new \RuntimeException("Could not create script directory $dir");
			}
			Filesystem::safeFilePutContents($target, $content->readFile($relative));
			if($relative === $entryRelative){
				$found = true;
			}
		}

		if(!$found){
			throw new \RuntimeException("Script entry \"$entryRelative\" was not found among the pack's script files");
		}
		return Path::join($this->tempDir, $entryRelative);
	}

	/**
	 * Rewrites `@minecraft/*` module specifiers to the bundled shim files, preserving anything else.
	 */
	private function rewriteModuleSpecifiers(string $source) : string{
		return preg_replace_callback(
			'/([\'"])(@minecraft\/[^\'"]*)\1/',
			function(array $matches) : string{
				$specifier = $matches[2];
				$shimPath = $this->shimPathFor($specifier);
				return $shimPath === null ? $matches[0] : '"' . $shimPath . '"';
			},
			$source
		) ?? $source;
	}

	private function shimPathFor(string $specifier) : ?string{
		$rest = substr($specifier, strlen("@minecraft/"));
		$base = explode("/", $rest)[0];
		$base = explode("@", $base)[0]; //versioned specifiers like @minecraft/server@1.9.0
		$candidate = Path::join($this->shimsDir, "minecraft-" . $base . ".js");
		return file_exists($candidate) ? $candidate : null;
	}

	public function tick(int $currentTick) : void{
		if(!$this->booted){
			return;
		}
		//runs system.run/runInterval/runTimeout callbacks that are due
		$this->evalSource(
			"typeof __todiumx_system_pump === \"function\" && __todiumx_system_pump();",
			"todiumx://tick.js",
			self::EVAL_GLOBAL
		);
		$this->drainJobs();
		$this->flushLogs();
	}

	/**
	 * Runs pending promise jobs (microtasks), e.g. .then() callbacks scheduled by pack scripts.
	 * Bounded so a script scheduling itself forever cannot stall the server.
	 */
	private function drainJobs() : void{
		for($i = 0; $i < self::MAX_JOBS_PER_TICK; ++$i){
			$ctxOut = $this->ffi->new("JSContext *");
			$executed = $this->ffi->JS_ExecutePendingJob($this->runtime, FFI::addr($ctxOut));
			if($executed <= 0){
				if($executed < 0){
					$this->logger->error("[behavior pack script] job error: " . $this->describeException());
				}
				break;
			}
		}
	}

	public function close() : void{
		if($this->runtime !== null && $this->ffi !== null){
			//break reference cycles (module namespaces, closures) before freeing, like qjs.c does
			$this->ffi->JS_RunGC($this->runtime);
		}
		if($this->context !== null && $this->ffi !== null){
			$this->ffi->JS_FreeContext($this->context);
			$this->context = null;
		}
		if($this->runtime !== null && $this->ffi !== null){
			$this->ffi->JS_FreeRuntime($this->runtime);
			$this->runtime = null;
		}
		$this->ffi = null;
		$this->booted = false;
		$this->moduleLoaderClosure = null;
		$this->interruptHandlerClosure = null;
		$this->bridgeClosure = null;
		$this->bridgeFnPtrHolder = null;

		if($this->tempDir !== null && is_dir($this->tempDir)){
			try{
				Filesystem::recursiveUnlink($this->tempDir);
			}catch(\Throwable){
				//best effort cleanup
			}
			$this->tempDir = null;
			$this->shimsDir = null;
		}
	}

	/**
	 * Evaluates source code and returns the owned result value. The caller is responsible for freeing it.
	 */
	private function evalRaw(string $source, string $filename, int $evalFlags) : \FFI\CData|int{
		$this->deadline = microtime(true) + self::EXECUTION_TIMEOUT_SECONDS;
		$this->timedOut = false;

		return $this->ffi->JS_Eval($this->context, $source, strlen($source), $filename, $evalFlags);
	}

	/**
	 * Evaluates source code and converts script errors into PHP exceptions.
	 *
	 * @throws \RuntimeException
	 */
	private function evalSource(string $source, string $filename, int $evalFlags) : void{
		$result = $this->evalRaw($source, $filename, $evalFlags);
		try{
			if($this->ffi->todiumx_is_exception($result) === 1){
				if($this->timedOut){
					throw new \RuntimeException("Script timed out after " . (int) self::EXECUTION_TIMEOUT_SECONDS . "s in $filename");
				}
				throw new \RuntimeException("Script error in $filename: " . $this->describeException());
			}
		}finally{
			$this->ffi->todiumx_free_value($this->context, $result);
		}
	}

	/**
	 * Evaluates a script pack entry as an ES module.
	 *
	 * ES module top-level errors are reported through the module's evaluation promise (per the ES spec) instead of
	 * being thrown out of JS_Eval, so the promise state is checked explicitly.
	 *
	 * @throws \RuntimeException
	 */
	private function evalModule(string $source, string $filename) : void{
		$result = $this->evalRaw($source, $filename, self::EVAL_MODULE);
		try{
			if($this->ffi->todiumx_is_exception($result) === 1){
				if($this->timedOut){
					throw new \RuntimeException("Script timed out after " . (int) self::EXECUTION_TIMEOUT_SECONDS . "s in $filename");
				}
				throw new \RuntimeException("Script error in $filename: " . $this->describeException());
			}
			if($result->tag === -1){ //object: the module evaluation promise
				$state = $this->ffi->JS_PromiseState($this->context, $result);
				if($state === 2){ //rejected
					$error = $this->ffi->JS_PromiseResult($this->context, $result);
					try{
						throw new \RuntimeException("Script error in $filename: " . $this->describeErrorValue($error));
					}finally{
						$this->ffi->todiumx_free_value($this->context, $error);
					}
				}
			}
		}finally{
			$this->ffi->todiumx_free_value($this->context, $result);
		}
	}

	/**
	 * Renders the pending QuickJS exception (message + stack) as a PHP string and clears it.
	 */
	private function describeException() : string{
		$exception = $this->ffi->JS_GetException($this->context);
		try{
			if($exception->tag === 3){ //undefined
				return "unknown error";
			}
			return $this->describeErrorValue($exception);
		}finally{
			$this->ffi->todiumx_free_value($this->context, $exception);
		}
	}

	/**
	 * Renders an error value (message + stack) as a PHP string.
	 */
	private function describeErrorValue(\FFI\CData $value) : string{
		$message = $this->valueToString($value);
		if($value->tag === -1){ //object
			$stackValue = $this->ffi->JS_GetPropertyStr($this->context, $value, "stack");
			$stack = null;
			try{
				if($this->ffi->todiumx_is_exception($stackValue) === 0 && $stackValue->tag === -5){
					$stack = $this->valueToString($stackValue);
				}
			}finally{
				$this->ffi->todiumx_free_value($this->context, $stackValue);
			}
			if($stack !== null && $stack !== $message){
				$message .= "\n" . $stack;
			}
		}
		return $message;
	}

	private function valueToString(\FFI\CData $value) : string{
		if($value->tag === 3){
			return "undefined";
		}
		if($value->tag === 2){
			return "null";
		}
		$result = $this->ffi->JS_ToCStringLen2($this->context, null, $value, 0);
		return $result ?? "(unprintable value)";
	}

	/**
	 * Drains the console log buffer written by the bootstrap shim into the server logger.
	 */
	private function flushLogs() : void{
		$global = $this->ffi->JS_GetGlobalObject($this->context);
		$buffer = $this->ffi->JS_GetPropertyStr($this->context, $global, "__todiumx_logs");
		try{
			if($this->ffi->todiumx_is_exception($buffer) !== 0 || $buffer->tag !== -1){
				return;
			}
			$length = 0;
			$lengthValue = $this->ffi->JS_GetPropertyStr($this->context, $buffer, "length");
			try{
				if($this->ffi->todiumx_is_exception($lengthValue) === 0){
					$out = $this->ffi->new("int32_t");
					$this->ffi->JS_ToInt32($this->context, FFI::addr($out), $lengthValue);
					$length = $out->cdata;
				}
			}finally{
				$this->ffi->todiumx_free_value($this->context, $lengthValue);
			}

			for($i = 0; $i < $length; ++$i){
				$entry = $this->ffi->JS_GetPropertyUint32($this->context, $buffer, $i);
				try{
					if($this->ffi->todiumx_is_exception($entry) !== 0 || $entry->tag !== -1){
						continue;
					}
					$levelValue = $this->ffi->JS_GetPropertyStr($this->context, $entry, "level");
					$messageValue = $this->ffi->JS_GetPropertyStr($this->context, $entry, "message");
					try{
						$level = $this->valueToString($levelValue);
						$message = $this->valueToString($messageValue);
						$this->logger->log($level, "[behavior pack script] " . $message);
					}finally{
						$this->ffi->todiumx_free_value($this->context, $levelValue);
						$this->ffi->todiumx_free_value($this->context, $messageValue);
					}
				}finally{
					$this->ffi->todiumx_free_value($this->context, $entry);
				}
			}
			$this->evalSource("globalThis.__todiumx_logs.length = 0;", "todiumx://log-clear.js", self::EVAL_GLOBAL);
		}finally{
			$this->ffi->todiumx_free_value($this->context, $buffer);
			$this->ffi->todiumx_free_value($this->context, $global);
		}
	}
}
