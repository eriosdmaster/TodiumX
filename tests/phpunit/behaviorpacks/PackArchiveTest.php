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
use pocketmine\behaviorpacks\file\ZipFileProvider;
use pocketmine\utils\Filesystem;
use function is_dir;
use function mkdir;
use function strlen;
use function sys_get_temp_dir;
use function uniqid;

class PackArchiveTest extends TestCase{
	private const FIXTURE_PATH = __DIR__ . "/fixtures/packs/";

	private string $tmpDir;

	protected function setUp() : void{
		$this->tmpDir = sys_get_temp_dir() . "/todiumx_packarchive_" . uniqid("", true);
		mkdir($this->tmpDir, 0777, true);
		Filesystem::recursiveCopy(self::FIXTURE_PATH . "base_pack", $this->tmpDir . "/base_pack");
	}

	protected function tearDown() : void{
		if(is_dir($this->tmpDir)){
			Filesystem::recursiveUnlink($this->tmpDir);
		}
	}

	public function testDirectoryPackIsArchivedDeterministically() : void{
		$pack = new DirectoryBehaviorPack($this->tmpDir . "/base_pack", $this->tmpDir . "/cache");

		$size = $pack->getPackSize();
		self::assertGreaterThan(0, $size);

		$hash1 = $pack->getSha256();
		self::assertSame(32, strlen($hash1));

		$chunk = $pack->getPackChunk(0, 1024);
		self::assertSame(substr($chunk, 0, 2), "PK");

		//rebuild and confirm the archive is stable, which is what makes client-side caching work
		$pack->invalidateCache();
		self::assertSame($hash1, $pack->getSha256(false));
	}

	public function testZippedPackIsLoaded() : void{
		$archive = $this->tmpDir . "/base.mcpack";
		PackArchiveBuilder::build($this->tmpDir . "/base_pack", $archive);

		$pack = new ZippedBehaviorPack($archive);
		self::assertSame("a0000000-0000-0000-0000-000000000001", $pack->getPackId());
		self::assertSame("Base Pack", $pack->getPackName());
		self::assertSame("1.0.0", $pack->getPackVersion());
		self::assertFalse($pack->hasScripts());
		self::assertContains("entities", $pack->getContent()->getCategories());
		self::assertSame("todium:base_entity", $pack->getContent()->getJson("entities/base_entity.json")["minecraft:entity"]["description"]["identifier"]);
	}

	public function testNestedPackInsideAddonIsFound() : void{
		//a .mcaddon wraps each pack in its own folder
		$addon = $this->tmpDir . "/everything.mcaddon";
		$zip = new \ZipArchive();
		self::assertTrue($zip->open($addon, \ZipArchive::CREATE | \ZipArchive::OVERWRITE));
		$zip->addFromString("Second Pack/manifest.json", Filesystem::fileGetContents($this->tmpDir . "/base_pack/manifest.json"));
		$zip->addFromString("Second Pack/entities/base_entity.json", Filesystem::fileGetContents($this->tmpDir . "/base_pack/entities/base_entity.json"));
		$zip->close();

		$roots = ZipFileProvider::findManifestRoots($addon);
		self::assertContains("Second Pack/", $roots);

		$pack = new ZippedBehaviorPack($addon, "Second Pack/");
		self::assertSame("Base Pack", $pack->getPackName());
		self::assertContains("entities", $pack->getContent()->getCategories());
		self::assertSame("todium:base_entity", $pack->getContent()->getJson("entities/base_entity.json")["minecraft:entity"]["description"]["identifier"]);
	}
}
