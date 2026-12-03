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
use pocketmine\utils\Filesystem;
use function filesize;
use function is_dir;
use function is_file;
use function rtrim;
use function scandir;
use function sort;
use function str_contains;
use function str_replace;
use function trim;
use const DIRECTORY_SEPARATOR;

/**
 * Reads pack contents straight from a directory on disk. Used for packs that are being edited by a developer.
 */
final class DirectoryFileProvider implements PackFileProvider{
	public function __construct(
		private readonly string $root
	){
		if(!is_dir($this->root)){
			throw new BehaviorPackException("Pack directory $root does not exist");
		}
	}

	private function resolve(string $path) : string{
		//reject path traversal attempts
		if(str_contains($path, "..")){
			throw new BehaviorPackException("Invalid pack-relative path \"$path\"");
		}
		return rtrim($this->root, "/\\") . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $path);
	}

	public function hasFile(string $path) : bool{
		try{
			return is_file($this->resolve($path));
		}catch(BehaviorPackException){
			return false;
		}
	}

	public function readFile(string $path) : string{
		$resolved = $this->resolve($path);
		if(!is_file($resolved)){
			throw new BehaviorPackException("File \"$path\" not found in pack");
		}
		try{
			return Filesystem::fileGetContents($resolved);
		}catch(\RuntimeException $e){
			throw new BehaviorPackException("Could not read \"$path\": " . $e->getMessage(), 0, $e);
		}
	}

	public function getFileSize(string $path) : int{
		$resolved = $this->resolve($path);
		$size = @filesize($resolved);
		if($size === false){
			throw new BehaviorPackException("Could not determine size of \"$path\"");
		}
		return $size;
	}

	public function listFiles(string $directory = "") : array{
		$directory = trim($directory, "/");
		$base = $this->resolve($directory === "" ? "." : $directory);
		if(!is_dir($base)){
			return [];
		}
		$result = [];
		$this->scan($base, $directory === "" ? "" : $directory . "/", $result);
		sort($result, SORT_STRING);
		return $result;
	}

	/**
	 * @param list<string> $result
	 */
	private function scan(string $absolute, string $prefix, array &$result) : void{
		$entries = @scandir($absolute, SCANDIR_SORT_ASCENDING);
		if($entries === false){
			return;
		}
		foreach($entries as $entry){
			if($entry === "." || $entry === ".."){
				continue;
			}
			$path = $absolute . DIRECTORY_SEPARATOR . $entry;
			if(is_dir($path)){
				$this->scan($path, $prefix . $entry . "/", $result);
			}elseif(is_file($path)){
				$result[] = $prefix . $entry;
			}
		}
	}
}
