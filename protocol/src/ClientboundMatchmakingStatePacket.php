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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Informs the client about changes to its matchmaking state.
 */
class ClientboundMatchmakingStatePacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MATCHMAKING_STATE_PACKET;

	public const STATE_IDLE = 0;
	public const STATE_MATCHMAKING = 1;
	public const STATE_MATCH_FOUND = 2;
	public const STATE_CANCELED = 3;
	public const STATE_PLAYER_LEFT_PARTY = 4;
	public const STATE_PLAYER_LEFT_SERVER = 5;
	public const STATE_SERVER_SHUTDOWN = 6;
	public const STATE_TIMED_OUT = 7;
	public const STATE_REQUEUE_AS_PARTY = 8;

	public int $state = self::STATE_IDLE;
	public string $destinationName = "";
	public ?string $triggeringPlayerName = null;
	public ?bool $triggeredByLocalPlayer = null;

	public static function create(int $state, string $destinationName, ?string $triggeringPlayerName = null, ?bool $triggeredByLocalPlayer = null) : self{
		$result = new self;
		$result->state = $state;
		$result->destinationName = $destinationName;
		$result->triggeringPlayerName = $triggeringPlayerName;
		$result->triggeredByLocalPlayer = $triggeredByLocalPlayer;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->state = Byte::readUnsigned($in);
		$this->destinationName = CommonTypes::getString($in);
		$this->triggeringPlayerName = CommonTypes::readOptional($in, CommonTypes::getString(...));
		$this->triggeredByLocalPlayer = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) : bool => CommonTypes::getBool($in));
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		Byte::writeUnsigned($out, $this->state);
		CommonTypes::putString($out, $this->destinationName);
		CommonTypes::writeOptional($out, $this->triggeringPlayerName, CommonTypes::putString(...));
		CommonTypes::writeOptional($out, $this->triggeredByLocalPlayer, static function(ByteBufferWriter $out, bool $value) : void{ CommonTypes::putBool($out, $value); });
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return false;
	}
}
