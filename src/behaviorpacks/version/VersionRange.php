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

use function count;
use function explode;
use function implode;
use function is_string;
use function preg_match;
use function str_contains;
use function str_starts_with;
use function substr;
use function trim;

/**
 * A version constraint as used by manifest dependencies.
 *
 * Bedrock accepts several spellings in `dependencies[].version`:
 *
 * - an exact version ("1.2.3", [1, 2, 3])
 * - a bracket range ("[1.0.0, 2.0.0)", "(, 1.5.0]")
 * - a comparator set (">=1.0.0 <2.0.0")
 * - a caret/tilde range ("^1.2.3", "~1.2.3")
 * - a wildcard ("*", "1.x", "1.2.x")
 *
 * Anything this class cannot understand is treated as an exact match requirement, and reported through
 * {@link VersionRange::getWarnings()} so pack authors can spot typos.
 */
final class VersionRange{
	private const ANY = "any";

	/**
	 * @param list<array{string, SemanticVersion}> $comparators
	 * @param list<string>                         $warnings
	 */
	private function __construct(
		private readonly array $comparators,
		private readonly array $warnings
	){}

	public static function any() : self{
		return new self([], []);
	}

	public static function exact(SemanticVersion $version) : self{
		return new self([["=", $version]], []);
	}

	/**
	 * @return list<string>
	 */
	public function getWarnings() : array{
		return $this->warnings;
	}

	public function isAny() : bool{
		return count($this->comparators) === 0;
	}

	public function matches(SemanticVersion $version) : bool{
		foreach($this->comparators as [$operator, $target]){
			$cmp = $version->compareTo($target);
			$matches = match($operator){
				"=", "==" => $cmp === 0,
				"!=" => $cmp !== 0,
				">" => $cmp > 0,
				">=" => $cmp >= 0,
				"<" => $cmp < 0,
				"<=" => $cmp <= 0,
				default => true,
			};
			if(!$matches){
				return false;
			}
		}
		return true;
	}

	/**
	 * Parses a version constraint from a manifest value (string or array of integers).
	 */
	public static function fromManifestValue(mixed $value) : self{
		if($value instanceof self){
			return $value;
		}
		if(is_string($value)){
			return self::fromString($value);
		}
		return self::exact(SemanticVersion::fromManifestValue($value));
	}

	public static function fromString(string $range) : self{
		$range = trim($range);
		if($range === "" || $range === "*" || $range === "any" || $range === "x"){
			return self::any();
		}

		$warnings = [];

		//Bracket range: [a, b), (a, b], [a, b], (a, b)
		if(preg_match('/^([\[\(])\s*(.*?)\s*,\s*(.*?)\s*([\]\)])$/', $range, $matches) === 1){
			[, $lowerBracket, $lower, $upper, $upperBracket] = $matches;
			$comparators = [];
			if($lower !== "" && $lower !== "*"){
				$comparators[] = [$lowerBracket === "[" ? ">=" : ">", self::parseBoundary($lower, $warnings)];
			}
			if($upper !== "" && $upper !== "*"){
				$comparators[] = [$upperBracket === "]" ? "<=" : "<", self::parseBoundary($upper, $warnings)];
			}
			return new self($comparators, $warnings);
		}

		//Wildcards: 1.x, 1.2.x, 1.2.*
		if(preg_match('/^(\d+)(?:\.(\d+))?\.(?:x|X|\*)$/', $range, $matches) === 1){
			$major = (int) $matches[1];
			if(isset($matches[2]) && $matches[2] !== ""){
				$minor = (int) $matches[2];
				return new self([
					[">=", SemanticVersion::fromComponents([$major, $minor, 0])],
					["<", SemanticVersion::fromComponents([$major, $minor + 1, 0])],
				], $warnings);
			}
			return new self([
				[">=", SemanticVersion::fromComponents([$major, 0, 0])],
				["<", SemanticVersion::fromComponents([$major + 1, 0, 0])],
			], $warnings);
		}

		//Caret range: ^1.2.3 -> >=1.2.3 <2.0.0
		if(str_starts_with($range, "^")){
			$base = self::parseBoundary(substr($range, 1), $warnings);
			return new self([
				[">=", $base],
				["<", SemanticVersion::fromComponents([$base->getMajor() + 1, 0, 0])],
			], $warnings);
		}

		//Tilde range: ~1.2.3 -> >=1.2.3 <1.3.0
		if(str_starts_with($range, "~")){
			$base = self::parseBoundary(substr($range, 1), $warnings);
			return new self([
				[">=", $base],
				["<", SemanticVersion::fromComponents([$base->getMajor(), $base->getMinor() + 1, 0])],
			], $warnings);
		}

		//Comparator set: ">=1.0.0 <2.0.0"
		if(str_contains($range, " ")){
			$comparators = [];
			foreach(explode(" ", $range) as $part){
				if($part === ""){
					continue;
				}
				$comparators = [...$comparators, ...self::parseSingleComparator($part, $warnings)];
			}
			return new self($comparators, $warnings);
		}

		return new self(self::parseSingleComparator($range, $warnings), $warnings);
	}

	/**
	 * @param list<string> $warnings
	 * @return list<array{string, SemanticVersion}>
	 */
	private static function parseSingleComparator(string $part, array &$warnings) : array{
		if(preg_match('/^(>=|<=|==|!=|>|<|=)?\s*(.+)$/', $part, $matches) === 1){
			$operator = $matches[1] === "" ? "=" : $matches[1];
			$versionString = $matches[2];
			if($operator === "=="){
				$operator = "=";
			}
			try{
				$version = SemanticVersion::fromString($versionString);
			}catch(\InvalidArgumentException $e){
				$warnings[] = "Could not parse version \"$part\" (" . $e->getMessage() . "), treating it as an exact version";
				$version = SemanticVersion::fromComponents([0, 0, 0]);
			}
			return [[$operator, $version]];
		}
		$warnings[] = "Could not parse version constraint \"$part\", treating it as an exact version";
		return [["=", SemanticVersion::fromComponents([0, 0, 0])]];
	}

	/**
	 * @param list<string> $warnings
	 */
	private static function parseBoundary(string $value, array &$warnings) : SemanticVersion{
		try{
			return SemanticVersion::fromString($value);
		}catch(\InvalidArgumentException $e){
			$warnings[] = "Could not parse version boundary \"$value\" (" . $e->getMessage() . ")";
			return SemanticVersion::fromComponents([0, 0, 0]);
		}
	}

	public function __toString() : string{
		if($this->isAny()){
			return "*";
		}
		$parts = [];
		foreach($this->comparators as [$operator, $version]){
			$parts[] = $operator . $version->toString();
		}
		return implode(" ", $parts);
	}
}
