<?php
/**
 * Stroke Lab, served at /stroke-lab: a free interactive neurology tool.
 * A 3D Circle of Willis: click an artery to block it, and the brain territory it feeds
 * turns red on a glass brain, with the deficits, a body map and visual-field chart.
 * All data lives in js/stroke-lab-data.js and all behaviour in js/stroke-lab.js;
 * this file is the markup. It shares styles/heart-lab.css with the Heart Lab.
 */
$pageTitle       = 'Stroke Lab: Interactive Circle of Willis and Stroke Syndromes for USMLE | USMLE Wise';
$pageDescription = 'Free interactive stroke lab for USMLE: block any artery in a 3D Circle of Willis, see the brain territory that dies, and read the deficits, visual fields and classic syndrome.';
$canonical       = 'https://usmlewise.com/stroke-lab';
$bodyClass       = 'msp hl sl';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/stroke-lab.css']; // blog.css carries the shared nav and footer styles
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": {
  "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
  "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/",
  "stroke-data": "<?php echo asset_url('/js/stroke-lab-data.js'); ?>"
} }
</script>
<script type="module" src="<?php echo asset_url('/js/stroke-lab.js'); ?>"></script>

<main class="hl-main" id="slApp">

  <section class="hl-stage-wrap" aria-labelledby="slTitle">
    <div class="hl-shell">

      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="slTitle">Stroke <em>Lab</em></h1>
          <p class="hl-lede">Block an artery in the circle of Willis. The brain it feeds turns red, and you see what the patient can no longer do. Click a vessel in the 3D view or pick one from the list.</p>
        </div>
        <div class="sl-sidebox">
          <div class="hl-modes" id="slSides" role="radiogroup" aria-label="Which side is blocked">
            <button class="hl-mode" role="radio" aria-checked="true" data-side="L" id="slSideL">Left side</button>
            <button class="hl-mode" role="radio" aria-checked="false" data-side="R" id="slSideR">Right side</button>
          </div>
          <p class="sl-sidenote" id="slSideNote" aria-live="polite"></p>
        </div>
      </header>

      <div class="hl-stage sl-stage" id="slStage">

        <!-- Left: pick an artery -->
        <div class="hl-left">
          <button class="hl-chip sl-reset" id="slReset" type="button"><i data-lucide="rotate-ccw" width="14" height="14" aria-hidden="true"></i> Healthy circle</button>
          <div class="sl-pick" id="slPick" aria-label="Arteries"></div>
        </div>

        <!-- Centre: the 3D brain -->
        <div class="hl-heart sl-brain">
          <div class="hl-heart__canvas" id="slHost" aria-label="3D brain with the circle of Willis. Drag to rotate. Click an artery to block it." role="img"></div>
          <div class="hl-heart__legend" id="slLegend" aria-live="polite"></div>
          <div class="sl-tip" id="slTip" hidden></div>
          <div class="hl-heart__views" aria-label="Brain view">
            <button class="hl-chip" data-view="base" aria-pressed="false">From below</button>
            <button class="hl-chip" data-view="left" aria-pressed="false">Left side</button>
            <button class="hl-chip" data-view="right" aria-pressed="false">Right side</button>
            <button class="hl-chip" data-view="med" aria-pressed="false">Medial</button>
            <button class="hl-chip" data-view="top" aria-pressed="false">From above</button>
            <button class="hl-chip" data-view="bs" aria-pressed="false">Brainstem</button>
            <button class="hl-chip" id="slLabels" aria-pressed="true">Labels</button>
          </div>
          <p class="hl-heart__hint"><i data-lucide="move-3d" width="14" height="14" aria-hidden="true"></i> Drag to turn the brain</p>
          <p class="hl-heart__fallback" id="slFallback" hidden>The 3D brain needs WebGL, which this browser has turned off. The list, deficits and quiz still work.</p>
        </div>

        <!-- Right: the explanation -->
        <article class="hl-panel sl-panel" id="slPanel" aria-live="polite"></article>

        <!-- Bottom: bedside charts -->
        <div class="sl-bed">
          <figure class="sl-card">
            <figcaption class="sl-card__h">Weakness and numbness</figcaption>
            <div class="sl-key" aria-hidden="true"><span class="sl-key__m"></span>Weak <span class="sl-key__s"></span>Sensory loss <span class="sl-key__a"></span>Ataxia</div>
            <div class="sl-svg sl-svg--body" id="slBody"></div>
            <p class="sl-card__cap" id="slBodyCap" aria-live="polite"></p>
          </figure>
          <figure class="sl-card">
            <figcaption class="sl-card__h">Visual fields</figcaption>
            <div class="sl-svg sl-svg--vf" id="slVf"></div>
            <p class="sl-card__cap" id="slVfCap" aria-live="polite"></p>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Quiz -->
  <section class="hl-quiz" aria-labelledby="quizTitle">
    <div class="hl-shell hl-quiz__inner">
      <div class="hl-quiz__text">
        <h2 class="hl-h2" id="quizTitle">Name the artery</h2>
        <p class="hl-body">Read the patient, then pick the blocked artery. Every answer opens in the lab so you can see the territory.</p>
        <p class="hl-quiz__score" id="qzScore" aria-live="polite">0 of 0 right</p>
      </div>
      <div class="hl-quiz__play">
        <p class="sl-vig" id="qzText"></p>
        <div class="hl-quiz__opts" id="qzOpts" role="group" aria-label="Answers"></div>
        <p class="hl-quiz__fb" id="qzFb" aria-live="assertive"></p>
        <button class="hl-play sl-next" id="qzNext" type="button" hidden>Next patient</button>
      </div>
    </div>
  </section>

  <!-- Cheat sheet -->
  <section class="hl-rules" aria-labelledby="cheatTitle">
    <div class="hl-shell">
      <h2 class="hl-h2" id="cheatTitle">Which artery? The short version</h2>
      <p class="hl-body hl-rules__lede">Start with the cortical signs, then the field cut, then the brainstem pattern. Crossed findings (a cranial nerve on one side, the limbs on the other) always mean the brainstem.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Artery</th><th scope="col">Classic deficits</th><th scope="col">What sets it apart</th></tr></thead>
          <tbody id="slCheat"></tbody>
        </table>
      </div>
      <p class="hl-fine">The brain and vessels in this lab are drawn by our own code for teaching. They are not a scan or a patient image. Territories are approximate, and vascular anatomy varies between people (for example, a complete circle of Willis is present in only about half). The lab assumes a left-hemisphere-dominant patient. This tool is for exam preparation, not for diagnosing or treating a patient. Also try the <a class="hl-fine__link" href="/murmur">Heart Lab</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
