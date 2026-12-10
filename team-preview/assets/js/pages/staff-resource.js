/* Staff: resource editor. Details, files (upload, free samples), delivery and protection, price, and the page students see.
   New and existing resources use the same page. Nothing is visible to students until it is published. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var rid = U.qs('r'), rec = rid ? M.getResource(rid) : null, isNew = !rec;
  U.shell({ role: 'staff', active: 'resources', crumbs: [['Resources', 'resources.php'], [rec ? rec.title : 'New resource']] });
  var page = document.getElementById('page');
  var INSTR = M.MENTORS.filter(function (m) { return m.status === 'active'; }).map(function (m) { return m.name; });
  var PHOTOS = [['step1-crash', 'Step 1 Crash Course'], ['step2-crash', 'Step 2 CK Crash Course'], ['step3-crash', 'Step 3 Crash Course'], ['step1-plan', 'Step 1 Study Plan Workshop'], ['interview-prep', 'Interview Prep Intensive'], ['eras-cv', 'CV and ERAS Masterclass'], ['research-wise', 'Research Wise']].map(function (p) { return { src: 'assets/img/courses/' + p[0] + '.webp', from: p[1] }; });
  var d = null, dirty = 0, uploads = {}, seq = 0, confirm = null;
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }

  function blank() { return { id: null, title: '', blurb: '', type: 'Textbook', cats: [], main: '', photo: null, files: [], delivery: 'both', watermark: true, price: 'paid', amount: '', about: '', inside: [''], authors: [INSTR[0]], url: '' }; }
  function toDraft(r) { return { id: r.id, title: r.title, blurb: r.blurb, type: r.type, cats: r.categories.slice(), main: r.categories[0] || '', photo: r.photo, files: r.files.map(function (f) { return { id: f.id, name: f.name, type: f.type, kb: f.kb, sample: !!f.sample }; }), delivery: r.delivery === 'online' ? 'online' : 'both', watermark: !!r.watermark, price: r.price === 0 ? 'free' : 'paid', amount: r.price ? String(r.price) : '', about: r.about || '', inside: r.inside.length ? r.inside.slice() : [''], authors: r.authors.slice(), url: r.url || '' }; }
  function mainCat() { return d.cats.indexOf(d.main) > -1 ? d.main : d.cats[0] || ''; }
  function mark(n) { dirty += (n || 1); paintBar(); }
  function priceNum() { return d.price === 'free' ? 0 : Math.round(+d.amount || 0); }
  function previewObj() {
    var cats = d.cats.length ? [mainCat()].concat(d.cats.filter(function (k) { return k !== mainCat(); })) : [];
    return { id: 'preview', title: d.title.trim(), blurb: d.blurb.trim(), type: d.type, categories: cats, photo: d.photo, price: d.price === 'free' ? 0 : (d.amount ? priceNum() : '–'), files: d.files, short: d.title.trim() || 'Resource title', format: d.type, exam: cats[0] || 'Category', isResource: true };
  }

  /* ---------- saving (browser only) ---------- */
  function fields(status) {
    var cats = [mainCat()].concat(d.cats.filter(function (k) { return k !== mainCat(); }));
    return { title: d.title.trim(), blurb: d.blurb.trim(), type: d.type, categories: cats, photo: d.photo || null, price: priceNum(), files: d.files.filter(function (f) { return !(f.id in uploads); }).map(function (f) { return { id: f.id, name: f.name, type: f.type, kb: f.kb, sample: !!f.sample && priceNum() > 0 }; }),
      delivery: d.delivery, watermark: !!d.watermark, about: d.about.trim(), inside: d.inside.map(function (t) { return t.trim(); }).filter(Boolean), authors: d.authors.slice(), url: d.url.trim(), status: status, updated: M.TODAY };
  }
  function persist(id, patch, created) {
    if (created) { var made = U.store.get('resources', []); made.push(patch); U.store.set('resources', made); return; }
    var r = M.getResource(id);
    if (r && r.created) { var made2 = U.store.get('resources', []); made2.forEach(function (x) { if (x.id === id) Object.keys(patch).forEach(function (k) { x[k] = patch[k]; }); }); U.store.set('resources', made2); }
    else { var e = U.store.get('resEdits', {}); e[id] = e[id] || {}; Object.keys(patch).forEach(function (k) { e[id][k] = patch[k]; }); U.store.set('resEdits', e); }
  }
  function slug(t) { var b = t.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 36).replace(/-+$/, '') || 'resource', id = 'res-' + b, k = 2; while (M.getResource(id) || M.getProduct(id)) id = 'res-' + b + '-' + (k++); return id; }

  /* ---------- checks ---------- */
  function errorsFor(forPublish) {
    var e = {}, t = d.title.trim();
    if (t.length < 3) e.title = t ? 'Use at least 3 characters.' : 'Give the resource a title.';
    else if (M.RESOURCES.some(function (r) { return r.id !== d.id && r.title.toLowerCase() === t.toLowerCase(); })) e.title = 'There is already a resource called “' + t + '”.';
    if (!d.blurb.trim()) e.blurb = 'Add a one-line description. Students read it on the card.';
    if (!d.cats.length) e.cats = 'Pick at least one category.';
    if (d.price === 'paid' && !(+d.amount >= 1)) e.amount = 'Enter a price of at least $1, or choose Free.';
    if (d.url.trim() && !/^https?:\/\/[^\s/]+\.[^\s]+$/.test(d.url.trim())) e.url = 'Use a full web address that starts with https://';
    if (forPublish) {
      if (!d.files.length) e.files = 'Upload at least one file before publishing.';
      else if (Object.keys(uploads).length) e.files = 'Wait for the uploads to finish.';
    }
    return e;
  }
  function inputFor(k) { return { title: U.$('#r-title'), blurb: U.$('#r-blurb'), cats: U.$('[data-cat]'), amount: U.$('#r-amount'), url: U.$('#r-url'), files: U.$('#drop') }[k]; }
  function showErrors(e) {
    U.$$('.nc-err', page).forEach(function (x) { x.textContent = ''; }); U.$$('[aria-invalid="true"]', page).forEach(function (x) { x.removeAttribute('aria-invalid'); });
    var first = null; Object.keys(e).forEach(function (k) { var b = document.getElementById('e-' + k); if (b) b.textContent = e[k]; var el = inputFor(k); if (el) { if (k !== 'cats' && k !== 'files') el.setAttribute('aria-invalid', 'true'); if (!first) first = el; } });
    if (first) { first.focus(); first.scrollIntoView({ block: 'center' }); } return !first;
  }
  function clearErr(k) { var b = document.getElementById('e-' + k); if (b) b.textContent = ''; }
  function err(id) { return '<div class="nc-err" id="e-' + id + '" aria-live="polite"></div>'; }

  /* ---------- page ---------- */
  function catChips() { return M.CATEGORIES.map(function (k) { return '<button type="button" class="chip" data-cat="' + U.esc(k) + '" aria-pressed="' + (d.cats.indexOf(k) > -1) + '">' + U.esc(k) + '</button>'; }).join(''); }
  function mainRow() { return d.cats.length > 1 ? '<div class="row row--tight" style="margin-top:var(--s-3)"><label for="r-main" style="font-size:13px">Main category</label><select class="select" id="r-main" style="width:auto">' + d.cats.map(function (k) { return '<option' + (k === mainCat() ? ' selected' : '') + '>' + U.esc(k) + '</option>'; }).join('') + '</select></div>' : ''; }
  function photoTiles() {
    var up = d.photo && /^data:/.test(d.photo);
    return '<button type="button" class="nc-photo nc-photo--card" data-photo="" aria-pressed="' + !d.photo + '"><span class="nc-photo__card">' + U.esc(d.title.trim() || 'Title card') + '</span><span class="nc-photo__lbl">Title card</span></button>' +
      PHOTOS.map(function (p) { return '<button type="button" class="nc-photo" data-photo="' + p.src + '" aria-pressed="' + (d.photo === p.src) + '" aria-label="Photo used by ' + U.esc(p.from) + '"><img src="' + U.photoSrc(p.src) + '" alt="" loading="lazy"></button>'; }).join('') +
      '<button type="button" class="nc-photo nc-photo--up" id="photoUp" aria-pressed="' + !!up + '">' + (up ? '<img src="' + d.photo + '" alt=""><span class="nc-photo__lbl">Replace</span>' : U.i('upload') + '<span class="nc-photo__lbl">Upload</span>') + '</button>';
  }
  function fileRow(f, i) {
    var up = f.id in uploads, free = d.price === 'free';
    return '<li class="frow frow--edit' + (up ? ' is-up' : '') + '" data-fid="' + f.id + '">' + U.fileTile(f.type, true) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta" style="display:block">' + (up ? '<span class="row row--tight" style="max-width:240px"><span class="progress grow"><span style="width:' + Math.round(uploads[f.id]) + '%"></span></span><span class="pct">' + Math.round(uploads[f.id]) + '%</span></span>' : M.sizeStr(f.kb) + ' &middot; ' + U.esc(U.fileKind(f.type))) + '</span></span>' +
      (up ? '' : '<label class="row row--tight frow__sample" title="' + (free ? 'Everything in a free resource can be opened' : 'Students can open this file before they buy') + '"><input type="checkbox" class="switch" data-sample="' + f.id + '"' + (f.sample && !free ? ' checked' : '') + (free ? ' disabled' : '') + ' aria-label="Free sample: ' + U.esc(f.name) + '"><span style="font-size:12.5px">Free sample</span></label>') +
      '<span class="row row--tight"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-mv="-1" data-fid="' + f.id + '" aria-label="Move up"' + (i === 0 ? ' disabled' : '') + '>' + U.i('arrow-up', 'lucide--sm') + '</button><button type="button" class="btn btn--sm btn--icon btn--ghost" data-mv="1" data-fid="' + f.id + '" aria-label="Move down"' + (i === d.files.length - 1 ? ' disabled' : '') + '>' + U.i('arrow-down', 'lucide--sm') + '</button><button type="button" class="btn btn--sm btn--ghost" data-rm="' + f.id + '" aria-label="Remove ' + U.esc(f.name) + '">' + U.i('x', 'lucide--sm') + 'Remove</button></span></li>';
  }
  function renderFiles() {
    var host = document.getElementById('files'); if (!host) return;
    var kb = d.files.reduce(function (n, f) { return n + f.kb; }, 0);
    host.innerHTML = d.files.length ? '<ul class="flist">' + d.files.map(fileRow).join('') + '</ul><div class="hint" style="margin-top:6px">' + plural(d.files.length, 'file') + ', ' + M.sizeStr(kb) + ' in total.</div>' : '<div class="nc-empty">No files yet. Add the textbook, the question bank or the templates here.</div>';
    U.icons();
  }
  function render() {
    var e = rec;
    page.innerHTML = '<div class="page-head"><div><div class="eyebrow">Resource</div><h1 class="page-title" style="margin-top:6px" id="pgT">' + U.esc(isNew ? 'New resource' : d.title || 'Untitled resource') + '</h1></div><div class="row">' + (isNew ? '' : '<a class="btn" href="' + U.base.student + 'resource.php?r=' + rec.id + '&preview=1">' + U.i('eye') + 'Preview as student</a>') + '</div></div>' +
      (isNew ? '' : '<div id="statusbar"></div>') +
      '<div class="nc-grid"><div class="nc-main stack" style="gap:var(--s-4)">' +
      '<section class="panel" aria-labelledby="dH"><div class="panel__head"><h2 class="section-title" id="dH" style="font-size:var(--fs-4)">Details</h2></div><div class="panel--pad nc-body">' +
        '<div class="field"><label for="r-title">Title</label><input class="input" id="r-title" maxlength="90" autocomplete="off" value="' + U.esc(d.title) + '" placeholder="For example: High-Yield Biostatistics Handbook" aria-describedby="e-title">' + err('title') + '</div>' +
        '<div class="field"><label for="r-blurb">One-line description</label><textarea class="textarea" id="r-blurb" rows="2" maxlength="160" style="min-height:64px" placeholder="What students get, in one sentence" aria-describedby="e-blurb">' + U.esc(d.blurb) + '</textarea><div class="row row--between hint"><span>Shown on the card and at the top of its page.</span><span class="mono" id="bN">' + d.blurb.length + '/160</span></div>' + err('blurb') + '</div>' +
        '<div class="field" style="max-width:320px"><label for="r-type">Type</label><select class="select" id="r-type">' + M.RESOURCE_TYPES.map(function (t) { return '<option' + (t === d.type ? ' selected' : '') + '>' + U.esc(t) + '</option>'; }).join('') + '</select></div>' +
        '<div class="field"><span class="label" id="catL">Categories</span><div class="row row--tight row--wrap" role="group" aria-labelledby="catL" id="cats">' + catChips() + '</div><div id="mainRow">' + mainRow() + '</div>' + err('cats') + '</div>' +
        '<div class="field"><span class="label" id="phL">Cover <span class="muted" style="font-weight:400">(optional)</span></span><div class="nc-photos" role="group" aria-labelledby="phL" id="photos">' + photoTiles() + '</div><input type="file" id="r-photo" accept="image/jpeg,image/png,image/webp" hidden></div>' +
      '</div></section>' +
      '<section class="panel" aria-labelledby="fH"><div class="panel__head"><h2 class="section-title" id="fH" style="font-size:var(--fs-4)">Files</h2><span class="pct" id="fN"></span></div><div class="panel--pad nc-body">' +
        '<div class="dropzone" id="drop" tabindex="0" role="button" aria-label="Add files" aria-describedby="e-files"><span class="dropzone__ico">' + U.i('upload-cloud', 'lucide--xl') + '</span><div><strong>Drop files here</strong><div class="muted" style="font-size:13px">or <u>choose files</u>. PDF, EPUB, Word, Excel, slides or a ZIP, up to 2 GB each.</div></div></div><input type="file" id="r-files" multiple hidden>' + err('files') +
        '<div id="files"></div><div class="hint">Turn on <b>Free sample</b> for a file people may open before they buy (a first chapter, one sheet). Everything else stays locked until they own it.</div>' +
      '</div></section>' +
      '<section class="panel" aria-labelledby="gH"><div class="panel__head"><h2 class="section-title" id="gH" style="font-size:var(--fs-4)">How students get it</h2></div><div class="panel--pad nc-body">' +
        '<div class="field"><span class="label" id="dlL">Delivery</span><div class="seg" role="group" aria-labelledby="dlL" style="align-self:flex-start"><button type="button" data-dl="both" aria-pressed="' + (d.delivery === 'both') + '">Read online and download</button><button type="button" data-dl="online" aria-pressed="' + (d.delivery === 'online') + '">Read online only</button></div><div class="hint" id="dlHint"></div></div>' +
        '<label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="r-wm" style="margin-top:2px"' + (d.watermark ? ' checked' : '') + '><span><span style="font-weight:550;font-size:var(--fs-3)">Put the student\'s name and email on every page</span><span class="hint" style="display:block">Each copy is stamped for the person who bought it. It does not stop sharing, but it makes leaks traceable.</span></span></label>' +
      '</div></section>' +
      '<section class="panel" aria-labelledby="pH"><div class="panel__head"><h2 class="section-title" id="pH" style="font-size:var(--fs-4)">Price</h2></div><div class="panel--pad nc-body">' +
        '<div class="field"><span class="label" id="prL">Price</span><div class="row row--wrap"><div class="seg" role="group" aria-labelledby="prL"><button type="button" data-price="paid" aria-pressed="' + (d.price === 'paid') + '">Paid</button><button type="button" data-price="free" aria-pressed="' + (d.price === 'free') + '">Free</button></div><div class="nc-money" id="moneyBox"' + (d.price === 'free' ? ' hidden' : '') + '><span aria-hidden="true">$</span><input class="input" id="r-amount" type="number" min="1" step="1" inputmode="numeric" value="' + U.esc(d.amount) + '" placeholder="29" aria-label="Price in US dollars" aria-describedby="e-amount"></div></div>' + err('amount') + '<div class="hint" id="prHint"></div></div>' +
      '</div></section>' +
      '<section class="panel" aria-labelledby="aH"><div class="panel__head"><h2 class="section-title" id="aH" style="font-size:var(--fs-4)">The page students see</h2></div><div class="panel--pad nc-body">' +
        '<div class="field"><label for="r-about">About <span class="muted" style="font-weight:400">(optional)</span></label><textarea class="textarea" id="r-about" rows="4" placeholder="Who it is for and how to use it">' + U.esc(d.about) + '</textarea></div>' +
        '<div class="field"><span class="label" id="inL">What is inside <span class="muted" style="font-weight:400">(optional, up to 8 points)</span></span><ul class="nc-learn" aria-labelledby="inL" id="inside"></ul><button type="button" class="btn btn--sm btn--ghost nc-addl" id="addIn" style="margin-left:16px;align-self:flex-start">' + U.i('plus', 'lucide--sm') + 'Add a point</button></div>' +
        '<div class="field"><span class="label" id="auL">Authors</span><div class="row row--tight row--wrap" role="group" aria-labelledby="auL">' + INSTR.map(function (n) { return '<button type="button" class="chip" data-author="' + U.esc(n) + '" aria-pressed="' + (d.authors.indexOf(n) > -1) + '">' + U.esc(n) + '</button>'; }).join('') + '</div></div>' +
        '<div class="field"><label for="r-url">Website page <span class="muted" style="font-weight:400">(optional)</span></label><input class="input" id="r-url" type="url" inputmode="url" placeholder="https://usmlewise.com/..." value="' + U.esc(d.url) + '" aria-describedby="e-url">' + err('url') + '<div class="hint">Adds a small "View on usmlewise.com" link to the page. Leave it empty if there is no public page.</div></div>' +
      '</div></section>' +
      (isNew ? '' : '<section class="panel panel--pad" id="danger"></section>') +
      '</div><aside class="nc-side" aria-labelledby="cardH"><div class="eyebrow" id="cardH">Preview in Resources</div><div class="nc-card" id="card" inert></div><p class="hint">How the card will look to students. They cannot see it until you publish.</p></aside></div>' +
      '<div class="savebar" id="savebar" hidden role="region" aria-label="Unsaved changes"><span class="savebar__n"></span><span class="grow"></span><button type="button" class="btn btn--ghost" id="discard">Discard</button><button type="button" class="btn btn--primary" id="save">' + (isNew ? 'Create draft' : 'Save changes') + '</button></div>';
    renderFiles(); paintInside(); paintHints(); paintCard(); paintStatus(); paintBar(); U.icons();
  }
  function paintInside() { var ul = document.getElementById('inside'); if (!ul) return; ul.innerHTML = d.inside.map(function (t, i) { return '<li>' + U.i('check', 'lucide--sm') + '<input class="input" data-in="' + i + '" value="' + U.esc(t) + '" placeholder="One thing the student gets, for example: 120 practice problems" aria-label="Point ' + (i + 1) + '"><button type="button" class="btn btn--sm btn--ghost btn--icon" data-rmin="' + i + '" aria-label="Remove point ' + (i + 1) + '">' + U.i('x', 'lucide--sm') + '</button></li>'; }).join(''); var add = document.getElementById('addIn'); if (add) add.hidden = d.inside.length >= 8; U.icons(); }
  function paintHints() {
    var dl = document.getElementById('dlHint'); if (dl) { var stuck = d.files.filter(function (f) { return !U.canView(f.type); }).length; dl.textContent = d.delivery === 'both' ? 'Students can read PDFs, slides, Word files and e-books in the platform, and also download every file they own, as many times as they like.' : 'Students read PDFs, slides and Word files in the platform and there is no download button.' + (stuck ? ' ' + (stuck === 1 ? 'One file here is' : stuck + ' files here are') + ' a zip or another type a browser cannot show, so ' + (stuck === 1 ? 'it' : 'they') + ' can still be downloaded.' : ''); }
    var ph = document.getElementById('prHint'); if (ph) ph.textContent = d.price === 'free' ? 'Free: students add it to their library in one click. No checkout.' : 'Students pay once and keep it. Coupons and sales from Promotions apply to resources too.';
    var fn = document.getElementById('fN'); if (fn) fn.textContent = d.files.length ? plural(d.files.length, 'file') : 'No files';
  }
  function paintCard() { var h = document.getElementById('card'); if (h) { h.innerHTML = U.resourceCard(previewObj(), { preview: true }).replace(/ href="[^"]*"/g, ''); } var t = document.getElementById('pgT'); if (t && !isNew) t.textContent = d.title.trim() || 'Untitled resource'; }
  function paintBar() { var b = document.getElementById('savebar'); if (!b) return; b.hidden = dirty === 0 && !isNew; if (isNew) b.hidden = false; b.querySelector('.savebar__n').textContent = isNew ? 'Not created yet' : dirty + ' unsaved change' + (dirty > 1 ? 's' : ''); }
  function paintStatus() {
    var host = document.getElementById('statusbar'); if (!host || isNew) return; var r = M.getResource(rec.id), sold = r.sold;
    var price = priceNum() ? 'at ' + U.money(priceNum()) : 'as a free resource', h;
    if (confirm === 'pub') h = '<div class="draftbar" role="group" aria-label="Confirm publishing">' + U.i('globe') + '<div class="grow"><strong>Publish ' + U.esc(r.title) + '?</strong> It appears in Resources for every student ' + price + '.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="pubNo">Cancel</button><button type="button" class="btn btn--sm btn--primary" id="pubYes">Publish</button></div></div>';
    else if (confirm === 'del') h = '<div class="draftbar" role="group" aria-label="Confirm deleting">' + U.i('trash-2') + '<div class="grow"><strong>Delete this resource?</strong> The files and the page are removed. This cannot be undone.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="delNo">Cancel</button><button type="button" class="btn btn--sm btn--danger" id="delYes">Delete</button></div></div>';
    else if (r.status === 'draft') h = '<div class="draftbar">' + U.i('eye-off') + '<div class="grow"><strong>Draft.</strong> Students cannot see this resource. Upload the files, check it with Preview as student, then publish it.</div><div class="draftbar__acts">' + (sold ? '' : '<button type="button" class="btn btn--sm btn--ghost" id="delP">Delete</button>') + '<button type="button" class="btn btn--sm btn--primary" id="pubP">' + U.i('globe', 'lucide--sm') + 'Publish resource</button></div></div>';
    else h = '<div class="draftbar draftbar--live">' + U.i('circle-check') + '<div class="grow"><strong>Published.</strong> Students find it in Resources ' + price + '. ' + (r.price ? plural(sold, 'sale') : plural(sold, 'download')) + ' so far.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="unpubP">Unpublish</button></div></div>';
    host.innerHTML = h; U.icons();
    var danger = document.getElementById('danger'); if (danger) danger.innerHTML = '<div class="row row--between row--wrap"><div><div style="font-weight:550;font-size:var(--fs-3)">Remove this resource</div><div class="hint">' + (sold ? 'People already own it, so it cannot be deleted. Unpublish it to stop new sales; owners keep their copy.' : 'Nobody owns it, so it can be deleted.') + '</div></div>' + (sold ? '' : '<button type="button" class="btn btn--sm btn--danger" id="delP2">' + U.i('trash-2', 'lucide--sm') + 'Delete resource</button>') + '</div>';
    U.icons();
  }

  /* ---------- files ---------- */
  function addFiles(list) {
    list.forEach(function (f) {
      var id = 'nf' + Date.now().toString(36) + (++seq); d.files.push({ id: id, name: f.name, type: M.fileKind(f.name), kb: Math.max(1, Math.round(f.size / 1024)), sample: false }); uploads[id] = 0; mark();
      var t = setInterval(function () { uploads[id] = Math.min(100, uploads[id] + 8 + Math.random() * 14); if (uploads[id] >= 100) { clearInterval(t); delete uploads[id]; renderFiles(); } else { var row = U.$('[data-fid="' + id + '"].frow'); if (row) { var bar = row.querySelector('.progress > span'), p = row.querySelector('.pct'); if (bar) bar.style.width = uploads[id] + '%'; if (p) p.textContent = Math.round(uploads[id]) + '%'; } } }, 260);
    });
    clearErr('files'); renderFiles(); paintHints(); paintCard();
    U.toast(plural(list.length, 'file') + ' uploading. Students cannot see it until you publish.', { icon: 'upload' });
  }
  function readPhoto(file) {
    if (!file) return; if (!/^image\//.test(file.type)) { U.toast('Choose an image file (JPG, PNG or WebP)', { icon: 'image-off' }); return; }
    var r = new FileReader(); r.onload = function () { var img = new Image(); img.onload = function () { var w = Math.min(900, img.naturalWidth), h = Math.round(img.naturalHeight * w / img.naturalWidth), cv = document.createElement('canvas'); cv.width = w; cv.height = h; cv.getContext('2d').drawImage(img, 0, 0, w, h); try { d.photo = cv.toDataURL('image/jpeg', 0.8); } catch (x) { d.photo = r.result; } document.getElementById('photos').innerHTML = photoTiles(); paintCard(); mark(); U.toast('Cover added', { icon: 'image' }); }; img.src = r.result; }; r.readAsDataURL(file);
  }

  /* ---------- save / publish / delete ---------- */
  function save(status) {
    var e = errorsFor(status === 'published'); if (!showErrors(e)) { U.toast('One thing still needs fixing', { icon: 'circle-alert' }); return false; }
    if (Object.keys(uploads).length) { U.toast('Wait for the uploads to finish, then save.', { icon: 'loader' }); return false; }
    if (isNew) {
      var rec2 = fields('draft'); rec2.id = slug(d.title.trim()); rec2.sold = 0; persist(null, rec2, true); M.reloadResources(); dirty = 0;
      U.toast('Resource created as a draft', { icon: 'circle-check' }); location.href = 'resource.php?r=' + rec2.id; return true;
    }
    persist(rec.id, fields(status || M.getResource(rec.id).status)); M.reloadResources(); rec = M.getResource(rec.id); d = toDraft(rec); dirty = 0; confirm = null; render(); return true;
  }
  page.addEventListener('input', function (e) {
    var t = e.target; if (!d) return;
    if (t.id === 'r-title') { d.title = t.value; clearErr('title'); mark(); var tc = U.$('.nc-photo__card'); if (tc) tc.textContent = d.title.trim() || 'Title card'; paintCard(); }
    else if (t.id === 'r-blurb') { d.blurb = t.value; document.getElementById('bN').textContent = t.value.length + '/160'; clearErr('blurb'); mark(); paintCard(); }
    else if (t.id === 'r-amount') { d.amount = t.value; clearErr('amount'); mark(); paintCard(); }
    else if (t.id === 'r-about') { d.about = t.value; mark(); }
    else if (t.id === 'r-url') { d.url = t.value; clearErr('url'); mark(); }
    else if (t.dataset.in != null) { d.inside[+t.dataset.in] = t.value; mark(); }
  });
  page.addEventListener('change', function (e) {
    var t = e.target; if (!d) return;
    if (t.id === 'r-type') { d.type = t.value; mark(); paintCard(); }
    else if (t.id === 'r-main') { d.main = t.value; mark(); paintCard(); }
    else if (t.id === 'r-wm') { d.watermark = t.checked; mark(); }
    else if (t.id === 'r-photo') { readPhoto(t.files && t.files[0]); t.value = ''; }
    else if (t.id === 'r-files') { addFiles(Array.prototype.slice.call(t.files || []).map(function (f) { return { name: f.name, size: f.size }; })); t.value = ''; }
    else if (t.dataset.sample) { var f = d.files.filter(function (x) { return x.id === t.dataset.sample; })[0]; f.sample = t.checked; mark(); U.toast(t.checked ? 'Free sample on: people can open this file before buying (not saved yet)' : 'Free sample off (not saved yet)', { icon: t.checked ? 'eye' : 'lock' }); }
  });
  page.addEventListener('click', function (e) {
    var b = e.target.closest('button, .dropzone'); if (!b || !d) return; var x = b.dataset;
    if (b.id === 'save') { save(); }
    else if (b.id === 'discard') { d = isNew ? blank() : toDraft(rec); dirty = 0; uploads = {}; render(); U.toast('Changes discarded', { icon: 'undo-2' }); }
    else if (x.cat != null) { var i = d.cats.indexOf(x.cat); if (i > -1) d.cats.splice(i, 1); else d.cats.push(x.cat); if (d.cats.indexOf(d.main) < 0) d.main = d.cats[0] || ''; document.getElementById('cats').innerHTML = catChips(); document.getElementById('mainRow').innerHTML = mainRow(); clearErr('cats'); mark(); paintCard(); var again = U.$('[data-cat="' + x.cat + '"]'); if (again) again.focus(); }
    else if (x.photo != null) { d.photo = x.photo || null; document.getElementById('photos').innerHTML = photoTiles(); U.icons(); paintCard(); mark(); var ph = U.$('[data-photo="' + x.photo + '"]'); if (ph) ph.focus(); }
    else if (b.id === 'photoUp') document.getElementById('r-photo').click();
    else if (b.id === 'drop') document.getElementById('r-files').click();
    else if (x.dl) { d.delivery = x.dl; U.$$('[data-dl]').forEach(function (z) { z.setAttribute('aria-pressed', String(z === b)); }); paintHints(); mark(); }
    else if (x.price) { d.price = x.price; U.$$('[data-price]').forEach(function (z) { z.setAttribute('aria-pressed', String(z === b)); }); document.getElementById('moneyBox').hidden = d.price === 'free'; if (d.price === 'free') clearErr('amount'); renderFiles(); paintHints(); paintCard(); mark(); }
    else if (x.mv) { var i2 = d.files.findIndex(function (f) { return f.id === x.fid; }), j = i2 + +x.mv; if (j < 0 || j >= d.files.length) return; var tmp = d.files[i2]; d.files[i2] = d.files[j]; d.files[j] = tmp; mark(); renderFiles(); var nb = U.$('[data-mv="' + x.mv + '"][data-fid="' + x.fid + '"]'); if (nb && !nb.disabled) nb.focus(); }
    else if (x.rm) { d.files = d.files.filter(function (f) { return f.id !== x.rm; }); delete uploads[x.rm]; mark(); renderFiles(); paintHints(); paintCard(); U.toast('File removed (not saved yet)', { icon: 'file-minus' }); }
    else if (b.id === 'addIn') { d.inside.push(''); paintInside(); mark(); var li = U.$('[data-in="' + (d.inside.length - 1) + '"]'); if (li) li.focus(); }
    else if (x.rmin != null) { d.inside.splice(+x.rmin, 1); if (!d.inside.length) d.inside.push(''); paintInside(); mark(); }
    else if (x.author) { var k = d.authors.indexOf(x.author); if (k > -1) d.authors.splice(k, 1); else d.authors.push(x.author); b.setAttribute('aria-pressed', String(k < 0)); mark(); }
    else if (b.id === 'pubP') { if (!showErrors(errorsFor(true))) return; if (dirty && !save(null)) return; confirm = 'pub'; paintStatus(); document.getElementById('pubYes').focus(); }
    else if (b.id === 'pubNo' || b.id === 'delNo') { var which = confirm; confirm = null; paintStatus(); var rb = document.getElementById(which === 'pub' ? 'pubP' : 'delP'); if (rb) rb.focus(); }
    else if (b.id === 'pubYes') { if (!showErrors(errorsFor(true))) { confirm = null; paintStatus(); return; } persist(rec.id, fields('published')); M.reloadResources(); rec = M.getResource(rec.id); d = toDraft(rec); dirty = 0; confirm = null; render(); U.toast('Published. It now shows in Resources.', { icon: 'globe' }); }
    else if (b.id === 'unpubP') { persist(rec.id, { status: 'draft', updated: M.TODAY }); M.reloadResources(); rec = M.getResource(rec.id); paintStatus(); U.toast('Unpublished. Students no longer see it; people who own it keep their copy.', { icon: 'eye-off', ms: 5600 }); }
    else if (b.id === 'delP' || b.id === 'delP2') { confirm = 'del'; paintStatus(); window.scrollTo(0, 0); document.getElementById('delYes').focus(); }
    else if (b.id === 'delYes') { var nm = rec.title; if (rec.created) U.store.set('resources', U.store.get('resources', []).filter(function (r) { return r.id !== rec.id; })); else { var ed = U.store.get('resEdits', {}); ed[rec.id] = { deleted: true }; U.store.set('resEdits', ed); } dirty = 0; location.href = 'resources.php?deleted=' + encodeURIComponent(nm); }
  });
  page.addEventListener('keydown', function (e) { var dz = e.target.closest && e.target.closest('#drop'); if (dz && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); document.getElementById('r-files').click(); } });
  ['dragenter', 'dragover'].forEach(function (ev) { page.addEventListener(ev, function (e) { var z = e.target.closest && e.target.closest('#drop'); if (z) { e.preventDefault(); z.classList.add('is-over'); } }); });
  ['dragleave', 'drop'].forEach(function (ev) { page.addEventListener(ev, function (e) { var z = e.target.closest && e.target.closest('#drop'); if (z) z.classList.remove('is-over'); }); });
  page.addEventListener('drop', function (e) { var z = e.target.closest && e.target.closest('#drop'); if (!z) return; e.preventDefault(); var fl = Array.prototype.slice.call((e.dataTransfer && e.dataTransfer.files) || []).map(function (f) { return { name: f.name, size: f.size }; }); addFiles(fl.length ? fl : [{ name: 'Dropped file.pdf', size: 2400000 }]); });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  if (!isNew && !rec) { page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">We could not find that resource</h1><p>It may have been deleted.</p><a class="btn btn--primary" href="resources.php">Back to resources</a></div>'; U.icons(); return; }
  d = isNew ? blank() : toDraft(rec);
  render();
  if (isNew) document.getElementById('r-title').focus();
})();
