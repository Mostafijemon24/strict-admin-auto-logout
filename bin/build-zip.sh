#!/usr/bin/env bash
# Build the WordPress.org distribution ZIP.
# Only runtime files are packaged: no hidden files, tests, docs or tooling.
set -euo pipefail

SLUG="strict-admin-auto-logout-security-guard"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="${1:-$ROOT/dist}"
STAGE="$(mktemp -d)"

mkdir -p "$STAGE/$SLUG" "$OUT"
cp "$ROOT/strict-admin-auto-logout.php" "$ROOT/uninstall.php" "$ROOT/readme.txt" "$ROOT/LICENSE" "$STAGE/$SLUG/"
cp -R "$ROOT/includes" "$ROOT/admin" "$STAGE/$SLUG/"

# Safety: never ship hidden files.
find "$STAGE/$SLUG" -name '.*' -exec rm -rf {} +

rm -f "$OUT/$SLUG.zip"
( cd "$STAGE" && zip -qr -X "$OUT/$SLUG.zip" "$SLUG" )
rm -rf "$STAGE"
echo "Built $OUT/$SLUG.zip"
