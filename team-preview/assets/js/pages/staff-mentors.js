/* Staff: mentors. The people who teach, listed like students. A course can have several mentors and a mentor can teach
   several courses; each cohort is led by one of the course's mentors. Side panel to view, edit and assign courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW, T = MENT;
  U.shell({ role: 'staff', active: 'mentors', crumbs: [['Mentors']] });
  var st = { q: '', status: 'all', course: 'all' };
  var openId = null, draft = null, orig = null, isNew = false, dirty = false, confirm = null, discardAsk = false, lastFocus = null, seq = 0;
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  function courses() { return M.allCourses(); }
  function cname(c) { return (c.short || c.title) + (c.draft ? ' (draft)' : ''); }
  function byId(id) { return M.getMentor(id); }
  function topicsOf(t) { return String(t || '').split(',').map(function (x) { return x.trim(); }).filter(Boolean); }

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Mentors</h1><p class="page-sub" id="sub"></p></div><div class="row row--tight"><a class="btn" href="sessions.php">' + U.i('calendar-clock') + '1:1 sessions</a><button type="button" class="btn btn--primary" id="addM">' + U.i('user-round-plus') + 'Add mentor</button></div></div>' +
    '<div class="files-bar" id="bar"></div><div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div>' +
    '<div class="split" id="split"><div id="tbl" class="split__main"></div><aside class="drawer drawer--form" id="drawer" hidden aria-label="Mentor details"></aside></div>';

  /* ---------- saving (browser only) ---------- */
  function persist(m, patch) {
    if (m.created) { var made = U.store.get('mentors', []); made.forEach(function (r) { if (r.id === m.id) Object.keys(patch).forEach(function (k) { r[k] = patch[k]; }); }); U.store.set('mentors', made); }
    else { var e = U.store.get('mentorEdits', {}); e[m.id] = e[m.id] || {}; Object.keys(patch).forEach(function (k) { e[m.id][k] = patch[k]; }); U.store.set('mentorEdits', e); }
  }
  function assign(mentorId, courseIds) {            // set exactly these courses for the mentor, leaving every other mentor of those courses alone
    courses().forEach(function (c) {
      var ids = M.courseMentorIds(c.id), has = ids.indexOf(mentorId) > -1, want = courseIds.indexOf(c.id) > -1;
      if (want && !has) M.setCourseMentors(c.id, ids.concat([mentorId])); else if (!want && has) M.setCourseMentors(c.id, ids.filter(function (x) { return x !== mentorId; }));
    });
  }

  /* ---------- the list ---------- */
  function filtered() {
    var q = st.q.trim().toLowerCase();
    return M.MENTORS.filter(function (m) {
      return (st.status === 'all' || m.status === st.status) && (!q || (m.name + ' ' + m.email + ' ' + m.topics.join(' ') + ' ' + m.title).toLowerCase().indexOf(q) > -1) &&
        (st.course === 'all' || M.courseMentorIds(st.course).indexOf(m.id) > -1);
    });
  }
  function renderBar() {
    var had = document.activeElement && document.activeElement.id === 'q';
    document.getElementById('bar').innerHTML = '<div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by name, email or topic" aria-label="Search mentors" value="' + U.esc(st.q) + '"></div>' +
      '<select class="select" id="course" aria-label="Course" style="width:auto;min-width:200px"><option value="all">All courses</option>' + courses().map(function (c) { return '<option value="' + c.id + '"' + (st.course === c.id ? ' selected' : '') + '>' + U.esc(cname(c)) + '</option>'; }).join('') + '</select>';
    var counts = { all: M.MENTORS.length, active: 0, inactive: 0 }; M.MENTORS.forEach(function (m) { counts[m.status]++; });
    document.getElementById('chips').innerHTML = [['all', 'All'], ['active', 'Active'], ['inactive', 'Inactive']].filter(function (x) { return x[0] === 'all' || counts[x[0]] || st.status === x[0]; }).map(function (x) { return '<button type="button" class="chip" data-s="' + x[0] + '" aria-pressed="' + (st.status === x[0]) + '">' + x[1] + ' <span class="n">' + counts[x[0]] + '</span></button>'; }).join('');
    document.getElementById('sub').textContent = plural(M.MENTORS.length, 'mentor') + '. A course can have several mentors, and a mentor can teach several courses.';
    if (had) { var q = document.getElementById('q'); q.focus(); q.setSelectionRange(q.value.length, q.value.length); }
  }
  function o2oText(m) {
    var o = T.offer(m.id); if (m.status !== 'active' || !o.on || !o.types.length) return '<span class="muted">Off</span>';
    var f = o.types.filter(function (t) { return t.price === 0; }).length, p = o.types.length - f;
    return (f && p ? 'Free and paid' : f ? 'Free' : 'Paid') + '<div class="muted" style="font-size:12.5px">' + plural(o.types.length, 'session type') + '</div>';
  }
  function row(m) {
    var s = M.mentorStats(m), names = s.courses.map(function (id) { var c = courses().filter(function (x) { return x.id === id; })[0]; return c ? cname(c) : id; });
    return '<tr tabindex="0" data-id="' + m.id + '" class="' + (openId === m.id ? 'is-selected' : '') + '"><td><div class="row"><span class="avatar avatar--sm">' + U.esc(U.initials(m.name)) + '</span><div style="min-width:0"><div style="font-weight:550">' + U.esc(m.name) + '</div><div class="muted truncate" style="font-size:12.5px">' + U.esc(m.email) + '</div></div></div></td>' +
      '<td data-label="Role">' + U.esc(m.title) + '</td>' +
      '<td data-label="Topics" class="col-lo"><span class="row row--tight row--wrap" style="justify-content:inherit">' + m.topics.slice(0, 2).map(function (t) { return '<span class="badge badge--outline">' + U.esc(t) + '</span>'; }).join('') + (m.topics.length > 2 ? '<span class="muted" style="font-size:12.5px">+' + (m.topics.length - 2) + '</span>' : '') + '</span></td>' +
      '<td data-label="Courses">' + (names.length ? '<div style="text-align:inherit"><div>' + plural(names.length, 'course') + '</div><div class="muted" style="font-size:12.5px;max-width:260px">' + U.esc(names.slice(0, 2).join(', ')) + (names.length > 2 ? ' +' + (names.length - 2) : '') + '</div></div>' : '<span class="muted">Not assigned yet</span>') + '</td>' +
      '<td data-label="1:1 sessions" class="col-lo">' + o2oText(m) + '</td>' +
      '<td data-label="Students" class="num col-lo">' + (s.students ? s.students.toLocaleString('en-US') : '<span class="muted">0</span>') + '</td>' +
      '<td data-label="Status">' + (m.status === 'active' ? '<span class="badge badge--ok">Active</span>' : '<span class="badge">Inactive</span>') + '</td></tr>';
  }
  function renderTable() {
    var list = filtered(), host = document.getElementById('tbl');
    if (!M.MENTORS.length) { host.innerHTML = '<div class="empty">' + U.i('user-round-check') + '<h3>No mentors yet</h3><p>Add the people who teach, then put them on courses.</p><button type="button" class="btn btn--primary" data-add>Add the first mentor</button></div>'; U.icons(); return; }
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('search-x') + '<h3>No mentors match</h3><p>Try a different name or clear a filter.</p><button type="button" class="btn" id="clr">Clear filters</button></div>'; U.icons(); return; }
    host.innerHTML = '<div class="table-wrap"><table class="table pr-stack"><thead><tr><th>Mentor</th><th>Role</th><th class="col-lo">Topics</th><th>Courses</th><th class="col-lo">1:1 sessions</th><th class="num col-lo">Students</th><th>Status</th></tr></thead><tbody>' + list.map(row).join('') + '</tbody></table></div>'; U.icons();
  }
  function renderAll() { renderBar(); renderTable(); }

  /* ---------- the side panel ---------- */
  function blank() { return { id: null, name: '', title: 'Instructor', email: '', bio: '', topics: '', active: true, courses: [], o2o: T.blankOffer() }; }
  function toDraft(m) { return { id: m.id, name: m.name, title: m.title, email: m.email, bio: m.bio, topics: m.topics.join(', '), active: m.status === 'active', courses: M.mentorStats(m).courses.slice(), o2o: T.offer(m.id) }; }
  function openPanel(id) {
    var d = document.getElementById('drawer'); lastFocus = document.activeElement; confirm = null; discardAsk = false; dirty = false;
    if (id) { var m = byId(id); if (!m) return; openId = id; isNew = false; draft = toDraft(m); }
    else { openId = null; isNew = true; draft = blank(); }
    orig = JSON.parse(JSON.stringify(draft));
    d.hidden = false; document.getElementById('split').classList.add('has-drawer'); renderAll(); paintPanel(); d.scrollTop = 0;
    var u = new URL(location.href); if (openId) u.searchParams.set('open', openId); else u.searchParams.delete('open'); history.replaceState(null, '', u);
    var f = document.getElementById(isNew ? 'm-name' : 'drawerH'); if (f) f.focus({ preventScroll: true });
  }
  function closePanel(force) {
    if (dirty && !force) { discardAsk = true; paintFoot(); var k = document.getElementById('keep'); if (k) k.focus(); return; }
    var d = document.getElementById('drawer'); d.hidden = true; document.getElementById('split').classList.remove('has-drawer'); openId = null; draft = null; confirm = null; discardAsk = false; dirty = false;
    var u = new URL(location.href); u.searchParams.delete('open'); history.replaceState(null, '', u); renderTable();
    if (lastFocus && document.body.contains(lastFocus)) lastFocus.focus(); else { var nb = document.getElementById('addM'); if (nb) nb.focus(); }
  }
  function err(id) { return '<div class="nc-err" id="e-' + id + '" aria-live="polite"></div>'; }

  function paintPanel() {
    var d = document.getElementById('drawer'), m = isNew ? null : byId(openId), s = m ? M.mentorStats(m) : null, led = s ? s.cohorts : 0;
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg">' + U.esc(U.initials(draft.name || 'New')) + '</span><div class="grow" style="min-width:0"><h2 id="drawerH" tabindex="-1" style="font-size:var(--fs-4);font-weight:600">' + U.esc(isNew ? 'New mentor' : m.name) + '</h2><div class="muted" style="font-size:13px">' + U.esc(isNew ? 'Add someone who teaches' : m.title + ' · joined ' + U.fmt.date(m.joined)) + '</div></div>' + (isNew ? '' : (m.status === 'active' ? '<span class="badge badge--ok">Active</span>' : '<span class="badge">Inactive</span>')) + '<button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeP" aria-label="Close">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body">' +
      (s ? '<div class="pf-stats" aria-label="Summary"><div><b>' + s.courses.length + '</b><span>' + (s.courses.length === 1 ? 'course' : 'courses') + '</span></div><div><b>' + s.cohorts + '</b><span>' + (s.cohorts === 1 ? 'cohort led' : 'cohorts led') + '</span></div><div><b>' + s.students.toLocaleString('en-US') + '</b><span>students</span></div></div>' + (m.last ? '<div class="muted" style="font-size:12.5px;margin:8px 0 var(--s-4)">Last live session ' + U.esc(U.fmt.date(m.last)) + '</div>' : '<div style="margin-bottom:var(--s-4)"></div>') : '') +
      '<div class="stack pf" style="gap:var(--s-5)">' +
      '<div class="field"><label for="m-name">Name</label><input class="input" id="m-name" maxlength="60" autocomplete="off" value="' + U.esc(draft.name) + '" placeholder="For example: Dr. Jordan Lee" aria-describedby="e-name"' + (led ? ' disabled' : '') + '>' + err('name') + (led ? '<div class="hint">The name is locked while they lead ' + plural(led, 'cohort') + ', because each cohort is led by name.</div>' : '') + '</div>' +
      '<div class="field"><label for="m-title">Role</label><select class="select" id="m-title">' + M.MENTOR_TITLES.map(function (t) { return '<option' + (t === draft.title ? ' selected' : '') + '>' + U.esc(t) + '</option>'; }).join('') + '</select></div>' +
      '<div class="field"><label for="m-email">Email</label><input class="input" id="m-email" type="email" inputmode="email" autocomplete="off" value="' + U.esc(draft.email) + '" placeholder="name@example.com" aria-describedby="e-email">' + err('email') + '</div>' +
      '<div class="field"><label for="m-bio">Short bio <span class="muted" style="font-weight:400">(optional)</span></label><textarea class="textarea" id="m-bio" rows="3" maxlength="280" placeholder="One or two sentences students will read on the course page" style="min-height:84px">' + U.esc(draft.bio) + '</textarea><div class="row row--between hint"><span>Shown on the About tab of each course they teach.</span><span class="mono" id="bioN">' + draft.bio.length + '/280</span></div></div>' +
      '<div class="field"><label for="m-topics">Topics <span class="muted" style="font-weight:400">(optional)</span></label><input class="input" id="m-topics" maxlength="120" autocomplete="off" value="' + U.esc(draft.topics) + '" placeholder="Cardiology, Step 1, Biostatistics"><div class="hint">Separate with commas.</div></div>' +
      '<label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="m-active" style="margin-top:2px"' + (draft.active ? ' checked' : '') + '><span><span style="font-weight:550;font-size:var(--fs-3)">Available to assign</span><span class="hint" style="display:block">Inactive mentors stay on the courses they already teach but cannot be added to new ones.</span></span></label>' +
      '<div class="field" id="o2o"></div>' +
      '<div class="field"><span class="label" id="mcL">Teaches <span class="muted" style="font-weight:400" id="mcN"></span></span><div class="nc-prev" role="group" aria-labelledby="mcL" id="mcList"></div><div class="hint">A course can have several mentors. Courses where they lead a cohort, or are the only mentor, cannot be removed here.</div></div>' +
      '</div>' + (isNew ? '' : '<div id="manage" class="pf-manage"></div>') + '</div><div class="drawer__foot" id="pfFoot"></div>';
    U.icons(); paintO2o(); paintCourses(); paintFoot(); if (!isNew) paintManage();
  }
  /* ---------- 1:1 sessions: what students can book with this mentor ---------- */
  var TIMES = []; (function () { for (var m = 6 * 60; m <= 22 * 60; m += 30) TIMES.push(T.hm(m)); })();
  function opts(list, cur, fmt) { return list.map(function (v) { return '<option value="' + v + '"' + (String(v) === String(cur) ? ' selected' : '') + '>' + fmt(v) + '</option>'; }).join(''); }
  function paintO2o(focus) {
    var host = document.getElementById('o2o'); if (!host) return; var o = draft.o2o, off = !draft.active;
    var h = '<span class="label">1:1 sessions</span><label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="o-on" data-o="on" style="margin-top:2px"' + (o.on && !off ? ' checked' : '') + (off ? ' disabled' : '') + '><span><span style="font-weight:550;font-size:var(--fs-3)">Offer 1:1 sessions</span><span class="hint" style="display:block">' + (off ? 'Inactive mentors do not appear in 1:1 mentoring.' : 'Students book a private meeting with this mentor from 1:1 mentoring. Each session type can be free or paid.') + '</span></span></label>';
    if (o.on && !off) {
      h += '<div class="o2"><div class="eyebrow">Session types</div><ul class="o2-types">' + o.types.map(function (t, i) {
        return '<li class="o2-type"><div><label class="sr-only" for="m-ot-' + i + '">Session name</label><input class="input" id="m-ot-' + i + '" data-o="name" data-i="' + i + '" maxlength="60" placeholder="For example: Mock interview" value="' + U.esc(t.name) + '" aria-describedby="e-ot-' + i + '"><div class="nc-err" id="e-ot-' + i + '" aria-live="polite"></div></div>' +
          '<div class="o2-type__row"><label class="sr-only" for="o-m-' + i + '">Length</label><select class="select" id="o-m-' + i + '" data-o="mins" data-i="' + i + '">' + opts(T.LENGTHS, t.mins, function (v) { return v + ' min'; }) + '</select>' +
          '<span class="o2-price"><span aria-hidden="true">$</span><label class="sr-only" for="m-op-' + i + '">Price in dollars</label><input class="input" id="m-op-' + i + '" type="number" min="0" max="1000" step="1" inputmode="numeric" data-o="price" data-i="' + i + '" value="' + (t.price === '' ? '' : t.price) + '"' + (t.price === 0 ? ' disabled' : '') + ' aria-describedby="e-op-' + i + '"></span>' +
          '<label class="row row--tight o2-free"><input type="checkbox" id="o-f-' + i + '" data-o="free" data-i="' + i + '"' + (t.price === 0 ? ' checked' : '') + '>Free</label>' +
          '<button type="button" class="btn btn--sm btn--icon btn--ghost" data-o-del="' + i + '" aria-label="Remove ' + U.esc(t.name || 'this session type') + '">' + U.i('trash-2', 'lucide--sm') + '</button></div><div class="nc-err" id="e-op-' + i + '" aria-live="polite"></div>' +
          '<label class="sr-only" for="o-b-' + i + '">What students get</label><input class="input" id="o-b-' + i + '" data-o="blurb" data-i="' + i + '" maxlength="140" placeholder="One line on what the session covers (optional)" value="' + U.esc(t.blurb || '') + '"></li>';
      }).join('') + '</ul><div class="nc-err" id="e-ot" aria-live="polite"></div>' + (o.types.length < 4 ? '<button type="button" class="btn btn--sm" id="m-ot" data-o-add>' + U.i('plus', 'lucide--sm') + 'Add a session type</button>' : '<div class="hint">Up to four session types.</div>') +
        '<div class="eyebrow" style="margin-top:var(--s-4)">Weekly hours (Eastern Time)</div><div class="o2-hours" id="m-oh" tabindex="-1">' + T.DAYS.map(function (d) {
          var x = o.hours[d[0]]; return '<div class="o2-day"><label class="row row--tight"><input type="checkbox" id="o-d-' + d[0] + '" data-o="day" data-d="' + d[0] + '"' + (x.on ? ' checked' : '') + '><span>' + d[1] + '</span></label>' +
            (x.on ? '<span class="o2-day__t"><label class="sr-only" for="o-fr-' + d[0] + '">' + d[1] + ' from</label><select class="select" id="o-fr-' + d[0] + '" data-o="from" data-d="' + d[0] + '">' + opts(TIMES, x.from, T.clock) + '</select><span class="muted">to</span><label class="sr-only" for="o-to-' + d[0] + '">' + d[1] + ' until</label><select class="select" id="o-to-' + d[0] + '" data-o="to" data-d="' + d[0] + '">' + opts(TIMES, x.to, T.clock) + '</select></span>' : '<span class="muted o2-day__t">Not available</span>') + '</div>';
        }).join('') + '</div><div class="nc-err" id="e-oh" aria-live="polite"></div>' +
        '<div class="field" style="margin-top:var(--s-3);max-width:360px"><label for="o-notice">Notice needed</label><select class="select" id="o-notice" data-o="notice">' + opts(T.NOTICE, o.notice, function (v) { return v + ' hours before the start'; }) + '</select><div class="hint">Students can book up to ' + T.AHEAD / 7 + ' weeks ahead. Slots follow the session length: a 45 minute session opens at 5:00, 5:45, 6:30.</div></div></div>';
    }
    host.innerHTML = h; U.icons(); if (focus) { var f = document.getElementById(focus); if (f) f.focus(); }
  }
  function o2oSet(t) {
    var o = draft.o2o, k = t.dataset.o, i = +t.dataset.i, ty = o.types[i];
    if (k === 'on') { o.on = t.checked; if (o.on && !o.types.length) o.types.push({ id: 'x' + Date.now().toString(36), name: '', mins: 30, price: 0, blurb: '' }); paintO2o('o-on'); }
    else if (k === 'name') { ty.name = t.value; var e = document.getElementById('e-ot-' + i); if (e) e.textContent = ''; }
    else if (k === 'blurb') ty.blurb = t.value;
    else if (k === 'mins') ty.mins = +t.value;
    else if (k === 'price') { ty.price = t.value === '' ? '' : Math.max(0, Math.round(+t.value)); var ep = document.getElementById('e-op-' + i); if (ep) ep.textContent = ''; }
    else if (k === 'free') { ty.price = t.checked ? 0 : 50; paintO2o('o-f-' + i); }
    else if (k === 'day') { o.hours[t.dataset.d].on = t.checked; paintO2o('o-d-' + t.dataset.d); }
    else if (k === 'from' || k === 'to') o.hours[t.dataset.d][k] = t.value;
    else if (k === 'notice') o.notice = +t.value;
  }
  function paintCourses() {
    var host = document.getElementById('mcList'); if (!host) return; var m = isNew ? null : byId(openId), s = m ? M.mentorStats(m) : { ledBy: {} };
    host.innerHTML = courses().map(function (c) {
      var on = draft.courses.indexOf(c.id) > -1, ids = M.courseMentorIds(c.id), ledN = s.ledBy[c.id] || 0, saved = m && orig.courses.indexOf(c.id) > -1;
      var only = saved && on && ids.length === 1 && ids[0] === openId, lock = saved && on && (ledN > 0 || only), hide = !draft.active && !on;
      var note = ledN ? 'Leads ' + plural(ledN, 'cohort') : only ? 'Only mentor' : on ? (ids.length > 1 || !saved ? 'With ' + plural(Math.max(0, ids.length - (saved ? 1 : 0)), 'other mentor') : '') : 'Has ' + plural(ids.length, 'mentor');
      return '<label class="check"' + (hide ? ' style="opacity:.55"' : '') + '><input type="checkbox" data-course="' + c.id + '"' + (on ? ' checked' : '') + (lock || hide ? ' disabled' : '') + '><span>' + U.esc(cname(c)) + ' <span class="muted" style="font-size:12.5px">' + U.esc(note) + '</span></span></label>';
    }).join('');
    var n = document.getElementById('mcN'); if (n) n.textContent = draft.courses.length ? '(' + plural(draft.courses.length, 'course') + ')' : '(none yet)';
  }
  function paintFoot() {
    var f = document.getElementById('pfFoot'); if (!f) return;
    if (discardAsk) { f.innerHTML = '<span style="font-size:var(--fs-3)">Discard your changes?</span><span class="grow"></span><button type="button" class="btn btn--ghost" id="keep">Keep editing</button><button type="button" class="btn btn--danger" id="discard">Discard</button>'; return; }
    f.innerHTML = '<button type="button" class="btn btn--ghost" id="cancelP">Cancel</button><span class="grow"></span><button type="button" class="btn btn--primary" id="saveP">' + (isNew ? 'Add mentor' : 'Save changes') + '</button>';
  }
  function paintManage() {
    var host = document.getElementById('manage'); if (!host) return; var m = byId(openId), s = M.mentorStats(m), free = s.courses.length === 0;
    var h = '<div class="eyebrow">Manage</div>';
    if (confirm === 'del') h += '<div class="enr"><div style="font-size:var(--fs-3);margin-bottom:10px"><b>Remove ' + U.esc(m.name) + '?</b> They teach nothing, so nothing changes for students. This cannot be undone.</div><div class="row row--tight"><button type="button" class="btn btn--danger" id="delYes">Remove</button><button type="button" class="btn btn--ghost" id="delNo">Cancel</button></div></div>';
    else h += free ? '<div class="row row--wrap row--tight"><button type="button" class="btn btn--sm btn--danger" id="delP">' + U.i('trash-2', 'lucide--sm') + 'Remove mentor</button></div>' : '<div class="hint">They teach ' + plural(s.courses.length, 'course') + ', so they cannot be removed. Take them off those courses first, or switch them to inactive.</div>';
    host.innerHTML = h; U.icons();
  }

  /* ---------- checks and saving ---------- */
  function validate() {
    var e = {}, n = draft.name.trim(), em = draft.email.trim().toLowerCase();
    if (n.length < 3) e.name = n ? 'Use at least 3 characters.' : 'Enter a name.';
    else if (M.MENTORS.some(function (x) { return x.id !== draft.id && x.name.toLowerCase() === n.toLowerCase(); })) e.name = 'There is already a mentor called “' + n + '”.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em)) e.email = em ? 'Not a valid email address.' : 'Enter an email address.';
    else if (M.MENTORS.some(function (x) { return x.id !== draft.id && x.email.toLowerCase() === em; })) e.email = 'That email belongs to another mentor.';
    var o = draft.o2o;
    if (o.on && draft.active) {
      if (!o.types.length) e.ot = 'Add at least one session type, or switch 1:1 sessions off.';
      var seen = {}; o.types.forEach(function (t, i) {
        var nm = String(t.name || '').trim();
        if (nm.length < 3) e['ot-' + i] = nm ? 'Use at least 3 characters.' : 'Name this session.'; else if (seen[nm.toLowerCase()]) e['ot-' + i] = 'Two session types share this name.'; seen[nm.toLowerCase()] = 1;
        if (t.price === '' || isNaN(t.price) || t.price < 0 || t.price > 1000) e['op-' + i] = 'Enter a price from $0 to $1,000, or tick Free.';
      });
      var days = T.DAYS.filter(function (d) { return o.hours[d[0]].on; });
      if (!days.length) e.oh = 'Open at least one day, or students will see no times.';
      else days.forEach(function (d) { var x = o.hours[d[0]]; if (T.mins(x.from) >= T.mins(x.to) && !e.oh) e.oh = d[1] + ' ends before it starts. Pick a later closing time.'; });
    }
    return e;
  }
  function showErrors(e) {
    U.$$('.nc-err', document.getElementById('drawer')).forEach(function (x) { x.textContent = ''; }); U.$$('[aria-invalid="true"]', document.getElementById('drawer')).forEach(function (x) { x.removeAttribute('aria-invalid'); });
    var first = null; Object.keys(e).forEach(function (k) { var b = document.getElementById('e-' + k); if (b) b.textContent = e[k]; var el = document.getElementById('m-' + k); if (el) { el.setAttribute('aria-invalid', 'true'); if (!first) first = el; } });
    if (first) first.focus(); return !first;
  }
  function clearErr(k) { var b = document.getElementById('e-' + k); if (b) b.textContent = ''; }
  function saveO2o(id) {
    var o = JSON.parse(JSON.stringify(draft.o2o)); o.types = o.types.map(function (t) { return { id: t.id, name: String(t.name).trim(), mins: +t.mins, price: Math.round(+t.price) || 0, blurb: String(t.blurb || '').trim() }; });
    if (!draft.active) o.on = false; T.setOffer(id, o);
  }
  function save() {
    if (!showErrors(validate())) { U.toast('One thing still needs fixing', { icon: 'circle-alert' }); return; }
    var f = { name: draft.name.trim(), title: draft.title, email: draft.email.trim(), bio: draft.bio.trim(), topics: topicsOf(draft.topics), status: draft.active ? 'active' : 'inactive' };
    if (isNew) {
      var rec = { id: 'm-' + Date.now().toString(36) + (++seq), joined: M.TODAY, last: null }; Object.keys(f).forEach(function (k) { rec[k] = f[k]; });
      var made = U.store.get('mentors', []); made.push(rec); U.store.set('mentors', made); M.reloadMentors(); assign(rec.id, draft.courses); saveO2o(rec.id);
      var nCourses = draft.courses.length; dirty = false; closePanel(true); renderAll(); U.toast(rec.name + ' added' + (nCourses ? ' to ' + plural(nCourses, 'course') : ''), { icon: 'user-round-check' });
      var tr = U.$('tr[data-id="' + rec.id + '"]'); if (tr) { tr.classList.add('is-new'); tr.scrollIntoView({ block: 'nearest' }); tr.focus(); }
    } else {
      var m = byId(openId); persist(m, f); M.reloadMentors(); assign(openId, draft.courses); saveO2o(openId); dirty = false; var again = byId(openId); draft = toDraft(again); orig = JSON.parse(JSON.stringify(draft));
      renderAll(); paintPanel(); document.getElementById('drawerH').focus(); U.toast('Saved ' + again.name, { icon: 'circle-check' });
    }
  }

  /* ---------- events ---------- */
  document.getElementById('tbl').addEventListener('click', function (e) {
    if (e.target.closest('[data-add]')) { openPanel(null); return; }
    if (e.target.closest('#clr')) { st.q = ''; st.status = 'all'; st.course = 'all'; renderAll(); return; }
    var tr = e.target.closest('tr[data-id]'); if (tr) { if (draft && dirty && openId !== tr.dataset.id) { lastFocus = tr; discardAsk = true; paintFoot(); return; } openPanel(tr.dataset.id); }
  });
  document.getElementById('tbl').addEventListener('keydown', function (e) { var tr = e.target.closest('tr[data-id]'); if (tr && e.target === tr && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); tr.click(); } });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-s]'); if (!b) return; st.status = b.dataset.s; renderBar(); renderTable(); var nb = U.$('#chips [data-s="' + st.status + '"]'); if (nb) nb.focus(); });
  document.getElementById('bar').addEventListener('input', function (e) { if (e.target.id === 'q') { st.q = e.target.value; renderTable(); } });
  document.getElementById('bar').addEventListener('change', function (e) { if (e.target.id === 'course') { st.course = e.target.value; renderTable(); } });
  document.getElementById('addM').addEventListener('click', function () { if (draft && dirty) { lastFocus = this; discardAsk = true; paintFoot(); return; } openPanel(null); });

  var drawer = document.getElementById('drawer');
  drawer.addEventListener('input', function (e) {
    var t = e.target; if (!draft) return; dirty = true;
    if (t.dataset.o && (t.type === 'text' || t.type === 'number')) { o2oSet(t); return; }
    if (t.id === 'm-name') { draft.name = t.value; clearErr('name'); var av = U.$('.drawer__head .avatar'); if (av) av.textContent = U.initials(t.value || 'New'); }
    else if (t.id === 'm-email') { draft.email = t.value; clearErr('email'); }
    else if (t.id === 'm-bio') { draft.bio = t.value; document.getElementById('bioN').textContent = t.value.length + '/280'; }
    else if (t.id === 'm-topics') draft.topics = t.value;
  });
  drawer.addEventListener('change', function (e) {
    var t = e.target; if (!draft) return; dirty = true;
    if (t.dataset.o && t.type !== 'text' && t.type !== 'number') { o2oSet(t); return; }
    if (t.id === 'm-title') draft.title = t.value;
    else if (t.id === 'm-active') { draft.active = t.checked; paintO2o(); paintCourses(); }
    else if (t.dataset.course) { var i = draft.courses.indexOf(t.dataset.course); if (t.checked && i < 0) draft.courses.push(t.dataset.course); if (!t.checked && i > -1) draft.courses.splice(i, 1); paintCourses(); var again = U.$('[data-course="' + t.dataset.course + '"]'); if (again) again.focus(); }
  });
  drawer.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox') { e.preventDefault(); save(); } });
  drawer.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b || !draft) return;
    if (b.hasAttribute('data-o-add')) { dirty = true; draft.o2o.types.push({ id: 'x' + Date.now().toString(36) + draft.o2o.types.length, name: '', mins: 30, price: 0, blurb: '' }); paintO2o('m-ot-' + (draft.o2o.types.length - 1)); }
    else if (b.hasAttribute('data-o-del')) { dirty = true; draft.o2o.types.splice(+b.dataset.oDel, 1); paintO2o(draft.o2o.types.length ? 'm-ot-' + Math.max(0, +b.dataset.oDel - 1) : 'o-on'); }
    else if (b.id === 'closeP' || b.id === 'cancelP') closePanel();
    else if (b.id === 'keep') { discardAsk = false; paintFoot(); }
    else if (b.id === 'discard') { var pend = lastFocus; closePanel(true); if (pend && pend.id === 'addM') openPanel(null); else if (pend && pend.dataset && pend.dataset.id) openPanel(pend.dataset.id); }
    else if (b.id === 'saveP') save();
    else if (b.id === 'delP') { confirm = 'del'; paintManage(); document.getElementById('delYes').focus(); }
    else if (b.id === 'delNo') { confirm = null; paintManage(); document.getElementById('delP').focus(); }
    else if (b.id === 'delYes') {
      var m = byId(openId), nm = m.name; if (m.created) U.store.set('mentors', U.store.get('mentors', []).filter(function (r) { return r.id !== m.id; })); else { var ed = U.store.get('mentorEdits', {}); ed[m.id] = { deleted: true }; U.store.set('mentorEdits', ed); }
      M.reloadMentors(); dirty = false; closePanel(true); renderAll(); U.toast('Removed ' + nm, { icon: 'trash-2' });
    }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && draft && !document.querySelector('.pop, .cmdk-scrim')) closePanel(); });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  renderAll();
  var want = U.qs('open'); if (want && byId(want)) openPanel(want);
})();
