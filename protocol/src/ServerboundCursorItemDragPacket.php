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

/**
 * Sent when the client starts or stops dragging a cursor item.
 */
class ServerboundCursorItemDragPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_CURSOR_ITEM_DRAG_PACKET;

	public const STATE_START = 0;
	public const STATE_STOP = 1;

	public int $state = self::STATE_START;

	public static function create(int $state) : self{
		$result = new self;
		$result->state = $state;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->state = Byte::readUnsigned($in);
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		Byte::writeUnsigned($out, $this->state);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return false;
	}
}
