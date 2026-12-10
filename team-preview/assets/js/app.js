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
  // A deck or PDF lesson keeps progress as "reading time" so every progress bar and total works as it does for video:
  // pos = seconds-equivalent of the pages already passed; the page comes back from it.
  UW.docPage = function (l, pos) { return Math.max(1, Math.min(l.doc.pages, Math.floor((pos || 0) / l.dur * l.doc.pages) + 1)); };
  UW.docPos = function (l, page) { return Math.ceil((page - 1) / l.doc.pages * l.dur); };
  // the length of a lesson as a student reads it: "42 min" for video, "24 slides" or "18 pages" (and the reading time when long)
  UW.lessonLen = function (l, long) { if (l.kind !== 'doc') return UW.fmt.dur(l.dur); var s = l.doc.pages + (l.doc.type === 'pptx' ? ' slides' : ' pages'); return long ? s + ' \u00b7 ' + UW.fmt.dur(l.dur) + ' read' : s; };

  /* ---------- notes: a student's private notes, saved per lesson (uw.notes.<lessonId>) ----------
     { id, text, at (date), t } for a video (t = seconds) or { id, text, at, p } for a deck or PDF (p = slide or page).
     Demo notes come from MOCK.noteSeed until the student changes that lesson's list. */
  UW.notes = {
    newId: function () { return 'n' + Date.now().toString(36) + Math.floor(Math.random() * 1296).toString(36); },
    pos: function (n) { return n.p != null ? n.p : n.t; },
    get: function (lessonId) {
      var l = UW.store.get('notes.' + lessonId, null); if (!l) l = M.noteSeed(lessonId);
      return l.map(function (n, i) { if (!n.id) n.id = lessonId + '#' + i; return n; });
    },
    set: function (lessonId, list) { UW.store.set('notes.' + lessonId, list); },
    // every lesson that has notes: [{ lesson, notes[] }]
    all: function () {
      var ids = Object.keys(M.NOTE_SEED);
      try { Object.keys(localStorage).forEach(function (k) { if (k.indexOf('uw.notes.') === 0) { var id = k.slice(9); if (ids.indexOf(id) < 0) ids.push(id); } }); } catch (e) {}
      return ids.map(function (id) { var lesson = M.getLesson(id); return lesson && M.isOwned(lesson.course) ? { lesson: lesson, notes: UW.notes.get(id) } : null; }).filter(function (x) { return x && x.notes.length; });
    }
  };

  UW.initials = function (name) { return String(name || '').replace(/^Dr\.\s*/, '').split(' ').map(function (w) { return w.charAt(0); }).join('').slice(0, 2).toUpperCase(); };
  // a course's mentors for the About tab: name, role and topics. Falls back to plain names for a course with no mentor records.
  UW.mentorList = function (courseId, fallbackNames) {
    var ms = M.courseMentors(courseId).map(function (m) { return { name: m.name, sub: m.title + (m.topics.length ? ' \u00b7 ' + m.topics.slice(0, 3).join(', ') : ''), bio: m.bio }; });
    if (!ms.length) ms = (fallbackNames || []).map(function (n) { return { name: n, sub: 'USMLE Wise mentor', bio: '' }; });
    return '<ul class="mentors">' + ms.map(function (m) { return '<li class="row" style="align-items:flex-start"><span class="avatar" aria-hidden="true">' + UW.esc(UW.initials(m.name)) + '</span><div style="min-width:0"><div style="font-weight:600">' + UW.esc(m.name) + '</div><div class="muted" style="font-size:13px">' + UW.esc(m.sub) + '</div>' + (m.bio ? '<div class="muted" style="font-size:13px;margin-top:2px;max-width:60ch">' + UW.esc(m.bio) + '</div>' : '') + '</div></li>'; }).join('') + '</ul>';
  };
  UW.resourceUrl = function (id) { return UW.base.student + 'resource.php?r=' + encodeURIComponent(id); };
  // where a course or a resource opens for this student
  UW.productUrl = function (id, owned) { return M.getResource(id) ? UW.resourceUrl(id) : owned ? UW.courseUrl(id) : UW.previewUrl(id); };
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
  UW.fileKind = function (t) { return { pdf: 'PDF document', pptx: 'Slides', docx: 'Word document', xlsx: 'Spreadsheet', epub: 'E-book', zip: 'Archive' }[t] || 'File'; };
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
      (o.len === false ? '' : '<span class="thumb__len">' + (l.kind === 'doc' ? UW.lessonLen(l) : UW.fmt.clock(l.dur)) + '</span>') +
      (o.play === false ? '' : '<div class="thumb__play' + (l.kind === 'doc' ? ' thumb__play--doc' : '') + '"><span>' + UW.i(l.kind === 'doc' ? (l.doc.type === 'pptx' ? 'presentation' : 'file-text') : 'play') + '</span></div>') +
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
          ? '<a class="btn btn--primary" href="' + UW.lessonUrl(r.lesson.id) + '">' + UW.i(c.kind === 'documents' ? 'book-open' : 'play') + (r.kind === 'resume' ? 'Resume' : r.kind === 'start' ? 'Start' : r.kind === 'rewatch' ? (c.kind === 'documents' ? 'Read again' : 'Rewatch') : 'Continue') + '</a>'
          : '<a class="btn" href="' + UW.courseUrl(c.id) + '">Open course</a>') + '</div>' +
      '</div></article>';
  };
  // Card for a resource (textbook, question bank, templates): Resources page, library and the staff preview. o.preview: static.
  UW.resourceCard = function (r, o) {
    o = o || {}; var owned = !o.preview && M.ownsResource(r.id), href = o.preview ? '#' : UW.resourceUrl(r.id), n = r.files.length;
    return '<article class="ccard">' +
      '<a class="ccard__thumb" href="' + href + '" aria-hidden="true" tabindex="-1">' + UW.courseThumb(r) + (owned ? '<span class="ccard__flag">' + UW.i('check', 'lucide--sm') + 'In your library</span>' : '') + '</a>' +
      '<div class="ccard__body"><div class="row row--tight"><span class="badge badge--outline">' + UW.esc(r.type) + '</span><span class="muted" style="font-size:12.5px">' + n + ' file' + (n === 1 ? '' : 's') + ' &middot; ' + M.sizeStr(M.totalKb(r)) + '</span></div>' +
      '<h2 class="ccard__title"><a href="' + href + '">' + UW.esc(r.title || 'Resource title') + '</a></h2><p class="muted ccard__blurb">' + UW.esc(r.blurb || 'Your one-line description appears here.') + '</p>' +
      (owned ? '' : '<div class="ccard__price" style="margin-top:auto">' + UW.priceHtml(r) + '</div>') +
      '<div class="ccard__acts"' + (owned ? ' style="margin-top:auto"' : '') + '><a class="btn' + (owned ? ' btn--primary' : '') + '" href="' + href + '">' + (owned ? 'Open' : 'View') + '</a></div></div></article>';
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
  /* ---------- announcements as cards (student Announcements page, and the staff preview) ---------- */
  UW.unreadNews = function () { var seen = UW.store.get('annSeen', []); return M.announcementsFor(M.STUDENT).filter(function (a) { return seen.indexOf(a.id) < 0; }).length; };
  // o.isNew: show the New badge; o.preview: static, as if the student does not own the course
  UW.newsCard = function (a, o) {
    o = o || {}; var cta = a.cta, c = cta && cta.type === 'course' ? M.getProduct(cta.course) : null, owned = c && !o.preview && M.ownsProduct(c.id), btn = '', price = '';
    if (cta && cta.type === 'course' && c) {
      if (owned) btn = '<a class="btn" href="' + UW.productUrl(c.id, true) + '">' + (c.isResource ? 'Open in your library' : 'Open course') + UW.i('arrow-right', 'lucide--sm') + '</a>';
      else { btn = '<a class="btn btn--primary" href="' + (o.preview ? '#' : UW.productUrl(c.id)) + '">' + UW.esc(cta.label || 'View course') + '</a>'; if (c.price != null) price = '<div class="news__course"><span class="news__cname truncate">' + UW.esc(c.title) + '</span><span class="ccard__price">' + UW.priceHtml(c) + '</span></div>'; }
    } else if (cta && cta.type === 'url' && cta.url) btn = '<a class="btn btn--primary" href="' + (o.preview ? '#' : UW.esc(cta.url)) + '"' + (o.preview ? '' : ' target="_blank" rel="noopener"') + '>' + UW.esc(cta.label || 'Learn more') + UW.i('arrow-up-right', 'lucide--sm') + '</a>';
    var offer = !!(cta && (btn || o.preview));
    return '<article class="news__item panel' + (a.image ? ' has-img' : '') + '"' + (a.id ? ' id="n-' + UW.esc(a.id) + '"' : '') + '>' +
      (a.image ? '<div class="news__img"><img src="' + UW.photoSrc(a.image) + '" alt="" loading="lazy" decoding="async"></div>' : '') +
      '<div class="news__body"><div class="row row--tight row--wrap"><span class="eyebrow">' + UW.esc(UW.fmt.short(a.date || M.TODAY)) + ' &middot; ' + UW.esc(a.by) + '</span>' + (o.isNew ? '<span class="badge badge--accent">New</span>' : '') + (offer ? '<span class="badge badge--outline">Offer</span>' : '') + '</div>' +
      '<h2 class="news__t">' + UW.esc(a.title) + '</h2><p class="news__text">' + UW.esc(a.body) + '</p>' + price + (btn ? '<div class="news__cta">' + btn + '</div>' : '') + '</div></article>';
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
    if (c.price === 0) return '<strong class="ccard__price--free">Free</strong><span class="muted">' + (c.isResource ? 'Download it now' : 'Watch any lesson now') + '</span>';
    var sale = M.saleFor(c.id);
    if (!sale) return '<strong>' + UW.money(c.price) + '</strong>';
    return '<strong>' + UW.money(sale.price) + '</strong><s class="price-was">' + UW.money(c.price) + '</s><span class="sale-tag">' + UW.esc(sale.promo.name) + ', ends ' + UW.fmt.short(sale.promo.end) + '</span>';
  };
  UW.offerText = function (p) { return p.type === 'percent' ? p.value + '% off' : UW.money(p.value) + ' off'; };
  UW.offerWhere = function (p) { if (p.courses === 'all') return 'every course and resource'; var n = p.courses.map(function (id) { var c = M.getProduct(id); return c ? c.short : id; }); return n.length > 2 ? n.length + ' courses' : n.join(' and '); };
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
      '<div class="menu-mobile-only">' + navFor(role).slice(4).map(function (n) { return '<a class="menu-item" href="' + (role === 'staff' ? UW.base.staff : UW.base.student) + n[3] + '">' + UW.i(n[2]) + n[1] + '</a>'; }).join('') + '<div class="menu-sep"></div></div>' +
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

  // the side menu for each role: [key, label, icon, page, short label for the phone bar]. On phones the first four get a slot
  // and the rest sit under More, so adding a page never crowds the bottom bar.
  function navFor(role) {
    return role === 'staff'
      ? [['overview', 'Overview', 'layout-dashboard', 'index.php'], ['courses', 'Courses', 'library', 'courses.php'], ['resources', 'Resources', 'book-marked', 'resources.php'], ['students', 'Students', 'users', 'students.php'], ['mentors', 'Mentors', 'user-round-check', 'mentors.php'], ['sessions', '1:1 sessions', 'calendar-clock', 'sessions.php'], ['analytics', 'Analytics', 'chart-column', 'analytics.php'], ['promotions', 'Promotions', 'ticket-percent', 'promotions.php'], ['announcements', 'Announcements', 'megaphone', 'announcements.php']]
      : [['home', 'Home', 'house', 'index.php'], ['courses', 'My courses', 'book-open', 'courses.php'], ['notebook', 'Notebook', 'notebook-pen', 'notebook.php'], ['catalog', 'All courses', 'layout-grid', 'catalog.php'], ['resources', 'Resources', 'book-marked', 'resources.php'], ['mentoring', '1:1 mentoring', 'calendar-check', 'mentoring.php'], ['files', 'Files', 'folder-open', 'files.php'], ['announcements', 'Announcements', 'megaphone', 'announcements.php']];
  }
  UW.shell = function (o) {
    var role = o.role, main = document.getElementById('main');
    var user = role === 'staff' ? M.STAFF : M.STUDENT;
    var nav = navFor(role);
    var base = role === 'staff' ? UW.base.staff : UW.base.student;

    var courseLinks = '';
    if (role === 'student') {
      courseLinks = '<div class="sb-nav sb-courses"><div class="eyebrow sb-label">Courses</div>' + M.COURSES.map(function (c) {
        var st = UW.stats(c.id, UW.cohortSel.get(c.id));
        return '<a class="sb-link sb-course' + (o.course === c.id ? ' is-active' : '') + '" href="' + UW.courseUrl(c.id) + '"><span class="sb-course__title">' + UW.esc(c.short) + '</span><span class="progress' + (st.pct === 100 ? ' is-done' : '') + '"><span style="width:' + st.pct + '%"></span></span></a>';
      }).join('') + '</div>';
    }

    var sidebar = UW.el('<aside class="sidebar" id="sidebar" aria-label="Main"><div class="sb-top">' +
      '<a class="sb-brand" href="' + base + 'index.php" style="text-decoration:none"><img class="is-light" src="' + UW.base.root + 'assets/logo-horizontal.svg" alt="USMLE Wise"><img class="is-dark" src="' + UW.base.root + 'assets/logo-horizontal-dark.svg" alt="USMLE Wise"><img class="sb-emblem" src="' + UW.base.root + 'assets/emblem.svg" alt="USMLE Wise">' + (role === 'staff' ? '<span class="sb-brand__role">Staff</span>' : '') + '</a>' +
      '<button type="button" class="btn btn--ghost btn--icon sb-toggle" id="navToggle" aria-controls="sidebar" aria-expanded="true" aria-label="Collapse side panel">' + UW.i('menu') + '</button></div>' +
      '<nav class="sb-nav" aria-label="Primary">' + nav.map(function (n) { var cnt = role === 'student' && n[0] === 'announcements' ? UW.unreadNews() : 0; return '<a class="sb-link' + (o.active === n[0] ? ' is-active' : '') + '" href="' + base + n[3] + '" data-tip="' + UW.esc(n[1]) + '"' + (o.active === n[0] ? ' aria-current="page"' : '') + '>' + UW.i(n[2]) + '<span class="sb-t">' + n[1] + '</span>' + (cnt ? '<span class="count" aria-label="' + cnt + ' new">' + cnt + '</span>' : '') + '</a>'; }).join('') + '</nav>' +
      courseLinks + '<div class="sb-spacer"></div>' +
      '<button type="button" class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false" data-up="1"><span class="avatar">' + user.initials + '</span><span class="grow" style="min-width:0"><span class="user-btn__name truncate" style="display:block">' + UW.esc(user.name) + '</span><span class="user-btn__sub">' + (role === 'staff' ? user.role : 'Student') + '</span></span>' + UW.i('chevrons-up-down', 'lucide--sm') + '</button></aside>');

    var crumbs = (o.crumbs || []).map(function (c, i, a) { return (i === a.length - 1 ? '<span aria-current="page" class="truncate">' + UW.esc(c[0]) + '</span>' : '<a href="' + c[1] + '">' + UW.esc(c[0]) + '</a>' + UW.i('chevron-right')); }).join('');
    var topbar = UW.el('<header class="topbar"><button type="button" class="btn btn--ghost btn--icon topbar__menu" id="menuBtn" aria-label="Open menu">' + UW.i('menu') + '</button><nav class="crumbs" aria-label="Breadcrumb">' + crumbs + '</nav>' +
      '<div class="topbar__actions">' + (role === 'student' ? '<button type="button" class="btn btn--ghost btn--icon notif-btn" id="notifBtn" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">' + UW.i('bell') + '<span class="notif-btn__n" id="notifN" hidden></span></button>' : '') + '<button type="button" class="search-trigger" id="searchBtn" aria-label="Search">' + UW.i('search') + '<span>' + (role === 'staff' ? 'Search students and courses' : 'Search lessons and files') + '</span><kbd class="kbd">/</kbd></button></div></header>');

    // phones: five slots. Staff have more pages than fit, so the last slot is More (account menu plus the extra pages)
    var bottomNav = nav.slice(0, 4), moreActive = nav.slice(4).some(function (n) { return o.active === n[0]; });
    var bottom = UW.el('<nav class="bottomnav" aria-label="Mobile">' + bottomNav.map(function (n) { return '<a href="' + base + n[3] + '" class="' + (o.active === n[0] ? 'is-active' : '') + '">' + UW.i(n[2]) + n[1] + '</a>'; }).join('') +
      '<a href="#" id="moreBtn" data-up="1" class="' + (moreActive ? 'is-active' : '') + '">' + UW.i('ellipsis') + 'More</a></nav>');

    var app = document.createElement('div'); app.className = 'app';
    var content = document.createElement('div'); content.className = 'content';
    main.parentNode.insertBefore(app, main);
    content.appendChild(topbar); content.appendChild(main);
    app.appendChild(sidebar); app.appendChild(content);
    document.body.appendChild(UW.el('<div class="sb-scrim" id="sbScrim"></div>'));
    document.body.appendChild(bottom);
    main.classList.add('main');

    // Two buttons. On a phone the top-bar one opens and closes the menu drawer. On a wide screen the one inside the side
    // panel collapses the panel to a rail of icons and opens it again, and the choice is remembered for next time.
    var narrow = window.matchMedia('(max-width: 900px)'), menuBtn = UW.$('#menuBtn'), navToggle = UW.$('#navToggle');
    function paintMenu() {
      var open = document.body.classList.contains('nav-open'), rail = document.body.classList.contains('nav-collapsed') && !narrow.matches;
      var ml = open ? 'Close menu' : 'Open menu'; menuBtn.setAttribute('aria-expanded', String(open)); menuBtn.setAttribute('aria-label', ml); menuBtn.title = ml;
      var tl = rail ? 'Expand side panel' : 'Collapse side panel'; navToggle.setAttribute('aria-expanded', String(!rail)); navToggle.setAttribute('aria-label', tl); navToggle.title = tl;
      UW.$$('.sb-link[data-tip]', sidebar).forEach(function (a) { if (rail) a.title = a.getAttribute('data-tip'); else a.removeAttribute('title'); });   // names on hover while only icons show
      var ub = UW.$('#userBtn'); if (ub) { if (rail) ub.title = user.name; else ub.removeAttribute('title'); }
    }
    function setNav(v) { document.body.classList.toggle('nav-open', v); paintMenu(); }
    function applyPref() { document.body.classList.toggle('nav-collapsed', !narrow.matches && UW.store.get('nav', 'open') === 'collapsed'); paintMenu(); }
    applyPref();
    if (narrow.addEventListener) narrow.addEventListener('change', function () { document.body.classList.remove('nav-open'); applyPref(); });
    menuBtn.addEventListener('click', function () { setNav(!document.body.classList.contains('nav-open')); });
    navToggle.addEventListener('click', function () { var c = document.body.classList.toggle('nav-collapsed'); UW.store.set('nav', c ? 'collapsed' : 'open'); paintMenu(); });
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
        (rows ? '<ul class="notif__list">' + rows + '</ul>' : '<div class="notif__empty">Nothing new right now.</div>') + '<a class="notif-pop__foot" href="' + UW.base.student + 'announcements.php">See all announcements' + UW.i('arrow-right', 'lucide--sm') + '</a></div>');
      UW.popover(btn, pop, { align: 'end' });
      UW.store.set('annSeen', items.map(function (a) { return a.id; })); paint();   // opening it marks everything as read
    });
  };

  /* ---------- global search (command palette) ---------- */
  function buildIndex(role) {
    var out = [];
    if (role === 'staff') {
      M.COURSES.forEach(function (c) { out.push({ g: 'Courses', t: c.title, s: c.cohorts.length + ' cohort' + (c.cohorts.length > 1 ? 's' : ''), href: UW.base.staff + 'course.php?c=' + c.id, icon: 'library' }); });
      M.STUDENTS.forEach(function (s) { out.push({ g: 'Students', t: s.name, s: s.email, href: UW.base.staff + 'students.php?s=' + s.id, icon: 'user' }); });
      M.CREATED.forEach(function (c) { out.push({ g: 'Courses', t: c.title, s: c.draft ? 'Draft' : 'New course', href: UW.base.staff + 'course.php?c=' + c.id, icon: 'library' }); });
      M.PROMOS.forEach(function (p) { out.push({ g: 'Promotions', t: p.kind === 'coupon' ? p.code : p.name, s: UW.offerText(p) + ' · ' + (p.kind === 'coupon' ? 'Coupon' : 'Sale'), href: UW.base.staff + 'promotions.php?open=' + p.id, icon: p.kind === 'coupon' ? 'ticket-percent' : 'badge-percent', k: 'promo coupon code discount sale' }); });
      M.RESOURCES.forEach(function (r) { out.push({ g: 'Resources', t: r.title, s: r.type + ' \u00b7 ' + (r.status === 'draft' ? 'Draft' : r.price ? UW.money(r.price) : 'Free'), href: UW.base.staff + 'resource.php?r=' + r.id, icon: 'book-marked' }); });
      M.MENTORS.forEach(function (m) { out.push({ g: 'Mentors', t: m.name, s: m.title + ' \u00b7 ' + m.email, href: UW.base.staff + 'mentors.php?open=' + m.id, icon: 'user-round-check' }); });
      out.push({ g: 'Pages', t: '1:1 sessions', s: 'Private sessions students book with mentors', href: UW.base.staff + 'sessions.php', icon: 'calendar-clock', k: 'bookings mentoring appointments meetings' });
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
    M.RESOURCES.filter(function (r) { return r.status === 'published'; }).forEach(function (r) { out.push({ g: 'Resources', t: r.title, s: r.type + ' \u00b7 ' + (r.price ? UW.money(r.price) : 'Free'), href: UW.resourceUrl(r.id), icon: 'book-marked' }); });
    out.push({ g: 'Pages', t: 'Announcements', s: 'News and offers from the team', href: UW.base.student + 'announcements.php', icon: 'megaphone', k: 'news offers sale discount' });
    out.push({ g: 'Pages', t: '1:1 mentoring', s: 'Book a private session with a mentor, free or paid', href: UW.base.student + 'mentoring.php', icon: 'calendar-check', k: 'mentor meeting session book appointment coaching call' });
    out.push({ g: 'Pages', t: 'Notebook', s: 'Every note you have taken in a lesson', href: UW.base.student + 'notebook.php', icon: 'notebook-pen', k: 'notes notebook study remember' });
    UW.notes.all().forEach(function (g) { g.notes.forEach(function (n) { out.push({ g: 'Notes', t: n.text.length > 70 ? n.text.slice(0, 68) + '...' : n.text, s: g.lesson.title + ' · ' + (n.p != null ? (g.lesson.doc && g.lesson.doc.type === 'pptx' ? 'Slide ' : 'Page ') + n.p : UW.fmt.clock(n.t)), href: UW.lessonUrl(g.lesson.id, (n.p != null ? '&p=' + n.p : '&t=' + n.t) + '&tab=notes'), icon: 'notebook-pen', k: n.text }); }); });
    M.announcementsFor(M.STUDENT).forEach(function (a) { out.push({ g: 'Announcements', t: a.title, s: UW.fmt.short(a.date) + ' · ' + a.by, href: UW.base.student + 'announcements.php#n-' + a.id, icon: 'megaphone' }); });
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
