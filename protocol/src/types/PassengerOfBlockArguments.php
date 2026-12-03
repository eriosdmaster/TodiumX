<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Describes an actor attached to a block, e.g. a seat.
 *
 * Added in 1.26.60; used by AddActorPacket, AddPlayerPacket and SetPassengerOfBlockPacket.
 */
final class PassengerOfBlockArguments{
	public const EMOTE_STANDING = 0;
	public const EMOTE_RIDING = 1;
	public const EMOTE_LAYING = 2;

	public function __construct(
		private readonly BlockPosition $blockPosition,
		private readonly Vector3 $offset,
		private readonly float $rotation,
		private readonly float $rotationLimit,
		private readonly int $emoteType = self::EMOTE_STANDING
	){}

	public function getBlockPosition() : BlockPosition{
		return $this->blockPosition;
	}

	public function getOffset() : Vector3{
		return $this->offset;
	}

	public function getRotation() : float{
		return $this->rotation;
	}

	public function getRotationLimit() : float{
		return $this->rotationLimit;
	}

	public function getEmoteType() : int{
		return $this->emoteType;
	}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::getBlockPosition($in),
			CommonTypes::getVector3($in),
			LE::readFloat($in),
			LE::readFloat($in),
			Byte::readUnsigned($in)
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putBlockPosition($out, $this->blockPosition);
		CommonTypes::putVector3($out, $this->offset);
		LE::writeFloat($out, $this->rotation);
		LE::writeFloat($out, $this->rotationLimit);
		Byte::writeUnsigned($out, $this->emoteType);
	}
}
