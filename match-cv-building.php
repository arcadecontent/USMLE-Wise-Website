<?php
$pageTitle = "CV Building Strategy: Build Your Residency Profile Early | USMLE Wise";
$pageDescription = "Plan and build the experiences that fill your residency application: research grants, volunteering, leadership, conferences and rotations, matched to your specialty. $4,000.";
$canonical = "https://usmlewise.com/match-cv-building";
$bodyClass = "msp";
$stylesheets = [
    "/styles/match.css"
];
$scripts = [
    "/js/match.js"
];
include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<style>
      /* ---- page sections ---- */
      .pg-about { background: var(--uw-surface-sunk); border-block: 1px solid var(--uw-border); }
      .pg-feat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: clamp(20px, 3vw, 36px);
        margin-top: clamp(40px, 5vw, 60px);
      }
      .pg-feat {
        display: flex; flex-direction: column; gap: 10px;
        border: 1px solid var(--uw-border);
        border-radius: clamp(14px, 1.8vw, 20px);
        padding: clamp(24px, 3vw, 36px);
      }
      .pg-feat:last-child:nth-child(odd) { grid-column: 1 / -1; }
      .pg-feat__icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: var(--uw-blue-50); display: grid; place-items: center;
        color: var(--uw-blue-600); flex-shrink: 0;
      }
      .pg-feat__title { font-size: var(--fs-md); font-weight: 600; color: var(--uw-ink-900); margin: 0; }
      .pg-feat__body { font-size: var(--fs-base); color: var(--uw-ink-600); line-height: 1.65; margin: 0; }
      /* competencies: three cards on the sunk band */
      .pg-comp-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: clamp(16px, 2.4vw, 28px);
        margin-top: clamp(40px, 5vw, 60px);
      }
      .pg-comp {
        background: var(--uw-surface);
        border: 1px solid var(--uw-border);
        border-radius: clamp(14px, 1.8vw, 20px);
        padding: clamp(22px, 2.6vw, 32px);
      }
      .pg-comp__label {
        display: block;
        font-family: var(--font-mono);
        font-size: var(--fs-xs);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--uw-red-500);
        margin-bottom: 10px;
      }
      .pg-comp__title { font-size: var(--fs-md); font-weight: 600; color: var(--uw-ink-900); margin: 0 0 8px; }
      .pg-comp__body { font-size: var(--fs-base); color: var(--uw-ink-600); line-height: 1.65; margin: 0; }
      /* worked example */
      .pg-example {
        max-width: 860px;
        margin: clamp(32px, 4vw, 48px) auto 0;
        background: var(--uw-blue-50);
        border-left: 4px solid var(--uw-blue-500);
        border-radius: 12px;
        padding: clamp(18px, 2.4vw, 26px) clamp(20px, 2.8vw, 32px);
      }
      .pg-example b { color: var(--uw-ink-900); font-weight: 600; }
      .pg-example p { margin: 0; font-size: var(--fs-base); line-height: 1.65; color: var(--uw-ink-700); }
      /* pricing: single-row .msp-tier */
      .pg-fee { max-width: 860px; margin: clamp(40px, 5vw, 60px) auto 0; }
      .pg-tier__price-unit {
        font-family: var(--font-sans);
        font-size: var(--fs-14);
        font-weight: 400;
        letter-spacing: 0;
        color: var(--uw-ink-500);
      }
      /* FAQ */
      .pg-faq__accordion { max-width: 760px; margin: clamp(40px, 5vw, 60px) auto 0; }
      /* CTA card */
      .pg-cta-wrap { padding-block: clamp(72px, 9vw, 120px); }
      .pg-cta-card {
        background: #08111f;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: clamp(20px, 2.4vw, 28px);
        box-shadow: var(--shadow-lg);
        padding: clamp(48px, 6vw, 80px) clamp(32px, 5vw, 72px);
        text-align: center;
      }
      .pg-cta-card .msp-eyebrow { display: block; text-align: center; }
      .pg-cta-card .msp-h2 { color: #fff; text-align: center; max-width: 22ch; margin-inline: auto; margin-bottom: 0; }
      .pg-cta-card .msp-sub { color: rgba(255,255,255,.65); max-width: 54ch; margin-inline: auto; margin-top: clamp(14px,2vw,20px); text-align: center; }
      .pg-cta-card .msp-cta-row { justify-content: center; margin-inline: auto; margin-top: clamp(28px,4vw,44px); }
      .pg-cta-card .btn--outline {
        border-color: rgba(255,255,255,.4) !important; color: #fff !important; background: transparent !important;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
      }
      .pg-cta-card .btn--outline:hover {
        background: #fff !important; border-color: #fff !important; color: #08111f !important;
        box-shadow: 0 8px 24px rgba(255,255,255,0.12) !important;
      }
      @media (max-width: 900px) { .pg-comp-grid { grid-template-columns: 1fr; } }
      @media (max-width: 640px) { .pg-feat-grid { grid-template-columns: 1fr; } }
    </style>

<main>

    <!-- HERO -->
    <section class="msp-hero" aria-labelledby="heroTitle">
      <div class="msp-wrap msp-hero__grid">
        <div class="msp-hero__copy reveal">
          <h1 id="heroTitle" class="msp-h1">Your application is built years before you write it.</h1>
          <p class="msp-lede">Programs read more than your scores. They read the experiences behind them: the research, the service, the leadership. We help you choose and build those experiences early enough to matter, matched to the specialty you want, so your application tells one clear story.</p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a Free Guidance Call</a>
            <a class="btn btn--outline btn--xl" href="/match">Back to Match</a>
          </div>
        </div>
        <div class="msp-hero__frame-wrap reveal">
          <div class="msp-hero__frame msp-hero__frame--type msp-hero__frame--photo msp-hero__frame--1" role="img" aria-label="CV Building Strategy">
            <picture>
              <source srcset="/assets/Photos/live-crash-course-student-studying.webp" type="image/webp">
              <img src="/assets/Photos/live-crash-course-student-studying.jpg" alt="" width="1200" height="1600" fetchpriority="high" decoding="async" style="object-position: center top" />
            </picture>
            <span class="msp-hero__type-kicker">Match</span>
            <span class="msp-hero__type-name">CV<br>Building<br>Strategy</span>
            <span class="msp-hero__type-sub">Build your profile before you apply</span>
          </div>
        </div>
      </div>
      <div class="msp-bar msp-wrap" aria-label="Track record">
        <div class="msp-bar__inner">
          <div class="msp-stat reveal"><b data-count="300" data-suffix="+">300+</b><span>Graduates matched</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="10" data-suffix="+">10+</b><span>Specialties successfully matched</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="4.9" data-decimal="1">4.9</b><span>Average mentor rating</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="16" data-suffix="+">16+</b><span>Countries represented</span></div>
        </div>
      </div>
    </section>

    <!-- MATCHED AT -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/matched-ticker.php'; ?>

    <!-- PROBLEM FRAMING -->
    <section class="msp-section pg-about" aria-labelledby="problemTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">The problem</span>
          <h2 id="problemTitle" class="msp-h2">Most students plan their exams. Few plan their experiences.</h2>
          <p class="msp-sub">ERAS lets you list up to 10 experiences and mark up to three as the most meaningful. Clinical electives and an internship can fill about half of them. The rest is wide open, and it is where an application either shows a clear story or a scattered list. Start early and you have time to build something real. Start late and all that is left is reframing whatever you happened to do.</p>
        </div>
      </div>
    </section>

    <!-- WHAT'S INCLUDED -->
    <section class="msp-section" aria-labelledby="featuresTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">What's included</span>
          <h2 id="featuresTitle" class="msp-h2">A profile plan built around your specialty, not a checklist.</h2>
          <p class="msp-sub">CV Building Strategy covers the parts of your application that exam prep and clinical rotations do not: what you do outside the classroom, and why it fits the specialty you are aiming for.</p>
        </div>
        <div class="pg-feat-grid">
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="compass" width="20" height="20"></i></div>
            <p class="pg-feat__title">Specialty strategy</p>
            <p class="pg-feat__body">Every paper topic, volunteering role and rotation is chosen to help you in the specialty you want, with a backup specialty kept in view. Each field looks for a different kind of fit, so the plan starts there.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="award" width="20" height="20"></i></div>
            <p class="pg-feat__title">Grants and scholarships</p>
            <p class="pg-feat__body">We pick a topic that fits what each fund has supported, write the proposal and protocol with you, and prepare the submission. For students in India, that includes the ICMR, MedEngage and RGHS research scholarships. Where a local faculty sign-off is required, we plan for it.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="heart-handshake" width="20" height="20"></i></div>
            <p class="pg-feat__title">Volunteering and advocacy</p>
            <p class="pg-feat__body">Long-term volunteering with US patient organizations we work with, done fully remotely: patient pamphlets, explainers and advocacy working groups. It gives you a lasting experience and a network of physicians and advocates.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="users" width="20" height="20"></i></div>
            <p class="pg-feat__title">Leadership</p>
            <p class="pg-feat__body">We help you recognize and frame the leadership you already have, from student societies to team captaincy, so it shows the qualities programs look for.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="presentation" width="20" height="20"></i></div>
            <p class="pg-feat__title">Posters and conferences</p>
            <p class="pg-feat__body">We point you to abstract and poster competitions and to conference travel grants, and help you prepare your poster and run mock presentations until you are ready to present.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="network" width="20" height="20"></i></div>
            <p class="pg-feat__title">Networking</p>
            <p class="pg-feat__body">Introductions through our network of physicians and researchers, with each opportunity weighed against your goals before you commit your time, and a priority on US-based options.</p>
          </div>
          <div class="pg-feat reveal">
            <div class="pg-feat__icon"><i data-lucide="calendar-range" width="20" height="20"></i></div>
            <p class="pg-feat__title">Rotation planning</p>
            <p class="pg-feat__body">We plan your clinical electives around your specialty and your timeline, so the rotations connect to the rest of your profile instead of standing alone.</p>
          </div>
        </div>
        <div class="pg-example reveal">
          <p><b>An example.</b> A neurology applicant often needs to show they can work with patients whose prognosis is poor. Volunteering in long-term care, a research project on the same patients and a rotation in the same setting all point the same way. That is what we mean by a specialty-fit profile.</p>
        </div>
      </div>
    </section>

    <!-- WHAT PROGRAMS LOOK FOR -->
    <section class="msp-section pg-about" aria-labelledby="compTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">What programs look for</span>
          <h2 id="compTitle" class="msp-h2">Six competencies. Your experiences are the evidence.</h2>
          <p class="msp-sub">US residency programs train and evaluate residents against the six ACGME core competencies, so your application is the first place they look for early signs of each one.</p>
        </div>
        <div class="pg-comp-grid">
          <div class="pg-comp reveal">
            <span class="pg-comp__label">Patient care &amp; medical knowledge</span>
            <p class="pg-comp__title">Your rotations and your exams</p>
            <p class="pg-comp__body">Clinical electives show how you care for patients, and your exam results show what you know.</p>
          </div>
          <div class="pg-comp reveal">
            <span class="pg-comp__label">Communication &amp; professionalism</span>
            <p class="pg-comp__title">Your service and your leadership</p>
            <p class="pg-comp__body">Long-term volunteering, advocacy and leadership roles show how you work with people over time.</p>
          </div>
          <div class="pg-comp reveal">
            <span class="pg-comp__label">Learning &amp; systems of care</span>
            <p class="pg-comp__title">Your research and projects</p>
            <p class="pg-comp__body">Research and improvement projects show practice-based learning and how well you understand the systems care happens in.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="msp-section" aria-labelledby="processTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">How it works</span>
          <h2 id="processTitle" class="msp-h2">From where you are now to an application with a story.</h2>
        </div>
        <ol class="msp-steps">
          <li class="msp-step reveal">
            <div class="msp-step__marker" aria-hidden="true"></div>
            <div class="msp-step__content">
              <span class="msp-step__ghost" aria-hidden="true">01</span>
              <span class="msp-step__label">Step 01</span>
              <h3>Audit your profile</h3>
              <p>We look at your year of training, specialty interest, what you have already done and how much time your schedule really allows.</p>
            </div>
          </li>
          <li class="msp-step reveal">
            <div class="msp-step__marker" aria-hidden="true"></div>
            <div class="msp-step__content">
              <span class="msp-step__ghost" aria-hidden="true">02</span>
              <span class="msp-step__label">Step 02</span>
              <h3>Plan the experiences</h3>
              <p>We choose which experiences to build and in what order, matched to your specialty and spaced around your exams.</p>
            </div>
          </li>
          <li class="msp-step reveal">
            <div class="msp-step__marker" aria-hidden="true"></div>
            <div class="msp-step__content">
              <span class="msp-step__ghost" aria-hidden="true">03</span>
              <span class="msp-step__label">Step 03</span>
              <h3>Build with a mentor</h3>
              <p>You do the work with guidance: grant proposals, volunteering, posters, introductions and rotation choices.</p>
            </div>
          </li>
          <li class="msp-step reveal">
            <div class="msp-step__marker" aria-hidden="true"></div>
            <div class="msp-step__content">
              <span class="msp-step__ghost" aria-hidden="true">04</span>
              <span class="msp-step__label">Step 04</span>
              <h3>Apply with evidence</h3>
              <p>By application season you have a coherent story and real work behind it, ready for your <a href="/match-eras-cv">ERAS CV</a> and personal statement.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- PROGRAM FEE -->
    <section class="msp-section" aria-labelledby="feeTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">Program fee</span>
          <h2 id="feeTitle" class="msp-h2">One program, built around you.</h2>
        </div>
        <div class="pg-fee">
          <div class="msp-pricing__rows reveal">
            <div class="msp-tier">
              <div class="msp-tier__info">
                <span class="msp-tier__name">CV Building Strategy</span>
                <div class="msp-tier__price">$4,000</div>
                <p class="msp-tier__sub">A personalized plan, shaped around your stage of training, your specialty and how much time you have. We map it with you on a free call.</p>
                <a class="btn btn--primary btn--sm" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Get Started</a>
              </div>
              <ul class="msp-tier__features">
                <li>A personalized profile roadmap</li>
                <li>Specialty-fit experience planning</li>
                <li>Grant proposals prepared with you</li>
                <li>Volunteering with US patient organizations</li>
                <li>Poster and presentation coaching</li>
                <li>Introductions through our network</li>
                <li>Rotation planning</li>
              </ul>
            </div>
          </div>
          <p class="msp-pricing__note">Want research built into your plan? Pair this with <a href="/research-catalyst">Research Catalyst</a>. See our <a href="/refund-policy">Refund &amp; Guarantee Policy</a> for how refunds are handled.</p>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="msp-section pg-about" id="faq" aria-labelledby="faqTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
          <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto;max-width:none;text-wrap:balance">Your questions, answered.</h2>
        </div>
        <div class="pg-faq__accordion accordion accordion--faq reveal">
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              When should I start?
            </button>
            <div class="accordion__body">
              As early as you can. Experiences such as long-term volunteering, a research project or a grant application take months to build, and some funding has eligibility windows tied to your year of training. Starting in the preclinical years gives you the most room, but the plan is useful at any stage.
            </div>
          </div>
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              How is this different from ERAS CV?
            </button>
            <div class="accordion__body">
              <a href="/match-eras-cv">ERAS CV</a> rebuilds the document you submit, line by line, from the experiences you already have. CV Building Strategy is the step before: it decides which experiences you should build, and helps you build them. Most students use CV Building early and ERAS CV when they are ready to apply.
            </div>
          </div>
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              Does it include research?
            </button>
            <div class="accordion__body">
              CV Building plans where research fits in your profile and prepares grant proposals. Carrying out a research project and writing the paper is done through our research programs, such as <a href="/research-catalyst">Research Catalyst</a>, and the two work well together.
            </div>
          </div>
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              Do I need to be in the United States to volunteer?
            </button>
            <div class="accordion__body">
              No. The patient-organization work we arrange is fully remote, through online meetings, working groups and projects you can do from anywhere.
            </div>
          </div>
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              Do you guarantee grants, awards or a Match?
            </button>
            <div class="accordion__body">
              No. Grants, awards, conference acceptance and the Match are decided by other people and organizations. What we control is the quality of the plan and of your proposals, and how well each experience fits the specialty you are aiming for.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="pg-cta-wrap">
      <div class="msp-wrap">
        <div class="pg-cta-card reveal" aria-labelledby="ctaTitle">
          <h2 id="ctaTitle" class="msp-h2">Start building your profile.</h2>
          <p class="msp-sub">Book a free guidance call and we will map the experiences that fit your specialty and your schedule.</p>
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
