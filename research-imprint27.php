<?php
$pageTitle = "IMPRINT'27 Research Symposium, online | USMLE Wise";
$pageDescription = "Take part in IMPRINT'27 online: four webinars, a live online presentation slot, certificates and the Best Online Presentation award. A student-led medical and dental research symposium, mid-April 2027. USMLEWise is a sponsor.";
$canonical = "https://usmlewise.com/research-imprint27";
$bodyClass = "msp";
$stylesheets = [
    "/styles/research-catalyst.css",
    "/styles/research-program.css",
    "/styles/blog.css",
    "/styles/research-imprint.css"
];
$scripts = [
    "/js/research-catalyst.js",
    "/js/research-imprint.js"
];

// Everything that changes between editions of the event lives here. The same values are
// handed to js/research-imprint.js, which works out the registration state, the countdown
// and the time-zone conversions from them.
// The online ticket is paid in the on-page popup (partials/course-pay.php, product
// "imprint27-online"). The prices, the early-price date and the closing date charged are
// set on Mastery (src/lib/imprint.ts), so change both together. The buyer is emailed a
// confirmation; USMLE Wise and MEDMARK are emailed the attendee's details.
$imRegisterUrl = 'https://wa.me/19192015700';  // Fallback if the checkout popup cannot load.
$imAbstractUrl = 'https://www.medmarkorg.com/symposium#abstracts';
$imPageUrl     = 'https://www.medmarkorg.com/symposium';
$imMail        = 'medmark.researchhh@gmail.com';
$imRelations   = 'medmark.relations@gmail.com';   // External Affairs: sponsors and partners
// Key dates. The next-abstract-deadline line and the "Next" chip are worked out from these by js/research-imprint.js.
$imDates = [
    ['25 December 2026', 'Registration opens'],
    ['31 January 2027',  'Abstract submissions close (main and international rounds together)'],
    ['28 February 2027', 'Shortlist for the online live slots announced. Last day of the early price'],
    ['1 March 2027',     'Late registration prices start'],
    ['15 March 2027',    'Registration closes'],
    ['5 April 2027',     'Posters and slides due'],
    ['8 April 2027',     'Technical rehearsal for every physical & online presenter'],
    ['Mid-April 2027',   "IMPRINT'27 day (exact date to be confirmed)"],
];
// Webinars: date, time, topic (empty = to be decided), speaker(s).
$imWebinars = [
    ['Wed 27 January 2027',  '18:00 Georgia, 19:30 India', '', 'Dr Kaushik Sreerama Reddy (MBBS, Post Doc at University of Pittsburgh)'],
    ['Wed 17 February 2027', '18:00 Georgia, 19:30 India', '', 'Prof Pascale Salameh (Professor of Epidemiology, PharmD, MPH, PhD, HDR)'],
    ['Wed 10 March 2027',    '18:00 Georgia, 19:30 India', '', 'Nandini Naik (USMLEWise Projects Senior Fellow) and Abhinay Sunkara (USMLEWise Education Senior Fellow)'],
    ['Wed 31 March 2027',    '18:00 Georgia, 19:30 India', '', 'Dr Nino Buadze (Epidemiologist, Public Health Expert and Field Epidemiology Mentor)'],
];
$imConfig = [
    'registerUrl' => $imRegisterUrl,
    'abstractUrl' => $imAbstractUrl,
    'pageUrl'     => $imPageUrl,
    'opens'       => '2026-12-25',
    'closes'      => '2027-03-15',
    'earlyUntil'  => '2027-02-28', // last day of the early price (the late price applies from the next day); must match IMPRINT_EARLY_ENDS on Mastery and the price line in js/course-pay.js
    'tzHours'     => 4,           // the organiser's time zone: Georgia, UTC+4
    'dates'       => $imDates,
    'webinars'    => $imWebinars,
];
$h = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main id="im-root" data-config="<?= $h(json_encode($imConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>">

      <!-- ============== HERO ============== -->
      <section class="msp-hero" aria-labelledby="heroTitle">
        <div class="msp-wrap msp-hero__grid">
          <div class="msp-hero__copy reveal">
            <p class="im-presents">USMLEWise is a sponsor of <b>IMPRINT'27 Research Symposium</b></p>
            <div class="im-org-inline">
              <img src="/assets/imprint27/medmark-logo.png" alt="" width="52" height="60" decoding="async" />
              <span><small>Organized by</small><b>MEDMARK</b></span>
            </div>
            <h1 id="heroTitle" class="msp-h1 im-h1">
              Present your research online. <span class="msp-h1__accent">Learn to write it up and publish it.</span>
            </h1>
            <p class="msp-lede">
              A student-led medical and dental research symposium organized by MEDMARK in Tbilisi, Georgia. This page is for taking part online: join the webinars and present live from wherever you are.
            </p>
            <div class="msp-cta-row">
              <span id="im-reg-slot" class="im-reg-slot"><a class="btn btn--primary btn--xl" href="<?= $h($imRegisterUrl) ?>" data-cp-course="imprint27-online">Register to take part online</a></span>
              <a class="btn btn--outline btn--xl im-abs-link" href="<?= $h($imAbstractUrl) ?>" target="_blank" rel="noopener noreferrer">Submit an abstract</a>
            </div>
            <p class="im-hint">Pay for your online ticket here and you are registered. No other form needed.</p>
            <div class="im-count" id="im-count" role="group" aria-label="Registration countdown">
              <p class="im-count__h">Registration opens 25 December 2026 and closes 15 March 2027.</p>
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
              <div class="im-organizer">
                <img src="/assets/imprint27/medmark-logo.png" alt="MEDMARK logo" width="52" height="60" decoding="async" />
                <span><small>Organized by</small><b>MEDMARK</b></span>
              </div>
            </div>
          </div>
        </div>

        <div class="msp-bar msp-wrap" aria-label="Event facts">
          <div class="msp-bar__inner">
            <div class="im-fact reveal"><span>Date</span><b>Mid-April 2027 (exact date to be confirmed)</b></div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="im-fact reveal"><span>Format</span><b>Online, from anywhere</b></div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="im-fact reveal"><span>Hosted from</span><b>Caucasus International University, Tbilisi</b></div>
            <div class="msp-divider" aria-hidden="true"></div>
            <div class="im-fact reveal"><span>Online ticket</span><b>$20 early, $25 late (US dollars)</b></div>
          </div>
        </div>
      </section>

      <!-- ============== WHY TAKE PART ============== -->
      <section class="msp-section rp-includes" id="why" aria-labelledby="whyTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="whyTitle" class="msp-h2">Why it is worth your time</h2>
            <p class="msp-sub">USMLEWise helps international medical graduates and US medical students with the USMLE exams and the residency Match. Research experience is part of that picture, so we back events where students present real work.</p>
          </div>
          <div class="rp-includes__grid">
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="presentation" width="18" height="18"></i></div>
              <span class="im-kicker">Present</span>
              <h3 class="rp-include__head">Present live, from anywhere</h3>
              <p>Give a live online presentation of about 10 minutes (8 to present, 2 for questions), projected in front of the same panel of researchers, medical educators and healthcare professionals that judges the symposium. Presentations are research experience you can list on a residency application.</p>
            </div>
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="book-open" width="18" height="18"></i></div>
              <span class="im-kicker">Learn</span>
              <h3 class="rp-include__head">Four webinars before the day</h3>
              <p>Choosing a research question, writing a strong abstract and designing a poster, presenting in 8 minutes, and publishing student research. Each lasts about 60 minutes, sometimes up to twice that, and is recorded.</p>
            </div>
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="award" width="18" height="18"></i></div>
              <span class="im-kicker">Be recognized</span>
              <h3 class="rp-include__head">Certificates and awards</h3>
              <p>Attendees receive a CPD Certificate of Attendance, and every accepted online presenter receives a Certificate of Presentation. There is also a Best Online Presentation award. CPD credits are open to participants around the world who attend online, and their number depends on how many webinars you attend.</p>
            </div>
          </div>

          <div class="im-proof">
            <span class="im-kicker">The USMLEWise research team in 2026</span>
            <div class="msp-bar" aria-label="The USMLEWise research team in 2026">
              <div class="msp-bar__inner">
                <div class="msp-stat reveal"><b data-count="24" data-suffix="">24</b><span>accepted presentations</span></div>
                <div class="msp-divider" aria-hidden="true"></div>
                <div class="msp-stat reveal"><b data-count="21" data-suffix="">21</b><span>students mentored</span></div>
                <div class="msp-divider" aria-hidden="true"></div>
                <div class="msp-stat reveal"><b data-count="12" data-suffix="">12</b><span>conferences and symposia</span></div>
                <div class="msp-divider" aria-hidden="true"></div>
                <div class="msp-stat reveal"><b data-count="6" data-suffix="">6</b><span>awards and honors</span></div>
              </div>
            </div>
            <p class="im-note">Including an ACG Presidential Award and Best Oral Presentation. IMPRINT'27 is run by MEDMARK, whose Founder and Director, Muhammad Barakat, is also Research Lead and Principal Research Fellow at USMLEWise.</p>
          </div>
        </div>
      </section>

      <!-- ============== WAYS TO TAKE PART ============== -->
      <section class="msp-section rp-includes im-alt" id="ways" aria-labelledby="waysTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="waysTitle" class="msp-h2">Choose how you want to take part online</h2>
            <p class="msp-sub">Pick the one that fits you. Many people do both.</p>
          </div>
          <div class="rp-includes__grid">
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="video" width="18" height="18"></i></div>
              <span class="im-kicker">Attend</span>
              <h3 class="rp-include__head">Join the webinars</h3>
              <p>The online ticket includes the pre-symposium webinars, recorded for the MEDMARK website. Each one is shown in your own time zone below.</p>
              <a class="im-go" href="#tickets">See online tickets &rarr;</a>
            </div>
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="mic" width="18" height="18"></i></div>
              <span class="im-kicker">Present</span>
              <h3 class="rp-include__head">Present live online</h3>
              <p>Submit an abstract for one of up to twelve live online slots. About 10 minutes each: 8 to present and 2 for questions. Every online presenter gets a certificate.</p>
              <a class="im-go im-abs-link" href="<?= $h($imAbstractUrl) ?>" target="_blank" rel="noopener noreferrer">Submit an abstract &rarr;</a>
            </div>
            <div class="rp-include reveal">
              <div class="rp-include__icon"><i data-lucide="handshake" width="18" height="18"></i></div>
              <span class="im-kicker">Partner</span>
              <h3 class="rp-include__head">Sponsor or partner with us</h3>
              <p>Write to the External Affairs team and they will send you the details.</p>
              <a class="im-go" href="mailto:<?= $h($imRelations) ?>">Write to External Affairs &rarr;</a>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== TICKETS ============== -->
      <section class="msp-section" id="tickets" aria-labelledby="ticketsTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="ticketsTitle" class="msp-h2">Online tickets</h2>
            <p class="msp-sub">There is one online ticket. Prices are in US dollars. Pay on this page and your confirmation arrives by email.</p>
          </div>
          <div class="rc-payment reveal">
            <div class="rc-payment__inner">
              <div>
                <span class="rc-sec-label">Online ticket</span>
                <div class="im-prices"><span data-p="early">Early $20</span><span data-p="late">Late $25</span></div>
                <p class="rc-payment__note">Join online, with the pre-symposium webinars</p>
                <p class="rc-payment__note im-early-txt" style="margin-top:10px">The early price applies until 28 February 2027. After that the late price applies.</p>
              </div>
              <span id="im-reg-slot2" class="im-reg-slot"><a class="btn btn--primary" href="<?= $h($imRegisterUrl) ?>" data-cp-course="imprint27-online">Register to take part online</a></span>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== KEY DATES ============== -->
      <section class="msp-section im-alt" id="dates" aria-labelledby="datesTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="datesTitle" class="msp-h2">Key dates</h2>
            <p class="msp-sub">Dates may move slightly. The final dates are confirmed on the MEDMARK symposium page.</p>
          </div>
          <ol class="im-dates reveal" id="im-dates-list">
            <?php foreach ($imDates as $d): ?>
            <li data-date="<?= $h($d[0]) ?>"><span class="im-dt"><?= $h($d[0]) ?></span><span><?= $h($d[1]) ?></span></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </section>

      <!-- ============== WEBINARS ============== -->
      <section class="msp-section" id="webinars" aria-labelledby="webinarsTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="webinarsTitle" class="msp-h2">Pre-symposium webinars</h2>
            <p class="msp-sub">Four online sessions on Wednesdays, about 60 minutes each and sometimes up to twice that, recorded for the MEDMARK website. Recordings go up within 48 hours.</p>
          </div>
          <ul class="im-web reveal" id="im-web-list">
            <?php foreach ($imWebinars as $i => $w): ?>
            <li data-i="<?= $i ?>"><strong>Webinar <?= $i + 1 ?>: <?= $h($w[0]) ?></strong><span><?= $h($w[1]) ?></span><span>Topic: <?= $w[2] !== '' ? $h($w[2]) : 'to be decided' ?></span><?php if (!empty($w[3])): ?><span><?= preg_match('/\)\s+and\s+/', $w[3]) ? 'Speakers' : 'Speaker' ?>: <?= $h($w[3]) ?></span><?php endif; ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="im-cal-all" id="im-cal-all"></p>
        </div>
      </section>

      <!-- ============== ABSTRACTS ============== -->
      <section class="msp-section im-alt" id="abstracts" aria-labelledby="abstractsTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="abstractsTitle" class="msp-h2">Submitting an abstract</h2>
          </div>
          <div class="im-read reveal">
            <p>Applicants use the MEDMARK Abstract Template and submit through the MEDMARK website. Abstract submissions are open now and close on <strong>31 January 2027</strong>, for the main and the international round together.</p>
            <p>Selection is a funnel, not a flat yes or no. Two reviewers read every abstract. A shortlist is invited to a live slot, and a smaller group competes for the judged prize. INSPECT-LB is the abstract selection and judging partner. Abstracts are judged by PhD researchers and US doctors.</p>
            <p>For online presenters, the shortlist for the live online slots is announced on <strong>28 February 2027</strong>, and every online presenter joins a technical rehearsal on <strong>8 April 2027</strong>. Posters and slides are due on <strong>5 April 2027</strong>.</p>
            <div class="msp-cta-row" style="margin-top:var(--space-6)">
              <a class="btn btn--primary btn--xl im-abs-link" href="<?= $h($imAbstractUrl) ?>" target="_blank" rel="noopener noreferrer">Submit an abstract</a>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== PRIZE & CERTIFICATES ============== -->
      <section class="msp-section rp-includes" id="awards" aria-labelledby="awardsTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="awardsTitle" class="msp-h2">Prize and certificates</h2>
          </div>
          <div class="rp-includes__grid im-grid2">
            <div class="rp-include reveal">
              <span class="im-kicker">Prize</span>
              <ul class="im-list">
                <li><strong>Best Online Presentation</strong>, for the best live online presentation.</li>
              </ul>
              <p class="im-note" style="margin-top:6px">The full list of awards is on the <a href="https://www.medmarkorg.com/symposium#awards" target="_blank" rel="noopener noreferrer">MEDMARK symposium page</a>.</p>
            </div>
            <div class="rp-include reveal">
              <span class="im-kicker">Certificates</span>
              <ul class="im-list">
                <li><strong>CPD Certificate of Attendance</strong> for attendees, signed by the Research Advisors and jury.</li>
                <li><strong>Certificate of Presentation</strong> for every accepted online presenter. Co-authors do not receive certificates.</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== SPONSORS & PARTNERS ============== -->
      <section class="msp-section rp-includes im-alt" id="partners" aria-labelledby="partnersTitle">
        <div class="msp-wrap">
          <div class="msp-head msp-head--stacked reveal">
            <h2 id="partnersTitle" class="msp-h2">Sponsors and partners</h2>
          </div>
          <span class="im-kicker" style="margin-bottom:12px">Sponsors</span>
          <div class="rp-includes__grid im-grid2">
            <div class="rp-include reveal">
              <div class="im-logo-box"><img class="im-logo" src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="" width="143" height="34" loading="lazy" /></div>
              <h3 class="rp-include__head">USMLEWise</h3>
              <p>A USMLE and residency Match prep service for medical students and international medical graduates, from structured exam prep to Match advice.</p>
            </div>
            <div class="rp-include reveal">
              <div class="im-logo-box"><img class="im-logo im-logo--white" src="/assets/imprint27/oneline-logo.webp?v=2" alt="" width="500" height="483" style="height:76px" loading="lazy" /></div>
              <h3 class="rp-include__head">OneLine</h3>
              <p>One Line Enterprises LLP, an Indian enterprise in people and practice: HR services, and medical training aids such as suturing kits, life-support manikins and IV training arms.</p>
            </div>
          </div>
          <span class="im-kicker" style="margin:34px 0 12px">Partners</span>
          <div class="rp-includes__grid im-grid2">
            <div class="rp-include reveal">
              <div class="im-logo-box"><img class="im-logo im-logo--white" src="/assets/imprint27/inspect-lb-logo.webp?v=2" alt="" width="720" height="266" style="height:auto;max-width:200px" loading="lazy" /></div>
              <h3 class="rp-include__head">INSPECT-LB</h3>
              <p>Abstract selection and judging partner.</p>
            </div>
            <div class="rp-include reveal">
              <div class="im-logo-box"><img class="im-logo im-logo--white" src="/assets/imprint27/medmark-logo.png" alt="" width="52" height="60" style="height:64px" loading="lazy" /></div>
              <h3 class="rp-include__head">MEDMARK</h3>
              <p>Core partner and organizer.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ============== FAQ ============== -->
      <section class="msp-section rc-faq" id="faq" aria-labelledby="faqTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto;max-width:none">Your questions, answered.</h2>
            <p class="msp-sub" style="margin-inline:auto;text-wrap:balance">Cannot find yours? Write to <a href="mailto:<?= $h($imMail) ?>"><?= $h($imMail) ?></a>.</p>
          </div>
          <div class="accordion accordion--faq rc-faq__accordion reveal">
            <?php
            $imFaq = [
                ["What is IMPRINT'27?", "A student-led medical and dental research symposium organized by MEDMARK in Tbilisi, Georgia, with keynote talks, workshops, panel discussions, and oral and poster presentations. This page is for taking part online."],
                ["When is it?", "Mid-April 2027 (exact date to be confirmed). The exact date is announced as soon as it is confirmed."],
                ["Who can take part?", "Students and early-career researchers in medicine and dentistry, including through the international abstract round. To present, you need an accepted abstract."],
                ["How much does it cost?", 'The online ticket is $20 if you register early and $25 after that. All prices are in US dollars. <span class="im-early-txt">The early price applies until 28 February 2027. After that the late price applies.</span>'],
                ["When do registration and abstract submissions close?", "Registration opens 25 December 2026 and closes 15 March 2027. Abstract submissions are open now and close on 31 January 2027, for the main and the international round together."],
                ["How does taking part online work?", "Pay for the online ticket on this page and you are registered. MEDMARK, the organizer, sends your joining links before each session. To present, submit an abstract as well. Online presenters get a live slot of about 10 minutes (8 to present, 2 for questions), projected in front of the same judging panel. There are up to twelve online slots, every online presenter gets a certificate, and there is a Best Online Presentation award."],
                ["What time are the webinars where I live?", "They start at 18:00 in Georgia (UTC+4), which is 19:30 in India. This page shows each webinar in your own time zone, and every webinar has an Add to calendar button."],
                ["How do I submit an abstract?", "Use the MEDMARK Abstract Template and submit through the MEDMARK website. Two reviewers read every abstract. A shortlist is invited to a live slot, and a smaller group competes for the judged prize. Abstracts are judged by PhD researchers and US doctors."],
                ["Are the webinars recorded?", "Yes. Each webinar lasts about 60 minutes and sometimes up to twice that. They are recorded for the MEDMARK website, and recordings go up within 48 hours."],
                ["Will I get a certificate?", "Attendees receive a CPD Certificate of Attendance. Accepted online presenters receive a Certificate of Presentation; co-authors do not. CPD credits are open to participants around the world who attend online. The number of credits is decided and announced with the registration details, and it depends on how many webinars you attend."],
                ["Who do I write to?", 'The research team answers questions about abstracts, registration and the webinars at medmark.researchhh@gmail.com. The Directory handles CPD, feedback, certificates and fees at medmark.org@gmail.com. Sponsors and partners write to the External Affairs team at ' . $imRelations . '.'],
            ];
            foreach ($imFaq as $qa): ?>
            <div class="accordion__item">
              <button class="accordion__head" type="button"><?= $h($qa[0]) ?></button>
              <div class="accordion__body"><?= $qa[1] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ============== FINAL CTA ============== -->
      <section class="rc-cta-wrap" aria-labelledby="ctaTitle">
        <div class="msp-wrap">
          <div class="rc-cta rc-cta-card reveal">
            <h2 id="ctaTitle" class="rc-cta__head">Take part in IMPRINT'27</h2>
            <p class="rc-cta__sub">Get your online ticket here. To present, submit an abstract on the MEDMARK website as well.</p>
            <div class="rc-cta__actions">
              <a class="btn btn--primary btn--xl im-abs-link" href="<?= $h($imAbstractUrl) ?>" target="_blank" rel="noopener noreferrer">Submit an abstract</a>
              <span id="im-reg-slot3" class="im-reg-slot"><a class="btn btn--outline btn--xl rc-cta__outline" href="<?= $h($imRegisterUrl) ?>" data-cp-course="imprint27-online">Register to take part online</a></span>
            </div>
          </div>
        </div>
      </section>

      <div class="im-credit">
        <div class="msp-wrap">
          <p>IMPRINT'27 is organized by <a href="https://www.medmarkorg.com/symposium" target="_blank" rel="noopener noreferrer">MEDMARK</a> at Caucasus International University, Tbilisi, Georgia. USMLEWise is a sponsor.</p>
          <p>Abstracts, registration and webinars: <a href="mailto:medmark.researchhh@gmail.com">medmark.researchhh@gmail.com</a>. CPD, feedback, certificates and fees: <a href="mailto:medmark.org@gmail.com">medmark.org@gmail.com</a>.</p>
        </div>
      </div>

    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/course-pay.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
