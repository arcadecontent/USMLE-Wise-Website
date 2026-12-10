/* Student: All courses (everything USMLE Wise sells, enrolled or not). */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses']] });

  var ORDER = M.CATEGORIES;
  var inCat = function (c, e) { return M.categoriesOf(c).indexOf(e) > -1; };   // a course is listed under every category it belongs to
  var items = M.COURSES.map(function (c) { return { c: c, owned: true }; })
    .concat(M.CATALOG.map(function (c) { return { c: c, owned: false }; }))
    .sort(function (a, b) { return ORDER.indexOf(a.c.exam) - ORDER.indexOf(b.c.exam); });
  var exams = ORDER.filter(function (e) { return items.some(function (i) { return inCat(i.c, e); }); });
  var state = { exam: 'all' };

  function chips() {
    var n = function (e) { return items.filter(function (i) { return e === 'all' || inCat(i.c, e); }).length; };
    return ['all'].concat(exams).map(function (e) {
      return '<button type="button" class="chip" data-e="' + U.esc(e) + '" aria-pressed="' + (state.exam === e) + '">' + (e === 'all' ? 'All' : U.esc(e)) + ' <span class="n">' + n(e) + '</span></button>';
    }).join('');
  }

  function services() {
    return '<section style="margin-top:var(--s-12)" aria-labelledby="svH"><div class="section-head"><h2 class="section-title" id="svH">Coaching and services</h2></div><ul class="lockrows">' +
      M.SERVICES.map(function (s) {
        return '<li class="lockrow"><span class="lockrow__ico">' + U.i(s.icon) + '</span><div class="grow"><div class="lockrow__t">' + U.esc(s.title) + '</div><div class="muted" style="font-size:13px">' + U.esc(s.exam) + ' &middot; ' + U.esc(s.format) + ' &middot; ' + U.esc(s.blurb) + '</div></div>' +
          (s.url ? '<a class="btn btn--sm" href="' + U.esc(s.url) + '" target="_blank" rel="noopener">Learn more' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '') + '</li>';
      }).join('') + '</ul></section>';
  }

  function render() {
    document.getElementById('chips').innerHTML = chips();
    var shown = items.filter(function (i) { return state.exam === 'all' || inCat(i.c, state.exam); });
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
