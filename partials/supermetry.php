<?php
// Supermetry site monitoring (app.supermetry.com, site "usmlewise-com").
// Added 2026-11-29 at Dr. Kaushik's request. One shared file so the script ID
// only ever changes here. Included from partials/head.php and from the pages
// that carry their own <head>, the same places as partials/meta-pixel.php.
//
// partials/head.php sets $uw_supermetry_consent_gated = true so the script
// loads only while "Analytics" is allowed (js/consent.js), like GA4. The
// standalone landing pages don't load consent.js, so they get the plain tag.
$UW_SUPERMETRY_SRC = 'https://app.supermetry.com/js/xdiztvvqsuw7.js';
$uw_supermetry_consent_gated = isset($uw_supermetry_consent_gated) ? $uw_supermetry_consent_gated : false;
?><?php if ($uw_supermetry_consent_gated): ?><!-- Supermetry monitoring (loads only after analytics is allowed) -->
<script>
  uwConsent.onGrant('analytics', function () {
    var s = document.createElement('script');
    s.defer = true;
    s.src = '<?php echo $UW_SUPERMETRY_SRC; ?>';
    document.head.appendChild(s);
  });
</script>
<?php else: ?><!-- Supermetry monitoring -->
<script defer src="<?php echo $UW_SUPERMETRY_SRC; ?>"></script>
<?php endif; ?>
