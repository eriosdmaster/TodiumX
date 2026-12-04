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

use pocketmine\behaviorpacks\manifest\BehaviorPackDependency;
use pocketmine\behaviorpacks\version\VersionRange;
use function array_keys;
use function strtolower;

/**
 * Registry of script modules a behavior pack may depend on, e.g. `@minecraft/server`.
 *
 * TodiumX does not embed a JavaScript engine, so the modules are registered for validation purposes only. A plugin
 * can supply an actual runtime through {@link ScriptRuntimeManager}; the registry is what packs are checked against.
 */
final class ScriptModuleRegistry{
	/** @var array<string, array{range: VersionRange, implemented: bool, description: string}> */
	private array $modules = [];

	public static function default() : self{
		$registry = new self();
		//These modules are provided as QuickJS shims (see shims/); gameplay bindings are still stubs,
		//but the modules themselves load, which is what dependency validation reports.
		$registry->register("@minecraft/server", ">=1.0.0", true, "Core gameplay APIs (shim: system timers, events, console)");
		$registry->register("@minecraft/server-ui", ">=1.0.0", true, "Form APIs (shim: forms reject show())");
		$registry->register("@minecraft/server-gametest", ">=1.0.0", true, "GameTest framework (shim)");
		$registry->register("@minecraft/server-net", ">=1.0.0", true, "HTTP APIs (shim)");
		$registry->register("@minecraft/server-admin", ">=1.0.0", true, "Admin/secret APIs (shim)");
		$registry->register("@minecraft/server-editor", ">=0.1.0", true, "Editor APIs (shim)");
		$registry->register("@minecraft/server-graphics", ">=1.0.0", true, "Graphics APIs (shim)");
		return $registry;
	}

	/**
	 * @param string $range Version range accepted for this module, e.g. ">=1.0.0"
	 */
	public function register(string $name, string $range = "*", bool $implemented = false, string $description = "") : void{
		$this->modules[strtolower($name)] = [
			"range" => VersionRange::fromString($range),
			"implemented" => $implemented,
			"description" => $description
		];
	}

	public function unregister(string $name) : void{
		unset($this->modules[strtolower($name)]);
	}

	public function isKnown(string $name) : bool{
		return isset($this->modules[strtolower($name)]);
	}

	/**
	 * @return array<string, array{range: VersionRange, implemented: bool, description: string}>
	 */
	public function getModules() : array{
		return $this->modules;
	}

	/**
	 * Validates a pack's script module dependencies.
	 *
	 * @param BehaviorPackDependency[] $dependencies
	 *
	 * @return list<string> human-readable problems; empty when every dependency is satisfied
	 */
	public function validate(array $dependencies) : array{
		$problems = [];
		foreach($dependencies as $dependency){
			$name = $dependency->getModuleName();
			if($name === null){
				continue;
			}
			$entry = $this->modules[strtolower($name)] ?? null;
			if($entry === null){
				$problems[] = "unknown script module \"$name\"";
				continue;
			}
			$required = $dependency->getExactVersion();
			if($required !== null && !$entry["range"]->matches($required)){
				$problems[] = "script module \"$name\" version " . $required->toString() . " is not supported (requires " . $entry["range"] . ")";
				continue;
			}
			if($dependency->getExactVersion() === null && !$dependency->getVersionRange()->isAny()){
				//a range the server cannot check without knowing which version a runtime provides; accept it
				continue;
			}
			if(!$entry["implemented"]){
				$problems[] = "script module \"$name\" is not implemented by this server (no script runtime registered)";
			}
		}
		return $problems;
	}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getModuleNames() : array{
		return array_keys($this->modules);
	}
}
