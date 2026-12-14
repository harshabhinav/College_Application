<?php
declare(strict_types=1);

/**
 * Site-wide configuration for the College Application demo.
 * Change COLLEGE_NAME and ACADEMIC_YEAR here and nowhere else.
 */

const COLLEGE_NAME   = 'Unified Engineering Admissions Portal';
const COLLEGE_SHORT  = 'UEA';
const ACADEMIC_YEAR  = '2026-27';
const APP_TIMEZONE   = 'Asia/Kolkata';

/**
 * List of fictional institutes the applicant can apply to.
 * Add or rename here; both the form and the validator read from this list.
 */
const INSTITUTES = [
    'Demo Institute of Engineering & Technology',
    'Sunrise Institute of Technology',
    'Horizon College of Engineering',
    'Pinnacle Institute of Technology',
    'Westfield Engineering College',
    'Northgate University of Technology',
    'Riverside Institute of Engineering',
    'Evergreen Institute of Science & Technology',
];

/** Upload limits (bytes). Kept in sync with php.ini in the Dockerfile. */
const PHOTO_MAX_BYTES     = 1 * 1024 * 1024;   // 1 MB
const SIGNATURE_MAX_BYTES = 512 * 1024;        // 500 KB
const MARKSCARD_MAX_BYTES = 2 * 1024 * 1024;   // 2 MB

/** Pixel limits for the applicant photo. */
const PHOTO_MIN_WIDTH  = 200;
const PHOTO_MIN_HEIGHT = 250;
const PHOTO_MAX_WIDTH  = 2000;
const PHOTO_MAX_HEIGHT = 2500;

/** Whitelists used by both the form and the server-side validator. */
const BRANCHES = [
    'Computer Science & Engineering',
    'Information Science & Engineering',
    'AI & Machine Learning',
    'Electronics & Communication',
    'Mechanical',
    'Civil',
];

const QUOTAS = [
    'Government (KCET)',
    'Management',
    'COMEDK',
];

const GENDERS = ['Male', 'Female', 'Other', 'Prefer not to say'];

const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

const CATEGORIES = ['GM', 'SC', 'ST', 'Cat-1', '2A', '2B', '3A', '3B', 'Other'];

const STATES = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
    'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka',
    'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram',
    'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu',
    'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
    'Andaman & Nicobar Islands', 'Chandigarh', 'Dadra & Nagar Haveli and Daman & Diu',
    'Delhi', 'Jammu & Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry',
];

const INCOME_BANDS = [
    'Below Rs. 2.5 Lakh',
    'Rs. 2.5 - 5 Lakh',
    'Rs. 5 - 8 Lakh',
    'Rs. 8 - 12 Lakh',
    'Above Rs. 12 Lakh',
];

const BOARDS_X   = ['CBSE', 'ICSE', 'Karnataka SSLC', 'Other'];
const BOARDS_XII = ['CBSE', 'ICSE', 'Karnataka PUC', 'Other'];

const EXTRA_CURRICULARS = [
    'Sports', 'Music', 'Dance', 'Coding club', 'NCC/NSS', 'Arts', 'Other',
];

const HEARD_FROM = [
    'Website', 'Friend/Family', 'Social media', 'Newspaper', 'School/PUC', 'Other',
];

date_default_timezone_set(APP_TIMEZONE);

/** Session + security headers. Called once from every entry file. */
function boot_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => (($_SERVER['HTTPS'] ?? '') === 'on')
                          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
        ]);
        session_start();
    }

    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: SAMEORIGIN');
}
