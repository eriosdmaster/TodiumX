<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use function in_array;
use function preg_match;
use function str_replace;
use function strtolower;
use function trim;

/**
 * Definition of a custom item registered through {@link CustomItemManager}.
 *
 * The item is sent to clients both through the item registry packet and through a generated behavior pack, so the
 * client knows its identifier, components and creative entry. A resource pack is still required for custom
 * textures and geometry.
 */
final class CustomItemDefinition{
	public const CREATIVE_CATEGORIES = ["construction", "nature", "equipment", "items"];

	private string $identifier;
	private string $displayName;
	private int $maxStackSize;
	private array $components;
	private string $creativeCategory;
	private ?string $texture;

	/**
	 * @param string               $identifier       Namespaced identifier, e.g. "todiumx:ruby".
	 * @param string               $displayName      Human readable name shown in game.
	 * @param int                  $maxStackSize     1-64.
	 * @param array<string, mixed> $components       Extra "minecraft:*" item components, merged over the defaults.
	 * @param string               $creativeCategory One of {@link CustomItemDefinition::CREATIVE_CATEGORIES}.
	 * @param string|null          $texture          Texture short name for "minecraft:icon"; defaults to a sanitized identifier.
	 *
	 * @throws CustomContentException
	 */
	public function __construct(
		string $identifier,
		string $displayName,
		int $maxStackSize = 64,
		array $components = [],
		string $creativeCategory = "items",
		?string $texture = null
	){
		$identifier = strtolower(trim($identifier));
		if(preg_match('/^[a-z0-9_]+:[a-z0-9_]+$/', $identifier) !== 1){
			throw new CustomContentException("Invalid item identifier \"$identifier\": expected \"namespace:name\" using [a-z0-9_]");
		}
		if(trim($displayName) === ""){
			throw new CustomContentException("Custom item \"$identifier\" needs a display name");
		}
		if($maxStackSize < 1 || $maxStackSize > 64){
			throw new CustomContentException("Custom item \"$identifier\" max stack size must be between 1 and 64, got $maxStackSize");
		}
		$creativeCategory = strtolower($creativeCategory);
		if(!in_array($creativeCategory, self::CREATIVE_CATEGORIES, true)){
			throw new CustomContentException("Custom item \"$identifier\" has unknown creative category \"$creativeCategory\"");
		}

		$this->identifier = $identifier;
		$this->displayName = $displayName;
		$this->maxStackSize = $maxStackSize;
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

	public function getMaxStackSize() : int{
		return $this->maxStackSize;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getComponents() : array{
		return $this->components;
	}

	public function getCreativeCategory() : string{
		return $this->creativeCategory;
	}

	public function getTexture() : ?string{
		return $this->texture;
	}

	/**
	 * Texture short name used by the generated behavior pack, e.g. "todiumx_ruby".
	 */
	public function getTextureName() : string{
		if($this->texture !== null){
			return $this->texture;
		}
		return str_replace(":", "_", $this->identifier);
	}

	/**
	 * Returns the "minecraft:item" object sent to clients in the generated behavior pack.
	 *
	 * @return array<string, mixed>
	 */
	public function toClientJson() : array{
		$components = [
			"minecraft:icon" => ["texture" => $this->getTextureName()],
			"minecraft:max_stack_size" => $this->maxStackSize,
			"minecraft:display_name" => ["value" => $this->displayName],
		];
		foreach($this->components as $name => $value){
			$components[$name] = $value;
		}

		return [
			"format_version" => "1.26.0",
			"minecraft:item" => [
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
