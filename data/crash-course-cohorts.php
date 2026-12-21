<?php
/**
 * Live crash course cohorts: dates come from Mastery.
 *
 * Each of the three live pages (/step-1-live-high-yield-crash-course,
 * /step-2-live-crash-course, /step-3-live-crash-course) and the standalone
 * /step-1-live-crash-course read their dates from here: the date line in the
 * hero, the countdown, the dated Day 1..N list, the time-zone table, the FAQ
 * answer and the enroll buttons. The nav and /events use it too.
 *
 * TO LAUNCH A NEW COHORT, create it in Mastery (Admin, crash courses). Mastery
 * publishes every upcoming and running cohort at
 *   https://mastery.usmlewise.com/api/public/crash-cohorts
 * and this file reads that feed (kept on disk for 5 minutes; when Mastery
 * cannot be reached the last good copy is used). For each step the cohort on
 * sale is the not-yet-finished one that starts first. Step 2 and Step 3 share
 * one Mastery cohort ("step23"): Step 2 gets its days without the Step 3 only
 * ones, Step 3 gets all of them.
 *
 * From that cohort this file works out, in New York time:
 *   start         Day 1's start.
 *   enroll_until  The last class day at 11:59 PM in the cohort's own time zone,
 *                 so students can join late until the course's final day.
 *   end           When the last class ends.
 * plus 'days', 'hours' (the subject hours added up) and 'session_hours' (the
 * longest day). The day-by-day list comes from uwcc_day_subjects().
 *
 * When Mastery has no cohort on sale for a step (or has never been reachable)
 * 'cohort' is null. The page then says the next dates will be announced and
 * swaps the enroll buttons for "notify me on WhatsApp" and a link to the
 * recorded course, and the pages fall back to their own hard-coded day list.
 * The static 'days', 'hours' and 'session_hours' below are only used then.
 *
 * The recorded versions (/step-N-high-yield-crash-course) are always on sale
 * and do not use this file. Prices and checkout live on Mastery.
 *
 * Tests: php tests/crash-cohorts-test.php. A page can be previewed against a
 * saved feed by defining UWCC_MASTERY_JSON (path to a JSON file) first.
 */

if (!defined('UWCC_TZ')) define('UWCC_TZ', 'America/New_York');

/**
 * Where the copy of Mastery's feed is kept, given this file's folder.
 *
 * On the server each deploy is a new folder (<site>/releases/<id>/), so a cache
 * inside it would start empty after every deploy. When this file sits in such a
 * release and <site>/shared/ exists and is writable, the cache goes there and
 * survives deploys. Anywhere else (a laptop, tests) it is data/cache/.
 */
function uwcc_cache_file(string $dataDir): string
{
    $release = dirname($dataDir);
    $site = dirname($release, 2);
    if (basename(dirname($release)) === 'releases' && is_dir("$site/shared") && is_writable("$site/shared")) {
        return "$site/shared/crash-cohorts-cache.json";
    }
    return $dataDir . '/cache/crash-cohorts.json';
}
if (!defined('UWCC_MASTERY_URL')) define('UWCC_MASTERY_URL', 'https://mastery.usmlewise.com/api/public/crash-cohorts');
if (!defined('UWCC_MASTERY_CACHE')) define('UWCC_MASTERY_CACHE', uwcc_cache_file(__DIR__));
if (!defined('UWCC_MASTERY_TTL')) define('UWCC_MASTERY_TTL', 300);

/**
 * The cohorts Mastery publishes, as decoded from its JSON ('cohorts' list),
 * with anything malformed dropped. [] when there is nothing usable.
 *
 * Read from UWCC_MASTERY_JSON when that constant is defined (tests, previews);
 * otherwise from the disk cache while it is under UWCC_MASTERY_TTL seconds old,
 * then from Mastery (3 second timeout), then from the stale cache. A failed
 * fetch marks the stale copy fresh again so a Mastery outage costs at most one
 * slow request every few minutes, not one per page view.
 */
function uwcc_mastery_cohorts(): array
{
    static $memo = null;
    if ($memo !== null) return $memo;

    if (defined('UWCC_MASTERY_JSON')) {
        $raw = is_readable(UWCC_MASTERY_JSON) ? @file_get_contents(UWCC_MASTERY_JSON) : false;
        return $memo = uwcc_parse_mastery(is_string($raw) ? $raw : '');
    }

    $cache = UWCC_MASTERY_CACHE;
    if (!is_dir(dirname($cache)) || !is_writable(dirname($cache))) {
        $cache = sys_get_temp_dir() . '/usmlewise_crash_cohorts.json';
    }
    $cached = is_readable($cache) ? @file_get_contents($cache) : false;
    $cached = is_string($cached) ? $cached : '';
    $age = $cached !== '' ? time() - (int) @filemtime($cache) : PHP_INT_MAX;

    if ($cached !== '' && $age < UWCC_MASTERY_TTL) {
        $list = uwcc_parse_mastery($cached, $valid);
        if ($valid) return $memo = $list; // a valid empty feed counts too: nothing on sale
    }

    $context = stream_context_create(['http' => [
        'method'        => 'GET',
        'timeout'       => 3,
        'ignore_errors' => true,
        'header'        => "Accept: application/json\r\nUser-Agent: usmlewise-crash-cohorts\r\n",
    ]]);
    // 'timeout' above only limits reading; this also limits connecting.
    $socketTimeout = ini_set('default_socket_timeout', '3');
    $body = @file_get_contents(UWCC_MASTERY_URL, false, $context, 0, 1048576);
    if ($socketTimeout !== false) ini_set('default_socket_timeout', $socketTimeout);
    $headers = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : ($http_response_header ?? null);
    $ok = is_string($body) && isset($headers[0]) && preg_match('~^HTTP/\S+\s+200\b~', $headers[0]);
    if ($ok) {
        $list = uwcc_parse_mastery($body, $valid);
        if ($valid) {
            @file_put_contents($cache . '.tmp', $body, LOCK_EX);
            @rename($cache . '.tmp', $cache);
            return $memo = $list;
        }
    }

    // Mastery unreachable or answered nonsense: keep using the last good copy.
    if ($cached !== '') {
        @touch($cache);
        return $memo = uwcc_parse_mastery($cached);
    }
    return $memo = [];
}

/**
 * Decodes Mastery's JSON into its usable cohorts. Never warns; bad input gives [].
 * $valid says whether the JSON was a real feed (a feed with no cohorts is valid).
 */
function uwcc_parse_mastery(string $json, ?bool &$valid = null): array
{
    $decoded = $json !== '' ? json_decode($json, true) : null;
    $valid = is_array($decoded) && isset($decoded['cohorts']) && is_array($decoded['cohorts']);
    if (!$valid) return [];
    $out = [];
    foreach ($decoded['cohorts'] as $c) {
        if (!is_array($c) || !in_array($c['step'] ?? null, ['step1', 'step23'], true)) continue;
        if (!is_string($c['status'] ?? null) || !isset($c['days']) || !is_array($c['days']) || !$c['days']) continue;
        try {
            $zone = new DateTimeZone(is_string($c['timeZone'] ?? null) && $c['timeZone'] !== '' ? $c['timeZone'] : UWCC_TZ);
        } catch (Throwable $e) {
            $zone = new DateTimeZone(UWCC_TZ);
        }
        $days = [];
        foreach ($c['days'] as $d) {
            if (!is_array($d)) continue 2;
            $start = uwcc_utc($d['startUtc'] ?? null);
            $end = uwcc_utc($d['endUtc'] ?? null);
            if (!$start || !$end || $end <= $start) continue 2;
            $subjects = [];
            foreach ((is_array($d['subjects'] ?? null) ? $d['subjects'] : []) as $s) {
                if (!is_array($s) || !is_string($s['name'] ?? null) || trim($s['name']) === '' || !is_numeric($s['hours'] ?? null)) continue;
                $subjects[] = [trim($s['name']), (float) $s['hours']];
            }
            // The class day's calendar date where the cohort was entered, for the late-joining cut-off.
            // A date that is present but not a real calendar date makes the whole cohort unusable.
            if (isset($d['date']) && !uwcc_real_date($d['date'])) continue 2;
            $date = isset($d['date']) ? $d['date'] : $start->setTimezone($zone)->format('Y-m-d');
            try {
                $closes = (new DateTimeImmutable($date . ' 23:59', $zone))->setTimezone(new DateTimeZone(UWCC_TZ));
            } catch (Throwable $e) {
                continue 2;
            }
            $days[] = ['start' => $start, 'end' => $end, 'step3Only' => !empty($d['step3Only']), 'subjects' => $subjects, 'closes' => $closes];
        }
        usort($days, static fn($a, $b) => $a['start'] <=> $b['start']);
        $out[] = ['step' => $c['step'], 'status' => $c['status'], 'label' => (string) ($c['label'] ?? ''),
                  'courseId' => is_string($c['courseId'] ?? null) && preg_match('/^[A-Za-z0-9_-]{1,64}$/', $c['courseId']) ? $c['courseId'] : '',
                  'days' => $days];
    }
    return $out;
}

/** An ISO UTC string as a New York DateTimeImmutable, or null when it is not one. */
function uwcc_utc($iso): ?DateTimeImmutable
{
    if (!is_string($iso) || !preg_match('/^(\d{4}-\d{2}-\d{2})T(\d{2}):(\d{2})(?::(\d{2})(\.\d+)?)?(Z|[+-](\d{2}):(\d{2}))$/', $iso, $m)) return null;
    // Only real dates and times: PHP would otherwise roll "2026-02-30" over to March 2.
    if (!uwcc_real_date($m[1]) || $m[2] > 23 || $m[3] > 59 || ($m[4] ?? '') > 59 || ($m[7] ?? '') > 14 || ($m[8] ?? '') > 59) return null;
    try {
        return (new DateTimeImmutable($iso))->setTimezone(new DateTimeZone(UWCC_TZ));
    } catch (Throwable $e) {
        return null;
    }
}

/** True for a 'YYYY-MM-DD' string that is a real calendar date. */
function uwcc_real_date($ymd): bool
{
    return is_string($ymd) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $ymd, $m) === 1 && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

/**
 * The Mastery cohort on sale for one website course, with that course's days:
 * ['cohort' => ..., 'days' => [...]] or null. Step 2 leaves out Step 3 only
 * days. Picks the earliest-starting cohort that is not finished and whose days
 * for this course have not all passed (late joining runs to the last day).
 */
function uwcc_selling(string $step, ?DateTimeImmutable $now = null): ?array
{
    $want = $step === 'step1' ? 'step1' : ($step === 'step2' || $step === 'step3' ? 'step23' : null);
    if (!$want) return null;
    if (!$now) $now = new DateTimeImmutable(defined('UWCC_NOW') ? UWCC_NOW : 'now', new DateTimeZone(UWCC_TZ));
    $best = null;
    foreach (uwcc_mastery_cohorts() as $c) {
        if ($c['step'] !== $want || $c['status'] === 'finished') continue;
        $days = $step === 'step2' ? array_values(array_filter($c['days'], static fn($d) => !$d['step3Only'])) : $c['days'];
        if (!$days) continue;
        $last = end($days);
        if ($now >= max($last['end'], $last['closes'])) continue;
        if (!$best || $days[0]['start'] < $best['days'][0]['start']) $best = ['cohort' => $c, 'days' => $days];
    }
    return $best;
}

/** 7.0 → "7", 3.5 → "3.5". */
function uwcc_hours_text(float $hours): string
{
    return rtrim(rtrim(number_format($hours, 2, '.', ''), '0'), '.');
}

/** The three live courses and their cohort on sale (from Mastery; see the top of this file). */
function uwcc_courses(?DateTimeImmutable $now = null): array
{
    $courses = [
        'step1' => [
            'label'         => 'Step 1',
            'days'          => 7,
            'hours'         => 70,
            'session_hours' => 10,   // longest day; sets the "Ends" column of the time-zone table
            'cohort'        => null,
        ],
        'step2' => [
            'label'         => 'Step 2',
            'days'          => 8,
            'hours'         => 64,
            'session_hours' => 8,
            'cohort'        => null,
        ],
        'step3' => [
            'label'         => 'Step 3',
            'days'          => 9,
            'hours'         => 68,
            'session_hours' => 8,
            'cohort'        => null,
        ],
    ];
    foreach ($courses as $step => &$course) {
        $sel = uwcc_selling($step, $now);
        if (!$sel) continue;
        $days = $sel['days'];
        $first = $days[0];
        $last = end($days);
        $hours = 0.0;
        $longest = 0.0;
        $windows = 0.0;
        foreach ($days as $d) {
            $len = ($d['end']->getTimestamp() - $d['start']->getTimestamp()) / 3600;
            $longest = max($longest, $len);
            $windows += $len;
            foreach ($d['subjects'] as [, $hrs]) $hours += $hrs;
        }
        $hours = $hours > 0 ? $hours : $windows;
        $course['days'] = count($days);
        $course['hours'] = $hours == round($hours) ? (int) round($hours) : round($hours, 1);
        $course['session_hours'] = $longest == round($longest) ? (int) round($longest) : round($longest, 2);
        $course['cohort'] = [
            'start'        => $first['start']->format('Y-m-d H:i'),
            'enroll_until' => $last['closes']->format('Y-m-d H:i'),
            'end'          => $last['end']->format('Y-m-d H:i'),
            'last_day'     => $last['start']->format('Y-m-d H:i'),
            'course_id'    => $sel['cohort']['courseId'],
        ];
    }
    unset($course);
    return $courses;
}

/**
 * The day-by-day plan of the cohort on sale for a page's list:
 * [['n' => 1, 'subjects' => [[name, hours], ...], 'hours' => 7.0,
 *   'date' => DateTimeImmutable (New York), 'dateText' => 'Tue, Dec 8'], ...]
 * or [] when Mastery has no cohort on sale (the page then shows its own list).
 */
function uwcc_day_subjects(string $step, ?DateTimeImmutable $now = null): array
{
    if (!$now) $now = new DateTimeImmutable(defined('UWCC_NOW') ? UWCC_NOW : 'now', new DateTimeZone(UWCC_TZ));
    $sel = uwcc_selling($step, $now);
    if (!$sel) return [];
    $out = [];
    foreach ($sel['days'] as $i => $d) {
        $out[] = [
            'n'        => $i + 1,
            'subjects' => $d['subjects'],
            'hours'    => array_sum(array_column($d['subjects'], 1)),
            'date'     => $d['start'],
            'dateText' => $d['start']->format('D, M j'),
        ];
    }
    return $out;
}

/** "Day 3 · Thu, Dec 10" for a uwcc_day_subjects() day, or just "Day 3" when the cohort has no date on show. */
function uwcc_subject_day_label(array $c, array $day): string
{
    return 'Day ' . $day['n'] . ($c['start'] ? ' · ' . $day['dateText'] : '');
}

/**
 * The Mastery course id that a buy form for this step should post: the cohort on
 * sale, or $fallback when Mastery has none (or did not send an id).
 */
function uwcc_checkout_course_id(string $step, string $fallback): string
{
    $id = uwcc_courses()[$step]['cohort']['course_id'] ?? '';
    return $id !== '' ? $id : $fallback;
}

/**
 * Tells the site's Varnish cache to keep this page for $seconds instead of its
 * default week, so dates that change with the clock (enrollment closing, a
 * cohort finishing) do not stay stale for days. Mastery also purges these pages
 * when a cohort is saved. Call it before any output; it does nothing after.
 */
function uwcc_cache_lifetime(int $seconds = 3600): void
{
    if (headers_sent()) return;
    header('X-Cache-Lifetime: ' . max(60, $seconds));
}

/**
 * One course with its cohort worked out for right now.
 *
 * 'state' is one of:
 *   open      enrollment is open (until enroll_until: the last class day, 11:59 PM)
 *   underway  the cohort is running and enrollment is closed
 *   none      nothing scheduled, or the last cohort has finished
 *
 * When a date is known ('open' or 'underway') the array also carries start,
 * lastDay, end, enrollEnd (DateTimeImmutable, New York time), the epoch seconds the
 * countdown aims at (countdownTo), whether the cohort has begun (started),
 * and display strings (range, startDay, startTime).
 *
 * Pass $now only to test a state. A page can also be previewed at a given
 * moment by defining UWCC_NOW (any strtotime string, New York time) before it
 * runs; production never does.
 */
function uwcc_live_cohort(string $step, ?DateTimeImmutable $now = null): ?array
{
    $tz = new DateTimeZone(UWCC_TZ);
    if (!$now) $now = new DateTimeImmutable(defined('UWCC_NOW') ? UWCC_NOW : 'now', $tz);
    $courses = uwcc_courses($now);
    if (!isset($courses[$step])) return null;

    $course = $courses[$step];

    $c = $course + [
        'step' => $step, 'state' => 'none', 'now' => $now,
        'start' => null, 'lastDay' => null, 'end' => null, 'enrollEnd' => null,
        'started' => false, 'countdownTo' => null,
        'range' => '', 'startDay' => '', 'startTime' => '',
    ];

    $spec = $course['cohort'] ?? null;
    if (!$spec || empty($spec['start'])) return $c;

    $start = new DateTimeImmutable($spec['start'], $tz);
    $lastDay = !empty($spec['last_day'])
        ? new DateTimeImmutable($spec['last_day'], $tz)
        : $start->modify('+' . max(0, $course['days'] - 1) . ' days');
    $end = !empty($spec['end'])
        ? new DateTimeImmutable($spec['end'], $tz)
        : $lastDay->modify('+' . (int) round($course['session_hours'] * 60) . ' minutes');
    $enrollEnd = !empty($spec['enroll_until']) ? new DateTimeImmutable($spec['enroll_until'], $tz) : $start;

    if ($now < $enrollEnd) $c['state'] = 'open';
    elseif ($now < $end)   $c['state'] = 'underway';
    else                   return $c;

    $c['start'] = $start;
    $c['lastDay'] = $lastDay;
    $c['end'] = $end;
    $c['enrollEnd'] = $enrollEnd;
    $c['started'] = $now >= $start;
    $c['countdownTo'] = ($c['started'] ? $enrollEnd : $start)->getTimestamp();
    $c['range'] = $start->format('Y-m') === $lastDay->format('Y-m')
        ? $start->format('M j') . ' to ' . $lastDay->format('j, Y')
        : $start->format('M j') . ' to ' . $lastDay->format('M j, Y');
    $c['startDay'] = $start->format('l, F j, Y');
    $c['startTime'] = ltrim($start->format('g:i A'), '0') . ' Eastern';
    return $c;
}

/** "Tue, Nov 24" for day $i (0-based) of a dated cohort, or '' when there is no date. */
function uwcc_day_date(array $c, int $i): string
{
    return $c['start'] ? $c['start']->modify('+' . $i . ' days')->format('D, M j') : '';
}

/** "Day 3 · Thu, Nov 26", or just "Day 3" when no date is set. */
function uwcc_day_label(array $c, int $i): string
{
    $d = uwcc_day_date($c, $i);
    return 'Day ' . ($i + 1) . ($d !== '' ? ' · ' . $d : '');
}

/**
 * Rows for the "what time is it for me" table: [place, starts, ends] in each
 * time zone, worked out from the first session so daylight saving is right.
 * Empty when no date is set.
 */
function uwcc_schedule_rows(array $c): array
{
    if (!$c['start']) return [];
    $zones = [
        ['New York', 'America/New_York', null],
        ['India', 'Asia/Kolkata', 'IST'],
        ['London', 'Europe/London', null],
        ['Dubai', 'Asia/Dubai', 'GST'],
        ['Nepal', 'Asia/Kathmandu', 'NPT'],
        ['Pakistan', 'Asia/Karachi', 'PKT'],
    ];
    $first = $c['start'];
    $last = $first->modify('+' . (int) round($c['session_hours'] * 60) . ' minutes');
    $rows = [];
    foreach ($zones as [$place, $zone, $abbr]) {
        $z = new DateTimeZone($zone);
        $s = $first->setTimezone($z);
        $e = $last->setTimezone($z);
        $rows[] = [
            $place . ' (' . ($abbr ?? $s->format('T')) . ')',
            ltrim($s->format('g:i A'), '0'),
            ltrim($e->format('g:i A'), '0'),
        ];
    }
    return $rows;
}

/**
 * The same rows for a course with no cohort on sale: the usual daily start (New
 * York time, e.g. '07:00') and session length, worked out from the next time
 * that start comes round, so the table is never missing. Daylight saving shifts
 * some zones by an hour in other seasons, which is why pages show these as
 * "usual" times until a dated cohort replaces them.
 */
function uwcc_typical_schedule_rows(string $startTime, float $sessionHours, ?DateTimeImmutable $now = null): array
{
    $tz = new DateTimeZone(UWCC_TZ);
    if (!$now) $now = new DateTimeImmutable(defined('UWCC_NOW') ? UWCC_NOW : 'now', $tz);
    $first = $now->setTimezone($tz)->modify('today ' . $startTime);
    if ($first <= $now) $first = $first->modify('+1 day');
    return uwcc_schedule_rows(['start' => $first, 'session_hours' => $sessionHours]);
}

/**
 * Flag shown faded behind each row of the time-zone table, by the place name
 * uwcc_schedule_rows() uses (the text before the bracket). Files are in
 * /assets/Photos/Flags/. Add a line here when a zone is added above.
 * The second value is the CSS object-position: a row is much wider than it is
 * tall, so each flag is cropped to the part that still reads as that flag.
 * Nepal's file is already cropped to its upper pennant, its own shape being tall.
 */
const UWCC_ZONE_FLAGS = [
    'New York' => ['united-states.svg', 'left top'],
    'India'    => ['india.svg', 'center'],
    'London'   => ['united-kingdom.svg', 'center'],
    'Dubai'    => ['united-arab-emirates.svg', 'left center'],
    'Nepal'    => ['nepal.svg', 'left center'],
    'Pakistan' => ['pakistan.svg', 'center'],
];

/** The decorative flag <img> for one time-zone row, or '' for a place with no flag. */
function uwcc_zone_flag_img(string $place): string
{
    $name = trim(explode('(', $place)[0]);
    if (!isset(UWCC_ZONE_FLAGS[$name])) return '';
    [$file, $pos] = UWCC_ZONE_FLAGS[$name];
    return '<img class="crs-flag" src="/assets/Photos/Flags/' . $file . '" alt="" loading="lazy" decoding="async"'
        . ' style="object-position:' . $pos . '" />';
}

/** wa.me link a visitor taps to be told when the next cohort opens. */
function uwcc_notify_url(string $label): string
{
    return 'https://wa.me/19192015700?text=' . rawurlencode('Please let me know when the next ' . $label . ' live crash course opens');
}

/** Where each version of a course lives. $kind is 'recorded' or 'live'. */
function uwcc_page_url(string $step, string $kind): string
{
    static $urls = [
        'step1' => ['recorded' => '/step-1-high-yield-crash-course', 'live' => '/step-1-live-high-yield-crash-course'],
        'step2' => ['recorded' => '/step-2-high-yield-crash-course', 'live' => '/step-2-live-crash-course'],
        'step3' => ['recorded' => '/step-3-high-yield-crash-course', 'live' => '/step-3-live-crash-course'],
    ];
    return $urls[$step][$kind] ?? '/coaching';
}

/** "6d 14h 22m" while a day or more remains, then "14h 22m 10s". js/cohort-countdown.js mirrors this. */
function uwcc_countdown_text(int $seconds): string
{
    $seconds = max(0, $seconds);
    $d = intdiv($seconds, 86400);
    $h = intdiv($seconds % 86400, 3600);
    $m = intdiv($seconds % 3600, 60);
    $s = $seconds % 60;
    return $d > 0 ? "{$d}d {$h}h {$m}m" : "{$h}h {$m}m {$s}s";
}
