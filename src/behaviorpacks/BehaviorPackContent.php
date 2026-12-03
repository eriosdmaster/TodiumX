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

use Ahc\Json\Comment as CommentedJsonDecoder;
use pocketmine\behaviorpacks\file\PackFileProvider;
use function array_keys;
use function basename;
use function count;
use function in_array;
use function is_array;
use function pathinfo;
use function str_ends_with;
use function strtolower;
use function substr;
use const PATHINFO_FILENAME;

/**
 * Index of the data-driven content shipped inside a behavior pack.
 *
 * Content is indexed lazily from the manifest: nothing is parsed until a category is actually requested, so an
 * invalid entity definition doesn't prevent a pack from loading.
 */
final class BehaviorPackContent{
	/**
	 * Maps a content category to the directory it lives in, relative to the pack root.
	 */
	public const CATEGORIES = [
		"entities" => "entities",
		"blocks" => "blocks",
		"items" => "items",
		"recipes" => "recipes",
		"loot_tables" => "loot_tables",
		"functions" => "functions",
		"structures" => "structures",
		"spawn_rules" => "spawn_rules",
		"trading" => "trading",
		"dialogue" => "dialogue",
		"animations" => "animations",
		"animation_controllers" => "animation_controllers",
		"models" => "models",
		"particles" => "particles",
		"sounds" => "sounds",
		"texts" => "texts",
		"voxel_shapes" => "voxel_shapes",
		"jigsaw_structures" => "jigsaw_structures",
		"feature_rules" => "feature_rules",
		"biomes" => "biomes",
		"scripts" => "scripts",
	];

	private const NON_JSON_CATEGORIES = ["functions", "structures", "scripts"];

	/** @var array<string, string[]> category => list of pack-relative file paths */
	private array $files = [];

	/** @var array<string, array<string, mixed>> cache of decoded JSON documents, keyed by path */
	private array $jsonCache = [];

	/** @var array<string, string> path => error message */
	private array $jsonErrors = [];

	private readonly string $packName;

	public function __construct(
		private readonly PackFileProvider $fileProvider,
		string $packName
	){
		$this->packName = $packName;
		$this->index();
	}

	private function index() : void{
		foreach(self::CATEGORIES as $category => $directory){
			$listed = $this->fileProvider->listFiles($directory);
			if(count($listed) === 0){
				continue;
			}
			$this->files[$category] = $listed;
		}
	}

	/**
	 * Returns the categories which contain at least one file.
	 *
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getCategories() : array{
		return array_keys($this->files);
	}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getFiles(string $category) : array{
		return $this->files[$category] ?? [];
	}

	/**
	 * Maps pack-relative paths to identifiers, e.g. "entities/zombie.json" => "zombie".
	 *
	 * @return array<string, string>
	 */
	public function getIdentifiers(string $category) : array{
		$result = [];
		foreach($this->getFiles($category) as $path){
			$result[$path] = self::identifierForPath($path);
		}
		return $result;
	}

	public function identifierForFile(string $path) : string{
		return self::identifierForPath($path);
	}

	private static function identifierForPath(string $path) : string{
		$name = basename($path);
		if(str_ends_with($name, ".json")){
			return substr($name, 0, -5);
		}
		return pathinfo($name, PATHINFO_FILENAME);
	}

	public function hasFile(string $path) : bool{
		return $this->fileProvider->hasFile($path);
	}

	public function readFile(string $path) : string{
		return $this->fileProvider->readFile($path);
	}

	/**
	 * Reads and decodes a JSON document from the pack.
	 *
	 * @return mixed[]
	 *
	 * @throws BehaviorPackException if the file is missing or does not contain valid JSON
	 */
	public function getJson(string $path) : array{
		if(isset($this->jsonCache[$path])){
			return $this->jsonCache[$path];
		}
		if(isset($this->jsonErrors[$path])){
			throw new BehaviorPackException("Invalid JSON in \"$path\" of pack $this->packName: " . $this->jsonErrors[$path]);
		}
		try{
			//decode to arrays for plugin ergonomics: nested objects are much easier to consume as arrays
			$data = (new CommentedJsonDecoder())->decode($this->fileProvider->readFile($path), true);
		}catch(\RuntimeException $e){
			$this->jsonErrors[$path] = $e->getMessage();
			throw new BehaviorPackException("Invalid JSON in \"$path\" of pack $this->packName: " . $e->getMessage(), 0, $e);
		}
		if(!is_array($data)){
			$this->jsonErrors[$path] = "Expected a JSON object or array";
			throw new BehaviorPackException("Invalid JSON in \"$path\" of pack $this->packName: expected an object or array");
		}
		/** @var array<string, mixed> $data */
		$this->jsonCache[$path] = $data;
		return $data;
	}

	/**
	 * Decodes every JSON document in a category and returns a map of identifier => contents.
	 *
	 * Files that fail to parse are collected in {@link BehaviorPackContent::getValidationErrors()} and skipped.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function getAllJson(string $category) : array{
		$result = [];
		foreach($this->getFiles($category) as $path){
			try{
				$result[self::identifierForPath($path)] = $this->getJson($path);
			}catch(BehaviorPackException){
				//recorded in $this->jsonErrors
			}
		}
		return $result;
	}

	/**
	 * @return array<string, string> path => error message, across all categories
	 */
	public function getValidationErrors() : array{
		foreach($this->files as $category => $paths){
			if(in_array($category, self::NON_JSON_CATEGORIES, true)){
				continue;
			}
			foreach($paths as $path){
				if(str_ends_with(strtolower($path), ".json") && !isset($this->jsonCache[$path]) && !isset($this->jsonErrors[$path])){
					try{
						$this->getJson($path);
					}catch(BehaviorPackException){
						//recorded
					}
				}
			}
		}
		return $this->jsonErrors;
	}

	/**
	 * Returns the pack's icon (pack_icon.png) if present, as a pack-relative path.
	 */
	public function getIconPath() : ?string{
		foreach(["pack_icon.png", "pack_icon.jpg", "pack_icon.jpeg"] as $candidate){
			if($this->fileProvider->hasFile($candidate)){
				return $candidate;
			}
		}
		return null;
	}

	/**
	 * Returns every JavaScript file found under scripts/.
	 *
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getScriptFiles() : array{
		return $this->getFiles("scripts");
	}

	/**
	 * Returns the translation files of the pack (texts/*.lang, texts/*.json).
	 *
	 * @return string[]
	 */
	public function getLanguageFiles() : array{
		$result = [];
		foreach($this->getFiles("texts") as $path){
			$lower = strtolower($path);
			if(str_ends_with($lower, ".lang") || str_ends_with($lower, ".json")){
				$result[] = $path;
			}
		}
		return $result;
	}

	public function hasContent() : bool{
		return count($this->files) > 0;
	}

	/**
	 * Returns the total number of files across all indexed categories.
	 */
	public function getFileCount() : int{
		$count = 0;
		foreach($this->files as $paths){
			$count += count($paths);
		}
		return $count;
	}
}
