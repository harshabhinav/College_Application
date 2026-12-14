<?php
declare(strict_types=1);

/**
 * Stateless helpers. No PHP $_SESSION anywhere — the project runs on
 * Vercel's serverless PHP where each request may hit a different instance.
 *
 * CSRF and the human-check are both HMAC-signed tokens that carry a
 * timestamp. Nothing is stored on the server between requests.
 */

/** Safe HTML escape for every echo of user data. */
function e(mixed $value): string
{
    if ($value === null) { return ''; }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Render helper for the sticky form. On a validation failure submit.php
 * re-renders the form view and passes $old=$_POST; so we read from there.
 */
function old(array $old, string $field, mixed $default = ''): string
{
    if (!isset($old[$field])) { return (string) $default; }
    $v = $old[$field];
    return is_array($v) ? '' : (string) $v;
}

function old_array(array $old, string $field): array
{
    $v = $old[$field] ?? [];
    return is_array($v) ? $v : [];
}

function err(array $errors, string $field): string
{
    return isset($errors[$field]) ? e($errors[$field]) : '';
}

/* -----------------------------------------------------------
 * Stateless CSRF: token = base64url(timestamp.sig), where
 * sig = hmac_sha256(timestamp, APP_SECRET). The token is valid
 * if the HMAC matches and (now - ts) < 2 hours.
 * --------------------------------------------------------- */

function csrf_issue(): string
{
    $ts  = time();
    $sig = hash_hmac('sha256', (string) $ts, app_secret());
    return $ts . '.' . $sig;
}

function csrf_verify(?string $token, int $maxAgeSec = 7200): bool
{
    if (!is_string($token) || substr_count($token, '.') !== 1) { return false; }
    [$tsStr, $sig] = explode('.', $token, 2);
    if (!ctype_digit($tsStr)) { return false; }
    $ts = (int) $tsStr;
    if ($ts <= 0 || abs(time() - $ts) > $maxAgeSec) { return false; }
    $expected = hash_hmac('sha256', (string) $ts, app_secret());
    return hash_equals($expected, $sig);
}

/* -----------------------------------------------------------
 * Stateless human check: server shows "a + b"; the form carries
 *   a, b and token = "{ts}.{hmac_sha256(ts.a.b, SECRET)}".
 * On submit, verify (a,b,token) match and the user's answer = a+b.
 * --------------------------------------------------------- */

function captcha_issue(): array
{
    $a   = random_int(2, 9);
    $b   = random_int(2, 9);
    $ts  = time();
    $sig = hash_hmac('sha256', $ts . '.' . $a . '.' . $b, app_secret());
    return ['a' => $a, 'b' => $b, 'token' => $ts . '.' . $sig];
}

function captcha_verify(int $a, int $b, string $token, ?string $answer, int $maxAgeSec = 7200): bool
{
    if ($answer === null || !is_numeric($answer)) { return false; }
    if (substr_count($token, '.') !== 1) { return false; }
    [$tsStr, $sig] = explode('.', $token, 2);
    if (!ctype_digit($tsStr)) { return false; }
    $ts = (int) $tsStr;
    if (abs(time() - $ts) > $maxAgeSec) { return false; }
    $expected = hash_hmac('sha256', $ts . '.' . $a . '.' . $b, app_secret());
    if (!hash_equals($expected, $sig)) { return false; }
    return (int) $answer === $a + $b;
}

/* ----------------------------- formatting ----------------------------- */

function fmt_date(string $iso): string
{
    $d = DateTimeImmutable::createFromFormat('Y-m-d', $iso);
    return $d ? $d->format('d-m-Y') : $iso;
}

function fmt_bytes(int $bytes): string
{
    if ($bytes < 1024) { return $bytes . ' B'; }
    if ($bytes < 1024 * 1024) { return number_format($bytes / 1024, 1) . ' KB'; }
    return number_format($bytes / (1024 * 1024), 2) . ' MB';
}

function new_application_number(): string
{
    return 'APP' . date('Y') . '-' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
}

function now_ist_formatted(): string
{
    $tz = new DateTimeZone(APP_TIMEZONE);
    return (new DateTimeImmutable('now', $tz))->format('d-m-Y H:i') . ' IST';
}
