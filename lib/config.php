<?php
declare(strict_types=1);

/**
 * Global configuration for the CampusConnect portal.
 * Set APP_SECRET via environment variable (Vercel / Render).
 */

const PORTAL_NAME    = 'CampusConnect';
const PORTAL_TAGLINE = 'Online college admissions, one portal.';
const ACADEMIC_YEAR  = '2026-27';
const APP_TIMEZONE   = 'Asia/Kolkata';

/** Upload limits (bytes). Keep aligned with php.ini (uploads 3M, post 4M). */
const PHOTO_MAX_BYTES     = 1 * 1024 * 1024;   // 1 MB
const SIGNATURE_MAX_BYTES = 512 * 1024;        // 500 KB
const MARKSCARD_MAX_BYTES = 1572864;           // 1.5 MB

/** Pixel limits for the applicant photo. */
const PHOTO_MIN_WIDTH  = 200;
const PHOTO_MIN_HEIGHT = 250;
const PHOTO_MAX_WIDTH  = 2000;
const PHOTO_MAX_HEIGHT = 2500;

/** Common option lists not tied to the catalogue. */
const GENDERS = ['Male', 'Female', 'Other', 'Prefer not to say'];
const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
const CATEGORIES = ['GM', 'SC', 'ST', 'Cat-1', '2A', '2B', '3A', '3B', 'Other'];
const STATES = [
    'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
    'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka',
    'Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram',
    'Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana',
    'Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Andaman & Nicobar Islands',
    'Chandigarh','Dadra & Nagar Haveli and Daman & Diu','Delhi','Jammu & Kashmir',
    'Ladakh','Lakshadweep','Puducherry',
];
const INCOME_BANDS = [
    'Below Rs. 2.5 Lakh','Rs. 2.5 - 5 Lakh','Rs. 5 - 8 Lakh','Rs. 8 - 12 Lakh','Above Rs. 12 Lakh',
];
const BOARDS_X   = ['CBSE', 'ICSE', 'Karnataka SSLC', 'Other'];
const BOARDS_XII = ['CBSE', 'ICSE', 'Karnataka PUC', 'Other'];
const STREAMS    = ['Science', 'Commerce', 'Arts', 'Other'];
const EXTRA_CURRICULARS = [
    'Sports', 'Music', 'Dance', 'Coding club', 'NCC/NSS', 'Arts', 'Other',
];
const HEARD_FROM = [
    'Website', 'Friend/Family', 'Social media', 'Newspaper', 'School/PUC', 'Other',
];

date_default_timezone_set(APP_TIMEZONE);

/**
 * Secret used to sign stateless CSRF / human-check tokens.
 * Loaded from env vars on Vercel/Render. In local dev, falls back
 * to a built-in secret BUT logs a warning so we never run production
 * without a real APP_SECRET.
 */
function app_secret(): string
{
    $s = getenv('APP_SECRET');
    if (is_string($s) && strlen($s) >= 16) {
        return $s;
    }
    // Dev fallback - never acceptable in production.
    if (getenv('VERCEL') || getenv('RENDER')) {
        http_response_code(500);
        exit('APP_SECRET env var is required in production.');
    }
    error_log('[CampusConnect] WARNING: APP_SECRET not set; using dev secret.');
    return 'dev-secret-not-for-production-use-please';
}

/** Send a common set of security headers from every entry point. */
function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: DENY');
    header('Cache-Control: no-store');
}
