<?php
/**
 * Pressure-Volume Loops, served at /pv-loops: a free cardiac physiology simulator.
 * Sliders for preload, afterload, contractility, heart rate and stiffness, plus valve lesions.
 * Logic lives in js/pv-loops.js; shared helpers in js/lab-kit.js; layout in styles/lab-tools.css.
 */
$pageTitle       = 'Pressure-Volume Loops: Interactive Cardiac Physiology Simulator | USMLE Wise';
$pageDescription = 'Free interactive PV loop simulator for USMLE: change preload, afterload, contractility and valve disease and watch the loop, stroke volume, ejection fraction and cardiac output change.';
$canonical       = 'https://usmlewise.com/pv-loops';
$bodyClass       = 'msp hl lt';
$stylesheets     = ['/styles/blog.css', '/styles/heart-lab.css', '/styles/lab-tools.css'];
$scripts         = ['/js/blog.js'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<script type="importmap">
{ "imports": { "lab-kit": "<?php echo asset_url('/js/lab-kit.js'); ?>" } }
</script>
<script type="module" src="<?php echo asset_url('/js/pv-loops.js'); ?>"></script>

<main class="hl-main" id="app">
  <section class="hl-stage-wrap" aria-labelledby="pageTitle">
    <div class="hl-shell">
      <header class="hl-head">
        <div class="hl-head__text">
          <h1 class="hl-title" id="pageTitle">PV <em>Loops</em></h1>
          <p class="hl-lede">One heartbeat drawn as pressure against volume. Move a slider, or pick a disease, and watch the loop move against the normal one in grey.</p>
        </div>
      </header>

      <div class="lt-stage">
        <div class="lt-ctl">
          <p class="lt-sub">Try a situation</p>
          <div class="lt-chips" id="presets"></div>
          <p class="lt-sub">Ventricle</p>
          <div class="lt-field"><div class="lt-field__row"><label for="edv">Preload (end-diastolic volume)</label><output id="edvOut"></output></div><input id="edv" type="range" min="60" max="230" step="1" value="120"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="ea">Afterload (arterial elastance)</label><output id="eaOut"></output></div><input id="ea" type="range" min="0.8" max="3.2" step="0.05" value="1.43"><small>Roughly proportional to systemic vascular resistance.</small></div>
          <div class="lt-field"><div class="lt-field__row"><label for="ees">Contractility (end-systolic elastance)</label><output id="eesOut"></output></div><input id="ees" type="range" min="0.8" max="5" step="0.05" value="2.5"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="hr">Heart rate (bpm)</label><output id="hrOut"></output></div><input id="hr" type="range" min="40" max="180" step="1" value="70"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="stiff">Diastolic stiffness</label><output id="stiffOut"></output></div><input id="stiff" type="range" min="0" max="1" step="0.05" value="0"><small>A stiff ventricle fills at a higher pressure.</small></div>
          <p class="lt-sub">Valve disease</p>
          <div class="lt-chips" id="valves"></div>
          <div class="lt-field"><div class="lt-field__row"><label for="sev">Severity</label><output id="sevOut"></output></div><input id="sev" type="range" min="0" max="100" step="5" value="60"></div>
        </div>

        <div class="lt-vis">
          <p class="lt-sub">Left ventricle, one beat</p>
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
      <h2 class="hl-h2" id="tTitle">Reading the loop</h2>
      <p class="hl-body hl-rules__lede">The loop is traced counterclockwise. Four corners mark the heart valves, and the four sides are the four phases of the cardiac cycle.</p>
      <div class="hl-table-wrap">
        <table class="hl-table">
          <thead><tr><th scope="col">Corner or side</th><th scope="col">What happens</th><th scope="col">Sound</th></tr></thead>
          <tbody>
            <tr><th scope="row">A</th><td>End of filling. The mitral valve closes.</td><td>S1</td></tr>
            <tr><th scope="row">A to B</th><td>Isovolumetric contraction: pressure rises with no change in volume. All valves closed.</td><td>None</td></tr>
            <tr><th scope="row">B</th><td>LV pressure passes aortic pressure and the aortic valve opens.</td><td>Ejection click if the valve is abnormal</td></tr>
            <tr><th scope="row">B to C</th><td>Ejection. Volume falls by the stroke volume. The width of the loop is the stroke volume.</td><td>Systolic murmurs (AS, MR)</td></tr>
            <tr><th scope="row">C</th><td>The aortic valve closes. This point sits on the end-systolic pressure-volume line (the contractility line).</td><td>S2</td></tr>
            <tr><th scope="row">C to D</th><td>Isovolumetric relaxation: pressure falls with no change in volume.</td><td>None</td></tr>
            <tr><th scope="row">D to A</th><td>Filling. The mitral valve opens at D. The curve follows the end-diastolic pressure-volume line (compliance).</td><td>S3 in a volume-overloaded ventricle, S4 in a stiff one</td></tr>
          </tbody>
        </table>
      </div>
      <p class="hl-fine">A simplified teaching model of the left ventricle. Hear the murmurs these valve lesions cause in the <a class="hl-fine__link" href="/murmur">Heart Lab</a>. For exam preparation, not for patient care.</p>
    </div>
  </section>
</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
