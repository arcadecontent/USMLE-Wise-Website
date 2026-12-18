<?php
$styles_v = @filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/usmle-design-system/styles.css') ?: '1';

// ── Edit these ─────────────────────────────────────────────────────────
// Stripe Payment Link for the $99 deposit. Leave empty until it exists: the
// button then shows as "not available yet" instead of going nowhere.
$rs_pay_link = '';

$rs_amount = 99;                               // Shown on the page. Must match the Stripe link.
$rs_course = 'our upcoming course';            // e.g. 'the Step 2 CK Mastery cohort'
$rs_whatsapp = 'https://wa.me/19192015700';    // Help link at the bottom.

$rs_includes = [
  'Your seat is held in the next cohort',
  'The deposit is credited toward your course fee',
  'Our team contacts you after payment to confirm your place',
];
// ───────────────────────────────────────────────────────────────────────

function rs_e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
$rs_ready = $rs_pay_link !== '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!-- Google tag (gtag.js) — GA4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1MMVZ5WKY2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-1MMVZ5WKY2');
</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/meta-pixel.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/supermetry.php'; ?>
<title>Reserve Your Spot | USMLE Wise</title>
<meta name="description" content="Reserve your place in the next USMLE Wise course with a $<?php echo (int) $rs_amount; ?> deposit." />
<!-- Webinar payment page: shared by link only, kept out of the sitemap and the search index. -->
<meta name="robots" content="noindex, nofollow" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600&display=swap" rel="stylesheet" /></noscript>
<link rel="icon" type="image/svg+xml" href="/assets/usmle-design-system/assets/emblem.svg" />
<link rel="stylesheet" href="/assets/usmle-design-system/styles.css?v=<?php echo $styles_v; ?>" />
<script src="/js/uw-track.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/uw-track.js') ?: '1'; ?>" defer></script>
<style>
  [hidden] { display: none !important; }
  html, body { background: var(--uw-bg); }
  .rs { min-height: 100vh; padding: 28px 16px 48px; font-family: var(--font-sans); color: var(--uw-ink-800); -webkit-font-smoothing: antialiased; }
  .rs *, .rs *::before, .rs *::after { box-sizing: border-box; }
  .rs-card { max-width: 520px; margin: 0 auto; background: var(--uw-surface); border: 1px solid var(--uw-border); border-radius: 16px; box-shadow: 0 10px 30px rgba(15, 18, 51, .06); padding: 28px 22px 26px; }
  @media (min-width: 560px) { .rs { padding-top: 48px; } .rs-card { padding: 36px 36px 32px; } }
  .rs-logo { display: block; height: 30px; width: auto; margin: 0 auto; }
  .rs-eyebrow { margin: 26px 0 0; text-align: center; font: 600 12px/1 var(--font-sans); letter-spacing: .08em; text-transform: uppercase; color: var(--uw-blue-500); }
  .rs-title { margin: 10px 0 0; text-align: center; font: 600 clamp(26px, 6.5vw, 32px)/1.2 var(--font-display); letter-spacing: -0.01em; color: var(--uw-ink-900); }
  .rs-sub { margin: 10px auto 0; max-width: 400px; text-align: center; font-size: var(--fs-base); line-height: 1.5; color: var(--uw-ink-600); }

  .rs-price { margin: 24px 0 0; padding: 18px 16px; text-align: center; background: var(--uw-blue-50, #eef0fa); border-radius: 12px; }
  .rs-price__amount { display: block; font: 600 44px/1 var(--font-display); letter-spacing: -0.02em; color: var(--uw-blue-500); }
  .rs-price__label { display: block; margin-top: 8px; font-size: var(--fs-14); color: var(--uw-ink-600); }

  .rs-list { list-style: none; margin: 22px 0 0; padding: 0; display: flex; flex-direction: column; gap: 12px; }
  .rs-list li { display: flex; align-items: flex-start; gap: 12px; font-size: var(--fs-base); line-height: 1.45; color: var(--uw-ink-800); }
  .rs-list__tick { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; margin-top: 1px; border-radius: 50%; background: var(--uw-blue-500); color: #fff; }

  .rs-terms { margin: 22px 0 0; text-align: center; font-size: 13px; line-height: 1.45; color: var(--uw-ink-500); }
  .rs-pay { width: 100%; margin-top: 12px; justify-content: center; gap: 10px; }
  .rs-pay[aria-disabled="true"] { opacity: .5; cursor: not-allowed; pointer-events: none; }
  .rs-secure { display: flex; align-items: center; justify-content: center; gap: 6px; margin: 14px 0 0; font-size: 13px; color: var(--uw-ink-500); }
  .rs-unset { margin: 12px 0 0; text-align: center; font-size: 13px; color: var(--uw-red-500); }

  .rs-help { margin: 22px 0 0; padding-top: 18px; border-top: 1px solid var(--uw-border); text-align: center; font-size: var(--fs-14); line-height: 1.5; color: var(--uw-ink-600); }
  .rs-help a { color: var(--uw-blue-500); font-weight: 600; text-decoration: none; }
  .rs-help a:hover { text-decoration: underline; }
</style>
</head>
<body>
<main class="rs">
  <div class="rs-card">
    <img class="rs-logo" src="/assets/usmle-design-system/assets/Logo-Horizontal.svg" alt="USMLE Wise" width="150" height="30" />
    <p class="rs-eyebrow">Webinar offer</p>
    <h1 class="rs-title">Reserve your spot</h1>
    <p class="rs-sub">Lock in your place in <?php echo rs_e($rs_course); ?> with a small deposit. Seats are limited.</p>

    <div class="rs-price">
      <span class="rs-price__amount">$<?php echo (int) $rs_amount; ?></span>
      <span class="rs-price__label">One-time deposit</span>
    </div>

    <ul class="rs-list">
      <?php foreach ($rs_includes as $item): ?>
      <li>
        <span class="rs-list__tick" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
        <span><?php echo rs_e($item); ?></span>
      </li>
      <?php endforeach; ?>
    </ul>

    <p class="rs-terms">The $<?php echo (int) $rs_amount; ?> deposit is non-refundable.</p>

    <?php if ($rs_ready): ?>
    <a class="btn btn--primary btn--lg rs-pay" id="rsPay" href="<?php echo rs_e($rs_pay_link); ?>">Pay $<?php echo (int) $rs_amount; ?> deposit</a>
    <?php else: ?>
    <a class="btn btn--primary btn--lg rs-pay" id="rsPay" href="#" aria-disabled="true" tabindex="-1">Pay $<?php echo (int) $rs_amount; ?> deposit</a>
    <p class="rs-unset">Payment link not set yet. Add it to $rs_pay_link at the top of reserve-your-spot.php.</p>
    <?php endif; ?>

    <p class="rs-secure">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      Secure payment powered by Stripe
    </p>

    <p class="rs-help">Questions before you pay? <a href="<?php echo rs_e($rs_whatsapp); ?>" target="_blank" rel="noopener">Message us on WhatsApp</a></p>
  </div>
</main>

<script>
(function () {
  var pay = document.getElementById('rsPay');
  if (!pay || pay.getAttribute('aria-disabled') === 'true') return;
  pay.addEventListener('click', function () {
    var data = { value: <?php echo (int) $rs_amount; ?>, currency: 'USD', content_name: 'Course deposit' };
    try { if (window.fbq) window.fbq('track', 'InitiateCheckout', data); } catch (_) {}
    try { if (window.gtag) window.gtag('event', 'begin_checkout', { value: data.value, currency: data.currency, items: [{ item_name: data.content_name }] }); } catch (_) {}
  });
})();
</script>
</body>
</html>
