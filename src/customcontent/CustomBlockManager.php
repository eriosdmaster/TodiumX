<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\inventory\CreativeCategory;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use pocketmine\world\format\io\GlobalItemDataHandlers;
use function count;
use function str_replace;
use function strtolower;

/**
 * Registry for server-defined custom blocks.
 *
 * Blocks are registered with PocketMine's block serializer/deserializer and runtime state registry, appended to the
 * network block palette, and given an item form so they can be placed and appear in the creative menu.
 */
final class CustomBlockManager{
	/** @var array<string, CustomBlockDefinition> */
	private array $definitions = [];

	/**
	 * @var array<string, array{definition: CustomBlockDefinition, blockTypeId: int, networkId: int, factory: \Closure(): Block, item: Item}>
	 * @phpstan-var array<string, array{definition: CustomBlockDefinition, blockTypeId: int, networkId: int, factory: \Closure() : Block, item: Item}>
	 */
	private array $registered = [];

	private bool $finalized = false;

	public function __construct(private readonly \Logger $logger){}

	/**
	 * @throws CustomContentException
	 */
	public function register(CustomBlockDefinition $definition) : void{
		if($this->finalized){
			throw new CustomContentException("Custom blocks must be registered before the custom content is finalized");
		}
		$id = $definition->getIdentifier();
		if(isset($this->definitions[$id])){
			throw new CustomContentException("Custom block \"$id\" is already registered");
		}
		$this->definitions[$id] = $definition;
	}

	public function get(string $identifier) : ?CustomBlockDefinition{
		return $this->definitions[strtolower($identifier)] ?? null;
	}

	/**
	 * @return array<string, CustomBlockDefinition>
	 */
	public function getAll() : array{
		return $this->definitions;
	}

	public function hasBlocks() : bool{
		return count($this->definitions) > 0;
	}

	public function isFinalized() : bool{
		return $this->finalized;
	}

	/**
	 * Creates an item stack of a registered custom block.
	 *
	 * @throws CustomContentException if the block is unknown or not finalized yet
	 */
	public function createStack(string $identifier, int $count = 1) : Item{
		$identifier = strtolower($identifier);
		$entry = $this->registered[$identifier] ?? null;
		if($entry === null){
			throw new CustomContentException("Unknown custom block \"$identifier\"" . ($this->finalized ? "" : " (custom content is not finalized yet)"));
		}
		$item = clone $entry["item"];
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
		$itemDictionary = $typeConverter->getItemTypeDictionary();
		$blockDictionary = $typeConverter->getBlockTranslator()->getBlockStateDictionary();
		$blockSerializer = GlobalBlockStateHandlers::getSerializer();
		$blockDeserializer = GlobalBlockStateHandlers::getDeserializer();
		$itemSerializer = GlobalItemDataHandlers::getSerializer();
		$itemDeserializer = GlobalItemDataHandlers::getDeserializer();
		$parser = StringToItemParser::getInstance();

		foreach($this->definitions as $id => $definition){
			try{
				$blockTypeId = BlockTypeIds::newId();
				$factory = fn() : Block => new CustomBlock(
					new BlockIdentifier($blockTypeId),
					$definition->getDisplayName(),
					$definition->createTypeInfo(),
					$definition->getLightLevel()
				);
				$prototype = $factory();

				RuntimeBlockStateRegistry::getInstance()->register($prototype);

				$stateData = BlockStateData::current($id, []);
				$blockSerializer->map($prototype, $stateData);
				$blockDeserializer->map($id, static fn(BlockStateReader $reader) : Block => $factory());

				$networkId = $blockDictionary->addState($stateData);

				$numericId = $numericIdAllocator();
				$itemDictionary->addEntry(new ItemTypeEntry(
					$id,
					$numericId,
					false,
					1,
					new CacheableNbt(new CompoundTag())
				));

				$itemSerializer->mapBlock($prototype, static fn(Block $block) : SavedItemData => new SavedItemData($id, 0, $stateData));
				$itemDeserializer->mapBlock($id, static fn(SavedItemData $data) : Block => $factory());

				$item = $prototype->asItem();
				$parser->register($id, static fn(string $alias) : Item => $factory()->asItem());
				$parser->register(str_replace(":", "_", $id), static fn(string $alias) : Item => $factory()->asItem());
				CreativeInventory::getInstance()->add($item, self::creativeCategory($definition->getCreativeCategory()));

				$this->registered[$id] = [
					"definition" => $definition,
					"blockTypeId" => $blockTypeId,
					"networkId" => $networkId,
					"factory" => $factory,
					"item" => $item,
				];
			}catch(\Throwable $e){
				$this->logger->error("Could not register custom block \"$id\": " . $e->getMessage());
			}
		}

		if(count($this->registered) > 0){
			$this->logger->info("Registered " . count($this->registered) . " custom block(s)");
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
