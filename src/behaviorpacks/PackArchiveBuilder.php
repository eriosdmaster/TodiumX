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

use function is_dir;
use function is_file;
use function scandir;
use function sort;
use function str_replace;
use const DIRECTORY_SEPARATOR;
use const SCANDIR_SORT_ASCENDING;

/**
 * Builds a deterministic zip archive from a behavior pack directory, so that directory packs can be sent to clients
 * in the same way as archived packs.
 *
 * Determinism matters: the archive's SHA-256 is advertised to clients and used to decide whether the client already
 * has a copy of the pack. A stable timestamp and a sorted file list keep the hash identical between builds.
 */
final class PackArchiveBuilder{
	/** 1980-01-01T00:00:00Z, the earliest timestamp representable in a zip file */
	private const FIXED_TIMESTAMP = 315532800;

	private function __construct(){
		//NOOP
	}

	/**
	 * @throws BehaviorPackException
	 */
	public static function build(string $sourceDirectory, string $targetZip) : void{
		if(!is_dir($sourceDirectory)){
			throw new BehaviorPackException("Pack directory $sourceDirectory does not exist");
		}

		$zip = new \ZipArchive();
		if(($result = $zip->open($targetZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE)) !== true){
			throw new BehaviorPackException("Could not create pack archive $targetZip (ZipArchive error $result)");
		}

		try{
			$files = [];
			self::collect($sourceDirectory, "", $files);
			sort($files, SORT_STRING);
			foreach($files as $relativePath){
				$absolutePath = $sourceDirectory . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $relativePath);
				if(!$zip->addFile($absolutePath, $relativePath)){
					throw new BehaviorPackException("Could not add \"$relativePath\" to $targetZip");
				}
				$zip->setCompressionName($relativePath, \ZipArchive::CM_DEFLATE);
				$zip->setMtimeName($relativePath, self::FIXED_TIMESTAMP);
			}
		}finally{
			$zip->close();
		}
	}

	/**
	 * @param list<string> $files
	 */
	private static function collect(string $directory, string $prefix, array &$files) : void{
		$entries = @scandir($directory, SCANDIR_SORT_ASCENDING);
		if($entries === false){
			return;
		}
		foreach($entries as $entry){
			if($entry === "." || $entry === ".."){
				continue;
			}
			$path = $directory . DIRECTORY_SEPARATOR . $entry;
			if(is_dir($path)){
				self::collect($path, $prefix . $entry . "/", $files);
			}elseif(is_file($path)){
				$files[] = $prefix . $entry;
			}
		}
	}
}
