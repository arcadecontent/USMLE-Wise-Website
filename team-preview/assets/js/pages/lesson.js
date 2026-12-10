/* Student: lesson player page. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var lessonId = U.qs('l') || U.last().id;
  var lesson = M.getLesson(lessonId) || U.last();
  // Not enrolled in this course: a free preview lesson plays in its own lean view (lesson-preview.js).
  if (!M.isOwned(lesson.course)) { window.UW_LESSON_PREVIEW = lesson; return; }
  var course = M.getCourse(lesson.course), cohort = M.getCohort(lesson.course, lesson.cohort);
  var multi = course.cohorts.length > 1;
  var isDoc = lesson.kind === 'doc', docWord = isDoc && lesson.doc.type === 'pptx' ? 'slide' : 'page';   // a deck or PDF lesson is read in the document viewer, not watched

  U.shell({ role: 'student', active: 'courses', course: course.id, crumbs: [['Courses', 'courses.php'], [course.short, U.courseUrl(course.id) + '&h=' + cohort.id], [course.dayLabel + ' ' + lesson.day + ' · Part ' + lesson.part]] });
  U.cohortSel.set(course.id, cohort.id); U.setLast(lesson.id);
  document.title = lesson.title + ' | USMLE Wise Mastery';

  var flash = U.store.get('flash', null); if (flash) { U.store.del('flash'); setTimeout(function () { U.toast(flash.msg, { icon: flash.icon || 'git-compare-arrows', ms: 5200 }); }, 350); }

  var all = M.getLessons(course.id, cohort.id), idx = all.indexOf(lesson), prev = all[idx - 1] || null, next = all[idx + 1] || null;
  var page = document.getElementById('page'); page.classList.add('page--flush');
  var tab = ['overview', 'lessons', 'files', 'notes'].indexOf(U.qs('tab')) > -1 ? U.qs('tab') : 'files';
  var prog = U.progress.get(lesson.id);

  page.innerHTML =
    '<div class="lesson"><div class="lesson__main">' +
      '<div class="stage-wrap' + (isDoc ? ' stage-wrap--doc' : '') + '"><div id="stage"></div></div>' +
      '<div class="lesson__pad">' +
        '<div class="lesson__head"><div class="grow">' +
          '<div class="eyebrow">' + U.esc(course.short) + (multi ? ' &middot; ' + U.esc(cohort.label) : '') + ' &middot; ' + course.dayLabel + ' ' + lesson.day + ', ' + U.esc(lesson.dayTitle) + '</div>' +
          '<h1 class="lesson__title">' + U.esc(lesson.title) + '</h1>' +
          '<div class="lesson__meta"><span>Part ' + lesson.part + ' of ' + all.filter(function (l) { return l.day === lesson.day; }).length + '</span><span>' + U.lessonLen(lesson, true) + '</span><span>' + U.esc(lesson.instructor) + '</span>' + U.statusBadge(lesson) + '</div></div>' +
          '<div class="lesson__actions" id="actions"></div></div>' +
        '<div class="tabs" role="tablist" aria-label="Lesson sections">' +
          '<button class="tab" role="tab" id="tab-files" type="button">Files <span class="n">' + lesson.files.length + '</span></button>' +
          '<button class="tab" role="tab" id="tab-notes" type="button">Notes <span class="n" id="nNotes">0</span></button>' +
          '<button class="tab" role="tab" id="tab-overview" type="button">Overview</button>' +
          '<button class="tab tab--lessons" role="tab" id="tab-lessons" type="button">Lessons</button></div>' +
        '<div class="tab-panel" id="panel-files" role="tabpanel" aria-labelledby="tab-files" hidden></div>' +
        '<div class="tab-panel" id="panel-notes" role="tabpanel" aria-labelledby="tab-notes" hidden></div>' +
        '<div class="tab-panel" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" hidden></div>' +
        '<div class="tab-panel" id="panel-lessons" role="tabpanel" aria-labelledby="tab-lessons" hidden></div>' +
      '</div></div>' +
    '<aside class="lesson__aside" id="aside" aria-label="Lessons"></aside></div>';

  /* ---------- player ---------- */
  var player = null, viewer = null, ready = false, stage = document.getElementById('stage');
  // reading progress: the page you are on is saved, and reaching the last one marks the lesson complete (like a video ending)
  function savePage(p, n) {
    var cur = U.progress.get(lesson.id), at = document.getElementById('noteAt'); if (at) at.textContent = docWord + ' ' + p;
    U.progress.set(lesson.id, { pos: U.docPos(lesson, p), done: cur.done });
    if (p === n && !cur.done && ready) { U.progress.set(lesson.id, { pos: U.docPos(lesson, p), done: true }); renderActions(); renderAside(); U.toast('Marked complete', { icon: 'check-circle-2' }); }
  }
  if (isDoc && lesson.status === 'published') {
    viewer = U.DocViewer(stage, { id: lesson.id, name: lesson.doc.name, type: lesson.doc.type, pages: lesson.doc.pages, start: parseInt(U.qs('p'), 10) || (prog.done ? 1 : U.docPage(lesson, prog.pos)),
      eyebrow: course.short, title: lesson.title, sub: lesson.instructor, sections: lesson.sections, onPage: savePage,
      download: function () { U.toast('Downloading \u201c' + lesson.doc.name + '\u201d (' + lesson.doc.size + ', demo).', { icon: 'download' }); } });
  } else if (lesson.status === 'upcoming') {
    U.PlayerBlocked(stage, lesson, 'upcoming', { title: U.opens(lesson, true), body: 'This recording unlocks about an hour after the live session ends. You can watch any earlier cohort in the meantime.' });
  } else if (lesson.status === 'processing') {
    U.PlayerBlocked(stage, lesson, 'processing', { title: 'This video is still processing', body: 'It usually takes a few minutes. Refresh this page shortly.' });
  } else {
    var startAt = parseFloat(U.qs('t')) || (prog.done ? 0 : prog.pos);
    player = U.Player(stage, lesson, {
      start: startAt, autoplay: U.qs('autoplay') === '1', completed: prog.done, next: next,
      onSave: function (t) { var p = U.progress.get(lesson.id); U.progress.set(lesson.id, { pos: t, done: p.done }); },
      onComplete: function () { U.progress.set(lesson.id, { pos: U.progress.get(lesson.id).pos, done: true }); renderActions(); renderAside(); U.toast('Marked complete', { icon: 'check-circle-2' }); }
    });
  }

  /* ---------- actions row ---------- */
  function renderActions() {
    var p = U.progress.get(lesson.id), host = document.getElementById('actions');
    host.innerHTML = '<button type="button" class="btn' + (p.done ? '' : '') + '" id="doneBtn" aria-pressed="' + p.done + '">' + U.i(p.done ? 'check-circle-2' : 'circle') + (p.done ? 'Completed' : 'Mark complete') + '</button>' +
      '<a class="btn btn--icon" aria-label="Previous lesson" ' + (prev ? 'href="' + U.lessonUrl(prev.id) + '"' : 'aria-disabled="true"') + '>' + U.i('chevron-left') + '</a>' +
      '<a class="btn btn--icon" aria-label="Next lesson" ' + (next ? 'href="' + U.lessonUrl(next.id) + '"' : 'aria-disabled="true"') + '>' + U.i('chevron-right') + '</a>';
    U.icons();
    document.getElementById('doneBtn').addEventListener('click', function () {
      var cur = U.progress.get(lesson.id), was = cur.done;
      if (lesson.status === 'upcoming') { U.toast('This lesson has not opened yet', { icon: 'lock' }); return; }
      U.progress.set(lesson.id, { pos: cur.pos, done: !was }); renderActions(); renderAside();
      U.toast(was ? 'Marked as not watched' : 'Marked complete', { icon: was ? 'circle' : 'check-circle-2', action: { label: 'Undo', fn: function () { U.progress.set(lesson.id, { pos: cur.pos, done: was }); renderActions(); renderAside(); } } });
    });
  }

  /* ---------- aside (lesson list + cohort picker); rendered twice: desktop aside + mobile tab ---------- */
  var openDays = {}; openDays[lesson.day] = true;
  function buildSide() {
    var side = document.createElement('div'); side.className = 'side';
    var st = U.stats(course.id, cohort.id);
    if (multi) {
      var picker = U.cohortPicker(course.id, { get: function () { return cohort.id; }, set: function () {}, onChange: switchCohort, align: 'start' });
      var pw = document.createElement('div'); pw.className = 'side__picker'; pw.appendChild(picker); side.appendChild(pw);
    }
    var head = document.createElement('div'); head.className = 'side__head';
    head.innerHTML = '<div class="row row--between"><h2 class="section-title" style="font-size:var(--fs-4)">Lessons</h2><span class="pct">' + st.done + ' of ' + st.total + (cohort.status === 'upcoming' ? '' : course.kind === 'documents' ? ' read' : ' watched') + '</span></div><div class="progress' + (st.pct === 100 ? ' is-done' : '') + '" style="margin-top:8px"><span style="width:' + st.pct + '%"></span></div>';
    side.appendChild(head);
    var list = document.createElement('div'); list.className = 'side__list';
    var g = []; all.forEach(function (l) { var d = g[g.length - 1]; if (!d || d.n !== l.day) { d = { n: l.day, title: l.dayTitle, ls: [] }; g.push(d); } d.ls.push(l); });
    list.innerHTML = g.map(function (d) {
      var open = !!openDays[d.n], done = d.ls.filter(function (l) { return U.progress.get(l.id).done; }).length;
      return '<section class="sday"><button type="button" class="sday__btn" aria-expanded="' + open + '" data-day="' + d.n + '">' + U.i('chevron-right', 'sday__chev') + '<span class="grow"><span class="eyebrow" style="display:block">' + course.dayLabel + ' ' + d.n + '</span><span class="sday__t">' + U.esc(d.title) + '</span></span><span class="pct">' + done + '/' + d.ls.length + '</span></button>' +
        (open ? '<ul>' + d.ls.map(function (l) {
          var p = U.progress.get(l.id), cur = l.id === lesson.id, icon = l.status === 'upcoming' ? 'lock' : p.done ? 'check-circle-2' : cur ? (l.kind === 'doc' ? 'book-open' : 'play-circle') : p.pos > 0 ? 'circle-dot-dashed' : 'circle';
          return '<li><a class="srow' + (cur ? ' is-current' : '') + (p.done ? ' is-done' : '') + '" href="' + U.lessonUrl(l.id) + '"' + (cur ? ' aria-current="true"' : '') + '><span class="srow__ico">' + U.i(icon) + '</span><span class="grow"><span class="srow__t">' + U.esc(l.title) + '</span><span class="srow__m">Part ' + l.part + ' &middot; ' + U.lessonLen(l) + (l.files.length ? ' &middot; ' + l.files.length + ' file' + (l.files.length > 1 ? 's' : '') : '') + '</span></span></a></li>';
        }).join('') + '</ul>' : '') + '</section>';
    }).join('');
    side.appendChild(list);
    side.addEventListener('click', function (e) { var b = e.target.closest('.sday__btn'); if (b) { var n = b.dataset.day; openDays[n] = !openDays[n]; renderAside(true); var nb = document.querySelector('.sday__btn[data-day="' + n + '"]'); if (nb) nb.focus(); } });
    return side;
  }
  function renderAside(keepScroll) {
    var aside = document.getElementById('aside'), mob = document.getElementById('panel-lessons');
    var y = aside.querySelector('.side__list') ? aside.querySelector('.side__list').scrollTop : 0;
    aside.innerHTML = ''; aside.appendChild(buildSide()); mob.innerHTML = ''; mob.appendChild(buildSide());
    U.icons();
    var l = aside.querySelector('.side__list');
    if (keepScroll === true) l.scrollTop = y; else { var c = l.querySelector('.is-current'); if (c) l.scrollTop = Math.max(0, c.offsetTop - 120); }
  }
  function switchCohort(newId) {
    var res = U.findBySlot(course.id, newId, lesson.slot), tgt = res.lesson, h = M.getCohort(course.id, newId);
    var msg = res.exact ? 'Switched to ' + h.label + '. Still on ' + course.dayLabel + ' ' + lesson.day + ', Part ' + lesson.part + '.'
      : course.dayLabel + ' ' + lesson.day + ' Part ' + lesson.part + ' is not in the ' + h.label + ' cohort. Showing ' + course.dayLabel + ' ' + tgt.day + ' instead.';
    U.cohortSel.set(course.id, newId); U.store.set('flash', { msg: msg });
    location.href = U.lessonUrl(tgt.id);
  }

  /* ---------- overview ---------- */
  function renderOverview() {
    document.getElementById('panel-overview').innerHTML =
      '<div class="ov"><div class="ov__main"><p class="ov__desc">' + U.esc(lesson.desc) + '</p>' +
      (isDoc ? '<h3 class="ov__h">Sections</h3><ol class="chapters">' + lesson.sections.map(function (c) { return '<li><button type="button" class="chap" data-p="' + c.p + '"><span class="chap__t mono">' + (docWord === 'slide' ? 'Slide ' : 'Page ') + c.p + '</span><span>' + U.esc(c.title) + '</span></button></li>'; }).join('') + '</ol></div>'
      : '<h3 class="ov__h">Chapters</h3><ol class="chapters">' + lesson.chapters.map(function (c, i) { return '<li><button type="button" class="chap" data-t="' + c.t + '"><span class="chap__t mono">' + U.fmt.clock(c.t) + '</span><span>' + U.esc(c.title) + '</span></button></li>'; }).join('') + '</ol></div>') +
      '<div class="ov__side"><h3 class="ov__h" style="margin-top:0">Taught by</h3><div class="row"><span class="avatar avatar--lg">' + lesson.instructor.replace('Dr. ', '').split(' ').map(function (w) { return w[0]; }).join('') + '</span><div><div style="font-weight:600">' + U.esc(lesson.instructor) + '</div><div class="muted" style="font-size:13px">' + U.esc(cohort.label) + ' cohort</div></div></div></div></div>';
    document.querySelectorAll('.chap').forEach(function (b) {
      b.addEventListener('click', function () {
        if (viewer && b.dataset.p) { viewer.go(+b.dataset.p); document.getElementById('stage').scrollIntoView({ block: 'nearest', behavior: 'smooth' }); viewer.el.focus({ preventScroll: true }); return; }
        if (!player) { U.toast('This recording is not available yet', { icon: 'lock' }); return; }
        player.seek(+b.dataset.t); player.play(); document.getElementById('stage').scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      });
    });
  }

  /* ---------- files + inline preview ---------- */
  var openFile = U.qs('file');
  function previewHTML(f, pageNo) {
    var topicCount = lesson.topics.length;
    var pages = f.type === 'pptx' ? topicCount + 2 : f.type === 'xlsx' ? 1 : f.type === 'docx' ? 3 : 3 + (M.hash(f.id) % 6);
    pageNo = Math.max(1, Math.min(pages, pageNo || 1));
    var bars = function (n, seed) { var s = ''; for (var i = 0; i < n; i++) s += '<i style="width:' + (46 + (M.hash(seed + i) % 50)) + '%"></i>'; return s; };
    var body;
    if (f.type === 'pptx') {
      var title = pageNo === 1 ? lesson.title : pageNo === pages ? 'Key takeaways' : lesson.topics[pageNo - 2];
      body = '<div class="doc doc--slide">' + (pageNo === 1 ? '<div class="eyebrow">' + U.esc(course.short) + '</div><div class="doc__h1">' + U.esc(title) + '</div><div class="doc__sub">' + U.esc(lesson.instructor) + '</div>' : '<div class="doc__h2">' + U.esc(title) + '</div><div class="doc__bars">' + bars(4, f.id + pageNo) + '</div>') + '</div>';
    } else if (f.type === 'xlsx') {
      var rows = ''; for (var r = 0; r < 7; r++) { rows += '<tr>'; for (var c = 0; c < 5; c++) rows += r === 0 ? '<th>' + ['Item', 'Week 1', 'Week 2', 'Week 3', 'Week 4'][c] + '</th>' : '<td>' + (c === 0 ? ['Biochem', 'Immuno', 'Micro', 'Cardio', 'Pulm', 'Renal'][r - 1] : (M.hash(f.id + r + c) % 90) + 10) + '</td>'; rows += '</tr>'; }
      body = '<div class="doc doc--sheet"><table>' + rows + '</table></div>';
    } else {
      body = '<div class="doc doc--page"><div class="doc__h2">' + (pageNo === 1 ? U.esc(f.name.replace(/\.[a-z]+$/, '')) : 'Section ' + (pageNo - 1)) + '</div><div class="doc__bars">' + bars(9, f.id + pageNo) + '</div><div class="doc__bars" style="margin-top:14px">' + bars(6, f.id + 'b' + pageNo) + '</div></div>';
    }
    return '<div class="preview" data-file="' + f.id + '" data-page="' + pageNo + '"><div class="preview__bar"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-pg="-1" aria-label="Previous page"' + (pageNo === 1 ? ' disabled' : '') + '>' + U.i('chevron-left', 'lucide--sm') + '</button><span class="mono" style="font-size:12px">' + (f.type === 'xlsx' ? 'Sheet 1' : (f.type === 'pptx' ? 'Slide ' : 'Page ') + pageNo + ' of ' + pages) + '</span><button type="button" class="btn btn--sm btn--icon btn--ghost" data-pg="1" aria-label="Next page"' + (pageNo === pages ? ' disabled' : '') + '>' + U.i('chevron-right', 'lucide--sm') + '</button><span class="grow"></span><span class="muted" style="font-size:12px">Preview is a placeholder</span></div><div class="preview__view">' + body + '</div></div>';
  }
  function renderFiles() {
    var host = document.getElementById('panel-files');
    if (!lesson.files.length) { host.innerHTML = '<div class="empty">' + U.i('paperclip') + '<h3>' + (lesson.status === 'upcoming' ? 'Files unlock with the recording' : 'No files for this lesson') + '</h3><p>' + (lesson.status === 'upcoming' ? 'Slides and handouts appear when this lesson opens.' : 'Slides and handouts appear here when your instructor attaches them.') + '</p></div>'; U.icons(); return; }
    host.innerHTML = '<div class="row row--between" style="margin:var(--s-4) 0 var(--s-2)"><span class="muted" style="font-size:13px">' + lesson.files.length + ' file' + (lesson.files.length > 1 ? 's' : '') + ' for this lesson</span><button type="button" class="btn btn--sm" id="dlLesson">' + U.i('download', 'lucide--sm') + 'Download all</button></div><ul class="flist flist--full">' +
      lesson.files.map(function (f) {
        var on = openFile === f.id;
        return '<li class="fitem' + (on ? ' is-open' : '') + '" data-id="' + f.id + '"><div class="frow frow--full">' + U.fileTile(f.type) + '<span class="grow"><span class="frow__name truncate" style="display:block">' + U.esc(f.name) + '</span><span class="frow__meta" style="display:block">' + U.fileKind(f.type) + ' &middot; ' + f.size + ' &middot; Added ' + U.fmt.short(f.added) + '</span></span>' +
          (f.type === 'zip' ? '' : '<button type="button" class="btn btn--sm" data-prev aria-expanded="' + on + '">' + U.i('eye', 'lucide--sm') + (on ? 'Hide' : 'Preview') + '</button>') + '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-dl="' + U.esc(f.name) + '" aria-label="Download ' + U.esc(f.name) + '">' + U.i('download', 'lucide--sm') + '</button></div>' + (on ? previewHTML(f, 1) : '') + '</li>';
      }).join('') + '</ul>';
    U.icons();
    host.querySelectorAll('[data-dl]').forEach(function (b) { b.addEventListener('click', function () { U.toast('Downloading ' + b.dataset.dl, { icon: 'download' }); }); });
    document.getElementById('dlLesson').addEventListener('click', function (e) { var b = e.currentTarget; b.classList.add('is-loading'); setTimeout(function () { b.classList.remove('is-loading'); U.toast('Zip ready: ' + lesson.files.length + ' files', { icon: 'archive' }); }, 1100); });
    host.querySelectorAll('[data-prev]').forEach(function (b) { b.addEventListener('click', function () { var id = b.closest('.fitem').dataset.id; openFile = openFile === id ? null : id; renderFiles(); }); });
    if (openFile) { var li = host.querySelector('.fitem.is-open'); if (li) setTimeout(function () { li.scrollIntoView({ block: 'center' }); }, 60); }
  }

  // page navigation inside an open preview (bound once; the panel's HTML is re-rendered)
  document.getElementById('panel-files').addEventListener('click', function (e) {
    var pg = e.target.closest('[data-pg]'); if (!pg) return;
    var pv = pg.closest('.preview'), f = lesson.files.filter(function (x) { return x.id === pv.dataset.file; })[0];
    pv.outerHTML = previewHTML(f, (+pv.dataset.page) + (+pg.dataset.pg)); U.icons();
  });

  /* ---------- notes: saved with the current time (video) or the current slide or page (deck, PDF); every note also appears in the Notebook ---------- */
  function posLabel(n) { return n.p != null ? (docWord === 'slide' ? 'Slide ' : 'Page ') + n.p : U.fmt.clock(n.t); }
  function nowAt() { return isDoc ? (viewer ? viewer.page() : 1) : Math.floor(player ? player.time() : 0); }
  function nowLabel() { return isDoc ? docWord + ' ' + nowAt() : U.fmt.clock(nowAt()); }
  function renderNotes() {
    var list = U.notes.get(lesson.id), host = document.getElementById('panel-notes');
    host.innerHTML = '<div class="notes"><div class="note-new"><label class="sr-only" for="noteText">Add a note</label><textarea class="textarea" id="noteText" placeholder="' + (isDoc ? 'Write a note. It is saved with the ' + docWord + ' you are on.' : 'Write a note. It is saved with the current time in the video.') + '"></textarea><div class="row row--between" style="margin-top:8px"><span class="hint">Private to you. <a class="small-link" href="notebook.php">Open your notebook</a> to see every note.</span><button type="button" class="btn btn--primary" id="addNote">' + U.i('plus') + 'Add note at <span id="noteAt">' + nowLabel() + '</span></button></div></div>' +
      (list.length ? '<ul class="note-list">' + list.map(function (n) { return '<li class="note"><button type="button" class="chap__t mono note__t" data-' + (n.p != null ? 'p' : 't') + '="' + U.notes.pos(n) + '">' + posLabel(n) + '</button><p class="grow">' + U.esc(n.text) + '</p><button type="button" class="btn btn--sm btn--icon btn--ghost" data-del="' + n.id + '" aria-label="Delete note">' + U.i('trash-2', 'lucide--sm') + '</button></li>'; }).join('') + '</ul>' : '<div class="empty" style="padding:var(--s-8) 0">' + U.i('notebook-pen') + '<h3>No notes yet</h3><p>' + (isDoc ? 'Jot down the point and it will link back to this exact ' + docWord + '.' : 'Pause the video, jot down the point, and it will link back to this exact moment.') + '</p></div>') + '</div>';
    document.getElementById('nNotes').textContent = list.length; U.icons();
    var ta = document.getElementById('noteText');
    document.getElementById('addNote').addEventListener('click', function () {
      var v = ta.value.trim(); if (!v) { ta.setAttribute('aria-invalid', 'true'); ta.focus(); U.toast('Write something first', { icon: 'pencil' }); return; }
      var l = U.notes.get(lesson.id), nn = { id: U.notes.newId(), text: v, at: M.TODAY }; if (isDoc) nn.p = nowAt(); else nn.t = nowAt();
      l.push(nn); l.sort(function (x, y) { return U.notes.pos(x) - U.notes.pos(y); }); U.notes.set(lesson.id, l); renderNotes(); U.toast('Note saved', { icon: 'notebook-pen' });
    });
    ta.addEventListener('input', function () { ta.removeAttribute('aria-invalid'); });
    host.querySelectorAll('[data-del]').forEach(function (b) { b.addEventListener('click', function () { U.notes.set(lesson.id, U.notes.get(lesson.id).filter(function (x) { return x.id !== b.dataset.del; })); renderNotes(); }); });
    host.querySelectorAll('.note__t').forEach(function (b) { b.addEventListener('click', function () {
      if (b.dataset.p && viewer) { viewer.go(+b.dataset.p); stage.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); viewer.el.focus({ preventScroll: true }); }
      else if (player && b.dataset.t) { player.seek(+b.dataset.t); stage.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
    }); });
  }

  /* ---------- tabs ---------- */
  function setTab(t, focus) {
    tab = t;
    ['overview', 'lessons', 'files', 'notes'].forEach(function (n) {
      var on = n === t, b = document.getElementById('tab-' + n); b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1; document.getElementById('panel-' + n).hidden = !on;
    });
    if (focus) document.getElementById('tab-' + t).focus();
    if (t === 'notes') { var at = document.getElementById('noteAt'); if (at) at.textContent = nowLabel(); }
  }
  var tabBtns = Array.prototype.slice.call(document.querySelectorAll('.tab[role="tab"]'));
  tabBtns.forEach(function (b) {
    b.addEventListener('click', function () { setTab(b.id.replace('tab-', '')); });
    b.addEventListener('keydown', function (e) { var vis = tabBtns.filter(function (x) { return x.offsetParent !== null; }); var i = vis.indexOf(b); var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; e.preventDefault(); setTab(vis[(i + d + vis.length) % vis.length].id.replace('tab-', ''), true); });
  });

  renderActions(); renderAside(); renderOverview(); renderFiles(); renderNotes(); ready = true;
  if (tab === 'lessons' && window.matchMedia('(min-width: 1101px)').matches) tab = 'files';
  setTab(tab);
  if (U.qs('autoplay') === '1') { try { history.replaceState(null, '', U.lessonUrl(lesson.id)); } catch (e) {} }
})();
