<?php require_once __DIR__ . '/gate.php'; ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <base href="/team-preview/">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in | USMLE Wise Mastery</title>
  <link rel="icon" href="assets/emblem.svg">
  <script src="assets/js/theme.js?v=644ffc36ae"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;1,8..60,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css?v=644ffc36ae">
  <link rel="stylesheet" href="assets/css/components.css?v=644ffc36ae">
  <link rel="stylesheet" href="assets/css/pages.css?v=644ffc36ae">
</head>
<body class="plain">
  <div class="login">
    <main class="login__form">
      <div class="login__box">
        <div class="hub__brand" style="margin-bottom:var(--s-10)"><img class="is-light" src="assets/logo-horizontal.svg" alt="USMLE Wise"><img class="is-dark" src="assets/logo-horizontal-dark.svg" alt="USMLE Wise"></div>
        <h1 class="page-title">Welcome back</h1>
        <p class="page-sub" style="font-size:var(--fs-3)">Sign in to continue your courses.</p>
        <form id="f" class="stack" style="margin-top:var(--s-6)" novalidate>
          <div class="field"><label for="email">Email</label><input class="input" id="email" type="email" autocomplete="username" placeholder="you@example.com" value="layla.haddad@example.com"><div class="error-text" id="emailErr" hidden></div></div>
          <div class="field"><div class="row row--between"><label for="pw">Password</label><a href="#" id="forgot" class="small-link">Forgot password?</a></div>
            <div style="position:relative"><input class="input" id="pw" type="password" autocomplete="current-password" placeholder="Your password" style="padding-left:12px;padding-right:44px"><button type="button" class="btn btn--ghost btn--icon btn--sm" id="showPw" aria-label="Show password" aria-pressed="false" style="position:absolute;right:3px;top:3px"><i data-lucide="eye" class="lucide"></i></button></div>
            <div class="error-text" id="pwErr" hidden></div></div>
          <label class="check"><input type="checkbox" checked> <span>Keep me signed in on this device</span></label>
          <div id="formErr" class="callout callout--live" hidden><i data-lucide="circle-alert" class="lucide"></i><div id="formErrTxt"></div></div>
          <button type="submit" class="btn btn--primary btn--lg btn--block" id="go">Sign in</button>
        </form>
        <div class="divider"></div>
        <p class="eyebrow" style="margin-bottom:10px">Demo shortcuts</p>
        <div class="row row--wrap"><a class="btn btn--sm" href="student/index.php"><i data-lucide="graduation-cap" class="lucide lucide--sm"></i>Open as student</a><a class="btn btn--sm" href="staff/index.php"><i data-lucide="shield-check" class="lucide lucide--sm"></i>Open as staff</a><a class="btn btn--sm btn--ghost" href="index.php">All mockups</a></div>
      </div>
    </main>
    <aside class="login__art" aria-hidden="true">
      <div class="thumb"><div class="thumb__day" style="font-size:12cqw;top:10cqw;max-width:80cqw;line-height:1.05">Every recording, every cohort.</div></div>
      <blockquote>Pick up exactly where you stopped.</blockquote>
    </aside>
  </div>
  <script src="assets/vendor/lucide.min.js?v=644ffc36ae"></script>
  <script>
    lucide.createIcons();
    var $ = function (id) { return document.getElementById(id); };
    $('showPw').addEventListener('click', function () { var on = $('pw').type === 'password'; $('pw').type = on ? 'text' : 'password'; this.setAttribute('aria-pressed', String(on)); this.setAttribute('aria-label', on ? 'Hide password' : 'Show password'); this.innerHTML = '<i data-lucide="' + (on ? 'eye-off' : 'eye') + '" class="lucide"></i>'; lucide.createIcons(); });
    $('forgot').addEventListener('click', function (e) { e.preventDefault(); $('formErr').hidden = false; $('formErr').className = 'callout'; $('formErrTxt').textContent = 'We would email a reset link to ' + ($('email').value || 'your address') + '.'; });
    $('f').addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = true, email = $('email').value.trim(), pw = $('pw').value;
      $('formErr').hidden = true;
      $('emailErr').hidden = !!(/^\S+@\S+\.\S+$/.test(email)); if (!$('emailErr').hidden) { $('emailErr').textContent = 'Enter a valid email address.'; ok = false; }
      $('email').setAttribute('aria-invalid', String(!$('emailErr').hidden));
      $('pwErr').hidden = !!pw; if (!$('pwErr').hidden) { $('pwErr').textContent = 'Enter your password.'; ok = false; }
      $('pw').setAttribute('aria-invalid', String(!$('pwErr').hidden));
      if (!ok) { ($('emailErr').hidden ? $('pw') : $('email')).focus(); return; }
      var b = $('go'); b.classList.add('is-loading');
      setTimeout(function () {
        if (pw === 'wrong') { b.classList.remove('is-loading'); $('formErr').hidden = false; $('formErr').className = 'callout callout--live'; $('formErrTxt').textContent = 'That email and password do not match. Check for typos or reset your password.'; return; }
        location.href = /staff|omar/.test(email) ? 'staff/index.php' : 'student/index.php';
      }, 900);
    });
  </script>
</body>
</html>
