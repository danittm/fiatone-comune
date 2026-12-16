#!/bin/sh
# Controlla che i file comuni di questo sito siano identici a quelli di fiatone-comune.
# Usato dal workflow di pubblicazione: se fallisce, esegui `sh tools/sync-comune.sh`, controlla e ripubblica.
set -eu
RAW="https://raw.githubusercontent.com/danittm/fiatone-comune/main"
bad=0
CSS=yes
[ -f comune.conf ] && grep -q '^CSS=no' comune.conf && CSS=no
PAIRS="REGOLE_COMUNI.md:REGOLE_COMUNI.md famiglia.css:public/famiglia.css headers.php:public/_headers.php visite.js:public/visite.js"
[ "$CSS" = yes ] && PAIRS="common.css:public/common.css $PAIRS"
[ -d public/admin ] && PAIRS="$PAIRS admin_gate.php:public/_admin_gate.php admin_comune.php:public/_admin_comune.php visite.php:public/_visite.php"
for pair in $PAIRS; do
  from="${pair%%:*}"; to="${pair#*:}"
  if ! curl -fsSL -H "Cache-Control: no-cache" "$RAW/$from?t=$(date +%s)" | cmp -s - "$to"; then
    echo "::error::$to non è allineato a fiatone-comune/$from. Esegui: sh tools/sync-comune.sh"
    bad=1
  fi
done
if ! grep -rqE "require[^;]*_headers\.php" public; then echo "::error::nessuna pagina include _headers.php"; bad=1; fi
if [ -d public/admin ] && ! grep -rqE "admin_gate_(page|api)" public/admin; then echo "::error::il pannello non usa il link segreto (_admin_gate.php)"; bad=1; fi
if [ "$CSS" = yes ] && ! grep -rq 'common.css?v=' public; then echo "::error::nessuna pagina carica common.css"; bad=1; fi
[ "$bad" = 0 ] && echo "File comuni allineati a fiatone-comune."
exit "$bad"
