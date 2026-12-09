/* Staff: course editor. Cohort tabs, lesson list with reorder, uploads, files. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  var courseId = U.qs('c') || 'step1-crash';
  var course = M.getCourse(courseId) || M.COURSES[0]; courseId = course.id;
  var cohortId = (U.qs('h') && M.getCohort(courseId, U.qs('h'))) ? U.qs('h') : (course.cohorts.filter(function (h) { return h.status === 'open'; })[0] || course.cohorts[0]).id;

  window.UW_NOTES = [
    { tag: 'Model', title: 'Cohort tabs', body: 'Each cohort is its own set of recordings. Staff edit one cohort at a time. The tab row is also how a new cohort is created (copying lessons from an earlier one saves hours).' },
    { tag: 'New courses', title: 'Draft until published', body: 'A course made with <b>New course</b> opens here with a Draft bar. <b>Publish course</b> puts it in All courses (an inline confirm says at what price, and warns when nothing is recorded yet); <b>Unpublish</b> takes it back out; a draft can be deleted. Planned lessons show as Awaiting recording until their video is uploaded.' },
    { tag: 'Uploads', title: 'Upload then fill in', body: 'Drop videos anywhere in the dashed area. Each file becomes a draft lesson immediately, uploads in the background with a progress bar, then moves to "Processing" while the video is prepared. Staff can type the title while it uploads.' },
    { tag: 'Reorder', title: 'Drag or use the arrows', body: 'Drag the grip to reorder, including into another day. The up/down buttons do the same for keyboard users. Part numbers renumber automatically.' },
    { tag: 'Safety', title: 'Nothing is live until saved', body: 'Edits stay in a local draft. A bar at the bottom shows the unsaved count with Save and Discard. Deleting a lesson is an inline confirm, not a pop-up.' },
    { tag: 'States', title: 'Row states to design for', body: 'Published, Draft, Uploading, Processing, Failed (with Retry) and "Awaiting recording" (a scheduled lesson for a cohort that has not run yet).' },
    { tag: 'Access', title: 'Who can see a cohort', body: 'Anyone enrolled in <b>any</b> cohort of this course can watch <b>every</b> published cohort. The "Visible to students" switch hides a whole cohort while it is being prepared.' },
    { tag: 'Many cohorts', title: 'Tabs stay one row', body: 'The tab row shows the newest few cohorts plus the one being edited, then <b>All N cohorts</b> (a searchable dropdown of every cohort, with year headings) and <b>New cohort</b>. Pick any cohort from the dropdown and it joins the tab row. A course that runs every month never gets a tab strip that scrolls off the screen.' },
    { tag: 'Merge', title: 'Bring a separate course in as a cohort', body: 'The <b>Merge a course</b> tab at the end of the cohort row opens the merge page with this course already chosen as the target. A cohort that came from a merge says so in its settings, with the date.' },
    { tag: 'Categories', title: 'Several categories, one main', body: 'In Course page, <b>Categories</b> lists every category the course belongs to (Step 1, Step 2 CK, Step 3, Match, Research), and <b>Main category</b> picks the one that is printed on its card and heading. Students see the course under every category chip in All courses; the card always shows the main one. A course needs at least one. Removing the main category promotes the next one.' },
    { tag: 'Free previews', title: 'Let people try a paid course', body: 'Open any lesson and turn on <b>Free preview</b>. People who have not enrolled can watch just that lesson (video only; files and notes stay locked) and see an Enroll button beside it. The Lessons heading shows how many previews a cohort has.' },
    { tag: 'Pricing', title: 'Paid or completely free', body: 'In Course page, <b>Price</b> is Paid (with an amount) or Free. A free course shows "Free" instead of a price, every lesson can be watched, and students add it to My courses in one click with no checkout. Not wired to real payments yet.' },
    { tag: 'Website link', title: 'Optional, per course', body: 'The "Website page" field in Course page is optional. When filled in, students see a small "View on usmlewise.com" link on the course\'s overview page (the page they get when they open a course they are not enrolled in). When empty, no link is shown and nothing else changes. Not every course needs a public page.' }
  ];
  U.shell({ role: 'staff', active: 'courses', crumbs: [['Courses', 'courses.php'], [course.short]] });

  var cats = null, mainCat = null;
  var work = null, dirty = 0, expanded = {}, dragId = null, uploadSeq = 0, uploads = {};
  var page = document.getElementById('page');

  function load() {
    var h = M.getCohort(courseId, cohortId);
    work = M.getLessons(courseId, cohortId).map(function (l) {
      var c = JSON.parse(JSON.stringify(l));
      // a cohort that has not run yet, or a course just made with New course: every lesson waits for its video
      if (h.status === 'upcoming' || course.fresh) { c.status = 'awaiting'; c.files = []; }
      // demo: the first lesson of Step 1 is a free preview
      if (courseId === 'step1-crash' && c.slot === 'd1p1') c.free = true;
      // staff-only demo states on the November Step 1 cohort
      if (courseId === 'step1-crash' && cohortId === 'nov26') {
        if (c.slot === 'd9p3') { c.status = 'processing'; c.pct = 62; }
        if (c.slot === 'd10p2') c.status = 'draft';
        if (c.slot === 'd10p1') { c.status = 'failed'; c.pct = 41; }
      }
      return c;
    });
    cats = M.categoriesOf(course).slice(); mainCat = course.exam;
    dirty = 0; expanded = {};
    var f = U.qs('focus'); if (f) { var t = work.filter(function (l) { return l.slot === f; })[0]; if (t) expanded[t.id] = true; }
  }

  function markDirty(n) { dirty += (n || 1); renderBar(); }
  function renderBar() {
    var bar = document.getElementById('savebar');
    bar.hidden = dirty === 0;
    bar.querySelector('.savebar__n').textContent = dirty + ' unsaved change' + (dirty > 1 ? 's' : '');
  }

  function statusBadge(l) {
    var u = uploads[l.id];
    if (u && u.pct < 100) return '<span class="badge badge--warn">' + U.i('upload', 'lucide--sm') + 'Uploading ' + Math.round(u.pct) + '%</span>';
    return { published: '<span class="badge badge--ok">Published</span>', draft: '<span class="badge">Draft</span>', processing: '<span class="badge badge--warn">' + U.i('loader') + 'Processing</span>', failed: '<span class="badge badge--live">' + U.i('circle-alert') + 'Upload failed</span>', awaiting: '<span class="badge badge--outline">' + U.i('clock') + 'Awaiting recording</span>', upcoming: '<span class="badge badge--outline">Scheduled</span>' }[l.status] || '';
  }

  function renumber() {
    var seen = {};
    work.forEach(function (l) { seen[l.day] = (seen[l.day] || 0) + 1; l.part = seen[l.day]; l.slot = 'd' + l.day + 'p' + l.part; });
  }

  function lessonRow(l, i) {
    var open = !!expanded[l.id], u = uploads[l.id], first = i === 0, last = i === work.length - 1;
    var h = '<li class="erow' + (open ? ' is-open' : '') + '" draggable="true" data-id="' + l.id + '">' +
      '<div class="erow__main"><button type="button" class="grip" aria-label="Drag to reorder" tabindex="-1">' + U.i('grip-vertical', 'lucide--sm') + '</button>' +
      '<button type="button" class="erow__open" aria-expanded="' + open + '" data-open="' + l.id + '"><span class="erow__num mono">' + l.day + '.' + l.part + '</span><span class="grow"><span class="erow__t truncate" style="display:block">' + U.esc(l.title) + (l.free ? ' <span class="badge badge--ok" style="vertical-align:1px">Free preview</span>' : '') + '</span>' +
      (u && u.pct < 100 ? '<span class="row row--tight" style="margin-top:6px;max-width:280px"><span class="progress grow"><span style="width:' + u.pct + '%"></span></span><span class="pct">' + Math.round(u.pct) + '%</span></span>' : (l.status === 'processing' || l.status === 'failed' ? '<span class="row row--tight" style="margin-top:6px;max-width:280px"><span class="progress grow"><span style="width:' + (l.pct || 0) + '%;' + (l.status === 'failed' ? 'background:var(--live)' : '') + '"></span></span><span class="pct">' + (l.pct || 0) + '%</span></span>' : '')) + '</span>' +
      '<span class="erow__meta"><span class="erow__status">' + statusBadge(l) + '</span><span class="muted erow__dur">' + (l.status === 'awaiting' ? '--' : U.fmt.dur(l.dur)) + '</span><span class="muted erow__files">' + U.i('paperclip', 'lucide--sm') + l.files.length + '</span></span>' + U.i('chevron-down', 'erow__chev') + '</button>' +
      '<span class="erow__moves"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-mv="-1" data-id="' + l.id + '" aria-label="Move up"' + (first ? ' disabled' : '') + '>' + U.i('arrow-up', 'lucide--sm') + '</button><button type="button" class="btn btn--sm btn--icon btn--ghost" data-mv="1" data-id="' + l.id + '" aria-label="Move down"' + (last ? ' disabled' : '') + '>' + U.i('arrow-down', 'lucide--sm') + '</button></span></div>';
    if (open) {
      h += '<div class="erow__edit"><div class="edit-grid">' +
        '<div class="field"><label for="t-' + i + '">Title</label><input class="input" id="t-' + i + '" data-f="title" data-id="' + l.id + '" value="' + U.esc(l.title) + '"></div>' +
        '<div class="field"><label for="s-' + i + '">Status</label><select class="select" id="s-' + i + '" data-f="status" data-id="' + l.id + '"' + (l.status === 'processing' || l.status === 'awaiting' ? ' disabled' : '') + '>' + ['published', 'draft'].map(function (s) { return '<option value="' + s + '"' + (l.status === s ? ' selected' : '') + '>' + (s === 'published' ? 'Published (visible to students)' : 'Draft (hidden)') + '</option>'; }).join('') + (l.status === 'processing' ? '<option selected>Processing</option>' : '') + (l.status === 'awaiting' ? '<option selected>Awaiting recording</option>' : '') + (l.status === 'failed' ? '<option selected>Upload failed</option>' : '') + '</select></div>' +
        '<div class="field edit-grid__wide"><span class="label">Free preview</span><label class="row row--tight" style="cursor:pointer"><input type="checkbox" class="switch" data-f="free" data-id="' + l.id + '"' + (l.free ? ' checked' : '') + ' aria-label="Free preview"><span style="font-size:13px">Anyone can watch this lesson without enrolling.</span><span class="muted" style="font-size:13px">Files and notes stay locked.</span></label></div>' +
        '<div class="field edit-grid__wide"><label for="d-' + i + '">Description</label><textarea class="textarea" id="d-' + i + '" data-f="desc" data-id="' + l.id + '">' + U.esc(l.desc) + '</textarea></div>' +
        '<div class="field edit-grid__wide"><span class="label">Video</span><div class="slot">' + (l.status === 'awaiting' ? '<span class="muted">No video yet. Recordings are usually dropped in right after the live session.</span><button type="button" class="btn btn--sm" data-upl="' + l.id + '">' + U.i('upload', 'lucide--sm') + 'Upload video</button>'
          : l.status === 'failed' ? '<span class="callout callout--live" style="padding:8px 12px">' + U.i('circle-alert') + 'The upload stopped at ' + l.pct + '%.</span><button type="button" class="btn btn--sm" data-retry="' + l.id + '">' + U.i('rotate-cw', 'lucide--sm') + 'Retry upload</button>'
          : '<span class="row row--tight">' + U.i('film', 'lucide--sm') + '<span class="mono" style="font-size:12.5px">' + l.slot + '-recording.mp4</span><span class="muted">&middot; ' + U.fmt.clock(l.dur) + '</span></span><button type="button" class="btn btn--sm" data-upl="' + l.id + '">Replace video</button>') + '</div></div>' +
        '<div class="field edit-grid__wide"><span class="label">Files (' + l.files.length + ')</span>' + (l.files.length ? '<ul class="flist">' + l.files.map(function (f) { return '<li class="frow">' + U.fileTile(f.type, true) + '<span class="grow"><span class="frow__name truncate">' + U.esc(f.name) + '</span><span class="frow__meta">' + f.size + ' &middot; Added ' + U.fmt.short(f.added) + '</span></span><button type="button" class="btn btn--sm btn--ghost" data-rmf="' + f.id + '" data-id="' + l.id + '" aria-label="Remove ' + U.esc(f.name) + '">' + U.i('x', 'lucide--sm') + 'Remove</button></li>'; }).join('') + '</ul>' : '<span class="muted" style="font-size:13px">No files attached.</span>') + '<button type="button" class="btn btn--sm" style="align-self:flex-start;margin-top:6px" data-addf="' + l.id + '">' + U.i('paperclip', 'lucide--sm') + 'Add files</button></div></div>' +
        '<div class="erow__foot"><span data-del-slot="' + l.id + '"><button type="button" class="btn btn--sm btn--danger" data-del="' + l.id + '">' + U.i('trash-2', 'lucide--sm') + 'Delete lesson</button></span><a class="btn btn--sm btn--ghost" href="' + U.lessonUrl(l.id) + '">' + U.i('external-link', 'lucide--sm') + 'View as student</a></div></div>';
    }
    return h + '</li>';
  }

  function renderLessons() {
    var host = document.getElementById('lessons'), h = M.getCohort(courseId, cohortId);
    renumber();
    var lc = document.getElementById('lcount'); if (lc) lc.textContent = work.length;
    var fc = document.getElementById('fcount'), fn = work.filter(function (l) { return l.free; }).length;
    if (fc) { fc.hidden = !fn; fc.textContent = fn + ' free preview' + (fn === 1 ? '' : 's'); }
    if (!work.length) {
      host.innerHTML = course.cohorts.length > 1
        ? '<div class="empty">' + U.i('film') + '<h3>No lessons in this cohort yet</h3><p>Drop videos above, or copy the lesson plan from an earlier cohort and upload recordings as each session finishes.</p><button type="button" class="btn" data-copy>' + U.i('copy') + 'Copy lessons from another cohort</button></div>'
        : '<div class="empty">' + U.i('film') + '<h3>No lessons yet</h3><p>Drop recordings above and each one becomes a lesson, or add lessons one by one and upload their videos later.</p><button type="button" class="btn" data-first>' + U.i('plus') + 'Add the first lesson</button></div>';
      U.icons(); var cp0 = U.$('[data-copy]', host); if (cp0) cp0.addEventListener('click', copyFrom);
      var fl = U.$('[data-first]', host); if (fl) fl.addEventListener('click', function () { document.getElementById('addLesson').click(); });
      return;
    }
    var groups = []; work.forEach(function (l, i) { var g = groups[groups.length - 1]; if (!g || g.n !== l.day) { g = { n: l.day, title: l.dayTitle, ls: [] }; groups.push(g); } g.ls.push({ l: l, i: i }); });
    host.innerHTML = groups.map(function (g) {
      return '<section class="egroup" data-day="' + g.n + '"><div class="egroup__h"><span class="mono eyebrow" style="color:var(--text-3)">' + course.dayLabel + ' ' + g.n + '</span><span class="egroup__t">' + U.esc(g.title) + '</span><span class="muted" style="font-size:12.5px">' + g.ls.length + ' lesson' + (g.ls.length > 1 ? 's' : '') + '</span></div><ul class="erows">' + g.ls.map(function (x) { return lessonRow(x.l, x.i); }).join('') + '</ul></section>';
    }).join('');
    U.icons(); bindLessons();
  }

  function bindLessons() {
    var host = document.getElementById('lessons');
    U.$$('[data-open]', host).forEach(function (b) { b.addEventListener('click', function () { expanded[b.dataset.open] = !expanded[b.dataset.open]; renderLessons(); var nb = U.$('[data-open="' + b.dataset.open + '"]'); if (nb) nb.focus(); }); });
    U.$$('[data-mv]', host).forEach(function (b) { b.addEventListener('click', function () { move(b.dataset.id, +b.dataset.mv); var nb = U.$('[data-mv="' + b.dataset.mv + '"][data-id="' + b.dataset.id + '"]'); if (nb && !nb.disabled) nb.focus(); }); });
    U.$$('[data-f]', host).forEach(function (el) {
      el.addEventListener('change', function () {
        var l = byId(el.dataset.id); l[el.dataset.f] = el.type === 'checkbox' ? el.checked : el.value; markDirty();
        if (el.dataset.f === 'free') U.toast(el.checked ? 'Free preview on: people who have not enrolled can watch this lesson (not saved yet)' : 'Free preview off (not saved yet)', { icon: el.checked ? 'circle-play' : 'lock' });
        if (el.dataset.f === 'title' || el.dataset.f === 'status' || el.dataset.f === 'free') renderLessons();
      });
    });
    U.$$('[data-rmf]', host).forEach(function (b) { b.addEventListener('click', function () { var l = byId(b.dataset.id); l.files = l.files.filter(function (f) { return f.id !== b.dataset.rmf; }); markDirty(); renderLessons(); U.toast('File removed from this lesson (not saved yet)', { icon: 'file-minus' }); }); });
    U.$$('[data-addf]', host).forEach(function (b) { b.addEventListener('click', function () { var l = byId(b.dataset.addf); l.files.push({ id: 'new' + (++uploadSeq), name: 'New handout ' + uploadSeq + '.pdf', type: 'pdf', size: '1.2 MB', added: M.TODAY }); markDirty(); renderLessons(); U.toast('File added (demo)', { icon: 'paperclip' }); }); });
    U.$$('[data-upl]', host).forEach(function (b) { b.addEventListener('click', function () { var l = byId(b.dataset.upl); startUpload(l); }); });
    U.$$('[data-retry]', host).forEach(function (b) { b.addEventListener('click', function () { var l = byId(b.dataset.retry); l.status = 'draft'; l.pct = 0; startUpload(l); }); });
    U.$$('[data-del]', host).forEach(function (b) { b.addEventListener('click', function () {
      var slot = b.parentNode, id = b.dataset.del;
      slot.innerHTML = '<span class="row row--tight"><span style="font-size:13px">Delete this lesson and its files?</span><button type="button" class="btn btn--sm btn--danger" data-yes>Delete</button><button type="button" class="btn btn--sm btn--ghost" data-no>Cancel</button></span>';
      slot.querySelector('[data-yes]').addEventListener('click', function () { work = work.filter(function (x) { return x.id !== id; }); markDirty(); renderLessons(); U.toast('Lesson deleted (not saved yet)', { icon: 'trash-2' }); });
      slot.querySelector('[data-no]').addEventListener('click', function () { renderLessons(); });
      slot.querySelector('[data-no]').focus();
    }); });
    var cp = U.$('[data-copy]', host); if (cp) cp.addEventListener('click', copyFrom);
    // drag and drop
    U.$$('.erow', host).forEach(function (r) {
      r.addEventListener('dragstart', function (e) { if (!e.target.closest || e.target !== r) return; dragId = r.dataset.id; r.classList.add('is-drag'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', dragId); } catch (x) {} });
      r.addEventListener('dragend', function () { dragId = null; r.classList.remove('is-drag'); U.$$('.is-over', host).forEach(function (x) { x.classList.remove('is-over'); }); });
      r.addEventListener('dragover', function (e) { if (!dragId) return; e.preventDefault(); U.$$('.is-over', host).forEach(function (x) { x.classList.remove('is-over'); }); if (r.dataset.id !== dragId) r.classList.add('is-over'); });
      r.addEventListener('drop', function (e) { if (!dragId) return; e.preventDefault(); dropOn(r.dataset.id); });
    });
  }
  function byId(id) { return work.filter(function (l) { return l.id === id; })[0]; }
  function move(id, d) {
    var i = work.findIndex(function (l) { return l.id === id; }), j = i + d; if (j < 0 || j >= work.length) return;
    var a = work[i], b = work[j]; work.splice(i, 1); work.splice(j, 0, a);
    // moving across a day boundary: take the neighbor's day
    if (a.day !== b.day) { a.day = b.day; a.dayTitle = b.dayTitle; }
    markDirty(); renderLessons();
  }
  function dropOn(targetId) {
    if (targetId === dragId) return; var a = byId(dragId), t = byId(targetId);
    var i = work.indexOf(a); work.splice(i, 1); var j = work.indexOf(t); work.splice(j, 0, a);
    a.day = t.day; a.dayTitle = t.dayTitle; markDirty(); renderLessons(); U.toast('Moved to ' + course.dayLabel + ' ' + a.day + ' (not saved yet)', { icon: 'move' });
  }

  /* ---------- uploads (simulated) ---------- */
  function startUpload(l, name) {
    uploads[l.id] = { pct: 0 }; if (l.status === 'awaiting') l.status = 'draft';
    renderLessons();
    var t = setInterval(function () {
      var u = uploads[l.id]; if (!u) { clearInterval(t); return; }
      u.pct = Math.min(100, u.pct + 5 + Math.random() * 9);
      if (u.pct >= 100) { clearInterval(t); delete uploads[l.id]; l.status = 'processing'; l.pct = 10; l.dur = l.dur || 2700; markDirty(); renderLessons(); setTimeout(function () { l.status = 'draft'; l.pct = 100; renderLessons(); U.toast('Video ready: ' + l.title, { icon: 'film' }); }, 2600); }
      else updateBars();
    }, 280);
  }
  function updateBars() { U.$$('.erow').forEach(function (r) { var l = byId(r.dataset.id), u = l && uploads[l.id]; if (!u) return; var bar = r.querySelector('.erow__main .progress > span'); if (bar) bar.style.width = u.pct + '%'; var p = r.querySelector('.erow__main .pct'); if (p) p.textContent = Math.round(u.pct) + '%'; var bd = r.querySelector('.erow__meta .badge'); if (bd) bd.lastChild.textContent = 'Uploading ' + Math.round(u.pct) + '%'; }); }
  function addFromFiles(names) {
    names.forEach(function (n) {
      var last = work[work.length - 1], day = last ? last.day : 1, dayTitle = last ? last.dayTitle : 'New day';
      var l = { id: courseId + '.' + cohortId + '.new' + (++uploadSeq), course: courseId, cohort: cohortId, day: day, part: 99, slot: 'new', title: n.replace(/\.[a-z0-9]+$/i, '').replace(/[_-]+/g, ' '), dayTitle: dayTitle, dur: 2700 + uploadSeq * 61, instructor: M.getCohort(courseId, cohortId).instructor, status: 'draft', topics: [], chapters: [{ t: 0, title: 'Start' }], files: [], desc: '' };
      work.push(l); expanded[l.id] = true; markDirty(); startUpload(l);
    });
    U.toast(names.length + ' file' + (names.length > 1 ? 's' : '') + ' uploading. You can edit details while they upload.', { icon: 'upload' });
  }
  function copyFrom() {
    var others = course.cohorts.filter(function (h) { return h.id !== cohortId && h.status === 'open'; });
    if (!others.length) { U.toast('No other cohort to copy from', { icon: 'info' }); return; }
    var src = others[0], ls = M.getLessons(courseId, src.id);
    work = ls.map(function (l) { var c = JSON.parse(JSON.stringify(l)); c.id = courseId + '.' + cohortId + '.c' + c.slot; c.status = 'awaiting'; c.files = []; c.cohort = cohortId; return c; });
    markDirty(ls.length); renderLessons(); U.toast('Copied ' + ls.length + ' lessons from ' + src.label + ' as placeholders', { icon: 'copy' });
  }

  /* ---------- page ---------- */
  function renderPage() {
    var h = M.getCohort(courseId, cohortId), live = h.status === 'upcoming';
    page.innerHTML =
      '<div class="page-head"><div><div class="eyebrow">' + U.esc(course.exam) + ' &middot; ' + U.esc(course.format) + '</div><h1 class="page-title" style="margin-top:6px">' + U.esc(course.title) + '</h1></div><div class="row"><a class="btn" href="' + U.courseUrl(courseId) + '&h=' + cohortId + '">' + U.i('eye') + 'Preview as student</a></div></div>' +
      (course.created ? '<div id="draftbar"></div>' : '') +
      '<div class="tabs" role="tablist" aria-label="Cohorts">' + U.featuredCohorts(course, [cohortId], 4).map(function (c) { return '<button type="button" class="tab" role="tab" data-h="' + c.id + '" aria-selected="' + (c.id === cohortId) + '">' + U.esc(c.label) + (c.status === 'upcoming' ? ' <span class="badge badge--live" style="height:18px"><span class="badge__dot"></span>Upcoming</span>' : '') + '</button>'; }).join('') + (U.featuredCohorts(course, [cohortId], 4).length < course.cohorts.length ? '<button type="button" class="tab" id="allCohorts" aria-haspopup="true" aria-expanded="false" style="color:var(--accent-text)">All ' + course.cohorts.length + ' cohorts' + U.i('chevron-down', 'lucide--sm') + '</button>' : '') + '<button type="button" class="tab" id="newCohort" style="color:var(--accent-text)">' + U.i('plus', 'lucide--sm') + 'New cohort</button><a class="tab" href="merge-courses.php?into=' + courseId + '" style="color:var(--accent-text)">' + U.i('git-merge', 'lucide--sm') + 'Merge a course</a></div>' +
      '<section class="panel cohort-settings" aria-labelledby="csH"><div class="panel__head"><h2 class="section-title" id="csH" style="font-size:var(--fs-4)">Cohort settings</h2><label class="row row--tight" style="cursor:pointer"><span style="font-size:13px">Visible to students</span><input type="checkbox" class="switch" id="vis" checked aria-label="Visible to students"></label></div>' +
        '<div class="panel--pad edit-grid edit-grid--4"><div class="field"><label for="cl">Name</label><input class="input" id="cl" value="' + U.esc(h.label) + '"></div><div class="field"><label for="cs">Starts</label><input class="input" id="cs" type="date" value="' + (h.start || '') + '"></div><div class="field"><label for="ce">Ends</label><input class="input" id="ce" type="date" value="' + (h.end || '') + '"></div><div class="field"><label for="ci">Instructor</label><select class="select" id="ci">' + Object.keys(M.INSTRUCTORS).map(function (k) { var v = M.INSTRUCTORS[k]; return '<option' + (v === h.instructor ? ' selected' : '') + '>' + U.esc(v) + '</option>'; }).join('') + '</select></div></div>' +
        '<div class="panel--pad" style="padding-top:0"><div class="callout">' + U.i('info') + '<div>Students enrolled in any cohort of this course can watch <strong>all</strong> published cohorts. This cohort has <strong>' + (course.created ? 0 : h.merged ? h.merged.students : courseId === 'step1-crash' ? (cohortId === 'nov26' ? 186 : cohortId === 'dec26' ? 64 : 142) : 73) + '</strong> enrolled students.</div></div>' + (h.merged ? '<div class="callout" style="margin-top:var(--s-3)">' + U.i('git-merge') + '<div>Merged in from <strong>' + U.esc(h.merged.from) + '</strong> on ' + U.fmt.date(h.merged.on) + '. Its students and their progress came with it. <a href="merge-courses.php">See recent merges</a> (you can undo from there).</div></div>' : '') + '</div></section>' +
      '<section class="panel" style="margin-top:var(--s-4)" aria-labelledby="cpH"><div class="panel__head"><h2 class="section-title" id="cpH" style="font-size:var(--fs-4)">Course page</h2></div>' +
        '<div class="panel--pad"><div class="field" style="max-width:640px"><span class="label">Categories</span><div class="row row--tight row--wrap" id="catChips" role="group" aria-label="Categories">' + catChipsHtml() + '</div><div class="row row--tight" style="margin-top:var(--s-3)"><label for="catMain" style="font-size:13px">Main category</label><select class="select" id="catMain" style="width:auto">' + catMainHtml() + '</select></div><div class="hint" style="margin-top:6px">A course can be listed under several categories. The main one shows on the course card and heading; the course also appears under the others when students filter All courses.</div></div>' +
        '<div class="field" style="max-width:640px;margin-top:var(--s-5)"><span class="label">Price</span><div class="row row--wrap"><div class="seg" role="group" aria-label="Pricing"><button type="button" data-pr="paid" aria-pressed="' + (course.price !== 0) + '">Paid</button><button type="button" data-pr="free" aria-pressed="' + (course.price === 0) + '">Free</button></div><input class="input" id="cprice" type="number" min="1" step="1" inputmode="numeric" value="' + (course.price ? course.price : '') + '" placeholder="Price in USD" aria-label="Price in US dollars" style="width:150px"' + (course.price === 0 ? ' disabled' : '') + '></div><div class="hint" id="priceHint" style="margin-top:6px">' + priceHint(course.price === 0) + '</div></div>' +
        '<div class="field" style="max-width:640px;margin-top:var(--s-5)"><label for="cw">Website page <span class="muted" style="font-weight:400">(optional)</span></label><input class="input" id="cw" type="url" inputmode="url" placeholder="https://usmlewise.com/..." value="' + U.esc(course.url || '') + '"><div class="hint" style="margin-top:6px">Students see a small &ldquo;View on usmlewise.com&rdquo; link on this course\'s overview page. Leave it empty if the course has no public page and no link is shown.</div></div></div></section>' +
      (live ? '<div class="callout callout--live" style="margin-top:var(--s-4)">' + U.i('radio') + '<div><strong>This cohort has not started.</strong> Lessons are scheduled placeholders. Upload each recording after its live session and it unlocks for students automatically.</div></div>' : '') +
      '<section id="uploads" style="margin-top:var(--s-8)"><div class="section-head"><h2 class="section-title">Lessons <span class="pct" id="lcount"></span> <span class="badge badge--ok" id="fcount" hidden></span></h2><div class="row row--tight"><button type="button" class="btn btn--sm" id="copyBtn">' + U.i('copy', 'lucide--sm') + 'Copy from cohort</button><button type="button" class="btn btn--sm" id="addLesson">' + U.i('plus', 'lucide--sm') + 'Add lesson</button></div></div>' +
        '<div class="dropzone" id="drop" tabindex="0" role="button" aria-label="Upload videos"><span class="dropzone__ico">' + U.i('upload-cloud', 'lucide--xl') + '</span><div><strong>Drop videos here</strong><div class="muted" style="font-size:13px">or <u>choose files</u>. Each video becomes a draft lesson you can name while it uploads.</div></div></div>' +
        '<div id="lessons"></div></section>' +
      '<div class="savebar" id="savebar" hidden role="region" aria-label="Unsaved changes"><span class="savebar__n"></span><span class="grow"></span><button type="button" class="btn btn--ghost" id="discard">Discard</button><button type="button" class="btn btn--primary" id="save">Save changes</button></div>';
    renderLessons(); document.getElementById('lcount').textContent = work.length;
    renderDraftBar();
    bindPage();
  }

  /* ---------- a course made with New course: Draft / Publish / Delete ---------- */
  function setCreated(fn) { var list = U.store.get('created', []); list.forEach(function (r) { if (r.id === courseId) fn(r); }); U.store.set('created', list); }
  function renderDraftBar(mode) {
    var host = document.getElementById('draftbar'); if (!host) return;
    var price = course.price === 0 ? 'as a free course' : 'at $' + course.price, h = '';
    if (mode === 'pub') {
      var none = !work.length ? ' It has no lessons yet, so the course page will be empty.' : work.every(function (l) { return l.status === 'awaiting'; }) ? ' None of its lessons has a recording yet, so students see them as coming soon.' : '';
      h = '<div class="draftbar" role="group" aria-label="Confirm publishing">' + U.i('globe') + '<div class="grow"><strong>Publish ' + U.esc(course.title) + '?</strong> It appears in All courses for every student ' + price + '.' + none + '</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="pubNo">Cancel</button><button type="button" class="btn btn--sm btn--primary" id="pubYes">Publish</button></div></div>';
    } else if (mode === 'del') {
      h = '<div class="draftbar" role="group" aria-label="Confirm deleting">' + U.i('trash-2') + '<div class="grow"><strong>Delete this draft?</strong> The course and its lesson plan are removed. This cannot be undone.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="delNo">Cancel</button><button type="button" class="btn btn--sm btn--danger" id="delYes">Delete draft</button></div></div>';
    } else if (course.draft) {
      h = '<div class="draftbar">' + U.i('eye-off') + '<div class="grow"><strong>Draft.</strong> Students cannot see this course. Upload the recordings, check it with Preview as student, then publish it.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="delDraft">Delete draft</button><button type="button" class="btn btn--sm btn--primary" id="pub">' + U.i('globe', 'lucide--sm') + 'Publish course</button></div></div>';
    } else {
      h = '<div class="draftbar draftbar--live">' + U.i('circle-check') + '<div class="grow"><strong>Published.</strong> Students find it in All courses ' + price + '.</div><div class="draftbar__acts"><button type="button" class="btn btn--sm btn--ghost" id="unpub">Unpublish</button></div></div>';
    }
    host.innerHTML = h; U.icons();
    function on(id, fn) { var b = document.getElementById(id); if (b) b.addEventListener('click', fn); }
    on('pub', function () { renderDraftBar('pub'); document.getElementById('pubYes').focus(); });
    on('pubNo', function () { renderDraftBar(); document.getElementById('pub').focus(); });
    on('pubYes', function () { setCreated(function (r) { r.draft = false; }); course.draft = false; renderDraftBar(); document.getElementById('unpub').focus(); U.toast('Published. It now shows in All courses.', { icon: 'globe' }); });
    on('unpub', function () { setCreated(function (r) { r.draft = true; }); course.draft = true; renderDraftBar(); document.getElementById('pub').focus(); U.toast('Unpublished. Students no longer see it in All courses; anyone already enrolled keeps access.', { icon: 'eye-off', ms: 5600 }); });
    on('delDraft', function () { renderDraftBar('del'); document.getElementById('delNo').focus(); });
    on('delNo', function () { renderDraftBar(); document.getElementById('delDraft').focus(); });
    on('delYes', function () { U.store.set('created', U.store.get('created', []).filter(function (r) { return r.id !== courseId; })); dirty = 0; location.href = 'courses.php?deleted=' + encodeURIComponent(course.title); });
  }
  function bindPage() {
    U.$$('.tab[data-h]').forEach(function (t, i, all) {
      t.addEventListener('click', function () { switchCohort(t.dataset.h); });
    });
    var allBtn = document.getElementById('allCohorts');
    if (allBtn) allBtn.addEventListener('click', function () {
      if (allBtn.getAttribute('aria-expanded') === 'true') { U.closePop(); return; }
      U.cohortMenu(allBtn, courseId, { current: cohortId, mode: 'staff', align: 'start', onPick: switchCohort });
    });
    document.getElementById('newCohort').addEventListener('click', function () { U.toast('A "new cohort" form would open here (name, dates, instructor, copy lessons)', { icon: 'calendar-plus', ms: 5200 }); });
    document.getElementById('addLesson').addEventListener('click', function () {
      var last = work[work.length - 1];
      var l = { id: courseId + '.' + cohortId + '.new' + (++uploadSeq), course: courseId, cohort: cohortId, day: last ? last.day : 1, dayTitle: last ? last.dayTitle : 'New day', part: 99, slot: 'new', title: 'Untitled lesson', dur: 0, instructor: M.getCohort(courseId, cohortId).instructor, status: 'awaiting', topics: [], chapters: [{ t: 0, title: 'Start' }], files: [], desc: '' };
      work.push(l); expanded[l.id] = true; markDirty(); renderLessons(); var t = U.$('[data-id="' + l.id + '"][data-f="title"]'); if (t) { t.focus(); t.select(); }
    });
    document.getElementById('copyBtn').addEventListener('click', copyFrom);
    var drop = document.getElementById('drop');
    drop.addEventListener('click', function () { addFromFiles(['Day recording ' + (uploadSeq + 1) + '.mp4']); });
    drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); drop.click(); } });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { if (dragId) return; e.preventDefault(); drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
    drop.addEventListener('drop', function (e) { if (dragId) return; e.preventDefault(); var names = Array.prototype.slice.call(e.dataTransfer.files || []).map(function (f) { return f.name; }); addFromFiles(names.length ? names : ['Dropped recording.mp4']); });
    document.getElementById('save').addEventListener('click', function (e) { var b = e.currentTarget; b.classList.add('is-loading'); setTimeout(function () { b.classList.remove('is-loading'); dirty = 0; renderBar(); U.toast('Saved. Students see the changes now.', { icon: 'check-circle-2' }); }, 900); });
    document.getElementById('discard').addEventListener('click', function () { load(); renderPage(); U.toast('Changes discarded', { icon: 'undo-2' }); });
    var vis = document.getElementById('vis'); vis.addEventListener('change', function () { markDirty(); U.toast(vis.checked ? 'Cohort visible to students (not saved yet)' : 'Cohort hidden from students (not saved yet)', { icon: vis.checked ? 'eye' : 'eye-off' }); });
    document.getElementById('catChips').addEventListener('click', function (e) { var b = e.target.closest('[data-cat]'); if (b) toggleCat(b.dataset.cat); });
    document.getElementById('catMain').addEventListener('change', function (e) {
      mainCat = e.target.value; paintCats(); document.getElementById('catMain').focus(); markDirty();
      U.toast(mainCat + ' is now the main category (not saved yet)', { icon: 'tag' });
    });
    U.$$('[data-pr]').forEach(function (b) {
      b.addEventListener('click', function () {
        var f = b.dataset.pr === 'free';
        U.$$('[data-pr]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
        var inp = document.getElementById('cprice'); inp.disabled = f; if (!f && !inp.value) inp.value = 199;
        document.getElementById('priceHint').textContent = priceHint(f);
        markDirty(); U.toast(f ? 'Course set to free (not saved yet)' : 'Course set to paid (not saved yet)', { icon: f ? 'gift' : 'credit-card' });
      });
    });
    document.getElementById('cprice').addEventListener('change', function () { markDirty(); });
    ['cl', 'cs', 'ce', 'ci', 'cw'].forEach(function (id) { document.getElementById(id).addEventListener('change', function () { markDirty(); }); });
    renderBar();
  }
  function catChipsHtml() {
    return M.CATEGORIES.map(function (k) { return '<button type="button" class="chip" data-cat="' + U.esc(k) + '" aria-pressed="' + (cats.indexOf(k) > -1) + '">' + U.esc(k) + '</button>'; }).join('');
  }
  function catMainHtml() {
    return cats.map(function (k) { return '<option' + (k === mainCat ? ' selected' : '') + '>' + U.esc(k) + '</option>'; }).join('');
  }
  function paintCats() {
    document.getElementById('catChips').innerHTML = catChipsHtml();
    document.getElementById('catMain').innerHTML = catMainHtml();
    var eb = document.querySelector('.page-head .eyebrow'); if (eb) eb.textContent = mainCat + ' · ' + course.format;
  }
  function toggleCat(k) {
    var i = cats.indexOf(k);
    if (i > -1) {
      if (cats.length === 1) { U.toast('A course needs at least one category', { icon: 'info' }); return; }
      cats.splice(i, 1); if (mainCat === k) mainCat = cats[0];
    } else cats.push(k);
    paintCats(); markDirty();
    U.toast(i > -1 ? 'No longer listed under ' + k + ' (not saved yet)' : 'Also listed under ' + k + ' (not saved yet)', { icon: 'tags' });
  }
  function priceHint(free) {
    return free ? 'Free: every lesson can be watched without paying, and adding the course to My courses takes one click. No checkout.'
      : 'Paid. To let people try it first, turn on Free preview for individual lessons below (open a lesson to find the switch).';
  }
  function switchCohort(id) {
    if (id === cohortId) return;
    if (dirty && !confirmLeave()) return;
    cohortId = id; var u = new URL(location.href); u.searchParams.set('h', cohortId); u.searchParams.delete('focus'); history.replaceState(null, '', u); load(); renderPage();
    var t = U.$('.tab[data-h="' + id + '"]'); if (t) t.focus();
  }
  function confirmLeave() { return window.confirm('You have unsaved changes in this cohort. Discard them and switch?'); }
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  load(); renderPage();
  if (location.hash === '#uploads') { var d = document.getElementById('uploads'); if (d) d.scrollIntoView(); }
})();
