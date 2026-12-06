/* ============================================================
   USMLE Wise: Lung Lab (/lung-lab)
   Data: each condition lists what is found in each of six lung zones
   (breath sound, percussion, fremitus, vocal resonance), where the
   trachea sits and what the chest X-ray shows. The same zone data
   drives the synthesized sound, the sound trace and the findings table.
   ============================================================ */
import { $, $$, createQuiz, icons, reduceMotion } from 'lab-kit';

const ZONES = ['RU', 'RM', 'RL', 'LU', 'LM', 'LL'];
const ZNAME = { RU: 'Right upper', RM: 'Right middle', RL: 'Right lower', LU: 'Left upper', LM: 'Left lingula', LL: 'Left lower' };
const ZXY = { RU: [150, 118], RM: [142, 212], RL: [140, 312], LU: [290, 118], LM: [296, 212], LL: [292, 312] };

const NORMAL = { b: 'Vesicular: soft, heard mainly in inspiration', p: 'Resonant', f: 'Normal', v: 'Normal', snd: { base: 'ves', gain: 1 }, perc: 'res' };
const z = (o) => Object.assign({}, NORMAL, o);

const CONDS = [
  { id: 'normal', name: 'Normal lungs', where: 'Healthy chest', one: 'Air moves freely in both lungs. The sound is soft and vesicular, the percussion note is resonant and the trachea is central.',
    trachea: 'Midline.', cxr: 'Clear lung fields, sharp costophrenic angles, normal heart size.', other: 'About 8 or 9 posterior ribs are visible above the diaphragm.', zones: {},
    pts: ['Vesicular sounds are quiet because the small airways and alveoli filter the sound. Inspiration is longer than expiration.', 'Bronchial sounds over the trachea are loud and have a gap between inspiration and expiration. They are normal only over the large airways.'], pearl: 'Know the normal so the abnormal stands out: soft, resonant, symmetrical.' },
  { id: 'pneumonia', name: 'Lobar pneumonia', where: 'Right lower lobe', one: 'Fluid and pus fill the alveoli, so the lung becomes solid (consolidated). Solid lung carries sound better than air-filled lung.',
    trachea: 'Midline. There is no volume loss.', cxr: 'A lobar airspace opacity with air bronchograms (dark branching airways inside a white lobe). The heart border or diaphragm may be lost, depending on the lobe.', other: 'Fever, productive cough, pleuritic chest pain. Streptococcus pneumoniae is the commonest cause.',
    zones: { RL: z({ b: 'Bronchial breath sounds with late inspiratory crackles', p: 'Dull', f: 'Increased', v: 'Increased: bronchophony, whispered pectoriloquy and egophony (E to A)', snd: { base: 'bro', gain: 1.1, crack: { k: 'coarse', when: 'late', n: 7 } }, perc: 'dull' }) },
    pts: ['Consolidation transmits sound well: bronchial breathing, increased tactile fremitus, increased vocal resonance and dullness.', 'Egophony: the patient says "E" and you hear "A".', 'A lobe that is white but also small, with the trachea pulled toward it, is atelectasis, not pneumonia.'], pearl: 'Everything is increased over consolidation except the percussion note, which is dull.' },
  { id: 'effusion', name: 'Pleural effusion', where: 'Left, large', one: 'Fluid collects in the pleural space and holds the lung away from the chest wall. Fluid blocks the sound before it reaches your stethoscope.',
    trachea: 'Pushed away from a large effusion.', cxr: 'Blunting of the costophrenic angle, a homogeneous opacity at the base with a curved upper edge (meniscus). It takes about 200 mL to show on a standing PA film.', other: 'Causes include heart failure (transudate), pneumonia, cancer and pulmonary embolism (exudate).',
    zones: { LL: z({ b: 'Decreased or absent', p: 'Stony dull', f: 'Decreased or absent', v: 'Decreased (egophony may be heard at the upper edge)', snd: { base: 'dim', gain: 0.12 }, perc: 'stony' }), LM: z({ b: 'Decreased', p: 'Dull', f: 'Decreased', v: 'Decreased', snd: { base: 'dim', gain: 0.3 }, perc: 'dull' }) },
    pts: ['Light criteria separate an exudate from a transudate (pleural protein or LDH over about half or two-thirds of the serum value, or a high pleural LDH).', 'A lateral decubitus film shows free fluid layering out. Ultrasound guides the needle for thoracentesis.', 'Fluid compresses lung at its upper edge, so you may hear bronchial breathing and egophony just above the dullness.'], pearl: 'Stony dull percussion with absent fremitus is fluid. The trachea moves away from fluid and toward collapse.' },
  { id: 'ptx', name: 'Pneumothorax', where: 'Right, simple', one: 'Air in the pleural space lets the lung collapse inward. Air transmits no sound to the chest wall and gives a hollow, drum-like note.',
    trachea: 'Midline in a simple pneumothorax (it may shift slightly away if large).', cxr: 'A thin white visceral pleural line with no lung markings beyond it. The collapsed lung sits against the hilum.', other: 'Sudden pleuritic chest pain and dyspnea. Primary spontaneous: tall, thin young men who smoke (apical blebs). Secondary: COPD, trauma, Marfan syndrome.',
    zones: { RU: z({ b: 'Decreased or absent', p: 'Hyperresonant', f: 'Decreased or absent', v: 'Decreased', snd: { base: 'abs', gain: 0.02 }, perc: 'hyper' }), RM: z({ b: 'Decreased or absent', p: 'Hyperresonant', f: 'Decreased or absent', v: 'Decreased', snd: { base: 'abs', gain: 0.02 }, perc: 'hyper' }), RL: z({ b: 'Decreased or absent', p: 'Hyperresonant', f: 'Decreased or absent', v: 'Decreased', snd: { base: 'abs', gain: 0.02 }, perc: 'hyper' }) },
    pts: ['Hyperresonance with absent breath sounds and decreased fremitus is air.', 'A small stable pneumothorax may be watched or given oxygen. A large or symptomatic one needs a chest tube.', 'Do not mistake a bulla in emphysema for a pneumothorax before a chest tube is placed.'], pearl: 'Compare with effusion: both have absent breath sounds and fremitus, but air is hyperresonant and fluid is stony dull.' },
  { id: 'tension', name: 'Tension pneumothorax', where: 'Right, emergency', one: 'A one-way valve traps air in the pleural space. Pressure builds and pushes the mediastinum across, kinking the great veins and stopping venous return.',
    trachea: 'Deviated away from the side of the tension pneumothorax.', cxr: 'Do not wait for one. If taken: a large lung collapse, a depressed flat hemidiaphragm, widened rib spaces and the heart and trachea pushed to the opposite side.', other: 'Hypotension, tachycardia, distended neck veins, severe dyspnea and hypoxia. Often after trauma or ventilation.',
    zones: { RU: z({ b: 'Absent', p: 'Hyperresonant', f: 'Absent', v: 'Absent', snd: { base: 'abs', gain: 0.01 }, perc: 'hyper' }), RM: z({ b: 'Absent', p: 'Hyperresonant', f: 'Absent', v: 'Absent', snd: { base: 'abs', gain: 0.01 }, perc: 'hyper' }), RL: z({ b: 'Absent', p: 'Hyperresonant', f: 'Absent', v: 'Absent', snd: { base: 'abs', gain: 0.01 }, perc: 'hyper' }) },
    pts: ['It is a clinical diagnosis. Treat at once with needle decompression (second intercostal space at the midclavicular line, or fourth or fifth space in the anterior axillary line), then a chest tube.', 'The raised pressure compresses the vena cava: hypotension with distended neck veins (obstructive shock).', 'Do not delay treatment to get an X-ray.'], pearl: 'Same chest findings as a simple pneumothorax, plus shock and a deviated trachea. The trachea points away.' },
  { id: 'atelectasis', name: 'Atelectasis', where: 'Left lower lobe', one: 'Part of the lung collapses, usually behind a blocked airway or after poor breathing. The airless lobe shrinks and pulls the structures toward it.',
    trachea: 'Shifted toward the collapse.', cxr: 'A triangular dense opacity (the sail sign behind the heart for a left lower lobe), volume loss, a raised hemidiaphragm, crowded ribs and a mediastinal shift toward the lesion.', other: 'Common on days 1 and 2 after surgery (poor deep breathing, mucus plugs). A tumor or foreign body can block a bronchus.',
    zones: { LL: z({ b: 'Decreased', p: 'Dull', f: 'Decreased', v: 'Decreased', snd: { base: 'dim', gain: 0.2 }, perc: 'dull' }) },
    pts: ['If the airway is blocked, sound cannot get through: breath sounds and fremitus fall. If the airway is open, they may sound bronchial.', 'Postoperative fever on day 1 or 2 is atelectasis. Day 3 to 5 is more likely pneumonia, and day 5 to 7 a wound or urinary infection.', 'Treat with deep breathing, incentive spirometry and mobilization. In an older smoker with unexplained collapse, think of an obstructing tumor.'], pearl: 'A white lobe that has shrunk and pulled the trachea toward it is collapse. A white lobe that stays full size is pneumonia.' },
  { id: 'copd', name: 'COPD (emphysema)', where: 'Both lungs', one: 'Destroyed alveolar walls and floppy airways trap air. The chest is over-inflated and the sound is muffled and breathing out takes a long time.',
    trachea: 'Midline.', cxr: 'Hyperinflation: flat diaphragms, more than ten posterior ribs visible, a big retrosternal air space, dark lungs and a long narrow ("tubular") heart. Bullae may be present.', other: 'Barrel chest, pursed-lip breathing, accessory muscle use. Smoking, or alpha-1 antitrypsin deficiency in a young nonsmoker with basal emphysema.',
    zones: ZONES.reduce((o, k) => (o[k] = z({ b: 'Diffusely decreased, prolonged expiration, wheeze', p: 'Hyperresonant', f: 'Decreased', v: 'Decreased', snd: { base: 'dim', gain: 0.5, long: true, wheeze: 'exp-soft' }, perc: 'hyper' }), o), {}),
    pts: ['FEV1 to FVC ratio under 0.7 after a bronchodilator confirms obstruction. DLCO is low in emphysema because alveolar surface is lost.', 'Chronic oxygen improves survival if the resting PaO2 is 55 mmHg or lower. Smoking cessation is the only measure that slows the decline.', 'Hyperresonance with decreased sounds on both sides separates COPD from a one-sided pneumothorax.'], pearl: 'Everything is quiet and the note is hyperresonant on both sides. The long, wheezy expiration shows air trapping.' },
  { id: 'asthma', name: 'Asthma attack', where: 'Both lungs', one: 'Airway muscle tightens, mucus plugs form and the bronchi narrow. Air whistles through narrowed tubes as the patient breathes out.',
    trachea: 'Midline.', cxr: 'Often normal. There may be hyperinflation, and a film is mainly used to look for a complication or a mimic.', other: 'Episodic dyspnea, cough and wheeze that is reversible, with triggers such as exercise, cold air and allergens.',
    zones: ZONES.reduce((o, k) => (o[k] = z({ b: 'Expiratory polyphonic wheezes with a long expiration', p: 'Normal or slightly hyperresonant', f: 'Normal or decreased', v: 'Normal', snd: { base: 'ves', gain: 0.85, long: true, wheeze: 'exp' }, perc: 'res' }), o), {}),
    pts: ['A silent chest in a severe attack is ominous: so little air is moving that there is no wheeze. Look for cyanosis, exhaustion and pulsus paradoxus.', 'Reversibility: FEV1 rises by 12% and 200 mL or more after a bronchodilator. Sputum may show eosinophils and Charcot-Leyden crystals.', 'An early rise in the blood pH then a normal PaCO2 means the patient is tiring: a normal PaCO2 in an asthma attack is a warning.'], pearl: 'Wheeze plus a long expiration with resonant percussion. Normal CXR. Quiet chest means danger.' },
  { id: 'edema', name: 'Pulmonary edema', where: 'Both bases', one: 'Fluid backs up from a failing left heart into the air spaces. Air bubbles through the fluid in the small airways as the patient breathes in.',
    trachea: 'Midline.', cxr: 'Cardiomegaly, upper-lobe vessel enlargement (cephalization), Kerley B lines, perihilar "bat-wing" opacities and small effusions.', other: 'Orthopnea, paroxysmal nocturnal dyspnea, an S3 gallop and distended neck veins. A raised BNP.',
    zones: { RL: z({ b: 'Fine to medium late inspiratory crackles, sometimes wheeze', p: 'Resonant, or dull if there is an effusion', f: 'Normal', v: 'Normal', snd: { base: 'ves', gain: 0.8, crack: { k: 'fine', when: 'late', n: 9 }, wheeze: 'exp-soft' }, perc: 'res' }), LL: z({ b: 'Fine to medium late inspiratory crackles, sometimes wheeze', p: 'Resonant, or dull if there is an effusion', f: 'Normal', v: 'Normal', snd: { base: 'ves', gain: 0.8, crack: { k: 'fine', when: 'late', n: 9 }, wheeze: 'exp-soft' }, perc: 'res' }), RM: z({ b: 'Crackles', snd: { base: 'ves', gain: 0.9, crack: { k: 'fine', when: 'late', n: 4 } } }), LM: z({ b: 'Crackles', snd: { base: 'ves', gain: 0.9, crack: { k: 'fine', when: 'late', n: 4 } } }) },
    pts: ['Crackles start at the bases and climb as the failure worsens.', 'Cardiac asthma: wheeze caused by interstitial fluid around the airways.', 'ARDS looks similar on X-ray but the heart is a normal size and the wedge pressure is low (under 18 mmHg).'], pearl: 'Bibasilar crackles with a big heart and Kerley B lines is cardiogenic edema.' },
  { id: 'fibrosis', name: 'Pulmonary fibrosis', where: 'Both bases', one: 'The lung is scarred and stiff. Closed small airways pop open at the end of inspiration with a fine dry crackle, like Velcro being pulled apart.',
    trachea: 'Midline, or slightly pulled down with the shrunken lungs.', cxr: 'Reticular (net-like) opacities at the bases and edges of both lungs, honeycombing, and small lung volumes.', other: 'Dry cough, progressive dyspnea and finger clubbing. Idiopathic pulmonary fibrosis is the commonest cause in older people.',
    zones: { RL: z({ b: 'Fine "Velcro" crackles at the end of inspiration', p: 'Resonant or mildly dull', f: 'Normal', v: 'Normal', snd: { base: 'ves', gain: 0.75, crack: { k: 'fine', when: 'late', n: 14 } } }), LL: z({ b: 'Fine "Velcro" crackles at the end of inspiration', p: 'Resonant or mildly dull', f: 'Normal', v: 'Normal', snd: { base: 'ves', gain: 0.75, crack: { k: 'fine', when: 'late', n: 14 } } }), RM: z({ b: 'Fine crackles', snd: { base: 'ves', gain: 0.85, crack: { k: 'fine', when: 'late', n: 6 } } }), LM: z({ b: 'Fine crackles', snd: { base: 'ves', gain: 0.85, crack: { k: 'fine', when: 'late', n: 6 } } }) },
    pts: ['Restrictive pattern on PFTs: low FVC and TLC, a normal or high FEV1 to FVC ratio, and a low DLCO.', 'High-resolution CT shows the usual interstitial pneumonia pattern with honeycombing. Antifibrotics (nintedanib, pirfenidone) slow the decline.', 'The lower lobes are affected in asbestosis and idiopathic fibrosis. The upper lobes in sarcoidosis, silicosis and hypersensitivity pneumonitis.'], pearl: 'Dry, fine, late-inspiratory crackles at both bases with clubbing and a restrictive pattern.' },
];
const byId = Object.fromEntries(CONDS.map((c) => [c.id, c]));
const zoneOf = (c, k) => c.zones[k] || NORMAL;

/* ---------- audio ---------- */
const Snd = (() => {
  let ctx = null, noise = null, bus = null, timer = null, nextT = 0, prof = null, playing = false;
  const CYC = 3.6;
  const init = () => { if (ctx) return; ctx = new (window.AudioContext || window.webkitAudioContext)(); const n = ctx.sampleRate * 2; noise = ctx.createBuffer(1, n, ctx.sampleRate); const d = noise.getChannelData(0); for (let i = 0; i < n; i++) d[i] = Math.random() * 2 - 1; };
  function burst(t, dur, { type = 'lowpass', fc = 600, q = 0.7, peak = 0.4, attack = 0.3 }) {
    const s = ctx.createBufferSource(); s.buffer = noise; s.loop = true;
    const f = ctx.createBiquadFilter(); f.type = type; f.frequency.value = fc; f.Q.value = q;
    const g = ctx.createGain(); g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(peak, t + attack); g.gain.linearRampToValueAtTime(0.0001, t + dur);
    s.connect(f); f.connect(g); g.connect(bus); s.start(t, Math.random() * 1.5); s.stop(t + dur + 0.05);
  }
  function tone(t, dur, freq, peak) {
    const o = ctx.createOscillator(); o.type = 'sine'; o.frequency.value = freq; o.frequency.linearRampToValueAtTime(freq * 0.97, t + dur);
    const g = ctx.createGain(); g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(peak, t + dur * 0.35); g.gain.linearRampToValueAtTime(0.0001, t + dur);
    o.connect(g); g.connect(bus); o.start(t); o.stop(t + dur + 0.05);
  }
  function cycle(t, p) {
    const g = p.gain ?? 1;
    if (p.base === 'bro') { burst(t + 0.05, 1.2, { type: 'bandpass', fc: 850, q: 0.55, peak: 0.55 * g, attack: 0.3 }); burst(t + 1.55, 1.2, { type: 'bandpass', fc: 800, q: 0.55, peak: 0.5 * g, attack: 0.15 }); }
    else if (p.base === 'abs') { burst(t + 0.05, 1.2, { fc: 400, peak: 0.02 }); }
    else if (p.base === 'dim') { burst(t + 0.05, 1.3, { fc: 520, peak: 0.45 * g, attack: 0.55 }); burst(t + 1.5, p.long ? 1.7 : 0.6, { fc: 420, peak: 0.28 * g, attack: 0.15 }); }
    else { burst(t + 0.05, 1.3, { fc: 650, peak: 0.5 * g, attack: 0.55 }); burst(t + 1.45, p.long ? 1.7 : 0.55, { fc: 450, peak: (p.long ? 0.3 : 0.17) * g, attack: 0.12 }); }
    if (p.wheeze) {
      const soft = p.wheeze === 'exp-soft', pk = soft ? 0.035 : 0.075;
      [380, 520, 690].forEach((f, i) => tone(t + 1.5 + i * 0.05, 1.5, f * (1 + (Math.random() - 0.5) * 0.04), pk));
    }
    if (p.crack) {
      const c = p.crack, win = c.when === 'early' ? [0.1, 0.7] : c.when === 'both' ? [0.2, 2.2] : [0.7, 1.3];
      for (let i = 0; i < c.n; i++) { const tc = t + win[0] + Math.random() * (win[1] - win[0]); burst(tc, 0.014, { type: 'bandpass', fc: c.k === 'fine' ? 2600 : 900, q: 1.2, peak: c.k === 'fine' ? 0.5 : 0.7, attack: 0.002 }); }
    }
  }
  const pump = () => { while (nextT < ctx.currentTime + 7) { cycle(nextT, prof); nextT += CYC; } };
  return {
    get playing() { return playing; },
    play(p) { init(); ctx.resume(); this.stop(true); bus = ctx.createGain(); bus.gain.value = 0.9; bus.connect(ctx.destination); prof = p; playing = true; nextT = ctx.currentTime + 0.05; timer = setInterval(pump, 600); pump(); },
    stop(quiet) { clearInterval(timer); playing = false; if (bus) { try { bus.gain.cancelScheduledValues(ctx.currentTime); bus.gain.setTargetAtTime(0, ctx.currentTime, 0.04); } catch (e) { /* nothing playing */ } bus = null; } if (!quiet && this.onStop) this.onStop(); },
    percuss(kind) {
      init(); ctx.resume(); const t = ctx.currentTime + 0.02;
      const P = { res: [150, 0.3, 0.9], dull: [250, 0.09, 0.8], stony: [340, 0.045, 0.7], hyper: [95, 0.55, 0.9] }[kind] || [150, 0.3, 0.9];
      const o = ctx.createOscillator(); o.type = 'sine'; o.frequency.setValueAtTime(P[0] * 1.2, t); o.frequency.exponentialRampToValueAtTime(P[0], t + 0.03);
      const g = ctx.createGain(); g.gain.setValueAtTime(P[2], t); g.gain.exponentialRampToValueAtTime(0.0001, t + P[1]);
      o.connect(g); g.connect(ctx.destination); o.start(t); o.stop(t + P[1] + 0.05);
      const sh = ctx.createBufferSource(); sh.buffer = noise; const f = ctx.createBiquadFilter(); f.type = 'highpass'; f.frequency.value = 1800;
      const gn = ctx.createGain(); gn.gain.setValueAtTime(0.25, t); gn.gain.exponentialRampToValueAtTime(0.0001, t + 0.03); sh.connect(f); f.connect(gn); gn.connect(ctx.destination); sh.start(t); sh.stop(t + 0.05);
    },
  };
})();

/* ---------- the chest X-ray (schematic) ---------- */
const rng = (seed) => () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
function film(c, sel) {
  const id = c.id, big = id === 'copd' || id === 'asthma', shift = id === 'tension' ? 26 : id === 'atelectasis' ? 12 : 0;
  const lungK = id === 'copd' ? 1.07 : id === 'asthma' ? 1.03 : id === 'fibrosis' ? 0.93 : 1;
  const heart = id === 'copd' ? [236, 306, 44, 66] : id === 'edema' ? [243, 296, 74, 76] : [240, 300, 58, 68];
  const marks = [];
  for (let i = 0; i < 9; i++) { const a = -0.9 + i * 0.22; marks.push(`M 200 175 Q ${200 - 70 * Math.cos(a) * 0.6} ${175 + 80 * Math.sin(a) * 0.6} ${108 - i * 2} ${130 + i * 28}`); marks.push(`M 220 175 Q ${220 + 70 * Math.cos(a) * 0.6} ${175 + 80 * Math.sin(a) * 0.6} ${312 + i * 2} ${130 + i * 28}`); }
  const ribs = []; for (let y = 90; y <= 330; y += 34) { ribs.push(`M 198 ${y} Q 125 ${y - 26} 86 ${y + 36}`); ribs.push(`M 222 ${y} Q 295 ${y - 26} 334 ${y + 36}`); }
  let over = '';
  if (id === 'pneumonia') over = `<path d="M 100 290 C 115 262 175 262 198 275 L 198 385 C 160 392 120 380 104 345 Z" class="xr-op"/><path d="M 198 300 L 150 318 M 180 312 L 150 292 M 176 335 L 130 345 M 160 345 L 135 322" class="xr-bronch"/>`;
  if (id === 'effusion') over = `<path d="M 338 205 Q 300 268 218 292 L 218 396 L 306 396 C 330 366 340 300 338 205 Z" class="xr-op"/>`;
  if (id === 'ptx' || id === 'tension') over = `<path d="M 92 100 C 108 70 140 66 160 80 C 128 130 118 220 126 340 C 108 330 92 270 90 200 Z" class="xr-black"/><path d="M 160 80 C 128 130 118 220 126 340" class="xr-pleura"/><path d="M 126 340 C 150 330 190 330 198 300 L 198 120 L 160 80 C 128 130 118 220 126 340" class="xr-collapse"/>`;
  if (id === 'atelectasis') over = `<path d="M 232 262 L 326 384 L 232 392 Z" class="xr-op"/><path d="M 240 360 Q 280 340 322 352 L 322 396 L 240 396 Z" class="xr-op2"/>`;
  if (id === 'edema') over = `<ellipse cx="158" cy="220" rx="50" ry="72" class="xr-haze"/><ellipse cx="262" cy="220" rx="50" ry="72" class="xr-haze"/><path d="M 92 318 h 22 M 94 332 h 22 M 92 346 h 20 M 328 318 h -22 M 326 332 h -22 M 328 346 h -20" class="xr-kerley"/><path d="M 92 372 Q 110 366 126 380 L 100 392 Z M 328 372 Q 310 366 294 380 L 320 392 Z" class="xr-op"/>`;
  if (id === 'fibrosis') { const r = rng(7); let d = ''; for (let i = 0; i < 70; i++) { const side = i % 2 ? 1 : -1, x = 210 + side * (30 + r() * 100), y = 250 + r() * 130; const a = r() * Math.PI; d += `M ${x} ${y} l ${Math.cos(a) * 14} ${Math.sin(a) * 14} `; } over = `<path d="${d}" class="xr-ret"/>`; for (let i = 0; i < 12; i++) over += `<circle cx="${100 + r() * 100}" cy="${340 + r() * 40}" r="${3 + r() * 3}" class="xr-honey"/><circle cx="${224 + r() * 100}" cy="${340 + r() * 40}" r="${3 + r() * 3}" class="xr-honey"/>`; }
  const dome = id === 'tension' ? 'M 92 390 Q 150 396 200 392' : id === 'atelectasis' ? 'M 92 378 Q 150 376 200 380' : '';
  const hot = ZONES.map((k) => `<g class="lg-hot${k === sel ? ' is-on' : ''}" data-zone="${k}" tabindex="0" role="button" aria-label="Listen at ${ZNAME[k]} lung"><circle cx="${ZXY[k][0] + (k[0] === 'R' ? 0 : 0)}" cy="${ZXY[k][1]}" r="26"/><text x="${ZXY[k][0]}" y="${ZXY[k][1] + 4}" text-anchor="middle">${k}</text></g>`).join('');
  return `<svg viewBox="0 0 420 440" class="lg-svg" role="img" aria-label="Schematic chest X-ray for ${c.name}">
    <defs><clipPath id="clipR"><path d="M 200 62 C 160 40 108 70 92 130 C 78 190 80 280 100 345 C 112 380 150 398 200 392 Z"/></clipPath><clipPath id="clipL"><path d="M 220 62 C 262 40 312 70 328 130 C 342 190 340 280 320 345 C 308 380 268 398 220 392 Z"/></clipPath>
    <radialGradient id="hilum" cx="50%" cy="45%" r="60%"><stop offset="0" stop-color="#2a2f3d"/><stop offset="1" stop-color="#0c0e14"/></radialGradient></defs>
    <rect class="xr-bg" x="0" y="0" width="420" height="440" rx="14"/>
    <g transform="translate(0 ${(1 - lungK) * 60}) scale(1 ${lungK})">
      <path class="xr-lung" d="M 200 62 C 160 40 108 70 92 130 C 78 190 80 280 100 345 C 112 380 150 398 200 392 Z"/><path class="xr-lung" d="M 220 62 C 262 40 312 70 328 130 C 342 190 340 280 320 345 C 308 380 268 398 220 392 Z"/>
      <g class="xr-marks" style="opacity:${big ? 0.45 : 1}"><path d="${marks.join(' ')}"/></g>
      <g clip-path="url(#clipR)">${id === 'ptx' || id === 'tension' || id === 'pneumonia' ? over : ''}</g><g clip-path="url(#clipL)">${id === 'effusion' || id === 'atelectasis' || id === 'edema' || id === 'fibrosis' ? over : ''}</g>
      ${id === 'edema' || id === 'fibrosis' ? `<g clip-path="url(#clipR)">${over}</g>` : ''}
    </g>
    <g class="xr-ribs"><path d="${ribs.join(' ')}"/></g>
    <path class="xr-clav" d="M 205 96 Q 150 70 92 84 M 215 96 Q 270 70 328 84"/>
    <g transform="translate(${shift} 0)"><rect class="xr-med" x="198" y="55" width="24" height="345"/><rect class="xr-air" x="205" y="48" width="10" height="92" rx="4"/><circle class="xr-med" cx="224" cy="122" r="14"/><ellipse class="xr-heart" cx="${heart[0]}" cy="${heart[1]}" rx="${heart[2]}" ry="${heart[3]}" transform="rotate(-18 ${heart[0]} ${heart[1]})"/></g>
    <path class="xr-dome" d="${dome}"/>
    <text class="xr-side" x="14" y="26">R</text><text class="xr-side" x="394" y="26" text-anchor="end">L</text>
    ${hot}
  </svg>`;
}

/* ---------- sound trace ---------- */
function trace(p) {
  const W = 600, H = 110, mid = 62, x = (t) => 10 + (t / 3.6) * (W - 20);
  let s = `<svg viewBox="0 0 ${W} ${H}" class="lt-svg" role="img" aria-label="Sound over one breath"><line class="lt-axis" x1="10" y1="${mid}" x2="${W - 10}" y2="${mid}"/>`;
  const env = (t0, t1, a, pk) => { const pts = []; for (let i = 0; i <= 24; i++) { const u = i / 24, t = t0 + (t1 - t0) * u, e = u < a ? u / a : (1 - u) / (1 - a); pts.push([x(t), mid - pk * e * 40]); } return pts; };
  const g = p.gain ?? 1; let up = [], lo = [];
  const draw = (pts) => { up = up.concat(pts); };
  if (p.base === 'bro') { draw(env(0.05, 1.25, 0.3, 0.9 * g)); draw(env(1.55, 2.75, 0.15, 0.85 * g)); }
  else if (p.base === 'abs') draw(env(0.05, 1.25, 0.5, 0.05));
  else { draw(env(0.05, 1.35, 0.42, 0.85 * g * (p.base === 'dim' ? 0.45 : 1))); draw(env(1.45, p.long ? 3.15 : 2.0, 0.1, (p.long ? 0.5 : 0.28) * g * (p.base === 'dim' ? 0.7 : 1))); }
  const poly = (pts) => 'M' + pts.map((q) => `${q[0].toFixed(1)} ${q[1].toFixed(1)}`).join(' L');
  // group the two lobes
  const half = up.length / 2; [up.slice(0, half), up.slice(half)].forEach((lobe) => { s += `<path class="lg-env" d="${poly(lobe)} L ${lobe[lobe.length - 1][0]} ${mid} L ${lobe[0][0]} ${mid} Z"/>`; });
  if (p.wheeze) { let d = ''; for (let t = 1.5; t < 3.0; t += 0.01) { const px = x(t), py = mid - Math.sin(t * 160) * (p.wheeze === 'exp' ? 16 : 7) * Math.sin(Math.PI * (t - 1.5) / 1.5); d += `${d ? 'L' : 'M'}${px.toFixed(1)} ${py.toFixed(1)} `; } s += `<path class="lg-wheeze" d="${d}"/>`; }
  if (p.crack) { const c = p.crack, win = c.when === 'early' ? [0.1, 0.7] : c.when === 'both' ? [0.2, 2.2] : [0.7, 1.3]; const r = rng(11); for (let i = 0; i < c.n; i++) { const t = win[0] + r() * (win[1] - win[0]); s += `<line class="lg-crack" x1="${x(t)}" y1="${mid - 30}" x2="${x(t)}" y2="${mid + 8}"/>`; } }
  s += `<text class="lt-note" x="${x(0.1)}" y="${H - 6}">inspiration</text><text class="lt-note" x="${x(1.8)}" y="${H - 6}">expiration</text></svg>`;
  return s;
}

/* ---------- state + render ---------- */
const state = { cond: 'pneumonia', zone: 'RL' };
const listen = () => zoneOf(byId[state.cond], state.zone).snd;

function renderCtl() {
  $('#zones').innerHTML = ZONES.map((k) => `<button class="hl-chip" data-zone="${k}" aria-pressed="false">${ZNAME[k]}</button>`).join('');
  $('#conds').innerHTML = CONDS.map((c) => `<button class="hl-mi" data-cond="${c.id}" aria-pressed="false"><span class="hl-mi__dot" aria-hidden="true"></span><span class="hl-mi__name">${c.name}</span><span class="hl-mi__art">${c.where}</span></button>`).join('');
}

function render() {
  const c = byId[state.cond], zz = zoneOf(c, state.zone);
  $('#film').innerHTML = film(c, state.zone);
  $('#trace').innerHTML = trace(zz.snd);
  $('#zoneName').textContent = `${ZNAME[state.zone]} lung`;
  $$('[data-zone]', $('#zones')).forEach((b) => { const on = b.dataset.zone === state.zone; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  $$('[data-cond]').forEach((b) => { const on = b.dataset.cond === state.cond; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  $('#zoneTable').innerHTML = ZONES.map((k) => { const q = zoneOf(c, k); return `<tr class="${k === state.zone ? 'is-on' : ''}" data-zone="${k}"><th scope="row">${ZNAME[k]}</th><td>${q.b}</td><td>${q.p}</td><td>${q.f}</td></tr>`; }).join('');
  $('#panel').innerHTML = `
    <p class="hl-p__kind${c.id === 'normal' ? ' hl-p__kind--normal' : ''}">${c.where}</p><h2 class="hl-p__name">${c.name}</h2><p class="hl-p__one">${c.one}</p>
    <h3 class="hl-p__h">At the ${ZNAME[state.zone].toLowerCase()} zone</h3>
    <dl class="hl-facts"><div class="hl-fact"><dt>Breath sounds</dt><dd>${zz.b}</dd></div><div class="hl-fact"><dt>Percussion</dt><dd>${zz.p}</dd></div><div class="hl-fact"><dt>Fremitus</dt><dd>${zz.f}</dd></div><div class="hl-fact"><dt>Voice</dt><dd>${zz.v}</dd></div></dl>
    <h3 class="hl-p__h">Whole chest</h3>
    <dl class="hl-facts"><div class="hl-fact"><dt>Trachea</dt><dd>${c.trachea}</dd></div><div class="hl-fact"><dt>Chest X-ray</dt><dd>${c.cxr}</dd></div><div class="hl-fact"><dt>Also</dt><dd>${c.other}</dd></div></dl>
    <h3 class="hl-p__h">Know for the exam</h3><ul class="hl-p__list">${c.pts.map((x) => `<li>${x}</li>`).join('')}</ul>
    <div class="hl-pearl"><strong>Remember</strong>${c.pearl}</div>`;
  if (Snd.playing) Snd.play(listen());
}

function setListen(on) { const b = $('#listenBtn'); b.setAttribute('aria-pressed', on); b.innerHTML = `<i data-lucide="${on ? 'square' : 'play'}" width="18" height="18" aria-hidden="true"></i><span>${on ? 'Stop' : 'Listen'}</span>`; icons(); }
Snd.onStop = () => setListen(false);

document.addEventListener('click', (e) => {
  const t = e.target.closest('[data-zone], [data-cond], #listenBtn, #percussBtn');
  if (!t) return;
  if (t.dataset.zone) { state.zone = t.dataset.zone; render(); }
  else if (t.dataset.cond) { state.cond = t.dataset.cond; if (!zoneHasFinding(state.cond, state.zone)) state.zone = firstAbnormal(state.cond); render(); }
  else if (t.id === 'listenBtn') { if (Snd.playing) { Snd.stop(); } else { Snd.play(listen()); setListen(true); } }
  else if (t.id === 'percussBtn') Snd.percuss(zoneOf(byId[state.cond], state.zone).perc);
});
document.addEventListener('keydown', (e) => { if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.lg-hot')) { e.preventDefault(); state.zone = e.target.dataset.zone; render(); } });
const zoneHasFinding = (cid, k) => !!byId[cid].zones[k];
const firstAbnormal = (cid) => ZONES.find((k) => byId[cid].zones[k]) || 'RL';
document.addEventListener('visibilitychange', () => { if (document.hidden && Snd.playing) Snd.stop(); });

/* ---------- quiz ---------- */
const QZ = [
  { a: 'pneumonia', n: ['atelectasis', 'effusion'], t: 'A 58-year-old smoker has fever, a productive cough and pleuritic pain. Over the right lower chest: dullness to percussion, increased tactile fremitus, bronchial breath sounds and crackles. The trachea is midline.', w: 'Consolidation transmits sound: bronchial breathing, more fremitus, dullness and no tracheal shift.' },
  { a: 'effusion', n: ['pneumonia', 'atelectasis'], t: 'A 70-year-old with lung cancer is short of breath. Over the left lower chest: stony dull percussion, absent breath sounds and absent fremitus. The trachea is deviated to the right.', w: 'Fluid gives stony dullness with absent sound, and a large effusion pushes the trachea away.' },
  { a: 'ptx', n: ['tension', 'effusion'], t: 'A tall, thin 19-year-old smoker has sudden right pleuritic chest pain and dyspnea. On the right: hyperresonant percussion, absent breath sounds and decreased fremitus. The trachea is midline. BP and heart rate are normal.', w: 'Air gives hyperresonance with absent sounds. No shock and a midline trachea mean it is not tension.' },
  { a: 'tension', n: ['ptx', 'effusion'], t: 'After a car crash a man has a BP of 70/40, a heart rate of 130 and distended neck veins. The right chest is hyperresonant with absent breath sounds, and the trachea is deviated to the left.', w: 'Shock, distended neck veins and a deviated trachea mean tension. Decompress at once; do not wait for an X-ray.' },
  { a: 'atelectasis', n: ['pneumonia', 'effusion'], t: 'On day 2 after abdominal surgery a woman has a low-grade fever. At the left base: dullness, decreased breath sounds and fremitus. The trachea is shifted toward the left, and the X-ray shows a shrunken left lower lobe.', w: 'A dull base after surgery with the trachea pulled toward the lesion is collapse.' },
  { a: 'copd', n: ['asthma', 'ptx'], t: 'A 68-year-old with a 50 pack-year history has a barrel chest and pursed-lip breathing. Both sides: diffusely decreased breath sounds, prolonged expiration and hyperresonance. The X-ray shows flat diaphragms.', w: 'Symmetric hyperresonance with a long expiration and flat diaphragms is emphysema. A pneumothorax is one-sided.' },
  { a: 'asthma', n: ['copd', 'edema'], t: 'A 14-year-old has sudden dyspnea after running in cold air. Both lungs: diffuse expiratory wheezes and a prolonged expiration. Percussion is normal and the chest X-ray is normal. Symptoms resolve after albuterol.', w: 'Reversible obstruction with wheezes and a normal X-ray: asthma.' },
  { a: 'edema', n: ['fibrosis', 'pneumonia'], t: 'A 72-year-old with a previous heart attack has orthopnea, an S3 and distended neck veins. There are bibasilar late inspiratory crackles. The X-ray shows cardiomegaly, Kerley B lines and bilateral perihilar opacities.', w: 'Crackles at both bases with an enlarged heart and Kerley B lines are cardiogenic pulmonary edema.' },
  { a: 'fibrosis', n: ['edema', 'copd'], t: 'A 66-year-old has a progressive dry cough and finger clubbing. There are fine "Velcro" crackles at both bases. The X-ray shows reticular opacities at the bases with honeycombing, and the PFTs are restrictive.', w: 'Fine late-inspiratory crackles, clubbing and a restrictive pattern: idiopathic pulmonary fibrosis.' },
];
const goCond = (id) => { state.cond = id; state.zone = firstAbnormal(id); render(); $('#app').scrollIntoView({ behavior: 'smooth', block: 'start' }); };

renderCtl(); render(); icons();
createQuiz({ items: QZ.map((q) => ({ text: q.t, correct: q.a, near: q.n, explain: q.w, go: q.a })), pool: CONDS.filter((c) => c.id !== 'normal').map((c) => ({ id: c.id, label: c.name })), ids: { text: 'qzText', opts: 'qzOpts', fb: 'qzFb', score: 'qzScore', next: 'qzNext' }, onGo: goCond });
if (new URLSearchParams(location.search).has('dev')) window.__lung = { state, CONDS, render, Snd };
