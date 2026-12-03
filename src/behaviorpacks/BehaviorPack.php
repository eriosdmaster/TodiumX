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

use pocketmine\resourcepacks\ResourcePack;

/**
 * A behavior pack loaded by the server.
 *
 * Behavior packs provide data-driven content (entities, blocks, items, recipes, loot tables, etc.) and optionally
 * scripts. TodiumX does not implement the full Bedrock gameplay engine, so pack content is indexed and exposed
 * through {@link BehaviorPackContent} and the plugin API rather than being executed by the server itself.
 */
interface BehaviorPack extends ResourcePack{
	/**
	 * Filesystem path of the pack (directory or archive).
	 */
	public function getPath() : string;

	public function getManifest() : BehaviorPackManifest;

	/**
	 * The pack UUID from the manifest header.
	 */
	public function getPackId() : string;

	public function getPackName() : string;

	/**
	 * Dotted version string, e.g. "1.0.0".
	 */
	public function getPackVersion() : string;

	/**
	 * Size in bytes of the archive that is sent to clients.
	 */
	public function getPackSize() : int;

	/**
	 * Raw SHA-256 of the archive that is sent to clients.
	 */
	public function getSha256(bool $cached = true) : string;

	/**
	 * Reads a chunk of the archive sent to clients.
	 *
	 * @throws \InvalidArgumentException
	 */
	public function getPackChunk(int $start, int $length) : string;

	public function getContent() : BehaviorPackContent;

	public function hasScripts() : bool;
}
