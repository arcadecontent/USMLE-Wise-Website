/* ============================================================
   USMLE Wise, Qbank page: Monthly / Yearly pricing switch
   The switch is two native radios. This copies the chosen value onto
   data-billing on .pg-plans, and the page CSS shows the matching
   price and billing line on each card.
   ============================================================ */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    var plans = document.querySelector('[data-plans]');
    if (!plans) return;

    var radios = plans.querySelectorAll('input[name="pg-billing"]');
    if (!radios.length) return;

    function apply(value) {
      plans.setAttribute('data-billing', value);
    }

    Array.prototype.forEach.call(radios, function (radio) {
      radio.addEventListener('change', function () {
        if (!radio.checked) return;
        // The swap animation only runs after the first real change, so
        // the page doesn't animate prices on load.
        plans.classList.add('is-switched');
        apply(radio.value);
      });
    });

    // Some browsers restore a previously checked radio on reload or back;
    // make the cards match whatever is checked now.
    var checked = plans.querySelector('input[name="pg-billing"]:checked');
    if (checked) apply(checked.value);
  });
})();
