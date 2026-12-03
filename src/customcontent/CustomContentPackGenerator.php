<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\behaviorpacks\DirectoryBehaviorPack;
use pocketmine\behaviorpacks\BehaviorPackException;
use pocketmine\utils\Filesystem;
use Symfony\Component\Filesystem\Path;
use function count;
use function is_dir;
use function json_encode;
use function str_replace;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;
use const JSON_UNESCAPED_SLASHES;

/**
 * Generates the behavior pack that carries custom block and item definitions to clients.
 *
 * Clients receive add-on packs through the resource pack flow; without these definitions a custom block would still
 * work server-side but render as an "update!" block. Textures are not included: point a resource pack at the
 * texture names produced by the definitions (see {@link CustomBlockDefinition::getTextureName()}).
 */
final class CustomContentPackGenerator{
	public const PACK_UUID = "70d1a7c0-c051-4e01-a001-000000000001";
	public const MODULE_UUID = "70d1a7c0-c051-4e01-a001-000000000002";
	public const PACK_NAME = "TodiumX Custom Content";
	public const PACK_VERSION = [1, 0, 0];
	public const MIN_ENGINE_VERSION = [1, 26, 0];

	private function __construct(){
		//NOOP
	}

	/**
	 * Writes the generated pack and returns it, or null when there is nothing to generate.
	 *
	 * @param array<string, CustomBlockDefinition> $customBlocks
	 * @param array<string, CustomItemDefinition>  $customItems
	 *
	 * @throws BehaviorPackException
	 */
	public static function generate(
		string $packDirectory,
		string $zipCacheDirectory,
		array $customBlocks,
		array $customItems
	) : ?DirectoryBehaviorPack{
		if(count($customBlocks) === 0 && count($customItems) === 0){
			return null;
		}

		if(is_dir($packDirectory)){
			Filesystem::recursiveUnlink($packDirectory);
		}
		if(!@mkdir($packDirectory, 0777, true) && !is_dir($packDirectory)){
			throw new BehaviorPackException("Could not create generated custom content pack directory $packDirectory");
		}

		$manifest = [
			"format_version" => 2,
			"header" => [
				"name" => self::PACK_NAME,
				"description" => "Definitions for server-side custom blocks and items",
				"uuid" => self::PACK_UUID,
				"version" => self::PACK_VERSION,
				"min_engine_version" => self::MIN_ENGINE_VERSION,
			],
			"modules" => [
				[
					"type" => "data",
					"uuid" => self::MODULE_UUID,
					"version" => self::PACK_VERSION,
				],
			],
		];
		self::writeJson(Path::join($packDirectory, "manifest.json"), $manifest);

		foreach($customBlocks as $definition){
			$name = self::fileName($definition->getIdentifier());
			self::writeJson(Path::join($packDirectory, "blocks", $name . ".json"), $definition->toClientJson());
		}
		foreach($customItems as $definition){
			$name = self::fileName($definition->getIdentifier());
			self::writeJson(Path::join($packDirectory, "items", $name . ".json"), $definition->toClientJson());
		}

		return new DirectoryBehaviorPack($packDirectory, $zipCacheDirectory);
	}

	private static function writeJson(string $path, array $data) : void{
		$dir = Path::getDirectory($path);
		if(!is_dir($dir) && !@mkdir($dir, 0777, true) && !is_dir($dir)){
			throw new BehaviorPackException("Could not create directory $dir");
		}
		Filesystem::safeFilePutContents($path, json_encode($data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
	}

	private static function fileName(string $identifier) : string{
		return str_replace(":", "_", $identifier);
	}
}
