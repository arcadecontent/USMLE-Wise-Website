<?php require_once __DIR__ . '/gate.php'; ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <base href="/team-preview/">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mastery platform mockups | USMLE Wise</title>
  <link rel="icon" href="assets/emblem.svg">
  <script src="assets/js/theme.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;1,8..60,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
</head>
<body class="plain">
  <main class="hub">
    <div class="hub__brand">
      <img class="is-light" src="assets/logo-horizontal.svg" alt="USMLE Wise"><img class="is-dark" src="assets/logo-horizontal-dark.svg" alt="USMLE Wise">
      <span class="badge badge--outline">Internal mockups</span>
      <span class="grow"></span>
      <button type="button" class="btn btn--sm btn--ghost" id="themeBtn" aria-label="Toggle theme"><i data-lucide="moon" class="lucide"></i>Theme</button>
    </div>

    <h1>How the <em>Mastery</em> platform should look and behave</h1>
    <p class="hub__lede">Clickable mockups for the developer. Real layouts, real states, fake data. Every screen has a <strong>Dev notes</strong> button in the top bar explaining what it should do and why.</p>
    <div class="hub__row">
      <a class="btn btn--primary btn--lg" href="student/index.php"><i data-lucide="graduation-cap" class="lucide"></i>Start as a student</a>
      <a class="btn btn--lg" href="staff/index.php"><i data-lucide="shield-check" class="lucide"></i>Start as staff</a>
      <a class="btn btn--lg btn--ghost" href="login.php">Sign-in screen</a>
    </div>

    <section class="hub__sec" aria-labelledby="h-stu">
      <div class="section-head"><h2 class="section-title" id="h-stu">Student side</h2><span class="muted" style="font-size:13px">Watch recordings, open files, switch cohorts</span></div>
      <div class="hub__grid">
        <a class="hub__item" href="student/index.php"><span class="hub__num">01</span><span><span class="hub__t">Home</span><div class="hub__d">One big "continue watching" panel, then courses and new files.</div></span></a>
        <a class="hub__item" href="student/courses.php"><span class="hub__num">02</span><span><span class="hub__t">My courses</span><div class="hub__d">Everything they own, plus quiet links to what they do not.</div></span></a>
        <a class="hub__item" href="student/course.php?c=step1-crash"><span class="hub__num">03</span><span><span class="hub__t">Course with cohorts</span><div class="hub__d">Step 1 Crash Course. Pick any of five cohorts, see lessons and files for it.</div></span></a>
        <a class="hub__item" href="student/lesson.php?l=step1-crash.nov26.d4p2"><span class="hub__num">04</span><span><span class="hub__t">Lesson player</span><div class="hub__d">Video, chapters, files with preview, notes, and the cohort switcher.</div></span></a>
        <a class="hub__item" href="student/course.php?c=interview-prep"><span class="hub__num">05</span><span><span class="hub__t">Single-cohort course</span><div class="hub__d">Interview Prep. Same page, no cohort selector, because there is only one.</div></span></a>
        <a class="hub__item" href="student/course.php?c=step1-crash&h=dec26"><span class="hub__num">06</span><span><span class="hub__t">Upcoming cohort (locked)</span><div class="hub__d">December cohort starts tomorrow. Lessons are visible but locked.</div></span></a>
        <a class="hub__item" href="student/files.php"><span class="hub__num">07</span><span><span class="hub__t">Files library</span><div class="hub__d">Every slide deck and handout across all courses, filterable.</div></span></a>
      </div>
    </section>

    <section class="hub__sec" aria-labelledby="h-staff">
      <div class="section-head"><h2 class="section-title" id="h-staff">Staff side</h2><span class="muted" style="font-size:13px">Manage courses, cohorts, uploads and students</span></div>
      <div class="hub__grid">
        <a class="hub__item" href="staff/index.php"><span class="hub__num">08</span><span><span class="hub__t">Overview</span><div class="hub__d">What needs attention today: failed uploads, stalled students.</div></span></a>
        <a class="hub__item" href="staff/courses.php"><span class="hub__num">09</span><span><span class="hub__t">Courses</span><div class="hub__d">All courses with cohort, lesson and student counts.</div></span></a>
        <a class="hub__item" href="staff/course.php?c=step1-crash&h=nov26"><span class="hub__num">10</span><span><span class="hub__t">Course editor</span><div class="hub__d">Cohort tabs, drag to reorder, upload videos, attach files, save bar.</div></span></a>
        <a class="hub__item" href="staff/students.php"><span class="hub__num">11</span><span><span class="hub__t">Students</span><div class="hub__d">Search, filter, and manage a student's access in a side panel.</div></span></a>
      </div>
    </section>

    <section class="hub__sec" aria-labelledby="h-found">
      <div class="section-head"><h2 class="section-title" id="h-found">Foundations</h2></div>
      <div class="hub__grid">
        <a class="hub__item" href="design-kit.php"><span class="hub__num">12</span><span><span class="hub__t">Design kit</span><div class="hub__d">Colors, type, buttons, forms, states. The vocabulary every screen uses.</div></span></a>
        <a class="hub__item" href="login.php"><span class="hub__num">13</span><span><span class="hub__t">Sign in</span><div class="hub__d">One login for students and staff, with error and loading states.</div></span></a>
        <a class="hub__item" href="spec.php"><span class="hub__num">14</span><span><span class="hub__t">Developer handoff (spec)</span><div class="hub__d">Data model, rules, states, and open questions in one document.</div></span></a>
      </div>
    </section>

    <p class="muted" style="margin-top:var(--s-12);font-size:13px;max-width:70ch">All names, emails, dates and numbers are invented. Progress, notes and the chosen cohort are saved in this browser only; use <strong>Reset demo data</strong> in the account menu to start fresh. Press <span class="kbd">/</span> on any screen to try search.</p>
  </main>
  <script src="assets/vendor/lucide.min.js"></script>
  <script>
    lucide.createIcons();
    document.getElementById('themeBtn').addEventListener('click', function () {
      var n = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', n); try { localStorage.setItem('uw.theme', n); } catch (e) {}
    });
  </script>
</body>
</html>
