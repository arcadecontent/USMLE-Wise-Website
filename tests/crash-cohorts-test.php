<?php
/**
 * Tests for data/crash-course-cohorts.php (live crash course dates from Mastery).
 *
 *   php tests/crash-cohorts-test.php
 *
 * Each scenario runs in its own PHP process, because the feed is read once per
 * request and its source is fixed by constants. Any PHP warning or notice in a
 * scenario fails it (errors silenced with @ on purpose do not count, as they
 * never reach the page). Nothing here touches the network: the "Mastery is down"
 * cases point at a closed local port.
 */

$root = dirname(__DIR__);
$fixture = __DIR__ . '/fixtures/crash-cohorts.json';
$tmp = sys_get_temp_dir() . '/uwcc-test-' . getmypid();
@mkdir($tmp);
$dead = 'http://127.0.0.1:9/api/public/crash-cohorts';

/**
 * Runs $body in a child PHP process after defining $consts and loading the
 * cohort file. The child prints JSON of whatever $body returns.
 */
function scenario(string $root, array $consts, string $body): array
{
    $defs = '';
    foreach ($consts as $k => $v) $defs .= 'define(' . var_export($k, true) . ', ' . var_export($v, true) . ');';
    $code = '<?php error_reporting(E_ALL); ini_set("display_errors", "1");'
        . 'set_error_handler(function ($no, $msg, $file, $line) { if (!(error_reporting() & $no)) return false; fwrite(STDERR, "PHP WARNING: $msg at $file:$line\n"); exit(3); });'
        . $defs
        . 'require ' . var_export($root . '/data/crash-course-cohorts.php', true) . ';'
        . '$tz = new DateTimeZone("America/New_York");'
        . '$f = function () use ($tz) { ' . $body . ' };'
        . 'echo json_encode($f());';
    $file = tempnam(sys_get_temp_dir(), 'uwcc') . '.php';
    file_put_contents($file, $code);
    $proc = proc_open([PHP_BINARY, $file], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $out = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);
    $exit = proc_close($proc);
    @unlink($file);
    if ($exit !== 0 || $err !== '') return ['__error' => "exit $exit: " . trim($err . ' ' . $out)];
    $decoded = json_decode($out, true);
    return is_array($decoded) ? $decoded : ['__error' => 'bad output: ' . $out];
}

$fails = 0;
$passes = 0;
function check(string $name, bool $ok, $detail = null): void
{
    global $fails, $passes;
    if ($ok) { $passes++; echo "  ok   $name\n"; return; }
    $fails++;
    echo "  FAIL $name" . ($detail !== null ? ' -- ' . json_encode($detail) : '') . "\n";
}

// What the pages read, summarised for one step at one New York moment.
$summary = static fn(string $step, string $at) => '
    $now = new DateTimeImmutable(' . var_export($at, true) . ', $tz);
    $c = uwcc_live_cohort(' . var_export($step, true) . ', $now);
    $days = uwcc_day_subjects(' . var_export($step, true) . ', $now);
    return [
        "state" => $c["state"], "range" => $c["range"], "days" => $c["days"], "hours" => $c["hours"],
        "session_hours" => $c["session_hours"], "cohort" => uwcc_courses($now)[' . var_export($step, true) . ']["cohort"],
        "startDay" => $c["startDay"], "startTime" => $c["startTime"], "started" => $c["started"],
        "end" => $c["end"] ? $c["end"]->format("Y-m-d H:i") : null,
        "enrollEnd" => $c["enrollEnd"] ? $c["enrollEnd"]->format("Y-m-d H:i") : null,
        "label0" => $days ? uwcc_subject_day_label($c, $days[0]) : null,
        "nDays" => count($days),
        "day1" => $days ? ["n" => $days[0]["n"], "subjects" => $days[0]["subjects"], "hours" => $days[0]["hours"], "dateText" => $days[0]["dateText"]] : null,
        "lastDay" => $days ? ["n" => end($days)["n"], "dateText" => end($days)["dateText"], "first" => end($days)["subjects"][0][0]] : null,
        "sched" => uwcc_schedule_rows($c),
        "dayLabel3" => uwcc_day_label($c, 2),
    ];';

$fx = ['UWCC_MASTERY_JSON' => $fixture];
$dec1 = '2026-12-01 10:00';

echo "Step 1, December cohort, seen on Dec 1:\n";
$r = scenario($root, $fx, $summary('step1', $dec1));
check('no PHP warnings', !isset($r['__error']), $r['__error'] ?? null);
check("state is open", ($r['state'] ?? null) === 'open', $r['state'] ?? null);
check("range is 'Dec 8 to 17, 2026'", ($r['range'] ?? null) === 'Dec 8 to 17, 2026', $r['range'] ?? null);
check('10 days', ($r['days'] ?? null) === 10 && ($r['nDays'] ?? null) === 10, [$r['days'] ?? null, $r['nDays'] ?? null]);
check('70 hours', ($r['hours'] ?? null) === 70, $r['hours'] ?? null);
check('7-hour sessions', ($r['session_hours'] ?? null) === 7, $r['session_hours'] ?? null);
check('start 2026-12-08 07:00, enroll until 2026-12-17 23:59', ($r['cohort']['start'] ?? null) === '2026-12-08 07:00' && ($r['cohort']['enroll_until'] ?? null) === '2026-12-17 23:59', $r['cohort'] ?? null);
check('ends Dec 17 at 2:00 PM', ($r['end'] ?? null) === '2026-12-17 14:00', $r['end'] ?? null);
check('starts Tuesday 7:00 AM Eastern', ($r['startDay'] ?? null) === 'Tuesday, December 8, 2026' && ($r['startTime'] ?? null) === '7:00 AM Eastern', [$r['startDay'] ?? null, $r['startTime'] ?? null]);
check('day 1 is Genetics + Respiratory, 7 hours, Tue, Dec 8', ($r['day1'] ?? null) === ['n' => 1, 'subjects' => [['Genetics, Cell & Molecular Biology', 3], ['Respiratory', 4]], 'hours' => 7, 'dateText' => 'Tue, Dec 8'], $r['day1'] ?? null);
check("day label 'Day 1 · Tue, Dec 8'", ($r['label0'] ?? null) === 'Day 1 · Tue, Dec 8', $r['label0'] ?? null);
check('day 10 is Thu, Dec 17', ($r['lastDay'] ?? null) === ['n' => 10, 'dateText' => 'Thu, Dec 17', 'first' => 'Musculoskeletal'], $r['lastDay'] ?? null);
check('time-zone table: New York 7:00 AM to 2:00 PM', ($r['sched'][0] ?? null) === ['New York (EST)', '7:00 AM', '2:00 PM'], $r['sched'][0] ?? null);
check("uwcc_day_label still works ('Day 3 · Thu, Dec 10')", ($r['dayLabel3'] ?? null) === 'Day 3 · Thu, Dec 10', $r['dayLabel3'] ?? null);

echo "Step 1, late joining runs to the last class day:\n";
$r = scenario($root, $fx, $summary('step1', '2026-12-17 20:00'));
check('Dec 17 8 PM: still open, closes at 11:59 PM', ($r['state'] ?? null) === 'open' && ($r['started'] ?? null) === true && ($r['enrollEnd'] ?? null) === '2026-12-17 23:59', [$r['state'] ?? null, $r['enrollEnd'] ?? null]);
$r = scenario($root, $fx, $summary('step1', '2026-12-18 00:30'));
check('Dec 18: moves on to the January cohort', ($r['state'] ?? null) === 'open' && ($r['range'] ?? null) === 'Jan 12 to 21, 2027', [$r['state'] ?? null, $r['range'] ?? null]);

echo "Step 2 and Step 3 share the November step23 cohort:\n";
$r2 = scenario($root, $fx, $summary('step2', $dec1));
check('no PHP warnings (step 2)', !isset($r2['__error']), $r2['__error'] ?? null);
check('step 2 gets 8 days (no Step 3 only day)', ($r2['days'] ?? null) === 8 && ($r2['nDays'] ?? null) === 8, [$r2['days'] ?? null, $r2['nDays'] ?? null]);
check('step 2: 61 hours, Nov 24 to Dec 1, 2026', ($r2['hours'] ?? null) === 61 && ($r2['range'] ?? null) === 'Nov 24 to Dec 1, 2026', [$r2['hours'] ?? null, $r2['range'] ?? null]);
check('step 2 open on its last day (Dec 1)', ($r2['state'] ?? null) === 'open', $r2['state'] ?? null);
$r3 = scenario($root, $fx, $summary('step3', $dec1));
check('step 3 gets 9 days', ($r3['days'] ?? null) === 9 && ($r3['nDays'] ?? null) === 9, [$r3['days'] ?? null, $r3['nDays'] ?? null]);
check('step 3: 68 hours, Nov 24 to Dec 2, 2026, last day is CCS', ($r3['hours'] ?? null) === 68 && ($r3['range'] ?? null) === 'Nov 24 to Dec 2, 2026' && ($r3['lastDay']['first'] ?? null) === 'Step 3 CCS cases', [$r3['hours'] ?? null, $r3['range'] ?? null, $r3['lastDay'] ?? null]);
check('step 3: 8-hour sessions, 3:00 PM end', ($r3['session_hours'] ?? null) === 8 && ($r3['sched'][0][2] ?? null) === '3:00 PM', [$r3['session_hours'] ?? null, $r3['sched'][0] ?? null]);
$r2 = scenario($root, $fx, $summary('step2', '2026-12-02 09:00'));
check('Dec 2: step 2 has nothing on sale (its days are over)', ($r2['state'] ?? null) === 'none' && array_key_exists('cohort', $r2) && $r2['cohort'] === null && ($r2['nDays'] ?? null) === 0, $r2);
$r3 = scenario($root, $fx, $summary('step3', '2026-12-02 09:00'));
check('Dec 2: step 3 still open (Step 3 only day)', ($r3['state'] ?? null) === 'open', $r3['state'] ?? null);

echo "Finished cohorts are never on sale:\n";
$r = scenario($root, $fx, $summary('step1', '2026-11-03 10:00'));
check('Nov 3: finished November Step 1 cohort is skipped, December is on sale', ($r['range'] ?? null) === 'Dec 8 to 17, 2026', $r['range'] ?? null);

echo "Mastery unreachable and nothing cached:\n";
$noCache = ['UWCC_MASTERY_URL' => $dead, 'UWCC_MASTERY_CACHE' => "$tmp/none/crash-cohorts.json"];
@unlink(sys_get_temp_dir() . '/usmlewise_crash_cohorts.json'); // the fallback cache spot used when the cache folder is missing
$r = scenario($root, $noCache, $summary('step1', $dec1));
check('no PHP warnings', !isset($r['__error']), $r['__error'] ?? null);
check('cohort null, state none', array_key_exists('cohort', $r) && $r['cohort'] === null && ($r['state'] ?? null) === 'none', [$r['cohort'] ?? 'missing', $r['state'] ?? null]);
check('static defaults kept (7 days, 70 hours)', ($r['days'] ?? null) === 7 && ($r['hours'] ?? null) === 70, [$r['days'] ?? null, $r['hours'] ?? null]);
check('day list empty (page shows its own)', ($r['nDays'] ?? null) === 0, $r['nDays'] ?? null);
check("day label has no date ('Day 3')", ($r['dayLabel3'] ?? null) === 'Day 3', $r['dayLabel3'] ?? null);
$r = scenario($root, ['UWCC_MASTERY_JSON' => "$tmp/missing.json"], $summary('step3', $dec1));
check('missing fixture file: cohort null, state none', array_key_exists('cohort', $r) && $r['cohort'] === null && ($r['state'] ?? null) === 'none', $r);

echo "Malformed JSON:\n";
foreach (['{not json', '"just a string"', '{"cohorts": "nope"}', '{"cohorts": [{"step": "step1", "status": "upcoming", "days": [{"startUtc": "garbage", "endUtc": 5}]}, 7, null]}'] as $i => $bad) {
    file_put_contents("$tmp/bad$i.json", $bad);
    $r = scenario($root, ['UWCC_MASTERY_JSON' => "$tmp/bad$i.json"], $summary('step1', $dec1));
    check("bad input #$i: no warnings, cohort null, state none", !isset($r['__error']) && array_key_exists('cohort', $r) && $r['cohort'] === null && ($r['state'] ?? null) === 'none', $r['__error'] ?? [$r['cohort'] ?? 'missing', $r['state'] ?? null]);
}

echo "Disk cache:\n";
@mkdir("$tmp/cache");
$cacheFile = "$tmp/cache/crash-cohorts.json";
copy($fixture, $cacheFile);
touch($cacheFile, time() - 3600);
$r = scenario($root, ['UWCC_MASTERY_URL' => $dead, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
check('stale cache is used when Mastery is down', ($r['range'] ?? null) === 'Dec 8 to 17, 2026', $r['__error'] ?? $r['range'] ?? null);
clearstatcache();
check('stale cache is marked fresh again after a failed fetch', time() - filemtime($cacheFile) < 60, time() - filemtime($cacheFile));
file_put_contents($cacheFile, '{not json');
touch($cacheFile, time() - 3600);
$r = scenario($root, ['UWCC_MASTERY_URL' => $dead, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
check('corrupt cache + Mastery down: no warnings, state none', !isset($r['__error']) && ($r['state'] ?? null) === 'none', $r['__error'] ?? $r['state'] ?? null);

// A one-shot local server stands in for Mastery so the fetch-and-save path runs for real.
$port = 18000 + getmypid() % 1000;
$docroot = "$tmp/srv";
@mkdir("$docroot/api/public", 0777, true);
copy($fixture, "$docroot/api/public/crash-cohorts");
$srv = proc_open([PHP_BINARY, '-S', "127.0.0.1:$port", '-t', $docroot], [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $p);
usleep(400000);
@unlink($cacheFile);
$r = scenario($root, ['UWCC_MASTERY_URL' => "http://127.0.0.1:$port/api/public/crash-cohorts", 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
proc_terminate($srv);
proc_close($srv);
check('fetches from Mastery when there is no cache', ($r['range'] ?? null) === 'Dec 8 to 17, 2026', $r['__error'] ?? $r['range'] ?? null);
check('saves what it fetched to the cache', is_readable($cacheFile) && json_decode((string) file_get_contents($cacheFile), true)['cohorts'] ?? false);
$r = scenario($root, ['UWCC_MASTERY_URL' => $dead, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step3', $dec1));
check('fresh cache is used without asking Mastery again', ($r['range'] ?? null) === 'Nov 24 to Dec 2, 2026', $r['__error'] ?? $r['range'] ?? null);

// ---------------------------------------------------------------------------
// A feed built here: Mastery cohorts in any zone, with any dates.
function feed_cohort(string $id, string $step, string $label, string $firstDate, int $n, string $from, string $to, string $zone, string $status, array $subjects, bool $lastStep3Only = false): array
{
    $tz = new DateTimeZone($zone);
    $utc = new DateTimeZone('UTC');
    $days = [];
    for ($i = 0; $i < $n; $i++) {
        $date = (new DateTimeImmutable($firstDate, $tz))->modify("+$i days")->format('Y-m-d');
        $days[] = [
            'n' => $i + 1, 'date' => $date,
            'startUtc' => (new DateTimeImmutable("$date $from", $tz))->setTimezone($utc)->format('Y-m-d\TH:i:s.000\Z'),
            'endUtc' => (new DateTimeImmutable("$date $to", $tz))->setTimezone($utc)->format('Y-m-d\TH:i:s.000\Z'),
            'step3Only' => $lastStep3Only && $i === $n - 1,
            'subjects' => $subjects[$i % count($subjects)],
        ];
    }
    return ['courseId' => $id, 'step' => $step, 'label' => $label, 'startDate' => $days[0]['date'], 'endDate' => end($days)['date'],
        'timeZone' => $zone, 'dailyStart' => $from, 'dailyEnd' => $to, 'status' => $status,
        'firstStartUtc' => $days[0]['startUtc'], 'finishesAtUtc' => end($days)['endUtc'], 'price' => 49900,
        'checkoutProduct' => $step === 'step1' ? 'step1-live' : 'step23-live', 'days' => $days];
}
$s1Subjects = [[['name' => 'Genetics, Cell & Molecular Biology', 'hours' => 3], ['name' => 'Respiratory', 'hours' => 4]], [['name' => 'Biochemistry & Nutrition', 'hours' => 3.5], ['name' => 'Renal', 'hours' => 3.5]]];
$s23Subjects = [[['name' => 'Pediatrics', 'hours' => 2.5], ['name' => 'Gastrointestinal', 'hours' => 5.5]], [['name' => 'Renal', 'hours' => 4], ['name' => 'Endocrine', 'hours' => 3.5]]];
$january = ['generatedAt' => '2027-01-05T12:00:00.000Z', 'cohorts' => [
    feed_cohort('usmlewisestep1cohort202612', 'step1', 'December 2026', '2026-12-08', 10, '07:00', '14:00', 'America/New_York', 'finished', $s1Subjects),
    feed_cohort('usmlewisestep1cohort202701', 'step1', 'January 2027', '2027-01-12', 10, '07:00', '14:00', 'America/New_York', 'upcoming', $s1Subjects),
    feed_cohort('usmlewisestep23cohort202701', 'step23', 'January 2027', '2027-01-19', 9, '07:00', '15:00', 'America/New_York', 'upcoming', $s23Subjects, true),
]];
file_put_contents("$tmp/january.json", json_encode($january));

echo "Pages with the January feed (seen on Jan 5, 2027):\n";
// Renders a page the way the server would and returns its HTML ('' plus a failure when PHP complains).
function render_page(string $root, string $page, array $consts): array
{
    $pre = tempnam(sys_get_temp_dir(), 'uwccpre') . '.php';
    $defs = '';
    foreach ($consts as $k => $v) $defs .= 'define(' . var_export($k, true) . ', ' . var_export($v, true) . ');';
    file_put_contents($pre, '<?php $_SERVER["DOCUMENT_ROOT"] = ' . var_export($root, true) . '; $_SERVER["REQUEST_URI"] = "/"; $_SERVER["HTTP_HOST"] = "usmlewise.com";' . $defs);
    $proc = proc_open([PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=E_ALL', '-d', 'auto_prepend_file=' . $pre, "$root/$page"], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $html = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);
    $exit = proc_close($proc);
    @unlink($pre);
    $bad = $exit !== 0 || $err !== '' || preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error): /', $html);
    return [$html, $bad ? "exit $exit " . trim($err) . ' ' . (preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error): [^\n]*/', $html, $m) ? $m[0] : '') : null];
}
$jan = ['UWCC_MASTERY_JSON' => "$tmp/january.json", 'UWCC_NOW' => '2027-01-05 10:00'];
$stale = '/Dec(ember)? ?(1|2|8|17)\b|Nov(ember)? ?24|DEC \d|NOV 24|cdbu1brx0peuyo75xzpwjcota|usmlewisestep1cohort202612/';
$pages = [
    'step-1-live-crash-course/index.php'       => ['Jan 12 → Jan 21, 2027', 'January 12 to 21', '10-Day High-Yield', 'value="usmlewisestep1cohort202701"', 'data-cp-product="step1-live"', 'Tue, Jan 12', 'Pakistan (PKT)'],
    'step-1-live-high-yield-crash-course.php'  => ['Jan 12 to 21, 2027', 'value="usmlewisestep1cohort202701"', 'data-cp-product="step1-live"', 'Day 1 · Tue, Jan 12'],
    'step-2-crash-course-enrollment/index.php' => ['Jan 19 → Jan 26, 2027', 'Jan 19 to 26, 2027', '8-Day High-Yield', 'TUE, JAN 19', 'Pakistan (PKT)', 'value="cmtb3d8b90n2oqyu2t9a69zlc"'],
    'step-3-crash-course-enrollment/index.php' => ['Jan 19 → Jan 27, 2027', 'Jan 19 to 27, 2027', '9-Day High-Yield', 'WED, JAN 27', 'Pakistan (PKT)', 'buy.stripe.com'],
    'step-2-live-crash-course.php'             => ['Jan 19 to 26, 2027', 'Day 8 · Tue, Jan 26'],
    'step-3-live-crash-course.php'             => ['Jan 19 to 27, 2027', 'Day 9 · Wed, Jan 27'],
    'step-1-mastery-landing/index.php'         => ['your 10-day crash course'],
    'events.php'                               => ['Jan 12 to 21, 2027', 'Jan 19 to 27, 2027'],
];
foreach ($pages as $page => $wants) {
    [$html, $err] = render_page($root, $page, $jan);
    check("$page renders without PHP warnings", $err === null, $err);
    $missing = array_values(array_filter($wants, static fn($w) => strpos($html, $w) === false));
    check("$page shows the January cohort", !$missing, $missing);
    preg_match_all($stale, preg_replace('~<!--.*?-->~s', '', $html), $m);
    check("$page has no December/November dates or old course ids left", !$m[0], array_slice(array_unique($m[0]), 0, 5));
}

echo "Pages with Mastery unreachable and nothing cached:\n";
$down = ['UWCC_MASTERY_URL' => $dead, 'UWCC_MASTERY_CACHE' => "$tmp/none/x.json", 'UWCC_NOW' => '2027-01-05 10:00'];
foreach (array_keys($pages) as $page) {
    [$html, $err] = render_page($root, $page, $down);
    check("$page renders without PHP warnings", $err === null, $err);
    preg_match_all($stale, preg_replace('~<!--.*?-->~s', '', $html), $m);
    $oldIdOk = $page === 'step-1-live-high-yield-crash-course.php' || $page === 'step-1-live-crash-course/index.php'; // falls back to the first cohort's id on purpose
    $left = array_values(array_filter(array_unique($m[0]), static fn($x) => !($oldIdOk && $x === 'cdbu1brx0peuyo75xzpwjcota')));
    check("$page shows no stale dates", !$left, array_slice($left, 0, 5));
}
foreach (['step-1-live-crash-course/index.php' => 'Notify me on WhatsApp', 'step-2-crash-course-enrollment/index.php' => 'Notify me on WhatsApp', 'step-3-crash-course-enrollment/index.php' => 'Notify me on WhatsApp'] as $page => $want) {
    [$html] = render_page($root, $page, $down);
    check("$page offers WhatsApp notify instead of the buy box", strpos($html, $want) !== false && strpos($html, 'Next dates coming soon') !== false && strpos($html, 'Yours today') === false);
}

echo "Persistent cache folder on the server:\n";
@mkdir("$tmp/site/releases/20261201/data", 0777, true);
@mkdir("$tmp/site/shared", 0777, true);
$r = scenario($root, [], 'return [uwcc_cache_file(' . var_export("$tmp/site/releases/20261201/data", true) . '), uwcc_cache_file(' . var_export("$tmp/laptop/data", true) . ')];');
check('in a release with a shared folder: shared/crash-cohorts-cache.json', ($r[0] ?? null) === "$tmp/site/shared/crash-cohorts-cache.json", $r);
check('anywhere else: data/cache/crash-cohorts.json', ($r[1] ?? null) === "$tmp/laptop/data/cache/crash-cohorts.json", $r);
rmdir("$tmp/site/shared");
$r = scenario($root, [], 'return [uwcc_cache_file(' . var_export("$tmp/site/releases/20261201/data", true) . ')];');
check('in a release without a shared folder: data/cache inside the release', $r === ["$tmp/site/releases/20261201/data/cache/crash-cohorts.json"], $r);

echo "A valid empty feed:\n";
$port2 = $port + 1;
$srv = proc_open([PHP_BINARY, '-S', "127.0.0.1:$port2", '-t', $docroot], [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $p);
usleep(400000);
$live = "http://127.0.0.1:$port2/api/public/crash-cohorts"; // serves the full December fixture
file_put_contents($cacheFile, '{"generatedAt":"2026-12-01T15:00:00.000Z","cohorts":[]}');
$r = scenario($root, ['UWCC_MASTERY_URL' => $live, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
check('fresh empty feed is trusted: nothing on sale, Mastery not asked again', ($r['state'] ?? null) === 'none' && array_key_exists('cohort', $r) && $r['cohort'] === null, $r['__error'] ?? $r['state'] ?? null);
touch($cacheFile, time() - 3600);
$r = scenario($root, ['UWCC_MASTERY_URL' => $live, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
check('stale empty feed is refreshed from Mastery', ($r['range'] ?? null) === 'Dec 8 to 17, 2026', $r['__error'] ?? $r['range'] ?? null);
file_put_contents("$docroot/api/public/crash-cohorts", '{"generatedAt":"2026-12-01T15:00:00.000Z","cohorts":[]}');
touch($cacheFile, time() - 3600);
$r = scenario($root, ['UWCC_MASTERY_URL' => $live, 'UWCC_MASTERY_CACHE' => $cacheFile], $summary('step1', $dec1));
clearstatcache();
check('Mastery answering an empty feed: nothing on sale, and it is cached', ($r['state'] ?? null) === 'none' && json_decode((string) file_get_contents($cacheFile), true)['cohorts'] === [], $r['__error'] ?? $r['state'] ?? null);
proc_terminate($srv);
proc_close($srv);

echo "Late joining ends at 11:59 PM in the cohort's own time zone:\n";
$karachi = ['generatedAt' => '2027-02-01T00:00:00.000Z', 'cohorts' => [
    feed_cohort('karachistep1', 'step1', 'February 2027', '2027-02-01', 10, '17:00', '23:00', 'Asia/Karachi', 'upcoming', $s1Subjects),
]];
file_put_contents("$tmp/karachi.json", json_encode($karachi));
$k = ['UWCC_MASTERY_JSON' => "$tmp/karachi.json"];
$r = scenario($root, $k, $summary('step1', '2027-02-10 13:30'));
check('enroll_until is Feb 10 23:59 Karachi = 1:59 PM New York', ($r['cohort']['enroll_until'] ?? null) === '2027-02-10 13:59' && ($r['state'] ?? null) === 'open', [$r['cohort'] ?? null, $r['state'] ?? null]);
check('Karachi 5:00 PM shows as 7:00 AM Eastern', ($r['startTime'] ?? null) === '7:00 AM Eastern', $r['startTime'] ?? null);
$r = scenario($root, $k, $summary('step1', '2027-02-10 14:30'));
check('after 11:59 PM Karachi on the last day it is no longer on sale', ($r['state'] ?? null) === 'none', $r['state'] ?? null);

echo "Impossible dates in the feed drop that cohort, never the page:\n";
$badDate = feed_cohort('baddate', 'step1', 'Bad date', '2027-01-02', 10, '07:00', '14:00', 'America/New_York', 'upcoming', $s1Subjects);
$badDate['days'][9]['date'] = '2026-13-45';
$rollover = feed_cohort('rollover', 'step1', 'Rollover', '2027-01-03', 10, '07:00', '14:00', 'America/New_York', 'upcoming', $s1Subjects);
$rollover['days'][0]['startUtc'] = '2026-02-30T12:00:00.000Z';
$badHour = feed_cohort('badhour', 'step1', 'Bad hour', '2027-01-04', 10, '07:00', '14:00', 'America/New_York', 'upcoming', $s1Subjects);
$badHour['days'][0]['startUtc'] = '2027-01-04T25:00:00.000Z';
$garbage = feed_cohort('garbage', 'step23', 'Garbage', '2027-01-05', 9, '07:00', '15:00', 'America/New_York', 'upcoming', $s23Subjects, true);
$garbage['days'][3]['endUtc'] = 'not-a-dateT99:99Z';
$badZone = feed_cohort('badzone', 'step23', 'Bad zone', '2027-01-06', 9, '07:00', '15:00', 'America/New_York', 'upcoming', $s23Subjects, true);
$badZone['timeZone'] = 'Mars/Olympus_Mons';
$badZone['days'][0]['date'] = '2027-02-29';
$good = feed_cohort('goodjan', 'step1', 'January 2027', '2027-01-12', 10, '07:00', '14:00', 'America/New_York', 'upcoming', $s1Subjects);
file_put_contents("$tmp/baddates.json", json_encode(['generatedAt' => 'x', 'cohorts' => [$badDate, $rollover, $badHour, $garbage, $badZone, $good]]));
$bd = ['UWCC_MASTERY_JSON' => "$tmp/baddates.json"];
$r = scenario($root, $bd, 'return array_map(fn($c) => $c["courseId"], uwcc_mastery_cohorts());');
check('only the good cohort survives (2026-13-45, Feb 30, hour 25, garbage, Feb 29 2027 dropped)', $r === ['goodjan'], $r);
$r = scenario($root, $bd, $summary('step1', '2027-01-01 10:00'));
check('step 1 sells the good January cohort, no warnings', ($r['range'] ?? null) === 'Jan 12 to 21, 2027' && ($r['cohort']['course_id'] ?? null) === 'goodjan', $r['__error'] ?? $r['range'] ?? null);
$r = scenario($root, $bd, $summary('step3', '2027-01-01 10:00'));
check('step 3 (only bad cohorts): nothing on sale, no warnings', !isset($r['__error']) && ($r['state'] ?? null) === 'none', $r['__error'] ?? $r['state'] ?? null);
file_put_contents("$tmp/onlybad.json", json_encode(['generatedAt' => 'x', 'cohorts' => [$badDate]]));
$r = scenario($root, ['UWCC_MASTERY_JSON' => "$tmp/onlybad.json"], 'return ["list" => uwcc_mastery_cohorts(), "state" => uwcc_live_cohort("step1")["state"]];');
check('a feed of only a 2026-13-45 cohort gives [] and state none', ($r['list'] ?? null) === [] && ($r['state'] ?? null) === 'none', $r);
foreach (array_keys($pages) as $page) {
    [$html, $err] = render_page($root, $page, $bd + ['UWCC_NOW' => '2027-01-01 10:00']);
    check("$page renders with the bad-dates feed (no fatal, no warnings)", $err === null && strlen($html) > 1000, $err);
}

$rm = static function (string $dir) use (&$rm): void {
    foreach (glob("$dir/*") ?: [] as $f) is_dir($f) ? $rm($f) : unlink($f);
    rmdir($dir);
};
$rm($tmp);

echo "\n$passes passed, $fails failed\n";
exit($fails ? 1 : 0);
