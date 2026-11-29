/* Black Friday tutoring sales page (black-friday-tutoring/index.php).
   Seats and deadline come from Mastery's quote endpoint; when that fails (for example
   CORS on localhost) the page keeps its static text and counts down to the fixed
   deadline. The intake form #bftIntake is validated here, then the checkout popup
   (partials/bft-pay.php + js/bft-pay.js) opens and reads the answers itself.
   Plain ES5 on purpose. */
(function () {
  'use strict';

  var QUOTE_URL = 'https://mastery.usmlewise.com/api/course-pay/quote';
  var FALLBACK_ENDS_AT = '2026-12-01T04:59:59Z'; // Mon, Nov 30, 11:59 PM ET
  var WA_FALLBACK = 'Checkout could not load. Please message us on WhatsApp at +1 919 201 5700.';

  var form = document.getElementById('bftIntake');
  var errorEl = document.getElementById('bfpFormError');
  var submitBtn = form ? form.querySelector('button[type="submit"]') : null;
  var closedBox = document.getElementById('bfpClosed');
  var closedMsg = document.getElementById('bfpClosedMsg');
  var bar = document.getElementById('bfpBar');

  var endsAtMs = Date.parse(FALLBACK_ENDS_AT);
  var timer = null;
  var closed = false;

  function each(selector, fn) {
    var list = document.querySelectorAll(selector);
    for (var i = 0; i < list.length; i++) fn(list[i]);
  }

  function setText(selector, text) {
    each(selector, function (el) { el.textContent = text; });
  }

  /* ---------- Closed state (sold out or deadline passed) ---------- */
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
  }

  /* ---------- Countdown ---------- */
  function pad(n) { return n < 10 ? '0' + n : String(n); }

  function renderCountdown(ms) {
    if (typeof ms === 'number' && !isNaN(ms)) endsAtMs = ms;
    if (timer) { clearInterval(timer); timer = null; }

    function tick() {
      var left = endsAtMs - Date.now();
      if (left <= 0) {
        setText('[data-bft-countdown]', 'Offer ended');
        if (timer) { clearInterval(timer); timer = null; }
        if (!closed) setClosed('This offer ended on Nov 30.');
        return;
      }
      var mins = Math.floor(left / 60000);
      var d = Math.floor(mins / 1440);
      var h = Math.floor((mins % 1440) / 60);
      var m = mins % 60;
      setText('[data-bft-countdown]', 'Ends in ' + d + 'd ' + h + 'h ' + pad(m) + 'm');
    }

    tick();
    if (endsAtMs - Date.now() > 0) timer = setInterval(tick, 30000);
  }

  /* ---------- Seats + deadline from Mastery ---------- */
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
      var ends = q.endsAt ? Date.parse(q.endsAt) : NaN;
      if (!isNaN(ends)) renderCountdown(ends);
      if (q.seatsLeft === 0 && !closed) setClosed('All 20 seats are taken.');
    })['catch'](function () {
      /* Keep the static seat text and the fixed fallback deadline. */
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

  window.bfTutoring = { setClosed: setClosed, renderCountdown: renderCountdown, fetchQuote: fetchQuote };

  renderCountdown(endsAtMs);
  fetchQuote();
})();
