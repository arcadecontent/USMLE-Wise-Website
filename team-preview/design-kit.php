<?php require_once __DIR__ . '/gate.php'; ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <base href="/team-preview/">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Design kit | USMLE Wise Mastery</title>
  <link rel="icon" href="assets/emblem.svg">
  <script src="assets/js/theme.js?v=b641d07032"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;1,8..60,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css?v=b641d07032">
  <link rel="stylesheet" href="assets/css/components.css?v=b641d07032">
  <link rel="stylesheet" href="assets/css/pages.css?v=b641d07032">
</head>
<body class="plain">
  <main class="kit">
    <div class="row row--between"><a href="index.php" class="small-link"><i data-lucide="arrow-left" class="lucide lucide--sm"></i> All mockups</a>
      <div class="seg" role="group" aria-label="Theme"><button type="button" data-th="light" aria-pressed="true"><i data-lucide="sun" class="lucide lucide--sm"></i>Light</button><button type="button" data-th="dark" aria-pressed="false"><i data-lucide="moon" class="lucide lucide--sm"></i>Dark</button></div></div>
    <div class="eyebrow" style="margin-top:var(--s-8)">Design kit</div>
    <h1 class="page-title" style="font-size:var(--fs-8);margin-top:8px">One vocabulary for every screen</h1>
    <p class="lead" style="margin-top:12px">Same brand as usmlewise.com (blue, red, Geist, Source Serif, JetBrains Mono), tuned for a tool people sit in for hours: calmer color, tighter type, borders instead of shadows. Both themes are first-class because students study late.</p>

    <h2>Color roles</h2>
    <p class="lead">Blue acts. Red warns or goes live, and is never a default button. Everything else is warm-tinted ink.</p>
    <div class="swatches" id="sw"></div>

    <h2>Type</h2>
    <p class="lead">Geist for everything you read and click. Source Serif only for page and course titles, so the app still feels like the site. Mono for tiny labels and times. Fixed sizes, not fluid.</p>
    <div class="type-spec panel panel--pad">
      <div><span class="mono">Page title 28</span><span class="page-title">Good evening, Layla</span></div>
      <div><span class="mono">Section 18 / 600</span><span class="section-title">Your courses</span></div>
      <div><span class="mono">Body 14 / 400</span><span>Day 4 Part 2: Lung pathology. Obstructive vs restrictive disease.</span></div>
      <div><span class="mono">Secondary 13</span><span class="muted" style="font-size:var(--fs-2)">Dr. Omar Siddiqui &middot; 48 min &middot; 2 files</span></div>
      <div style="border:0"><span class="mono">Eyebrow mono 11</span><span class="eyebrow">Step 1 Crash Course &middot; Day 4</span></div>
    </div>

    <h2>Buttons</h2>
    <p class="lead">One primary per view. Secondary is the default. Danger only confirms something destructive.</p>
    <div class="kit__demo">
      <button class="btn btn--primary" type="button"><i data-lucide="play" class="lucide"></i>Resume</button>
      <button class="btn" type="button">Secondary</button>
      <button class="btn btn--ghost" type="button">Ghost</button>
      <button class="btn btn--danger" type="button"><i data-lucide="trash-2" class="lucide"></i>Delete</button>
      <button class="btn btn--primary" type="button" disabled>Disabled</button>
      <button class="btn btn--primary is-loading" type="button">Saving</button>
      <button class="btn btn--icon" type="button" aria-label="Download"><i data-lucide="download" class="lucide"></i></button>
      <button class="btn btn--sm" type="button">Small</button>
      <button class="btn btn--primary btn--lg" type="button">Large</button>
    </div>

    <h2>Form controls</h2>
    <div class="kit__demo" style="align-items:flex-start">
      <div class="field" style="width:240px"><label for="k1">Title</label><input class="input" id="k1" value="Lung pathology"></div>
      <div class="field" style="width:240px"><label for="k2">With error</label><input class="input" id="k2" aria-invalid="true" value="not-an-email"><span class="error-text">Enter a valid email address.</span></div>
      <div class="field" style="width:200px"><label for="k3">Select</label><select class="select" id="k3"><option>Published</option><option>Draft</option></select></div>
      <div class="field" style="width:200px"><label for="k4">Search</label><div class="input-icon"><i data-lucide="search" class="lucide"></i><input class="input" id="k4" placeholder="Search files"></div></div>
      <label class="check"><input type="checkbox" checked><span>Checkbox</span></label>
      <label class="row row--tight"><input type="checkbox" class="switch" checked><span>Switch</span></label>
      <div class="seg" role="group"><button aria-pressed="true" type="button">Monthly</button><button aria-pressed="false" type="button">Yearly</button></div>
    </div>

    <h2>Badges, chips, progress</h2>
    <div class="kit__demo">
      <span class="badge">Neutral</span><span class="badge badge--accent">Your cohort</span><span class="badge badge--ok">Published</span><span class="badge badge--warn"><i data-lucide="loader" class="lucide"></i>Processing</span><span class="badge badge--live"><span class="badge__dot"></span>Live now</span><span class="badge badge--outline"><i data-lucide="lock" class="lucide"></i>Opens Dec 8</span>
      <button class="chip" aria-pressed="true" type="button">PDF <span class="n">12</span></button><button class="chip" aria-pressed="false" type="button">Slides <span class="n">25</span></button>
      <div style="width:180px"><div class="progress"><span style="width:36%"></span></div></div><div style="width:180px"><div class="progress is-done"><span style="width:100%"></span></div></div>
    </div>

    <h2>Lesson and file tokens</h2>
    <p class="lead">No stock photos. A lesson thumbnail is a title card: the day number, the subject, and a pulse line. File types get a quiet color so a list scans at a glance.</p>
    <div class="kit__demo" style="align-items:flex-start">
      <div style="width:260px" id="kitThumb"></div>
      <div class="row" style="align-items:flex-start"><span id="fts" class="row"></span></div>
    </div>

    <h2>Tabs, menus, toasts</h2>
    <div class="panel panel--pad">
      <div class="tabs" role="tablist"><button class="tab" role="tab" aria-selected="true" type="button">Lessons <span class="n">25</span></button><button class="tab" role="tab" aria-selected="false" type="button">Files <span class="n">62</span></button><button class="tab" role="tab" aria-selected="false" type="button">About</button></div>
      <div class="row row--wrap" style="margin-top:var(--s-5)"><button class="btn" id="menuDemo" type="button" aria-haspopup="true" aria-expanded="false">Open menu<i data-lucide="chevron-down" class="lucide lucide--sm"></i></button><button class="btn" id="toastDemo" type="button">Show toast</button><button class="btn" id="toastUndo" type="button">Toast with undo</button></div>
    </div>

    <h2>States</h2>
    <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px">
      <div class="panel"><div class="empty"><i data-lucide="file-search" class="lucide"></i><h3>No files match</h3><p>Try fewer filters, or search by a word from the title.</p><button class="btn" type="button">Clear filters</button></div></div>
      <div class="panel panel--pad stack" style="gap:10px"><div class="eyebrow">Loading: skeleton, not spinner</div><div class="skeleton" style="height:120px"></div><div class="skeleton" style="height:14px;width:70%"></div><div class="skeleton" style="height:14px;width:45%"></div></div>
      <div class="stack" style="gap:10px"><div class="callout"><i data-lucide="info" class="lucide"></i><div>Info: students can watch every cohort.</div></div><div class="callout callout--warn"><i data-lucide="triangle-alert" class="lucide"></i><div>Warning: 3 unsaved changes.</div></div><div class="callout callout--live"><i data-lucide="circle-alert" class="lucide"></i><div>Error: the upload stopped at 41%.</div></div></div>
    </div>
  </main>
  <script src="assets/vendor/lucide.min.js?v=b641d07032"></script>
  <script src="assets/js/mock-data.js?v=b641d07032"></script>
  <script src="assets/js/app.js?v=b641d07032"></script>
  <script>
    var roles = [['--bg','Canvas'],['--surface','Surface'],['--surface-2','Sunk'],['--sidebar','Sidebar'],['--text','Text'],['--text-3','Muted text'],['--accent','Accent (blue)'],['--accent-soft','Accent soft'],['--live','Live / error (red)'],['--ok','Success'],['--warn','Warning'],['--stage','Video stage']];
    function swatches() { var cs = getComputedStyle(document.documentElement); document.getElementById('sw').innerHTML = roles.map(function (r) { return '<div class="sw"><i style="background:var(' + r[0] + ');border-bottom:1px solid var(--line)"></i><span>' + r[1] + '<b>' + r[0] + ' ' + cs.getPropertyValue(r[0]).trim() + '</b></span></div>'; }).join(''); }
    swatches();
    var l = MOCK.getLesson('step1-crash.nov26.d4p2');
    document.getElementById('kitThumb').innerHTML = UW.thumb(l);
    document.getElementById('fts').innerHTML = ['pdf','pptx','docx','xlsx','zip'].map(function (t) { return UW.fileTile(t); }).join('');
    UW.$$('[data-th]').forEach(function (b) { b.addEventListener('click', function () { document.documentElement.setAttribute('data-theme', b.dataset.th); try { localStorage.setItem('uw.theme', b.dataset.th); } catch (e) {} UW.$$('[data-th]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); swatches(); }); });
    var cur = document.documentElement.getAttribute('data-theme'); UW.$$('[data-th]').forEach(function (x) { x.setAttribute('aria-pressed', String(x.dataset.th === cur)); });
    document.getElementById('menuDemo').addEventListener('click', function (e) {
      var n = UW.el('<div role="menu"><button class="menu-item" type="button" role="menuitem">' + UW.i('eye') + 'Preview</button><button class="menu-item" type="button" role="menuitem">' + UW.i('download') + 'Download</button><div class="menu-sep"></div><button class="menu-item" type="button" role="menuitem" style="color:var(--live)">' + UW.i('trash-2') + 'Delete</button></div>');
      UW.popover(e.currentTarget, n);
    });
    document.getElementById('toastDemo').addEventListener('click', function () { UW.toast('Marked complete'); });
    document.getElementById('toastUndo').addEventListener('click', function () { UW.toast('Lesson deleted', { icon: 'trash-2', action: { label: 'Undo', fn: function () { UW.toast('Restored'); } } }); });
    UW.icons();
  </script>
</body>
</html>
