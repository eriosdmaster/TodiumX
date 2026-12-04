// Minimal @minecraft/server-net shim: HTTP access is not implemented.
export const http = {
    request(){ return Promise.reject(new Error("http.request is not supported by TodiumX's Script API yet")); },
    cancel(){}
};
