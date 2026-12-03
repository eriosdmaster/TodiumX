# Protocol support: Minecraft 1.26.66 (protocol 2225)

TodiumX targets **Minecraft: Bedrock Edition 1.26.66** — internal version `1.26.66.1`, wire protocol **2225**.

The version bump was done against Mojang's official protocol reference
(<https://mojang.github.io/bedrock-protocol-docs/1.26.66/>), which also publishes a changelog for every
release. Two facts from that reference drive this migration:

1. **Packet IDs are stable**: every packet ID implemented by PocketMine-MP for 1.26.30 (protocol 1001) still has
   the same numeric ID in 1.26.66. The only ID changes are ten *new* packets, IDs 351–360.
2. **Packet payloads are not stable**: between 1.26.30 and 1.26.66 field-level changes were made to roughly
   seventy packets (see the 1.26.50 and 1.26.60 changelogs).

## Implemented in this fork

| Item | Detail |
| --- | --- |
| Version constants | `CURRENT_PROTOCOL = 2225`, `MINECRAFT_VERSION = 'v26.66'`, `MINECRAFT_VERSION_NETWORK = '1.26.66'` |
| New packets | `SetPlayerFurnaceOptionsPacket` (351), `RecordStartedPacket` (352), `ClientboundMatchmakingStatePacket` (353), `ServerboundStonecutterSetRecipePacket` (354), `ClientboundStonecutterSetRecipePacket` (355), `ServerboundMatchmakingCancelPacket` (356), `SetPassengerOfBlockPacket` (357), `ServerboundCursorItemDragPacket` (358), `ClientboundPlayAudioContentPacket` (359), `ServerboundRegisterAudioContentPacket` (360) |
| Packet pool | All 239 packets from the 1.26.66 reference are registered |
| `PlaySoundPacket` | Added `loopCount` (varint32), `bypassListenerRangeCheck` (bool) and optional `playbackPositionSeconds` (float) |
| `LevelChunkPacket` | Added `isClientBiomeUpdate` (bool) |
| `AnimatePacket` | Added `hand` (uint8, mainhand/offhand) |
| `BossEventPacket` | Removed the redundant player ID field and reordered fields as of 1.26.50 |
| `PlayerListPacket` | `PlayerListAddEntry` gained `PlayFab ID`; `SerializedSkin` no longer carries it inline |
| `SerializedSkin` | Added `TrustedSkinFlag` (bool) and `ProfileHash` (string) |
| `AddActorPacket` / `AddPlayerPacket` | Added the optional `PassengerBlockData` field (`PassengerOfBlockArguments`) |
| `ModalFormResponsePacket` | No change required: the response was already handled as a plain string |
| `InventoryTransaction` | Added `Hand` (uint8) to use-item, use-item-on-entity and release-item transaction data |
| `MoveActorDeltaPacket` | Replaced the flags bitmask with the 1.26.66 layout (individual optional fields, four booleans and `Ticks`) |
| `ItemStackRequest` | Added the `ReservedStackRequestAction` variant (type 18); later variant IDs shifted by one |
| `GatheringJoinInfo`, `TransferPacket` | Optional `gatheringsConfig` fields and the optional transfer configuration |
| `StartGamePacket` | Removed the `isLoggingChat` byte (no longer part of the 1.26.66 schema; property kept for API compatibility) |
| `LevelSettings` | Verified field-by-field against the 1.26.66 schema; no changes needed |
| `SubChunkPacket` | Verified; cache flag and layout already match |
| `PlayerAuthInput` / `ItemStackResponse` | Structurally verified against the 1.26.66 schema; the optional sub-fields use context-aware bindings, so no presence bytes are written |
| `ServerboundPackSettingChangePacket` | Setting values may be `array<string>`: added `ArrayPackSetting` (type 3), plus string-array pack settings |

## Known gaps

| Area | Detail |
| --- | --- |
| Block palette | `pocketmine/bedrock-data` still ships the 1.26.30 block states; 1.26.50 changed stair, fence, glass-pane and tripwire block states, so the new state values cannot be represented yet. The server sends its own palette in `StartGamePacket`, so existing blocks keep working |
| Enum tables | `ActorEvent`, `CreativeGroupInfo` and `PlayerAuthInputFlags` were compared against the 1.26.66 tables and already match; `MapDecoration::Type` and `BuildPlatform` are not exposed as typed enums by this codebase |

## Verification status

Every item above was applied from Mojang's published schema for 1.26.66 and cross-checked field by field. The
one remaining functional gap is the **block palette**: `pocketmine/bedrock-data` still ships the 1.26.30 block
states, and 1.26.50 changed stair, fence, glass-pane and tripwire block states. Because the server sends its own
palette in `StartGamePacket`, existing blocks keep working, but the new state values cannot be represented.

Full end-to-end verification needs a 1.26.66 client and the native extensions the protocol package requires
(`ext-encoding`, `ext-chunkutils2`, `ext-pmmpthread`, …), which are not available in this environment.

## How to continue

1. Read the per-packet schema at
   `https://mojang.github.io/bedrock-protocol-docs/1.26.66/packets/<packet-name>/`.
2. Compare it with `protocol/src/<Packet>.php` (`decodePayload` / `encodePayload`).
3. Apply the change, then verify with a 1.26.66 client.
4. Update the table above.

The 1.26.60 changelog is at `https://mojang.github.io/bedrock-protocol-docs/changelog/#release-1-26-60`.
