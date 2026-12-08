/* Staff: import students from a spreadsheet. Upload, review every row, then import. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'Add a whole batch in one pass', body: 'A partner sends a spreadsheet of 200 students, or a webinar ends with a sign-up list. Staff upload it, <b>see every row checked before anything is created</b>, fix or drop the bad ones, and import the rest. Nothing is created until the last button.' },
    { tag: 'Format', title: 'Only name and email are required', body: 'Columns can be in any order when the first row has headings (name, email, course, cohort; "first name" and "last name" also work). Without headings the order is name, email, course, cohort. Commas, semicolons and tab-separated text pasted straight from a spreadsheet all work. Excel files need Save as CSV first.' },
    { tag: 'Checks', title: 'What gets flagged', body: 'Missing or invalid email, missing name, the same email twice in the file, a course or cohort that does not exist, and people who are <b>already students</b>. Problem rows can be fixed in place or removed. Rows that still need attention are simply left out of the import.' },
    { tag: 'Courses', title: 'Optional course per row', body: 'A row can name a course (and cohort) to enroll the new student in. Rows that do not can all be given one course in Options. Leaving the cohort blank uses the latest open cohort, and the student can watch every cohort of that course anyway.' },
    { tag: 'Existing', title: 'People who already have an account', body: 'Staff choose once: skip them, or add the course to their existing account. Their progress and other courses are never touched.' },
    { tag: 'Invites', title: 'Invitation emails', body: 'New students get an email with a link to set their password. Switch it off to create accounts quietly (for example to send a custom welcome first). They show as <b>Invited</b> in Students until they sign in once.' },
    { tag: 'Real build', title: 'Not simulated here', body: 'In the mock the file is read in your browser and the new students are saved only in this browser. The real version should parse on the server, handle up to a few thousand rows, and keep an import log so a mistaken import can be rolled back.' }
  ];
  U.shell({ role: 'staff', active: 'students', crumbs: [['Students', 'students.php'], ['Import']] });

  var courses = M.allCourses();
  var state = { step: 'upload', rows: [], file: '', filter: 'all', defCourse: '', defCohort: '', existing: 'skip', invite: true, result: null };
  var page = document.getElementById('page');

  var SAMPLE = 'name,email,course,cohort\n' +
    'Amira Haddad,amira.haddad@example.com,Step 1 Crash Course,December 2026\n' +
    'Jonas Weber,jonas.weber@example.com,Step 1 Crash Course,December 2026\n' +
    'Lucia Fernandez,lucia.fernandez@example.com,Step 2 CK Crash Course,\n' +
    'Ravi Menon,ravi.menon@example.com,Step 1 Crash Course,November 2026\n' +
    'Tariq Aziz,tariq.aziz@example.com,Step 1 Crash Course,December 2026\n' +
    'Sofia Marin,sofia.marin@example,Step 1 Crash Course,December 2026\n' +
    ',kenji.sato@example.com,Interview Prep Intensive,\n' +
    'Hannah Cole,hannah.cole@example.com,Step 9 Mega Course,\n' +
    'Ravi Menon,ravi.menon@example.com,Step 1 Crash Course,November 2026\n' +
    'Yara Nasser,yara.nasser@example.com,Step 1 Crash Course,Smarch 2026\n' +
    'Ben Okoro,ben.okoro@example.com,,\n' +
    'Mina Park,mina.park@example.com,Interview Prep Intensive,\n' +
    'Carlos Diaz,carlos.diaz@example.com,Step 2 CK Crash Course,November 2026\n' +
    'Nadine Boulos,nadine.boulos@example.com,Step 1 Crash Course,October 2026\n';
  var TEMPLATE = 'name,email,course,cohort\nAmira Haddad,amira.haddad@example.com,Step 1 Crash Course,December 2026\nJonas Weber,jonas.weber@example.com,,\n';

  /* ---------- reading a file ---------- */
  function parseTable(text) {
    text = text.replace(/^﻿/, '');
    var first = text.split(/\r?\n/)[0] || '';
    var delim = [',', ';', '\t'].map(function (d) { return [d, first.split(d).length]; }).sort(function (a, b) { return b[1] - a[1]; })[0][0];
    var rows = [], row = [], cur = '', q = false;
    for (var i = 0; i < text.length; i++) {
      var ch = text.charAt(i);
      if (q) { if (ch === '"') { if (text.charAt(i + 1) === '"') { cur += '"'; i++; } else q = false; } else cur += ch; }
      else if (ch === '"') q = true;
      else if (ch === delim) { row.push(cur); cur = ''; }
      else if (ch === '\n' || ch === '\r') { if (ch === '\r' && text.charAt(i + 1) === '\n') i++; row.push(cur); rows.push(row); row = []; cur = ''; }
      else cur += ch;
    }
    if (cur || row.length) { row.push(cur); rows.push(row); }
    return rows.filter(function (r) { return r.some(function (c) { return c.trim(); }); });
  }
  function toRows(table) {
    var head = table[0].map(function (c) { return c.trim().toLowerCase().replace(/[\s_-]+/g, ' '); });
    var hasHead = head.some(function (c) { return /e ?mail/.test(c); });
    var ix = { name: 0, email: 1, course: 2, cohort: 3, first: -1, last: -1 };
    if (hasHead) {
      ix = { name: -1, email: -1, course: -1, cohort: -1, first: -1, last: -1 };
      head.forEach(function (c, i) {
        if (/e ?mail/.test(c)) ix.email = i;
        else if (/^(first ?name|first|given name)$/.test(c)) ix.first = i;
        else if (/^(last ?name|last|surname|family name)$/.test(c)) ix.last = i;
        else if (/^(name|full name|student|student name)$/.test(c)) ix.name = i;
        else if (/course|product|program/.test(c)) ix.course = i;
        else if (/cohort|batch|session/.test(c)) ix.cohort = i;
      });
    }
    var body = hasHead ? table.slice(1) : table, offset = hasHead ? 2 : 1;
    function cell(r, i) { return i > -1 && r[i] != null ? r[i].trim() : ''; }
    return body.map(function (r, n) {
      var name = cell(r, ix.name) || (cell(r, ix.first) + ' ' + cell(r, ix.last)).trim();
      return { n: n + offset, name: name, email: cell(r, ix.email), courseText: cell(r, ix.course), cohortText: cell(r, ix.cohort), removed: false };
    });
  }

  /* ---------- checking rows ---------- */
  function norm(s) { return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim(); }
  function courseById(id) { return courses.filter(function (c) { return c.id === id; })[0] || null; }
  function findCourse(t) { var k = norm(t); return courses.filter(function (c) { return norm(c.id) === k || norm(c.short) === k || norm(c.title) === k; })[0] || null; }
  function latestOpen(c) { return c.cohorts.filter(function (h) { return h.status === 'open'; })[0] || c.cohorts[0]; }
  function findCohort(c, t) {
    var k = norm(t);
    return c.cohorts.filter(function (h) {
      var words = norm(h.label).split(' '), short = words[0] ? words[0].slice(0, 3) + ' ' + (words[1] || '') : '';
      return norm(h.label) === k || norm(h.id) === k || norm(short) === k || (words[0] ? norm(words[0].slice(0, 3) + (words[1] || '').slice(-2)) === k : false);
    })[0] || null;
  }
  function findStudent(email) { return M.STUDENTS.filter(function (s) { return s.email.toLowerCase() === email; })[0] || null; }
  function hasCourse(s, id) { return s.enr.some(function (e) { return e.c === id; }); }

  function resolve(r) {
    r.course = null; r.cohortId = null; r.err = '';
    var c = null, fromDefault = false;
    if (r.courseText) { c = findCourse(r.courseText); if (!c) { r.err = 'course'; r.note = 'No course called “' + r.courseText + '”'; return; } }
    else if (state.defCourse) { c = courseById(state.defCourse); fromDefault = true; }
    if (!c) return;
    var h = null;
    if (r.cohortText && c.cohorts.length > 1) { h = findCohort(c, r.cohortText); if (!h) { r.err = 'cohort'; r.course = c; r.note = c.short + ' has no cohort called “' + r.cohortText + '”'; return; } }
    else if (fromDefault && state.defCohort) h = c.cohorts.filter(function (x) { return x.id === state.defCohort; })[0];
    r.course = c; r.cohortId = (h || latestOpen(c)).id;
  }
  function validate() {
    var seen = {};
    state.rows.forEach(function (r) {
      r.note = ''; r.code = '';
      if (r.removed) { r.status = 'removed'; return; }
      var em = r.email.trim().toLowerCase();
      resolve(r);
      var courseErr = r.err, courseNote = r.note; r.note = '';
      if (!em) { r.status = 'bad'; r.code = 'email'; r.note = 'Email is missing'; return; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em)) { r.status = 'bad'; r.code = 'email'; r.note = 'Not a valid email address'; return; }
      if (seen[em]) { r.status = 'dup'; r.note = 'Same email as row ' + seen[em]; return; }
      seen[em] = r.n;
      if (!r.name.trim()) { r.status = 'bad'; r.code = 'name'; r.note = 'Name is missing'; return; }
      if (courseErr) { r.status = 'bad'; r.code = courseErr; r.note = courseNote; return; }
      var ex = findStudent(em);
      if (ex) { r.status = 'exists'; r.existing = ex; r.note = state.existing === 'add' && r.course ? (hasCourse(ex, r.course.id) ? 'Already has this course, skipped' : 'Course will be added to their account') : 'Will be skipped'; return; }
      r.status = 'ready';
    });
  }
  function counts() {
    var o = { all: 0, ready: 0, exists: 0, attention: 0, adds: 0, skipped: 0 };
    state.rows.forEach(function (r) {
      if (r.removed) return;
      o.all++;
      if (r.status === 'ready') o.ready++;
      else if (r.status === 'exists') { o.exists++; if (state.existing === 'add' && r.course && !hasCourse(r.existing, r.course.id)) o.adds++; else o.skipped++; }
      else { o.attention++; o.skipped++; }
    });
    return o;
  }

  /* ---------- download helpers ---------- */
  function download(name, text) {
    try {
      var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([text], { type: 'text/csv' })); a.download = name; document.body.appendChild(a); a.click(); a.remove();
    } catch (e) { U.toast('Your browser blocked the download', { icon: 'circle-alert' }); }
  }
  function csvCell(v) { v = String(v == null ? '' : v); return /[",\n]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v; }
  function skippedCsv() {
    return 'name,email,course,cohort,reason\n' + state.rows.filter(function (r) { return !r.removed && (r.status === 'bad' || r.status === 'dup' || (r.status === 'exists' && !(state.existing === 'add' && r.course && !hasCourse(r.existing, r.course.id)))); }).map(function (r) {
      return [r.name, r.email, r.courseText, r.cohortText, r.status === 'exists' ? 'Already a student' : r.note].map(csvCell).join(',');
    }).join('\n') + '\n';
  }

  /* ---------- screens ---------- */
  function steps() {
    var order = ['upload', 'review', 'done'], at = order.indexOf(state.step);
    return '<ol class="flow-steps" aria-label="Progress">' + [['Upload a file', 'upload'], ['Review rows', 'review'], ['Done', 'done']].map(function (s, i) {
      return '<li class="' + (i < at ? 'is-done' : i === at ? 'is-current' : '') + '"' + (i === at ? ' aria-current="step"' : '') + '><span class="flow-steps__n">' + (i < at ? U.i('check', 'lucide--sm') : i + 1) + '</span>' + s[0] + '</li>';
    }).join('') + '</ol>';
  }
  function shell(inner) {
    page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Import students</h1><p class="page-sub">Add many students at once from a spreadsheet. Every row is checked and shown to you before anything is created.</p></div></div>' + steps() + inner;
    U.icons();
  }

  function renderUpload(err) {
    shell('<div class="imp-upload"><div class="dropzone" id="drop" tabindex="0" role="button" aria-label="Choose a CSV file"><span class="dropzone__ico">' + U.i('file-spreadsheet', 'lucide--xl') + '</span><div><strong>Drop a CSV file here</strong><div class="muted" style="font-size:13px">or <u>choose a file</u> from your computer. Up to 5,000 rows.</div></div></div>' +
      '<input type="file" id="file" accept=".csv,.tsv,.txt,text/csv,text/plain" hidden>' +
      (err ? '<div class="callout callout--warn" id="upErr" role="alert" style="margin-bottom:var(--s-4)">' + U.i('triangle-alert') + '<div>' + err + '</div></div>' : '') +
      '<div class="row row--wrap row--tight" style="margin-bottom:var(--s-5)"><button type="button" class="btn" id="tpl">' + U.i('download') + 'Download template</button><button type="button" class="btn" id="sample">' + U.i('flask-conical') + 'Try with a sample file</button></div>' +
      '<details class="imp-paste"><summary>Paste rows from a spreadsheet instead</summary><div class="imp-paste__body"><label class="hint" for="paste">Copy cells in Excel or Google Sheets (with or without the heading row) and paste them here.</label><textarea class="textarea" id="paste" rows="6" placeholder="name&#9;email&#9;course&#9;cohort"></textarea><div><button type="button" class="btn" id="pasteGo">Check rows</button></div></div></details>' +
      '<section class="panel" style="margin-top:var(--s-6)" aria-labelledby="colH"><div class="panel__head"><h2 class="section-title" id="colH" style="font-size:var(--fs-4)">What the columns mean</h2></div><div class="table-wrap" style="border:0;border-radius:0"><table class="table"><thead><tr><th>Column</th><th>Needed</th><th>Example</th></tr></thead><tbody>' +
      '<tr><td><span class="mono">name</span></td><td>Yes</td><td class="muted">Amira Haddad <span style="color:var(--text-3)">(or separate first name and last name columns)</span></td></tr>' +
      '<tr><td><span class="mono">email</span></td><td>Yes</td><td class="muted">amira.haddad@example.com</td></tr>' +
      '<tr><td><span class="mono">course</span></td><td>No</td><td class="muted">Step 1 Crash Course <span style="color:var(--text-3)">(the course name)</span></td></tr>' +
      '<tr><td><span class="mono">cohort</span></td><td>No</td><td class="muted">December 2026 <span style="color:var(--text-3)">(blank means the latest open cohort)</span></td></tr></tbody></table></div></section></div>');
    var drop = document.getElementById('drop'), input = document.getElementById('file');
    drop.addEventListener('click', function () { input.click(); });
    drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
    drop.addEventListener('drop', function (e) { e.preventDefault(); if (e.dataTransfer.files && e.dataTransfer.files[0]) readFile(e.dataTransfer.files[0]); });
    input.addEventListener('change', function () { if (input.files[0]) readFile(input.files[0]); });
    document.getElementById('tpl').addEventListener('click', function () { download('student-import-template.csv', TEMPLATE); U.toast('Template downloaded', { icon: 'download' }); });
    document.getElementById('sample').addEventListener('click', function () { load(SAMPLE, 'sample-students.csv'); });
    document.getElementById('pasteGo').addEventListener('click', function () { var t = document.getElementById('paste').value; if (!t.trim()) { U.toast('Paste some rows first', { icon: 'info' }); return; } load(t, 'Pasted rows'); });
  }
  function readFile(f) {
    if (/\.xlsx?$/i.test(f.name)) { renderUpload('<strong>' + U.esc(f.name) + '</strong> is an Excel file. In Excel choose <b>File, Save As, CSV</b>, then upload that file. (Or copy the cells and use &ldquo;Paste rows&rdquo; below.)'); return; }
    var fr = new FileReader();
    fr.onload = function () { load(String(fr.result || ''), f.name); };
    fr.onerror = function () { renderUpload('That file could not be read. Try saving it as CSV again.'); };
    fr.readAsText(f);
  }
  function load(text, name) {
    var table = parseTable(text);
    if (!table.length) { renderUpload('That file has no rows in it.'); return; }
    var rows = toRows(table);
    if (!rows.length) { renderUpload('Only a heading row was found. Add at least one student under it.'); return; }
    if (!rows.some(function (r) { return r.email; }) ) { renderUpload('No email addresses were found. Make sure one column is called <b>email</b>.'); return; }
    if (rows.length > 5000) { renderUpload('That file has ' + rows.length.toLocaleString() + ' rows. The limit is 5,000 per import. Split it and import in parts.'); return; }
    state.rows = rows; state.file = name; state.step = 'review'; state.filter = 'all'; validate(); renderReview(); window.scrollTo(0, 0);
  }

  function courseOpts(sel, blank) { return '<option value="">' + blank + '</option>' + courses.map(function (c) { return '<option value="' + c.id + '"' + (c.id === sel ? ' selected' : '') + '>' + U.esc(c.short) + '</option>'; }).join(''); }
  function badge(r) {
    return { ready: '<span class="badge badge--ok">Ready</span>', exists: '<span class="badge">Already a student</span>', dup: '<span class="badge badge--warn">Duplicate</span>', bad: '<span class="badge badge--live">Needs fixing</span>' }[r.status] || '';
  }
  function rowHtml(r) {
    var who, where;
    if (r.status === 'bad' && r.code === 'name') who = '<input class="input input--sm" data-fix="name" data-n="' + r.n + '" aria-label="Name for row ' + r.n + '" placeholder="Full name" value="' + U.esc(r.name) + '" aria-invalid="true">' + '<div class="muted truncate" style="font-size:12.5px;margin-top:4px">' + U.esc(r.email) + '</div>';
    else if (r.status === 'bad' && r.code === 'email') who = '<div style="font-weight:550">' + (r.name ? U.esc(r.name) : '<span class="muted">No name</span>') + '</div><input class="input input--sm" data-fix="email" data-n="' + r.n + '" aria-label="Email for row ' + r.n + '" placeholder="name@example.com" value="' + U.esc(r.email) + '" aria-invalid="true" style="margin-top:4px">';
    else who = '<div style="font-weight:550">' + (r.name ? U.esc(r.name) : '<span class="muted">No name</span>') + '</div><div class="muted truncate" style="font-size:12.5px">' + U.esc(r.email) + '</div>';
    if (r.status === 'bad' && (r.code === 'course' || r.code === 'cohort')) {
      var c = r.course;
      where = '<select class="select input--sm" data-fix="course" data-n="' + r.n + '" aria-label="Course for row ' + r.n + '" aria-invalid="true">' + (c ? '' : '<option value="">Choose a course</option>') + courses.map(function (x) { return '<option value="' + x.id + '"' + (c && c.id === x.id ? ' selected' : '') + '>' + U.esc(x.short) + '</option>'; }).join('') + '<option value="-">No course</option></select>' +
        (c ? '<select class="select input--sm" data-fix="cohort" data-n="' + r.n + '" aria-label="Cohort for row ' + r.n + '" aria-invalid="true" style="margin-top:4px"><option value="">Choose a cohort</option>' + c.cohorts.map(function (h) { return '<option value="' + h.id + '">' + U.esc(h.label) + '</option>'; }).join('') + '</select>' : '');
    } else if (r.course) where = '<div style="font-size:13.5px;font-weight:500">' + U.esc(r.course.short) + '</div><div class="muted" style="font-size:12.5px">' + (r.course.cohorts.length > 1 ? U.esc(M.getCohort(r.course.id, r.cohortId).label) : U.esc(r.course.format)) + '</div>';
    else where = '<span class="muted">No course</span>';
    return '<tr class="' + (r.status === 'bad' ? 'is-problem' : '') + '" data-n="' + r.n + '"><td class="mono muted" style="width:46px">' + r.n + '</td><td>' + who + '</td><td>' + where + '</td><td>' + badge(r) + (r.note ? '<div class="muted" style="font-size:12.5px;margin-top:4px">' + U.esc(r.note) + '</div>' : '') + '</td>' +
      '<td style="width:44px"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-rm="' + r.n + '" aria-label="Remove row ' + r.n + '">' + U.i('x', 'lucide--sm') + '</button></td></tr>';
  }
  function visible() {
    return state.rows.filter(function (r) {
      if (r.removed) return false;
      return state.filter === 'all' || (state.filter === 'ready' && r.status === 'ready') || (state.filter === 'exists' && r.status === 'exists') || (state.filter === 'attention' && (r.status === 'bad' || r.status === 'dup'));
    });
  }

  function renderReview() {
    var c = counts(), def = courseById(state.defCourse);
    shell('<div class="imp-review"><div class="imp-main"><div class="row row--between row--wrap" style="margin-bottom:var(--s-3)"><div class="row row--tight">' + U.i('file-spreadsheet') + '<span style="font-weight:550">' + U.esc(state.file) + '</span><span class="muted" style="font-size:13px" id="rcount"></span></div><button type="button" class="btn btn--sm btn--ghost" id="again">' + U.i('rotate-ccw', 'lucide--sm') + 'Choose a different file</button></div>' +
      '<div class="row row--tight row--wrap" style="margin-bottom:var(--s-4)" id="chips"></div><div id="rows"></div></div>' +
      '<aside class="imp-side panel panel--pad" aria-label="Import options"><h2 class="section-title" style="font-size:var(--fs-4);margin-bottom:var(--s-4)">Options</h2>' +
      '<div class="field"><label for="defCourse">Course for rows that do not name one</label><select class="select" id="defCourse">' + courseOpts(state.defCourse, 'None: just create accounts') + '</select></div>' +
      '<div class="field" id="defCohortWrap" style="margin-top:var(--s-3)"' + (def && def.cohorts.length > 1 ? '' : ' hidden') + '><label for="defCohort">Starting cohort</label><select class="select" id="defCohort">' + (def ? def.cohorts.map(function (h) { return '<option value="' + h.id + '"' + (h.id === state.defCohort ? ' selected' : '') + '>' + U.esc(h.label) + '</option>'; }).join('') : '') + '</select><div class="hint">They can watch every cohort of the course anyway.</div></div>' +
      '<div class="field" style="margin-top:var(--s-5)"><span class="label">If the student already has an account</span><div class="seg" role="group" aria-label="Existing students"><button type="button" data-ex="skip" aria-pressed="' + (state.existing === 'skip') + '">Skip them</button><button type="button" data-ex="add" aria-pressed="' + (state.existing === 'add') + '">Add the course</button></div><div class="hint" id="exHint"></div></div>' +
      '<div class="field" style="margin-top:var(--s-5)"><label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="invite"' + (state.invite ? ' checked' : '') + ' style="margin-top:2px"><span><span style="font-weight:550;font-size:var(--fs-3)">Send invitation emails</span><span class="hint" style="display:block">New students get a link to set a password. They show as Invited until they sign in.</span></span></label></div>' +
      '<div class="imp-sum" id="sum" aria-live="polite"></div></aside></div>' +
      '<div class="savebar" id="bar" role="region" aria-label="Import"><span class="savebar__n" id="barN"></span><span class="grow"></span><button type="button" class="btn btn--ghost" id="back">Cancel</button><button type="button" class="btn btn--primary" id="go">Import</button></div>');
    document.getElementById('again').addEventListener('click', function () { state.step = 'upload'; state.rows = []; renderUpload(); });
    document.getElementById('back').addEventListener('click', function () { state.step = 'upload'; state.rows = []; renderUpload(); });
    document.getElementById('defCourse').addEventListener('change', function (e) {
      state.defCourse = e.target.value; var d = courseById(state.defCourse); state.defCohort = d ? latestOpen(d).id : '';
      validate(); renderReview();
    });
    var dc = document.getElementById('defCohort'); if (dc) dc.addEventListener('change', function (e) { state.defCohort = e.target.value; validate(); paint(); });
    U.$$('[data-ex]').forEach(function (b) { b.addEventListener('click', function () { state.existing = b.dataset.ex; U.$$('[data-ex]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); validate(); paint(); }); });
    document.getElementById('invite').addEventListener('change', function (e) { state.invite = e.target.checked; paint(); });
    document.getElementById('go').addEventListener('click', function (e) { doImport(e.currentTarget); });
    paint();
  }

  // Repaints the parts that change as rows are fixed, removed or filtered.
  function paint() {
    var c = counts(), host = document.getElementById('rows'); if (!host) return;
    document.getElementById('rcount').textContent = c.all + ' row' + (c.all === 1 ? '' : 's');
    document.getElementById('chips').innerHTML = [['all', 'All', c.all], ['ready', 'Ready', c.ready], ['exists', 'Already students', c.exists], ['attention', 'Need attention', c.attention]].map(function (x) {
      return '<button type="button" class="chip" data-f="' + x[0] + '" aria-pressed="' + (state.filter === x[0]) + '">' + x[1] + ' <span class="n">' + x[2] + '</span></button>';
    }).join('');
    var list = visible();
    host.innerHTML = list.length ? '<div class="table-wrap"><table class="table imp-table"><thead><tr><th>#</th><th>Student</th><th>Course</th><th>Result</th><th><span class="sr-only">Remove</span></th></tr></thead><tbody>' + list.map(rowHtml).join('') + '</tbody></table></div>'
      : '<div class="empty">' + U.i('circle-check') + '<h3>' + (state.filter === 'attention' ? 'Nothing needs attention' : 'No rows here') + '</h3><p>' + (state.filter === 'attention' ? 'Every row is either ready or already a student.' : 'Try a different filter.') + '</p><button type="button" class="btn" data-f="all">Show all rows</button></div>';
    U.$$('#chips [data-f], #rows [data-f]').forEach(function (b) { b.addEventListener('click', function () { state.filter = b.dataset.f; paint(); }); });
    U.$$('[data-rm]', host).forEach(function (b) { b.addEventListener('click', function () { var r = rowByN(+b.dataset.rm); r.removed = true; validate(); paint(); U.toast('Row ' + r.n + ' removed', { icon: 'trash-2', action: { label: 'Undo', fn: function () { r.removed = false; validate(); paint(); } } }); }); });
    U.$$('[data-fix]', host).forEach(function (el) { el.addEventListener('change', function () { fix(el); }); });
    var ex = document.getElementById('exHint');
    ex.textContent = state.existing === 'add' ? 'The course is added to their account. Their progress and other courses are not touched.' : 'They are left exactly as they are.';
    document.getElementById('sum').innerHTML = '<div class="imp-sum__row">' + U.i('user-plus', 'lucide--sm') + '<span><b>' + c.ready + '</b> new student' + (c.ready === 1 ? '' : 's') + ' will be created</span></div>' +
      (state.existing === 'add' ? '<div class="imp-sum__row">' + U.i('book-plus', 'lucide--sm') + '<span><b>' + c.adds + '</b> existing student' + (c.adds === 1 ? '' : 's') + ' will get a course</span></div>' : '') +
      '<div class="imp-sum__row imp-sum__row--muted">' + U.i('skip-forward', 'lucide--sm') + '<span><b>' + c.skipped + '</b> row' + (c.skipped === 1 ? '' : 's') + ' will be skipped</span></div>';
    var total = c.ready + c.adds, go = document.getElementById('go');
    document.getElementById('barN').textContent = total ? total + ' ready to import' + (c.attention ? ' · ' + c.attention + ' left out' : '') : (c.attention ? c.attention + ' row' + (c.attention === 1 ? '' : 's') + ' need attention' : 'Nothing to import');
    go.disabled = !total; go.textContent = c.ready ? 'Import ' + c.ready + ' student' + (c.ready === 1 ? '' : 's') + (c.adds ? ' and update ' + c.adds : '') : (c.adds ? 'Add course to ' + c.adds : 'Import');
    U.icons();
  }
  function rowByN(n) { return state.rows.filter(function (r) { return r.n === n; })[0]; }
  function fix(el) {
    var r = rowByN(+el.dataset.n), k = el.dataset.fix, v = el.value.trim();
    if (k === 'name') r.name = v;
    else if (k === 'email') r.email = v;
    else if (k === 'course') { if (v === '-') { r.courseText = ''; r.cohortText = ''; } else { var c = courseById(v); r.courseText = c ? c.short : ''; r.cohortText = ''; if (c && c.cohorts.length > 1) { r.cohortText = latestOpen(c).label; } } }
    else if (k === 'cohort') { var cc = findCourse(r.courseText), h = cc ? cc.cohorts.filter(function (x) { return x.id === v; })[0] : null; if (h) r.cohortText = h.label; }
    validate(); paint();
  }

  /* ---------- import ---------- */
  function doImport(btn) {
    btn.classList.add('is-loading');
    setTimeout(function () {
      var imp = U.store.get('imported', []), asg = U.store.get('assigns', []), created = [], added = [], seq = imp.length + 1;
      state.rows.forEach(function (r) {
        if (r.removed) return;
        if (r.status === 'ready') {
          var s = { id: 'stu-i' + String(seq++).padStart(3, '0'), name: r.name.trim(), email: r.email.trim(), last: state.invite ? 'Invitation sent' : 'Not invited yet', status: 'invited', joined: M.TODAY, enr: r.course ? [{ c: r.course.id, h: r.cohortId, pct: 0 }] : [] };
          created.push(s);
        } else if (r.status === 'exists' && state.existing === 'add' && r.course && !hasCourse(r.existing, r.course.id)) added.push({ sid: r.existing.id, c: r.course.id, h: r.cohortId });
      });
      created.forEach(function (s) { M.STUDENTS.push(s); });
      added.forEach(function (a) { M.STUDENTS.filter(function (s) { return s.id === a.sid; })[0].enr.push({ c: a.c, h: a.h, pct: 0 }); });
      U.store.set('imported', imp.concat(created)); U.store.set('assigns', asg.concat(added));
      state.result = { created: created, added: added, skipped: counts().skipped, invited: state.invite };
      state.step = 'done'; renderDone(); window.scrollTo(0, 0);
    }, 900);
  }
  function undoImport() {
    var r = state.result; if (!r) return;
    var ids = r.created.map(function (s) { return s.id; });
    U.store.set('imported', U.store.get('imported', []).filter(function (s) { return ids.indexOf(s.id) < 0; }));
    U.store.set('assigns', U.store.get('assigns', []).filter(function (a) { return !r.added.some(function (x) { return x.sid === a.sid && x.c === a.c; }); }));
    for (var i = M.STUDENTS.length - 1; i >= 0; i--) if (ids.indexOf(M.STUDENTS[i].id) > -1) M.STUDENTS.splice(i, 1);
    r.added.forEach(function (a) { var s = M.STUDENTS.filter(function (x) { return x.id === a.sid; })[0]; if (s) s.enr = s.enr.filter(function (e) { return e.c !== a.c; }); });
    state.result = null; state.step = 'review'; validate(); renderReview();
  }
  function renderDone() {
    var r = state.result, n = r.created.length, a = r.added.length;
    shell('<div class="imp-done panel panel--pad"><span class="imp-done__ico">' + U.i('circle-check', 'lucide--xl') + '</span><h2 class="section-title" style="font-size:var(--fs-6)">' + n + ' student' + (n === 1 ? '' : 's') + ' imported</h2>' +
      '<ul class="imp-done__list">' + (n ? '<li>' + U.i('user-plus', 'lucide--sm') + '<b>' + n + '</b> new account' + (n === 1 ? '' : 's') + ' created' + (r.invited ? ', invitation emails queued' : ', no emails sent') + '</li>' : '') +
      (a ? '<li>' + U.i('book-plus', 'lucide--sm') + '<b>' + a + '</b> existing student' + (a === 1 ? '' : 's') + ' got a new course</li>' : '') +
      (r.skipped ? '<li class="muted">' + U.i('skip-forward', 'lucide--sm') + '<b>' + r.skipped + '</b> row' + (r.skipped === 1 ? '' : 's') + ' skipped</li>' : '') + '</ul>' +
      '<div class="row row--wrap row--tight" style="justify-content:center;margin-top:var(--s-5)"><a class="btn btn--primary" href="students.php' + (n ? '?f=invited' : '') + '">' + U.i('users') + 'View students</a>' + (r.skipped ? '<button type="button" class="btn" id="skipDl">' + U.i('download') + 'Download skipped rows</button>' : '') + '<button type="button" class="btn" id="another">Import another file</button></div>' +
      '<div style="margin-top:var(--s-5)"><button type="button" class="btn btn--sm btn--ghost" id="undo">' + U.i('undo-2', 'lucide--sm') + 'Undo this import</button></div></div>');
    var d = document.getElementById('skipDl'); if (d) d.addEventListener('click', function () { download('skipped-rows.csv', skippedCsv()); U.toast('Skipped rows downloaded with the reason for each', { icon: 'download' }); });
    document.getElementById('another').addEventListener('click', function () { state.step = 'upload'; state.rows = []; state.result = null; renderUpload(); });
    document.getElementById('undo').addEventListener('click', function () { undoImport(); U.toast('Import undone. Nobody was emailed.', { icon: 'undo-2' }); });
    U.toast(n + ' student' + (n === 1 ? '' : 's') + ' imported', { icon: 'check-circle-2', action: { label: 'Undo', fn: undoImport } });
  }

  renderUpload();
})();
