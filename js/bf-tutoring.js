/* Christmas tutoring sales page (black-friday-tutoring/index.php).
   A 3-day countdown runs per visitor. Seats and the on/off switch come from Mastery's quote endpoint; when that fails
   (for example CORS on localhost) the page keeps its static text. No end date. The intake form #bftIntake is validated here, then the checkout popup
   (partials/bft-pay.php + js/bft-pay.js) opens and reads the answers itself.
   Plain ES5 on purpose. */
(function () {
  'use strict';

  var QUOTE_URL = 'https://mastery.usmlewise.com/api/course-pay/quote';
  var WA_FALLBACK = 'Checkout could not load. Please message us on WhatsApp at +1 919 201 5700.';

  var form = document.getElementById('bftIntake');
  var errorEl = document.getElementById('bfpFormError');
  var submitBtn = form ? form.querySelector('button[type="submit"]') : null;
  var closedBox = document.getElementById('bfpClosed');
  var closedMsg = document.getElementById('bfpClosedMsg');
  var bar = document.getElementById('bfpBar');

  var closed = false;

  function each(selector, fn) {
    var list = document.querySelectorAll(selector);
    for (var i = 0; i < list.length; i++) fn(list[i]);
  }

  function setText(selector, text) {
    each(selector, function (el) { el.textContent = text; });
  }

  /* ---------- Closed state (sold out or switched off) ---------- */
  function setClosed(message) {
    closed = true;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.setAttribute('aria-disabled', 'true');
    }
    if (closedMsg) closedMsg.textContent = message;
    if (closedBox) closedBox.hidden = false;
    if (errorEl) errorEl.textContent = '';
    each('[data-bfp-cta]', function (el) { el.textContent = 'See what’s next'; });
    document.documentElement.className += ' bfp-is-closed';
    if (bar) bar.hidden = true;
    setText('[data-bft-countdown]', 'Offer ended');
  }

  /* ---------- 3-day countdown ----------
     Always a 3-day window per visitor: it starts on their first visit (kept in
     localStorage) and starts a fresh 3 days when it runs out. It never closes the
     sale; only Mastery's on/off switch or the seats do that. */
  var WINDOW_MS = 3 * 24 * 60 * 60 * 1000;
  var END_KEY = 'bfpXmasEndsAt';

  function windowEnd() {
    var now = Date.now(), end = NaN;
    try { end = parseInt(window.localStorage.getItem(END_KEY), 10); } catch (e) {}
    if (isNaN(end) || end <= now || end > now + WINDOW_MS) {
      end = now + WINDOW_MS;
      try { window.localStorage.setItem(END_KEY, String(end)); } catch (e) {}
    }
    return end;
  }

  function pad(n) { return n < 10 ? '0' + n : String(n); }

  function tickCountdown() {
    var left = Math.max(0, windowEnd() - Date.now());
    var mins = Math.ceil(left / 60000);
    var d = Math.floor(mins / 1440);
    var h = Math.floor((mins % 1440) / 60);
    var m = mins % 60;
    setText('[data-bft-countdown]', closed ? 'Offer ended' : 'Ends in ' + d + 'd ' + h + 'h ' + pad(m) + 'm');
  }

  /* ---------- Snowfall ----------
     Only on the dark night-sky sections, the hero and the booking section (white
     flakes on white sections looked like specks). Each canvas sits inside its
     section, behind the content, never catching clicks. Off for prefers-reduced-motion; paused when the hero is off screen or
     the tab is hidden. */
  function startSnow(hero) {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var raf = window.requestAnimationFrame;
    if (!hero || reduce || !raf) return;
    var canvas = document.createElement('canvas');
    canvas.className = 'bfp-snow';
    canvas.setAttribute('aria-hidden', 'true');
    var ctx = canvas.getContext && canvas.getContext('2d');
    if (!ctx) return;
    hero.insertBefore(canvas, hero.firstChild);

    var w = 0, h = 0, flakes = [], last = 0, onScreen = true, looping = false;
    var dpr = Math.min(window.devicePixelRatio || 1, 2);

    function flake(anywhere) {
      var r = .9 + Math.random() * 2.4;
      return { x: Math.random() * w, y: anywhere ? Math.random() * h : -6, r: r,
        vy: 16 + r * 13 + Math.random() * 10, sway: 8 + Math.random() * 18,
        phase: Math.random() * 6.283, freq: .4 + Math.random() * .8, a: .45 + Math.random() * .5 };
    }

    function resize() {
      w = hero.clientWidth; h = hero.clientHeight;
      canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var want = Math.round(Math.min(120, Math.max(40, w * h / 9000)));
      while (flakes.length < want) flakes.push(flake(true));
      flakes.length = want;
    }

    function frame(t) {
      if (!onScreen || document.hidden) { looping = false; last = 0; return; }
      var dt = last ? Math.min((t - last) / 1000, .05) : 0;
      last = t;
      ctx.clearRect(0, 0, w, h);
      for (var i = 0; i < flakes.length; i++) {
        var f = flakes[i];
        f.y += f.vy * dt;
        f.phase += f.freq * dt;
        if (f.y > h + 6) { flakes[i] = f = flake(false); }
        ctx.beginPath();
        ctx.arc(f.x + Math.sin(f.phase) * f.sway, f.y, f.r, 0, 6.283);
        ctx.fillStyle = 'rgba(255, 255, 255, ' + f.a + ')';
        ctx.fill();
      }
      raf(frame);
    }

    function go() { if (!looping && onScreen && !document.hidden) { looping = true; raf(frame); } }

    resize();
    window.addEventListener('resize', resize);
    document.addEventListener('visibilitychange', go);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) { onScreen = entries[0].isIntersecting; go(); }).observe(hero);
    }
    go();
  }

  /* ---------- Seats and the on/off switch from Mastery ---------- */
  function fetchQuote() {
    if (!window.fetch) return;
    window.fetch(QUOTE_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'text/plain' },
      body: JSON.stringify({ courseId: 'bf-tutoring' })
    }).then(function (r) {
      if (!r.ok) throw new Error('quote ' + r.status);
      return r.json();
    }).then(function (q) {
      if (!q) return;
      var total = typeof q.seatsTotal === 'number' ? q.seatsTotal : 20;
      if (typeof q.seatsLeft === 'number') {
        setText('[data-bft-seats]', q.seatsLeft + ' of ' + total + ' seats left');
      }
      if (q.open === false && !closed) setClosed('This Christmas offer has ended.');
      else if (q.seatsLeft === 0 && !closed) setClosed('All ' + total + ' seats are taken.');
    })['catch'](function () {
      /* Keep the static seat text; Mastery still refuses payment if the sale is off. */
    });
  }

  /* ---------- Exam date: Month + Year selects ----------
     The two selects have no name; their choice is written to the hidden
     name="examDate" field (e.g. "March 2027") that the checkout popup sends.
     Months already past in the current year cannot be picked. */
  var monthSel = document.getElementById('bfpExamMonth');
  var yearSel = document.getElementById('bfpExamYear');
  var dateOut = document.getElementById('bfpExamDate');

  function syncExamDate() {
    if (!monthSel || !yearSel || !dateOut) return;
    var now = new Date();
    var thisYear = now.getFullYear();
    var thisMonth = now.getMonth() + 1;
    var year = parseInt(yearSel.value, 10);
    for (var i = 0; i < monthSel.options.length; i++) {
      var opt = monthSel.options[i];
      var m = parseInt(opt.value, 10);
      opt.disabled = !!(m && year === thisYear && m < thisMonth);
    }
    var month = parseInt(monthSel.value, 10);
    if (month && year === thisYear && month < thisMonth) {
      monthSel.value = '';
      month = NaN;
    }
    dateOut.value = month && year ? monthSel.options[monthSel.selectedIndex].text + ' ' + year : '';
  }

  if (monthSel && yearSel) {
    monthSel.addEventListener('change', syncExamDate);
    yearSel.addEventListener('change', syncExamDate);
    syncExamDate();
  }

  /* ---------- Intake form ---------- */
  function clearInvalid() {
    if (!form) return;
    for (var i = 0; i < form.elements.length; i++) {
      form.elements[i].removeAttribute('aria-invalid');
    }
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (closed) return;
      syncExamDate();
      clearInvalid();
      errorEl.textContent = '';

      if (!form.checkValidity()) {
        var first = null;
        for (var i = 0; i < form.elements.length; i++) {
          var el = form.elements[i];
          if (el.willValidate && !el.validity.valid) {
            el.setAttribute('aria-invalid', 'true');
            if (!first) first = el;
          }
        }
        errorEl.textContent = 'Please fill in the required fields.';
        if (first) first.focus();
        return;
      }

      if (window.bftPay && typeof window.bftPay.open === 'function') {
        window.bftPay.open();
      } else {
        errorEl.textContent = WA_FALLBACK;
      }
    });

    // Clear a field's error mark as soon as it is fixed.
    form.addEventListener('input', function (e) {
      var t = e.target;
      if (t && t.getAttribute('aria-invalid') === 'true' && t.validity && t.validity.valid) {
        t.removeAttribute('aria-invalid');
      }
    });
    form.addEventListener('change', function (e) {
      var t = e.target;
      if (t && t.getAttribute('aria-invalid') === 'true' && t.validity && t.validity.valid) {
        t.removeAttribute('aria-invalid');
      }
    });
  }

  /* ---------- Mobile sticky bar ---------- */
  (function stickyBar() {
    var heroCta = document.querySelector('[data-bfp-cta]');
    var start = document.getElementById('bft-start');
    if (!bar || !heroCta || !start || !('IntersectionObserver' in window)) return;
    var heroVisible = true;
    var startVisible = false;
    function update() {
      bar.hidden = closed || heroVisible || startVisible;
    }
    new IntersectionObserver(function (entries) {
      heroVisible = entries[0].isIntersecting || entries[0].boundingClientRect.top > 0;
      update();
    }).observe(heroCta);
    new IntersectionObserver(function (entries) {
      startVisible = entries[0].isIntersecting;
      update();
    }, { rootMargin: '0px 0px -30% 0px' }).observe(start);
  })();

  window.bfTutoring = { setClosed: setClosed, fetchQuote: fetchQuote };

  tickCountdown();
  setInterval(tickCountdown, 30000);
  each('.bfp-hero, .bfp-start', startSnow);
  fetchQuote();
})();
