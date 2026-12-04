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
use pocketmine\utils\Filesystem;
use function is_dir;
use function mkdir;
use function sys_get_temp_dir;
use function uniqid;

class BehaviorPackManagerTest extends TestCase{
	private const FIXTURE_PATH = __DIR__ . "/fixtures/packs/";

	private string $tmpDir;
	private TestLogger $logger;

	protected function setUp() : void{
		$this->tmpDir = sys_get_temp_dir() . "/todiumx_behaviorpacks_" . uniqid("", true);
		mkdir($this->tmpDir, 0777, true);
		$this->logger = new TestLogger();
	}

	protected function tearDown() : void{
		if(is_dir($this->tmpDir)){
			Filesystem::recursiveUnlink($this->tmpDir);
		}
	}

	private function installPacks(string ...$names) : void{
		foreach($names as $name){
			Filesystem::recursiveCopy(self::FIXTURE_PATH . $name, $this->tmpDir . "/" . $name);
		}
	}

	private function manager() : BehaviorPackManager{
		return new BehaviorPackManager($this->tmpDir, $this->logger);
	}

	public function testPacksAreLoaded() : void{
		$this->installPacks("base_pack", "addon_pack");
		$manager = $this->manager();

		self::assertCount(2, $manager->getPacks());
		self::assertNotNull($manager->getPackById("a0000000-0000-0000-0000-000000000001"));
		self::assertNotNull($manager->getPackById("A0000000-0000-0000-0000-000000000002"));
		self::assertNull($manager->getPackById("a0000000-0000-0000-0000-0000000000ff"));
		self::assertTrue($manager->hasAddons());
		self::assertFalse($manager->hasScripts());
	}

	public function testDependenciesComeFirstInStack() : void{
		//install the addon first, so a naive alphabetical scan would get the order wrong
		$this->installPacks("addon_pack", "base_pack");
		$manager = $this->manager();

		$ids = $manager->getPackIdList();
		self::assertSame([
			"a0000000-0000-0000-0000-000000000001",
			"a0000000-0000-0000-0000-000000000002"
		], $ids);
	}

	public function testPackWithMissingDependencyIsPruned() : void{
		$this->installPacks("base_pack", "orphan_pack");
		$manager = $this->manager();

		self::assertCount(1, $manager->getPacks());
		self::assertNull($manager->getPackById("a0000000-0000-0000-0000-000000000003"));
		self::assertArrayHasKey("a0000000-0000-0000-0000-000000000003", $manager->getUnresolvedDependencies());
	}

	public function testScriptsAreDetectedAndEnabledByDefault() : void{
		$this->installPacks("script_pack");
		$manager = $this->manager();

		self::assertTrue($manager->hasScripts());
		self::assertCount(1, $manager->getScriptPacks());
		self::assertSame("a0000000-0000-0000-0000-000000000004", $manager->getScriptPacks()[0]->getPackId());
		self::assertTrue($manager->scriptsEnabled());
	}

	public function testScriptsCanBeDisabledByConfig() : void{
		$this->installPacks("script_pack");
		\pocketmine\utils\Filesystem::safeFilePutContents(
			$this->tmpDir . "/behavior_packs.yml",
			"enable_scripts: false\n"
		);
		$manager = $this->manager();

		self::assertTrue($manager->hasScripts());
		self::assertFalse($manager->scriptsEnabled());
	}

	public function testDuplicateUuidIsRejected() : void{
		$this->installPacks("base_pack");
		Filesystem::recursiveCopy(self::FIXTURE_PATH . "base_pack", $this->tmpDir . "/base_pack_copy");
		$manager = $this->manager();

		self::assertCount(1, $manager->getPacks());
		self::assertNotEmpty($manager->getWarnings());
	}

	public function testExplicitStackRestrictsAndOrdersPacks() : void{
		$this->installPacks("base_pack", "addon_pack");
		$manager = new BehaviorPackManager($this->tmpDir, $this->logger);
		$manager->reload(["addon_pack", "base_pack"]);

		self::assertSame([
			"a0000000-0000-0000-0000-000000000001",
			"a0000000-0000-0000-0000-000000000002"
		], $manager->getPackIdList());
	}

	public function testSettingDefaultsAndOverrides() : void{
		$this->installPacks("script_pack");
		$manager = $this->manager();
		$packId = "a0000000-0000-0000-0000-000000000004";

		self::assertFalse($manager->getSettingValue($packId, "enabled"));
		self::assertSame(["easy"], $manager->getSettingValue($packId, "modes"));
		self::assertNull($manager->getSettingValue($packId, "missing"));

		$manager->setSettingValue($packId, "modes", ["easy", "hard"]);
		self::assertSame(["easy", "hard"], $manager->getSettingValue($packId, "modes"));

		$manager->setSettingValue($packId, "enabled", true);
		self::assertTrue($manager->getSettingValue($packId, "enabled"));

		$this->expectException(BehaviorPackException::class);
		$manager->setSettingValue($packId, "enabled", "not a boolean");
	}

	public function testUnknownSettingIsRejected() : void{
		$this->installPacks("script_pack");
		$manager = $this->manager();

		$this->expectException(BehaviorPackException::class);
		$manager->setSettingValue("a0000000-0000-0000-0000-000000000004", "nope", true);
	}

	public function testConfigurationFileIsCreated() : void{
		$this->installPacks("base_pack");
		$this->manager();

		self::assertFileExists($this->tmpDir . "/behavior_packs.yml");
	}

	public function testContentIndex() : void{
		$this->installPacks("base_pack");
		$manager = $this->manager();
		$pack = $manager->getPackById("a0000000-0000-0000-0000-000000000001");

		self::assertNotNull($pack);
		$content = $pack->getContent();
		self::assertContains("entities", $content->getCategories());
		self::assertSame(["entities/base_entity.json"], $content->getFiles("entities"));
		self::assertSame(["entities/base_entity.json" => "base_entity"], $content->getIdentifiers("entities"));
		self::assertSame([], $content->getValidationErrors());

		$entity = $content->getJson("entities/base_entity.json");
		self::assertSame("todium:base_entity", $entity["minecraft:entity"]["description"]["identifier"]);
	}

	public function testInvalidContentJsonIsReported() : void{
		$this->installPacks("base_pack");
		mkdir($this->tmpDir . "/base_pack/blocks", 0777, true);
		Filesystem::safeFilePutContents($this->tmpDir . "/base_pack/blocks/broken.json", "{ not json");
		$manager = $this->manager();
		$pack = $manager->getPackById("a0000000-0000-0000-0000-000000000001");

		self::assertNotNull($pack);
		$errors = $pack->getContent()->getValidationErrors();
		self::assertArrayHasKey("blocks/broken.json", $errors);
	}
}
