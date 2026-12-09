/* Staff: overview. Answers "what needs me today?" first, numbers second. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'Start with what is broken or stuck', body: 'Staff open this page to find problems: a failed upload, a stuck video, students who stopped watching. Those come first, each with the one action that fixes it. Totals are secondary and sit in the table below.' },
    { tag: 'Rules', title: '"Stalled" definition', body: 'Proposed: enrolled in a live-or-recent cohort, under 25% complete, and no activity for 5+ days. Staff can change the threshold later; the point is a ready-made follow-up list.' },
    { tag: 'Data', title: 'Active cohorts table', body: 'One row per cohort that is live, upcoming, or still has students watching. Older cohorts stay reachable from Courses.' }
  ];
  U.shell({ role: 'staff', active: 'overview', crumbs: [['Overview']] });

  var cohortsRows = [
    ['step1-crash', 'dec26', 64, null, 'Starts tomorrow'], ['step1-crash', 'nov26', 186, 48, 'Recorded'], ['step2-crash', 'nov26', 73, 31, 'Live, Day 8 of 8 on Dec 9'],
    ['step1-crash', 'aug26', 142, 71, 'Recorded'], ['step2-crash', 'sep26', 58, 77, 'Recorded'], ['interview-prep', 'on-demand', 312, 44, 'Self-paced']
  ].map(function (r) {
    var c = M.getCourse(r[0]), h = M.getCohort(r[0], r[1]);
    var badge = r[4] === 'Starts tomorrow' ? '<span class="badge badge--live"><span class="badge__dot"></span>' + r[4] + '</span>' : r[4].indexOf('Live') === 0 ? '<span class="badge badge--live"><span class="badge__dot"></span>Live now</span>' : '<span class="badge">' + r[4] + '</span>';
    return '<tr tabindex="0" data-href="course.php?c=' + c.id + '&h=' + h.id + '"><td><div style="font-weight:550">' + U.esc(c.short) + '</div><div class="muted" style="font-size:12.5px">' + U.esc(h.label) + (r[1] === 'dec26' ? '' : '') + '</div></td><td class="muted nowrap">' + U.esc(U.fmt.range(h.start, h.end)) + '</td><td class="num">' + r[2] + '</td><td style="min-width:140px">' + (r[3] == null ? '<span class="muted">Not started</span>' : '<div class="row row--tight"><div class="progress grow"><span style="width:' + r[3] + '%"></span></div><span class="pct" style="width:34px;text-align:right">' + r[3] + '%</span></div>') + '</td><td>' + badge + '</td></tr>';
  }).join('');

  var act = M.ACTIVITY.map(function (a) { return '<li class="act"><span class="act__ico">' + U.i(a.icon, 'lucide--sm') + '</span><span class="grow"><strong>' + U.esc(a.who) + '</strong> ' + U.esc(a.what) + '</span><span class="muted nowrap" style="font-size:12.5px">' + a.when + '</span></li>'; }).join('');

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><div class="eyebrow">Monday, Dec 7</div><h1 class="page-title" style="margin-top:6px">Good evening, ' + M.STAFF.first + '</h1></div><div class="row"><a class="btn" href="course.php?c=step1-crash&h=dec26">' + U.i('calendar-plus') + 'New cohort</a><a class="btn btn--primary" href="course.php?c=step1-crash&h=nov26#uploads">' + U.i('upload') + 'Upload recording</a></div></div>' +
    '<div class="staff-grid"><div class="stack" style="gap:var(--s-8)">' +
      '<section aria-labelledby="attH"><div class="section-head"><h2 class="section-title" id="attH">Needs attention <span class="pct" style="margin-left:6px">4</span></h2></div><ul class="attn panel">' +
        '<li class="attn__row"><span class="attn__ico attn__ico--live">' + U.i('circle-alert') + '</span><div class="grow"><div class="attn__t">Upload failed: Day 10 Part 1, November 2026</div><div class="muted" style="font-size:13px">The file stopped at 41%. Students cannot see this lesson.</div></div><a class="btn btn--sm" href="course.php?c=step1-crash&h=nov26&focus=d10p1">Retry upload</a></li>' +
        '<li class="attn__row"><span class="attn__ico attn__ico--warn">' + U.i('loader') + '</span><div class="grow"><div class="attn__t">Processing: Day 9 Part 3, November 2026</div><div class="row row--tight" style="margin-top:6px;max-width:260px"><div class="progress grow"><span style="width:62%"></span></div><span class="pct">62%</span></div></div><a class="btn btn--sm btn--ghost" href="course.php?c=step1-crash&h=nov26&focus=d9p3">View</a></li>' +
        '<li class="attn__row"><span class="attn__ico attn__ico--warn">' + U.i('user-x') + '</span><div class="grow"><div class="attn__t">3 students have gone quiet in the November cohort</div><div class="muted" style="font-size:13px">Under 25% complete and inactive for 5 days or more.</div></div><a class="btn btn--sm" href="students.php?f=stalled">Review</a></li>' +
        '<li class="attn__row"><span class="attn__ico">' + U.i('calendar-clock') + '</span><div class="grow"><div class="attn__t">December cohort starts tomorrow with 64 students</div><div class="muted" style="font-size:13px">All 25 lessons are scheduled and waiting for recordings.</div></div><a class="btn btn--sm btn--ghost" href="course.php?c=step1-crash&h=dec26">Open</a></li></ul></section>' +
      '<section aria-labelledby="coH"><div class="section-head"><h2 class="section-title" id="coH">Active cohorts</h2><span class="row row--tight"><a class="small-link" href="analytics.php#cohorts">Cohort analytics</a><span class="muted" aria-hidden="true">&middot;</span><a class="small-link" href="courses.php">All courses</a></span></div><div class="table-wrap"><table class="table"><thead><tr><th>Course</th><th>Dates</th><th class="num">Students</th><th>Avg progress</th><th>Status</th></tr></thead><tbody>' + cohortsRows + '</tbody></table></div></section></div>' +
    '<aside><section aria-labelledby="actH"><div class="section-head"><h2 class="section-title" id="actH">Recent activity</h2></div><ul class="acts panel">' + act + '</ul></section></aside></div>';
  U.icons();
  U.$$('tr[data-href]').forEach(function (r) { r.addEventListener('click', function () { location.href = r.dataset.href; }); r.addEventListener('keydown', function (e) { if (e.key === 'Enter') location.href = r.dataset.href; }); });
})();
