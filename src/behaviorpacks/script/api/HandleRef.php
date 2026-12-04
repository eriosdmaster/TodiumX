<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks\script\api;

/**
 * A reference to a live server object crossing the script bridge.
 *
 * Handlers receive these for `this` objects and for arguments that were revived into script class instances,
 * and create them (via GameplayApi serializers) to hand live objects back to scripts.
 */
final class HandleRef{
	public function __construct(
		private readonly string $handle,
		private readonly string $class,
		private readonly array $data = []
	){}

	public function getHandle() : string{
		return $this->handle;
	}

	public function getClass() : string{
		return $this->class;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getData() : array{
		return $this->data;
	}

	/**
	 * Wire representation revived by the generated JS side.
	 *
	 * @return array<string, mixed>
	 */
	public function toWire() : array{
		return [
			ScriptApiDispatcher::REF_MARKER => [
				"handle" => $this->handle,
				"class" => $this->class,
				"data" => ScriptApiDispatcher::serialize($this->data),
			],
		];
	}
}
