/* ============================================================
   Student results wall (partials/testimonial-wall.php)
   1. Lays the screenshots out in staggered columns.
   2. "Show more" adds the next batch in place, without moving the ones already showing.
   3. Click or tap a screenshot to open it in full; Esc, the X, or a click outside closes it.
   ============================================================ */
(function () {
  'use strict';

  var GAP = 16; // matches --space-4 in the stylesheet

  /* ---------- 1 + 2. Staggered columns and Show more ---------- */
  function initWall(wall) {
    var grid = wall.querySelector('.msp-twall__grid');
    var firstCol = grid && grid.querySelector('.msp-twall__col');
    if (!grid || !firstCol) return;
    var tpl = wall.querySelector('template.msp-twall__rest');
    var btn = wall.querySelector('[data-twall-more]');
    var status = wall.querySelector('.msp-twall__status');
    var initialDesktop = parseInt(wall.getAttribute('data-initial'), 10) || 9;
    var initialPhone = parseInt(wall.getAttribute('data-initial-phone'), 10) || 6;

    // Every screenshot, in order: the ones in the page, then the ones waiting in the template.
    var items = [].slice.call(firstCol.children);
    if (tpl) {
      [].slice.call(tpl.content.children).forEach(function (n) { items.push(document.importNode(n, true)); });
    }
    items.forEach(function (li) { li.removeAttribute('data-more'); });
    var total = items.length;

    var mqPhone = window.matchMedia('(max-width: 720px)');
    var mqTablet = window.matchMedia('(max-width: 960px)');
    var cols = 0;
    var colEls = [];
    var heights = [];
    var shown = Math.min(total, mqPhone.matches ? initialPhone : initialDesktop);

    function batch() { return mqPhone.matches ? initialPhone : initialDesktop; }

    // How tall a screenshot will be in the grid, known before its image loads.
    function estimate(li, colW) {
      var img = li.querySelector('img');
      var w = parseInt(img.getAttribute('width'), 10) || 1;
      var h = parseInt(img.getAttribute('height'), 10) || 1;
      var out = colW * h / w;
      if (li.classList.contains('is-cropped')) out = Math.min(out, mqPhone.matches ? 320 : 430);
      return out + GAP;
    }

    // Put a screenshot at the bottom of the shortest column.
    function place(li) {
      var colW = (grid.clientWidth - GAP * (cols - 1)) / cols;
      var k = 0;
      for (var c = 1; c < cols; c++) {
        if (heights[c] < heights[k] - 0.5) k = c;
      }
      colEls[k].appendChild(li);
      heights[k] += estimate(li, colW);
    }

    function build() {
      cols = mqTablet.matches ? 2 : 3;
      grid.classList.add('is-masonry');
      grid.textContent = '';
      colEls = [];
      heights = [];
      for (var c = 0; c < cols; c++) {
        var ul = document.createElement('ul');
        ul.className = 'msp-twall__col';
        ul.setAttribute('role', 'list');
        grid.appendChild(ul);
        colEls.push(ul);
        heights.push(0);
      }
      for (var i = 0; i < shown; i++) place(items[i]);
    }

    function showMore() {
      var from = shown;
      shown = Math.min(total, shown + batch());
      for (var i = from; i < shown; i++) {
        items[i].classList.add('is-new');
        place(items[i]);
      }
      if (btn) btn.hidden = shown >= total;
      if (status) status.textContent = 'Showing ' + shown + ' of ' + total + ' student messages.';
      var first = items[from] && items[from].querySelector('.msp-twall__btn');
      if (first) first.focus();
    }

    build();
    if (btn) {
      btn.hidden = shown >= total;
      btn.addEventListener('click', showMore);
    }
    // Changing between phone, tablet and desktop widths changes the column count: lay out again.
    [mqPhone, mqTablet].forEach(function (mq) {
      if (mq.addEventListener) mq.addEventListener('change', build);
      else if (mq.addListener) mq.addListener(build);
    });
  }

  function init() {
    [].forEach.call(document.querySelectorAll('.msp-twall'), initWall);
  }
  if (document.readyState !== 'loading') init();
  else document.addEventListener('DOMContentLoaded', init);

  /* ---------- 3. Full-size viewer ---------- */
  var lb, img, closeBtn, lastTrigger;

  function open(trigger) {
    lb = lb || document.getElementById('mspTwallLb');
    if (!lb) return;
    img = img || lb.querySelector('.msp-twall-lb__img');
    closeBtn = closeBtn || lb.querySelector('.msp-twall-lb__close');
    lastTrigger = trigger;
    img.src = trigger.getAttribute('data-twall-src');
    img.alt = trigger.getAttribute('data-twall-alt') || '';
    lb.hidden = false;
    document.body.style.overflow = 'hidden';
    lb.querySelector('.msp-twall-lb__scroll').scrollTop = 0;
    closeBtn.focus();
  }

  function close() {
    if (!lb || lb.hidden) return;
    lb.hidden = true;
    img.removeAttribute('src');
    document.body.style.overflow = '';
    if (lastTrigger) lastTrigger.focus();
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest && e.target.closest('.msp-twall__btn');
    if (trigger) {
      open(trigger);
      return;
    }
    if (lb && !lb.hidden) {
      // The X, or the dark area around the picture, closes it. A click on the picture itself does not.
      if (e.target.closest('.msp-twall-lb__close') || !e.target.closest('.msp-twall-lb__img')) close();
    }
  });

  document.addEventListener('keydown', function (e) {
    if (!lb || lb.hidden) return;
    if (e.key === 'Escape') {
      close();
    } else if (e.key === 'Tab') {
      // Only one control in the viewer, so keep focus on it.
      e.preventDefault();
      closeBtn.focus();
    }
  });
})();
