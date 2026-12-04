<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\tools\generate_script_shim;

use function array_map;
use function array_merge;
use function array_unique;
use function count;
use function explode;
use function file_exists;
use function file_get_contents;
use function file_put_contents;
use function implode;
use function json_encode;
use function preg_match;
use function preg_match_all;
use function preg_replace;
use function printf;
use function sprintf;
use function str_starts_with;
use function strtolower;
use function strlen;
use function substr;
use function trim;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;
use const JSON_UNESCAPED_SLASHES;

require dirname(__DIR__) . "/vendor/autoload.php";

/**
 * Generates the @minecraft/server shim module from the official TypeScript definitions.
 *
 * Every exported enum becomes a frozen constant object, every exported class becomes a generated class whose
 * methods and properties route through the __todiumx_call bridge, and declared singletons (world, system…) are
 * instantiated with fixed handles. Adding a new Minecraft version is therefore a regeneration, not a rewrite:
 *
 *   php tools/generate-script-shim.php <path/to/index.d.ts>
 *
 * The generator also writes api-surface.json (the known class/method/property paths), which the PHP dispatcher
 * uses for better error messages and which plugins can read to discover the API surface.
 */

const HEADER = <<<JS
// GENERATED FILE — do not edit by hand.
// Generated from the official @minecraft/server TypeScript definitions by tools/generate-script-shim.php.
// Regenerate with: php tools/generate-script-shim.php <index.d.ts> [output.js]
//
// Every exported class routes method calls and property access through the __todiumx_call bridge, which is
// served synchronously by the PHP server process (see ScriptApiDispatcher). Enums carry the exact values from
// the official definitions.

JS;

/**
 * Removes TypeScript comments so member regexes don't trip over braces in doc blocks.
 */
function stripComments(string $source) : string{
	$source = preg_replace('/\/\*.*?\*\//s', "", $source) ?? $source;
	return preg_replace('/^\s*\/\/.*$/m', "", $source) ?? $source;
}

/**
 * Extracts the body of a `{ ... }` block starting at the brace offset.
 *
 * @return array{string, int}|null body and offset of the closing brace
 */
function extractBlock(string $source, int $openBraceOffset) : ?array{
	$depth = 0;
	$length = strlen($source);
	for($i = $openBraceOffset; $i < $length; ++$i){
		$char = $source[$i];
		if($char === "{"){
			++$depth;
		}elseif($char === "}"){
			if(--$depth === 0){
				return [substr($source, $openBraceOffset + 1, $i - $openBraceOffset - 1), $i];
			}
		}
	}
	return null;
}

/**
 * @return array<string, array{string, array<string, string>}> name => [value js literal, doc]
 */
function parseEnums(string $source) : array{
	$enums = [];
	if(preg_match_all('/export enum (\w+) \{/', $source, $matches, PREG_OFFSET_CAPTURE) === 0){
		return $enums;
	}
	foreach($matches[1] as $index => [$name, $offset]){
		$blockStart = (int) $matches[0][$index][1];
		$openBrace = strpos($source, "{", $blockStart);
		if($openBrace === false){
			continue;
		}
		$block = extractBlock($source, $openBrace);
		if($block === null){
			continue;
		}
		$members = [];
		if(preg_match_all('/^\s{4}(\w+)\s*=\s*(?:\'([^\']*)\'|"([^"]*)"|(-?\w+))\s*,?\s*$/m', $block[0], $m, PREG_SET_ORDER) > 0){
			foreach($m as $member){
				$value = $member[2] !== "" && isset($member[2])
					? "'" . str_replace("'", "\\'", $member[2]) . "'"
					: ($member[3] !== "" && isset($member[3])
						? "'" . str_replace("'", "\\'", $member[3]) . "'"
						: $member[4]);
				$members[$member[1]] = [$value, ""];
			}
		}
		$enums[$name] = [$block[0], $members];
	}
	return $enums;
}

/**
 * @return array<string, array{extends: string|null, methods: list<string>, props: array<string, string>, staticMethods: list<string>, staticProps: array<string, string>}>
 */
function parseClasses(string $source) : array{
	$classes = [];
	if(preg_match_all('/export (?:declare )?class (\w+)(?: extends (\w+))?[^{]*\{/', $source, $matches, PREG_OFFSET_CAPTURE) === 0){
		return $classes;
	}
	foreach($matches[1] as $index => [$name, $offset]){
		//optional groups that did not participate come back with offset -1, not ""
		$extends = $matches[2][$index][1] >= 0 ? $matches[2][$index][0] : null;
		if($name === ""){
			continue;
		}
		$openBrace = strpos($source, "{", (int) $matches[0][$index][1]);
		if($openBrace === false){
			continue;
		}
		$block = extractBlock($source, $openBrace);
		if($block === null){
			continue;
		}

		$methods = [];
		$props = [];
		$staticMethods = [];
		$staticProps = [];
		$lines = explode("\n", $block[0]);
		foreach($lines as $line){
			$line = trim($line);
			if($line === "" || str_starts_with($line, "*") || str_starts_with($line, "/*")){
				continue;
			}
			$isStatic = str_starts_with($line, "static ");
			if($isStatic){
				$line = substr($line, 7);
			}
			$isReadonly = str_starts_with($line, "readonly ");
			if(str_starts_with($line, "private ") || str_starts_with($line, "protected ")){
				continue;
			}
			//method: name<T>(args): ret;
			if(preg_match('/^(\w+)(?:<[^>]*>)?\s*\(([^;]*)\)\s*:\s*[^;]+;\s*$/', $line, $m) === 1){
				$memberName = $m[1];
				if($memberName === "constructor"){
					continue;
				}
				if($isStatic){
					if(!in_array($memberName, $staticMethods, true)){
						$staticMethods[] = $memberName;
					}
				}elseif(!in_array($memberName, $methods, true)){
					$methods[] = $memberName;
				}
				continue;
			}
			//getter/setter
			if(preg_match('/^(get|set) (\w+)\s*\(/', $line, $m) === 1){
				$memberName = $m[2];
				if($m[1] === "get"){
					$props[$memberName] = $props[$memberName] ?? "r";
				}else{
					$props[$memberName] = "rw";
				}
				continue;
			}
			//property: (readonly) name: type;
			if(preg_match('/^(readonly )?(\w+)(\?)?\s*:\s*[^;]+;\s*$/', $line, $m) === 1){
				$memberName = $m[2];
				$mode = ($isReadonly || $m[1] !== "") ? "r" : "rw";
				if($isStatic){
					$staticProps[$memberName] = $mode;
				}else{
					$props[$memberName] = $props[$memberName] ?? $mode;
				}
			}
		}
		$classes[$name] = [
			"extends" => $extends,
			"methods" => $methods,
			"props" => $props,
			"staticMethods" => $staticMethods,
			"staticProps" => $staticProps,
		];
	}
	return $classes;
}

/**
 * @return array<string, string> name => class name
 */
function parseSingletons(string $source) : array{
	$singletons = [];
	if(preg_match_all('/export const (\w+)\s*:\s*(\w+)\s*;/', $source, $m, PREG_SET_ORDER) > 0){
		foreach($m as $match){
			$singletons[$match[1]] = $match[2];
		}
	}
	return $singletons;
}

/**
 * @param array{extends: string|null, methods: list<string>, props: array<string, string>, staticMethods: list<string>, staticProps: array<string, string>} $def
 */
function generateClass(string $name, array $def) : string{
	$js = "export class $name" . ($def["extends"] !== null ? " extends {$def["extends"]}" : " extends __TodiumxApiObject") . " {\n";
	$js .= "\tstatic __todiumx_name = " . json_encode($name) . ";\n";
	$js .= "\tconstructor(handle){ super(handle); }\n";
	foreach($def["methods"] as $method){
		$js .= "\t$method(...args){ return __todiumx_call(this.__todiumx_handle, \"$name.$method\", args); }\n";
	}
	foreach($def["props"] as $prop => $mode){
		$descriptor = "\tget $prop(){ return __todiumx_call(this.__todiumx_handle, \"$name.get.$prop\", []); }";
		if($mode === "rw"){
			$descriptor .= "\n\tset $prop(value){ __todiumx_call(this.__todiumx_handle, \"$name.set.$prop\", [value]); }";
		}
		$js .= $descriptor . "\n";
	}
	foreach($def["staticMethods"] as $method){
		$js .= "\tstatic $method(...args){ return __todiumx_call(null, \"$name.static.$method\", args); }\n";
	}
	foreach($def["staticProps"] as $prop => $mode){
		$js .= "\tstatic get $prop(){ return __todiumx_call(null, \"$name.static.get.$prop\", []); }\n";
	}
	return $js . "}\n";
}

/**
 * Event-collection properties (afterEvents/beforeEvents) are wired in the emitted plumbing, not here.
 */

$argv = $_SERVER["argv"];
if(count($argv) < 2){
	fwrite(STDERR, "Usage: php tools/generate-script-shim.php <index.d.ts> [output.js]\n");
	exit(1);
}
$dtsPath = $argv[1];
if(!file_exists($dtsPath)){
	fwrite(STDERR, "Input not found: $dtsPath\n");
	exit(1);
}
$outputPath = $argv[2] ?? __DIR__ . "/../src/behaviorpacks/script/generated/minecraft-server.js";
$surfacePath = $argv[3] ?? __DIR__ . "/../src/behaviorpacks/script/generated/api-surface.json";

$source = stripComments(file_get_contents($dtsPath));

$enums = parseEnums($source);
$classes = parseClasses($source);
$singletons = parseSingletons($source);

//classes referenced as parents must exist in the map even if only declared as interfaces
foreach($classes as $def){
	if($def["extends"] !== null && !isset($classes[$def["extends"]])){
		//synthesize a stub parent so prototype chaining works
		$classes[$def["extends"]] = ["extends" => null, "methods" => [], "props" => [], "staticMethods" => [], "staticProps" => []];
	}
}

$js = HEADER;
//the definitions declare a class named Error; capture the builtin before it is shadowed
$js .= "const __TodiumxJSError = globalThis.Error;\n";
$js .= "const __TodiumxSingletonOverrides = globalThis.__todiumx_singleton_overrides ?? {};\n";
$js .= "const __defs = " . json_encode(array_map(
	static fn(array $def) : array => ["extends" => $def["extends"], "methods" => $def["methods"], "props" => $def["props"], "staticMethods" => $def["staticMethods"], "staticProps" => $def["staticProps"]],
	$classes
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . ";\n\n";

$js .= <<<'JS'
// Bridge plumbing -----------------------------------------------------------

class __TodiumxApiObject {
	constructor(handle){
		this.__todiumx_handle = handle;
	}
}

globalThis.__todiumx_class_map = {};

function __makeClass(name, def, parent){
	class Generated extends (parent ?? __TodiumxApiObject) {
		constructor(handle){
			super(handle);
		}
	}
	Generated.__todiumx_name = name;
	for(const method of def.methods){
		Generated.prototype[method] = function(...args){
			return __todiumx_call(this.__todiumx_handle, name + "." + method, args, this);
		};
	}
	for(const [prop, mode] of Object.entries(def.props)){
		const descriptor = {
			get: function(){ return __todiumx_call(this.__todiumx_handle, name + ".get." + prop, []); },
			configurable: true,
		};
		if(mode === "rw"){
			descriptor.set = function(value){ __todiumx_call(this.__todiumx_handle, name + ".set." + prop, [value]); };
		}
		Object.defineProperty(Generated.prototype, prop, descriptor);
	}
	for(const method of def.staticMethods){
		Generated[method] = function(...args){
			return __todiumx_call(null, name + ".static." + method, args);
		};
	}
	for(const [prop, mode] of Object.entries(def.staticProps)){
		Object.defineProperty(Generated, prop, {
			get: function(){ return __todiumx_call(null, name + ".static.get." + prop, []); },
			...(mode === "rw" ? {set: function(value){ __todiumx_call(null, name + ".static.set." + prop, [value]); }} : {}),
			configurable: true,
		});
	}
	globalThis.__todiumx_class_map[name] = Generated;
	return Generated;
}

//two-pass: create all class shells first so extends can reference later ones, then wire members
const __shells = {};
for(const name of Object.keys(__defs)){
	const def = __defs[name];
	class Shell extends (def.extends && __shells[def.extends] ? __shells[def.extends] : __TodiumxApiObject) {}
	Shell.__todiumx_name = name;
	__shells[name] = Shell;
	globalThis.__todiumx_class_map[name] = Shell;
}
for(const [name, def] of Object.entries(__defs)){
	const C = __shells[name];
	for(const method of def.methods){
		C.prototype[method] = function(...args){
			return __todiumx_call(this.__todiumx_handle, name + "." + method, args, this);
		};
	}
	for(const [prop, mode] of Object.entries(def.props)){
		const descriptor = {
			get: function(){ return __todiumx_call(this.__todiumx_handle, name + ".get." + prop, []); },
			configurable: true,
		};
		if(mode === "rw"){
			descriptor.set = function(value){ __todiumx_call(this.__todiumx_handle, name + ".set." + prop, [value]); };
		}
		Object.defineProperty(C.prototype, prop, descriptor);
	}
	for(const method of def.staticMethods){
		C[method] = function(...args){
			return __todiumx_call(null, name + ".static." + method, args);
		};
	}
	for(const [prop, mode] of Object.entries(def.staticProps)){
		Object.defineProperty(C, prop, {
			get: function(){ return __todiumx_call(null, name + ".static.get." + prop, []); },
			...(mode === "rw" ? {set: function(value){ __todiumx_call(null, name + ".static.set." + prop, [value]); }} : {}),
			configurable: true,
		});
	}
	//event collections (afterEvents/beforeEvents) are served locally: subscribe/unsubscribe never bridge
	for(const propName of ["afterEvents", "beforeEvents"]){
		if(def.props[propName] !== undefined){
			const prefix = propName === "beforeEvents" ? "before:" : "after:";
			Object.defineProperty(C.prototype, propName, {
				get: function(){ return globalThis.__todiumx_event_container(prefix); },
				configurable: true,
			});
		}
	}
}

// Revive handles -------------------------------------------------------------
// PHP-side values that reference live server objects arrive as
// {"__todiumx_ref": {"handle": "...", "class": "ClassName", "data": {...}}} markers; this walks a parsed
// JSON tree and turns them into instances of the generated classes, copying the snapshot properties.

globalThis.__todiumx_revive = function(value){
	if(Array.isArray(value)){
		for(let i = 0; i < value.length; ++i){
			value[i] = globalThis.__todiumx_revive(value[i]);
		}
		return value;
	}
	if(value === null || typeof value !== "object"){
		return value;
	}
	const ref = value.__todiumx_ref;
	if(ref !== undefined && ref !== null){
		const cls = globalThis.__todiumx_class_map[ref.class];
		const instance = cls ? new cls(ref.handle) : new __TodiumxApiObject(ref.handle);
		if(ref.data){
			Object.defineProperty(instance, "__todiumx_data", {
				value: ref.data,
				enumerable: false,
				configurable: true,
			});
			for(const key of Object.keys(ref.data)){
				//snapshot properties may shadow readonly prototype accessors, so define own data properties
				Object.defineProperty(instance, key, {
					value: globalThis.__todiumx_revive(ref.data[key]),
					writable: true,
					enumerable: true,
					configurable: true,
				});
			}
		}
		return instance;
	}
	for(const key of Object.keys(value)){
		value[key] = globalThis.__todiumx_revive(value[key]);
	}
	return value;
};

globalThis.__todiumx_call = function(handle, path, args, self){
	let selfJson = null;
	if(self && typeof self === "object"){
		const snapshot = {};
		for(const key of Object.keys(self)){
			if(key === "__todiumx_handle") continue;
			snapshot[key] = self[key];
		}
		selfJson = JSON.stringify({ data: snapshot });
	}
	const raw = globalThis.__todiumx_bridge(handle === undefined ? null : handle, path, JSON.stringify(args ?? []), selfJson);
	const parsed = JSON.parse(raw);
	if(parsed && parsed.__todiumx_error){
		throw new __TodiumxJSError(parsed.__todiumx_error);
	}
	return globalThis.__todiumx_revive(parsed);
};

globalThis.__todiumx_event_handlers = {};
globalThis.__todiumx_event_signal = function(key){
	if(globalThis.__todiumx_event_handlers[key] === undefined){
		globalThis.__todiumx_event_handlers[key] = [];
	}
	return {
		subscribe(fn){
			if(typeof fn !== "function") throw new TypeError("subscribe expects a function");
			globalThis.__todiumx_event_handlers[key].push(fn);
			return fn;
		},
		unsubscribe(fn){
			const handlers = globalThis.__todiumx_event_handlers[key];
			const index = handlers.indexOf(fn);
			if(index >= 0) handlers.splice(index, 1);
		}
	};
};
globalThis.__todiumx_event_container = function(prefix){
	return new Proxy({}, {
		get: function(target, prop){
			if(typeof prop !== "string" || prop === "then") return undefined;
			return globalThis.__todiumx_event_signal(prefix + prop);
		}
	});
};

// called by the server through QuickJsScriptRuntime::emitEvent()
globalThis.__todiumx_emit_event = function(name, payloadJson){
	const payload = globalThis.__todiumx_revive(JSON.parse(payloadJson));
	for(const key of ["after:" + name, "before:" + name]){
		const handlers = globalThis.__todiumx_event_handlers[key];
		if(handlers === undefined) continue;
		for(const handler of handlers){
			try{
				handler(payload);
			}catch(e){
				globalThis.console.error("script error in event handler " + name + ": " + (e && e.stack ? e.stack : String(e)));
			}
		}
	}
};

JS;

//enums
foreach($enums as $name => [, $members]){
	$js .= "export const $name = Object.freeze({\n";
	foreach($members as $memberName => [$value,]){
		$js .= "\t$memberName: $value,\n";
	}
	$js .= "});\n";
}
$js .= "\n";

//classes (shells + exports)
foreach($classes as $name => $def){
	$js .= "export const $name = __shells[" . json_encode($name) . "];\n";
}
$js .= "\n";

//singletons
foreach($singletons as $constName => $className){
	$handle = "__todiumx:singleton:" . strtolower($constName);
	$js .= "export const $constName = (__TodiumxSingletonOverrides[" . json_encode($constName) . "] ?? new " . ($classes[$className] !== null ? $className : "__TodiumxApiObject") . "(" . json_encode($handle) . "));\n";
}
$js .= "\nexport const TodiumxApiInfo = Object.freeze({ generatedFrom: " . json_encode(basename($dtsPath)) . ", classes: " . count($classes) . ", enums: " . count($enums) . " });\n";

file_put_contents($outputPath, $js);

$surface = [
	"generatedFrom" => basename($dtsPath),
	"enums" => array_map(static fn(array $members) : array => array_keys($members), $enums),
	"classes" => $classes,
	"singletons" => $singletons,
];
file_put_contents($surfacePath, json_encode($surface, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));

printf("Generated %s (%d bytes): %d classes, %d enums, %d singletons\n", $outputPath, strlen($js), count($classes), count($enums), count($singletons));
printf("API surface written to %s\n", $surfacePath);
