<?php
declare(strict_types=1);

/**
 * GET / - renders the empty form.
 *
 * Stateless entry point. No sessions, no disk writes.
 */

require __DIR__ . '/../lib/config.php';
require __DIR__ . '/../lib/helpers.php';
require __DIR__ . '/../lib/catalogue.php';

send_security_headers();
header('Content-Type: text/html; charset=UTF-8');

// Empty state for the sticky-form template.
$old    = [];
$errors = [];

require __DIR__ . '/../lib/views/form.php';
