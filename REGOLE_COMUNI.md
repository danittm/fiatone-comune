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
scrivere in un repository, ci pensa la rete di sicurezza qui sotto, di solito entro qualche ora: verificalo comunque.

Rete di sicurezza automatica, in ciascun sito:
- workflow **"Sincronizza fiatone-comune"** (programmato ogni 15 minuti, ma GitHub in pratica lo avvia circa 2 volte
  al giorno; si può avviare anche a mano): se i file comuni sono cambiati li copia, fa commit e push
  (github-actions[bot]) e ripubblica il sito;
- workflow di **pubblicazione**: usa sempre i file comuni più recenti al momento del caricamento e segnala
  con un avviso se la copia nel repository è indietro.

## 1. File identici (sincronizzati in automatico)

| File nel comune | Copia nei siti | Contenuto |
|---|---|---|
| `common.css` | `public/common.css` (non nel sito principale, che ha `CSS=no` in `comune.conf`) | token (colori, font, raggi), topbar e marchio, hero, eyebrow, pulsanti, sezioni, card "come funziona", configuratore (pannello, passi, riepilogo prezzi), consensi, avvisi Sandbox, pagamento, recensioni, FAQ, pagine legali, pagina ordine, footer scuro, banner di Natale |
| `REGOLE_COMUNI.md` | `REGOLE_COMUNI.md` | queste regole |
| `famiglia.css` | `public/famiglia.css` (tutti e tre i siti, anche il principale) | barra «famiglia» in cima alla home: link agli altri due siti e interruttore del link a Lito (sezione 2) |
| `admin_gate.php` | `public/_admin_gate.php` (solo Lito e Traccia, i siti con `public/admin`) | link segreto del pannello e schede «Lito \| Traccia» (sezione 4) |
| `admin_comune.php` | `public/_admin_comune.php` (solo Lito e Traccia) | parti comuni del pannello: scheda «Andamento» (grafici), miniature, righe compatte e selezione multipla dell'elenco, menu (`admin_menu()`) e riquadri richiudibili (`AdminPanel`), incluse da `admin/index.php`, `admin.js.php` e `admin.css.php` (sezione 4). Dopo ogni modifica aumentare il `?v=` di `admin.js.php` e `admin.css.php` in `public/admin/index.php` di Lito e Traccia: il browser li tiene in memoria per un anno |
| `visite.js` | `public/visite.js` (tutti e tre i siti) | contatore visite lato pagina: manda pagina e provenienza (sezione 4) |
| `visite.php` | `public/_visite.php` (solo Lito e Traccia) | contatore visite lato server: totali del giorno, nessun dato personale salvato (sezione 4) |
| `headers.php` | `public/_headers.php` | header di sicurezza (HSTS, nosniff, X-Frame-Options, Referrer-Policy, CSP minima, Permissions-Policy) |
| `tools/sync-comune.sh`, `tools/check-comune.sh` | stessi percorsi | sincronizzazione e controllo |
| `sync-comune.yml` | `.github/workflows/sync-comune.yml` | sincronizzazione automatica (copiato a mano: i workflow non si aggiornano da soli) |

Ogni pagina pubblica carica `common.css?v=…` e poi lo `style.css` del sito, che contiene **solo** i componenti
propri del prodotto (Lito: foto, ritaglio, LED; Traccia: 3D, GPX, colori, schede). Una regola che serve a entrambi
va spostata in `common.css`.

## 2. Aspetto e comunicazione (da tenere uguali a mano)

- Marchio: icona + nome in Archivo Black; "by fiatone.it" solo per Lito, Traccia non lo usa più dal 24/12/2026: regole complete nella sezione 8.
- Struttura della home: topbar (Come funziona, prodotto, Domande, pulsante "Crea il tuo/la tua") → hero (eyebrow,
  titolo su due righe con punto finale, testo, prezzo "+ spedizione in Italia", pulsante scuro + pulsante contorno,
  nota modalità pagamento, timbro "STAMPATO/A IN 3D ✳") → racconto allo scorrimento → banner di Natale → Come funziona (3 card 01-02-03) →
  configuratore → dettagli prodotto (4 card + prezzo) → recensioni → FAQ (+/−) → footer scuro
  (Contatti, Privacy, Condizioni, Fiatone, Versione).
- Titoli di sezione: eyebrow in maiuscoletto + titolo con una parola in `<em>` (arancione).
- Tono: italiano, diretto, seconda persona, frasi brevi; niente promesse o numeri non confermati; niente recensioni inventate.
- Immagini di persone solo con consenso; immagini illustrative dichiarate come tali.
- Barra «famiglia» (Lito e Fiatone; tolta da Traccia il 24/12/2026, `famiglia.css`): striscia nera sottile (34 px) in cima alla home, sopra l'intestazione,
  con Fiatone · Traccia · Lito; la voce del sito corrente è bianca (`aria-current="page"`). Scorre via con la pagina
  (in fiatone.it la barra di navigazione fissa scende di 34 px solo in cima). Il markup è uguale nei tre siti (commento in testa
  a `famiglia.css`). **Interruttore Lito**: finché Lito è in Sandbox il suo link è nascosto negli altri siti da una regola di
  `famiglia.css`; per accenderlo si cancella quella regola, poi commit, push e sincronizzazione.
- Racconto allo scorrimento (dal 12/12/2026): dopo l'hero una sola scena fissa (`.story` in `common.css`, `racconto.js` del sito)
  che racconta il prodotto in cinque tempi mentre si scorre (Traccia: linea del GPX → forma → nome e tempo → medaglia → muro;
  Lito: foto → ritaglio → spenta → accesa → pezzo unico). Regole: si animano solo opacità e trasformazioni (più il tratto della
  linea); i calcoli girano solo mentre la scena è visibile; con «Riduci movimento» o senza JavaScript niente scena fissa,
  testi in colonna e oggetto finito; nota «illustrativa» sotto la scena. Le altre sezioni compaiono con `.rv` (solo CSS, dove
  supportato). Il configuratore, i pulsanti e i moduli non si animano mai. Fonti: Apple HIG «Motion», Chrome for Developers
  «Scrollytelling», web.dev «Animation and motion».
- Banner di Natale: si nasconde da solo dal 27 dicembre; un'eventuale data limite compare solo in live con vendite attive.

## 3. Testi legali (uguali nella sostanza)

- Venditore e titolare: Daniele Salvati, Tivoli (RM); privato occasionale senza partita IVA, prezzo finale senza IVA.
  Contatto pubblico: Traccia info@tracciarun.it (dal 23/12/2026), Lito e Fiatone info@fiatone.it. Dentro un sito se ne usa uno solo. Il mittente dei pacchi è diverso: Lito e Traccia spediscono da Cervia (RA),
  dove Daniele lavora; se cambia per Traccia cambia anche per Lito.
- Recesso escluso per prodotto personalizzato (art. 59, comma 1, lettera c, Codice del Consumo).
- Danni o difetti: segnalazione entro 14 giorni dalla consegna con codice ordine e foto; reclami: risposta entro 7 giorni lavorativi.
- Pagine `condizioni.html` e `privacy.html` con la stessa struttura numerata; privacy con titolare, dati, destinatari
  (PayPal, corriere, Register.it, email dell'hosting, eventuali servizi del prodotto), conservazione, recensioni,
  diritti, cookie. Data "Ultimo aggiornamento" in fondo.
- Checkout: consenso esplicito a privacy e condizioni.
- Conservazione: i dati del cliente (nome, email, telefono, indirizzo, note, nome sul prodotto) diventano anonimi
  26 mesi dopo la chiusura dell'ordine (consegna o annullamento; 2 anni di garanzia legale + margine), in automatico;
  restano codice, date, importi e dati non personali. I file di produzione hanno tempi propri del prodotto
  (foto e STL: 90 giorni dopo la chiusura, uguale per tutti i prodotti). Copia su Drive (solo Traccia; Lito non la fa): stessi tempi,
  pulizia manuale almeno una volta l'anno. La privacy scrive i tempi in chiaro.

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
- Pannello nascosto dal link segreto (`_admin_gate.php`): con il secret `ADMIN_KEY` (almeno 24 tra lettere e numeri,
  diversa per sito) pagina, file e API del pannello rispondono «404 Not Found» a chi non ha il cookie `admin_chiave`.
  Il cookie si ottiene aprendo una volta per dispositivo `…/admin/?chiave=<ADMIN_KEY>` (solo https): dura un anno, la
  chiave sparisce dalla barra degli indirizzi, cambiare `ADMIN_KEY` invalida link e cookie. Senza `ADMIN_KEY` il pannello
  si apre con la sola password. Pagina, `admin.js.php` e `admin.css.php` sono file PHP (nessun file statico in `admin/`).
  A ogni accesso riuscito parte un'email di avviso a `ORDER_TO` con data, indirizzo e browser.
- Pannello unico: in cima ai pannelli di Lito e Traccia le schede «Lito | Traccia» (`admin_tabs()` in `_admin_gate.php`);
  un clic apre il pannello dell'altro sito. Colori per sito: Lito blu `#1f6feb`, Traccia arancione `#ff5b14` (accenti,
  pulsanti, sfondo). Password, link segreto, sessione ed email di accesso restano separati per sito.
- Pannelli uguali (dall'11/12/2026 il modello è quello di Traccia): elenco ordini con filtri, ricerca, CSV e miniatura
  (foto di Lito, anteprima del medagliere di Traccia), icona dello stato; scheda dell'ordine a due colonne (registro,
  avanzamento con «Segna come», email, note | file e pacco, prodotto, cliente e pagamento); menu Ordini, Andamento,
  Recensioni, Impostazioni (Traccia anche Regali). «Andamento» (`admin_comune.php`): ordini, incassi, ultimi 30 giorni,
  da evadere, grafici per settimana o mese e per stato; esclusi pagamenti in sospeso e annullati, ordini di prova a scelta.
- Selezione multipla nell'elenco ordini (dal 16/12/2026, `AdminBulk` in `admin_comune.php`, azione `bulk` delle API):
  caselle davanti agli ordini, «Seleziona tutti», «Annulla» (con conferma; niente email al cliente, niente rimborso:
  si fa da PayPal; consegnati e già annullati saltati) e «Archivia» (solo consegnati o annullati). Gli archiviati stanno
  solo nella scheda «Archiviati», con «Togli dall'archivio»; archiviare non cambia stato, conservazione né Andamento.
- Contatore visite (dal 16/12/2026, `visite.js` + `visite.php`): senza cookie e senza dati sul dispositivo, quindi senza banner
  di consenso. Si salvano solo i totali del giorno (pagine viste, visitatori diversi, pagine, provenienze da `?ref=`,
  `utm_source`, `?codice=` (codici sconto) o sito di arrivo); il visitatore si riconosce solo per la giornata con un'impronta di IP + browser e un sale
  del giorno, cancellati il giorno dopo. Esclusi robot e i browser da cui si è aperto un pannello (`localStorage`
  «fiatone-non-contare», scritto da `admin_comune.php`). Nel pannello le provenienze uguali si accorpano (instagram/instagram.com/ig → Instagram, anonime insieme) e le fonti «prefisso-nome» (`?ref=iginflu-sara`) si raggruppano con il totale. Numeri in «Andamento» → «Visite al sito»; fiatone.it manda le sue
  visite all'API di Traccia (`site=fiatone`) e si vedono nel pannello di Traccia. Privacy (sez. 9 di Lito e Traccia, informativa
  di fiatone.it) con lo stesso testo nella sostanza. Google Analytics no: servirebbero account e banner dei cookie.
- Pannello compatto e uguale nei due siti: voci principali uguali su computer (in alto) e telefono (barra bassa), con le pagine del
  gruppo in una seconda riga; in ogni pagina i riquadri partono chiusi con un riassunto accanto al titolo e aprendone uno si chiudono
  gli altri. Si fa da sé: ogni `.card` con un `<h2>` come primo figlio (attributi `data-s`, `data-open`, `data-keep`, `data-k`).
- Pannello: nella scheda dell'ordine un registro con tappe spuntate (ricevuto, pagamento, stati fino a consegnato) e
  cronologia completa (stati, email con esito, modifiche o nuove foto). Email al cliente solo a Spedito e Consegnato.
- Manutenzione automatica (pagamenti incerti, email da ritentare, conservazione dei dati): parte dalle visite
  (negozio, pagamenti, pannello), dopo aver inviato la risposta, e non dipende solo dal cron di GitHub, che in pratica
  parte circa 2 volte al giorno. Dopo un errore riprova al massimo ogni 30 minuti. Il pannello mostra «Ultima
  manutenzione: data e ora, riuscita/non riuscita», in rosso se è fallita o troppo vecchia. Fiatone: non applicabile.
- Segreti solo nei GitHub Secrets; dati e chiavi fuori da `/www` (`/lito-private`, `/traccia-private`).

## 5. Pubblicazione (uguale)

- Struttura: i file pubblicati stanno in `public/`; tutto il resto (istruzioni, stato, strumenti, test) resta solo su GitHub.
- Workflow: test → controllo file comuni → SFTP su Register.it (porta 2222, ProFTPD mod_sftp), chiave del server fissata:
  `ecdsa-sha2-nistp256 AAAAE2VjZHNhLXNoYTItbmlzdHAyNTYAAAAIbmlzdHAyNTYAAABBBGj4nl1VyTFwbKGtoG5c1dA0i45E0Rz0YsdTiHhObHlXEtlyyD4d68DNMcNFE7W/Krao8zeqRKIeq6vac2OeFus=`
  (SHA256:IEGR6eSSbYY353PGFZtbDaJTKDnIe0tQxA3jABv47xg). Se cambia, il deploy si ferma: verificarla prima di aggiornarla.
- **Temporaneo dal 21/12/2026**: Register.it ha disabilitato SFTP sull'hosting comune ai tre siti (riattivazione chiesta
  all'assistenza). Finché non torna: Lito e Fiatone non si pubblicano (stesso server e utente), Traccia usa una procedura
  provvisoria descritta nel suo `STATO.md`. I commit di soli documenti portano `[skip ci]` nel messaggio, per non avviare
  pubblicazioni inutili. Quando SFTP torna, tutti e tre usano di nuovo la procedura qui sopra e questa nota si toglie.
- Script esterni (CDN) sempre con `integrity` (SRI) e `crossorigin`.
- Header di sicurezza: ogni sito include `_headers.php` nelle pagine servite da PHP: `public/index.php` (legge
  `index.html`), pannello `admin/index.php`, pagine `.php` e `api/_lib.php`. nginx ignora `.htaccess`: le pagine `.html`
  aperte direttamente non hanno header; HSTS vale comunque per tutto fiatone.it dalla prima visita.
- Ogni push su `main` pubblica: prima i test, poi commit, push e verifica del sito.
- Numero di versione nel footer: a ogni modifica di ciò che va online (`public/`) di un sito, si aumenta e si aggiorna
  nel footer di quel sito, nello stesso commit. Fiatone: `v. gg/mm` + lettera se nello stesso giorno (`v. 10/12b`);
  Lito e Traccia: `Versione X.Y.Z` in `public/index.html` (Z per correzioni, Y per novità, X per cambi grandi).
  Le modifiche solo a documenti, test o strumenti non cambiano la versione.
- Autore dei commit, in tutti i repository e da qualunque strumento: `danittm <352024926+danittm@users.noreply.github.com>`
  (es. `git -c user.name=danittm -c user.email=352024926+danittm@users.noreply.github.com commit`). Con un altro autore
  si rischia di perdere i workflow pianificati di GitHub.
- Il job `deploy` usa l'Environment GitHub `produzione` (solo branch `main`): `FTP_PASSWORD` e gli altri secret
  del deploy stanno lì, non tra i secret del repository. Password FTP lunga, casuale, diversa da quella del pannello Register.it.
- Stesso server e utente per i tre siti: `fiaton.ftp.tb-hosting.com`, `fiatoneit@fiatoneit`, secret `FTP_PASSWORD` nell'Environment `produzione` di ciascun repository.
  Cartelle: `/www/` (sito principale), `/www/lito/`, `/www/traccia/`; il workflow si ferma se la cartella non è quella del suo sito.
- lftp parte con `set cmd:fail-exit yes`: un errore di caricamento ferma il workflow (prima un `rm -f` finale poteva nasconderlo).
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
- Barra «famiglia» in cima (sezione 2); il banner verso Traccia compare solo alle prime visite e sparisce da solo.
- Footer con link a Lito e Traccia facoltativo; marchio e colori: arancione `#FF5A1F`, nero `#0B0B0C`, chiaro `#F5F5F7`.
- Tono verso gli organizzatori: italiano, "voi" rivolto all'associazione, parla l'agenzia ("noi"), emozionale/sportivo;
  parole vietate: gratis, vendita, incassi, guadagno, anticipo (controllate dai test). Niente numeri né promesse non confermati.

## 8. Marchio comune (Fiatone, Lito, Traccia)

Un solo sistema per i tre marchi: Fiatone è il marchio madre, Lito è un prodotto "by fiatone.it". Traccia dal 24/12/2026 è un marchio a sé: solo "traccia", senza "by fiatone.it" né link a Fiatone (decisione di Daniele).
- Carattere: **Archivo Black** (font OFL) per nomi e iniziali; Archivo 500 per "by fiatone.it".
- Colori: arancione `#FF5A1F` (solo per i simboli del logo), nero `#0B0B0C`, grigio `#5F6670` per "by fiatone.it"
  (`#A9AFB8` su fondo scuro). L'arancione più scuro dei siti (`--accent` in `common.css`) resta per pulsanti e testi:
  serve al contrasto, non fa parte del logo.
- Logotipo: nome + simbolo arancione a destra, come "fiatone" + tre linee. Fiatone "fiatone" (minuscolo), Lito "Lito",
  Traccia "traccia". Sotto, "by fiatone.it" (non nel logo Fiatone).
- Icona: quadrato nero con angoli arrotondati (raggio 22%), iniziale bianca in Archivo Black + simbolo arancione a destra.
  Simboli: Fiatone tre linee di velocità; Traccia linea altimetrica; Lito mosaico di luce 3×3 (quadratini a intensità diverse).
  Lito usa la "L" maiuscola, un po' più piccola delle altre iniziali perché è larga.
- File: `logo/` di ciascun repository (logotipo colore/bianco/nero in SVG, PNG e PDF, simbolo, icona 512, avatar social 1080).
  Lito e Traccia si rigenerano con `logo/genera_loghi.py`. In Traccia `logo/` resta solo sul Mac (escluso da git in locale).
- Nei siti: `favicon.svg`, `favicon.ico`, `apple-touch-icon.png`, `img/<sito>-icona.svg` nell'intestazione, font in `public/fonts/`.
  Le regole CSS del marchio stanno in `common.css`. La lettera PDF di Traccia disegna il logotipo da codice (`api/_pdf.php`).
- Un cambiamento al marchio di un sito si riflette negli altri due nella stessa sessione.

## 9. Regia dei tre progetti

- Le richieste dell'utente passano dalla **regia** (skill `regia-fiatone`), che riconosce il progetto (Fiatone, Lito, Traccia,
  comune), lavora nel repository giusto con le sue istruzioni e controlla la coerenza con gli altri due.
- Il quadro dei tre progetti, i lavori aperti e il registro dei cambiamenti trasversali stanno in `REGIA.md`, in questo repository
  (non viene copiato nei siti). Va aggiornato a ogni cambiamento che tocca più di un progetto o che un altro progetto deve sapere.
- Le idee e le implementazioni future di ogni sito stanno nella sezione **"Idee future"** del suo file di stato: una riga per idea
  con data, stato (da valutare, rimandata, scartata) e note. Un'idea nuova che non si fa subito va lì, non nei prossimi passi;
  quando si decide di farla passa nei prossimi passi. Le idee che toccano più progetti si citano anche in `REGIA.md`.

## 10. Colori dei filamenti

- Per le stampe in PLA i nomi e i codici dei colori si prendono dalla tabella Bambu Lab PLA Basic in `COLORI_PLA.md`
  (in questo repository, non copiato nei siti). Nome italiano verso il cliente, nome della bobina tra parentesi dove serve al laboratorio.

## Registro delle decisioni comuni

- 02/12/2026 — Creato `fiatone-comune`; Traccia allineata a Lito (grafica, testi, legale, checkout, Sandbox, deploy SFTP).
- 02/12/2026 — Commit, push e sincronizzazione li fa Claude; nei siti sincronizzazione automatica ogni 15 minuti e alla pubblicazione.
- 02/12/2026 — Il sito principale `danittm/fiatone` entra nel sistema comune: stessa procedura, `public/`, test, SFTP con chiave fissata,
  `STATO.md`, sincronizzazione delle regole; niente `common.css` (`comune.conf` con `CSS=no`).
- 02/12/2026 — Marchio comune (sezione 8): Archivo Black, arancione `#FF5A1F`, icone con iniziale + simbolo su quadrato nero
  per Lito e Traccia, regole CSS del marchio in `common.css` (v2), font in `public/fonts/`.
- 02/12/2026 — Nasce la regia dei tre progetti (sezione 9): skill `regia-fiatone` e registro `REGIA.md` in questo repository.
- 02/12/2026 — Header di sicurezza comuni (`headers.php` → `public/_headers.php`), inclusi da `index.php`, pannello, pagine PHP e API;
  spedizione uguale nei due prodotti: 9,90 €.
- 02/12/2026 — Secret del deploy nell'Environment GitHub `produzione`, limitato a `main`, nei tre siti; password FTP da ruotare.
- 03/12/2026 — Sezione "Idee future" nel file di stato di ogni sito (sezione 9).
- 03/12/2026 — Colori PLA: riferimento Bambu Lab PLA Basic in `COLORI_PLA.md` (sezione 10).
- 03/12/2026 — Conservazione dei dati (sezione 3): dati del cliente anonimi a 26 mesi dalla chiusura; file a 90 giorni dalla chiusura
  per tutti i prodotti; Drive ripulito a mano ogni anno. Applicato in Traccia e Lito (04/12/2026).
- 03/12/2026 — Leggibilità: etichetta «STAMPATO/A IN 3D» a 12 px (era 10) e nota del banner di Natale a 13 px (era 12), in `common.css`; Lito e Traccia sincronizzati.
- 03/12/2026 — Focus da tastiera arancione anche sugli elementi con `tabindex` (es. anteprima 3D di Traccia), in `common.css`. Recensioni: in Lito e Traccia la sezione resta nascosta finché non ci sono recensioni approvate.
- 03/12/2026 — Pulsante chiaro del banner di Natale con testo scuro fisso (in modalità scura era bianco su bianco); simbolo ✳ sempre come testo (`&#xFE0E;`), non come emoji verde su iPhone.
- 09/12/2026 — Sezione 5 corretta: `FTP_PASSWORD` sta nell'Environment `produzione` di ciascun repository, non tra i secret del repository (password già ruotata il 02/12/2026).
- 09/12/2026 — Manutenzione dalle visite e riga «Ultima manutenzione» nel pannello (sezione 4), in Lito e Traccia. Il cron di GitHub non basta: parte circa 2 volte al giorno.
- 11/12/2026 — Autore dei commit unico in tutti i repository: l'email noreply di danittm (sezione 5).
- 11/12/2026 — Numero di versione nel footer aumentato a ogni modifica online, in tutti e tre i siti (sezione 5). Decisione di Daniele.
- 11/12/2026 — Rete di sicurezza descritta com'è davvero: il workflow "Sincronizza fiatone-comune" è programmato ogni 15 minuti ma
  GitHub lo avvia circa 2 volte al giorno; resta solo una riserva, perché la sincronizzazione la fa Claude e la pubblicazione usa
  sempre i file comuni aggiornati. Copia su Drive (sezione 3) solo per Traccia.
- 11/12/2026 — Lito spedisce da Cervia come Traccia; nei testi legali resta Tivoli (RM), residenza di Daniele (sezione 3). Decisione di Daniele.
- 11/12/2026 — Barra «famiglia» con i link tra i tre siti (`famiglia.css`, copiata anche nel sito principale); link a Lito nascosto finché Lito è in Sandbox, con un solo interruttore in `famiglia.css`. Decisione di Daniele.
- 11/12/2026 — Link segreto del pannello (`admin_gate.php`, sezione 4) e email di avviso a ogni accesso, in Lito e Traccia. Decisione di Daniele.
- 11/12/2026 — Pannello unico: schede «Lito | Traccia» in cima ai due pannelli e un colore per sito (sezione 4); accessi separati. Decisione di Daniele.
- 11/12/2026 — Pannelli uguali sul modello di Traccia, miniature e icone di stato nell'elenco, scheda «Andamento» con grafici comune (`admin_comune.php`, sezione 4). Decisione di Daniele.
- 12/12/2026 — Racconto allo scorrimento dopo l'hero in Lito e Traccia (sezione 2: struttura della home e regole del movimento), banner di Natale spostato dopo la scena; base CSS `.story` e comparsa `.rv` in `common.css`. Fiatone: testi della scena iniziale al «voi» e riquadro Traccia in basso. Decisione di Daniele (strada B).
- 16/12/2026 — Contatore visite senza cookie in tutti e tre i siti (sezioni 1 e 4), numeri nell'«Andamento» dei pannelli; fiatone.it nel pannello di Traccia. Google Analytics rimandato. Decisione di Daniele.
- 22/12/2026 — Indirizzo pubblico di Traccia: `tracciarun.it` (testi visibili `www.tracciarun.it`), servito da Cloudflare; i file restano in `/www/traccia/` e il pannello su `fiatone.it/traccia/admin/`. Decisione di Daniele. Lito e Fiatone restano su fiatone.it.
- 23/12/2026 — Contatto pubblico di Traccia: info@tracciarun.it (sezione 3). Lito e Fiatone restano su info@fiatone.it. Decisione di Daniele.
- 24/12/2026 — Traccia si stacca dal marchio Fiatone: sulle sue pagine niente più "by fiatone.it", barra «famiglia» e link a Fiatone; email e PayPal firmano «Traccia» (sezioni 2 e 8). Nuova home di Traccia (`public/nuovo/`), con quella di prima sempre disponibile dal pannello. Per ora si lavora solo su Traccia: Lito e Fiatone restano come sono e prenderanno le migliorie più avanti. Decisioni di Daniele.
- 26/12/2026 — Pannelli di Lito e Traccia con lo stesso menu e gli stessi riquadri richiudibili, nel codice comune (sezione 4). Daniele vuole il pannello di Lito sempre allineato a quello di Traccia, anche se Lito per ora è in secondo piano.
