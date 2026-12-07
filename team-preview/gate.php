<?php
/**
 * Password gate for /team-preview/ (private Mastery platform mockups).
 *
 * Every page in this folder starts with:  require_once __DIR__ . '/gate.php';
 * Visitors without the right cookie see a password form instead of the page.
 *
 * How it works (no server secrets and no sessions, because the repo is public
 * and this has to run on the production host as-is):
 *   - gate-config.php holds a salt and sha256(token), where token is
 *     PBKDF2(password, salt). The token cannot be computed without the
 *     password, and the password cannot be recovered from the repo without
 *     brute force (the generated password is long and random).
 *   - A correct password sets the token as an HttpOnly cookie for 14 days.
 *     Each request re-checks sha256(cookie) against the stored fingerprint.
 *
 * Change the password:  php deploy/set-password.php  (in the mockups folder),
 * then build and push again. Old cookies stop working immediately.
 *
 * Note: this protects the live pages only. Static CSS/JS under assets/ is
 * served directly by the web server and is not gated.
 */
declare(strict_types=1);

$tpCfg = require __DIR__ . '/gate-config.php';

// Caching. The production Varnish layer ignores Cache-Control and keeps every
// GET page for a week keyed by URL alone, which served the password form to
// signed-in people and signed-in pages to strangers. So:
//   - Vary: Cookie keeps a signed-in copy apart from the signed-out copy (the
//     signed-in copy is only ever handed to a request carrying that cookie);
//   - X-Cache-Lifetime shortens Varnish's copy to a minute, so a password
//     change takes effect quickly (same header the cohort pages use).
// The Cache-Control lines are for browsers and any other CDN.
header('Vary: Cookie');
header('X-Cache-Lifetime: 60');
header('Cache-Control: private, no-store, max-age=0');
header('Surrogate-Control: no-store');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex, nofollow, noarchive');

const TP_COOKIE = 'uwtp';
// No trailing slash on purpose: the site's router canonicalizes /team-preview/
// to /team-preview, and a cookie path of "/team-preview" matches both forms.
const TP_BASE = '/team-preview';
const TP_ITER = 100000;

function tp_token(string $password, string $salt): string
{
    // Forgiving input: case, spaces and dashes do not matter.
    $pw = strtolower((string) preg_replace('/[\s-]+/', '', substr($password, 0, 128)));
    return hash_pbkdf2('sha256', $pw, $salt, TP_ITER, 64, false);
}

function tp_valid(string $token, string $fingerprint): bool
{
    return strlen($token) === 64 && ctype_xdigit($token)
        && hash_equals($fingerprint, hash('sha256', $token));
}

$tpSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

$tpAuthed = isset($_COOKIE[TP_COOKIE]) && is_string($_COOKIE[TP_COOKIE])
    && tp_valid($_COOKIE[TP_COOKIE], $tpCfg['fp']);

$tpError = false;
if (!$tpAuthed
    && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
    && isset($_POST['tp_password']) && is_string($_POST['tp_password'])) {
    $token = tp_token($_POST['tp_password'], $tpCfg['salt']);
    if (tp_valid($token, $tpCfg['fp'])) {
        setcookie(TP_COOKIE, $token, [
            'expires' => time() + 14 * 86400,
            'path' => TP_BASE,
            'secure' => $tpSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        // Post/redirect/get back to the page they asked for (same folder only).
        $dest = (string) ($_SERVER['REQUEST_URI'] ?? TP_BASE);
        if (!preg_match('#^' . preg_quote(TP_BASE, '#') . '(?:[/?]|$)#', $dest) || strpos($dest, '\\') !== false) {
            $dest = TP_BASE;
        }
        header('Location: ' . $dest, true, 303);
        exit;
    }
    usleep(800000); // slow down guessing
    $tpError = true;
}

if (!$tpAuthed) {
    header('Content-Type: text/html; charset=utf-8');
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Team preview</title>
<style>
  :root { --bg:#f6f4ef; --card:#fff; --line:#dedad0; --text:#1d1d22; --muted:#6b6b73; --blue:#2c3386; --blue-h:#232a70; --red:#c1171a; }
  @media (prefers-color-scheme: dark) { :root { --bg:#14141a; --card:#1c1c24; --line:#32323d; --text:#ecebf0; --muted:#9a9aa6; --blue:#7f89e8; --blue-h:#99a1ef; --red:#ff7d80; } }
  * { box-sizing: border-box; }
  body { margin:0; min-height:100vh; display:grid; place-items:center; padding:24px; background:var(--bg); color:var(--text); font:16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
  .box { width:100%; max-width:380px; background:var(--card); border:1px solid var(--line); border-radius:12px; padding:28px; }
  .tag { font:500 12px/1 ui-monospace, "SF Mono", Consolas, monospace; letter-spacing:.06em; text-transform:uppercase; color:var(--muted); }
  h1 { font-size:22px; line-height:1.25; margin:10px 0 6px; }
  p { margin:0 0 18px; color:var(--muted); font-size:15px; }
  label { display:block; font-size:14px; font-weight:600; margin-bottom:6px; }
  input[type=password] { width:100%; height:44px; padding:0 12px; font:inherit; color:var(--text); background:var(--bg); border:1px solid var(--line); border-radius:8px; }
  input[type=password]:focus-visible { outline:2px solid var(--blue); outline-offset:1px; border-color:var(--blue); }
  button { margin-top:14px; width:100%; height:44px; font:inherit; font-weight:600; color:#fff; background:var(--blue); border:0; border-radius:8px; cursor:pointer; }
  button:hover { background:var(--blue-h); }
  @media (prefers-color-scheme: dark) { button { color:#14141a; } }
  .err { margin:0 0 14px; font-size:14px; color:var(--red); }
</style>
</head>
<body>
<main class="box">
  <div class="tag">USMLE Wise &middot; Private</div>
  <h1>Mastery platform mockups</h1>
  <p>Enter the password you were given to view the team preview.</p>
  <?php if ($tpError): ?><div class="err" role="alert">That password did not work. Check it and try again.</div><?php endif; ?>
  <form method="post" autocomplete="off">
    <label for="tp_password">Password</label>
    <input type="password" id="tp_password" name="tp_password" required autofocus autocomplete="current-password">
    <button type="submit">Open the mockups</button>
  </form>
</main>
</body>
</html>
<?php
    exit;
}

// Someone opened gate.php itself while signed in: send them to the hub.
if (realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === realpath(__FILE__)) {
    header('Location: ' . TP_BASE);
    exit;
}
