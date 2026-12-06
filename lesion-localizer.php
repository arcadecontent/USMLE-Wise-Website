<?php
/**
 * Lesion Localizer, served at /lesion-localizer: a free neurology tool.
 * Spinal cord syndromes (cross-section plus body map) and brachial plexus injuries
 * (clickable plexus diagram), with a quiz that works from the deficit back to the lesion.
 * Data and behaviour live in js/lesion-localizer.js; shared helpers in js/lab-kit.js.
 */
$pageTitle       = 'Lesion Localizer: Spinal Cord Syndromes and Brachial Plexus Injuries | USMLE Wise';
$pageDescription = 'Free interactive neurology localizer for USMLE: see Brown-Sequard, anterior cord, central cord, tabes dorsalis, ALS and brachial plexus injuries (Erb, Klumpke, radial, ulnar, median) on a diagram with deficits.';
$canonical       = 'https://usmlewise.com/lesion-localizer';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/lesion-localizer.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Lesion <em>Localizer</em></h1>
          <p class="hl-lede">Pick a spinal cord syndrome or a brachial plexus injury and see which part is damaged and what the patient loses. The quiz works the other way: from the deficit back to the lesion.</p>
        </div>
        <div class="hl-modes" id="modes" role="tablist" aria-label="Localizer">
          <button class="hl-mode" role="tab" aria-selected="true" data-mode="cord">Spinal cord</button>
          <button class="hl-mode" role="tab" aria-selected="false" data-mode="plexus">Brachial plexus</button>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <div id="cordCtl">
            <p class="lt-sub">Side of the lesion</p>
            <div class="hl-modes lc-side" id="sides" role="radiogroup" aria-label="Side of the lesion">
              <button class="hl-mode" role="radio" aria-checked="true" data-side="L">Left</button>
              <button class="hl-mode" role="radio" aria-checked="false" data-side="R">Right</button>
            </div>
            <p class="lt-sub" style="margin-top:16px">Level of the lesion</p>
            <div class="lt-chips" id="levels"></div>
          </div>
          <p class="lt-sub" id="listTitle">Syndrome</p>
          <div class="lt-pick" id="list"></div>
        </div>

        <div class="lt-vis">
          <div id="cordVis" class="lt-two">
            <figure class="lc-fig"><figcaption class="lt-sub">Spinal cord, cross-section</figcaption><div id="cordSvg"></div><div class="lc-key"><span class="lc-key__dc"></span>Dorsal columns <span class="lc-key__cst"></span>Corticospinal <span class="lc-key__spt"></span>Spinothalamic <span class="lc-key__les"></span>Damaged</div></figure>
            <figure class="lc-fig"><figcaption class="lt-sub">What the patient loses</figcaption><div id="bodySvg"></div><div class="lc-key"><span class="lc-key__m"></span>Weak <span class="lc-key__v"></span>Vibration, position <span class="lc-key__p"></span>Pain, temperature</div></figure>
          </div>
          <div id="plexVis" hidden>
            <p class="lt-sub">Brachial plexus (right arm side shown). Click a part to see its injury.</p>
            <div id="plexSvg"></div>
          </div>
          <p class="lt-cap" id="visCap"></p>
        </div>

        <div class="lt-bed">
          <p class="lt-sub" id="bedTitle">Compare</p>
          <div class="hl-table-wrap"><table class="hl-table lg-table" id="bedTable"></table></div>
        </div>

        <article class="lt-panel" id="panel" aria-live="polite"></article>
      </div>
    </div>
  </section>

  <section class="hl-quiz" aria-labelledby="quizTitle">
    <div class="hl-shell hl-quiz__inner">
      <div class="hl-quiz__text">
        <h2 class="hl-h2" id="quizTitle">Find the lesion</h2>
        <p class="hl-body">Read the deficits, then pick where the lesion is. Each answer opens in the localizer.</p>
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

  <section class="hl-rules" aria-labelledby="rTitle">
    <div class="hl-shell">
      <h2 class="hl-h2" id="rTitle">Where each tract crosses</h2>
      <p class="hl-body hl-rules__lede">Most spinal cord localization depends on one idea: a tract's signs are on the same side as the lesion if it has not crossed yet, and on the opposite side if it has.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Tract</th><th scope="col">Carries</th><th scope="col">Crosses</th><th scope="col">Signs after a cord lesion</th></tr></thead>
          <tbody>
            <tr><th scope="row">Dorsal columns</th><td>Vibration, position, fine touch</td><td>In the medulla</td><td>Same side, below the lesion</td></tr>
            <tr><th scope="row">Lateral corticospinal</th><td>Voluntary movement</td><td>In the medulla (pyramids)</td><td>Same side, below the lesion: upper motor neuron signs</td></tr>
            <tr><th scope="row">Spinothalamic</th><td>Pain, temperature</td><td>In the spinal cord, 1 to 2 levels above entry</td><td>Opposite side, starting 1 to 2 levels below the lesion</td></tr>
            <tr><th scope="row">Anterior horn</th><td>Lower motor neuron cell bodies</td><td>Not applicable</td><td>Same side, at the level: flaccid weakness, atrophy, fasciculations</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">Teaching diagrams, simplified. For exam preparation, not for diagnosis. Also try the <a class="hl-fine__link" href="/stroke-lab">Stroke Lab</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
