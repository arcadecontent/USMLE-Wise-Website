/* Student: All courses (everything USMLE Wise sells, enrolled or not). */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Rule', title: 'One list of everything', body: 'Every course USMLE Wise sells, in one place. Courses the student is enrolled in carry an "Enrolled" tag, their progress and a Resume button. The rest show a price. My courses stays a clean list of only what they own.' },
    { tag: 'Filter', title: 'By exam', body: 'Chips filter by exam (Step 1, Step 2 CK, Step 3, Match, Research). Counts include enrolled courses. The selection is not remembered, it is a quick filter, not a setting.' },
    { tag: 'Buying', title: 'What "View course" should do', body: 'Open an in-platform course preview: the same page the student knows, with every lesson visible but locked and an Enroll panel instead of Resume. Then a one-page checkout that reuses the Mastery card payment, with name and email already filled in. Not mocked yet: for now the button opens the public course page in a new tab.' },
    { tag: 'Services', title: 'Coaching is not a course', body: 'Live coaching and cohort programs have no price here because they are booked, not bought off the shelf. They sit below the courses and link to the website.' },
    { tag: 'Data', title: 'Placeholders', body: 'Prices, hours and lesson counts are invented. In the real build they come from the same product records that checkout uses, so the price shown here can never differ from the price charged.' }
  ];
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses']] });

  var ORDER = ['Step 1', 'Step 2 CK', 'Step 3', 'Match', 'Research'];
  var items = M.COURSES.map(function (c) { return { c: c, owned: true }; })
    .concat(M.CATALOG.map(function (c) { return { c: c, owned: false }; }))
    .sort(function (a, b) { return ORDER.indexOf(a.c.exam) - ORDER.indexOf(b.c.exam); });
  var exams = ORDER.filter(function (e) { return items.some(function (i) { return i.c.exam === e; }); });
  var state = { exam: 'all' };

  function chips() {
    var n = function (e) { return items.filter(function (i) { return e === 'all' || i.c.exam === e; }).length; };
    return ['all'].concat(exams).map(function (e) {
      return '<button type="button" class="chip" data-e="' + U.esc(e) + '" aria-pressed="' + (state.exam === e) + '">' + (e === 'all' ? 'All' : U.esc(e)) + ' <span class="n">' + n(e) + '</span></button>';
    }).join('');
  }

  function services() {
    return '<section style="margin-top:var(--s-12)" aria-labelledby="svH"><div class="section-head"><h2 class="section-title" id="svH">Coaching and services</h2></div><ul class="lockrows">' +
      M.SERVICES.map(function (s) {
        return '<li class="lockrow"><span class="lockrow__ico">' + U.i(s.icon) + '</span><div class="grow"><div class="lockrow__t">' + U.esc(s.title) + '</div><div class="muted" style="font-size:13px">' + U.esc(s.exam) + ' &middot; ' + U.esc(s.format) + ' &middot; ' + U.esc(s.blurb) + '</div></div>' +
          '<a class="btn btn--sm" href="' + s.url + '" target="_blank" rel="noopener">Learn more' + U.i('arrow-up-right', 'lucide--sm') + '</a></li>';
      }).join('') + '</ul></section>';
  }

  function render() {
    document.getElementById('chips').innerHTML = chips();
    var shown = items.filter(function (i) { return state.exam === 'all' || i.c.exam === state.exam; });
    document.getElementById('grid').innerHTML =
      '<div class="ccards">' + shown.map(function (i) { return i.owned ? U.courseCard(i.c, { flag: true }) : U.availCard(i.c); }).join('') + '</div>' +
      (state.exam === 'all' ? services() : '');
    U.icons();
  }

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><h1 class="page-title">All courses</h1><p class="page-sub">Everything USMLE Wise teaches. Courses you are enrolled in open right away.</p></div></div>' +
    '<div class="row row--tight row--wrap" style="margin-bottom:var(--s-6)" id="chips" role="group" aria-label="Filter by exam"></div>' +
    '<div id="grid" aria-live="polite"></div>';
  document.getElementById('chips').addEventListener('click', function (e) {
    var b = e.target.closest('[data-e]'); if (!b) return;
    state.exam = b.dataset.e; render();
    var again = document.querySelector('#chips [data-e="' + state.exam + '"]'); if (again) again.focus();
  });
  render();
})();
