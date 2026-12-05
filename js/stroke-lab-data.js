/* ============================================================
   USMLE Wise: Stroke Lab data (/stroke-lab)
   One table drives everything: each entry names the artery, the
   territories that die (the 3D brain), the deficits (the panel, the
   body map and the visual-field chart) and the quiz vignettes.

   Text tokens: {s} = the side of the blocked artery, {o} = the opposite
   side ({S} and {O} capitalised). Signs marked dom:true show for a LEFT
   lesion only (language-dominant hemisphere), nd:true for a RIGHT lesion.

   Body-map codes: 'c2' = contralateral, strong; 'c1' = contralateral,
   mild or variable; 'i' = ipsilateral; 'b' = both sides.
   Layers: m = weakness, s = sensory loss, a = ataxia.
   ============================================================ */

export const DOMINANCE_NOTE = 'The left hemisphere runs language in about 95% of right-handed people and about 70% of left-handed people. This lab assumes a left-dominant patient.';

export const GROUPS = [
  { id: 'ant', name: 'Anterior circulation', sub: 'Internal carotid system' },
  { id: 'post', name: 'Posterior circulation', sub: 'Vertebrobasilar system' },
  { id: 'link', name: 'Connecting arteries', sub: 'Collaterals and aneurysm sites' },
];

export const ENTRIES = [
  /* ---------------- ANTERIOR ---------------- */
  {
    id: 'ica', group: 'ant', paired: true, name: 'Internal carotid artery', short: 'Internal carotid (ICA)',
    kind: 'Carotid system',
    occl: ['ICA', 0.86], reg: ['aca', 'mcas', 'mcai', 'lentiform', 'caudate', 'icAnt', 'icPost', 'optic'], view: 'lat',
    one: 'The internal carotid is blocked just before it splits into the middle and anterior cerebral arteries. How much brain dies depends on how well the circle of Willis can bring blood from the other side.',
    signs: [
      { g: 'Eye', t: 'Brief painless loss of vision in the {s} eye, like a curtain coming down (amaurosis fugax), often days before the stroke.' },
      { g: 'Weakness', t: 'Weakness of the {o} face, arm and leg (the leg too if the anterior cerebral artery territory is lost).' },
      { g: 'Sensation', t: 'Numbness of the {o} face, arm and leg.' },
      { g: 'Vision', t: 'Loss of the {o} half of the visual field in both eyes (homonymous hemianopia).' },
      { g: 'Language', t: 'Severe aphasia, often global (cannot speak or understand).', dom: true },
      { g: 'Attention', t: 'Neglect of the {o} side of space, denial of illness.', nd: true },
      { g: 'Eyes', t: 'Both eyes drift toward the {s} side, toward the damaged hemisphere.' },
    ],
    facts: {
      Supplies: 'Through its branches: the ophthalmic artery (retina), anterior choroidal artery, posterior communicating artery, then the middle and anterior cerebral arteries.',
      'Why it varies': 'Flow can cross through the anterior communicating artery (from the other carotid) and the posterior communicating artery (from the basilar). In roughly half of people the circle is incomplete, and the stroke is large.',
      'Usual cause': 'Atherosclerotic plaque at the carotid bifurcation in the neck, which blocks the artery or throws emboli. In young patients, dissection.',
    },
    points: [
      'Amaurosis fugax is an embolus to the ophthalmic artery, the first branch of the ICA. It is on the same side as the carotid.',
      'Symptomatic carotid stenosis of 70% or more is treated with endarterectomy (or stenting in selected patients).',
      'Carotid dissection after neck trauma or manipulation: neck pain with a partial Horner syndrome (ptosis and miosis, but the face still sweats).',
      'Listen for a carotid bruit and image the neck vessels in any patient with a carotid-territory stroke.',
    ],
    pearl: '<strong>Eye first, then brain</strong>Transient loss of vision in one eye followed by weakness and aphasia on the opposite side points to a carotid source on the side of the blind eye.',
    body: { m: { face: 'c2', arm: 'c2', leg: 'c2' }, s: { face: 'c2', arm: 'c2', leg: 'c2' } },
    vf: { type: 'hemi', side: 'c' },
    near: ['mca1', 'aca', 'acha'],
    vig: [{ side: 'L', text: 'A 68-year-old man had a few minutes of vision loss in his left eye, like a curtain falling, last week. Today he has right arm and face weakness, cannot speak, and does not follow commands. Which artery is blocked?' }],
  },
  {
    id: 'aca', group: 'ant', paired: true, name: 'Anterior cerebral artery', short: 'Anterior cerebral (ACA)',
    kind: 'Carotid system',
    occl: ['ACA', 0.62], reg: ['aca'], view: 'med',
    one: 'The anterior cerebral artery arches over the corpus callosum and feeds the inner (medial) surface of the frontal and parietal lobes. The leg area of the motor and sensory cortex lives there.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} leg, more than the arm. The face and hand are mostly spared.' },
      { g: 'Sensation', t: 'Numbness of the {o} leg, more than the arm.' },
      { g: 'Behavior', t: 'Abulia (lack of drive), apathy, slowed thinking.' },
      { g: 'Bladder', t: 'Urinary incontinence (paracentral lobule).' },
      { g: 'Reflexes', t: 'Grasp and suck reflexes return (frontal release signs). Gait is "magnetic": the feet stick to the floor.' },
      { g: 'Language', t: 'Little spontaneous speech with repetition spared (transcortical motor aphasia).', dom: true },
      { g: 'Other', t: 'Alien hand or apraxia of the left hand if the front of the corpus callosum is involved.' },
    ],
    facts: {
      Supplies: 'Medial frontal and parietal lobes, a strip about 2 cm wide along the top of the convexity, the medial orbitofrontal cortex, and the front four-fifths of the corpus callosum.',
      'Usual cause': 'An embolus from the heart or from a carotid plaque. A1 occlusion is usually silent because the other ACA fills both sides through the anterior communicating artery.',
      'Tell apart': 'Leg worse than arm points to the ACA. Face and arm worse than leg points to the MCA.',
    },
    points: [
      'The recurrent artery of Heubner (from A1 or A2) feeds the head of the caudate and the anterior limb of the internal capsule. Blocking it causes {o} face and arm weakness with dysarthria.',
      'Both ACAs together: akinetic mutism (awake but silent and still) and weakness of both legs.',
      'After a ruptured anterior communicating aneurysm, vasospasm 3 to 14 days later can infarct both ACA territories.',
    ],
    pearl: '<strong>The homunculus is folded</strong>The leg sits on the medial surface, so the ACA takes the leg. The face and hand are on the lateral convexity, so the MCA takes those.',
    body: { m: { arm: 'c1', leg: 'c2' }, s: { arm: 'c1', leg: 'c2' } },
    vf: null,
    near: ['mca2s', 'lsa', 'pca'],
    vig: [{ side: 'R', text: 'A 60-year-old woman with atrial fibrillation suddenly has weakness of her left leg, much worse than her left arm. Her face is normal. Over the next day she becomes apathetic and is incontinent of urine. Which artery is blocked?' }],
  },
  {
    id: 'mca1', group: 'ant', paired: true, name: 'Middle cerebral artery, stem (M1)', short: 'Middle cerebral, stem (M1)',
    kind: 'Carotid system',
    occl: ['MCA1', 0.55], reg: ['mcas', 'mcai', 'lentiform', 'caudate', 'icPost'], view: 'lat',
    one: 'The most commonly blocked cerebral artery. Blocking the M1 stem takes the whole lateral surface of the hemisphere and the deep basal ganglia and internal capsule with it.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} face and arm, more than the leg. The forehead is spared (upper motor neuron).' },
      { g: 'Sensation', t: 'Numbness of the {o} face and arm, more than the leg.' },
      { g: 'Vision', t: 'Loss of the {o} half of the visual field in both eyes (homonymous hemianopia).' },
      { g: 'Eyes', t: 'Both eyes drift toward the {s} side: they look at the stroke and away from the weak side.' },
      { g: 'Language', t: 'Global aphasia: cannot speak and cannot understand.', dom: true },
      { g: 'Attention', t: 'Neglect of the {o} side of space, denial of the weakness (anosognosia), flat speech tone, trouble drawing and dressing.', nd: true },
    ],
    facts: {
      Supplies: 'The lateral frontal, parietal and temporal lobes and the insula. Deep: putamen, lateral globus pallidus, body of the caudate and the posterior limb of the internal capsule (through the lenticulostriate branches).',
      'Usual cause': 'An embolus from the heart (atrial fibrillation) or from a carotid plaque. A clot in the artery shows as a "hyperdense MCA" on CT.',
      'Tell apart': 'Add a visual field cut to face and arm weakness: that is M1. Without a field cut: superior division. Without weakness: inferior division.',
    },
    points: [
      'Malignant MCA infarct: massive swelling over days 2 to 5, midline shift and herniation. Decompressive hemicraniectomy can save life in selected patients, especially those under about 60.',
      'Face weakness from a hemispheric stroke spares the forehead, because the upper face has input from both hemispheres.',
      'The same artery supplies Broca and Wernicke areas on the dominant side, so M1 causes both.',
    ],
    pearl: '<strong>Face and arm, plus a cortical sign</strong>Face and arm worse than leg, plus aphasia (left) or neglect (right), plus eyes deviated toward the lesion is the MCA until proven otherwise.',
    body: { m: { face: 'c2', arm: 'c2', leg: 'c1' }, s: { face: 'c2', arm: 'c2', leg: 'c1' } },
    vf: { type: 'hemi', side: 'c' },
    near: ['mca2s', 'mca2i', 'lsa'],
    vig: [
      { side: 'L', text: 'A 72-year-old man with atrial fibrillation off anticoagulation suddenly has right face and arm weakness. He cannot speak and does not follow commands. His eyes are deviated to the left and he has a right homonymous hemianopia. Which artery is blocked?' },
    ],
  },
  {
    id: 'mca2s', group: 'ant', paired: true, name: 'Middle cerebral artery, superior division', short: 'MCA superior division',
    kind: 'Carotid system',
    occl: ['MCA2S', 0.5], reg: ['mcas'], view: 'lat',
    one: 'The superior division feeds the lateral frontal lobe and the front of the parietal lobe: the motor and sensory strip for the face and arm, the frontal eye field, and Broca area on the dominant side.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} face and arm. The leg is mostly spared.' },
      { g: 'Sensation', t: 'Mild numbness of the {o} face and arm.' },
      { g: 'Language', t: 'Broca (expressive) aphasia: slow, effortful, telegraphic speech. Comprehension is intact. Repetition is poor. The patient knows the problem and is frustrated.', dom: true },
      { g: 'Speech', t: 'Flat, monotone speech (motor aprosodia).', nd: true },
      { g: 'Eyes', t: 'Both eyes drift toward the {s} side.' },
      { g: 'Vision', t: 'Visual fields are full.' },
    ],
    facts: {
      Supplies: 'Lateral prefrontal cortex, the precentral and postcentral gyri (face and arm), the frontal eye field and, on the left, Broca area in the inferior frontal gyrus.',
      'Usual cause': 'An embolus that travels past the M1 stem into one of its two main branches.',
      'Tell apart': 'Weakness and slow speech with intact understanding and no field cut. A field cut means M1 instead.',
    },
    points: [
      'Broca aphasia: nonfluent, comprehension intact, repetition impaired. Conduction aphasia: fluent, comprehension intact, repetition impaired (arcuate fasciculus).',
      'Transcortical motor aphasia (ACA territory) looks like Broca aphasia but repetition is spared.',
    ],
    pearl: '<strong>Knows what to say, cannot say it</strong>A patient who understands every question, struggles to answer in two-word phrases and has a weak face and arm has a left superior division infarct.',
    body: { m: { face: 'c2', arm: 'c2' }, s: { face: 'c1', arm: 'c1' } },
    vf: null,
    near: ['mca1', 'mca2i', 'aca'],
    vig: [{ side: 'L', text: 'A 64-year-old man has right face and arm weakness. He answers slowly in short phrases such as "want... water... hand". He follows every command correctly and gets visibly frustrated. His visual fields are full. Which artery is blocked?' }],
  },
  {
    id: 'mca2i', group: 'ant', paired: true, name: 'Middle cerebral artery, inferior division', short: 'MCA inferior division',
    kind: 'Carotid system',
    occl: ['MCA2I', 0.5], reg: ['mcai'], view: 'lat',
    one: 'The inferior division feeds the lateral temporal lobe and the back of the parietal lobe: Wernicke area, the angular gyrus and the optic radiations. Strength is mostly normal.',
    signs: [
      { g: 'Language', t: 'Wernicke (receptive) aphasia: fluent, empty speech full of wrong words, poor comprehension and poor repetition. The patient is often unaware of the problem.', dom: true },
      { g: 'Parietal', t: 'Gerstmann syndrome (angular gyrus): agraphia, acalculia, finger agnosia and right-left confusion.', dom: true },
      { g: 'Attention', t: 'Neglect of the {o} side of space and denial of illness. The patient may not draw the {o} half of a clock.', nd: true },
      { g: 'Vision', t: 'Loss of part or all of the {o} visual field in both eyes (a quadrant, or the whole half).' },
      { g: 'Weakness', t: 'Little or none: the motor strip is spared.' },
      { g: 'Sensation', t: 'Trouble recognizing objects by touch or numbers drawn on the {o} hand (parietal cortex).' },
    ],
    facts: {
      Supplies: 'The lateral temporal lobe, the supramarginal and angular gyri and the posterior parietal cortex.',
      'Usual cause': 'An embolus, usually from the heart.',
      'Tell apart': 'Fluent nonsense and a field cut with no weakness. Patients are often mistaken for being confused or psychotic.',
    },
    points: [
      'The optic radiations run through the territory. Temporal fibers (Meyer loop) give a superior quadrantanopia ("pie in the sky"). Parietal fibers (Baum loop) give an inferior one ("pie on the floor").',
      'Wernicke area is the posterior superior temporal gyrus of the dominant hemisphere.',
    ],
    pearl: '<strong>Strong but not making sense</strong>A fluent patient who cannot follow commands, has a visual field cut and no weakness has a left inferior division infarct. On the right, the same artery gives neglect.',
    body: { s: { arm: 'c1' } },
    vf: { type: 'hemi', side: 'c', note: 'Often only a quadrant' },
    near: ['mca2s', 'mca1', 'pca'],
    vig: [
      { side: 'L', text: 'A 70-year-old woman talks fluently and quickly, but her sentences are full of made-up words and make no sense. She cannot follow even simple commands. She has no weakness. She has a right homonymous superior quadrantanopia. Which artery is blocked?' },
      { side: 'R', text: 'A 66-year-old man has no weakness but ignores everything on his left. He eats only the right half of his plate and insists he is fine. He has a left homonymous hemianopia. Which artery is most likely blocked?' },
    ],
  },
  {
    id: 'lsa', group: 'ant', paired: true, name: 'Lenticulostriate arteries (lacunar stroke)', short: 'Lenticulostriates (lacunar)',
    kind: 'Carotid system, small vessel',
    occl: ['LSA', 0.55], reg: ['lentiform', 'caudate', 'icPost'], view: 'lat',
    one: 'Tiny end arteries rise off the M1 stem and dive into the basal ganglia and internal capsule. Long-standing high blood pressure and diabetes block them, causing a small deep infarct (a lacune) with no cortical signs.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} face, arm and leg, all equally (pure motor stroke). The motor fibers are packed tightly in the posterior limb of the internal capsule.' },
      { g: 'Sensation', t: 'Normal.' },
      { g: 'Cortical signs', t: 'None: no aphasia, no neglect, no visual field cut.' },
    ],
    facts: {
      Supplies: 'Putamen, globus pallidus, the body of the caudate and the posterior limb of the internal capsule.',
      'Usual cause': 'Lipohyalinosis from chronic hypertension and diabetes. Not an embolus.',
      'Tell apart': 'Equal face, arm and leg weakness without aphasia, neglect or a field cut. The cortex is not involved.',
    },
    points: [
      'The common lacunar syndromes: pure motor (internal capsule or pons), pure sensory (thalamus), ataxic hemiparesis (pons or internal capsule), dysarthria with a clumsy hand (pons).',
      'The same vessels bleed in hypertensive hemorrhage, from Charcot-Bouchard microaneurysms. The putamen is the most common site.',
      'Control of blood pressure and glucose is the main prevention.',
    ],
    pearl: '<strong>Arm, leg and face together</strong>In the cortex the body is spread out, so strokes hit one part. In the internal capsule it is squeezed together, so a tiny lesion weakens the whole side.',
    body: { m: { face: 'c2', arm: 'c2', leg: 'c2' } },
    vf: null,
    near: ['acha', 'mca1', 'aca'],
    vig: [{ side: 'L', text: 'A 58-year-old man with 20 years of poorly controlled hypertension and diabetes wakes with weakness of the right face, arm and leg, equally severe. Sensation, speech and vision are normal. Which vessels are most likely blocked?' }],
  },
  {
    id: 'acha', group: 'ant', paired: true, name: 'Anterior choroidal artery', short: 'Anterior choroidal',
    kind: 'Carotid system, small vessel',
    occl: ['ACHA', 0.55], reg: ['icPost', 'optic'], view: 'lat',
    one: 'A thin branch of the internal carotid that runs back along the optic tract. It feeds the back of the internal capsule and the optic tract and lateral geniculate body.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} face, arm and leg (posterior limb of the internal capsule).' },
      { g: 'Sensation', t: 'Loss of feeling on the {o} side of the body (sensory fibers on their way to the cortex).' },
      { g: 'Vision', t: 'Loss of the {o} half of the visual field in both eyes (optic tract and lateral geniculate body).' },
    ],
    facts: {
      Supplies: 'Posterior limb of the internal capsule (back part), optic tract, lateral geniculate body, medial globus pallidus and choroid plexus of the temporal horn.',
      'Usual cause': 'Small vessel disease or embolus. The artery is long and thin, so it is easily blocked.',
      'Tell apart': 'The classic triad of {o} hemiparesis, hemisensory loss and hemianopia, with no aphasia or neglect. The field cut separates it from a lacunar stroke.',
    },
    points: [
      'It leaves the internal carotid just beyond the posterior communicating artery.',
      'A lacunar stroke never causes a visual field cut. If there is one, think anterior choroidal or a cortical territory.',
    ],
    pearl: '<strong>Triad with no cortex</strong>Hemiparesis, hemisensory loss and hemianopia on one side with intact language and attention: the internal capsule and optic tract are damaged together.',
    body: { m: { face: 'c2', arm: 'c2', leg: 'c2' }, s: { face: 'c2', arm: 'c2', leg: 'c2' } },
    vf: { type: 'hemi', side: 'c' },
    near: ['lsa', 'mca1', 'pca'],
    vig: [{ side: 'R', text: 'A 62-year-old man suddenly has left face, arm and leg weakness, loss of feeling on the whole left side, and a left homonymous hemianopia. His speech is normal and he attends to both sides. Which artery is blocked?' }],
  },

  /* ---------------- CONNECTING ---------------- */
  {
    id: 'acom', group: 'link', paired: false, name: 'Anterior communicating artery', short: 'Anterior communicating (ACom)',
    kind: 'Collateral channel',
    occl: ['ACOM', 0.5], reg: [], view: 'base', noInfarct: true,
    one: 'A short bridge between the two anterior cerebral arteries. Blocking it rarely causes a stroke. Its importance is as a collateral channel and as the most common site of berry aneurysms.',
    signs: [
      { g: 'If blocked', t: 'Usually nothing. Each ACA still has its own supply from its own carotid.' },
      { g: 'If it bleeds', t: 'Sudden "worst headache of my life" (thunderclap), neck stiffness, vomiting, brief loss of consciousness. Blood fills the subarachnoid space.' },
      { g: 'Vision', t: 'A large aneurysm can press on the optic chiasm from above and cause bitemporal visual loss.' },
    ],
    facts: {
      Role: 'Lets blood cross to the other side when one internal carotid or A1 segment is blocked.',
      'Aneurysm': 'The most common site of berry (saccular) aneurysm. Next come the posterior communicating artery and the MCA bifurcation.',
      'Risk factors': 'High blood pressure, smoking, polycystic kidney disease, Ehlers-Danlos syndrome, coarctation of the aorta and a family history.',
    },
    points: [
      'Subarachnoid hemorrhage: noncontrast CT first. If the CT is negative and suspicion remains, lumbar puncture for xanthochromia.',
      'Delayed vasospasm (days 3 to 14) can infarct both ACA territories. Nimodipine reduces the risk of poor outcome.',
      'Other complications: rebleeding, hydrocephalus, hyponatremia.',
    ],
    pearl: '<strong>A bypass, not a territory</strong>No infarct is drawn here, because blocking the ACom changes nothing in most people. Remember it as the bypass between the two carotid systems.',
    body: null, vf: null,
    near: ['pcom', 'aca', 'ica'],
    vig: [{ side: null, text: 'A 45-year-old woman with polycystic kidney disease has the sudden onset of the worst headache of her life. CT shows blood in the subarachnoid space around the interhemispheric fissure. At which junction is the aneurysm most likely?' }],
  },
  {
    id: 'pcom', group: 'link', paired: true, name: 'Posterior communicating artery', short: 'Posterior communicating (PCom)',
    kind: 'Collateral channel',
    occl: ['PCOM', 0.5], reg: [], view: 'base', noInfarct: true,
    one: 'A thin bridge between the internal carotid and the posterior cerebral artery. It joins the front and back circulation. Aneurysms here press on the oculomotor nerve.',
    signs: [
      { g: 'If blocked', t: 'Usually nothing.' },
      { g: 'Aneurysm', t: 'Third nerve palsy on the {s} side: the eye turns down and out, the eyelid droops and the pupil is large and slow (pupil involved, because the parasympathetic fibers run on the outside of the nerve).' },
      { g: 'If it bleeds', t: 'Thunderclap headache, as for any subarachnoid hemorrhage.' },
    ],
    facts: {
      Role: 'Carries carotid blood back to the PCA. In about 20 to 30% of people the PCA is fed mainly from the carotid through a large PCom ("fetal-type PCA").',
      'Aneurysm': 'The second most common site of berry aneurysm. The oculomotor nerve runs right beside it.',
      'Tell apart': 'Painful third nerve palsy with a dilated pupil is a posterior communicating aneurysm until proven otherwise.',
    },
    points: [
      'Diabetic third nerve palsy usually spares the pupil (the central fibers are hit, not the outer ones). A blown pupil needs vascular imaging.',
      'With a fetal-type PCA, a carotid occlusion can infarct the occipital lobe too.',
    ],
    pearl: '<strong>The pupil tells you</strong>Eye down and out with a dilated pupil means compression. Eye down and out with a normal pupil points to ischemia, as in diabetes.',
    body: null, vf: null,
    near: ['acom', 'pca', 'ica'],
    vig: [{ side: 'L', text: 'A 52-year-old woman has a sudden severe headache and a left eye that looks down and out. The left eyelid droops and the left pupil is dilated and does not react to light. Which artery is the most likely site of the aneurysm?' }],
  },

  /* ---------------- POSTERIOR ---------------- */
  {
    id: 'pca', group: 'post', paired: true, name: 'Posterior cerebral artery (cortical branches)', short: 'Posterior cerebral (PCA)',
    kind: 'Vertebrobasilar system',
    occl: ['PCA', 0.55], reg: ['pca', 'thalLat'], view: 'med',
    one: 'The posterior cerebral artery feeds the occipital lobe (the primary visual cortex), the underside of the temporal lobe and the back of the thalamus.',
    signs: [
      { g: 'Vision', t: 'Loss of the {o} half of the visual field in both eyes, with the center spared (macular sparing). The patient has no weakness.' },
      { g: 'Language', t: 'Alexia without agraphia: can write a sentence but cannot read it (dominant hemisphere, with the splenium of the corpus callosum).', dom: true },
      { g: 'Memory', t: 'Memory loss if the medial temporal lobe (hippocampus) is involved, mainly when both sides are hit.' },
      { g: 'Sensation', t: 'If the thalamus is involved: loss of feeling on the {o} side, then weeks later severe burning pain (Dejerine-Roussy thalamic pain syndrome).' },
      { g: 'Weakness', t: 'None. The motor strip is not in this territory.' },
    ],
    facts: {
      Supplies: 'Occipital lobe (calcarine cortex), the inferior and medial temporal lobe (fusiform gyrus, hippocampus), the splenium of the corpus callosum and the posterior thalamus (thalamogeniculate branches).',
      'Usual cause': 'An embolus to the top of the basilar that lodges in one PCA, or atherosclerosis of the vertebrobasilar system.',
      'Tell apart': 'A visual field cut with no weakness. Macular sparing shows the occipital pole is also fed by the MCA.',
    },
    points: [
      'Both PCAs: cortical blindness, sometimes with Anton syndrome (the patient denies being blind). Bilateral fusiform lesions: prosopagnosia (cannot recognize faces).',
      'In a fetal-type PCA the artery arises from the carotid, so a carotid occlusion can cause a PCA infarct.',
      'Hippocampal damage: anterograde memory loss.',
    ],
    pearl: '<strong>Blind to one side, strong on both</strong>A homonymous hemianopia with macular sparing and a normal motor exam is a PCA stroke. The MCA gives a field cut with weakness.',
    body: { s: { face: 'c1', arm: 'c1', leg: 'c1' } },
    vf: { type: 'hemi', side: 'c', spare: true },
    near: ['mca2i', 'p1', 'acha'],
    vig: [
      { side: 'L', text: 'A 66-year-old man suddenly cannot see anything to his right with either eye, but he can read the central letter on a chart. He has no weakness and normal speech. Which artery is blocked?' },
      { side: 'L', text: 'A 59-year-old woman after a stroke can write a full paragraph but cannot read what she wrote. She also has a right homonymous hemianopia and no weakness. Which artery is blocked?' },
    ],
  },
  {
    id: 'p1', group: 'post', paired: true, name: 'Posterior cerebral artery, first segment (P1 branches)', short: 'PCA P1 perforators (midbrain, thalamus)',
    kind: 'Vertebrobasilar system',
    occl: ['P1', 0.5], reg: ['mid', 'thalMed'], view: 'bs',
    one: 'Small perforating branches off the first segment of the PCA feed the paramedian midbrain and the inner part of the thalamus. They carry the third nerve fibers and the cerebral peduncle.',
    signs: [
      { g: 'Eye', t: 'Third nerve palsy on the {s} side: the eye turns down and out, the eyelid droops and the pupil is dilated.' },
      { g: 'Weakness', t: 'Weakness of the {o} arm, leg and lower face (cerebral peduncle): Weber syndrome.' },
      { g: 'Cerebellar', t: 'If the red nucleus is hit: ataxia or tremor of the {o} limbs (Claude and Benedikt syndromes).' },
      { g: 'Thalamus', t: 'If both sides are hit through one shared trunk (artery of Percheron): sudden sleepiness or coma, loss of upgaze, memory loss.' },
    ],
    facts: {
      Supplies: 'The interpeduncular and paramedian midbrain (third nerve fascicles, cerebral peduncle, red nucleus) and the medial and anterior thalamus.',
      'Usual cause': 'Small vessel disease or an embolus lodged at the top of the basilar.',
      'Tell apart': 'Crossed signs: the eye is hit on the same side as the lesion and the limbs on the opposite side. That pattern is always brainstem.',
    },
    points: [
      'Brainstem rule: the cranial nerve palsy is on the same side as the lesion. The long tract signs (weakness, sensory loss) are on the opposite side.',
      'The level of the lesion is named by the nerve: III is midbrain, VI and VII are pons, XII is medulla.',
      'Artery of Percheron: one trunk from one P1 feeding both medial thalami. A single blocked vessel then causes bilateral thalamic infarcts.',
    ],
    pearl: '<strong>The eye is on the lesion side</strong>A droopy eye turned down and out on one side with weakness on the other points to the midbrain. Look at the eye first, then the limbs.',
    body: { m: { face: 'c1', arm: 'c2', leg: 'c2' } },
    vf: null,
    near: ['ppb', 'pca', 'ba'],
    vig: [{ side: 'L', text: 'A 63-year-old man has a left eye that is deviated down and out, with a droopy eyelid and a dilated pupil. He also has right arm and leg weakness. Which vessels are blocked?' }],
  },
  {
    id: 'ba', group: 'post', paired: false, name: 'Basilar artery (proximal and middle)', short: 'Basilar artery (pons)',
    kind: 'Vertebrobasilar system',
    occl: ['BA', 0.4], reg: [], regB: ['ponsV', 'ponsLat', 'ponsLatS', 'cbS', 'cbA'], view: 'bs',
    one: 'The two vertebral arteries join into the basilar artery, which climbs the front of the pons. Blocking it can infarct the whole pons and much of the cerebellum on both sides.',
    signs: [
      { g: 'Weakness', t: 'Paralysis of all four limbs and the face (ventral pons, corticospinal and corticobulbar tracts on both sides). The patient cannot speak or swallow: locked-in syndrome.' },
      { g: 'Awareness', t: 'Awake and aware. The reticular activating system lies in the back of the pons and is spared.' },
      { g: 'Eyes', t: 'Can move the eyes up and down and blink (midbrain, spared). Sideways gaze is lost (abducens nuclei).' },
      { g: 'Sensation', t: 'Usually preserved.' },
      { g: 'Before', t: 'Often warned by days of vertigo, double vision, dysarthria or headache.' },
    ],
    facts: {
      Supplies: 'The pons (through paramedian and circumferential branches), the anterior inferior and superior cerebellar arteries, and at its top the two posterior cerebral arteries.',
      'Usual cause': 'Atherosclerosis at the vertebrobasilar junction (thrombosis) or an embolus from the heart.',
      'Why it kills': 'Both sides of the pons are lost, and the breathing and consciousness centers are close.',
    },
    points: [
      'Locked-in patients are not in a coma. Test vertical eye movements and blinking: they can answer yes or no.',
      'Complete basilar occlusion is often fatal or disabling. Urgent vascular imaging (CT or MR angiography) of the vertebrobasilar system is needed.',
      'A "stuttering" course of dizziness, double vision and slurred speech over days is the warning.',
    ],
    pearl: '<strong>Awake, aware and paralyzed</strong>A patient who cannot move or speak but blinks to command and looks up and down has a basilar occlusion with a locked-in syndrome, not a coma.',
    body: { m: { face: 'b2', arm: 'b2', leg: 'b2' } },
    vf: null,
    near: ['batip', 'ppb', 'va'],
    vig: [{ side: null, text: 'A 55-year-old man has had three days of vertigo and double vision. This morning he cannot move any limb, cannot speak and cannot swallow. He is awake, follows commands by blinking and can look up and down but not sideways. Which artery is blocked?' }],
  },
  {
    id: 'batip', group: 'post', paired: false, name: 'Top of the basilar artery', short: 'Top of the basilar',
    kind: 'Vertebrobasilar system',
    occl: ['BATIP', 0.5], reg: [], regB: ['mid', 'thalMed', 'pca', 'cbS'], view: 'base',
    one: 'A blockage at the very top of the basilar, where it splits into the two posterior cerebral arteries, strikes the midbrain, both thalami and both occipital lobes together.',
    signs: [
      { g: 'Awareness', t: 'Sleepy, confused or in a coma (midbrain reticular formation and thalami).' },
      { g: 'Eyes', t: 'Cannot look up (vertical gaze palsy), abnormal pupils, third nerve palsies.' },
      { g: 'Vision', t: 'Blind in both eyes (both occipital lobes), sometimes with denial of the blindness (Anton syndrome).' },
      { g: 'Memory', t: 'Severe amnesia (both hippocampi).' },
      { g: 'Other', t: 'Vivid, complex visual hallucinations with insight (peduncular hallucinosis).' },
    ],
    facts: {
      Supplies: 'Through the two PCAs: the rostral midbrain, the thalami and the occipital and medial temporal lobes. Also the superior cerebellar arteries.',
      'Usual cause': 'An embolus from the heart that lodges at the narrow top of the basilar.',
      'Tell apart': 'The signs are unrelated to a single territory: a sleepy patient who is blind and cannot look up.',
    },
    points: [
      'Motor strength can be normal at first. The patient looks like a confusional state until the eyes and the visual fields are examined.',
      'Posterior circulation infarcts are often invisible on an early CT. MRI with diffusion-weighted imaging is far more sensitive.',
    ],
    pearl: '<strong>Sleepy, blind, cannot look up</strong>A patient who is drowsy and blind and cannot look upward has a lesion at the top of the basilar.',
    body: null,
    vf: { type: 'bilat' },
    near: ['ba', 'p1', 'pca'],
    vig: [{ side: null, text: 'A 70-year-old woman with atrial fibrillation is suddenly drowsy and disoriented. She cannot look upward, bumps into objects, and insists that she can see perfectly well. Her limbs are strong. Which artery is blocked?' }],
  },
  {
    id: 'ppb', group: 'post', paired: true, name: 'Paramedian pontine branches', short: 'Paramedian pontine branches',
    kind: 'Vertebrobasilar system, small vessel',
    occl: ['PPB', 0.5], reg: ['ponsV'], view: 'bs',
    one: 'Short perforating branches off the basilar feed the front and middle of one side of the pons. Blocking them hits the corticospinal tract and often the nerve fibers for the face and eye.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} arm and leg (corticospinal tract in the ventral pons). Often a pure motor or ataxic hemiparesis.' },
      { g: 'Face', t: 'Weakness of the whole {s} face, forehead included (facial nerve fibers, a lower motor neuron pattern): Millard-Gubler syndrome.' },
      { g: 'Eyes', t: 'The {s} eye cannot look outward and turns in (sixth nerve fibers), causing double vision.' },
    ],
    facts: {
      Supplies: 'The paramedian pons: corticospinal fibers, pontine nuclei, and the course of the sixth and seventh nerves.',
      'Usual cause': 'Small vessel disease from hypertension and diabetes, or branch occlusion at the basilar.',
      'Tell apart': 'Face on one side and body on the other. Compare the medulla (tongue) and the midbrain (third nerve).',
    },
    points: [
      'Eyes and the brainstem: a hemispheric stroke sends the eyes toward the lesion. A lesion of the pontine gaze center sends them away from the lesion, toward the weak side.',
      'Millard-Gubler: ventral pons, with the sixth and seventh nerve palsies on the side of the lesion. Foville: dorsal pons, with sideways gaze palsy.',
      'Dysarthria with a clumsy hand is another small pontine lacunar syndrome.',
    ],
    pearl: '<strong>Crossed findings</strong>A lower motor neuron facial palsy on one side with limb weakness on the other localizes to the pons. The cranial nerve is on the side of the lesion.',
    body: { m: { face: 'i2', arm: 'c2', leg: 'c2' } },
    vf: null,
    near: ['p1', 'aica', 'ba'],
    vig: [{ side: 'L', text: 'A 61-year-old man with hypertension has a left face that droops completely, including the forehead. His left eye cannot move outward. He also has weakness of the right arm and leg. Which vessels are blocked?' }],
  },
  {
    id: 'aica', group: 'post', paired: true, name: 'Anterior inferior cerebellar artery', short: 'Anterior inferior cerebellar (AICA)',
    kind: 'Vertebrobasilar system',
    occl: ['AICA', 0.6], reg: ['ponsLat', 'cbA'], view: 'bs',
    one: 'AICA feeds the lower lateral pons, the front underside of the cerebellum and, through the labyrinthine artery, the inner ear. Lateral inferior pontine syndrome.',
    signs: [
      { g: 'Face', t: 'Weakness of the whole {s} face, forehead included (facial nerve nucleus and fibers).' },
      { g: 'Hearing', t: 'Hearing loss and ringing in the {s} ear (cochlear nuclei and labyrinthine artery).' },
      { g: 'Balance', t: 'Vertigo, nausea, vomiting and nystagmus (vestibular nuclei).' },
      { g: 'Sensation', t: 'Loss of pain and temperature on the {s} face, and on the {o} body.' },
      { g: 'Autonomic', t: 'Horner syndrome on the {s} side (droopy lid, small pupil, no sweating).' },
      { g: 'Coordination', t: 'Clumsiness and ataxia of the {s} limbs (middle cerebellar peduncle).' },
      { g: 'Weakness', t: 'Limb strength is preserved. The corticospinal tract is in the front of the pons.' },
    ],
    facts: {
      Supplies: 'The lateral inferior pons, the middle cerebellar peduncle, the flocculus and the front underside of the cerebellum, and the inner ear (labyrinthine artery).',
      'Usual cause': 'Atherosclerosis or thrombosis of the basilar or AICA itself, or an embolus.',
      'Tell apart': 'AICA has a facial palsy and hearing loss on the lesion side. PICA (lateral medulla) has hoarseness and swallowing trouble but a normal face and hearing.',
    },
    points: [
      'An isolated, sudden vertigo with hearing loss can be the only sign of a labyrinthine artery infarct. It can be a warning of a coming AICA or basilar stroke.',
      'The picture is crossed: the face is affected on the side of the lesion and pain and temperature in the body on the opposite side.',
    ],
    pearl: '<strong>Ear and face</strong>In a lateral brainstem stroke, a droopy face and deafness on the lesion side mean AICA. A normal face and hearing with hoarseness means PICA.',
    body: { m: { face: 'i2' }, s: { face: 'i2', arm: 'c2', trunk: 'c2', leg: 'c2' }, a: { arm: 'i2', leg: 'i2' } },
    vf: null,
    near: ['pica', 'sca', 'ppb'],
    vig: [{ side: 'L', text: 'A 57-year-old man has sudden vertigo, vomiting and ringing in his left ear. Exam shows complete left facial weakness including the forehead, left hearing loss, loss of pain and temperature on the left face and the right body, and left limb ataxia. Which artery is blocked?' }],
  },
  {
    id: 'sca', group: 'post', paired: true, name: 'Superior cerebellar artery', short: 'Superior cerebellar (SCA)',
    kind: 'Vertebrobasilar system',
    occl: ['SCA', 0.55], reg: ['ponsLatS', 'cbS'], view: 'bs',
    one: 'The superior cerebellar artery feeds the top surface of the cerebellum and the lateral upper pons. The cerebellar signs are on the same side as the lesion.',
    signs: [
      { g: 'Coordination', t: 'Ataxia of the {s} limbs: missing the target (dysmetria), intention tremor, clumsy rapid alternating movements.' },
      { g: 'Gait', t: 'Unsteady, wide gait, falls toward the {s} side.' },
      { g: 'Balance', t: 'Vertigo, nausea and vomiting.' },
      { g: 'Speech', t: 'Slurred, scanning speech (dysarthria).' },
      { g: 'Sensation', t: 'Loss of pain and temperature in the {o} limbs and trunk (spinothalamic tract).' },
      { g: 'Face and hearing', t: 'Usually spared. A droopy face and deafness would mean AICA.' },
    ],
    facts: {
      Supplies: 'The upper surface of the cerebellar hemisphere and vermis, the superior cerebellar peduncle, the dentate nucleus and the lateral upper pons.',
      'Usual cause': 'An embolus to the basilar apex, or atherosclerosis. Often a clot that travels from the heart.',
      'Tell apart': 'Cerebellar signs and crossed sensory loss without facial palsy or hearing loss.',
    },
    points: [
      'Cerebellar signs are ipsilateral. The cerebellum controls the same side of the body, because its pathways cross twice.',
      'A cerebellar infarct swells in the first days (often days 2 to 4) and can press on the fourth ventricle: obstructive hydrocephalus and brainstem compression. These patients need close monitoring and sometimes suboccipital decompression.',
      'Test gait and truncal ataxia in every dizzy patient. The limbs can look normal in a cerebellar stroke.',
    ],
    pearl: '<strong>Same side clumsy</strong>The cerebellum does not cross at the level of the lesion. Ataxia and intention tremor are on the same side as the blocked artery.',
    body: { s: { arm: 'c2', trunk: 'c2', leg: 'c2' }, a: { arm: 'i2', leg: 'i2' } },
    vf: null,
    near: ['aica', 'pica', 'ba'],
    vig: [{ side: 'L', text: 'A 66-year-old man has sudden vertigo, vomiting and slurred speech. He has an intention tremor and dysmetria of the left arm, falls to the left, and has lost pain and temperature on the right limbs and trunk. His face moves normally and his hearing is intact. Which artery is blocked?' }],
  },
  {
    id: 'pica', group: 'post', paired: true, name: 'Posterior inferior cerebellar artery', short: 'Posterior inferior cerebellar (PICA)',
    kind: 'Vertebrobasilar system',
    occl: ['PICA', 0.55], reg: ['medLat', 'cbP'], view: 'bs',
    one: 'PICA loops around the medulla and feeds its back and side and the underside of the cerebellum. Blocking it causes the lateral medullary (Wallenberg) syndrome.',
    signs: [
      { g: 'Balance', t: 'Vertigo, nystagmus, nausea and vomiting (vestibular nuclei).' },
      { g: 'Sensation', t: 'Loss of pain and temperature on the {s} face (spinal trigeminal nucleus) and on the {o} body (spinothalamic tract). Face and body on opposite sides.' },
      { g: 'Swallowing', t: 'Hoarseness, trouble swallowing, weak {s} palate (nucleus ambiguus: cranial nerves IX and X). The uvula points away from the lesion.' },
      { g: 'Autonomic', t: 'Horner syndrome on the {s} side. Hiccups are common.' },
      { g: 'Coordination', t: 'Ataxia of the {s} limbs and falling toward the {s} side (inferior cerebellar peduncle).' },
      { g: 'Weakness', t: 'None. The pyramid (corticospinal tract) lies in the medial medulla, which is spared.' },
    ],
    facts: {
      Supplies: 'The lateral medulla, the inferior cerebellar peduncle and the posterior inferior surface of the cerebellum, including the tonsil.',
      'Usual cause': 'Occlusion of the vertebral artery in most cases (a thrombus or dissection extending into PICA), or PICA itself.',
      'Tell apart': 'No weakness, no facial palsy, no deafness. If the face and hearing are affected, the lesion is higher (AICA).',
    },
    points: [
      'In practice the intracranial vertebral artery is the usual culprit, but the textbook answer for the lateral medullary syndrome is PICA.',
      'Dysphagia is the most dangerous feature: test the swallow before any food or pills. Aspiration pneumonia is a common complication.',
      'Posterior cerebellar swelling can compress the fourth ventricle in the first days.',
    ],
    pearl: '<strong>Face one way, body the other</strong>Pain and temperature lost on the face of the lesion side and on the body of the opposite side, with hoarseness and vertigo and no weakness: lateral medulla.',
    body: { s: { face: 'i2', arm: 'c2', trunk: 'c2', leg: 'c2' }, a: { arm: 'i2', leg: 'i2' } },
    vf: null,
    near: ['aica', 'va', 'asa'],
    vig: [{ side: 'L', text: 'A 54-year-old man has sudden vertigo, hoarseness and trouble swallowing. He has lost pain and temperature on the left side of the face and the right side of the body. He has a small left pupil with a droopy eyelid and falls to the left. His limb strength is normal. Which artery is the textbook culprit?' }],
  },
  {
    id: 'va', group: 'post', paired: true, name: 'Vertebral artery (intracranial)', short: 'Vertebral artery',
    kind: 'Vertebrobasilar system',
    occl: ['VA', 0.55], reg: ['medLat', 'cbP'], view: 'bs',
    one: 'The vertebral artery climbs the side of the medulla before joining its twin to form the basilar. Its blockage most often shows up as a lateral medullary syndrome, plus cerebellar infarction.',
    signs: [
      { g: 'Balance', t: 'Vertigo, nystagmus, nausea and vomiting.' },
      { g: 'Sensation', t: 'Loss of pain and temperature on the {s} face and on the {o} body.' },
      { g: 'Swallowing', t: 'Hoarseness and trouble swallowing. Uvula points away from the lesion.' },
      { g: 'Autonomic', t: 'Horner syndrome on the {s} side.' },
      { g: 'Coordination', t: 'Ataxia of the {s} limbs and falling toward the {s} side.' },
      { g: 'Medial medulla', t: 'If the anterior spinal branch is also lost: weakness of the {o} limbs and tongue deviation toward the {s} side.' },
    ],
    facts: {
      Supplies: 'Gives off the posterior inferior cerebellar artery, the anterior spinal artery and small perforators to the medulla, then forms the basilar.',
      'Usual cause': 'Atherosclerosis at the origin or at the vertebrobasilar junction. In young people, dissection after neck trauma or chiropractic manipulation.',
      'Tell apart': 'Same signs as PICA, because the PICA territory is the usual injury. If the patient has weakness, think about the medial medulla as well.',
    },
    points: [
      'Dissection: neck pain or occipital headache, then brainstem or cerebellar signs hours to days later, after a twisting neck movement.',
      'A dominant vertebral artery can compensate for a blocked non-dominant one. Bilateral disease causes vertebrobasilar insufficiency.',
      'Subclavian steal: a blocked subclavian artery draws blood backward down the vertebral artery when the arm is used. Dizziness with arm exercise and a blood pressure difference between arms.',
    ],
    pearl: '<strong>Neck, then brainstem</strong>A young patient with a sore neck and then vertigo and a crossed sensory loss may have a vertebral dissection.',
    body: { s: { face: 'i2', arm: 'c2', trunk: 'c2', leg: 'c2' }, a: { arm: 'i2', leg: 'i2' } },
    vf: null,
    near: ['pica', 'asa', 'ba'],
    vig: [{ side: 'R', text: 'A 34-year-old woman develops neck pain after a chiropractic neck manipulation. Two days later she has vertigo, hoarseness, trouble swallowing, and loss of pain and temperature on the right face and left body. Which artery is the most likely source?' }],
  },
  {
    id: 'asa', group: 'post', paired: true, name: 'Anterior spinal artery branches (medial medulla)', short: 'Anterior spinal (medial medulla)',
    kind: 'Vertebrobasilar system, small vessel',
    occl: ['ASA', 0.5], reg: ['medMed'], view: 'bs',
    one: 'Branches of the vertebral artery that form the anterior spinal artery feed the pyramid, the medial lemniscus and the hypoglossal nerve in the front of the medulla. Medial medullary (Dejerine) syndrome.',
    signs: [
      { g: 'Weakness', t: 'Weakness of the {o} arm and leg (pyramid). The face is spared, because the fibers for the face have already crossed above.' },
      { g: 'Sensation', t: 'Loss of vibration and position sense on the {o} body (medial lemniscus). Pain and temperature are spared.' },
      { g: 'Tongue', t: 'The tongue points toward the {s} side when stuck out (hypoglossal nerve, a lower motor neuron lesion).' },
    ],
    facts: {
      Supplies: 'The medullary pyramid, the medial lemniscus, the hypoglossal nerve and nucleus, and the upper spinal cord.',
      'Usual cause': 'Small vessel disease or vertebral artery atheroma. It is rare compared with the lateral medullary syndrome.',
      'Tell apart': 'Weakness and loss of vibration with tongue deviation. Compare with the lateral medulla: sensory loss for pain and temperature, no weakness.',
    },
    points: [
      'Mnemonic for the medial medullary syndrome: the three Ms. Motor (pyramid), Medial lemniscus, and the Muscle of the tongue (XII). Both medial lemniscus and pyramid are crossed, the nerve is not.',
      'The tongue points toward the side of the lesion, and away from the weak limbs.',
    ],
    pearl: '<strong>Medial: the three Ms</strong>Weakness, lost vibration sense and a tongue that deviates toward the lesion. The lateral medulla spares strength and takes pain and temperature instead.',
    body: { m: { arm: 'c2', leg: 'c2' }, s: { arm: 'c2', leg: 'c2' } },
    vf: null,
    near: ['pica', 'va', 'ppb'],
    vig: [{ side: 'L', text: 'A 60-year-old man has weakness of the right arm and leg with a normal face. He cannot feel a vibrating tuning fork on the right side, and his tongue deviates to the left when he sticks it out. Pain and temperature sensation are normal. Which vessels are blocked?' }],
  },
];

export const byId = Object.fromEntries(ENTRIES.map((e) => [e.id, e]));

/** Fill the side tokens in a string for a given lesion side ('L' or 'R'). */
export function fill(str, side) {
  if (!side) return str;
  const s = side === 'L' ? 'left' : 'right';
  const o = side === 'L' ? 'right' : 'left';
  return str
    .replace(/\{s\}/g, s).replace(/\{o\}/g, o)
    .replace(/\{S\}/g, s[0].toUpperCase() + s.slice(1)).replace(/\{O\}/g, o[0].toUpperCase() + o.slice(1));
}

/** Cheat-sheet rows for the table under the lab (one per classic syndrome). */
export const CHEAT = [
  ['ACA', 'Leg weakness greater than arm, abulia, urinary incontinence', 'Face and hand spared'],
  ['MCA stem (M1)', 'Face and arm weakness, hemianopia, aphasia (left) or neglect (right), gaze toward the lesion', 'Add a field cut and weakness to a cortical sign'],
  ['MCA superior division', 'Face and arm weakness, Broca aphasia (left)', 'No field cut, comprehension intact'],
  ['MCA inferior division', 'Wernicke aphasia (left) or neglect (right), field cut', 'Little or no weakness'],
  ['Lenticulostriates', 'Equal face, arm and leg weakness (pure motor)', 'No cortical signs, no field cut'],
  ['Anterior choroidal', 'Hemiparesis, hemisensory loss and hemianopia', 'The field cut separates it from a lacune'],
  ['PCA', 'Homonymous hemianopia with macular sparing', 'No weakness. Alexia without agraphia (left)'],
  ['Basilar', 'Locked-in: quadriplegia with preserved blinking and vertical gaze', 'Awake, aware, cannot speak'],
  ['Top of the basilar', 'Drowsy, blind, cannot look up', 'Bilateral occipital and midbrain signs'],
  ['PICA / vertebral', 'Crossed pain and temperature loss, hoarseness, vertigo', 'No weakness, normal face and hearing'],
  ['AICA', 'Facial palsy and deafness on the lesion side, crossed pain loss', 'Ear and face involved'],
  ['SCA', 'Ipsilateral ataxia and tremor, crossed pain loss', 'Face and hearing spared'],
  ['Medial medulla', 'Contralateral weakness, lost vibration, tongue toward the lesion', 'Face spared'],
  ['PCA P1 perforators', 'Third nerve palsy with opposite hemiparesis (Weber)', 'Eye on the lesion side, limbs on the other'],
];
