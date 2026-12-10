/* ==========================================================================
   Mock data. ALL people, emails, dates and numbers here are invented.
   Course titles match what usmlewise.com sells; lesson topics are generic.

   Shape (this is also a sketch of the API the real platform needs):

   course   { id, title, short, exam, format, blurb, dayLabel, cohorts[], files[] }
   cohort   { id, label, start, end, instructor, status: 'open' | 'upcoming', omit[] }
   lesson   { id, course, cohort, day, part, slot, title, dayTitle, dur, instructor,
              status: 'published' | 'processing' | 'draft' | 'upcoming',
              availableOn, topics[], chapters[], files[] }
   file     { id, name, type: 'pdf'|'pptx'|'docx'|'xlsx'|'zip', size, added }

   Progress is tracked per lesson (= per recording). `slot` ("d4p2") is the same
   for the same session in every cohort; it is what lets "switch cohort" keep you
   on Day 4 Part 2.
   ========================================================================== */
(function () {
  'use strict';

  // deterministic pseudo-random so every reload shows the same numbers
  function hash(s) { var h = 2166136261; for (var i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return h >>> 0; }
  function rnd(seed, min, max) { return min + (hash(seed) % (max - min + 1)); }
  function addDays(iso, n) { var d = new Date(iso + 'T12:00:00'); d.setDate(d.getDate() + n); return d.toISOString().slice(0, 10); }

  /* "Today" for the mockup. Real app uses the server clock. */
  var TODAY = '2026-12-07';

  /* ---------- Curriculum ---------- */
  // each lesson: [title, 'topic|topic|topic']
  var CURRICULUM = {
    'step1-crash': [
      { t: 'Biochemistry & Genetics', l: [
        ['Metabolism and enzyme deficiencies', 'Glycolysis and TCA regulation|Glycogen and lysosomal storage diseases|Urea cycle and amino acid disorders'],
        ['Genetics and inheritance patterns', 'Mendelian patterns|Trinucleotide repeat disorders|Population genetics and Hardy-Weinberg']] },
      { t: 'Immunology & Microbiology', l: [
        ['Immune system and hypersensitivity', 'Innate vs adaptive immunity|Hypersensitivity types I to IV|Immunodeficiencies'],
        ['Bacteria: the high-yield list', 'Gram-positive cocci|Gram-negative rods|Atypicals and spirochetes'],
        ['Viruses, fungi and parasites', 'DNA vs RNA viruses|Opportunistic fungi|Protozoa and helminths']] },
      { t: 'Cardiology', l: [
        ['Cardiac physiology and pressure-volume loops', 'The cardiac cycle|Pressure-volume loops|Starling curves, preload and afterload'],
        ['Murmurs, valves and congenital disease', 'Murmur maneuvers|Valvular disease|Cyanotic vs acyanotic lesions'],
        ['Ischemia, heart failure and cardiac drugs', 'Myocardial infarction timeline|Heart failure|Antiarrhythmics']] },
      { t: 'Pulmonology & Renal', l: [
        ['Respiratory physiology', 'Ventilation-perfusion|Oxygen dissociation curve|Pulmonary function tests'],
        ['Lung pathology', 'Obstructive vs restrictive disease|Pneumonia and tuberculosis|Lung cancer and pleural disease'],
        ['Renal physiology and acid-base', 'Nephron transport|Acid-base disorders|Diuretics and electrolytes']] },
      { t: 'Gastrointestinal & Endocrine', l: [
        ['GI pathology', 'Esophagus and stomach|Liver and biliary disease|IBD and malabsorption'],
        ['Endocrine physiology and pathology', 'Hypothalamic-pituitary axes|Thyroid and adrenal|Diabetes mellitus']] },
      { t: 'Neurology', l: [
        ['Neuroanatomy and lesion localization', 'Cranial nerves|Spinal cord tracts|Brainstem syndromes'],
        ['Stroke, tumors and neurodegeneration', 'Vascular territories|CNS tumors|Dementias and movement disorders']] },
      { t: 'Behavioral Science & Biostatistics', l: [
        ['Psychiatry and psychopharmacology', 'Mood and psychotic disorders|Personality and substance use|Psychiatric drugs and side effects'],
        ['Biostatistics and epidemiology', 'Sensitivity and specificity|Study designs|Bias and confounding'],
        ['Ethics and communication', 'Informed consent|Capacity and confidentiality|Breaking bad news']] },
      { t: 'Pharmacology', l: [
        ['Pharmacokinetics and autonomic drugs', 'Half-life and clearance|Autonomic receptors|Cholinergic and adrenergic agents'],
        ['Toxicities and drug interactions', 'Cytochrome P450|Antidotes|Teratogens and boxed warnings']] },
      { t: 'Pathology Systems', l: [
        ['Hematology and oncology', 'Anemias|Leukemias and lymphomas|Tumor markers'],
        ['Musculoskeletal and dermatology', 'Bone and joint disease|Autoimmune rheumatology|Skin lesions'],
        ['Reproductive and embryology', 'Embryologic derivatives|Female reproductive pathology|Male reproductive pathology']] },
      { t: 'Review & Test Strategy', l: [
        ['Rapid-fire high-yield review', 'Buzzword associations|Classic vignettes|Mnemonics that work'],
        ['Test-day strategy and Q&A', 'Pacing and breaks|Reading the stem|Open questions from the cohort']] }
    ],
    'step2-crash': [
      { t: 'Cardiology & Pulmonology', l: [['Chest pain, ACS and arrhythmias', 'Chest pain triage|ACS management|Arrhythmia algorithms'], ['Asthma, COPD and pulmonary embolism', 'Obstructive disease management|PE workup|Pleural effusions']] },
      { t: 'GI & Nephrology', l: [['GI bleeding, liver disease and pancreatitis', 'Upper vs lower bleeds|Cirrhosis complications|Pancreatitis'], ['AKI, CKD and electrolyte emergencies', 'AKI workup|CKD staging|Hyper- and hyponatremia']] },
      { t: 'Endocrine & Heme/Onc', l: [['Diabetes emergencies and thyroid disease', 'DKA and HHS|Thyroid storm|Adrenal insufficiency'], ['Anemias, clotting disorders and oncologic emergencies', 'Anemia workup|DVT and anticoagulation|Tumor lysis and cord compression']] },
      { t: 'Neurology & Psychiatry', l: [['Stroke, seizures and headache', 'Acute stroke management|Seizure types|Headache red flags'], ['Mood, psychotic and substance disorders', 'Depression and bipolar|Psychosis|Withdrawal syndromes']] },
      { t: 'OB/GYN', l: [['Prenatal care and obstetric complications', 'Prenatal screening|Hypertension in pregnancy|Third-trimester bleeding'], ['Gynecologic disorders and contraception', 'Abnormal uterine bleeding|Cervical screening|Contraception counseling']] },
      { t: 'Pediatrics', l: [['Newborn, growth and development', 'Newborn exam|Developmental milestones|Vaccination schedule'], ['Pediatric infections and genetic syndromes', 'Fever in children|Congenital infections|Genetic syndromes']] },
      { t: 'Surgery & Emergency Medicine', l: [['Trauma, acute abdomen and burns', 'ATLS primary survey|Acute abdomen|Burn management'], ['Perioperative care and critical care', 'Preoperative risk|Postoperative fever|Shock and ventilation']] },
      { t: 'Ethics, Statistics & Review', l: [['Patient safety, ethics and statistics', 'Error disclosure|Consent edge cases|Study design review'], ['Mixed-case review and test strategy', 'Mixed vignettes|Time management|Final Q&A']] }
    ],
    'slides-biostats': [
      { t: 'Study design', l: [
        ['Study designs and when to use them', 'Cohort and case-control|Cross-sectional and randomized trials|Measures of association', 25, 2, 0, { k: 'pptx', n: 24 }],
        ['Bias and confounding', 'Selection and information bias|Confounding and effect modification|Ways to reduce bias', 20, 1, 0, { k: 'pdf', n: 18 }]] },
      { t: 'Diagnostic tests', l: [
        ['Sensitivity, specificity and predictive values', 'The 2 by 2 table|Sensitivity and specificity|Predictive values and prevalence', 35, 2, 0, { k: 'pptx', n: 28 }],
        ['Likelihood ratios and ROC curves', 'Likelihood ratios|ROC curves and cutoffs|Choosing a threshold', 18, 1, 0, { k: 'pdf', n: 14 }]] },
      { t: 'Inference', l: [
        ['Hypothesis testing and p-values', 'Null and alternative hypotheses|Type I and type II errors|Reading a p-value', 28, 2, 0, { k: 'pptx', n: 22 }],
        ['Confidence intervals and statistical power', 'Confidence intervals|Statistical power|Sample size and effect size', 22, 1, 0, { k: 'pdf', n: 16 }],
        ['Choosing the right test', 'Comparing means|Comparing proportions|Correlation and regression', 25, 2, 0, { k: 'pptx', n: 20 }]] },
      { t: 'Review', l: [
        ['Practice vignettes with explanations', 'Study design vignettes|Test performance vignettes|Inference vignettes', 40, 1, 0, { k: 'pdf', n: 30 }],
        ['Rapid review deck', 'Study design checklist|Formula sheet|Common traps', 30, 1, 0, { k: 'pptx', n: 36 }]] }
    ],
    'interview-prep': [
      { t: 'Foundations', l: [['How residency interviews are scored', 'What programs actually rank|Common red flags|Signal vs noise'], ['Preparing your story', 'Your three-sentence story|Evidence bank|Specialty-specific themes']] },
      { t: 'Core Questions', l: [['Behavioral questions with the STAR method', 'STAR structure|Conflict and failure questions|Teamwork questions'], ['Tell me about yourself', 'The 90-second answer|Common mistakes|Live rewrite']] },
      { t: 'IMG-Specific Questions', l: [['Visa, gaps and USCE questions', 'Explaining a gap|Visa status answers|Why this program']] },
      { t: 'Mock Interview Breakdowns', l: [['Mock interview: a strong example', 'Opening|Handling a curveball|Closing questions'], ['Mock interview: a weak example', 'Where it lost points|Rewriting the answers|Body language on video']] },
      { t: 'Logistics', l: [['Virtual interview setup and day-of checklist', 'Camera, light and sound|Platform checks|Day-of routine'], ['Thank-you notes and rank list timing', 'Thank-you notes|Program communication rules|Timeline to rank list']] }
    ]
  };

  var INSTRUCTORS = {
    omar: 'Dr. Omar Siddiqui',
    priya: 'Dr. Priya Raman',
    nadia: 'Dr. Nadia Karimi'
  };

  /* ---------- Courses ---------- */
  var COURSES = [
    {
      id: 'step1-crash', title: 'Step 1 High-Yield Crash Course', short: 'Step 1 Crash Course', exam: 'Step 1', categories: ['Step 1'],
      photo: 'assets/img/courses/step1-crash.webp', photoPos: '50% 55%', url: 'https://usmlewise.com/step-1-high-yield-crash-course', price: 199,
      format: 'Recorded live sessions', category: 'exam', dayLabel: 'Day',
      blurb: 'Ten days through every high-yield system, taught live and recorded. Watch any cohort, in any order.',
      cohorts: [
        { id: 'dec26', label: 'December 2026', start: '2026-12-08', end: '2026-12-17', instructor: INSTRUCTORS.omar, status: 'upcoming', omit: [] },
        { id: 'nov26', label: 'November 2026', start: '2026-11-24', end: '2026-12-03', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'oct26', label: 'October 2026', start: '2026-10-13', end: '2026-10-22', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'sep26', label: 'September 2026', start: '2026-09-08', end: '2026-09-17', instructor: INSTRUCTORS.priya, status: 'open', omit: [] },
        { id: 'aug26', label: 'August 2026', start: '2026-08-11', end: '2026-08-20', instructor: INSTRUCTORS.priya, status: 'open', omit: [] },
        { id: 'jul26', label: 'July 2026', start: '2026-07-14', end: '2026-07-23', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'jun26', label: 'June 2026', start: '2026-06-09', end: '2026-06-18', instructor: INSTRUCTORS.priya, status: 'open', omit: [] },
        { id: 'may26', label: 'May 2026', start: '2026-05-05', end: '2026-05-14', instructor: INSTRUCTORS.omar, status: 'open', omit: ['d8p2'] },
        { id: 'apr26', label: 'April 2026', start: '2026-04-07', end: '2026-04-16', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'mar26', label: 'March 2026', start: '2026-03-10', end: '2026-03-19', instructor: INSTRUCTORS.priya, status: 'open', omit: [] },
        { id: 'feb26', label: 'February 2026', start: '2026-02-10', end: '2026-02-18', instructor: INSTRUCTORS.priya, status: 'open', omit: ['d10p1', 'd10p2'] },
        { id: 'jan26', label: 'January 2026', start: '2026-01-13', end: '2026-01-22', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'dec25', label: 'December 2025', start: '2025-12-09', end: '2025-12-18', instructor: INSTRUCTORS.priya, status: 'open', omit: [] },
        { id: 'nov25', label: 'November 2025', start: '2025-11-11', end: '2025-11-20', instructor: INSTRUCTORS.omar, status: 'open', omit: [] },
        { id: 'oct25', label: 'October 2025', start: '2025-10-14', end: '2025-10-23', instructor: INSTRUCTORS.priya, status: 'open', omit: [] }
      ],
      files: [
        { id: 'cf1', name: 'Course syllabus and day-by-day plan.pdf', type: 'pdf', size: '640 KB', added: '2026-02-01' },
        { id: 'cf2', name: 'Ten-day study planner.xlsx', type: 'xlsx', size: '88 KB', added: '2026-02-01' }
      ]
    },
    {
      id: 'step2-crash', title: 'Step 2 CK Crash Course', short: 'Step 2 CK Crash Course', exam: 'Step 2 CK', categories: ['Step 2 CK', 'Step 3'],
      photo: 'assets/img/courses/step2-crash.webp', photoPos: '50% 50%', url: 'https://usmlewise.com/step-2-high-yield-crash-course', price: 199,
      format: 'Recorded live sessions', category: 'exam', dayLabel: 'Day',
      blurb: 'Eight days of clinical-science review built around the way CK asks questions.',
      cohorts: [
        { id: 'nov26', label: 'November 2026', start: '2026-11-30', end: '2026-12-09', instructor: INSTRUCTORS.nadia, status: 'open', omit: [] },
        { id: 'sep26', label: 'September 2026', start: '2026-09-08', end: '2026-09-17', instructor: INSTRUCTORS.nadia, status: 'open', omit: [] }
      ],
      files: [
        { id: 'cf3', name: 'Step 2 CK syllabus.pdf', type: 'pdf', size: '520 KB', added: '2026-08-20' }
      ]
    },
    {
      id: 'interview-prep', title: 'Interview Prep Intensive', short: 'Interview Prep Intensive', exam: 'Match', categories: ['Match'],
      photo: 'assets/img/courses/interview-prep.webp', photoPos: '50% 40%', price: 149,
      format: 'Self-paced', category: 'match', dayLabel: 'Module',
      blurb: 'How interviews are scored, how to answer, and what strong and weak mock interviews look like.',
      cohorts: [
        { id: 'on-demand', label: 'On demand', start: null, end: null, instructor: INSTRUCTORS.priya, status: 'open', omit: [] }
      ],
      files: [
        { id: 'cf4', name: 'Interview question bank (400 questions).pdf', type: 'pdf', size: '2.1 MB', added: '2026-06-02' },
        { id: 'cf5', name: 'Answer worksheet.docx', type: 'docx', size: '120 KB', added: '2026-06-02' },
        { id: 'cf6', name: 'Mock interview scorecard.xlsx', type: 'xlsx', size: '64 KB', added: '2026-06-02' }
      ]
    },
    {
      // A course with NO videos: every lesson is a slide deck or a PDF read in the platform (the document viewer), with extra files attached.
      id: 'slides-biostats', title: 'Biostatistics and Epidemiology: Slides and PDFs', short: 'Biostatistics Deck Course', exam: 'Step 1', categories: ['Step 1', 'Step 2 CK'],
      photo: 'assets/img/courses/step1-crash.webp', photoPos: '50% 20%', price: 49, kind: 'documents',
      format: 'Slides and PDFs', category: 'exam', dayLabel: 'Module',
      blurb: 'Read at your own pace. Every lesson is a slide deck or a PDF you open right here, with practice files to download.',
      cohorts: [
        { id: 'on-demand', label: 'On demand', start: null, end: null, instructor: INSTRUCTORS.nadia, status: 'open', omit: [] }
      ],
      files: [
        { id: 'cf7', name: 'Course guide and reading order.pdf', type: 'pdf', size: '420 KB', added: '2026-11-18' }
      ]
    }
  ];

  // Recorded courses the student can buy but does not own yet. All courses lists them with a price and
  // opens an in-platform overview page. Prices, hours, lesson counts and every descriptive line are invented
  // placeholders. `url` is the OPTIONAL public website page: a course without one simply shows no website link.
  var CATALOG = [
    { id: 'step3-crash', title: 'Step 3 High-Yield Crash Course', exam: 'Step 3', categories: ['Step 3'], format: 'Recorded live sessions',
      blurb: 'CCS cases, biostatistics and management questions, taught as short recorded sessions.',
      about: 'Step 3 tests whether you can manage a patient from the first visit to follow-up. This course walks through the exam in the order it is usually tested: how the exam works, outpatient care, inpatient and emergency care, then the computer-based case simulations (CCS), with practice cases at the end.',
      learn: ['How Step 3 is structured, scored and paced', 'Biostatistics, study design and ethics questions', 'A reliable approach to outpatient and inpatient management questions', 'How to work through CCS cases efficiently, step by step'],
      outline: [
        { t: 'Foundations', lessons: ['How Step 3 is structured and scored', 'Biostatistics and study design', 'Ethics and patient safety', 'Preventive care and screening'] },
        { t: 'Ambulatory care', lessons: ['Hypertension, diabetes and lipids in clinic', 'Pregnancy and prenatal care', 'Pediatric well visits and vaccines', 'Common outpatient complaints'] },
        { t: 'Inpatient and emergency care', lessons: ['Sepsis and shock', 'Chest pain and dyspnea in the ED', 'Acute abdomen and trauma', 'Fluids and electrolytes'] },
        { t: 'CCS cases', lessons: ['The CCS software, step by step', 'Ordering and sequencing', 'Practice case: chest pain', 'Practice case: abdominal pain'] }
      ],
      instructor: INSTRUCTORS.nadia, mentors: [INSTRUCTORS.nadia, INSTRUCTORS.omar], files: 32,
      cohorts: [
        { label: 'December 2026', start: '2026-12-14', end: '2026-12-23', status: 'upcoming' },
        { label: 'November 2026', start: '2026-11-09', end: '2026-11-18', status: 'open' },
        { label: 'October 2026', start: '2026-10-12', end: '2026-10-21', status: 'open' },
        { label: 'September 2026', start: '2026-09-14', end: '2026-09-23', status: 'open' }
      ],
      photo: 'assets/img/courses/step3-crash.webp', photoPos: '50% 35%', price: 199, hours: 14, lessons: 16, preview: [0],
      url: 'https://usmlewise.com/step-3-high-yield-crash-course' },
    { id: 'eras-cv', title: 'CV & ERAS Writing Masterclass', exam: 'Match', categories: ['Match', 'Research'], format: 'Self-paced',
      blurb: 'Build an ERAS CV that survives a 30-second read.',
      about: 'A program director often decides in seconds whether your CV is worth reading. This masterclass shows how ERAS CVs are read, what to include and what to cut, and walks through before-and-after rewrites.',
      learn: ['What programs look at first', 'How to write experience entries that show impact', 'How to present research, publications and leadership', 'The common mistakes that make a CV easy to skip'],
      outline: [
        { t: 'How CVs are read', lessons: ['What programs read first', 'Choosing what to include'] },
        { t: 'Writing it', lessons: ['Writing strong experience entries', 'Research, publications and leadership', 'Fixing common mistakes'] },
        { t: 'Finishing', lessons: ['Formatting and proofreading', 'CV review: before and after, part 1', 'CV review: before and after, part 2'] }
      ],
      instructor: INSTRUCTORS.priya, mentors: [INSTRUCTORS.priya, INSTRUCTORS.nadia], files: 6,
      photo: 'assets/img/courses/eras-cv.webp', photoPos: '50% 50%', price: 149, hours: 3.5, lessons: 8, preview: [0, 1],
      url: 'https://usmlewise.com/match-eras-cv' },
    // No `url` on purpose: shows a course that has no public website page.
    { id: 'research-wise', title: 'Research Wise', exam: 'Research', categories: ['Research', 'Match'], format: 'Recorded sessions',
      blurb: 'Case reports, original studies and systematic reviews, from first idea to submission.',
      about: 'Three recorded sessions on turning an idea into a paper: case reports and case series, original studies, and systematic reviews and meta-analyses. Each session comes with notes.',
      learn: ['Choosing the right type of paper for your situation', 'How a case report or case series is structured', 'How to plan an original study', 'What a systematic review and meta-analysis involve'],
      outline: [
        { t: 'Sessions', lessons: ['Case reports and case series', 'Original studies', 'Systematic reviews and meta-analyses'] }
      ],
      instructor: INSTRUCTORS.omar, mentors: [INSTRUCTORS.omar, INSTRUCTORS.priya, INSTRUCTORS.nadia], files: 6,
      photo: 'assets/img/courses/research-wise.webp', photoPos: '50% 45%', price: 60, hours: 6.5, lessons: 3, preview: [0] },
    // A completely free course: price 0 means every lesson can be watched right away and adding it to My courses takes one click.
    { id: 'step1-plan', title: 'Step 1 Study Plan Workshop', exam: 'Step 1', categories: ['Step 1'], format: 'Recorded sessions',
      blurb: 'A free three-part workshop on setting a target, building a schedule you can keep, and choosing resources.',
      about: 'A short, free introduction to Step 1 preparation. It covers how the exam works and what to aim for, how to turn the time you have into a realistic weekly schedule, and how to choose resources without burning out.',
      learn: ['How the exam works and what to aim for', 'How to build a weekly schedule you can actually keep', 'How to choose resources and avoid common study traps'],
      outline: [
        { t: 'Workshop', lessons: ['How Step 1 works and what to aim for', 'Building a realistic study schedule', 'Choosing resources and avoiding burnout'] }
      ],
      instructor: INSTRUCTORS.priya, mentors: [INSTRUCTORS.priya, INSTRUCTORS.omar], files: 3,
      photo: 'assets/img/courses/step1-plan.webp', photoPos: '50% 45%', price: 0, hours: 2.5, lessons: 3 }
  ];
  function getCatalog(id) { return CATALOG.filter(function (c) { return c.id === id; })[0] || DRAFTS.filter(function (c) { return c.id === id; })[0] || null; }

  // Categories. A course has one MAIN category (its `exam`: shown on its card and heading) and can also be listed
  // under others, so it appears under each of them when students filter All courses.
  var CATEGORIES = ['Step 1', 'Step 2 CK', 'Step 3', 'Match', 'Research'];
  function categoriesOf(c) { var l = (c.categories || []).filter(function (k) { return k !== c.exam; }); l.unshift(c.exam); return l; }

  // Give every outline lesson a length (min) and a file count, and build the file list, so the locked preview of a
  // course the student has not bought shows the same detail as a real course page. Deterministic, invented.
  function enrich(c) {
    var ls = [];
    c.outline.forEach(function (m, mi) { m.lessons = m.lessons.map(function (t) { var o = { t: t, m: mi }; ls.push(o); return o; }); });
    c.fileList = [];
    // A course made with "New course" has no recordings yet: no lengths and no files, never invented ones.
    if (c.fresh) { ls.forEach(function (o, i) { o.min = 0; o.files = 0; o.free = c.price === 0 || (c.preview || []).indexOf(i) > -1; }); return; }
    var total = Math.round(c.hours * 60), used = 0;
    var w = ls.map(function (o) { return 0.75 + (hash(o.t) % 50) / 100; });
    var ws = w.reduce(function (a, b) { return a + b; }, 0);
    ls.forEach(function (o, i) { o.min = i === ls.length - 1 ? Math.max(10, total - used) : Math.max(10, Math.round(total * w[i] / ws)); used += o.min; });
    var base = Math.floor(c.files / ls.length), extra = c.files - base * ls.length;
    ls.forEach(function (o, i) {
      o.files = base + (i < extra ? 1 : 0);
      o.free = c.price === 0 || (c.preview || []).indexOf(i) > -1;
      for (var k = 0; k < o.files; k++) {
        var slides = k % 2 === 0;
        c.fileList.push({ name: o.t + (slides ? ' (slides).pptx' : ' (handout).pdf'), type: slides ? 'pptx' : 'pdf', size: (0.4 + (hash(o.t + k) % 55) / 10).toFixed(1) + ' MB', lesson: o.t, module: c.outline[o.m].t });
      }
    });
  }
  CATALOG.forEach(enrich);

  // Courses staff made with "New course" (staff/new-course.html), saved in this browser only. A draft is
  // invisible to students (it lives in DRAFTS, which only staff screens read); a published one joins CATALOG,
  // so students find it in All courses like any other course they can buy.
  var CREATED = [], DRAFTS = [];
  function fromCreated(r) {
    var c = { id: r.id, title: r.title, short: r.title, exam: r.exam, categories: r.categories, format: r.format, blurb: r.blurb, about: r.about || '', learn: r.learn || [],
      outline: (r.outline || []).map(function (g) { return { t: g.t, lessons: g.lessons.slice() }; }), instructor: r.instructor, mentors: r.mentors || [r.instructor], files: 0,
      photo: r.photo || null, photoPos: '50% 50%', price: r.price, hours: 0, lessons: (r.outline || []).reduce(function (n, g) { return n + g.lessons.length; }, 0), preview: r.preview || [],
      url: r.url || undefined, dayLabel: r.dayLabel || 'Module', created: r.created, fresh: true, draft: !!r.draft };
    if (r.cohort) c.cohorts = [{ label: r.cohort.label, start: r.cohort.start, end: r.cohort.end, status: r.cohort.start > TODAY ? 'upcoming' : 'open' }];
    enrich(c); return c;
  }
  (function () {
    var list = []; try { list = JSON.parse(localStorage.getItem('uw.created') || '[]') || []; } catch (e) {}
    list.forEach(function (r) { var c = fromCreated(r); CREATED.push(c); (c.draft ? DRAFTS : CATALOG).push(c); });
  })();

  // A catalog course (not owned yet) as a full course object: its free lessons can be watched, and once the student
  // enrolls it behaves exactly like any other course. Lessons come from CURRICULUM: [title, topics, minutes, files, free].
  function monthShort(label) { return label.slice(0, 3).toLowerCase() + label.slice(-2); }
  function courseFromCatalog(c) {
    if (c._course) return c._course;
    var cohorts = c.cohorts ? c.cohorts.map(function (h) { return { id: monthShort(h.label), label: h.label, start: h.start, end: h.end, instructor: c.instructor, status: h.status, omit: [] }; })
      : [{ id: 'on-demand', label: 'On demand', start: null, end: null, instructor: c.instructor, status: 'open', omit: [] }];
    CURRICULUM[c.id] = c.outline.map(function (m) { return { t: m.t, l: m.lessons.map(function (l) { return [l.t, l.t, l.min, l.files, l.free ? 1 : 0]; }) }; });
    c._course = { id: c.id, title: c.title, short: c.short || c.title, exam: c.exam, categories: categoriesOf(c), format: c.format, category: c.exam === 'Match' ? 'match' : 'exam', dayLabel: c.dayLabel || 'Module',
      blurb: c.blurb, photo: c.photo, photoPos: c.photoPos, url: c.url, price: c.price, cohorts: cohorts, files: [], created: c.created, fresh: c.fresh, draft: c.draft };
    return c._course;
  }

  // Coaching and services are not recorded courses: no price in the app, they link out.
  var SERVICES = [
    { id: 'nbme', title: 'NBME Style Coaching', exam: 'Step 1 and Step 2', format: 'Live coaching', icon: 'users', blurb: 'Weekly NBME-style question review with a mentor.', url: 'https://usmlewise.com/coaching' },
    { id: 'research', title: 'Research Cohort Access', exam: 'Research', format: 'Cohort', icon: 'flask-conical', blurb: 'Join a mentored research cohort and finish a paper.', url: 'https://usmlewise.com/research-cohort' }
  ];

  /* ---------- Lesson builder ---------- */
  var FILE_EXTRAS = [
    ['Practice questions', 'pdf', 600, 2400],
    ['Cheat sheet', 'pdf', 200, 900],
    ['Pathway table', 'xlsx', 40, 180],
    ['Annotated notes', 'docx', 80, 400]
  ];
  function sizeStr(kb) { return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : kb + ' KB'; }

  function buildLessons(course, cohort) {
    var curr = CURRICULUM[course.id] || [];
    var out = [];
    curr.forEach(function (day, di) {
      var dayN = di + 1;
      day.l.forEach(function (ls, li) {
        var part = li + 1;
        var slot = 'd' + dayN + 'p' + part;
        if (cohort.omit.indexOf(slot) !== -1) return;
        var id = course.id + '.' + cohort.id + '.' + slot;
        var seed = id;
        var dur = ls[2] ? ls[2] * 60 : rnd(seed + 'dur', 2400, 3900);
        var topics = ls[1].split('|');
        var chapters = [{ t: 0, title: 'Overview and goals' }];
        topics.forEach(function (tp, k) { chapters.push({ t: Math.round(dur * (k + 1) / (topics.length + 1) / 5) * 5, title: tp }); });
        chapters.push({ t: Math.round(dur * 0.92 / 5) * 5, title: 'Summary and what to do next' });
        var baseAdded = cohort.start ? addDays(cohort.start, di + 1) : '2026-06-02';
        var files = [{ id: id + '.f1', name: ls[0] + ' (slides).pptx', type: 'pptx', size: sizeStr(rnd(seed + 's1', 4200, 26000)), added: baseAdded }];
        if (rnd(seed + 'pdf', 0, 9) < 8) files.push({ id: id + '.f2', name: ls[0] + ' (handout).pdf', type: 'pdf', size: sizeStr(rnd(seed + 's2', 300, 5200)), added: baseAdded });
        if (rnd(seed + 'ex', 0, 9) < 4) {
          var ex = FILE_EXTRAS[rnd(seed + 'exk', 0, FILE_EXTRAS.length - 1)];
          files.push({ id: id + '.f3', name: ls[0].split(' and ')[0] + ' ' + ex[0].toLowerCase() + '.' + ex[1], type: ex[1], size: sizeStr(rnd(seed + 's3', ex[2], ex[3])), added: baseAdded });
        }
        if (ls[3] != null) {
          while (files.length < ls[3]) files.push({ id: id + '.fx' + files.length, name: ls[0] + ' (notes).pdf', type: 'pdf', size: sizeStr(rnd(seed + 'sx' + files.length, 300, 3000)), added: baseAdded });
          files = files.slice(0, ls[3]);
        }
        // document lesson: the main thing is a deck or a PDF read in the platform; the attached files are extras (practice questions, a cheat sheet)
        var spec = ls[5] || null, doc = null, sections = [];
        if (spec) {
          var kinds = [['Practice questions', 'pdf', 600, 2400], ['Cheat sheet', 'pdf', 200, 900], ['Worked examples', 'docx', 80, 400]];
          files = []; for (var fk = 0; fk < (ls[3] || 1); fk++) { var kx = kinds[fk % kinds.length]; files.push({ id: id + '.f' + (fk + 1), name: ls[0].split(' and ')[0] + ' ' + kx[0].toLowerCase() + '.' + kx[1], type: kx[1], size: sizeStr(rnd(seed + 'dx' + fk, kx[2], kx[3])), added: baseAdded }); }
          doc = { type: spec.k, pages: spec.n, name: ls[0] + (spec.k === 'pptx' ? ' (slides).pptx' : ' (reading).pdf'), size: sizeStr(rnd(seed + 'ds', 1800, 14000)) };
          sections.push({ p: 1, title: 'Overview and goals' });
          topics.forEach(function (tp, k) { sections.push({ p: 2 + Math.round((spec.n - 4) * k / topics.length), title: tp }); });
          sections.push({ p: spec.k === 'pptx' ? spec.n : spec.n - 1, title: 'Summary and what to do next' });
        }
        // a new course with no recordings yet: every lesson waits ("Opens Jan 12" on a dated cohort, "Coming soon" otherwise)
        var upcoming = cohort.status === 'upcoming' || !!course.fresh;
        out.push({
          id: id, course: course.id, cohort: cohort.id, day: dayN, part: part, slot: slot, free: !!ls[4],
          title: ls[0], dayTitle: day.t, dur: dur, instructor: cohort.instructor,
          status: upcoming ? 'upcoming' : 'published',
          availableOn: cohort.status === 'upcoming' ? addDays(cohort.start, di) : null,
          topics: topics, chapters: spec ? [] : chapters, kind: spec ? 'doc' : 'video', doc: doc, sections: sections, files: upcoming ? [] : files,
          desc: 'In this session: ' + topics.join(', ').replace(/, ([^,]*)$/, ' and $1') + '.'
        });
      });
    });
    return out;
  }

  /* ---------- Student + seeded progress ---------- */
  var STUDENT = {
    id: 'stu-001', name: 'Layla Haddad', first: 'Layla', initials: 'LH', email: 'layla.haddad@example.com',
    enrolled: { 'step1-crash': 'nov26', 'step2-crash': 'nov26', 'interview-prep': 'on-demand', 'slides-biostats': 'on-demand' }
  };
  var STAFF = { id: 'stf-001', name: 'Dr. Omar Siddiqui', first: 'Omar', initials: 'OS', email: 'omar@example.com', role: 'Instructor' };

  function seedProgress() {
    var p = {};
    function done(id) { p[id] = { pos: 0, done: true }; }
    // Step 1, Nov 2026 cohort: Days 1-3 finished, Day 4 Part 1 finished, Day 4 Part 2 at 18:20
    ['d1p1', 'd1p2', 'd2p1', 'd2p2', 'd2p3', 'd3p1', 'd3p2', 'd3p3', 'd4p1'].forEach(function (s) { done('step1-crash.nov26.' + s); });
    p['step1-crash.nov26.d4p2'] = { pos: 1100, done: false };
    // Step 1, Aug 2026 cohort: watched Day 1 Part 1 and started Day 5
    done('step1-crash.aug26.d1p1');
    p['step1-crash.aug26.d5p1'] = { pos: 250, done: false };
    // Step 1, a few other monthly cohorts: partly watched
    ['d1p1', 'd1p2'].forEach(function (x) { done('step1-crash.oct26.' + x); });
    ['d1p1', 'd1p2', 'd2p1', 'd2p2', 'd2p3', 'd3p1'].forEach(function (x) { done('step1-crash.sep26.' + x); });
    done('step1-crash.jul26.d1p1');
    // Step 2: one lesson done, one started
    done('step2-crash.nov26.d1p1');
    p['step2-crash.nov26.d1p2'] = { pos: 640, done: false };
    // Interview prep: two modules done
    ['d1p1', 'd1p2', 'd2p1'].forEach(function (s) { done('interview-prep.on-demand.' + s); });
    // Biostatistics deck course (a slide or PDF lesson stores progress as the equivalent of reading time): two lessons read, a third at slide 12 of 28
    done('slides-biostats.on-demand.d1p1'); done('slides-biostats.on-demand.d1p2');
    p['slides-biostats.on-demand.d2p1'] = { pos: Math.ceil(11 / 28 * 35 * 60), done: false };
    return p;
  }

  /* ---------- Staff-side data ---------- */
  var STUDENTS = [
    { id: 'stu-001', name: 'Layla Haddad', email: 'layla.haddad@example.com', last: '12 min ago', status: 'active', joined: '2026-11-19',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 36 }, { c: 'step2-crash', h: 'nov26', pct: 6 }, { c: 'interview-prep', h: 'on-demand', pct: 27 }] },
    { id: 'stu-002', name: 'Arjun Nair', email: 'arjun.nair@example.com', last: '2 hours ago', status: 'active', joined: '2026-11-21',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 72 }] },
    { id: 'stu-003', name: 'Chioma Okafor', email: 'chioma.okafor@example.com', last: 'Yesterday', status: 'active', joined: '2026-11-22',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 100 }, { c: 'step1-crash', h: 'aug26', pct: 40 }] },
    { id: 'stu-004', name: 'Mateo Alvarez', email: 'mateo.alvarez@example.com', last: '9 days ago', status: 'stalled', joined: '2026-11-20',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 8 }] },
    { id: 'stu-005', name: 'Sana Qureshi', email: 'sana.qureshi@example.com', last: '3 hours ago', status: 'active', joined: '2026-11-28',
      enr: [{ c: 'step2-crash', h: 'nov26', pct: 44 }] },
    { id: 'stu-006', name: 'Ivan Petrov', email: 'ivan.petrov@example.com', last: '5 days ago', status: 'stalled', joined: '2026-11-23',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 20 }] },
    { id: 'stu-007', name: 'Hana Kobayashi', email: 'hana.kobayashi@example.com', last: '1 hour ago', status: 'active', joined: '2026-11-29',
      enr: [{ c: 'step2-crash', h: 'nov26', pct: 62 }, { c: 'interview-prep', h: 'on-demand', pct: 80 }] },
    { id: 'stu-008', name: 'Tariq Aziz', email: 'tariq.aziz@example.com', last: 'Today', status: 'new', joined: '2026-12-06',
      enr: [{ c: 'step1-crash', h: 'dec26', pct: 0 }] },
    { id: 'stu-009', name: 'Fatima Zahra', email: 'fatima.zahra@example.com', last: 'Today', status: 'new', joined: '2026-12-07',
      enr: [{ c: 'step1-crash', h: 'dec26', pct: 0 }] },
    { id: 'stu-010', name: 'Daniel Mensah', email: 'daniel.mensah@example.com', last: '2 days ago', status: 'active', joined: '2026-08-09',
      enr: [{ c: 'step1-crash', h: 'aug26', pct: 100 }, { c: 'step1-crash', h: 'nov26', pct: 55 }] },
    { id: 'stu-011', name: 'Priyanka Desai', email: 'priyanka.desai@example.com', last: '4 days ago', status: 'active', joined: '2026-09-06',
      enr: [{ c: 'step2-crash', h: 'sep26', pct: 88 }] },
    { id: 'stu-012', name: 'Omar Farouk', email: 'omar.farouk@example.com', last: '3 weeks ago', status: 'inactive', joined: '2026-05-04',
      enr: [{ c: 'step1-crash', h: 'may26', pct: 31 }] },
    { id: 'stu-013', name: 'Elena Rossi', email: 'elena.rossi@example.com', last: 'Yesterday', status: 'active', joined: '2026-06-01',
      enr: [{ c: 'interview-prep', h: 'on-demand', pct: 52 }] },
    { id: 'stu-014', name: 'Noor Ali', email: 'noor.ali@example.com', last: '6 hours ago', status: 'active', joined: '2026-11-24',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 64 }] },
    { id: 'stu-015', name: 'Kwame Boateng', email: 'kwame.boateng@example.com', last: '11 days ago', status: 'stalled', joined: '2026-11-25',
      enr: [{ c: 'step1-crash', h: 'nov26', pct: 12 }] }
  ];

  // Separate courses that were set up per run and really belong to a bigger course as a cohort. Staff can merge
  // them (staff/merge-courses.html). Every number and name here is an invented placeholder.
  var STANDALONE = [
    { id: 'step1-jan27', title: 'Step 1 High-Yield Crash Course: January 2027', short: 'Step 1 Crash Course (Jan 2027)', exam: 'Step 1', format: 'Recorded live sessions', price: 199,
      url: 'https://usmlewise.com/step-1-crash-course-january-2027', suggest: 'step1-crash',
      cohort: { id: 'jan27', label: 'January 2027', start: '2027-01-12', end: '2027-01-21', instructor: INSTRUCTORS.omar },
      lessons: 24, files: 49, students: 41, updated: '2 days ago' },
    { id: 'step2-dec26', title: 'Step 2 CK Crash Course: December 2026 Run', short: 'Step 2 CK Crash Course (Dec run)', exam: 'Step 2 CK', format: 'Recorded live sessions', price: 199,
      url: null, suggest: 'step2-crash',
      cohort: { id: 'dec26', label: 'December 2026', start: '2026-12-21', end: '2026-12-30', instructor: INSTRUCTORS.nadia },
      lessons: 16, files: 34, students: 18, updated: '5 days ago' }
  ];
  var MERGED = [];

  /* ---------- Promotions: coupon codes and automatic sales ----------
     coupon  { id, kind:'coupon', code, name, type:'percent'|'amount', value, courses:'all'|[courseId], start, end|null,
               limit|null (total uses), firstOnly, paused, pausedOn }
     sale    { id, kind:'sale', name, type, value, courses:'all'|[courseId], start, end, paused }
     A coupon is typed at checkout. A sale needs no code: it lowers the course's price for everyone while it runs.
     A coupon and a sale never add up: the student gets whichever price is lower.
     Staff create and edit these in staff/promotions.html; those changes live in this browser only. How often each seeded
     one was used comes from sales-data.js. Every code, price and date here is invented. */
  var PROMOS = [
    { id: 'p-welcome10', kind: 'coupon', code: 'WELCOME10', name: 'Welcome offer', type: 'percent', value: 10, courses: 'all', start: '2026-01-01', end: null, limit: null, firstOnly: false },
    { id: 'p-friend25', kind: 'coupon', code: 'FRIEND25', name: 'Refer a friend', type: 'amount', value: 25, courses: 'all', start: '2026-03-01', end: null, limit: 500, firstOnly: false },
    { id: 'p-newstudent20', kind: 'coupon', code: 'NEWSTUDENT20', name: 'New students, fall', type: 'percent', value: 20, courses: 'all', start: '2026-10-01', end: '2026-12-31', limit: null, firstOnly: true },
    { id: 'p-partner15', kind: 'coupon', code: 'PARTNER15', name: 'Partner mailing list', type: 'percent', value: 15, courses: ['step1-crash', 'step2-crash'], start: '2026-09-01', end: null, limit: 20, firstOnly: false },
    { id: 'p-summer20', kind: 'coupon', code: 'SUMMER20', name: 'Summer Step 1 offer', type: 'percent', value: 20, courses: ['step1-crash'], start: '2026-06-15', end: '2026-08-31', limit: null, firstOnly: false },
    { id: 'p-webinar30', kind: 'coupon', code: 'WEBINAR30', name: 'October webinar guests', type: 'percent', value: 30, courses: ['interview-prep'], start: '2026-10-05', end: null, limit: 100, firstOnly: false, paused: true, pausedOn: '2026-11-03' },
    { id: 'p-jan2027', kind: 'coupon', code: 'JAN2027', name: 'January cohort early bird', type: 'percent', value: 15, courses: ['step1-crash'], start: '2026-12-28', end: '2027-01-15', limit: null, firstOnly: false },
    { id: 's-step3', kind: 'sale', name: 'Step 3 cohort offer', type: 'percent', value: 15, courses: ['step3-crash'], start: '2026-12-07', end: '2026-12-21' },
    { id: 's-dec', kind: 'sale', name: 'December cohort offer', type: 'percent', value: 10, courses: ['step1-crash'], start: '2026-12-02', end: '2026-12-10' },
    { id: 's-yearend', kind: 'sale', name: 'Year-end sale', type: 'percent', value: 15, courses: ['step1-crash', 'step2-crash'], start: '2026-12-14', end: '2026-12-31' },
    { id: 's-blackfriday', kind: 'sale', name: 'Black Friday week', type: 'percent', value: 25, courses: ['step1-crash', 'step2-crash'], start: '2026-11-23', end: '2026-12-01' },
    { id: 's-interview', kind: 'sale', name: 'Interview season sale', type: 'percent', value: 20, courses: ['interview-prep'], start: '2026-09-01', end: '2026-09-30' }
  ];
  function savedObj(k) { try { return JSON.parse(localStorage.getItem('uw.' + k) || '{}') || {}; } catch (e) { return {}; } }
  (function () {
    var made = []; try { made = JSON.parse(localStorage.getItem('uw.promos') || '[]') || []; } catch (e) {}
    made.forEach(function (p) { p.created = true; PROMOS.push(p); });
    var edits = savedObj('promoEdits');
    PROMOS.forEach(function (p) { var e = edits[p.id]; if (e) Object.keys(e).forEach(function (k) { p[k] = e[k]; }); });
    for (var i = PROMOS.length - 1; i >= 0; i--) if (PROMOS[i].deleted) PROMOS.splice(i, 1);   // deleted in Promotions
  })();
  // how many times a coupon or sale has been used: replaced by sales-data.js on pages that load it
  var promoUses = function () { return 0; };
  function promoStatus(p) {
    if (p.end && p.end < TODAY) return 'ended';
    if (p.paused) return 'paused';
    if (p.start > TODAY) return 'scheduled';
    if (p.limit && M_.promoUses(p.id) >= p.limit) return 'used up';
    return 'active';
  }
  // what a student pays after the offer, in dollars (cents kept)
  function promoPrice(p, price) {
    if (p.type === 'percent') return Math.round(price * 100 * (100 - p.value) / 100) / 100;
    return Math.max(0, Math.round((price - p.value) * 100) / 100);
  }
  function promoApplies(p, courseId) { return p.courses === 'all' || p.courses.indexOf(courseId) > -1; }
  // courses a promotion can apply to: everything sold for money, drafts left out
  function sellable() { var seen = {}; return COURSES.concat(CATALOG, RESOURCES.filter(function (r) { return r.status === 'published'; })).filter(function (c) { return c.price > 0 && !seen[c.id] && (seen[c.id] = 1); }); }
  // the automatic sale running today for a course (the lowest price wins), or null
  function saleFor(courseId) {
    var c = getProduct(courseId), best = null; if (!c || !c.price) return null;
    PROMOS.forEach(function (p) {
      if (p.kind !== 'sale' || promoStatus(p) !== 'active' || !promoApplies(p, courseId)) return;
      var price = promoPrice(p, c.price); if (!best || price < best.price) best = { promo: p, price: price, was: c.price };
    });
    return best;
  }

  /* ---------- Announcements ----------
     { id, title, body, by, ts:'YYYY-MM-DDTHH:MM', date, email, status:'sent'|'scheduled'|'draft',
       audience:{ kind:'all' } | { kind:'course', course, cohorts:[ids]|null } | { kind:'quiet' },
       image: path|data URL|null, cta: { type:'course', course, label } | { type:'url', url, label } | null }
     A sent one shows in the bell of every student it reaches and on their Announcements page (student/announcements.html);
     email is optional. One with a button (cta) is an offer: it can sell a course or send people to a web page. */
  var ANN_SEED = [
    { id: 'a-hol', title: 'Live sessions pause for the holidays', body: 'Live sessions pause from Dec 24 to Jan 1. Every recording stays available, and the January cohorts start on their usual dates.', by: 'Course team', ts: '2026-12-14T09:00', email: true, status: 'scheduled', audience: { kind: 'all' } },
    { id: 'a-step3', title: 'Step 3 starts Dec 14: 15% off until Dec 21', body: 'The December cohort of the Step 3 High-Yield Crash Course starts Dec 14. Enroll before Dec 21 and the whole course is 15% off. Every cohort is included, and you can watch them in any order.', by: 'Course team', ts: '2026-12-07T08:00', email: true, status: 'sent', audience: { kind: 'all' }, image: 'assets/img/courses/step3-crash.webp', cta: { type: 'course', course: 'step3-crash', label: 'View course' } },
    { id: 'a1', title: 'December cohort starts tomorrow', body: 'Live sessions begin Tuesday, Dec 8. Recordings appear in the December cohort about an hour after each session ends.', by: 'Dr. Omar Siddiqui', ts: '2026-12-07T09:00', email: true, status: 'sent', audience: { kind: 'course', course: 'step1-crash', cohorts: null } },
    { id: 'a2', title: 'Day 4 slides updated', body: 'We fixed two labeled diagrams in the respiratory physiology deck. Re-download if you saved it before Dec 3.', by: 'Course team', ts: '2026-12-04T14:30', email: false, status: 'sent', audience: { kind: 'course', course: 'step1-crash', cohorts: ['nov26'] } },
    { id: 'a3', title: 'Two September recordings were re-uploaded', body: 'Day 3 Part 2 and Day 6 Part 1 had audio problems. Both are fixed. If you finished them already, they do not need to be watched again.', by: 'Course team', ts: '2026-11-18T11:00', email: true, status: 'sent', audience: { kind: 'course', course: 'step2-crash', cohorts: ['sep26'] } },
    { id: 'a-nbme', title: 'NBME-style coaching: new weekly groups', body: 'Weekly question review with a mentor, in small groups that fill up quickly. The next groups start in January.', by: 'Dr. Priya Raman', ts: '2026-12-02T10:00', email: false, status: 'sent', audience: { kind: 'all' }, image: null, cta: { type: 'url', url: 'https://usmlewise.com/coaching', label: 'Learn about coaching' } },
    { id: 'a4', title: 'Welcome to the August cohort', body: 'Your Step 1 recordings are ready. Start with the syllabus in Course files, then watch Day 1. The study planner spreadsheet is in the same place.', by: 'Dr. Priya Raman', ts: '2026-08-10T10:00', email: true, status: 'sent', audience: { kind: 'course', course: 'step1-crash', cohorts: ['aug26'] } },
    { id: 'a-draft', title: 'CV season: 20% off the ERAS CV Masterclass', body: 'Programs read your CV in seconds. The CV and ERAS Writing Masterclass shows what to keep, what to cut and how to write entries that show impact. 20% off this week.', by: 'Course team', ts: null, email: true, status: 'draft', audience: { kind: 'all' }, image: 'assets/img/courses/eras-cv.webp', cta: { type: 'course', course: 'eras-cv', label: 'See the course' } }
  ];
  var ANNOUNCEMENTS = [];
  function loadAnnouncements() {
    var mods = savedObj('annMod'), made = []; try { made = JSON.parse(localStorage.getItem('uw.annNew') || '[]') || []; } catch (e) {}
    ANNOUNCEMENTS.length = 0;
    ANN_SEED.concat(made).forEach(function (a) { var m = mods[a.id]; if (m && m.deleted) return; var r = {}; Object.keys(a).forEach(function (k) { r[k] = a[k]; }); if (m) Object.keys(m).forEach(function (k) { r[k] = m[k]; }); r.date = r.ts ? r.ts.slice(0, 10) : null; r.isNew = made.some(function (x) { return x.id === a.id; }); ANNOUNCEMENTS.push(r); });
  }
  loadAnnouncements();
  // does this announcement reach this student? (the student's enrolled cohort counts for cohort audiences)
  function annReaches(a, st) {
    var au = a.audience || { kind: 'all' };
    if (au.kind === 'all') return true;
    if (au.kind === 'quiet') return false;
    if (!(au.course in st.enrolled)) return false;
    return !au.cohorts || !au.cohorts.length || au.cohorts.indexOf(st.enrolled[au.course]) > -1;
  }
  // what a student sees in the bell: sent announcements that reach them, newest first
  function announcementsFor(st) {
    return ANNOUNCEMENTS.filter(function (a) { return a.status === 'sent' && annReaches(a, st); }).sort(function (a, b) { return (b.ts || '') < (a.ts || '') ? -1 : (b.ts || '') > (a.ts || '') ? 1 : 0; });
  }

  var ACTIVITY = [
    { who: 'Fatima Zahra', what: 'enrolled in Step 1 Crash Course, December 2026', when: '8 min ago', icon: 'user-plus' },
    { who: 'Chioma Okafor', what: 'finished Step 1 Crash Course, November 2026', when: '1 hour ago', icon: 'check-circle-2' },
    { who: 'You', what: 'published Day 4 Part 2 in November 2026', when: '3 days ago', icon: 'upload' },
    { who: 'Hana Kobayashi', what: 'downloaded 6 files from Step 2 CK, November 2026', when: 'Yesterday', icon: 'download' },
    { who: 'Tariq Aziz', what: 'enrolled in Step 1 Crash Course, December 2026', when: 'Yesterday', icon: 'user-plus' }
  ];

  /* ---------- Demo notes ---------- */
  var NOTE_SEED = {
    'step1-crash.nov26.d1p1': [
      { id: 'sn1', t: 312, at: '2026-11-25', text: 'Von Gierke (type I glycogen storage) = glucose-6-phosphatase deficiency: severe fasting hypoglycemia, big liver, lactic acidosis and high uric acid.' },
      { id: 'sn2', t: 1405, at: '2026-11-25', text: 'Pompe (type II) = lysosomal acid maltase. Cardiomegaly and floppy baby. The only glycogen storage disease that is a lysosomal one.' }],
    'step1-crash.nov26.d2p1': [
      { id: 'sn3', t: 840, at: '2026-11-26', text: 'Type II hypersensitivity = antibody against cell-surface antigens (Goodpasture, hemolytic anemia). Type III = immune complexes (SLE, serum sickness).' },
      { id: 'sn4', t: 1260, at: '2026-11-26', text: 'Type IV is delayed and T-cell mediated: contact dermatitis, TB skin test. No antibodies involved.' }],
    'step1-crash.nov26.d3p1': [
      { id: 'sn5', t: 1520, at: '2026-11-28', text: 'PV loops: more preload makes the loop wider (bigger stroke volume). More afterload makes it taller and narrower.' }],
    'step1-crash.nov26.d4p1': [
      { id: 'sn6', t: 600, at: '2026-12-01', text: 'Right shift of the O2 curve (CADET face right): CO2, Acid, 2,3-BPG, Exercise, Temperature. Hemoglobin lets go of oxygen more easily.' }],
    'step1-crash.nov26.d4p2': [
      { id: 'sn7', t: 1100, at: '2026-12-02', text: 'Obstructive: FEV1/FVC low and TLC up. Restrictive: FEV1/FVC normal or high and TLC down. Always check the ratio first.' }],
    'step2-crash.nov26.d1p1': [
      { id: 'sn8', t: 420, at: '2026-12-03', text: 'STEMI: aspirin, a P2Y12 inhibitor, anticoagulation, and PCI within 90 minutes of arrival (door-to-balloon).' }],
    'interview-prep.on-demand.d1p1': [
      { id: 'sn9', t: 900, at: '2026-11-20', text: 'Programs rank on fit and communication. Do not memorize a script: have three stories ready and adapt them.' }],
    'interview-prep.on-demand.d2p1': [
      { id: 'sn10', t: 600, at: '2026-11-22', text: 'STAR: Situation, Task, Action, Result. Spend most of the time on Action and Result.' }],
    'slides-biostats.on-demand.d1p1': [
      { id: 'sn11', p: 7, at: '2026-12-04', text: 'Cohort: exposure to outcome, gives relative risk. Case-control: outcome to exposure, gives odds ratio.' }],
    'slides-biostats.on-demand.d2p1': [
      { id: 'sn12', p: 5, at: '2026-12-06', text: 'Sensitivity = TP / (TP + FN); a high one rules OUT (SnNout). Specificity = TN / (TN + FP); a high one rules IN (SpPin).' },
      { id: 'sn13', p: 11, at: '2026-12-06', text: 'PPV goes up with prevalence, NPV goes down. The test did not change, the population did.' }]
  };
  function noteSeed(id) { return JSON.parse(JSON.stringify(NOTE_SEED[id] || [])); }

  /* ---------- Expose ---------- */
  var cache = {};
  function isOwned(id) { return COURSES.some(function (c) { return c.id === id; }); }
  function getCourse(id) {
    var own = COURSES.filter(function (c) { return c.id === id; })[0];
    if (own) return own;
    var cat = getCatalog(id);
    return cat ? courseFromCatalog(cat) : null;
  }
  function getCohort(courseId, cohortId) { var c = getCourse(courseId); return c ? (c.cohorts.filter(function (h) { return h.id === cohortId; })[0] || null) : null; }
  function getLessons(courseId, cohortId) {
    var key = courseId + '/' + cohortId;
    if (!cache[key]) cache[key] = buildLessons(getCourse(courseId), getCohort(courseId, cohortId));
    return cache[key];
  }
  function getLesson(id) {
    var p = id.split('.');
    return getLessons(p[0], p[1]).filter(function (l) { return l.id === id; })[0] || null;
  }

  (function () {
    var ids = [];
    try { ids = JSON.parse(localStorage.getItem('uw.enrolled') || '[]'); } catch (e) {}
    ids.forEach(function (id) {
      var c = getCatalog(id); if (!c || CATALOG.indexOf(c) < 0) return;   // drafts cannot be enrolled in
      var course = courseFromCatalog(c);
      CATALOG.splice(CATALOG.indexOf(c), 1);
      COURSES.push(course);
      STUDENT.enrolled[id] = (course.cohorts.filter(function (h) { return h.status === 'open'; })[0] || course.cohorts[0]).id;
    });
  })();

  // Staff-side demo state that lives in the browser: imported students, bulk course assignments, merged courses.
  function saved(k) { try { return JSON.parse(localStorage.getItem('uw.' + k) || '[]') || []; } catch (e) { return []; } }
  saved('imported').forEach(function (s) { if (!STUDENTS.some(function (x) { return x.id === s.id; })) STUDENTS.push(s); });
  saved('assigns').forEach(function (a) {
    var s = STUDENTS.filter(function (x) { return x.id === a.sid; })[0];
    if (s && !s.enr.some(function (e) { return e.c === a.c; })) s.enr.push({ c: a.c, h: a.h, pct: 0 });
  });
  saved('merges').forEach(function (m) {
    var src = STANDALONE.filter(function (x) { return x.id === m.src; })[0], into = COURSES.filter(function (x) { return x.id === m.into; })[0];
    if (!src || !into) return;
    STANDALONE.splice(STANDALONE.indexOf(src), 1);
    var slots = []; (CURRICULUM[into.id] || []).forEach(function (d, di) { d.l.forEach(function (l, li) { slots.push('d' + (di + 1) + 'p' + (li + 1)); }); });
    var h = { id: src.cohort.id, label: m.label || src.cohort.label, start: m.start || src.cohort.start, end: m.end || src.cohort.end, instructor: src.cohort.instructor,
      status: (m.start || src.cohort.start) > TODAY ? 'upcoming' : 'open', omit: src.lessons < slots.length ? slots.slice(src.lessons) : [],
      merged: { from: src.title, fromId: src.id, on: m.on, students: src.students, lessons: src.lessons, files: src.files } };
    var at = 0; while (at < into.cohorts.length && into.cohorts[at].start && into.cohorts[at].start > h.start) at++;
    into.cohorts.splice(at, 0, h);
    MERGED.push({ src: src, into: into, cohort: h, on: m.on });
  });

  /* ---------- Resources: textbooks, question banks and other material sold as standalone products ----------
     resource { id, title, blurb, type, categories[] (first = main), photo|null, price (0 = free), files[{ id, name, type, kb, sample }],
                delivery:'both'|'online', watermark, about, inside[], authors[], url, status:'published'|'draft', updated, sold }
     A student buys it once and keeps it in their library. 'sample' files can be opened before buying. Staff manage these in
     staff/resources.html. Created or edited ones live in this browser only (uw.resources, uw.resEdits); what the demo student
     owns is uw.library. Every title, price and number below is invented. */
  var RESOURCE_TYPES = ['Textbook', 'Question bank', 'Study guide', 'Cheat sheets', 'Flashcards', 'Template or planner', 'Other'];
  var RES_SEED = [
    { id: 'res-biostats', title: 'High-Yield Biostatistics Handbook', blurb: 'A 148-page handbook that makes biostatistics and epidemiology quick to learn and hard to forget.', type: 'Textbook', categories: ['Step 1', 'Step 2 CK'], photo: null, price: 39,
      files: [{ id: 'f1', name: 'Biostatistics Handbook.pdf', type: 'pdf', kb: 18840, sample: false }, { id: 'f2', name: 'Chapter 1 sample.pdf', type: 'pdf', kb: 1230, sample: true }, { id: 'f3', name: 'Practice problems and answers.pdf', type: 'pdf', kb: 3890, sample: false }],
      delivery: 'both', watermark: true, about: 'Biostatistics is a small part of the exam that is worth a lot of points, and most people lose them to a handful of ideas they never quite learned. This handbook teaches those ideas once, with worked examples, and then gives you 120 problems to make them stick.', inside: ['Sensitivity, specificity and predictive values, with worked examples', 'Study designs and bias at a glance', 'Hypothesis testing without the math anxiety', '120 practice problems with full explanations'], authors: ['Dr. Nadia Karimi'], url: 'https://usmlewise.com/biostatistics-handbook', status: 'published', updated: '2026-11-20', sold: 214 },
    { id: 'res-step2-algos', title: 'Step 2 CK Clinical Algorithms Pack', blurb: 'The management algorithms CK keeps asking about, one clean page each. Print them or keep them on your tablet.', type: 'Cheat sheets', categories: ['Step 2 CK', 'Step 3'], photo: null, price: 29,
      files: [{ id: 'f1', name: 'Clinical algorithms (full set).pdf', type: 'pdf', kb: 9830, sample: false }, { id: 'f2', name: 'Printable one-pagers.zip', type: 'zip', kb: 14540, sample: false }, { id: 'f3', name: 'Sample: chest pain algorithm.pdf', type: 'pdf', kb: 410, sample: true }],
      delivery: 'both', watermark: true, about: 'Every algorithm is one page: the first question to ask, the branch points, and the next step. Built for the last two weeks before the exam, when you want to see the whole map quickly.', inside: ['42 algorithms across medicine, surgery, OB/GYN, pediatrics and psychiatry', 'A printable one-page version of each', 'The "next best step" cue for every branch'], authors: ['Dr. Omar Siddiqui'], url: '', status: 'published', updated: '2026-10-28', sold: 167 },
    { id: 'res-interview-kit', title: 'Residency Interview Answer Templates', blurb: 'Fill-in templates and example answers for the questions every program asks.', type: 'Template or planner', categories: ['Match'], photo: 'assets/img/courses/interview-prep.webp', price: 15,
      files: [{ id: 'f1', name: 'Answer worksheet templates.docx', type: 'docx', kb: 310, sample: false }, { id: 'f2', name: 'Example answers.pdf', type: 'pdf', kb: 1130, sample: false }, { id: 'f3', name: 'Mock interview scorecard.xlsx', type: 'xlsx', kb: 64, sample: false }, { id: 'f4', name: 'Example answers (first three).pdf', type: 'pdf', kb: 220, sample: true }],
      delivery: 'both', watermark: false, about: 'Most people know what they want to say and still ramble. These templates give every answer a shape, and the example answers show what a strong one sounds like out loud.', inside: ['Templates for the 12 most common questions', 'Strong and weak example answers, side by side', 'A scorecard to rate your own mock interviews'], authors: ['Dr. Priya Raman'], url: '', status: 'published', updated: '2026-09-14', sold: 96 },
    { id: 'res-planner', title: 'Step 1 Ten-Week Study Planner', blurb: 'A free spreadsheet that turns your exam date into a weekly plan you can keep.', type: 'Template or planner', categories: ['Step 1'], photo: 'assets/img/courses/step1-plan.webp', price: 0,
      files: [{ id: 'f1', name: 'Ten-week study planner.xlsx', type: 'xlsx', kb: 88, sample: false }],
      delivery: 'both', watermark: false, about: 'Enter your exam date and your weekly hours and the planner lays out what to study each day, with catch-up days built in.', inside: ['A week-by-week plan with catch-up days', 'A tracker for practice question scores', 'Works in Excel and Google Sheets'], authors: ['Dr. Priya Raman'], url: '', status: 'published', updated: '2026-08-02', sold: 1204 },
    { id: 'res-pharm-cards', title: 'Pharmacology Mnemonics Flashcards', blurb: 'The drug lists you have to know, as short cards with the mnemonic that makes each one stick.', type: 'Flashcards', categories: ['Step 1'], photo: null, price: 24,
      files: [{ id: 'f1', name: 'Pharmacology flashcards (Anki deck).apkg', type: 'other', kb: 6650, sample: false }],
      delivery: 'both', watermark: false, about: '', inside: [], authors: ['Dr. Omar Siddiqui'], url: '', status: 'draft', updated: '2026-12-05', sold: 0 }
  ];
  var RESOURCES = [];
  // add the fields the shared card builders expect from a course (short, format, exam), so one thumbnail and one price line serve both
  function normRes(r) { r.short = r.title; r.format = r.type; r.exam = (r.categories && r.categories[0]) || 'Other'; r.isResource = true; r.files = r.files || []; r.inside = r.inside || []; r.authors = r.authors || []; return r; }
  function loadResources() {
    var made = []; try { made = JSON.parse(localStorage.getItem('uw.resources') || '[]') || []; } catch (e) {}
    var edits = savedObj('resEdits'); RESOURCES.length = 0;
    RES_SEED.map(function (r) { return JSON.parse(JSON.stringify(r)); }).concat(made).forEach(function (r) {
      var e = edits[r.id]; if (e && e.deleted) return; if (e) Object.keys(e).forEach(function (k) { r[k] = e[k]; });
      r.created = made.some(function (x) { return x.id === r.id; }); RESOURCES.push(normRes(r));
    });
  }
  loadResources();
  function getResource(id) { return RESOURCES.filter(function (r) { return r.id === id; })[0] || null; }
  // a course or a resource: anything with a price that a promotion, an announcement button or a code can point at
  function getProduct(id) { return getCourse(id) || getResource(id); }
  function libraryIds() { var add = []; try { add = JSON.parse(localStorage.getItem('uw.libAdd') || '[]') || []; } catch (e) {} return ['res-biostats'].concat(add.filter(function (id) { return id !== 'res-biostats'; })); }
  function ownsResource(id) { return libraryIds().indexOf(id) > -1; }
  function ownsProduct(id) { return isOwned(id) || ownsResource(id); }
  function fileKind(name) { var e = (String(name).split('.').pop() || '').toLowerCase(); return { pdf: 'pdf', epub: 'epub', docx: 'docx', doc: 'docx', xlsx: 'xlsx', xls: 'xlsx', csv: 'xlsx', pptx: 'pptx', ppt: 'pptx', zip: 'zip' }[e] || 'other'; }
  function totalKb(r) { return r.files.reduce(function (n, f) { return n + (f.kb || 0); }, 0); }

  /* ---------- Mentors ----------
     mentor { id, name, title, email, bio, topics[], status:'active'|'inactive', joined, last }
     A course can have several mentors and a mentor can teach several courses (course page, About tab). Which one LEADS a given
     cohort is the cohort's `instructor` (a mentor's name). Staff manage this in staff/mentors.html and in the course editor;
     the assignments and any new or edited mentors live in this browser only (uw.mentors, uw.mentorEdits, uw.courseMentors).
     Every name, email and bio is invented. */
  var MENTOR_TITLES = ['Instructor', 'Co-instructor', 'Guest mentor', 'Advisor'];
  var MENTOR_SEED = [
    { id: 'omar', name: INSTRUCTORS.omar, title: 'Instructor', email: 'omar@example.com', bio: 'Internal medicine physician who teaches the high-yield systems courses. Known for turning pathology into a story you can retell.', topics: ['Step 1', 'Cardiology', 'Pulmonology'], status: 'active', joined: '2024-03-12', last: '2026-12-04' },
    { id: 'priya', name: INSTRUCTORS.priya, title: 'Instructor', email: 'priya@example.com', bio: 'Leads the interview and Match programs and has coached hundreds of applicants through their cycle.', topics: ['Interviews', 'Match', 'Step 1'], status: 'active', joined: '2024-05-20', last: '2026-12-02' },
    { id: 'nadia', name: INSTRUCTORS.nadia, title: 'Instructor', email: 'nadia@example.com', bio: 'Teaches clinical science for Step 2 CK and Step 3, with a focus on how the exam asks about management.', topics: ['Step 2 CK', 'Step 3', 'Biostatistics'], status: 'active', joined: '2024-09-03', last: '2026-12-05' },
    { id: 'amir', name: 'Dr. Amir Haddad', title: 'Guest mentor', email: 'amir@example.com', bio: 'Clinical pharmacologist who joins as a guest for drug and toxicology sessions.', topics: ['Pharmacology', 'Toxicology'], status: 'active', joined: '2026-10-08', last: '2026-11-18' },
    { id: 'lena', name: 'Dr. Lena Kovacs', title: 'Advisor', email: 'lena@example.com', bio: 'Research mentor who advises on case reports, study design and getting a first paper submitted.', topics: ['Research', 'Match'], status: 'active', joined: '2025-11-14', last: '2026-10-30' },
    { id: 'samuel', name: 'Dr. Samuel Okoro', title: 'Instructor', email: 'samuel@example.com', bio: 'Taught the neurology and behavioral science sessions until 2025.', topics: ['Neurology', 'Behavioral science'], status: 'inactive', joined: '2024-04-02', last: '2025-08-14' }
  ];
  // who teaches what, to begin with (a course can have several). Staff change this in the course editor or on the Mentors page.
  var COURSE_MENTORS = { 'step1-crash': ['omar', 'priya'], 'step2-crash': ['nadia', 'omar'], 'interview-prep': ['priya', 'nadia'], 'step3-crash': ['nadia', 'omar'], 'eras-cv': ['priya', 'nadia'], 'research-wise': ['omar', 'priya', 'nadia'], 'step1-plan': ['priya', 'omar'], 'slides-biostats': ['nadia', 'omar'] };
  var COURSE_STUDENTS = { 'step1-crash': 392, 'step2-crash': 131, 'interview-prep': 312, 'slides-biostats': 24 };   // same totals as the Courses page
  var MENTORS = [];
  function loadMentors() {
    var made = []; try { made = JSON.parse(localStorage.getItem('uw.mentors') || '[]') || []; } catch (e) {}
    var edits = savedObj('mentorEdits'); MENTORS.length = 0;
    MENTOR_SEED.map(function (m) { return JSON.parse(JSON.stringify(m)); }).concat(made).forEach(function (m) {
      var e = edits[m.id]; if (e && e.deleted) return; if (e) Object.keys(e).forEach(function (k) { m[k] = e[k]; });
      m.created = made.some(function (x) { return x.id === m.id; }); MENTORS.push(m);
    });
  }
  loadMentors();
  function getMentor(id) { return MENTORS.filter(function (m) { return m.id === id; })[0] || null; }
  function mentorByName(name) { return MENTORS.filter(function (m) { return m.name === name; })[0] || null; }
  function courseMentorIds(courseId) {
    var ov = savedObj('courseMentors'), ids = ov[courseId] || COURSE_MENTORS[courseId];
    if (!ids) { var c = getCatalog(courseId); ids = ((c && c.mentors) || []).map(function (n) { var m = mentorByName(n); return m && m.id; }).filter(Boolean); }   // a course made with New course lists names
    return ids.filter(function (id) { return !!getMentor(id); });
  }
  function courseMentors(courseId) { return courseMentorIds(courseId).map(getMentor); }
  function setCourseMentors(courseId, ids) { var ov = savedObj('courseMentors'); ov[courseId] = ids; try { localStorage.setItem('uw.courseMentors', JSON.stringify(ov)); } catch (e) {} }
  function mentorCourseIds(id) { return allCourses().filter(function (c) { return courseMentorIds(c.id).indexOf(id) > -1; }).map(function (c) { return c.id; }); }
  // courses, cohorts they lead (a cohort's instructor is a name) and the students in their courses
  function mentorStats(m) {
    var ids = mentorCourseIds(m.id), led = 0, students = 0, ledBy = {};
    ids.forEach(function (cid) { var c = getCourse(cid) || getCatalog(cid); var n = ((c && c.cohorts) || []).filter(function (h) { return h.instructor === m.name; }).length; if (n) ledBy[cid] = n; led += n; students += COURSE_STUDENTS[cid] || 0; });
    return { courses: ids, cohorts: led, students: students, ledBy: ledBy };
  }

  // Every course staff can assign: the ones the demo student owns plus the ones on sale.
  function allCourses() { return COURSES.concat(CATALOG.concat(DRAFTS).map(courseFromCatalog)); }

  var M_ = window.MOCK = {
    TODAY: TODAY, STUDENT: STUDENT, STAFF: STAFF, COURSES: COURSES, CATALOG: CATALOG, CREATED: CREATED, DRAFTS: DRAFTS, CURRICULUM: CURRICULUM, getCatalog: getCatalog, isOwned: isOwned, CATEGORIES: CATEGORIES, categoriesOf: categoriesOf, SERVICES: SERVICES,
    STUDENTS: STUDENTS, STANDALONE: STANDALONE, MERGED: MERGED, allCourses: allCourses, ANNOUNCEMENTS: ANNOUNCEMENTS, ACTIVITY: ACTIVITY, INSTRUCTORS: INSTRUCTORS,
    seedProgress: seedProgress, getCourse: getCourse, getCohort: getCohort, getLessons: getLessons, getLesson: getLesson,
    hash: hash, rnd: rnd, addDays: addDays,
    PROMOS: PROMOS, promoStatus: promoStatus, promoPrice: promoPrice, promoApplies: promoApplies, promoUses: promoUses, sellable: sellable, saleFor: saleFor,
    announcementsFor: announcementsFor, annReaches: annReaches, reloadAnnouncements: loadAnnouncements,
    NOTE_SEED: NOTE_SEED, noteSeed: noteSeed,
    MENTORS: MENTORS, MENTOR_TITLES: MENTOR_TITLES, COURSE_STUDENTS: COURSE_STUDENTS, getMentor: getMentor, mentorByName: mentorByName, courseMentorIds: courseMentorIds, courseMentors: courseMentors, setCourseMentors: setCourseMentors, mentorCourseIds: mentorCourseIds, mentorStats: mentorStats, reloadMentors: loadMentors,
    RESOURCES: RESOURCES, RESOURCE_TYPES: RESOURCE_TYPES, getResource: getResource, getProduct: getProduct, libraryIds: libraryIds, ownsResource: ownsResource, ownsProduct: ownsProduct, reloadResources: loadResources, fileKind: fileKind, totalKb: totalKb, sizeStr: sizeStr
  };
})();
