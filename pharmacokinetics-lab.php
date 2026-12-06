<?php
/**
 * Pharmacokinetics Lab, served at /pharmacokinetics-lab: a free drug-dosing simulator.
 * Dose, interval, volume of distribution, clearance, route, loading dose, saturable elimination.
 * Logic lives in js/pk-lab.js; shared helpers in js/lab-kit.js; layout in styles/lab-tools.css.
 */
$pageTitle       = 'Pharmacokinetics Lab: Half-Life, Steady State and Loading Dose Simulator | USMLE Wise';
$pageDescription = 'Free pharmacokinetics simulator for USMLE: change dose, interval, volume of distribution, clearance and route and watch drug levels, steady state, accumulation and loading dose.';
$canonical       = 'https://usmlewise.com/pharmacokinetics-lab';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/pk-lab.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Pharmacokinetics <em>Lab</em></h1>
          <p class="hl-lede">Give a drug, change the patient, and watch the blood level. Find out what really sets the half-life, the steady-state level and the loading dose.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Try a situation</p>
          <div class="lt-chips" id="presets"></div>
          <p class="lt-sub">The drug and the patient</p>
          <div class="lt-field"><div class="lt-field__row"><label for="dose">Dose (mg)</label><output id="doseOut"></output></div><input id="dose" type="range" min="50" max="1000" step="10" value="300"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="tau">Interval (hours)</label><output id="tauOut"></output></div><input id="tau" type="range" min="4" max="48" step="2" value="8"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="vd">Volume of distribution (L)</label><output id="vdOut"></output></div><input id="vd" type="range" min="10" max="500" step="5" value="50"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="cl">Clearance (L/h)</label><output id="clOut"></output></div><input id="cl" type="range" min="0.5" max="30" step="0.5" value="5"></div>
          <p class="lt-sub">Route</p>
          <div class="lt-chips" id="routes"></div>
          <div id="oralBox" hidden>
            <div class="lt-field"><div class="lt-field__row"><label for="f">Bioavailability (%)</label><output id="fOut"></output></div><input id="f" type="range" min="10" max="100" step="5" value="80"></div>
            <div class="lt-field"><div class="lt-field__row"><label for="ka">Absorption rate (per hour)</label><output id="kaOut"></output></div><input id="ka" type="range" min="0.2" max="3" step="0.1" value="1.2"></div>
          </div>
          <p class="lt-sub">Options</p>
          <label class="lt-toggle"><input type="checkbox" id="load"> Give a loading dose first</label>
          <label class="lt-toggle"><input type="checkbox" id="sat"> Saturable elimination (phenytoin-like)</label>
          <div id="satBox" hidden>
            <div class="lt-field"><div class="lt-field__row"><label for="vmax">Maximum elimination (mg/h)</label><output id="vmaxOut"></output></div><input id="vmax" type="range" min="5" max="60" step="1" value="21"></div>
            <div class="lt-field"><div class="lt-field__row"><label for="km">Km (mg/L)</label><output id="kmOut"></output></div><input id="km" type="range" min="1" max="20" step="0.5" value="4"></div>
          </div>
          <p class="lt-sub">Therapeutic window</p>
          <div class="lt-grid2">
            <div class="lt-field"><div class="lt-field__row"><label for="wlo">Min (mg/L)</label><output id="wloOut"></output></div><input id="wlo" type="range" min="0" max="30" step="0.5" value="4"></div>
            <div class="lt-field"><div class="lt-field__row"><label for="whi">Max (mg/L)</label><output id="whiOut"></output></div><input id="whi" type="range" min="1" max="60" step="0.5" value="12"></div>
          </div>
        </div>

        <div class="lt-vis">
          <p class="lt-sub">Drug concentration in blood</p>
          <div id="chart"></div>
          <p class="lt-cap" id="chartCap"></p>
        </div>

        <div class="lt-bed"><div class="lt-tiles" id="tiles"></div></div>

        <article class="lt-panel" id="panel" aria-live="polite"></article>
      </div>
    </div>
  </section>

  <section class="hl-rules" aria-labelledby="tTitle">
    <div class="hl-shell">
      <h2 class="hl-h2" id="tTitle">What changes what</h2>
      <p class="hl-body hl-rules__lede">Try each row in the lab. Three numbers do most of the work: clearance sets the steady-state level, volume of distribution sets the loading dose, and the half-life depends on both.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Change</th><th scope="col">Half-life</th><th scope="col">Steady-state level</th><th scope="col">Time to steady state</th></tr></thead>
          <tbody>
            <tr><th scope="row">Double the dose</th><td>Same</td><td>Doubles (first-order drugs)</td><td>Same: about 4 to 5 half-lives</td></tr>
            <tr><th scope="row">Clearance falls (kidney or liver disease)</th><td>Longer</td><td>Rises</td><td>Longer</td></tr>
            <tr><th scope="row">Volume of distribution rises</th><td>Longer</td><td>Same (set by clearance)</td><td>Longer</td></tr>
            <tr><th scope="row">Shorten the interval, same daily dose</th><td>Same</td><td>Same on average, with smaller swings</td><td>Same</td></tr>
            <tr><th scope="row">Loading dose</th><td>Same</td><td>Same</td><td>Reaches the level at once instead of waiting</td></tr>
            <tr><th scope="row">Saturable elimination</th><td>Gets longer as the level rises</td><td>Rises out of proportion to the dose</td><td>Much longer</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">A one-compartment teaching model with first-order absorption and either first-order or Michaelis-Menten elimination. Real drugs are more complicated. For exam preparation, not for dosing patients.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
