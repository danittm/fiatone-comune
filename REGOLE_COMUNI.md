# Regole comuni di Lito, Traccia e del sito Fiatone

Fonte unica di ciò che Lito (`danittm/lito`, https://fiatone.it/lito/), Traccia
(`danittm/traccia`, https://fiatone.it/traccia/) e il sito principale Fiatone
(`danittm/fiatone`, https://fiatone.it/) devono avere uguale. Le sezioni 1-4 riguardano i due prodotti;
la procedura di lavoro, la pubblicazione (5) e "Dove si lavora" (6) valgono per tutti e tre; il sito principale ha la sezione 7.
Repository: https://github.com/danittm/fiatone-comune (pubblico: niente segreti, niente dati dei clienti).
Questo file viene copiato identico nei tre siti da `tools/sync-comune.sh`: modificalo solo qui.

## Regola d'oro

Se cambi qualcosa che rientra in questo elenco, in uno dei due siti, **lo stesso cambiamento va fatto anche nell'altro**,
nella stessa sessione. Se non si può (permessi, tempo), scrivilo tra i prossimi passi di entrambi i progetti.

Ordine di lavoro:
1. modifica qui (`common.css` o questo file) → commit e push su `fiatone-comune`;
2. in Lito, Traccia e Fiatone: `git pull`, `sh tools/sync-comune.sh`, test, commit e push;
3. per ciò che non è un file comune (testi, logiche, codice PHP/JS simile): applica la modifica a mano in entrambi.

Chi lavora con Claude non deve fare nulla a mano: **Claude fa commit, push e sincronizzazione** in tutti e tre
i repository (comune, Lito, Traccia, Fiatone) nella stessa sessione, e verifica i siti online. Se la sessione non può
scrivere in un repository, ci pensa la rete di sicurezza qui sotto entro 15 minuti: verificalo comunque.

Rete di sicurezza automatica, in ciascun sito:
- workflow **"Sincronizza fiatone-comune"** (ogni 15 minuti e su richiesta): se i file comuni sono cambiati li copia,
  fa commit e push (github-actions[bot]) e ripubblica il sito;
- workflow di **pubblicazione**: usa sempre i file comuni più recenti al momento del caricamento e segnala
  con un avviso se la copia nel repository è indietro.

## 1. File identici (sincronizzati in automatico)

| File nel comune | Copia nei siti | Contenuto |
|---|---|---|
| `common.css` | `public/common.css` (non nel sito principale, che ha `CSS=no` in `comune.conf`) | token (colori, font, raggi), topbar e marchio, hero, eyebrow, pulsanti, sezioni, card "come funziona", configuratore (pannello, passi, riepilogo prezzi), consensi, avvisi Sandbox, pagamento, recensioni, FAQ, pagine legali, pagina ordine, footer scuro, banner di Natale |
| `REGOLE_COMUNI.md` | `REGOLE_COMUNI.md` | queste regole |
| `tools/sync-comune.sh`, `tools/check-comune.sh` | stessi percorsi | sincronizzazione e controllo |
| `sync-comune.yml` | `.github/workflows/sync-comune.yml` | sincronizzazione automatica (copiato a mano: i workflow non si aggiornano da soli) |

Ogni pagina pubblica carica `common.css?v=…` e poi lo `style.css` del sito, che contiene **solo** i componenti
propri del prodotto (Lito: foto, ritaglio, LED; Traccia: 3D, GPX, colori, schede). Una regola che serve a entrambi
va spostata in `common.css`.

## 2. Aspetto e comunicazione (da tenere uguali a mano)

- Marchio: quadrato arancione arrotondato + nome in minuscolo + "by fiatone.it" (Lito "l.", Traccia linea del profilo).
- Struttura della home: topbar (Come funziona, prodotto, Domande, pulsante "Crea il tuo/la tua") → hero (eyebrow,
  titolo su due righe con punto finale, testo, prezzo "+ spedizione in Italia", pulsante scuro + pulsante contorno,
  nota modalità pagamento, timbro "STAMPATO/A IN 3D ✳") → banner di Natale → Come funziona (3 card 01-02-03) →
  configuratore → dettagli prodotto (4 card + prezzo) → recensioni → FAQ (+/−) → footer scuro
  (Contatti, Privacy, Condizioni, Fiatone, Versione).
- Titoli di sezione: eyebrow in maiuscoletto + titolo con una parola in `<em>` (arancione).
- Tono: italiano, diretto, seconda persona, frasi brevi; niente promesse o numeri non confermati; niente recensioni inventate.
- Immagini di persone solo con consenso; immagini illustrative dichiarate come tali.
- Banner di Natale: si nasconde da solo dal 27 dicembre; un'eventuale data limite compare solo in live con vendite attive.

## 3. Testi legali (uguali nella sostanza)

- Venditore e titolare: Daniele Salvati, Tivoli (RM), info@fiatone.it; privato occasionale senza partita IVA,
  prezzo finale senza IVA. Il mittente dei pacchi può essere diverso (Traccia spedisce da Cervia).
- Recesso escluso per prodotto personalizzato (art. 59, comma 1, lettera c, Codice del Consumo).
- Danni o difetti: segnalazione entro 14 giorni dalla consegna con codice ordine e foto; reclami: risposta entro 7 giorni lavorativi.
- Pagine `condizioni.html` e `privacy.html` con la stessa struttura numerata; privacy con titolare, dati, destinatari
  (PayPal, corriere, Register.it, email dell'hosting, eventuali servizi del prodotto), conservazione, recensioni,
  diritti, cookie. Data "Ultimo aggiornamento" in fondo.
- Checkout: consenso esplicito a privacy e condizioni.

## 4. Logiche comuni (da tenere uguali a mano)

- Prezzi decisi dal server; spedizione solo Italia; checkout ospite con PayPal.
- Conferma del pagamento idempotente lato server; il sito la ritenta 3 volte (2/4/8 s) e poi mostra
  "Non pagare di nuovo" con il contatto.
- Variabili GitHub: `PAYPAL_ENV` (`sandbox`/`live`), `SALES_ENABLED` (spegne il checkout anche lato server;
  default: Lito `false`, Traccia `true`).
- In Sandbox: avvisi sul sito (hero, riquadro, FAQ, nota) solo in Sandbox; email con oggetto «[PROVA]» e avviso in testa;
  recensioni di prova mai pubblicate.
- Ordine: link privato di monitoraggio (token nell'hash), stati con storico, email di spedizione e richiesta recensione.
- Recensioni: pubblicate solo con consenso e dopo moderazione (solo spam, offese, dati personali).
- Pannello: stesso stile, limite di 8 tentativi ogni 15 minuti per IP, sessione con cookie tecnico.
- Segreti solo nei GitHub Secrets; dati e chiavi fuori da `/www` (`/lito-private`, `/traccia-private`).

## 5. Pubblicazione (uguale)

- Struttura: i file pubblicati stanno in `public/`; tutto il resto (istruzioni, stato, strumenti, test) resta solo su GitHub.
- Workflow: test → controllo file comuni → SFTP su Register.it (porta 2222, ProFTPD mod_sftp), chiave del server fissata:
  `ecdsa-sha2-nistp256 AAAAE2VjZHNhLXNoYTItbmlzdHAyNTYAAAAIbmlzdHAyNTYAAABBBGj4nl1VyTFwbKGtoG5c1dA0i45E0Rz0YsdTiHhObHlXEtlyyD4d68DNMcNFE7W/Krao8zeqRKIeq6vac2OeFus=`
  (SHA256:IEGR6eSSbYY353PGFZtbDaJTKDnIe0tQxA3jABv47xg). Se cambia, il deploy si ferma: verificarla prima di aggiornarla.
- Script esterni (CDN) sempre con `integrity` (SRI) e `crossorigin`.
- Ogni push su `main` pubblica: prima i test, poi commit, push e verifica del sito.
- Stesso server e utente per i tre siti: `fiaton.ftp.tb-hosting.com`, `fiatoneit@fiatoneit`, secret `FTP_PASSWORD` in ciascun repository.
  Cartelle: `/www/` (sito principale), `/www/lito/`, `/www/traccia/`; il workflow si ferma se la cartella non è quella del suo sito.
- Il deploy non cancella dal server i file tolti dal repository e non tocca le cartelle degli altri siti.

## 6. Dove si lavora

- Ogni sito ha le sue istruzioni (`CLAUDE.md`/`AGENTS.md`) e il suo file di stato (`STATO.md` per Traccia e Fiatone,
  `STATO_PROGETTO.md` per Lito): lì vanno le decisioni sul singolo sito.
- A inizio lavoro: leggere il file di stato, `git pull --ff-only`, `sh tools/check-comune.sh`. A fine lavoro: aggiornare il file di stato
  (Stato e Prossimi passi) e committarlo col codice.
- Le decisioni che valgono per più siti vanno qui, con la data, e poi sincronizzate.

## 7. Sito principale fiatone.it

- Landing per gli organizzatori di gare (agenzia fotografica Fiatone) + `foto/` (reindirizzamento del QR alla galleria).
  Grafica propria (stile Apple), non usa `common.css`.
- Footer con link a Lito e Traccia facoltativo; marchio e colori: arancione `#FF5A1F`, nero `#0B0B0C`, chiaro `#F5F5F7`.
- Tono verso gli organizzatori: italiano, "voi" rivolto all'associazione, parla l'agenzia ("noi"), emozionale/sportivo;
  parole vietate: gratis, vendita, incassi, guadagno, anticipo (controllate dai test). Niente numeri né promesse non confermati.

## Registro delle decisioni comuni

- 02/12/2026 — Creato `fiatone-comune`; Traccia allineata a Lito (grafica, testi, legale, checkout, Sandbox, deploy SFTP).
- 02/12/2026 — Commit, push e sincronizzazione li fa Claude; nei siti sincronizzazione automatica ogni 15 minuti e alla pubblicazione.
- 02/12/2026 — Il sito principale `danittm/fiatone` entra nel sistema comune: stessa procedura, `public/`, test, SFTP con chiave fissata,
  `STATO.md`, sincronizzazione delle regole; niente `common.css` (`comune.conf` con `CSS=no`).
