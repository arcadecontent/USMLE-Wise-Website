<?php
$styles_v = @filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/usmle-design-system/styles.css') ?: '1';
// Dates, day counts, the day-by-day curriculum, the time-zone table and the
// buy box come from the Step 3 cohort on sale in Mastery
// (data/crash-course-cohorts.php). With nothing on sale the page keeps its own
// 9-day format and day list (without dates), and the buy box becomes "notify me".
require_once $_SERVER['DOCUMENT_ROOT'] . '/data/crash-course-cohorts.php';
uwcc_cache_lifetime(); // dates change with the clock
$ccC = uwcc_live_cohort('step3');
$ccPlan = uwcc_day_subjects('step3');
$ccOpen = $ccC['state'] === 'open';
$ccE = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ccDays = $ccPlan ? (int) $ccC['days'] : 9;
$ccHours = $ccPlan ? uwcc_hours_text($ccC['hours']) : '68';
$ccDaily = $ccPlan ? uwcc_hours_text($ccC['session_hours']) : '8';
$ccStart = $ccC['start'];
$ccLast = $ccC['lastDay'];
$ccCta = $ccOpen ? 'Enroll now' : 'Get notified';
$ccAn = in_array($ccDays, [8, 11, 18], true) ? 'an' : 'a';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!-- Google tag (gtag.js) — GA4, migrated from old site -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1MMVZ5WKY2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-1MMVZ5WKY2');
</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/meta-pixel.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/supermetry.php'; ?>
<title>USMLE Step 3 Live Crash Course | USMLE Wise</title>
<meta name="description" content="USMLE Step 3 Live Crash Course by USMLE Wise: <?= $ccDays ?> days and <?= $ccE($ccHours) ?> hours of live training<?= $ccStart ? ' (' . $ccE($ccC['range']) . ')' : '' ?> with a team of 260+ Step 3 scorers, rebuilt line by line for the new Step 3 syllabus. Finish the course, and if you don't pass, get your money back." />
<!-- Standalone ad/campaign landing page for a dated live cohort: kept out of the
     sitemap and out of the index so it doesn't get indexed with stale dates/pricing. -->
<meta name="robots" content="noindex, follow" />
<meta property="og:type" content="website" />
<meta property="og:title" content="USMLE Step 3 Live Crash Course | USMLE Wise" />
<meta property="og:description" content="Crush Step 3 in <?= $ccDays ?> days of live high-yield training, or your money back." />
<meta property="og:url" content="https://usmlewise.com/step-3-crash-course-enrollment" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400;1,8..60,600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400;1,8..60,600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" /></noscript>
<link rel="preload" as="image" href="/assets/step-3-crash-course-enrollment/step-3-live-crash-course-hero.jpg" fetchpriority="high" />
<link rel="icon" type="image/svg+xml" href="/assets/usmle-design-system/assets/emblem.svg" />
<link rel="stylesheet" href="/assets/usmle-design-system/styles.css?v=<?php echo $styles_v; ?>" />
<link rel="stylesheet" href="/styles/match.css?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/styles/match.css') ?: '1'; ?>" />
<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>
<!-- mobile-nav.js is intentionally not loaded: this page has its own compact nav
     (logo + WhatsApp CTA only on narrow screens), not the site-wide drawer. -->
<script src="/js/uw-track.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/uw-track.js') ?: '1'; ?>" defer></script>
<style>

  .cc { font-family: var(--font-sans); color: var(--uw-ink-800); background: var(--uw-surface); -webkit-font-smoothing: antialiased; overflow-x: hidden; overflow-x: clip; }
  .cc a { color: inherit; text-decoration: none; }
  .cc a:hover { color: var(--uw-blue-600); }
  .cc img { max-width: 100%; }
  .cc ::selection { background: var(--uw-blue-100); }
  .cc .dot-tex { background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px); background-size: 18px 18px; }
  @keyframes cc-marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
  .cc-marquee-track { display: flex; gap: 18px; width: max-content; animation: cc-marquee var(--mq-dur, 60s) linear infinite; }
  .cc-marquee-mask:hover .cc-marquee-track { animation-play-state: paused; }
  @media (prefers-reduced-motion: reduce) { .cc-marquee-track { animation: none; } }
  .cc-wall { scrollbar-width: thin; scrollbar-color: var(--uw-blue-300) var(--uw-blue-50); }
  .cc-wall::-webkit-scrollbar { width: 11px; }
  .cc-wall::-webkit-scrollbar-track { background: var(--uw-blue-50); border-radius: 999px; }
  .cc-wall::-webkit-scrollbar-thumb { background: var(--uw-blue-300); border-radius: 999px; border: 2px solid var(--uw-blue-50); }
  .cc-wall::-webkit-scrollbar-thumb:hover { background: var(--uw-blue-500); }
  .cc-videos { display: grid; grid-template-columns: 0.7fr 0.7fr 1.1fr; gap: 18px; align-items: start; }
  .cc-nav-links a { white-space: nowrap; }
  @media (max-width: 1100px) { .cc-nav-links { display: none !important; } }
  @media (max-width: 560px) {
    .cc-nav-enroll { display: none !important; }
    .cc-hero-sec { min-height: calc(100svh - 58px); box-sizing: border-box; justify-content: flex-start; padding-top: 28px !important; padding-bottom: 28px !important; }
    .cc-hero-eyebrow { font-size: 12.5px !important; letter-spacing: .12em !important; margin-bottom: 12px !important; }
    .cc-hero-h1 { font-size: 29px !important; line-height: 1.18 !important; letter-spacing: -0.01em !important; max-width: none !important; }
    .cc-hero-p { font-size: 16px !important; line-height: 1.5 !important; margin-top: 14px !important; }
    .cc-hero-media { margin-top: 20px !important; max-width: 100% !important; }
    .cc-hero-cta { margin-top: 22px !important; }
    .cc-hero-pill { flex-wrap: nowrap !important; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; left: auto !important; transform: none !important; margin-left: 0 !important; margin-right: 0 !important; justify-content: center !important; align-items: center !important; gap: 8px !important; padding: 9px 10px !important; margin-top: 12px !important; font-size: 12px !important; white-space: nowrap; }
    .cc-hero-pill > span { gap: 0 !important; min-width: 0; }
    .cc-hero-pill svg { display: none !important; }
    .cc-hero-pill-sep { height: 12px !important; }
  }
  @media (max-width: 360px) {
    .cc-hero-pill { font-size: 10.5px !important; gap: 5px !important; padding: 8px 6px !important; }
    .cc-hero-pill > span { min-width: auto !important; flex: none !important; }
  }
  @media (min-width: 561px) {
    .cc-hero-sec { padding-top: clamp(20px, 3.2svh, 40px) !important; padding-bottom: clamp(28px, 4svh, 56px) !important; }
    .cc-hero-eyebrow { margin-bottom: 12px !important; }
    .cc-hero-h1 { font-size: clamp(34px, min(4.6vw, 6.4svh), 58px) !important; }
    .cc-hero-p { margin-top: 14px !important; max-width: 68ch !important; font-size: clamp(16px, min(1.55vw, 2.3svh), 20px) !important; }
    .cc-hero-media { margin-top: clamp(20px, 3svh, 36px) !important; max-width: clamp(360px, calc((100svh - 545px) * 1.778), 720px) !important; }
    .cc-hero-cta { margin-top: clamp(18px, 2.6svh, 32px) !important; }
    .cc-hero-pill { flex-wrap: nowrap !important; max-width: none !important; white-space: nowrap; left: 50%; transform: translateX(-50%); margin-left: 0 !important; margin-right: 0 !important; }
  }
  @media (min-width: 561px) and (max-height: 760px) {
    .cc-hero-sec { padding-top: 16px !important; padding-bottom: 24px !important; }
    .cc-hero-eyebrow { margin-bottom: 8px !important; }
    .cc-hero-h1 { font-size: clamp(30px, min(4.6vw, 6svh), 58px) !important; line-height: 1.12 !important; }
    .cc-hero-p { margin-top: 10px !important; font-size: 16px !important; line-height: 1.5 !important; }
    .cc-hero-media { margin-top: 16px !important; }
    .cc-hero-pill { margin-top: 12px !important; padding-top: 10px !important; padding-bottom: 10px !important; }
    .cc-hero-cta { margin-top: 16px !important; }
    .cc-badge { width: 68px !important; height: 68px !important; right: -10px !important; top: -10px !important; }
    .cc-badge > div > div:first-child { font-size: 15px !important; }
    .cc-badge > div > div:last-child { font-size: 7.5px !important; }
  }
  @media (min-width: 701px) {
    .cc-offer { padding-top: 28px !important; }
    .cc-offer-eyebrow { margin-bottom: 10px !important; }
    .cc-offer-h2 { margin-bottom: 22px !important; }
  }
  @media (min-width: 701px) and (max-height: 900px) {
    .cc-offer-list { padding-top: 14px !important; padding-bottom: 14px !important; }
    .cc-offer-list > div { padding-top: 9px !important; padding-bottom: 9px !important; }
  }
  @media (max-width: 1024px) { .cc-stats { grid-template-columns: repeat(2,1fr) !important; } }
  @media (max-width: 560px) { .cc-stats { grid-template-columns: repeat(2,1fr) !important; } }
  @media (max-width: 900px) {
    .cc-3 { grid-template-columns: repeat(2,1fr) !important; }
    .cc-founder { grid-template-columns: 1fr !important; }
    .cc-nav-links { display: none !important; }
    .cc-2 { grid-template-columns: 1fr !important; }
    .cc-day { grid-template-columns: 1fr !important; gap: 10px !important; }
    .cc-badge { width: 74px !important; height: 74px !important; right: -8px !important; top: -10px !important; }
  }
  @media (max-width: 820px) { .cc-videos { grid-template-columns: 1fr 1fr !important; } .cc-vid-land { grid-column: 1 / -1; } }
  @media (max-width: 700px) {
    .cc-3 { grid-template-columns: 1fr !important; }
    .cc-hide-sm { display: none !important; }
    .cc-marquee-track { animation-duration: 42s; }
    /* Phones: student screenshot ticker goes right under the hero, above the stats band */
    .cc-proof { display: flex; flex-direction: column; }
    .cc-proof .cc-ticker-sec { order: -1; border-top: 0 !important; padding-top: 36px !important; }
  }
  @media (max-width: 700px) {
    .cc-offer { padding-top: 12px !important; padding-bottom: 22px !important; scroll-margin-top: 50px !important; }
    .cc-offer-eyebrow { margin-bottom: 6px !important; font-size: 11px !important; }
    .cc-offer-h2 { font-size: 19px !important; line-height: 1.2 !important; margin-bottom: 10px !important; }
    .cc-offer-list { padding: 4px 15px !important; }
    .cc-offer-list > div { padding: 3px 0 !important; gap: 9px !important; }
    .cc-offer-list > div > span { font-size: 13px !important; line-height: 1.38 !important; }
    .cc-offer-list > div > svg { width: 15px !important; height: 15px !important; margin-top: 1px !important; }
    .cc-offer-pay { padding: 14px 15px !important; }
    .cc-offer-pay .cc-offer-label { margin-bottom: 4px !important; }
    .cc-offer-pay .cc-offer-price { font-size: 46px !important; line-height: 1 !important; }
    .cc-offer-pay .cc-offer-was { font-size: 18px !important; }
    .cc-pay-row { align-items: center !important; margin-bottom: 12px !important; gap: 10px !important; }
    .cc-pay-side { flex-direction: row !important; align-items: center !important; gap: 10px !important; padding-bottom: 0 !important; }
    .cc-pay-badge { font-size: 13px !important; padding: 5px 11px !important; }
    .cc-pay-form { margin-top: 10px !important; padding-top: 3px !important; padding-bottom: 3px !important; }
    .cc-pay-note { margin-top: 10px !important; font-size: 13px !important; }
    .cc-offer-h2 { font-size: 19px !important; margin-bottom: 10px !important; }
    .cc-offer-onetime { margin-bottom: 12px !important; }
  }
  @media (max-width: 560px) {
    .cc-nav { padding-left: 14px !important; padding-right: 14px !important; gap: 8px !important; }
    .cc-nav-right { gap: 7px !important; }
    .cc-nav { padding-left: 12px !important; padding-right: 12px !important; }
    .cc-nav-right { gap: 6px !important; }
    .cc-nav-wa, .cc-nav-enroll { font-size: 11.5px !important; padding: 11px 9px !important; gap: 5px !important; }
    .cc-nav-wa svg { width: 13px !important; height: 13px !important; }
    .cc-nav-logo { height: 26px !important; }
    .cc-wall-grid { flex-direction: column !important; }
    .cc-videos { grid-template-columns: 1fr !important; }
    .cc-tz td, .cc-tz th { padding: 11px 10px !important; font-size: 13px !important; }
  }

  /* Hover states: collapsed from the design's per-element style-hover attributes into
     real classes, since inline style attributes can't carry :hover. */
  .cc-hv-1:hover { background:#1DB954 !important; }
  .cc-hv-2:hover { background:var(--uw-red-600) !important; }
  .cc-hv-3:hover { transform:translateY(-3px) !important; box-shadow:var(--shadow-md) !important; }
  .cc-hv-4:hover { background:var(--uw-blue-50) !important; }
  .cc-faq-btn:hover { background: var(--uw-ink-75); }
  .cc-faq-btn:focus-visible { outline: 2px solid var(--uw-blue-300); outline-offset: -2px; }
  .cc-play:focus-visible { outline: 2px solid var(--uw-blue-300); outline-offset: 2px; }
  .cc-pay-form:focus-within { border-color: rgba(255,255,255,.7) !important; }
  .cc-pay-form input::placeholder { color: rgba(255,255,255,.6); }
  /* Standalone landing page: fewer footer nav columns than the site-wide footer
     this was copied from, so space-between leaves a large gap. */
  .msp-foot__top { justify-content: flex-start; gap: clamp(48px, 8vw, 120px); }
</style>
</head>
<body>
<div class="cc">


  <nav class="cc-nav" style="display:flex;justify-content:space-between;align-items:center;gap:16px;padding:14px clamp(20px,5vw,48px);border-bottom:1px solid var(--uw-border);position:sticky;top:0;background:rgba(255,255,255,.82);backdrop-filter:blur(10px);z-index:40">
    <a href="#top" style="display:flex;align-items:center"><img class="cc-nav-logo" src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" style="height:30px;display:block"></a>
    <div class="cc-nav-links" style="display:flex;gap:2px;align-items:center;font-size:13.5px;color:var(--uw-ink-700)">
      <a href="#why" style="padding:8px 12px;border-radius:6px">Why it works</a>
      <a href="#curriculum" style="padding:8px 12px;border-radius:6px">Curriculum</a>
      <a href="#timing" style="padding:8px 12px;border-radius:6px">Timing</a>
      <a href="#included" style="padding:8px 12px;border-radius:6px">What you get</a>
      <a href="#faq" style="padding:8px 12px;border-radius:6px">FAQ</a>
    </div>
    <div class="cc-nav-right" style="display:flex;align-items:center;gap:10px">
            <a target="_blank" rel="noopener" class="cc-hv-1 cc-nav-wa" href="https://api.whatsapp.com/send/?phone=19192015700&amp;text=Send+me+a+FREE+sample+lesson+of+Step+3+crash+course&amp;type=phone_number&amp;app_absent=0" style="display:inline-flex;align-items:center;gap:9px;background:#25D366;color:#fff;font-weight:600;font-size:14px;padding:10px 18px;border-radius:var(--r-md);box-shadow:var(--shadow-xs);white-space:nowrap;transition:background var(--dur-fast)">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
        <span>Request free sample lesson</span>
      </a>
      <a class="cc-hv-2 cc-nav-enroll" href="#offer" style="display:inline-flex;align-items:center;background:var(--uw-red-500);color:#fff;font-weight:600;font-size:14px;padding:10px 18px;border-radius:var(--r-md);box-shadow:var(--shadow-xs);white-space:nowrap;transition:background var(--dur-fast)"><?= $ccCta ?></a>
    </div>
  </nav>

  <header id="top" style="position:relative;overflow:hidden;background:radial-gradient(1000px 520px at 88% -8%, var(--uw-blue-50), transparent), var(--uw-surface)">
    <section class="cc-hero-sec" style="max-width:920px;margin:0 auto;display:flex;flex-direction:column;align-items:center;text-align:center;padding:clamp(44px,6vw,84px) clamp(20px,5vw,48px)">
      <div class="cc-hero-eyebrow" style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-blue-500);margin-bottom:16px">USMLE Step 3 <?= $ccDays ?>-Day High-Yield Course</div>
      <h1 class="cc-hero-h1" style="font-family:var(--font-display);font-weight:400;font-size:clamp(34px,4.6vw,58px);line-height:1.16;letter-spacing:-0.005em;margin:0 auto;color:var(--uw-ink-900);max-width:15em;text-wrap:balance">Crush Step&nbsp;3 in just <em style="color:var(--uw-red-500);font-style:italic;font-weight:400"><?= $ccDays ?> days</em> of live high-yield tutoring, or <em style="color:var(--uw-blue-500);font-style:italic;font-weight:400">your money back</em>.</h1>

      <p class="cc-hero-p" style="font-size:clamp(17px,1.55vw,20px);line-height:1.6;color:var(--uw-ink-600);max-width:60ch;margin:22px auto 0">You'll train live with a team of 260+ Step&nbsp;3 scorers, on a curriculum rebuilt line by line for the new Step&nbsp;3 syllabus. Finish the course. If you don't pass, you get your money back.</p>

      <div class="cc-hero-media" style="position:relative;width:100%;max-width:720px;margin:clamp(34px,4vw,48px) auto 0">
        <a href="#offer" style="display:block;position:relative;border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-xl);aspect-ratio:16/9;border:1px solid var(--uw-border)">
          <img src="/assets/step-3-crash-course-enrollment/step-3-live-crash-course-hero.jpg" alt="USMLE Step 3 Live High-Yield Crash Course" style="width:100%;height:100%;object-fit:cover;display:block">
          <span style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(15,18,51,0) 45%,rgba(15,18,51,.4))"></span>
        </a>
        <div class="cc-badge" style="position:absolute;right:-14px;top:-16px;width:94px;height:94px;border-radius:50%;background:var(--uw-surface);box-shadow:var(--shadow-lg);display:grid;place-items:center;text-align:center;border:1px solid var(--uw-border);transform:rotate(-8deg);z-index:2">
          <div style="line-height:1.1">
            <div style="font-family:var(--font-display);font-weight:600;font-size:20px;color:var(--uw-red-500)">100%</div>
            <div style="font-size:9px;letter-spacing:.08em;text-transform:uppercase;font-family:var(--font-mono);color:var(--uw-ink-600)">Pass<br>guarantee</div>
          </div>
        </div>
        <div class="cc-hero-pill" style="position:relative;z-index:2;display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:10px 22px;width:fit-content;max-width:calc(100% - 24px);margin:18px auto 0;padding:13px 26px;background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:999px;box-shadow:var(--shadow-md);font-size:15px;color:var(--uw-ink-800)">
          <span style="display:inline-flex;align-items:center;gap:9px;white-space:nowrap"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg><span><?= $ccStart ? $ccE($ccStart->format('M j') . ' → ' . $ccLast->format('M j, Y')) : 'Next dates coming soon' ?></span></span><span class="cc-hero-pill-sep" style="width:1px;height:22px;background:var(--uw-border);flex:none"></span><span style="display:inline-flex;align-items:center;gap:9px;white-space:nowrap"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg><span><?= $ccE($ccHours) ?> hours</span></span><span class="cc-hero-pill-sep" style="width:1px;height:22px;background:var(--uw-border);flex:none"></span><span style="display:inline-flex;align-items:center;gap:9px;white-space:nowrap"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg><span>Recordings included</span></span>
        </div>
      </div>

      <div class="cc-hero-cta" style="margin:clamp(38px,4.5vw,52px) 0 0"><a href="#offer"><span class="btn btn--primary btn--xl">Save my seat</span></a></div>
    </section>
  </header>

  <div class="cc-proof">
  <section style="background:var(--uw-blue-700);color:#fff;position:relative;overflow:hidden">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.8"></div>
    <div class="cc-stats" style="position:relative;z-index:1;max-width:1180px;margin:0 auto;padding:clamp(36px,4vw,52px) clamp(20px,5vw,48px);display:grid;grid-template-columns:repeat(4,1fr);gap:32px 24px">
      <div style="text-align:center">
        <div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path></svg></span></div>
        <div class="cc-stat-num" data-cu-to="251" style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1;color:var(--uw-success-300)">251</div>
        <div style="font-size:12.5px;color:rgba(255,255,255,.72);margin-top:8px;line-height:1.4">Average student Step 3 score</div>
      </div>
      <div style="text-align:center">
        <div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span></div>
        <div class="cc-stat-num" data-cu-to="14000" data-cu-comma="1" data-cu-suf="+" style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">14,000+</div>
        <div style="font-size:12.5px;color:rgba(255,255,255,.72);margin-top:8px;line-height:1.4">Students trained</div>
      </div>
      <div style="text-align:center">
        <div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg></span></div>
        <div class="cc-stat-num" data-cu-to="20" data-cu-to2="40" data-cu-sep="–" style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">20–40</div>
        <div style="font-size:12.5px;color:rgba(255,255,255,.72);margin-top:8px;line-height:1.4">Point jumps on practice NBMEs</div>
      </div>
      <div style="text-align:center">
        <div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polyline></svg></span></div>
        <div class="cc-stat-num" data-cu-to="2" data-cu-suf="x" data-cu-final="2x" style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">2x</div>
        <div style="font-size:12.5px;color:rgba(255,255,255,.72);margin-top:8px;line-height:1.4">Faster gains than months of self-study</div>
      </div>
    </div>
  </section>

  <section class="cc-ticker-sec" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) 0">
    <div style="max-width:1080px;margin:0 auto;padding:0 clamp(20px,5vw,48px)">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">From our students</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto clamp(30px,3.6vw,40px);color:var(--uw-ink-900);text-align:center;max-width:24ch">What everyone is saying</h2>
    </div>

    <div class="cc-marquee-mask" style="position:relative;margin-top:clamp(32px,4vw,44px);-webkit-mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent);mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent)">
      <div class="cc-marquee-track"><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-score-223-crash-course.webp" alt="Step 3 pass with a 223: a student says the Step 3 crash course conveniently summed up the First Aid concepts" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-mock-exam-guidance.webp" alt="Step 3 pass: a student thanks their mentor for guidance on when to take the mock exams" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-phew.webp" alt="A student tells their mentor they passed Step 3" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-two-friends.webp" alt="Two students share in a group chat that they both passed Step 3" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/drishiti-280-step-2.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-272.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vamsi-step-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/jasmine-step-2-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/umar-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vucha-jyothika-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-and-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-3.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-5.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vyshnavi-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ali-step-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/rishab-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-11.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/shriya-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-baban.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/gehna-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/sweta-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/carmen-step-1-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/pukhraj-step-1-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ruchika-step-1-scored-xponential.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-12.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-p.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-score-223-crash-course.webp" alt="Step 3 pass with a 223: a student says the Step 3 crash course conveniently summed up the First Aid concepts" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-mock-exam-guidance.webp" alt="Step 3 pass: a student thanks their mentor for guidance on when to take the mock exams" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-phew.webp" alt="A student tells their mentor they passed Step 3" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-two-friends.webp" alt="Two students share in a group chat that they both passed Step 3" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/drishiti-280-step-2.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-272.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vamsi-step-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/jasmine-step-2-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/umar-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vucha-jyothika-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-and-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-3.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-5.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vyshnavi-step-2-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ali-step-2.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/rishab-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-11.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/shriya-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-baban.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/gehna-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/sweta-step-1-scored.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/carmen-step-1-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/pukhraj-step-1-scored.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ruchika-step-1-scored-xponential.jpg" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-12.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-p.png" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div>
      </div>
    </div>

    <div style="max-width:1080px;margin:clamp(32px,4vw,44px) auto 0;padding:0 clamp(20px,5vw,48px)">
      <div style="margin-top:clamp(30px,3.5vw,40px);text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Save my seat</span></a></div>
    </div>
  </section>
  </div>

  <section style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">The problem</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);line-height:1.14;letter-spacing:-0.02em;margin:0 auto;color:var(--uw-ink-900);max-width:30ch;text-align:center;text-wrap:pretty">Every year, brilliant doctors fail &amp; underperform on Step&nbsp;3 because they're over-prepared on fluff and under-prepared on what actually gets tested.</h2>

      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:clamp(34px,4vw,48px)">
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:14px">
          <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-surface);border:1px solid var(--uw-border);color:var(--uw-ink-400);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg></span>
          <p style="margin:0;font-size:15.5px;line-height:1.5;color:var(--uw-ink-700)">They grind through UWorld.</p>
        </div>
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:14px">
          <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-surface);border:1px solid var(--uw-border);color:var(--uw-ink-400);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg></span>
          <p style="margin:0;font-size:15.5px;line-height:1.5;color:var(--uw-ink-700)">They memorize First Aid cover to cover.</p>
        </div>
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:14px">
          <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-surface);border:1px solid var(--uw-border);color:var(--uw-ink-400);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M7 7h10M7 12h10M7 17h6"></path></svg></span>
          <p style="margin:0;font-size:15.5px;line-height:1.5;color:var(--uw-ink-700)">They drown in Anki.</p>
        </div>
      </div>

      <p style="text-align:center;font-family:var(--font-display);font-size:clamp(21px,2.4vw,28px);color:var(--uw-ink-900);margin:clamp(34px,4vw,46px) 0 clamp(22px,3vw,30px);letter-spacing:-0.01em">Yet on exam day?</p>

      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
        <div style="background:var(--uw-red-50);border:1px solid var(--uw-red-100);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:13px">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
          <p style="margin:0;font-size:16px;font-weight:500;line-height:1.4;color:var(--uw-ink-900)">They freeze.</p>
        </div>
        <div style="background:var(--uw-red-50);border:1px solid var(--uw-red-100);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:13px">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
          <p style="margin:0;font-size:16px;font-weight:500;line-height:1.4;color:var(--uw-ink-900)">They misread.</p>
        </div>
        <div style="background:var(--uw-red-50);border:1px solid var(--uw-red-100);border-radius:var(--r-lg);padding:22px 24px;display:flex;align-items:center;gap:13px">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
          <p style="margin:0;font-size:16px;font-weight:500;line-height:1.4;color:var(--uw-ink-900)">They fall for the traps.</p>
        </div>
      </div>

      <div style="position:relative;overflow:hidden;background:var(--uw-blue-700);border-radius:var(--r-xl);box-shadow:var(--shadow-lg);max-width:920px;margin:clamp(42px,5vw,64px) auto 0;padding:clamp(36px,4.8vw,64px) clamp(24px,4vw,56px);text-align:center">
        <div class="dot-tex" style="position:absolute;inset:0;opacity:.75"></div>
        <div style="position:relative;z-index:1">
          <p style="margin:0 auto;max-width:24ch;font-family:var(--font-display);font-weight:400;font-size:clamp(21px,2.7vw,33px);line-height:1.22;letter-spacing:-0.015em;color:rgba(255,255,255,.58)">Because high scores don't come with hours logged.</p>
          <p style="margin:10px 0 0;font-family:var(--font-display);font-weight:600;font-size:clamp(33px,5.1vw,64px);line-height:1.06;letter-spacing:-0.022em;color:#fff">They come with <span style="color:var(--uw-success-300)">PRECISION.</span></p>
          <div style="width:64px;height:1px;background:rgba(255,255,255,.22);margin:clamp(26px,3.2vw,36px) auto"></div>
          <p style="margin:0 auto;max-width:44ch;font-size:clamp(17px,1.85vw,21px);line-height:1.6;color:rgba(255,255,255,.82)">And precision comes from <b style="color:#fff;font-weight:600">high-yield focus</b>, <b style="color:#fff;font-weight:600">elite coaching</b>, and <b style="color:#fff;font-weight:600">battle-tested strategy</b>.</p>
          <p style="display:inline-block;margin:clamp(28px,3.4vw,38px) 0 0;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);border-radius:var(--r-md);padding:15px 26px;font-family:var(--font-display);font-size:clamp(19px,2.2vw,26px);font-weight:600;letter-spacing:-0.01em;line-height:1.3;color:#fff">That's exactly what these <?= $ccDays ?> days deliver.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="why" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1180px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Why this course works</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 clamp(32px,4vw,44px);color:var(--uw-ink-900);text-align:center">(when others don't)</h2>

      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px">
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polyline></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)"><?= $ccDays ?> days. <?= $ccE($ccHours) ?> hours. 0 fluff.</h3>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)">Every session laser-targets what NBME exam-writers love to test. If it's not high-yield, it's not in. Period.</p>
        </div>
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)">Rebuilt for the new Step 3 syllabus.</h3>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)">We rebuilt it line by line for the latest Step 3 updates &amp; trends, including the 2026 surge in nutrition, ethics, communication, quality improvement, and biostats.</p>
        </div>
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)">260+ scoring instructors.</h3>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)">You'll learn from doctors who've beaten the test at the highest level and reverse-engineered exactly how.</p>
        </div>
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 8-6 4 6 4V8Z"></path><rect width="14" height="12" x="2" y="6" rx="2"></rect></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)">Live. Interactive. No black boxes.</h3>
          <div style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)"><div>Every doubt cleared, every question answered live. You stay locked in, accountable, and coached every day of the course.</div></div>
        </div>
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path><circle cx="12" cy="12" r="10"></circle></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)">Question-powered teaching.</h3>
          <div style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)"><div>Integrated USMLE-style vignettes from minute one, so you train your knowledge and your test-taking at the same time.</div><div><br></div></div>
        </div>
        <div class="cc-hv-3" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v6h6"></path><path d="M21 12A9 9 0 0 0 6 5.3L3 8"></path><path d="M21 22v-6h-6"></path><path d="M3 12a9 9 0 0 0 15 6.7l3-2.7"></path></svg></div>
          <h3 style="margin:0 0 8px;font-family:var(--font-display);font-size:19px;font-weight:600;letter-spacing:-0.01em;color:var(--uw-ink-900)">The N+1 Teaching Method™</h3>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-600)">Each lesson stacks on the last so recall becomes automatic, and your Step 3 base carries straight into residency.</p>
        </div>
      </div>

      <div class="cc-founder" style="display:grid;grid-template-columns:.62fr 1.38fr;gap:clamp(24px,3.5vw,44px);align-items:center;background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-xl);box-shadow:var(--shadow-sm);padding:clamp(22px,3vw,34px);margin-top:18px">
        <div style="border-radius:var(--r-lg);overflow:hidden;border:1px solid var(--uw-border);box-shadow:var(--shadow-md)">
          <img src="/assets/step-3-crash-course-enrollment/step-1-crash-course-picture.jpg" alt="Dr. Manik Madaan" style="width:100%;display:block;aspect-ratio:1/1;object-fit:cover">
        </div>
        <div>
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg></div>
          <h3 style="margin:0 0 10px;font-family:var(--font-display);font-size:clamp(21px,2.3vw,27px);font-weight:600;letter-spacing:-0.015em;line-height:1.22;color:var(--uw-ink-900)">Built by the world's most-followed USMLE expert.</h3>
          <p style="margin:0;font-size:16px;line-height:1.62;color:var(--uw-ink-600);max-width:58ch">Dr. Manik Madaan scored 271 on Step&nbsp;3 and has helped 14,000+ USMLE aspirants hit scores they once thought were impossible. He designed every hour of this curriculum, and sessions are led by his expert team of 260+ Step 3 Instructors.</p>
        </div>
      </div>

      <div style="margin-top:clamp(30px,3.5vw,40px);text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Save my seat</span></a></div>
    </div>
  </section>


  <section style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Fits any stage of prep</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);line-height:1.16;letter-spacing:-0.02em;margin:0 auto clamp(32px,4vw,44px);color:var(--uw-ink-900);text-align:center;max-width:26ch;text-wrap:pretty">It fits any stage of prep, and the way you use it just shifts.</h2>
      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:28px 26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
            <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"></polygon><line x1="9" y1="3" x2="9" y2="18"></line><line x1="15" y1="6" x2="15" y2="21"></line></svg></span>
            <span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600);line-height:1.3">Early prep: your map</span>
          </div>
          <p style="margin:0;font-size:15px;line-height:1.65;color:var(--uw-ink-700)">Use it as your map. You see what's high-yield from day one, so when you open UWorld, First Aid, or Anki, you know exactly where to focus and what to skip.</p>
        </div>
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:28px 26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
            <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg></span>
            <span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600);line-height:1.3">Mid-prep: your cut</span>
          </div>
          <p style="margin:0;font-size:15px;line-height:1.65;color:var(--uw-ink-700)">Use it as your cut. Stop spreading thin across resources and concentrate on the 20% that's actually moving the needle.</p>
        </div>
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:28px 26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
            <span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center;flex:none"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg></span>
            <span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600);line-height:1.3">Final stretch: your revision</span>
          </div>
          <p style="margin:0;font-size:15px;line-height:1.65;color:var(--uw-ink-700)">Use it as your high-yield revision. <?= $ccE($ccHours) ?> hours to consolidate what matters and walk in sharp.</p>
        </div>
      </div>
    </div>
  </section>
    <section style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
      <div style="max-width:1080px;margin:0 auto">
        <div style="display:flex;justify-content:center;align-items:center;gap:9px;font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 3 20 12 6 21 6 3"></polygon></svg>Watch their stories</div>
        <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto clamp(30px,3.6vw,40px);color:var(--uw-ink-900);text-align:center;max-width:22ch">Hear it from students who got their score.</h2>
        <div class="cc-videos">
          <div class="cc-play" role="button" tabindex="0" data-vid="SmDKOptBIV4" data-title="Student video review" aria-label="Play student video review" style="position:relative;width:100%;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:9/16;cursor:pointer;display:block">
              <img src="https://i.ytimg.com/vi/SmDKOptBIV4/oardefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.12),rgba(0,0,0,.42))"></div>
              <div style="position:absolute;left:14px;bottom:14px;display:flex;align-items:center;gap:8px;font-family:var(--font-mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:#fff;background:rgba(0,0,0,.4);padding:5px 10px;border-radius:999px;backdrop-filter:blur(4px)"><span style="width:6px;height:6px;border-radius:50%;background:var(--uw-red-400)"></span>Short</div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </div>
          <div class="cc-play" role="button" tabindex="0" data-vid="pcQuFkFmnAE" data-title="Student video review" aria-label="Play student video review" style="position:relative;width:100%;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:9/16;cursor:pointer;display:block">
              <img src="https://i.ytimg.com/vi/pcQuFkFmnAE/oardefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.12),rgba(0,0,0,.42))"></div>
              <div style="position:absolute;left:14px;bottom:14px;display:flex;align-items:center;gap:8px;font-family:var(--font-mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:#fff;background:rgba(0,0,0,.4);padding:5px 10px;border-radius:999px;backdrop-filter:blur(4px)"><span style="width:6px;height:6px;border-radius:50%;background:var(--uw-red-400)"></span>Short</div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </div>
        <div class="cc-vid-land" style="display:flex;flex-direction:column;gap:18px">
          <div class="cc-play" role="button" tabindex="0" data-vid="5qnypeUipdE" data-title="Student video review" aria-label="Play student video review" style="position:relative;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:16/9;cursor:pointer;display:block">
              <img src="https://i.ytimg.com/vi/5qnypeUipdE/hqdefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.34))"></div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </div>
          <div class="cc-play" role="button" tabindex="0" data-vid="yljBSeYYx6s" data-title="Student video review" aria-label="Play student video review" style="position:relative;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:16/9;cursor:pointer;display:block">
              <img src="https://i.ytimg.com/vi/yljBSeYYx6s/hqdefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.34))"></div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </div>
        </div>
      </div>
      </div>
    </section>

  <section id="included" class="cc-offer" style="scroll-margin-top:36px;background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:780px;margin:0 auto;text-align:center">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px" class="cc-offer-eyebrow">Here's everything you get</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.3vw,40px);line-height:1.16;letter-spacing:-0.02em;margin:0 0 clamp(28px,3.4vw,36px);color:var(--uw-ink-900);text-wrap:pretty" class="cc-offer-h2">Inside the USMLE Wise Step&nbsp;3 High-Yield Crash Course</h2>
      <div class="cc-offer-card" style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-xl);box-shadow:var(--shadow-lg);overflow:hidden;text-align:left;display:flex;flex-direction:column">
        <div class="cc-offer-list" style="padding:clamp(22px,3.4vw,34px);display:flex;flex-direction:column;gap:2px">
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-800)"><?= $ccDays ?> days of live teaching, <?= $ccE($ccHours) ?> hours, covering every high-yield topic on the new Step 3 syllabus</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-800)">Lifetime access to every recording</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-800)">Live Q&amp;A after every topic. Mentors stay until the questions stop</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-800)">Basics covered, plus NBME-style vignettes worked live from hour one, with daily quizzes</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-900)"><b style="font-weight: 600;">BONUS:</b> 2026 Step 3 Rapid Review notes (worth $199) included FREE</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--uw-border)">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-900)"><b style="font-weight: 600;">BONUS:</b> Test-taking strategy course (worth $99) included FREE</span>
          </div>
          <div style="display:flex;gap:13px;align-items:flex-start;padding:14px 0">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
            <span style="font-size:15.5px;line-height:1.55;color:var(--uw-ink-800)">Private WhatsApp community with your cohort and mentors</span>
          </div>
        </div>
        <div id="offer" class="cc-offer-pay" style="scroll-margin-top:96px;background:var(--uw-blue-500);color:#fff;padding:clamp(24px,4vw,36px);position:relative;overflow:hidden">
          <div class="dot-tex" style="position:absolute;inset:0"></div>
          <div style="position:relative;z-index:1;max-width:440px;margin:0 auto;text-align:left">
            <?php if ($ccOpen): ?>
            <div class="cc-offer-label" style="font-size:12px;color:rgba(255,255,255,.72);text-transform:uppercase;letter-spacing:.14em;font-family:var(--font-mono);margin-bottom:8px">Yours today</div>
            <div class="cc-pay-row" style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:22px">
              <span id="cc-price" class="cc-offer-price" style="font-family:var(--font-display);font-size:clamp(56px,8vw,76px);font-weight:400;line-height:.95;letter-spacing:-0.02em">$499</span>
              <div class="cc-pay-side" style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;padding-bottom:6px">
                <s class="cc-offer-was" style="font-family:var(--font-display);font-size:24px;color:rgba(255,255,255,.55)">$999</s>
                <span id="cc-save" class="cc-pay-badge" style="background:var(--uw-success-300);color:var(--uw-ink-900);font-weight:600;font-size:14.5px;padding:7px 14px;border-radius:999px;white-space:nowrap">You save $500</span>
              </div>
            </div>
            <a data-checkout href="https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c" target="_blank" rel="noopener" style="display:block"><span class="btn btn--primary btn--xl" style="width:100%">Enroll now</span></a>
            <form id="cc-promo-form" class="cc-pay-form" novalidate style="display:flex;align-items:center;gap:6px;margin-top:16px;padding:5px 5px 5px 16px;border:1px solid rgba(255,255,255,.32);border-radius:var(--r-md);background:rgba(255,255,255,.08)">
              <input id="cc-promo" type="text" placeholder="Promo code" aria-label="Promo code" autocomplete="off" style="flex:1;min-width:0;height:40px;padding:0;border:0;background:transparent;color:#fff;font-family:var(--font-sans);font-size:15.5px;outline:none">
              <button class="cc-hv-4" type="submit" style="all:unset;box-sizing:border-box;height:40px;padding:0 20px;border-radius:6px;background:#fff;color:var(--uw-blue-700);font-weight:600;font-size:15px;cursor:pointer;flex:none;transition:background var(--dur-fast)">Apply</button>
            </form>
            <div id="cc-promo-msg" role="status" aria-live="polite" style="margin-top:10px;font-size:13.5px;"></div>
            <div class="cc-pay-note" style="display:flex;align-items:center;justify-content:center;gap:9px;margin-top:22px;font-size:14.5px;line-height:1.45;color:rgba(255,255,255,.9);text-wrap:pretty"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"></path><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle></svg><span>Get <b style="color:var(--uw-success-300);font-weight:600">$100 off</b> with code "<b style="font-family:var(--font-mono);font-weight:700;color:#fff;letter-spacing:.02em">STEP100</b>". First 200 students only.</span></div>
            <?php else: ?>
            <div class="cc-offer-label" style="font-size:12px;color:rgba(255,255,255,.72);text-transform:uppercase;letter-spacing:.14em;font-family:var(--font-mono);margin-bottom:8px">Next live cohort</div>
            <div style="font-family:var(--font-display);font-size:clamp(24px,3vw,30px);font-weight:600;line-height:1.2;color:#fff;margin:6px 0 10px"><?= $ccC['state'] === 'underway' ? 'The ' . $ccE($ccC['range']) . ' cohort is underway' : 'Dates to be announced' ?></div>
            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:rgba(255,255,255,.85)">Get a WhatsApp message the moment enrollment opens for the next Step 3 live cohort, or start the recorded course today.</p>
            <div style="display:flex;flex-direction:column;gap:10px">
              <a href="<?= $ccE(uwcc_notify_url('Step 3')) ?>" target="_blank" rel="noopener noreferrer"><span class="btn btn--primary btn--xl" style="width:100%">Notify me on WhatsApp</span></a>
              <a href="<?= $ccE(uwcc_page_url('step3', 'recorded')) ?>"><span class="btn btn--xl" style="width:100%;background:#fff;color:var(--uw-blue-700)">Start the recorded course</span></a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="background:var(--uw-success-50);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:900px;margin:0 auto">
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto clamp(32px,4vw,44px);color:var(--uw-ink-900);text-align:center;display:flex;align-items:center;justify-content:center;gap:14px"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg><span>The 2X guarantee</span></h2>
      <div class="cc-2" style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:clamp(24px,3vw,40px)">
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
            <span style="width:42px;height:42px;border-radius:50%;background:var(--uw-success-500);color:#fff;display:grid;place-items:center;font-family:var(--font-display);font-size:20px;font-weight:600;flex:none">1</span>
            <h3 style="margin:0;font-family:var(--font-sans);font-size:19px;font-weight:600;line-height:1.35;letter-spacing:-0.005em;color:var(--uw-ink-900);text-wrap:pretty">Decide after day 1 guarantee</h3>
          </div>
          <p style="margin:0;font-size:15.5px;line-height:1.62;color:var(--uw-ink-700)">Sit the first day. If you're not satisfied, email us and get your money back.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:clamp(24px,3vw,40px)">
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
            <span style="width:42px;height:42px;border-radius:50%;background:var(--uw-success-500);color:#fff;display:grid;place-items:center;font-family:var(--font-display);font-size:20px;font-weight:600;flex:none">2</span>
            <h3 style="margin:0;font-family:var(--font-sans);font-size:19px;font-weight:600;line-height:1.35;letter-spacing:-0.005em;color:var(--uw-ink-900);text-wrap:pretty">Pass, or your money back guarantee</h3>
          </div>
          <p style="margin:0;font-size:15.5px;line-height:1.62;color:var(--uw-ink-700)">Finish the course, sit your exam, and if you don't pass, send us your score report. We refund you in full.</p>
        </div>
      </div>
      <p style="text-align:center;font-family:var(--font-display);font-size:clamp(22px,2.6vw,30px);font-weight:400;font-style:italic;letter-spacing:-0.01em;color:var(--uw-success-700);margin:clamp(30px,3.6vw,40px) 0 0">Zero risk. Pure results.</p>
      <div style="margin-top:24px;text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Start risk-free</span></a></div>
    </div>
  </section>

  <section id="curriculum" style="background:var(--uw-blue-800);color:#fff;position:relative;overflow:hidden;padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.7"></div>
    <div style="position:relative;z-index:1;max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-300);margin-bottom:14px;text-align:center">Curriculum</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 10px;color:#fff;text-align:center"><?= $ccDays ?> days, <?= $ccE($ccDaily) ?> hours daily. All 22 Step 3 subjects covered.</h2>
      <p style="text-align:center;margin:0 0 clamp(32px,4vw,44px);font-family:var(--font-mono);font-size:13px;letter-spacing:.06em;color:rgba(255,255,255,.72)"><?= $ccE(uwcc_hours_text($ccDays * (float) $ccDaily)) ?> HOURS OF LIVE TEACHING, INCLUDING Q&amp;A</p>

      <div style="display:flex;flex-direction:column;gap:10px">
        <?php if ($ccPlan):
          // Icon for each subject (matched on its name); any other subject gets a book.
          $ccIcons = [
          'pediatrics' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><path d="M9 9h.01"></path><path d="M15 9h.01"></path></svg>',
          'gastrointestinal' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M7 21h10"></path><path d="M12 21a9 9 0 0 0 9-9H3a9 9 0 0 0 9 9Z"></path><path d="M11.38 12a2.4 2.4 0 0 1-.4-4.77 2.4 2.4 0 0 1 3.2-2.77 2.4 2.4 0 0 1 3.47-.63 2.4 2.4 0 0 1 3.37 3.37 2.4 2.4 0 0 1-1.1 3.7"></path></svg>',
          'general surgery' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="6" cy="6" r="3"></circle><path d="M8.12 8.12 12 12"></path><path d="M20 4 8.12 15.88"></path><circle cx="6" cy="18" r="3"></circle><path d="M14.8 14.8 20 20"></path></svg>',
          'screening and vaccination' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="m18 2 4 4"></path><path d="m17 7 3-3"></path><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"></path><path d="m9 11 4 4"></path><path d="m5 19-3 3"></path><path d="m14 4 6 6"></path></svg>',
          'obstetrics and gynecology' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M9 12h.01"></path><path d="M15 12h.01"></path><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"></path><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5S14.5 8 13 8c-.5 0-1-.2-1.4-.5"></path></svg>',
          'dermatology' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"></path><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"></path><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"></path></svg>',
          'neurology' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"></path><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"></path><path d="M15 13a4.5 4.5 0 0 1-3-4 4.5 4.5 0 0 1-3 4"></path></svg>',
          'musculoskeletal' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 0 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"></path></svg>',
          'cardiovascular' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"></path></svg>',
          'hematology and oncology' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>',
          'renal' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"></path></svg>',
          'endocrine' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M10 2v7.31"></path><path d="M14 9.3V1.99"></path><path d="M8.5 2h7"></path><path d="M14 9.3a6.5 6.5 0 1 1-4 0"></path><path d="M5.58 16.5h12.85"></path></svg>',
          'respiratory' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"></path><path d="M9.6 4.6A2 2 0 1 1 11 8H2"></path><path d="M12.6 19.4A2 2 0 1 0 14 16H2"></path></svg>',
          'psychiatry' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>',
          'ethics' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>',
          'biostatistics' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>',
          'nutrition' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.92 4.92 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"></path><path d="M10 2c1 .5 2 2 2 5"></path></svg>',
          'step 3 ccs cases' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect width="8" height="4" x="8" y="2" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>',
          'step 3 exclusive' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect width="8" height="4" x="8" y="2" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>',
          ];
          foreach ($ccPlan as $ccDay): ?>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day <?= (int) $ccDay['n'] ?></div><?php if ($ccStart): ?><div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.06em;color:rgba(255,255,255,.58);margin-top:4px;white-space:nowrap"><?= $ccE(strtoupper($ccDay['dateText'])) ?></div><?php endif; ?></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><?php foreach ($ccDay['subjects'] as [$ccName, $ccHrs]): $ccKey = preg_replace('/\s+/', ' ', str_replace('&', 'and', strtolower($ccName))); ?><span class="cc-subj" style="flex:<?= $ccE(uwcc_hours_text($ccHrs)) ?> 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><?= $ccIcons[$ccKey] ?? '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>' ?><?= $ccE($ccName) ?><b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap"><?= $ccE(uwcc_hours_text($ccHrs)) ?>h</b></span><?php endforeach; ?></div>
        </div>
        <?php endforeach; else: ?>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 1</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:2.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><path d="M9 9h.01"></path><path d="M15 9h.01"></path></svg>Pediatrics<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">2.5h</b></span><span class="cc-subj" style="flex:5.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M7 21h10"></path><path d="M12 21a9 9 0 0 0 9-9H3a9 9 0 0 0 9 9Z"></path><path d="M11.38 12a2.4 2.4 0 0 1-.4-4.77 2.4 2.4 0 0 1 3.2-2.77 2.4 2.4 0 0 1 3.47-.63 2.4 2.4 0 0 1 3.37 3.37 2.4 2.4 0 0 1-1.1 3.7"></path></svg>Gastrointestinal<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">5.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 2</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:6 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="6" cy="6" r="3"></circle><path d="M8.12 8.12 12 12"></path><path d="M20 4 8.12 15.88"></path><circle cx="6" cy="18" r="3"></circle><path d="M14.8 14.8 20 20"></path></svg>General surgery<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">6h</b></span><span class="cc-subj" style="flex:1.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="m18 2 4 4"></path><path d="m17 7 3-3"></path><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"></path><path d="m9 11 4 4"></path><path d="m5 19-3 3"></path><path d="m14 4 6 6"></path></svg>Screening and vaccination<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">1.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 3</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:5.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M9 12h.01"></path><path d="M15 12h.01"></path><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"></path><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5S14.5 8 13 8c-.5 0-1-.2-1.4-.5"></path></svg>Obstetrics and gynecology<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">5.5h</b></span><span class="cc-subj" style="flex:2.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"></path><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"></path><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"></path></svg>Dermatology<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">2.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 4</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"></path><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"></path><path d="M15 13a4.5 4.5 0 0 1-3-4 4.5 4.5 0 0 1-3 4"></path></svg>Neurology<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">5h</b></span><span class="cc-subj" style="flex:3 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 0 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"></path></svg>Musculoskeletal<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 5</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:4 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"></path></svg>Cardiovascular<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">4h</b></span><span class="cc-subj" style="flex:3.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>Hematology and oncology<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 6</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:4 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"></path></svg>Renal<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">4h</b></span><span class="cc-subj" style="flex:3.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M10 2v7.31"></path><path d="M14 9.3V1.99"></path><path d="M8.5 2h7"></path><path d="M14 9.3a6.5 6.5 0 1 1-4 0"></path><path d="M5.58 16.5h12.85"></path></svg>Endocrine<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 7</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:3.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"></path><path d="M9.6 4.6A2 2 0 1 1 11 8H2"></path><path d="M12.6 19.4A2 2 0 1 0 14 16H2"></path></svg>Respiratory<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3.5h</b></span><span class="cc-subj" style="flex:3.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>Psychiatry<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3.5h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 8</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:3.5 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>Ethics<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3.5h</b></span><span class="cc-subj" style="flex:2 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>Biostatistics<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">2h</b></span><span class="cc-subj" style="flex:2 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.92 4.92 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"></path><path d="M10 2c1 .5 2 2 2 5"></path></svg>Nutrition<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">2h</b></span></div>
        </div>
        <div class="cc-day" style="display:grid;grid-template-columns:150px 1fr;gap:22px;align-items:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:18px 22px">
          <div><div style="font-family:var(--font-display);font-size:21px;font-weight:600;line-height:1.1;color:#fff">Day 9</div></div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;min-width:0"><span class="cc-subj" style="flex:3 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect width="8" height="4" x="8" y="2" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>Step 3 CCS cases<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">3h</b></span><span class="cc-subj" style="flex:4 1 auto;min-width:0;display:flex;align-items:center;gap:9px;font-size:15px;line-height:1.3;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 16px 11px 14px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.72)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect width="8" height="4" x="8" y="2" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>Step 3 exclusive<b style="margin-left:auto;padding-left:12px;font-family:var(--font-mono);font-size:12.5px;font-weight:400;color:var(--uw-success-300);white-space:nowrap">4h</b></span></div>
        </div>
        <?php endif; ?>
      </div>

      <p style="display:flex;align-items:center;justify-content:center;gap:10px;margin:clamp(28px,3.4vw,38px) 0 0;font-size:15.5px;color:rgba(255,255,255,.8)">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>
        Every session is recorded, so a missed hour isn't a lost hour.
      </p>
    </div>
  </section>
  

  <section id="timing" style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:820px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Your timing</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto 28px;color:var(--uw-ink-900);text-align:center;max-width:26ch"><?= $ccStart ? 'Sessions start at ' . $ccE($ccC['startTime']) . ', every day.' : 'Sessions usually start at 7:00 AM Eastern, every day.' ?></h2>
      <?php if ($ccStart): ?>
      <div style="border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden">
        <table class="cc-tz" style="width:100%;border-collapse:collapse;font-size:15px">
          <thead>
            <tr>
              <th style="text-align:left;padding:15px 20px;background:var(--uw-bg);border-bottom:1px solid var(--uw-border)"></th>
              <th style="text-align:left;padding:15px 20px;background:var(--uw-bg);color:var(--uw-ink-500);font-family:var(--font-mono);font-weight:500;font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;border-bottom:1px solid var(--uw-border)">Starts</th>
              <th style="text-align:left;padding:15px 20px;background:var(--uw-bg);color:var(--uw-ink-500);font-family:var(--font-mono);font-weight:500;font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;border-bottom:1px solid var(--uw-border)">Ends</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach (uwcc_schedule_rows($ccC) as [$ccPlace, $ccFrom, $ccTo]): ?>
            <tr>
              <td style="padding:15px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border)"><?= $ccE($ccPlace) ?></td>
              <td style="padding:15px 20px;color:var(--uw-ink-700);border-bottom:1px solid var(--uw-border)"><?= $ccE($ccFrom) ?></td>
              <td style="padding:15px 20px;color:var(--uw-ink-700);border-bottom:1px solid var(--uw-border)"><?= $ccE($ccTo) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
      <div style="display:flex;justify-content:center;margin-top:clamp(32px,4vw,44px)">
        <a href="#offer"><span class="btn btn--primary btn--xl">Save my seat</span></a>
      </div>
    </div>
  </section>
    <section style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
      <div style="max-width:1080px;margin:0 auto">
        <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">In their own words</div>
        <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.2vw,40px);letter-spacing:-0.02em;margin:0 auto 8px;color:var(--uw-ink-900);text-align:center;max-width:24ch">We'll let the students talk.</h2>
        <p style="text-align:center;max-width:54ch;margin:0 auto 32px;font-size:16px;line-height:1.6;color:var(--uw-ink-500)">Sent to us after results day. Scroll to read them all.</p>
        <div class="cc-wall" style="max-height:660px;overflow-y:scroll;padding:20px 22px;border:1px solid var(--uw-border);border-radius:var(--r-xl);background:var(--uw-surface);box-shadow:var(--shadow-sm) inset">
          <div class="cc-wall-grid" style="display:flex;gap:14px;align-items:flex-start">
          <div class="cc-wall-col" style="flex:1;min-width:0;display:flex;flex-direction:column;gap:14px"><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-score-223-crash-course.webp" alt="Step 3 pass with a 223: a student says the Step 3 crash course conveniently summed up the First Aid concepts" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-two-friends.webp" alt="Two students share in a group chat that they both passed Step 3" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/drishiti-280-step-2.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/jasmine-step-2-scored.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-2.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-3.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/rishab-step-1-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-baban.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/carmen-step-1-scored.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ruchika-step-1-scored-xponential.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ishaan-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/saran-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-step-1-passed-nevada.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-2.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-7.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/rineeth-k-step-1-pass.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/joycine-matched-xponential.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/shameer-xponential.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-adavantage-step-1-review-2.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-review-universal.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/universal-review-12-1.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/buzzword-universal.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div></div>
          <div class="cc-wall-col" style="flex:1;min-width:0;display:flex;flex-direction:column;gap:14px"><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-phew.webp" alt="A student tells their mentor they passed Step 3" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-272.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/umar-step-2-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored-5.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vyshnavi-step-2-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-11.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/gehna-step-1-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/pukhraj-step-1-scored.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-p.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/matthew-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/mayank-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/farah-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-1.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-3.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/soumit-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/nidisaa-step-1-pass.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/andre-xponential.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/bunnny-gold-xponential.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-advantage-step-1-review.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/universal-review-12.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/usmle-mastery-step-1.jpeg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div></div>
          <div class="cc-wall-col" style="flex:1;min-width:0;display:flex;flex-direction:column;gap:14px"><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/shared-testimonials/coaching/step-3-pass-mock-exam-guidance.webp" alt="Step 3 pass: a student thanks their mentor for guidance on when to take the mock exams" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vamsi-step-2.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/vucha-jyothika-step-2-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-and-step-2-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-2-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/ali-step-2.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/shriya-step-1-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/sweta-step-1-scored.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-scored-12.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/kozak-step-1-passed.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/muhammad-baker-arain-step-1-passed.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/nihal-step-1-passed.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-manav.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-8.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/step-1-passed-9.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/nbme-classes.jpeg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/laura-xponential.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/usmle-xponential-and-high-intensity-learning.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-advantaged-2.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/xponential-universal-3.png" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/usmle-universal.jpeg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div><div style="break-inside:avoid;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step-3-crash-course-enrollment/damaian-free-class.jpg" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div></div>
        </div>
        </div>
      </div>
    </section>

  <section style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center"><?= $ccDays ?> days from now</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.4vw,44px);letter-spacing:-0.02em;margin:0 0 clamp(34px,4vw,52px);color:var(--uw-ink-900);text-align:center;text-wrap:balance">You're going to spend them either way.</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:clamp(16px,2.5vw,28px)">
        <div style="background:var(--uw-red-50);border:1px solid var(--uw-red-100);border-radius:var(--r-lg);padding:clamp(24px,3vw,34px)">
          <div style="font-size:17px;font-weight:600;color:var(--uw-red-600);margin-bottom:20px">Without this course</div>
          <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:16px">
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Still grinding broad, still unsure what actually matters.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Another weekend lost to low-yield material that won't show up.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">That same quiet worry every time you open a practice block.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-red-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Walking in hoping you studied the right things.</span></li>
          </ul>
        </div>
        <div style="background:var(--uw-blue-50);border:1px solid var(--uw-blue-100);border-radius:var(--r-lg);padding:clamp(24px,3vw,34px)">
          <div style="font-size:17px;font-weight:600;color:var(--uw-blue-700);margin-bottom:20px">With this course</div>
          <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:16px">
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Studying with a map, clear on exactly what to focus on and what to skip.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)"><?= $ccE($ccHours) ?> live hours spent only on what the USMLE actually tests.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Calm, steady focus from the first question to the last.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Walking in knowing what's coming, and passing.</span></li>
          </ul>
        </div>
      </div>
      <div style="display:flex;justify-content:center;margin-top:clamp(32px,4vw,44px)">
        <a href="#offer"><span class="btn btn--primary btn--xl">Save my seat</span></a>
      </div>
    </div>
  </section>

  <section id="sample" style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,90px) clamp(20px,5vw,48px)">
    <div style="max-width:680px;margin:0 auto;display:flex;flex-direction:column;align-items:center;text-align:center">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px">Free sample lesson</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);line-height:1.16;letter-spacing:-0.02em;margin:0 0 16px;color:var(--uw-ink-900);text-wrap:balance">See how we teach before you enroll.</h2>
      <p style="font-size:16.5px;line-height:1.62;color:var(--uw-ink-600);max-width:54ch;margin:0 0 28px;text-wrap:pretty">See one of our 260+ Step 3 mentors teach a high-yield Step 3 topic. You'll see how every lesson works USMLE-style questions and content together, from the first minute.</p>
      <a class="cc-hv-1" target="_blank" rel="noopener" href="https://api.whatsapp.com/send/?phone=19192015700&amp;text=Send+me+a+FREE+sample+lesson+of+Step+3+crash+course&amp;type=phone_number&amp;app_absent=0" style="display:inline-flex;align-items:center;gap:10px;background:#25D366;color:#fff;font-weight:600;font-size:15.5px;padding:14px 24px;border-radius:var(--r-md);box-shadow:var(--shadow-sm);transition:background var(--dur-fast)"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg><span>Request a free sample lesson</span></a>
      <p style="margin:14px 0 0;font-size:13.5px;color:var(--uw-ink-500)">We'll send it to you on WhatsApp.</p>
    </div>
  </section>

  <section id="faq" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:840px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Questions, answered</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.4vw,44px);letter-spacing:-0.02em;margin:0 0 clamp(34px,4vw,52px);color:var(--uw-ink-900);text-align:center">Frequently asked questions</h2>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Format and access</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn is-open" aria-expanded="true" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is this live or self-paced?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">–</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch">It's live. <?= $ccDays ?> days on Zoom, <?= $ccStart ? $ccE($ccC['range']) . ', ' : '' ?>with Q&amp;A after every topic. Every session is also recorded and added to your library the same day, with lifetime access, so a missed hour isn't a lost hour.</div>
            </div>
          </div>
        </div>
        <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Fit and outcomes</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is <?= $ccAn ?> <?= $ccDays ?>-day live crash course really worth it for 2026?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. <?= $ccE($ccHours) ?> live hours go straight at what the new Step 3 syllabus actually tests, so you close the highest-yield gaps fast instead of spending weeks re-reading everything.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Can a crash course really move my readiness that much?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">For most students, yes. Students routinely report 20 to 40 point jumps on their practice NBMEs, roughly twice the progress of studying solo. Your results depend on where you start and the work you put in.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is this better for first-timers or retakers?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Both. First-timers get a clean high-yield map. Retakers get the usual leak points fixed: pacing, elimination under pressure, and ethics items.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What do students actually walk away with?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Faster reading, sharper elimination, fewer careless errors, and a calmer test day.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Does it help with anxiety, timing, and decision-making?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">It does. We drill pacing so you finish blocks on time, and you practice a fixed decision process for the tie-breaker items that usually eat your clock.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Will this help me prepare for the CCSE?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. The CCSE is built from the same clinical content and question style as Step 3, so the vignettes, frameworks, and pacing you drill here carry straight over.</div>
            </div>
          </div>
        </div>
        <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">What changed in 2026, and how we handle it</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What actually changed on Step 3 in 2026?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">The syllabus was updated, and the course was rebuilt line by line against it. We walk through exactly what moved, what got more weight, and what you can safely spend less time on, so your study plan matches the exam you'll actually sit.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Does this cover nutrition topics?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. Nutrition has its own dedicated block in the curriculum.</div>
            </div>
          </div>
        </div>
        <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Teaching engine and method</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">How does question-powered teaching work?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">We teach through USMLE-style vignettes from minute one. You learn the idea, solve a question, then take apart the logic and drill the variations until it sticks.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What's the N+1 method?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">You never learn a topic just once. You stack a slightly harder layer on top of what you just mastered, so recall stays active and moves into long-term memory.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">How do you keep it from leaking back out of my head?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Stacked repetition, mixed-topic mini-sets, and daily quizzes keep everything active, and you build your own one-page frameworks as you go.</div>
            </div>
          </div>
        </div>
        <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Instructors, materials, and access</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Who teaches this, and what are their scores?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Every mentor scored 260+ on Step 3. The team is coordinated by Dr. Manik Madaan, who scored 271 on Step 3 and has helped 14,000+ USMLE aspirants.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do I get recordings and downloadable materials?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. Lifetime access to every recording, plus the 2026 Step 3 Rapid Review notes and the test-taking strategy course, both included free.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do I need any other resources?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Just your preferred QBank, like UWorld or Amboss. Keep it, and use the course to decide what to actually memorize and how to apply it under time.</div>
            </div>
          </div>
        </div>
        <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Logistics</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What's the guarantee?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Two guarantees. Sit the first day, and if you're not satisfied, email us for your money back. Or finish the course, sit your exam, and if you don't pass, send us your score report for a full refund.</div>
            </div>
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
              <button type="button" class="cc-faq-btn" aria-expanded="false" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">The timing is brutal from my time zone. Can I still do this?</span>
                <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
              </button>
              <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. Plenty of students join part of each day live and watch the rest on recording. You keep the WhatsApp community either way, so your questions still get answered.</div>
            </div>
          </div>
        </div>
    </div>
  </section>

  <section id="contact" style="background:var(--uw-blue-800);color:#fff;position:relative;overflow:hidden;padding:clamp(60px,7.5vw,100px) clamp(20px,5vw,48px)">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.6"></div>
    <div style="position:relative;z-index:1;max-width:800px;margin:0 auto;text-align:center">
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.8vw,46px);line-height:1.16;letter-spacing:-0.02em;margin:0 0 24px;color:#fff;text-wrap:pretty">The new Step&nbsp;3 syllabus is <span style="font-style:italic;color:var(--uw-blue-100)">already live.</span></h2>
      <p style="font-size:clamp(16.5px,1.7vw,19px);line-height:1.62;color:rgba(255,255,255,.82);margin:0 auto 18px;max-width:58ch">Every week on old material is a week training for an exam that doesn't exist anymore.</p>
      <p style="font-size:clamp(16.5px,1.7vw,19px);line-height:1.62;color:rgba(255,255,255,.82);margin:0 auto;max-width:58ch"><?= $ccDays ?> days from now, you either walk in hoping you studied the right things, or you walk in knowing what's coming.</p>
      <div style="height:clamp(30px,3.8vw,44px)"></div>
      <a href="#offer"><span class="btn btn--primary btn--xl">Save my seat</span></a>
    </div>
  </section>

  <section id="whatsapp" style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,90px) clamp(20px,5vw,48px)">
    <div style="max-width:680px;margin:0 auto;text-align:center">
      <span style="width:56px;height:56px;border-radius:50%;background:rgba(37,211,102,.12);display:inline-grid;place-items:center;margin-bottom:20px"><svg width="28" height="28" viewBox="0 0 24 24" fill="#25D366"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg></span>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.3vw,40px);letter-spacing:-0.02em;line-height:1.16;margin:0 0 14px;color:var(--uw-ink-900)">Have questions?</h2>
      <p style="font-size:16.5px;line-height:1.62;color:var(--uw-ink-600);max-width:46ch;margin:0 auto 28px">Message our team on WhatsApp and get a straight answer about the course, your timeline, or your score goal.</p>
      <a class="cc-hv-1" target="_blank" rel="noopener" href="https://api.whatsapp.com/send/?phone=19192015700&amp;text=I+have+a+question+about+the+Step+3+live+crash+course&amp;type=phone_number&amp;app_absent=0" style="display:inline-flex;align-items:center;gap:11px;background:#25D366;color:#fff;font-weight:600;font-size:16px;padding:15px 26px;border-radius:var(--r-md);box-shadow:var(--shadow-sm);transition:background var(--dur-fast)">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
        Chat on WhatsApp
      </a>
    </div>
  </section>

</div>

<script>
(function () {
  // Stat count-up on scroll-into-view.
  if (!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
    var nums = document.querySelectorAll('.cc-stat-num');
    if (nums.length && 'IntersectionObserver' in window) {
      var ease = function (t) { return 1 - Math.pow(1 - t, 3); };
      var fmt = function (v, comma) { return comma ? Number(v.toFixed(0)).toLocaleString('en-US') : v.toFixed(0); };
      var run = function (el) {
        if (el._done) return;
        el._done = true;
        var to = parseFloat(el.getAttribute('data-cu-to'));
        var to2 = el.getAttribute('data-cu-to2') ? parseFloat(el.getAttribute('data-cu-to2')) : null;
        var sep = el.getAttribute('data-cu-sep') || '';
        var finalTxt = el.getAttribute('data-cu-final') || null;
        var suf = el.getAttribute('data-cu-suf') || '';
        var comma = el.getAttribute('data-cu-comma') === '1';
        var start = performance.now();
        var tick = function (now) {
          var p = Math.min((now - start) / 1500, 1);
          var e = ease(p);
          if (p >= 1 && finalTxt) {
            el.textContent = finalTxt;
          } else {
            var out = fmt(to * e, comma);
            if (to2 != null) out += sep + fmt(to2 * e, comma);
            el.textContent = out + suf;
          }
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
      };
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { run(en.target); io.unobserve(en.target); }
        });
      }, { threshold: 0.5 });
      nums.forEach(function (n) { io.observe(n); });
    }
  }

  // Hero fit: keep the hero image + CTA inside the first screen, and offset the jump
  // targets below the sticky nav. Every "Enroll now" / "Save my seat" CTA targets #offer,
  // which is the price + promo panel (with a sliver of the benefit list showing above it),
  // except that the click handler below sends every CTA to all of #included (any screen size).
  // #included is the benefit list itself, also reached from the "What you get" links.
  function fitHero() {
    var nav = document.querySelector('.cc-nav');
    if (nav) {
      var navH = nav.getBoundingClientRect().height;
      var offer = document.getElementById('offer');
      if (offer) offer.style.setProperty('scroll-margin-top', Math.ceil(navH + 24) + 'px', 'important');
      var included = document.getElementById('included');
      if (included) {
        var pad = parseFloat(getComputedStyle(included).paddingTop) || 0;
        included.style.setProperty('scroll-margin-top', Math.max(0, Math.ceil(navH - pad + 10)) + 'px', 'important');
      }
    }
    var media = document.querySelector('.cc-hero-media');
    var img = media && media.querySelector('a');
    var cta = document.querySelector('.cc-hero-cta');
    if (!media || !img || !cta) return;
    media.style.setProperty('max-width', '720px', 'important');
    var ctaBottom = cta.getBoundingClientRect().bottom + window.scrollY;
    var imgH = img.getBoundingClientRect().height;
    var overflow = ctaBottom + 20 - window.innerHeight;
    if (overflow <= 0) return;
    var col = media.parentElement.clientWidth - 40;
    var floor = window.innerWidth <= 560 ? Math.min(col, 300) : 360;
    var w = Math.max(floor, ((imgH - overflow) * 16) / 9);
    media.style.setProperty('max-width', Math.round(w) + 'px', 'important');
  }
  window.addEventListener('resize', fitHero);
  [0, 150, 600, 1500].forEach(function (t) { setTimeout(fitHero, t); });
  var heroImg = document.querySelector('.cc-hero-media img');
  if (heroImg && !heroImg.complete) heroImg.addEventListener('load', fitHero, { once: true });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitHero);

  // All screen sizes: EVERY enroll CTA (any #offer link) lands on the whole "Inside the ... Crash
  // Course" section, heading + benefit list + price card, instead of jumping straight to the
  // price panel. The href stays "#offer" on purpose: js/uw-track.js counts that as enroll_click,
  // and this handler does not stop propagation. The scroll position is computed here (eyebrow
  // 16px under the sticky nav) rather than via scroll-margin, because styles.css also sets
  // html { scroll-padding-top: 32px }, which would push the section down and cut off the price card.
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href="#offer"]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var included = document.getElementById('included');
    var nav = document.querySelector('.cc-nav');
    if (!included || !nav) return;
    var navH = nav.getBoundingClientRect().height;
    e.preventDefault();
    var pad = parseFloat(getComputedStyle(included).paddingTop) || 0;
    window.scrollTo({ top: Math.max(0, included.getBoundingClientRect().top + window.scrollY + pad - navH - 16) });
  });

  // Promo code: STEP100 takes $100 off and pre-fills the code at Stripe checkout.
  var STRIPE = 'https://buy.stripe.com/eVq9AUe5sfTDbx6604es03c';
  var form = document.getElementById('cc-promo-form');
  var promoInput = document.getElementById('cc-promo');
  var promoMsg = document.getElementById('cc-promo-msg');
  var priceEl = document.getElementById('cc-price');
  var saveEl = document.getElementById('cc-save');
  function setApplied(on) {
    if (priceEl) priceEl.textContent = on ? '$399' : '$499';
    if (saveEl) saveEl.textContent = 'You save ' + (on ? '$600' : '$500');
    var url = on ? STRIPE + '?prefilled_promo_code=STEP100' : STRIPE;
    document.querySelectorAll('[data-checkout]').forEach(function (a) { a.setAttribute('href', url); });
  }
  function say(text, color) {
    if (!promoMsg) return;
    promoMsg.textContent = text;
    promoMsg.style.color = color;
  }
  if (form && promoInput) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var code = promoInput.value.trim().toUpperCase();
      if (code === 'STEP100') { setApplied(true); say('STEP100 applied. You save $100.', 'var(--uw-success-300)'); }
      else { setApplied(false); say(code ? "That code isn't valid." : 'Enter a promo code.', 'var(--uw-red-200)'); }
    });
    promoInput.addEventListener('input', function () { say('', ''); });
  }

  // FAQ accordion: one open at a time, +/- sign.
  var btns = document.querySelectorAll('.cc-faq-btn');
  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var wasOpen = btn.classList.contains('is-open');
      btns.forEach(function (b) {
        b.classList.remove('is-open');
        b.setAttribute('aria-expanded', 'false');
        b.querySelector('.cc-faq-sign').innerHTML = '+';
        var a = b.parentElement.querySelector('.cc-faq-a');
        if (a) a.style.display = 'none';
      });
      if (!wasOpen) {
        btn.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        btn.querySelector('.cc-faq-sign').innerHTML = '–';
        var ans = btn.parentElement.querySelector('.cc-faq-a');
        if (ans) ans.style.display = '';
      }
    });
  });

  // Click-to-play YouTube embeds: swaps the thumbnail for a playing iframe in place,
  // instead of sending the visitor to youtube.com.
  function playVideo(el) {
    var id = el.getAttribute('data-vid');
    var title = el.getAttribute('data-title') || 'USMLE Wise video';
    if (!id || el.__played) return;
    el.__played = true;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0';
    iframe.title = title;
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;display:block';
    el.innerHTML = '';
    el.appendChild(iframe);
  }
  document.querySelectorAll('.cc-play').forEach(function (el) {
    el.addEventListener('click', function () { playVideo(el); });
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); playVideo(el); }
    });
  });
})();
</script>

<!-- ============== STANDALONE FOOTER (in-page links + legal only) ============== -->
<footer class="msp-foot">
  <div class="msp-wrap">
    <div class="msp-foot__top">
      <div class="msp-foot__brand-col">
        <span class="msp-brand" aria-label="USMLE Wise">
          <img src="/assets/usmle-design-system/assets/Logo-Horizontal-Dark.svg" alt="USMLE Wise" height="36" />
        </span>
        <p>Guiding international medical graduates from USMLE to Match Day.</p>
      </div>
      <nav class="msp-foot__nav" aria-label="Footer navigation">
        <div class="msp-foot__nav-group">
          <span class="msp-foot__nav-label">This Page</span>
          <a href="#why">Why It Works</a>
          <a href="#curriculum">Curriculum</a>
          <a href="#timing">Timing</a>
        </div>
        <div class="msp-foot__nav-group">
          <span class="msp-foot__nav-label">&nbsp;</span>
          <a href="#included">What You Get</a>
          <a href="#faq">FAQ</a>
          <a href="#whatsapp">Contact</a>
        </div>
        <div class="msp-foot__nav-group">
          <span class="msp-foot__nav-label">Legal</span>
          <a href="/legal">Legal &amp; Policies</a>
        </div>
      </nav>
    </div>
    <div class="msp-foot__bottom">
      <div class="msp-foot__social">
        <a href="https://www.instagram.com/usmle_wise/" class="msp-foot__social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
          <i data-lucide="instagram" width="18" height="18"></i>
        </a>
        <a href="https://www.facebook.com/profile.php?id=61579260924818" class="msp-foot__social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
          <i data-lucide="facebook" width="18" height="18"></i>
        </a>
        <a href="https://www.linkedin.com/company/usmle-wise/" class="msp-foot__social-link" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
          <i data-lucide="linkedin" width="18" height="18"></i>
        </a>
        <!--email_off--><a href="mailto:support@usmlewise.com" class="msp-foot__social-link" aria-label="Email us">
          <i data-lucide="mail" width="18" height="18"></i>
        </a><!--/email_off-->
        <a href="https://wa.me/19192015700" class="msp-foot__social-link" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
          </svg>
        </a>
        <a href="https://www.tiktok.com/@usmle_wise" class="msp-foot__social-link" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.19 8.19 0 004.79 1.54V6.79a4.85 4.85 0 01-1.02-.1z"/>
          </svg>
        </a>
        <a href="https://www.youtube.com/@usmlewise" class="msp-foot__social-link" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
          <i data-lucide="youtube" width="18" height="18"></i>
        </a>
      </div>
      <small>&copy; 2026 USMLE Wise. Not endorsed by or affiliated with the NBME or the USMLE program.</small>
    </div>
  </div>
</footer>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/course-pay.php'; ?>
<?php $whatsappMessage = 'I have a question about the Step 3 Crash Course.'; include $_SERVER['DOCUMENT_ROOT'] . '/partials/whatsapp-float.php'; ?>

</body>
</html>
