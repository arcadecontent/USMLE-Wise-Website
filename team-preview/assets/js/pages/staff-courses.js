/* Staff: courses list. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Model', title: 'Course > Cohorts > Lessons', body: 'A course owns its cohorts; each cohort owns its own set of recordings and files. Opening a row lands in the editor for the newest cohort.' },
    { tag: 'Status', title: 'Draft vs Published', body: 'A draft course is invisible to students. Publishing is a course-level switch; individual lessons also have their own Draft/Published state inside the editor.' }
  ];
  U.shell({ role: 'staff', active: 'courses', crumbs: [['Courses']] });
  var meta = { 'step1-crash': { students: 392, updated: '3 days ago', status: 'Published' }, 'step2-crash': { students: 131, updated: 'Yesterday', status: 'Published' }, 'interview-prep': { students: 312, updated: '6 months ago', status: 'Published' } };
  var extra = [{ id: 'nbme-draft', title: 'NBME Style Coaching: Recordings', exam: 'Step 1 and Step 2', format: 'Cohort', cohorts: 0, lessons: 0, students: 0, updated: '1 week ago', status: 'Draft' }];
  var filter = 'all';
  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Courses</h1><p class="page-sub">Every course, its cohorts and its recordings.</p></div><button type="button" class="btn btn--primary" id="newCourse">' + U.i('plus') + 'New course</button></div>' +
    '<div class="row row--tight" style="margin-bottom:var(--s-4)" id="chips"></div><div id="tbl"></div>';
  function rows() {
    var out = M.COURSES.map(function (c) { var m = meta[c.id], latest = c.cohorts.filter(function (h) { return h.status === 'open'; })[0] || c.cohorts[0]; return { id: c.id, title: c.title, exam: c.exam, format: c.format, cohorts: c.cohorts.length, lessons: M.getLessons(c.id, latest.id).length, students: m.students, updated: m.updated, status: m.status, href: 'course.php?c=' + c.id + '&h=' + latest.id }; });
    return out.concat(extra.map(function (e) { e.href = null; return e; }));
  }
  function render() {
    var r = rows(), n = { all: r.length, Published: r.filter(function (x) { return x.status === 'Published'; }).length, Draft: r.filter(function (x) { return x.status === 'Draft'; }).length };
    document.getElementById('chips').innerHTML = [['all', 'All'], ['Published', 'Published'], ['Draft', 'Draft']].map(function (f) { return '<button type="button" class="chip" data-f="' + f[0] + '" aria-pressed="' + (filter === f[0]) + '">' + f[1] + ' <span class="n">' + n[f[0]] + '</span></button>'; }).join('');
    var vis = r.filter(function (x) { return filter === 'all' || x.status === filter; });
    document.getElementById('tbl').innerHTML = '<div class="table-wrap"><table class="table"><thead><tr><th>Course</th><th>Format</th><th class="num">Cohorts</th><th class="num">Lessons</th><th class="num">Students</th><th>Updated</th><th>Status</th></tr></thead><tbody>' + vis.map(function (x) {
      return '<tr ' + (x.href ? 'tabindex="0" data-href="' + x.href + '"' : 'data-draft="1" tabindex="0"') + '><td><div style="font-weight:550">' + U.esc(x.title) + '</div><div class="muted" style="font-size:12.5px">' + U.esc(x.exam) + '</div></td><td class="muted">' + U.esc(x.format) + '</td><td class="num">' + x.cohorts + '</td><td class="num">' + x.lessons + '</td><td class="num">' + x.students + '</td><td class="muted nowrap">' + x.updated + '</td><td><span class="badge ' + (x.status === 'Published' ? 'badge--ok' : '') + '">' + x.status + '</span></td></tr>';
    }).join('') + '</tbody></table></div>';
    U.$$('#chips [data-f]').forEach(function (b) { b.addEventListener('click', function () { filter = b.dataset.f; render(); }); });
    U.$$('#tbl tr[data-href]').forEach(function (t) { t.addEventListener('click', function () { location.href = t.dataset.href; }); t.addEventListener('keydown', function (e) { if (e.key === 'Enter') location.href = t.dataset.href; }); });
    U.$$('#tbl tr[data-draft]').forEach(function (t) { t.addEventListener('click', function () { U.toast('Empty draft: the editor would open here', { icon: 'pencil' }); }); });
  }
  document.getElementById('newCourse').addEventListener('click', function () { U.toast('The new-course flow would open here', { icon: 'plus' }); });
  render();
})();
