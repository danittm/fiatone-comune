#!/bin/sh
# Copia i file comuni di fiatone-comune in questo sito (Lito, Traccia o il sito principale Fiatone) e aggiorna il ?v= di common.css.
# Un sito senza common.css (il sito principale) lo dichiara con la riga CSS=no nel file comune.conf alla radice.
# Uso, dalla radice del repository del sito:
#   sh tools/sync-comune.sh            # scarica da GitHub (repository pubblico)
#   sh tools/sync-comune.sh ../fiatone-comune   # usa una copia locale del repository comune
set -eu
SRC="${1:-}"
RAW="https://raw.githubusercontent.com/danittm/fiatone-comune/main"
CSS=yes
[ -f comune.conf ] && grep -q '^CSS=no' comune.conf && CSS=no
FILES="REGOLE_COMUNI.md:REGOLE_COMUNI.md tools/sync-comune.sh:tools/sync-comune.sh tools/check-comune.sh:tools/check-comune.sh headers.php:public/_headers.php"
[ "$CSS" = yes ] && FILES="common.css:public/common.css $FILES"
for pair in $FILES; do
  from="${pair%%:*}"; to="${pair#*:}"
  mkdir -p "$(dirname "$to")"
  if [ -n "$SRC" ]; then cp "$SRC/$from" "$to.tmp"; else curl -fsSL -H "Cache-Control: no-cache" "$RAW/$from?t=$(date +%s)" -o "$to.tmp"; fi
  mv "$to.tmp" "$to"
done
if [ "$CSS" = no ]; then echo "File comuni aggiornati (sito senza common.css). Controlla, poi commit e push."; exit 0; fi
if command -v sha1sum >/dev/null; then V=$(sha1sum public/common.css | cut -c1-8); else V=$(shasum public/common.css | cut -c1-8); fi
for f in $(grep -rl 'common.css?v=' public --include=*.html --include=*.php 2>/dev/null); do
  sed -i.bak "s/common\.css?v=[A-Za-z0-9.]*/common.css?v=$V/g" "$f" && rm -f "$f.bak"
done
echo "File comuni aggiornati (common.css v=$V). Controlla, poi commit e push."
