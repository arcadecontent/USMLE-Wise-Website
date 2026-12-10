/* Student home: one clear next action, then everything else. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'home', crumbs: [['Home']] });

  var last = U.last(), course = M.getCourse(last.course), cohort = M.getCohort(last.course, last.cohort);
  var p = U.progress.get(last.id);
  var isDoc = last.kind === 'doc', docW = isDoc && last.doc.type === 'pptx' ? 'slide' : 'page';
  var resumeLabel = p.done ? (isDoc ? 'Read again' : 'Watch again') : (p.pos > 5 ? (isDoc ? 'Resume on ' + docW + ' ' + U.docPage(last, p.pos) : 'Resume at ' + U.fmt.clock(p.pos)) : 'Start lesson');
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



  document.getElementById('page').innerHTML =
    '<div class="page-head"><div><div class="eyebrow">' + today + '</div><h1 class="page-title" style="margin-top:6px">' + greet + ', ' + U.esc(M.STUDENT.first) + '</h1></div></div>' +
    '<section class="resume" aria-labelledby="resumeH">' +
      '<a class="resume__thumb" href="' + U.lessonUrl(last.id) + '" aria-label="Open lesson">' + U.thumb(last, { photo: true }) + '</a>' +
      '<div class="resume__body">' +
        '<div class="eyebrow" id="resumeH">' + (isDoc ? 'Continue reading' : 'Continue watching') + '</div>' +
        '<h2 class="resume__title">' + course.dayLabel + ' ' + last.day + ' &middot; Part ' + last.part + ': ' + U.esc(last.title) + '</h2>' +
        '<div class="resume__meta">' + U.esc(course.short) + (course.cohorts.length > 1 ? ' &middot; ' + U.esc(cohort.label) + ' cohort' : '') + ' &middot; ' + U.esc(last.instructor) + ' &middot; ' + U.lessonLen(last, true) + '</div>' +
        '<div class="row row--wrap" style="margin-top:auto;padding-top:var(--s-4)"><a class="btn btn--primary btn--lg" href="' + U.lessonUrl(last.id) + '">' + U.i(isDoc ? 'book-open' : 'play') + resumeLabel + '</a>' +
        (last.files.length ? '<a class="btn btn--lg" href="' + U.lessonUrl(last.id, '&tab=files') + '">' + U.i('paperclip') + last.files.length + ' file' + (last.files.length > 1 ? 's' : '') + '</a>' : '') + '</div>' +
      '</div></section>' +
    '<div class="home-main">' +
        '<section aria-labelledby="coursesH"><div class="section-head"><h2 class="section-title" id="coursesH">Your courses</h2><a href="courses.php" class="small-link">My courses</a></div><ul class="crows">' + courseRows + '</ul></section>' +


      '</div>';
  U.icons();
})();
