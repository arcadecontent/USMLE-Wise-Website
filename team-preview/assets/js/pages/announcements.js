/* Student: Announcements. Everything the team has sent that reaches this student: updates, and offers on other
   courses (a picture, a price and a button). The bell shows the same items in short; this is the full page. */
(function () {
  'use strict';
  var M = MOCK, U = UW;
  U.shell({ role: 'student', active: 'announcements', crumbs: [['Announcements']] });

  var items = M.announcementsFor(M.STUDENT), seenBefore = U.store.get('annSeen', []), filter = 'all';
  function isOffer(a) { return !!a.cta; }
  var page = document.getElementById('page');
  page.innerHTML = '<div class="page-head"><div><h1 class="page-title">Announcements</h1><p class="page-sub">News from the team, and offers on other courses.</p></div></div>' +
    '<div class="row row--tight row--wrap" style="margin-bottom:var(--s-5)" id="chips" role="group" aria-label="Filter"></div><div id="feed" aria-live="polite"></div>';

  function render() {
    var n = { all: items.length, update: items.filter(function (a) { return !isOffer(a); }).length, offer: items.filter(isOffer).length };
    document.getElementById('chips').innerHTML = [['all', 'All'], ['update', 'Updates'], ['offer', 'Offers']].filter(function (x) { return x[0] === 'all' || n[x[0]] || filter === x[0]; })
      .map(function (x) { return '<button type="button" class="chip" data-f="' + x[0] + '" aria-pressed="' + (filter === x[0]) + '">' + x[1] + ' <span class="n">' + n[x[0]] + '</span></button>'; }).join('');
    var shown = items.filter(function (a) { return filter === 'all' || (filter === 'offer') === isOffer(a); });
    document.getElementById('feed').innerHTML = !items.length ? '<div class="empty">' + U.i('megaphone') + '<h3>Nothing yet</h3><p>When the team has news or an offer for you, it will show here and in the bell.</p></div>'
      : shown.length ? '<div class="news">' + shown.map(function (a) { return U.newsCard(a, { isNew: seenBefore.indexOf(a.id) < 0 }); }).join('') + '</div>'
      : '<div class="empty">' + U.i('inbox') + '<h3>Nothing here</h3><p>No ' + (filter === 'offer' ? 'offers' : 'updates') + ' right now.</p><button type="button" class="btn" data-f="all">Show all</button></div>';
    U.icons();
  }
  page.addEventListener('click', function (e) {
    var f = e.target.closest('[data-f]'); if (!f) return;
    filter = f.dataset.f; render(); var nf = U.$('#chips [data-f="' + filter + '"]'); if (nf) nf.focus();
  });
  render();
  // visiting the page counts as reading: the bell and the menu count clear
  U.store.set('annSeen', items.map(function (a) { return a.id; }));
  var nb = U.$('#notifN'); if (nb) { nb.hidden = true; }
  var cnt = U.$('.sb-link .count'); if (cnt) cnt.remove();
  if (location.hash.indexOf('#n-') === 0) { var t = document.getElementById(location.hash.slice(1)); if (t) { t.classList.add('is-hit'); t.scrollIntoView({ block: 'center' }); } }
})();
