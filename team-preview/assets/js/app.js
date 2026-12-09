/* ==========================================================================
   Mastery mockups: app core
   State (localStorage), formatting, shell (sidebar / topbar / bottom nav),
   popovers, toasts, global search, notes panel, shared UI builders.
   Everything is on window.UW. No build step, no modules, works from file://.
   ========================================================================== */
(function () {
  'use strict';
  var M = window.MOCK;
  var UW = window.UW = {};

  /* ---------- tiny helpers ---------- */
  UW.esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  UW.$ = function (sel, root) { return (root || document).querySelector(sel); };
  UW.$$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  UW.el = function (html) { var t = document.createElement('template'); t.innerHTML = html.trim(); return t.content.firstElementChild; };
  UW.i = function (name, cls) { return '<i data-lucide="' + name + '" class="lucide' + (cls ? ' ' + cls : '') + '" aria-hidden="true"></i>'; };
  UW.icons = function () { if (window.lucide) window.lucide.createIcons(); };
  UW.qs = function (k) { return new URLSearchParams(location.search).get(k); };

  /* ---------- storage (safe: private mode / file:// quirks) ---------- */
  var mem = {};
  UW.store = {
    get: function (k, d) { try { var v = localStorage.getItem('uw.' + k); return v == null ? d : JSON.parse(v); } catch (e) { return k in mem ? mem[k] : d; } },
    set: function (k, v) { try { localStorage.setItem('uw.' + k, JSON.stringify(v)); } catch (e) { mem[k] = v; } },
    del: function (k) { try { localStorage.removeItem('uw.' + k); } catch (e) { delete mem[k]; } }
  };
  UW.resetDemo = function () {
    try { Object.keys(localStorage).filter(function (k) { return k.indexOf('uw.') === 0 && k !== 'uw.theme'; }).forEach(function (k) { localStorage.removeItem(k); }); } catch (e) {}
    mem = {};
  };

  /* ---------- formatting ---------- */
  var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  function parts(iso) { var p = iso.split('-'); return { y: +p[0], m: +p[1] - 1, d: +p[2] }; }
  UW.fmt = {
    dur: function (s) { var m = Math.floor(s / 60); if (m < 60) return m + ' min'; var h = Math.floor(m / 60), r = m % 60; return h + ' h' + (r ? ' ' + r + ' min' : ''); },
    hours: function (s) { var h = s / 3600; return (h < 10 ? h.toFixed(1) : Math.round(h)) + ' hrs'; },
    clock: function (s) { s = Math.max(0, Math.floor(s)); var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), x = s % 60; return (h ? h + ':' + String(m).padStart(2, '0') : m) + ':' + String(x).padStart(2, '0'); },
    date: function (iso) { var p = parts(iso); return MONTHS[p.m] + ' ' + p.d + ', ' + p.y; },
    short: function (iso) { var p = parts(iso); return MONTHS[p.m] + ' ' + p.d; },
    range: function (a, b) {
      if (!a) return 'Start any time';
      var x = parts(a), y = parts(b);
      return MONTHS[x.m] + ' ' + x.d + (x.y !== y.y ? ', ' + x.y : '') + ' to ' + (x.m !== y.m ? MONTHS[y.m] + ' ' : '') + y.d + ', ' + y.y;
    }
  };

  /* ---------- progress, cohort selection, last watched ---------- */
  var seed = M.seedProgress();
  UW.progress = {
    all: function () { var o = UW.store.get('progress', {}); var r = {}; var k; for (k in seed) r[k] = seed[k]; for (k in o) r[k] = o[k]; return r; },
    get: function (id) { return UW.progress.all()[id] || { pos: 0, done: false }; },
    set: function (id, v) { var o = UW.store.get('progress', {}); o[id] = { pos: Math.max(0, Math.floor(v.pos || 0)), done: !!v.done }; UW.store.set('progress', o); }
  };
  UW.cohortSel = {
    get: function (courseId) {
      var c = M.getCourse(courseId); if (!c) return null;
      var sel = UW.store.get('cohort.' + courseId, null);
      if (sel && M.getCohort(courseId, sel)) return sel;
      return (M.STUDENT.enrolled[courseId]) || c.cohorts[0].id;
    },
    set: function (courseId, id) { UW.store.set('cohort.' + courseId, id); }
  };
  UW.last = function () {
    var id = UW.store.get('last', 'step1-crash.nov26.d4p2');
    return M.getLesson(id) || M.getLesson('step1-crash.nov26.d4p2');
  };
  UW.setLast = function (id) { UW.store.set('last', id); };

  UW.stats = function (courseId, cohortId) {
    var ls = M.getLessons(courseId, cohortId).filter(function (l) { return l.status === 'published'; });
    var done = 0, total = 0, secLeft = 0, totalSec = 0;
    ls.forEach(function (l) {
      var p = UW.progress.get(l.id); total++; totalSec += l.dur;
      if (p.done) done++; else secLeft += l.dur - (p.pos || 0);
    });
    return { total: total, done: done, pct: total ? Math.round(done / total * 100) : 0, secLeft: secLeft, totalSec: totalSec, all: M.getLessons(courseId, cohortId).length };
  };
  UW.resume = function (courseId, cohortId) {
    var ls = M.getLessons(courseId, cohortId).filter(function (l) { return l.status === 'published'; });
    var started = ls.filter(function (l) { var p = UW.progress.get(l.id); return p.pos > 0 && !p.done; });
    if (started.length) return { lesson: started[0], pos: UW.progress.get(started[0].id).pos, kind: 'resume' };
    var next = ls.filter(function (l) { return !UW.progress.get(l.id).done; })[0];
    if (next) return { lesson: next, pos: 0, kind: UW.progress.get(ls[0].id).done || ls.some(function (l) { return UW.progress.get(l.id).done; }) ? 'next' : 'start' };
    return ls.length ? { lesson: ls[0], pos: 0, kind: 'rewatch' } : null;
  };
  // Keep the same session when switching cohorts: Day 4 Part 2 -> Day 4 Part 2.
  UW.findBySlot = function (courseId, cohortId, slot) {
    var ls = M.getLessons(courseId, cohortId);
    var exact = ls.filter(function (l) { return l.slot === slot; })[0];
    if (exact) return { lesson: exact, exact: true };
    var day = +slot.slice(1).split('p')[0];
    var sameDay = ls.filter(function (l) { return l.day === day; })[0];
    if (sameDay) return { lesson: sameDay, exact: false };
    var before = ls.filter(function (l) { return l.day < day; });
    if (before.length) return { lesson: before[before.length - 1], exact: false };
    return { lesson: ls[0], exact: false };
  };
  UW.lessonUrl = function (id, extra) { return UW.base.student + 'lesson.php?l=' + encodeURIComponent(id) + (extra || ''); };
  UW.courseUrl = function (id) { return UW.base.student + 'course.php?c=' + encodeURIComponent(id); };
  UW.previewUrl = function (id) { return UW.base.student + 'course-preview.php?c=' + encodeURIComponent(id); };
  // Enrolling (free courses for now; paid ones will go through checkout). The course moves from All courses
  // into My courses the next time a page loads, then we open it.
  UW.enroll = function (id) {
    var list = UW.store.get('enrolled', []); if (list.indexOf(id) < 0) list.push(id); UW.store.set('enrolled', list);
    UW.store.set('welcome', { course: id });
    location.href = UW.courseUrl(id);
  };

  /* ---------- UI builders ---------- */
  UW.fileTile = function (t, sm) { return '<span class="ft' + (sm ? ' ft--sm' : '') + '" data-t="' + t + '" aria-hidden="true">' + (t === 'pptx' ? 'PPT' : t === 'docx' ? 'DOC' : t === 'xlsx' ? 'XLS' : t.toUpperCase()) + '</span>'; };
  UW.fileKind = function (t) { return { pdf: 'PDF document', pptx: 'Slides', docx: 'Word document', xlsx: 'Spreadsheet', zip: 'Archive' }[t] || 'File'; };
  UW.thumb = function (l, o) {
    o = o || {}; var p = UW.progress.get(l.id); var pct = p.done ? 100 : Math.min(100, Math.round((p.pos || 0) / l.dur * 100));
    var course = M.getCourse(l.course);
    var label = (course.dayLabel === 'Module' ? 'Module' : 'Day');
    // o.photo: the plain course photo with no text on it (used on Home, where the lesson title sits
    // right beside it); default is the generated title card.
    var photo = o.photo && course.photo;
    return '<div class="thumb' + (photo ? ' thumb--photo thumb--lesson' : '') + '" role="img" aria-label="' + UW.esc(label + ' ' + l.day + ', part ' + l.part) + '">' +
      (photo ? '<img src="' + UW.photoSrc(course.photo) + '" alt="" decoding="async" style="object-position:' + (course.photoPos || '50% 50%') + '"><span class="thumb__scrim"></span>' : '') +
      (photo ? '' : '<div class="thumb__day"><small>' + label + '</small>' + l.day + '</div>' +
        '<div class="thumb__sub">' + UW.esc(l.dayTitle) + ' &middot; Part ' + l.part + '</div>') +
      (o.len === false ? '' : '<span class="thumb__len">' + UW.fmt.clock(l.dur) + '</span>') +
      (o.play === false ? '' : '<div class="thumb__play"><span>' + UW.i('play') + '</span></div>') +
      (o.bar === false || !pct ? '' : '<div class="thumb__bar"><span style="width:' + pct + '%"></span></div>') +
      '</div>';
  };
  // a course photo is a path in assets/, or (a cover uploaded in New course) a data: URL kept in the browser
  UW.photoSrc = function (p) { return /^data:/.test(p) ? p : UW.base.root + p; };
  UW.courseThumb = function (c, cohortId) {
    // A real photo when the course has one (decorative: the card prints the title as text);
    // otherwise the generated title card.
    if (c.photo) return '<div class="thumb thumb--photo"><img src="' + UW.photoSrc(c.photo) + '" alt="" loading="lazy" decoding="async" style="object-position:' + (c.photoPos || '50% 50%') + '"></div>';
    var name = c.short || c.title, size = name.length > 34 ? ' thumb__day--xlong' : name.length > 14 ? ' thumb__day--long' : '';   // long names step down so they never run into the subtitle
    return '<div class="thumb" role="img" aria-label="' + UW.esc(c.title) + '">' +
      '<div class="thumb__day thumb__day--course' + size + '">' + UW.esc(name) + '</div>' +
      '<div class="thumb__sub thumb__sub--course">' + UW.esc(c.exam) + ' &middot; ' + UW.esc(c.format) + '</div></div>';
  };
  // Card for a course the student is enrolled in. Used by My courses and All courses.
  // opts.flag adds an "Enrolled" tag over the photo (All courses, where owned and unowned mix).
  UW.courseCard = function (c, opts) {
    opts = opts || {};
    var cid = UW.cohortSel.get(c.id), h = M.getCohort(c.id, cid), st = UW.stats(c.id, cid), r = UW.resume(c.id, cid);
    var hours = M.getLessons(c.id, cid).reduce(function (a, l) { return a + l.dur; }, 0);
    var open = c.cohorts.filter(function (x) { return x.status === 'open'; }).length;
    return '<article class="ccard">' +
      '<a class="ccard__thumb" href="' + UW.courseUrl(c.id) + '" aria-hidden="true" tabindex="-1">' + UW.courseThumb(c, cid) + (opts.flag ? '<span class="ccard__flag">' + UW.i('check', 'lucide--sm') + 'Enrolled</span>' : '') + '</a>' +
      '<div class="ccard__body">' +
        '<div class="row row--tight"><span class="badge badge--outline">' + UW.esc(c.exam) + '</span><span class="muted" style="font-size:12.5px">' + UW.fmt.hours(hours) + (c.cohorts.length > 1 ? ' &middot; ' + open + ' cohorts' : '') + '</span></div>' +
        '<h2 class="ccard__title"><a href="' + UW.courseUrl(c.id) + '">' + UW.esc(c.title) + '</a></h2>' +
        '<p class="muted ccard__blurb">' + UW.esc(c.blurb) + '</p>' +
        (c.cohorts.length > 1 ? '<div class="ccard__cohort">' + UW.i('calendar-days', 'lucide--sm') + '<span>Last watched: <strong>' + UW.esc(h.label) + '</strong></span></div>' : '') +
        '<div class="crow__prog" style="margin-top:auto"><div class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></div><span class="pct">' + st.pct + '%</span></div>' +
        '<div class="ccard__acts">' + (r
          ? '<a class="btn btn--primary" href="' + UW.lessonUrl(r.lesson.id) + '">' + UW.i('play') + (r.kind === 'resume' ? 'Resume' : r.kind === 'start' ? 'Start' : r.kind === 'rewatch' ? 'Rewatch' : 'Continue') + '</a>'
          : '<a class="btn" href="' + UW.courseUrl(c.id) + '">Open course</a>') + '</div>' +
      '</div></article>';
  };
  // Card for a course the student can buy (All courses). It opens the in-platform overview page, never the website.
  UW.availCard = function (c) {
    var ext = ' href="' + UW.previewUrl(c.id) + '"';
    return '<article class="ccard">' +
      '<a class="ccard__thumb"' + ext + ' aria-hidden="true" tabindex="-1">' + UW.courseThumb(c) + '</a>' +
      '<div class="ccard__body">' +
        '<div class="row row--tight"><span class="badge badge--outline">' + UW.esc(c.exam) + '</span><span class="muted" style="font-size:12.5px">' + (c.hours ? UW.fmt.hours(c.hours * 3600) + ' &middot; ' + c.lessons + ' lessons' : UW.newCourseLine(c)) + '</span></div>' +
        '<h2 class="ccard__title"><a' + ext + '>' + UW.esc(c.title) + '</a></h2>' +
        '<p class="muted ccard__blurb">' + UW.esc(c.blurb) + '</p>' +
        '<div class="ccard__price" style="margin-top:auto">' + UW.priceHtml(c) + '</div>' +
        '<div class="ccard__acts"><a class="btn"' + ext + '>View course</a></div>' +
      '</div></article>';
  };
  // what a course with no recordings yet says instead of its length
  UW.newCourseLine = function (c) {
    var h = c.cohorts && c.cohorts[0];
    if (h && h.start > M.TODAY) return 'Starts ' + UW.fmt.short(h.start) + (c.lessons ? ' &middot; ' + c.lessons + ' lessons' : '');
    return c.lessons ? c.lessons + ' lessons &middot; recordings coming' : 'New course';
  };
  // a locked lesson: 'Opens Dec 8' on a cohort that has not run yet, 'Coming soon' when there is simply no recording yet
  UW.opens = function (l, long) { return l.availableOn ? 'Opens ' + (long ? UW.fmt.date(l.availableOn) : UW.fmt.short(l.availableOn)) : 'Coming soon'; };
  // a coupon or sale's state, as a badge (Promotions and the Sales tab)
  UW.promoBadge = function (st) {
    var m = { active: ['badge badge--ok', 'Active'], scheduled: ['badge badge--outline', 'Scheduled'], ended: ['badge', 'Ended'], paused: ['badge badge--warn', 'Paused'], 'used up': ['badge badge--warn', 'Used up'] }[st] || ['badge', st];
    return '<span class="' + m[0] + '">' + m[1] + '</span>';
  };
  // prices for the student pages: $199, $169.15 (cents only when there are some)
  UW.money = function (n) { return '$' + (n % 1 ? n.toFixed(2) : n); };
  // the price line of a course card: Free, the plain price, or a running sale with the old price crossed out
  UW.priceHtml = function (c) {
    if (c.price === 0) return '<strong class="ccard__price--free">Free</strong><span class="muted">Watch any lesson now</span>';
    var sale = M.saleFor(c.id);
    if (!sale) return '<strong>' + UW.money(c.price) + '</strong>';
    return '<strong>' + UW.money(sale.price) + '</strong><s class="price-was">' + UW.money(c.price) + '</s><span class="sale-tag">' + UW.esc(sale.promo.name) + ', ends ' + UW.fmt.short(sale.promo.end) + '</span>';
  };
  UW.offerText = function (p) { return p.type === 'percent' ? p.value + '% off' : UW.money(p.value) + ' off'; };
  UW.offerWhere = function (p) { if (p.courses === 'all') return 'every course'; var n = p.courses.map(function (id) { var c = M.getCourse(id); return c ? c.short : id; }); return n.length > 2 ? n.length + ' courses' : n.join(' and '); };
  UW.statusBadge = function (l) {
    if (l.status === 'processing') return '<span class="badge badge--warn">' + UW.i('loader') + 'Processing</span>';
    if (l.status === 'draft') return '<span class="badge">Draft</span>';
    if (l.status === 'upcoming') return '<span class="badge badge--outline">' + UW.i('lock') + UW.opens(l) + '</span>';
    return '';
  };

  /* ---------- popover ---------- */
  var openPop = null;
  UW.closePop = function () { if (openPop) { var p = openPop; openPop = null; p.node.remove(); document.removeEventListener('pointerdown', p.onDown, true); document.removeEventListener('keydown', p.onKey, true); window.removeEventListener('resize', p.reposition); if (p.anchor && p.restore !== false) p.anchor.setAttribute('aria-expanded', 'false'); if (p.anchor && p.restore !== false && document.activeElement === document.body) p.anchor.focus(); } };
  UW.popover = function (anchor, node, o) {
    o = o || {}; UW.closePop();
    node.classList.add('pop'); document.body.appendChild(node);
    function reposition() {
      var r = anchor.getBoundingClientRect(); var w = node.offsetWidth; var vw = document.documentElement.clientWidth;
      var left = (o.align === 'end') ? r.right - w : r.left;
      left = Math.max(8, Math.min(left, vw - w - 8));
      var top = r.bottom + 6 + window.scrollY;
      if (o.up || (r.bottom + node.offsetHeight + 12 > window.innerHeight && r.top > node.offsetHeight + 12)) top = r.top - node.offsetHeight - 6 + window.scrollY;
      node.style.left = (left + window.scrollX) + 'px'; node.style.top = top + 'px';
      if (o.matchWidth) node.style.minWidth = r.width + 'px';
    }
    function onDown(e) { if (!node.contains(e.target) && !anchor.contains(e.target)) UW.closePop(); }
    function onKey(e) {
      if (e.key === 'Escape') { e.stopPropagation(); UW.closePop(); anchor.focus(); }
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        var items = UW.$('.menu-item, [data-pop-item]', node).filter(function (e) { return !e.hidden; }); if (!items.length) return;
        var i = items.indexOf(document.activeElement); i = e.key === 'ArrowDown' ? (i + 1) % items.length : (i - 1 + items.length) % items.length;
        items[i].focus(); e.preventDefault();
      }
    }
    openPop = { node: node, anchor: anchor, onDown: onDown, onKey: onKey, reposition: reposition };
    document.addEventListener('pointerdown', onDown, true); document.addEventListener('keydown', onKey, true); window.addEventListener('resize', reposition);
    anchor.setAttribute('aria-expanded', 'true');
    UW.icons(); reposition();
    var first = UW.$('[aria-checked="true"], .menu-item, [data-pop-item]', node); if (first) first.focus();
    return { close: UW.closePop };
  };

  /* ---------- toast ---------- */
  UW.toast = function (msg, o) {
    o = o || {};
    var host = UW.$('.toasts'); if (!host) { host = UW.el('<div class="toasts" role="status" aria-live="polite"></div>'); document.body.appendChild(host); }
    var t = UW.el('<div class="toast">' + UW.i(o.icon || 'check-circle-2') + '<span>' + UW.esc(msg) + '</span>' + (o.action ? '<button type="button">' + UW.esc(o.action.label) + '</button>' : '') + '</div>');
    if (o.action) t.querySelector('button').addEventListener('click', function () { o.action.fn(); t.remove(); });
    host.appendChild(t); UW.icons();
    setTimeout(function () { t.style.transition = 'opacity .2s'; t.style.opacity = '0'; setTimeout(function () { t.remove(); }, 220); }, o.ms || 3800);
  };

  /* ---------- cohort picker (shared by course page + lesson page) ---------- */
  UW.cohortPicker = function (courseId, opts) {
    opts = opts || {};
    var course = M.getCourse(courseId);
    var wrap = UW.el('<div class="cohort-picker"></div>');
    var btn = UW.el('<button type="button" class="cohort-btn" aria-haspopup="true" aria-expanded="false"></button>');
    wrap.appendChild(btn);
    function label(cid) {
      var h = M.getCohort(courseId, cid);
      return '<span class="cohort-btn__ico">' + UW.i('calendar-days') + '</span>' +
        '<span class="cohort-btn__txt"><span class="eyebrow">Cohort</span><span class="cohort-btn__name">' + UW.esc(h.label) + (M.STUDENT.enrolled[courseId] === cid ? ' <span class="badge badge--accent">Yours</span>' : '') + '</span></span>' + UW.i('chevrons-up-down', 'lucide--sm');
    }
    function render() { btn.innerHTML = label(opts.get()); UW.icons(); }
    btn.addEventListener('click', function () {
      if (btn.getAttribute('aria-expanded') === 'true') { UW.closePop(); return; }
      UW.cohortMenu(btn, courseId, { current: opts.get(), align: opts.align || 'start', onPick: function (id) { opts.set(id); render(); if (opts.onChange) opts.onChange(id); } });
    });
    render();
    wrap.refresh = render;
    return wrap;
  };

  /* ---------- many cohorts: which ones get a chip, and the searchable menu for all of them ---------- */
  // The newest `max` cohorts, plus always the selected one and the student's own. With only a few
  // cohorts everything is returned and no menu is needed. Original (newest first) order is kept.
  UW.featuredCohorts = function (course, protect, max) {
    var all = course.cohorts; protect = protect || [];
    if (all.length <= max + 1) return all.slice();
    var keep = all.slice(0, max);
    protect.forEach(function (id) {
      if (!id || keep.some(function (h) { return h.id === id; })) return;
      var add = all.filter(function (h) { return h.id === id; })[0]; if (!add) return;
      for (var i = keep.length - 1; i >= 0; i--) { if (protect.indexOf(keep[i].id) < 0) { keep.splice(i, 1); break; } }
      keep.push(add);
    });
    return all.filter(function (h) { return keep.indexOf(h) > -1; });
  };

  // One dropdown for every cohort switcher (course page, lesson page, staff editor).
  // opts: { current, onPick(id), mode: 'student' | 'staff', align }. Search appears above 8 cohorts,
  // year headings appear when the cohorts span more than one year.
  UW.cohortMenu = function (anchor, courseId, opts) {
    var course = M.getCourse(courseId), cur = opts.current, staff = opts.mode === 'staff';
    var years = {}; course.cohorts.forEach(function (h) { years[h.start.slice(0, 4)] = 1; });
    var showYears = Object.keys(years).length > 1, showSearch = course.cohorts.length > 8;
    var firstOpen = course.cohorts.filter(function (x) { return x.status === 'open'; })[0];
    function row(h) {
      var tags = (!staff && M.STUDENT.enrolled[courseId] === h.id ? '<span class="badge badge--accent">Your cohort</span>' : '') +
        (h.status === 'upcoming' ? '<span class="badge badge--live"><span class="badge__dot"></span>Starts ' + UW.fmt.short(h.start) + '</span>' : (h === firstOpen ? '<span class="badge badge--ok">Latest</span>' : ''));
      var st = !staff && h.status === 'open' ? UW.stats(courseId, h.id) : null;
      return '<button type="button" role="menuitemradio" class="menu-item cohort-opt" data-id="' + h.id + '" data-q="' + UW.esc((h.label + ' ' + h.instructor + ' ' + UW.fmt.range(h.start, h.end)).toLowerCase()) + '" aria-checked="' + (h.id === cur) + '">' +
        '<span class="cohort-opt__main"><span class="cohort-opt__top"><span class="cohort-opt__name">' + UW.esc(h.label) + '</span>' + tags + '</span>' +
        '<span class="cohort-opt__meta">' + UW.esc(UW.fmt.range(h.start, h.end)) + ' &middot; ' + UW.esc(h.instructor) + '</span></span>' +
        '<span class="cohort-opt__side">' + (st ? '<span class="pct">' + st.done + '/' + st.total + '</span>' : '') + (h.id === cur ? UW.i('check') : '') + '</span></button>';
    }
    var html = '', last = null;
    course.cohorts.forEach(function (h) {
      var y = h.start.slice(0, 4);
      if (showYears && y !== last) { html += '<div class="cohort-pop__year">' + y + '</div>'; last = y; }
      html += row(h);
    });
    var pop = UW.el('<div class="cohort-pop" role="menu" aria-label="Cohorts">' +
      '<div class="cohort-pop__head"><div class="label">All ' + course.cohorts.length + ' cohorts</div>' +
      (staff ? '' : '<div class="hint">Progress is saved separately for each.</div>') +
      (showSearch ? '<div class="cohort-pop__search">' + UW.i('search', 'lucide--sm') + '<input type="search" class="input" placeholder="Search by month, year or instructor" aria-label="Search cohorts" autocomplete="off"></div>' : '') +
      '</div><div class="cohort-pop__list">' + html + '<div class="cohort-pop__none" hidden>No cohort matches that.</div></div></div>');
    pop.addEventListener('click', function (e) { var o = e.target.closest('.cohort-opt'); if (!o) return; var id = o.dataset.id; UW.closePop(); if (id !== cur) opts.onPick(id); });
    var input = UW.$('input', pop);
    if (input) input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase(), any = false;
      UW.$$('.cohort-opt', pop).forEach(function (b) { var ok = !q || b.dataset.q.indexOf(q) > -1; b.hidden = !ok; if (ok) any = true; });
      UW.$$('.cohort-pop__year', pop).forEach(function (yh) {
        var n = yh.nextElementSibling, vis = false;
        while (n && !n.classList.contains('cohort-pop__year') && !n.classList.contains('cohort-pop__none')) { if (!n.hidden) vis = true; n = n.nextElementSibling; }
        yh.hidden = !vis;
      });
      UW.$('.cohort-pop__none', pop).hidden = any;
    });
    var handle = UW.popover(anchor, pop, { align: opts.align || 'start' });
    UW.icons();
    if (input) input.focus();
    return handle;
  };

  /* ---------- shell ---------- */
  UW.base = { root: '../', student: '../student/', staff: '../staff/' };
  function userMenu(anchor, role) {
    var u = role === 'staff' ? M.STAFF : M.STUDENT;
    var theme = document.documentElement.getAttribute('data-theme');
    var other = role === 'staff' ? { href: UW.base.student + 'index.php', label: 'View as student', icon: 'graduation-cap' } : { href: UW.base.staff + 'index.php', label: 'View as staff', icon: 'shield-check' };
    var node = UW.el('<div role="menu">' +
      '<div class="menu-head"><div style="font-weight:600">' + UW.esc(u.name) + '</div><div class="hint">' + UW.esc(u.email) + '</div></div>' +
      '<div class="menu-sep"></div>' +
      (role === 'staff' ? '<div class="menu-mobile-only"><a class="menu-item" href="' + UW.base.staff + 'promotions.php">' + UW.i('ticket-percent') + 'Promotions</a><a class="menu-item" href="' + UW.base.staff + 'announcements.php">' + UW.i('megaphone') + 'Announcements</a><div class="menu-sep"></div></div>' : '') +
      '<div class="menu-head"><div class="label" style="margin-bottom:6px">Theme</div><div class="seg" id="themeSeg"><button type="button" data-th="light" aria-pressed="' + (theme === 'light') + '">' + UW.i('sun', 'lucide--sm') + 'Light</button><button type="button" data-th="dark" aria-pressed="' + (theme === 'dark') + '">' + UW.i('moon', 'lucide--sm') + 'Dark</button></div></div>' +
      '<div class="menu-sep"></div>' +
      '<a class="menu-item" href="' + other.href + '">' + UW.i(other.icon) + other.label + '<span class="badge badge--outline" style="margin-left:auto">demo</span></a>' +
      '<button type="button" class="menu-item" data-act="reset">' + UW.i('rotate-ccw') + 'Reset demo data</button>' +
      '<a class="menu-item" href="' + UW.base.root + 'index.php">' + UW.i('layout-grid') + 'All mockups</a>' +
      '<div class="menu-sep"></div>' +
      '<a class="menu-item" href="' + UW.base.root + 'login.php">' + UW.i('log-out') + 'Sign out</a></div>');
    node.addEventListener('click', function (e) {
      var th = e.target.closest('[data-th]');
      if (th) { document.documentElement.setAttribute('data-theme', th.dataset.th); UW.store.set('theme', th.dataset.th); try { localStorage.setItem('uw.theme', th.dataset.th); } catch (x) {} UW.$$('[data-th]', node).forEach(function (b) { b.setAttribute('aria-pressed', String(b === th)); }); }
      if (e.target.closest('[data-act="reset"]')) { UW.resetDemo(); UW.closePop(); UW.toast('Demo data reset', { icon: 'rotate-ccw' }); setTimeout(function () { location.reload(); }, 600); }
    });
    UW.popover(anchor, node, { align: 'end', up: anchor.dataset.up === '1', matchWidth: false });
  }

  UW.shell = function (o) {
    var role = o.role, main = document.getElementById('main');
    var user = role === 'staff' ? M.STAFF : M.STUDENT;
    var nav = role === 'staff'
      ? [['overview', 'Overview', 'layout-dashboard', 'index.php'], ['courses', 'Courses', 'library', 'courses.php'], ['students', 'Students', 'users', 'students.php'], ['analytics', 'Analytics', 'chart-column', 'analytics.php'], ['promotions', 'Promotions', 'ticket-percent', 'promotions.php'], ['announcements', 'Announcements', 'megaphone', 'announcements.php']]
      : [['home', 'Home', 'house', 'index.php'], ['courses', 'My courses', 'book-open', 'courses.php'], ['catalog', 'All courses', 'layout-grid', 'catalog.php'], ['files', 'Files', 'folder-open', 'files.php']];
    var base = role === 'staff' ? UW.base.staff : UW.base.student;

    var courseLinks = '';
    if (role === 'student') {
      courseLinks = '<div class="sb-nav"><div class="eyebrow sb-label">Courses</div>' + M.COURSES.map(function (c) {
        var st = UW.stats(c.id, UW.cohortSel.get(c.id));
        return '<a class="sb-link sb-course' + (o.course === c.id ? ' is-active' : '') + '" href="' + UW.courseUrl(c.id) + '"><span class="sb-course__title">' + UW.esc(c.short) + '</span><span class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></span></a>';
      }).join('') + '</div>';
    }

    var sidebar = UW.el('<aside class="sidebar" id="sidebar" aria-label="Main">' +
      '<a class="sb-brand" href="' + base + 'index.php" style="text-decoration:none"><img class="is-light" src="' + UW.base.root + 'assets/logo-horizontal.svg" alt="USMLE Wise"><img class="is-dark" src="' + UW.base.root + 'assets/logo-horizontal-dark.svg" alt="USMLE Wise">' + (role === 'staff' ? '<span class="sb-brand__role">Staff</span>' : '') + '</a>' +
      '<nav class="sb-nav" aria-label="Primary">' + nav.map(function (n) { return '<a class="sb-link' + (o.active === n[0] ? ' is-active' : '') + '" href="' + base + n[3] + '"' + (o.active === n[0] ? ' aria-current="page"' : '') + '>' + UW.i(n[2]) + n[1] + '</a>'; }).join('') + '</nav>' +
      courseLinks + '<div class="sb-spacer"></div>' +
      '<button type="button" class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false" data-up="1"><span class="avatar">' + user.initials + '</span><span class="grow" style="min-width:0"><span class="user-btn__name truncate" style="display:block">' + UW.esc(user.name) + '</span><span class="user-btn__sub">' + (role === 'staff' ? user.role : 'Student') + '</span></span>' + UW.i('chevrons-up-down', 'lucide--sm') + '</button></aside>');

    var crumbs = (o.crumbs || []).map(function (c, i, a) { return (i === a.length - 1 ? '<span aria-current="page" class="truncate">' + UW.esc(c[0]) + '</span>' : '<a href="' + c[1] + '">' + UW.esc(c[0]) + '</a>' + UW.i('chevron-right')); }).join('');
    var topbar = UW.el('<header class="topbar"><button type="button" class="btn btn--ghost btn--icon topbar__menu" id="menuBtn" aria-label="Open menu">' + UW.i('menu') + '</button><nav class="crumbs" aria-label="Breadcrumb">' + crumbs + '</nav>' +
      '<div class="topbar__actions">' + (role === 'student' ? '<button type="button" class="btn btn--ghost btn--icon notif-btn" id="notifBtn" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">' + UW.i('bell') + '<span class="notif-btn__n" id="notifN" hidden></span></button>' : '') + '<button type="button" class="search-trigger" id="searchBtn" aria-label="Search">' + UW.i('search') + '<span>' + (role === 'staff' ? 'Search students and courses' : 'Search lessons and files') + '</span><kbd class="kbd">/</kbd></button></div></header>');

    // phones: five slots. Staff have more pages than fit, so the last slot is More (account menu plus the extra pages)
    var bottomNav = role === 'staff' ? nav.slice(0, 4) : nav, moreActive = role === 'staff' && nav.slice(4).some(function (n) { return o.active === n[0]; });
    var bottom = UW.el('<nav class="bottomnav" aria-label="Mobile">' + bottomNav.map(function (n) { return '<a href="' + base + n[3] + '" class="' + (o.active === n[0] ? 'is-active' : '') + '">' + UW.i(n[2]) + n[1] + '</a>'; }).join('') +
      '<a href="#" id="moreBtn" data-up="1" class="' + (moreActive ? 'is-active' : '') + '">' + UW.i(role === 'staff' ? 'ellipsis' : 'circle-user-round') + (role === 'staff' ? 'More' : 'Account') + '</a></nav>');

    var app = document.createElement('div'); app.className = 'app';
    var content = document.createElement('div'); content.className = 'content';
    main.parentNode.insertBefore(app, main);
    content.appendChild(topbar); content.appendChild(main);
    app.appendChild(sidebar); app.appendChild(content);
    document.body.appendChild(UW.el('<div class="sb-scrim" id="sbScrim"></div>'));
    document.body.appendChild(bottom);
    main.classList.add('main');

    // The menu button: on a phone it opens and closes the menu drawer; on a wide screen it collapses and
    // reopens the side panel, and remembers the choice for next time.
    var narrow = window.matchMedia('(max-width: 900px)'), menuBtn = UW.$('#menuBtn');
    function paintMenu() {
      var on = narrow.matches ? document.body.classList.contains('nav-open') : !document.body.classList.contains('nav-collapsed');
      var label = narrow.matches ? (on ? 'Close menu' : 'Open menu') : (on ? 'Collapse side panel' : 'Open side panel');
      menuBtn.setAttribute('aria-expanded', String(on)); menuBtn.setAttribute('aria-label', label); menuBtn.title = label;
    }
    function setNav(v) { document.body.classList.toggle('nav-open', v); paintMenu(); }
    function applyPref() { document.body.classList.toggle('nav-collapsed', !narrow.matches && UW.store.get('nav', 'open') === 'collapsed'); paintMenu(); }
    applyPref();
    if (narrow.addEventListener) narrow.addEventListener('change', function () { document.body.classList.remove('nav-open'); applyPref(); });
    menuBtn.addEventListener('click', function () {
      if (narrow.matches) { setNav(!document.body.classList.contains('nav-open')); return; }
      var c = document.body.classList.toggle('nav-collapsed'); UW.store.set('nav', c ? 'collapsed' : 'open'); paintMenu();
    });
    UW.$('#sbScrim').addEventListener('click', function () { setNav(false); });
    UW.$('#userBtn').addEventListener('click', function (e) { if (e.currentTarget.getAttribute('aria-expanded') === 'true') UW.closePop(); else userMenu(e.currentTarget, role); });
    UW.$('#moreBtn').addEventListener('click', function (e) { e.preventDefault(); userMenu(e.currentTarget, role); });
    UW.$('#searchBtn').addEventListener('click', function () { UW.search.open(role); });
    document.addEventListener('keydown', function (e) {
      var tag = (document.activeElement && document.activeElement.tagName) || '';
      var typing = /INPUT|TEXTAREA|SELECT/.test(tag) || (document.activeElement && document.activeElement.isContentEditable);
      if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { setNav(false); return; }
      if ((e.key === '/' && !typing) || ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k')) { e.preventDefault(); UW.search.open(role); }
    });
    if (role === 'student') UW.notifications(UW.$('#notifBtn'));
    if (window.UW_NOTES) UW.notesPanel(topbar.querySelector('.topbar__actions'));
    UW.icons();
  };

  /* ---------- notifications: the bell in the top bar. "From the team" lives here, not on Home. ---------- */
  UW.notifications = function (btn) {
    var items = M.announcementsFor(M.STUDENT);   // sent announcements that reach this student, newest first (staff write them in Announcements)
    function seen() { return UW.store.get('annSeen', []); }
    function unread() { var s = seen(); return items.filter(function (a) { return s.indexOf(a.id) < 0; }).length; }
    function paint() {
      var n = unread(), badge = UW.$('#notifN');
      badge.hidden = !n; badge.textContent = n;
      btn.setAttribute('aria-label', n ? 'Notifications, ' + n + ' unread' : 'Notifications');
    }
    paint();
    btn.addEventListener('click', function () {
      if (btn.getAttribute('aria-expanded') === 'true') { UW.closePop(); return; }
      var s = seen();
      var rows = items.map(function (a) {
        var isNew = s.indexOf(a.id) < 0;
        return '<li class="notif__item' + (isNew ? ' is-unread' : '') + '"><div class="eyebrow">' + UW.fmt.short(a.date) + ' &middot; ' + UW.esc(a.by) + (isNew ? '<span class="notif__dot" title="New"></span>' : '') + '</div><div class="notif__t">' + UW.esc(a.title) + '</div><p class="muted">' + UW.esc(a.body) + '</p></li>';
      }).join('');
      var pop = UW.el('<div class="notif-pop" role="dialog" aria-label="From the team"><div class="notif-pop__head"><div class="label">From the team</div></div>' +
        (rows ? '<ul class="notif__list">' + rows + '</ul>' : '<div class="notif__empty">Nothing new right now.</div>') + '</div>');
      UW.popover(btn, pop, { align: 'end' });
      UW.store.set('annSeen', items.map(function (a) { return a.id; })); paint();   // opening it marks everything as read
    });
  };

  /* ---------- notes panel (mockup chrome, not product UI) ---------- */
  UW.notesPanel = function (host) {
    var btn = UW.el('<button type="button" class="btn btn--sm mock-notes-btn" aria-expanded="false" title="Behavior notes for the developer (mockup only)">' + UW.i('notebook-pen', 'lucide--sm') + 'Dev notes</button>');
    host.insertBefore(btn, host.firstChild);
    var panel = UW.el('<aside class="mock-notes" aria-label="Developer notes" aria-hidden="true"><div class="mock-notes__head"><div><div class="eyebrow">Mockup only</div><strong>How this screen should behave</strong></div><button type="button" class="btn btn--ghost btn--icon btn--sm" aria-label="Close notes">' + UW.i('x') + '</button></div><div class="mock-notes__body">' +
      window.UW_NOTES.map(function (n) { return '<h3>' + (n.tag ? '<span class="tag">' + UW.esc(n.tag) + '</span>' : '') + UW.esc(n.title) + '</h3><p>' + n.body + '</p>'; }).join('') + '</div></aside>');
    document.body.appendChild(panel);
    function toggle(v) { panel.classList.toggle('is-open', v); panel.setAttribute('aria-hidden', String(!v)); btn.setAttribute('aria-expanded', String(v)); }
    btn.addEventListener('click', function () { toggle(!panel.classList.contains('is-open')); });
    panel.querySelector('button').addEventListener('click', function () { toggle(false); btn.focus(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panel.classList.contains('is-open')) toggle(false); });
    UW.icons();
  };

  /* ---------- global search (command palette) ---------- */
  function buildIndex(role) {
    var out = [];
    if (role === 'staff') {
      M.COURSES.forEach(function (c) { out.push({ g: 'Courses', t: c.title, s: c.cohorts.length + ' cohort' + (c.cohorts.length > 1 ? 's' : ''), href: UW.base.staff + 'course.php?c=' + c.id, icon: 'library' }); });
      M.STUDENTS.forEach(function (s) { out.push({ g: 'Students', t: s.name, s: s.email, href: UW.base.staff + 'students.php?s=' + s.id, icon: 'user' }); });
      M.CREATED.forEach(function (c) { out.push({ g: 'Courses', t: c.title, s: c.draft ? 'Draft' : 'New course', href: UW.base.staff + 'course.php?c=' + c.id, icon: 'library' }); });
      M.PROMOS.forEach(function (p) { out.push({ g: 'Promotions', t: p.kind === 'coupon' ? p.code : p.name, s: UW.offerText(p) + ' · ' + (p.kind === 'coupon' ? 'Coupon' : 'Sale'), href: UW.base.staff + 'promotions.php?open=' + p.id, icon: p.kind === 'coupon' ? 'ticket-percent' : 'badge-percent', k: 'promo coupon code discount sale' }); });
      out.push({ g: 'Pages', t: 'Announcements', s: 'Write a message to students', href: UW.base.staff + 'announcements.php', icon: 'megaphone', k: 'announce message email notify send news' });
      out.push({ g: 'Pages', t: 'New course', s: 'Set up a course: basics, lessons, price', href: UW.base.staff + 'new-course.php', icon: 'plus', k: 'create add course' });
      out.push({ g: 'Pages', t: 'Analytics', s: 'Activity, lesson drop-off and cohort progress', href: UW.base.staff + 'analytics.php', icon: 'chart-column', k: 'statistics stats reports engagement watch time' });
      return out;
    }
    M.COURSES.forEach(function (c) {
      out.push({ g: 'Courses', t: c.title, s: c.format, href: UW.courseUrl(c.id), icon: 'book-open' });
      c.cohorts.forEach(function (h) {
        if (h.status !== 'open') return;
        M.getLessons(c.id, h.id).forEach(function (l) {
          var lab = c.cohorts.length > 1 ? h.label + ' cohort' : c.short;
          out.push({ g: 'Lessons', t: l.title, s: c.short + ' &middot; ' + (c.dayLabel) + ' ' + l.day + ' Part ' + l.part + (c.cohorts.length > 1 ? ' &middot; ' + h.label : ''), href: UW.lessonUrl(l.id), icon: 'play-circle', k: l.topics.join(' ') });
          l.files.forEach(function (f) { out.push({ g: 'Files', t: f.name, s: c.short + (c.cohorts.length > 1 ? ' &middot; ' + h.label : '') + ' &middot; ' + (c.dayLabel) + ' ' + l.day, href: UW.lessonUrl(l.id, '&tab=files&file=' + f.id), ft: f.type }); });
        });
      });
      c.files.forEach(function (f) { out.push({ g: 'Files', t: f.name, s: c.short + ' &middot; Course file', href: UW.courseUrl(c.id) + '&tab=files', ft: f.type }); });
    });
    return out;
  }
  UW.search = {
    open: function (role) {
      if (UW.$('.cmdk-scrim')) return;
      var index = buildIndex(role);
      var scrim = UW.el('<div class="cmdk-scrim"><div class="cmdk" role="dialog" aria-modal="true" aria-label="Search"><div class="cmdk__input">' + UW.i('search', 'lucide--lg') + '<input type="text" placeholder="' + (role === 'staff' ? 'Search students and courses' : 'Search lessons, topics and files') + '" aria-label="Search" autocomplete="off" spellcheck="false"><span class="kbd">Esc</span></div><div class="cmdk__list" role="listbox"></div><div class="cmdk__foot"><span><span class="kbd">&uarr;</span> <span class="kbd">&darr;</span> to move</span><span><span class="kbd">Enter</span> to open</span></div></div></div>');
      document.body.appendChild(scrim);
      var input = scrim.querySelector('input'), list = scrim.querySelector('.cmdk__list'), results = [], sel = 0;
      function render() {
        var q = input.value.trim().toLowerCase();
        var words = q.split(/\s+/).filter(Boolean);
        results = (words.length ? index.filter(function (r) { var hay = (r.t + ' ' + r.s + ' ' + (r.k || '')).toLowerCase(); return words.every(function (w) { return hay.indexOf(w) !== -1; }); }) : index.filter(function (r) { return r.g === (role === 'staff' ? 'Courses' : 'Courses'); }));
        var groups = {}, shown = [];
        results.forEach(function (r) { (groups[r.g] = groups[r.g] || []).push(r); });
        var html = '';
        Object.keys(groups).forEach(function (g) {
          html += '<div class="cmdk__group eyebrow">' + g + '</div>';
          groups[g].slice(0, words.length ? 6 : 8).forEach(function (r) {
            var idx = shown.push(r) - 1;
            html += '<a class="cmdk__item" role="option" href="' + r.href + '" data-i="' + idx + '" aria-selected="' + (idx === sel) + '">' + (r.ft ? UW.fileTile(r.ft, true) : UW.i(r.icon || 'file', 'lucide--lg')) + '<span class="grow truncate"><span class="truncate" style="display:block">' + UW.esc(r.t) + '</span><small class="truncate">' + r.s + '</small></span></a>';
          });
        });
        results = shown;
        list.innerHTML = html || '<div class="empty" style="padding:28px 16px"><h3>No matches</h3><p>Try a topic like &ldquo;murmurs&rdquo; or a file name.</p></div>';
        UW.icons();
      }
      function move(d) { sel = Math.max(0, Math.min(results.length - 1, sel + d)); UW.$$('.cmdk__item', list).forEach(function (a, i) { a.setAttribute('aria-selected', String(i === sel)); if (i === sel) a.scrollIntoView({ block: 'nearest' }); }); }
      function close() { scrim.remove(); document.removeEventListener('keydown', onKey, true); }
      function onKey(e) {
        if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
        else if (e.key === 'Enter' && results[sel]) { e.preventDefault(); location.href = results[sel].href; }
      }
      input.addEventListener('input', function () { sel = 0; render(); });
      scrim.addEventListener('pointerdown', function (e) { if (e.target === scrim) close(); });
      list.addEventListener('mousemove', function (e) { var a = e.target.closest('.cmdk__item'); if (a) { sel = +a.dataset.i; UW.$$('.cmdk__item', list).forEach(function (x, i) { x.setAttribute('aria-selected', String(i === sel)); }); } });
      document.addEventListener('keydown', onKey, true);
      render(); input.focus();
    }
  };
})();
