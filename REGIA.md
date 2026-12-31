# Regia dei progetti Fiatone

Quadro unico di **Fiatone**, **Lito** e **Traccia** per la regia (skill `regia-fiatone`, vedi `REGOLE_COMUNI.md` sez. 9).
Qui ci sono la mappa, i lavori aperti in sintesi e il registro dei cambiamenti che toccano più progetti.
Lo stato dettagliato di ciascun progetto resta nel suo file di stato: questo file rimanda a quelli e non li ripete.
Repository pubblico: niente segreti, password o dati dei clienti.

## Mappa

| | Fiatone | Lito | Traccia | Comune |
|---|---|---|---|---|
| Cos'è | agenzia fotografica: landing per organizzatori di gare + `foto/` (QR verso la galleria) | litofanie fotografiche a colori stampate in 3D | medagliere 3D con la traccia della gara (GPX) | regole, `common.css`, script condivisi |
| Sito | https://fiatone.it/ | https://fiatone.it/lito/ | https://tracciarun.it/ (file e pannello su https://fiatone.it/traccia/) | — |
| Repository | `danittm/fiatone` (privato) | `danittm/lito` (privato) | `danittm/traccia` (privato) | `danittm/fiatone-comune` (pubblico) |
| Cartella sul Mac | `~/Fiatone` | `~/Fiatone/lito` | `~/Fiatone/traccia` | `~/Fiatone/fiatone-comune` |
| Istruzioni | `CLAUDE.md` | `AGENTS.md` (+ `CLAUDE.md`) | `CLAUDE.md` | `CLAUDE.md` |
| Stato | `STATO.md` | `STATO_PROGETTO.md` (+ `COLLAUDI.md`) | `STATO.md` | registro in `REGOLE_COMUNI.md` |
| Test | `sh tests/site_test.sh` | `php tests/api_test.php` | `php tests/api_test.php` | — |
| Project claude.ai | "Regia Fiatone" (unico) | idem | idem | idem |
| Fase | online, foto vere da sostituire | prototipo, solo Sandbox, vendite spente | in vendita, PayPal Live dal 07/12/2026 | — |

Parole che indicano il progetto:
- **Fiatone**: organizzatori, gare (come cliente dell'agenzia), foto delle gare, galleria, QR, Fotop, Pixieset, landing, proposta, agenzia.
- **Lito**: litofania, foto da retroilluminare, LED, pannelli, ritaglio, Make My Lithophane, MakerWorld, cornice.
- **Traccia**: medagliere, GPX, percorso, profilo altimetrico, Strava/Garmin, STL, barretta, medaglie, lettera A5.
- **Comune** (o tutti e tre): marchio, logo, colori, font, `common.css`, testi legali, privacy, condizioni, checkout, PayPal, deploy, Register.it, SFTP.
- Se una richiesta è ambigua, la regia chiede a quale progetto si riferisce prima di toccare file.

## Lavori aperti (sintesi, dettagli nei file di stato; aggiornata il 23/12/2026)

- **Traccia, gestione articoli, carrello e Cresta (25/12/2026)**: Daniele prova la copia dal pannello e decide se attivarla; prima servono i suoi ok ai testi delle condizioni. Dettagli in `traccia/STATO.md`.
- **Traccia, «Tappa» il portachiavi (30/12/2026)**: nome scelto da Daniele; nuovo articolo in bozza (2.38.0), solo nella copia di prova; 4,90 € con Traccia o Cresta, stampato all'ordine. Stampa di prova ok (31/12/2026), testi approvati. Aperto: gli anelli, poi Daniele la attiva. Pensato anche come gadget per le gare. Dettagli in `traccia/STATO.md`.
- **Pubblicazione (tutti)**: SFTP disabilitato da Register.it dal 21/12/2026. Lito e Fiatone non si possono pubblicare finché
  non torna; Traccia usa una procedura provvisoria (dettagli in `traccia/STATO.md`). Al ritorno: SFTP in tutti e tre, poi
  togliere la nota da `REGOLE_COMUNI.md` sez. 5. Fino ad allora evitare modifiche ai file comuni che vanno online.
- **tracciarun.it (22/12/2026)**, da fare quando si può pubblicare: link verso Traccia su fiatone.it e barra famiglia di Lito;
  esempio dei link in `admin_comune.php` (ancora `fiatone.it/traccia/?ref=`); contatore visite: esclusione del titolare e
  indirizzo dei visitatori dietro Cloudflare a posto in Traccia (2.8.7, 2.8.12).
- **Email di Traccia (23/12/2026)**: al ritorno di SFTP mettere `MAIL_FROM` = ordini@tracciarun.it nel deploy di Traccia (quello vecchio scriveva info@fiatone.it).
- **Pannello (23/12/2026)**, da fare quando torna SFTP: portare in `admin_comune.php` la nuova «Da dove arrivano» di Traccia 2.8.13, così vale anche per Lito.

- **Fiatone**: sostituire le foto del sito con 6-8 foto vere di gare podistiche (oggi ciclismo, nuoto, equitazione);
  togliere dal server i file non più usati; ripulire il CSS non usato. Prima gara coperta registrata: Vignola, 05/12/2026
  (fuori dai test). Vecchi secret FTP già tolti il 02/12/2026. Daniele: vedere dal telefono il banner verso Traccia
  (in fondo alla pagina «v. 11/12»), ora a scomparsa, e la barra famiglia in cima. Daniele: frase sul contatore visite
  nell'informativa privacy (documento Google) di fiatone.it (16/12/2026).
- **Lito**: prototipo, solo Sandbox, vendite spente. Il live non va attivato finché i bloccanti non sono chiusi:
  - **Scheduler**: il cron di GitHub parte solo ~2 volte al giorno; dal 09/12/2026 la manutenzione ordini parte anche
    dalle visite (max ogni 30 minuti), heartbeat per il live a 26 ore. Verificato online il 09/12/2026 (pannello: «Ultima manutenzione» riuscita).
  - **Collaudi aperti** (`COLLAUDI.md`): confronto del ritaglio con la foto caricata a MakerWorld; promemoria dello
    scheduler (ritardo consegna, copie esterne); verifica della cancellazione a 90 giorni dalla chiusura (ordine Sandbox
    con data arretrata, oppure LI-261202-WSBY a inizio marzo 2027); eliminazione manuale delle copie esterne
    (email, dispositivi, MakerWorld).
  - **Conservazione dati**: foto e file a 90 giorni dalla chiusura, dati del cliente anonimi a 26 mesi, come Traccia
    (`410c838`, 04/12/2026); privacy riallineata a Traccia il 09/12/2026. Da verificare con la prima cancellazione reale;
    restano da verificare condizioni e trasferimenti verso MakerWorld.
  - Dopo i bloccanti: versioni dell'ordine come in Traccia (rimandato il 03/12/2026).
- **Traccia**: in vendita con PayPal Live dal 07/12/2026 (ordine vero di collaudo riuscito). Aperti: link tracking dei
  corrieri alla prima spedizione; prova 3D su smartphone vero e GPX reali Strava/Garmin; pulizia facoltativa di ordini e
  recensioni di prova; pulizia annuale della copia su Drive (entro dicembre 2027). Facoltativo: banner di Natale più festivo.
  **Regalo senza GPX**: acceso dal 09/12/2026 (`GIFTS_ENABLED=true`, `0853c57`); testi legali pubblicati senza verifica
  di un legale (scelta di Daniele). Restano a Daniele: 1 regalo vero da 39,80 € rimborsato (per ultimo); domanda al
  commercialista su incassi e IVA dei regali (non bloccante, più avanti). Chiavi PayPal Sandbox rigenerate (11/12/2026). Il checkout dei pagamenti è stato riordinato (`paypal_capture_verified` + `finalize_order`): da controllare al
  primo ordine vero.
- **Design (12/12/2026)**: racconto allo scorrimento online in Lito e Traccia, Fiatone ritoccato. Da guardare da Daniele su iPhone e Mac (anche con «Riduci movimento»); dal cloud fiatone.it non è raggiungibile.
- **Comune**: testo della rete di sicurezza corretto l'11/12/2026 (il workflow parte circa 2 volte al giorno, resta una riserva).
  Artefatto «Project status» (https://claude.ai/artifact/NGzULBRHv1S2iKzV7mpxKT) ripubblicato con lo stato dell'11/12/2026.
  Project claude.ai: dall'11/12/2026 il Project di riferimento è «Regia Fiatone» (al posto di «Fiatone · Lito · Traccia»).
  Daniele chiude i Project vecchi («Fiatone · Lito · Traccia», `01a226d2…` e `01a23552…`).

## Idee future

Le idee e le implementazioni da valutare più avanti stanno nella sezione **"Idee future"** del file di stato di ogni progetto
(Fiatone `STATO.md`, Lito `STATO_PROGETTO.md`, Traccia `STATO.md`), una riga per idea con data, stato (da valutare,
rimandata, scartata) e note. Qui solo le idee che toccano più progetti:
- Link tra i tre siti: barra «famiglia» dall'11/12/2026; il link a Lito si accende al live (regola «INTERRUTTORE LITO» in `famiglia.css`).
- 09/12/2026 — Regalo senza GPX anche in Lito (buono prepagato, la foto la carica chi lo riceve) — da valutare dopo il live di Lito
  e dopo la prova del regalo in Traccia. Nota in "Idee future" di `lito/STATO_PROGETTO.md`.
- 16/12/2026 — Google Analytics nei tre siti — rimandata (serve l'account di Daniele e il consenso ai cookie; c'è il contatore senza cookie).
- 07/12/2026 — Rimborsi PayPal visibili nel pannello, email di annullamento al cliente, modulo di contatto per assistenza e informazioni (Traccia e Lito) — da valutare. Dettagli in "Idee future" di `traccia/STATO.md`.

## Controllo di coerenza (a ogni cambiamento)

Prima di chiudere un lavoro su un progetto, la regia si chiede se lo stesso cambiamento serve negli altri:
1. Marchio e grafica (sez. 2 e 8): icona, logo, colori, font, intestazione, footer.
2. Testi legali e privacy (sez. 3): Lito e Traccia uguali nella sostanza.
3. Checkout, Sandbox, email, recensioni, pannello (sez. 4).
4. Pubblicazione, test, segreti (sez. 5).
5. Tono di voce: prodotti in seconda persona; Fiatone verso gli organizzatori con il "voi" e le parole vietate (sez. 7).
Se serve, applica il cambiamento a tutti i progetti coinvolti nella stessa sessione; se non si può, lo scrive tra i
prossimi passi di ciascuno e in "Lavori aperti" qui sopra.

## Registro dei cambiamenti trasversali

Dal più recente. Una riga per cambiamento, con i progetti toccati e i commit.
- 26/12/2026 — **Pannelli allineati: Lito 0.9.0 e Traccia 2.24.1**: menu compatto e riquadri richiudibili (uno aperto alla volta) nel comune, `admin_comune.php`. In Lito anche tappe e «Prossima azione» nella scheda ordine. Le prossime migliorie al pannello di Traccia si portano anche in Lito.
- 25/12/2026 — **Traccia 2.21.1 attiva**: carrello e gestione articoli online dalle 16:59, attivati da Daniele; Cresta spenta fino alla prova di stampa (28/12). Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.19.0 e 2.20.0**: avviso del tempo sbagliato secondo distanza e salita (anche sito pubblico); nella copia di prova il profilo delle gare si può distendere su medagliere e Cresta. Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.16.0 e 2.17.0, copia di prova**: icona del carrello, niente pulsanti sovrapposti, proposte abbinate nel carrello e fino al pagamento. Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.15.0, copia di prova**: vetrina unica (Traccia, Cresta, coppie) con anteprime che si aprono; i codici con spedizione gratuita non tolgono la spedizione già compresa nel prezzo. Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.13.0 e 2.14.0, copia di prova**: codice sconto sempre visibile, offerta di prova di Natale (−10%, 25/12–06/01), mattonelle medagliere + Cresta, Cresta pronta a prezzo più basso di quella personalizzata. Non attivo per i clienti. Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.12.0: carrello e Cresta (porta pettorali) nella copia di prova** (commit 19cf271): più pezzi con una spedizione sola, Cresta abbinata al medagliere. Non attivo per i clienti. Lito: nessuna modifica.
- 25/12/2026 — **Traccia 2.11.0: gestione articoli nel pannello** (commit 6d9abb0): cosa mostrare, prezzi, offerte e copia di prova del sito, non ancora attiva per i clienti. Lito: nessuna modifica; se servirà anche lì, il modello è `traccia/public/api/_negozio.php`.
- 24/12/2026 — **Traccia 2.10.5**: le pagine aperte su fiatone.it/traccia passano a tracciarun.it (pannello escluso). I link a fiatone.it/traccia ancora presenti in Fiatone e Lito quindi funzionano; si cambiano quando torna SFTP.
- 24/12/2026 — **Traccia 2.10.4: prezzi con la spedizione compresa** (scelta di Daniele): pulsanti, idee e barra mostrano 39,80 / 44,80 / 49,80 €; voci separate solo nel riepilogo, importi invariati. Lito resta «+ spedizione in Italia» (`REGOLE_COMUNI.md` sez. 2) finché non riprende il lavoro: valutare allora la stessa scelta. Con la 2.10.3 corretti codici sconto, omaggi e inserto. Commit Traccia 0f7cbf5, 1878420.
- 24/12/2026 — **Traccia 2.10.0: sito nuovo principale** (scelta di Daniele): percorso a passi, gare in elenco senza GPX, regali nel nuovo percorso, testi legali e guida nuovi; via il marchio Fiatone dalle pagine. La home di prima resta nel pannello (Impostazioni → Versione del sito). Pannello, casella degli ordini e Instagram ancora con il nome Fiatone. Regole comuni sez. 2 e 8. Lito e Fiatone: niente da fare per ora, prenderanno le migliorie più avanti.
- 23/12/2026 — **Traccia 2.8.14**: contatto pubblico info@tracciarun.it in testi, pagine legali, email e PDF. Lito e Fiatone restano su info@fiatone.it. Ricezione verificata; gli ordini arrivano ancora a info@fiatone.it. (Traccia `60ae057`; regole comuni sez. 3)
- 23/12/2026 — **Traccia 2.8.13**: «Da dove arrivano» ridisegnata nel pannello, per ora solo in Traccia (file comuni fermi senza SFTP). (Traccia `7356abb`)
- 23/12/2026 — **Traccia 2.8.12**: dietro Cloudflare l'hosting passa già l'indirizzo vero dei visitatori (verificato dal vivo); tolto il codice della 2.8.8. Vale anche per `visite.php` del comune: nessuna modifica.
- 23/12/2026 — **Cronologia di fiatone-comune riscritta** dal commit del 19/12 in poi (scelta di Daniele): corretto l'autore di un commit, file identici. Le copie locali vanno riallineate a `origin/main` (niente merge con la vecchia cronologia).
- 23/12/2026 — **Traccia 2.8.9**: colori (Rosa acceso non disponibile, Giallo ufficiale Bambu). Solo Traccia.
- 23/12/2026 — **Traccia 2.8.7 e 2.8.8**: condizioni (codici con spedizione gratuita), privacy (Cloudflare), visite del titolare escluse, indirizzo vero dei visitatori dietro Cloudflare. Lito e Fiatone non passano da Cloudflare: niente da fare. (Traccia `e8ebb8e`, `11e10f2`)
- 23/12/2026 — **Riallineamento dopo i lavori con Muse** (19-22/12): stato, regole e istruzioni aggiornati; nessuna modifica ai siti. (comune, Lito, Traccia, Fiatone: solo documenti)
- 22/12/2026 — **Traccia su tracciarun.it** (2.8.5, 2.8.6, decisione di Daniele): Cloudflare davanti all'hosting; link, QR e testi con il nuovo indirizzo, pannello su fiatone.it. (Traccia `8683b10`, `618b440`)
- 22/12/2026 — **Codici sconto con spedizione gratuita e bozza condivisa dei regali** (2.8.4). Solo Traccia. (Traccia `feab581`)
- 21/12/2026 — **SFTP disabilitato da Register.it**: pubblicazione provvisoria per Traccia, Lito e Fiatone fermi alla versione online. (Traccia `66e17c3`)
- 20-21/12/2026 — **Traccia 2.7.12-2.8.3**: guida passo passo con PDF, pannello «Oggi» a flusso, documenti del pacco, piano di produzione. Solo Traccia: il pannello di Lito resta sul modello precedente, da valutare dopo i bloccanti.
- 19/12/2026 — **Visite: provenienze ordinabili anche dal più recente.** Lito 0.8.4, Traccia 2.7.11. (comune `096020e`, Lito `9d3af7d`, Traccia `7cf7bc5`)
- 17/12/2026 — Visite: provenienze accorpate (Instagram, Facebook, anonime…) e gruppi «prefisso-nome» per gli influencer (`iginflu`), in `admin_comune.php`. Lito 0.8.3, Traccia 2.7.9; Fiatone si vede nel pannello di Traccia. (comune `097b47d`, Lito `121790d`, Traccia `d5e1aad`)
- 16/12/2026 — **Selezione multipla nel pannello ordini** (richiesta di Daniele): caselle nell'elenco, «Annulla» e «Archivia» in blocco, scheda «Archiviati» con «Togli dall'archivio» (`AdminBulk` in `admin_comune.php`, azione `bulk` in entrambi i siti, REGOLE_COMUNI sez. 4). Annullare non tocca PayPal né manda email, come l'annullamento singolo. Lito 0.8.2, Traccia 2.7.3. (commit qui sotto)
- 16/12/2026 — **Link dei codici sconto più corti** (scelta di Daniele): `visite.js` conta come provenienza anche `?codice=` (dopo `ref` e `utm_source`), così il link degli influencer è solo `traccia/?codice=X`; i vecchi link con `&ref=` restano validi. Lito e Fiatone: solo copia di `visite.js`, nessun effetto. (Traccia 2.7.2)
- 16/12/2026 — **Collaborazioni Traccia** (2.7.0, scelte di Daniele): riquadro in home fino al 5/1/2027, `collabora.html`, codici sconto con commissione, omaggi = regali da 0 €, recensioni «ricevuto in omaggio», privacy sez. 10. Solo Traccia: Lito non ha collaborazioni (privacy uguale nella sostanza, la sezione esiste solo dove c'è il modulo). I link dei codici usano `?ref=` perché `visite.js` del comune legge solo quello. (Traccia, commit qui sotto)
- 16/12/2026 — **Contatore visite in tutti e tre i siti** (scelta di Daniele): `visite.js` e `visite.php` nel comune, «Visite al sito» in `admin_comune.php`, REGOLE_COMUNI sez. 1 e 4. Lito 0.8.0 (privacy sez. 9), Traccia 2.6.1 (riceve anche fiatone.it), Fiatone `v. 16/12` (home e QR). Resta: frase nell'informativa Google di fiatone.it (Daniele). (comune `de60f5e`, Lito `75c94ca`, Traccia `0936de1`, Fiatone `cb429a1`)
- 16/12/2026 — **Contatore visite senza cookie in Traccia** (2.6.0): totali giornalieri, visitatori riconosciuti solo per il giorno, provenienze con `?ref=`, scheda «Andamento» → «Visite al sito»; privacy aggiornata. Esteso a Lito e Fiatone lo stesso giorno (riga sopra). (Traccia `36bd1de`)
- 12/12/2026 — Nuovo design allo scorrimento (strada B, scelta di Daniele): racconto dopo l'hero in Traccia («dal percorso al muro») e Lito («la luce»), comparsa `.rv` delle sezioni, banner di Natale dopo la scena; Fiatone: scena iniziale al «voi», riquadro Traccia in basso (resta: è il prodotto da spingere). Bozze: Traccia https://claude.ai/artifact/3EBMSQr2Nu3m9dcxF2H6yQ, Lito https://claude.ai/artifact/PPWinwSJBd2dyRUNSoxtJR. (comune `e5d8236`, Lito `20d760e`, Traccia `a4f18a9`, Fiatone `08b5d56`)
- 11/12/2026 — **Pannelli coerenti + Andamento**: admin di Lito rifatto sul modello di Traccia (elenco + scheda ordine);
  in entrambi miniature e icone di stato nell'elenco e scheda «Andamento» con grafici (`admin_comune.php` nel comune →
  `public/_admin_comune.php`, sincronizzato da `sync-comune.sh`). Traccia: nuova API `admin/api.php?a=img` (anteprima). Lito 0.6.0, Traccia 2.4.0.
- 11/12/2026 — **Pannello unico Lito + Traccia**: schede «Lito | Traccia» in cima ai due pannelli (`admin_tabs()` in
  `admin_gate.php` del comune), Lito blu e Traccia arancione; password, link segreto e sessioni restano separati. Lito 0.5.1, Traccia 2.3.1.
- 11/12/2026 — **Pannello nascosto da un link segreto** (`admin_gate.php` nel comune → `public/_admin_gate.php`): senza il
  cookie del link pannello e API rispondono 404; email di avviso a ogni accesso riuscito. Versioni: Lito 0.5.0, Traccia 2.3.0.
  `ADMIN_KEY` messa da Daniele nei due siti e verificato online lo stesso giorno. (comune, Lito, Traccia)
- 11/12/2026 — **Barra «famiglia»** con i link tra i tre siti (`famiglia.css` nel comune, copiata anche nel sito principale da
  `sync-comune.sh`); link a Lito nascosto finché Lito è in Sandbox (interruttore unico in `famiglia.css`). Banner verso Traccia su
  fiatone.it: sparisce dopo 8 secondi e non ricompare per 7 giorni. Versioni: Lito 0.4.0, Traccia 2.2.0, Fiatone `v. 11/12`.
  (comune, Lito, Traccia, Fiatone)
- 11/12/2026 — **Mittente dei pacchi**: Lito spedisce da Cervia come Traccia (se cambia per Traccia cambia anche per Lito);
  testi legali con Tivoli (RM), residenza di Daniele. Decisione di Daniele. (comune, Lito)
- 11/12/2026 — **Verifica di coerenza dei tre siti**: testo della rete di sicurezza allineato alla realtà (~2 avvii al giorno)
  in `REGOLE_COMUNI.md`, README e istruzioni dei siti; copia su Drive solo Traccia (sez. 3); condizioni di Lito con la data
  «Ultimo aggiornamento» come Traccia (Lito 0.3.1); voci superate tolte da `STATO.md` di Traccia e Fiatone. (comune, Lito, Traccia, Fiatone)
- 11/12/2026 — **Versione nel footer** (regola sez. 5): a ogni modifica online si aumenta in tutti e tre i siti. Allineate
  le versioni ferme: Lito 0.2.0 → 0.3.0, Traccia 2.0.2 → 2.1.0; Fiatone già aggiornata (`v. 10/12b`). Istruzioni dei siti aggiornate. (comune, Lito, Traccia, Fiatone)
- 11/12/2026 — **Project «Regia Fiatone»**: diventa il Project claude.ai di riferimento al posto di «Fiatone · Lito · Traccia»;
  aggiornati `REGIA.md`, `CLAUDE.md` e `STATO.md` di Fiatone e Traccia (Lito non lo nominava). (comune, Traccia, Fiatone)
- 11/12/2026 — **Riordino della regia**: un solo Project claude.ai per i tre progetti; autore dei commit unico (`REGOLE_COMUNI.md`
  sez. 5); documenti superati corretti in Lito e Traccia; lavori in sospeso riportati nei file di stato. (comune, Lito, Traccia, Fiatone)
- 10/12/2026 — **Banner verso Traccia sulla home di fiatone.it** (Fiatone, rimanda a Traccia; `c1ac0fc`): riquadro fisso in basso
  "Cerchi Traccia? … Anche da regalare. Vai a Traccia →", chiudibile, nascosto sul modulo di contatto, più link nel footer.
  Eccezione voluta alla regola "il sito parla solo agli organizzatori". Se cambia il nome o l'indirizzo di Traccia, aggiornare anche lì.
- 09/12/2026 — **Regalo Traccia pronto da accendere**: prova Sandbox riuscita, condizioni sez. 7 e privacy con le parti del regalo
  (recesso 14 giorni finché non è usato). Condizioni e privacy di Traccia ora hanno una parte in più rispetto a Lito, che non
  vende regali. (Traccia)
- 09/12/2026 — **Regalo senza GPX in Traccia, spento** (`cdd27d3` riordino del checkout, `779a682` backend, `66de176` sito e
  pannello): nuovo flusso di checkout (pagamento senza spedizione, link personale, riscatto che crea un ordine normale),
  variabile `GIFTS_ENABLED` nel deploy, pagina `regalo.html`. Testi legali di Traccia avranno una sezione in più rispetto a
  Lito (bozza non pubblicata, da far verificare). Lito: non applicato, idea da valutare. (Traccia; comune e Lito solo note)

- 09/12/2026 — **Manutenzione dalle visite** (regola sez. 4): Lito e Traccia la avviano da negozio, pagamenti e pannello;
  il pannello di entrambi mostra «Ultima manutenzione». Fiatone: non applicabile. (comune, Lito, Traccia, Fiatone solo sync)
- 09/12/2026 — **Scheduler di Lito**: il cron GitHub parte ~2 volte al giorno; la manutenzione ordini ora parte anche
  dalle visite (negozio, pagamenti, pannello, max ogni 30 minuti), heartbeat per il live da 2 a 26 ore. Traccia fa già
  la conservazione dalle visite. (Lito; nota per comune)
- 09/12/2026 — **Riallineamento**: privacy di Lito con la stessa struttura di Traccia (conservazione separata, pagamenti
  non conclusi a 7 giorni, link di monitoraggio); `actions/checkout@v5` anche nel deploy di Lito; registro riordinato. (Lito, comune)
- 04/12/2026 — **Conservazione in Lito** (regola sez. 3): `public/api/_retention.php` anonimizza i dati del cliente a 26 mesi dalla chiusura, come Traccia; privacy Lito con i tempi; test in `tests/api_test.php`. Lito `410c838`.
- 03/12/2026 — **Modalità scura su iPhone**: pulsante «Crea il tuo regalo» leggibile (testo scuro fisso in `common.css`); ✳ come testo e non emoji in Lito e Traccia. (comune, Lito, Traccia)
- 03/12/2026 — **Focus e recensioni**: `common.css` con focus arancione anche su `[tabindex]`; Lito nasconde la sezione recensioni finché non ce ne sono di approvate, come Traccia. (comune, Lito, Traccia)
- 03/12/2026 — **Accessibilità e leggibilità**: Traccia (`da18e68`) con recensioni nascoste se vuote, ruoli ARIA su schede e 3D, alt distinti, pulsanti colore a 44 px; comune (`common.css`) con etichetta «STAMPATO IN 3D» a 12 px e nota del banner a 13 px. (comune, Traccia)
- 03/12/2026 — **Immagini ritoccate con AI** (Traccia a1dd30f, 9e251fb): foto vere del medagliere ritoccate con Gemini/Nano
  Banana, testi e date verificati contro l'originale, scene ricostruite con la nota «Immagine illustrativa» come in Lito; schema
  dei Dettagli e 3D ricalcati sul prodotto vero. Stessa regola per le future immagini di Lito e Fiatone. (Traccia; nota per tutti)
- 03/12/2026 — **Conservazione dei dati** (regola sez. 3): in Traccia STL e anteprime eliminati 90 giorni dopo la chiusura,
  dati del cliente anonimi a 26 mesi, privacy aggiornata; Lito da adeguare con i testi legali, prima del live. (comune 0e0514a,
  Traccia 5a71cbb, Lito d93fb1f)
- 03/12/2026 — **Colori PLA**: tabella Bambu Lab PLA Basic come riferimento in `COLORI_PLA.md` (sez. 10); in Traccia
  scelta rapida dei colori Bambu nel pannello. Lito: stesso riferimento per i PLA. Fiatone: non applicabile. (comune, Traccia)
- 03/12/2026 — **Idee future**: sezione nel file di stato di ogni progetto (regola in `REGOLE_COMUNI.md` sez. 9);
  spostate lì le voci "facoltativo"/"futuro" di Traccia e "da valutare dopo i bloccanti" di Lito. (comune, Lito, Traccia, Fiatone)
- 03/12/2026 — **Colori disponibili** gestibili dalle Impostazioni del pannello di Traccia (`1af6514`). Lito: non applicabile. (Traccia)
- 03/12/2026 — **Registro dell'ordine** nei pannelli: tappe con spunta e cronologia completa (stati, email con esito,
  versioni o nuove foto, Drive); orario di conferma dei pagamenti in sospeso. Email ai cambi di stato invariate
  (solo Spedito e Consegnato). Fiatone: nessun pannello. (Traccia `37e79e3`, Lito, comune)
- 03/12/2026 — **Versioni dell'ordine** nel pannello di Traccia (console di modifica, codici con lettera, ricarica da
  leggimi.txt; `aed6c6d`) e stampa piatta tolta (`12a73d8`). Fiatone: non applicabile. Lito: solo la parte dati
  cliente e storico sarebbe utile, rimandata a dopo i bloccanti. (Traccia; Lito e comune solo note)
- 02/12/2026 — **Password FTP** cambiata dall'utente e salvata nell'Environment `produzione` (solo `main`) dei tre
  repository; pubblicazioni verificate. lftp con `cmd:fail-exit`. (comune, Lito, Traccia, Fiatone)
- 02/12/2026 — **Deploy**: job `deploy` con `environment: produzione` nei tre siti, per limitare i secret a `main`.
  (comune, Lito, Traccia, Fiatone)
- 02/12/2026 — **Header di sicurezza** comuni in `headers.php` (copia `public/_headers.php`), inclusi da `index.php`,
  pannello, pagine PHP e API; il controllo dei file comuni verifica che siano inclusi. (comune, Lito, Traccia, Fiatone)
- 02/12/2026 — **Audit regia**: Mac e GitHub allineati; `sync-comune.yml` nuovo (`git add -A`) in Lito e Traccia;
  spedizione di Traccia uniformata a Lito (9,90 €); `.gitignore` nel comune; tolti dal Mac `Fiatone-ssl/` (non usata)
  e `lito/Claude outputs/`. (comune, Lito, Traccia)
- 02/12/2026 — **Cartelle**: `~/lito-private` (dati locali di Lito) spostata in `~/Fiatone/lito-private`, accanto a
  `traccia-private/`; esclusa dal `.gitignore` di Fiatone. (Fiatone `eebd2b5`, comune)
- 02/12/2026 — **Cartelle**: Lito spostato da `~/Litofanie` a `~/Fiatone/lito`, come Traccia (repository e remoto
  `danittm/lito` invariati; `lito/` già escluso dal `.gitignore` di Fiatone). (comune)
- 02/12/2026 — **Regia**: nasce questo file e la skill `regia-fiatone`. (comune)
- 02/12/2026 — **Marchio comune**: logo e icone di Lito e Traccia nella linea di Fiatone (Archivo Black, `#FF5A1F`,
  iniziale + simbolo su quadrato nero); favicon e icona nell'intestazione; nome in Archivo Black nei siti; nuovo logotipo
  nella lettera PDF di Traccia; regole CSS del marchio spostate in `common.css` v2. (Lito `fdc219a` `d3951e9`,
  Traccia `54badbc` `15e9252`, comune)
- 02/12/2026 — Il sito principale Fiatone entra nel sistema comune. (Fiatone, comune)
- 02/12/2026 — Traccia allineata a Lito: grafica, testi, legale, checkout, Sandbox, deploy SFTP. (Lito, Traccia, comune)
