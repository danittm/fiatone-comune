<?php
// Parti comuni dei pannelli di Lito e Traccia (fonte: danittm/fiatone-comune/admin_comune.php).
// Copia identica in public/_admin_comune.php dei siti con pannello: non modificarla lì.
// admin.js.php e admin.css.php del pannello (protetti dal link segreto) la includono con admin_common_js() e
// admin_common_css(). Aperto da solo, questo file non stampa nulla.

/** Scheda «Andamento»: riquadri con i numeri e grafici a barre di ordini, incassi e stati. */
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
CSS;
}
