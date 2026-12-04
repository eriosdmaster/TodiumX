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

use pocketmine\behaviorpacks\file\ZipFileProvider;
use pocketmine\behaviorpacks\manifest\BehaviorPackSetting;
use pocketmine\behaviorpacks\version\SemanticVersion;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\utils\Config;
use Symfony\Component\Filesystem\Path;
use function array_keys;
use function array_values;
use function basename;
use function copy;
use function count;
use function file_exists;
use function get_debug_type;
use function implode;
use function in_array;
use function is_array;
use function is_dir;
use function is_file;
use function is_int;
use function is_float;
use function is_string;
use function mkdir;
use function scandir;
use function sprintf;
use function str_ends_with;
use function strtolower;
use const DIRECTORY_SEPARATOR;
use const SCANDIR_SORT_ASCENDING;

/**
 * Discovers, validates and tracks the behavior packs available to the server.
 *
 * The flow mirrors the one used by Falcon and by the vanilla game:
 *
 * 1. scan the pack directory and every archive in it
 * 2. parse and validate manifests
 * 3. drop packs with unsatisfied dependencies
 * 4. order the remaining packs so dependencies come first
 * 5. expose the stack to the network layer, which offers the packs to clients
 */
class BehaviorPackManager{
	public const CONFIG_FILE = "behavior_packs.yml";

	private string $path;
	private bool $serverForcePacks = false;
	private bool $enableScripts = false;
	private bool $strictMinEngineVersion = false;

	/** @var array<string, BehaviorPack> lowercase UUID => pack */
	private array $packs = [];

	/** @var string[] lowercase UUIDs in stack order */
	private array $stack = [];

	/** @var array<string, array<string, bool|int|float|string>> pack UUID => setting name => value */
	private array $settingValues = [];

	/** @var list<string> */
	private array $warnings = [];

	/** @var array<string, list<string>> pack UUID => missing dependency descriptions */
	private array $unresolvedDependencies = [];

	private readonly SemanticVersion $serverVersion;

	/**
	 * @param string $path Path to the behavior-packs directory.
	 */
	public function __construct(string $path, private readonly \Logger $logger){
		$this->path = $path;
		$this->serverVersion = SemanticVersion::fromString(ProtocolInfo::MINECRAFT_VERSION_NETWORK);

		if(!file_exists($this->path)){
			$this->logger->debug("Behavior packs path $path does not exist, creating directory");
			@mkdir($this->path, 0777, true);
		}elseif(!is_dir($this->path)){
			throw new \InvalidArgumentException("Behavior packs path $path exists and is not a directory");
		}

		$configPath = Path::join($this->path, self::CONFIG_FILE);
		if(!file_exists($configPath)){
			$default = Path::join(\pocketmine\RESOURCE_PATH, self::CONFIG_FILE);
			if(file_exists($default)){
				copy($default, $configPath);
			}
		}
		$config = new Config($configPath, Config::YAML, []);
		$this->serverForcePacks = (bool) $config->get("force_behavior_packs", false);
		$this->enableScripts = (bool) $config->get("enable_scripts", false);
		$this->strictMinEngineVersion = (bool) $config->get("strict_min_engine_version", false);

		$this->logger->info("Loading behavior packs...");
		$this->reload($config->get("behavior_stack", []));
	}

	/**
	 * Registers an in-memory pack generated at runtime (e.g. the custom content pack) without rescanning the disk.
	 */
	public function registerDynamicPack(DirectoryBehaviorPack $pack) : void{
		$id = strtolower($pack->getPackId());
		if(isset($this->packs[$id])){
			$this->logger->debug("Dynamic behavior pack \"{$pack->getPackName()}\" is already registered");
			return;
		}
		$this->packs[$id] = $pack;
		$this->stack[] = $id;
		$this->collectSettings($pack);
		$this->logger->debug("Registered dynamic behavior pack \"{$pack->getPackName()}\" ({$pack->getPackId()})");
	}

	/**
	 * Rescans the pack directory, replacing the currently loaded packs.
	 *
	 * @param mixed $stack Optional explicit stack (list of directory/file names or pack UUIDs). When empty, every
	 *                     discovered pack is loaded.
	 */
	public function reload(mixed $stack = []) : void{
		$this->packs = [];
		$this->stack = [];
		$this->settingValues = [];
		$this->warnings = [];
		$this->unresolvedDependencies = [];

		$explicitStack = [];
		if(is_array($stack)){
			foreach($stack as $entry){
				if(is_string($entry) && $entry !== ""){
					$explicitStack[] = $entry;
				}
			}
		}elseif($stack !== null && $stack !== []){
			$this->warnings[] = "behavior_stack should be a list of pack names";
		}

		$candidates = $this->discover();

		foreach($candidates as $candidate){
			$pack = $candidate["pack"];
			$id = strtolower($pack->getPackId());
			if(isset($this->packs[$id])){
				$this->warnings[] = "Skipping duplicate behavior pack \"{$candidate["source"]}\": UUID $id is already loaded from " . $this->packs[$id]->getPath();
				continue;
			}
			$this->packs[$id] = $pack;
			foreach($pack->getManifest()->getWarnings() as $warning){
				$this->logger->debug("Behavior pack {$pack->getPackName()}: $warning");
			}
			if($this->strictMinEngineVersion && $pack->getManifest()->getMinEngineVersion() !== null && $pack->getManifest()->getMinEngineVersion()->isNewerThan($this->serverVersion)){
				$this->logger->warning("Behavior pack \"{$pack->getPackName()}\" requires engine version " . $pack->getManifest()->getMinEngineVersion()->toString() . ", but this server runs " . $this->serverVersion->toString());
			}
			$this->collectSettings($pack);
		}

		$this->dropDuplicateScriptModuleOwners();

		if(count($explicitStack) > 0){
			$this->applyExplicitStack($explicitStack);
		}else{
			$this->stack = array_keys($this->packs);
		}

		$this->pruneUnsatisfied();
		$this->sortByDependencies();

		foreach($this->warnings as $warning){
			$this->logger->warning($warning);
		}
		$this->logger->debug("Successfully loaded " . count($this->stack) . " behavior packs");
	}

	/**
	 * @return list<array{source: string, pack: BehaviorPack}>
	 */
	private function discover() : array{
		$result = [];
		$entries = @scandir($this->path, SCANDIR_SORT_ASCENDING);
		if($entries === false){
			return [];
		}
		foreach($entries as $entry){
			if($entry === "." || $entry === ".." || $entry === ".cache" || $entry === self::CONFIG_FILE){
				continue;
			}
			$entryPath = Path::join($this->path, $entry);
			if(is_dir($entryPath)){
				$this->scanDirectory($entryPath, $result);
			}elseif(is_file($entryPath)){
				$this->scanArchive($entryPath, $result);
			}
		}
		return $result;
	}

	/**
	 * @param list<array{source: string, pack: BehaviorPack}> $result
	 */
	private function scanDirectory(string $directory, array &$result) : void{
		if(is_file(Path::join($directory, "manifest.json"))){
			try{
				$result[] = ["source" => $directory, "pack" => new DirectoryBehaviorPack($directory, Path::join($this->path, ".cache", "packs"))];
			}catch(BehaviorPackException $e){
				$this->warnings[] = "Could not load behavior pack at $directory: " . $e->getMessage();
			}
			return;
		}
		//container directory holding several packs, e.g. an extracted add-on
		$entries = @scandir($directory, SCANDIR_SORT_ASCENDING);
		if($entries === false){
			return;
		}
		foreach($entries as $entry){
			if($entry === "." || $entry === ".."){
				continue;
			}
			$path = Path::join($directory, $entry);
			if(is_dir($path)){
				$this->scanDirectory($path, $result);
			}
		}
	}

	/**
	 * @param list<array{source: string, pack: BehaviorPack}> $result
	 */
	private function scanArchive(string $archivePath, array &$result) : void{
		$lower = strtolower($archivePath);
		if(!str_ends_with($lower, ".mcpack") && !str_ends_with($lower, ".mcaddon") && !str_ends_with($lower, ".zip")){
			return;
		}
		try{
			$roots = ZipFileProvider::findManifestRoots($archivePath);
		}catch(BehaviorPackException $e){
			$this->warnings[] = "Could not read behavior pack archive $archivePath: " . $e->getMessage();
			return;
		}
		if(count($roots) === 0){
			$this->warnings[] = "Ignoring archive $archivePath: no manifest.json found";
			return;
		}
		foreach($roots as $root){
			try{
				$result[] = [
					"source" => $archivePath . ($root === "" ? "" : "#" . $root),
					"pack" => new ZippedBehaviorPack($archivePath, $root)
				];
			}catch(BehaviorPackException $e){
				$this->warnings[] = "Could not load behavior pack from $archivePath ($root): " . $e->getMessage();
			}
		}
	}

	/**
	 * A script module UUID determines where the server looks for permissions and secrets, so two packs must never
	 * claim the same one. This mirrors the check performed by Falcon.
	 */
	private function dropDuplicateScriptModuleOwners() : void{
		/** @var array<string, list<string>> module UUID => pack UUIDs */
		$owners = [];
		foreach($this->packs as $id => $pack){
			foreach($pack->getManifest()->getScriptModules() as $module){
				$owners[strtolower($module->getUuid())][] = $id;
			}
		}
		foreach($owners as $moduleUuid => $packIds){
			if(count($packIds) < 2){
				continue;
			}
			//keep the first owner, drop the rest
			$keep = $packIds[0];
			foreach($packIds as $packId){
				if($packId === $keep){
					continue;
				}
				$this->warnings[] = "Skipping behavior pack \"{$this->packs[$packId]->getPackName()}\": script module UUID $moduleUuid is also claimed by \"{$this->packs[$keep]->getPackName()}\"";
				unset($this->packs[$packId], $this->settingValues[$packId]);
			}
		}
	}

	/**
	 * @param list<string> $stack
	 */
	private function applyExplicitStack(array $stack) : void{
		$ordered = [];
		foreach($stack as $entry){
			$needle = strtolower($entry);
			$found = null;
			foreach($this->packs as $id => $pack){
				if(
					$id === $needle ||
					strtolower(basename($pack->getPath())) === $needle ||
					strtolower(basename($pack->getPath())) === $needle . ".mcpack" ||
					strtolower(basename($pack->getPath())) === $needle . ".mcaddon"
				){
					$found = $id;
					break;
				}
			}
			if($found === null){
				$this->warnings[] = "behavior_stack entry \"$entry\" does not match any loaded pack";
				continue;
			}
			if(!in_array($found, $ordered, true)){
				$ordered[] = $found;
			}
		}
		foreach($this->packs as $id => $pack){
			if(!in_array($id, $ordered, true)){
				$this->logger->debug("Behavior pack \"{$pack->getPackName()}\" is not in behavior_stack and will not be used");
			}
		}
		$this->stack = $ordered;
	}

	/**
	 * Removes packs whose pack dependencies are not available, repeating until no more packs are removed (a removed
	 * pack may itself have been the dependency of another one).
	 */
	private function pruneUnsatisfied() : void{
		do{
			$removed = 0;
			foreach($this->stack as $position => $id){
				$missing = $this->getMissingDependencies($id);
				if(count($missing) === 0){
					continue;
				}
				$this->unresolvedDependencies[$id] = $missing;
				$this->warnings[] = "Skipping behavior pack \"{$this->packs[$id]->getPackName()}\": missing dependency " . implode(", ", $missing);
				$this->logger->warning("Skipping behavior pack \"{$this->packs[$id]->getPackName()}\": missing dependency " . implode(", ", $missing));
				unset($this->stack[$position]);
				unset($this->packs[$id]);
				unset($this->settingValues[$id]);
				$removed++;
			}
			$this->stack = array_values($this->stack);
		}while($removed > 0);
	}

	/**
	 * @return list<string>
	 */
	private function getMissingDependencies(string $packId) : array{
		$pack = $this->packs[$packId] ?? null;
		if($pack === null){
			return [];
		}
		$missing = [];
		foreach($pack->getManifest()->getPackDependencies() as $dependency){
			$dependencyId = strtolower((string) $dependency->getUuid());
			if(!isset($this->packs[$dependencyId])){
				$missing[] = "pack " . $dependency->getUuid() . " " . $dependency->getVersionRange();
				continue;
			}
			$available = $this->packs[$dependencyId]->getManifest()->getVersion();
			if(!$dependency->getVersionRange()->matches($available)){
				$missing[] = sprintf(
					"pack %s (need %s, found %s)",
					$dependency->getUuid(),
					$dependency->getVersionRange(),
					$available->toString()
				);
			}
		}
		return $missing;
	}

	/**
	 * Orders the stack so that dependencies appear before the packs that require them. Cycles are broken by keeping
	 * discovery order and reporting a warning.
	 */
	private function sortByDependencies() : void{
		$sorted = [];
		$visiting = [];
		$visited = [];

		$visit = function(string $id) use (&$visit, &$sorted, &$visiting, &$visited) : void{
			if(isset($visited[$id])){
				return;
			}
			if(isset($visiting[$id])){
				$this->warnings[] = "Circular dependency involving behavior pack \"{$this->packs[$id]->getPackName()}\"";
				return;
			}
			$visiting[$id] = true;
			foreach($this->packs[$id]->getManifest()->getPackDependencies() as $dependency){
				$dependencyId = strtolower((string) $dependency->getUuid());
				if(isset($this->packs[$dependencyId]) && in_array($dependencyId, $this->stack, true)){
					$visit($dependencyId);
				}
			}
			unset($visiting[$id]);
			$visited[$id] = true;
			$sorted[] = $id;
		};

		foreach($this->stack as $id){
			$visit($id);
		}

		//packs which are not part of the stack keep their relative order at the end
		$result = [];
		foreach($sorted as $id){
			if(in_array($id, $this->stack, true)){
				$result[] = $id;
			}
		}
		foreach($this->stack as $id){
			if(!in_array($id, $result, true)){
				$result[] = $id;
			}
		}
		$this->stack = array_values($result);
	}

	private function collectSettings(BehaviorPack $pack) : void{
		$values = [];
		foreach($pack->getManifest()->getSettings() as $setting){
			$values[$setting->getName()] = $setting->getDefault();
		}
		$this->settingValues[$pack->getPackId()] = $values;
	}

	/**
	 * @return BehaviorPack[]
	 * @phpstan-return list<BehaviorPack>
	 */
	public function getPacks() : array{
		$result = [];
		foreach($this->stack as $id){
			$result[] = $this->packs[$id];
		}
		return $result;
	}

	/**
	 * @return BehaviorPack[]
	 * @phpstan-return list<BehaviorPack>
	 */
	public function getStack() : array{
		return $this->getPacks();
	}

	public function getPackById(string $id) : ?BehaviorPack{
		return $this->packs[strtolower($id)] ?? null;
	}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getPackIdList() : array{
		return $this->stack;
	}

	public function getPath() : string{
		return $this->path . DIRECTORY_SEPARATOR;
	}

	public function behaviorPacksRequired() : bool{
		return $this->serverForcePacks;
	}

	public function setBehaviorPacksRequired(bool $value) : void{
		$this->serverForcePacks = $value;
	}

	/**
	 * Whether the server is allowed to run pack scripts. Even when enabled, scripts only execute if a script runtime
	 * has been registered by a plugin (see {@link \pocketmine\behaviorpacks\script\ScriptRuntimeManager}).
	 */
	public function scriptsEnabled() : bool{
		return $this->enableScripts;
	}

	public function hasScripts() : bool{
		foreach($this->getPacks() as $pack){
			if($pack->hasScripts()){
				return true;
			}
		}
		return false;
	}

	/**
	 * Behavior pack entries are add-on packs, which tells the client to apply them to the world rather than treat
	 * them as plain resource packs.
	 */
	public function hasAddons() : bool{
		return count($this->stack) > 0;
	}

	/**
	 * Returns the packs which declare at least one script module.
	 *
	 * @return BehaviorPack[]
	 * @phpstan-return list<BehaviorPack>
	 */
	public function getScriptPacks() : array{
		$result = [];
		foreach($this->getPacks() as $pack){
			if($pack->hasScripts()){
				$result[] = $pack;
			}
		}
		return $result;
	}

	/**
	 * @return list<string>
	 */
	public function getWarnings() : array{
		return $this->warnings;
	}

	/**
	 * @return array<string, list<string>> pack UUID => descriptions of missing dependencies
	 */
	public function getUnresolvedDependencies() : array{
		return $this->unresolvedDependencies;
	}

	/**
	 * Returns the current value of a pack setting, falling back to the manifest default.
	 */
	public function getSettingValue(string $packId, string $name) : bool|int|float|string|array|null{
		$packId = strtolower($packId);
		if(isset($this->settingValues[$packId]) && array_key_exists($name, $this->settingValues[$packId])){
			return $this->settingValues[$packId][$name];
		}
		return $this->packs[$packId]->getManifest()->getSetting($name)?->getDefault();
	}

	/**
	 * @return array<string, bool|int|float|string|array>
	 */
	public function getSettingValues(string $packId) : array{
		return $this->settingValues[strtolower($packId)] ?? [];
	}

	/**
	 * Applies a setting value sent by a client.
	 *
	 * @throws BehaviorPackException if the pack or setting is unknown, or the value has the wrong type
	 */
	public function setSettingValue(string $packId, string $name, mixed $value) : void{
		$packId = strtolower($packId);
		$pack = $this->packs[$packId] ?? throw new BehaviorPackException("Unknown behavior pack $packId");
		$setting = $pack->getManifest()->getSetting($name);
		if($setting === null){
			throw new BehaviorPackException("Pack \"{$pack->getPackName()}\" has no setting named \"$name\"");
		}
		if($setting->getType() === BehaviorPackSetting::TYPE_NUMBER && (is_int($value) || is_float($value))){
			$value = $value + 0; //normalise integer-valued floats coming from the client
		}
		if(!$setting->acceptsValue($value)){
			throw new BehaviorPackException("Invalid value of type " . get_debug_type($value) . " for " . $setting->getType() . " setting \"$name\"");
		}
		$this->settingValues[$packId][$name] = $value;
	}

	/**
	 * Resets all setting overrides back to the manifest defaults.
	 */
	public function resetSettings() : void{
		$this->settingValues = [];
		foreach($this->packs as $pack){
			$this->collectSettings($pack);
		}
	}
}
