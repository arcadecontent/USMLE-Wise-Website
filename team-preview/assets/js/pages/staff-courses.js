/* Staff: courses list. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'staff', active: 'courses', crumbs: [['Courses']] });
  var meta = { 'step1-crash': { students: 392, updated: '3 days ago', status: 'Published' }, 'step2-crash': { students: 131, updated: 'Yesterday', status: 'Published' }, 'interview-prep': { students: 312, updated: '6 months ago', status: 'Published' }, 'slides-biostats': { students: 24, updated: 'Today', status: 'Published' } };
  var extra = [{ id: 'nbme-draft', title: 'NBME Style Coaching: Recordings', exam: 'Step 1 and Step 2', format: 'Cohort', cohorts: 0, lessons: 0, students: 0, updated: '1 week ago', status: 'Draft' }];
  var filter = 'all';
  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Courses</h1><p class="page-sub">Every course, its cohorts and its recordings.</p></div><div class="row row--wrap row--tight"><a class="btn" href="merge-courses.php">' + U.i('git-merge') + 'Merge courses</a><a class="btn btn--primary" href="new-course.php">' + U.i('plus') + 'New course</a></div></div>' +
    '<div class="row row--tight" style="margin-bottom:var(--s-4)" id="chips"></div><div id="tbl"></div>';
  function rows() {
    // courses made with New course come first (newest on top); a course the demo student added from All courses has no staff numbers here
    var made = M.CREATED.slice().reverse().map(function (c) { var co = M.getCourse(c.id); return { id: c.id, title: c.title, exam: c.exam, also: M.categoriesOf(c).slice(1), format: c.format, cohorts: co.cohorts.length, lessons: c.lessons, students: 0, updated: c.created === M.TODAY ? 'Today' : U.fmt.short(c.created), status: c.draft ? 'Draft' : 'Published', href: 'course.php?c=' + c.id + '&h=' + co.cohorts[0].id, made: true }; });
    var out = M.COURSES.filter(function (c) { return !c.created; }).map(function (c) { var m = meta[c.id] || { students: 0, updated: 'Recently', status: 'Published' }, latest = c.cohorts.filter(function (h) { return h.status === 'open'; })[0] || c.cohorts[0]; return { id: c.id, title: c.title, exam: c.exam, also: M.categoriesOf(c).slice(1), format: c.format, cohorts: c.cohorts.length, lessons: M.getLessons(c.id, latest.id).length, students: m.students + M.MERGED.filter(function (g) { return g.into.id === c.id; }).reduce(function (n, g) { return n + g.src.students; }, 0), updated: m.updated, status: m.status, href: 'course.php?c=' + c.id + '&h=' + latest.id }; });
    var alone = M.STANDALONE.map(function (s) { return { id: s.id, title: s.title, exam: s.exam, format: s.format, cohorts: 1, lessons: s.lessons, students: s.students, updated: s.updated, status: 'Published', href: null, mergeable: true }; });
    return made.concat(out, alone, extra.map(function (e) { e.href = null; return e; }));
  }
  function render() {
    var r = rows(), n = { all: r.length, Published: r.filter(function (x) { return x.status === 'Published'; }).length, Draft: r.filter(function (x) { return x.status === 'Draft'; }).length };
    document.getElementById('chips').innerHTML = [['all', 'All'], ['Published', 'Published'], ['Draft', 'Draft']].map(function (f) { return '<button type="button" class="chip" data-f="' + f[0] + '" aria-pressed="' + (filter === f[0]) + '">' + f[1] + ' <span class="n">' + n[f[0]] + '</span></button>'; }).join('');
    var vis = r.filter(function (x) { return filter === 'all' || x.status === filter; });
    document.getElementById('tbl').innerHTML = '<div class="table-wrap"><table class="table"><thead><tr><th>Course</th><th>Format</th><th class="num">Cohorts</th><th class="num">Lessons</th><th class="num">Students</th><th>Updated</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>' + vis.map(function (x) {
      return '<tr ' + (x.href ? 'tabindex="0" data-href="' + x.href + '"' : 'data-draft="1" tabindex="0"') + '><td><div style="font-weight:550">' + U.esc(x.title) + (x.made && x.updated === 'Today' ? ' <span class="badge badge--accent" style="vertical-align:1px">New</span>' : '') + '</div><div class="muted" style="font-size:12.5px">' + U.esc(x.exam) + (x.also && x.also.length ? ' &middot; also ' + U.esc(x.also.join(', ')) : '') + '</div></td><td class="muted">' + U.esc(x.format) + '</td><td class="num">' + x.cohorts + '</td><td class="num">' + x.lessons + '</td><td class="num">' + x.students + '</td><td class="muted nowrap">' + x.updated + '</td><td><span class="badge ' + (x.status === 'Published' ? 'badge--ok' : '') + '">' + x.status + '</span></td><td class="nowrap" style="text-align:right">' + (x.mergeable ? '<a class="btn btn--sm" href="merge-courses.php?from=' + x.id + '">' + U.i('git-merge', 'lucide--sm') + 'Merge</a>' : '') + '</td></tr>';
    }).join('') + '</tbody></table></div>';
    U.$$('#chips [data-f]').forEach(function (b) { b.addEventListener('click', function () { filter = b.dataset.f; render(); }); });
    U.$$('#tbl tr[data-href]').forEach(function (t) { t.addEventListener('click', function () { location.href = t.dataset.href; }); t.addEventListener('keydown', function (e) { if (e.key === 'Enter') location.href = t.dataset.href; }); });
    U.$$('#tbl tr[data-draft]').forEach(function (t) { t.addEventListener('click', function () { U.toast('The course editor would open here', { icon: 'pencil' }); }); });
    U.$$('#tbl a.btn').forEach(function (a) { a.addEventListener('click', function (e) { e.stopPropagation(); }); });
    U.icons();
  }
  render();
  if (U.qs('deleted')) U.toast('Deleted the draft course ' + U.qs('deleted'), { icon: 'trash-2' });
})();
