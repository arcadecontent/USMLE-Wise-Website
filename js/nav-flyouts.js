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

  function follow() {
    if (last && (last.matches(':hover') || last.matches(':focus-within'))) place(last);
  }
  window.addEventListener('scroll', follow, true);   /* page scroll and the menu's own scroll */
  window.addEventListener('resize', follow);
}());
