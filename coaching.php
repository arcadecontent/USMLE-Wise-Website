<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php'; // page addresses for the live and recorded course buttons
$pageTitle = "USMLE Exam Coaching | USMLE Wise";
$pageDescription = "Live and recorded USMLE coaching for Step 1, Step 2 CK, and Step 3. Work one-on-one with mentors who scored 260-plus and know exactly what it takes to pass.";
$canonical = "https://usmlewise.com/coaching";
$bodyClass = "msp";
$stylesheets = [
    "/styles/coaching.css"
];
$scripts = [
    "/js/coaching.js"
];
include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main>
      <!-- ============== 1. HERO ============== -->
      <section class="msp-hero" aria-labelledby="heroTitle">
        <div class="msp-wrap msp-hero__grid">
          <div class="msp-hero__copy reveal">
            <h1 id="heroTitle" class="msp-h1">
              USMLE coaching from mentors who
              <em>scored 260+</em>
            </h1>
            <p class="msp-lede">
              Live and recorded coaching for Step 1, Step 2 CK, and Step 3,
              led by mentors who have been through it.
            </p>
            <div class="msp-cta-row">
              <a
                class="btn btn--primary btn--xl"
                href="https://team.manikmadaan.com/guidance-call/book"
                target="_blank"
                rel="noopener noreferrer"
                >Book A Free Guidance Call</a
              >
              <a
                class="btn btn--outline btn--xl"
                href="https://wa.me/19192015700"
                target="_blank"
                rel="noopener noreferrer"
              >
                Text Us on WhatsApp
              </a>
            </div>
          </div>

          <div class="msp-hero__frame-wrap">
            <div class="msp-hero__frame reveal">
              <picture>
                <source srcset="/assets/Photos/fotos-CCDMI3dfnIo-unsplash.webp" type="image/webp">
                <img src="/assets/Photos/fotos-CCDMI3dfnIo-unsplash.jpg" alt="IMG physician working with a residency mentor" fetchpriority="high" decoding="async" />
              </picture>
            </div>
            <div class="msp-float-note" aria-hidden="true">
              <span class="msp-float-note__num">100<small>%</small></span>
              <span class="msp-float-note__label">Pass guarantee</span>
              <span class="msp-float-note__sub">Pass or your<br>money back</span>
            </div>
          </div>
        </div>

        <div class="msp-bar msp-wrap" aria-label="Track record">
          <div class="msp-bar__inner">
            <div class="msp-stat reveal">
              <b data-count="99.3" data-suffix="%" data-decimal="1">99.3%</b>
              <span>Pass rate</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b data-count="17000" data-suffix="+" data-comma>17,000+</b>
              <span>Students trained</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b data-count="260" data-suffix="+">260+</b>
              <span>Avg. mentor score</span>
            </div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="msp-stat reveal">
              <b>20–40</b>
              <span>Point jumps on practice NBMEs</span>
            </div>
          </div>
        </div>
      </section>

            <!-- ============== 3. PROGRAMS ============== -->
      <section class="msp-section" id="services" aria-labelledby="servicesTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">Programs</span>
            <h2 id="servicesTitle" class="msp-h2">
              Five programs, every stage of preparation
            </h2>
            <p class="msp-sub">
              From self-paced crash courses to one-on-one mentoring. Each
              program is built around a specific exam and learning style.
            </p>
          </div>

          <div class="msp-sva-list">

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/kaitlyn-baker-vZJdYl5JVXY-unsplash.webp');"></div>
              <div class="msp-sva-body">
                <span class="msp-sva-eyebrow">01 &middot; Live</span>
                <h3 class="msp-sva-title">Live Crash Courses</h3>
                <div class="msp-sva-price">$499</div>
                <p class="msp-sva-desc">Daily live sessions on Zoom for Step 1, Step 2 CK, or Step 3, taught by a team of 270+ scorers with real-time Q&amp;A. Every session is recorded with lifetime access. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step1', 'live') ?>" class="btn btn--ghost btn--sm" aria-label="Step 1 Live Crash Course">Step 1</a>
                  <a href="<?= uwcc_page_url('step2', 'live') ?>" class="btn btn--ghost btn--sm" aria-label="Step 2 Live Crash Course">Step 2</a>
                  <a href="<?= uwcc_page_url('step3', 'live') ?>" class="btn btn--ghost btn--sm" aria-label="Step 3 Live Crash Course">Step 3</a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp');"></div>
              <div class="msp-sva-body">
                <span class="msp-sva-eyebrow">02 &middot; Recorded</span>
                <h3 class="msp-sva-title">Recorded Crash Courses</h3>
                <div class="msp-sva-price">$199</div>
                <p class="msp-sva-desc">Self-paced, start anytime, $199 per exam. Step 1 is 60 hours, Step 2 CK is 70 hours, and Step 3 is 80 hours with a full CCS module. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step1', 'recorded') ?>" class="btn btn--ghost btn--sm" aria-label="Step 1 Recorded Crash Course">Step 1</a>
                  <a href="<?= uwcc_page_url('step2', 'recorded') ?>" class="btn btn--ghost btn--sm" aria-label="Step 2 Recorded Crash Course">Step 2</a>
                  <a href="<?= uwcc_page_url('step3', 'recorded') ?>" class="btn btn--ghost btn--sm" aria-label="Step 3 Recorded Crash Course">Step 3</a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/fotos-CCDMI3dfnIo-unsplash.webp');"></div>
              <div class="msp-sva-body">
                <span class="msp-sva-eyebrow">03 &middot; Live &middot; 6 months</span>
                <h3 class="msp-sva-title">Step 1 Mastery</h3>
                <div class="msp-sva-price">$899</div>
                <p class="msp-sva-desc">A guided 6-month Step 1 program that takes you through every high-yield subject in a deliberate sequence. Weekly live sessions, a personal 260+ scorer mentor, live Q&amp;A, and regular progress check-ins, in small cohorts.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-step1-mastery" class="btn btn--ghost btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/doctors-day-cute-young-handsome-man-lab-coat-glasses-writing-notebook.webp');"></div>
              <div class="msp-sva-body">
                <span class="msp-sva-eyebrow">04 &middot; Live &middot; Group classes</span>
                <h3 class="msp-sva-title">NBME Style Coaching</h3>
                <div class="msp-sva-price">$2,500</div>
                <p class="msp-sva-desc">Interactive live group classes for Step 1 or Step 2, 3 days a week for 6 months, built around NBME-style questions. You solve questions live, learn the exam tactics as well as the facts, and get every mistake corrected in the session. Includes a weekly 1:1, a crash course and the Qbank.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-step23-mastery" class="btn btn--ghost btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/mentorship.webp');"></div>
              <div class="msp-sva-body">
                <span class="msp-sva-eyebrow">05 &middot; One-on-one</span>
                <h3 class="msp-sva-title">1:1 Tutoring</h3>
                <div class="msp-sva-price">$2,000 &ndash; $3,000</div>
                <p class="msp-sva-desc">A dedicated mentor and a plan built around you: personal tutoring, every concept taught, and full exam prep. Step 1 or Step 2 CK is 6 months ($3,000), and Step 3 is 2 months ($2,000). Your mentor designs your study timetable and tracks your progress with weekly check-ins.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-tutoring" class="btn btn--ghost btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

          </div>
        </div>
      </section>

            <!-- ============== 4. COMPARISON TABLE ============== -->
      <section class="msp-section cch-compare" aria-label="Program comparison">
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">Compare</span>
            <h2 class="msp-h2">Program comparison at a glance</h2>
          </div>
          <div class="msp-compare reveal">
            <table class="msp-compare__table msp-compare__table--wide" role="table">
              <thead>
                <tr>
                  <th class="msp-compare__feat-col" scope="col">Feature</th>
                  <th scope="col">
                    <span class="msp-compare__tier-name">Live Crash Course</span>
                    <span class="msp-compare__tier-price">$499</span>
                  </th>
                  <th scope="col">
                    <span class="msp-compare__tier-name">Recorded Crash Course</span>
                    <span class="msp-compare__tier-price">$199</span>
                  </th>
                  <th scope="col">
                    <span class="msp-compare__tier-name">Step 1 Mastery</span>
                    <span class="msp-compare__tier-price">$899</span>
                  </th>
                  <th scope="col">
                    <span class="msp-compare__tier-name">NBME Style Coaching</span>
                    <span class="msp-compare__tier-price">$2,500</span>
                  </th>
                  <th scope="col">
                    <span class="msp-compare__tier-name">1:1 Tutoring</span>
                    <span class="msp-compare__tier-price">$2,000&ndash;$3,000</span>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Format</td>
                  <td>Live on Zoom</td>
                  <td>Recorded</td>
                  <td>Weekly live sessions</td>
                  <td>Live group classes</td>
                  <td>One-on-one</td>
                </tr>
                <tr>
                  <td>Exam</td>
                  <td>Step 1 / 2 CK / 3</td>
                  <td>Step 1 / 2 CK / 3</td>
                  <td>Step 1</td>
                  <td>Step 1 / 2 CK</td>
                  <td>Step 1 / 2 CK / 3</td>
                </tr>
                <tr>
                  <td>Duration</td>
                  <td>8 to 10 days</td>
                  <td>60 to 80 hours</td>
                  <td>6 months</td>
                  <td>6 months</td>
                  <td>2 to 6 months</td>
                </tr>
                <tr>
                  <td>Flexibility</td>
                  <td>Scheduled cohorts</td>
                  <td>Self-paced</td>
                  <td>Scheduled</td>
                  <td>Scheduled</td>
                  <td>Built around you</td>
                </tr>
                <tr>
                  <td>Support</td>
                  <td>Real-time Q&amp;A</td>
                  <td>Self-study</td>
                  <td>Personal mentor</td>
                  <td>Weekly 1:1 and live groups</td>
                  <td>Personal mentor</td>
                </tr>
                <tr>
                  <td>Ideal for</td>
                  <td>A fast, high-yield push</td>
                  <td>Flexible review</td>
                  <td>Building from the basics</td>
                  <td>Mastering the exam format</td>
                  <td>A personal plan</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ============== 5. WHY IT WORKS ============== -->
      <section class="msp-why-a" aria-labelledby="whyATitle">
        <div class="msp-wrap">
          <div class="msp-why-a__head reveal">
            <span class="msp-eyebrow">Why it works</span>
            <h2 id="whyATitle" class="msp-h2">
              Most IMG services stop at exam prep. We start where they stop.
            </h2>
          </div>
          <div class="msp-why-a__img reveal">
            <picture>
              <source srcset="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp" type="image/webp">
              <img src="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.jpg" alt="Physician mentors guiding IMG students through the U.S. residency match process" loading="lazy" decoding="async" />
            </picture>
          </div>
          <div class="msp-why-a__cols">
            <div class="msp-wi reveal">
              <h3>Mentors who lived the IMG match</h3>
              <p>
                Our mentors matched as IMGs into competitive U.S. programs. They
                know which program directors value research, which overlook
                clinical gaps, and how to frame a timeline that looks
                unconventional on paper.
              </p>
            </div>
            <div class="msp-wi reveal">
              <h3>100% human, no AI</h3>
              <p>
                Every personal statement, CV edit, and strategy decision is made
                by a physician who knows your file. No templates, no generated
                text, no shortcuts.
              </p>
            </div>
            <div class="msp-wi reveal">
              <h3>One mentor, one plan, start to finish</h3>
              <p>
                No handoffs between services. Your mentor builds the strategy
                and sees it through: ERAS, interviews, ROL, and beyond Match
                Day.
              </p>
            </div>
            <div class="msp-wi reveal">
              <h3>Built for IMG profiles specifically</h3>
              <p>
                ECFMG, J-1 vs H-1B, clinical gaps, international transcripts: we
                address what AMG-focused services ignore entirely.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!--
      <div class="msp-opt-divider" aria-hidden="true"><span>Option B</span></div>

      <section class="msp-why-b" aria-labelledby="whyBTitle">
        <div class="msp-opt-tag" aria-hidden="true">Option B</div>
        <div class="msp-wrap">
          <div class="msp-why-b__top">
            <div class="msp-why-b__text reveal">
              <span class="msp-eyebrow">Why it works</span>
              <h2 id="whyBTitle" class="msp-h2">Most IMG services stop at exam prep. We start where they stop.</h2>
            </div>
            <div class="msp-why-b__img reveal">
              <picture>
                <source srcset="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp" type="image/webp">
                <img src="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.jpg" alt="Physician mentors guiding IMG students through the U.S. residency match process" loading="lazy" decoding="async" />
              </picture>
            </div>
          </div>
          <div class="msp-why-b__cols">
            <div class="msp-wi reveal">
              <h3>Mentors who lived the IMG match</h3>
              <p>Our mentors matched as IMGs into competitive U.S. programs. They know which program directors value research, which overlook clinical gaps, and how to frame a timeline that looks unconventional on paper.</p>
            </div>
            <div class="msp-wi reveal">
              <h3>100% human, no AI</h3>
              <p>Every personal statement, CV edit, and strategy decision is made by a physician who knows your file. No templates, no generated text, no shortcuts.</p>
            </div>
            <div class="msp-wi reveal">
              <h3>One mentor, one plan, start to finish</h3>
              <p>No handoffs between services. Your mentor builds the strategy and sees it through: ERAS, interviews, ROL, and beyond Match Day.</p>
            </div>
            <div class="msp-wi reveal">
              <h3>Built for IMG profiles specifically</h3>
              <p>ECFMG, J-1 vs H-1B, clinical gaps, international transcripts: we address what AMG-focused services ignore entirely.</p>
            </div>
          </div>
        </div>
      </section>

      <div class="msp-opt-divider" aria-hidden="true"><span>Option C</span></div>

      <section class="msp-why-c" aria-labelledby="whyCTitle">
        <div class="msp-opt-tag" aria-hidden="true">Option C</div>
        <div class="msp-wrap">
          <div class="msp-why-c__head reveal">
            <span class="msp-eyebrow">Why it works</span>
            <h2 id="whyCTitle" class="msp-h2">Most IMG services stop at exam prep. We start where they stop.</h2>
          </div>
          <div class="msp-why-c__img reveal">
            <picture>
              <source srcset="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp" type="image/webp">
              <img src="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.jpg" alt="Physician mentors guiding IMG students through the U.S. residency match process" loading="lazy" decoding="async" />
            </picture>
          </div>
          <div class="msp-why-c__cols">
            <div class="msp-wib reveal">
              <h3>Mentors who lived the IMG match</h3>
              <p>Our mentors matched as IMGs into competitive U.S. programs. They know which program directors value research, which overlook clinical gaps, and how to frame a timeline that looks unconventional on paper.</p>
            </div>
            <div class="msp-wib reveal">
              <h3>100% human, no AI</h3>
              <p>Every personal statement, CV edit, and strategy decision is made by a physician who knows your file. No templates, no generated text, no shortcuts.</p>
            </div>
            <div class="msp-wib reveal">
              <h3>One mentor, one plan, start to finish</h3>
              <p>No handoffs between services. Your mentor builds the strategy and sees it through: ERAS, interviews, ROL, and beyond Match Day.</p>
            </div>
            <div class="msp-wib reveal">
              <h3>Built for IMG profiles specifically</h3>
              <p>ECFMG, J-1 vs H-1B, clinical gaps, international transcripts: we address what AMG-focused services ignore entirely.</p>
            </div>
          </div>
        </div>
      </section>
      -->

      <!-- ============== 5. MENTORS ============== -->
      <!--
      <section
        class="msp-section msp-mentors"
        id="mentors"
        aria-labelledby="mentorsTitle"
      >
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">Your mentors</span>
            <h2 id="mentorsTitle" class="msp-h2">
              Physicians who matched. Now helping you do the same.
            </h2>
          </div>
          <div class="msp-mentors__strip">
            <article class="msp-mentor reveal">
              <div class="msp-mentor__ava msp-mentor__ava--blue">DR</div>
              <div class="msp-mentor__info">
                <h3>Dr. David Reyes</h3>
                <span class="msp-mentor__spec">Internal Medicine</span>
                <span class="msp-mentor__prog">Johns Hopkins · PGY-3</span>
                <ul class="msp-mentor__creds">
                  <li>
                    <i data-lucide="trending-up" width="13" height="13"></i>
                    Step 2 CK: 261
                  </li>
                  <li>
                    <i data-lucide="file-text" width="13" height="13"></i> 4
                    peer-reviewed publications
                  </li>
                  <li>
                    <i data-lucide="users" width="13" height="13"></i> 60+ IMGs
                    mentored
                  </li>
                </ul>
              </div>
            </article>

            <article class="msp-mentor reveal">
              <div class="msp-mentor__ava msp-mentor__ava--red">AP</div>
              <div class="msp-mentor__info">
                <h3>Dr. Anaya Patel</h3>
                <span class="msp-mentor__spec">Psychiatry</span>
                <span class="msp-mentor__prog">NYU Langone · PGY-2</span>
                <ul class="msp-mentor__creds">
                  <li>
                    <i data-lucide="trending-up" width="13" height="13"></i>
                    Step 2 CK: 254
                  </li>
                  <li>
                    <i data-lucide="star" width="13" height="13"></i> ERAS
                    personal statement specialist
                  </li>
                  <li>
                    <i data-lucide="users" width="13" height="13"></i> 80+ IMGs
                    mentored
                  </li>
                </ul>
              </div>
            </article>

            <article class="msp-mentor reveal">
              <div class="msp-mentor__ava msp-mentor__ava--green">MC</div>
              <div class="msp-mentor__info">
                <h3>Dr. Marco Cruz</h3>
                <span class="msp-mentor__spec">Family Medicine</span>
                <span class="msp-mentor__prog">UCSF · PGY-2</span>
                <ul class="msp-mentor__creds">
                  <li>
                    <i data-lucide="trending-up" width="13" height="13"></i>
                    Step 2 CK: 249
                  </li>
                  <li>
                    <i data-lucide="map-pin" width="13" height="13"></i> IMG
                    match specialist, West Coast programs
                  </li>
                  <li>
                    <i data-lucide="users" width="13" height="13"></i> 45+ IMGs
                    mentored
                  </li>
                </ul>
              </div>
            </article>
          </div>
          <div class="msp-mentors__foot reveal">
            <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer" class="btn btn--outline"
              >Work with a mentor
              <i data-lucide="arrow-right" class="ic-arrow"></i
            ></a>
          </div>
        </div>
      </section>
      -->

      <!-- ============== 7. EXAM STORIES ============== -->
      <?php $storyGroup = 'exam'; $storyLightbox = true; include $_SERVER['DOCUMENT_ROOT'] . '/partials/story-carousel.php'; ?>

      <!-- ============== 10. FAQ ============== -->
      <section class="msp-section msp-faq" id="faq" aria-labelledby="faqTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <span class="msp-eyebrow" style="justify-content:center">Common questions</span>
            <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto">
              Questions IMGs ask before starting
            </h2>
            <p class="msp-sub" style="margin-inline:auto">
              Still unsure? The guidance call is free and addresses these
              directly.
            </p>
            <a
              class="btn btn--outline msp-faq__cta"
              href="https://team.manikmadaan.com/guidance-call/book"
              target="_blank"
              rel="noopener noreferrer"
              >Book a Free Guidance Call</a
            >
          </div>
          <div class="accordion accordion--faq reveal">
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                When should I start working with a match mentor?
              </button>
              <div class="accordion__body">
                Ideally 6 to 12 months before ERAS opens in September. That
                gives time to address gaps, strengthen your application, and
                prepare for interviews without rushing. If you are closer to the
                cycle, we can still build an effective plan; the strategy just
                looks different.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Can you help if my Step scores are below average?
              </button>
              <div class="accordion__body">
                Yes. A below-average score is one data point in a complete
                profile. We help you identify programs where your overall
                application is competitive, strengthen the parts you can
                control, and write a personal statement that addresses your
                timeline honestly and confidently.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Do you help with specialty selection, or only applications?
              </button>
              <div class="accordion__body">
                Both. Specialty selection is often where the Match is won or
                lost. We assess your competitiveness across the specialties you
                are considering and help you make a realistic decision before
                committing to a program list.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What if I do not match in the main cycle?
              </button>
              <div class="accordion__body">
                We walk through SOAP with you in real time. If you do not match,
                we immediately pivot to scramble strategy: identifying open
                positions in your specialty and helping you submit supplemental
                applications quickly and correctly.
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== 9. FINAL CTA ============== -->
      <section
        class="msp-section msp-cta-wrap"
        id="book"
        aria-labelledby="ctaTitle"
      >
        <div class="msp-wrap">
          <div class="msp-cta-a reveal">
            <div class="msp-cta-a__stat">
              <div class="msp-cta-a__num">88<span>%</span></div>
              <p class="msp-cta-a__stat-line">
                Match rate across 300+ students
              </p>
              <p class="msp-cta-a__stat-sub">
                10+ specialties &middot; 4.9 avg mentor rating
              </p>
            </div>
            <div class="msp-cta-a__content">
              <h2 id="ctaTitle" class="msp-h2 msp-h2--invert">
                The Match is not a lottery.<br /><em>It is a strategy.</em>
              </h2>
              <p class="msp-cta__sub">
                Book a free 30-minute guidance call. We will review your
                profile, answer your questions, and tell you exactly what the
                next step is.
              </p>
              <!--email_off--><a
                class="btn btn--primary btn--xl"
                href="mailto:support@usmlewise.com?subject=Match%20Discovery%20Call"
              >
                Book Your Free Guidance Call
              </a><!--/email_off-->
              <p class="msp-cta__trust">
                No commitment. No sales pitch. Just a clear plan.
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
