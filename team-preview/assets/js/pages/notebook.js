/* Student: Notebook. Every note the student has taken in a lesson, in one place, so they can find and reread them.
   A note is written in a lesson (Notes tab) and saved with the time in the video, or the slide or page of a deck or PDF.
   Here they search them, group them by course or sort by newest, jump back to the exact moment, edit, delete and export. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'notebook', crumbs: [['Notebook']] });
  var st = { q: '', course: 'all', kind: 'all', view: U.store.get('nbView', 'course') };
  var editing = null;
  var plural = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };

  function flat() {
    var out = [];
    U.notes.all().forEach(function (g) {
      var c = M.getCourse(g.lesson.course), h = M.getCohort(g.lesson.course, g.lesson.cohort);
      g.notes.forEach(function (n) { out.push({ lesson: g.lesson, course: c, cohort: h, note: n }); });
    });
    return out;
  }
  function isDoc(x) { return x.note.p != null; }
  function word(x) { return x.lesson.doc && x.lesson.doc.type === 'pptx' ? 'Slide' : 'Page'; }
  function posText(x) { return isDoc(x) ? word(x) + ' ' + x.note.p : U.fmt.clock(x.note.t); }
  function href(x) { return U.lessonUrl(x.lesson.id, (isDoc(x) ? '&p=' + x.note.p : '&t=' + x.note.t) + '&tab=notes'); }
  function matches(x, ignore) {
    var q = st.q.trim().toLowerCase();
    return (ignore === 'course' || st.course === 'all' || x.course.id === st.course) && (ignore === 'kind' || st.kind === 'all' || (st.kind === 'doc') === isDoc(x)) &&
      (!q || (x.note.text + ' ' + x.lesson.title + ' ' + x.course.short).toLowerCase().indexOf(q) > -1);
  }

  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Notebook</h1><p class="page-sub" id="sub"></p></div><div class="row row--tight"><button type="button" class="btn" id="exportBtn">' + U.i('download') + 'Export notes</button></div></div>' +
    '<div class="files-bar"><div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search your notes" aria-label="Search your notes"></div>' +
    '<select class="select" id="course" aria-label="Course" style="width:auto;min-width:200px"></select>' +
    '<div class="seg" role="group" aria-label="How to list notes" id="viewSeg"><button type="button" data-v="course">By course</button><button type="button" data-v="new">Newest first</button></div></div>' +
    '<div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div id="results" aria-live="polite"></div>';

  function paintBar(all) {
    var counts = {}; all.forEach(function (x) { counts[x.course.id] = (counts[x.course.id] || 0) + 1; });
    document.getElementById('course').innerHTML = '<option value="all">All courses</option>' + M.COURSES.filter(function (c) { return counts[c.id]; }).map(function (c) { return '<option value="' + c.id + '"' + (st.course === c.id ? ' selected' : '') + '>' + U.esc(c.short) + ' (' + counts[c.id] + ')</option>'; }).join('');
    U.$$('#viewSeg [data-v]').forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.v === st.view)); });
    var inScope = all.filter(function (x) { return matches(x, 'kind'); }), nv = inScope.filter(function (x) { return !isDoc(x); }).length, nd = inScope.length - nv;
    document.getElementById('chips').innerHTML = [['all', 'All notes', inScope.length], ['video', 'From videos', nv], ['doc', 'From slides and PDFs', nd]].map(function (k) { return '<button type="button" class="chip" data-k="' + k[0] + '" aria-pressed="' + (st.kind === k[0]) + '">' + k[1] + ' <span class="n">' + k[2] + '</span></button>'; }).join('');
    var lessons = {}; all.forEach(function (x) { lessons[x.lesson.id] = 1; });
    document.getElementById('sub').textContent = all.length ? plural(all.length, 'note') + ' from ' + plural(Object.keys(lessons).length, 'lesson') + '. Private to you. Open a note to go back to that exact moment.' : 'Everything you write in a lesson ends up here.';
    document.getElementById('exportBtn').disabled = !all.length;
  }

  function noteRow(x, ctx) {
    var n = x.note, ed = editing === n.id;
    return '<li class="note nb-note" data-id="' + U.esc(n.id) + '" data-lesson="' + x.lesson.id + '">' +
      '<a class="nb-pos mono" href="' + href(x) + '" title="Open the lesson at this point">' + U.i(isDoc(x) ? (x.lesson.doc.type === 'pptx' ? 'presentation' : 'file-text') : 'play-circle', 'lucide--sm') + U.esc(posText(x)) + '</a>' +
      '<div class="grow" style="min-width:0">' +
        (ed ? '<label class="sr-only" for="edit-' + U.esc(n.id) + '">Edit note</label><textarea class="textarea" id="edit-' + U.esc(n.id) + '" rows="3" data-edit>' + U.esc(n.text) + '</textarea><div class="row row--tight" style="margin-top:8px"><button type="button" class="btn btn--sm btn--primary" data-save>Save</button><button type="button" class="btn btn--sm btn--ghost" data-cancel>Cancel</button></div>'
          : '<p>' + U.esc(n.text) + '</p>') +
        '<div class="nb-meta">' + (ctx ? '<a href="' + U.lessonUrl(x.lesson.id) + '">' + U.esc(x.course.short) + ' &middot; ' + U.esc(x.lesson.title) + '</a>' : '') + (ctx && n.at ? ' &middot; ' : '') + (n.at ? 'Added ' + U.esc(U.fmt.short(n.at)) : '') + '</div></div>' +
      (ed ? '' : '<div class="nb-acts"><button type="button" class="btn btn--sm btn--icon btn--ghost" data-edit-btn aria-label="Edit note">' + U.i('pencil', 'lucide--sm') + '</button><button type="button" class="btn btn--sm btn--icon btn--ghost" data-del aria-label="Delete note">' + U.i('trash-2', 'lucide--sm') + '</button></div>') + '</li>';
  }

  function render() {
    var all = flat(); paintBar(all);
    var list = all.filter(function (x) { return matches(x); }), host = document.getElementById('results');
    if (!all.length) { host.innerHTML = '<div class="empty">' + U.i('notebook-pen') + '<h3>Your notebook is empty</h3><p>Open any lesson, go to its Notes tab and write a note. It is saved with the exact moment (the time in a video, or the slide or page in a deck) and shows up here.</p><a class="btn btn--primary" href="courses.php">Go to My courses</a></div>'; U.icons(); return; }
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('search-x') + '<h3>No notes match</h3><p>Try fewer filters, or search for a word you remember writing.</p><button type="button" class="btn" id="clr">Clear filters</button></div>'; U.icons(); return; }
    var h = '<div class="muted" style="font-size:13px;margin-bottom:var(--s-2)">' + (list.length === all.length ? plural(list.length, 'note') : 'Showing ' + list.length + ' of ' + all.length) + '</div>';
    if (st.view === 'new') {
      list.sort(function (a, b) { var x = a.note.at || '', y = b.note.at || ''; return x < y ? 1 : x > y ? -1 : (a.lesson.id + a.note.id < b.lesson.id + b.note.id ? -1 : 1); });
      h += '<ul class="note-list nb-list">' + list.map(function (x) { return noteRow(x, true); }).join('') + '</ul>';
    } else {
      M.COURSES.forEach(function (c) {
        var mine = list.filter(function (x) { return x.course.id === c.id; }); if (!mine.length) return;
        var lessons = {}, order = [];
        mine.forEach(function (x) { if (!lessons[x.lesson.id]) { lessons[x.lesson.id] = []; order.push(x.lesson); } lessons[x.lesson.id].push(x); });
        order.sort(function (a, b) { return a.cohort === b.cohort ? a.day * 100 + a.part - (b.day * 100 + b.part) : (a.cohort < b.cohort ? -1 : 1); });
        h += '<section class="nb-course" aria-labelledby="c-' + c.id + '"><div class="nb-course__head"><h2 class="section-title" id="c-' + c.id + '">' + U.esc(c.short) + '</h2><span class="muted" style="font-size:13px">' + plural(mine.length, 'note') + '</span></div>' +
          order.map(function (l) {
            var cohort = M.getCohort(c.id, l.cohort), multi = c.cohorts.length > 1;
            return '<div class="nb-lesson"><a class="nb-lesson__t" href="' + U.lessonUrl(l.id) + '">' + U.esc(c.dayLabel + ' ' + l.day + ' · Part ' + l.part + ': ' + l.title) + '</a>' + (multi ? '<span class="muted nb-lesson__c">' + U.esc(cohort.label) + '</span>' : '') +
              '<ul class="note-list nb-list">' + lessons[l.id].sort(function (a, b) { return U.notes.pos(a.note) - U.notes.pos(b.note); }).map(function (x) { return noteRow(x, false); }).join('') + '</ul></div>';
          }).join('') + '</section>';
      });
    }
    host.innerHTML = h; U.icons();
    if (editing) { var ta = host.querySelector('[data-edit]'); if (ta) { ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length); } }
  }

  function find(li) { var id = li.dataset.id, lid = li.dataset.lesson; return { lid: lid, id: id, list: U.notes.get(lid) }; }
  document.getElementById('results').addEventListener('click', function (e) {
    if (e.target.closest('#clr')) { st.q = ''; st.course = 'all'; st.kind = 'all'; document.getElementById('q').value = ''; render(); return; }
    var li = e.target.closest('.nb-note'); if (!li) return; var f = find(li);
    if (e.target.closest('[data-edit-btn]')) { editing = f.id; render(); return; }
    if (e.target.closest('[data-cancel]')) { editing = null; render(); return; }
    if (e.target.closest('[data-save]')) {
      var ta = li.querySelector('[data-edit]'), v = ta.value.trim();
      if (!v) { ta.setAttribute('aria-invalid', 'true'); ta.focus(); U.toast('A note cannot be empty. Delete it instead.', { icon: 'pencil' }); return; }
      U.notes.set(f.lid, f.list.map(function (n) { if (n.id === f.id) { var c = {}; Object.keys(n).forEach(function (k) { c[k] = n[k]; }); c.text = v; return c; } return n; }));
      editing = null; render(); U.toast('Note updated', { icon: 'circle-check' }); return;
    }
    if (e.target.closest('[data-del]')) {
      var before = f.list; U.notes.set(f.lid, before.filter(function (n) { return n.id !== f.id; })); render();
      U.toast('Note deleted', { icon: 'trash-2', action: { label: 'Undo', fn: function () { U.notes.set(f.lid, before); render(); } } });
    }
  });
  document.getElementById('results').addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && editing) { editing = null; render(); }
    if (e.key === 'Enter' && (e.ctrlKey || e.metaKey) && e.target.matches('[data-edit]')) { var b = e.target.closest('.nb-note').querySelector('[data-save]'); if (b) b.click(); }
  });
  document.getElementById('q').addEventListener('input', function (e) { st.q = e.target.value; render(); });
  document.getElementById('course').addEventListener('change', function (e) { st.course = e.target.value; render(); });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-k]'); if (b) { st.kind = b.dataset.k; render(); var nb = U.$('#chips [data-k="' + st.kind + '"]'); if (nb) nb.focus(); } });
  document.getElementById('viewSeg').addEventListener('click', function (e) { var b = e.target.closest('[data-v]'); if (b) { st.view = b.dataset.v; U.store.set('nbView', st.view); render(); } });

  // a plain-text copy of the notes on screen, grouped by course and lesson, to study from or paste somewhere else
  document.getElementById('exportBtn').addEventListener('click', function () {
    var list = flat().filter(function (x) { return matches(x); }); if (!list.length) { U.toast('No notes to export', { icon: 'info' }); return; }
    var md = '# My notebook\n\n', cur = '', curL = '';
    list.sort(function (a, b) { return a.course.short === b.course.short ? (a.lesson.id === b.lesson.id ? U.notes.pos(a.note) - U.notes.pos(b.note) : (a.lesson.id < b.lesson.id ? -1 : 1)) : (a.course.short < b.course.short ? -1 : 1); }).forEach(function (x) {
      if (x.course.short !== cur) { cur = x.course.short; curL = ''; md += '## ' + cur + '\n\n'; }
      if (x.lesson.id !== curL) { curL = x.lesson.id; md += '### ' + x.course.dayLabel + ' ' + x.lesson.day + ', Part ' + x.lesson.part + ': ' + x.lesson.title + '\n\n'; }
      md += '- **' + posText(x) + '**' + (x.note.at ? ' (' + x.note.at + ')' : '') + ': ' + x.note.text.replace(/\n+/g, ' ') + '\n';
      md += '\n';
    });
    try { var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([md], { type: 'text/markdown' })); a.download = 'my-notebook.md'; document.body.appendChild(a); a.click(); a.remove(); U.toast('Exported ' + plural(list.length, 'note') + ' to my-notebook.md', { icon: 'download' }); }
    catch (err) { U.toast('Your browser blocked the download', { icon: 'circle-alert' }); }
  });

  render();
})();
