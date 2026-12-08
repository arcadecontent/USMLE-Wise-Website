/* Staff: merge a separate course into another course, where it becomes a cohort. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Why', title: 'Fix courses that should have been cohorts', body: 'Sometimes a new run of a course gets set up as its own course. Students then see two cards for the same thing and staff maintain two. <b>Merge</b> folds the separate course into the one it belongs to, where it becomes a cohort. The reverse (a cohort becoming its own course) is not covered here.' },
    { tag: 'Flow', title: 'Pick, review, confirm', body: 'Choose the course to merge and the course it joins (the likely match is suggested), set the new cohort\'s name and dates, and read the plain-language list of what will happen. Nothing changes until the last button, which asks once more inline.' },
    { tag: 'What moves', title: 'Recordings, files, students', body: 'Recordings are matched to the target\'s Day and Part slots by position. Files travel with their lesson. The merged course\'s students move across and <b>keep their progress</b>. If the merged course has fewer recordings than the target has slots, the last slots are simply left out of the new cohort.' },
    { tag: 'Access', title: 'The part to double check', body: 'Because anyone enrolled in a course can watch <b>every</b> cohort of it, merging <b>widens</b> access: the merged course\'s students can now watch all the target\'s cohorts, and the target\'s students see the new cohort. The page says this in the summary and in a warning, with both student counts.' },
    { tag: 'Price and links', title: 'Loose ends handled', body: 'New buyers pay the target course\'s price; people who already bought keep access. If the merged course had a website page, a switch (on by default) redirects it to the target course\'s page so old links and search results keep working. The merged course disappears from All courses.' },
    { tag: 'Undo', title: 'Reversible for a while', body: 'The merge shows an Undo right after, and a Recent merges list stays at the bottom of this page. Undoing puts the course back as a separate course and removes the cohort. The real build should limit this (for example 30 days) once students have started watching.' },
    { tag: 'Demo limits', title: 'What the mock picks from', body: 'Only the two stand-alone courses can be merged here, to keep the demo focused. In the real build any course should be mergeable, including one with several cohorts (all of them would come across, or staff pick which).' }
  ];
  U.shell({ role: 'staff', active: 'courses', crumbs: [['Courses', 'courses.php'], ['Merge courses']] });

  var tStudents = { 'step1-crash': 392, 'step2-crash': 131, 'interview-prep': 312 };
  var page = document.getElementById('page');
  var sources = M.STANDALONE, targets = M.COURSES;
  var st = { src: '', into: '', name: '', start: '', end: '', redirect: true, notify: true, confirming: false };
  function srcObj() { return sources.filter(function (s) { return s.id === st.src; })[0] || null; }
  function tgtObj() { return targets.filter(function (c) { return c.id === st.into; })[0] || null; }
  function latestOpen(c) { return c.cohorts.filter(function (h) { return h.status === 'open'; })[0] || c.cohorts[0]; }
  function tCount(c) { return (tStudents[c.id] || 0) + M.MERGED.filter(function (m) { return m.into.id === c.id; }).reduce(function (n, m) { return n + m.src.students; }, 0); }
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }

  function start() {
    var qf = U.qs('from'), qi = U.qs('into');
    var s = sources.filter(function (x) { return x.id === qf; })[0] || (qi ? sources.filter(function (x) { return x.suggest === qi; })[0] : null) || sources[0] || null;
    if (s) { st.src = s.id; var t = targets.filter(function (c) { return c.id === (qi || s.suggest); })[0]; st.into = t ? t.id : ''; resetCohort(); }
    renderForm();
  }
  function resetCohort() { var s = srcObj(); if (s) { st.name = s.cohort.label; st.start = s.cohort.start; st.end = s.cohort.end; } else { st.name = ''; st.start = ''; st.end = ''; } st.redirect = true; st.notify = true; st.confirming = false; }

  /* ---------- the form ---------- */
  function renderForm() {
    var hist = M.MERGED.length ? '<section class="panel" style="margin-top:var(--s-8)" aria-labelledby="hH"><div class="panel__head"><h2 class="section-title" id="hH" style="font-size:var(--fs-4)">Recent merges</h2></div><ul class="hist">' + M.MERGED.map(function (m, i) {
      return '<li><div class="grow"><div style="font-weight:550">' + U.esc(m.src.title) + '</div><div class="muted" style="font-size:12.5px">Now the <b>' + U.esc(m.cohort.label) + '</b> cohort of ' + U.esc(m.into.short) + ' &middot; merged ' + U.fmt.date(m.on) + '</div></div><a class="btn btn--sm" href="course.php?c=' + m.into.id + '&h=' + m.cohort.id + '">Open</a><button type="button" class="btn btn--sm btn--ghost" data-undo="' + i + '">' + U.i('undo-2', 'lucide--sm') + 'Undo merge</button></li>';
    }).join('') + '</ul></section>' : '';
    if (!sources.length) {
      page.innerHTML = head() + '<div class="empty">' + U.i('git-merge') + '<h3>No separate courses to merge</h3><p>Every course is already either a main course or a cohort of one. Courses that could be cohorts show up here.</p><a class="btn" href="courses.php">Back to courses</a></div>' + hist;
      U.icons(); bindHist(); return;
    }
    page.innerHTML = head() + '<div class="merge-grid"><div class="merge-main">' +
      '<section class="panel" aria-labelledby="s1H"><div class="panel__head"><h2 class="section-title" id="s1H" style="font-size:var(--fs-4)">1. Course to merge</h2></div><div class="panel--pad"><div class="field"><label for="src">This course stops being a separate course</label><select class="select" id="src">' + sources.map(function (s) { return '<option value="' + s.id + '"' + (s.id === st.src ? ' selected' : '') + '>' + U.esc(s.title) + '</option>'; }).join('') + '</select></div><div id="srcCard"></div></div></section>' +
      '<section class="panel" aria-labelledby="s2H"><div class="panel__head"><h2 class="section-title" id="s2H" style="font-size:var(--fs-4)">2. Becomes a cohort of</h2></div><div class="panel--pad"><div class="field"><label for="into">Course it joins</label><select class="select" id="into"></select></div><div id="intoCard"></div><div id="examWarn"></div></div></section>' +
      '<section class="panel" aria-labelledby="s3H"><div class="panel__head"><h2 class="section-title" id="s3H" style="font-size:var(--fs-4)">3. The new cohort</h2></div><div class="panel--pad"><div class="edit-grid"><div class="field edit-grid__wide"><label for="cn">Name</label><input class="input" id="cn" value="' + U.esc(st.name) + '"><div class="hint" id="cnErr"></div></div><div class="field"><label for="cs">Starts</label><input class="input" id="cs" type="date" value="' + st.start + '"></div><div class="field"><label for="ce">Ends</label><input class="input" id="ce" type="date" value="' + st.end + '"><div class="hint" id="ceErr"></div></div></div><div class="hint" style="margin-top:var(--s-3)" id="instrHint"></div></div></section>' +
      '<section class="panel" aria-labelledby="s4H"><div class="panel__head"><h2 class="section-title" id="s4H" style="font-size:var(--fs-4)">4. Options</h2></div><div class="panel--pad stack" style="gap:var(--s-4)"><label class="row row--tight" id="redirRow" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="redir" style="margin-top:2px"><span><span style="font-weight:550;font-size:var(--fs-3)">Redirect the old website page</span><span class="hint" style="display:block" id="redirHint"></span></span></label>' +
      '<label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="notify" style="margin-top:2px"><span><span style="font-weight:550;font-size:var(--fs-3)">Email the merged course\'s students</span><span class="hint" style="display:block">Tells them the course moved and that they can now watch every cohort.</span></span></label></div></section>' +
      '</div><aside class="merge-side panel panel--pad" aria-label="What will happen"><h2 class="section-title" style="font-size:var(--fs-4);margin-bottom:var(--s-4)">What will happen</h2><div id="sum"></div></aside></div>' + hist;
    U.icons(); bindHist();
    document.getElementById('src').addEventListener('change', function (e) { st.src = e.target.value; var s = srcObj(); st.into = s && s.suggest; resetCohort(); document.getElementById('cn').value = st.name; document.getElementById('cs').value = st.start; document.getElementById('ce').value = st.end; paint(true); });
    document.getElementById('into').addEventListener('change', function (e) { st.into = e.target.value; st.confirming = false; paint(); });
    document.getElementById('cn').addEventListener('input', function (e) { st.name = e.target.value; st.confirming = false; paint(); });
    document.getElementById('cs').addEventListener('change', function (e) { st.start = e.target.value; st.confirming = false; paint(); });
    document.getElementById('ce').addEventListener('change', function (e) { st.end = e.target.value; st.confirming = false; paint(); });
    document.getElementById('redir').addEventListener('change', function (e) { st.redirect = e.target.checked; paint(); });
    document.getElementById('notify').addEventListener('change', function (e) { st.notify = e.target.checked; paint(); });
    paint(true);
  }
  function head() { return '<div class="page-head"><div><h1 class="page-title">Merge courses</h1><p class="page-sub">Fold a separate course into the course it belongs to. It becomes a cohort there, and its recordings, files and students come with it.</p></div></div>'; }
  function bindHist() {
    U.$$('[data-undo]').forEach(function (b) { b.addEventListener('click', function () { undo(M.MERGED[+b.dataset.undo]); }); });
  }
  function undo(m) {
    U.store.set('merges', U.store.get('merges', []).filter(function (x) { return x.src !== m.src.id; }));
    location.href = 'merge-courses.php?from=' + m.src.id + '&into=' + m.into.id + '&undone=1';
  }

  /* ---------- live review ---------- */
  function check() {
    var s = srcObj(), t = tgtObj(), e = { name: '', end: '', blocked: false };
    if (!s || !t) { e.blocked = true; return e; }
    var nm = st.name.trim();
    if (!nm) { e.name = 'Give the cohort a name.'; e.blocked = true; }
    else if (t.cohorts.some(function (h) { return h.label.toLowerCase() === nm.toLowerCase(); })) { e.name = t.short + ' already has a cohort called “' + nm + '”. Pick another name.'; e.blocked = true; }
    if (!st.start || !st.end) { e.end = 'Set both dates.'; e.blocked = true; }
    else if (st.end < st.start) { e.end = 'The end date is before the start date.'; e.blocked = true; }
    return e;
  }
  function paint(rebuild) {
    var s = srcObj(), t = tgtObj(), e = check();
    if (rebuild) {
      var sel = document.getElementById('into');
      sel.innerHTML = '<option value="">Choose a course</option>' + targets.map(function (c) { return '<option value="' + c.id + '"' + (c.id === st.into ? ' selected' : '') + '>' + U.esc(c.short) + (s && c.id === s.suggest ? ' (suggested)' : '') + '</option>'; }).join('');
    }
    document.getElementById('srcCard').innerHTML = s ? '<div class="mcard"><div style="font-weight:550">' + U.esc(s.title) + '</div><div class="mcard__facts"><span>' + U.i('calendar', 'lucide--sm') + U.esc(s.cohort.label) + '</span><span>' + U.i('film', 'lucide--sm') + plural(s.lessons, 'recording') + '</span><span>' + U.i('paperclip', 'lucide--sm') + plural(s.files, 'file') + '</span><span>' + U.i('users', 'lucide--sm') + plural(s.students, 'student') + '</span><span>' + U.i('credit-card', 'lucide--sm') + '$' + s.price + '</span></div></div>' : '';
    document.getElementById('intoCard').innerHTML = t ? '<div class="mcard"><div style="font-weight:550">' + U.esc(t.title) + '</div><div class="mcard__facts"><span>' + U.i('calendar', 'lucide--sm') + plural(t.cohorts.length, 'cohort') + ' today</span><span>' + U.i('users', 'lucide--sm') + plural(tCount(t), 'student') + '</span><span>' + U.i('credit-card', 'lucide--sm') + '$' + t.price + '</span></div></div>' : '';
    document.getElementById('examWarn').innerHTML = s && t && s.exam !== t.exam ? '<div class="callout callout--warn" style="margin-top:var(--s-3)">' + U.i('triangle-alert') + '<div>These are different exams (' + U.esc(s.exam) + ' and ' + U.esc(t.exam) + '). You can still merge them, but check this is what you want.</div></div>' : '';
    document.getElementById('cnErr').textContent = e.name; document.getElementById('cnErr').style.color = e.name ? 'var(--live)' : '';
    document.getElementById('ceErr').textContent = e.end; document.getElementById('ceErr').style.color = e.end ? 'var(--live)' : '';
    document.getElementById('cn').setAttribute('aria-invalid', String(!!e.name)); document.getElementById('ce').setAttribute('aria-invalid', String(!!e.end));
    document.getElementById('instrHint').textContent = s ? 'The instructor stays ' + s.cohort.instructor + ' (from the merged course). Change it afterwards in Cohort settings.' : '';
    var rr = document.getElementById('redirRow'); rr.hidden = !(s && s.url); document.getElementById('redir').checked = st.redirect && !!(s && s.url);
    document.getElementById('redirHint').textContent = s && s.url ? s.url.replace(/^https?:\/\//, '') + ' would send visitors to ' + (t ? t.short : 'the course it joins') + '. Old links and search results keep working.' : '';
    document.getElementById('notify').checked = st.notify;
    paintSummary(s, t, e);
  }
  function paintSummary(s, t, e) {
    var host = document.getElementById('sum');
    if (!s || !t) { host.innerHTML = '<p class="muted" style="font-size:var(--fs-3)">' + (!t ? 'Choose the course it joins to see what will happen.' : '') + '</p>'; return; }
    var slots = M.getLessons(t.id, latestOpen(t).id).length, nm = st.name.trim() || 'the new cohort', up = st.start > M.TODAY;
    var lines = [
      ['film', plural(s.lessons, 'recording') + ' fit into the ' + slots + ' lesson slots of ' + U.esc(t.short) + ', matched by Day and Part.' + (s.lessons < slots ? ' ' + (slots - s.lessons === 1 ? 'The last slot has' : 'The last ' + (slots - s.lessons) + ' slots have') + ' no recording, so ' + U.esc(nm) + ' has ' + s.lessons + ' lessons.' : '')],
      ['paperclip', plural(s.files, 'file') + ' move with their lessons.'],
      ['users', plural(s.students, 'student') + ' move across and keep their progress.'],
      ['lock-open', '<b>Access grows.</b> Those ' + s.students + ' students can now watch all ' + t.cohorts.length + ' existing cohorts of ' + U.esc(t.short) + ', not only this one.', true],
      ['eye', 'The ' + tCount(t) + ' current students of ' + U.esc(t.short) + ' see the new cohort <b>' + U.esc(nm) + '</b>' + (up ? ' as Upcoming.' : '.'), true],
      ['layout-grid', U.esc(s.short) + ' is removed from All courses. Students find the cohort inside ' + U.esc(t.short) + '.'],
      ['credit-card', s.price === t.price ? 'Price stays $' + t.price + '. People who already paid keep their access.' : 'New buyers pay ' + U.esc(t.short) + '’s $' + t.price + ' (the merged course was $' + s.price + '). People who already paid keep their access.']
    ];
    if (s.url) lines.push(['link', st.redirect ? 'The old website page redirects to ' + U.esc(t.short) + '.' : '<b>The old website page stops working</b> (it is removed, nothing redirects).']);
    lines.push([st.notify ? 'mail' : 'mail-x', st.notify ? plural(s.students, 'student') + ' get an email explaining the change.' : 'No email is sent.']);
    var confirm = st.confirming && !e.blocked;
    host.innerHTML = '<ul class="mlist">' + lines.map(function (l) { return '<li' + (l[2] ? ' class="is-key"' : '') + '>' + U.i(l[0], 'lucide--sm') + '<span>' + l[1] + '</span></li>'; }).join('') + '</ul>' +
      '<div class="callout callout--warn" style="margin-top:var(--s-5)">' + U.i('triangle-alert') + '<div>This changes what ' + s.students + ' students can watch. You can undo it afterwards.</div></div>' +
      (confirm ? '<div class="enr" style="margin-top:var(--s-4)"><div style="font-size:var(--fs-3);margin-bottom:10px">Merge <b>' + U.esc(s.short) + '</b> into <b>' + U.esc(t.short) + '</b>? ' + U.esc(s.short) + ' will no longer exist as its own course.</div><div class="row row--tight"><button type="button" class="btn btn--primary" id="mgYes">Yes, merge</button><button type="button" class="btn btn--ghost" id="mgNo">Cancel</button></div></div>'
        : '<button type="button" class="btn btn--primary" id="mgGo" style="width:100%;margin-top:var(--s-4)"' + (e.blocked ? ' disabled' : '') + '>' + U.i('git-merge') + 'Merge courses</button>');
    U.icons();
    var go = document.getElementById('mgGo'); if (go) go.addEventListener('click', function () { st.confirming = true; paintSummary(s, t, e); var y = document.getElementById('mgYes'); if (y) y.focus(); });
    var no = document.getElementById('mgNo'); if (no) no.addEventListener('click', function () { st.confirming = false; paintSummary(s, t, e); document.getElementById('mgGo').focus(); });
    var yes = document.getElementById('mgYes'); if (yes) yes.addEventListener('click', function () { doMerge(yes, s, t); });
  }

  /* ---------- merge ---------- */
  function doMerge(btn, s, t) {
    btn.classList.add('is-loading');
    setTimeout(function () {
      var ms = U.store.get('merges', []).filter(function (m) { return m.src !== s.id; });
      var rec = { src: s.id, into: t.id, label: st.name.trim(), start: st.start, end: st.end, on: M.TODAY };
      ms.push(rec); U.store.set('merges', ms);
      done(s, t, rec);
    }, 1000);
  }
  function done(s, t, rec) {
    var cid = s.cohort.id;
    page.innerHTML = head() + '<div class="imp-done panel panel--pad"><span class="imp-done__ico">' + U.i('circle-check', 'lucide--xl') + '</span><h2 class="section-title" style="font-size:var(--fs-6)">' + U.esc(rec.label) + ' is now a cohort of ' + U.esc(t.short) + '</h2>' +
      '<p class="muted" style="max-width:46ch;margin:var(--s-2) auto 0;font-size:var(--fs-3)">' + plural(s.students, 'student') + ' now have access to every cohort of ' + U.esc(t.short) + ', and ' + U.esc(s.short) + ' no longer appears as its own course.</p>' +
      '<div class="row row--wrap row--tight" style="justify-content:center;margin-top:var(--s-5)"><a class="btn btn--primary" href="course.php?c=' + t.id + '&h=' + cid + '">' + U.i('pencil') + 'Open the cohort</a><a class="btn" href="' + U.courseUrl(t.id) + '&h=' + cid + '">' + U.i('eye') + 'See it as a student</a><a class="btn" href="courses.php">Back to courses</a></div>' +
      '<div style="margin-top:var(--s-5)"><button type="button" class="btn btn--sm btn--ghost" id="undoNow">' + U.i('undo-2', 'lucide--sm') + 'Undo this merge</button></div></div>';
    U.icons(); window.scrollTo(0, 0);
    document.getElementById('undoNow').addEventListener('click', function () {
      U.store.set('merges', U.store.get('merges', []).filter(function (x) { return x.src !== s.id; }));
      location.href = 'merge-courses.php?from=' + s.id + '&into=' + t.id + '&undone=1';
    });
    U.toast(s.short + ' merged into ' + t.short, { icon: 'git-merge', ms: 6000 });
  }

  start();
  if (U.qs('undone')) U.toast('Merge undone. The course is separate again.', { icon: 'undo-2' });
})();
