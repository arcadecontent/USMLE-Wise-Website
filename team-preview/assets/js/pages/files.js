/* Student: Files library. Every slide deck, handout and sheet across everything they own. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Why', title: 'Files are first-class', body: 'Students come back for the slides long after they finish a lesson. This page answers "where was that cardiac drug cheat sheet?" without remembering which day or which cohort it was in.' },
    { tag: 'Filters', title: 'Cohort filter only when it matters', body: 'The cohort menu stays disabled until a course with several cohorts is picked. Search matches file names; the command palette (<span class="kbd">/</span>) also matches lesson topics.' },
    { tag: 'Paging', title: 'Large libraries', body: 'Thousands of files are expected over time. The mock shows 30 at a time with "Show more". The real list should be paginated or virtualized on the server.' }
  ];
  U.shell({ role: 'student', active: 'files', crumbs: [['Files']] });

  var all = [];
  M.COURSES.forEach(function (c) {
    c.files.forEach(function (f) { all.push({ f: f, c: c, h: null, l: null }); });
    c.cohorts.forEach(function (h) { if (h.status !== 'open') return; M.getLessons(c.id, h.id).forEach(function (l) { l.files.forEach(function (f) { all.push({ f: f, c: c, h: h, l: l }); }); }); });
  });
  var state = { q: '', type: 'all', course: 'all', cohort: 'all', sort: 'new', limit: 30 };
  var types = { pdf: 'PDF', pptx: 'Slides', docx: 'Docs', xlsx: 'Sheets' };

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Files</h1><p class="page-sub">Slides, handouts and sheets from every course you own.</p></div></div>' +
    '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search file names" aria-label="Search file names"></div>' +
    '<select class="select" id="course" aria-label="Course" style="width:auto;min-width:200px"><option value="all">All courses</option>' + M.COURSES.map(function (c) { return '<option value="' + c.id + '">' + U.esc(c.short) + '</option>'; }).join('') + '</select>' +
    '<select class="select" id="cohort" aria-label="Cohort" style="width:auto;min-width:170px" disabled><option value="all">All cohorts</option></select>' +
    '<select class="select" id="sort" aria-label="Sort" style="width:auto"><option value="new">Newest first</option><option value="name">Name A to Z</option></select></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div id="results" aria-live="polite"></div>';

  function counts() { var o = { all: 0 }; Object.keys(types).forEach(function (t) { o[t] = 0; }); filtered(true).forEach(function (x) { o.all++; if (o[x.f.type] != null) o[x.f.type]++; }); return o; }
  function filtered(ignoreType) {
    var q = state.q.toLowerCase();
    return all.filter(function (x) {
      return (ignoreType || state.type === 'all' || x.f.type === state.type) && (state.course === 'all' || x.c.id === state.course) && (state.cohort === 'all' || (x.h && x.h.id === state.cohort)) && (!q || x.f.name.toLowerCase().indexOf(q) !== -1);
    });
  }
  function render() {
    var list = filtered(false);
    list.sort(state.sort === 'name' ? function (a, b) { return a.f.name.localeCompare(b.f.name); } : function (a, b) { return a.f.added < b.f.added ? 1 : a.f.added > b.f.added ? -1 : a.f.name.localeCompare(b.f.name); });
    var c = counts();
    document.getElementById('chips').innerHTML = '<button type="button" class="chip" data-t="all" aria-pressed="' + (state.type === 'all') + '">All <span class="n">' + c.all + '</span></button>' + Object.keys(types).map(function (t) { return '<button type="button" class="chip" data-t="' + t + '" aria-pressed="' + (state.type === t) + '">' + types[t] + ' <span class="n">' + c[t] + '</span></button>'; }).join('');
    var host = document.getElementById('results');
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('file-search') + '<h3>No files match</h3><p>Try fewer filters, or search by a word from the title like &ldquo;handout&rdquo; or &ldquo;cheat sheet&rdquo;.</p><button class="btn" id="clr" type="button">Clear filters</button></div>'; U.icons(); document.getElementById('clr').addEventListener('click', reset); return; }
    var shown = list.slice(0, state.limit);
    host.innerHTML = '<div class="muted" style="font-size:13px;margin-bottom:var(--s-2)">' + list.length + ' file' + (list.length > 1 ? 's' : '') + '</div><ul class="flist flist--full">' + shown.map(function (x) {
      // line 1: which course AND which cohort it belongs to; line 2: where in the cohort, size, date
      var line1 = U.esc(x.c.short) + (x.l && x.c.cohorts.length > 1 ? ' &middot; ' + U.esc(x.h.label) : '');
      var line2 = (x.l ? x.c.dayLabel + ' ' + x.l.day : 'Course file') + ' &middot; ' + x.f.size + ' &middot; Added ' + U.fmt.short(x.f.added);
      return '<li class="frow frow--full">' + U.fileTile(x.f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(x.f.name) + '</span><span class="frow__where truncate">' + line1 + '</span><span class="frow__meta truncate" style="display:block">' + line2 + '</span></span>' +
        (x.l ? '<a class="btn btn--sm btn--ghost" href="' + U.lessonUrl(x.l.id, '&tab=files&file=' + x.f.id) + '">' + U.i('eye', 'lucide--sm') + 'Open</a>' : '') +
        '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dl="' + U.esc(x.f.name) + '" aria-label="Download ' + U.esc(x.f.name) + '">' + U.i('download', 'lucide--sm') + '</button></li>';
    }).join('') + '</ul>' + (list.length > shown.length ? '<div style="text-align:center;margin-top:var(--s-5)"><button type="button" class="btn" id="more">Show ' + Math.min(30, list.length - shown.length) + ' more</button></div>' : '');
    U.icons();
    U.$$('[data-dl]', host).forEach(function (b) { b.addEventListener('click', function () { U.toast('Downloading ' + b.dataset.dl, { icon: 'download' }); }); });
    var more = document.getElementById('more'); if (more) more.addEventListener('click', function () { state.limit += 30; render(); });
  }
  function reset() { state = { q: '', type: 'all', course: 'all', cohort: 'all', sort: 'new', limit: 30 }; document.getElementById('q').value = ''; document.getElementById('course').value = 'all'; syncCohort(); document.getElementById('sort').value = 'new'; render(); }
  function syncCohort() {
    var sel = document.getElementById('cohort'), c = M.getCourse(state.course);
    if (!c || c.cohorts.length < 2) { sel.innerHTML = '<option value="all">All cohorts</option>'; sel.disabled = true; state.cohort = 'all'; return; }
    sel.disabled = false; sel.innerHTML = '<option value="all">All cohorts</option>' + c.cohorts.filter(function (h) { return h.status === 'open'; }).map(function (h) { return '<option value="' + h.id + '">' + U.esc(h.label) + '</option>'; }).join(''); sel.value = state.cohort;
  }
  document.getElementById('q').addEventListener('input', function (e) { state.q = e.target.value; state.limit = 30; render(); });
  document.getElementById('course').addEventListener('change', function (e) { state.course = e.target.value; state.cohort = 'all'; state.limit = 30; syncCohort(); render(); });
  document.getElementById('cohort').addEventListener('change', function (e) { state.cohort = e.target.value; state.limit = 30; render(); });
  document.getElementById('sort').addEventListener('change', function (e) { state.sort = e.target.value; render(); });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-t]'); if (b) { state.type = b.dataset.t; state.limit = 30; render(); } });
  render();
})();
