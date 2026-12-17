/* ============================================================
   USMLE Wise — header menus: put each nested list (Interactive Labs,
   Physiology Tools, Research Courses, Match Courses) beside its row.

   The CSS shows and hides these lists on hover and keyboard focus. This file
   only decides WHERE they go, because they are position: fixed (a scrolling
   menu would clip anything that stuck out of it, a fixed box is not clipped).

   - Opens to the right of the menu, level with its row, tucked 8px under the
     menu's edge so the pointer never crosses a gap.
   - Opens to the left instead if there is no room on the right.
   - Slides up as far as needed to stay on screen on a short window.
   - Follows its row if the menu or the page scrolls.
   ============================================================ */
(function () {
  'use strict';

  var ITEM = '.msp-nav__dd-item--has-sub';
  var TUCK = 8;      /* px the list overlaps the menu edge */
  var EDGE = 8;      /* px kept clear of the window edge */
  var last = null;   /* the row whose list was placed most recently */

  function place(item) {
    var sub = item.querySelector(':scope > .msp-nav__dd-sub');
    var trig = item.querySelector(':scope > .msp-nav__dd-sub-trigger');
    var menu = item.closest('.msp-nav__dropdown');
    if (!sub || !trig || !menu) return;

    var vw = document.documentElement.clientWidth;
    var vh = window.innerHeight;
    var m = menu.getBoundingClientRect();
    var t = trig.getBoundingClientRect();
    var w = sub.offsetWidth;
    var h = sub.offsetHeight;

    var x = m.right - TUCK;
    if (x + w > vw - EDGE) x = m.left + TUCK - w;          /* no room: open leftwards */
    x = Math.max(EDGE, x);
    var y = t.top - 7;                                      /* first item level with the row */
    y = Math.max(EDGE, Math.min(y, vh - h - EDGE));

    /* A fixed box is measured from the window, unless something above it has a
       blur or transform (the header does once you scroll). Find where its
       (0, 0) really is and offset from there. */
    sub.style.left = '0px';
    sub.style.top = '0px';
    var o = sub.getBoundingClientRect();
    sub.style.left = (x - o.left) + 'px';
    sub.style.top = (y - o.top) + 'px';
    last = item;
  }

  /* Pointer: place the list as the pointer enters the row (or its list). */
  document.addEventListener('mouseover', function (e) {
    var item = e.target.closest && e.target.closest(ITEM);
    if (!item || !item.closest('.msp-nav')) return;
    if (e.relatedTarget && item.contains(e.relatedTarget)) return;   /* moving inside it */
    place(item);
  });

  /* Keyboard: the menu may still be fading in, so place again once it has settled. */
  document.addEventListener('focusin', function (e) {
    var item = e.target.closest && e.target.closest(ITEM);
    if (!item || !item.closest('.msp-nav')) return;
    place(item);
    window.setTimeout(function () { if (item.matches(':focus-within')) place(item); }, 200);
  });

  /* Current page: mark the menu link that points at this page (aria-current, tinted by
     the CSS) and give its top-level item an underline (.is-current). Done here so the
     ~40 links in nav.php stay plain. Paths are compared without a trailing slash. */
  function norm(p) { return (p || '/').replace(/\/+$/, '').toLowerCase() || '/'; }
  var here = norm(window.location.pathname);
  document.querySelectorAll('.msp-nav__item--has-dd').forEach(function (item) {
    var current = false;
    item.querySelectorAll('.msp-nav__dd-link').forEach(function (a) {
      if (a.origin === window.location.origin && norm(a.pathname) === here) {
        a.setAttribute('aria-current', 'page');
        current = true;
      }
    });
    var top = item.querySelector(':scope > a');
    if (top && top.origin === window.location.origin && norm(top.pathname) === here) current = true;
    if (current) item.classList.add('is-current');
  });

  /* Megamenu (Research): a wide panel, centred on the page rather than hung from its
     link (which would run off the right edge). It is absolutely positioned inside its
     item, so shift it by the item's distance from where the centred panel should start.
     Nothing is selected when it opens. */
  var MEGA = '.msp-nav__dropdown--mega';
  function placeMega(item) {
    var dd = item.querySelector(':scope > ' + MEGA);
    if (!dd || window.innerWidth < 1200) return;
    var vw = document.documentElement.clientWidth;
    var w = dd.offsetWidth;
    var x = Math.max(EDGE, Math.min((vw - w) / 2, vw - w - EDGE));
    dd.style.left = '0px';
    dd.style.left = (x - dd.getBoundingClientRect().left) + 'px';
  }
  document.addEventListener('mouseover', function (e) {
    var item = e.target.closest && e.target.closest('.msp-nav__item');
    if (item && item.querySelector(':scope > ' + MEGA)) placeMega(item);
  });
  document.addEventListener('focusin', function (e) {
    var item = e.target.closest && e.target.closest('.msp-nav__item');
    if (item && item.querySelector(':scope > ' + MEGA)) placeMega(item);
  });
  window.addEventListener('resize', function () {
    document.querySelectorAll('.msp-nav__item').forEach(function (item) {
      if (item.querySelector(':scope > ' + MEGA)) placeMega(item);
    });
  });
  /* Right-hand description: it follows whatever was hovered / focused last. Detail 0 in a
     pane is the category's own; detail N+1 belongs to the Nth page link (matched by
     position). So pointing at the category card shows the category, pointing at a page
     shows that page, and it stays there while the pointer moves over to read it. The
     overview (default, and for the "view all" card) is handled by CSS alone. */
  function showDetail(pane, idx) {
    pane.querySelectorAll('.msp-mega__detail').forEach(function (d, i) {
      d.classList.toggle('is-active', i === idx);
    });
  }
  function onPageLink(e) {
    var link = e.target.closest && e.target.closest('.msp-mega__pages .msp-nav__dd-link');
    if (!link) return;
    var pane = link.closest('.msp-mega__pane');
    var links = pane.querySelectorAll('.msp-mega__pages .msp-nav__dd-link');
    showDetail(pane, Array.prototype.indexOf.call(links, link) + 1);
  }
  function onTrigger(e) {
    var trig = e.target.closest && e.target.closest('.msp-mega__trigger');
    if (!trig) return;
    var pane = trig.parentNode.querySelector('.msp-mega__pane');
    if (pane) showDetail(pane, 0);
  }
  document.addEventListener('mouseover', function (e) { onPageLink(e); onTrigger(e); });
  document.addEventListener('focusin', function (e) { onPageLink(e); onTrigger(e); });
  /* Megamenu selection is sticky. The category you touched last stays selected (blue, its
     pages shown) while the pointer crosses the gap between its card and its pages, and
     until you touch another category, the "view all" card, or leave the menu. (Plain CSS
     :hover would drop the selection in that gap.) */
  function setActiveCat(mega, cat) {
    mega.classList.toggle('has-active', !!cat);
    mega.querySelectorAll(':scope > .msp-mega__cat').forEach(function (c) {
      c.classList.toggle('is-active', c === cat);
    });
  }
  document.querySelectorAll('.msp-mega').forEach(function (m) { m.classList.add('is-js'); });
  function touched(e) {
    var t = e.target;
    if (!t.closest) return;
    var cat = t.closest('.msp-mega__cat');
    if (cat) { setActiveCat(cat.parentNode, cat); return; }
    var all = t.closest('.msp-nav__dropdown--mega > .msp-nav__dd-link--all');
    if (all) {
      var mega = all.parentNode.querySelector(':scope > .msp-mega');
      if (mega) setActiveCat(mega, null);
    }
  }
  document.addEventListener('mouseover', touched);
  document.addEventListener('focusin', touched);
  /* A click on a category card would leave it focused, which keeps the whole menu open
     (:focus-within) after the pointer leaves. Cards do nothing on click, so skip the focus;
     keyboard users still reach them with Tab. */
  document.addEventListener('mousedown', function (e) {
    if (e.target.closest && e.target.closest('.msp-mega__trigger')) e.preventDefault();
  });
  document.querySelectorAll('.msp-nav__item').forEach(function (item) {
    var mega = item.querySelector('.msp-mega');
    if (!mega) return;
    item.addEventListener('mouseleave', function () {
      /* After the fade-out, so the panel does not flip to the overview while closing. */
      window.setTimeout(function () {
        if (!item.matches(':hover') && !item.matches(':focus-within')) setActiveCat(mega, null);
      }, 300);
    });
  });

  function follow() {
    if (last && (last.matches(':hover') || last.matches(':focus-within'))) place(last);
  }
  window.addEventListener('scroll', follow, true);   /* page scroll and the menu's own scroll */
  window.addEventListener('resize', follow);
}());
