// GENERATED FILE — do not edit by hand.
// Generated from the official @minecraft/server TypeScript definitions by tools/generate-script-shim.php.
// Regenerate with: php tools/generate-script-shim.php <index.d.ts> [output.js]
//
// Every exported class routes method calls and property access through the __todiumx_call bridge, which is
// served synchronously by the PHP server process (see ScriptApiDispatcher). Enums carry the exact values from
// the official definitions.
const __TodiumxJSError = globalThis.Error;
const __TodiumxSingletonOverrides = globalThis.__todiumx_singleton_overrides ?? {};
const __defs = {
    "AimAssistCategory": {
        "extends": null,
        "methods": [
            "getBlockPriorities",
            "getBlockTagPriorities",
            "getEntityPriorities",
            "getEntityTypeFamilyPriorities"
        ],
        "props": {
            "defaultBlockPriority": "r",
            "defaultEntityPriority": "r",
            "identifier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "AimAssistCategorySettings": {
        "extends": null,
        "methods": [
            "getBlockPriorities",
            "getBlockTagPriorities",
            "getEntityPriorities",
            "getEntityTypeFamilyPriorities",
            "setBlockTagPriorities",
            "setEntityTypeFamilyPriorities"
        ],
        "props": {
            "defaultBlockPriority": "rw",
            "defaultEntityPriority": "rw",
            "identifier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "AimAssistPreset": {
        "extends": null,
        "methods": [
            "getExcludedBlockTagTargets",
            "getExcludedBlockTargets",
            "getExcludedEntityTargets",
            "getExcludedEntityTypeFamilyTargets",
            "getItemSettings",
            "getLiquidTargetingItems"
        ],
        "props": {
            "defaultItemSettings": "r",
            "handSettings": "r",
            "identifier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "AimAssistPresetSettings": {
        "extends": null,
        "methods": [
            "getExcludedBlockTagTargets",
            "getExcludedBlockTargets",
            "getExcludedEntityTargets",
            "getExcludedEntityTypeFamilyTargets",
            "getItemSettings",
            "getLiquidTargetingItems",
            "setExcludedBlockTagTargets",
            "setExcludedBlockTargets",
            "setExcludedEntityTargets",
            "setExcludedEntityTypeFamilyTargets",
            "setItemSettings",
            "setLiquidTargetingItems"
        ],
        "props": {
            "defaultItemSettings": "rw",
            "handSettings": "rw",
            "identifier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "AimAssistRegistry": {
        "extends": null,
        "methods": [
            "addCategory",
            "addPreset",
            "getCategories",
            "getCategory",
            "getPreset",
            "getPresets"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BannerPattern": {
        "extends": null,
        "methods": [],
        "props": {
            "color": "r",
            "pattern": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BiomeType": {
        "extends": null,
        "methods": [
            "getTags",
            "hasTags"
        ],
        "props": {
            "id": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BiomeTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "Block": {
        "extends": null,
        "methods": [
            "above",
            "below",
            "bottomCenter",
            "canBeDestroyedByLiquidSpread",
            "canContainLiquid",
            "canPlace",
            "center",
            "east",
            "getComponent",
            "getComponents",
            "getItemStack",
            "getLightLevel",
            "getMapColor",
            "getParts",
            "getRedstonePower",
            "getSkyLightLevel",
            "getTags",
            "hasComponent",
            "hasScheduledNamedTick",
            "hasTag",
            "isLiquidBlocking",
            "liquidCanFlowFromDirection",
            "liquidSpreadCausesSpawn",
            "matches",
            "north",
            "offset",
            "removeScheduledNamedTick",
            "scheduleNamedTick",
            "setPermutation",
            "setType",
            "setWaterlogged",
            "south",
            "trySetPermutation",
            "west"
        ],
        "props": {
            "dimension": "r",
            "isAir": "r",
            "isLiquid": "r",
            "isSolid": "r",
            "isValid": "r",
            "isWaterlogged": "r",
            "localizationKey": "r",
            "location": "r",
            "permutation": "r",
            "typeId": "r",
            "x": "r",
            "y": "r",
            "z": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockBoundingBoxUtils": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "createValid",
            "dilate",
            "equals",
            "expand",
            "getCenter",
            "getIntersection",
            "getSpan",
            "intersects",
            "isInside",
            "isValid",
            "translate"
        ],
        "staticProps": []
    },
    "BlockComponent": {
        "extends": "Component",
        "methods": [],
        "props": {
            "block": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentBlockBreakEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "blockDestructionSource": "r",
            "brokenBlockPermutation": "r",
            "entitySource": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentBlockStateChangeEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "previousPermutation": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentEntityEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "blockPermutation": "r",
            "entitySource": "r",
            "name": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentEntityFallOnEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "entity": "r",
            "fallDistance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentNamedTickEvent": {
        "extends": "BlockEvent",
        "methods": [
            "isName"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentNeighborChangedAfterEvent": {
        "extends": "BlockEvent",
        "methods": [
            "getChanges"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentOnPlaceEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "previousBlock": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentPlayerBreakEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "brokenBlockPermutation": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentPlayerInteractEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "face": "r",
            "faceLocation": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentPlayerPlaceBeforeEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "cancel": "rw",
            "face": "r",
            "permutationToPlace": "rw",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentRandomTickEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentRedstoneUpdateEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "firstUpdate": "r",
            "powerLevel": "r",
            "previousPowerLevel": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentRegistry": {
        "extends": null,
        "methods": [
            "registerCustomComponent"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentStepOffEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentStepOnEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockComponentTickEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockContainerClosedAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "closeSource": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockContainerClosedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockContainerOpenedAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "openSource": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockContainerOpenedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockCustomComponentInstance": {
        "extends": "BlockComponent",
        "methods": [],
        "props": {
            "customComponentParameters": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockDynamicPropertiesComponent": {
        "extends": "BlockComponent",
        "methods": [
            "get",
            "set",
            "totalByteCount"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockEntityStorageComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getEntities",
            "release",
            "size",
            "store",
            "transfer"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockEntityStorageInfo": {
        "extends": null,
        "methods": [],
        "props": {
            "definitionId": "r",
            "uniqueId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "dimension": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockExplodeAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "explodedBlockPermutation": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockExplodeAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockFluidContainerComponent": {
        "extends": "BlockComponent",
        "methods": [
            "addDye",
            "getFluidType",
            "setFluidType",
            "setPotion"
        ],
        "props": {
            "fillLevel": "rw",
            "fluidColor": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockInstrumentComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getInstrumentName",
            "playInstrumentSound"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockInventoryComponent": {
        "extends": "BlockComponent",
        "methods": [],
        "props": {
            "container": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockLocationIterator": {
        "extends": null,
        "methods": [
            "isValid",
            "next"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockMapColorComponent": {
        "extends": "BlockComponent",
        "methods": [],
        "props": {
            "color": "r",
            "tintedColor": "r",
            "tintMethod": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockMovableComponent": {
        "extends": "BlockComponent",
        "methods": [],
        "props": {
            "movementType": "r",
            "stickyType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockPermutation": {
        "extends": null,
        "methods": [
            "canBeDestroyedByLiquidSpread",
            "canContainLiquid",
            "getAllStates",
            "getItemStack",
            "getTags",
            "hasTag",
            "isLiquidBlocking",
            "liquidSpreadCausesSpawn"
        ],
        "props": {
            "localizationKey": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockPistonComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getAttachedBlocks",
            "getAttachedBlocksLocations"
        ],
        "props": {
            "isMoving": "r",
            "state": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockPrecipitationInteractionsComponent": {
        "extends": "BlockComponent",
        "methods": [
            "accumulatesSnow",
            "isSnowLoggable",
            "obstructsRain"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockRecipeCraftingComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getCraftingContext"
        ],
        "props": {
            "players": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockRecipeProcessingComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getInputItem",
            "getInputSlotEnabled",
            "getOutputItem",
            "setInputItem",
            "setInputSlotEnabled"
        ],
        "props": {
            "inputSlotCount": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockRecordPlayerComponent": {
        "extends": "BlockComponent",
        "methods": [
            "ejectRecord",
            "getRecord",
            "isPlaying",
            "pauseRecord",
            "playRecord",
            "setRecord"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockRedstoneProducerComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getConnectedFaces",
            "getStronglyPoweredFace"
        ],
        "props": {
            "power": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockSignComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getRawText",
            "getText",
            "getTextDyeColor",
            "setText",
            "setTextDyeColor",
            "setWaxed"
        ],
        "props": {
            "isWaxed": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockStates": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "BlockStateType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "validValues": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "localizationKey": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "BlockVibrationPropertiesComponent": {
        "extends": "BlockComponent",
        "methods": [
            "getCanDampenVibrations",
            "getCanOccludeVibrations"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockVolume": {
        "extends": "BlockVolumeBase",
        "methods": [
            "doesLocationTouchFaces",
            "doesVolumeTouchFaces",
            "intersects"
        ],
        "props": {
            "to": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BlockVolumeBase": {
        "extends": null,
        "methods": [
            "getBlockLocationIterator",
            "getBoundingBox",
            "getCapacity",
            "getClosest",
            "getFarthest",
            "getMax",
            "getMin",
            "getSpan",
            "isInside",
            "translate"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ButtonPushAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ButtonPushAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Camera": {
        "extends": null,
        "methods": [
            "addShake",
            "attachToEntity",
            "clear",
            "fade",
            "playAnimation",
            "setCameraWithEase",
            "setDefaultCamera",
            "setFov",
            "stopShaking"
        ],
        "props": {
            "isValid": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CarryOverBlockEntityDataFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "dynamicProperties": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CatmullRomSpline": {
        "extends": null,
        "methods": [],
        "props": {
            "controlPoints": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ChatSendAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "message": "r",
            "sender": "r",
            "targets": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ChatSendAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ChatSendBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "message": "r",
            "sender": "r",
            "targets": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ChatSendBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ClientSystemInfo": {
        "extends": "SystemInfo",
        "methods": [],
        "props": {
            "locale": "r",
            "maxRenderDistance": "r",
            "platformType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CommandResult": {
        "extends": null,
        "methods": [],
        "props": {
            "successCount": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Component": {
        "extends": null,
        "methods": [],
        "props": {
            "isValid": "r",
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Container": {
        "extends": null,
        "methods": [
            "addItem",
            "clearAll",
            "contains",
            "find",
            "findLast",
            "firstEmptySlot",
            "firstItem",
            "getItem",
            "getSlot",
            "moveItem",
            "setItem",
            "swapItems",
            "transferItem"
        ],
        "props": {
            "containerRules": "r",
            "emptySlotsCount": "r",
            "isValid": "r",
            "size": "r",
            "weight": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ContainerSlot": {
        "extends": null,
        "methods": [
            "clearDynamicProperties",
            "getCanDestroy",
            "getCanPlaceOn",
            "getDynamicProperty",
            "getDynamicPropertyIds",
            "getDynamicPropertyTotalByteCount",
            "getItem",
            "getLore",
            "getRawLore",
            "getTags",
            "hasItem",
            "hasTag",
            "isStackableWith",
            "setCanDestroy",
            "setCanPlaceOn",
            "setDynamicProperties",
            "setDynamicProperty",
            "setItem",
            "setLore"
        ],
        "props": {
            "amount": "rw",
            "isStackable": "r",
            "isValid": "r",
            "keepOnDeath": "rw",
            "lockMode": "rw",
            "maxAmount": "r",
            "nameTag": "rw",
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CustomCommandOrigin": {
        "extends": null,
        "methods": [],
        "props": {
            "initiator": "r",
            "sourceBlock": "r",
            "sourceEntity": "r",
            "sourceType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CustomCommandRegistry": {
        "extends": null,
        "methods": [
            "registerEnum"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "CustomComponentParameters": {
        "extends": null,
        "methods": [],
        "props": {
            "params": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "DamagedByEntityCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "entityType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "DataDrivenEntityTriggerAfterEvent": {
        "extends": null,
        "methods": [
            "getModifiers"
        ],
        "props": {
            "entity": "r",
            "eventId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "DataDrivenEntityTriggerAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Dimension": {
        "extends": null,
        "methods": [
            "containsBiomes",
            "containsBlock",
            "createExplosion",
            "getBiome",
            "getBlock",
            "getBlockAbove",
            "getBlockBelow",
            "getBlockFromRay",
            "getBlocks",
            "getEntities",
            "getEntitiesAtBlockLocation",
            "getEntitiesFromRay",
            "getGeneratedStructures",
            "getLightLevel",
            "getPlayers",
            "getSkyLightLevel",
            "getTopmostBlock",
            "getWeather",
            "isChunkLoaded",
            "placeFeature",
            "placeFeatureRule",
            "playSound",
            "runCommand",
            "setBlockPermutation",
            "setBlockType",
            "setWeather",
            "spawnItem",
            "spawnParticle",
            "spawnXp",
            "stopAllSounds",
            "stopSound"
        ],
        "props": {
            "heightRange": "r",
            "id": "r",
            "localizationKey": "r",
            "poiManager": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "DimensionRegistry": {
        "extends": null,
        "methods": [
            "registerCustomDimension"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "DimensionType": {
        "extends": null,
        "methods": [],
        "props": {
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "DimensionTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "Effect": {
        "extends": null,
        "methods": [],
        "props": {
            "amplifier": "r",
            "displayName": "r",
            "duration": "r",
            "isValid": "r",
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EffectAddAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "effect": "r",
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EffectAddAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EffectAddBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "duration": "rw",
            "effectType": "r",
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EffectAddBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EffectType": {
        "extends": null,
        "methods": [
            "getName"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EffectTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "EmptyLootItem": {
        "extends": "LootPoolEntry",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantInfo": {
        "extends": null,
        "methods": [],
        "props": {
            "enchantment": "r",
            "range": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantmentType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "maxLevel": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantmentTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "EnchantRandomEquipmentFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "chance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantRandomlyFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "treasure": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantWithLevelsFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "levels": "r",
            "treasure": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Entity": {
        "extends": null,
        "methods": [
            "addEffect",
            "addItem",
            "addTag",
            "applyDamage",
            "applyImpulse",
            "applyKnockback",
            "clearDynamicProperties",
            "clearVelocity",
            "extinguishFire",
            "getAABB",
            "getAllBlocksStandingOn",
            "getBlockFromViewDirection",
            "getBlockStandingOn",
            "getComponent",
            "getComponents",
            "getDynamicProperty",
            "getDynamicPropertyIds",
            "getDynamicPropertyTotalByteCount",
            "getEffect",
            "getEffects",
            "getEntitiesFromViewDirection",
            "getHeadLocation",
            "getProperty",
            "getRotation",
            "getTags",
            "getVelocity",
            "getViewDirection",
            "hasComponent",
            "hasTag",
            "kill",
            "lookAt",
            "matches",
            "playAnimation",
            "remove",
            "removeEffect",
            "removeTag",
            "resetProperty",
            "runCommand",
            "setDynamicProperties",
            "setDynamicProperty",
            "setOnFire",
            "setProperty",
            "setRotation",
            "teleport",
            "triggerEvent",
            "tryTeleport"
        ],
        "props": {
            "dimension": "r",
            "id": "r",
            "isClimbing": "r",
            "isFalling": "r",
            "isInWater": "r",
            "isOnGround": "r",
            "isSleeping": "r",
            "isSneaking": "rw",
            "isSprinting": "r",
            "isSwimming": "r",
            "isValid": "r",
            "localizationKey": "r",
            "location": "r",
            "nameplateDepthTested": "rw",
            "nameplateRenderDistance": "rw",
            "nameTag": "rw",
            "scoreboardIdentity": "r",
            "target": "r",
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityAddRiderComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "entityType": "r",
            "spawnEvent": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityAgeableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "getDropItems",
            "getFeedItems"
        ],
        "props": {
            "duration": "r",
            "growUp": "r",
            "transformToItem": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityAttributeComponent": {
        "extends": "EntityComponent",
        "methods": [
            "resetToDefaultValue",
            "resetToMaxValue",
            "resetToMinValue",
            "setCurrentValue"
        ],
        "props": {
            "currentValue": "r",
            "defaultValue": "r",
            "effectiveMax": "r",
            "effectiveMin": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityBaseMovementComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "maxTurn": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityBreathableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "getBreatheBlocks",
            "getNonBreatheBlocks"
        ],
        "props": {
            "airSupply": "rw",
            "breathesAir": "r",
            "breathesLava": "r",
            "breathesSolids": "r",
            "breathesWater": "r",
            "canBreathe": "r",
            "generatesBubbles": "r",
            "inhaleTime": "r",
            "suffocateTime": "r",
            "totalSupply": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityCanClimbComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityCanFlyComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityCanPowerJumpComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityColor2Component": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityColorComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityComponent": {
        "extends": "Component",
        "methods": [],
        "props": {
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityContainerClosedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "closeSource": "r",
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityContainerClosedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityContainerOpenedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r",
            "openSource": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityContainerOpenedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityDefinitionFeedItem": {
        "extends": null,
        "methods": [],
        "props": {
            "growth": "r",
            "item": "r",
            "resultItem": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityDieAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "damageSource": "r",
            "deadEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityDieAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityEnderInventoryComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "container": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityEquippableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "getEquipment",
            "getEquipmentSlot",
            "setEquipment"
        ],
        "props": {
            "totalArmor": "r",
            "totalToughness": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityExhaustionComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityFireImmuneComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityFloatsInLiquidComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityFlyingSpeedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityFrictionModifierComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHasMarkVariantCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHasVariantCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "getFeedItems"
        ],
        "props": {
            "forceUse": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "healedEntity": "r",
            "healing": "r",
            "healSource": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "healedEntity": "r",
            "healing": "rw",
            "healSource": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealSource": {
        "extends": null,
        "methods": [],
        "props": {
            "cause": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealthChangedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r",
            "newValue": "r",
            "oldValue": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealthChangedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHealthComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHitBlockAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "blockFace": "r",
            "damagingEntity": "r",
            "hitBlock": "r",
            "hitBlockPermutation": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHitBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHitEntityAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "damagingEntity": "r",
            "hitEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHitEntityAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHungerComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHurtAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "damage": "r",
            "damageSource": "r",
            "hurtEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHurtAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHurtBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "damage": "rw",
            "damageSource": "r",
            "hurtEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityHurtBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityInventoryComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "additionalSlotsPerStrength": "r",
            "canBeSiphonedFrom": "r",
            "container": "r",
            "containerType": "r",
            "inventorySize": "r",
            "restrictToOwner": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsBabyComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsChargedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsChestedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsDyeableComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsHiddenWhenInvisibleComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsIgnitedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsIllagerCaptainComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsSaddledComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsShakingComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsShearedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsStackableComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsStunnedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityIsTamedComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "tamedToPlayer": "r",
            "tamedToPlayerId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "itemStack": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemDropAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r",
            "items": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemDropAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemPickupAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r",
            "items": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemPickupAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemPickupBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "entity": "r",
            "item": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityItemPickupBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityKilledCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "entityType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityLavaMovementComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityLeashableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "leashTo",
            "unleash"
        ],
        "props": {
            "canBeStolen": "r",
            "hardDistance": "r",
            "isLeashed": "r",
            "leashHolder": "r",
            "leashHolderEntityId": "r",
            "maxDistance": "r",
            "softDistance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityLoadAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityLoadAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMarkVariantComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementAmphibiousComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementBasicComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementFlyComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementGenericComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementGlideComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": {
            "speedWhenTurning": "r",
            "startSpeed": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementHoverComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementJumpComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementSkipComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityMovementSwayComponent": {
        "extends": "EntityBaseMovementComponent",
        "methods": [],
        "props": {
            "swayAmplitude": "r",
            "swayFrequency": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationClimbComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "avoidDamageBlocks": "r",
            "avoidPortals": "r",
            "avoidSun": "r",
            "avoidWater": "r",
            "canBreach": "r",
            "canBreakDoors": "r",
            "canFloat": "r",
            "canJump": "r",
            "canOpenDoors": "r",
            "canOpenIronDoors": "r",
            "canPassDoors": "r",
            "canPathFromAir": "r",
            "canPathOverLava": "r",
            "canPathOverWater": "r",
            "canSink": "r",
            "canSwim": "r",
            "canWalk": "r",
            "canWalkInLava": "r",
            "isAmphibious": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationFloatComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationFlyComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationGenericComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationHoverComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNavigationWalkComponent": {
        "extends": "EntityNavigationComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityNpcComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "defaultScene": "rw",
            "name": "rw",
            "skinIndex": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityOnFireComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "onFireTicksRemaining": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityProjectileComponent": {
        "extends": "EntityComponent",
        "methods": [
            "shoot"
        ],
        "props": {
            "airInertia": "rw",
            "catchFireOnHurt": "rw",
            "critParticlesOnProjectileHurt": "rw",
            "destroyOnProjectileHurt": "rw",
            "gravity": "rw",
            "hitEntitySound": "rw",
            "hitGroundSound": "rw",
            "hitParticle": "rw",
            "lightningStrikeOnHit": "rw",
            "liquidInertia": "rw",
            "onFireTime": "rw",
            "owner": "rw",
            "shouldBounceOnHit": "rw",
            "stopOnHit": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityPushThroughComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRemoveAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "removedEntityId": "r",
            "typeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRemoveAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRemoveBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "removedEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRemoveBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRideableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "addRider",
            "ejectRider",
            "ejectRiders",
            "getFamilyTypes",
            "getRiders",
            "getSeats"
        ],
        "props": {
            "controllingSeat": "r",
            "crouchingSkipInteract": "r",
            "interactText": "r",
            "passengerMaxWidth": "r",
            "pullInEntities": "r",
            "riderCanInteract": "r",
            "seatCount": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityRidingComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "entityRidingOn": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntitySaturationComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityScaleComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntitySkinIdComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntitySpawnAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cause": "r",
            "entity": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntitySpawnAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityStartSneakingAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityStartSneakingAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityStopSneakingAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityStopSneakingAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityStrengthComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "max": "r",
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTameableComponent": {
        "extends": "EntityComponent",
        "methods": [
            "tame"
        ],
        "props": {
            "getTameItems": "r",
            "isTamed": "r",
            "probability": "r",
            "tamedToPlayer": "r",
            "tamedToPlayerId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTamedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entity": "r",
            "tamingEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTamedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTamedBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "entity": "r",
            "tamingEntity": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTamedBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTameMountComponent": {
        "extends": "EntityComponent",
        "methods": [
            "tame",
            "tameToPlayer"
        ],
        "props": {
            "isTamed": "r",
            "isTamedToPlayer": "r",
            "tamedToPlayer": "r",
            "tamedToPlayerId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "localizationKey": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTypeFamilyComponent": {
        "extends": "EntityComponent",
        "methods": [
            "getTypeFamilies",
            "hasTypeFamily"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "EntityUnderwaterMovementComponent": {
        "extends": "EntityAttributeComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityUpgradeAfterEvent": {
        "extends": null,
        "methods": [
            "getModifiers"
        ],
        "props": {
            "entity": "r",
            "upgradeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityUpgradeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityVariantComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": {
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "EntityWantsJockeyComponent": {
        "extends": "EntityComponent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntityWaypoint": {
        "extends": "Waypoint",
        "methods": [],
        "props": {
            "entity": "r",
            "entityRules": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ExplorationMapFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "destination": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ExplosionAfterEvent": {
        "extends": null,
        "methods": [
            "getImpactedBlocks"
        ],
        "props": {
            "dimension": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ExplosionAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ExplosionBeforeEvent": {
        "extends": "ExplosionAfterEvent",
        "methods": [
            "setImpactedBlocks"
        ],
        "props": {
            "cancel": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ExplosionBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ExplosionDecayFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "FeedItem": {
        "extends": null,
        "methods": [
            "getEffects"
        ],
        "props": {
            "healAmount": "r",
            "item": "r",
            "resultItem": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "FeedItemEffect": {
        "extends": null,
        "methods": [],
        "props": {
            "amplifier": "r",
            "chance": "r",
            "duration": "r",
            "name": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "FillContainerFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "lootTable": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "FluidContainer": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "FogSettings": {
        "extends": null,
        "methods": [
            "getStack",
            "getTags",
            "pop",
            "push",
            "remove",
            "setStack"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "GameRuleChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "rule": "r",
            "value": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "GameRuleChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "GameRules": {
        "extends": null,
        "methods": [],
        "props": {
            "commandBlockOutput": "rw",
            "commandBlocksEnabled": "rw",
            "doDayLightCycle": "rw",
            "doEntityDrops": "rw",
            "doFireTick": "rw",
            "doImmediateRespawn": "rw",
            "doInsomnia": "rw",
            "doLimitedCrafting": "rw",
            "doMobLoot": "rw",
            "doMobSpawning": "rw",
            "doTileDrops": "rw",
            "doWeatherCycle": "rw",
            "drowningDamage": "rw",
            "fallDamage": "rw",
            "fireDamage": "rw",
            "freezeDamage": "rw",
            "functionCommandLimit": "rw",
            "keepInventory": "rw",
            "maxCommandChainLength": "rw",
            "mobGriefing": "rw",
            "naturalRegeneration": "rw",
            "playersSleepingPercentage": "rw",
            "playerWaypoints": "rw",
            "projectilesCanBreakBlocks": "rw",
            "pvp": "rw",
            "randomTickSpeed": "rw",
            "recipesUnlock": "rw",
            "respawnBlocksExplode": "rw",
            "sendCommandFeedback": "rw",
            "showBorderEffect": "rw",
            "showCoordinates": "rw",
            "showDaysPlayed": "rw",
            "showDeathMessages": "rw",
            "showRecipeMessages": "rw",
            "showTags": "rw",
            "spawnRadius": "rw",
            "tntExplodes": "rw",
            "tntExplosionDropDecay": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "InputInfo": {
        "extends": null,
        "methods": [
            "getButtonState",
            "getMovementVector"
        ],
        "props": {
            "lastInputModeUsed": "r",
            "touchOnlyAffectsHotbar": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "IsBabyCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ISerializable": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemBlockDynamicPropertiesComponent": {
        "extends": "ItemComponent",
        "methods": [
            "get",
            "set",
            "totalByteCount"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemBookComponent": {
        "extends": "ItemComponent",
        "methods": [
            "getPageContent",
            "getRawPageContent",
            "insertPage",
            "removePage",
            "setContents",
            "setPageContent",
            "signBook"
        ],
        "props": {
            "author": "r",
            "contents": "r",
            "isSigned": "r",
            "pageCount": "r",
            "rawContents": "r",
            "title": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCompleteUseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r",
            "useDuration": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCompleteUseAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCompleteUseEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponent": {
        "extends": "Component",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentBeforeDurabilityDamageEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "attackingEntity": "r",
            "durabilityDamage": "rw",
            "hitEntity": "r",
            "itemStack": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentCompleteUseEvent": {
        "extends": "ItemCompleteUseEvent",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentConsumeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentHitEntityEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "attackingEntity": "r",
            "hadEffect": "r",
            "hitEntity": "r",
            "itemStack": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentMineBlockEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "itemStack": "r",
            "minedBlockPermutation": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentRegistry": {
        "extends": null,
        "methods": [
            "registerCustomComponent"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentUseEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemComponentUseOnEvent": {
        "extends": "ItemUseOnEvent",
        "methods": [],
        "props": {
            "source": "r",
            "usedOnBlockPermutation": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCompostableComponent": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "compostingChance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCooldownComponent": {
        "extends": "ItemComponent",
        "methods": [
            "getCooldownTicksRemaining",
            "isCooldownCategory",
            "startCooldown"
        ],
        "props": {
            "cooldownCategory": "r",
            "cooldownTicks": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCustomComponentInstance": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "customComponentParameters": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemDurabilityComponent": {
        "extends": "ItemComponent",
        "methods": [
            "getDamageChance",
            "getDamageChanceRange"
        ],
        "props": {
            "damage": "rw",
            "maxDurability": "r",
            "unbreakable": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemDyeableComponent": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "color": "rw",
            "defaultColor": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemEnchantableComponent": {
        "extends": "ItemComponent",
        "methods": [
            "addEnchantment",
            "addEnchantments",
            "canAddEnchantment",
            "getEnchantment",
            "getEnchantments",
            "hasEnchantment",
            "removeAllEnchantments",
            "removeEnchantment"
        ],
        "props": {
            "slots": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemFoodComponent": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "canAlwaysEat": "r",
            "nutrition": "r",
            "saturationModifier": "r",
            "usingConvertsTo": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemInventoryComponent": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "container": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemPotionComponent": {
        "extends": "ItemComponent",
        "methods": [],
        "props": {
            "potionDeliveryType": "r",
            "potionEffectType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemReleaseUseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r",
            "useDuration": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemReleaseUseAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStack": {
        "extends": null,
        "methods": [
            "clearDynamicProperties",
            "clone",
            "getCanDestroy",
            "getCanPlaceOn",
            "getComponent",
            "getComponents",
            "getDynamicProperty",
            "getDynamicPropertyIds",
            "getDynamicPropertyTotalByteCount",
            "getLore",
            "getRawLore",
            "getTags",
            "hasComponent",
            "hasTag",
            "isStackableWith",
            "matches",
            "setCanDestroy",
            "setCanPlaceOn",
            "setDynamicProperties",
            "setDynamicProperty",
            "setLore"
        ],
        "props": {
            "amount": "rw",
            "isStackable": "r",
            "keepOnDeath": "rw",
            "localizationKey": "r",
            "lockMode": "rw",
            "maxAmount": "r",
            "nameTag": "rw",
            "typeId": "r",
            "weight": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStartUseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r",
            "useDuration": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStartUseAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStartUseOnAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "blockFace": "r",
            "itemStack": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStartUseOnAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStopUseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "source": "r",
            "useDuration": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStopUseAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStopUseOnAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "itemStack": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemStopUseOnAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "localizationKey": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemTypes": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "get",
            "getAll"
        ],
        "staticProps": []
    },
    "ItemUseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "rw",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemUseAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemUseBeforeEvent": {
        "extends": "ItemUseAfterEvent",
        "methods": [],
        "props": {
            "cancel": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ItemUseBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemUseOnEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "blockFace": "r",
            "faceLocation": "r",
            "itemStack": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "KilledByEntityCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "entityType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "KilledByPlayerCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "KilledByPlayerOrPetsCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LeverActionAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "isPowered": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LeverActionAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LinearSpline": {
        "extends": null,
        "methods": [],
        "props": {
            "controlPoints": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ListBlockVolume": {
        "extends": "BlockVolumeBase",
        "methods": [
            "add",
            "remove"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LocationWaypoint": {
        "extends": "Waypoint",
        "methods": [
            "setDimensionLocation"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LocatorBar": {
        "extends": null,
        "methods": [
            "addWaypoint",
            "getAllWaypoints",
            "hasWaypoint",
            "removeAllWaypoints",
            "removeWaypoint"
        ],
        "props": {
            "count": "r",
            "maxCount": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootingEnchantFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "count": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootItem": {
        "extends": "LootPoolEntry",
        "methods": [],
        "props": {
            "conditions": "r",
            "functions": "r",
            "name": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootItemCondition": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LootItemFunction": {
        "extends": null,
        "methods": [],
        "props": {
            "conditions": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootPool": {
        "extends": null,
        "methods": [],
        "props": {
            "bonusRolls": "r",
            "conditions": "r",
            "entries": "r",
            "rolls": "r",
            "tiers": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootPoolEntry": {
        "extends": null,
        "methods": [],
        "props": {
            "quality": "r",
            "subTable": "r",
            "weight": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootPoolTiers": {
        "extends": null,
        "methods": [],
        "props": {
            "bonusChance": "r",
            "bonusRolls": "r",
            "initialRange": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootTable": {
        "extends": null,
        "methods": [],
        "props": {
            "path": "r",
            "pools": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootTableEntry": {
        "extends": "LootPoolEntry",
        "methods": [],
        "props": {
            "lootTable": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "LootTableManager": {
        "extends": null,
        "methods": [
            "generateLootFromBlock",
            "generateLootFromBlockPermutation",
            "generateLootFromBlockType",
            "generateLootFromEntity",
            "generateLootFromEntityType",
            "generateLootFromTable",
            "getLootTable"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LootTableReference": {
        "extends": "LootPoolEntry",
        "methods": [],
        "props": {
            "path": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "MatchToolCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "count": "r",
            "durability": "r",
            "enchantments": "r",
            "itemName": "r",
            "itemTagsAll": "r",
            "itemTagsAny": "r",
            "itemTagsNone": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "MessageReceiveAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "message": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "MolangVariableMap": {
        "extends": null,
        "methods": [
            "setColorRGB",
            "setColorRGBA",
            "setFloat",
            "setSpeedAndDirection",
            "setVector3"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PackSettingChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "settingName": "r",
            "settingValue": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PackSettingChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PassengerOfEntityCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "entityType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PistonActivateAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "isExpanding": "r",
            "piston": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PistonActivateAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Player": {
        "extends": "Entity",
        "methods": [
            "addExperience",
            "addLevels",
            "clearPropertyOverridesForEntity",
            "eatItem",
            "getAimAssist",
            "getControlScheme",
            "getGameMode",
            "getItemCooldown",
            "getPing",
            "getSpawnPoint",
            "getSplitScreenSlot",
            "getTotalXp",
            "playMusic",
            "playSound",
            "postClientMessage",
            "queueMusic",
            "removePropertyOverrideForEntity",
            "resetLevel",
            "sendMessage",
            "setControlScheme",
            "setGameMode",
            "setPropertyOverrideForEntity",
            "setSpawnPoint",
            "spawnParticle",
            "startItemCooldown",
            "stopAllSounds",
            "stopMusic",
            "stopSound"
        ],
        "props": {
            "camera": "r",
            "chatDisplayName": "r",
            "chatMessagePrefix": "rw",
            "chatNamePrefix": "rw",
            "chatNameSuffix": "rw",
            "clientSystemInfo": "r",
            "commandPermissionLevel": "rw",
            "fogSettings": "r",
            "graphicsMode": "r",
            "inputInfo": "r",
            "inputPermissions": "r",
            "isEmoting": "r",
            "isFlying": "r",
            "isGliding": "r",
            "isJumping": "r",
            "level": "r",
            "locatorBar": "r",
            "name": "r",
            "onScreenDisplay": "r",
            "persistentId": "r",
            "playerPermissionLevel": "r",
            "selectedSlotIndex": "rw",
            "totalXpNeededForNextLevel": "r",
            "xpEarnedAtCurrentLevel": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerAimAssist": {
        "extends": null,
        "methods": [
            "set"
        ],
        "props": {
            "settings": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerBreakBlockAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "brokenBlockPermutation": "r",
            "itemStackAfterBreak": "r",
            "itemStackBeforeBreak": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerBreakBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerBreakBlockBeforeEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "cancel": "rw",
            "itemStack": "rw",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerBreakBlockBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerButtonInputAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "button": "r",
            "newButtonState": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerButtonInputAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCancelBreakingBlockAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "blockPermutation": "r",
            "breakProgress": "r",
            "face": "r",
            "heldItemStack": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCancelBreakingBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCraftRecipeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "itemStack": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCraftRecipeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCursorInventoryComponent": {
        "extends": "EntityComponent",
        "methods": [
            "clear"
        ],
        "props": {
            "item": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCursorItemGrabAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "item": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCursorItemGrabAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCursorItemReleaseAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "item": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerCursorItemReleaseAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerDimensionChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "fromDimension": "r",
            "fromLocation": "r",
            "player": "r",
            "toDimension": "r",
            "toLocation": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerDimensionChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerEmoteAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "personaPieceId": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerEmoteAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerGameModeChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "fromGameMode": "r",
            "player": "r",
            "toGameMode": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerGameModeChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerGameModeChangeBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "fromGameMode": "r",
            "player": "r",
            "toGameMode": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerGameModeChangeBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerHotbarSelectedSlotChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "itemStack": "r",
            "newSlotSelected": "r",
            "player": "r",
            "previousSlotSelected": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerHotbarSelectedSlotChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInputModeChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "newInputModeUsed": "r",
            "player": "r",
            "previousInputModeUsed": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInputModeChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInputPermissionCategoryChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "category": "r",
            "enabled": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInputPermissionCategoryChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInputPermissions": {
        "extends": null,
        "methods": [
            "isPermissionCategoryEnabled",
            "setPermissionCategory"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithBlockAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "beforeItemStack": "r",
            "block": "r",
            "blockFace": "r",
            "faceLocation": "r",
            "isFirstEvent": "r",
            "itemStack": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithBlockBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "block": "r",
            "blockFace": "r",
            "cancel": "rw",
            "faceLocation": "r",
            "isFirstEvent": "r",
            "itemStack": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithBlockBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithEntityAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "beforeItemStack": "r",
            "itemStack": "r",
            "player": "r",
            "target": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithEntityAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithEntityBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "itemStack": "r",
            "player": "r",
            "target": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInteractWithEntityBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInventoryItemChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "beforeItemStack": "r",
            "inventoryType": "r",
            "itemStack": "r",
            "player": "r",
            "slot": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerInventoryItemChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerItemAttackEntityBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "aimDirection": "r",
            "cancel": "rw",
            "itemStack": "r",
            "player": "r",
            "target": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerItemAttackEntityBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerJoinAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "playerId": "r",
            "playerName": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerJoinAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerLeaveAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "playerId": "r",
            "playerName": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerLeaveAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerLeaveBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerLeaveBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerPlaceBlockAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerPlaceBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerPlaceBlockBeforeEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "cancel": "rw",
            "face": "r",
            "faceLocation": "r",
            "permutationToPlace": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerPlaceBlockBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerSpawnAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "initialSpawn": "rw",
            "player": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerSpawnAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerStartBreakingBlockAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "blockPermutation": "r",
            "face": "r",
            "heldItemStack": "r",
            "player": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerStartBreakingBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerSwingStartAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "heldItemStack": "r",
            "player": "r",
            "swingSource": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerSwingStartAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerUseNameTagAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "entityNamed": "rw",
            "newName": "rw",
            "player": "rw",
            "previousName": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerUseNameTagAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PlayerWaypoint": {
        "extends": "EntityWaypoint",
        "methods": [],
        "props": {
            "playerRules": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PoiBlockInstance": {
        "extends": null,
        "methods": [],
        "props": {
            "position": "r",
            "tickets": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PoiBlockManager": {
        "extends": null,
        "methods": [
            "addTemporary",
            "at",
            "exists",
            "release"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PoiBlockType": {
        "extends": null,
        "methods": [
            "equals",
            "hasTag"
        ],
        "props": {
            "id": "r",
            "name": "r",
            "tickets": "r",
            "usableRange": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PoiManager": {
        "extends": null,
        "methods": [],
        "props": {
            "blocks": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PotionDeliveryType": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PotionEffectType": {
        "extends": null,
        "methods": [],
        "props": {
            "durationTicks": "r",
            "id": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Potions": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [
            "getAllDeliveryTypes",
            "getAllEffectTypes",
            "getDeliveryType",
            "getEffectType"
        ],
        "staticProps": []
    },
    "PressurePlatePopAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "previousRedstonePower": "r",
            "redstonePower": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PressurePlatePopAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PressurePlatePushAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "previousRedstonePower": "r",
            "redstonePower": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PressurePlatePushAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PrimitiveShape": {
        "extends": null,
        "methods": [
            "remove",
            "setLocation"
        ],
        "props": {
            "attachedTo": "rw",
            "color": "rw",
            "defaultVisibleToAll": "rw",
            "dimension": "r",
            "hasDuration": "r",
            "hiddenFrom": "rw",
            "location": "r",
            "maximumRenderDistance": "rw",
            "rotation": "rw",
            "scale": "rw",
            "timeLeft": "rw",
            "totalTimeLeft": "r",
            "visibleTo": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PrimitiveShapesManager": {
        "extends": null,
        "methods": [
            "addText",
            "getShapes",
            "removeAll",
            "removeText"
        ],
        "props": {
            "maxShapes": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ProjectileHitBlockAfterEvent": {
        "extends": null,
        "methods": [
            "getBlockHit"
        ],
        "props": {
            "dimension": "r",
            "hitVector": "r",
            "location": "r",
            "projectile": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ProjectileHitBlockAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ProjectileHitEntityAfterEvent": {
        "extends": null,
        "methods": [
            "getEntityHit"
        ],
        "props": {
            "dimension": "r",
            "hitVector": "r",
            "location": "r",
            "projectile": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ProjectileHitEntityAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "RandomAuxValueFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "values": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RandomBlockStateFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "blockState": "r",
            "values": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RandomChanceCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "chance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RandomChanceWithLootingCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "chance": "r",
            "lootingMultiplier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RandomDifficultyChanceCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "chances": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RandomDyeFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "RandomRegionalDifficultyChanceCondition": {
        "extends": "LootItemCondition",
        "methods": [],
        "props": {
            "maxChance": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "RecipeCraftingContext": {
        "extends": null,
        "methods": [
            "getInputItem",
            "getOutputItem",
            "setInputItem",
            "setSelectedRecipe"
        ],
        "props": {
            "inputSlotCount": "r",
            "isValid": "r",
            "validRecipes": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Scoreboard": {
        "extends": null,
        "methods": [
            "addObjective",
            "clearObjectiveAtDisplaySlot",
            "getObjective",
            "getObjectiveAtDisplaySlot",
            "getObjectives",
            "getParticipants",
            "removeObjective"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ScoreboardIdentity": {
        "extends": null,
        "methods": [
            "getEntity"
        ],
        "props": {
            "displayName": "r",
            "id": "r",
            "isValid": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ScoreboardObjective": {
        "extends": null,
        "methods": [
            "addScore",
            "getParticipants",
            "getScore",
            "getScores",
            "hasParticipant",
            "removeParticipant",
            "setScore"
        ],
        "props": {
            "displayName": "r",
            "id": "r",
            "isValid": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ScoreboardScoreInfo": {
        "extends": null,
        "methods": [],
        "props": {
            "participant": "r",
            "score": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ScreenDisplay": {
        "extends": null,
        "methods": [
            "getHiddenHudElements",
            "hideAllExcept",
            "isForcedHidden",
            "resetHudElementsVisibility",
            "setActionBar",
            "setHudVisibility",
            "setTitle",
            "updateSubtitle"
        ],
        "props": {
            "isValid": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ScriptEventCommandMessageAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "id": "r",
            "initiator": "r",
            "message": "r",
            "sourceBlock": "r",
            "sourceEntity": "r",
            "sourceType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ScriptEventCommandMessageAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Seat": {
        "extends": null,
        "methods": [],
        "props": {
            "lockRiderRotation": "r",
            "maxRiderCount": "r",
            "minRiderCount": "r",
            "position": "r",
            "seatRotation": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ServerMessageAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SetArmorTrimFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "material": "r",
            "pattern": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetBannerDetailsFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "baseColor": "r",
            "patterns": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetBookContentsFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "author": "r",
            "pages": "r",
            "title": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetDataFromColorIndexFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SetItemCountFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "count": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetItemDamageFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "damage": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetItemDataFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "data": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetItemLoreFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "lore": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetItemNameFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "name": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetOminousBottleFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "amplifier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetPotionFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "id": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetSpawnEggFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "id": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SetStewEffectFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "effects": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "ShutdownBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ShutdownEvent": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SmeltItemFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SoundCompletedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "soundInstanceId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SoundCompletedAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SoundDefinition": {
        "extends": null,
        "methods": [],
        "props": {
            "durationInfo": "r",
            "musicInfo": "r",
            "soundEventId": "r",
            "tags": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SoundDefinitionRegistry": {
        "extends": null,
        "methods": [
            "getDefinitions"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "SoundDurationInfo": {
        "extends": null,
        "methods": [
            "getPlaybackPosition"
        ],
        "props": {
            "duration": "r",
            "isActive": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SoundInstance": {
        "extends": null,
        "methods": [
            "fade",
            "pause",
            "resume",
            "seekTo",
            "setPitch",
            "setVolume",
            "stop"
        ],
        "props": {
            "durationInfo": "r",
            "id": "r",
            "recipient": "r",
            "soundEventId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SpecificEnchantFunction": {
        "extends": "LootItemFunction",
        "methods": [],
        "props": {
            "enchantments": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "StartupBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "StartupEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "blockComponentRegistry": "r",
            "customCommandRegistry": "r",
            "dimensionRegistry": "r",
            "itemComponentRegistry": "r",
            "worldClockRegistry": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Structure": {
        "extends": "ISerializable",
        "methods": [
            "getBlockPermutation",
            "getIsWaterlogged",
            "saveAs",
            "saveToWorld",
            "setBlockPermutation"
        ],
        "props": {
            "id": "r",
            "isValid": "r",
            "size": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "StructureManager": {
        "extends": null,
        "methods": [
            "createEmpty",
            "delete",
            "get",
            "getPackStructureIds",
            "getWorldStructureIds"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "System": {
        "extends": null,
        "methods": [
            "clearJob",
            "clearRun",
            "run",
            "runInterval",
            "runJob",
            "runTimeout",
            "sendScriptEvent",
            "waitTicks"
        ],
        "props": {
            "afterEvents": "r",
            "beforeEvents": "r",
            "currentTick": "r",
            "isEditorWorld": "r",
            "serverSystemInfo": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SystemAfterEvents": {
        "extends": null,
        "methods": [],
        "props": {
            "scriptEventReceive": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SystemBeforeEvents": {
        "extends": null,
        "methods": [],
        "props": {
            "shutdown": "r",
            "startup": "r",
            "watchdogTerminate": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "SystemInfo": {
        "extends": null,
        "methods": [],
        "props": {
            "memoryTier": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TargetBlockHitAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "hitVector": "r",
            "previousRedstonePower": "r",
            "redstonePower": "r",
            "source": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TargetBlockHitAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "TextPrimitive": {
        "extends": "PrimitiveShape",
        "methods": [
            "setText"
        ],
        "props": {
            "backfaceVisible": "rw",
            "backgroundColorOverride": "rw",
            "depthTest": "rw",
            "lineGapHeight": "rw",
            "text": "r",
            "textBackfaceVisible": "rw",
            "useRotation": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TickingAreaManager": {
        "extends": null,
        "methods": [
            "createTickingArea",
            "getAllTickingAreas",
            "getTickingArea",
            "hasCapacity",
            "hasTickingArea",
            "removeAllTickingAreas",
            "removeTickingArea"
        ],
        "props": {
            "chunkCount": "r",
            "maxChunkCount": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TimeMarker": {
        "extends": null,
        "methods": [],
        "props": {
            "name": "r",
            "period": "r",
            "time": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "Trigger": {
        "extends": null,
        "methods": [],
        "props": {
            "eventName": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TripWireTripAfterEvent": {
        "extends": "BlockEvent",
        "methods": [],
        "props": {
            "isPowered": "r",
            "sources": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "TripWireTripAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WatchdogTerminateBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "terminateReason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WatchdogTerminateBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Waypoint": {
        "extends": null,
        "methods": [
            "getDimensionLocation",
            "remove"
        ],
        "props": {
            "color": "rw",
            "isEnabled": "rw",
            "isValid": "r",
            "textureSelector": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WeatherChangeAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "dimension": "r",
            "newWeather": "r",
            "previousWeather": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WeatherChangeAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WeatherChangeBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "duration": "rw",
            "newWeather": "rw",
            "previousWeather": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WeatherChangeBeforeEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "World": {
        "extends": null,
        "methods": [
            "broadcastClientMessage",
            "clearDynamicProperties",
            "getAbsoluteTime",
            "getAimAssist",
            "getAllPlayers",
            "getClock",
            "getDay",
            "getDefaultSpawnLocation",
            "getDifficulty",
            "getDimension",
            "getDynamicProperty",
            "getDynamicPropertyIds",
            "getDynamicPropertyTotalByteCount",
            "getEntity",
            "getLootTableManager",
            "getMoonPhase",
            "getPackSettings",
            "getPlayers",
            "getTimeOfDay",
            "playMusic",
            "queueMusic",
            "sendMessage",
            "setAbsoluteTime",
            "setDefaultSpawnLocation",
            "setDifficulty",
            "setDynamicProperties",
            "setDynamicProperty",
            "setTimeOfDay",
            "stopMusic"
        ],
        "props": {
            "afterEvents": "r",
            "allowCheats": "rw",
            "beforeEvents": "r",
            "gameRules": "r",
            "isHardcore": "r",
            "primitiveShapesManager": "r",
            "scoreboard": "r",
            "seed": "r",
            "soundDefinitionRegistry": "r",
            "structureManager": "r",
            "tickingAreaManager": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldAfterEvents": {
        "extends": null,
        "methods": [],
        "props": {
            "blockContainerClosed": "r",
            "blockContainerOpened": "r",
            "blockExplode": "r",
            "buttonPush": "r",
            "chatSend": "r",
            "dataDrivenEntityTrigger": "r",
            "effectAdd": "r",
            "entityContainerClosed": "r",
            "entityContainerOpened": "r",
            "entityDie": "r",
            "entityHeal": "r",
            "entityHealthChanged": "r",
            "entityHitBlock": "r",
            "entityHitEntity": "r",
            "entityHurt": "r",
            "entityItemDrop": "r",
            "entityItemPickup": "r",
            "entityLoad": "r",
            "entityRemove": "r",
            "entitySpawn": "r",
            "entityStartSneaking": "r",
            "entityStopSneaking": "r",
            "entityTamed": "r",
            "entityUpgrade": "r",
            "explosion": "r",
            "gameRuleChange": "r",
            "itemCompleteUse": "r",
            "itemReleaseUse": "r",
            "itemStartUse": "r",
            "itemStartUseOn": "r",
            "itemStopUse": "r",
            "itemStopUseOn": "r",
            "itemUse": "r",
            "leverAction": "r",
            "messageReceive": "r",
            "packSettingChange": "r",
            "pistonActivate": "r",
            "playerBreakBlock": "r",
            "playerButtonInput": "r",
            "playerCancelBreakingBlock": "r",
            "playerCraftRecipe": "r",
            "playerCursorItemGrab": "r",
            "playerCursorItemRelease": "r",
            "playerDimensionChange": "r",
            "playerEmote": "r",
            "playerGameModeChange": "r",
            "playerHotbarSelectedSlotChange": "r",
            "playerInputModeChange": "r",
            "playerInputPermissionCategoryChange": "r",
            "playerInteractWithBlock": "r",
            "playerInteractWithEntity": "r",
            "playerInventoryItemChange": "r",
            "playerJoin": "r",
            "playerLeave": "r",
            "playerPlaceBlock": "r",
            "playerSpawn": "r",
            "playerStartBreakingBlock": "r",
            "playerSwingStart": "r",
            "playerUseNameTag": "r",
            "pressurePlatePop": "r",
            "pressurePlatePush": "r",
            "projectileHitBlock": "r",
            "projectileHitEntity": "r",
            "soundCompleted": "r",
            "targetBlockHit": "r",
            "tripWireTrip": "r",
            "weatherChange": "r",
            "worldClockOnPaused": "r",
            "worldClockOnResumed": "r",
            "worldClockOnTimeMarker": "r",
            "worldClockOnTimeModified": "r",
            "worldLoad": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldBeforeEvents": {
        "extends": null,
        "methods": [],
        "props": {
            "chatSend": "r",
            "effectAdd": "r",
            "entityHeal": "r",
            "entityHurt": "r",
            "entityItemPickup": "r",
            "entityRemove": "r",
            "entityTamed": "r",
            "explosion": "r",
            "itemUse": "r",
            "playerBreakBlock": "r",
            "playerGameModeChange": "r",
            "playerInteractWithBlock": "r",
            "playerInteractWithEntity": "r",
            "playerItemAttackEntity": "r",
            "playerLeave": "r",
            "playerPlaceBlock": "r",
            "weatherChange": "r",
            "worldClockOnRestart": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClock": {
        "extends": null,
        "methods": [
            "addTimeMarker",
            "removeTimeMarker",
            "rewindTo",
            "set",
            "skipTo"
        ],
        "props": {
            "isPaused": "rw",
            "name": "r",
            "time": "rw",
            "timeMarkers": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnPausedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "clock": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnPausedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnRestartBeforeEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "cancel": "rw",
            "clock": "r",
            "newTime": "rw"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnRestartBeforeEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnResumedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "clock": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnResumedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnTimeMarkerAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "clock": "r",
            "timeMarker": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnTimeMarkerAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnTimeModifiedAfterEvent": {
        "extends": null,
        "methods": [],
        "props": {
            "clock": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockOnTimeModifiedAfterEventSignal": {
        "extends": null,
        "methods": [
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockRegistry": {
        "extends": null,
        "methods": [
            "registerClock"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldLoadAfterEvent": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldLoadAfterEventSignal": {
        "extends": null,
        "methods": [
            "subscribe",
            "unsubscribe"
        ],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockCustomComponentAlreadyRegisteredError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockCustomComponentReloadNewComponentError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockCustomComponentReloadNewEventError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BlockCustomComponentReloadVersionError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "BookError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "BookPageContentError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "pageIndex": "r",
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CommandError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ContainerRulesError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CustomCommandError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CustomComponentInvalidRegistryError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "CustomComponentNameError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "CustomDimensionAlreadyRegisteredError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "CustomDimensionInvalidRegistryError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "CustomDimensionNameError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "CustomDimensionReloadNewDimensionError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantmentLevelOutOfBoundsError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantmentTypeNotCompatibleError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EnchantmentTypeUnknownIdError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "EntitySpawnError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "FogSettingsError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidBlockComponentError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidContainerError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidContainerSlotError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidEntityComponentError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidEntityError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "id": "r",
            "type": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidItemStackError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "itemType": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidIteratorError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidPotionDeliveryTypeError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidPotionEffectTypeError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidRecipeError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "recipeId": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidStructureError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidWaypointError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "InvalidWaypointTextureSelectorError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCustomComponentAlreadyRegisteredError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCustomComponentReloadNewComponentError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCustomComponentReloadNewEventError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "ItemCustomComponentReloadVersionError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LocationInUnloadedChunkError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LocationOutOfWorldBoundariesError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "LocatorBarError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "NamespaceNameError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "PlaceJigsawError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "PrimitiveShapeError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "RawMessageError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "TickingAreaError": {
        "extends": "Error",
        "methods": [],
        "props": {
            "reason": "r"
        },
        "staticMethods": [],
        "staticProps": []
    },
    "UnloadedChunksError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockAddTimeMarkerError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockInvalidRegistryError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockInvalidTimeMarkerError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockNotFoundError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockRegistrationError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockReloadNewWorldClockError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockReloadTimeMarkerError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockRemoveMinecraftTimeMarkerError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockRewindError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "WorldClockTimeMarkerNotFoundError": {
        "extends": "Error",
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    },
    "Error": {
        "extends": null,
        "methods": [],
        "props": [],
        "staticMethods": [],
        "staticProps": []
    }
};

// Bridge plumbing -----------------------------------------------------------

class __TodiumxApiObject {
	constructor(handle){
		this.__todiumx_handle = handle;
	}
}

globalThis.__todiumx_class_map = {};

function __makeClass(name, def, parent){
	class Generated extends (parent ?? __TodiumxApiObject) {
		constructor(handle){
			super(handle);
		}
	}
	Generated.__todiumx_name = name;
	for(const method of def.methods){
		Generated.prototype[method] = function(...args){
			return __todiumx_call(this.__todiumx_handle, name + "." + method, args, this);
		};
	}
	for(const [prop, mode] of Object.entries(def.props)){
		const descriptor = {
			get: function(){ return __todiumx_call(this.__todiumx_handle, name + ".get." + prop, []); },
			configurable: true,
		};
		if(mode === "rw"){
			descriptor.set = function(value){ __todiumx_call(this.__todiumx_handle, name + ".set." + prop, [value]); };
		}
		Object.defineProperty(Generated.prototype, prop, descriptor);
	}
	for(const method of def.staticMethods){
		Generated[method] = function(...args){
			return __todiumx_call(null, name + ".static." + method, args);
		};
	}
	for(const [prop, mode] of Object.entries(def.staticProps)){
		Object.defineProperty(Generated, prop, {
			get: function(){ return __todiumx_call(null, name + ".static.get." + prop, []); },
			...(mode === "rw" ? {set: function(value){ __todiumx_call(null, name + ".static.set." + prop, [value]); }} : {}),
			configurable: true,
		});
	}
	globalThis.__todiumx_class_map[name] = Generated;
	return Generated;
}

//two-pass: create all class shells first so extends can reference later ones, then wire members
const __shells = {};
for(const name of Object.keys(__defs)){
	const def = __defs[name];
	class Shell extends (def.extends && __shells[def.extends] ? __shells[def.extends] : __TodiumxApiObject) {}
	Shell.__todiumx_name = name;
	__shells[name] = Shell;
	globalThis.__todiumx_class_map[name] = Shell;
}
for(const [name, def] of Object.entries(__defs)){
	const C = __shells[name];
	for(const method of def.methods){
		C.prototype[method] = function(...args){
			return __todiumx_call(this.__todiumx_handle, name + "." + method, args, this);
		};
	}
	for(const [prop, mode] of Object.entries(def.props)){
		const descriptor = {
			get: function(){ return __todiumx_call(this.__todiumx_handle, name + ".get." + prop, []); },
			configurable: true,
		};
		if(mode === "rw"){
			descriptor.set = function(value){ __todiumx_call(this.__todiumx_handle, name + ".set." + prop, [value]); };
		}
		Object.defineProperty(C.prototype, prop, descriptor);
	}
	for(const method of def.staticMethods){
		C[method] = function(...args){
			return __todiumx_call(null, name + ".static." + method, args);
		};
	}
	for(const [prop, mode] of Object.entries(def.staticProps)){
		Object.defineProperty(C, prop, {
			get: function(){ return __todiumx_call(null, name + ".static.get." + prop, []); },
			...(mode === "rw" ? {set: function(value){ __todiumx_call(null, name + ".static.set." + prop, [value]); }} : {}),
			configurable: true,
		});
	}
	//event collections (afterEvents/beforeEvents) are served locally: subscribe/unsubscribe never bridge
	for(const propName of ["afterEvents", "beforeEvents"]){
		if(def.props[propName] !== undefined){
			const prefix = propName === "beforeEvents" ? "before:" : "after:";
			Object.defineProperty(C.prototype, propName, {
				get: function(){ return globalThis.__todiumx_event_container(prefix); },
				configurable: true,
			});
		}
	}
}

// Revive handles -------------------------------------------------------------
// PHP-side values that reference live server objects arrive as
// {"__todiumx_ref": {"handle": "...", "class": "ClassName", "data": {...}}} markers; this walks a parsed
// JSON tree and turns them into instances of the generated classes, copying the snapshot properties.

globalThis.__todiumx_revive = function(value){
	if(Array.isArray(value)){
		for(let i = 0; i < value.length; ++i){
			value[i] = globalThis.__todiumx_revive(value[i]);
		}
		return value;
	}
	if(value === null || typeof value !== "object"){
		return value;
	}
	const ref = value.__todiumx_ref;
	if(ref !== undefined && ref !== null){
		const cls = globalThis.__todiumx_class_map[ref.class];
		const instance = cls ? new cls(ref.handle) : new __TodiumxApiObject(ref.handle);
		if(ref.data){
			Object.defineProperty(instance, "__todiumx_data", {
				value: ref.data,
				enumerable: false,
				configurable: true,
			});
			for(const key of Object.keys(ref.data)){
				//snapshot properties may shadow readonly prototype accessors, so define own data properties
				Object.defineProperty(instance, key, {
					value: globalThis.__todiumx_revive(ref.data[key]),
					writable: true,
					enumerable: true,
					configurable: true,
				});
			}
		}
		return instance;
	}
	for(const key of Object.keys(value)){
		value[key] = globalThis.__todiumx_revive(value[key]);
	}
	return value;
};

globalThis.__todiumx_call = function(handle, path, args, self){
	let selfJson = null;
	if(self && typeof self === "object"){
		const snapshot = {};
		for(const key of Object.keys(self)){
			if(key === "__todiumx_handle") continue;
			snapshot[key] = self[key];
		}
		selfJson = JSON.stringify({ data: snapshot });
	}
	const raw = globalThis.__todiumx_bridge(handle === undefined ? null : handle, path, JSON.stringify(args ?? []), selfJson);
	const parsed = JSON.parse(raw);
	if(parsed && parsed.__todiumx_error){
		throw new __TodiumxJSError(parsed.__todiumx_error);
	}
	return globalThis.__todiumx_revive(parsed);
};

globalThis.__todiumx_event_handlers = {};
globalThis.__todiumx_event_signal = function(key){
	if(globalThis.__todiumx_event_handlers[key] === undefined){
		globalThis.__todiumx_event_handlers[key] = [];
	}
	return {
		subscribe(fn){
			if(typeof fn !== "function") throw new TypeError("subscribe expects a function");
			globalThis.__todiumx_event_handlers[key].push(fn);
			return fn;
		},
		unsubscribe(fn){
			const handlers = globalThis.__todiumx_event_handlers[key];
			const index = handlers.indexOf(fn);
			if(index >= 0) handlers.splice(index, 1);
		}
	};
};
globalThis.__todiumx_event_container = function(prefix){
	return new Proxy({}, {
		get: function(target, prop){
			if(typeof prop !== "string" || prop === "then") return undefined;
			return globalThis.__todiumx_event_signal(prefix + prop);
		}
	});
};

// called by the server through QuickJsScriptRuntime::emitEvent()
globalThis.__todiumx_emit_event = function(name, payloadJson){
	const payload = globalThis.__todiumx_revive(JSON.parse(payloadJson));
	for(const key of ["after:" + name, "before:" + name]){
		const handlers = globalThis.__todiumx_event_handlers[key];
		if(handlers === undefined) continue;
		for(const handler of handlers){
			try{
				handler(payload);
			}catch(e){
				globalThis.console.error("script error in event handler " + name + ": " + (e && e.stack ? e.stack : String(e)));
			}
		}
	}
};
export const AimAssistTargetMode = Object.freeze({
	Angle: 'Angle',
	Distance: 'Distance',
});
export const BlockComponentTypes = Object.freeze({
	DynamicProperties: 'minecraft:dynamic_properties',
	EntityStorage: 'minecraft:entity_storage',
	FluidContainer: 'minecraft:fluid_container',
	Instrument: 'minecraft:instrument_sound',
	Inventory: 'minecraft:inventory',
	MapColor: 'minecraft:map_color',
	Movable: 'minecraft:movable',
	Piston: 'minecraft:piston',
	PrecipitationInteractions: 'minecraft:precipitation_interactions',
	RecipeCrafting: 'minecraft:recipe_crafting',
	RecipeProcessing: 'minecraft:recipe_processing',
	RecordPlayer: 'minecraft:record_player',
	RedstoneProducer: 'minecraft:redstone_producer',
	Sign: 'minecraft:sign',
	VibrationProperties: 'minecraft:vibration_properties',
});
export const BlockPistonState = Object.freeze({
	Expanded: 'Expanded',
	Expanding: 'Expanding',
	Retracted: 'Retracted',
	Retracting: 'Retracting',
});
export const BlockVolumeIntersection = Object.freeze({
	Disjoint: 0,
	Contains: 1,
	Intersects: 2,
});
export const BookErrorReason = Object.freeze({
	ExceedsMaxPageLength: 'ExceedsMaxPageLength',
	ExceedsMaxPages: 'ExceedsMaxPages',
	ExceedsTitleLength: 'ExceedsTitleLength',
});
export const ButtonState = Object.freeze({
	Pressed: 'Pressed',
	Released: 'Released',
});
export const CameraShakeType = Object.freeze({
	Positional: 'Positional',
	Rotational: 'Rotational',
});
export const CloneMode = Object.freeze({
	Copy: 0,
	ForceCopy: 1,
	Move: 2,
});
export const CommandPermissionLevel = Object.freeze({
	Any: 0,
	GameDirectors: 1,
	Admin: 2,
	Host: 3,
	Owner: 4,
});
export const ContainerRulesErrorReason = Object.freeze({
	BannedItem: 'BannedItem',
	NestedStorageItem: 'NestedStorageItem',
	NotAllowedItem: 'NotAllowedItem',
	OverWeightLimit: 'OverWeightLimit',
	ZeroWeightItem: 'ZeroWeightItem',
});
export const ControlScheme = Object.freeze({
	CameraRelative: 'CameraRelative',
	CameraRelativeStrafe: 'CameraRelativeStrafe',
	LockedPlayerRelativeStrafe: 'LockedPlayerRelativeStrafe',
	PlayerRelative: 'PlayerRelative',
	PlayerRelativeStrafe: 'PlayerRelativeStrafe',
});
export const CustomCommandErrorReason = Object.freeze({
	AlreadyRegistered: 'AlreadyRegistered',
	EnumDependencyMissing: 'EnumDependencyMissing',
	NamespaceMismatch: 'NamespaceMismatch',
	ParameterLimit: 'ParameterLimit',
	RegistryInvalid: 'RegistryInvalid',
	RegistryReadOnly: 'RegistryReadOnly',
	UnexpectedEnumName: 'UnexpectedEnumName',
});
export const CustomCommandParamType = Object.freeze({
	BlockType: 'BlockType',
	Boolean: 'Boolean',
	EntitySelector: 'EntitySelector',
	EntityType: 'EntityType',
	Enum: 'Enum',
	Float: 'Float',
	Integer: 'Integer',
	ItemType: 'ItemType',
	Location: 'Location',
	PlayerSelector: 'PlayerSelector',
	String: 'String',
});
export const CustomCommandSource = Object.freeze({
	Block: 'Block',
	Entity: 'Entity',
	NPCDialogue: 'NPCDialogue',
	Server: 'Server',
});
export const CustomCommandStatus = Object.freeze({
	Success: 0,
	Failure: 1,
});
export const CustomComponentNameErrorReason = Object.freeze({
	NoNamespace: 1,
	DisallowedNamespace: 2,
});
export const Difficulty = Object.freeze({
	Easy: 'Easy',
	Hard: 'Hard',
	Normal: 'Normal',
	Peaceful: 'Peaceful',
});
export const Direction = Object.freeze({
	Down: 'Down',
	East: 'East',
	North: 'North',
	South: 'South',
	Up: 'Up',
	West: 'West',
});
export const DisplaySlotId = Object.freeze({
	BelowName: 'BelowName',
	List: 'List',
	Sidebar: 'Sidebar',
});
export const DyeColor = Object.freeze({
	Black: 'Black',
	Blue: 'Blue',
	Brown: 'Brown',
	Cyan: 'Cyan',
	Gray: 'Gray',
	Green: 'Green',
	LightBlue: 'LightBlue',
	Lime: 'Lime',
	Magenta: 'Magenta',
	Orange: 'Orange',
	Pink: 'Pink',
	Purple: 'Purple',
	Red: 'Red',
	Silver: 'Silver',
	White: 'White',
	Yellow: 'Yellow',
});
export const EasingType = Object.freeze({
	InBack: 'InBack',
	InBounce: 'InBounce',
	InCirc: 'InCirc',
	InCubic: 'InCubic',
	InElastic: 'InElastic',
	InExpo: 'InExpo',
	InOutBack: 'InOutBack',
	InOutBounce: 'InOutBounce',
	InOutCirc: 'InOutCirc',
	InOutCubic: 'InOutCubic',
	InOutElastic: 'InOutElastic',
	InOutExpo: 'InOutExpo',
	InOutQuad: 'InOutQuad',
	InOutQuart: 'InOutQuart',
	InOutQuint: 'InOutQuint',
	InOutSine: 'InOutSine',
	InQuad: 'InQuad',
	InQuart: 'InQuart',
	InQuint: 'InQuint',
	InSine: 'InSine',
	Linear: 'Linear',
	OutBack: 'OutBack',
	OutBounce: 'OutBounce',
	OutCirc: 'OutCirc',
	OutCubic: 'OutCubic',
	OutElastic: 'OutElastic',
	OutExpo: 'OutExpo',
	OutQuad: 'OutQuad',
	OutQuart: 'OutQuart',
	OutQuint: 'OutQuint',
	OutSine: 'OutSine',
	Spring: 'Spring',
});
export const EnchantmentSlot = Object.freeze({
	ArmorFeet: 'ArmorFeet',
	ArmorHead: 'ArmorHead',
	ArmorLegs: 'ArmorLegs',
	ArmorTorso: 'ArmorTorso',
	Axe: 'Axe',
	Bow: 'Bow',
	CarrotStick: 'CarrotStick',
	CosmeticHead: 'CosmeticHead',
	Crossbow: 'Crossbow',
	Elytra: 'Elytra',
	FishingRod: 'FishingRod',
	Flintsteel: 'Flintsteel',
	Hoe: 'Hoe',
	MeleeSpear: 'MeleeSpear',
	Pickaxe: 'Pickaxe',
	Shears: 'Shears',
	Shield: 'Shield',
	Shovel: 'Shovel',
	Spear: 'Spear',
	Sword: 'Sword',
});
export const EntityAttachPoint = Object.freeze({
	Body: 'Body',
	BreathingPoint: 'BreathingPoint',
	DropAttachPoint: 'DropAttachPoint',
	ExplosionPoint: 'ExplosionPoint',
	Eyes: 'Eyes',
	Feet: 'Feet',
	Head: 'Head',
	Mouth: 'Mouth',
	WeaponAttachPoint: 'WeaponAttachPoint',
});
export const EntityComponentTypes = Object.freeze({
	AddRider: 'minecraft:addrider',
	Ageable: 'minecraft:ageable',
	Breathable: 'minecraft:breathable',
	CanClimb: 'minecraft:can_climb',
	CanFly: 'minecraft:can_fly',
	CanPowerJump: 'minecraft:can_power_jump',
	Color: 'minecraft:color',
	Color2: 'minecraft:color2',
	CursorInventory: 'minecraft:cursor_inventory',
	EnderInventory: 'minecraft:ender_inventory',
	Equippable: 'minecraft:equippable',
	FireImmune: 'minecraft:fire_immune',
	FloatsInLiquid: 'minecraft:floats_in_liquid',
	FlyingSpeed: 'minecraft:flying_speed',
	FrictionModifier: 'minecraft:friction_modifier',
	Healable: 'minecraft:healable',
	Health: 'minecraft:health',
	Inventory: 'minecraft:inventory',
	IsBaby: 'minecraft:is_baby',
	IsCharged: 'minecraft:is_charged',
	IsChested: 'minecraft:is_chested',
	IsDyeable: 'minecraft:is_dyeable',
	IsHiddenWhenInvisible: 'minecraft:is_hidden_when_invisible',
	IsIgnited: 'minecraft:is_ignited',
	IsIllagerCaptain: 'minecraft:is_illager_captain',
	IsSaddled: 'minecraft:is_saddled',
	IsShaking: 'minecraft:is_shaking',
	IsSheared: 'minecraft:is_sheared',
	IsStackable: 'minecraft:is_stackable',
	IsStunned: 'minecraft:is_stunned',
	IsTamed: 'minecraft:is_tamed',
	Item: 'minecraft:item',
	LavaMovement: 'minecraft:lava_movement',
	Leashable: 'minecraft:leashable',
	MarkVariant: 'minecraft:mark_variant',
	Movement: 'minecraft:movement',
	MovementAmphibious: 'minecraft:movement.amphibious',
	MovementBasic: 'minecraft:movement.basic',
	MovementFly: 'minecraft:movement.fly',
	MovementGeneric: 'minecraft:movement.generic',
	MovementGlide: 'minecraft:movement.glide',
	MovementHover: 'minecraft:movement.hover',
	MovementJump: 'minecraft:movement.jump',
	MovementSkip: 'minecraft:movement.skip',
	MovementSway: 'minecraft:movement.sway',
	NavigationClimb: 'minecraft:navigation.climb',
	NavigationFloat: 'minecraft:navigation.float',
	NavigationFly: 'minecraft:navigation.fly',
	NavigationGeneric: 'minecraft:navigation.generic',
	NavigationHover: 'minecraft:navigation.hover',
	NavigationWalk: 'minecraft:navigation.walk',
	Npc: 'minecraft:npc',
	OnFire: 'minecraft:onfire',
	Exhaustion: 'minecraft:player.exhaustion',
	Hunger: 'minecraft:player.hunger',
	Saturation: 'minecraft:player.saturation',
	Projectile: 'minecraft:projectile',
	PushThrough: 'minecraft:push_through',
	Rideable: 'minecraft:rideable',
	Riding: 'minecraft:riding',
	Scale: 'minecraft:scale',
	SkinId: 'minecraft:skin_id',
	Strength: 'minecraft:strength',
	Tameable: 'minecraft:tameable',
	TameMount: 'minecraft:tamemount',
	TypeFamily: 'minecraft:type_family',
	UnderwaterMovement: 'minecraft:underwater_movement',
	Variant: 'minecraft:variant',
	WantsJockey: 'minecraft:wants_jockey',
});
export const EntityDamageCause = Object.freeze({
	anvil: 'anvil',
	blockExplosion: 'blockExplosion',
	campfire: 'campfire',
	charging: 'charging',
	contact: 'contact',
	drowning: 'drowning',
	entityAttack: 'entityAttack',
	entityExplosion: 'entityExplosion',
	fall: 'fall',
	fallingBlock: 'fallingBlock',
	fire: 'fire',
	fireTick: 'fireTick',
	fireworks: 'fireworks',
	flyIntoWall: 'flyIntoWall',
	freezing: 'freezing',
	lava: 'lava',
	lightning: 'lightning',
	maceSmash: 'maceSmash',
	magic: 'magic',
	magma: 'magma',
	none: 'none',
	override: 'override',
	piston: 'piston',
	projectile: 'projectile',
	ramAttack: 'ramAttack',
	selfDestruct: 'selfDestruct',
	sonicBoom: 'sonicBoom',
	soulCampfire: 'soulCampfire',
	stalactite: 'stalactite',
	stalagmite: 'stalagmite',
	starve: 'starve',
	suffocation: 'suffocation',
	temperature: 'temperature',
	thorns: 'thorns',
	wither: 'wither',
});
export const EntityHealCause = Object.freeze({
	Heal: 'Heal',
	Regeneration: 'Regeneration',
	SelfHeal: 'SelfHeal',
	TotemOfUndying: 'TotemOfUndying',
});
export const EntityInitializationCause = Object.freeze({
	Born: 'Born',
	Event: 'Event',
	Loaded: 'Loaded',
	Spawned: 'Spawned',
	Transformed: 'Transformed',
});
export const EntitySwingSource = Object.freeze({
	Attack: 'Attack',
	Build: 'Build',
	DropItem: 'DropItem',
	Event: 'Event',
	Interact: 'Interact',
	Mine: 'Mine',
	None: 'None',
	ThrowItem: 'ThrowItem',
	UseItem: 'UseItem',
});
export const EquipmentSlot = Object.freeze({
	Body: 'Body',
	Chest: 'Chest',
	Feet: 'Feet',
	Head: 'Head',
	Legs: 'Legs',
	Mainhand: 'Mainhand',
	Offhand: 'Offhand',
});
export const FluidType = Object.freeze({
	Lava: 'Lava',
	Potion: 'Potion',
	PowderSnow: 'PowderSnow',
	Water: 'Water',
});
export const GameMode = Object.freeze({
	Adventure: 'Adventure',
	Creative: 'Creative',
	Spectator: 'Spectator',
	Survival: 'Survival',
});
export const GameRule = Object.freeze({
	CommandBlockOutput: 'commandBlockOutput',
	CommandBlocksEnabled: 'commandBlocksEnabled',
	DoDayLightCycle: 'doDayLightCycle',
	DoEntityDrops: 'doEntityDrops',
	DoFireTick: 'doFireTick',
	DoImmediateRespawn: 'doImmediateRespawn',
	DoInsomnia: 'doInsomnia',
	DoLimitedCrafting: 'doLimitedCrafting',
	DoMobLoot: 'doMobLoot',
	DoMobSpawning: 'doMobSpawning',
	DoTileDrops: 'doTileDrops',
	DoWeatherCycle: 'doWeatherCycle',
	DrowningDamage: 'drowningDamage',
	FallDamage: 'fallDamage',
	FireDamage: 'fireDamage',
	FreezeDamage: 'freezeDamage',
	FunctionCommandLimit: 'functionCommandLimit',
	KeepInventory: 'keepInventory',
	MaxCommandChainLength: 'maxCommandChainLength',
	MobGriefing: 'mobGriefing',
	NaturalRegeneration: 'naturalRegeneration',
	PlayersSleepingPercentage: 'playersSleepingPercentage',
	PlayerWaypoints: 'playerWaypoints',
	ProjectilesCanBreakBlocks: 'projectilesCanBreakBlocks',
	Pvp: 'pvp',
	RandomTickSpeed: 'randomTickSpeed',
	RecipesUnlock: 'recipesUnlock',
	RespawnBlocksExplode: 'respawnBlocksExplode',
	SendCommandFeedback: 'sendCommandFeedback',
	ShowBorderEffect: 'showBorderEffect',
	ShowCoordinates: 'showCoordinates',
	ShowDaysPlayed: 'showDaysPlayed',
	ShowDeathMessages: 'showDeathMessages',
	ShowRecipeMessages: 'showRecipeMessages',
	ShowTags: 'showTags',
	SpawnRadius: 'spawnRadius',
	TntExplodes: 'tntExplodes',
	TntExplosionDropDecay: 'tntExplosionDropDecay',
});
export const GraphicsMode = Object.freeze({
	Deferred: 'Deferred',
	Fancy: 'Fancy',
	RayTraced: 'RayTraced',
	Simple: 'Simple',
});
export const HeldItemOption = Object.freeze({
	AnyItem: 'AnyItem',
	NoItem: 'NoItem',
});
export const HudElement = Object.freeze({
	PaperDoll: 0,
	Armor: 1,
	ToolTips: 2,
	TouchControls: 3,
	Crosshair: 4,
	Hotbar: 5,
	Health: 6,
	ProgressBar: 7,
	Hunger: 8,
	AirBubbles: 9,
	HorseHealth: 10,
	StatusEffects: 11,
	ItemText: 12,
});
export const HudVisibility = Object.freeze({
	Hide: 0,
	Reset: 1,
});
export const InputButton = Object.freeze({
	Jump: 'Jump',
	Sneak: 'Sneak',
});
export const InputMode = Object.freeze({
	Gamepad: 'Gamepad',
	KeyboardAndMouse: 'KeyboardAndMouse',
	MotionController: 'MotionController',
	Touch: 'Touch',
});
export const InputPermissionCategory = Object.freeze({
	Camera: 1,
	Movement: 2,
	LateralMovement: 4,
	Sneak: 5,
	Jump: 6,
	Mount: 7,
	Dismount: 8,
	MoveForward: 9,
	MoveBackward: 10,
	MoveLeft: 11,
	MoveRight: 12,
});
export const ItemComponentTypes = Object.freeze({
	BlockDynamicProperties: 'minecraft:block_actor_dynamic_properties',
	Book: 'minecraft:book',
	Compostable: 'minecraft:compostable',
	Cooldown: 'minecraft:cooldown',
	Durability: 'minecraft:durability',
	Dyeable: 'minecraft:dyeable',
	Enchantable: 'minecraft:enchantable',
	Food: 'minecraft:food',
	Inventory: 'minecraft:inventory',
	Potion: 'minecraft:potion',
});
export const ItemLockMode = Object.freeze({
	inventory: 'inventory',
	none: 'none',
	slot: 'slot',
});
export const LiquidSettings = Object.freeze({
	ApplyWaterlogging: 'ApplyWaterlogging',
	IgnoreWaterlogging: 'IgnoreWaterlogging',
});
export const LiquidType = Object.freeze({
	Water: 'Water',
});
export const LocatorBarErrorReason = Object.freeze({
	WaypointAlreadyExists: 'WaypointAlreadyExists',
	WaypointLimitExceeded: 'WaypointLimitExceeded',
	WaypointNotFound: 'WaypointNotFound',
});
export const MemoryTier = Object.freeze({
	SuperLow: 0,
	Low: 1,
	Mid: 2,
	High: 3,
	SuperHigh: 4,
});
export const MoonPhase = Object.freeze({
	FullMoon: 0,
	WaningGibbous: 1,
	FirstQuarter: 2,
	WaningCrescent: 3,
	NewMoon: 4,
	WaxingCrescent: 5,
	LastQuarter: 6,
	WaxingGibbous: 7,
});
export const MovementType = Object.freeze({
	Immovable: 'Immovable',
	Popped: 'Popped',
	Push: 'Push',
	PushPull: 'PushPull',
});
export const NamespaceNameErrorReason = Object.freeze({
	DisallowedNamespace: 'DisallowedNamespace',
	NoNamespace: 'NoNamespace',
});
export const ObjectiveSortOrder = Object.freeze({
	Ascending: 0,
	Descending: 1,
});
export const PaletteColor = Object.freeze({
	White: 0,
	Orange: 1,
	Magenta: 2,
	LightBlue: 3,
	Yellow: 4,
	Lime: 5,
	Pink: 6,
	Gray: 7,
	Silver: 8,
	Cyan: 9,
	Purple: 10,
	Blue: 11,
	Brown: 12,
	Green: 13,
	Red: 14,
	Black: 15,
});
export const PlatformType = Object.freeze({
	Console: 'Console',
	Desktop: 'Desktop',
	Mobile: 'Mobile',
});
export const PlayerInventoryType = Object.freeze({
	Hotbar: 'Hotbar',
	Inventory: 'Inventory',
});
export const PlayerPermissionLevel = Object.freeze({
	Visitor: 0,
	Member: 1,
	Operator: 2,
	Custom: 3,
});
export const PlayerSplitScreenSlot = Object.freeze({
	First: 'First',
	Fourth: 'Fourth',
	Second: 'Second',
	Third: 'Third',
});
export const PlayerWaypointsMode = Object.freeze({
	Everyone: 'Everyone',
	Off: 'Off',
});
export const PoiBlockOccupancyFilter = Object.freeze({
	Any: 'Any',
	Full: 'Full',
	HasVacancy: 'HasVacancy',
});
export const ScoreboardIdentityType = Object.freeze({
	Entity: 'Entity',
	FakePlayer: 'FakePlayer',
	Player: 'Player',
});
export const ScriptEventSource = Object.freeze({
	Block: 'Block',
	Entity: 'Entity',
	NPCDialogue: 'NPCDialogue',
	Server: 'Server',
});
export const SignSide = Object.freeze({
	Back: 'Back',
	Front: 'Front',
});
export const StickyType = Object.freeze({
	None: 'None',
	Same: 'Same',
});
export const StructureAnimationMode = Object.freeze({
	Blocks: 'Blocks',
	Layers: 'Layers',
	None: 'None',
});
export const StructureMirrorAxis = Object.freeze({
	None: 'None',
	X: 'X',
	XZ: 'XZ',
	Z: 'Z',
});
export const StructureRotation = Object.freeze({
	None: 'None',
	Rotate180: 'Rotate180',
	Rotate270: 'Rotate270',
	Rotate90: 'Rotate90',
});
export const StructureSaveMode = Object.freeze({
	Memory: 'Memory',
	World: 'World',
});
export const TickingAreaErrorReason = Object.freeze({
	IdentifierAlreadyExists: 'IdentifierAlreadyExists',
	OverChunkLimit: 'OverChunkLimit',
	SideLengthExceeded: 'SideLengthExceeded',
	UnknownIdentifier: 'UnknownIdentifier',
});
export const TimeOfDay = Object.freeze({
	Day: 1000,
	Noon: 6000,
	Sunset: 12000,
	Night: 13000,
	Midnight: 18000,
	Sunrise: 23000,
});
export const TintMethod = Object.freeze({
	BirchFoliage: 'BirchFoliage',
	DefaultFoliage: 'DefaultFoliage',
	DryFoliage: 'DryFoliage',
	EvergreenFoliage: 'EvergreenFoliage',
	Grass: 'Grass',
	None: 'None',
	Water: 'Water',
});
export const WatchdogTerminateReason = Object.freeze({
	Hang: 'Hang',
	StackOverflow: 'StackOverflow',
});
export const WaypointTexture = Object.freeze({
	Circle: 'minecraft:circle',
	SmallSquare: 'minecraft:small_square',
	SmallStar: 'minecraft:small_star',
	Square: 'minecraft:square',
});
export const WeatherType = Object.freeze({
	Clear: 'Clear',
	Rain: 'Rain',
	Thunder: 'Thunder',
});

export const AimAssistCategory = __shells["AimAssistCategory"];
export const AimAssistCategorySettings = __shells["AimAssistCategorySettings"];
export const AimAssistPreset = __shells["AimAssistPreset"];
export const AimAssistPresetSettings = __shells["AimAssistPresetSettings"];
export const AimAssistRegistry = __shells["AimAssistRegistry"];
export const BannerPattern = __shells["BannerPattern"];
export const BiomeType = __shells["BiomeType"];
export const BiomeTypes = __shells["BiomeTypes"];
export const Block = __shells["Block"];
export const BlockBoundingBoxUtils = __shells["BlockBoundingBoxUtils"];
export const BlockComponent = __shells["BlockComponent"];
export const BlockComponentBlockBreakEvent = __shells["BlockComponentBlockBreakEvent"];
export const BlockComponentBlockStateChangeEvent = __shells["BlockComponentBlockStateChangeEvent"];
export const BlockComponentEntityEvent = __shells["BlockComponentEntityEvent"];
export const BlockComponentEntityFallOnEvent = __shells["BlockComponentEntityFallOnEvent"];
export const BlockComponentNamedTickEvent = __shells["BlockComponentNamedTickEvent"];
export const BlockComponentNeighborChangedAfterEvent = __shells["BlockComponentNeighborChangedAfterEvent"];
export const BlockComponentOnPlaceEvent = __shells["BlockComponentOnPlaceEvent"];
export const BlockComponentPlayerBreakEvent = __shells["BlockComponentPlayerBreakEvent"];
export const BlockComponentPlayerInteractEvent = __shells["BlockComponentPlayerInteractEvent"];
export const BlockComponentPlayerPlaceBeforeEvent = __shells["BlockComponentPlayerPlaceBeforeEvent"];
export const BlockComponentRandomTickEvent = __shells["BlockComponentRandomTickEvent"];
export const BlockComponentRedstoneUpdateEvent = __shells["BlockComponentRedstoneUpdateEvent"];
export const BlockComponentRegistry = __shells["BlockComponentRegistry"];
export const BlockComponentStepOffEvent = __shells["BlockComponentStepOffEvent"];
export const BlockComponentStepOnEvent = __shells["BlockComponentStepOnEvent"];
export const BlockComponentTickEvent = __shells["BlockComponentTickEvent"];
export const BlockContainerClosedAfterEvent = __shells["BlockContainerClosedAfterEvent"];
export const BlockContainerClosedAfterEventSignal = __shells["BlockContainerClosedAfterEventSignal"];
export const BlockContainerOpenedAfterEvent = __shells["BlockContainerOpenedAfterEvent"];
export const BlockContainerOpenedAfterEventSignal = __shells["BlockContainerOpenedAfterEventSignal"];
export const BlockCustomComponentInstance = __shells["BlockCustomComponentInstance"];
export const BlockDynamicPropertiesComponent = __shells["BlockDynamicPropertiesComponent"];
export const BlockEntityStorageComponent = __shells["BlockEntityStorageComponent"];
export const BlockEntityStorageInfo = __shells["BlockEntityStorageInfo"];
export const BlockEvent = __shells["BlockEvent"];
export const BlockExplodeAfterEvent = __shells["BlockExplodeAfterEvent"];
export const BlockExplodeAfterEventSignal = __shells["BlockExplodeAfterEventSignal"];
export const BlockFluidContainerComponent = __shells["BlockFluidContainerComponent"];
export const BlockInstrumentComponent = __shells["BlockInstrumentComponent"];
export const BlockInventoryComponent = __shells["BlockInventoryComponent"];
export const BlockLocationIterator = __shells["BlockLocationIterator"];
export const BlockMapColorComponent = __shells["BlockMapColorComponent"];
export const BlockMovableComponent = __shells["BlockMovableComponent"];
export const BlockPermutation = __shells["BlockPermutation"];
export const BlockPistonComponent = __shells["BlockPistonComponent"];
export const BlockPrecipitationInteractionsComponent = __shells["BlockPrecipitationInteractionsComponent"];
export const BlockRecipeCraftingComponent = __shells["BlockRecipeCraftingComponent"];
export const BlockRecipeProcessingComponent = __shells["BlockRecipeProcessingComponent"];
export const BlockRecordPlayerComponent = __shells["BlockRecordPlayerComponent"];
export const BlockRedstoneProducerComponent = __shells["BlockRedstoneProducerComponent"];
export const BlockSignComponent = __shells["BlockSignComponent"];
export const BlockStates = __shells["BlockStates"];
export const BlockStateType = __shells["BlockStateType"];
export const BlockType = __shells["BlockType"];
export const BlockTypes = __shells["BlockTypes"];
export const BlockVibrationPropertiesComponent = __shells["BlockVibrationPropertiesComponent"];
export const BlockVolume = __shells["BlockVolume"];
export const BlockVolumeBase = __shells["BlockVolumeBase"];
export const ButtonPushAfterEvent = __shells["ButtonPushAfterEvent"];
export const ButtonPushAfterEventSignal = __shells["ButtonPushAfterEventSignal"];
export const Camera = __shells["Camera"];
export const CarryOverBlockEntityDataFunction = __shells["CarryOverBlockEntityDataFunction"];
export const CatmullRomSpline = __shells["CatmullRomSpline"];
export const ChatSendAfterEvent = __shells["ChatSendAfterEvent"];
export const ChatSendAfterEventSignal = __shells["ChatSendAfterEventSignal"];
export const ChatSendBeforeEvent = __shells["ChatSendBeforeEvent"];
export const ChatSendBeforeEventSignal = __shells["ChatSendBeforeEventSignal"];
export const ClientSystemInfo = __shells["ClientSystemInfo"];
export const CommandResult = __shells["CommandResult"];
export const Component = __shells["Component"];
export const Container = __shells["Container"];
export const ContainerSlot = __shells["ContainerSlot"];
export const CustomCommandOrigin = __shells["CustomCommandOrigin"];
export const CustomCommandRegistry = __shells["CustomCommandRegistry"];
export const CustomComponentParameters = __shells["CustomComponentParameters"];
export const DamagedByEntityCondition = __shells["DamagedByEntityCondition"];
export const DataDrivenEntityTriggerAfterEvent = __shells["DataDrivenEntityTriggerAfterEvent"];
export const DataDrivenEntityTriggerAfterEventSignal = __shells["DataDrivenEntityTriggerAfterEventSignal"];
export const Dimension = __shells["Dimension"];
export const DimensionRegistry = __shells["DimensionRegistry"];
export const DimensionType = __shells["DimensionType"];
export const DimensionTypes = __shells["DimensionTypes"];
export const Effect = __shells["Effect"];
export const EffectAddAfterEvent = __shells["EffectAddAfterEvent"];
export const EffectAddAfterEventSignal = __shells["EffectAddAfterEventSignal"];
export const EffectAddBeforeEvent = __shells["EffectAddBeforeEvent"];
export const EffectAddBeforeEventSignal = __shells["EffectAddBeforeEventSignal"];
export const EffectType = __shells["EffectType"];
export const EffectTypes = __shells["EffectTypes"];
export const EmptyLootItem = __shells["EmptyLootItem"];
export const EnchantInfo = __shells["EnchantInfo"];
export const EnchantmentType = __shells["EnchantmentType"];
export const EnchantmentTypes = __shells["EnchantmentTypes"];
export const EnchantRandomEquipmentFunction = __shells["EnchantRandomEquipmentFunction"];
export const EnchantRandomlyFunction = __shells["EnchantRandomlyFunction"];
export const EnchantWithLevelsFunction = __shells["EnchantWithLevelsFunction"];
export const Entity = __shells["Entity"];
export const EntityAddRiderComponent = __shells["EntityAddRiderComponent"];
export const EntityAgeableComponent = __shells["EntityAgeableComponent"];
export const EntityAttributeComponent = __shells["EntityAttributeComponent"];
export const EntityBaseMovementComponent = __shells["EntityBaseMovementComponent"];
export const EntityBreathableComponent = __shells["EntityBreathableComponent"];
export const EntityCanClimbComponent = __shells["EntityCanClimbComponent"];
export const EntityCanFlyComponent = __shells["EntityCanFlyComponent"];
export const EntityCanPowerJumpComponent = __shells["EntityCanPowerJumpComponent"];
export const EntityColor2Component = __shells["EntityColor2Component"];
export const EntityColorComponent = __shells["EntityColorComponent"];
export const EntityComponent = __shells["EntityComponent"];
export const EntityContainerClosedAfterEvent = __shells["EntityContainerClosedAfterEvent"];
export const EntityContainerClosedAfterEventSignal = __shells["EntityContainerClosedAfterEventSignal"];
export const EntityContainerOpenedAfterEvent = __shells["EntityContainerOpenedAfterEvent"];
export const EntityContainerOpenedAfterEventSignal = __shells["EntityContainerOpenedAfterEventSignal"];
export const EntityDefinitionFeedItem = __shells["EntityDefinitionFeedItem"];
export const EntityDieAfterEvent = __shells["EntityDieAfterEvent"];
export const EntityDieAfterEventSignal = __shells["EntityDieAfterEventSignal"];
export const EntityEnderInventoryComponent = __shells["EntityEnderInventoryComponent"];
export const EntityEquippableComponent = __shells["EntityEquippableComponent"];
export const EntityExhaustionComponent = __shells["EntityExhaustionComponent"];
export const EntityFireImmuneComponent = __shells["EntityFireImmuneComponent"];
export const EntityFloatsInLiquidComponent = __shells["EntityFloatsInLiquidComponent"];
export const EntityFlyingSpeedComponent = __shells["EntityFlyingSpeedComponent"];
export const EntityFrictionModifierComponent = __shells["EntityFrictionModifierComponent"];
export const EntityHasMarkVariantCondition = __shells["EntityHasMarkVariantCondition"];
export const EntityHasVariantCondition = __shells["EntityHasVariantCondition"];
export const EntityHealableComponent = __shells["EntityHealableComponent"];
export const EntityHealAfterEvent = __shells["EntityHealAfterEvent"];
export const EntityHealAfterEventSignal = __shells["EntityHealAfterEventSignal"];
export const EntityHealBeforeEvent = __shells["EntityHealBeforeEvent"];
export const EntityHealBeforeEventSignal = __shells["EntityHealBeforeEventSignal"];
export const EntityHealSource = __shells["EntityHealSource"];
export const EntityHealthChangedAfterEvent = __shells["EntityHealthChangedAfterEvent"];
export const EntityHealthChangedAfterEventSignal = __shells["EntityHealthChangedAfterEventSignal"];
export const EntityHealthComponent = __shells["EntityHealthComponent"];
export const EntityHitBlockAfterEvent = __shells["EntityHitBlockAfterEvent"];
export const EntityHitBlockAfterEventSignal = __shells["EntityHitBlockAfterEventSignal"];
export const EntityHitEntityAfterEvent = __shells["EntityHitEntityAfterEvent"];
export const EntityHitEntityAfterEventSignal = __shells["EntityHitEntityAfterEventSignal"];
export const EntityHungerComponent = __shells["EntityHungerComponent"];
export const EntityHurtAfterEvent = __shells["EntityHurtAfterEvent"];
export const EntityHurtAfterEventSignal = __shells["EntityHurtAfterEventSignal"];
export const EntityHurtBeforeEvent = __shells["EntityHurtBeforeEvent"];
export const EntityHurtBeforeEventSignal = __shells["EntityHurtBeforeEventSignal"];
export const EntityInventoryComponent = __shells["EntityInventoryComponent"];
export const EntityIsBabyComponent = __shells["EntityIsBabyComponent"];
export const EntityIsChargedComponent = __shells["EntityIsChargedComponent"];
export const EntityIsChestedComponent = __shells["EntityIsChestedComponent"];
export const EntityIsDyeableComponent = __shells["EntityIsDyeableComponent"];
export const EntityIsHiddenWhenInvisibleComponent = __shells["EntityIsHiddenWhenInvisibleComponent"];
export const EntityIsIgnitedComponent = __shells["EntityIsIgnitedComponent"];
export const EntityIsIllagerCaptainComponent = __shells["EntityIsIllagerCaptainComponent"];
export const EntityIsSaddledComponent = __shells["EntityIsSaddledComponent"];
export const EntityIsShakingComponent = __shells["EntityIsShakingComponent"];
export const EntityIsShearedComponent = __shells["EntityIsShearedComponent"];
export const EntityIsStackableComponent = __shells["EntityIsStackableComponent"];
export const EntityIsStunnedComponent = __shells["EntityIsStunnedComponent"];
export const EntityIsTamedComponent = __shells["EntityIsTamedComponent"];
export const EntityItemComponent = __shells["EntityItemComponent"];
export const EntityItemDropAfterEvent = __shells["EntityItemDropAfterEvent"];
export const EntityItemDropAfterEventSignal = __shells["EntityItemDropAfterEventSignal"];
export const EntityItemPickupAfterEvent = __shells["EntityItemPickupAfterEvent"];
export const EntityItemPickupAfterEventSignal = __shells["EntityItemPickupAfterEventSignal"];
export const EntityItemPickupBeforeEvent = __shells["EntityItemPickupBeforeEvent"];
export const EntityItemPickupBeforeEventSignal = __shells["EntityItemPickupBeforeEventSignal"];
export const EntityKilledCondition = __shells["EntityKilledCondition"];
export const EntityLavaMovementComponent = __shells["EntityLavaMovementComponent"];
export const EntityLeashableComponent = __shells["EntityLeashableComponent"];
export const EntityLoadAfterEvent = __shells["EntityLoadAfterEvent"];
export const EntityLoadAfterEventSignal = __shells["EntityLoadAfterEventSignal"];
export const EntityMarkVariantComponent = __shells["EntityMarkVariantComponent"];
export const EntityMovementAmphibiousComponent = __shells["EntityMovementAmphibiousComponent"];
export const EntityMovementBasicComponent = __shells["EntityMovementBasicComponent"];
export const EntityMovementComponent = __shells["EntityMovementComponent"];
export const EntityMovementFlyComponent = __shells["EntityMovementFlyComponent"];
export const EntityMovementGenericComponent = __shells["EntityMovementGenericComponent"];
export const EntityMovementGlideComponent = __shells["EntityMovementGlideComponent"];
export const EntityMovementHoverComponent = __shells["EntityMovementHoverComponent"];
export const EntityMovementJumpComponent = __shells["EntityMovementJumpComponent"];
export const EntityMovementSkipComponent = __shells["EntityMovementSkipComponent"];
export const EntityMovementSwayComponent = __shells["EntityMovementSwayComponent"];
export const EntityNavigationClimbComponent = __shells["EntityNavigationClimbComponent"];
export const EntityNavigationComponent = __shells["EntityNavigationComponent"];
export const EntityNavigationFloatComponent = __shells["EntityNavigationFloatComponent"];
export const EntityNavigationFlyComponent = __shells["EntityNavigationFlyComponent"];
export const EntityNavigationGenericComponent = __shells["EntityNavigationGenericComponent"];
export const EntityNavigationHoverComponent = __shells["EntityNavigationHoverComponent"];
export const EntityNavigationWalkComponent = __shells["EntityNavigationWalkComponent"];
export const EntityNpcComponent = __shells["EntityNpcComponent"];
export const EntityOnFireComponent = __shells["EntityOnFireComponent"];
export const EntityProjectileComponent = __shells["EntityProjectileComponent"];
export const EntityPushThroughComponent = __shells["EntityPushThroughComponent"];
export const EntityRemoveAfterEvent = __shells["EntityRemoveAfterEvent"];
export const EntityRemoveAfterEventSignal = __shells["EntityRemoveAfterEventSignal"];
export const EntityRemoveBeforeEvent = __shells["EntityRemoveBeforeEvent"];
export const EntityRemoveBeforeEventSignal = __shells["EntityRemoveBeforeEventSignal"];
export const EntityRideableComponent = __shells["EntityRideableComponent"];
export const EntityRidingComponent = __shells["EntityRidingComponent"];
export const EntitySaturationComponent = __shells["EntitySaturationComponent"];
export const EntityScaleComponent = __shells["EntityScaleComponent"];
export const EntitySkinIdComponent = __shells["EntitySkinIdComponent"];
export const EntitySpawnAfterEvent = __shells["EntitySpawnAfterEvent"];
export const EntitySpawnAfterEventSignal = __shells["EntitySpawnAfterEventSignal"];
export const EntityStartSneakingAfterEvent = __shells["EntityStartSneakingAfterEvent"];
export const EntityStartSneakingAfterEventSignal = __shells["EntityStartSneakingAfterEventSignal"];
export const EntityStopSneakingAfterEvent = __shells["EntityStopSneakingAfterEvent"];
export const EntityStopSneakingAfterEventSignal = __shells["EntityStopSneakingAfterEventSignal"];
export const EntityStrengthComponent = __shells["EntityStrengthComponent"];
export const EntityTameableComponent = __shells["EntityTameableComponent"];
export const EntityTamedAfterEvent = __shells["EntityTamedAfterEvent"];
export const EntityTamedAfterEventSignal = __shells["EntityTamedAfterEventSignal"];
export const EntityTamedBeforeEvent = __shells["EntityTamedBeforeEvent"];
export const EntityTamedBeforeEventSignal = __shells["EntityTamedBeforeEventSignal"];
export const EntityTameMountComponent = __shells["EntityTameMountComponent"];
export const EntityType = __shells["EntityType"];
export const EntityTypeFamilyComponent = __shells["EntityTypeFamilyComponent"];
export const EntityTypes = __shells["EntityTypes"];
export const EntityUnderwaterMovementComponent = __shells["EntityUnderwaterMovementComponent"];
export const EntityUpgradeAfterEvent = __shells["EntityUpgradeAfterEvent"];
export const EntityUpgradeAfterEventSignal = __shells["EntityUpgradeAfterEventSignal"];
export const EntityVariantComponent = __shells["EntityVariantComponent"];
export const EntityWantsJockeyComponent = __shells["EntityWantsJockeyComponent"];
export const EntityWaypoint = __shells["EntityWaypoint"];
export const ExplorationMapFunction = __shells["ExplorationMapFunction"];
export const ExplosionAfterEvent = __shells["ExplosionAfterEvent"];
export const ExplosionAfterEventSignal = __shells["ExplosionAfterEventSignal"];
export const ExplosionBeforeEvent = __shells["ExplosionBeforeEvent"];
export const ExplosionBeforeEventSignal = __shells["ExplosionBeforeEventSignal"];
export const ExplosionDecayFunction = __shells["ExplosionDecayFunction"];
export const FeedItem = __shells["FeedItem"];
export const FeedItemEffect = __shells["FeedItemEffect"];
export const FillContainerFunction = __shells["FillContainerFunction"];
export const FluidContainer = __shells["FluidContainer"];
export const FogSettings = __shells["FogSettings"];
export const GameRuleChangeAfterEvent = __shells["GameRuleChangeAfterEvent"];
export const GameRuleChangeAfterEventSignal = __shells["GameRuleChangeAfterEventSignal"];
export const GameRules = __shells["GameRules"];
export const InputInfo = __shells["InputInfo"];
export const IsBabyCondition = __shells["IsBabyCondition"];
export const ISerializable = __shells["ISerializable"];
export const ItemBlockDynamicPropertiesComponent = __shells["ItemBlockDynamicPropertiesComponent"];
export const ItemBookComponent = __shells["ItemBookComponent"];
export const ItemCompleteUseAfterEvent = __shells["ItemCompleteUseAfterEvent"];
export const ItemCompleteUseAfterEventSignal = __shells["ItemCompleteUseAfterEventSignal"];
export const ItemCompleteUseEvent = __shells["ItemCompleteUseEvent"];
export const ItemComponent = __shells["ItemComponent"];
export const ItemComponentBeforeDurabilityDamageEvent = __shells["ItemComponentBeforeDurabilityDamageEvent"];
export const ItemComponentCompleteUseEvent = __shells["ItemComponentCompleteUseEvent"];
export const ItemComponentConsumeEvent = __shells["ItemComponentConsumeEvent"];
export const ItemComponentHitEntityEvent = __shells["ItemComponentHitEntityEvent"];
export const ItemComponentMineBlockEvent = __shells["ItemComponentMineBlockEvent"];
export const ItemComponentRegistry = __shells["ItemComponentRegistry"];
export const ItemComponentUseEvent = __shells["ItemComponentUseEvent"];
export const ItemComponentUseOnEvent = __shells["ItemComponentUseOnEvent"];
export const ItemCompostableComponent = __shells["ItemCompostableComponent"];
export const ItemCooldownComponent = __shells["ItemCooldownComponent"];
export const ItemCustomComponentInstance = __shells["ItemCustomComponentInstance"];
export const ItemDurabilityComponent = __shells["ItemDurabilityComponent"];
export const ItemDyeableComponent = __shells["ItemDyeableComponent"];
export const ItemEnchantableComponent = __shells["ItemEnchantableComponent"];
export const ItemFoodComponent = __shells["ItemFoodComponent"];
export const ItemInventoryComponent = __shells["ItemInventoryComponent"];
export const ItemPotionComponent = __shells["ItemPotionComponent"];
export const ItemReleaseUseAfterEvent = __shells["ItemReleaseUseAfterEvent"];
export const ItemReleaseUseAfterEventSignal = __shells["ItemReleaseUseAfterEventSignal"];
export const ItemStack = __shells["ItemStack"];
export const ItemStartUseAfterEvent = __shells["ItemStartUseAfterEvent"];
export const ItemStartUseAfterEventSignal = __shells["ItemStartUseAfterEventSignal"];
export const ItemStartUseOnAfterEvent = __shells["ItemStartUseOnAfterEvent"];
export const ItemStartUseOnAfterEventSignal = __shells["ItemStartUseOnAfterEventSignal"];
export const ItemStopUseAfterEvent = __shells["ItemStopUseAfterEvent"];
export const ItemStopUseAfterEventSignal = __shells["ItemStopUseAfterEventSignal"];
export const ItemStopUseOnAfterEvent = __shells["ItemStopUseOnAfterEvent"];
export const ItemStopUseOnAfterEventSignal = __shells["ItemStopUseOnAfterEventSignal"];
export const ItemType = __shells["ItemType"];
export const ItemTypes = __shells["ItemTypes"];
export const ItemUseAfterEvent = __shells["ItemUseAfterEvent"];
export const ItemUseAfterEventSignal = __shells["ItemUseAfterEventSignal"];
export const ItemUseBeforeEvent = __shells["ItemUseBeforeEvent"];
export const ItemUseBeforeEventSignal = __shells["ItemUseBeforeEventSignal"];
export const ItemUseOnEvent = __shells["ItemUseOnEvent"];
export const KilledByEntityCondition = __shells["KilledByEntityCondition"];
export const KilledByPlayerCondition = __shells["KilledByPlayerCondition"];
export const KilledByPlayerOrPetsCondition = __shells["KilledByPlayerOrPetsCondition"];
export const LeverActionAfterEvent = __shells["LeverActionAfterEvent"];
export const LeverActionAfterEventSignal = __shells["LeverActionAfterEventSignal"];
export const LinearSpline = __shells["LinearSpline"];
export const ListBlockVolume = __shells["ListBlockVolume"];
export const LocationWaypoint = __shells["LocationWaypoint"];
export const LocatorBar = __shells["LocatorBar"];
export const LootingEnchantFunction = __shells["LootingEnchantFunction"];
export const LootItem = __shells["LootItem"];
export const LootItemCondition = __shells["LootItemCondition"];
export const LootItemFunction = __shells["LootItemFunction"];
export const LootPool = __shells["LootPool"];
export const LootPoolEntry = __shells["LootPoolEntry"];
export const LootPoolTiers = __shells["LootPoolTiers"];
export const LootTable = __shells["LootTable"];
export const LootTableEntry = __shells["LootTableEntry"];
export const LootTableManager = __shells["LootTableManager"];
export const LootTableReference = __shells["LootTableReference"];
export const MatchToolCondition = __shells["MatchToolCondition"];
export const MessageReceiveAfterEvent = __shells["MessageReceiveAfterEvent"];
export const MolangVariableMap = __shells["MolangVariableMap"];
export const PackSettingChangeAfterEvent = __shells["PackSettingChangeAfterEvent"];
export const PackSettingChangeAfterEventSignal = __shells["PackSettingChangeAfterEventSignal"];
export const PassengerOfEntityCondition = __shells["PassengerOfEntityCondition"];
export const PistonActivateAfterEvent = __shells["PistonActivateAfterEvent"];
export const PistonActivateAfterEventSignal = __shells["PistonActivateAfterEventSignal"];
export const Player = __shells["Player"];
export const PlayerAimAssist = __shells["PlayerAimAssist"];
export const PlayerBreakBlockAfterEvent = __shells["PlayerBreakBlockAfterEvent"];
export const PlayerBreakBlockAfterEventSignal = __shells["PlayerBreakBlockAfterEventSignal"];
export const PlayerBreakBlockBeforeEvent = __shells["PlayerBreakBlockBeforeEvent"];
export const PlayerBreakBlockBeforeEventSignal = __shells["PlayerBreakBlockBeforeEventSignal"];
export const PlayerButtonInputAfterEvent = __shells["PlayerButtonInputAfterEvent"];
export const PlayerButtonInputAfterEventSignal = __shells["PlayerButtonInputAfterEventSignal"];
export const PlayerCancelBreakingBlockAfterEvent = __shells["PlayerCancelBreakingBlockAfterEvent"];
export const PlayerCancelBreakingBlockAfterEventSignal = __shells["PlayerCancelBreakingBlockAfterEventSignal"];
export const PlayerCraftRecipeAfterEvent = __shells["PlayerCraftRecipeAfterEvent"];
export const PlayerCraftRecipeAfterEventSignal = __shells["PlayerCraftRecipeAfterEventSignal"];
export const PlayerCursorInventoryComponent = __shells["PlayerCursorInventoryComponent"];
export const PlayerCursorItemGrabAfterEvent = __shells["PlayerCursorItemGrabAfterEvent"];
export const PlayerCursorItemGrabAfterEventSignal = __shells["PlayerCursorItemGrabAfterEventSignal"];
export const PlayerCursorItemReleaseAfterEvent = __shells["PlayerCursorItemReleaseAfterEvent"];
export const PlayerCursorItemReleaseAfterEventSignal = __shells["PlayerCursorItemReleaseAfterEventSignal"];
export const PlayerDimensionChangeAfterEvent = __shells["PlayerDimensionChangeAfterEvent"];
export const PlayerDimensionChangeAfterEventSignal = __shells["PlayerDimensionChangeAfterEventSignal"];
export const PlayerEmoteAfterEvent = __shells["PlayerEmoteAfterEvent"];
export const PlayerEmoteAfterEventSignal = __shells["PlayerEmoteAfterEventSignal"];
export const PlayerGameModeChangeAfterEvent = __shells["PlayerGameModeChangeAfterEvent"];
export const PlayerGameModeChangeAfterEventSignal = __shells["PlayerGameModeChangeAfterEventSignal"];
export const PlayerGameModeChangeBeforeEvent = __shells["PlayerGameModeChangeBeforeEvent"];
export const PlayerGameModeChangeBeforeEventSignal = __shells["PlayerGameModeChangeBeforeEventSignal"];
export const PlayerHotbarSelectedSlotChangeAfterEvent = __shells["PlayerHotbarSelectedSlotChangeAfterEvent"];
export const PlayerHotbarSelectedSlotChangeAfterEventSignal = __shells["PlayerHotbarSelectedSlotChangeAfterEventSignal"];
export const PlayerInputModeChangeAfterEvent = __shells["PlayerInputModeChangeAfterEvent"];
export const PlayerInputModeChangeAfterEventSignal = __shells["PlayerInputModeChangeAfterEventSignal"];
export const PlayerInputPermissionCategoryChangeAfterEvent = __shells["PlayerInputPermissionCategoryChangeAfterEvent"];
export const PlayerInputPermissionCategoryChangeAfterEventSignal = __shells["PlayerInputPermissionCategoryChangeAfterEventSignal"];
export const PlayerInputPermissions = __shells["PlayerInputPermissions"];
export const PlayerInteractWithBlockAfterEvent = __shells["PlayerInteractWithBlockAfterEvent"];
export const PlayerInteractWithBlockAfterEventSignal = __shells["PlayerInteractWithBlockAfterEventSignal"];
export const PlayerInteractWithBlockBeforeEvent = __shells["PlayerInteractWithBlockBeforeEvent"];
export const PlayerInteractWithBlockBeforeEventSignal = __shells["PlayerInteractWithBlockBeforeEventSignal"];
export const PlayerInteractWithEntityAfterEvent = __shells["PlayerInteractWithEntityAfterEvent"];
export const PlayerInteractWithEntityAfterEventSignal = __shells["PlayerInteractWithEntityAfterEventSignal"];
export const PlayerInteractWithEntityBeforeEvent = __shells["PlayerInteractWithEntityBeforeEvent"];
export const PlayerInteractWithEntityBeforeEventSignal = __shells["PlayerInteractWithEntityBeforeEventSignal"];
export const PlayerInventoryItemChangeAfterEvent = __shells["PlayerInventoryItemChangeAfterEvent"];
export const PlayerInventoryItemChangeAfterEventSignal = __shells["PlayerInventoryItemChangeAfterEventSignal"];
export const PlayerItemAttackEntityBeforeEvent = __shells["PlayerItemAttackEntityBeforeEvent"];
export const PlayerItemAttackEntityBeforeEventSignal = __shells["PlayerItemAttackEntityBeforeEventSignal"];
export const PlayerJoinAfterEvent = __shells["PlayerJoinAfterEvent"];
export const PlayerJoinAfterEventSignal = __shells["PlayerJoinAfterEventSignal"];
export const PlayerLeaveAfterEvent = __shells["PlayerLeaveAfterEvent"];
export const PlayerLeaveAfterEventSignal = __shells["PlayerLeaveAfterEventSignal"];
export const PlayerLeaveBeforeEvent = __shells["PlayerLeaveBeforeEvent"];
export const PlayerLeaveBeforeEventSignal = __shells["PlayerLeaveBeforeEventSignal"];
export const PlayerPlaceBlockAfterEvent = __shells["PlayerPlaceBlockAfterEvent"];
export const PlayerPlaceBlockAfterEventSignal = __shells["PlayerPlaceBlockAfterEventSignal"];
export const PlayerPlaceBlockBeforeEvent = __shells["PlayerPlaceBlockBeforeEvent"];
export const PlayerPlaceBlockBeforeEventSignal = __shells["PlayerPlaceBlockBeforeEventSignal"];
export const PlayerSpawnAfterEvent = __shells["PlayerSpawnAfterEvent"];
export const PlayerSpawnAfterEventSignal = __shells["PlayerSpawnAfterEventSignal"];
export const PlayerStartBreakingBlockAfterEvent = __shells["PlayerStartBreakingBlockAfterEvent"];
export const PlayerStartBreakingBlockAfterEventSignal = __shells["PlayerStartBreakingBlockAfterEventSignal"];
export const PlayerSwingStartAfterEvent = __shells["PlayerSwingStartAfterEvent"];
export const PlayerSwingStartAfterEventSignal = __shells["PlayerSwingStartAfterEventSignal"];
export const PlayerUseNameTagAfterEvent = __shells["PlayerUseNameTagAfterEvent"];
export const PlayerUseNameTagAfterEventSignal = __shells["PlayerUseNameTagAfterEventSignal"];
export const PlayerWaypoint = __shells["PlayerWaypoint"];
export const PoiBlockInstance = __shells["PoiBlockInstance"];
export const PoiBlockManager = __shells["PoiBlockManager"];
export const PoiBlockType = __shells["PoiBlockType"];
export const PoiManager = __shells["PoiManager"];
export const PotionDeliveryType = __shells["PotionDeliveryType"];
export const PotionEffectType = __shells["PotionEffectType"];
export const Potions = __shells["Potions"];
export const PressurePlatePopAfterEvent = __shells["PressurePlatePopAfterEvent"];
export const PressurePlatePopAfterEventSignal = __shells["PressurePlatePopAfterEventSignal"];
export const PressurePlatePushAfterEvent = __shells["PressurePlatePushAfterEvent"];
export const PressurePlatePushAfterEventSignal = __shells["PressurePlatePushAfterEventSignal"];
export const PrimitiveShape = __shells["PrimitiveShape"];
export const PrimitiveShapesManager = __shells["PrimitiveShapesManager"];
export const ProjectileHitBlockAfterEvent = __shells["ProjectileHitBlockAfterEvent"];
export const ProjectileHitBlockAfterEventSignal = __shells["ProjectileHitBlockAfterEventSignal"];
export const ProjectileHitEntityAfterEvent = __shells["ProjectileHitEntityAfterEvent"];
export const ProjectileHitEntityAfterEventSignal = __shells["ProjectileHitEntityAfterEventSignal"];
export const RandomAuxValueFunction = __shells["RandomAuxValueFunction"];
export const RandomBlockStateFunction = __shells["RandomBlockStateFunction"];
export const RandomChanceCondition = __shells["RandomChanceCondition"];
export const RandomChanceWithLootingCondition = __shells["RandomChanceWithLootingCondition"];
export const RandomDifficultyChanceCondition = __shells["RandomDifficultyChanceCondition"];
export const RandomDyeFunction = __shells["RandomDyeFunction"];
export const RandomRegionalDifficultyChanceCondition = __shells["RandomRegionalDifficultyChanceCondition"];
export const RecipeCraftingContext = __shells["RecipeCraftingContext"];
export const Scoreboard = __shells["Scoreboard"];
export const ScoreboardIdentity = __shells["ScoreboardIdentity"];
export const ScoreboardObjective = __shells["ScoreboardObjective"];
export const ScoreboardScoreInfo = __shells["ScoreboardScoreInfo"];
export const ScreenDisplay = __shells["ScreenDisplay"];
export const ScriptEventCommandMessageAfterEvent = __shells["ScriptEventCommandMessageAfterEvent"];
export const ScriptEventCommandMessageAfterEventSignal = __shells["ScriptEventCommandMessageAfterEventSignal"];
export const Seat = __shells["Seat"];
export const ServerMessageAfterEventSignal = __shells["ServerMessageAfterEventSignal"];
export const SetArmorTrimFunction = __shells["SetArmorTrimFunction"];
export const SetBannerDetailsFunction = __shells["SetBannerDetailsFunction"];
export const SetBookContentsFunction = __shells["SetBookContentsFunction"];
export const SetDataFromColorIndexFunction = __shells["SetDataFromColorIndexFunction"];
export const SetItemCountFunction = __shells["SetItemCountFunction"];
export const SetItemDamageFunction = __shells["SetItemDamageFunction"];
export const SetItemDataFunction = __shells["SetItemDataFunction"];
export const SetItemLoreFunction = __shells["SetItemLoreFunction"];
export const SetItemNameFunction = __shells["SetItemNameFunction"];
export const SetOminousBottleFunction = __shells["SetOminousBottleFunction"];
export const SetPotionFunction = __shells["SetPotionFunction"];
export const SetSpawnEggFunction = __shells["SetSpawnEggFunction"];
export const SetStewEffectFunction = __shells["SetStewEffectFunction"];
export const ShutdownBeforeEventSignal = __shells["ShutdownBeforeEventSignal"];
export const ShutdownEvent = __shells["ShutdownEvent"];
export const SmeltItemFunction = __shells["SmeltItemFunction"];
export const SoundCompletedAfterEvent = __shells["SoundCompletedAfterEvent"];
export const SoundCompletedAfterEventSignal = __shells["SoundCompletedAfterEventSignal"];
export const SoundDefinition = __shells["SoundDefinition"];
export const SoundDefinitionRegistry = __shells["SoundDefinitionRegistry"];
export const SoundDurationInfo = __shells["SoundDurationInfo"];
export const SoundInstance = __shells["SoundInstance"];
export const SpecificEnchantFunction = __shells["SpecificEnchantFunction"];
export const StartupBeforeEventSignal = __shells["StartupBeforeEventSignal"];
export const StartupEvent = __shells["StartupEvent"];
export const Structure = __shells["Structure"];
export const StructureManager = __shells["StructureManager"];
export const System = __shells["System"];
export const SystemAfterEvents = __shells["SystemAfterEvents"];
export const SystemBeforeEvents = __shells["SystemBeforeEvents"];
export const SystemInfo = __shells["SystemInfo"];
export const TargetBlockHitAfterEvent = __shells["TargetBlockHitAfterEvent"];
export const TargetBlockHitAfterEventSignal = __shells["TargetBlockHitAfterEventSignal"];
export const TextPrimitive = __shells["TextPrimitive"];
export const TickingAreaManager = __shells["TickingAreaManager"];
export const TimeMarker = __shells["TimeMarker"];
export const Trigger = __shells["Trigger"];
export const TripWireTripAfterEvent = __shells["TripWireTripAfterEvent"];
export const TripWireTripAfterEventSignal = __shells["TripWireTripAfterEventSignal"];
export const WatchdogTerminateBeforeEvent = __shells["WatchdogTerminateBeforeEvent"];
export const WatchdogTerminateBeforeEventSignal = __shells["WatchdogTerminateBeforeEventSignal"];
export const Waypoint = __shells["Waypoint"];
export const WeatherChangeAfterEvent = __shells["WeatherChangeAfterEvent"];
export const WeatherChangeAfterEventSignal = __shells["WeatherChangeAfterEventSignal"];
export const WeatherChangeBeforeEvent = __shells["WeatherChangeBeforeEvent"];
export const WeatherChangeBeforeEventSignal = __shells["WeatherChangeBeforeEventSignal"];
export const World = __shells["World"];
export const WorldAfterEvents = __shells["WorldAfterEvents"];
export const WorldBeforeEvents = __shells["WorldBeforeEvents"];
export const WorldClock = __shells["WorldClock"];
export const WorldClockOnPausedAfterEvent = __shells["WorldClockOnPausedAfterEvent"];
export const WorldClockOnPausedAfterEventSignal = __shells["WorldClockOnPausedAfterEventSignal"];
export const WorldClockOnRestartBeforeEvent = __shells["WorldClockOnRestartBeforeEvent"];
export const WorldClockOnRestartBeforeEventSignal = __shells["WorldClockOnRestartBeforeEventSignal"];
export const WorldClockOnResumedAfterEvent = __shells["WorldClockOnResumedAfterEvent"];
export const WorldClockOnResumedAfterEventSignal = __shells["WorldClockOnResumedAfterEventSignal"];
export const WorldClockOnTimeMarkerAfterEvent = __shells["WorldClockOnTimeMarkerAfterEvent"];
export const WorldClockOnTimeMarkerAfterEventSignal = __shells["WorldClockOnTimeMarkerAfterEventSignal"];
export const WorldClockOnTimeModifiedAfterEvent = __shells["WorldClockOnTimeModifiedAfterEvent"];
export const WorldClockOnTimeModifiedAfterEventSignal = __shells["WorldClockOnTimeModifiedAfterEventSignal"];
export const WorldClockRegistry = __shells["WorldClockRegistry"];
export const WorldLoadAfterEvent = __shells["WorldLoadAfterEvent"];
export const WorldLoadAfterEventSignal = __shells["WorldLoadAfterEventSignal"];
export const BlockCustomComponentAlreadyRegisteredError = __shells["BlockCustomComponentAlreadyRegisteredError"];
export const BlockCustomComponentReloadNewComponentError = __shells["BlockCustomComponentReloadNewComponentError"];
export const BlockCustomComponentReloadNewEventError = __shells["BlockCustomComponentReloadNewEventError"];
export const BlockCustomComponentReloadVersionError = __shells["BlockCustomComponentReloadVersionError"];
export const BookError = __shells["BookError"];
export const BookPageContentError = __shells["BookPageContentError"];
export const CommandError = __shells["CommandError"];
export const ContainerRulesError = __shells["ContainerRulesError"];
export const CustomCommandError = __shells["CustomCommandError"];
export const CustomComponentInvalidRegistryError = __shells["CustomComponentInvalidRegistryError"];
export const CustomComponentNameError = __shells["CustomComponentNameError"];
export const CustomDimensionAlreadyRegisteredError = __shells["CustomDimensionAlreadyRegisteredError"];
export const CustomDimensionInvalidRegistryError = __shells["CustomDimensionInvalidRegistryError"];
export const CustomDimensionNameError = __shells["CustomDimensionNameError"];
export const CustomDimensionReloadNewDimensionError = __shells["CustomDimensionReloadNewDimensionError"];
export const EnchantmentLevelOutOfBoundsError = __shells["EnchantmentLevelOutOfBoundsError"];
export const EnchantmentTypeNotCompatibleError = __shells["EnchantmentTypeNotCompatibleError"];
export const EnchantmentTypeUnknownIdError = __shells["EnchantmentTypeUnknownIdError"];
export const EntitySpawnError = __shells["EntitySpawnError"];
export const FogSettingsError = __shells["FogSettingsError"];
export const InvalidBlockComponentError = __shells["InvalidBlockComponentError"];
export const InvalidContainerError = __shells["InvalidContainerError"];
export const InvalidContainerSlotError = __shells["InvalidContainerSlotError"];
export const InvalidEntityComponentError = __shells["InvalidEntityComponentError"];
export const InvalidEntityError = __shells["InvalidEntityError"];
export const InvalidItemStackError = __shells["InvalidItemStackError"];
export const InvalidIteratorError = __shells["InvalidIteratorError"];
export const InvalidPotionDeliveryTypeError = __shells["InvalidPotionDeliveryTypeError"];
export const InvalidPotionEffectTypeError = __shells["InvalidPotionEffectTypeError"];
export const InvalidRecipeError = __shells["InvalidRecipeError"];
export const InvalidStructureError = __shells["InvalidStructureError"];
export const InvalidWaypointError = __shells["InvalidWaypointError"];
export const InvalidWaypointTextureSelectorError = __shells["InvalidWaypointTextureSelectorError"];
export const ItemCustomComponentAlreadyRegisteredError = __shells["ItemCustomComponentAlreadyRegisteredError"];
export const ItemCustomComponentReloadNewComponentError = __shells["ItemCustomComponentReloadNewComponentError"];
export const ItemCustomComponentReloadNewEventError = __shells["ItemCustomComponentReloadNewEventError"];
export const ItemCustomComponentReloadVersionError = __shells["ItemCustomComponentReloadVersionError"];
export const LocationInUnloadedChunkError = __shells["LocationInUnloadedChunkError"];
export const LocationOutOfWorldBoundariesError = __shells["LocationOutOfWorldBoundariesError"];
export const LocatorBarError = __shells["LocatorBarError"];
export const NamespaceNameError = __shells["NamespaceNameError"];
export const PlaceJigsawError = __shells["PlaceJigsawError"];
export const PrimitiveShapeError = __shells["PrimitiveShapeError"];
export const RawMessageError = __shells["RawMessageError"];
export const TickingAreaError = __shells["TickingAreaError"];
export const UnloadedChunksError = __shells["UnloadedChunksError"];
export const WorldClockAddTimeMarkerError = __shells["WorldClockAddTimeMarkerError"];
export const WorldClockInvalidRegistryError = __shells["WorldClockInvalidRegistryError"];
export const WorldClockInvalidTimeMarkerError = __shells["WorldClockInvalidTimeMarkerError"];
export const WorldClockNotFoundError = __shells["WorldClockNotFoundError"];
export const WorldClockRegistrationError = __shells["WorldClockRegistrationError"];
export const WorldClockReloadNewWorldClockError = __shells["WorldClockReloadNewWorldClockError"];
export const WorldClockReloadTimeMarkerError = __shells["WorldClockReloadTimeMarkerError"];
export const WorldClockRemoveMinecraftTimeMarkerError = __shells["WorldClockRemoveMinecraftTimeMarkerError"];
export const WorldClockRewindError = __shells["WorldClockRewindError"];
export const WorldClockTimeMarkerNotFoundError = __shells["WorldClockTimeMarkerNotFoundError"];
export const Error = __shells["Error"];

export const system = (__TodiumxSingletonOverrides["system"] ?? new System("__todiumx:singleton:system"));
export const world = (__TodiumxSingletonOverrides["world"] ?? new World("__todiumx:singleton:world"));

export const TodiumxApiInfo = Object.freeze({ generatedFrom: "index.d.ts", classes: 525, enums: 70 });
