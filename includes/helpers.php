<?php
declare(strict_types=1);

/**
 * Small output and session helpers used across the form and result pages.
 *
 * Viva note: these wrap the PHP primitives that matter for correctness —
 * htmlspecialchars (XSS), random_bytes (CSRF), hash_equals (timing-safe
 * compare). Keeping them in one file makes every call site uniform.
 */

/** Safe HTML escape for every echo of user data. */
function e(mixed $value): string
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Read a flashed "old" (previously typed) value, for the sticky form. */
function old(string $field, mixed $default = ''): string
{
    $old = $_SESSION['flash']['old'] ?? [];
    if (!isset($old[$field])) {
        return (string) $default;
    }
    $v = $old[$field];
    return is_array($v) ? '' : (string) $v;
}

/** Return the array of previously chosen checkbox values (for checked state). */
function old_array(string $field): array
{
    $old = $_SESSION['flash']['old'] ?? [];
    $v = $old[$field] ?? [];
    return is_array($v) ? $v : [];
}

/** Error message for a given field, HTML-escaped. */
function error(string $field): string
{
    $errors = $_SESSION['flash']['errors'] ?? [];
    return isset($errors[$field]) ? e($errors[$field]) : '';
}

/** Is there any error at all? */
function has_errors(): bool
{
    return !empty($_SESSION['flash']['errors']);
}

/** All errors as an associative array (used by the top banner). */
function all_errors(): array
{
    return $_SESSION['flash']['errors'] ?? [];
}

function clear_flash(): void
{
    unset($_SESSION['flash']);
}

/** CSRF token generated once per session; same token across the form page. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $submitted): bool
{
    $expected = $_SESSION['csrf'] ?? '';
    return is_string($submitted) && $expected !== ''
        && hash_equals($expected, $submitted);
}

/** Simple additive human-check (viva: anti-bot without a third-party service). */
function captcha_make(): array
{
    $a = random_int(2, 9);
    $b = random_int(2, 9);
    $_SESSION['captcha_answer'] = $a + $b;
    return [$a, $b];
}

function captcha_check(?string $submitted): bool
{
    $expected = $_SESSION['captcha_answer'] ?? null;
    return $expected !== null
        && is_numeric($submitted)
        && (int) $submitted === (int) $expected;
}

function captcha_values(): array
{
    if (!isset($_SESSION['captcha_a'], $_SESSION['captcha_b'])
        || !isset($_SESSION['captcha_answer'])) {
        [$a, $b] = captcha_make();
        $_SESSION['captcha_a'] = $a;
        $_SESSION['captcha_b'] = $b;
    }
    return [(int) $_SESSION['captcha_a'], (int) $_SESSION['captcha_b']];
}

function captcha_rotate(): void
{
    unset($_SESSION['captcha_a'], $_SESSION['captcha_b'], $_SESSION['captcha_answer']);
    captcha_values();
}

/** Format a date-of-birth string (YYYY-MM-DD) for display as DD-MM-YYYY. */
function fmt_date(string $iso): string
{
    $d = DateTimeImmutable::createFromFormat('Y-m-d', $iso);
    return $d ? $d->format('d-m-Y') : $iso;
}

/** Human-readable file size. */
function fmt_bytes(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    if ($bytes < 1024 * 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return number_format($bytes / (1024 * 1024), 2) . ' MB';
}

/** Generate an application number like APP2026-48219. */
function new_application_number(): string
{
    return 'APP' . date('Y') . '-' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
}

/** Current date-time in IST, nicely formatted. */
function now_ist_formatted(): string
{
    $tz = new DateTimeZone(APP_TIMEZONE);
    return (new DateTimeImmutable('now', $tz))->format('d-m-Y H:i') . ' IST';
}
