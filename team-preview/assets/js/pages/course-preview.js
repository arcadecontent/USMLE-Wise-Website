/* Student: overview of a course the student is not enrolled in. Opened from All courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var id = U.qs('c');
  // A course they already own has its real course page; never show a sales page for it.
  if (id && M.getCourse(id)) { location.replace(U.courseUrl(id)); return; }
  var c = M.getCatalog(id);

  window.UW_NOTES = [
    { tag: 'Rule', title: 'An overview, not a sales page', body: 'Clicking a course the student is not enrolled in opens this page inside the platform. It explains the course in general: what it is, what they will learn, the outline, who teaches it, the price. They never get sent to the website to find out what a course is.' },
    { tag: 'Website', title: 'The website link is optional', body: 'The small "View on usmlewise.com" link under the price only appears when the course has a website page. Staff set it per course (Course page panel in the staff course editor) and can leave it empty. "Research Wise" in this demo has none, so it shows no link at all.' },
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

  var initials = c.instructor.replace(/^Dr\.\s*/, '').split(' ').map(function (w) { return w.charAt(0); }).join('');
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };

  var outline = c.outline.map(function (m, i) {
    return '<details class="outline__mod"' + (i === 0 ? ' open' : '') + '><summary><span class="outline__t">' + U.esc(m.t) + '</span><span class="muted outline__n">' + plural(m.lessons.length, 'lesson') + '</span>' + U.i('chevron-down', 'lucide--sm outline__chev') + '</summary>' +
      '<ul class="outline__list">' + m.lessons.map(function (t) { return '<li class="outline__row">' + U.i('lock', 'lucide--sm') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul></details>';
  }).join('');

  var learn = c.learn.map(function (t) { return '<li>' + U.i('check') + '<span>' + U.esc(t) + '</span></li>'; }).join('');

  var includes = [
    [plural(c.lessons, 'recorded lesson'), 'play-circle'],
    [U.fmt.hours(c.hours * 3600) + ' of video', 'clock'],
    [c.files + ' slide decks and handouts', 'paperclip'],
    ['Watch whenever you like', 'infinity']
  ].map(function (x) { return '<li>' + U.i(x[1], 'lucide--sm') + '<span>' + x[0] + '</span></li>'; }).join('');

  page.innerHTML =
    '<div class="course-grid cprev">' +
      '<div class="cprev__main">' +
        '<div class="cprev__hero">' + U.courseThumb(c) + '</div>' +
        '<div class="eyebrow" style="margin-top:var(--s-6)">' + U.esc(c.exam) + ' &middot; ' + U.esc(c.format) + '</div>' +
        '<h1 class="page-title" style="margin-top:6px">' + U.esc(c.title) + '</h1>' +
        '<p class="cprev__lede">' + U.esc(c.blurb) + '</p>' +
        '<ul class="cprev__facts"><li>' + U.i('clock', 'lucide--sm') + U.fmt.hours(c.hours * 3600) + ' of video</li><li>' + U.i('play-circle', 'lucide--sm') + plural(c.lessons, 'lesson') + '</li><li>' + U.i('paperclip', 'lucide--sm') + 'Slides and handouts</li></ul>' +
        '<section class="cprev__sec" aria-labelledby="aboutH"><h2 class="section-title" id="aboutH">About this course</h2><p>' + U.esc(c.about) + '</p></section>' +
        '<section class="cprev__sec" aria-labelledby="learnH"><h2 class="section-title" id="learnH">What you will learn</h2><ul class="checks">' + learn + '</ul></section>' +
        '<section class="cprev__sec" aria-labelledby="outH"><h2 class="section-title" id="outH">Course outline</h2><div class="outline">' + outline + '</div></section>' +
        '<section class="cprev__sec" aria-labelledby="byH"><h2 class="section-title" id="byH">Taught by</h2><div class="row"><span class="avatar" aria-hidden="true">' + U.esc(initials) + '</span><div><div style="font-weight:600">' + U.esc(c.instructor) + '</div><div class="muted" style="font-size:13px">USMLE Wise instructor</div></div></div></section>' +
      '</div>' +
      '<aside class="course-side" aria-label="Enroll">' +
        '<div class="panel side-card cprev__buy">' +
          '<div class="cprev__price">$' + c.price + '</div>' +
          '<button type="button" class="btn btn--primary btn--lg" id="enroll">Enroll</button>' +
          '<ul class="cprev__incl">' + includes + '</ul>' +
          (c.url ? '<a class="small-link cprev__site" href="' + U.esc(c.url) + '" target="_blank" rel="noopener">View on usmlewise.com' + U.i('arrow-up-right', 'lucide--sm') + '</a>' : '') +
        '</div>' +
        '<a class="small-link" href="catalog.php" style="align-self:flex-start">' + U.i('arrow-left', 'lucide--sm') + 'All courses</a>' +
      '</aside>' +
    '</div>';

  document.getElementById('enroll').addEventListener('click', function () {
    U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in.', { icon: 'credit-card', ms: 5600 });
  });
  U.icons();
})();
