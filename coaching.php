<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php'; // page addresses for the live and recorded course buttons
$pageTitle = "USMLE Exam Coaching | USMLE Wise";
$pageDescription = "Live and recorded USMLE coaching for Step 1, Step 2 CK, and Step 3. Work one-on-one with mentors who scored 260-plus and know exactly what it takes to pass.";
$canonical = "https://usmlewise.com/coaching";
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
                <source srcset="/assets/Photos/stethoscope-tablet-notes-desk.webp" type="image/webp">
                <img src="/assets/Photos/stethoscope-tablet-notes-desk.jpg" alt="Hands holding a stethoscope beside a laptop and a tablet with handwritten study notes" fetchpriority="high" decoding="async" style="object-position: center 40%" />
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
              <b data-count="12000" data-suffix="+" data-comma>12,000+</b>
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
          <div class="msp-head msp-head--stacked reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <h2 id="servicesTitle" class="msp-h2" style="margin-inline:auto">
              Our programs
            </h2>
            <p class="msp-sub" style="margin-inline:auto;text-wrap:balance">
              For every stage of prep, from self-paced crash courses to
              one-on-one mentoring.
            </p>
          </div>

          <?php
            // Live course length comes from Mastery's schedule (falls back to the defaults in the cohorts file).
            $uwcLive = uwcc_courses();
          ?>
          <div class="msp-cat-group" id="step-1-courses">
            <h3 class="msp-cat-title reveal">Step 1 courses</h3>
            <div class="msp-sva-list">

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/kaitlyn-baker-vZJdYl5JVXY-unsplash.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 1 Live Crash Course</h4>
                <div class="msp-sva-price">$499</div>
                <p class="msp-sva-desc">Daily live sessions on Zoom, <?= $uwcLive['step1']['days'] ?> days and <?= $uwcLive['step1']['hours'] ?> hours in total, taught by a team of 270+ scorers with real-time Q&amp;A. Every session is recorded with lifetime access. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step1', 'live') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 1 Recorded Crash Course</h4>
                <div class="msp-sva-price">$199</div>
                <p class="msp-sva-desc">Self-paced, start anytime, 60 hours of lessons. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step1', 'recorded') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/doctor-writing-with-stethoscope.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 1 Mastery</h4>
                <div class="msp-sva-price">$899</div>
                <p class="msp-sva-desc">A guided 6-month Step 1 program that takes you through every high-yield subject in a deliberate sequence. Weekly live sessions, a personal 260+ scorer mentor, live Q&amp;A, and regular progress check-ins, in small cohorts.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-step1-mastery" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/annotated-skeletal-textbook-desk.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">NBME Style Coaching</h4>
                <div class="msp-sva-price">$2,500</div>
                <p class="msp-sva-desc">Interactive live group classes for Step 1 or Step 2, 3 days a week for 6 months, built around NBME-style questions. You solve questions live, learn the exam tactics as well as the facts, and get every mistake corrected in the session. Includes a weekly 1:1, a crash course and the Qbank.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-step23-mastery" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            </div>
            <div class="msp-cmp reveal">
              <h4 class="msp-cmp__heading">Compare Step 1 courses</h4>
              <div class="msp-cmp__grid" style="--cols: 4">
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Live Crash Course</h5>
                  <div class="msp-cmp__price">$499</div>
                  <p class="msp-cmp__tag">Ideal for a fast, high-yield push</p>
                  <ul class="msp-cmp__list">
                    <li>Live on Zoom with real-time Q&amp;A</li>
                    <li><?= $uwcLive['step1']['days'] ?> days, <?= $uwcLive['step1']['hours'] ?> hours in total</li>
                    <li>Every session recorded, lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step1', 'live') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Recorded Crash Course</h5>
                  <div class="msp-cmp__price">$199</div>
                  <p class="msp-cmp__tag">Ideal for flexible review</p>
                  <ul class="msp-cmp__list">
                    <li>Self-paced, start anytime</li>
                    <li>60 hours of lessons</li>
                    <li>Lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step1', 'recorded') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Step 1 Mastery</h5>
                  <div class="msp-cmp__price">$899</div>
                  <p class="msp-cmp__tag">Ideal for building from the basics</p>
                  <ul class="msp-cmp__list">
                    <li>Weekly live sessions with live Q&amp;A</li>
                    <li>6 months, in small cohorts</li>
                    <li>Personal 260+ scorer mentor</li>
                    <li>Regular progress check-ins</li>
                  </ul>
                  <a href="/coaching-step1-mastery" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">NBME Style Coaching</h5>
                  <div class="msp-cmp__price">$2,500</div>
                  <p class="msp-cmp__tag">Ideal for mastering the exam format</p>
                  <ul class="msp-cmp__list">
                    <li>Live group classes, 3 days a week</li>
                    <li>6 months of NBME-style questions</li>
                    <li>A weekly 1:1 session</li>
                    <li>Crash course and Qbank included</li>
                  </ul>
                  <a href="/coaching-step23-mastery" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
              </div>
            </div>
          </div>

          <div class="msp-cat-group" id="step-2-courses">
            <h3 class="msp-cat-title reveal">Step 2 courses</h3>
            <div class="msp-sva-list">

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/surface-XHSYzoIC_SM-unsplash.webp'); background-position: center 30%;"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 2 Live Crash Course</h4>
                <div class="msp-sva-price">$499</div>
                <p class="msp-sva-desc">Daily live sessions on Zoom, <?= $uwcLive['step2']['days'] ?> days and <?= $uwcLive['step2']['hours'] ?> hours in total, taught by a team of 270+ scorers with real-time Q&amp;A. Every session is recorded with lifetime access. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step2', 'live') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/dan-dimmock-3mt71MKGjQ0-unsplash-(1).webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 2 Recorded Crash Course</h4>
                <div class="msp-sva-price">$199</div>
                <p class="msp-sva-desc">Self-paced, start anytime, 70 hours of lessons. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step2', 'recorded') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/annotated-skeletal-textbook-desk.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">NBME Style Coaching</h4>
                <div class="msp-sva-price">$2,500</div>
                <p class="msp-sva-desc">Interactive live group classes for Step 1 or Step 2, 3 days a week for 6 months, built around NBME-style questions. You solve questions live, learn the exam tactics as well as the facts, and get every mistake corrected in the session. Includes a weekly 1:1, a crash course and the Qbank.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-step23-mastery" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            </div>
            <div class="msp-cmp reveal">
              <h4 class="msp-cmp__heading">Compare Step 2 courses</h4>
              <div class="msp-cmp__grid" style="--cols: 3">
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Live Crash Course</h5>
                  <div class="msp-cmp__price">$499</div>
                  <p class="msp-cmp__tag">Ideal for a fast, high-yield push</p>
                  <ul class="msp-cmp__list">
                    <li>Live on Zoom with real-time Q&amp;A</li>
                    <li><?= $uwcLive['step2']['days'] ?> days, <?= $uwcLive['step2']['hours'] ?> hours in total</li>
                    <li>Every session recorded, lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step2', 'live') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Recorded Crash Course</h5>
                  <div class="msp-cmp__price">$199</div>
                  <p class="msp-cmp__tag">Ideal for flexible review</p>
                  <ul class="msp-cmp__list">
                    <li>Self-paced, start anytime</li>
                    <li>70 hours of lessons</li>
                    <li>Lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step2', 'recorded') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">NBME Style Coaching</h5>
                  <div class="msp-cmp__price">$2,500</div>
                  <p class="msp-cmp__tag">Ideal for mastering the exam format</p>
                  <ul class="msp-cmp__list">
                    <li>Live group classes, 3 days a week</li>
                    <li>6 months of NBME-style questions</li>
                    <li>A weekly 1:1 session</li>
                    <li>Crash course and Qbank included</li>
                  </ul>
                  <a href="/coaching-step23-mastery" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
              </div>
            </div>
          </div>

          <div class="msp-cat-group" id="step-3-courses">
            <h3 class="msp-cat-title reveal">Step 3 courses</h3>
            <div class="msp-sva-list">

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/researcher-in-lab-computer.webp'); background-position: 80% center;"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 3 Live Crash Course</h4>
                <div class="msp-sva-price">$499</div>
                <p class="msp-sva-desc">Daily live sessions on Zoom, <?= $uwcLive['step3']['days'] ?> days and <?= $uwcLive['step3']['hours'] ?> hours in total, taught by a team of 270+ scorers with real-time Q&amp;A. Every session is recorded with lifetime access. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step3', 'live') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/bermix-studio-00heEp9LFP0-unsplash.webp'); background-position: 58% center;"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">Step 3 Recorded Crash Course</h4>
                <div class="msp-sva-price">$199</div>
                <p class="msp-sva-desc">Self-paced, start anytime, 80 hours of lessons with a full CCS module. Finish the course, and if you don't pass, you get your money back.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="<?= uwcc_page_url('step3', 'recorded') ?>" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            </div>
            <div class="msp-cmp reveal">
              <h4 class="msp-cmp__heading">Compare Step 3 courses</h4>
              <div class="msp-cmp__grid" style="--cols: 2">
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Live Crash Course</h5>
                  <div class="msp-cmp__price">$499</div>
                  <p class="msp-cmp__tag">Ideal for a fast, high-yield push</p>
                  <ul class="msp-cmp__list">
                    <li>Live on Zoom with real-time Q&amp;A</li>
                    <li><?= $uwcLive['step3']['days'] ?> days, <?= $uwcLive['step3']['hours'] ?> hours in total</li>
                    <li>Every session recorded, lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step3', 'live') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
                <article class="msp-cmp__card">
                  <h5 class="msp-cmp__name">Recorded Crash Course</h5>
                  <div class="msp-cmp__price">$199</div>
                  <p class="msp-cmp__tag">Ideal for flexible review</p>
                  <ul class="msp-cmp__list">
                    <li>Self-paced, start anytime</li>
                    <li>80 hours of lessons, including a full CCS module</li>
                    <li>Lifetime access</li>
                    <li>Pass guarantee</li>
                  </ul>
                  <a href="<?= uwcc_page_url('step3', 'recorded') ?>" class="btn btn--outline btn--sm msp-cmp__cta">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </article>
              </div>
            </div>
          </div>

          <div class="msp-cat-group" id="tutoring-courses">
            <h3 class="msp-cat-title reveal">1:1 Tutoring</h3>
            <div class="msp-sva-list">

            <article class="msp-sva-row reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/mentorship.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">1:1 Tutoring: Step 1 or Step 2 CK</h4>
                <div class="msp-sva-price">$3,000</div>
                <p class="msp-sva-desc">Six months with a dedicated mentor. Every concept taught, a study timetable built around you, and weekly check-ins to track your progress.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-tutoring" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            <article class="msp-sva-row msp-sva-row--flip reveal">
              <div class="msp-sva-img" style="background-image: url('/assets/Photos/calendar.webp');"></div>
              <div class="msp-sva-body">
                <h4 class="msp-sva-title">1:1 Tutoring: Step 3</h4>
                <div class="msp-sva-price">$2,000</div>
                <p class="msp-sva-desc">Two months with a dedicated mentor. Every concept taught, a study timetable built around you, and weekly check-ins to track your progress.</p>
                <div class="msp-sva-ctas">
                  <a href="https://team.manikmadaan.com/guidance-call/book" class="btn btn--primary btn--sm" target="_blank" rel="noopener noreferrer">Book a Call</a>
                  <a href="/coaching-tutoring" class="btn btn--outline btn--sm">Learn More <i data-lucide="arrow-right" width="14" height="14"></i></a>
                </div>
              </div>
            </article>

            </div>
          </div>
        </div>
      </section>


      <!-- ============== 5. WHY CHOOSE US ============== -->
      <section class="msp-why-a" aria-labelledby="whyATitle">
        <div class="msp-wrap">
          <div class="msp-why-a__head reveal">
            <h2 id="whyATitle" class="msp-h2">
              Why USMLE Wise
            </h2>
          </div>
          <div class="msp-why-a__grid">
            <div class="msp-why-a__text">
              <div class="msp-why-a__cols">
                <div class="msp-wi reveal">
                  <h3>Designed by Dr. Manik Madaan</h3>
                  <p>
                    Every course we offer is designed and supervised by
                    Dr. Madaan.
                  </p>
                </div>
                <div class="msp-wi reveal">
                  <h3>Mentors who scored 260+</h3>
                  <p>
                    Learn from physicians who have been through it and know
                    exactly what the exam rewards.
                  </p>
                </div>
                <div class="msp-wi reveal">
                  <h3>Practice that moves your score</h3>
                  <p>
                    NBME-style questions, reviewed with a mentor. Students see
                    20 to 40 point jumps on practice NBMEs.
                  </p>
                </div>
                <div class="msp-wi reveal">
                  <h3>Pass guarantee</h3>
                  <p>
                    Finish a crash course and if you don't pass, you get your
                    money back.
                  </p>
                </div>
              </div>
            </div>
            <div class="msp-why-a__img reveal">
              <picture>
                <source srcset="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp" type="image/webp">
                <img src="/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.jpg" alt="A student studying for the USMLE with a stethoscope on the desk" loading="lazy" decoding="async" />
              </picture>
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

      <!-- ============== STUDENT RESULTS (shared wall: data/coaching-testimonials.php) ============== -->
      <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/testimonial-wall.php'; ?>

      <!-- ============== 7. EXAM STORIES ============== -->
      <?php $storyGroup = 'exam'; $storyLightbox = true; $storyEyebrow = false; $storyTitle = 'Real scores, real stories'; $storySub = 'How students prepared for Step 1 and Step 2.'; include $_SERVER['DOCUMENT_ROOT'] . '/partials/story-carousel.php'; ?>

      <!-- ============== 10. FAQ ============== -->
      <section class="msp-section msp-faq" id="faq" aria-labelledby="faqTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto">
              Questions before you start Step prep
            </h2>
          </div>
          <div class="accordion accordion--faq reveal">
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Which program is right for my Step exam?
              </button>
              <div class="accordion__body">
                It depends on how much time you have and how much guidance you
                want:
                <ul>
                  <li><strong>Studying on your own schedule:</strong> a recorded crash course for your Step.</li>
                  <li><strong>Want live teaching and real-time questions:</strong> a live crash course.</li>
                  <li><strong>Starting Step 1 from the basics with a mentor:</strong> Step 1 Mastery.</li>
                  <li><strong>Want to practice in the exam's format with a group:</strong> NBME Style Coaching.</li>
                  <li><strong>Need a personal plan and accountability:</strong> 1:1 Tutoring.</li>
                </ul>
                Still unsure? A free 30-minute guidance call will narrow it down.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Do you cover Step 2 CK and Step 3, or only Step 1?
              </button>
              <div class="accordion__body">
                All three. Live and recorded crash courses run for Step 1,
                Step 2 CK and Step 3 (the Step 3 course includes a full module
                on CCS), and 1:1 Tutoring covers every Step. Step 1 Mastery is
                built for Step 1, and NBME Style Coaching covers Step 1 or
                Step 2.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Can I join if I am retaking a Step?
              </button>
              <div class="accordion__body">
                Yes. Retakers are a significant part of the room. Repeat
                attempts usually come down to gaps in fundamentals, testing
                strategy under time pressure, and not knowing how the exam has
                changed, and those are exactly what the courses cover. If you
                want a plan built around you and your schedule, 1:1 Tutoring is
                the closest fit.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Are the courses updated for the 2026 exams?
              </button>
              <div class="accordion__body">
                Yes. The Step 1, Step 2 and Step 3 courses were rebuilt against
                the 2026 blueprint, including the heavier weight on ethics and
                communication, longer chart-style question stems, and more
                emphasis on pathophysiology over trivia.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Do I still need a Qbank?
              </button>
              <div class="accordion__body">
                Yes. Keep the Qbank you already use. The crash courses teach
                you what to memorize and how to apply it under time, but they
                are not a replacement for practice volume. NBME Style Coaching
                includes the Qbank.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What happens if I do not pass my Step?
              </button>
              <div class="accordion__body">
                Our crash courses carry a pass guarantee. Finish the course,
                sit your exam, and if you do not pass, send us your score
                report for a full refund. See the
                <a href="/refund-policy">Refund &amp; Guarantee Policy</a> for
                the exact terms.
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
          <div class="msp-cta-card reveal">
            <h2 id="ctaTitle" class="msp-h2 msp-h2--invert">
              Ready to pass your Step?<br /><em>Let's build your plan.</em>
            </h2>
            <p class="msp-sub">
              Book a free 30-minute guidance call. We will review your exam
              timeline and goals, then match you with the right program.
            </p>
            <div class="msp-cta-row">
              <a
                class="btn btn--primary btn--xl"
                href="https://team.manikmadaan.com/guidance-call/book"
                target="_blank"
                rel="noopener noreferrer"
                >Book a Free Guidance Call</a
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
        </div>
      </section>
    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
