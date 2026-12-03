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

namespace pocketmine\behaviorpacks\file;

use pocketmine\behaviorpacks\BehaviorPackException;

/**
 * Abstracts access to the files inside a behavior pack, which may be a directory on disk or an archive.
 */
interface PackFileProvider{
	/**
	 * Returns true if the given path (relative to the pack root, using forward slashes) exists and is a file.
	 */
	public function hasFile(string $path) : bool;

	/**
	 * Reads the complete contents of a file.
	 *
	 * @throws BehaviorPackException
	 */
	public function readFile(string $path) : string;

	/**
	 * Returns the size in bytes of a file.
	 *
	 * @throws BehaviorPackException
	 */
	public function getFileSize(string $path) : int;

	/**
	 * Lists all files below the given directory, recursively. Paths are relative to the pack root and use forward
	 * slashes, e.g. "entities/zombie.json".
	 *
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function listFiles(string $directory = "") : array;
}
