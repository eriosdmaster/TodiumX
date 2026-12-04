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

use pocketmine\behaviorpacks\BehaviorPack;
use pocketmine\behaviorpacks\BehaviorPackException;
use pocketmine\behaviorpacks\script\api\ScriptApiDispatcher;
use function count;
use function implode;

/**
 * Owns the script runtime (if any) and loads behavior pack scripts into it.
 *
 * Loading is deliberately decoupled from pack discovery: a pack with scripts is still a valid pack when no runtime is
 * available, it simply doesn't execute anything.
 */
final class ScriptRuntimeManager{
	private ?ScriptRuntime $runtime = null;

	/** @var list<ScriptPack> */
	private array $loadedPacks = [];

	/** @var list<string> */
	private array $issues = [];

	private bool $warnedNoRuntime = false;

	public function __construct(
		private ScriptModuleRegistry $registry,
		private readonly \Logger $logger
	){}

	public function getRegistry() : ScriptModuleRegistry{
		return $this->registry;
	}

	public function setRegistry(ScriptModuleRegistry $registry) : void{
		$this->registry = $registry;
	}

	/**
	 * Registers the runtime that will execute pack scripts. Pass null to unload the current runtime.
	 */
	public function setRuntime(?ScriptRuntime $runtime) : void{
		if($this->runtime !== null && $this->runtime !== $runtime){
			$this->shutdown();
		}
		$this->runtime = $runtime;
		$this->warnedNoRuntime = false;
	}

	public function getRuntime() : ?ScriptRuntime{
		return $this->runtime;
	}

	/**
	 * Validates and (when possible) loads the scripts of the given packs.
	 *
	 * @param BehaviorPack[] $packs
	 * @param bool           $enabled Whether running pack scripts is allowed by the server configuration
	 */
	public function load(array $packs, bool $enabled) : void{
		$this->shutdown();
		$this->issues = [];

		foreach($packs as $pack){
			if(!$pack->hasScripts()){
				continue;
			}
			foreach($pack->getManifest()->getScriptModules() as $module){
				$scriptPack = new ScriptPack($pack, $module);

				foreach($this->registry->validate($pack->getManifest()->getScriptModuleDependencies()) as $problem){
					$this->issues[] = "{$pack->getPackName()}: $problem";
				}

				if(!$pack->getContent()->hasFile($scriptPack->getEntryPath())){
					$this->issues[] = "{$pack->getPackName()}: script entry point \"{$scriptPack->getEntryPath()}\" does not exist";
					$this->logger->warning("Behavior pack \"{$pack->getPackName()}\" declares script entry \"{$scriptPack->getEntryPath()}\", but the file is missing");
					continue;
				}

				if(!$enabled){
					$this->logger->debug("Not running scripts of \"{$pack->getPackName()}\": scripts are disabled in behavior_packs.yml");
					continue;
				}

				if($this->runtime === null){
					if(!$this->warnedNoRuntime){
						$this->logger->warning("Behavior packs with scripts were found, but no script runtime is registered. Scripts will not run. Register one via Server::getScriptRuntimeManager()->setRuntime().");
						$this->warnedNoRuntime = true;
					}
					$this->loadedPacks[] = $scriptPack;
					continue;
				}

				try{
					$this->runtime->load($scriptPack);
					$this->loadedPacks[] = $scriptPack;
					$this->logger->info("Loaded script \"{$scriptPack->getIdentifier()}\" using runtime {$this->runtime->getName()}");
				}catch(\Throwable $e){
					$this->issues[] = "{$pack->getPackName()}: failed to load " . $scriptPack->getEntryPath() . ": " . $e->getMessage();
					$this->logger->error("Failed to load script \"{$scriptPack->getIdentifier()}\": " . $e->getMessage());
				}
			}
		}

		if(count($this->issues) > 0){
			$this->logger->debug("Script validation issues: " . implode("; ", $this->issues));
		}
	}

	public function tick(int $currentTick) : void{
		$this->runtime?->tick($currentTick);
	}

	/**
	 * Emits a gameplay event to the script runtime (world.afterEvents.* handlers).
	 *
	 * @param array<string, mixed> $payload
	 */
	public function emitScriptEvent(string $eventName, array $payload) : void{
		$this->runtime?->emitEvent($eventName, $payload);
	}

	/**
	 * Returns the dispatcher behind the runtime's script API bridge, for plugins that want to register
	 * additional API handlers without touching the generated shim.
	 */
	public function getApiDispatcher() : ?ScriptApiDispatcher{
		if($this->runtime instanceof QuickJsScriptRuntime){
			return $this->runtime->getDispatcher();
		}
		return null;
	}

	/**
	 * Stops the runtime (if any) and clears the list of loaded script packs.
	 */
	public function shutdown() : void{
		if($this->runtime !== null){
			try{
				$this->runtime->close();
			}catch(\Throwable $e){
				$this->logger->error("Error while shutting down script runtime: " . $e->getMessage());
			}
		}
		$this->loadedPacks = [];
	}

	/**
	 * @return list<ScriptPack>
	 */
	public function getLoadedPacks() : array{
		return $this->loadedPacks;
	}

	/**
	 * @return list<string>
	 */
	public function getIssues() : array{
		return $this->issues;
	}
}
