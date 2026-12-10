/* ==========================================================================
   Document viewer: slides and PDFs read inside the platform.
   The pages are PLACEHOLDERS drawn here (shapes and bars, never invented facts). The real app renders the real file.
     UW.canView(type)        can this kind of file be opened in the browser (pdf, pptx, docx, epub, xlsx; not zip or other)
     UW.docPages(file)       how many pages: file.pages, or an estimate from the size
     UW.DocViewer(host, opts) -> { go(n), page(), pages(), el, destroy() }
   opts: { id, name, type, kb, pages, start, title, sub, eyebrow, sections:[{p,title}], watermark, banner, download:fn, onPage:fn(page, pages) }
   ========================================================================== */
(function () {
  'use strict';
  var U = window.UW, M = window.MOCK, count = 0;

  var VIEW = { pdf: 1, pptx: 1, docx: 1, epub: 1, xlsx: 1 };
  U.canView = function (t) { return !!VIEW[t]; };
  U.docPages = function (f) {
    if (f.pages) return f.pages;
    var kb = f.kb || 600, t = f.type;
    if (t === 'xlsx') return 1;
    var n = t === 'pptx' ? kb / 450 : t === 'pdf' ? kb / 127 : t === 'epub' ? kb / 60 : kb / 40;
    return Math.max(3, Math.min(400, Math.round(n)));
  };

  function bars(n, seed, lo, hi) { var s = '', k; for (k = 0; k < n; k++) s += '<i style="width:' + (lo + (M.hash(seed + ':' + k) % (hi - lo + 1))) + '%"></i>'; return s; }
  function para(lines, seed) { var s = '', k; for (k = 0; k < lines; k++) s += '<i style="width:' + (k === lines - 1 ? 38 + (M.hash(seed + 'e') % 30) : 94 + (M.hash(seed + k) % 6)) + '%"></i>'; return '<div class="dvp__para">' + s + '</div>'; }
  function list(n, seed) { var s = '', k; for (k = 0; k < n; k++) s += '<li><b></b><i style="width:' + (46 + (M.hash(seed + ':' + k) % 46)) + '%"></i></li>'; return '<ul class="dvp__list">' + s + '</ul>'; }
  function chart(seed) { var s = '', k; for (k = 0; k < 5; k++) s += '<i style="height:' + (26 + (M.hash(seed + ':c' + k) % 64)) + '%"></i>'; return '<div class="dvp__fig" aria-hidden="true">' + s + '</div>'; }

  U.DocViewer = function (host, o) {
    var n = Math.max(1, o.pages || U.docPages(o)), cur = Math.max(1, Math.min(n, o.start || 1)), zi = 1, ZOOMS = [0.75, 1, 1.25, 1.5, 2];
    var kind = o.type === 'pptx' ? 'slide' : o.type === 'xlsx' ? 'sheet' : 'page', word = { slide: 'Slide', sheet: 'Sheet', page: 'Page' }[kind];
    var uid = 'dv' + (++count), seed = o.id || o.name || uid, secs = (o.sections || []).slice().sort(function (a, b) { return a.p - b.p; });
    var baseName = String(o.title || o.name || 'Document').replace(/\.[a-z0-9]+$/i, '');

    function sectionAt(i) { var cur_ = null, k; for (k = 0; k < secs.length; k++) if (secs[k].p <= i) cur_ = secs[k]; return cur_; }
    function startsSection(i) { return secs.some(function (s) { return s.p === i; }); }
    function titleOf(i) {
      var s = sectionAt(i); if (!s) return i === 1 ? baseName : 'Section ' + (i - 1);
      return s.title;
    }

    function slide(i) {
      var s = seed + ':s' + i;
      if (i === 1) return '<div class="dvp__cover"><div class="dvp__eyebrow">' + U.esc(o.eyebrow || '') + '</div><div class="dvp__h1">' + U.esc(baseName) + '</div><div class="dvp__sub">' + U.esc(o.sub || '') + '</div></div>';
      if (i === n && n > 2) return '<div class="dvp__h2">Key takeaways</div>' + list(3, s) + '<div class="dvp__tag">End of deck</div>';
      var v = M.hash(s) % 3, head = '<div class="dvp__h2">' + U.esc(titleOf(i)) + '</div>', sec = sectionAt(i), part = sec ? i - sec.p : 0;
      var tag = part > 0 ? '<div class="dvp__tag">Continued</div>' : '';
      if (startsSection(i)) return '<div class="dvp__section"><div class="dvp__eyebrow">Section</div><div class="dvp__h1">' + U.esc(titleOf(i)) + '</div></div>';
      if (v === 0) return head + list(4 + (M.hash(s + 'n') % 2), s) + tag;
      if (v === 1) return head + '<div class="dvp__cols">' + list(4, s) + chart(s) + '</div>' + tag;
      return head + '<div class="dvp__callout">' + bars(2, s + 'q', 62, 92) + '</div><div class="dvp__chips"><span>' + bars(1, s + 'a', 60, 100) + '</span><span>' + bars(1, s + 'b', 60, 100) + '</span><span>' + bars(1, s + 'c', 60, 100) + '</span></div>' + tag;
    }
    function pageDoc(i) {
      var s = seed + ':p' + i, mark = o.watermark ? '<span>' + U.esc(o.watermark) + '</span>' : '<span></span>';
      var foot = '<div class="dvp__foot">' + mark + '<span class="mono">' + i + '</span></div>';
      if (i === 1) return '<div class="dvp__cover dvp__cover--doc"><div class="dvp__eyebrow">' + U.esc(o.eyebrow || '') + '</div><div class="dvp__h1">' + U.esc(baseName) + '</div><div class="dvp__sub">' + U.esc(o.sub || '') + '</div><div class="dvp__rule"></div></div>' + foot;
      var top = '<div class="dvp__run"><span>' + U.esc(baseName.length > 40 ? baseName.slice(0, 38) + '...' : baseName) + '</span><span>' + U.esc((sectionAt(i) || {}).title || '') + '</span></div>';
      var body = '';
      if (startsSection(i)) body += '<div class="dvp__h2 dvp__h2--chap">' + U.esc(titleOf(i)) + '</div>';
      body += para(5 + (M.hash(s) % 3), s + 'a');
      if (M.hash(s + 'k') % 4 === 0) body += '<div class="dvp__box"><div class="dvp__boxh">Key point</div>' + bars(2, s + 'b', 70, 96) + '</div>'; else body += para(4 + (M.hash(s + 'x') % 3), s + 'b');
      body += para(5, s + 'c'); if (M.hash(s + 'f') % 5 === 0) body += chart(s);
      return top + '<div class="dvp__body">' + body + '</div>' + foot;
    }
    function sheet() {
      var rows = '', r, c, heads = ['Item', 'Week 1', 'Week 2', 'Week 3', 'Week 4', 'Total'];
      for (r = 0; r < 12; r++) { rows += '<tr>'; for (c = 0; c < 6; c++) rows += r === 0 ? '<th>' + heads[c] + '</th>' : '<td>' + (c === 0 ? 'Topic ' + r : c === 5 ? '' : (M.hash(seed + r + ':' + c) % 90) + 10) + '</td>'; rows += '</tr>'; }
      return '<table class="dvp__sheet">' + rows + '</table>';
    }
    function pageInner(i) { return kind === 'slide' ? slide(i) : kind === 'sheet' ? sheet() : pageDoc(i); }
    function label(i) { return word + ' ' + i + ' of ' + n + (kind !== 'sheet' ? ': ' + titleOf(i) : ''); }

    var root = document.createElement('div'); root.className = 'dv'; root.tabIndex = 0; root.setAttribute('role', 'group'); root.setAttribute('aria-label', 'Reading ' + (o.name || baseName));
    root.innerHTML =
      '<div class="dv__bar"><div class="dv__nav">' +
        '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dv="prev" aria-label="Previous ' + kind + '">' + U.i('chevron-left', 'lucide--sm') + '</button>' +
        '<span class="dv__count"><label class="sr-only" for="' + uid + 'j">Go to ' + kind + '</label><input class="dv__jump mono" id="' + uid + 'j" inputmode="numeric" autocomplete="off" value="' + cur + '"' + (n === 1 ? ' disabled' : '') + '><span class="muted">of ' + n + '</span></span>' +
        '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dv="next" aria-label="Next ' + kind + '">' + U.i('chevron-right', 'lucide--sm') + '</button></div>' +
      '<span class="dv__name truncate" title="' + U.esc(o.name || '') + '">' + U.esc(o.name || baseName) + '</span><span class="grow"></span>' +
      '<div class="dv__tools"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-dv="zout" aria-label="Zoom out">' + U.i('zoom-out', 'lucide--sm') + '</button><span class="dv__zoom mono" data-dv-zoom aria-live="polite">100%</span><button type="button" class="btn btn--sm btn--icon btn--ghost" data-dv="zin" aria-label="Zoom in">' + U.i('zoom-in', 'lucide--sm') + '</button>' +
        '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dv="full" aria-label="Full screen" aria-pressed="false">' + U.i('maximize', 'lucide--sm') + '</button>' +
        (o.download ? '<button type="button" class="btn btn--sm" data-dv="dl">' + U.i('download', 'lucide--sm') + 'Download</button>' : '') + '</div></div>' +
      (o.banner ? '<div class="dv__banner">' + U.i('info', 'lucide--sm') + '<span>' + U.esc(o.banner) + '</span></div>' : '') +
      '<div class="dv__canvas"><div class="dvp dvp--' + kind + '" role="img" aria-label=""></div></div>' +
      '<div class="dv__foot"><label class="sr-only" for="' + uid + 'r">Scrub through the ' + (kind === 'slide' ? 'deck' : 'document') + '</label><input type="range" class="dv__range" id="' + uid + 'r" min="1" max="' + n + '" value="' + cur + '"' + (n === 1 ? ' disabled' : '') + '><span class="muted dv__demo">Demo pages. The real app shows the real file.</span></div>' +
      '<div class="sr-only" aria-live="polite" data-dv-live></div>';
    host.innerHTML = ''; host.appendChild(root); U.icons();

    var pg = root.querySelector('.dvp'), jump = root.querySelector('.dv__jump'), range = root.querySelector('.dv__range'), live = root.querySelector('[data-dv-live]'), zl = root.querySelector('[data-dv-zoom]'), canvas = root.querySelector('.dv__canvas');
    function paint(announce) {
      pg.innerHTML = '<div class="dvp__in">' + pageInner(cur) + '</div>'; pg.setAttribute('aria-label', label(cur)); canvas.scrollTop = 0; canvas.scrollLeft = 0;
      jump.value = cur; range.value = cur;
      root.querySelector('[data-dv="prev"]').disabled = cur <= 1; root.querySelector('[data-dv="next"]').disabled = cur >= n;
      if (announce) live.textContent = label(cur);
      if (o.onPage) o.onPage(cur, n);
    }
    function go(i, announce) { i = Math.max(1, Math.min(n, Math.round(+i) || 1)); if (i === cur && pg.innerHTML) { jump.value = cur; return; } cur = i; paint(announce !== false); }
    function zoom(d) { zi = Math.max(0, Math.min(ZOOMS.length - 1, zi + d)); root.style.setProperty('--z', ZOOMS[zi]); zl.textContent = Math.round(ZOOMS[zi] * 100) + '%'; }
    var fsBtn = root.querySelector('[data-dv="full"]');
    function full(on) {
      on = on == null ? !root.classList.contains('dv--full') : on; root.classList.toggle('dv--full', on); document.body.classList.toggle('dv-lock', on);
      fsBtn.setAttribute('aria-pressed', String(on)); fsBtn.setAttribute('aria-label', on ? 'Exit full screen' : 'Full screen'); fsBtn.innerHTML = U.i(on ? 'minimize' : 'maximize', 'lucide--sm'); U.icons(); fsBtn.focus();
    }
    root.addEventListener('click', function (e) {
      var b = e.target.closest('[data-dv]'); if (!b || b.disabled) { if (!e.target.closest('input, button')) root.focus({ preventScroll: true }); return; }
      var a = b.dataset.dv;
      if (a === 'prev') go(cur - 1); else if (a === 'next') go(cur + 1); else if (a === 'zin') zoom(1); else if (a === 'zout') zoom(-1);
      else if (a === 'full') full(); else if (a === 'dl' && o.download) o.download();
    });
    jump.addEventListener('change', function () { go(jump.value); });
    jump.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); go(jump.value); } e.stopPropagation(); if (e.key === 'Escape' && root.classList.contains('dv--full')) full(false); });
    jump.addEventListener('focus', function () { jump.select(); });
    range.addEventListener('input', function () { go(range.value, false); });
    root.addEventListener('keydown', function (e) {
      if (e.target.tagName === 'INPUT' && e.target !== range) return;
      var k = e.key, handled = true;
      if (k === 'ArrowRight' || k === 'PageDown') go(cur + 1); else if (k === 'ArrowLeft' || k === 'PageUp') go(cur - 1);
      else if (k === 'Home') go(1); else if (k === 'End') go(n);
      else if (k === '+' || k === '=') zoom(1); else if (k === '-') zoom(-1);
      else if ((k === 'f' || k === 'F') && !e.ctrlKey && !e.metaKey) full();
      else if (k === 'Escape' && root.classList.contains('dv--full')) full(false);
      else handled = false;
      if (handled) e.preventDefault();
    });
    paint(false);
    return {
      el: root, go: function (i) { go(i); }, page: function () { return cur; }, pages: function () { return n; },
      destroy: function () { document.body.classList.remove('dv-lock'); host.innerHTML = ''; }
    };
  };
})();
