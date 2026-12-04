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
use pocketmine\behaviorpacks\script\QuickJsScriptRuntime;
use pocketmine\behaviorpacks\script\ScriptPack;
use pocketmine\behaviorpacks\script\api\HandleRef;
use pocketmine\behaviorpacks\script\api\ScriptApiException;
use function class_exists;
use function extension_loaded;
use function file_get_contents;
use function file_put_contents;
use function mkdir;
use function str_contains;
use function sys_get_temp_dir;
use function uniqid;

/**
 * End-to-end tests of the automatic script API pipeline:
 * generated shim (from the official TypeScript definitions) → native bridge → PHP dispatcher.
 */
class ScriptApiBridgeTest extends TestCase{
	public static function setUpBeforeClass() : void{
		if(!extension_loaded("ffi") || !class_exists(\FFI::class)){
			self::markTestSkipped("ext-ffi is required for the script API bridge tests");
		}
		if(QuickJsScriptRuntime::locateLibrary() === null){
			self::markTestSkipped("libquickjs is not available");
		}
		if(!file_exists(__DIR__ . "/../../../src/behaviorpacks/script/generated/minecraft-server.js")){
			self::markTestSkipped("generated @minecraft/server shim is missing (run tools/generate-script-shim.php)");
		}
	}

	private ?QuickJsScriptRuntime $runtime = null;

	protected function tearDown() : void{
		$this->runtime?->close();
		$this->runtime = null;
	}

	private function makeLogger() : \Logger{
		return new TestLogger();
	}

	private function makeRuntime(TestLogger $logger) : QuickJsScriptRuntime{
		$this->runtime = QuickJsScriptRuntime::create(QuickJsScriptRuntime::locateLibrary(), $logger);
		return $this->runtime;
	}

	private function writePack(string $dirName, string $script) : string{
		$packDir = sys_get_temp_dir() . "/todiumx_apibridge_" . uniqid("", true) . "/" . $dirName;
		mkdir($packDir . "/scripts", 0777, true);
		file_put_contents($packDir . "/manifest.json", <<<JSON
{
    "format_version": 2,
    "header": { "name": "$dirName", "description": "", "uuid": "c0000000-0000-0000-0000-000000000001", "version": [1, 0, 0] },
    "modules": [ { "type": "script", "uuid": "c0000000-0000-0000-0000-000000000002", "version": [1, 0, 0], "entry": "scripts/main.js" } ]
}
JSON);
		file_put_contents($packDir . "/scripts/main.js", $script);
		return $packDir;
	}

	private function loadScript(QuickJsScriptRuntime $runtime, string $script) : void{
		$packDir = $this->writePack("ApiPack", $script);
		$pack = new DirectoryBehaviorPack($packDir, sys_get_temp_dir() . "/todiumx_apibridge_cache");
		$runtime->load(new ScriptPack($pack, $pack->getManifest()->getScriptModules()[0]));
	}

	public function testGeneratedSurfaceHasOfficialEnums() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);
		$this->loadScript($runtime, <<<'JS'
import { GameMode, Difficulty, EquipmentSlot } from "@minecraft/server";
console.log("gm=" + GameMode.Survival + "|" + GameMode.Creative);
console.log("diff=" + Difficulty.Hard);
console.log("equip=" + EquipmentSlot.Mainhand);
JS);
		$output = implode("\n", $logger->getMessages("info"));
		self::assertStringContainsString("gm=Survival|Creative", $output);
		self::assertStringContainsString("diff=Hard", $output);
		self::assertStringContainsString("equip=Mainhand", $output);
	}

	public function testBridgeDispatchesToRegisteredHandler() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);

		$calls = [];
		$runtime->getDispatcher()->registerHandler("World.getAllPlayers", static function(array $args) use (&$calls) : array{
			$calls[] = $args;
			return [
				new HandleRef("player:123", "Player", ["name" => "Steve", "id" => "123", "typeId" => "minecraft:player"]),
				new HandleRef("player:456", "Player", ["name" => "Alex", "id" => "456", "typeId" => "minecraft:player"]),
			];
		});

		$this->loadScript($runtime, <<<'JS'
import { world } from "@minecraft/server";
const players = world.getAllPlayers();
console.log("count=" + players.length);
console.log("names=" + players.map(p => p.name).join(","));
JS);
		self::assertCount(1, $calls, "The bridge should have dispatched World.getAllPlayers synchronously");

		$output = implode("\n", $logger->getMessages("info"));
		self::assertStringContainsString("count=2", $output);
		self::assertStringContainsString("names=Steve,Alex", $output);
	}

	public function testHandleRoundTripReachesSecondCall() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);

		$runtime->getDispatcher()->registerHandler("World.getAllPlayers", static fn() : array => [
			new HandleRef("player:777", "Player", ["name" => "Notch", "id" => "777"]),
		]);
		$seen = [];
		$runtime->getDispatcher()->registerHandler("Player.sendMessage", static function(array $args, ?HandleRef $self) use (&$seen) : null{
			$seen[] = ($self?->getData()["name"] ?? "?") . "=>" . ($args[0] ?? "");
			return null;
		});

		$this->loadScript($runtime, <<<'JS'
import { world } from "@minecraft/server";
for(const player of world.getAllPlayers()){
	player.sendMessage("hi " + player.name);
}
JS);
		self::assertSame(["Notch=>hi Notch"], $seen, "The handle from the first call must reach the second call");
	}

	public function testUnimplementedApiThrowsDescriptiveError() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);

		$this->loadScript($runtime, <<<'JS'
import { world } from "@minecraft/server";
try{
	world.playMusic("record.cat");
}catch(e){
	console.log("caught: " + e.message);
}
JS);
		$output = implode("\n", $logger->getMessages("info"));
		self::assertStringContainsString("caught:", $output);
		self::assertStringContainsString("not implemented yet", $output);
		self::assertStringContainsString("playMusic", $output);
	}

	public function testEventsFireFromServerSide() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);

		$this->loadScript($runtime, <<<'JS'
import { world } from "@minecraft/server";
world.afterEvents.playerJoin.subscribe(function(ev){
	console.log("join event: " + ev.playerName);
});
JS);
		$runtime->emitEvent("playerJoin", ["playerName" => "Herobrine"]);

		$output = implode("\n", $logger->getMessages("info"));
		self::assertStringContainsString("join event: Herobrine", $output);
	}

	public function testCustomHandlerRegistrationExtendsSurface() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);

		//a plugin could register handlers for paths the built-in gameplay layer does not cover
		$runtime->getDispatcher()->registerHandler("World.getDay", static fn() : int => 42);

		$this->loadScript($runtime, <<<'JS'
import { world } from "@minecraft/server";
console.log("day=" + world.getDay());
JS);
		self::assertStringContainsString("day=42", implode("\n", $logger->getMessages("info")));
	}

	public function testSystemTimersStillWorkWithGeneratedShim() : void{
		$logger = $this->makeLogger();
		$runtime = $this->makeRuntime($logger);
		$runtime->getDispatcher()->registerHandler("World.getAllPlayers", static fn() : array => []);

		$this->loadScript($runtime, <<<'JS'
import { system, world } from "@minecraft/server";
system.run(function(){
	console.log("timers ok, players=" + world.getAllPlayers().length);
});
JS);
		$logger->messages = [];
		$runtime->tick(1);

		$output = implode("\n", $logger->getMessages("info"));
		self::assertStringContainsString("timers ok", $output);
	}
}
