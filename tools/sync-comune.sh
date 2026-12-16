#!/bin/sh
# Copia i file comuni di fiatone-comune in questo sito (Lito, Traccia o il sito principale Fiatone) e aggiorna il ?v= di common.css e famiglia.css.
# A tutti copia visite.js (contatore visite); ai siti con il pannello (public/admin) anche _admin_gate.php (link segreto e schede),
# _admin_comune.php (Andamento e visite) e _visite.php (contatore lato server).
# Un sito senza common.css (il sito principale) lo dichiara con la riga CSS=no nel file comune.conf alla radice.
# Uso, dalla radice del repository del sito:
#   sh tools/sync-comune.sh            # scarica da GitHub (repository pubblico)
#   sh tools/sync-comune.sh ../fiatone-comune   # usa una copia locale del repository comune
set -eu
SRC="${1:-}"
RAW="https://raw.githubusercontent.com/danittm/fiatone-comune/main"
CSS=yes
[ -f comune.conf ] && grep -q '^CSS=no' comune.conf && CSS=no
FILES="REGOLE_COMUNI.md:REGOLE_COMUNI.md famiglia.css:public/famiglia.css tools/sync-comune.sh:tools/sync-comune.sh tools/check-comune.sh:tools/check-comune.sh headers.php:public/_headers.php visite.js:public/visite.js"
[ "$CSS" = yes ] && FILES="common.css:public/common.css $FILES"
# link segreto del pannello: solo nei siti che hanno il pannello (Lito e Traccia)
[ -d public/admin ] && FILES="$FILES admin_gate.php:public/_admin_gate.php admin_comune.php:public/_admin_comune.php visite.php:public/_visite.php"
for pair in $FILES; do
  from="${pair%%:*}"; to="${pair#*:}"
  mkdir -p "$(dirname "$to")"
  if [ -n "$SRC" ]; then cp "$SRC/$from" "$to.tmp"; else curl -fsSL -H "Cache-Control: no-cache" "$RAW/$from?t=$(date +%s)" -o "$to.tmp"; fi
  mv "$to.tmp" "$to"
done
hash8() { if command -v sha1sum >/dev/null; then sha1sum "$1" | cut -c1-8; else shasum "$1" | cut -c1-8; fi; }
bump() { # $1 = nome del file css, $2 = versione
  for f in $(grep -rl "$1?v=" public --include=*.html --include=*.php 2>/dev/null); do
    sed -i.bak "s/$1?v=[A-Za-z0-9.]*/$1?v=$2/g" "$f" && rm -f "$f.bak"
  done
}
FV=$(hash8 public/famiglia.css); bump famiglia.css "$FV"
if [ "$CSS" = no ]; then echo "File comuni aggiornati (famiglia.css v=$FV, sito senza common.css). Controlla, poi commit e push."; exit 0; fi
V=$(hash8 public/common.css); bump common.css "$V"
echo "File comuni aggiornati (common.css v=$V, famiglia.css v=$FV). Controlla, poi commit e push."
