<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks\script\api;

use pocketmine\Server;
use pocketmine\utils\Filesystem;
use function array_is_list;
use function array_merge;
use function count;
use function file_exists;
use function implode;
use function is_array;
use function is_string;
use function json_decode;
use function str_contains;
use function str_starts_with;

/**
 * Synchronous dispatch bridge between QuickJS script API calls and PHP.
 *
 * Every method call and property access of the generated `@minecraft/server` shim (see
 * tools/generate-script-shim.php) arrives here as `Class.method`, `Class.get.prop` or `Class.static.method`,
 * together with the handle of the object it was invoked on. Handlers are plain PHP callables registered in a
 * table, so extending the API surface means registering another handler — the JS side is already generated for
 * the whole official API.
 *
 * Values that reference live server objects (players, entities, dimensions) cross the bridge as
 * `{"__todiumx_ref": {...}}` markers; the generated JS side revives them into real class instances.
 */
final class ScriptApiDispatcher{
	/** Prefix of the marker key used on the wire. */
	public const REF_MARKER = "__todiumx_ref";

	/** @var array<string, \Closure> path => handler(array $args, ?HandleRef $self) : mixed */
	private array $handlers = [];

	/** @var array<string, array<string, mixed>> class => {methods, props} cached from api-surface.json */
	private array $surface = [];

	private ?string $surfaceError = null;

	public function __construct(
		private readonly ?Server $server
	){
		$surfacePath = __DIR__ . "/../generated/api-surface.json";
		if(file_exists($surfacePath)){
			try{
				$decoded = json_decode(Filesystem::fileGetContents($surfacePath), true);
				if(is_array($decoded) && isset($decoded["classes"]) && is_array($decoded["classes"])){
					$this->surface = $decoded["classes"];
				}
			}catch(\Throwable){
				$this->surfaceError = "api-surface.json could not be parsed";
			}
		}else{
			$this->surfaceError = "api-surface.json is missing (run tools/generate-script-shim.php)";
		}
	}

	public function registerHandler(string $path, \Closure $handler) : void{
		$this->handlers[$path] = $handler;
	}

	public function hasHandler(string $path) : bool{
		return isset($this->handlers[$path]);
	}

	/**
	 * Handles one bridge call coming from JS.
	 *
	 * @return mixed JSON-encodable result, or a __todiumx_ref marker
	 *
	 * @throws ScriptApiException when no handler is registered for the path
	 */
	public function dispatch(string $handle, string $path, string $argsJson, ?string $selfJson = null) : mixed{
		$handler = $this->handlers[$path] ?? null;
		if($handler === null){
			throw new ScriptApiException(
				$this->describeUnknownPath($path)
			);
		}
		$args = json_decode($argsJson === "" ? "[]" : $argsJson, true);
		if(!is_array($args) || !array_is_list($args)){
			throw new ScriptApiException("Invalid bridge arguments for \"$path\"");
		}
		//resolution is best-effort: a handle whose object died still reaches the handler (which decides
		//whether it can do anything useful with it), falling back to the snapshot the script side attached
		$self = null;
		$snapshot = [];
		if($selfJson !== null && $selfJson !== "" && $selfJson !== "null"){
			$decoded = json_decode($selfJson, true);
			if(is_array($decoded) && is_array($decoded["data"] ?? null)){
				$snapshot = $decoded["data"];
			}
		}
		if($handle !== ""){
			try{
				$self = $this->resolveHandle($handle);
			}catch(\Throwable){
				$self = new HandleRef($handle, "", $snapshot);
			}
		}
		$result = $handler($args, $self);
		return $result;
	}

	private function describeUnknownPath(string $path) : string{
		$dot = str_contains($path, ".");
		[$class, $member] = $dot ? explode(".", $path, 2) : [$path, ""];
		if(isset($this->surface[$class])){
			$def = $this->surface[$class];
			$known = array_merge($def["methods"] ?? [], array_keys($def["props"] ?? []), array_merge($def["staticMethods"] ?? [], array_keys($def["staticProps"] ?? [])));
			return "Script API \"$path\" is not implemented yet (known members of $class: " . implode(", ", $known) . ")";
		}
		if($this->surfaceError !== null){
			return "Script API \"$path\" is not implemented yet (API surface unavailable: " . $this->surfaceError . ")";
		}
		return "Script API \"$path\" is not implemented yet";
	}

	/**
	 * Turns a PHP value into a JSON-encodable structure, wrapping live server objects into reference markers.
	 */
	public static function serialize(mixed $value) : mixed{
		if($value instanceof HandleRef){
			return $value->toWire();
		}
		if(is_array($value)){
			$out = [];
			foreach($value as $key => $item){
				$out[$key] = self::serialize($item);
			}
			return $out;
		}
		if(is_int($value) || is_float($value) || is_string($value) || $value === null || $value === true || $value === false){
			return $value;
		}
		//objects without a serializer are surfaced as strings instead of crashing the bridge
		return (string) $value;
	}

	/**
	 * Resolves a wire marker back into a HandleRef for handlers.
	 */
	public static function deserialize(mixed $value) : mixed{
		if(is_array($value)){
			if(isset($value[self::REF_MARKER]) && is_array($value[self::REF_MARKER])){
				$ref = $value[self::REF_MARKER];
				return new HandleRef(
					(string) ($ref["handle"] ?? ""),
					(string) ($ref["class"] ?? ""),
					is_array($ref["data"] ?? null) ? $ref["data"] : []
				);
			}
			$out = [];
			foreach($value as $key => $item){
				$out[$key] = self::deserialize($item);
			}
			return $out;
		}
		return $value;
	}

	/**
	 * Looks up the live PHP object behind a handle, or null for singleton/synthetic handles.
	 *
	 * @throws ScriptApiException when the handle points at an object that no longer exists
	 */
	public function resolveHandle(string $handle) : ?HandleRef{
		$data = [];
		if(str_starts_with($handle, "player:")){
			$id = (int) substr($handle, 7);
			$player = $this->findPlayerById($id);
			if($player === null){
				throw new ScriptApiException("The player for handle \"$handle\" is no longer online");
			}
			return new HandleRef($handle, "Player", GameplayApi::entityData($player));
		}
		if(str_starts_with($handle, "entity:")){
			$rest = substr($handle, 7);
			$sep = strrpos($rest, ":");
			if($sep === false){
				throw new ScriptApiException("Malformed entity handle \"$handle\"");
			}
			$worldName = substr($rest, 0, $sep);
			$entityId = (int) substr($rest, $sep + 1);
			$world = $this->server?->getWorldManager()->getWorldByName($worldName);
			$entity = $world?->getEntity($entityId);
			if($entity === null){
				throw new ScriptApiException("The entity for handle \"$handle\" no longer exists");
			}
			return new HandleRef($handle, GameplayApi::entityClassName($entity), GameplayApi::entityData($entity));
		}
		if(str_starts_with($handle, "dimension:")){
			$worldName = substr($handle, 10);
			$world = $this->server?->getWorldManager()->getWorldByName($worldName);
			if($world === null){
				throw new ScriptApiException("The dimension for handle \"$handle\" is not loaded");
			}
			return new HandleRef($handle, "Dimension", ["id" => GameplayApi::dimensionId($world)]);
		}
		//world/system singletons carry no resolvable data
		return new HandleRef($handle, str_starts_with($handle, "__todiumx:singleton:") ? "Object" : "Object", $data);
	}

	private function findPlayerById(int $id) : ?\pocketmine\player\Player{
		foreach($this->server?->getOnlinePlayers() ?? [] as $player){
			if($player->getId() === $id){
				return $player;
			}
		}
		return null;
	}
}
