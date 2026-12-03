<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\network\nethernet;

use pocketmine\network\mcpe\PacketSender;
use pocketmine\nethernet\protocol\DisconnectReason;
use pocketmine\nethernet\protocol\Reliability;
use pocketmine\nethernet\server\NetherNetServer;

/**
 * Routes game packets produced by a {@link \pocketmine\network\mcpe\NetworkSession} into its NetherNet session.
 */
final class NetherNetPacketSender implements PacketSender{
	public function __construct(
		private readonly NetherNetServer $server,
		private readonly int $sessionId
	){}

	public function send(string $payload, bool $immediate, ?int $receiptId) : void{
		//the NetherNet transport carries the same RakNet game packet, including its 0xfe header
		$this->server->sendPacket($this->sessionId, "\xfe" . $payload, Reliability::RELIABLE, $receiptId);
	}

	public function close(string $reason = "unknown reason") : void{
		$this->server->closeSession($this->sessionId, DisconnectReason::SERVER_DISCONNECT);
	}
}
