# fiatone-comune — istruzioni per Claude

Parti comuni di Lito (`danittm/lito`), Traccia (`danittm/traccia`) e del sito principale Fiatone (`danittm/fiatone`, senza `common.css`). Regole: `REGOLE_COMUNI.md`. Rispondi in italiano, conciso e diretto.

- Repository **pubblico**: mai segreti, password, chiavi private o dati dei clienti.
- Dopo ogni modifica qui: commit e push, poi in **tutti** i siti `git pull`, `sh tools/sync-comune.sh`, test (Lito/Traccia `php tests/api_test.php`, Fiatone `sh tests/site_test.sh`), commit e push (il push pubblica i siti). Verifica i siti online.
- Commit, push e sincronizzazione li fai **tu**, senza chiedere all'utente di eseguire comandi: comune → Lito → Traccia → Fiatone, poi verifica dei siti online. Gli script devono restare compatibili con tutti i siti. I workflow "Sincronizza fiatone-comune" dei siti sono solo una rete di sicurezza.
- Le decisioni che valgono per entrambi i prodotti vanno nel registro in fondo a `REGOLE_COMUNI.md`, con la data.
- Ogni cambiamento che tocca più progetti, o che un altro progetto deve sapere, va anche in `REGIA.md` (registro e lavori aperti).
