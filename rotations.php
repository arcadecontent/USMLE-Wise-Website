<?php
$pageTitle = "Clinical Rotations | USMLE Wise";
$pageDescription = "U.S. clinical rotation placements: gain hands-on experience, build strong LORs, and strengthen your residency application with mentored rotations across key specialties.";
$canonical = "https://usmlewise.com/rotations";
$bodyClass = "msp";
$stylesheets = [
    "/styles/rotations.css"
];
$scripts = [
    "/js/rotations.js"
];

// The browse section (cards + filters) renders from CRM data; see
// partials/rotations-browse.php, shared with /clinical-rotations.
$rotBrowseEyebrow = ''; // heading + subheading only, no label above
$rotBrowseTitle   = "U.S. clinical rotations";
$rotBrowseStacked = true; // subheading under the heading, not beside it
$rotBrowsePageSize = 12;  // first 12 placements, then a "Show more" button

// Catalog counts are REAL: computed from the same CRM feed as the cards, so the
// hero and the browse subtitle can never disagree with the grid. Rounded DOWN
// and shown as "80+" so a retired placement never leaves the copy overstating.
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/rotations.php';
$rotCatalogRows = usmlewise_rotations_payload()['rotations'] ?? [];
$rotCatalogStates = $rotCatalogSpecialties = [];
foreach ($rotCatalogRows as $rotCatalogRow) {
    $stateKey = strtolower(trim((string) ($rotCatalogRow['state_value'] ?? '')));
    $specKey  = strtolower(trim((string) ($rotCatalogRow['specialty_value'] ?? '')));
    if ($stateKey !== '') { $rotCatalogStates[$stateKey] = true; }
    if ($specKey !== '')  { $rotCatalogSpecialties[$specKey] = true; }
}
$rotCountFloor = static function (int $n): int {
    $step = $n >= 100 ? 10 : ($n >= 10 ? 5 : 1);
    return intdiv($n, $step) * $step;
};
$rotCountLabel = static function (int $n) use ($rotCountFloor): string {
    return (string) $rotCountFloor($n) . ($n >= 10 ? '+' : '');
};
$rotBrowseSub = ($rotCatalogRows && $rotCatalogSpecialties)
    ? 'Browse ' . $rotCountLabel(count($rotCatalogRows)) . ' placements across '
        . $rotCountLabel(count($rotCatalogSpecialties)) . ' specialties, most with a letter of recommendation.'
    : 'Browse U.S. clinical rotation placements across key specialties.';

// ============================================================================
// HERO TRACK-RECORD STATS: THREE OF FOUR BAR STATS + THE CARD ARE PLACEHOLDERS
// ----------------------------------------------------------------------------
// The "U.S. states covered" stat is real (computed above). Every OTHER number in
// this block and the card was invented as a stand-in so the layout could be
// reviewed. Replace each with a figure pulled from the CRM,
// using a definition you can defend, BEFORE this page is deployed. Do not ship
// it as-is: these are claims to prospective students.
//
//   Students placed   : distinct students who COMPLETED a rotation (not deposits)
//   Confirmed in 5 days: % of requests with a host-confirmed placement within
//                        5 business days of the deposit (matches /rotation-terms)
//   Received LOR      : % of completed rotations where the letter was delivered
//   Match rate (card) : of students who completed a rotation with us AND applied
//                       in the same cycle, the % who matched. Do not reuse the
//                       site-wide 88%: that figure covers all services.
// ============================================================================
$rotHeroProof = [
    ['n' => 150, 'dec' => 0, 'suffix' => '+', 'label' => 'Students placed on rotations'],
    ['n' => 92,  'dec' => 0, 'suffix' => '%', 'label' => 'Confirmed within 5 business days'],
    ['n' => 96,  'dec' => 0, 'suffix' => '%', 'label' => 'Received their letter of recommendation'],
    // REAL, not a placeholder. Dropped when the feed is empty rather than showing 0.
    ['n' => $rotCountFloor(count($rotCatalogStates)), 'dec' => 0, 'suffix' => count($rotCatalogStates) >= 10 ? '+' : '', 'label' => 'U.S. states covered'],
];
$rotHeroProof = array_values(array_filter($rotHeroProof, static function (array $s): bool { return $s['n'] > 0; }));
$rotHeroMatch = ['n' => 91, 'label' => 'Of rotation students matched', 'sub' => 'Same-cycle applicants'];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<main>
      <!-- ============== 1. HERO ============== -->
      <section class="msp-hero" aria-labelledby="heroTitle">
        <div class="msp-wrap msp-hero__grid">
          <div class="msp-hero__copy reveal">
            <h1 id="heroTitle" class="msp-h1">
              Build the U.S. Clinical Record
              <span class="msp-h1__accent">Your Application</span> Needs
            </h1>
            <p class="msp-lede">
              Rotation placements across key specialties, matched to your stage
              and goals. We handle placement, LOR strategy, and ERAS integration
              so every week moves your application forward.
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
                <source srcset="/assets/Photos/team-young-specialist-doctors-vertical-crop.webp" type="image/webp">
                <img src="/assets/Photos/team-young-specialist-doctors-vertical-crop.jpg" alt="IMG physician gaining U.S. clinical experience during a rotation" fetchpriority="high" decoding="async" />
              </picture>
            </div>
            <div class="msp-float-note">
              <span class="msp-float-note__num"><?php echo (int) $rotHeroMatch['n']; ?><small>%</small></span>
              <span class="msp-float-note__label"><?php echo htmlspecialchars($rotHeroMatch['label'], ENT_NOQUOTES, 'UTF-8'); ?></span>
              <span class="msp-float-note__sub"><?php echo htmlspecialchars($rotHeroMatch['sub'], ENT_NOQUOTES, 'UTF-8'); ?></span>
            </div>
          </div>
        </div>

        <div class="msp-bar msp-wrap" aria-label="Rotation track record">
          <div class="msp-bar__inner">
<?php foreach ($rotHeroProof as $rotHeroIdx => $rotHeroStat): ?>
<?php if ($rotHeroIdx > 0): ?>
            <div class="msp-divider" aria-hidden="true"></div>
<?php endif; ?>
            <div class="msp-stat reveal">
              <b data-count="<?php echo $rotHeroStat['n']; ?>"<?php echo $rotHeroStat['suffix'] !== '' ? ' data-suffix="' . $rotHeroStat['suffix'] . '"' : ''; ?><?php echo $rotHeroStat['dec'] > 0 ? ' data-decimal="' . (int) $rotHeroStat['dec'] . '"' : ''; ?>><?php echo number_format($rotHeroStat['n'], (int) $rotHeroStat['dec']) . $rotHeroStat['suffix']; ?></b>
              <span><?php echo htmlspecialchars($rotHeroStat['label'], ENT_NOQUOTES, 'UTF-8'); ?></span>
            </div>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ============== 2. ROTATIONS BROWSE ============== -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/rotations-browse.php'; ?>


      <!-- ============== 3. WHAT'S INCLUDED ============== -->
      <section
        class="msp-section msp-services"
        id="services"
        aria-labelledby="servicesTitle"
      >
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">What's included</span>
            <h2 id="servicesTitle" class="msp-h2">
              Every rotation type, matched to what your application actually needs
            </h2>
            <p class="msp-sub">
              From electives to sub-internships to research rotations. The type
              determines the LOR you earn and the USCE you document.
            </p>
          </div>

          <div class="msp-services__grid">
            <div class="msp-svc reveal">
              <span class="msp-svc__no">01</span>
              <div>
                <h3>Rotation Type Matching</h3>
                <p>
                  Elective, sub-internship, externship, research elective, or
                  observership. We identify which type closes the gap in your
                  application and place you with accredited U.S. sites.
                </p>
              </div>
            </div>
            <div class="msp-svc reveal">
              <span class="msp-svc__no">02</span>
              <div>
                <h3>LOR Strategy</h3>
                <p>
                  Strong letters don't happen by default. We coach you on
                  building the attending relationship from week one so your LOR
                  reflects specific clinical skills, not just attendance.
                </p>
              </div>
            </div>
            <div class="msp-svc reveal">
              <span class="msp-svc__no">03</span>
              <div>
                <h3>USCE Documentation</h3>
                <p>
                  Every rotation produces verifiable U.S. clinical experience.
                  We frame it correctly in your ERAS CV so it reads as
                  practice-ready to the programs reviewing your file.
                </p>
              </div>
            </div>
            <div class="msp-svc reveal">
              <span class="msp-svc__no">04</span>
              <div>
                <h3>On-Rotation Coaching</h3>
                <p>
                  EMR navigation, team rounding, concise presentations: the
                  habits attendings notice and program directors ask about. We
                  prepare you before you arrive and coach you through.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>


      <!-- ============== 6. PROCESS ============== -->
      <section
        class="msp-section msp-process"
        id="process"
        aria-labelledby="processTitle"
      >
        <div class="msp-wrap">
          <div class="msp-head reveal">
            <span class="msp-eyebrow">How it works</span>
            <h2 id="processTitle" class="msp-h2">
              From search to letter in three clear steps
            </h2>
          </div>
          <ol class="msp-steps" aria-label="Process steps">
            <li class="msp-step reveal">
              <div class="msp-step__marker" aria-hidden="true"></div>
              <div class="msp-step__content">
                <span class="msp-step__label" aria-hidden="true">Step 01</span>
                <span class="msp-step__ghost" aria-hidden="true">01</span>
                <h3>Browse and reserve your placement</h3>
                <p>
                  Compare placements by specialty, state, price, and setting,
                  then pick the one that fits your goals and timeline. Reserve
                  it and we request the spot with the host site.
                </p>
              </div>
            </li>
            <li class="msp-step reveal">
              <div class="msp-step__marker" aria-hidden="true"></div>
              <div class="msp-step__content">
                <span class="msp-step__label" aria-hidden="true">Step 02</span>
                <span class="msp-step__ghost" aria-hidden="true">02</span>
                <h3>Send the host site's paperwork</h3>
                <p>
                  Provide the documents the site requires, commonly transcripts,
                  immunization records, and ID, so your request can be
                  processed. Hit the deadlines and your start date stays on
                  track.
                </p>
              </div>
            </li>
            <li class="msp-step reveal">
              <div class="msp-step__marker" aria-hidden="true"></div>
              <div class="msp-step__content">
                <span class="msp-step__label" aria-hidden="true">Step 03</span>
                <span class="msp-step__ghost" aria-hidden="true">03</span>
                <h3>Rotate and earn your letter</h3>
                <p>
                  When the site confirms your spot, your rotation begins. Work
                  closely with your attending and finish with a
                  performance-based letter of recommendation for your
                  residency application.
                </p>
              </div>
            </li>
          </ol>
        </div>
      </section>

      <!-- Video lightbox -->
      <div
        class="msp-lightbox"
        id="mspLightbox"
        role="dialog"
        aria-modal="true"
        aria-label="Student testimonial video"
        hidden
      >
        <button class="msp-lightbox__close" aria-label="Close video">
          &times;
        </button>
        <div class="msp-lightbox__frame">
          <iframe
            id="mspLightboxIframe"
            src=""
            allow="autoplay; fullscreen"
            allowfullscreen
            frameborder="0"
            title="Student testimonial video"
          ></iframe>
        </div>
      </div>

      <!-- ============== 10. FAQ ============== -->
      <section class="msp-section msp-faq" id="faq" aria-labelledby="faqTitle">
        <div class="msp-wrap">
          <div class="msp-head reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
            <h2 id="faqTitle" class="msp-h2" style="margin-inline:auto">
              Questions you may have
            </h2>
          </div>
          <div class="accordion accordion--faq reveal">
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Why is U.S. clinical experience important?
              </button>
              <div class="accordion__body">
                It demonstrates familiarity with the U.S. healthcare system and strengthens residency applications.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                How do I choose the right rotation?
              </button>
              <div class="accordion__body">
                We help students select opportunities based on specialty interests and residency goals.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Are rotations IMG-friendly?
              </button>
              <div class="accordion__body">
                Yes. Our opportunities are selected with IMG applicants in mind, including those who need U.S. clinical experience for their application, and they are open to other applicants too.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Do rotations provide Letters of Recommendation?
              </button>
              <div class="accordion__body">
                Requirements vary by site and physician. We discuss expectations before placement.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What documents are required?
              </button>
              <div class="accordion__body">
                Requirements vary by institution but commonly include transcripts, immunizations, and identification documents.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Can graduates participate?
              </button>
              <div class="accordion__body">
                Yes. Many opportunities are available for both students and graduates.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                How early should I apply?
              </button>
              <div class="accordion__body">
                We recommend applying several months in advance to secure preferred dates.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                Which specialties are available?
              </button>
              <div class="accordion__body">
                Availability varies throughout the year and depends on site capacity.
              </div>
            </div>
            <div class="accordion__item">
              <button class="accordion__head" type="button">
                What are the terms for a placement?
              </button>
              <div class="accordion__body">
                A $500 deposit secures your request and is refunded in full if we cannot
                secure a matching placement within 5 business days. Once the host site
                confirms, the deposit is non-refundable and the balance is due before you
                start. Placements also involve background screening, document deadlines,
                and strict scope-of-practice rules. Everything is set out in our
                <a href="/rotation-terms">Clinical Rotation Terms</a>, which we recommend
                reading before you enroll.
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
          <div class="msp-cta-a msp-cta-a--simple reveal">
            <div class="msp-cta-a__content">
              <h2 id="ctaTitle" class="msp-h2 msp-h2--invert">
                Ready for your<br /><em>U.S. clinical rotation?</em>
              </h2>
              <p class="msp-cta__sub">
                Browse open placements, or book a free call and we'll help you
                choose the right one.
              </p>
              <div class="msp-cta-row">
                <a
                  class="btn btn--primary btn--xl"
                  href="https://team.manikmadaan.com/guidance-call/book"
                  target="_blank"
                  rel="noopener noreferrer"
                  >Book a Free Guidance Call</a
                >
                <a class="btn btn--outline btn--xl" href="#rotations"
                  >Browse Rotations</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
