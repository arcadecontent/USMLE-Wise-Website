/* Student: overview of a course the student is not enrolled in. Opened from All courses.
   The top card has what they need to decide. Below it is the SAME structure as the real course page
   (Lessons, Files, About), every lesson and file visible but locked. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var id = U.qs('c');
  // A course they already own has its real course page; never show a sales page for it.
  if (id && M.getCourse(id)) { location.replace(U.courseUrl(id)); return; }
  var c = M.getCatalog(id);

  window.UW_NOTES = [
    { tag: 'Rule', title: 'An overview, not a sales page', body: 'Clicking a course the student is not enrolled in opens this page inside the platform. It explains the course in general. They never get sent to the website to find out what a course is.' },
    { tag: 'Structure', title: 'The full course, just locked', body: 'Below the card is the same structure as the real course page: Lessons, Files and About tabs. Every module is open, every lesson shows its length and how many files it carries, and the Files tab lists every file by name. Everything has a lock: no video, no downloads until they enroll. A course with several cohorts shows them as locked chips ("Includes all 4 cohorts").' },
    { tag: 'Layout', title: 'Everything to decide, in one card', body: 'The card at the top holds the photo and everything needed to decide: title, short description, key facts, instructor, price, the Enroll button and the optional website link. The photo is a thumbnail, not a banner, so the information starts at the top of the screen.' },
    { tag: 'Website', title: 'The website link is optional', body: 'The small "View on usmlewise.com" link next to the price only appears when the course has a website page. Staff set it per course (Course page panel in the staff course editor) and can leave it empty. "Research Wise" in this demo has none, so it shows no link at all.' },
    { tag: 'Enroll', title: 'Checkout comes next', body: 'The Enroll button is not wired up yet. It will open a one-page checkout with name and email already filled in, then land the student back in My courses.' },
    { tag: 'Data', title: 'Placeholders', body: 'Prices, lesson lengths, file names, descriptions and instructor names are invented for this mockup.' }
  ];
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses', 'catalog.php'], [c ? c.title : 'Course not found']] });
  var page = document.getElementById('page');

  if (!c) {
    page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">We could not find that course</h1><p>It may have been renamed or removed.</p><a class="btn btn--primary" href="catalog.php">Back to all courses</a></div>';
    U.icons(); return;
  }

  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  var openMod = {}, fileFilter = 'all', fileQ = '', tab = 'lessons';
  c.outline.forEach(function (m, i) { openMod[i] = true; });

  /* ----- Lessons: the same day/lesson list as the real course page, locked ----- */
  function renderLessons() {
    var allOpen = c.outline.every(function (m, i) { return openMod[i]; });
    var html = '<div class="row row--between" style="margin:var(--s-4) 0 var(--s-2)"><span class="muted" style="font-size:13px">' + plural(c.outline.length, 'module') + ' &middot; ' + plural(c.lessons, 'lesson') + ' &middot; ' + U.fmt.hours(c.hours * 3600) + ' &middot; unlocks when you enroll</span><button type="button" class="btn btn--ghost btn--sm" id="toggleAll">' + (allOpen ? 'Collapse all' : 'Expand all') + '</button></div><div class="days">';
    c.outline.forEach(function (m, i) {
      var sec = m.lessons.reduce(function (a, l) { return a + l.min * 60; }, 0), open = !!openMod[i];
      html += '<section class="day' + (open ? ' is-open' : '') + '"><h3 class="day__h"><button type="button" class="day__btn" aria-expanded="' + open + '" data-m="' + i + '">' +
        '<span class="day__num mono">Module ' + (i + 1) + '</span><span class="day__title">' + U.esc(m.t) + '</span><span class="day__meta">' + plural(m.lessons.length, 'lesson') + ' &middot; ' + U.fmt.dur(sec) + '</span>' +
        '<span class="day__done" title="Locked">' + U.i('lock', 'lucide--sm') + '</span>' + U.i('chevron-down', 'day__chev') + '</button></h3>';
      if (open) {
        html += '<ul class="lessons">' + m.lessons.map(function (l, j) {
          return '<li><div class="lrow is-locked"><span class="ls-state is-locked" title="Locked">' + U.i('lock') + '</span>' +
            '<span class="grow"><span class="lrow__t">' + U.esc(l.t) + '</span><span class="lrow__m"><span>Part ' + (j + 1) + '</span><span>' + U.fmt.dur(l.min * 60) + '</span>' + (l.files ? '<span>' + U.i('paperclip', 'lucide--sm') + l.files + '</span>' : '') + '</span></span></div></li>';
        }).join('') + '</ul>';
      }
      html += '</section>';
    });
    document.getElementById('panel-lessons').innerHTML = html + '</div>'; U.icons();
    U.$$('.day__btn').forEach(function (b) { b.addEventListener('click', function () { var n = b.dataset.m; openMod[n] = !openMod[n]; renderLessons(); var nb = U.$('.day__btn[data-m="' + n + '"]'); if (nb) nb.focus(); }); });
    U.$('#toggleAll').addEventListener('click', function () { c.outline.forEach(function (m, i) { openMod[i] = !allOpen; }); renderLessons(); });
  }

  /* ----- Files: every file by name, locked ----- */
  function renderFiles() {
    var files = c.fileList, types = {};
    files.forEach(function (f) { types[f.type] = (types[f.type] || 0) + 1; });
    var q = fileQ.toLowerCase(), typeNames = { pdf: 'PDF', pptx: 'Slides' };
    var vis = files.filter(function (f) { return (fileFilter === 'all' || f.type === fileFilter) && (!q || f.name.toLowerCase().indexOf(q) !== -1); });
    var host = document.getElementById('panel-files');
    var html = '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:200px">' + U.i('search') + '<input class="input" id="fileQ" type="search" placeholder="Search files in this course" value="' + U.esc(fileQ) + '" aria-label="Search files"></div></div>' +
      '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)"><button type="button" class="chip" aria-pressed="' + (fileFilter === 'all') + '" data-f="all">All <span class="n">' + files.length + '</span></button>' +
      Object.keys(types).map(function (t) { return '<button type="button" class="chip" aria-pressed="' + (fileFilter === t) + '" data-f="' + t + '">' + (typeNames[t] || t) + ' <span class="n">' + types[t] + '</span></button>'; }).join('') +
      '<span class="muted" style="font-size:13px;margin-left:auto">Files unlock when you enroll</span></div>';
    if (!vis.length) html += '<div class="empty">' + U.i('file-search') + '<h3>No files match</h3><p>Try a different search or clear the type filter.</p><button type="button" class="btn" id="clearF">Clear filters</button></div>';
    else html += '<ul class="flist flist--full">' + vis.map(function (f) {
      return '<li class="frow frow--full is-locked">' + U.fileTile(f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta truncate" style="display:block">' + U.esc(f.module) + ' &middot; ' + f.size + '</span></span><span class="ls-state is-locked" title="Unlocks when you enroll">' + U.i('lock') + '</span></li>';
    }).join('') + '</ul>';
    host.innerHTML = html; U.icons();
    U.$$('[data-f]', host).forEach(function (b) { b.addEventListener('click', function () { fileFilter = b.dataset.f; renderFiles(); }); });
    var inp = U.$('#fileQ'); inp.addEventListener('input', function () { fileQ = inp.value; var pos = inp.selectionStart; renderFiles(); var n = U.$('#fileQ'); n.focus(); n.setSelectionRange(pos, pos); });
    var cf = U.$('#clearF'); if (cf) cf.addEventListener('click', function () { fileFilter = 'all'; fileQ = ''; renderFiles(); });
  }

  /* ----- About ----- */
  function renderAbout() {
    document.getElementById('panel-about').innerHTML =
      '<section class="cprev__sec"><h2 class="section-title">About this course</h2><p>' + U.esc(c.about) + '</p></section>' +
      '<section class="cprev__sec"><h2 class="section-title">What you will learn</h2><ul class="checks">' + c.learn.map(function (t) { return '<li>' + U.i('check') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul></section>' +
      '<section class="cprev__sec"><h2 class="section-title">Taught by</h2><div class="row"><span class="avatar" aria-hidden="true">' + U.esc(c.instructor.replace(/^Dr\.\s*/, '').split(' ').map(function (w) { return w.charAt(0); }).join('')) + '</span><div><div style="font-weight:600">' + U.esc(c.instructor) + '</div><div class="muted" style="font-size:13px">USMLE Wise instructor</div></div></div></section>';
  }

  /* ----- the page ----- */
  var cohorts = c.cohorts ? '<section class="cprev__cohorts" aria-label="Cohorts included"><span class="cprev__cohorts-lbl">' + U.i('calendar-days', 'lucide--sm') + 'Includes all ' + c.cohorts.length + ' cohorts</span><div class="cbar__chips">' +
    c.cohorts.map(function (h) { return '<span class="cchip cchip--locked">' + (h.status === 'upcoming' ? '<span class="cchip__dot" title="Starts ' + U.esc(U.fmt.short(h.start)) + '"></span>' : '') + U.esc(h.label) + U.i('lock', 'lucide--sm') + '</span>'; }).join('') + '</div></section>' : '';

  page.innerHTML =
    '<section class="panel cprev__card" aria-labelledby="cprevH">' +
      '<div class="cprev__img">' + U.courseThumb(c) + '</div>' +
      '<div class="cprev__info">' +
        '<div class="eyebrow">' + U.esc(c.exam) + ' &middot; ' + U.esc(c.format) + '</div>' +
        '<h1 class="page-title" id="cprevH" style="margin-top:6px">' + U.esc(c.title) + '</h1>' +
        '<p class="cprev__lede">' + U.esc(c.blurb) + '</p>' +
        '<ul class="cprev__facts">' +
          '<li>' + U.i('clock', 'lucide--sm') + U.fmt.hours(c.hours * 3600) + ' of video</li>' +
          '<li>' + U.i('play-circle', 'lucide--sm') + plural(c.lessons, 'lesson') + '</li>' +
          '<li>' + U.i('paperclip', 'lucide--sm') + c.files + ' slide decks and handouts</li>' +
          '<li>' + U.i('user-round', 'lucide--sm') + 'Taught by ' + U.esc(c.instructor) + '</li>' +
        '</ul>' +
        '<div class="cprev__buy">' +
          '<div class="cprev__price">$' + c.price + '</div>' +
          '<button type="button" class="btn btn--primary btn--lg" id="enroll">Enroll</button>' +
          (c.url ? '<a class="small-link cprev__site" href="' + U.esc(c.url) + '" target="_blank" rel="noopener">View on usmlewise.com' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '') +
        '</div>' +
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
    ['lessons', 'files', 'about'].forEach(function (n) {
      var on = n === t, b = document.getElementById('tab-' + n);
      b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1;
      document.getElementById('panel-' + n).hidden = !on;
    });
    if (focus) document.getElementById('tab-' + t).focus();
  }
  U.$$('.tab[role="tab"]').forEach(function (b, i, all) {
    b.addEventListener('click', function () { setTab(b.id.replace('tab-', '')); });
    b.addEventListener('keydown', function (e) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; e.preventDefault(); setTab(all[(i + d + all.length) % all.length].id.replace('tab-', ''), true); });
  });
  document.getElementById('enroll').addEventListener('click', function () {
    U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in.', { icon: 'credit-card', ms: 5600 });
  });
  renderLessons(); renderFiles(); renderAbout(); setTab(U.qs('tab') === 'files' ? 'files' : U.qs('tab') === 'about' ? 'about' : 'lessons');
  U.icons();
})();
