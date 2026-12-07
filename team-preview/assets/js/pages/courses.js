/* Student: My courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Rule', title: 'Everything the student bought is visible', body: 'A student sees every cohort of every course they own, past and upcoming. Buying a cohort is what unlocks the whole course, not just that one date range.' },
    { tag: 'Cohorts', title: 'Which cohort is shown', body: 'The chip shows the cohort the student last watched in this course. First visit, it defaults to the cohort they enrolled in (marked "Yours").' },
    { tag: 'Buying', title: 'Only what they own', body: 'This page lists enrolled courses and nothing else, so it never turns into a shop window. Courses they do not own, with prices, live in All courses. One quiet link at the bottom points there. No modal, no nag.' }
  ];
  U.shell({ role: 'student', active: 'courses', crumbs: [['Courses']] });

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><h1 class="page-title">My courses</h1><p class="page-sub">Everything you have enrolled in. Courses with several cohorts let you watch any of them.</p></div></div>' +
    '<div class="ccards">' + M.COURSES.map(function (c) { return U.courseCard(c); }).join('') + '</div>' +
    '<ul class="lockrows" style="margin-top:var(--s-12)"><li class="lockrow"><span class="lockrow__ico">' + U.i('layout-grid') + '</span><div class="grow"><div class="lockrow__t">Looking for something else?</div><div class="muted" style="font-size:13px">See every USMLE Wise course, including the ones you are not enrolled in yet.</div></div>' +
    '<a class="btn btn--sm" href="catalog.php">All courses' + U.i('arrow-right', 'lucide--sm') + '</a></li></ul>';
  U.icons();
})();
