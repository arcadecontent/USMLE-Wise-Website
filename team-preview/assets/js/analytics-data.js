/* ==========================================================================
   Analytics demo data (window.AN).
   Every number here is INVENTED and generated from a few rules, so the charts look
   like a real business and every reload shows the same thing. Nothing is random at
   runtime. The real app computes the same figures from playback and download events
   (see SPEC.md section 2e).

   Only cohorts that have enrolled students appear (the 12 extra monthly Step 1 cohorts
   in the demo have none). Students can watch every cohort of a course they own, so
   "students in a cohort" means the cohort they joined through.
   ========================================================================== */
(function () {
  'use strict';
  var M = window.MOCK;
  var AN = window.AN = {};

  function dayNum(iso) { var p = iso.split('-'); return Math.round(Date.UTC(+p[0], +p[1] - 1, +p[2]) / 86400000); }
  function isoOf(n) { return new Date(n * 86400000).toISOString().slice(0, 10); }
  function dow(n) { return new Date(n * 86400000).getUTCDay(); }               // 0 = Sunday
  function frac(seed) { return (M.hash(seed) % 10000) / 10000; }                 // 0..1, deterministic
  var T = dayNum(M.TODAY), F = dayNum('2026-01-01'), N = T - F + 1;             // data runs Jan 1 to today
  AN.F = F; AN.T = T; AN.N = N; AN.iso = isoOf; AN.dayNum = dayNum;

  // courses keep one color each, forever (color follows the entity, never its rank)
  AN.COURSE_ORDER = ['step1-crash', 'step2-crash', 'interview-prep'];

  /* ---------- cohorts that have students ---------- */
  var SPEC = [
    { c: 'step1-crash', h: 'dec26', n: 64, avg: 0, win: 30 },
    { c: 'step1-crash', h: 'nov26', n: 186, avg: 48, win: 35 },
    { c: 'step1-crash', h: 'aug26', n: 142, avg: 71, win: 32 },
    { c: 'step2-crash', h: 'nov26', n: 73, avg: 31, win: 33 },
    { c: 'step2-crash', h: 'sep26', n: 58, avg: 77, win: 30 },
    { c: 'interview-prep', h: 'on-demand', n: 312, avg: 44, win: 0 }
  ];
  M.MERGED.forEach(function (m) { SPEC.push({ c: m.into.id, h: m.cohort.id, n: m.src.students, avg: 38, win: 14, merged: true }); });

  SPEC.forEach(function (s) {
    s.id = s.c + '.' + s.h;
    s.course = M.getCourse(s.c); s.cohort = M.getCohort(s.c, s.h);
    s.start = s.cohort.start ? dayNum(s.cohort.start) : null;
    s.end = s.cohort.end ? dayNum(s.cohort.end) : null;
    s.upcoming = s.start != null && s.start > T;
    buildDaily(s);
  });
  AN.cohorts = SPEC;

  /* ---------- daily series per cohort ---------- */
  function buildDaily(s) {
    var enr = new Array(N), cum = 0, w = new Array(N), tot = 0, i, d;
    for (i = 0; i < N; i++) { d = F + i; var wt = 0;
      if (s.win === 0) wt = 0.75 + 0.5 * frac(s.id + 'w' + d);
      else { var last = Math.min(s.start, T), first = s.start - s.win; if (d >= first && d <= last) wt = 1 + 3 * Math.exp(-(s.start - d) / 6); }
      w[i] = wt; tot += wt; }
    var run = 0, prevCum = 0;
    s.enr = []; s.joined = [];
    for (i = 0; i < N; i++) { run += w[i]; var cu = tot ? Math.round(s.n * run / tot) : 0; s.enr[i] = cu - prevCum; prevCum = cu; s.joined[i] = cu; }
    s.active = []; s.hours = []; s.done = [];
    var dowF = [1.15, 1.03, 1.0, 1.02, 1.0, 0.88, 1.1];
    for (i = 0; i < N; i++) {
      d = F + i; var j = s.joined[i], f, mins, lpd;
      if (!j) { s.active[i] = 0; s.hours[i] = 0; s.done[i] = 0; continue; }
      if (s.start == null) { f = 0.1 * (1 + 0.12 * Math.sin(d / 21)); mins = 36; lpd = 0.6; }
      else {
        var ds = d - s.start, L = s.end - s.start + 1;
        if (ds < 0) { f = 0.06; mins = 30; lpd = 0.5; }
        else if (ds < L) { f = 0.78 - 0.015 * ds; mins = 92; lpd = 2.0; }
        else { var k = ds - L; f = 0.44 * Math.exp(-k / 9) + 0.12 * Math.exp(-k / 80) + 0.06; mins = 52; lpd = 1.1; }
      }
      var noise = 0.9 + 0.2 * frac(s.id + 'a' + d), a = Math.round(j * f * dowF[dow(d)] * noise);
      s.active[i] = a;
      s.hours[i] = a * mins * (0.9 + 0.2 * frac(s.id + 'h' + d)) / 60;
      s.done[i] = Math.round(a * lpd * (0.9 + 0.2 * frac(s.id + 'd' + d)));
    }
  }

  /* ---------- ranges and scopes ---------- */
  AN.RANGES = [['7', 'Last 7 days', 7], ['30', 'Last 30 days', 30], ['90', 'Last 90 days', 90], ['all', 'All time', N]];
  AN.range = function (key) {
    var r = AN.RANGES.filter(function (x) { return x[0] === key; })[0] || AN.RANGES[1], days = Math.min(r[2], N);
    var to = N - 1, from = to - days + 1, hasPrev = key !== 'all' && from - days >= 0;
    return { key: r[0], label: r[1], days: days, from: from, to: to, prevFrom: hasPrev ? from - days : null, prevTo: hasPrev ? from - 1 : null, hasPrev: hasPrev };
  };
  AN.inScope = function (s, scope) { return (scope.course === 'all' || scope.course === s.c) && (scope.cohort === 'all' || scope.cohort === s.h); };
  AN.scoped = function (scope) { return SPEC.filter(function (s) { return AN.inScope(s, scope); }); };

  function sumArr(list, key, a, b) { var t = 0; list.forEach(function (s) { for (var i = a; i <= b; i++) t += s[key][i]; }); return t; }
  function dailyArr(list, key, a, b) { var out = []; for (var i = a; i <= b; i++) { var t = 0; list.forEach(function (s) { t += s[key][i]; }); out.push(t); } return out; }
  AN.daily = function (scope, key, a, b) { return dailyArr(AN.scoped(scope), key, a, b); };
  // 12-point sparkline: daily points when the range is short, otherwise equal buckets
  function buckets(arr, n) {
    if (arr.length <= n) return arr.slice();
    var out = [], size = arr.length / n;
    for (var k = 0; k < n; k++) { var a = Math.round(k * size), b = Math.round((k + 1) * size), t = 0; for (var i = a; i < b; i++) t += arr[i]; out.push(t / Math.max(1, b - a)); }
    return out;
  }
  AN.buckets = buckets;

  // "students watching in the period": distinct students, estimated from the daily peak and the length of the period
  function distinct(list, a, b) {
    var t = 0, days = b - a + 1;
    list.forEach(function (s) {
      var peak = 0, ceil = Math.round(s.joined[b] * 0.9);                // nobody gets to 100%
      for (var i = a; i <= b; i++) if (s.active[i] > peak) peak = s.active[i];
      peak = Math.min(peak, ceil);
      t += Math.round(peak + (ceil - peak) * (1 - Math.exp(-(days - 1) / 10)) * 0.6);   // a longer period reaches more of the rest
    });
    return t;
  }

  AN.kpis = function (scope, range) {
    var list = AN.scoped(scope), a = range.from, b = range.to;
    function one(key, f) {
      var cur = f(a, b), prev = range.hasPrev ? f(range.prevFrom, range.prevTo) : null;
      return { value: cur, prev: prev, spark: buckets(dailyArr(list, key, a, b), 12) };
    }
    var out = {
      watching: one('active', function (x, y) { return distinct(list, x, y); }),
      hours: one('hours', function (x, y) { return sumArr(list, 'hours', x, y); }),
      done: one('done', function (x, y) { return sumArr(list, 'done', x, y); }),
      enrolled: one('enr', function (x, y) { return sumArr(list, 'enr', x, y); })
    };
    out.watching.spark = buckets(dailyArr(list, 'active', a, b), 12);
    var started = list.filter(function (s) { return !s.upcoming; }), n = 0, wsum = 0;
    started.forEach(function (s) { n += s.n; wsum += s.n * AN.cohortAvg(s); });
    out.progress = { value: n ? Math.round(wsum / n) : null, students: n, cohorts: started.length };
    out.total = list.reduce(function (t, s) { return t + s.joined[N - 1]; }, 0);
    return out;
  };

  /* ---------- enrollments per course (stacked) ---------- */
  AN.enrollSeries = function (scope, range) {
    var step = range.days <= 31 ? 1 : 7, out = [], to = range.to;
    var courses = AN.COURSE_ORDER.filter(function (c) { return AN.scoped(scope).some(function (s) { return s.c === c; }); });
    var extra = AN.scoped(scope).map(function (s) { return s.c; }).filter(function (c, i, a) { return AN.COURSE_ORDER.indexOf(c) < 0 && a.indexOf(c) === i; });
    courses = courses.concat(extra);
    for (var end = to; end >= range.from; end -= step) {
      var a = Math.max(range.from, end - step + 1), vals = courses.map(function (c) {
        var t = 0; AN.scoped(scope).forEach(function (s) { if (s.c === c) t += sumArr([s], 'enr', a, end); }); return t; });
      out.unshift({ a: a, b: end, values: vals });
    }
    return { buckets: out, courses: courses, step: step };
  };

  /* ---------- when students watch (day of week x 2-hour block), US Eastern ---------- */
  AN.heat = function (scope, range) {
    var list = AN.scoped(scope), total = sumArr(list, 'hours', range.from, range.to), cells = [], sum = 0, r, c;
    function gauss(h, mu, sd) { return Math.exp(-((h - mu) * (h - mu)) / (2 * sd * sd)); }
    for (r = 0; r < 7; r++) for (c = 0; c < 12; c++) {            // r: 0 = Monday ... 6 = Sunday
      var h = c * 2 + 1, weekend = r >= 5, w;
      w = weekend ? 0.2 + 0.7 * gauss(h, 20, 3) + 0.6 * gauss(h, 11, 3) : 0.15 + 1.0 * gauss(h, 21, 2.2) + 0.35 * gauss(h, 7.5, 1.6) + 0.2 * gauss(h, 13, 2);
      w *= [0.9, 1.06, 1.12, 1.04, 0.8, 1.0, 1.08][r] * (0.92 + 0.16 * frac('heat' + r + '-' + c)); cells.push(w); sum += w;
    }
    return { cells: cells.map(function (w) { return total * w / sum; }), total: total };
  };

  /* ---------- progress of one cohort ---------- */
  var avgCache = {};
  AN.cohortAvg = function (s) {
    if (s.upcoming) return 0;
    var cv = AN.curve(s), t = 0; cv.forEach(function (x) { t += x.p; });
    return cv.length ? t / cv.length * 100 : 0;
  };

  // Completion by lesson: the share of a cohort's students who finished each lesson. It falls as the course goes on,
  // with a few lessons that lose more people than their neighbours (invented per course, below).
  var DIPS = {
    'step1-crash': { d4p3: 0.13, d6p2: 0.10, d8p1: 0.12, d3p3: 0.07 },
    'step2-crash': { d3p2: 0.11, d6p2: 0.09, d4p2: 0.07 },
    'interview-prep': { d3p1: 0.10, d4p2: 0.08 }
  };
  var HARD = /physiology|murmur|acid-base|pharmacokinetic|biostat|pressure|toxicit|anemia|endocrine/i;
  var curves = {};
  AN.curve = function (s) {
    if (curves[s.id]) return curves[s.id];
    var ls = M.getLessons(s.c, s.h).filter(function (l) { return l.status === 'published'; }), out = [];
    if (s.upcoming || !s.avg) { out = ls.map(function (l) { return { slot: l.slot, p: 0 }; }); return (curves[s.id] = out); }
    var dips = DIPS[s.c] || {}, p0 = Math.min(0.97, 0.7 + s.avg / 100 * 0.35), target = s.avg / 100, lo = 0, hi = 0.5, lam, k;
    function raw(lm) { return ls.map(function (l, i) { return p0 * Math.exp(-lm * i); }); }
    for (k = 0; k < 40; k++) { lam = (lo + hi) / 2; var m = raw(lam).reduce(function (a, b) { return a + b; }, 0) / ls.length; if (m > target) lo = lam; else hi = lam; }
    var base = raw(lam), dipAt = {}; ls.forEach(function (l, i) { if (dips[l.slot]) dipAt[i] = dips[l.slot]; });
    var persist = 1;
    out = ls.map(function (l, i) {
      var p = base[i] * persist * (0.97 + 0.06 * frac(s.id + l.slot));
      if (dipAt[i]) { p *= 1 - dipAt[i]; persist *= 1 - dipAt[i] * 0.45; }
      return { slot: l.slot, p: p };
    });
    // scale so the cohort average matches its stated average exactly
    for (k = 0; k < 3; k++) { var mean = out.reduce(function (a, x) { return a + x.p; }, 0) / out.length, sc = target / mean; out.forEach(function (x) { x.p = Math.min(0.985, x.p * sc); }); }
    return (curves[s.id] = out);
  };

  /* lessons for the Content tab: one course, cohorts weighted by size, upcoming cohorts left out */
  AN.lessonScope = function (courseId, cohortId) {
    var list = SPEC.filter(function (s) { return s.c === courseId && !s.upcoming && (cohortId === 'all' || s.h === cohortId); });
    var baseCohort = list.length ? list.slice().sort(function (a, b) { return b.n - a.n; })[0] : null;
    var course = M.getCourse(courseId);
    var ref = baseCohort ? M.getLessons(courseId, baseCohort.h).filter(function (l) { return l.status === 'published'; }) : [];
    var students = list.reduce(function (t, s) { return t + s.n; }, 0);
    var rows = ref.map(function (l, i) {
      var num = 0, den = 0;
      list.forEach(function (s) { var x = AN.curve(s).filter(function (y) { return y.slot === l.slot; })[0]; if (x) { num += s.n * x.p; den += s.n; } });
      var p = den ? num / den : 0;
      var rw = 0.03 + 0.09 * frac(courseId + l.slot + 'rw') + (HARD.test(l.title) ? 0.06 : 0);
      return { id: l.id, slot: l.slot, day: l.day, part: l.part, title: l.title, dayTitle: l.dayTitle, p: p, started: Math.min(0.99, p * 1.16 + 0.03), rewatch: rw, files: l.files, i: i };
    });
    rows.forEach(function (r, i) { r.drop = i ? rows[i - 1].p - r.p : 0; });
    return { course: course, cohorts: list, students: students, lessons: rows, baseCohort: baseCohort };
  };

  /* top downloaded files: each file's downloads follow how many students reached its lesson, scaled to the date range */
  AN.topFiles = function (scope, range, limit) {
    var all = AN.scoped(scope), actAll = sumArr(all, 'active', 0, N - 1), actRange = sumArr(all, 'active', range.from, range.to);
    var share = actAll ? actRange / actAll : 0, byCourse = {}, out = [];
    all.forEach(function (s) { byCourse[s.c] = byCourse[s.c] || []; byCourse[s.c].push(s); });
    Object.keys(byCourse).forEach(function (c) {
      var ls = AN.lessonScope(c, scope.cohort === 'all' ? 'all' : scope.cohort);
      if (!ls.baseCohort) return;
      var lessons = M.getLessons(c, ls.baseCohort.h);
      ls.lessons.forEach(function (r) {
        var lesson = lessons.filter(function (l) { return l.id === r.id; })[0]; if (!lesson) return;
        lesson.files.forEach(function (f) {
          var typeF = f.type === 'pdf' ? 1.0 : f.type === 'pptx' ? 0.62 : 0.4;
          var total = ls.students * r.started * (0.25 + 0.5 * frac(f.id)) * typeF * 2.1;
          out.push({ name: f.name, type: f.type, course: ls.course.short, lesson: r.title, n: Math.max(1, Math.round(total * share)) });
        });
      });
    });
    out.sort(function (a, b) { return b.n - a.n; });
    return out.slice(0, limit || 8);
  };

  /* ---------- the cohort table ---------- */
  AN.cohortRows = function (scope) {
    var list = AN.scoped(scope).slice();
    var order = AN.COURSE_ORDER;
    list.sort(function (a, b) { var ca = order.indexOf(a.c), cb = order.indexOf(b.c); if (ca !== cb) return (ca < 0 ? 99 : ca) - (cb < 0 ? 99 : cb); return (b.start || 0) - (a.start || 0); });
    return list.map(function (s) {
      var avg = AN.cohortAvg(s), notStarted, completed, inProg;
      if (s.upcoming) { notStarted = 100; completed = 0; inProg = 0; }
      else { notStarted = Math.max(2, Math.round(12 - avg / 10)); completed = Math.max(0, Math.round((avg - 30) * 0.45)); inProg = Math.max(0, 100 - notStarted - completed); }
      var last7 = Math.round(sumArr([s], 'active', N - 7, N - 1) / 7), week = Math.min(s.n, Math.round(last7 * 1.35));
      var status = s.upcoming ? 'Starts ' + M.getCohort(s.c, s.h).start : (s.start != null && T >= s.start && T <= s.end) ? 'Live' : (s.start == null ? 'Self-paced' : 'Recorded');
      return { spec: s, id: s.id, n: s.n, avg: Math.round(avg), notStarted: notStarted, completed: completed, inProg: inProg, week: week, status: status, upcoming: s.upcoming };
    });
  };

  /* ---------- students who have gone quiet (same people as the Students page) ---------- */
  AN.quiet = function (scope) {
    return M.STUDENTS.filter(function (st) { return st.status === 'stalled' || st.status === 'inactive'; }).filter(function (st) {
      return st.enr.some(function (e) { return (scope.course === 'all' || e.c === scope.course) && (scope.cohort === 'all' || e.h === scope.cohort); });
    }).sort(function (a, b) { return (a.status === 'stalled' ? 0 : 1) - (b.status === 'stalled' ? 0 : 1); });
  };

  // cohort start markers on the activity chart
  AN.starts = function (scope, range) {
    var out = [];
    AN.scoped(scope).forEach(function (s) { if (s.start != null) { var i = s.start - F; if (i >= range.from && i <= range.to) out.push({ i: i, label: s.course.short + ', ' + s.cohort.label }); } });
    return out;
  };
})();
