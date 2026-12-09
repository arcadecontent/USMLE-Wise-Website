/* ==========================================================================
   Sales demo data (window.SL).
   Every number here is INVENTED, built on the analytics enrollments (analytics-data.js) so the two always
   agree: an order is a paid enrollment. 90% of enrollments are paid at checkout; the rest are free seats
   (staff imports, partner lists). The real app reads these from its payment records (SPEC.md 2g).

   Rules the model follows (all stated on the Sales tab and in the dev notes):
   - While an automatic sale runs on a course, every order for it uses the sale price.
   - Otherwise each coupon that applies is used on a share of orders (more for a targeted code).
   - A coupon with a total limit stops when the limit is reached.
   - Refunds are subtracted on the day of the original order. About 2.5% of orders are refunded, and the
     most recent days show fewer because refunds take time to come in.
   Promotions staff create in the browser start with no history: nothing has happened for them yet.
   ========================================================================== */
(function () {
  'use strict';
  var M = window.MOCK, A = window.AN, SL = window.SL = {};
  var N = A.N, F = A.F;
  var PAID = 0.9, REFUND = 0.025;
  function frac(seed) { return (M.hash(seed) % 10000) / 10000; }
  function z() { var a = new Array(N), i; for (i = 0; i < N; i++) a[i] = 0; return a; }
  // how often each seeded coupon is used on an order it applies to (share of orders), invented
  var RATE = { 'p-welcome10': 0.11, 'p-friend25': 0.06, 'p-newstudent20': 0.1, 'p-summer20': 0.3, 'p-partner15': 0.14, 'p-webinar30': 0.25 };
  var promos = M.PROMOS.filter(function (p) { return !p.created; });
  var coupons = promos.filter(function (p) { return p.kind === 'coupon' && RATE[p.id]; }), sales = promos.filter(function (p) { return p.kind === 'sale'; });
  var win = {};
  promos.forEach(function (p) { win[p.id] = { a: A.dayNum(p.start) - F, b: A.dayNum(p.pausedOn || p.end || '2099-01-01') - F }; });
  function offCents(p, priceCents) { return p.type === 'percent' ? Math.round(priceCents * p.value / 100) : Math.min(priceCents, Math.round(p.value * 100)); }
  function applies(p, c) { return M.promoApplies(p, c); }

  /* ---------- build the history, day by day ---------- */
  A.cohorts.forEach(function (s) {
    s.sl = { orders: z(), gross: z(), disc: z(), refund: z(), refundN: z(), net: z(), promo: {} };
    s.price = Math.round(M.getCourse(s.c).price * 100);
  });
  var used = {}, acc = {}, paidAcc = {}, refAcc = {};
  coupons.forEach(function (c) { used[c.id] = 0; });
  function bucket(s, id) { return s.sl.promo[id] || (s.sl.promo[id] = { uses: z(), disc: z(), net: z() }); }
  for (var i = 0; i < N; i++) {
    A.cohorts.forEach(function (s) {
      var n = s.enr[i]; paidAcc[s.id] = (paidAcc[s.id] || 0) + n * PAID;
      var paid = Math.floor(paidAcc[s.id] + 1e-9); paidAcc[s.id] -= paid; if (!paid) return;
      var sl = s.sl, price = s.price, remaining = paid, disc = 0, sale = null, k;
      sales.forEach(function (p) { var w = win[p.id]; if (i >= w.a && i <= w.b && applies(p, s.c) && (!sale || offCents(p, price) > offCents(sale, price))) sale = p; });
      if (sale) {                                                  // an automatic sale: every order gets it, no coupons
        var off = offCents(sale, price), b = bucket(s, sale.id);
        b.uses[i] = paid; b.disc[i] = paid * off; b.net[i] = paid * (price - off); disc = paid * off; remaining = 0;
      } else coupons.forEach(function (c) {
        var w = win[c.id]; if (remaining <= 0 || i < w.a || i > w.b || !applies(c, s.c)) return;
        k = c.id + '|' + s.id; acc[k] = (acc[k] || 0) + remaining * RATE[c.id] * (0.8 + 0.4 * frac(k + i));
        var u = Math.min(remaining, Math.floor(acc[k] + 1e-9)); if (c.limit) u = Math.min(u, c.limit - used[c.id]);
        if (u <= 0) return;
        acc[k] -= u; used[c.id] += u; remaining -= u;
        var off = offCents(c, price), b = bucket(s, c.id);
        b.uses[i] = u; b.disc[i] = u * off; b.net[i] = u * (price - off); disc += u * off;
      });
      sl.orders[i] = paid; sl.gross[i] = paid * price; sl.disc[i] = disc;
      var age = N - 1 - i, rate = REFUND * Math.min(1, age / 14);
      refAcc[s.id] = (refAcc[s.id] || 0) + paid * rate; var rc = Math.floor(refAcc[s.id] + 1e-9); refAcc[s.id] -= rc;
      sl.refundN[i] = rc; sl.refund[i] = Math.round(rc * (sl.gross[i] - disc) / paid);
      sl.net[i] = sl.gross[i] - disc - sl.refund[i];
    });
  }
  var KIND = {}; promos.forEach(function (p) { KIND[p.id] = p.kind; });

  /* ---------- reading it back ---------- */
  var MONEY = { gross: 1, disc: 1, refund: 1, net: 1 };
  function conv(key, v) { return MONEY[key] ? v / 100 : v; }
  function daily(list, key, a, b) { var out = []; for (var i = a; i <= b; i++) { var t = 0; list.forEach(function (s) { t += s.sl[key][i]; }); out.push(conv(key, t)); } return out; }
  function sum(list, key, a, b) { var t = 0; list.forEach(function (s) { for (var i = a; i <= b; i++) t += s.sl[key][i]; }); return conv(key, t); }
  SL.daily = function (scope, key, a, b) { return daily(A.scoped(scope), key, a, b); };
  SL.sum = function (scope, key, a, b) { return sum(A.scoped(scope), key, a, b); };

  // all-time uses and discount of one promotion (used by the Promotions page and by coupon checks)
  var tot = {};
  SL.uses = function (id) {
    if (!(id in tot)) { var u = 0, d = 0, n = 0; A.cohorts.forEach(function (s) { var b = s.sl.promo[id]; if (b) for (var i = 0; i < N; i++) { u += b.uses[i]; d += b.disc[i]; n += b.net[i]; } }); tot[id] = { uses: u, disc: d / 100, net: n / 100 }; }
    return tot[id].uses;
  };
  SL.totals = function (id) { SL.uses(id); return tot[id]; };
  M.promoUses = SL.uses;                                         // promoStatus() reads this ("used up")

  SL.kpis = function (scope, range) {
    var list = A.scoped(scope), a = range.from, b = range.to;
    function one(key) { return { value: sum(list, key, a, b), prev: range.hasPrev ? sum(list, key, range.prevFrom, range.prevTo) : null, spark: A.buckets(daily(list, key, a, b), 12) }; }
    var out = { net: one('net'), orders: one('orders'), disc: one('disc'), refund: one('refund'), refundN: { value: sum(list, 'refundN', a, b) } };
    function collected(x, y) { return sum(list, 'gross', x, y) - sum(list, 'disc', x, y); }
    var cs = daily(list, 'gross', a, b).map(function (g, i) { return g - daily(list, 'disc', a, b)[i]; });
    var bo = A.buckets(daily(list, 'orders', a, b), 12), bc = A.buckets(cs, 12), last = 0;
    out.aov = { value: out.orders.value ? collected(a, b) / out.orders.value : 0, prev: range.hasPrev && out.orders.prev ? collected(range.prevFrom, range.prevTo) / out.orders.prev : null,
      spark: bo.map(function (o, k) { if (o > 0) last = bc[k] / o; return last; }) };
    out.gross = sum(list, 'gross', a, b); out.collected = collected(a, b);
    return out;
  };

  // net revenue per day or per week, one value per course (colors follow the course)
  SL.revSeries = function (scope, range) {
    var list = A.scoped(scope), step = range.days <= 31 ? 1 : 7, out = [];
    var courses = A.COURSE_ORDER.filter(function (c) { return list.some(function (s) { return s.c === c; }); });
    for (var end = range.to; end >= range.from; end -= step) {
      var a = Math.max(range.from, end - step + 1);
      out.unshift({ a: a, b: end, values: courses.map(function (c) { return sum(list.filter(function (s) { return s.c === c; }), 'net', a, end); }) });
    }
    return { buckets: out, courses: courses, step: step };
  };

  // revenue by course (or by cohort when one course is picked)
  SL.breakdown = function (scope, range) {
    var list = A.scoped(scope), rows = [], byCohort = scope.course !== 'all' && scope.cohort === 'all';
    var groups = byCohort ? list.map(function (s) { return { key: s.id, label: s.cohort.label, sub: s.course.short, list: [s], course: s.c }; })
      : A.COURSE_ORDER.filter(function (c) { return list.some(function (s) { return s.c === c; }); }).map(function (c) { return { key: c, label: M.getCourse(c).short, sub: '', list: list.filter(function (s) { return s.c === c; }), course: c }; });
    groups.forEach(function (g) {
      var orders = sum(g.list, 'orders', range.from, range.to), net = sum(g.list, 'net', range.from, range.to), col = sum(g.list, 'gross', range.from, range.to) - sum(g.list, 'disc', range.from, range.to);
      rows.push({ key: g.key, label: g.label, sub: g.sub, course: g.course, orders: orders, net: net, aov: orders ? col / orders : 0 });
    });
    rows.sort(function (x, y) { return y.net - x.net; });
    return { rows: rows, byCohort: byCohort };
  };

  // how students paid: full price, with a coupon, or on sale (orders)
  SL.paidSplit = function (scope, range) {
    var list = A.scoped(scope), orders = sum(list, 'orders', range.from, range.to), coupon = 0, sale = 0, cd = 0, sd = 0;
    list.forEach(function (s) { Object.keys(s.sl.promo).forEach(function (id) { var u = 0, d = 0, b = s.sl.promo[id]; for (var i = range.from; i <= range.to; i++) { u += b.uses[i]; d += b.disc[i]; } if (KIND[id] === 'sale') { sale += u; sd += d; } else { coupon += u; cd += d; } }); });
    return { orders: orders, coupon: coupon, sale: sale, full: Math.max(0, orders - coupon - sale), couponDisc: cd / 100, saleDisc: sd / 100 };
  };

  // each promotion's results in the range. Ones with no orders are listed only while they are running.
  SL.offers = function (scope, range) {
    var list = A.scoped(scope), orders = sum(list, 'orders', range.from, range.to), rows = [];
    promos.concat(M.PROMOS.filter(function (p) { return p.created; })).forEach(function (p) {
      var uses = 0, disc = 0, net = 0;
      list.forEach(function (s) { var b = s.sl.promo[p.id]; if (!b) return; for (var i = range.from; i <= range.to; i++) { uses += b.uses[i]; disc += b.disc[i]; net += b.net[i]; } });
      var status = M.promoStatus(p);
      if (!uses && status !== 'active') return;
      if (scope.course !== 'all' && !M.promoApplies(p, scope.course)) return;
      rows.push({ p: p, uses: uses, disc: disc / 100, net: net / 100, share: orders ? uses / orders : 0, status: status });
    });
    rows.sort(function (x, y) { return y.net - x.net || y.uses - x.uses; });
    return rows;
  };
  // days a promotion started inside the range (markers on the revenue chart)
  SL.starts = function (range) {
    var out = [];
    promos.forEach(function (p) { var i = A.dayNum(p.start) - F; if (i >= range.from && i <= range.to && p.kind === 'sale') out.push({ i: i, label: p.name }); });
    return out;
  };

  /* ---------- checking a code, as a student would at checkout ----------
     Returns { ok:true, promo, price, was, saved } or { ok:false, reason, promo?, sale? }. The page words the reason. */
  SL.check = function (rawCode, courseId, ctx) {
    ctx = ctx || {};
    var code = String(rawCode || '').trim().toUpperCase().replace(/\s+/g, '');
    if (!code) return { ok: false, reason: 'empty' };
    var p = M.PROMOS.filter(function (x) { return x.kind === 'coupon' && x.code === code; })[0];
    if (!p) return { ok: false, reason: 'unknown' };
    var st = M.promoStatus(p);
    if (st === 'ended' || st === 'scheduled' || st === 'used up') return { ok: false, reason: st, promo: p };
    if (st === 'paused') return { ok: false, reason: 'paused', promo: p };
    if (!M.promoApplies(p, courseId)) return { ok: false, reason: 'course', promo: p };
    if (p.firstOnly && ctx.hasPurchases) return { ok: false, reason: 'first', promo: p };
    var c = M.getCourse(courseId), price = M.promoPrice(p, c.price), sale = M.saleFor(courseId);
    if (sale && sale.price <= price) return { ok: false, reason: 'sale', promo: p, sale: sale };
    return { ok: true, promo: p, price: price, was: c.price, saved: Math.round((c.price - price) * 100) / 100 };
  };
})();
