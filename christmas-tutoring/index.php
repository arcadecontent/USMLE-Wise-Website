<?php
/*
 * Christmas tutoring sales page (campaign funnel at /christmas-tutoring; it started as the Black Friday page,
 * and /black-friday-tutoring still redirects here, see routes.php). Standalone: not linked from the
 * nav, footer or sitemap, and noindex. Two products, chosen with the "plan" radios in the intake form:
 *   plan        $99, 3 sessions: assessment + personalised plan + follow-up   (Mastery product bf-tutoring, 20 seats)
 *   assessment  $27, 1 session: finds the weak areas, nothing more            (Mastery product bf-tutoring-assessment)
 * The intake form (#bftIntake) is read by the checkout popup in partials/bft-pay.php + js/bft-pay.js
 * (which holds each product's id and fallback price); price and payment run on Mastery.
 * Page behaviour (plan choice, seats, 3-day countdown, snowfall, validation, closed state): js/bf-tutoring.js.
 * The sale has no end date; it is switched off on Mastery (BF_TUTORING_OPEN).
 */
$root = $_SERVER['DOCUMENT_ROOT'];
$styles_v = @filemtime($root . '/assets/usmle-design-system/styles.css') ?: '1';
$page_css_v = @filemtime($root . '/styles/bf-tutoring.css') ?: '1';
$page_js_v = @filemtime($root . '/js/bf-tutoring.js') ?: '1';
$twall_css_v = @filemtime($root . '/styles/testimonial-wall.css') ?: '1';
$twall_js_v = @filemtime($root . '/js/testimonial-wall.js') ?: '1';
$wa_ask = 'https://wa.me/19192015700?text=' . rawurlencode('Hi, I have a question about the Christmas tutoring offers: the $27 assessment or the $99 plan with 3 sessions.');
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
<title>One-on-One USMLE Tutoring from $27 | Christmas Sale | USMLE Wise</title>
<meta name="description" content="Christmas sale at USMLE Wise: a $27 one-on-one assessment that finds your weak areas, or $99 for 3 sessions with a personalised plan and a follow-up. For Step 1, Step 2 CK and Step 3." />
<!-- Standalone campaign page: kept out of the sitemap and the index. -->
<meta name="robots" content="noindex, follow" />
<meta property="og:type" content="website" />
<meta property="og:title" content="One-on-one USMLE tutoring from $27 | USMLE Wise" />
<meta property="og:description" content="Christmas sale: a $27 assessment that finds your weak areas, or $99 for 3 one-hour sessions with a personalised plan and follow-up (usually $300). Step 1, Step 2 CK and Step 3." />
<meta property="og:url" content="https://usmlewise.com/christmas-tutoring" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" /></noscript>
<link rel="icon" type="image/svg+xml" href="/assets/usmle-design-system/assets/emblem.svg" />
<link rel="stylesheet" href="/assets/usmle-design-system/styles.css?v=<?php echo $styles_v; ?>" />
<link rel="stylesheet" href="/styles/testimonial-wall.css?v=<?php echo $twall_css_v; ?>" />
<link rel="stylesheet" href="/styles/bf-tutoring.css?v=<?php echo $page_css_v; ?>" />
<script src="/js/bf-tutoring.js?v=<?php echo $page_js_v; ?>" defer></script>
<script src="/js/testimonial-wall.js?v=<?php echo $twall_js_v; ?>" defer></script>
</head>
<body class="bfp bfp--xmas">

<?php
$check = '<svg class="bfp-ico" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 6 9 17l-5-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$wa_icon = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>';
$dash = '<svg class="bfp-ico bfp-ico--off" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 12h12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
$flake = '<svg class="bfp-flake" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M9 3.5 12 6l3-2.5M9 20.5 12 18l3 2.5M3 10.3l3.8.7-1.3 3.6M21 10.3l-3.8.7 1.3 3.6M3 13.7l3.8-.7M21 13.7l-3.8-.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
?>

<header class="bfp-top">
  <div class="bfp-wrap bfp-top__in">
    <img src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" class="bfp-logo" width="160" height="32">
    <div class="bfp-top__actions">
      <a class="bfp-wa-btn bfp-top__wa" href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener" aria-label="Questions? WhatsApp us"><?php echo $wa_icon; ?><span class="bfp-top__wa-short" aria-hidden="true">WhatsApp</span><span class="bfp-top__wa-long" aria-hidden="true">WhatsApp us</span></a>
      <a class="btn btn--primary bfp-top__cta" href="#bft-start">Reserve my seat</a>
    </div>
  </div>
</header>

<main>

  <!-- Hero -->
  <section class="bfp-hero" id="top">
    <div class="bfp-wrap bfp-hero__grid">
      <div class="bfp-hero__copy">
        <h1 class="bfp-h1"><span class="bfp-nowrap">One-on-one</span> USMLE tutoring from <em>$27</em></h1>
        <p class="bfp-lede">Find out exactly where you are losing points, then get a plan to fix it. One hour per session with a USMLE Wise mentor, for Step 1, Step 2 CK and Step 3.</p>
        <ul class="bfp-facts">
          <li><?php echo $check; ?>$27: an assessment of your weak areas</li>
          <li><?php echo $check; ?>$99: the assessment, a personalised plan and a follow-up</li>
          <li><?php echo $check; ?>One-on-one with a mentor, 1 hour per session</li>
        </ul>
      </div>

      <aside class="bfp-offer" aria-label="Christmas offers">
        <p class="bfp-offer__tag"><?php echo $flake; ?>Christmas sale</p>
        <div class="bfp-offer__price">
          <span class="bfp-offer__now">$99</span>
          <span class="bfp-offer__was"><span class="bfp-sr">Usually </span><s>$300</s></span>
        </div>
        <p class="bfp-offer__what"><strong>Full plan:</strong> 3 one-on-one sessions. Assessment, personalised plan and follow-up.</p>
        <dl class="bfp-offer__status">
          <div><dt>Seats</dt><dd><span class="bfp-live" aria-hidden="true"></span><span data-bft-seats>Only 20 seats</span></dd></div>
          <div><dt>Time left</dt><dd class="bfp-mono" data-bft-countdown>Ends in 3d 0h 00m</dd></div>
        </dl>
        <a class="btn btn--primary btn--lg bfp-cta" href="#bft-start" data-bfp-cta data-bfp-plan="plan">Reserve the full plan</a>
        <div class="bfp-offer__alt">
          <p class="bfp-offer__alt-title">Only need to find your weak areas?</p>
          <p class="bfp-offer__alt-what"><b>$27</b> <s><span class="bfp-sr">Usually </span>$100</s> &middot; 1 one-on-one session. Assessment only, no plan.</p>
          <a class="btn btn--outline bfp-offer__alt-cta" href="#bft-start" data-bfp-plan="assessment">Book the $27 assessment</a>
        </div>
        <a class="bfp-wa-btn bfp-wa-btn--block" href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener"><?php echo $wa_icon; ?>Ask a question on WhatsApp</a>
      </aside>
    </div>
    <svg class="bfp-drift" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 34c120-22 240-26 360-12s210 30 330 22 240-36 370-34 250 26 380 18v32H0Z"/></svg>
  </section>

  <!-- What you get -->
  <section class="bfp-sec" aria-labelledby="bfp-get">
    <div class="bfp-wrap">
      <div class="bfp-head">
        <h2 class="bfp-h2" id="bfp-get">Two ways to book: <em>pick the help you need</em></h2>
        <p class="bfp-sub">Both start with the same one-hour assessment with your mentor. Each session is one-on-one.</p>
      </div>

      <div class="bfp-compare">
        <article class="bfp-card" aria-labelledby="bfp-card-assess">
          <h3 class="bfp-card__name" id="bfp-card-assess">Assessment</h3>
          <p class="bfp-card__price"><b>$27</b> <s><span class="bfp-sr">Usually </span>$100</s></p>
          <p class="bfp-card__what">1 one-on-one session, 1 hour</p>
          <ul class="bfp-card__list">
            <li><?php echo $check; ?><span>Your weak areas identified</span></li>
            <li><?php echo $check; ?><span>Where you are lagging, from your latest practice questions and scores</span></li>
            <li class="is-off"><?php echo $dash; ?><span><span class="bfp-sr">Not included: </span>A study plan</span></li>
            <li class="is-off"><?php echo $dash; ?><span><span class="bfp-sr">Not included: </span>A follow-up session</span></li>
          </ul>
          <a class="btn btn--outline bfp-card__cta" href="#bft-start" data-bfp-plan="assessment">Book the assessment &middot; $27</a>
        </article>

        <article class="bfp-card bfp-card--feat" aria-labelledby="bfp-card-plan">
          <p class="bfp-card__badge">Most complete</p>
          <h3 class="bfp-card__name" id="bfp-card-plan">Assessment + plan + follow-up</h3>
          <p class="bfp-card__price"><b>$99</b> <s><span class="bfp-sr">Usually </span>$300</s></p>
          <p class="bfp-card__what">3 one-on-one sessions, 1 hour each</p>
          <ul class="bfp-card__list">
            <li><?php echo $check; ?><span>Your weak areas identified</span></li>
            <li><?php echo $check; ?><span>A personalised plan for what to do next to overcome them</span></li>
            <li><?php echo $check; ?><span>A follow-up session on how the plan is working, with the plan adjusted accordingly</span></li>
          </ul>
          <a class="btn btn--primary bfp-card__cta" href="#bft-start" data-bfp-plan="plan">Reserve the full plan &middot; $99</a>
        </article>
      </div>

      <div class="bfp-head bfp-head--sub">
        <h3 class="bfp-h3" id="bfp-sessions-title">How the 3 sessions of the full plan work</h3>
      </div>
      <ol class="bfp-sessions" aria-labelledby="bfp-sessions-title">
        <li>
          <h4 class="bfp-sessions__title"><span class="bfp-sessions__n" aria-hidden="true">1</span><span class="bfp-sr">Session 1: </span>Assessment</h4>
          <p>Your weak areas and where you are lagging, found from your latest practice questions and scores. This is the $27 session.</p>
        </li>
        <li>
          <h4 class="bfp-sessions__title"><span class="bfp-sessions__n" aria-hidden="true">2</span><span class="bfp-sr">Session 2: </span>Plan</h4>
          <p>A personalised plan for what to do next to overcome those weak areas, built around your exam date.</p>
        </li>
        <li>
          <h4 class="bfp-sessions__title"><span class="bfp-sessions__n" aria-hidden="true">3</span><span class="bfp-sr">Session 3: </span>Follow-up</h4>
          <p>How the plan is working. Your mentor adjusts it based on what is and is not helping.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- Who it's for -->
  <section class="bfp-sec bfp-sec--sunk" aria-labelledby="bfp-who">
    <div class="bfp-wrap bfp-split">
      <h2 class="bfp-h2" id="bfp-who">For Step 1, Step 2 CK and Step 3 students who want <em>one-on-one</em> help</h2>
      <ul class="bfp-who">
        <li><?php echo $check; ?><p><strong>A stuck score.</strong> Your practice scores have stopped moving and you want someone to look at why.</p></li>
        <li><?php echo $check; ?><p><strong>Unsure where you are weak.</strong> You want to know which areas are costing you points before you spend more time studying.</p></li>
        <li><?php echo $check; ?><p><strong>A plan.</strong> You want a study plan that fits the time you have left.</p></li>
        <li><?php echo $check; ?><p><strong>Exam timing.</strong> You are not sure when to sit the exam.</p></li>
      </ul>
    </div>
  </section>

  <!-- How it works -->
  <section class="bfp-sec" aria-labelledby="bfp-how">
    <div class="bfp-wrap">
      <div class="bfp-head">
        <h2 class="bfp-h2" id="bfp-how">From sign-up to session 1</h2>
      </div>
      <ol class="bfp-steps">
        <li><span class="bfp-steps__n">1</span><p>Choose your option, fill in a few details and pay</p></li>
        <li><span class="bfp-steps__n">2</span><p>Our team messages you on WhatsApp within 24 hours</p></li>
        <li><span class="bfp-steps__n">3</span><p>We match you with a mentor</p></li>
        <li><span class="bfp-steps__n">4</span><p>Book your session or sessions within 30 days</p></li>
      </ol>
    </div>
  </section>

  <!-- Price note + terms -->
  <section class="bfp-sec bfp-sec--sunk" aria-labelledby="bfp-terms">
    <div class="bfp-wrap bfp-split">
      <figure class="bfp-quote">
        <blockquote><p>$100 an hour normally. Same sessions, same mentors, <em>only the price is lower</em> for Christmas.</p></blockquote>
      </figure>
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

  <!-- FAQ -->
  <section class="bfp-sec" aria-labelledby="bfp-faq">
    <div class="bfp-wrap bfp-narrow">
      <div class="bfp-head bfp-head--center">
        <h2 class="bfp-h2" id="bfp-faq">Before you book</h2>
      </div>
      <div class="bfp-faq">
        <details>
          <summary>Which option should I choose?</summary>
          <p>The $27 assessment is one hour that finds your weak areas and shows where you are lagging. It stops there. The $99 plan starts with the same assessment, then gives you a personalised plan for what to do next, and a follow-up session to check how the plan is working and adjust it.</p>
        </details>
        <details>
          <summary>Can I get a refund?</summary>
          <p>Yes, before your first session. Once session 1 has been delivered, the booking is not refundable. For the $27 assessment, that means once your session has been delivered.</p>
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
          <p>Your assessment session, or all 3 sessions of the full plan, are used within 30 days of payment.</p>
        </details>
        <details>
          <summary>What happens after I pay?</summary>
          <p>You get an email confirming your payment. Our team then messages you on WhatsApp within 24 hours to match you with a mentor and book session 1.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- Student results: the same screenshots as the Step 1 crash course page
       (shared list in data/coaching-testimonials.php), then the same video reviews. -->
  <?php $twExam = 'step1'; $twProgram = 'crash-course'; include $root . '/partials/testimonial-wall.php'; ?>

  <section class="bfp-sec bfp-videos" aria-labelledby="bfp-videos">
    <div class="bfp-wrap">
      <div class="bfp-head bfp-head--center">
        <h2 class="bfp-h2" id="bfp-videos">Hear it from students who <em>passed</em></h2>
      </div>
      <div class="s1-video-bento">
        <div class="s1-video-bento__vertical">
          <button type="button" class="msp-video-trigger" data-ytid="pcQuFkFmnAE" aria-label="Watch a student video review">
            <img src="https://i.ytimg.com/vi/pcQuFkFmnAE/oardefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
            <span class="yt-play"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg></span>
          </button>
        </div>
        <div class="s1-video-bento__col">
          <button type="button" class="msp-video-trigger" data-ytid="5qnypeUipdE" aria-label="Watch a student video review">
            <img src="https://i.ytimg.com/vi/5qnypeUipdE/hqdefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
            <span class="yt-play"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg></span>
          </button>
          <button type="button" class="msp-video-trigger" data-ytid="yljBSeYYx6s" aria-label="Watch a student video review">
            <img src="https://i.ytimg.com/vi/yljBSeYYx6s/hqdefault.jpg" alt="Student video review" class="msp-video-trigger__thumb" loading="lazy" decoding="async" />
            <span class="yt-play"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg></span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Video player (a vertical Short plays tall instead of letterboxed) -->
  <div class="msp-lightbox" id="bfpVideoLb" role="dialog" aria-modal="true" aria-label="Student video review" tabindex="-1" hidden>
    <button type="button" class="msp-lightbox__close" aria-label="Close video">&times;</button>
    <div class="msp-lightbox__frame" id="bfpVideoFrame">
      <iframe id="bfpVideoIframe" src="" allow="autoplay; fullscreen" allowfullscreen frameborder="0" title="Student video review"></iframe>
    </div>
  </div>
  <script>
  (function () {
    var VERTICAL_IDS = ['pcQuFkFmnAE'];
    document.addEventListener('DOMContentLoaded', function () {
      var lb = document.getElementById('bfpVideoLb');
      var frame = document.getElementById('bfpVideoFrame');
      var iframe = document.getElementById('bfpVideoIframe');
      if (!lb || !frame || !iframe) return;
      var opener = null;
      function open(btn) {
        opener = btn;
        var id = btn.getAttribute('data-ytid');
        frame.classList.toggle('is-vertical', VERTICAL_IDS.indexOf(id) !== -1);
        iframe.src = 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0';
        lb.removeAttribute('hidden');
        lb.focus();
      }
      function close() {
        iframe.src = '';
        lb.setAttribute('hidden', '');
        if (opener) opener.focus();
      }
      document.querySelectorAll('.bfp-videos .msp-video-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () { open(btn); });
      });
      lb.querySelector('.msp-lightbox__close').addEventListener('click', close);
      lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !lb.hasAttribute('hidden')) close();
      });
    });
  })();
  </script>

  <!-- Intake form -->
  <section class="bfp-sec bfp-start" id="bft-start" aria-labelledby="bfp-start-title">
    <svg class="bfp-drift bfp-drift--top" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 34c120-22 240-26 360-12s210 30 330 22 240-36 370-34 250 26 380 18v32H0Z"/></svg>
    <div class="bfp-wrap bfp-start__grid">
      <div class="bfp-start__intro">
        <h2 class="bfp-h2" id="bfp-start-title">Reserve your seat</h2>
        <p class="bfp-sub">Choose your option, then answer a few quick questions so your mentor can start session 1 faster. Name, email and WhatsApp come on the next step.</p>
        <div class="bfp-recap" aria-live="polite">
          <p class="bfp-recap__name" data-bfp-name>Assessment + plan + follow-up</p>
          <div class="bfp-recap__price"><strong data-bfp-price>$99</strong><s data-bfp-was>$300</s></div>
          <p data-bfp-what>3 one-on-one sessions, 1 hour each</p>
          <ul class="bfp-recap__meta">
            <li data-bfp-only="plan"><span class="bfp-live" aria-hidden="true"></span><span data-bft-seats>Only 20 seats</span></li>
            <li class="bfp-mono" data-bft-countdown>Ends in 3d 0h 00m</li>
          </ul>
        </div>
      </div>

      <form id="bftIntake" class="bfp-form" novalidate>
        <fieldset class="field bfp-plans">
          <legend class="field__label">Your option <span class="bfp-req" aria-hidden="true">*</span></legend>
          <div class="bfp-plans__grid">
            <label class="bfp-plan" data-bfp-opt="plan">
              <input type="radio" name="plan" value="plan" checked data-price="$99" data-was="$300" data-name="Assessment + plan + follow-up" data-what="3 one-on-one sessions, 1 hour each">
              <span class="bfp-plan__body"><span class="bfp-plan__name">Assessment + plan + follow-up</span><span class="bfp-plan__desc">3 sessions. Weak areas, a personalised plan, and a follow-up to adjust it.</span><span class="bfp-plan__note" data-bfp-note="plan" hidden></span></span>
              <span class="bfp-plan__price"><b>$99</b><s><span class="bfp-sr">Usually </span>$300</s></span>
            </label>
            <label class="bfp-plan" data-bfp-opt="assessment">
              <input type="radio" name="plan" value="assessment" data-price="$27" data-was="$100" data-name="Assessment only" data-what="1 one-on-one session, 1 hour">
              <span class="bfp-plan__body"><span class="bfp-plan__name">Assessment only</span><span class="bfp-plan__desc">1 session. Finds your weak areas and where you are lagging. No plan.</span><span class="bfp-plan__note" data-bfp-note="assessment" hidden></span></span>
              <span class="bfp-plan__price"><b>$27</b><s><span class="bfp-sr">Usually </span>$100</s></span>
            </label>
          </div>
        </fieldset>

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

        <fieldset class="field bfp-date" aria-describedby="bfpDateHint">
          <legend class="field__label">Planned exam date <span class="bfp-req" aria-hidden="true">*</span></legend>
          <div class="bfp-date__row">
            <label class="bfp-sr" for="bfpExamMonth">Exam month</label>
            <select class="select" id="bfpExamMonth" required>
              <option value="">Month</option>
              <?php foreach ($months as $i => $m): ?>
              <option value="<?php echo $i + 1; ?>"><?php echo $m; ?></option>
              <?php endforeach; ?>
            </select>
            <label class="bfp-sr" for="bfpExamYear">Exam year</label>
            <select class="select" id="bfpExamYear" required>
              <option value="">Year</option>
              <?php $y0 = (int) date('Y'); for ($y = $y0; $y <= $y0 + 2; $y++): ?>
              <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <input type="hidden" name="examDate" id="bfpExamDate" value="">
          <span class="field__hint" id="bfpDateHint">A tentative date is fine.</span>
        </fieldset>

        <div class="field">
          <label class="field__label" for="bfpScore">Latest practice score or NBME <span class="bfp-opt">(optional)</span></label>
          <input class="input" id="bfpScore" name="score" type="text" maxlength="300" autocomplete="off" placeholder="e.g. NBME 12: 218">
        </div>
        <div class="field">
          <label class="field__label" for="bfpStruggle">Biggest struggle right now <span class="bfp-req" aria-hidden="true">*</span></label>
          <textarea class="textarea" id="bfpStruggle" name="struggle" rows="3" maxlength="300" required placeholder="e.g. Running out of time on blocks"></textarea>
        </div>
        <div class="field">
          <label class="field__label" for="bfpTimes">Preferred session times and time zone <span class="bfp-req" aria-hidden="true">*</span></label>
          <input class="input" id="bfpTimes" name="times" type="text" maxlength="300" autocomplete="off" placeholder="e.g. Weekday evenings, EST" required>
        </div>
        <label class="bfp-terms-check">
          <input type="checkbox" name="terms" required>
          <span>I have read the terms: valid 30 days from payment, 24 hours' notice to reschedule, no refund after the first session is delivered.</span>
        </label>

        <p class="bfp-form__error" id="bfpFormError" role="alert"></p>

        <button type="submit" class="btn btn--primary btn--lg bfp-cta bfp-submit">Continue to payment &middot; <span data-bfp-price>$99</span></button>
        <p class="bfp-form__note"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="2"/></svg>Secure card payment on the next step</p>

        <div class="bfp-closed" id="bfpClosed" hidden>
          <p class="bfp-closed__msg" id="bfpClosedMsg"></p>
          <a class="btn btn--outline btn--lg bfp-cta" id="bfpClosedWa" href="https://wa.me/19192015700?text=<?php echo rawurlencode('Hi, I missed the Christmas tutoring offer. Please let me know when the next round opens.'); ?>" target="_blank" rel="noopener">Message us to join the next round</a>
        </div>
      </form>
    </div>
  </section>

</main>

<footer class="bfp-foot">
  <div class="bfp-wrap bfp-foot__in">
    <img src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" width="130" height="26">
    <p>&copy; <?php echo date('Y'); ?> USMLE Wise &middot; Questions about this offer? WhatsApp <a href="<?php echo htmlspecialchars($wa_ask); ?>" target="_blank" rel="noopener">+1 919 201 5700</a></p>
  </div>
</footer>

<!-- Mobile sticky CTA (shown by js/bf-tutoring.js once the hero CTA scrolls away) -->
<div class="bfp-bar" id="bfpBar" hidden>
  <div class="bfp-bar__price"><s data-bfp-was>$300</s> <strong data-bfp-price>$99</strong><span data-bft-countdown>Ends in 3d 0h 00m</span></div>
  <a class="btn btn--primary bfp-cta" href="#bft-start">Reserve my seat</a>
</div>

<?php // The popup partial also loads js/bft-pay.js (deferred, ?v=filemtime); it must not be loaded twice. ?>
<?php include $root . '/partials/bft-pay.php'; ?>
</body>
</html>
