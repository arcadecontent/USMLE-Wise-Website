/* Student: course page. The cohort selector is the star of this screen. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var courseId = U.qs('c') || 'step1-crash';
  // A course the student has not enrolled in has no lessons to open: send them to its overview instead.
  if (!M.isOwned(courseId) && M.getCatalog(courseId)) { location.replace(U.previewUrl(courseId)); return; }
  var course = M.getCourse(courseId) || M.COURSES[0];
  courseId = course.id;

  window.UW_NOTES = [
    { tag: 'Core idea', title: 'Cohorts are recordings, not seats', body: 'A "cohort" is one run of the live course. The student has access to <b>all</b> of them and picks which recording set to watch. Same curriculum, different instructor take, different Q&amp;A. Nobody gets locked out of an older cohort.' },
    { tag: 'State', title: 'Selection is remembered', body: 'The chosen cohort is saved per student, per course, and also lives in the URL (<code>?c=step1-crash&amp;h=aug26</code>) so links and the back button work. Default: the cohort they enrolled in.' },
    { tag: 'Scale', title: 'Built for dozens of cohorts', body: 'A course can run every month, so this stays compact however many cohorts there are: a short row of chips (the newest few, plus the one being watched and the student\'s own), then <b>All N cohorts</b>, a dropdown with every cohort, a search box once there are more than 8, and year headings once they span more than one year. A one-line summary under the chips shows dates, instructor and progress for the selected cohort. With 6 or fewer cohorts every cohort is a chip and the dropdown is not needed. On a phone the chips are replaced by the dropdown alone.' },
    { tag: 'Progress', title: 'Progress is per recording', body: 'Watching Day 3 in August does not mark Day 3 in November as done. The selected cohort shows its own "x of y watched", and so does each row in the "All cohorts" menu. <i>Open question: do you want a soft hint when the same session was watched in another cohort?</i>' },
    { tag: 'Edge case', title: 'Upcoming cohorts', body: 'A cohort that has not started is selectable but its lessons are locked ("Opens Dec 8"). Recordings publish about an hour after each live session, then the lock disappears.' },
    { tag: 'Edge case', title: 'Single-cohort courses', body: 'Self-paced courses (Interview Prep) have exactly one cohort, so this whole selector is hidden. Try it: open Interview Prep Intensive.' },
    { tag: 'Layout', title: 'Lesson list', body: 'Days collapse. The day containing "continue" opens by default. A lesson row shows state (done / in progress / not started / locked), length and how many files it carries.' }
  ];
  U.shell({ role: 'student', active: 'courses', course: courseId, crumbs: [['Courses', 'courses.php'], [course.short]] });

  // cohort from URL wins and is remembered
  var urlCohort = U.qs('h');
  if (urlCohort && M.getCohort(courseId, urlCohort)) U.cohortSel.set(courseId, urlCohort);
  var cohortId = U.cohortSel.get(courseId);
  var tab = U.qs('tab') === 'files' ? 'files' : 'lessons';
  var openDays = null, fileFilter = 'all', fileQ = '';

  var page = document.getElementById('page');
  page.innerHTML =
    '<div class="page-head course-head"><div><div class="eyebrow">' + U.esc(course.exam) + ' &middot; ' + U.esc(course.format) + '</div><h1 class="page-title" style="font-size:var(--fs-8);margin-top:8px">' + U.esc(course.title) + '</h1><p class="page-sub">' + U.esc(course.blurb) + '</p></div><div id="headCta"></div></div>' +
    '<section id="cohorts" class="cohorts" aria-labelledby="cohortsH" tabindex="-1"></section>' +
    '<div id="upcomingNote"></div>' +
    '<div class="course-grid"><div class="course-main">' +
      '<div class="tabs" role="tablist" aria-label="Course sections"><button class="tab" role="tab" id="tab-lessons" aria-controls="panel-lessons" type="button">Lessons <span class="n" id="nLessons"></span></button><button class="tab" role="tab" id="tab-files" aria-controls="panel-files" type="button">Files <span class="n" id="nFiles"></span></button><button class="tab" role="tab" id="tab-about" aria-controls="panel-about" type="button">About</button></div>' +
      '<div class="tab-panel" id="panel-lessons" role="tabpanel" aria-labelledby="tab-lessons"></div>' +
      '<div class="tab-panel" id="panel-files" role="tabpanel" aria-labelledby="tab-files" hidden></div>' +
      '<div class="tab-panel" id="panel-about" role="tabpanel" aria-labelledby="tab-about" hidden></div>' +
    '</div><aside class="course-side" id="side"></aside></div>';

  /* ----- cohort bar: a few chips + an "All cohorts" menu + a one-line summary (scales to dozens of cohorts) ----- */
  function renderCohorts() {
    var host = document.getElementById('cohorts');
    if (course.cohorts.length < 2) { host.hidden = true; return; }
    var enrolled = M.STUDENT.enrolled[courseId];
    var feat = U.featuredCohorts(course, [cohortId, enrolled], 5), more = feat.length < course.cohorts.length;
    var cur = M.getCohort(courseId, cohortId), st = U.stats(courseId, cohortId);
    var firstOpen = course.cohorts.filter(function (x) { return x.status === 'open'; })[0];
    var chips = feat.map(function (h) {
      var on = h.id === cohortId;
      return '<button type="button" role="radio" aria-checked="' + on + '" tabindex="' + (on ? 0 : -1) + '" class="cchip' + (on ? ' is-on' : '') + '" data-id="' + h.id + '">' +
        (h.status === 'upcoming' ? '<span class="cchip__dot" title="Starts ' + U.esc(U.fmt.short(h.start)) + '"></span>' : '') + U.esc(h.label) + (on ? U.i('check', 'lucide--sm') : '') + '</button>';
    }).join('');
    var tag = enrolled === cur.id ? '<span class="badge badge--accent">Your cohort</span>' : (cur.status === 'upcoming' ? '<span class="badge badge--live"><span class="badge__dot"></span>Starts ' + U.fmt.short(cur.start) + '</span>' : (cur === firstOpen ? '<span class="badge badge--ok">Latest</span>' : ''));
    host.innerHTML =
      '<div class="section-head"><h2 class="section-title" id="cohortsH">Choose a cohort to watch</h2><span class="muted" style="font-size:13px">You have access to all ' + course.cohorts.length + '</span></div>' +
      '<div class="cbar' + (more ? ' cbar--more' : '') + '"><div class="cbar__chips" role="radiogroup" aria-labelledby="cohortsH">' + chips + '</div>' +
        (more ? '<button type="button" class="cchip cchip--all" id="allCohorts" aria-haspopup="true" aria-expanded="false"><span class="cbar__all">All ' + course.cohorts.length + ' cohorts</span><span class="cbar__cur">' + U.esc(cur.label) + ' <span class="muted">&middot; ' + course.cohorts.length + ' cohorts</span></span>' + U.i('chevron-down', 'lucide--sm') + '</button>' : '') + '</div>' +
      '<div class="cbar__sel"><span>' + U.esc(U.fmt.range(cur.start, cur.end)) + ' &middot; ' + U.esc(cur.instructor) + '</span>' + tag +
        (cur.status === 'open' ? '<span class="cbar__prog"><span class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></span><span class="pct">' + st.done + ' of ' + st.total + ' watched</span></span>' : '') + '</div>';
    UW.icons();
    var radios = U.$$('.cchip[data-id]', host);
    radios.forEach(function (b, i) {
      b.addEventListener('click', function () { choose(b.dataset.id, true); });
      b.addEventListener('keydown', function (e) {
        var d = (e.key === 'ArrowRight' || e.key === 'ArrowDown') ? 1 : (e.key === 'ArrowLeft' || e.key === 'ArrowUp') ? -1 : 0;
        if (!d) return; e.preventDefault(); var n = radios[(i + d + radios.length) % radios.length]; n.focus(); choose(n.dataset.id, true);
      });
    });
    var all = document.getElementById('allCohorts');
    if (all) all.addEventListener('click', function () {
      if (all.getAttribute('aria-expanded') === 'true') { U.closePop(); return; }
      U.cohortMenu(all, courseId, { current: cohortId, align: 'start', onPick: function (id) { choose(id, true); } });
    });
  }
  function choose(id, keepFocus) {
    if (id === cohortId) return;
    cohortId = id; U.cohortSel.set(courseId, id); openDays = null;
    var u = new URL(location.href); u.searchParams.set('h', id); history.replaceState(null, '', u);
    renderAll();
    if (keepFocus) { var b = U.$('.cchip[data-id="' + id + '"]'); if (b) b.focus(); }
  }

  /* ----- lesson list ----- */
  function groups() {
    var ls = M.getLessons(courseId, cohortId), g = [];
    ls.forEach(function (l) { var d = g[g.length - 1]; if (!d || d.n !== l.day) { d = { n: l.day, title: l.dayTitle, lessons: [] }; g.push(d); } d.lessons.push(l); });
    return g;
  }
  function stateIcon(l) {
    var p = U.progress.get(l.id);
    if (l.status === 'upcoming') return '<span class="ls-state is-locked" title="Locked">' + U.i('lock') + '</span>';
    if (p.done) return '<span class="ls-state is-done" title="Watched">' + U.i('check-circle-2') + '</span>';
    if (p.pos > 0) { var pct = Math.min(100, Math.round(p.pos / l.dur * 100)); return '<span class="ls-state is-part" title="In progress"><svg viewBox="0 0 20 20" width="20" height="20"><circle cx="10" cy="10" r="8" fill="none" stroke="currentColor" stroke-opacity=".25" stroke-width="2"/><circle cx="10" cy="10" r="8" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="' + (pct * 0.5027).toFixed(1) + ' 60" transform="rotate(-90 10 10)"/></svg></span>'; }
    return '<span class="ls-state" title="Not started">' + U.i('circle') + '</span>';
  }
  function renderLessons() {
    var g = groups(), r = U.resume(courseId, cohortId), h = M.getCohort(courseId, cohortId);
    if (openDays === null) {
      openDays = {};
      var focusDay = r ? r.lesson.day : 1; openDays[focusDay] = true; if (g.length > 1) openDays[focusDay + 1] = true;
      if (h.status === 'upcoming') openDays[1] = true;
    }
    var allOpen = g.every(function (d) { return openDays[d.n]; });
    var html = '<div class="row row--between" style="margin:var(--s-4) 0 var(--s-2)"><span class="muted" style="font-size:13px">' + g.length + ' ' + (course.dayLabel.toLowerCase()) + 's &middot; ' + M.getLessons(courseId, cohortId).length + ' lessons</span><button type="button" class="btn btn--ghost btn--sm" id="toggleAll">' + (allOpen ? 'Collapse all' : 'Expand all') + '</button></div><div class="days">';
    g.forEach(function (d) {
      var done = d.lessons.filter(function (l) { return U.progress.get(l.id).done; }).length, sec = d.lessons.reduce(function (a, l) { return a + l.dur; }, 0), open = !!openDays[d.n];
      html += '<section class="day' + (open ? ' is-open' : '') + '"><h3 class="day__h"><button type="button" class="day__btn" aria-expanded="' + open + '" data-day="' + d.n + '">' +
        '<span class="day__num mono">' + course.dayLabel + ' ' + d.n + '</span><span class="day__title">' + U.esc(d.title) + '</span><span class="day__meta">' + d.lessons.length + ' lesson' + (d.lessons.length > 1 ? 's' : '') + ' &middot; ' + U.fmt.dur(sec) + '</span>' +
        (h.status === 'open' ? '<span class="day__done ' + (done === d.lessons.length ? 'is-all' : '') + '">' + (done === d.lessons.length ? U.i('check', 'lucide--sm') : '') + done + '/' + d.lessons.length + '</span>' : '') + U.i('chevron-down', 'day__chev') + '</button></h3>';
      if (open) {
        html += '<ul class="lessons">' + d.lessons.map(function (l) {
          var p = U.progress.get(l.id), locked = l.status === 'upcoming', cur = r && r.lesson.id === l.id;
          return '<li><a class="lrow' + (cur ? ' is-current' : '') + (locked ? ' is-locked' : '') + '" href="' + U.lessonUrl(l.id) + '">' + stateIcon(l) +
            '<span class="grow"><span class="lrow__t">' + U.esc(l.title) + '</span><span class="lrow__m"><span>Part ' + l.part + '</span><span>' + U.fmt.dur(l.dur) + '</span>' + (l.files.length ? '<span>' + U.i('paperclip', 'lucide--sm') + l.files.length + '</span>' : '') + '</span></span>' +
            (locked ? '<span class="badge badge--outline">Opens ' + U.fmt.short(l.availableOn) + '</span>' : (cur && !p.done ? '<span class="badge badge--accent">' + (p.pos > 0 ? 'Resume ' + U.fmt.clock(p.pos) : 'Up next') + '</span>' : '')) + '</a></li>';
        }).join('') + '</ul>';
      }
      html += '</section>';
    });
    html += '</div>';
    document.getElementById('panel-lessons').innerHTML = html; UW.icons();
    U.$$('.day__btn').forEach(function (b) { b.addEventListener('click', function () { var n = b.dataset.day; openDays[n] = !openDays[n]; renderLessons(); var nb = U.$('.day__btn[data-day="' + n + '"]'); if (nb) nb.focus(); }); });
    U.$('#toggleAll').addEventListener('click', function () { g.forEach(function (d) { openDays[d.n] = !allOpen; }); renderLessons(); });
  }

  /* ----- files tab ----- */
  function allFiles() {
    var out = [];
    course.files.forEach(function (f) { out.push({ f: f, l: null }); });
    M.getLessons(courseId, cohortId).forEach(function (l) { l.files.forEach(function (f) { out.push({ f: f, l: l }); }); });
    return out;
  }
  function renderFiles() {
    var files = allFiles(), types = {};
    files.forEach(function (x) { types[x.f.type] = (types[x.f.type] || 0) + 1; });
    var q = fileQ.toLowerCase();
    var vis = files.filter(function (x) { return (fileFilter === 'all' || x.f.type === fileFilter) && (!q || x.f.name.toLowerCase().indexOf(q) !== -1); });
    var typeNames = { pdf: 'PDF', pptx: 'Slides', docx: 'Docs', xlsx: 'Sheets' };
    var host = document.getElementById('panel-files');
    var html = '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:200px">' + U.i('search') + '<input class="input" id="fileQ" type="search" placeholder="Search files in this cohort" value="' + U.esc(fileQ) + '" aria-label="Search files"></div>' +
      '<button type="button" class="btn" id="dlAll">' + U.i('download') + 'Download all (' + vis.length + ')</button></div>' +
      '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)"><button type="button" class="chip" aria-pressed="' + (fileFilter === 'all') + '" data-f="all">All <span class="n">' + files.length + '</span></button>' +
      Object.keys(types).map(function (t) { return '<button type="button" class="chip" aria-pressed="' + (fileFilter === t) + '" data-f="' + t + '">' + (typeNames[t] || t) + ' <span class="n">' + types[t] + '</span></button>'; }).join('') + '</div>';
    if (!vis.length) html += '<div class="empty">' + U.i('file-search') + '<h3>' + (files.length ? 'No files match' : 'No files in this cohort yet') + '</h3><p>' + (files.length ? 'Try a different search or clear the type filter.' : 'Files appear here as your instructors upload them.') + '</p>' + (files.length ? '<button type="button" class="btn" id="clearF">Clear filters</button>' : '') + '</div>';
    else html += '<ul class="flist flist--full">' + vis.map(function (x) {
      var href = x.l ? U.lessonUrl(x.l.id, '&tab=files&file=' + x.f.id) : '#';
      return '<li class="frow frow--full">' + U.fileTile(x.f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(x.f.name) + '</span><span class="frow__meta truncate" style="display:block">' + (x.l ? course.dayLabel + ' ' + x.l.day + ' &middot; ' + U.esc(x.l.title) : 'Course file') + ' &middot; ' + x.f.size + ' &middot; Added ' + U.fmt.short(x.f.added) + '</span></span>' +
        (x.l ? '<a class="btn btn--sm btn--ghost" href="' + href + '">' + U.i('eye', 'lucide--sm') + 'Preview</a>' : '') + '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dl="' + U.esc(x.f.name) + '" aria-label="Download ' + U.esc(x.f.name) + '">' + U.i('download', 'lucide--sm') + '</button></li>';
    }).join('') + '</ul>';
    host.innerHTML = html; UW.icons();
    U.$$('[data-f]', host).forEach(function (b) { b.addEventListener('click', function () { fileFilter = b.dataset.f; renderFiles(); }); });
    var inp = U.$('#fileQ'); inp.addEventListener('input', function () { fileQ = inp.value; var pos = inp.selectionStart; renderFiles(); var n = U.$('#fileQ'); n.focus(); n.setSelectionRange(pos, pos); });
    var cf = U.$('#clearF'); if (cf) cf.addEventListener('click', function () { fileFilter = 'all'; fileQ = ''; renderFiles(); });
    U.$$('[data-dl]', host).forEach(function (b) { b.addEventListener('click', function () { U.toast('Downloading ' + b.dataset.dl, { icon: 'download' }); }); });
    U.$('#dlAll').addEventListener('click', function (e) {
      var b = e.currentTarget; b.classList.add('is-loading'); setTimeout(function () { b.classList.remove('is-loading'); U.toast('Zip ready: ' + vis.length + ' files from ' + M.getCohort(courseId, cohortId).label, { icon: 'archive' }); }, 1400);
    });
    document.getElementById('nFiles').textContent = files.length;
  }

  function renderAbout() {
    var h = M.getCohort(courseId, cohortId), ls = M.getLessons(courseId, cohortId);
    document.getElementById('panel-about').innerHTML = '<div class="about"><h3>This cohort</h3><dl class="dl"><dt>Cohort</dt><dd>' + U.esc(h.label) + '</dd><dt>Dates</dt><dd>' + U.esc(U.fmt.range(h.start, h.end)) + '</dd><dt>Instructor</dt><dd>' + U.esc(h.instructor) + '</dd><dt>Content</dt><dd>' + ls.length + ' recordings, ' + U.fmt.hours(ls.reduce(function (a, l) { return a + l.dur; }, 0)) + '</dd></dl><h3>What you get</h3><p class="muted">Every recording from the live course, the slides and handouts used in each session, and the course syllabus. Files stay available after the cohort ends.</p></div>';
  }

  /* ----- side column + head CTA ----- */
  function renderSide() {
    var r = U.resume(courseId, cohortId), host = document.getElementById('side'), h = M.getCohort(courseId, cohortId), st = U.stats(courseId, cohortId);
    var next = r ? '<div class="panel side-card"><div class="eyebrow" style="margin-bottom:10px">' + (r.kind === 'resume' ? 'Continue' : 'Up next') + '</div><a href="' + U.lessonUrl(r.lesson.id) + '" style="display:block;text-decoration:none">' + U.thumb(r.lesson) + '</a><div style="font-weight:600;margin-top:10px">' + course.dayLabel + ' ' + r.lesson.day + ' &middot; Part ' + r.lesson.part + '</div><div class="muted" style="font-size:13.5px">' + U.esc(r.lesson.title) + '</div><a class="btn btn--primary btn--block" style="margin-top:12px" href="' + U.lessonUrl(r.lesson.id) + '">' + U.i('play') + (r.kind === 'resume' ? 'Resume at ' + U.fmt.clock(r.pos) : 'Start') + '</a></div>'
      : '<div class="panel side-card"><div class="eyebrow">Locked</div><p class="muted" style="margin-top:6px;font-size:13.5px">Recordings unlock after each live session.</p></div>';
    var prog = h.status === 'open' ? '<div class="panel side-card"><div class="row row--between"><span class="eyebrow">This cohort</span><span class="pct">' + st.pct + '%</span></div><div class="progress' + (st.pct === 100 ? ' is-done' : '') + '" style="margin:10px 0 8px"><span style="width:' + st.pct + '%"></span></div><div class="muted" style="font-size:13px">' + st.done + ' of ' + st.total + ' lessons watched &middot; ' + U.fmt.hours(st.secLeft) + ' left</div></div>' : '';
    var cf = course.files.length ? '<div class="panel side-card"><div class="eyebrow" style="margin-bottom:6px">Course files</div><ul class="flist">' + course.files.map(function (f) { return '<li class="frow">' + U.fileTile(f.type, true) + '<span class="grow"><span class="frow__name truncate">' + U.esc(f.name) + '</span><span class="frow__meta">' + f.size + '</span></span><button type="button" class="btn btn--sm btn--icon btn--ghost" data-dl="' + U.esc(f.name) + '" aria-label="Download">' + U.i('download', 'lucide--sm') + '</button></li>'; }).join('') + '</ul></div>' : '';
    host.innerHTML = next + prog + cf; UW.icons();
    U.$$('[data-dl]', host).forEach(function (b) { b.addEventListener('click', function () { U.toast('Downloading ' + b.dataset.dl, { icon: 'download' }); }); });
    var cta = document.getElementById('headCta');
    cta.innerHTML = r ? '<a class="btn btn--primary btn--lg" href="' + U.lessonUrl(r.lesson.id) + '">' + U.i('play') + (r.kind === 'resume' ? 'Resume' : r.kind === 'rewatch' ? 'Rewatch' : 'Start watching') + '</a>' : '';
    UW.icons();
  }

  function renderUpcoming() {
    var h = M.getCohort(courseId, cohortId), host = document.getElementById('upcomingNote');
    host.innerHTML = h.status === 'upcoming' ? '<div class="callout callout--live" style="margin-bottom:var(--s-5)">' + U.i('radio') + '<div><strong>' + U.esc(h.label) + ' starts ' + U.fmt.date(h.start) + '.</strong> Live sessions run ' + U.esc(U.fmt.range(h.start, h.end)) + '. Each recording unlocks about an hour after its session ends. Meanwhile you can watch any earlier cohort.</div></div>' : '';
    UW.icons();
  }

  /* ----- tabs ----- */
  function setTab(t, focus) {
    tab = t;
    ['lessons', 'files', 'about'].forEach(function (n) {
      var on = n === t; var b = document.getElementById('tab-' + n); b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1;
      document.getElementById('panel-' + n).hidden = !on;
    });
    if (focus) document.getElementById('tab-' + t).focus();
    var u = new URL(location.href); if (t === 'lessons') u.searchParams.delete('tab'); else u.searchParams.set('tab', t); history.replaceState(null, '', u);
  }
  U.$$('.tab[role="tab"]').forEach(function (b, i, all) {
    b.addEventListener('click', function () { setTab(b.id.replace('tab-', '')); });
    b.addEventListener('keydown', function (e) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; e.preventDefault(); var n = all[(i + d + all.length) % all.length]; setTab(n.id.replace('tab-', ''), true); });
  });

  function renderAll() {
    renderCohorts(); renderUpcoming(); renderLessons(); renderFiles(); renderAbout(); renderSide();
    document.getElementById('nLessons').textContent = M.getLessons(courseId, cohortId).length;
  }
  renderAll(); setTab(tab);
  var welcome = U.store.get('welcome', null);
  if (welcome && welcome.course === courseId) {
    U.store.del('welcome');
    setTimeout(function () { U.toast('Added to My courses. It is free, so every lesson and file is open.', { icon: 'check-circle-2', ms: 5200 }); }, 500);
  }
  if (location.hash === '#cohorts') { var c = document.getElementById('cohorts'); if (c && !c.hidden) { c.scrollIntoView(); var on = U.$('.cchip.is-on'); if (on) on.focus(); } }
})();
