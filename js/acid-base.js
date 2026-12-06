/* ============================================================
   USMLE Wise: Acid-Base Interpreter (/acid-base-interpreter)
   analyze() is a pure function: values in, a list of reasoning
   steps and a set of "components" out. The page only renders it.
   ============================================================ */
import { $, $$, chart, createQuiz, chips, fmt, icons } from 'lab-kit';

const NA = { ph: [7.35, 7.45], pco2: [35, 45], hco3: [22, 26] };

/* ---------- the logic ---------- */
export function analyze(v) {
  const { ph, pco2, hco3 } = v;
  const steps = [], comp = new Set();
  const out = { steps, comp, expected: null, ag: null, agc: null, delta: null, headline: '', causes: [], fit: true };
  const has = (x) => Number.isFinite(x);
  if (![ph, pco2, hco3].every(has) || pco2 <= 0 || hco3 <= 0) { out.headline = 'Enter pH, PaCO2 and HCO3 to begin.'; out.empty = true; return out; }

  // 1. Do the numbers fit?
  const calc = 6.1 + Math.log10(hco3 / (0.03 * pco2));
  out.calcPh = calc;
  out.fit = Math.abs(calc - ph) <= 0.06;
  steps.push(out.fit
    ? `<b>The numbers fit.</b> From HCO3 ${hco3} and PaCO2 ${pco2}, the Henderson-Hasselbalch equation predicts a pH of ${fmt(calc, 2)}. Yours is ${fmt(ph, 2)}.`
    : `<b>The numbers do not fit.</b> HCO3 ${hco3} and PaCO2 ${pco2} predict a pH of ${fmt(calc, 2)}, but the pH is ${fmt(ph, 2)}. Check for a typo or a venous or mixed sample before going on.`);

  // 2. pH
  const acid = ph < NA.ph[0], alk = ph > NA.ph[1];
  const lowH = hco3 < NA.hco3[0], highH = hco3 > NA.hco3[1], lowC = pco2 < NA.pco2[0], highC = pco2 > NA.pco2[1];
  steps.push(`<b>pH ${fmt(ph, 2)}: ${acid ? 'acidemia' : alk ? 'alkalemia' : 'normal range'}.</b> ${acid || alk ? 'The primary process is the one that moves the pH in that direction.' : 'A normal pH does not rule out a disorder: look for opposing processes.'}`);

  // anion gap (needed for the metabolic reasoning)
  let hag = false;
  if (has(v.na) && has(v.cl)) {
    out.ag = v.na - v.cl - hco3;
    out.agc = has(v.alb) ? out.ag + 2.5 * (4 - v.alb) : out.ag;
    hag = out.agc > 12;
  }

  // 3. primary process and compensation
  let primary = '', expTxt = '';
  const macComp = () => {
    const e = 1.5 * hco3 + 8; out.expected = { type: 'pco2', value: e };
    if (pco2 > e + 2) { comp.add('raci'); expTxt = `Winter formula: expected PaCO2 = 1.5 x ${hco3} + 8 = ${fmt(e, 0)} (plus or minus 2). Measured ${pco2} is <b>higher</b>, so there is also a <b>respiratory acidosis</b> (inadequate ventilation).`; }
    else if (pco2 < e - 2) { comp.add('ralk'); expTxt = `Winter formula: expected PaCO2 = 1.5 x ${hco3} + 8 = ${fmt(e, 0)} (plus or minus 2). Measured ${pco2} is <b>lower</b>, so there is also a <b>respiratory alkalosis</b>.`; }
    else expTxt = `Winter formula: expected PaCO2 = 1.5 x ${hco3} + 8 = ${fmt(e, 0)} (plus or minus 2). Measured ${pco2} fits: <b>appropriate respiratory compensation</b>.`;
  };
  const malkComp = () => {
    const e = 40 + 0.7 * (hco3 - 24); out.expected = { type: 'pco2', value: e };
    if (pco2 > e + 5) { comp.add('raci'); expTxt = `Expected PaCO2 is about ${fmt(e, 0)} (it rises about 0.7 per 1 rise in HCO3). Measured ${pco2} is higher: also a <b>respiratory acidosis</b>.`; }
    else if (pco2 < e - 5) { comp.add('ralk'); expTxt = `Expected PaCO2 is about ${fmt(e, 0)}. Measured ${pco2} is lower: also a <b>respiratory alkalosis</b>.`; }
    else expTxt = `Expected PaCO2 is about ${fmt(e, 0)} (it rises about 0.7 per 1 rise in HCO3). Measured ${pco2} fits: <b>appropriate compensation</b>.`;
  };
  const raciComp = () => {
    const ea = 24 + 0.1 * (pco2 - 40), ec = 24 + 0.35 * (pco2 - 40);
    out.expected = { type: 'hco3', value: hco3 >= (ea + ec) / 2 ? ec : ea };
    if (hco3 > ec + 2) { comp.add('malk'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute (1 per 10 PaCO2) or ${fmt(ec, 0)} if chronic (3.5 per 10). Measured ${hco3} is above both: also a <b>metabolic alkalosis</b>.`; }
    else if (hco3 < ea - 2) { comp.add('maci'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute or ${fmt(ec, 0)} if chronic. Measured ${hco3} is below both: also a <b>metabolic acidosis</b>.`; }
    else if (hco3 <= ea + 2) { comp.add('racute'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute (1 per 10 PaCO2). Measured ${hco3} fits an <b>acute</b> respiratory acidosis: the kidneys have not had time to compensate.`; }
    else if (hco3 >= ec - 2) { comp.add('rchron'); expTxt = `Expected HCO3 is ${fmt(ec, 0)} if chronic (3.5 per 10 PaCO2). Measured ${hco3} fits a <b>chronic</b> respiratory acidosis with renal compensation.`; }
    else { comp.add('racute'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute or ${fmt(ec, 0)} if chronic. Measured ${hco3} lies between them: a <b>subacute or partly compensated</b> respiratory acidosis.`; }
  };
  const ralkComp = () => {
    const ea = 24 - 0.2 * (40 - pco2), ec = 24 - 0.4 * (40 - pco2);
    out.expected = { type: 'hco3', value: hco3 <= (ea + ec) / 2 ? ec : ea };
    if (hco3 > ea + 2) { comp.add('malk'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute (2 per 10 PaCO2) or ${fmt(ec, 0)} if chronic (4 per 10). Measured ${hco3} is above both: also a <b>metabolic alkalosis</b>.`; }
    else if (hco3 < ec - 2) { comp.add('maci'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute or ${fmt(ec, 0)} if chronic. Measured ${hco3} is below both: also a <b>metabolic acidosis</b>.`; }
    else if (hco3 >= ea - 2) { comp.add('ralk_acute'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute (2 per 10 PaCO2). Measured ${hco3} fits an <b>acute</b> respiratory alkalosis.`; }
    else if (hco3 <= ec + 2) { comp.add('ralk_chronic'); expTxt = `Expected HCO3 is ${fmt(ec, 0)} if chronic (4 per 10 PaCO2). Measured ${hco3} fits a <b>chronic</b> respiratory alkalosis.`; }
    else { comp.add('ralk_acute'); expTxt = `Expected HCO3 is ${fmt(ea, 0)} if acute or ${fmt(ec, 0)} if chronic. Measured ${hco3} lies between them: a <b>subacute</b> respiratory alkalosis.`; }
  };

  if (acid) {
    if (lowH && highC) { primary = 'Mixed metabolic and respiratory acidosis'; comp.add('maci'); comp.add('raci'); expTxt = 'Both HCO3 is low and PaCO2 is high, so both processes push the pH down and neither compensates the other.'; out.expected = { type: 'pco2', value: 1.5 * hco3 + 8 }; }
    else if (lowH) { primary = 'Metabolic acidosis'; comp.add('maci'); macComp(); }
    else if (highC) { primary = 'Respiratory acidosis'; comp.add('raci'); raciComp(); }
    else { primary = 'Acidemia with a normal HCO3 and PaCO2'; expTxt = 'Neither HCO3 nor PaCO2 explains the acidemia: recheck the values.'; }
  } else if (alk) {
    if (highH && lowC) { primary = 'Mixed metabolic and respiratory alkalosis'; comp.add('malk'); comp.add('ralk'); expTxt = 'HCO3 is high and PaCO2 is low, so both processes push the pH up.'; out.expected = { type: 'pco2', value: 40 + 0.7 * (hco3 - 24) }; }
    else if (highH) { primary = 'Metabolic alkalosis'; comp.add('malk'); malkComp(); }
    else if (lowC) { primary = 'Respiratory alkalosis'; comp.add('ralk'); ralkComp(); }
    else { primary = 'Alkalemia with a normal HCO3 and PaCO2'; expTxt = 'Neither HCO3 nor PaCO2 explains the alkalemia: recheck the values.'; }
  } else {
    if (lowH && lowC) {
      const ec = 24 - 0.4 * (40 - pco2);
      if (hag || Math.abs(hco3 - ec) > 3) { primary = 'Metabolic acidosis with respiratory alkalosis'; comp.add('maci'); comp.add('ralk'); expTxt = `The pH is normal but HCO3 and PaCO2 are both low. HCO3 ${hco3} is lower than a chronic respiratory alkalosis would give (about ${fmt(ec, 0)}), so a metabolic acidosis is present with a respiratory alkalosis (for example salicylate toxicity or sepsis).`; out.expected = { type: 'pco2', value: 1.5 * hco3 + 8 }; }
      else { primary = 'Chronic respiratory alkalosis, compensated'; comp.add('ralk_chronic'); expTxt = `HCO3 ${hco3} matches the chronic compensation for this PaCO2 (about ${fmt(ec, 0)}).`; out.expected = { type: 'hco3', value: ec }; }
    } else if (highH && highC) {
      const ec = 24 + 0.35 * (pco2 - 40);
      if (Math.abs(hco3 - ec) > 3) { primary = 'Metabolic alkalosis with respiratory acidosis'; comp.add('malk'); comp.add('raci'); expTxt = `The pH is normal but HCO3 and PaCO2 are both high. HCO3 ${hco3} is higher than chronic compensation would give (about ${fmt(ec, 0)}), so a metabolic alkalosis is also present (for example a COPD patient on diuretics).`; out.expected = { type: 'hco3', value: ec }; }
      else { primary = 'Chronic respiratory acidosis, compensated'; comp.add('rchron'); expTxt = `HCO3 ${hco3} matches the chronic compensation for this PaCO2 (about ${fmt(ec, 0)}).`; out.expected = { type: 'hco3', value: ec }; }
    } else if (lowH || highH || lowC || highC) {
      primary = 'Normal pH with one abnormal value'; expTxt = 'A single abnormal value with a normal pH suggests a small or recovering disturbance. Look at the anion gap before you call it normal.';
    } else { primary = 'No acid-base disturbance on these values'; expTxt = 'pH, PaCO2 and HCO3 are all in the normal range.'; }
  }
  steps.push(`<b>Primary process: ${primary}.</b> ${expTxt}`);
  out.primary = primary;

  // 4. anion gap and delta ratio
  if (out.ag !== null) {
    const gapLine = `Anion gap = ${v.na} - (${v.cl} + ${hco3}) = <b>${fmt(out.ag, 0)}</b>${has(v.alb) ? `; corrected for albumin ${v.alb}: <b>${fmt(out.agc, 0)}</b>` : ''}. ${hag ? 'This is <b>high</b> (normal is about 8 to 12): an added acid is present.' : 'This is in the normal range.'}`;
    steps.push(gapLine);
    if (hag) {
      comp.add('hagma');
      const dAG = out.agc - 12, dH = 24 - hco3;
      if (dH > 0) {
        out.delta = dAG / dH;
        const r = out.delta;
        let t;
        if (r < 0.4) { comp.add('nagma'); t = 'below 0.4: there is also a <b>normal gap (hyperchloremic) acidosis</b>.'; }
        else if (r < 0.8) { comp.add('nagma'); t = 'between 0.4 and 0.8: a <b>high gap and a normal gap acidosis together</b>.'; }
        else if (r <= 2) t = 'between 0.8 and 2: a <b>pure high gap metabolic acidosis</b>.';
        else { comp.add('malk'); t = 'above 2: HCO3 has fallen less than the gap has risen, so a <b>metabolic alkalosis</b> is also present (or HCO3 was high to begin with).'; }
        steps.push(`Delta ratio = (${fmt(out.agc, 0)} - 12) / (24 - ${hco3}) = <b>${fmt(r, 1)}</b>, ${t}`);
      } else { comp.add('malk'); steps.push(`The gap is high but HCO3 (${hco3}) is not below 24: a <b>hidden metabolic alkalosis</b> is hiding the acidosis (for example vomiting plus ketoacidosis).`); }
    } else if (comp.has('maci')) { comp.add('nagma'); steps.push('A low HCO3 with a normal anion gap is a <b>normal gap (hyperchloremic) metabolic acidosis</b>: think about GI bicarbonate loss or a renal tubular acidosis. A urine anion gap helps tell them apart.'); }
  } else if (comp.has('maci')) {
    steps.push('Add Na and Cl to calculate the anion gap: it splits metabolic acidosis into two very different differentials.');
  }

  // headline + causes
  out.headline = headline(comp, hag);
  out.causes = causes(comp, hag);
  return out;
}

function headline(comp, hag) {
  const parts = [];
  if (comp.has('hagma')) parts.push('High anion gap metabolic acidosis');
  else if (comp.has('nagma')) parts.push('Normal anion gap metabolic acidosis');
  else if (comp.has('maci')) parts.push('Metabolic acidosis');
  if (comp.has('malk')) parts.push('metabolic alkalosis');
  if (comp.has('racute')) parts.push('acute respiratory acidosis');
  if (comp.has('rchron')) parts.push('chronic respiratory acidosis');
  if (comp.has('raci') && !comp.has('racute') && !comp.has('rchron')) parts.push('respiratory acidosis');
  if (comp.has('ralk_acute')) parts.push('acute respiratory alkalosis');
  if (comp.has('ralk_chronic')) parts.push('chronic respiratory alkalosis');
  if (comp.has('ralk') && !comp.has('ralk_acute') && !comp.has('ralk_chronic')) parts.push('respiratory alkalosis');
  if (!parts.length) return 'No acid-base disturbance';
  const s = parts.join(' with ');
  return s[0].toUpperCase() + s.slice(1);
}

function causes(comp, hag) {
  const L = [];
  if (comp.has('hagma')) L.push(['High anion gap acidosis (MUDPILES)', 'Methanol, Uremia, DKA and other ketoacidosis (alcohol, starvation), Propylene glycol, Iron or Isoniazid, Lactic acidosis, Ethylene glycol, Salicylates.']);
  if (comp.has('nagma')) L.push(['Normal gap acidosis', 'Diarrhea, renal tubular acidosis (types 1, 2 and 4), acetazolamide, large-volume saline, early renal failure. A negative urine anion gap points to GI loss; a positive one points to the kidney.']);
  if (comp.has('malk')) L.push(['Metabolic alkalosis', 'Vomiting or NG suction, loop and thiazide diuretics, hyperaldosteronism, Cushing syndrome, alkali ingestion. Urine chloride under 20 means saline-responsive (vomiting, diuretics after they wear off).']);
  if (comp.has('racute') || comp.has('rchron') || comp.has('raci')) L.push(['Respiratory acidosis', 'Hypoventilation: COPD, opioid or sedative overdose, neuromuscular weakness (Guillain-Barre, myasthenia, ALS), obesity hypoventilation, airway obstruction, severe pneumonia or pulmonary edema.']);
  if (comp.has('ralk') || comp.has('ralk_acute') || comp.has('ralk_chronic')) L.push(['Respiratory alkalosis', 'Hyperventilation: anxiety or pain, hypoxemia (pneumonia, pulmonary embolism, high altitude), early sepsis, pregnancy, salicylate toxicity, CNS disease.']);
  return L;
}

/* ---------- cases ---------- */
const CASES = [
  { id: 'dka', label: 'DKA', v: { ph: 7.19, pco2: 19, hco3: 7, na: 136, cl: 98, alb: 4 } },
  { id: 'vomit', label: 'Vomiting', v: { ph: 7.50, pco2: 48, hco3: 37, na: 138, cl: 90, alb: 4 } },
  { id: 'opioid', label: 'Opioid overdose', v: { ph: 7.17, pco2: 75, hco3: 26, na: 140, cl: 104, alb: 4 } },
  { id: 'copd', label: 'COPD, chronic', v: { ph: 7.32, pco2: 70, hco3: 35, na: 140, cl: 98, alb: 4 } },
  { id: 'panic', label: 'Panic attack', v: { ph: 7.56, pco2: 24, hco3: 21, na: 140, cl: 108, alb: 4 } },
  { id: 'asa', label: 'Aspirin overdose', v: { ph: 7.41, pco2: 18, hco3: 11, na: 138, cl: 100, alb: 4 } },
  { id: 'diarrhea', label: 'Severe diarrhea', v: { ph: 7.28, pco2: 28, hco3: 13, na: 136, cl: 112, alb: 4 } },
  { id: 'hidden', label: 'Sepsis and vomiting', v: { ph: 7.40, pco2: 40, hco3: 24, na: 140, cl: 90, alb: 4 } },
  { id: 'arrest', label: 'Cardiac arrest', v: { ph: 6.95, pco2: 70, hco3: 15, na: 140, cl: 102, alb: 4 } },
];

const FIELDS = ['ph', 'pco2', 'hco3', 'na', 'cl', 'alb'];
const read = () => Object.fromEntries(FIELDS.map((f) => { const x = $(`#${f}`).value; return [f, x === '' ? NaN : +x]; }));

/* ---------- Davenport diagram ---------- */
function davenport(v, res) {
  const iso = (p) => { const pts = []; for (let ph = 6.9; ph <= 7.801; ph += 0.02) { const h = 0.03 * p * Math.pow(10, ph - 6.1); if (h >= 0 && h <= 50) pts.push([+ph.toFixed(2), h]); } return pts; };
  const series = [20, 40, 60, 80].map((p) => ({ d: iso(p), cls: 'lt-line lt-line--ghost lt-line--thin' }));
  const texts = [20, 40, 60, 80].map((p) => { const pts = iso(p); const l = pts[pts.length - 1]; return l ? { x: l[0] - 0.005, y: Math.min(l[1] + 1.5, 49), t: `${p}`, anchor: 'end' } : null; }).filter(Boolean);
  const dots = [];
  if (!res.empty) {
    if (res.expected) {
      const eh = res.expected.type === 'pco2' ? v.hco3 : res.expected.value;
      const ep = res.expected.type === 'pco2' ? res.expected.value : v.pco2;
      const eph = 6.1 + Math.log10(eh / (0.03 * ep));
      if (eph > 6.9 && eph < 7.8 && eh < 50) dots.push({ x: eph, y: eh, cls: 'lt-dot lt-dot--hollow', r: 6, label: 'expected', dx: 0, dy: 22, anchor: 'middle' });
    }
    if (v.ph > 6.9 && v.ph < 7.8 && v.hco3 < 50) dots.push({ x: v.ph, y: v.hco3, cls: 'lt-dot', r: 6.5, label: 'you', dx: 0, dy: -13, anchor: 'middle' });
  }
  $('#chart').innerHTML = chart({
    w: 640, h: 400, x: [6.9, 7.8], y: [0, 50], xt: [7.0, 7.2, 7.4, 7.6, 7.8], yt: [0, 10, 20, 30, 40, 50], xl: 'pH', yl: 'HCO3 (mEq/L)', label: 'Davenport diagram',
    bands: [{ x0: 7.35, x1: 7.45, y0: 22, y1: 26, cls: 'lt-band', label: 'normal' }], series, texts: texts.concat([{ x: 6.93, y: 3, t: 'lines: PaCO2 (mmHg)', cls: 'lt-note' }]), dots,
  });
  $('#chartCap').innerHTML = res.empty ? 'Curved lines are PaCO2 isobars. The green box is normal.' : 'Curved lines are PaCO2 isobars and the green box is normal. The <b>filled dot</b> is your gas. The <b>hollow dot</b> is where compensation alone would put it: a gap between them means a second process.';
}

/* ---------- render ---------- */
function render() {
  const v = read(), res = analyze(v);
  davenport(v, res);
  const tile = (k, val, warn) => `<div class="lt-tile${warn ? ' is-warn' : ''}"><div class="lt-tile__k">${k}</div><div class="lt-tile__v">${val}</div></div>`;
  const st = (x, [lo, hi]) => (Number.isFinite(x) ? (x < lo ? 'low' : x > hi ? 'high' : 'normal') : '');
  $('#tiles').innerHTML = [
    tile('pH', Number.isFinite(v.ph) ? `${fmt(v.ph, 2)}<small>${st(v.ph, NA.ph)}</small>` : '-', v.ph < 7.35 || v.ph > 7.45),
    tile('PaCO2', Number.isFinite(v.pco2) ? `${fmt(v.pco2, 0)}<small>${st(v.pco2, NA.pco2)}</small>` : '-', v.pco2 < 35 || v.pco2 > 45),
    tile('HCO3', Number.isFinite(v.hco3) ? `${fmt(v.hco3, 0)}<small>${st(v.hco3, NA.hco3)}</small>` : '-', v.hco3 < 22 || v.hco3 > 26),
    tile('Anion gap', res.ag !== null ? `${fmt(res.agc, 0)}<small>${res.agc > 12 ? 'high' : 'normal'}</small>` : '<small>add Na and Cl</small>', res.agc > 12),
    tile('Delta ratio', res.delta !== null ? fmt(res.delta, 1) : '<small>if gap is high</small>', false),
  ].join('');
  const panel = $('#panel');
  if (res.empty) { panel.innerHTML = `<p class="hl-p__kind hl-p__kind--normal">Start here</p><h2 class="hl-p__name">Pick a case or type a gas</h2><p class="hl-p__one">${res.headline} The interpreter shows its reasoning one step at a time, so you can copy the method onto the exam.</p>`; return; }
  panel.innerHTML = `
    <p class="hl-p__kind${res.fit ? '' : ''}">${res.fit ? 'Interpretation' : 'Check the values'}</p>
    <div class="lt-result"><strong>${res.headline}</strong>${res.fit ? '' : 'The pH and the other two values disagree, so treat this answer with caution.'}</div>
    <h3 class="hl-p__h">Step by step</h3>
    <ol class="lt-steps">${res.steps.map((s) => `<li>${s}</li>`).join('')}</ol>
    ${res.causes.length ? `<h3 class="hl-p__h">Think of</h3><dl class="hl-facts">${res.causes.map(([k, t]) => `<div class="hl-fact"><dt>${k}</dt><dd>${t}</dd></div>`).join('')}</dl>` : ''}
    <div class="hl-pearl"><strong>Method</strong>Check the numbers fit. Find the primary process from the pH. Test compensation. Calculate the anion gap even when the pH is normal. Use the delta ratio to find a second metabolic process.</div>`;
}

function load(v) { FIELDS.forEach((f) => { $(`#${f}`).value = Number.isFinite(v[f]) ? v[f] : ''; }); render(); }

/* ---------- quiz ---------- */
const POOL = [
  { id: 'hagma', label: 'High anion gap metabolic acidosis' }, { id: 'nagma', label: 'Normal anion gap metabolic acidosis' },
  { id: 'malk', label: 'Metabolic alkalosis' }, { id: 'racute', label: 'Acute respiratory acidosis' }, { id: 'rchron', label: 'Chronic respiratory acidosis' },
  { id: 'ralk', label: 'Acute respiratory alkalosis' }, { id: 'hagma_ralk', label: 'High anion gap acidosis with respiratory alkalosis' },
  { id: 'hagma_malk', label: 'High anion gap acidosis with metabolic alkalosis' }, { id: 'mixacid', label: 'Mixed metabolic and respiratory acidosis' },
];
const QZ = [
  { c: 'dka', ans: 'hagma', t: 'A 22-year-old with type 1 diabetes has abdominal pain and deep rapid breathing. pH 7.19, PaCO2 19, HCO3 7, Na 136, Cl 98.', near: ['nagma', 'hagma_ralk'], why: 'The gap is 31 and the PaCO2 is exactly what Winter predicts, so the breathing is compensating appropriately.' },
  { c: 'vomit', ans: 'malk', t: 'A 30-year-old has had four days of vomiting. pH 7.50, PaCO2 48, HCO3 37, Na 138, Cl 90.', near: ['racute', 'hagma_malk'], why: 'High pH and high HCO3 make this a metabolic alkalosis. The PaCO2 rose by about the expected amount, so there is no second process.' },
  { c: 'opioid', ans: 'racute', t: 'A man is found unresponsive with pinpoint pupils and a respiratory rate of 5. pH 7.17, PaCO2 75, HCO3 26, Na 140, Cl 104.', near: ['rchron', 'mixacid'], why: 'HCO3 has barely moved: acute hypoventilation, with no time for kidney compensation.' },
  { c: 'copd', ans: 'rchron', t: 'A man with severe COPD has stable chronic breathlessness. pH 7.32, PaCO2 70, HCO3 35.', near: ['racute', 'mixacid'], why: 'HCO3 rose about 3.5 for each 10 rise in PaCO2: the kidneys have had days to compensate.' },
  { c: 'panic', ans: 'ralk', t: 'A woman has tingling hands, chest tightness and fast breathing during a panic attack. pH 7.56, PaCO2 24, HCO3 21, Na 140, Cl 108.', near: ['malk', 'racute'], why: 'High pH with low PaCO2. HCO3 fell by about 2 per 10 drop in PaCO2: acute.' },
  { c: 'asa', ans: 'hagma_ralk', t: 'A teenager who took a large number of aspirin tablets has tinnitus and fast breathing. pH 7.41, PaCO2 18, HCO3 11, Na 138, Cl 100.', near: ['hagma', 'ralk'], why: 'The gap is 27, and PaCO2 is lower than Winter predicts (about 25): salicylates stimulate breathing directly as well as causing an acidosis.' },
  { c: 'diarrhea', ans: 'nagma', t: 'A man has had profuse watery diarrhea for three days. pH 7.28, PaCO2 28, HCO3 13, Na 136, Cl 112.', near: ['hagma', 'malk'], why: 'The gap is 11 (normal) because chloride rose as bicarbonate was lost.' },
  { c: 'hidden', ans: 'hagma_malk', t: 'A septic patient with vomiting has a normal-looking gas: pH 7.40, PaCO2 40, HCO3 24, Na 140, Cl 90. Which is hiding?', near: ['hagma', 'malk'], why: 'The gap is 26 yet HCO3 is 24: an acidosis and an alkalosis cancel out. Always calculate the gap.' },
  { c: 'arrest', ans: 'mixacid', t: 'A patient after a cardiac arrest has pH 6.95, PaCO2 70, HCO3 15.', near: ['racute', 'hagma'], why: 'HCO3 is low (lactic acidosis) and PaCO2 is high (no ventilation): two acidoses push the pH down together.' },
];

/* ---------- init ---------- */
const setChip = chips($('#presets'), CASES, (id) => load(CASES.find((c) => c.id === id).v));
FIELDS.forEach((f) => $(`#${f}`).addEventListener('input', () => { setChip(null); render(); }));
load(CASES[0].v); setChip('dka');
createQuiz({
  items: QZ.map((q) => ({ text: q.t, correct: q.ans, near: q.near, explain: q.why, go: q.c })),
  pool: POOL, ids: { text: 'qzText', opts: 'qzOpts', fb: 'qzFb', score: 'qzScore', next: 'qzNext' },
  onGo: (id) => { load(CASES.find((c) => c.id === id).v); setChip(id); $('#app').scrollIntoView({ behavior: 'smooth', block: 'start' }); },
});
icons();

/* dev: window.__ab lets tests run the logic directly */
if (new URLSearchParams(location.search).has('dev')) window.__ab = { analyze, CASES, QZ };
