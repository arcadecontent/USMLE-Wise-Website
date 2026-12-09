/* Staff: create a new course. Four short steps beside a live preview of the course card.
   The result is saved as a DRAFT and opens in the course editor, where recordings are uploaded and
   the course is published when ready. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  window.UW_NOTES = [
    { tag: 'Goal', title: 'A new course in a few minutes', body: 'Four short steps: <b>Basics</b> (title, one-line description, categories, cover), <b>Lessons</b> (how it runs, the first cohort, the lesson plan), <b>Price and page</b> (paid or free, free previews, About, what students will learn, mentors, website link) and <b>Review</b>. The card on the right shows how the course will look in All courses while it is being filled in.' },
    { tag: 'Draft', title: 'Nothing is visible until it is published', body: 'Create course saves a <b>draft</b> and opens it in the course editor. Students cannot see it. Staff upload recordings there and press <b>Publish</b> when ready, which puts it in All courses at its price. A draft can be deleted from the editor.' },
    { tag: 'Not a new run', title: 'Stops duplicates before they happen', body: 'If the title looks like an existing course (for example "Step 1 Crash Course January 2027"), the page asks whether it is a new run, and offers to add a cohort to that course instead. This is what creates the separate courses that later need <b>Merge courses</b>. It is a suggestion, never a block.' },
    { tag: 'Lesson plan', title: 'Optional, and fast to type', body: 'Plan the days (or modules, weeks, sessions) and lesson titles now, copy the plan from another course, or skip it and add lessons while uploading. Planned lessons appear in the editor as <b>Awaiting recording</b>. Enter adds the next lesson, Backspace on an empty one removes it. Removing a whole day can be undone from the message that appears.' },
    { tag: 'Cohorts', title: 'In cohorts or on demand', body: 'A course that runs on dates gets its first cohort here (name, dates, instructor; the name fills in from the start month). Later runs are new cohorts of the same course, never new courses. An on-demand course has one set of lessons and no dates.' },
    { tag: 'Cover', title: 'Photo, upload or title card', body: 'Pick a photo already used on the site, upload one (it is resized in the browser), or use the generated title card. The real build should store uploads with the other media and let staff set the focal point.' },
    { tag: 'Saved as you go', title: 'Leaving does not lose work', body: 'The form is kept in the browser as it is typed. Coming back shows a note with <b>Start over</b>. The real build should keep the draft on the server, per staff member.' },
    { tag: 'Afterwards', title: 'Everything stays editable', body: 'Every field set here should be editable later in the course editor. The mock wires categories, price and the website link there today; title, description, cover, About and the learning points still need fields in the editor.' }
  ];
  U.shell({ role: 'staff', active: 'courses', crumbs: [['Courses', 'courses.php'], ['New course']] });

  var INSTR = Object.keys(M.INSTRUCTORS).map(function (k) { return M.INSTRUCTORS[k]; });
  var PHOTOS = [['step1-crash', 'Step 1 Crash Course'], ['step2-crash', 'Step 2 CK Crash Course'], ['step3-crash', 'Step 3 Crash Course'], ['step1-plan', 'Step 1 Study Plan Workshop'], ['interview-prep', 'Interview Prep Intensive'], ['eras-cv', 'CV & ERAS Masterclass'], ['research-wise', 'Research Wise']]
    .map(function (p) { return { src: 'assets/img/courses/' + p[0] + '.webp', from: p[1] }; });
  var STEPS = ['Basics', 'Lessons', 'Price and page', 'Review'];
  var GROUPS = ['Day', 'Module', 'Week', 'Session'];
  var seq = 0;
  function nid(p) { return p + Date.now().toString(36) + (++seq); }
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }
  function blank() {
    return { v: 1, step: 1, seen: 1, title: '', blurb: '', cats: [], main: '', photo: '', dismissDup: '',
      mode: 'cohort', cname: '', cnameTouched: false, start: '', end: '', instructor: INSTR[0], groupBy: 'Day', copyFrom: '',
      plan: [{ id: nid('g'), t: '', lessons: [{ id: nid('l'), t: '' }] }],
      price: 'paid', amount: '', preview: [], about: '', learn: [''], mentors: [INSTR[0]], mentorsTouched: false, url: '' };
  }
  var kept = U.store.get('newCourse', null);
  var resumed = !!(kept && kept.v === 1 && (kept.title || kept.blurb || kept.step > 1));
  var st = resumed ? kept : blank();
  var timer = null;
  function save() { clearTimeout(timer); timer = setTimeout(function () { U.store.set('newCourse', st); }, 200); }

  var page = document.getElementById('page');

  /* ---------- shape ---------- */
  function lessonsIn(g) { return g.lessons.filter(function (l) { return l.t.trim(); }); }
  function cleanPlan() { return st.plan.map(function (g) { return { id: g.id, t: g.t.trim(), lessons: lessonsIn(g) }; }).filter(function (g) { return g.lessons.length; }); }
  function counts() { var p = cleanPlan(); return { groups: p.length, lessons: p.reduce(function (n, g) { return n + g.lessons.length; }, 0) }; }
  function format() { return st.mode === 'cohort' ? 'Recorded live sessions' : 'Self-paced'; }
  function mainCat() { return st.cats.indexOf(st.main) > -1 ? st.main : st.cats[0] || ''; }
  function monthName(iso) { var d = new Date(iso + 'T12:00:00'); return d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); }
  function allExisting() { return M.COURSES.concat(M.CATALOG, M.DRAFTS); }
  function taken(t) { var k = t.trim().toLowerCase(); return allExisting().some(function (c) { return c.title.toLowerCase() === k || (c.short || '').toLowerCase() === k; }); }
  function priceText() { return st.price === 'free' ? 'Free' : st.amount ? '$' + (+st.amount) : 'No price yet'; }

  /* ---------- "is this really a new course, or a new run of one we have?" ---------- */
  var STOP = ' the a an and of for to with in course courses usmle cohort run batch edition class '.split(' ');
  var WHEN = 'january february march april may june july august september october november december jan feb mar apr jun jul aug sep sept oct nov dec spring summer fall autumn winter'.split(' ');
  function toks(t) { return String(t || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim().split(' ').filter(function (w) { return w && STOP.indexOf(w) < 0 && WHEN.indexOf(w) < 0 && !/^(19|20)\d\d$/.test(w); }); }
  function similar(title) {
    var a = toks(title); if (a.length < 2) return null;
    var best = null;
    allExisting().forEach(function (c) {
      [c.title, c.short].forEach(function (name) {
        var b = toks(name); if (!b.length) return;
        var hit = a.filter(function (w) { return b.indexOf(w) > -1; }).length, score = hit / Math.min(a.length, b.length);
        if (hit >= 2 && score >= 0.75 && (!best || score > best.score)) best = { c: c, score: score };
      });
    });
    return best && best.c;
  }

  /* ---------- page frame ---------- */
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">New course</h1><p class="page-sub">Set up the basics, plan the lessons and set a price. It is saved as a draft, so students see nothing until you publish it.</p></div></div>' +
    '<div id="resume"></div><ol class="flow-steps nc-steps" id="steps" aria-label="Steps"></ol>' +
    '<div class="nc-grid"><div class="nc-main"><section class="panel" id="stepPanel" aria-labelledby="stepH"></section></div>' +
    '<aside class="nc-side" aria-labelledby="cardH"><div class="eyebrow" id="cardH">Preview in All courses</div><div class="nc-card" id="card" inert></div><p class="hint">How the course card will look to students. They cannot see it until you publish.</p></aside></div>';
  var panel = document.getElementById('stepPanel');

  function renderResume() {
    document.getElementById('resume').innerHTML = resumed ? '<div class="callout" style="margin-bottom:var(--s-5)">' + U.i('history') + '<div class="grow">Picking up the course you started earlier' + (st.title ? ': <strong>' + U.esc(st.title) + '</strong>' : '') + '.</div><button type="button" class="btn btn--sm" id="startOver">Start over</button></div>' : '';
    var so = document.getElementById('startOver');
    if (so) so.addEventListener('click', function () { U.store.del('newCourse'); st = blank(); resumed = false; renderAll(true); U.toast('Started a new course from scratch', { icon: 'rotate-ccw' }); });
  }
  function renderSteps() {
    document.getElementById('steps').innerHTML = STEPS.map(function (s, i) {
      var n = i + 1, cur = n === st.step, cls = cur ? 'is-current' : n < st.step ? 'is-done' : '';
      var inner = '<span class="flow-steps__n">' + n + '</span>' + s;
      return '<li class="' + cls + '"' + (cur ? ' aria-current="step"' : '') + '>' + (!cur && n <= st.seen ? '<button type="button" class="nc-step" data-go="' + n + '">' + inner + '</button>' : inner) + '</li>';
    }).join('');
  }
  function renderCard() {
    var c = { id: 'preview', title: st.title.trim() || 'Your course title', short: st.title.trim() || 'Your course title', exam: mainCat() || 'Category', format: format(),
      blurb: st.blurb.trim() || 'Your one-line description appears here.', price: st.price === 'free' ? 0 : (st.amount ? +st.amount : '–'), hours: 0, lessons: counts().lessons,
      cohorts: st.mode === 'cohort' && st.start ? [{ start: st.start }] : null, photo: st.photo || null };
    document.getElementById('card').innerHTML = U.availCard(c).replace(/ href="[^"]*"/g, '');
  }
  function renderAll(focusHead) { renderResume(); renderSteps(); renderStep(focusHead); }

  /* ---------- steps ---------- */
  function err(id) { return '<div class="nc-err" id="e-' + id + '" aria-live="polite"></div>'; }
  function head(n, sub) { return '<div class="panel__head"><div><h2 class="section-title" id="stepH" tabindex="-1" style="font-size:var(--fs-5)">' + STEPS[n - 1] + '</h2>' + (sub ? '<p class="muted" style="font-size:var(--fs-3);margin-top:2px">' + sub + '</p>' : '') + '</div><span class="pct">Step ' + n + ' of 4</span></div>'; }
  function foot() {
    return '<div class="nc-foot">' + (st.step > 1 ? '<button type="button" class="btn" id="back">' + U.i('arrow-left') + 'Back</button>' : '<a class="btn btn--ghost" href="courses.php">Cancel</a>') + '<span class="grow"></span>' +
      (st.step < 4 ? '<button type="button" class="btn btn--primary" id="next">Continue' + U.i('arrow-right') + '</button>' : '<button type="button" class="btn btn--primary" id="create">' + U.i('plus') + 'Create course</button>') + '</div>';
  }

  function step1() {
    return head(1, 'What the course is and how it is listed.') + '<div class="panel--pad nc-body">' +
      '<div class="field"><label for="f-title">Course title</label><input class="input" id="f-title" maxlength="90" autocomplete="off" value="' + U.esc(st.title) + '" placeholder="For example: Step 3 CCS Bootcamp" aria-describedby="e-title">' + err('title') + '<div id="dup"></div></div>' +
      '<div class="field"><label for="f-blurb">One-line description</label><textarea class="textarea" id="f-blurb" rows="2" maxlength="160" placeholder="What students get, in one sentence" aria-describedby="blurbHint e-blurb" style="min-height:64px">' + U.esc(st.blurb) + '</textarea><div class="row row--between hint" id="blurbHint"><span>Shown on the course card and at the top of its page.</span><span class="mono" id="blurbN">' + st.blurb.length + '/160</span></div>' + err('blurb') + '</div>' +
      '<div class="field"><span class="label" id="catL">Categories</span><div class="row row--tight row--wrap" role="group" aria-labelledby="catL" id="cats">' + catChips() + '</div><div id="mainRow"></div><div class="hint">Students find the course under every category it is in. With more than one, pick the main one: it is printed on the card.</div>' + err('cats') + '</div>' +
      '<div class="field"><span class="label" id="phL">Cover photo <span class="muted" style="font-weight:400">(optional)</span></span><div class="nc-photos" role="group" aria-labelledby="phL" id="photos">' + photoTiles() + '</div><input type="file" id="f-photo" accept="image/jpeg,image/png,image/webp" hidden><div class="hint">Use a photo from the site, upload your own, or keep the title card (the course name on a dark background).</div></div>' +
      '</div>';
  }
  function catChips() { return M.CATEGORIES.map(function (k) { return '<button type="button" class="chip" data-cat="' + U.esc(k) + '" aria-pressed="' + (st.cats.indexOf(k) > -1) + '">' + U.esc(k) + '</button>'; }).join(''); }
  function mainRow() {
    return st.cats.length > 1 ? '<div class="row row--tight" style="margin-top:var(--s-3)"><label for="f-main" style="font-size:13px">Main category</label><select class="select" id="f-main" style="width:auto">' + st.cats.map(function (k) { return '<option' + (k === mainCat() ? ' selected' : '') + '>' + U.esc(k) + '</option>'; }).join('') + '</select></div>' : '';
  }
  function photoTiles() {
    var up = /^data:/.test(st.photo);
    return '<button type="button" class="nc-photo nc-photo--card" data-photo="" aria-pressed="' + !st.photo + '"><span class="nc-photo__card">' + U.esc(st.title.trim() || 'Title card') + '</span><span class="nc-photo__lbl">Title card</span></button>' +
      PHOTOS.map(function (p, i) { return '<button type="button" class="nc-photo" data-photo="' + p.src + '" aria-pressed="' + (st.photo === p.src) + '" aria-label="Photo used by ' + U.esc(p.from) + '"><img src="' + U.photoSrc(p.src) + '" alt="" loading="lazy"></button>'; }).join('') +
      '<button type="button" class="nc-photo nc-photo--up" id="photoUp" aria-pressed="' + up + '"' + (up ? ' aria-label="Your uploaded photo. Choose another file"' : '') + '>' + (up ? '<img src="' + st.photo + '" alt=""><span class="nc-photo__lbl">Replace</span>' : U.i('upload') + '<span class="nc-photo__lbl">Upload</span>') + '</button>';
  }
  function paintDup() {
    var host = document.getElementById('dup'); if (!host) return;
    var c = similar(st.title);
    host.innerHTML = c && st.dismissDup !== c.id ? '<div class="callout callout--warn nc-dup">' + U.i('copy') + '<div class="grow"><strong>Is this a new run of ' + U.esc(c.title) + '?</strong> A new run works best as a new cohort of that course: students see one course with every run inside it, and nothing has to be merged later.' +
      '<div class="row row--tight row--wrap" style="margin-top:10px"><a class="btn btn--sm" href="course.php?c=' + encodeURIComponent(c.id) + '">' + U.i('calendar-plus', 'lucide--sm') + 'Add a cohort to it instead</a><button type="button" class="btn btn--sm btn--ghost" data-nodup="' + U.esc(c.id) + '">No, this is a different course</button></div></div></div>' : '';
    U.icons();
  }

  function step2() {
    var ins = function (id) { return '<select class="select" id="' + id + '">' + INSTR.map(function (n) { return '<option' + (n === st.instructor ? ' selected' : '') + '>' + U.esc(n) + '</option>'; }).join('') + '</select>'; };
    var sources = allExisting().filter(function (c) { return outlineOf(c.id).groups.length; });
    return head(2, 'How the course runs, and the lessons it will have.') + '<div class="panel--pad nc-body">' +
      '<div class="field"><span class="label" id="modeL">How students take it</span><div class="nc-opts" role="radiogroup" aria-labelledby="modeL">' +
        opt('cohort', 'calendar-days', 'In cohorts', 'Runs on set dates, taught live and recorded. Each run is a cohort, and students can watch every cohort.') +
        opt('ondemand', 'play-circle', 'On demand', 'Self-paced recordings, available any time. One set of lessons, no dates.') + '</div></div>' +
      (st.mode === 'cohort'
        ? '<div class="field"><span class="label">First cohort</span><div class="edit-grid edit-grid--4"><div class="field"><label for="f-cname">Name</label><input class="input" id="f-cname" value="' + U.esc(st.cname) + '" placeholder="Fills in from the start date" aria-describedby="e-cname">' + err('cname') + '</div><div class="field"><label for="f-start">Starts</label><input class="input" id="f-start" type="date" value="' + st.start + '" aria-describedby="e-dates"></div><div class="field"><label for="f-end">Ends</label><input class="input" id="f-end" type="date" value="' + st.end + '" aria-describedby="e-dates">' + err('dates') + '</div><div class="field"><label for="f-instr">Instructor</label>' + ins('f-instr') + '</div></div><div class="hint">Later runs are added to this course as new cohorts, not as new courses.</div></div>'
        : '<div class="field" style="max-width:340px"><label for="f-instr">Instructor</label>' + ins('f-instr') + '</div>') +
      '<hr class="divider" style="margin:var(--s-2) 0">' +
      '<div class="field"><div class="row row--between row--wrap" style="gap:var(--s-2)"><span class="label" id="planL">Lesson plan <span class="muted" style="font-weight:400">(optional)</span></span><span class="pct" id="planN"></span></div>' +
        '<div class="hint" style="margin-top:-2px">Planned lessons wait in the course editor as &ldquo;Awaiting recording&rdquo; until you upload their video. You can also skip this and add lessons while uploading.</div>' +
        '<div class="nc-planbar"><div class="row row--tight"><span style="font-size:13px" id="byL">Group lessons by</span><div class="seg" role="group" aria-labelledby="byL">' + GROUPS.map(function (g) { return '<button type="button" data-by="' + g + '" aria-pressed="' + (st.groupBy === g) + '">' + g + '</button>'; }).join('') + '</div></div>' +
        (sources.length ? '<div class="row row--tight nc-copy"><label for="f-copy" style="font-size:13px">Copy the plan from</label><select class="select" id="f-copy" style="width:auto;max-width:260px"><option value="">Choose a course</option>' + sources.map(function (c) { return '<option value="' + c.id + '"' + (st.copyFrom === c.id ? ' selected' : '') + '>' + U.esc(c.short || c.title) + '</option>'; }).join('') + '</select><button type="button" class="btn btn--sm" id="copyGo">' + U.i('copy', 'lucide--sm') + 'Copy</button></div>' : '') + '</div>' +
        '<div id="plan"></div></div>' +
      '</div>';
  }
  function opt(v, icon, t, d) { return '<button type="button" class="nc-opt" role="radio" data-mode="' + v + '" aria-checked="' + (st.mode === v) + '"><span class="nc-opt__ico">' + U.i(icon) + '</span><span><span class="nc-opt__t">' + t + '</span><span class="nc-opt__d">' + d + '</span></span></button>'; }
  function outlineOf(id) {
    var cat = M.getCatalog(id);
    if (cat) return { by: cat.dayLabel || 'Module', groups: cat.outline.map(function (m) { return { t: m.t, lessons: m.lessons.map(function (l) { return l.t; }) }; }) };
    var c = M.getCourse(id), cur = M.CURRICULUM[id] || [];
    return { by: (c && c.dayLabel) || 'Day', groups: cur.map(function (d) { return { t: d.t, lessons: d.l.map(function (x) { return x[0]; }) }; }) };
  }
  function renderPlan(focus) {
    var host = document.getElementById('plan'); if (!host) return;
    host.innerHTML = (st.plan.length ? st.plan.map(function (g, gi) {
      var lab = st.groupBy + ' ' + (gi + 1);
      return '<section class="pgroup"><div class="pgroup__head"><span class="pgroup__n mono">' + U.esc(lab) + '</span><input class="input" data-gt="' + g.id + '" value="' + U.esc(g.t) + '" placeholder="Topic, for example Cardiology" aria-label="' + U.esc(lab) + ' title" aria-describedby="e-g-' + g.id + '"><button type="button" class="btn btn--sm btn--ghost btn--icon" data-rmg="' + g.id + '" aria-label="Remove ' + U.esc(lab) + '">' + U.i('trash-2', 'lucide--sm') + '</button></div>' + err('g-' + g.id) +
        '<ol class="plessons">' + g.lessons.map(function (l, li) {
          var n = (gi + 1) + '.' + (li + 1);
          return '<li class="plesson"><span class="plesson__n mono">' + n + '</span><input class="input" data-lt="' + l.id + '" data-g="' + g.id + '" value="' + U.esc(l.t) + '" placeholder="Lesson title" aria-label="' + U.esc(lab) + ', lesson ' + (li + 1) + ' title"><button type="button" class="btn btn--sm btn--ghost btn--icon" data-rml="' + l.id + '" data-g="' + g.id + '" aria-label="Remove lesson ' + n + '">' + U.i('x', 'lucide--sm') + '</button></li>';
        }).join('') + '</ol><button type="button" class="btn btn--sm btn--ghost nc-addl" data-addl="' + g.id + '">' + U.i('plus', 'lucide--sm') + 'Add lesson</button></section>';
    }).join('') : '<div class="nc-empty">No lessons planned. That is fine: add them in the course editor as you upload recordings.</div>') +
      '<button type="button" class="btn btn--sm" id="addGroup">' + U.i('plus', 'lucide--sm') + 'Add ' + st.groupBy.toLowerCase() + '</button>';
    paintPlanN(); U.icons();
    if (focus) { var el = U.$(focus); if (el) { el.focus(); if (el.setSelectionRange && el.value != null) { var n = el.value.length; try { el.setSelectionRange(n, n); } catch (e) {} } } }
  }
  function paintPlanN() { var n = counts(), el = document.getElementById('planN'); if (el) el.textContent = n.lessons ? plural(n.groups, st.groupBy.toLowerCase()) + ' · ' + plural(n.lessons, 'lesson') : 'Nothing planned yet'; }
  function group(id) { return st.plan.filter(function (g) { return g.id === id; })[0]; }

  function step3() {
    var flat = []; cleanPlan().forEach(function (g, gi) { g.lessons.forEach(function (l, li) { flat.push({ id: l.id, n: (gi + 1) + '.' + (li + 1), t: l.t }); }); });
    st.preview = st.preview.filter(function (id) { return flat.some(function (l) { return l.id === id; }); });
    var prev = st.price === 'free' ? '<div class="hint">Every lesson of a free course can be watched, so there is nothing to pick.</div>'
      : flat.length ? '<div class="nc-prev">' + flat.map(function (l) { return '<label class="check"><input type="checkbox" data-prev="' + l.id + '"' + (st.preview.indexOf(l.id) > -1 ? ' checked' : '') + '><span><span class="mono muted" style="font-size:12px;margin-right:8px">' + l.n + '</span>' + U.esc(l.t) + '</span></label>'; }).join('') + '</div><div class="hint">People who have not enrolled can watch these once they are recorded. Files and notes stay locked.</div>'
      : '<div class="hint">Plan lessons in step 2 to pick free previews here. You can also turn them on later in the course editor.</div>';
    return head(3, 'What it costs, and what students read before they buy.') + '<div class="panel--pad nc-body">' +
      '<div class="field"><span class="label" id="prL">Price</span><div class="row row--wrap"><div class="seg" role="group" aria-labelledby="prL"><button type="button" data-price="paid" aria-pressed="' + (st.price === 'paid') + '">Paid</button><button type="button" data-price="free" aria-pressed="' + (st.price === 'free') + '">Free</button></div>' +
        (st.price === 'paid' ? '<div class="nc-money"><span aria-hidden="true">$</span><input class="input" id="f-amount" type="number" min="1" step="1" inputmode="numeric" value="' + U.esc(st.amount) + '" placeholder="199" aria-label="Price in US dollars" aria-describedby="e-amount"></div>' : '') + '</div>' + err('amount') +
        '<div class="hint">' + (st.price === 'free' ? 'Free: every lesson can be watched, and adding the course to My courses takes one click. No checkout.' : 'Students pay once and can watch every cohort of the course.') + '</div></div>' +
      '<div class="field"><span class="label">Free preview lessons <span class="muted" style="font-weight:400">(optional)</span></span>' + prev + '</div>' +
      '<hr class="divider" style="margin:var(--s-2) 0">' +
      '<div class="field"><label for="f-about">About this course <span class="muted" style="font-weight:400">(optional)</span></label><textarea class="textarea" id="f-about" rows="4" placeholder="A short paragraph: who it is for and how it works">' + U.esc(st.about) + '</textarea><div class="hint">Shown in the About tab of the course page.</div></div>' +
      '<div class="field"><span class="label" id="lnL">What students will learn <span class="muted" style="font-weight:400">(optional, up to 6)</span></span><ul class="nc-learn" aria-labelledby="lnL">' + st.learn.map(function (t, i) { return '<li>' + U.i('check', 'lucide--sm') + '<input class="input" data-learn="' + i + '" value="' + U.esc(t) + '" placeholder="One outcome, for example: work through a CCS case step by step" aria-label="Learning point ' + (i + 1) + '"><button type="button" class="btn btn--sm btn--ghost btn--icon" data-rmlearn="' + i + '" aria-label="Remove learning point ' + (i + 1) + '">' + U.i('x', 'lucide--sm') + '</button></li>'; }).join('') + '</ul>' +
        (st.learn.length < 6 ? '<button type="button" class="btn btn--sm btn--ghost nc-addl" id="addLearn">' + U.i('plus', 'lucide--sm') + 'Add a point</button>' : '') + '</div>' +
      '<div class="field"><span class="label" id="mnL">Mentors</span><div class="row row--tight row--wrap" role="group" aria-labelledby="mnL">' + INSTR.map(function (n) { return '<button type="button" class="chip" data-mentor="' + U.esc(n) + '" aria-pressed="' + (st.mentors.indexOf(n) > -1) + '">' + U.esc(n) + '</button>'; }).join('') + '</div><div class="hint">Listed in the About tab. Most courses have more than one.</div></div>' +
      '<div class="field"><label for="f-url">Website page <span class="muted" style="font-weight:400">(optional)</span></label><input class="input" id="f-url" type="url" inputmode="url" placeholder="https://usmlewise.com/..." value="' + U.esc(st.url) + '" aria-describedby="e-url urlHint">' + err('url') + '<div class="hint" id="urlHint">Adds a small &ldquo;View on usmlewise.com&rdquo; link to the course page. Leave it empty if the course has no public page.</div></div>' +
      '</div>';
  }

  function step4() {
    var p = cleanPlan(), n = counts(), dropped = st.plan.reduce(function (k, g) { return k + g.lessons.filter(function (l) { return !l.t.trim(); }).length; }, 0);
    var cats = [mainCat()].concat(st.cats.filter(function (k) { return k !== mainCat(); }));
    var prevNames = []; p.forEach(function (g, gi) { g.lessons.forEach(function (l, li) { if (st.preview.indexOf(l.id) > -1) prevNames.push((gi + 1) + '.' + (li + 1) + ' ' + l.t); }); });
    var learn = st.learn.map(function (t) { return t.trim(); }).filter(Boolean);
    var none = '<span class="muted">Not added</span>';
    var planHtml = p.length ? '<ol class="rv__plan">' + p.slice(0, 8).map(function (g, gi) { return '<li><span class="mono muted">' + U.esc(st.groupBy) + ' ' + (gi + 1) + '</span> ' + U.esc(g.t) + ' <span class="muted">(' + plural(g.lessons.length, 'lesson') + ')</span></li>'; }).join('') + (p.length > 8 ? '<li class="muted">and ' + (p.length - 8) + ' more</li>' : '') + '</ol>' : '<span class="muted">No lessons planned. Add them in the course editor.</span>';
    var next = [
      ['eye-off', '<b>Saved as a draft.</b> Only staff can see it.'],
      ['upload', 'It opens in the course editor, where you upload each recording.' + (n.lessons ? ' The ' + plural(n.lessons, 'planned lesson') + ' wait there as &ldquo;Awaiting recording&rdquo;.' : ' Each video you drop in becomes a lesson.')]
    ];
    if (st.mode === 'cohort') next.push(['calendar-days', 'The <b>' + U.esc(st.cname.trim()) + '</b> cohort runs ' + U.fmt.range(st.start, st.end) + ', taught by ' + U.esc(st.instructor) + '.']);
    next.push(['globe', 'When you publish it, it appears in All courses for every student ' + (st.price === 'free' ? 'as a <b>free</b> course.' : 'at <b>' + priceText() + '</b>.')]);
    return head(4, 'Check everything once. You can change it all later.') + '<div class="panel--pad nc-body">' +
      rv('Basics', 1, [['Title', U.esc(st.title.trim())], ['Description', U.esc(st.blurb.trim())], ['Categories', cats.map(function (k, i) { return '<span class="badge ' + (i ? 'badge--outline' : 'badge--accent') + '">' + U.esc(k) + (i ? '' : ' &middot; main') + '</span>'; }).join(' ')], ['Cover', st.photo ? '<span class="rv__thumb"><img src="' + U.photoSrc(st.photo) + '" alt=""></span>' : 'Title card']]) +
      rv('Lessons', 2, [['Runs', st.mode === 'cohort' ? 'In cohorts' : 'On demand, taught by ' + U.esc(st.instructor)]].concat(st.mode === 'cohort' ? [['First cohort', U.esc(st.cname.trim()) + ' &middot; ' + U.fmt.range(st.start, st.end) + ' &middot; ' + U.esc(st.instructor)]] : []).concat([['Lesson plan', (n.lessons ? '<div style="margin-bottom:6px">' + plural(n.groups, st.groupBy.toLowerCase()) + ', ' + plural(n.lessons, 'lesson') + (dropped ? ' <span class="muted">(' + plural(dropped, 'empty row') + ' left out)</span>' : '') + '</div>' : '') + planHtml]])) +
      rv('Price and page', 3, [['Price', priceText()], ['Free previews', st.price === 'free' ? '<span class="muted">Every lesson (free course)</span>' : prevNames.length ? prevNames.map(U.esc).join('<br>') : '<span class="muted">None</span>'], ['About', st.about.trim() ? U.esc(st.about.trim().slice(0, 180)) + (st.about.trim().length > 180 ? '&hellip;' : '') : none], ['Will learn', learn.length ? '<ul class="rv__learn">' + learn.map(function (t) { return '<li>' + U.i('check', 'lucide--sm') + '<span>' + U.esc(t) + '</span></li>'; }).join('') + '</ul>' : none], ['Mentors', U.esc((st.mentors.length ? st.mentors : [st.instructor]).join(', '))], ['Website page', st.url.trim() ? U.esc(st.url.trim()) : '<span class="muted">None</span>']]) +
      '<section class="rv rv--next"><h3 class="rv__h">What happens when you create it</h3><ul class="mlist">' + next.map(function (l) { return '<li>' + U.i(l[0], 'lucide--sm') + '<span>' + l[1] + '</span></li>'; }).join('') + '</ul></section>' +
      '</div>';
  }
  function rv(t, step, rows) {
    return '<section class="rv"><div class="rv__head"><h3 class="rv__h">' + t + '</h3><button type="button" class="btn btn--sm btn--ghost" data-go="' + step + '" aria-label="Edit ' + t + '">' + U.i('pencil', 'lucide--sm') + 'Edit</button></div><dl class="rv__dl">' + rows.map(function (r) { return '<dt>' + r[0] + '</dt><dd>' + r[1] + '</dd>'; }).join('') + '</dl></section>';
  }

  function renderStep(focusHead) {
    panel.innerHTML = [step1, step2, step3, step4][st.step - 1]() + foot();
    if (st.step === 1) { document.getElementById('mainRow').innerHTML = mainRow(); paintDup(); }
    if (st.step === 2) renderPlan();
    renderCard(); U.icons(); save();
    if (focusHead) { var h = document.getElementById('stepH'); h.focus({ preventScroll: true }); var top = document.getElementById('steps').getBoundingClientRect().top + window.scrollY - 70; if (window.scrollY > top) window.scrollTo(0, Math.max(0, top)); }
  }

  /* ---------- checks ---------- */
  function errorsFor(step) {
    var e = {};
    if (step === 1) {
      var t = st.title.trim();
      if (t.length < 3) e.title = t ? 'Use at least 3 characters.' : 'Give the course a title.';
      else if (taken(t)) e.title = 'There is already a course called “' + t + '”.';
      if (!st.blurb.trim()) e.blurb = 'Add a one-line description. Students read it on the course card.';
      if (!st.cats.length) e.cats = 'Pick at least one category.';
    }
    if (step === 2) {
      if (st.mode === 'cohort') {
        if (!st.cname.trim()) e.cname = 'Name the first cohort.';
        if (!st.start || !st.end) e.dates = 'Set both dates.'; else if (st.end < st.start) e.dates = 'The end date is before the start date.';
      }
      st.plan.forEach(function (g, i) { if (!g.t.trim() && lessonsIn(g).length) e['g-' + g.id] = 'Give ' + st.groupBy + ' ' + (i + 1) + ' a title.'; });
    }
    if (step === 3) {
      if (st.price === 'paid' && !(+st.amount >= 1)) e.amount = 'Enter a price of at least $1, or choose Free.';
      if (st.url.trim() && !/^https?:\/\/[^\s/]+\.[^\s]+$/.test(st.url.trim())) e.url = 'Use a full web address that starts with https://';
    }
    return e;
  }
  function inputFor(k) {
    if (k.indexOf('g-') === 0) return U.$('[data-gt="' + k.slice(2) + '"]');
    return { title: U.$('#f-title'), blurb: U.$('#f-blurb'), cats: U.$('[data-cat]'), cname: U.$('#f-cname'), dates: (!st.start ? U.$('#f-start') : U.$('#f-end')), amount: U.$('#f-amount'), url: U.$('#f-url') }[k];
  }
  function showErrors(e) {
    U.$$('.nc-err', panel).forEach(function (x) { x.textContent = ''; });
    U.$$('[aria-invalid="true"]', panel).forEach(function (x) { x.removeAttribute('aria-invalid'); });
    var first = null;
    Object.keys(e).forEach(function (k) { var box = document.getElementById('e-' + k); if (box) box.textContent = e[k]; var inp = inputFor(k); if (inp) { if (k !== 'cats') inp.setAttribute('aria-invalid', 'true'); if (!first) first = inp; } });
    if (first) first.focus();
    return !first;
  }
  function clearErr(k) { var box = document.getElementById('e-' + k); if (box) box.textContent = ''; var inp = inputFor(k); if (inp) inp.removeAttribute('aria-invalid'); }
  function go(n) {
    resumed = false;
    if (n > st.step) { for (var s = st.step; s < n; s++) { var e = errorsFor(s); if (Object.keys(e).length) { if (s !== st.step) { st.step = s; renderAll(false); } showErrors(e); return; } } }
    st.step = n; st.seen = Math.max(st.seen, n); renderAll(true);
  }

  /* ---------- events (delegated once; the step content is re-rendered underneath) ---------- */
  panel.addEventListener('input', function (e) {
    var t = e.target, id = t.id;
    if (id === 'f-title') { st.title = t.value; clearErr('title'); paintDup(); var cardT = U.$('.nc-photo__card'); if (cardT) cardT.textContent = st.title.trim() || 'Title card'; }
    else if (id === 'f-blurb') { st.blurb = t.value; clearErr('blurb'); document.getElementById('blurbN').textContent = t.value.length + '/160'; }
    else if (id === 'f-cname') { st.cname = t.value; st.cnameTouched = !!t.value.trim(); clearErr('cname'); }
    else if (id === 'f-amount') { st.amount = t.value; clearErr('amount'); }
    else if (id === 'f-about') st.about = t.value;
    else if (id === 'f-url') { st.url = t.value; clearErr('url'); }
    else if (t.dataset.gt) { group(t.dataset.gt).t = t.value; clearErr('g-' + t.dataset.gt); }
    else if (t.dataset.lt) { var g = group(t.dataset.g); g.lessons.filter(function (l) { return l.id === t.dataset.lt; })[0].t = t.value; paintPlanN(); }
    else if (t.dataset.learn != null) st.learn[+t.dataset.learn] = t.value;
    renderCard(); save();
  });
  panel.addEventListener('change', function (e) {
    var t = e.target, id = t.id;
    if (id === 'f-main') { st.main = t.value; }
    else if (id === 'f-start') { st.start = t.value; if (!st.cnameTouched && t.value) { st.cname = monthName(t.value); var cn = document.getElementById('f-cname'); if (cn) { cn.value = st.cname; clearErr('cname'); } } clearErr('dates'); }
    else if (id === 'f-end') { st.end = t.value; clearErr('dates'); }
    else if (id === 'f-instr') { st.instructor = t.value; if (!st.mentorsTouched) st.mentors = [t.value]; }
    else if (id === 'f-copy') st.copyFrom = t.value;
    else if (id === 'f-photo') { readPhoto(t.files && t.files[0]); t.value = ''; }
    else if (t.dataset.prev) { var i = st.preview.indexOf(t.dataset.prev); if (t.checked && i < 0) st.preview.push(t.dataset.prev); if (!t.checked && i > -1) st.preview.splice(i, 1); }
    renderCard(); save();
  });
  panel.addEventListener('keydown', function (e) {
    var t = e.target;
    if (t.dataset.lt && e.key === 'Enter') { e.preventDefault(); var g = group(t.dataset.g), i = g.lessons.findIndex(function (l) { return l.id === t.dataset.lt; }), nl = { id: nid('l'), t: '' }; g.lessons.splice(i + 1, 0, nl); renderPlan('[data-lt="' + nl.id + '"]'); save(); }
    else if (t.dataset.lt && e.key === 'Backspace' && !t.value) { var g2 = group(t.dataset.g), j = g2.lessons.findIndex(function (l) { return l.id === t.dataset.lt; }); if (g2.lessons.length > 1) { e.preventDefault(); g2.lessons.splice(j, 1); var to = g2.lessons[Math.max(0, j - 1)]; renderPlan('[data-lt="' + to.id + '"]'); save(); } }
    else if (t.dataset.gt && e.key === 'Enter') { e.preventDefault(); var g3 = group(t.dataset.gt); if (!g3.lessons.length) g3.lessons.push({ id: nid('l'), t: '' }); renderPlan('[data-lt="' + g3.lessons[0].id + '"]'); }
    else if (t.dataset.learn != null && e.key === 'Enter') { e.preventDefault(); if (st.learn.length < 6) { st.learn.splice(+t.dataset.learn + 1, 0, ''); renderStep(); var nx = U.$('[data-learn="' + (+t.dataset.learn + 1) + '"]'); if (nx) nx.focus(); } }
    else if ((t.id === 'f-title' || t.id === 'f-cname' || t.id === 'f-amount' || t.id === 'f-url') && e.key === 'Enter') { e.preventDefault(); var nb = document.getElementById('next'); if (nb) nb.click(); }
  });
  panel.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b || !panel.contains(b)) return;
    var d = b.dataset;
    if (b.id === 'next') go(st.step + 1);
    else if (b.id === 'back') { st.step--; renderAll(true); }
    else if (d.go) go(+d.go);
    else if (b.id === 'create') create(b);
    else if (d.cat != null) {
      var k = d.cat, i = st.cats.indexOf(k);
      if (i > -1) st.cats.splice(i, 1); else st.cats.push(k);
      if (st.cats.indexOf(st.main) < 0) st.main = st.cats[0] || '';
      document.getElementById('cats').innerHTML = catChips(); document.getElementById('mainRow').innerHTML = mainRow(); clearErr('cats');
      var again = U.$('[data-cat="' + k + '"]'); if (again) again.focus();
    }
    else if (d.photo != null) { st.photo = d.photo; repaintPhotos('[data-photo="' + d.photo + '"]'); }
    else if (b.id === 'photoUp') document.getElementById('f-photo').click();
    else if (d.nodup) { st.dismissDup = d.nodup; paintDup(); document.getElementById('f-title').focus(); }
    else if (d.mode) { if (st.mode !== d.mode) { st.mode = d.mode; renderStep(); U.$('[data-mode="' + d.mode + '"]').focus(); } }
    else if (d.by) { st.groupBy = d.by; U.$$('[data-by]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); renderPlan(); }
    else if (b.id === 'copyGo') copyPlan();
    else if (d.addl) { var g = group(d.addl), nl = { id: nid('l'), t: '' }; g.lessons.push(nl); renderPlan('[data-lt="' + nl.id + '"]'); }
    else if (d.rml) { var g2 = group(d.g); g2.lessons = g2.lessons.filter(function (l) { return l.id !== d.rml; }); renderPlan(g2.lessons.length ? '[data-lt="' + g2.lessons[g2.lessons.length - 1].id + '"]' : '[data-addl="' + g2.id + '"]'); }
    else if (d.rmg) removeGroup(d.rmg);
    else if (b.id === 'addGroup') { var ng = { id: nid('g'), t: '', lessons: [{ id: nid('l'), t: '' }] }; st.plan.push(ng); renderPlan('[data-gt="' + ng.id + '"]'); }
    else if (d.price) { if (st.price !== d.price) { st.price = d.price; if (st.price === 'paid' && !st.amount) st.amount = ''; renderStep(); U.$('[data-price="' + d.price + '"]').focus(); } }
    else if (b.id === 'addLearn') { st.learn.push(''); renderStep(); var li = U.$('[data-learn="' + (st.learn.length - 1) + '"]'); if (li) li.focus(); }
    else if (d.rmlearn != null) { st.learn.splice(+d.rmlearn, 1); if (!st.learn.length) st.learn.push(''); renderStep(); var lf = U.$('[data-learn="' + Math.max(0, +d.rmlearn - 1) + '"]'); if (lf) lf.focus(); }
    else if (d.mentor) { var mi = st.mentors.indexOf(d.mentor); if (mi > -1) st.mentors.splice(mi, 1); else st.mentors.push(d.mentor); st.mentorsTouched = true; b.setAttribute('aria-pressed', String(mi < 0)); }
    renderCard(); save();
  });
  document.getElementById('steps').addEventListener('click', function (e) { var b = e.target.closest('[data-go]'); if (b) go(+b.dataset.go); });

  function repaintPhotos(focusSel) { document.getElementById('photos').innerHTML = photoTiles(); U.icons(); var f = U.$(focusSel); if (f) f.focus(); renderCard(); save(); }
  function readPhoto(file) {
    if (!file) return;
    if (!/^image\//.test(file.type)) { U.toast('Choose an image file (JPG, PNG or WebP)', { icon: 'image-off' }); return; }
    if (file.size > 15 * 1024 * 1024) { U.toast('That image is over 15 MB. Choose a smaller one.', { icon: 'image-off' }); return; }
    var r = new FileReader();
    r.onload = function () {
      var img = new Image();
      img.onload = function () {
        var w = Math.min(1280, img.naturalWidth), h = Math.round(img.naturalHeight * w / img.naturalWidth), cv = document.createElement('canvas');
        cv.width = w; cv.height = h; cv.getContext('2d').drawImage(img, 0, 0, w, h);
        try { st.photo = cv.toDataURL('image/jpeg', 0.82); } catch (x) { st.photo = r.result; }
        repaintPhotos('#photoUp'); U.toast('Photo added', { icon: 'image' });
      };
      img.onerror = function () { U.toast('That file could not be read as an image', { icon: 'image-off' }); };
      img.src = r.result;
    };
    r.readAsDataURL(file);
  }
  function copyPlan() {
    if (!st.copyFrom) { U.toast('Choose a course to copy the plan from', { icon: 'info' }); document.getElementById('f-copy').focus(); return; }
    var src = outlineOf(st.copyFrom), name = (M.getCourse(st.copyFrom) || {}).short || 'that course';
    var before = { plan: JSON.parse(JSON.stringify(st.plan)), by: st.groupBy };
    var hadWork = st.plan.some(function (g) { return g.t.trim() || lessonsIn(g).length; });
    st.plan = src.groups.map(function (g) { return { id: nid('g'), t: g.t, lessons: g.lessons.map(function (t) { return { id: nid('l'), t: t }; }) }; });
    st.groupBy = GROUPS.indexOf(src.by) > -1 ? src.by : 'Module';
    renderStep(); document.getElementById('copyGo').focus();
    var n = counts();
    U.toast('Copied ' + plural(n.lessons, 'lesson') + ' from ' + name + '. Rename or remove any of them.', hadWork ? { icon: 'copy', ms: 7000, action: { label: 'Undo', fn: function () { st.plan = before.plan; st.groupBy = before.by; renderStep(); } } } : { icon: 'copy' });
  }
  function removeGroup(id) {
    var i = st.plan.findIndex(function (g) { return g.id === id; }), g = st.plan[i], n = lessonsIn(g).length, lab = st.groupBy + ' ' + (i + 1);
    st.plan.splice(i, 1);
    var nx = st.plan[Math.min(i, st.plan.length - 1)];
    renderPlan(nx ? '[data-gt="' + nx.id + '"]' : '#addGroup'); save();
    if (g.t.trim() || n) U.toast('Removed ' + lab + (n ? ' and its ' + plural(n, 'lesson') : ''), { icon: 'trash-2', ms: 6000, action: { label: 'Undo', fn: function () { st.plan.splice(i, 0, g); renderPlan('[data-gt="' + g.id + '"]'); save(); } } });
  }

  /* ---------- create ---------- */
  function slug(t) {
    var base = t.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 40).replace(/-+$/, '') || 'course', id = base, k = 2;
    while (M.getCourse(id) || M.getCatalog(id)) id = base + '-' + (k++);
    return id;
  }
  function record() {
    var p = cleanPlan(), flat = []; p.forEach(function (g) { g.lessons.forEach(function (l) { flat.push(l.id); }); });
    var main = mainCat();
    return { id: slug(st.title.trim()), title: st.title.trim(), exam: main, categories: [main].concat(st.cats.filter(function (k) { return k !== main; })), format: format(),
      blurb: st.blurb.trim(), about: st.about.trim(), learn: st.learn.map(function (t) { return t.trim(); }).filter(Boolean),
      outline: p.map(function (g) { return { t: g.t, lessons: g.lessons.map(function (l) { return l.t.trim(); }) }; }), dayLabel: st.groupBy,
      instructor: st.instructor, mentors: st.mentors.length ? st.mentors.slice() : [st.instructor],
      cohort: st.mode === 'cohort' ? { label: st.cname.trim(), start: st.start, end: st.end } : null,
      photo: st.photo || null, price: st.price === 'free' ? 0 : Math.round(+st.amount),
      preview: st.price === 'free' ? [] : flat.map(function (id, i) { return st.preview.indexOf(id) > -1 ? i : -1; }).filter(function (i) { return i > -1; }),
      url: st.url.trim() || null, draft: true, created: M.TODAY };
  }
  function create(btn) {
    for (var s = 1; s <= 3; s++) { var e = errorsFor(s); if (Object.keys(e).length) { st.step = s; renderAll(false); showErrors(e); U.toast('One thing still needs fixing in ' + STEPS[s - 1], { icon: 'circle-alert' }); return; } }
    btn.classList.add('is-loading');
    setTimeout(function () {
      var r = record(), list = U.store.get('created', []), noPhoto = false;
      list.push(r);
      try { localStorage.setItem('uw.created', JSON.stringify(list)); }
      catch (x) { r.photo = null; noPhoto = true; try { localStorage.setItem('uw.created', JSON.stringify(list)); } catch (y) { btn.classList.remove('is-loading'); U.toast('This browser is out of space for the demo. Clear old demo data and try again.', { icon: 'circle-alert', ms: 6000 }); return; } }
      clearTimeout(timer); U.store.del('newCourse');
      done(r, noPhoto);
    }, 900);
  }
  function done(r, noPhoto) {
    var cid = r.cohort ? (r.cohort.label.slice(0, 3).toLowerCase() + r.cohort.label.slice(-2)) : 'on-demand';
    var n = r.outline.reduce(function (k, g) { return k + g.lessons.length; }, 0);
    document.getElementById('resume').innerHTML = ''; document.getElementById('steps').remove();
    document.querySelector('.page-head').remove();
    document.querySelector('.nc-grid').outerHTML = '<div class="imp-done panel panel--pad"><span class="imp-done__ico">' + U.i('circle-check', 'lucide--xl') + '</span><h1 class="section-title" style="font-size:var(--fs-6)" tabindex="-1" id="doneH">' + U.esc(r.title) + ' is saved as a draft</h1>' +
      '<p class="muted" style="max-width:48ch;margin:var(--s-2) auto 0;font-size:var(--fs-3)">Students cannot see it yet. Here is what is left before it goes live:</p>' +
      '<ol class="nc-next"><li><span class="nc-next__n">1</span><span><b>Upload the recordings</b> in the course editor' + (n ? ' (' + plural(n, 'lesson') + ' are waiting for one).' : '.') + '</span></li><li><span class="nc-next__n">2</span><span><b>Check it as a student</b> to see the page they will get.</span></li><li><span class="nc-next__n">3</span><span><b>Publish</b> from the editor when it is ready. It then appears in All courses.</span></li></ol>' +
      '<div class="row row--wrap row--tight" style="justify-content:center;margin-top:var(--s-5)"><a class="btn btn--primary" href="course.php?c=' + encodeURIComponent(r.id) + '&h=' + cid + '">' + U.i('pencil') + 'Open the course editor</a><a class="btn" href="' + U.previewUrl(r.id) + '">' + U.i('eye') + 'Preview as a student</a><a class="btn" href="courses.php">Back to courses</a></div>' +
      '<div style="margin-top:var(--s-4)"><a class="small-link" href="new-course.php">Create another course</a></div></div>';
    U.icons(); window.scrollTo(0, 0); document.getElementById('doneH').focus();
    U.toast(noPhoto ? 'Course created. The uploaded photo was too large to keep in this demo, so it uses the title card.' : 'Course created as a draft', { icon: 'circle-check', ms: noPhoto ? 7000 : 4000 });
  }

  renderAll(false);
})();
