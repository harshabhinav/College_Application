<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/validate.php';

boot_session();

/**
 * Entry point for the form POST.
 * Validate, then either redirect back to the form with errors,
 * or stash a cleaned application in $_SESSION and redirect to success.php.
 * Using redirect-after-POST means refreshing success.php never resubmits.
 */

// 1. Only accept POST.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

// 2. Honeypot: silently reject bot submissions.
if (!empty($_POST['website'])) {
    header('Location: index.php', true, 303);
    exit;
}

// 3. CSRF check.
if (!csrf_check($_POST['csrf'] ?? null)) {
    $_SESSION['flash'] = [
        'errors' => ['_global' => 'Session expired or invalid token. Please try again.'],
        'old'    => [],
    ];
    header('Location: index.php', true, 303);
    exit;
}

// 4. Full validation.
[$cleaned, $errors] = validate_application();

if (!empty($errors)) {
    // Keep typed values so the sticky form repopulates. NEVER keep file contents.
    $old = [];
    foreach ($_POST as $k => $v) {
        if ($k === 'csrf' || $k === 'website' || $k === 'captcha') { continue; }
        if (is_string($v) || is_array($v)) { $old[$k] = $v; }
    }
    $_SESSION['flash'] = ['errors' => $errors, 'old' => $old];
    captcha_rotate();
    header('Location: index.php', true, 303);
    exit;
}

// 5. Success. Attach a server-generated application number and timestamp.
$cleaned['application_number'] = new_application_number();
$cleaned['submitted_at']       = now_ist_formatted();

// Regenerate the session ID so the cleaned data sits in a fresh session.
session_regenerate_id(true);
$_SESSION['application'] = $cleaned;
captcha_rotate();
unset($_SESSION['flash']);

header('Location: success.php', true, 303);
exit;
