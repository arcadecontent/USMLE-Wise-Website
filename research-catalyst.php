<?php
$pageTitle = "Research Catalyst — 12-Month Publication Mentorship | USMLE Wise";
$pageDescription = "A dedicated 12-month research mentorship for residency applicants. From topic selection to accepted publication, guided by an expert mentor every step of the way.";
$canonical = "https://usmlewise.com/research-catalyst";
$bodyClass = "msp";
$stylesheets = [
    "/styles/research-catalyst.css",
    "/styles/blog.css",
    "/styles/awards-carousel.css"
];
$scripts = [
    "/js/research-catalyst.js",
    "/js/awards-carousel.js"
];
include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main>

<!-- ============== HERO ============== -->
      <section class="msp-hero" aria-labelledby="heroTitle">
        <div class="msp-wrap msp-hero__grid">
          <div class="msp-hero__copy reveal">
            <h1 id="heroTitle" class="msp-h1">From your first idea<br>to your first <span class="msp-h1__accent">publication.</span></h1>
            <p class="msp-lede">A dedicated 12-month research mentorship &mdash; from topic selection to accepted manuscript, with an expert mentor alongside you every step.</p>
            <div class="msp-cta-row">
              <a class="btn btn--primary btn--xl" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a Free Call</a>
              <a class="btn btn--outline btn--xl" href="#curriculum">
                View curriculum
                <i data-lucide="arrow-down" class="ic-arrow" width="16" height="16"></i>
              </a>
            </div>
          </div>

          <div class="msp-hero__frame-wrap">
            <div class="msp-hero__frame reveal">
              <picture>
                <source srcset="/assets/Photos/research-presenter-speaking.webp" type="image/webp">
                <img src="/assets/Photos/research-presenter-speaking.jpg" alt="Presenter in a beige blazer speaking into a microphone in front of a screen" width="1200" height="1368" fetchpriority="high" decoding="async" />
              </picture>
              <div class="msp-hero__caption">
                <span>
                  <b>Oral presentation by Muhammad Barakat</b>
                  <small>Cross-sectional study</small>
                </span>
              </div>
            </div>
            <div class="msp-float-note" aria-hidden="true">
              <span class="msp-float-note__num">95<small>%</small></span>
              <span class="msp-float-note__label">Match rate</span>
              <span class="msp-float-note__sub">340+ students &middot; 4.9 rating</span>
            </div>
          </div>

        </div>

        <div class="msp-bar msp-wrap" aria-label="Track record">
          <div class="msp-bar__inner">
            <div class="msp-stat reveal">
              <b data-count="90" data-suffix="+">90+</b>
              <span>Students &amp; professionals guided</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b data-count="30" data-suffix="+">30+</b>
              <span>Publications &amp; presentations</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b data-count="10" data-suffix="+">10+</b>
              <span>Active projects running</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b data-count="65" data-suffix="+">65+</b>
              <span>Projects mentored</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== WHY IT'S HARD ============== -->
      <section class="msp-section rc-problems" aria-labelledby="problemsTitle">
        <div class="msp-wrap">
          <div class="rc-problems__head reveal">
            <span class="msp-eyebrow">Why research stays on the to-do list</span>
            <h2 id="problemsTitle" class="msp-h2">The four walls most applicants hit.</h2>
          </div>
          <div class="rc-problems__grid">
            <div class="rc-problem rc-problem--blue reveal">
              <div class="rc-problem__icon-wrap">
                <i data-lucide="graduation-cap" width="22" height="22"></i>
              </div>
              <span class="rc-problem__num">01</span>
              <h3 class="rc-problem__head">The mentorship gap</h3>
              <p>Top researchers are too busy to teach. Those with time often lack the high-impact experience you need to learn from.</p>
            </div>
            <div class="rc-problem rc-problem--amber reveal">
              <div class="rc-problem__icon-wrap">
                <i data-lucide="clock-alert" width="22" height="22"></i>
              </div>
              <span class="rc-problem__num">02</span>
              <h3 class="rc-problem__head">The free labor trap</h3>
              <p>Unpaid observer positions come with zero guidance. You do basic tasks with no clear path to a meaningful publication.</p>
            </div>
            <div class="rc-problem rc-problem--slate reveal">
              <div class="rc-problem__icon-wrap">
                <i data-lucide="waypoints" width="22" height="22"></i>
              </div>
              <span class="rc-problem__num">03</span>
              <h3 class="rc-problem__head">Scattered effort, no output</h3>
              <p>Without a clear strategy, projects start but don't finish. Months pass with nothing on the CV to show for it.</p>
            </div>
            <div class="rc-problem rc-problem--teal reveal">
              <div class="rc-problem__icon-wrap">
                <i data-lucide="book-open-text" width="22" height="22"></i>
              </div>
              <span class="rc-problem__num">04</span>
              <h3 class="rc-problem__head">Skills no one taught you</h3>
              <p>Medical school doesn't cover study design, scientific writing, or journal submission. You're left to figure it out on your own.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== WHO IT'S FOR ============== -->
      <section class="msp-section rc-for-whom" aria-labelledby="forWhomTitle">
        <div class="msp-wrap">
          <div class="rc-for-whom__inner">
            <div class="rc-for-whom__copy reveal">
              <span class="msp-eyebrow">Best for</span>
              <h2 id="forWhomTitle" class="msp-h2">Built for applicants who are serious about research.</h2>
              <p class="msp-lede">
                Students who want a long-term, specialty-focused research strategy &mdash; and a CV
                that reflects meaningful, published scholarly work before ERAS opens.
              </p>
            </div>
            <ol class="rc-for-whom__list">
              <li class="reveal">
                <span class="rc-whom-num">01</span>
                <span class="rc-whom-item">Strong scores, limited publications &mdash; you've cleared the threshold but need the differentiator</span>
              </li>
              <li class="reveal">
                <span class="rc-whom-num">02</span>
                <span class="rc-whom-item">Targeting a competitive specialty where research carries real weight</span>
              </li>
              <li class="reveal">
                <span class="rc-whom-num">03</span>
                <span class="rc-whom-item">You want publications, not just research experience on your CV</span>
              </li>
              <li class="reveal">
                <span class="rc-whom-num">04</span>
                <span class="rc-whom-item">ERAS is 8&ndash;18 months away &mdash; enough time to publish with the right start</span>
              </li>
            </ol>
          </div>
        </div>
      </section>

      <!-- ============== CURRICULUM ============== -->
      <section class="msp-section rc-curriculum" id="curriculum" aria-labelledby="curriculumTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">Curriculum</span>
            <h2 id="curriculumTitle" class="msp-h2">What you'll learn and receive.</h2>
          </div>

          <!-- What You Learn -->
          <div class="rc-learn reveal">
            <span class="rc-sec-label">What You Learn</span>
            <div class="rc-learn-cards">
              <div class="rc-learn-card" style="background-image: url('assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp')">
                <div class="rc-learn-card__body">
                  <div class="rc-learn-card__icon"><i data-lucide="flask-conical" width="18" height="18"></i></div>
                  <h3 class="rc-learn-card__head">Research Fundamentals</h3>
                  <ul class="rc-learn-card__list">
                    <li>Study designs</li>
                    <li>Research ethics</li>
                    <li>Literature searching</li>
                    <li>Reference management</li>
                  </ul>
                </div>
              </div>
              <div class="rc-learn-card" style="background-image: url('assets/Photos/doctors-day-cute-young-handsome-man-lab-coat-glasses-writing-notebook.webp')">
                <div class="rc-learn-card__body">
                  <div class="rc-learn-card__icon"><i data-lucide="pen-line" width="18" height="18"></i></div>
                  <h3 class="rc-learn-card__head">Scientific Writing</h3>
                  <ul class="rc-learn-card__list">
                    <li>Manuscript development</li>
                    <li>Journal formatting</li>
                    <li>Abstract writing</li>
                  </ul>
                </div>
              </div>
              <div class="rc-learn-card" style="background-image: url('assets/Photos/surface-XHSYzoIC_SM-unsplash.webp')">
                <div class="rc-learn-card__body">
                  <div class="rc-learn-card__icon"><i data-lucide="send" width="18" height="18"></i></div>
                  <h3 class="rc-learn-card__head">Publication Process</h3>
                  <ul class="rc-learn-card__list">
                    <li>Journal selection</li>
                    <li>Submission strategy</li>
                    <li>Reviewer responses</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- What You Receive -->
          <div class="rc-receive reveal">
            <span class="rc-sec-label">What You Receive</span>
            <div class="rc-receive__inner">
              <ul class="rc-receive__list">
                <li>Dedicated mentorship throughout the full 12 months</li>
                <li>Structured research training curriculum</li>
                <li>Publication guidance and manuscript review</li>
                <li>Project support at every stage</li>
                <li>Academic development and CV positioning</li>
                <li>Skills to find mentors and lead your own research independently</li>
              </ul>
              <div class="rc-receive__stat">
                <span class="rc-receive__num">4</span>
                <div>
                  <span class="rc-receive__stat-label">Papers targeted</span>
                  <span class="rc-receive__stat-sub">Chosen from six study designs, with lead authorship on one of the four</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Study Designs -->
          <div class="rc-pub-types reveal">
            <span class="rc-sec-label">Study Designs</span>
            <div class="rc-pub-types__grid">
              <div class="rc-pub-type rc-pub-type--blue">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="list-checks" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Systematic Reviews</h3>
                <p>Synthesize the existing evidence on a focused clinical question using a rigorous, pre-defined methodology. High credibility, and no new data collection required.</p>
              </div>
              <div class="rc-pub-type rc-pub-type--emerald">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="bar-chart-2" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Meta-Analyses</h3>
                <p>Pool data from multiple studies to produce a statistically combined result. Among the most cited study types in medicine and a strong signal to residency programs.</p>
              </div>
              <div class="rc-pub-type rc-pub-type--amber">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="file-text" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Case Reports</h3>
                <p>Document and publish a compelling clinical case with full mentor support, where a suitable case is available. Requires ethical approval and documented patient consent before submission.</p>
              </div>
              <div class="rc-pub-type rc-pub-type--violet">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="layers" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Cross-Sectional Studies</h3>
                <p>Analyze a population at a single point in time to identify patterns or associations. A practical option when prospective data collection isn't feasible.</p>
              </div>
              <div class="rc-pub-type rc-pub-type--blue">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="history" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Retrospective Cohort Studies</h3>
                <p>Track outcomes in a group over time using existing records. A strong option when your institution has accessible historical data.</p>
              </div>
              <div class="rc-pub-type rc-pub-type--emerald">
                <div class="rc-pub-type__icon-wrap">
                  <i data-lucide="flask-conical" width="18" height="18"></i>
                </div>
                <h3 class="rc-pub-type__head">Randomized Controlled Trials</h3>
                <p>Test an intervention against a control group under controlled conditions. The highest tier of evidence, where your access and timeline allow for it.</p>
              </div>
            </div>
          </div>

          <!-- Conference Abstract Add-on -->
          <div class="rc-conf-add reveal">
            <div class="rc-conf-add__icon-wrap">
              <i data-lucide="presentation" width="20" height="20"></i>
            </div>
            <div class="rc-conf-add__body">
              <h3 class="rc-conf-add__head">Plus a conference abstract</h3>
              <p>One of your four completed studies is also submitted as a conference abstract for poster or oral presentation, a fast, high-visibility addition to your CV. It's a presentation drawn from a paper you've already written, not a fifth publication.</p>
            </div>
          </div>

          <!-- Payment -->
          <div class="rc-payment reveal">
            <div class="rc-payment__inner">
              <div>
                <span class="rc-sec-label">Investment</span>
                <div class="rc-payment__price">$4,500</div>
                <p class="rc-payment__note">$1,500 to enroll. The remaining balance is due after a 6-week trial period &mdash; enough time to confirm the program is the right fit before you commit to the full year.</p>
              </div>
              <a
                class="btn btn--primary"
                href="https://team.manikmadaan.com/guidance-call/book"
                target="_blank"
                rel="noopener noreferrer"
                >Book a Free Call</a
              >
            </div>
          </div>

        </div>
      </section>

      <!-- ============== HOW IT WORKS ============== -->
      <section class="msp-section rc-process" id="process" aria-labelledby="processTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">How it works</span>
            <h2 id="processTitle" class="msp-h2">Five stages from assessment to publication.</h2>
          </div>

          <div class="rc-steps">

            <div class="rc-step">
              <div class="rc-step__content rc-step__content--l">
                <span class="rc-step__label">Stage 01</span>
                <h3>Research Assessment</h3>
                <p>We evaluate your academic background, specialty interests, and residency goals to build a personalized research roadmap.</p>
              </div>
              <div class="rc-step__node"><span class="rc-step__dot"></span></div>
              <div class="rc-step__content rc-step__content--r"></div>
            </div>

            <div class="rc-step">
              <div class="rc-step__content rc-step__content--l"></div>
              <div class="rc-step__node"><span class="rc-step__dot"></span></div>
              <div class="rc-step__content rc-step__content--r">
                <span class="rc-step__label">Stage 02</span>
                <h3>Topic Selection</h3>
                <p>We identify impactful, feasible research projects aligned with your target specialty and timeline.</p>
              </div>
            </div>

            <div class="rc-step">
              <div class="rc-step__content rc-step__content--l">
                <span class="rc-step__label">Stage 03</span>
                <h3>Project Execution</h3>
                <p>Work alongside mentors to conduct research, analyze data, and contribute meaningfully to the project.</p>
              </div>
              <div class="rc-step__node"><span class="rc-step__dot"></span></div>
              <div class="rc-step__content rc-step__content--r"></div>
            </div>

            <div class="rc-step">
              <div class="rc-step__content rc-step__content--l"></div>
              <div class="rc-step__node"><span class="rc-step__dot"></span></div>
              <div class="rc-step__content rc-step__content--r">
                <span class="rc-step__label">Stage 04</span>
                <h3>Manuscript Preparation</h3>
                <p>Develop a publication-ready manuscript with structured writing, revisions, and mentor feedback.</p>
              </div>
            </div>

            <div class="rc-step">
              <div class="rc-step__content rc-step__content--l">
                <span class="rc-step__label">Stage 05</span>
                <h3>Submission &amp; Publication</h3>
                <p>Receive guidance through journal selection, submission, reviewer responses, and the publication process.</p>
              </div>
              <div class="rc-step__node"><span class="rc-step__dot"></span></div>
              <div class="rc-step__content rc-step__content--r"></div>
            </div>

          </div>
        </div>
      </section>

      <!-- ============== MENTORS ============== -->
      <section class="msp-section rc-mentors" id="mentors" aria-labelledby="mentorsTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">Your mentor</span>
            <h2 id="mentorsTitle" class="msp-h2">Researchers who've published. Now helping you do the same.</h2>
          </div>
          <div class="rc-mtr-list">

            <article class="rc-mtr reveal">
              <div class="rc-mtr__photo">
                <img src="/assets/Photos/Team-Members/Kaushik-Sreeram.webp" alt="Kaushik Sreeram" loading="lazy" decoding="async" />
              </div>
              <div class="rc-mtr__body">
                <div class="rc-mtr__header">
                  <span class="rc-mtr__role">Research Head</span>
                  <h3 class="rc-mtr__name">Dr. Kaushik Sreerama Reddy, MBBS</h3>
                  <span class="rc-mtr__prog">Chief Scientific Officer &amp; CRIST Project Lead · USMLE Wise Research</span>
                </div>
                <ul class="rc-mtr__creds">
                  <li>Chief Scientific Officer &amp; CRIST Project Lead, USMLE Wise Research</li>
                  <li>Lead Investigator, Myositis Clinical Trials Consortium</li>
                  <li>Study Lead, MyPACER Study</li>
                </ul>
              </div>
            </article>

            <article class="rc-mtr reveal">
              <div class="rc-mtr__photo">
                <img src="/assets/Photos/Team-Members/Muhammad-Barakat-Headshot.png" alt="Muhammad Ahmad Barakat" loading="lazy" decoding="async" />
              </div>
              <div class="rc-mtr__body">
                <div class="rc-mtr__header">
                  <span class="rc-mtr__role">Research Manager, Data Analyst &amp; Statistician</span>
                  <h3 class="rc-mtr__name">Muhammad Ahmad Barakat</h3>
                  <span class="rc-mtr__prog">Medical Student, Caucasus International University</span>
                </div>
                <ul class="rc-mtr__creds">
                  <li>7 published papers &middot; 2 conference papers &middot; 7 co-author posters</li>
                  <li>200+ students guided to publication across MEDICA SRA &amp; MEDMARK MRMS programs</li>
                  <li>APA PsychSIGN International Student Liaison Research Chair 2026&ndash;2027</li>
                </ul>
              </div>
            </article>

            <?php /* Meghana card — commented out until ready
            <article class="rc-mtr reveal">
              <div class="rc-mtr__photo">
                <img src="/assets/Photos/Team-Members/Meghana.jpeg" alt="Meghana" loading="lazy" decoding="async" />
              </div>
              <div class="rc-mtr__body">
                <div class="rc-mtr__header">
                  <span class="rc-mtr__role">Research Mentor</span>
                  <h3 class="rc-mtr__name">Meghana</h3>
                  <span class="rc-mtr__prog">Research &amp; Publications Mentor</span>
                </div>
                <ul class="rc-mtr__creds">
                  <li>Placeholder credential — please update</li>
                  <li>Placeholder credential — please update</li>
                  <li>Placeholder credential — please update</li>
                </ul>
              </div>
            </article>
            */ ?>

            <?php /* Shivani Ravipati card: hidden. Remove these comment markers to bring it back.
            <article class="rc-mtr reveal">
              <div class="rc-mtr__photo">
                <img src="/assets/Photos/Team-Members/shivani.jpeg" alt="Shivani Ravipati" loading="lazy" decoding="async" />
              </div>
              <div class="rc-mtr__body">
                <div class="rc-mtr__header">
                  <span class="rc-mtr__role">Research Mentor</span>
                  <h3 class="rc-mtr__name">Shivani Ravipati</h3>
                  <span class="rc-mtr__prog">Research &amp; Publications Mentor</span>
                </div>
                <ul class="rc-mtr__creds">
                  <li>5 first-author publications &middot; 1 AHA poster presentation &middot; 8+ co-authored papers</li>
                  <li>IRB-approved clinical trial lead for PRP research</li>
                  <li>Actively guiding applicants through research, steps and ERAS applications</li>
                </ul>
              </div>
            </article>
            */ ?>

            <article class="rc-mtr reveal">
              <div class="rc-mtr__photo">
                <img src="/assets/Photos/Team-Members/Shelja-Sharma.jpg" alt="Shelja Sharma" loading="lazy" decoding="async" />
              </div>
              <div class="rc-mtr__body">
                <div class="rc-mtr__header">
                  <span class="rc-mtr__role">Research Mentor</span>
                  <h3 class="rc-mtr__name">Shelja Sharma</h3>
                  <span class="rc-mtr__prog">Research &amp; Publications Mentor</span>
                </div>
                <ul class="rc-mtr__creds">
                  <li>7 published papers &middot; 6 co-authored poster presentations</li>
                  <li>15 students mentored to a publication credit</li>
                </ul>
              </div>
            </article>

          </div>


        </div>
      </section>

      <!-- ============== FAQ ============== -->
      <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/awards-carousel.php'; ?>

      <section class="msp-section rc-faq" id="faq" aria-labelledby="faqTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto;max-width:none">Your questions, answered.</h2>
          </div>
          <div class="accordion accordion--faq rc-faq__accordion reveal">
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What does the 12 months actually look like week to week?
              </button>
              <div class="accordion__body">
                The program is structured around five stages &mdash; from assessment through publication. You'll have regular check-ins with your mentor, milestone reviews at each stage, and ongoing support as your manuscript develops. The pace is designed to fit alongside your USMLE prep and rotations.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What kind of publications will I have at the end?
              </button>
              <div class="accordion__body">
                You'll choose from six study designs: systematic reviews, meta-analyses, case reports, cross-sectional studies, retrospective cohort studies, and randomized controlled trials, based on what's feasible for your specialty, timeline, and data access. The goal is four completed papers across the 12 months, including lead authorship on one of them. One of your studies is also submitted as a conference abstract for presentation, not counted as a separate publication. Case reports require documented patient consent and ethical/IRB approval before submission; your mentor will guide you through that process.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Do I need prior research experience to join?
              </button>
              <div class="accordion__body">
                No. The program begins with a full training and development stage covering methodology, writing, and ethics. You build the skills you need as part of the program, not before it.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What if my paper isn't accepted before ERAS opens?
              </button>
              <div class="accordion__body">
                A submission under review still carries weight on your application &mdash; we'll position it correctly on your CV and in ERAS. We also prioritize realistic timelines and select journals with faster review cycles so that when you apply, your work is either published or meaningfully in-progress.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What specialties do you work with?
              </button>
              <div class="accordion__body">
                Our mentors work across internal medicine, surgery, psychiatry, cardiology, and other specialties. During the research assessment stage, we match you with a mentor whose specialty aligns with your residency goals.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Who gets authorship credit on the publications?
              </button>
              <div class="accordion__body">
                Authorship follows ICMJE criteria. Credit is based on substantial intellectual contribution to the research, writing, and review process. Your name appears on work you've genuinely contributed to. We don't offer name-listing or ghostwriting.
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== FINAL CTA ============== -->
      <section class="rc-cta-wrap">
        <div class="msp-wrap">
          <div class="rc-cta rc-cta-card reveal">
            <h2 class="rc-cta__head">Your first publication<br>starts here.</h2>
            <p class="rc-cta__sub">
              Book a free 30-minute call. We'll review your profile, map your specialty targets,
              and show you exactly what the next 12 months can look like.
            </p>
            <div class="rc-cta__actions">
              <a
                class="btn btn--primary btn--xl"
                href="https://team.manikmadaan.com/guidance-call/book"
                target="_blank"
                rel="noopener noreferrer"
                >Book a Free Guidance Call</a
              >
              <a class="btn btn--outline btn--xl rc-cta__outline" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
            </div>
          </div>
        </div>
      </section>

    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
