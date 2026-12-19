<?php
// Parti comuni dei pannelli di Lito e Traccia (fonte: danittm/fiatone-comune/admin_comune.php).
// Copia identica in public/_admin_comune.php dei siti con pannello: non modificarla lì.
// admin.js.php e admin.css.php del pannello (protetti dal link segreto) la includono con admin_common_js() e
// admin_common_css(). Aperto da solo, questo file non stampa nulla.

/** Scheda «Andamento»: riquadri con i numeri e grafici a barre di ordini, incassi e stati; sotto, le visite. */
function admin_common_js(): string {
    return <<<'JS'
/* Andamento (comune a Lito e Traccia): window.AdminCharts.render(elemento, ordini, stati)
   ordini: [{created, amount, status, test, pending}]; gli ordini di prova si escludono con l'interruttore. */
window.AdminCharts = (() => {
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const euro = n => (+n || 0).toLocaleString("it-IT", {style:"currency", currency:"EUR", maximumFractionDigits:n >= 1000 ? 0 : 2});
  const day = d => new Date(d.getFullYear(), d.getMonth(), d.getDate());
  const monday = d => { const x = day(d); x.setDate(x.getDate() - (x.getDay() + 6) % 7); return x; };
  const short = d => d.toLocaleDateString("it-IT", {day:"numeric", month:"short"});
  const monthName = d => d.toLocaleDateString("it-IT", {month:"short", year:"2-digit"});
  function buckets(orders, unit, n) {
    const now = new Date(), out = [];
    for (let i = n - 1; i >= 0; i--) {
      let from, to, label, title;
      if (unit === "week") { from = monday(now); from.setDate(from.getDate() - 7 * i); to = new Date(from); to.setDate(to.getDate() + 7); label = short(from); title = "Settimana dal " + from.toLocaleDateString("it-IT"); }
      else { from = new Date(now.getFullYear(), now.getMonth() - i, 1); to = new Date(now.getFullYear(), now.getMonth() - i + 1, 1); label = monthName(from); title = from.toLocaleDateString("it-IT", {month:"long", year:"numeric"}); }
      const hit = orders.filter(o => { const t = new Date(o.created); return t >= from && t < to; });
      out.push({label, title, count:hit.length, amount:hit.reduce((s, o) => s + (+o.amount || 0), 0)});
    }
    return out;
  }
  // barre verticali: una sola serie, un solo colore (accento del sito), valore nel suggerimento e in tabella
  function bars(data, key, fmt, caption) {
    const max = Math.max(1, ...data.map(d => d[key]));
    const best = data.reduce((b, d) => d[key] > b[key] ? d : b, data[0]);
    return `<figure class="ch"><figcaption>${esc(caption)}</figcaption>
      <div class="ch-plot" role="img" aria-label="${esc(caption)}">${data.map(d => `<div class="ch-col" tabindex="0" data-tip="${esc(d.title + ": " + fmt(d[key]))}">
        ${d === best && d[key] ? `<span class="ch-val" style="bottom:calc(${(d[key] / max * 100).toFixed(1)}% + 2px)">${esc(fmt(d[key]))}</span>` : ""}<i style="height:${(d[key] / max * 100).toFixed(1)}%"></i><span class="ch-lab">${esc(d.label)}</span></div>`).join("")}</div>
      <details class="ch-table"><summary>Vedi i numeri</summary><table>${data.map(d => `<tr><td>${esc(d.title)}</td><td>${esc(fmt(d[key]))}</td></tr>`).join("")}</table></details></figure>`;
  }
  // barre orizzontali per stato, con etichetta e numero sempre visibili
  function states(orders, S) {
    const rows = Object.keys(S).map(k => ({k, n:orders.filter(o => o.status === k).length}));
    const max = Math.max(1, ...rows.map(r => r.n));
    return `<figure class="ch"><figcaption>Ordini per stato</figcaption><div class="ch-h">${rows.map(r => `<div><span>${esc(S[r.k])}</span><i style="width:${(r.n / max * 100).toFixed(1)}%"></i><b>${r.n}</b></div>`).join("")}</div></figure>`;
  }
  function render(el, all, S, opt = {}) {
    const real = all.filter(o => !o.test);
    let withTest = opt.withTest ?? !real.length;
    let unit = opt.unit || "week";
    const draw = () => {
      const orders = (withTest ? all : real).filter(o => !o.pending);
      const total = orders.reduce((s, o) => s + (+o.amount || 0), 0);
      const open = orders.filter(o => !["consegnato", "annullato"].includes(o.status)).length;
      const valid = orders.filter(o => o.status !== "annullato");
      const since = new Date(); since.setDate(since.getDate() - 30);
      const last30 = valid.filter(o => new Date(o.created) >= since);
      const data = unit === "week" ? buckets(valid, "week", 12) : buckets(valid, "month", 12);
      const per = unit === "week" ? "settimana" : "mese";
      el.innerHTML = `<div class="row ch-tools"><div class="row chips">
          <button type="button" data-u="week" aria-pressed="${unit === "week"}">Per settimana</button><button type="button" data-u="month" aria-pressed="${unit === "month"}">Per mese</button></div>
          <label class="check"><input type="checkbox" id="chTest" ${withTest ? "checked" : ""}> Includi ordini di prova (${all.length - real.length})</label></div>
        <div class="tiles">
          <div class="tile"><span>Ordini</span><b>${valid.length}</b><small>${orders.length - valid.length === 1 ? "1 annullato" : (orders.length - valid.length) + " annullati"}</small></div>
          <div class="tile"><span>Incassato</span><b>${esc(euro(valid.reduce((s, o) => s + (+o.amount || 0), 0)))}</b><small>${esc(euro(total))} con gli annullati</small></div>
          <div class="tile"><span>Ultimi 30 giorni</span><b>${last30.length}</b><small>${esc(euro(last30.reduce((s, o) => s + (+o.amount || 0), 0)))}</small></div>
          <div class="tile"><span>Da evadere</span><b>${open}</b><small>ordine medio ${esc(euro(valid.length ? valid.reduce((s, o) => s + (+o.amount || 0), 0) / valid.length : 0))}</small></div>
        </div>
        <div class="grid">
          <section class="card">${bars(data, "count", n => n + (n === 1 ? " ordine" : " ordini"), "Ordini per " + per)}</section>
          <section class="card">${bars(data, "amount", euro, "Incassi per " + per)}</section>
          <section class="card">${states(orders, S)}</section>
          <section class="card"><h2>Come leggere</h2><p class="mute">Contano gli ordini pagati; quelli con pagamento in sospeso restano fuori. Gli annullati sono esclusi da ordini e incassi${opt.note ? ". " + esc(opt.note) : ""}. Passa sopra una barra per il valore esatto.</p></section>
        </div><div class="ch-tip" hidden></div>`;
      el.querySelectorAll("[data-u]").forEach(b => b.onclick = () => { unit = b.dataset.u; draw(); });
      el.querySelector("#chTest").onchange = e => { withTest = e.target.checked; draw(); };
      const tip = el.querySelector(".ch-tip");
      el.querySelectorAll("[data-tip]").forEach(c => {
        const show = () => { const r = c.getBoundingClientRect(); tip.textContent = c.dataset.tip; tip.hidden = false; tip.style.left = (r.left + r.width / 2 + scrollX) + "px"; tip.style.top = (r.top + scrollY - 8) + "px"; };
        c.onmouseenter = c.onfocus = show; c.onmouseleave = c.onblur = () => tip.hidden = true;
      });
    };
    draw();
  }
  return {render};
})();

/* Visite (comune, contatore senza cookie in _visite.php): window.AdminVisits.render(elemento, siti)
   siti: [{name, days:[{d, v, u, p, s}] dal più vecchio, pages:{chiave:"nome"}, paid?:[{created}]}];
   con paid compare la conversione (ordini pagati su visitatori). */
try { localStorage.setItem("fiatone-non-contare", "1"); } catch (e) {} // da questo browser le visite del titolare non contano
window.AdminVisits = (() => {
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const n = x => (+x || 0).toLocaleString("it-IT");
  const sum = (list, k) => list.reduce((t, d) => t + d[k], 0);
  const add = (map, o) => { for (const k in o) map[k] = (map[k] || 0) + o[k]; return map; };
  const lab = d => new Date(d.d + "T12:00").toLocaleDateString("it-IT", {day:"numeric", month:"short"});
  // provenienze: stesse fonti sotto un solo nome (instagram, instagram.com, ig → Instagram; tutte le anonime insieme)
  const ALIAS = [[/^(diretto|direct|\(direct\)|none|null|undefined|-)?$/, "Diretto o sconosciuto"], [/^altro$/, "Altre provenienze"],
    [/^(instagram|insta|ig)(\.com)?$/, "Instagram"], [/^(facebook|fb)(\.com|\.me)?$/, "Facebook"], [/^(messenger)(\.com)?$/, "Messenger"],
    [/^google(\.[a-z]{2,3}){0,2}$/, "Google"], [/^(t\.co|x\.com|twitter(\.com)?|x)$/, "X (Twitter)"], [/^(whatsapp(\.com)?|wa\.me|wa)$/, "WhatsApp"],
    [/^(tiktok)(\.com)?$/, "TikTok"], [/^(youtube(\.com)?|youtu\.be|yt)$/, "YouTube"], [/^strava(\.com|\.app\.link)?$/, "Strava"],
    [/^(telegram(\.org|\.me)?|t\.me)$/, "Telegram"], [/^(linkedin(\.com)?|lnkd\.in)$/, "LinkedIn"], [/^bing(\.com)?$/, "Bing"],
    [/^duckduckgo(\.com)?$/, "DuckDuckGo"], [/^(gmail|mail\.google\.com|email|newsletter)$/, "Email"]];
  const srcName = k => { const low = String(k).toLowerCase().replace(/^(www|l|lm|m|mobile)\./, ""), a = ALIAS.find(([re]) => re.test(low)); return a ? a[1] : k; };
  // le fonti «prefisso-nome» (es. iginflu-sara) stanno in un gruppo con il totale, apribile per vedere i singoli nomi.
  // Ogni riga porta anche l'ultimo giorno con visite (last): si può ordinare per visite o dal più recente.
  function sources(days) {
    const rows = {}, groups = {};
    for (const d of days) for (const [k, c] of Object.entries(d.s || {})) {
      const n = srcName(k), r = rows[n] ??= {c:0, last:""};
      r.c += c; if (d.d > r.last) r.last = d.d;
    }
    for (const k of Object.keys(rows)) { const m = !k.includes(".") && /^([^-]+)-(.+)$/.exec(k); if (m) (groups[m[1]] ??= {})[m[2]] = rows[k]; }
    for (const g in groups) {
      if (rows[g]) { groups[g]["(senza nome)"] = rows[g]; delete rows[g]; }
      for (const n in groups[g]) delete rows[n === "(senza nome)" ? g : g + "-" + n];
      const kids = Object.entries(groups[g]).map(([n, v]) => ({k:n, c:v.c, last:v.last}));
      rows[g] = {c:kids.reduce((t, x) => t + x.c, 0), last:kids.reduce((t, x) => x.last > t ? x.last : t, ""), kids};
    }
    return Object.entries(rows).map(([k, v]) => ({k, c:v.c, last:v.last, kids:v.kids}));
  }
  const byCount = (a, b) => b.c - a.c || (a.last < b.last ? 1 : -1);
  const byRecent = (a, b) => (a.last < b.last ? 1 : a.last > b.last ? -1 : b.c - a.c);
  const vis = u => u === 1 ? "1 visitatore" : n(u) + " visitatori";
  function site(s, many) {
    const days = s.days, d30 = days.slice(-30), d7 = days.slice(-7), today = days[days.length - 1], u30 = sum(d30, "u");
    const max = Math.max(1, ...d30.map(d => d.u));
    const src = sources(d30), smax = Math.max(1, ...src.map(r => r.c));
    const when = iso => { if (!iso) return ""; const t = new Date(); t.setHours(12,0,0,0);
      const diff = Math.round((t - new Date(iso + "T12:00")) / 864e5);
      return diff <= 0 ? "oggi" : diff === 1 ? "ieri" : new Date(iso + "T12:00").toLocaleDateString("it-IT", {day:"numeric", month:"short"}); };
    const bar = r => `<span>${esc(r.k)} <small class="mute">· ${when(r.last)}</small></span><i style="width:${(r.c / smax * 100).toFixed(1)}%"></i><b>${r.c}</b>`;
    const srcList = recent => { const cmp = recent ? byRecent : byCount;
      return src.slice().sort(cmp).slice(0, 12).map(r => r.kids ? `<details class="ch-grp"><summary>${bar({...r, k:r.k + " (" + r.kids.length + ")"})}</summary>${r.kids.slice().sort(cmp).map(x => `<div>${bar(x)}</div>`).join("")}</details>` : `<div>${bar(r)}</div>`).join(""); };
    const pages = d30.reduce((m, d) => add(m, d.p), {});
    let last;
    if (s.paid) {
      const since = new Date(); since.setDate(since.getDate() - 29); since.setHours(0, 0, 0, 0);
      const o30 = s.paid.filter(o => new Date(o.created) >= since).length;
      last = `<div class="tile"><span>Conversione 30 giorni</span><b>${u30 ? (o30 / u30 * 100).toLocaleString("it-IT", {maximumFractionDigits:1}) + "%" : "–"}</b><small>${n(o30)} ordini pagati su ${vis(u30)}</small></div>`;
    } else last = `<div class="tile"><span>Pagine viste 30 giorni</span><b>${n(sum(d30, "v"))}</b><small>${esc(Object.entries(s.pages || {}).map(([k, t]) => t + " " + n(pages[k])).join(", "))}</small></div>`;
    return `${many ? `<h2 class="vis-site">${esc(s.name)}</h2>` : ""}<div class="tiles">
        <div class="tile"><span>Oggi</span><b>${n(today.u)}</b><small>${n(today.v)} pagine viste</small></div>
        <div class="tile"><span>Ultimi 7 giorni</span><b>${n(sum(d7, "u"))}</b><small>${n(sum(d7, "v"))} pagine viste</small></div>
        <div class="tile"><span>Ultimi 30 giorni</span><b>${n(u30)}</b><small>${n(sum(d30, "v"))} pagine viste</small></div>${last}</div>
      <div class="grid">
        <section class="card"><figure class="ch"><figcaption>Visitatori al giorno (30 giorni)</figcaption>
          <div class="ch-plot ch-days" role="img" aria-label="Visitatori al giorno negli ultimi 30 giorni">${d30.map((d, i) => `<div class="ch-col" tabindex="0" title="${esc(lab(d))}: ${vis(d.u)}, ${n(d.v)} pagine"><i style="height:${(d.u / max * 100).toFixed(1)}%"></i>${i % 7 === 0 ? `<span class="ch-lab">${esc(lab(d))}</span>` : ""}</div>`).join("")}</div>
          <details class="ch-table"><summary>Vedi i numeri</summary><table>${d30.slice().reverse().map(d => `<tr><td>${esc(lab(d))}</td><td>${vis(d.u)} · ${n(d.v)} pagine</td></tr>`).join("")}</table></details></figure></section>
        <section class="card"><figure class="ch"><figcaption>Da dove arrivano (30 giorni)</figcaption>
          ${src.length ? `<p class="vis-sort"><button type="button" data-sort="count" aria-pressed="true">Più visite</button> <button type="button" data-sort="recent" aria-pressed="false">Più recenti</button></p><div class="ch-h" data-src-list>${srcList(false)}</div><div class="ch-h" data-src-list hidden>${srcList(true)}</div>` : `<p class="mute">Ancora nessuna visita.</p>`}
          ${s.paid ? `<p class="mute vis-pages">Pagine viste: ${esc(Object.entries(s.pages || {}).map(([k, t]) => t + " " + n(pages[k])).join(", "))}.</p>` : ""}</figure></section>
      </div>`;
  }
  function render(el, sites) {
    el.innerHTML = sites.map(s => site(s, sites.length > 1)).join("") + `<section class="card vis-help"><h2>Come leggere</h2><p class="mute">Un visitatore è una persona diversa nella stessa giornata (stesso indirizzo e stesso browser): chi torna il giorno dopo conta di nuovo. Il contatore non usa cookie e non salva dati personali, quindi non serve il banner di consenso. Non contano i robot né i browser da cui hai aperto un pannello. Per sapere quante visite porta un link aggiungi <code>?ref=nome</code> (per esempio <code>fiatone.it/traccia/?ref=instagram</code>): «nome» compare tra le provenienze. «traccia», «lito» e «fiatone.it» sono i passaggi tra i siti della famiglia.</p></section>`;
    el.querySelectorAll("[data-sort]").forEach(btn => btn.onclick = () => {
      const fig = btn.closest("figure"), recent = btn.dataset.sort === "recent";
      fig.querySelectorAll("[data-sort]").forEach(b => b.setAttribute("aria-pressed", String(b === btn)));
      fig.querySelectorAll("[data-src-list]").forEach((list, i) => list.hidden = recent !== (i === 1));
    });
  }
  return {render};
})();
/* Selezione multipla nell'elenco ordini (comune a Lito e Traccia).
   AdminBulk.row(codice, html della riga) mette la casella davanti alla riga;
   AdminBulk.wire(elenco, barra, archivio, azione, fine) disegna la barra. azione(op, codici) chiama il server
   (op: annulla, archivia, ripristina) e restituisce {done, skipped:[{code, why}]}; fine(messaggio, errore) avvisa e ricarica. */
window.AdminBulk = (() => {
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const picked = new Set();
  const row = (code, html) => `<div class="pick"><input type="checkbox" class="sel" value="${esc(code)}" aria-label="Seleziona ${esc(code)}"${picked.has(code) ? " checked" : ""}>${html}</div>`;
  const words = {annulla: ["annullato", "annullati"], archivia: ["archiviato", "archiviati"], ripristina: ["tolto dall'archivio", "tolti dall'archivio"]};
  function wire(list, bar, archived, act, finish) {
    const boxes = () => [...list.querySelectorAll("input.sel")];
    const chosen = () => boxes().filter(b => b.checked).map(b => b.value);
    const draw = () => {
      const all = boxes(), n = chosen().length, off = n ? "" : " disabled";
      bar.hidden = !all.length;
      bar.innerHTML = `<label class="check"><input type="checkbox" id="selAll"${n && n === all.length ? " checked" : ""}> Seleziona tutti (${all.length})</label>
        <span class="mute">${n ? n + (n === 1 ? " selezionato" : " selezionati") : "Spunta gli ordini"}</span>
        ${archived ? `<button type="button" data-op="ripristina"${off}>Togli dall'archivio</button>`
          : `<button type="button" class="danger" data-op="annulla"${off}>Annulla</button><button type="button" data-op="archivia"${off} title="Solo ordini consegnati o annullati">Archivia</button>`}`;
      bar.querySelector("#selAll").onchange = e => { boxes().forEach(b => { b.checked = e.target.checked; b.checked ? picked.add(b.value) : picked.delete(b.value); }); draw(); };
      bar.querySelectorAll("[data-op]").forEach(btn => btn.onclick = () => go(btn, btn.dataset.op));
    };
    async function go(btn, op) {
      const codes = chosen(), n = codes.length;
      if (!n) return;
      if (op === "annulla" && !confirm(`Annullare ${n} ${n === 1 ? "ordine" : "ordini"}?\n\nNon parte nessun rimborso e il cliente non riceve email: se un ordine era pagato, il rimborso lo fai tu da PayPal. Gli ordini già consegnati o annullati restano come sono.`)) return;
      btn.disabled = true;
      try {
        const r = await act(op, codes);
        codes.forEach(c => picked.delete(c));
        const w = words[op], skip = r.skipped || [];
        const msg = `${r.done} ${r.done === 1 ? w[0] : w[1]}` + (skip.length ? ` · ${skip.length} ${skip.length === 1 ? "saltato" : "saltati"}: ` + skip.slice(0, 3).map(s => s.code + " (" + s.why + ")").join(", ") + (skip.length > 3 ? "…" : "") : "");
        finish(msg, false);
      } catch (e) { finish(e.message, true); } finally { btn.disabled = false; }
    }
    list.onchange = e => { if (e.target.matches("input.sel")) { e.target.checked ? picked.add(e.target.value) : picked.delete(e.target.value); draw(); } };
    draw();
  }
  const clear = () => picked.clear();
  return {row, wire, clear};
})();
JS;
}

/** Stile della scheda «Andamento» e della barra di caricamento: usa i colori del pannello (--or, --line, --mute). */
function admin_common_css(): string {
    return <<<'CSS'
/* Andamento (comune a Lito e Traccia) */
.ch-tools{justify-content:space-between;margin-bottom:14px}.ch-tools label.check{margin:0}
.tiles{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:14px}
@media(max-width:760px){.tiles{grid-template-columns:repeat(2,minmax(0,1fr))}}
.tile{background:var(--card);border:1px solid var(--line);border-top:4px solid var(--or);border-radius:10px;padding:12px 14px}
.tile span{display:block;color:var(--mute);font-size:13px;font-weight:600}.tile b{display:block;font-size:26px;line-height:1.2;margin:2px 0}.tile small{color:var(--mute);font-size:12px}
.ch{margin:0}.ch figcaption{font-weight:700;font-size:17px;margin-bottom:10px}
.ch-plot{display:flex;align-items:stretch;gap:2px;height:190px;border-bottom:1px solid var(--line);padding-top:18px}
.ch-col{flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;position:relative;outline:none;cursor:default}
.ch-col i{display:block;width:70%;max-width:26px;min-height:0;background:var(--or);border-radius:4px 4px 0 0}
.ch-col:hover i,.ch-col:focus i{filter:brightness(1.15)}
.ch-val{position:absolute;font-size:11px;font-weight:700;white-space:nowrap}
.ch-lab{position:absolute;bottom:-20px;font-size:10px;color:var(--mute);white-space:nowrap}
.ch-col:nth-child(even) .ch-lab{visibility:hidden}
.ch-table{margin-top:28px;font-size:13px}.ch-table summary{cursor:pointer;color:var(--mute)}.ch-table table{width:100%;border-collapse:collapse;margin-top:6px}.ch-table td{padding:3px 0;border-bottom:1px solid var(--line)}.ch-table td:last-child{text-align:right;font-variant-numeric:tabular-nums}
.ch-h div{display:grid;grid-template-columns:minmax(0,150px) minmax(0,1fr) 34px;gap:10px;align-items:center;padding:4px 0;font-size:14px}
.ch-h i{display:block;height:14px;min-width:2px;background:var(--or);border-radius:0 4px 4px 0}.ch-h b{text-align:right;font-variant-numeric:tabular-nums}
.ch-tip{position:absolute;transform:translate(-50%,-100%);background:var(--ink);color:var(--card);padding:5px 9px;border-radius:6px;font-size:13px;pointer-events:none;white-space:nowrap;z-index:9}
/* elenco ordini: miniatura (foto o medagliere) e icona dello stato */
.list a.with-thumb{grid-template-columns:52px 150px minmax(0,1fr) auto}
.thumb{width:52px;height:52px;border-radius:6px;object-fit:cover;background:var(--line);display:block}
@media(max-width:600px){.list a.with-thumb{grid-template-columns:52px minmax(0,1fr) auto}.list a.with-thumb .c1{grid-column:2/-1}.list a.with-thumb .thumb{grid-row:span 2}}
.tag[data-ico]::before{content:attr(data-ico);margin-right:4px}
/* elenco ordini: selezione multipla (annulla, archivia) */
.list .pick{display:flex;align-items:center;gap:6px;border-bottom:1px solid var(--line)}.list .pick:last-child{border:0}
.list .pick>a{flex:1;min-width:0;border:0}.list .pick>input.sel{width:20px;height:20px;margin:0 2px;flex:none;accent-color:var(--or)}
.bulk{position:sticky;top:0;z-index:5;background:var(--card);border:1px solid var(--line);border-radius:10px;padding:8px 12px;margin:0 0 10px;align-items:center}.bulk label.check{margin:0;align-items:center}
/* visite */
.ch-days{gap:1px}.ch-days .ch-col .ch-lab{visibility:visible}
.ch-grp summary{display:grid;grid-template-columns:minmax(0,150px) minmax(0,1fr) 34px;gap:10px;align-items:center;padding:4px 0;font-size:14px;cursor:pointer;list-style:none}
.ch-grp summary::-webkit-details-marker{display:none}.ch-grp summary span::before{content:"▸ ";color:var(--mute)}.ch-grp[open] summary span::before{content:"▾ "}
.ch-grp div{padding-left:14px!important;font-size:13px!important}.ch-grp div i{opacity:.6}
.vis-site{margin:22px 0 10px}.vis-pages{font-size:13px;margin-top:10px}.vis-help{margin-top:14px}
CSS;
}
