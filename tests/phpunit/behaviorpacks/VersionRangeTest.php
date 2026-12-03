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
use pocketmine\behaviorpacks\version\SemanticVersion;
use pocketmine\behaviorpacks\version\VersionRange;

class VersionRangeTest extends TestCase{
	public function testExactVersion() : void{
		$range = VersionRange::fromString("1.2.3");
		self::assertTrue($range->matches(SemanticVersion::fromString("1.2.3")));
		self::assertFalse($range->matches(SemanticVersion::fromString("1.2.4")));
	}

	public function testBracketRange() : void{
		$range = VersionRange::fromString("[1.0.0, 2.0.0)");
		self::assertFalse($range->matches(SemanticVersion::fromString("0.9.9")));
		self::assertTrue($range->matches(SemanticVersion::fromString("1.0.0")));
		self::assertTrue($range->matches(SemanticVersion::fromString("1.9.9")));
		self::assertFalse($range->matches(SemanticVersion::fromString("2.0.0")));
	}

	public function testInclusiveBracketRange() : void{
		$range = VersionRange::fromString("[1.0, 2.0]");
		self::assertTrue($range->matches(SemanticVersion::fromString("2.0.0")));
	}

	public function testComparatorSet() : void{
		$range = VersionRange::fromString(">=1.0.0 <2.0.0");
		self::assertFalse($range->matches(SemanticVersion::fromString("0.9.0")));
		self::assertTrue($range->matches(SemanticVersion::fromString("1.5.0")));
		self::assertFalse($range->matches(SemanticVersion::fromString("2.0.0")));
	}

	public function testCaretRange() : void{
		$range = VersionRange::fromString("^1.2.3");
		self::assertFalse($range->matches(SemanticVersion::fromString("1.2.2")));
		self::assertTrue($range->matches(SemanticVersion::fromString("1.9.0")));
		self::assertFalse($range->matches(SemanticVersion::fromString("2.0.0")));
	}

	public function testTildeRange() : void{
		$range = VersionRange::fromString("~1.2.3");
		self::assertTrue($range->matches(SemanticVersion::fromString("1.2.9")));
		self::assertFalse($range->matches(SemanticVersion::fromString("1.3.0")));
	}

	public function testWildcardRange() : void{
		$range = VersionRange::fromString("1.x");
		self::assertTrue($range->matches(SemanticVersion::fromString("1.9.0")));
		self::assertFalse($range->matches(SemanticVersion::fromString("2.0.0")));

		$range = VersionRange::fromString("1.2.x");
		self::assertTrue($range->matches(SemanticVersion::fromString("1.2.7")));
		self::assertFalse($range->matches(SemanticVersion::fromString("1.3.0")));
	}

	public function testAnyRange() : void{
		$range = VersionRange::fromString("*");
		self::assertTrue($range->isAny());
		self::assertTrue($range->matches(SemanticVersion::fromString("0.0.1")));
		self::assertTrue($range->matches(SemanticVersion::fromString("99.0.0")));
	}

	public function testMalformedRangeIsReported() : void{
		$range = VersionRange::fromString("wat");
		self::assertNotEmpty($range->getWarnings());
		self::assertFalse($range->matches(SemanticVersion::fromString("1.0.0")));
	}

	public function testFromManifestArrayValue() : void{
		$range = VersionRange::fromManifestValue([1, 2, 3]);
		self::assertTrue($range->matches(SemanticVersion::fromString("1.2.3")));
		self::assertFalse($range->matches(SemanticVersion::fromString("1.2.4")));
	}
}
