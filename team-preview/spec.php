<?php
require_once __DIR__ . '/gate.php';
require_once __DIR__ . '/../lib/Parsedown.php';

// Source: SPEC.md in the mockups folder (build-team-preview.mjs embeds it here
// so the raw Markdown is never served as a static file).
$md = <<<'SPEC_MD_END'
# Mastery platform: developer handoff

Companion to the clickable mockups. Open `index.html` in a browser to start. Every screen also has a **Dev notes** button (top bar) with the behavior for that screen. This document is the same information in one place, plus the data model and the open questions.

All names, emails, dates and numbers in the mockups are invented.

## 1. What the platform is

A place for students to watch **recorded courses** and download the **files** that go with them, and for staff to manage those courses.

- Two kinds of user, one login: **students** and **staff**.
- Every course is recorded. Each lesson is a video plus attached files (slides, PDFs, Word docs, spreadsheets).
- Some courses are run several times. Each run is a **cohort** (for example, Step 1 Crash Course: Feb, May, Aug, Nov 2026). Self-paced courses have one cohort.

## 2. The one rule that shapes the design: cohorts

> A student who owns a course can watch **every cohort** of it, and chooses which one to watch.

- "Their cohort" (the one they enrolled in) is only the **default** they land on. It never locks them out of the others.
- The selected cohort is remembered per student, per course, and lives in the URL (`?c=step1-crash&h=aug26`).
- **Progress is per recording**, so Day 3 watched in August does not mark Day 3 in November as done. (See open question A.)
- **Switching cohort keeps your place.** Switching while on Day 4 Part 2 opens Day 4 Part 2 of the new cohort, and a toast says so. If that session does not exist there (older cohorts can differ), land on the nearest earlier day and explain why.
- An **upcoming** cohort is selectable, but its lessons are locked ("Opens Dec 8") until staff upload each recording.
- A course with **one** cohort hides the cohort selector entirely.

Where it appears: course page (a row of chips, see below), lesson page (compact picker above the lesson list), files library (filter), staff editor (tabs), staff students panel (default cohort).

**It has to stay compact however many cohorts there are.** A course can run every month, so the selector never shows one card per cohort and is not a carousel. The pattern, on the course page and the staff editor alike:
- A short row of chips: the newest few, plus always the cohort being watched and the student's own. About 5 on the course page, 4 tabs in the staff editor.
- **All N cohorts**, a dropdown listing every cohort: dates, instructor, tags (Your cohort, Latest, Starts ...) and the student's progress in each. A search box appears above 8 cohorts, and year headings appear once the cohorts span more than one year.
- On the course page, one line under the chips shows the selected cohort's dates, instructor, tag and progress.
- With 6 or fewer cohorts every cohort is a chip and there is no dropdown. With one cohort the whole selector is hidden.
- On a phone the chips are replaced by the dropdown alone.
- Picking a cohort from the dropdown brings it into the chip row, so the selection is never hidden.

## 2b. Free previews and free courses

Two ways to let people in without paying. Both are set by staff.

- **Free preview lesson.** Any lesson of a paid course can be marked "Free preview". A student who is not enrolled can watch just that lesson, video only. Files, notes and progress tracking stay locked until they enroll.
- **Completely free course.** A course with price 0 shows "Free" instead of a price. Every lesson can be watched, and the button is "Start free course": one click adds it to My courses (no checkout), where files and progress tracking work like any other course.

Where it shows:
- **All courses:** a free course shows a green "Free"; a paid course shows its price.
- **Course overview:** preview lessons have a green play icon, a "Free preview" badge and are clickable; the module header says "1 free". Everything else is locked. Free course: every lesson is open and the price reads Free.
- **Lesson page for someone not enrolled:** a lean view with the player, a banner ("Free preview. Enroll to unlock the other 15 lessons, the files and your progress" with the Enroll button), the whole course on the right with locked lessons visible but closed, and Overview and Lessons tabs only. At the end of the video the next free lesson plays if there is one, otherwise the video area invites them to enroll. Typing the address of a locked lesson shows the same locked state.
- **Staff course editor:** a "Free preview" switch inside each lesson (and a badge on the row, plus a count next to the Lessons heading), and a Paid / Free control with a price in the Course page panel.

## 2c. Categories

Categories are Step 1, Step 2 CK, Step 3, Match and Research. A course has **one main category** and can also be listed under others. The main one is printed on the course card and the page heading; the course shows up under every category chip in All courses. Staff set this in the course editor (Course page panel: Categories, plus Main category). A course needs at least one category; removing the main one promotes the next. The course overview lists them in the About tab, main first.

## 2d. Staff bulk tools and merging courses

**Import students** (`staff/import-students.html`, reached from Students). Upload a CSV (or paste cells from a spreadsheet), review every row, then import. Only `name` and `email` are required; `course` and `cohort` are optional per row (blank cohort means the latest open one). Columns can be in any order when the first row has headings; `first name` and `last name` columns also work; commas, semicolons and tabs are all accepted. Rows are checked and labeled: Ready, Already a student, Duplicate (same email twice in the file), and Needs fixing (missing or invalid email, missing name, unknown course or cohort). Problem rows can be fixed in place or removed; rows still needing attention are left out. Options: a default course (and cohort) for rows that name none, whether people who already have an account are skipped or get the course added, and whether to send invitation emails. The result screen counts created / updated / skipped, offers the skipped rows as a CSV with the reason for each, and has an Undo. New students show as **Invited** in Students until they first sign in. Excel files are refused with a "Save as CSV" instruction. Limit shown: 5,000 rows.

**Bulk assign** (Students). A checkbox column (the header box selects everyone in the current view) opens a bar with **Assign to a course**; the **Bulk assign** header button does the same from a pasted list of emails. The side panel shows who will get the course and who already has it (skipped), the starting cohort when the course has several, an email switch, and one button, then a toast with Undo. Assigned courses are recorded as granted by staff, no payment taken.

**Merge courses** (`staff/merge-courses.html`, from the Courses header, the Merge button on a separate course's row, or the Merge a course tab in the editor). Turns a separate course into a cohort of another: choose the course to merge, the course it joins (a likely match is suggested), the new cohort's name and dates; a plain-language list shows what will happen (recordings matched to the target's Day/Part slots, files, students and their progress move across, **access widens both ways**, price, old website page redirected or removed, email) before an inline confirm. Afterwards the cohort shows "merged in from ..." in its settings, and a Recent merges list offers Undo. A cohort cannot reuse an existing cohort's name.

## 2e. Analytics

Staff screen `staff/analytics.html` (sidebar item **Analytics**, also reached from the Overview cohorts table). It answers four questions, one tab each (Overview, Sales, Content, Cohorts), under one row of filters.

**Filters (one row above the tabs; they scope every number, chart and table below).** Date range (7 days, 30 days, 90 days, all time), course, and cohort (enabled once a course is picked, and listing only cohorts that have enrolled students). The choice is remembered in the browser and can be set from the URL (`?c=step1-crash&h=nov26&r=7`). Underneath, one line states the exact dates, the comparison period, the scope and when the data was last updated. While figures reload the page dims slightly instead of flashing.

**Overview: is anyone watching, and when?**
- A strip of five headline numbers: students watching, hours watched, lessons finished, new enrollments (each with the change against the previous period of the same length, and a 12-point trend line) and average progress (a bar).
- Three plain-language highlights that point at something to do (watch time up or down and which cohort drives it; the lesson that loses the most students, with a button to the Content tab; the busiest time of day).
- Students watching each day (line chart; triangles mark cohort start dates; labels for the peak and the latest value).
- When students watch (heat map, weekday by two-hour block, in one stated time zone).
- New enrollments (stacked columns per day or week, one fixed color per course).

**Content: which lessons lose people, and which files get used?**
- Where students drop off: for one course, the share of students who finished each lesson, grouped by day. The three biggest drops are highlighted. Beside it, the five biggest drop-offs with the change in points, the path ("from 66% to 55%") and a link that opens that lesson in the course editor. With "All courses" it shows the largest course and says so. Cumulative, so the date range does not change it.
- Most rewatched lessons (a high rate often means a hard topic or an unclear explanation) and most downloaded files, both as ranked bars.

**Sales: how much did we make, and what did offers do?**
- Five headline numbers with the change against the previous period: **net revenue**, **orders**, **average order**, **discounts given** (its arrow is grey on purpose: more discounting is a choice, not good or bad) and **refunds** (up is shown as a warning).
- Three highlights: revenue change and where it came from, the share of orders that used an offer and which one earned the most, and the next scheduled sale. Offer highlights link to Promotions (2g).
- Revenue (stacked columns, per day or per week, one fixed color per course); revenue by course (or, with one course picked, by cohort: the cohort a student joined through); how students paid (full price, with a coupon, on sale: orders, share and discount given).
- An **Offers** table: every coupon and sale used in the period and ones running now, with discount, orders, revenue, discount given, share of orders and status. A row opens that offer on the Promotions page.
- Net revenue is what students paid after coupons and sales, minus refunds, counted on the day of the order. Orders are paid enrollments (free seats added by staff are not orders). A coupon and a sale never add up: the student gets whichever price is lower. Revenue is in US dollars. Export CSV on this tab gives one row per day: orders, gross sales, discounts, refunds, net revenue.

**Cohorts: how far has each cohort got, and who has gone quiet?**
- A table of every cohort with students: dates, students, a thin bar splitting them into finished / in progress / not started, finished %, average progress, students watching this week and status. A row opens the cohort in the course editor.
- Students who have gone quiet: the same stalled and inactive people as on the Students page, each with a View link.

**Every chart:** a "Table view" button swaps it for the same numbers as a table; hovering shows one tooltip with every value at that point; Tab to a chart and the arrow keys move through it and show the same tooltip; colors are never the only signal (legends, direct labels, tooltips). **Export CSV** downloads the daily series for the current filters. On a phone the tables become one card per row.

**Definitions (proposed).** Students watching: distinct students with at least a minute of playback in the period. Hours watched: playback time, not time the page was open. Lessons finished: the student reaches the end (suggest 90% of the video). New enrollments: a student's first enrollment in a course. Average progress: finished lessons divided by lessons in the cohort, averaged over students, only for cohorts that have started. Each headline number is compared with the previous period of the same length (not shown for "all time").

**What the real build has to record.** A playback heartbeat every 15 to 30 seconds (student, lesson, position, time), a lesson-finished event, a file-downloaded event and enrollment records. Roll up per cohort per day overnight so the page stays fast, and show an "Updated at" time. Pick one time zone for "when students watch".

All numbers in the mockup are invented and generated from a few rules (cohort launches spike, evenings are busy, late lessons lose people).

## 2f. New course

Staff screen `staff/new-course.html`, opened from **New course** on the Courses page (also in staff search). Four short steps beside a live preview of the course card as students will see it in All courses.

1. **Basics.** Title, a one-line description (160 characters, shown on the card and at the top of the course page), categories with a main one, and a cover: a photo already used on the site, an upload (resized in the browser in the mock), or the generated title card.
2. **Lessons.** How students take it: **in cohorts** (dated runs; the first cohort's name, dates and instructor are set here, and the name fills in from the start month) or **on demand** (one set of lessons, no dates). Then an optional **lesson plan**: groups called Day, Module, Week or Session, each with lesson titles. It can be typed (Enter adds the next lesson, Backspace on an empty one removes it), copied from another course, or skipped.
3. **Price and page.** Paid (amount) or Free; which planned lessons are free previews; the About text; up to six "what you will learn" points; mentors; the optional website link.
4. **Review.** Every answer grouped by step with an Edit link back to it, and a plain list of what creating it does.

**Checks.** Each step is checked when moving on: title (at least 3 characters, not the name of an existing course), description, at least one category, the first cohort's name and dates (end not before start), a title for every group that has lessons, a price of at least $1 when paid, and a full web address if one is given. Problems show under the field and focus moves to the first one.

**Not a new run.** If the title looks like an existing course with a date added ("Step 1 Crash Course January 2027"), step 1 asks whether it is a new run and offers to add a cohort to that course instead. This prevents the duplicates that later need Merge courses (2d). It never blocks.

**Draft, then publish.** Create course saves a **draft** and opens it in the course editor: planned lessons show as "Awaiting recording", the cohort has 0 students, and a Draft bar offers **Publish course** (inline confirm stating the price, and warning when nothing is recorded yet) and **Delete draft** (inline confirm). A published course appears in All courses for students and can be unpublished; people who already enrolled keep access. Preview as student shows a draft with a "Draft preview" bar, and enrolling is disabled there.

**No recordings yet.** Until videos are uploaded, the student-facing pages never show invented lengths or files: the card says "Starts Jan 11 · 17 lessons" or "recordings coming", lessons show "Opens Jan 11" (dated cohort) or "Coming soon", and empty About sections are left out.

**Saved as you go.** The form is kept in the browser while it is filled in and offered back ("Picking up the course you started earlier", with Start over). The real build should keep it on the server per staff member.

## 2g. Promotions: coupons and sales

Staff screen `staff/promotions.html` (sidebar item **Promotions**). Two kinds of offer, one tab each:
- **Coupon codes**: a code the student types at checkout. Table columns: code (with a copy button) and internal name, discount, which courses, valid dates, used (a thin bar when there is a total limit), discount given, status.
- **Sales**: automatic. For the dates chosen, the course costs less for everyone, no code needed. Table: name, discount, courses, dates, orders, discount given, status.

A line above the tabs says how many are running and scheduled and how much has been given in discounts since January, with a link to the Sales tab in Analytics. Chips filter by status (Active, Scheduled, Paused, Used up, Ended) and a search box finds a code or name.

**Status** is worked out, never typed: *Active* (running now), *Scheduled* (starts later), *Ended* (past its end date or ended by hand), *Paused* (switched off, can be resumed), *Used up* (a coupon that reached its total limit).

**Side panel (create and edit).** Opens from a row, from **New coupon** or **New sale**, or from a link in analytics (`?open=`). Fields: code (coupons; 3 to 20 letters, numbers or dashes, unique, Generate button), name (internal for coupons; shown to students on a sale), discount (percent 1 to 100, or whole dollars 1 to 999), applies to (all courses or chosen ones; only courses sold for money, drafts left out), start and end dates (a sale needs both; a coupon's end is optional), total uses and "first purchase only" (coupons). A box shows what students pay for each course before saving (old price crossed out), warns when a discount makes a course free, and warns when two sales overlap.
- Once something has been used, the code, discount, courses and start date are **locked** so past orders still add up. Name, end date, limit and pause can still change. To change the discount, duplicate it.
- Row actions: Pause or Resume, Duplicate, End now (inline confirm), Delete (only when nothing has used it; inline confirm). Closing with unsaved changes asks to keep or discard. A limit cannot be set below what is already used.

**Rules for the build.** A coupon and a sale never add up: the student pays whichever price is lower, and says so when a code is not used. Codes are checked on the server at checkout and uses are counted atomically so a limit cannot be passed. Log who created or changed each one.

**What students see.** An active sale shows on the course card and the course page with the old price crossed out and "Name, ends Dec 21". On the course page, **Have a promo code?** opens a field; a valid code shows the new price ("WELCOME10 takes $14.90 off", with Remove), an invalid one says why: not recognized, expired on a date, starts on a date, not valid right now (paused), limit reached, does not apply to this course (and which courses it works for), first purchase only, or a sale that is already cheaper. Checkout itself is not designed yet.

## 2h. Announcements

Staff screen `staff/announcements.html` (sidebar item **Announcements**): a one-way message to students. It appears in the bell at the top of every student page ("From the team") with an unread dot, and optionally goes by email.

- **List.** Scheduled first, then drafts, then sent (newest first); chips for All, Sent, Scheduled, Drafts. Each row: title, audience and how many students, when, bell/email icons, status. Opening a row shows the full text; sent ones show students reached, share who saw it in the bell and share who opened the email, and **Send again as new**; scheduled and draft ones can be edited, and scheduled ones can be cancelled (back to a draft). Deleting asks inline.
- **Composer** (beside a preview). Title (80), message (600, plain text), sent from (Course team or a staff member). **Who is it for**: Everyone (each person once, even with several courses), One course (optionally only some of its cohorts; a student counts in the cohort they joined through), or Students who have gone quiet (the same list as Students and Analytics). It always says how many people it reaches. **How it reaches them**: the bell is always on; email is a switch that says how many inboxes and that email cannot be recalled. **When**: send now, or schedule a date and time (US Eastern, must be in the future).
- **Preview.** The bell entry exactly as students see it, and the email (subject and the start of the message) when email is on.
- **Sending** asks once more inline ("Send to 812 students now? It cannot be unsent."), then shows a confirmation with a link to view it as a student. Save draft keeps the text and audience.

## 3. Data model (what the mockup data implies)

```
Course   { id, title, exam (the MAIN category), categories[] (all of them, main included), format, blurb, dayLabel ("Day" | "Module"), status, files[],
           about, learn[], outline[{ title, lessons[] }], price (0 = a completely free course), mentors[], websiteUrl? }   // websiteUrl is OPTIONAL; no value = no website link shown
Cohort   { id, courseId, label, start, end, instructorId, status: open | upcoming, visible }
Lesson   { id, cohortId, day, dayTitle, part, slot ("d4p2"), title, description,
           durationSec, status: published | draft | processing | failed | awaiting,
           video{ assetId }, chapters[{ t, title }], files[],
           free? }   // free preview: watchable without enrolling (video only)
File     { id, name, type: pdf|pptx|docx|xlsx|zip, sizeBytes, addedAt }
User     { id, name, email, role: student | staff }
Enrollment { userId, courseId, defaultCohortId, createdAt, revokedAt?, source: purchase | staff | import | free }
User.status adds: invited   // account created by import or invite, has not signed in yet
CourseMerge { sourceCourseId, targetCourseId, newCohortId, mergedAt, undoneAt? }   // the source course is archived, not deleted, so a merge can be undone
Progress { userId, lessonId, positionSec, completed, updatedAt }
Note     { userId, lessonId, atSec, text }
```

Notes:
- `slot` is the same for the same session in every cohort. It is how "switch cohort, keep my place" is implemented.
- Access check: a user can open a lesson if they have a non-revoked `Enrollment` for its course and the cohort is `visible`. Cohort membership is not part of the check.
- Files belong to a lesson (or to the course for syllabus-type files).

## 4. Screens

### Student
| Screen | File | Key behavior |
|---|---|---|
| Home | `student/index.html` | One dominant "continue watching" panel (resumes the last lesson at the saved second). Then your courses. Team announcements are not on this page: they live under the bell in the top bar. |
| My courses | `student/courses.html` | Only courses the student owns, with last-watched cohort and progress. One quiet link to All courses at the bottom. No modal, no nag. |
| All courses | `student/catalog.html` | Every course USMLE Wise sells, filterable by category. A course can be under several categories with one main one: it appears under each chip (counted once in "All") and its card always shows the main category. Enrolled courses carry an "Enrolled" tag, progress and Resume; the rest show a price and "View course". Coaching and services sit below with no price and link out. Clicking a course the student is not enrolled in opens its overview page inside the platform, never the website. |
| Course overview | `student/course-preview.html?c=step3-crash` | One compact card at the top holds the photo (a thumbnail, not a banner) and everything needed to decide: title, short description, hours, lessons, files, price and Enroll. Mentors are not named in the card (most courses have more than one): they are listed in the About tab. A small "View on usmlewise.com" link next to the price appears only if the course has a website page (optional, set by staff). Below the card is the same structure as the real course page (Lessons, Files and About tabs), with everything visible but locked: every module open, each lesson showing its length and file count, every file listed by name, and a course that runs in cohorts showing them as locked chips ("Includes all 4 cohorts"). Nothing can be opened or downloaded until the student enrolls, except free preview lessons (see 2b). A course the student already owns redirects to its real course page. The checkout behind Enroll is not mocked yet. |
| Course | `student/course.html?c=step1-crash` | Cohort cards (radiogroup, arrow keys), lessons grouped by day (collapsible, current day open), Files tab with search and type filter, About tab, sticky "continue" panel. |
| Lesson | `student/lesson.html?l=...` | Video + chapters + files (inline preview) + private timestamped notes. Right column: cohort picker and lesson list. Mobile: video sticks to top, list becomes a tab. |
| Files | `student/files.html` | All files across all owned courses. Each row names the course and, for a course with several cohorts, which cohort it came from, then the day, size and date. Search, type, course, cohort (enabled only for multi-cohort courses), sort. Paginated. |

### Staff
| Screen | File | Key behavior |
|---|---|---|
| Overview | `staff/index.html` | "Needs attention" first (failed upload with Retry, stuck processing, stalled students, cohort starting soon). Active cohorts table below. |
| Courses | `staff/courses.html` | Table with cohort, lesson and student counts, Draft/Published filter. "Merge courses" button, a hint when separate courses look like cohorts of a bigger one, and a Merge button on those rows. |
| Analytics | `staff/analytics.html` | Filters (range, course, cohort), then Overview / Content / Cohorts tabs: headline numbers, daily activity, when students watch, enrollments, lesson drop-off, rewatches, downloads, cohort progress and quiet students. Table view and CSV export. See 2e. |
| Promotions | `staff/promotions.html` | Coupon codes and automatic sales: list with status chips and search, side panel to create, edit, pause, end, duplicate or delete, with a live "what students pay" preview. See 2g. |
| Announcements | `staff/announcements.html` | List of sent, scheduled and draft messages; composer with audience, email switch, schedule and a live preview of the bell and email. See 2h. |
| New course | `staff/new-course.html` | Four steps (basics, lessons, price and page, review) beside a live course-card preview. Saves a draft that opens in the course editor, with Publish and Delete draft there. See 2f. |
| Merge courses | `staff/merge-courses.html` | Four short sections (course to merge, course it joins, the new cohort, options) beside a live "What will happen" list and an inline-confirmed Merge button. Recent merges with Undo below. See 2d. |
| Course editor | `staff/course.html?c=...&h=...` | Cohort tabs; cohort settings; drag-and-drop video upload that creates draft lessons; reorder by drag or arrow buttons (moving across days re-parents the lesson); per-lesson title, status, description, video, files; inline delete confirm; sticky save bar with unsaved count. |
| Students | `staff/students.html` | Search and filter; row opens a side panel with enrollments, default-cohort selector, add-to-course, revoke (inline confirm, with Undo), password reset. Checkbox column with a bulk bar for Assign to a course, Bulk assign by pasted emails, and an Import students button. Invited status for people who have not signed in. See 2d. |
| Import students | `staff/import-students.html` | Upload or paste, review every row with problems flagged and fixable in place, options, import, result with skipped-rows download and Undo. See 2d. |

### Shared
Notifications: students have a bell in the top bar on every screen (next to the search). It opens "From the team", the announcements, with an unread count on the bell that clears once they open it. Staff announcements are not mocked yet (see F).

Sign in (`login.html`), global search (`/` or Ctrl/Cmd+K on every screen: lessons, topics, files, courses for students; students and courses for staff).

## 5. Video player

The video in the mockup is **simulated**. Keep this behavior with the real player:

- Opens **paused at the saved position** with "Resuming from 18:20 / Start over".
- Saves position about every 10 s and on pause/exit.
- Marks the lesson complete at **92%** watched. Manual toggle also exists, with Undo.
- Controls: play/pause, back 10 s, forward 10 s, scrub bar with **chapter ticks** and a hover tooltip (time and chapter), captions toggle, speed (0.75x to 2x, remembered), fullscreen.
- Keys: Space/K play, J and Left back 10 s, L and Right forward 10 s, `<` `>` speed, C captions, F fullscreen.
- At the end: "Up next in 8" with Play now / Cancel / Replay. After the last lesson of a cohort: "Back to course".
- Controls auto-hide after about 2.6 s of inactivity while playing.
- Suggest an HLS-capable host so adaptive quality, captions and signed URLs come for free.

## 6. States every screen must cover

Default, hover, focus-visible, active, disabled, loading (skeleton, not spinner), empty (teaches the next step), error (says what happened and what to do), success (toast with Undo where reversible).

Lesson-level: Published, Draft, Uploading, Processing, Failed (with Retry), Awaiting recording, Locked (cohort not started).

## 7. Design system (see `design-kit.html`)

- **Same brand as usmlewise.com**: identical color scales, Geist, Source Serif 4, JetBrains Mono, Lucide icons. Tokens are in `assets/css/tokens.css` and map 1:1 to CSS variables, so any stack can reuse them.
- **Roles of color**: blue = action, selection, links, focus. Red = live, error, destructive only, never a default button (this differs from the marketing site, where red is the CTA). Everything else is warm-tinted ink.
- **Type**: Geist for UI, Source Serif only for page and course titles, mono for tiny labels and times. Fixed sizes (no fluid type in the app).
- **Light and dark** are both first-class. Dark is chosen from the system setting and can be toggled from the account menu.
- **Dark mode copies a reference dashboard the owner chose** (2026-12-09; colors sampled from its video). Near-black page #111013, side panel #16171a, cards, tables and inputs #1c1d20, hover and selected rows #232429, the current menu item a grey pill #292a2f, the chosen option in a segmented control #37383b. Text #f6f7fa / #a5a4a9 / #8f9095 (all at least 4.5:1). Primary buttons are white with dark text. Colour comes only as muted pastels: powder blue #bfcfe7 for links, progress, highlighted badges and the "Continue watching" card (dark text on it), blush pink for the notification dot, and soft pastel versions of green, amber and red for status. Charts use a softer blue, rose and sand that pass the colour-blind checks. Light mode is unchanged. All values are in the dark block of tokens.css.
- **Surfaces**: borders do most of the work; shadows only on floating layers (menus, toasts, save bar).
- **No stock photos.** Lesson thumbnails are generated title cards (day number, subject, pulse line), so they work without any design work per lesson. A real thumbnail can replace them later.
- **File types** have a quiet color tile (PDF, PPT, DOC, XLS, ZIP).

## 8. Responsive and accessibility

- **Menu button (top left of every screen).** On a wide screen it collapses and reopens the side panel; the choice is remembered (per browser) and applies on every page. On a phone or narrow tablet (900 px and below) the same button opens and closes the menu drawer; a tap outside it, or Escape, also closes it. Its label and `aria-expanded` state change with what it will do.
- Breakpoints: 900 px (sidebar becomes a drawer, bottom tab bar appears), 1100 px (lesson list moves under the video), 1000 px (course sidebar stacks).
- Touch targets 36 px and up; bottom nav 56 px.
- Cohort cards are a `radiogroup` with arrow-key navigation. Tabs are real tabs. Menus close on Escape and return focus. Toasts use `role="status"`. All motion respects `prefers-reduced-motion`.
- Contrast: muted text meets 4.5:1 in both themes.

## 9. Suggested build approach

The mockups are plain HTML, CSS and JS so they work anywhere. For the real build, port the tokens and the component vocabulary rather than copying markup. Whatever stack is used, keep: the token names, the class/component names in `components.css` as a naming guide, the Lucide icon set, and the behaviors above.

## 10. Open questions (decisions for the owner)

**A. Progress across cohorts.** Currently per recording. Alternative: treat the same session as watched in every cohort. Per-recording is simpler and truthful; shared is friendlier. A soft hint ("You watched this in the August cohort") is a middle path.

**B. Do older cohorts stay forever?** The mockups assume yes. If cohorts expire, the student UI needs an "archived" state.

**C. Who is "stalled"?** Proposed: under 25% complete and idle 5+ days. Needs a number from you.

**D. Staff roles.** One "staff" role is mocked. Real life likely needs at least instructor (own courses) vs admin (everything, students, billing).

**E. Downloads.** "Download all" is mocked as a zip. Confirm whether files may be downloaded at all or only previewed (piracy concern), and whether a watermark with the student's email is wanted.

**F. Not mocked yet:** account and password settings, billing and receipts, notifications and email, announcements editor, quizzes or Qbank links, live-session schedule and join links, certificates, Q&A or comments on lessons, offline viewing, analytics beyond the overview.

**G. Buying inside the platform.** Proposed: browse in All courses, open the course overview (built: locked outline, price, Enroll), pay on one page that reuses the Mastery card checkout with name and email filled in, land back in My courses. Decisions needed:
- What does a purchase unlock? The website checkout today sells "this month's live cohort plus the recorded course". The platform rule says an owned course opens every cohort. Confirm buying a course unlocks all its cohorts, and whether a live seat is a separate purchase.
- Loyalty pricing: an automatic discount for existing students on a second course (for example Step 2 after Step 1), or only with a promo code.
- A student who bought on the website with a different email than their login: add a "claim your purchase" step.
- Website link: optional per course (`Course.websiteUrl`). Staff set it in the course editor (Course page panel). If it is empty, students simply see no website link. Services (coaching) follow the same rule for their "Learn more" link.
- Prices, hours and lesson counts in the mockups are invented placeholders. Real prices must come from the same product records checkout uses.

**H. Free previews and free courses.** Built as above. Decisions needed:
- A preview is video only. Should the files of a preview lesson be free too?
- Only logged-in students see these today. Should previews and free courses also be watchable by people who are not logged in (for example from the website, as a way to attract sign-ups)?
- A free course is added with one click so progress and files work. Is that right, or should it be open to everyone with nothing to add?
- If a free course later becomes paid (or a paid one is made free): what happens to the people who already joined? Proposed: whoever enrolled keeps access.

**I. Bulk import and assign.** Built as above. Decisions needed:
- Should an imported person who already exists be able to get the course added in the same file (built as an option), or is that a separate step?
- Invitation emails: one email per student with a set-password link (assumed), and what should it say? Should it send immediately or after staff approve the import?
- Which fields beyond name, email, course and cohort do partners send (phone, country, exam date, referral source, notes)?
- Is "granted by staff" a visible state for students (for example no receipt in their billing), and do bulk-assigned courses ever expire?
- A real import needs a log (who imported, when, how many) and a way to roll back the whole batch. Mocked only as Undo right after.

**J. Merging courses.** Built as above. Decisions needed:
- Merging widens access for both sides (the merged course's students gain every cohort of the target; the target's students see the new cohort). Is that always intended, or should staff be able to limit it?
- If the merged course has fewer or more recordings than the target has lesson slots: the mock leaves out the last slots, or would add extras at the end. Should staff get a mapping screen to pair lessons by hand?
- How long can a merge be undone? Proposed: 30 days, and not after students have started watching the merged cohort.
- Price: new buyers pay the target's price and existing buyers keep access (assumed). Confirm, including any discount codes tied to the old course.
- Any course should be mergeable in the real build (including one with several cohorts). The mock only offers the two stand-alone courses.

**K. Analytics.** Built as above. Decisions needed:
- Which numbers does the team actually look at each week? The mock leads with students watching, hours, lessons finished, enrollments and progress. Revenue now has its own Sales tab (2e), built on invented order data; in the real build it must come from the payment provider. Is anything else needed there (by country, by payment method, by partner)?
- "Finished a lesson": 90% of the video (proposed), or reaching the end, or a manual tick? This changes every progress number.
- Which time zone should "when students watch" use, given students are in many countries? Or should it be shown in each staff member's own zone?
- Who may see analytics: all staff, or only some roles? Should instructors see only their own cohorts?
- Is a named list of quiet students acceptable here, or should that stay only on the Students page (the mock shows it in both places)?
- How fresh must it be? The mock says "updated today, 6:40 pm"; the proposal is an overnight roll-up plus a live count of students watching right now.
- Should the numbers be shareable (a scheduled weekly email to the team, or a read-only link), beyond the CSV export?

**L. New course.** Built as above. Decisions needed:
- Who may create and publish courses: any staff member, or only admins? Should publishing need a second person to approve?
- Should a course be publishable before any lesson has a recording (to sell an upcoming cohort early), as the mock allows, or only once something is watchable?
- Is the cohort name always the month ("January 2027"), or do some runs have their own names?
- Are Day, Module, Week and Session the right group names, or is one enough?
- Where do course photos come from in real life: a shared library the team maintains, or uploaded per course? Who checks image rights?
- When the title looks like a new run of an existing course, should the system only suggest adding a cohort (as now), or require a reason to continue?
- The course editor needs fields for everything set here (title, description, cover, About, learning points, mentors). The mock only has categories, price and website link there today.

**M. Promotions.** Built as above. Decisions needed:
- Should a coupon ever stack with a sale (the mock gives the student the lower price, never both)?
- Who may create a coupon or sale, and does a big discount (for example over 30%, or a free code) need a second person to approve?
- "First purchase only": which account counts as a first purchase (same email, same card), and what about students added by staff or partners?
- Per-student limits: the mock has only a total limit and a first-purchase switch. Is "one use per student" needed for every code?
- Partner and affiliate codes: should a code belong to a partner, with its own results page and a commission report?
- Should an ended coupon give a friendly message (as now: "expired on Aug 31") or just "not valid", so old codes do not reveal past offers?
- Minimum order amount, applying to a single cohort only, and fixed-price offers (not a percent or dollars off) are not built.
- Does a sale change the price shown on the website too? It must come from the same price records as checkout.

**N. Announcements.** Built as above. Decisions needed:
- Who may send to everyone (about 800 people and their inboxes)? Suggest any staff for a cohort, a second approval for everyone.
- Email: sent from which address and domain, with an unsubscribe link? Required announcements (schedule changes) versus optional ones (offers).
- Should offers and sales be announced this way at all, or kept to the website and email marketing? The mock allows it.
- Can students switch announcements off, or choose how they get them (bell only, email only)?
- Do students need a page that keeps the history of announcements, or is the bell enough? The bell shows all of them today.
- Should an announcement be able to link to a course or lesson, and pin to the top of Home until a date?
- Reach for "gone quiet": the mock uses the 4 named demo students. Define the real rule and who may message them.
SPEC_MD_END;

$html = (new Parsedown())->text($md);
?><!doctype html>
<html lang="en" data-theme="light">
<head>
  <base href="/team-preview/">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Developer handoff | Mastery mockups</title>
  <link rel="icon" href="assets/emblem.svg">
  <script src="assets/js/theme.js?v=d4420011ce"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;1,8..60,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css?v=d4420011ce">
  <link rel="stylesheet" href="assets/css/components.css?v=d4420011ce">
  <style>
    body { background: var(--bg); color: var(--text); font-family: var(--font-ui, "Geist", system-ui, sans-serif); }
    .spec { max-width: 860px; margin: 0 auto; padding: 24px 16px 96px; }
    .spec__top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .spec__top a { color: var(--accent); text-decoration: none; font-size: 14px; font-weight: 500; }
    .spec__top a:hover { text-decoration: underline; }
    .spec h1 { font-family: var(--font-serif, "Source Serif 4", Georgia, serif); font-size: 34px; line-height: 1.15; margin: 0 0 12px; font-weight: 500; }
    .spec h2 { font-size: 22px; line-height: 1.25; margin: 44px 0 12px; padding-top: 24px; border-top: 1px solid var(--line); }
    .spec h3 { font-size: 17px; margin: 28px 0 8px; }
    .spec p, .spec li { font-size: 15.5px; line-height: 1.65; max-width: 72ch; }
    .spec blockquote { margin: 16px 0; padding: 12px 16px; background: var(--surface-2, var(--surface)); border: 1px solid var(--line); border-radius: 8px; }
    .spec blockquote p { margin: 0; }
    .spec code { font-family: var(--font-mono, "JetBrains Mono", ui-monospace, monospace); font-size: 13px; background: var(--surface-2, var(--surface)); border: 1px solid var(--line); border-radius: 4px; padding: 1px 5px; }
    .spec pre { overflow-x: auto; background: var(--surface-2, var(--surface)); border: 1px solid var(--line); border-radius: 8px; padding: 14px 16px; }
    .spec pre code { background: none; border: 0; padding: 0; font-size: 12.5px; line-height: 1.6; }
    .spec .tw { overflow-x: auto; margin: 16px 0; }
    .spec table { border-collapse: collapse; width: 100%; font-size: 14px; }
    .spec th, .spec td { text-align: left; vertical-align: top; padding: 9px 12px; border-bottom: 1px solid var(--line); }
    .spec th { font-weight: 600; background: var(--surface-2, var(--surface)); }
  </style>
</head>
<body>
  <main class="spec">
    <div class="spec__top"><a href="index.php">&larr; All mockups</a><span class="muted" style="font-size:13px">All names, emails and numbers are invented</span></div>
    <?= str_replace(['<table>', '</table>'], ['<div class="tw"><table>', '</table></div>'], $html) ?>
  </main>
</body>
</html>
