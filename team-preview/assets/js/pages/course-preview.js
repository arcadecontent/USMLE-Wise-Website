/* Student: overview of a course the student is not enrolled in. Opened from All courses.
   The top card has what they need to decide. Below it is the SAME structure as the real course page
   (Lessons, Files, About). Everything is locked except free preview lessons (paid courses) or every
   lesson (a completely free course). */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var id = U.qs('c');
  // A course they already own has its real course page; never show a sales page for it.
  if (id && M.isOwned(id)) { location.replace(U.courseUrl(id)); return; }
  var c = M.getCatalog(id);

  window.UW_NOTES = [
    { tag: 'Rule', title: 'An overview, not a sales page', body: 'Clicking a course the student is not enrolled in opens this page inside the platform. It explains the course in general. They never get sent to the website to find out what a course is.' },
    { tag: 'Free previews', title: 'Some lessons can be free', body: 'Staff can mark individual lessons of a paid course as free previews. They show a green "Free preview" badge and open in the player; every other lesson stays locked. Only the video is free: files, notes and progress unlock when the student enrolls.' },
    { tag: 'Free courses', title: 'Some courses can be completely free', body: 'A course priced at zero shows "Free" instead of a price, every lesson is open to watch, and the button reads "Start free course". One click adds it to My courses (no checkout), where the files and progress tracking are available. Try "Step 1 Study Plan Workshop".' },
    { tag: 'Structure', title: 'The full course, just locked', body: 'Below the card is the same structure as the real course page: Lessons, Files and About tabs. Every module is open, every lesson shows its length and how many files it carries, and the Files tab lists every file by name. A course with several cohorts shows them as locked chips ("Includes all 4 cohorts").' },
    { tag: 'Layout', title: 'Everything to decide, in one card', body: 'The card at the top holds the photo and everything needed to decide: title, short description, key facts, price, the Enroll button and the optional website link. The photo is a thumbnail, not a banner, so the information starts at the top of the screen. Mentors are not named in the card, because most courses have more than one: they are listed in the About tab.' },
    { tag: 'Website', title: 'The website link is optional', body: 'The small "View on usmlewise.com" link next to the price only appears when the course has a website page. Staff set it per course and can leave it empty. "Research Wise" in this demo has none.' },
    { tag: 'Enroll', title: 'Paid checkout comes next', body: 'For a paid course the Enroll button is not wired up yet. It will open a one-page checkout with name and email already filled in, then land the student back in My courses.' },
    { tag: 'Data', title: 'Placeholders', body: 'Prices, lesson lengths, file names, descriptions and instructor names are invented for this mockup.' }
  ];
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses', 'catalog.php'], [c ? c.title : 'Course not found']] });
  var page = document.getElementById('page');

  if (!c) {
    page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">We could not find that course</h1><p>It may have been renamed or removed.</p><a class="btn btn--primary" href="catalog.php">Back to all courses</a></div>';
    U.icons(); return;
  }

  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  var free = c.price === 0;
  // the real lessons (same ids the player uses), from the newest cohort that is open
  var course = M.getCourse(c.id), openCohort = course.cohorts.filter(function (h) { return h.status === 'open'; })[0] || course.cohorts[0];
  var real = M.getLessons(course.id, openCohort.id);
  var openMod = {}, fileFilter = 'all', fileQ = '', tab = 'lessons';
  c.outline.forEach(function (m, i) { openMod[i] = true; });

  /* ----- Lessons: the same day/lesson list as the real course page; locked unless free ----- */
  function renderLessons() {
    var allOpen = c.outline.every(function (m, i) { return openMod[i]; }), n = 0;
    var intro = free ? 'Free course &middot; watch any lesson now, add it to My courses to keep your progress' : 'unlocks when you enroll';
    if (!c.outline.length) { document.getElementById('panel-lessons').innerHTML = '<div class="empty">' + U.i('film') + '<h3>Lessons are on the way</h3><p>This course is new. Its lessons appear here as they are recorded.</p></div>'; U.icons(); return; }
    var unit = c.dayLabel || 'Module';
    var html = '<div class="row row--between" style="margin:var(--s-4) 0 var(--s-2)"><span class="muted" style="font-size:13px">' + plural(c.outline.length, unit.toLowerCase()) + ' &middot; ' + plural(c.lessons, 'lesson') + (c.hours ? ' &middot; ' + U.fmt.hours(c.hours * 3600) : '') + ' &middot; ' + (c.fresh ? 'recordings are added as each lesson is taught' : intro) + '</span><button type="button" class="btn btn--ghost btn--sm" id="toggleAll">' + (allOpen ? 'Collapse all' : 'Expand all') + '</button></div><div class="days">';
    c.outline.forEach(function (m, i) {
      var sec = m.lessons.reduce(function (a, l) { return a + l.min * 60; }, 0), open = !!openMod[i];
      var freeIn = m.lessons.filter(function (l) { return l.free; }).length;
      html += '<section class="day' + (open ? ' is-open' : '') + '"><h3 class="day__h"><button type="button" class="day__btn" aria-expanded="' + open + '" data-m="' + i + '">' +
        '<span class="day__num mono">' + U.esc(unit) + ' ' + (i + 1) + '</span><span class="day__title">' + U.esc(m.t) + '</span><span class="day__meta">' + plural(m.lessons.length, 'lesson') + (sec ? ' &middot; ' + U.fmt.dur(sec) : '') + '</span>' +
        (freeIn && !free ? '<span class="badge badge--ok">' + freeIn + ' free</span>' : '<span class="day__done" title="' + (free ? 'Free' : 'Locked') + '">' + U.i(free ? 'lock-open' : 'lock', 'lucide--sm') + '</span>') + U.i('chevron-down', 'day__chev') + '</button></h3>';
      var rows = m.lessons.map(function (l, j) {
        var rl = real[n + j];
        var meta = '<span class="lrow__m"><span>Part ' + (j + 1) + '</span>' + (l.min ? '<span>' + U.fmt.dur(l.min * 60) + '</span>' : '') + (l.files ? '<span>' + U.i('paperclip', 'lucide--sm') + l.files + '</span>' : '') + (c.fresh ? '<span>' + U.opens(rl || {}) + '</span>' : '') + '</span>';
        // not recorded yet: nothing to play, even if it will be a free preview
        if (c.fresh) return '<li><div class="lrow is-locked"><span class="ls-state is-locked" title="Not recorded yet">' + U.i('clock') + '</span><span class="grow"><span class="lrow__t">' + U.esc(l.t) + '</span>' + meta + '</span>' + (l.free ? '<span class="badge badge--ok">' + (free ? 'Free' : 'Free preview') + '</span>' : '') + '</div></li>';
        if (l.free) return '<li><a class="lrow" href="' + U.lessonUrl(rl.id) + '"><span class="ls-state is-free" title="Free to watch">' + U.i('circle-play') + '</span><span class="grow"><span class="lrow__t">' + U.esc(l.t) + '</span>' + meta + '</span><span class="badge badge--ok">' + (free ? 'Free' : 'Free preview') + '</span></a></li>';
        return '<li><div class="lrow is-locked"><span class="ls-state is-locked" title="Locked">' + U.i('lock') + '</span><span class="grow"><span class="lrow__t">' + U.esc(l.t) + '</span>' + meta + '</span></div></li>';
      });
      n += m.lessons.length;
      if (open) html += '<ul class="lessons">' + rows.join('') + '</ul>';
      html += '</section>';
    });
    document.getElementById('panel-lessons').innerHTML = html + '</div>'; U.icons();
    U.$$('.day__btn').forEach(function (b) { b.addEventListener('click', function () { var k = b.dataset.m; openMod[k] = !openMod[k]; renderLessons(); var nb = U.$('.day__btn[data-m="' + k + '"]'); if (nb) nb.focus(); }); });
    U.$('#toggleAll').addEventListener('click', function () { c.outline.forEach(function (m, i) { openMod[i] = !allOpen; }); renderLessons(); });
  }

  /* ----- Files: every file by name, locked (video is the only free part) ----- */
  function renderFiles() {
    var files = c.fileList, types = {};
    files.forEach(function (f) { types[f.type] = (types[f.type] || 0) + 1; });
    var q = fileQ.toLowerCase(), typeNames = { pdf: 'PDF', pptx: 'Slides' };
    var vis = files.filter(function (f) { return (fileFilter === 'all' || f.type === fileFilter) && (!q || f.name.toLowerCase().indexOf(q) !== -1); });
    var host = document.getElementById('panel-files');
    if (!files.length) { host.innerHTML = '<div class="empty">' + U.i('paperclip') + '<h3>No files yet</h3><p>Slides and handouts are added with each recording.</p></div>'; U.icons(); return; }
    var html = '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:200px">' + U.i('search') + '<input class="input" id="fileQ" type="search" placeholder="Search files in this course" value="' + U.esc(fileQ) + '" aria-label="Search files"></div></div>' +
      '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)"><button type="button" class="chip" aria-pressed="' + (fileFilter === 'all') + '" data-f="all">All <span class="n">' + files.length + '</span></button>' +
      Object.keys(types).map(function (t) { return '<button type="button" class="chip" aria-pressed="' + (fileFilter === t) + '" data-f="' + t + '">' + (typeNames[t] || t) + ' <span class="n">' + types[t] + '</span></button>'; }).join('') +
      '<span class="muted" style="font-size:13px;margin-left:auto">Files unlock when you ' + (free ? 'start the course' : 'enroll') + '</span></div>';
    if (!vis.length) html += '<div class="empty">' + U.i('file-search') + '<h3>No files match</h3><p>Try a different search or clear the type filter.</p><button type="button" class="btn" id="clearF">Clear filters</button></div>';
    else html += '<ul class="flist flist--full">' + vis.map(function (f) {
      return '<li class="frow frow--full is-locked">' + U.fileTile(f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta truncate" style="display:block">' + U.esc(f.module) + ' &middot; ' + f.size + '</span></span><span class="ls-state is-locked" title="Unlocks when you enroll">' + U.i('lock') + '</span></li>';
    }).join('') + '</ul>';
    host.innerHTML = html; U.icons();
    U.$$('[data-f]', host).forEach(function (b) { b.addEventListener('click', function () { fileFilter = b.dataset.f; renderFiles(); }); });
    var inp = U.$('#fileQ'); inp.addEventListener('input', function () { fileQ = inp.value; var pos = inp.selectionStart; renderFiles(); var nn = U.$('#fileQ'); nn.focus(); nn.setSelectionRange(pos, pos); });
    var cf = U.$('#clearF'); if (cf) cf.addEventListener('click', function () { fileFilter = 'all'; fileQ = ''; renderFiles(); });
  }

  /* ----- About ----- */
  function renderAbout() {
    document.getElementById('panel-about').innerHTML =
      (c.about ? '<section class="cprev__sec"><h2 class="section-title">About this course</h2><p>' + U.esc(c.about) + '</p></section>' : '') +
      (c.learn.length ? '<section class="cprev__sec"><h2 class="section-title">What you will learn</h2><ul class="checks">' + c.learn.map(function (t) { return '<li>' + U.i('check') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul></section>' : '') +
      '<section class="cprev__sec"><h2 class="section-title">Categories</h2><div class="row row--tight row--wrap">' + M.categoriesOf(c).map(function (k, i) { return '<span class="badge ' + (i === 0 ? 'badge--accent' : 'badge--outline') + '">' + U.esc(k) + (i === 0 ? ' &middot; main' : '') + '</span>'; }).join('') + '</div></section>' +
      '<section class="cprev__sec"><h2 class="section-title">Mentors</h2><ul class="mentors">' + (c.mentors && c.mentors.length ? c.mentors : [c.instructor]).map(function (m) {
        return '<li class="row"><span class="avatar" aria-hidden="true">' + U.esc(m.replace(/^Dr\.\s*/, '').split(' ').map(function (w) { return w.charAt(0); }).join('')) + '</span><div><div style="font-weight:600">' + U.esc(m) + '</div><div class="muted" style="font-size:13px">USMLE Wise mentor</div></div></li>';
      }).join('') + '</ul></section>';
  }

  /* ----- the page ----- */
  var cohorts = c.cohorts ? '<section class="cprev__cohorts" aria-label="Cohorts included"><span class="cprev__cohorts-lbl">' + U.i('calendar-days', 'lucide--sm') + (c.cohorts.length > 1 ? 'Includes all ' + c.cohorts.length + ' cohorts' : 'Cohort') + '</span><div class="cbar__chips">' +
    c.cohorts.map(function (h) { return '<span class="cchip cchip--locked">' + (h.status === 'upcoming' ? '<span class="cchip__dot" title="Starts ' + U.esc(U.fmt.short(h.start)) + '"></span>' : '') + U.esc(h.label) + U.i('lock', 'lucide--sm') + '</span>'; }).join('') + '</div></section>' : '';

  page.innerHTML =
    (c.draft ? '<div class="draftbar">' + U.i('eye-off') + '<div class="grow"><strong>Draft preview.</strong> This is what students will see once the course is published. Right now they cannot find it.</div><div class="draftbar__acts"><a class="btn btn--sm" href="' + U.base.staff + 'course.php?c=' + encodeURIComponent(c.id) + '">' + U.i('arrow-left', 'lucide--sm') + 'Back to the editor</a></div></div>' : '') +
    '<section class="panel cprev__card" aria-labelledby="cprevH">' +
      '<div class="cprev__img">' + U.courseThumb(c) + '</div>' +
      '<div class="cprev__info">' +
        '<div class="eyebrow">' + U.esc(c.exam) + ' &middot; ' + U.esc(c.format) + '</div>' +
        '<h1 class="page-title" id="cprevH" style="margin-top:6px">' + U.esc(c.title) + '</h1>' +
        '<p class="cprev__lede">' + U.esc(c.blurb) + '</p>' +
        '<ul class="cprev__facts">' +
          (c.hours ? '<li>' + U.i('clock', 'lucide--sm') + U.fmt.hours(c.hours * 3600) + ' of video</li>'
            : c.cohorts && c.cohorts[0].start > M.TODAY ? '<li>' + U.i('calendar-days', 'lucide--sm') + 'Starts ' + U.fmt.date(c.cohorts[0].start) + '</li>'
            : '<li>' + U.i('clock', 'lucide--sm') + 'Recordings being added</li>') +
          (c.lessons ? '<li>' + U.i('play-circle', 'lucide--sm') + plural(c.lessons, 'lesson') + '</li>' : '') +
          (c.files ? '<li>' + U.i('paperclip', 'lucide--sm') + c.files + ' slide decks and handouts</li>' : '') +
        '</ul>' +
        '<div class="cprev__buy">' +
          '<div class="cprev__pricebox" id="priceBox"></div>' +
          '<button type="button" class="btn btn--primary btn--lg" id="enroll">' + (free ? 'Start free course' : 'Enroll') + '</button>' +
          (c.url ? '<a class="small-link cprev__site" href="' + U.esc(c.url) + '" target="_blank" rel="noopener">View on usmlewise.com' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '') +
        '</div>' +
        (free ? '' : '<div class="cprev__code" id="codeBox"></div>') +
      '</div>' +
    '</section>' + cohorts +
    '<div class="cprev cprev__tabs">' +
      '<div class="tabs" role="tablist" aria-label="Course sections"><button class="tab" role="tab" id="tab-lessons" aria-controls="panel-lessons" type="button">Lessons <span class="n">' + c.lessons + '</span></button><button class="tab" role="tab" id="tab-files" aria-controls="panel-files" type="button">Files <span class="n">' + c.fileList.length + '</span></button><button class="tab" role="tab" id="tab-about" aria-controls="panel-about" type="button">About</button></div>' +
      '<div class="tab-panel" id="panel-lessons" role="tabpanel" aria-labelledby="tab-lessons"></div>' +
      '<div class="tab-panel" id="panel-files" role="tabpanel" aria-labelledby="tab-files" hidden></div>' +
      '<div class="tab-panel" id="panel-about" role="tabpanel" aria-labelledby="tab-about" hidden></div>' +
    '</div>';

  function setTab(t, focus) {
    tab = t;
    ['lessons', 'files', 'about'].forEach(function (nm) {
      var on = nm === t, b = document.getElementById('tab-' + nm);
      b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1;
      document.getElementById('panel-' + nm).hidden = !on;
    });
    if (focus) document.getElementById('tab-' + t).focus();
  }
  U.$$('.tab[role="tab"]').forEach(function (b, i, all) {
    b.addEventListener('click', function () { setTab(b.id.replace('tab-', '')); });
    b.addEventListener('keydown', function (e) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; e.preventDefault(); setTab(all[(i + d + all.length) % all.length].id.replace('tab-', ''), true); });
  });
  /* ----- price: normal, on sale, or with a promo code ----- */
  var sale = free ? null : M.saleFor(c.id), applied = null, codeOpen = false, lastMsg = null;
  function due() { return applied ? applied.price : sale ? sale.price : c.price; }
  function paintPrice() {
    var host = document.getElementById('priceBox'), cur = due(), was = applied || sale ? c.price : null;
    host.innerHTML = '<div class="cprev__price' + (free ? ' cprev__price--free' : '') + '">' + (free ? 'Free' : U.money(cur)) + '</div>' +
      (was != null ? '<s class="cprev__was" aria-label="Regular price ' + U.money(was) + '">' + U.money(was) + '</s>' : '') +
      (sale && !applied ? '<span class="sale-tag">' + U.esc(sale.promo.name) + ', ends ' + U.esc(U.fmt.short(sale.promo.end)) + '</span>' : '') +
      (applied ? '<span class="sale-tag">' + U.esc(applied.promo.code) + ' applied</span>' : '');
  }
  var MSG = {
    empty: function () { return 'Enter a promo code.'; },
    unknown: function () { return 'We do not recognize that code. Check the spelling and try again.'; },
    ended: function (r) { return 'This code expired on ' + U.fmt.date(r.promo.end) + '.'; },
    scheduled: function (r) { return 'This code is not active yet. It starts ' + U.fmt.date(r.promo.start) + '.'; },
    paused: function () { return 'This code is not valid right now.'; },
    'used up': function () { return 'This code has reached its limit and cannot be used any more.'; },
    course: function (r) { return 'This code does not apply to ' + c.title + '. It works for ' + U.offerWhere(r.promo) + '.'; },
    first: function () { return 'This code is for first purchases only, and you have already bought a course.'; },
    sale: function (r) { return r.sale.promo.name + ' is already a lower price (' + U.money(r.sale.price) + ') than this code would give, so the code was not used.'; }
  };
  function paintCode() {
    var host = document.getElementById('codeBox'); if (!host) return;
    if (applied) {
      host.innerHTML = '<div class="cprev__ok" role="status">' + U.i('circle-check', 'lucide--sm') + '<span><b>' + U.esc(applied.promo.code) + '</b> takes ' + U.money(applied.saved) + ' off.</span><button type="button" class="small-link" id="codeRemove">Remove</button></div>'; U.icons(); return;
    }
    host.innerHTML = '<button type="button" class="small-link cprev__codebtn" id="codeToggle" aria-expanded="' + codeOpen + '" aria-controls="codeForm">' + U.i('ticket-percent', 'lucide--sm') + 'Have a promo code?</button>' +
      '<form id="codeForm" class="cprev__codeform" novalidate' + (codeOpen ? '' : ' hidden') + '><label for="codeIn" class="sr-only">Promo code</label><input class="input" id="codeIn" autocomplete="off" spellcheck="false" maxlength="20" placeholder="Enter code" aria-describedby="codeMsg"' + (lastMsg ? ' aria-invalid="true"' : '') + '><button type="submit" class="btn">Apply</button></form>' +
      '<div class="cprev__codemsg" id="codeMsg" role="status" aria-live="polite">' + (lastMsg ? U.esc(lastMsg) : '') + '</div>'; U.icons();
  }
  function applyCode(raw) {
    var r = SL.check(raw, c.id, { hasPurchases: Object.keys(M.STUDENT.enrolled).length > 0 });
    if (r.ok) { applied = r; lastMsg = null; paintPrice(); paintCode(); document.getElementById('codeRemove').focus(); return; }
    lastMsg = MSG[r.reason](r); paintCode(); var inp = document.getElementById('codeIn'); inp.value = String(raw || '').trim().toUpperCase(); inp.focus(); inp.select();
  }
  if (!free) {
    paintPrice(); paintCode();
    document.getElementById('codeBox').addEventListener('click', function (e) {
      if (e.target.closest('#codeToggle')) { codeOpen = !codeOpen; paintCode(); if (codeOpen) document.getElementById('codeIn').focus(); }
      else if (e.target.closest('#codeRemove')) { applied = null; lastMsg = null; codeOpen = true; paintPrice(); paintCode(); document.getElementById('codeIn').focus(); }
    });
    document.getElementById('codeBox').addEventListener('submit', function (e) { e.preventDefault(); applyCode(document.getElementById('codeIn').value); });
  } else paintPrice();
  document.getElementById('enroll').addEventListener('click', function () {
    if (c.draft) { U.toast('This is a draft preview. Students can enroll once the course is published.', { icon: 'eye-off', ms: 5000 }); return; }
    if (free) { U.enroll(c.id); return; }
    U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in, and charge ' + U.money(due()) + (applied ? ' with ' + applied.promo.code : sale ? ' (' + sale.promo.name + ')' : '') + '.', { icon: 'credit-card', ms: 6200 });
  });
  renderLessons(); renderFiles(); renderAbout(); setTab(U.qs('tab') === 'files' ? 'files' : U.qs('tab') === 'about' ? 'about' : 'lessons');
  U.icons();
})();
