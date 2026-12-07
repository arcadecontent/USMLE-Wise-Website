/* Student: My courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Rule', title: 'Everything the student bought is visible', body: 'A student sees every cohort of every course they own, past and upcoming. Buying a cohort is what unlocks the whole course, not just that one date range.' },
    { tag: 'Cohorts', title: 'Which cohort is shown', body: 'The chip shows the cohort the student last watched in this course. First visit, it defaults to the cohort they enrolled in (marked "Yours").' },
    { tag: 'Upsell', title: 'Not included', body: 'Courses they do not own are listed below, quietly, with a link to the public website. No modal, no nag.' }
  ];
  U.shell({ role: 'student', active: 'courses', crumbs: [['Courses']] });

  var cards = M.COURSES.map(function (c) {
    var cid = U.cohortSel.get(c.id), h = M.getCohort(c.id, cid), st = U.stats(c.id, cid), r = U.resume(c.id, cid);
    var hours = M.getLessons(c.id, cid).reduce(function (a, l) { return a + l.dur; }, 0);
    var open = c.cohorts.filter(function (x) { return x.status === 'open'; }).length;
    return '<article class="ccard">' +
      '<a class="ccard__thumb" href="' + U.courseUrl(c.id) + '" aria-hidden="true" tabindex="-1">' + U.courseThumb(c, cid) + '</a>' +
      '<div class="ccard__body">' +
        '<div class="row row--tight row--wrap"><span class="badge badge--outline">' + U.esc(c.exam) + '</span><span class="muted" style="font-size:12.5px">' + U.esc(c.format) + ' &middot; ' + U.fmt.hours(hours) + '</span></div>' +
        '<h2 class="ccard__title"><a href="' + U.courseUrl(c.id) + '">' + U.esc(c.title) + '</a></h2>' +
        '<p class="muted ccard__blurb">' + U.esc(c.blurb) + '</p>' +
        (c.cohorts.length > 1 ? '<div class="ccard__cohort">' + U.i('calendar-days', 'lucide--sm') + '<span>Last watched: <strong>' + U.esc(h.label) + '</strong></span><span class="muted">&middot; ' + open + ' recorded cohorts</span></div>' : '') +
        '<div class="crow__prog" style="margin-top:auto"><div class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></div><span class="pct">' + st.pct + '%</span></div>' +
        '<div class="row" style="margin-top:var(--s-3)">' + (r ? '<a class="btn btn--primary" href="' + U.lessonUrl(r.lesson.id) + '">' + U.i('play') + (r.kind === 'resume' ? 'Resume' : r.kind === 'start' ? 'Start' : r.kind === 'rewatch' ? 'Rewatch' : 'Continue') + '</a>' : '') +
        '<a class="btn btn--ghost" href="' + U.courseUrl(c.id) + '">Open course</a></div>' +
      '</div></article>';
  }).join('');

  var locked = M.CATALOG_LOCKED.map(function (c) {
    return '<li class="lockrow"><span class="lockrow__ico">' + U.i('lock') + '</span><div class="grow"><div class="lockrow__t">' + U.esc(c.title) + '</div><div class="muted" style="font-size:13px">' + U.esc(c.exam) + ' &middot; ' + U.esc(c.format) + ' &middot; ' + U.esc(c.blurb) + '</div></div>' +
      '<a class="btn btn--sm" href="' + c.url + '" target="_blank" rel="noopener">Learn more' + U.i('arrow-up-right', 'lucide--sm') + '</a></li>';
  }).join('');

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><h1 class="page-title">My courses</h1><p class="page-sub">Everything you have enrolled in. Courses with several cohorts let you watch any of them.</p></div></div>' +
    '<div class="ccards">' + cards + '</div>' +
    '<section style="margin-top:var(--s-12)" aria-labelledby="moreH"><div class="section-head"><h2 class="section-title" id="moreH">More from USMLE Wise</h2></div><ul class="lockrows">' + locked + '</ul></section>';
  U.icons();
})();
