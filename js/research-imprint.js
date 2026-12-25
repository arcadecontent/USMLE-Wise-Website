/* ============================================================
   USMLE Wise — IMPRINT'27 page (research-imprint27.php)
   Everything that depends on today's date, plus the calendar buttons:
   - the Register button (opens soon / open / closed) and the countdown
   - the next abstract deadline, and the past / next state of the key dates
   - which ticket price is current
   - each webinar in the visitor's own time zone, with Add to calendar (.ics)
   The dates, links and webinars come from the PHP page as JSON in
   #im-root[data-config] (edit them in research-imprint27.php, not here).
   ============================================================ */
(function () {
  'use strict';

  var root = document.getElementById('im-root');
  if (!root) return;
  var CONFIG;
  try { CONFIG = JSON.parse(root.getAttribute('data-config')); } catch (e) { return; }

  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  var GEO = CONFIG.tzHours; /* the organiser's time zone: UTC+4 */

  function $(id) { return document.getElementById(id); }
  function monthIndex(n) {
    n = String(n || '').slice(0, 3).toLowerCase();
    for (var i = 0; i < 12; i++) if (MONTHS[i].slice(0, 3).toLowerCase() === n) return i;
    return -1;
  }
  function parseDay(t) {
    var m = /(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/.exec(String(t || ''));
    if (!m) return null;
    var mi = monthIndex(m[2]);
    return mi < 0 ? null : Date.UTC(+m[3], mi, +m[1], 23 - GEO, 59, 59);
  }
  function fmtDay(iso) {
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso);
    return m ? (+m[3]) + ' ' + MONTHS[+m[2] - 1] + ' ' + m[1] : iso;
  }
  function parts(ms) {
    var t = Math.max(0, ms);
    return { d: Math.floor(t / 864e5), h: Math.floor((t % 864e5) / 36e5), m: Math.floor((t % 36e5) / 6e4) };
  }
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }
  function unit(n, w) { return n === 1 ? w : w + 's'; }

  var tz = (GEO < 0 ? '-' : '+') + (Math.abs(GEO) < 10 ? '0' : '') + Math.abs(GEO) + ':00';
  var opensAt = new Date(CONFIG.opens + 'T00:00:00' + tz).getTime();
  var closesAt = new Date(CONFIG.closes + 'T23:59:59' + tz).getTime();
  function phaseNow(now) { return now < opensAt ? 'soon' : now > closesAt ? 'closed' : 'open'; }

  var REG = 'Register to take part online';
  function regButton(phase, cls) {
    if (phase === 'open') return '<a class="' + cls + '" href="' + CONFIG.registerUrl + '" data-cp-course="imprint27-online">' + REG + '</a>';
    if (phase === 'soon') return '<span class="im-btn-off" role="status">Registration opens <b>' + fmtDay(CONFIG.opens) + '</b></span>';
    return '<span class="im-btn-off" role="status">Registration is closed</span>';
  }
  function countBox(v, w) { return '<div><b>' + v + '</b><span>' + unit(v, w) + '</span></div>'; }
  function countRow(p) { return '<div class="im-count__n">' + countBox(p.d, 'day') + countBox(p.h, 'hour') + countBox(p.m, 'minute') + '</div>'; }

  var shownPhase = null;
  function render() {
    var now = Date.now(), phase = phaseNow(now), html = '', p, i;

    /* The buttons open the checkout popup (js/course-pay.js). They are only redrawn when
       registration opens or closes, so closing the popup can return focus to the button. */
    if (phase !== shownPhase) {
    shownPhase = phase;
    $('im-reg-slot').innerHTML = regButton(phase, 'btn btn--primary btn--xl');
    $('im-reg-slot2').innerHTML = phase === 'open'
      ? regButton(phase, 'btn btn--primary')
      : '<span class="im-note" style="margin:0">' + (phase === 'soon'
          ? 'Registration opens ' + fmtDay(CONFIG.opens) + ' and closes ' + fmtDay(CONFIG.closes) + '.'
          : 'Registration closed on ' + fmtDay(CONFIG.closes) + '.') + '</span>';
    $('im-reg-slot3').innerHTML = phase === 'open' ? regButton(phase, 'btn btn--outline btn--xl rc-cta__outline') : '';
    }

    /* countdown */
    if (phase === 'soon') { p = parts(opensAt - now); html = '<p class="im-count__h">Registration opens in</p>' + countRow(p); }
    else if (phase === 'open') { p = parts(closesAt - now); html = '<p class="im-count__h">Registration is open. It closes in</p>' + countRow(p); }
    else html = '<p class="im-count__h">Registration closed on ' + fmtDay(CONFIG.closes) + '</p>';

    /* next abstract deadline */
    for (i = 0; i < CONFIG.dates.length; i++) {
      var t = parseDay(CONFIG.dates[i][0]);
      if (t != null && t >= now && /abstract|round closes/i.test(CONFIG.dates[i][1]) && !/registration/i.test(CONFIG.dates[i][1])) {
        var days = Math.floor((t - now) / 864e5);
        html += '<p class="im-count__s">Next abstract deadline: <b>' + CONFIG.dates[i][0] + '</b>, ' + (days >= 1 ? 'in ' + plural(days, 'day') : 'today') + '.</p>';
        break;
      }
    }
    $('im-count').innerHTML = html;

    /* key dates: past / next */
    var lis = document.querySelectorAll('#im-dates-list li'), next = -1, k;
    for (k = 0; k < lis.length; k++) {
      var tt = parseDay(lis[k].getAttribute('data-date'));
      if (tt != null && tt >= now) { next = k; break; }
    }
    for (k = 0; k < lis.length; k++) {
      var tt2 = parseDay(lis[k].getAttribute('data-date')), li = lis[k];
      li.classList.toggle('is-past', tt2 != null && tt2 < now);
      li.classList.toggle('is-next', k === next);
      li.classList.toggle('is-day', /mid-april|event day/i.test(li.textContent));
      var chip = li.querySelector('.im-chip'); if (chip) chip.remove();
      if (k === next) {
        var c = document.createElement('em'); c.className = 'im-chip'; c.textContent = 'Next';
        li.lastElementChild.appendChild(c);
      }
    }

    /* prices: the early price is marked while it runs and struck through after CONFIG.earlyUntil */
    var eu = CONFIG.earlyUntil;
    var eend = eu ? new Date(eu + 'T23:59:59' + tz).getTime() : NaN;
    var known = isFinite(eend), over = known && now > eend;
    Array.prototype.forEach.call(document.querySelectorAll('[data-p="early"]'), function (el) { el.className = over ? 'is-off' : known ? 'is-on' : ''; });
    Array.prototype.forEach.call(document.querySelectorAll('[data-p="late"]'), function (el) { el.className = over ? 'is-on' : ''; });
    var etxt = over ? 'The early price has ended and the late price applies.'
      : known ? 'The early price applies until ' + fmtDay(eu) + '. After that the late price applies.'
      : 'The date the early price ends will be announced.';
    Array.prototype.forEach.call(document.querySelectorAll('.im-early-txt'), function (el) { el.textContent = etxt; });
  }

  Array.prototype.forEach.call(document.querySelectorAll('.im-abs-link'), function (a) { a.setAttribute('href', CONFIG.abstractUrl); });

  /* ---- calendar files (.ics) ---- */
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function icsTime(ms) { var d = new Date(ms); return d.getUTCFullYear() + pad(d.getUTCMonth() + 1) + pad(d.getUTCDate()) + 'T' + pad(d.getUTCHours()) + pad(d.getUTCMinutes()) + pad(d.getUTCSeconds()) + 'Z'; }
  function icsText(t) { return String(t).replace(/\\/g, '\\\\').replace(/;/g, '\\;').replace(/,/g, '\\,').replace(/\r?\n/g, '\\n'); }
  function fold(l) { var out = []; while (l.length > 73) { out.push(l.slice(0, 73)); l = ' ' + l.slice(73); } out.push(l); return out.join('\r\n'); }
  function webinarEvent(w, i) {
    var d = /(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/.exec(w[0] || ''), t = /(\d{1,2}):(\d{2})/.exec(w[1] || '');
    if (!d || !t) return null;
    var mi = monthIndex(d[2]); if (mi < 0) return null;
    var start = Date.UTC(+d[3], mi, +d[1], +t[1] - GEO, +t[2]);
    return {
      uid: 'imprint27-webinar-' + (i + 1) + '@medmarkorg.com', start: start, end: start + 36e5,
      summary: "IMPRINT'27 webinar " + (i + 1) + (w[2] ? ': ' + w[2] : ''),
      description: "Pre-symposium webinar for IMPRINT'27, online, about 60 minutes and sometimes up to twice that. " + w[1] + '.'
        + (w[3] ? ' ' + (/\)\s+and\s+/.test(w[3]) ? 'Speakers' : 'Speaker') + ': ' + w[3] + '.' : '')
        + ' Recorded for the MEDMARK website.',
      location: 'Online', url: CONFIG.pageUrl
    };
  }
  function buildIcs(events) {
    var L = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//MEDMARK//IMPRINT27//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH'], stamp = icsTime(Date.now());
    events.forEach(function (e) {
      L.push('BEGIN:VEVENT', 'UID:' + e.uid, 'DTSTAMP:' + stamp, 'DTSTART:' + icsTime(e.start), 'DTEND:' + icsTime(e.end), 'SUMMARY:' + icsText(e.summary), 'DESCRIPTION:' + icsText(e.description), 'LOCATION:' + icsText(e.location));
      if (e.url) L.push('URL:' + e.url);
      L.push('END:VEVENT');
    });
    L.push('END:VCALENDAR');
    return L.map(fold).join('\r\n') + '\r\n';
  }
  function save(name, events) {
    var blob = new Blob([buildIcs(events)], { type: 'text/calendar;charset=utf-8' }), url = URL.createObjectURL(blob), a = document.createElement('a');
    a.href = url; a.download = name; document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }
  var evs = CONFIG.webinars.map(webinarEvent), good = evs.filter(Boolean);
  function localTime(ms) {
    try { return new Date(ms).toLocaleString(undefined, { weekday: 'short', day: 'numeric', month: 'long', hour: 'numeric', minute: '2-digit', timeZoneName: 'short' }); }
    catch (e) { return ''; }
  }
  Array.prototype.forEach.call(document.querySelectorAll('#im-web-list li'), function (li) {
    var i = +li.getAttribute('data-i'); if (!evs[i]) return;
    var lt = localTime(evs[i].start);
    if (lt) { var sp = document.createElement('span'); sp.className = 'im-local'; sp.innerHTML = 'Your time: <b>' + lt + '</b>'; li.appendChild(sp); }
    var b = document.createElement('button'); b.type = 'button'; b.className = 'im-cal'; b.textContent = 'Add to calendar';
    b.setAttribute('aria-label', 'Add webinar ' + (i + 1) + ' to your calendar');
    b.addEventListener('click', function () { save('imprint27-webinar-' + (i + 1) + '.ics', [evs[i]]); });
    li.appendChild(b);
  });
  if (good.length > 1) {
    var all = document.createElement('button'); all.type = 'button'; all.className = 'im-cal'; all.textContent = 'Add all ' + good.length + ' webinars to your calendar';
    all.addEventListener('click', function () { save('imprint27-webinars.ics', good); });
    $('im-cal-all').appendChild(all);
  }

  render();
  setInterval(render, 30000);
})();
