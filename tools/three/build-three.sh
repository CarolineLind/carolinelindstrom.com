#!/usr/bin/env bash
#--------------------------------------------------#
#------------------ BUILD THREE -------------------#
#--------------------------------------------------#
#
# Bundles the parts of three.js listed in three-parts.mjs into one minified
# ES module in the theme, with three.js's license beside it. Not a build step
# for the theme: run it once after changing the list or the three.js version
# (devDependencies in package.json), and commit the result.
# Why: docs/decisions/0014-about-skills.md
#
# Usage: npm run build:three

set -euo pipefail

HERE="$(cd "$(dirname "$0")" && pwd)"
ROOT="$HERE/../.."
OUT="$ROOT/carolinelindstrom/assets/js/vendor"

mkdir -p "$OUT"

"$ROOT/node_modules/.bin/esbuild" "$HERE/three-parts.mjs" \
	--bundle \
	--minify \
	--format=esm \
	--target=es2020 \
	--legal-comments=none \
	--outfile="$OUT/three.min.js"

cp "$ROOT/node_modules/three/LICENSE" "$OUT/MIT-three.txt"

VERSION="$(node -p "require('$ROOT/node_modules/three/package.json').version")"
echo "three.js $VERSION → $OUT/three.min.js ($(wc -c < "$OUT/three.min.js" | tr -d ' ') bytes, $(gzip -c "$OUT/three.min.js" | wc -c | tr -d ' ') gzipped)"
