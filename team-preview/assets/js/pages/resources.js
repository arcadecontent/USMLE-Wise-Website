/* Student: Resources. Textbooks, question banks and other material sold on its own. What the student owns is their library. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'resources', crumbs: [['Resources']] });
  var all = M.RESOURCES.filter(function (r) { return r.status === 'published'; });
  var owned = all.filter(function (r) { return M.ownsResource(r.id); }), st = { f: 'all' };
  var types = M.RESOURCE_TYPES.filter(function (t) { return all.some(function (r) { return r.type === t; }); });
  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Resources</h1><p class="page-sub">Textbooks, question banks and study material. Buy once, keep it in your library.</p></div></div>' +
    '<div class="row row--tight row--wrap" style="margin-bottom:var(--s-6)" id="chips" role="group" aria-label="Filter"></div><div id="grid" aria-live="polite"></div>';
  function shown() { return all.filter(function (r) { return st.f === 'all' || (st.f === 'mine' ? M.ownsResource(r.id) : r.type === st.f); }); }
  function render() {
    var n = function (f) { return all.filter(function (r) { return f === 'all' || (f === 'mine' ? M.ownsResource(r.id) : r.type === f); }).length; };
    var chips = [['all', 'All']].concat(owned.length ? [['mine', 'In your library']] : []).concat(types.map(function (t) { return [t, t]; }));
    document.getElementById('chips').innerHTML = chips.map(function (c) { return '<button type="button" class="chip" data-f="' + U.esc(c[0]) + '" aria-pressed="' + (st.f === c[0]) + '">' + U.esc(c[1]) + ' <span class="n">' + n(c[0]) + '</span></button>'; }).join('');
    var list = shown();
    document.getElementById('grid').innerHTML = !all.length ? '<div class="empty">' + U.i('book-marked') + '<h3>No resources yet</h3><p>Textbooks and study material will show here when the team adds them.</p></div>'
      : list.length ? '<div class="ccards">' + list.map(function (r) { return U.resourceCard(r); }).join('') + '</div>' : '<div class="empty">' + U.i('inbox') + '<h3>Nothing here</h3><p>You do not own any resources yet.</p><button type="button" class="btn" data-f="all">Browse all</button></div>';
    U.icons();
  }
  page.addEventListener('click', function (e) { var b = e.target.closest('[data-f]'); if (!b) return; st.f = b.dataset.f; render(); var nb = U.$('#chips [data-f="' + st.f + '"]'); if (nb) nb.focus(); });
  render();
})();
