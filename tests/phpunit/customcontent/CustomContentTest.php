<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockToolType;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\item\StringToItemParser;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use pocketmine\world\format\io\GlobalItemDataHandlers;

class CustomContentTest extends TestCase{
	private static CustomItemManager $itemManager;
	private static CustomBlockManager $blockManager;

	public static function setUpBeforeClass() : void{
		if(!extension_loaded("encoding")){
			self::markTestSkipped("ext-encoding is required for the item/block state pipeline");
		}
		$logger = new class implements \Logger{
			public function emergency($m) : void{}
			public function alert($m) : void{}
			public function critical($m) : void{}
			public function error($m) : void{}
			public function warning($m) : void{}
			public function notice($m) : void{}
			public function info($m) : void{}
			public function debug($m) : void{}
			public function log($l, $m) : void{}
			public function logException(\Throwable $e, $trace = null) : void{}
		};
		self::$itemManager = new CustomItemManager($logger);
		self::$blockManager = new CustomBlockManager($logger);

		self::$itemManager->register(new CustomItemDefinition(
			"todiumx:ruby",
			"Ruby",
			maxStackSize: 32,
			components: ["minecraft:foil" => true]
		));
		self::$blockManager->register(new CustomBlockDefinition(
			"todiumx:ruby_block",
			"Ruby Block",
			hardness: 2.5,
			toolType: BlockToolType::PICKAXE,
			lightLevel: 7
		));

		$nextId = 10000;
		$allocator = static function() use (&$nextId) : int{
			return $nextId++;
		};
		self::$itemManager->finalize($allocator);
		self::$blockManager->finalize($allocator);
	}

	public function testDefinitionsAreRegistered() : void{
		self::assertNotNull(self::$itemManager->get("todiumx:ruby"));
		self::assertNotNull(self::$blockManager->get("todiumx:ruby_block"));
		self::assertNull(self::$itemManager->get("todiumx:missing"));
		self::assertTrue(self::$itemManager->isFinalized());
	}

	public function testDuplicateRegistrationFails() : void{
		$this->expectException(CustomContentException::class);
		self::$itemManager->register(new CustomItemDefinition("todiumx:ruby", "Ruby"));
	}

	public function testInvalidIdentifierFails() : void{
		$this->expectException(CustomContentException::class);
		new CustomItemDefinition("ruby", "No namespace");
	}

	public function testCustomItemIsResolvable() : void{
		$item = self::$itemManager->createStack("todiumx:ruby", 5);
		self::assertSame(5, $item->getCount());
		self::assertSame("Ruby", $item->getName());
		self::assertSame(32, $item->getMaxStackSize());

		//registered in the item type dictionary used by ItemRegistryPacket
		$dictionary = TypeConverter::getInstance()->getItemTypeDictionary();
		$numericId = $dictionary->fromStringId("todiumx:ruby");
		self::assertGreaterThanOrEqual(10000, $numericId);

		//registered in the command parser, both spellings
		self::assertNotNull(StringToItemParser::getInstance()->parse("todiumx:ruby"));
		self::assertNotNull(StringToItemParser::getInstance()->parse("todiumx_ruby"));
	}

	public function testCustomItemSurvivesSaveRoundTrip() : void{
		$item = self::$itemManager->createStack("todiumx:ruby");
		$serializer = GlobalItemDataHandlers::getSerializer();
		$deserializer = GlobalItemDataHandlers::getDeserializer();

		$saved = $serializer->serializeStack($item);
		self::assertSame("todiumx:ruby", $saved->getTypeData()->getName());

		$restored = $deserializer->deserializeStack($saved);
		self::assertTrue($restored->equals($item));
	}

	public function testCustomBlockIsResolvableAndPlaceable() : void{
		$item = self::$blockManager->createStack("todiumx:ruby_block");
		self::assertSame("Ruby Block", $item->getName());

		$block = $item->getBlock();
		self::assertSame("Ruby Block", $block->getName());
		self::assertSame(7, $block->getLightLevel());

		//registered in the network block palette
		$dictionary = TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary();
		$stateData = \pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->serializeBlock($block);
		$networkId = $dictionary->lookupStateIdFromData($stateData);
		self::assertNotNull($networkId);
		self::assertSame($stateData->getName(), $dictionary->generateDataFromStateId($networkId)?->getName());

		//and in the command parser
		self::assertNotNull(StringToItemParser::getInstance()->parse("todiumx:ruby_block"));
	}

	public function testCustomBlockItemSurvivesSaveRoundTrip() : void{
		$item = self::$blockManager->createStack("todiumx:ruby_block");
		$serializer = GlobalItemDataHandlers::getSerializer();
		$deserializer = GlobalItemDataHandlers::getDeserializer();

		$saved = $serializer->serializeStack($item);
		self::assertSame("todiumx:ruby_block", $saved->getTypeData()->getName());

		$restored = $deserializer->deserializeStack($saved);
		self::assertTrue($restored->equals($item));
	}

	public function testClientJsonDefinitions() : void{
		$blockJson = self::$blockManager->get("todiumx:ruby_block")?->toClientJson();
		self::assertIsArray($blockJson);
		self::assertSame("todiumx:ruby_block", $blockJson["minecraft:block"]["description"]["identifier"]);
		self::assertSame(7, $blockJson["minecraft:block"]["components"]["minecraft:light_emission"]);
		self::assertSame("todiumx_ruby_block", $blockJson["minecraft:block"]["components"]["minecraft:material_instances"]["*"]["texture"]);

		$itemJson = self::$itemManager->get("todiumx:ruby")?->toClientJson();
		self::assertIsArray($itemJson);
		self::assertSame("todiumx:ruby", $itemJson["minecraft:item"]["description"]["identifier"]);
		self::assertTrue($itemJson["minecraft:item"]["components"]["minecraft:foil"]);
	}
}
