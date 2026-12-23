<?php
/*
 * Research Wise: a recorded course. It started as a live 3-Sunday workshop
 * (Nov 15, 22, 29, 2026, 10 AM to 1 PM EST); registration closed after that
 * and each session's recording is now sold on its own for $20, through the
 * on-page payment popup (partials/course-pay.php + js/course-pay.js, product
 * "research-wise-days"). data-cp-days="N" on a button pre-ticks that session.
 * The popup's own labels (the "when" dates) live in js/course-pay.js.
 *
 * Built on the msp-* system in research-catalyst.css, same family as
 * /research-cohort. Page-only rules are in styles/research-wise.css (rw-*).
 * The shared awards carousel is CRM-driven (partials/awards-carousel.php).
 */
$pageTitle = "Research Wise: Recorded Research Course for Beginners | USMLE Wise";
$pageDescription = "Three recorded sessions (9 hours) that teach case reports, original studies, and systematic reviews and meta-analyses from zero. Notes included. $20 per session.";
$canonical = "https://usmlewise.com/research-wise";
$bodyClass = "msp";
$stylesheets = [
    "/styles/research-catalyst.css",
    "/styles/blog.css",
    "/styles/awards-carousel.css",
    "/styles/research-wise.css"   /* last, so its rules win over blog.css (footer) */
];
$scripts = [
    "/js/research-catalyst.js",
    "/js/awards-carousel.js"
];

/* FAQ: one source for the accordion and the FAQPage structured data. */
$rwFaqs = [
    [
        'q' => 'Do I need any research experience?',
        'a' => 'No. Research Wise is built for absolute beginners. You don\'t need a research idea, institutional access, IRB approval or professor connections to start.',
    ],
    [
        'q' => 'What do I get when I buy a session?',
        'a' => 'The full recording of that session (about 3 hours, including the Q&amp;A) and its structured notes, on our learning platform. After checkout we email your receipt and your login. Pick one, two or all three sessions for $20 each.',
    ],
    [
        'q' => 'Is there anything live I need to attend?',
        'a' => 'No. Research Wise is fully recorded and self-paced, so there are no fixed dates or live sessions to join. Start whenever you like and watch at your own speed.',
    ],
    [
        'q' => 'Does this guarantee a publication?',
        'a' => 'No. You leave with the skills, a real first project, and a clear next step. Acceptance depends on the journal.',
    ],
    [
        'q' => 'Will research help my residency application?',
        'a' => 'Yes. Programs look at research when they review applications, especially in competitive specialties. Starting early gives you more time to finish a project before you apply.',
    ],
    [
        'q' => 'Will I get a certificate?',
        'a' => 'No. Certificates were only issued to students who attended all three of the original live sessions, so the recordings do not include one.',
    ],
    [
        'q' => 'I already have a project running. Is this for me?',
        'a' => 'Research Wise is for your first project. If you\'re already working on one, <a href="/research-original">Original Research</a> or <a href="/research-catalyst">Research Catalyst</a> puts a mentor directly on your work.',
    ],
    [
        'q' => 'How is this different from Research Cohort Access?',
        'a' => 'Research Wise is the starting point. <a href="/research-cohort">Research Cohort Access</a> is a larger self-paced library for once you know the basics and have a project underway.',
    ],
];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main>

    <!-- ============== HERO ============== -->
    <section class="msp-hero" aria-labelledby="heroTitle">
      <div class="msp-wrap msp-hero__grid">
        <div class="msp-hero__copy reveal">
          <h1 id="heroTitle" class="msp-h1">Your first research project,<br><span class="msp-h1__accent">taught from zero.</span></h1>
          <p class="msp-lede">
            Three recorded sessions that teach case reports, original studies, and systematic
            reviews and meta-analyses from the basics. No research experience needed. $20 per
            session, notes included.
          </p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="#reserve" data-cp-course="research-wise-days">Enroll Now</a>
            <a class="btn btn--outline btn--xl" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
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
          <div class="msp-stat reveal"><b data-count="90" data-suffix="+">90+</b><span>Students &amp; professionals guided</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="30" data-suffix="+">30+</b><span>Publications &amp; presentations</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="10" data-suffix="+">10+</b><span>Active projects running</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="65" data-suffix="+">65+</b><span>Projects mentored</span></div>
        </div>
      </div>
    </section>

    <!-- ============== THE PROBLEM ============== -->
    <section class="msp-section rw-alt" aria-labelledby="problemTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">The problem</span>
          <h2 id="problemTitle" class="msp-h2">Residency programs want research. Nobody shows you how to start.</h2>
        </div>
        <div class="rw-grid">
          <div class="rw-card reveal">
            <div class="rw-icon"><i data-lucide="compass" width="20" height="20"></i></div>
            <p class="rw-card__title">Which paper first?</p>
            <p class="rw-card__body">You don't know whether your first paper should be a case report, a study, or a review.</p>
          </div>
          <div class="rw-card reveal">
            <div class="rw-icon"><i data-lucide="flask-conical" width="20" height="20"></i></div>
            <p class="rw-card__title">No lab, no mentor, no data</p>
            <p class="rw-card__body">You don't have a lab, a mentor, or a dataset, so you never get past the idea stage.</p>
          </div>
          <div class="rw-card reveal">
            <div class="rw-icon"><i data-lucide="clock" width="20" height="20"></i></div>
            <p class="rw-card__title">An empty CV</p>
            <p class="rw-card__body">Months pass, and the research section of your CV is still empty.</p>
          </div>
        </div>
        <div class="rw-callout reveal">
          <p class="rw-callout__line">Every researcher started with one first project.</p>
          <p class="rw-callout__line rw-callout__line--accent">Across three sessions, you'll have yours.</p>
        </div>
      </div>
    </section>

    <!-- ============== THE SESSIONS ============== -->
    <section class="msp-section" id="sessions" aria-labelledby="sessionsTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">What's in the course</span>
          <h2 id="sessionsTitle" class="msp-h2">3 sessions. 3 types of paper. 9 hours.</h2>
          <p class="msp-sub">Each session is a full 3-hour recording with its Q&amp;A and structured notes. Buy the one you need now, or all three.</p>
        </div>
        <div class="rw-grid">

          <article class="rw-card rw-session reveal">
            <span class="rw-session__num">Session 1</span>
            <h3 class="rw-session__title">Master case reports and case series</h3>
            <span class="rw-session__by">With Shivani Ravipati</span>
            <p class="rw-card__body">Go from zero to your first case report, including how a case report is built section by section.</p>
            <div class="rw-leave"><strong>You leave with:</strong> the step-by-step process to publish your first case report.</div>
            <a class="btn btn--outline btn--sm rw-session__buy" href="#reserve" data-cp-course="research-wise-days" data-cp-days="1">Get Session 1 &middot; $20</a>
          </article>

          <article class="rw-card rw-session reveal">
            <span class="rw-session__num">Session 2</span>
            <h3 class="rw-session__title">Master original studies</h3>
            <span class="rw-session__by">With Muhammad Ahmad Barakat</span>
            <p class="rw-card__body">Design your first original study from scratch, using data you can actually get as a student.</p>
            <div class="rw-leave"><strong>You leave with:</strong> a first study design you can run with data you can easily reach.</div>
            <a class="btn btn--outline btn--sm rw-session__buy" href="#reserve" data-cp-course="research-wise-days" data-cp-days="2">Get Session 2 &middot; $20</a>
          </article>

          <article class="rw-card rw-session reveal">
            <span class="rw-session__num">Session 3</span>
            <h3 class="rw-session__title">Master systematic reviews and meta-analyses</h3>
            <span class="rw-session__by">With Muhammad Ahmad Barakat</span>
            <p class="rw-card__body">Go from a review question to a finished systematic review and meta-analysis.</p>
            <div class="rw-leave"><strong>You leave with:</strong> the step-by-step plan to publish your first systematic review and meta-analysis.</div>
            <a class="btn btn--outline btn--sm rw-session__buy" href="#reserve" data-cp-course="research-wise-days" data-cp-days="3">Get Session 3 &middot; $20</a>
          </article>

        </div>
      </div>
    </section>

    <!-- ============== AWARDS (shared, CRM-driven) ============== -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/awards-carousel.php'; ?>

    <!-- ============== HOW IT WORKS ============== -->
    <section class="msp-section rw-alt" aria-labelledby="howTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">How it works</span>
          <h2 id="howTitle" class="msp-h2">Pick a session, press play, start writing.</h2>
        </div>
        <ol class="rw-steps">
          <li class="rw-step reveal">
            <span class="rw-step__num">01</span>
            <div>
              <p class="rw-step__title">Choose your sessions</p>
              <p class="rw-card__body">Take one, two or all three. Each is $20, and you pay once in a secure popup on this page.</p>
            </div>
          </li>
          <li class="rw-step reveal">
            <span class="rw-step__num">02</span>
            <div>
              <p class="rw-step__title">Check your email</p>
              <p class="rw-card__body">We send your receipt and your login to our learning platform, where the recordings and notes live.</p>
            </div>
          </li>
          <li class="rw-step reveal">
            <span class="rw-step__num">03</span>
            <div>
              <p class="rw-step__title">Watch, then write</p>
              <p class="rw-card__body">Follow the recording at your own speed, pause whenever you like, and keep the notes open as you start your first draft.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- ============== WHO'S TEACHING (same cards as /research-catalyst) ============== -->
    <section class="msp-section rc-mentors" id="mentors" aria-labelledby="mentorsTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">Who's teaching</span>
          <h2 id="mentorsTitle" class="msp-h2">Taught by researchers who publish.</h2>
        </div>
        <div class="rc-mtr-list">

          <article class="rc-mtr reveal">
            <div class="rc-mtr__photo">
              <img src="/assets/Photos/Team-Members/Kaushik-Sreerama-Reddy-2026.webp" alt="Dr. Kaushik Sreerama Reddy" loading="lazy" decoding="async" />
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

          <?php /* Shivani Ravipati (taught Session 1): hidden. Same card as on /research-catalyst; remove these comment markers to bring it back.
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

        </div>
      </div>
    </section>

    <!-- ============== PRICE ============== -->
    <section class="msp-section rw-alt" id="reserve" aria-labelledby="priceTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">Price</span>
          <h2 id="priceTitle" class="msp-h2">$20 a session. Take one or all three.</h2>
        </div>
        <div class="rw-buy reveal">
          <div class="rw-buy__price">
            <span class="rw-buy__label">Recording + notes, per session</span>
            <span class="rw-buy__amount">$20</span>
            <span class="rw-buy__sub">All three sessions: $60</span>
          </div>
          <div class="rw-buy__main">
            <ul class="rw-buy__list">
              <li><i data-lucide="check" width="18" height="18"></i><span>The full recording of each session you choose (3 hours each), including that session's Q&amp;A</span></li>
              <li><i data-lucide="check" width="18" height="18"></i><span><strong>3 types of paper:</strong> case reports and case series, original studies, and systematic reviews and meta-analyses</span></li>
              <li><i data-lucide="check" width="18" height="18"></i><span>Structured notes for each session, so you can follow every step again when you sit down to write</span></li>
              <li><i data-lucide="check" width="18" height="18"></i><span>Self-paced on our learning platform, with no fixed dates</span></li>
            </ul>
            <a class="btn btn--primary btn--xl rw-buy__btn" id="checkout-btn" href="#reserve" data-cp-course="research-wise-days">Enroll Now</a>
            <p class="rw-buy__note">After checkout, we'll email your receipt and your login. See our <a href="/refund-policy">Refund &amp; Guarantee Policy</a> for how refunds are handled.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ============== WHAT'S NEXT ============== -->
    <section class="msp-section" aria-labelledby="nextTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">After Research Wise</span>
          <h2 id="nextTitle" class="msp-h2">When you're ready for the next step.</h2>
        </div>
        <div class="rw-next">
          <a class="rw-card rw-next__card reveal" href="/research-cohort">
            <span class="rw-session__num">Self-paced &middot; $99</span>
            <p class="rw-card__title">Research Cohort Access</p>
            <p class="rw-card__body">Nine recorded sessions on study design, writing, publishing and conferences, for once your first project is underway.</p>
            <span class="rw-next__go">Learn more <i data-lucide="arrow-right" width="15" height="15"></i></span>
          </a>
          <a class="rw-card rw-next__card reveal" href="/research-original">
            <span class="rw-session__num">Mentored &middot; $699</span>
            <p class="rw-card__title">Original Research</p>
            <p class="rw-card__body">A mentor on your own case report or study, from the first concept call to an accepted publication.</p>
            <span class="rw-next__go">Learn more <i data-lucide="arrow-right" width="15" height="15"></i></span>
          </a>
        </div>
      </div>
    </section>

    <!-- ============== FAQ ============== -->
    <section class="msp-section rc-faq rw-alt" id="faq" aria-labelledby="faqTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
          <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto;max-width:none">Your questions, answered.</h2>
        </div>
        <div class="accordion accordion--faq rc-faq__accordion reveal">
          <?php foreach ($rwFaqs as $faq): ?>
          <div class="accordion__item">
            <button class="accordion__head" type="button"><?php echo $faq['q']; ?></button>
            <div class="accordion__body"><?php echo $faq['a']; ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ============== FINAL CTA ============== -->
    <section class="rc-cta-wrap">
      <div class="msp-wrap">
        <div class="rc-cta rc-cta-card reveal">
          <h2 class="rc-cta__head">Your first project<br>starts with one session.</h2>
          <p class="rc-cta__sub">
            Pick the session for the paper you want to write first, or take all three for $60,
            and learn at your own pace.
          </p>
          <div class="rc-cta__actions">
            <a class="btn btn--primary btn--xl" href="#reserve" data-cp-course="research-wise-days">Enroll Now</a>
            <a class="btn btn--outline btn--xl rc-cta__outline" href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer">Text Us on WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    <script type="application/ld+json">
    <?php
    echo json_encode([
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(static function (array $faq): array {
            $plain = static function (string $html): string {
                return trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($html, ENT_QUOTES, 'UTF-8'))));
            };
            return [
                '@type'          => 'Question',
                'name'           => $plain($faq['q']),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $plain($faq['a'])],
            ];
        }, $rwFaqs),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    ?>
    </script>

    </main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/course-pay.php'; ?>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
