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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

/**
 * Registers signed audio content for the sending player.
 */
class ServerboundRegisterAudioContentPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_REGISTER_AUDIO_CONTENT_PACKET;

	/** @var list<array{string, string, string, string}> audio content ID, shared metadata, server content, playback content */
	public array $registrations = [];

	/**
	 * @param list<array{string, string, string, string}> $registrations
	 */
	public static function create(array $registrations) : self{
		$result = new self;
		$result->registrations = $registrations;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$count = VarInt::readUnsignedInt($in);
		for($i = 0; $i < $count; ++$i){
			$this->registrations[] = [
				CommonTypes::getString($in),
				CommonTypes::getString($in),
				CommonTypes::getString($in),
				CommonTypes::getString($in)
			];
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		VarInt::writeUnsignedInt($out, count($this->registrations));
		foreach($this->registrations as [$id, $shared, $server, $playback]){
			CommonTypes::putString($out, $id);
			CommonTypes::putString($out, $shared);
			CommonTypes::putString($out, $server);
			CommonTypes::putString($out, $playback);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return false;
	}
}
