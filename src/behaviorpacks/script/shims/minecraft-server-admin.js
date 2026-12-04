// Minimal @minecraft/server-admin shim: variables resolve to empty values.
export const secrets = new Proxy({}, { get: function(){ return ""; } });
export const variables = new Proxy({}, { get: function(){ return undefined; } });
