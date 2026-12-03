<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\inventory\CreativeCategory;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\StringToItemParser;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\world\format\io\GlobalItemDataHandlers;
use function count;
use function str_replace;
use function strtolower;

/**
 * Registry for server-defined custom items.
 *
 * Registration only records the definition; {@link CustomItemManager::finalize()} wires it into PocketMine's item
 * pipeline (type dictionary, serializers, command parser and creative menu). Finalization happens once, after
 * plugins are loaded and before worlds are, so item type IDs stay stable across restarts.
 */
final class CustomItemManager{
	/** @var array<string, CustomItemDefinition> */
	private array $definitions = [];

	/**
	 * @var array<string, array{definition: CustomItemDefinition, internalId: int, factory: \Closure(): Item}>
	 * @phpstan-var array<string, array{definition: CustomItemDefinition, internalId: int, factory: \Closure() : Item}>
	 */
	private array $registered = [];

	private bool $finalized = false;

	public function __construct(private readonly \Logger $logger){}

	/**
	 * @throws CustomContentException
	 */
	public function register(CustomItemDefinition $definition) : void{
		if($this->finalized){
			throw new CustomContentException("Custom items must be registered before the custom content is finalized");
		}
		$id = $definition->getIdentifier();
		if(isset($this->definitions[$id])){
			throw new CustomContentException("Custom item \"$id\" is already registered");
		}
		$this->definitions[$id] = $definition;
	}

	public function get(string $identifier) : ?CustomItemDefinition{
		return $this->definitions[strtolower($identifier)] ?? null;
	}

	/**
	 * @return array<string, CustomItemDefinition>
	 */
	public function getAll() : array{
		return $this->definitions;
	}

	public function hasItems() : bool{
		return count($this->definitions) > 0;
	}

	public function isFinalized() : bool{
		return $this->finalized;
	}

	/**
	 * Creates a stack of a registered custom item.
	 *
	 * @throws CustomContentException if the item is unknown or not finalized yet
	 */
	public function createStack(string $identifier, int $count = 1) : Item{
		$identifier = strtolower($identifier);
		$entry = $this->registered[$identifier] ?? null;
		if($entry === null){
			throw new CustomContentException("Unknown custom item \"$identifier\"" . ($this->finalized ? "" : " (custom content is not finalized yet)"));
		}
		$item = ($entry["factory"])();
		$item->setCount($count);
		return $item;
	}

	/**
	 * @param \Closure() : int $numericIdAllocator
	 */
	public function finalize(\Closure $numericIdAllocator) : void{
		if($this->finalized){
			return;
		}
		$this->finalized = true;

		$typeConverter = TypeConverter::getInstance();
		$dictionary = $typeConverter->getItemTypeDictionary();
		$serializer = GlobalItemDataHandlers::getSerializer();
		$deserializer = GlobalItemDataHandlers::getDeserializer();
		$parser = StringToItemParser::getInstance();

		foreach($this->definitions as $id => $definition){
			try{
				$numericId = $numericIdAllocator();
				$dictionary->addEntry(new ItemTypeEntry(
					$id,
					$numericId,
					true,
					1,
					new CacheableNbt(new CompoundTag())
				));

				$internalId = ItemTypeIds::newId();
				$factory = fn() : Item => new CustomItem(
					new ItemIdentifier($internalId),
					$definition->getDisplayName(),
					$definition->getMaxStackSize()
				);
				$prototype = $factory();

				$serializer->map($prototype, static fn(Item $item) : SavedItemData => new SavedItemData($id));
				$deserializer->map($id, static fn(SavedItemData $data) : Item => $factory());

				$parser->register($id, static fn(string $alias) : Item => $factory());
				$shortName = str_replace(":", "_", $id);
				$parser->register($shortName, static fn(string $alias) : Item => $factory());

				CreativeInventory::getInstance()->add($factory(), self::creativeCategory($definition->getCreativeCategory()));

				$this->registered[$id] = [
					"definition" => $definition,
					"internalId" => $internalId,
					"factory" => $factory,
				];
			}catch(\Throwable $e){
				$this->logger->error("Could not register custom item \"$id\": " . $e->getMessage());
			}
		}

		if(count($this->registered) > 0){
			$this->logger->info("Registered " . count($this->registered) . " custom item(s)");
		}
	}

	private static function creativeCategory(string $category) : CreativeCategory{
		return match($category){
			"construction" => CreativeCategory::CONSTRUCTION,
			"nature" => CreativeCategory::NATURE,
			"equipment" => CreativeCategory::EQUIPMENT,
			default => CreativeCategory::ITEMS,
		};
	}
}
