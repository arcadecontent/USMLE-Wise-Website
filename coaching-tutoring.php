<?php
$pageTitle = "1:1 Tutoring | USMLE Wise";
$pageDescription = "USMLE 1:1 Tutoring. Coming soon.";
$canonical = "https://usmlewise.com/coaching-tutoring";
$bodyClass = "msp";
$stylesheets = [
    "/styles/coaching.css",
    "/styles/testimonial-wall.css"
];
$scripts = [
    "/js/coaching.js",
    "/js/testimonial-wall.js"
];
include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<style>
      /* ---- page sections ---- */
      .pg-about { background: var(--uw-surface-sunk); border-block: 1px solid var(--uw-border); }
      .pg-feat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: clamp(20px, 3vw, 36px);
        margin-top: clamp(40px, 5vw, 60px);
      }
      .pg-feat { display: flex; flex-direction: column; gap: 10px; }
      .pg-feat__icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: var(--uw-blue-50); display: grid; place-items: center;
        color: var(--uw-blue-600); flex-shrink: 0;
      }
      .pg-feat__title { font-size: var(--fs-md); font-weight: 600; color: var(--uw-ink-900); margin: 0; }
      .pg-feat__body { font-size: var(--fs-base); color: var(--uw-ink-600); line-height: 1.65; margin: 0; text-wrap: pretty; }
      .pg-cta-wrap { padding-block: clamp(72px, 9vw, 120px); }
      .pg-cta-card {
        background: #08111f;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: clamp(20px, 2.4vw, 28px);
        box-shadow: var(--shadow-lg);
        padding: clamp(48px, 6vw, 80px) clamp(32px, 5vw, 72px);
        text-align: center;
      }
      .pg-cta-card .msp-eyebrow { display: block; text-align: center; }
      .pg-cta-card .msp-h2 { color: #fff; text-align: center; max-width: 20ch; margin-inline: auto; margin-bottom: 0; }
      .pg-cta-card .msp-sub { color: rgba(255,255,255,.65); max-width: 54ch; margin-inline: auto; margin-top: clamp(14px,2vw,20px); text-align: center; }
      .pg-cta-card .msp-cta-row { justify-content: center; margin-inline: auto; margin-top: clamp(28px, 4vw, 44px); }
      .pg-cta-card .btn--outline {
        border-color: rgba(255,255,255,.4) !important;
        color: #fff !important;
        background: transparent !important;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
      }
      .pg-cta-card .btn--outline:hover {
        background: #fff !important;
        border-color: #fff !important;
        color: #08111f !important;
        box-shadow: 0 8px 24px rgba(255,255,255,0.12) !important;
      }
      @media (max-width: 640px) { .pg-feat-grid { grid-template-columns: 1fr 1fr; } }
      @media (max-width: 400px) { .pg-feat-grid { grid-template-columns: 1fr; } }
    </style>

<main>

    <!-- HERO -->
    <section class="msp-hero" aria-labelledby="heroTitle">
      <div class="msp-wrap msp-hero__grid">
        <div class="msp-hero__copy reveal">
                    <h1 id="heroTitle" class="msp-h1">Personalised guidance every step of the&nbsp;way.</h1>
          <p class="msp-lede">For students who want individualised support, our One-on-One Mentoring program offers tailored coaching throughout your entire preparation journey — so you never have to navigate it alone.</p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a Free Guidance Call</a>
            <a class="btn btn--outline btn--xl" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
          </div>
        </div>
        <div class="msp-hero__frame-wrap reveal">
          <div class="msp-hero__frame msp-hero__frame--type msp-hero__frame--photo">
            <picture>
              <source srcset="/assets/Photos/tutoring-mentors-tablet.webp" type="image/webp">
              <img src="/assets/Photos/tutoring-mentors-tablet.jpg" alt="Two doctors in white coats reviewing a scan together on a tablet" fetchpriority="high" decoding="async" style="object-position: center 35%" />
            </picture>
            <span class="msp-hero__type-name">1:1<br>Tutoring</span>
            <span class="msp-hero__type-sub">Done-with-you</span>
          </div>
        </div>
      </div>
      <div class="msp-bar msp-wrap" aria-label="Track record">
        <div class="msp-bar__inner">
          <div class="msp-stat reveal"><b data-count="99.3" data-suffix="%" data-decimal="1">99.3%</b><span>Pass rate</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="12000" data-suffix="+" data-comma>12,000+</b><span>Students trained</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="260" data-suffix="+">260+</b><span>Avg. mentor score</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b>20–40</b><span>Point jumps on practice NBMEs</span></div>
        </div>
      </div>
    </section>

    <!-- WHAT IT IS -->
    <section class="msp-section pg-about" aria-labelledby="aboutTitle">
      <div class="msp-wrap">
        <div class="msp-head msp-head--stacked reveal">
          <h2 id="aboutTitle" class="msp-h2">How it works</h2>
          <p class="msp-sub" style="text-wrap:balance">You get a dedicated mentor who builds a study timetable around your schedule, checks in with you every week, and adjusts the plan as you go until exam day.</p>
        </div>
        <div class="pg-feat-grid">
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="map" width="20" height="20"></i></div>
            <p class="pg-feat__title">Personal study plan</p>
            <p class="pg-feat__body">A timetable built around your schedule, strengths and weak spots, not a generic template.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="bar-chart-2" width="20" height="20"></i></div>
            <p class="pg-feat__title">Accountability</p>
            <p class="pg-feat__body">Weekly check-ins keep you on track, even when motivation dips.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="hand-helping" width="20" height="20"></i></div>
            <p class="pg-feat__title">Full guidance</p>
            <p class="pg-feat__body">Help with everything from your timetable to your test strategy.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="refresh-cw" width="20" height="20"></i></div>
            <p class="pg-feat__title">Flexible support</p>
            <p class="pg-feat__body">Your plan changes as you do: more practice questions, deeper theory, or help with exam anxiety.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="award" width="20" height="20"></i></div>
            <p class="pg-feat__title">Experienced mentors</p>
            <p class="pg-feat__body">Your mentor is a physician who scored 260+ on the same exam you are preparing for.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="shield-check" width="20" height="20"></i></div>
            <p class="pg-feat__title">Confidence</p>
            <p class="pg-feat__body">Steady support so you go into exam day prepared and never study alone.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ============== STUDENT RESULTS (shared wall: data/coaching-testimonials.php) ============== -->
    <?php $twProgram = 'tutoring'; include $_SERVER['DOCUMENT_ROOT'] . '/partials/testimonial-wall.php'; ?>

    <!-- WHY IT WORKS -->
    <section class="msp-section" aria-labelledby="whyTitle">
      <div class="msp-wrap">
        <div class="msp-head msp-head--stacked reveal">
          <h2 id="whyTitle" class="msp-h2">Why USMLE Wise</h2>
          <p class="msp-sub" style="text-wrap:balance">Mentors who have taken these exams, and a clear next step after every session.</p>
        </div>
        <div class="pg-feat-grid">
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="compass" width="20" height="20"></i></div>
            <p class="pg-feat__title">Matched to you</p>
            <p class="pg-feat__body">We pair you with the right mentor for your exam, your timeline and your goals.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="zap" width="20" height="20"></i></div>
            <p class="pg-feat__title">A clear next step</p>
            <p class="pg-feat__body">Every session ends with a clear next step, so you never leave a call wondering what to do.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="graduation-cap" width="20" height="20"></i></div>
            <p class="pg-feat__title">Beyond the exam</p>
            <p class="pg-feat__body">We also help with residency Match, research and clinical rotations when you are ready.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <!-- ============== EXAM STORIES ============== -->
    <?php $storyGroup = 'coaching'; $storyLightbox = true; include $_SERVER['DOCUMENT_ROOT'] . '/partials/story-carousel.php'; ?>

    <section class="pg-cta-wrap">
      <div class="msp-wrap">
        <div class="pg-cta-card reveal" aria-labelledby="ctaTitle">
          <h2 id="ctaTitle" class="msp-h2">You don't have to figure this out alone.</h2>
          <p class="msp-sub">Book a free guidance call and we'll match you with the right mentor for your exam, your timeline, and your goals.</p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a Free Guidance Call</a>
            <a class="btn btn--outline btn--xl" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
