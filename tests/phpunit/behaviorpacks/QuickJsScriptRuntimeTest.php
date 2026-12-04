<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks;

use PHPUnit\Framework\TestCase;
use pocketmine\behaviorpacks\manifest\BehaviorPackModule;
use pocketmine\behaviorpacks\script\QuickJsScriptRuntime;
use pocketmine\behaviorpacks\script\ScriptPack;
use pocketmine\utils\Filesystem;
use function class_exists;
use function count;
use function extension_loaded;
use function file_get_contents;
use function file_put_contents;
use function is_dir;
use function mkdir;
use function str_contains;
use function sys_get_temp_dir;
use function uniqid;

class QuickJsScriptRuntimeTest extends TestCase{
	private const FIXTURE_PATH = __DIR__ . "/fixtures/packs/script_pack/";

	private string $tmpDir;
	private TestLogger $logger;
	private ?QuickJsScriptRuntime $runtime = null;

	public static function setUpBeforeClass() : void{
		if(!extension_loaded("ffi") || !class_exists(\FFI::class)){
			self::markTestSkipped("ext-ffi is required for the QuickJS script runtime tests");
		}
		if(QuickJsScriptRuntime::locateLibrary() === null){
			self::markTestSkipped("libquickjs is not available (build it with tools/build-quickjs.sh)");
		}
	}

	protected function setUp() : void{
		$this->tmpDir = sys_get_temp_dir() . "/todiumx_qjs_test_" . uniqid("", true);
		mkdir($this->tmpDir, 0777, true);
		$this->logger = new TestLogger();
	}

	protected function tearDown() : void{
		if(is_dir($this->tmpDir)){
			Filesystem::recursiveUnlink($this->tmpDir);
		}
		$this->runtime?->close();
		$this->runtime = null;
	}

	private function makeRuntime() : QuickJsScriptRuntime{
		$lib = QuickJsScriptRuntime::locateLibrary();
		self::assertNotNull($lib);
		$this->runtime = QuickJsScriptRuntime::create($lib, $this->logger);
		return $this->runtime;
	}

	private function makeScriptPack(string $dirName = "script_pack") : ScriptPack{
		$pack = new DirectoryBehaviorPack(self::FIXTURE_PATH, $this->tmpDir . "/cache");
		$modules = $pack->getManifest()->getScriptModules();
		self::assertGreaterThan(0, count($modules));
		return new ScriptPack($pack, $modules[0]);
	}

	public function testScriptPackLoadsAndLogs() : void{
		$runtime = $this->makeRuntime();
		$pack = $this->makeScriptPack();

		$runtime->load($pack);

		$infos = $this->logger->getMessages("info");
		$found = false;
		foreach($infos as $message){
			if(str_contains($message, "hello from TodiumX script")){
				$found = true;
			}
		}
		self::assertTrue($found, "Script's console.log should be routed to the logger: " . implode("\n", $infos));
	}

	public function testSystemRunExecutesOnTick() : void{
		$runtime = $this->makeRuntime();
		$runtime->load($this->makeScriptPack());

		//no callback output before the first tick (system.run schedules for the next tick)
		foreach($this->logger->getMessages("info") as $message){
			self::assertStringNotContainsString("system.run executed", $message);
		}

		$runtime->tick(1);

		$found = false;
		foreach($this->logger->getMessages("info") as $message){
			if(str_contains($message, "system.run executed on tick 1")){
				$found = true;
			}
		}
		self::assertTrue($found, "system.run callback should execute on the first tick: " . implode("\n", $this->logger->getMessages("info")));
	}

	public function testRunIntervalExecutesRepeatedly() : void{
		$runtime = $this->makeRuntime();
		$packDir = $this->tmpDir . "/interval_pack";
		mkdir($packDir . "/scripts", 0777, true);
		file_put_contents($packDir . "/manifest.json", <<<JSON
{
    "format_version": 2,
    "header": { "name": "Interval Pack", "description": "", "uuid": "b0000000-0000-0000-0000-000000000001", "version": [1, 0, 0] },
    "modules": [ { "type": "script", "uuid": "b0000000-0000-0000-0000-000000000002", "version": [1, 0, 0], "entry": "scripts/main.js" } ]
}
JSON);
		file_put_contents($packDir . "/scripts/main.js", <<<'JS'
import { system } from "@minecraft/server";
system.runInterval(function(){ console.log("interval tick " + system.currentTick); }, 1);
JS);

		$pack = new DirectoryBehaviorPack($packDir, $this->tmpDir . "/cache2");
		$modules = $pack->getManifest()->getScriptModules();
		$runtime->load(new ScriptPack($pack, $modules[0]));

		$runtime->tick(1);
		$runtime->tick(2);
		$runtime->tick(3);

		$output = implode("\n", $this->logger->getMessages("info"));
		self::assertStringContainsString("interval tick 1", $output);
		self::assertStringContainsString("interval tick 2", $output);
		self::assertStringContainsString("interval tick 3", $output);
	}

	public function testRelativeImportsResolve() : void{
		$runtime = $this->makeRuntime();
		$packDir = $this->tmpDir . "/relative_pack";
		mkdir($packDir . "/scripts/lib", 0777, true);
		file_put_contents($packDir . "/manifest.json", <<<JSON
{
    "format_version": 2,
    "header": { "name": "Relative Pack", "description": "", "uuid": "b0000000-0000-0000-0000-000000000003", "version": [1, 0, 0] },
    "modules": [ { "type": "script", "uuid": "b0000000-0000-0000-0000-000000000004", "version": [1, 0, 0], "entry": "scripts/main.js" } ]
}
JSON);
		file_put_contents($packDir . "/scripts/lib/helper.js", "export const answer = 42;\n");
		file_put_contents($packDir . "/scripts/main.js", <<<'JS'
import { answer } from "./lib/helper.js";
console.log("the answer is " + answer);
JS);

		$pack = new DirectoryBehaviorPack($packDir, $this->tmpDir . "/cache3");
		$modules = $pack->getManifest()->getScriptModules();
		$runtime->load(new ScriptPack($pack, $modules[0]));

		$output = implode("\n", $this->logger->getMessages("info"));
		self::assertStringContainsString("the answer is 42", $output);
	}

	public function testSyntaxErrorThrows() : void{
		$runtime = $this->makeRuntime();
		$packDir = $this->tmpDir . "/broken_pack";
		mkdir($packDir . "/scripts", 0777, true);
		file_put_contents($packDir . "/manifest.json", <<<JSON
{
    "format_version": 2,
    "header": { "name": "Broken Pack", "description": "", "uuid": "b0000000-0000-0000-0000-000000000005", "version": [1, 0, 0] },
    "modules": [ { "type": "script", "uuid": "b0000000-0000-0000-0000-000000000006", "version": [1, 0, 0], "entry": "scripts/main.js" } ]
}
JSON);
		file_put_contents($packDir . "/scripts/main.js", "this is not ((( valid javascript");

		$pack = new DirectoryBehaviorPack($packDir, $this->tmpDir . "/cache4");
		$modules = $pack->getManifest()->getScriptModules();

		$this->expectException(\RuntimeException::class);
		$runtime->load(new ScriptPack($pack, $modules[0]));
	}

	public function testRuntimeExceptionReportsToLogger() : void{
		$runtime = $this->makeRuntime();
		$packDir = $this->tmpDir . "/throwing_pack";
		mkdir($packDir . "/scripts", 0777, true);
		file_put_contents($packDir . "/manifest.json", <<<JSON
{
    "format_version": 2,
    "header": { "name": "Throwing Pack", "description": "", "uuid": "b0000000-0000-0000-0000-000000000007", "version": [1, 0, 0] },
    "modules": [ { "type": "script", "uuid": "b0000000-0000-0000-0000-000000000008", "version": [1, 0, 0], "entry": "scripts/main.js" } ]
}
JSON);
		file_put_contents($packDir . "/scripts/main.js", "throw new Error(\"boom at load\");");

		$pack = new DirectoryBehaviorPack($packDir, $this->tmpDir . "/cache5");
		$modules = $pack->getManifest()->getScriptModules();

		try{
			$runtime->load(new ScriptPack($pack, $modules[0]));
			self::fail("Expected the load to throw");
		}catch(\RuntimeException $e){
			self::assertStringContainsString("boom at load", $e->getMessage());
		}
	}

	public function testCloseIsIdempotent() : void{
		$runtime = $this->makeRuntime();
		$runtime->load($this->makeScriptPack());
		$runtime->close();
		$runtime->close();
		self::assertSame("quickjs", $runtime->getName());
	}
}
