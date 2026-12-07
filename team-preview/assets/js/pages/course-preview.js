/* Student: overview of a course the student is not enrolled in. Opened from All courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var id = U.qs('c');
  // A course they already own has its real course page; never show a sales page for it.
  if (id && M.getCourse(id)) { location.replace(U.courseUrl(id)); return; }
  var c = M.getCatalog(id);

  window.UW_NOTES = [
    { tag: 'Rule', title: 'An overview, not a sales page', body: 'Clicking a course the student is not enrolled in opens this page inside the platform. It explains the course in general. They never get sent to the website to find out what a course is.' },
    { tag: 'Layout', title: 'Everything to decide, in one card', body: 'The card at the top holds the photo and everything needed to decide: title, short description, key facts, instructor, price, the Enroll button and the optional website link. The photo is a thumbnail, not a banner, so the information starts at the top of the screen. The longer detail (about, what they will learn, the outline) sits below.' },
    { tag: 'Website', title: 'The website link is optional', body: 'The small "View on usmlewise.com" link next to the price only appears when the course has a website page. Staff set it per course (Course page panel in the staff course editor) and can leave it empty. "Research Wise" in this demo has none, so it shows no link at all.' },
    { tag: 'Outline', title: 'Locked, not hidden', body: 'The lesson list is visible so the student can judge the course, but every lesson is locked. No video, no files, until they enroll.' },
    { tag: 'Enroll', title: 'Checkout comes next', body: 'The Enroll button is not wired up yet. It will open a one-page checkout with name and email already filled in, then land the student back in My courses.' },
    { tag: 'Data', title: 'Placeholders', body: 'Prices, hours, lesson counts, descriptions and instructor names are invented for this mockup.' }
  ];
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses', 'catalog.php'], [c ? c.title : 'Course not found']] });
  var page = document.getElementById('page');

  if (!c) {
    page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">We could not find that course</h1><p>It may have been renamed or removed.</p><a class="btn btn--primary" href="catalog.php">Back to all courses</a></div>';
    U.icons(); return;
  }

  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };

  var outline = c.outline.map(function (m, i) {
    return '<details class="outline__mod"' + (i === 0 ? ' open' : '') + '><summary><span class="outline__t">' + U.esc(m.t) + '</span><span class="muted outline__n">' + plural(m.lessons.length, 'lesson') + '</span>' + U.i('chevron-down', 'lucide--sm outline__chev') + '</summary>' +
      '<ul class="outline__list">' + m.lessons.map(function (t) { return '<li class="outline__row">' + U.i('lock', 'lucide--sm') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul></details>';
  }).join('');

  var learn = c.learn.map(function (t) { return '<li>' + U.i('check') + '<span>' + U.esc(t) + '</span></li>'; }).join('');

  page.innerHTML =
    '<section class="panel cprev__card" aria-labelledby="cprevH">' +
      '<div class="cprev__img">' + U.courseThumb(c) + '</div>' +
      '<div class="cprev__info">' +
        '<div class="eyebrow">' + U.esc(c.exam) + ' &middot; ' + U.esc(c.format) + '</div>' +
        '<h1 class="page-title" id="cprevH" style="margin-top:6px">' + U.esc(c.title) + '</h1>' +
        '<p class="cprev__lede">' + U.esc(c.blurb) + '</p>' +
        '<ul class="cprev__facts">' +
          '<li>' + U.i('clock', 'lucide--sm') + U.fmt.hours(c.hours * 3600) + ' of video</li>' +
          '<li>' + U.i('play-circle', 'lucide--sm') + plural(c.lessons, 'lesson') + '</li>' +
          '<li>' + U.i('paperclip', 'lucide--sm') + c.files + ' slide decks and handouts</li>' +
          '<li>' + U.i('user-round', 'lucide--sm') + 'Taught by ' + U.esc(c.instructor) + '</li>' +
        '</ul>' +
        '<div class="cprev__buy">' +
          '<div class="cprev__price">$' + c.price + '</div>' +
          '<button type="button" class="btn btn--primary btn--lg" id="enroll">Enroll</button>' +
          (c.url ? '<a class="small-link cprev__site" href="' + U.esc(c.url) + '" target="_blank" rel="noopener">View on usmlewise.com' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '') +
        '</div>' +
      '</div>' +
    '</section>' +
    '<div class="cprev__cols">' +
      '<div>' +
        '<section class="cprev__sec" aria-labelledby="aboutH"><h2 class="section-title" id="aboutH">About this course</h2><p>' + U.esc(c.about) + '</p></section>' +
        '<section class="cprev__sec" aria-labelledby="learnH"><h2 class="section-title" id="learnH">What you will learn</h2><ul class="checks">' + learn + '</ul></section>' +
      '</div>' +
      '<section class="cprev__sec" aria-labelledby="outH"><h2 class="section-title" id="outH">Course outline</h2><div class="outline">' + outline + '</div></section>' +
    '</div>';

  document.getElementById('enroll').addEventListener('click', function () {
    U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in.', { icon: 'credit-card', ms: 5600 });
  });
  U.icons();
})();
