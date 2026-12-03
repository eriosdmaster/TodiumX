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

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * Attaches an actor to a block (e.g. a player riding a seat block).
 */
class SetPassengerOfBlockPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::SET_PASSENGER_OF_BLOCK_PACKET;

	public const EMOTE_STANDING = 0;
	public const EMOTE_RIDING = 1;
	public const EMOTE_LAYING = 2;

	public int $passengerId;
	public ?BlockPosition $blockPosition = null;
	public ?Vector3 $offset = null;
	public float $rotation = 0.0;
	public float $rotationLimit = 0.0;
	public int $emoteType = self::EMOTE_STANDING;

	public static function create(int $passengerId, ?BlockPosition $blockPosition, ?Vector3 $offset, float $rotation, float $rotationLimit, int $emoteType) : self{
		$result = new self;
		$result->passengerId = $passengerId;
		$result->blockPosition = $blockPosition;
		$result->offset = $offset;
		$result->rotation = $rotation;
		$result->rotationLimit = $rotationLimit;
		$result->emoteType = $emoteType;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->passengerId = VarInt::readSignedLong($in);
		if(CommonTypes::getBool($in)){
			$this->blockPosition = CommonTypes::getBlockPosition($in);
			$this->offset = CommonTypes::getVector3($in);
			$this->rotation = LE::readFloat($in);
			$this->rotationLimit = LE::readFloat($in);
			$this->emoteType = Byte::readUnsigned($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		VarInt::writeSignedLong($out, $this->passengerId);
		CommonTypes::putBool($out, $this->blockPosition !== null);
		if($this->blockPosition !== null){
			CommonTypes::putBlockPosition($out, $this->blockPosition);
			CommonTypes::putVector3($out, $this->offset ?? Vector3::zero());
			LE::writeFloat($out, $this->rotation);
			LE::writeFloat($out, $this->rotationLimit);
			Byte::writeUnsigned($out, $this->emoteType);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return false;
	}
}
