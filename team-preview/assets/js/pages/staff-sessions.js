/* Staff: 1:1 sessions. Every private session students have booked with a mentor, free or paid. Click a row for the details;
   staff can cancel an upcoming session (a paid one is refunded in full). What each mentor offers is set in Mentors. */
(function () {
  'use strict';
  var M = MOCK, U = UW, T = MENT;
  U.shell({ role: 'staff', active: 'sessions', crumbs: [['1:1 sessions']] });
  var st = { q: '', status: 'upcoming', mentor: 'all' }, openId = null, ask = false, lastFocus = null;
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  function mname(id) { var m = M.getMentor(id); return m ? m.name : id; }

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">1:1 sessions</h1><p class="page-sub">Private sessions students book with a mentor. Set what each mentor offers, and when, in <a class="small-link" href="mentors.php">Mentors</a>.</p></div></div>' +
    '<div class="pf-stats pf-stats--4" id="stats" aria-label="Summary"></div>' +
    '<div class="files-bar" style="margin-top:var(--s-5)"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by student, email or session" aria-label="Search sessions"></div>' +
    '<select class="select" id="mentor" aria-label="Mentor" style="width:auto;min-width:200px"></select></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div>' +
    '<div class="split" id="split"><div id="tbl" class="split__main"></div><aside class="drawer" id="drawer" hidden aria-label="Session details"></aside></div>';

  function stateOf(b) { return T.state(b); }
  function inScope(b, ignoreStatus) {
    var q = st.q.trim().toLowerCase(), s = stateOf(b);
    return (ignoreStatus || st.status === 'all' || (st.status === 'past' ? s === 'done' : s === st.status)) && (st.mentor === 'all' || b.mentor === st.mentor) && (!q || (b.student.name + ' ' + b.student.email + ' ' + b.name + ' ' + mname(b.mentor)).toLowerCase().indexOf(q) > -1);
  }
  function badge(b) { var s = stateOf(b); return s === 'upcoming' ? '<span class="badge badge--accent">Upcoming</span>' : s === 'done' ? '<span class="badge badge--ok">Completed</span>' : '<span class="badge">Cancelled</span>'; }
  function priceCell(b) { if (!b.price) return 'Free'; return '$' + b.price + (b.status === 'cancelled' ? (b.refunded >= b.price ? ' <span class="muted">refunded</span>' : ' <span class="muted">kept</span>') : ''); }

  function paintStats(all) {
    var up = all.filter(function (b) { return stateOf(b) === 'upcoming'; }), done = all.filter(function (b) { return stateOf(b) === 'done'; }), cx = all.filter(function (b) { return stateOf(b) === 'cancelled'; });
    var rev = all.reduce(function (n, b) { return n + (b.paid ? b.price - (b.refunded || 0) : 0); }, 0), free = all.filter(function (b) { return b.price === 0 && b.status !== 'cancelled'; }).length;
    document.getElementById('stats').innerHTML = [[up.length, 'upcoming'], [done.length, 'completed'], ['$' + rev.toLocaleString('en-US'), 'paid, after refunds'], [free, 'free sessions booked']].map(function (x) { return '<div><b>' + x[0] + '</b><span>' + x[1] + '</span></div>'; }).join('');
  }
  function paintBar(all) {
    var ms = {}; all.forEach(function (b) { ms[b.mentor] = 1; });
    document.getElementById('mentor').innerHTML = '<option value="all">All mentors</option>' + Object.keys(ms).map(function (id) { return '<option value="' + id + '"' + (st.mentor === id ? ' selected' : '') + '>' + U.esc(mname(id)) + '</option>'; }).join('');
    var base = all.filter(function (b) { return inScope(b, true); }), n = { all: base.length, upcoming: 0, past: 0, cancelled: 0 };
    base.forEach(function (b) { var s = stateOf(b); n[s === 'done' ? 'past' : s]++; });
    document.getElementById('chips').innerHTML = [['upcoming', 'Upcoming'], ['past', 'Past'], ['cancelled', 'Cancelled'], ['all', 'All']].map(function (k) { return '<button type="button" class="chip" data-s="' + k[0] + '" aria-pressed="' + (st.status === k[0]) + '">' + k[1] + ' <span class="n">' + n[k[0]] + '</span></button>'; }).join('');
  }
  function paintTable() {
    var all = T.all(); paintStats(all); paintBar(all);
    var list = all.filter(function (b) { return inScope(b); }).sort(function (a, b) { return st.status === 'upcoming' ? T.startOf(a) - T.startOf(b) : T.startOf(b) - T.startOf(a); }), host = document.getElementById('tbl');
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('calendar-x') + '<h3>No sessions here</h3><p>' + (all.length ? 'Try another status or clear the search.' : 'Nobody has booked yet.') + '</p>' + (all.length ? '<button type="button" class="btn" id="clr">Clear filters</button>' : '') + '</div>'; U.icons(); return; }
    host.innerHTML = '<div class="table-wrap"><table class="table pr-stack"><thead><tr><th>When</th><th>Student</th><th>Mentor</th><th class="col-lo">Session</th><th>Price</th><th>Status</th></tr></thead><tbody>' + list.map(function (b) {
      return '<tr tabindex="0" data-id="' + b.id + '" class="' + (openId === b.id ? 'is-selected' : '') + '"><td data-label="When"><div style="font-weight:550">' + U.esc(T.weekday(b.date) + ', ' + U.fmt.short(b.date)) + '</div><div class="muted" style="font-size:12.5px">' + T.clock(b.time) + ' ET</div></td>' +
        '<td data-label="Student"><div>' + U.esc(b.student.name) + '</div><div class="muted truncate" style="font-size:12.5px">' + U.esc(b.student.email) + '</div></td><td data-label="Mentor">' + U.esc(mname(b.mentor)) + '</td>' +
        '<td data-label="Session" class="col-lo">' + U.esc(b.name) + '<div class="muted" style="font-size:12.5px">' + b.mins + ' min</div></td><td data-label="Price" class="num-l">' + priceCell(b) + '</td><td data-label="Status">' + badge(b) + '</td></tr>';
    }).join('') + '</tbody></table></div>'; U.icons();
  }

  /* ---------- the side panel ---------- */
  function paintPanel() {
    var b = T.byId(openId), d = document.getElementById('drawer'); if (!b) return; var s = stateOf(b);
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg" aria-hidden="true">' + U.esc(U.initials(b.student.name)) + '</span><div class="grow" style="min-width:0"><h2 id="drawerH" tabindex="-1" style="font-size:var(--fs-4);font-weight:600">' + U.esc(b.name) + '</h2><div class="muted" style="font-size:13px">' + U.esc(b.student.name) + ' with ' + U.esc(mname(b.mentor)) + '</div></div>' + badge(b) + '<button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeP" aria-label="Close">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body"><dl class="bk-sum__dl" style="margin-top:0"><dt>When</dt><dd>' + U.esc(T.range(b.date, b.time, b.mins)) + '</dd><dt>Student</dt><dd>' + U.esc(b.student.name) + '<div class="muted" style="font-size:12.5px">' + U.esc(b.student.email) + '</div></dd><dt>Mentor</dt><dd><a class="small-link" href="mentors.php?open=' + b.mentor + '">' + U.esc(mname(b.mentor)) + '</a></dd>' +
      '<dt>Length</dt><dd>' + b.mins + ' minutes</dd><dt>Payment</dt><dd>' + (b.price ? (b.status === 'cancelled' ? (b.refunded >= b.price ? '$' + b.price + ' paid, refunded in full' : '$' + b.price + ' paid, not refunded') : '$' + b.price + ' paid') : 'Free') + '</dd><dt>Booked</dt><dd>' + U.esc(U.fmt.date(b.created)) + (b.moved ? ' (moved to a new time)' : '') + '</dd>' +
      (s === 'cancelled' ? '<dt>Cancelled by</dt><dd>' + (b.by === 'staff' ? 'Staff' : 'The student') + '</dd>' : '') + '</dl>' +
      '<div class="eyebrow" style="margin-top:var(--s-5)">What the student wrote</div><p style="margin:6px 0 0">' + (b.topic ? U.esc(b.topic) : '<span class="muted">Nothing.</span>') + '</p>' +
      (s === 'upcoming' ? '<div id="manage" class="pf-manage"><div class="eyebrow">Manage</div>' + (ask ? '<div class="enr"><div style="font-size:var(--fs-3);margin-bottom:10px"><b>Cancel this session?</b> ' + (b.price ? 'The student is refunded $' + b.price + ' in full, and told by email.' : 'The student is told by email.') + ' The time opens up for other students.</div><div class="row row--tight"><button type="button" class="btn btn--danger" id="yes">Cancel the session</button><button type="button" class="btn btn--ghost" id="no">Keep it</button></div></div>'
        : '<button type="button" class="btn btn--sm btn--danger" id="cancelS">' + U.i('calendar-x', 'lucide--sm') + 'Cancel session</button>') + '</div>' : '') + '</div>';
    U.icons();
  }
  function openPanel(id) { lastFocus = document.activeElement; openId = id; ask = false; document.getElementById('drawer').hidden = false; document.getElementById('split').classList.add('has-drawer'); paintTable(); paintPanel(); document.getElementById('drawerH').focus({ preventScroll: true }); var u = new URL(location.href); u.searchParams.set('open', id); history.replaceState(null, '', u); }
  function closePanel() { document.getElementById('drawer').hidden = true; document.getElementById('split').classList.remove('has-drawer'); openId = null; ask = false; var u = new URL(location.href); u.searchParams.delete('open'); history.replaceState(null, '', u); paintTable(); if (lastFocus && document.body.contains(lastFocus)) lastFocus.focus(); }

  document.getElementById('tbl').addEventListener('click', function (e) { if (e.target.closest('#clr')) { st.q = ''; st.mentor = 'all'; st.status = 'all'; document.getElementById('q').value = ''; paintTable(); return; } var tr = e.target.closest('tr[data-id]'); if (tr) openPanel(tr.dataset.id); });
  document.getElementById('tbl').addEventListener('keydown', function (e) { var tr = e.target.closest('tr[data-id]'); if (tr && e.target === tr && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); tr.click(); } });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-s]'); if (b) { st.status = b.dataset.s; paintTable(); var nb = U.$('#chips [data-s="' + st.status + '"]'); if (nb) nb.focus(); } });
  document.getElementById('q').addEventListener('input', function (e) { st.q = e.target.value; paintTable(); });
  document.getElementById('mentor').addEventListener('change', function (e) { st.mentor = e.target.value; paintTable(); });
  document.getElementById('drawer').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    if (b.id === 'closeP') closePanel();
    else if (b.id === 'cancelS') { ask = true; paintPanel(); document.getElementById('yes').focus(); }
    else if (b.id === 'no') { ask = false; paintPanel(); document.getElementById('cancelS').focus(); }
    else if (b.id === 'yes') { var bk = T.byId(openId), nm = bk.student.name; T.cancel(bk.id, 'staff'); ask = false; paintTable(); paintPanel(); U.toast('Cancelled the session with ' + nm + (bk.price ? '. $' + bk.price + ' refunded (demo).' : '.'), { icon: 'calendar-x', ms: 5200 }); }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && openId && !document.querySelector('.pop, .cmdk-scrim')) closePanel(); });

  paintTable();
  var want = U.qs('open'); if (want && T.byId(want)) openPanel(want);
})();
