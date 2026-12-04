# QuickJS (behavior pack Script API)

TodiumX runs behavior pack scripts in-process with [QuickJS](https://github.com/bellard/quickjs) (MIT license),
bound through PHP FFI. Nothing external needs to be started: the engine lives inside the server process.

```
bin/quickjs/lib/libquickjs.so   # libquickjs + TodiumX FFI shim (exported inline helpers)
```

- The bundled `libquickjs.so` was built for **Linux aarch64** (the platform TodiumX was developed on).
- On other platforms, rebuild it: `tools/build-quickjs.sh` (requires gcc and git).
- To use a different location, set the `TODIUMX_QUICKJS_LIB` environment variable to the full path of the
  library. A system-wide `libquickjs.so` is used as a last resort.

Requirements: PHP with the `ffi` extension (`php -m | grep ffi`). Without it, or without the library, behavior
pack scripts are skipped with a warning and the rest of the server is unaffected.
