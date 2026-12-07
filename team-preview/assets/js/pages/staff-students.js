/* Staff: students. Find someone, see where they are, fix their access. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'Answer a support question in under 10 seconds', body: '"Why can\'t Tariq see the December cohort?" Search the name, open the side panel, see every enrollment, fix it right there. No separate page, no losing your place in the list.' },
    { tag: 'Access', title: 'Granting a cohort', body: 'Enrolling someone in any cohort of a course gives them every cohort of that course. The panel lets staff add a course enrollment, and change which cohort is the student\'s <i>default</i> (the one they land on first). It never locks them out of the others.' },
    { tag: 'Status', title: 'Status chips', body: 'Active (watched in the last 4 days), Stalled (under 25% and idle 5+ days), New (joined in the last 7 days), Inactive (idle 3+ weeks).' },
    { tag: 'Safety', title: 'Revoking access', body: 'Revoke is an inline two-step confirm inside the panel. It does not delete progress; re-enrolling restores it.' }
  ];
  U.shell({ role: 'staff', active: 'students', crumbs: [['Students']] });

  var st = { q: '', course: 'all', cohort: 'all', status: U.qs('f') || 'all' };
  var openId = U.qs('s') || null;
  var statuses = [['all', 'All'], ['active', 'Active'], ['stalled', 'Stalled'], ['new', 'New'], ['inactive', 'Inactive']];
  var badgeCls = { active: 'badge--ok', stalled: 'badge--warn', new: 'badge--accent', inactive: '' };

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Students</h1><p class="page-sub">' + M.STUDENTS.length + ' students shown in this demo.</p></div><div class="row"><button type="button" class="btn" id="exportBtn">' + U.i('download') + 'Export CSV</button><button type="button" class="btn btn--primary" id="addBtn">' + U.i('user-plus') + 'Add student</button></div></div>' +
    '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by name or email" aria-label="Search students"></div>' +
    '<select class="select" id="course" aria-label="Course" style="width:auto;min-width:190px"><option value="all">All courses</option>' + M.COURSES.map(function (c) { return '<option value="' + c.id + '">' + U.esc(c.short) + '</option>'; }).join('') + '</select>' +
    '<select class="select" id="cohort" aria-label="Cohort" style="width:auto;min-width:170px" disabled><option value="all">All cohorts</option></select></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div class="split"><div id="tbl" class="split__main"></div><aside class="drawer" id="drawer" hidden aria-label="Student details"></aside></div>';

  function primary(s) { return s.enr[0]; }
  function filtered() {
    var q = st.q.toLowerCase();
    return M.STUDENTS.filter(function (s) {
      return (st.status === 'all' || s.status === st.status) && (!q || (s.name + ' ' + s.email).toLowerCase().indexOf(q) !== -1) &&
        (st.course === 'all' || s.enr.some(function (e) { return e.c === st.course && (st.cohort === 'all' || e.h === st.cohort); }));
    });
  }
  function render() {
    var list = filtered();
    var counts = {}; statuses.forEach(function (x) { counts[x[0]] = M.STUDENTS.filter(function (s) { return x[0] === 'all' || s.status === x[0]; }).length; });
    document.getElementById('chips').innerHTML = statuses.map(function (x) { return '<button type="button" class="chip" data-s="' + x[0] + '" aria-pressed="' + (st.status === x[0]) + '">' + x[1] + ' <span class="n">' + counts[x[0]] + '</span></button>'; }).join('');
    var host = document.getElementById('tbl');
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('users') + '<h3>No students match</h3><p>Try a different name or clear a filter.</p><button class="btn" id="clr" type="button">Clear filters</button></div>'; U.icons(); document.getElementById('clr').addEventListener('click', function () { st = { q: '', course: 'all', cohort: 'all', status: 'all' }; document.getElementById('q').value = ''; document.getElementById('course').value = 'all'; syncCohort(); render(); }); bindChips(); return; }
    host.innerHTML = '<div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Enrolled in</th><th>Progress</th><th>Last active</th><th>Status</th></tr></thead><tbody>' + list.map(function (s) {
      var p = primary(s), c = M.getCourse(p.c), h = M.getCohort(p.c, p.h);
      return '<tr tabindex="0" data-id="' + s.id + '" class="' + (openId === s.id ? 'is-selected' : '') + '"><td><div class="row"><span class="avatar avatar--sm">' + s.name.split(' ').map(function (w) { return w[0]; }).join('') + '</span><div style="min-width:0"><div style="font-weight:550">' + U.esc(s.name) + '</div><div class="muted truncate" style="font-size:12.5px">' + U.esc(s.email) + '</div></div></div></td>' +
        '<td><div style="font-size:13.5px;font-weight:500">' + U.esc(c.short) + '</div><div class="muted" style="font-size:12.5px">' + (c.cohorts.length > 1 ? U.esc(h.label) : U.esc(c.format)) + (s.enr.length > 1 ? ' &middot; +' + (s.enr.length - 1) + ' more' : '') + '</div></td>' +
        '<td style="min-width:130px"><div class="row row--tight"><div class="progress grow"><span style="width:' + p.pct + '%"></span></div><span class="pct" style="width:34px;text-align:right">' + p.pct + '%</span></div></td><td class="muted nowrap">' + s.last + '</td><td><span class="badge ' + (badgeCls[s.status] || '') + '">' + s.status.charAt(0).toUpperCase() + s.status.slice(1) + '</span></td></tr>';
    }).join('') + '</tbody></table></div>';
    U.$$('tr[data-id]', host).forEach(function (r) { r.addEventListener('click', function () { openStudent(r.dataset.id); }); r.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openStudent(r.dataset.id); } }); });
    bindChips(); U.icons();
  }
  function bindChips() { U.$$('#chips [data-s]').forEach(function (b) { b.addEventListener('click', function () { st.status = b.dataset.s; render(); }); }); }

  function openStudent(id) {
    openId = id; var s = M.STUDENTS.filter(function (x) { return x.id === id; })[0]; if (!s) return;
    var u = new URL(location.href); u.searchParams.set('s', id); history.replaceState(null, '', u);
    var d = document.getElementById('drawer'); d.hidden = false; document.querySelector('.split').classList.add('has-drawer');
    var ini = s.name.split(' ').map(function (w) { return w[0]; }).join('');
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg">' + ini + '</span><div class="grow" style="min-width:0"><div style="font-weight:600;font-size:var(--fs-4)">' + U.esc(s.name) + '</div><div class="muted truncate" style="font-size:13px">' + U.esc(s.email) + '</div></div><button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeD" aria-label="Close panel">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body"><div class="row row--wrap row--tight"><span class="badge ' + (badgeCls[s.status] || '') + '">' + s.status.charAt(0).toUpperCase() + s.status.slice(1) + '</span><span class="muted" style="font-size:13px">Joined ' + U.fmt.date(s.joined) + ' &middot; Last active ' + s.last.toLowerCase() + '</span></div>' +
      '<h3 class="drawer__h">Enrollments</h3><ul class="enrs">' + s.enr.map(function (e, i) {
        var c = M.getCourse(e.c), h = M.getCohort(e.c, e.h);
        return '<li class="enr"><div class="row row--between"><div style="font-weight:550">' + U.esc(c.short) + '</div><button type="button" class="btn btn--sm btn--ghost" data-rev="' + i + '">Revoke</button></div>' +
          (c.cohorts.length > 1 ? '<div class="field" style="margin:8px 0"><label for="dc-' + i + '" class="hint">Default cohort (where they land first)</label><select class="select" id="dc-' + i + '" data-dc="' + i + '">' + c.cohorts.map(function (x) { return '<option value="' + x.id + '"' + (x.id === e.h ? ' selected' : '') + '>' + U.esc(x.label) + '</option>'; }).join('') + '</select></div>' : '') +
          '<div class="row row--tight"><div class="progress grow"><span style="width:' + e.pct + '%"></span></div><span class="pct">' + e.pct + '%</span></div>' +
          (c.cohorts.length > 1 ? '<div class="muted" style="font-size:12.5px;margin-top:6px">Can watch all ' + c.cohorts.length + ' cohorts</div>' : '') + '</li>';
      }).join('') + '</ul>' +
      '<div class="enr enr--add"><div class="label" style="margin-bottom:8px">Add to a course</div><div class="row row--tight"><select class="select" id="addCourse" aria-label="Course to add">' + M.COURSES.filter(function (c) { return !s.enr.some(function (e) { return e.c === c.id; }); }).map(function (c) { return '<option value="' + c.id + '">' + U.esc(c.short) + '</option>'; }).join('') + '</select><button type="button" class="btn" id="addEnr">Add</button></div></div>' +
      '<h3 class="drawer__h">Actions</h3><div class="stack" style="gap:8px"><a class="btn" href="' + U.base.student + 'index.php">' + U.i('graduation-cap') + 'View as this student</a><button type="button" class="btn" data-act="Password reset email sent to ' + U.esc(s.email) + '">' + U.i('key-round') + 'Send password reset</button><a class="btn" href="mailto:' + U.esc(s.email) + '">' + U.i('mail') + 'Email student</a></div></div>';
    U.icons();
    U.$$('tr[data-id]').forEach(function (r) { r.classList.toggle('is-selected', r.dataset.id === id); });
    document.getElementById('closeD').addEventListener('click', closeDrawer);
    U.$$('[data-dc]', d).forEach(function (sel) { sel.addEventListener('change', function () { var e = s.enr[+sel.dataset.dc]; e.h = sel.value; U.toast('Default cohort set to ' + M.getCohort(e.c, e.h).label, { icon: 'calendar-check' }); render(); }); });
    U.$$('[data-act]', d).forEach(function (b) { b.addEventListener('click', function () { U.toast(b.dataset.act, { icon: 'send' }); }); });
    U.$$('[data-rev]', d).forEach(function (b) { b.addEventListener('click', function () {
      var i = +b.dataset.rev, host = b.parentNode;
      host.innerHTML = '<span style="font-size:13px">Remove access?</span><span class="row row--tight"><button type="button" class="btn btn--sm btn--danger" data-y>Revoke</button><button type="button" class="btn btn--sm btn--ghost" data-n>Cancel</button></span>';
      host.querySelector('[data-y]').addEventListener('click', function () { var e = s.enr.splice(i, 1)[0]; U.toast('Access to ' + M.getCourse(e.c).short + ' revoked. Progress is kept.', { icon: 'user-minus', action: { label: 'Undo', fn: function () { s.enr.splice(i, 0, e); openStudent(id); render(); } } }); openStudent(id); render(); });
      host.querySelector('[data-n]').addEventListener('click', function () { openStudent(id); }); host.querySelector('[data-n]').focus();
    }); });
    var add = document.getElementById('addEnr'); var ac = document.getElementById('addCourse');
    if (!ac.options.length) { ac.disabled = true; add.disabled = true; ac.innerHTML = '<option>Enrolled in every course</option>'; }
    add.addEventListener('click', function () { var c = M.getCourse(ac.value); var h = c.cohorts.filter(function (x) { return x.status === 'open'; })[0] || c.cohorts[0]; s.enr.push({ c: c.id, h: h.id, pct: 0 }); U.toast('Added to ' + c.short + '. They can now watch all cohorts.', { icon: 'user-plus' }); openStudent(id); render(); });
  }
  function closeDrawer() { var d = document.getElementById('drawer'); d.hidden = true; document.querySelector('.split').classList.remove('has-drawer'); openId = null; var u = new URL(location.href); u.searchParams.delete('s'); history.replaceState(null, '', u); U.$$('tr.is-selected').forEach(function (r) { r.classList.remove('is-selected'); }); }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !document.getElementById('drawer').hidden && !document.querySelector('.pop, .cmdk-scrim')) closeDrawer(); });

  function syncCohort() {
    var sel = document.getElementById('cohort'), c = M.getCourse(st.course);
    if (!c || c.cohorts.length < 2) { sel.innerHTML = '<option value="all">All cohorts</option>'; sel.disabled = true; st.cohort = 'all'; return; }
    sel.disabled = false; sel.innerHTML = '<option value="all">All cohorts</option>' + c.cohorts.map(function (h) { return '<option value="' + h.id + '">' + U.esc(h.label) + '</option>'; }).join(''); sel.value = st.cohort;
  }
  document.getElementById('q').addEventListener('input', function (e) { st.q = e.target.value; render(); });
  document.getElementById('course').addEventListener('change', function (e) { st.course = e.target.value; st.cohort = 'all'; syncCohort(); render(); });
  document.getElementById('cohort').addEventListener('change', function (e) { st.cohort = e.target.value; render(); });
  document.getElementById('exportBtn').addEventListener('click', function () { U.toast('CSV of ' + filtered().length + ' students is downloading', { icon: 'download' }); });
  document.getElementById('addBtn').addEventListener('click', function () { U.toast('The add-student form would open here', { icon: 'user-plus' }); });
  render(); if (openId) openStudent(openId);
})();
