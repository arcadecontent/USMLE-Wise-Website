/* Student: My courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'courses', crumbs: [['Courses']] });

  // resources the student owns (bought, or added when free) sit under the courses, newest first, with the same cards as the Resources page
  var owned = M.libraryIds().map(M.getResource).filter(Boolean).reverse();
  var resources = owned.length ? '<section aria-labelledby="resH" style="margin-top:var(--s-10)"><div class="section-head"><h2 class="section-title" id="resH">Your resources</h2><span class="muted" style="font-size:13px">' + owned.length + (owned.length === 1 ? ' resource' : ' resources') + ' in your library</span></div><div class="ccards">' + owned.map(function (r) { return U.resourceCard(r); }).join('') + '</div></section>' : '';

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><h1 class="page-title">My courses</h1><p class="page-sub">Everything you have enrolled in or bought. Courses with several cohorts let you watch any of them.</p></div></div>' +
    '<div class="ccards">' + M.COURSES.map(function (c) { return U.courseCard(c); }).join('') + '</div>' + resources +
    '<ul class="lockrows" style="margin-top:var(--s-12)"><li class="lockrow"><span class="lockrow__ico">' + U.i('layout-grid') + '</span><div class="grow"><div class="lockrow__t">Looking for something else?</div><div class="muted" style="font-size:13px">See every USMLE Wise course and resource, including the ones you do not have yet.</div></div>' +
    '<span class="row row--tight row--wrap"><a class="btn btn--sm" href="catalog.php">All courses' + U.i('arrow-right', 'lucide--sm') + '</a><a class="btn btn--sm" href="resources.php">Resources' + U.i('arrow-right', 'lucide--sm') + '</a></span></li></ul>';
  U.icons();
})();
