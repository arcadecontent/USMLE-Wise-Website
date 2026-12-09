<?php
/**
 * Front controller, required at the top of index.php.
 *
 * Production runs nginx (CloudPanel), which ignores .htaccess and funnels
 * every URL that is not a real file into index.php. This file resolves the
 * request: serve the matching page, 301 legacy WordPress/HTML URLs to their
 * new home, or 404. The .htaccess is kept for Apache environments; the rule
 * set here must stay in sync with it.
 */

(function (): void {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = trim(rawurldecode($reqPath), '/');
    if ($path === '') {
        return; // homepage — let index.php render
    }

    $qs = $_SERVER['QUERY_STRING'] ?? '';
    $redirect = function (string $to) use ($qs): void {
        if ($qs !== '') {
            $to .= (strpos($to, '?') !== false ? '&' : '?') . $qs;
        }
        header('Location: ' . $to, true, 301);
        exit;
    };

    $slug = strtolower($path);
    $hadExtension = false;
    if (preg_match('#^(.+)\.(html|php)$#', $slug, $m)) {
        $slug = $m[1];
        $hadExtension = true;
    }
    if ($slug === 'index') {
        $redirect('/');
    }

    // The sitemap is generated (rotation URLs come from the CRM), so the URL
    // is no longer a real file and lands here.
    if ($slug === 'sitemap.xml') {
        require __DIR__ . '/sitemap.php';
        exit;
    }

    $pageFile = function (string $s): ?string {
        if (preg_match('/\A[a-z0-9-]+\z/', $s) !== 1 || in_array($s, ['index', 'router', 'routes', '404', 'rotation-detail', 'team-member', 'event-detail', 'sitemap', 'wiki-section', 'wiki-article', 'wiki-search-index'], true)) {
            return null;
        }
        if (is_file(__DIR__ . '/' . $s . '.php')) {
            return __DIR__ . '/' . $s . '.php';
        }
        // Pages that live in their own directory (e.g. /match-landing/index.php).
        if (is_file(__DIR__ . '/' . $s . '/index.php')) {
            return __DIR__ . '/' . $s . '/index.php';
        }
        return null;
    };
    $isPage = function (string $s) use ($pageFile): bool {
        return $pageFile($s) !== null;
    };

    // Every /rotation-<slug> is owned by the CRM (managed at
    // team.manikmadaan.com/admin/rotations): the feed decides which placements
    // exist. A slug the feed does not list is retired, and 410 Gone retires the
    // URL with it, so a removal in the CRM is a removal from the site. There is
    // deliberately no static-page fallback here; a stale rotation-<slug>.php
    // would otherwise keep serving a placement we no longer offer.
    // /rotation-terms is editorial, not a placement, so it is exempt.
    if ($slug !== 'rotation-terms' && strpos($slug, 'rotation-') === 0 && preg_match('/\A[a-z0-9-]+\z/', $slug) === 1) {
        require_once __DIR__ . '/data/rotations.php';
        $rotationEntry = usmlewise_find_rotation_by_slug(substr($slug, strlen('rotation-')));
        if ($rotationEntry !== null && !empty($rotationEntry['detail'])) {
            if ($hadExtension || $reqPath !== '/' . $slug) {
                $redirect('/' . $slug);
            }
            require __DIR__ . '/rotation-detail.php';
            exit;
        }
        // An empty payload means the CRM feed and every fallback failed. That is
        // an outage, not a removal: answer 503 so the URL keeps its place in the
        // index instead of telling search engines the rotation is gone for good.
        $rotGoneSlug = $slug;
        if (!usmlewise_rotations_payload()['rotations']) {
            $rotGoneOutage = true;
            http_response_code(503);
            header('Retry-After: 1800');
        } else {
            http_response_code(410);
        }
        require __DIR__ . '/rotation-gone.php';
        exit;
    }

    // Existing page: canonicalize (.html/.php suffix or trailing slash) or serve.
    if ($isPage($slug)) {
        if ($hadExtension || $reqPath !== '/' . $slug) {
            $redirect('/' . $slug);
        }
        require $pageFile($slug);
        exit;
    }

    // Legacy URLs -> new pages. Keys are old slugs (no leading/trailing slash).
    $legacy = [
        // Nested/alternate slugs from the previous static-site era
        'coaching/step-1-crash-course'  => '/step-1-high-yield-crash-course',
        'coaching-step-1-crash-course'  => '/step-1-high-yield-crash-course',
        'coaching-step1-crash-course'   => '/step-1-high-yield-crash-course',
        'coaching/step-1-mastery'       => '/coaching-step1-mastery',
        'coaching-step-1-mastery'       => '/coaching-step1-mastery',
        'coaching/step-1-review'        => '/coaching-step1-review',
        'coaching-step-1-review'        => '/coaching-step1-review',
        'coaching/nbme-style-coaching'  => '/coaching-step23-mastery',
        'coaching-nbme-style-coaching'  => '/coaching-step23-mastery',
        'coaching/tutoring'             => '/coaching-tutoring',
        'match/lor-editing'             => '/match-lor',
        'match-lor-editing'             => '/match-lor',
        'match/personal-statement'      => '/match-ps3x',
        'match-personal-statement'      => '/match-ps3x',
        'match/interview-prep'          => '/match-interview',
        'match-interview-prep'          => '/match-interview',
        'match/eras-cv'                 => '/match-eras-cv',
        'match-2'                        => '/match',
        'heart-lab'                      => '/murmur', // the Heart Lab's preview address
        'black-friday-tutoring'          => '/christmas-tutoring', // the tutoring sale page was renamed; links already shared keep working
        'research/catalyst'             => '/research-catalyst',
        'research/original-research'    => '/research-original',
        'research-original-research'    => '/research-original',
        'research/review-paper'         => '/research-coauthor',
        'research-review-paper'         => '/research-coauthor',
        'research/masterclass'          => '/research-wise',
        'research-masterclass'          => '/research-wise',
        'research/junior-scientist'     => '/research-junior-scientist',
        'rotations/browse'              => '/clinical-rotations',
        'case-studies/ahmed'            => '/case-study-ahmed',
        'faq'                           => '/qa',
        'privacy-policy'                => '/policy',

        // Old WordPress site — coaching
        'crash-course'                    => '/step-1-high-yield-crash-course',
        'crash-course-step-1'             => '/step-1-high-yield-crash-course',
        'step-1-crash-course'             => '/step-1-high-yield-crash-course',
        'crash-course-test'               => '/step-1-high-yield-crash-course',
        'manik-test-crash-course'         => '/step-1-high-yield-crash-course',
        'step-1-course'                   => '/coaching-step1-mastery',
        'usmle-mastery'                   => '/coaching-step1-mastery',
        'usmle-step-1-mastery'            => '/coaching-step1-mastery',
        'usmle-step-2-crash-course'       => '/coaching-step23-mastery',
        'step-2-crash-course'             => '/coaching-step23-mastery',
        'usmle-step-exam-readiness'       => '/coaching',
        'usmle-exam-n-1-coaching'         => '/coaching',
        'usmlewise-60-minute-strategy-session' => '/coaching',
        'book-your-free-stratergy-call'   => '/coaching',
        'guidance-call'                   => '/coaching',
        'usmlewise-hybrid-mentorship-program' => '/coaching',
        'eb-all-courses'                  => '/coaching',
        'eb-courses'                      => '/coaching',
        'eb-my-courses'                   => '/coaching',
        'eb-single-course'                => '/coaching',
        'my-courses-new'                  => '/coaching',
        'online-courses'                  => '/coaching',
        'online-courses-2'                => '/coaching',
        'enroll'                          => '/coaching',

        // Old WordPress site — research
        'usmle-xponential-catalyst'       => '/research-catalyst',
        'usmle-xponential-catalyst-premium-package' => '/research-catalyst',
        'xponential-advantage'            => '/research-catalyst',
        'rc-level-1'                      => '/research-catalyst',
        'acc-research'                    => '/research',
        'research-programs'               => '/research',
        'research-course'                 => '/research-cohort',
        'cdc-wonder-masterclass'          => '/research-cohort',
        'beginner-research'               => '/research-cohort',
        'research-workshop-beginner'      => '/research-cohort',
        'guided-research-program'         => '/research-junior-scientist',
        'junior-scientist-program'        => '/research-junior-scientist',
        'letter-to-editor-series'         => '/research-coauthor',
        'fastrack-narrative'              => '/research-coauthor',
        'ma'                              => '/research-coauthor',
        'narrative-review-cohort-1'       => '/research-coauthor',
        'polio-project'                   => '/research',
        'polio-project-2'                 => '/research',
        'post-webinar-polio'              => '/research',
        'research-webinar-polio'          => '/research',
        'rapid-research'                  => '/research',
        'rapid-research-for-the-match'    => '/research',
        'rapid-research-masterclass'      => '/research',
        'match-worthy-research'           => '/research',
        'crist-project'                   => '/research',
        'signature-scholar-program'       => '/research',
        'webinar-research'                => '/research',

        // Old WordPress site — match
        'match-package'                   => '/match',
        'soap-support'                    => '/match',
        'match-membership'                => '/match',
        'match-membership-2'              => '/match',
        'membership-match'                => '/match',
        'lor'                             => '/match-lor',
        'eras-cv'                         => '/match-eras-cv',
        'eras-cv-feedback'                => '/match-eras-cv',
        'cv-building'                     => '/match-eras-cv',
        'webinar-how-to-craft-a-match-worthy-cv' => '/match-eras-cv',
        'personal-statement'              => '/match-ps3x',
        'ps3x-masterclass'                => '/match-ps3x',
        'ps-masterclass'                  => '/match-ps3x',
        'ps-chechlist'                    => '/match-ps3x',
        'interview-preparation'           => '/match-interview',
        'interview-prep-2'                => '/match-interview',
        'interview-buddy'                 => '/match-interview',
        'interview-prep-post-webinar'     => '/match-interview',
        'buddy'                           => '/match-interview',

        // Old WordPress site — rotations, social proof, legal
        'available-rotations'             => '/clinical-rotations',
        'observers-edge'                  => '/clinical-rotations',
        'clients'                         => '/testimonials',
        'clients-2'                       => '/testimonials',
        'case-report-dr-kaushik'          => '/testimonials',
        'privacy-policy-2'                => '/policy',
        'terms-of-service'                => '/terms',
        'refund_returns'                  => '/refund-policy',

        // Old WordPress site — everything else lands on home
        'about'                => '/', 'about-us'            => '/',
        'home'                 => '/', 'services'            => '/',
        'services-offered'     => '/', 'blog-home'           => '/',
        'free-resources'       => '/',
        'csv-converter'        => '/', 'track-your-usmle-study-progress-daily' => '/',
        'divine-intervention'  => '/', 'draft-29'            => '/',
        'user-account'         => '/', 'user-account-new'    => '/',
        'medical-school-webinar' => '/', 'webinar'           => '/',
        'webinar-2'            => '/', 'webinars'            => '/',
        'step-2-webinar'       => '/', 'step-2-webinar-dr-manik' => '/',
        'unsubscribe'          => '/', 'unsubscribe-2'       => '/',
        'thank-you-for-purchase' => '/', 'cart'              => '/',
        'checkout'             => '/', 'my-account'          => '/',
        'shop'                 => '/', 'clinical-trial-portal' => '/',
        'fda-assistant'        => '/', 'fsmb-guide'          => '/',
        'fsmbguide'            => '/', 'us-visa'             => '/',
        'visa-masterclass'     => '/', 'past-webinars'       => '/',
        'post'                 => '/', 'post-payment-webinar' => '/',
        'masterclass-2026-webinar' => '/', 'webinar-guide-call' => '/',
        'social-media-internship' => '/', 'team-tasks'       => '/',
        'testing'              => '/', 'whatsapp'            => '/',
    ];
    if (isset($legacy[$slug])) {
        $redirect($legacy[$slug]);
    }

    // Prefix rules
    if (strpos($slug, 'payment-confirmation') === 0) {
        $redirect('/');
    }
    // Wiki: /wiki is wiki.php (resolved above as an ordinary page). Sections and
    // articles render from Markdown in wiki-content/ via the two templates; the
    // templates 404 themselves when the section or article does not exist.
    if ($slug === 'wiki/search-index.json') {
        require __DIR__ . '/wiki-search-index.php';
        exit;
    }
    if (strpos($slug, 'wiki/') === 0) {
        $rest = substr($slug, strlen('wiki/'));
        if (preg_match('#\A([a-z0-9-]+)(?:/([a-z0-9-]+))?\z#', $rest, $wm)) {
            $wikiSection = $wm[1];
            $wikiSlug    = $wm[2] ?? null;
            $canon = '/wiki/' . $wikiSection . ($wikiSlug !== null ? '/' . $wikiSlug : '');
            if ($hadExtension || $reqPath !== $canon) {
                $redirect($canon);
            }
            require __DIR__ . ($wikiSlug === null ? '/wiki-section.php' : '/wiki-article.php');
            exit;
        }
        $redirect('/wiki');
    }
    if (strpos($slug, 'blog/') === 0) {
        $rest = substr($slug, strlen('blog/'));
        if ($rest !== '' && preg_match('/\A[a-z0-9-]+\z/', $rest)) {
            // Canonicalize (.html/.php suffix or trailing slash), then serve.
            // blog-post.php 301s award slugs on to /research-awards/<slug>.
            if ($hadExtension || $reqPath !== '/blog/' . $rest) {
                $redirect('/blog/' . $rest);
            }
            require __DIR__ . '/blog-post.php';
            exit;
        }
        $redirect('/blog');
    }
    // Award write-ups: same template as the blog, different section.
    if (strpos($slug, 'research-awards/') === 0) {
        $rest = substr($slug, strlen('research-awards/'));
        if ($rest !== '' && preg_match('/\A[a-z0-9-]+\z/', $rest)) {
            if ($hadExtension || $reqPath !== '/research-awards/' . $rest) {
                $redirect('/research-awards/' . $rest);
            }
            require __DIR__ . '/blog-post.php';
            exit;
        }
        $redirect('/research-awards');
    }
    // Team member detail pages render from data/team.php via team-member.php;
    // adding a member there is all that is needed for /team/<slug> to resolve.
    if (strpos($slug, 'team/') === 0) {
        $rest = substr($slug, strlen('team/'));
        if ($rest !== '' && preg_match('/\A[a-z0-9-]+\z/', $rest)) {
            require_once __DIR__ . '/data/team.php';
            $teamMember = usmlewise_find_team_member($rest);
            if ($teamMember !== null) {
                if ($hadExtension || $reqPath !== '/team/' . $rest) {
                    $redirect('/team/' . $rest);
                }
                require __DIR__ . '/team-member.php';
                exit;
            }
        }
        $redirect('/team');
    }
    // Past-event pages render from data/past-events.php via event-detail.php;
    // adding an event there is all that is needed for /events/<slug> to resolve.
    if (strpos($slug, 'events/') === 0) {
        $rest = substr($slug, strlen('events/'));
        if ($rest !== '' && preg_match('/\A[a-z0-9-]+\z/', $rest)) {
            require_once __DIR__ . '/data/past-events.php';
            $pastEvent = usmlewise_find_past_event($rest);
            if ($pastEvent !== null) {
                if ($hadExtension || $reqPath !== '/events/' . $rest) {
                    $redirect('/events/' . $rest);
                }
                require __DIR__ . '/event-detail.php';
                exit;
            }
        }
        $redirect('/events');
    }
    if (strpos($slug, 'rotations/') === 0) {
        $rest = substr($slug, strlen('rotations/'));
        $redirect($isPage('rotation-' . $rest) ? '/rotation-' . $rest : '/clinical-rotations');
    }
    if (strpos($slug, 'product/') === 0) {
        $p = substr($slug, strlen('product/'));
        $productMap = [
            '/step-1-high-yield-crash-course' => ['crash-course', 'step-1'],
            '/coaching'                    => ['nbme', 'coaching'],
            '/match-eras-cv'               => ['eras-cv'],
            '/match-lor'                   => ['lor'],
            '/match-ps3x'                  => ['personal-statement', 'psx3', 'ps3x', 'psx'],
            '/match-interview'             => ['interview', 'iv-prep'],
            '/research-catalyst'           => ['catalyst'],
            '/research'                    => ['meta-analysis', 'narrative', 'review', 'abstract', 'research', 'systematic', 'scholar'],
            '/clinical-rotations'          => ['rotation', 'usce'],
            '/match'                       => ['match'],
        ];
        foreach ($productMap as $target => $needles) {
            foreach ($needles as $needle) {
                if (strpos($p, $needle) !== false) {
                    $redirect($target);
                }
            }
        }
        $redirect('/');
    }

    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
})();
