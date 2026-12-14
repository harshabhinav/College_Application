<?php
declare(strict_types=1);

/**
 * POST /submit - validates the application and renders the receipt
 * directly in the response. No redirects, no sessions.
 *
 * If the user opens /submit with GET, send them back to /.
 */

require __DIR__ . '/../lib/config.php';
require __DIR__ . '/../lib/helpers.php';
require __DIR__ . '/../lib/catalogue.php';
require __DIR__ . '/../lib/validate.php';

send_security_headers();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /', true, 303);
    exit;
}

header('Content-Type: text/html; charset=UTF-8');

// Honeypot: silently reject bots.
if (!empty($_POST['website'])) {
    header('Location: /', true, 303);
    exit;
}

// Stateless CSRF check.
if (!csrf_verify($_POST['csrf'] ?? null)) {
    http_response_code(422);
    $old    = $_POST;
    $errors = ['_global' => 'Your session expired or the form was tampered with. Please try again.'];
    require __DIR__ . '/../lib/views/form.php';
    exit;
}

// Stateless human-check.
$capA     = (int) ($_POST['captcha_a'] ?? 0);
$capB     = (int) ($_POST['captcha_b'] ?? 0);
$capToken = (string) ($_POST['captcha_token'] ?? '');
$capAns   = $_POST['captcha'] ?? '';
if (!captcha_verify($capA, $capB, $capToken, is_string($capAns) ? $capAns : null)) {
    http_response_code(422);
    $old    = $_POST;
    $errors = ['captcha' => 'Human-check answer is incorrect.'];
    require __DIR__ . '/../lib/views/form.php';
    exit;
}

// Validate everything else.
[$cleaned, $errors] = validate_application();

if (!empty($errors)) {
    http_response_code(422);
    $old = $_POST;
    require __DIR__ . '/../lib/views/form.php';
    exit;
}

// Success. Attach server-authoritative metadata and render the receipt.
$cleaned['application_number'] = new_application_number();
$cleaned['submitted_at']       = now_ist_formatted();

http_response_code(200);
$a = $cleaned;
require __DIR__ . '/../lib/views/receipt.php';
