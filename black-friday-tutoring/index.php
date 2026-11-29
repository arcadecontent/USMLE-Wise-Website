<?php
/*
 * Black Friday tutoring sales page (campaign funnel). Standalone: not linked from the
 * nav, footer or sitemap, and noindex. The intake form (#bftIntake) is read by the
 * checkout popup in partials/bft-pay.php + js/bft-pay.js; price and payment run on Mastery.
 * Page behaviour (seats, countdown, validation, closed state): js/bf-tutoring.js.
 */
$root = $_SERVER['DOCUMENT_ROOT'];
$styles_v = @filemtime($root . '/assets/usmle-design-system/styles.css') ?: '1';
$page_css_v = @filemtime($root . '/styles/bf-tutoring.css') ?: '1';
$page_js_v = @filemtime($root . '/js/bf-tutoring.js') ?: '1';
$wa_ask = 'https://wa.me/19192015700?text=' . rawurlencode('Hi, I have a question about the Black Friday offer: 3 one-on-one tutoring sessions for $120.');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!-- Google tag (gtag.js), GA4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1MMVZ5WKY2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-1MMVZ5WKY2');
</script>
<?php include $root . '/partials/meta-pixel.php'; ?>
<?php include $root . '/partials/supermetry.php'; ?>
<title>3 One-on-One USMLE Tutoring Sessions for $120 | Black Friday | USMLE Wise</title>
<meta name="description" content="Black Friday at USMLE Wise: 3 one-on-one, one-hour tutoring sessions with a USMLE Wise mentor for $120 instead of $300. For Step 1, Step 2 CK and Step 3. 20 seats, ends Monday, Nov 30." />
<!-- Standalone campaign page: kept out of the sitemap and the index. -->
<meta name="robots" content="noindex, follow" />
<meta property="og:type" content="website" />
<meta property="og:title" content="3 one-on-one USMLE tutoring sessions for $120 | USMLE Wise" />
<meta property="og:description" content="Black Friday: 3 one-hour sessions with a USMLE Wise mentor for $120 (usually $300). Step 1, Step 2 CK and Step 3. 20 seats, ends Monday, Nov 30." />
<meta property="og:url" content="https://usmlewise.com/black-friday-tutoring" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" /></noscript>
<link rel="icon" type="image/svg+xml" href="/assets/usmle-design-system/assets/emblem.svg" />
<link rel="stylesheet" href="/assets/usmle-design-system/styles.css?v=<?php echo $styles_v; ?>" />
<link rel="stylesheet" href="/styles/bf-tutoring.css?v=<?php echo $page_css_v; ?>" />
<script src="/js/bf-tutoring.js?v=<?php echo $page_js_v; ?>" defer></script>
</head>
<body class="bfp">

<header class="bfp-top">
  <div class="bfp-wrap bfp-top__in">
    <img src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" class="bfp-logo" width="150" height="30">
    <a class="bfp-top__wa" href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
      <span>Questions? WhatsApp us</span>
    </a>
  </div>
</header>

<main>

  <!-- 1. Hero -->
  <section class="bfp-hero" id="top">
    <div class="bfp-wrap bfp-hero__grid">
      <div class="bfp-hero__copy">
        <p class="bfp-eyebrow bfp-eyebrow--on-dark"><span class="bfp-dot" aria-hidden="true"></span>Black Friday &middot; Ends Monday, Nov 30</p>
        <h1 class="bfp-h1">3 one-on-one tutoring sessions for <em>$120</em></h1>
        <p class="bfp-hero__sub">One hour each with a USMLE Wise mentor, for Step 1, Step 2 CK and Step 3. Usually $300.</p>
        <ul class="bfp-hero__facts">
          <li>3 &times; 1-hour sessions</li>
          <li>One-on-one</li>
          <li>Step 1 &middot; Step 2 CK &middot; Step 3</li>
        </ul>
      </div>

      <div class="bfp-offer" aria-label="Offer">
        <div class="bfp-offer__price">
          <span class="bfp-offer__was"><span class="bfp-sr">Usually </span><s>$300</s></span>
          <span class="bfp-offer__now">$120</span>
        </div>
        <p class="bfp-offer__what">3 one-on-one sessions, 1 hour each</p>
        <div class="bfp-offer__status">
          <span class="bfp-offer__seats"><span class="bfp-pulse" aria-hidden="true"></span><span data-bft-seats>Only 20 seats</span></span>
          <span class="bfp-offer__clock" aria-live="polite"><span data-bft-countdown>Ends Monday, Nov 30 at 11:59 PM ET</span></span>
        </div>
        <a class="btn btn--primary btn--lg bfp-cta" href="#bft-start" data-bfp-cta>Reserve my seat</a>
        <a class="bfp-wa-link" href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener">Ask a question on WhatsApp</a>
      </div>
    </div>
  </section>

  <!-- 2. What you get -->
  <section class="bfp-sec" aria-labelledby="bfp-get">
    <div class="bfp-wrap">
      <p class="bfp-eyebrow">What you get</p>
      <h2 class="bfp-h2" id="bfp-get">Three sessions, each with a clear job</h2>
      <ol class="bfp-cards">
        <li class="bfp-card">
          <span class="bfp-card__num">Session 1</span>
          <h3 class="bfp-card__title">Baseline</h3>
          <p>Where you stand, from your latest practice questions and scores.</p>
        </li>
        <li class="bfp-card">
          <span class="bfp-card__num">Session 2</span>
          <h3 class="bfp-card__title">Plan</h3>
          <p>A study plan built around your exam date and weak areas.</p>
        </li>
        <li class="bfp-card">
          <span class="bfp-card__num">Session 3</span>
          <h3 class="bfp-card__title">Progress check</h3>
          <p>What improved and what to do next.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- 3. Who it's for -->
  <section class="bfp-sec bfp-sec--sunk" aria-labelledby="bfp-who">
    <div class="bfp-wrap bfp-split">
      <div>
        <p class="bfp-eyebrow">Who it's for</p>
        <h2 class="bfp-h2" id="bfp-who">Step 1, Step 2 CK and Step 3 students who want one-on-one help</h2>
      </div>
      <ul class="bfp-checks">
        <li><strong>A stuck score.</strong> Your practice scores have stopped moving and you want someone to look at why.</li>
        <li><strong>A plan.</strong> You want a study plan that fits the time you have left.</li>
        <li><strong>Exam timing.</strong> You are not sure when to sit the exam.</li>
      </ul>
    </div>
  </section>

  <!-- 4. How it works -->
  <section class="bfp-sec" aria-labelledby="bfp-how">
    <div class="bfp-wrap">
      <p class="bfp-eyebrow">How it works</p>
      <h2 class="bfp-h2" id="bfp-how">From sign-up to session 1</h2>
      <ol class="bfp-steps">
        <li><span class="bfp-steps__n">1</span><p>Fill in a few details and pay</p></li>
        <li><span class="bfp-steps__n">2</span><p>Our team messages you on WhatsApp within 24 hours</p></li>
        <li><span class="bfp-steps__n">3</span><p>We match you with a mentor</p></li>
        <li><span class="bfp-steps__n">4</span><p>Book your 3 sessions within 30 days</p></li>
      </ol>
    </div>
  </section>

  <!-- 5. Honest price note + 6. Terms -->
  <section class="bfp-sec bfp-sec--sunk" aria-labelledby="bfp-terms">
    <div class="bfp-wrap bfp-split">
      <div class="bfp-note">
        <p class="bfp-eyebrow">About the price</p>
        <p class="bfp-note__text">$100 an hour normally. Same sessions, same mentors, only the price is lower until Monday.</p>
      </div>
      <div class="bfp-terms">
        <h2 class="bfp-h3" id="bfp-terms">The terms</h2>
        <ul>
          <li>Valid for 30 days from payment</li>
          <li>24 hours' notice to reschedule</li>
          <li>No refund after session 1</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- 7. FAQ -->
  <section class="bfp-sec" aria-labelledby="bfp-faq">
    <div class="bfp-wrap bfp-narrow">
      <p class="bfp-eyebrow">Questions</p>
      <h2 class="bfp-h2" id="bfp-faq">Before you book</h2>
      <div class="bfp-faq">
        <details>
          <summary>Can I get a refund?</summary>
          <p>Yes, before your first session. Once session 1 has been delivered, the sessions are not refundable.</p>
        </details>
        <details>
          <summary>Can I reschedule?</summary>
          <p>Yes. Let us know at least 24 hours before the session and we will move it.</p>
        </details>
        <details>
          <summary>Which exam is this for?</summary>
          <p>Step 1, Step 2 CK or Step 3. Choose your exam in the form below so we can match you with the right mentor.</p>
        </details>
        <details>
          <summary>When do I use my sessions?</summary>
          <p>All 3 sessions are used within 30 days of payment.</p>
        </details>
        <details>
          <summary>What happens after I pay?</summary>
          <p>You get an email confirming your payment. Our team then messages you on WhatsApp within 24 hours to match you with a mentor and book session 1.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- 8. Intake form -->
  <section class="bfp-sec bfp-start" id="bft-start" aria-labelledby="bfp-start-title">
    <div class="bfp-wrap bfp-start__grid">
      <div class="bfp-start__intro">
        <p class="bfp-eyebrow bfp-eyebrow--on-dark">Reserve your seat</p>
        <h2 class="bfp-h2 bfp-h2--on-dark" id="bfp-start-title">Tell us where you are</h2>
        <p>A few quick answers help your mentor start session 1 faster.</p>
        <div class="bfp-start__price">
          <span><s>$300</s></span><strong>$120</strong><span>for 3 one-hour sessions</span>
        </div>
        <p class="bfp-start__meta"><span data-bft-seats>Only 20 seats</span> &middot; <span data-bft-countdown>Ends Monday, Nov 30 at 11:59 PM ET</span></p>
      </div>

      <form id="bftIntake" class="bfp-form" novalidate>
        <div class="field">
          <label class="field__label" for="bfpExam">Exam <span class="bfp-req" aria-hidden="true">*</span></label>
          <select class="select" id="bfpExam" name="exam" required>
            <option value="">Choose your exam</option>
            <option value="Step 1">Step 1</option>
            <option value="Step 2 CK">Step 2 CK</option>
            <option value="Step 3">Step 3</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="field">
          <label class="field__label" for="bfpExamDate">Planned exam date <span class="bfp-req" aria-hidden="true">*</span></label>
          <input class="input" id="bfpExamDate" name="examDate" type="month" min="2026-11" required>
          <span class="field__hint">Month and year. A tentative date is fine.</span>
        </div>
        <div class="field">
          <label class="field__label" for="bfpScore">Latest practice score or NBME (optional)</label>
          <input class="input" id="bfpScore" name="score" type="text" maxlength="300" autocomplete="off" placeholder="e.g. NBME 12: 218">
        </div>
        <div class="field">
          <label class="field__label" for="bfpStruggle">Biggest struggle right now <span class="bfp-req" aria-hidden="true">*</span></label>
          <textarea class="textarea" maxlength="300" id="bfpStruggle" name="struggle" rows="3" required></textarea>
        </div>
        <div class="field">
          <label class="field__label" for="bfpTimes">Preferred session times and time zone <span class="bfp-req" aria-hidden="true">*</span></label>
          <input class="input" id="bfpTimes" name="times" type="text" maxlength="300" autocomplete="off" placeholder="e.g. Weekday evenings, EST" required>
        </div>
        <label class="bfp-terms-check">
          <input type="checkbox" name="terms" required>
          <span>I have read the terms: valid 30 days from payment, 24 hours' notice to reschedule, no refund after the first session is delivered.</span>
        </label>

        <p class="bfp-form__error" id="bfpFormError" role="alert" aria-live="assertive"></p>

        <button type="submit" class="btn btn--primary btn--lg bfp-cta bfp-submit">Continue to payment &middot; $120</button>
        <p class="bfp-form__note">Name, email and WhatsApp are on the next step.</p>

        <div class="bfp-closed" id="bfpClosed" hidden>
          <p class="bfp-closed__msg" id="bfpClosedMsg"></p>
          <a class="btn btn--outline btn--lg bfp-cta" id="bfpClosedWa" href="https://wa.me/19192015700?text=<?php echo rawurlencode('Hi, I missed the Black Friday tutoring offer. Please let me know when the next round opens.'); ?>" target="_blank" rel="noopener">Message us to join the next round</a>
        </div>
      </form>
    </div>
  </section>

</main>

<footer class="bfp-foot">
  <div class="bfp-wrap bfp-foot__in">
    <img src="/assets/usmle-design-system/assets/emblem.svg" alt="" width="28" height="28">
    <p>&copy; <?php echo date('Y'); ?> USMLE Wise &middot; Questions about this offer? WhatsApp <a href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener">+1 919 201 5700</a></p>
  </div>
</footer>

<!-- Mobile sticky CTA (shown by js/bf-tutoring.js once the hero CTA scrolls away) -->
<div class="bfp-bar" id="bfpBar" hidden>
  <div class="bfp-bar__price"><s>$300</s> <strong>$120</strong><span data-bft-countdown>Ends Mon, Nov 30</span></div>
  <a class="btn btn--primary bfp-cta" href="#bft-start">Reserve my seat</a>
</div>

<?php // The popup partial also loads js/bft-pay.js (deferred, ?v=filemtime); it must not be loaded twice. ?>
<?php include $root . '/partials/bft-pay.php'; ?>
</body>
</html>
