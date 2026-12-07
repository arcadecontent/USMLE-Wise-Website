/* Student home: one clear next action, then everything else. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'One next action', body: 'The big panel is the only thing that should shout. It always resumes the lesson the student last touched. If nothing is in progress it points at the next unwatched lesson.' },
    { tag: 'Data', title: 'Resume position', body: 'The player saves its position every ~10 s and on pause/exit. "Resume at 18:20" comes from that value, per lesson, per student.' },
    { tag: 'Cohorts', title: 'Cohort chips', body: 'Each course row shows the cohort the student was last watching. Clicking the chip goes to that course with the cohort selector focused. "+3 earlier cohorts" is a hint that the other recordings exist.' },
    { tag: 'Photos', title: 'Course photos', body: 'Course rows and the Continue watching panel use the course photo, the same image as My courses and All courses, so a course looks the same everywhere. A course with no photo falls back to a generated title card.' },
    { tag: 'Browse', title: 'Courses to buy are not here', body: 'Home stays about what the student is already doing. Courses they could buy live in All courses (sidebar), not as banners on this page.' },
    { tag: 'Files', title: 'New files', body: 'Staff can add or replace files after a course ends. Anything added in the last 14 days in a cohort the student can access shows here, newest first.' }
  ];
  U.shell({ role: 'student', active: 'home', crumbs: [['Home']] });

  var last = U.last(), course = M.getCourse(last.course), cohort = M.getCohort(last.course, last.cohort);
  var p = U.progress.get(last.id);
  var resumeLabel = p.done ? 'Watch again' : (p.pos > 5 ? 'Resume at ' + U.fmt.clock(p.pos) : 'Start lesson');
  var hr = new Date().getHours();
  var greet = hr < 5 ? 'Late night' : hr < 12 ? 'Good morning' : hr < 18 ? 'Good afternoon' : 'Good evening';
  var today = 'Monday, Dec 7';

  var courseRows = M.COURSES.map(function (c) {
    var cid = U.cohortSel.get(c.id), h = M.getCohort(c.id, cid), st = U.stats(c.id, cid), r = U.resume(c.id, cid);
    var others = c.cohorts.length - 1;
    return '<li class="crow">' +
      '<a class="crow__thumb" href="' + U.courseUrl(c.id) + '" tabindex="-1" aria-hidden="true">' + U.courseThumb(c, cid) + '</a>' +
      '<div class="crow__main"><a class="crow__title" href="' + U.courseUrl(c.id) + '">' + U.esc(c.title) + '</a>' +
      '<div class="crow__meta">' + (c.cohorts.length > 1 ? '<a class="chip" href="' + U.courseUrl(c.id) + '#cohorts" style="height:24px;padding:0 9px;font-size:12px">' + U.i('calendar-days', 'lucide--sm') + U.esc(h.label) + '</a>' : '<span class="badge">' + U.esc(c.format) + '</span>') +
      (others > 0 ? '<span class="muted" style="font-size:12.5px">+' + others + ' other cohort' + (others > 1 ? 's' : '') + ' to watch</span>' : '') + '</div>' +
      '<div class="crow__prog"><div class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></div><span class="pct">' + st.done + ' of ' + st.total + ' lessons</span></div></div>' +
      (r ? '<a class="btn btn--sm crow__go" href="' + U.lessonUrl(r.lesson.id) + '">' + (r.kind === 'resume' ? 'Resume' : r.kind === 'rewatch' ? 'Rewatch' : 'Continue') + '</a>' : '') + '</li>';
  }).join('');

  // newest files in the last 14 days across open cohorts
  var files = [];
  M.COURSES.forEach(function (c) { c.cohorts.forEach(function (h) { if (h.status !== 'open') return; M.getLessons(c.id, h.id).forEach(function (l) { l.files.forEach(function (f) { files.push({ f: f, l: l, c: c, h: h }); }); }); }); });
  files.sort(function (a, b) { return a.f.added < b.f.added ? 1 : a.f.added > b.f.added ? -1 : 0; });
  var recent = files.filter(function (x) { return x.f.added >= '2026-11-23'; }).slice(0, 5);
  var fileRows = recent.map(function (x) {
    return '<li><a class="frow" href="' + U.lessonUrl(x.l.id, '&tab=files&file=' + x.f.id) + '">' + U.fileTile(x.f.type, true) +
      '<span class="grow"><span class="frow__name truncate">' + U.esc(x.f.name) + '</span><span class="frow__meta truncate">' + U.esc(x.c.short) + ' &middot; ' + x.c.dayLabel + ' ' + x.l.day + ' &middot; ' + U.fmt.short(x.f.added) + '</span></span></a></li>';
  }).join('');

  var ann = M.ANNOUNCEMENTS.map(function (a) {
    return '<li class="ann"><div class="eyebrow">' + U.fmt.short(a.date) + ' &middot; ' + U.esc(a.by) + '</div><div class="ann__t">' + U.esc(a.title) + '</div><p class="muted" style="font-size:13.5px">' + U.esc(a.body) + '</p></li>';
  }).join('');

  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><div class="eyebrow">' + today + '</div><h1 class="page-title" style="margin-top:6px">' + greet + ', ' + U.esc(M.STUDENT.first) + '</h1></div></div>' +
    '<section class="resume" aria-labelledby="resumeH">' +
      '<a class="resume__thumb" href="' + U.lessonUrl(last.id) + '" aria-label="Open lesson">' + U.thumb(last, { photo: true }) + '</a>' +
      '<div class="resume__body">' +
        '<div class="eyebrow" id="resumeH">Continue watching</div>' +
        '<h2 class="resume__title">' + course.dayLabel + ' ' + last.day + ' &middot; Part ' + last.part + ': ' + U.esc(last.title) + '</h2>' +
        '<div class="resume__meta">' + U.esc(course.short) + (course.cohorts.length > 1 ? ' &middot; ' + U.esc(cohort.label) + ' cohort' : '') + ' &middot; ' + U.esc(last.instructor) + ' &middot; ' + U.fmt.dur(last.dur) + '</div>' +
        '<div class="row row--wrap" style="margin-top:auto;padding-top:var(--s-4)"><a class="btn btn--primary btn--lg" href="' + U.lessonUrl(last.id) + '">' + U.i('play') + resumeLabel + '</a>' +
        (last.files.length ? '<a class="btn btn--lg" href="' + U.lessonUrl(last.id, '&tab=files') + '">' + U.i('paperclip') + last.files.length + ' file' + (last.files.length > 1 ? 's' : '') + '</a>' : '') + '</div>' +
      '</div></section>' +
    '<div class="home-grid">' +
      '<div class="home-main">' +
        '<section aria-labelledby="coursesH"><div class="section-head"><h2 class="section-title" id="coursesH">Your courses</h2><a href="courses.php" class="small-link">My courses</a></div><ul class="crows">' + courseRows + '</ul></section>' +
        '<section aria-labelledby="newH"><div class="section-head"><h2 class="section-title" id="newH">New files</h2><a href="files.php" class="small-link">All files</a></div>' +
          (fileRows ? '<ul class="flist">' + fileRows + '</ul>' : '<div class="empty" style="padding:24px"><p>Files your instructors add will show up here.</p></div>') + '</section>' +
      '</div>' +
      '<aside class="home-side">' +
        '<section aria-labelledby="annH"><div class="section-head"><h2 class="section-title" id="annH">From the team</h2></div><ul class="anns">' + ann + '</ul></section>' +
      '</aside></div>';
  U.icons();
})();
