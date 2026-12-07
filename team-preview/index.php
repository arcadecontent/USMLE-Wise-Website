<?php require_once __DIR__ . '/gate.php'; ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <base href="/team-preview/">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mastery platform mockups | USMLE Wise</title>
  <link rel="icon" href="assets/emblem.svg">
  <script src="assets/js/theme.js?v=60d653c997"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;1,8..60,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css?v=60d653c997">
  <link rel="stylesheet" href="assets/css/components.css?v=60d653c997">
  <link rel="stylesheet" href="assets/css/pages.css?v=60d653c997">
</head>
<body class="plain">
  <main class="front">
    <div class="hub__brand">
      <img class="is-light" src="assets/logo-horizontal.svg" alt="USMLE Wise"><img class="is-dark" src="assets/logo-horizontal-dark.svg" alt="USMLE Wise">
      <span class="grow"></span>
      <button type="button" class="btn btn--sm btn--ghost" id="themeBtn" aria-label="Toggle theme"><i data-lucide="moon" class="lucide"></i>Theme</button>
    </div>

    <h1>Mastery platform mockups</h1>
    <nav class="front__cards" aria-label="Choose a role">
      <a class="front__card" href="student/index.php">
        <span class="front__ico"><i data-lucide="graduation-cap" class="lucide"></i></span>
        <span class="front__foot"><span class="front__t">Log in as student</span><i data-lucide="arrow-right" class="lucide front__go"></i></span>
      </a>
      <a class="front__card" href="staff/index.php">
        <span class="front__ico"><i data-lucide="shield-check" class="lucide"></i></span>
        <span class="front__foot"><span class="front__t">Log in as admin</span><i data-lucide="arrow-right" class="lucide front__go"></i></span>
      </a>
    </nav>
  </main>
  <script src="assets/vendor/lucide.min.js?v=60d653c997"></script>
  <script>
    lucide.createIcons();
    document.getElementById('themeBtn').addEventListener('click', function () {
      var n = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', n); try { localStorage.setItem('uw.theme', n); } catch (e) {}
    });
  </script>
</body>
</html>
