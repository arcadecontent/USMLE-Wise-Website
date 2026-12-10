/* Student: 1:1 mentoring. Your booked sessions, then every mentor you can book a private meeting with (free or paid). */
(function () {
  'use strict';
  var M = MOCK, U = UW, T = MENT;
  U.shell({ role: 'student', active: 'mentoring', crumbs: [['1:1 mentoring']] });
  var st = { q: '', price: 'all', confirm: null };
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">1:1 mentoring</h1><p class="page-sub">Book a private session with a mentor. Some sessions are free and some are paid. You always see the price before you book.</p></div></div>' +
    '<section id="mine" aria-labelledby="mineH"></section>' +
    '<section aria-labelledby="dirH" style="margin-top:var(--s-8)"><div class="section-head"><h2 class="section-title" id="dirH">Book a session</h2></div>' +
    '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by name or topic" aria-label="Search mentors"></div></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div id="dir" aria-live="polite"></div></section>';

  function nameOf(id) { var m = M.getMentor(id); return m ? m.name : 'Your mentor'; }
  function priceBadge(b) { return b.price > 0 ? '<span class="badge badge--accent">Paid $' + b.price + '</span>' : '<span class="badge badge--ok">Free</span>'; }
  function dateTile(b) { var d = new Date(b.date + 'T12:00:00'); return '<div class="ses__date" aria-hidden="true"><span>' + ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][d.getMonth()] + '</span><b>' + d.getDate() + '</b><small>' + T.weekday(b.date) + '</small></div>'; }

  /* ---------- your sessions ---------- */
  function paintMine() {
    var mine = T.mine(), up = mine.filter(function (b) { return T.state(b) === 'upcoming'; }).sort(function (a, b) { return T.startOf(a) - T.startOf(b); }),
      past = mine.filter(function (b) { return T.state(b) !== 'upcoming'; }).sort(function (a, b) { return T.startOf(b) - T.startOf(a); });
    var h = '<div class="section-head"><h2 class="section-title" id="mineH">Your sessions</h2>' + (up.length ? '<span class="muted" style="font-size:13px">' + plural(up.length, 'upcoming session') + '</span>' : '') + '</div>';
    if (!up.length && !past.length) { document.getElementById('mine').innerHTML = h + '<div class="empty" style="padding:var(--s-6) 0">' + U.i('calendar-check') + '<h3>No sessions yet</h3><p>Pick a mentor below and choose a time that works for you.</p></div>'; U.icons(); return; }
    h += up.length ? '<div class="ses-list">' + up.map(function (b) {
      var ask = st.confirm === b.id, refund = T.refundDue(b), late = T.hoursUntil(b) < 2;
      return '<article class="panel ses" data-id="' + b.id + '">' + dateTile(b) + '<div class="ses__body"><div class="row row--tight row--wrap"><h3 class="ses__t">' + U.esc(b.name) + '</h3>' + priceBadge(b) + '</div>' +
        '<div class="ses__m">with ' + U.esc(nameOf(b.mentor)) + ' &middot; ' + U.esc(T.range(b.date, b.time, b.mins)) + '</div>' +
        '<div class="ses__when">' + U.i('clock', 'lucide--sm') + T.whenLabel(b.date, b.time) + ' &middot; the meeting link appears here 10 minutes before it starts</div>' +
        (b.topic ? '<div class="ses__topic"><span class="muted">You wrote:</span> ' + U.esc(b.topic) + '</div>' : '') + '</div>' +
        '<div class="ses__acts"><button type="button" class="btn btn--sm" data-ics="' + b.id + '">' + U.i('calendar-plus', 'lucide--sm') + 'Add to calendar</button>' +
        (late ? '' : '<a class="btn btn--sm" href="mentor.php?m=' + b.mentor + '&reschedule=' + b.id + '">' + U.i('calendar-clock', 'lucide--sm') + 'Reschedule</a>') +
        '<button type="button" class="btn btn--sm btn--ghost" data-cancel="' + b.id + '" aria-expanded="' + ask + '">Cancel</button></div>' +
        (ask ? '<div class="enr ses__ask" role="group" aria-label="Cancel this session"><div style="font-size:var(--fs-3);margin-bottom:10px"><b>Cancel this session?</b> ' +
          (b.price > 0 ? (refund ? 'It is more than 24 hours away, so your $' + refund + ' is refunded in full.' : 'It starts in less than 24 hours, so the $' + b.price + ' is not refunded.') : 'It is free, so there is nothing to refund.') + '</div><div class="row row--tight"><button type="button" class="btn btn--danger" data-yes="' + b.id + '">Yes, cancel it</button><button type="button" class="btn btn--ghost" data-no>Keep it</button></div></div>' : '') + '</article>';
    }).join('') + '</div>' : '<p class="muted">Nothing booked right now.</p>';
    if (past.length) h += '<details class="ses-past"><summary>Past and cancelled sessions <span class="n">' + past.length + '</span></summary><ul class="ses-past__list">' + past.map(function (b) {
      var s = T.state(b); return '<li><span class="mono ses-past__d">' + U.esc(U.fmt.short(b.date)) + '</span><span class="grow"><b>' + U.esc(b.name) + '</b> with ' + U.esc(nameOf(b.mentor)) + '</span>' + (s === 'cancelled' ? '<span class="badge">Cancelled' + (b.refunded ? ', $' + b.refunded + ' refunded' : '') + '</span>' : '<span class="badge badge--ok">Completed</span>') + '</li>';
    }).join('') + '</ul></details>';
    document.getElementById('mine').innerHTML = h; U.icons();
  }

  /* ---------- the mentors ---------- */
  function paintDir() {
    var all = T.offered(), q = st.q.trim().toLowerCase();
    var free = all.filter(function (m) { return T.offer(m.id).types.some(function (t) { return t.price === 0; }); }).length, paid = all.filter(function (m) { return T.offer(m.id).types.some(function (t) { return t.price > 0; }); }).length;
    document.getElementById('chips').innerHTML = [['all', 'All mentors', all.length], ['free', 'Has free sessions', free], ['paid', 'Has paid sessions', paid]].map(function (k) { return '<button type="button" class="chip" data-p="' + k[0] + '" aria-pressed="' + (st.price === k[0]) + '">' + k[1] + ' <span class="n">' + k[2] + '</span></button>'; }).join('');
    var list = all.filter(function (m) {
      var o = T.offer(m.id); return (st.price === 'all' || o.types.some(function (t) { return st.price === 'free' ? t.price === 0 : t.price > 0; })) && (!q || (m.name + ' ' + m.title + ' ' + m.topics.join(' ') + ' ' + m.bio).toLowerCase().indexOf(q) > -1);
    }), host = document.getElementById('dir');
    if (!all.length) { host.innerHTML = '<div class="empty">' + U.i('user-round-check') + '<h3>No mentors are taking bookings right now</h3><p>Check back soon.</p></div>'; U.icons(); return; }
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('search-x') + '<h3>No mentors match</h3><p>Try a different word or clear the filter.</p><button type="button" class="btn" id="clr">Clear filters</button></div>'; U.icons(); return; }
    host.innerHTML = '<div class="mcards">' + list.map(function (m) {
      var o = T.offer(m.id), nx = T.nextOpening(m.id);
      return '<article class="panel mcard"><div class="row" style="align-items:flex-start"><span class="avatar avatar--lg" aria-hidden="true">' + U.esc(U.initials(m.name)) + '</span><div style="min-width:0"><h3 class="mcard__n">' + U.esc(m.name) + '</h3><div class="muted" style="font-size:13px">' + U.esc(m.title) + '</div></div></div>' +
        '<p class="mcard__bio">' + U.esc(m.bio) + '</p>' +
        '<div class="row row--tight row--wrap">' + m.topics.slice(0, 3).map(function (t) { return '<span class="badge badge--outline">' + U.esc(t) + '</span>'; }).join('') + '</div>' +
        '<ul class="mcard__types">' + o.types.map(function (t) { return '<li><span class="grow">' + U.esc(t.name) + '</span><span class="muted">' + t.mins + ' min</span><b class="' + (t.price ? '' : 'is-free') + '">' + T.priceText(t.price) + '</b></li>'; }).join('') + '</ul>' +
        '<div class="mcard__next">' + U.i('calendar-clock', 'lucide--sm') + (nx ? 'Next opening: <b>' + U.esc(T.weekday(nx.date) + ', ' + U.fmt.short(nx.date) + ' at ' + T.clock(nx.time)) + '</b>' : 'No openings in the next 3 weeks') + '</div>' +
        '<a class="btn btn--primary" href="mentor.php?m=' + m.id + '">Book a session</a></article>';
    }).join('') + '</div>'; U.icons();
  }

  /* ---------- events ---------- */
  document.getElementById('mine').addEventListener('click', function (e) {
    var ics = e.target.closest('[data-ics]'), c = e.target.closest('[data-cancel]'), y = e.target.closest('[data-yes]'), n = e.target.closest('[data-no]');
    if (ics) {
      var b = T.byId(ics.dataset.ics);
      try { var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([T.ics(b)], { type: 'text/calendar' })); a.download = 'mentoring-session.ics'; document.body.appendChild(a); a.click(); a.remove(); U.toast('Calendar file downloaded', { icon: 'calendar-plus' }); } catch (err) { U.toast('Your browser blocked the download', { icon: 'circle-alert' }); }
    } else if (c) { st.confirm = st.confirm === c.dataset.cancel ? null : c.dataset.cancel; paintMine(); var yb = U.$('[data-yes]'); if (yb) yb.focus(); }
    else if (n) { var id = st.confirm; st.confirm = null; paintMine(); var cb = U.$('[data-cancel="' + id + '"]'); if (cb) cb.focus(); }
    else if (y) {
      var bk = T.byId(y.dataset.yes), r = T.refundDue(bk), nm = bk.name; T.cancel(bk.id, 'student'); st.confirm = null; paintMine(); paintDir();
      U.toast('Cancelled ' + nm + (r ? '. $' + r + ' will go back to your card (demo).' : '.'), { icon: 'calendar-x', ms: 5200 });
    }
  });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-p]'); if (b) { st.price = b.dataset.p; paintDir(); var nb = U.$('#chips [data-p="' + st.price + '"]'); if (nb) nb.focus(); } });
  document.getElementById('q').addEventListener('input', function (e) { st.q = e.target.value; paintDir(); });
  document.getElementById('dir').addEventListener('click', function (e) { if (e.target.closest('#clr')) { st.q = ''; st.price = 'all'; document.getElementById('q').value = ''; paintDir(); } });
  paintMine(); paintDir();
})();
