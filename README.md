# TodiumX

TodiumX is a Minecraft: Bedrock Edition server written in PHP, forked from
[PocketMine-MP](https://github.com/pmmp/PocketMine-MP). It continues the project after PocketMine-MP's
end-of-support announcement and adds first-class support for **behavior packs** (data-driven add-ons).

## Features

* **Minecraft: Bedrock Edition 1.26.66** (protocol 2225) — see [docs/protocol-1.26.66.md](docs/protocol-1.26.66.md)
  for the exact migration status.
* **Custom blocks & items API** — plugins register data-driven blocks and items in PHP; the server wires them
  into the item registry, block palette, creative menu, command parser and world storage, and generates the
  client add-on automatically. See [docs/custom-content.md](docs/custom-content.md).
* **Behavior pack system** — discovers `.mcpack`, `.mcaddon`, `.zip` and plain directories, validates manifests,
  resolves dependencies, exposes pack settings, indexes pack content and offers packs to clients as add-ons.
  See [docs/behavior-packs.md](docs/behavior-packs.md).
* **Script API (QuickJS)** — behavior pack scripts run in-process on an embedded QuickJS engine (PHP FFI): ES
  modules, `@minecraft/server` shims with working `system.run*` timers, console-to-logger bridge and execution
  deadlines.
* **NetherNet transport** — clients on 1.26.60+ can connect over WebRTC. Signaling and the WebRTC stack run
  in-process via [axolotl-pm/nethernet](https://github.com/axolotl-pm/NetherNet) and `ext-webrtc`; there is no
  Node.js agent or extra process to start. See [docs/nethernet.md](docs/nethernet.md).
* **Everything PocketMine-MP 5.44.4 provides** — plugins, worlds, entities, inventory, commands, an extensive
  plugin API and the same PHP namespace (`pocketmine\`), so existing PocketMine-MP 5 plugins keep working.

Known gaps in the 1.26.66 migration are tracked explicitly in
[docs/protocol-1.26.66.md](docs/protocol-1.26.66.md#not-yet-migrated) rather than silently ignored.

## Requirements

* PHP 8.1 or newer (64-bit), with the extensions required by `composer.json` (`ext-webrtc` is needed for
  NetherNet; install it from [axolotl-pm/ext-webrtc](https://github.com/axolotl-pm/ext-webrtc) or build Composer
  dependencies with `--ignore-platform-req=ext-webrtc` if you do not use NetherNet)
  (`chunkutils2`, `crypto`, `encoding`, `igbinary`, `leveldb`, `morton`, `pmmpthread`, `yaml`, …)
* Linux, macOS or Windows

Prebuilt PHP binaries for PocketMine are available from [pmmp/PHP-Binaries](https://github.com/pmmp/PHP-Binaries).

## Getting started

1. Download `TodiumX.phar` from the releases page, or build it yourself (below).
2. Create a directory and put `TodiumX.phar` in it together with `start.sh` / `start.cmd`.
3. Start the server:

   ```bash
   chmod +x start.sh
   ./start.sh
   ```

4. Drop behavior packs into `behavior_packs/` (or edit `behavior_packs/behavior_packs.yml`) and restart.
5. Optional: install `ext-webrtc`, set `enabled: true` in `nethernet.yml` and open the signaling (TCP) and
   WebRTC (UDP) ports — no separate process is needed.

`start.sh` also accepts `PocketMine-MP.phar`, so an existing installation can be reused.

## Building

```bash
composer install
composer make-server
```

This produces `TodiumX.phar` in the project root.

For development, run the server directly from source:

```bash
composer install
php src/pocketmine/PocketMine.php
```

## Behavior packs in 30 seconds

```
behavior_packs/
└── my_addon/
    ├── manifest.json
    ├── entities/
    └── scripts/
```

```json
{
    "format_version": 2,
    "header": {
        "name": "My Addon",
        "description": "Example pack",
        "uuid": "11111111-1111-1111-1111-111111111111",
        "version": [1, 0, 0],
        "min_engine_version": [1, 26, 0]
    },
    "modules": [
        { "type": "data", "uuid": "22222222-2222-2222-2222-222222222222", "version": [1, 0, 0] }
    ]
}
```

Packs are validated, ordered by dependencies, offered to clients and exposed to plugins through
`Server::getBehaviorPackManager()`. Full documentation: [docs/behavior-packs.md](docs/behavior-packs.md).

## Project layout

| Path | Contents |
| --- | --- |
| `src/` | Server source (PHP namespace `pocketmine`) |
| `src/behaviorpacks/` | Behavior pack discovery, manifests, content index, script runtime hook |
| `src/customcontent/` | Custom block/item definitions and registries (`Server::getCustomItemManager()`) |
| `src/network/nethernet/` | NetherNet transport adapter (axolotl-pm/nethernet + ext-webrtc, in-process) |
| `protocol/` | Vendored, patched Bedrock protocol implementation (`pocketmine/bedrock-protocol` fork) |
| `docs/` | Behavior pack and protocol documentation |
| `tests/phpunit/` | Unit tests, including behavior pack fixtures |

`protocol/` is a local Composer path repository, so protocol changes are part of this repository rather than a
separate dependency.

## Tests

```bash
vendor/bin/phpunit --bootstrap vendor/autoload.php tests/phpunit/behaviorpacks
```

## License and attribution

TodiumX is licensed under the **LGPL-3.0**, the same license as PocketMine-MP.

This project is a fork of [PocketMine-MP](https://github.com/pmmp/PocketMine-MP) by the PocketMine Team, which in
turn builds on years of work by many contributors. The original copyright notices are preserved in every file.
Behavior pack handling was modelled on [Falcon](https://github.com/Falcon-MC/Falcon) (a C++ Bedrock server) and
on Mojang's public protocol reference.

TodiumX is not affiliated with Mojang, Microsoft or the PocketMine-MP team.

## Upstream

PocketMine-MP announced end of support and no longer ships updates for new Minecraft versions. If you are
looking for the original project, see <https://github.com/pmmp/PocketMine-MP>.
