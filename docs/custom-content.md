# Custom blocks and items

TodiumX ships a custom content API that lets plugins define **custom blocks** and **custom items** in pure PHP —
no resource pack authoring required to get started, no restart-time file editing.

What works out of the box:

* unique namespaced identifiers (`todiumx:ruby`, `todiumx:ruby_block`);
* custom items: stack size, components (foil, glint, food, …), creative menu entry, `/give` and command parsing;
* custom blocks: hardness/tool/tier, blast resistance, light emission, creative menu entry, placement, mining,
  saving and loading in worlds, and the client-side block definition (sent as a generated add-on pack);
* both survive world save/load round-trips through PocketMine's item/block serialization pipeline;
* clients receive everything automatically: item registry entries, the extended block palette and the generated
  behavior pack with the data-driven definitions.

## Quick start (plugin)

```php
use pocketmine\customcontent\CustomBlockDefinition;
use pocketmine\customcontent\CustomItemDefinition;
use pocketmine\block\BlockToolType;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase{

    protected function onEnable() : void{
        $server = $this->getServer();

        // a custom item
        $server->getCustomItemManager()->register(new CustomItemDefinition(
            "todiumx:ruby",
            "Ruby",
            maxStackSize: 32,
            components: ["minecraft:foil" => true],
            creativeCategory: "items"        // construction | nature | equipment | items
        ));

        // a custom block
        $server->getCustomBlockManager()->register(new CustomBlockDefinition(
            "todiumx:ruby_block",
            "Ruby Block",
            hardness: 2.5,
            toolType: BlockToolType::PICKAXE,
            toolHarvestLevel: 1,             // ToolTier::IRON equivalent
            lightLevel: 7,
            creativeCategory: "construction"
        ));
    }
}
```

Definitions must be registered before the server finalizes custom content, which happens right after the
`PluginEnableOrder::STARTUP` phase. Registering from `onEnable()` (or `onLoad()`) is always safe; registering
later throws `CustomContentException`.

## Using the content

```php
$server = Server::getInstance();

// item stacks
$ruby = $server->getCustomItemManager()->createStack("todiumx:ruby", 5);
$blockItem = $server->getCustomBlockManager()->createStack("todiumx:ruby_block");

// also available to players through /give and the creative menu, and to commands as
// "todiumx:ruby" or "todiumx_ruby"

// definitions after finalization
$definition = $server->getCustomItemManager()->get("todiumx:ruby");
$allBlocks = $server->getCustomBlockManager()->getAll();
```

## API reference

### `CustomItemDefinition`

| Parameter | Type | Default | Notes |
| --- | --- | --- | --- |
| `$identifier` | `string` | — | `namespace:name`, `[a-z0-9_]`, unique |
| `$displayName` | `string` | — | shown in game |
| `$maxStackSize` | `int` | `64` | 1–64 |
| `$components` | `array<string, mixed>` | `[]` | extra `minecraft:*` item components, merged over the defaults |
| `$creativeCategory` | `string` | `"items"` | `construction`, `nature`, `equipment` or `items` |
| `$texture` | `?string` | identifier with `_` | texture short name (see Textures) |

### `CustomBlockDefinition`

| Parameter | Type | Default | Notes |
| --- | --- | --- | --- |
| `$identifier` | `string` | — | `namespace:name`, unique |
| `$displayName` | `string` | — | shown in game |
| `$hardness` | `float` | `1.0` | `0` = instant break |
| `$toolType` | `int` | `BlockToolType::NONE` | e.g. `PICKAXE`, `AXE`, `SHOVEL` |
| `$toolHarvestLevel` | `int` | `0` | minimum tool tier |
| `$blastResistance` | `?float` | `5 × hardness` | |
| `$lightLevel` | `int` | `0` | 0–15 |
| `$components` | `array<string, mixed>` | `[]` | extra `minecraft:*` block components |
| `$creativeCategory` | `string` | `"construction"` | |
| `$texture` | `?string` | identifier with `_` | |

Blocks are **stateless** in this version: one network state per identifier. Use separate identifiers for
variants (e.g. `..._block_lit`). Behaviour beyond the definition (drops, interactions) can be added by
subclassing `pocketmine\customcontent\CustomBlock` and registering the class directly:

```php
use pocketmine\Server;
use pocketmine\item\VanillaItems;

class RubyOre extends CustomBlock{
    public function getDropsForCompatibleTool(Item $item) : array{
        $drop = Server::getInstance()->getCustomItemManager()->createStack("todiumx:ruby");
        return $drop->isNull() ? [] : [$drop];
    }
}
```

## Textures and models

Blocks and items are sent to clients as **data-driven definitions** inside a generated add-on pack
(`behavior_packs/.cache/todiumx_custom_content`, rebuilt on every start). Each definition references a texture
short name (`todiumx_ruby_block` by default, or whatever you pass as `$texture`).

The pack does not include textures. To make content render with art:

1. create a **resource pack** with your textures and `textures/item_texture.json` /
   `textures/terrain_texture.json` entries mapping the short names to files;
2. drop it into `resource_packs/` and add it to `resource_packs.yml`.

Without a resource pack, custom blocks still place, mine and persist — they just render with the missing-texture
pattern, and items show the same in inventory.

## How it works

* **Server side**: every custom item gets a type ID from `ItemTypeIds::newId()` and an entry in the network item
  type dictionary (`ItemRegistryPacket`); every custom block gets a type ID from `BlockTypeIds::newId()`, is
  registered in `RuntimeBlockStateRegistry`, mapped in the block object serializer/deserializer, and appended to
  the network block palette (`StartGamePacket`), so chunk serialization and world storage work unchanged.
* **Client side**: the item registry entries carry `component_based: true`, the palette includes the custom
  states, and the generated behavior pack defines `minecraft:block` / `minecraft:item` with the components from
  the definition (`minecraft:icon`, `minecraft:max_stack_size`, `minecraft:light_emission`,
  `minecraft:destructible_by_mining`, `minecraft:material_instances`, …).
* Item numeric IDs are allocated by the server from 10000 upward, away from the vanilla range.
* Finalization is idempotent: calling it again is a no-op, and the generated pack is rebuilt every start.

## Limitations

* Blocks are stateless — no block states/properties yet (planned: `describeBlockItemState` overrides).
* `CustomBlock` instances are cloned per state by the engine; per-block mutable state belongs in a `Tile`
  (pass a tile class via a custom `BlockIdentifier` subclass if needed).
* Textures, geometry and sounds need a resource pack as described above.
* Definitions are registered in code, not from files; a JSON-definition loader can be layered on top by a plugin.
