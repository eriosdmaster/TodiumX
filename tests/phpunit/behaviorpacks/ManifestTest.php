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
use pocketmine\behaviorpacks\manifest\BehaviorPackSetting;
use pocketmine\behaviorpacks\version\SemanticVersion;
use pocketmine\utils\Filesystem;

class ManifestTest extends TestCase{
	private const FIXTURE_PATH = __DIR__ . "/fixtures/manifests/";

	private static function fixture(string $name) : string{
		return Filesystem::fileGetContents(self::FIXTURE_PATH . $name);
	}

	public function testValidManifest() : void{
		$manifest = BehaviorPackManifest::fromJson(self::fixture("valid.json"));

		self::assertSame("11111111-1111-1111-1111-111111111111", $manifest->getUuid());
		self::assertSame("Test Pack", $manifest->getName());
		self::assertSame("1.2.3", $manifest->getVersion()->toString());
		self::assertSame("1.26", $manifest->getMinEngineVersion()?->toString());
		self::assertCount(2, $manifest->getModules());
		self::assertTrue($manifest->hasScripts());
		self::assertTrue($manifest->hasDataModules());
		self::assertTrue($manifest->hasCapability("script_eval"));

		$scriptModules = $manifest->getScriptModules();
		self::assertCount(1, $scriptModules);
		self::assertSame(BehaviorPackModule::TYPE_SCRIPT, $scriptModules[0]->getType());
		self::assertSame("scripts/main.js", $scriptModules[0]->getEntry());
		self::assertSame("javascript", $scriptModules[0]->getLanguage());

		self::assertCount(1, $manifest->getPackDependencies());
		self::assertSame("44444444-4444-4444-4444-444444444444", $manifest->getPackDependencies()[0]->getUuid());
		self::assertCount(1, $manifest->getScriptModuleDependencies());
		self::assertSame("@minecraft/server", $manifest->getScriptModuleDependencies()[0]->getModuleName());
	}

	public function testSettingsAreParsedAndLabelsSkipped() : void{
		$manifest = BehaviorPackManifest::fromJson(self::fixture("valid.json"));

		$settings = $manifest->getSettings();
		self::assertCount(4, $settings);

		self::assertSame("aggressive", $settings[0]->getName());
		self::assertSame(BehaviorPackSetting::TYPE_BOOLEAN, $settings[0]->getType());
		self::assertTrue($settings[0]->getDefault());
		self::assertSame("Aggressive mobs", $settings[0]->getLabel());

		self::assertSame("speed", $settings[1]->getName());
		self::assertSame(BehaviorPackSetting::TYPE_NUMBER, $settings[1]->getType());
		self::assertEqualsWithDelta(1.5, $settings[1]->getDefault(), 0.00001);

		self::assertSame("greeting", $settings[2]->getName());
		self::assertSame(BehaviorPackSetting::TYPE_STRING, $settings[2]->getType());
		self::assertSame("hello", $settings[2]->getDefault());

		self::assertSame("modes", $settings[3]->getName());
		self::assertSame(BehaviorPackSetting::TYPE_STRING_ARRAY, $settings[3]->getType());
		self::assertSame(["easy", "hard"], $settings[3]->getDefault());
		self::assertTrue($settings[3]->acceptsValue(["a"]));
		self::assertFalse($settings[3]->acceptsValue([1, 2]));

		self::assertNull($manifest->getSetting("does_not_exist"));
	}

	public function testCommentedManifestIsAccepted() : void{
		$manifest = BehaviorPackManifest::fromJson(self::fixture("with_comments.json"));

		self::assertSame("Commented Pack", $manifest->getName());
		self::assertSame("2.0.1", $manifest->getVersion()->toString());
		self::assertSame("2.0.1", $manifest->getModules()[0]->getVersion()->toString());
	}

	public function testMissingHeaderFails() : void{
		$this->expectException(BehaviorPackException::class);
		$this->expectExceptionMessageMatches('/header/');
		BehaviorPackManifest::fromJson(self::fixture("invalid_missing_header.json"));
	}

	public function testInvalidUuidFails() : void{
		$this->expectException(BehaviorPackException::class);
		$this->expectExceptionMessageMatches('/UUID/');
		BehaviorPackManifest::fromJson(self::fixture("invalid_uuid.json"));
	}

	public function testScriptModuleWithoutEntryFails() : void{
		$this->expectException(BehaviorPackException::class);
		$this->expectExceptionMessageMatches('/entry/');
		BehaviorPackManifest::fromJson(self::fixture("script_without_entry.json"));
	}

	public function testInvalidJsonFails() : void{
		$this->expectException(BehaviorPackException::class);
		BehaviorPackManifest::fromJson("{ not json");
	}

	public function testNonObjectFails() : void{
		$this->expectException(BehaviorPackException::class);
		BehaviorPackManifest::fromJson("[1, 2, 3]");
	}

	public function testVersionsAcceptArraysAndStrings() : void{
		self::assertSame("1.0.0", SemanticVersion::fromManifestValue([1, 0, 0])->toFullString());
		self::assertSame("1.0.0", SemanticVersion::fromManifestValue([1])->toFullString());
		self::assertSame("1.0.0", SemanticVersion::fromManifestValue("1.0.0")->toFullString());
		self::assertSame("2.5", SemanticVersion::fromManifestValue([2, 5])->toString());

		$manifest = BehaviorPackManifest::fromJson(self::fixture("with_comments.json"));
		self::assertSame("2.0.1", $manifest->getVersion()->toFullString());
	}

	public function testMinEngineVersionNewerThanServer() : void{
		$json = json_encode([
			"format_version" => 2,
			"header" => [
				"name" => "Future Pack",
				"description" => "",
				"uuid" => "12121212-1212-1212-1212-121212121212",
				"version" => [1, 0, 0],
				"min_engine_version" => [99, 0, 0]
			],
			"modules" => [
				["type" => "data", "uuid" => "13131313-1313-1313-1313-131313131313", "version" => [1, 0, 0]]
			]
		]);
		self::assertIsString($json);

		$manifest = BehaviorPackManifest::fromJson($json);
		self::assertTrue($manifest->getMinEngineVersion()?->isNewerThan(SemanticVersion::fromString("1.26.66")) ?? false);
	}
}
