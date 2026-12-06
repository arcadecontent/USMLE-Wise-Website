/* ============================================================
   USMLE Wise: Oxygen Dissociation Curve (/oxygen-dissociation-curve)
   Severinghaus (1979) saturation equation with his pH / PCO2 /
   temperature corrections. 2,3-BPG, fetal Hb, CO and MetHb are
   simple multipliers on the effective PO2 (teaching approximations).
   ============================================================ */
import { $, bindRange, chart, chips, fmt, icons } from 'lab-kit';

const P50_STD = 26.86; // mmHg for the Severinghaus equation at pH 7.40, PCO2 40, 37 C
const sat = (p) => (p <= 0 ? 0 : 1 / (23400 / (p ** 3 + 150 * p) + 1)); // 0..1

const DEF = { ph: 7.4, pco2: 40, temp: 37, dpg: 0, hb: 15, coHb: 0, metHb: 0, hbf: false, mb: false, pao2: 100, pvo2: 40, co: 5 };
const S = { ...DEF };

/** Multiplier on PO2: below 1 means a right shift (hemoglobin needs more PO2 for the same saturation). */
function shiftK(s) {
  let k = Math.pow(10, 0.024 * (37 - s.temp) + 0.40 * (s.ph - 7.4) + 0.06 * Math.log10(40 / s.pco2));
  k /= 1 + 0.12 * s.dpg;                 // 2,3-BPG: more BPG, right shift
  if (s.hbf) k *= 1.38;                  // HbF binds BPG poorly: P50 about 19.5
  k *= 1 + 0.012 * s.coHb;               // CO left-shifts the remaining hemoglobin
  k *= 1 + 0.006 * s.metHb;              // MetHb does the same, more mildly
  return k;
}
const p50Of = (k) => P50_STD / k;
const avail = (s) => 1 - (s.coHb + s.metHb) / 100;
const satAt = (p, k) => sat(p * k);
const content = (s, p, k) => 1.34 * s.hb * avail(s) * satAt(p, k) + 0.003 * p; // mL O2 per dL

function compute() {
  const k = shiftK(S), p50 = p50Of(k);
  const sa = satAt(S.pao2, k), sv = satAt(S.pvo2, k);
  const ca = content(S, S.pao2, k), cv = content(S, S.pvo2, k);
  return { k, p50, sa, sv, ca, cv, do2: ca * S.co * 10, extr: ca > 0 ? ((ca - cv) / ca) * 100 : 0, unload: ca - cv };
}

function curve(k) { const d = []; for (let p = 0; p <= 150; p += 1.5) d.push([p, satAt(p, k) * 100]); return d; }

function render() {
  const r = compute(), k0 = 1;
  const series = [{ d: curve(k0), cls: 'lt-line lt-line--ghost lt-line--dash' }, { d: curve(r.k), cls: 'lt-line' }];
  if (S.mb) { const d = []; for (let p = 0; p <= 150; p += 1.5) d.push([p, (p / (p + 2.75)) * 100]); series.push({ d, cls: 'lt-line lt-line--green' }); }
  const hl = [{ y: 50, cls: 'lt-ref' }];
  const dots = [
    { x: r.p50, y: 50, cls: 'lt-dot lt-dot--blue', r: 5, label: `P50 ${fmt(r.p50, 1)}`, dx: 8, dy: 18 },
    { x: S.pao2, y: r.sa * 100, cls: 'lt-dot', r: 6.5, label: `artery ${fmt(r.sa * 100, 0)}%`, dx: -10, dy: -10, anchor: 'end' },
    { x: S.pvo2, y: r.sv * 100, cls: 'lt-dot', r: 6.5, label: `vein ${fmt(r.sv * 100, 0)}%`, dx: 10, dy: 20 },
  ];
  const texts = [{ x: 148, y: 6, t: 'dashed: normal curve', anchor: 'end' }];
  if (S.mb) texts.push({ x: 20, y: 96, t: 'myoglobin (P50 2.75)', cls: 'lt-note' });
  $('#chart').innerHTML = chart({
    w: 640, h: 420, x: [0, 150], y: [0, 100], xt: [0, 25, 50, 75, 100, 125, 150], yt: [0, 20, 40, 60, 80, 100], xl: 'PO2 (mmHg)', yl: 'Hemoglobin saturation (%)', label: 'Oxyhemoglobin dissociation curve',
    series, hlines: hl, dots, texts,
    areas: [{ pts: [[Math.min(S.pvo2, S.pao2), 0]].concat(curve(r.k).filter(([p]) => p > Math.min(S.pvo2, S.pao2) && p < Math.max(S.pvo2, S.pao2)), [[Math.max(S.pvo2, S.pao2), 0]]), cls: 'lt-fill' }],
  });
  const dir = r.p50 > P50_STD + 1.5 ? 'right' : r.p50 < P50_STD - 1.5 ? 'left' : 'none';
  $('#chartCap').innerHTML = dir === 'none' ? 'The <b>blue curve</b> sits on the normal (dashed) curve. The shaded block is the saturation that is given up between artery and vein.' : `The curve has shifted <b>${dir}</b>${dir === 'right' ? ': P50 is higher, so hemoglobin releases oxygen at a higher PO2' : ': P50 is lower, so hemoglobin holds on to oxygen and releases less in the tissues'}. The shaded block is what is unloaded between artery and vein.`;

  const tile = (k, v, w) => `<div class="lt-tile${w ? ' is-warn' : ''}"><div class="lt-tile__k">${k}</div><div class="lt-tile__v">${v}</div></div>`;
  $('#tiles').innerHTML = [
    tile('P50', `${fmt(r.p50, 1)}<small>mmHg</small>`, dir !== 'none'),
    tile('Art. saturation', `${fmt(r.sa * 100, 0)}<small>%</small>`, r.sa < 0.9),
    tile('O2 content', `${fmt(r.ca, 1)}<small>mL/dL</small>`, r.ca < 16),
    tile('Delivery', `${fmt(r.do2, 0)}<small>mL/min</small>`, r.do2 < 800),
    tile('Venous sat.', `${fmt(r.sv * 100, 0)}<small>%</small>`, false),
    tile('Extraction', `${fmt(r.extr, 0)}<small>%</small>`, false),
  ].join('');

  // explanation
  const why = [];
  if (S.ph < 7.37) why.push('acidosis (Bohr effect)'); if (S.ph > 7.43) why.push('alkalosis');
  if (S.pco2 > 44) why.push('high CO2'); if (S.pco2 < 36) why.push('low CO2');
  if (S.temp > 38) why.push('fever or heat'); if (S.temp < 36) why.push('cold');
  if (S.dpg > 0.15) why.push('more 2,3-BPG'); if (S.dpg < -0.15) why.push('less 2,3-BPG');
  if (S.hbf) why.push('fetal hemoglobin'); if (S.coHb > 2) why.push(`carbon monoxide (${S.coHb}%)`); if (S.metHb > 2) why.push(`methemoglobin (${S.metHb}%)`);
  const notes = [];
  if (S.coHb > 2) notes.push('<b>Carbon monoxide</b> does two things: it takes up hemoglobin sites (lower capacity) and left-shifts the rest. Content and delivery fall even though PaO2 is normal. A pulse oximeter reads carboxyhemoglobin as oxyhemoglobin, so SpO2 looks normal: use co-oximetry. Treat with 100% oxygen or hyperbaric oxygen.');
  if (S.metHb > 2) notes.push('<b>Methemoglobin</b> holds iron as Fe3+ so it cannot carry oxygen and it left-shifts the rest. Blood looks chocolate brown, and pulse oximetry tends toward 85%. Causes include nitrites, dapsone, benzocaine. Treat with methylene blue (avoid in G6PD deficiency).');
  if (S.hb < 10) notes.push('<b>Anemia</b> leaves saturation and PaO2 normal but cuts oxygen content in proportion to hemoglobin. A normal SpO2 does not exclude poor delivery.');
  if (S.hbf) notes.push('<b>Fetal hemoglobin</b> has a lower P50 (about 19 to 20 mmHg) because it binds 2,3-BPG poorly. The fetus can pull oxygen from maternal blood across the placenta.');
  if (S.pao2 < 60) notes.push('At a PaO2 below about 60 mmHg you are on the steep part of the curve: a small fall in PaO2 now causes a large fall in saturation.');
  $('#panel').innerHTML = `
    <p class="hl-p__kind${dir === 'none' ? ' hl-p__kind--normal' : ''}">${dir === 'right' ? 'Right shift' : dir === 'left' ? 'Left shift' : 'Normal position'}</p>
    <h2 class="hl-p__name">${dir === 'right' ? 'Easier unloading' : dir === 'left' ? 'Tighter binding' : 'Normal curve'}</h2>
    <p class="hl-p__one">${dir === 'none' ? 'With pH 7.40, PCO2 40, 37 C and normal 2,3-BPG, half of the hemoglobin is saturated at about 27 mmHg (the P50).' : `P50 is <b>${fmt(r.p50, 1)} mmHg</b> (normal about 27). ${why.length ? 'Because of: ' + why.join(', ') + '.' : ''}`}</p>
    <dl class="hl-facts">
      <div class="hl-fact"><dt>Arterial</dt><dd>PO2 ${S.pao2} gives <b>${fmt(r.sa * 100, 0)}%</b> saturation and a content of <b>${fmt(r.ca, 1)} mL O2/dL</b>.</dd></div>
      <div class="hl-fact"><dt>Venous</dt><dd>PO2 ${S.pvo2} gives <b>${fmt(r.sv * 100, 0)}%</b> saturation and <b>${fmt(r.cv, 1)} mL/dL</b>.</dd></div>
      <div class="hl-fact"><dt>Unloaded</dt><dd><b>${fmt(r.unload, 1)} mL/dL</b> (${fmt(r.extr, 0)}% extraction). Delivery = cardiac output x content = <b>${fmt(r.do2, 0)} mL/min</b>.</dd></div>
      <div class="hl-fact"><dt>Formula</dt><dd>Content = 1.34 x Hb x saturation + 0.003 x PO2. The dissolved part is tiny at normal PO2.</dd></div>
    </dl>
    ${notes.length ? `<h3 class="hl-p__h">What this means</h3><ul class="hl-p__list">${notes.map((n) => `<li>${n}</li>`).join('')}</ul>` : ''}
    <div class="hl-pearl"><strong>Left in the lung, right in the tissue</strong>The sigmoid shape lets hemoglobin load fully at lung PO2 (the flat top) and unload a lot over the small PO2 drop in the tissues (the steep part). A shift changes where on that slope the tissues operate.</div>`;
}

/* ---------- controls ---------- */
const R = {};
const defs = [['ph', (v) => v.toFixed(2)], ['pco2', (v) => v], ['temp', (v) => v.toFixed(1)], ['dpg', (v) => (v < -0.15 ? 'low' : v > 0.15 ? 'high' : 'normal')], ['hb', (v) => v.toFixed(1)], ['coHb', (v) => v + '%'], ['metHb', (v) => v + '%'], ['pao2', (v) => v], ['pvo2', (v) => v], ['co', (v) => v.toFixed(1)]];
defs.forEach(([id, f]) => { R[id] = bindRange(id, (v) => { S[id] = v; setChip(null); render(); }, { fmtFn: f }); });
$('#hbf').addEventListener('change', (e) => { S.hbf = e.target.checked; setChip(null); render(); });
$('#mb').addEventListener('change', (e) => { S.mb = e.target.checked; render(); });

function apply(o) {
  Object.assign(S, DEF, o);
  defs.forEach(([id]) => R[id].set(S[id]));
  $('#hbf').checked = S.hbf;
  render();
}
const PRESETS = [
  { id: 'normal', label: 'Normal', o: {} },
  { id: 'exercise', label: 'Exercising muscle', o: { ph: 7.2, pco2: 55, temp: 40, dpg: 0.3, pvo2: 22 } },
  { id: 'hyperv', label: 'Hyperventilation', o: { ph: 7.55, pco2: 25 } },
  { id: 'altitude', label: 'High altitude', o: { ph: 7.48, pco2: 28, dpg: 1, pao2: 55, hb: 18 } },
  { id: 'co', label: 'CO poisoning', o: { coHb: 40, pvo2: 40 } },
  { id: 'meth', label: 'Methemoglobinemia', o: { metHb: 25 } },
  { id: 'fetal', label: 'Fetal blood', o: { hbf: true, pao2: 30, pvo2: 20, hb: 17 } },
  { id: 'anemia', label: 'Anemia', o: { hb: 7, co: 7 } },
  { id: 'stored', label: 'Stored blood', o: { dpg: -1 } },
];
const setChip = chips($('#presets'), PRESETS, (id) => apply(PRESETS.find((p) => p.id === id).o));
apply({}); setChip('normal'); icons();
if (new URLSearchParams(location.search).has('dev')) window.__o2 = { S, compute, shiftK, apply };
