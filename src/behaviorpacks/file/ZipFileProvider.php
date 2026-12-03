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
use function array_unique;
use function array_values;
use function count;
use function ltrim;
use function sort;
use function str_contains;
use function str_ends_with;
use function str_replace;
use function str_starts_with;
use function strlen;
use function substr;
use function trim;
use function usort;

/**
 * Reads pack contents out of a zip archive (.mcpack, .mcaddon, .zip).
 *
 * A pack is not necessarily at the archive root: game-produced add-ons often wrap each pack in its own folder. The
 * provider therefore works relative to a prefix which is set to the directory containing the pack's manifest.json.
 */
final class ZipFileProvider implements PackFileProvider{
	private \ZipArchive $archive;

	public function __construct(
		string $zipPath,
		private readonly string $prefix = ""
	){
		$this->archive = new \ZipArchive();
		if(($result = $this->archive->open($zipPath)) !== true){
			throw new BehaviorPackException("Encountered ZipArchive error code $result while trying to open $zipPath");
		}
	}

	public function __destruct(){
		$this->archive->close();
	}

	/**
	 * Locates the shallowest manifest.json in an archive and returns the directory prefix it lives in ("" for the
	 * archive root, "pack/" for a nested pack).
	 *
	 * @throws BehaviorPackException if the archive contains no manifest.json
	 */
	public static function findManifestRoot(string $zipPath) : string{
		$archive = new \ZipArchive();
		if(($result = $archive->open($zipPath)) !== true){
			throw new BehaviorPackException("Encountered ZipArchive error code $result while trying to open $zipPath");
		}
		$found = self::findManifestRootIn($archive);
		$archive->close();
		if($found === null){
			throw new BehaviorPackException("manifest.json not found in the archive");
		}
		return $found;
	}

	/**
	 * Lists every directory prefix in an archive that contains a manifest.json, shallowest first. Used for .mcaddon
	 * archives that bundle several packs.
	 *
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public static function findManifestRoots(string $zipPath) : array{
		$archive = new \ZipArchive();
		if(($result = $archive->open($zipPath)) !== true){
			throw new BehaviorPackException("Encountered ZipArchive error code $result while trying to open $zipPath");
		}
		$roots = [];
		for($i = 0; $i < $archive->numFiles; ++$i){
			$name = $archive->getNameIndex($i);
			if($name === false || str_ends_with($name, "/")){
				continue;
			}
			$normalized = str_replace("\\", "/", $name);
			if($normalized === "manifest.json"){
				$roots[] = "";
			}elseif(str_ends_with($normalized, "/manifest.json")){
				$roots[] = substr($normalized, 0, -strlen("manifest.json"));
			}
		}
		$archive->close();
		$roots = array_values(array_unique($roots));
		usort($roots, static fn(string $a, string $b) => strlen($a) <=> strlen($b));
		return $roots;
	}

	private static function findManifestRootIn(\ZipArchive $archive) : ?string{
		$candidates = [];
		for($i = 0; $i < $archive->numFiles; ++$i){
			$name = $archive->getNameIndex($i);
			if($name === false || str_ends_with($name, "/")){
				continue;
			}
			$normalized = str_replace("\\", "/", $name);
			if($normalized === "manifest.json"){
				return "";
			}
			if(str_ends_with($normalized, "/manifest.json")){
				$candidates[] = substr($normalized, 0, -strlen("manifest.json"));
			}
		}
		if(count($candidates) === 0){
			return null;
		}
		//shallowest wins, so that a nested pack doesn't shadow the real root
		usort($candidates, static fn(string $a, string $b) => strlen($a) <=> strlen($b));
		return $candidates[0];
	}

	private function resolve(string $path) : string{
		$path = ltrim($path, "/");
		if(str_contains($path, "..")){
			throw new BehaviorPackException("Invalid pack-relative path \"$path\"");
		}
		return $this->prefix . $path;
	}

	public function hasFile(string $path) : bool{
		try{
			return $this->archive->locateName($this->resolve($path)) !== false;
		}catch(BehaviorPackException){
			return false;
		}
	}

	public function readFile(string $path) : string{
		$data = $this->archive->getFromName($this->resolve($path));
		if($data === false){
			throw new BehaviorPackException("File \"$path\" not found in pack archive");
		}
		return $data;
	}

	public function getFileSize(string $path) : int{
		$stat = $this->archive->statName($this->resolve($path));
		if($stat === false){
			throw new BehaviorPackException("Could not determine size of \"$path\" in pack archive");
		}
		return $stat["size"];
	}

	public function listFiles(string $directory = "") : array{
		$directory = trim($directory, "/");
		$prefix = $this->prefix . ($directory === "" ? "" : $directory . "/");
		$result = [];
		for($i = 0; $i < $this->archive->numFiles; ++$i){
			$name = $this->archive->getNameIndex($i);
			if($name === false){
				continue;
			}
			$normalized = str_replace("\\", "/", $name);
			if(str_ends_with($normalized, "/") || !str_starts_with($normalized, $prefix)){
				continue;
			}
			$relative = substr($normalized, strlen($prefix));
			if($relative === "" || str_contains($relative, "..")){
				continue;
			}
			$result[] = $relative;
		}
		sort($result, SORT_STRING);
		return $result;
	}
}
