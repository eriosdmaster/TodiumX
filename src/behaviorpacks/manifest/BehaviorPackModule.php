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
use Ramsey\Uuid\Uuid;

/**
 * One entry of the `modules` array of a behavior pack manifest.
 */
final class BehaviorPackModule{
	public const TYPE_DATA = "data";
	public const TYPE_SCRIPT = "script";
	public const TYPE_RESOURCES = "resources";
	public const TYPE_WORLD_TEMPLATE = "world_template";
	public const TYPE_SKIN_PACK = "skin_pack";
	public const TYPE_JAVASCRIPT = "javascript";

	public const SCRIPT_TYPES = [self::TYPE_SCRIPT, self::TYPE_JAVASCRIPT];

	public function __construct(
		private readonly string $type,
		private readonly string $uuid,
		private readonly SemanticVersion $version,
		private readonly ?string $entry = null,
		private readonly ?string $language = null,
		private readonly ?string $description = null
	){
		if(!Uuid::isValid($this->uuid)){
			throw new \InvalidArgumentException("Invalid module UUID \"$this->uuid\"");
		}
	}

	public function getType() : string{
		return $this->type;
	}

	public function getUuid() : string{
		return $this->uuid;
	}

	public function getVersion() : SemanticVersion{
		return $this->version;
	}

	/**
	 * Path of the script entry point relative to the pack root, e.g. "scripts/main.js". Only set for script modules.
	 */
	public function getEntry() : ?string{
		return $this->entry;
	}

	/**
	 * Script language, e.g. "javascript". Only meaningful for script modules.
	 */
	public function getLanguage() : ?string{
		return $this->language;
	}

	public function getDescription() : ?string{
		return $this->description;
	}

	public function isScript() : bool{
		return in_array($this->type, self::SCRIPT_TYPES, true);
	}
}
