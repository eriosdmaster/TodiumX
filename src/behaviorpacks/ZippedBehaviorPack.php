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

use pocketmine\behaviorpacks\file\PackFileProvider;
use pocketmine\behaviorpacks\file\ZipFileProvider;
use pocketmine\utils\Utils;
use function filesize;
use function fclose;
use function feof;
use function fopen;
use function fread;
use function fseek;
use function hash_file;
use function is_file;

/**
 * A behavior pack stored as a .mcpack, .mcaddon or .zip archive.
 */
final class ZippedBehaviorPack implements BehaviorPack{
	private BehaviorPackManifest $manifest;
	private BehaviorPackContent $content;
	private ?string $sha256 = null;

	/** @var resource */
	private $fileResource;

	/**
	 * @param string $zipPath   Path to the archive
	 * @param string $nestedDir Directory inside the archive containing the pack, as returned by
	 *                          {@link ZipFileProvider::findManifestRoot()}; use "" for the archive root.
	 *
	 * @throws BehaviorPackException
	 */
	public function __construct(
		private readonly string $zipPath,
		private readonly string $nestedDir = ""
	){
		if(!is_file($this->zipPath)){
			throw new BehaviorPackException("File not found: $this->zipPath");
		}
		$size = filesize($this->zipPath);
		if($size === false || $size === 0){
			throw new BehaviorPackException("Empty or unreadable archive: $this->zipPath");
		}

		$provider = new ZipFileProvider($this->zipPath, $this->nestedDir);
		$manifestPath = "manifest.json";
		if(!$provider->hasFile($manifestPath)){
			throw new BehaviorPackException("manifest.json not found in " . ($this->nestedDir === "" ? "the archive root" : $this->nestedDir));
		}
		$manifest = BehaviorPackManifest::fromJson($provider->readFile($manifestPath), $this->zipPath . "/manifest.json");
		$this->manifest = $manifest;
		$this->content = new BehaviorPackContent($provider, $manifest->getName());

		$resource = fopen($this->zipPath, "rb");
		if($resource === false){
			throw new BehaviorPackException("Could not open $this->zipPath for reading");
		}
		$this->fileResource = $resource;
	}

	public function __destruct(){
		fclose($this->fileResource);
	}

	public function getPath() : string{
		return $this->zipPath;
	}

	public function getManifest() : BehaviorPackManifest{
		return $this->manifest;
	}

	public function getPackId() : string{
		return $this->manifest->getUuid();
	}

	public function getPackName() : string{
		return $this->manifest->getName();
	}

	public function getPackVersion() : string{
		return $this->manifest->getVersion()->toFullString();
	}

	public function getPackSize() : int{
		$size = filesize($this->zipPath);
		if($size === false){
			throw new \RuntimeException("Could not determine size of $this->zipPath");
		}
		return $size;
	}

	public function getSha256(bool $cached = true) : string{
		if($this->sha256 === null || !$cached){
			$this->sha256 = Utils::assumeNotFalse(hash_file("sha256", $this->zipPath, true), "Failed to compute SHA-256 of $this->zipPath");
		}
		return $this->sha256;
	}

	public function getPackChunk(int $start, int $length) : string{
		if($length < 1){
			throw new \InvalidArgumentException("Pack chunk length must be positive");
		}
		fseek($this->fileResource, $start);
		if(feof($this->fileResource)){
			throw new \InvalidArgumentException("Requested a pack chunk with invalid start offset");
		}
		$data = fread($this->fileResource, $length);
		if($data === false){
			throw new \RuntimeException("Failed to read pack chunk");
		}
		return $data;
	}

	public function getContent() : BehaviorPackContent{
		return $this->content;
	}

	public function hasScripts() : bool{
		return $this->manifest->hasScripts();
	}

	/**
	 * Directory inside the archive that contains the pack, or "" for the archive root.
	 */
	public function getNestedDir() : string{
		return $this->nestedDir;
	}
}
