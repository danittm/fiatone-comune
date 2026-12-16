/* Contatore visite (fonte: danittm/fiatone-comune/visite.js; copia identica in public/visite.js dei siti).
   Nessun cookie, nessun dato salvato sul dispositivo: manda solo pagina e provenienza
   (?ref=, utm_source o ?codice= del link, altrimenti il sito o la sezione di fiatone.it da cui arrivi).
   Uso: <script src="visite.js" data-p="home" defer></script>; fiatone.it aggiunge data-site e data-api. */
(() => {
  try {
    const me = document.currentScript;
    // il titolare non si conta: la chiave la scrive il pannello di Lito o di Traccia (stesso dominio)
    if (!me || !me.dataset.p || localStorage.getItem("fiatone-non-contare") || navigator.webdriver) return;
    const q = new URLSearchParams(location.search);
    let s = q.get("ref") || q.get("utm_source") || q.get("codice") || ""; // codice: link dei codici sconto di Traccia
    if (!s && document.referrer) {
      const r = new URL(document.referrer), sec = u => u.pathname.split("/")[1] || "";
      if (r.hostname !== location.hostname) s = r.hostname;
      else if (sec(r) !== sec(location) && !/\.\w+$/.test(sec(r))) s = sec(r) || "fiatone.it"; // da un altro sito della famiglia
    }
    fetch(me.dataset.api || new URL("api/visit.php", me.src).href, { method: "POST", keepalive: true,
      headers: { "Content-Type": "application/json" }, body: JSON.stringify({ p: me.dataset.p, s, site: me.dataset.site || "" }) }).catch(() => {});
  } catch (e) {}
})();
