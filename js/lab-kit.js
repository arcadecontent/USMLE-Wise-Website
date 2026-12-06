/* ============================================================
   USMLE Wise: shared helpers for the 2D labs (Lung Lab, Lesion
   Localizer, Nephron Lab, PV Loops, Oxygen Curve, Acid-Base,
   Pharmacokinetics). Pages reach this file through an importmap
   entry named "lab-kit" so asset_url() can version it.
   ============================================================ */
export const $ = (s, r = document) => r.querySelector(s);
export const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
export const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
export const css = (n) => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
export const icons = () => { if (window.lucide) window.lucide.createIcons(); };
export const clamp = (x, a, b) => Math.min(b, Math.max(a, x));
export const lerp = (a, b, t) => a + (b - a) * t;
export const fmt = (n, d = 0) => (Number.isFinite(n) ? n.toFixed(d) : '-');
export const shuffle = (a) => a.slice().sort(() => Math.random() - 0.5);

/** Bind a range input to a readout. onChange(value) fires on input. */
export function bindRange(id, onChange, { fmtFn = (v) => v } = {}) {
  const input = $(`#${id}`), out = $(`#${id}Out`);
  const sync = () => { const v = +input.value; if (out) out.textContent = fmtFn(v); onChange(v); };
  input.addEventListener('input', sync);
  return { set(v) { input.value = v; if (out) out.textContent = fmtFn(+input.value); }, get: () => +input.value, input };
}

/* ---------------- SVG chart ----------------
   Draws axes, grid, bands, areas, series, vertical/horizontal lines, dots and text.
   Everything is returned as one SVG string (viewBox scaled, so it is responsive). */
export function chart(o) {
  const W = o.w || 640, H = o.h || 400, m = Object.assign({ l: 52, r: 18, t: 16, b: 46 }, o.m || {});
  const [x0, x1] = o.x, [y0, y1] = o.y;
  const X = (v) => m.l + ((v - x0) / (x1 - x0)) * (W - m.l - m.r);
  const Y = (v) => H - m.b - ((v - y0) / (y1 - y0)) * (H - m.t - m.b);
  const path = (pts) => pts.map((p, i) => (i ? 'L' : 'M') + X(p[0]).toFixed(1) + ' ' + Y(p[1]).toFixed(1)).join(' ');
  let s = `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="${o.label || 'Chart'}" class="lt-svg">`;
  (o.xt || []).forEach((t) => { s += `<line class="lt-grid" x1="${X(t)}" y1="${m.t}" x2="${X(t)}" y2="${H - m.b}"/><text class="lt-tick" x="${X(t)}" y="${H - m.b + 16}" text-anchor="middle">${t}</text>`; });
  (o.yt || []).forEach((t) => { s += `<line class="lt-grid" x1="${m.l}" y1="${Y(t)}" x2="${W - m.r}" y2="${Y(t)}"/><text class="lt-tick" x="${m.l - 8}" y="${Y(t) + 3}" text-anchor="end">${t}</text>`; });
  s += `<line class="lt-axis" x1="${m.l}" y1="${H - m.b}" x2="${W - m.r}" y2="${H - m.b}"/><line class="lt-axis" x1="${m.l}" y1="${m.t}" x2="${m.l}" y2="${H - m.b}"/>`;
  if (o.xl) s += `<text class="lt-axlab" x="${(m.l + W - m.r) / 2}" y="${H - 6}" text-anchor="middle">${o.xl}</text>`;
  if (o.yl) s += `<text class="lt-axlab" transform="translate(13 ${(m.t + H - m.b) / 2}) rotate(-90)" text-anchor="middle">${o.yl}</text>`;
  (o.bands || []).forEach((b) => { s += `<rect class="${b.cls}" x="${X(b.x0 ?? x0)}" y="${Y(b.y1 ?? y1)}" width="${X(b.x1 ?? x1) - X(b.x0 ?? x0)}" height="${Y(b.y0 ?? y0) - Y(b.y1 ?? y1)}"/>`; if (b.label) s += `<text class="lt-bandlab" x="${X(b.x0 ?? x0) + 6}" y="${Y(b.y1 ?? y1) + 13}">${b.label}</text>`; });
  (o.areas || []).forEach((a) => { s += `<path class="${a.cls}" d="${path(a.pts)} Z"/>`; });
  (o.vlines || []).forEach((l) => { s += `<line class="${l.cls || 'lt-ref'}" x1="${X(l.x)}" y1="${m.t}" x2="${X(l.x)}" y2="${H - m.b}"/>`; if (l.label) s += `<text class="lt-reflab" x="${X(l.x) + 4}" y="${m.t + 12}">${l.label}</text>`; });
  (o.hlines || []).forEach((l) => { s += `<line class="${l.cls || 'lt-ref'}" x1="${m.l}" y1="${Y(l.y)}" x2="${W - m.r}" y2="${Y(l.y)}"/>`; if (l.label) s += `<text class="lt-reflab" x="${W - m.r - 4}" y="${Y(l.y) - 5}" text-anchor="end">${l.label}</text>`; });
  (o.series || []).forEach((p) => { s += `<path class="${p.cls}" d="${path(p.d)}"${p.id ? ` id="${p.id}"` : ''}/>`; });
  (o.dots || []).forEach((d) => { s += `<circle class="${d.cls || 'lt-dot'}" cx="${X(d.x)}" cy="${Y(d.y)}" r="${d.r || 5}"/>`; if (d.label) s += `<text class="lt-dotlab" x="${X(d.x) + (d.dx ?? 8)}" y="${Y(d.y) + (d.dy ?? -8)}" text-anchor="${d.anchor || 'start'}">${d.label}</text>`; });
  (o.texts || []).forEach((t) => { s += `<text class="${t.cls || 'lt-note'}" x="${X(t.x)}" y="${Y(t.y)}" text-anchor="${t.anchor || 'start'}">${t.t}</text>`; });
  return s + '</svg>';
}
export const polyArea = (pts) => { let a = 0; for (let i = 0; i < pts.length; i++) { const [x1, y1] = pts[i], [x2, y2] = pts[(i + 1) % pts.length]; a += x1 * y2 - x2 * y1; } return Math.abs(a) / 2; };

/* ---------------- Quiz ----------------
   items: [{ text, correct, explain, near:[ids], go:any }]
   pool:  [{ id, label }] every answer the question can offer */
export function createQuiz({ items, pool, ids, onGo }) {
  const byId = Object.fromEntries(pool.map((p) => [p.id, p]));
  const q = { right: 0, total: 0, cur: null, last: null, locked: false };
  const text = $(`#${ids.text}`), opts = $(`#${ids.opts}`), fb = $(`#${ids.fb}`), score = $(`#${ids.score}`), next = $(`#${ids.next}`);
  function nextItem() {
    let it; do { it = items[Math.floor(Math.random() * items.length)]; } while (items.length > 1 && it === q.last);
    q.last = q.cur = it; q.locked = false;
    const chosen = [byId[it.correct]];
    shuffle(it.near || []).slice(0, 3).forEach((id) => byId[id] && !chosen.includes(byId[id]) && chosen.push(byId[id]));
    while (chosen.length < Math.min(4, pool.length)) { const o = pool[Math.floor(Math.random() * pool.length)]; if (!chosen.includes(o)) chosen.push(o); }
    text.innerHTML = it.text;
    opts.innerHTML = shuffle(chosen).map((o) => `<button class="hl-quiz__opt" data-answer="${o.id}">${o.label}</button>`).join('');
    fb.textContent = 'Choose the best answer.'; next.hidden = true;
  }
  opts.addEventListener('click', (e) => {
    const b = e.target.closest('[data-answer]'); if (!b || q.locked) return;
    q.locked = true; q.total += 1;
    const ok = b.dataset.answer === q.cur.correct; if (ok) q.right += 1;
    $$('.hl-quiz__opt', opts).forEach((x) => { x.disabled = true; if (x.dataset.answer === q.cur.correct) x.classList.add('is-right'); else if (x === b) x.classList.add('is-wrong'); });
    fb.innerHTML = `${ok ? '<b>Right.</b>' : `<b>Not quite.</b> It was ${byId[q.cur.correct].label}.`} ${q.cur.explain}${q.cur.go && onGo ? ' <button class="hl-link" data-quiz-go="1">Show it in the lab</button>' : ''}`;
    score.textContent = `${q.right} of ${q.total} right`; next.hidden = false;
  });
  fb.addEventListener('click', (e) => { if (e.target.closest('[data-quiz-go]') && q.cur && onGo) onGo(q.cur.go); });
  next.addEventListener('click', nextItem);
  nextItem();
  return q;
}

/** Row of toggle chips: select(id) highlights one and calls cb. */
export function chips(container, list, cb, { cls = 'hl-chip' } = {}) {
  container.innerHTML = list.map((c) => `<button class="${cls}" data-chip="${c.id}" aria-pressed="false">${c.label}</button>`).join('');
  const set = (id) => $$('[data-chip]', container).forEach((b) => { const on = b.dataset.chip === id; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  container.addEventListener('click', (e) => { const b = e.target.closest('[data-chip]'); if (b) { set(b.dataset.chip); cb(b.dataset.chip); } });
  return set;
}

/* In the stacked (phone and tablet) layout the picker sits below the visual, so a pick would
   change something the visitor cannot see. Bring the visual back into view after a pick. */
document.addEventListener('click', (e) => {
  if (!window.matchMedia('(max-width: 1100px)').matches) return;
  if (!e.target.closest('.lt-ctl .hl-mi, .lt-ctl [data-chip], .lt-ctl [data-zone]')) return;
  const v = $('.lt-vis');
  if (v) v.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
});
