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

use pocketmine\event\behaviorpack\BehaviorPackSettingsChangeEvent;
use pocketmine\network\mcpe\protocol\ServerboundPackSettingChangePacket;
use pocketmine\network\mcpe\protocol\types\ArrayPackSetting;
use pocketmine\network\mcpe\protocol\types\BoolPackSetting;
use pocketmine\network\mcpe\protocol\types\FloatPackSetting;
use pocketmine\network\mcpe\protocol\types\PackSetting;
use pocketmine\network\mcpe\protocol\types\StringPackSetting;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use function implode;
use function is_array;
use function is_bool;

/**
 * Applies pack setting changes sent by clients.
 *
 * The value is validated against the manifest before it is stored, so a malicious client cannot inject an array or
 * a huge string where the pack declared a boolean.
 */
final class BehaviorPackSettingsHandler{
	private function __construct(){
		//NOOP
	}

	/**
	 * @return bool true if the packet was understood (even if the change was rejected)
	 */
	public static function apply(Server $server, PlayerInfo $playerInfo, ServerboundPackSettingChangePacket $packet) : bool{
		$manager = $server->getBehaviorPackManager();
		$packId = $packet->getPackId()->toString();
		$pack = $manager->getPackById($packId);
		if($pack === null){
			$server->getLogger()->debug("Ignoring pack setting change for unknown pack $packId");
			return false;
		}

		$settingName = $packet->getPackSetting()->getName();
		$setting = $pack->getManifest()->getSetting($settingName);
		if($setting === null){
			$server->getLogger()->debug("Ignoring unknown setting \"$settingName\" for behavior pack \"{$pack->getPackName()}\"");
			return false;
		}

		$value = self::extractValue($packet->getPackSetting());
		if($value === null){
			$server->getLogger()->debug("Ignoring unsupported value for setting \"$settingName\" of behavior pack \"{$pack->getPackName()}\"");
			return false;
		}
		if(!$setting->acceptsValue($value)){
			$server->getLogger()->debug("Player {$playerInfo->getUsername()} sent an invalid value for setting \"$settingName\" of behavior pack \"{$pack->getPackName()}\"");
			return false;
		}

		$oldValue = $manager->getSettingValue($pack->getPackId(), $settingName) ?? $setting->getDefault();
		$event = new BehaviorPackSettingsChangeEvent($pack, $playerInfo, $settingName, $oldValue, $value);
		$event->call();
		if($event->isCancelled()){
			return true;
		}

		try{
			$manager->setSettingValue($pack->getPackId(), $settingName, $event->getNewValue());
		}catch(BehaviorPackException $e){
			$server->getLogger()->debug("Could not apply setting change: " . $e->getMessage());
			return true;
		}

		$server->getLogger()->info("Player {$playerInfo->getUsername()} changed setting \"$settingName\" of behavior pack \"{$pack->getPackName()}\" to " . self::describeValue($event->getNewValue()));
		return true;
	}

	/**
	 * @return bool|float|string|string[]|null
	 */
	private static function extractValue(PackSetting $setting) : bool|float|string|array|null{
		return match(true){
			$setting instanceof BoolPackSetting => $setting->getValue(),
			$setting instanceof FloatPackSetting => $setting->getValue(),
			$setting instanceof StringPackSetting => $setting->getValue(),
			$setting instanceof ArrayPackSetting => $setting->getValue(),
			default => null,
		};
	}

	private static function describeValue(bool|int|float|string|array $value) : string{
		if(is_bool($value)){
			return $value ? "true" : "false";
		}
		if(is_array($value)){
			return "[" . implode(", ", $value) . "]";
		}
		return (string) $value;
	}
}
