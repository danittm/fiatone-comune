# fiatone-comune

Parti condivise di **Lito** (https://fiatone.it/lito/), **Traccia** (https://fiatone.it/traccia/) e del sito principale **Fiatone** (https://fiatone.it/, solo regole e procedura: niente `common.css`).
Regole complete: [`REGOLE_COMUNI.md`](REGOLE_COMUNI.md).

- `common.css`: grafica di base comune (le pagine dei siti la caricano prima del proprio `style.css`).
- `famiglia.css`: barra «famiglia» in cima ai tre siti (link agli altri siti) con l'interruttore del link a Lito; va anche nel sito principale.
- `tools/sync-comune.sh`: da eseguire nella radice di un sito per copiare i file comuni (un sito con `CSS=no` in `comune.conf` non riceve `common.css`).
- `tools/check-comune.sh`: usato dai workflow dei siti per segnalare copie non allineate.
- `REGIA.md`: quadro dei tre progetti, lavori aperti e registro dei cambiamenti trasversali (usato dalla skill `regia-fiatone`; non viene copiato nei siti).
- `sync-comune.yml`: workflow da copiare in `.github/workflows/` dei siti; allinea i file comuni (programmato ogni 15 minuti, in pratica circa 2 volte al giorno), fa commit, push e ripubblica.

Come si cambia una parte comune: modifica qui → push → in ciascun sito (Lito, Traccia, Fiatone) `sh tools/sync-comune.sh` → test → push.
Repository pubblico: non metterci segreti né dati dei clienti.
