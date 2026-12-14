<?php
// Each live crash course shows its next start date (data/crash-course-cohorts.php).
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php';
$ccNavLive = static function (string $step): string {
    $c = uwcc_live_cohort($step);
    if ($c['state'] !== 'open') return 'Live · next dates soon';
    return $c['started'] ? 'Live · enrolling now' : 'Live · starts ' . $c['start']->format('M j');
};
?>
<!-- ============== NAV ============== -->
<header class="msp-nav" id="mspNav">
  <div class="msp-wrap msp-nav__inner">
    <a class="msp-brand" href="/" aria-label="USMLE Wise home">
      <img src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" height="36" />
    </a>
    <nav class="msp-nav__links" aria-label="Primary">
      <a href="/">Home</a>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/coaching">Exam Coaching <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <a href="/coaching" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">All Courses</span>
            <span class="msp-nav__dd-meta">Step 1, Step 2 CK &amp; Step 3</span>
          </a>
          <?php foreach ([['step1', 'Step 1'], ['step2', 'Step 2'], ['step3', 'Step 3']] as [$ccKey, $ccName]): ?>
          <a href="<?= uwcc_page_url($ccKey, 'live') ?>" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name"><?= $ccName ?> Live Course</span>
            <span class="msp-nav__dd-meta"><?= htmlspecialchars($ccNavLive($ccKey), ENT_QUOTES, 'UTF-8') ?></span>
          </a>
          <a href="<?= uwcc_page_url($ccKey, 'recorded') ?>" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name"><?= $ccName ?> Recorded Course</span>
            <span class="msp-nav__dd-meta">Recorded &middot; start anytime</span>
          </a>
          <?php endforeach; ?>
          <a href="/coaching-step1-mastery" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Step 1 Mastery</span>
            <span class="msp-nav__dd-meta">6-month &middot; From the basics</span>
          </a>
          <a href="/coaching-step23-mastery" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">NBME Style Coaching</span>
            <span class="msp-nav__dd-meta">NBME &middot; Step 1 &amp; Step 2</span>
          </a>
          <a href="/coaching-tutoring" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">1:1 Tutoring</span>
            <span class="msp-nav__dd-meta">Done-with-you</span>
          </a>
        </div>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
            <a href="/rotations">Rotations <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
            <div class="msp-nav__dropdown">
              <a href="/rotations" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Rotations Overview</span>
                <span class="msp-nav__dd-meta">Placements, LORs &amp; USCE</span>
              </a>
              <a href="/clinical-rotations" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Rotations List</span>
                <span class="msp-nav__dd-meta">Browse all placements</span>
              </a>
            </div>
          </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/research">Research <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <a href="/research" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Research Packages</span>
            <span class="msp-nav__dd-meta">All programs &amp; services</span>
          </a>
          <a href="/research-coauthor" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Get Published</span>
            <span class="msp-nav__dd-meta">4 packages &middot; $300&ndash;$1,000</span>
          </a>
          <a href="/research-catalyst" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Research Catalyst</span>
            <span class="msp-nav__dd-meta">Flagship &middot; 12-month program</span>
          </a>
          <a href="/research-j1-fellowship" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">J-1 Research Fellowship Placement</span>
            <span class="msp-nav__dd-meta">12-month &middot; Placement service</span>
          </a>
          <a href="/research-wise" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Research Wise</span>
            <span class="msp-nav__dd-meta">Live &middot; 3 Sunday sessions</span>
          </a>
          <a href="/research-networking" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Strategic Networking Program</span>
            <span class="msp-nav__dd-meta">Live &middot; Per outreach cycle</span>
          </a>
          <a href="/research-junior-scientist" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Junior Scientist Program</span>
            <span class="msp-nav__dd-meta">Live &middot; Mentored</span>
          </a>
          <div class="msp-nav__dd-item msp-nav__dd-item--has-sub">
            <button type="button" class="msp-nav__dd-sub-trigger" aria-haspopup="true">
              <span class="msp-nav__dd-name">Research Courses</span>
              <i data-lucide="chevron-right" width="12" height="12" class="msp-nav__dd-sub-caret"></i>
            </button>
            <div class="msp-nav__dd-sub">
              <a href="/research-cohort" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Research Cohort Access</span>
                <span class="msp-nav__dd-meta">Recorded &middot; Self-paced</span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/match">Match <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <a href="/match" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Match Overview</span>
            <span class="msp-nav__dd-meta">End-to-end residency support</span>
          </a>
          <a href="/match-lor" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">LOR Editing</span>
            <span class="msp-nav__dd-meta">Letters of Recommendation</span>
          </a>
          <a href="/match-eras-cv" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">ERAS CV</span>
            <span class="msp-nav__dd-meta">CV overhaul</span>
          </a>
          <a href="/match-ps3x" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Personal Statement</span>
            <span class="msp-nav__dd-meta">PS3X</span>
          </a>
          <a href="/match-interview" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Interview Preparation</span>
            <span class="msp-nav__dd-meta">Mock interviews &middot; Strategy</span>
          </a>
          <a href="/match-soap" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">SOAP Match Support</span>
            <span class="msp-nav__dd-meta">Real-time scramble guidance</span>
          </a>
          <a href="/match-signaling" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Program Signaling Strategy</span>
            <span class="msp-nav__dd-meta">Gold &amp; Silver signal planning</span>
          </a>
          <div class="msp-nav__dd-item msp-nav__dd-item--has-sub">
            <button type="button" class="msp-nav__dd-sub-trigger" aria-haspopup="true">
              <span class="msp-nav__dd-name">Match Courses</span>
              <i data-lucide="chevron-right" width="12" height="12" class="msp-nav__dd-sub-caret"></i>
            </button>
            <div class="msp-nav__dd-sub">
              <a href="/match-mentorship" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Match Membership</span>
                <span class="msp-nav__dd-meta">Recorded masterclasses &middot; 3X framework</span>
              </a>
              <a href="/match-advanced-interviewing" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Advanced Interviewing</span>
                <span class="msp-nav__dd-meta">Dr. Manik's course &middot; $399</span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/match-maker">Free Tools <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <a href="/mastery" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Course Platform</span>
            <span class="msp-nav__dd-meta">Every course in one place</span>
          </a>
          <a href="/qbank" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Qbank</span>
            <span class="msp-nav__dd-meta">Step 1 questions &middot; Free to start</span>
          </a>
          <a href="/match-maker" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Match Maker</span>
            <span class="msp-nav__dd-meta">Program list &amp; odds tool &middot; $100</span>
          </a>
          <a href="/conference-finder" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Conference Finder</span>
            <span class="msp-nav__dd-meta">Find a conference to submit to</span>
          </a>
          <div class="msp-nav__dd-item msp-nav__dd-item--has-sub">
            <button type="button" class="msp-nav__dd-sub-trigger" aria-haspopup="true">
              <span class="msp-nav__dd-name">Interactive Labs</span>
              <i data-lucide="chevron-right" width="12" height="12" class="msp-nav__dd-sub-caret"></i>
            </button>
            <div class="msp-nav__dd-sub">
              <a href="/murmur" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Heart Lab</span>
                <span class="msp-nav__dd-meta">Interactive lab &middot; Murmurs &amp; MI</span>
              </a>
              <a href="/stroke-lab" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Stroke Lab</span>
                <span class="msp-nav__dd-meta">Interactive lab &middot; 3D circle of Willis</span>
              </a>
              <a href="/lung-lab" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Lung Lab</span>
                <span class="msp-nav__dd-meta">Interactive lab &middot; Breath sounds &amp; X-ray</span>
              </a>
              <a href="/lesion-localizer" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Lesion Localizer</span>
                <span class="msp-nav__dd-meta">Interactive lab &middot; Spinal cord &amp; plexus</span>
              </a>
              <a href="/nephron-lab" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Nephron Lab</span>
                <span class="msp-nav__dd-meta">Interactive lab &middot; Diuretics</span>
              </a>
            </div>
          </div>
          <div class="msp-nav__dd-item msp-nav__dd-item--has-sub">
            <button type="button" class="msp-nav__dd-sub-trigger" aria-haspopup="true">
              <span class="msp-nav__dd-name">Physiology Tools</span>
              <i data-lucide="chevron-right" width="12" height="12" class="msp-nav__dd-sub-caret"></i>
            </button>
            <div class="msp-nav__dd-sub">
              <a href="/pv-loops" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">PV Loops</span>
                <span class="msp-nav__dd-meta">Physiology tool &middot; Cardiac cycle</span>
              </a>
              <a href="/oxygen-dissociation-curve" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Oxygen Dissociation Curve</span>
                <span class="msp-nav__dd-meta">Physiology tool &middot; Hb shifts</span>
              </a>
              <a href="/acid-base-interpreter" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Acid-Base Interpreter</span>
                <span class="msp-nav__dd-meta">Physiology tool &middot; ABG steps</span>
              </a>
              <a href="/pharmacokinetics-lab" class="msp-nav__dd-link">
                <span class="msp-nav__dd-name">Pharmacokinetics Lab</span>
                <span class="msp-nav__dd-meta">Physiology tool &middot; Dosing &amp; half-life</span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/blog">Free Resources <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/data/wiki.php'; if (USMLEWISE_WIKI_NAV_LIVE || usmlewise_wiki_show_drafts()): ?>
          <a href="/wiki" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Wiki</span>
            <span class="msp-nav__dd-meta">The complete IMG guide</span>
          </a>
          <?php endif; ?>
          <a href="/blog" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Blog</span>
            <span class="msp-nav__dd-meta">Guides &amp; match strategy</span>
          </a>
        </div>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/team">About Us <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <div class="msp-nav__dropdown">
          <a href="/team" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Our Team</span>
            <span class="msp-nav__dd-meta">Meet the mentors &amp; team</span>
          </a>
          <a href="/events" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Our Events</span>
            <span class="msp-nav__dd-meta">Conferences &amp; live courses</span>
          </a>
          <a href="/testimonials" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Testimonials</span>
            <span class="msp-nav__dd-meta">Real student match outcomes</span>
          </a>
          <a href="/research-awards" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Research Awards</span>
            <span class="msp-nav__dd-meta">Conference wins by our students</span>
          </a>
          <a href="/qa" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">FAQ</span>
            <span class="msp-nav__dd-meta">Answers to common questions</span>
          </a>
          <a href="/contact" class="msp-nav__dd-link">
            <span class="msp-nav__dd-name">Contact Us</span>
            <span class="msp-nav__dd-meta">Reach our team directly</span>
          </a>
        </div>
      </div>
    </nav>
    <a class="btn btn--primary msp-nav__cta" href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a Guidance Call</a>
  </div>
</header>
<script src="/js/nav-flyouts.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/nav-flyouts.js') ?: '1'; ?>" defer></script>

<main id="top">
