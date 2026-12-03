<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockToolType;
use pocketmine\block\BlockTypeInfo;
use function in_array;
use function preg_match;
use function str_replace;
use function strtolower;
use function trim;

/**
 * Definition of a custom block registered through {@link CustomBlockManager}.
 *
 * Blocks are stateless in v1: every custom block has a single network block state. Use separate identifiers if you
 * need variants (e.g. "todiumx:ruby_block" and "todiumx:ruby_block_lit").
 */
final class CustomBlockDefinition{
	public const CREATIVE_CATEGORIES = ["construction", "nature", "equipment", "items"];

	private string $identifier;
	private string $displayName;
	private float $hardness;
	private int $toolType;
	private int $toolHarvestLevel;
	private float $blastResistance;
	private int $lightLevel;
	private array $components;
	private string $creativeCategory;
	private ?string $texture;

	/**
	 * @param string               $identifier       Namespaced identifier, e.g. "todiumx:ruby_block".
	 * @param string               $displayName      Human readable name.
	 * @param float                $hardness         Mining hardness in seconds-ish units, 0 for instant.
	 * @param int                  $toolType         Bitmask of {@link BlockToolType} constants, e.g. PICKAXE.
	 * @param int                  $toolHarvestLevel Minimum tool tier needed to harvest, 0 for none.
	 * @param float|null           $blastResistance  Defaults to 5x hardness.
	 * @param int                  $lightLevel       0-15.
	 * @param array<string, mixed> $components       Extra "minecraft:*" block components, merged over the defaults.
	 * @param string               $creativeCategory One of {@link CustomBlockDefinition::CREATIVE_CATEGORIES}.
	 * @param string|null          $texture          Texture short name for the block material.
	 *
	 * @throws CustomContentException
	 */
	public function __construct(
		string $identifier,
		string $displayName,
		float $hardness = 1.0,
		int $toolType = BlockToolType::NONE,
		int $toolHarvestLevel = 0,
		?float $blastResistance = null,
		int $lightLevel = 0,
		array $components = [],
		string $creativeCategory = "construction",
		?string $texture = null
	){
		$identifier = strtolower(trim($identifier));
		if(preg_match('/^[a-z0-9_]+:[a-z0-9_]+$/', $identifier) !== 1){
			throw new CustomContentException("Invalid block identifier \"$identifier\": expected \"namespace:name\" using [a-z0-9_]");
		}
		if(trim($displayName) === ""){
			throw new CustomContentException("Custom block \"$identifier\" needs a display name");
		}
		if($hardness < 0){
			throw new CustomContentException("Custom block \"$identifier\" hardness cannot be negative");
		}
		if($lightLevel < 0 || $lightLevel > 15){
			throw new CustomContentException("Custom block \"$identifier\" light level must be between 0 and 15, got $lightLevel");
		}
		$creativeCategory = strtolower($creativeCategory);
		if(!in_array($creativeCategory, self::CREATIVE_CATEGORIES, true)){
			throw new CustomContentException("Custom block \"$identifier\" has unknown creative category \"$creativeCategory\"");
		}

		$this->identifier = $identifier;
		$this->displayName = $displayName;
		$this->hardness = $hardness;
		$this->toolType = $toolType;
		$this->toolHarvestLevel = $toolHarvestLevel;
		$this->blastResistance = $blastResistance ?? $hardness * 5;
		$this->lightLevel = $lightLevel;
		$this->components = $components;
		$this->creativeCategory = $creativeCategory;
		$this->texture = $texture;
	}

	public function getIdentifier() : string{
		return $this->identifier;
	}

	public function getDisplayName() : string{
		return $this->displayName;
	}

	public function getLightLevel() : int{
		return $this->lightLevel;
	}

	public function getCreativeCategory() : string{
		return $this->creativeCategory;
	}

	public function getTextureName() : string{
		return $this->texture ?? str_replace(":", "_", $this->identifier);
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getComponents() : array{
		return $this->components;
	}

	public function createTypeInfo() : BlockTypeInfo{
		return new BlockTypeInfo(new BlockBreakInfo(
			$this->hardness,
			$this->toolType,
			$this->toolHarvestLevel,
			$this->blastResistance
		));
	}

	/**
	 * Returns the "minecraft:block" object sent to clients in the generated behavior pack.
	 *
	 * @return array<string, mixed>
	 */
	public function toClientJson() : array{
		$components = [
			"minecraft:geometry" => "minecraft:geometry.full_block",
			"minecraft:material_instances" => [
				"*" => [
					"texture" => $this->getTextureName(),
					"render_method" => "opaque",
				],
			],
			"minecraft:destructible_by_mining" => ["seconds_to_destroy" => $this->hardness],
			"minecraft:light_emission" => $this->lightLevel,
			"minecraft:destructible_by_explosion" => ["explosion_resistance" => $this->blastResistance],
		];
		foreach($this->components as $name => $value){
			$components[$name] = $value;
		}

		return [
			"format_version" => "1.26.0",
			"minecraft:block" => [
				"description" => [
					"identifier" => $this->identifier,
					"menu_category" => [
						"category" => $this->creativeCategory,
					],
				],
				"components" => $components,
			],
		];
	}
}
