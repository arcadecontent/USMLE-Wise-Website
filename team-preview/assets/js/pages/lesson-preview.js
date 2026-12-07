/* Student: a free preview lesson, or a lesson of a free course, for a course the student has not enrolled in yet.
   lesson.js hands over (window.UW_LESSON_PREVIEW) when the lesson's course is not owned. Video only: files, notes
   and progress tracking unlock when they enroll. */
(function () {
  'use strict';
  var lesson = window.UW_LESSON_PREVIEW; if (!lesson) return;
  var M = MOCK, U = UW;
  var course = M.getCourse(lesson.course), cohort = M.getCohort(course.id, lesson.cohort);
  var free = course.price === 0;
  var all = M.getLessons(course.id, cohort.id), idx = all.indexOf(lesson);
  var canWatch = lesson.free && lesson.status !== 'upcoming';
  var freeCount = all.filter(function (l) { return l.free; }).length, lockedCount = all.length - freeCount;
  var after = all[idx + 1] || null, nextFree = after && after.free && after.status !== 'upcoming' ? after : null;
  var prevL = all[idx - 1] || null, prevFree = prevL && prevL.free && prevL.status !== 'upcoming' ? prevL : null;

  window.UW_NOTES = [
    { tag: 'Rule', title: 'Free previews', body: 'Staff can mark any lesson of a paid course as a free preview. A student who has not enrolled can watch just those lessons, nothing else. Files, notes and progress tracking unlock when they enroll.' },
    { tag: 'Free course', title: 'Completely free courses', body: 'A course priced at zero has every lesson open to watch. Adding it to My courses is one click, no checkout, and unlocks the files and saves progress.' },
    { tag: 'Banner', title: 'Always say what this is', body: 'A banner under the video says this is a free preview and what enrolling adds, with the Enroll button right there. The student is never left wondering why the rest of the course is locked.' },
    { tag: 'End of video', title: 'No dead end', body: 'When the preview ends, the next free lesson plays if there is one. If not, the video area becomes an invitation to enroll, with a link back to the full course outline.' },
    { tag: 'Locked lessons', title: 'Visible but closed', body: 'The lesson list beside the video shows the whole course. Free lessons are playable, the rest show a lock and cannot be opened. Typing the address of a locked lesson shows the same locked state.' },
    { tag: 'Note', title: 'This video is simulated', body: 'There is no real video. The timer, scrubbing and speed are faked so the behavior can be reviewed.' }
  ];
  U.shell({ role: 'student', active: 'catalog', crumbs: [['All courses', 'catalog.php'], [course.title, U.previewUrl(course.id)], [lesson.title]] });
  document.title = lesson.title + ' | USMLE Wise Mastery';

  var cta = free ? 'Add to My courses' : 'Enroll for $' + course.price;
  function enrollAction() {
    if (free) U.enroll(course.id);
    else U.toast('Checkout is the next screen to design. It will open here with your name and email already filled in.', { icon: 'credit-card', ms: 5600 });
  }

  var page = document.getElementById('page'); page.classList.add('page--flush');
  var partsInModule = all.filter(function (l) { return l.day === lesson.day; }).length;
  var banner = canWatch
    ? '<div class="callout cpv__banner">' + U.i(free ? 'gift' : 'play-circle') + '<div class="grow"><strong>' + (free ? 'This course is free.' : 'Free preview.') + '</strong> ' +
        (free ? 'Add it to My courses to save your progress and unlock the files.' : 'You are watching a free lesson from ' + U.esc(course.title) + '. Enroll to unlock the other ' + lockedCount + ' lesson' + (lockedCount === 1 ? '' : 's') + ', the files and your progress.') +
        '</div><button type="button" class="btn btn--primary btn--sm" data-enroll>' + cta + '</button></div>'
    : '<div class="callout cpv__banner callout--live">' + U.i('lock') + '<div class="grow"><strong>This lesson is part of the full course.</strong> ' + (freeCount ? freeCount + ' lesson' + (freeCount === 1 ? '' : 's') + ' of this course ' + (freeCount === 1 ? 'is' : 'are') + ' free to preview.' : 'Enroll to watch it.') +
        '</div><button type="button" class="btn btn--primary btn--sm" data-enroll>' + cta + '</button></div>';

  page.innerHTML =
    '<div class="lesson"><div class="lesson__main">' +
      '<div class="stage-wrap"><div id="stage"></div></div>' +
      '<div class="lesson__pad">' + banner +
        '<div class="lesson__head"><div class="grow">' +
          '<div class="eyebrow">' + U.esc(course.short) + ' &middot; ' + course.dayLabel + ' ' + lesson.day + ', ' + U.esc(lesson.dayTitle) + '</div>' +
          '<h1 class="lesson__title">' + U.esc(lesson.title) + '</h1>' +
          '<div class="lesson__meta"><span>Part ' + lesson.part + ' of ' + partsInModule + '</span><span>' + U.fmt.dur(lesson.dur) + '</span><span>' + U.esc(lesson.instructor) + '</span>' + (lesson.free ? '<span class="badge badge--ok">' + (free ? 'Free' : 'Free preview') + '</span>' : '<span class="badge badge--outline">' + U.i('lock') + 'Locked</span>') + '</div></div>' +
          '<div class="lesson__actions">' +
            '<a class="btn btn--icon" aria-label="Previous lesson" ' + (prevFree ? 'href="' + U.lessonUrl(prevFree.id) + '"' : 'aria-disabled="true"') + '>' + U.i('chevron-left') + '</a>' +
            '<a class="btn btn--icon" aria-label="Next lesson" ' + (nextFree ? 'href="' + U.lessonUrl(nextFree.id) + '"' : 'aria-disabled="true"') + '>' + U.i('chevron-right') + '</a></div></div>' +
        '<div class="tabs" role="tablist" aria-label="Lesson sections">' +
          '<button class="tab" role="tab" id="tab-overview" type="button">Overview</button>' +
          '<button class="tab tab--lessons" role="tab" id="tab-lessons" type="button">Lessons</button></div>' +
        '<div class="tab-panel" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview"></div>' +
        '<div class="tab-panel" id="panel-lessons" role="tabpanel" aria-labelledby="tab-lessons" hidden></div>' +
      '</div></div>' +
    '<aside class="lesson__aside" id="aside" aria-label="Course lessons"></aside></div>';

  /* ---------- player ---------- */
  var stage = document.getElementById('stage'), player = null;
  if (!canWatch) {
    U.PlayerBlocked(stage, lesson, 'upcoming', { title: lesson.status === 'upcoming' ? 'Opens ' + U.fmt.date(lesson.availableOn) : 'Part of the full course', body: lesson.status === 'upcoming' ? 'This recording unlocks after the live session.' : 'Enroll to watch this lesson. ' + (freeCount ? 'The free preview lessons are open to everyone.' : '') });
  } else {
    var endHtml = null;
    if (!nextFree) {
      endHtml = free
        ? '<div class="eyebrow" style="color:var(--stage-text-2)">That was the last lesson</div><div class="player__endttl">Add this free course to My courses to keep your place and get the files.</div><div class="row" style="justify-content:center;margin-top:14px"><button type="button" class="btn btn--primary" data-enroll>' + cta + '</button><a class="btn" href="' + U.previewUrl(course.id) + '">See the course</a></div>'
        : '<div class="eyebrow" style="color:var(--stage-text-2)">End of the free preview</div><div class="player__endttl">Want to keep watching? ' + lockedCount + ' more lesson' + (lockedCount === 1 ? '' : 's') + ' unlock when you enroll.</div><div class="row" style="justify-content:center;margin-top:14px"><button type="button" class="btn btn--primary" data-enroll>' + cta + '</button><a class="btn" href="' + U.previewUrl(course.id) + '">See the full course</a></div>';
    }
    player = U.Player(stage, lesson, { start: 0, autoplay: U.qs('autoplay') === '1', completed: true, next: nextFree, endHtml: endHtml, onSave: function () {} });
  }

  /* ---------- overview ---------- */
  function renderOverview() {
    var filesHtml = lesson.files.length
      ? '<h3 class="ov__h">Files <span class="muted" style="font-weight:400">(unlock when you enroll)</span></h3><ul class="flist">' + lesson.files.map(function (f) {
          return '<li class="frow is-locked">' + U.fileTile(f.type, true) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta" style="display:block">' + f.size + '</span></span><span class="ls-state is-locked">' + U.i('lock') + '</span></li>';
        }).join('') + '</ul>' : '';
    document.getElementById('panel-overview').innerHTML =
      '<div class="ov"><div class="ov__main"><p class="ov__desc">' + U.esc(lesson.desc) + '</p>' +
      '<h3 class="ov__h">Chapters</h3><ol class="chapters">' + lesson.chapters.map(function (c) { return '<li><button type="button" class="chap" data-t="' + c.t + '"><span class="chap__t mono">' + U.fmt.clock(c.t) + '</span><span>' + U.esc(c.title) + '</span></button></li>'; }).join('') + '</ol>' + filesHtml + '</div>' +
      '<div class="ov__side"><h3 class="ov__h" style="margin-top:0">Taught by</h3><div class="row"><span class="avatar avatar--lg">' + lesson.instructor.replace('Dr. ', '').split(' ').map(function (w) { return w[0]; }).join('') + '</span><div><div style="font-weight:600">' + U.esc(lesson.instructor) + '</div><div class="muted" style="font-size:13px">' + U.esc(course.title) + '</div></div></div></div></div>';
    U.$$('.chap').forEach(function (b) {
      b.addEventListener('click', function () {
        if (!player) { U.toast('Enroll to watch this lesson', { icon: 'lock' }); return; }
        player.seek(+b.dataset.t); player.play(); document.getElementById('stage').scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      });
    });
  }

  /* ---------- aside: the whole course, free lessons open, the rest locked ---------- */
  function buildSide() {
    var side = document.createElement('div'); side.className = 'side';
    var top = document.createElement('div'); top.className = 'side__picker cpv__enroll';
    top.innerHTML = '<div class="cpv__price">' + (free ? 'Free' : '$' + course.price) + '</div><button type="button" class="btn btn--primary" data-enroll>' + cta + '</button>' +
      '<a class="small-link" href="' + U.previewUrl(course.id) + '">See the full course</a>';
    side.appendChild(top);
    var head = document.createElement('div'); head.className = 'side__head';
    head.innerHTML = '<div class="row row--between"><h2 class="section-title" style="font-size:var(--fs-4)">Lessons</h2><span class="pct">' + freeCount + ' of ' + all.length + ' ' + (free ? 'free' : 'free to preview') + '</span></div>';
    side.appendChild(head);
    var list = document.createElement('div'); list.className = 'side__list';
    var g = []; all.forEach(function (l) { var d = g[g.length - 1]; if (!d || d.n !== l.day) { d = { n: l.day, title: l.dayTitle, ls: [] }; g.push(d); } d.ls.push(l); });
    list.innerHTML = g.map(function (d) {
      return '<section class="sday"><div class="sday__btn" style="cursor:default"><span class="grow"><span class="eyebrow" style="display:block">' + course.dayLabel + ' ' + d.n + '</span><span class="sday__t">' + U.esc(d.title) + '</span></span></div><ul>' +
        d.ls.map(function (l) {
          var cur = l.id === lesson.id, open = l.free && l.status !== 'upcoming';
          var inner = '<span class="srow__ico">' + U.i(open ? (cur ? 'play-circle' : 'circle-play') : 'lock') + '</span><span class="grow"><span class="srow__t">' + U.esc(l.title) + '</span><span class="srow__m">Part ' + l.part + ' &middot; ' + U.fmt.dur(l.dur) + '</span></span>' + (open && !free ? '<span class="badge badge--ok">Free</span>' : '');
          return '<li>' + (open ? '<a class="srow' + (cur ? ' is-current' : '') + '" href="' + U.lessonUrl(l.id) + '"' + (cur ? ' aria-current="true"' : '') + '>' + inner + '</a>' : '<div class="srow is-locked" title="Unlocks when you enroll">' + inner + '</div>') + '</li>';
        }).join('') + '</ul></section>';
    }).join('');
    side.appendChild(list);
    return side;
  }
  function renderAside() {
    var aside = document.getElementById('aside'), mob = document.getElementById('panel-lessons');
    aside.innerHTML = ''; aside.appendChild(buildSide()); mob.innerHTML = ''; mob.appendChild(buildSide());
    U.icons();
    var c = aside.querySelector('.is-current'), l = aside.querySelector('.side__list');
    if (c && l) l.scrollTop = Math.max(0, c.getBoundingClientRect().top - l.getBoundingClientRect().top + l.scrollTop - 120);
  }

  /* ---------- tabs + enroll buttons ---------- */
  function setTab(t, focus) {
    ['overview', 'lessons'].forEach(function (n) { var on = n === t, b = document.getElementById('tab-' + n); b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1; document.getElementById('panel-' + n).hidden = !on; });
    if (focus) document.getElementById('tab-' + t).focus();
  }
  U.$$('.tab[role="tab"]').forEach(function (b, i, arr) {
    b.addEventListener('click', function () { setTab(b.id.replace('tab-', '')); });
    b.addEventListener('keydown', function (e) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; e.preventDefault(); setTab(arr[(i + d + arr.length) % arr.length].id.replace('tab-', ''), true); });
  });
  document.addEventListener('click', function (e) { if (e.target.closest('[data-enroll]')) enrollAction(); });

  renderOverview(); renderAside(); setTab('overview'); U.icons();
})();
