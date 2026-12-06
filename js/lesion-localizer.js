/* ============================================================
   USMLE Wise: Lesion Localizer (/lesion-localizer)
   Spinal cord: each syndrome lists the damaged regions of the cord
   cross-section and which body parts lose which function.
   Brachial plexus: each injury lists the nodes of the plexus diagram.
   Text tokens {s} and {o} are the lesion side and the opposite side.
   ============================================================ */
import { $, $$, createQuiz, icons } from 'lab-kit';

const fill = (str, side) => { const s = side === 'L' ? 'left' : 'right', o = side === 'L' ? 'right' : 'left'; return str.replace(/\{s\}/g, s).replace(/\{o\}/g, o).replace(/\{S\}/g, s[0].toUpperCase() + s.slice(1)).replace(/\{O\}/g, o[0].toUpperCase() + o.slice(1)); };

/* ---------------- spinal cord syndromes ----------------
   regions: parts of the cross-section that are damaged.
   body layers: m = weakness, v = vibration/position loss, p = pain/temperature loss.
   A layer is { below:'i'|'c'|'b', lvl } (everything below the level) or { parts:{ arm:'b2', ... } }.
   Codes: i = same side as the lesion, c = opposite, b = both; 2 = strong, 1 = mild. */
const CORD = [
  { id: 'complete', name: 'Complete transection', sub: 'Trauma, tumor, myelitis', sided: false, level: true, regions: ['all'],
    one: 'Every tract is cut. Everything below the lesion loses movement and sensation on both sides.',
    signs: [['Motor', 'Loss of all voluntary movement below the lesion. At first the limbs are flaccid and without reflexes (spinal shock, days to weeks). Then spasticity, hyperreflexia and Babinski signs appear.'], ['Sensory', 'Loss of every sensory modality below the lesion, with a clear sensory level.'], ['At the level', 'A narrow band of lower motor neuron weakness and segmental sensory loss.'], ['Autonomic', 'Urinary retention, then overflow incontinence. Constipation. In lesions above T6, autonomic dysreflexia (a sudden, severe rise in blood pressure with headache after a stimulus below the lesion, such as a full bladder).'], ['Breathing', 'A lesion above C3 to C5 stops the diaphragm ("C3, 4, 5 keeps the diaphragm alive").']],
    facts: { Causes: 'Trauma, epidural tumor or abscess, transverse myelitis, hemorrhage.', Think: 'New back pain with leg weakness and a sensory level in a cancer patient is cord compression: emergency MRI and high-dose steroids.' },
    pearl: 'Everything below the level is lost on both sides. Flaccid first, spastic later.',
    body: { m: { below: 'b' }, v: { below: 'b' }, p: { below: 'b' }, band: 'b' },
    vig: 'A man in a diving accident has no movement or feeling below the nipples on either side. For two days his legs were limp with absent reflexes, and now they are spastic with brisk reflexes. Which lesion?' },
  { id: 'brown', name: 'Brown-Sequard syndrome', sub: 'Hemisection of the cord', sided: true, level: true, regions: ['halfI'],
    one: 'Half of the cord is damaged. The signs differ on the two sides because each tract crosses at a different level.',
    signs: [['{S} side', 'Weakness, spasticity, hyperreflexia and a Babinski sign below the lesion (the corticospinal tract has already crossed in the medulla).'], ['{S} side', 'Loss of vibration and position sense below the lesion (the dorsal columns have not crossed yet).'], ['{O} side', 'Loss of pain and temperature, starting one or two segments below the lesion (the spinothalamic fibers cross within one or two levels of entering).'], ['At the level', 'On the {s} side, a band of loss of all sensation, and flaccid weakness with a lost reflex (anterior horn and entering roots).'], ['Eye', 'Horner syndrome on the {s} side if the lesion is at or above T1.']],
    facts: { Causes: 'Penetrating trauma (stab or gunshot), multiple sclerosis, tumor, disc herniation, radiation.', Prognosis: 'Better than most cord injuries: many patients walk again.' },
    pearl: 'Same side: motor and vibration. Opposite side: pain and temperature.',
    body: { m: { below: 'i' }, v: { below: 'i' }, p: { below: 'c' }, band: 'i' },
    vig: 'A man is stabbed in the back on the right side at the T10 level. He has spastic weakness of the right leg and loss of vibration and position sense in the right leg. Pain and temperature are lost in the left leg. Which lesion?' },
  { id: 'anterior', name: 'Anterior cord syndrome', sub: 'Anterior spinal artery infarct', sided: false, level: true, regions: ['ant'],
    one: 'The front two-thirds of the cord loses its blood supply. The back (dorsal columns) keeps its own supply and survives.',
    signs: [['Motor', 'Weakness on both sides below the lesion (corticospinal tracts).'], ['Sensory', 'Loss of pain and temperature on both sides below the lesion (spinothalamic tracts).'], ['Spared', 'Vibration, position sense and light touch. The posterior spinal arteries feed the dorsal columns.'], ['Autonomic', 'Bladder and bowel dysfunction.']],
    facts: { Causes: 'Aortic surgery or dissection, aortic aneurysm repair, severe hypotension, embolus. The artery of Adamkiewicz (T9 to L2) feeds the lower two-thirds of the cord, and the T4 to T8 region is a watershed.', Think: 'Sudden bilateral leg weakness after aortic surgery, with preserved position sense.' },
    pearl: 'Motor and pain lost, vibration and position kept: anterior spinal artery.',
    body: { m: { below: 'b' }, p: { below: 'b' } },
    vig: 'A 66-year-old has bilateral leg paralysis and loss of pain and temperature below the umbilicus the morning after an abdominal aortic aneurysm repair. Vibration and position sense are normal. Which lesion?' },
  { id: 'central', name: 'Central cord syndrome', sub: 'Syringomyelia, neck extension injury', sided: false, level: false, regions: ['central'],
    one: 'The center of the cervical cord is damaged. The first fibers to be hit are the spinothalamic fibers crossing in front of the central canal, and the inner part of the corticospinal tract (the arms).',
    signs: [['Sensory', 'A "cape" (shawl) of lost pain and temperature over both shoulders, arms and upper trunk. Vibration and position sense are normal: a dissociated sensory loss.'], ['Motor', 'Weakness of the arms, worse than the legs (the cervical fibers lie closest to the center), with wasting and flaccid weakness of the hands (anterior horn).'], ['Painless injury', 'Burns and cuts of the hands that the patient does not notice.'], ['Spared', 'Sacral sensation is spared in early disease (sacral sparing) and the legs are less affected.']],
    facts: { Causes: 'Syringomyelia (often with a Chiari I malformation), hyperextension injury of the neck in an older person with cervical spondylosis, intramedullary tumor (ependymoma, astrocytoma).', Think: 'A young patient with a Chiari I malformation and a cape-like loss of pain and temperature.' },
    pearl: 'Cape-like loss of pain and temperature with normal touch: syringomyelia. Arms weaker than legs.',
    body: { m: { parts: { arm: 'b2', leg: 'b1' } }, p: { parts: { arm: 'b2', trunkU: 'b2' } } },
    vig: 'A 30-year-old with a Chiari I malformation has loss of pain and temperature across both shoulders and arms, painless burns on the fingers and weak, wasted hands. Vibration and position sense are normal. Which lesion?' },
  { id: 'dorsal', name: 'Dorsal column disease (tabes dorsalis)', sub: 'Neurosyphilis', sided: false, level: false, regions: ['dc'],
    one: 'The dorsal columns and dorsal roots are destroyed, so the brain no longer knows where the legs are. Strength is normal.',
    signs: [['Sensory', 'Loss of vibration and position sense in the legs.'], ['Gait', 'Sensory ataxia: a wide-based, stamping gait that is much worse in the dark or with the eyes closed. The Romberg test is positive.'], ['Pain', 'Sudden, lightning-like stabbing pains in the legs. Deep tendon reflexes are lost.'], ['Other', 'Argyll Robertson pupils (they accommodate but do not react to light), Charcot joints, loss of deep pain.'], ['Spared', 'Muscle strength.']],
    facts: { Cause: 'Tertiary syphilis, years or decades after the first infection.', Test: 'Positive serum RPR or VDRL with a confirmatory treponemal test, and a lumbar puncture. Treat with penicillin G.' },
    pearl: 'Romberg positive means a dorsal column (or peripheral) cause. A cerebellar ataxia is unsteady even with the eyes open.',
    body: { v: { parts: { leg: 'b2', trunkL: 'b1' } } },
    vig: 'A 56-year-old with untreated syphilis years ago has lightning-like leg pains and a stamping gait that is worse in the dark. Romberg sign is positive, ankle reflexes are absent and the pupils accommodate but do not react to light. Strength is normal. Which lesion?' },
  { id: 'scd', name: 'Subacute combined degeneration', sub: 'Vitamin B12 deficiency', sided: false, level: false, regions: ['dc', 'cst'],
    one: 'B12 deficiency damages two tracts together: the dorsal columns and the lateral corticospinal tracts, on both sides.',
    signs: [['Sensory', 'Loss of vibration and position sense in the legs, then the arms (dorsal columns).'], ['Motor', 'Spastic weakness, brisk reflexes and Babinski signs (corticospinal tracts). The ankle jerks can be lost if a peripheral neuropathy is also present.'], ['Blood', 'Megaloblastic anemia, hypersegmented neutrophils and a sore tongue. Sometimes confusion or mood change.']],
    facts: { Causes: 'Pernicious anemia, ileal disease or resection, strict vegan diet, nitrous oxide misuse, metformin or acid suppression over many years.', Labs: 'Low B12 with raised methylmalonic acid and homocysteine. Folate deficiency raises only homocysteine.' },
    pearl: 'Never treat a B12-deficient patient with folate alone: the anemia improves but the nerves keep deteriorating.',
    body: { m: { parts: { leg: 'b2', arm: 'b1' } }, v: { parts: { leg: 'b2', arm: 'b1' } } },
    vig: 'A 58-year-old strict vegan has macrocytic anemia, numb feet, loss of vibration and position sense and spastic leg weakness with brisk reflexes and Babinski signs. Which lesion?' },
  { id: 'als', name: 'Amyotrophic lateral sclerosis', sub: 'Upper and lower motor neurons', sided: false, level: false, regions: ['cst', 'ah'],
    one: 'Both the upper motor neurons (the corticospinal tracts) and the lower motor neurons (the anterior horn cells) degenerate. Sensation is untouched.',
    signs: [['Upper', 'Spasticity, hyperreflexia and Babinski signs from the corticospinal tracts.'], ['Lower', 'Weakness, wasting and fasciculations from the anterior horn cells, often starting in a hand.'], ['Bulbar', 'Slurred speech, swallowing difficulty and tongue fasciculations.'], ['Spared', 'Sensation, eye movements, bladder and bowel control, and usually thinking.']],
    facts: { Cause: 'Progressive degeneration of motor neurons. About 5 to 10% are familial (SOD1 mutation).', Treatment: 'Riluzole (reduces glutamate toxicity) and edaravone slow the course. Death is usually from respiratory failure.' },
    pearl: 'Upper plus lower motor neuron signs with no sensory loss: ALS.',
    body: { m: { parts: { arm: 'b2', leg: 'b2', trunkU: 'b1' } } },
    vig: 'A 60-year-old has progressive weakness and wasting of the hand muscles with fasciculations, together with brisk reflexes and a Babinski sign in the legs. Sensation and bladder control are normal. Which lesion?' },
  { id: 'polio', name: 'Anterior horn disease (polio)', sub: 'Lower motor neuron only', sided: true, level: false, regions: ['ahI'],
    one: 'Anterior horn cells are destroyed. The muscles they supply go limp and shrink. Sensation and the other tracts are untouched.',
    signs: [['Motor', 'Flaccid weakness, wasting, fasciculations and absent reflexes in the muscles of the damaged segments, on the {s} side (poliovirus is asymmetric).'], ['Sensory', 'Normal.'], ['Babinski', 'Absent: this is a pure lower motor neuron lesion.'], ['History', 'A fever and meningeal illness comes first. Paralysis follows within days.']],
    facts: { Causes: 'Poliovirus (fecal-oral spread). In infants, spinal muscular atrophy (Werdnig-Hoffmann disease, SMN1 deletion: a floppy baby with tongue fasciculations).', Prevention: 'Vaccination. Treatment of SMA includes nusinersen and gene therapy.' },
    pearl: 'Flaccid, wasted, no sensory loss, no Babinski: anterior horn.',
    body: { m: { parts: { leg: 'i2' } } },
    vig: 'An unvaccinated child has a fever, then asymmetric flaccid weakness of the left leg with wasting, fasciculations and absent reflexes. Sensation is normal and there is no Babinski sign. Which lesion?' },
];

/* ---------------- brachial plexus ---------------- */
const NODE = {
  root5: [40, 36, 'C5'], root6: [40, 86, 'C6'], root7: [40, 136, 'C7'], root8: [40, 186, 'C8'], rootT1: [40, 236, 'T1'],
  upper: [150, 61, 'Upper trunk'], middle: [150, 136, 'Middle trunk'], lower: [150, 211, 'Lower trunk'],
  lateral: [305, 88, 'Lateral cord'], posterior: [305, 150, 'Posterior cord'], medial: [305, 212, 'Medial cord'],
  suprascap: [150, 14, 'Suprascapular'], longThor: [40, 290, 'Long thoracic'],
  nMC: [470, 30, 'Musculocutaneous'], nAx: [470, 90, 'Axillary'], nRad: [470, 150, 'Radial'], nMed: [470, 210, 'Median'], nUln: [470, 270, 'Ulnar'],
};
const EDGE = [['root5', 'upper'], ['root6', 'upper'], ['root7', 'middle'], ['root8', 'lower'], ['rootT1', 'lower'], ['upper', 'lateral'], ['middle', 'lateral'], ['upper', 'posterior'], ['middle', 'posterior'], ['lower', 'posterior'], ['lower', 'medial'],
  ['lateral', 'nMC'], ['lateral', 'nMed'], ['medial', 'nMed'], ['medial', 'nUln'], ['posterior', 'nAx'], ['posterior', 'nRad'], ['upper', 'suprascap'], ['root5', 'longThor'], ['root6', 'longThor'], ['root7', 'longThor']];
const PLEX = [
  { id: 'erb', name: 'Erb palsy', sub: 'Upper trunk, C5-C6', nodes: ['root5', 'root6', 'upper'],
    one: 'The upper trunk is stretched or torn when the head and shoulder are pulled apart.', mech: 'Shoulder dystocia at birth, a fall on the shoulder, a motorcycle crash.',
    signs: [['Posture', '"Waiter\'s tip": the arm hangs by the side, adducted and internally rotated, with the elbow extended and the forearm pronated.'], ['Muscles', 'Deltoid, supraspinatus, infraspinatus, biceps, brachialis and brachioradialis are weak.'], ['Sensory', 'Lateral arm and forearm.'], ['Reflex', 'Biceps and brachioradialis reflexes are lost.'], ['Newborn', 'Asymmetric Moro reflex.']],
    pearl: 'Erb is the Upper trunk: the arm hangs in the "waiter\'s tip" position (waiting for a tip).', vig: 'A newborn delivered after shoulder dystocia holds the right arm adducted, internally rotated and extended, with the forearm pronated and the palm facing backward. The Moro reflex is absent on that side. Which lesion?' },
  { id: 'klumpke', name: 'Klumpke palsy', sub: 'Lower trunk, C8-T1', nodes: ['root8', 'rootT1', 'lower'],
    one: 'The lower trunk is stretched when the arm is pulled upward or compressed from below.', mech: 'Grabbing a branch while falling, breech delivery with the arm pulled up, a Pancoast tumor, a cervical rib.',
    signs: [['Posture', 'Claw hand: the small muscles of the hand are weak, so the fingers are extended at the knuckles and flexed at the joints.'], ['Muscles', 'The intrinsic hand muscles (interossei, lumbricals, thenar and hypothenar muscles) and the wrist and finger flexors.'], ['Sensory', 'Medial arm, forearm and hand.'], ['Eye', 'Horner syndrome (ptosis, miosis, anhidrosis), because the T1 sympathetic fibers are involved.']],
    pearl: 'Klumpke = Lower trunk and a claw hand with Horner syndrome. Think of a Pancoast tumor in an older smoker.', vig: 'A man who grabbed a tree branch while falling has a claw hand, weak small hand muscles, numbness of the medial forearm, and a droopy left eyelid with a small left pupil. Which lesion?' },
  { id: 'longthoracic', name: 'Long thoracic nerve injury', sub: 'C5-C7 to serratus anterior', nodes: ['root5', 'root6', 'root7', 'longThor'],
    one: 'The nerve to serratus anterior runs along the chest wall and is easy to injure in surgery.', mech: 'Mastectomy or axillary lymph node dissection, a stab wound, a heavy blow to the side of the chest.',
    signs: [['Sign', 'A winged scapula: the medial border of the shoulder blade sticks out when the patient pushes the arm against a wall.'], ['Function', 'The arm cannot be raised above the horizontal (the serratus rotates the scapula upward).'], ['Sensory', 'None: it is a purely motor nerve.']],
    pearl: 'Serratus anterior holds the scapula against the ribs: when it fails the scapula wings.', vig: 'After a mastectomy with axillary node dissection a woman cannot lift her arm above shoulder height, and the medial border of her scapula sticks out when she pushes against a wall. Which injury?' },
  { id: 'suprascap', name: 'Suprascapular nerve injury', sub: 'Upper trunk branch', nodes: ['upper', 'suprascap'],
    one: 'A branch of the upper trunk that supplies the two rotator cuff muscles on the back of the scapula.', mech: 'Fracture or trauma at the suprascapular notch, a ganglion cyst, repetitive overhead use (volleyball).',
    signs: [['Muscles', 'Supraspinatus (starts abduction of the arm, the first 15 degrees) and infraspinatus (external rotation) are weak.'], ['Look', 'Wasting above and below the spine of the scapula.'], ['Sensory', 'Deep shoulder pain, but no cutaneous loss.']],
    pearl: 'Weak start of abduction plus weak external rotation without a sensory change is the suprascapular nerve.', vig: 'A volleyball player has deep shoulder pain, wasting above and below the spine of the scapula, trouble starting to abduct the arm and weak external rotation. There is no area of numbness. Which injury?' },
  { id: 'axillary', name: 'Axillary nerve injury', sub: 'Posterior cord, C5-C6', nodes: ['posterior', 'nAx'],
    one: 'The nerve winds around the surgical neck of the humerus, so a break or a dislocation there can injure it.', mech: 'Fracture of the surgical neck of the humerus, anterior dislocation of the shoulder, a crutch pressing in the armpit.',
    signs: [['Muscles', 'Deltoid (abduction from 15 to 90 degrees) and teres minor are weak. The deltoid wastes and the shoulder looks flat.'], ['Sensory', 'Loss over the lateral shoulder, a patch like a regimental badge.']],
    pearl: 'Deltoid plus a regimental badge patch of numbness: axillary nerve at the surgical neck.', vig: 'After a fall onto the shoulder with a fracture of the surgical neck of the humerus, a man cannot abduct his arm beyond 15 degrees. There is a patch of numbness over the lateral shoulder. Which nerve?' },
  { id: 'radial', name: 'Radial nerve injury', sub: 'Posterior cord, C5-T1', nodes: ['posterior', 'nRad'],
    one: 'The radial nerve supplies the extensors of the arm, wrist and fingers.', mech: 'Fracture of the shaft of the humerus (spiral groove), "Saturday night palsy" (arm hanging over a chair), a crutch in the armpit.',
    signs: [['Sign', 'Wrist drop: the wrist and fingers cannot be extended, so the hand hangs.'], ['Triceps', 'Spared in a lesion at the mid-humerus (the nerve to the triceps leaves above the groove). Weak in an armpit lesion.'], ['Sensory', 'Back of the hand and the first dorsal web space.']],
    pearl: 'Wrist drop with normal triceps: compression in the spiral groove (Saturday night palsy or a humeral shaft fracture).', vig: 'A man falls asleep with his arm hanging over the back of a chair. He wakes with a hand that hangs limp at the wrist, cannot extend his fingers and has numbness over the back of the hand. Triceps strength is normal. Which nerve?' },
  { id: 'mc', name: 'Musculocutaneous nerve injury', sub: 'Lateral cord, C5-C7', nodes: ['lateral', 'nMC'],
    one: 'The nerve to the front arm muscles. It is rarely injured alone.', mech: 'Shoulder trauma, anterior shoulder dislocation, weight lifting, compression at the coracobrachialis.',
    signs: [['Muscles', 'Biceps, brachialis and coracobrachialis: weak elbow flexion and forearm supination.'], ['Reflex', 'The biceps reflex is lost.'], ['Sensory', 'Lateral forearm (lateral antebrachial cutaneous nerve).']],
    pearl: 'Weak elbow flexion and supination with a numb lateral forearm.', vig: 'After a shoulder dislocation a man has weak elbow flexion and supination, a lost biceps reflex and numbness of the lateral forearm. Wrist and finger movements are normal. Which nerve?' },
  { id: 'median', name: 'Median nerve injury', sub: 'Lateral and medial cords, C6-T1', nodes: ['lateral', 'medial', 'nMed'],
    one: 'The nerve for the thumb and the first fingers. It is injured at the elbow or, much more often, at the wrist (carpal tunnel).', mech: 'Supracondylar fracture of the humerus (high). Carpal tunnel compression (low) in pregnancy, diabetes, hypothyroidism, rheumatoid arthritis and repetitive use.',
    signs: [['High lesion', '"Hand of benediction": when the patient tries to make a fist the index and middle fingers stay straight. Weak pronation and weak wrist flexion.'], ['Carpal tunnel', 'Thenar wasting, weak thumb abduction and opposition (the LOAF muscles: lumbricals 1 and 2, opponens pollicis, abductor pollicis brevis, flexor pollicis brevis).'], ['Sensory', 'Palmar side of the thumb, index, middle and half of the ring finger. Night-time tingling. Positive Tinel and Phalen tests.']],
    pearl: 'Thumb and the first fingers: median. At the wrist it is pure thenar weakness and sensory loss without pronation weakness.', vig: 'A pianist has night-time tingling in the thumb, index and middle fingers, thenar wasting and weak thumb opposition. Tapping over the wrist reproduces the tingling. Which nerve is compressed?' },
  { id: 'ulnar', name: 'Ulnar nerve injury', sub: 'Medial cord, C8-T1', nodes: ['medial', 'nUln'],
    one: 'The nerve behind the medial epicondyle (the "funny bone") and through the Guyon canal at the wrist.', mech: 'Fracture of the medial epicondyle, cubital tunnel compression, fracture of the hook of the hamate.',
    signs: [['Sign', 'Claw hand of the ring and little fingers, and loss of finger abduction and adduction (the interossei). Froment sign: the patient grips paper by bending the thumb tip.'], ['Sensory', 'The little finger and the medial half of the ring finger.'], ['Ulnar paradox', 'A lesion at the wrist causes a worse claw than one at the elbow, because at the elbow the flexor digitorum profundus to the ring and little fingers is also paralyzed, so the fingers cannot curl.']],
    pearl: 'Claw hand of the ring and little fingers, Froment sign, and numbness of the little finger: ulnar nerve.', vig: 'After a fracture of the medial epicondyle of the humerus a man cannot spread his fingers, has a claw deformity of the ring and little fingers, and numbness of the little finger. When he grips a piece of paper his thumb tip bends. Which nerve?' },
  { id: 'postcord', name: 'Posterior cord injury', sub: 'Axillary plus radial', nodes: ['posterior', 'nAx', 'nRad'],
    one: 'The posterior cord gives the axillary and the radial nerves, so a lesion in the armpit weakens both.', mech: 'Crutch palsy (a crutch pressing in the armpit), a humeral head dislocation.',
    signs: [['Muscles', 'Weak deltoid and teres minor (axillary), and weak triceps and wrist and finger extensors (radial). Wrist drop with a weak triceps.'], ['Sensory', 'Lateral shoulder and the back of the arm and hand.']],
    pearl: 'Wrist drop plus a weak deltoid and triceps points to the posterior cord, usually from a crutch.', vig: 'A man who has used crutches incorrectly for weeks has a weak deltoid, a weak triceps and wrist drop. Sensation is lost over the lateral shoulder and the back of the hand. Which lesion?' },
];

/* ---------------- state ---------------- */
const state = { mode: 'cord', id: 'brown', side: 'L', level: 'C' };
const LEVELS = [{ id: 'C', label: 'Cervical (C5)', y: 76, name: 'C5', parts: ['arm', 'trunkU', 'trunkL', 'leg'] }, { id: 'T', label: 'Thoracic (T6)', y: 110, name: 'T6', parts: ['trunkL', 'leg'] }, { id: 'L', label: 'Lumbar (L2)', y: 164, name: 'L2', parts: ['leg'] }];
const cordById = Object.fromEntries(CORD.map((c) => [c.id, c])), plexById = Object.fromEntries(PLEX.map((c) => [c.id, c]));

/* ---------------- drawing: cord cross-section ---------------- */
function cordSVG(entry, side) {
  const R = side === 'R', imgSide = R ? 'left' : 'right'; // patient's right is on the left of the picture
  const les = new Set(entry ? entry.regions : []);
  const half = imgSide === 'left' ? 'x="0" y="0" width="150" height="290"' : 'x="150" y="0" width="150" height="290"';
  const vh = imgSide === 'left' ? '<ellipse cx="100" cy="185" rx="34" ry="27"/>' : '<ellipse cx="200" cy="185" rx="34" ry="27"/>';
  const L = (cls, inner) => `<g class="lc-lesion">${inner}</g>`;
  let red = '';
  if (les.has('all')) red += '<ellipse cx="150" cy="145" rx="125" ry="105"/>';
  if (les.has('halfI')) red += `<g clip-path="url(#lcClip)"><rect ${half}/></g>`;
  if (les.has('ant')) red += '<g clip-path="url(#lcClip)"><rect x="0" y="140" width="300" height="150"/></g>';
  if (les.has('central')) red += '<circle cx="150" cy="140" r="36"/>';
  if (les.has('dc')) red += '<path d="M149 44 L128 50 L128 122 L149 122 Z M151 44 L172 50 L172 122 L151 122 Z"/>';
  if (les.has('cst')) red += '<ellipse cx="48" cy="128" rx="22" ry="34"/><ellipse cx="252" cy="128" rx="22" ry="34"/>';
  if (les.has('ah')) red += '<ellipse cx="100" cy="185" rx="34" ry="27"/><ellipse cx="200" cy="185" rx="34" ry="27"/>';
  if (les.has('ahI')) red += vh;
  return `<svg viewBox="0 0 300 296" class="lc-svg" role="img" aria-label="Cross-section of the spinal cord">
    <defs><clipPath id="lcClip"><ellipse cx="150" cy="145" rx="125" ry="105"/></clipPath></defs>
    <text class="lc-t" x="150" y="12" text-anchor="middle">posterior</text><text class="lc-t" x="150" y="292" text-anchor="middle">anterior</text>
    <text class="lc-t lc-t--lr" x="6" y="150">R</text><text class="lc-t lc-t--lr" x="294" y="150" text-anchor="end">L</text>
    <ellipse class="lc-wm" cx="150" cy="145" rx="125" ry="105"/>
    <path class="lc-dc" d="M149 44 L128 50 L128 122 L149 122 Z M151 44 L172 50 L172 122 L151 122 Z"/>
    <ellipse class="lc-cst" cx="48" cy="128" rx="22" ry="34"/><ellipse class="lc-cst" cx="252" cy="128" rx="22" ry="34"/>
    <ellipse class="lc-spt" cx="52" cy="186" rx="22" ry="26"/><ellipse class="lc-spt" cx="248" cy="186" rx="22" ry="26"/>
    <g class="lc-gm"><rect x="105" y="128" width="90" height="34" rx="14"/><ellipse cx="112" cy="92" rx="15" ry="40" transform="rotate(-18 112 92)"/><ellipse cx="188" cy="92" rx="15" ry="40" transform="rotate(18 188 92)"/><ellipse cx="100" cy="185" rx="34" ry="27"/><ellipse cx="200" cy="185" rx="34" ry="27"/></g>
    <circle class="lc-canal" cx="150" cy="145" r="4"/>
    ${red ? `<g class="lc-lesion">${red}</g>` : ''}
    <text class="lc-t" x="150" y="38" text-anchor="middle" style="fill:#fff">dorsal columns</text>
  </svg>`;
}

/* ---------------- drawing: body map ---------------- */
const BP = {
  'trunkU-R': 'M82 70 H110 V115 H72 V80 Q72 70 82 70 Z', 'trunkU-L': 'M138 70 H110 V115 H148 V80 Q148 70 138 70 Z',
  'trunkL-R': 'M72 115 H110 V160 H80 Q72 160 72 152 Z', 'trunkL-L': 'M148 115 H110 V160 H140 Q148 160 148 152 Z',
  'arm-R': 'M42 76 Q42 70 48 70 H62 Q68 70 68 76 V176 Q68 190 55 190 Q42 190 42 176 Z', 'arm-L': 'M178 76 Q178 70 172 70 H158 Q152 70 152 76 V176 Q152 190 165 190 Q178 190 178 176 Z',
  'leg-R': 'M78 166 H108 V266 Q108 280 94 280 Q80 280 78 266 Z', 'leg-L': 'M142 166 H112 V266 Q112 280 126 280 Q140 280 142 266 Z',
};
function bodySVG(entry, side, level) {
  const lv = LEVELS.find((l) => l.id === level), opp = side === 'L' ? 'R' : 'L';
  const sidesOf = (k) => (k === 'b' ? ['R', 'L'] : [k === 'c' ? opp : side]);
  let marks = '';
  if (entry) {
    const layers = [['m', 'lc-m'], ['v', 'lc-v'], ['p', 'lc-p']];
    layers.forEach(([key, cls]) => {
      const spec = entry.body[key]; if (!spec) return;
      const apply = (part, code) => { const lvl = +code.slice(1) || 2; sidesOf(code[0]).forEach((sd) => { const d = BP[`${part}-${sd}`]; if (d) marks += `<path d="${d}" class="${cls}" style="opacity:${lvl === 2 ? 0.85 : 0.45}"/>`; }); };
      if (spec.below) lv.parts.forEach((part) => apply(part, spec.below + '2'));
      else Object.entries(spec.parts).forEach(([part, code]) => apply(part, code));
    });
    if (entry.body.band && entry.level) sidesOf(entry.body.band).forEach((sd) => { marks += `<rect class="lc-band" x="${sd === 'R' ? 72 : 110}" y="${lv.y - 3}" width="38" height="7" rx="2"/>`; });
  }
  const base = Object.values(BP).map((d) => `<path d="${d}" class="lc-part"/>`).join('');
  const line = entry && entry.level ? `<line class="lc-level" x1="30" y1="${lv.y}" x2="190" y2="${lv.y}"/><text class="lc-t" x="192" y="${lv.y + 4}">${lv.name}</text>` : '';
  return `<svg viewBox="0 0 220 300" class="lc-svg lc-svg--body" role="img" aria-label="Body map of weakness and sensory loss">
    <defs><pattern id="lcHatchV" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="7" stroke="var(--uw-blue-500)" stroke-width="3"/></pattern><pattern id="lcHatchP" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(-45)"><line x1="0" y1="0" x2="0" y2="7" stroke="var(--uw-warning-500)" stroke-width="3"/></pattern></defs>
    <circle class="lc-part" cx="110" cy="34" r="22"/><rect class="lc-part" x="100" y="56" width="20" height="14" rx="3"/>${base}${marks}${line}
    <text class="lc-t" x="8" y="296">Patient's right</text><text class="lc-t" x="212" y="296" text-anchor="end">left</text>
  </svg>`;
}

/* ---------------- drawing: brachial plexus ---------------- */
function plexSVG(entry) {
  const on = new Set(entry ? entry.nodes : []);
  const edges = EDGE.map(([a, b]) => `<path class="px-edge${on.has(a) && on.has(b) ? ' is-on' : ''}" d="M ${NODE[a][0]} ${NODE[a][1]} C ${(NODE[a][0] + NODE[b][0]) / 2} ${NODE[a][1]}, ${(NODE[a][0] + NODE[b][0]) / 2} ${NODE[b][1]}, ${NODE[b][0]} ${NODE[b][1]}"/>`).join('');
  const nodes = Object.entries(NODE).map(([id, [x, y, t]]) => {
    const w = id.startsWith('root') ? 34 : t.length * 7 + 22, isOn = on.has(id);
    const anchorX = id.startsWith('n') ? x - w / 2 : x - w / 2;
    return `<g class="px-node${isOn ? ' is-on' : ''}" data-node="${id}"><rect x="${anchorX}" y="${y - 14}" width="${w}" height="28" rx="14"/><text x="${x}" y="${y + 4}" text-anchor="middle">${t}</text></g>`;
  }).join('');
  return `<svg viewBox="0 0 540 320" class="px-svg" role="img" aria-label="Brachial plexus diagram">
    <text class="lc-t" x="40" y="12" text-anchor="middle">Roots</text><text class="lc-t" x="305" y="46" text-anchor="middle">Cords</text><text class="lc-t" x="470" y="8" text-anchor="middle">Terminal nerves</text>
    ${edges}${nodes}</svg>`;
}
const NODE_INJURY = { root5: 'erb', root6: 'erb', upper: 'erb', root7: 'longthoracic', root8: 'klumpke', rootT1: 'klumpke', lower: 'klumpke', lateral: 'mc', posterior: 'postcord', medial: 'ulnar', suprascap: 'suprascap', longThor: 'longthoracic', nMC: 'mc', nAx: 'axillary', nRad: 'radial', nMed: 'median', nUln: 'ulnar' };
const nodeToInjury = (node) => plexById[NODE_INJURY[node]] || null;

/* ---------------- render ---------------- */
function renderList() {
  const list = state.mode === 'cord' ? CORD : PLEX;
  $('#listTitle').textContent = state.mode === 'cord' ? 'Syndrome' : 'Injury';
  $('#list').innerHTML = list.map((c) => `<button class="hl-mi" data-id="${c.id}" aria-pressed="false"><span class="hl-mi__dot" aria-hidden="true"></span><span class="hl-mi__name">${c.name}</span><span class="hl-mi__art">${c.sub}</span></button>`).join('');
}

function render() {
  const cord = state.mode === 'cord', e = cord ? cordById[state.id] : plexById[state.id];
  $('#cordCtl').hidden = !cord; $('#cordVis').hidden = !cord; $('#plexVis').hidden = cord;
  $$('[data-id]').forEach((b) => { const on = b.dataset.id === state.id; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  $$('[data-mode]').forEach((b) => b.setAttribute('aria-selected', b.dataset.mode === state.mode));
  const side = e && e.sided !== false && cord ? state.side : cord ? state.side : null;
  const sd = cord && e.sided ? state.side : cord ? state.side : null;
  if (cord) {
    $$('[data-side]').forEach((b) => { b.setAttribute('aria-checked', b.dataset.side === state.side); b.classList.toggle('is-off', !e.sided); });
    $$('[data-chip]').forEach((b) => { b.classList.toggle('is-on', b.dataset.chip === state.level); b.setAttribute('aria-pressed', b.dataset.chip === state.level); b.disabled = !e.level; });
    $('#cordSvg').innerHTML = cordSVG(e, state.side);
    $('#bodySvg').innerHTML = bodySVG(e, state.side, state.level);
    $('#visCap').innerHTML = e.sided ? `Lesion on the <b>${state.side === 'L' ? 'left' : 'right'}</b> (patient's ${state.side === 'L' ? 'left' : 'right'} is on the ${state.side === 'L' ? 'right' : 'left'} of the diagram). Red marks the damaged part of the cord.` : 'Red marks the damaged part of the cord. The signs are on both sides.';
    $('#bedTitle').textContent = 'Which tract carries what';
    $('#bedTable').innerHTML = `<thead><tr><th scope="col">Syndrome</th><th scope="col">Motor</th><th scope="col">Vibration and position</th><th scope="col">Pain and temperature</th></tr></thead><tbody>${[['Brown-Sequard', 'Same side', 'Same side', 'Opposite side'], ['Anterior cord', 'Both sides', 'Spared', 'Both sides'], ['Central cord', 'Arms more than legs', 'Spared', 'Cape distribution'], ['Dorsal columns', 'Normal', 'Lost', 'Normal'], ['Subacute combined', 'Spastic, both sides', 'Lost', 'Normal'], ['ALS', 'UMN plus LMN', 'Normal', 'Normal']].map((r) => `<tr><th scope="row">${r[0]}</th><td>${r[1]}</td><td>${r[2]}</td><td>${r[3]}</td></tr>`).join('')}</tbody>`;
    const lv = LEVELS.find((l) => l.id === state.level);
    $('#panel').innerHTML = `
      <p class="hl-p__kind">${e.sub}${e.sided ? ` · ${state.side === 'L' ? 'Left' : 'Right'} side` : ''}${e.level ? ` · ${lv.name}` : ''}</p><h2 class="hl-p__name">${e.name}</h2><p class="hl-p__one">${fill(e.one, state.side)}</p>
      <h3 class="hl-p__h">What the patient shows</h3><dl class="hl-facts">${e.signs.map(([k, v]) => `<div class="hl-fact"><dt>${fill(k, state.side)}</dt><dd>${fill(v, state.side)}</dd></div>`).join('')}</dl>
      <dl class="hl-facts">${Object.entries(e.facts).map(([k, v]) => `<div class="hl-fact"><dt>${k}</dt><dd>${v}</dd></div>`).join('')}</dl>
      <div class="hl-pearl"><strong>Remember</strong>${e.pearl}</div>`;
  } else {
    $('#plexSvg').innerHTML = plexSVG(e);
    $('#visCap').innerHTML = `<b>${e.name}</b> is marked in red. Click any part of the plexus to see the injury that damages it.`;
    $('#bedTitle').textContent = 'Which injury gives which sign';
    $('#bedTable').innerHTML = `<thead><tr><th scope="col">Sign</th><th scope="col">Injury</th></tr></thead><tbody>${[['Waiter\'s tip', 'Erb palsy (C5-C6)'], ['Claw hand with Horner syndrome', 'Klumpke palsy (C8-T1)'], ['Winged scapula', 'Long thoracic nerve'], ['Wrist drop', 'Radial nerve'], ['Hand of benediction, thenar wasting', 'Median nerve'], ['Claw hand of ring and little fingers, Froment sign', 'Ulnar nerve'], ['Lateral shoulder numbness, deltoid weak', 'Axillary nerve']].map((r) => `<tr><th scope="row">${r[0]}</th><td>${r[1]}</td></tr>`).join('')}</tbody>`;
    $('#panel').innerHTML = `
      <p class="hl-p__kind">${e.sub}</p><h2 class="hl-p__name">${e.name}</h2><p class="hl-p__one">${e.one}</p>
      <dl class="hl-facts"><div class="hl-fact"><dt>How</dt><dd>${e.mech}</dd></div></dl>
      <h3 class="hl-p__h">What the patient shows</h3><dl class="hl-facts">${e.signs.map(([k, v]) => `<div class="hl-fact"><dt>${k}</dt><dd>${v}</dd></div>`).join('')}</dl>
      <div class="hl-pearl"><strong>Remember</strong>${e.pearl}</div>`;
  }
  $('#panel').scrollTop = 0;
}

/* ---------------- wiring ---------------- */
function setMode(m) { state.mode = m; state.id = m === 'cord' ? 'brown' : 'erb'; renderList(); render(); }
document.addEventListener('click', (ev) => {
  const t = ev.target.closest('button, .px-node');
  if (!t) return;
  if (t.dataset.mode) setMode(t.dataset.mode);
  else if (t.dataset.id) { state.id = t.dataset.id; render(); }
  else if (t.dataset.side) { if (t.classList.contains('is-off')) return; state.side = t.dataset.side; render(); }
  else if (t.dataset.chip) { state.level = t.dataset.chip; render(); }
  else if (t.dataset.node) { const inj = nodeToInjury(t.dataset.node); if (inj) { state.id = inj.id; render(); } }
});

/* level chips */
$('#levels').innerHTML = LEVELS.map((l) => `<button class="hl-chip" data-chip="${l.id}" aria-pressed="false">${l.label}</button>`).join('');

/* ---------------- quiz ---------------- */
const ALL = CORD.map((c) => ({ id: c.id, label: c.name, mode: 'cord' })).concat(PLEX.map((c) => ({ id: c.id, label: c.name, mode: 'plexus' })));
const NEAR = { brown: ['anterior', 'central', 'complete'], anterior: ['brown', 'dorsal', 'complete'], central: ['brown', 'anterior', 'dorsal'], dorsal: ['scd', 'brown', 'als'], scd: ['dorsal', 'als', 'anterior'], als: ['polio', 'scd', 'central'], polio: ['als', 'scd', 'central'], complete: ['brown', 'anterior', 'central'],
  erb: ['klumpke', 'axillary', 'suprascap'], klumpke: ['erb', 'ulnar', 'median'], longthoracic: ['suprascap', 'axillary', 'erb'], suprascap: ['axillary', 'erb', 'longthoracic'], axillary: ['postcord', 'suprascap', 'radial'], radial: ['postcord', 'median', 'ulnar'], mc: ['erb', 'median', 'radial'], median: ['ulnar', 'radial', 'klumpke'], ulnar: ['median', 'klumpke', 'radial'], postcord: ['radial', 'axillary', 'erb'] };
const quizItems = CORD.concat(PLEX).filter((c) => c.vig).map((c) => ({ text: c.vig, correct: c.id, near: NEAR[c.id], explain: c.pearl, go: c.id }));
const goTo = (id) => { state.mode = cordById[id] ? 'cord' : 'plexus'; state.id = id; renderList(); render(); $('#app').scrollIntoView({ behavior: 'smooth', block: 'start' }); };

renderList(); render(); icons();
createQuiz({ items: quizItems, pool: ALL.map(({ id, label }) => ({ id, label })), ids: { text: 'qzText', opts: 'qzOpts', fb: 'qzFb', score: 'qzScore', next: 'qzNext' }, onGo: goTo });
if (new URLSearchParams(location.search).has('dev')) window.__ll = { state, render, CORD, PLEX };
