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

namespace pocketmine\event\behaviorpack;

use pocketmine\behaviorpacks\BehaviorPack;
use pocketmine\behaviorpacks\BehaviorPackManager;
use pocketmine\event\Event;
use function count;

/**
 * Called after the server has discovered and validated its behavior packs, once plugins have been loaded.
 *
 * Plugins can inspect pack contents here and, if they provide a script runtime, hand it to the server through
 * `Server::getInstance()->getScriptRuntimeManager()->setRuntime()`.
 */
class BehaviorPackLoadEvent extends Event{
	/**
	 * @param BehaviorPack[] $packs
	 * @phpstan-param list<BehaviorPack> $packs
	 */
	public function __construct(
		private readonly BehaviorPackManager $manager,
		private readonly array $packs
	){}

	public function getManager() : BehaviorPackManager{
		return $this->manager;
	}

	/**
	 * @return BehaviorPack[]
	 * @phpstan-return list<BehaviorPack>
	 */
	public function getPacks() : array{
		return $this->packs;
	}

	public function getPackCount() : int{
		return count($this->packs);
	}

	/**
	 * Returns all packs which declare script modules.
	 *
	 * @return BehaviorPack[]
	 * @phpstan-return list<BehaviorPack>
	 */
	public function getScriptPacks() : array{
		$result = [];
		foreach($this->packs as $pack){
			if($pack->hasScripts()){
				$result[] = $pack;
			}
		}
		return $result;
	}
}
