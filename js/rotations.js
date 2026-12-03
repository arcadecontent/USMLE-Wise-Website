/* ============================================================
   USMLE Wise — Match Service page behavior
   Nav state, accordion, scroll-reveal, anchor offset.
   ============================================================ */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {

    /* ---- Lucide icons ---- */
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }

    /* ---- 1. Nav stuck state ---- */
    var nav = document.getElementById('mspNav');
    if (nav) {
      var onScroll = function () {
        nav.classList.toggle('is-stuck', window.scrollY > 12);
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ---- 2. Accordion (single-open) ---- */
    document.querySelectorAll('.accordion__item').forEach(function (item) {
      var head = item.querySelector('.accordion__head');
      if (!head) return;
      // Bind once per item. Some pages load two of these page scripts (the
      // homepage loads landing.js and match.js), and a second copy of this
      // handler would re-run the toggle on the same click and undo the first,
      // leaving the accordion unable to open.
      if (item.dataset.accordionBound) return;
      item.dataset.accordionBound = '1';

      head.addEventListener('click', function () {
        var parent = item.parentElement;
        var isOpen = item.classList.contains('is-open');
        parent.querySelectorAll('.accordion__item').forEach(function (o) {
          o.classList.remove('is-open');
        });
        if (!isOpen) item.classList.add('is-open');
      });
    });
    var firstItem = document.querySelector('.msp-faq .accordion__item');
    if (firstItem) firstItem.classList.add('is-open');

    /* ---- 3. Scroll reveal with stagger ---- */
    var reveals = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduce || !('IntersectionObserver' in window)) {
      reveals.forEach(function (el) { el.classList.add('is-in'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var siblings = Array.prototype.slice.call(
            el.parentElement.querySelectorAll(':scope > .reveal')
          );
          var idx = Math.max(0, siblings.indexOf(el));
          el.style.transitionDelay = Math.min(idx, 5) * 90 + 'ms';
          el.classList.add('is-in');
          io.unobserve(el);
        });
      }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });
      reveals.forEach(function (el) { io.observe(el); });
    }

    /* ---- 4. YouTube thumbnail fallback ---- */
    function fixThumb(img) {
      if (img.src.indexOf('maxresdefault') !== -1) {
        img.src = img.src.replace('maxresdefault', 'hqdefault');
      }
    }
    document.querySelectorAll('.msp-video-trigger__thumb').forEach(function (img) {
      img.addEventListener('error', function () { fixThumb(img); });
      if (img.complete && img.naturalWidth === 0) fixThumb(img);
    });

    /* ---- 5. Testimonial carousel ---- */
    var slides = Array.prototype.slice.call(document.querySelectorAll('.msp-slide'));
    var countEl = document.getElementById('slideCount');
    var current = 0;

    function goToSlide(n) {
      slides[current].classList.remove('is-active');
      slides[current].setAttribute('aria-hidden', 'true');
      current = (n + slides.length) % slides.length;
      slides[current].classList.add('is-active');
      slides[current].removeAttribute('aria-hidden');
      if (countEl) countEl.textContent = (current + 1) + ' / ' + slides.length;
    }

    var prevBtn = document.getElementById('prevSlide');
    var nextBtn = document.getElementById('nextSlide');
    if (prevBtn) prevBtn.addEventListener('click', function () { goToSlide(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goToSlide(current + 1); });

    /* ---- 6. Video lightbox ---- */
    var lightbox = document.getElementById('mspLightbox');
    var lbIframe = document.getElementById('mspLightboxIframe');
    if (lightbox && lbIframe) {
      function openLightbox(ytid) {
        lbIframe.referrerPolicy = 'strict-origin-when-cross-origin';
        lbIframe.src = 'https://www.youtube.com/embed/' + ytid + '?autoplay=1&rel=0';
        lightbox.removeAttribute('hidden');
        lightbox.focus();
      }
      function closeLightbox() {
        lbIframe.src = '';
        lightbox.setAttribute('hidden', '');
      }
      document.querySelectorAll('.msp-video-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
          openLightbox(btn.dataset.ytid);
        });
      });
      lightbox.querySelector('.msp-lightbox__close').addEventListener('click', closeLightbox);
      lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !lightbox.hasAttribute('hidden')) closeLightbox();
      });
    }

    /* ---- 7. Sidebar filters ---- */
    (function () {
      var activeFilters = { specialty: [], state: [], setting: [] };
      var searchQuery = '';

      var cards = Array.prototype.slice.call(document.querySelectorAll('.rot-pg-card'));
      var emptyEl     = document.getElementById('rotEmpty');
      var resetBtn    = document.getElementById('rotReset');
      var resetInline = document.getElementById('rotResetInline');
      var countEl     = document.getElementById('rotFilterCount');
      var toggleBtn   = document.getElementById('rotFilterToggle');
      var sidebar     = document.getElementById('rotSidebar');
      var sliderMin   = document.getElementById('priceSliderMin');
      var sliderMax   = document.getElementById('priceSliderMax');
      var fillEl      = document.getElementById('priceFill');
      var labelMin    = document.getElementById('priceMinLabel');
      var labelMax    = document.getElementById('priceMaxLabel');
      var searchInput = document.getElementById('rotSearchInput');
      var searchClear = document.getElementById('rotSearchClear');
      var gridEl      = document.getElementById('rotGrid');
      var moreWrap    = document.getElementById('rotMoreWrap');
      var moreBtn     = document.getElementById('rotMore');
      var showingEl   = document.getElementById('rotShowing');
      if (!cards.length) return;

      /* Pagination: only the first PAGE_SIZE matching cards are shown; "Show
         more" reveals another PAGE_SIZE. Filters decide which cards MATCH
         (.is-hidden); paging decides how many matches are SHOWN (.is-paged). */
      var PAGE_SIZE = (gridEl && parseInt(gridEl.getAttribute('data-page-size'), 10)) || Infinity;
      var shown = PAGE_SIZE;
      var matches = cards.slice();

      /* ZIP-code distance. The CRM feed has no street addresses, so each card
         carries its CITY's coordinates (data-lat/data-lng, from the server) and
         distance is straight-line from the typed ZIP's centre to that city.
         The ZIP is looked up in a file hosted on this site, so it is never sent
         to a third party. Cards with no coordinates have no distance: they sort
         last for "any distance" and drop out once a radius is chosen. */
      var zipInput  = document.getElementById('rotZip');
      var radiusSel = document.getElementById('rotRadius');
      var zipMsg    = document.getElementById('rotZipMsg');
      var ZIP_URL   = '/assets/geo/us-zip-centroids.json';
      var originalOrder = cards.slice();
      originalOrder.forEach(function (card, i) { card._i = i; });
      var userLoc = null;     /* { lat, lng } once a valid ZIP is entered */
      var radius = 0;         /* miles; 0 = any distance */
      var orderDirty = false; /* grid order must be rebuilt on next applyFilters */
      var zipTablePromise = null;

      function loadZipTable() {
        if (!zipTablePromise) {
          zipTablePromise = fetch(ZIP_URL, { credentials: 'same-origin' })
            .then(function (res) { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
            .catch(function (err) { zipTablePromise = null; throw err; });
        }
        return zipTablePromise;
      }

      function haversineMiles(lat1, lng1, lat2, lng2) {
        var rad = Math.PI / 180;
        var dLat = (lat2 - lat1) * rad, dLng = (lng2 - lng1) * rad;
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return 2 * 3958.8 * Math.asin(Math.sqrt(a));
      }

      function setDist(card, m) {
        card._miles = m;
        var loc = card.querySelector('.rot-pg-card__loc');
        if (!loc) return;
        var el = loc.querySelector('.rot-pg-card__dist');
        if (m == null) { if (el) el.parentNode.removeChild(el); return; }
        if (!el) {
          el = document.createElement('span');
          el.className = 'rot-pg-card__dist';
          loc.appendChild(el);
        }
        el.textContent = '· ' + (m < 1 ? '<1' : Math.round(m)) + ' mi';
      }

      function setZipMsg(text, isError) {
        if (!zipMsg) return;
        zipMsg.textContent = text || '';
        zipMsg.classList.toggle('is-error', !!isError);
      }

      /* Drop the location state without re-filtering (callers re-filter). */
      function resetLoc() {
        if (userLoc) {
          cards.forEach(function (card) { setDist(card, null); });
          orderDirty = true;
        }
        userLoc = null;
        radius = 0;
        if (radiusSel) { radiusSel.value = '0'; radiusSel.disabled = true; }
      }

      function byDistance(a, b) {
        var ma = a._miles, mb = b._miles;
        if (ma == null && mb == null) return a._i - b._i;
        if (ma == null) return 1;
        if (mb == null) return -1;
        return (ma - mb) || (a._i - b._i);
      }

      /* Slider range is set by the server from the rotations on the page. */
      var PRICE_MIN = sliderMin ? parseInt(sliderMin.min, 10) : 1000;
      var PRICE_MAX = sliderMax ? parseInt(sliderMax.max, 10) : 5000;
      var priceMin = PRICE_MIN, priceMax = PRICE_MAX;

      var scrim = document.createElement('div');
      scrim.className = 'rot-sidebar-scrim';
      document.body.appendChild(scrim);

      function parseCardPrice(card) {
        var el = card.querySelector('.rot-pg-card__price');
        if (!el) return NaN;
        return parseInt(el.textContent.replace(/[^0-9]/g, ''), 10);
      }

      function updateSliderUI() {
        if (!sliderMin || !sliderMax || !fillEl) return;
        var leftPct  = (priceMin - PRICE_MIN) / (PRICE_MAX - PRICE_MIN) * 100;
        var rightPct = (priceMax - PRICE_MIN) / (PRICE_MAX - PRICE_MIN) * 100;
        fillEl.style.left  = leftPct + '%';
        fillEl.style.right = (100 - rightPct) + '%';
        if (labelMin) labelMin.textContent = '$' + priceMin.toLocaleString();
        if (labelMax) labelMax.textContent = priceMax >= PRICE_MAX ? '$' + PRICE_MAX.toLocaleString() + '+' : '$' + priceMax.toLocaleString();
      }

      function getTotalActive() {
        var n = Object.keys(activeFilters).reduce(function (acc, k) { return acc + activeFilters[k].length; }, 0);
        if (priceMin > PRICE_MIN || priceMax < PRICE_MAX) n++;
        if (userLoc) n++;
        return n;
      }

      function paginate() {
        if (!isFinite(PAGE_SIZE)) return; /* page opted out: every match shows */
        matches.forEach(function (card, i) { card.classList.toggle('is-paged', i >= shown); });
        var total = matches.length;
        if (showingEl) showingEl.textContent = total > 0 ? 'Showing ' + Math.min(shown, total) + ' of ' + total : '';
        if (moreWrap)  moreWrap.hidden = total <= shown;
      }

      function applyFilters() {
        /* Re-order the grid when the ZIP changed: nearest first, or back to the
           feed's original order once the ZIP is cleared. */
        if (orderDirty) {
          var ordered = userLoc ? cards.slice().sort(byDistance) : originalOrder.slice();
          if (gridEl) ordered.forEach(function (card) { gridEl.appendChild(card); });
          cards = ordered;
          orderDirty = false;
        }
        var visible = 0;
        matches = [];
        cards.forEach(function (card) {
          var show = Object.keys(activeFilters).every(function (key) {
            var sel = activeFilters[key];
            return sel.length === 0 || sel.indexOf(card.getAttribute('data-' + key)) !== -1;
          });
          if (show) {
            var p = parseCardPrice(card);
            if (!isNaN(p)) show = p >= priceMin && p <= priceMax;
          }
          if (show && searchQuery) {
            var haystack = card.getAttribute('data-search') || '';
            show = haystack.indexOf(searchQuery) !== -1;
          }
          if (show && userLoc && radius > 0) {
            show = card._miles != null && card._miles <= radius;
          }
          card.classList.toggle('is-hidden', !show);
          if (show) { visible++; matches.push(card); }
          else      { card.classList.remove('is-paged'); }
        });
        /* A new filter/search/reset starts again from the first page. */
        shown = PAGE_SIZE;
        paginate();
        if (emptyEl) emptyEl.hidden = visible > 0;
        var total = getTotalActive();
        if (resetBtn) resetBtn.classList.toggle('is-visible', total > 0);
        if (countEl)  { countEl.textContent = total > 0 ? total : ''; countEl.hidden = total === 0; }
      }

      function resetAll() {
        Object.keys(activeFilters).forEach(function (k) { activeFilters[k] = []; });
        document.querySelectorAll('.rot-sidebar__opt').forEach(function (o) { o.classList.remove('is-active'); });
        priceMin = PRICE_MIN; priceMax = PRICE_MAX;
        if (sliderMin) sliderMin.value = PRICE_MIN;
        if (sliderMax) sliderMax.value = PRICE_MAX;
        searchQuery = '';
        if (searchInput) searchInput.value = '';
        if (searchClear) searchClear.hidden = true;
        resetLoc();
        if (zipInput) zipInput.value = '';
        setZipMsg('');
        updateSliderUI();
        applyFilters();
      }

      function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('is-open');
        scrim.classList.remove('is-visible');
        if (toggleBtn) { toggleBtn.setAttribute('aria-expanded', 'false'); toggleBtn.classList.remove('is-active'); }
      }

      /* Option buttons (specialty, state, setting) */
      document.querySelectorAll('.rot-sidebar__opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
          var group = opt.getAttribute('data-filter');
          var value = opt.getAttribute('data-value');
          var arr = activeFilters[group];
          if (!arr) return;
          var idx = arr.indexOf(value);
          if (idx === -1) { arr.push(value); opt.classList.add('is-active'); }
          else            { arr.splice(idx, 1); opt.classList.remove('is-active'); }
          applyFilters();
        });
      });

      /* Price sliders */
      if (sliderMin) {
        sliderMin.addEventListener('input', function () {
          var val = parseInt(sliderMin.value, 10);
          if (val >= priceMax) { val = priceMax - 50; sliderMin.value = val; }
          priceMin = val;
          updateSliderUI();
          applyFilters();
        });
      }
      if (sliderMax) {
        sliderMax.addEventListener('input', function () {
          var val = parseInt(sliderMax.value, 10);
          if (val <= priceMin) { val = priceMin + 50; sliderMax.value = val; }
          priceMax = val;
          updateSliderUI();
          applyFilters();
        });
      }
      updateSliderUI();

      /* Reset buttons */
      if (resetBtn)    resetBtn.addEventListener('click', resetAll);
      if (resetInline) resetInline.addEventListener('click', resetAll);

      /* ZIP code: 5 digits -> look it up -> sort nearest first. Fewer digits, or
         an unknown ZIP, clears the location filter. */
      if (zipInput) {
        /* Start downloading the ZIP table as soon as the field is touched. */
        zipInput.addEventListener('focus', function () { loadZipTable().catch(function () {}); }, { once: true });
        zipInput.addEventListener('input', function () {
          var v = zipInput.value.replace(/\D/g, '').slice(0, 5);
          zipInput.value = v;
          if (v.length < 5) {
            var had = !!userLoc;
            resetLoc();
            setZipMsg('');
            if (had) applyFilters();
            return;
          }
          setZipMsg('Looking up ZIP code…');
          loadZipTable().then(function (table) {
            if (zipInput.value !== v) return; /* they kept typing */
            var p = table[v];
            if (!p) {
              resetLoc();
              setZipMsg('We couldn’t find that ZIP code.', true);
              applyFilters();
              return;
            }
            userLoc = { lat: p[0], lng: p[1] };
            cards.forEach(function (card) {
              var lat = parseFloat(card.getAttribute('data-lat'));
              var lng = parseFloat(card.getAttribute('data-lng'));
              setDist(card, (isNaN(lat) || isNaN(lng)) ? null : haversineMiles(userLoc.lat, userLoc.lng, lat, lng));
            });
            orderDirty = true;
            if (radiusSel) radiusSel.disabled = false;
            setZipMsg('Nearest first. Distances are straight-line to each placement’s city.');
            applyFilters();
          }).catch(function () {
            if (zipInput.value !== v) return;
            resetLoc();
            setZipMsg('ZIP lookup is unavailable right now. You can still filter by state.', true);
            applyFilters();
          });
        });
      }
      if (radiusSel) {
        radiusSel.addEventListener('change', function () {
          radius = parseInt(radiusSel.value, 10) || 0;
          applyFilters();
        });
      }

      /* Show more: reveal the next page, then move focus to its first card so
         keyboard and screen-reader users land on the new content. */
      if (moreBtn) {
        moreBtn.addEventListener('click', function () {
          var firstNew = shown;
          shown += PAGE_SIZE;
          paginate();
          /* Fade the new batch in now. They were display:none, so the scroll-
             reveal observer has nothing to fire on until laid out; flushing
             layout first lets the opacity transition run from 0. */
          var batch = matches.slice(firstNew, shown);
          if (gridEl) void gridEl.offsetHeight;
          batch.forEach(function (card) { card.classList.add('is-in'); });
          var target = batch[0] && batch[0].querySelector('a');
          if (target) target.focus();
        });
      }

      /* Apply the initial page limit (all cards are in the HTML until now). */
      applyFilters();

      /* Search input */
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          searchQuery = searchInput.value.trim().toLowerCase();
          if (searchClear) searchClear.hidden = searchQuery.length === 0;
          applyFilters();
        });
      }
      if (searchClear) {
        searchClear.addEventListener('click', function () {
          searchQuery = '';
          if (searchInput) { searchInput.value = ''; searchInput.focus(); }
          searchClear.hidden = true;
          applyFilters();
        });
      }

      /* Accordion: group collapse/expand */
      document.querySelectorAll('.rot-sidebar__gh').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var group = btn.parentElement;
          var open = group.classList.toggle('is-open');
          btn.setAttribute('aria-expanded', open);
        });
      });

      /* Mobile: drawer open/close */
      if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
          var opening = !sidebar.classList.contains('is-open');
          sidebar.classList.toggle('is-open', opening);
          scrim.classList.toggle('is-visible', opening);
          toggleBtn.setAttribute('aria-expanded', opening);
          toggleBtn.classList.toggle('is-active', opening);
        });
        scrim.addEventListener('click', closeSidebar);
      }
    }());

    /* ---- 8. Anchor scroll with sticky-nav offset ---- */
    var navH = 72;
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href.length < 2) return;
        var target = document.querySelector(href);
        if (!target) return;
        e.preventDefault();
        var y = target.getBoundingClientRect().top + window.scrollY - navH + 1;
        window.scrollTo({
          top: Math.max(0, y),
          behavior: reduce ? 'auto' : 'smooth'
        });
        history.replaceState(null, '', href);
      });
    });

  });
})();

/* ---- Count-up animation ---- */
(function () {
  var counters = Array.prototype.slice.call(document.querySelectorAll('[data-count]'));
  if (!counters.length) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  function easeOutQuart(t) { return 1 - Math.pow(1 - t, 4); }

  function runCounter(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var suffix = el.getAttribute('data-suffix') || '';
    var comma  = el.hasAttribute('data-comma');
    var dec    = el.hasAttribute('data-decimal') ? parseInt(el.getAttribute('data-decimal'), 10) : 0;
    var start  = null;

    function fmt(n) {
      if (dec > 0) return n.toFixed(dec);
      return comma ? Math.round(n).toLocaleString() : String(Math.round(n));
    }

    function tick(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / 1800, 1);
      el.textContent = fmt(easeOutQuart(p) * target) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting || e.target.hasAttribute('data-counted')) return;
      e.target.setAttribute('data-counted', '');
      runCounter(e.target);
      io.unobserve(e.target);
    });
  }, { threshold: 0.5 });

  counters.forEach(function (el) { io.observe(el); });
}());
