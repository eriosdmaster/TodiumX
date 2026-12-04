// entry point for the test script pack: exercises the @minecraft/server shim
import { system, world } from "@minecraft/server";

console.log("hello from TodiumX script");
world.afterEvents.playerJoin.subscribe(function(event){
    console.log("stub playerJoin event");
});
system.run(function(){
    console.log("system.run executed on tick " + system.currentTick);
});
