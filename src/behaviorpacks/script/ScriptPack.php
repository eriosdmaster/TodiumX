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

namespace pocketmine\behaviorpacks\script;

use pocketmine\behaviorpacks\BehaviorPack;
use pocketmine\behaviorpacks\BehaviorPackException;
use pocketmine\behaviorpacks\manifest\BehaviorPackModule;

/**
 * A single script module of a behavior pack, resolved to its entry point.
 */
final class ScriptPack{
	public function __construct(
		private readonly BehaviorPack $pack,
		private readonly BehaviorPackModule $module
	){}

	public function getPack() : BehaviorPack{
		return $this->pack;
	}

	public function getModule() : BehaviorPackModule{
		return $this->module;
	}

	/**
	 * Pack-relative path of the script entry point, e.g. "scripts/main.js".
	 */
	public function getEntryPath() : string{
		return (string) $this->module->getEntry();
	}

	/**
	 * @throws BehaviorPackException if the entry point is missing from the pack
	 */
	public function getEntryContents() : string{
		$content = $this->pack->getContent();
		if(!$content->hasFile($this->getEntryPath())){
			throw new BehaviorPackException("Script entry point \"{$this->getEntryPath()}\" not found in pack \"{$this->pack->getPackName()}\"");
		}
		return $content->readFile($this->getEntryPath());
	}

	/**
	 * Identifier used in logs and events, e.g. "MyPack:scripts/main.js".
	 */
	public function getIdentifier() : string{
		return $this->pack->getPackName() . ":" . $this->getEntryPath();
	}
}
