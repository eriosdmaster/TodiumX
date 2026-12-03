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

namespace pocketmine\behaviorpacks\version;

use function array_pop;
use function array_slice;
use function count;
use function explode;
use function gettype;
use function implode;
use function is_array;
use function is_int;
use function is_numeric;
use function is_string;
use function ltrim;
use function preg_match;
use function trim;

/**
 * Represents a Bedrock Edition manifest version (e.g. [1, 0, 0] or "1.0.0").
 *
 * Manifests may express a version either as an array of integers or as a dotted string. Bedrock allows up to four
 * components in practice, but only the first three are significant for comparison. Trailing zeroes are normalised
 * away so that [1, 0] and "1.0.0" compare equal.
 */
final class SemanticVersion implements \JsonSerializable{
	public const COMPONENT_COUNT = 3;

	/**
	 * @param int[] $components
	 * @phpstan-param list<int> $components
	 */
	private function __construct(
		private readonly array $components
	){}

	/**
	 * @param int[] $components
	 * @phpstan-param list<int> $components
	 */
	public static function fromComponents(array $components) : self{
		$normalized = [];
		foreach($components as $component){
			if(!is_int($component)){
				throw new \InvalidArgumentException("Version components must be integers, got " . gettype($component));
			}
			if($component < 0){
				throw new \InvalidArgumentException("Version components must not be negative");
			}
			$normalized[] = $component;
		}
		if(count($normalized) === 0){
			throw new \InvalidArgumentException("Version must have at least one component");
		}
		$normalized = array_slice($normalized, 0, self::COMPONENT_COUNT);
		while(count($normalized) < self::COMPONENT_COUNT){
			$normalized[] = 0;
		}
		return new self($normalized);
	}

	/**
	 * Parses the various shapes a manifest version can take.
	 *
	 * Bedrock manifests accept arrays (e.g. [1, 2, 3]) and strings (e.g. "1.2.3"). A bare integer is also seen in
	 * the wild for very old packs.
	 */
	public static function fromManifestValue(mixed $value) : self{
		if($value instanceof self){
			return $value;
		}
		if(is_int($value)){
			return self::fromComponents([$value]);
		}
		if(is_string($value)){
			return self::fromString($value);
		}
		if(is_array($value)){
			/** @var mixed[] $value */
			return self::fromComponents(self::normalizeComponentArray($value));
		}
		throw new \InvalidArgumentException("Invalid version value of type " . gettype($value));
	}

	/**
	 * @param mixed[] $value
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	private static function normalizeComponentArray(array $value) : array{
		$result = [];
		foreach($value as $component){
			if(is_int($component)){
				$result[] = $component;
			}elseif(is_string($component) && preg_match('/^\d+$/', $component) === 1){
				$result[] = (int) $component;
			}elseif(is_numeric($component)){
				$result[] = (int) $component;
			}else{
				throw new \InvalidArgumentException("Invalid version component of type " . gettype($component));
			}
		}
		return $result;
	}

	public static function fromString(string $version) : self{
		$version = trim($version);
		if($version === ""){
			throw new \InvalidArgumentException("Version string must not be empty");
		}
		$parts = explode(".", $version);
		$components = [];
		foreach($parts as $part){
			if(preg_match('/^\d+$/', $part) !== 1){
				throw new \InvalidArgumentException("Invalid version string \"$version\"");
			}
			$components[] = (int) $part;
		}
		return self::fromComponents($components);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	public function getComponents() : array{
		/** @phpstan-var array{int, int, int} */
		return [$this->components[0], $this->components[1], $this->components[2]];
	}

	public function getMajor() : int{ return $this->components[0]; }

	public function getMinor() : int{ return $this->components[1]; }

	public function getPatch() : int{ return $this->components[2]; }

	/**
	 * A numeric representation usable for comparisons where a single integer is more convenient, e.g.
	 * `999999999` for "1.0.0".
	 */
	public function toComparableInt() : int{
		return $this->getMajor() * 1000000 + $this->getMinor() * 1000 + $this->getPatch();
	}

	public function compareTo(self $other) : int{
		return $this->toComparableInt() <=> $other->toComparableInt();
	}

	public function isNewerThan(self $other) : bool{
		return $this->compareTo($other) > 0;
	}

	public function equals(self $other) : bool{
		return $this->compareTo($other) === 0;
	}

	/**
	 * Trims trailing zero components, matching the way the game displays pack versions.
	 */
	public function toString() : string{
		$components = $this->components;
		while(count($components) > 1 && $components[count($components) - 1] === 0){
			array_pop($components);
		}
		return implode(".", $components);
	}

	/**
	 * Always returns all three components, e.g. "1.0.0".
	 */
	public function toFullString() : string{
		return implode(".", $this->components);
	}

	public function __toString() : string{
		return $this->toString();
	}

	public function jsonSerialize() : string{
		return $this->toFullString();
	}

	/**
	 * Formats a version in the same way the game's own version strings look, e.g. "v1.26.66".
	 */
	public static function fromNetworkVersionString(string $version) : self{
		return self::fromString(ltrim($version, "v"));
	}
}
