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

namespace pocketmine\behaviorpacks\script;

/**
 * A pluggable JavaScript runtime for behavior pack scripts.
 *
 * The server core does not ship an engine. A plugin that embeds one (for example a V8 binding, or a bridge to an
 * external Node.js process) can implement this interface and hand it to
 * {@link ScriptRuntimeManager::setRuntime()}; TodiumX will then load script packs into it and tick it every server tick.
 *
 * Runtimes are responsible for sandboxing: packs are untrusted content, and `capabilities` such as `script_eval`
 * should not be granted unconditionally.
 */
interface ScriptRuntime{
	/**
	 * Name reported in logs, e.g. "v8" or "node".
	 */
	public function getName() : string;

	/**
	 * Loads a pack's script entry point. Called once per pack, in dependency order.
	 *
	 * @throws \RuntimeException if the script could not be loaded
	 */
	public function load(ScriptPack $pack) : void;

	/**
	 * Called once per server tick.
	 */
	public function tick(int $currentTick) : void;

	/**
	 * Stops all scripts and releases resources.
	 */
	public function close() : void;
}
