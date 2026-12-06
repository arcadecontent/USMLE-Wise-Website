/* ============================================================
   USMLE Wise: PV Loops (/pv-loops)
   Simplified single-beat model:
     ESPVR   P = Ees (V - V0)            contractility line
     EDPVR   P = A (exp(B V) - 1)        passive filling curve
     Ea      arterial elastance          afterload
   End-systolic volume is where the ESPVR meets the arterial line
   P = Ea (EDV - V), so ESV = (Ea EDV + Ees V0) / (Ees + Ea).
   Valve lesions change the shape of the loop and the forward flow.
   ============================================================ */
import { $, bindRange, chart, chips, fmt, polyArea, icons } from 'lab-kit';

const V0 = 10, CART = 1.75, PMIN = 4;
const DEF = { edv: 120, ea: 1.43, ees: 2.5, hr: 70, stiff: 0, valve: 'none', sev: 60 };
const S = { ...DEF };

function model(s) {
  const sev = s.sev / 100;
  const grad = s.valve === 'as' ? 0.8 * sev * 100 : 0;
  const rf = s.valve === 'mr' ? 0.5 * sev : s.valve === 'ar' ? 0.45 * sev : 0;
  const eaEff = s.valve === 'as' ? s.ea + 0.012 * grad : s.valve === 'mr' ? s.ea * (1 - rf) : s.ea;
  const esv = (eaEff * s.edv + s.ees * V0) / (s.ees + eaEff);
  const svt = Math.max(1, s.edv - esv), svf = svt * (1 - rf);
  const pesLV = s.ees * (esv - V0);
  const B = 0.025 + 0.011 * s.stiff, pref = 9 + 13 * s.stiff, A = pref / (Math.exp(120 * B) - 1);
  const remodel = s.valve === 'ar' || s.valve === 'mr' ? 0.78 : 1;  // chronic volume overload: eccentric hypertrophy makes the ventricle more compliant
  const edpvr = (v) => A * (Math.exp(B * v * remodel) - 1);
  const edp = edpvr(s.edv);
  const pesAo = s.ea * (s.valve === 'ar' ? svt : svf);   // aortic end-systolic pressure from the arterial line
  const sbp = pesAo + 12;
  const lvPeak = Math.max(pesLV + 14, sbp + grad);       // the LV must beat the aorta by the gradient
  const pp = (s.valve === 'ar' ? svt : svf) / CART;
  const dbp = Math.max(25, sbp - pp - (s.valve === 'ar' ? 20 * sev : 0));
  return { grad, rf, eaEff, esv, svt, svf, pesLV, edp, lvPeak, sbp, dbp, pp, edpvr, A, B, co: (svf * s.hr) / 1000, ef: svt / s.edv };
}

function loop(s, m) {
  const pts = [];
  const mr = s.valve === 'mr', ar = s.valve === 'ar';
  const pminV = Math.min(PMIN, m.edp * 0.6);
  // A: end diastole. A to B: isovolumetric contraction (absent in MR)
  pts.push([s.edv, m.edp]);
  const pStart = mr ? m.edp : Math.min(m.dbp, m.lvPeak - 5);
  if (!mr) pts.push([s.edv, pStart]);
  // B to C: ejection, peaking early then falling to the ESPVR
  const tPk = mr ? 0.18 : 0.36;
  for (let i = 1; i <= 28; i++) {
    const t = i / 28;
    const p = t <= tPk ? pStart + (m.lvPeak - pStart) * Math.sin((t / tPk) * Math.PI / 2) : m.lvPeak - (m.lvPeak - m.pesLV) * Math.pow((t - tPk) / (1 - tPk), 1.5);
    pts.push([s.edv - m.svt * t, p]);
  }
  // C to D: isovolumetric relaxation (absent in AR: the ventricle fills from the aorta at once)
  if (ar) pts.push([m.esv + 0.12 * m.svt, 22]); else pts.push([m.esv, pminV]);
  // D to A: filling
  const v0 = ar ? m.esv + 0.12 * m.svt : m.esv, k = 3;
  for (let i = 1; i < 26; i++) { const t = i / 26; pts.push([v0 + (s.edv - v0) * t, pminV + (m.edp - pminV) * ((Math.exp(k * t) - 1) / (Math.exp(k) - 1))]); }
  return pts;
}

const base = (() => { const m = model(DEF); return loop(DEF, m); })();


/** Put the ESPVR / EDPVR / arterial-elastance labels on their lines. */
function labelTexts(s, m, vmax) {
  const out = [];
  const vE = Math.min(245, V0 + 205 / s.ees);
  out.push({ x: vE - 3, y: Math.min(s.ees * (vE - V0) - 10, 205), t: 'ESPVR', anchor: 'end' });
  let vD = 60; for (let v = 60; v <= 245; v += 2) { if (m.edpvr(v) <= 160) vD = v; }
  out.push({ x: vD, y: Math.min(m.edpvr(vD) + 14, 205), t: 'EDPVR', anchor: 'middle' });
  out.push({ x: s.edv + 3, y: 12, t: 'arterial elastance', anchor: 'start', cls: 'lt-note' });
  return out;
}

/* ---------- lessons ---------- */
const LESSON = {
  normal: { n: 'Normal ventricle', one: 'About 120 mL of blood fills the ventricle, and 70 mL (58%) is ejected against a systolic pressure near 110 mmHg.', pts: ['Stroke volume is the width of the loop. Ejection fraction is stroke volume divided by end-diastolic volume.', 'End-systolic volume sits on the contractility line (ESPVR) and end-diastolic volume on the compliance curve (EDPVR).'], pearl: 'Corner C sits on the straight ESPVR line. Its slope is contractility, and it does not change with preload or afterload.' },
  preload: { n: 'More preload', one: 'More venous return fills the ventricle further. The loop moves right and gets wider.', pts: ['Frank-Starling: a bigger end-diastolic volume gives a bigger stroke volume.', 'End-systolic volume barely moves, because it is set by the contractility line.', 'Causes: volume overload, fluid load, regurgitant valves. Treated in practice with diuretics or venodilators (nitrates).'], pearl: 'Preload changes the right side of the loop. Afterload and contractility change the top left.' },
  hypovol: { n: 'Hypovolemia', one: 'Less filling shrinks the loop from the right. Stroke volume falls, so the heart rate rises to defend cardiac output.', pts: ['Narrower loop: smaller stroke volume but a preserved ejection fraction.', 'Tachycardia from the baroreflex partly rescues cardiac output.', 'Hemorrhage, dehydration, venodilation.'], pearl: 'A small, fast heart with a normal EF is hypovolemia, not heart failure.' },
  afterload: { n: 'More afterload', one: 'A higher resistance raises pressure at the same volume. The loop gets taller and narrower.', pts: ['Stroke volume falls and end-systolic volume rises.', 'Systolic pressure rises. The ventricle works harder for less output.', 'Causes: hypertension, aortic stenosis, vasoconstriction. Vasodilators (ACE inhibitors, hydralazine) shift the loop back.'], pearl: 'Afterload tilts the loop: the arterial elastance line gets steeper.' },
  sysHF: { n: 'Systolic heart failure', one: 'A weak ventricle has a flatter contractility line. It ejects less, so blood backs up and the ventricle dilates.', pts: ['Ejection fraction falls (here to about 40%) while end-diastolic volume rises.', 'Loop moves right and loses height: reduced EF, dilated ventricle.', 'Causes: myocardial infarction, dilated cardiomyopathy. Inotropes steepen the line; ACE inhibitors, beta-blockers and diuretics treat the failure.'], pearl: 'Systolic failure is a problem of the ESPVR slope. The loop becomes wide in volume but low in pressure.' },
  inotrope: { n: 'Increased contractility', one: 'A steeper contractility line lets the ventricle empty further. End-systolic volume falls and stroke volume rises.', pts: ['Sympathetic stimulation, digoxin and dobutamine act here.', 'Ejection fraction rises and the loop gets taller.', 'Contractility also raises oxygen demand.'], pearl: 'Corner C slides up the steeper ESPVR line.' },
  exercise: { n: 'Exercise', one: 'Contractility, heart rate and venous return rise together, while arterial elastance falls as muscle vessels dilate.', pts: ['Stroke volume rises and cardiac output can go up several-fold.', 'Falling afterload keeps blood pressure from rising too much.', 'Short diastole at a fast rate is offset by faster relaxation.'], pearl: 'Exercise shifts C up the ESPVR and lowers the afterload line at the same time.' },
  diastolic: { n: 'Diastolic dysfunction', one: 'A stiff, hypertrophied ventricle fills at a high pressure. The compliance curve is steeper, so end-diastolic pressure is high even at a normal volume.', pts: ['Ejection fraction is preserved (HFpEF), but filling pressure is high, so the lungs congest.', 'Causes: hypertension with hypertrophy, aging, restrictive cardiomyopathy, aortic stenosis.', 'An S4 is heard when the atrium forces blood into a stiff ventricle.'], pearl: 'Stiffness moves corner A up the EDPVR, not the ejection side of the loop.' },
  as: { n: 'Aortic stenosis', one: 'The ventricle must generate a much higher pressure than the aorta to push blood through the narrow valve. The loop is tall and narrow, with a high peak.', pts: ['The gap between LV peak pressure (the top of the loop) and aortic systolic pressure is the gradient.', 'Pulsus parvus et tardus: a weak, late pulse. A crescendo-decrescendo systolic murmur radiates to the carotids.', 'Concentric hypertrophy makes the ventricle stiff (a high end-diastolic pressure) and its oxygen demand high: angina, syncope and heart failure follow.'], pearl: 'LV pressure is far above aortic pressure during ejection. Everything else, including stroke volume, falls as severity rises.' },
  mr: { n: 'Mitral regurgitation', one: 'Blood escapes backward into the low-pressure left atrium from the start of systole, so there is no isovolumetric contraction. The loop is a rounded triangle shifted left.', pts: ['Total stroke volume is large, but part of it goes backward. Forward stroke volume is smaller.', 'The ejection fraction looks normal or high, which can hide a failing ventricle.', 'Holosystolic murmur at the apex. The volume overload dilates the left atrium and ventricle (eccentric hypertrophy).'], pearl: 'No isovolumetric phases: the ventricle starts to eject the moment it contracts. The ejection fraction overestimates function.' },
  ar: { n: 'Aortic regurgitation', one: 'Blood leaks back into the ventricle from the aorta during diastole. The ventricle dilates, and the loop is very wide with no isovolumetric relaxation.', pts: ['Large stroke volume ejected into a leaky aorta: wide pulse pressure and a low diastolic pressure.', 'Signs: bounding pulses (water-hammer), head bobbing, Austin Flint murmur, early diastolic decrescendo murmur.', 'Eccentric hypertrophy: the ventricle dilates before it fails.'], pearl: 'Systolic pressure high, diastolic pressure low. The loop has no isovolumetric relaxation because the ventricle fills at once from the aorta.' },
};
const PRESETS = [
  { id: 'normal', label: 'Normal', o: {} }, { id: 'preload', label: 'More preload', o: { edv: 150 } }, { id: 'hypovol', label: 'Hypovolemia', o: { edv: 85, hr: 105 } },
  { id: 'afterload', label: 'More afterload', o: { ea: 2.5 } }, { id: 'sysHF', label: 'Systolic HF', o: { ees: 1.2, edv: 170, ea: 1.8, hr: 85 } },
  { id: 'inotrope', label: 'More contractility', o: { ees: 4.2, hr: 85 } }, { id: 'exercise', label: 'Exercise', o: { ees: 4.5, ea: 1.0, hr: 150, edv: 135 } },
  { id: 'diastolic', label: 'Diastolic dysfunction', o: { stiff: 1, edv: 115, ees: 3.0, ea: 1.9 } },
  { id: 'as', label: 'Aortic stenosis', o: { valve: 'as', sev: 70, ees: 3.0, stiff: 0.5 } },
  { id: 'mr', label: 'Mitral regurgitation', o: { valve: 'mr', sev: 70, edv: 160 } },
  { id: 'ar', label: 'Aortic regurgitation', o: { valve: 'ar', sev: 70, edv: 210, ees: 2.2, ea: 0.9 } },
];
let current = 'normal';

/* ---------- render ---------- */
function render() {
  const m = model(S), pts = loop(S, m);
  const vmax = Math.max(S.edv + 30, 170);
  const espvr = [[V0, 0], [vmax, S.ees * (vmax - V0)]];
  const ed = []; for (let v = V0; v <= vmax; v += 4) ed.push([v, m.edpvr(v)]);
  const ea = [[S.edv, 0], [m.esv, m.pesLV]];
  const yMax = 220;
  const clipY = (a) => a.map(([x, y]) => [x, Math.min(y, yMax)]);
  const A = pts[0], Bp = pts[1], C = pts.find((p, i) => i > 1 && Math.abs(p[0] - m.esv) < 0.01) || pts[29], D = pts[pts.length - 26];
  $('#chart').innerHTML = chart({
    w: 640, h: 430, x: [0, 250], y: [0, yMax], xt: [0, 50, 100, 150, 200, 250], yt: [0, 50, 100, 150, 200], xl: 'LV volume (mL)', yl: 'LV pressure (mmHg)', label: 'Pressure-volume loop',
    areas: [{ pts, cls: 'lt-fill' }],
    series: [
      { d: clipY(ed), cls: 'lt-line lt-line--ghost lt-line--thin lt-line--dash' }, { d: clipY(espvr), cls: 'lt-line lt-line--ghost lt-line--thin lt-line--dash' }, { d: ea, cls: 'lt-line lt-line--amber lt-line--thin lt-line--dash' },
      { d: base.concat([base[0]]), cls: 'lt-line lt-line--ghost' }, { d: pts.concat([pts[0]]), cls: 'lt-line' },
    ],
    dots: [
      { x: A[0], y: A[1], cls: 'lt-dot lt-dot--blue', r: 5, label: 'A', dx: 8, dy: 4 }, { x: Bp[0], y: Bp[1], cls: 'lt-dot lt-dot--blue', r: 5, label: 'B', dx: 8, dy: -6 },
      { x: C[0], y: C[1], cls: 'lt-dot lt-dot--blue', r: 5, label: 'C', dx: -10, dy: -4, anchor: 'end' }, { x: D[0], y: D[1], cls: 'lt-dot lt-dot--blue', r: 5, label: 'D', dx: -10, dy: 14, anchor: 'end' },
    ],
    texts: labelTexts(S, m, vmax).concat(m.grad > 5 ? [{ x: 245, y: Math.min(m.lvPeak + 6, 214), t: `LV peak ${fmt(m.lvPeak, 0)} vs aorta ${fmt(m.sbp, 0)}`, anchor: 'end', cls: 'lt-note' }] : []),
    hlines: m.grad > 5 ? [{ y: m.sbp, cls: 'lt-ref' }] : [],
  });
  $('#chartCap').innerHTML = 'The <b>blue loop</b> is the current beat and the <b>grey loop</b> is normal. Dashed lines: the contractility line (ESPVR), the compliance curve (EDPVR) and, in amber, the arterial elastance (afterload) line.';

  const baseM = model(DEF), sw = polyArea(pts) * 0.0001333;
  const tile = (k, v, warn) => `<div class="lt-tile${warn ? ' is-warn' : ''}"><div class="lt-tile__k">${k}</div><div class="lt-tile__v">${v}</div></div>`;
  $('#tiles').innerHTML = [
    tile('Stroke volume', `${fmt(m.svf, 0)}<small>mL</small>`, m.svf < 55),
    tile('Ejection fraction', `${fmt(m.ef * 100, 0)}<small>%</small>`, m.ef < 0.5),
    tile('Cardiac output', `${fmt(m.co, 1)}<small>L/min</small>`, m.co < 4),
    tile('Blood pressure', `${fmt(m.sbp, 0)}/${fmt(m.dbp, 0)}`, false),
    tile('End-diastolic P', `${fmt(m.edp, 0)}<small>mmHg</small>`, m.edp > 15),
    tile('Stroke work', `${fmt(sw, 2)}<small>J</small>`, false),
  ].join('');

  const L = LESSON[current] || null;
  const dSV = m.svf - baseM.svf, dEF = (m.ef - baseM.ef) * 100;
  const custom = `Compared with normal: stroke volume ${dSV >= 0 ? 'up' : 'down'} ${fmt(Math.abs(dSV), 0)} mL, ejection fraction ${dEF >= 0 ? 'up' : 'down'} ${fmt(Math.abs(dEF), 0)} points, end-systolic volume ${fmt(m.esv, 0)} mL.`;
  $('#panel').innerHTML = L ? `
    <p class="hl-p__kind${current === 'normal' ? ' hl-p__kind--normal' : ''}">${current === 'normal' ? 'Baseline' : 'Situation'}</p>
    <h2 class="hl-p__name">${L.n}</h2><p class="hl-p__one">${L.one}</p>
    <dl class="hl-facts"><div class="hl-fact"><dt>Now</dt><dd>${custom}</dd></div><div class="hl-fact"><dt>Forward flow</dt><dd>${fmt(m.svf, 0)} mL per beat at ${S.hr}/min gives <b>${fmt(m.co, 1)} L/min</b>.</dd></div></dl>
    <h3 class="hl-p__h">Know for the exam</h3><ul class="hl-p__list">${L.pts.map((x) => `<li>${x}</li>`).join('')}</ul>
    <div class="hl-pearl"><strong>Read it like this</strong>${L.pearl}</div>
    ${['as', 'mr', 'ar'].includes(current) ? '<a class="hl-link" href="/murmur">Hear the murmur in the Heart Lab</a>' : ''}` : `
    <p class="hl-p__kind">Custom</p><h2 class="hl-p__name">Your settings</h2><p class="hl-p__one">${custom}</p>
    <dl class="hl-facts"><div class="hl-fact"><dt>Preload</dt><dd>End-diastolic volume ${S.edv} mL moves the loop right (more) or left (less).</dd></div><div class="hl-fact"><dt>Afterload</dt><dd>Arterial elastance ${S.ea.toFixed(2)} sets how tall and narrow the loop is.</dd></div><div class="hl-fact"><dt>Contractility</dt><dd>Slope of the ESPVR (${S.ees.toFixed(2)}) sets how far the ventricle empties.</dd></div></dl>
    <div class="hl-pearl"><strong>Three levers</strong>Preload moves corner A, contractility moves corner C along the ESPVR, afterload tilts the line that links them.</div>`;
}

/* ---------- controls ---------- */
const defs = [['edv', (v) => v + ' mL'], ['ea', (v) => v.toFixed(2)], ['ees', (v) => v.toFixed(2)], ['hr', (v) => v], ['stiff', (v) => (v < 0.1 ? 'normal' : v > 0.7 ? 'very stiff' : 'stiff')], ['sev', (v) => v + '%']];
const R = {};
defs.forEach(([id, f]) => { R[id] = bindRange(id, (v) => { S[id] = v; current = ''; setPreset(null); render(); }, { fmtFn: f }); });
const VALVES = [{ id: 'none', label: 'None' }, { id: 'as', label: 'Aortic stenosis' }, { id: 'mr', label: 'Mitral regurgitation' }, { id: 'ar', label: 'Aortic regurgitation' }];
const setValve = chips($('#valves'), VALVES, (id) => { S.valve = id; current = ''; setPreset(null); render(); });
function apply(id) {
  const p = PRESETS.find((x) => x.id === id); Object.assign(S, DEF, p.o); current = id;
  defs.forEach(([k]) => R[k].set(S[k])); setValve(S.valve); render();
}
const setPreset = chips($('#presets'), PRESETS, (id) => { apply(id); });
apply('normal'); setPreset('normal'); icons();
if (new URLSearchParams(location.search).has('dev')) window.__pv = { S, model, apply, loop };
