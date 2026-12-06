/* ============================================================
   USMLE Wise: Pharmacokinetics Lab (/pharmacokinetics-lab)
   One compartment, integrated numerically so every option works
   together: IV bolus, oral (first-order absorption), continuous
   infusion, a loading dose, and saturable (Michaelis-Menten)
   elimination. Linear-case formulas are shown next to the result.
   ============================================================ */
import { $, bindRange, chart, chips, clamp, fmt, icons } from 'lab-kit';

const DEF = { dose: 300, tau: 8, vd: 50, cl: 5, route: 'iv', f: 80, ka: 1.2, load: false, sat: false, vmax: 21, km: 4, wlo: 4, whi: 12 };
const S = { ...DEF };

function simulate(s) {
  const ke = s.cl / s.vd, th = Math.LN2 / ke;
  const F = s.route === 'iv' || s.route === 'inf' ? 1 : s.f / 100;
  const T = s.sat ? 480 : clamp(Math.max(8 * s.tau, 6 * th), 48, 300);
  const dt = 0.05, n = Math.round(T / dt);
  const target = (s.wlo + s.whi) / 2;
  const ld = (target * s.vd) / F; // loading dose: target x Vd / F
  let A = 0, Ag = 0, nextDose = 0, k = 0;
  const t = [], c = [];
  const rate = s.route === 'inf' ? (F * s.dose) / s.tau : 0;
  for (let i = 0; i <= n; i++) {
    const now = i * dt;
    if (s.route !== 'inf' && now >= nextDose - 1e-9) {
      const d = (k === 0 && s.load ? ld : s.dose) * F;
      if (s.route === 'iv') A += d; else Ag += d;
      k += 1; nextDose = k * s.tau;
    }
    if (s.route === 'inf' && i === 0 && s.load) A += ld;
    t.push(now); c.push(A / s.vd);
    // elimination and absorption over dt
    const conc = A / s.vd;
    const elim = s.sat ? (s.vmax * conc) / (s.km + conc) : s.cl * conc;
    let absorbed = 0;
    if (s.route === 'oral') { absorbed = Ag * (1 - Math.exp(-s.ka * dt)); Ag -= absorbed; }
    A = Math.max(0, A + rate * dt + absorbed - elim * dt);
  }
  return { t, c, T, ke, th, F, ld, target };
}

function metrics(s, sim) {
  const F = sim.F;
  const inRate = s.route === 'inf' ? (F * s.dose) / s.tau : (F * s.dose) / s.tau; // mg/h either way
  let css = null, noSS = false;
  if (s.sat) { if (inRate >= s.vmax) noSS = true; else css = (s.km * inRate) / (s.vmax - inRate); }
  else css = inRate / s.cl;
  // last interval from the simulation
  const tail = sim.c.filter((_, i) => sim.t[i] >= sim.T - s.tau);
  const cmax = Math.max(...tail), cmin = Math.min(...tail);
  const R = 1 / (1 - Math.exp(-sim.ke * s.tau));
  return { css, noSS, cmax, cmin, R, inRate, ssTime: 5 * sim.th };
}

const fR = (v, d = 1) => (Number.isFinite(v) ? v.toFixed(d) : 'n/a');

function render() {
  const sim = simulate(S), m = metrics(S, sim);
  const ymax = Math.max(S.whi * 1.15, ...sim.c.map((x) => x)) * 1.08;
  const step = Math.max(1, Math.round(sim.c.length / 700));
  const pts = []; for (let i = 0; i < sim.c.length; i += step) pts.push([sim.t[i], Math.min(sim.c[i], ymax)]);
  const xt = []; const xs = sim.T > 150 ? 50 : sim.T > 80 ? 20 : 12; for (let x = 0; x <= sim.T; x += xs) xt.push(x);
  const ytStep = ymax > 40 ? 10 : ymax > 20 ? 5 : ymax > 8 ? 2 : 1; const yt = []; for (let y = 0; y <= ymax; y += ytStep) yt.push(+y.toFixed(1));
  const hl = []; if (m.css !== null && !m.noSS) hl.push({ y: m.css, cls: 'lt-ref', label: `average at steady state ${fR(m.css)}` });
  const vl = []; if (!S.sat && m.ssTime < sim.T) vl.push({ x: m.ssTime, cls: 'lt-ref', label: '5 half-lives' });
  $('#chart').innerHTML = chart({
    w: 640, h: 400, x: [0, sim.T], y: [0, ymax], xt, yt, xl: 'Time (hours)', yl: 'Concentration (mg/L)', label: 'Drug concentration over time',
    bands: [{ y0: S.wlo, y1: S.whi, cls: 'lt-band', label: 'therapeutic window' }], series: [{ d: pts, cls: 'lt-line' }], hlines: hl, vlines: vl,
  });
  const over = sim.c.some((x, i) => sim.t[i] > sim.T * 0.5 && x > S.whi), under = m.cmin < S.wlo && !m.noSS;
  $('#chartCap').innerHTML = `${S.sat && m.noSS ? '<b>No steady state:</b> the dose is faster than the most the body can eliminate, so the level climbs for ever. ' : ''}The green band is the therapeutic window. ${m.noSS ? '' : over ? 'Levels rise <b>above</b> the window (toxic range). ' : ''}${!m.noSS && under && !over ? 'Troughs fall <b>below</b> the window (may be ineffective). ' : ''}${!over && !under && !m.noSS ? 'At steady state the level stays inside the window. ' : ''}`;

  const tile = (k, v, w) => `<div class="lt-tile${w ? ' is-warn' : ''}"><div class="lt-tile__k">${k}</div><div class="lt-tile__v">${v}</div></div>`;
  $('#tiles').innerHTML = [
    tile('Half-life', S.sat ? '<small>varies with level</small>' : `${fR(sim.th)}<small>h</small>`),
    tile('Steady-state avg', m.noSS ? 'none' : `${fR(m.css)}<small>mg/L</small>`, m.noSS || m.css > S.whi || m.css < S.wlo),
    tile('Peak and trough', `${fR(m.cmax)} / ${fR(m.cmin)}<small>mg/L</small>`),
    tile('Time to steady state', S.sat ? '<small>long</small>' : `${fR(m.ssTime, 0)}<small>h (5 t&frac12;)</small>`),
    tile('Loading dose', `${fR(sim.ld, 0)}<small>mg</small>`),
    tile('Accumulation', S.sat || S.route === 'inf' ? '<small>n/a</small>' : `${fR(m.R)}<small>x</small>`),
  ].join('');

  const lin = !S.sat;
  $('#panel').innerHTML = `
    <p class="hl-p__kind${S.sat ? '' : ' hl-p__kind--normal'}">${S.sat ? 'Zero-order range' : 'First-order'}</p>
    <h2 class="hl-p__name">${S.route === 'iv' ? 'IV bolus' : S.route === 'oral' ? 'Oral doses' : 'Continuous infusion'}${S.load ? ' with a loading dose' : ''}</h2>
    <p class="hl-p__one">${lin ? `Clearance ${S.cl} L/h and a volume of ${S.vd} L give a half-life of <b>${fR(sim.th)} hours</b>. The level reaches steady state after about <b>${fR(m.ssTime, 0)} hours</b> (5 half-lives), averaging <b>${fR(m.css)} mg/L</b>.` : m.noSS ? 'Dosing faster than the maximum elimination rate means the drug accumulates without limit.' : `With saturable elimination the steady-state level is <b>${fR(m.css)} mg/L</b>, and it climbs steeply with small dose increases.`}</p>
    <dl class="hl-facts">${lin ? `
      <div class="hl-fact"><dt>Half-life</dt><dd>t&frac12; = 0.693 x Vd / CL = 0.693 x ${S.vd} / ${S.cl} = <b>${fR(sim.th)} h</b>.</dd></div>
      <div class="hl-fact"><dt>Steady state</dt><dd>Average level = F x dose / (CL x interval) = <b>${fR(m.css)} mg/L</b>. It depends on <b>clearance</b>, not on volume.</dd></div>
      <div class="hl-fact"><dt>Loading dose</dt><dd>Target x Vd / F = ${fR(sim.target)} x ${S.vd} / ${fR(sim.F, 2)} = <b>${fR(sim.ld, 0)} mg</b>. It depends on <b>volume</b>, not on clearance.</dd></div>
      <div class="hl-fact"><dt>Maintenance</dt><dd>Dose rate = CL x target / F = <b>${fR((S.cl * sim.target) / sim.F * S.tau, 0)} mg</b> every ${S.tau} h to sit at the middle of the window.</dd></div>` : `
      <div class="hl-fact"><dt>Half-life</dt><dd>Not constant. It lengthens as the level rises, because the enzyme is working at its limit.</dd></div>
      <div class="hl-fact"><dt>Dose rate</dt><dd>R = F x dose / interval = <b>${fR(m.inRate)} mg/h</b>. The most the body can remove is Vmax = <b>${S.vmax} mg/h</b>.</dd></div>
      <div class="hl-fact"><dt>Steady state</dt><dd>Css = Km x R / (Vmax - R) = ${S.km} x ${fR(m.inRate)} / (${S.vmax} - ${fR(m.inRate)}) = <b>${m.noSS ? 'none: R is at or above Vmax' : fR(m.css) + ' mg/L'}</b>. As R nears Vmax the level shoots up.</dd></div>
      <div class="hl-fact"><dt>Loading dose</dt><dd>Target x Vd / F = <b>${fR(sim.ld, 0)} mg</b>. The loading dose still depends on volume of distribution.</dd></div>`}
    </dl>
    <h3 class="hl-p__h">Know for the exam</h3>
    <ul class="hl-p__list">
      <li>After 1, 2, 3, 4 and 5 half-lives, 50, 75, 87.5, 93.8 and 96.9% of steady state is reached. Stopping a drug follows the same curve in reverse.</li>
      <li>A larger volume of distribution means a lower starting level for a given dose and a longer half-life.</li>
      <li>${S.sat ? '<b>Zero-order (saturable) elimination</b>: a fixed amount is removed per hour, whatever the level. Phenytoin, ethanol, high-dose aspirin. A small dose rise can cause a large level rise, and the half-life lengthens as levels climb.' : 'First-order elimination removes a fixed <b>fraction</b> per hour. Tick the saturable box to see what happens to a drug like phenytoin.'}</li>
      <li>Oral doses reach a lower, later peak than IV doses of the same size, and bioavailability (F) scales them down.</li>
    </ul>
    <div class="hl-pearl"><strong>Remember the two doses</strong>Loading dose depends on volume of distribution. Maintenance dose depends on clearance. Renal or liver failure changes the maintenance dose, not the loading dose.</div>`;
}

/* ---------- controls ---------- */
const defs = [['dose', (v) => v + ' mg'], ['tau', (v) => v + ' h'], ['vd', (v) => v + ' L'], ['cl', (v) => v + ' L/h'], ['f', (v) => v + '%'], ['ka', (v) => v.toFixed(1) + '/h'], ['vmax', (v) => v + ' mg/h'], ['km', (v) => v + ' mg/L'], ['wlo', (v) => v], ['whi', (v) => v]];
const R = {};
defs.forEach(([id, f]) => { R[id] = bindRange(id, (v) => { S[id] = v; if (S.whi <= S.wlo) { S.whi = S.wlo + 1; R.whi.set(S.whi); } setPreset(null); render(); }, { fmtFn: f }); });
$('#load').addEventListener('change', (e) => { S.load = e.target.checked; setPreset(null); render(); });
$('#sat').addEventListener('change', (e) => { S.sat = e.target.checked; $('#satBox').hidden = !S.sat; setPreset(null); render(); });
const ROUTES = [{ id: 'iv', label: 'IV bolus' }, { id: 'oral', label: 'Oral' }, { id: 'inf', label: 'Infusion' }];
const setRoute = chips($('#routes'), ROUTES, (id) => { S.route = id; $('#oralBox').hidden = id !== 'oral'; setPreset(null); render(); });
function apply(o) {
  Object.assign(S, DEF, o);
  defs.forEach(([id]) => R[id].set(S[id]));
  $('#load').checked = S.load; $('#sat').checked = S.sat; $('#satBox').hidden = !S.sat; $('#oralBox').hidden = S.route !== 'oral'; setRoute(S.route);
  render();
}
const PRESETS = [
  { id: 'iv', label: 'IV every 8 h', o: {} },
  { id: 'oral', label: 'Oral every 12 h', o: { route: 'oral', dose: 400, tau: 12, f: 80, ka: 1.2, wlo: 3, whi: 9 } },
  { id: 'renal', label: 'Kidney failure', o: { cl: 1.5 } },
  { id: 'inducer', label: 'Enzyme inducer', o: { cl: 12 } },
  { id: 'load', label: 'With loading dose', o: { load: true } },
  { id: 'inf', label: 'Continuous infusion', o: { route: 'inf', dose: 300, tau: 8 } },
  { id: 'phen', label: 'Phenytoin 300 mg', o: { sat: true, dose: 300, tau: 24, vd: 45, cl: 5, vmax: 21, km: 4, wlo: 10, whi: 20 } },
  { id: 'phen2', label: 'Phenytoin 400 mg', o: { sat: true, dose: 400, tau: 24, vd: 45, cl: 5, vmax: 21, km: 4, wlo: 10, whi: 20 } },
  { id: 'phen3', label: 'Phenytoin 450 mg', o: { sat: true, dose: 450, tau: 24, vd: 45, cl: 5, vmax: 21, km: 4, wlo: 10, whi: 20 } },
];
const setPreset = chips($('#presets'), PRESETS, (id) => apply(PRESETS.find((p) => p.id === id).o));
apply({}); setPreset('iv'); icons();
if (new URLSearchParams(location.search).has('dev')) window.__pk = { S, simulate, metrics, apply };
