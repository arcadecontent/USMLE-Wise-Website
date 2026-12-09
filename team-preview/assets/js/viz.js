/* ==========================================================================
   Chart kit (window.VZ): small hand-built SVG/HTML charts, no library.
   Specs follow the data-viz method: thin marks, 2px gaps, hairline recessive grid,
   one tooltip that enhances (never gates), keyboard access, and a table twin for every
   chart (built by the page with VZ.table). Colors come from CSS variables
   (analytics.css), so light/dark switch without re-rendering.
   ========================================================================== */
(function () {
  'use strict';
  var VZ = window.VZ = {};

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  VZ.esc = esc;
  VZ.n = function (v) { return Math.round(v).toLocaleString('en-US'); };
  VZ.k = function (v) { return v >= 10000 ? Math.round(v / 1000) + 'K' : v >= 1000 ? (v / 1000).toFixed(1).replace(/\.0$/, '') + 'K' : String(Math.round(v)); };

  // round axis: returns {max, ticks[]}
  VZ.ticks = function (max, count) {
    max = max > 0 ? max : 1;
    var raw = max / (count || 4), p = Math.pow(10, Math.floor(Math.log(raw) / Math.LN10)), step = p, m = [1, 2, 2.5, 5, 10], i;
    for (i = 0; i < m.length; i++) { step = m[i] * p; if (step >= raw) break; }
    var top = Math.ceil(max / step) * step, t = []; for (var v = 0; v <= top + step / 1000; v += step) t.push(Math.round(v * 1000) / 1000);
    return { max: top, ticks: t };
  };

  // indexes for x-axis labels: evenly spaced, counted back from the last point so the newest date is always labeled
  VZ.tickIdx = function (n, count) {
    if (n <= 1) return [0];
    var step = Math.max(1, Math.ceil((n - 1) / Math.max(1, count - 1))), out = [], i;
    for (i = n - 1; i >= 0; i -= step) out.unshift(i);
    return out;
  };

  /* ---------- tooltip (one for the whole page) ---------- */
  var tipNode = null;
  function tipEl() {
    if (!tipNode) { tipNode = document.createElement('div'); tipNode.className = 'vz-tip'; tipNode.hidden = true; tipNode.setAttribute('role', 'status'); document.body.appendChild(tipNode); }
    return tipNode;
  }
  // o: { head, rows: [{ key: css color | null, name, value }], note }, x/y = client coordinates of the mark
  VZ.showTip = function (o, x, y) {
    var t = tipEl(); t.textContent = '';
    if (o.head) { var h = document.createElement('div'); h.className = 'vz-tip__head'; h.textContent = o.head; t.appendChild(h); }
    (o.rows || []).forEach(function (r) {
      var row = document.createElement('div'); row.className = 'vz-tip__row';
      var key = document.createElement('span'); key.className = 'vz-tip__key'; if (r.key) key.style.background = r.key; else key.style.visibility = 'hidden';
      var val = document.createElement('strong'); val.className = 'vz-tip__val'; val.textContent = r.value;
      var nm = document.createElement('span'); nm.className = 'vz-tip__name'; nm.textContent = r.name;
      row.appendChild(key); row.appendChild(val); row.appendChild(nm); t.appendChild(row);
    });
    if (o.note) { var n = document.createElement('div'); n.className = 'vz-tip__note'; n.textContent = o.note; t.appendChild(n); }
    t.hidden = false;
    var w = t.offsetWidth, hgt = t.offsetHeight, vw = document.documentElement.clientWidth, vh = document.documentElement.clientHeight;
    var left = x + 14, top = y - hgt - 12;
    if (left + w > vw - 8) left = x - w - 14;
    if (left < 8) left = 8;
    if (top < 8) top = Math.min(y + 18, vh - hgt - 8);
    t.style.left = left + 'px'; t.style.top = top + 'px';
  };
  VZ.hideTip = function () { if (tipNode) tipNode.hidden = true; };
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') VZ.hideTip(); });
  document.addEventListener('pointerdown', function (e) { if (!e.target.closest || !e.target.closest('.vz-plot')) VZ.hideTip(); });

  /* ---------- shared keyboard handling: one tab stop per chart, arrows move through the marks ---------- */
  function keyNav(el, o) {            // o: { count, cols, get(), set(i), show(i), hide() }
    el.setAttribute('tabindex', '0');
    el.addEventListener('focus', function () { o.show(o.get(), true); });
    el.addEventListener('blur', function () { o.hide(); });
    el.addEventListener('keydown', function (e) {
      var i = o.get(), d = 0, cols = o.cols || 1;
      if (e.key === 'ArrowRight') d = 1; else if (e.key === 'ArrowLeft') d = -1;
      else if (e.key === 'ArrowDown' && o.cols) d = cols; else if (e.key === 'ArrowUp' && o.cols) d = -cols;
      else if (e.key === 'Home') d = -i; else if (e.key === 'End') d = o.count - 1 - i; else return;
      e.preventDefault(); i = Math.max(0, Math.min(o.count - 1, i + d)); o.set(i); o.show(i, true);
    });
  }

  function topRound(x, y, w, h, r) {  // bar with a 4px rounded top and a square base
    r = Math.max(0, Math.min(r, h, w / 2));
    return 'M' + x + ',' + (y + h) + 'V' + (y + r) + 'Q' + x + ',' + y + ' ' + (x + r) + ',' + y + 'H' + (x + w - r) + 'Q' + (x + w) + ',' + y + ' ' + (x + w) + ',' + (y + r) + 'V' + (y + h) + 'Z';
  }

  /* ---------- line / area chart (one series) ---------- */
  // o: { values[], height, xLabel(i), tip(i) -> tip object, marks: [{i,label}], unit, name, aria }
  VZ.line = function (host, o) {
    var W = Math.max(260, host.clientWidth), H = o.height || 240, m = { l: 40, r: 44, t: 18, b: 30 };
    var vals = o.values, n = vals.length, pw = W - m.l - m.r, ph = H - m.t - m.b, i;
    var mx = 0, pk = 0; vals.forEach(function (v, k) { if (v > mx) { mx = v; pk = k; } });
    var tk = VZ.ticks(mx * 1.06, 4);
    function X(k) { return m.l + (n === 1 ? pw / 2 : k * pw / (n - 1)); }
    function Y(v) { return m.t + ph * (1 - v / tk.max); }
    var s = '', pts = vals.map(function (v, k) { return X(k).toFixed(1) + ',' + Y(v).toFixed(1); });
    tk.ticks.forEach(function (t) { var y = Y(t).toFixed(1); s += '<line class="' + (t === 0 ? 'vz-axis' : 'vz-grid') + '" x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + y + '" y2="' + y + '"/><text class="vz-ylab" x="' + (m.l - 8) + '" y="' + (+y + 4) + '" text-anchor="end">' + VZ.k(t) + '</text>'; });
    VZ.tickIdx(n, Math.max(2, Math.min(7, Math.floor(pw / 80)))).forEach(function (k) { s += '<text class="vz-xlab" x="' + X(k).toFixed(1) + '" y="' + (H - 8) + '" text-anchor="' + (k === n - 1 ? 'end' : 'middle') + '">' + esc(o.xLabel(k)) + '</text>'; });
    s += '<path class="vz-area" d="M' + pts.join('L') + 'L' + X(n - 1).toFixed(1) + ',' + Y(0) + 'L' + X(0).toFixed(1) + ',' + Y(0) + 'Z"/>';
    s += '<polyline class="vz-line" points="' + pts.join(' ') + '"/>';
    (o.marks || []).forEach(function (mk) { var x = X(mk.i), b = Y(0); s += '<path class="vz-start" d="M' + (x - 4.5).toFixed(1) + ',' + (b + 0.5) + 'L' + x.toFixed(1) + ',' + (b - 7) + 'L' + (x + 4.5).toFixed(1) + ',' + (b + 0.5) + 'Z"/>'; });
    // selective direct labels: the peak and the latest value
    var lx = X(n - 1), ly = Y(vals[n - 1]);
    s += '<circle class="vz-dot" cx="' + lx.toFixed(1) + '" cy="' + ly.toFixed(1) + '" r="4"/>';
    if (pk !== n - 1 && Math.abs(X(pk) - lx) > 40) s += '<text class="vz-dlab" x="' + Math.max(m.l + 14, Math.min(W - m.r - 14, X(pk))).toFixed(1) + '" y="' + (Y(mx) - 8).toFixed(1) + '" text-anchor="middle">Peak ' + VZ.n(mx) + '</text>';
    s += '<text class="vz-dlab" x="' + (lx + 9).toFixed(1) + '" y="' + (ly + 4).toFixed(1) + '" text-anchor="start">' + VZ.n(vals[n - 1]) + '</text>';
    s += '<g class="vz-cross" hidden><line class="vz-crossline" y1="' + m.t + '" y2="' + Y(0) + '"/><circle class="vz-dot" r="4"/></g><rect class="vz-hit" x="' + m.l + '" y="' + m.t + '" width="' + pw + '" height="' + ph + '"/>';
    host.innerHTML = '<svg class="vz-svg" width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="' + esc(o.aria || '') + '">' + s + '</svg>';
    var svg = host.firstChild, cross = svg.querySelector('.vz-cross'), cl = cross.querySelector('line'), cd = cross.querySelector('circle'), cur = n - 1;
    function show(k, fromKey) {
      cur = k; cross.hidden = false; var x = X(k), y = Y(vals[k]);
      cl.setAttribute('x1', x); cl.setAttribute('x2', x); cd.setAttribute('cx', x); cd.setAttribute('cy', y);
      var r = svg.getBoundingClientRect(); VZ.showTip(o.tip(k), r.left + x, r.top + y);
    }
    function hide() { cross.hidden = true; VZ.hideTip(); }
    function at(e) { var r = svg.getBoundingClientRect(), k = Math.round((e.clientX - r.left - m.l) / (pw / Math.max(1, n - 1))); return Math.max(0, Math.min(n - 1, k)); }
    var hit = svg.querySelector('.vz-hit');
    hit.addEventListener('pointermove', function (e) { show(at(e)); });
    hit.addEventListener('pointerdown', function (e) { show(at(e)); });
    hit.addEventListener('pointerleave', hide);
    keyNav(svg, { count: n, get: function () { return cur; }, set: function (k) { cur = k; }, show: show, hide: hide });
  };

  /* ---------- column chart, single series or stacked ---------- */
  // o: { cats: [{ values[], hl, group }], series: [{name}], colorOf(cat, seriesIndex) -> css, groups: [{from,to,text,short}],
  //      yMax, height, tip(i), aria }
  VZ.columns = function (host, o) {
    var W = Math.max(260, host.clientWidth), H = o.height || 240, m = { l: 40, r: 8, t: 12, b: 30 }, n = o.cats.length, pw = W - m.l - m.r, ph = H - m.t - m.b;
    var totals = o.cats.map(function (c) { return c.values.reduce(function (a, b) { return a + b; }, 0); });
    var tk = VZ.ticks(o.yMax || Math.max.apply(null, totals) * 1.05, 4);
    function Y(v) { return m.t + ph * (1 - v / tk.max); }
    var groups = 0, gGap = o.groups ? 9 : 0, k;
    for (k = 1; k < n; k++) if (o.cats[k].group !== o.cats[k - 1].group) groups++;
    var band = (pw - groups * gGap) / n, bw = Math.max(3, Math.min(24, band * 0.72)), xs = [], x = m.l;
    for (k = 0; k < n; k++) { if (k && o.cats[k].group !== o.cats[k - 1].group) x += gGap; xs.push(x + (band - bw) / 2); x += band; }
    var s = '';
    tk.ticks.forEach(function (t) { var y = Y(t).toFixed(1); s += '<line class="' + (t === 0 ? 'vz-axis' : 'vz-grid') + '" x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + y + '" y2="' + y + '"/><text class="vz-ylab" x="' + (m.l - 8) + '" y="' + (+y + 4) + '" text-anchor="end">' + (o.fmtY ? o.fmtY(t) : VZ.k(t)) + '</text>'; });
    if (o.groups) {
      var useShort = o.groups.some(function (g) { return xs[g.to] + bw - xs[g.from] < 46; });   // one style for every label
      o.groups.forEach(function (g) {
        var a = xs[g.from], b = xs[g.to] + bw;
        s += '<text class="vz-xlab" x="' + ((a + b) / 2).toFixed(1) + '" y="' + (H - 8) + '" text-anchor="middle">' + esc(useShort ? g.short : g.text) + '</text>';
      });
    }
    else (o.xLabels || []).forEach(function (l) { s += '<text class="vz-xlab" x="' + (xs[l.i] + bw / 2).toFixed(1) + '" y="' + (H - 8) + '" text-anchor="' + (l.anchor || 'middle') + '">' + esc(l.text) + '</text>'; });
    o.cats.forEach(function (c, i) {
      var acc = 0, g = '<g class="vz-col" data-i="' + i + '">';
      c.values.forEach(function (v, si) {
        if (v <= 0) return; var y1 = Y(acc + v), y0 = Y(acc), h = y0 - y1 - (acc ? 2 : 0), top = si === lastNonZero(c.values) ? 4 : 0;
        if (h > 0) g += '<path style="fill:' + o.colorOf(c, si) + '" d="' + (top ? topRound(+xs[i].toFixed(1), +y1.toFixed(1), +bw.toFixed(1), +h.toFixed(1), 4) : 'M' + xs[i].toFixed(1) + ',' + (y1).toFixed(1) + 'h' + bw.toFixed(1) + 'v' + h.toFixed(1) + 'h-' + bw.toFixed(1) + 'Z') + '"/>';
        acc += v;
      });
      s += g + '</g>';
    });
    s += '<rect class="vz-hit" x="' + m.l + '" y="' + m.t + '" width="' + pw + '" height="' + ph + '"/>';
    host.innerHTML = '<svg class="vz-svg" width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="' + esc(o.aria || '') + '">' + s + '</svg>';
    var svg = host.firstChild, cols = svg.querySelectorAll('.vz-col'), cur = 0, on = null;
    function lastNonZero(vs) { for (var j = vs.length - 1; j >= 0; j--) if (vs[j] > 0) return j; return -1; }
    function show(i, fromKey) {
      cur = i; if (on) on.classList.remove('is-on'); on = cols[i]; on.classList.add('is-on');
      var r = svg.getBoundingClientRect(); VZ.showTip(o.tip(i), r.left + xs[i] + bw / 2, r.top + Math.min(Y(totals[i]), Y(0) - 6));
    }
    function hide() { if (on) on.classList.remove('is-on'); on = null; VZ.hideTip(); }
    function at(e) { var r = svg.getBoundingClientRect(), px = e.clientX - r.left, best = 0, bd = 1e9; xs.forEach(function (x0, i) { var d = Math.abs(x0 + bw / 2 - px); if (d < bd) { bd = d; best = i; } }); return best; }
    var hit = svg.querySelector('.vz-hit');
    hit.addEventListener('pointermove', function (e) { show(at(e)); });
    hit.addEventListener('pointerdown', function (e) { show(at(e)); });
    hit.addEventListener('pointerleave', hide);
    keyNav(svg, { count: n, get: function () { return cur; }, set: function (i) { cur = i; }, show: show, hide: hide });
  };

  /* ---------- heat map (7 rows x 12 columns) ---------- */
  // o: { cells[84], rowLabels[7], colLabels[12] (empty string to skip), tip(i), aria }
  VZ.heat = function (host, o) {
    var W = Math.max(260, host.clientWidth), left = 40, top = 2, cw = (W - left) / 12, ch = Math.max(20, Math.min(30, cw * 0.82)), H = top + 7 * ch + 24, mx = Math.max.apply(null, o.cells) || 1, s = '', r, c;
    o.rowLabels.forEach(function (t, r2) { s += '<text class="vz-ylab" x="' + (left - 8) + '" y="' + (top + r2 * ch + ch / 2 + 4) + '" text-anchor="end">' + esc(t) + '</text>'; });
    o.colLabels.forEach(function (t, c2) { if (t) s += '<text class="vz-xlab" x="' + (left + c2 * cw + cw / 2).toFixed(1) + '" y="' + (H - 6) + '" text-anchor="middle">' + esc(t) + '</text>'; });
    for (r = 0; r < 7; r++) for (c = 0; c < 12; c++) {
      var i = r * 12 + c, q = Math.min(6, Math.floor(o.cells[i] / mx * 7));
      s += '<rect class="vz-cell vz-q' + q + '" data-i="' + i + '" x="' + (left + c * cw + 1).toFixed(1) + '" y="' + (top + r * ch + 1).toFixed(1) + '" width="' + (cw - 2).toFixed(1) + '" height="' + (ch - 2).toFixed(1) + '" rx="3"/>';
    }
    host.innerHTML = '<svg class="vz-svg" width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="' + esc(o.aria || '') + '">' + s + '</svg>';
    var svg = host.firstChild, cells = svg.querySelectorAll('.vz-cell'), cur = 0, on = null;
    function show(i) { cur = i; if (on) on.classList.remove('is-on'); on = cells[i]; on.classList.add('is-on'); var b = on.getBoundingClientRect(); VZ.showTip(o.tip(i), b.left + b.width / 2, b.top); }
    function hide() { if (on) on.classList.remove('is-on'); on = null; VZ.hideTip(); }
    svg.addEventListener('pointermove', function (e) { var t = e.target; if (t.classList && t.classList.contains('vz-cell')) show(+t.getAttribute('data-i')); else hide(); });
    svg.addEventListener('pointerdown', function (e) { var t = e.target; if (t.classList && t.classList.contains('vz-cell')) show(+t.getAttribute('data-i')); });
    svg.addEventListener('pointerleave', hide);
    keyNav(svg, { count: 84, cols: 12, get: function () { return cur; }, set: function (i) { cur = i; }, show: show, hide: hide });
  };

  /* ---------- ranked horizontal bars (HTML) ---------- */
  // o: { items: [{ label, sub, value, text, tip }], max }
  VZ.hbars = function (host, o) {
    var mx = o.max || Math.max.apply(null, o.items.map(function (x) { return x.value; })) * 1.18 || 1;
    host.innerHTML = '<div class="vz-hbars">' + o.items.map(function (it, i) {
      return '<div class="vz-hrow" tabindex="0" data-i="' + i + '"><div class="vz-hlabel"><span class="truncate">' + esc(it.label) + '</span>' + (it.sub ? '<small class="truncate">' + esc(it.sub) + '</small>' : '') + '</div>' +
        '<div class="vz-htrack"><i class="vz-hbar" style="width:' + (it.value / mx * 100).toFixed(2) + '%' + (it.color ? ';background:' + it.color : '') + '"></i><span class="vz-hval" style="left:calc(' + (it.value / mx * 100).toFixed(2) + '% + 8px)">' + esc(it.text) + '</span></div></div>';
    }).join('') + '</div>';
    var rows = host.querySelectorAll('.vz-hrow');
    function show(i) { var b = rows[i].querySelector('.vz-hbar').getBoundingClientRect(); VZ.showTip(o.items[i].tip, b.right, b.top + b.height / 2 - 4); }
    Array.prototype.forEach.call(rows, function (r, i) {
      r.addEventListener('pointerenter', function () { show(i); });
      r.addEventListener('focus', function () { show(i); });
      r.addEventListener('pointerleave', VZ.hideTip);
      r.addEventListener('blur', VZ.hideTip);
    });
  };

  /* ---------- small figures ---------- */
  // thin segmented bar: parts [{v, cls, label}], widths proportional, zero parts draw nothing
  VZ.seg = function (parts) {
    var tot = parts.reduce(function (a, p) { return a + p.v; }, 0) || 1;
    return '<div class="vz-seg" role="img" aria-label="' + esc(parts.map(function (p) { return Math.round(p.v / tot * 100) + '% ' + p.label; }).join(', ')) + '">' +
      parts.filter(function (p) { return p.v > 0; }).map(function (p) { return '<i class="vz-seg__p ' + p.cls + '" style="flex:' + p.v + ' 1 0"></i>'; }).join('') + '</div>';
  };
  // 12-point sparkline: de-emphasis line, the latest stretch in the accent, a ringed end dot
  VZ.spark = function (vals, w, h) {
    w = w || 76; h = h || 28; var mn = Math.min.apply(null, vals), mx = Math.max.apply(null, vals), pad = 5, n = vals.length;
    if (n < 2) return '';
    var span = mx - mn || 1, pts = vals.map(function (v, i) { return [pad + i * (w - 2 * pad) / (n - 1), pad + (h - 2 * pad) * (1 - (v - mn) / span)]; });
    function poly(a) { return a.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' '); }
    var l = pts[n - 1];
    return '<svg class="vz-spark" width="' + w + '" height="' + h + '" viewBox="0 0 ' + w + ' ' + h + '" aria-hidden="true"><polyline class="vz-spark__base" points="' + poly(pts) + '"/><polyline class="vz-spark__now" points="' + poly(pts.slice(-3)) + '"/><circle class="vz-dot" cx="' + l[0].toFixed(1) + '" cy="' + l[1].toFixed(1) + '" r="4"/></svg>';
  };

  // table twin of a chart. headers: [text]; rows: [[cell...]]; numeric columns right-aligned
  VZ.table = function (caption, headers, rows, numFrom) {
    numFrom = numFrom == null ? 1 : numFrom;
    return '<div class="table-wrap vz-table"><table class="table"><caption class="sr-only">' + esc(caption) + '</caption><thead><tr>' + headers.map(function (h, i) { return '<th' + (i >= numFrom ? ' class="num"' : '') + '>' + esc(h) + '</th>'; }).join('') + '</tr></thead><tbody>' +
      rows.map(function (r) { return '<tr>' + r.map(function (c, i) { return '<td' + (i >= numFrom ? ' class="num"' : '') + '>' + esc(c) + '</td>'; }).join('') + '</tr>'; }).join('') + '</tbody></table></div>';
  };
})();
