<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php';
$pageTitle = "Step 3 High Yield Crash Course | USMLE Wise";
$pageDescription = "An 8-module, 80-hour recorded crash course covering every high-yield Step 3 subject plus a full module on CCS, taught by a team of 270+ scorers. Finish the course, and if you don't pass, get your money back.";
$canonical = "https://usmlewise.com/step-3-high-yield-crash-course";
$bodyClass = "msp";
$preloadImage = "/assets/step-3-crash-course-enrollment/step-3-live-crash-course-hero.jpg";
$stylesheets = [
    "/styles/match.css",
    "/styles/crash-course-brochure.css"
];
$scripts = [
    "/js/research-catalyst.js",
    "/js/promo-hint.js",
    "/js/story-carousel.js"
];
include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main>

<!-- ============== HERO ============== -->
<section class="msp-hero" aria-labelledby="heroTitle">
  <div class="msp-wrap msp-hero__grid">
    <div class="msp-hero__copy reveal">
      <h1 id="heroTitle" class="msp-h1">USMLE Step&nbsp;3 Crash Course: pass in <em>80 hours</em>.</h1>
      <p class="msp-lede">80 hours of recorded, high-yield instruction from a team of 270+ scorers, including a full module on CCS. Finish the course, and if you don't pass, you get your money back.</p>
      <div class="msp-cta-row">
        <a data-checkout class="btn btn--primary btn--xl" href="https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c" target="_blank" rel="noopener noreferrer">Enroll Now</a>
        <a class="btn btn--outline btn--xl" href="#curriculum">See the Curriculum</a>
      </div>
    </div>
    <div class="msp-hero__frame" style="aspect-ratio:16/9">
      <img src="/assets/step-3-crash-course-enrollment/step-3-live-crash-course-hero.jpg" alt="USMLE Step 3 Ultra High-Yield Crash Course" />
    </div>
  </div>

  <div class="msp-bar msp-wrap" aria-label="Track record">
    <div class="msp-bar__inner">
      <div class="msp-stat reveal"><b data-count="251">251</b><span>Average student Step 3 score</span></div>
      <div class="msp-divider" aria-hidden="true"></div>
      <div class="msp-stat reveal"><b data-count="12000" data-comma="1" data-suffix="+">12,000+</b><span>Students trained</span></div>
      <div class="msp-divider" aria-hidden="true"></div>
      <div class="msp-stat reveal"><b data-count="270" data-suffix="+">270+</b><span>Instructor score</span></div>
      <div class="msp-divider" aria-hidden="true"></div>
      <div class="msp-stat reveal"><b>100%</b><span>Pass guarantee</span></div>
    </div>
  </div>
</section>

<?php $ccStep = 'step3'; $ccFrom = 'recorded'; include $_SERVER['DOCUMENT_ROOT'] . '/partials/cohort-switch.php'; ?>

<!-- ============== THE PROBLEM ============== -->
<section class="msp-section s1-problem" aria-labelledby="problemTitle">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">The real problem</span>
      <h2 id="problemTitle" class="msp-h2" style="margin-inline:auto;max-width:28ch">Every year, strong students fail Step&nbsp;3, and it's rarely for lack of effort.</h2>
      <p class="msp-sub" style="margin-inline:auto">They grind through UWorld, memorize First Aid cover to cover, and drown in Anki decks and random PDFs. Then exam day comes: the facts they crammed don't surface fast enough, the look-alike answer choices blur together, and the CCS cases catch anyone who never practiced order writing under a clock.</p>
    </div>

    <div class="s1-problem__grid">
      <div class="s1-problem__card reveal">
        <p>They've poured hundreds of hours into low-yield material while missing what the NBME actually tests.</p>
      </div>
      <div class="s1-problem__card reveal">
        <p>They've memorized everything but never learned the test-taking tactics, the elimination skills, or the pacing that gets them through a block on time.</p>
      </div>
      <div class="s1-problem__card reveal">
        <p>And the resources they're studying from barely touch CCS, leaving an entire exam day untouched until test week.</p>
      </div>
    </div>

    <p class="s1-problem__turn reveal">Scores don't rise with hours logged. They rise with <em>precision</em>.</p>
  </div>
</section>

<!-- ============== WHY IT WORKS ============== -->
<section class="msp-section" aria-labelledby="whyTitle">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">Why this course works</span>
      <h2 id="whyTitle" class="msp-h2" style="margin-inline:auto;max-width:26ch">Built around what actually moves your score.</h2>
    </div>
    <div class="pg-feat-grid">
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="clock" width="20" height="20"></i></div>
        <p class="pg-feat__title">80 hours. Zero fluff.</p>
        <p class="pg-feat__body">Every session targets exactly what the NBME tests most. If it's not high-yield, it's not in.</p>
      </div>
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="refresh-cw" width="20" height="20"></i></div>
        <p class="pg-feat__title">Rebuilt for the 2026 syllabus.</p>
        <p class="pg-feat__body">Rebuilt line by line for the current blueprint, with biostatistics getting dedicated coverage.</p>
      </div>
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="monitor-check" width="20" height="20"></i></div>
        <p class="pg-feat__title">A full module on CCS.</p>
        <p class="pg-feat__body">Practice cases with real order writing and clock management, plus pharmacology, microbiology, and general pathology.</p>
      </div>
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="award" width="20" height="20"></i></div>
        <p class="pg-feat__title">Taught by 270+ scorers.</p>
        <p class="pg-feat__body">You'll learn from doctors who beat this exam and reverse-engineered exactly how it's built.</p>
      </div>
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="play-circle" width="20" height="20"></i></div>
        <p class="pg-feat__title">Recorded. Rewatchable. Any pace.</p>
        <p class="pg-feat__body">Start today, study on your own schedule, and rewatch any lesson as many times as you need before exam day.</p>
      </div>
      <div class="pg-feat reveal">
        <div class="pg-feat__icon"><i data-lucide="link" width="20" height="20"></i></div>
        <p class="pg-feat__title">The N+1 method.</p>
        <p class="pg-feat__body">Each lesson stacks on the last, so day 2 of the exam feels like an extension of day 1.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============== CURRICULUM ============== -->
<section class="msp-section" id="curriculum" aria-labelledby="curriculumTitle" style="background:var(--uw-surface-sunk);border-block:1px solid var(--uw-border)">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">Curriculum</span>
      <h2 id="curriculumTitle" class="msp-h2" style="margin-inline:auto;max-width:26ch">8 modules, 80 hours, in the order that builds.</h2>
    </div>
    <div class="msp-services__grid s1-curric">
      <div class="msp-svc reveal">
        <span class="msp-svc__no">01</span>
        <div><h3>Module 1</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Cardiovascular</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">02</span>
        <div><h3>Module 2</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Pulmonary</span><span class="crs-tag">Renal</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">03</span>
        <div><h3>Module 3</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Gastroenterology</span><span class="crs-tag">Hepatology</span><span class="crs-tag">Nutrition</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">04</span>
        <div><h3>Module 4</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Endocrinology</span><span class="crs-tag">Hematology &amp; Oncology</span><span class="crs-tag">Screening &amp; Vaccination</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">05</span>
        <div><h3>Module 5</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Obstetrics &amp; Gynecology</span><span class="crs-tag">Surgery</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">06</span>
        <div><h3>Module 6</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Pediatrics</span><span class="crs-tag">Dermatology</span><span class="crs-tag">Medical Ethics</span><span class="crs-tag">Musculoskeletal &amp; Ortho</span><span class="crs-tag">Biostatistics</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">07</span>
        <div><h3>Module 7</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">Neurology</span><span class="crs-tag">Psychiatry</span></div></div>
      </div>
      <div class="msp-svc reveal">
        <span class="msp-svc__no">08</span>
        <div><h3>Module 8</h3><p style="margin-bottom:8px">10 hours of recorded instruction.</p><div><span class="crs-tag">CCS Practice Cases</span><span class="crs-tag">Pharmacology</span><span class="crs-tag">Microbiology</span><span class="crs-tag">Biochemistry &amp; General Pathology</span><span class="crs-tag">Risk Factors</span></div></div>
      </div>
    </div>
  </div>
</section>

<!-- ============== INSTRUCTOR ============== -->
<section class="msp-section" id="instructor" aria-labelledby="instructorTitle">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">Your instructor</span>
      <h2 id="instructorTitle" class="msp-h2" style="margin-inline:auto;max-width:26ch">Built by the world's most-followed USMLE expert.</h2>
    </div>
    <div class="s1-founder reveal">
      <div>
        <div class="s1-founder__photo">
          <img src="/assets/step-3-crash-course-enrollment/step-1-crash-course-picture.jpg" alt="Dr. Manik Madaan" />
        </div>
        <div class="s1-founder__name">Dr. Manik Madaan</div>
        <div class="s1-founder__meta">260 on Step 1 &middot; 271 on Step 2<br>700,000+ followers &middot; 17,000+ students taught</div>
      </div>
      <div class="s1-founder__copy">
        <p>I'm Dr. Manik Madaan, and this course is built from the same system that got me through all three Step exams myself.</p>
        <p>When I was preparing for Step&nbsp;3, I found the same problem every IMG runs into: endless resources, all labeled &ldquo;high-yield,&rdquo; and no clear signal on what the exam, or the CCS cases, actually rewards.</p>
        <p class="s1-founder__pull">Only about 20% of what's in the traditional resources actually moves the needle.</p>
        <p>The other 80% is outdated fluff that just slows you down, and Step&nbsp;3's two exam days punish anyone who hasn't built real stamina and pacing.</p>
        <p>So I built the course I wish I'd had: 80 hours, only what the NBME actually tests, with a full module dedicated to CCS, taught entirely by instructors who scored 270+ themselves.</p>
        <p>I designed every hour of this curriculum and recorded it with my mentor team, so you can study it on your own schedule and rewatch it as many times as you need before exam day.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============== HOW WE COMPARE ============== -->
<section class="msp-section" id="compare" aria-labelledby="compareTitle" style="background:var(--uw-surface-sunk);border-block:1px solid var(--uw-border)">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">How we compare</span>
      <h2 id="compareTitle" class="msp-h2" style="margin-inline:auto;max-width:26ch">Side by side, here's what actually sets this apart.</h2>
    </div>

    <div class="s1-compare reveal">
      <div class="s1-compare__head"><span></span><span>USMLE Wise</span><span>Other crash courses</span></div>

      <?php
      $s3_compare_rows = [
        ['2026 alignment', 'Rebuilt line by line for the 2026 syllabus, including dedicated CCS practice and longer chart-style stems', 'Often reuses older decks with partial updates'],
        ['Focus', '80 hours, zero fluff, only what the NBME repeatedly tests', 'Broad sweep, mixed yield, time dilution'],
        ['Teaching engine', 'Question-powered: NBME-style vignettes train knowledge and test-taking together', 'Lecture-heavy, QBank left for homework'],
        ['Instructors', '270+ scorers who reverse-engineered the patterns', 'Limited experience and credentials'],
        ['CCS prep', 'A full module of practice cases, order writing, and clock management', 'Often an afterthought, or skipped entirely'],
        ['Pass guarantee', 'Finish the course, don’t pass, full refund', 'No guarantee, or store credit only'],
        ['Reported outcomes', '20&ndash;40 point jumps on practice NBMEs', 'Modest gains over months'],
        ['Format', 'Recorded, lifetime access, study on your own schedule', 'Fixed live schedule across time zones'],
      ];
      foreach ($s3_compare_rows as $row): ?>
      <div class="s1-compare__row">
        <div class="s1-compare__feat"><?php echo $row[0]; ?></div>
        <div class="s1-compare__col s1-compare__col--us">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span><?php echo $row[1]; ?></span>
        </div>
        <div class="s1-compare__col s1-compare__col--others">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span><?php echo $row[2]; ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============== OFFER ============== -->
<section class="msp-section" id="offer" aria-labelledby="offerTitle">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">What you get</span>
      <h2 id="offerTitle" class="msp-h2" style="margin-inline:auto;max-width:26ch">Everything you need to pass, in one course.</h2>
    </div>

    <div class="s1-offer reveal">
      <div class="s1-offer__list">
        <div class="s1-offer__item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span class="s1-offer__item-name">80 hours of recorded teaching, covering every high-yield topic on the 2026 Step 3 syllabus</span>
        </div>
        <div class="s1-offer__item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span class="s1-offer__item-name">Lifetime access: watch anytime, including future updates</span>
        </div>
        <div class="s1-offer__item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span class="s1-offer__item-name">A full module on CCS, with practice cases, order writing, and clock management</span>
        </div>
        <div class="s1-offer__item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span class="s1-offer__item-name">Doubt-clearing support from mentors in the community, whenever you're stuck</span>
        </div>
        <div class="s1-offer__item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span class="s1-offer__item-name">The 2026 Step 3 Rapid Review notes, included</span>
        </div>
      </div>
      <div class="s1-offer__pay">
        <div class="s1-offer__price" id="s3-price">$199</div>
        <p class="s1-offer__price-note">One time &middot; Lifetime access</p>
        <p class="s1-offer__promo">Get $100 off with code <button type="button" class="s1-offer__code" data-promo-code="STEP100" aria-label="Apply promo code STEP100">STEP100</button></p>
        <a data-checkout class="btn btn--primary btn--xl" href="https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c" target="_blank" rel="noopener noreferrer" style="width:100%">Enroll Now</a>
        <form id="s3-promo-form" novalidate>
          <div class="s1-promo">
            <input id="s3-promo" class="s1-promo__input" type="text" maxlength="80" autocomplete="off" spellcheck="false" placeholder="Promo code" aria-label="Promo code" aria-describedby="s3-promo-result">
            <button type="submit" class="s1-promo__apply">Apply</button>
          </div>
          <p id="s3-promo-result" class="s1-promo__result" role="status" aria-live="polite">Have a promo code? Enter it above and press Apply.</p>
        </form>
        <div class="s1-offer__guarantee">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
          <span>Watch the first module risk-free. Finish the course and don't pass? Full refund.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============== STUDENT RESULTS ============== -->
<section class="msp-section" aria-labelledby="resultsTitle" style="background:var(--uw-surface-sunk);border-block:1px solid var(--uw-border);padding-inline:0">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center;margin-bottom:0">
      <span class="msp-eyebrow" style="justify-content:center">From our students</span>
      <h2 id="resultsTitle" class="msp-h2" style="margin-inline:auto;max-width:24ch;margin-bottom:0">Hear what our students are saying.</h2>
    </div>
  </div>

  <div class="s1-marquee-mask">
    <div class="s1-marquee-track">
      <?php
      $s3_marquee = ['drishiti-280-step-2.png','step-2-272.png','vamsi-step-2.jpg','jasmine-step-2-scored.png','umar-step-2-scored.jpg','vucha-jyothika-step-2-scored.jpg','step-2-scored-2.jpg','step-1-and-step-2-scored.jpg','step-2-scored-3.jpg','step-2-scored-5.png','step-2-scored.jpg','vyshnavi-step-2-scored.jpg','ali-step-2.jpg','rishab-step-1-scored.jpg','step-1-scored-11.png','shriya-step-1-scored.jpg','step-1-scored-baban.jpg','gehna-step-1-scored.jpg','sweta-step-1-scored.jpg','carmen-step-1-scored.png','pukhraj-step-1-scored.png','ruchika-step-1-scored-xponential.jpg','step-1-scored-12.png','step-1-scored-p.png'];
      foreach (array_merge($s3_marquee, $s3_marquee) as $img):
      ?><img src="/assets/step-3-crash-course-enrollment/<?php echo htmlspecialchars($img); ?>" alt="Student testimonial screenshot" loading="lazy"><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============== VIDEO REVIEWS ============== -->
<section class="msp-section" aria-labelledby="videosTitle">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">Watch their stories</span>
      <h2 id="videosTitle" class="msp-h2" style="margin-inline:auto;max-width:24ch">Hear it from students who passed.</h2>
    </div>
    <div class="s1-video-bento reveal">
      <div class="s1-video-bento__vertical">
        <button class="msp-video-trigger" data-ytid="SmDKOptBIV4" aria-label="Watch a student video review">
          <img src="https://i.ytimg.com/vi/SmDKOptBIV4/oardefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
          <span class="yt-play">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg>
          </span>
        </button>
      </div>
      <div class="s1-video-bento__col">
        <button class="msp-video-trigger" data-ytid="5qnypeUipdE" aria-label="Watch a student video review">
          <img src="https://i.ytimg.com/vi/5qnypeUipdE/hqdefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
          <span class="yt-play">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg>
          </span>
        </button>
        <button class="msp-video-trigger" data-ytid="yljBSeYYx6s" aria-label="Watch a student video review">
          <img src="https://i.ytimg.com/vi/yljBSeYYx6s/hqdefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
          <span class="yt-play">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg>
          </span>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Video lightbox: orientation-aware, so a vertical Short plays tall
     instead of being letterboxed into a 16:9 frame. -->
<div class="msp-lightbox" id="s1Lightbox" role="dialog" aria-modal="true" aria-label="Student video review" hidden>
  <button class="msp-lightbox__close" aria-label="Close video">&times;</button>
  <div class="msp-lightbox__frame" id="s1LightboxFrame">
    <iframe id="s1LightboxIframe" src="" allow="autoplay; fullscreen" allowfullscreen frameborder="0" title="Student video review"></iframe>
  </div>
</div>
<script>
(function () {
  var VERTICAL_IDS = ['SmDKOptBIV4'];
  document.addEventListener('DOMContentLoaded', function () {
    var lightbox = document.getElementById('s1Lightbox');
    var frame = document.getElementById('s1LightboxFrame');
    var iframe = document.getElementById('s1LightboxIframe');
    if (!lightbox || !frame || !iframe) return;

    function open(ytid) {
      frame.classList.toggle('is-vertical', VERTICAL_IDS.indexOf(ytid) !== -1);
      iframe.src = 'https://www.youtube.com/embed/' + ytid + '?autoplay=1&rel=0';
      lightbox.removeAttribute('hidden');
      lightbox.focus();
    }
    function close() {
      iframe.src = '';
      lightbox.setAttribute('hidden', '');
    }
    document.querySelectorAll('.s1-video-bento .msp-video-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () { open(btn.dataset.ytid); });
    });
    lightbox.querySelector('.msp-lightbox__close').addEventListener('click', close);
    lightbox.addEventListener('click', function (e) { if (e.target === lightbox) close(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !lightbox.hasAttribute('hidden')) close();
    });
  });
})();
</script>

<!-- ============== EXAM STORIES ============== -->
<?php $storyGroup = 'exam'; $storyLightbox = true; include $_SERVER['DOCUMENT_ROOT'] . '/partials/story-carousel.php'; ?>

<!-- ============== FAQ ============== -->
<section class="msp-section" id="faq" aria-labelledby="faqTitle" style="background:var(--uw-surface-sunk);border-block:1px solid var(--uw-border)">
  <div class="msp-wrap">
    <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
      <span class="msp-eyebrow" style="justify-content:center">Questions, answered</span>
      <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto;max-width:22ch">Frequently asked questions</h2>
    </div>

    <div class="accordion accordion--faq s1-faq reveal">
      <div class="accordion__item">
        <button class="accordion__head" type="button">What exactly happens if I don't pass?</button>
        <div class="accordion__body">Email us your score report and we issue a full refund. No store credit, no fine print.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">Is this live or self-paced?</button>
        <div class="accordion__body">100% self-paced. Every lesson is pre-recorded, so you get instant access the moment you enroll and can pause, rewind, or rewatch as often as you need. There's no cohort to wait for. Prefer live teaching? We also run <a href="/step-3-live-crash-course">live cohorts</a> periodically.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">I'm an IMG preparing from outside the US. Is this suitable for me?</button>
        <div class="accordion__body">Yes. IMGs are a significant part of the room, and the mentors teaching you took the same route.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">I'm a US MD or DO. Is this suitable for me?</button>
        <div class="accordion__body">Yes. The medicine is taught at the level the 2026 exam tests it, and the test-taking work is where most US MDs pick up their last 10 points.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">I'm a retaker. Is this suitable for me?</button>
        <div class="accordion__body">Yes, and retakers are a significant part of the room. Repeat attempts usually come down to gaps in fundamentals, testing strategy under time pressure, and not knowing how the exam has changed. All three are exactly what this course covers.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">What actually changed on Step 3 in 2026?</button>
        <div class="accordion__body">The blueprint shifted weight toward longer chart-style stems, ethics and communication items, patient safety and quality, and pattern recognition over isolated fact recall. We rebuilt the curriculum line by line for the current weighting.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">Do I need UWorld or Amboss alongside this course?</button>
        <div class="accordion__body">UWorld is still the gold-standard QBank for Step 3, and we recommend it. The crash course is the high-yield spine, UWorld is your application practice.</div>
      </div>
      <div class="accordion__item">
        <button class="accordion__head" type="button">How long do I have access?</button>
        <div class="accordion__body">Lifetime. You pay once and keep access, including every future update to the 2026 and later blueprints.</div>
      </div>
    </div>
  </div>
</section>

<!-- ============== FINAL CTA ============== -->
<section class="s1-cta-wrap">
  <div class="msp-wrap">
    <div class="s1-cta-card reveal" aria-labelledby="ctaTitle">
      <h2 id="ctaTitle" class="msp-h2">Ready to build the score you're proud of?</h2>
      <p class="msp-sub">Enroll today and get instant access to all 8 modules, the Rapid Review notes, and a full module dedicated to CCS.</p>
      <div class="msp-cta-row">
        <a data-checkout class="btn btn--primary btn--xl" href="https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c" target="_blank" rel="noopener noreferrer">Enroll Now</a>
        <a class="btn btn--outline btn--xl" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

</main>

<script>
(function () {
  // Promo code: STEP100 takes $100 off and pre-fills the code at Stripe checkout,
  // on every Enroll button. The code itself must exist in Stripe (same as the
  // standalone Step 3 page).
  var STRIPE = 'https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c';
  var DEFAULT_MSG = 'Have a promo code? Enter it above and press Apply.';
  var form = document.getElementById('s3-promo-form');
  var input = document.getElementById('s3-promo');
  var msg = document.getElementById('s3-promo-result');
  var priceEl = document.getElementById('s3-price');
  if (!form || !input || !msg) return;
  // The price shown on the page is the starting point; the code takes $100 off it.
  var BASE = priceEl ? parseInt(priceEl.textContent.replace(/[^0-9]/g, ''), 10) || 0 : 0;
  function setApplied(on) {
    if (priceEl && BASE) priceEl.textContent = '$' + (on ? BASE - 100 : BASE);
    var url = on ? STRIPE + '?prefilled_promo_code=STEP100' : STRIPE;
    document.querySelectorAll('[data-checkout]').forEach(function (a) { a.setAttribute('href', url); });
  }
  function say(text, cls) {
    msg.textContent = text;
    msg.className = 's1-promo__result' + (cls ? ' ' + cls : '');
  }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var code = input.value.trim().toUpperCase();
    input.value = code;
    if (code === 'STEP100') { setApplied(true); say('STEP100 applied. You save $100' + (BASE ? ': total $' + (BASE - 100) : '') + '. Applied at checkout.', 'is-ok'); }
    else { setApplied(false); say(code ? "That code isn't valid." : 'Enter a promo code.', 'is-bad'); }
  });
  input.addEventListener('input', function () {
    // Editing the field un-applies the code until Apply is pressed again.
    setApplied(false);
    say(DEFAULT_MSG, '');
  });
})();
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/course-pay.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
