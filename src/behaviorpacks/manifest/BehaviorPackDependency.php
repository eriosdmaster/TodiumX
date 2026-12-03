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

namespace pocketmine\behaviorpacks\manifest;

use pocketmine\behaviorpacks\version\SemanticVersion;
use pocketmine\behaviorpacks\version\VersionRange;
use Ramsey\Uuid\Uuid;

/**
 * One entry of the `dependencies` array of a behavior pack manifest.
 *
 * A dependency either names another pack by UUID, or one of the script modules provided by the game
 * (e.g. `@minecraft/server`).
 */
final class BehaviorPackDependency{
	public const KIND_PACK = "pack";
	public const KIND_SCRIPT_MODULE = "script_module";

	public function __construct(
		private readonly string $kind,
		private readonly ?string $uuid,
		private readonly ?string $moduleName,
		private readonly VersionRange $versionRange,
		private readonly ?SemanticVersion $version = null
	){}

	/**
	 * @throws \InvalidArgumentException
	 */
	public static function pack(string $uuid, VersionRange $range, ?SemanticVersion $exactVersion = null) : self{
		if(!Uuid::isValid($uuid)){
			throw new \InvalidArgumentException("Invalid dependency pack UUID \"$uuid\"");
		}
		return new self(self::KIND_PACK, $uuid, null, $range, $exactVersion);
	}

	/**
	 * @throws \InvalidArgumentException
	 */
	public static function scriptModule(string $name, VersionRange $range, ?SemanticVersion $exactVersion = null) : self{
		if($name === ""){
			throw new \InvalidArgumentException("Script module dependency name must not be empty");
		}
		return new self(self::KIND_SCRIPT_MODULE, null, $name, $range, $exactVersion);
	}

	public function getKind() : string{
		return $this->kind;
	}

	public function getUuid() : ?string{
		return $this->uuid;
	}

	public function getModuleName() : ?string{
		return $this->moduleName;
	}

	/**
	 * The version range this dependency accepts.
	 */
	public function getVersionRange() : VersionRange{
		return $this->versionRange;
	}

	/**
	 * The exact version declared by the manifest, if the dependency used a single version instead of a range.
	 */
	public function getExactVersion() : ?SemanticVersion{
		return $this->version;
	}

	public function isPack() : bool{
		return $this->kind === self::KIND_PACK;
	}

	public function isScriptModule() : bool{
		return $this->kind === self::KIND_SCRIPT_MODULE;
	}

	public function __toString() : string{
		return $this->isPack() ?
			"pack($this->uuid, $this->versionRange)" :
			"module($this->moduleName, $this->versionRange)";
	}
}
