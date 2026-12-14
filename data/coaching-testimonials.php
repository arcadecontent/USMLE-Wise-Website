<?php
/**
 * Coaching testimonial screenshots (shared).
 *
 * One list for every coaching page on the main site. The section that shows
 * them is partials/testimonial-wall.php; a page asks it for what it needs
 * (see the settings at the top of that file) and it picks from this list.
 *
 * Images live in /assets/shared-testimonials/coaching/ as compressed WebP,
 * one copy of each screenshot, about 900px wide at most.
 *
 * ---------------------------------------------------------------------------
 * ADDING A SCREENSHOT
 *   1. Save it as WebP in assets/shared-testimonials/coaching/ with a name that
 *      says what it is (step-2-score-262.webp), not a number.
 *   2. Add one line below. Width and height are the file's real pixel size.
 *
 * FIELDS (in order)
 *   file      File name inside the folder above.
 *   exam      step1 | step2 | step3 | any     "any" = not tied to one exam.
 *   programs  list of: crash-course, mastery, nbme, tutoring, general
 *             Which program the message is about. "general" fits all of them.
 *   alt       Plain description of what the screenshot shows. No student names.
 *   w, h      Pixel width and height.
 *
 * BEFORE ADDING ONE
 *   - Check the student is happy to be shown.
 *   - Cover full names on score reports, USMLE IDs, emails and phone numbers.
 *   - Skip messages that mention another brand or an old product name.
 *
 * Step 3 pages show the four 'step3' screenshots first, then the "any" ones and
 * then Step 2. The standalone Step 3 enrollment page uses the same files.
 * ---------------------------------------------------------------------------
 */
return [
    'dir' => '/assets/shared-testimonials/coaching/',
    'shots' => [
        ['step-1-pass-crash-course-useful.webp', 'step1', ['crash-course'], 'Step 1 pass: a student confirms the Step 1 Ultra High Yield Crash Course was very helpful', 884, 1364],
        ['step-1-pass-crash-course-nbme-prep.webp', 'step1', ['crash-course'], 'Step 1 pass: a student who took the crash course shares their NBME scores and result', 506, 900],
        ['step-1-score-260.webp', 'step1', ['general'], 'Step 1 score of 260 shared with thanks', 900, 954],
        ['step-1-score-268.webp', 'step1', ['general'], 'Step 1 score of 268 shared with thanks', 900, 1276],
        ['step-1-pass-mentors-group-sessions.webp', 'step1', ['mastery', 'tutoring'], 'Step 1 pass: a student praises the mentors, daily schedule and group sessions', 900, 1078],
        ['first-aid-classes-review.webp', 'step1', ['mastery'], 'A student reviews the First Aid classes: clear explanations and questions built into the lectures', 900, 934],
        ['step-1-score-265.webp', 'step1', ['general'], 'Step 1 score of 265 shared by a student', 900, 1904],
        ['step-1-pass-last-minute-advice.webp', 'step1', ['general'], 'Step 1 pass: a student says last-minute advice was gold', 900, 1026],
        ['step-1-pass-thanks-resources.webp', 'step1', ['general'], 'Step 1 pass: a student thanks the team for guidance on resources', 900, 1000],
        ['step-1-pass-dedicated-prep-support.webp', 'step1', ['tutoring'], 'Step 1 pass: a student thanks the team for replying during dedicated prep', 900, 988],
        ['step-1-score-259.webp', 'step1', ['general'], 'Step 1 score of 259 shared by a student', 900, 1254],
        ['masterclass-step-1-2026-thanks.webp', 'step1', ['general'], 'Email thanking the team for the Step 1 (2026) masterclass', 706, 554],
        ['step-1-self-assessment-248.webp', 'step1', ['general'], 'A student shares a 248 on the Step 1 self-assessment and thanks the team', 890, 1000],
        ['step-1-pass-short-message.webp', 'step1', ['general'], 'Short message from a student who passed Step 1', 900, 294],
        ['nbme-scores-up-online-course.webp', 'step1', ['crash-course'], 'A student says the online course helped raise their NBME scores', 900, 1020],
        ['course-game-changer-pass.webp', 'any', ['general'], 'A student calls the course a total game changer after getting their official pass result', 778, 850],
        ['score-up-more-than-50-points.webp', 'any', ['general'], 'A student says their score went up by more than 50 points', 810, 584],
        ['nbme-253-classes-helped.webp', 'any', ['nbme'], 'A student reports a 253 on an NBME and says the classes helped so much', 900, 772],
        ['nbme-classes-game-changer.webp', 'any', ['nbme'], 'A student calls the NBME classes a game changer and praises the mentor', 900, 326],
        ['every-video-helps-feedback.webp', 'any', ['general'], 'A student says every video helps and has changed how they look at questions', 900, 1320],
        ['step-2-score-272-crash-course.webp', 'step2', ['crash-course'], 'Step 2 score of 272: a student thanks the crash course team and every tutor', 776, 1028],
        ['step-2-score-280-plus.webp', 'step2', ['general'], 'Step 2 score of 280 plus: a student thanks the team', 900, 386],
        ['step-2-score-265-clinical-reasoning.webp', 'step2', ['general'], 'Email from a student who scored 265 on Step 2 CK and says learning to think through clinical reasoning changed how the questions felt', 684, 1000],
        ['step-2-score-262.webp', 'step2', ['general'], 'Step 2 score of 262 shared with thanks for the guidance', 900, 1014],
        ['step-2-score-259.webp', 'step2', ['general'], 'Step 2 score of 259 shared by a student', 900, 1126],
        ['step-2-score-255.webp', 'step2', ['general'], 'Step 2 pass with a 255 shared by a student', 900, 740],
        ['step-2-score-254.webp', 'step2', ['general'], 'Step 2 CK score of 254 shared by a student', 900, 500],
        ['step-2-score-263-chat.webp', 'step2', ['general'], 'Step 2 score of 263 shared by a student', 900, 1742],
        ['step-2-score-272-chat.webp', 'step2', ['general'], 'Step 2 score of 272 shared by a student', 900, 1200],
        ['step-2-score-253.webp', 'step2', ['general'], 'Step 2 score of 253 shared by a student who had earlier setbacks on Step 1', 900, 790],
        ['step-2-score-263-email.webp', 'step2', ['general'], 'Email from a student who scored 263 on Step 2 CK', 706, 548],
        ['step-2-ck-245-up-from-229.webp', 'step2', ['general'], 'Step 2 CK score of 245, up from 229 on Step 1', 808, 722],
        ['step-1-255-step-2-260.webp', 'step2', ['general'], 'A student shares a Step 1 score of 255 and a Step 2 CK score of 260', 900, 1456],
        ['step-3-score-223-crash-course.webp', 'step3', ['crash-course'], 'Step 3 pass with a 223: a student says the Step 3 crash course conveniently summed up the First Aid concepts', 900, 1032],
        ['step-3-pass-mock-exam-guidance.webp', 'step3', ['nbme', 'tutoring'], 'Step 3 pass: a student thanks their mentor for guidance on when to take the mock exams and for helping find their mistakes', 642, 1090],
        ['step-3-pass-phew.webp', 'step3', ['general'], 'A student tells their mentor they passed Step 3', 900, 1012],
        ['step-3-pass-two-friends.webp', 'step3', ['general'], 'Two students share in a group chat that they both passed Step 3', 900, 764],
    ],
];
