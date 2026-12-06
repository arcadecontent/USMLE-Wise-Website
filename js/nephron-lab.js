/* ============================================================
   USMLE Wise: Nephron Lab (/nephron-lab)
   One data table: segments (what is reabsorbed there) and drugs
   (which segment, what they do to urine and blood).
   Effect values run from -2 (strong fall) to +2 (strong rise).
   ============================================================ */
import { $, $$, createQuiz, icons } from 'lab-kit';

const SEG = {
  glom: { name: 'Glomerulus and Bowman capsule', one: 'Blood is filtered here: about 180 liters of plasma-like fluid a day pass into the tubule, without cells or large proteins.', facts: { Filtered: 'Water, Na, K, glucose, amino acids, urea and small ions. GFR is about 120 mL/min.', Controlled: 'By afferent and efferent arteriole tone. Angiotensin II constricts the efferent arteriole, so ACE inhibitors and NSAIDs change GFR through this step.' }, pearl: 'No diuretic acts on the glomerulus. They all act on the tubule, after filtration.' },
  pct: { name: 'Proximal convoluted tubule', one: 'The workhorse. It takes back most of what was filtered, in an isosmotic way: water follows solute, so the fluid leaving is still about 300 mOsm.', facts: { Reabsorbed: 'About 65% of Na and water, nearly all glucose and amino acids, 80 to 90% of bicarbonate (carbonic anhydrase), most phosphate (PTH reduces this), K and Cl.', Secreted: 'Organic acids and bases, including many drugs (penicillin, uric acid).', Disease: 'Fanconi syndrome: glucosuria, aminoaciduria, phosphaturia and bicarbonate loss (type 2 renal tubular acidosis).' }, pearl: 'Nothing in the filtrate is concentrated or diluted here. Glucose has a transport maximum, which is why high blood glucose spills into urine.' },
  dtl: { name: 'Descending limb of the loop of Henle', one: 'Permeable to water (aquaporin-1) but not to salt. Water leaves into the salty medulla, so the fluid inside becomes more concentrated.', facts: { Reabsorbed: 'Water only, passively.', Result: 'The tubular fluid reaches the tip of the loop at about 1200 mOsm.' }, pearl: 'Concentrated here, diluted in the ascending limb. That mismatch is the countercurrent multiplier.' },
  atl: { name: 'Thin ascending limb', one: 'The opposite of the descending limb: impermeable to water, but NaCl leaves passively down its gradient.', facts: { Reabsorbed: 'NaCl, passively. No water.', Result: 'The fluid starts to become dilute.' }, pearl: 'No transporter is blocked by a drug here, so no diuretic acts on this segment.' },
  tal: { name: 'Thick ascending limb', one: 'The diluting segment. It pumps NaCl out with no water following, which builds the medullary gradient.', facts: { Reabsorbed: 'About 25% of filtered Na through the Na-K-2Cl cotransporter (NKCC2). Ca and Mg follow through the paracellular route, driven by a lumen-positive potential.', Impermeable: 'To water. Urine leaves more dilute than plasma.', Disease: 'Bartter syndrome (NKCC2 or ROMK defect) looks like a lifelong loop diuretic: low K, alkalosis, high urinary Ca.' }, pearl: 'The most powerful diuretics act here, because this segment reabsorbs a large fraction of the sodium that is left.' },
  dct: { name: 'Distal convoluted tubule', one: 'The fine-tuning segment. It reabsorbs a little more sodium and, under PTH, calcium. It is impermeable to water.', facts: { Reabsorbed: 'About 5% of Na through the Na-Cl cotransporter (NCC). Ca is reabsorbed through TRPV5 (PTH increases this).', Disease: 'Gitelman syndrome (NCC defect) looks like a lifelong thiazide: low K, low Mg, alkalosis and low urinary Ca.' }, pearl: 'A diuretic that blocks NCC loses sodium but keeps calcium. That is why thiazides can raise serum Ca and lower urine Ca.' },
  cd: { name: 'Collecting duct', one: 'The final control point. Principal cells set Na, K and water. Intercalated cells set acid-base.', facts: { 'Principal cells': 'Na enters through ENaC and K leaves through ROMK, both stimulated by aldosterone. ADH inserts aquaporin-2 so water can leave.', 'Intercalated cells': 'Alpha cells secrete H+ (H+-ATPase and H+/K+-ATPase). Beta cells secrete bicarbonate.', Disease: 'Liddle syndrome (too much ENaC): hypertension, low K, alkalosis, low aldosterone. Diabetes insipidus: no ADH effect, dilute urine.' }, pearl: 'Aldosterone antagonists and ENaC blockers raise potassium because K secretion here depends on Na entry and aldosterone.' },
};

const EFFECT_ROWS = ['Urine volume', 'Urine Na', 'Urine K', 'Urine Ca', 'Urine HCO3', 'Urine glucose', 'Blood Na', 'Blood K', 'Blood Ca', 'Blood pH', 'Blood glucose', 'Blood osmolality'];
const DRUG = [
  { id: 'acetazolamide', name: 'Acetazolamide', cls: 'Carbonic anhydrase inhibitor', seg: ['pct'], ex: 'Acetazolamide, methazolamide',
    mech: 'Blocks carbonic anhydrase in the proximal tubule, so bicarbonate is not reabsorbed. Bicarbonate, Na and water are lost in the urine.',
    fx: { 'Urine volume': 1, 'Urine Na': 1, 'Urine K': 1, 'Urine HCO3': 2, 'Blood K': -1, 'Blood pH': -1 },
    uses: ['Glaucoma (less aqueous humor)', 'Acute mountain sickness', 'Idiopathic intracranial hypertension', 'Metabolic alkalosis'],
    aes: ['Hyperchloremic (normal anion gap) metabolic acidosis', 'Hypokalemia', 'Paresthesias', 'Calcium phosphate stones (alkaline urine)', 'Sulfa allergy'],
    pearl: 'The effect fades after a few days, because the body runs out of bicarbonate to lose. The acidosis it causes has a normal anion gap.', short: 'Acetazolamide' },
  { id: 'mannitol', name: 'Mannitol', cls: 'Osmotic diuretic', seg: ['pct', 'dtl'], ex: 'Mannitol',
    mech: 'Filtered but not reabsorbed, so it holds water in the tubule (proximal tubule and descending limb). In blood it also pulls water out of brain cells.',
    fx: { 'Urine volume': 2, 'Urine Na': 1, 'Blood Na': -1, 'Blood osmolality': 1 },
    uses: ['Raised intracranial pressure', 'Acute angle-closure glaucoma', 'Forced diuresis in some toxic ingestions'],
    aes: ['Volume expansion at first: pulmonary edema in heart failure', 'Dehydration and hypernatremia with prolonged use', 'Headache, nausea'],
    pearl: 'Never give it in anuria or pulmonary edema. It increases the blood volume before it causes diuresis.', short: 'Mannitol' },
  { id: 'sglt2', name: 'SGLT2 inhibitors', cls: 'Glucose-sodium cotransporter blocker', seg: ['pct'], ex: 'Empagliflozin, dapagliflozin, canagliflozin',
    mech: 'Block the SGLT2 transporter in the early proximal tubule, so most of the filtered glucose is not reabsorbed. Glucose and Na leave in the urine.',
    fx: { 'Urine volume': 1, 'Urine Na': 1, 'Urine glucose': 2, 'Blood glucose': -1 },
    uses: ['Type 2 diabetes', 'Heart failure', 'Chronic kidney disease (slows its progression)'],
    aes: ['Genital yeast infections and urinary tract infections', 'Euglycemic diabetic ketoacidosis', 'Volume depletion and orthostasis', 'Fournier gangrene (rare)'],
    pearl: 'Glucose in the urine pulls water with it, but the benefit in heart and kidney disease goes beyond glucose control.', short: 'SGLT2 inhibitor' },
  { id: 'loop', name: 'Loop diuretics', cls: 'Na-K-2Cl blocker', seg: ['tal'], ex: 'Furosemide, bumetanide, torsemide, ethacrynic acid',
    mech: 'Block NKCC2 in the thick ascending limb. Ca and Mg reabsorption fall because the lumen-positive potential is lost, and the medullary gradient collapses, so the urine cannot be concentrated.',
    fx: { 'Urine volume': 2, 'Urine Na': 2, 'Urine K': 1, 'Urine Ca': 2, 'Blood K': -2, 'Blood Ca': -1, 'Blood pH': 1 },
    uses: ['Edema (heart failure, cirrhosis, nephrotic syndrome)', 'Acute pulmonary edema', 'Hypertension with kidney disease', 'Hypercalcemia (with saline)', 'Hyperkalemia'],
    aes: ['Ototoxicity (higher risk with aminoglycosides)', 'Hypokalemia, hypomagnesemia, hypocalcemia', 'Metabolic alkalosis (contraction)', 'Hyperuricemia and gout', 'Dehydration', 'Sulfa allergy (not ethacrynic acid)'],
    pearl: 'Loops lose calcium. Furosemide is a sulfonamide, ethacrynic acid is not, so ethacrynic acid is the option in a sulfa-allergic patient.', short: 'Loop diuretic' },
  { id: 'thiazide', name: 'Thiazide diuretics', cls: 'Na-Cl blocker', seg: ['dct'], ex: 'Hydrochlorothiazide, chlorthalidone, indapamide, metolazone',
    mech: 'Block the Na-Cl cotransporter (NCC) in the distal tubule. Calcium reabsorption rises, so urinary calcium falls.',
    fx: { 'Urine volume': 1, 'Urine Na': 1, 'Urine K': 1, 'Urine Ca': -1, 'Blood Na': -1, 'Blood K': -1, 'Blood Ca': 1, 'Blood pH': 1, 'Blood glucose': 1 },
    uses: ['Hypertension', 'Mild heart failure', 'Idiopathic hypercalciuria (calcium stones)', 'Nephrogenic diabetes insipidus', 'Osteoporosis (preserve calcium)'],
    aes: ['Hypokalemia, hyponatremia, metabolic alkalosis', 'Hypercalcemia', 'Hyperglycemia, hyperlipidemia, hyperuricemia (gout)', 'Sulfa allergy'],
    pearl: 'Hyper-GLUC: hyperGlycemia, hyperLipidemia, hyperUricemia and hyperCalcemia. Thiazides keep calcium, loops lose it.', short: 'Thiazide diuretic' },
  { id: 'spiro', name: 'Aldosterone antagonists', cls: 'Potassium-sparing', seg: ['cd'], ex: 'Spironolactone, eplerenone',
    mech: 'Block the mineralocorticoid receptor in principal cells, so fewer Na and K channels are made. Less Na is reabsorbed and less K is secreted.',
    fx: { 'Urine volume': 1, 'Urine Na': 1, 'Urine K': -2, 'Blood K': 2, 'Blood pH': -1 },
    uses: ['Heart failure with reduced EF (lowers mortality)', 'Primary hyperaldosteronism', 'Ascites in cirrhosis', 'Resistant hypertension', 'Hirsutism and acne (spironolactone)'],
    aes: ['Hyperkalemia, especially with ACE inhibitors or kidney disease', 'Metabolic acidosis', 'Gynecomastia, impotence and menstrual changes (spironolactone, antiandrogen effect)'],
    pearl: 'Eplerenone is more selective for the mineralocorticoid receptor, so it causes less gynecomastia.', short: 'Aldosterone antagonist (spironolactone)' },
  { id: 'amiloride', name: 'ENaC blockers', cls: 'Potassium-sparing', seg: ['cd'], ex: 'Amiloride, triamterene',
    mech: 'Block the luminal sodium channel (ENaC) in principal cells. Without Na entering, the lumen is less negative, so K and H+ secretion fall.',
    fx: { 'Urine volume': 1, 'Urine Na': 1, 'Urine K': -2, 'Blood K': 2, 'Blood pH': -1 },
    uses: ['Added to a loop or thiazide to prevent low potassium', 'Liddle syndrome', 'Lithium-induced nephrogenic diabetes insipidus (amiloride)'],
    aes: ['Hyperkalemia', 'Metabolic acidosis', 'Triamterene: kidney stones'],
    pearl: 'Amiloride blocks the channel through which lithium enters principal cells, so it helps lithium-induced diabetes insipidus.', short: 'ENaC blocker (amiloride)' },
];
const byDrug = Object.fromEntries(DRUG.map((d) => [d.id, d]));
const NA_TILES = [['pct', 'Proximal tubule', 65], ['tal', 'Thick ascending limb', 25], ['dct', 'Distal tubule', 5], ['cd', 'Collecting duct', 4]];
const SEG_ORDER = ['glom', 'pct', 'dtl', 'atl', 'tal', 'dct', 'cd'];

/* ---------- the SVG ---------- */
const PATH = {
  pct: 'M 104 100 C 140 112 150 132 120 150 C 95 166 120 188 150 184 C 185 180 205 195 250 205',
  dtl: 'M 250 205 L 250 430',
  hair: 'M 250 430 C 250 478 300 478 300 430',
  atl: 'M 300 430 L 300 305',
  tal: 'M 300 305 L 300 205',
  dct: 'M 300 205 C 300 165 335 150 345 165 C 355 182 372 170 395 150',
  cd: 'M 395 150 L 395 485',
};
function nephronSVG(sel) {
  const t = (id) => (sel.targets.includes(id) ? ' is-target' : '') + (sel.seg === id ? ' is-sel' : '');
  const seg = (id, w, extra = '') => `<path class="ne-seg${t(id)}" data-seg="${id}" d="${PATH[id]}" style="stroke-width:${w}px" ${extra}/>`;
  const flow = (id) => `<path class="ne-flow" d="${PATH[id]}"/>`;
  const lab = (x, y, txt, anchor = 'start') => `<text class="ne-lab" x="${x}" y="${y}" text-anchor="${anchor}">${txt}</text>`;
  return `<svg viewBox="0 0 520 520" class="ne-svg" role="img" aria-label="Diagram of one nephron">
    <rect class="ne-cortex" x="0" y="0" width="520" height="262"/><rect class="ne-medulla" x="0" y="262" width="520" height="258"/>
    <text class="ne-zone" x="8" y="16">CORTEX</text><text class="ne-zone" x="8" y="278">MEDULLA</text>
    <g><circle class="ne-capsule${t('glom')}" data-seg="glom" cx="80" cy="70" r="34"/><circle class="ne-tuft${t('glom')}" data-seg="glom" cx="80" cy="70" r="17"/></g>
    ${seg('pct', 15)}${seg('dtl', 9)}${seg('hair', 9, 'data-seg="dtl"')}${seg('atl', 9)}${seg('tal', 16)}${seg('dct', 12)}${seg('cd', 17)}
    ${['pct', 'dtl', 'hair', 'atl', 'tal', 'dct', 'cd'].map(flow).join('')}
    ${lab(122, 62, 'Glomerulus')}${lab(14, 190, 'Proximal')}${lab(14, 206, 'tubule')}
    ${lab(236, 330, 'Descending', 'end')}${lab(236, 346, 'limb', 'end')}
    ${lab(312, 372, 'Thin')}${lab(312, 388, 'ascending')}${lab(312, 244, 'Thick')}${lab(312, 260, 'ascending')}${lab(312, 276, 'limb')}
    ${lab(300, 128, 'Distal tubule')}${lab(412, 330, 'Collecting')}${lab(412, 346, 'duct')}
    <text class="ne-zone" x="262" y="506">1200 mOsm</text>
    <defs><marker id="neArrow" viewBox="0 0 8 8" refX="6" refY="4" markerWidth="6" markerHeight="6" orient="auto"><path d="M0 0 L8 4 L0 8 z" fill="currentColor"/></marker></defs>
  </svg>`;
}

/* ---------- state + render ---------- */
const state = { mode: 'drug', id: 'loop' };
const kindTargets = () => (state.mode === 'drug' ? byDrug[state.id].seg : [state.id === 'hair' ? 'dtl' : state.id]);

function renderLists() {
  $('#drugList').innerHTML = DRUG.map((d) => `<button class="hl-mi" data-drug="${d.id}" aria-pressed="false"><span class="hl-mi__dot" aria-hidden="true"></span><span class="hl-mi__name">${d.name}</span><span class="hl-mi__art">${d.cls}</span></button>`).join('');
  $('#segList').innerHTML = SEG_ORDER.map((id) => `<button class="hl-mi" data-segbtn="${id}" aria-pressed="false"><span class="hl-mi__dot" aria-hidden="true"></span><span class="hl-mi__name">${SEG[id].name}</span></button>`).join('');
  $('#cmpBody').innerHTML = DRUG.map((d) => {
    const arrow = (v) => (v > 0 ? (v > 1 ? 'up up' : 'up') : v < 0 ? (v < -1 ? 'down down' : 'down') : 'no change');
    const ph = d.fx['Blood pH'] || 0;
    return `<tr><th scope="row">${d.short}</th><td>${d.seg.map((s) => SEG[s].name.replace(' of the loop of Henle', '')).join(', ')}</td><td>${arrow(d.fx['Blood K'] || 0)}</td><td>${arrow(d.fx['Blood Ca'] || 0)}</td><td>${ph > 0 ? 'alkalosis' : ph < 0 ? 'acidosis' : 'none'}</td></tr>`;
  }).join('');
  $('#naTiles').innerHTML = NA_TILES.map(([id, n, v]) => `<div class="lt-tile" data-na="${id}"><div class="lt-tile__k">${n}</div><div class="lt-tile__v">${v}<small>%</small></div></div>`).join('');
}

function bars(d) {
  return `<div class="lt-bars">${EFFECT_ROWS.filter((r) => r in d.fx).map((r) => {
    const v = d.fx[r], w = Math.abs(v) * 25;
    return `<div class="lt-bar"><span>${r}</span><div class="lt-bar__track"><div class="lt-bar__fill ${v > 0 ? 'up' : 'down'}" style="width:${w}%;left:${v > 0 ? 50 : 50 - w}%"></div></div><span class="lt-bar__v">${v > 0 ? '+'.repeat(Math.abs(v)) : '-'.repeat(Math.abs(v))}</span></div>`;
  }).join('')}</div><p class="lt-cap" style="margin:-8px 0 20px">Red bars are increases and blue bars are decreases, compared with no drug. Urine rows are what is lost; blood rows are what the patient shows.</p>`;
}

function render() {
  const targets = kindTargets();
  $('#nephron').innerHTML = nephronSVG({ targets: state.mode === 'drug' ? targets : [], seg: state.mode === 'seg' ? (state.id === 'hair' ? 'dtl' : state.id) : null });
  $$('[data-drug]').forEach((b) => { const on = state.mode === 'drug' && b.dataset.drug === state.id; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  $$('[data-segbtn]').forEach((b) => { const on = state.mode === 'seg' && b.dataset.segbtn === state.id; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  const activeNa = targets;
  $$('[data-na]').forEach((t) => t.classList.toggle('is-warn', activeNa.includes(t.dataset.na)));
  const p = $('#panel');
  if (state.mode === 'drug') {
    const d = byDrug[state.id];
    $('#nephronCap').innerHTML = `<b>${d.name}</b> act${d.name.endsWith('s') ? '' : 's'} on the <b>${d.seg.map((s) => SEG[s].name.toLowerCase()).join(' and the ')}</b> (shown in red).`;
    p.innerHTML = `
      <p class="hl-p__kind">${d.cls}</p><h2 class="hl-p__name">${d.name}</h2>
      <p class="hl-p__one">${d.mech}</p>
      <dl class="hl-facts"><div class="hl-fact"><dt>Examples</dt><dd>${d.ex}</dd></div><div class="hl-fact"><dt>Acts on</dt><dd>${d.seg.map((s) => `<button class="hl-link" data-segbtn="${s}">${SEG[s].name}</button>`).join(', ')}</dd></div></dl>
      <h3 class="hl-p__h">What it does to electrolytes</h3>${bars(d)}
      <h3 class="hl-p__h">Used for</h3><ul class="hl-p__list">${d.uses.map((x) => `<li>${x}</li>`).join('')}</ul>
      <h3 class="hl-p__h">Adverse effects</h3><ul class="hl-p__list">${d.aes.map((x) => `<li>${x}</li>`).join('')}</ul>
      <div class="hl-pearl"><strong>High yield</strong>${d.pearl}</div>`;
  } else {
    const id = state.id, s = SEG[id];
    const drugs = DRUG.filter((d) => d.seg.includes(id));
    $('#nephronCap').innerHTML = `<b>${s.name}</b> is highlighted. Click another part of the diagram or pick a drug.`;
    p.innerHTML = `
      <p class="hl-p__kind hl-p__kind--normal">Nephron segment</p><h2 class="hl-p__name">${s.name}</h2><p class="hl-p__one">${s.one}</p>
      <dl class="hl-facts">${Object.entries(s.facts).map(([k, v]) => `<div class="hl-fact"><dt>${k}</dt><dd>${v}</dd></div>`).join('')}</dl>
      <h3 class="hl-p__h">Drugs that act here</h3>
      ${drugs.length ? `<ul class="hl-p__list">${drugs.map((d) => `<li><button class="hl-link" data-drug="${d.id}">${d.name}</button>: ${d.ex}</li>`).join('')}</ul>` : '<p class="hl-p__one">None of the common diuretics acts on this segment.</p>'}
      <div class="hl-pearl"><strong>High yield</strong>${s.pearl}</div>`;
  }
  p.scrollTop = 0;
}

document.addEventListener('click', (e) => {
  const seg = e.target.closest('[data-seg]'), d = e.target.closest('button[data-drug]'), sb = e.target.closest('button[data-segbtn]');
  if (d) { state.mode = 'drug'; state.id = d.dataset.drug; render(); }
  else if (sb) { state.mode = 'seg'; state.id = sb.dataset.segbtn; render(); }
  else if (seg) { state.mode = 'seg'; state.id = seg.dataset.seg; render(); }
});

/* ---------- quiz ---------- */
const QZ = [
  { t: 'A man with recurrent calcium oxalate kidney stones and high urinary calcium is started on a diuretic that lowers urinary calcium. Which one?', a: 'thiazide', near: ['loop', 'spiro'], why: 'Thiazides block NCC, so calcium is reabsorbed and urinary calcium falls. Loops raise urinary calcium.' },
  { t: 'A patient who recently began a diuretic with an aminoglycoside develops tinnitus and hearing loss. Which diuretic?', a: 'loop', near: ['thiazide', 'mannitol'], why: 'Loop diuretics are ototoxic, and aminoglycosides add to the risk.' },
  { t: 'A hiker climbing quickly to 4,500 m has a pounding headache and nausea. A drug is given that causes a bicarbonate-rich urine and a normal anion gap metabolic acidosis. Which drug?', a: 'acetazolamide', near: ['loop', 'amiloride'], why: 'Acetazolamide blocks carbonic anhydrase, so bicarbonate is lost. The mild acidosis stimulates breathing and helps acclimatization.' },
  { t: 'A 60-year-old man with heart failure and reduced ejection fraction is given a drug that lowers mortality. Months later he has gynecomastia. Which drug?', a: 'spiro', near: ['amiloride', 'loop'], why: 'Spironolactone blocks the mineralocorticoid receptor and also the androgen receptor, which causes gynecomastia. Eplerenone is more selective.' },
  { t: 'A patient with traumatic brain injury and raised intracranial pressure needs an osmotic agent that is filtered but not reabsorbed. Which drug?', a: 'mannitol', near: ['acetazolamide', 'loop'], why: 'Mannitol pulls water out of brain cells and holds water in the tubule. It must not be given in pulmonary edema.' },
  { t: 'A woman with type 2 diabetes starts a new drug and has a recurrent genital yeast infection. She loses weight and has glucose in her urine despite a good fasting glucose. Which drug?', a: 'sglt2', near: ['mannitol', 'acetazolamide'], why: 'SGLT2 inhibitors cause glucosuria, which feeds yeast. They also help in heart failure and kidney disease.' },
  { t: 'A man on a daily diuretic for hypertension has a potassium of 3.1, sodium of 130, calcium of 11.2 and a glucose of 150. Which drug?', a: 'thiazide', near: ['loop', 'spiro'], why: 'Thiazides cause hypokalemia, hyponatremia, hypercalcemia and hyperglycemia.' },
  { t: 'A patient with cirrhosis and ascites is started on a drug to block aldosterone. Which is it?', a: 'spiro', near: ['amiloride', 'thiazide'], why: 'Spironolactone is the first-line diuretic for cirrhotic ascites, where aldosterone is high.' },
  { t: 'A patient with acute pulmonary edema has rapid relief after an IV drug that also lowers serum potassium and calcium. Which drug?', a: 'loop', near: ['thiazide', 'spiro'], why: 'Loop diuretics are the fastest and strongest diuretics. They cause hypokalemia and hypocalcemia.' },
  { t: 'A patient on lithium for bipolar disorder passes huge volumes of dilute urine. A drug that blocks lithium entry into principal cells is added. Which drug?', a: 'amiloride', near: ['thiazide', 'spiro'], why: 'Lithium enters principal cells through ENaC. Amiloride blocks the channel and helps lithium-induced nephrogenic diabetes insipidus.' },
];
const goDrug = (id) => { state.mode = 'drug'; state.id = id; render(); $('#app').scrollIntoView({ behavior: 'smooth', block: 'start' }); };

renderLists(); render();
createQuiz({ items: QZ.map((q) => ({ text: q.t, correct: q.a, near: q.near, explain: q.why, go: q.a })), pool: DRUG.map((d) => ({ id: d.id, label: d.short })), ids: { text: 'qzText', opts: 'qzOpts', fb: 'qzFb', score: 'qzScore', next: 'qzNext' }, onGo: goDrug });
icons();
