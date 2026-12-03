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

use pocketmine\behaviorpacks\file\DirectoryFileProvider;
use pocketmine\utils\Utils;
use Symfony\Component\Filesystem\Path;
use function file_exists;
use function file_get_contents;
use function filemtime;
use function filesize;
use function fclose;
use function feof;
use function fopen;
use function fread;
use function fseek;
use function hash_file;
use function is_dir;
use function is_file;
use function mkdir;
use function unlink;

/**
 * A behavior pack stored as a plain directory, which is convenient while developing a pack.
 *
 * Because clients can only download zips, the directory is transparently packed into a cached archive the first
 * time the pack is offered to a client.
 */
final class DirectoryBehaviorPack implements BehaviorPack{
	private BehaviorPackManifest $manifest;
	private BehaviorPackContent $content;

	private ?string $archivePath = null;
	private ?string $sha256 = null;

	/** @var resource|null */
	private $fileResource = null;

	/**
	 * @param string $path           Path to the pack directory
	 * @param string $cacheDirectory Directory where generated archives are stored
	 *
	 * @throws BehaviorPackException
	 */
	public function __construct(
		private readonly string $path,
		private readonly string $cacheDirectory
	){
		if(!is_dir($this->path)){
			throw new BehaviorPackException("Pack directory $this->path does not exist");
		}
		$manifestPath = Path::join($this->path, "manifest.json");
		if(!is_file($manifestPath)){
			throw new BehaviorPackException("manifest.json not found in $this->path");
		}
		$data = file_get_contents($manifestPath);
		if($data === false){
			throw new BehaviorPackException("Could not read $manifestPath");
		}
		$this->manifest = BehaviorPackManifest::fromJson($data, $manifestPath);
		$this->content = new BehaviorPackContent(new DirectoryFileProvider($this->path), $this->manifest->getName());
	}

	public function __destruct(){
		if($this->fileResource !== null){
			fclose($this->fileResource);
		}
	}

	public function getPath() : string{
		return $this->path;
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

	/**
	 * Builds (or reuses) the archive that clients download for this directory pack.
	 *
	 * @throws BehaviorPackException
	 */
	private function ensureArchive() : string{
		if($this->archivePath !== null){
			return $this->archivePath;
		}
		if(!is_dir($this->cacheDirectory) && !@mkdir($this->cacheDirectory, 0777, true) && !is_dir($this->cacheDirectory)){
			throw new BehaviorPackException("Could not create behavior pack cache directory $this->cacheDirectory");
		}
		$archivePath = Path::join($this->cacheDirectory, $this->getPackId() . "_" . $this->getPackVersion() . ".zip");
		$rebuild = true;
		if(is_file($archivePath)){
			$archiveTime = filemtime($archivePath);
			$manifestTime = filemtime(Path::join($this->path, "manifest.json"));
			$rebuild = $archiveTime === false || $manifestTime === false || $manifestTime > $archiveTime;
		}
		if($rebuild){
			PackArchiveBuilder::build($this->path, $archivePath);
			$this->sha256 = null;
		}
		$this->archivePath = $archivePath;
		return $archivePath;
	}

	private function getFileResource(){
		if($this->fileResource === null){
			$resource = fopen($this->ensureArchive(), "rb");
			if($resource === false){
				throw new BehaviorPackException("Could not open generated archive for pack $this->path");
			}
			$this->fileResource = $resource;
		}
		return $this->fileResource;
	}

	public function getPackSize() : int{
		$size = filesize($this->ensureArchive());
		if($size === false){
			throw new \RuntimeException("Could not determine size of generated pack archive");
		}
		return $size;
	}

	public function getSha256(bool $cached = true) : string{
		if($this->sha256 === null || !$cached){
			$this->sha256 = Utils::assumeNotFalse(
				hash_file("sha256", $this->ensureArchive(), true),
				"Failed to compute SHA-256 of generated pack archive"
			);
		}
		return $this->sha256;
	}

	public function getPackChunk(int $start, int $length) : string{
		if($length < 1){
			throw new \InvalidArgumentException("Pack chunk length must be positive");
		}
		$resource = $this->getFileResource();
		fseek($resource, $start);
		if(feof($resource)){
			throw new \InvalidArgumentException("Requested a pack chunk with invalid start offset");
		}
		$data = fread($resource, $length);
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
	 * Removes the cached archive, if one was generated. The next client download will rebuild it.
	 */
	public function invalidateCache() : void{
		if($this->fileResource !== null){
			fclose($this->fileResource);
			$this->fileResource = null;
		}
		if($this->archivePath !== null && file_exists($this->archivePath)){
			@unlink($this->archivePath);
		}
		$this->archivePath = null;
		$this->sha256 = null;
	}
}
