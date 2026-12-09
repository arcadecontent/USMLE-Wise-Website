/* Staff: promotions. Coupon codes (typed at checkout) and automatic sales (a lower price for everyone).
   See how each one is doing, create, edit, pause, end. Side panel for the details, like the Students page. */
(function () {
  'use strict';
  var M = MOCK, U = UW, SL = window.SL;
  window.UW_NOTES = [
    { tag: 'Two kinds', title: 'Coupons and sales are different tools', body: '<b>Coupon codes</b> are typed by the student at checkout, so you decide who gets one (a webinar, a partner list, a friend). <b>Sales</b> need no code: for the dates you pick, the course simply costs less for everyone, and the card in All courses shows the old price crossed out. Each has its own tab.' },
    { tag: 'No stacking', title: 'The student gets the lower price, never both', body: 'A coupon and a sale do not add up. If a student enters a code while a sale is running, they pay whichever price is lower, and the page tells them when the sale is already better. Decide with the team whether you ever want stacking; it is the usual cause of surprise discounts.' },
    { tag: 'Status', title: 'Where a promotion is in its life', body: '<b>Active</b>: running now. <b>Scheduled</b>: starts later. <b>Ended</b>: past its end date or ended by hand. <b>Paused</b>: switched off for now, can be resumed. <b>Used up</b>: a coupon that reached its total limit. The status is worked out from the dates, the limit and the pause switch, never typed in.' },
    { tag: 'Safe edits', title: 'Once someone has used it, the money part is locked', body: 'After a coupon or sale has been used, the code, discount, courses and start date can no longer be changed, because the history would stop making sense. You can still rename it, move the end date, change the limit, pause it or end it. To change the discount, duplicate it and end the old one. A promotion nobody used can be deleted.' },
    { tag: 'Checks', title: 'Mistakes caught before saving', body: 'The code must be 3 to 20 letters, numbers or dashes and unique. Percent is 1 to 100, dollars are at least $1. An end date cannot come before the start. A limit cannot be lower than what is already used. The panel shows what students will pay for each course, warns when a discount makes a course free, and warns when two sales overlap.' },
    { tag: 'Student side', title: 'Where students see it', body: 'An active sale shows on the course card and the course page (old price crossed out, "Sale ends Dec 21"). A coupon is entered under "Have a promo code?" on the course page: it says what the price becomes, or why the code does not work (expired, not for this course, first purchase only, limit reached). Try WELCOME10 on CV and ERAS Writing Masterclass, and any code on Step 3 to see the sale win. Checkout itself is not designed yet.' },
    { tag: 'Results', title: 'Every row shows what it earned', body: 'Orders, discount given and revenue come from the same order records as the Sales tab in Analytics, so they always agree. A promotion created here starts at zero. Open one for its all-time results and a link to the Sales tab.' },
    { tag: 'Demo', title: 'What is real in the mock', body: 'Everything you create, edit or delete is saved in this browser only and shows on the student pages here. Codes and prices are invented. The real build should check codes on the server at checkout (never in the browser), count uses atomically so a limit cannot be passed, and log who changed what.' }
  ];
  U.shell({ role: 'staff', active: 'promotions', crumbs: [['Promotions']] });

  var money = U.money, plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
  function usd(v) { return '$' + Math.round(v).toLocaleString('en-US'); }
  function nm(c) { return c.short || c.title; }
  function courseName(id) { var c = M.getCourse(id); return c ? c.short : id; }
  function valid(p) { return p.end ? U.fmt.range(p.start, p.end) : 'From ' + U.fmt.date(p.start) + ', no end'; }
  function where(p) { return p.courses === 'all' ? 'All courses' : p.courses.length === 1 ? courseName(p.courses[0]) : plural(p.courses.length, 'course'); }
  var ORDER = { active: 0, 'used up': 1, paused: 2, scheduled: 3, ended: 4 };
  var TAB = { coupons: 'coupon', sales: 'sale' };
  var st = { tab: location.hash === '#sales' ? 'sales' : 'coupons', q: '', status: 'all' };
  var openId = null, draft = null, isNew = false, locked = false, dirty = false, confirm = null, discardAsk = false, lastFocus = null;

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Promotions</h1><p class="page-sub">Coupon codes students type at checkout, and automatic sales that lower a course\'s price for everyone.</p></div>' +
    '<div class="row row--wrap row--tight"><button type="button" class="btn" id="newSale">' + U.i('badge-percent') + 'New sale</button><button type="button" class="btn btn--primary" id="newCoupon">' + U.i('ticket-percent') + 'New coupon</button></div></div>' +
    '<p class="meta-line" id="sum"></p>' +
    '<div class="tabs" role="tablist" aria-label="Kinds of promotion" style="margin-bottom:var(--s-4)" id="tabs"></div>' +
    '<div class="files-bar" id="bar"></div><div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div>' +
    '<div class="split" id="split"><div id="tbl" class="split__main"></div><aside class="drawer drawer--form" id="drawer" hidden aria-label="Promotion details"></aside></div>';

  function all(kind) { return M.PROMOS.filter(function (p) { return p.kind === kind; }); }
  function sorted(list) { return list.slice().sort(function (a, b) { var d = ORDER[M.promoStatus(a)] - ORDER[M.promoStatus(b)]; return d || (M.promoStatus(a) === 'ended' ? (b.end < a.end ? -1 : 1) : (a.start < b.start ? -1 : 1)); }); }
  function byId(id) { return M.PROMOS.filter(function (p) { return p.id === id; })[0] || null; }

  /* ---------- saving (browser only) ---------- */
  function persist(p, patch) {
    Object.keys(patch).forEach(function (k) { p[k] = patch[k]; });
    if (p.created) { var made = U.store.get('promos', []); made.forEach(function (r) { if (r.id === p.id) Object.keys(patch).forEach(function (k) { r[k] = patch[k]; }); }); U.store.set('promos', made); }
    else { var e = U.store.get('promoEdits', {}); e[p.id] = e[p.id] || {}; Object.keys(patch).forEach(function (k) { e[p.id][k] = patch[k]; }); U.store.set('promoEdits', e); }
  }
  function remove(p) {
    M.PROMOS.splice(M.PROMOS.indexOf(p), 1);
    if (p.created) U.store.set('promos', U.store.get('promos', []).filter(function (r) { return r.id !== p.id; }));
    else { var e = U.store.get('promoEdits', {}); e[p.id] = { deleted: true }; U.store.set('promoEdits', e); }
  }

  /* ---------- the list ---------- */
  function renderSummary() {
    var every = M.PROMOS, run = every.filter(function (p) { return M.promoStatus(p) === 'active'; }).length, soon = every.filter(function (p) { return M.promoStatus(p) === 'scheduled'; }).length, off = 0;
    every.forEach(function (p) { off += SL.totals(p.id).disc; });
    document.getElementById('sum').innerHTML = '<span><b>' + run + '</b> running now</span><span><b>' + soon + '</b> scheduled</span><span>' + usd(off) + ' in discounts since Jan 1</span><a class="small-link" href="analytics.php#sales">' + U.i('chart-column', 'lucide--sm') + 'See sales analytics</a>';
  }
  function renderTabs() {
    var nC = all('coupon').length, nS = all('sale').length;
    document.getElementById('tabs').innerHTML = [['coupons', 'Coupon codes', nC], ['sales', 'Sales', nS]].map(function (t) { return '<button type="button" class="tab" role="tab" data-t="' + t[0] + '" aria-selected="' + (st.tab === t[0]) + '">' + t[1] + ' <span class="n">' + t[2] + '</span></button>'; }).join('');
  }
  function filtered() {
    var q = st.q.trim().toLowerCase();
    return sorted(all(TAB[st.tab])).filter(function (p) { return (st.status === 'all' || M.promoStatus(p) === st.status) && (!q || (p.name + ' ' + (p.code || '')).toLowerCase().indexOf(q) > -1); });
  }
  function renderBar() {
    var q = document.getElementById('q'), had = q && document.activeElement === q;
    document.getElementById('bar').innerHTML = '<div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="' + (st.tab === 'coupons' ? 'Search by code or name' : 'Search sales by name') + '" aria-label="Search" value="' + U.esc(st.q) + '"></div>';
    var base = sorted(all(TAB[st.tab])), counts = { all: base.length };
    base.forEach(function (p) { var s = M.promoStatus(p); counts[s] = (counts[s] || 0) + 1; });
    document.getElementById('chips').innerHTML = [['all', 'All'], ['active', 'Active'], ['scheduled', 'Scheduled'], ['paused', 'Paused'], ['used up', 'Used up'], ['ended', 'Ended']].filter(function (x) { return x[0] === 'all' || counts[x[0]] || st.status === x[0]; })
      .map(function (x) { return '<button type="button" class="chip" data-s="' + x[0] + '" aria-pressed="' + (st.status === x[0]) + '">' + x[1] + ' <span class="n">' + (counts[x[0]] || 0) + '</span></button>'; }).join('');
    if (had) { var nq = document.getElementById('q'); nq.focus(); nq.setSelectionRange(nq.value.length, nq.value.length); }
  }
  function useCell(p) {
    var t = SL.totals(p.id);
    return p.limit ? '<div class="use" role="img" aria-label="' + t.uses + ' of ' + p.limit + ' used"><span style="width:' + Math.min(100, t.uses / p.limit * 100) + '%"></span></div><span class="pct">' + t.uses + ' of ' + p.limit + '</span>' : '<span>' + t.uses + ' <span class="muted">no limit</span></span>';
  }
  function row(p) {
    var t = SL.totals(p.id), coupon = p.kind === 'coupon', sel = openId === p.id;
    return '<tr tabindex="0" data-id="' + p.id + '" class="' + (sel ? 'is-selected' : '') + '"><td>' +
      (coupon ? '<div class="row row--tight"><span class="code-tag">' + U.esc(p.code) + '</span><button type="button" class="btn btn--ghost btn--icon btn--sm code-copy" data-copy="' + U.esc(p.code) + '" aria-label="Copy code ' + U.esc(p.code) + '" title="Copy code">' + U.i('copy', 'lucide--sm') + '</button></div><div class="muted" style="font-size:12.5px">' + U.esc(p.name) + '</div>'
        : '<div style="font-weight:550">' + U.esc(p.name) + '</div><div class="muted" style="font-size:12.5px">Automatic, no code</div>') + '</td>' +
      '<td data-label="Discount" class="nowrap"><b>' + U.esc(U.offerText(p)) + '</b></td>' +
      '<td data-label="Applies to"><span>' + U.esc(where(p)) + (p.firstOnly ? '<span class="muted" style="font-size:12.5px;display:block">First purchase only</span>' : '') + '</span></td>' +
      '<td data-label="' + (coupon ? 'Valid' : 'Dates') + '" class="col-lo muted" style="font-size:13px">' + U.esc(valid(p)) + '</td>' +
      (coupon ? '<td data-label="Used" class="use-cell">' + useCell(p) + '</td>' : '<td data-label="Orders" class="num">' + t.uses + '</td>') +
      '<td data-label="Discount given" class="num col-lo">' + usd(t.disc) + '</td><td data-label="Status">' + U.promoBadge(M.promoStatus(p)) + '</td></tr>';
  }
  function renderTable() {
    var list = filtered(), coupon = st.tab === 'coupons', host = document.getElementById('tbl');
    if (!all(TAB[st.tab]).length) {
      host.innerHTML = '<div class="empty">' + U.i(coupon ? 'ticket-percent' : 'badge-percent') + '<h3>No ' + (coupon ? 'coupons' : 'sales') + ' yet</h3><p>' + (coupon ? 'A coupon is a code students type at checkout.' : 'A sale lowers a course\'s price for everyone, for the dates you choose.') + '</p><button type="button" class="btn btn--primary" data-new="' + TAB[st.tab] + '">Create the first one</button></div>'; U.icons(); return;
    }
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('search-x') + '<h3>Nothing matches</h3><p>Try a different search or clear the status filter.</p><button type="button" class="btn" id="clr">Clear filters</button></div>'; U.icons(); return; }
    host.innerHTML = '<div class="table-wrap"><table class="table pr-stack"><thead><tr><th>' + (coupon ? 'Code' : 'Sale') + '</th><th>Discount</th><th>Applies to</th><th class="col-lo">' + (coupon ? 'Valid' : 'Dates') + '</th><th' + (coupon ? '' : ' class="num"') + '>' + (coupon ? 'Used' : 'Orders') + '</th><th class="num col-lo">Discount given</th><th>Status</th></tr></thead><tbody>' + list.map(row).join('') + '</tbody></table></div>';
    U.icons();
  }
  function renderAll() { renderSummary(); renderTabs(); renderBar(); renderTable(); }

  /* ---------- the side panel ---------- */
  function fresh(kind) {
    return { id: null, kind: kind, code: '', name: '', type: 'percent', value: '', coursesMode: 'all', courses: [], start: M.TODAY, end: '', limit: '', firstOnly: false };
  }
  function toDraft(p) {
    return { id: p.id, kind: p.kind, code: p.code || '', name: p.name, type: p.type, value: String(p.value), coursesMode: p.courses === 'all' ? 'all' : 'some', courses: p.courses === 'all' ? [] : p.courses.slice(), start: p.start, end: p.end || '', limit: p.limit ? String(p.limit) : '', firstOnly: !!p.firstOnly };
  }
  function openPanel(id, kind, base) {
    var split = document.getElementById('split'), d = document.getElementById('drawer');
    lastFocus = document.activeElement; confirm = null; discardAsk = false; dirty = false;
    if (id) { var p = byId(id); if (!p) return; openId = id; isNew = false; draft = toDraft(p); locked = SL.totals(id).uses > 0; if (TAB[st.tab] !== p.kind) { st.tab = p.kind === 'coupon' ? 'coupons' : 'sales'; st.status = 'all'; st.q = ''; } }
    else { openId = null; isNew = true; draft = base || fresh(kind); locked = false; dirty = !!base; }
    d.hidden = false; split.classList.add('has-drawer'); renderAll(); paintPanel();
    var u = new URL(location.href); if (openId) u.searchParams.set('open', openId); else u.searchParams.delete('open'); history.replaceState(null, '', u);
    var f = document.getElementById(isNew ? (draft.kind === 'coupon' ? 'pf-code' : 'pf-name') : 'drawerH'); if (f) f.focus({ preventScroll: true });
    d.scrollTop = 0;
  }
  function closePanel(force) {
    if (dirty && !force) { discardAsk = true; paintFoot(); var k = document.getElementById('keep'); if (k) k.focus(); return; }
    var d = document.getElementById('drawer'); d.hidden = true; document.getElementById('split').classList.remove('has-drawer'); openId = null; draft = null; confirm = null; discardAsk = false; dirty = false;
    var u = new URL(location.href); u.searchParams.delete('open'); history.replaceState(null, '', u); renderTable();
    if (lastFocus && document.body.contains(lastFocus)) lastFocus.focus(); else { var nb = document.getElementById(st.tab === 'coupons' ? 'newCoupon' : 'newSale'); if (nb) nb.focus(); }
  }
  function err(id) { return '<div class="nc-err" id="e-' + id + '" aria-live="polite"></div>'; }
  function applicable() { var all2 = M.sellable(); return draft.coursesMode === 'all' ? all2 : all2.filter(function (c) { return draft.courses.indexOf(c.id) > -1; }); }

  function paintPanel() {
    var d = document.getElementById('drawer'), p = isNew ? null : byId(openId), coupon = draft.kind === 'coupon', L = locked, dis = L ? ' disabled' : '', t = p ? SL.totals(p.id) : null;
    var title = isNew ? (coupon ? 'New coupon' : 'New sale') : (coupon ? p.code : p.name);
    d.innerHTML = '<div class="drawer__head"><span class="avatar avatar--lg" style="background:var(--accent-soft);color:var(--accent-text)">' + U.i(coupon ? 'ticket-percent' : 'badge-percent') + '</span><div class="grow" style="min-width:0"><h2 id="drawerH" tabindex="-1" style="font-size:var(--fs-4);font-weight:600" class="' + (coupon && !isNew ? 'mono' : '') + '">' + U.esc(title) + '</h2><div class="muted" style="font-size:13px">' + (isNew ? (coupon ? 'A code students type at checkout' : 'A lower price for everyone, for set dates') : U.esc(p.name)) + '</div></div>' + (isNew ? '' : U.promoBadge(M.promoStatus(p))) + '<button type="button" class="btn btn--ghost btn--icon btn--sm" id="closeP" aria-label="Close">' + U.i('x') + '</button></div>' +
      '<div class="drawer__body">' +
      (p ? '<div class="pf-stats" aria-label="Results so far"><div><b>' + t.uses + '</b><span>orders</span></div><div><b>' + usd(t.net) + '</b><span>revenue</span></div><div><b>' + usd(t.disc) + '</b><span>discount given</span></div></div><a class="small-link" href="analytics.php#sales" style="margin:6px 0 var(--s-4)">' + U.i('chart-column', 'lucide--sm') + 'See in sales analytics</a>' : '') +
      (L ? '<div class="callout" style="margin-bottom:var(--s-4)">' + U.i('lock') + '<div><b>Used ' + plural(t.uses, 'time') + '.</b> The ' + (coupon ? 'code, ' : '') + 'discount, courses and start date are locked so past orders still add up. You can change the name, end date' + (coupon ? ', limit' : '') + ' or pause it. To change the discount, duplicate it.</div></div>' : '') +
      '<div class="stack pf" style="gap:var(--s-5)">' +
      (coupon ? '<div class="field"><label for="pf-code">Code</label><div class="row row--tight"><input class="input pf-code" id="pf-code" maxlength="20" autocomplete="off" spellcheck="false" value="' + U.esc(draft.code) + '" aria-describedby="e-code"' + dis + '>' + (L ? '' : '<button type="button" class="btn" id="pfGen">' + U.i('sparkles', 'lucide--sm') + 'Generate</button>') + '</div><div class="hint">Students type this at checkout. Letters, numbers and dashes. Capitals are added for you.</div>' + err('code') + '</div>' : '') +
      '<div class="field"><label for="pf-name">Name</label><input class="input" id="pf-name" maxlength="60" autocomplete="off" value="' + U.esc(draft.name) + '" placeholder="' + (coupon ? 'For example: October webinar guests' : 'For example: Black Friday') + '" aria-describedby="e-name">' + err('name') + '<div class="hint">' + (coupon ? 'For your team only. Students never see it.' : 'Students see this name on the sale price, for example "Black Friday ends Dec 1".') + '</div></div>' +
      '<div class="field"><span class="label" id="pfTypeL">Discount</span><div class="row row--wrap"><div class="seg" role="group" aria-labelledby="pfTypeL"><button type="button" data-type="percent" aria-pressed="' + (draft.type === 'percent') + '"' + dis + '>Percent off</button><button type="button" data-type="amount" aria-pressed="' + (draft.type === 'amount') + '"' + dis + '>Dollars off</button></div>' +
        '<div class="pf-val"><span class="pf-val__pre" aria-hidden="true">' + (draft.type === 'amount' ? '$' : '') + '</span><input class="input" id="pf-value" type="number" min="1" max="' + (draft.type === 'percent' ? 100 : 999) + '" step="1" inputmode="numeric" value="' + U.esc(draft.value) + '" aria-label="' + (draft.type === 'percent' ? 'Percent off' : 'Dollars off') + '" aria-describedby="e-value"' + dis + '><span class="pf-val__suf" aria-hidden="true">' + (draft.type === 'percent' ? '%' : '') + '</span></div></div>' + err('value') + '</div>' +
      '<div class="field"><span class="label" id="pfWhereL">Applies to</span><div class="seg" role="group" aria-labelledby="pfWhereL"><button type="button" data-where="all" aria-pressed="' + (draft.coursesMode === 'all') + '"' + dis + '>All courses</button><button type="button" data-where="some" aria-pressed="' + (draft.coursesMode === 'some') + '"' + dis + '>Selected courses</button></div>' +
        (draft.coursesMode === 'some' ? '<div class="nc-prev" role="group" aria-labelledby="pfWhereL" style="margin-top:var(--s-2)">' + M.sellable().map(function (c) { return '<label class="check"><input type="checkbox" data-course="' + c.id + '"' + (draft.courses.indexOf(c.id) > -1 ? ' checked' : '') + dis + '><span>' + U.esc(nm(c)) + ' <span class="muted">' + money(c.price) + '</span></span></label>'; }).join('') + '</div>' : '') + err('courses') + '</div>' +
      '<div class="field"><span class="label">Dates</span><div class="pf-row2"><div class="field"><label for="pf-start" class="sr-only">Starts</label><input class="input" id="pf-start" type="date" value="' + draft.start + '" aria-label="Starts" aria-describedby="e-dates"' + dis + '><div class="hint">Starts</div></div><div class="field"><input class="input" id="pf-end" type="date" value="' + draft.end + '" aria-label="Ends" aria-describedby="e-dates"><div class="hint">Ends' + (coupon ? ' (optional)' : '') + '</div></div></div>' + err('dates') + '</div>' +
      (coupon ? '<div class="field"><label for="pf-limit">Total uses <span class="muted" style="font-weight:400">(optional)</span></label><input class="input" id="pf-limit" type="number" min="1" step="1" inputmode="numeric" value="' + U.esc(draft.limit) + '" placeholder="No limit" style="max-width:160px" aria-describedby="e-limit">' + err('limit') + '<div class="hint">The code stops working after this many orders' + (p && t.uses ? ' (' + t.uses + ' used so far)' : '') + '.</div></div>' +
        '<label class="row row--tight" style="cursor:pointer;align-items:flex-start"><input type="checkbox" class="switch" id="pf-first" style="margin-top:2px"' + (draft.firstOnly ? ' checked' : '') + dis + '><span><span style="font-weight:550;font-size:var(--fs-3)">First purchase only</span><span class="hint" style="display:block">Only students who have never bought a course. Checked at checkout.</span></span></label>' : '') +
      '<div id="pfPreview"></div></div>' +
      (isNew ? '' : '<div id="manage" class="pf-manage"></div>') + '</div><div class="drawer__foot" id="pfFoot"></div>';
    U.icons(); paintPreview(); paintFoot(); if (!isNew) paintManage();
  }
  function paintPreview() {
    var host = document.getElementById('pfPreview'); if (!host) return;
    var v = +draft.value, okV = draft.type === 'percent' ? v >= 1 && v <= 100 : v >= 1, list = applicable(), p = { type: draft.type, value: v };
    var h = '<div class="pf-prev"><div class="eyebrow">What students pay</div>';
    if (!okV) h += '<p class="muted" style="font-size:var(--fs-3);margin:6px 0 0">Enter a discount to see the prices.</p>';
    else if (!list.length) h += '<p class="muted" style="font-size:var(--fs-3);margin:6px 0 0">Choose at least one course.</p>';
    else {
      var free = [];
      h += '<ul class="pf-prev__list">' + list.slice(0, 4).map(function (c) { var after = M.promoPrice(p, c.price); if (after === 0) free.push(nm(c)); return '<li><span class="truncate">' + U.esc(nm(c)) + '</span><span class="pf-prev__p"><s>' + money(c.price) + '</s> <b>' + (after === 0 ? 'Free' : money(after)) + '</b></span></li>'; }).join('') + '</ul>' + (list.length > 4 ? '<div class="muted" style="font-size:12.5px">and ' + (list.length - 4) + ' more</div>' : '');
      list.slice(4).forEach(function (c) { if (M.promoPrice(p, c.price) === 0) free.push(nm(c)); });
      if (free.length) h += '<div class="callout callout--warn" style="margin-top:var(--s-3)">' + U.i('triangle-alert') + '<div>This makes ' + U.esc(free.length > 2 ? plural(free.length, 'course') : free.join(' and ')) + ' <b>free</b>. Students would still go through checkout, but pay nothing.</div></div>';
    }
    h += '<p class="hint" style="margin:var(--s-3) 0 0">' + (draft.kind === 'coupon' ? 'A coupon cannot be added on top of a sale. Students get whichever price is lower.' : 'Shown on the course card and page in All courses, with the old price crossed out.') + '</p>';
    if (draft.kind === 'sale' && draft.start && (draft.end || draft.end === '') && list.length) {
      var clash = M.PROMOS.filter(function (o) { return o.kind === 'sale' && o.id !== draft.id && !o.deleted && M.promoStatus(o) !== 'ended' && list.some(function (c) { return M.promoApplies(o, c.id); }) && o.start <= (draft.end || '9999') && o.end >= draft.start; })[0];
      if (clash) h += '<div class="callout" style="margin-top:var(--s-3)">' + U.i('layers') + '<div>Overlaps with <b>' + U.esc(clash.name) + '</b> (' + U.esc(U.fmt.range(clash.start, clash.end)) + '). While both run, students get the lower price.</div></div>';
    }
    host.innerHTML = h + '</div>'; U.icons();
  }
  function paintFoot() {
    var f = document.getElementById('pfFoot'); if (!f) return;
    if (discardAsk) { f.innerHTML = '<span style="font-size:var(--fs-3)">Discard your changes?</span><span class="grow"></span><button type="button" class="btn btn--ghost" id="keep">Keep editing</button><button type="button" class="btn btn--danger" id="discard">Discard</button>'; return; }
    f.innerHTML = '<button type="button" class="btn btn--ghost" id="cancelP">Cancel</button><span class="grow"></span><button type="button" class="btn btn--primary" id="saveP">' + (isNew ? 'Create ' + (draft.kind === 'coupon' ? 'coupon' : 'sale') : 'Save changes') + '</button>';
  }
  function paintManage() {
    var host = document.getElementById('manage'); if (!host) return; var p = byId(openId), s = M.promoStatus(p), unused = SL.totals(p.id).uses === 0;
    var h = '<div class="eyebrow">Manage</div>';
    if (confirm === 'end') h += '<div class="enr"><div style="font-size:var(--fs-3);margin-bottom:10px"><b>End ' + U.esc(p.kind === 'coupon' ? p.code : p.name) + ' now?</b> ' + (p.kind === 'coupon' ? 'Nobody can use it any more.' : 'The course goes back to its normal price.') + ' It cannot be restarted, but you can duplicate it.</div><div class="row row--tight"><button type="button" class="btn btn--danger" id="endYes">Yes, end it</button><button type="button" class="btn btn--ghost" id="endNo">Cancel</button></div></div>';
    else if (confirm === 'delete') h += '<div class="enr"><div style="font-size:var(--fs-3);margin-bottom:10px"><b>Delete ' + U.esc(p.kind === 'coupon' ? p.code : p.name) + '?</b> Nobody has used it, so nothing is lost. This cannot be undone.</div><div class="row row--tight"><button type="button" class="btn btn--danger" id="delYes">Delete</button><button type="button" class="btn btn--ghost" id="delNo">Cancel</button></div></div>';
    else {
      h += '<div class="row row--wrap row--tight">' +
        (s === 'active' || s === 'paused' || s === 'scheduled' ? '<button type="button" class="btn btn--sm" id="pauseP">' + U.i(p.paused ? 'play' : 'pause', 'lucide--sm') + (p.paused ? 'Resume' : 'Pause') + '</button>' : '') +
        '<button type="button" class="btn btn--sm" id="dupP">' + U.i('copy', 'lucide--sm') + 'Duplicate</button>' +
        (s === 'active' || s === 'paused' || s === 'used up' ? '<button type="button" class="btn btn--sm" id="endP">' + U.i('circle-stop', 'lucide--sm') + 'End now</button>' : '') +
        (unused ? '<button type="button" class="btn btn--sm btn--danger" id="delP">' + U.i('trash-2', 'lucide--sm') + 'Delete</button>' : '') + '</div>' +
        (unused ? '' : '<div class="hint" style="margin-top:6px">It has been used, so it cannot be deleted. End it instead.</div>');
    }
    host.innerHTML = h; U.icons();
  }

  /* ---------- checks and saving ---------- */
  function validate() {
    var e = {}, coupon = draft.kind === 'coupon', v = +draft.value;
    if (coupon) {
      var c = draft.code.trim().toUpperCase();
      if (!/^[A-Z0-9-]{3,20}$/.test(c)) e.code = c ? 'Use 3 to 20 letters, numbers or dashes.' : 'Enter a code, or press Generate.';
      else { var clash = M.PROMOS.filter(function (o) { return o.kind === 'coupon' && o.id !== draft.id && o.code === c; })[0]; if (clash) e.code = 'That code is already used by “' + clash.name + '”.'; }
    }
    if (!draft.name.trim()) e.name = coupon ? 'Give it a name so the team knows what it is for.' : 'Give the sale a name. Students see it.';
    if (draft.type === 'percent' ? !(v >= 1 && v <= 100 && v % 1 === 0) : !(v >= 1 && v <= 999 && v % 1 === 0)) e.value = draft.type === 'percent' ? 'Enter a whole percent from 1 to 100.' : 'Enter whole dollars from 1 to 999.';
    if (draft.coursesMode === 'some' && !draft.courses.length) e.courses = 'Choose at least one course.';
    if (!draft.start) e.dates = 'Set a start date.';
    else if (!coupon && !draft.end) e.dates = 'A sale needs an end date.';
    else if (draft.end && draft.end < draft.start) e.dates = 'The end date is before the start date.';
    else if (draft.end && draft.end < M.TODAY) e.dates = 'The end date has already passed.';
    if (coupon && draft.limit !== '') { var lim = +draft.limit, used = isNew ? 0 : SL.totals(openId).uses; if (!(lim >= 1 && lim % 1 === 0)) e.limit = 'Enter a whole number, or leave it empty for no limit.'; else if (lim < used) e.limit = 'It has already been used ' + used + ' times. Set the limit to ' + used + ' or more.'; }
    return e;
  }
  function showErrors(e) {
    U.$$('.nc-err', document.getElementById('drawer')).forEach(function (x) { x.textContent = ''; });
    U.$$('[aria-invalid="true"]', document.getElementById('drawer')).forEach(function (x) { x.removeAttribute('aria-invalid'); });
    var map = { code: 'pf-code', name: 'pf-name', value: 'pf-value', courses: 'pf-where', dates: null, limit: 'pf-limit' }, first = null;
    Object.keys(e).forEach(function (k) {
      var box = document.getElementById('e-' + k); if (box) box.textContent = e[k];
      var el = k === 'dates' ? document.getElementById(!draft.start ? 'pf-start' : 'pf-end') : k === 'courses' ? U.$('[data-course]') : document.getElementById(map[k]);
      if (el) { if (k !== 'courses') el.setAttribute('aria-invalid', 'true'); if (!first) first = el; }
    });
    if (first) first.focus();
    return !first;
  }
  function clearErr(k) { var box = document.getElementById('e-' + k); if (box) box.textContent = ''; }
  function buildFields() {
    var coupon = draft.kind === 'coupon';
    return { name: draft.name.trim(), type: draft.type, value: Math.round(+draft.value), courses: draft.coursesMode === 'all' ? 'all' : draft.courses.slice(), start: draft.start, end: draft.end || null,
      code: coupon ? draft.code.trim().toUpperCase() : undefined, limit: coupon && draft.limit !== '' ? Math.round(+draft.limit) : null, firstOnly: coupon ? !!draft.firstOnly : false };
  }
  function save() {
    if (!showErrors(validate())) { U.toast('One thing still needs fixing', { icon: 'circle-alert' }); return; }
    var f = buildFields(), coupon = draft.kind === 'coupon';
    if (isNew) {
      var p = { id: 'u-' + Date.now().toString(36), kind: draft.kind, created: true, paused: false };
      Object.keys(f).forEach(function (k) { if (f[k] !== undefined) p[k] = f[k]; });
      var made = U.store.get('promos', []); made.push(p); U.store.set('promos', made); M.PROMOS.push(p);
      st.tab = coupon ? 'coupons' : 'sales'; st.status = 'all'; st.q = ''; dirty = false; closePanel(true);
      U.toast((coupon ? 'Coupon ' + p.code : 'Sale “' + p.name + '”') + ' created' + (M.promoStatus(p) === 'scheduled' ? '. It starts ' + U.fmt.short(p.start) + '.' : '. It is live now.'), { icon: 'circle-check' });
      var tr = U.$('tr[data-id="' + p.id + '"]'); if (tr) { tr.classList.add('is-new'); tr.scrollIntoView({ block: 'nearest' }); tr.focus(); }
    } else {
      var q = byId(openId), patch = locked ? { name: f.name, end: f.end, limit: coupon ? f.limit : undefined } : f;
      if (patch.limit === undefined) delete patch.limit;
      persist(q, patch); dirty = false; locked = SL.totals(q.id).uses > 0; renderAll(); paintPanel(); document.getElementById('drawerH').focus();
      U.toast('Saved ' + (coupon ? q.code : q.name), { icon: 'circle-check' });
    }
  }
  function rand(n) { var a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', s = ''; for (var i = 0; i < n; i++) s += a.charAt(Math.floor(Math.random() * a.length)); return s; }
  function copyText(text) {
    try { navigator.clipboard.writeText(text).then(function () { U.toast('Copied ' + text, { icon: 'copy' }); }, fallback); } catch (e) { fallback(); }
    function fallback() { var ta = document.createElement('textarea'); ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); U.toast('Copied ' + text, { icon: 'copy' }); } catch (x) { U.toast('Copy ' + text + ' by hand: the browser blocked copying', { icon: 'info' }); } ta.remove(); }
  }

  /* ---------- events ---------- */
  document.getElementById('tbl').addEventListener('click', function (e) {
    var cp = e.target.closest('[data-copy]'); if (cp) { e.stopPropagation(); copyText(cp.dataset.copy); return; }
    var nw = e.target.closest('[data-new]'); if (nw) { openPanel(null, nw.dataset.new); return; }
    if (e.target.closest('#clr')) { st.q = ''; st.status = 'all'; renderAll(); return; }
    var tr = e.target.closest('tr[data-id]'); if (tr) openPanel(tr.dataset.id);
  });
  document.getElementById('tbl').addEventListener('keydown', function (e) { var tr = e.target.closest('tr[data-id]'); if (tr && e.target === tr && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); openPanel(tr.dataset.id); } });
  document.getElementById('tabs').addEventListener('click', function (e) { var b = e.target.closest('[data-t]'); if (!b || b.dataset.t === st.tab) return; st.tab = b.dataset.t; st.q = ''; st.status = 'all'; history.replaceState(null, '', location.pathname + location.search + (st.tab === 'sales' ? '#sales' : '#coupons')); if (draft && !dirty) closePanel(true); renderAll(); var nb = U.$('.tab[data-t="' + st.tab + '"]'); if (nb) nb.focus(); });
  document.getElementById('tabs').addEventListener('keydown', function (e) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return; var n = st.tab === 'coupons' ? 'sales' : 'coupons'; st.tab = n; st.q = ''; st.status = 'all'; renderAll(); U.$('.tab[data-t="' + n + '"]').focus(); });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-s]'); if (!b) return; st.status = b.dataset.s; renderBar(); renderTable(); var nb = U.$('#chips [data-s="' + st.status + '"]'); if (nb) nb.focus(); });
  document.getElementById('bar').addEventListener('input', function (e) { if (e.target.id === 'q') { st.q = e.target.value; renderTable(); } });
  document.getElementById('newCoupon').addEventListener('click', function () { if (draft && dirty) { lastFocus = this; discardAsk = true; paintFoot(); return; } openPanel(null, 'coupon'); });
  document.getElementById('newSale').addEventListener('click', function () { if (draft && dirty) { lastFocus = this; discardAsk = true; paintFoot(); return; } openPanel(null, 'sale'); });

  var drawer = document.getElementById('drawer');
  drawer.addEventListener('input', function (e) {
    var t = e.target, id = t.id; if (!draft) return; dirty = true;
    if (id === 'pf-code') { var pos = t.selectionStart; t.value = t.value.toUpperCase().replace(/[^A-Z0-9-]/g, ''); try { t.setSelectionRange(pos, pos); } catch (x) {} draft.code = t.value; clearErr('code'); }
    else if (id === 'pf-name') { draft.name = t.value; clearErr('name'); }
    else if (id === 'pf-value') { draft.value = t.value; clearErr('value'); paintPreview(); }
    else if (id === 'pf-limit') { draft.limit = t.value; clearErr('limit'); }
  });
  drawer.addEventListener('change', function (e) {
    var t = e.target, id = t.id; if (!draft) return; dirty = true;
    if (id === 'pf-start') { draft.start = t.value; clearErr('dates'); paintPreview(); }
    else if (id === 'pf-end') { draft.end = t.value; clearErr('dates'); paintPreview(); }
    else if (id === 'pf-first') draft.firstOnly = t.checked;
    else if (t.dataset.course) { var i = draft.courses.indexOf(t.dataset.course); if (t.checked && i < 0) draft.courses.push(t.dataset.course); if (!t.checked && i > -1) draft.courses.splice(i, 1); clearErr('courses'); paintPreview(); }
  });
  drawer.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox') { e.preventDefault(); save(); } });
  drawer.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b || !draft) return; var d = b.dataset, p = openId ? byId(openId) : null;
    if (b.id === 'closeP' || b.id === 'cancelP') closePanel();
    else if (b.id === 'keep') { discardAsk = false; paintFoot(); }
    else if (b.id === 'discard') { var pend = lastFocus; closePanel(true); if (pend && pend.id === 'newCoupon') openPanel(null, 'coupon'); else if (pend && pend.id === 'newSale') openPanel(null, 'sale'); }
    else if (b.id === 'saveP') save();
    else if (b.id === 'pfGen') { draft.code = 'SAVE-' + rand(5); dirty = true; var c = document.getElementById('pf-code'); c.value = draft.code; clearErr('code'); c.focus(); }
    else if (d.type) { draft.type = d.type; dirty = true; paintPanel(); document.querySelector('[data-type="' + d.type + '"]').focus(); }
    else if (d.where) { draft.coursesMode = d.where; dirty = true; paintPanel(); document.querySelector('[data-where="' + d.where + '"]').focus(); }
    else if (b.id === 'pauseP') { persist(p, { paused: !p.paused }); renderAll(); paintPanel(); document.getElementById('pauseP').focus(); U.toast(p.paused ? (p.kind === 'coupon' ? p.code : p.name) + ' paused. ' + (p.kind === 'coupon' ? 'The code stops working until you resume it.' : 'The course goes back to its normal price.') : 'Resumed ' + (p.kind === 'coupon' ? p.code : p.name), { icon: p.paused ? 'pause' : 'play' }); }
    else if (b.id === 'endP') { confirm = 'end'; paintManage(); document.getElementById('endYes').focus(); }
    else if (b.id === 'endNo' || b.id === 'delNo') { var which = confirm; confirm = null; paintManage(); document.getElementById(which === 'end' ? 'endP' : 'delP').focus(); }
    else if (b.id === 'endYes') { persist(p, { end: M.addDays(M.TODAY, -1) }); confirm = null; renderAll(); paintPanel(); document.getElementById('drawerH').focus(); U.toast('Ended ' + (p.kind === 'coupon' ? p.code : p.name), { icon: 'circle-stop' }); }
    else if (b.id === 'delP') { confirm = 'delete'; paintManage(); document.getElementById('delYes').focus(); }
    else if (b.id === 'delYes') { var nm = p.kind === 'coupon' ? p.code : p.name; remove(p); closePanel(true); renderAll(); U.toast('Deleted ' + nm, { icon: 'trash-2' }); }
    else if (b.id === 'dupP') {
      var c2 = toDraft(p); c2.id = null; c2.name = p.name + ' (copy)'; c2.start = M.TODAY; c2.end = ''; c2.limit = p.limit ? String(p.limit) : ''; if (p.kind === 'coupon') c2.code = (p.code + '-2').slice(0, 20); else c2.end = M.addDays(M.TODAY, 13);
      openPanel(null, p.kind, c2); U.toast('Copied. Change what you need, then create it.', { icon: 'copy' });
    }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && draft && !document.querySelector('.pop, .cmdk-scrim, .mock-notes.is-open')) closePanel(); });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  renderAll();
  var want = U.qs('open'); if (want && byId(want)) openPanel(want);
})();
