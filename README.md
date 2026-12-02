# fiatone-comune

Parti condivise di **Lito** (https://fiatone.it/lito/) e **Traccia** (https://fiatone.it/traccia/).
Regole complete: [`REGOLE_COMUNI.md`](REGOLE_COMUNI.md).

- `common.css`: grafica di base comune (le pagine dei siti la caricano prima del proprio `style.css`).
- `tools/sync-comune.sh`: da eseguire nella radice di Lito o Traccia per copiare i file comuni.
- `tools/check-comune.sh`: usato dai workflow dei siti per segnalare copie non allineate.
- `sync-comune.yml`: workflow da copiare in `.github/workflows/` dei siti; allinea i file comuni ogni 15 minuti, fa commit, push e ripubblica.

Come si cambia una parte comune: modifica qui → push → in ciascun sito `sh tools/sync-comune.sh` → test → push.
Repository pubblico: non metterci segreti né dati dei clienti.
