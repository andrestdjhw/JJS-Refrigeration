#!/bin/bash
# Chequeos estáticos del tema para la auditoría pre-lanzamiento. Se corre desde la carpeta del tema.
# Solo lee archivos: no cambia nada.
cd "$(dirname "$0")/../../../.." || exit 1
SRC="--include=*.php --include=*.js --exclude-dir=node_modules --exclude-dir=build --exclude-dir=.git --exclude-dir=.claude"

echo "== TODO pendientes por tipo =="
for t in PENDIENTE CONFIRMAR; do
  echo "-- [$t]: $(grep -rn $SRC "TODO \[$t" . | wc -l | tr -d ' ')"
  grep -rn $SRC "TODO \[$t" . | sed 's/^\.\///' | cut -c1-220
done

echo
echo "== site-data.php: valores vacíos (null / false / array()) =="
grep -nE "=> (null|false|array\(\)),?$" inc/site-data.php

echo
echo "== Claims sin confirmar (null) =="
awk '/claims/,/\)/' inc/site-data.php | grep -nE "=> null" || echo "(ninguno)"

echo
echo "== Copy: palabras prohibidas por el brief =="
grep -rniE $SRC "same-day|\bbest\b|#1([^0-9a-f]|$)|affordable|\bsolutions\b" . | grep -v "828 Marketing Solutions" | grep -viE "^\./(inc/seo|src/scripts)/.*//" | cut -c1-200 || true

echo
echo "== Copy: signos de exclamación en texto visible (revisar a mano; ignora código) =="
grep -rnE --include=*.php --exclude-dir=node_modules --exclude-dir=build "[A-Za-z]!( |<|\"|')" . | grep -v "!=" | grep -v "<!--" | cut -c1-200 || true

echo
echo "== Copy: emojis =="
# grep de macOS no tiene -P: se usa perl.
find . \( -name node_modules -o -name build -o -name .git -o -name .claude \) -prune -o -type f \( -name "*.php" -o -name "*.js" \) -print \
  | xargs perl -CSD -ne 'print "$ARGV:$.: $_" if /[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B50}]/; close ARGV if eof' | cut -c1-200
echo "(fin)"

echo
echo "== Colores rojos en estilos =="
grep -rnE --include=*.css --include=*.php --include=*.js --exclude-dir=node_modules --exclude-dir=build "(text|bg|border)-red-|#(ff0000|e53|dc2626|ef4444)" . | cut -c1-200 || echo "(ninguno)"

echo
echo "== build/ al día =="
newest_src=$( { find src -type f -name "*.js" -newer build/index.js; find src -type f -name "*.css" -newer build/index.css; } | head -5)
if [ -n "$newest_src" ]; then echo "AVISO: archivos de src/ más nuevos que build/index.js (correr npm run build):"; echo "$newest_src"; else echo "OK: build/ es más nuevo que src/"; fi

echo
echo "== Imágenes del tema: peso > 250 KB =="
find assets/images -type f \( -name "*.webp" -o -name "*.jpg" -o -name "*.png" \) -size +250k -exec ls -lh {} \; | awk '{print $5, $9}' || true

echo
echo "== Videos del tema =="
ls -lh assets/videos 2>/dev/null | awk 'NR>1{print $5, $9}'
