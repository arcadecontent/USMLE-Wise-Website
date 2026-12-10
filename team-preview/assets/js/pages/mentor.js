/* Student: book a 1:1 session with one mentor. Choose a session (free or paid), a day, a time, say what to cover, confirm.
   ?reschedule=<bookingId> moves an existing booking instead (same session, new time). Everything is demo: nothing is charged. */
(function () {
  'use strict';
  var M = MOCK, U = UW, T = MENT;
  var m = M.getMentor(U.qs('m')), page = document.getElementById('page');
  U.shell({ role: 'student', active: 'mentoring', crumbs: [['1:1 mentoring', 'mentoring.php'], [m ? m.name : 'Mentor not found']] });
  var o = m ? T.offer(m.id) : null;
  if (!m || m.status !== 'active' || !o.on || !o.types.length) {
    page.innerHTML = '<div class="empty" style="margin-top:var(--s-10)"><h1 class="page-title" style="font-size:var(--fs-6)">This mentor is not taking bookings</h1><p>They may be away, or the link is out of date.</p><a class="btn btn--primary" href="mentoring.php">See all mentors</a></div>'; U.icons(); return;
  }
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  var moving = T.byId(U.qs('reschedule')); if (moving && (moving.student.id !== T.ME.id || moving.mentor !== m.id || T.state(moving) !== 'upcoming' || T.hoursUntil(moving) < 2)) moving = null;
  var sel = { type: moving ? moving.type : null, date: null, time: null }, topic = moving ? moving.topic : '', done = null, busy = false;
  var ign = moving ? { ignore: moving.id } : {};
  function typeOf(id) { return o.types.filter(function (t) { return t.id === id; })[0] || null; }
  var courses = M.mentorStats(m).courses.map(function (id) { var c = M.getCourse(id) || M.getCatalog(id); return c ? (c.short || c.title) : id; });

  page.innerHTML = '<a class="small-link" href="mentoring.php" style="display:inline-flex;gap:4px;align-items:center;margin-bottom:var(--s-4)">' + U.i('arrow-left', 'lucide--sm') + '1:1 mentoring</a>' +
    '<div class="bk"><aside class="panel bk-prof" aria-label="About the mentor"><span class="avatar avatar--xl" aria-hidden="true">' + U.esc(U.initials(m.name)) + '</span><h2 class="bk-prof__n">' + U.esc(m.name) + '</h2><div class="muted">' + U.esc(m.title) + '</div>' +
      '<p class="bk-prof__bio">' + U.esc(m.bio) + '</p><div class="row row--tight row--wrap">' + m.topics.map(function (t) { return '<span class="badge badge--outline">' + U.esc(t) + '</span>'; }).join('') + '</div>' +
      (courses.length ? '<div class="eyebrow" style="margin-top:var(--s-4)">Teaches</div><div class="muted" style="font-size:13px">' + U.esc(courses.join(', ')) + '</div>' : '') + '</aside>' +
    '<section class="bk-main" id="main1" aria-live="polite"></section></div>';

  function weeksStart() { var d = new Date(T.TODAY + 'T12:00:00'), dow = (d.getDay() + 6) % 7; return { start: T.addDays(T.TODAY, -dow), dow: dow }; }
  function typesHtml() {
    return '<div class="bk-types" role="radiogroup" aria-label="Session">' + o.types.filter(function (t) { return !moving || t.id === moving.type; }).map(function (t) {
      var on = sel.type === t.id;
      return '<label class="bk-type' + (on ? ' is-on' : '') + '"><input type="radio" name="type" value="' + t.id + '"' + (on ? ' checked' : '') + (moving ? ' disabled' : '') + '><span class="grow"><b>' + U.esc(t.name) + '</b><span class="muted bk-type__m">' + t.mins + ' minutes</span>' + (t.blurb ? '<span class="bk-type__b">' + U.esc(t.blurb) + '</span>' : '') + '</span><span class="bk-price' + (t.price ? '' : ' is-free') + '">' + T.priceText(t.price) + '</span></label>';
    }).join('') + '</div>';
  }
  function calHtml() {
    if (!sel.type) return '<p class="muted">Choose a session first.</p>';
    var counts = {}, ws = weeksStart(), total = Math.ceil((ws.dow + T.AHEAD + 1) / 7) * 7, i, any = false;
    T.dayCounts(m.id, sel.type, ign).forEach(function (x) { counts[x.date] = x.n; if (x.n) any = true; });
    if (!any) return '<div class="callout">' + U.i('calendar-x') + '<div>No times are open in the next three weeks. Check back soon, or look at another mentor.</div></div>';
    var h = '<div class="bk-cal" role="group" aria-label="Pick a day"><div class="bk-cal__head" aria-hidden="true">' + ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map(function (d) { return '<span>' + d + '</span>'; }).join('') + '</div><div class="bk-cal__grid">';
    for (i = 0; i < total; i++) {
      var d = T.addDays(ws.start, i), n = counts[d] || 0, inR = d >= T.TODAY && d <= T.addDays(T.TODAY, T.AHEAD), dd = new Date(d + 'T12:00:00'), first = dd.getDate() === 1 || d === T.TODAY;
      h += '<button type="button" class="bk-day' + (!inR ? ' is-out' : '') + '" data-day="' + d + '" aria-pressed="' + (sel.date === d) + '"' + (!n ? ' disabled' : '') + ' aria-label="' + U.esc(T.weekday(d) + ', ' + U.fmt.short(d) + ', ' + (n ? plural(n, 'time') + ' open' : 'no times')) + '"><b>' + dd.getDate() + '</b>' + (first && inR ? '<small>' + U.fmt.short(d).split(' ')[0] + '</small>' : '') + (n ? '<i></i>' : '') + '</button>';
    }
    return h + '</div></div>';
  }
  function timesHtml() {
    if (!sel.type) return ''; if (!sel.date) return '<p class="muted">Pick a day to see the times.</p>';
    var s = T.slots(m.id, sel.type, sel.date, ign);
    return '<div class="bk-times" role="group" aria-label="Times on ' + U.esc(U.fmt.short(sel.date)) + '">' + s.map(function (tm) { return '<button type="button" class="bk-time" data-time="' + tm + '" aria-pressed="' + (sel.time === tm) + '">' + T.clock(tm) + '</button>'; }).join('') + '</div>';
  }
  function sumHtml() {
    var t = typeOf(sel.type), ready = t && sel.date && sel.time, clash = t && !moving ? T.freeClash(m.id, t.id) : null;
    if (!ready) return '<div class="eyebrow">Your booking</div><p class="muted" style="margin:6px 0 0">Choose a session, a day and a time to continue.</p>';
    var rule = t.price > 0 ? 'Cancel at least 24 hours before for a full refund. After that, there is no refund.' : 'Free to cancel any time before it starts.';
    return '<div class="eyebrow">Your booking</div><dl class="bk-sum__dl"><dt>Session</dt><dd>' + U.esc(t.name) + ', ' + t.mins + ' min</dd><dt>With</dt><dd>' + U.esc(m.name) + '</dd><dt>When</dt><dd>' + U.esc(T.range(sel.date, sel.time, t.mins)) + '</dd><dt>Price</dt><dd><b>' + (t.price ? '$' + t.price + '</b> (' + (moving ? 'already paid' : 'charged when you confirm') + ')' : 'Free</b>') + '</dd></dl>' +
      '<p class="hint" style="margin:8px 0 12px">' + rule + '</p>' +
      (clash ? '<div class="callout callout--live" style="margin-bottom:var(--s-3)">' + U.i('circle-alert') + '<div>You already have a free session with ' + U.esc(m.name) + ' on ' + U.esc(U.fmt.short(clash.date)) + '. Free sessions are one at a time per mentor. Cancel it first, or pick a paid session.</div></div>' : '') +
      '<button type="button" class="btn btn--primary btn--lg" id="confirm"' + (clash || busy ? ' disabled' : '') + (busy ? ' aria-busy="true"' : '') + '>' + (moving ? 'Confirm new time' : t.price ? 'Pay $' + t.price + ' and book' : 'Book this session') + '</button>' +
      (t.price && !moving ? '<p class="hint" style="margin:8px 0 0">Demo: nobody is charged. The real app takes the payment here, then confirms the booking.</p>' : '');
  }
  function successHtml() {
    var b = done, t = b;
    return '<div class="bk-done" role="status">' + '<span class="bk-done__ico">' + U.i('calendar-check') + '</span><h1 class="page-title" style="font-size:var(--fs-6)">' + (b.moved ? 'Your session is moved' : 'You are booked') + '</h1>' +
      '<p class="muted" style="margin:6px 0 var(--s-5)">' + U.esc(b.name) + ' with ' + U.esc(m.name) + '</p><dl class="bk-sum__dl bk-done__dl"><dt>When</dt><dd>' + U.esc(T.range(b.date, b.time, b.mins)) + '</dd><dt>Price</dt><dd>' + (b.price ? '$' + b.price + ' paid (demo)' : 'Free') + '</dd><dt>Meeting link</dt><dd>Appears in My sessions 10 minutes before it starts</dd></dl>' +
      '<div class="row row--wrap row--tight" style="margin-top:var(--s-5)"><button type="button" class="btn btn--primary" id="ics">' + U.i('calendar-plus') + 'Add to calendar</button><a class="btn" href="mentoring.php">' + U.i('calendar-days') + 'See my sessions</a><a class="btn btn--ghost" href="mentor.php?m=' + m.id + '">Book another</a></div></div>';
  }
  function step(n, title, body, hint) { return '<section class="bk-step"><h2 class="bk-step__h"><span class="bk-n">' + n + '</span>' + title + '</h2>' + body + (hint ? '<div class="hint" style="margin-top:8px">' + hint + '</div>' : '') + '</section>'; }

  function paint(keepFocus) {
    var host = document.getElementById('main1');
    if (done) { host.innerHTML = successHtml(); U.icons(); return; }
    host.innerHTML = '<h1 class="page-title bk-title">' + (moving ? 'Reschedule your session' : 'Book a session with ' + U.esc(m.name)) + '</h1>' +
      (moving ? '<div class="callout" style="margin-bottom:var(--s-4)">' + U.i('calendar-clock') + '<div>You are moving <b>' + U.esc(moving.name) + '</b> from ' + U.esc(T.range(moving.date, moving.time, moving.mins)) + '. Pick a new time below. Your payment stays as it is.</div></div>' : '') +
      step(1, 'Choose a session', typesHtml()) + step(2, 'Pick a day', '<div id="cal">' + calHtml() + '</div>', 'All times are Eastern Time (ET).') + step(3, 'Pick a time', '<div id="times">' + timesHtml() + '</div>') +
      (moving ? '' : step(4, 'What would you like to cover? <span class="muted" style="font-weight:400">(optional)</span>', '<label class="sr-only" for="topic">What would you like to cover</label><textarea class="textarea" id="topic" maxlength="280" placeholder="A question, a draft you want read, or where you are stuck. It helps your mentor prepare." style="min-height:84px">' + U.esc(topic) + '</textarea><div class="row row--between hint"><span>Only your mentor sees this.</span><span class="mono" id="topicN">' + topic.length + '/280</span></div>')) +
      '<div class="panel bk-sum" id="sum">' + sumHtml() + '</div>';
    U.icons();
    if (keepFocus) { var f = U.$(keepFocus); if (f) f.focus({ preventScroll: true }); }
  }
  function repaintParts(focus) { document.getElementById('cal').innerHTML = calHtml(); document.getElementById('times').innerHTML = timesHtml(); document.getElementById('sum').innerHTML = sumHtml(); U.icons(); if (focus) { var f = U.$(focus); if (f) f.focus({ preventScroll: true }); } }

  document.getElementById('main1').addEventListener('click', function (e) {
    var ty = e.target.closest('.bk-type input'), dy = e.target.closest('[data-day]'), tm = e.target.closest('[data-time]');
    if (ty && !moving) { sel.type = ty.value; sel.date = null; sel.time = null; paint('.bk-type.is-on input'); U.$$('.bk-type').forEach(function (l) { l.classList.toggle('is-on', l.querySelector('input').checked); }); }
    else if (dy) { sel.date = dy.dataset.day; sel.time = null; repaintParts('[data-day="' + sel.date + '"]'); }
    else if (tm) { sel.time = tm.dataset.time; U.$$('[data-time]').forEach(function (b) { b.setAttribute('aria-pressed', String(b === tm)); }); document.getElementById('sum').innerHTML = sumHtml(); U.icons(); }
    else if (e.target.closest('#confirm')) confirm();
    else if (e.target.closest('#ics')) {
      try { var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([T.ics(done)], { type: 'text/calendar' })); a.download = 'mentoring-session.ics'; document.body.appendChild(a); a.click(); a.remove(); U.toast('Calendar file downloaded', { icon: 'calendar-plus' }); } catch (err) { U.toast('Your browser blocked the download', { icon: 'circle-alert' }); }
    }
  });
  document.getElementById('main1').addEventListener('input', function (e) { if (e.target.id === 'topic') { topic = e.target.value; document.getElementById('topicN').textContent = topic.length + '/280'; } });

  function confirm() {
    var t = typeOf(sel.type); if (!t || !sel.date || !sel.time || busy) return;
    if (T.slots(m.id, t.id, sel.date, ign).indexOf(sel.time) < 0) { U.toast('That time was just taken. Pick another.', { icon: 'circle-alert' }); sel.time = null; repaintParts(); return; }
    if (!moving && T.freeClash(m.id, t.id)) return;
    busy = true; document.getElementById('sum').innerHTML = sumHtml(); U.icons();
    setTimeout(function () {
      done = moving ? T.reschedule(moving.id, sel.date, sel.time) : T.book(m.id, t.id, sel.date, sel.time, topic.trim());
      busy = false; paint(); window.scrollTo({ top: 0 }); U.toast(moving ? 'Session moved' : t.price ? 'Booked. Paid $' + t.price + ' (demo).' : 'Booked', { icon: 'calendar-check' });
      var h = U.$('.bk-done .page-title'); if (h) { h.tabIndex = -1; h.focus(); }
    }, t.price && !moving ? 900 : 250);
  }
  paint();
})();
