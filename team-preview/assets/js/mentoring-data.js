/* ==========================================================================
   1:1 mentoring data: what each mentor offers, when they are free, and the bookings.
   Needs MOCK (mock-data.js) and UW (app.js). Everything here is invented and lives in the visitor's browser only
   (uw.o2o = offers staff changed, uw.bookings = every booking). The real app keeps this on the server and takes payment.

   offer   { on, types:[{ id, name, mins, price (0 = free), blurb }], hours:{ mon..sun: { on, from:'HH:MM', to:'HH:MM' } }, notice (hours before start) }
   booking { id, student:{ id, name, email }, mentor, type, name, mins, price, paid, date:'YYYY-MM-DD', time:'HH:MM', topic,
             status:'confirmed'|'cancelled', by:'student'|'staff', refunded, created }
   Times are Eastern Time (ET) for everyone in the mockup. "Now" is the mockup's fixed demo time.
   ========================================================================== */
(function () {
  'use strict';
  var M = window.MOCK, U = window.UW;

  var NOW = '2026-12-07T18:40', AHEAD = 21;                      // students can book up to three weeks out
  var DAYS = [['mon', 'Monday'], ['tue', 'Tuesday'], ['wed', 'Wednesday'], ['thu', 'Thursday'], ['fri', 'Friday'], ['sat', 'Saturday'], ['sun', 'Sunday']];
  var JS_DAY = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
  var LENGTHS = [15, 30, 45, 60, 90];
  var NOTICE = [2, 12, 24, 48];
  var ME = { id: M.STUDENT.id, name: M.STUDENT.name, email: M.STUDENT.email };

  function hrs(o) { var h = {}; DAYS.forEach(function (d) { h[d[0]] = { on: false, from: '09:00', to: '17:00' }; }); Object.keys(o || {}).forEach(function (k) { h[k] = { on: true, from: o[k][0], to: o[k][1] }; }); return h; }
  var SEED = {
    omar: { on: true, notice: 12, hours: hrs({ mon: ['17:00', '20:00'], wed: ['17:00', '20:00'], thu: ['17:00', '20:00'], sat: ['10:00', '14:00'] }), types: [
      { id: 'o1', name: 'Step 1 strategy session', mins: 45, price: 110, blurb: 'We go through your scores and build the plan for the weeks you have left.' },
      { id: 'o2', name: 'Quick question', mins: 15, price: 0, blurb: 'One focused question about a topic or your plan. Bring it written down.' }] },
    priya: { on: true, notice: 12, hours: hrs({ tue: ['12:00', '18:00'], thu: ['12:00', '18:00'], sun: ['10:00', '13:00'] }), types: [
      { id: 'p1', name: 'Mock interview', mins: 45, price: 90, blurb: 'A full mock interview for your specialty, with written feedback afterwards.' },
      { id: 'p2', name: 'Application review', mins: 30, price: 60, blurb: 'Your personal statement, ERAS experiences and program list.' },
      { id: 'p3', name: 'Intro chat', mins: 15, price: 0, blurb: 'Tell me where you are in the process and what worries you most.' }] },
    nadia: { on: true, notice: 24, hours: hrs({ mon: ['18:00', '21:00'], tue: ['18:00', '21:00'], wed: ['18:00', '21:00'], thu: ['18:00', '21:00'], fri: ['18:00', '21:00'] }), types: [
      { id: 'n1', name: 'Study plan check-in', mins: 30, price: 0, blurb: 'Where you are, what is slipping, and what to change this week.' },
      { id: 'n2', name: 'Case-based Q&A', mins: 60, price: 120, blurb: 'Bring the questions you keep missing. We work through them out loud.' }] },
    amir: { on: true, notice: 24, hours: hrs({ wed: ['18:00', '20:00'] }), types: [
      { id: 'a1', name: 'Pharmacology deep dive', mins: 60, price: 140, blurb: 'Pick a drug class and we build it from mechanism to adverse effects.' }] },
    lena: { on: true, notice: 24, hours: hrs({ fri: ['13:00', '17:00'], sun: ['10:00', '13:00'] }), types: [
      { id: 'l1', name: 'Research idea review', mins: 30, price: 0, blurb: 'Is the idea feasible, and what would the first three steps be?' },
      { id: 'l2', name: 'Manuscript feedback', mins: 60, price: 130, blurb: 'Written comments before the call, then we go through them together.' }] }
  };
  function blankOffer() { return { on: false, notice: 12, hours: hrs({}), types: [] }; }
  function clone(o) { return JSON.parse(JSON.stringify(o)); }

  var custom = {};
  function load() { custom = U.store.get('o2o', {}) || {}; }
  load();
  function offer(id) { return clone(custom[id] || SEED[id] || blankOffer()); }
  function setOffer(id, o) { custom[id] = clone(o); U.store.set('o2o', custom); }

  /* ---------- time helpers ---------- */
  function mins(t) { var p = t.split(':'); return +p[0] * 60 + +p[1]; }
  function hm(m) { return String(Math.floor(m / 60)).padStart(2, '0') + ':' + String(m % 60).padStart(2, '0'); }
  function at(date, time) { return new Date(date + 'T' + time + ':00'); }
  function iso(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function addDays(s, n) { var d = new Date(s + 'T12:00:00'); d.setDate(d.getDate() + n); return iso(d); }
  function dayKey(s) { return JS_DAY[new Date(s + 'T12:00:00').getDay()]; }
  function nowD() { return new Date(NOW + ':00'); }
  var TODAY = NOW.slice(0, 10);
  function clock(t) { var m = mins(t), h = Math.floor(m / 60), x = m % 60, ap = h >= 12 ? 'PM' : 'AM'; h = h % 12 || 12; return h + ':' + String(x).padStart(2, '0') + ' ' + ap; }
  function range(date, time, len) { var end = hm(mins(time) + len), a = clock(time), b = clock(end); var same = a.slice(-2) === b.slice(-2); return weekday(date) + ', ' + U.fmt.short(date) + ' · ' + (same ? a.slice(0, -3) : a) + ' to ' + b + ' ET'; }
  function weekday(s) { return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][new Date(s + 'T12:00:00').getDay()]; }
  function whenLabel(date, time) {
    var diff = (at(date, time) - nowD()) / 3600000;
    if (diff < 0) return 'Done'; if (diff < 1) return 'Starts within the hour'; if (diff < 24) return 'Starts in ' + Math.round(diff) + ' hours';
    var d = Math.round(diff / 24); return 'In ' + d + (d === 1 ? ' day' : ' days');
  }

  /* ---------- bookings ---------- */
  var OTHERS = [['Fatima Zahra', 'fatima.zahra@example.com'], ['Tariq Aziz', 'tariq.aziz@example.com'], ['Chioma Okafor', 'chioma.okafor@example.com'], ['Hana Kobayashi', 'hana.kobayashi@example.com'], ['Marco Bianchi', 'marco.bianchi@example.com']];
  function bk(n, who, mentor, type, date, time, topic, status, extra) {
    var o = SEED[mentor].types.filter(function (t) { return t.id === type; })[0], s = typeof who === 'number' ? { id: 'x' + who, name: OTHERS[who][0], email: OTHERS[who][1] } : ME;
    var b = { id: 'b' + n, student: s, mentor: mentor, type: type, name: o.name, mins: o.mins, price: o.price, paid: o.price > 0 && status !== 'cancelled', date: date, time: time, topic: topic || '', status: status || 'confirmed', by: 'student', refunded: 0, created: addDays(date, -6) };
    if (extra) Object.keys(extra).forEach(function (k) { b[k] = extra[k]; }); return b;
  }
  function seedBookings() {
    return [
      bk(1, 'me', 'priya', 'p1', '2026-12-10', '16:00', 'Internal medicine mock interview. I am weakest on the "tell me about a conflict" question.'),
      bk(2, 'me', 'lena', 'l1', '2026-12-11', '14:00', 'A case report idea from my rotation in cardiology.'),
      bk(3, 'me', 'omar', 'o2', '2026-11-30', '17:30', 'How many practice blocks per day in the last two weeks?'),
      bk(4, 0, 'nadia', 'n2', '2026-12-08', '19:00', 'Missed questions on management of GI bleeding.'),
      bk(5, 1, 'omar', 'o1', '2026-12-09', '18:00', 'Retaking Step 1. Need a new plan.'),
      bk(6, 2, 'priya', 'p2', '2026-12-10', '14:00', 'Personal statement review before submitting.'),
      bk(7, 3, 'amir', 'a1', '2026-12-09', '18:00', 'Antiarrhythmics.'),
      bk(8, 4, 'nadia', 'n1', '2026-12-15', '18:30', ''),
      bk(9, 0, 'priya', 'p3', '2026-12-03', '12:15', 'Where to start with ERAS.'),
      bk(10, 2, 'omar', 'o1', '2026-12-02', '17:00', 'Score plateau.'),
      bk(11, 1, 'lena', 'l2', '2026-12-04', '13:00', 'First draft of a case report.'),
      bk(12, 3, 'priya', 'p1', '2026-12-12', '12:00', '', 'cancelled', { by: 'student', refunded: 90, paid: true }),
      bk(13, 4, 'omar', 'o2', '2026-12-17', '17:15', 'Quick question about sequencing.')
    ];
  }
  var list = [];
  function loadBookings() { list = U.store.get('bookings', null) || seedBookings(); }
  loadBookings();
  function saveBookings() { U.store.set('bookings', list); }
  function all() { return list.slice(); }
  function mine() { return list.filter(function (b) { return b.student.id === ME.id; }); }
  function byId(id) { return list.filter(function (b) { return b.id === id; })[0] || null; }
  function startOf(b) { return at(b.date, b.time); }
  function isPast(b) { return startOf(b) <= nowD(); }
  // a booking's state for display: upcoming, done (confirmed and over) or cancelled
  function state(b) { return b.status === 'cancelled' ? 'cancelled' : isPast(b) ? 'done' : 'upcoming'; }
  function overlaps(b, date, time, len) { if (b.status === 'cancelled' || b.date !== date) return false; var s = mins(b.time), e = s + b.mins, x = mins(time), y = x + len; return x < e && y > s; }

  // is this start time taken by someone else? (invented "busy" blocks make the calendars look lived in)
  function busy(mentor, date, time) { return M.hash(mentor + date + time) % 100 < 22; }

  /* ---------- slots ---------- */
  function slots(mentorId, typeId, date, o) {
    o = o || {}; var of = offer(mentorId); if (!of.on) return [];
    var t = of.types.filter(function (x) { return x.id === typeId; })[0]; if (!t) return [];
    var d = of.hours[dayKey(date)]; if (!d || !d.on) return [];
    var first = new Date(nowD().getTime() + of.notice * 3600000), last = addDays(TODAY, AHEAD), out = [], s, from = mins(d.from), to = mins(d.to);
    if (date > last || date < TODAY) return [];
    for (s = from; s + t.mins <= to; s += t.mins) {
      var tm = hm(s);
      if (at(date, tm) < first) continue;
      if (busy(mentorId, date, tm)) continue;
      if (list.some(function (b) { return b.id !== o.ignore && b.mentor === mentorId && overlaps(b, date, tm, t.mins); })) continue;                       // the mentor is already booked
      if (list.some(function (b) { return b.id !== o.ignore && b.student.id === ME.id && b.mentor !== mentorId && overlaps(b, date, tm, t.mins); })) continue;   // you are already booked elsewhere
      out.push(tm);
    }
    return out;
  }
  function dayCounts(mentorId, typeId, o) { var out = [], i; for (i = 0; i <= AHEAD; i++) { var d = addDays(TODAY, i); out.push({ date: d, n: slots(mentorId, typeId, d, o).length }); } return out; }
  // the first opening across all of a mentor's session types (for the directory card)
  function nextOpening(mentorId) {
    var of = offer(mentorId), best = null, i;
    if (!of.on) return null;
    of.types.forEach(function (t) { for (i = 0; i <= AHEAD; i++) { var d = addDays(TODAY, i), s = slots(mentorId, t.id, d); if (s.length) { if (!best || at(d, s[0]) < at(best.date, best.time)) best = { date: d, time: s[0] }; break; } } });
    return best;
  }
  function offered() { return M.MENTORS.filter(function (m) { var o = offer(m.id); return m.status === 'active' && o.on && o.types.length; }); }

  /* ---------- actions ---------- */
  function hoursUntil(b) { return (startOf(b) - nowD()) / 3600000; }
  // paid sessions are refunded in full when cancelled at least 24 hours before they start
  function refundDue(b) { return b.price > 0 && b.paid && hoursUntil(b) >= 24 ? b.price : 0; }
  function freeClash(mentorId, typeId, ignore) {
    var of = offer(mentorId), t = of.types.filter(function (x) { return x.id === typeId; })[0]; if (!t || t.price > 0) return null;
    return mine().filter(function (b) { return b.id !== ignore && b.mentor === mentorId && b.price === 0 && state(b) === 'upcoming'; })[0] || null;
  }
  function book(mentorId, typeId, date, time, topic) {
    var of = offer(mentorId), t = of.types.filter(function (x) { return x.id === typeId; })[0], m = M.getMentor(mentorId);
    var b = { id: 'b' + Date.now().toString(36) + Math.floor(Math.random() * 1296).toString(36), student: ME, mentor: mentorId, type: typeId, name: t.name, mins: t.mins, price: t.price, paid: t.price > 0, date: date, time: time, topic: topic || '', status: 'confirmed', by: 'student', refunded: 0, created: TODAY };
    list.push(b); saveBookings(); return b;
  }
  function reschedule(id, date, time) { var b = byId(id); b.date = date; b.time = time; b.moved = true; saveBookings(); return b; }
  function cancel(id, by) { var b = byId(id), r = refundDue(b); b.status = 'cancelled'; b.by = by || 'student'; b.refunded = by === 'staff' && b.paid ? b.price : r; saveBookings(); return b; }
  function reset() { loadBookings(); load(); }

  // a calendar file (real, downloadable): .ics
  function ics(b) {
    var m = M.getMentor(b.mentor), s = b.date.replace(/-/g, '') + 'T' + b.time.replace(':', '') + '00', e = b.date.replace(/-/g, '') + 'T' + hm(mins(b.time) + b.mins).replace(':', '') + '00';
    return ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//USMLE Wise//Mastery mockup//EN', 'BEGIN:VEVENT', 'UID:' + b.id + '@usmlewise.example', 'DTSTAMP:20261207T184000', 'DTSTART;TZID=America/New_York:' + s, 'DTEND;TZID=America/New_York:' + e,
      'SUMMARY:' + b.name + ' with ' + (m ? m.name : 'your mentor'), 'DESCRIPTION:1:1 mentoring session. The meeting link is in your USMLE Wise account.', 'END:VEVENT', 'END:VCALENDAR'].join('\r\n');
  }
  function priceText(p) { return p > 0 ? '$' + p : 'Free'; }

  window.MENT = {
    NOW: NOW, TODAY: TODAY, AHEAD: AHEAD, DAYS: DAYS, LENGTHS: LENGTHS, NOTICE: NOTICE, ME: ME,
    offer: offer, setOffer: setOffer, blankOffer: blankOffer, offered: offered, hrs: hrs,
    slots: slots, dayCounts: dayCounts, nextOpening: nextOpening,
    all: all, mine: mine, byId: byId, state: state, startOf: startOf, hoursUntil: hoursUntil, refundDue: refundDue, freeClash: freeClash,
    book: book, reschedule: reschedule, cancel: cancel, reset: reset, ics: ics,
    clock: clock, range: range, weekday: weekday, whenLabel: whenLabel, addDays: addDays, dayKey: dayKey, priceText: priceText, mins: mins, hm: hm
  };
})();
