<?php
/**
 * Blog post data source.
 * No database: posts are defined here as a plain PHP array.
 *
 * To add a post: copy a block, give it a unique `slug`, and fill in the fields.
 * `date` is ISO (YYYY-MM-DD). `category` must match one of $blogCategories below.
 * `image` is optional: when empty, the listing renders a category-colored cover.
 * `body` is the full article HTML, rendered at /blog/<slug> by blog-post.php.
 *
 * `category: 'awards'` posts are research-award write-ups. They no longer live
 * in this file: they come from the CRM (data/awards.php, managed at
 * https://team.manikmadaan.com/admin/research-awards). They do NOT appear
 * in the general blog listing -- they live on their own page at
 * /research-awards (research-awards.php) and surface in the awards carousel on
 * research pages (partials/awards-carousel.php). Use the helpers below rather
 * than comparing the category string by hand.
 *
 * Returned to the page as $blogPosts (already sorted newest-first).
 *
 * NOTE: this file declares functions and a constant, so every include of it
 * must be require_once.
 */

$blogCategories = [
    'usmle'     => 'USMLE Prep',
    'match'     => 'Residency Match',
    'research'  => 'Research',
    'rotations' => 'Clinical Rotations',
    'img-life'  => 'IMG Life',
    'awards'    => 'Research Awards',
];

/** The category whose posts are award write-ups rather than blog articles. */
const USMLEWISE_AWARDS_CATEGORY = 'awards';

require_once __DIR__ . '/awards.php';

function usmlewise_post_is_award(array $post): bool
{
    return ($post['category'] ?? '') === USMLEWISE_AWARDS_CATEGORY;
}

/**
 * Canonical path for a post, and the single source of truth for post links.
 *
 * Award write-ups sit under /research-awards/<slug> so the recognition lives
 * with the research work instead of in the general blog; every other category
 * stays at /blog/<slug>. blog-post.php renders both and 301s the wrong prefix
 * to the right one, so an old /blog/<award-slug> link keeps working.
 */
function usmlewise_post_url(array $post): string
{
    $base = usmlewise_post_is_award($post) ? '/research-awards/' : '/blog/';
    return $base . ($post['slug'] ?? '');
}

/** Award write-ups only, keeping the source array's newest-first order. */
function usmlewise_award_posts(array $posts): array
{
    return array_values(array_filter($posts, 'usmlewise_post_is_award'));
}

/** What the general blog lists: everything except the award write-ups. */
function usmlewise_blog_feed_posts(array $posts): array
{
    return array_values(array_filter($posts, static function (array $p): bool {
        return !usmlewise_post_is_award($p);
    }));
}

$blogPosts = [
    [
        'slug'     => 'how-to-interpret-abg-usmle',
        'title'    => 'ABG Interpretation for the USMLE: Step-by-Step Method With Worked Examples',
        'excerpt'  => 'Six steps, in the same order every time: check the numbers, name the primary disorder, test compensation, then the anion gap and the delta ratio. Seven worked gases you can reproduce in our free Acid-Base Interpreter.',
        'meta_title'       => 'ABG Interpretation: 6 Steps With Examples (USMLE)',
        'meta_description' => 'Interpret any ABG for the USMLE in six steps: primary disorder, Winter formula, anion gap and delta ratio, with seven worked examples and a free ABG tool.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 10,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-abg-interpreter.webp',
        'body'     => <<<'HTML'
            <p>An arterial blood gas looks like four numbers and a headache. On Step 1 and Step 2 CK it is really a short routine: the same six steps, in the same order, every time. Follow them and the "mixed disorder" questions that scare people turn into ordinary arithmetic.</p>
            <p>This guide walks through the six steps, then applies them to seven worked gases. Every example matches a preset case in our free <a href="/acid-base-interpreter">Acid-Base Interpreter</a>, so you can click the case (or type the numbers in) and watch the tool run the same steps while you check your own work.</p>

            <h2>The Six Steps at a Glance</h2>
            <ol>
              <li><strong>Do the numbers fit?</strong> Check pH, PaCO2 and HCO3 against each other.</li>
              <li><strong>Acidemia or alkalemia?</strong> Look at the pH alone.</li>
              <li><strong>What is the primary disorder?</strong> Which of PaCO2 and HCO3 moved in the direction that explains the pH?</li>
              <li><strong>Is compensation appropriate?</strong> If not, there is a second disorder.</li>
              <li><strong>What is the anion gap?</strong> Calculate it even when the HCO3 looks normal.</li>
              <li><strong>What is the delta ratio?</strong> It tells you whether a high-gap acidosis is hiding another process.</li>
            </ol>

            <h2>Step 1: Do the Numbers Fit?</h2>
            <p>The Henderson-Hasselbalch relationship can be written in a form that needs no logarithms: <strong>[H+] (nmol/L) = 24 &times; PaCO2 / HCO3</strong>. Compare the result with the pH using this short table:</p>
            <table>
              <thead>
                <tr><th>pH</th><th>[H+] in nmol/L</th></tr>
              </thead>
              <tbody>
                <tr><td>7.00</td><td>100</td></tr>
                <tr><td>7.10</td><td>80</td></tr>
                <tr><td>7.20</td><td>63</td></tr>
                <tr><td>7.30</td><td>50</td></tr>
                <tr><td>7.40</td><td>40</td></tr>
                <tr><td>7.50</td><td>32</td></tr>
                <tr><td>7.60</td><td>25</td></tr>
              </tbody>
            </table>
            <p>Example: pH 7.19, PaCO2 19, HCO3 7. The formula gives 24 &times; 19 / 7 = 65, which matches a pH just under 7.20. The numbers fit.</p>
            <p>A caution: most blood gas analyzers print a bicarbonate that is calculated from the pH and PaCO2, so on a real printout it will always fit. The check earns its keep when the HCO3 comes from a separate chemistry panel, or when an exam question gives you numbers that cannot all be true.</p>

            <h2>Step 2: Acidemia or Alkalemia?</h2>
            <p>Normal pH is about 7.35 to 7.45. Below 7.35 is an acidemia, above 7.45 is an alkalemia. The process that causes it (acidosis or alkalosis) is a separate idea, and one patient can have several at once. A normal pH does not rule out a disorder: if the pH is normal but PaCO2 and HCO3 are both abnormal, suspect two opposing processes. Compensation almost never pushes the pH all the way back to 7.40.</p>

            <h2>Step 3: Name the Primary Disorder</h2>
            <p>Ask which value moved in a way that explains the pH. HCO3 is the metabolic number and PaCO2 is the respiratory number, so:</p>
            <table>
              <thead>
                <tr><th>pH</th><th>PaCO2</th><th>HCO3</th><th>Primary disorder</th></tr>
              </thead>
              <tbody>
                <tr><td>Low</td><td>Normal or low</td><td>Low</td><td>Metabolic acidosis</td></tr>
                <tr><td>Low</td><td>High</td><td>Normal or high</td><td>Respiratory acidosis</td></tr>
                <tr><td>High</td><td>Normal or high</td><td>High</td><td>Metabolic alkalosis</td></tr>
                <tr><td>High</td><td>Low</td><td>Normal or low</td><td>Respiratory alkalosis</td></tr>
              </tbody>
            </table>
            <p>The shortcut: in a <strong>metabolic</strong> disorder, pH and HCO3 move in the same direction. In a <strong>respiratory</strong> disorder, pH and PaCO2 move in opposite directions.</p>

            <h2>Step 4: Is the Compensation Appropriate?</h2>
            <p>The body answers every primary disorder with a predictable response. If the measured value is not close to the predicted one, a second primary disorder is present.</p>
            <table>
              <thead>
                <tr><th>Primary disorder</th><th>Expected compensation</th><th>If the measured value is off</th></tr>
              </thead>
              <tbody>
                <tr><td>Metabolic acidosis</td><td>PaCO2 = 1.5 &times; HCO3 + 8, plus or minus 2 (Winter formula)</td><td>Higher: also respiratory acidosis. Lower: also respiratory alkalosis.</td></tr>
                <tr><td>Metabolic alkalosis</td><td>PaCO2 rises about 0.7 for each 1 rise in HCO3</td><td>Much higher or lower: a second respiratory process</td></tr>
                <tr><td>Respiratory acidosis</td><td>HCO3 rises 1 per 10 rise in PaCO2 (acute), 3.5 per 10 (chronic)</td><td>Above the chronic value: also metabolic alkalosis. Below the acute value: also metabolic acidosis.</td></tr>
                <tr><td>Respiratory alkalosis</td><td>HCO3 falls 2 per 10 fall in PaCO2 (acute), 4 per 10 (chronic)</td><td>Above the acute value: also metabolic alkalosis. Below the chronic value: also metabolic acidosis.</td></tr>
              </tbody>
            </table>
            <p>Two extra tricks. In a metabolic acidosis, the PaCO2 should be roughly the last two digits of the pH (pH 7.25 predicts a PaCO2 near 25), which is a fast sanity check when you do not want to run Winter. And for a respiratory acidosis, the pH tells you how long it has been going on: it falls about 0.08 per 10 mmHg rise in PaCO2 when acute, and only about 0.03 per 10 when the kidneys have had days to compensate.</p>
            <p>Textbooks disagree slightly on these constants (some use 0.6 for metabolic alkalosis, or 3 to 4 for chronic respiratory acidosis). Exam answer choices are built with enough separation that the small differences do not change the answer.</p>

            <h2>Step 5: Calculate the Anion Gap</h2>
            <p><strong>Anion gap = Na - (Cl + HCO3).</strong> A normal gap is about 8 to 12. Albumin is the main unmeasured anion, so a low albumin hides a high gap: add 2.5 to the gap for every 1 g/dL that albumin is below 4.</p>
            <p>Always calculate the gap in a metabolic acidosis, and calculate it even when the HCO3 looks fine, because a gap can sit inside a normal-looking gas (see case 6 below).</p>
            <ul>
              <li><strong>High anion gap acidosis</strong> means an acid was added. The classic list is MUDPILES: Methanol, Uremia, DKA (and other ketoacidosis), Propylene glycol, Iron or Isoniazid, Lactic acidosis, Ethylene glycol, Salicylates.</li>
              <li><strong>Normal gap (hyperchloremic) acidosis</strong> means bicarbonate was lost, and chloride rose to replace it. Think diarrhea, renal tubular acidosis, acetazolamide, early renal failure, and large volumes of normal saline.</li>
              <li>To tell diarrhea from RTA, use the <strong>urine anion gap</strong> (urine Na + K - Cl). It is negative in diarrhea, because the kidney is excreting plenty of ammonium (as NH4Cl), and positive in RTA, because it cannot.</li>
            </ul>

            <h2>Step 6: The Delta Ratio</h2>
            <p>A high-gap acidosis should use up bicarbonate roughly one for one with the rise in the gap. The delta ratio compares them:</p>
            <p><strong>Delta ratio = (anion gap - 12) / (24 - HCO3)</strong></p>
            <table>
              <thead>
                <tr><th>Delta ratio</th><th>Interpretation</th></tr>
              </thead>
              <tbody>
                <tr><td>Under 0.4</td><td>Normal gap (hyperchloremic) acidosis</td></tr>
                <tr><td>0.4 to 0.8</td><td>High gap and normal gap acidosis together</td></tr>
                <tr><td>0.8 to 2</td><td>Pure high gap acidosis</td></tr>
                <tr><td>Over 2</td><td>High gap acidosis plus a metabolic alkalosis (or a chronically high HCO3)</td></tr>
              </tbody>
            </table>

            <h2>Seven Worked Examples</h2>
            <p>Each case below is a preset in the <a href="/acid-base-interpreter">Acid-Base Interpreter</a>. Work it yourself first, then compare.</p>

            <h3>Case 1: DKA (pH 7.19, PaCO2 19, HCO3 7, Na 136, Cl 98)</h3>
            <p>Acidemia with a low HCO3 is a metabolic acidosis. Winter formula: 1.5 &times; 7 + 8 = 18.5 (range 16.5 to 20.5), and the PaCO2 of 19 is inside it, so compensation is appropriate. Anion gap = 136 - (98 + 7) = 31, which is high. Delta ratio = (31 - 12) / (24 - 7) = 1.1, so the acidosis is purely a high gap one. <strong>Answer: high anion gap metabolic acidosis with appropriate respiratory compensation.</strong></p>

            <h3>Case 2: Vomiting (pH 7.50, PaCO2 48, HCO3 37, Na 138, Cl 90)</h3>
            <p>Alkalemia with a high HCO3 is a metabolic alkalosis. Expected PaCO2 = 40 + 0.7 &times; (37 - 24), about 49, and the measured 48 matches, so the respiratory response is appropriate. The anion gap is normal (138 - 127 = 11). Loss of gastric acid (HCl) leaves bicarbonate behind. <strong>Answer: metabolic alkalosis, appropriately compensated.</strong> Because the cause is chloride loss, the urine chloride is low (under about 20) and the alkalosis corrects with saline.</p>

            <h3>Case 3: Opioid overdose (pH 7.17, PaCO2 75, HCO3 26)</h3>
            <p>Acidemia with a high PaCO2 is a respiratory acidosis. For an acute process, HCO3 should rise about 1 per 10 mmHg, giving about 27.5. It is 26, so this is acute. A chronic process would have pushed it toward 36. <strong>Answer: acute respiratory acidosis.</strong></p>

            <h3>Case 4: Chronic COPD (pH 7.32, PaCO2 70, HCO3 35)</h3>
            <p>Same primary disorder, different timeline. Acute compensation would predict an HCO3 near 27. Chronic compensation (3.5 per 10) predicts about 34.5, and the measured 35 fits. The pH is also much closer to normal than in case 3 despite a similar PaCO2. <strong>Answer: chronic respiratory acidosis.</strong> A COPD patient whose PaCO2 suddenly rises well above this baseline is the one who is tiring out.</p>

            <h3>Case 5: Aspirin overdose (pH 7.41, PaCO2 18, HCO3 11, Na 138, Cl 100)</h3>
            <p>The pH looks normal, but HCO3 and PaCO2 are both very low, so two processes are fighting. Anion gap = 138 - (100 + 11) = 27, so there is a high gap metabolic acidosis. Winter formula predicts a PaCO2 of 1.5 &times; 11 + 8 = 24.5 (range 22.5 to 26.5). The measured 18 is lower, which means a second process is blowing off extra CO2. <strong>Answer: high anion gap metabolic acidosis plus respiratory alkalosis</strong>, the signature of salicylate toxicity (direct stimulation of the respiratory center plus uncoupled oxidative phosphorylation).</p>

            <h3>Case 6: Sepsis and vomiting (pH 7.40, PaCO2 40, HCO3 24, Na 140, Cl 90)</h3>
            <p>Every number on the gas is normal. This is why you calculate the gap anyway: 140 - (90 + 24) = 26, which is high. A gap that high should have eaten bicarbonate down to about 10, yet the HCO3 is 24. The delta ratio's denominator is zero, a signal that something is adding bicarbonate. <strong>Answer: high anion gap metabolic acidosis (lactate from sepsis) together with a metabolic alkalosis (from vomiting), hiding behind a normal gas.</strong></p>

            <h3>Case 7: Severe diarrhea (pH 7.28, PaCO2 28, HCO3 13, Na 136, Cl 112)</h3>
            <p>Metabolic acidosis. Winter formula predicts 1.5 &times; 13 + 8 = 27.5, and the PaCO2 of 28 fits. The anion gap is 136 - (112 + 13) = 11, which is normal, so this is a normal gap (hyperchloremic) acidosis from bicarbonate loss in the stool. <strong>Answer: normal anion gap metabolic acidosis with appropriate compensation.</strong></p>

            <h2>Mistakes That Cost Points</h2>
            <ul>
              <li><strong>Declaring a gas normal because the pH is normal.</strong> Look at PaCO2 and HCO3 every time.</li>
              <li><strong>Skipping the anion gap when HCO3 is normal.</strong> Case 6 is the pattern.</li>
              <li><strong>Forgetting albumin.</strong> A gap of 12 in a patient with an albumin of 2 is really about 17.</li>
              <li><strong>Applying Winter formula to the wrong disorder.</strong> It is only for metabolic acidosis.</li>
              <li><strong>Mixing up acute and chronic respiratory disorders.</strong> The HCO3 and the pH give it away.</li>
              <li><strong>Treating the delta ratio as exact.</strong> It is a clue that a second process exists, not a measurement of it.</li>
            </ul>

            <h2>Practice It, Then Test Yourself</h2>
            <p>Open the <a href="/acid-base-interpreter">Acid-Base Interpreter</a>, click each preset above, and read the steps it shows next to your own. Then use its "Read the gas" quiz: you are given a patient and a gas, and each answer opens in the tool so you can see where you went wrong. The same cases show up on a Davenport diagram, which makes the idea of an "expected" point very concrete.</p>
            <p>Acid-base disorders also pair naturally with other physiology you are likely reviewing right now. See how pH shifts hemoglobin's oxygen affinity in our guide to the <a href="/blog/oxygen-hemoglobin-dissociation-curve-usmle">oxygen-hemoglobin dissociation curve</a>, how loop and thiazide diuretics cause a contraction alkalosis in our <a href="/blog/diuretics-usmle-nephron-guide">diuretics guide</a>, and what COPD and pulmonary edema sound like in <a href="/blog/lung-exam-findings-usmle">lung exam findings for the USMLE</a>.</p>
            <p>When you are ready to turn knowledge into question practice, the <a href="/qbank">USMLE Wise Qbank</a> has Step 1 questions you can start free.</p>
            <p><em>These formulas are teaching approximations for exam preparation. They are not a substitute for clinical judgment or for treating a patient.</em></p>
            HTML,
    ],
    [
        'slug'     => 'oxygen-hemoglobin-dissociation-curve-usmle',
        'title'    => 'Oxygen Dissociation Curve: Right vs Left Shift, P50 and Mnemonics (USMLE)',
        'excerpt'  => 'Why the curve is S-shaped, what moves it, why carbon monoxide and anemia are different problems, and the numbers worth memorizing. Try every shift yourself in our free interactive curve.',
        'meta_title'       => 'Oxygen Dissociation Curve: Right vs Left Shift (USMLE)',
        'meta_description' => 'The oxyhemoglobin dissociation curve for the USMLE: right and left shifts, P50, CO, methemoglobin and fetal Hb. Free interactive curve.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-oxygen-curve.webp',
        'body'     => <<<'HTML'
            <p>The oxygen-hemoglobin dissociation curve is one of the most reliably tested pictures in Step 1 physiology, and one of the most commonly misread. Students memorize "right shift is bad" or "left shift is bad" without knowing why, and then lose points on the variants: carbon monoxide, anemia, fetal blood, stored blood, high altitude.</p>
            <p>This guide builds the curve from the ground up, then walks through every shift and every trap. You can follow along in our free <a href="/oxygen-dissociation-curve">interactive oxygen dissociation curve</a>: change the pH, PCO2, temperature, 2,3-BPG, carbon monoxide, methemoglobin or hemoglobin level and watch the curve, the P50 and the oxygen delivery change together.</p>

            <h2>Why the Curve Is S-Shaped</h2>
            <p>Hemoglobin has four subunits, and binding oxygen to one subunit makes the others grab oxygen more easily. This is <strong>positive cooperativity</strong>. Hemoglobin shifts from a low-affinity <strong>tense (T) state</strong> to a high-affinity <strong>relaxed (R) state</strong> as oxygen loads. The result is a sigmoid curve rather than a hyperbola.</p>
            <p>The shape is a design feature with two halves:</p>
            <ul>
              <li><strong>The flat top (PO2 above about 60 mmHg).</strong> Saturation stays near 90% to 100% even if the alveolar PO2 drops. The lungs load oxygen reliably.</li>
              <li><strong>The steep middle (PO2 about 20 to 60 mmHg).</strong> A small drop in tissue PO2 releases a large amount of oxygen. The tissues unload oxygen efficiently.</li>
            </ul>
            <p>This is also why 60 mmHg is the number that matters clinically: at a PaO2 of 60 the saturation is about 90%, and below that you fall off the flat part of the curve and saturation drops fast.</p>

            <h2>Four Numbers Worth Memorizing</h2>
            <table>
              <thead>
                <tr><th>PO2</th><th>Hemoglobin saturation</th><th>Where it appears</th></tr>
              </thead>
              <tbody>
                <tr><td>100 mmHg</td><td>About 97% to 98%</td><td>Normal arterial blood</td></tr>
                <tr><td>60 mmHg</td><td>About 90%</td><td>The threshold for respiratory failure and oxygen therapy</td></tr>
                <tr><td>40 mmHg</td><td>About 75%</td><td>Normal mixed venous blood (25% of the oxygen has been unloaded)</td></tr>
                <tr><td>About 27 mmHg (P50)</td><td>50%</td><td>The PO2 at which hemoglobin is half saturated</td></tr>
              </tbody>
            </table>
            <p><strong>P50</strong> is the standard way to describe where the curve sits. A higher P50 means a right-shifted curve (lower affinity). A lower P50 means a left-shifted curve (higher affinity).</p>

            <h2>Right Shift: Hemoglobin Lets Go</h2>
            <p>A right shift (higher P50, lower affinity) means hemoglobin releases oxygen more readily at the same PO2. It is what you want in working muscle, which is acidic, hot, full of CO2 and burning oxygen. The mnemonic: <strong>CADET, face Right</strong>.</p>
            <ul>
              <li><strong>C</strong>O2 increased</li>
              <li><strong>A</strong>cid (lower pH)</li>
              <li><strong>D</strong>PG (2,3-bisphosphoglycerate) increased</li>
              <li><strong>E</strong>xercise</li>
              <li><strong>T</strong>emperature increased</li>
            </ul>
            <p>The effect of CO2 and H+ on hemoglobin affinity is called the <strong>Bohr effect</strong>. The reverse relationship, where oxygenation of hemoglobin helps it release CO2 and H+ in the lung, is the <strong>Haldane effect</strong>. Together they couple oxygen loading to carbon dioxide unloading.</p>
            <p>2,3-BPG deserves its own sentence. It binds the beta chains of deoxygenated hemoglobin and stabilizes the T state. It rises in chronic hypoxia, at high altitude and in chronic anemia, and it makes sense: the body is buying easier oxygen release at the tissues.</p>

            <h2>Left Shift: Hemoglobin Holds On</h2>
            <p>A left shift (lower P50, higher affinity) means hemoglobin grips oxygen more tightly. That helps loading in the lungs or placenta and hurts unloading in the tissues.</p>
            <ul>
              <li>Decreased CO2, decreased temperature, increased pH (alkalemia)</li>
              <li>Decreased 2,3-BPG</li>
              <li><strong>Fetal hemoglobin (HbF)</strong></li>
              <li><strong>Carbon monoxide</strong> (carboxyhemoglobin)</li>
              <li><strong>Methemoglobin</strong></li>
            </ul>

            <h3>Fetal Hemoglobin</h3>
            <p>HbF has gamma chains in place of beta chains, and gamma chains bind 2,3-BPG poorly. Without that stabilizing effect, HbF has a higher oxygen affinity (P50 around 19 to 20 mmHg) than the mother's HbA. That gradient is how oxygen moves from maternal to fetal blood across the placenta.</p>

            <h3>Stored Blood</h3>
            <p>Banked red cells lose 2,3-BPG over time, so the curve shifts left and the transfused blood is initially reluctant to give up oxygen. The 2,3-BPG level recovers after transfusion. It is a favorite quiz fact in massive transfusion scenarios.</p>

            <h3>High Altitude</h3>
            <p>Hypoxia drives hyperventilation, which causes a respiratory alkalosis (a left-shifting force). Over days, 2,3-BPG rises, which offsets that effect. The net result is a curve that stays roughly where it was or shifts slightly right, with the added benefit of polycythemia increasing oxygen capacity. Acetazolamide speeds the renal compensation for the alkalosis and is used for acute mountain sickness.</p>

            <h2>Shape Versus Capacity: Why Anemia Is Not a Shift</h2>
            <p>Shifts change how tightly hemoglobin holds oxygen. A separate problem is how much hemoglobin there is, or how much of it is usable. Oxygen content in blood is:</p>
            <p><strong>CaO2 = (1.34 &times; Hb &times; SaO2) + (0.003 &times; PaO2)</strong></p>
            <p>Take a normal patient: Hb 15 g/dL, saturation 98%, PaO2 100 mmHg. Content is about 1.34 &times; 15 &times; 0.98 + 0.3 = <strong>20 mL O2 per dL</strong>. Oxygen delivery is cardiac output times content, so at 5 L/min delivery is about 5 &times; 20 &times; 10 = <strong>1,000 mL/min</strong>.</p>
            <p>Now drop the hemoglobin to 7 g/dL. The curve is unchanged, the saturation is still 98% and the PaO2 is still 100. But content falls to about 9.5 mL/dL and delivery to roughly 475 mL/min at the same cardiac output. The patient is short of oxygen with a normal PaO2 and a normal saturation. The body responds by raising cardiac output, which you can try with the "Anemia" preset in the <a href="/oxygen-dissociation-curve">oxygen curve tool</a>.</p>
            <p>The dissolved oxygen term (0.003 &times; PaO2) is tiny, which is why raising the PaO2 does almost nothing for an anemic patient.</p>

            <h2>Carbon Monoxide and Methemoglobin: Both Shift and Lower Capacity</h2>
            <p>These two are the favorite traps because they combine a left shift with a loss of usable hemoglobin, and they both fool the pulse oximeter.</p>
            <table>
              <thead>
                <tr><th></th><th>Carbon monoxide poisoning</th><th>Methemoglobinemia</th></tr>
              </thead>
              <tbody>
                <tr><td>What happens</td><td>CO binds hemoglobin with about 200 times the affinity of oxygen</td><td>Iron is oxidized from Fe2+ to Fe3+ and cannot bind oxygen</td></tr>
                <tr><td>Curve</td><td>Left shift, and a lower plateau</td><td>Left shift, and a lower plateau</td></tr>
                <tr><td>PaO2</td><td>Normal</td><td>Normal</td></tr>
                <tr><td>Pulse oximeter</td><td>Falsely normal (reads carboxyhemoglobin as oxyhemoglobin)</td><td>Reads about 85% regardless of the true value</td></tr>
                <tr><td>Clues</td><td>Headache, confusion, house fire or faulty heater, cherry-red skin (uncommon)</td><td>Cyanosis that does not improve with oxygen, chocolate-brown blood</td></tr>
                <tr><td>Triggers</td><td>Smoke inhalation, combustion engines, heaters</td><td>Nitrites, dapsone, benzocaine and other local anesthetics, congenital enzyme deficiency</td></tr>
                <tr><td>Treatment</td><td>100% oxygen, hyperbaric oxygen in severe cases</td><td>Methylene blue (use with caution in G6PD deficiency)</td></tr>
              </tbody>
            </table>
            <p>The diagnostic move for both is <strong>co-oximetry</strong>, which directly measures carboxyhemoglobin and methemoglobin on a blood gas sample. The "CO poisoning" and "Methemoglobinemia" presets in the tool let you see the plateau drop and the content collapse while the PaO2 stays normal.</p>

            <h2>Myoglobin: The Contrast Curve</h2>
            <p>Myoglobin has one heme and no cooperativity, so its curve is a hyperbola, far to the left of hemoglobin's (P50 only a few mmHg). It holds onto oxygen until the PO2 gets very low, which makes it a storage and delivery buffer for exercising muscle. Switch on "Show myoglobin" in the tool to see how far left it sits.</p>

            <h2>Quick Reference: What Does What</h2>
            <table>
              <thead>
                <tr><th>Change</th><th>Effect on curve</th><th>Effect on P50</th></tr>
              </thead>
              <tbody>
                <tr><td>Exercise, fever, acidosis, high CO2</td><td>Right shift</td><td>Increases</td></tr>
                <tr><td>High 2,3-BPG (altitude, chronic hypoxia, chronic anemia)</td><td>Right shift</td><td>Increases</td></tr>
                <tr><td>Alkalosis, hypothermia, low CO2</td><td>Left shift</td><td>Decreases</td></tr>
                <tr><td>Low 2,3-BPG (stored blood)</td><td>Left shift</td><td>Decreases</td></tr>
                <tr><td>Fetal hemoglobin</td><td>Left shift</td><td>Decreases (about 19 to 20 mmHg)</td></tr>
                <tr><td>Carbon monoxide, methemoglobin</td><td>Left shift plus lower capacity</td><td>Decreases</td></tr>
                <tr><td>Anemia, polycythemia</td><td>No shift (content changes)</td><td>Unchanged</td></tr>
              </tbody>
            </table>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/oxygen-dissociation-curve">oxygen dissociation curve tool</a>, work through the nine presets (exercise, hyperventilation, high altitude, CO, methemoglobinemia, fetal blood, anemia, stored blood), and predict the direction of the shift before you click. Then change the arterial and venous PO2 and the cardiac output to see how delivery responds.</p>
            <p>These ideas connect directly to other high-yield topics. The pH effect is the Bohr effect from the <a href="/blog/how-to-interpret-abg-usmle">ABG interpretation guide</a>, cardiac output is the subject of our <a href="/blog/pressure-volume-loops-usmle">pressure-volume loop guide</a>, and the clinical side of hypoxemia is in <a href="/blog/lung-exam-findings-usmle">lung exam findings for the USMLE</a>. Question practice is available free to start in the <a href="/qbank">USMLE Wise Qbank</a>.</p>
            <p><em>The tool is a teaching model built on the Severinghaus equation with simple approximations for 2,3-BPG, carbon monoxide and methemoglobin. For exam preparation, not for patient care.</em></p>
            HTML,
    ],
    [
        'slug'     => 'pressure-volume-loops-usmle',
        'title'    => 'Pressure-Volume Loops Explained: Preload, Afterload and Contractility (USMLE)',
        'excerpt'  => 'A pressure-volume loop is one heartbeat on a single graph. Learn the four corners, what preload, afterload and contractility each do to the shape, and how aortic stenosis, MR and AR distort it, with a free interactive simulator.',
        'meta_title'       => 'Pressure-Volume (PV) Loops Explained for USMLE',
        'meta_description' => 'How to read a cardiac pressure-volume loop for Step 1: the four phases, what preload, afterload and contractility change, and valve disease. Free tool.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-pv-loops.webp',
        'body'     => <<<'HTML'
            <p>Cardiac physiology questions love the pressure-volume (PV) loop. You are shown a normal loop and a changed one and asked what happened: more preload, more afterload, a weaker ventricle, a leaky valve. The students who do well are not the ones who memorized each picture. They are the ones who know what each side of the loop means.</p>
            <p>This guide shows you how to read the loop in four steps, what each physiologic change does to it, and how the three classic valve lesions distort it. Everything here can be tested hands-on in our free <a href="/pv-loops">PV loop simulator</a>: drag a slider for preload, afterload, contractility, heart rate or stiffness, and the loop moves against the normal one in grey.</p>

            <h2>What the Loop Shows</h2>
            <p>A PV loop plots left ventricular pressure (vertical axis) against left ventricular volume (horizontal axis) over one cardiac cycle. It is traced <strong>counterclockwise</strong>, and each corner is a valve event.</p>
            <table>
              <thead>
                <tr><th>Point or side</th><th>What happens</th><th>Heart sound</th></tr>
              </thead>
              <tbody>
                <tr><td>A (bottom right)</td><td>End of filling. The mitral valve closes.</td><td>S1</td></tr>
                <tr><td>A to B</td><td>Isovolumetric contraction. Pressure climbs, volume does not change, all valves are closed.</td><td>None</td></tr>
                <tr><td>B (top right)</td><td>LV pressure exceeds aortic pressure and the aortic valve opens.</td><td>Ejection click if the valve is abnormal</td></tr>
                <tr><td>B to C</td><td>Ejection. Volume falls by the stroke volume.</td><td>Systolic murmurs (AS, MR)</td></tr>
                <tr><td>C (top left)</td><td>The aortic valve closes.</td><td>S2</td></tr>
                <tr><td>C to D</td><td>Isovolumetric relaxation. Pressure falls, volume does not change.</td><td>None</td></tr>
                <tr><td>D (bottom left)</td><td>The mitral valve opens.</td><td></td></tr>
                <tr><td>D to A</td><td>Ventricular filling.</td><td>S3 if volume-overloaded, S4 if stiff</td></tr>
              </tbody>
            </table>

            <h2>Four Things You Can Read Straight Off the Loop</h2>
            <ul>
              <li><strong>Stroke volume (SV)</strong> is the width of the loop: end-diastolic volume (EDV, point A) minus end-systolic volume (ESV, point C).</li>
              <li><strong>Ejection fraction (EF)</strong> is SV divided by EDV. A typical ventricle has an EDV of roughly 120 to 130 mL, an ESV of 50 to 60 mL, an SV of about 70 mL and an EF of 55% to 70%.</li>
              <li><strong>Peak systolic pressure</strong> is the top of the loop.</li>
              <li><strong>Area inside the loop</strong> is the external work the ventricle does on each beat.</li>
            </ul>

            <h2>The Two Lines That Pin the Loop Down</h2>
            <p>The corners are not free to move anywhere. Two curves constrain them, and the question is nearly always about one of these:</p>
            <ul>
              <li><strong>The end-systolic pressure-volume relationship (ESPVR)</strong> is the straight line that point C sits on. Its slope is <strong>contractility</strong>. Preload and afterload do not change this line; they only move where on it the ventricle ends up.</li>
              <li><strong>The end-diastolic pressure-volume relationship (EDPVR)</strong> is the curved line that point A sits on. It describes <strong>compliance</strong>: how much pressure is needed to fill the ventricle to a given volume.</li>
            </ul>
            <p>A third idea, <strong>arterial elastance</strong>, is the load the arteries present. It is roughly proportional to systemic vascular resistance, and it is the slope of the line that connects the end-diastolic volume to the end-systolic point. A steeper line means more afterload.</p>

            <h2>What Each Change Does</h2>
            <h3>Preload: The Right Side of the Loop</h3>
            <p>More venous return fills the ventricle further, so point A slides right along the EDPVR. The loop gets wider and SV rises (Frank-Starling), but the ESV barely moves because point C is still pinned to the same ESPVR. Causes include fluid loading and regurgitant valves. Diuretics and venodilators like nitrates move the loop back to the left. Hypovolemia is the mirror image: a smaller, narrower loop with a preserved EF, and a fast heart rate to protect cardiac output. A small, fast heart with a normal EF is hypovolemia, not heart failure.</p>

            <h3>Afterload: The Loop Gets Tall and Narrow</h3>
            <p>A higher resistance means the ventricle must reach a higher pressure to open the aortic valve, and then it empties less completely. The loop becomes taller and narrower, SV falls and ESV rises. Causes: hypertension, aortic stenosis, vasoconstriction. Vasodilators such as ACE inhibitors and hydralazine bring the loop back down.</p>

            <h3>Contractility: The Slope of the ESPVR</h3>
            <p>A stronger ventricle has a steeper ESPVR, so point C slides up and to the left. ESV falls, SV and EF rise, and the loop gets taller. Sympathetic stimulation, digoxin and dobutamine do this. A weaker ventricle does the opposite: a flatter ESPVR, a higher ESV, a lower EF, and the ventricle dilates (point A moves right) as blood backs up. That is systolic heart failure (HFrEF).</p>

            <h3>Stiffness: The Left Side of the Filling Curve</h3>
            <p>A stiff, hypertrophied ventricle has a steeper EDPVR. At the same volume, the end-diastolic pressure is higher, so point A moves <strong>up</strong> instead of right. The EF is preserved, but the high filling pressure congests the lungs. That is diastolic dysfunction (HFpEF), and an S4 is heard when the atrium forces blood into the stiff ventricle.</p>

            <h3>Exercise Combines Several Changes</h3>
            <p>Exercise raises contractility, heart rate and venous return, while muscle vasodilation lowers afterload. The loop gets wider, point C climbs the ESPVR, and the falling afterload keeps the peak pressure from rising much, so cardiac output can rise several-fold without a large rise in blood pressure.</p>

            <h2>Summary Table</h2>
            <table>
              <thead>
                <tr><th>Change</th><th>EDV</th><th>ESV</th><th>SV</th><th>EF</th></tr>
              </thead>
              <tbody>
                <tr><td>More preload</td><td>&uarr;</td><td>Little change</td><td>&uarr;</td><td>About the same</td></tr>
                <tr><td>Less preload (hypovolemia)</td><td>&darr;</td><td>Little change</td><td>&darr;</td><td>About the same</td></tr>
                <tr><td>More afterload</td><td>Unchanged at first</td><td>&uarr;</td><td>&darr;</td><td>&darr;</td></tr>
                <tr><td>More contractility</td><td>Unchanged</td><td>&darr;</td><td>&uarr;</td><td>&uarr;</td></tr>
                <tr><td>Systolic heart failure</td><td>&uarr;</td><td>&uarr;&uarr;</td><td>&darr;</td><td>&darr;</td></tr>
                <tr><td>Diastolic dysfunction</td><td>Normal</td><td>Normal</td><td>Normal</td><td>Preserved (filling pressure is high)</td></tr>
              </tbody>
            </table>

            <h2>Valve Disease on the Loop</h2>
            <h3>Aortic Stenosis: Tall and Narrow</h3>
            <p>The ventricle must generate a pressure far above the aortic pressure to push blood through the narrow valve. On the loop, the top is very high, and the gap between the LV peak pressure and the aortic systolic pressure is the gradient. SV falls as severity rises, and the pulse is weak and late (pulsus parvus et tardus). Concentric hypertrophy makes the ventricle stiff, so end-diastolic pressure rises, and oxygen demand goes up: angina, syncope and heart failure follow.</p>

            <h3>Mitral Regurgitation: No Flat Sides</h3>
            <p>Blood leaks backward into the low-pressure left atrium the instant the ventricle starts to contract, so there is no true isovolumetric contraction. The relaxation phase is also lost. The loop is a rounded triangle shifted to the left. The total stroke volume is large, but part of it goes backward, so the <strong>forward</strong> stroke volume is smaller. The EF looks normal or high, which can hide a failing ventricle.</p>

            <h3>Aortic Regurgitation: Very Wide, No Isovolumetric Relaxation</h3>
            <p>Blood leaks back from the aorta into the ventricle during diastole, so the ventricle fills at once as pressure falls and there is no isovolumetric relaxation phase. The loop is very wide because the volume is large. Systolic pressure is high and diastolic pressure is low, giving a wide pulse pressure, bounding pulses, and an early diastolic decrescendo murmur.</p>

            <h3>Mitral Stenosis: Underfilled</h3>
            <p>Narrowing of the mitral valve limits filling, so the loop is small and shifted to the left, with a low EDV and SV. The pressure gradient sits between the left atrium and the ventricle, so it does not show on the ventricular loop itself, but the left atrial pressure rises and the atrium dilates.</p>

            <h2>A Fast Method for Loop Questions</h2>
            <table>
              <thead>
                <tr><th>If the changed loop is...</th><th>Think...</th></tr>
              </thead>
              <tbody>
                <tr><td>Wider, shifted right</td><td>More preload, or volume overload from a regurgitant valve</td></tr>
                <tr><td>Narrower from the right</td><td>Less preload (hypovolemia, venodilation)</td></tr>
                <tr><td>Taller and narrower</td><td>More afterload or aortic stenosis</td></tr>
                <tr><td>Taller, with point C higher and further left</td><td>More contractility</td></tr>
                <tr><td>Shifted right, with a low, flat top</td><td>Systolic heart failure</td></tr>
                <tr><td>Point A raised on a steeper curve</td><td>Diastolic dysfunction</td></tr>
                <tr><td>Missing the vertical sides</td><td>Mitral or aortic regurgitation</td></tr>
              </tbody>
            </table>
            <p>First decide which <em>side</em> of the loop moved (right side is preload and compliance, top left is afterload and contractility), then ask whether ESV or EDV changed, then name the line it sits on.</p>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/pv-loops">PV loop simulator</a> and run each preset (more preload, hypovolemia, more afterload, systolic HF, more contractility, exercise, diastolic dysfunction, aortic stenosis, mitral regurgitation, aortic regurgitation). Predict the change before you click, and watch the stroke volume, EF and cardiac output tiles to check yourself.</p>
            <p>The valve lesions here sound very different at the bedside. Hear them in the <a href="/murmur">Heart Lab</a> and read about location, radiation and maneuvers in our <a href="/blog/heart-murmurs-usmle">guide to heart murmurs for the USMLE</a>. Cardiac output is also the other half of oxygen delivery: see the <a href="/blog/oxygen-hemoglobin-dissociation-curve-usmle">oxygen-hemoglobin dissociation curve guide</a>. For question practice, the <a href="/qbank">USMLE Wise Qbank</a> is free to start.</p>
            <p><em>The simulator is a simplified teaching model of the left ventricle. For exam preparation, not for patient care.</em></p>
            HTML,
    ],
    [
        'slug'     => 'pharmacokinetics-usmle-formulas',
        'title'    => 'Pharmacokinetics Formulas: Half-Life, Clearance, Vd and Loading Dose (USMLE)',
        'excerpt'  => 'The six pharmacokinetics formulas Step 1 actually tests, what each one depends on, worked numbers you can reproduce, and why phenytoin breaks the rules. Includes a free drug-level simulator.',
        'meta_title'       => 'Pharmacokinetics Formulas: Half-Life, Vd, Dosing (USMLE)',
        'meta_description' => 'Half-life, clearance, volume of distribution, loading dose, steady state and zero-order drugs for the USMLE, with worked examples and a free simulator.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-pharmacokinetics.webp',
        'body'     => <<<'HTML'
            <p>Pharmacokinetics is the part of Step 1 pharmacology where the math is small and the reasoning is everything. You will not need a calculator for much more than one multiplication and one division, but you do need to know exactly which number controls which outcome. Most wrong answers come from mixing up clearance and volume of distribution.</p>
            <p>This guide covers the formulas, what each depends on, a set of worked numbers, and the exceptions (zero-order drugs like phenytoin). You can see every effect play out in our free <a href="/pharmacokinetics-lab">pharmacokinetics simulator</a>: change the dose, interval, volume of distribution, clearance or route and watch the blood level, steady state, accumulation and loading dose respond.</p>

            <h2>The Formulas That Matter</h2>
            <table>
              <thead>
                <tr><th>Quantity</th><th>Formula</th><th>What it depends on</th></tr>
              </thead>
              <tbody>
                <tr><td>Volume of distribution (Vd)</td><td>Amount of drug in the body / plasma concentration</td><td>Tissue binding and distribution</td></tr>
                <tr><td>Clearance (CL)</td><td>Rate of elimination / plasma concentration. Also CL = ke &times; Vd</td><td>Kidney and liver function</td></tr>
                <tr><td>Half-life (t1/2)</td><td>0.693 &times; Vd / CL</td><td>Both Vd and CL</td></tr>
                <tr><td>Steady-state concentration (Css)</td><td>(F &times; dose rate) / CL</td><td>CL and the dosing rate, not Vd</td></tr>
                <tr><td>Loading dose</td><td>(target concentration &times; Vd) / F</td><td>Vd, not CL</td></tr>
                <tr><td>Maintenance dose</td><td>(target concentration &times; CL &times; dosing interval) / F</td><td>CL, not Vd</td></tr>
              </tbody>
            </table>
            <p>F is bioavailability: the fraction of an oral dose that reaches the circulation. It is 1 (100%) for IV drugs. Memorize this rule of thumb: <strong>Vd sets the loading dose, CL sets the maintenance dose, and the half-life depends on both.</strong></p>

            <h2>Volume of Distribution</h2>
            <p>Vd is an <em>apparent</em> volume: how big a container would have to be to hold the drug at the measured plasma concentration. It is not a real space, which is why it can exceed the total volume of the body.</p>
            <ul>
              <li><strong>About 3 to 5 L</strong> means the drug stays in plasma. This is typical of large or highly protein-bound drugs such as heparin and warfarin.</li>
              <li><strong>About 15 L</strong> means extracellular fluid, typical of hydrophilic drugs like aminoglycosides.</li>
              <li><strong>About 40 L</strong> means total body water.</li>
              <li><strong>Hundreds of liters</strong> means the drug is concentrated in tissue (fat, muscle, bone), typical of digoxin, chloroquine and amiodarone.</li>
            </ul>
            <p>A bigger Vd means more drug sits outside the blood, which lengthens the half-life and raises the loading dose needed to fill the "container."</p>

            <h2>Half-Life and the "Four to Five" Rule</h2>
            <p>With first-order elimination, a constant <em>fraction</em> of the drug is removed per unit time. After one half-life, 50% is gone; after two, 75%; after three, 87.5%; after four, 93.75%; after five, 96.9%. That is why:</p>
            <ul>
              <li>A drug takes <strong>about 4 to 5 half-lives</strong> to reach steady state during repeated dosing.</li>
              <li>A drug takes about 4 to 5 half-lives to be eliminated after you stop it.</li>
            </ul>
            <p>The time to steady state depends only on the half-life. <strong>Doubling the dose doubles the steady-state level but does not make it arrive sooner.</strong> If you need to get to the target faster, give a loading dose.</p>

            <h2>A Worked Example You Can Reproduce</h2>
            <p>Take the simulator's default drug: a patient with Vd 50 L and clearance 5 L/h, given 300 mg IV every 8 hours.</p>
            <ul>
              <li>Elimination rate constant: ke = CL / Vd = 5 / 50 = 0.1 per hour.</li>
              <li>Half-life: 0.693 / 0.1 = about 7 hours.</li>
              <li>Dosing rate: 300 mg / 8 h = 37.5 mg/h.</li>
              <li>Average steady-state level: 37.5 / 5 = <strong>7.5 mg/L</strong>.</li>
              <li>Time to steady state: 4 to 5 half-lives = about 28 to 35 hours.</li>
              <li>Loading dose to hit 7.5 mg/L immediately: 7.5 &times; 50 = <strong>375 mg</strong>.</li>
            </ul>
            <p>Now change the patient:</p>
            <table>
              <thead>
                <tr><th>Change</th><th>Half-life</th><th>Average Css</th><th>Time to steady state</th></tr>
              </thead>
              <tbody>
                <tr><td>Kidney failure (CL falls to 1.5 L/h)</td><td>About 23 h</td><td>25 mg/L (more than triple)</td><td>About 4 to 5 days</td></tr>
                <tr><td>Enzyme inducer (CL rises to 12 L/h)</td><td>About 3 h</td><td>About 3 mg/L (below the window)</td><td>About half a day</td></tr>
                <tr><td>Double the dose (600 mg)</td><td>Same (about 7 h)</td><td>15 mg/L</td><td>Same</td></tr>
                <tr><td>Vd doubles (100 L)</td><td>About 14 h</td><td>Same, 7.5 mg/L</td><td>Longer</td></tr>
                <tr><td>Same daily dose, split into smaller doses more often</td><td>Same</td><td>Same average, smaller peaks and troughs</td><td>Same</td></tr>
              </tbody>
            </table>
            <p>Every row in that table is a likely exam question. The kidney failure and enzyme inducer rows are the "Kidney failure" and "Enzyme inducer" presets in the <a href="/pharmacokinetics-lab">simulator</a>. Note the Vd row: a larger Vd lengthens the half-life but does not change the steady-state level, because that is set by clearance alone.</p>

            <h2>Oral Drugs: Bioavailability and Absorption</h2>
            <p>Oral drugs add two ideas. <strong>Bioavailability (F)</strong> is the fraction that reaches the circulation; first-pass metabolism in the gut wall and liver reduces it. <strong>Absorption rate</strong> controls how quickly the peak is reached. They have different effects: F changes the total exposure, because the average steady-state level is F &times; dose rate / CL, while a slower absorption rate flattens and delays the peak without changing the average.</p>
            <p>Example: 400 mg orally every 12 hours at 80% bioavailability delivers 0.8 &times; 400 / 12 = 26.7 mg/h to the circulation. With CL of 5 L/h, the average steady-state level is 26.7 / 5 = about 5.3 mg/L. The loading dose also gets divided by F, so an oral load is larger than the IV load.</p>
            <p>For a continuous IV infusion, steady state is simply infusion rate divided by clearance, and it is reached in the same 4 to 5 half-lives. The loading dose is again what gets you to the target immediately.</p>

            <h2>When the Rules Break: Zero-Order Elimination</h2>
            <p>First-order elimination removes a constant <em>fraction</em> per hour. <strong>Zero-order elimination</strong> removes a constant <em>amount</em> per hour, because the enzymes are saturated. The classic examples are <strong>P</strong>henytoin, <strong>E</strong>thanol and <strong>A</strong>spirin (at high doses): "PEA."</p>
            <p>With saturable elimination, three things change:</p>
            <ul>
              <li>The half-life is no longer constant; it gets longer as the concentration rises.</li>
              <li>The concentration-time graph of elimination is a straight line instead of an exponential curve.</li>
              <li>Steady-state levels rise <strong>out of proportion</strong> to the dose, so small dose increases can cause toxicity.</li>
            </ul>
            <p>Phenytoin is the textbook case. Using the simulator's phenytoin model (maximum elimination about 21 mg/h, Km 4 mg/L), a daily dose of 300 mg settles at roughly <strong>6 mg/L</strong>, below the 10 to 20 mg/L therapeutic window. Raising the dose by a third to 400 mg gives roughly <strong>15 mg/L</strong>, which is in the window. Raising it by only another 50 mg, to 450 mg, pushes the level to roughly <strong>33 mg/L</strong>, well into toxicity. A 12% dose increase more than doubled the concentration. That is the exam point: with a saturable drug, titrate in small steps and check levels. Try the three phenytoin presets in the tool to see the curves climb.</p>

            <h2>Three Practice Problems</h2>
            <p><strong>1. A drug has a volume of distribution of 30 L. You want an immediate plasma concentration of 8 mg/L by IV bolus. What loading dose?</strong> Loading dose = 8 &times; 30 = <strong>240 mg</strong>.</p>
            <p><strong>2. An oral drug with bioavailability 0.5 and clearance 6 L/h is to be given every 12 hours to reach a steady-state level of 4 mg/L. What is the maintenance dose?</strong> Dose = (4 &times; 6 &times; 12) / 0.5 = <strong>576 mg</strong> every 12 hours.</p>
            <p><strong>3. A drug has a half-life of 8 hours. When will it reach steady state, and how much remains 24 hours after the last dose?</strong> Steady state takes 4 to 5 half-lives, so <strong>32 to 40 hours</strong>. After 24 hours (three half-lives), 1/8 or <strong>12.5%</strong> remains.</p>

            <h2>Common Traps</h2>
            <ul>
              <li><strong>Using Vd to adjust the maintenance dose.</strong> Kidney or liver disease changes clearance; reduce the maintenance dose, not the loading dose.</li>
              <li><strong>Expecting a bigger dose to shorten the time to steady state.</strong> It raises the level; it does not speed arrival.</li>
              <li><strong>Forgetting F for oral drugs.</strong> Divide by bioavailability.</li>
              <li><strong>Treating every drug as first-order.</strong> Phenytoin, ethanol and high-dose aspirin are the exceptions.</li>
              <li><strong>Mixing up half-life and clearance.</strong> Clearance is the volume of blood cleared per hour; half-life is the time to halve the level. A higher Vd with the same clearance gives a longer half-life.</li>
            </ul>

            <h2>A Few Related High-Yield Ideas</h2>
            <ul>
              <li><strong>Ion trapping.</strong> Weak acids (aspirin, phenobarbital) are excreted faster in alkaline urine, so sodium bicarbonate speeds their removal. Weak bases (amphetamines) are excreted faster in acidic urine. See how aspirin overdose looks on a blood gas in our <a href="/blog/how-to-interpret-abg-usmle">ABG interpretation guide</a>.</li>
              <li><strong>Enzyme inducers</strong> raise clearance of many drugs and lower their levels (carbamazepine, phenytoin, barbiturates, rifampin, St. John's wort, chronic alcohol use). <strong>Inhibitors</strong> (grapefruit juice, ketoconazole, macrolides, cimetidine, ritonavir, acute alcohol use) do the reverse.</li>
              <li><strong>Renal drugs.</strong> Diuretics change electrolytes, not drug clearance. See where each class acts in the <a href="/blog/diuretics-usmle-nephron-guide">diuretics guide</a>.</li>
            </ul>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/pharmacokinetics-lab">Pharmacokinetics Lab</a>, run each preset in turn (IV every 8 hours, oral every 12 hours, kidney failure, enzyme inducer, loading dose, continuous infusion, and the three phenytoin doses), and predict the half-life, steady-state level and time to steady state before you read the tiles. When you are ready for exam-style questions, the <a href="/qbank">USMLE Wise Qbank</a> is free to start.</p>
            <p><em>The simulator is a one-compartment teaching model with first-order absorption and either first-order or Michaelis-Menten elimination. Real drugs are more complicated. For exam preparation, not for dosing patients.</em></p>
            HTML,
    ],
    [
        'slug'     => 'diuretics-usmle-nephron-guide',
        'title'    => 'Diuretics Mechanism of Action: Loop vs Thiazide vs Potassium-Sparing (USMLE)',
        'excerpt'  => 'Learn the nephron segment by segment and every diuretic falls into place: loops, thiazides, potassium-sparing drugs, acetazolamide, mannitol and SGLT2 inhibitors, with the electrolyte and acid-base effects the exam asks. Includes a free interactive nephron.',
        'meta_title'       => 'Diuretics Mechanism of Action: Loop vs Thiazide (USMLE)',
        'meta_description' => 'Loop, thiazide, potassium-sparing, acetazolamide, mannitol and SGLT2 diuretics for the USMLE: site, electrolyte effects and side effects. Free tool.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-nephron-lab.webp',
        'body'     => <<<'HTML'
            <p>Diuretics are worth learning as renal physiology first and pharmacology second. If you know what each nephron segment does, you can derive almost everything the exam asks about each drug: where it acts, what it does to sodium, potassium, calcium and acid-base balance, and why its side effects look the way they do. Memorizing a drug table without the nephron behind it is how people forget half of it by test day.</p>
            <p>This guide goes down the nephron one segment at a time. You can follow along in our free <a href="/nephron-lab">interactive Nephron Lab</a>: click a segment to see what it does, or click a diuretic to see where it works and how it changes the blood and urine.</p>

            <h2>The Big Picture: Where Filtered Sodium Goes</h2>
            <p>The glomerulus filters about 180 liters of fluid a day. No diuretic acts on the glomerulus; every one acts on the tubule, after filtration. The fraction of filtered sodium each segment reabsorbs tells you roughly how powerful a drug acting there can be:</p>
            <table>
              <thead>
                <tr><th>Segment</th><th>Share of filtered sodium</th><th>Key transporter</th><th>Diuretic that acts here</th></tr>
              </thead>
              <tbody>
                <tr><td>Proximal convoluted tubule</td><td>About 65%</td><td>Na-H exchanger, carbonic anhydrase, SGLT2</td><td>Acetazolamide, SGLT2 inhibitors, mannitol</td></tr>
                <tr><td>Thick ascending limb</td><td>About 25%</td><td>NKCC2 (Na-K-2Cl)</td><td>Loop diuretics</td></tr>
                <tr><td>Distal convoluted tubule</td><td>About 5%</td><td>NCC (Na-Cl)</td><td>Thiazides</td></tr>
                <tr><td>Collecting duct</td><td>About 2% to 5%</td><td>ENaC, aldosterone receptor</td><td>Amiloride, triamterene, spironolactone, eplerenone</td></tr>
              </tbody>
            </table>
            <p>Loops are called "high ceiling" diuretics because they act on a segment that still has a large amount of sodium to reabsorb. The proximal tubule reabsorbs the most, but the downstream segments simply take back what the proximal drugs leave behind, which is why proximal diuretics are weak.</p>

            <h2>Proximal Tubule</h2>
            <p>The proximal tubule reclaims about 65% of the sodium and water, nearly all of the filtered glucose and amino acids, and 80% to 90% of the bicarbonate. It does this isosmotically, so the fluid leaving it still has the same osmolarity as plasma.</p>
            <h3>Acetazolamide (carbonic anhydrase inhibitor)</h3>
            <p>Without carbonic anhydrase, the proximal tubule cannot reclaim bicarbonate, so bicarbonate, sodium and water are lost in the urine. The result is an alkaline urine and a <strong>hyperchloremic (normal anion gap) metabolic acidosis</strong>. Uses: glaucoma, acute mountain sickness, idiopathic intracranial hypertension, and metabolic alkalosis. Side effects: paresthesias, hypokalemia, calcium phosphate stones, and sulfa allergy. The effect fades after a few days as the body runs out of bicarbonate to lose.</p>
            <h3>SGLT2 inhibitors</h3>
            <p>Empagliflozin, dapagliflozin and canagliflozin block glucose-sodium reabsorption in the early proximal tubule, so glucose and sodium leave in the urine. Uses: type 2 diabetes, heart failure and chronic kidney disease. Side effects: genital yeast infections, urinary tract infections, volume depletion, euglycemic diabetic ketoacidosis, and (rarely) Fournier gangrene.</p>
            <h3>Mannitol (osmotic diuretic)</h3>
            <p>Mannitol is filtered but not reabsorbed, so it holds water in the proximal tubule and descending limb. In blood it pulls water out of brain cells, which is why it treats raised intracranial pressure and acute angle-closure glaucoma. It first expands the blood volume, so it is <strong>contraindicated in pulmonary edema and anuria</strong>.</p>

            <h2>The Loop of Henle</h2>
            <p>The descending limb is permeable to water but not salt. Water leaves into the salty medulla, so the fluid inside becomes concentrated. The thin ascending limb is the reverse: impermeable to water, with passive NaCl loss. The <strong>thick ascending limb</strong> actively pumps NaCl out through NKCC2 with no water following, which dilutes the fluid and builds the medullary gradient. It also creates a lumen-positive voltage that drives paracellular reabsorption of calcium and magnesium.</p>
            <h3>Loop diuretics</h3>
            <p>Furosemide, bumetanide, torsemide and ethacrynic acid block NKCC2. Because the lumen-positive potential disappears, <strong>calcium and magnesium are lost too</strong>, and because the medullary gradient collapses, the urine cannot be concentrated.</p>
            <ul>
              <li><strong>Electrolytes:</strong> hypokalemia, hypocalcemia, hypomagnesemia. Urinary calcium rises. "Loops lose calcium."</li>
              <li><strong>Acid-base:</strong> metabolic alkalosis (a contraction alkalosis, with potassium loss and aldosterone driving H+ secretion).</li>
              <li><strong>Other side effects:</strong> ototoxicity (higher risk with aminoglycosides), hyperuricemia and gout, dehydration.</li>
              <li><strong>Uses:</strong> edema from heart failure, cirrhosis and nephrotic syndrome, acute pulmonary edema, hypertension with kidney disease, and hypercalcemia (with saline).</li>
              <li><strong>Sulfa allergy:</strong> furosemide is a sulfonamide, but ethacrynic acid is not, so it is the loop option in sulfa-allergic patients. NSAIDs blunt loop diuretics by reducing prostaglandin-dependent renal blood flow.</li>
            </ul>
            <p>Genetics reinforces the point: Bartter syndrome (a defect in NKCC2 or ROMK) behaves like a lifelong loop diuretic, with low potassium, alkalosis and high urinary calcium.</p>

            <h2>The Distal Convoluted Tubule</h2>
            <p>The distal tubule reabsorbs about 5% of the filtered sodium through the Na-Cl cotransporter (NCC). It is impermeable to water, so this segment also dilutes the urine. It reabsorbs calcium under parathyroid hormone control.</p>
            <h3>Thiazides</h3>
            <p>Hydrochlorothiazide, chlorthalidone, indapamide and metolazone block NCC. Sodium is lost, but calcium reabsorption goes <em>up</em>, so urinary calcium falls and blood calcium rises. This is the exact opposite of loops: <strong>thiazides keep calcium</strong>.</p>
            <ul>
              <li><strong>Electrolytes:</strong> hypokalemia, hyponatremia, hypercalcemia, hypomagnesemia.</li>
              <li><strong>Acid-base:</strong> metabolic alkalosis.</li>
              <li><strong>Metabolic side effects, "Hyper-GLUC":</strong> hyperGlycemia, hyperLipidemia, hyperUricemia, hyperCalcemia.</li>
              <li><strong>Uses:</strong> hypertension, mild heart failure, idiopathic hypercalciuria (to prevent calcium stones), nephrogenic diabetes insipidus (paradoxically reducing urine volume), and osteoporosis.</li>
            </ul>
            <p>Gitelman syndrome (an NCC defect) is the genetic thiazide: low potassium, low magnesium, alkalosis and low urinary calcium.</p>

            <h2>The Collecting Duct</h2>
            <p>The collecting duct is the final control point. <strong>Principal cells</strong> take up sodium through ENaC and secrete potassium through ROMK, both stimulated by aldosterone, and ADH inserts aquaporin-2 to let water leave. <strong>Intercalated cells</strong> control acid-base by secreting H+ (alpha cells) or bicarbonate (beta cells).</p>
            <h3>Potassium-sparing diuretics</h3>
            <p>Two groups act here, and both cause <strong>hyperkalemia and a metabolic acidosis</strong>, because potassium and H+ secretion depend on sodium entry.</p>
            <ul>
              <li><strong>Aldosterone antagonists (spironolactone, eplerenone)</strong> block the mineralocorticoid receptor. Uses: heart failure with reduced ejection fraction (they lower mortality), primary hyperaldosteronism, ascites in cirrhosis, resistant hypertension, and hirsutism or acne. Spironolactone also blocks androgen receptors, causing gynecomastia and menstrual changes; eplerenone is more selective and causes less.</li>
              <li><strong>ENaC blockers (amiloride, triamterene)</strong> block the channel directly. Amiloride is used in Liddle syndrome (too much ENaC) and in lithium-induced nephrogenic diabetes insipidus, because lithium enters principal cells through ENaC. Triamterene can cause kidney stones.</li>
            </ul>
            <p>The danger zone: potassium-sparing diuretics combined with ACE inhibitors, ARBs or kidney disease.</p>

            <h2>The Comparison Table</h2>
            <table>
              <thead>
                <tr><th>Drug class</th><th>Site</th><th>Blood K</th><th>Blood Ca</th><th>Acid-base</th></tr>
              </thead>
              <tbody>
                <tr><td>Acetazolamide</td><td>Proximal tubule</td><td>&darr;</td><td>No major change</td><td>Normal gap metabolic acidosis</td></tr>
                <tr><td>SGLT2 inhibitors</td><td>Proximal tubule</td><td>No major change</td><td>No major change</td><td>Rarely, euglycemic ketoacidosis</td></tr>
                <tr><td>Mannitol</td><td>Proximal tubule and descending limb</td><td>Little change</td><td>No major change</td><td>None (raises osmolality)</td></tr>
                <tr><td>Loop diuretics</td><td>Thick ascending limb</td><td>&darr;&darr;</td><td>&darr;</td><td>Metabolic alkalosis</td></tr>
                <tr><td>Thiazides</td><td>Distal convoluted tubule</td><td>&darr;</td><td>&uarr;</td><td>Metabolic alkalosis</td></tr>
                <tr><td>Aldosterone antagonists, ENaC blockers</td><td>Collecting duct</td><td>&uarr;&uarr;</td><td>No major change</td><td>Metabolic acidosis</td></tr>
              </tbody>
            </table>
            <p>Remember the pattern: <strong>every diuretic except the potassium-sparing drugs lowers potassium</strong>, loops lose calcium and thiazides keep it, and the acid-base effect follows potassium and aldosterone (alkalosis with loops and thiazides, acidosis with acetazolamide and the potassium-sparers).</p>

            <h2>Clinical Pearls for Step 2 CK</h2>
            <ul>
              <li><strong>Diuretics invalidate the fractional excretion of sodium (FENa).</strong> In a patient on a diuretic with acute kidney injury, use the fractional excretion of urea; a low value (below roughly 35%) points to a prerenal cause.</li>
              <li><strong>Hypokalemia with metabolic alkalosis</strong> in a normotensive patient with no vomiting suggests surreptitious diuretic use, Bartter syndrome or Gitelman syndrome. The urine calcium separates them: high for Bartter and loops, low for Gitelman and thiazides.</li>
              <li><strong>Diuretic-induced metabolic alkalosis</strong> is volume-contraction and potassium related. See the vomiting case in the <a href="/blog/how-to-interpret-abg-usmle">ABG interpretation guide</a> for how to read it on a blood gas.</li>
            </ul>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/nephron-lab">Nephron Lab</a>, click each of the seven drug classes and read the "effect" rows on the blood and urine, then try the "Which diuretic?" quiz: it gives a clue and each answer opens in the lab so you can see where the drug acts. For acid-base and electrolyte reasoning, pair it with the <a href="/acid-base-interpreter">Acid-Base Interpreter</a>, and for the dosing logic behind renal drug adjustment, see our <a href="/blog/pharmacokinetics-usmle-formulas">pharmacokinetics guide</a>. The <a href="/qbank">USMLE Wise Qbank</a> is free to start when you want question practice.</p>
            <p><em>For exam preparation, not for prescribing.</em></p>
            HTML,
    ],
    [
        'slug'     => 'lung-exam-findings-usmle',
        'title'    => 'Lung Exam Findings: Breath Sounds, Percussion and Fremitus Table (USMLE)',
        'excerpt'  => 'Three bedside questions sort almost every chest vignette: dull or hyperresonant, sound better or worse, and where did the trachea go. A full comparison of pneumonia, effusion, pneumothorax, atelectasis, COPD, asthma, edema and fibrosis, plus a free lung lab where you can hear them.',
        'meta_title'       => 'Lung Exam Findings: Breath Sounds and Percussion (USMLE)',
        'meta_description' => 'Breath sounds, percussion, fremitus and tracheal position in pneumonia, effusion, pneumothorax, atelectasis, COPD and more. Hear them in our free lung lab.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-2-ck', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-lung-lab.webp',
        'body'     => <<<'HTML'
            <p>Chest exam findings appear on Step 1 as physiology puzzles and on Step 2 CK as the first clue in a diagnosis stem. The good news is that you do not need to memorize a grid of forty findings. Three bedside questions sort nearly every vignette, and once you understand why, the rest of the table is logic.</p>
            <p>This guide explains the logic, then compares the major conditions side by side. You can <em>hear</em> every one of them in our free <a href="/lung-lab">interactive Lung Lab</a>: pick a condition, tap a zone on the chest to move the stethoscope, listen, tap to percuss, and compare with a schematic chest X-ray. Use headphones for the quiet sounds. (The lab's sounds are synthesized teaching sounds built from the timing and pitch of each finding, not patient recordings.)</p>

            <h2>The Logic: What Carries Sound and What Blocks It</h2>
            <p>Everything on the exam follows from one idea: <strong>solid tissue carries sound better than air-filled lung, and fluid or air in the pleural space blocks sound before it reaches the chest wall.</strong></p>
            <ul>
              <li>Consolidated (solid) lung conducts sound well. Breath sounds become <strong>bronchial</strong> (loud, high-pitched, as heard over the trachea), tactile fremitus and vocal resonance <strong>increase</strong>, and percussion is <strong>dull</strong>.</li>
              <li>Fluid or air in the pleural space holds the lung away from the chest wall. Breath sounds and fremitus <strong>decrease or disappear</strong>. Percussion is <strong>stony dull</strong> over fluid and <strong>hyperresonant</strong> over air.</li>
              <li>Over-inflated lung (emphysema) has less tissue to carry sound, so breath sounds are quiet and the percussion note is hyperresonant.</li>
            </ul>

            <h2>Three Bedside Questions</h2>
            <ol>
              <li><strong>Is the percussion note dull, normal or hyperresonant?</strong></li>
              <li><strong>Is sound transmitted better or worse?</strong> That means breath sounds, tactile fremitus and egophony.</li>
              <li><strong>Where is the trachea?</strong> Midline, pushed away, or pulled toward one side.</li>
            </ol>
            <p>Then decide whether the problem is solid lung, fluid, air, collapse, or narrowed airways.</p>

            <h2>The Master Comparison Table</h2>
            <table>
              <thead>
                <tr><th>Condition</th><th>Percussion</th><th>Breath sounds</th><th>Tactile fremitus</th><th>Trachea</th></tr>
              </thead>
              <tbody>
                <tr><td>Lobar pneumonia</td><td>Dull</td><td>Bronchial, with crackles</td><td>Increased (egophony present)</td><td>Midline</td></tr>
                <tr><td>Pleural effusion</td><td>Stony dull</td><td>Decreased or absent</td><td>Decreased</td><td>Away if large</td></tr>
                <tr><td>Simple pneumothorax</td><td>Hyperresonant</td><td>Decreased or absent</td><td>Decreased</td><td>Midline</td></tr>
                <tr><td>Tension pneumothorax</td><td>Hyperresonant</td><td>Absent</td><td>Decreased</td><td>Away from the affected side</td></tr>
                <tr><td>Atelectasis (collapse)</td><td>Dull</td><td>Decreased</td><td>Decreased</td><td>Toward the collapse</td></tr>
                <tr><td>COPD (emphysema)</td><td>Hyperresonant</td><td>Decreased, prolonged expiration</td><td>Decreased</td><td>Midline</td></tr>
                <tr><td>Asthma attack</td><td>Normal or hyperresonant</td><td>Expiratory wheeze (silent chest if severe)</td><td>Normal or decreased</td><td>Midline</td></tr>
                <tr><td>Pulmonary edema</td><td>Normal, or dull at the bases with effusions</td><td>Bibasilar crackles</td><td>Normal</td><td>Midline</td></tr>
                <tr><td>Pulmonary fibrosis</td><td>Normal</td><td>Fine end-inspiratory ("Velcro") crackles</td><td>Normal</td><td>Midline</td></tr>
              </tbody>
            </table>
            <p>The lab shows the same findings <em>zone by zone</em>, because a real exam compares side to side, upper to lower. Click through the six zones for each condition and notice that disease is often regional (right lower lobe pneumonia, a left effusion) while COPD and fibrosis are bilateral.</p>

            <h2>The Condition Notes You Actually Need</h2>

            <h3>Lobar Pneumonia</h3>
            <p>Alveoli fill with pus and the lobe becomes solid. Expect fever, productive cough, dullness, bronchial breath sounds, crackles, increased fremitus and <strong>egophony</strong> (when the patient says "E," you hear "A" through the stethoscope; whispered pectoriloquy is the same idea with whispered words). The chest X-ray shows lobar consolidation with air bronchograms. The trachea stays midline because the lung has not lost volume.</p>

            <h3>Pleural Effusion</h3>
            <p>Fluid holds the lung away from the chest wall, so the percussion note is stony dull and breath sounds and fremitus are decreased. Egophony may be heard just above the fluid line, where lung is compressed. A massive effusion pushes the trachea away. The chest X-ray shows blunting of the costophrenic angle with a meniscus. When fluid is sampled, <strong>Light's criteria</strong> classify it as an exudate if any of these are met: pleural/serum protein above 0.5, pleural/serum LDH above 0.6, or pleural LDH above two-thirds of the upper limit of normal for serum. Transudates come from heart failure, cirrhosis and nephrotic syndrome; exudates from infection, malignancy and pulmonary embolism.</p>

            <h3>Pneumothorax</h3>
            <p>Air in the pleural space lets the lung collapse inward and transmits no sound. Primary spontaneous pneumothorax classically strikes a tall, thin young man (apical blebs), often a smoker; secondary pneumothorax complicates lung disease such as COPD. The note is hyperresonant, breath sounds are absent or decreased, and the X-ray shows a visceral pleural line with no lung markings beyond it.</p>
            <p><strong>Tension pneumothorax</strong> is a clinical diagnosis and an emergency: a one-way valve traps air, pressure builds, and the mediastinum shifts away, kinking the great veins. Expect tracheal deviation away from the side, distended neck veins, hypotension and tachycardia, with hyperresonance and absent breath sounds. Treatment is <strong>immediate needle decompression</strong>, not waiting for an X-ray.</p>

            <h3>Atelectasis</h3>
            <p>Part of the lung collapses, usually behind a blocked airway (mucus plug, foreign body, tumor) or after surgery with poor breathing. The airless lobe shrinks and pulls the trachea and mediastinum <strong>toward</strong> the collapse. This is the key discriminator from effusion and tension pneumothorax, which push away. Classic stem: fever and a dull, quiet base on postoperative day 1 or 2.</p>

            <h3>COPD (Emphysema)</h3>
            <p>Destroyed alveolar walls and floppy airways trap air. The chest is barrel-shaped, the percussion note is hyperresonant, breath sounds are muffled and expiration is prolonged, sometimes with wheezes. The X-ray shows hyperinflation, flattened diaphragms and decreased lung markings. A blood gas in chronic disease shows a compensated respiratory acidosis, which you can practice in the <a href="/blog/how-to-interpret-abg-usmle">ABG interpretation guide</a>.</p>

            <h3>Asthma</h3>
            <p>Airway muscle tightens and mucus plugs narrow the bronchi, so air whistles through on expiration. Expect expiratory wheezing and a prolonged expiratory phase. A <strong>silent chest</strong> in a severe attack is ominous: so little air is moving that there is nothing to hear.</p>

            <h3>Pulmonary Edema</h3>
            <p>Fluid backs up from a failing left heart into the air spaces. Bubbling crackles are heard at both bases, and the patient often has an S3, distended neck veins and orthopnea. The X-ray shows cephalization of vessels, Kerley B lines, a bat-wing pattern and small effusions. Hear the associated heart sounds in the <a href="/murmur">Heart Lab</a>.</p>

            <h3>Pulmonary Fibrosis</h3>
            <p>A scarred, stiff lung with closed small airways that pop open at the end of inspiration, giving a fine dry crackle like Velcro being pulled apart. Look for clubbing, dyspnea, a dry cough and a restrictive pattern on pulmonary function tests. The X-ray shows reticular opacities and honeycombing at the bases with low lung volumes.</p>

            <h2>The Sounds Glossary</h2>
            <table>
              <thead>
                <tr><th>Sound</th><th>What it is</th><th>Typical cause</th></tr>
              </thead>
              <tbody>
                <tr><td>Vesicular</td><td>Soft, heard mostly on inspiration</td><td>Normal lung</td></tr>
                <tr><td>Bronchial</td><td>Loud, high-pitched, expiration as long as inspiration</td><td>Consolidation (normal over the trachea)</td></tr>
                <tr><td>Fine crackles</td><td>Brief, high-pitched, late inspiration</td><td>Pulmonary fibrosis, early pulmonary edema</td></tr>
                <tr><td>Coarse crackles</td><td>Louder, bubbling, early to mid inspiration</td><td>Pneumonia, bronchiectasis, pulmonary edema</td></tr>
                <tr><td>Wheeze</td><td>Continuous, musical, usually on expiration</td><td>Asthma, COPD</td></tr>
                <tr><td>Rhonchi</td><td>Low-pitched, continuous, clear with cough</td><td>Mucus in large airways, bronchitis</td></tr>
                <tr><td>Stridor</td><td>Harsh, inspiratory</td><td>Upper airway obstruction (croup, epiglottitis, foreign body)</td></tr>
                <tr><td>Pleural friction rub</td><td>Creaking, in both phases</td><td>Pleuritis, pleural inflammation</td></tr>
              </tbody>
            </table>

            <h2>Four Mini-Vignettes to Try</h2>
            <p><strong>1.</strong> A 58-year-old smoker with fever and productive cough has dullness to percussion at the right base, bronchial breath sounds and egophony; the trachea is midline. <em>Lobar pneumonia.</em></p>
            <p><strong>2.</strong> A 70-year-old with heart failure has a stony dull left base, absent breath sounds and decreased fremitus. <em>Pleural effusion</em> (transudative until proven otherwise).</p>
            <p><strong>3.</strong> A tall, thin 20-year-old has sudden pleuritic chest pain and dyspnea, with a hyperresonant right hemithorax and decreased breath sounds, and the trachea is midline. <em>Primary spontaneous pneumothorax.</em></p>
            <p><strong>4.</strong> A patient on postoperative day 2 has a fever, a dull, quiet left base and the trachea deviated <em>toward</em> the left. <em>Left lower lobe atelectasis.</em></p>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/lung-lab">Lung Lab</a>, pick each of the nine conditions, and predict the percussion note, fremitus and trachea position before you listen. Then try the "Name the lung disease" quiz, where each answer opens in the lab. Related tools that build on this: the <a href="/acid-base-interpreter">Acid-Base Interpreter</a> for the blood gas side of respiratory disease, and the <a href="/oxygen-dissociation-curve">oxygen dissociation curve</a> for what happens to oxygen delivery. See our <a href="/blog/oxygen-hemoglobin-dissociation-curve-usmle">oxygen-hemoglobin curve guide</a> for the full explanation. When you want question practice, the <a href="/qbank">USMLE Wise Qbank</a> is free to start.</p>
            <p><em>The chest X-ray in the lab is a schematic drawing, and the sounds are teaching sounds. For exam preparation, not for diagnosis.</em></p>
            HTML,
    ],
    [
        'slug'     => 'spinal-cord-syndromes-usmle',
        'title'    => 'Spinal Cord Syndromes: Brown-Sequard, Anterior and Central Cord (USMLE Guide)',
        'excerpt'  => 'Where each tract crosses is the whole game. Learn the logic once and Brown-Sequard, anterior cord, central cord, tabes dorsalis, B12 deficiency, ALS and polio all become easy to tell apart. Includes a free interactive cord diagram and quiz.',
        'meta_title'       => 'Spinal Cord Syndromes: Brown-Sequard, Central Cord (USMLE)',
        'meta_description' => 'Brown-Sequard, anterior cord, central cord, tabes dorsalis, SCD, ALS and polio for the USMLE: where each tract crosses and what is lost. Free diagrams.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-spinal-cord.webp',
        'body'     => <<<'HTML'
            <p>Spinal cord syndromes are a Step 1 staple because they are pure logic once you know the anatomy: which tract carries what, where it crosses, and which part of the cord a given disease damages. The trap is that the same stem will give you vibration loss on one side and pain loss on the other, and you have to work out why.</p>
            <p>This guide starts with the tract anatomy, then walks each syndrome. You can follow along in our free <a href="/lesion-localizer">Lesion Localizer</a>: choose a syndrome, set the side and level of the lesion, and see the damaged part of a cord cross-section next to a body map of what the patient loses. Its quiz works the other way, from deficit back to lesion.</p>

            <h2>The One Idea That Explains Everything</h2>
            <p>A tract's signs appear on the <strong>same side</strong> as the lesion if it has <em>not crossed yet</em>, and on the <strong>opposite side</strong> if it <em>has</em>. Three tracts matter, and each crosses at a different place:</p>
            <table>
              <thead>
                <tr><th>Tract</th><th>Carries</th><th>Crosses</th><th>Signs after a cord lesion</th></tr>
              </thead>
              <tbody>
                <tr><td>Dorsal columns (gracile and cuneate)</td><td>Vibration, position, fine touch</td><td>In the medulla</td><td>Same side, below the lesion</td></tr>
                <tr><td>Lateral corticospinal tract</td><td>Voluntary movement</td><td>In the medulla (pyramidal decussation)</td><td>Same side, below the lesion: upper motor neuron signs</td></tr>
                <tr><td>Spinothalamic tract</td><td>Pain, temperature</td><td>In the cord, 1 to 2 levels above where it entered</td><td>Opposite side, beginning 1 to 2 levels below the lesion</td></tr>
                <tr><td>Anterior horn</td><td>Lower motor neuron cell bodies</td><td>Not applicable</td><td>Same side, at the level: flaccid weakness, atrophy, fasciculations</td></tr>
              </tbody>
            </table>
            <p>Remember the upper versus lower motor neuron signs: <strong>upper</strong> (corticospinal tract) means spasticity, hyperreflexia, a Babinski sign and weakness without much atrophy. <strong>Lower</strong> (anterior horn or nerve root) means flaccid weakness, hyporeflexia or areflexia, atrophy and fasciculations.</p>

            <h2>A Four-Question Method</h2>
            <ol>
              <li><strong>Upper motor neuron, lower motor neuron, or both?</strong></li>
              <li><strong>Which side?</strong> Is the sensory loss on the same side as the weakness or opposite?</li>
              <li><strong>Which modality is lost?</strong> Vibration and position (dorsal columns) or pain and temperature (spinothalamic)?</li>
              <li><strong>Is there a level?</strong> Sensory levels: nipples T4, umbilicus T10, inguinal ligament L1.</li>
            </ol>

            <h2>Complete Transection</h2>
            <p>Trauma, tumor or transverse myelitis cuts the entire cord. Below the level, every modality and all voluntary movement are lost on both sides, with bladder and bowel dysfunction. At first there is <strong>spinal shock</strong>: flaccid paralysis and absent reflexes. Over days to weeks, upper motor neuron signs appear with spasticity and hyperreflexia. A cervical lesion at C3 to C5 threatens the phrenic nerve and breathing ("C3, 4, 5 keeps the diaphragm alive").</p>

            <h2>Brown-Sequard Syndrome (Hemisection)</h2>
            <p>Half of the cord is cut: a stab wound, a tumor, multiple sclerosis or a disc herniation. This is the best test of the crossing rule.</p>
            <ul>
              <li><strong>Same side, below the lesion:</strong> upper motor neuron weakness (corticospinal tract) and loss of vibration, position and fine touch (dorsal columns).</li>
              <li><strong>Opposite side, starting 1 to 2 levels below:</strong> loss of pain and temperature (spinothalamic tract, already crossed).</li>
              <li><strong>Same side, at the level:</strong> lower motor neuron signs and loss of all sensation in that segment. An ipsilateral Horner syndrome appears if the lesion is above T1.</li>
            </ul>
            <p>The exam question is almost always: "Which finding is on the <em>opposite</em> side?" Answer: pain and temperature.</p>

            <h2>Anterior Cord Syndrome</h2>
            <p>Infarction of the anterior spinal artery, which supplies the anterior two-thirds of the cord. Classic causes are aortic dissection, aortic surgery and severe hypotension, since the thoracic cord is a watershed zone and the lower cord depends on the artery of Adamkiewicz (a large radicular branch entering around T9 to L2).</p>
            <ul>
              <li><strong>Lost, bilaterally, below the lesion:</strong> voluntary movement (corticospinal tracts) and pain and temperature (spinothalamic tracts).</li>
              <li><strong>Preserved:</strong> vibration, position and fine touch, because the dorsal columns are supplied by the posterior spinal arteries.</li>
              <li>Bladder and bowel dysfunction usually accompany it.</li>
            </ul>

            <h2>Central Cord Syndrome</h2>
            <p>A lesion in the center of the cord, most often in the neck. The causes are <strong>syringomyelia</strong> (a fluid-filled cavity, often C8 to T1, associated with Chiari I malformation), or a hyperextension injury in an older patient with cervical spondylosis.</p>
            <ul>
              <li><strong>Cape-like (shawl) loss of pain and temperature</strong> over the shoulders and arms, because crossing spinothalamic fibers are cut in the anterior white commissure. Vibration and position are preserved.</li>
              <li><strong>Weakness greater in the arms than the legs.</strong> Cervical (arm) fibers lie most medially in the corticospinal tract, so a central lesion hits them first. Arms may show lower motor neuron signs as the anterior horns are involved.</li>
            </ul>

            <h2>Dorsal Column Disease: Tabes Dorsalis</h2>
            <p>Tertiary neurosyphilis degenerates the dorsal columns and dorsal roots. Expect loss of vibration and position, a <strong>sensory ataxia</strong> (a wide-based, stomping gait that is worse in the dark), a <strong>positive Romberg sign</strong>, areflexia, sharp lancinating pains, Charcot joints and <strong>Argyll Robertson pupils</strong> (they accommodate but do not react to light). Motor strength and pain and temperature are spared. Treatment is penicillin.</p>

            <h2>Subacute Combined Degeneration (Vitamin B12 Deficiency)</h2>
            <p>The "combined" in the name means dorsal columns <em>and</em> lateral corticospinal tracts (and sometimes spinocerebellar tracts) are involved. The patient has paresthesias and loss of vibration and position together with spastic weakness, hyperreflexia and a Babinski sign. Look for megaloblastic anemia, elevated methylmalonic acid and homocysteine, and a cause: pernicious anemia, ileal disease or resection, fish tapeworm, a strict vegan diet, metformin, or nitrous oxide exposure. Treat with vitamin B12; giving folate alone can correct the anemia while the neurologic damage progresses.</p>

            <h2>Amyotrophic Lateral Sclerosis (ALS)</h2>
            <p>ALS is the disease of <strong>both upper and lower motor neurons with no sensory loss</strong>. You see spasticity and hyperreflexia (corticospinal) together with fasciculations and atrophy (anterior horn), progressing to bulbar weakness and respiratory failure. Eye movements, bladder and bowel function, and all sensation are spared. A minority of familial cases involve the superoxide dismutase (SOD1) gene. Riluzole, which reduces glutamate excitotoxicity, modestly prolongs survival.</p>

            <h2>Anterior Horn Disease: Poliomyelitis</h2>
            <p>Poliovirus destroys anterior horn cells. The result is an <strong>asymmetric flaccid paralysis with fasciculations, atrophy and absent reflexes, and no sensory loss</strong>, after a febrile illness. The infantile equivalent is spinal muscular atrophy (SMN1 deletion), the "floppy baby" with tongue fasciculations.</p>

            <h2>Conus Medullaris Versus Cauda Equina</h2>
            <p>These two are tested together. The spinal cord ends at about L1 to L2; everything below is nerve roots. Both are surgical emergencies that call for urgent MRI.</p>
            <table>
              <thead>
                <tr><th>Feature</th><th>Conus medullaris</th><th>Cauda equina</th></tr>
              </thead>
              <tbody>
                <tr><td>What is injured</td><td>The sacral cord segments</td><td>Lumbosacral nerve roots (peripheral nerves)</td></tr>
                <tr><td>Onset</td><td>Often sudden</td><td>Often gradual</td></tr>
                <tr><td>Pain</td><td>Less severe, perineal</td><td>Severe radicular pain</td></tr>
                <tr><td>Distribution</td><td>Symmetric, bilateral</td><td>Often asymmetric</td></tr>
                <tr><td>Weakness</td><td>Mild, may mix upper and lower motor neuron signs</td><td>Lower motor neuron: flaccid, areflexic</td></tr>
                <tr><td>Saddle anesthesia</td><td>Yes</td><td>Yes</td></tr>
                <tr><td>Bladder and bowel</td><td>Early</td><td>Late</td></tr>
              </tbody>
            </table>

            <h2>Summary Table</h2>
            <table>
              <thead>
                <tr><th>Syndrome</th><th>Classic cause</th><th>Motor</th><th>Vibration, position</th><th>Pain, temperature</th></tr>
              </thead>
              <tbody>
                <tr><td>Complete transection</td><td>Trauma, tumor, myelitis</td><td>Lost, bilateral</td><td>Lost, bilateral</td><td>Lost, bilateral</td></tr>
                <tr><td>Brown-Sequard</td><td>Stab wound, tumor, MS</td><td>Same side (UMN)</td><td>Same side</td><td>Opposite side</td></tr>
                <tr><td>Anterior cord</td><td>Anterior spinal artery infarct</td><td>Lost, bilateral</td><td>Spared</td><td>Lost, bilateral</td></tr>
                <tr><td>Central cord</td><td>Syringomyelia, hyperextension injury</td><td>Arms worse than legs</td><td>Spared</td><td>Cape-like loss</td></tr>
                <tr><td>Tabes dorsalis</td><td>Neurosyphilis</td><td>Spared</td><td>Lost</td><td>Spared</td></tr>
                <tr><td>Subacute combined degeneration</td><td>B12 deficiency</td><td>Spastic weakness</td><td>Lost</td><td>Spared</td></tr>
                <tr><td>ALS</td><td>Neurodegeneration</td><td>UMN and LMN</td><td>Spared</td><td>Spared</td></tr>
                <tr><td>Polio</td><td>Poliovirus</td><td>LMN, flaccid, asymmetric</td><td>Spared</td><td>Spared</td></tr>
              </tbody>
            </table>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/lesion-localizer">Lesion Localizer</a>, switch the side and level of a Brown-Sequard lesion and watch which part of the body map changes, then try the "Find the lesion" quiz. The Localizer also covers the brachial plexus; our companion guide to <a href="/blog/brachial-plexus-injuries-usmle">brachial plexus injuries</a> explains that half. For brain-level localization, see <a href="/blog/stroke-syndromes-by-artery-usmle">stroke syndromes by artery</a> and the <a href="/stroke-lab">Stroke Lab</a>. Question practice is free to start in the <a href="/qbank">USMLE Wise Qbank</a>.</p>
            <p><em>These are simplified teaching diagrams. For exam preparation, not for diagnosis.</em></p>
            HTML,
    ],
    [
        'slug'     => 'brachial-plexus-injuries-usmle',
        'title'    => 'Brachial Plexus Injuries: Erb vs Klumpke, Radial, Ulnar, Median (USMLE)',
        'excerpt'  => 'Learn the plexus once (roots, trunks, divisions, cords, branches) and every classic injury, from Erb palsy to wrist drop to winged scapula, becomes a short chain of logic. With a free clickable plexus diagram and quiz.',
        'meta_title'       => 'Brachial Plexus Injuries: Erb vs Klumpke Palsy (USMLE)',
        'meta_description' => 'Erb vs Klumpke, radial, ulnar, median, axillary and long thoracic nerve injuries for the USMLE: cause, deficit and classic sign. Free clickable plexus diagram.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-brachial-plexus.webp',
        'body'     => <<<'HTML'
            <p>Brachial plexus questions look like memorization, but they are really a short logic puzzle: where was the nerve injured, which muscles does it supply, and what posture or sign results? A student who knows the layout of the plexus can derive almost every answer, and a student who only memorizes the list will confuse median and ulnar the first time a stem describes a claw hand.</p>
            <p>This guide builds the plexus first, then goes through each classic injury with its usual cause and its signature sign. You can follow along in our free <a href="/lesion-localizer">Lesion Localizer</a>: switch to the Brachial plexus tab, click any root, trunk, cord or nerve on the diagram, and see the injury it produces. The "Find the lesion" quiz works from deficit back to site.</p>

            <h2>The Layout: Roots, Trunks, Divisions, Cords, Branches</h2>
            <p>The mnemonic is "<strong>R</strong>andy <strong>T</strong>ravis <strong>D</strong>rinks <strong>C</strong>old <strong>B</strong>eer." The plexus is formed from the ventral rami of C5 to T1.</p>
            <table>
              <thead>
                <tr><th>Level</th><th>Structures</th><th>Useful anchor</th></tr>
              </thead>
              <tbody>
                <tr><td>Roots</td><td>C5, C6, C7, C8, T1</td><td>The long thoracic nerve comes straight off the roots (C5 to C7)</td></tr>
                <tr><td>Trunks</td><td>Upper (C5, C6), middle (C7), lower (C8, T1)</td><td>The suprascapular nerve comes off the upper trunk</td></tr>
                <tr><td>Divisions</td><td>Three anterior, three posterior</td><td>Rarely tested</td></tr>
                <tr><td>Cords</td><td>Lateral, posterior, medial (named for their relation to the axillary artery)</td><td>The cords give off the major nerves</td></tr>
                <tr><td>Terminal branches</td><td>Musculocutaneous, axillary, radial, median, ulnar</td><td>The five nerves you must know</td></tr>
              </tbody>
            </table>
            <p>Which cord gives which nerve, in one line each:</p>
            <ul>
              <li><strong>Lateral cord:</strong> musculocutaneous, and part of the median (the lateral head).</li>
              <li><strong>Posterior cord:</strong> axillary and radial (plus the subscapular and thoracodorsal nerves).</li>
              <li><strong>Medial cord:</strong> ulnar, and part of the median (the medial head).</li>
            </ul>

            <h2>Trunk Injuries: Erb and Klumpke</h2>
            <h3>Erb-Duchenne Palsy (Upper Trunk, C5 to C6)</h3>
            <p><strong>Mechanism:</strong> excessive separation of the neck and shoulder, such as shoulder dystocia at birth, or a fall or motorcycle crash onto the shoulder.</p>
            <p><strong>Sign: "waiter's tip" posture.</strong> The arm hangs adducted and internally rotated with the forearm extended and pronated, as if reaching for a tip behind the back. This happens because the deltoid and supraspinatus (abduction), infraspinatus (external rotation) and biceps (elbow flexion and supination) are all weak. Sensation is lost over the lateral arm.</p>

            <h3>Klumpke Palsy (Lower Trunk, C8 to T1)</h3>
            <p><strong>Mechanism:</strong> excessive abduction of the arm, such as grabbing a branch while falling, or traction on the arm during a breech delivery. A Pancoast tumor of the lung apex also compresses the lower plexus.</p>
            <p><strong>Sign: claw hand.</strong> The intrinsic muscles of the hand are weak, so the fingers are clawed, and sensation is lost on the medial arm and hand. Because the T1 sympathetic fibers run with this root, an ipsilateral <strong>Horner syndrome</strong> (ptosis, miosis, anhidrosis) may be present.</p>

            <h2>Branches From the Roots and Trunks</h2>
            <h3>Long Thoracic Nerve (C5 to C7)</h3>
            <p>Supplies the serratus anterior. Injured during mastectomy or axillary node dissection, or by a blow to the lateral chest. <strong>Sign: winged scapula</strong> (the medial border lifts off the chest wall when the patient pushes against a wall), and difficulty raising the arm above the horizontal.</p>
            <h3>Suprascapular Nerve (Upper Trunk, C5 to C6)</h3>
            <p>Supplies the supraspinatus (initiates abduction in the first 15 degrees) and infraspinatus (external rotation). Weak initiation of abduction and weak external rotation.</p>

            <h2>Cord and Nerve Injuries</h2>
            <h3>Axillary Nerve (Posterior Cord, C5 to C6)</h3>
            <p><strong>Cause:</strong> surgical neck fracture of the humerus, or anterior shoulder dislocation.</p>
            <p><strong>Deficit:</strong> paralysis of the deltoid (abduction from about 15 to 90 degrees) and teres minor, and loss of sensation over the lateral shoulder (the "regimental badge" area). The shoulder looks flattened.</p>

            <h3>Radial Nerve (Posterior Cord, C5 to T1)</h3>
            <p><strong>Cause:</strong> midshaft humeral fracture (the nerve runs in the spiral groove), or compression in the axilla ("crutch palsy") or at the arm ("Saturday night palsy").</p>
            <p><strong>Deficit: wrist drop.</strong> Loss of wrist and finger extension, with sensory loss over the dorsum of the hand. With a groove injury the triceps is spared because its branches leave the nerve higher up; with an axillary injury the triceps is weak too. Grip is weak because extension of the wrist is needed for a strong fist.</p>

            <h3>Musculocutaneous Nerve (Lateral Cord, C5 to C7)</h3>
            <p>Supplies the biceps, brachialis and coracobrachialis. <strong>Deficit:</strong> weak elbow flexion and forearm supination, a lost biceps reflex, and sensory loss over the lateral forearm.</p>

            <h3>Median Nerve (Lateral and Medial Cords, C6 to T1)</h3>
            <p>The location of the injury changes the picture.</p>
            <ul>
              <li><strong>Proximal injury (supracondylar fracture of the humerus):</strong> loss of forearm pronation and of flexion of the thumb, index and middle fingers. When the patient tries to make a fist, only the ring and little fingers curl: the <strong>"hand of benediction."</strong></li>
              <li><strong>Distal injury (carpal tunnel at the wrist):</strong> weakness of thumb opposition and abduction with thenar muscle wasting ("ape hand"), and numbness of the lateral three and a half fingers. The skin over the thenar eminence is spared because the palmar cutaneous branch leaves the nerve before the tunnel.</li>
            </ul>

            <h3>Ulnar Nerve (Medial Cord, C8 to T1)</h3>
            <p><strong>Cause:</strong> fracture of the medial epicondyle (the "funny bone," at the elbow), or the hook of the hamate at the wrist.</p>
            <p><strong>Deficit: claw hand.</strong> Weak finger abduction and adduction (interossei), weak ring and little finger lumbricals, a positive <strong>Froment sign</strong> (the patient pinches paper using thumb flexion to compensate for a weak adductor pollicis), and sensory loss over the medial one and a half fingers. The <strong>ulnar paradox</strong>: a distal injury (the wrist) produces a worse claw than a proximal one (the elbow), because in a proximal injury the flexor digitorum profundus to the ring and little fingers is also paralyzed and cannot curl the fingers.</p>

            <h2>The Master Table</h2>
            <table>
              <thead>
                <tr><th>Injury</th><th>Level</th><th>Usual cause</th><th>Signature sign</th></tr>
              </thead>
              <tbody>
                <tr><td>Erb palsy</td><td>Upper trunk (C5 to C6)</td><td>Shoulder dystocia, neck-shoulder separation</td><td>Waiter's tip posture</td></tr>
                <tr><td>Klumpke palsy</td><td>Lower trunk (C8 to T1)</td><td>Abduction traction, Pancoast tumor</td><td>Claw hand, possible Horner syndrome</td></tr>
                <tr><td>Long thoracic</td><td>Roots (C5 to C7)</td><td>Mastectomy, axillary dissection</td><td>Winged scapula</td></tr>
                <tr><td>Suprascapular</td><td>Upper trunk branch</td><td>Shoulder trauma</td><td>Weak abduction start, weak external rotation</td></tr>
                <tr><td>Axillary</td><td>Posterior cord (C5 to C6)</td><td>Surgical neck fracture, shoulder dislocation</td><td>Deltoid paralysis, lateral shoulder numbness</td></tr>
                <tr><td>Radial</td><td>Posterior cord (C5 to T1)</td><td>Midshaft humerus fracture, crutches</td><td>Wrist drop</td></tr>
                <tr><td>Musculocutaneous</td><td>Lateral cord (C5 to C7)</td><td>Rare, trauma</td><td>Weak elbow flexion and supination</td></tr>
                <tr><td>Median</td><td>Lateral and medial cords (C6 to T1)</td><td>Supracondylar fracture, carpal tunnel</td><td>Hand of benediction (proximal), ape hand (distal)</td></tr>
                <tr><td>Ulnar</td><td>Medial cord (C8 to T1)</td><td>Medial epicondyle fracture, hook of hamate</td><td>Claw hand, Froment sign</td></tr>
                <tr><td>Posterior cord</td><td>Axillary plus radial</td><td>Axillary trauma</td><td>Wrist drop plus deltoid loss</td></tr>
              </tbody>
            </table>

            <h2>Three Reasoning Shortcuts</h2>
            <ul>
              <li><strong>Posture first.</strong> Waiter's tip is Erb. Claw is Klumpke or ulnar. Wrist drop is radial. Hand of benediction is a proximal median injury. Wing is long thoracic.</li>
              <li><strong>Use the cord.</strong> If the deficits include both deltoid and wrist extension, think posterior cord. If the biceps is weak, think lateral cord or the musculocutaneous nerve.</li>
              <li><strong>Use the cause.</strong> A birth injury with the arm adducted and internally rotated is Erb. A fall that catches a branch is Klumpke. A mastectomy leads to a winged scapula. A humeral midshaft fracture leads to wrist drop.</li>
            </ul>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/lesion-localizer">Lesion Localizer</a>, select the Brachial plexus tab and click each of the ten injuries (Erb, Klumpke, long thoracic, suprascapular, axillary, radial, musculocutaneous, median, ulnar, posterior cord) to see which part of the plexus is highlighted. Then run the "Find the lesion" quiz. The tool's spinal cord half is explained in our <a href="/blog/spinal-cord-syndromes-usmle">spinal cord syndromes guide</a>, and for brain-level localization see <a href="/blog/stroke-syndromes-by-artery-usmle">stroke syndromes by artery</a>. For question practice, the <a href="/qbank">USMLE Wise Qbank</a> is free to start.</p>
            <p><em>These are simplified teaching diagrams. For exam preparation, not for diagnosis.</em></p>
            HTML,
    ],
    [
        'slug'     => 'stroke-syndromes-by-artery-usmle',
        'title'    => 'Stroke Syndromes by Artery: ACA, MCA, PCA and Brainstem Strokes (USMLE)',
        'excerpt'  => 'A systematic way to name the blocked artery from the deficits: cortical signs, then the visual field, then the brainstem pattern. Every classic syndrome from ACA to Wallenberg in two tables, with a free 3D Circle of Willis you can block artery by artery.',
        'meta_title'       => 'Stroke Syndromes by Artery: ACA vs MCA vs PCA (USMLE)',
        'meta_description' => 'ACA, MCA, PCA, lacunar, basilar, AICA, PICA and medullary stroke syndromes for the USMLE: deficits, visual fields and clues. Free 3D Circle of Willis lab.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-2-ck', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 11,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-stroke-lab.webp',
        'body'     => <<<'HTML'
            <p>"Which artery is occluded?" is one of the most dependable question stems in neurology, on Step 1 for anatomy and on Step 2 CK as part of the stroke workup. The trick is that you do not have to memorize nineteen vessels. You need an order of operations: read the cortical signs first, then the visual field, then look for the crossed pattern that means brainstem.</p>
            <p>This guide gives you that order, then two tables covering the classic syndromes. You can see every one of them in our free <a href="/stroke-lab">3D Stroke Lab</a>: click an artery in a rotatable Circle of Willis, choose the left or right side, and the brain territory that dies turns red, along with the body map of weakness and sensory loss and the visual-field chart.</p>

            <h2>The Order of Operations</h2>
            <ol>
              <li><strong>Cortical signs?</strong> Aphasia, neglect, gaze deviation, or a visual field cut point to a cerebral artery (anterior circulation, or the PCA).</li>
              <li><strong>Which part of the body is weak?</strong> Leg worse than arm is the ACA. Face and arm worse than leg is the MCA. Face, arm and leg equally, with no cortical signs, is the internal capsule (lacunar or anterior choroidal).</li>
              <li><strong>What does the visual field look like?</strong> A homonymous hemianopia with macular sparing and no weakness is the PCA.</li>
              <li><strong>Is there a crossed pattern?</strong> A cranial nerve deficit on one side with limb signs on the other always means brainstem.</li>
            </ol>
            <p>A note on language: the left hemisphere runs language in about 95% of right-handed people and about 70% of left-handed people. The Stroke Lab and this guide assume a left-dominant patient, so a left-sided lesion gives aphasia and a right-sided lesion gives neglect.</p>

            <h2>Anterior Circulation</h2>
            <table>
              <thead>
                <tr><th>Artery</th><th>Classic deficits</th><th>What sets it apart</th></tr>
              </thead>
              <tbody>
                <tr><td>Internal carotid (ICA)</td><td>Transient monocular blindness (amaurosis fugax) in the eye on the same side, then a large MCA (and sometimes ACA) stroke</td><td>The eye goes first, then the brain on the opposite side</td></tr>
                <tr><td>Anterior cerebral (ACA)</td><td>Opposite leg weakness and numbness (worse than arm), abulia, urinary incontinence, grasp reflex</td><td>The leg area lives on the medial surface of the brain</td></tr>
                <tr><td>Middle cerebral (MCA)</td><td>Opposite face and arm weakness and sensory loss, gaze deviation toward the lesion, plus aphasia (left) or neglect (right), and a visual field cut</td><td>The most commonly occluded cerebral artery</td></tr>
                <tr><td>MCA superior division</td><td>Face and arm weakness, Broca aphasia on the left (non-fluent speech, intact comprehension)</td><td>Knows what to say but cannot say it</td></tr>
                <tr><td>MCA inferior division</td><td>Wernicke aphasia on the left (fluent but meaningless speech, poor comprehension), or neglect on the right, with a visual field cut and little weakness</td><td>Strong but not making sense</td></tr>
                <tr><td>Lenticulostriate arteries (lacunar)</td><td>Pure motor hemiparesis, pure sensory loss, ataxic hemiparesis or dysarthria with clumsy hand, with no cortical signs</td><td>Caused by hypertension and diabetes (lipohyalinosis); the face, arm and leg are affected together</td></tr>
                <tr><td>Anterior choroidal</td><td>Opposite hemiparesis, hemisensory loss and homonymous hemianopia</td><td>A triad with intact language and attention</td></tr>
              </tbody>
            </table>
            <p><strong>Why the cortical homunculus matters:</strong> in the cortex the body is spread out across the surface, so a stroke hits one part of it (leg for ACA, face and arm for MCA). In the internal capsule, the same fibers are squeezed together, so a tiny lacunar stroke can weaken the whole side.</p>
            <p><strong>The optic radiations run through MCA territory</strong>, so an MCA stroke can add a visual field cut. The lower fibers (temporal lobe, Meyer loop) give a "pie in the sky" superior quadrantanopia, and the upper fibers (parietal lobe) give a "pie on the floor" inferior quadrantanopia. A dominant angular gyrus lesion produces Gerstmann syndrome: agraphia, acalculia, finger agnosia and left-right confusion.</p>

            <h2>Posterior Circulation</h2>
            <table>
              <thead>
                <tr><th>Artery</th><th>Classic deficits</th><th>What sets it apart</th></tr>
              </thead>
              <tbody>
                <tr><td>Posterior cerebral (PCA)</td><td>Opposite homonymous hemianopia with macular sparing; alexia without agraphia if left-sided and the corpus callosum splenium is involved; prosopagnosia</td><td>Blind to one side but strong on both</td></tr>
                <tr><td>Thalamic branches of the PCA</td><td>Opposite sensory loss, later severe burning pain (Dejerine-Roussy thalamic pain syndrome)</td><td>Sensory loss then pain</td></tr>
                <tr><td>PCA first segment (midbrain perforators)</td><td>Weber syndrome: CN III palsy on the lesion side (eye down and out, dilated pupil) with opposite hemiparesis</td><td>Look at the eye first, then the limbs</td></tr>
                <tr><td>Top of the basilar</td><td>Drowsiness, bilateral visual loss, inability to look upward, memory loss, peduncular hallucinations</td><td>Sleepy, blind and cannot look up</td></tr>
                <tr><td>Basilar artery (pons)</td><td>Locked-in syndrome: quadriplegia and loss of speech with preserved consciousness, vertical eye movements and blinking</td><td>Awake, aware and paralyzed</td></tr>
                <tr><td>Paramedian pontine branches</td><td>Opposite hemiparesis with a lower motor neuron facial palsy (and sometimes lateral gaze palsy) on the lesion side</td><td>Crossed findings: face one side, body the other</td></tr>
                <tr><td>AICA (lateral inferior pons)</td><td>Facial paralysis, deafness, tinnitus and vertigo on the lesion side; facial pain and temperature loss on the lesion side; opposite body pain and temperature loss; ipsilateral Horner syndrome and ataxia</td><td>Ear and face are involved</td></tr>
                <tr><td>Superior cerebellar (SCA)</td><td>Ataxia and intention tremor on the lesion side, nausea, dysarthria, sometimes opposite pain and temperature loss</td><td>Same-side clumsiness (the cerebellum does not cross)</td></tr>
                <tr><td>PICA or vertebral artery (lateral medulla)</td><td>Wallenberg syndrome: facial pain and temperature loss on the lesion side, body pain and temperature loss on the opposite side, hoarseness, dysphagia, vertigo, nystagmus, ipsilateral Horner syndrome and ataxia</td><td>Face one way, body the other, with no weakness</td></tr>
                <tr><td>Anterior spinal branches (medial medulla)</td><td>Dejerine syndrome: opposite hemiparesis sparing the face, opposite loss of vibration and position, and tongue deviation toward the lesion</td><td>The three Ms: Motor, Medial lemniscus, Move the tongue</td></tr>
              </tbody>
            </table>

            <h2>Telling the Brainstem Strokes Apart</h2>
            <p>Two memory tools save time on brainstem questions.</p>
            <ul>
              <li><strong>Lateral versus medial.</strong> Medial strokes affect the motor pathway (weakness), the medial lemniscus (vibration and position) and midline cranial nerves III, IV, VI and XII. Lateral strokes affect the spinothalamic tract (pain and temperature), spinal trigeminal nucleus (face), sympathetic fibers (Horner syndrome) and the cerebellar connections, and they spare strength.</li>
              <li><strong>AICA versus PICA.</strong> Both are lateral brainstem strokes with crossed pain and temperature loss and Horner syndrome. <strong>AICA</strong> adds a droopy face (facial nerve) and deafness (the labyrinthine artery usually comes off AICA). <strong>PICA</strong> adds hoarseness and difficulty swallowing (nucleus ambiguus) with a normal face and normal hearing.</li>
            </ul>

            <h2>The Visual Field Cheat Sheet</h2>
            <table>
              <thead>
                <tr><th>Lesion site</th><th>Field defect</th></tr>
              </thead>
              <tbody>
                <tr><td>Optic nerve (or ophthalmic artery)</td><td>Blindness in one eye</td></tr>
                <tr><td>Optic chiasm</td><td>Bitemporal hemianopia</td></tr>
                <tr><td>Optic tract (anterior choroidal)</td><td>Opposite homonymous hemianopia</td></tr>
                <tr><td>Temporal lobe (Meyer loop)</td><td>Opposite superior quadrantanopia ("pie in the sky")</td></tr>
                <tr><td>Parietal lobe</td><td>Opposite inferior quadrantanopia ("pie on the floor")</td></tr>
                <tr><td>Occipital cortex (PCA)</td><td>Opposite homonymous hemianopia with macular sparing</td></tr>
              </tbody>
            </table>
            <p>Macular sparing happens because the occipital pole has a dual blood supply from the PCA and branches of the MCA.</p>

            <h2>The Connecting Arteries Are Not Strokes, They Are Aneurysms</h2>
            <p>The anterior communicating artery and posterior communicating artery are collateral channels, so blocking them rarely causes a stroke. Their exam importance is as <strong>berry aneurysm sites</strong>. The anterior communicating artery is the most common, and a rupture causes a subarachnoid hemorrhage with a thunderclap headache. A posterior communicating artery aneurysm compresses the oculomotor nerve, giving an eye turned down and out with a <strong>dilated pupil</strong>. If the pupil is spared (as in diabetic ischemic third nerve palsy), think ischemia rather than compression.</p>
            <p>The circle itself is complete in only about half of people, which is why the size of a stroke from the same blocked artery can vary between patients.</p>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/stroke-lab">Stroke Lab</a>, block each artery on both sides, and read the deficits before you check the body map. The "Name the artery" quiz gives a patient and asks for the artery, and each answer opens in the lab so you can see the territory. Management (the time windows for thrombolysis and thrombectomy) is a Step 2 CK topic; this guide and the lab stay on anatomy.</p>
            <p>For spinal-level localization, see the <a href="/blog/spinal-cord-syndromes-usmle">spinal cord syndromes guide</a> and the <a href="/blog/brachial-plexus-injuries-usmle">brachial plexus guide</a>, both built on the <a href="/lesion-localizer">Lesion Localizer</a>. For the cardiac causes of embolic stroke, hear the murmurs in the <a href="/murmur">Heart Lab</a>. Question practice is free to start in the <a href="/qbank">USMLE Wise Qbank</a>.</p>
            <p><em>The brain and vessels in the Stroke Lab are drawn by our own code for teaching, not from a scan. Territories are approximate and vascular anatomy varies between people. For exam preparation, not for diagnosing or treating a patient.</em></p>
            HTML,
    ],
    [
        'slug'     => 'heart-murmurs-usmle',
        'title'    => 'Heart Murmurs Chart: Timing, Location and Maneuvers Explained (USMLE)',
        'excerpt'  => 'A four-step method to name any murmur: systolic or diastolic, what shape, where it is loudest, and how it changes with inspiration, handgrip, squatting and Valsalva. Includes the full murmur table and a free interactive Heart Lab where you can hear each one.',
        'meta_title'       => 'Heart Murmurs Chart and Maneuvers Explained (USMLE)',
        'meta_description' => 'Identify every USMLE heart murmur by timing, location and maneuver: AS, MR, HOCM, MVP, AR, MS, VSD, PDA and more. Free interactive Heart Lab with murmur sounds.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-2-ck', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 10,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-heart-murmurs.webp',
        'body'     => <<<'HTML'
            <p>Murmurs are a classic place where memorization alone fails. The exam rarely asks "what does aortic stenosis sound like?" It gives you a patient, a stethoscope finding and a maneuver, and asks you to put them together. The students who do well have a method rather than a list.</p>
            <p>This guide gives you that method, then the full table of board murmurs and what each maneuver does. You can <em>hear</em> all of them in our free interactive <a href="/murmur">Heart Lab</a>: tap a listening point on the chest figure (Murmur Man) or pick a murmur, press Listen, watch the live sound trace, then apply the bedside maneuvers and hear what changes. (The Heart Lab's sounds are synthesized from each murmur's timing and pitch, not patient recordings; use headphones.)</p>

            <h2>A Four-Step Method</h2>
            <ol>
              <li><strong>When is it?</strong> Systolic (between S1 and S2), diastolic (between S2 and the next S1), or continuous. Feel the carotid pulse: a murmur that coincides with the pulse is systolic.</li>
              <li><strong>What shape?</strong> Crescendo-decrescendo (diamond) means ejection across a narrowed outflow. Plateau (holosystolic) means a constant leak between a high-pressure and a low-pressure chamber. Decrescendo means a leak that fades as pressures equalize. A low rumble means a narrowed inflow valve.</li>
              <li><strong>Where is it loudest, and where does it radiate?</strong> The five listening points are Aortic (right 2nd intercostal space), Pulmonic (left 2nd), Erb's point (left 3rd), Tricuspid (left lower sternal border) and Mitral (apex, 5th intercostal space).</li>
              <li><strong>What does a maneuver do?</strong> Maneuvers change preload or afterload, which changes the loudness in a predictable way.</li>
            </ol>

            <h2>Systolic Murmurs</h2>
            <h3>Ejection Murmurs (Crescendo-Decrescendo)</h3>
            <table>
              <thead>
                <tr><th>Murmur</th><th>Best heard</th><th>Key clues</th></tr>
              </thead>
              <tbody>
                <tr><td>Aortic stenosis</td><td>Right 2nd intercostal space, radiating to the carotids</td><td>Syncope, angina and dyspnea; pulsus parvus et tardus; S4; ejection click if the valve is bicuspid; calcific disease in older adults</td></tr>
                <tr><td>Pulmonic stenosis</td><td>Left 2nd intercostal space</td><td>Louder with inspiration; Noonan syndrome; congenital rubella</td></tr>
                <tr><td>Hypertrophic cardiomyopathy (HOCM)</td><td>Left lower sternal border and apex</td><td>Young athlete with syncope or sudden death; family history; S4; louder when preload falls</td></tr>
                <tr><td>Atrial septal defect</td><td>Left 2nd intercostal space (flow across the pulmonic valve)</td><td>A <strong>wide, fixed split S2</strong> is the real clue; the murmur itself is soft</td></tr>
              </tbody>
            </table>

            <h3>Holosystolic (Plateau) Murmurs</h3>
            <table>
              <thead>
                <tr><th>Murmur</th><th>Best heard</th><th>Key clues</th></tr>
              </thead>
              <tbody>
                <tr><td>Mitral regurgitation</td><td>Apex, radiating to the axilla</td><td>Causes include mitral valve prolapse, rheumatic disease, endocarditis, a dilated ventricle, and papillary muscle rupture 2 to 7 days after a myocardial infarction</td></tr>
                <tr><td>Tricuspid regurgitation</td><td>Left lower sternal border</td><td>Louder with inspiration (Carvallo sign); endocarditis in people who inject drugs; Ebstein anomaly; carcinoid; pulsatile liver and prominent v waves</td></tr>
                <tr><td>Ventricular septal defect</td><td>Left lower sternal border</td><td>Harsh murmur, often with a thrill; smaller defects are louder; a common congenital defect; post-infarction septal rupture can cause one</td></tr>
              </tbody>
            </table>

            <h3>Mitral Valve Prolapse: Click Then Murmur</h3>
            <p>A mid-systolic click followed by a late systolic murmur at the apex. It comes from myxomatous degeneration of the valve (associated with Marfan syndrome and Ehlers-Danlos syndrome). It is one of the two famous murmurs that behave "backwards" with maneuvers (see below).</p>

            <h2>Diastolic Murmurs</h2>
            <p>Diastolic murmurs are essentially always pathologic, which is a useful exam rule.</p>
            <table>
              <thead>
                <tr><th>Murmur</th><th>Best heard</th><th>Key clues</th></tr>
              </thead>
              <tbody>
                <tr><td>Aortic regurgitation</td><td>Left sternal border (Erb's point)</td><td>Early diastolic decrescendo, blowing; wide pulse pressure, bounding pulses, head bobbing; an apical Austin Flint rumble; causes include aortic root dilation (Marfan syndrome), bicuspid valve, endocarditis and syphilis</td></tr>
                <tr><td>Mitral stenosis</td><td>Apex, best with the patient on the left side</td><td>Opening snap followed by a mid-diastolic rumble; nearly always rheumatic; left atrial enlargement leads to atrial fibrillation, and dysphagia or hoarseness from compression</td></tr>
              </tbody>
            </table>
            <p>Pulmonary regurgitation can also cause an early diastolic murmur (the Graham Steell murmur) in severe pulmonary hypertension.</p>

            <h2>Continuous Murmur: Patent Ductus Arteriosus</h2>
            <p>A "machine-like" murmur that continues through S2, best heard at the left infraclavicular area. Associated with prematurity and congenital rubella. Indomethacin (an NSAID) closes it; prostaglandin E1 keeps it open when a baby depends on it for survival.</p>

            <h2>What Each Maneuver Does</h2>
            <p>Maneuvers change how much blood fills the heart (preload) or how hard it pushes against the arteries (afterload). The general rule: <strong>most murmurs get louder with more blood flow</strong>. Two famously go the other way: HOCM and mitral valve prolapse.</p>
            <table>
              <thead>
                <tr><th>Maneuver</th><th>What changes</th><th>Louder</th><th>Softer</th></tr>
              </thead>
              <tbody>
                <tr><td>Inspiration</td><td>More blood returns to the right heart</td><td>Right-sided murmurs (TR, PS, TS, PR)</td><td>Left-sided murmurs, slightly</td></tr>
                <tr><td>Handgrip</td><td>Afterload rises</td><td>MR, AR, VSD (more backward flow)</td><td>AS (less forward gradient) and HOCM</td></tr>
                <tr><td>Squatting or passive leg raise</td><td>Preload and afterload rise</td><td>Almost all, including AS</td><td>HOCM; the MVP click moves later</td></tr>
                <tr><td>Valsalva or standing up</td><td>Preload falls</td><td>HOCM; the MVP click moves earlier</td><td>Almost all others</td></tr>
              </tbody>
            </table>

            <h3>Why HOCM and MVP Are Backwards</h3>
            <p>In HOCM, a thickened septum obstructs the outflow tract and the mitral valve is pulled toward it during systole. A <strong>smaller</strong> ventricle (less preload) brings the walls closer together and worsens the obstruction, so the murmur gets <strong>louder</strong> with Valsalva or standing and <strong>softer</strong> with squatting and handgrip. In MVP, a smaller ventricle lets the valve prolapse earlier in systole, so the click moves earlier and the murmur lengthens with Valsalva or standing, and the click moves later with squatting.</p>
            <p>Try this in the Heart Lab: select HOCM, press Listen, then switch between "At rest," "Valsalva / stand" and "Squat / leg raise" and watch the sound trace change. Then do the same for aortic stenosis and see the opposite pattern.</p>

            <h2>Heart Sounds That Accompany Murmurs</h2>
            <ul>
              <li><strong>S1</strong> is mitral and tricuspid closure; <strong>S2</strong> is aortic then pulmonic closure.</li>
              <li><strong>Splitting of S2:</strong> physiologic splitting widens with inspiration. <strong>Wide split</strong> occurs in right bundle branch block and pulmonic stenosis. <strong>Fixed split</strong> (no change with breathing) is atrial septal defect. <strong>Paradoxical split</strong> (narrower on inspiration) occurs in left bundle branch block and aortic stenosis.</li>
              <li><strong>S3</strong> is rapid ventricular filling in early diastole: normal in children and young adults, but in older adults it indicates volume overload (heart failure, mitral regurgitation).</li>
              <li><strong>S4</strong> is atrial contraction into a stiff ventricle in late diastole: left ventricular hypertrophy, hypertrophic cardiomyopathy, aortic stenosis, and after a myocardial infarction.</li>
            </ul>

            <h2>Four Quick Vignettes</h2>
            <p><strong>1.</strong> A 72-year-old has exertional syncope and a crescendo-decrescendo systolic murmur at the right upper sternal border radiating to the neck, louder with squatting. <em>Aortic stenosis.</em></p>
            <p><strong>2.</strong> A 19-year-old athlete collapses during practice. A systolic murmur at the left lower sternal border gets louder when he stands abruptly. <em>Hypertrophic cardiomyopathy.</em></p>
            <p><strong>3.</strong> A man with new pulmonary edema 4 days after an inferior myocardial infarction has a new holosystolic apical murmur radiating to the axilla. <em>Mitral regurgitation from papillary muscle rupture.</em></p>
            <p><strong>4.</strong> A person who injects drugs has fever and a holosystolic murmur at the left lower sternal border that gets louder with inspiration. <em>Tricuspid regurgitation from endocarditis.</em></p>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/murmur">Heart Lab</a>, listen to each of the eleven murmurs, and then try "Name that murmur": it plays a mystery murmur and you pick what it is. Murmurs are the sound of the same physiology that you can draw in our <a href="/blog/pressure-volume-loops-usmle">pressure-volume loop guide</a> (try the aortic stenosis, mitral regurgitation and aortic regurgitation loops in the <a href="/pv-loops">simulator</a>). The Heart Lab also has a second mode for heart attacks: see our <a href="/blog/mi-territories-ecg-leads-usmle">MI territories and ECG leads guide</a>. Practice questions are free to start in the <a href="/qbank">USMLE Wise Qbank</a>.</p>
            <p><em>The heart sounds in the lab are synthesized for teaching. For exam preparation, not for diagnosis.</em></p>
            HTML,
    ],
    [
        'slug'     => 'mi-territories-ecg-leads-usmle',
        'title'    => 'STEMI ECG Leads by Territory: Anterior, Inferior, Lateral and Posterior MI (USMLE)',
        'excerpt'  => 'Anterior, septal, lateral, inferior, posterior and right ventricular infarcts: the leads with ST elevation, the reciprocal changes, the culprit artery and the complication each one is known for. Watch each infarct light up on a free interactive 3D heart with its 12-lead ECG.',
        'meta_title'       => 'STEMI ECG Leads: Inferior, Anterior, Lateral MI (USMLE)',
        'meta_description' => 'Which ECG leads show an anterior, lateral, inferior, posterior or RV MI, the culprit artery, reciprocal changes and complications for the USMLE. Free 3D heart.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-2-ck', '/wiki/exams/question-banks-compared'],
        'category' => 'usmle',
        'date'     => '2026-12-08',
        'read'     => 9,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/tool-mi-ecg.webp',
        'body'     => <<<'HTML'
            <p>The ECG lets you see which part of the heart is dying, and the part that is dying tells you which coronary artery is blocked. That link (leads to wall to artery) is one of the highest-yield chains in Step 1 and Step 2 CK, and it is easy once you stop memorizing lead lists and start picturing the heart.</p>
            <p>This guide gives you the lead groups, the infarct-by-infarct table, the reciprocal changes, and the complications each territory is known for. You can watch it all happen in the MI mode of our free interactive <a href="/murmur">Heart Lab</a>: pick an infarct, and the dying wall turns pale on a 3D heart, the blocked artery lights up red, and a 12-lead ECG redraws with the ST changes.</p>

            <h2>The Lead Groups: Picture the Wall</h2>
            <p>Each lead looks at the heart from one direction. Leads that face a wall show ST elevation when that wall is infarcting. Leads on the opposite side show a mirror image: <strong>reciprocal ST depression</strong>.</p>
            <table>
              <thead>
                <tr><th>Leads</th><th>Wall they face</th><th>Usual artery</th></tr>
              </thead>
              <tbody>
                <tr><td>V1, V2</td><td>Septum</td><td>LAD (septal branches)</td></tr>
                <tr><td>V3, V4</td><td>Anterior wall</td><td>LAD</td></tr>
                <tr><td>I, aVL, V5, V6</td><td>Lateral wall</td><td>Left circumflex (LCx), or a diagonal branch of the LAD</td></tr>
                <tr><td>II, III, aVF</td><td>Inferior wall</td><td>Right coronary artery (RCA), in most people</td></tr>
                <tr><td>V7 to V9 (back leads)</td><td>Posterior wall</td><td>Posterior descending artery (PDA) or LCx</td></tr>
                <tr><td>V4R (right-sided leads)</td><td>Right ventricle</td><td>Proximal RCA</td></tr>
              </tbody>
            </table>
            <p>A STEMI needs new ST elevation at the J point in at least two contiguous leads (about 1 mm, with higher thresholds in V2 and V3). The ECG evolves over hours to days: hyperacute T waves, then ST elevation, then Q waves, then T-wave inversion.</p>

            <h2>Coronary Anatomy in One Paragraph</h2>
            <p>The <strong>left main</strong> artery splits into the <strong>left anterior descending (LAD)</strong>, which supplies the anterior wall, the anterior two-thirds of the septum and often the apex, and the <strong>left circumflex (LCx)</strong>, which supplies the lateral wall. The <strong>right coronary artery (RCA)</strong> supplies the right ventricle, the SA node in about 60% of people and the AV node in about 80%, and gives off the <strong>posterior descending artery (PDA)</strong> in the 85% or so of hearts that are "right dominant." Dominance is defined by which artery gives rise to the PDA. In left-dominant hearts the LCx supplies the inferior wall instead.</p>

            <h2>Infarct by Infarct</h2>
            <table>
              <thead>
                <tr><th>Infarct</th><th>ST elevation</th><th>Reciprocal ST depression</th><th>Culprit artery</th></tr>
              </thead>
              <tbody>
                <tr><td>Anterior</td><td>V1 to V4</td><td>II, III, aVF</td><td>LAD</td></tr>
                <tr><td>Septal</td><td>V1, V2</td><td>Usually none</td><td>Proximal LAD (septal branches)</td></tr>
                <tr><td>Extensive anterior</td><td>V1 to V6, I, aVL</td><td>II, III, aVF</td><td>Proximal LAD or left main</td></tr>
                <tr><td>Lateral</td><td>I, aVL, V5, V6</td><td>II, III, aVF (III most)</td><td>LCx or a diagonal</td></tr>
                <tr><td>Inferior</td><td>II, III, aVF</td><td>I, aVL</td><td>RCA (80% to 90%), otherwise LCx</td></tr>
                <tr><td>Posterior</td><td>V7 to V9 only</td><td>ST depression in V1 to V3 with tall R waves</td><td>PDA or LCx</td></tr>
                <tr><td>Right ventricular</td><td>V4R, with II, III, aVF</td><td>Often I, aVL</td><td>Proximal RCA</td></tr>
              </tbody>
            </table>

            <h2>What Each Infarct Is Known For</h2>
            <h3>Anterior MI (LAD): The Widow-Maker</h3>
            <p>The LAD is the most commonly blocked coronary artery, and a proximal LAD or left main occlusion kills a large share of the left ventricle. Expect heart failure and cardiogenic shock. The septum is also supplied by the LAD, so a <strong>septal rupture</strong> (3 to 5 days) causes a new holosystolic murmur at the left lower sternal border from a ventricular septal defect. Weeks later, an <strong>LV aneurysm</strong> and an apical mural thrombus can form, with a risk of stroke.</p>

            <h3>Septal MI: The Wiring Lives Here</h3>
            <p>The bundle branches run in the septum, so a new right or left bundle branch block, Mobitz II or complete heart block in a patient with chest pain suggests a septal infarct.</p>

            <h3>Lateral MI (LCx): Easy to Miss</h3>
            <p>The circumflex territory is electrically quiet, and the ECG can look nearly normal. The clue is often <strong>ST elevation in aVL with ST depression in lead III</strong>. Lateral infarcts often extend to the posterior wall.</p>

            <h3>Inferior MI (RCA): Rhythm and Papillary Muscle Problems</h3>
            <p>The RCA feeds the SA node and the AV node, so inferior infarcts cause bradycardia and AV block. The posteromedial papillary muscle has a single blood supply, from the PDA, so it ruptures more readily than the anterolateral papillary muscle (which has a dual supply from the LAD and LCx). That produces sudden acute mitral regurgitation with pulmonary edema, usually 2 to 7 days after the infarct. Hear what that sounds like in the <a href="/murmur">Heart Lab's</a> mitral regurgitation murmur. In up to 40% of inferior infarcts the right ventricle is also involved, so check right-sided leads.</p>

            <h3>Posterior MI: The Mirror Image</h3>
            <p>No standard lead faces the posterior wall, so the front leads see it in mirror image: <strong>ST depression with tall R waves and upright T waves in V1 to V3</strong>. Turn the strip upside down and the depression becomes elevation, and the tall R wave becomes a Q wave. It is confirmed by ST elevation in the posterior leads V7 to V9, usually accompanies an inferior or lateral infarct, and is treated as a STEMI.</p>

            <h3>Right Ventricular MI: The Preload-Dependent Heart</h3>
            <p>A block high in the RCA, before the branches to the right ventricle. The classic triad is <strong>hypotension, distended neck veins and clear lungs</strong>, often with Kussmaul sign, on a background of inferior ST elevation. The right ventricle needs volume to fill the left ventricle, so treat with IV fluids and <strong>avoid nitrates</strong> (and diuretics and morphine), which drop preload and cause the blood pressure to crash. The classic stem: an inferior infarct whose blood pressure collapses after nitroglycerin.</p>

            <h2>The Timeline of Complications</h2>
            <table>
              <thead>
                <tr><th>When</th><th>Complication</th><th>Clue</th></tr>
              </thead>
              <tbody>
                <tr><td>First 24 hours</td><td>Ventricular arrhythmias, heart failure, cardiogenic shock</td><td>The most common cause of death early on is ventricular fibrillation</td></tr>
                <tr><td>1 to 3 days</td><td>Fibrinous pericarditis</td><td>Chest pain that changes with position, friction rub</td></tr>
                <tr><td>3 to 5 days</td><td>Ventricular septal rupture</td><td>New holosystolic murmur at the left lower sternal border (anterior MI)</td></tr>
                <tr><td>2 to 7 days</td><td>Papillary muscle rupture</td><td>New holosystolic apical murmur, pulmonary edema (inferior MI)</td></tr>
                <tr><td>5 to 14 days</td><td>Free wall rupture and tamponade</td><td>Sudden hypotension, muffled heart sounds, distended neck veins</td></tr>
                <tr><td>Weeks to months</td><td>LV aneurysm, mural thrombus, Dressler syndrome</td><td>Persistent ST elevation (aneurysm); fever and pleuritic pain (Dressler, an autoimmune pericarditis)</td></tr>
              </tbody>
            </table>
            <p>Management details are largely a Step 2 CK topic, but the principle is simple: a STEMI is a reperfusion emergency, usually with primary percutaneous coronary intervention.</p>

            <h2>A Fast Way to Answer These Questions</h2>
            <ol>
              <li>Name the <strong>leads</strong> with ST elevation.</li>
              <li>Name the <strong>wall</strong> they face (septal, anterior, lateral, inferior).</li>
              <li>Name the <strong>artery</strong> (LAD for anterior and septal, LCx for lateral, RCA for inferior).</li>
              <li>Predict the <strong>complication</strong> the stem is leading you toward (shock, block, a murmur, rupture).</li>
            </ol>

            <h2>Practice and Connect</h2>
            <p>Open the <a href="/murmur">Heart Lab</a>, switch to "Heart attacks (MI)", and click through each of the seven infarcts. Use the view buttons to turn the heart (front, left side, back, from below) and watch the ECG leads change. Each infarct also links to the murmur it can cause. Related reading: the murmurs you will hear after an infarct are explained in our <a href="/blog/heart-murmurs-usmle">guide to heart murmurs for the USMLE</a>, and the physiology of a failing ventricle is in the <a href="/blog/pressure-volume-loops-usmle">pressure-volume loop guide</a>. The <a href="/qbank">USMLE Wise Qbank</a> is free to start when you want question practice.</p>
            <p><em>The 3D heart is a public-domain model. Infarct territories and artery paths are drawn on it approximately, and coronary anatomy varies between people. For exam preparation, not for diagnosis.</em></p>
            HTML,
    ],
    [
        'slug'     => 'where-to-put-your-research-on-eras',
        'title'    => 'Where to Put Your Research on ERAS: A Guide to the MyERAS Scholarly Work Section',
        'excerpt'  => 'MyERAS gives you exactly five categories for scholarly work and no way to create your own. Here is the table to find your exact situation, plus the rules for statuses, authors, and the mistakes that get flagged in review.',
        'meta_title'       => 'Where to Put Research on ERAS: Scholarly Work Guide',
        'meta_description' => 'Which MyERAS Scholarly Work entry type and status fits your poster, talk, paper or draft? Use the lookup table, then avoid the mistakes that get flagged.',
        'wiki_links'       => ['/wiki/application/myeras-walkthrough', '/wiki/application/eras-experiences-section', '/wiki/application/research-on-your-application'],
        'category' => 'research',
        'date'     => '2026-09-16',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/surface-XHSYzoIC_SM-unsplash.webp',
        'body'     => <<<'HTML'
            <p>The Scholarly Work section of MyERAS looks simple until you try to fill it in. There are exactly five entry types, no custom category, no field for a link or a DOI, and it is a required section you cannot leave blank. Most applicants find out the hard way, mid-application, that the paper they are proud of does not fit neatly into any of the five boxes.</p>
            <p>This guide fixes that. Part 1 is a single table: find the row that matches your situation and you have your answer. Everything after it explains why the form works the way it does, so you can handle the situations the table does not cover.</p>

            <h2>Find Your Situation, Get Your Answer</h2>
            <p>Find the row that describes your research. That row tells you everything you need.</p>
            <table>
              <thead>
                <tr><th>My research is...</th><th>Entry type to pick</th><th>Status to pick</th></tr>
              </thead>
              <tbody>
                <tr><td>Accepted at a conference as a POSTER (link or not, does not matter)</td><td>Poster Presentation</td><td>There is no status field. Skip it.</td></tr>
                <tr><td>Accepted at a conference as a TALK (link or not, does not matter)</td><td>Oral Presentation</td><td>There is no status field. Skip it.</td></tr>
                <tr><td>A full paper I sent to a journal, still waiting to hear back</td><td>Journal Article (peer-reviewed)</td><td>Submitted</td></tr>
                <tr><td>A full paper the journal said YES to, not out yet</td><td>Journal Article (peer-reviewed)</td><td>Accepted, or In-press if it is already in production</td></tr>
                <tr><td>A full paper that is out, online or in print</td><td>Journal Article (peer-reviewed)</td><td>Published</td></tr>
                <tr><td>An abstract I sent to a JOURNAL (not a conference)</td><td>Journal Abstract (peer-reviewed)</td><td>Submitted, Accepted, In-press, or Published</td></tr>
                <tr><td>A book chapter, any stage</td><td>Book Chapter (peer-reviewed)</td><td>Submitted, Accepted, In-press, or Published</td></tr>
                <tr><td>Still being written. Not sent anywhere yet.</td><td>Do not enter in Scholarly Work. Put it in the Experience section instead.</td><td>Not applicable</td></tr>
                <tr><td>The journal asked for revisions, has not said yes yet</td><td>Journal Article (peer-reviewed)</td><td>Submitted. Do not pick Accepted.</td></tr>
                <tr><td>A Journal Club, M&amp;M, or Noon Conference talk at my own hospital</td><td>Do not enter in Scholarly Work. MyERAS excludes these.</td><td>Not applicable</td></tr>
              </tbody>
            </table>

            <h2>How the Section Works</h2>
            <h3>The Five Entry Types, and Nothing Else</h3>
            <p>When you click Add Entry, MyERAS shows you exactly five choices. There are no other options and you cannot create your own category:</p>
            <ul>
              <li>Journal Article (peer-reviewed)</li>
              <li>Book Chapter (peer-reviewed)</li>
              <li>Journal Abstract (peer-reviewed)</li>
              <li>Oral Presentation</li>
              <li>Poster Presentation</li>
            </ul>
            <p>If you truly have no scholarly work, you must click None. You cannot leave the section blank, because it is a required section.</p>

            <h3>The Single Most Important Rule</h3>
            <p>Only three of the five entry types have a Publication Status dropdown. The two presentation types do not have one at all.</p>
            <table>
              <thead>
                <tr><th>Entry type</th><th>Status dropdown?</th><th>What the form asks for</th></tr>
              </thead>
              <tbody>
                <tr><td>Journal Article</td><td>Yes</td><td>Article Title, Publication Name, Authors, First author Yes/No, Publication Status</td></tr>
                <tr><td>Book Chapter</td><td>Yes</td><td>Title, Publication Name, Authors, First author Yes/No, Publication Status</td></tr>
                <tr><td>Journal Abstract</td><td>Yes</td><td>Article Title, Publication Name, Authors, First author Yes/No, Publication Status</td></tr>
                <tr><td>Oral Presentation</td><td>No</td><td>Presentation Title, Authors, First author Yes/No, Events Presented</td></tr>
                <tr><td>Poster Presentation</td><td>No</td><td>Presentation Title, Authors, First author Yes/No, Events Presented</td></tr>
              </tbody>
            </table>
            <p>A conference poster is proven by the event where you presented it. A journal paper is proven by its stage in the publishing process. That is why one has a status field and the other does not.</p>

            <h3>There Is No Place to Put a Link</h3>
            <p>None of the five forms has a field for a URL, a DOI, or a PMID. If you are waiting on a link before you enter something, stop waiting: there is nowhere to put it.</p>

            <h3>Two Features People Miss</h3>
            <ul>
              <li><strong>Grouping:</strong> once an entry is saved, you can group related work together. One project that produced a poster and then a paper can be shown as connected instead of looking like two unrelated items.</li>
              <li><strong>Most meaningful:</strong> you can star up to three entries as your most meaningful work. Use all three, and choose the ones you can talk about confidently in an interview, not simply the highest impact factor.</li>
            </ul>

            <h2>Your Four Situations, Step by Step</h2>

            <h3>Situation 1: Accepted at a Conference, No Link Yet</h3>
            <p><strong>Pick:</strong> Poster Presentation, or Oral Presentation if you gave a talk.</p>
            <p><strong>Status:</strong> This form has no status field. Do not go looking for one.</p>
            <p><strong>Fill in:</strong> Presentation Title, Authors, whether you are first author, and the Events Presented details for the conference.</p>
            <p><strong>About the missing link:</strong> It does not matter. There is no link field. Your entry is complete without anything from the conference organizers, so do this now rather than wait for the conference website to update.</p>
            <p><strong>Warning:</strong> MyERAS states that Oral Presentations must be talks where a submission and selection process happened. Presentations required for coursework do not count, local rotation presentations do not count, and MyERAS names Journal Club, Morbidity and Mortality, and Noon Conference as examples that must be left out. Putting these in is a red flag, not a bonus.</p>
            <p><strong>If the same poster went to two or three meetings:</strong> make one entry and add each event to it. Do not create a separate entry per meeting; that looks like padding.</p>

            <h3>Situation 2: Not Accepted Anywhere, Not Even Submitted</h3>
            <p><strong>Pick:</strong> Nothing. Do not create a Scholarly Work entry.</p>
            <p><strong>Why not:</strong> MyERAS defines an eligible journal article as one that has been submitted to, accepted by, is in-press with, or has been published by a peer-reviewed publication. Work that is still being written is none of those four, so there is no honest status you could select.</p>
            <p><strong>Where it goes instead:</strong> the Experience section, as a Research experience. Describe the project, your role, and what you did, and note that the manuscript is in preparation in the description.</p>
            <p>This is not a downgrade and you are not losing credit. A clearly written research Experience entry is verifiable and carries genuine weight. A fake Scholarly Work entry is a liability.</p>

            <h3>Situation 3: Submitted, Waiting to Hear Back</h3>
            <p><strong>Pick:</strong> Journal Article (peer-reviewed), or Journal Abstract (peer-reviewed) if what you submitted was an abstract to a journal rather than a full paper.</p>
            <p><strong>Status:</strong> Submitted.</p>
            <p><strong>Publication Name:</strong> the journal you actually sent it to.</p>
            <p><strong>The test for whether you can claim this:</strong> you can log into the journal's submission portal right now, see your manuscript listed as under review or with editor, and you have a manuscript ID. If you cannot, it is not submitted. A draft emailed to your mentor is not submitted, and a paper your PI said they would send is not submitted.</p>

            <h3>Situation 4: Everything Else</h3>
            <p>The Publication Status dropdown covers four stages. Here is exactly when each one applies:</p>
            <table>
              <thead>
                <tr><th>Status</th><th>Pick it when</th><th>Proof you should have</th></tr>
              </thead>
              <tbody>
                <tr><td>Submitted</td><td>Uploaded to the journal and under review. No decision yet.</td><td>Manuscript ID and portal screenshot</td></tr>
                <tr><td>Accepted</td><td>The journal formally said yes. Not typeset or released yet.</td><td>Acceptance email</td></tr>
                <tr><td>In-press</td><td>Accepted and in the production pipeline, often with an ahead-of-print version up.</td><td>Proof pages or production email</td></tr>
                <tr><td>Published</td><td>Out. This includes online ahead of print with a permanent DOI.</td><td>The live article</td></tr>
              </tbody>
            </table>
            <p><strong>Revisions requested, major or minor:</strong> there is no dropdown option for this, and it is not the same as Accepted. Keep it as Submitted until you hold a clean acceptance email. Do not round up.</p>
            <p><strong>Book chapters:</strong> same dropdown, same four statuses, same rules as journal articles.</p>
            <p><strong>Case reports:</strong> not a separate entry type. A published case report is a Journal Article (peer-reviewed).</p>

            <h2>Filling In the Fields Correctly</h2>
            <h3>Authors</h3>
            <p>MyERAS wants a specific format and will not fix it for you.</p>
            <ul>
              <li>List authors in the exact order they appear on the publication.</li>
              <li>Format each name as last name followed by initials, no periods: Cameron Blake Smith becomes Smith CB.</li>
              <li>Separate names with commas, for example: Smith AB, Cline J, Garcia MM, Yourname YY.</li>
              <li>Highlight your own name only, then bold it. Do not bold anyone else.</li>
            </ul>
            <h3>The First-Author Question</h3>
            <p>Every entry makes you answer Yes or No. Answer truthfully. Being second or fifth author is normal and expected. Claiming first author when you are not is a fast way to get caught, because the author list you typed sits directly above your answer.</p>
            <h3>Character Limits</h3>
            <p>Article Title and Publication Name each allow 255 characters. Long titles fit, so do not abbreviate a real title to save space.</p>

            <h2>Mistakes That Get Applicants in Trouble</h2>
            <table>
              <thead>
                <tr><th>Do not do this</th><th>Do this instead</th></tr>
              </thead>
              <tbody>
                <tr><td>Listing a manuscript that is in preparation</td><td>Put it in the Experience section</td></tr>
                <tr><td>Picking Accepted when the journal only asked for revisions</td><td>Pick Submitted</td></tr>
                <tr><td>Waiting for a conference link before entering a poster</td><td>Enter it now; there is no link field</td></tr>
                <tr><td>Entering the same poster three times for three meetings</td><td>One entry, add all three events to it</td></tr>
                <tr><td>Listing Journal Club or M&amp;M as an Oral Presentation</td><td>Leave it out entirely</td></tr>
                <tr><td>Bolding every author or no author</td><td>Bold only your own name</td></tr>
                <tr><td>Saying first author when you are not</td><td>Answer honestly; it is visible either way</td></tr>
                <tr><td>Adding a fake year, volume, or DOI to a submitted paper</td><td>Leave it as Submitted with the journal name only</td></tr>
                <tr><td>Leaving the section blank because you have nothing</td><td>Click None; it is a required section</td></tr>
              </tbody>
            </table>

            <h2>Final Check Before You Certify</h2>
            <p>Go through this list once. Every item should be a yes:</p>
            <ul>
              <li>Every entry uses one of the five official types.</li>
              <li>Every journal article, abstract, and book chapter has a status I can prove with an email or a portal login.</li>
              <li>No entry is in preparation; anything unsubmitted lives in the Experience section.</li>
              <li>No poster or oral presentation is duplicated across multiple events.</li>
              <li>No coursework or local rotation talks are listed as Oral Presentations.</li>
              <li>Author lists are in publication order, correctly formatted, with only my name bolded.</li>
              <li>Every first-author question is answered truthfully.</li>
              <li>Related work is grouped, and my three most meaningful items are starred.</li>
              <li>I have a folder with acceptance emails, submission confirmations, and conference acceptance emails saved.</li>
            </ul>
            <p><strong>Why that last one matters:</strong> publication-status misrepresentation is a documented problem in the Match, and programs do check. Every status you select should be one you could defend with a document in under a minute. If you cannot, change the status.</p>

            <h2>Getting This Right</h2>
            <p>Filling out the section correctly assumes you already have something to put in it. The harder problem for most applicants is upstream of MyERAS entirely: finding a feasible project, getting it written, and getting it in front of a journal or conference before applications open.</p>
            <p>That is what USMLE Wise's research programs are built for, whether you need to <a href="/research-coauthor">join an active project as a co-author or lead author</a>, want <a href="/research-original">full mentor guidance through a case report or original study</a>, or are building a whole publication pathway with <a href="/research-catalyst">Research Catalyst</a>.</p>
            <p><strong>Not sure which of your projects belongs where on ERAS, or whether you have enough to apply with?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call</a> and we will go through your Scholarly Work section line by line before you certify it.</p>
            HTML,
    ],
    [
        'slug'     => 'residency-program-signaling-gold-silver-signals',
        'title'    => 'Residency Program Signaling: How to Use Your Gold and Silver Signals',
        'excerpt'  => 'Program signaling is the highest-leverage decision in your residency application, and you only get a handful. Here is how gold and silver signals actually work, how many each specialty gives you, and where to spend them.',
        'meta_title'       => 'Residency Program Signaling: Gold and Silver Signals',
        'meta_description' => 'How residency program signals work, how many each specialty gives you, and how IMGs can spend gold and silver signals, plus geographic preferences.',
        'wiki_links'       => ['/wiki/application/program-signaling-explained', '/wiki/application/building-a-program-list', '/wiki/application/identifying-img-friendly-programs'],
        'category' => 'match',
        'date'     => '2026-08-28',
        'updated'  => '2026-11-21',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/doctors-day-cute-young-handsome-man-lab-coat-glasses-writing-notebook.webp',
        'body'     => <<<'HTML'
            <p>Every part of your residency application can be improved with more work. You can retake a course, add a research abstract, rewrite a personal statement, book another rotation.</p>
            <p>Signals are different. You get a fixed number, you spend them once, and there is no revision window. For an Internal Medicine applicant, that means 3 gold signals for the entire cycle: three programs you get to tell, in a way the program actually sees, "you are one of my top choices."</p>
            <p>That makes signaling the highest-leverage decision in the whole application. Programs receive thousands of files and filter aggressively before a human reads a word of yours. A signal is one of the few levers that changes whether your application gets opened at all, and it is the only one you cannot revise later.</p>
            <p>The stakes rise sharply for International Medical Graduates (IMGs), who face additional filters before signaling even enters the picture. We cover that case in detail below, but the strategy that follows applies to every applicant.</p>

            <h2>What Program Signaling Actually Is</h2>
            <p>Program signaling lets you tell a limited number of programs that you are genuinely interested in them. Programs see your signal when they review your application, and most use it as an early sorting mechanism: signaled applications get looked at first, and often get looked at by a person rather than a filter.</p>
            <p>Signaling exists because application inflation broke the old system. Applicants apply to 100+ programs to protect themselves, programs receive far more applications than they can meaningfully read, and nobody can tell real interest from a mass application. Signals restore a small amount of that information.</p>
            <p>Two things follow from that, and they drive every strategy decision below:</p>
            <ul>
              <li><strong>A signal is a scarcity token.</strong> Its value comes entirely from the fact that you only have a few. Programs know exactly how many you were given.</li>
              <li><strong>A signal buys attention, not admission.</strong> It gets your file read. It does not rewrite your Step scores, your year of graduation, or your visa requirement.</li>
            </ul>

            <h2>Gold vs. Silver: The Two-Tier System</h2>
            <p>Several specialties now use two tiers instead of one undifferentiated signal:</p>
            <ul>
              <li><strong>Gold signal:</strong> this program is among my very top choices.</li>
              <li><strong>Silver signal:</strong> I am seriously and specifically interested in this program.</li>
            </ul>
            <p>Silver signals are not consolation prizes. In the published data, both tiers raise the odds of an interview invitation compared with an unsignaled application. Gold simply raises them more. A silver signal at a program that fits your profile is worth far more than a gold signal at a program that was never going to interview an IMG with your file.</p>

            <h2>How Many Signals Do You Get?</h2>
            <p>Allotments are set by each specialty's leadership, and they change between cycles. As a rough picture of the range in the 2027 season:</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>Signals</th></tr>
              </thead>
              <tbody>
                <tr><td>Internal Medicine</td><td>3 gold, 12 silver</td></tr>
                <tr><td>Anesthesiology</td><td>5 gold, 10 silver</td></tr>
                <tr><td>Diagnostic Radiology</td><td>6 gold, 9 silver</td></tr>
                <tr><td>Dermatology</td><td>3 gold, 25 silver</td></tr>
                <tr><td>Family Medicine</td><td>5</td></tr>
                <tr><td>Pediatrics</td><td>5</td></tr>
                <tr><td>Neurology</td><td>8</td></tr>
                <tr><td>Psychiatry</td><td>10</td></tr>
                <tr><td>General Surgery</td><td>15</td></tr>
                <tr><td>Physical Medicine &amp; Rehabilitation</td><td>20</td></tr>
                <tr><td>Otolaryngology / Neurological Surgery</td><td>25</td></tr>
                <tr><td>Orthopedic Surgery / Urology</td><td>30</td></tr>
              </tbody>
            </table>
            <p><strong>Do not plan off this table.</strong> Treat it as a sense of scale only, and confirm your own specialty's current allotment inside your application portal before you finalize anything. Specialty leadership can and does revise these numbers between seasons.</p>
            <p>One structural change worth knowing: Emergency Medicine and Obstetrics &amp; Gynecology applicants no longer apply through MyERAS at all. Both specialties moved to ResidencyCAS, which runs its own signaling (OB-GYN, for example, uses 3 gold and 15 silver). If you are applying to either, your signaling rules live on that platform, not the AAMC's.</p>

            <h2>The IMG Reality Check Before You Allocate Anything</h2>
            <p>Here is the uncomfortable part. In the 2026 Match, foreign-born IMGs requiring visa sponsorship matched at 54.4%, a five-year low, while foreign-born IMGs not requiring sponsorship matched at 67.9%, a five-year high. That is a gap of more than 13 points driven almost entirely by a filter that runs before anyone reads your application.</p>
            <p>No signal survives a hard filter. If a program does not sponsor your visa type, does not take graduates more than a set number of years out, or has a Step 2 CK cutoff above your score, a gold signal is simply deleted along with the rest of your file.</p>
            <p>So the first job in signal strategy is not choosing favorites. It is eliminating programs that were never reachable. Before a program can earn a signal, check four things:</p>
            <ol>
              <li><strong>Visa:</strong> does this program currently sponsor the visa you will need (J-1, H-1B, or neither)?</li>
              <li><strong>IMG track record:</strong> does its current resident roster actually include IMGs, and how many?</li>
              <li><strong>Year of graduation:</strong> does it publish a YOG limit, and are you inside it?</li>
              <li><strong>Score floor:</strong> is your Step 2 CK above the stated or observed cutoff?</li>
            </ol>
            <p>A program that fails any of these is not a reach. It is a wasted signal.</p>

            <h2>Where Your Signals Should Actually Go</h2>

            <h3>Home and away programs: signal them, but think about the tier</h3>
            <p>AAMC's guidance is to signal the programs you are most interested in, including your home program and programs where you did an away rotation. AAMC says it gave all participating specialties guidance about home and away rotations, and individual specialties can add their own advice, so check your specialty's instructions for the current cycle before you decide.</p>
            <p>Our opinion, not an AAMC rule: a program that has already worked with you knows more about you than any signal can say, so a gold signal there often adds less than the same gold signal at a program with no other reason to notice you. If your specialty uses tiers, a silver signal is often the better fit for a rotation site you want to reinforce. Save gold for programs that have no other connection to you.</p>

            <h3>Do not signal the programs you would match at anyway</h3>
            <p>The same logic applies at the other end. If your profile is comfortably above a program's typical resident, and it interviews plenty of IMGs like you every year, your signal is buying attention you were already going to get.</p>

            <h3>Signal the middle</h3>
            <p>The highest return is in the band where you are genuinely competitive but not obviously so: programs where you clear every hard filter, your profile is in a realistic range, and the only question is whether anyone opens your file. That is exactly the situation a signal was designed to fix.</p>
            <p>A workable distribution for most applicants:</p>
            <ul>
              <li><strong>Gold:</strong> realistic-reach programs you would genuinely rank at the top, with no existing relationship to the program.</li>
              <li><strong>Silver:</strong> strong-fit programs in your competitive band, plus away-rotation sites you want to reinforce.</li>
              <li><strong>No signal:</strong> hard-filter failures, and programs where your profile already stands out.</li>
            </ul>

            <h3>Be honest about geography</h3>
            <p>Geographic preferences and signals are separate tools (more on that below), but programs can see both when they review your file. In our opinion, programs in regions with few IMG-friendly options, and programs outside major coastal metros, may weigh a signal more heavily because they receive fewer credible expressions of interest. AAMC says programs use signals in different ways, so treat this as a tendency, not a rule. If you have real ties to a region (family, prior training, language), a signal there does more work than the same signal spent on a saturated market.</p>

            <h2>Which Specialties Offer Signals?</h2>
            <p>Signals are not available in every specialty. For the 2027 season, AAMC lists program signals for most of the specialties that apply through ERAS, including Internal Medicine, Family Medicine, Pediatrics, Psychiatry, Neurology, General Surgery, Anesthesiology, Diagnostic Radiology, Dermatology, Pathology, Physical Medicine &amp; Rehabilitation, Otolaryngology, Neurological Surgery, Orthopedic Surgery, Urology, integrated Plastic Surgery and Transitional Year programs. Many combined programs and July and December fellowships are on the list too.</p>
            <p>Three details matter more than the list itself:</p>
            <ul>
              <li><strong>Tiers differ by specialty.</strong> AAMC lists gold and silver tiers for Internal Medicine, Anesthesiology, Dermatology, Diagnostic Radiology, Child Neurology and integrated Vascular Surgery. Most other specialties use a single type of signal.</li>
              <li><strong>Program participation is optional.</strong> A specialty offering signals does not mean every program in it accepts them. Only participating programs can receive your signal.</li>
              <li><strong>Some specialties run their own systems.</strong> Emergency Medicine and OB-GYN moved to ResidencyCAS (see above). If your specialty is not in AAMC's table, check how its own application service handles signaling.</li>
            </ul>
            <p>The list and the counts change between cycles, so check the current cycle's instructions on AAMC's program signaling page before you plan.</p>

            <h3>Signal Statements: The Program Signal Explanation</h3>
            <p>A few specialties ask for a short written reason with each signal. AAMC's overview names four: Anesthesiology, integrated Plastic Surgery, Physical Medicine &amp; Rehabilitation and Radiation Oncology. In those specialties the explanation is limited to 300 characters, and AAMC states that if you do not provide one, your signal will not be saved.</p>
            <p>AAMC says the explanation should say why you are assigning the signal to that program, and it should not share ranking preferences or ranking intentions. Treat it as one concrete reason (a rotation, a mentor, a research interest, a family or regional tie), not a promise to rank the program first. Check the current cycle's instructions to see whether your specialty has this field, because the list can change.</p>

            <h2>Geographic Preferences and Signals: Two Different Tools</h2>
            <p>Geographic preferences are not the same thing as signals, and the two are easy to confuse. A signal goes to a specific program and you only get a few. A geographic preference is a statement about where in the country you want to train, and it is not tied to any one program.</p>
            <p>Under AAMC's 2027 MyERAS guidance:</p>
            <ul>
              <li>You can select up to three of the nine U.S. Census divisions (New England, Middle Atlantic, East North Central, West North Central, South Atlantic, East South Central, West South Central, Mountain and Pacific), or choose "I do not have a division preference."</li>
              <li>Only the programs you apply to in a division you selected see your answer. Programs outside your selected divisions do not see any information about your geographic preferences. If you choose "no division preference," every program you apply to sees that answer, and if you skip the question, no program receives anything.</li>
              <li>You can also describe your preferences in a free-text box, and answer a similar question about setting (urban, suburban or rural).</li>
              <li>For 2027, Otolaryngology, Orthopedic Surgery and integrated Plastic Surgery do not receive geographic or setting answers.</li>
              <li>AAMC tells programs to treat these answers as one piece of information, not as a screening tool on their own, but it acknowledges that some programs may use them during screening.</li>
            </ul>
            <p>These details can change from one cycle to the next, so check the current cycle's instructions in the AAMC applicant guide before you answer.</p>

            <h3>How to Use Geography and Signals Together</h3>
            <p>What follows is our opinion, not an AAMC rule.</p>
            <ul>
              <li><strong>Remember who sees what.</strong> A program outside the divisions you picked sees nothing about your geographic preferences. If you want that program to know you are interested, the signal and a real tie in your application have to carry that message.</li>
              <li><strong>Geography does not run out; signals do.</strong> Choose your divisions honestly, then spend signals on specific programs where you clear the hard filters.</li>
              <li><strong>Narrowing has a cost.</strong> Picking one division means programs elsewhere hear nothing from you on geography. Only narrow if the tie is real.</li>
              <li><strong>Back it with a concrete tie.</strong> Family, prior training, a rotation or language are easier for a program to believe than general enthusiasm.</li>
            </ul>
            <p>If you use the free-text box, keep it to one or two sentences: name the tie, name the region and say what it means for your plans. An illustrative example written by the USMLE Wise team (do not copy it): "My family lives in the Middle Atlantic division and I completed a clinical rotation there, so I am especially interested in training in this region." Only write what is true for you.</p>

            <h2>Five Ways Applicants Waste Signals</h2>
            <ul>
              <li><strong>Signaling by prestige.</strong> Picking programs off a ranking list rather than off your own competitiveness data.</li>
              <li><strong>Spending gold on programs that already know you.</strong> A gold signal at a home or away program may add little; consider silver there, and check your specialty's guidance.</li>
              <li><strong>Signaling all in one city.</strong> Concentrating every signal in a single saturated market where IMG spots are scarce.</li>
              <li><strong>Signaling before checking visa status.</strong> The single most common way an IMG throws away a gold signal.</li>
              <li><strong>Waiting until the deadline.</strong> Signal allocation is a research task, not a form field. Applicants who start it the week applications are due make list-shaped decisions instead of profile-shaped ones.</li>
            </ul>

            <h2>What Signaling Cannot Do</h2>
            <p>Signals raise the probability of an interview invitation in every participating specialty, but they never guarantee one. They do not substitute for a competitive application, and they cannot compensate for a structural barrier. What they remove is one specific failure mode: a program looking at a strong application, reading it as one of a thousand low-intent submissions, and moving on.</p>
            <p>That is a narrow benefit. It is also, for most IMG applicants, the difference between a quiet October and a full interview calendar.</p>

            <h2>Getting This Right</h2>
            <p>Signal allocation requires something genuinely hard to do alone: an honest, outside read of your own competitiveness, measured against real program-level match data rather than a guess. Most applicants either aim too high across the board or too low across the board, and neither error is visible until interview season has already gone quiet.</p>
            <p>USMLE Wise's <a href="/match-signaling">Program Signaling Strategy</a> is built for exactly this decision: a competitiveness assessment against real program-match data, personalized program selection with geographic planning, a 1:1 call with a senior advisor, and self-serve access to our <a href="/match-maker">Match Maker tool</a>, a searchable database of IMG-friendly programs with match history plus a signal allocation calculator.</p>
            <p>If you want to build the rest of the application around it, see our full <a href="/match">residency match mentorship</a>, or read our guides to the <a href="/blog/nrmp-match-process-explained">NRMP Match process</a> and the <a href="/blog/img-residency-personal-statement-guide">IMG personal statement</a>.</p>
            <p><strong>Not sure where your signals should go?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call</a> and we'll map your specialty, your competitiveness, and your allocation before the deadline forces the decision for you.</p>
            HTML,
    ],
    [
        'slug'     => 'img-residency-personal-statement-guide',
        'title'    => "The IMG's Residency Personal Statement: What Actually Works",
        'excerpt'  => 'The ultimate guide for IMGs: how to write a compelling personal statement for the US residency match, including brainstorming prompts and a proven paragraph-by-paragraph structure.',
        'meta_title'       => 'IMG Residency Personal Statement: What Actually Works',
        'meta_description' => 'How IMGs can write a residency personal statement that works, with brainstorming prompts and a paragraph-by-paragraph structure for the US residency match.',
        'wiki_links'       => ['/wiki/application/personal-statement-guide', '/wiki/application/myeras-walkthrough', '/wiki/application/eras-timeline'],
        'category' => 'match',
        'date'     => '2026-07-27',
        'read'     => 6,
        'author'   => 'Dr. Manik Madaan',
        'featured' => false,
        'image'    => '/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp',
        'body'     => <<<'HTML'
            <h2>Let's Be Honest</h2>
            <p>Your personal statement probably isn't going to change the world.</p>
            <p>And that's fine. It doesn't need to.</p>
            <p>What it needs to do is simple: make a program director <em>want</em> to meet you.</p>
            <p>For International Medical Graduates (IMGs), the stakes feel higher. You're competing against US graduates who don't need visas. You're explaining a medical education from a system most program directors don't fully understand. And you're doing it all in 700 words or less.</p>
            <p>Here's how to make those words count.</p>

            <h2>What Your Personal Statement Is Actually For</h2>
            <p>Your personal statement should not be a summary of your CV. It is your chance to <strong>connect emotionally</strong>, <strong>reveal your values</strong>, and <strong>demonstrate your fit</strong> for a specialty.</p>
            <p>The five main purposes are:</p>
            <ul>
              <li><strong>Reveal who you are as a person</strong> beyond your scores and grades</li>
              <li><strong>Explain why you're pursuing your specific specialty</strong></li>
              <li><strong>Show you understand what that specialty precisely entails and demands</strong></li>
              <li><strong>Highlight your strengths and qualifications</strong> as they relate to that specialty</li>
              <li><strong>Convey your future goals</strong> and what you bring to a residency program</li>
            </ul>

            <h2>Why Most IMG Personal Statements Fail</h2>

            <h3>Mistake #1: The Cliché Opening</h3>
            <p>These openings are overused, lack uniqueness, and don't add value:</p>
            <ul>
              <li>"Since childhood, I wanted to be a doctor..."</li>
              <li>"My grandmother's illness made me want to be a physician..."</li>
              <li>"Doctors are heroes and I wanted to be one..."</li>
            </ul>
            <p><strong>What to use instead:</strong></p>
            <ul>
              <li>A patient interaction that shifted your worldview</li>
              <li>A specific failure that sparked your growth</li>
              <li>A cultural story that shaped your values</li>
            </ul>

            <h3>Mistake #2: The CV Recap</h3>
            <p>Your ERAS application already lists your research, your rotations, your volunteer work. Repeating those things in prose form just wastes space.</p>
            <p>Program directors want to know: <strong>What did those experiences mean to you?</strong> What did you learn? How did they change how you think?</p>

            <h3>Mistake #3: Ignoring the Elephant in the Room</h3>
            <p>If you have a failed Step attempt, a gap in your training, or a visa issue that needs explaining, address it. Briefly. Directly. And then move on.</p>
            <p>Silence reads as shame. A straightforward explanation reads as maturity.</p>

            <h2>The Structure That Actually Works</h2>
            <p>This framework has helped IMGs match into everything from Internal Medicine to Neurosurgery. It's simple, repeatable, and gives you room to be yourself.</p>

            <h3>Paragraph 1: The Hook</h3>
            <p>Use one of the anchors above (a patient interaction, a specific failure, or a cultural story), but treat it as a scene, not a summary. Drop the reader into a single specific moment: what did you see, hear, or feel? One vivid scene does more work than three vague sentences about your journey.</p>

            <h3>Paragraphs 2 to 3: Your Journey and Identity</h3>
            <p>Tell the reader:</p>
            <ul>
              <li><strong>What's your story?</strong></li>
              <li><strong>What do you value?</strong></li>
              <li><strong>Who are you outside of medicine?</strong></li>
            </ul>
            <p>Don't just list experiences. <strong>Connect them to your character.</strong></p>
            <ul>
              <li><strong>Where did you start?</strong> What aspects of your upbringing (immigration, family dynamics, geography) shaped who you are today?</li>
              <li><strong>What lights you up?</strong> What topics, populations, or challenges do you care about most?</li>
              <li><strong>What can you do?</strong> What skills or qualities will you contribute to your residency program and future patients?</li>
              <li><strong>Where are you going?</strong> What do you hope to accomplish in the next 5 to 10 years of your career?</li>
            </ul>

            <h3>Paragraph 4: Strengths, Skills &amp; Why You</h3>
            <p>This is where you distinguish between:</p>
            <ul>
              <li><strong>Strengths</strong> = Core personal qualities (compassion, grit, curiosity)</li>
              <li><strong>Skills</strong> = Clinical or soft competencies (communication, procedural dexterity, leadership)</li>
            </ul>

            <h3>Find Your Signature Strengths</h3>
            <p>The VIA Institute on Character identifies 24 character strengths. Here are the ones most relevant to residency:</p>
            <table>
              <thead>
                <tr><th>Strength</th><th>What It Looks Like in Medicine</th></tr>
              </thead>
              <tbody>
                <tr><td>Curiosity</td><td>You ask questions, read widely, and never stop learning</td></tr>
                <tr><td>Judgment</td><td>You think critically and don't jump to conclusions</td></tr>
                <tr><td>Perseverance</td><td>You stick with difficult cases and don't give up on patients</td></tr>
                <tr><td>Teamwork</td><td>You collaborate well and put the team's goals first</td></tr>
                <tr><td>Leadership</td><td>You step up when needed and inspire others</td></tr>
              </tbody>
            </table>

            <h2>Brainstorming Before You Write</h2>
            <p>Here are 6 prompts to help you unlock your story:</p>
            <ul>
              <li><strong>Wins:</strong> Awards, leadership, personal achievements</li>
              <li><strong>Losses:</strong> Rejections, failures, and the lessons they left</li>
              <li><strong>The Spark:</strong> The moment medicine clicked</li>
              <li><strong>The Work:</strong> Volunteering, research, teaching, travel</li>
              <li><strong>The Struggles:</strong> Immigration, money, culture, expectations</li>
              <li><strong>The Match:</strong> Why you and this specialty belong together</li>
            </ul>

            <h2>A Final Thought</h2>
            <p>Program directors are looking for someone they want to work with for three to seven years. They're not looking for perfection. They're looking for honesty, self-awareness, and a genuine commitment to patient care.</p>
            <p>Your scores got you through the filter. Your statement is where you show them the person behind those numbers.</p>
            <p><strong>You don't need to be extraordinary. You need to be honest, reflective, and deeply you.</strong></p>
            <p><strong>Ready to write a personal statement that actually gets you noticed?</strong> USMLE Wise's <a href="/match-ps3x">Personal Statement editing program</a> pairs you with physician editors who help you find and sharpen your story. Or <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">book a free guidance call</a> and we'll set you up for success.</p>
            HTML,
    ],
    [
        'slug'     => 'what-to-do-after-j1-visa',
        'title'    => 'What to Do After Getting Your J-1 Visa for USMLE Residency: A Complete IMG Guide',
        'excerpt'  => 'Got your J-1 visa for USMLE residency? Discover the essential next steps every IMG must take regarding SEVIS, health insurance, travel rules, and 212(e) home residency requirements.',
        'meta_title'       => 'What to Do After Getting Your J-1 Visa for Residency',
        'meta_description' => 'Got your J-1 visa for residency? Your next steps as an IMG: SEVIS, health insurance, travel rules and the 212(e) two-year home residency requirement.',
        'wiki_links'       => ['/wiki/visas/j1-visa-process', '/wiki/visas/two-year-home-residency-rule', '/wiki/life-in-us/arrival-checklist'],
        'category' => 'img-life',
        'date'     => '2026-07-27',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/j1-visa-us-flag-golden-gate-bridge.jpg',
        'body'     => <<<'HTML'
            <p>Matching into a U.S. residency program is a massive achievement. However, once you secure your J-1 visa sponsorship through ECFMG, your journey is far from over.</p>

            <p>Navigating foreign national compliance, international travel, health insurance requirements, and mandatory check-ins can feel overwhelming. Missing a single deadline can jeopardize your legal immigration status before your clinical training even begins.</p>

            <p>This guide outlines <strong>everything an International Medical Graduate (IMG) must do after securing J-1 visa sponsorship</strong>, ensuring a smooth transition to beginning your U.S. residency program.</p>

            <h2>Step 1: Review Your DS-2019 and Complete SEVIS Requirements</h2>
            <p>Your <strong>Form DS-2019</strong> (Certificate of Eligibility for Exchange Visitor Status) is the official document issued by ECFMG confirming your eligibility for the J-1 Exchange Visitor Program.</p>
            <p><strong>Important Timeline Note:</strong> Your DS-2019 is required <strong>before</strong> you schedule your J-1 visa interview at a U.S. embassy or consulate.</p>
            <p>Before heading to your visa appointment:</p>
            <ul>
              <li><strong>Verify Personal Details:</strong> Carefully double-check your name, date of birth, country of citizenship, and program start date on the DS-2019.</li>
              <li><strong>Pay the I-901 SEVIS Fee:</strong> Keep a printed copy of your receipt, as consular officers will request proof of payment.</li>
              <li><strong>Keep Updated Documents:</strong> If your residency orientation or start date changes, contact your ECFMG Training Program Liaison (TPL) immediately for an updated DS-2019.</li>
            </ul>

            <h2>Step 2: Prepare Before You Fly</h2>
            <p>Traveling to the United States requires strict document organization. Under federal regulations, <strong>you cannot enter the U.S. more than 30 days before the start date listed on your DS-2019</strong>.</p>
            <p>Ensure you have physical, easily accessible copies of the following in your carry-on luggage:</p>
            <ul>
              <li>Signed <strong>Form DS-2019</strong></li>
              <li>Valid Passport (valid for at least 6 months past your intended period of stay)</li>
              <li>Stamped <strong>J-1 Visa Sticker</strong></li>
              <li><strong>J-2 Visas</strong> for accompanying family members, if applicable</li>
              <li>Official Residency Appointment / Contract Offer Letter</li>
              <li>Proof of J-1 compliant health insurance</li>
            </ul>
            <p><strong>Pro Tip:</strong> Keep both physical printouts and encrypted digital backups of all immigration papers on your phone or cloud storage for seamless customs clearance.</p>

            <h2>Step 3: Mandatory Check-In and SEVIS Activation Upon Arrival</h2>
            <p>Once you land in the U.S., your top priority is checking in with your sponsoring hospital or university&rsquo;s International Student &amp; Scholar Services (ISSS) or GME department.</p>
            <p>During your institutional check-in, you will:</p>
            <ul>
              <li><strong>Submit Immigration Documents:</strong> Provide copies of your I-94 arrival record, passport, and signed DS-2019.</li>
              <li><strong>Verify Health Insurance Coverage:</strong> Demonstrate active medical coverage meeting federal standards.</li>
              <li><strong>Complete Mandatory Orientation:</strong> Attend your institution&rsquo;s required J-1 orientation sessions.</li>
            </ul>
            <p>Your institution must officially validate your arrival in the Student and Exchange Visitor Information System (<strong>SEVIS</strong>). Failing to report on time can lead to a <strong>&ldquo;No Show&rdquo; status</strong>, resulting in the immediate termination of your J-1 visa.</p>

            <h2>Step 4: Ensure Compliant J-1 &amp; J-2 Health Insurance</h2>
            <p>Federal law mandates that all J-1 physicians and their J-2 dependents maintain specific levels of health coverage throughout their entire stay in the United States.</p>
            <p><strong>Mandatory Minimum Coverage Requirements:</strong></p>
            <ul>
              <li><strong>Medical Benefits:</strong> At least <strong>$100,000</strong> per accident or illness</li>
              <li><strong>Medical Evacuation:</strong> At least <strong>$50,000</strong></li>
              <li><strong>Repatriation of Remains:</strong> At least <strong>$25,000</strong></li>
              <li><strong>Deductibles:</strong> Maximum of <strong>$500</strong> per accident or illness</li>
            </ul>
            <p><strong>Critical Warning for Residents:</strong> coverage will not be provided until the <strong>1st day</strong> of the month, <strong>60 days</strong> after the date of your hire. If there is a <strong>coverage gap</strong> between your arrival date and your official job benefit start date, <strong>you must purchase supplemental temporary J-1 insurance</strong> to maintain your status.</p>

            <h2>Step 5: Update Your U.S. Residential Address Within 10 Days</h2>
            <p>Once you secure an apartment or long-term housing in your residency city, you must report your new address.</p>
            <p>U.S. immigration law requires J-1 visa holders to report any address change within <strong>10 days</strong> of moving. You must update your address with both:</p>
            <ul>
              <li>Your institution&rsquo;s J-1 sponsor/GME office.</li>
              <li>U.S. Citizenship and Immigration Services (USCIS).</li>
            </ul>

            <h2>Step 6: Onboard Your Family (J-2 Dependents)</h2>
            <p>If your spouse or children are joining you on J-2 visas, keep these key responsibilities in mind:</p>
            <ul>
              <li>Maintain proof that they are covered by compliant health insurance at all times.</li>
              <li>Promptly report their physical arrival to your sponsoring institution.</li>
              <li>Carry marriage and birth certificates (translated into English) during transit.</li>
            </ul>

            <h2>Step 7: Understand the 212(e) Two-Year Home Country Physical Presence Requirement</h2>
            <p>Most foreign medical graduates pursuing clinical training on a J-1 visa are subject to <strong>Section 212(e)</strong> of the Immigration and Nationality Act.</p>
            <p>This rule requires J-1 physicians to return to their home country for a cumulative total of <strong>two years</strong> after completing their training before they can change status to an H-1B, L-1, or U.S. Permanent Resident (Green Card) status.</p>
            <p><strong>Important:</strong> Not every J-1 physician is affected in the same way. If you are unsure, <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">book a free guidance call with USMLE Wise</a> for more information and assistance.</p>

            <h2>Take the Next Step in Your Medical Career</h2>
            <p>Maintaining your J-1 status is the foundation of a successful medical career in the United States.</p>
            <p>If you are aiming for a competitive subspecialty fellowship, early publication output and clinical research experience are vital.</p>
            <p>USMLE Wise offers a dedicated <a href="/research-j1-fellowship">12-Month J-1 Research Fellowship Placement Program</a> designed to pair International Medical Graduates with expert physician mentors, helping you publish impactful research and build a standout resume for fellowship applications.</p>

            <p>Receiving a J-1-sponsored residency position is a major milestone, but maintaining your visa status requires careful attention to deadlines and documentation. By completing your visa interview, preparing your travel documents, checking in promptly after arrival, maintaining compliant health insurance, and understanding your ongoing responsibilities, you&rsquo;ll be well prepared to begin your residency with confidence.</p>

            <p>Need expert support with your residency transition or career planning? <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and take the next confident step in your medical journey!</p>
            HTML,
    ],
    [
        'slug'     => 'how-imgs-match-us-residency',
        'title'    => 'How International Medical Graduates Can Match into a US Residency',
        'excerpt'  => 'The journey is complex and competitive, but it is achievable. In 2026, IMGs secured 9,682 first-year residency positions. Here is the exact step-by-step roadmap.',
        'meta_title'       => 'How IMGs Can Match Into a US Residency: Step by Step',
        'meta_description' => 'A step-by-step roadmap for international medical graduates matching into US residency: exams, ECFMG certification, USCE, ERAS, interviews and Match Day.',
        'wiki_links'       => ['/wiki/start-here/imgs-roadmap', '/wiki/start-here/img-match-statistics', '/wiki/interviews-match/how-the-match-algorithm-works'],
        'category' => 'img-life',
        'date'     => '2026-07-14',
        'read'     => 8,
        'author'   => 'Dr. Manik Madaan',
        'featured' => true,
        'image'    => '/assets/Photos/team-young-specialist-doctors-standing-corridor-hospital.webp',
        'body'     => <<<'HTML'
            <p>For International Medical Graduates (IMGs), securing a residency position in the United States is the ultimate professional dream. But let's start with a dose of raw reality: the journey is notoriously complex, highly competitive, and demands flawless strategy.</p>

            <p>However, it is also incredibly achievable. In the 2026 Main Residency Match, IMGs secured a total of 9,682 first-year residency positions, accounting for 23.6% of all matched applicants. U.S. citizen IMGs achieved an impressive 70% match rate, while non-U.S. IMGs reached a record high of 6,733 matches (a 56.4% match rate).</p>

            <p>If they can do it, so can you. To succeed, you need to transition from thinking like a student to operating like a master strategist. This guide outlines the exact, step-by-step roadmap for an IMG to match into a U.S. residency.</p>

            <h2>Step 1: Secure Your ECFMG Certification Foundation</h2>
            <p>Before you can even apply to a U.S. residency program, you must be certified by the Educational Commission for Foreign Medical Graduates (ECFMG). Think of ECFMG certification as your legal "passport" to practice medicine in the United States.</p>
            <p>To get certified, you must complete three core components:</p>
            <ul>
              <li><strong>Credential Verification:</strong> Your medical school must be listed in the World Directory of Medical Schools with an active ECFMG Sponsor Note. ECFMG will directly verify your medical diploma and transcript with your university.</li>
              <li><strong>Medical Science Exams:</strong> You must pass USMLE Step 1 and Step 2 Clinical Knowledge (CK).</li>
              <li><strong>Clinical &amp; Communication Skills:</strong> You must fulfill one of the official ECFMG Pathways and pass the Occupational English Test (OET) Medicine to prove your communication competency.</li>
            </ul>
            <p><strong>Crucial 2026 Operational Update:</strong> As of January 2026, key USMLE administrative services for IMGs (including exam registration, eligibility extensions, and score report delivery) have officially transitioned from the ECFMG MyIntealth environment over to the FSMB (Federation of State Medical Boards) USMLE portal. Be sure you are registering through the correct portal to avoid processing delays.</p>

            <h2>Step 2: Ace the USMLE Exams (The Strategy Has Shifted)</h2>
            <p>The transition of USMLE Step 1 to a Pass/Fail system has fundamentally changed how residency programs screen IMG applications.</p>

            <h3>Step 1: Minimize Risk</h3>
            <p>Your goal for Step 1 is simple: pass on your first attempt. A single fail on your transcript is a severe handicap that will automatically filter your application out of many residency programs. Treat Step 1 prep seriously: not just to pass, but to build the foundational knowledge you will need for Step 2 CK.</p>

            <h3>Step 2 CK: Your Make-or-Break Metric</h3>
            <p>With Step 1 numerical scores gone, Step 2 CK is now the single most important objective metric on your application.</p>
            <ul>
              <li><strong>The Baseline:</strong> The minimum passing score is 218.</li>
              <li><strong>The Goal:</strong> For IMGs, aim for a score above the national mean (typically 250+). If you are targeting highly competitive specialties like General Surgery, Radiology, or Anesthesiology, aim for 255+.</li>
              <li><strong>Study Plan:</strong> Use active recall and high-yield question banks. Complete 100% of UWorld using the modernized timed 20-question, 30-minute block format.</li>
            </ul>

            <h2>Step 3: Accumulate High-Quality US Clinical Experience (USCE)</h2>
            <p>You can have a 270 on Step 2 CK, but without US Clinical Experience (USCE), your application will likely be ignored. Program Directors want to know that you can communicate effectively with American patients, understand the U.S. healthcare system, and navigate electronic medical records (EMR).</p>

            <h3>Hands-on Electives vs. Observerships</h3>
            <ul>
              <li><strong>Hands-on Clinical Electives / Externships (Gold Standard):</strong> Clinical placements where you actively participate in patient care under supervision. These are highly valued because they allow physicians to evaluate your clinical skills directly.</li>
              <li><strong>Observerships (Silver Standard):</strong> Passive shadowing. While helpful if you have no other options, observerships do not carry as much weight as hands-on experience.</li>
            </ul>
            <p>Aim for a minimum of 3 months of USCE, ideally in the specialty you are applying to. USMLE Wise partners with clinical sites across the U.S. to help IMGs secure hands-on rotations in their target specialty: not observerships, but real placements where you carry patients and get evaluated. <a href="/rotations">Browse available rotation programs →</a></p>

            <h2>Step 4: Secure Strong, US-Formatted Letters of Recommendation</h2>
            <p>During your USCE, your primary objective is to build relationships with clinical attendings to secure Letters of Recommendation (LoRs). You need 3 to 4 LoRs to apply.</p>
            <ul>
              <li><strong>U.S. Letters are Mandatory:</strong> Letters from your home country are acceptable as supporting documents, but you must have at least 2 (ideally 3) letters from U.S.-based clinical attendings.</li>
              <li><strong>Quality over Generics:</strong> A generic letter that says "This student was punctual" is useless. You want letters that highlight specific clinical scenarios where you showed outstanding diagnostic reasoning, patient empathy, or leadership.</li>
            </ul>

            <h2>Step 5: Leverage the Modernized ERAS Application System</h2>
            <p>When you submit your residency applications via the Electronic Residency Application Service (ERAS), you will be using the updated, applicant-friendly system.</p>
            <ul>
              <li><strong>Geographic Preferences:</strong> Select specific geographic regions in the U.S. where you would prefer to match. Programs in your preferred regions are much more likely to offer you an interview.</li>
              <li><strong>Program Signaling:</strong> This is your most powerful tool. ERAS allows you to "signal" a limited number of programs to show genuine, high-interest intent. Be highly strategic with your signals: do not waste them on programs that historically do not interview IMGs.</li>
              <li><strong>Simplified Fee Structure:</strong> You pay $11 per program for your first 30 applications (per specialty) and $30 per program beyond that.</li>
            </ul>

            <h2>Step 6: Master the Interview</h2>
            <p>If you receive an interview invitation, congratulations: you have made it past the initial filters. The interview is purely a test of cultural fit and communication. Most residency programs now schedule and host their virtual interviews via the Thalamus Core platform. Practice mock interviews, and focus on showing humility, a strong work ethic, and adaptability.</p>

            <h2>The Ultimate IMG Match Success Checklist</h2>
            <ul>
              <li>Verify Medical School Eligibility in the World Directory of Medical Schools</li>
              <li>Submit application for ECFMG Certification via the MyIntealth portal</li>
              <li>Pass USMLE Step 1 on the first attempt</li>
              <li>Pass USMLE Step 2 CK: target 250+ (register via the FSMB USMLE portal)</li>
              <li>Satisfy Clinical Skills Requirement: ECFMG Pathway + OET Medicine exam</li>
              <li>Complete 3+ months of USCE and secure 3 to 4 strong U.S. LoRs</li>
              <li>Obtain ERAS Token in June and build your profile</li>
              <li>Register for the NRMP Match (opens mid-September)</li>
              <li>Submit ERAS application by the early September deadline</li>
            </ul>
            <p>Every item on that checklist has a deadline, a dependency, and room for a costly mistake. USMLE Wise's IMG mentorship program was designed around this exact roadmap, combining Step 2 CK coaching, USCE placement, personal statement review, and ERAS strategy into one guided process so nothing falls through the cracks. <a href="/coaching">Start with a free guidance call →</a></p>
            HTML,
    ],
    [
        'slug'     => '10-common-mistakes-imgs-usmle-preparation',
        'title'    => '10 Common Mistakes IMGs Make During USMLE Preparation',
        'excerpt'  => 'Many brilliant IMGs fail to match not because they lack medical knowledge, but because they make critical strategic errors during preparation. Here are the ten mistakes to avoid.',
        'meta_title'       => '10 Common USMLE Preparation Mistakes IMGs Make',
        'meta_description' => 'Strong IMGs often stumble on strategy, not knowledge. Ten USMLE preparation mistakes that cost time, scores and matches, and how to avoid each one.',
        'wiki_links'       => ['/wiki/exams/how-long-to-study', '/wiki/exams/question-banks-compared', '/wiki/start-here/common-img-mistakes'],
        'category' => 'usmle',
        'date'     => '2026-07-07',
        'updated'  => '2026-11-21',
        'read'     => 7,
        'author'   => 'Dr. Manik Madaan',
        'featured' => false,
        'image'    => '/assets/Photos/pexels-tima-miroshnichenko-5407251.jpg',
        'body'     => <<<'HTML'
            <p>Navigating the USMLE pathway as an International Medical Graduate (IMG) is already a massive undertaking. When you factor in visa requirements, clinical rotations in a foreign country, and a competitive match landscape, the margin for error is razor-thin.</p>
            <p>Many brilliant IMGs fail to match not because they lack medical knowledge, but because they make critical strategic errors during their preparation. Avoiding these ten common mistakes will keep your residency timeline on track and maximize your chances of matching.</p>

            <h2>1. Treating Step 1 as "Just a Pass"</h2>
            <p>Since Step 1 transitioned to Pass/Fail, a dangerous myth has spread that you only need to do the bare minimum to get by.</p>
            <p><strong>The Reality:</strong> A "Fail" on Step 1 is a massive red flag on your transcript that is incredibly difficult to overcome.</p>
            <p><strong>The Trap:</strong> Step 2 CK clinical questions are built directly on Step 1 basic sciences. If you scrape by with a weak pass on Step 1, you will struggle to achieve the 240+ or 250+ score on Step 2 CK that residency programs use as their primary filter. Treat Step 1 as the foundation for your Step 2 success.</p>

            <h2>2. Delaying Step 2 CK Past the September ERAS Deadline</h2>
            <p>Many IMGs delay taking Step 2 CK into late September or October, believing it is better to study longer and get a higher score.</p>
            <p><strong>The Reality:</strong> Residency programs receive applications in late September. If a program filters by "Step 2 Score" and your score is blank, your application may be automatically screened out before a human ever looks at it.</p>
            <p><strong>The Rule:</strong> Have your Step 2 CK score fully processed and uploaded to your ERAS profile by the second week of September.</p>

            <h2>3. Over-Relying on Passive Learning and Memorization</h2>
            <p>In many international medical systems, exams favor rote memorization. The USMLE does not.</p>
            <p><strong>The Reality:</strong> The USMLE tests vignette-based clinical application. Memorizing First Aid cover-to-cover without understanding the underlying pathophysiology will leave you lost on exam day.</p>
            <p><strong>The Fix:</strong> Shift 70% of your study time to active learning. Do practice questions, analyze why wrong answers are wrong, and use spaced-repetition tools like Anki.</p>

            <h2>4. Ignoring the 30-Minute Modular Pacing Changes</h2>
            <p>Both Step 1 and Step 2 CK now use a modernized modular format: Step 1 has 14 blocks of 20 questions (30 minutes per block); Step 2 CK has 16 blocks of 18 to 20 questions (30 minutes per block). Many IMGs continue training using legacy 60-minute, 40-question practice blocks.</p>
            <p><strong>The Reality:</strong> Managing energy and focus across 14 to 16 short blocks requires a totally different stamina and a faster "mental reset." If you don't train in 20-question, 30-minute timed bursts, you risk running out of time on test day.</p>

            <h2>5. Hoarding Too Many Study Resources</h2>
            <p>It is easy to fall into the trap of resource FOMO. IMGs often buy three different question banks, multiple video series, and four textbooks.</p>
            <p><strong>The Reality:</strong> Using too many resources leads to superficial learning and severe burnout.</p>
            <p><strong>The Fix:</strong> Stick to the gold-standard UFAPS stack: UWorld, First Aid, Pathoma, Sketchy, and Anki. Master these core materials deeply rather than skimming ten different resources.</p>

            <h2>6. Postponing Practice Exams Due to Fear</h2>
            <p>It is common to put off official NBME practice exams because "I don't feel ready yet."</p>
            <p><strong>The Reality:</strong> You will never feel 100% ready. Delaying practice exams prevents you from getting an objective, metric-driven reality check on your progress.</p>
            <p><strong>The Fix:</strong> Take a baseline practice exam early. Use NBME Forms 25 to 31 for Step 1. Do not sit for the actual exam until your practice scores are consistently at a level you are comfortable with. Many students use around 65% as a rule of thumb for Step 1, but no practice score can guarantee a pass, so check the estimated probability of passing on each NBME score report too.</p>

            <h2>7. Failing to Plan for ECFMG and the OET Early Enough</h2>
            <p>To participate in the Match, IMGs must be ECFMG certified, which requires passing the Occupational English Test (OET) Medicine and fulfilling Pathway requirements.</p>
            <p><strong>The Reality:</strong> Many IMGs leave the OET and Pathway applications to the last minute. Delays in processing can prevent you from being certified in time to match.</p>
            <p><strong>The Fix:</strong> Take your OET and submit your ECFMG Pathway application during the summer. Do not wait until the winter deadlines when processing backlogs are at their peak.</p>

            <h2>8. Underestimating the Importance of US Clinical Experience</h2>
            <p>Many IMGs assume high scores alone will guarantee a match.</p>
            <p><strong>The Reality:</strong> Program directors want to know that you can function smoothly in a U.S. hospital setting, understand EMR systems, and communicate effectively with American patients.</p>
            <p><strong>The Fix:</strong> Secure hands-on clinical electives or externships, not just passive observerships. Use these experiences to secure strong, clinically detailed Letters of Recommendation from U.S. physicians.</p>

            <h2>9. Treating the QBank as an Assessment Tool Rather Than a Learning Tool</h2>
            <p>A very common mistake is using UWorld simply to track your daily percentage and feeling discouraged by low scores.</p>
            <p><strong>The Reality:</strong> A question bank is designed to teach you, not just test you.</p>
            <p><strong>The Fix:</strong> It does not matter if you get 40% correct on an early block, as long as you thoroughly read and understand the explanations for every question, including the incorrect options. The QBank is your textbook; the NBME is your test.</p>

            <h2>10. Neglecting Communication, Ethics, and Quality Safety Modules</h2>
            <p>Step 2 CK places heavy emphasis on systems-based practice, medical ethics, professionalism, and patient safety.</p>
            <p><strong>The Reality:</strong> Many IMGs skim past these sections because they feel "non-medical." However, American healthcare ethics and legal standards are often vastly different from those in an IMG's home country.</p>
            <p><strong>The Fix:</strong> Give ethics, communication, and social sciences the same study dedication you give to cardiology or surgery. These are highly pull-up-able points on the exam if you master the specific clinical communication protocols.</p>

            <h2>Quick Summary: The IMG Success Blueprint</h2>
            <p>Solid Step 1 Foundation → Early &amp; Focused Step 2 CK Study → U.S. Clinical Experience &amp; LoRs → Early ECFMG/OET Processing → September ERAS Submission</p>
            <p>By avoiding these ten missteps, you can approach your preparation systematically, protect your timeline, and walk into the Match with a highly competitive application.</p>
            <p>USMLE Wise coaching is built specifically around the IMG journey: from avoiding these exact strategic errors on Step 1 and Step 2 CK, to navigating USCE, LoRs, and ERAS as a foreign-trained physician. If you want a mentor who knows the IMG roadmap from the inside, <a href="/coaching">see how we work →</a></p>
            HTML,
    ],
    [
        'slug'     => 'usmle-step-1-vs-step-2-ck',
        'title'    => 'USMLE Step 1 vs Step 2 CK: Differences, Difficulty and Where to Focus',
        'excerpt'  => 'Step 1 is Pass/Fail. Step 2 CK is the number that defines your application. Here is how the two exams differ, and the strategy that lets you master both without burning out.',
        'meta_title'       => 'Step 1 vs Step 2 CK: Difficulty and Key Differences',
        'meta_description' => 'Is Step 2 CK harder than Step 1? An honest comparison of difficulty, format, scoring and strategy, plus where to focus your prep time.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-2-ck', '/wiki/exams/when-to-take-each-step'],
        'category' => 'usmle',
        'date'     => '2026-06-30',
        'updated'  => '2026-11-21',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/pexels-itslauravillela-33506267.jpg',
        'body'     => <<<'HTML'
            <p>For years, the USMLE journey was defined by a singular, terrifying number: your Step 1 score. A 260 was your ticket to a competitive surgical residency; a 210 meant adjusting your expectations. Today, the residency landscape has experienced a complete paradigm shift. With Step 1 transitioning to a Pass/Fail system, the spotlight has shifted entirely to Step 2 Clinical Knowledge (CK).</p>
            <p>If you are navigating your medical school years, you might be asking yourself: what actually is the difference between these two massive exams? And how should you allocate your limited time between them?</p>
            <p><strong>Short answer on difficulty:</strong> there is no official ranking of the two exams, and people disagree, so be wary of anyone who gives you a single verdict. They are hard in different ways. Step 1 asks you to explain why disease happens, and Step 2 CK asks you to decide what to do for a patient. Which one feels harder usually depends on your background, and the stakes differ too: Step 1 is pass/fail, while Step 2 CK produces the number programs see.</p>

            <h2>The Core Differences: Step 1 vs. Step 2 CK</h2>
            <p>At a high level, the difference boils down to <em>Why</em> vs. <em>What next?</em></p>
            <ul>
              <li><strong>Step 1</strong> tests your understanding of the foundational basic sciences: biochemistry, pathology, pharmacology, and microbiology. It asks: what is the underlying mechanism of this disease at a cellular level?</li>
              <li><strong>Step 2 CK</strong> tests clinical application. It asks: this patient has walked into your clinic with these symptoms. What is the most appropriate next step in management or diagnosis?</li>
            </ul>

            <h3>The Structural Breakdown</h3>
            <table>
              <thead>
                <tr><th>Feature</th><th>USMLE Step 1</th><th>USMLE Step 2 CK</th></tr>
              </thead>
              <tbody>
                <tr><td>Primary Focus</td><td>Basic Sciences &amp; Disease Mechanisms</td><td>Clinical Science &amp; Patient Management</td></tr>
                <tr><td>Scoring</td><td>Pass / Fail</td><td>Three-Digit Score</td></tr>
                <tr><td>Passing Standard</td><td>196 on the three-digit scale (the result is reported as pass/fail only)</td><td>218 for exams on or after July 1, 2025</td></tr>
                <tr><td>Format</td><td>14 blocks of up to 20 questions, 30 minutes each</td><td>16 blocks of up to 20 questions, 30 minutes each</td></tr>
                <tr><td>Test Day Length</td><td>One 8-hour session</td><td>One 9-hour session</td></tr>
                <tr><td>Minimum Break Time</td><td>55 minutes</td><td>55 minutes</td></tr>
                <tr><td>What Programs See</td><td>A pass or fail outcome</td><td>A three-digit score</td></tr>
              </tbody>
            </table>
            <p>Block counts, timing and passing standards are set by USMLE and can change, so confirm them on usmle.org before you plan.</p>

            <h2>Is Step 2 CK Harder Than Step 1? An Honest Comparison</h2>
            <p>Nobody can give you a single answer, and no official source ranks the two exams by difficulty. USMLE publishes pass rates by examinee group on its <a href="https://www.usmle.org/performance-data" target="_blank" rel="noopener noreferrer">performance data page</a>, but those tables compare groups of test takers within each exam. They do not tell you how hard one exam is compared with the other, so we do not quote them as a verdict. What we can do is lay out why people find each one hard.</p>
            <table>
              <thead>
                <tr><th>Factor</th><th>Why Step 1 can feel harder</th><th>Why Step 2 CK can feel harder</th></tr>
              </thead>
              <tbody>
                <tr><td>Type of thinking</td><td>Mechanisms and detail across a wide range of basic science, often recalled from courses taken years earlier.</td><td>Clinical decisions: several answer choices can look reasonable and you must pick the best next step.</td></tr>
                <tr><td>Scope</td><td>Dense, detail-heavy content that rewards repeated review.</td><td>A very wide clinical range across specialties, plus screening, prevention and management guidelines.</td></tr>
                <tr><td>Test day</td><td>14 blocks over an 8-hour session.</td><td>16 blocks over a 9-hour session, so stamina matters more.</td></tr>
                <tr><td>Stakes</td><td>Pass/fail: a failed attempt is visible on your transcript and is hard to explain away.</td><td>The score is visible to programs, so a below-target result can feel costly even when you pass.</td></tr>
                <tr><td>Prep time</td><td>Often a dedicated period with few other obligations.</td><td>Often squeezed around clinical rotations or work.</td></tr>
              </tbody>
            </table>

            <h3>Who Tends to Find Which One Harder (Opinion, Not Data)</h3>
            <p>These are patterns we hear from applicants, not statistics, and plenty of people fit neither description.</p>
            <ul>
              <li><strong>Step 1 often feels harder if</strong> you are far from your basic science courses, you learn better from patients than from pathways, or it is your first major standardized exam.</li>
              <li><strong>Step 2 CK often feels harder if</strong> you have had little supervised clinical work in a US-style setting, you are not used to guideline-driven management decisions, or you have to study around a heavy rotation or work schedule.</li>
              <li><strong>For many IMGs,</strong> the gap is less about raw knowledge and more about format: American-style clinical vignettes and "next best step" reasoning can feel unfamiliar even when your clinical training was strong.</li>
            </ul>
            <p>A more useful question than "which is harder?" is "which exam carries more risk for me?" A failed Step 1 attempt stays on your record, and a Step 2 CK score below your target can narrow your specialty options. Plan for both, and base your timing on your own practice results rather than on what a forum says is harder.</p>

            <h2>The Core Dilemma: Pass/Fail vs. The Ultimate Numeric Filter</h2>
            <p>Because Step 1 is Pass/Fail, many students make the fatal mistake of taking their foot off the gas. Let's inject some candor here: Step 1 is still a brutally difficult exam. The fail rate has remained a sobering reality for those who under-prepare. Furthermore, residency program directors can see if you failed Step 1 on your first attempt, a red flag that is exceptionally difficult to overcome, regardless of how well you do on Step 2 CK.</p>

            <h3>The Rise of Step 2 CK</h3>
            <p>Since Step 1 lost its numerical score, Step 2 CK has become one of the most important objective metrics residency programs can use to filter applicants. The minimum passing score for Step 2 CK is 218 for exams on or after July 1, 2025, but passing is merely the baseline. Competitive specialties tend to match applicants with higher scores, and our breakdown of NRMP Charting Outcomes data shows <a href="/blog/usmle-scores-explained-specialty-requirements">what the numbers look like by specialty</a>. For score distributions, check the current figures from USMLE and NRMP rather than relying on a number you read in a forum.</p>

            <h2>Where Should You Focus Your Energy?</h2>
            <p>The short answer: you must focus on Step 2 CK to match, but you cannot ace Step 2 CK without mastering Step 1. Think of Step 1 as the foundation of a house, and Step 2 CK as the structure built on top of it. If your foundation is made of sand, the house will collapse the moment you try to build.</p>

            <h3>Why Your Step 1 Prep Dictates Your Step 2 CK Score</h3>
            <p>Step 2 CK questions routinely require "two-step" or "three-step" reasoning. A Step 2 CK question might present a patient with specific symptoms, require you to diagnose the condition (Step 1 knowledge), identify the first-line pharmaceutical treatment, and then ask you to identify the mechanism of action or a common side effect: pure Step 1 knowledge. If you do not master the basic sciences during Step 1, you will waste precious weeks of your Step 2 CK prep relearning cardiac physiology and autonomic pharmacology from scratch.</p>

            <h2>How to Strategize Your Preparation</h2>

            <h3>Phase 1: The Step 1 Strategy</h3>
            <ul>
              <li><strong>Focus on Comprehension over Memorization:</strong> Understand the <em>why</em> behind pathophysiology. If you understand why a failing heart causes pulmonary edema, you won't need to memorize the symptoms of left-sided heart failure.</li>
              <li><strong>Keep Your Resource Stack Tight:</strong> Stick to UWorld, First Aid, and Pathoma (specifically Chapters 1 to 3).</li>
              <li><strong>Goal:</strong> Secure a comfortable passing margin. Many students wait for a steady upward trend across several full-length practice exams before booking, and no practice score can guarantee a pass. Our <a href="/blog/best-resources-usmle-step-1">Step 1 resources guide</a> covers how to use the practice exams.</li>
            </ul>

            <h3>Phase 2: The Clinical Year Transition</h3>
            <ul>
              <li><strong>Treat Wards as Step 2 CK Prep:</strong> The hours you spend on Internal Medicine, Surgery, and OB/GYN rotations are active study sessions. Pay attention to the clinical decisions your residents and attendings make.</li>
              <li><strong>Utilize Shelf Exams:</strong> Treat every clinical shelf exam as a mini-Step 2 CK. If you study diligently using targeted QBanks (like AMBOSS or UWorld Clinical Review), by the time you reach your Step 2 dedicated period you will usually have a much stronger starting point than if you studied cold.</li>
            </ul>

            <h3>Phase 3: The Step 2 CK Strategy</h3>
            <ul>
              <li><strong>Train with Shorter Blocks:</strong> Step 2 CK uses the modernized 30-minute block structure. Practice 18-to-20-question blocks to build stamina for the grueling 9-hour, 16-block exam day.</li>
              <li><strong>Focus on Algorithms:</strong> Step 2 CK loves "next best step" questions. Master diagnostic algorithms (when to get an ultrasound vs. a CT scan, when to call surgery vs. manage conservatively).</li>
              <li><strong>Over-Index on Quality and Safety:</strong> A meaningful share of Step 2 CK questions touches on systems-based practice, professionalism, patient safety, and ethics. Do not ignore these modules in your QBank, and check the current content outline on usmle.org for the exact weighting.</li>
            </ul>

            <h2>The Verdict</h2>
            <p>You cannot choose to ignore either exam. However, your intensity and execution must peak during your Step 2 CK preparation. View Step 1 as a necessary, high-yield boot camp: pass it comfortably on your first attempt while building a deep, conceptual understanding of medicine. Once that hurdle is cleared, pivot your entire focus toward Step 2 CK. Treat it as your primary job, your primary differentiator, and your golden ticket to the residency program of your dreams.</p>
            <p>Planning your timing? Read <a href="/blog/ultimate-usmle-timeline">The Ultimate USMLE Timeline</a>, the <a href="/blog/how-to-prepare-usmle-step-1-2026">Step 1 study guide</a> and our <a href="/blog/perfect-usmle-study-schedule">study schedule guide</a>.</p>
            <p>At USMLE Wise, our coaching programs cover both phases: a Step 1 foundation built around the UFAPS method, and a Step 2 CK program focused on clinical reasoning and the pacing demands of the 16-block exam day. If you want a mentor who understands the full picture, <a href="/coaching">explore our coaching programs →</a></p>
            HTML,
    ],
    [
        'slug'     => 'should-you-hire-usmle-mentor',
        'title'    => 'Should You Hire a USMLE Mentor? Here\'s When Coaching Makes a Difference',
        'excerpt'  => 'At hundreds or thousands of dollars, you have to ask: is hiring a USMLE mentor actually worth it, or is it expensive hand-holding? Here is the honest breakdown.',
        'meta_title'       => 'USMLE Tutor or Mentor: When Tutoring Helps IMGs',
        'meta_description' => 'Is a USMLE tutor worth it? Honest guidance on when tutoring helps IMGs, when it does not, and what to ask before you hire a tutor or mentor.',
        'wiki_links'       => ['/wiki/exams/how-long-to-study', '/wiki/exams/exam-anxiety-and-burnout', '/wiki/exams/what-to-do-after-failing-a-step'],
        'category' => 'usmle',
        'date'     => '2026-06-23',
        'updated'  => '2026-11-21',
        'read'     => 7,
        'author'   => 'Dr. Manik Madaan',
        'featured' => false,
        'image'    => '/assets/Photos/mentorship.webp',
        'body'     => <<<'HTML'
            <p>Let's not sugarcoat it: the road to a U.S. residency match is a grueling, high-stakes marathon. Between the sheer volume of medical knowledge, the strategic maneuvering of the NRMP Match, and the psychological warfare of standardized testing, it is easy to feel like you are wandering through a labyrinth in the dark.</p>
            <p>Ever since USMLE Step 1 transitioned to a Pass/Fail system, the pressure has only intensified. All eyes are now on your Step 2 CK score, your clinical rotations, and the holistic review of your ERAS application. With so much on the line, a thriving industry of USMLE tutors, mentors, and residency consultants has emerged. But is hiring a USMLE mentor actually worth the investment, or is it just expensive hand-holding?</p>
            <p>The short, honest answer: sometimes yes, sometimes no, and it depends on what is actually going wrong in your preparation. This guide covers USMLE tutoring and mentoring for IMGs: what each option is, when it helps, when it does not, and what to ask before you pay anyone.</p>

            <h2>USMLE Tutor, Mentor, Coach or Course: What You Are Actually Buying</h2>
            <p>These words get used loosely, and providers do not all mean the same thing by them. Before you compare options, work out which kind of help you need.</p>
            <table>
              <thead>
                <tr><th>Option</th><th>What it usually is</th><th>Often a good fit when</th><th>Watch for</th></tr>
              </thead>
              <tbody>
                <tr><td>USMLE tutor</td><td>One-to-one help with content: explaining concepts and going over missed questions</td><td>You have specific content gaps you cannot close alone</td><td>Content drilling with no plan and no way to measure progress</td></tr>
                <tr><td>Mentor or coach</td><td>Strategy and accountability: schedule, resources, test-taking approach, sometimes application planning</td><td>You have plateaued, struggle with time management or anxiety, or need orientation to the US system</td><td>Generic copy-paste study plans; unclear credentials</td></tr>
                <tr><td>Structured course</td><td>A fixed program taught on a set schedule, often to a group</td><td>You want ready-made structure and a defined scope</td><td>Coverage that does not match your weak areas</td></tr>
                <tr><td>Self-study with peers</td><td>Your own plan, plus friends or a study group</td><td>You are disciplined and have a peer network that recently took the exam</td><td>Blind spots you cannot see on your own</td></tr>
              </tbody>
            </table>

            <h2>The Landscape Has Changed: Why "Studying Harder" Isn't Enough Anymore</h2>
            <p>Back in the day, the prescription for USMLE success was simple: buy First Aid, complete UWorld twice, and lock yourself in a library for 12 hours a day. Today, that brute-force strategy is failing a lot of brilliant students. Here is why:</p>
            <ul>
              <li><strong>The Step 2 CK Bottleneck:</strong> With Step 1 being Pass/Fail, Step 2 CK has become the primary metric residency programs use to screen applicants. A single bad day can derail your dream of matching into a competitive specialty.</li>
              <li><strong>The Holistic ERAS Shift:</strong> Program directors aren't just looking at numbers anymore. They want a cohesive narrative: your personal statement, letters of recommendation, and geographic preferences must align perfectly.</li>
              <li><strong>The IMG Uphill Battle:</strong> For International Medical Graduates, navigating U.S. clinical experience, securing strong letters of recommendation, and mastering the nuances of American medical communication require insider knowledge that most applicants simply don't have.</li>
            </ul>
            <p>In this hyper-competitive ecosystem, a mentor isn't just a tutor who explains renal physiology. They are a strategic advisor who helps you navigate the entire residency pipeline.</p>

            <h2>When Coaching Actually Makes a Difference</h2>
            <p>While some students can fly solo and land a top-tier residency, others find that a mentor is the difference between matching and SOAPing. Here is when hiring a coach is highly effective:</p>

            <h3>1. You've Hit a Score Plateau</h3>
            <p>You've done the Anki decks. You've finished 80% of UWorld. Yet your NBME practice scores are stubbornly stuck in the low 220s, and you need a 245+ for your target specialty.</p>
            <p>At a certain point, a score plateau isn't a knowledge problem: it's a test-taking pathology. An expert mentor can dissect your thought process, identify cognitive biases (like second-guessing or misinterpreting the vignette lead-in), and teach you how to think like the test writers.</p>

            <h3>2. You're an IMG Navigating the U.S. System</h3>
            <p>The U.S. residency application process is a cultural and bureaucratic beast. From securing hands-on USCE to understanding the unwritten rules of interviewing, the learning curve is steep. An experienced mentor, especially one who is a former IMG or has sat on a residency selection committee, can provide a step-by-step roadmap and help you translate your home-country achievements into terms that American program directors value.</p>

            <h3>3. You Have a "Red Flag" on Your Application</h3>
            <p>A Step 1 failure, a gap in your medical training, or a low GPA can feel like a death sentence for your residency dreams. A mentor who understands the NRMP and ERAS mechanics can help you build a damage-control strategy, teaching you how to address these weaknesses honestly and constructively in your personal statement and during interviews, shifting the focus back to your resilience and growth.</p>

            <h3>4. You Struggle with Executive Dysfunction or Severe Anxiety</h3>
            <p>If you struggle with time management, scheduling, or paralyzing test anxiety, the self-directed nature of USMLE prep can lead to burnout. A mentor acts as an objective accountability partner, designing a realistic day-by-day study calendar, keeping you on track, and providing the psychological support needed to manage the mental toll of this process.</p>

            <h2>Benefits of Tutoring for IMGs, and Its Limits</h2>
            <p>For international medical graduates, the useful parts of tutoring tend to be practical rather than magical. In our opinion, the realistic benefits are:</p>
            <ul>
              <li><strong>Diagnosing the real problem.</strong> A good tutor looks at your question-bank results and practice exams to separate a knowledge gap from a reading problem, a timing problem or an anxiety problem. Each needs a different fix.</li>
              <li><strong>Getting used to US-style questions.</strong> Long clinical vignettes and "next best step" reasoning can feel unfamiliar even when your training was strong, and feedback on how you reason through them can help.</li>
              <li><strong>Structure and accountability.</strong> A weekly check-in is a simple way to keep a plan from drifting.</li>
              <li><strong>An outside view of readiness.</strong> Someone who is not you can tell you whether your results support booking the exam or moving the date.</li>
            </ul>
            <p>The limits matter just as much. A tutor cannot study for you. We are not aware of independent data showing how much tutoring changes outcomes for a typical examinee, so be skeptical of any provider that quotes a score gain or a pass rate without a source. And no one can guarantee a score, a pass or a match.</p>
            <p>Before you pay, it is worth trying the free options first: a timed set of blocks with careful review, an honest practice exam, the official sample questions on usmle.org, and a study partner who has taken the exam recently. Our wiki guides on <a href="/wiki/exams/how-long-to-study">how long to study</a> and <a href="/wiki/exams/exam-anxiety-and-burnout">exam anxiety and burnout</a> can help you see which problem you actually have.</p>

            <h2>When You Probably Don't Need a Mentor</h2>
            <p>Let's be completely candid: coaching is not a magic bullet, and it is certainly not necessary for everyone. You can likely save your money if:</p>
            <ul>
              <li><strong>You are a highly disciplined self-starter</strong> with a history of performing well on standardized tests and excellent study habits.</li>
              <li><strong>You have a strong, active peer network</strong>: upperclassmen who recently matched and are willing to share their strategies.</li>
              <li><strong>You expect the mentor to do the heavy lifting.</strong> A coach cannot memorize pharmacology for you. If you aren't prepared to put in the grueling hours of active recall and question blocks, hiring a mentor is just a very expensive way to procrastinate.</li>
            </ul>

            <h2>What to Look for in a Quality USMLE Mentor</h2>
            <p>If you decide coaching is the right path, do not just hire the first person with a high Step score. A great test-taker is not automatically a great teacher. Look for these key attributes:</p>
            <ul>
              <li><strong>Active Listening &amp; Empathy:</strong> They need to understand your specific anxiety and learning style, not just give you a generic copy-paste study schedule.</li>
              <li><strong>Up-to-Date Knowledge:</strong> The USMLE changes constantly. Ensure they are intimately familiar with the post-Step 1 Pass/Fail landscape and recent ERAS updates.</li>
              <li><strong>A Proven Method:</strong> Ask how they track progress. A good mentor uses data (your QBank percentages, NBME trends) to adjust your study plan dynamically.</li>
              <li><strong>Comprehensive Vision:</strong> The best coaches don't just look at the exam. They understand how your scores fit into your broader ERAS application and NRMP rank list strategy.</li>
            </ul>

            <h3>Questions to Ask Before You Hire a USMLE Tutor</h3>
            <ul>
              <li>What exactly happens in each session, and what am I expected to do between sessions?</li>
              <li>How do you measure progress, and what result would make you tell me to move my exam date?</li>
              <li>Who will actually teach me? What are their credentials, and can I speak with them before I pay?</li>
              <li>Do you promise a score, a pass or a match? (If yes, treat that as a warning sign.)</li>
              <li>What is the cancellation and refund policy, in writing?</li>
              <li>Have you worked with IMGs preparing for this specific Step?</li>
              <li>Do you earn anything from recommending other paid services to me?</li>
            </ul>

            <h2>The Bottom Line: Calculate Your ROI</h2>
            <p>When deciding whether to hire a tutor or mentor, compare what it costs with what it could realistically save you. A retake means another exam fee, more months of study and, for many IMGs, a delay that makes the application harder to explain. A good tutor may help you avoid some of that, but no one can promise a score, a pass or a match, and a provider who does should make you cautious. Ask for the price in writing, ask exactly what is included, and decide before you pay what result would tell you it was not working.</p>
            <p>Be honest with yourself about your weaknesses. If you need strategy, accountability, or a guide to navigate the complex waters of the NRMP Match, seeking professional mentorship isn't a sign of weakness: it's a smart, executive decision for your future career.</p>
            <h2>Where USMLE Wise Fits</h2>
            <p>USMLE Wise sells exam preparation, so weigh this article with that in mind. If what you need is a structured, exam-specific plan rather than one-to-one tutoring, we run a <a href="/step-1-high-yield-crash-course">Step 1 High Yield Crash Course</a>, a <a href="/step-2-high-yield-crash-course">Step 2 High Yield Crash Course</a> and a <a href="/step-3-high-yield-crash-course">Step 3 High Yield Crash Course</a>. Choose the Step you are preparing for, read what is included, and compare it with the other options above.</p>
            <p><strong>Not sure whether you need a tutor, a course or just a better plan?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call</a> and we will talk through where you are and what would help.</p>
            HTML,
    ],
    [
        'slug'     => 'usmle-scores-explained-specialty-requirements',
        'title'    => 'USMLE Scores Explained: What Score Do You Need for Your Dream Specialty?',
        'excerpt'  => 'Step 2 CK is now the most critical three-digit number on your application. Updated with NRMP\'s 2026 Charting Outcomes data: here is exactly what score you need, specialty by specialty.',
        'meta_title'       => 'USMLE Scores by Specialty: Step 2 CK Score You Need',
        'meta_description' => 'What Step 2 CK score do you need for your specialty? A specialty-by-specialty breakdown built on NRMP Charting Outcomes data from the 2026 Match.',
        'wiki_links'       => ['/wiki/exams/step-2-ck-score-and-what-it-means', '/wiki/specialties/choosing-a-specialty', '/wiki/specialties/img-match-rates-by-specialty'],
        'category' => 'match',
        'date'     => '2026-10-02',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/doctors-day-cute-young-handsome-man-lab-coat-glasses-writing-notebook.webp',
        'body'     => <<<'HTML'
            <p>When the USMLE Step 1 transitioned to a Pass/Fail scoring model, the burden of being the primary academic filter shifted entirely to USMLE Step 2 Clinical Knowledge (CK). Because of this, your Step 2 CK score is arguably the most critical three-digit number on your residency application.</p>
            <p>If you are mapping out your medical career, you need to know: what score do programs actually look for? The numbers below come from NRMP's Charting Outcomes in the Match, U.S. MD Seniors report for the 2026 appointment year (published July 2026), primary-source Step 2 CK data supplied directly through USMLE's partnership with NRMP, covering 16,379 MD seniors who consented to share their results.</p>

            <h2>The Big Picture: National Score Medians</h2>
            <p>Across all specialties combined, U.S. MD seniors who matched to their preferred specialty had a median Step 2 CK score of <strong>253</strong> (n=14,889); those who did not match had a median of <strong>244</strong> (n=1,636), a 9-point gap.</p>
            <ul>
              <li>The minimum passing score for Step 2 CK is <strong>218</strong>.</li>
              <li>The median for matched U.S. MD seniors, across all specialties, is <strong>253</strong>.</li>
              <li>IMG medians run lower on average, though the gap varies significantly by specialty (see the IMG section below).</li>
            </ul>
            <p><strong>The General Rule of Thumb:</strong></p>
            <ul>
              <li><strong>253+:</strong> At or above the national matched median. You are in a comfortable position for most specialties.</li>
              <li><strong>240 to 252:</strong> Solid. Competitive for most core specialties (Internal Medicine, Pediatrics, Psychiatry, Neurology).</li>
              <li><strong>230 to 239:</strong> Workable. Safe for primary care fields, but requires stronger letters or research to compete in moderately competitive fields.</li>
              <li><strong>Below 230:</strong> Vulnerable. You will need to apply broadly, target friendly programs, and rely on non-academic strengths.</li>
            </ul>

            <h2>Median Step 2 CK Scores by Specialty</h2>
            <p>Not all specialties are created equal. High-demand fields like Otolaryngology and Orthopaedic Surgery naturally attract higher medians due to extreme competition. The "U.S. MD Matched" column below is now a median pulled directly from NRMP's 2026 Table 5 (median/Q1/Q3 by specialty and Match status), not a mean. DO and IMG columns are retained from our prior data pass since the 2026 MD-senior report does not cover those populations.</p>

            <h3>Tier 1: Ultra-Competitive Specialties (Target Score: 256+)</h3>
            <p>These specialties feature high surgical procedural demands, highly favorable lifestyles, or both. Because positions are limited, programs use aggressive Step 2 score cutoffs.</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>U.S. MD Matched Median</th><th>U.S. DO Matched Avg.</th><th>Non-U.S. IMG Matched Avg.</th></tr>
              </thead>
              <tbody>
                <tr><td>Otolaryngology (ENT)</td><td>261</td><td>248</td><td>N/A</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>259</td><td>251</td><td>247</td></tr>
                <tr><td>Plastic Surgery</td><td>259</td><td>N/A</td><td>242</td></tr>
                <tr><td>Dermatology</td><td>258</td><td>250</td><td>256</td></tr>
                <tr><td>Diagnostic Radiology</td><td>257</td><td>252</td><td>252</td></tr>
                <tr><td>Neurological Surgery</td><td>256</td><td>256</td><td>246</td></tr>
              </tbody>
            </table>

            <h3>Tier 2: Highly Competitive Specialties (Target Score: 248 to 255)</h3>
            <p>These fields are competitive, but place a strong emphasis on clinical performance and research alongside test scores.</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>U.S. MD Matched Median</th><th>U.S. DO Matched Avg.</th><th>Non-U.S. IMG Matched Avg.</th></tr>
              </thead>
              <tbody>
                <tr><td>General Surgery</td><td>255</td><td>248</td><td>249</td></tr>
                <tr><td>Anesthesiology</td><td>255</td><td>251</td><td>248</td></tr>
                <tr><td>Internal Medicine</td><td>254</td><td>242</td><td>248</td></tr>
                <tr><td>Obstetrics &amp; Gynecology</td><td>253</td><td>245</td><td>251</td></tr>
                <tr><td>Neurology</td><td>252</td><td>245</td><td>245</td></tr>
              </tbody>
            </table>

            <h3>Tier 3: Broadly Accessible Specialties (Target Score: 230 to 249)</h3>
            <p>These specialties typically have a larger volume of residency slots available, making them much more accommodating to a wider range of test scores.</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>U.S. MD Matched Median</th><th>U.S. DO Matched Avg.</th><th>Non-U.S. IMG Matched Avg.</th></tr>
              </thead>
              <tbody>
                <tr><td>Emergency Medicine</td><td>249</td><td>242</td><td>239</td></tr>
                <tr><td>Pediatrics</td><td>249</td><td>241</td><td>240</td></tr>
                <tr><td>Pathology</td><td>247</td><td>245</td><td>240</td></tr>
                <tr><td>Psychiatry</td><td>247</td><td>240</td><td>240</td></tr>
                <tr><td>Family Medicine</td><td>244</td><td>240</td><td>231</td></tr>
              </tbody>
            </table>
            <p>Two things stand out in the new data. First, the spread is narrower than you'd think: just 17 points separate Otolaryngology's median (261) from Family Medicine's (244). Second, the gap between matched and not-matched applicants within the <em>same</em> specialty is often just as large as the gap between specialties: in Emergency Medicine, the matched median is 249 versus 229 for those who didn't match their preferred specialty, a 20-point spread.</p>

            <h2>How Much Do Scores Matter for IMGs?</h2>
            <p>For International Medical Graduates, the baseline score thresholds are generally higher. Because U.S. residency program directors may not be familiar with your home medical institution, they rely on the USMLE as an objective equalizer. An IMG with a Step 2 score of 240 may face steeper competition in Internal Medicine than a domestic U.S. MD senior with the same score.</p>
            <ul>
              <li>Aim to score at least <strong>5 to 10 points above the matched average</strong> for your chosen specialty to offset the lack of a domestic brand.</li>
              <li>Prioritize securing hands-on US Clinical Experience and strong letters from U.S. physicians to complement your score.</li>
            </ul>

            <h2>What If Your Score Is Below the Average?</h2>
            <p>If you already took Step 2 CK and scored lower than you hoped, do not panic. A score is a gatekeeper, but it is not your entire identity as an applicant. To overcome a below-average score, focus on:</p>
            <ul>
              <li><strong>Audition Rotations (Away Rotations):</strong> Doing "aways" at programs you are highly interested in allows them to see your work ethic, teamwork, and medical skills in person. A stellar clinical performance on the wards can easily override a mediocre test score.</li>
              <li><strong>Strategic Signaling:</strong> Use your ERAS program signals wisely. Target mid-tier or community-based programs that historically prioritize clinical skills and fit over strict score cutoffs.</li>
              <li><strong>Research &amp; Publications:</strong> If you are targeting a competitive field, a robust research portfolio with peer-reviewed publications can heavily compensate for a lower score.</li>
            </ul>
            <p>Knowing these averages allows you to apply realistically, align your expectations, and build a strategic application that gets you into the residency of your dreams.</p>
            <p>If you are working toward a specific score target or trying to recover from a lower-than-expected result, USMLE Wise coaching includes focused Step 2 CK preparation built around your specialty and current baseline, identifying the clinical reasoning gaps that question banks alone can't fix. <a href="/coaching">Explore Step 2 CK coaching →</a></p>
            HTML,
    ],
    [
        'slug'     => 'nrmp-match-process-explained',
        'title'    => 'Everything You Need to Know About the NRMP Match Process',
        'excerpt'  => 'The NRMP Match uses a Nobel Prize-winning algorithm, and most applicants try to game it wrong. Here is a complete guide to how the algorithm actually works and how to use it to your advantage.',
        'meta_title'       => 'NRMP Match Process Explained: How the Algorithm Works',
        'meta_description' => 'How the NRMP Match works, from ERAS and rank order lists to the applicant-proposing algorithm and Match Week, and how to use it to your advantage.',
        'wiki_links'       => ['/wiki/interviews-match/how-the-match-algorithm-works', '/wiki/interviews-match/rank-order-list-strategy', '/wiki/interviews-match/match-week-timeline'],
        'category' => 'match',
        'date'     => '2026-06-09',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp',
        'body'     => <<<'HTML'
            <p>For medical students and International Medical Graduates (IMGs), the National Resident Matching Program (NRMP) Match is the ultimate gateway to practicing medicine in the United States. Often referred to simply as "The Match," this highly structured system bypasses traditional job-seeking channels, replacing them with a computerized algorithm designed to pair applicants and residency programs based on mutual preference.</p>
            <p>Understanding how it operates is not optional: it is a critical career strategy. Here is your comprehensive guide to how the NRMP Match works, how the algorithm operates, and what you need to do to succeed.</p>

            <h2>1. ERAS vs. NRMP: The Two Parallel Systems</h2>
            <p>A common point of confusion is the difference between ERAS and the NRMP. They are entirely separate entities, and you must register for both.</p>
            <ul>
              <li><strong>ERAS (Electronic Residency Application Service):</strong> Managed by the AAMC, this is the centralized application portal, the "Common App" for medical residency. You use ERAS to build your CV, submit your personal statement, upload letters of recommendation, request USMLE transcripts, and apply directly to programs.</li>
              <li><strong>NRMP (National Resident Matching Program):</strong> This is the organization that runs the actual matchmaking algorithm. You register with the NRMP separately, pay a separate fee, and build your final Rank Order List (ROL) on their R3 platform.</li>
            </ul>

            <h2>2. The Golden Schedule: A Standard Match Timeline</h2>
            <p>The Match operates on a strict, multi-month timeline that begins in the late spring of your final year of medical school and culminates on Match Day in March.</p>
            <table>
              <thead>
                <tr><th>Timeframe</th><th>Phase</th><th>Major Milestones</th></tr>
              </thead>
              <tbody>
                <tr><td>June to August</td><td>Preparation</td><td>Register for ERAS; begin requesting LoRs and drafting personal statements.</td></tr>
                <tr><td>September</td><td>Submission</td><td>ERAS opens for application submission. Programs begin reviewing in late September. NRMP Registration opens.</td></tr>
                <tr><td>October to January</td><td>Interviews</td><td>Programs review candidates and send virtual or in-person interview invitations.</td></tr>
                <tr><td>Early February</td><td>Ranking Opens</td><td>The NRMP R3 system opens. Both applicants and programs begin entering their Rank Order Lists.</td></tr>
                <tr><td>Early March</td><td>Rank List Deadline</td><td>The final, certified ROL must be submitted (usually by 9:00 PM ET on the first Wednesday of March).</td></tr>
                <tr><td>Mid-March</td><td>Match Week</td><td>Results week begins, concluding on Match Day (Friday) at 12:00 PM ET.</td></tr>
              </tbody>
            </table>

            <h2>3. Demystifying the Match Algorithm</h2>
            <p>Many applicants try to "game" the system by ranking programs based on how they think the program will rank them. This is a critical mistake.</p>
            <p>The NRMP uses a Nobel Prize-winning algorithm based on the Gale-Shapley stable matching theory. The most important thing to know is that the algorithm is <strong>applicant-proposing</strong>: it always prioritizes your preferences over those of the residency programs.</p>

            <h3>How "Tentative Matches" and "Bumping" Work</h3>
            <ol>
              <li>The algorithm starts with you. It looks at your #1 ranked program.</li>
              <li>If that program has an open slot and has ranked you, you are tentatively matched there.</li>
              <li>Matches are only "tentative" because of bumping. If the program has 10 spots and you are tentatively holding spot #10, and a stronger applicant (ranked higher by the program) gets processed later, they will "bump" you out of that program.</li>
              <li>Once bumped, the algorithm immediately goes back to your list and tries to tentatively match you at your #2 choice. This recursive cycle continues until everyone is matched or lists are exhausted.</li>
            </ol>
            <p><strong>The Golden Rule:</strong> Always rank programs in order of your true preference. Ranking a program higher because they told you "we are ranking you highly" does not help you. The algorithm is structurally built to protect your true preferences.</p>

            <h2>4. Understanding Couples Matching</h2>
            <p>If you and your spouse, partner, or fiancé are entering the Match at the same time, you can link your rank lists as a couple. Instead of ranking individual programs, you submit paired combinations: for example, "Program A for Partner 1 + Program B for Partner 2" (typically in the same city). The algorithm will only match you if both of you can secure a spot in that specific paired combination.</p>
            <p>Because couples matching links your outcomes, it naturally restricts the number of available match combinations. Couples must apply very broadly and plan geographic pairs meticulously to maximize success.</p>

            <h2>5. Match Week: What to Expect</h2>
            <p>Match Week is a highly emotional, five-day experience:</p>
            <ul>
              <li><strong>Monday (10:00 AM ET):</strong> You receive an email telling you only <em>if</em> you matched. You do not find out where yet.</li>
              <li><strong>Tuesday to Thursday (SOAP):</strong> If you are unmatched or "partially matched" (e.g., you secured a preliminary year but not an advanced year), you enter the Supplemental Offer and Acceptance Program (SOAP). During SOAP, unmatched applicants quickly apply to programs with unfilled slots remaining after the main match.</li>
              <li><strong>Friday (12:00 PM ET), Match Day:</strong> The final, binding results are released. This is when you finally discover where you will spend the next three to seven years of your life as a resident physician.</li>
            </ul>
            <p>The Match is a process you can absolutely navigate, but the applicants who match into their top choices are the ones who understand every phase of this timeline and execute on it without scrambling. USMLE Wise's residency match mentorship walks you through each of these phases with a personalized roadmap built around your profile, scores, and target specialty. <a href="/match">Learn about match mentorship →</a></p>
            HTML,
    ],
    [
        'slug'     => 'how-to-prepare-usmle-step-1-2026',
        'title'    => 'How to Prepare for the USMLE Step 1 in 2026: The Complete Study Guide',
        'excerpt'  => 'The testing experience has undergone its most significant structural evolution in years: 14 blocks of 20 questions instead of 7 blocks of 40. Here is the definitive, up-to-date roadmap.',
        'meta_title'       => 'How to Prepare for USMLE Step 1 in 2026: Study Guide',
        'meta_description' => 'A USMLE Step 1 study guide for 2026: the 14-block format, resources, study tips, a 6-week schedule and a 14-day final-stretch plan.',
        'wiki_links'       => ['/wiki/exams/step-1', '/wiki/exams/step-1-study-schedule', '/wiki/exams/step-1-resources-guide'],
        'category' => 'usmle',
        'date'     => '2026-06-02',
        'updated'  => '2026-11-21',
        'read'     => 9,
        'author'   => 'Dr. Manik Madaan',
        'featured' => false,
        'image'    => '/assets/Photos/surface-XHSYzoIC_SM-unsplash.webp',
        'body'     => <<<'HTML'
            <p>The USMLE Step 1 remains one of the most critical milestones of your medical career. However, if you are preparing to take the exam in 2026, your strategy must be vastly different from what worked in the past.</p>
            <p>Since transitioning to a Pass/Fail scoring system, Step 1 is no longer about stress-induced cramming for a 260+. The goal is building a bulletproof foundation that ensures a first-time pass and sets you up for success on Step 2 CK, which now carries the brunt of residency matching pressure. And the testing experience itself has undergone its most significant structural evolution in years.</p>

            <h2>Your Step 1 Guide at a Glance: Resources, Study Tips, Plan and Schedule</h2>
            <p>This guide is the hub for Step 1 preparation. Use the table to jump to the part you need, and follow the links for the deeper articles instead of reading everything twice.</p>
            <table>
              <thead>
                <tr><th>You want to know</th><th>Start here</th></tr>
              </thead>
              <tbody>
                <tr><td>What the 2026 exam format looks like</td><td>Sections 1 and 2 below</td></tr>
                <tr><td>Which resources to use</td><td>Section 3 below, then <a href="/blog/best-resources-usmle-step-1">Best Resources for USMLE Step 1</a> (including books)</td></tr>
                <tr><td>Study tips</td><td>Sections 2 and 4, plus the study tips section near the end</td></tr>
                <tr><td>A study plan and schedule</td><td>Section 5 (a sample day), <a href="/blog/perfect-usmle-study-schedule">the 6-week planner and weekly template</a>, and the 14-day plan below</td></tr>
                <tr><td>When to take Step 1 and what comes next</td><td><a href="/blog/ultimate-usmle-timeline">The Ultimate USMLE Timeline</a></td></tr>
                <tr><td>What to avoid</td><td><a href="/blog/10-common-mistakes-imgs-usmle-preparation">10 Common Mistakes IMGs Make During USMLE Preparation</a></td></tr>
                <tr><td>How Step 1 compares with Step 2 CK</td><td><a href="/blog/usmle-step-1-vs-step-2-ck">Step 1 vs Step 2 CK</a></td></tr>
              </tbody>
            </table>
            <p>For the official details, USMLE's own <a href="https://www.usmle.org/step-exams/step-1" target="_blank" rel="noopener noreferrer">Step 1 page</a> and our <a href="/wiki/exams/step-1">Step 1 wiki guide</a> are the places to confirm the current format.</p>

            <h2>1. The 2026 Structural Revolution: What Actually Changed?</h2>
            <p>The USMLE program rolled out updated test-delivery software. While the core syllabus, question types, and total question count (280 multiple-choice questions) remain completely unchanged, the delivery format and interface have transformed.</p>
            <table>
              <thead>
                <tr><th>Feature</th><th>Legacy Format</th><th>New 2026 Format</th></tr>
              </thead>
              <tbody>
                <tr><td>Total Questions</td><td>280</td><td>280 (No change)</td></tr>
                <tr><td>Number of Blocks</td><td>7 blocks</td><td>14 blocks</td></tr>
                <tr><td>Questions per Block</td><td>Up to 40</td><td>Up to 20</td></tr>
                <tr><td>Time per Block</td><td>60 minutes</td><td>30 minutes</td></tr>
                <tr><td>Optional Tutorial</td><td>15 minutes</td><td>5 minutes</td></tr>
                <tr><td>Minimum Break Time</td><td>45 minutes</td><td>55 minutes</td></tr>
                <tr><td>Total Testing Day</td><td>8 hours</td><td>8 hours (No change)</td></tr>
              </tbody>
            </table>

            <h3>New Software Quality-of-Life Tools</h3>
            <ul>
              <li><strong>Per-Image Contrast Controls:</strong> You can now adjust the contrast of individual clinical images (radiology, ECGs, dermatology photos) to highlight subtle pathology.</li>
              <li><strong>Centralized Settings Menu:</strong> Easier access to adjust accessibility options and layout settings.</li>
              <li><strong>Improved Keyboard Navigation:</strong> Cleaner shortcuts for moving between questions.</li>
            </ul>

            <h2>2. Pacing the 30-Minute Sprint</h2>
            <p>On paper, splitting the exam into 14 shorter blocks sounds easier. In practice, it drastically alters the momentum of your exam day. A 60-minute block allows for a slight mid-block lull where you can catch up if you get stuck. In a 30-minute block, that margin for error is halved: you cannot afford to dwell on a single question for three minutes.</p>
            <p>Furthermore, you have to mentally "reset" your focus 14 times instead of 7. To survive this, you must train your brain in 20-question, 30-minute timed bursts during your dedicated study period.</p>

            <h2>3. Streamline Your Resource Stack (The UFAPS Method)</h2>
            <p>Resource overload is the quickest path to burnout. In 2026, the gold-standard resource stack remains highly consolidated:</p>
            <ul>
              <li><strong>UWorld:</strong> The ultimate learning tool. Use it in tutor mode early on, then transition to timed 20-question blocks as you get closer to your test date.</li>
              <li><strong>First Aid (FA):</strong> Your syllabus framework. Treat it as a master checklist rather than a primary learning textbook.</li>
              <li><strong>Pathoma:</strong> Essential pathology. Chapters 1 to 3 are mandatory for high-yield general principles.</li>
              <li><strong>Sketchy Medical:</strong> Crucial for encoding Microbiology and Pharmacology into visual memory palaces.</li>
              <li><strong>Anki (AnKing Deck):</strong> Use daily spaced repetition to prevent your brain from "leaking" basic science details.</li>
            </ul>
            <p>This is the short version. For how to use each resource, a section on Step 1 books, and a note on what no single resource covers, read our full <a href="/blog/best-resources-usmle-step-1">Step 1 resources guide</a>.</p>

            <h2>4. Where to Focus: High-Yield Topic Breakdown</h2>
            <p>The exam has largely abandoned "What is this drug?" recall questions in favor of "How does this biochemical defect cause this physical presentation?" Pay extra attention to the highest-weighted disciplines:</p>
            <ul>
              <li><strong>Pathology (44 to 52% of the exam):</strong> The single largest discipline tested. Focus on structural, functional, and cellular mechanisms of disease.</li>
              <li><strong>Physiology (25 to 35% of the exam):</strong> Specifically, the "physics" of the renal, cardiovascular, and respiratory systems.</li>
              <li><strong>Pharmacology (15 to 22% of the exam):</strong> Focus on mechanisms of action, rate-limiting steps, and adverse side effects, especially autonomic drugs and antimicrobials.</li>
              <li><strong>Systems-Based Heavy Hitters:</strong> Reproductive &amp; Endocrine (12 to 16%), Nervous System &amp; Special Senses (11 to 15%), and Cardiovascular (10 to 14%).</li>
            </ul>

            <h2>5. A Sample Daily Routine for Your Dedicated Study Period</h2>
            <p>Consistency and structure are your shields against anxiety. Here is a template for a balanced, high-efficiency daily routine:</p>
            <ul>
              <li><strong>7:30 to 8:00 AM:</strong> Quick review of daily Anki cards (keep this limited to high-yield or weak areas).</li>
              <li><strong>8:00 to 9:30 AM:</strong> Block 1: 20 timed questions + comprehensive review of explanations.</li>
              <li><strong>9:30 to 10:00 AM:</strong> Short break (stretch, get water).</li>
              <li><strong>10:00 to 11:30 AM:</strong> Block 2: 20 timed questions + comprehensive review.</li>
              <li><strong>11:30 AM to 12:30 PM:</strong> Lunch and complete mental disconnect from medicine.</li>
              <li><strong>12:30 to 2:00 PM:</strong> Block 3: 20 timed questions + comprehensive review.</li>
              <li><strong>2:00 to 4:30 PM:</strong> Targeted Content Review: dive deep into a weak organ system using Pathoma or First Aid.</li>
              <li><strong>4:30 to 5:30 PM:</strong> Weak area retention (Sketchy micro/pharm videos or targeted flashcards).</li>
              <li><strong>5:30 PM onward:</strong> Turn off the computer. Relax, exercise, and sleep. Sleep is when consolidation happens.</li>
            </ul>
            <p>That is one sample day. For the week-by-week structure of a 6-week dedicated period, including a free weekly template, see <a href="/blog/perfect-usmle-study-schedule">How to Build the Perfect USMLE Study Schedule</a>. If you only have two weeks left, jump to the 14-day plan further down this page.</p>

            <h2>6. How to Simulate the New Exam Day</h2>
            <p>Do not let your real exam be the first time you experience the new 14-block format. Two weeks before your test date, run a full simulation. With 14 blocks, you must plan your transitions carefully. You start with 55 minutes of break time: skip the 5-minute tutorial and boost that pool to 60 minutes.</p>
            <p>Here is an optimized break strategy for the 14-block run:</p>
            <ul>
              <li><strong>Blocks 1 to 3:</strong> Power through without a break (90 minutes of testing).</li>
              <li><strong>Break 1:</strong> 10 minutes (quick snack, stretch).</li>
              <li><strong>Blocks 4 to 6:</strong> 90 minutes of testing.</li>
              <li><strong>Break 2 (Lunch):</strong> 25 minutes (low-glycemic lunch to avoid a crash).</li>
              <li><strong>Blocks 7 to 9:</strong> 90 minutes of testing.</li>
              <li><strong>Break 3:</strong> 15 minutes (rehydrate, walk around).</li>
              <li><strong>Blocks 10 to 12:</strong> 90 minutes of testing.</li>
              <li><strong>Break 4:</strong> 10 minutes (mental reset).</li>
              <li><strong>Blocks 13 to 14:</strong> The final sprint.</li>
            </ul>

            <h2>7. The Ultimate Goal: Step 2 CK Readiness</h2>
            <p>Do not fall into the trap of studying just to pass. A "Fail" on Step 1 is a massive red flag on your residency application that cannot be easily erased. Furthermore, Step 2 CK clinical reasoning is built entirely on the basic science framework tested in Step 1. Mastery of pathophysiology, pharmacology mechanisms, and high-yield physiology will pay massive dividends when you begin studying for Step 2 CK.</p>
            <p>Before booking your exam, look for a steady upward trend across several full-length practice assessments, such as NBME self-assessments. Many students use around 65% as a rule of thumb, but no practice score can guarantee a pass, so ask someone who knows your results to help you interpret them. Our wiki page on <a href="/wiki/exams/nbme-self-assessments">NBME self-assessments</a> explains what those scores can and cannot tell you.</p>

            <h2>Step 1 Study Tips That Hold Up</h2>
            <p>These are practical habits rather than secrets, and they work with every resource stack:</p>
            <ul>
              <li><strong>Start questions early.</strong> Learn from the explanations as you go instead of saving all practice for the final weeks.</li>
              <li><strong>Sort your mistakes by cause.</strong> Keep a short running list: knowledge gap, misread the question, ran out of time, changed a correct answer. Each cause needs a different fix.</li>
              <li><strong>Recall before you reread.</strong> Close the book and try to explain the concept first, then check yourself.</li>
              <li><strong>Revisit weak topics several times.</strong> A weak area reviewed three times in short sessions usually sticks better than one long session.</li>
              <li><strong>Practice at exam pace.</strong> Timed 20-question blocks in 30 minutes, with a break plan you have rehearsed.</li>
              <li><strong>Check scope against the official outline.</strong> The content outline on usmle.org shows what can be tested, so you can spot gaps your resources leave.</li>
              <li><strong>Protect sleep and take one rest day a week.</strong> Tired studying is inefficient studying.</li>
              <li><strong>If you have been away from basic science for a while</strong> (common for IMGs who finished the preclinical years long ago), allow extra time at the start. Our wiki guide on <a href="/wiki/exams/how-long-to-study">how long to study</a> can help you plan, and your scheduling window matters too, so read the <a href="/wiki/exams/scheduling-with-prometric">Prometric scheduling guide</a> before you book.</li>
            </ul>

            <h2>A 14-Day Step 1 Study Plan (Final-Stretch Version)</h2>
            <p>This plan covers the last 14 days before your exam. It assumes you have already worked through the content with a question bank and now want to consolidate and sharpen. It is not a way to learn Step 1 from scratch in two weeks, and it is our suggested structure, not an official USMLE recommendation. If the Day 1 assessment shows you are far from ready, talk to someone who knows your results and consider whether to move your test date. The current rescheduling rules are in our <a href="/wiki/exams/scheduling-with-prometric">Prometric scheduling guide</a>.</p>
            <table>
              <thead>
                <tr><th>Day</th><th>Focus</th><th>What to do</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Baseline</td><td>Take a full-length timed practice assessment (for example, an NBME self-assessment) using the break plan from section 6. Do no other studying today.</td></tr>
                <tr><td>2</td><td>Review</td><td>Go through every question you missed or guessed. Sort the errors by cause and pick no more than ten weak topics to fix.</td></tr>
                <tr><td>3</td><td>Weak topics 1 to 3</td><td>Short content review for each, then one or two timed 20-question blocks on those topics, with full review.</td></tr>
                <tr><td>4</td><td>Weak topics 4 to 6</td><td>Same format as Day 3.</td></tr>
                <tr><td>5</td><td>Mixed practice</td><td>Two or three mixed timed blocks at exam pace, each followed by a careful review.</td></tr>
                <tr><td>6</td><td>Weak topics 7 to 10</td><td>Same format as Day 3. Finish at a reasonable hour.</td></tr>
                <tr><td>7</td><td>Rest</td><td>No questions. Walk, eat well, sleep.</td></tr>
                <tr><td>8</td><td>Second assessment</td><td>A different full-length practice assessment under the same conditions as Day 1. Compare error causes and pacing, not just the score.</td></tr>
                <tr><td>9</td><td>Review</td><td>Review it the way you did on Day 2. Update your weak-topic list and drop topics that are now solid.</td></tr>
                <tr><td>10</td><td>Pacing</td><td>Mixed timed blocks at the real 30-minute pace. Practice flagging, skipping and returning. Short review of your top weak areas.</td></tr>
                <tr><td>11</td><td>Official materials</td><td>Work through the sample questions and the interactive testing experience on usmle.org so the real interface feels familiar.</td></tr>
                <tr><td>12</td><td>Light review</td><td>Skim your error list and summary notes. One or two blocks at most, and no new resources.</td></tr>
                <tr><td>13</td><td>Logistics</td><td>Confirm your test center, ID and travel plan (see the <a href="/wiki/exams/exam-day-rules-and-checklist">exam day checklist</a>). Short review, early night.</td></tr>
                <tr><td>14</td><td>Day before the exam</td><td>Rest. No new content. Eat normally and sleep.</td></tr>
              </tbody>
            </table>
            <p>If you have fewer than 14 days, keep the order: baseline, targeted fixes, one more assessment, then rest. For a longer runway, use the 6-week structure in our <a href="/blog/perfect-usmle-study-schedule">study schedule guide</a> instead.</p>

            <p>Many IMGs find that having a mentor coordinate their prep (deciding which Pathoma chapters to prioritize, when to increase their QBank block frequency, and how to interpret their NBME trends) saves weeks of misdirected effort. <a href="/coaching">USMLE Wise coaching</a> is built around exactly this kind of personalized, data-driven strategy for Step 1 and beyond.</p>
            HTML,
    ],
    [
        'slug'     => 'best-resources-usmle-step-1',
        'title'    => 'Best Resources for USMLE Step 1: UWorld, First Aid, AnKing, Sketchy & More',
        'excerpt'  => 'The sheer volume of study materials can feel completely overwhelming. Here is the definitive guide to the gold-standard UFAPS resources for Step 1, and exactly how to use each one.',
        'meta_title'       => 'Best Step 1 Resources and Books: UWorld, First Aid & More',
        'meta_description' => 'The best USMLE Step 1 resources and books, how to use each one, and whether any book covers everything. A streamlined stack that avoids resource overload.',
        'wiki_links'       => ['/wiki/exams/step-1-resources-guide', '/wiki/exams/question-banks-compared', '/wiki/exams/nbme-self-assessments'],
        'category' => 'usmle',
        'date'     => '2026-05-26',
        'updated'  => '2026-11-21',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/dan-dimmock-3mt71MKGjQ0-unsplash-(1).webp',
        'body'     => <<<'HTML'
            <p>When preparing for the USMLE Step 1, the sheer volume of study materials can feel completely overwhelming. It is easy to fall into the trap of "resource hoarding": buying every book, video series, and QBank available, only to end up with superficial knowledge and severe burnout.</p>
            <p>Since the transition to a Pass/Fail system, the key to Step 1 success is high-yield efficiency. Your goal is to build a rock-solid foundation for Step 2 CK without wasting precious time. To do this, you only need a handful of resources. Here is the definitive guide to the gold-standard UFAPS method, and how to use each resource effectively.</p>

            <h2>1. UWorld: The Core Question Bank</h2>
            <p>UWorld is not an assessment tool: it is your primary learning textbook. Many students make the mistake of using UWorld solely to see what score they get, but its true value lies in its incredibly detailed explanations.</p>
            <p><strong>How to Use It:</strong> Treat every explanation (both for correct and incorrect answer choices) as a mini-lecture. Pay close attention to why the wrong answers are incorrect.</p>
            <p><strong>A Crucial 2026 Shift:</strong> Step 1 now uses a modernized modular delivery format consisting of 14 blocks of 20 questions (30 minutes per block), rather than the legacy 40-question blocks. From day one, configure your custom UWorld blocks to 20 questions on timed mode to master the rapid pacing of the actual exam.</p>
            <p><strong>The Goal:</strong> Complete at least one full pass of UWorld. A second pass or a thorough review of your "incorrects" is ideal if time permits.</p>

            <h2>2. First Aid: Your Master Blueprint</h2>
            <p>First Aid is widely treated as the "bible" of Step 1 prep. However, it is written as a dense, high-yield outline, not a textbook. Trying to read it cover-to-cover without any context is a recipe for rote-memorization failure.</p>
            <p><strong>How to Use It:</strong> Use First Aid as a framework to organize your knowledge. When you review a UWorld question, open the corresponding page in First Aid and annotate any extra pearls of wisdom directly into the margins. Use it to review weak organ systems alongside your practice blocks: if you are struggling with a concept, watch the relevant Pathoma or Boards &amp; Beyond video first to understand the <em>why</em> before trying to memorize the First Aid page.</p>

            <h2>3. AnKing (Anki): The Spaced Repetition Powerhouse</h2>
            <p>The USMLE Step 1 tests an immense amount of detail. Flashcards are the best way to prevent your brain from "leaking" information over a multi-month study period. The AnKing deck (built on the open-source flashcard app Anki) is one of the most popular community decks.</p>
            <p><strong>How to Use It:</strong> Do not try to do every card in the deck, because it is very large. Instead, search for and "unsuspend" cards that correspond specifically to the UWorld questions you got wrong or the Sketchy/Pathoma videos you watched that day.</p>
            <p><strong>Consistency is Key:</strong> Spaced repetition only works if you do your reviews every single day. Spend the first 30 to 45 minutes of your morning clearing your daily review queue.</p>

            <h2>4. Pathoma: The Pathology Holy Grail</h2>
            <p>Pathology accounts for roughly 44% to 52% of the Step 1 exam. Created by Dr. Husain Sattar, Pathoma is a masterclass in making complex disease processes simple and logical.</p>
            <p><strong>How to Use It:</strong></p>
            <ul>
              <li><strong>Chapters 1 to 3 (General Pathology):</strong> These three chapters are the absolute bedrock of the exam, covering cellular injury, inflammation, and neoplasia. You must watch these videos and fully understand them multiple times before your exam day.</li>
              <li><strong>Organ Systems:</strong> Watch the corresponding Pathoma videos before you dive into a new organ system block in UWorld. It will save you hours of confusion.</li>
            </ul>

            <h2>5. Sketchy Medical: Visual Memory Palaces</h2>
            <p>Microbiology and Pharmacology are heavily tested, but they require a massive amount of dry memorization. Sketchy solves this by using highly structured, visual "memory palaces" where characters and symbols represent specific drug mechanisms, side effects, or bacterial characteristics.</p>
            <ul>
              <li><strong>Sketchy Micro:</strong> Many students credit it with helping them lock down bacteria, viruses, fungi, and parasites. Whether it works for you depends on how you learn, so try a few videos before committing.</li>
              <li><strong>Sketchy Pharm:</strong> Highly recommended for autonomic drugs, antimicrobials, and chemotherapy agents.</li>
            </ul>
            <p><strong>How to Use It:</strong> Watch a Sketchy video, look at the annotated image summary, and immediately unsuspend the corresponding Anki cards to lock the visual associations into your long-term memory.</p>

            <h2>6. The Assessment Tools: NBME Practice Exams</h2>
            <p>You should not step foot into a Prometric center until you have objective proof that you are ready to pass. This is where the National Board of Medical Examiners (NBME) self-assessments come in.</p>
            <ul>
              <li><strong>Which to Take:</strong> Focus on the NBME Step 1 forms that are currently offered and the Official Free 120. Form availability changes, so check NBME's site for the current list.</li>
              <li><strong>The Safety Threshold:</strong> Because Step 1 is Pass/Fail, you are aiming for a comfortable safety margin. Many students use 65% or higher on several recent practice exams as a rule of thumb. That is a rule of thumb, not a guarantee: practice scores are an imperfect predictor, so look at your trend and read the score report for each form. Our wiki page on <a href="/wiki/exams/nbme-self-assessments">NBME self-assessments</a> explains what the scores can and cannot tell you.</li>
              <li><strong>Pacing Practice:</strong> Use these assessments to practice your mental stamina and build your break strategy around the 14-block format.</li>
            </ul>

            <h2>Resource Stack Summary: How They Fit Together</h2>
            <table>
              <thead>
                <tr><th>Resource</th><th>Purpose</th><th>Recommended Usage</th></tr>
              </thead>
              <tbody>
                <tr><td>UWorld</td><td>Primary Learning</td><td>1 full pass (20-question timed blocks)</td></tr>
                <tr><td>First Aid</td><td>Blueprint &amp; Review Checklist</td><td>Daily annotation and systems review</td></tr>
                <tr><td>AnKing</td><td>Long-Term Retention</td><td>Daily reviews of targeted cards</td></tr>
                <tr><td>Pathoma</td><td>Core Pathology</td><td>Focus heavily on Chapters 1 to 3</td></tr>
                <tr><td>Sketchy</td><td>Micro &amp; Pharm Memorization</td><td>Watch videos paired with Anki cards</td></tr>
                <tr><td>NBMEs</td><td>Assessment &amp; Readiness</td><td>Current NBME forms and the Free 120</td></tr>
              </tbody>
            </table>
            <p>By streamlining your resource list to these core, high-yield tools, you will avoid cognitive overload, build a deeper understanding of medicine, and confidently secure your "Pass" on Step 1.</p>

            <h2>Best Step 1 Books: Do USMLE Books Have Everything?</h2>
            <p>Short answer: no. No single book covers everything that can be tested, and no book replaces practice questions. Books and outlines work best as a framework and a reference, while questions show you what you do not yet know.</p>

            <h3>Why No Book Has Everything</h3>
            <ul>
              <li><strong>Outline books compress on purpose.</strong> A review outline has to cut detail to stay a manageable size, so it works as a checklist and memory aid, not as a full explanation.</li>
              <li><strong>The exam tests application, not page recall.</strong> Questions are clinical vignettes. Knowing a fact on a page is not the same as recognizing it in a question stem.</li>
              <li><strong>Editions differ and go out of date.</strong> Check the edition year of any annual review book, and confirm it matches the exam you are taking.</li>
              <li><strong>Your curriculum has its own gaps.</strong> Depending on your school, topics such as biostatistics, ethics or behavioral science may have been taught lightly. A book cannot tell you which gaps you personally have, but your question results can.</li>
            </ul>

            <h3>Types of Step 1 Books Students Commonly Use</h3>
            <p>The titles below are examples that students commonly mention, not endorsements, and none is required. Check that you are buying the current edition.</p>
            <table>
              <thead>
                <tr><th>Type</th><th>Examples students commonly use</th><th>What it is for</th><th>Limit</th></tr>
              </thead>
              <tbody>
                <tr><td>Review outline</td><td>First Aid for the USMLE Step 1</td><td>Framework and checklist; annotate it with what you learn from questions</td><td>Compressed by design, so it is not a textbook</td></tr>
                <tr><td>Pathology book or companion</td><td>Pathoma (book and videos); a reference text such as Robbins</td><td>Understanding disease mechanisms</td><td>Reference texts are long, so use them for lookup rather than cover to cover</td></tr>
                <tr><td>Physiology text</td><td>Costanzo Physiology</td><td>Building understanding of renal, cardiovascular and respiratory physiology</td><td>Written for understanding, not in exam style</td></tr>
                <tr><td>Subject review series</td><td>Lippincott Illustrated Reviews (pharmacology, microbiology, biochemistry, immunology)</td><td>Illustrated review of a single subject</td><td>Depth and coverage vary by volume</td></tr>
                <tr><td>Biostatistics and epidemiology</td><td>A short dedicated text such as High-Yield Biostatistics, Epidemiology, and Public Health</td><td>Quick coverage of an area many students find weak</td><td>Confirm it is current</td></tr>
                <tr><td>Your own school notes</td><td>Course notes and textbooks you already own</td><td>Filling gaps specific to your curriculum</td><td>Often more detailed than the exam needs</td></tr>
              </tbody>
            </table>

            <h3>How to Choose Books Without Wasting Months</h3>
            <ol>
              <li>Look at the official Step 1 content outline on usmle.org to see the scope.</li>
              <li>Do a few timed blocks of questions and note the topics you miss.</li>
              <li>Add a book only to fill a specific gap, instead of buying one for every subject up front.</li>
              <li>Stop adding resources once your plan is full. Finishing a small stack beats starting a large one.</li>
            </ol>

            <h3>Turn Your Resources Into a Plan</h3>
            <p>Choosing resources is only half the job. For the plan around them, read <a href="/blog/how-to-prepare-usmle-step-1-2026">How to Prepare for the USMLE Step 1 in 2026</a>, which includes a 14-day final-stretch plan, then <a href="/blog/perfect-usmle-study-schedule">How to Build the Perfect USMLE Study Schedule</a> for the 6-week planner and free template, and <a href="/blog/ultimate-usmle-timeline">The Ultimate USMLE Timeline</a> for when to test. Our wiki also has a vendor-neutral <a href="/wiki/exams/step-1-resources-guide">Step 1 resources guide</a> and a comparison of <a href="/wiki/exams/question-banks-compared">question banks</a>.</p>

            <h2>One More Resource: Expert Mentorship</h2>
            <p>The tools above will give you everything you need to study, but they won't tell you <em>how to use them together</em> around your specific timeline, weak subjects, and score target. That gap is where most IMGs lose months of preparation chasing the wrong things.</p>
            <p>USMLE Wise coaching pairs you with a mentor who has navigated this exact process. They review your NBME trends, build a week-by-week schedule around your gaps, and adjust your plan in real time as your scores move. It is the one resource that makes every other resource on this list more effective. <a href="/coaching">See how USMLE Wise coaching works →</a></p>
            HTML,
    ],
    [
        'slug'     => 'perfect-usmle-study-schedule',
        'title'    => 'How to Build the Perfect USMLE Study Schedule (With Free Template)',
        'excerpt'  => 'The perfect study schedule is not about cramming 14 hours of passive reading into every day. It is about a structured, sustainable routine that respects your brain\'s cognitive limits.',
        'meta_title'       => 'USMLE Study Schedule: Build Your Plan (Free Template)',
        'meta_description' => 'Build a USMLE study schedule you can sustain: a daily block-and-review routine, a 6-week dedicated-phase planner and a free weekly template.',
        'wiki_links'       => ['/wiki/exams/step-1-study-schedule', '/wiki/exams/step-2-ck-study-schedule', '/wiki/exams/how-long-to-study'],
        'category' => 'usmle',
        'date'     => '2026-05-19',
        'updated'  => '2026-11-21',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/calendar.webp',
        'body'     => <<<'HTML'
            <p>Building the perfect USMLE study schedule is not about cramming 14 hours of passive reading into every single day. It is about creating a structured, sustainable, and highly active routine that respects your brain's cognitive limits.</p>
            <p>With the shift to a Pass/Fail system for Step 1 and the heavy emphasis on Step 2 CK for residency matching, your schedule must focus on active learning, strategic question-bank use, and pacing endurance.</p>

            <h2>1. The Core Components of a Great Schedule</h2>
            <p>Before you start mapping out your calendar, make sure your daily routine balances these three critical pillars:</p>
            <ul>
              <li><strong>Active Testing (The QBank):</strong> This is the single most important part of your day. Use a high-yield QBank (like UWorld) to learn, not just to test yourself.</li>
              <li><strong>Spaced Repetition (Anki):</strong> Daily flashcards keep old concepts fresh and prevent your brain from "leaking" information.</li>
              <li><strong>Surgical Content Review:</strong> Do not read First Aid cover-to-cover. Instead, do targeted deep-dives into your weak areas using video resources (Pathoma, Sketchy, Boards &amp; Beyond) only when your practice questions expose a gap.</li>
            </ul>
            <p><strong>Pacing Update:</strong> On the real exam, questions are presented in 30-minute blocks of 20 questions. While 40-question blocks are great for building pure stamina, make sure to mix in 20-question timed blocks during your prep so that switching focus every half-hour becomes second nature.</p>

            <h2>2. A Realistic Daily "Block-and-Review" Routine</h2>
            <p>Avoid the trap of doing 80 questions in a row and then reviewing them all at the end of the day. Instead, use block-and-review cycles. Reviewing questions while the clinical stems are still fresh in your mind is vastly more efficient.</p>

            <h3>The 8-Hour Active Day</h3>
            <ul>
              <li><strong>8:00 to 9:30 AM | Active Warm-Up:</strong> Complete your daily due Anki cards. Keep this focused: speed is key.</li>
              <li><strong>9:30 to 11:30 AM | QBank Block 1 &amp; Review:</strong> Do a timed 20-to-40 question block, take a 5-minute break, and then review every explanation thoroughly (including the ones you got right).</li>
              <li><strong>11:30 AM to 12:30 PM | Lunch Break:</strong> Walk away from your desk, eat, and completely disconnect.</li>
              <li><strong>12:30 to 2:30 PM | QBank Block 2 &amp; Review:</strong> A second block of 20-to-40 questions followed by a comprehensive review of the answers.</li>
              <li><strong>2:30 to 3:00 PM | Short Break:</strong> Get some fresh air or stretch.</li>
              <li><strong>3:00 to 5:00 PM | Targeted Content Review:</strong> Dive into a weak subject (e.g., Renal Pathology or Autonomic Pharmacology) using First Aid, Pathoma, or Sketchy.</li>
              <li><strong>5:00 to 6:00 PM | Consolidation:</strong> Create flashcards for the questions you got wrong today, do a quick wrap-up, and shut down your computer.</li>
            </ul>

            <h2>3. The 6-Week Dedicated Phase Planner</h2>
            <p>A typical dedicated study period is 6 weeks long. Here is how to structure your macro-schedule:</p>
            <ul>
              <li><strong>Week 1:</strong> Take a baseline NBME practice exam to find your weak spots. Spend this week reviewing foundational general pathology (Pathoma Chapters 1 to 3), immunology, and microbiology.</li>
              <li><strong>Weeks 2 to 4:</strong> Power through organ systems (Cardiovascular, Renal, Pulm, GI, Endocrine). Complete 2 blocks of questions daily. Take an NBME practice exam every 7 to 10 days.</li>
              <li><strong>Week 5:</strong> Focus almost entirely on your weak areas and test endurance.</li>
              <li><strong>Week 6 (The Final Stretch):</strong> Take the official Free 120 practice test 5 days before your exam. Do not study the day before the test: rest, sleep, and let your brain consolidate.</li>
            </ul>

            <h2>4. Free USMLE Step 1 Weekly Study Template</h2>
            <p>Copy this template into Excel, Google Sheets, or Notion to customize your own calendar. Schedule your NBMEs first, then fill in your weekly buffer days.</p>
            <table>
              <thead>
                <tr><th>Day</th><th>Morning</th><th>Afternoon</th><th>Evening</th></tr>
              </thead>
              <tbody>
                <tr><td>Monday</td><td>Anki Review + QBank Block 1 (Timed)</td><td>QBank Block 2 + Detailed Review</td><td>Content Review: Cardiology Physio</td></tr>
                <tr><td>Tuesday</td><td>Anki Review + QBank Block 1 (Timed)</td><td>QBank Block 2 + Detailed Review</td><td>Content Review: Cardiology Path</td></tr>
                <tr><td>Wednesday</td><td>Anki Review + QBank Block 1 (Timed)</td><td>QBank Block 2 + Detailed Review</td><td>Content Review: Renal Physio</td></tr>
                <tr><td>Thursday</td><td>Anki Review + QBank Block 1 (Timed)</td><td>QBank Block 2 + Detailed Review</td><td>Content Review: Renal Path</td></tr>
                <tr><td>Friday</td><td>Anki Review + QBank Block 1 (Timed)</td><td>QBank Block 2 + Detailed Review</td><td>Catch-up on missed concepts / Anki</td></tr>
                <tr><td>Saturday</td><td>Practice Exam Day: Take full NBME</td><td>Walk / Lunch / Rest</td><td>Review NBME Incorrects</td></tr>
                <tr><td>Sunday</td><td colspan="3">REST DAY: Recharge, exercise, meal prep. No studying.</td></tr>
              </tbody>
            </table>

            <h3>Important Template Rules</h3>
            <ul>
              <li><strong>Keep Sundays Sacred:</strong> Burnout is real. At least one full day of rest per week is mandatory to keep your cognitive performance high.</li>
              <li><strong>The "Buffer" Rule:</strong> Leave Friday afternoon open. You will fall behind on your schedule at some point: use this block to catch up so you do not carry stress into your weekend.</li>
              <li><strong>The NBME Safety Threshold:</strong> Do not book your real test date until your recent NBME self-assessments show a steady upward trend and the estimated probability of passing on each score report looks comfortable. Many students use around 65% as a rule of thumb, but any single threshold is only a guide: practice scores are an imperfect predictor, and nothing guarantees a pass. Our wiki page on <a href="/wiki/exams/nbme-self-assessments">NBME self-assessments</a> explains what the scores can and cannot tell you.</li>
            </ul>
            <p>If building and sticking to this kind of structure feels overwhelming alongside everything else on your plate, USMLE Wise coaching includes a personalized day-by-day study plan built around your exam date, your current NBME baseline, and your specific weak subjects, along with weekly check-ins to keep you on track. <a href="/coaching">Get a custom study plan →</a></p>
            HTML,
    ],
    [
        'slug'     => 'ultimate-usmle-timeline',
        'title'    => 'The Ultimate USMLE Timeline: When Should You Take Step 1, Step 2, and Apply for the Match?',
        'excerpt'  => 'If you do not plan your exams and application steps strategically, you can easily miss the ERAS deadline. Here is the master timeline that keeps you ahead of every milestone.',
        'meta_title'       => 'USMLE Timeline: When to Take Step 1, Step 2 and Match',
        'meta_description' => 'Plan your USMLE timeline: when to take Step 1 and Step 2 CK, what to finish before ERAS and the Match, and extra padding for IMGs.',
        'wiki_links'       => ['/wiki/exams/when-to-take-each-step', '/wiki/application/eras-timeline', '/wiki/tools/timeline-planner'],
        'category' => 'usmle',
        'date'     => '2026-05-12',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/kaitlyn-baker-vZJdYl5JVXY-unsplash.webp',
        'body'     => <<<'HTML'
            <p>Medical school is a whirlwind of lectures, shelf exams, clinical rotations, and caffeine. But underneath the daily chaos is a looming, multi-year puzzle: the USMLE timeline. If you do not plan your exams and application steps strategically, you can easily end up with a delayed graduation, a rushed study period, or worst of all, missing the ERAS deadline.</p>

            <h2>The Big Picture: Your Multi-Year Map</h2>
            <p>A standard four-year medical curriculum timeline generally flows like this:</p>
            <p><strong>Year 1 &amp; 2 → Step 1 → Year 3 Clinicals → Step 2 CK → ERAS Application &amp; Match</strong></p>

            <h2>Phase 1: USMLE Step 1 (The Foundation)</h2>
            <h3>When to Take It: Spring of MS2 (Typically April to June)</h3>
            <p>Because Step 1 is Pass/Fail, your primary goal is to pass comfortably on your first try before starting your core clinical rotations.</p>
            <ul>
              <li><strong>Pre-Dedicated Prep (MS1 to Winter of MS2):</strong> Keep up with your classes. Utilize Anki, Sketchy, and Pathoma to build long-term memory. Do not start heavy QBank grinding yet: focus on understanding.</li>
              <li><strong>Dedicated Study Period (February to April/May of MS2):</strong> This is usually a 6-to-8-week window granted by your medical school.</li>
              <li><strong>The Target Exam Window:</strong> Take Step 1 between late April and mid-June of your second year.</li>
            </ul>
            <p><strong>Critical Operational Change:</strong> The Step 1 exam format is now structured as 14 blocks of 20 questions (30 minutes per block), rather than the legacy 7 blocks of 40 questions. Make sure your practice exams and pacing reflect this 30-minute block sprint.</p>

            <h2>Phase 2: Core Rotations &amp; Step 2 CK (The Clinical Crucible)</h2>
            <h3>When to Take It: Summer of MS3/MS4 Transition (Typically June to August)</h3>
            <p>Step 2 CK is a numeric-scored exam and is arguably the single most important academic metric on your residency application.</p>
            <ul>
              <li><strong>The Third Year (MS3):</strong> Your primary "study tool" for Step 2 CK is your clinical clerkships. Treat every Shelf exam (Internal Medicine, Surgery, Pediatrics, OB/GYN, Psychiatry, Family Medicine) as a milestone. Doing well on Shelf exams means you are actively studying for Step 2 CK.</li>
              <li><strong>Dedicated Study Period (May to June of MS3):</strong> Take a 4-to-6-week dedicated period immediately following your third-year rotations while clinical knowledge is fresh.</li>
              <li><strong>The Target Exam Window:</strong> Aim to take Step 2 CK between mid-June and early August of your transition year.</li>
            </ul>
            <p><strong>Why August is the absolute deadline:</strong> It takes roughly 2 to 3 weeks for Step 2 CK scores to be released. To guarantee your numeric score is visible to residency programs when they begin reviewing applications in late September, you must take the exam no later than mid-August.</p>

            <h2>Phase 3: The ERAS &amp; NRMP Match Timeline</h2>

            <h3>Spring (April to May)</h3>
            <ul>
              <li>Secure Letters of Recommendation (LoRs): approach attendings from your core rotations. You will need 3 to 4 letters, preferably in your specialty of choice.</li>
              <li>Draft your personal statement: write a compelling narrative (700 to 850 words) focused on why you chose your specialty.</li>
            </ul>

            <h3>June</h3>
            <ul>
              <li>MyERAS Token Opens (Early June): buy your ERAS token to gain access to the residency application portal and start filling out your profile, CV, and work/volunteer/research experiences.</li>
            </ul>

            <h3>July to August</h3>
            <ul>
              <li>Finalize your application elements: polish up to 10 experience descriptions (designating 3 as "Most Meaningful").</li>
              <li>Upload your medical school transcript, personal statement, and photo. Confirm your LoR writers have uploaded their letters.</li>
            </ul>

            <h3>September: The Critical Month</h3>
            <ul>
              <li><strong>September 2 (approx.):</strong> ERAS submission opens. You can officially certify and submit your applications to programs.</li>
              <li><strong>September 15:</strong> NRMP Registration opens. Registering on ERAS does not register you for the Match: you must register on both portals.</li>
              <li><strong>Late September (approx. Sept 23 to 25):</strong> The "Gates Open" date. Residency programs gain access to all applications and MSPEs (Dean's Letters). Ensure everything is completely submitted and paid for at least 48 hours before this date.</li>
            </ul>

            <h3>October to January (Interview Season)</h3>
            <p>Keep your phone close. Program coordinators will email you invitation links to schedule virtual or in-person interviews. Complete your mock interviews and attend program socials.</p>

            <h3>February (The Rank List)</h3>
            <ul>
              <li><strong>Ranking Opens (Early February):</strong> The NRMP R3 system opens. List the programs you interviewed with in order of your true preference.</li>
              <li><strong>Rank Order List (ROL) Deadline (Early March):</strong> Your rank list must be certified and submitted.</li>
            </ul>

            <h3>March (Match Week!)</h3>
            <ul>
              <li><strong>Monday of Match Week:</strong> You receive an email at 10:00 AM ET telling you if you matched. If you did not match, you immediately enter SOAP.</li>
              <li><strong>Friday of Match Week (Match Day):</strong> At 12:00 PM ET, you finally open the envelope to find out where you matched.</li>
            </ul>

            <h2>Pro-Tips for International Medical Graduates</h2>
            <p>If you are an IMG, your timeline requires even more padding:</p>
            <ul>
              <li><strong>ECFMG Certification:</strong> You must be ECFMG certified before you can match. This requires passing Step 1, Step 2 CK, and fulfilling the ECFMG Pathway requirements. Start this process early: processing backlogs are real.</li>
              <li><strong>Step 2 CK Timing:</strong> IMGs should ideally have their Step 2 CK score back by late June or July. Program directors are often more hesitant to offer interviews to IMGs without a completed Step 2 CK score already on file.</li>
            </ul>
            <p>Coordinating all of these moving pieces (ECFMG, exams, USCE, and ERAS) while staying ahead of processing deadlines is genuinely difficult to do alone. USMLE Wise works with IMGs from Step 1 prep through Match Day, keeping every part of your timeline on track. <a href="/coaching">See how we work with IMGs →</a></p>
            HTML,
    ],
    [
        'slug'     => 'clinical-rotations-in-florida-for-imgs',
        'title'    => 'Clinical Rotations in Florida for IMGs: Your Complete Guide (2026)',
        'excerpt'  => 'Florida is one of the busiest states for IMG clinical rotations, from an ACGME-accredited surgery site in Miami to hospitalist medicine in Kissimmee. Here is every placement, broken down.',
        'meta_title'       => 'Clinical Rotations in Florida for IMGs (2026 Guide)',
        'meta_description' => 'Every USMLE Wise clinical rotation in Florida for IMGs, from an ACGME-accredited surgery site in Miami to hospitalist medicine in Kissimmee.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-to-get-usce', '/wiki/clinical-experience/usce-costs'],
        'category' => 'rotations',
        'date'     => '2026-08-10',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/florida-medical-team.webp',
        'body'     => <<<'HTML'
            <p>Florida shows up constantly in conversations about IMG clinical rotations, and for good reason. It has a dense concentration of teaching hospitals, a large existing IMG community (which means preceptors who already know how to mentor visiting students), and a mix of ACGME-accredited and community sites across nearly every core specialty. If you are trying to build a US clinical experience (USCE) record before ERAS, Florida is one of the most efficient states to do it in.</p>
            <p>Here is a breakdown of every current USMLE Wise placement in Florida, followed by how to think about choosing between them.</p>

            <h2>Florida Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Specialty</th><th>City</th><th>Setting</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-florida">AdventHealth Kissimmee Campus</a></td><td>Hospitalist</td><td>Kissimmee</td><td>Inpatient</td><td>$2,425</td></tr>
                <tr><td><a href="/rotation-miami-surgery">General Surgery: Larkin Community Hospital</a></td><td>General Surgery</td><td>Miami</td><td>Inpatient + Surgical Centers</td><td>$3,400</td></tr>
                <tr><td><a href="/rotation-kissimmee-surgery">General Surgery: Kissimmee</a></td><td>General Surgery</td><td>Kissimmee</td><td>Clinic + Surgical Procedures</td><td>$3,200</td></tr>
                <tr><td><a href="/rotation-mercy-pediatrics">Pediatrics: Mercy Hospital Faculty</a></td><td>Pediatrics</td><td>Miami</td><td>Clinic + Hospital</td><td>$3,200</td></tr>
                <tr><td><a href="/rotation-larkin-family-medicine">Family Medicine: Larkin Program Director</a></td><td>Family Medicine</td><td>Hialeah</td><td>Inpatient + Outpatient + Telemedicine</td><td>$4,196</td></tr>
                <tr><td><a href="/rotation-keralty-family-medicine">Family Medicine: Keralty Hospital Faculty</a></td><td>Family Medicine</td><td>Miami</td><td>Inpatient + Outpatient</td><td>$3,800</td></tr>
              </tbody>
            </table>

            <h2>Hospitalist Medicine in Kissimmee</h2>
            <p>The <a href="/rotation-florida">AdventHealth Kissimmee Campus</a> rotation, affiliated with AdventHealth Orlando, is a 100% inpatient hospitalist experience built around a 7-days-on/7-days-off schedule. On your "on" weeks you get roughly 5 to 6 hours of direct clinical exposure daily; "off" weeks are reserved for self-study and case presentations. At $2,425 with monthly starts and a max of 4 students, it is one of the more accessible entry points into inpatient medicine in the state.</p>

            <h2>General Surgery: Two Very Different Miami-Area Options</h2>
            <p>Florida has two General Surgery placements, and they are worth comparing directly. <a href="/rotation-miami-surgery">General Surgery at Larkin Community Hospital</a> (with rounds also at Hialeah Hospital) is an ACGME-accredited site. You will round alongside Caribbean students enrolled in accredited programs and get real OR observation time, which is a genuine differentiator on an ERAS application. It runs $3,400 for 4 weeks, capped at 2 students.</p>
            <p><a href="/rotation-kissimmee-surgery">General Surgery in Kissimmee</a> is clinic-based rather than hospital-based: a steady Monday to Friday, 9am to 5pm schedule with pre- and post-operative evaluations, wound care, and suturing practice, plus OR observation. At $3,200, it is a strong option if you want more consistent one-on-one time with a single surgeon rather than a larger teaching-hospital environment.</p>

            <h2>Pediatrics in Miami</h2>
            <p>The <a href="/rotation-mercy-pediatrics">Mercy Hospital Faculty</a> rotation pairs clinic and inpatient hospital rounding with full EMR access (useful if you want documentation experience alongside direct patient care). It starts on the first Monday of each month, and documents are due 28 days in advance, so this one requires planning further ahead than most.</p>

            <h2>Family Medicine: Program-Director-Level Mentorship</h2>
            <p>Florida's two Family Medicine rotations both come with unusually senior mentors. The <a href="/rotation-larkin-family-medicine">Larkin Community Hospital</a> rotation is run by the Family Medicine Program Director himself, and combines inpatient rounding, outpatient clinic, telemedicine, and weekly online didactics. It's the most structured, classroom-adjacent experience on this list, and it accommodates up to 6 students at $4,196.</p>
            <p>The <a href="/rotation-keralty-family-medicine">Keralty Hospital</a> rotation in Miami is inpatient plus outpatient at $3,800, but it comes with two conditions worth knowing before you apply: USMLE Step 1 must be completed first, and the letter of recommendation is performance-based rather than guaranteed: if you round well, you earn it (and potentially an interview opportunity).</p>

            <h2>What Every Florida Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead (except Keralty, where the LOR is conditional on performance)</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose Between Them</h2>
            <p>Start with specialty fit: if you already know you are applying Surgery, the ACGME-accredited Larkin site is the stronger signal on paper. If you are still exploring or want a calmer, more mentorship-heavy pace, the clinic-based options (Kissimmee Surgery, Keralty, Mercy Pediatrics) tend to give you more direct one-on-one time. If budget is the deciding factor, the Hospitalist rotation in Kissimmee is the lowest-priced entry point into inpatient training in the state.</p>
            <p>You can browse every current placement, including all Florida sites, on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Not sure which Florida rotation fits your application?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you match your specialty goals to the right placement.</p>
            HTML,
    ],
    [
        'slug'     => 'clinical-rotations-in-texas-for-imgs',
        'title'    => 'US Clinical Rotations in Texas: Where IMGs Can Train',
        'excerpt'  => 'From an Internal Medicine sub-internship in McAllen to psychiatry and family medicine in Houston, here is a full breakdown of every USMLE Wise clinical rotation currently available in Texas.',
        'meta_title'       => 'US Clinical Rotations in Texas: Where IMGs Can Train',
        'meta_description' => 'Clinical rotations in Texas for IMGs: an Internal Medicine sub-internship in McAllen plus psychiatry and family medicine in Houston, compared side by side.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-to-get-usce', '/wiki/specialties/internal-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-11',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/team-young-specialist-doctors-standing-corridor-hospital.webp',
        'body'     => <<<'HTML'
            <p>Texas offers something most states on our roster do not: a true inpatient sub-internship. Between an Internal Medicine placement in McAllen and three outpatient rotations in Houston and Richmond, Texas covers a wider range of clinical settings than almost any other state we work with.</p>

            <h2>Texas Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Specialty</th><th>City</th><th>Setting</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-south-texas">Internal Medicine Sub-Internship</a></td><td>Internal Medicine</td><td>McAllen</td><td>Inpatient</td><td>$3,500</td></tr>
                <tr><td><a href="/rotation-flourish-psychiatry">Flourish Mental Health</a></td><td>Psychiatry</td><td>Houston</td><td>Outpatient</td><td>$2,800</td></tr>
                <tr><td><a href="/rotation-houston-psychiatry">Psychiatry: 30 Years Experience</a></td><td>Psychiatry</td><td>Houston</td><td>Outpatient</td><td>$2,000</td></tr>
                <tr><td><a href="/rotation-richmond-family-medicine">Family Medicine: IMG Physician Mentor</a></td><td>Family Medicine</td><td>Richmond</td><td>Outpatient</td><td>$1,675</td></tr>
              </tbody>
            </table>

            <h2>An Actual Sub-Internship in McAllen</h2>
            <p>The <a href="/rotation-south-texas">Internal Medicine Sub-Internship</a> at South Texas Health System (DHR Health &amp; Cornerstone Regional Medical Center) is the closest thing on our roster to a true acting internship. You are managing patient care from admission to discharge, rounding daily, and presenting cases directly to the attending, inside an active IM residency environment capped at just 3 students. At $3,500, it is priced accordingly for the depth of hands-on responsibility it offers.</p>

            <h2>Two Psychiatry Options in Houston, at Very Different Price Points</h2>
            <p><a href="/rotation-flourish-psychiatry">Flourish Mental Health</a> is a one-on-one rotation (max 1 student) with a child and adolescent psychiatrist who has particular expertise in autism-spectrum cases. It runs a full Monday to Friday, 9am to 7pm schedule at $2,800.</p>
            <p>The second Houston option, <a href="/rotation-houston-psychiatry">Psychiatry with 30 Years of Experience</a>, is broader in scope: the preceptor sees patients of all ages, from children through adults, and has served on the medical staff at the University of Houston providing psychiatric evaluations for graduate students. At $2,000 for a max of 2 students, it is one of the more affordable psychiatry placements on our entire roster.</p>

            <h2>Family Medicine with a Mentor Who Was an IMG Himself</h2>
            <p>The <a href="/rotation-richmond-family-medicine">Oakbend Medical Center</a> rotation near Houston stands out for one specific reason: the supervising physician was an IMG himself, and understands the residency-match journey firsthand. You will see up to 20 patients per day on a flexible schedule (daily or 3 days per week), with involvement ranging from observation to active participation in procedures as your skills develop. At $1,675, it is the least expensive rotation in this guide.</p>

            <h2>What Every Texas Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose Between Them</h2>
            <p>If your goal is Internal Medicine or Hospital Medicine and you want a rotation that reads as a genuine sub-internship on your ERAS application, McAllen is the clear choice (just apply early, since it caps at 3 students). If you are targeting Psychiatry, decide between depth (Flourish's one-on-one, subspecialty-focused mentorship) and breadth (the 30-years-experience preceptor's all-ages caseload). And if Family Medicine is your track and budget matters, Richmond offers the highest patient volume per dollar on this list.</p>
            <p>You can browse every current placement, including all Texas sites, on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Trying to decide which Texas rotation fits your specialty goals?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you plan it out.</p>
            HTML,
    ],
    [
        'slug'     => 'clinical-rotations-in-new-york-for-imgs',
        'title'    => 'Clinical Rotations in New York for International Medical Graduates',
        'excerpt'  => 'New York offers two very different paths for IMGs: a housing-included Internal Medicine elective near the Hudson Valley, and a Mount Sinai-affiliated Family Medicine rotation in NYC.',
        'meta_title'       => 'New York Clinical Rotations for IMGs: IM and Family Med',
        'meta_description' => 'New York rotations for IMGs: a housing-included Internal Medicine elective near the Hudson Valley and a Mount Sinai-affiliated Family Medicine rotation.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/usce-costs', '/wiki/specialties/internal-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-12',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/new-york-hospital-room.webp',
        'body'     => <<<'HTML'
            <p>New York carries obvious weight on a residency application: it is home to some of the country's most recognized teaching hospitals, and "trained in New York" reads well regardless of the specialty you are pursuing. USMLE Wise currently offers two placements in the state, and they are aimed at fairly different students.</p>

            <h2>New York Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Specialty</th><th>City</th><th>Setting</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-new-york">Elective in New York</a></td><td>Internal Medicine</td><td>Newburgh</td><td>Inpatient + Outpatient</td><td>$4,150</td></tr>
                <tr><td><a href="/rotation-new-york-family-medicine">Family Medicine: Mount Sinai Affiliated</a></td><td>Family Medicine</td><td>New York City</td><td>Outpatient</td><td>$2,900</td></tr>
              </tbody>
            </table>

            <h2>Internal Medicine with Housing Included, Near the Hudson Valley</h2>
            <p>The <a href="/rotation-new-york">Elective in New York</a> at St. Luke's Cornwall Hospital's affiliated campus in Newburgh is a 4-week combined inpatient and outpatient Internal Medicine experience, and one of the few rotations on our entire roster where housing is included in the price. You get dorm accommodation close to the hospital, occasional meals and pickup/drop-off support from the mentor, and a genuinely IMG-friendly environment: this hospital has a residency program, and past rotators through this exact placement have gone on to match. At $4,150 (rotation plus housing), capped at 2 students, it is priced as a complete package rather than tuition alone.</p>

            <h2>Family Medicine in the Heart of NYC</h2>
            <p>The <a href="/rotation-new-york-family-medicine">Family Medicine rotation</a> is run by a board-certified physician who also serves as a Visiting Attending Physician with Mount Sinai Hospital. You will split time across two outpatient clinics in New York City, seeing the full spectrum of primary care in a high-volume, diverse patient population, on a standard Monday to Friday, 9am to 5pm schedule. It runs $2,900, capped at 2 students, and the resulting letter of recommendation carries the added weight of the Mount Sinai affiliation.</p>

            <h2>What Both New York Rotations Include</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose Between Them</h2>
            <p>If you are set on Internal Medicine and want an inpatient-heavy experience with housing logistics already solved, Newburgh is the more complete package, and the fact that prior rotators have matched through this exact site is worth weighing heavily. If Family Medicine or primary care is your track and you want the credibility of a Mount Sinai-affiliated letter, or simply want to train in Manhattan itself, the NYC clinic rotation is the better fit.</p>
            <p>You can browse every current placement, including both New York sites, on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Weighing New York against another state for your USCE?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you decide.</p>
            HTML,
    ],
    [
        'slug'     => 'clinical-rotations-in-new-jersey-for-imgs',
        'title'    => 'New Jersey Clinical Rotations for IMGs: Hospitals, Specialties & LORs',
        'excerpt'  => 'New Jersey has the deepest bench of any state on our roster: five rotations spanning surgery, psychiatry, pediatrics, and family medicine, several with Hackensack- and department-head-level mentors.',
        'meta_title'       => 'New Jersey Clinical Rotations for IMGs: Hospitals & LORs',
        'meta_description' => 'Five New Jersey clinical rotations for IMGs across surgery, psychiatry, pediatrics and family medicine, with hospital details and LOR mentors.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/turning-usce-into-a-letter', '/wiki/clinical-experience/how-much-usce-programs-want'],
        'category' => 'rotations',
        'date'     => '2026-08-13',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/new-jersey-physician-chart.webp',
        'body'     => <<<'HTML'
            <p>New Jersey is, quietly, the deepest state on our entire roster. Five active rotations span four specialties, and several come with the kind of mentor credentials (a former Program Director, a Hackensack faculty appointment, a Department Head) that carry real weight in an ERAS application. If you are building a multi-specialty USCE portfolio without leaving one metro area, New Jersey is worth a close look.</p>

            <h2>New Jersey Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Specialty</th><th>City</th><th>Setting</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-new-jersey-surgery">General Surgery: Former Program Director</a></td><td>General Surgery</td><td>Englewood</td><td>Clinic + Outpatient Surgical Center</td><td>$1,996</td></tr>
                <tr><td><a href="/rotation-ramapo-ridge-psychiatry">Psychiatry: Department Head</a></td><td>Psychiatry</td><td>Wayne</td><td>Outpatient</td><td>$3,400</td></tr>
                <tr><td><a href="/rotation-st-joseph-pediatrics">Pediatrics: Residency Faculty</a></td><td>Pediatrics</td><td>Clifton</td><td>Outpatient</td><td>$3,500</td></tr>
                <tr><td><a href="/rotation-jersey-city-pediatrics">Pediatrics: Medical Director</a></td><td>Pediatrics</td><td>Jersey City</td><td>Outpatient</td><td>$2,000</td></tr>
                <tr><td><a href="/rotation-englewood-family-medicine">Family Medicine: Chief of Family Practice</a></td><td>Family Medicine</td><td>Englewood</td><td>Clinic + Living Facilities + Nursing Homes</td><td>$1,996</td></tr>
              </tbody>
            </table>

            <h2>General Surgery with a Former Program Director</h2>
            <p>The <a href="/rotation-new-jersey-surgery">Englewood General Surgery</a> rotation, affiliated with Bergen New Bridge Medical Center and Hudson Regional Hospital, is led by a former Program Director and current Hackensack residency faculty member with over 20 years of surgical experience. The week is structured deliberately: clinic days early in the week, student-led didactics midweek, physician-led discussions on Fridays, and surgical procedures at a modern outpatient center throughout, with OR observation opportunities. At $1,996, it is also one of the least expensive General Surgery placements on our entire roster relative to the seniority of the mentor.</p>

            <h2>Psychiatry with a Department Head</h2>
            <p>At <a href="/rotation-ramapo-ridge-psychiatry">Ramapo Ridge Psychiatric Hospital</a> in Wayne, you rotate one-on-one (max 1 student) with the hospital's Department Head, who has extensive experience in adult psychiatry with a subspecialty in geriatric psychiatry and substance use disorders. The commitment is real (a minimum of 3 days and 30 hours per week in the outpatient clinic), but so is the access. It runs $3,400.</p>

            <h2>Two Pediatrics Rotations, Different Intensities</h2>
            <p><a href="/rotation-st-joseph-pediatrics">St. Joseph University Medical Center</a> in Clifton pairs you one-on-one with residency program faculty for at least 30 hours per week of outpatient pediatric exposure, with limited inpatient experience possible at the preceptor's discretion. At $3,500, it is priced for that one-on-one residency-faculty access.</p>
            <p>The <a href="/rotation-jersey-city-pediatrics">Jersey City</a> rotation, with a board-certified Medical Director, is higher-volume and more clinic-paced: a standard 8:30am to 4:30pm schedule (extended to 7pm on Wednesdays) with regular literature discussions built into the week, and a path toward taking histories independently after the first week. At $2,000, it is the more budget-friendly of the two pediatrics options.</p>

            <h2>Family Medicine Across Three Care Settings</h2>
            <p>The <a href="/rotation-englewood-family-medicine">Englewood Hospital</a> Family Medicine rotation is led by the hospital's Chief of Family Practice, who is board-certified not just in Family Medicine but also Geriatric Medicine and Hospice &amp; Palliative Medicine. That breadth shows up in the rotation itself: you will spend time across an outpatient clinic, assisted living facilities, and nursing homes, a genuinely unusual mix of care settings for a single 4-week rotation, at $1,996.</p>

            <h2>What Every New Jersey Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose Between Them</h2>
            <p>If credential weight on your LOR matters most, the Englewood Surgery rotation (former PD, Hackensack faculty) and the Ramapo Ridge Psychiatry rotation (Department Head) are the standouts. If you want maximum one-on-one time, look at the two max-1-student options: Ramapo Ridge and St. Joseph Pediatrics. If you are working with a tighter budget, both Family Medicine and Surgery in Englewood sit at $1,996, among the lowest prices across our entire roster.</p>
            <p>You can browse every current placement, including all five New Jersey sites, on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Trying to decide which New Jersey rotation fits your specialty and budget?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you map it out.</p>
            HTML,
    ],
    [
        'slug'     => 'clinical-rotations-in-virginia-for-imgs',
        'title'    => 'Clinical Rotations in Virginia: Georgetown-Affiliated Training for IMGs',
        'excerpt'  => 'Virginia offers two outpatient rotations in the DC metro area, including a Family Medicine placement led by a Georgetown University Associate Professor with 39 years of active practice.',
        'meta_title'       => 'Clinical Rotations in Virginia for IMGs (DC Metro)',
        'meta_description' => 'Two outpatient clinical rotations in the DC metro area of Virginia for IMGs, including Family Medicine led by a Georgetown University Associate Professor.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/observership-vs-externship-vs-hands-on', '/wiki/specialties/family-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-14',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/virginia-doctor-notes.webp',
        'body'     => <<<'HTML'
            <p>Virginia's two rotations both sit in the DC metro area, and both are outpatient-focused, but they serve different goals. One is built around independent, hands-on patient care in Pediatrics; the other pairs you with one of the most academically credentialed mentors on our entire roster.</p>

            <h2>Virginia Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Specialty</th><th>City</th><th>Setting</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-arlington-pediatrics">Pediatrics: Medical Director</a></td><td>Pediatrics</td><td>Arlington</td><td>Outpatient</td><td>$2,000</td></tr>
                <tr><td><a href="/rotation-alexandria-family-medicine">Family Medicine: Georgetown Associate Professor</a></td><td>Family Medicine</td><td>Alexandria</td><td>Outpatient</td><td>$2,500</td></tr>
              </tbody>
            </table>

            <h2>Pediatrics with Real Clinical Independence</h2>
            <p>The <a href="/rotation-arlington-pediatrics">Arlington Pediatrics</a> rotation is explicitly designed to teach how pediatric care is managed in the US system, not just to have you observe it. You progress toward seeing patients independently, conducting physical examinations, presenting to the preceptor, proposing management plans, and working directly in the EMR from early in the rotation. At $2,000, it is one of the more hands-on outpatient Pediatrics placements on our roster.</p>

            <h2>Family Medicine with a Georgetown Associate Professor</h2>
            <p>The <a href="/rotation-alexandria-family-medicine">Inova Alexandria Hospital</a> rotation is led by an Associate Professor at Georgetown University School of Medicine with 39 years of active practice and five current medical school clinical professorships, spanning Family Medicine, Internal Medicine, and Geriatric Medicine. The resulting letter of recommendation is written on the physician's personal letterhead and highlights those academic affiliations directly, a distinct kind of endorsement compared to a standard clinic LOR. At $2,500, it accommodates up to 4 students.</p>

            <h2>What Both Virginia Rotations Include</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose Between Them</h2>
            <p>If you are applying Pediatrics and want to build demonstrable clinical independence you can speak to in interviews, Arlington is the more targeted choice. If you are applying Family Medicine, Internal Medicine, or Geriatrics and want an LOR carrying serious academic weight, the Georgetown-affiliated Alexandria rotation is hard to match at this price point.</p>
            <p>You can browse every current placement, including both Virginia sites, on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Considering Virginia alongside other states for your rotations?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you build the right plan.</p>
            HTML,
    ],
    [
        'slug'     => 'psychiatry-clinical-rotations-for-imgs',
        'title'    => 'Psychiatry Clinical Rotations for IMGs: What to Expect and How to Choose',
        'excerpt'  => 'From one-on-one mentorship with a psychiatric hospital Department Head to academic training with a UNC Chapel Hill Associate Professor, here is how to choose the right psychiatry rotation.',
        'meta_title'       => 'Psychiatry Clinical Rotations for IMGs: How to Choose',
        'meta_description' => 'How IMGs can choose a psychiatry clinical rotation, from one-on-one mentorship with a hospital Department Head to academic training with UNC faculty.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-to-get-usce', '/wiki/specialties/psychiatry'],
        'category' => 'rotations',
        'date'     => '2026-08-04',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/psychiatry-therapy-session.webp',
        'body'     => <<<'HTML'
            <p>Psychiatry has become one of the more competitive specialties for IMGs in recent Match cycles, which means a strong clinical rotation matters more than ever. Programs want to see that you understand outpatient psychiatric practice, can build rapport with patients, and can hold your own in case discussions. Here is every psychiatry rotation USMLE Wise currently offers, and how to think about choosing between them.</p>

            <h2>Psychiatry Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Location</th><th>Focus</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-flourish-psychiatry">Flourish Mental Health</a></td><td>Houston, TX</td><td>Child &amp; Adolescent, Autism</td><td>1</td><td>$2,800</td></tr>
                <tr><td><a href="/rotation-ramapo-ridge-psychiatry">Ramapo Ridge Psychiatric Hospital</a></td><td>Wayne, NJ</td><td>Adult &amp; Geriatric, Substance Use</td><td>1</td><td>$3,400</td></tr>
                <tr><td><a href="/rotation-unc-psychiatry">UNC Chapel Hill Dept. of Psychiatry</a></td><td>Chapel Hill, NC</td><td>Emergency, Addiction, Precision Medicine</td><td>3</td><td>$1,800</td></tr>
                <tr><td><a href="/rotation-wisconsin-psychiatry">Psychiatry Medical Director</a></td><td>Mequon, WI</td><td>Telehealth, ADHD</td><td>2</td><td>$1,800</td></tr>
                <tr><td><a href="/rotation-houston-psychiatry">Psychiatry, 30 Years Experience</a></td><td>Houston, TX</td><td>All Ages</td><td>2</td><td>$2,000</td></tr>
              </tbody>
            </table>

            <h2>One-on-One Mentorship: Flourish and Ramapo Ridge</h2>
            <p>Two rotations on this list cap out at a single student, which means genuinely undivided attention from your preceptor. At <a href="/rotation-flourish-psychiatry">Flourish Mental Health</a> in Houston, you work full days (9am to 7pm, Monday through Friday) with a child and adolescent psychiatrist who has particular expertise in autism spectrum cases. At <a href="/rotation-ramapo-ridge-psychiatry">Ramapo Ridge Psychiatric Hospital</a> in Wayne, NJ, your preceptor is the hospital's Department Head, with a subspecialty in geriatric psychiatry and substance use disorders. Both require a serious time commitment (Ramapo Ridge asks for a minimum of 30 hours per week), but you leave with a letter written by someone who watched you work every day.</p>

            <h2>Academic Affiliations: UNC and Wisconsin</h2>
            <p>If you want a letter that carries institutional weight, look at the two academically affiliated rotations. The <a href="/rotation-unc-psychiatry">UNC Chapel Hill</a> rotation is led by a Medical School Associate Professor who spent over 20 years as Clinical Director of UNC's counseling and psychological services, and exposes you to emergency psychiatry, addiction medicine, precision medicine, and ecopsychology in a single placement. The <a href="/rotation-wisconsin-psychiatry">Mequon, Wisconsin</a> rotation is run by a Medical Director who previously served as Assistant Professor of Psychiatry at the University of Wisconsin-Madison School of Medicine and Public Health, and mixes telehealth sessions, in-person clinic, EMR training, and lectures on ADHD. Both are priced at $1,800, making them the most affordable psychiatry placements on our roster relative to the seniority of the mentor.</p>

            <h2>Broad, All-Ages Exposure: Houston</h2>
            <p>The second <a href="/rotation-houston-psychiatry">Houston rotation</a> is led by a Medical Director with 30 years of clinical experience who has also served on the medical staff at the University of Houston, providing psychiatric evaluations and case management for graduate students. Rather than a subspecialty focus, this one gives you a diverse caseload spanning children, adolescents, and adults, which is useful if you have not yet settled on a specific psychiatric subspecialty.</p>

            <h2>What Every Psychiatry Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>Start with the subspecialty you are most drawn to: child and adolescent care points to Flourish, geriatric psychiatry and substance use points to Ramapo Ridge, and emergency or addiction psychiatry points to UNC. If you want the strongest possible institutional name on your LOR, UNC or Wisconsin are your best options at the lowest price point. And if you are still deciding on a subspecialty, the broad, all-ages caseload in Houston gives you the widest exposure to figure it out.</p>
            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, including our state guides for <a href="/blog/clinical-rotations-in-texas-for-imgs">Texas</a> and <a href="/blog/clinical-rotations-in-new-jersey-for-imgs">New Jersey</a>.</p>
            <p><strong>Not sure which psychiatry rotation fits your goals?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you decide.</p>
            HTML,
    ],
    [
        'slug'     => 'internal-medicine-sub-internships-for-imgs',
        'title'    => 'Internal Medicine Sub-Internships for IMGs: A Complete Guide',
        'excerpt'  => 'What is a sub-internship, and why does it matter so much for an IMG applying Internal Medicine? Here is what to expect from our inpatient IM placements in Texas, New York, and Tennessee.',
        'meta_title'       => 'Internal Medicine Sub-Internships for IMGs: A Guide',
        'meta_description' => 'What an Internal Medicine sub-internship is and why it matters for IMGs, plus what to expect from inpatient IM placements in Texas, New York and Tennessee.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-much-usce-programs-want', '/wiki/specialties/internal-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-05',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/internal-medicine-rounds.webp',
        'body'     => <<<'HTML'
            <p>A "sub-internship" (often shortened to "Sub-I," and also called an acting internship) is a clinical rotation where a student takes on intern-level responsibilities under supervision: admitting patients, writing daily notes, presenting on rounds, and following cases from admission through discharge. For an IMG, a strong Sub-I is one of the clearest ways to show a program director you are ready to function at a resident's pace on day one.</p>
            <p>Here is what our Internal Medicine placements actually look like, and how they differ.</p>

            <h2>Internal Medicine Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Location</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-south-texas">Internal Medicine Sub-Internship</a></td><td>McAllen, TX</td><td>Inpatient</td><td>3</td><td>$3,500</td></tr>
                <tr><td><a href="/rotation-new-york">Elective in New York</a></td><td>Newburgh, NY</td><td>Inpatient + Outpatient</td><td>2</td><td>$4,150</td></tr>
                <tr><td><a href="/rotation-tennessee">IM with the Chair of Medicine</a></td><td>Winchester, TN</td><td>Inpatient</td><td>4</td><td>$2,700</td></tr>
              </tbody>
            </table>

            <h2>The True Sub-Internship: South Texas Health System</h2>
            <p>The <a href="/rotation-south-texas">McAllen, Texas rotation</a> is the one on our roster that is literally titled a Sub-Internship, and it earns the name. You manage patient care from admission to discharge, actively participate in daily rounds and treatment planning, and present your cases directly to the attending physician, inside a hospital system with an active IM residency program. Capped at just 3 students, it is the most hands-on IM experience we offer, at $3,500.</p>

            <h2>Combined Inpatient and Outpatient: New York</h2>
            <p>The <a href="/rotation-new-york">Newburgh, New York rotation</a> at St. Luke's Cornwall Hospital's affiliated campus blends inpatient and outpatient IM over 4 weeks, with a supportive, resident-readiness-focused mentor and an IMG-friendly hospital that has its own residency program. It is also one of the few rotations on our entire roster with housing included: at $4,150 for rotation plus housing, capped at 2 students, it is priced as a complete package rather than tuition alone.</p>

            <h2>Rounds with the Chair of Medicine: Tennessee</h2>
            <p>The <a href="/rotation-tennessee">Winchester, Tennessee rotation</a> pairs you directly with the Chair of Medicine at Highpoint Health St. Thomas Hospital for 100% inpatient rounds, plus time at an on-campus rehab center. You will work alongside US medical students during their own core rotations and take part in in-depth discussions of diagnostic reasoning and treatment planning. At $2,700 with room for 4 students, it is the most accessible price point of the three, and it comes with occasional hospital lunches and desserts as a small added perk.</p>

            <h2>What Every Internal Medicine Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If you want the closest possible simulation of intern-level responsibility for your ERAS application, South Texas is the strongest match for the "Sub-I" label. If you want a gentler ramp that still includes outpatient exposure and comes with housing solved for you, New York is the more complete package. And if you want direct, sustained access to a department chair and a slightly lower price point, Tennessee is worth a close look.</p>
            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, or read our state guides for <a href="/blog/clinical-rotations-in-texas-for-imgs">Texas</a> and <a href="/blog/clinical-rotations-in-new-york-for-imgs">New York</a>.</p>
            <p><strong>Trying to figure out which Internal Medicine rotation fits your application?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you plan it out.</p>
            HTML,
    ],
    [
        'slug'     => 'general-surgery-rotations-for-imgs',
        'title'    => 'General Surgery Rotations for IMGs: OR Exposure, LORs, and What Matters',
        'excerpt'  => 'ACGME accreditation, hands-on suturing labs, or a former Program Director on your letter: our five General Surgery rotations each offer something different. Here is how to weigh them.',
        'meta_title'       => 'General Surgery Rotations for IMGs: OR Time and LORs',
        'meta_description' => 'How IMGs can weigh five General Surgery rotations by ACGME accreditation, hands-on suturing labs, OR exposure and the strength of the letter.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-to-get-usce', '/wiki/specialties/general-surgery'],
        'category' => 'rotations',
        'date'     => '2026-08-06',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/general-surgery-operating-room.webp',
        'body'     => <<<'HTML'
            <p>General Surgery is a demanding specialty to apply into as an IMG, and program directors tend to weigh three things heavily when they read your rotation experience: how much real OR time you got, who wrote your letter, and whether the site itself carries any institutional credibility. Our five General Surgery rotations each lean into a different one of those factors. Here is how they compare.</p>

            <h2>General Surgery Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Location</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-miami-surgery">Larkin Community Hospital</a></td><td>Miami, FL</td><td>Inpatient + Surgical Centers</td><td>2</td><td>$3,400</td></tr>
                <tr><td><a href="/rotation-maryland-surgery">Wright Center Faculty</a></td><td>Silver Spring, MD</td><td>Clinic + Lab Skills + OR</td><td>2</td><td>$2,500</td></tr>
                <tr><td><a href="/rotation-kissimmee-surgery">Kissimmee</a></td><td>Kissimmee, FL</td><td>Clinic + Surgical Procedures</td><td>2</td><td>$3,200</td></tr>
                <tr><td><a href="/rotation-arkansas-surgery">Baptist Health Fort Smith</a></td><td>Fort Smith, AR</td><td>Inpatient + OR</td><td>2</td><td>$2,500</td></tr>
                <tr><td><a href="/rotation-new-jersey-surgery">Former Program Director</a></td><td>Englewood, NJ</td><td>Clinic + Outpatient Surgical Center</td><td>2</td><td>$1,996</td></tr>
              </tbody>
            </table>

            <h2>If Accreditation Matters Most: Miami</h2>
            <p>The <a href="/rotation-miami-surgery">Larkin Community Hospital</a> rotation in Miami is the only ACGME-accredited site on this list, with rounds also taking place at Hialeah Hospital. You round alongside Caribbean students enrolled in accredited programs, in a genuinely competitive clinical environment, with real OR observation built in. At $3,400 for 4 weeks, it is priced for that accreditation and the networking access it opens up.</p>

            <h2>If Hands-On Skills Matter Most: Maryland</h2>
            <p>Most General Surgery rotations are observation-heavy by necessity. The <a href="/rotation-maryland-surgery">Wright Center Faculty</a> rotation near Washington, DC is the exception: alongside OR observation and didactic sessions, you get dedicated lab time on basic suturing, knot tying, and in-office ultrasound technique, under a board-certified surgeon with over 20 years of experience. At $2,500, it is the rotation to pick if you want to leave with tangible procedural reps, not just observation hours.</p>

            <h2>If Steady Clinic Reps Matter Most: Kissimmee and Arkansas</h2>
            <p>Two rotations are built around a consistent, predictable clinical schedule. <a href="/rotation-kissimmee-surgery">Kissimmee, Florida</a> runs a standard Monday to Friday, 9am to 5pm week, with pre- and post-operative evaluations, wound care, and suturing practice at $3,200. <a href="/rotation-arkansas-surgery">Baptist Health Fort Smith</a> in Arkansas spends more than half its time in the hospital itself, with case exposure to colonoscopy, mastectomy, and colorectal surgery, at $2,500. Both are designed for international students seeking immersive, active participation rather than a purely observational experience.</p>

            <h2>If Your LOR's Author Matters Most: New Jersey</h2>
            <p>The <a href="/rotation-new-jersey-surgery">Englewood, New Jersey</a> rotation is led by a former Program Director and current Hackensack residency faculty member with over 20 years of surgical experience. The structured week (clinic early on, student-led didactics midweek, physician-led discussions on Fridays, and procedures at an outpatient surgical center throughout) is deliberately built to give that mentor real visibility into your clinical reasoning before they write your letter. At $1,996, it is also the least expensive General Surgery rotation on our roster.</p>

            <h2>What Every General Surgery Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If you can only afford to prioritize one factor, think about what your application is missing. If it lacks institutional credibility, Miami's ACGME accreditation is worth the premium. If it lacks procedural detail, Maryland's lab sessions fill that gap directly. If it lacks a senior physician's endorsement, New Jersey's former Program Director is hard to beat at the price. And if you simply need consistent, high-volume clinical hours, Kissimmee and Arkansas both deliver that reliably.</p>
            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, or read our guide to <a href="/blog/clinical-rotations-in-florida-for-imgs">Clinical Rotations in Florida</a> for more on the two Miami-area sites.</p>
            <p><strong>Weighing General Surgery rotations against each other?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you find the right fit.</p>
            HTML,
    ],
    [
        'slug'     => 'pediatrics-rotations-for-imgs-inpatient-vs-outpatient',
        'title'    => 'Pediatrics Rotations for IMGs: Outpatient vs. Inpatient Explained',
        'excerpt'  => 'Most pediatrics rotations for IMGs are outpatient by design, but one of ours adds hospital rounding into the mix. Here is what the difference actually means for your training and your LOR.',
        'meta_title'       => 'Pediatrics Rotations for IMGs: Outpatient vs Inpatient',
        'meta_description' => 'Outpatient versus inpatient pediatrics rotations for IMGs: what the difference means for your hands-on training and for your letter of recommendation.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/observership-vs-externship-vs-hands-on', '/wiki/specialties/pediatrics'],
        'category' => 'rotations',
        'date'     => '2026-08-07',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/pediatrics-child-exam.webp',
        'body'     => <<<'HTML'
            <p>Pediatrics rotations for IMGs skew heavily outpatient, and that is not an accident. Outpatient clinics are where most pediatric care actually happens in the US: well-child checks, sick visits, developmental screening, and the kind of longitudinal patient relationships that clinics build and hospitals do not. But inpatient pediatric rounding teaches a different skill set: acute assessment, hospital-based EMR documentation, and working alongside a care team. Of our five Pediatrics rotations, four are purely outpatient and one combines both. Here is how they compare.</p>

            <h2>Pediatrics Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Location</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-st-joseph-pediatrics">St. Joseph University Medical Center</a></td><td>Clifton, NJ</td><td>Outpatient (limited inpatient possible)</td><td>1</td><td>$3,500</td></tr>
                <tr><td><a href="/rotation-jersey-city-pediatrics">Medical Director</a></td><td>Jersey City, NJ</td><td>Outpatient</td><td>Not capped</td><td>$2,000</td></tr>
                <tr><td><a href="/rotation-arlington-pediatrics">Medical Director</a></td><td>Arlington, VA</td><td>Outpatient</td><td>Not capped</td><td>$2,000</td></tr>
                <tr><td><a href="/rotation-mercy-pediatrics">Mercy Hospital Faculty</a></td><td>Miami, FL</td><td>Clinic + Hospital Rounding</td><td>Not capped</td><td>$3,200</td></tr>
                <tr><td><a href="/rotation-baltimore-pediatrics">20+ Years Experience</a></td><td>Baltimore, MD</td><td>Outpatient</td><td>1</td><td>$1,600</td></tr>
              </tbody>
            </table>

            <h2>The Outpatient-Only Rotations</h2>
            <p>Four of our five pediatrics placements are entirely clinic-based. <a href="/rotation-st-joseph-pediatrics">St. Joseph University Medical Center</a> in Clifton, NJ pairs you one-on-one with residency program faculty for at least 30 hours per week, with limited inpatient exposure possible but not guaranteed. In <a href="/rotation-jersey-city-pediatrics">Jersey City</a>, you join a high-volume clinic on a standard 8:30am to 4:30pm schedule (extended to 7pm on Wednesdays), with regular literature discussions and a path toward taking independent histories after your first week. The <a href="/rotation-arlington-pediatrics">Arlington, VA</a> rotation is built specifically around clinical independence: seeing patients on your own, presenting to the preceptor, and documenting in the EMR from early on. And in <a href="/rotation-baltimore-pediatrics">Baltimore</a>, a single-student rotation with an attending of 20-plus years, you see 10 to 15 patients a day, including well-child visits, sick-child visits, and pre-operative consults, with detailed differential diagnosis discussion built into the day.</p>

            <h2>The One That Combines Both: Miami</h2>
            <p>The <a href="/rotation-mercy-pediatrics">Mercy Hospital</a> rotation in Miami is the outlier, and the one to pick if you specifically want inpatient exposure. You round alongside faculty in both clinic and hospital settings, with full EMR access throughout. It starts on the first Monday of each month, and documents are due 28 days in advance, so it requires more lead time to book than the others.</p>

            <h2>What Every Pediatrics Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If your application already has inpatient hours from another rotation, an outpatient-only pediatrics placement rounds out your experience nicely, and one-on-one options like St. Joseph and Baltimore give you the most direct preceptor access. If you have no inpatient pediatric exposure at all, Mercy Hospital in Miami is worth prioritizing, and worth booking early given its 28-day document deadline.</p>
            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, or read our guides to <a href="/blog/clinical-rotations-in-new-jersey-for-imgs">New Jersey</a> and <a href="/blog/clinical-rotations-in-florida-for-imgs">Florida</a>, which together cover three of these five sites.</p>
            <p><strong>Deciding between outpatient and inpatient pediatric exposure?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you plan your rotation sequence.</p>
            HTML,
    ],
    [
        'slug'     => 'family-medicine-rotations-for-imgs',
        'title'    => 'Family Medicine Rotations for IMGs: Building Your Primary Care Foundation',
        'excerpt'  => 'From a Georgetown Associate Professor in Virginia to inpatient telemedicine in Florida, our six Family Medicine rotations cover the full range of what primary care training can look like.',
        'meta_title'       => 'Family Medicine Rotations for IMGs: Primary Care Training',
        'meta_description' => 'Six Family Medicine rotations for IMGs, from a Georgetown Associate Professor in Virginia to inpatient telemedicine in Florida, compared side by side.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/turning-usce-into-a-letter', '/wiki/specialties/family-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-08',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/family-medicine-consultation.webp',
        'body'     => <<<'HTML'
            <p>Family Medicine is one of the broadest specialties an IMG can train in, and also one of the more IMG-friendly ones to match into. Because the specialty itself spans everything from pediatrics to geriatrics to minor procedures, the rotations that prepare you for it vary just as widely. We currently offer six Family Medicine placements across five states, and no two look alike.</p>

            <h2>Family Medicine Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>Location</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-englewood-family-medicine">Chief of Family Practice</a></td><td>Englewood, NJ</td><td>Clinic + Living Facilities + Nursing Homes</td><td>2</td><td>$1,996</td></tr>
                <tr><td><a href="/rotation-richmond-family-medicine">IMG Physician Mentor</a></td><td>Richmond, TX</td><td>Outpatient</td><td>2</td><td>$1,675</td></tr>
                <tr><td><a href="/rotation-alexandria-family-medicine">Georgetown Associate Professor</a></td><td>Alexandria, VA</td><td>Outpatient</td><td>4</td><td>$2,500</td></tr>
                <tr><td><a href="/rotation-new-york-family-medicine">Mount Sinai Affiliated</a></td><td>New York, NY</td><td>Outpatient</td><td>2</td><td>$2,900</td></tr>
                <tr><td><a href="/rotation-larkin-family-medicine">Larkin Program Director</a></td><td>Hialeah, FL</td><td>Inpatient + Outpatient + Telemedicine</td><td>6</td><td>$4,196</td></tr>
                <tr><td><a href="/rotation-keralty-family-medicine">Keralty Hospital Faculty</a></td><td>Miami, FL</td><td>Inpatient + Outpatient</td><td>2</td><td>$3,800</td></tr>
              </tbody>
            </table>

            <h2>Breadth Across the Lifespan: New Jersey</h2>
            <p>The <a href="/rotation-englewood-family-medicine">Englewood, NJ</a> rotation, led by the hospital's Chief of Family Practice, is board-certified across Family Medicine, Geriatric Medicine, and Hospice and Palliative Medicine. You will spend time across an outpatient clinic, assisted living facilities, and nursing homes, a genuinely unusual mix of care settings for a single 4-week placement, at $1,996.</p>

            <h2>High Patient Volume: Texas</h2>
            <p>If reps matter most to you, the <a href="/rotation-richmond-family-medicine">Richmond, TX</a> rotation delivers up to 20 patients a day on a flexible schedule (daily or 3 days a week), under a mentor who was an IMG himself and understands your path firsthand. At $1,675, it is also the least expensive rotation on this entire list.</p>

            <h2>Academic Credibility: Virginia and New York</h2>
            <p>Two rotations pair you with physicians holding notable academic titles. In <a href="/rotation-alexandria-family-medicine">Alexandria, VA</a>, your mentor is a Georgetown University School of Medicine Associate Professor with 39 years of active practice and five current clinical professorships. In <a href="/rotation-new-york-family-medicine">New York City</a>, you split time across two clinics with a board-certified physician who also holds the title of Visiting Attending Physician with Mount Sinai Hospital. Both letters carry institutional names that program directors recognize on sight.</p>

            <h2>Inpatient Exposure Within Family Medicine: Florida</h2>
            <p>Family Medicine does not usually include hospital time, which makes Florida's two rotations distinct. The <a href="/rotation-larkin-family-medicine">Larkin Community Hospital</a> rotation, run by the FM Program Director himself, combines inpatient rounding, outpatient clinic, telemedicine, and weekly online didactics, at $4,196 for up to 6 students. The <a href="/rotation-keralty-family-medicine">Keralty Hospital</a> rotation in Miami also mixes inpatient and outpatient time at $3,800, though it requires USMLE Step 1 to be completed first, and the LOR is performance-based rather than guaranteed.</p>

            <h2>What Every Family Medicine Rotation Includes</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead (conditional at Keralty)</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If you want your application to show the widest possible primary care skill set, New Jersey's mix of clinic, assisted living, and nursing home care is hard to match. If your budget is tight and you want maximum patient volume, Texas wins on both counts. If you want an academically prestigious letter, choose between Virginia and New York based on which coast fits your logistics. And if Family Medicine is your track but you also want hospital-based experience on your record, the two Florida rotations are your only options that offer it.</p>
            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, or read our state guides for <a href="/blog/clinical-rotations-in-new-jersey-for-imgs">New Jersey</a>, <a href="/blog/clinical-rotations-in-virginia-for-imgs">Virginia</a>, and <a href="/blog/clinical-rotations-in-new-york-for-imgs">New York</a>.</p>
            <p><strong>Trying to map out your Family Medicine rotation plan?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you build it.</p>
            HTML,
    ],
    [
        'slug'     => 'hospitalist-rotations-for-imgs',
        'title'    => 'Hospitalist Rotations Explained: What IMGs Gain from a 7-on/7-off Schedule',
        'excerpt'  => 'Hospitalist medicine runs on a schedule most students have never experienced before residency. Here is what that actually looks like, and what our Kissimmee, Florida rotation offers.',
        'meta_title'       => 'Hospitalist Rotations for IMGs: The 7-on/7-off Schedule',
        'meta_description' => 'What a hospitalist 7-on/7-off schedule looks like, what IMGs gain from it, and how the Kissimmee, Florida hospitalist rotation is structured.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/observership-vs-externship-vs-hands-on', '/wiki/specialties/internal-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-09',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/hospitalist-hospital-corridor.webp',
        'body'     => <<<'HTML'
            <p>Hospitalist medicine is one of the fastest-growing fields in American healthcare, and one of the least understood by students who trained outside the US system. A hospitalist is an internist who practices exclusively in the hospital: managing inpatients from admission to discharge, coordinating with specialists, and handing off care instead of following patients into an outpatient clinic. If you are considering Internal Medicine or Med-Peds, spending time with a hospitalist is one of the clearest ways to see what that career actually looks like day to day.</p>

            <h2>Quick Facts</h2>
            <ul>
              <li><strong>Location:</strong> <a href="/rotation-florida">AdventHealth Kissimmee Campus</a>, affiliated with AdventHealth Orlando</li>
              <li><strong>Setting:</strong> 100% inpatient</li>
              <li><strong>Schedule:</strong> 7 days on, 7 days off</li>
              <li><strong>Price:</strong> $2,425</li>
              <li><strong>Max students:</strong> 4, with monthly starts</li>
            </ul>

            <h2>What the 7-on/7-off Schedule Actually Means</h2>
            <p>Most hospitalist groups in the US run on a block schedule rather than a standard five-day work week, and this rotation is built around that same rhythm. During your "on" week, you get roughly 5 to 6 hours of direct clinical exposure daily: rounding, history taking, and building nuanced care plans alongside a renowned internist. During your "off" week, you shift into self-study, working through assigned readings and preparing brief case presentations. It is a genuinely different rhythm from a standard outpatient clinic rotation, and experiencing it firsthand is part of the value.</p>

            <h2>What You Will Gain</h2>
            <p>Because the setting is 100% inpatient, this rotation is focused on acute care skills: comprehensive history taking, hospital-based clinical decision-making, and the kind of nuanced care planning that only comes from managing sicker, more complex patients than you typically see in a clinic. It is a strong complement to outpatient-heavy Internal Medicine or Family Medicine rotations elsewhere on your schedule.</p>

            <h2>Who This Rotation Is For</h2>
            <p>If you are applying Internal Medicine, Family Medicine, or Med-Peds and your USCE so far has been entirely outpatient, this rotation fills a real gap. It also pairs naturally with our other Internal Medicine placements. If you have not yet done a Sub-Internship, consider reading our guide to <a href="/blog/internal-medicine-sub-internships-for-imgs">Internal Medicine Sub-Internships for IMGs</a> to compare a more acting-intern-style rotation against this hospitalist-specific one.</p>

            <h2>What's Included</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <p>You can browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>, or read our full guide to <a href="/blog/clinical-rotations-in-florida-for-imgs">Clinical Rotations in Florida</a>.</p>
            <p><strong>Curious whether hospitalist medicine fits your specialty plans?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you figure it out.</p>
            HTML,
    ],
    [
        'slug'     => 'psychiatry-rotations-in-new-jersey',
        'title'    => 'Psychiatry Rotations in New Jersey: One-on-One Mentorship with a Department Head',
        'excerpt'  => 'Our New Jersey psychiatry placement is a one-on-one rotation with the Department Head at Ramapo Ridge Psychiatric Hospital. Here is exactly what the schedule, mentorship, and LOR look like.',
        'meta_title'       => 'Psychiatry Rotations in New Jersey: One-on-One Mentorship',
        'meta_description' => 'A one-on-one psychiatry rotation in New Jersey with the Department Head at Ramapo Ridge Psychiatric Hospital: the schedule, the mentorship and the LOR.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/turning-usce-into-a-letter', '/wiki/specialties/psychiatry'],
        'category' => 'rotations',
        'date'     => '2026-07-29',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/nj-psychiatry-office.webp',
        'body'     => <<<'HTML'
            <p>If you are searching for a psychiatry rotation in New Jersey, here is what is currently available: a single, deliberately small placement at <a href="/rotation-ramapo-ridge-psychiatry">Ramapo Ridge Psychiatric Hospital</a> in Wayne, capped at one student per rotation cycle. That cap is the point. Instead of splitting a preceptor's attention across a group, you get sustained, one-on-one time with the hospital's Department Head.</p>

            <h2>Quick Facts</h2>
            <ul>
              <li><strong>Location:</strong> Ramapo Ridge Psychiatric Hospital, Wayne, NJ</li>
              <li><strong>Mentor:</strong> Department Head, adult psychiatry with a subspecialty in geriatric psychiatry and substance use disorders</li>
              <li><strong>Setting:</strong> Outpatient clinic</li>
              <li><strong>Schedule:</strong> Minimum 3 days per week, at least 30 hours per week</li>
              <li><strong>Max students:</strong> 1</li>
              <li><strong>Price:</strong> $3,400</li>
            </ul>

            <h2>What Makes One-on-One Mentorship Different</h2>
            <p>Most outpatient psychiatry rotations run with 2 or 3 students rotating through the same preceptor's clinic day. At Ramapo Ridge, you are the only one there. Every case you see, every history you take, and every discussion of a treatment plan happens directly between you and the Department Head, with no split attention. For a specialty where interviewing skill and clinical judgment are hard to demonstrate on paper, that kind of direct observation over 30-plus hours a week gives your preceptor far more to write about when it comes time for your letter of recommendation.</p>

            <h2>Adult and Geriatric Psychiatry, with Substance Use Exposure</h2>
            <p>The preceptor's subspecialty focus means you are not just seeing generic outpatient psychiatric cases. Expect meaningful exposure to geriatric psychiatry (cognitive decline, polypharmacy, late-life mood disorders) alongside substance use disorders, which is a combination you will not find at most general outpatient placements. If your specialty interest already leans toward adult or geriatric psychiatry specifically, this is the most targeted training on our roster for it.</p>

            <h2>Who This Rotation Is For</h2>
            <p>This placement suits a student who wants depth over breadth: fewer cases seen alongside classmates, more sustained access to one experienced physician, and a real time commitment (30 hours a week, minimum 3 days) rather than a lighter schedule. If you are earlier in your specialty exploration and want broader exposure across multiple psychiatric subspecialties instead, our <a href="/rotation-unc-psychiatry">UNC Chapel Hill rotation</a> or <a href="/rotation-houston-psychiatry">Houston rotation</a> may fit better.</p>

            <h2>What's Included</h2>
            <ul>
              <li>A personalized letter of recommendation on clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <p>Want to see how this compares to our other psychiatry placements? Read our full <a href="/blog/psychiatry-clinical-rotations-for-imgs">Psychiatry Clinical Rotations for IMGs guide</a>, or browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Wondering if the New Jersey psychiatry rotation is the right fit?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll walk you through it.</p>
            HTML,
    ],
    [
        'slug'     => 'general-surgery-rotations-in-florida-acgme-miami',
        'title'    => 'General Surgery Rotations in Florida: ACGME-Accredited Clinical Exposure in Miami',
        'excerpt'  => 'Our Miami General Surgery rotation is the only ACGME-accredited site on our entire roster. Here is what that accreditation means for your application, plus a second, clinic-based option in Kissimmee.',
        'meta_title'       => 'General Surgery Rotations in Florida: ACGME Miami Site',
        'meta_description' => 'Our ACGME-accredited General Surgery rotation in Miami explained for IMGs, plus a second, clinic-based surgery option in Kissimmee, Florida.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/observership-vs-externship-vs-hands-on', '/wiki/specialties/general-surgery'],
        'category' => 'rotations',
        'date'     => '2026-07-30',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/fl-surgery-team.webp',
        'body'     => <<<'HTML'
            <p>Florida offers two General Surgery rotations, but one detail sets the Miami placement apart from every other rotation we offer: it takes place at an ACGME-accredited site. For a specialty as competitive as General Surgery, that accreditation is worth understanding in detail before you decide where to train.</p>

            <h2>Florida General Surgery Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>City</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-miami-surgery">Larkin Community Hospital</a></td><td>Miami</td><td>Inpatient + Surgical Centers</td><td>2</td><td>$3,400</td></tr>
                <tr><td><a href="/rotation-kissimmee-surgery">Kissimmee</a></td><td>Kissimmee</td><td>Clinic + Surgical Procedures</td><td>2</td><td>$3,200</td></tr>
              </tbody>
            </table>

            <h2>Why ACGME Accreditation Matters</h2>
            <p>ACGME (the Accreditation Council for Graduate Medical Education) accreditation is the standard that governs US residency programs themselves. Training at an ACGME-accredited site means you are learning inside the same institutional framework your future residency will run under, not adjacent to it. At <a href="/rotation-miami-surgery">Larkin Community Hospital</a>, with rounds also taking place at Hialeah Hospital, you round alongside Caribbean medical students who are themselves enrolled in accredited programs, inside a genuinely competitive clinical environment. That combination of accreditation and peer competition is difficult to find at a community clinic rotation.</p>

            <h2>What the Miami Rotation Looks Like</h2>
            <p>The 4-week placement spans both inpatient settings and surgical centers, with real OR observation built in. You will work directly with a General Surgeon affiliated with both hospitals, capped at 2 students, at $3,400. Beyond the clinical exposure itself, the networking opportunities at an ACGME-accredited program are a genuine advantage when it comes time to apply: attendings and residents you meet during this rotation are part of the same accredited pipeline you are trying to enter.</p>

            <h2>A Second Florida Option: Kissimmee</h2>
            <p>If your priority is a steadier, more predictable clinic pace rather than a teaching-hospital environment, the <a href="/rotation-kissimmee-surgery">Kissimmee rotation</a> runs a standard Monday to Friday, 9am to 5pm schedule, with pre- and post-operative evaluations, wound care, and suturing practice, plus OR observation. It is not ACGME-accredited, but it offers more consistent one-on-one time with a single surgeon, at a slightly lower price point of $3,200.</p>

            <h2>What Both Rotations Include</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital or clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If accreditation and networking access matter most for your General Surgery application, Miami is the clear choice. If you want steadier, more individualized clinic time and are less focused on the ACGME distinction, Kissimmee is worth a look. Both are strong options, and both are covered in more detail in our full <a href="/blog/general-surgery-rotations-for-imgs">General Surgery Rotations for IMGs guide</a> and our <a href="/blog/clinical-rotations-in-florida-for-imgs">Florida state guide</a>.</p>
            <p><strong>Deciding between Florida's two General Surgery rotations?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you weigh them.</p>
            HTML,
    ],
    [
        'slug'     => 'family-medicine-rotations-in-florida',
        'title'    => 'Family Medicine Rotations in Florida: Inpatient, Outpatient & Telemedicine Training',
        'excerpt'  => 'Most Family Medicine rotations are outpatient-only. Our two Florida placements are the exception, combining inpatient rounding, outpatient clinic, and telemedicine in a single 4-week rotation.',
        'meta_title'       => 'Family Medicine Rotations in Florida for IMGs',
        'meta_description' => 'Two Florida Family Medicine rotations for IMGs that combine inpatient rounding, outpatient clinic and telemedicine in a single 4-week placement.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/how-to-get-usce', '/wiki/specialties/family-medicine'],
        'category' => 'rotations',
        'date'     => '2026-07-31',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/fl-family-medicine-telemedicine.webp',
        'body'     => <<<'HTML'
            <p>Family Medicine training is usually clinic-bound. Our two Florida placements break that pattern, mixing inpatient hospital rounding into a specialty that most IMGs only ever experience in an outpatient setting. If you want your Family Medicine application to show hospital-based experience alongside clinic time, Florida is where to look.</p>

            <h2>Florida Family Medicine Rotations at a Glance</h2>
            <table>
              <thead>
                <tr><th>Rotation</th><th>City</th><th>Setting</th><th>Max Students</th><th>Price</th></tr>
              </thead>
              <tbody>
                <tr><td><a href="/rotation-larkin-family-medicine">Larkin Program Director</a></td><td>Hialeah</td><td>Inpatient + Outpatient + Telemedicine</td><td>6</td><td>$4,196</td></tr>
                <tr><td><a href="/rotation-keralty-family-medicine">Keralty Hospital Faculty</a></td><td>Miami</td><td>Inpatient + Outpatient</td><td>2</td><td>$3,800</td></tr>
              </tbody>
            </table>

            <h2>Larkin Community Hospital: The Full Spread</h2>
            <p>The <a href="/rotation-larkin-family-medicine">Larkin Community Hospital</a> rotation in Hialeah is run by the Family Medicine Program Director himself, and it is structured across three distinct components each week. Outpatient site visits happen 2 to 3 times a week, from 6:30am to around noon, where you practice writing notes, interpreting labs, and performing physical exams. Inpatient time follows a flexible-start model (6:30am, 1pm, or 7pm), seeing 1 to 3 patients per day in 6-hour blocks with full EMR access. And online didactic sessions run every Thursday from 4 to 5pm and Friday from noon to 5pm, deepening your clinical reasoning between clinical blocks. At $4,196, it accommodates up to 6 students and is the most structured, classroom-adjacent rotation on our entire roster.</p>

            <h2>Keralty Hospital: A Leaner Inpatient-Outpatient Mix</h2>
            <p>The <a href="/rotation-keralty-family-medicine">Keralty Hospital</a> rotation in Miami combines inpatient experience working alongside residents and faculty with outpatient clinic exposure, plus full EMR access throughout. Two conditions apply: USMLE Step 1 must be completed before you enroll, and documents are due 28 days before your start date. The letter of recommendation is also performance-based rather than guaranteed, if you round well, you earn it, along with a potential interview opportunity. At $3,800, capped at 2 students, rotations start on the first Monday of each month.</p>

            <h2>What Both Rotations Include</h2>
            <ul>
              <li>A personalized letter of recommendation on hospital letterhead (conditional on performance at Keralty)</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID (plus a USMLE Step 1 score report for Keralty)</li>
            </ul>

            <h2>How to Choose</h2>
            <p>If you want the most complete training experience, including formal didactics and telemedicine, Larkin is the more comprehensive option. If you have already passed Step 1 and want a leaner, more direct inpatient-outpatient mix with residents and faculty, Keralty is worth the earlier planning it requires. Both are covered further in our <a href="/blog/family-medicine-rotations-for-imgs">Family Medicine Rotations for IMGs guide</a> and our <a href="/blog/clinical-rotations-in-florida-for-imgs">Florida state guide</a>.</p>
            <p><strong>Trying to decide between Florida's two Family Medicine rotations?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you choose.</p>
            HTML,
    ],
    [
        'slug'     => 'pediatrics-rotations-in-maryland',
        'title'    => 'Pediatrics Rotations in Maryland: Hands-On Clinical Experience for IMGs',
        'excerpt'  => 'Our Baltimore pediatrics placement pairs you with an attending of 20-plus years for a genuinely hands-on, high-volume outpatient experience, at the lowest price of any pediatrics rotation we offer.',
        'meta_title'       => 'Pediatrics Rotations in Maryland: Hands-On for IMGs',
        'meta_description' => 'A hands-on, high-volume outpatient pediatrics rotation in Baltimore for IMGs, led by an attending with 20-plus years of experience. See who it suits.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/usce-costs', '/wiki/specialties/pediatrics'],
        'category' => 'rotations',
        'date'     => '2026-08-01',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/md-pediatrics-infant-exam.webp',
        'body'     => <<<'HTML'
            <p>Our Maryland pediatrics placement is a single, tightly focused rotation in Baltimore, and it is built around one idea: real hands-on volume, not passive observation. If you want to leave a pediatrics rotation having actually worked up patients yourself rather than watching from the corner of the room, this is the one to look at.</p>

            <h2>Quick Facts</h2>
            <ul>
              <li><strong>Location:</strong> Outpatient clinic, Baltimore, MD</li>
              <li><strong>Mentor:</strong> Attending physician with 20-plus years of experience</li>
              <li><strong>Patient volume:</strong> 10 to 15 patients per day</li>
              <li><strong>Schedule:</strong> Monday through Friday, 9am to 6pm</li>
              <li><strong>Max students:</strong> 1 per month</li>
              <li><strong>Price:</strong> $1,600</li>
            </ul>

            <h2>What "Hands-On" Actually Means Here</h2>
            <p>From day one, you get full EMR access, not a shadowing badge. Across a high patient volume of 10 to 15 kids a day, you will see well-child visits, sick-child visits, and pre-operative consults, giving you exposure to the full range of routine pediatric practice rather than a narrow slice of it. Case discussions built into the day cover differential diagnosis and developmental milestones in detail, so the volume comes with teaching attached, not just repetition.</p>

            <h2>The Lowest Price on Our Pediatrics Roster</h2>
            <p>At $1,600, this is the most affordable pediatrics placement we offer, and one of the most affordable rotations across our entire roster in any specialty. Combined with the high patient volume and full EMR access, it offers strong value if budget is a real constraint in your rotation planning. The required documentation is also simpler than most of our other placements: just an updated CV, with no separate immunization or transcript submission required.</p>

            <h2>Who This Rotation Is For</h2>
            <p>Because it is capped at 1 student per month, this rotation suits someone planning ahead rather than booking last-minute. It is a strong fit if you want to maximize raw patient contact hours on a limited budget, or if you are early in building your USCE and need broad, high-volume general pediatric exposure before narrowing into a subspecialty interest.</p>

            <h2>What's Included</h2>
            <ul>
              <li>A fully personalized letter of recommendation based on your performance</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Required documents: your most updated CV</li>
            </ul>

            <p>Curious how this compares to our other pediatrics placements? Read our full <a href="/blog/pediatrics-rotations-for-imgs-inpatient-vs-outpatient">Pediatrics Rotations for IMGs guide</a>, or browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Want to lock in a spot before the monthly cap fills?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll help you plan your timing.</p>
            HTML,
    ],
    [
        'slug'     => 'psychiatry-rotations-in-north-carolina',
        'title'    => 'Psychiatry Rotations in North Carolina: Training with UNC Chapel Hill Faculty',
        'excerpt'  => 'Our North Carolina psychiatry rotation puts you with a UNC Chapel Hill Associate Professor who spent 20-plus years as Clinical Director of the university counseling and psychological services.',
        'meta_title'       => 'Psychiatry Rotations in North Carolina: UNC Faculty',
        'meta_description' => 'A North Carolina psychiatry rotation for IMGs with a UNC Chapel Hill Associate Professor and former Clinical Director of university counseling services.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/turning-usce-into-a-letter', '/wiki/specialties/psychiatry'],
        'category' => 'rotations',
        'date'     => '2026-08-02',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/nc-psychiatry-counseling.webp',
        'body'     => <<<'HTML'
            <p>The University of North Carolina at Chapel Hill needs no introduction on a residency application, and our North Carolina rotation puts you directly inside its Department of Psychiatry. It is also, at $1,800, one of the most affordable placements on our entire roster relative to the seniority of the mentor teaching it.</p>

            <h2>Quick Facts</h2>
            <ul>
              <li><strong>Location:</strong> UNC Chapel Hill, Department of Psychiatry, Chapel Hill, NC</li>
              <li><strong>Mentor:</strong> Medical School Associate Professor, formerly 20-plus years as Clinical Director of UNC's counseling and psychological services</li>
              <li><strong>Setting:</strong> Outpatient clinic</li>
              <li><strong>Schedule:</strong> Monday through Friday, 9am to 4:30pm</li>
              <li><strong>Max students:</strong> 3, with monthly starts</li>
              <li><strong>Price:</strong> $1,800</li>
            </ul>

            <h2>Breadth Across Psychiatric Subspecialties</h2>
            <p>Most outpatient psychiatry rotations focus on one or two patient populations. This one is unusually broad: you will see emergency psychiatry, addiction medicine, precision medicine, and ecopsychology cases within a single 4-week placement, across a genuinely diverse patient population. For a student who has not yet settled on a psychiatric subspecialty, that range is valuable exposure you will not find at a smaller private clinic.</p>

            <h2>Why the Mentor's Background Matters</h2>
            <p>Your preceptor's two decades as Clinical Director of UNC's counseling and psychological services means they have supervised, taught, and evaluated students at scale, long before you arrive. That teaching experience tends to show up in how a rotation is run: more structured feedback, clearer expectations, and a letter of recommendation written by someone with a long track record of assessing trainees fairly.</p>

            <h2>Who This Rotation Is For</h2>
            <p>If you want a well-known academic medical center on your CV and a broad view of psychiatric subspecialties before you commit to one, this rotation is a strong fit, especially at this price point. If you already know you want a narrower, one-on-one focus in a specific subspecialty like geriatric psychiatry or child and adolescent care, our <a href="/rotation-ramapo-ridge-psychiatry">New Jersey</a> or <a href="/rotation-flourish-psychiatry">Houston</a> rotations may be a better match.</p>

            <h2>What's Included</h2>
            <ul>
              <li>A personalized letter of recommendation on clinic letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <p>See how this compares to our other psychiatry placements in our full <a href="/blog/psychiatry-clinical-rotations-for-imgs">Psychiatry Clinical Rotations for IMGs guide</a>, or browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Want to know if the UNC rotation fits your application?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll talk it through.</p>
            HTML,
    ],
    [
        'slug'     => 'internal-medicine-rotations-in-new-york-housing-included',
        'title'    => 'Internal Medicine Rotations in New York: Housing-Included Clinical Training',
        'excerpt'  => 'Our New York Internal Medicine rotation is one of the only placements on our roster with housing built into the price. Here is what that actually covers, and why it matters logistically.',
        'meta_title'       => 'Internal Medicine Rotations in New York With Housing',
        'meta_description' => 'A New York Internal Medicine rotation for IMGs with housing built into the price: what the housing covers and why it matters for logistics.',
        'wiki_links'       => ['/wiki/clinical-experience/usce-explained', '/wiki/clinical-experience/usce-costs', '/wiki/specialties/internal-medicine'],
        'category' => 'rotations',
        'date'     => '2026-08-03',
        'read'     => 5,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/ny-im-student-travel.webp',
        'body'     => <<<'HTML'
            <p>Arranging housing from another country, sight unseen, is one of the more stressful logistics an IMG has to sort out before starting a US rotation. Our New York Internal Medicine placement removes that step entirely: housing is built into the price, and it is one of the few rotations on our roster where that is true.</p>

            <h2>Quick Facts</h2>
            <ul>
              <li><strong>Location:</strong> St. Luke's Cornwall Hospital affiliated campus, Newburgh, NY</li>
              <li><strong>Setting:</strong> Combined inpatient and outpatient, 4 weeks</li>
              <li><strong>Housing:</strong> Included (dorm accommodation close to the hospital)</li>
              <li><strong>Extras:</strong> Occasional lunch provided by the mentor, occasional pickup and drop-off support</li>
              <li><strong>Max students:</strong> 2</li>
              <li><strong>Price:</strong> $4,150 (rotation plus housing)</li>
            </ul>

            <h2>What "Housing Included" Actually Covers</h2>
            <p>Instead of arranging a short-term rental or hotel on your own, you get dorm accommodation within close range of the hospital as part of the package. The mentor also occasionally provides lunch and pickup or drop-off support. For a student coming from overseas without a US bank account, credit history, or local contacts to help arrange short-term housing, that logistical certainty is worth as much as the clinical training itself.</p>

            <h2>An IMG-Friendly Hospital with a Track Record</h2>
            <p>St. Luke's Cornwall Hospital's affiliated campus has its own residency program, and the mentor here has prior rotators who went on to match. That is not a small detail: it means the environment is genuinely built around supporting visiting IMGs toward residency readiness, not simply tolerating them for a month. You will get 4 weeks of combined inpatient and outpatient exposure, in a supportive learning environment focused specifically on getting you to resident-level competence.</p>

            <h2>Who This Rotation Is For</h2>
            <p>This placement is a strong fit if you are applying Internal Medicine and want New York experience without the added stress of solving housing on your own, particularly if this is your first US clinical rotation. If you want a more intensive, sub-internship-style experience with a higher patient-management workload instead, compare it against our <a href="/rotation-south-texas">South Texas Sub-Internship</a> in our full <a href="/blog/internal-medicine-sub-internships-for-imgs">Internal Medicine Sub-Internships guide</a>.</p>

            <h2>What's Included</h2>
            <ul>
              <li>Housing (dorm accommodation close to the hospital)</li>
              <li>A personalized letter of recommendation on hospital letterhead</li>
              <li>A $500 deposit applied toward your total balance, due before your start date</li>
              <li>Standard required documents: updated CV, AAMC standardized immunization records, and your medical school transcript or ID</li>
            </ul>

            <p>Read more about this and our other New York placement in our <a href="/blog/clinical-rotations-in-new-york-for-imgs">New York state guide</a>, or browse every current placement on our <a href="/clinical-rotations">Clinical Rotations page</a>.</p>
            <p><strong>Want help planning your logistics around this rotation?</strong> <a href="https://team.manikmadaan.com/guidance-call/book" target="_blank" rel="noopener noreferrer">Book a free guidance call with USMLE Wise</a> and we'll walk you through it.</p>
            HTML,
    ],
    [
        'slug'     => '2026-match-by-the-numbers',
        'title'    => 'The 2026 Match by the Numbers: What Separates Matched from Unmatched Applicants',
        'excerpt'  => 'NRMP tracked 16,379 U.S. MD seniors through the 2026 Match on 13 measures, from Step 2 CK to AOA membership. Here is what actually separated the applicants who matched from the ones who did not.',
        'meta_title'       => '2026 Match by the Numbers: Matched vs Unmatched',
        'meta_description' => 'NRMP tracked U.S. MD seniors through the 2026 Match on 13 measures. See what separated matched from unmatched applicants, from Step 2 CK to AOA.',
        'wiki_links'       => ['/wiki/start-here/img-match-statistics', '/wiki/specialties/img-match-rates-by-specialty', '/wiki/interviews-match/how-the-match-algorithm-works'],
        'category' => 'match',
        'date'     => '2026-09-20',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/researcher-in-lab-computer.webp',
        'body'     => <<<'HTML'
            <p>Every year, NRMP publishes Charting Outcomes in the Match: a statistical profile of applicants who did and did not match to their preferred specialty. The 2026 edition, covering the Main Residency Match for U.S. MD seniors, tracked 16,379 consented applicants across 13 measures: everything from how many programs they ranked to whether they belonged to Alpha Omega Alpha.</p>
            <p>Most applicants never read the actual report. They hear secondhand that "research matters" or "you need a high Step 2 score," without ever seeing the numbers behind those claims. Here is the real data, and what it does and does not tell you.</p>

            <h2>The Headline Number: 86.1% Matched</h2>
            <p>Across all specialties, 86.1 percent of U.S. MD seniors matched to their preferred specialty in 2026. That figure swings enormously by specialty: from a high of 100 percent in Public Health and Preventive Medicine (a small, low-competition field) down to a low of 62.6 percent in Dermatology. In other words, roughly 1 in 3 MD seniors who ranked Dermatology first did not match into it.</p>

            <h2>The 13-Measure Scorecard</h2>
            <p>NRMP's Table 2 compares matched applicants (n=14,889) against those who did not match their preferred specialty (n=1,636) on every measure in the report, combined across all specialties:</p>
            <table>
              <thead>
                <tr><th>Measure</th><th>Matched</th><th>Not Matched</th></tr>
              </thead>
              <tbody>
                <tr><td>Median contiguous ranks (programs ranked in preferred specialty)</td><td>13.0</td><td>5.0</td></tr>
                <tr><td>Median distinct specialties ranked</td><td>1.0</td><td>1.0</td></tr>
                <tr><td>Median USMLE Step 2 CK score</td><td>253</td><td>244</td></tr>
                <tr><td>Median research experiences</td><td>4.0</td><td>5.0</td></tr>
                <tr><td>Median abstracts</td><td>2.0</td><td>2.0</td></tr>
                <tr><td>Median presentations</td><td>4.0</td><td>5.0</td></tr>
                <tr><td>Median publications</td><td>2.0</td><td>3.0</td></tr>
                <tr><td>Median work experiences</td><td>2.0</td><td>3.0</td></tr>
                <tr><td>Median volunteer experiences</td><td>5.0</td><td>5.0</td></tr>
                <tr><td>% AOA members</td><td>17.2%</td><td>9.0%</td></tr>
                <tr><td>% from a top-40 NIH-funded medical school</td><td>30.2%</td><td>25.4%</td></tr>
                <tr><td>% with a Ph.D.</td><td>4.2%</td><td>3.4%</td></tr>
                <tr><td>% with another graduate degree</td><td>18.9%</td><td>26.2%</td></tr>
              </tbody>
            </table>

            <h2>What Actually Separated Matched Applicants</h2>
            <p>NRMP's own summary of the 2026 data points to four consistent differentiators. Applicants who matched to their preferred specialty were more likely to:</p>
            <ul>
              <li><strong>Rank more programs in their preferred specialty.</strong> The gap here is the largest in the entire report: a median of 13 contiguous ranks for matched applicants versus 5 for those who did not match. We break this down specialty-by-specialty in <a href="/blog/how-many-programs-should-you-rank">How Many Residency Programs Should You Rank?</a></li>
              <li><strong>Score higher on Step 2 CK.</strong> A 9-point median gap (253 vs. 244) nationally, widening to 20 points in specialties like Emergency Medicine. Full specialty-by-specialty numbers are in our <a href="/blog/usmle-scores-explained-specialty-requirements">updated Step 2 CK breakdown</a>.</li>
              <li><strong>Be AOA members.</strong> 17.2 percent of matched applicants were AOA members versus 9.0 percent of those who did not match.</li>
              <li><strong>Have graduated from a top-40 NIH-funded medical school.</strong> 30.2 percent of matched applicants versus 25.4 percent of those who did not match: a real gap, but smaller than most applicants assume. We unpack what this does and does not mean in <a href="/blog/does-medical-school-matter-in-the-match">Does Your Medical School's Name Matter?</a></li>
            </ul>
            <p>Notice what is <em>not</em> in that list: research output. At the aggregate level, applicants who did <em>not</em> match actually had slightly higher medians for research experiences (5.0 vs. 4.0), presentations (5.0 vs. 4.0), and publications (3.0 vs. 2.0). That is not a typo, and it is not the whole story either. We explain why in <a href="/blog/does-research-matter-in-the-match">Does Research Actually Matter in the Match?</a>.</p>
            <p>NRMP itself is careful to note that these trends, "while informative, do not convey the full story." Course evaluations, letters of recommendation, and the Medical School Performance Evaluation (MSPE) all factor into Match outcomes and none of them show up in this data.</p>

            <h2>The Most Competitive Specialties in 2026</h2>
            <p>Two different lenses on "competitive" tell a consistent story. By MD-senior match rate (the percentage of MD seniors who ranked a specialty first and actually matched into it), the hardest specialties to match into in 2026 were:</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>MD Senior Match Rate</th><th>Applicants per Position (all applicant types)</th></tr>
              </thead>
              <tbody>
                <tr><td>Dermatology</td><td>62.6%</td><td>1.83</td></tr>
                <tr><td>Thoracic Surgery (Integrated)</td><td>64.0%</td><td>1.59</td></tr>
                <tr><td>Plastic Surgery (Integrated)</td><td>65.4%</td><td>1.77</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>69.1%</td><td>1.66</td></tr>
                <tr><td>Neurological Surgery</td><td>70.6%</td><td>1.71</td></tr>
                <tr><td>Otolaryngology</td><td>76.8%</td><td>1.44</td></tr>
                <tr><td>Surgery-General</td><td>80.3%</td><td>1.53</td></tr>
              </tbody>
            </table>
            <p>Both measures agree: Dermatology, the integrated surgical subspecialties (Thoracic, Plastic), and the core surgical subspecialties (Orthopaedics, Neurosurgery, ENT) sit at the top of the competitiveness ladder. At the other end, Family Medicine, Pediatrics, and Internal Medicine all posted MD-senior match rates above 97 percent.</p>

            <h2>How to Use This Data</h2>
            <p>Three practical takeaways, in order of how much control you actually have over them this cycle:</p>
            <ol>
              <li><strong>Rank list length is the single most actionable lever.</strong> It is the largest gap in the dataset, it is entirely within your control, and it costs nothing but application fees once you have already applied broadly.</li>
              <li><strong>Your Step 2 CK score is close to fixed once you have taken the exam</strong>, but if you have not sat for it yet, the specialty-by-specialty targets are worth planning around now rather than after the fact.</li>
              <li><strong>AOA membership and school pedigree are not things you can change this cycle.</strong> If you are not AOA and did not attend a top-40 NIH-funded school, the data says you are not alone: the majority of matched applicants in every specialty fall into that group too.</li>
            </ol>
            <p>If you are still finalizing your rank order list or deciding how broadly to apply, a strategy session that looks at your actual numbers against this year's data can save you from the two most common mistakes: ranking too narrow a list, or spreading signals too thin. <a href="/coaching">Explore USMLE Wise coaching →</a></p>
            HTML,
    ],
    [
        'slug'     => 'how-many-programs-should-you-rank',
        'title'    => 'How Many Residency Programs Should You Rank? What NRMP\'s 2026 Data Shows',
        'excerpt'  => 'Matched U.S. MD seniors ranked a median of 13 programs in their preferred specialty; those who did not match ranked 5. Here is the specialty-by-specialty breakdown and how to use it to build your own rank order list.',
        'meta_title'       => 'How Many Programs Should You Rank? NRMP 2026 Data',
        'meta_description' => 'How many residency programs should you rank? NRMP 2026 data by specialty shows how matched and unmatched applicants differed, and how to build your list.',
        'wiki_links'       => ['/wiki/interviews-match/rank-order-list-strategy', '/wiki/interviews-match/how-the-match-algorithm-works', '/wiki/application/how-many-programs-to-apply-to'],
        'category' => 'match',
        'date'     => '2026-09-24',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/team-young-specialist-doctors-vertical-crop.webp',
        'body'     => <<<'HTML'
            <p>"How many programs should I rank?" is one of the few Match questions NRMP's data answers almost directly. Every year, Charting Outcomes tracks what it calls <strong>contiguous ranks</strong>: the number of programs an applicant ranked in their preferred specialty before a program in a different specialty appeared anywhere on their rank order list. It is the cleanest available proxy for "how many programs in my specialty did I actually rank."</p>
            <p>The 2026 data, covering 16,379 U.S. MD seniors, makes the relationship between list length and Match success about as clear as this kind of data ever gets.</p>

            <h2>The Headline Gap</h2>
            <p>Across all specialties combined, U.S. MD seniors who matched to their preferred specialty ranked a median of <strong>13 programs</strong> within it. Those who did not match ranked a median of <strong>5</strong>. That is the single largest gap of any measure in the entire report: larger than the Step 2 CK gap, larger than the research-experience gap, larger than anything else NRMP tracks.</p>
            <p>NRMP's own language is direct about the implication: "applicants with longer rank order lists appear to have a higher likelihood of matching than those with shorter ones."</p>

            <h2>Contiguous Ranks by Specialty</h2>
            <p>The right number is not the same for every specialty. Here is the median number of contiguous ranks for matched vs. not-matched U.S. MD seniors, specialty by specialty (Q1 to Q3 shown in parentheses):</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>Matched Median (Q1 to Q3)</th><th>Not Matched Median (Q1 to Q3)</th></tr>
              </thead>
              <tbody>
                <tr><td>Vascular Surgery (Integrated)</td><td>21.0 (15.0 to 25.0)</td><td>6.5 (1.0 to 11.0)</td></tr>
                <tr><td>Radiation Oncology</td><td>16.0 (12.0 to 19.0)</td><td>too few to report</td></tr>
                <tr><td>Pediatrics</td><td>15.0 (12.0 to 18.0)</td><td>1.0 (1.0 to 2.0)</td></tr>
                <tr><td>Emergency Medicine</td><td>15.0 (12.0 to 18.0)</td><td>4.0 (3.0 to 6.0)</td></tr>
                <tr><td>Neurological Surgery</td><td>15.0 (12.0 to 18.0)</td><td>7.0 (5.0 to 9.0)</td></tr>
                <tr><td>Family Medicine</td><td>14.0 (10.0 to 17.0)</td><td>1.0 (1.0 to 3.0)</td></tr>
                <tr><td>Surgery-General</td><td>14.0 (10.0 to 17.0)</td><td>5.0 (3.0 to 8.0)</td></tr>
                <tr><td>Anesthesiology</td><td>13.0 (9.0 to 16.0)</td><td>5.0 (3.0 to 8.0)</td></tr>
                <tr><td>Physical Medicine and Rehabilitation</td><td>13.0 (9.0 to 17.0)</td><td>6.0 (3.0 to 8.0)</td></tr>
                <tr><td>Radiology-Diagnostic</td><td>13.0 (10.0 to 17.0)</td><td>2.0 (1.0 to 4.0)</td></tr>
                <tr><td>Internal Medicine</td><td>12.0 (9.0 to 15.0)</td><td>3.0 (2.0 to 5.0)</td></tr>
                <tr><td>Internal Medicine/Pediatrics</td><td>12.0 (7.0 to 16.0)</td><td>2.0 (1.0 to 4.0)</td></tr>
                <tr><td>Neurology</td><td>12.0 (9.0 to 15.0)</td><td>4.5 (3.0 to 6.0)</td></tr>
                <tr><td>Obstetrics and Gynecology</td><td>12.0 (9.0 to 14.0)</td><td>6.0 (4.0 to 9.0)</td></tr>
                <tr><td>Otolaryngology</td><td>12.0 (9.0 to 15.0)</td><td>7.0 (4.0 to 9.0)</td></tr>
                <tr><td>Pathology-Anatomic and Clinical</td><td>12.5 (9.0 to 17.0)</td><td>6.0 (2.0 to 9.0)</td></tr>
                <tr><td>Plastic Surgery (Integrated)</td><td>12.0 (9.0 to 15.0)</td><td>6.0 (4.0 to 8.0)</td></tr>
                <tr><td>Psychiatry</td><td>12.0 (8.0 to 15.0)</td><td>5.0 (3.0 to 8.0)</td></tr>
                <tr><td>Child Neurology</td><td>14.0 (11.0 to 17.0)</td><td>too few to report</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>10.0 (7.0 to 13.0)</td><td>6.0 (4.0 to 8.0)</td></tr>
                <tr><td>Dermatology</td><td>7.0 (5.0 to 10.0)</td><td>4.0 (2.0 to 5.0)</td></tr>
                <tr><td>Thoracic Surgery (Integrated)</td><td>7.0 (4.0 to 9.0)</td><td>3.0 (2.0 to 7.0)</td></tr>
                <tr><td>Interventional Radiology (Integrated)</td><td>3.0 (1.0 to 8.0)</td><td>1.0 (1.0 to 5.0)</td></tr>
              </tbody>
            </table>

            <h2>Why the Range Is So Wide</h2>
            <p>Vascular Surgery (Integrated) sits at one extreme: matched applicants ranked a median of 21 programs, and even that only got them to a 85.7 percent match rate on a small applicant pool. Interventional Radiology sits at the other: matched applicants ranked a median of just 3 programs. The difference is not about how "hard" each specialty is to match into in the abstract: it comes down to how many programs even exist. There are only a handful of Vascular Surgery and Interventional Radiology programs nationally, so there is a hard ceiling on how long any applicant's list in that specialty can possibly be, regardless of strategy.</p>
            <p>The practical lesson: do not import a "rank at least 15 programs" rule of thumb into a specialty that only has 20 programs in the country. Check how many programs actually exist in your specialty, and use the matched-applicant median above as your real target.</p>

            <h2>What "Contiguous Ranks" Does and Doesn't Capture</h2>
            <p>One definitional note that changes how you should read this data: contiguous ranks count programs in your <strong>preferred specialty only</strong>, stopping the count the moment a different specialty appears anywhere on the list. If you ranked 10 Internal Medicine programs, then one Family Medicine backup program, then five more Internal Medicine programs further down, your contiguous rank count is 10, not 15. This measure rewards applicants who front-load their list with their actual first choice rather than interleaving backup specialties early.</p>
            <p>It also is not the same as <em>total</em> applications submitted through ERAS. Plenty of matched applicants applied to far more programs than they ultimately ranked: interviews, waitlists, and program fit all thin that number down before Rank Order List Certification Deadline. Contiguous ranks measure the end of that funnel, not the start of it.</p>

            <h2>How to Use This When Building Your List</h2>
            <ul>
              <li><strong>Find your specialty's row above</strong> and treat the matched-applicant median as a floor, not a ceiling. If you are already at or below the not-matched median for your specialty, that is a signal to broaden your program list before certification, not after.</li>
              <li><strong>Check program count before panicking about a low number.</strong> A list of 6 programs looks short next to Vascular Surgery's median of 21, but it is a strong list in Interventional Radiology, where the matched median is 3.</li>
              <li><strong>Pair list length with your Step 2 CK position.</strong> If your score sits below your specialty's matched median (see our <a href="/blog/usmle-scores-explained-specialty-requirements">specialty-by-specialty Step 2 CK breakdown</a>), ranking more broadly is one of the few levers you still fully control heading into certification.</li>
            </ul>
            <p>Not sure whether your current list is long enough, or whether it is too concentrated in reach programs? A signaling and rank-list strategy session can pressure-test your list against this year's data before certification closes. <a href="/coaching">Explore USMLE Wise coaching →</a></p>
            HTML,
    ],
    [
        'slug'     => 'does-research-matter-in-the-match',
        'title'    => 'Does Research Actually Matter in the Match? What the 2026 Data Shows',
        'excerpt'  => 'Nationally, applicants who did not match actually had slightly more research experiences than those who did. The real pattern is more specific than "more research is better": here is what the data actually supports.',
        'meta_title'       => 'Does Research Matter in the Match? What 2026 Data Shows',
        'meta_description' => 'Does research help you match? NRMP 2026 data shows a more specific pattern than "more is better". See what the evidence supports and what it does not.',
        'wiki_links'       => ['/wiki/research/why-research-matters-for-imgs', '/wiki/research/how-programs-view-research', '/wiki/application/research-on-your-application'],
        'category' => 'research',
        'date'     => '2026-09-27',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/pexels-tara-winstead-7722791.webp',
        'body'     => <<<'HTML'
            <p>If you have spent any time on residency applicant forums, you have heard some version of: "you need research to match into a competitive specialty." NRMP's 2026 Charting Outcomes data lets us actually test that claim, measure by measure, specialty by specialty, and the honest answer is more specific than the forum wisdom suggests.</p>
            <p>One methodology note before the numbers: starting with the 2026 report, NRMP separated what used to be a single combined "scholarly activity" item into three distinct measures: abstracts, presentations, and publications, plus a fourth measure for research experiences generally. That is a meaningfully more precise dataset than prior years, and it's what makes this breakdown possible.</p>

            <h2>The Counterintuitive Headline</h2>
            <p>Across all specialties combined (n=14,889 matched, n=1,636 not matched), the aggregate numbers run <em>against</em> the conventional wisdom:</p>
            <table>
              <thead>
                <tr><th>Measure</th><th>Matched (Median)</th><th>Not Matched (Median)</th></tr>
              </thead>
              <tbody>
                <tr><td>Research experiences</td><td>4.0</td><td>5.0</td></tr>
                <tr><td>Abstracts</td><td>2.0</td><td>2.0</td></tr>
                <tr><td>Presentations</td><td>4.0</td><td>5.0</td></tr>
                <tr><td>Publications</td><td>2.0</td><td>3.0</td></tr>
              </tbody>
            </table>
            <p>Taken at face value, that table says not-matched applicants out-published matched ones. That is real data, not a typo, but it is also a textbook example of why aggregate statistics can mislead. The explanation is a composition effect: applicants who do not match are disproportionately concentrated in the handful of ultra-competitive, research-saturated specialties (Dermatology, Neurological Surgery, Plastic Surgery) where <em>everyone</em> in the pool, matched or not, has enormous research output. That pulls the "not matched" aggregate upward even though, within most individual specialties, the opposite relationship holds.</p>

            <h2>What the Specialty-Level Data Actually Shows</h2>
            <p>Looking within individual specialties tells a cleaner story. Here is matched vs. not-matched medians across nine specialties spanning primary care to the most research-intensive surgical subspecialties:</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>Research Exp. (M / NM)</th><th>Abstracts (M / NM)</th><th>Presentations (M / NM)</th><th>Publications (M / NM)</th></tr>
              </thead>
              <tbody>
                <tr><td>Internal Medicine</td><td>4.0 / 3.0</td><td>2.0 / 1.0</td><td>4.0 / 3.0</td><td>2.0 / 2.0</td></tr>
                <tr><td>Anesthesiology</td><td>5.0 / 4.0</td><td>2.0 / 2.0</td><td>4.0 / 3.0</td><td>2.0 / 1.0</td></tr>
                <tr><td>Psychiatry</td><td>4.0 / 3.0</td><td>1.0 / 1.0</td><td>3.0 / 2.0</td><td>2.0 / 1.0</td></tr>
                <tr><td>Emergency Medicine</td><td>3.0 / 3.0</td><td>1.0 / 1.0</td><td>3.0 / 2.0</td><td>1.0 / 1.0</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>7.5 / 7.0</td><td>5.0 / 4.0</td><td>11.0 / 8.0</td><td>7.0 / 5.0</td></tr>
                <tr><td>Neurological Surgery</td><td>6.0 / 6.0</td><td>9.0 / 7.5</td><td>11.0 / 11.0</td><td>12.5 / 9.0</td></tr>
                <tr><td>Plastic Surgery (Integrated)</td><td>6.0 / 7.0</td><td>6.0 / 6.0</td><td>20.0 / 14.5</td><td>10.0 / 9.0</td></tr>
                <tr><td>Dermatology</td><td>7.0 / 8.0</td><td>4.0 / 4.0</td><td>12.0 / 9.0</td><td>9.0 / 6.0</td></tr>
              </tbody>
            </table>
            <p>(M = matched, NM = not matched. Family Medicine is excluded from this table: its not-matched group was only 11 applicants, too small to read any pattern into.)</p>

            <h2>The Real Pattern: Output Beats Volume</h2>
            <p>Across these eight specialties, raw "research experiences" is the <em>weakest</em> and least consistent differentiator: it ties or even runs slightly higher for not-matched applicants in three of the eight, including both Dermatology and Plastic Surgery. But <strong>presentations and publications</strong> (the measures that require you to actually finish something, not just join a lab) favor matched applicants in the large majority of specialties, including every surgical subspecialty in this table.</p>
            <p>The practical reading: once you are in a competitive applicant pool, simply accumulating research "experiences" stops differentiating you: everyone around you has plenty of those too. What separates matched from not-matched applicants within that pool is whether those experiences turned into finished output: an abstract that got presented, a manuscript that got published. Starting five projects you never finish is weaker than finishing two.</p>

            <h2>A Caveat Worth Taking Seriously</h2>
            <p>None of this is causal. NRMP's data cannot tell you whether strong research output <em>causes</em> a match, or whether the kind of applicant who finishes publications also tends to be stronger across the board (clinical grades, letters, interview performance) in ways this dataset does not capture. NRMP's own introduction to the report makes the same point: these trends "do not convey the full story," and course evaluations, letters of recommendation, and the MSPE all factor into outcomes without appearing anywhere in this data.</p>

            <h2>What This Means for Your Application</h2>
            <ul>
              <li><strong>If you are early in medical school and specialty-undecided:</strong> prioritize finishing projects over starting new ones. A completed abstract beats three half-finished chart reviews.</li>
              <li><strong>If you are applying to a research-saturated specialty</strong> (Dermatology, Plastic Surgery, Neurological Surgery): assume research output alone will not differentiate you from the rest of the pool. It is necessary to be competitive, not sufficient: your rank list length and Step 2 CK score are doing more of the differentiating work (see our <a href="/blog/2026-match-by-the-numbers">full breakdown of the 2026 Match data</a>).</li>
              <li><strong>If you are applying to a less research-intensive specialty</strong> (Internal Medicine, Psychiatry, Emergency Medicine): even modest, completed research output appears to correlate with better outcomes, and the bar to stand out is much lower.</li>
            </ul>
            <p>Figuring out where to put research on your actual application once you have it? Our guide on <a href="/blog/where-to-put-your-research-on-eras">where to put your research on ERAS</a> covers exactly how MyERAS's Scholarly Work section works, entry type by entry type.</p>
            HTML,
    ],
    [
        'slug'     => 'does-medical-school-matter-in-the-match',
        'title'    => 'Does Your Medical School\'s Name Matter? AOA, Top-40 Funding, and Match Outcomes',
        'excerpt'  => 'Even in Plastic Surgery, the most "pedigree-heavy" specialty in the 2026 data, 55% of matched applicants did not attend a top-40 NIH-funded school. Here is what AOA membership and school funding actually predict, and what they don\'t.',
        'meta_title'       => 'Does Your Medical School Matter in the Match? 2026 Data',
        'meta_description' => 'Does your medical school matter for the Match? See what 2026 NRMP data shows about AOA membership and top-40 NIH-funded schools, even in Plastic Surgery.',
        'wiki_links'       => ['/wiki/application/program-screening-filters', '/wiki/application/identifying-img-friendly-programs', '/wiki/start-here/img-match-statistics'],
        'category' => 'match',
        'date'     => '2026-09-29',
        'read'     => 7,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/frustrated.webp',
        'body'     => <<<'HTML'
            <p>Every applicant who did not attend a "big name" medical school has had the same thought while building their rank list: <em>am I even competitive without the brand name?</em> NRMP's 2026 Charting Outcomes data gives a real answer, using two measures that function as school-pedigree proxies: AOA (Alpha Omega Alpha) membership and graduation from one of the 40 U.S. medical schools with the highest NIH funding.</p>

            <h2>The Aggregate Gap Is Real, But Smaller Than You'd Guess</h2>
            <p>Across all specialties, 17.2 percent of matched U.S. MD seniors were AOA members, versus 9.0 percent of those who did not match. For top-40 NIH-funded school graduates, the gap was 30.2 percent matched versus 25.4 percent not matched. Both gaps point the same direction NRMP's summary describes: matched applicants were somewhat more likely to hold these credentials. Neither gap is small. But neither one comes close to being the dividing line either.</p>

            <h2>Specialty by Specialty: AOA and Top-40 School Rates</h2>
            <table>
              <thead>
                <tr><th>Specialty</th><th>AOA % (Matched / Not Matched)</th><th>Top-40 NIH School % (Matched / Not Matched)</th></tr>
              </thead>
              <tbody>
                <tr><td>Plastic Surgery (Integrated)</td><td>35.2% / 12.2%</td><td>44.7% / 39.0%</td></tr>
                <tr><td>Dermatology</td><td>35.1% / 21.0%</td><td>41.3% / 29.8%</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>34.9% / 14.3%</td><td>33.0% / 23.7%</td></tr>
                <tr><td>Neurological Surgery</td><td>23.4% / 9.7%</td><td>43.2% / 29.2%</td></tr>
                <tr><td>Anesthesiology</td><td>18.6% / 0.0%</td><td>32.2% / 25.7%</td></tr>
                <tr><td>Internal Medicine</td><td>16.1% / 1.2%</td><td>31.1% / 20.2%</td></tr>
                <tr><td>Psychiatry</td><td>7.8% / 2.7%</td><td>32.2% / 23.0%</td></tr>
                <tr><td>Emergency Medicine</td><td>11.1% / 4.9%</td><td>26.2% / 19.5%</td></tr>
                <tr><td>Family Medicine</td><td>6.4% / 0.0%</td><td>25.2% / 27.3%</td></tr>
              </tbody>
            </table>
            <p>A pattern emerges fast: AOA rates track almost perfectly with how competitive a specialty is overall: highest in Plastic Surgery, Dermatology, and Orthopaedic Surgery, lowest in Family Medicine and Psychiatry. Top-40 NIH funding follows a looser version of the same pattern, with one exception: Family Medicine is the only specialty in this table where not-matched applicants had a <em>higher</em> top-40 school rate than matched ones (27.3% vs. 25.2%), a reminder that in less research-driven specialties, school funding stops being predictive at all.</p>

            <h2>The Number That Should Actually Reassure You</h2>
            <p>Flip the AOA and top-40 percentages around and a different story appears. In Plastic Surgery (the single most "pedigree-leaning" specialty in this dataset), <strong>64.8 percent of matched applicants were not AOA members</strong>, and <strong>55.3 percent did not graduate from a top-40 NIH-funded school</strong>. In Dermatology, 64.9 percent of matched applicants were not AOA, and 58.7 percent were not from a top-40 school. Even at the most competitive end of the spectrum, the clear majority of people who matched did not hold either credential.</p>
            <p>If you are neither AOA nor a graduate of a top-40 NIH-funded program, the data says you are not an exception: you are the norm, in every single specialty this report tracks.</p>

            <h2>One More Data Point: Extra Degrees Don't Reliably Help</h2>
            <p>It's worth separating AOA and top-40 school status from a third credential some applicants chase: a second graduate degree (MPH, MBA, MS, and similar, excluding Ph.D.). The 2026 data does not support this as a differentiator: if anything, the relationship often runs backward. Nationally, 18.9 percent of matched applicants held another graduate degree versus 26.2 percent of those who did not match. The same reversal shows up within individual specialties:</p>
            <table>
              <thead>
                <tr><th>Specialty</th><th>Other Graduate Degree % (Matched / Not Matched)</th></tr>
              </thead>
              <tbody>
                <tr><td>Emergency Medicine</td><td>18.2% / 48.6%</td></tr>
                <tr><td>Family Medicine</td><td>17.7% / 40.0%</td></tr>
                <tr><td>Plastic Surgery (Integrated)</td><td>18.4% / 35.2%</td></tr>
                <tr><td>Neurological Surgery</td><td>30.7% / 42.2%</td></tr>
                <tr><td>Internal Medicine</td><td>17.8% / 28.6%</td></tr>
              </tbody>
            </table>
            <p>This almost certainly is not a case of extra degrees hurting anyone directly: it more likely reflects that applicants add a second degree after an earlier setback, or pursue one alongside a weaker overall application. Either way, the data gives no support to the idea that stacking credentials compensates for other gaps. A Ph.D. shows a modestly positive association in most specialties (unlike other graduate degrees); a second master's degree largely does not.</p>

            <h2>What to Actually Do With This</h2>
            <ul>
              <li><strong>Do not let a non-top-40 school or missed AOA induction talk you out of a competitive specialty.</strong> The majority of matched applicants in every specialty in this report lack both.</li>
              <li><strong>Do not add a second master's degree purely as a credential play.</strong> The data gives no indication it correlates with better outcomes: spend that time on your Step 2 CK score or your rank list instead.</li>
              <li><strong>Remember what this data cannot see.</strong> NRMP is explicit that course evaluations, letters of recommendation, and the Medical School Performance Evaluation all factor into outcomes, and none of them show up in this report. A strong MSPE from a lesser-known school can do work that no NIH funding ranking captures.</li>
            </ul>
            <p>For the full picture of what did and did not separate matched from not-matched applicants in 2026, see <a href="/blog/2026-match-by-the-numbers">The 2026 Match by the Numbers</a>. If your application is strong on paper but you're unsure how to position a non-traditional background, a strategy session can help you build a rank list and signaling plan around your actual strengths. <a href="/coaching">Explore USMLE Wise coaching →</a></p>
            HTML,
    ],
    [
        'slug'     => 'work-volunteer-experience-match',
        'title'    => 'Work and Volunteer Experience: Do They Actually Move the Needle in the Match?',
        'excerpt'  => 'Nationally, applicants who did not match reported more work and volunteer experiences than those who did. Here is why piling up extracurriculars is probably the lowest-leverage way to spend your remaining application time.',
        'meta_title'       => 'Work and Volunteer Experience in the Match: Do They Help?',
        'meta_description' => 'Do work and volunteer experiences help you match? NRMP 2026 data suggests piling up extracurriculars is a low-leverage use of your application time.',
        'wiki_links'       => ['/wiki/application/eras-experiences-section', '/wiki/application/myeras-walkthrough'],
        'category' => 'match',
        'date'     => '2026-10-01',
        'read'     => 6,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/fotos-CCDMI3dfnIo-unsplash.webp',
        'body'     => <<<'HTML'
            <p>Medical students are told, constantly, to "build a well-rounded application." Shadowing, volunteering, part-time research-adjacent jobs, committee memberships: the implicit promise is that more extracurricular activity adds up to a stronger candidate. NRMP's 2026 Charting Outcomes data gives us a way to check that promise against actual outcomes, and the result is the flattest, least supportive relationship in the entire report.</p>

            <h2>The National Numbers</h2>
            <p>Across all specialties combined, matched U.S. MD seniors reported a median of <strong>2.0 work experiences</strong> and <strong>5.0 volunteer experiences</strong>. Applicants who did not match their preferred specialty actually reported slightly <em>more</em> of both: a median of <strong>3.0 work experiences</strong> and the same <strong>5.0 volunteer experiences</strong>. Unlike Step 2 CK or rank list length, where matched applicants consistently come out ahead, these two measures run flat or in reverse.</p>

            <h2>The Pattern Holds Across Specialties</h2>
            <table>
              <thead>
                <tr><th>Specialty</th><th>Work Experiences (Matched / Not Matched)</th><th>Volunteer Experiences (Matched / Not Matched)</th></tr>
              </thead>
              <tbody>
                <tr><td>Anesthesiology</td><td>2.0 / 3.0</td><td>5.0 / 6.0</td></tr>
                <tr><td>Dermatology</td><td>2.0 / 2.0</td><td>6.0 / 6.0</td></tr>
                <tr><td>Emergency Medicine</td><td>3.0 / 3.5</td><td>5.0 / 6.0</td></tr>
                <tr><td>Internal Medicine</td><td>2.0 / 2.0</td><td>5.0 / 4.0</td></tr>
                <tr><td>Neurological Surgery</td><td>2.0 / 2.0</td><td>4.0 / 5.0</td></tr>
                <tr><td>Orthopaedic Surgery</td><td>3.0 / 3.0</td><td>5.0 / 5.0</td></tr>
                <tr><td>Plastic Surgery (Integrated)</td><td>3.0 / 4.0</td><td>5.0 / 6.0</td></tr>
                <tr><td>Psychiatry</td><td>2.0 / 3.0</td><td>5.0 / 5.0</td></tr>
              </tbody>
            </table>
            <p>Of the eight specialties above, not one shows matched applicants with a meaningfully higher median on either measure. Internal Medicine is the closest thing to an exception (matched applicants reported one more volunteer experience, 5.0 vs. 4.0), and even that gap is small relative to the Step 2 CK or rank-list gaps covered in our other 2026 Match breakdowns.</p>

            <h2>Why This Is Probably Not What It Looks Like</h2>
            <p>This does not mean volunteering or working is bad for your application, and it is not evidence that program directors penalize these experiences. The more likely explanation is that work and volunteer experiences are nearly universal (almost every applicant in every specialty has a handful of them), so the raw count stops carrying useful information. When virtually everyone has 2 to 5 of something, that count cannot be what's separating matched from not-matched applicants, even if having some baseline level matters for every single person in the pool.</p>
            <p>Compare this to research output (covered in <a href="/blog/does-research-matter-in-the-match">our companion piece on research and the Match</a>), where completed presentations and publications showed a real, consistent gap favoring matched applicants in most specialties. Work and volunteer experiences do not show that pattern anywhere in this dataset.</p>

            <h2>The Opportunity Cost Argument</h2>
            <p>Here is the actual, practical implication. Every hour spent accumulating a sixth or seventh volunteer entry is an hour not spent on the two measures that showed the largest, most consistent gaps in the 2026 data:</p>
            <ul>
              <li><strong>Rank list breadth</strong>: the single largest gap in the entire report (13 vs. 5 median contiguous ranks). See <a href="/blog/how-many-programs-should-you-rank">how many programs you should actually rank</a>.</li>
              <li><strong>Step 2 CK score</strong>: a 9-point national median gap that widens to 20 points in some specialties. See our <a href="/blog/usmle-scores-explained-specialty-requirements">specialty-by-specialty score targets</a>.</li>
            </ul>
            <p>If you already have 3 to 5 solid work and volunteer entries and are debating whether to add a sixth versus spending that time on a dedicated Step 2 CK study block or researching additional programs to rank, the 2026 data suggests the second option is the better use of your time.</p>

            <h2>What This Doesn't Mean</h2>
            <p>Do not read this as "stop volunteering." Having some meaningful work and volunteer experience is close to universal among applicants, which itself suggests a baseline level is expected. The data simply does not support the belief that piling on more of either, past that baseline, differentiates your application. Quality, depth, and what you can speak to meaningfully in an interview almost certainly matter more than the raw count: this dataset just cannot measure quality, only quantity.</p>
            <p>For the full picture of what the 2026 data says actually separates matched from not-matched applicants, start with <a href="/blog/2026-match-by-the-numbers">The 2026 Match by the Numbers</a>.</p>
            HTML,
    ],
    [
        'slug'     => 'matching-into-dermatology-2026-data',
        'title'    => 'Matching Into Dermatology in 2026: The Real Numbers Behind Step 2 CK, Research, and Rank Lists',
        'excerpt'  => 'Dermatology had the lowest MD-senior match rate of any specialty in the 2026 Charting Outcomes report: 62.6%. Here is the complete, verified data profile: Step 2 CK, contiguous ranks, research output, and AOA rates, matched vs. not matched.',
        'meta_title'       => 'Matching Into Dermatology 2026: Step 2 CK, Research, Ranks',
        'meta_description' => 'Dermatology 2026 match data: Step 2 CK, contiguous ranks, research output and AOA rates for matched versus unmatched applicants, from NRMP data.',
        'wiki_links'       => ['/wiki/specialties/img-match-rates-by-specialty', '/wiki/specialties/choosing-a-specialty', '/wiki/specialties/backup-specialties'],
        'category' => 'match',
        'date'     => '2026-10-03',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/national-cancer-institute-NFvdKIhxYlU-unsplash.webp',
        'body'     => <<<'HTML'
            <p>Of every specialty tracked in NRMP's 2026 Charting Outcomes report, Dermatology had the lowest match rate for U.S. MD seniors: <strong>62.6 percent</strong>. Of the 727 MD seniors who ranked Dermatology as their preferred specialty, 455 matched into it and 272 did not. That is roughly 1 in 3 applicants who did not get their first choice, the toughest odds of any specialty in the entire dataset.</p>
            <p>None of that means Dermatology is unmatchable. It means the margin for a weak application is the thinnest of any specialty. Here is the complete, verified 2026 data profile, straight from NRMP's Dermatology chapter (Table DM-1) and the full-report Step 2 CK and contiguous-rank tables.</p>

            <h2>The Full Picture: Matched vs. Not Matched</h2>
            <table>
              <thead>
                <tr><th>Measure</th><th>Matched (n=356)</th><th>Not Matched (n=181)</th></tr>
              </thead>
              <tbody>
                <tr><td>Median contiguous ranks</td><td>7.0</td><td>4.0</td></tr>
                <tr><td>Median distinct specialties ranked</td><td>3.0</td><td>2.0</td></tr>
                <tr><td>Median USMLE Step 2 CK score</td><td>258</td><td>252</td></tr>
                <tr><td>Median research experiences</td><td>7.0</td><td>8.0</td></tr>
                <tr><td>Median abstracts</td><td>4.0</td><td>4.0</td></tr>
                <tr><td>Median presentations</td><td>12.0</td><td>9.0</td></tr>
                <tr><td>Median publications</td><td>9.0</td><td>6.0</td></tr>
                <tr><td>Median work experiences</td><td>2.0</td><td>2.0</td></tr>
                <tr><td>Median volunteer experiences</td><td>6.0</td><td>6.0</td></tr>
                <tr><td>% AOA members</td><td>35.1%</td><td>21.0%</td></tr>
                <tr><td>% from a top-40 NIH-funded medical school</td><td>41.3%</td><td>29.8%</td></tr>
                <tr><td>% with a Ph.D.</td><td>7.7%</td><td>1.9%</td></tr>
                <tr><td>% with another graduate degree</td><td>17.4%</td><td>19.3%</td></tr>
              </tbody>
            </table>

            <h2>Step 2 CK: A 6-Point Gap, With a Wide Spread</h2>
            <p>Matched applicants scored a median of 258 (Q1 251, Q3 266, range 221 to 285). Not-matched applicants scored a median of 252 (Q1 239, Q3 259, range 218 to 281). The gap is real but narrower than in some other competitive specialties, and the ranges overlap heavily. Plenty of applicants matched with scores in the low 250s, and plenty with scores above 260 did not match. Score alone is not the deciding factor here; it is a threshold you need to clear, not a ranking you need to win outright.</p>

            <h2>Rank List Length: Shorter Than You'd Expect, Still Decisive</h2>
            <p>Matched Dermatology applicants ranked a median of just 7 contiguous programs, far shorter than the 13-program national median across all specialties, and shorter than most other competitive surgical subspecialties. That is simply a function of how few Dermatology programs exist nationally. But the relative gap still matters: not-matched applicants ranked a median of only 4, nearly half as many. If your list is sitting at 4 or 5 Dermatology programs, the 2026 data says that is squarely in not-matched territory, not matched territory.</p>
            <p>One more detail worth noting: matched applicants ranked a median of 3 distinct specialties overall, versus 2 for those who did not match. Having a genuine backup specialty on your rank order list (not just a long Dermatology list) was more common among applicants who successfully matched.</p>

            <h2>Research: Volume Doesn't Differentiate, Output Does</h2>
            <p>This is the most counterintuitive line in Dermatology's data, and it's worth sitting with. Not-matched applicants actually reported <em>more</em> raw research experiences (median 8.0 vs. 7.0) and tied on abstracts (4.0 vs. 4.0). But matched applicants had meaningfully more presentations (12.0 vs. 9.0) and more publications (9.0 vs. 6.0, a 50 percent difference in medians).</p>
            <p>The pattern matches what we found across the broader 2026 dataset in <a href="/blog/does-research-matter-in-the-match">our research-and-the-Match breakdown</a>: in a research-saturated specialty like Dermatology, simply joining more projects does not differentiate you: essentially every applicant in the pool has done that. What separates matched from not-matched applicants is whether those projects turned into finished, citable output.</p>

            <h2>AOA and School Funding: Real Signal, Still a Minority</h2>
            <p>Dermatology has one of the highest AOA rates of any specialty in the report: 35.1 percent of matched applicants were AOA members, and 41.3 percent graduated from a top-40 NIH-funded medical school. Those are the largest such gaps you'll find anywhere in the 2026 data (21.0% and 29.8% respectively among not-matched applicants).</p>
            <p>But flip the numbers around: <strong>64.9 percent of matched Dermatology applicants were not AOA members</strong>, and <strong>58.7 percent did not attend a top-40 NIH-funded school</strong>. Even in the specialty where these credentials matter most, most successful applicants had neither. For more on how this plays out across specialties, see <a href="/blog/does-medical-school-matter-in-the-match">Does Your Medical School's Name Matter?</a></p>

            <h2>Building a Realistic Dermatology Application</h2>
            <ul>
              <li><strong>Treat 258 as your Step 2 CK target</strong>, not a hard cutoff, but know that 252 (the not-matched median) is where margin for error starts disappearing.</li>
              <li><strong>Rank broadly within Dermatology and have a real backup specialty on your list.</strong> A median of 7 contiguous Dermatology ranks plus a genuine second-specialty plan outperformed shorter, single-specialty lists in this data.</li>
              <li><strong>Finish what you start.</strong> A smaller number of completed, published projects beat a larger number of in-progress "experiences" in this dataset.</li>
              <li><strong>Do not count yourself out for lacking AOA or a top-40 school.</strong> Nearly two-thirds of matched applicants had neither.</li>
            </ul>
            <p>Dermatology's low match rate means there is less room for an unfocused strategy than in almost any other field. If you want a rank list, signaling plan, and Step 2 CK target built around your actual numbers against this year's data, <a href="/coaching">explore USMLE Wise coaching →</a></p>
            HTML,
    ],
    [
        'slug'     => 'matching-into-orthopaedic-surgery-2026-data',
        'title'    => 'Matching Into Orthopaedic Surgery in 2026: The Real Numbers Behind Step 2 CK, Research, and Rank Lists',
        'excerpt'  => 'Orthopaedic Surgery MD seniors matched at a 69.1% rate in 2026, and it is the rare specialty where every research measure, not just completed output, favored matched applicants. Here is the full verified data profile.',
        'meta_title'       => 'Matching Into Orthopaedic Surgery 2026: The Real Numbers',
        'meta_description' => 'Orthopaedic Surgery 2026 match data: Step 2 CK, rank lists, research and AOA rates for matched versus unmatched MD seniors, from NRMP Charting Outcomes.',
        'wiki_links'       => ['/wiki/specialties/img-match-rates-by-specialty', '/wiki/specialties/choosing-a-specialty', '/wiki/application/applying-to-multiple-specialties'],
        'category' => 'match',
        'date'     => '2026-10-05',
        'read'     => 8,
        'author'   => 'USMLE Wise Team',
        'featured' => false,
        'image'    => '/assets/Photos/general-surgery-operating-room.webp',
        'body'     => <<<'HTML'
            <p>Orthopaedic Surgery offered 963 positions in the 2026 Main Residency Match and drew 1,598 total applicants, a 1.66 applicant-to-position ratio, among the tightest in the report. Of the 1,108 U.S. MD seniors who ranked it as their preferred specialty, 765 matched and 343 did not, for a <strong>69.1 percent</strong> MD-senior match rate.</p>
            <p>Here is the complete, verified 2026 data profile for Orthopaedic Surgery, straight from NRMP's chapter table (ORS-1) and the full-report Step 2 CK and contiguous-rank tables.</p>

            <h2>The Full Picture: Matched vs. Not Matched</h2>
            <table>
              <thead>
                <tr><th>Measure</th><th>Matched (n=628)</th><th>Not Matched (n=245)</th></tr>
              </thead>
              <tbody>
                <tr><td>Median contiguous ranks</td><td>10.0</td><td>6.0</td></tr>
                <tr><td>Median distinct specialties ranked</td><td>1.0</td><td>1.0</td></tr>
                <tr><td>Median USMLE Step 2 CK score</td><td>259</td><td>251</td></tr>
                <tr><td>Median research experiences</td><td>7.5</td><td>7.0</td></tr>
                <tr><td>Median abstracts</td><td>5.0</td><td>4.0</td></tr>
                <tr><td>Median presentations</td><td>11.0</td><td>8.0</td></tr>
                <tr><td>Median publications</td><td>7.0</td><td>5.0</td></tr>
                <tr><td>Median work experiences</td><td>3.0</td><td>3.0</td></tr>
                <tr><td>Median volunteer experiences</td><td>5.0</td><td>5.0</td></tr>
                <tr><td>% AOA members</td><td>34.9%</td><td>14.3%</td></tr>
                <tr><td>% from a top-40 NIH-funded medical school</td><td>33.0%</td><td>23.7%</td></tr>
                <tr><td>% with a Ph.D.</td><td>1.7%</td><td>0.5%</td></tr>
                <tr><td>% with another graduate degree</td><td>20.8%</td><td>28.2%</td></tr>
              </tbody>
            </table>

            <h2>Step 2 CK: An 8-Point Gap</h2>
            <p>Matched applicants scored a median of 259 (Q1 250, Q3 266, range 220 to 281). Not-matched applicants scored a median of 251 (Q1 241, Q3 260, range 214 to 276). That puts Orthopaedic Surgery's matched median among the highest of any specialty in the 2026 report, just behind Otolaryngology, Plastic Surgery, and Dermatology.</p>

            <h2>Rank List Length: A Clear, Almost Linear Gap</h2>
            <p>Matched applicants ranked a median of 10 contiguous Orthopaedic Surgery programs; not-matched applicants ranked a median of 6. That gap (matched applicants ranking roughly 1.7 times as many programs) is one of the cleaner, more consistent rank-list gaps in the entire 2026 dataset.</p>
            <p>What stands out more is the distinct-specialties-ranked measure: both matched and not-matched applicants had a median of exactly <strong>1.0</strong>. Orthopaedic Surgery applicants, far more than Dermatology applicants (median 3.0, see our <a href="/blog/matching-into-dermatology-2026-data">Dermatology data breakdown</a>), tend to rank Orthopaedic Surgery and essentially nothing else. There is very little hedging into a backup specialty in this applicant pool: the culture here leans all-in on a single specialty, for matched and not-matched applicants alike.</p>

            <h2>Research: One of the Few Specialties Where Every Measure Favors Matched Applicants</h2>
            <p>Orthopaedic Surgery stands out in our broader analysis of <a href="/blog/does-research-matter-in-the-match">research and the 2026 Match</a>. In most research-intensive specialties, raw research "experiences" ties or even reverses between matched and not-matched applicants: more projects started doesn't reliably separate the two groups. Orthopaedic Surgery is one of the few specialties in the entire report where matched applicants came out ahead on <em>all four</em> research measures: experiences (7.5 vs. 7.0), abstracts (5.0 vs. 4.0), presentations (11.0 vs. 8.0), and publications (7.0 vs. 5.0). The gaps are modest on raw experience count but widen substantially on completed output: matched applicants had 40 percent more publications at the median.</p>

            <h2>AOA and School Funding: A Real, Sizeable Gap, but Still a Minority</h2>
            <p>34.9 percent of matched Orthopaedic Surgery applicants were AOA members, versus 14.3 percent of those who did not match, a 2.4x difference, one of the largest AOA gaps in the report. 33.0 percent of matched applicants graduated from a top-40 NIH-funded school, versus 23.7 percent of those who did not match.</p>
            <p>Even so, <strong>65.1 percent of matched applicants were not AOA members</strong>, and <strong>67.0 percent did not attend a top-40 NIH-funded school</strong>. The credential helps, but its absence is still the norm among successfully matched applicants. See <a href="/blog/does-medical-school-matter-in-the-match">Does Your Medical School's Name Matter?</a> for how this compares across specialties.</p>

            <h2>Building a Realistic Orthopaedic Surgery Application</h2>
            <ul>
              <li><strong>Treat 259 as your Step 2 CK target</strong>, with 251 marking where the not-matched group clusters.</li>
              <li><strong>Rank at least 10 contiguous Orthopaedic Surgery programs if you can.</strong> The not-matched median of 6 is a real warning sign, not a safe middle ground.</li>
              <li><strong>Convert research experiences into finished output.</strong> This is one specialty where the full research pipeline (not just completed publications) showed a real gap, so depth matters at every stage, not just the end.</li>
              <li><strong>Decide early whether you are all-in on Orthopaedics.</strong> Unlike Dermatology applicants, most of this applicant pool (matched or not) ranked no backup specialty at all. If you want insurance, build it deliberately; it is not the norm in this data.</li>
            </ul>
            <p>Want a rank list, signaling strategy, and Step 2 CK target built around your actual numbers against this year's data? <a href="/coaching">Explore USMLE Wise coaching →</a></p>
            HTML,
    ],
];

// Newest first.
usort($blogPosts, function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});
