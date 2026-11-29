# Black Friday Tutoring Funnel Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** A standalone sales page at `usmlewise.com/black-friday-tutoring` that sells the Black Friday 3-session tutoring pack ($120) through the site's built-in payment popup. Every buyer gets an HTML email confirming the payment and saying a team member will contact them. The team gets an email with the buyer's intake answers.

**Architecture:** Mastery (Next.js) gains one new popup product, `bf-tutoring`. It is backed by a hidden course created on first use, so the order, payment, sweep and email lease all reuse the existing guest-order pipeline (`course-popup.ts` → `fulfillGuestOrder`). Two branches are added: the quote carries seat and deadline data, and `sendAccessEmail` sends a tutoring confirmation instead of the course-access email. The website gets a new directory page and a small page script, plus four small, opt-in extensions to the shared `js/course-pay.js` popup.

**Tech Stack:** Mastery uses Next.js 14, TypeScript, Prisma, the Stripe PaymentIntents API and vitest. The website uses plain PHP, vanilla ES5 JS and the USMLE Wise design system (`/assets/usmle-design-system/styles.css`).

**Spec:** `docs/superpowers/specs/2026-11-30-black-friday-tutoring-brief.md`. It holds the text of `~/Downloads/Black Friday Tutoring Brief.pptx` plus the owner's request.

**Repos and worktrees (already created from GitHub `origin/main`; never work in the owner's main checkouts, which are behind):**
- Mastery: `/Users/hassam/Desktop/php/mastery-bf-tutoring`, branch `bf-tutoring`. `node_modules` is a symlink to `../mastery/node_modules` and is gitignored. Test command: `npx vitest run <file>`. Type check: `npx tsc --noEmit -p .`.
- Website: `/Users/hassam/Desktop/php/usmlewise-bf-tutoring`, branch `bf-tutoring`. Local server: `php -S 127.0.0.1:8099 router.php` from that folder.

## Global Constraints

- Offer: 3 one-on-one sessions, 1 hour each (3 hours total). Price **$120** (12000 cents). Anchor price "$300 at $100 an hour". **20 seats**, first come first served. Open to Step 1, Step 2 CK and Step 3 students.
- Deadline: **Monday, Nov 30 2026 (Cyber Monday), 11:59 PM US Eastern**, which is `2026-12-01T04:59:59Z`. It is defined once in Mastery and the page reads it from the quote.
- These rules must be shown on the page, in the popup flow and in the email, word for word: "Valid for 30 days from payment", "24 hours' notice to reschedule", "No refund after session 1".
- The 3 sessions are: Session 1 baseline, Session 2 plan, Session 3 progress check.
- Copy tone (brief, slide 10): helpful, not pushy. **No score guarantees, no made-up testimonials or results.** Say plainly that the session is the same as usual and only the price is lower.
- Count only **paid** seats toward the 20 (brief, slide 8). Seats left = 20 − completed orders for the tutoring course.
- WhatsApp business number: `+1 919 201 5700` (`https://wa.me/19192015700`).
- Team alert recipient: `admin@usmlewise.com`, matching the existing `buildPromoPerkAlertEmail`.
- Mastery product key `bf-tutoring`. Hidden course id `bftutoring3pack202611`, title `Black Friday 1-on-1 Tutoring: 3 Sessions`. Every name below uses these exact strings.
- Funnel page: not linked from the site nav, footer or sitemap; `<meta name="robots" content="noindex, follow">`; includes `partials/meta-pixel.php` and `partials/supermetry.php` like other standalone pages.
- Commit messages: a plain-language first line a non-programmer understands, ending with `Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>`.

## Review Focus

1. **Sold out or deadline passed while the page is open.** `/intent` must refuse with a clear message ("All 20 seats are taken." / "This offer ended on Nov 30."), and the page must switch its CTA to a WhatsApp link. Tests: Task 1 (`refuses when sold out`, `refuses after the deadline`) and Task 4 (manual state check).
2. **Intake text with HTML or very long input.** Each answer is trimmed to 300 characters before it goes into Stripe metadata (500-character limit), and every value is escaped in both emails. Tests: Task 1 (`trims intake`) and Task 2 (`escapes intake`).
3. **Missing required intake when someone calls the API directly** (exam, exam date, struggle, times or terms missing). `/intent` returns a PopupError. Test: Task 1 (`requires intake`).
4. **Existing popup products must behave exactly as before** (Step 1/2/3, Research Wise days): same done text, same promo field, no intake field sent. Tests: the existing `course-popup.test.ts` suite stays green, plus Task 3's manual regression check on `/step-1-live-crash-course`.
5. **The confirm call never arrives** (tab closed). The 15-minute sweep calls `fulfillCoursePopupIntent`, so the intake must come from Stripe metadata, not from the browser. Test: Task 2 (`fulfill passes intake from metadata`).

---

### Task 1: Mastery tutoring product (course, quote, intent)

**Files:**
- Create: `src/lib/bf-tutoring.ts`
- Modify: `src/lib/course-checkout.ts:13-17` (add `BF_TUTORING_COURSE_ID`) and `:75` (add it to `GUEST_CHECKOUT_COURSE_IDS`)
- Modify: `src/lib/course-popup.ts` (`POPUP_COURSE_IDS`, `resolvePopupCourse`, `quoteCoursePopup`, `createCoursePopupIntent`)
- Modify: `src/app/api/course-pay/intent/route.ts` (pass `body.intake`)
- Test: `src/lib/bf-tutoring.test.ts`

**Interfaces:**
- Produces, in `course-checkout.ts`: `export const BF_TUTORING_COURSE_ID = 'bftutoring3pack202611'`.
- Produces, in `bf-tutoring.ts`:
  - `BF_TUTORING_PRODUCT = 'bf-tutoring'`, `BF_TUTORING_PRICE_CENTS = 12000`, `BF_TUTORING_ANCHOR_CENTS = 30000`, `BF_TUTORING_SEATS = 20`, `BF_TUTORING_ENDS_AT = new Date('2026-12-01T04:59:59Z')`.
  - `isBfTutoringCourse(courseId: string): boolean`
  - `ensureBfTutoringCourse(): Promise<string>`: same pattern as `ensureResearchWiseRecordingsCourse`. It never overwrites staff edits, creates the course with `published: false`, `price: 12000`, the title above, a description and no sections, and copies category and cover from `RESEARCH_MASTERCLASS_ID`.
  - `bfTutoringSeatsLeft(): Promise<number>`: `max(0, 20 − count(guestCourseCheckout where courseId = BF_TUTORING_COURSE_ID and completedAt not null))`.
  - `type TutoringIntake = { exam: string; examDate: string; score: string; struggle: string; times: string }`
  - `parseTutoringIntake(raw: unknown): TutoringIntake`. Throws `PopupError` when `exam`, `examDate`, `struggle` or `times` is blank or `terms !== true`. `exam` must be one of `'Step 1' | 'Step 2 CK' | 'Step 3' | 'Other'`. Each field is trimmed and cut to 300 characters; `score` is optional.
  - `intakeToMetadata(i: TutoringIntake): Record<string,string>`: keys `intakeExam, intakeExamDate, intakeScore, intakeStruggle, intakeTimes`.
  - `intakeFromMetadata(meta: Record<string,string>): TutoringIntake | null`: returns null when `intakeExam` is absent.
  - `assertBfTutoringOpen(now?: Date): Promise<number>`: throws `PopupError('This offer ended on Nov 30.')` after `BF_TUTORING_ENDS_AT` and `PopupError('All 20 seats are taken.')` at 0 seats; otherwise returns the seats left.
- Quote for `bf-tutoring` (via `quoteCoursePopup`): the usual fields, `code: ''` (it refuses any promo with the existing promo error), and also `seatsLeft: number`, `seatsTotal: 20`, `endsAt: string (ISO)`, `anchorAmount: 30000`. The quote **does not throw** when sold out or ended, so the page can still render those states. Only `/intent` refuses.
- `createCoursePopupIntent` input gains `intake?: unknown`. For the tutoring course it calls `assertBfTutoringOpen()` and `parseTutoringIntake(input.intake)`, then spreads `intakeToMetadata` into the PaymentIntent metadata. Every other course ignores `intake`.

`PopupError` lives in `course-popup.ts` and `bf-tutoring.ts` needs it, which would be a circular import. Move `PopupError` into a new `src/lib/popup-error.ts` and re-export it from `course-popup.ts` (`export { PopupError } from './popup-error'`), so existing imports keep working.

- [ ] **Step 1: Write failing tests** in `src/lib/bf-tutoring.test.ts`. Mock prisma, stripe and guest-course-checkout the same way `course-popup.test.ts` does, and add `guestCourseCheckout.count`. Tests:
  - `quotes $120 with seats and deadline`: with `course.findFirst` → `{ id: 'bftutoring3pack202611', title: '…', price: 12000 }` and `count` → 5, `quoteCoursePopup('bf-tutoring','')` matches `{ courseId: 'bftutoring3pack202611', amount: 12000, seatsLeft: 15, seatsTotal: 20, anchorAmount: 30000, endsAt: '2026-12-01T04:59:59.000Z' }`.
  - `rejects promo codes`: `quoteCoursePopup('bf-tutoring','STEP100')` rejects with `PopupError`.
  - `requires intake`: `createCoursePopupIntent(stripe, { courseId:'bf-tutoring', promo:'', ...buyer, intake: { exam:'Step 1', examDate:'', struggle:'x', times:'x', terms:true } })` rejects with `PopupError`. Also reject when `terms` is missing and when `exam:'Step 9'`.
  - `trims intake`: a valid intake with a 1000-character `struggle` produces `m.pi.create` metadata where `intakeStruggle.length === 300` and `intakeExam === 'Step 1'`.
  - `refuses when sold out`: `count` → 20 makes intent reject with message `All 20 seats are taken.`, and `m.order.create` is not called.
  - `refuses after the deadline`: `assertBfTutoringOpen(new Date('2026-12-01T05:00:00Z'))` rejects with `This offer ended on Nov 30.`.
  - `ignores intake for other courses`: a Step 2 intent with an `intake` object writes no `intakeExam` metadata key.
- [ ] **Step 2: Run `npx vitest run src/lib/bf-tutoring.test.ts`.** Expect FAIL (module not found).
- [ ] **Step 3: Implement** the files listed above. In `resolvePopupCourse`, map `'bf-tutoring'` (and the raw course id) to `ensureBfTutoringCourse()`. Add the course id to `POPUP_COURSE_IDS`. In `quoteCoursePopup`, merge the four extra fields when `isBfTutoringCourse(course.id)`. Pass `intake: body.intake` in `intent/route.ts`.
- [ ] **Step 4: Run `npx vitest run src/lib/bf-tutoring.test.ts src/lib/course-popup.test.ts src/lib/course-checkout.test.ts`.** Expect all PASS.
- [ ] **Step 5: Run `npx tsc --noEmit -p .`.** Expect no new errors; compare against `git stash`-free baseline output if errors already exist on main.
- [ ] **Step 6: Commit** with `git commit -m "Learning platform can now sell the Black Friday 3-session tutoring pack (\$120, 20 seats, ends Nov 30) from the website popup"`.

### Task 2: Mastery confirmation emails (buyer and team)

**Files:**
- Create: `src/lib/bf-tutoring-email.ts`
- Modify: `src/lib/guest-course-checkout.ts` (`GuestOrderReceipt` gets `intake?: TutoringIntake | null`, passed into `sendAccessEmail`; new branch)
- Modify: `src/lib/course-popup.ts` `fulfillCoursePopupIntent` (passes `intake: intakeFromMetadata(meta)`)
- Test: `src/lib/bf-tutoring-email.test.ts`; add one case to `src/lib/course-popup.test.ts`

**Interfaces:**
- Consumes: `TutoringIntake`, `intakeFromMetadata`, `isBfTutoringCourse` and `BF_TUTORING_*` from Task 1; `EmailParams` and `sendEmail` from `./email`; `orderReference` from `guest-course-checkout.ts`.
- Produces:
  - `buildBfTutoringConfirmationEmail(p: { name: string; email: string; receipt: { reference: string; paidAt: Date; amount: number; currency: string } }): EmailParams`
    - Subject: `Payment received: your 3 tutoring sessions with USMLE Wise`.
    - HTML, styled like `step23-live-email.ts` (Arial, max-width 620px, `#152a47` headings, a receipt table built with the same `row()` helper):
      1. "Hi {name}, your payment is received."
      2. A highlighted box: **"A member of our team will contact you on WhatsApp within 24 hours** to match you with a mentor and book session 1."
      3. "What happens next": mentor matched to your exam and goals; Session 1 baseline; Session 2 plan; Session 3 progress check; each session is one hour, one-on-one.
      4. A receipt table: Order ({reference}), Paid on (long date in America/New_York), 3 one-on-one sessions, Total `$120.00 USD`.
      5. Terms: the three rule lines verbatim from Global Constraints.
      6. "Questions? WhatsApp us at +1 919 201 5700" (a link to `https://wa.me/19192015700`) or `admin@usmlewise.com`.
    - The HTML **never** contains a login or password-setup link.
  - `buildBfTutoringTeamAlertEmail(p: { name; email; phone: string | null; intake: TutoringIntake | null; reference: string }): EmailParams`. Sent to `admin@usmlewise.com`. Subject: `New tutoring pack: {name} ({intake.exam or 'exam not given'}), contact within 24h`. Body: a table of name, email, WhatsApp (as a `wa.me` link built from the phone's digits), exam, exam date, latest score, biggest struggle, preferred times, and order reference, then the line "Next: match a mentor (Shivani) and message them on WhatsApp within 24 hours."
- In `sendAccessEmail`: when `isBfTutoringCourse(order.courseId)`, send `buildBfTutoringConfirmationEmail`, **skip** creating a password-reset token, mark `emailSentAt` the same way the other branches do, then send the team alert. A failed team alert is caught and logged as `TUTORING ALERT NOT SENT: …`, so it never fails the purchase (same pattern as `alertPromoPerk`). Skip `sendBundledCourseEmails` and `alertPromoPerk` for this course.

- [ ] **Step 1: Write failing tests** in `src/lib/bf-tutoring-email.test.ts`. Mock `@/lib/site-settings` the way `purchase-email.test.ts` does. Tests:
  - `confirms payment and promises contact`: html contains `A member of our team will contact you on WhatsApp within 24 hours`, `$120.00 USD`, `Valid for 30 days from payment`, `No refund after session 1`, and `wa.me/19192015700`; it contains neither `reset-password` nor `/login`; `to === buyer email`.
  - `escapes intake`: the team alert with `name: '<b>x</b>'` and `struggle: '<script>'` contains `&lt;script&gt;` and does not contain `<script>`; `to === 'admin@usmlewise.com'`; for phone `'+92 300 1234567'` it contains `wa.me/923001234567`.
  - `handles missing intake`: the team alert with `intake: null` still builds and its subject contains `exam not given`.
- [ ] **Step 2: Add `fulfill passes intake from metadata`** to `course-popup.test.ts`. A retrieved PaymentIntent with `metadata: { product:'course_popup', guestOrderId:'o1', courseId:'bftutoring3pack202611', buyerEmail:'a@b.test', intakeExam:'Step 2 CK', intakeExamDate:'2027-02', intakeScore:'', intakeStruggle:'timing', intakeTimes:'evenings EST' }` and `status:'succeeded'` leads to `m.fulfill` being called with `expect.objectContaining({ intake: { exam:'Step 2 CK', examDate:'2027-02', score:'', struggle:'timing', times:'evenings EST' } })`.
- [ ] **Step 3: Run both test files.** Expect FAIL.
- [ ] **Step 4: Implement** the email builders, the receipt field and the `sendAccessEmail` branch.
- [ ] **Step 5: Run `npx vitest run`** (the full suite) and `npx tsc --noEmit -p .`. Expect everything PASS with no new type errors.
- [ ] **Step 6: Commit** with `git commit -m "Tutoring pack buyers now get a 'payment received, our team will contact you' email, and the team gets their intake answers"`.

### Task 3: Website popup supports the tutoring product

**Files:**
- Modify: `js/course-pay.js`
- Modify: `partials/course-pay.php:28` (wrap the text "instant access on our learning platform" in `<span id="cpItemNote">`)

**Interfaces:**
- Consumes: the Mastery `/quote` and `/intent` behaviour from Task 1 (product key `bf-tutoring`, `intake` body field).
- Produces:
  - A `COURSES['bf-tutoring']` entry: `{ eyebrow: 'Black Friday tutoring', item: '3 one-on-one tutoring sessions', sub: '3 × 1-hour sessions', note: 'a team member contacts you within 24 hours', price: 12000, noPromo: true, service: true, intakeForm: 'bftIntake' }`.
  - `openDialog` sets `#cpItemNote` to `c.note` or the default `instant access on our learning platform`, and hides `#cpPromoField` when `c.noPromo`. Check whether this already happens for `research-wise-days`, and keep it working.
  - Submit: when `c.intakeForm`, add `body.intake` = every named field of `document.getElementById(c.intakeForm)` (checkboxes become booleans, everything else a trimmed string).
  - `finish()` when `c.service`: done text `Payment received. A member of our team will contact you on WhatsApp within 24 hours to match your mentor and book session 1. Your receipt is on its way to {email}.`; hide `#cpDoneGo`; the `/confirm` response does not change this text.
  - `window.uwCoursePay = { open: function (id) { … } }`: opens the popup for a known product id; unknown ids do nothing.
- [ ] **Step 1: Make the edits.** All of the new behaviour is gated on the new config flags, so the existing products take no new code paths.
- [ ] **Step 2: Run `node --check js/course-pay.js` and `php -l partials/course-pay.php`.** Expect no errors.
- [ ] **Step 3: Regression check.** Start the local server, open `http://127.0.0.1:8099/step-1-live-crash-course` with Playwright, and click a buy button. The popup opens with the promo field visible and the text "instant access on our learning platform". Expect no console errors.
- [ ] **Step 4: Commit** with `git commit -m "Website payment popup can now sell services like tutoring: no promo box, intake answers sent with the payment, and a 'we will contact you' confirmation"`.

### Task 4: The funnel page

**Files:**
- Create: `black-friday-tutoring/index.php`
- Create: `js/bf-tutoring.js`
- Create: `styles/bf-tutoring.css`
- Copy the brief into `docs/superpowers/specs/2026-11-30-black-friday-tutoring-brief.md` if it is not already committed.

**Interfaces:**
- Consumes: `window.uwCoursePay.open('bf-tutoring')` from Task 3. Mastery `POST https://mastery.usmlewise.com/api/course-pay/quote` with a text/plain body `{"courseId":"bf-tutoring"}`, which returns `seatsLeft`, `seatsTotal`, `endsAt` and `amount`. Note: CORS only allows usmlewise.com, so locally the quote fails and the page falls back to its static content.
- Head: copy the standalone-page head of `step-1-live-crash-course/index.php` (GA tag, `partials/meta-pixel.php`, `partials/supermetry.php`, fonts, design-system CSS) and add `noindex, follow`. Title: `3 One-on-One USMLE Tutoring Sessions for $120 | Black Friday | USMLE Wise`. Include `partials/course-pay.php` before `</body>`, then `js/course-pay.js` and `js/bf-tutoring.js` (defer, `?v=filemtime`).
- Page sections, in order. Copy comes from the brief; do not invent results.
  1. **Hero:** eyebrow "Black Friday · Ends Monday, Nov 30"; headline "3 one-on-one tutoring sessions for $120"; sub-headline "One hour each with a USMLE Wise mentor, for Step 1, Step 2 CK and Step 3. Usually $300."; a price block with $300 struck through and $120; a seat line `<span data-bft-seats>Only 20 seats</span>`; a countdown `<span data-bft-countdown>`; a primary CTA `Reserve my seat` linking to `#bft-start`; a secondary WhatsApp link "Ask a question on WhatsApp".
  2. **What you get:** three cards: Session 1 Baseline (where you stand, from your latest practice questions and scores); Session 2 Plan (a study plan built around your exam date and weak areas); Session 3 Progress check (what improved and what to do next).
  3. **Who it's for:** Step 1, Step 2 CK and Step 3 students who want one-on-one help: a stuck score, a plan, or exam timing.
  4. **How it works:** 1 Fill in a few details and pay; 2 Our team messages you on WhatsApp within 24 hours; 3 We match you with a mentor; 4 Book your 3 sessions within 30 days.
  5. **Honest price note:** "$100 an hour normally. Same sessions, same mentors, only the price is lower until Monday."
  6. **Terms:** the three rules verbatim.
  7. **FAQ** (`<details>`): Can I get a refund? (Before session 1, yes; not after session 1 is delivered.) Can I reschedule? (Yes, with 24 hours' notice.) Which exam? (Step 1, Step 2 CK or Step 3.) When do I use my sessions? (Within 30 days of payment.) What happens after I pay? (Team on WhatsApp within 24h.)
  8. **`#bft-start` intake form** `<form id="bftIntake" novalidate>`. Field `name`s must match the `TutoringIntake` keys: `exam` (select: Step 1, Step 2 CK, Step 3, Other; required), `examDate` (`type="month"`, label "Planned exam date"; required), `score` (text, "Latest practice score or NBME (optional)"), `struggle` (textarea, "Biggest struggle right now"; required), `times` (text, "Preferred session times and time zone"; required), `terms` (checkbox "I have read the terms: valid 30 days from payment, 24 hours' notice to reschedule, no refund after the first session is delivered."; required). The submit button reads `Continue to payment · $120`. A note under it says "Name, email and WhatsApp are on the next step."
- `js/bf-tutoring.js` (ES5 IIFE):
  - `fetchQuote()` posts to the quote endpoint. On success it sets `[data-bft-seats]` to `{seatsLeft} of {seatsTotal} seats left` and starts the countdown to `endsAt`. On failure it keeps the static text and uses the fallback deadline `2026-12-01T04:59:59Z`.
  - `renderCountdown(endsAtMs)`: `Ends in {d}d {h}h {m}m`, ticking every 30 seconds, or `Offer ended` when the deadline has passed.
  - `setClosed(message)`: when `seatsLeft === 0` or the deadline has passed, disable the form's submit button, show the message (`All 20 seats are taken.` or `This offer ended on Nov 30.`) and show a WhatsApp link "Message us to join the next round".
  - Intake submit: run `form.checkValidity()`; when invalid, focus the first invalid field and show the inline message `Please fill in the required fields.`; when valid, call `window.uwCoursePay.open('bf-tutoring')`. If `window.uwCoursePay` is missing, show `Checkout could not load. Please message us on WhatsApp at +1 919 201 5700.`
- Design: use design-system tokens and classes (`.btn .btn--primary`, `var(--r-md)` and similar). Layout is mobile-first, with one column under 720px. Every CTA is at least 44px tall. No external images are required.

- [ ] **Step 1: Build the page, the script and the styles.**
- [ ] **Step 2: Run `php -l black-friday-tutoring/index.php` and `node --check js/bf-tutoring.js`.** Expect no errors.
- [ ] **Step 3: Check the page with Playwright** on the local server at `http://127.0.0.1:8099/black-friday-tutoring/`, at 390px and 1280px wide. Checks: the hero shows $120 and a struck-through $300; the terms text appears; submitting the empty form shows `Please fill in the required fields.` and does not open the popup; filling the form and submitting opens `#cpPay` with the eyebrow "Black Friday tutoring", the price `$120` and no promo field. Take screenshots into the scratchpad. To check the sold-out state, call `setClosed('All 20 seats are taken.')` from the console and confirm the CTA is disabled and the WhatsApp link shows.
- [ ] **Step 4: Confirm the page is not linked anywhere.** Run `grep -rn "black-friday-tutoring" --include=*.php . | grep -v "^./black-friday-tutoring/"`; expect no hits, apart from the `sitemap.php` exclusion if one is needed.
- [ ] **Step 5: Commit** with `git commit -m "New Black Friday tutoring sales page (3 one-on-one sessions for \$120) at usmlewise.com/black-friday-tutoring, with on-page payment"`.

### Task 5: Release (run by the controller, not a subagent)

- [ ] Mastery: `git fetch` and rebase `bf-tutoring` onto `origin/main`, run the full vitest suite and `npx next build`, then push to `main`. Watch the deploy workflow until it succeeds. Smoke-test with `curl -s -X POST https://mastery.usmlewise.com/api/course-pay/quote -H 'Content-Type: text/plain' -d '{"courseId":"bf-tutoring"}'`, which should show `amount 12000, seatsLeft 20`. Run the same call for `step1-live` and expect it unchanged.
- [ ] Website: rebase onto `origin/main`, push to `main`, wait for the deploy, then confirm with `curl -s https://usmlewise.com/black-friday-tutoring/` that the page returns 200 and contains `noindex`.
- [ ] Leave a morning summary for the owner: the URL, what was verified, what was not (no real card charge was made), and how to change the deadline or the seat count.
