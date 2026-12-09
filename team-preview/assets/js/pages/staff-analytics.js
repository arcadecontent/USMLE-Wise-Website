/* Staff: analytics. Three questions: is anyone watching, where do they stop, which cohort needs help. */
(function () {
  'use strict';
  var M = MOCK, U = UW, A = AN, V = VZ, SL = window.SL;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'Four questions, four tabs', body: '<b>Overview:</b> is anyone watching, and when? <b>Sales:</b> how much did we make, and what did offers do? <b>Content:</b> which lessons lose people, and which files get used? <b>Cohorts:</b> how far has each cohort got, and who has gone quiet? Every number links to something staff can do about it (open the lesson, open the student).' },
    { tag: 'Filters', title: 'One row of filters scopes everything', body: 'Date range, course and cohort sit in one row above the tabs and change every chart, number and table below, so the numbers always agree. Cohort only appears once a course is picked. Lesson completion and cohort progress are cumulative, so the date range does not change them (each says so). With "All courses" the Content tab shows the largest course and says which.' },
    { tag: 'Definitions', title: 'What each number means', body: '<b>Students watching:</b> distinct students with at least a minute of playback in the period. <b>Hours watched:</b> playback time, not time the page was open. <b>Lessons finished:</b> a lesson counts when the student reaches the end (proposed: 90% of the video). <b>New enrollments:</b> a student\'s first enrollment in a course. <b>Average progress:</b> finished lessons divided by lessons in the cohort, averaged over students, started cohorts only. Each tile compares with the previous period of the same length.' },
    { tag: 'Data', title: 'What the real build has to record', body: 'A playback heartbeat every 15 to 30 seconds (student, lesson, position, time), a "lesson finished" event, a "file downloaded" event, and enrollment records. Pre-aggregate nightly per cohort per day so the page stays fast; show "Updated at" so staff know how fresh it is. Times are shown in US Eastern in this demo; the real build needs one agreed time zone.' },
    { tag: 'Privacy', title: 'Staff only, and aggregate by default', body: 'These pages show groups, not people. The one list of named students is "gone quiet", the same people the Students page already shows. Individual watch history belongs in the student\'s record, not here.' },
    { tag: 'Accessibility', title: 'Every chart has a table twin', body: '"Table view" on each chart shows the same numbers as a table. Charts can be read with the keyboard: Tab to a chart, then the arrow keys move through it and show the same detail as hovering. Color is never the only signal: legends, labels and tooltips repeat it.' },
    { tag: 'Sales', title: 'Revenue, orders and offers', body: '<b>Net revenue:</b> what students paid after coupons and sales, minus refunds, counted on the day of the order. <b>Orders:</b> paid enrollments (free seats added by staff are not orders). <b>Average order:</b> what a student paid per order, before refunds. <b>Discounts given:</b> list price minus price paid, on orders that used a coupon or sale. The change arrow for discounts is grey on purpose: more discounting is a choice, not good or bad. The same date range, course and cohort filters apply (a cohort here means the cohort a student joined through).' },
    { tag: 'Offers', title: 'Where the numbers come from', body: 'The Offers table lists every coupon and sale used in the period, and ones running now, with the orders they produced and what they cost. A row opens that offer on the Promotions page. Coupons and sales never add up: a student gets whichever price is lower, so a coupon used during a sale only counts if it beat the sale. Refunds are subtracted on the day of the original order; the latest days look better than they will because refunds take a week or two to arrive.' },
    { tag: 'Real build', title: 'Sales need the payment records', body: 'The real figures come from the payment provider (orders, amounts, discounts applied, refunds), not from enrollments. Keep a record per order of the price list, the offer used and the amount paid, so these pages never have to guess. Revenue is shown in one currency (US dollars); decide how other currencies are handled before launch.' },
    { tag: 'Demo', title: 'All numbers are invented', body: 'Generated from a few rules so the charts look like a real business (cohort launches spike, evenings are busy, lessons late in a course lose people). Only cohorts that have students appear. The date range is real: it ends today (Dec 7, 2026).' }
  ];
  U.shell({ role: 'staff', active: 'analytics', crumbs: [['Analytics']] });

  var TABS = [['overview', 'Overview'], ['sales', 'Sales'], ['content', 'Content'], ['cohorts', 'Cohorts']];
  var saved = U.store.get('an.f', {}) || {};
  function validCourse(id) { return id === 'all' || A.cohorts.some(function (s) { return s.c === id; }); }
  var st = { range: U.qs('r') || saved.range || '30', course: U.qs('c') || saved.course || 'all', cohort: U.qs('h') || saved.cohort || 'all', tab: (location.hash || '').slice(1) };
  if (!A.RANGES.some(function (r) { return r[0] === st.range; })) st.range = '30';
  if (!validCourse(st.course)) st.course = 'all';
  if (st.course === 'all' || !A.cohorts.some(function (s) { return s.c === st.course && s.h === st.cohort; })) st.cohort = 'all';
  if (!TABS.some(function (t) { return t[0] === st.tab; })) st.tab = 'overview';
  var tbl = {}, dirty = {};

  function scope() { return { course: st.course, cohort: st.cohort }; }
  function courseShort(id) { return M.getCourse(id).short; }
  function courseColor(id) { var i = A.COURSE_ORDER.indexOf(id); return 'var(--viz-s' + (Math.max(0, i) % 3 + 1) + ')'; }
  function cap(x) { return x.charAt(0).toUpperCase() + x.slice(1); }
  var DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
  function hr(h) { h = h % 24; return (h % 12 || 12) + (h < 12 ? ' am' : ' pm'); }
  function block(c) { var a = c * 2, b = a + 2, x = hr(a), y = hr(b); return x.slice(-2) === y.slice(-2) ? x.slice(0, -3) + ' to ' + y : x + ' to ' + y; }
  function dayStr(i, long) { return new Date(A.iso(A.F + i) + 'T12:00:00').toLocaleDateString('en-US', long ? { weekday: 'short', month: 'short', day: 'numeric' } : { month: 'short', day: 'numeric' }); }
  function pct(x) { return Math.round(x * 100) + '%'; }
  function chg(d) { var p = Math.round(d * 100); return p === 0 ? 'about the same' : (p > 0 ? '\u2212' : '+') + Math.abs(p) + ' pts'; }
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }
  function scopeLabel() {
    if (st.course === 'all') return 'All courses';
    var c = M.getCourse(st.course); if (st.cohort === 'all') return c.short + ', all cohorts';
    return c.short + ', ' + M.getCohort(st.course, st.cohort).label;
  }
  function largestCourse() {
    var tot = {}; A.cohorts.forEach(function (s) { tot[s.c] = (tot[s.c] || 0) + s.n; });
    return Object.keys(tot).sort(function (a, b) { return tot[b] - tot[a]; })[0];
  }

  /* ---------- page frame ---------- */
  var page = document.getElementById('page');
  page.innerHTML =
    '<div class="page-head"><div><h1 class="page-title">Analytics</h1><p class="page-sub">How students are using the courses and how sales are going: who is watching, where they stop, which cohorts need help, and what offers earned.</p></div>' +
      '<div class="row row--tight"><button type="button" class="btn" id="exportBtn">' + U.i('download') + 'Export CSV</button></div></div>' +
    '<div class="an-filters" role="group" aria-label="Filters"><div class="seg" id="rangeSeg" role="group" aria-label="Date range">' + A.RANGES.map(function (r) { return '<button type="button" data-r="' + r[0] + '" aria-pressed="' + (st.range === r[0]) + '">' + (r[0] === 'all' ? 'All time' : r[2] + ' days') + '</button>'; }).join('') + '</div>' +
      '<select class="select" id="course" aria-label="Course"><option value="all">All courses</option>' + A.COURSE_ORDER.filter(validCourse).concat(Object.keys(A.cohorts.reduce(function (o, s) { if (A.COURSE_ORDER.indexOf(s.c) < 0) o[s.c] = 1; return o; }, {}))).map(function (id) { return '<option value="' + id + '">' + U.esc(courseShort(id)) + '</option>'; }).join('') + '</select>' +
      '<select class="select" id="cohort" aria-label="Cohort"></select></div>' +
    '<p class="an-meta" id="meta"></p>' +
    '<div class="tabs" role="tablist" aria-label="Analytics views" style="margin-bottom:var(--s-5)">' + TABS.map(function (t) { return '<button type="button" class="tab" role="tab" id="tab-' + t[0] + '" data-t="' + t[0] + '" aria-controls="p-' + t[0] + '" aria-selected="' + (st.tab === t[0]) + '">' + t[1] + '</button>'; }).join('') + '</div>' +
    '<div class="an-panels" id="panels">' + TABS.map(function (t) { return '<div class="tab-panel" role="tabpanel" id="p-' + t[0] + '" aria-labelledby="tab-' + t[0] + '"' + (st.tab === t[0] ? '' : ' hidden') + '></div>'; }).join('') + '</div>';
  U.icons();
  document.getElementById('course').value = st.course;

  function paintCohortSelect() {
    var sel = document.getElementById('cohort');
    if (st.course === 'all') { sel.innerHTML = '<option value="all">All cohorts</option>'; sel.disabled = true; sel.title = 'Pick a course to filter by cohort'; return; }
    var list = A.cohorts.filter(function (s) { return s.c === st.course; }).sort(function (a, b) { return (b.start || 0) - (a.start || 0); });
    sel.disabled = list.length < 2; sel.title = '';
    sel.innerHTML = '<option value="all">All cohorts</option>' + list.map(function (s) { return '<option value="' + s.h + '">' + U.esc(s.cohort.label) + '</option>'; }).join('');
    sel.value = st.cohort;
  }
  function paintMeta() {
    var r = A.range(st.range), a = A.iso(A.F + r.from), b = A.iso(A.F + r.to);
    document.getElementById('meta').innerHTML = '<span><b>' + U.esc(U.fmt.range(a, b)) + '</b></span>' +
      (r.hasPrev ? '<span>Compared with ' + U.esc(U.fmt.range(A.iso(A.F + r.prevFrom), A.iso(A.F + r.prevTo))) + '</span>' : '<span>No comparison for all time</span>') +
      '<span>' + U.esc(scopeLabel()) + '</span><span>Updated today, 6:40 pm. Times in US Eastern.</span>';
  }

  /* ---------- chart card + table twin ---------- */
  function card(id, title, sub, legend, extra) {
    return '<section class="panel vz-card" id="' + id + '" aria-labelledby="' + id + '-t"><div class="vz-card__head"><div><h2 class="vz-card__title" id="' + id + '-t">' + title + '</h2>' + (sub ? '<p class="vz-card__sub">' + sub + '</p>' : '') + '</div>' +
      '<div class="vz-card__tools">' + (extra || '') + '<button type="button" class="btn btn--sm btn--ghost" data-tbl="' + id + '" aria-pressed="false">' + U.i('table', 'lucide--sm') + '<span>Table view</span></button></div></div>' +
      (legend ? '<div class="vz-legend">' + legend + '</div>' : '') + '<div class="vz-plot" id="' + id + '-plot"></div><div id="' + id + '-tbl" hidden></div></section>';
  }
  function setTbl(id) {
    var on = !!tbl[id], b = document.querySelector('[data-tbl="' + id + '"]'); if (!b) return;
    b.setAttribute('aria-pressed', String(on)); b.querySelector('span').textContent = on ? 'Chart view' : 'Table view';
    var ic = b.querySelector('.lucide'); if (ic) ic.setAttribute('data-lucide', on ? 'chart-column' : 'table');
    document.getElementById(id + '-plot').hidden = on; document.getElementById(id + '-tbl').hidden = !on;
    if (on) V.hideTip();
  }
  function fill(id, drawFn, tableHtml) { drawFn(document.getElementById(id + '-plot')); document.getElementById(id + '-tbl').innerHTML = tableHtml; setTbl(id); }
  function key(color, text, cls) { return '<span class="vz-key"><span class="vz-sw ' + (cls || '') + '"' + (color ? ' style="background:' + color + '"' : '') + '></span>' + U.esc(text) + '</span>'; }
  document.getElementById('panels').addEventListener('click', function (e) {
    var b = e.target.closest('[data-tbl]'); if (b) { tbl[b.dataset.tbl] = !tbl[b.dataset.tbl]; setTbl(b.dataset.tbl); U.icons(); return; }
    var go = e.target.closest('[data-go]'); if (go) { e.preventDefault(); setTab(go.dataset.go, true); }
  });

  /* ---------- headline numbers ---------- */
  function delta(cur, prev, r, upGood) {
    var vs = '<small>vs previous ' + r.days + ' days</small>';
    if (!r.hasPrev) return '<span class="vz-delta vz-delta--flat"><small>Since Jan 1</small></span>';
    if (!prev) return '<span class="vz-delta vz-delta--flat"><span class="vz-delta__v">' + U.i('minus') + 'New</span>' + vs + '</span>';
    var d = (cur - prev) / prev, p = Math.round(Math.abs(d) * 100);   // upGood: true = up is good, false = up is bad, null = neither (grey)
    if (p === 0) return '<span class="vz-delta vz-delta--flat"><span class="vz-delta__v">' + U.i('minus') + 'No change</span>' + vs + '</span>';
    var up = d > 0, good = upGood === null ? null : up === upGood;
    return '<span class="vz-delta ' + (good === null ? 'vz-delta--flat' : good ? 'vz-delta--up' : 'vz-delta--down') + '"><span class="vz-delta__v">' + U.i(up ? 'arrow-up-right' : 'arrow-down-right') + (up ? 'Up ' : 'Down ') + V.n(p) + '%</span>' + vs + '</span>';
  }
  function tile(label, valueHtml, foot) { return '<div class="vz-kpi"><div class="vz-kpi__label">' + label + '</div><div class="vz-kpi__value">' + valueHtml + '</div><div class="vz-kpi__foot">' + foot + '</div></div>'; }
  function kpiStrip(K, r) {
    function t(label, k, fmt, unit) { return tile(label, fmt(k.value) + (unit ? '<small>' + unit + '</small>' : ''), delta(k.value, k.prev, r, true) + V.spark(k.spark)); }
    var prog = K.progress.value == null ? tile('Average progress', '<span class="muted">None yet</span>', '<span class="vz-delta vz-delta--flat"><small>No cohort here has started</small></span>')
      : tile('Average progress', K.progress.value + '%', '<span class="vz-delta vz-delta--flat"><small>' + plural(K.progress.cohorts, 'started cohort') + ', ' + V.n(K.progress.students) + ' students</small></span><div class="vz-meter" role="img" aria-label="Average progress ' + K.progress.value + ' percent"><i style="width:' + K.progress.value + '%"></i></div>');
    return '<div class="vz-kpis">' + t('Students watching', K.watching, V.n) + t('Hours watched', K.hours, V.n, 'hrs') + t('Lessons finished', K.done, V.n) + t('New enrollments', K.enrolled, V.n) + prog + '</div>';
  }

  /* ---------- highlights: plain-language readouts that point at something to do ---------- */
  function topCohortByHours(sc, r) {
    var best = null, bv = -1; A.scoped(sc).forEach(function (s) { var t = 0; for (var i = r.from; i <= r.to; i++) t += s.hours[i]; if (t > bv) { bv = t; best = s; } }); return best;
  }
  function highlights(sc, r, K, heat) {
    var rows = [], top = topCohortByHours(sc, r);
    var topLab = top ? (top.course.short + (top.course.cohorts.length > 1 ? ', ' + top.cohort.label : '')) : '';
    if (r.hasPrev && K.hours.prev) {
      var d = Math.round((K.hours.value - K.hours.prev) / K.hours.prev * 100);
      rows.push(['trending-' + (d >= 0 ? 'up' : 'down'), d >= 0 ? '' : 'warn', '<b>Watch time is ' + (d >= 0 ? 'up ' : 'down ') + V.n(Math.abs(d)) + '%</b> on the previous ' + r.days + ' days' + (top && A.scoped(sc).length > 1 ? ', and most of it comes from ' + U.esc(topLab) + '.' : '.'), null]);
    } else rows.push(['clock', '', '<b>' + V.n(K.hours.value) + ' hours watched</b> in this period' + (top && A.scoped(sc).length > 1 ? ', most of them in ' + U.esc(topLab) + '.' : '.'), null]);
    var cid = st.course === 'all' ? largestCourse() : st.course, L = A.lessonScope(cid, st.cohort);
    var worst = L.lessons.slice().sort(function (a, b) { return b.drop - a.drop; })[0];
    if (worst && worst.drop > 0.02) rows.push(['chart-line', 'warn', '<b>' + U.esc(L.course.dayLabel || 'Day') + ' ' + worst.day + ', Part ' + worst.part + '</b> loses the most students in ' + U.esc(L.course.short) + ': ' + Math.round(worst.drop * 100) + ' points fewer finish it than the lesson before.', ['content', 'See lessons']]);
    var colTot = []; for (var c = 0; c < 12; c++) { var t = 0; for (var rr = 0; rr < 7; rr++) t += heat.cells[rr * 12 + c]; colTot.push(t); }
    var pk = colTot.indexOf(Math.max.apply(null, colTot));
    if (heat.total > 0) rows.push(['moon', '', '<b>Most watching happens from ' + block(pk) + '</b> Eastern. Announcements and live Q&amp;A land best then.', null]);
    return '<ul class="attn panel" aria-label="Highlights">' + rows.map(function (x) {
      return '<li class="attn__row"><span class="attn__ico' + (x[1] ? ' attn__ico--' + x[1] : '') + '">' + U.i(x[0]) + '</span><div class="grow">' + x[2] + '</div>' + (x[3] ? '<button type="button" class="btn btn--sm" data-go="' + x[3][0] + '">' + x[3][1] + '</button>' : '') + '</li>';
    }).join('') + '</ul>';
  }

  /* ---------- overview ---------- */
  function renderOverview() {
    var host = document.getElementById('p-overview'), sc = scope(), r = A.range(st.range), K = A.kpis(sc, r), heat = A.heat(sc, r);
    var starts = A.starts(sc, r), act = A.daily(sc, 'active', r.from, r.to), hrs = A.daily(sc, 'hours', r.from, r.to), dn = A.daily(sc, 'done', r.from, r.to), en = A.daily(sc, 'enr', r.from, r.to);
    var E = A.enrollSeries(sc, r);
    host.innerHTML = '<div class="an-stack">' + kpiStrip(K, r) + highlights(sc, r, K, heat) +
      card('c-act', 'Students watching each day', 'Students who watched at least a minute. Triangles mark the day a cohort started.',
        key('var(--viz-s1)', 'Students watching', 'vz-sw--line') + (starts.length ? key(null, 'Cohort start', 'vz-sw--tri') : '')) +
      '<div class="an-grid2">' +
        card('c-heat', 'When students watch', 'Hours watched by day and time of day (US Eastern). Busier times stand out more.', '') +
        card('c-enr', 'New enrollments', r.days <= 31 ? 'Per day.' : 'Per week, the last week ending today.', E.courses.length > 1 ? E.courses.map(function (c) { return key(courseColor(c), courseShort(c)); }).join('') : '') +
      '</div></div>';
    var peak = 0, pi = 0; act.forEach(function (v, i) { if (v > peak) { peak = v; pi = i; } });
    fill('c-act', function (h) {
      V.line(h, { values: act, height: 250, xLabel: function (i) { return dayStr(i + r.from); },
        aria: 'Line chart of students watching each day, ' + dayStr(r.from) + ' to ' + dayStr(r.to) + '. Highest: ' + V.n(peak) + ' on ' + dayStr(pi + r.from) + '. Latest: ' + V.n(act[act.length - 1]) + '.',
        marks: starts.map(function (s) { return { i: s.i - r.from, label: s.label }; }),
        tip: function (i) { var ss = starts.filter(function (s) { return s.i - r.from === i; }); return { head: dayStr(i + r.from, true), rows: [{ key: 'var(--viz-s1)', name: 'students watching', value: V.n(act[i]) }, { key: null, name: 'hours watched', value: V.n(hrs[i]) }], note: ss.length ? 'Cohort start: ' + ss.map(function (s) { return s.label; }).join('; ') : '' }; } });
    }, V.table('Students watching each day', ['Date', 'Students watching', 'Hours watched', 'Lessons finished', 'New enrollments'], act.map(function (v, i) { return [dayStr(i + r.from, true), V.n(v), V.n(hrs[i]), V.n(dn[i]), V.n(en[i])]; }), 1));
    var hrsAll = heat.cells;
    fill('c-heat', function (h) {
      V.heat(h, { cells: hrsAll, rowLabels: DAYS.map(function (d) { return d.slice(0, 3); }), colLabels: ['12a', '', '4a', '', '8a', '', '12p', '', '4p', '', '8p', ''],
        aria: 'Heat map of hours watched by day of week and time of day. Busiest: ' + DAYS[Math.floor(hrsAll.indexOf(Math.max.apply(null, hrsAll)) / 12)] + ', ' + block(hrsAll.indexOf(Math.max.apply(null, hrsAll)) % 12) + '.',
        tip: function (i) { return { head: DAYS[Math.floor(i / 12)] + ', ' + block(i % 12), rows: [{ key: 'var(--seq-5)', name: 'hours watched', value: V.n(hrsAll[i]) }] }; } });
      var sc2 = document.createElement('div'); sc2.className = 'vz-scale'; sc2.innerHTML = 'Fewer hours ' + [1, 2, 3, 4, 5, 6, 7].map(function (k) { return '<i style="background:var(--seq-' + k + ')"></i>'; }).join('') + ' More hours'; h.appendChild(sc2);
    }, V.table('Hours watched by day and time', ['Day'].concat([0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11].map(block)), DAYS.map(function (d, rr) { return [d].concat([0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11].map(function (c) { return V.n(hrsAll[rr * 12 + c]); })); }), 1));
    var tot = E.buckets.map(function (b) { return b.values.reduce(function (a, x) { return a + x; }, 0); });
    function bLabel(b) { return E.step === 1 ? dayStr(b.a, true) : 'Week of ' + dayStr(b.a) + ' to ' + dayStr(b.b); }
    fill('c-enr', function (h) {
      if (!tot.some(Boolean)) { h.innerHTML = '<p class="muted" style="padding:var(--s-6) 0">No new enrollments in this period.</p>'; return; }
      var n = E.buckets.length, xl = V.tickIdx(n, Math.max(2, Math.min(6, Math.floor((h.clientWidth - 48) / 84)))).map(function (k) { return { i: k, text: dayStr(E.buckets[k].a), anchor: k === n - 1 && n > 3 ? 'end' : 'middle' }; });
      V.columns(h, { cats: E.buckets.map(function (b) { return { values: b.values, group: 0 }; }), colorOf: function (c, si) { return courseColor(E.courses[si]); }, height: 250, xLabels: xl,
        aria: 'Stacked column chart of new enrollments ' + (E.step === 1 ? 'per day' : 'per week') + ' by course. Total in this period: ' + V.n(tot.reduce(function (a, x) { return a + x; }, 0)) + '.',
        tip: function (i) { var b = E.buckets[i], rows = E.courses.map(function (c, si) { return { key: courseColor(c), name: courseShort(c), value: V.n(b.values[si]) }; }); if (E.courses.length > 1) rows.push({ key: null, name: 'total', value: V.n(tot[i]) }); return { head: bLabel(b), rows: rows }; } });
    }, V.table('New enrollments', [E.step === 1 ? 'Day' : 'Week'].concat(E.courses.map(courseShort)).concat(E.courses.length > 1 ? ['Total'] : []), E.buckets.map(function (b, i) { return [bLabel(b)].concat(b.values.map(V.n)).concat(E.courses.length > 1 ? [V.n(tot[i])] : []); }), 1));
  }

  /* ---------- content ---------- */
  function lessonName(L, x) { return (L.course.dayLabel || 'Day') + ' ' + x.day + ', Part ' + x.part; }
  function renderContent() {
    var host = document.getElementById('p-content'), sc = scope(), r = A.range(st.range), cid = st.course === 'all' ? largestCourse() : st.course, L = A.lessonScope(cid, st.cohort);
    var autoNote = st.course === 'all' ? ' Your largest course is shown; pick another in the filters.' : '';
    var filesTop = A.topFiles(sc, r, 8);
    if (!L.lessons.length) {
      var up = A.cohorts.filter(function (s) { return s.c === cid && (st.cohort === 'all' || s.h === st.cohort); })[0];
      host.innerHTML = '<div class="panel an-empty">' + U.i('chart-line') + '<h3>No viewing to show yet</h3><p>' + (up && up.upcoming ? U.esc(up.course.short + ', ' + up.cohort.label) + ' starts ' + U.esc(U.fmt.short(up.cohort.start)) + '. Lesson numbers appear once students start watching.' : 'Nobody in this view has started a lesson.') + '</p>' + (st.cohort !== 'all' ? '<button type="button" class="btn" id="allCoh">Show all cohorts</button>' : '') + '</div>';
      U.icons(); var b = document.getElementById('allCoh'); if (b) b.addEventListener('click', function () { st.cohort = 'all'; document.getElementById('cohort').value = 'all'; changed(); });
      return;
    }
    var worst = L.lessons.slice().sort(function (a, b) { return b.drop - a.drop; }).slice(0, 5).filter(function (x) { return x.drop > 0.005; }), worstIds = {}; worst.slice(0, 3).forEach(function (x) { worstIds[x.id] = 1; });
    var re = L.lessons.slice().sort(function (a, b) { return b.rewatch - a.rewatch; }).slice(0, 6);
    var days = [], g0 = 0; L.lessons.forEach(function (x, i) { if (i === L.lessons.length - 1 || L.lessons[i + 1].day !== x.day) { days.push({ from: g0, to: i, text: (L.course.dayLabel || 'Day') + ' ' + x.day, short: (L.course.dayLabel || 'Day').charAt(0) + x.day }); g0 = i + 1; } });
    var cohLabel = st.cohort === 'all' ? plural(L.cohorts.length, 'cohort') : M.getCohort(cid, st.cohort).label;
    var link = function (x) { return 'course.php?c=' + cid + '&h=' + L.baseCohort.h + '&focus=' + x.slot; };
    host.innerHTML = '<div class="an-stack"><div class="an-grid3">' +
        card('c-les', 'Where students drop off', U.esc(L.course.short) + ', ' + U.esc(cohLabel) + ', ' + V.n(L.students) + ' students who have started. Share who finished each lesson (the date range does not apply).' + autoNote,
          key('var(--viz-s1)', 'Biggest drops') + key('var(--viz-mute)', 'Other lessons')) +
        '<section class="panel vz-card" aria-labelledby="dropH"><div class="vz-card__head"><div><h2 class="vz-card__title" id="dropH">Biggest drop-offs</h2><p class="vz-card__sub">Compared with the lesson before it.</p></div></div>' +
          (worst.length ? '<ol class="an-list">' + worst.map(function (x, i) { var prev = L.lessons[x.i - 1]; return '<li class="an-list__row"><span class="an-rank">' + (i + 1) + '</span><div class="grow"><div class="an-list__t">' + U.esc(lessonName(L, x)) + '</div><div class="an-list__s truncate">' + U.esc(x.title) + '</div><div class="an-list__s">From ' + pct(prev.p) + ' to ' + pct(x.p) + ' finished</div></div><span class="an-list__v">&minus;' + Math.round(x.drop * 100) + ' pts</span><a class="btn btn--sm btn--ghost btn--icon" href="' + link(x) + '" aria-label="Open ' + U.esc(lessonName(L, x)) + ' in the editor" title="Open in the editor">' + U.i('arrow-up-right') + '</a></li>'; }).join('') + '</ol>' : '<p class="muted">No lesson stands out.</p>') + '</section></div>' +
      '<div class="an-eq">' +
        card('c-re', 'Most rewatched lessons', 'Share of students who finished the lesson and then watched part of it again. A high number can mean a hard topic or an unclear explanation.', '') +
        card('c-files', 'Most downloaded files', 'Downloads in this date range' + (st.course === 'all' ? ', across all courses' : '') + '.', '') +
      '</div></div>';
    var cats = L.lessons.map(function (x) { return { values: [x.p * 100], hl: !!worstIds[x.id], group: x.day }; });
    fill('c-les', function (h) {
      V.columns(h, { cats: cats, colorOf: function (c) { return c.hl ? 'var(--viz-s1)' : 'var(--viz-mute)'; }, yMax: 100, fmtY: function (v) { return v + '%'; }, groups: days, height: 280,
        aria: 'Column chart of the share of students who finished each lesson of ' + L.course.short + '. It falls from ' + pct(L.lessons[0].p) + ' at the first lesson to ' + pct(L.lessons[L.lessons.length - 1].p) + ' at the last. Biggest drops: ' + worst.slice(0, 3).map(function (x) { return lessonName(L, x); }).join(', ') + '.',
        tip: function (i) { var x = L.lessons[i]; return { head: lessonName(L, x), rows: [{ key: 'var(--viz-s1)', name: 'finished', value: pct(x.p) }, { key: null, name: 'started', value: pct(x.started) }, { key: null, name: 'vs previous lesson', value: chg(x.drop) }], note: x.title }; } });
    }, V.table('Share of students who finished each lesson', ['Lesson', 'Title', 'Finished', 'Started', 'Change vs previous'], L.lessons.map(function (x) { return [lessonName(L, x), x.title, pct(x.p), pct(x.started), chg(x.drop)]; }), 2));
    fill('c-re', function (h) {
      V.hbars(h, { max: Math.max.apply(null, re.map(function (x) { return x.rewatch; })) * 1.3, items: re.map(function (x) { return { label: lessonName(L, x), sub: x.title, value: x.rewatch, text: pct(x.rewatch), tip: { head: lessonName(L, x), rows: [{ key: 'var(--viz-s1)', name: 'watch again', value: pct(x.rewatch) }], note: x.title } }; }) });
    }, V.table('Most rewatched lessons', ['Lesson', 'Title', 'Watch again'], re.map(function (x) { return [lessonName(L, x), x.title, pct(x.rewatch)]; }), 2));
    fill('c-files', function (h) {
      if (!filesTop.length) { h.innerHTML = '<p class="muted">No downloads in this period.</p>'; return; }
      V.hbars(h, { items: filesTop.map(function (f) { return { label: f.name, sub: st.course === 'all' ? f.course : f.lesson, value: f.n, text: V.n(f.n), tip: { head: f.name, rows: [{ key: 'var(--viz-s1)', name: 'downloads', value: V.n(f.n) }], note: f.course + ', ' + f.lesson } }; }) });
    }, V.table('Most downloaded files', ['File', 'Course', 'Lesson', 'Downloads'], filesTop.map(function (f) { return [f.name, f.course, f.lesson, V.n(f.n)]; }), 3));
  }

  /* ---------- cohorts ---------- */
  function renderCohorts() {
    var host = document.getElementById('p-cohorts'), sc = scope(), rows = A.cohortRows(sc), quiet = A.quiet(sc), multi = st.course === 'all';
    var stat = function (x) { return x.status.indexOf('Starts') === 0 ? '<span class="badge badge--live"><span class="badge__dot"></span>' + U.esc(x.status.replace(/\d{4}-\d{2}-\d{2}/, function (d) { return U.fmt.short(d); })) + '</span>' : x.status === 'Live' ? '<span class="badge badge--live"><span class="badge__dot"></span>Live now</span>' : '<span class="badge">' + U.esc(x.status) + '</span>'; };
    var tot = rows.reduce(function (t, x) { return t + x.n; }, 0);
    host.innerHTML = '<div class="an-stack"><section class="panel vz-card" aria-labelledby="chH"><div class="vz-card__head"><div><h2 class="vz-card__title" id="chH">Progress by cohort</h2><p class="vz-card__sub">Where each cohort&rsquo;s students are right now (' + V.n(tot) + ' students). Only cohorts with students are listed. The date range does not change this.</p></div></div>' +
        '<div class="vz-legend">' + key(null, 'Finished the course', 'is-done') + key(null, 'In progress', 'is-prog') + key(null, 'Not started', 'is-none') + '</div>' +
        (rows.length ? '<div class="table-wrap"><table class="table vz-stack"><thead><tr><th>Cohort</th><th>Dates</th><th class="num">Students</th><th style="min-width:170px">Progress</th><th class="num">Finished</th><th class="num">Average</th><th class="num">Watching this week</th><th>Status</th></tr></thead><tbody>' + rows.map(function (x) {
          var s = x.spec, many = s.course.cohorts.length > 1;
          return '<tr tabindex="0" data-href="course.php?c=' + s.c + '&h=' + s.h + '"><td><div style="font-weight:550">' + U.esc(many ? s.cohort.label : s.course.short) + '</div>' + (many ? '<div class="muted" style="font-size:12.5px">' + U.esc(s.course.short) + '</div>' : '') + '</td><td class="muted nowrap" data-label="Dates">' + U.esc(U.fmt.range(s.cohort.start, s.cohort.end)) + '</td><td class="num" data-label="Students">' + V.n(x.n) + '</td>' +
            '<td data-label="Progress">' + V.seg([{ v: x.completed, cls: 'is-done', label: 'finished' }, { v: x.inProg, cls: 'is-prog', label: 'in progress' }, { v: x.notStarted, cls: 'is-none', label: 'not started' }]) + '</td>' +
            '<td class="num" data-label="Finished">' + (x.upcoming ? '<span class="muted">--</span>' : x.completed + '%') + '</td><td class="num" data-label="Average">' + (x.upcoming ? '<span class="muted">--</span>' : x.avg + '%') + '</td><td class="num" data-label="Watching this week">' + (x.upcoming ? '<span class="muted">--</span>' : V.n(x.week)) + '</td><td data-label="Status">' + stat(x) + '</td></tr>';
        }).join('') + '</tbody></table></div>' : '<div class="an-empty">' + U.i('users') + '<p>No cohorts with students in this view.</p></div>') + '</section>' +
      '<section class="panel vz-card" aria-labelledby="qH"><div class="vz-card__head"><div><h2 class="vz-card__title" id="qH">Students who have gone quiet <span class="pct" style="margin-left:6px">' + quiet.length + '</span></h2><p class="vz-card__sub">Under 25% complete and idle for 5 days or more (stalled), or idle for 3 weeks (inactive). The same people as the Students page.</p></div><a class="small-link" href="students.php?f=stalled">All students</a></div>' +
        (quiet.length ? '<div class="table-wrap"><table class="table vz-stack"><thead><tr><th>Student</th><th>Course</th><th>Last active</th><th class="num">Progress</th><th></th></tr></thead><tbody>' + quiet.map(function (s) {
          var e = s.enr.filter(function (e2) { return (st.course === 'all' || e2.c === st.course) && (st.cohort === 'all' || e2.h === st.cohort); })[0] || s.enr[0], c = M.getCourse(e.c), h = M.getCohort(e.c, e.h);
          return '<tr><td><div style="font-weight:550">' + U.esc(s.name) + '</div><div class="muted" style="font-size:12.5px">' + U.esc(s.email) + '</div></td><td data-label="Course">' + U.esc(c.short) + '<div class="muted" style="font-size:12.5px">' + U.esc(c.cohorts.length > 1 ? h.label : c.format) + '</div></td><td class="nowrap" data-label="Last active">' + U.esc(s.last) + ' <span class="badge ' + (s.status === 'stalled' ? 'badge--warn' : '') + '" style="margin-left:6px">' + cap(s.status) + '</span></td><td class="num" data-label="Progress">' + e.pct + '%</td><td class="num" data-label=""><a class="btn btn--sm" href="students.php?s=' + s.id + '">View</a></td></tr>';
        }).join('') + '</tbody></table></div>' : '<p class="muted">No one has gone quiet in this view.</p>') + '</section></div>';
    U.$$('tr[data-href]', host).forEach(function (tr) { tr.addEventListener('click', function () { location.href = tr.dataset.href; }); tr.addEventListener('keydown', function (e) { if (e.key === 'Enter') location.href = tr.dataset.href; }); });
  }

  /* ---------- sales ---------- */
  function usd(v) { return '$' + V.n(v); }
  function usd2(v) { return '$' + (Math.round(v * 100) / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function usdAxis(v) { return '$' + V.k(v); }
  function offerText(p) { return p.type === 'percent' ? p.value + '% off' : '$' + p.value + ' off'; }
  function offerWhere(p) { if (p.courses === 'all') return 'every course'; var n = p.courses.map(function (id) { var c = M.getCourse(id); return c ? c.short : id; }); return n.length > 2 ? n.length + ' courses' : n.join(' and '); }
  function add(a, b) { return a + b; }

  function salesStrip(K, r) {
    function t(label, k, fmt, upGood) { return tile(label, fmt(k.value), delta(k.value, k.prev, r, upGood) + V.spark(k.spark)); }
    return '<div class="vz-kpis">' + t('Net revenue', K.net, usd, true) + t('Orders', K.orders, V.n, true) + t('Average order', K.aov, usd2, true) + t('Discounts given', K.disc, usd, null) + t('Refunds', K.refund, usd, false) + '</div>';
  }
  function salesHighlights(sc, r, K, split, offers, bd) {
    var rows = [], top = bd.rows[0], many = bd.rows.length > 1;
    if (r.hasPrev && K.net.prev) {
      var d = Math.round((K.net.value - K.net.prev) / K.net.prev * 100);
      rows.push(['trending-' + (d >= 0 ? 'up' : 'down'), d >= 0 ? '' : 'warn', '<b>Revenue is ' + (d >= 0 ? 'up ' : 'down ') + V.n(Math.abs(d)) + '%</b> on the previous ' + r.days + ' days, from ' + usd(K.net.prev) + ' to ' + usd(K.net.value) + (many && top ? ', and most of it comes from ' + U.esc(top.label) + '.' : '.')]);
    } else rows.push(['wallet', '', '<b>' + usd(K.net.value) + ' net revenue</b> from ' + V.n(K.orders.value) + ' orders in this period' + (many && top ? ', most of it from ' + U.esc(top.label) + '.' : '.')]);
    var onOffer = split.coupon + split.sale, pc = split.orders ? Math.round(onOffer / split.orders * 100) : 0, best = offers[0];
    rows.push(['ticket-percent', '', '<b>' + pc + '% of orders used an offer</b>, taking ' + usd(K.disc.value) + ' off list prices.' + (best && best.uses ? ' ' + U.esc(best.p.code || best.p.name) + ' brought in the most: ' + usd(best.net) + ' from ' + V.n(best.uses) + ' orders.' : ''), 'promotions.php', 'Manage offers']);
    var next = M.PROMOS.filter(function (p) { return M.promoStatus(p) === 'scheduled' && (sc.course === 'all' || M.promoApplies(p, sc.course)); }).sort(function (a, b) { return a.start < b.start ? -1 : 1; })[0];
    if (next) rows.push(['calendar-clock', '', '<b>' + U.esc(next.name) + ' starts ' + U.fmt.short(next.start) + '</b>: ' + offerText(next) + ' ' + U.esc(offerWhere(next)) + '.', 'promotions.php?open=' + next.id, 'Open']);
    else if (K.refundN.value) rows.push(['undo-2', '', '<b>' + V.n(K.refundN.value) + ' refund' + (K.refundN.value === 1 ? '' : 's') + '</b> (' + usd(K.refund.value) + ') in this period, ' + (K.refundN.value / K.orders.value * 100).toFixed(1) + '% of orders.']);
    return '<ul class="attn panel" aria-label="Highlights">' + rows.map(function (x) {
      return '<li class="attn__row"><span class="attn__ico' + (x[1] ? ' attn__ico--' + x[1] : '') + '">' + U.i(x[0]) + '</span><div class="grow">' + x[2] + '</div>' + (x[3] ? '<a class="btn btn--sm" href="' + x[3] + '">' + x[4] + '</a>' : '') + '</li>';
    }).join('') + '</ul>';
  }
  function renderSales() {
    var host = document.getElementById('p-sales'), sc = scope(), r = A.range(st.range), K = SL.kpis(sc, r);
    if (!K.orders.value) {
      host.innerHTML = '<div class="panel an-empty">' + U.i('wallet') + '<h3>No orders to show</h3><p>Nobody bought ' + (st.course === 'all' ? 'a course' : U.esc(courseShort(st.course))) + ' in this period. Try a longer date range' + (st.cohort !== 'all' ? ' or all cohorts' : '') + '.</p>' + (st.range !== 'all' ? '<button type="button" class="btn" id="salesAll">Show all time</button>' : '') + '</div>';
      U.icons(); var ba = document.getElementById('salesAll'); if (ba) ba.addEventListener('click', function () { st.range = 'all'; U.$$('#rangeSeg button').forEach(function (x) { x.setAttribute('aria-pressed', String(x.dataset.r === 'all')); }); changed(); });
      return;
    }
    var split = SL.paidSplit(sc, r), offers = SL.offers(sc, r), bd = SL.breakdown(sc, r), R = SL.revSeries(sc, r), many = R.courses.length > 1;
    var tot = R.buckets.map(function (b) { return b.values.reduce(add, 0); }), grand = tot.reduce(add, 0);
    function bLabel(b) { return R.step === 1 ? dayStr(b.a, true) : 'Week of ' + dayStr(b.a) + ' to ' + dayStr(b.b); }
    var offerRows = offers.map(function (o) {
      var p = o.p;
      return '<tr tabindex="0" data-href="promotions.php?open=' + p.id + '"><td><div style="font-weight:550">' + U.esc(p.name) + '</div><div class="muted" style="font-size:12.5px">' + (p.kind === 'coupon' ? '<span class="mono">' + U.esc(p.code) + '</span>' : 'Automatic sale') + '</div></td>' +
        '<td data-label="Discount">' + U.esc(offerText(p)) + '<div class="muted" style="font-size:12.5px">' + U.esc(offerWhere(p)) + '</div></td><td class="num" data-label="Orders">' + V.n(o.uses) + '</td><td class="num" data-label="Revenue">' + usd(o.net) + '</td><td class="num" data-label="Discount given">' + usd(o.disc) + '</td><td class="num" data-label="Share of orders">' + pct(o.share) + '</td><td data-label="Status">' + U.promoBadge(o.status) + '</td></tr>';
    }).join('');
    var byCard = bd.rows.length > 1 ? card('c-by', bd.byCohort ? 'Revenue by cohort' : 'Revenue by course', 'Net revenue in this period' + (bd.byCohort ? ', by the cohort a student joined.' : '.'), '') : '';
    host.innerHTML = '<div class="an-stack">' + salesStrip(K, r) + salesHighlights(sc, r, K, split, offers, bd) +
      card('c-rev', 'Revenue', (r.days <= 31 ? 'Per day' : 'Per week, the last week ending today') + '. After discounts and refunds, counted on the day of the order.', many ? R.courses.map(function (c) { return key(courseColor(c), courseShort(c)); }).join('') : '') +
      (byCard ? '<div class="an-grid2">' + byCard + card('c-paid', 'How students paid', 'Share of orders by the price paid. Coupons and sales do not combine: a student gets whichever price is lower.', '') + '</div>' : card('c-paid', 'How students paid', 'Share of orders by the price paid. Coupons and sales do not combine: a student gets whichever price is lower.', '')) +
      '<section class="panel vz-card" aria-labelledby="ofH"><div class="vz-card__head"><div><h2 class="vz-card__title" id="ofH">Offers <span class="pct" style="margin-left:6px">' + offers.length + '</span></h2><p class="vz-card__sub">Coupons and sales that were used in this period, and ones running now. Revenue is what students paid on those orders, before refunds.</p></div><a class="small-link" href="promotions.php">Manage offers</a></div>' +
        (offers.length ? '<div class="table-wrap"><table class="table vz-stack"><thead><tr><th>Offer</th><th>Discount</th><th class="num">Orders</th><th class="num">Revenue</th><th class="num">Discount given</th><th class="num">Share of orders</th><th>Status</th></tr></thead><tbody>' + offerRows + '</tbody></table></div>' : '<p class="muted">No coupon or sale was used in this period.</p>') + '</section></div>';
    fill('c-rev', function (h) {
      var n = R.buckets.length, xl = V.tickIdx(n, Math.max(2, Math.min(6, Math.floor((h.clientWidth - 48) / 84)))).map(function (k) { return { i: k, text: dayStr(R.buckets[k].a), anchor: k === n - 1 && n > 3 ? 'end' : 'middle' }; });
      V.columns(h, { cats: R.buckets.map(function (b) { return { values: b.values, group: 0 }; }), colorOf: function (c, si) { return courseColor(R.courses[si]); }, height: 250, xLabels: xl, fmtY: usdAxis,
        aria: 'Stacked column chart of net revenue ' + (R.step === 1 ? 'per day' : 'per week') + ' by course. Total in this period: ' + usd(grand) + '.',
        tip: function (i) { var b = R.buckets[i], rows = R.courses.map(function (c, si) { return { key: courseColor(c), name: courseShort(c), value: usd(b.values[si]) }; }); if (R.courses.length > 1) rows.push({ key: null, name: 'total', value: usd(tot[i]) }); return { head: bLabel(b), rows: rows }; } });
    }, V.table('Net revenue', [R.step === 1 ? 'Day' : 'Week'].concat(R.courses.map(courseShort)).concat(many ? ['Total'] : []), R.buckets.map(function (b, i) { return [bLabel(b)].concat(b.values.map(usd)).concat(many ? [usd(tot[i])] : []); }), 1));
    if (byCard) fill('c-by', function (h) {
      V.hbars(h, { items: bd.rows.map(function (x) { return { label: x.label, sub: V.n(x.orders) + ' orders, average ' + usd2(x.aov), value: x.net, text: usd(x.net), color: courseColor(x.course), tip: { head: x.label, rows: [{ key: courseColor(x.course), name: 'net revenue', value: usd(x.net) }, { key: null, name: 'orders', value: V.n(x.orders) }, { key: null, name: 'average order', value: usd2(x.aov) }] } }; }) });
    }, V.table(bd.byCohort ? 'Revenue by cohort' : 'Revenue by course', [bd.byCohort ? 'Cohort' : 'Course', 'Orders', 'Net revenue', 'Average order'], bd.rows.map(function (x) { return [x.label, V.n(x.orders), usd(x.net), usd2(x.aov)]; }), 1));
    fill('c-paid', function (h) {
      var o = split.orders || 1, L = [['is-full', 'Full price', split.full, 0], ['is-coupon', 'Coupon code', split.coupon, split.couponDisc], ['is-sale', 'Sale price', split.sale, split.saleDisc]];
      h.innerHTML = '<div class="an-paid">' + V.seg([{ v: split.full, cls: 'is-full', label: 'full price' }, { v: split.coupon, cls: 'is-coupon', label: 'with a coupon' }, { v: split.sale, cls: 'is-sale', label: 'on sale' }]) +
        '<ul class="an-paid__list">' + L.map(function (x) { return '<li><span class="vz-sw ' + x[0] + '"></span><span class="grow">' + x[1] + '</span><span class="num">' + V.n(x[2]) + ' orders</span><span class="num muted">' + pct(x[2] / o) + '</span><span class="num muted">' + (x[3] ? usd(x[3]) + ' off' : 'no discount') + '</span></li>'; }).join('') + '</ul></div>';
    }, V.table('How students paid', ['Price paid', 'Orders', 'Share of orders', 'Discount given'], [['Full price', V.n(split.full), pct(split.full / o()), '$0'], ['Coupon code', V.n(split.coupon), pct(split.coupon / o()), usd(split.couponDisc)], ['Sale price', V.n(split.sale), pct(split.sale / o()), usd(split.saleDisc)]], 1));
    function o() { return split.orders || 1; }
    U.$$('tr[data-href]', host).forEach(function (tr) { tr.addEventListener('click', function () { location.href = tr.dataset.href; }); tr.addEventListener('keydown', function (e) { if (e.key === 'Enter') location.href = tr.dataset.href; }); });
  }
  function exportSales() {
    var sc = scope(), r = A.range(st.range), O = SL.daily(sc, 'orders', r.from, r.to), G = SL.daily(sc, 'gross', r.from, r.to), D = SL.daily(sc, 'disc', r.from, r.to), RF = SL.daily(sc, 'refund', r.from, r.to), NT = SL.daily(sc, 'net', r.from, r.to);
    var csv = 'Date,Orders,Gross sales (USD),Discounts (USD),Refunds (USD),Net revenue (USD)\n' + O.map(function (v, i) { return [A.iso(A.F + r.from + i), v, G[i].toFixed(2), D[i].toFixed(2), RF[i].toFixed(2), NT[i].toFixed(2)].join(','); }).join('\n') + '\n';
    var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'sales-' + st.range + '-days.csv'; document.body.appendChild(a); a.click(); a.remove();
    U.toast('Exported ' + O.length + ' days of sales for ' + scopeLabel(), { icon: 'download' });
  }

  /* ---------- wiring ---------- */
  var renderers = { overview: renderOverview, sales: renderSales, content: renderContent, cohorts: renderCohorts };
  function paintTab(t) { renderers[t](); U.icons(); dirty[t] = false; }
  function changed() {
    U.store.set('an.f', { range: st.range, course: st.course, cohort: st.cohort });
    paintCohortSelect(); paintMeta(); TABS.forEach(function (t) { dirty[t[0]] = true; });
    var p = document.getElementById('panels'); p.classList.add('is-loading'); V.hideTip();
    setTimeout(function () { paintTab(st.tab); p.classList.remove('is-loading'); }, 120);
  }
  function setTab(t, scrollTop) {
    st.tab = t; history.replaceState(null, '', location.pathname + location.search + '#' + t);
    TABS.forEach(function (x) { document.getElementById('tab-' + x[0]).setAttribute('aria-selected', String(x[0] === t)); document.getElementById('p-' + x[0]).hidden = x[0] !== t; });
    V.hideTip(); if (dirty[t] !== false) paintTab(t);
    if (scrollTop) { var main = document.getElementById('tab-' + t); if (main && main.scrollIntoView) main.scrollIntoView({ block: 'start' }); }
  }
  document.getElementById('rangeSeg').addEventListener('click', function (e) {
    var b = e.target.closest('[data-r]'); if (!b || b.dataset.r === st.range) return; st.range = b.dataset.r;
    U.$$('#rangeSeg button').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); changed();
  });
  document.getElementById('course').addEventListener('change', function (e) { st.course = e.target.value; st.cohort = 'all'; changed(); });
  document.getElementById('cohort').addEventListener('change', function (e) { st.cohort = e.target.value; changed(); });
  U.$$('.tab[data-t]').forEach(function (b) { b.addEventListener('click', function () { setTab(b.dataset.t); }); });
  document.querySelector('.tabs').addEventListener('keydown', function (e) {
    var i = TABS.map(function (t) { return t[0]; }).indexOf(st.tab), d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return;
    var n = TABS[(i + d + TABS.length) % TABS.length][0]; setTab(n); document.getElementById('tab-' + n).focus();
  });
  document.getElementById('exportBtn').addEventListener('click', function () {
    if (st.tab === 'sales') { exportSales(); return; }
    var sc = scope(), r = A.range(st.range), act = A.daily(sc, 'active', r.from, r.to), hrs = A.daily(sc, 'hours', r.from, r.to), dn = A.daily(sc, 'done', r.from, r.to), en = A.daily(sc, 'enr', r.from, r.to);
    var csv = 'Date,Students watching,Hours watched,Lessons finished,New enrollments\n' + act.map(function (v, i) { return [A.iso(A.F + r.from + i), v, hrs[i].toFixed(1), dn[i], en[i]].join(','); }).join('\n') + '\n';
    var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'analytics-' + st.range + '-days.csv'; document.body.appendChild(a); a.click(); a.remove();
    U.toast('Exported ' + act.length + ' days of activity for ' + scopeLabel(), { icon: 'download' });
  });
  var rz = null, lastW = 0;
  if (window.ResizeObserver) new ResizeObserver(function (en) { var w = Math.round(en[0].contentRect.width); if (w === lastW) return; lastW = w; clearTimeout(rz); rz = setTimeout(function () { TABS.forEach(function (t) { dirty[t[0]] = true; }); if (!document.getElementById('p-' + st.tab).hidden) paintTab(st.tab); }, 140); }).observe(document.getElementById('panels'));

  paintCohortSelect(); paintMeta(); paintTab(st.tab);
})();
