<?php
/**
 * Student results wall: a grid of testimonial screenshots that open in full
 * when clicked, with a "Show more" button that reveals the next batch in place.
 * One section, used on every main-site coaching page.
 *
 * The screenshots live in data/coaching-testimonials.php. This file picks the
 * ones a page needs, so changing or adding a screenshot happens in one place.
 *
 * A page includes it like this (every setting is optional):
 *
 *   $twExam    = 'step2';        // step1 | step2 | step3: show that exam's results first
 *   $twProgram = 'tutoring';     // crash-course | mastery | nbme | tutoring: show that program first
 *   $twLimit   = 9;              // how many show at first (default 9; phones start with 6)
 *   $twTitle   = '...';          // replace the heading
 *   $twSub     = '...';          // replace the sub-heading ('' hides it)
 *   $twId      = 'results';      // anchor id (default 'results')
 *   include $_SERVER['DOCUMENT_ROOT'] . '/partials/testimonial-wall.php';
 *
 * Every screenshot in the list is used, best match first. The first batch is
 * in the page; the rest wait inert inside a <template> (no images load) until
 * "Show more" is pressed, each press adding another batch. With no exam it
 * mixes Step 1, Step 2 and general messages.
 *
 * The page must load /styles/testimonial-wall.css and /js/testimonial-wall.js
 * (add them to $stylesheets and $scripts before including head.php).
 *
 * The body runs inside a closure so its variables do not leak into the page.
 */
(static function (array $o): void {
    $data = require $_SERVER['DOCUMENT_ROOT'] . '/data/coaching-testimonials.php';
    $dir = $data['dir'];
    $shots = $data['shots'];
    $exam = $o['exam'];
    $prog = $o['program'];
    $initial = max(1, (int) $o['limit']);
    $h = static fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

    // Relevance: the exam asked for first, then "any", then the program asked for, then "general".
    $score = static function (array $s) use ($exam, $prog): int {
        $n = 0;
        if ($exam) {
            if ($s[1] === $exam) $n += 4;
            elseif ($s[1] === 'any') $n += 3;
        }
        if ($prog) {
            if (in_array($prog, $s[2], true)) $n += 3;
            elseif (in_array('general', $s[2], true)) $n += 1;
        }
        return $n;
    };
    $idx = array_keys($shots);
    usort($idx, static fn($a, $b) => ($score($shots[$b]) <=> $score($shots[$a])) ?: ($a <=> $b));

    if ($exam) {
        $picked = $idx;
    } else {
        // No exam asked for: messages about the program come first, then take turns
        // between Step 1, Step 2 and general so no single exam fills the wall.
        $picked = [];
        if ($prog) {
            foreach ($idx as $i) {
                if (in_array($prog, $shots[$i][2], true)) $picked[] = $i;
            }
        }
        $buckets = ['step1' => [], 'step2' => [], 'any' => [], 'step3' => []];
        foreach ($idx as $i) {
            if (!in_array($i, $picked, true)) $buckets[$shots[$i][1]][] = $i;
        }
        while (array_filter($buckets)) {
            foreach (['step1', 'step2', 'any', 'step3'] as $k) {
                if ($buckets[$k]) $picked[] = array_shift($buckets[$k]);
            }
        }
    }
    if (!$picked) return;
    $total = count($picked);

    $item = static function (int $i, int $n) use ($shots, $dir, $h): void {
        [$file, , , $alt, $w, $hgt] = $shots[$i];
        $cropped = ($hgt / max(1, $w)) > 1.35; // tall chats are cropped in the grid and shown in full on click
        ?>
        <li class="msp-twall__item<?= $cropped ? ' is-cropped' : '' ?>"<?= $n >= 6 ? ' data-more' : '' ?>>
          <button type="button" class="msp-twall__btn" data-twall-src="<?= $h($dir . $file) ?>" data-twall-alt="<?= $h($alt) ?>" aria-haspopup="dialog">
            <img src="<?= $h($dir . $file) ?>" alt="<?= $h($alt) ?>" width="<?= (int) $w ?>" height="<?= (int) $hgt ?>" loading="lazy" decoding="async" />
          </button>
        </li>
        <?php
    };

    $id = $o['id'];
    $titleId = $id . 'Title';
    $title = $o['title'] ?? 'What our students say';
    $sub = $o['sub'] ?? 'Real messages from students after their exams. Tap any one to read it in full.';
    ?>
  <section class="msp-section msp-twall" id="<?= $h($id) ?>" aria-labelledby="<?= $h($titleId) ?>" data-initial="<?= $initial ?>" data-initial-phone="6">
    <div class="msp-wrap">
      <div class="msp-head msp-head--stacked reveal" style="max-width:68ch;margin-inline:auto;text-align:center">
        <h2 id="<?= $h($titleId) ?>" class="msp-h2" style="margin-inline:auto;text-wrap:balance"><?= $h($title) ?></h2>
        <?php if ($sub !== ''): ?><p class="msp-sub" style="margin-inline:auto;text-wrap:balance"><?= $h($sub) ?></p><?php endif; ?>
      </div>

      <div class="msp-twall__grid">
        <ul class="msp-twall__col" role="list">
          <?php foreach (array_slice($picked, 0, $initial) as $n => $i) $item($i, $n); ?>
        </ul>
      </div>
      <?php if ($total > $initial): ?>
      <template class="msp-twall__rest">
        <?php foreach (array_slice($picked, $initial) as $n => $i) $item($i, $initial + $n); ?>
      </template>

      <div class="msp-twall__cta reveal">
        <button type="button" class="btn btn--outline" data-twall-more hidden>Show more</button>
        <noscript><a href="/testimonials" class="btn btn--outline">See more student results</a></noscript>
      </div>
      <p class="msp-twall__status" role="status" aria-live="polite"></p>
      <?php endif; ?>
    </div>
  </section>
<?php
    // One full-size viewer per page, however many walls the page has.
    if (empty($GLOBALS['__twall_viewer'])) {
        $GLOBALS['__twall_viewer'] = true;
        ?>
  <div class="msp-twall-lb" id="mspTwallLb" role="dialog" aria-modal="true" aria-label="Student message" hidden>
    <button type="button" class="msp-twall-lb__close" aria-label="Close">&times;</button>
    <div class="msp-twall-lb__scroll"><img class="msp-twall-lb__img" src="" alt="" /></div>
  </div>
<?php
    }
})([
    'exam'    => $twExam ?? null,
    'program' => $twProgram ?? null,
    'limit'   => $twLimit ?? 9,
    'title'   => $twTitle ?? null,
    'sub'     => $twSub ?? null,
    'id'      => $twId ?? 'results',
]);
