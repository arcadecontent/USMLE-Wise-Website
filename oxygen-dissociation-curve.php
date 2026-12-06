<?php
/**
 * Oxygen Dissociation Curve, served at /oxygen-dissociation-curve: a free physiology simulator.
 * Move pH, CO2, temperature, 2,3-BPG, carbon monoxide, methemoglobin, fetal Hb or anemia and
 * watch the curve, P50, oxygen content and oxygen delivery change. Logic: js/oxygen-curve.js.
 */
$pageTitle       = 'Oxygen Dissociation Curve: Interactive Hemoglobin Curve Simulator | USMLE Wise';
$pageDescription = 'Free interactive oxyhemoglobin dissociation curve for USMLE: change pH, CO2, temperature, 2,3-BPG, carbon monoxide and fetal hemoglobin and see the shift, P50, oxygen content and delivery.';
$canonical       = 'https://usmlewise.com/oxygen-dissociation-curve';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/oxygen-curve.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Oxygen <em>Dissociation</em> Curve</h1>
          <p class="hl-lede">Hemoglobin gives up oxygen where the tissues need it. Change the conditions and watch the curve shift, then see what it does to the oxygen actually delivered.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Try a situation</p>
          <div class="lt-chips" id="presets"></div>
          <p class="lt-sub">Blood and tissue conditions</p>
          <div class="lt-field"><div class="lt-field__row"><label for="ph">pH</label><output id="phOut"></output></div><input id="ph" type="range" min="7" max="7.6" step="0.01" value="7.4"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="pco2">PCO2 (mmHg)</label><output id="pco2Out"></output></div><input id="pco2" type="range" min="15" max="90" step="1" value="40"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="temp">Temperature (C)</label><output id="tempOut"></output></div><input id="temp" type="range" min="30" max="42" step="0.5" value="37"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="dpg">2,3-BPG</label><output id="dpgOut"></output></div><input id="dpg" type="range" min="-1" max="1" step="0.1" value="0"><small>Falls in stored blood. Rises at altitude and in chronic hypoxia.</small></div>
          <p class="lt-sub">Hemoglobin</p>
          <div class="lt-field"><div class="lt-field__row"><label for="hb">Hemoglobin (g/dL)</label><output id="hbOut"></output></div><input id="hb" type="range" min="5" max="18" step="0.5" value="15"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="coHb">Carboxyhemoglobin (%)</label><output id="coHbOut"></output></div><input id="coHb" type="range" min="0" max="60" step="1" value="0"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="metHb">Methemoglobin (%)</label><output id="metHbOut"></output></div><input id="metHb" type="range" min="0" max="40" step="1" value="0"></div>
          <label class="lt-toggle"><input type="checkbox" id="hbf"> Fetal hemoglobin (HbF)</label>
          <label class="lt-toggle"><input type="checkbox" id="mb"> Show myoglobin</label>
          <p class="lt-sub">Where is the blood?</p>
          <div class="lt-field"><div class="lt-field__row"><label for="pao2">Arterial PO2 (mmHg)</label><output id="pao2Out"></output></div><input id="pao2" type="range" min="25" max="150" step="1" value="100"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="pvo2">Venous PO2 (mmHg)</label><output id="pvo2Out"></output></div><input id="pvo2" type="range" min="10" max="60" step="1" value="40"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="co">Cardiac output (L/min)</label><output id="coOut"></output></div><input id="co" type="range" min="2" max="10" step="0.5" value="5"></div>
        </div>

        <div class="lt-vis">
          <p class="lt-sub">Hemoglobin saturation against PO2</p>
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
      <h2 class="hl-h2" id="tTitle">What moves the curve</h2>
      <p class="hl-body hl-rules__lede">A right shift means hemoglobin lets go of oxygen more easily (lower affinity, higher P50). A left shift means it holds on tighter. Remember the mnemonic for right shifts: CADET, face Right.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Shift</th><th scope="col">Causes</th><th scope="col">Effect at the tissue</th></tr></thead>
          <tbody>
            <tr><th scope="row">Right (P50 up)</th><td>CO2 up, Acid (pH down), 2,3-BPG up, Exercise, Temperature up. Also altitude and chronic hypoxia (through BPG).</td><td>Easier unloading. Good for working muscle, which is acidic, hot and full of CO2.</td></tr>
            <tr><th scope="row">Left (P50 down)</th><td>CO2 down, pH up, 2,3-BPG down (stored blood), cold, fetal hemoglobin, carbon monoxide, methemoglobin.</td><td>Harder unloading. Good in the lung and placenta, bad in the tissues.</td></tr>
            <tr><th scope="row">Lower capacity</th><td>Anemia, carbon monoxide, methemoglobin.</td><td>Less oxygen carried at any PO2. The curve shape (saturation) can look normal while content is low.</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">This is a teaching model built on the Severinghaus equation, with simple approximations for 2,3-BPG, carbon monoxide and methemoglobin. Real patients vary. For exam preparation, not for patient care. Also try the <a class="hl-fine__link" href="/acid-base-interpreter">acid-base interpreter</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
