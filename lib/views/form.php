<?php
declare(strict_types=1);
/**
 * 7-step form view. Receives from the caller:
 *   $old      array  — sticky values after a failed POST (usually $_POST)
 *   $errors   array  — field errors to show
 *
 * Does not start any session. The caller (api/index.php / api/submit.php)
 * is responsible for sending headers and setting status codes.
 */

$csrf    = csrf_issue();
$captcha = captcha_issue();

$thisYear    = (int) date('Y');
$xYears      = range($thisYear, $thisYear - 7);
$xiiYears    = range($thisYear, $thisYear - 5);
$examYears   = [$thisYear, $thisYear - 1];
$gradYears   = range($thisYear, $thisYear - 8);

$degrees  = catalogue_degrees();
$colleges = catalogue_colleges();
$cities   = array_values(array_unique(array_map(fn($c) => $c['city'], $colleges)));
sort($cities);
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(PORTAL_NAME) ?> &mdash; Online college application</title>
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/style.css">
</head>
<body class="form-body">

<div class="demo-banner" role="note">
    Academic assignment demo &middot; sample colleges &middot; nothing is stored or sent &middot; please don't enter real ID numbers.
</div>

<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="/">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10L12 4 2 10l10 6 10-6z"></path>
                    <path d="M6 12v5c3 2 9 2 12 0v-5"></path>
                </svg>
            </span>
            <span>
                <span class="brand-name"><?= e(PORTAL_NAME) ?></span>
                <span class="brand-sub"><?= e(PORTAL_TAGLINE) ?></span>
            </span>
        </a>
        <nav class="header-nav" aria-label="Portal">
            <button type="button" class="nav-pill" id="theme-toggle" aria-label="Toggle dark mode">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <span>Theme</span>
            </button>
            <a href="#help" class="nav-pill">Help</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="eyebrow">Admissions <?= e(ACADEMIC_YEAR) ?> &middot; Open now</span>
            <h1>One portal. Many degrees. The colleges of your choice.</h1>
            <p class="hero-sub">
                Pick a degree, pick your branch, then shortlist up to 3 colleges that
                offer it. The form takes about 5 minutes and your choices save as you go.
            </p>
            <ul class="hero-badges">
                <li><span class="dotg"></span> Secure &amp; private</li>
                <li><span class="dotg"></span> Mobile friendly</li>
                <li><span class="dotg"></span> Print-ready receipt</li>
            </ul>
        </div>
        <div class="hero-card" aria-hidden="true">
            <div class="hero-card-title">How it works</div>
            <ol class="hero-steps">
                <li><strong>1.</strong> Choose your degree &amp; branch</li>
                <li><strong>2.</strong> Shortlist up to 3 colleges</li>
                <li><strong>3.</strong> Fill personal &amp; academic details</li>
                <li><strong>4.</strong> Upload a photo and submit</li>
            </ol>
            <div class="hero-card-foot">Tip: keep your Class X &amp; XII marks ready.</div>
        </div>
    </div>
</section>

<main class="container app-main">

    <?php if (!empty($errors)): ?>
        <div class="banner banner-error" role="alert">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <strong>We couldn't submit yet &mdash; <?= count($errors) ?> <?= count($errors) === 1 ? 'thing needs' : 'things need' ?> your attention.</strong>
                <ul class="err-list">
                    <?php foreach ($errors as $field => $msg): ?>
                        <li><a href="#err-<?= e($field) ?>" data-field="<?= e($field) ?>"><?= e($msg) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <div class="app-layout">
        <aside class="steps-rail" aria-label="Application progress">
            <div class="rail-header">
                <span class="rail-eyebrow">Your application</span>
                <strong>7 quick steps</strong>
            </div>
            <ol class="steps-list">
                <?php
                $steps = [
                    1 => ['Degree &amp; colleges', 'bookmark'],
                    2 => ['Personal',               'user'],
                    3 => ['Contact',                'mail'],
                    4 => ['Parent / Guardian',      'users'],
                    5 => ['Academics',              'book'],
                    6 => ['Documents',              'upload'],
                    7 => ['Review &amp; submit',   'check'],
                ];
                foreach ($steps as $n => [$label, $icon]): ?>
                    <li class="step-item <?= $n === 1 ? 'is-active' : '' ?>" data-step="<?= $n ?>">
                        <span class="step-no"><?= $n ?></span>
                        <span class="step-label"><?= $label ?></span>
                        <span class="step-check" aria-hidden="true"></span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <div class="rail-footer" id="help">
                <strong>Need help?</strong>
                <p>Email <a href="mailto:admissions@example.edu">admissions@example.edu</a> or call 1800&#8209;000&#8209;000.</p>
            </div>
        </aside>

        <section class="form-card" aria-labelledby="form-title">
            <div class="form-head">
                <span class="step-eyebrow" id="step-eyebrow">Step 1 of 7</span>
                <h1 id="form-title" class="form-title">Let's get you started</h1>
            </div>

            <div class="progress-wrap" aria-hidden="true">
                <progress id="form-progress" max="7" value="1"></progress>
            </div>

            <form id="app-form" action="/submit" method="post" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="captcha_a" value="<?= e((string) $captcha['a']) ?>">
                <input type="hidden" name="captcha_b" value="<?= e((string) $captcha['b']) ?>">
                <input type="hidden" name="captcha_token" value="<?= e($captcha['token']) ?>">
                <!-- Honeypot: real users don't fill this. -->
                <div class="honeypot" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <!-- ====================== STEP 1 ====================== -->
                <fieldset class="step is-active" data-step="1">
                    <legend class="sr-only">Degree, branch and college</legend>

                    <div class="field">
                        <label for="year">Academic year</label>
                        <input type="text" id="year" value="<?= e(ACADEMIC_YEAR) ?>" readonly>
                    </div>

                    <div class="field">
                        <label>Which degree are you applying for? <span class="req">*</span></label>
                        <div class="radio-cards" id="degree-cards">
                            <?php foreach ($degrees as $key => $d): ?>
                                <label class="radio-card">
                                    <input type="radio" name="degree" value="<?= e($key) ?>" <?= old($old, 'degree') === $key ? 'checked' : '' ?> required>
                                    <span class="radio-card-inner">
                                        <span class="radio-card-title"><?= e($d['name']) ?></span>
                                        <span class="radio-card-sub"><?= e($d['full']) ?> &middot; <?= e($d['level']) ?></span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="err" id="err-degree" data-for="degree"><?= err($errors, 'degree') ?></p>
                    </div>

                    <div id="branch-wrap" hidden>
                        <div class="grid three">
                            <div class="field">
                                <label for="branch1">Primary branch <span class="req">*</span></label>
                                <select id="branch1" name="branch1" class="branch-select" required>
                                    <option value="">&mdash; Pick a degree first &mdash;</option>
                                </select>
                                <p class="err" id="err-branch1" data-for="branch1"><?= err($errors, 'branch1') ?></p>
                            </div>
                            <div class="field">
                                <label for="branch2">2nd choice</label>
                                <select id="branch2" name="branch2" class="branch-select">
                                    <option value="">&mdash; Optional &mdash;</option>
                                </select>
                                <p class="err" id="err-branch2" data-for="branch2"><?= err($errors, 'branch2') ?></p>
                            </div>
                            <div class="field">
                                <label for="branch3">3rd choice</label>
                                <select id="branch3" name="branch3" class="branch-select">
                                    <option value="">&mdash; Optional &mdash;</option>
                                </select>
                                <p class="err" id="err-branch3" data-for="branch3"><?= err($errors, 'branch3') ?></p>
                            </div>
                        </div>

                        <div class="field">
                            <div class="picker-head">
                                <label>Choose your colleges (up to 3) <span class="req">*</span></label>
                                <span class="picker-count"><span id="match-count">0</span> colleges match</span>
                            </div>

                            <div class="picker-toolbar">
                                <div class="search-wrap">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                    <input type="search" id="college-search" placeholder="Search by name or city">
                                </div>
                                <div class="chip-row" id="city-chips" role="toolbar" aria-label="Filter by city">
                                    <button type="button" class="chip is-on" data-city="">All cities</button>
                                    <?php foreach ($cities as $city): ?>
                                        <button type="button" class="chip" data-city="<?= e($city) ?>"><?= e($city) ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div id="college-list" class="college-grid"></div>
                            <div id="college-empty" class="empty-state" hidden>
                                No colleges offer this combination yet. Try another branch.
                            </div>

                            <div class="choices-tray" id="choices-tray">
                                <strong>Your choices:</strong>
                                <ol id="choices-list" class="choices-list"><li class="choices-empty">No colleges picked yet.</li></ol>
                            </div>

                            <!-- The actual values submitted to the server. -->
                            <div id="college-hidden-inputs">
                                <?php foreach (old_array($old, 'college_ids') as $cid): ?>
                                    <input type="hidden" name="college_ids[]" value="<?= e((string) $cid) ?>">
                                <?php endforeach; ?>
                            </div>
                            <p class="err" id="err-college_ids" data-for="college_ids"><?= err($errors, 'college_ids') ?></p>
                        </div>

                        <div class="field">
                            <label>Admission quota <span class="req">*</span></label>
                            <div class="radio-cards" id="quota-cards"><!-- filled by JS --></div>
                            <p class="err" id="err-quota" data-for="quota"><?= err($errors, 'quota') ?></p>
                        </div>
                    </div>

                    <div class="step-nav">
                        <span></span>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 2 ====================== -->
                <fieldset class="step" data-step="2">
                    <legend class="sr-only">Personal details</legend>
                    <div class="grid two">
                        <div class="field">
                            <label for="full_name">Full name <small>(as on 10th marks card)</small> <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" maxlength="60" required autocomplete="name"
                                   value="<?= e(old($old, 'full_name')) ?>">
                            <p class="hint">Enter your name exactly as it appears on your 10th marks card.</p>
                            <p class="err" id="err-full_name" data-for="full_name"><?= err($errors, 'full_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="dob">Date of birth <span class="req">*</span></label>
                            <input type="date" id="dob" name="dob" required autocomplete="bday" value="<?= e(old($old, 'dob')) ?>">
                            <output id="age_out" class="hint"></output>
                            <p class="err" id="err-dob" data-for="dob"><?= err($errors, 'dob') ?></p>
                        </div>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label>Gender <span class="req">*</span></label>
                            <div class="chips" id="gender-chips">
                                <?php foreach (GENDERS as $g): ?>
                                    <label class="chip-label">
                                        <input type="radio" name="gender" value="<?= e($g) ?>" <?= old($old, 'gender') === $g ? 'checked' : '' ?> required>
                                        <span><?= e($g) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p class="err" id="err-gender" data-for="gender"><?= err($errors, 'gender') ?></p>
                        </div>
                        <div class="field">
                            <label for="blood_group">Blood group</label>
                            <select id="blood_group" name="blood_group">
                                <option value="">&mdash; Optional &mdash;</option>
                                <?php foreach (BLOOD_GROUPS as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old($old, 'blood_group') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid three">
                        <div class="field">
                            <label for="nationality">Nationality <span class="req">*</span></label>
                            <select id="nationality" name="nationality" required>
                                <?php foreach (['Indian','Other'] as $n): $cur = old($old, 'nationality', 'Indian'); ?>
                                    <option value="<?= e($n) ?>" <?= $cur === $n ? 'selected' : '' ?>><?= e($n) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-nationality" data-for="nationality"><?= err($errors, 'nationality') ?></p>
                        </div>
                        <div class="field">
                            <label for="category">Category <span class="req">*</span></label>
                            <select id="category" name="category" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (CATEGORIES as $cat): ?>
                                    <option value="<?= e($cat) ?>" <?= old($old, 'category') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-category" data-for="category"><?= err($errors, 'category') ?></p>
                        </div>
                        <div class="field">
                            <label for="mother_tongue">Mother tongue</label>
                            <input type="text" id="mother_tongue" name="mother_tongue" maxlength="40" value="<?= e(old($old, 'mother_tongue')) ?>">
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 3 ====================== -->
                <fieldset class="step" data-step="3">
                    <legend class="sr-only">Contact details</legend>
                    <div class="grid two">
                        <div class="field">
                            <label for="email">E-mail <span class="req">*</span></label>
                            <input type="email" id="email" name="email" maxlength="120" required autocomplete="email" value="<?= e(old($old, 'email')) ?>">
                            <p class="err" id="err-email" data-for="email"><?= err($errors, 'email') ?></p>
                        </div>
                        <div class="field">
                            <label for="mobile">Mobile number <span class="req">*</span></label>
                            <input type="tel" id="mobile" name="mobile" inputmode="numeric" maxlength="10" required autocomplete="tel-national" placeholder="10 digits, starts with 6-9" value="<?= e(old($old, 'mobile')) ?>">
                            <p class="err" id="err-mobile" data-for="mobile"><?= err($errors, 'mobile') ?></p>
                        </div>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="alt_mobile">Alternate mobile</label>
                            <input type="tel" id="alt_mobile" name="alt_mobile" inputmode="numeric" maxlength="10" value="<?= e(old($old, 'alt_mobile')) ?>">
                            <p class="err" id="err-alt_mobile" data-for="alt_mobile"><?= err($errors, 'alt_mobile') ?></p>
                        </div>
                        <div class="field">
                            <label for="pin">PIN code <span class="req">*</span></label>
                            <input type="text" id="pin" name="pin" inputmode="numeric" maxlength="6" required autocomplete="postal-code" value="<?= e(old($old, 'pin')) ?>">
                            <p class="err" id="err-pin" data-for="pin"><?= err($errors, 'pin') ?></p>
                        </div>
                    </div>
                    <div class="field">
                        <label for="permanent_addr">Permanent address <span class="req">*</span></label>
                        <textarea id="permanent_addr" name="permanent_addr" rows="3" maxlength="200" required autocomplete="street-address"><?= e(old($old, 'permanent_addr')) ?></textarea>
                        <p class="err" id="err-permanent_addr" data-for="permanent_addr"><?= err($errors, 'permanent_addr') ?></p>
                    </div>
                    <label class="checkbox">
                        <input type="checkbox" id="same_as_permanent" name="same_as_permanent" value="1" <?= old($old, 'same_as_permanent') === '1' ? 'checked' : '' ?>>
                        <span>Current address is the same as permanent address</span>
                    </label>
                    <div class="field">
                        <label for="current_addr">Current address <span class="req">*</span></label>
                        <textarea id="current_addr" name="current_addr" rows="3" maxlength="200" required><?= e(old($old, 'current_addr')) ?></textarea>
                        <p class="err" id="err-current_addr" data-for="current_addr"><?= err($errors, 'current_addr') ?></p>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="city">City <span class="req">*</span></label>
                            <input type="text" id="city" name="city" maxlength="40" required autocomplete="address-level2" value="<?= e(old($old, 'city')) ?>">
                            <p class="err" id="err-city" data-for="city"><?= err($errors, 'city') ?></p>
                        </div>
                        <div class="field">
                            <label for="state">State <span class="req">*</span></label>
                            <select id="state" name="state" required autocomplete="address-level1">
                                <option value="">&mdash; Select &mdash;</option>
                                <?php $cur = old($old, 'state', 'Karnataka'); foreach (STATES as $s): ?>
                                    <option value="<?= e($s) ?>" <?= $cur === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-state" data-for="state"><?= err($errors, 'state') ?></p>
                        </div>
                    </div>
                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 4 ====================== -->
                <fieldset class="step" data-step="4">
                    <legend class="sr-only">Parent / guardian</legend>
                    <div class="grid two">
                        <div class="field">
                            <label for="father_name">Father's name <span class="req">*</span></label>
                            <input type="text" id="father_name" name="father_name" maxlength="60" required value="<?= e(old($old, 'father_name')) ?>">
                            <p class="err" id="err-father_name" data-for="father_name"><?= err($errors, 'father_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="father_occupation">Father's occupation <span class="req">*</span></label>
                            <input type="text" id="father_occupation" name="father_occupation" maxlength="40" required value="<?= e(old($old, 'father_occupation')) ?>">
                            <p class="err" id="err-father_occupation" data-for="father_occupation"><?= err($errors, 'father_occupation') ?></p>
                        </div>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="mother_name">Mother's name <span class="req">*</span></label>
                            <input type="text" id="mother_name" name="mother_name" maxlength="60" required value="<?= e(old($old, 'mother_name')) ?>">
                            <p class="err" id="err-mother_name" data-for="mother_name"><?= err($errors, 'mother_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="mother_occupation">Mother's occupation</label>
                            <input type="text" id="mother_occupation" name="mother_occupation" maxlength="40" value="<?= e(old($old, 'mother_occupation')) ?>">
                        </div>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="guardian_mobile">Guardian's mobile <span class="req">*</span></label>
                            <input type="tel" id="guardian_mobile" name="guardian_mobile" inputmode="numeric" maxlength="10" required value="<?= e(old($old, 'guardian_mobile')) ?>">
                            <p class="err" id="err-guardian_mobile" data-for="guardian_mobile"><?= err($errors, 'guardian_mobile') ?></p>
                        </div>
                        <div class="field">
                            <label for="income">Annual family income <span class="req">*</span></label>
                            <select id="income" name="income" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (INCOME_BANDS as $i): ?>
                                    <option value="<?= e($i) ?>" <?= old($old, 'income') === $i ? 'selected' : '' ?>><?= e($i) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-income" data-for="income"><?= err($errors, 'income') ?></p>
                        </div>
                    </div>
                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 5 ====================== -->
                <fieldset class="step" data-step="5">
                    <legend class="sr-only">Academic details</legend>

                    <h3 class="sub-h">Class X</h3>
                    <div class="grid two">
                        <div class="field">
                            <label for="x_board">Board <span class="req">*</span></label>
                            <select id="x_board" name="x_board" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BOARDS_X as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old($old, 'x_board') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-x_board" data-for="x_board"><?= err($errors, 'x_board') ?></p>
                        </div>
                        <div class="field">
                            <label for="x_school">School name <span class="req">*</span></label>
                            <input type="text" id="x_school" name="x_school" maxlength="80" required value="<?= e(old($old, 'x_school')) ?>">
                            <p class="err" id="err-x_school" data-for="x_school"><?= err($errors, 'x_school') ?></p>
                        </div>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="x_year">Year of passing <span class="req">*</span></label>
                            <select id="x_year" name="x_year" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach ($xYears as $y): ?>
                                    <option value="<?= e((string) $y) ?>" <?= old($old, 'x_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-x_year" data-for="x_year"><?= err($errors, 'x_year') ?></p>
                        </div>
                        <div class="field">
                            <label for="x_percent">Percentage <span class="req">*</span></label>
                            <input type="number" id="x_percent" name="x_percent" min="35" max="100" step="0.01" required value="<?= e(old($old, 'x_percent')) ?>">
                            <p class="err" id="err-x_percent" data-for="x_percent"><?= err($errors, 'x_percent') ?></p>
                        </div>
                    </div>

                    <h3 class="sub-h">Class XII / PUC</h3>
                    <div class="grid two">
                        <div class="field">
                            <label for="xii_board">Board <span class="req">*</span></label>
                            <select id="xii_board" name="xii_board" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BOARDS_XII as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old($old, 'xii_board') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" id="err-xii_board" data-for="xii_board"><?= err($errors, 'xii_board') ?></p>
                        </div>
                        <div class="field">
                            <label for="xii_college">College name <span class="req">*</span></label>
                            <input type="text" id="xii_college" name="xii_college" maxlength="80" required value="<?= e(old($old, 'xii_college')) ?>">
                            <p class="err" id="err-xii_college" data-for="xii_college"><?= err($errors, 'xii_college') ?></p>
                        </div>
                    </div>
                    <div class="field">
                        <label for="xii_year">Year of passing <span class="req">*</span></label>
                        <select id="xii_year" name="xii_year" required>
                            <option value="">&mdash; Select &mdash;</option>
                            <?php foreach ($xiiYears as $y): ?>
                                <option value="<?= e((string) $y) ?>" <?= old($old, 'xii_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="err" id="err-xii_year" data-for="xii_year"><?= err($errors, 'xii_year') ?></p>
                    </div>

                    <!-- PCM block (B.E., M.Tech): shown by JS when degree requires it -->
                    <div id="pcm-block" hidden>
                        <table class="marks-table" id="pcm-table">
                            <caption>Physics, Chemistry, Mathematics</caption>
                            <thead>
                                <tr><th>Subject</th><th>Marks obtained</th><th>Maximum</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">Physics</th>
                                    <td><input type="number" name="phy_obt" min="0" max="200" step="0.01" value="<?= e(old($old, 'phy_obt')) ?>"></td>
                                    <td><input type="number" name="phy_max" min="1" max="200" step="1" value="<?= e(old($old, 'phy_max', '100')) ?>"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Chemistry</th>
                                    <td><input type="number" name="chem_obt" min="0" max="200" step="0.01" value="<?= e(old($old, 'chem_obt')) ?>"></td>
                                    <td><input type="number" name="chem_max" min="1" max="200" step="1" value="<?= e(old($old, 'chem_max', '100')) ?>"></td>
                                </tr>
                                <tr>
                                    <th scope="row">Mathematics</th>
                                    <td><input type="number" name="math_obt" min="0" max="200" step="0.01" value="<?= e(old($old, 'math_obt')) ?>"></td>
                                    <td><input type="number" name="math_max" min="1" max="200" step="1" value="<?= e(old($old, 'math_max', '100')) ?>"></td>
                                </tr>
                                <tr class="total-row">
                                    <th scope="row">PCM total / %</th>
                                    <td colspan="2">
                                        <output id="pcm_total_out">0 / 0</output>
                                        &nbsp;<strong id="pcm_pct_out">(0.00%)</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <p id="pcm_warning" class="warn" hidden></p>
                        <p class="err" id="err-phy_obt" data-for="phy_obt"><?= err($errors, 'phy_obt') ?></p>
                        <p class="err" id="err-chem_obt" data-for="chem_obt"><?= err($errors, 'chem_obt') ?></p>
                        <p class="err" id="err-math_obt" data-for="math_obt"><?= err($errors, 'math_obt') ?></p>
                    </div>

                    <!-- Stream block (B.Sc., B.Com., BBA, BCA, MBA, MCA) -->
                    <div id="stream-block" hidden>
                        <div class="grid two">
                            <div class="field">
                                <label for="xii_stream">Stream <span class="req">*</span></label>
                                <select id="xii_stream" name="xii_stream">
                                    <option value="">&mdash; Select &mdash;</option>
                                    <?php foreach (STREAMS as $s): ?>
                                        <option value="<?= e($s) ?>" <?= old($old, 'xii_stream') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="err" id="err-xii_stream" data-for="xii_stream"><?= err($errors, 'xii_stream') ?></p>
                            </div>
                            <div class="field">
                                <label for="xii_percent">Total percentage <span class="req">*</span></label>
                                <input type="number" id="xii_percent" name="xii_percent" min="35" max="100" step="0.01" value="<?= e(old($old, 'xii_percent')) ?>">
                                <p class="err" id="err-xii_percent" data-for="xii_percent"><?= err($errors, 'xii_percent') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Graduation block (PG only) -->
                    <div id="grad-block" hidden>
                        <h3 class="sub-h">Graduation</h3>
                        <div class="grid two">
                            <div class="field">
                                <label for="grad_degree">Degree <span class="req">*</span></label>
                                <input type="text" id="grad_degree" name="grad_degree" maxlength="60" value="<?= e(old($old, 'grad_degree')) ?>">
                                <p class="err" id="err-grad_degree" data-for="grad_degree"><?= err($errors, 'grad_degree') ?></p>
                            </div>
                            <div class="field">
                                <label for="grad_university">University <span class="req">*</span></label>
                                <input type="text" id="grad_university" name="grad_university" maxlength="80" value="<?= e(old($old, 'grad_university')) ?>">
                                <p class="err" id="err-grad_university" data-for="grad_university"><?= err($errors, 'grad_university') ?></p>
                            </div>
                        </div>
                        <div class="grid two">
                            <div class="field">
                                <label for="grad_college">College <span class="req">*</span></label>
                                <input type="text" id="grad_college" name="grad_college" maxlength="80" value="<?= e(old($old, 'grad_college')) ?>">
                                <p class="err" id="err-grad_college" data-for="grad_college"><?= err($errors, 'grad_college') ?></p>
                            </div>
                            <div class="field">
                                <label for="grad_year">Year of passing <span class="req">*</span></label>
                                <select id="grad_year" name="grad_year">
                                    <option value="">&mdash; Select &mdash;</option>
                                    <?php foreach ($gradYears as $y): ?>
                                        <option value="<?= e((string) $y) ?>" <?= old($old, 'grad_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="err" id="err-grad_year" data-for="grad_year"><?= err($errors, 'grad_year') ?></p>
                            </div>
                        </div>
                        <div class="grid two">
                            <div class="field">
                                <label for="grad_percent">Percentage / CGPA % <span class="req">*</span></label>
                                <input type="number" id="grad_percent" name="grad_percent" min="35" max="100" step="0.01" value="<?= e(old($old, 'grad_percent')) ?>">
                                <p class="err" id="err-grad_percent" data-for="grad_percent"><?= err($errors, 'grad_percent') ?></p>
                            </div>
                            <div class="field" id="grad-branch-field" hidden>
                                <label for="grad_branch">Branch studied <span class="req">*</span></label>
                                <input type="text" id="grad_branch" name="grad_branch" maxlength="60" value="<?= e(old($old, 'grad_branch')) ?>">
                                <p class="err" id="err-grad_branch" data-for="grad_branch"><?= err($errors, 'grad_branch') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Entrance exam -->
                    <div id="exam-block" hidden>
                        <h3 class="sub-h">Entrance exam</h3>
                        <div class="grid two">
                            <div class="field">
                                <label for="exam_name">Exam <span class="req">*</span></label>
                                <select id="exam_name" name="exam_name">
                                    <option value="">&mdash; Select &mdash;</option>
                                </select>
                                <p class="err" id="err-exam_name" data-for="exam_name"><?= err($errors, 'exam_name') ?></p>
                            </div>
                        </div>
                        <div id="exam-details" hidden>
                            <div class="grid three">
                                <div class="field">
                                    <label for="exam_roll">Registration / roll number <span class="req">*</span></label>
                                    <input type="text" id="exam_roll" name="exam_roll" maxlength="15" value="<?= e(old($old, 'exam_roll')) ?>">
                                    <p class="err" id="err-exam_roll" data-for="exam_roll"><?= err($errors, 'exam_roll') ?></p>
                                </div>
                                <div class="field">
                                    <label for="exam_year">Year <span class="req">*</span></label>
                                    <select id="exam_year" name="exam_year">
                                        <option value="">&mdash; Select &mdash;</option>
                                        <?php foreach ($examYears as $y): ?>
                                            <option value="<?= e((string) $y) ?>" <?= old($old, 'exam_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p class="err" id="err-exam_year" data-for="exam_year"><?= err($errors, 'exam_year') ?></p>
                                </div>
                                <div class="field">
                                    <label for="exam_score">Rank / score <span class="req">*</span></label>
                                    <input type="number" id="exam_score" name="exam_score" min="1" step="1" value="<?= e(old($old, 'exam_score')) ?>">
                                    <p class="err" id="err-exam_score" data-for="exam_score"><?= err($errors, 'exam_score') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 6 ====================== -->
                <fieldset class="step" data-step="6">
                    <legend class="sr-only">Documents and additional information</legend>

                    <div class="grid two">
                        <div class="field">
                            <label for="photo">Passport photo <span class="req">*</span></label>
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png" required>
                            <p class="hint">JPG or PNG, up to 1 MB. A plain background works best.</p>
                            <img id="photo_preview" class="preview" alt="" hidden>
                            <p class="err" id="err-photo" data-for="photo"><?= err($errors, 'photo') ?></p>
                        </div>
                        <div class="field">
                            <label for="signature">Signature</label>
                            <input type="file" id="signature" name="signature" accept="image/jpeg,image/png">
                            <p class="hint">JPG or PNG, up to 500 KB.</p>
                            <p class="err" id="err-signature" data-for="signature"><?= err($errors, 'signature') ?></p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="markscard">Class XII marks card</label>
                        <input type="file" id="markscard" name="markscard" accept="application/pdf,image/jpeg,image/png">
                        <p class="hint">PDF, JPG or PNG, up to 1.5 MB. Only the file name and size will be shown.</p>
                        <p class="err" id="err-markscard" data-for="markscard"><?= err($errors, 'markscard') ?></p>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label>Hostel required <span class="req">*</span></label>
                            <div class="chips">
                                <label class="chip-label"><input type="radio" name="hostel" value="Yes" <?= old($old, 'hostel') === 'Yes' ? 'checked' : '' ?> required><span>Yes</span></label>
                                <label class="chip-label"><input type="radio" name="hostel" value="No"  <?= old($old, 'hostel') === 'No'  ? 'checked' : '' ?>><span>No</span></label>
                            </div>
                            <p class="err" id="err-hostel" data-for="hostel"><?= err($errors, 'hostel') ?></p>
                        </div>
                        <div class="field">
                            <label>Transport required <span class="req">*</span></label>
                            <div class="chips">
                                <label class="chip-label"><input type="radio" name="transport" value="Yes" <?= old($old, 'transport') === 'Yes' ? 'checked' : '' ?> required><span>Yes</span></label>
                                <label class="chip-label"><input type="radio" name="transport" value="No"  <?= old($old, 'transport') === 'No'  ? 'checked' : '' ?>><span>No</span></label>
                            </div>
                            <p class="err" id="err-transport" data-for="transport"><?= err($errors, 'transport') ?></p>
                        </div>
                    </div>

                    <div class="field">
                        <label>Extra-curriculars</label>
                        <div class="chips">
                            <?php $oldEc = old_array($old, 'extra_curriculars'); foreach (EXTRA_CURRICULARS as $ec): ?>
                                <label class="chip-label">
                                    <input type="checkbox" name="extra_curriculars[]" value="<?= e($ec) ?>" <?= in_array($ec, $oldEc, true) ? 'checked' : '' ?>>
                                    <span><?= e($ec) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="sop">Statement of purpose <span class="req">*</span></label>
                        <textarea id="sop" name="sop" rows="4" minlength="50" maxlength="300" required><?= e(old($old, 'sop')) ?></textarea>
                        <p class="hint"><span id="sop_count">0</span>/300 characters (minimum 50)</p>
                        <p class="err" id="err-sop" data-for="sop"><?= err($errors, 'sop') ?></p>
                    </div>

                    <div class="field">
                        <label for="heard_from">How did you hear about us?</label>
                        <select id="heard_from" name="heard_from">
                            <option value="">&mdash; Optional &mdash;</option>
                            <?php foreach (HEARD_FROM as $h): ?>
                                <option value="<?= e($h) ?>" <?= old($old, 'heard_from') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="button" class="btn btn-primary next-btn">Continue &rarr;</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 7 ====================== -->
                <fieldset class="step" data-step="7">
                    <legend class="sr-only">Review and submit</legend>

                    <div id="review-panel" class="review-panel" aria-live="polite">
                        <p class="hint">Review your entries. Use an <em>Edit</em> link to go back to a section.</p>
                    </div>

                    <div class="declaration">
                        <label class="checkbox">
                            <input type="checkbox" id="declaration" name="declaration" value="1" required>
                            <span>I declare that the information given above is true and complete to the best of my knowledge.</span>
                        </label>
                        <p class="err" id="err-declaration" data-for="declaration"><?= err($errors, 'declaration') ?></p>
                    </div>

                    <div class="field captcha-field">
                        <label for="captcha">Human check: what is <strong><?= e((string) $captcha['a']) ?> + <?= e((string) $captcha['b']) ?></strong>? <span class="req">*</span></label>
                        <input type="text" id="captcha" name="captcha" inputmode="numeric" maxlength="3" required>
                        <p class="err" id="err-captcha" data-for="captcha"><?= err($errors, 'captcha') ?></p>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">&larr; Back</button>
                        <button type="submit" id="submit-btn" class="btn btn-primary" disabled>Submit application</button>
                    </div>
                    <p class="hint" id="submit-hint">Tick the declaration to enable Submit.</p>
                </fieldset>

            </form>
        </section>
    </div>

    <footer class="site-footer">
        &copy; <?= e(date('Y')) ?> <?= e(PORTAL_NAME) ?>. Built for Web Technology Assignment 2.
    </footer>
</main>

<div id="toast" class="toast" role="status" aria-live="polite" hidden></div>

<script id="catalogue" type="application/json"><?= catalogue_as_json() ?></script>
<script>window.APP_OLD = <?= json_encode([
    'degree'  => old($old, 'degree'),
    'branch1' => old($old, 'branch1'),
    'branch2' => old($old, 'branch2'),
    'branch3' => old($old, 'branch3'),
    'quota'   => old($old, 'quota'),
    'college_ids' => old_array($old, 'college_ids'),
    'exam_name'   => old($old, 'exam_name'),
], JSON_UNESCAPED_UNICODE) ?>;</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="/js/app.js"></script>

</body>
</html>
