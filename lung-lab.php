<?php
/**
 * Lung Lab, served at /lung-lab: a free interactive chest examination tool.
 * Pick a lung condition and a zone on the chest: hear the synthesized breath sound, tap to
 * hear percussion, and see fremitus, trachea position and a schematic chest X-ray.
 * Data, audio and drawing live in js/lung-lab.js; shared helpers in js/lab-kit.js.
 */
$pageTitle       = 'Lung Lab: Breath Sounds, Percussion and Chest X-ray Findings for USMLE | USMLE Wise';
$pageDescription = 'Free interactive lung exam for USMLE: hear wheezes, crackles, bronchial and absent breath sounds, tap to hear percussion, and compare fremitus, trachea position and chest X-ray in pneumonia, effusion, pneumothorax, COPD and more.';
$canonical       = 'https://usmlewise.com/lung-lab';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/lung-lab.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">Lung <em>Lab</em></h1>
          <p class="hl-lede">Pick a condition, then tap a spot on the chest. Listen, tap to percuss, and compare what you hear with the chest X-ray. Use headphones for the quiet sounds.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Where to listen</p>
          <div class="lt-chips" id="zones"></div>
          <p class="lt-sub">Condition</p>
          <div class="lt-pick" id="conds"></div>
        </div>

        <div class="lt-vis">
          <div class="lg-actions">
            <button class="hl-play" id="listenBtn" type="button" aria-pressed="false"><i data-lucide="play" width="18" height="18" aria-hidden="true"></i><span>Listen</span></button>
            <button class="hl-chip" id="percussBtn" type="button"><i data-lucide="hand" width="14" height="14" aria-hidden="true"></i> Tap to percuss</button>
            <span class="lt-sub lg-zone-name" id="zoneName"></span>
          </div>
          <div class="lg-film" id="film"></div>
          <p class="lt-cap" id="filmCap">Schematic chest X-ray, front view (PA). The patient's right is on your left. Tap a circle to move the stethoscope.</p>
          <div class="lg-trace" id="trace"></div>
        </div>

        <div class="lt-bed">
          <p class="lt-sub">Findings in every zone</p>
          <div class="hl-table-wrap"><table class="hl-table lg-table"><thead><tr><th scope="col">Zone</th><th scope="col">Breath sounds</th><th scope="col">Percussion</th><th scope="col">Tactile fremitus</th></tr></thead><tbody id="zoneTable"></tbody></table></div>
        </div>

        <article class="lt-panel" id="panel" aria-live="polite"></article>
      </div>
    </div>
  </section>

  <section class="hl-quiz" aria-labelledby="quizTitle">
    <div class="hl-shell hl-quiz__inner">
      <div class="hl-quiz__text">
        <h2 class="hl-h2" id="quizTitle">Name the lung disease</h2>
        <p class="hl-body">Read the examination findings, then pick the diagnosis. Each answer opens in the lab.</p>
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
      <h2 class="hl-h2" id="rTitle">Three questions at the bedside</h2>
      <p class="hl-body hl-rules__lede">Three findings sort most chest problems: is the sound transmitted better or worse, is the percussion note dull or hyperresonant, and where has the trachea gone.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Pattern</th><th scope="col">Percussion</th><th scope="col">Breath sounds and fremitus</th><th scope="col">Trachea</th></tr></thead>
          <tbody>
            <tr><th scope="row">Consolidation (pneumonia)</th><td>Dull</td><td>Bronchial breath sounds, fremitus and vocal resonance increased</td><td>Midline</td></tr>
            <tr><th scope="row">Pleural effusion</th><td>Stony dull</td><td>Breath sounds and fremitus decreased or absent</td><td>Away from a large effusion</td></tr>
            <tr><th scope="row">Pneumothorax</th><td>Hyperresonant</td><td>Breath sounds and fremitus decreased or absent</td><td>Midline, or away if tension</td></tr>
            <tr><th scope="row">Atelectasis (collapse)</th><td>Dull</td><td>Breath sounds and fremitus decreased</td><td>Toward the collapse</td></tr>
            <tr><th scope="row">Obstructive disease</th><td>Normal or hyperresonant</td><td>Wheezes, prolonged expiration, decreased sounds</td><td>Midline</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">The sounds on this page are synthesized from each sound's timing and pitch. They are teaching sounds, not patient recordings, and the chest X-ray is a schematic drawing. For exam preparation, not for diagnosis. Also try the <a class="hl-fine__link" href="/murmur">Heart Lab</a> and the <a class="hl-fine__link" href="/acid-base-interpreter">acid-base interpreter</a>.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
