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
use pocketmine\behaviorpacks\manifest\BehaviorPackDependency;
use pocketmine\behaviorpacks\manifest\BehaviorPackModule;
use pocketmine\behaviorpacks\manifest\BehaviorPackSetting;
use pocketmine\behaviorpacks\version\SemanticVersion;
use pocketmine\behaviorpacks\version\VersionRange;
use Ramsey\Uuid\Uuid;
use function array_is_list;
use function count;
use function get_debug_type;
use function in_array;
use function is_array;
use function is_int;
use function is_string;
use function preg_match;
use function strtolower;

/**
 * Parsed and validated representation of a behavior pack's manifest.json.
 *
 * Parsing is intentionally more permissive than the game's own loader: comments and trailing commas are accepted,
 * missing optional fields get sensible defaults, and anything unknown is reported as a warning instead of being
 * dropped silently.
 */
final class BehaviorPackManifest{
	public const DEFAULT_FORMAT_VERSION = 1;
	public const SUPPORTED_FORMAT_VERSIONS = [1, 2, 3];

	/**
	 * @param list<BehaviorPackModule>     $modules
	 * @param list<BehaviorPackDependency> $dependencies
	 * @param list<BehaviorPackSetting>    $settings
	 * @param list<string>                 $capabilities
	 * @param list<string>                 $subpacks
	 * @param list<string>                 $warnings
	 * @param array<string, mixed>         $metadata
	 */
	private function __construct(
		private readonly string $uuid,
		private readonly string $name,
		private readonly string $description,
		private readonly SemanticVersion $version,
		private readonly int $formatVersion,
		private readonly ?SemanticVersion $minEngineVersion,
		private readonly array $modules,
		private readonly array $dependencies,
		private readonly array $settings,
		private readonly array $capabilities,
		private readonly array $subpacks,
		private readonly array $metadata,
		private readonly string $source,
		private readonly array $warnings
	){}

	/**
	 * @throws BehaviorPackException if the manifest is missing required data or is malformed
	 */
	public static function fromJson(string $json, string $source = "manifest.json") : self{
		$warnings = [];

		try{
			$data = (new CommentedJsonDecoder())->decode($json);
		}catch(\RuntimeException $e){
			throw new BehaviorPackException("Failed to parse $source: " . $e->getMessage(), 0, $e);
		}
		if(!($data instanceof \stdClass)){
			throw new BehaviorPackException("$source should contain a JSON object, not " . get_debug_type($data));
		}
		/** @var array<string, mixed> $root */
		$root = (array) $data;

		$formatVersion = self::DEFAULT_FORMAT_VERSION;
		if(isset($root["format_version"])){
			if(is_int($root["format_version"])){
				$formatVersion = $root["format_version"];
			}else{
				$warnings[] = "format_version should be an integer, got " . get_debug_type($root["format_version"]);
			}
		}else{
			$warnings[] = "format_version is missing, assuming $formatVersion";
		}
		if(!in_array($formatVersion, self::SUPPORTED_FORMAT_VERSIONS, true)){
			$warnings[] = "Unsupported manifest format_version $formatVersion, loading anyway";
		}

		if(!isset($root["header"])){
			throw new BehaviorPackException("$source is missing the required \"header\" section");
		}
		if(!is_array($root["header"]) && !($root["header"] instanceof \stdClass)){
			throw new BehaviorPackException("$source: \"header\" should be an object");
		}
		/** @var array<string, mixed> $header */
		$header = (array) $root["header"];

		$uuid = self::requireString($header, "uuid", "$source header");
		if(!Uuid::isValid($uuid)){
			throw new BehaviorPackException("$source: invalid pack UUID \"$uuid\"");
		}
		$uuid = strtolower($uuid);

		$name = self::requireString($header, "name", "$source header");
		$description = isset($header["description"]) && is_string($header["description"]) ? $header["description"] : "";

		if(!isset($header["version"])){
			throw new BehaviorPackException("$source: header is missing the required \"version\" field");
		}
		$version = self::parseVersion($header["version"], "$source header version");

		$minEngineVersion = null;
		if(isset($header["min_engine_version"])){
			try{
				$minEngineVersion = self::parseVersion($header["min_engine_version"], "$source header min_engine_version");
			}catch(BehaviorPackException $e){
				$warnings[] = $e->getMessage();
			}
		}

		if(!isset($root["modules"])){
			throw new BehaviorPackException("$source is missing the required \"modules\" array");
		}
		$modules = [];
		foreach(self::requireList($root["modules"], "$source modules") as $i => $entry){
			$modules[] = self::parseModule($entry, "$source modules[$i]");
		}
		if(count($modules) === 0){
			throw new BehaviorPackException("$source: at least one module is required");
		}

		$dependencies = [];
		if(isset($root["dependencies"])){
			foreach(self::requireList($root["dependencies"], "$source dependencies") as $i => $entry){
				$dependencies[] = self::parseDependency($entry, "$source dependencies[$i]", $warnings);
			}
		}

		$settings = [];
		if(isset($root["settings"])){
			foreach(self::requireList($root["settings"], "$source settings") as $i => $entry){
				$setting = self::parseSetting($entry, "$source settings[$i]", $warnings);
				if($setting !== null){
					$settings[] = $setting;
				}
			}
		}

		$capabilities = [];
		if(isset($root["capabilities"])){
			foreach(self::requireList($root["capabilities"], "$source capabilities") as $i => $entry){
				if(!is_string($entry)){
					$warnings[] = "$source capabilities[$i] should be a string";
					continue;
				}
				$capabilities[] = $entry;
			}
		}

		$subpacks = [];
		if(isset($root["subpacks"])){
			foreach(self::requireList($root["subpacks"], "$source subpacks") as $i => $entry){
				if(!is_array($entry) && !($entry instanceof \stdClass)){
					$warnings[] = "$source subpacks[$i] should be an object";
					continue;
				}
				$entry = (array) $entry;
				if(isset($entry["folder_name"]) && is_string($entry["folder_name"])){
					$subpacks[] = $entry["folder_name"];
				}else{
					$warnings[] = "$source subpacks[$i] is missing folder_name";
				}
			}
		}

		$metadata = [];
		if(isset($root["metadata"])){
			if(is_array($root["metadata"]) || $root["metadata"] instanceof \stdClass){
				/** @var array<string, mixed> $metadata */
				$metadata = (array) $root["metadata"];
			}else{
				$warnings[] = "$source metadata should be an object";
			}
		}

		return new self(
			$uuid,
			$name,
			$description,
			$version,
			$formatVersion,
			$minEngineVersion,
			$modules,
			$dependencies,
			$settings,
			$capabilities,
			$subpacks,
			$metadata,
			$source,
			$warnings
		);
	}

	/**
	 * @param array<string, mixed> $header
	 */
	private static function requireString(array $header, string $key, string $context) : string{
		if(!isset($header[$key])){
			throw new BehaviorPackException("$context is missing the required \"$key\" field");
		}
		if(!is_string($header[$key])){
			throw new BehaviorPackException("$context: \"$key\" should be a string, got " . get_debug_type($header[$key]));
		}
		if($header[$key] === ""){
			throw new BehaviorPackException("$context: \"$key\" must not be empty");
		}
		return $header[$key];
	}

	/**
	 * @return list<mixed>
	 */
	private static function requireList(mixed $value, string $context) : array{
		if(!is_array($value) || !array_is_list($value)){
			throw new BehaviorPackException("$context should be an array, got " . get_debug_type($value));
		}
		return $value;
	}

	/**
	 * @throws BehaviorPackException
	 */
	private static function parseVersion(mixed $value, string $context) : SemanticVersion{
		try{
			return SemanticVersion::fromManifestValue($value);
		}catch(\InvalidArgumentException $e){
			throw new BehaviorPackException("$context: " . $e->getMessage(), 0, $e);
		}
	}

	/**
	 * @throws BehaviorPackException
	 */
	private static function parseModule(mixed $entry, string $context) : BehaviorPackModule{
		if(!is_array($entry) && !($entry instanceof \stdClass)){
			throw new BehaviorPackException("$context should be an object");
		}
		/** @var array<string, mixed> $data */
		$data = (array) $entry;

		$type = self::requireString($data, "type", $context);
		$uuid = self::requireString($data, "uuid", $context);
		if(!isset($data["version"])){
			throw new BehaviorPackException("$context is missing the required \"version\" field");
		}
		$version = self::parseVersion($data["version"], "$context version");

		$scriptTypes = [BehaviorPackModule::TYPE_SCRIPT, BehaviorPackModule::TYPE_JAVASCRIPT];
		if(in_array($type, $scriptTypes, true) && (!isset($data["entry"]) || !is_string($data["entry"]) || $data["entry"] === "")){
			throw new BehaviorPackException("$context: script modules require a non-empty \"entry\" path");
		}

		$entryPath = isset($data["entry"]) && is_string($data["entry"]) ? $data["entry"] : null;
		$language = isset($data["language"]) && is_string($data["language"]) ? $data["language"] : null;
		$description = isset($data["description"]) && is_string($data["description"]) ? $data["description"] : null;

		return new BehaviorPackModule($type, $uuid, $version, $entryPath, $language, $description);
	}

	/**
	 * @param list<string> $warnings
	 * @throws BehaviorPackException
	 */
	private static function parseDependency(mixed $entry, string $context, array &$warnings) : BehaviorPackDependency{
		if(!is_array($entry) && !($entry instanceof \stdClass)){
			throw new BehaviorPackException("$context should be an object");
		}
		/** @var array<string, mixed> $data */
		$data = (array) $entry;

		if(isset($data["module_name"])){
			if(!is_string($data["module_name"]) || $data["module_name"] === ""){
				throw new BehaviorPackException("$context: module_name should be a non-empty string");
			}
			[$range, $exact] = self::parseDependencyVersion($data["version"] ?? "*", $context);
			return BehaviorPackDependency::scriptModule($data["module_name"], $range, $exact);
		}

		if(isset($data["uuid"])){
			if(!is_string($data["uuid"]) || !Uuid::isValid($data["uuid"])){
				throw new BehaviorPackException("$context: invalid pack UUID");
			}
			[$range, $exact] = self::parseDependencyVersion($data["version"] ?? "*", $context);
			return BehaviorPackDependency::pack(strtolower($data["uuid"]), $range, $exact);
		}

		throw new BehaviorPackException("$context must contain either \"uuid\" or \"module_name\"");
	}

	/**
	 * @return array{VersionRange, SemanticVersion|null}
	 */
	private static function parseDependencyVersion(mixed $value, string $context) : array{
		if(is_string($value) && preg_match('#^\s*[\[\(^~>*<]#', $value) === 1){
			$range = VersionRange::fromString($value);
			return [$range, null];
		}
		try{
			$exact = SemanticVersion::fromManifestValue($value);
			return [VersionRange::exact($exact), $exact];
		}catch(\InvalidArgumentException $e){
			throw new BehaviorPackException("$context: " . $e->getMessage(), 0, $e);
		}
	}

	/**
	 * @param list<string> $warnings
	 * @throws BehaviorPackException
	 */
	private static function parseSetting(mixed $entry, string $context, array &$warnings) : ?BehaviorPackSetting{
		if(!is_array($entry) && !($entry instanceof \stdClass)){
			throw new BehaviorPackException("$context should be an object");
		}
		/** @var array<string, mixed> $data */
		$data = (array) $entry;

		//labels carry neither a name nor a default value; the game skips them
		if(!isset($data["name"]) || !isset($data["default"])){
			return null;
		}
		if(!is_string($data["name"]) || $data["name"] === ""){
			throw new BehaviorPackException("$context: setting name should be a non-empty string");
		}
		$label = isset($data["label"]) && is_string($data["label"]) ? $data["label"] : null;
		try{
			return BehaviorPackSetting::fromValue($data["name"], $data["default"], $label);
		}catch(\InvalidArgumentException $e){
			$warnings[] = "$context: " . $e->getMessage();
			return null;
		}
	}

	public function getUuid() : string{
		return $this->uuid;
	}

	public function getName() : string{
		return $this->name;
	}

	public function getDescription() : string{
		return $this->description;
	}

	public function getVersion() : SemanticVersion{
		return $this->version;
	}

	public function getFormatVersion() : int{
		return $this->formatVersion;
	}

	public function getMinEngineVersion() : ?SemanticVersion{
		return $this->minEngineVersion;
	}

	/**
	 * @return list<BehaviorPackModule>
	 */
	public function getModules() : array{
		return $this->modules;
	}

	/**
	 * @return list<BehaviorPackModule>
	 */
	public function getScriptModules() : array{
		$result = [];
		foreach($this->modules as $module){
			if($module->isScript()){
				$result[] = $module;
			}
		}
		return $result;
	}

	/**
	 * @return list<BehaviorPackDependency>
	 */
	public function getDependencies() : array{
		return $this->dependencies;
	}

	/**
	 * Pack dependencies, i.e. entries referring to another pack by UUID.
	 *
	 * @return list<BehaviorPackDependency>
	 */
	public function getPackDependencies() : array{
		$result = [];
		foreach($this->dependencies as $dependency){
			if($dependency->isPack()){
				$result[] = $dependency;
			}
		}
		return $result;
	}

	/**
	 * Script module dependencies, e.g. @minecraft/server.
	 *
	 * @return list<BehaviorPackDependency>
	 */
	public function getScriptModuleDependencies() : array{
		$result = [];
		foreach($this->dependencies as $dependency){
			if($dependency->isScriptModule()){
				$result[] = $dependency;
			}
		}
		return $result;
	}

	/**
	 * @return list<BehaviorPackSetting>
	 */
	public function getSettings() : array{
		return $this->settings;
	}

	public function getSetting(string $name) : ?BehaviorPackSetting{
		foreach($this->settings as $setting){
			if($setting->getName() === $name){
				return $setting;
			}
		}
		return null;
	}

	/**
	 * @return list<string>
	 */
	public function getCapabilities() : array{
		return $this->capabilities;
	}

	public function hasCapability(string $capability) : bool{
		return in_array($capability, $this->capabilities, true);
	}

	/**
	 * @return list<string>
	 */
	public function getSubpacks() : array{
		return $this->subpacks;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getMetadata() : array{
		return $this->metadata;
	}

	/**
	 * Warnings produced while parsing. These do not prevent loading.
	 *
	 * @return list<string>
	 */
	public function getWarnings() : array{
		return $this->warnings;
	}

	public function getSource() : string{
		return $this->source;
	}

	/**
	 * Returns true if the manifest declares at least one script module.
	 */
	public function hasScripts() : bool{
		return count($this->getScriptModules()) > 0;
	}

	/**
	 * Returns true if the manifest declares at least one data module, i.e. it is a behavior/addon pack rather than a
	 * pure resource pack.
	 */
	public function hasDataModules() : bool{
		foreach($this->modules as $module){
			if($module->getType() === BehaviorPackModule::TYPE_DATA){
				return true;
			}
		}
		return false;
	}

	public function __toString() : string{
		return "$this->name ($this->uuid) v" . $this->version->toString();
	}
}
