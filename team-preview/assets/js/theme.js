/* Runs in <head> so the right theme is set before first paint (no flash). */
(function () {
  var t = null;
  try { t = localStorage.getItem('uw.theme'); } catch (e) {}
  if (t !== 'light' && t !== 'dark') {
    t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
  }
  document.documentElement.setAttribute('data-theme', t);
})();
