<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks\script\api;

use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\world\World;
use function array_map;
use function array_values;
use function is_array;
use function is_numeric;
use function lcfirst;
use function str_contains;
use function str_starts_with;
use function strtolower;

/**
 * Built-in gameplay handlers for the script API bridge.
 *
 * These cover the live-server part of the generated `@minecraft/server` shim: querying players and entities,
 * reading properties, sending messages, teleporting and running commands. Every handler takes the bridge
 * arguments plus the HandleRef of the object it was called on, and returns plain data or HandleRefs.
 *
 * Plugins can register additional handlers on the same dispatcher (Server::getScriptRuntimeManager() exposes
 * it) without touching the generated shim — that is what makes the surface "automatic".
 */
final class GameplayApi{
	private function __construct(){}

	public static function dimensionId(World $world) : string{
		return "minecraft:" . lcfirst($world->getFolderName());
	}

	public static function entityClassName(Entity $entity) : string{
		return $entity instanceof Player ? "Player" : "Entity";
	}

	/**
	 * Snapshot properties copied onto the revived script object, so simple reads don't need bridge round trips.
	 *
	 * @return array<string, mixed>
	 */
	public static function entityData(Entity $entity) : array{
		$position = $entity->getPosition();
		$data = [
			"id" => (string) $entity->getId(),
			"typeId" => self::entityTypeId($entity),
			"location" => self::serializeLocation($position->x, $position->y, $position->z),
			"dimension" => self::serializeDimension($position->getWorld()),
		];
		if($entity instanceof Player){
			$data["name"] = $entity->getName();
			$data["gameMode"] = $entity->getGamemode()->name();
			$data["health"] = $entity->getHealth();
		}
		return $data;
	}

	public static function entityTypeId(Entity $entity) : string{
		$typeId = $entity::getNetworkTypeId();
		return str_starts_with($typeId, "minecraft:") ? $typeId : "minecraft:" . $typeId;
	}

	/**
	 * @return array{x: float, y: float, z: float}
	 */
	public static function serializeLocation(float $x, float $y, float $z) : array{
		return ["x" => $x, "y" => $y, "z" => $z];
	}

	public static function serializeDimension(World $world) : HandleRef{
		return new HandleRef("dimension:" . $world->getFolderName(), "Dimension", ["id" => self::dimensionId($world)]);
	}

	public static function serializeEntity(Entity $entity) : HandleRef{
		$handle = $entity instanceof Player
			? "player:" . $entity->getId()
			: "entity:" . $entity->getPosition()->getWorld()->getFolderName() . ":" . $entity->getId();
		return new HandleRef($handle, self::entityClassName($entity), self::entityData($entity));
	}

	/**
	 * Registers all built-in handlers on the dispatcher.
	 */
	public static function register(ScriptApiDispatcher $dispatcher, ?Server $server) : void{
		$worldOf = static function(HandleRef|null $self) use ($server) : ?World{
			if($self === null){
				return null;
			}
			if(str_starts_with($self->getHandle(), "dimension:")){
				return $server?->getWorldManager()->getWorldByName(substr($self->getHandle(), 10));
			}
			if(isset($self->getData()["dimension"])){
				$dim = $self->getData()["dimension"];
				if($dim instanceof HandleRef && str_starts_with($dim->getHandle(), "dimension:")){
					return $server?->getWorldManager()->getWorldByName(substr($dim->getHandle(), 10));
				}
			}
			return null;
		};

		$requireServer = static function() use ($server) : Server{
			if($server === null){
				throw new ScriptApiException("This script API call requires a running server context");
			}
			return $server;
		};

		// --- World -------------------------------------------------------------

		$dispatcher->registerHandler("World.getAllPlayers", static function(array $args) use ($server, $requireServer) : array{
			return array_map(static fn(Player $p) => GameplayApi::serializeEntity($p), $requireServer()->getOnlinePlayers());
		});

		$dispatcher->registerHandler("World.getPlayers", static function(array $args, ?HandleRef $self) use ($server, $worldOf) : array{
			$world = $worldOf($self) ?? $requireServer()->getWorldManager()->getDefaultWorld();
			$options = isset($args[0]) && is_array($args[0]) ? ScriptApiDispatcher::deserialize($args[0]) : [];
			return array_map(
				static fn(Player $p) => GameplayApi::serializeEntity($p),
				GameplayApi::filterEntities(array_values($world->getPlayers()), $options, $world)
			);
		});

		$dispatcher->registerHandler("World.getPlayer", static function(array $args) use ($server, $requireServer) : ?HandleRef{
			$name = isset($args[0]) && is_string($args[0]) ? $args[0] : "";
			$player = $name === "" ? null : $requireServer()->getPlayerExact($name);
			return $player === null ? null : GameplayApi::serializeEntity($player);
		});

		$dispatcher->registerHandler("World.getEntity", static function(array $args) use ($server, $requireServer) : ?HandleRef{
			$id = isset($args[0]) && is_string($args[0]) && is_numeric($args[0]) ? (int) $args[0] : -1;
			foreach($requireServer()->getWorldManager()->getWorlds() as $world){
				$entity = $world->getEntity($id);
				if($entity !== null){
					return GameplayApi::serializeEntity($entity);
				}
			}
			return null;
		});

		$dispatcher->registerHandler("World.getDimension", static function(array $args) use ($server, $requireServer) : ?HandleRef{
			$id = isset($args[0]) && is_string($args[0]) ? strtolower($args[0]) : "";
			$id = str_starts_with($id, "minecraft:") ? substr($id, 10) : $id;
			foreach($requireServer()->getWorldManager()->getWorlds() as $world){
				if(strtolower($world->getFolderName()) === $id){
					return GameplayApi::serializeDimension($world);
				}
			}
			return null;
		});

		$dispatcher->registerHandler("World.sendMessage", static function(array $args) use ($server, $requireServer) : null{
			$message = GameplayApi::stringifyMessage($args[0] ?? "");
			if($message !== ""){
				$requireServer()->broadcastMessage($message);
			}
			return null;
		});

		$dispatcher->registerHandler("World.getTimeOfDay", static function(array $args, ?HandleRef $self) use ($server, $worldOf, $requireServer) : int{
			$world = $worldOf($self) ?? $requireServer()->getWorldManager()->getDefaultWorld();
			return $world->getTimeOfDay();
		});

		$dispatcher->registerHandler("World.getAbsoluteTime", static function(array $args, ?HandleRef $self) use ($server, $worldOf, $requireServer) : int{
			$world = $worldOf($self) ?? $requireServer()->getWorldManager()->getDefaultWorld();
			return $world->getTime();
		});

		$dispatcher->registerHandler("World.getDay", static function(array $args, ?HandleRef $self) use ($server, $worldOf, $requireServer) : int{
			$world = $worldOf($self) ?? $requireServer()->getWorldManager()->getDefaultWorld();
			return (int) ($world->getTime() / 24000);
		});

		// --- Dimension ---------------------------------------------------------

		$dispatcher->registerHandler("Dimension.getPlayers", static function(array $args, ?HandleRef $self) use ($server, $worldOf) : array{
			$world = $worldOf($self) ?? throw new ScriptApiException("Dimension handle is not bound to a loaded world");
			return array_map(static fn(Player $p) => GameplayApi::serializeEntity($p), $world->getPlayers());
		});

		$dispatcher->registerHandler("Dimension.getEntities", static function(array $args, ?HandleRef $self) use ($server, $worldOf) : array{
			$world = $worldOf($self) ?? throw new ScriptApiException("Dimension handle is not bound to a loaded world");
			$options = isset($args[0]) && is_array($args[0]) ? ScriptApiDispatcher::deserialize($args[0]) : [];
			return array_map(
				static fn(Entity $e) => GameplayApi::serializeEntity($e),
				GameplayApi::filterEntities(array_values($world->getEntities()), $options, $world)
			);
		});

		// --- Entity / Player ---------------------------------------------------

		$dispatcher->registerHandler("Entity.isValid", static function(array $args, ?HandleRef $self) use ($server) : bool{
			return self::resolveEntity($server, $self) !== null;
		});

		$dispatcher->registerHandler("Entity.kill", static function(array $args, ?HandleRef $self) use ($server) : null{
			self::resolveEntity($server, $self)?->kill();
			return null;
		});

		$dispatcher->registerHandler("Entity.remove", static function(array $args, ?HandleRef $self) use ($server) : null{
			self::resolveEntity($server, $self)?->flagForDespawn();
			return null;
		});

		$dispatcher->registerHandler("Entity.teleport", static function(array $args, ?HandleRef $self) use ($server) : bool{
			$entity = self::resolveEntity($server, $self) ?? throw new ScriptApiException("The object to teleport no longer exists");
			$location = isset($args[0]) && is_array($args[0]) ? ScriptApiDispatcher::deserialize($args[0]) : null;
			$position = GameplayApi::parsePosition($location, $server);
			if($position === null){
				throw new ScriptApiException("teleport expects a {x, y, z} location (and optionally a dimension)");
			}
			return $entity->teleport($position);
		});

		$dispatcher->registerHandler("Player.sendMessage", static function(array $args, ?HandleRef $self) use ($server) : null{
			$entity = self::resolveEntity($server, $self);
			if(!$entity instanceof Player){
				throw new ScriptApiException("The player for this call is no longer online");
			}
			$message = GameplayApi::stringifyMessage($args[0] ?? "");
			if($message !== ""){
				$entity->sendMessage($message);
			}
			return null;
		});

		$dispatcher->registerHandler("Player.runCommand", static function(array $args, ?HandleRef $self) use ($server) : bool{
			$entity = self::resolveEntity($server, $self);
			if(!$entity instanceof Player){
				throw new ScriptApiException("The player for this call is no longer online");
			}
			$command = isset($args[0]) && is_string($args[0]) ? ltrim($args[0], "/") : "";
			if($command === ""){
				throw new ScriptApiException("runCommand expects a command string");
			}
			return $requireServer()->getCommandMap()->dispatch($entity, $command);
		});

		$dispatcher->registerHandler("Player.kick", static function(array $args, ?HandleRef $self) use ($server) : bool{
			$entity = self::resolveEntity($server, $self);
			if(!$entity instanceof Player){
				throw new ScriptApiException("The player for this call is no longer online");
			}
			return $entity->kick(isset($args[0]) && is_string($args[0]) ? $args[0] : "Kicked by script");
		});
	}

	/**
	 * Filters entities by EntityQueryOptions-ish fields: location, maxDistance, type, excludeTypes.
	 *
	 * @param array<string, mixed> $options
	 * @param Entity[]             $entities
	 *
	 * @return Entity[]
	 */
	private static function filterEntities(array $entities, array $options, World $world) : array{
		$center = null;
		if(isset($options["location"]) && is_array($options["location"]) && isset($options["location"]["x"], $options["location"]["y"], $options["location"]["z"])){
			$center = new Vector3((float) $options["location"]["x"], (float) $options["location"]["y"], (float) $options["location"]["z"]);
		}
		$maxDistance = isset($options["maxDistance"]) && is_numeric($options["maxDistance"]) ? (float) $options["maxDistance"] : null;
		$type = isset($options["type"]) && is_string($options["type"]) ? strtolower($options["type"]) : null;
		if($type !== "" && str_starts_with($type, "minecraft:")){
			$type = substr($type, 10);
		}

		$result = [];
		foreach($entities as $entity){
			if($center !== null && $maxDistance !== null && $entity->getPosition()->distance($center) > $maxDistance){
				continue;
			}
			if($type !== null && $type !== ""){
				$typeId = strtolower(self::entityTypeId($entity));
				if($typeId !== "minecraft:" . $type && $typeId !== $type && strtolower($entity->getName()) !== $type){
					continue;
				}
			}
			$result[] = $entity;
		}
		return $result;
	}

	/**
	 * Resolves the live Entity behind a handle ref (players first, then world entities).
	 */
	public static function resolveEntity(?Server $server, ?HandleRef $self) : ?Entity{
		if($server === null || $self === null){
			return null;
		}
		$handle = $self->getHandle();
		if(str_starts_with($handle, "player:")){
			$id = (int) substr($handle, 7);
			foreach($server->getOnlinePlayers() as $player){
				if($player->getId() === $id){
					return $player;
				}
			}
			return null;
		}
		if(str_starts_with($handle, "entity:")){
			$rest = substr($handle, 7);
			$sep = strrpos($rest, ":");
			if($sep === false){
				return null;
			}
			$world = $server->getWorldManager()->getWorldByName(substr($rest, 0, $sep));
			return $world?->getEntity((int) substr($rest, $sep + 1));
		}
		return null;
	}

	private static function parsePosition(mixed $location, ?Server $server) : ?Vector3{
		if(!is_array($location) || !isset($location["x"], $location["y"], $location["z"])){
			return null;
		}
		if(!is_numeric($location["x"]) || !is_numeric($location["y"]) || !is_numeric($location["z"])){
			return null;
		}
		$world = null;
		if(isset($location["dimension"]) && $location["dimension"] instanceof HandleRef && str_starts_with($location["dimension"]->getHandle(), "dimension:")){
			$world = $server?->getWorldManager()->getWorldByName(substr($location["dimension"]->getHandle(), 10));
		}
		if($world !== null){
			//a Location carrying the target world makes Entity::teleport switch dimensions
			return new \pocketmine\entity\Location((float) $location["x"], (float) $location["y"], (float) $location["z"], $world);
		}
		return new Vector3((float) $location["x"], (float) $location["y"], (float) $location["z"]);
	}

	private static function stringifyMessage(mixed $message) : string{
		if(is_array($message)){
			$parts = [];
			foreach($message as $part){
				$parts[] = is_array($part) ? self::stringifyMessage($part) : (string) $part;
			}
			return implode("", $parts);
		}
		return (string) $message;
	}
}
