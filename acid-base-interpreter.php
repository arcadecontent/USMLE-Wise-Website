<?php
/**
 * Acid-Base Interpreter, served at /acid-base-interpreter: a free ABG tool.
 * Type an arterial blood gas (and optionally electrolytes) and it walks through the
 * primary disorder, compensation, anion gap and delta ratio, and plots a Davenport diagram.
 * Logic lives in js/acid-base.js; shared helpers in js/lab-kit.js; layout in styles/lab-tools.css.
 */
$pageTitle       = 'Acid-Base Interpreter: ABG Calculator with Anion Gap and Delta Ratio | USMLE Wise';
$pageDescription = 'Free ABG interpreter for USMLE: enter pH, PaCO2 and HCO3 to find the primary disorder, check compensation (Winter formula), calculate the anion gap and delta ratio, and see it on a Davenport diagram.';
$canonical       = 'https://usmlewise.com/acid-base-interpreter';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/acid-base.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Acid-Base <em>Interpreter</em></h1>
          <p class="hl-lede">Enter a blood gas, or pick a case. Follow the same steps you would use on the exam: do the numbers fit, what is the primary problem, is compensation right, what is the anion gap.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Try a case</p>
          <div class="lt-chips" id="presets"></div>
          <p class="lt-sub">Arterial blood gas</p>
          <div class="lt-grid2">
            <div class="lt-field"><div class="lt-field__row"><label for="ph">pH</label></div><input class="lt-num" id="ph" type="number" step="0.01" min="6.5" max="8" inputmode="decimal"></div>
            <div class="lt-field"><div class="lt-field__row"><label for="pco2">PaCO2</label></div><input class="lt-num" id="pco2" type="number" step="1" min="5" max="150" inputmode="decimal"></div>
          </div>
          <div class="lt-field"><div class="lt-field__row"><label for="hco3">HCO3 (mEq/L)</label></div><input class="lt-num" id="hco3" type="number" step="1" min="2" max="60" inputmode="decimal"></div>
          <p class="lt-sub">Electrolytes (optional)</p>
          <div class="lt-grid2">
            <div class="lt-field"><div class="lt-field__row"><label for="na">Na</label></div><input class="lt-num" id="na" type="number" step="1" min="100" max="180" inputmode="decimal"></div>
            <div class="lt-field"><div class="lt-field__row"><label for="cl">Cl</label></div><input class="lt-num" id="cl" type="number" step="1" min="60" max="140" inputmode="decimal"></div>
          </div>
          <div class="lt-field"><div class="lt-field__row"><label for="alb">Albumin (g/dL)</label></div><input class="lt-num" id="alb" type="number" step="0.1" min="1" max="6" inputmode="decimal"><small>Low albumin hides a high anion gap. Leave blank to skip the correction.</small></div>
        </div>

        <div class="lt-vis">
          <p class="lt-sub">Davenport diagram</p>
          <div id="chart"></div>
          <p class="lt-cap" id="chartCap"></p>
        </div>

        <div class="lt-bed">
          <div class="lt-tiles" id="tiles"></div>
        </div>

        <article class="lt-panel" id="panel" aria-live="polite"></article>
      </div>
    </div>
  </section>

  <section class="hl-quiz" aria-labelledby="quizTitle">
    <div class="hl-shell hl-quiz__inner">
      <div class="hl-quiz__text">
        <h2 class="hl-h2" id="quizTitle">Read the gas</h2>
        <p class="hl-body">Each patient has a blood gas. Pick the best description. The answer opens in the interpreter so you can see the steps.</p>
        <p class="hl-quiz__score" id="qzScore" aria-live="polite">0 of 0 right</p>
      </div>
      <div class="hl-quiz__play">
        <p class="lt-vig" id="qzText"></p>
        <div class="hl-quiz__opts" id="qzOpts" role="group" aria-label="Answers"></div>
        <p class="hl-quiz__fb" id="qzFb" aria-live="assertive"></p>
        <button class="hl-play lt-next" id="qzNext" type="button" hidden>Next patient</button>
      </div>
    </div>
  </section>

  <section class="hl-rules" aria-labelledby="fTitle">
    <div class="hl-shell">
      <h2 class="hl-h2" id="fTitle">The formulas</h2>
      <p class="hl-body hl-rules__lede">These are the rules of thumb this tool uses. They are teaching approximations: real patients often have more than one process, and different textbooks use slightly different constants.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Disorder</th><th scope="col">Expected compensation</th><th scope="col">If the measured value is off</th></tr></thead>
          <tbody>
            <tr><th scope="row">Metabolic acidosis</th><td>PaCO2 = 1.5 x HCO3 + 8 (plus or minus 2). Winter formula.</td><td>Higher: also respiratory acidosis. Lower: also respiratory alkalosis.</td></tr>
            <tr><th scope="row">Metabolic alkalosis</th><td>PaCO2 rises about 0.7 for each 1 rise in HCO3.</td><td>Much higher or lower: a second respiratory process.</td></tr>
            <tr><th scope="row">Respiratory acidosis</th><td>HCO3 rises 1 per 10 PaCO2 (acute) or 3.5 per 10 (chronic).</td><td>Above chronic: also metabolic alkalosis. Below acute: also metabolic acidosis.</td></tr>
            <tr><th scope="row">Respiratory alkalosis</th><td>HCO3 falls 2 per 10 PaCO2 (acute) or 4 per 10 (chronic).</td><td>Above acute: also metabolic alkalosis. Below chronic: also metabolic acidosis.</td></tr>
            <tr><th scope="row">Anion gap</th><td>Na minus (Cl + HCO3). Normal is about 8 to 12. Add 2.5 for each 1 g/dL that albumin is below 4.</td><td>High gap: metabolic acidosis from an added acid, even if HCO3 looks normal.</td></tr>
            <tr><th scope="row">Delta ratio</th><td>(Anion gap minus 12) divided by (24 minus HCO3).</td><td>Under 0.4: normal gap acidosis. 0.4 to 0.8: both. 0.8 to 2: pure high gap. Over 2: also metabolic alkalosis.</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">For exam preparation, not for treating a patient. Also try the <a class="hl-fine__link" href="/oxygen-dissociation-curve">oxygen dissociation curve</a> and the <a class="hl-fine__link" href="/lung-lab">Lung Lab</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
