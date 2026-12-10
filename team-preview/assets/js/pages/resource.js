/* Student: one resource. What it is, what is inside (free samples open, the rest locked until owned), the price with a sale or a
   promo code, and the files once it is in the library. */
(function () {
  'use strict';
  var M = MOCK, U = UW, SL = window.SL;
  var id = U.qs('r'), r = M.getResource(id), preview = !!U.qs('preview');
  U.shell({ role: 'student', active: 'resources', crumbs: [['Resources', 'resources.php'], [r ? r.title : 'Resource not found']] });
  var page = document.getElementById('page');
  if (!r || (r.status !== 'published' && !preview)) {
    page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">We could not find that resource</h1><p>It may have been renamed or removed.</p><a class="btn btn--primary" href="resources.php">Back to resources</a></div>'; U.icons(); return;
  }
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  var owned = M.ownsResource(r.id), free = r.price === 0, draft = r.status === 'draft';
  var sale = free || owned ? null : M.saleFor(r.id), applied = null, codeOpen = false, lastMsg = null;
  function due() { return applied ? applied.price : sale ? sale.price : r.price; }
  var cats = r.categories.slice(1);

  // Delivery: students can READ every viewable file (pdf, slides, Word, e-book, sheet) in the platform and, unless staff chose
  // "view online only", DOWNLOAD it too. A file the browser cannot show (zip, Anki deck) is always downloadable.
  var onlineOnly = r.delivery === 'online';
  function canDl(f) { return !onlineOnly || !U.canView(f.type); }
  var reading = null, viewer = null;
  function files() {
    return '<ul class="flist flist--full" id="files">' + r.files.map(function (f) {
      var open = owned || (f.sample && !free), act;
      if (owned) act = (U.canView(f.type) ? '<button type="button" class="btn btn--sm' + (reading === f.id ? ' btn--primary' : '') + '" data-view="' + f.id + '" aria-pressed="' + (reading === f.id) + '">' + U.i('book-open', 'lucide--sm') + (reading === f.id ? 'Reading' : 'Read online') + '</button>' : '') + (canDl(f) ? '<button type="button" class="btn btn--sm" data-dl="' + f.id + '" aria-label="Download ' + U.esc(f.name) + '">' + U.i('download', 'lucide--sm') + 'Download</button>' : '');
      else if (f.sample && !free) act = '<span class="badge badge--ok">Free sample</span><button type="button" class="btn btn--sm' + (reading === f.id ? ' btn--primary' : '') + '" data-view="' + f.id + '">' + U.i('eye', 'lucide--sm') + (reading === f.id ? 'Reading' : 'Preview') + '</button>';
      else act = '<span class="ls-state is-locked" title="' + (free ? 'Add it to your library to open' : 'Unlocks when you buy') + '">' + U.i('lock') + '</span>';
      return '<li class="frow frow--full' + (open ? '' : ' is-locked') + '">' + U.fileTile(f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta" style="display:block">' + M.sizeStr(f.kb) + ' &middot; ' + U.esc(U.fileKind(f.type)) + '</span></span><span class="row row--tight row--wrap" style="justify-content:flex-end">' + act + '</span></li>';
    }).join('') + '</ul>';
  }
  var site = r.url ? '<a class="small-link cprev__site" href="' + U.esc(r.url) + '" target="_blank" rel="noopener">View on usmlewise.com' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '';
  page.innerHTML =
    (draft ? '<div class="draftbar">' + U.i('eye-off') + '<div class="grow"><strong>Draft preview.</strong> This is what students will see once it is published. Right now they cannot find it.</div><div class="draftbar__acts"><a class="btn btn--sm" href="' + U.base.staff + 'resource.php?r=' + r.id + '">' + U.i('arrow-left', 'lucide--sm') + 'Back to the editor</a></div></div>' : '') +
    '<section class="panel cprev__card" aria-labelledby="rH"><div class="cprev__img">' + U.courseThumb(r) + '</div><div class="cprev__info">' +
      '<div class="eyebrow">' + U.esc(r.type) + ' &middot; ' + U.esc(r.exam) + '</div><h1 class="page-title" id="rH" style="margin-top:6px">' + U.esc(r.title) + '</h1><p class="cprev__lede">' + U.esc(r.blurb) + '</p>' +
      '<ul class="cprev__facts"><li>' + U.i('files', 'lucide--sm') + plural(r.files.length, 'file') + ', ' + M.sizeStr(M.totalKb(r)) + '</li><li>' + U.i(onlineOnly ? 'book-open' : 'download', 'lucide--sm') + (onlineOnly ? 'Read in the platform' : 'Read online or download') + '</li>' + (r.watermark ? '<li>' + U.i('shield-check', 'lucide--sm') + 'Your name is on every page</li>' : '') + '</ul>' +
      (owned ? '<div class="cprev__buy"><span class="badge badge--ok">' + U.i('check', 'lucide--sm') + 'In your library</span><a class="btn btn--primary btn--lg" href="#files">Open the files</a>' + site + '</div>'
        : '<div class="cprev__buy"><div class="cprev__pricebox" id="priceBox"></div><button type="button" class="btn btn--primary btn--lg" id="buy">' + (free ? 'Add to my library' : 'Buy') + '</button>' + site + '</div>' + (free ? '' : '<div class="cprev__code" id="codeBox"></div>')) +
    '</div></section>' +
    '<div class="cprev"><section class="cprev__sec"><h2 class="section-title">' + (owned ? 'Your files' : 'What is inside') + '</h2>' + '<div id="reader" hidden></div>' + (owned ? '' : '<p class="muted" style="font-size:13px;margin:0 0 var(--s-3)">' + (free ? 'Everything opens once you add it to your library.' : (r.files.some(function (f) { return f.sample; }) ? 'Free samples open now. The rest unlocks when you buy.' : 'The files unlock when you buy.')) + '</p>') + files() + (owned && r.watermark ? '<p class="hint" style="margin-top:8px">Each copy is stamped with your name and email on every page.</p>' : '') + '</section>' +
    (r.about ? '<section class="cprev__sec"><h2 class="section-title">About</h2><p>' + U.esc(r.about) + '</p></section>' : '') +
    (r.inside.length ? '<section class="cprev__sec"><h2 class="section-title">What you get</h2><ul class="checks">' + r.inside.map(function (t) { return '<li>' + U.i('check') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul></section>' : '') +
    '<section class="cprev__sec"><h2 class="section-title">Categories</h2><div class="row row--tight row--wrap"><span class="badge badge--accent">' + U.esc(r.exam) + ' &middot; main</span>' + cats.map(function (k) { return '<span class="badge badge--outline">' + U.esc(k) + '</span>'; }).join('') + '</div></section>' +
    (r.authors.length ? '<section class="cprev__sec"><h2 class="section-title">' + (r.authors.length > 1 ? 'Authors' : 'Author') + '</h2><ul class="mentors">' + r.authors.map(function (m) { return '<li class="row"><span class="avatar" aria-hidden="true">' + U.esc(m.replace(/^Dr\.\s*/, '').split(' ').map(function (w) { return w.charAt(0); }).join('')) + '</span><div><div style="font-weight:600">' + U.esc(m) + '</div><div class="muted" style="font-size:13px">USMLE Wise</div></div></li>'; }).join('') + '</ul></section>' : '') + '</div>';

  /* ----- price: normal, on sale, or with a promo code (same rules as a course) ----- */
  function paintPrice() {
    var host = document.getElementById('priceBox'); if (!host) return; var cur = due(), was = applied || sale ? r.price : null;
    host.innerHTML = '<div class="cprev__price' + (free ? ' cprev__price--free' : '') + '">' + (free ? 'Free' : U.money(cur)) + '</div>' + (was != null ? '<s class="cprev__was">' + U.money(was) + '</s>' : '') +
      (sale && !applied ? '<span class="sale-tag">' + U.esc(sale.promo.name) + ', ends ' + U.esc(U.fmt.short(sale.promo.end)) + '</span>' : '') + (applied ? '<span class="sale-tag">' + U.esc(applied.promo.code) + ' applied</span>' : '');
  }
  var MSG = {
    empty: function () { return 'Enter a promo code.'; }, unknown: function () { return 'We do not recognize that code. Check the spelling and try again.'; },
    ended: function (x) { return 'This code expired on ' + U.fmt.date(x.promo.end) + '.'; }, scheduled: function (x) { return 'This code is not active yet. It starts ' + U.fmt.date(x.promo.start) + '.'; },
    paused: function () { return 'This code is not valid right now.'; }, 'used up': function () { return 'This code has reached its limit and cannot be used any more.'; },
    course: function (x) { return 'This code does not apply to ' + r.title + '. It works for ' + U.offerWhere(x.promo) + '.'; }, first: function () { return 'This code is for first purchases only, and you have already bought something.'; },
    sale: function (x) { return x.sale.promo.name + ' is already a lower price (' + U.money(x.sale.price) + ') than this code would give, so the code was not used.'; }
  };
  function paintCode() {
    var host = document.getElementById('codeBox'); if (!host) return;
    if (applied) { host.innerHTML = '<div class="cprev__ok" role="status">' + U.i('circle-check', 'lucide--sm') + '<span><b>' + U.esc(applied.promo.code) + '</b> takes ' + U.money(applied.saved) + ' off.</span><button type="button" class="small-link" id="codeRemove">Remove</button></div>'; U.icons(); return; }
    host.innerHTML = '<button type="button" class="small-link cprev__codebtn" id="codeToggle" aria-expanded="' + codeOpen + '" aria-controls="codeForm">' + U.i('ticket-percent', 'lucide--sm') + 'Have a promo code?</button><form id="codeForm" class="cprev__codeform" novalidate' + (codeOpen ? '' : ' hidden') + '><label for="codeIn" class="sr-only">Promo code</label><input class="input" id="codeIn" autocomplete="off" spellcheck="false" maxlength="20" placeholder="Enter code" aria-describedby="codeMsg"' + (lastMsg ? ' aria-invalid="true"' : '') + '><button type="submit" class="btn">Apply</button></form><div class="cprev__codemsg" id="codeMsg" role="status" aria-live="polite">' + (lastMsg ? U.esc(lastMsg) : '') + '</div>'; U.icons();
  }
  function applyCode(raw) {
    var x = SL.check(raw, r.id, { hasPurchases: Object.keys(M.STUDENT.enrolled).length > 0 || M.libraryIds().length > 0 });
    if (x.ok) { applied = x; lastMsg = null; paintPrice(); paintCode(); document.getElementById('codeRemove').focus(); return; }
    lastMsg = MSG[x.reason](x); paintCode(); var inp = document.getElementById('codeIn'); inp.value = String(raw || '').trim().toUpperCase(); inp.focus(); inp.select();
  }
  if (!owned) {
    paintPrice(); paintCode();
    var cb = document.getElementById('codeBox');
    if (cb) {
      cb.addEventListener('click', function (e) { if (e.target.closest('#codeToggle')) { codeOpen = !codeOpen; paintCode(); if (codeOpen) document.getElementById('codeIn').focus(); } else if (e.target.closest('#codeRemove')) { applied = null; lastMsg = null; codeOpen = true; paintPrice(); paintCode(); document.getElementById('codeIn').focus(); } });
      cb.addEventListener('submit', function (e) { e.preventDefault(); applyCode(document.getElementById('codeIn').value); });
    }
    document.getElementById('buy').addEventListener('click', function () {
      if (draft) { U.toast('This is a draft preview. Students can buy it once it is published.', { icon: 'eye-off', ms: 5000 }); return; }
      if (free) { var add = U.store.get('libAdd', []); if (add.indexOf(r.id) < 0) add.push(r.id); U.store.set('libAdd', add); location.href = U.resourceUrl(r.id) + '&added=1'; return; }
      U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in, and charge ' + U.money(due()) + (applied ? ' with ' + applied.promo.code : sale ? ' (' + sale.promo.name + ')' : '') + '. The files then appear here, in your library.', { icon: 'credit-card', ms: 6800 });
    });
  }
  // Reading a file (a free sample before buying, any viewable file once owned) opens the viewer above the list.
  // Downloading only says what would happen: the demo has no real files.
  function fileById(id) { return r.files.filter(function (x) { return x.id === id; })[0]; }
  function stamp() { return owned && r.watermark ? M.STUDENT.name + ' \u00b7 ' + M.STUDENT.email : null; }
  function dlToast(f) { U.toast('Downloading \u201c' + f.name + '\u201d (demo).' + (r.watermark ? ' The real file is stamped with your name and email.' : ''), { icon: 'download', ms: 5200 }); }
  function closeReader() { reading = null; if (viewer) { viewer.destroy(); viewer = null; } document.getElementById('reader').hidden = true; document.getElementById('reader').innerHTML = ''; repaintFiles(); }
  function openReader(id, focus) {
    var f = fileById(id); if (!f) return; reading = id; var host = document.getElementById('reader');
    host.hidden = false; host.innerHTML = '<div class="reader"><div class="row row--between" style="margin-bottom:var(--s-2)"><h3 class="reader__h">' + (owned ? 'Reading' : 'Free sample') + '</h3><button type="button" class="btn btn--sm btn--ghost" id="closeReader">' + U.i('x', 'lucide--sm') + 'Close</button></div><div id="readerHost"></div></div>'; U.icons();
    if (viewer) viewer.destroy();
    viewer = U.DocViewer(document.getElementById('readerHost'), { id: r.id + '.' + f.id, name: f.name, type: f.type, kb: f.kb, eyebrow: r.type, title: f.name.replace(/\.[a-z0-9]+$/i, ''), sub: (r.authors[0] || 'USMLE Wise') + ' \u00b7 ' + r.title, watermark: stamp(),
      banner: owned ? null : 'This is a free sample. The rest of the files unlock when you buy.', download: owned && canDl(f) ? function () { dlToast(f); } : null });
    repaintFiles(); if (focus !== false) { host.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); viewer.el.focus({ preventScroll: true }); }
  }
  function repaintFiles() { var ul = document.getElementById('files'); if (!ul) return; var t = document.createElement('div'); t.innerHTML = files(); ul.replaceWith(t.firstChild); U.icons(); }
  document.getElementById('page').addEventListener('click', function (e) {
    var v = e.target.closest('[data-view]'), d = e.target.closest('[data-dl]'), c = e.target.closest('#closeReader');
    if (v) { if (reading === v.dataset.view) closeReader(); else openReader(v.dataset.view); }
    else if (d) dlToast(fileById(d.dataset.dl));
    else if (c) closeReader();
  });
  if (U.qs('read') && fileById(U.qs('read')) && (owned || fileById(U.qs('read')).sample) && U.canView(fileById(U.qs('read')).type)) openReader(U.qs('read'), false);
  if (U.qs('added')) U.toast('Added to your library', { icon: 'circle-check' });
  U.icons();
})();
