# Behavior packs

TodiumX can load **behavior packs** (also called add-ons): data-driven content packs that provide entities,
blocks, items, recipes, loot tables, functions, structures, scripts and more.

The goal is parity with the way Falcon and the vanilla game treat behavior packs: packs are discovered from a
directory, validated against their `manifest.json`, ordered by their dependencies, offered to clients as add-on
packs, and made available to the server through a plugin API.

```
server/
├── behavior_packs/
│   ├── behavior_packs.yml
│   ├── my_addon/            # a pack directory (handy during development)
│   │   ├── manifest.json
│   │   ├── entities/
│   │   └── scripts/
│   ├── cool_mobs.mcpack     # a single pack archive
│   └── everything.mcaddon   # an archive bundling several packs
└── resource_packs/
```

## Configuration

`behavior_packs/behavior_packs.yml` is created automatically on first start:

```yaml
#Require clients to accept the behavior packs before joining.
force_behavior_packs: false

#Only load the listed packs, in this order. Empty means "load everything".
behavior_stack: []
# - my_addon
# - cool_mobs.mcpack

#Allow pack script modules to run (requires a script runtime, see below).
enable_scripts: false

#Reject packs whose min_engine_version is newer than this server.
strict_min_engine_version: false
```

## Supported pack formats

| Format | Description |
| --- | --- |
| Directory | A folder containing `manifest.json`. Convenient for development. It is packed into a zip automatically when a client downloads it. |
| `.mcpack` | A single pack archive. |
| `.zip` | Same as `.mcpack`. |
| `.mcaddon` | An archive that may contain several packs; every `manifest.json` inside it becomes a separate pack. |

Packs are discovered recursively, so an extracted add-on that contains several packs works without any extra
configuration. Discovery order is deterministic (sorted by filename), which matters because it is also the
fallback order used when nothing else decides the stack.

## Manifest handling

The manifest parser is intentionally more forgiving than a strict JSON parser, because the game itself is:

* `//` and `/* */` comments are accepted;
* `version` may be `[1, 2, 3]`, `"1.2.3"` or a bare integer;
* `settings` entries that are labels (no `name`/`default`) are skipped;
* unknown or malformed optional fields produce warnings instead of failing the pack.

Hard errors (which cause the pack to be skipped, with a log line) are:

* missing `header`, `header.uuid`, `header.name`, `header.version` or `modules`;
* an invalid pack/module UUID;
* an empty module list;
* a `script` module without an `entry`.

## Dependencies

Two kinds of dependencies exist, both taken from `manifest.json`:

```json
"dependencies": [
    { "uuid": "11111111-1111-1111-1111-111111111111", "version": [1, 0, 0] },
    { "module_name": "@minecraft/server", "version": "1.0.0" }
]
```

* **Pack dependencies** (`uuid`) must resolve to another loaded pack whose version satisfies the constraint.
  Packs with unsatisfied dependencies are removed from the stack (repeatedly, so a removed pack also removes
  the packs that depended on it), and reported in the log.
* **Script module dependencies** (`module_name`) are checked against a module registry. TodiumX ships the
  standard module names (`@minecraft/server`, `@minecraft/server-ui`, `@minecraft/server-gametest`,
  `@minecraft/server-net`, `@minecraft/server-admin`, `@minecraft/server-editor`,
  `@minecraft/server-graphics`).

The stack is topologically sorted so that a dependency always appears before the pack that uses it. Circular
dependencies are reported and left in discovery order.

Version constraints support the spellings the game accepts:

| Spelling | Meaning |
| --- | --- |
| `1.2.3` or `[1, 2, 3]` | exactly `1.2.3` |
| `[1.0.0, 2.0.0)` | `>= 1.0.0` and `< 2.0.0` |
| `(1.0.0, 2.0.0]` | `> 1.0.0` and `<= 2.0.0` |
| `>=1.0.0 <2.0.0` | comparator set |
| `^1.2.3` | `>= 1.2.3`, `< 2.0.0` |
| `~1.2.3` | `>= 1.2.3`, `< 1.3.0` |
| `1.x`, `1.2.x` | wildcard range |
| `*` | anything |

Malformed constraints are treated as an exact match and reported as a warning.

## Pack settings

Behavior packs may expose settings, which appear in the client's pack settings screen:

```json
"settings": [
    { "type": "label", "text": "Mob settings" },
    { "type": "toggle", "name": "aggressive", "default": true, "label": "Aggressive mobs" },
    { "type": "slider", "name": "speed", "default": 1.5 }
]
```

TodiumX stores defaults from the manifest and applies client changes sent through
`ServerboundPackSettingChangePacket`. Every value is validated against the declared type, so a client cannot
store a string in a boolean setting. Listeners can observe or veto changes with
`BehaviorPackSettingsChangeEvent`.

Supported setting types are `boolean`, `number`, `string` and string arrays (`"default": ["a", "b"]`, which
1.26.50+ clients send as an array value).

```php
use pocketmine\event\behaviorpack\BehaviorPackSettingsChangeEvent;

public function onPackSettingChange(BehaviorPackSettingsChangeEvent $event) : void{
    if($event->getSettingName() === "aggressive" && $event->getNewValue() === true){
        $event->cancel(); //refuse to enable aggressive mobs
    }
}
```

## Content index

Pack content is indexed and exposed through `BehaviorPackContent`:

```php
$pack = Server::getInstance()->getBehaviorPackManager()->getPackById("11111111-1111-1111-1111-111111111111");
$content = $pack->getContent();

foreach($content->getIdentifiers("entities") as $path => $identifier){
    $entity = $content->getJson($path); //decoded to arrays, comments allowed
    //$entity["minecraft:entity"]["description"]["identifier"] etc.
}
```

Indexed categories: `entities`, `blocks`, `items`, `recipes`, `loot_tables`, `functions`, `structures`,
`spawn_rules`, `trading`, `dialogue`, `animations`, `animation_controllers`, `models`, `particles`, `sounds`,
`texts`, `voxel_shapes`, `jigsaw_structures`, `feature_rules`, `biomes`, `scripts`.

`getValidationErrors()` reports files that could not be parsed, without preventing the pack from loading.

## Scripts

Packs may declare script modules:

```json
"modules": [
    { "type": "script", "uuid": "…", "version": [1, 0, 0], "entry": "scripts/main.js", "language": "javascript" }
]
```

Scripts execute in-process through an embedded **QuickJS** engine (PHP FFI bindings to `libquickjs` — no Node.js,
no child process; see `bin/quickjs/README.md`). When `enable_scripts: true` and QuickJS is available, the engine
is created automatically; `Server::getScriptRuntimeManager()->setRuntime()` can still inject a custom
`ScriptRuntime` implementation instead.

What the engine provides:

* **ES modules** — the entry point and the pack's whole `scripts/` directory are extracted and evaluated as
  modules, so relative imports (`./lib.js`) work;
* **`@minecraft/*` shims** — imports of `@minecraft/server` (plus `-ui`, `-admin`, `-net`, `-gametest`,
  `-graphics`) resolve to bundled shim modules. `system.run`/`runTimeout`/`runInterval`/`clearRun` are driven by
  the server tick, `console.log`/`info`/`warn`/`error` are routed to the server log, event collections
  (`world.afterEvents.*`) are subscribable stubs, and gameplay APIs throw informative errors until implemented;
* **safety rails** — 256 MB engine memory limit, 10 s deadline per evaluation/tick (enforced with QuickJS'
  interrupt handler), bounded promise-job draining per tick, and deterministic cleanup on shutdown.

Errors are contained: a script that fails to parse, throws at load time (reported through the module evaluation
promise, per the ES spec) or throws inside a timer callback is reported to the log and skipped; the rest of the
pack and the server keep working.

Scripts only run when `enable_scripts: true`. Two packs can never claim the same script module UUID: module
UUIDs select script permissions, so the first pack wins and the duplicate is rejected with a warning.

```php
use pocketmine\behaviorpacks\script\ScriptRuntime;
use pocketmine\behaviorpacks\script\ScriptPack;

final class MyRuntime implements ScriptRuntime{
    public function getName() : string{ return "my-engine"; }

    public function load(ScriptPack $pack) : void{
        //read $pack->getEntryContents(), boot your engine, expose @minecraft/server bindings
    }

    public function tick(int $currentTick) : void{}

    public function close() : void{}
}

Server::getInstance()->getScriptRuntimeManager()->setRuntime(new MyRuntime());
```

## Client synchronisation

Loaded behavior packs are offered to clients together with resource packs:

* `ResourcePacksInfoPacket` lists every pack; behavior packs are flagged as add-on packs and, when scripts are
  enabled, as script packs;
* `ResourcePackDataInfoPacket` uses the `BEHAVIORS` pack type and serves the archive in 256 KiB chunks;
* `ResourcePackStackPacket` applies the stack, behavior packs first.

Directory packs are packed into a deterministic zip (sorted file list, fixed timestamp) before being sent, so
the SHA-256 advertised to clients is stable between restarts.

## Plugin API

```php
$manager = Server::getInstance()->getBehaviorPackManager();

$manager->getPacks();                    //BehaviorPack[] in stack order
$manager->getPackById($uuid);            //?BehaviorPack
$manager->getPackIdList();               //string[]
$manager->getSettingValue($uuid, "speed");
$manager->setSettingValue($uuid, "speed", 2.0);
$manager->getUnresolvedDependencies();   //uuid => list of problems
$manager->setBehaviorPacksRequired(true);
$manager->reload();                      //rescan the directory
```

`BehaviorPackLoadEvent` is fired once, after plugins are loaded, so a plugin can inspect packs and register a
script runtime:

```php
use pocketmine\event\behaviorpack\BehaviorPackLoadEvent;

public function onBehaviorPackLoad(BehaviorPackLoadEvent $event) : void{
    foreach($event->getScriptPacks() as $pack){
        $this->logger->info("Pack with scripts: " . $pack->getPackName());
    }
}
```

## Differences from Falcon

Falcon is written in C++ and executes JavaScript through an embedded engine with full `@minecraft/server`
bindings. TodiumX mirrors its discovery, validation, dependency, settings and client-sync behaviour in PHP, and
executes scripts through an embedded QuickJS engine — but gameplay bindings (entities, blocks, items, forms) are
stubs for now, so packs that only log, schedule and use module imports work fully, while packs that manipulate
the world will report unimplemented APIs.
