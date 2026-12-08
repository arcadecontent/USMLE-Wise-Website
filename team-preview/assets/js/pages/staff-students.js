/* Staff: students. Find someone, see where they are, fix their access, and act on many at once. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'Answer a support question in under 10 seconds', body: '"Why can\'t Tariq see the December cohort?" Search the name, open the side panel, see every enrollment, fix it right there. No separate page, no losing your place in the list.' },
    { tag: 'Access', title: 'Granting a cohort', body: 'Enrolling someone in any cohort of a course gives them every cohort of that course. The panel lets staff add a course enrollment, and change which cohort is the student\'s <i>default</i> (the one they land on first). It never locks them out of the others.' },
    { tag: 'Bulk assign', title: 'Tick people, assign a course', body: 'Tick the boxes (the top box selects everyone in the current view, so filter first), then <b>Assign to a course</b>. The side panel shows who will get it and who already has it (skipped), lets staff pick the starting cohort, and can email them. Done in one click with an Undo. No list to tick? <b>Bulk assign</b> in the header takes a pasted list of emails instead. Assigned courses are marked as granted by staff, no payment taken.' },
    { tag: 'Import', title: 'Add students from a spreadsheet', body: '<b>Import students</b> opens a separate page: upload a CSV (or paste cells), review every row with problems flagged, then import. New students show as <b>Invited</b> until they sign in.' },
    { tag: 'Status', title: 'Status chips', body: 'Active (watched in the last 4 days), Stalled (under 25% and idle 5+ days), New (joined in the last 7 days), Inactive (idle 3+ weeks), Invited (imported or invited, has not signed in yet).' },
    { tag: 'Safety', title: 'Revoking access', body: 'Revoke is an inline two-step confirm inside the panel. It does not delete progress; re-enrolling restores it.' }
  ];
  U.shell({ role: 'staff', active: 'students', crumbs: [['Students']] });

  var courses = M.allCourses();
  var st = { q: '', course: 'all', cohort: 'all', status: U.qs('f') || 'all' };
  var openId = U.qs('s') || null;
  var sel = {};
  var statuses = [['all', 'All'], ['active', 'Active'], ['stalled', 'Stalled'], ['new', 'New'], ['inactive', 'Inactive'], ['invited', 'Invited']];
  var badgeCls = { active: 'badge--ok', stalled: 'badge--warn', new: 'badge--accent', inactive: '', invited: 'badge--outline' };

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Students</h1><p class="page-sub" id="sub"></p></div><div class="row row--wrap row--tight"><button type="button" class="btn" id="exportBtn">' + U.i('download') + 'Export CSV</button><a class="btn" href="import-students.php">' + U.i('file-up') + 'Import students</a><button type="button" class="btn" id="bulkBtn">' + U.i('book-plus') + 'Bulk assign</button><button type="button" class="btn btn--primary" id="addBtn">' + U.i('user-plus') + 'Add student</button></div></div>' +
    '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by name or email" aria-label="Search students"></div>' +
    '<select class="select" id="course" aria-label="Course" style="width:auto;min-width:190px"><option value="all">All courses</option>' + courses.map(function (c) { return '<option value="' + c.id + '">' + U.esc(c.short) + '</option>'; }).join('') + '</select>' +
    '<select class="select" id="cohort" aria-label="Cohort" style="width:auto;min-width:170px" disabled><option value="all">All cohorts</option></select></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div class="split"><div id="tbl" class="split__main"></div><aside class="drawer" id="drawer" hidden aria-label="Student details"></aside></div>';

  function primary(s) { return s.enr[0] || null; }
  function initials(s) { return s.name.split(' ').map(function (w) { return w[0]; }).join('').slice(0, 2); }
  function cap(x) { return x.charAt(0).toUpperCase() + x.slice(1); }
  function hasCourse(s, id) { return s.enr.some(function (e) { return e.c === id; }); }
  function latestOpen(c) { return c.cohorts.filter(function (h) { return h.status === 'open'; })[0] || c.cohorts[0]; }
  function byId(id) { return M.STUDENTS.filter(function (x) { return x.id === id; })[0]; }
  function selIds() { return Object.keys(sel); }
  function filtered() {
    var q = st.q.toLowerCase();
    return M.STUDENTS.filter(function (s) {
      return (st.status === 'all' || s.status === st.status) && (!q || (s.name + ' ' + s.email).toLowerCase().indexOf(q) !== -1) &&
        (st.course === 'all' || s.enr.some(function (e) { return e.c === st.course && (st.cohort === 'all' || e.h === st.cohort); }));
    });
  }

  function render() {
    var list = filtered();
    document.getElementById('sub').textContent = M.STUDENTS.length + ' students shown in this demo.';
    var counts = {}; statuses.forEach(function (x) { counts[x[0]] = M.STUDENTS.filter(function (s) { return x[0] === 'all' || s.status === x[0]; }).length; });
    document.getElementById('chips').innerHTML = statuses.filter(function (x) { return x[0] !== 'invited' || counts.invited || st.status === 'invited'; }).map(function (x) { return '<button type="button" class="chip" data-s="' + x[0] + '" aria-pressed="' + (st.status === x[0]) + '">' + x[1] + ' <span class="n">' + counts[x[0]] + '</span></button>'; }).join('');
    var host = document.getElementById('tbl');
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('users') + '<h3>No students match</h3><p>Try a different name or clear a filter.</p><button class="btn" id="clr" type="button">Clear filters</button></div>'; U.icons(); document.getElementById('clr').addEventListener('click', function () { st = { q: '', course: 'all', cohort: 'all', status: 'all' }; document.getElementById('q').value = ''; document.getElementById('course').value = 'all'; syncCohort(); render(); }); bindChips(); return; }
    var n = selIds().length, hidden = selIds().filter(function (id) { return !list.some(function (s) { return s.id === id; }); }).length;
    var allOn = list.every(function (s) { return sel[s.id]; });
    host.innerHTML = (n ? '<div class="bulkbar" role="region" aria-label="Selected students"><span class="bulkbar__n">' + n + ' selected' + (hidden ? ' (' + hidden + ' hidden by filters)' : '') + '</span><button type="button" class="btn btn--sm btn--primary" id="bulkAssign">' + U.i('book-plus', 'lucide--sm') + 'Assign to a course</button><button type="button" class="btn btn--sm btn--ghost" id="bulkClear">Clear selection</button></div>' : '') +
      '<div class="table-wrap"><table class="table"><thead><tr><th class="cb"><input type="checkbox" class="cb-input" id="selAll" aria-label="Select all ' + list.length + ' students in this view"' + (allOn ? ' checked' : '') + '></th><th>Student</th><th>Enrolled in</th><th>Progress</th><th>Last active</th><th>Status</th></tr></thead><tbody>' + list.map(function (s) {
      var p = primary(s), c = p ? M.getCourse(p.c) : null, h = p ? M.getCohort(p.c, p.h) : null;
      return '<tr tabindex="0" data-id="' + s.id + '" class="' + (openId === s.id ? 'is-selected' : '') + '"><td class="cb"><input type="checkbox" class="cb-input" data-sel="' + s.id + '" aria-label="Select ' + U.esc(s.name) + '"' + (sel[s.id] ? ' checked' : '') + '></td>' +
        '<td><div class="row"><span class="avatar avatar--sm">' + initials(s) + '</span><div style="min-width:0"><div style="font-weight:550">' + U.esc(s.name) + '</div><div class="muted truncate" style="font-size:12.5px">' + U.esc(s.email) + '</div></div></div></td>' +
        (p ? '<td><div style="font-size:13.5px;font-weight:500">' + U.esc(c.short) + '</div><div class="muted" style="font-size:12.5px">' + (c.cohorts.length > 1 ? U.esc(h.label) : U.esc(c.format)) + (s.enr.length > 1 ? ' &middot; +' + (s.enr.length - 1) + ' more' : '') + '</div></td>' +
          '<td style="min-width:130px"><div class="row row--tight"><div class="progress grow"><span style="width:' + p.pct + '%"></span></div><span class="pct" style="width:34px;text-align:right">' + p.pct + '%</span></div></td>'
          : '<td><span class="muted">No courses yet</span></td><td class="muted">--</td>') +
        '<td class="muted nowrap">' + U.esc(s.last) + '</td><td><span class="badge ' + (badgeCls[s.status] || '') + '">' + cap(s.status) + '</span></td></tr>';
    }).join('') + '</tbody></table></div>';
    var all = document.getElementById('selAll'); all.indeterminate = !allOn && list.some(function (s) { return sel[s.id]; });
    all.addEventListener('change', function () { list.forEach(function (s) { if (all.checked) sel[s.id] = true; else delete sel[s.id]; }); render(); });
    U.$$('[data-sel]', host).forEach(function (b) { b.addEventListener('change', function () { if (b.checked) sel[b.dataset.sel] = true; else delete sel[b.dataset.sel]; render(); var nb = U.$('[data-sel="' + b.dataset.sel + '"]'); if (nb) nb.focus(); }); b.addEventListener('click', function (e) { e.stopPropagation(); }); });
    U.$$('td.cb', host).forEach(function (c) { c.addEventListener('click', function (e) { e.stopPropagation(); }); });
    var ba = document.getElementById('bulkAssign'); if (ba) ba.addEventListener('click', function () { openAssign('selected'); });
    var bc = document.getElementById('bulkClear'); if (bc) bc.addEventListener('click', function () { sel = {}; render(); });
    U.$$('tr[data-id]', host).forEach(function (r) { r.addEventListener('click', function () { openStudent(r.dataset.id); }); r.addEventListener('keydown', function (e) { if (e.target !== r) return; if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openStudent(r.dataset.id); } }); });
    bindChips(); U.icons();
  }
  function bindChips() { U.$$('#chips [data-s]').forEach(function (b) { b.addEventListener('click', function () { st.status = b.dataset.s; render(); }); }); }

  function openDrawer() { var d = document.getElementById('drawer'); d.hidden = false; document.querySelector('.split').classList.add('has-drawer'); return d; }
  function openStudent(id) {
    openId = id; var s = byId(id); if (!s) return;
    var u = new URL(location.href); u.searchParams.set('s', id); history.replaceState(null, '', u);
    var d = openDrawer();
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg">' + initials(s) + '</span><div class="grow" style="min-width:0"><div style="font-weight:600;font-size:var(--fs-4)">' + U.esc(s.name) + '</div><div class="muted truncate" style="font-size:13px">' + U.esc(s.email) + '</div></div><button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeD" aria-label="Close panel">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body"><div class="row row--wrap row--tight"><span class="badge ' + (badgeCls[s.status] || '') + '">' + cap(s.status) + '</span><span class="muted" style="font-size:13px">Joined ' + U.fmt.date(s.joined) + ' &middot; Last active ' + U.esc(s.last.toLowerCase()) + '</span></div>' +
      '<h3 class="drawer__h">Enrollments</h3>' + (s.enr.length ? '<ul class="enrs">' + s.enr.map(function (e, i) {
        var c = M.getCourse(e.c), h = M.getCohort(e.c, e.h);
        return '<li class="enr"><div class="row row--between"><div style="font-weight:550">' + U.esc(c.short) + '</div><button type="button" class="btn btn--sm btn--ghost" data-rev="' + i + '">Revoke</button></div>' +
          (c.cohorts.length > 1 ? '<div class="field" style="margin:8px 0"><label for="dc-' + i + '" class="hint">Default cohort (where they land first)</label><select class="select" id="dc-' + i + '" data-dc="' + i + '">' + c.cohorts.map(function (x) { return '<option value="' + x.id + '"' + (x.id === e.h ? ' selected' : '') + '>' + U.esc(x.label) + '</option>'; }).join('') + '</select></div>' : '') +
          '<div class="row row--tight"><div class="progress grow"><span style="width:' + e.pct + '%"></span></div><span class="pct">' + e.pct + '%</span></div>' +
          (c.cohorts.length > 1 ? '<div class="muted" style="font-size:12.5px;margin-top:6px">Can watch all ' + c.cohorts.length + ' cohorts</div>' : '') + '</li>';
      }).join('') + '</ul>' : '<p class="muted" style="font-size:13px">Not enrolled in any course yet.</p>') +
      '<div class="enr enr--add"><div class="label" style="margin-bottom:8px">Add to a course</div><div class="row row--tight"><select class="select" id="addCourse" aria-label="Course to add">' + courses.filter(function (c) { return !hasCourse(s, c.id); }).map(function (c) { return '<option value="' + c.id + '">' + U.esc(c.short) + '</option>'; }).join('') + '</select><button type="button" class="btn" id="addEnr">Add</button></div></div>' +
      '<h3 class="drawer__h">Actions</h3><div class="stack" style="gap:8px"><a class="btn" href="' + U.base.student + 'index.php">' + U.i('graduation-cap') + 'View as this student</a><button type="button" class="btn" data-act="Password reset email sent to ' + U.esc(s.email) + '">' + U.i('key-round') + 'Send password reset</button><a class="btn" href="mailto:' + U.esc(s.email) + '">' + U.i('mail') + 'Email student</a></div></div>';
    U.icons();
    U.$$('tr[data-id]').forEach(function (r) { r.classList.toggle('is-selected', r.dataset.id === id); });
    document.getElementById('closeD').addEventListener('click', closeDrawer);
    U.$$('[data-dc]', d).forEach(function (sl) { sl.addEventListener('change', function () { var e = s.enr[+sl.dataset.dc]; e.h = sl.value; U.toast('Default cohort set to ' + M.getCohort(e.c, e.h).label, { icon: 'calendar-check' }); render(); }); });
    U.$$('[data-act]', d).forEach(function (b) { b.addEventListener('click', function () { U.toast(b.dataset.act, { icon: 'send' }); }); });
    U.$$('[data-rev]', d).forEach(function (b) { b.addEventListener('click', function () {
      var i = +b.dataset.rev, host = b.parentNode;
      host.innerHTML = '<span style="font-size:13px">Remove access?</span><span class="row row--tight"><button type="button" class="btn btn--sm btn--danger" data-y>Revoke</button><button type="button" class="btn btn--sm btn--ghost" data-n>Cancel</button></span>';
      host.querySelector('[data-y]').addEventListener('click', function () { var e = s.enr.splice(i, 1)[0]; U.toast('Access to ' + M.getCourse(e.c).short + ' revoked. Progress is kept.', { icon: 'user-minus', action: { label: 'Undo', fn: function () { s.enr.splice(i, 0, e); openStudent(id); render(); } } }); openStudent(id); render(); });
      host.querySelector('[data-n]').addEventListener('click', function () { openStudent(id); }); host.querySelector('[data-n]').focus();
    }); });
    var add = document.getElementById('addEnr'); var ac = document.getElementById('addCourse');
    if (!ac.options.length) { ac.disabled = true; add.disabled = true; ac.innerHTML = '<option>Enrolled in every course</option>'; }
    add.addEventListener('click', function () { var c = M.getCourse(ac.value); var h = latestOpen(c); s.enr.push({ c: c.id, h: h.id, pct: 0 }); U.toast('Added to ' + c.short + '. They can now watch all cohorts.', { icon: 'user-plus' }); openStudent(id); render(); });
  }
  function closeDrawer() { var d = document.getElementById('drawer'); d.hidden = true; document.querySelector('.split').classList.remove('has-drawer'); openId = null; var u = new URL(location.href); u.searchParams.delete('s'); history.replaceState(null, '', u); U.$$('tr.is-selected').forEach(function (r) { r.classList.remove('is-selected'); }); }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !document.getElementById('drawer').hidden && !document.querySelector('.pop, .cmdk-scrim')) closeDrawer(); });

  /* ---------- bulk assign: give a course to many students at once ---------- */
  var asg = { mode: 'selected', course: '', cohort: '', notify: true, paste: '' };
  function pastedEmails() { return (asg.paste || '').split(/[\s,;]+/).map(function (x) { return x.trim().toLowerCase(); }).filter(function (x) { return x.indexOf('@') > 0; }).filter(function (x, i, a) { return a.indexOf(x) === i; }); }
  function targets() {
    if (asg.mode === 'selected') return { people: selIds().map(byId).filter(Boolean), missing: [] };
    var people = [], missing = [];
    pastedEmails().forEach(function (em) { var s = M.STUDENTS.filter(function (x) { return x.email.toLowerCase() === em; })[0]; if (s) people.push(s); else missing.push(em); });
    return { people: people, missing: missing };
  }
  function openAssign(mode) {
    asg.mode = mode || (selIds().length ? 'selected' : 'paste');
    if (openId) { openId = null; var u = new URL(location.href); u.searchParams.delete('s'); history.replaceState(null, '', u); U.$$('tr.is-selected').forEach(function (r) { r.classList.remove('is-selected'); }); }
    var d = openDrawer();
    var c = asg.course ? M.getCourse(asg.course) : null;
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg" style="background:var(--accent-soft);color:var(--accent-text)">' + U.i('book-plus') + '</span><div class="grow" style="min-width:0"><div style="font-weight:600;font-size:var(--fs-4)">Assign a course</div><div class="muted" style="font-size:13px">Give many students access at once</div></div><button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeD" aria-label="Close panel">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body"><div class="seg" role="group" aria-label="Who to assign to" style="margin-bottom:var(--s-4)"><button type="button" data-m="selected" aria-pressed="' + (asg.mode === 'selected') + '">Selected (' + selIds().length + ')</button><button type="button" data-m="paste" aria-pressed="' + (asg.mode === 'paste') + '">Paste emails</button></div>' +
      '<div id="asgWho"></div>' +
      '<div class="field" style="margin-top:var(--s-5)"><label for="asgCourse">Course</label><select class="select" id="asgCourse"><option value="">Choose a course</option>' + courses.map(function (x) { return '<option value="' + x.id + '"' + (x.id === asg.course ? ' selected' : '') + '>' + U.esc(x.short) + '</option>'; }).join('') + '</select></div>' +
      '<div class="field" id="asgCohortWrap" style="margin-top:var(--s-3)"' + (c && c.cohorts.length > 1 ? '' : ' hidden') + '><label for="asgCohort">Starting cohort</label><select class="select" id="asgCohort">' + (c ? c.cohorts.map(function (h) { return '<option value="' + h.id + '"' + (h.id === asg.cohort ? ' selected' : '') + '>' + U.esc(h.label) + '</option>'; }).join('') : '') + '</select><div class="hint">Where they land first. They can watch every cohort of the course.</div></div>' +
      '<label class="row row--tight" style="cursor:pointer;margin-top:var(--s-4);align-items:flex-start"><input type="checkbox" class="switch" id="asgNotify"' + (asg.notify ? ' checked' : '') + ' style="margin-top:2px"><span><span style="font-weight:550;font-size:var(--fs-3)">Email them about it</span><span class="hint" style="display:block">A short note that the course is now in My courses.</span></span></label>' +
      '<div class="asg-sum" id="asgSum" aria-live="polite" style="margin-top:var(--s-5)"></div>' +
      '<div class="row row--tight" style="margin-top:var(--s-4)"><button type="button" class="btn btn--primary grow" id="asgGo">Assign</button><button type="button" class="btn btn--ghost" id="asgCancel">Cancel</button></div>' +
      '<p class="hint" style="margin-top:var(--s-3)">Marked as granted by staff. No payment is taken.</p></div>';
    U.icons();
    document.getElementById('closeD').addEventListener('click', closeDrawer);
    document.getElementById('asgCancel').addEventListener('click', closeDrawer);
    U.$$('[data-m]', d).forEach(function (b) { b.addEventListener('click', function () { asg.mode = b.dataset.m; U.$$('[data-m]', d).forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); paintAssign(true); }); });
    document.getElementById('asgCourse').addEventListener('change', function (e) {
      asg.course = e.target.value; var x = asg.course ? M.getCourse(asg.course) : null; asg.cohort = x ? latestOpen(x).id : '';
      var w = document.getElementById('asgCohortWrap'), cs = document.getElementById('asgCohort');
      w.hidden = !(x && x.cohorts.length > 1);
      cs.innerHTML = x ? x.cohorts.map(function (h) { return '<option value="' + h.id + '"' + (h.id === asg.cohort ? ' selected' : '') + '>' + U.esc(h.label) + '</option>'; }).join('') : '';
      paintAssign();
    });
    document.getElementById('asgCohort').addEventListener('change', function (e) { asg.cohort = e.target.value; });
    document.getElementById('asgNotify').addEventListener('change', function (e) { asg.notify = e.target.checked; });
    document.getElementById('asgGo').addEventListener('click', doAssign);
    paintAssign(true);
  }
  function paintAssign(whoChanged) {
    var who = document.getElementById('asgWho'); if (!who) return;
    if (whoChanged) {
      if (asg.mode === 'selected') {
        var ps = selIds().map(byId).filter(Boolean);
        who.innerHTML = ps.length ? '<div class="asg-who">' + ps.slice(0, 6).map(function (s) { return '<span class="badge">' + U.esc(s.name) + '</span>'; }).join('') + (ps.length > 6 ? '<span class="badge badge--outline">+' + (ps.length - 6) + ' more</span>' : '') + '</div>'
          : '<div class="callout">' + U.i('info') + '<div>No one is ticked. Tick students in the table, or switch to <b>Paste emails</b>.</div></div>';
      } else {
        who.innerHTML = '<div class="field"><label for="asgPaste">Emails</label><textarea class="textarea" id="asgPaste" rows="5" placeholder="one email per line, or separated by commas">' + U.esc(asg.paste) + '</textarea><div class="hint" id="asgFeed"></div></div>';
        document.getElementById('asgPaste').addEventListener('input', function (e) { asg.paste = e.target.value; paintAssign(); });
      }
      U.icons();
    }
    var t = targets(), c = asg.course ? M.getCourse(asg.course) : null;
    var eligible = c ? t.people.filter(function (s) { return !hasCourse(s, c.id); }) : t.people, already = c ? t.people.length - eligible.length : 0;
    var feed = document.getElementById('asgFeed');
    if (feed) feed.innerHTML = asg.paste.trim() ? (t.people.length + ' found in the student list' + (t.missing.length ? ' &middot; <b>' + t.missing.length + '</b> not students yet (' + U.esc(t.missing.slice(0, 2).join(', ')) + (t.missing.length > 2 ? ' and more' : '') + '). <a href="import-students.php">Import them first</a>' : '')) : 'Only people who already have an account can be assigned a course.';
    document.getElementById('asgSum').innerHTML = !c ? '<div class="asg-sum__row muted">' + U.i('info', 'lucide--sm') + 'Choose a course to see who will get it.</div>' :
      '<div class="asg-sum__row">' + U.i('user-check', 'lucide--sm') + '<span><b>' + eligible.length + '</b> student' + (eligible.length === 1 ? '' : 's') + ' will get ' + U.esc(c.short) + '</span></div>' +
      (already ? '<div class="asg-sum__row muted">' + U.i('skip-forward', 'lucide--sm') + '<span><b>' + already + '</b> already ha' + (already === 1 ? 's' : 've') + ' it, skipped</span></div>' : '') +
      (asg.mode === 'paste' && t.missing.length ? '<div class="asg-sum__row muted">' + U.i('user-x', 'lucide--sm') + '<span><b>' + t.missing.length + '</b> not found, skipped</span></div>' : '');
    var go = document.getElementById('asgGo'); go.disabled = !c || !eligible.length;
    go.textContent = !c ? 'Choose a course' : eligible.length ? 'Assign to ' + eligible.length + ' student' + (eligible.length === 1 ? '' : 's') : 'No one to assign';
    asg._eligible = eligible;
  }
  function doAssign() {
    var c = M.getCourse(asg.course), h = asg.cohort || latestOpen(c).id, people = asg._eligible || [], btn = document.getElementById('asgGo');
    if (!c || !people.length) return;
    btn.classList.add('is-loading');
    setTimeout(function () {
      var saved = U.store.get('assigns', []);
      people.forEach(function (s) { s.enr.push({ c: c.id, h: h, pct: 0 }); saved.push({ sid: s.id, c: c.id, h: h }); });
      U.store.set('assigns', saved);
      var ids = people.map(function (s) { return s.id; });
      sel = {}; asg.paste = ''; closeDrawer(); render();
      U.toast(c.short + ' assigned to ' + ids.length + ' student' + (ids.length === 1 ? '' : 's') + (asg.notify ? ', emails queued' : ''), { icon: 'book-check', ms: 7000, action: { label: 'Undo', fn: function () {
        ids.forEach(function (id) { var s = byId(id); if (s) s.enr = s.enr.filter(function (e) { return e.c !== c.id; }); });
        U.store.set('assigns', U.store.get('assigns', []).filter(function (a) { return !(a.c === c.id && ids.indexOf(a.sid) > -1); }));
        render(); U.toast('Assignment undone', { icon: 'undo-2' });
      } } });
    }, 700);
  }

  function syncCohort() {
    var sel2 = document.getElementById('cohort'), c = M.getCourse(st.course);
    if (!c || c.cohorts.length < 2) { sel2.innerHTML = '<option value="all">All cohorts</option>'; sel2.disabled = true; st.cohort = 'all'; return; }
    sel2.disabled = false; sel2.innerHTML = '<option value="all">All cohorts</option>' + c.cohorts.map(function (h) { return '<option value="' + h.id + '">' + U.esc(h.label) + '</option>'; }).join(''); sel2.value = st.cohort;
  }
  document.getElementById('q').addEventListener('input', function (e) { st.q = e.target.value; render(); });
  document.getElementById('course').addEventListener('change', function (e) { st.course = e.target.value; st.cohort = 'all'; syncCohort(); render(); });
  document.getElementById('cohort').addEventListener('change', function (e) { st.cohort = e.target.value; render(); });
  document.getElementById('exportBtn').addEventListener('click', function () { U.toast('CSV of ' + filtered().length + ' students is downloading', { icon: 'download' }); });
  document.getElementById('addBtn').addEventListener('click', function () { U.toast('The add-student form would open here', { icon: 'user-plus' }); });
  document.getElementById('bulkBtn').addEventListener('click', function () { openAssign(selIds().length ? 'selected' : 'paste'); });
  render(); if (openId) openStudent(openId);
})();
