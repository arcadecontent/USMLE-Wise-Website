<?php
$styles_v = @filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/usmle-design-system/styles.css') ?: '1';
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
<title>Step 1 High Yield Crash Course | USMLE Wise</title>
<meta name="description" content="USMLE Step 1 High Yield Crash Course by USMLE Wise — a focused 10-day recorded program to help IMGs review high-yield content and prepare efficiently for Step 1." />
<!-- Standalone ad/campaign landing page: kept out of the sitemap and out of the
     index so it doesn't compete with /step-1-high-yield-crash-course in search. -->
<meta name="robots" content="noindex, follow" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Step 1 High Yield Crash Course | USMLE Wise" />
<meta property="og:description" content="Pass USMLE Step 1 on your first and only attempt, in 10 focused days." />
<meta property="og:url" content="https://usmlewise.com/step-1-crash-course-landing" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" /></noscript>
<link rel="preload" as="image" href="/assets/step1-crash-course/step1-crash-course-image.jpg" fetchpriority="high" />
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
<!-- mobile-nav.js is intentionally not loaded: it builds the hamburger + off-canvas
     drawer, and this landing page shows only the logo and the CTA on narrow screens. -->
<script src="/js/uw-track.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/uw-track.js') ?: '1'; ?>" defer></script>
<style>

  .cc { font-family: var(--font-sans); color: var(--uw-ink-800); background: var(--uw-surface); -webkit-font-smoothing: antialiased; }
  .cc em { font-style: italic; color: var(--uw-red-500); }
  .cc a { color: inherit; text-decoration: none; }
  .cc img { max-width: 100%; }
  .cc ::selection { background: var(--uw-blue-100); }
  .cc .dot-tex { background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px); background-size: 18px 18px; }
  .cc { overflow-x: hidden; }
  .cc-mobilebar { display: none; }
  @media (max-width: 1024px) {
    .cc-results { grid-template-columns: repeat(3,1fr) !important; }
  }
  @media (max-width: 880px) {
    .cc-hero, .cc-story, .cc-contact, .cc-2, .cc-curric, .cc-duality { grid-template-columns: 1fr !important; }
    .cc-3 { grid-template-columns: repeat(2,1fr) !important; }
    .cc-wa { columns: 2 !important; }
    .cc-story-photo { position: static !important; max-width: 420px; }
    .cc { padding-bottom: 78px; }
    .cc-mobilebar { display: flex !important; }
  }
  @media (max-width: 560px) {
    .cc-3 { grid-template-columns: 1fr !important; }
    .cc-results { grid-template-columns: repeat(2,1fr) !important; }
    .cc-wa { columns: 1 !important; }
    .cc-formrow { grid-template-columns: 1fr !important; }
    .cc-hero { gap: 26px !important; }
  }
  @keyframes cc-marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
  .cc-marquee-track { display: flex; gap: 18px; width: max-content; animation: cc-marquee 60s linear infinite; }
  .cc-marquee-mask:hover .cc-marquee-track { animation-play-state: paused; }
  @media (prefers-reduced-motion: reduce) { .cc-marquee-track { animation: none; } }
  @media (max-width: 700px) { .cc-marquee-track { animation-duration: 42s; } }
  .cc-wall { scrollbar-width: thin; scrollbar-color: var(--uw-blue-300) var(--uw-blue-50); }
  .cc-wall::-webkit-scrollbar { width: 11px; }
  .cc-wall::-webkit-scrollbar-track { background: var(--uw-blue-50); border-radius: 999px; }
  .cc-wall::-webkit-scrollbar-thumb { background: var(--uw-blue-300); border-radius: 999px; border: 2px solid var(--uw-blue-50); }
  .cc-wall::-webkit-scrollbar-thumb:hover { background: var(--uw-blue-500); }
  @media (max-width: 880px) { .cc-wall-grid { columns: 2 !important; } }
  @media (max-width: 560px) { .cc-wall-grid { columns: 1 !important; } }
  .cc-videos { display: grid; grid-template-columns: 0.92fr 1.4fr; gap: 18px; align-items: stretch; }
  @media (max-width: 820px) { .cc-videos { grid-template-columns: 1fr !important; } .cc-short-wrap { max-width: 340px; margin: 0 auto; } }
  /* Video review lightbox. The review thumbnails used to be plain links that
     sent the visitor to youtube.com in a new tab; they now play in this modal. */
  .cc-video-modal { position: fixed; inset: 0; z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .cc-video-modal[hidden] { display: none; }
  .cc-video-modal__backdrop { position: absolute; inset: 0; background: rgba(10, 12, 20, .82); }
  .cc-video-modal__dialog { position: relative; width: 100%; max-width: 900px; }
  .cc-video-modal__frame { position: relative; width: 100%; aspect-ratio: 16/9; background: #000; border-radius: var(--r-lg); overflow: hidden; box-shadow: var(--shadow-lg); }
  .cc-video-modal__frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
  /* Shorts are 9/16 — cap the dialog width so the tall frame still fits the viewport. */
  .cc-video-modal--portrait .cc-video-modal__dialog { max-width: min(420px, calc((100vh - 120px) * 9 / 16)); }
  .cc-video-modal--portrait .cc-video-modal__frame { aspect-ratio: 9/16; }
  .cc-video-modal__close { position: absolute; top: -44px; right: 0; width: 36px; height: 36px; border-radius: 50%; border: 0; background: rgba(255,255,255,.14); color: #fff; font-size: 24px; line-height: 1; cursor: pointer; display: grid; place-items: center; }
  .cc-video-modal__close:hover { background: rgba(255,255,255,.26); }
  .cc-cmp-cards { display: none; }
  @media (max-width: 760px) {
    .cc-cmp-table { display: none !important; }
    .cc-cmp-cards { display: flex !important; }
  }

.ccx-h1:hover { transform:translateY(-3px);box-shadow:var(--shadow-md) }
.ccx-h2:hover { background:var(--uw-red-600) }
.ccx-f1:focus { border-color:var(--uw-blue-400);box-shadow:0 0 0 3px var(--uw-blue-100) }
.cc-faq-btn:hover { background: var(--uw-ink-75); }
/* Frosted-glass header (matches the home page's scrolled state) — this page has no scroll-based toggle, so it's always on */
.msp-nav { background: rgba(252,252,251,.9); -webkit-backdrop-filter: saturate(180%) blur(12px); backdrop-filter: saturate(180%) blur(12px); border-bottom-color: var(--uw-border); box-shadow: var(--shadow-sm); }
/* Standalone landing page: fewer footer nav columns than the site-wide footer
   this was copied from, so space-between leaves a large gap. */
.msp-foot__top { justify-content: flex-start; gap: clamp(48px, 8vw, 120px); }
/* WhatsApp header CTA */
.cc-wa-btn { background: #25D366; color: #fff; font-weight: 600; box-shadow: var(--shadow-sm); }
.cc-wa-btn:hover, .cc-wa-btn:focus-visible { background: #1EBE5A; color: #fff; box-shadow: var(--shadow-md); }
/* Narrow screens: no menu at all (mobile-nav.js is deliberately not loaded on this
   page), so the header is just the logo and the CTA. match.css hides .msp-nav__cta
   under 560px for the site-wide nav — here it is the only thing in the header, so
   keep it visible. The label stays full-length at every width, so the logo is the
   part that gives: it scales down rather than letting the CTA wrap or truncate. */
@media (max-width: 560px) {
  .msp-nav__cta { display: inline-flex; flex: none; padding: 10px 14px; font-size: 13px; gap: 7px; }
  .msp-nav__inner { gap: 10px; }
  .msp-brand { min-width: 0; flex: 0 1 auto; }
  .msp-brand img { height: auto; width: 100%; max-width: 128px; }
}
</style>
</head>
<body>

<!-- announcement -->
<div style="background:var(--uw-blue-900);color:#fff;text-align:center;font-size:13px;letter-spacing:.01em;padding:9px 16px">
  <span style="opacity:.7">Today —</span>&nbsp; <s style="opacity:.5">$999</s> <b style="color:var(--uw-success-300)">$199</b> <span style="opacity:.7">one time. Lifetime access.</span>
</div>

<!-- ============== MINIMAL LANDING HEADER (in-page section links only — standalone page) ============== -->
<header class="msp-nav" id="mspNav">
  <div class="msp-wrap msp-nav__inner">
    <span class="msp-brand" aria-label="USMLE Wise">
      <img src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" height="36" />
    </span>
    <nav class="msp-nav__links" aria-label="Page sections">
      <a href="#why">Why It Works</a>
      <a href="#curriculum">Curriculum</a>
      <a href="#reviews">Reviews</a>
      <a href="#offer">Pricing</a>
      <a href="#faq">FAQ</a>
    </nav>
    <a class="btn msp-nav__cta cc-wa-btn" href="https://wa.me/19192015700?text=I%20am%20interested%20in%20step%201%20crash%20course%20free%20preview" target="_blank" rel="noopener noreferrer">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
      Request Free Preview
    </a>
  </div>
</header>

<main id="top" class="cc">

  <!-- HERO -->
  

  <!-- RESULTS BAR -->
  <header style="position:relative;overflow:hidden;background:radial-gradient(1000px 520px at 88% -8%, var(--uw-blue-50), transparent), var(--uw-surface)">
    <section class="cc-hero" style="max-width:920px;margin:0 auto;display:flex;flex-direction:column;align-items:center;text-align:center;padding:clamp(44px,6vw,84px) clamp(20px,5vw,48px)">
      

      <h1 style="font-family:var(--font-display);font-weight:400;font-size:clamp(34px,4.8vw,62px);line-height:1.05;letter-spacing:-0.025em;margin:0;color:var(--uw-ink-900);max-width:18ch">Pass USMLE Step&nbsp;1 on your first and only attempt, in <em>10 focused days</em>.</h1>

      <p style="font-size:clamp(17px,1.55vw,20px);line-height:1.6;color:var(--uw-ink-600);max-width:58ch;margin:22px auto 0">You'll learn straight from a team of 270+ Step&nbsp;2 scorers, with everything rebuilt for the Updated 2026 Step&nbsp;1 Syllabus. And if you finish the course but still don't pass, you get your money back.</p>

      <!-- VSL video -->
      <div style="position:relative;width:100%;max-width:720px;margin:clamp(34px,4vw,48px) auto 0">
        <a href="#offer" style="display:block;position:relative;border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-xl);aspect-ratio:16/9;border:1px solid var(--uw-border)">
          <img src="/assets/step1-crash-course/step1-crash-course-image.jpg" alt="USMLE Step 1 Ultra High-Yield Crash Course" style="width:100%;height:100%;object-fit:cover;display:block">
          <span style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(15,18,51,0) 45%,rgba(15,18,51,.4))"></span>
        </a>
        <div style="position:absolute;right:-12px;bottom:-16px;width:94px;height:94px;border-radius:50%;background:var(--uw-surface);box-shadow:var(--shadow-lg);display:grid;place-items:center;text-align:center;border:1px solid var(--uw-border);transform:rotate(-8deg)">
          <div style="line-height:1.1">
            <div style="font-family:var(--font-display);font-weight:600;font-size:20px;color:var(--uw-red-500)">100%</div>
            <div style="font-size:9px;letter-spacing:.08em;text-transform:uppercase;font-family:var(--font-mono);color:var(--uw-ink-600)">Pass<br>guarantee</div>
          </div>
        </div>
      </div>

      <!-- price + CTA -->
      <div style="display:flex;align-items:baseline;justify-content:center;gap:12px;margin:clamp(38px,4.5vw,52px) 0 6px">
        <s style="font-family:var(--font-display);font-size:30px;color:var(--uw-ink-400);text-decoration-thickness:2px">$999</s>
        <span style="font-family:var(--font-display);font-size:clamp(46px,6vw,60px);font-weight:600;line-height:.9;color:var(--uw-ink-900)">$199</span>
      </div>
      <div style="font-size:13px;line-height:1.4;color:var(--uw-ink-500);margin-bottom:24px">One time · Lifetime access</div>

      <a href="#offer"><span class="btn btn--primary btn--xl">Enroll Now</span></a>
    </section>
  </header><section style="background:var(--uw-blue-700);color:#fff;position:relative;overflow:hidden">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.8"></div>
    <div class="cc-results" style="position:relative;z-index:1;max-width:1180px;margin:0 auto;padding:clamp(36px,4vw,52px) clamp(20px,5vw,48px);display:grid;grid-template-columns:repeat(6,1fr);gap:32px 24px">
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1;color:var(--uw-success-300)">99.3%</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Pass rate</div></div>
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">17,000+</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Students trained</div></div>
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">270+</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Instructor USMLE Step 2 score</div></div>
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">20–40</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Point jumps on practice NBMEs</div></div>
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-300)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1;color:var(--uw-success-300)">100%</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Pass guarantee</div></div>
      <div style="text-align:center"><div style="display:flex;justify-content:center;margin-bottom:12px"><span style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.1);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polyline></svg></span></div><div style="font-family:var(--font-display);font-weight:600;font-size:clamp(28px,3vw,40px);line-height:1">2x</div><div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:8px;line-height:1.4">Faster score gains vs. months of self-study</div></div>
    </div>
  </section>

  <!-- PROBLEM -->
  <section style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">The real problem</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);line-height:1.1;letter-spacing:-0.02em;margin:0 auto 24px;color:var(--uw-ink-900);max-width:26ch;text-align:center">Every year, brilliant med students fail Step&nbsp;1, and it's usually not because they didn't work hard.</h2>
      
      <p style="max-width:64ch;margin:0 auto;font-size:17px;line-height:1.65;color:var(--uw-ink-600);text-align:center">They grind through UWorld, memorize First Aid cover to cover, and drown in Anki decks and random PDFs.&nbsp;Then test day comes. They can't recall the facts they crammed for weeks. The look-alike answer choices blur into each other. And biostats and ethics quietly take the points they can't afford to lose.</p><p style="max-width:48ch;margin:18px auto 0;font-size:17px;line-height:1.6;color:var(--uw-ink-800);font-weight:500;text-align:center">So what's actually going wrong? Honestly, it usually comes down to three things.</p>
      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:40px">
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:24px">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><span style="width:38px;height:38px;border-radius:var(--r-md);background:var(--uw-red-50);color:var(--uw-red-500);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></span><span style="font-family:var(--font-display);font-size:26px;color:var(--uw-red-300);line-height:1">01</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-700)">They've poured hundreds of hours into low-yield material while missing what the NBME really tests.</p>
        </div>
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:24px">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><span style="width:38px;height:38px;border-radius:var(--r-md);background:var(--uw-red-50);color:var(--uw-red-500);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg></span><span style="font-family:var(--font-display);font-size:26px;color:var(--uw-red-300);line-height:1">02</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-700)">They've memorized everything but never learned the test-taking tactics, the elimination skills, or the pacing that gets you through a block on time.</p>
        </div>
        <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:24px">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><span style="width:38px;height:38px;border-radius:var(--r-md);background:var(--uw-red-50);color:var(--uw-red-500);display:grid;place-items:center"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v6h6"></path><path d="M21 12A9 9 0 0 0 6 5.3L3 8"></path><path d="M21 22v-6h-6"></path><path d="M3 12a9 9 0 0 0 15 6.7l3-2.7"></path></svg></span><span style="font-family:var(--font-display);font-size:26px;color:var(--uw-red-300);line-height:1">03</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.6;color:var(--uw-ink-700)">And the resources they're studying from are old, so they don't reflect the latest 2026 NBME Step 1 trends</p>
        </div>
      </div>
    </div>
  </section>

  <!-- STORY -->
  <section style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div class="cc-story" style="max-width:1080px;margin:0 auto;display:grid;grid-template-columns:.82fr 1.18fr;gap:clamp(32px,5vw,64px);align-items:start">
      <div class="cc-story-photo" style="position:sticky;top:88px">
        <div style="position:relative;border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-lg);border:1px solid var(--uw-border)">
          <img src="/assets/step1-crash-course/step1-crash-course-picture.jpg" alt="Dr. Manik Madaan" style="width:100%;display:block;aspect-ratio:1/1;object-fit:cover">
        </div>
        <div style="margin-top:16px">
          <div style="font-family:var(--font-display);font-size:19px;font-weight:600;color:var(--uw-ink-900)">Dr. Manik Madaan</div>
          <div style="font-size:13px;color:var(--uw-ink-500);margin-top:2px">260 on Step 1, 271 on Step 2 · 700,000+ followers · 17,000+ students taught</div>
          <div style="display:flex;gap:8px;margin-top:14px;flex-wrap:wrap">
            <span style="display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-family:var(--font-mono);letter-spacing:.04em;background:var(--uw-blue-50);color:var(--uw-blue-600);padding:5px 11px;border-radius:999px"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5z"></path></svg>World's most-followed USMLE expert</span>
          </div>
        </div>
      </div>
      <div>
        <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px">My story</div>
        <p style="font-family:var(--font-display);font-size:clamp(20px,2.2vw,26px);line-height:1.4;color:var(--uw-ink-900);margin:0 0 22px;letter-spacing:-0.01em">Dear future resident,</p>
        <div style="font-size:16.5px;line-height:1.6;color:var(--uw-ink-700);max-width:54ch">
          <p style="margin:0 0 20px">I'm Dr. Manik Madaan. I teach Step&nbsp;1 this way because <strong style="color:var(--uw-ink-900);font-weight:600">I had to learn it the hard way first.</strong></p>
          <p style="margin:0 0 20px">When I was preparing, the content was <strong style="color:var(--uw-ink-900);font-weight:600">completely overwhelming.</strong></p>
          <p style="margin:0 0 20px">Resource stacked on resource. Every one of them labeled “high-yield.” And <strong style="color:var(--uw-ink-900);font-weight:600">not one of them telling me what actually mattered.</strong></p>
          <p style="margin:0 0 20px">Then I sat all three USMLE exams, and <strong style="color:var(--uw-ink-900);font-weight:600">it hit me.</strong></p>
          <p style="font-family:var(--font-display);font-weight:600;font-size:clamp(21px,2.3vw,27px);line-height:1.28;letter-spacing:-0.01em;color:var(--uw-blue-700);margin:26px 0 24px;max-width:28ch">Only about 20% of what’s in the traditional resources actually moves the needle.</p>
          <p style="margin:0 0 20px"><strong style="color:var(--uw-ink-900);font-weight:600">The other 80% is outdated fluff.</strong> And all it does is slow you down.</p>
          <p style="margin:0 0 20px">Here’s why that matters so much.</p>
          <p style="margin:0 0 20px">Step&nbsp;1 hands you hard questions, with very little time to answer them.</p>
          <p style="margin:0 0 20px">So every minute you spend digging for some low-yield fact is <strong style="color:var(--uw-ink-900);font-weight:600">a minute you don’t have for the question right in front of you.</strong></p>
          <p style="margin:0 0 20px">So I built the ultimate resource I wish someone had handed me, <strong style="color:var(--uw-ink-900);font-weight:600">the USMLE Step&nbsp;1 Ultra High-Yield Crash Course.</strong></p>
          <p style="margin:0 0 20px"><strong style="color:var(--uw-ink-900);font-weight:600">Ten days.</strong> Only what the NBME actually tests.</p>
          <p style="margin:0 0 20px">No low-yield noise to sort through, just <strong style="color:var(--uw-ink-900);font-weight:600">the 20% that gets you a confident pass.</strong></p>
          <p style="margin:0 0 20px"><strong style="color:var(--uw-ink-900);font-weight:600">Then I watched it work.</strong></p>
          <p style="margin:0 0 20px">Students who were sure 10 days couldn't be enough? <strong style="color:var(--uw-ink-900);font-weight:600">They passed.</strong></p>
          <p style="margin:0 0 20px">People who'd already failed once, and were terrified to sit again? <strong style="color:var(--uw-ink-900);font-weight:600">They passed too.</strong></p>
          <p style="margin:0 0 20px">And since Step&nbsp;1 is pass/fail, <strong style="color:var(--uw-ink-900);font-weight:600">a clean pass is the whole win.</strong></p>
          <p style="margin:0">Every week you save here goes straight into Step&nbsp;2, which is the exam programs actually rank you on.</p>
        </div>
        
        <div style="margin-top:28px"><a href="#offer"><span class="btn btn--primary btn--lg">Get Instant Access</span></a></div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS row 2 -->
  <section style="background:var(--uw-surface);padding:clamp(48px,6vw,80px) 0;border-top:1px solid var(--uw-border);overflow:hidden">
    <div style="max-width:1080px;margin:0 auto;padding:0 clamp(20px,5vw,48px) 38px;text-align:center">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px">From our students</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.2vw,40px);letter-spacing:-0.02em;margin:0 auto 8px;color:var(--uw-ink-900);max-width:22ch">Hear what our students are saying.</h2>
      <p style="margin:10px auto 0;max-width:50ch;font-size:15.5px;line-height:1.6;color:var(--uw-ink-500)">Messages from students the week they found out they passed. Hover to pause.</p>
    </div>
    <div class="cc-marquee-mask" style="position:relative;-webkit-mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent);mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent)">
        <div class="cc-marquee-track"><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t06.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t14.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t03.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t04.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t05.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t15.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t27.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t28.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t31.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t32.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t60.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t82.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t83.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t16.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t76.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t52.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t89.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t11.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t12.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t38.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t95.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t17.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t20.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t90.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t96.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t06.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t14.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t03.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t04.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t05.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t15.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t27.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t28.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t31.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t32.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t60.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t82.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t83.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t16.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t76.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t52.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t89.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t11.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t12.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t38.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t95.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t17.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t20.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t90.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div><div style="flex:0 0 auto;height:340px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t96.webp" alt="Student testimonial screenshot" style="height:340px;width:auto;display:block"></div></div>
      </div>
  </section>

  <!-- WHY IT WORKS -->
  <section id="why" style="background:var(--uw-bg);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px);border-top:1px solid var(--uw-border)">
    <div style="max-width:1180px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Why this course works</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 36px;color:var(--uw-ink-900);text-align:center">(when others don't)</h2>
      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px">
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">10 days, 60 hours, zero fluff.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">Every session targets what the NBME tests most. If it's not high-yield, it's not in.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v6h6"></path><path d="M21 12A9 9 0 0 0 6 5.3L3 8"></path><path d="M21 22v-6h-6"></path><path d="M3 12a9 9 0 0 0 15 6.7l3-2.7"></path></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">Rebuilt for the 2026 Step 1 Syllabus.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">We rebuilt it line by line for the latest Step 1 updates &amp; trends.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path><circle cx="12" cy="12" r="10"></circle></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">Question-powered teaching.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">Integrated NBME-style vignettes from minute one, so you train your knowledge and your test-taking at the same time.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">The N+1 method.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">We engineer retention, stacking each concept on the last so it sticks for good and bridges into Step 2.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">The frameworks high scorers use.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">A three-pass read (Route, Extract, Decide) for long chart stems, an elimination blueprint for coin-flip items, and plug-and-play ethics scripts.</p>
        </div>
        <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:26px;transition:transform var(--dur-med) var(--ease-out),box-shadow var(--dur-med)" class="ccx-h1">
          <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;margin-bottom:16px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg></div>
          <h4 style="margin:0 0 8px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">Teachers who scored 270+ on Step 2.</h4>
          <p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">You learn from doctors who beat this exam, sat it themselves, and reverse-engineered exactly how it's built.</p>
        </div>
      </div>
      <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:30px 26px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:14px;margin-top:18px">
        <div style="width:42px;height:42px;background:var(--uw-blue-50);color:var(--uw-blue-500);border-radius:var(--r-md);display:grid;place-items:center;flex:none"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg></div>
        <div style="max-width:46ch"><h4 style="margin:0 0 4px;font-size:16.5px;font-weight:600;color:var(--uw-ink-900)">Go at your own pace.</h4><p style="margin:0;font-size:14px;line-height:1.6;color:var(--uw-ink-600)">Start today and study anytime, and rewatch any lesson as many times as you need before exam day.</p></div>
      </div>
      <div style="margin-top:28px;text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Enroll Now</span></a></div>
    </div>
  </section>

  <!-- STAGES -->
  <section style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px);border-top:1px solid var(--uw-border)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Fits any stage of prep</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto 36px;color:var(--uw-ink-900);max-width:26ch;text-align:center">It fits any stage of prep, and the way you use it just shifts.</h2>
      <div class="cc-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px"><span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"></polygon><line x1="9" y1="3" x2="9" y2="18"></line><line x1="15" y1="6" x2="15" y2="21"></line></svg></span><span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600)">Early prep: your map</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.65;color:var(--uw-ink-700)">Use it as your map. You see what's high-yield from day one, so when you open UWorld, First Aid, or Anki, you know exactly where to focus and what to skip.</p>
        </div>
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px"><span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg></span><span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600)">Mid-prep: your cut</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.65;color:var(--uw-ink-700)">Use it as your cut. Stop spreading thin across resources and concentrate on the 20% that's actually moving the needle.</p>
        </div>
        <div style="border-top:3px solid var(--uw-blue-500);background:var(--uw-bg);border-radius:0 0 var(--r-lg) var(--r-lg);padding:26px">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px"><span style="width:34px;height:34px;border-radius:var(--r-md);background:var(--uw-blue-50);color:var(--uw-blue-600);display:grid;place-items:center"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg></span><span style="font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:var(--uw-blue-600)">Final stretch: your revision</span></div>
          <p style="margin:0;font-size:14.5px;line-height:1.65;color:var(--uw-ink-700)">Use it as your high-yield revision. 60 hours to consolidate what matters and walk in sharp.</p>
        </div>
      </div>
      <div style="margin-top:40px;text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Get Instant Access</span></a></div>
    </div>
  </section>

  <!-- CURRICULUM -->
  <section id="curriculum" style="background:var(--uw-blue-800);color:#fff;position:relative;overflow:hidden;padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.7"></div>
    <div style="position:relative;z-index:1;max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-300);margin-bottom:14px;text-align:center">Curriculum</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 36px;color:#fff;text-align:center">10 days, 10 lessons in the order that builds.</h2>
      <div class="cc-curric" style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px">
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">01</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18h8"></path><path d="M3 22h18"></path><path d="M14 22a7 7 0 1 0 0-14h-1"></path><path d="M9 14h2"></path><path d="M9 12a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2Z"></path><path d="M12 6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"></path></svg></span><span style="font-size:15.5px;flex:1">Biochemistry and genetics</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">5.5 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">02</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg></span><span style="font-size:15.5px;flex:1">Microbiology</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">03</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path><path d="m8.5 8.5 7 7"></path></svg></span><span style="font-size:15.5px;flex:1">Pathology, General Pharm and Immunology</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">04</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2v17.5c0 1.4-1.1 2.5-2.5 2.5h0c-1.4 0-2.5-1.1-2.5-2.5V2"></path><path d="M8.5 2h7"></path><path d="M14.5 16h-5"></path></svg></span><span style="font-size:15.5px;flex:1">Endocrinology and Renal</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">05</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 2 1.88 1.88"></path><path d="M14.12 3.88 16 2"></path><path d="M9 7.13v-1a3.003 3.003 0 1 1 6 0v1"></path><path d="M12 20c-3.3 0-6-2.7-6-6v-3a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v3c0 3.3-2.7 6-6 6"></path><path d="M12 20v-9"></path><path d="M6.53 9C4.6 8.8 3 7.1 3 5"></path><path d="M6 13H2"></path><path d="M3 21c0-2.1 1.7-3.9 3.8-4"></path><path d="M20.97 5c0 2.1-1.6 3.8-3.5 4"></path><path d="M22 13h-4"></path><path d="M17.2 17c2.1.1 3.8 1.9 3.8 4"></path></svg></span><span style="font-size:15.5px;flex:1">Biostats, Ethics and Cardiovascular</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">06</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"></path><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"></path><path d="M15 13a4.5 4.5 0 0 1-3-4 4.5 4.5 0 0 1-3 4"></path></svg></span><span style="font-size:15.5px;flex:1">Respiratory and Psychiatry</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">07</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 0 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"></path></svg></span><span style="font-size:15.5px;flex:1">Gastrointestinal</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">8 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">08</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg></span><span style="font-size:15.5px;flex:1">Hematology and Reproductive</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">09</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg></span><span style="font-size:15.5px;flex:1">Musculoskeletal, Rheum, Derm</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">6 hrs</span></div>
        <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-md);padding:14px 18px"><span style="font-family:var(--font-display);font-size:22px;font-weight:600;color:var(--uw-success-300);min-width:28px">10</span><span style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);display:grid;place-items:center;flex:none"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg></span><span style="font-size:15.5px;flex:1">Neurology</span><span style="font-family:var(--font-mono);font-size:12px;letter-spacing:.03em;color:var(--uw-success-300);flex:none">4 hrs</span></div>
      </div>
    </div>
  </section>

  <!-- VIDEO REVIEWS -->
  <section id="reviews" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="display:flex;justify-content:center;align-items:center;gap:9px;font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 3 20 12 6 21 6 3"></polygon></svg>Watch their stories</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 auto 8px;color:var(--uw-ink-900);text-align:center;max-width:22ch">Hear it from students who passed.</h2>
      <p style="text-align:center;max-width:54ch;margin:0 auto 40px;font-size:16px;line-height:1.6;color:var(--uw-ink-500)">Tap to play</p>
      <div class="cc-videos">
        <div class="cc-short-wrap" style="display:flex">
          <a href="https://www.youtube.com/shorts/pcQuFkFmnAE" target="_blank" rel="noopener" data-video="short" style="position:relative;width:100%;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:9/16;cursor:pointer;display:block;text-decoration:none">
              <img src="https://i.ytimg.com/vi/pcQuFkFmnAE/oardefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.12),rgba(0,0,0,.42))"></div>
              <div style="position:absolute;left:14px;bottom:14px;display:flex;align-items:center;gap:8px;font-family:var(--font-mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:#fff;background:rgba(0,0,0,.4);padding:5px 10px;border-radius:999px;backdrop-filter:blur(4px)"><span style="width:6px;height:6px;border-radius:50%;background:var(--uw-red-400)"></span>Short</div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </a>
        </div>
        <div style="display:flex;flex-direction:column;gap:18px">
          <a href="https://www.youtube.com/watch?v=5qnypeUipdE" target="_blank" rel="noopener" data-video="va" style="position:relative;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:16/9;cursor:pointer;display:block;text-decoration:none">
              <img src="https://i.ytimg.com/vi/5qnypeUipdE/hqdefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.34))"></div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </a>
          <a href="https://www.youtube.com/watch?v=yljBSeYYx6s" target="_blank" rel="noopener" data-video="vb" style="position:relative;border:1px solid var(--uw-border);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);background:#000;aspect-ratio:16/9;cursor:pointer;display:block;text-decoration:none">
              <img src="https://i.ytimg.com/vi/yljBSeYYx6s/hqdefault.jpg" alt="Student video review" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
              <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.34))"></div>
              <div style="position:absolute;inset:0;display:grid;place-items:center"><span style="width:66px;height:46px;background:#E32124;border-radius:12px;display:grid;place-items:center;box-shadow:0 6px 20px rgba(0,0,0,.35)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"></path></svg></span></div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- COMPARE -->
  <section id="compare" style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">How we compare</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 36px;color:var(--uw-ink-900);text-align:center">Side by side, here's what actually sets this apart.</h2>
      <div class="cc-cmp-table" style="overflow-x:auto;border:1px solid var(--uw-border);border-radius:var(--r-lg)">
        <table style="width:100%;border-collapse:collapse;min-width:680px;font-size:14px">
          <thead>
            <tr>
              <th style="text-align:left;padding:18px 20px;background:var(--uw-bg);color:var(--uw-ink-500);font-weight:500;font-size:12px;letter-spacing:.06em;text-transform:uppercase;border-bottom:1px solid var(--uw-border);width:24%">Feature</th>
              <th style="text-align:left;padding:18px 20px;background:var(--uw-blue-500);color:#fff;border-bottom:1px solid var(--uw-border);width:42%"><b style="font-size:15px;font-weight:600">Our 10-day Step 1 crash course</b></th>
              <th style="text-align:left;padding:18px 20px;background:var(--uw-bg);color:var(--uw-ink-600);font-weight:600;border-bottom:1px solid var(--uw-border)">Other crash courses</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">2026 alignment</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>Rebuilt line by line for the new 2026 step 1 updated syllabus with nutrition and ethics surge covered in depth</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Often reuses older decks with partial 2026 updates</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Focus</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>60 hours, zero fluff, only what the NBME repeatedly tests</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Broad sweep, mixed yield, time dilution</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Teaching engine</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>Question-powered. NBME-style vignettes train knowledge and test-taking together</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Lecture-heavy, QBank left for homework</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Instructors</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>270+ Step 2 scorers who reverse-engineered the patterns</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Limited experience and credentials</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Accountability</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>Built-in daily question drills that make you apply each lesson</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Passive watching, little pressure to execute</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Pass guarantee</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span><b style="color:var(--uw-success-700)">Finish the course and drills, don't pass, full refund</b></span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">No guarantee, or store credit only</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);border-bottom:1px solid var(--uw-border);vertical-align:top">Reported outcomes</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);border-bottom:1px solid var(--uw-border);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>20 to 40 point jumps on practice NBMEs, roughly 2x faster score gain than solo study</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);border-bottom:1px solid var(--uw-border);vertical-align:top">Modest gains over months</td>
            </tr>
            <tr>
              <td style="padding:16px 20px;font-weight:600;color:var(--uw-ink-900);vertical-align:top">Step 2 bridge</td>
              <td style="padding:16px 20px;color:var(--uw-ink-800);background:var(--uw-blue-50);vertical-align:top"><div style="display:flex;gap:10px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg><span>N+1 consolidation leaves you with a ready Step 2 launchpad</span></div></td>
              <td style="padding:16px 20px;color:var(--uw-ink-500);vertical-align:top">No structured bridge beyond Step 1</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="cc-cmp-cards" style="flex-direction:column;gap:16px">
        
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">2026 alignment</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">Rebuilt line by line for the new 2026 step 1 updated syllabus with nutrition and ethics surge covered in depth</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Often reuses older decks with partial 2026 updates</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Focus</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">60 hours, zero fluff, only what the NBME repeatedly tests</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Broad sweep, mixed yield, time dilution</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Teaching engine</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">Question-powered. NBME-style vignettes train knowledge and test-taking together</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Lecture-heavy, QBank left for homework</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Instructors</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">270+ Step 2 scorers who reverse-engineered the patterns</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Limited experience and credentials</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Accountability</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">Built-in daily question drills that make you apply each lesson</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Passive watching, little pressure to execute</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Pass guarantee</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">Finish the course and drills, don't pass, full refund</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">No guarantee, or store credit only</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Reported outcomes</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">20 to 40 point jumps on practice NBMEs, roughly 2x faster score gain than solo study</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">Modest gains over months</p>
            </div>
            <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-lg);box-shadow:var(--shadow-xs);padding:22px 22px 24px">
              <h3 style="font-family:var(--font-display);font-weight:600;font-size:21px;letter-spacing:-0.01em;line-height:1.2;margin:0 0 16px;color:var(--uw-ink-900)">Step 2 bridge</h3>
              <div style="display:flex;gap:9px;align-items:flex-start;margin-bottom:5px">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg>
                <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-red-500);font-weight:700">Us</div>
              </div>
              <p style="margin:0 0 18px;padding-left:26px;font-size:15px;line-height:1.5;color:var(--uw-ink-900)">N+1 consolidation leaves you with a ready Step 2 launchpad</p>
              <div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--uw-ink-400);font-weight:700;margin-bottom:5px">Others</div>
              <p style="margin:0;font-size:15px;line-height:1.5;color:var(--uw-ink-500);font-style:italic">No structured bridge beyond Step 1</p>
            </div>
      </div>
      <div style="margin-top:40px;text-align:center"><a href="#offer"><span class="btn btn--primary btn--lg">Enroll Now</span></a></div>
    </div>
  </section>

  <!-- OFFER -->
  <section id="offer" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:760px;margin:0 auto;text-align:center">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px">Offer &amp; guarantee</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.6vw,44px);letter-spacing:-0.02em;margin:0 0 32px;color:var(--uw-ink-900)">Here's everything you get when you enroll today:</h2>
      <div style="background:var(--uw-surface);border:1px solid var(--uw-border);border-radius:var(--r-xl);box-shadow:var(--shadow-lg);overflow:hidden;text-align:left">
        <div style="padding:clamp(24px,4vw,36px)">
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:16px;padding:14px 0;border-bottom:1px solid var(--uw-border)"><span style="display:flex;align-items:center;gap:11px;font-size:15px;color:var(--uw-ink-800)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M9 17V7l8 5-8 5z" fill="var(--uw-blue-500)" stroke="none"></path></svg>The 10-day, 60-hour Self-Paced Crash Course</span><span style="font-family:var(--font-mono);color:var(--uw-ink-500);white-space:nowrap">$599</span></div>
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:16px;padding:14px 0;border-bottom:1px solid var(--uw-border)"><span style="display:flex;align-items:center;gap:11px;font-size:15px;color:var(--uw-ink-800)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v4l2.5 2.5"></path></svg>Lifetime Access, Rewatch Anytime, including Future Updates</span><span style="font-family:var(--font-mono);color:var(--uw-ink-500);white-space:nowrap">$300</span></div>
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:16px;padding:14px 0"><span style="display:flex;align-items:center;gap:11px;font-size:15px;color:var(--uw-ink-800)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-blue-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>USMLE Step 1 Rapid Review 2026 Slides</span><span style="font-family:var(--font-mono);color:var(--uw-ink-500);white-space:nowrap">$100</span></div>
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:16px;padding:16px 0 0;border-top:2px solid var(--uw-ink-900);margin-top:6px"><span style="font-size:15px;font-weight:600;color:var(--uw-ink-900)">Total value</span><s style="font-family:var(--font-display);font-size:24px;color:var(--uw-ink-400)">$999</s></div>
        </div>
        <div style="background:var(--uw-blue-500);color:#fff;padding:clamp(24px,4vw,36px);position:relative;overflow:hidden">
          <div class="dot-tex" style="position:absolute;inset:0"></div>
          <div style="position:relative;z-index:1;text-align:center">
            <div style="font-size:13px;color:rgba(255,255,255,.7);text-transform:uppercase;letter-spacing:.1em;font-family:var(--font-mono);margin-bottom:8px">Yours today</div>
            <div style="display:flex;align-items:baseline;justify-content:center;gap:14px;margin-bottom:6px"><s style="font-family:var(--font-display);font-size:30px;color:rgba(255,255,255,.5)">$999</s><span style="font-family:var(--font-display);font-size:clamp(52px,8vw,72px);font-weight:600;line-height:.9">$199</span></div>
            <div style="font-size:13.5px;color:rgba(255,255,255,.75);margin-bottom:24px">$199, one time. You get instant access the moment you enroll, and every lesson is yours for life.</div>
            <div style="display:flex;flex-direction:column;align-items:stretch;gap:12px;max-width:340px;margin:0 auto">
              <a href="https://nas.com/checkout-global?communityId=678e896792ccbd5774869190&communityCode=USMLE_UPDATES_2&requestor=whatsappSignup&linkClicked=https%3A%2F%2Fnas.com%2Fportal%2Fdigital-files%2Fmanage%3Fid%3D692684e1c205076c86d084c4&sourceInfoType=folder&sourceInfoOrigin=692684e1c205076c86d084c4" target="_blank" rel="noopener noreferrer" style="display:block"><span class="btn btn--primary btn--xl" style="width:100%">Get Access Now</span></a>
              <a href="https://wa.me/19192015700?text=I%20am%20interested%20in%20step%201%20crash%20course%20free%20preview" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;justify-content:center;gap:10px;background:#25D366;color:#fff;font-weight:600;font-size:16px;line-height:1;padding:18px 32px;border-radius:var(--r-md);box-shadow:var(--shadow-sm)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
                Request Free Preview
              </a>
              <div style="font-size:12.5px;color:rgba(255,255,255,.7)">Not ready to enroll? Message us and we'll send a sample lesson.</div>
            </div>
          </div>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:14px;text-align:left;background:var(--uw-success-50);border:1px solid var(--uw-success-300);border-radius:var(--r-lg);padding:20px 22px;margin-top:24px">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
        <p style="margin:0;font-size:14.5px;line-height:1.65;color:var(--uw-ink-700)">And the 100% money back guarantee is about as simple as it gets. You finish the course and&nbsp;<span style="color: rgb(32, 34, 43); font-size: 15px;">if you don't pass, get a full refund. Zero risk. Pure results.</span></p><div><br></div><p></p>
      </div>
    </div>
  </section>

  <!-- TESTIMONIAL WALL -->
  <section style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">In their own words</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.2vw,40px);letter-spacing:-0.02em;margin:0 auto 8px;color:var(--uw-ink-900);text-align:center;max-width:24ch">We'll let the students talk.</h2>
      <p style="text-align:center;max-width:54ch;margin:0 auto 32px;font-size:16px;line-height:1.6;color:var(--uw-ink-500)">Sent to us after results day. Scroll to read them all.</p>
      <div class="cc-wall" style="max-height:660px;overflow-y:scroll;padding:20px 22px;border:1px solid var(--uw-border);border-radius:var(--r-xl);background:var(--uw-surface);box-shadow:var(--shadow-sm) inset">
        <div class="cc-wall-grid" style="columns:3;column-gap:14px">
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t06.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t14.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t03.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t04.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t05.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t15.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t27.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t28.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t30.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t31.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t32.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t60.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t82.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t83.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t01.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t02.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t07.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t10.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t16.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t26.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t42.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t47.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t48.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t50.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t52.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t53.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t56.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t76.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t78.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t81.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t88.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t89.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t91.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t08.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t09.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t11.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t12.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t13.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t18.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t21.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t38.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t40.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t41.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t66.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t95.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t98.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t17.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t19.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t20.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t22.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t33.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t37.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t39.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t43.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t44.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t45.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t90.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t96.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
          <div style="break-inside:avoid;margin-bottom:14px;border:1px solid var(--uw-border);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-xs);background:var(--uw-surface)"><img src="/assets/step1-crash-course/testimonials/t99.webp" alt="Student testimonial screenshot" loading="lazy" style="width:100%;display:block"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 10 DAYS FROM NOW -->
  <section style="background:var(--uw-surface);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:1080px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">10 days from now</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.4vw,44px);letter-spacing:-0.02em;margin:0 0 clamp(34px,4vw,52px);color:var(--uw-ink-900);text-align:center">You're going to spend them either way.</h2>
      <div class="cc-duality" style="display:grid;grid-template-columns:1fr 1fr;gap:clamp(16px,2.5vw,28px)">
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
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">60 hours spent only on what the NBME actually tests.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">A calm, drilled routine for pacing, elimination, and the tough items.</span></li>
            <li style="display:flex;gap:12px;align-items:flex-start"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:2px"><path d="M20 6 9 17l-5-5"></path></svg><span style="font-size:15px;line-height:1.5;color:var(--uw-ink-700)">Walking in knowing what's coming, and passing.</span></li>
          </ul>
        </div>
      </div>
      <div style="display:flex;justify-content:center;margin-top:clamp(32px,4vw,44px)">
        <a href="#offer"><span class="btn btn--primary btn--xl">Get Instant Access</span></a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" style="background:var(--uw-bg);border-top:1px solid var(--uw-border);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px)">
    <div style="max-width:840px;margin:0 auto">
      <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px;text-align:center">Questions, answered</div>
      <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(28px,3.4vw,44px);letter-spacing:-0.02em;margin:0 0 clamp(34px,4vw,52px);color:var(--uw-ink-900);text-align:center">Frequently asked questions</h2>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Format and access</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is this live or self-paced?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">It's 100% self-paced. Every lesson is pre-recorded, so you start the minute you enroll, study on your own schedule, and pause, rewind, or rewatch as often as you need. No set class times, no waiting for a cohort to open.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Fit and outcomes</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn is-open" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is a 10-day crash course really worth it for 2026?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">&ndash;</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch">Yes. The 2026 blueprint rewards pattern recognition, ethics and communication, biostats, and chart-style stems, and our 60 hours go straight at what actually shows up. So you close the highest-yield gaps fast and walk in confident.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Can a crash course really move my readiness that much?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">For most people, yes. Students routinely report 20 to 40 point jumps on their practice NBMEs within two weeks, roughly twice the progress of studying solo. Your results depend on where you start and the work you put in.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is this better for first-timers or retakers?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Honestly, both. If it's your first time, you get a clean high-yield map. And if you're retaking, it resets the usual leak points, which are timing, reasoning, and ethics.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What do students actually walk away with?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Faster reading, sharper elimination, fewer careless errors, and a calmer test day.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Does it help with anxiety, timing, and decision-making?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">It does. We drill pacing and indentation so you finish on time, and you practice a fixed decision tree for the tie-breaker items that usually eat your clock.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">What changed in 2026, and how we handle it</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What actually changed on Step 1 in 2026?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">A few things. Longer chart and SOAP-style stems with distracting detail, more ethics and communication, immunology and micro up while pure biochem is down, and pathophysiology over trivia.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">How do you handle the long chart-style stems and SOAP notes?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">You'll use a three-pass read, route then extract then decide. First pass for the route, second for the computable items, third for elimination. Then a highlighting discipline that locks onto orders and vitals.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Are ethics and communication covered with actual answers?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. You get plug-and-play language for consent, boundaries, impaired colleagues, end-of-life, and error disclosure, plus when and why each one is right.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do you really focus on the 20% that drives most of the result?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. Every lesson is audited against the patterns the NBME favors, and if it isn't high-yield, it's out.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Teaching engine and method</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">How does question-powered teaching work?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">We teach through NBME-style vignettes from minute one. You learn the idea, solve a question, then take apart the logic and drill the variations until it sticks.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What's the N+1 method?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">You never learn a topic just once. You stack a slightly harder layer on top of what you just mastered, so recall stays active and moves into long-term memory.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What frameworks do you teach for the tough items?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">The Elimination Blueprint, the Clue-net, and tie-breakers, plus short contrast tables and break-the-tie clues like onset, the key lab, and one physical finding.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">How do you keep it from leaking back out of my head?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Stacked repetition, mixed-topic mini-sets, and periodic refresh prompts keep everything active, and you build your own one-page frameworks as you work through the lessons.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Instructors, materials, and access</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Who teaches this, and what are their scores?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Sessions are led by 270+ Step 2 scorers and experienced Step 1 instructors, coordinated by Dr. Manik Madaan (271 Step 2). The team reverse-engineered NBME patterns across thousands of items.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do I get recordings and downloadable materials?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. The whole course is on demand with lifetime access, plus the USMLE Step 1 Rapid Review 2026 slides to keep.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do I need any other resources?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Just your preferred QBank and a notebook. Keep the QBank you already like, and use the course to decide what to actually memorize and how to apply it under time.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Logistics</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">What's the guarantee?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Finish the sessions and the required drills, sit your exam, and if you don't pass, you get a full refund within 14 days of your score report.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Is this good for nontraditional students or a different background?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. The course assumes varied backgrounds and centers on NBME logic, not on any one set of course notes.</div>
              </div>
          </div>
        </div>
      <div style="margin-bottom:34px">
          <div style="font-family:var(--font-mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--uw-ink-500);margin-bottom:13px">Beyond Step 1</div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Do you start with the points I can bank?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. We open with biostats and ethics to lock in the most reliable points early.</div>
              </div><div style="border:1px solid var(--uw-border);border-radius:var(--r-md);background:var(--uw-surface);overflow:hidden">
                <button type="button" class="cc-faq-btn" style="all:unset;box-sizing:border-box;width:100%;display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:17px 20px;cursor:pointer">
                  <span style="font-size:15.5px;font-weight:500;color:var(--uw-ink-900);line-height:1.45">Will this carry over to Step 2?</span>
                  <span class="cc-faq-sign" style="flex:none;font-family:var(--font-display);font-size:22px;line-height:1;color:var(--uw-blue-500);width:22px;text-align:center;margin-top:1px">+</span>
                </button>
                <div class="cc-faq-a" style="padding:0 20px 18px;font-size:14.5px;line-height:1.62;color:var(--uw-ink-600);max-width:66ch;display:none">Yes. The N+1 method and the decision frameworks are built to carry forward, so your Step 1 base becomes a launchpad and your Step 2 prep starts easier.</div>
              </div>
          </div>
        </div>
    </div>
  </section>

  <!-- URGENCY -->
  <section style="background:var(--uw-blue-800);color:#fff;position:relative;overflow:hidden;padding:clamp(56px,7vw,88px) clamp(20px,5vw,48px)">
    <div class="dot-tex" style="position:absolute;inset:0;opacity:.6"></div>
    <div style="position:relative;z-index:1;max-width:760px;margin:0 auto;text-align:center">
      <p style="font-family:var(--font-display);font-weight:400;font-size:clamp(22px,2.7vw,32px);line-height:1.4;letter-spacing:-0.015em;margin:0">The 2026 Step 1 format is already live. Every week spent on old prep is a week training for an exam that <span style="font-style:italic;color:var(--uw-blue-100)">no longer exists.</span> The sooner you align to the current blueprint, the more of your study time actually counts.</p>
      <div style="display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:14px;margin-top:clamp(28px,3.5vw,40px)">
        <a href="#offer"><span class="btn btn--primary btn--xl">Enroll Now</span></a>
        <a href="https://wa.me/19192015700?text=I%20am%20interested%20in%20step%201%20crash%20course%20free%20preview" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:10px;background:#25D366;color:#fff;font-weight:600;font-size:16px;line-height:1;padding:18px 28px;border-radius:var(--r-md);box-shadow:var(--shadow-sm)">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="flex:none"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
          Request Free Preview
        </a>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact" style="background:var(--uw-surface);padding:clamp(56px,7vw,96px) clamp(20px,5vw,48px);border-top:1px solid var(--uw-border)">
    <div class="cc-contact" style="max-width:1080px;margin:0 auto;display:grid;grid-template-columns:.9fr 1.1fr;gap:clamp(32px,5vw,64px);align-items:start">
      <div>
        <div style="font-family:var(--font-mono);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--uw-red-500);margin-bottom:14px">Contact</div>
        <h2 style="font-family:var(--font-display);font-weight:400;font-size:clamp(26px,3.2vw,40px);letter-spacing:-0.02em;margin:0 0 14px;color:var(--uw-ink-900)">Not sure what the right next step is?</h2>
        <p style="font-size:15.5px;line-height:1.6;color:var(--uw-ink-600);max-width:42ch;margin:0 0 8px">Speak directly with our team and get clear guidance on your exams, applications, or match strategy.</p>
        <p style="font-size:15.5px;line-height:1.6;color:var(--uw-ink-600);max-width:42ch;margin:0 0 24px">Prefer email? Send us a message.</p>
        <a href="https://wa.me/19192015700" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:10px;background:#25D366;color:#fff;font-weight:600;font-size:15px;padding:13px 22px;border-radius:var(--r-md);box-shadow:var(--shadow-sm)">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm0 18.15c-1.52 0-3.01-.41-4.31-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.21 8.21 0 0 1-1.26-4.35c0-4.54 3.7-8.23 8.24-8.23 4.54 0 8.23 3.69 8.23 8.23 0 4.54-3.69 8.24-8.23 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.42-.14-.01-.31-.01-.48-.01-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"></path></svg>
          Chat on WhatsApp
        </a>
      </div>
      <div style="background:var(--uw-bg);border:1px solid var(--uw-border);border-radius:var(--r-lg);padding:clamp(24px,4vw,32px)">
        <div id="ccSent" style="display:none">
          <div style="display:flex;flex-direction:column;align-items:center;text-align:center;gap:14px;padding:24px 0">
            <span style="width:52px;height:52px;border-radius:50%;background:var(--uw-success-50);display:grid;place-items:center"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--uw-success-500)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <div><div style="font-family:var(--font-display);font-size:22px;color:var(--uw-ink-900)">Message sent.</div><p style="margin:6px 0 0;font-size:14px;color:var(--uw-ink-600)">Our team will get back to you shortly.</p></div>
          </div>
        </div>
        <div id="ccFormWrap">
          <form id="ccContactForm" novalidate style="display:flex;flex-direction:column;gap:16px">
            <div class="cc-formrow" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
              <label style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--uw-ink-700);font-weight:500">Full name<input name="name" required="" maxlength="200" type="text" placeholder="Your name" style="font-family:var(--font-sans);font-size:14px;padding:11px 13px;border:1px solid var(--uw-border-strong);border-radius:var(--r-md);background:var(--uw-surface);color:var(--uw-ink-900);outline:none" class="ccx-f1"></label>
              <label style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--uw-ink-700);font-weight:500">Email<input name="email" required="" maxlength="200" type="email" placeholder="you@email.com" style="font-family:var(--font-sans);font-size:14px;padding:11px 13px;border:1px solid var(--uw-border-strong);border-radius:var(--r-md);background:var(--uw-surface);color:var(--uw-ink-900);outline:none" class="ccx-f1"></label>
            </div>
            <label style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--uw-ink-700);font-weight:500">Subject<input name="subject" maxlength="200" type="text" placeholder="What's this about?" style="font-family:var(--font-sans);font-size:14px;padding:11px 13px;border:1px solid var(--uw-border-strong);border-radius:var(--r-md);background:var(--uw-surface);color:var(--uw-ink-900);outline:none" class="ccx-f1"></label>
            <label style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--uw-ink-700);font-weight:500">Message<textarea name="message" required="" maxlength="5000" rows="4" placeholder="Tell us where you are in your prep…" style="font-family:var(--font-sans);font-size:14px;padding:11px 13px;border:1px solid var(--uw-border-strong);border-radius:var(--r-md);background:var(--uw-surface);color:var(--uw-ink-900);outline:none;resize:vertical" class="ccx-f1"></textarea></label>
            <!-- Honeypot: keep hidden and empty. Do not remove. -->
            <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <!-- Cloudflare Turnstile — replace data-sitekey with your real site key (or set TURNSTILE_SITE_KEY env var). -->
            <div class="cf-turnstile" data-sitekey="<?php echo htmlspecialchars(getenv('TURNSTILE_SITE_KEY') ?: '0x4AAAAAAD6jImzHI3FyAiUO', ENT_QUOTES); ?>"></div>
            <button type="submit" style="all:unset;box-sizing:border-box;text-align:center;background:var(--uw-red-500);color:#fff;font-weight:500;font-size:15px;padding:14px;border-radius:var(--r-md);cursor:pointer;transition:background var(--dur-fast)" class="ccx-h2">Send message</button>
            <p id="ccError" role="status" aria-live="polite" style="display:none;margin:0;font-size:13.5px;color:var(--uw-red-600,#c0392b)"></p>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- STICKY MOBILE CTA BAR -->
  <div class="cc-mobilebar" id="ccBar" style="position:fixed;left:0;right:0;bottom:0;z-index:50;align-items:center;justify-content:space-between;gap:14px;padding:10px 16px calc(10px + env(safe-area-inset-bottom,0px));background:rgba(255,255,255,.94);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-top:1px solid var(--uw-border);box-shadow:0 -8px 26px rgba(15,18,51,.12)">
    <div style="line-height:1.12">
      <div style="display:flex;align-items:baseline;gap:8px">
        <s style="font-size:14px;color:var(--uw-ink-400);text-decoration-thickness:1.5px">$999</s>
        <span style="font-family:var(--font-display);font-size:26px;font-weight:600;color:var(--uw-ink-900)">$199</span>
        <span style="font-size:11px;font-family:var(--font-mono);letter-spacing:.04em;color:var(--uw-success-700);background:var(--uw-success-50);padding:2px 7px;border-radius:999px">80% off</span>
      </div>
      <div style="font-size:11.5px;color:var(--uw-ink-500);margin-top:1px">One time · Lifetime access</div>
    </div>
    <a href="#offer" style="flex:none"><span class="btn btn--primary btn--lg">Enroll Now</span></a>
  </div>


</main>
<!-- Video review lightbox — the student reviews play here, on the page. -->
<div id="ccVideoModal" class="cc-video-modal" hidden>
  <div class="cc-video-modal__backdrop" data-video-close></div>
  <div class="cc-video-modal__dialog" role="dialog" aria-modal="true" aria-label="Student video review">
    <button type="button" class="cc-video-modal__close" data-video-close aria-label="Close video">&times;</button>
    <div class="cc-video-modal__frame"></div>
  </div>
</div>
<script>
(function () {
  // The student review thumbnails are real links to youtube.com, so clicking one
  // used to leave the page and open a new tab. Play them in the lightbox instead.
  // The href stays put, so cmd/ctrl/middle-click and no-JS visitors still get
  // the YouTube page as before.
  var modal = document.getElementById('ccVideoModal');
  var frame = modal ? modal.querySelector('.cc-video-modal__frame') : null;
  if (!modal || !frame) return;

  // Handles /watch?v=ID, /shorts/ID, /embed/ID, /live/ID and youtu.be/ID.
  function videoId(href) {
    var m = /[?&]v=([\w-]{6,})/.exec(href) ||
            /(?:youtu\.be|\/shorts|\/embed|\/live)\/([\w-]{6,})/.exec(href);
    return m ? m[1] : null;
  }

  function openVideo(id, portrait) {
    // referrerpolicy is required: the server sends Referrer-Policy: same-origin,
    // which strips the Referer on cross-origin requests and makes YouTube fail
    // with error 153.
    frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + id +
      '?autoplay=1&rel=0" title="Student video review" referrerpolicy="strict-origin-when-cross-origin"' +
      ' allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    modal.classList.toggle('cc-video-modal--portrait', !!portrait);
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  function closeVideo() {
    frame.innerHTML = '';
    modal.hidden = true;
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.cc-videos a[data-video]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      // Leave modified clicks alone so "open in new tab" keeps working.
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      var id = videoId(link.getAttribute('href') || '');
      if (!id) return;
      e.preventDefault();
      openVideo(id, link.getAttribute('data-video') === 'short');
    });
  });

  modal.addEventListener('click', function (e) {
    if (e.target.hasAttribute('data-video-close')) closeVideo();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !modal.hidden) closeVideo();
  });
})();
</script>
<script>
(function () {
  // FAQ accordion — one open at a time, +/– sign
  var btns = document.querySelectorAll('.cc-faq-btn');
  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var wasOpen = btn.classList.contains('is-open');
      btns.forEach(function (b) {
        b.classList.remove('is-open');
        b.querySelector('.cc-faq-sign').innerHTML = '+';
        var a = b.parentElement.querySelector('.cc-faq-a');
        if (a) a.style.display = 'none';
      });
      if (!wasOpen) {
        btn.classList.add('is-open');
        btn.querySelector('.cc-faq-sign').innerHTML = '\u2013';
        var ans = btn.parentElement.querySelector('.cc-faq-a');
        if (ans) ans.style.display = '';
      }
    });
  });
  // Contact form — submit to WiseCRM intake with Turnstile + honeypot.
  var form = document.getElementById('ccContactForm');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var errEl = document.getElementById('ccError');
    var btn = form.querySelector('[type="submit"]');
    function fail(msg) { if (errEl) { errEl.textContent = msg; errEl.style.display = ''; } }
    if (errEl) errEl.style.display = 'none';

    var tokenEl = form.querySelector('[name="cf-turnstile-response"]');
    var payload = {
      name: (form.querySelector('[name="name"]') || {}).value || '',
      email: (form.querySelector('[name="email"]') || {}).value || '',
      subject: (form.querySelector('[name="subject"]') || {}).value || '',
      message: (form.querySelector('[name="message"]') || {}).value || '',
      website: (form.querySelector('[name="website"]') || {}).value || '',
      source_page: window.location.href,
      'cf-turnstile-response': tokenEl ? tokenEl.value : ''
    };
    if (!payload.name || !payload.email || !payload.message) {
      fail('Please add your name, email, and a message.');
      return;
    }
    if (btn) btn.disabled = true;
    fetch('https://team.manikmadaan.com/api/web-form/submit', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
      .then(function (res) {
        if (res.ok && res.j.success) {
          document.getElementById('ccFormWrap').style.display = 'none';
          document.getElementById('ccSent').style.display = '';
        } else {
          fail((res.j && res.j.error) || 'Something went wrong. Please try again.');
        }
      })
      .catch(function () { fail('Network error. Please try again.'); })
      .finally(function () { if (btn) btn.disabled = false; });
  });
})();
</script>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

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
          <a href="#reviews">Reviews</a>
          <a href="#compare">How We Compare</a>
        </div>
        <div class="msp-foot__nav-group">
          <span class="msp-foot__nav-label">&nbsp;</span>
          <a href="#offer">Pricing &amp; Guarantee</a>
          <a href="#faq">FAQ</a>
          <a href="#contact">Contact</a>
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
      <small>&copy; 2026 USMLE Wise. All rights reserved.</small>
    </div>
  </div>
</footer>

<?php $whatsappMessage = 'I have a question about the Step 1 High Yield Crash Course.'; include $_SERVER['DOCUMENT_ROOT'] . '/partials/whatsapp-float.php'; ?>

</body>
</html>
