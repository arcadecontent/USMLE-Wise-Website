<?php
/**
 * Nephron Lab, served at /nephron-lab: a free renal physiology and diuretic pharmacology tool.
 * Click a nephron segment or a diuretic class and see where it acts and what it does to
 * urine and blood electrolytes. Data and behaviour live in js/nephron-lab.js.
 */
$pageTitle       = 'Nephron Lab: Interactive Diuretics and Nephron Segments for USMLE | USMLE Wise';
$pageDescription = 'Free interactive nephron for USMLE: click a segment or a diuretic (loop, thiazide, acetazolamide, spironolactone, amiloride, mannitol, SGLT2 inhibitor) and see where it works and what it does to electrolytes.';
$canonical       = 'https://usmlewise.com/nephron-lab';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/nephron-lab.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Nephron <em>Lab</em></h1>
          <p class="hl-lede">Click a part of the nephron to see what it does, or pick a diuretic to see where it works and what it does to the blood and urine.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Diuretics and related drugs</p>
          <div class="lt-pick" id="drugList"></div>
          <p class="lt-sub" style="margin-top:20px">Nephron segments</p>
          <div class="lt-pick" id="segList"></div>
        </div>

        <div class="lt-vis">
          <p class="lt-sub">One nephron, glomerulus to collecting duct</p>
          <div id="nephron"></div>
          <p class="lt-cap" id="nephronCap"></p>
        </div>

        <div class="lt-bed">
          <p class="lt-sub">Where the filtered sodium is reabsorbed</p>
          <div class="lt-tiles" id="naTiles"></div>
        </div>

        <article class="lt-panel" id="panel" aria-live="polite"></article>
      </div>
    </div>
  </section>

  <section class="hl-quiz" aria-labelledby="quizTitle">
    <div class="hl-shell hl-quiz__inner">
      <div class="hl-quiz__text">
        <h2 class="hl-h2" id="quizTitle">Which diuretic?</h2>
        <p class="hl-body">Read the clue, then pick the drug. Each answer opens in the lab so you can see where it acts.</p>
        <p class="hl-quiz__score" id="qzScore" aria-live="polite">0 of 0 right</p>
      </div>
      <div class="hl-quiz__play">
        <p class="lt-vig" id="qzText"></p>
        <div class="hl-quiz__opts" id="qzOpts" role="group" aria-label="Answers"></div>
        <p class="hl-quiz__fb" id="qzFb" aria-live="assertive"></p>
        <button class="hl-play lt-next" id="qzNext" type="button" hidden>Next question</button>
      </div>
    </div>
  </section>

  <section class="hl-rules" aria-labelledby="tTitle">
    <div class="hl-shell">
      <h2 class="hl-h2" id="tTitle">Compare the diuretics</h2>
      <p class="hl-body hl-rules__lede">Loops lose calcium and thiazides keep it. Potassium-sparing drugs raise potassium and every other diuretic lowers it.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Drug</th><th scope="col">Site</th><th scope="col">Blood K</th><th scope="col">Blood Ca</th><th scope="col">Acid-base</th></tr></thead>
          <tbody id="cmpBody"></tbody>
        </table>
      </div>
      <p class="hl-fine">For exam preparation, not for prescribing. Also try the <a class="hl-fine__link" href="/acid-base-interpreter">acid-base interpreter</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
