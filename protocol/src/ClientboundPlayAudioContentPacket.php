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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * Provides signed audio content and requests playback.
 */
class ClientboundPlayAudioContentPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET;

	public string $sharedMetadata = "";
	public string $playbackContent = "";
	public string $playbackType = "Music";

	public string $soundName = "";
	public BlockPosition $position;
	public float $volume = 1.0;
	public float $pitch = 1.0;
	public int $loopCount = 1;
	public bool $bypassListenerRangeCheck = false;
	public ?int $serverSoundHandle = null;
	public ?float $playbackPositionSeconds = null;

	public static function create(
		string $sharedMetadata,
		string $playbackContent,
		string $playbackType,
		string $soundName,
		BlockPosition $position,
		float $volume,
		float $pitch,
		int $loopCount,
		bool $bypassListenerRangeCheck,
		?int $serverSoundHandle = null,
		?float $playbackPositionSeconds = null
	) : self{
		$result = new self;
		$result->sharedMetadata = $sharedMetadata;
		$result->playbackContent = $playbackContent;
		$result->playbackType = $playbackType;
		$result->soundName = $soundName;
		$result->position = $position;
		$result->volume = $volume;
		$result->pitch = $pitch;
		$result->loopCount = $loopCount;
		$result->bypassListenerRangeCheck = $bypassListenerRangeCheck;
		$result->serverSoundHandle = $serverSoundHandle;
		$result->playbackPositionSeconds = $playbackPositionSeconds;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->sharedMetadata = CommonTypes::getString($in);
		$this->playbackContent = CommonTypes::getString($in);
		$this->playbackType = CommonTypes::getString($in);
		$this->soundName = CommonTypes::getString($in);
		$this->position = CommonTypes::getBlockPosition($in);
		$this->volume = LE::readFloat($in);
		$this->pitch = LE::readFloat($in);
		$this->loopCount = VarInt::readSignedInt($in);
		$this->bypassListenerRangeCheck = CommonTypes::getBool($in);
		$this->serverSoundHandle = CommonTypes::readOptional($in, LE::readUnsignedLong(...));
		$this->playbackPositionSeconds = CommonTypes::readOptional($in, LE::readFloat(...));
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->sharedMetadata);
		CommonTypes::putString($out, $this->playbackContent);
		CommonTypes::putString($out, $this->playbackType);
		CommonTypes::putString($out, $this->soundName);
		CommonTypes::putBlockPosition($out, $this->position);
		LE::writeFloat($out, $this->volume);
		LE::writeFloat($out, $this->pitch);
		VarInt::writeSignedInt($out, $this->loopCount);
		CommonTypes::putBool($out, $this->bypassListenerRangeCheck);
		CommonTypes::writeOptional($out, $this->serverSoundHandle, LE::writeUnsignedLong(...));
		CommonTypes::writeOptional($out, $this->playbackPositionSeconds, LE::writeFloat(...));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return false;
	}
}
