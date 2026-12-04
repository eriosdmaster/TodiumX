// TodiumX QuickJS bootstrap: console bridge and log buffer (global scope).
// Runs before any pack script so console output is routed to the server logger.
globalThis.__todiumx_logs = [];
// Engine-side system timers: system.run/runTimeout/runInterval/clearRun run in QuickJS and are pumped by the
// server tick through __todiumx_system_pump. The generated @minecraft/server module exports this object as
// the `system` singleton via __todiumx_singleton_overrides.
globalThis.__todiumx_singleton_overrides = {
    system: (function(){
        "use strict";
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
                    var header = (e && e.name ? e.name : "Error") + (e && e.message ? ": " + e.message : "");
                    globalThis.console.error("script error: " + header + (e && e.stack ? "\n" + e.stack : ""));
                }
            }
        };
        var systemObject = {
            get currentTick(){ return currentTick; },
            run: function(fn){ return schedule(fn, currentTick + 1, 0); },
            runTimeout: function(fn, delayTicks){ return schedule(fn, currentTick + Math.max(1, delayTicks === undefined ? 1 : delayTicks | 0), 0); },
            runInterval: function(fn, everyTicks){ return schedule(fn, currentTick + Math.max(1, everyTicks === undefined ? 1 : everyTicks | 0), Math.max(1, everyTicks === undefined ? 1 : everyTicks | 0)); },
            clearRun: function(runId){
                for(var i = tickQueue.length - 1; i >= 0; i--){
                    if(tickQueue[i].id === runId) tickQueue.splice(i, 1);
                }
            },
            runJob: function(){ throw new Error("system.runJob() is not supported by TodiumX's Script API yet"); },
            clearJob: function(){ throw new Error("system.clearJob() is not supported by TodiumX's Script API yet"); }
        };
        return systemObject;
    })()
};
(function(){
    "use strict";
    var LOG_LIMIT = 512;
    function stringify(value, seen){
        if(seen === undefined) seen = [];
        if(typeof value === "string") return value;
        if(value === null) return "null";
        if(value === undefined) return "undefined";
        if(typeof value === "number" || typeof value === "boolean" || typeof value === "bigint") return String(value);
        if(value instanceof Error) return value.stack !== undefined ? String(value.stack) : (value.name + ": " + value.message);
        if(typeof value === "function") return "[function " + (value.name || "anonymous") + "]";
        if(seen.indexOf(value) !== -1) return "[circular]";
        if(seen.length > 4) return "...";
        seen.push(value);
        try{
            if(Array.isArray(value)){
                return "[" + value.map(function(v){ return stringify(v, seen); }).join(", ") + "]";
            }
            var parts = [];
            for(var key in value){
                if(Object.prototype.hasOwnProperty.call(value, key)){
                    parts.push(key + ": " + stringify(value[key], seen));
                }
            }
            return "{ " + parts.join(", ") + " }";
        }catch(e){
            return "[unprintable]";
        }
    }
    function make(level){
        return function(){
            try{
                var buf = globalThis.__todiumx_logs;
                if(buf.length >= LOG_LIMIT) buf.shift();
                var parts = [];
                for(var i = 0; i < arguments.length; i++){
                    parts.push(stringify(arguments[i]));
                }
                buf.push({ level: level, message: parts.join(" ") });
            }catch(e){}
        };
    }
    globalThis.console = {
        log: make("info"),
        info: make("info"),
        warn: make("warning"),
        warning: make("warning"),
        error: make("error"),
        debug: make("debug"),
        trace: make("debug")
    };
})();