/* Staff: announcements. Write a message to students, choose who gets it, send it now or later.
   It shows in the bell at the top of the student pages, and optionally goes by email. */
(function () {
  'use strict';
  var M = MOCK, U = UW, A = AN;
  U.shell({ role: 'staff', active: 'announcements', crumbs: [['Announcements']] });

  var NOW = M.TODAY + 'T18:40';                                       // the demo's "now": Dec 7, 6:40 pm (same as Analytics "updated")
  var COURSES = A.COURSE_ORDER.filter(function (c) { return A.cohorts.some(function (s) { return s.c === c; }); });
  var FROM = ['Course team', M.STAFF.name];
  var SELL = M.sellable();                                              // courses a button can sell
  var PHOTOS = [['step1-crash', 'Step 1 Crash Course'], ['step2-crash', 'Step 2 CK Crash Course'], ['step3-crash', 'Step 3 Crash Course'], ['step1-plan', 'Step 1 Study Plan Workshop'], ['interview-prep', 'Interview Prep Intensive'], ['eras-cv', 'CV and ERAS Masterclass'], ['research-wise', 'Research Wise']].map(function (p) { return { src: 'assets/img/courses/' + p[0] + '.webp', from: p[1] }; });
  function courseImage(id) { var c = M.getProduct(id); return c && c.photo ? c.photo : null; }
  var plural = function (n, w) { return V(n) + ' ' + w + (n === 1 ? '' : /x$/.test(w) ? 'es' : 's'); };
  function V(n) { return Math.round(n).toLocaleString('en-US'); }
  function cName(id) { var c = M.getCourse(id); return c ? c.short : id; }
  function cohortsOf(course) { return A.cohorts.filter(function (s) { return s.c === course; }).sort(function (a, b) { return (b.start || 0) - (a.start || 0); }); }

  /* ---------- who it reaches ---------- */
  var TOTAL = A.cohorts.reduce(function (t, s) { return t + s.n; }, 0), EVERYONE = TOTAL - Math.round(TOTAL * 0.028);   // people with more than one course count once
  function quietList() { return A.quiet({ course: 'all', cohort: 'all' }); }
  function reach(au) {
    if (au.kind === 'all') return EVERYONE;
    if (au.kind === 'quiet') return quietList().length;
    return cohortsOf(au.course).filter(function (s) { return !au.cohorts || !au.cohorts.length || au.cohorts.indexOf(s.h) > -1; }).reduce(function (t, s) { return t + s.n; }, 0);
  }
  function audText(au) {
    if (au.kind === 'all') return 'Everyone';
    if (au.kind === 'quiet') return 'Students who have gone quiet';
    var all = cohortsOf(au.course), pick = au.cohorts && au.cohorts.length ? all.filter(function (s) { return au.cohorts.indexOf(s.h) > -1; }) : null;
    if (!pick || pick.length === all.length) return cName(au.course) + ', all cohorts';
    return cName(au.course) + ', ' + (pick.length <= 2 ? pick.map(function (s) { return s.cohort.label; }).join(' and ') : pick.length + ' cohorts');
  }
  function fmtTs(ts) {
    var h = +ts.slice(11, 13), m = ts.slice(14, 16);
    return U.fmt.short(ts.slice(0, 10)) + ', ' + (h % 12 || 12) + ':' + m + ' ' + (h < 12 ? 'am' : 'pm');
  }
  function stats(a) {
    var h = M.hash(a.id), n = reach(a.audience);
    return { n: n, seen: 58 + h % 27, mail: a.email ? 36 + (h >> 4) % 24 : null, click: a.cta ? 4 + (h >> 8) % 12 : null };
  }

  /* ---------- saving (browser only) ---------- */
  function persist(a, patch) {
    if (a.isNew) { var made = U.store.get('annNew', []); made.forEach(function (r) { if (r.id === a.id) Object.keys(patch).forEach(function (k) { r[k] = patch[k]; }); }); U.store.set('annNew', made); }
    else { var mods = U.store.get('annMod', {}); mods[a.id] = mods[a.id] || {}; Object.keys(patch).forEach(function (k) { mods[a.id][k] = patch[k]; }); U.store.set('annMod', mods); }
    M.reloadAnnouncements();
  }
  function removeAnn(a) {
    if (a.isNew) U.store.set('annNew', U.store.get('annNew', []).filter(function (r) { return r.id !== a.id; }));
    else { var mods = U.store.get('annMod', {}); mods[a.id] = { deleted: true }; U.store.set('annMod', mods); }
    M.reloadAnnouncements();
  }
  function create(rec) { var made = U.store.get('annNew', []); made.push(rec); U.store.set('annNew', made); M.reloadAnnouncements(); }
  function byId(id) { return M.ANNOUNCEMENTS.filter(function (a) { return a.id === id; })[0] || null; }

  /* ---------- page ---------- */
  var page = document.getElementById('page');
  var st = { filter: 'all' }, openIds = {}, view = 'list', d = null, confirm = null, editing = null, errsShown = false;

  function listOrder() {
    var rank = { scheduled: 0, draft: 1, sent: 2 };
    return M.ANNOUNCEMENTS.slice().sort(function (a, b) { if (rank[a.status] !== rank[b.status]) return rank[a.status] - rank[b.status]; return a.status === 'scheduled' ? (a.ts < b.ts ? -1 : 1) : (b.ts || '') < (a.ts || '') ? -1 : 1; });
  }
  function whenText(a) { return a.status === 'sent' ? 'Sent ' + fmtTs(a.ts) : a.status === 'scheduled' ? 'Sends ' + fmtTs(a.ts) : 'Not sent'; }
  function badge(a) { return a.status === 'sent' ? '<span class="badge badge--ok">Sent</span>' : a.status === 'scheduled' ? '<span class="badge badge--accent">' + U.i('calendar-clock', 'lucide--sm') + 'Scheduled</span>' : '<span class="badge">Draft</span>'; }
  function channels(a) { return '<span class="ann__ch" aria-label="' + (a.email ? 'In the bell and by email' : 'In the bell only') + '">' + U.i('bell', 'lucide--sm') + (a.email ? U.i('mail', 'lucide--sm') : '') + '</span>'; }

  /* ---------- list view ---------- */
  function renderList() {
    view = 'list'; d = null; confirm = null;
    var all = listOrder(), counts = { all: all.length, sent: 0, scheduled: 0, draft: 0 }; all.forEach(function (a) { counts[a.status]++; });
    var show = all.filter(function (a) { return st.filter === 'all' || a.status === st.filter; });
    page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Announcements</h1><p class="page-sub">Messages students see in the bell at the top of every page, and by email if you choose.</p></div><div class="row row--tight"><button type="button" class="btn btn--primary" id="newAnn">' + U.i('megaphone') + 'New announcement</button></div></div>' +
      '<div class="row row--tight row--wrap" style="margin-bottom:var(--s-4)" id="chips" role="group" aria-label="Filter">' + [['all', 'All'], ['sent', 'Sent'], ['scheduled', 'Scheduled'], ['draft', 'Drafts']].filter(function (x) { return x[0] === 'all' || counts[x[0]] || st.filter === x[0]; }).map(function (x) { return '<button type="button" class="chip" data-f="' + x[0] + '" aria-pressed="' + (st.filter === x[0]) + '">' + x[1] + ' <span class="n">' + counts[x[0]] + '</span></button>'; }).join('') + '</div>' +
      (all.length ? (show.length ? '<ul class="ann-list panel" id="list">' + show.map(item).join('') + '</ul>' : '<div class="empty">' + U.i('inbox') + '<h3>Nothing here</h3><p>No ' + (st.filter === 'draft' ? 'drafts' : st.filter) + ' announcements.</p><button type="button" class="btn" data-f="all">Show all</button></div>')
        : '<div class="empty">' + U.i('megaphone') + '<h3>No announcements yet</h3><p>Tell students about a new cohort, a fixed recording or a schedule change.</p><button type="button" class="btn btn--primary" id="newAnn2">Write the first one</button></div>');
    U.icons();
  }
  function item(a) {
    var open = !!openIds[a.id], s = a.status === 'sent' ? stats(a) : null, n = reach(a.audience);
    var h = '<li class="ann' + (open ? ' is-open' : '') + '" data-id="' + a.id + '"><button type="button" class="ann__head" aria-expanded="' + open + '" aria-controls="ad-' + a.id + '"><span class="ann__main"><span class="ann__t truncate">' + U.esc(a.title) + '</span><span class="ann__meta truncate">' + U.esc(audText(a.audience)) + ' &middot; ' + plural(n, 'student') + (a.cta ? ' &middot; Button: ' + U.esc(a.cta.label) : '') + '</span></span><span class="ann__when">' + U.esc(whenText(a)) + '</span>' + channels(a) + badge(a) + U.i('chevron-down', 'ann__chev') + '</button>';
    if (open) {
      h += '<div class="ann__body" id="ad-' + a.id + '"><p class="ann__msg">' + U.esc(a.body) + '</p><div class="muted" style="font-size:12.5px">From ' + U.esc(a.by) + '</div>' +
        (s ? '<div class="pf-stats ann__stats' + (s.click != null ? ' pf-stats--4' : '') + '"><div><b>' + V(s.n) + '</b><span>students reached</span></div><div><b>' + (a.isNew ? '--' : s.seen + '%') + '</b><span>' + (a.isNew ? 'seen in the bell (just sent)' : 'saw it in the bell') + '</span></div><div><b>' + (s.mail == null ? '--' : a.isNew ? '--' : s.mail + '%') + '</b><span>' + (s.mail == null ? 'no email sent' : 'opened the email') + '</span></div>' + (s.click != null ? '<div><b>' + (a.isNew ? '--' : s.click + '%') + '</b><span>clicked the button</span></div>' : '') + '</div>' : '') +
        '<div class="row row--wrap row--tight" style="margin-top:var(--s-4)" data-for="' + a.id + '">' +
        (a.status === 'sent' ? '<button type="button" class="btn btn--sm" data-act="again">' + U.i('copy', 'lucide--sm') + 'Send again as new</button>' : '') +
        (a.status !== 'sent' ? '<button type="button" class="btn btn--sm" data-act="edit">' + U.i('pencil', 'lucide--sm') + 'Edit</button>' : '') +
        (a.status === 'scheduled' ? '<button type="button" class="btn btn--sm" data-act="unschedule">' + U.i('calendar-x', 'lucide--sm') + 'Cancel send</button>' : '') +
        (a.status !== 'sent' ? '<button type="button" class="btn btn--sm btn--danger" data-act="delete">' + U.i('trash-2', 'lucide--sm') + 'Delete</button>' : '') + '</div></div>';
    }
    return h + '</li>';
  }
  page.addEventListener('click', function (e) {
    if (view !== 'list') return;
    var f = e.target.closest('[data-f]'); if (f) { st.filter = f.dataset.f; renderList(); var nf = U.$('#chips [data-f="' + st.filter + '"]'); if (nf) nf.focus(); return; }
    if (e.target.closest('#newAnn, #newAnn2')) { openComposer(null); return; }
    var head = e.target.closest('.ann__head'); if (head) { var id = head.closest('.ann').dataset.id; openIds[id] = !openIds[id]; renderList(); var again = U.$('.ann[data-id="' + id + '"] .ann__head'); if (again) again.focus(); return; }
    var act = e.target.closest('[data-act]'); if (!act) return;
    var box = act.closest('[data-for]'), a = byId(box.dataset.for), what = act.dataset.act;
    if (what === 'edit') openComposer(a);
    else if (what === 'again') { var c = fromAnn(a); c.id = null; c.when = 'now'; openComposer(null, c); U.toast('Copied. Change what you need, then send it.', { icon: 'copy' }); }
    else if (what === 'unschedule') { persist(a, { status: 'draft', ts: null }); renderList(); openIds[a.id] = true; renderList(); U.toast('Cancelled. It is a draft again and will not be sent.', { icon: 'calendar-x' }); }
    else if (what === 'delete') {
      box.innerHTML = '<span style="font-size:var(--fs-3)">Delete this ' + (a.status === 'draft' ? 'draft' : 'scheduled announcement') + '?</span><button type="button" class="btn btn--sm btn--danger" data-act="delyes">Delete</button><button type="button" class="btn btn--sm btn--ghost" data-act="delno">Cancel</button>'; box.querySelector('[data-act="delno"]').focus();
    }
    else if (what === 'delno') { renderList(); var h2 = U.$('.ann[data-id="' + a.id + '"] .ann__head'); if (h2) h2.focus(); }
    else if (what === 'delyes') { removeAnn(a); delete openIds[a.id]; renderList(); U.toast('Deleted', { icon: 'trash-2' }); var nb = document.getElementById('newAnn'); if (nb) nb.focus(); }
  });

  /* ---------- composer ---------- */
  function blank() { return { id: null, title: '', body: '', by: FROM[0], kind: 'all', course: COURSES[0], cohorts: [], email: false, when: 'now', date: M.addDays(M.TODAY, 1), time: '09:00', ctaOn: false, ctaType: 'course', ctaCourse: SELL.length ? SELL[0].id : '', ctaUrl: '', ctaLabel: '', image: null, imageAuto: true }; }
  function fromAnn(a) {
    var au = a.audience, o = blank(); o.id = a.id; o.title = a.title; o.body = a.body; o.by = a.by; o.kind = au.kind; o.email = !!a.email;
    if (au.kind === 'course') { o.course = au.course; o.cohorts = au.cohorts ? au.cohorts.slice() : []; }
    if (a.cta) { o.ctaOn = true; o.ctaType = a.cta.type; if (a.cta.type === 'course') o.ctaCourse = a.cta.course; else o.ctaUrl = a.cta.url; o.ctaLabel = a.cta.label || ''; }
    o.image = a.image || null; o.imageAuto = !a.image || !!(a.cta && a.cta.type === 'course' && courseImage(a.cta.course) === a.image);
    if (a.status === 'scheduled' && a.ts) { o.when = 'later'; o.date = a.ts.slice(0, 10); o.time = a.ts.slice(11, 16); }
    return o;
  }
  function ctaFields() {
    return '<div class="aud-sub" style="margin-top:var(--s-3)"><div class="seg" role="group" aria-label="The button goes to" style="align-self:flex-start"><button type="button" data-ctat="course" aria-pressed="' + (d.ctaType === 'course') + '">A course or resource</button><button type="button" data-ctat="url" aria-pressed="' + (d.ctaType === 'url') + '">A web page</button></div>' +
      (d.ctaType === 'course' ? '<div class="field" style="max-width:440px"><label for="a-ccourse">Course or resource</label><select class="select" id="a-ccourse">' + SELL.map(function (c) { return '<option value="' + c.id + '"' + (c.id === d.ctaCourse ? ' selected' : '') + '>' + U.esc(c.short || c.title) + ' (' + U.money(c.price) + ')</option>'; }).join('') + '</select><div class="hint">Students who already own it see "Open course" instead. A running sale shows its lower price on the card automatically. Textbooks and other resources work too.</div></div>'
        : '<div class="field" style="max-width:520px"><label for="a-curl">Web address</label><input class="input" id="a-curl" type="url" inputmode="url" placeholder="https://usmlewise.com/..." value="' + U.esc(d.ctaUrl) + '" aria-describedby="e-cta"></div>') + err('cta') +
      '<div class="field" style="max-width:280px"><label for="a-clabel">Button text</label><input class="input" id="a-clabel" maxlength="24" autocomplete="off" placeholder="' + (d.ctaType === 'course' ? (M.getResource(d.ctaCourse) ? 'View resource' : 'View course') : 'Learn more') + '" value="' + U.esc(d.ctaLabel) + '"></div></div>';
  }
  function imgTiles() {
    return '<button type="button" class="nc-photo nc-photo--card" data-img="" aria-pressed="' + !d.image + '"><span class="nc-photo__card">No picture</span></button>' + PHOTOS.map(function (p) { return '<button type="button" class="nc-photo" data-img="' + p.src + '" aria-pressed="' + (d.image === p.src) + '" aria-label="Photo used by ' + U.esc(p.from) + '"><img src="' + U.photoSrc(p.src) + '" alt="" loading="lazy"></button>'; }).join('');
  }
  function ctaObj() {
    if (!d.ctaOn) return null; var label = d.ctaLabel.trim() || (d.ctaType === 'course' ? (M.getResource(d.ctaCourse) ? 'View resource' : 'View course') : 'Learn more');
    return d.ctaType === 'course' ? { type: 'course', course: d.ctaCourse, label: label } : { type: 'url', url: d.ctaUrl.trim(), label: label };
  }
  function audienceOf() { return d.kind === 'course' ? { kind: 'course', course: d.course, cohorts: d.cohorts.length ? d.cohorts.slice() : null } : { kind: d.kind }; }
  function whenTs() { return d.when === 'later' ? d.date + 'T' + d.time : NOW; }
  function openComposer(a, base) {
    editing = a; d = base || (a ? fromAnn(a) : blank()); view = 'compose'; confirm = null; errsShown = false;
    var u = new URL(location.href); u.hash = a ? '' : '#new'; history.replaceState(null, '', u.pathname + u.search + u.hash);
    renderCompose(); window.scrollTo(0, 0); document.getElementById('a-title').focus();
  }
  function leaveComposer() { var u = new URL(location.href); u.hash = ''; history.replaceState(null, '', u.pathname + u.search); renderList(); var nb = document.getElementById('newAnn'); if (nb) nb.focus(); }
  function err(id) { return '<div class="nc-err" id="e-' + id + '" aria-live="polite"></div>'; }
  function opt(kind, icon, t, desc, n) {
    return '<button type="button" class="nc-opt aud" role="radio" data-kind="' + kind + '" aria-checked="' + (d.kind === kind) + '"><span class="nc-opt__ico">' + U.i(icon) + '</span><span class="grow"><span class="nc-opt__t">' + t + '</span><span class="nc-opt__d">' + desc + '</span></span><span class="aud__n" aria-hidden="true">' + (n == null ? '' : V(n)) + '</span></button>';
  }
  function renderCompose() {
    var q = quietList().length, cs = cohortsOf(d.course);
    page.innerHTML = '<div class="page-head"><div><h1 class="page-title">' + (editing ? 'Edit announcement' : 'New announcement') + '</h1><p class="page-sub">Write it, choose who it is for, and see how students will get it.</p></div></div>' +
      '<div class="nc-grid"><div class="nc-main"><section class="panel" aria-label="Announcement"><div class="panel--pad nc-body" style="padding-top:var(--s-6)">' +
      '<div class="field"><label for="a-title">Title</label><input class="input" id="a-title" maxlength="80" autocomplete="off" value="' + U.esc(d.title) + '" placeholder="For example: December cohort starts tomorrow" aria-describedby="e-title"><div class="row row--between hint"><span>Shown in bold in the bell, and as the email subject.</span><span class="mono" id="tN">' + d.title.length + '/80</span></div>' + err('title') + '</div>' +
      '<div class="field"><label for="a-body">Message</label><textarea class="textarea" id="a-body" rows="6" maxlength="600" placeholder="What students need to know, in a few lines." aria-describedby="e-body" style="min-height:140px">' + U.esc(d.body) + '</textarea><div class="row row--between hint"><span>Plain text. The bell shows all of it, so keep it short.</span><span class="mono" id="bN">' + d.body.length + '/600</span></div>' + err('body') + '</div>' +
      '<div class="field"><label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="a-cta" style="margin-top:2px"' + (d.ctaOn ? ' checked' : '') + '><span style="font-size:var(--fs-3)"><b>Add a button</b><span class="hint" style="display:block">Send students to a course or a web page. This is how to sell something: an offer card with the price and a button.</span></span></label>' + (d.ctaOn ? ctaFields() : '') + '</div>' +
      '<div class="field"><span class="label" id="imgL">Picture <span class="muted" style="font-weight:400">(optional)</span></span><div class="nc-photos" role="group" aria-labelledby="imgL" id="imgs">' + imgTiles() + '</div><div class="hint">Shown on the Announcements page. With a course button the course photo is chosen for you.</div></div>' +
      '<div class="field" style="max-width:320px"><label for="a-by">Sent from</label><select class="select" id="a-by">' + FROM.map(function (n) { return '<option' + (n === d.by ? ' selected' : '') + '>' + U.esc(n) + '</option>'; }).join('') + '</select></div>' +
      '<hr class="divider" style="margin:var(--s-2) 0">' +
      '<div class="field"><span class="label" id="audL">Who is it for</span><div class="nc-opts aud-opts" role="radiogroup" aria-labelledby="audL">' +
        opt('all', 'users', 'Everyone', 'Every student, counted once even if they have several courses.', EVERYONE) +
        opt('course', 'library', 'One course', 'Everyone in a course, or only some of its cohorts.', d.kind === 'course' ? reach(audienceOf()) : null) +
        opt('quiet', 'user-round-x', 'Students who have gone quiet', 'Stalled or idle for weeks. A gentle nudge to come back.', q) + '</div>' +
        (d.kind === 'course' ? '<div class="aud-sub"><div class="field" style="max-width:320px"><label for="a-course">Course</label><select class="select" id="a-course">' + COURSES.map(function (c) { return '<option value="' + c + '"' + (c === d.course ? ' selected' : '') + '>' + U.esc(cName(c)) + '</option>'; }).join('') + '</select></div>' +
          (cs.length > 1 ? '<div class="field"><span class="label" id="cohL">Cohorts <span class="muted" style="font-weight:400">(none ticked means all of them)</span></span><div class="aud-cohorts" role="group" aria-labelledby="cohL">' + cs.map(function (s) { return '<label class="check"><input type="checkbox" data-coh="' + s.h + '"' + (d.cohorts.indexOf(s.h) > -1 ? ' checked' : '') + '><span>' + U.esc(s.cohort.label) + ' <span class="muted">' + V(s.n) + '</span></span></label>'; }).join('') + '</div></div>' : '') + '</div>' : '') +
        (d.kind === 'quiet' ? '<div class="aud-sub muted" style="font-size:var(--fs-3)">Under 25% complete and idle for 5 days or more, or idle for 3 weeks. <a href="analytics.php#cohorts">See who they are</a>.</div>' : '') +
        '<div class="aud-reach" id="reach" role="status"></div>' + err('aud') + '</div>' +
      '<hr class="divider" style="margin:var(--s-2) 0">' +
      '<div class="field"><span class="label">How it reaches them</span><div class="stack" style="gap:var(--s-3)"><label class="row row--tight" style="align-items:flex-start"><input type="checkbox" class="check-ro" checked disabled aria-label="In the bell, always on"><span style="font-size:var(--fs-3)"><b>In the bell</b> on every page<span class="hint" style="display:block">Always on. Students see a dot until they open it.</span></span></label>' +
        '<label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="a-email" style="margin-top:2px"' + (d.email ? ' checked' : '') + '><span style="font-size:var(--fs-3)"><b>Also send by email</b><span class="hint" style="display:block" id="mailHint"></span></span></label></div></div>' +
      '<div class="field"><span class="label" id="whenL">When</span><div class="seg" role="group" aria-labelledby="whenL" style="align-self:flex-start"><button type="button" data-when="now" aria-pressed="' + (d.when === 'now') + '">Send now</button><button type="button" data-when="later" aria-pressed="' + (d.when === 'later') + '">Schedule</button></div>' +
        (d.when === 'later' ? '<div class="pf-row2" style="max-width:360px;margin-top:var(--s-2)"><div class="field"><label for="a-date" class="sr-only">Date</label><input class="input" id="a-date" type="date" min="' + M.TODAY + '" value="' + d.date + '" aria-label="Date" aria-describedby="e-when"><div class="hint">Date</div></div><div class="field"><label for="a-time" class="sr-only">Time</label><input class="input" id="a-time" type="time" value="' + d.time + '" aria-label="Time" aria-describedby="e-when"><div class="hint">Time, US Eastern</div></div></div>' : '') + err('when') + '</div>' +
      '</div><div class="nc-foot" id="foot"></div></section></div>' +
      '<aside class="nc-side" aria-labelledby="pvH"><div class="eyebrow" id="pvH">How students get it</div><div id="pv"></div></aside></div>';
    U.icons(); paintPreview(); paintReach(); paintFoot();
  }
  function paintReach() {
    var au = audienceOf(), n = reach(au), box = document.getElementById('reach'); if (!box) return;
    box.innerHTML = U.i('users', 'lucide--sm') + '<span>Reaches <b>' + plural(n, 'student') + '</b>: ' + U.esc(audText(au)) + '.</span>';
    var mh = document.getElementById('mailHint'); if (mh) mh.textContent = 'Goes to ' + plural(n, 'inbox') + '. Email cannot be recalled once it is sent.';
    var cn = U.$('.aud[data-kind="course"] .aud__n'); if (cn) cn.textContent = d.kind === 'course' ? V(n) : '';
    U.icons();
  }
  function paintPreview() {
    var t = d.title.trim() || 'Your title', b = d.body.trim() || 'Your message appears here, exactly as written.', date = d.when === 'later' ? d.date : M.TODAY;
    document.getElementById('pv').innerHTML = '<div class="bell-prev"><div class="bell-prev__head">' + U.i('bell', 'lucide--sm') + 'In the bell</div><div class="notif__item is-unread" style="border-radius:0 0 var(--r-md) var(--r-md)"><div class="eyebrow">' + U.esc(U.fmt.short(date)) + ' &middot; ' + U.esc(d.by) + '<span class="notif__dot" title="New"></span></div><div class="notif__t">' + U.esc(t) + '</div><p class="muted" style="white-space:pre-wrap">' + U.esc(b) + '</p></div></div>' +
      (d.email ? '<div class="bell-prev" style="margin-top:var(--s-4)"><div class="bell-prev__head">' + U.i('mail', 'lucide--sm') + 'Email</div><div class="mail-prev"><div class="muted" style="font-size:12.5px">From ' + U.esc(d.by) + ', USMLE Wise</div><div style="font-weight:600;margin:2px 0 8px">' + U.esc(t) + '</div><p class="muted" style="margin:0;white-space:pre-wrap;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden">' + U.esc(b) + '</p><span class="btn btn--sm" style="margin-top:12px;pointer-events:none">Open the platform</span></div></div>' : '') +
      '<div class="bell-prev" style="margin-top:var(--s-4)"><div class="bell-prev__head">' + U.i('megaphone', 'lucide--sm') + 'On the Announcements page</div><div class="news-prev" inert>' + U.newsCard({ title: t, body: b, by: d.by, date: date, image: d.image, cta: d.ctaOn ? (d.ctaType === 'url' ? { type: 'url', url: d.ctaUrl.trim() || 'https://', label: d.ctaLabel.trim() || 'Learn more' } : ctaObj()) : null }, { preview: true, isNew: true }) + '</div></div>' +
      '<p class="hint">Dates and names are shown the way students will see them.</p>'; U.icons();
  }
  function paintFoot() {
    var f = document.getElementById('foot'), n = reach(audienceOf());
    if (confirm === 'send') {
      f.innerHTML = '<div class="grow" style="font-size:var(--fs-3)"><b>' + (d.when === 'later' ? 'Schedule for ' + fmtTs(whenTs()) + '?' : 'Send to ' + plural(n, 'student') + ' now?') + '</b> ' + (d.when === 'later' ? 'It goes to ' + plural(n, 'student') + '. You can edit or cancel it until then.' : 'It shows in their bell right away' + (d.email ? ' and goes to ' + plural(n, 'inbox') : '') + '. It cannot be unsent.') + '</div><button type="button" class="btn btn--ghost" id="keep">Keep editing</button><button type="button" class="btn btn--primary" id="sendYes">' + U.i('send') + (d.when === 'later' ? 'Yes, schedule' : 'Yes, send') + '</button>'; return;
    }
    f.innerHTML = '<button type="button" class="btn btn--ghost" id="cancel">Cancel</button><span class="grow"></span><button type="button" class="btn" id="saveDraft">Save draft</button><button type="button" class="btn btn--primary" id="sendBtn">' + U.i(d.when === 'later' ? 'calendar-clock' : 'send') + (d.when === 'later' ? 'Schedule' : 'Send') + ' announcement</button>';
  }
  function validate(forSend) {
    var e = {};
    if (d.title.trim().length < 3) e.title = d.title.trim() ? 'Use at least 3 characters.' : 'Give the announcement a title.';
    if (forSend) {
      if (d.body.trim().length < 10) e.body = d.body.trim() ? 'Write a little more. Students need to know what to do.' : 'Write the message.';
      if (!reach(audienceOf())) e.aud = 'Nobody is in this audience.';
      if (d.ctaOn) { if (d.ctaType === 'url' && !/^https?:\/\/[^\s/]+\.[^\s]+$/.test(d.ctaUrl.trim())) e.cta = 'Use a full web address that starts with https://'; if (d.ctaType === 'course' && !M.getProduct(d.ctaCourse)) e.cta = 'Choose a course or resource.'; }
      if (d.when === 'later') { if (!d.date || !d.time) e.when = 'Choose a date and a time.'; else if (d.date + 'T' + d.time <= NOW) e.when = 'Choose a time in the future. It is ' + fmtTs(NOW) + ' now (US Eastern).'; }
    }
    return e;
  }
  function showErrors(e) {
    U.$$('.nc-err', page).forEach(function (x) { x.textContent = ''; }); U.$$('[aria-invalid="true"]', page).forEach(function (x) { x.removeAttribute('aria-invalid'); });
    var first = null, map = { title: 'a-title', body: 'a-body', cta: d.ctaType === 'url' ? 'a-curl' : 'a-ccourse', aud: null, when: d.when === 'later' ? (d.date ? 'a-time' : 'a-date') : null };
    Object.keys(e).forEach(function (k) { var box = document.getElementById('e-' + k); if (box) box.textContent = e[k]; var el = k === 'aud' ? U.$('.aud[aria-checked="true"]') : document.getElementById(map[k]); if (el) { if (k !== 'aud') el.setAttribute('aria-invalid', 'true'); if (!first) first = el; } });
    if (first) first.focus(); return !first;
  }
  function clearErr(k) { var b = document.getElementById('e-' + k); if (b) b.textContent = ''; }
  function record(status) {
    return { title: d.title.trim(), body: d.body.trim(), by: d.by, ts: status === 'draft' ? null : whenTs(), email: d.email, status: status, audience: audienceOf(), cta: ctaObj(), image: d.image || null };
  }
  function store(status) {
    var rec = record(status);
    if (editing) { persist(editing, rec); return editing.id; }
    rec.id = 'n-' + Date.now().toString(36); create(rec); return rec.id;
  }
  function doneView(id, status) {
    var a = byId(id), n = reach(a.audience), sees = M.annReaches(a, M.STUDENT);
    view = 'done';
    page.innerHTML = '<div class="imp-done panel panel--pad"><span class="imp-done__ico">' + U.i(status === 'scheduled' ? 'calendar-clock' : 'circle-check', 'lucide--xl') + '</span><h1 class="section-title" style="font-size:var(--fs-6)" tabindex="-1" id="doneH">' + (status === 'scheduled' ? 'Scheduled for ' + U.esc(fmtTs(a.ts)) : 'Sent to ' + plural(n, 'student')) + '</h1>' +
      '<p class="muted" style="max-width:46ch;margin:var(--s-2) auto 0;font-size:var(--fs-3)"><b>' + U.esc(a.title) + '</b><br>' + (status === 'scheduled' ? 'It goes to ' + plural(n, 'student') + (a.email ? ' in the bell and by email' : ' in the bell') + '. You can edit or cancel it until then.' : 'It is in the bell now' + (a.email ? ' and on its way to ' + plural(n, 'inbox') : '') + '. Students see a new dot until they open it.') + '</p>' +
      '<div class="row row--wrap row--tight" style="justify-content:center;margin-top:var(--s-5)">' + (status === 'sent' && sees ? '<a class="btn btn--primary" href="' + U.base.student + 'announcements.php">' + U.i('eye') + 'View as a student</a>' : '') + '<button type="button" class="btn' + (status === 'sent' && sees ? '' : ' btn--primary') + '" id="toList">Back to announcements</button><button type="button" class="btn btn--ghost" id="another">Write another</button></div>' +
      (status === 'sent' && !sees ? '<p class="hint" style="margin-top:var(--s-4)">The demo student is not in this audience, so her bell will not show it.</p>' : '') + '</div>';
    U.icons(); window.scrollTo(0, 0); document.getElementById('doneH').focus();
    document.getElementById('toList').addEventListener('click', function () { st.filter = 'all'; openIds[id] = true; leaveComposer(); });
    document.getElementById('another').addEventListener('click', function () { openComposer(null); });
    U.toast(status === 'scheduled' ? 'Scheduled' : 'Sent to ' + plural(n, 'student'), { icon: status === 'scheduled' ? 'calendar-clock' : 'circle-check' });
  }

  page.addEventListener('input', function (e) {
    if (view !== 'compose') return; var t = e.target;
    if (t.id === 'a-title') { d.title = t.value; document.getElementById('tN').textContent = t.value.length + '/80'; clearErr('title'); paintPreview(); }
    else if (t.id === 'a-curl') { d.ctaUrl = t.value; clearErr('cta'); paintPreview(); }
    else if (t.id === 'a-clabel') { d.ctaLabel = t.value; paintPreview(); }
    else if (t.id === 'a-body') { d.body = t.value; document.getElementById('bN').textContent = t.value.length + '/600'; clearErr('body'); paintPreview(); }
  });
  page.addEventListener('change', function (e) {
    if (view !== 'compose') return; var t = e.target;
    if (t.id === 'a-by') { d.by = t.value; paintPreview(); }
    else if (t.id === 'a-cta') { d.ctaOn = t.checked; if (d.ctaOn && d.ctaType === 'course' && d.imageAuto && !d.image) d.image = courseImage(d.ctaCourse); renderCompose(); document.getElementById('a-cta').focus(); }
    else if (t.id === 'a-ccourse') { d.ctaCourse = t.value; clearErr('cta'); var lb = document.getElementById('a-clabel'); if (lb) lb.placeholder = M.getResource(t.value) ? 'View resource' : 'View course'; if (d.imageAuto) { d.image = courseImage(t.value); document.getElementById('imgs').innerHTML = imgTiles(); } paintPreview(); }
    else if (t.id === 'a-course') { d.course = t.value; d.cohorts = []; renderCompose(); document.getElementById('a-course').focus(); }
    else if (t.dataset.coh) { var i = d.cohorts.indexOf(t.dataset.coh); if (t.checked && i < 0) d.cohorts.push(t.dataset.coh); if (!t.checked && i > -1) d.cohorts.splice(i, 1); paintReach(); }
    else if (t.id === 'a-email') { d.email = t.checked; paintPreview(); paintReach(); }
    else if (t.id === 'a-date') { d.date = t.value; clearErr('when'); paintPreview(); }
    else if (t.id === 'a-time') { d.time = t.value; clearErr('when'); }
  });
  page.addEventListener('click', function (e) {
    if (view !== 'compose') return; var b = e.target.closest('button'); if (!b) return; var x = b.dataset;
    if (x.ctat) { d.ctaType = x.ctat; if (d.ctaType === 'course' && d.imageAuto) d.image = courseImage(d.ctaCourse); renderCompose(); U.$('[data-ctat="' + x.ctat + '"]').focus(); }
    else if (x.img != null) { d.image = x.img || null; d.imageAuto = false; document.getElementById('imgs').innerHTML = imgTiles(); var again = U.$('#imgs [data-img="' + x.img + '"]'); if (again) again.focus(); paintPreview(); }
    else if (x.kind) { d.kind = x.kind; clearErr('aud'); renderCompose(); U.$('.aud[data-kind="' + x.kind + '"]').focus(); }
    else if (x.when) { d.when = x.when; renderCompose(); U.$('[data-when="' + x.when + '"]').focus(); }
    else if (b.id === 'cancel') leaveComposer();
    else if (b.id === 'keep') { confirm = null; paintFoot(); document.getElementById('sendBtn').focus(); }
    else if (b.id === 'saveDraft') { if (!showErrors(validate(false))) return; var id = store('draft'); st.filter = 'all'; openIds[id] = true; leaveComposer(); U.toast('Draft saved', { icon: 'circle-check' }); }
    else if (b.id === 'sendBtn') { if (!showErrors(validate(true))) return; confirm = 'send'; paintFoot(); document.getElementById('sendYes').focus(); }
    else if (b.id === 'sendYes') { var status = d.when === 'later' ? 'scheduled' : 'sent'; var id2 = store(status); doneView(id2, status); }
  });
  page.addEventListener('keydown', function (e) {
    if (view === 'compose' && e.key === 'Escape' && confirm === 'send') { confirm = null; paintFoot(); document.getElementById('sendBtn').focus(); }
    if (view === 'compose' && e.target.getAttribute && e.target.getAttribute('role') === 'radio' && (e.key === 'ArrowDown' || e.key === 'ArrowRight' || e.key === 'ArrowUp' || e.key === 'ArrowLeft')) {
      e.preventDefault(); var ks = ['all', 'course', 'quiet'], i = ks.indexOf(d.kind), dd = (e.key === 'ArrowDown' || e.key === 'ArrowRight') ? 1 : -1; d.kind = ks[(i + dd + 3) % 3]; clearErr('aud'); renderCompose(); U.$('.aud[data-kind="' + d.kind + '"]').focus();
    }
  });

  renderList();
  var want = U.qs('edit'); if (want && byId(want) && byId(want).status !== 'sent') openComposer(byId(want));
  else if (location.hash === '#new') openComposer(null);
})();
