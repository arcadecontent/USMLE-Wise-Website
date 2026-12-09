/* Checkout popup used only by the Christmas tutoring page (markup and styles:
   partials/bft-pay.php). Derived from js/course-pay.js and trimmed to the page's two
   products (PLANS below: the $99 three-session plan, "bf-tutoring", and the $27
   assessment, "bf-tutoring-assessment"). The price and the payment run on Mastery; this
   file only displays what Mastery returns and sends the buyer's details and intake
   answers with the payment. */
(function () {
  'use strict';
  var dlg = document.getElementById('bftPay');
  if (!dlg) return;

  var API = 'https://mastery.usmlewise.com/api/course-pay';
  // Publishable keys are public by design; this one belongs to the Stripe account Mastery charges.
  var STRIPE_KEY = 'pk_live_51QP4cwJDyWnuZEnfkf8zIUSEIgSpPgUPMyrg4m8UIeinhWBSeM0Do5lwYvffKwsjVj7DGUeJwLNUPKRiCD5yUd5P00yYL7zDFz';
  // The two things sold. "product" is Mastery's id (it sets the real price); "fallback" is only
  // what the popup shows if Mastery's quote does not answer, and must match the page's price.
  var PLANS = {
    plan: {
      product: 'bf-tutoring', fallback: 9900, was: '$300', title: 'Book your 3 sessions',
      item: '3 one-on-one tutoring sessions', sub: '3 × 1-hour sessions · a team member contacts you within 24 hours',
      content: 'Christmas tutoring (3 sessions)',
      done: 'to match your mentor and book session 1.'
    },
    assessment: {
      product: 'bf-tutoring-assessment', fallback: 2700, was: '$100', title: 'Book your assessment',
      item: '1 one-on-one assessment session', sub: '1 × 1-hour session · a team member contacts you within 24 hours',
      content: 'Christmas tutoring assessment (1 session)',
      done: 'to match your mentor and book your session.'
    }
  };
  var plan = PLANS.plan;
  // [ISO code, dial code, name]. The first block is the countries most of our students call from.
  var COUNTRIES = 'US 1 United States|CA 1 Canada|PK 92 Pakistan|IN 91 India|GB 44 United Kingdom|AE 971 United Arab Emirates|SA 966 Saudi Arabia|EG 20 Egypt|NG 234 Nigeria|BD 880 Bangladesh|NP 977 Nepal|LK 94 Sri Lanka|AF 93 Afghanistan|AL 355 Albania|DZ 213 Algeria|AR 54 Argentina|AM 374 Armenia|AU 61 Australia|AT 43 Austria|AZ 994 Azerbaijan|BH 973 Bahrain|BY 375 Belarus|BE 32 Belgium|BZ 501 Belize|BO 591 Bolivia|BA 387 Bosnia and Herzegovina|BR 55 Brazil|BG 359 Bulgaria|KH 855 Cambodia|CM 237 Cameroon|CL 56 Chile|CN 86 China|CO 57 Colombia|CR 506 Costa Rica|HR 385 Croatia|CU 53 Cuba|CY 357 Cyprus|CZ 420 Czechia|DK 45 Denmark|DO 1 Dominican Republic|EC 593 Ecuador|SV 503 El Salvador|EE 372 Estonia|ET 251 Ethiopia|FI 358 Finland|FR 33 France|GE 995 Georgia|DE 49 Germany|GH 233 Ghana|GR 30 Greece|GT 502 Guatemala|GY 592 Guyana|HT 509 Haiti|HN 504 Honduras|HK 852 Hong Kong|HU 36 Hungary|IS 354 Iceland|ID 62 Indonesia|IR 98 Iran|IQ 964 Iraq|IE 353 Ireland|IL 972 Israel|IT 39 Italy|JM 1 Jamaica|JP 81 Japan|JO 962 Jordan|KZ 7 Kazakhstan|KE 254 Kenya|KW 965 Kuwait|KG 996 Kyrgyzstan|LV 371 Latvia|LB 961 Lebanon|LY 218 Libya|LT 370 Lithuania|LU 352 Luxembourg|MY 60 Malaysia|MV 960 Maldives|MT 356 Malta|MU 230 Mauritius|MX 52 Mexico|MD 373 Moldova|MN 976 Mongolia|MA 212 Morocco|MM 95 Myanmar|NL 31 Netherlands|NZ 64 New Zealand|NI 505 Nicaragua|MK 389 North Macedonia|NO 47 Norway|OM 968 Oman|PS 970 Palestine|PA 507 Panama|PY 595 Paraguay|PE 51 Peru|PH 63 Philippines|PL 48 Poland|PT 351 Portugal|PR 1 Puerto Rico|QA 974 Qatar|RO 40 Romania|RU 7 Russia|RW 250 Rwanda|RS 381 Serbia|SG 65 Singapore|SK 421 Slovakia|SI 386 Slovenia|SO 252 Somalia|ZA 27 South Africa|KR 82 South Korea|ES 34 Spain|SD 249 Sudan|SE 46 Sweden|CH 41 Switzerland|SY 963 Syria|TW 886 Taiwan|TJ 992 Tajikistan|TZ 255 Tanzania|TH 66 Thailand|TT 1 Trinidad and Tobago|TN 216 Tunisia|TR 90 Turkey|TM 993 Turkmenistan|UG 256 Uganda|UA 380 Ukraine|UY 598 Uruguay|UZ 998 Uzbekistan|VE 58 Venezuela|VN 84 Vietnam|YE 967 Yemen|ZM 260 Zambia|ZW 263 Zimbabwe'.split('|').map(function (c) { var p = c.split(' '); return [p[0], p[1], p.slice(2).join(' ')]; });
  var CARD_STYLE = {
    base: { fontFamily: 'Geist, Inter, system-ui, sans-serif', fontSize: '15px', color: '#14151c', '::placeholder': { color: '#9a9ca8' } },
    invalid: { color: '#a01517', iconColor: '#a01517' }
  };

  function $(id) { return document.getElementById(id); }

  // WhatsApp number in two parts: country code picker + the local number.
  var country = 'US';
  var ccBtn = $('bftCountryBtn'), ccShow = $('bftCountryShow'), ccMenu = $('bftCountryMenu'), ccSearch = $('bftCountrySearch'), ccList = $('bftCountryList');
  var ccShown = [], ccActive = 0;
  function flag(iso) { return iso.replace(/./g, function (ch) { return String.fromCodePoint(127397 + ch.charCodeAt(0)); }); }
  function findCountry(iso) { for (var i = 0; i < COUNTRIES.length; i++) if (COUNTRIES[i][0] === iso) return COUNTRIES[i]; return null; }
  function dialCode() { var c = findCountry(country); return c ? c[1] : '1'; }
  function setCountry(iso) { if (findCountry(iso)) country = iso; ccShow.textContent = flag(country) + ' +' + dialCode(); }

  // Searchable list: matches country name, 2-letter code, or dialling code ("92", "+92").
  function renderCountries() {
    var q = ccSearch.value.trim().toLowerCase();
    var digits = q.replace(/^\+/, '');
    var byCode = /^\d+$/.test(digits);
    ccShown = !q ? COUNTRIES.slice() : COUNTRIES.filter(function (c) {
      if (byCode) return c[1].indexOf(digits) === 0;
      var name = c[2].toLowerCase();
      return name.indexOf(q) === 0 || name.indexOf(' ' + q) !== -1 || c[0].toLowerCase() === q;
    });
    if (byCode) ccShown.sort(function (a, b) { return (a[1] === digits ? 0 : 1) - (b[1] === digits ? 0 : 1); });
    ccList.innerHTML = '';
    if (!ccShown.length) {
      var none = document.createElement('li'); none.className = 'bft-cc__empty'; none.textContent = 'No country found'; ccList.appendChild(none);
    }
    ccShown.forEach(function (c, i) {
      var li = document.createElement('li');
      li.id = 'bftCc-' + c[0];
      li.setAttribute('role', 'option');
      li.setAttribute('aria-selected', c[0] === country ? 'true' : 'false');
      li.appendChild(document.createTextNode(flag(c[0]) + ' ' + c[2]));
      var b = document.createElement('b'); b.textContent = '+' + c[1]; li.appendChild(b);
      li.addEventListener('mousedown', function (e) { e.preventDefault(); chooseCountry(c[0]); });
      li.addEventListener('mousemove', function () { if (ccActive !== i) markActive(i); });
      ccList.appendChild(li);
      // A divider after the most common countries, only on the full list.
      if (!q && i === 11) { var sep = document.createElement('li'); sep.className = 'bft-cc__sep'; sep.setAttribute('aria-hidden', 'true'); ccList.appendChild(sep); }
    });
    var sel = q ? 0 : Math.max(0, ccShown.findIndex(function (c) { return c[0] === country; }));
    markActive(sel);
  }
  function markActive(i) {
    ccActive = i;
    Array.prototype.forEach.call(ccList.querySelectorAll('[role="option"]'), function (li, n) { li.classList.toggle('is-active', n === i); });
    var c = ccShown[i];
    var li = c && $('bftCc-' + c[0]);
    if (li) { ccSearch.setAttribute('aria-activedescendant', li.id); li.scrollIntoView({ block: 'nearest' }); }
    else ccSearch.removeAttribute('aria-activedescendant');
  }
  function openCountries() {
    ccMenu.hidden = false;
    ccBtn.setAttribute('aria-expanded', 'true');
    ccSearch.value = '';
    renderCountries();
    ccSearch.focus();
  }
  function closeCountries(refocus) {
    if (ccMenu.hidden) return;
    ccMenu.hidden = true;
    ccBtn.setAttribute('aria-expanded', 'false');
    if (refocus) ccBtn.focus();
  }
  function chooseCountry(iso) { setCountry(iso); closeCountries(false); $('bftPhone').focus(); }
  ccBtn.addEventListener('click', function () { if (ccMenu.hidden) openCountries(); else closeCountries(true); });
  ccSearch.addEventListener('input', renderCountries);
  ccSearch.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown') { e.preventDefault(); if (ccShown.length) markActive(Math.min(ccShown.length - 1, ccActive + 1)); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); if (ccShown.length) markActive(Math.max(0, ccActive - 1)); }
    else if (e.key === 'Enter') { e.preventDefault(); if (ccShown[ccActive]) chooseCountry(ccShown[ccActive][0]); }
    else if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); closeCountries(true); }
    else if (e.key === 'Tab') closeCountries(false);
  });
  document.addEventListener('mousedown', function (e) { if (!ccMenu.hidden && !ccMenu.parentNode.contains(e.target)) closeCountries(false); });
  (function guessCountry() {
    var region = '';
    try { region = (new Intl.Locale(navigator.language)).maximize().region || ''; } catch (e) { region = (navigator.language.split('-')[1] || ''); }
    var tz = '';
    try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) { /* ignore */ }
    var byZone = { 'Asia/Karachi': 'PK', 'Asia/Kolkata': 'IN', 'Asia/Calcutta': 'IN', 'Asia/Dubai': 'AE', 'Asia/Riyadh': 'SA', 'Africa/Cairo': 'EG', 'Africa/Lagos': 'NG', 'Asia/Dhaka': 'BD', 'Asia/Kathmandu': 'NP', 'Europe/London': 'GB' };
    setCountry(byZone[tz] || region.toUpperCase() || 'US');
  })();
  // Full international number, e.g. "+92 3001234567". A number typed with its own "+" is kept as typed.
  function fullPhone() {
    var raw = $('bftPhone').value.trim();
    if (raw.charAt(0) === '+') return '+' + raw.replace(/\D/g, '');
    return '+' + dialCode() + ' ' + raw.replace(/\D/g, '').replace(/^0+/, '');
  }
  var form = $('bftForm'), done = $('bftDone'), errorEl = $('bftError'), submitBtn = $('bftSubmit');
  var stripe = null, cardNumber = null, ready = null, lastFocus = null, cardErrors = {};
  var amount = plan.fallback, busy = false;

  function money(cents) {
    var n = cents / 100;
    return '$' + (n % 1 ? n.toFixed(2) : n.toLocaleString('en-US'));
  }

  function post(path, body) {
    // text/plain keeps this a "simple" request, so the browser skips the CORS preflight.
    return fetch(API + path, { method: 'POST', headers: { 'Content-Type': 'text/plain' }, body: JSON.stringify(body) })
      .then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (d) {
          if (!r.ok) throw new Error(d.error || 'Checkout is unavailable right now. Please try again shortly.');
          return d;
        });
      });
  }

  // Stripe's script and card fields load in the background once the page is
  // idle, so the popup is ready the moment someone clicks.
  function prepare() {
    if (ready) return ready;
    ready = new Promise(function (resolve, reject) {
      if (window.Stripe) return resolve();
      var s = document.createElement('script');
      s.src = 'https://js.stripe.com/v3/';
      s.onload = resolve;
      s.onerror = function () { reject(new Error('Secure checkout could not load. Please check your connection and try again.')); };
      document.head.appendChild(s);
    }).then(function () {
      stripe = window.Stripe(STRIPE_KEY);
      var elements = stripe.elements({ fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap' }] });
      cardNumber = elements.create('cardNumber', { style: CARD_STYLE, showIcon: true, disableLink: true, placeholder: '1234 1234 1234 1234' });
      [[cardNumber, '#bftCardNumber'], [elements.create('cardExpiry', { style: CARD_STYLE }), '#bftCardExpiry'], [elements.create('cardCvc', { style: CARD_STYLE }), '#bftCardCvc']].forEach(function (p) {
        p[0].mount(p[1]);
        p[0].on('change', function (ev) {
          cardErrors[p[1]] = ev.error ? ev.error.message : '';
          showError(cardErrors['#bftCardNumber'] || cardErrors['#bftCardExpiry'] || cardErrors['#bftCardCvc'] || '');
        });
      });
    });
    ready.catch(function () { ready = null; });
    return ready;
  }

  function showError(text) { errorEl.textContent = text || ''; }
  function renderPrice() {
    $('bftPrice').textContent = money(amount);
    submitBtn.textContent = busy ? 'Processing…' : 'Pay ' + money(amount);
  }
  function setBusy(on) { busy = on; submitBtn.disabled = on; renderPrice(); }

  function track(event, data) {
    try { if (window.fbq) window.fbq('track', event, data); } catch (e) { /* tracking never blocks checkout */ }
  }

  // The intake questions live on the sales page (form #bftIntake). Every named field is sent:
  // checkboxes as true/false, everything else as a trimmed string. The option choice ("plan"
  // radios) is skipped: the product id sent with the payment already says which one was bought.
  function readIntake() {
    var out = {};
    var f = document.getElementById('bftIntake');
    if (!f) return out;
    Array.prototype.forEach.call(f.elements, function (el) {
      if (!el.name || el.name === 'plan') return;
      out[el.name] = el.type === 'checkbox' ? !!el.checked : String(el.value || '').trim();
    });
    return out;
  }

  // Which option the popup is for. Anything unknown falls back to the full plan.
  function choosePlan(key) {
    plan = PLANS[key] || PLANS.plan;
    amount = plan.fallback;
    $('bftTitle').textContent = plan.title;
    $('bftItem').textContent = plan.item;
    $('bftSub').textContent = plan.sub;
    $('bftWas').textContent = plan.was;
  }

  function openDialog(key) {
    choosePlan(key);
    form.hidden = false;
    done.hidden = true;
    showError('');
    renderPrice();
    lastFocus = document.activeElement;
    dlg.hidden = false;
    document.body.classList.add('bft-open');
    $('bftName').focus();
    track('InitiateCheckout', { content_name: plan.content, currency: 'USD', value: amount / 100 });
    var asked = plan;
    post('/quote', { courseId: plan.product }).then(function (q) {
      if (q && q.amount > 0 && !busy && plan === asked) { amount = q.amount; renderPrice(); }
    }).catch(function () { /* keep the fallback price; the server prices the real charge */ });
    prepare().catch(function (err) { showError(err.message + ' You can also message us on WhatsApp at +1 919 201 5700.'); });
  }

  function closeDialog() {
    closeCountries(false);
    dlg.hidden = true;
    document.body.classList.remove('bft-open');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  function validate() {
    var name = $('bftName'), email = $('bftEmail'), phone = $('bftPhone');
    var checks = [
      [name, name.value.trim().length >= 2, 'Please enter your full name.'],
      [email, /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()), 'Please enter a valid email address.'],
      [phone, phone.value.replace(/\D/g, '').replace(/^0+/, '').length >= 6, 'Please enter your WhatsApp number.']
    ];
    for (var i = 0; i < checks.length; i++) {
      checks[i][0].setAttribute('aria-invalid', checks[i][1] ? 'false' : 'true');
      if (!checks[i][1]) { checks[i][0].focus(); return checks[i][2]; }
    }
    return '';
  }

  function finish(intentId, paidCents) {
    var email = $('bftEmail').value.trim();
    form.hidden = true;
    done.hidden = false;
    $('bftDoneText').textContent = 'Payment received. A member of our team will contact you on WhatsApp within 24 hours ' + plan.done + ' Your receipt is on its way to ' + email + '.';
    track('Purchase', { content_name: plan.content, currency: 'USD', value: paidCents / 100 });
    // Fire and forget: Mastery records the sale; the text above does not depend on the answer.
    post('/confirm', { paymentIntentId: intentId }).catch(function () { /* ignore */ });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (busy) return;
    showError('');
    var problem = validate();
    if (problem) return showError(problem);
    setBusy(true);
    var billing = { name: $('bftName').value.trim(), email: $('bftEmail').value.trim(), phone: fullPhone() };
    var paid = 0;
    prepare()
      .then(function () {
        return post('/intent', { courseId: plan.product, promo: '', name: billing.name, email: billing.email, phone: billing.phone, intake: readIntake() });
      })
      .then(function (d) {
        if (d.error) throw new Error(d.error);
        paid = d.amount;
        return stripe.confirmCardPayment(d.clientSecret, { payment_method: { card: cardNumber, billing_details: billing } });
      })
      .then(function (res) {
        if (res.error) throw res.error;
        var pi = res.paymentIntent;
        if (pi && (pi.status === 'succeeded' || pi.status === 'processing')) { setBusy(false); finish(pi.id, paid); }
        else throw new Error('The payment was not completed. Please try again.');
      })
      .catch(function (err) { showError((err && err.message) || 'Something went wrong. Please try again.'); setBusy(false); });
  });

  dlg.querySelectorAll('[data-bft-close]').forEach(function (el) { el.addEventListener('click', function () { if (!busy) closeDialog(); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !dlg.hidden && !busy && ccMenu.hidden) closeDialog(); });

  window.bftPay = { open: openDialog };

  // Stripe loads when the page is idle, so the popup is ready the moment someone clicks.
  if ('requestIdleCallback' in window) window.requestIdleCallback(function () { prepare().catch(function () {}); }, { timeout: 2500 });
  else setTimeout(function () { prepare().catch(function () {}); }, 1200);
})();
