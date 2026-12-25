<?php
// uwcc_page_url() builds the crash course links (data/crash-course-cohorts.php).
// Menu descriptions are deliberately timeless: no dates, no enrolment state.
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php';
require_once __DIR__ . '/nav-mega.php';   // usmlewise_nav_mega(): Exam Coaching and Research menus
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
        <?php
        // Exam Coaching megamenu (markup in partials/nav-mega.php), one category per exam step.
        // A page that fits several steps is listed under each (the mobile drawer shows it once).
        // Descriptions are timeless: no dates, no enrolment state. Each page is
        // [href, name, one-line description, right-hand heading, right-hand text]. A category has its own
        // head/text too, shown on the right while its card is hovered.
        $ccLive = static fn(string $key, string $step): array => [
            uwcc_page_url($key, 'live'), $step . ' Live Crash Course', 'Live classes with a mentor',
            'Live, high-yield review',
            'Live classes on Zoom with mentors who scored high, built around the highest-yield ' . $step . ' content. Join the next cohort.',
        ];
        $ccRecorded = static fn(string $key, string $step): array => [
            uwcc_page_url($key, 'recorded'), $step . ' Recorded Crash Course', 'Self-paced video lessons',
            'Learn on your schedule',
            'The high-yield ' . $step . ' crash course as recorded video lessons. Start whenever you like and move at your own pace.',
        ];
        $ccNbme = [
            '/coaching-step23-mastery', 'NBME Style Coaching', 'NBME-style prep, Steps 1 & 2',
            'Practice the way the exam asks',
            'Coaching built around NBME-style questions and practice, for both Step 1 and Step 2 CK.',
        ];
        $ccTutoring = [
            '/coaching-tutoring', '1:1 Tutoring', 'Personal tutor, tailored to you',
            'A tutor just for you',
            'One-on-one tutoring with a personal tutor, tailored to you and to the step you are preparing for.',
        ];
        $ccMastery = [
            '/coaching-step1-mastery', 'Step 1 Mastery', '6 months, from the basics',
            'Six months, from the basics',
            'A structured 6-month Step 1 program that starts from the basics and takes you through the whole exam.',
        ];
        usmlewise_nav_mega([
            'all' => ['href' => '/coaching', 'name' => 'View all coaching', 'meta' => 'Compare every option for Steps 1, 2 CK & 3', 'icon' => 'layout-grid', 'mob' => 'All Courses',
                'head' => 'All exam coaching',
                'text' => 'Live and recorded USMLE coaching for Step 1, Step 2 CK and Step 3, from crash courses to one-on-one tutoring.'],
            'cats' => [
                [
                    'name'  => 'Step 1',
                    'sub'   => 'Crash courses, Mastery, NBME',
                    'icon'  => 'microscope',
                    'head'  => 'Everything for Step 1',
                    'text'  => 'A live or recorded high-yield crash course, a 6-month Mastery program from the basics, NBME-style prep, or one-on-one tutoring.',
                    'pages' => [$ccLive('step1', 'Step 1'), $ccRecorded('step1', 'Step 1'), $ccMastery, $ccNbme, $ccTutoring],
                ],
                [
                    'name'  => 'Step 2 CK',
                    'sub'   => 'Crash courses, NBME, tutoring',
                    'icon'  => 'stethoscope',
                    'head'  => 'Everything for Step 2 CK',
                    'text'  => 'A live or recorded high-yield crash course, NBME-style prep, or one-on-one tutoring.',
                    'pages' => [$ccLive('step2', 'Step 2 CK'), $ccRecorded('step2', 'Step 2 CK'), $ccNbme, $ccTutoring],
                ],
                [
                    'name'  => 'Step 3',
                    'sub'   => 'Crash courses, tutoring',
                    'icon'  => 'clipboard-check',
                    'head'  => 'Everything for Step 3',
                    'text'  => 'A live or recorded high-yield crash course, or one-on-one tutoring.',
                    'pages' => [$ccLive('step3', 'Step 3'), $ccRecorded('step3', 'Step 3'), $ccTutoring],
                ],
            ],
        ]);
        ?>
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
        <?php
        // Research megamenu (markup in partials/nav-mega.php). Each page is
        // [href, name, one-line description, right-hand heading, right-hand text].
        usmlewise_nav_mega([
            'all' => ['href' => '/research', 'name' => 'View all research', 'meta' => 'All programs & services', 'icon' => 'layout-grid', 'mob' => 'Research Packages',
                'head' => 'Build your research profile',
                'text' => 'Build the academic profile your residency application needs, with research opportunity matching, publication strategy and application integration.'],
            'cats' => [
                [
                    'name'  => 'Get published',
                    'sub'   => 'Papers with a mentor',
                    'icon'  => 'file-text',
                    'head'  => 'Publish with a mentor',
                    'text'  => 'Co-author a mentor-led project, lead your own paper, or follow a 12-month mentorship from topic selection to accepted publication. A program for younger students too.',
                    'pages' => [
                        [
                            '/research-coauthor', 'Get Published', 'Co-author or first-author papers',
                            'Get published as an author',
                            'Join a mentor-run research project as co-author or lead author, with an optional conference presentation, or publish a case report or study of your own as first author.',
                        ],
                        [
                            '/research-catalyst', 'Research Catalyst', '12-month publication mentorship',
                            'A year of mentorship',
                            'A dedicated 12-month research mentorship for residency applicants, from topic selection to accepted publication, guided by an expert mentor.',
                        ],
                        [
                            '/research-junior-scientist', 'Junior Scientist Program', 'Mentored research for students',
                            'Real research for your child',
                            'A doctor and research scientist mentors your child through one real study, every week, from reading a first paper to publishing one of their own.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Research courses',
                    'sub'   => 'Workshops, recorded sessions',
                    'icon'  => 'graduation-cap',
                    'head'  => 'Start from zero',
                    'text'  => 'Case reports, original studies, systematic reviews and meta-analyses, plus a self-paced library on study design, writing, publishing and conferences.',
                    'pages' => [
                        [
                            '/research-wise', 'Research Wise', 'Recorded course for beginners',
                            'Start with no experience',
                            'A 9-hour recorded course for absolute beginners: case reports, original studies, systematic reviews and meta-analyses.',
                        ],
                        [
                            '/research-cohort', 'Research Cohort Access', '9 recorded sessions, self-paced',
                            'A self-paced research library',
                            'Nine recorded sessions on study design, writing, publishing and conferences, and on turning research into a stronger ERAS application.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Research events',
                    'sub'   => 'Symposia and live events',
                    'icon'  => 'calendar-days',
                    'head'  => 'Present and learn live',
                    'text'  => 'Research symposia and events where students present real work, learn from the webinars and earn certificates.',
                    'pages' => [
                        [
                            '/research-imprint27', "IMPRINT'27 Research Symposium", 'Online symposium, mid-April 2027',
                            'Present your research online',
                            'Four webinars, a live online presentation slot, certificates and an online prize at a student-led research symposium in mid-April 2027.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Fellowships & networking',
                    'sub'   => 'J-1 placement, faculty outreach',
                    'icon'  => 'globe',
                    'head'  => 'Placements and connections',
                    'text'  => 'End-to-end support for a 12-month J-1 research fellowship, and a strategy for reaching the faculty and program directors worth your time.',
                    'pages' => [
                        [
                            '/research-j1-fellowship', 'J-1 Research Fellowship Placement', '12-month placement service',
                            'From application to arrival',
                            'End-to-end placement for a 12-month J-1 research fellowship: institution matching, application guidance, visa documentation assistance and relocation support.',
                        ],
                        [
                            '/research-networking', 'Strategic Networking Program', 'Faculty & PD outreach strategy',
                            'Walk in with a target list',
                            'Identify the faculty and program directors worth your time, and go into every conference and email with a clear purpose.',
                        ],
                    ],
                ],
            ],
        ]);
        ?>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/match">Match <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <?php
        // Match megamenu (markup in partials/nav-mega.php). Each page is [href, name, one-line
        // description, right-hand heading, right-hand text]; the text paraphrases the page's own
        // meta description (no prices or guarantees, those live on the pages). Advanced
        // Interviewing is listed twice on purpose; the mobile drawer shows it once.
        $mAdvanced = [
            '/match-advanced-interviewing', 'Advanced Interviewing', "Dr. Manik's course",
            'Become an advanced interviewer',
            'A course by Dr. Manik Madaan designed to transform you into an advanced interviewer.',
        ];
        usmlewise_nav_mega([
            'all' => [
                'href' => '/match', 'name' => 'View all match services', 'meta' => 'End-to-end residency support', 'icon' => 'layout-grid', 'mob' => 'Match Overview',
                'head' => 'Your Match, end to end',
                'text' => 'Done-for-you Match support from former residency selection committee members: ERAS CV, personal statement, letters, signaling and interview prep built into one story.',
            ],
            'cats' => [
                [
                    'name'  => 'Match packages',
                    'sub'   => 'Full support, SOAP',
                    'icon'  => 'package',
                    'head'  => 'Done-for-you support',
                    'text'  => "Packaged Match support, from the full end-to-end service to real-time SOAP help if the Match doesn't go as planned.",
                    'pages' => [
                        [
                            '/match', 'Match Support', 'Done-for-you, end to end',
                            'All of your Match prep in one place',
                            'ERAS CV, personal statement, letters, signaling and interview prep built into one story, with three packages to choose from.',
                        ],
                        [
                            '/match-soap', 'SOAP Match Support', 'Real-time scramble guidance',
                            "If the Match doesn't go to plan",
                            'Real-time SOAP application strategy, interview prep and scramble support, live through SOAP week.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Application materials',
                    'sub'   => 'CV, letters, statement',
                    'icon'  => 'file-text',
                    'head'  => 'Build a strong application',
                    'text'  => 'Strategic editing and mentorship for your letters of recommendation, ERAS CV and personal statement, from physicians who have sat on selection committees.',
                    'pages' => [
                        [
                            '/match-lor', 'LOR Editing', 'Letters of recommendation',
                            'Strengthen your letters',
                            'Strategic editing and review of Letters of Recommendation for US and international residency applicants, before you submit.',
                        ],
                        [
                            '/match-eras-cv', 'ERAS CV', 'CV overhaul',
                            'Turn your CV into an interview magnet',
                            'A live, line-by-line ERAS CV rebuild with a physician who has sat on residency selection committees, built on the 3X Model.',
                        ],
                        [
                            '/match-ps3x', 'Personal Statement', 'Strategy, story and editing',
                            'Tell your story well',
                            'Physician-guided personal statement mentorship across three sessions: strategy, story development and editing.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Interviews',
                    'sub'   => 'Mock interviews, course',
                    'icon'  => 'mic',
                    'head'  => 'Walk in prepared',
                    'text'  => 'Mock interviews and peer sessions to practice with, plus a course that teaches you to interview at an advanced level.',
                    'pages' => [
                        [
                            '/match-interview', 'Interview Preparation', 'Mock interviews & strategy',
                            'Prepare for ranking season',
                            'Mock interviews, peer buddy sessions and a question bank to prepare US and international residency applicants for interviews.',
                        ],
                        $mAdvanced,
                    ],
                ],
                [
                    'name'  => 'Strategy',
                    'sub'   => 'Signals, profile building',
                    'icon'  => 'target',
                    'head'  => 'Play the Match smartly',
                    'text'  => 'Personalized program selection and signal planning, plus early profile planning so your experiences build toward the specialty you want.',
                    'pages' => [
                        [
                            '/match-signaling', 'Program Signaling Strategy', 'Gold & Silver signal planning',
                            'Spend your signals well',
                            'Personalized program selection, geographic and competitiveness planning, and a strategy session to place your Gold and Silver signals where they matter.',
                        ],
                        [
                            '/match-cv-building', 'CV Building Strategy', 'Build your profile early',
                            'Build the experiences programs look for',
                            'Plan and build the research, grants, volunteering, leadership and rotations that fill your application, matched to your specialty.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Courses',
                    'sub'   => 'Recorded masterclasses',
                    'icon'  => 'graduation-cap',
                    'head'  => 'Learn at your own pace',
                    'text'  => 'Recorded Match courses: a membership of masterclasses built on the 3X framework, and an advanced interviewing course.',
                    'pages' => [
                        [
                            '/match-mentorship', 'Match Membership', 'Recorded masterclasses, 3X framework',
                            'The Match, step by step',
                            'Recorded masterclasses on your personal statement, ERAS CV, signaling strategy, interviews and SOAP, built on the 3X framework.',
                        ],
                        $mAdvanced,
                    ],
                ],
            ],
        ]);
        ?>
      </div>
      <div class="msp-nav__item msp-nav__item--has-dd">
        <a href="/blog">Free Tools &amp; Resources <i data-lucide="chevron-down" width="12" height="12" class="msp-nav__dd-caret"></i></a>
        <?php
        // Free Tools & Resources megamenu (markup in partials/nav-mega.php): the Wiki and Blog plus
        // every free tool, in one menu. No "view all" card: there is no resources index page.
        // Each page is [href, name, one-line description, right-hand heading, right-hand text];
        // the text paraphrases the page's own meta description.
        // The Wiki is only listed while it is switched on (data/wiki.php), like the footer.
        require_once $_SERVER['DOCUMENT_ROOT'] . '/data/wiki.php';
        $readPages = [];
        if (USMLEWISE_WIKI_NAV_LIVE || usmlewise_wiki_show_drafts()) {
            $readPages[] = [
                '/wiki', 'Wiki', 'Guides, timelines, advice',
                'The complete guide',
                'Guides, timelines and advice on USMLE prep, the residency Match, research and US clinical experience.',
            ];
        }
        $readPages[] = [
            '/blog', 'Blog', 'Articles & match strategy',
            'Read before you decide',
            'Articles on USMLE prep, the residency Match, research and clinical experience, from our mentors and team.',
        ];
        usmlewise_nav_mega([
            'all' => [
                'head' => 'Free, for every applicant',
                'text' => 'Guides and articles, interactive labs, simulators and planning tools for your USMLE prep and residency application, plus our course library and Qbank.',
            ],
            'cats' => [
                [
                    'name'  => 'Guides & articles',
                    'sub'   => 'Wiki and blog',
                    'icon'  => 'book-open-text',
                    'head'  => 'Read and learn',
                    'text'  => 'In-depth guides and articles on USMLE prep, the Match, research and clinical experience.',
                    'pages' => $readPages,
                ],
                [
                    'name'  => 'Study tools',
                    'sub'   => 'Courses and Qbank',
                    'icon'  => 'book-open',
                    'head'  => 'Courses and practice',
                    'text'  => 'A library of every USMLE Wise course, and a Step 1 question bank you can start for free.',
                    'pages' => [
                        [
                            '/mastery', 'Course Platform', 'Every course in one place',
                            'Every course in one place',
                            'Every USMLE Wise course in one library: exam crash courses, research training and application writing courses.',
                        ],
                        [
                            '/qbank', 'Qbank', 'Step 1 questions, free to start',
                            'The USMLE Wise Qbank',
                            'StepNinja is our Step 1 question bank, developed with Dr. Manik Madaan as advisor, with NBME-style assessments and free questions every day.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Match & research',
                    'sub'   => 'Program list, conferences',
                    'icon'  => 'compass',
                    'head'  => 'Plan your application',
                    'text'  => 'Tools for building your residency list and finding conferences to submit your research to.',
                    'pages' => [
                        [
                            '/match-maker', 'Match Maker', 'Program list & odds tool',
                            'Know your odds',
                            'Scores every active residency program against your profile, estimates your interview odds and places every Gold and Silver signal. Built on five years of match data.',
                        ],
                        [
                            '/conference-finder', 'Conference Finder', 'Find a conference to submit to',
                            'Find where to present',
                            'Browse actively held U.S. medical conferences by specialty, timing and submission deadline.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Interactive labs',
                    'sub'   => 'Explore the body hands-on',
                    'icon'  => 'flask-conical',
                    'head'  => 'Learn by doing',
                    'text'  => 'Free interactive labs where you hear murmurs, block arteries and localize lesions instead of memorizing them.',
                    'pages' => [
                        [
                            '/murmur', 'Heart Lab', 'Murmurs & MI territories',
                            'Hear every board murmur',
                            'See where each murmur sits and radiates on Murmur Man, test maneuvers, and see each MI on a 3D heart with its 12-lead ECG.',
                        ],
                        [
                            '/stroke-lab', 'Stroke Lab', '3D circle of Willis',
                            'Block an artery, see the stroke',
                            'Block any artery in a 3D Circle of Willis, see the brain territory that dies, and read the deficits, visual fields and classic syndrome.',
                        ],
                        [
                            '/lung-lab', 'Lung Lab', 'Breath sounds & chest X-ray',
                            'Examine the chest',
                            'Hear wheezes, crackles and bronchial breath sounds, tap to hear percussion, and compare fremitus, trachea position and chest X-ray across common lung diseases.',
                        ],
                        [
                            '/lesion-localizer', 'Lesion Localizer', 'Spinal cord & plexus',
                            'Localize the lesion',
                            'See spinal cord syndromes and brachial plexus injuries on a diagram, with the deficits each one causes.',
                        ],
                        [
                            '/nephron-lab', 'Nephron Lab', 'Diuretics by segment',
                            'Where does the diuretic work?',
                            'Click a nephron segment or a diuretic and see where it works and what it does to electrolytes.',
                        ],
                    ],
                ],
                [
                    'name'  => 'Physiology tools',
                    'sub'   => 'Simulators and calculators',
                    'icon'  => 'activity',
                    'head'  => 'Simulate the physiology',
                    'text'  => 'Free simulators and calculators: change a variable and watch the loop, curve or blood gas respond.',
                    'pages' => [
                        [
                            '/pv-loops', 'PV Loops', 'Cardiac cycle',
                            'Watch the loop change',
                            'Change preload, afterload, contractility and valve disease and watch the loop, stroke volume, ejection fraction and cardiac output respond.',
                        ],
                        [
                            '/oxygen-dissociation-curve', 'Oxygen Dissociation Curve', 'Hemoglobin shifts',
                            'Shift the curve',
                            'Change pH, CO2, temperature, 2,3-BPG, carbon monoxide and fetal hemoglobin and see the shift, P50, oxygen content and delivery.',
                        ],
                        [
                            '/acid-base-interpreter', 'Acid-Base Interpreter', 'ABG, anion gap, delta ratio',
                            'Read any blood gas',
                            'Enter pH, PaCO2 and HCO3 to find the primary disorder, check compensation, and calculate the anion gap and delta ratio.',
                        ],
                        [
                            '/pharmacokinetics-lab', 'Pharmacokinetics Lab', 'Dosing & half-life',
                            'See drug levels over time',
                            'Change dose, interval, volume of distribution, clearance and route and watch drug levels, steady state, accumulation and loading dose.',
                        ],
                    ],
                ],
            ],
        ]);
        ?>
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
