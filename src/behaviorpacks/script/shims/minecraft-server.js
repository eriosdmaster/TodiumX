// Minimal @minecraft/server implementation for TodiumX.
//
// Provides the module shape that behavior pack scripts import, with working system timers
// (run / runTimeout / runInterval / clearRun) driven by the server tick, console output routed to
// the server log, and stub event collections. Gameplay bindings (entities, blocks, items) are not
// implemented yet: calling them throws a clear error instead of crashing the script engine.

var tickQueue = [];
var runIdCounter = 1;
var currentTick = 0;

function schedule(fn, dueTick, interval){
    if(typeof fn !== "function"){
        throw new TypeError("system.run* expects a function");
    }
    var id = runIdCounter++;
    tickQueue.push({ id: id, fn: fn, due: dueTick, interval: interval });
    return id;
}

export const system = {
    get currentTick(){ return currentTick; },
    run(fn){ return schedule(fn, currentTick + 1, 0); },
    runTimeout(fn, delayTicks){ return schedule(fn, currentTick + Math.max(1, delayTicks === undefined ? 1 : delayTicks | 0), 0); },
    runInterval(fn, everyTicks){ return schedule(fn, currentTick + Math.max(1, everyTicks === undefined ? 1 : everyTicks | 0), Math.max(1, everyTicks === undefined ? 1 : everyTicks | 0)); },
    clearRun(runId){
        for(var i = tickQueue.length - 1; i >= 0; i--){
            if(tickQueue[i].id === runId) tickQueue.splice(i, 1);
        }
    },
    runJob(){ throw new Error("system.runJob() is not supported by TodiumX's Script API yet"); },
    clearJob(){ throw new Error("system.clearJob() is not supported by TodiumX's Script API yet"); }
};

function eventCollection(){
    var cache = {};
    return new Proxy({}, {
        get: function(target, prop){
            if(typeof prop !== "string") return undefined;
            if(!Object.prototype.hasOwnProperty.call(cache, prop)){
                var handlers = [];
                cache[prop] = {
                    subscribe: function(fn){ if(typeof fn === "function") handlers.push(fn); return fn; },
                    unsubscribe: function(fn){
                        var i = handlers.indexOf(fn);
                        if(i >= 0) handlers.splice(i, 1);
                    }
                };
            }
            return cache[prop];
        }
    });
}

function notSupported(what){
    return function(){ throw new Error(what + " is not supported by TodiumX's Script API yet"); };
}

export const world = {
    afterEvents: eventCollection(),
    beforeEvents: eventCollection(),
    getPlayers: function(){ return []; },
    getAllPlayers: function(){ return []; },
    getPlayer: function(){ return undefined; },
    getDimension: function(){ return { id: "minecraft:overworld", getPlayers: function(){ return []; }, getEntities: function(){ return []; } }; },
    getDefaultDimension: function(){ return world.getDimension("overworld"); },
    sendMessage: function(){ /* no players connected through scripts yet */ },
    getDynamicProperty: function(){ return undefined; },
    setDynamicProperty: notSupported("world.setDynamicProperty"),
    getTimeOfDay: function(){ return 0; },
    setTimeOfDay: notSupported("world.setTimeOfDay"),
    playMusic: notSupported("world.playMusic")
};

// Legacy (beta) events surface, kept importable for older packs.
export const events = eventCollection();

export const DimensionTypes = { get: function(){ return undefined; }, getAll: function(){ return []; } };
export const EntityTypes = { get: function(){ return undefined; }, getAll: function(){ return []; } };
export const ItemType = { get: function(){ return undefined; } };
export const GameMode = { Survival: "Survival", Creative: "Creative", Adventure: "Adventure", Spectator: "Spectator" };
export const EquipmentSlot = { Mainhand: "Mainhand", Offhand: "Offhand", Head: "Head", Chest: "Chest", Legs: "Legs", Feet: "Feet" };
export const EntityComponentTypes = {};
export const ItemComponentTypes = {};
export const BlockComponentTypes = {};
export const WeatherType = { Clear: "Clear", Rain: "Rain", Thunder: "Thunder" };

export const TodiumXInfo = Object.freeze({
    note: "Minimal TodiumX @minecraft/server shim; gameplay bindings are not implemented yet."
});

// The server calls this once per tick through the QuickJS runtime.
globalThis.__todiumx_system_pump = function(){
    currentTick++;
    for(var i = tickQueue.length - 1; i >= 0; i--){
        var task = tickQueue[i];
        if(task.due > currentTick) continue;
        if(task.interval > 0){
            task.due = currentTick + task.interval;
        }else{
            tickQueue.splice(i, 1);
        }
        try{
            task.fn();
        }catch(e){
            globalThis.console.error("script error: " + (e && e.stack ? e.stack : String(e)));
        }
    }
};
