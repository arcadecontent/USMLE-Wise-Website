/* Staff: resources. Textbooks, question banks, templates and other material sold as standalone products, like courses. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'staff', active: 'resources', crumbs: [['Resources']] });
  var st = { filter: 'all', q: '' };
  function usd(v) { return '$' + Math.round(v).toLocaleString('en-US'); }
  function plural(n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); }
  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Resources</h1><p class="page-sub">Textbooks, question banks, templates and other material you sell as standalone products, the same way as courses.</p></div>' +
    '<div class="row row--tight"><a class="btn btn--primary" href="resource.php?new=1">' + U.i('plus') + 'New resource</a></div></div>' +
    '<div class="files-bar" id="bar"></div><div class="row row--tight row--wrap" style="margin:var(--s-3) 0 var(--s-4)" id="chips"></div><div id="tbl"></div>' +
    '<p class="hint" style="margin-top:var(--s-4)">Sales here are not yet part of the Sales tab in Analytics.</p>';

  function sorted() { return M.RESOURCES.slice().sort(function (a, b) { return a.updated < b.updated ? 1 : -1; }); }
  function filtered() { var q = st.q.trim().toLowerCase(); return sorted().filter(function (r) { return (st.filter === 'all' || r.status === st.filter) && (!q || (r.title + ' ' + r.type + ' ' + r.categories.join(' ')).toLowerCase().indexOf(q) > -1); }); }
  function renderBar() {
    var had = document.activeElement && document.activeElement.id === 'q';
    document.getElementById('bar').innerHTML = '<div class="input-icon" style="flex:1;min-width:220px">' + U.i('search') + '<input class="input" id="q" type="search" placeholder="Search by title, type or category" aria-label="Search resources" value="' + U.esc(st.q) + '"></div>';
    var counts = { all: M.RESOURCES.length, published: 0, draft: 0 }; M.RESOURCES.forEach(function (r) { counts[r.status]++; });
    document.getElementById('chips').innerHTML = [['all', 'All'], ['published', 'Published'], ['draft', 'Drafts']].map(function (x) { return '<button type="button" class="chip" data-f="' + x[0] + '" aria-pressed="' + (st.filter === x[0]) + '">' + x[1] + ' <span class="n">' + counts[x[0]] + '</span></button>'; }).join('');
    if (had) { var q = document.getElementById('q'); q.focus(); q.setSelectionRange(q.value.length, q.value.length); }
  }
  function renderTable() {
    var list = filtered(), host = document.getElementById('tbl');
    if (!M.RESOURCES.length) { host.innerHTML = '<div class="empty">' + U.i('book-marked') + '<h3>No resources yet</h3><p>Upload a textbook, a question bank or a set of templates and sell it to students.</p><a class="btn btn--primary" href="resource.php?new=1">Create the first one</a></div>'; U.icons(); return; }
    if (!list.length) { host.innerHTML = '<div class="empty">' + U.i('search-x') + '<h3>Nothing matches</h3><p>Try a different search or clear the filter.</p><button type="button" class="btn" id="clr">Clear filters</button></div>'; U.icons(); return; }
    host.innerHTML = '<div class="table-wrap"><table class="table pr-stack"><thead><tr><th>Resource</th><th>Price</th><th>Files</th><th class="num">Sold</th><th class="num">Revenue</th><th>Updated</th><th>Status</th></tr></thead><tbody>' + list.map(function (r) {
      var rev = r.price ? r.sold * r.price * 0.93 : null;
      return '<tr tabindex="0" data-href="resource.php?r=' + r.id + '"><td><div class="row"><span class="res-cover" aria-hidden="true">' + U.courseThumb(r) + '</span><div style="min-width:0"><div style="font-weight:550">' + U.esc(r.title) + '</div><div class="muted" style="font-size:12.5px">' + U.esc(r.type) + ' &middot; ' + U.esc(r.categories.join(', ')) + '</div></div></div></td>' +
        '<td data-label="Price" class="nowrap">' + (r.price ? U.money(r.price) : '<span style="color:var(--ok);font-weight:550">Free</span>') + '</td>' +
        '<td data-label="Files" class="muted nowrap">' + plural(r.files.length, 'file') + ', ' + M.sizeStr(M.totalKb(r)) + '</td>' +
        '<td data-label="' + (r.price ? 'Sold' : 'Added') + '" class="num">' + (r.sold ? r.sold.toLocaleString('en-US') : '<span class="muted">0</span>') + '</td><td data-label="Revenue" class="num">' + (rev == null ? '<span class="muted">--</span>' : usd(rev)) + '</td>' +
        '<td data-label="Updated" class="muted nowrap">' + U.esc(U.fmt.short(r.updated)) + '</td><td data-label="Status">' + (r.status === 'published' ? '<span class="badge badge--ok">Published</span>' : '<span class="badge">Draft</span>') + '</td></tr>';
    }).join('') + '</tbody></table></div>'; U.icons();
  }
  function renderAll() { renderBar(); renderTable(); }
  document.getElementById('tbl').addEventListener('click', function (e) { if (e.target.closest('#clr')) { st.q = ''; st.filter = 'all'; renderAll(); return; } var tr = e.target.closest('tr[data-href]'); if (tr) location.href = tr.dataset.href; });
  document.getElementById('tbl').addEventListener('keydown', function (e) { var tr = e.target.closest('tr[data-href]'); if (tr && e.target === tr && e.key === 'Enter') location.href = tr.dataset.href; });
  document.getElementById('chips').addEventListener('click', function (e) { var b = e.target.closest('[data-f]'); if (!b) return; st.filter = b.dataset.f; renderBar(); renderTable(); var nb = U.$('#chips [data-f="' + st.filter + '"]'); if (nb) nb.focus(); });
  document.getElementById('bar').addEventListener('input', function (e) { if (e.target.id === 'q') { st.q = e.target.value; renderTable(); } });
  renderAll();
  if (U.qs('deleted')) U.toast('Deleted ' + U.qs('deleted'), { icon: 'trash-2' });
})();
