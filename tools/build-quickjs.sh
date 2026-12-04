#!/usr/bin/env bash
# Builds libquickjs.so (with the TodiumX FFI shim) and installs it into bin/quickjs/lib/.
# Requirements: gcc or clang, make, git.
set -euo pipefail

QUICKJS_REPO="${QUICKJS_REPO:-https://github.com/bellard/quickjs.git}"
WORK_DIR="$(mktemp -d)"
REPO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT_DIR="$REPO_ROOT/bin/quickjs/lib"
mkdir -p "$OUT_DIR"

echo "Cloning QuickJS..."
git clone --depth 1 "$QUICKJS_REPO" "$WORK_DIR/quickjs"
cd "$WORK_DIR/quickjs"
VERSION="$(cat VERSION 2>/dev/null || echo unknown)"

echo "Building QuickJS $VERSION..."
CFLAGS="-O2 -fPIC -shared -D_GNU_SOURCE -DCONFIG_VERSION=\"\\\"$VERSION\\\"\""
cat > todiumx-shim.c <<'SHIM'
/*
 * TodiumX QuickJS FFI shim: exports quickjs.h static inline helpers as real
 * symbols so PHP FFI can call them. Compiled into libquickjs.so.
 */
#include "quickjs.h"

void todiumx_free_value(JSContext *ctx, JSValue v){
    JS_FreeValue(ctx, v);
}

int todiumx_is_exception(JSValue v){
    return JS_IsException(v);
}

JSValue todiumx_dup_value(JSContext *ctx, JSValue v){
    return JS_DupValue(ctx, v);
}

JSValue todiumx_new_int32(int32_t v){
    return JS_NewInt32(NULL, v);
}

JSValue todiumx_new_bool(int v){
    return JS_NewBool(NULL, v);
}

JSValue todiumx_undefined(void){
    return JS_UNDEFINED;
}
SHIM

SOURCES="quickjs.c libregexp.c libunicode.c cutils.c dtoa.c quickjs-libc.c todiumx-shim.c"
# shellcheck disable=SC2086
gcc $CFLAGS -o "$OUT_DIR/libquickjs.so" $SOURCES -lm -lpthread -ldl

echo "Installed $OUT_DIR/libquickjs.so"
echo "Cleaning up..."
rm -rf "$WORK_DIR"
