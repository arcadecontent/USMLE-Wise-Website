<?php
/*
 * StepNinja, the USMLE Wise Qbank. The app itself lives at
 * stepninja.usmlewise.com (a separate single-page app, not in this repo);
 * this is its marketing page. Copy and numbers come from the StepNinja
 * brochure (Nov 2026). If plans or prices change in the app, change them
 * here too, including the JSON-LD offers at the bottom.
 *
 * SEO targets: "usmle wise qbank" (title, URL) and "manik qbank" (title,
 * meta description, the advisor section and the first FAQ). Approved claim
 * (user, 2026-11-25): the Qbank was developed with Dr. Manik's help as an
 * advisor. Don't go further than that (he did not write it, it isn't his).
 *
 * The systems/subjects lists in "What's covered" are the standard Step 1
 * outline, not pulled from the app (its filters sit behind login). Keep
 * them in step with the app's own filter names.
 *
 * Pricing is three plan cards with a Monthly / Yearly switch (js/qbank-pricing.js
 * flips data-billing on .pg-plans). Each paid card carries both prices in the
 * markup. The "Save 66%" / "Save 80%" figures are the yearly price against 12
 * x the monthly price ($199.20 vs $588, $239.20 vs $1,188): recompute them if
 * a price changes.
 */
$pageTitle = "USMLE Wise Qbank: Step 1 Questions, Advised by Dr. Manik Madaan";
$pageDescription = "StepNinja is the USMLE Wise Qbank, developed with Dr. Manik Madaan as advisor: 3,800+ Step 1 questions, 4 NBME-style assessments and 5 free questions a day.";
$canonical = "https://usmlewise.com/qbank";
$bodyClass = "msp";
$stylesheets = [
    "/styles/match.css"
];
$scripts = [
    "/js/match.js",
    "/js/qbank-pricing.js"
];

$snApp = "https://stepninja.usmlewise.com/";

// "What's covered": the standard Step 1 outline (see the note at the top), each
// with an icon from data/qbank-icons.php.
$snIcons = require $_SERVER['DOCUMENT_ROOT'] . '/data/qbank-icons.php';
$snIcon = static function (string $name) use ($snIcons): string {
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($snIcons[$name] ?? '') . '</svg>';
};
$snSystems = [
    ['Cardiovascular', 'heart-pulse'],
    ['Respiratory', 'wind'],
    ['Renal & Urinary', 'bean'],
    ['Gastrointestinal', 'utensils'],
    ['Endocrine', 'radio-tower'],
    ['Reproductive', 'baby'],
    ['Nervous System & Special Senses', 'brain'],
    ['Behavioral Health', 'drama'],
    ['Musculoskeletal', 'bone'],
    ['Skin & Subcutaneous Tissue', 'fingerprint'],
    ['Blood & Lymphoreticular', 'droplet'],
    ['Immune System', 'shield-check'],
    ['Multisystem Processes', 'network'],
    ['Biostatistics & Epidemiology', 'chart-column'],
    ['Social Sciences & Ethics', 'scale'],
];
$snSubjects = [
    ['Anatomy', 'person-standing'],
    ['Physiology', 'activity'],
    ['Biochemistry', 'flask-conical'],
    ['Pathology', 'microscope'],
    ['Pharmacology', 'pill'],
    ['Microbiology', 'bug'],
    ['Immunology', 'syringe'],
    ['Genetics', 'dna'],
    ['Histology & Cell Biology', 'layers'],
    ['Behavioral Science', 'users'],
];
// Descriptions follow the StepNinja brochure (Nov 2026), "Features" page.
// [title, icon, text, big number or null, featured card?]
$snModes = [
    ['Tutor mode', 'graduation-cap', 'See each explanation as you go, with the Wise Tutor reasoning behind every answer.', null, false],
    ['Test mode', 'clipboard-check', 'Simulate exam timing as you work through board-style questions.', null, false],
    ['High-Yield mode', 'zap', 'Must-know questions that cover every core topic, for when time is short before the exam.', '1,740', false],
    ['NBME-style Assessments', 'timer', 'Full forms run like the real exam, so test day holds no surprises. Assessment 1 is free for every student.', '4', true],
];

$snFaqs = [
    [
        'q' => "Is this Dr. Manik's Qbank?",
        'a' => 'StepNinja is the USMLE Wise Qbank, developed by the USMLE Wise team with <a href="/team/manik-madaan">Dr. Manik Madaan</a> as advisor. If you were looking for the Manik Qbank or the USMLE Wise Qbank, this is the one.',
    ],
    [
        'q' => 'What do I get for free?',
        'a' => '5 Qbank questions every day with full Wise Tutor explanations, plus NBME-style Assessment 1. Your daily questions reset at midnight (UTC), and you don\'t need a card to sign up.',
    ],
    [
        'q' => "What's the difference between Single Step and Complete?",
        'a' => 'Single Step unlocks everything for Step 1: every question, all four NBME-style Assessments and High-Yield mode. Complete includes all of that, plus Step 2 CK and Step 3 as each one launches, so one membership carries you from Step 1 to Step 3.',
    ],
    [
        'q' => 'How does billing work, and can I cancel?',
        'a' => 'You pay once for the billing period you pick, and the plan renews at the end of each period at the same price until you cancel. You can cancel any time from your membership page, and your access continues until the end of the period you\'ve paid for.',
    ],
    [
        'q' => 'Can I study on my phone?',
        'a' => 'Yes. StepNinja runs in any modern browser on laptop, tablet or phone, in light or dark mode. There\'s nothing to install.',
    ],
];

include $_SERVER['DOCUMENT_ROOT'] . '/partials/head.php';
?>
<style>
      .pg-about { background: var(--uw-surface-sunk); border-block: 1px solid var(--uw-border); }

      /* hero: wider media column than the default 6fr/3fr, so the
         app cards are large enough to read */
      .pg-hero__grid { grid-template-columns: 1.05fr 1fr; gap: clamp(32px, 4.4vw, 64px); }
      .pg-hero__trust { font-size: 13px; color: var(--uw-ink-500); margin: 16px 0 0; }

      /* hero: a grid of mini app cards (built in HTML, not a screenshot).
         Wise Tutor content is from the real app; the performance bars and
         "2 of 5" style values are sample data. Cards carry .reveal, so give
         them no `transition` of their own. */
      .pg-ui { position: relative; isolation: isolate; }
      .pg-ui::before {
        content: "";
        position: absolute;
        inset: -14% -16%;
        z-index: -1;
        pointer-events: none;
        background: radial-gradient(closest-side, rgba(44, 51, 134, .2), rgba(44, 51, 134, 0));
      }
      .pg-ui__cols { display: grid; grid-template-columns: 1.08fr 1fr; gap: 12px; align-items: start; }
      .pg-ui__col { display: flex; flex-direction: column; gap: 12px; }
      .pg-ui__col--b { padding-top: 40px; }

      .pg-card {
        padding: 12px;
        background: var(--uw-surface);
        border: 1px solid var(--uw-border);
        border-radius: 14px;
        box-shadow: var(--shadow-lg);
        font-size: 12px;
        line-height: 1.4;
        color: var(--uw-ink-700);
      }
      .pg-card__head { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
      .pg-card__icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 24px; height: 24px; flex: none;
        border-radius: 7px;
        background: var(--uw-blue-50);
        color: var(--uw-blue-500);
      }
      .pg-card__icon svg { width: 14px; height: 14px; }
      .pg-card__title { font-size: 13px; font-weight: 600; color: var(--uw-ink-900); line-height: 1.2; }
      .pg-card p { margin: 0; }
      .pg-mini-label {
        margin: 10px 0 6px !important;
        font-family: var(--font-mono);
        font-size: 9.5px;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--uw-ink-500);
      }
      .pg-card > .pg-mini-label:first-child { margin-top: 0 !important; }

      .pg-answer {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 10px;
        background: var(--uw-success-50);
        border: 1px solid rgba(47, 138, 90, .28);
        border-radius: 10px;
      }
      .pg-answer__tick {
        display: inline-flex; align-items: center; justify-content: center;
        width: 22px; height: 22px; flex: none;
        border-radius: 50%;
        background: var(--uw-success-500);
        color: #fff;
      }
      .pg-answer__tick svg { width: 12px; height: 12px; }
      .pg-answer__label { display: block; font-family: var(--font-mono); font-size: 9px; letter-spacing: .1em; text-transform: uppercase; color: var(--uw-success-700); }
      .pg-answer b { display: block; font-size: 13px; font-weight: 600; color: var(--uw-ink-900); }

      .pg-clue { padding: 8px 10px; border: 1px solid var(--uw-border); border-radius: 10px; }
      .pg-clue__k { display: block; font-family: var(--font-mono); font-size: 9px; letter-spacing: .1em; text-transform: uppercase; color: var(--uw-ink-400); margin-bottom: 3px; }
      .pg-clue em { display: block; padding-bottom: 6px; margin-bottom: 6px; border-bottom: 1px solid var(--uw-border); color: var(--uw-ink-800); }
      .pg-clue span.pg-clue__t { display: block; color: var(--uw-blue-600); }

      .pg-assess { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; }
      .pg-assess li {
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 5px;
        min-height: 44px; padding: 6px 2px;
        border: 1px solid var(--uw-border);
        border-radius: 9px;
      }
      .pg-assess li.is-free { background: var(--uw-blue-50); border-color: var(--uw-blue-200); }
      .pg-assess b { font-size: 13px; font-weight: 600; line-height: 1; color: var(--uw-ink-900); }
      .pg-assess svg { width: 12px; height: 12px; color: var(--uw-ink-300); }
      .pg-tag {
        font-family: var(--font-mono);
        font-size: 9.5px; font-weight: 500; letter-spacing: .04em;
        color: var(--uw-success-700);
        background: var(--uw-success-50);
        padding: 2px 8px;
        border-radius: 999px;
      }
      .pg-seg { display: grid; grid-template-columns: repeat(3, auto); padding: 3px; background: var(--uw-ink-75); border-radius: 999px; }
      .pg-seg span { padding: 6px 8px; text-align: center; font-size: 11px; font-weight: 500; line-height: 1; color: var(--uw-ink-600); border-radius: 999px; white-space: nowrap; }
      .pg-seg span.is-on { background: var(--uw-blue-500); color: #fff; }
      .pg-card__foot { margin-top: 8px !important; color: var(--uw-ink-500); }
      .pg-card__foot b { font-family: var(--font-display); font-size: 17px; font-weight: 600; color: var(--uw-ink-900); margin-right: 4px; }

      .pg-perf { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }
      .pg-perf li { display: grid; grid-template-columns: 90px 1fr 28px; gap: 8px; align-items: center; }
      .pg-perf span { color: var(--uw-ink-600); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
      .pg-perf b { text-align: right; font-weight: 600; color: var(--uw-ink-900); }
      .pg-bar { display: block; height: 6px; border-radius: 999px; background: var(--uw-ink-100); overflow: hidden; }
      .pg-bar::before {
        content: "";
        display: block;
        height: 100%;
        width: var(--v);
        border-radius: inherit;
        background: var(--uw-blue-500);
        animation: pg-fill 1s var(--ease-out) .5s backwards;
      }
      @keyframes pg-fill { from { width: 0; } }

      .pg-ask {
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
        padding: 6px 6px 6px 11px;
        border: 1px solid var(--uw-border-strong);
        border-radius: 10px;
        color: var(--uw-ink-600);
      }
      .pg-ask i {
        display: inline-flex; align-items: center; justify-content: center;
        width: 22px; height: 22px; flex: none;
        border-radius: 7px;
        background: var(--uw-blue-500);
        color: #fff;
      }
      .pg-ask svg { width: 12px; height: 12px; }
      .pg-ask > svg { color: var(--uw-blue-500); flex: none; }
      .pg-ask span { flex: 1; min-width: 0; }

      /* what's covered: system tiles, a dark subject band, study-mode cards.
         The .reveal sits on each container, so tiles and cards can carry
         their own hover transitions. */
      .pg-cov-head { max-width: 62ch; margin-inline: auto; margin-bottom: clamp(36px, 4.6vw, 56px); }
      .pg-cov-head .msp-h2 { max-width: 34ch; margin-inline: auto; text-wrap: balance; }
      .pg-cov-head .msp-sub { margin-inline: auto; }
      .pg-cov { max-width: 1080px; margin-inline: auto; display: grid; gap: clamp(36px, 4.6vw, 56px); }
      .pg-cov__label {
        display: flex; align-items: center; gap: 12px;
        margin: 0 0 clamp(14px, 1.6vw, 18px);
        font-family: var(--font-mono);
        font-size: 11px; font-weight: 400;
        letter-spacing: .14em; text-transform: uppercase;
        color: var(--uw-ink-600);
      }
      .pg-cov__label b { font-weight: 500; color: var(--uw-blue-600); }
      .pg-cov__label::after { content: ""; flex: 1; height: 1px; background: var(--uw-border); }

      .pg-ico {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 48px; flex: none;
        border-radius: 13px;
        background: linear-gradient(145deg, var(--uw-blue-50), var(--uw-blue-100));
        color: var(--uw-blue-500);
        transition: background .2s, color .2s;
      }
      .pg-ico svg { width: 24px; height: 24px; }

      .pg-sys { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
      .pg-sys li {
        display: flex; flex-direction: column; align-items: flex-start; gap: 14px;
        padding: 16px 16px 18px;
        background: var(--uw-surface);
        border: 1px solid var(--uw-border);
        border-radius: 14px;
        transition: transform .2s var(--ease-out), box-shadow .2s, border-color .2s;
      }
      .pg-sys li:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: var(--uw-blue-200); }
      .pg-sys li:hover .pg-ico { background: var(--uw-blue-500); color: #fff; }
      .pg-sys__name { font-size: var(--fs-14-5); font-weight: 500; line-height: 1.3; color: var(--uw-ink-900); }

      .pg-subj {
        position: relative;
        overflow: hidden;
        padding: clamp(28px, 4vw, 48px);
        background: #08111f;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: clamp(20px, 2.4vw, 28px);
        box-shadow: var(--shadow-lg);
        color: #fff;
      }
      .pg-subj::before {
        content: "";
        position: absolute; inset: 0;
        pointer-events: none;
        background:
          radial-gradient(60% 90% at 100% 0%, rgba(82, 96, 181, .32), transparent 70%),
          radial-gradient(50% 70% at 0% 100%, rgba(44, 51, 134, .38), transparent 70%);
      }
      .pg-subj > * { position: relative; }
      .pg-subj__head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px 40px; margin-bottom: clamp(22px, 3vw, 32px); }
      .pg-subj__label { margin: 0 0 10px; font-family: var(--font-mono); font-size: 11px; font-weight: 400; letter-spacing: .14em; text-transform: uppercase; color: rgba(255, 255, 255, .5); }
      .pg-subj__label b { font-weight: 500; color: var(--uw-blue-200); }
      .pg-subj__title { margin: 0; font-family: var(--font-display); font-weight: 400; font-size: var(--fs-2xl); line-height: 1.15; letter-spacing: -0.02em; color: #fff; }
      .pg-subj__sub { margin: 0; max-width: 42ch; font-size: var(--fs-14); line-height: 1.6; color: rgba(255, 255, 255, .62); }
      .pg-subj__grid {
        list-style: none; margin: 0; padding: 0;
        display: grid; grid-template-columns: repeat(5, minmax(0, 1fr));
        border-top: 1px solid rgba(255, 255, 255, .1);
        border-left: 1px solid rgba(255, 255, 255, .1);
      }
      .pg-subj__grid li {
        display: flex; align-items: center; gap: 12px;
        padding: 18px 16px;
        border-right: 1px solid rgba(255, 255, 255, .1);
        border-bottom: 1px solid rgba(255, 255, 255, .1);
        font-size: var(--fs-14-5); font-weight: 500; line-height: 1.3;
        color: rgba(255, 255, 255, .92);
        transition: background .2s;
      }
      .pg-subj__grid li:hover { background: rgba(255, 255, 255, .05); }
      .pg-subj__grid svg { width: 22px; height: 22px; flex: none; color: var(--uw-blue-200); }

      .pg-modes { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
      .pg-mode {
        position: relative;
        display: flex; flex-direction: column; gap: 8px;
        padding: clamp(18px, 2vw, 24px);
        background: var(--uw-surface);
        border: 1px solid var(--uw-border);
        border-radius: 16px;
      }
      .pg-mode .pg-ico { margin-bottom: 8px; }
      .pg-mode__title { margin: 0; font-size: var(--fs-md); font-weight: 600; line-height: 1.25; color: var(--uw-ink-900); }
      .pg-mode p { margin: 0; font-size: var(--fs-14); line-height: 1.6; color: var(--uw-ink-600); }
      .pg-mode__num { position: absolute; top: clamp(18px, 2vw, 24px); right: clamp(18px, 2vw, 24px); font-family: var(--font-display); font-size: 30px; font-weight: 600; line-height: 1; letter-spacing: -0.02em; color: var(--uw-blue-500); }
      .pg-mode--feat { background: var(--uw-blue-500); border-color: var(--uw-blue-500); }
      .pg-mode--feat .pg-ico { background: rgba(255, 255, 255, .14); color: #fff; }
      .pg-mode--feat .pg-mode__title, .pg-mode--feat .pg-mode__num { color: #fff; }
      .pg-mode--feat p { color: rgba(255, 255, 255, .78); }

      @media (max-width: 900px) {
        .pg-sys { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .pg-subj__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pg-modes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      }
      @media (max-width: 560px) {
        .pg-sys { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .pg-sys li { padding: 14px; gap: 12px; }
        .pg-subj__grid li { padding: 14px 12px; gap: 10px; }
        .pg-modes { grid-template-columns: 1fr; }
      }
      @media (prefers-reduced-motion: reduce) {
        .pg-sys li, .pg-ico, .pg-subj__grid li { transition: none; }
        .pg-sys li:hover { transform: none; }
      }

      /* advisor */
      .pg-advisor {
        max-width: 980px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: clamp(200px, 24vw, 280px) 1fr;
        gap: clamp(28px, 4vw, 56px);
        align-items: center;
      }
      .pg-advisor__photo {
        border-radius: clamp(16px, 2vw, 22px);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        aspect-ratio: 1;
      }
      .pg-advisor__photo img { display: block; width: 100%; height: 100%; object-fit: cover; }
      .pg-advisor .msp-h2 { margin-bottom: 18px; }
      .pg-advisor p.pg-advisor__text {
        font-size: var(--fs-md);
        line-height: 1.65;
        color: var(--uw-ink-600);
        max-width: 58ch;
        margin: 0 0 14px;
      }
      .pg-advisor__link { font-size: var(--fs-14); font-weight: 500; }

      .pg-tutor__note {
        font-size: var(--fs-14);
        line-height: 1.6;
        color: var(--uw-ink-600);
        max-width: 62ch;
        margin: clamp(24px, 3vw, 32px) auto 0;
        text-align: center;
      }

      /* pricing: plan cards with a monthly / yearly switch.
         No `transition` on .pg-plan: it carries .reveal, whose own
         transition would be overridden. */
      .pg-pricing-head { max-width: 68ch; margin-inline: auto; text-align: center; margin-bottom: clamp(28px, 3.4vw, 40px); }
      .pg-pricing-head .msp-h2 { max-width: 26ch; margin-inline: auto; margin-bottom: 0; }

      .pg-plans { --pg-pad: clamp(24px, 2.4vw, 32px); max-width: 1080px; margin-inline: auto; }

      /* the switch: two native radios, a sliding pill, and a savings tag */
      .pg-bill-wrap { position: relative; width: fit-content; margin-inline: auto; }
      .pg-bill {
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        padding: 4px;
        background: var(--uw-surface);
        border: 1px solid var(--uw-border-strong);
        border-radius: 999px;
        box-shadow: var(--shadow-xs);
      }
      .pg-bill__input { position: absolute; opacity: 0; width: 1px; height: 1px; margin: 0; pointer-events: none; }
      .pg-bill__label {
        position: relative;
        z-index: 1;
        padding: 11px clamp(24px, 3vw, 32px);
        text-align: center;
        font-size: var(--fs-14);
        font-weight: 500;
        line-height: 1;
        color: var(--uw-ink-600);
        border-radius: 999px;
        cursor: pointer;
        user-select: none;
        transition: color .2s;
      }
      .pg-bill__input:not(:checked) + .pg-bill__label:hover { color: var(--uw-ink-900); }
      .pg-bill__input:checked + .pg-bill__label { color: #fff; }
      .pg-bill__input:focus-visible + .pg-bill__label { outline: 2px solid var(--uw-blue-300); outline-offset: 2px; }
      .pg-bill__thumb {
        position: absolute;
        top: 4px; bottom: 4px; left: 4px;
        width: calc(50% - 4px);
        border-radius: 999px;
        background: var(--uw-blue-500);
        transition: transform .28s var(--ease-out);
      }
      #pgBillYearly:checked ~ .pg-bill__thumb { transform: translateX(100%); }
      .pg-bill__save {
        position: absolute;
        left: calc(100% + 12px);
        top: 50%;
        translate: 0 -50%;
        white-space: nowrap;
        font-family: var(--font-mono);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: .04em;
        color: var(--uw-success-700);
        background: var(--uw-success-50);
        padding: 6px 11px;
        border-radius: 999px;
      }

      /* cards */
      .pg-plans__grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 28px;
        max-width: 460px;
        margin: clamp(40px, 4.4vw, 52px) auto 0;
      }
      .pg-plan {
        position: relative;
        display: flex;
        flex-direction: column;
        padding: var(--pg-pad);
        background: var(--uw-surface);
        border: 1px solid var(--uw-border);
        border-radius: clamp(16px, 1.6vw, 20px);
        box-shadow: var(--shadow-sm);
      }
      .pg-plan--featured {
        border-color: var(--uw-blue-500);
        box-shadow: 0 0 0 1px var(--uw-blue-500), var(--shadow-xl);
      }
      .pg-plan__flag {
        position: absolute;
        top: 0; left: 50%;
        translate: -50% -50%;
        white-space: nowrap;
        font-family: var(--font-mono);
        font-size: 10px;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: #fff;
        background: var(--uw-blue-500);
        padding: 5px 12px;
        border-radius: 999px;
      }
      .pg-plan__name {
        margin: 0;
        font-family: var(--font-mono);
        font-size: 11px;
        font-weight: 400;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--uw-ink-600);
      }
      .pg-plan__tag { margin: 6px 0 0; font-size: var(--fs-14); line-height: 1.4; color: var(--uw-ink-500); }

      /* price and billing line: both periods sit in the markup, the
         data-billing attribute on .pg-plans decides which one shows */
      .pg-plan__price { display: flex; align-items: baseline; margin-top: 22px; line-height: 1; }
      .pg-plan__bill { display: flex; align-items: center; min-height: 28px; margin: 12px 0 0; font-size: var(--fs-14); color: var(--uw-ink-500); }
      .pg-swap { display: flex; flex-wrap: wrap; gap: 4px 10px; }
      .pg-plan__price .pg-swap { align-items: baseline; gap: 4px; flex-wrap: nowrap; }
      .pg-plan__bill .pg-swap { align-items: center; }
      .pg-plans[data-billing="yearly"] [data-for="monthly"],
      .pg-plans[data-billing="monthly"] [data-for="yearly"] { display: none; }
      .pg-plans.is-switched .pg-swap { animation: pg-swap .32s var(--ease-out) both; }
      @keyframes pg-swap { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

      .pg-amt {
        font-family: var(--font-display);
        font-size: clamp(40px, 3.6vw, 52px);
        font-weight: 600;
        letter-spacing: -0.025em;
        color: var(--uw-ink-900);
      }
      .pg-unit { font-size: var(--fs-14); color: var(--uw-ink-500); }
      .pg-save {
        font-family: var(--font-mono);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: .02em;
        color: var(--uw-success-700);
        background: var(--uw-success-50);
        padding: 3px 9px;
        border-radius: 999px;
        white-space: nowrap;
      }
      .pg-plan__cta { width: 100%; margin-top: 20px; }

      .pg-plan__list {
        flex: 1;
        list-style: none;
        margin: 26px 0 0;
        padding: 26px 0 0;
        border-top: 1px solid var(--uw-border);
        display: grid;
        gap: 12px;
        align-content: start;
      }
      .pg-plan__list li { position: relative; padding-left: 26px; font-size: var(--fs-14); line-height: 1.45; color: var(--uw-ink-700); text-wrap: pretty; }
      .pg-plan__list li::before {
        content: "";
        position: absolute;
        left: 0; top: .18em;
        width: 16px; height: 16px;
        background: var(--uw-blue-500);
        -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 8.5l3 3 6-7' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center / contain no-repeat;
                mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 8.5l3 3 6-7' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center / contain no-repeat;
      }

      @media (min-width: 1000px) {
        .pg-plans__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); max-width: none; gap: clamp(16px, 2vw, 24px); }
        /* the featured card grows past its neighbours at top and bottom */
        .pg-plan--featured { margin-block: -14px; padding-block: calc(var(--pg-pad) + 14px); }
      }
      @media (max-width: 560px) {
        .pg-bill-wrap { display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .pg-bill__save { position: static; translate: none; }
      }
      @media (prefers-reduced-motion: reduce) {
        .pg-bill__thumb, .pg-bill__label { transition: none; }
        .pg-plans.is-switched .pg-swap { animation: none; }
      }

      .pg-plans__grid + .pg-note { margin-top: clamp(32px, 4vw, 44px); }
      .pg-note {
        font-size: 13px;
        line-height: 1.65;
        color: var(--uw-ink-500);
        max-width: 72ch;
        margin: clamp(20px, 3vw, 26px) auto 0;
        text-align: center;
      }

      .pg-faq-head { max-width: none; margin-bottom: 0; text-align: center; }
      .pg-faq-head .msp-h2 { max-width: 32ch; margin: 0 auto; text-wrap: balance; }
      .pg-faq__accordion { max-width: 760px; margin: clamp(32px, 4vw, 48px) auto 0; }

      /* CTA card */
      .pg-cta-wrap { padding-block: clamp(72px, 9vw, 120px); }
      .pg-cta-card {
        background: #08111f;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: clamp(20px, 2.4vw, 28px);
        box-shadow: var(--shadow-lg);
        padding: clamp(48px, 6vw, 80px) clamp(32px, 5vw, 72px);
        text-align: center;
      }
      .pg-cta-card .msp-h2 { color: #fff; text-align: center; max-width: 24ch; margin-inline: auto; margin-bottom: 0; }
      .pg-cta-card .msp-sub { color: rgba(255,255,255,.65); max-width: 54ch; margin-inline: auto; margin-top: clamp(14px,2vw,20px); text-align: center; }
      .pg-cta-card .msp-cta-row { justify-content: center; margin-inline: auto; margin-top: clamp(28px,4vw,44px); }

      /* Height: the card grid is sized to match the site's usual hero image
         (a 4:5 frame, about 400px tall at 1280px). Like those images it
         narrows with the screen and is hidden at 768px and below. */
      @media (max-width: 1180px) {
        .pg-ui { max-width: 380px; width: 100%; margin-inline: auto; }
        .pg-ui__cols { grid-template-columns: 1fr; }
        .pg-ui__col--b { display: none; }
      }
      @media (max-width: 1050px) {
        .pg-card--modes { display: none; }
      }
      @media (max-width: 768px) {
        .pg-hero__grid { grid-template-columns: 1fr; }
        .pg-ui { display: none; }
      }
      @media (prefers-reduced-motion: reduce) {
        .pg-bar::before { animation: none; }
      }
      @media (max-width: 640px) {
        .pg-advisor { grid-template-columns: 1fr; }
        .pg-advisor__photo { width: 180px; }
      }
    </style>

<main>

    <!-- HERO -->
    <section class="msp-hero" aria-labelledby="heroTitle">
      <div class="msp-wrap msp-hero__grid pg-hero__grid">
        <div class="msp-hero__copy reveal">
          <h1 id="heroTitle" class="msp-h1">The Step 1 Qbank that <span class="msp-h1__accent">teaches every answer.</span></h1>
          <p class="msp-lede">Board-style questions, NBME-style assessments and a Wise Tutor explanation for every question: what each clue means, how to reason to the answer, and why every other choice is wrong.</p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="<?php echo $snApp; ?>" target="_blank" rel="noopener noreferrer">Start Free</a>
            <a class="btn btn--outline btn--xl" href="#pricing">See Plans</a>
          </div>
          <p class="pg-hero__trust">5 free questions a day plus Assessment 1. No card needed.</p>
        </div>
        <div class="pg-ui" role="img" aria-label="A preview of the StepNinja app: a Wise Tutor explanation, study modes, performance by system, NBME-style assessments and Ask AI.">
          <div class="pg-ui__cols">
            <div class="pg-ui__col">
              <div class="pg-card pg-card--tutor reveal">
                <div class="pg-card__head"><span class="pg-card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg></span><span class="pg-card__title">Wise Tutor</span></div>
                <div class="pg-answer">
                  <span class="pg-answer__tick"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 8.5l3 3 6-7"/></svg></span>
                  <div><span class="pg-answer__label">Correct answer &middot; C</span><b>ABO blood group antigens</b></div>
                </div>
                <p class="pg-mini-label">Decoding the stem</p>
                <div class="pg-clue">
                  <span class="pg-clue__k">Clue</span>
                  <em>&ldquo;Symptoms begin 15 minutes later&rdquo;</em>
                  <span class="pg-clue__k">Translation</span>
                  <span class="pg-clue__t">Very rapid onset strongly suggests an acute transfusion reaction from preformed antibodies.</span>
                </div>
              </div>

              <div class="pg-card pg-card--modes reveal">
                <p class="pg-mini-label">Study modes</p>
                <div class="pg-seg"><span>Tutor</span><span>Test</span><span class="is-on">High-Yield</span></div>
                <p class="pg-card__foot"><b>1,740</b>must-know questions</p>
              </div>
            </div>

            <div class="pg-ui__col pg-ui__col--b">
              <div class="pg-card pg-card--perf reveal">
                <div class="pg-card__head"><span class="pg-card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><span class="pg-card__title">Performance by system</span></div>
                <ul class="pg-perf">
                  <li><span>Cardiovascular</span><i class="pg-bar" style="--v:78%"></i><b>78%</b></li>
                  <li><span>Renal</span><i class="pg-bar" style="--v:64%"></i><b>64%</b></li>
                  <li><span>Immune</span><i class="pg-bar" style="--v:85%"></i><b>85%</b></li>
                </ul>
              </div>

              <div class="pg-card pg-card--assess reveal">
                <div class="pg-card__head"><span class="pg-card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span class="pg-card__title">NBME-style Assessments</span></div>
                <ul class="pg-assess">
                  <li class="is-free"><b>1</b><span class="pg-tag">Free</span></li>
                  <li><b>2</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="10" x="4" y="11" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></li>
                  <li><b>3</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="10" x="4" y="11" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></li>
                  <li><b>4</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="10" x="4" y="11" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></li>
                </ul>
              </div>

              <div class="pg-card pg-card--ask reveal">
                <p class="pg-mini-label">Ask AI</p>
                <div class="pg-ask"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg><span>Why not a delayed reaction?</span><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="msp-bar msp-wrap" aria-label="StepNinja at a glance">
        <div class="msp-bar__inner">
          <div class="msp-stat reveal"><b>3,800+</b><span>Step 1 questions with Wise Tutor explanations</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="4">4</b><span>NBME-style Assessments, timed like the real exam</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b data-count="1740" data-comma>1,740</b><span>Must-know questions in High-Yield mode</span></div>
          <div class="msp-divider" aria-hidden="true"></div>
          <div class="msp-stat reveal"><b>Free</b><span>5 questions a day, no card needed</span></div>
        </div>
      </div>
    </section>

    <!-- WISE TUTOR -->
    <section class="msp-section pg-about" aria-labelledby="tutorTitle">
      <div class="msp-wrap">
        <div class="msp-head reveal">
          <span class="msp-eyebrow">How Wise Tutor explains</span>
          <h2 id="tutorTitle" class="msp-h2">Every question, taught the same careful way.</h2>
          <p class="msp-sub">Most Qbanks hand you a wall of text. Wise Tutor breaks every explanation into the same four parts, so you learn the reasoning, not just the answer.</p>
        </div>
        <div class="msp-services__grid">
          <div class="msp-svc reveal">
            <span class="msp-svc__no">01</span>
            <div>
              <h3>Decoding the Stem</h3>
              <p>Each clue in the vignette is quoted and paired with what it tells you, so you learn to read cases the way examiners write them.</p>
            </div>
          </div>
          <div class="msp-svc reveal">
            <span class="msp-svc__no">02</span>
            <div>
              <h3>Step-by-Step Reasoning</h3>
              <p>The path from the clues to the answer, one numbered step at a time, including the mechanism behind it.</p>
            </div>
          </div>
          <div class="msp-svc reveal">
            <span class="msp-svc__no">03</span>
            <div>
              <h3>Why Not the Others</h3>
              <p>Every wrong choice gets its own card and its own reason, plus the exam trap the question is built around.</p>
            </div>
          </div>
          <div class="msp-svc reveal">
            <span class="msp-svc__no">04</span>
            <div>
              <h3>The Bottom Line</h3>
              <p>One sentence to remember when you see this pattern again on test day.</p>
            </div>
          </div>
        </div>
        <p class="pg-tutor__note reveal">Every question also comes with a differential table comparing the look-alike diagnoses, and Ask AI for follow-up questions about that exact case.</p>
      </div>
    </section>

    <!-- WHAT'S COVERED -->
    <section class="msp-section" aria-labelledby="topicsTitle">
      <div class="msp-wrap">
        <div class="msp-head pg-cov-head reveal" style="text-align:center">
          <span class="msp-eyebrow">What's covered</span>
          <h2 id="topicsTitle" class="msp-h2">Every Step 1 system and subject.</h2>
          <p class="msp-sub">Every question is tagged by system and subject, so you can build a block on exactly what you need and see your accuracy broken down the same way.</p>
        </div>

        <div class="pg-cov">
          <div>
            <h3 class="pg-cov__label">Systems <b><?php echo count($snSystems); ?></b></h3>
            <ul class="pg-sys reveal">
              <?php foreach ($snSystems as [$snName, $snIco]): ?>
              <li><span class="pg-ico"><?php echo $snIcon($snIco); ?></span><span class="pg-sys__name"><?php echo htmlspecialchars($snName, ENT_QUOTES, 'UTF-8'); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="pg-subj reveal">
            <div class="pg-subj__head">
              <div>
                <h3 class="pg-subj__label">Subjects <b><?php echo count($snSubjects); ?></b></h3>
                <p class="pg-subj__title">Then slice it by subject.</p>
              </div>
              <p class="pg-subj__sub">The same questions, grouped by discipline, so you can study one subject across every system.</p>
            </div>
            <ul class="pg-subj__grid">
              <?php foreach ($snSubjects as [$snName, $snIco]): ?>
              <li><?php echo $snIcon($snIco); ?><span><?php echo htmlspecialchars($snName, ENT_QUOTES, 'UTF-8'); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div>
            <h3 class="pg-cov__label">Ways to study</h3>
            <ul class="pg-modes reveal">
              <?php foreach ($snModes as [$snTitle, $snIco, $snText, $snNum, $snFeat]): ?>
              <li class="pg-mode<?php echo $snFeat ? ' pg-mode--feat' : ''; ?>">
                <span class="pg-ico"><?php echo $snIcon($snIco); ?></span>
                <?php if ($snNum !== null): ?><span class="pg-mode__num"><?php echo $snNum; ?></span><?php endif; ?>
                <h4 class="pg-mode__title"><?php echo htmlspecialchars($snTitle, ENT_QUOTES, 'UTF-8'); ?></h4>
                <p><?php echo htmlspecialchars($snText, ENT_QUOTES, 'UTF-8'); ?></p>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ADVISOR -->
    <section class="msp-section pg-about" aria-labelledby="advisorTitle">
      <div class="msp-wrap">
        <div class="pg-advisor reveal">
          <div class="pg-advisor__photo">
            <img src="/assets/stepninja/manik-madaan.webp" width="640" height="640" alt="Dr. Manik Madaan" loading="lazy" />
          </div>
          <div>
            <span class="msp-eyebrow">Our advisor</span>
            <h2 id="advisorTitle" class="msp-h2">Developed with Dr. Manik Madaan as advisor.</h2>
            <p class="pg-advisor__text">The USMLE Wise team developed this Qbank with Dr. Manik Madaan's help as an advisor. Dr. Manik is a practicing doctor in the United States who has served four years on a Residency Selection Committee, and a volunteer advisor to USMLE Wise.</p>
            <a class="pg-advisor__link" href="/team/manik-madaan">Read Dr. Manik's profile &rarr;</a>
          </div>
        </div>
      </div>
    </section>

    <!-- PRICING -->
    <section class="msp-section" id="pricing" aria-labelledby="pricingTitle">
      <div class="msp-wrap">
        <div class="msp-head pg-pricing-head reveal">
          <span class="msp-eyebrow">Pricing</span>
          <h2 id="pricingTitle" class="msp-h2">Start free. Unlock everything when you're ready.</h2>
        </div>

        <div class="pg-plans" data-billing="yearly" data-plans>
          <div class="pg-bill-wrap reveal">
            <div class="pg-bill" role="radiogroup" aria-label="Billing period">
              <input class="pg-bill__input" type="radio" name="pg-billing" id="pgBillMonthly" value="monthly" />
              <label class="pg-bill__label" for="pgBillMonthly">Monthly</label>
              <input class="pg-bill__input" type="radio" name="pg-billing" id="pgBillYearly" value="yearly" checked />
              <label class="pg-bill__label" for="pgBillYearly">Yearly</label>
              <span class="pg-bill__thumb" aria-hidden="true"></span>
            </div>
            <span class="pg-bill__save">Save up to 80%</span>
          </div>

          <div class="pg-plans__grid">
            <article class="pg-plan reveal">
              <h3 class="pg-plan__name">Free</h3>
              <p class="pg-plan__tag">For every new student.</p>
              <div class="pg-plan__price"><span class="pg-amt">$0</span></div>
              <p class="pg-plan__bill">Free to start. No card needed.</p>
              <a class="btn btn--outline btn--lg pg-plan__cta" href="<?php echo $snApp; ?>" target="_blank" rel="noopener noreferrer">Start Free</a>
              <ul class="pg-plan__list">
                <li>5 Qbank questions every day</li>
                <li>Full Wise Tutor explanations</li>
                <li>NBME-style Assessment 1</li>
                <li>Daily questions reset at midnight (UTC)</li>
              </ul>
            </article>

            <article class="pg-plan pg-plan--featured reveal">
              <span class="pg-plan__flag">Best for Step 1</span>
              <h3 class="pg-plan__name">Single Step</h3>
              <p class="pg-plan__tag">Everything for Step 1.</p>
              <div class="pg-plan__price">
                <span class="pg-swap" data-for="yearly"><span class="pg-amt">$16.60</span><span class="pg-unit">/month</span></span>
                <span class="pg-swap" data-for="monthly"><span class="pg-amt">$49</span><span class="pg-unit">/month</span></span>
              </div>
              <p class="pg-plan__bill">
                <span class="pg-swap" data-for="yearly">$199.20 billed yearly <span class="pg-save">Save 66%</span></span>
                <span class="pg-swap" data-for="monthly">Billed monthly. Cancel any time.</span>
              </p>
              <a class="btn btn--primary btn--lg pg-plan__cta" href="<?php echo $snApp; ?>" target="_blank" rel="noopener noreferrer">Get Started</a>
              <ul class="pg-plan__list">
                <li>Every Qbank question, 3,800+</li>
                <li>All 4 NBME-style Assessments</li>
                <li>High-Yield mode, 1,740 questions</li>
                <li>Differential tables and Ask AI</li>
                <li>Tutor and Test mode, filtered by system and subject</li>
                <li>Performance reports by system and subject</li>
                <li>Notebook, highlights and strike-outs</li>
                <li>Lab values and calculator beside every question</li>
              </ul>
            </article>

            <article class="pg-plan reveal">
              <h3 class="pg-plan__name">Complete</h3>
              <p class="pg-plan__tag">One membership, Steps 1 to 3.</p>
              <div class="pg-plan__price">
                <span class="pg-swap" data-for="yearly"><span class="pg-amt">$19.93</span><span class="pg-unit">/month</span></span>
                <span class="pg-swap" data-for="monthly"><span class="pg-amt">$99</span><span class="pg-unit">/month</span></span>
              </div>
              <p class="pg-plan__bill">
                <span class="pg-swap" data-for="yearly">$239.20 billed yearly <span class="pg-save">Save 80%</span></span>
                <span class="pg-swap" data-for="monthly">Billed monthly. Cancel any time.</span>
              </p>
              <a class="btn btn--outline btn--lg pg-plan__cta" href="<?php echo $snApp; ?>" target="_blank" rel="noopener noreferrer">Get Started</a>
              <ul class="pg-plan__list">
                <li>Everything in Single Step</li>
                <li>Step 2 CK as it launches</li>
                <li>Step 3 as it launches</li>
                <li>One membership from Step 1 to Step 3</li>
              </ul>
            </article>
          </div>

          <p class="pg-note">Prices in US dollars. Plans also come in 6, 24 and 36-month periods, and the longer you choose, the more you save (up to 35%). You pay once for the period you choose, and the plan renews at the same price until you cancel. Cancel any time; access continues to the end of the paid period. Payments are handled securely by Stripe.</p>
          <p class="pg-note">Want live teaching too? Pair the Qbank with a <a href="/step-1-live-high-yield-crash-course">Step 1 crash course</a>, <a href="/coaching-step1-mastery">Step 1 Mastery</a> or <a href="/coaching-tutoring">1:1 tutoring</a>.</p>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="msp-section pg-about" id="faq" aria-labelledby="faqTitle">
      <div class="msp-wrap">
        <div class="msp-head pg-faq-head reveal">
          <h2 id="faqTitle" class="msp-h2">Questions about our questions.</h2>
        </div>
        <div class="pg-faq__accordion accordion accordion--faq reveal">
          <?php foreach ($snFaqs as $faq): ?>
          <div class="accordion__item">
            <button class="accordion__head" type="button">
              <?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?>
            </button>
            <div class="accordion__body">
              <?php echo $faq['a']; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="pg-cta-wrap">
      <div class="msp-wrap">
        <div class="pg-cta-card reveal" aria-labelledby="ctaTitle">
          <h2 id="ctaTitle" class="msp-h2">Answer your first question in minutes.</h2>
          <p class="msp-sub">Create your free account with email or Google. No card needed.</p>
          <div class="msp-cta-row">
            <a class="btn btn--primary btn--xl" href="<?php echo $snApp; ?>" target="_blank" rel="noopener noreferrer">Get Started for Free</a>
          </div>
        </div>
      </div>
    </section>

    <script type="application/ld+json">
    <?php
    $snPlain = static function (string $html): string {
        return trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($html, ENT_QUOTES, 'UTF-8'))));
    };
    $snOffer = static function (string $name, string $price): array {
        return ['@type' => 'Offer', 'name' => $name, 'price' => $price, 'priceCurrency' => 'USD', 'url' => 'https://stepninja.usmlewise.com/'];
    };
    echo json_encode([
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'               => 'WebApplication',
                'name'                => 'StepNinja',
                'alternateName'       => ['USMLE Wise Qbank', 'StepNinja Qbank'],
                'url'                 => 'https://usmlewise.com/qbank',
                'applicationCategory' => 'EducationalApplication',
                'operatingSystem'     => 'Any (web browser)',
                'description'         => 'Step 1 Qbank with 3,800+ questions, Wise Tutor explanations for every question, 4 NBME-style assessments and a 1,740-question High-Yield mode.',
                'publisher'           => ['@type' => 'Organization', 'name' => 'USMLE Wise', 'url' => 'https://usmlewise.com'],
                'contributor'         => ['@type' => 'Person', 'name' => 'Dr. Manik Madaan', 'url' => 'https://usmlewise.com/team/manik-madaan'],
                'offers'              => [
                    $snOffer('Free', '0'),
                    $snOffer('Single Step (Step 1), monthly', '49'),
                    $snOffer('Single Step (Step 1), 12 months', '199.20'),
                    $snOffer('Complete (Step 1, Step 2 CK and Step 3), monthly', '99'),
                    $snOffer('Complete (Step 1, Step 2 CK and Step 3), 12 months', '239.20'),
                ],
            ],
            [
                '@type'      => 'FAQPage',
                'mainEntity' => array_map(static function (array $faq) use ($snPlain): array {
                    return [
                        '@type'          => 'Question',
                        'name'           => $snPlain($faq['q']),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $snPlain($faq['a'])],
                    ];
                }, $snFaqs),
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    ?>
    </script>

    </main>

    <!-- ============== FOOTER ============== -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
