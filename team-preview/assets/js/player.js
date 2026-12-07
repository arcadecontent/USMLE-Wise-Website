/* ==========================================================================
   Mock video player. No real video: playback is simulated on a timer so the
   behavior (resume, scrub, speed, captions, chapters, up-next) can be judged.
   The developer should replace the title card with a real <video> / HLS player
   and keep this control set and these shortcuts.
   ========================================================================== */
(function () {
  'use strict';
  var U = UW, fmt = UW.fmt;
  var SPEEDS = [0.75, 1, 1.25, 1.5, 1.75, 2];

  U.Player = function (root, lesson, o) {
    o = o || {};
    var t = Math.min(o.start || 0, lesson.dur - 1), speed = U.store.get('speed', 1), playing = false, cc = U.store.get('cc', false);
    var timer = null, lastSave = 0, completed = !!o.completed, countdownTimer = null, idleTimer = null;
    var dur = lesson.dur;

    root.classList.add('player');
    root.innerHTML =
      '<div class="player__poster">' + U.thumb(lesson, { len: false, play: false, bar: false }) + '</div>' +
      '<div class="player__title"><div class="eyebrow" style="color:var(--stage-text-2)">' + U.esc(lesson.dayTitle) + ' &middot; Part ' + lesson.part + '</div><div class="player__ttl">' + U.esc(lesson.title) + '</div></div>' +
      '<button type="button" class="player__big" aria-label="Play">' + U.i('play') + '</button>' +
      '<div class="player__resume" hidden></div>' +
      '<div class="player__cc" hidden aria-live="off"></div>' +
      '<div class="player__ctrl">' +
        '<div class="scrub" role="slider" tabindex="0" aria-label="Seek" aria-valuemin="0" aria-valuemax="' + dur + '" aria-valuenow="0" aria-valuetext="0:00"><div class="scrub__track"><div class="scrub__fill"></div></div>' +
          lesson.chapters.slice(1).map(function (c) { return '<span class="scrub__tick" style="left:' + (c.t / dur * 100).toFixed(2) + '%"></span>'; }).join('') + '<div class="scrub__knob"></div><div class="scrub__tip" hidden></div></div>' +
        '<div class="ctrls">' +
          '<button type="button" class="pbtn" data-a="play" aria-label="Play">' + U.i('play') + '</button>' +
          '<button type="button" class="pbtn" data-a="back" aria-label="Back 10 seconds">' + U.i('rotate-ccw') + '<span class="pbtn__n">10</span></button>' +
          '<button type="button" class="pbtn" data-a="fwd" aria-label="Forward 10 seconds">' + U.i('rotate-cw') + '<span class="pbtn__n">10</span></button>' +
          '<span class="ptime mono"><span data-r="cur">0:00</span> / ' + fmt.clock(dur) + '</span><span class="grow"></span>' +
          '<button type="button" class="pbtn" data-a="cc" aria-label="Captions" aria-pressed="false">' + U.i('captions') + '</button>' +
          '<button type="button" class="pbtn pbtn--txt" data-a="speed" aria-haspopup="true" aria-expanded="false" aria-label="Playback speed">1&times;</button>' +
          '<button type="button" class="pbtn" data-a="full" aria-label="Fullscreen">' + U.i('maximize') + '</button>' +
        '</div></div>' +
      '<div class="player__end" hidden></div>';
    U.icons();

    var $ = function (s) { return root.querySelector(s); };
    var els = { big: $('.player__big'), play: $('[data-a="play"]'), cur: $('[data-r="cur"]'), fill: $('.scrub__fill'), knob: $('.scrub__knob'), scrub: $('.scrub'), tip: $('.scrub__tip'),
      cc: $('.player__cc'), ccBtn: $('[data-a="cc"]'), speed: $('[data-a="speed"]'), resume: $('.player__resume'), end: $('.player__end') };

    function chapterAt(x) { var c = lesson.chapters[0]; lesson.chapters.forEach(function (k) { if (x >= k.t) c = k; }); return c; }
    function paint() {
      var p = t / dur;
      els.fill.style.transform = 'scaleX(' + p + ')'; els.knob.style.left = (p * 100) + '%';
      els.cur.textContent = fmt.clock(t);
      els.scrub.setAttribute('aria-valuenow', Math.floor(t)); els.scrub.setAttribute('aria-valuetext', fmt.clock(t) + ' of ' + fmt.clock(dur));
      if (cc && playing) { els.cc.hidden = false; els.cc.textContent = chapterAt(t).title + '...'; } else els.cc.hidden = true;
    }
    function setPlaying(v) {
      playing = v; root.classList.toggle('is-playing', v);
      els.play.innerHTML = U.i(v ? 'pause' : 'play'); els.play.setAttribute('aria-label', v ? 'Pause' : 'Play');
      els.big.hidden = v; U.icons();
      if (v) { els.resume.hidden = true; els.end.hidden = true; clearInterval(countdownTimer); }
      clearInterval(timer);
      if (v) timer = setInterval(tick, 250); else save(true);
      wake();
    }
    function tick() {
      t += 0.25 * speed;
      if (t >= dur) { t = dur; paint(); finish(); return; }
      if (!completed && t / dur >= 0.92) { completed = true; if (o.onComplete) o.onComplete(); }
      if (t - lastSave >= 10) save();
      paint();
    }
    function save(force) { if (o.onSave && (force || Math.abs(t - lastSave) >= 1)) { lastSave = t; o.onSave(t); } }
    function seek(x) { t = Math.max(0, Math.min(dur, x)); lastSave = t; paint(); save(true); }
    function finish() {
      setPlaying(false); els.big.hidden = true;
      if (!completed) { completed = true; if (o.onComplete) o.onComplete(); }
      var n = o.next;
      if (n) {
        var left = 8;
        els.end.innerHTML = '<div class="eyebrow" style="color:var(--stage-text-2)">Up next in <span data-r="cd">8</span></div><div class="player__endttl">' + (n.course ? U.esc(MOCK.getCourse(n.course).dayLabel) + ' ' + n.day + ' &middot; Part ' + n.part : '') + ': ' + U.esc(n.title) + '</div><div class="row" style="justify-content:center;margin-top:14px"><a class="btn btn--primary" href="' + U.lessonUrl(n.id, '&autoplay=1') + '">' + U.i('play') + 'Play now</a><button type="button" class="btn" data-a="cancel">Cancel</button><button type="button" class="btn btn--ghost" data-a="replay" style="color:var(--stage-text)">Replay</button></div>';
        els.end.hidden = false; U.icons();
        countdownTimer = setInterval(function () { left--; var cd = $('[data-r="cd"]'); if (cd) cd.textContent = left; if (left <= 0) { clearInterval(countdownTimer); location.href = U.lessonUrl(n.id, '&autoplay=1'); } }, 1000);
      } else {
        els.end.innerHTML = o.endHtml ? (o.endHtml + '<div class="row" style="justify-content:center;margin-top:10px"><button type="button" class="btn btn--ghost" data-a="replay" style="color:var(--stage-text)">Replay</button></div>') : '<div class="eyebrow" style="color:var(--stage-text-2)">End of cohort</div><div class="player__endttl">That was the last recording in this cohort.</div><div class="row" style="justify-content:center;margin-top:14px"><a class="btn btn--primary" href="' + U.courseUrl(lesson.course) + '">Back to course</a><button type="button" class="btn btn--ghost" data-a="replay" style="color:var(--stage-text)">Replay</button></div>';
        els.end.hidden = false;
      }
    }
    function toggle() { if (t >= dur) { t = 0; } setPlaying(!playing); }
    function setSpeed(s) { speed = s; U.store.set('speed', s); els.speed.innerHTML = (s + '').replace(/^0\./, '.') + '&times;'; }
    function setCC(v) { cc = v; U.store.set('cc', v); els.ccBtn.setAttribute('aria-pressed', String(v)); paint(); }
    function wake() { root.classList.remove('is-idle'); clearTimeout(idleTimer); if (playing) idleTimer = setTimeout(function () { if (playing && !openPopFor()) root.classList.add('is-idle'); }, 2600); }
    function openPopFor() { return els.speed.getAttribute('aria-expanded') === 'true'; }

    // seeking via the scrub bar (pointer drag + keyboard)
    function posFromEvent(e) { var r = els.scrub.getBoundingClientRect(); return Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)) * dur; }
    var dragging = false;
    els.scrub.addEventListener('pointerdown', function (e) { dragging = true; els.scrub.setPointerCapture(e.pointerId); seek(posFromEvent(e)); });
    els.scrub.addEventListener('pointermove', function (e) {
      var x = posFromEvent(e), r = els.scrub.getBoundingClientRect();
      els.tip.hidden = false; els.tip.style.left = Math.max(30, Math.min(r.width - 30, e.clientX - r.left)) + 'px';
      els.tip.innerHTML = '<span class="mono">' + fmt.clock(x) + '</span><span>' + U.esc(chapterAt(x).title) + '</span>';
      if (dragging) seek(x);
    });
    els.scrub.addEventListener('pointerup', function () { dragging = false; });
    els.scrub.addEventListener('pointerleave', function () { els.tip.hidden = true; });
    els.scrub.addEventListener('keydown', function (e) {
      var d = { ArrowRight: 5, ArrowLeft: -5, ArrowUp: 5, ArrowDown: -5, PageUp: 30, PageDown: -30 }[e.key];
      if (d) { e.preventDefault(); e.stopPropagation(); seek(t + d); }
      if (e.key === 'Home') { e.preventDefault(); seek(0); } if (e.key === 'End') { e.preventDefault(); seek(dur - 1); }
    });

    root.addEventListener('click', function (e) {
      var b = e.target.closest('[data-a]'); if (!b) return;
      var a = b.dataset.a;
      if (a === 'play') toggle();
      else if (a === 'back') seek(t - 10);
      else if (a === 'fwd') seek(t + 10);
      else if (a === 'cc') setCC(!cc);
      else if (a === 'full') { if (document.fullscreenElement) document.exitFullscreen(); else if (root.requestFullscreen) root.requestFullscreen(); }
      else if (a === 'cancel') { clearInterval(countdownTimer); els.end.hidden = true; els.big.hidden = false; }
      else if (a === 'replay') { clearInterval(countdownTimer); els.end.hidden = true; t = 0; setPlaying(true); }
      else if (a === 'speed') {
        if (b.getAttribute('aria-expanded') === 'true') { U.closePop(); return; }
        var m = U.el('<div role="menu" aria-label="Playback speed">' + SPEEDS.map(function (s) { return '<button type="button" role="menuitemradio" class="menu-item" data-s="' + s + '" aria-checked="' + (s === speed) + '">' + (s === 1 ? 'Normal' : s + '&times;') + '</button>'; }).join('') + '</div>');
        m.style.minWidth = '140px';
        m.addEventListener('click', function (ev) { var x = ev.target.closest('[data-s]'); if (x) { setSpeed(+x.dataset.s); U.closePop(); } });
        U.popover(b, m, { align: 'end', up: true });
      }
    });
    els.big.addEventListener('click', toggle);
    $('.player__poster').addEventListener('click', toggle);
    ['pointermove', 'pointerdown', 'focusin'].forEach(function (ev) { root.addEventListener(ev, wake); });
    document.addEventListener('fullscreenchange', function () { root.classList.toggle('is-full', document.fullscreenElement === root); });

    // global shortcuts (only when not typing)
    document.addEventListener('keydown', function (e) {
      if (e.ctrlKey || e.metaKey || e.altKey) return;
      var el = document.activeElement, tag = el ? el.tagName : '';
      if (/INPUT|TEXTAREA|SELECT/.test(tag) || (el && el.isContentEditable) || el === els.scrub) return;
      var k = e.key;
      if ((k === ' ' && !/BUTTON|A/.test(tag)) || k === 'k' || k === 'K') { e.preventDefault(); toggle(); }
      else if (k === 'j' || k === 'J' || (k === 'ArrowLeft' && !/BUTTON|A/.test(tag))) { e.preventDefault(); seek(t - 10); }
      else if (k === 'l' || k === 'L' || (k === 'ArrowRight' && !/BUTTON|A/.test(tag))) { e.preventDefault(); seek(t + 10); }
      else if (k === 'f' || k === 'F') { e.preventDefault(); root.querySelector('[data-a="full"]').click(); }
      else if (k === 'c' || k === 'C') { setCC(!cc); }
      else if (k === '>' || k === '.') { var i = SPEEDS.indexOf(speed); if (i < SPEEDS.length - 1) { setSpeed(SPEEDS[i + 1]); U.toast('Speed ' + speed + '×', { icon: 'gauge', ms: 1200 }); } }
      else if (k === '<' || k === ',') { var j = SPEEDS.indexOf(speed); if (j > 0) { setSpeed(SPEEDS[j - 1]); U.toast('Speed ' + speed + '×', { icon: 'gauge', ms: 1200 }); } }
    });
    window.addEventListener('pagehide', function () { save(true); });

    // init
    setSpeed(speed); setCC(cc); paint();
    if (t > 5 && !o.autoplay) {
      els.resume.hidden = false;
      els.resume.innerHTML = '<span class="rs">' + U.i('history', 'lucide--sm') + '<span class="rs-lbl">Resuming from</span> <strong>' + fmt.clock(t) + '</strong></span><button type="button" class="player__link" data-r="restart">Start over</button>';
      U.icons();
      els.resume.querySelector('[data-r="restart"]').addEventListener('click', function (e) { e.stopPropagation(); seek(0); els.resume.hidden = true; });
    }
    if (o.autoplay) setPlaying(true);

    return { seek: function (x) { seek(x); }, play: function () { if (!playing) setPlaying(true); }, pause: function () { if (playing) setPlaying(false); }, time: function () { return t; }, isPlaying: function () { return playing; } };
  };

  /* locked / processing state: no controls, one clear message */
  U.PlayerBlocked = function (root, lesson, kind, msg) {
    root.classList.add('player', 'player--blocked');
    root.innerHTML = '<div class="player__poster">' + U.thumb(lesson, { len: false, play: false, bar: false }) + '</div><div class="player__blocked"><span class="player__lock">' + U.i(kind === 'processing' ? 'loader' : 'lock', 'lucide--lg') + '</span><div class="player__endttl">' + msg.title + '</div><p style="color:var(--stage-text-2);max-width:42ch;margin:6px auto 0">' + msg.body + '</p></div>';
    U.icons();
  };
})();
