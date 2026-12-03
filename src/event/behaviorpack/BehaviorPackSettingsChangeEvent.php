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
use pocketmine\event\Cancellable;
use pocketmine\event\CancellableTrait;
use pocketmine\event\Event;
use pocketmine\player\PlayerInfo;

/**
 * Called when a player changes one of a behavior pack's settings in the pack settings screen.
 *
 * Listeners may modify the value with {@link BehaviorPackSettingsChangeEvent::setNewValue()} or cancel the change.
 */
class BehaviorPackSettingsChangeEvent extends Event implements Cancellable{
	use CancellableTrait;

	public function __construct(
		private readonly BehaviorPack $pack,
		private readonly PlayerInfo $playerInfo,
		private readonly string $settingName,
		private readonly bool|int|float|string|array $oldValue,
		private bool|int|float|string|array $newValue
	){}

	public function getPack() : BehaviorPack{
		return $this->pack;
	}

	public function getPlayerInfo() : PlayerInfo{
		return $this->playerInfo;
	}

	public function getSettingName() : string{
		return $this->settingName;
	}

	public function getOldValue() : bool|int|float|string|array{
		return $this->oldValue;
	}

	public function getNewValue() : bool|int|float|string|array{
		return $this->newValue;
	}

	public function setNewValue(bool|int|float|string|array $newValue) : void{
		$this->newValue = $newValue;
	}
}
