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

use function get_debug_type;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;

/**
 * One entry of the `settings` array of a behavior pack manifest.
 *
 * These are the toggles shown on the pack's settings screen in-game. The client sends changes back to the server
 * using ServerboundPackSettingChangePacket.
 */
final class BehaviorPackSetting{
	public const TYPE_BOOLEAN = "boolean";
	public const TYPE_NUMBER = "number";
	public const TYPE_STRING = "string";
	public const TYPE_STRING_ARRAY = "string_array";

	private function __construct(
		private readonly string $name,
		private readonly string $type,
		private readonly bool|int|float|string|array $default,
		private readonly ?string $label = null
	){}

	/**
	 * @throws \InvalidArgumentException
	 */
	public static function fromValue(string $name, mixed $default, ?string $label = null) : self{
		if($name === ""){
			throw new \InvalidArgumentException("Setting name must not be empty");
		}
		if(is_bool($default)){
			return new self($name, self::TYPE_BOOLEAN, $default, $label);
		}
		if(is_int($default) || is_float($default)){
			return new self($name, self::TYPE_NUMBER, $default, $label);
		}
		if(is_string($default)){
			return new self($name, self::TYPE_STRING, $default, $label);
		}
		if(is_array($default)){
			foreach($default as $entry){
				if(!is_string($entry)){
					throw new \InvalidArgumentException("Setting \"$name\" array entries must be strings, got " . get_debug_type($entry));
				}
			}
			/** @var list<string> $default */
			return new self($name, self::TYPE_STRING_ARRAY, $default, $label);
		}
		throw new \InvalidArgumentException("Setting \"$name\" has unsupported default value of type " . get_debug_type($default));
	}

	public function getName() : string{
		return $this->name;
	}

	public function getType() : string{
		return $this->type;
	}

	/**
	 * @return bool|int|float|string|array
	 * @phpstan-return bool|int|float|string|list<string>
	 */
	public function getDefault() : bool|int|float|string|array{
		return $this->default;
	}

	public function getLabel() : ?string{
		return $this->label;
	}

	private static function isStringList(mixed $value) : bool{
		if(!is_array($value)){
			return false;
		}
		foreach($value as $entry){
			if(!is_string($entry)){
				return false;
			}
		}
		return true;
	}

	/**
	 * Checks a client-supplied value against this setting's declared type.
	 *
	 * Bedrock sends numeric settings as floats, so an integer default accepts a float value.
	 */
	public function acceptsValue(mixed $value) : bool{
		return match($this->type){
			self::TYPE_BOOLEAN => is_bool($value),
			self::TYPE_NUMBER => is_int($value) || is_float($value),
			self::TYPE_STRING => is_string($value),
			self::TYPE_STRING_ARRAY => self::isStringList($value),
			default => false,
		};
	}
}
