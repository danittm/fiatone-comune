# fiatone-comune — istruzioni per Claude

Parti comuni di Lito (`danittm/lito`) e Traccia (`danittm/traccia`). Regole: `REGOLE_COMUNI.md`. Rispondi in italiano, conciso e diretto.

- Repository **pubblico**: mai segreti, password, chiavi private o dati dei clienti.
- Dopo ogni modifica qui: commit e push, poi in **entrambi** i siti `git pull`, `sh tools/sync-comune.sh`, test (`php tests/api_test.php`), commit e push (il push pubblica i siti). Verifica i siti online.
- Commit, push e sincronizzazione li fai **tu**, senza chiedere all'utente di eseguire comandi: comune → Lito → Traccia, poi verifica dei due siti online. I workflow "Sincronizza fiatone-comune" dei siti sono solo una rete di sicurezza.
- Le decisioni che valgono per entrambi i prodotti vanno nel registro in fondo a `REGOLE_COMUNI.md`, con la data.
