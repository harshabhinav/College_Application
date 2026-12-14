<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';

boot_session();

[$captchaA, $captchaB] = captcha_values();
$csrf   = csrf_token();
$errors = all_errors();

$thisYear    = (int) date('Y');
$xYears      = range($thisYear, $thisYear - 7);
$xiiYears    = range($thisYear, $thisYear - 5);
$examYears   = [$thisYear, $thisYear - 1];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(COLLEGE_NAME) ?> &mdash; Online Application</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="demo-banner" role="note">
    Academic assignment demo &mdash; data is not stored or sent anywhere. Do not enter real ID numbers.
</div>

<header class="site-header">
    <div class="container header-row">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 10L12 4 2 10l10 6 10-6z"></path>
                    <path d="M6 12v5c3 2 9 2 12 0v-5"></path>
                </svg>
            </div>
            <div>
                <div class="brand-name"><?= e(COLLEGE_NAME) ?></div>
                <div class="brand-sub">Online admissions &middot; Academic year <?= e(ACADEMIC_YEAR) ?></div>
            </div>
        </div>
        <nav class="header-nav" aria-label="Helpful links">
            <a href="#form-title" class="nav-pill">Apply</a>
            <a href="#help" class="nav-pill">Help</a>
        </nav>
    </div>
</header>

<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="eyebrow">Admissions <?= e(ACADEMIC_YEAR) ?> &middot; Open now</span>
            <h1 id="hero-title">Begin your engineering journey.</h1>
            <p class="hero-sub">
                A single online form for B.E. admissions across our partner institutes.
                Takes about 5 minutes. Save progress as you go.
            </p>
            <ul class="hero-badges">
                <li><span class="dotg"></span> Secure &amp; private</li>
                <li><span class="dotg"></span> Mobile friendly</li>
                <li><span class="dotg"></span> Print-ready acknowledgement</li>
            </ul>
        </div>
        <div class="hero-card" aria-hidden="true">
            <div class="hero-card-row"><span>Programme</span><strong>Bachelor of Engineering</strong></div>
            <div class="hero-card-row"><span>Duration</span><strong>4 years (8 semesters)</strong></div>
            <div class="hero-card-row"><span>Streams</span><strong>CSE &middot; ISE &middot; AIML &middot; ECE &middot; ME &middot; CE</strong></div>
            <div class="hero-card-row"><span>Quotas</span><strong>KCET &middot; COMEDK &middot; Management</strong></div>
            <div class="hero-card-foot">
                Tip: have your Class X &amp; XII marks and a passport-size photo ready.
            </div>
        </div>
    </div>
</section>

<main class="container app-main">

    <?php if ($errors): ?>
        <div class="banner banner-error" role="alert">
            <strong>We could not submit your application.</strong>
            Please correct the <?= count($errors) ?> highlighted <?= count($errors) === 1 ? 'field' : 'fields' ?> and try again.
        </div>
    <?php endif; ?>

    <div class="app-layout">

        <aside class="steps-rail" aria-label="Form progress">
            <div class="rail-header">
                <span class="rail-eyebrow">Your application</span>
                <strong>7 quick steps</strong>
            </div>
            <ol class="steps-list">
                <li class="step-item is-active" data-step="1"><span class="step-no">1</span><span class="step-label">Programme</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="2"><span class="step-no">2</span><span class="step-label">Personal</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="3"><span class="step-no">3</span><span class="step-label">Contact</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="4"><span class="step-no">4</span><span class="step-label">Parent / Guardian</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="5"><span class="step-no">5</span><span class="step-label">Academics</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="6"><span class="step-no">6</span><span class="step-label">Documents</span><span class="step-check" aria-hidden="true"></span></li>
                <li class="step-item"           data-step="7"><span class="step-no">7</span><span class="step-label">Review</span><span class="step-check" aria-hidden="true"></span></li>
            </ol>
            <div class="rail-footer" id="help">
                <strong>Need help?</strong>
                <p>Email <a href="mailto:admissions@example.edu">admissions@example.edu</a> or call 1800&#8209;000&#8209;000.</p>
            </div>
        </aside>

        <section class="form-card" aria-labelledby="form-title">
            <h1 id="form-title" class="form-title">Online Application for Bachelor of Engineering</h1>
            <p class="form-sub">Fill the form step by step. The <em>Next</em> button validates only the current step.</p>

            <div class="progress-wrap" aria-hidden="true">
                <progress id="form-progress" max="7" value="1"></progress>
                <div class="progress-dots">
                    <span class="dot is-active"></span><span class="dot"></span><span class="dot"></span>
                    <span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="dot"></span>
                </div>
            </div>

            <form id="app-form" action="submit.php" method="post" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <!-- Honeypot: real users will not fill this; it's visually hidden. -->
                <div class="honeypot" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <!-- ====================== STEP 1 ====================== -->
                <fieldset class="step is-active" data-step="1">
                    <legend>Programme details</legend>

                    <div class="field">
                        <label for="institute">Institute you are applying to <span class="req">*</span></label>
                        <select id="institute" name="institute" required>
                            <option value="">&mdash; Choose an institute &mdash;</option>
                            <?php foreach (INSTITUTES as $i): ?>
                                <option value="<?= e($i) ?>" <?= old('institute') === $i ? 'selected' : '' ?>><?= e($i) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="hint">All options are fictional demo institutes.</p>
                        <p class="err" data-for="institute"><?= error('institute') ?></p>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label for="year">Academic year</label>
                            <input type="text" id="year" value="<?= e(ACADEMIC_YEAR) ?>" readonly>
                        </div>
                        <div class="field">
                            <label for="programme">Programme applied <span class="req">*</span></label>
                            <select id="programme" name="programme" required>
                                <option value="Bachelor of Engineering" selected>Bachelor of Engineering (B.E.)</option>
                            </select>
                            <p class="err" data-for="programme"><?= error('programme') ?></p>
                        </div>
                    </div>

                    <div class="grid three">
                        <div class="field">
                            <label for="branch1">1st preference branch <span class="req">*</span></label>
                            <select id="branch1" name="branch1" required class="branch-select">
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BRANCHES as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('branch1') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="branch1"><?= error('branch1') ?></p>
                        </div>
                        <div class="field">
                            <label for="branch2">2nd preference branch <span class="req">*</span></label>
                            <select id="branch2" name="branch2" required class="branch-select">
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BRANCHES as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('branch2') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="branch2"><?= error('branch2') ?></p>
                        </div>
                        <div class="field">
                            <label for="branch3">3rd preference branch</label>
                            <select id="branch3" name="branch3" class="branch-select">
                                <option value="">&mdash; Optional &mdash;</option>
                                <?php foreach (BRANCHES as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('branch3') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="branch3"><?= error('branch3') ?></p>
                        </div>
                    </div>

                    <fieldset class="radio-group">
                        <legend>Admission quota <span class="req">*</span></legend>
                        <?php foreach (QUOTAS as $q): ?>
                            <label class="radio">
                                <input type="radio" name="quota" value="<?= e($q) ?>" <?= old('quota') === $q ? 'checked' : '' ?> required>
                                <span><?= e($q) ?></span>
                            </label>
                        <?php endforeach; ?>
                        <p class="err" data-for="quota"><?= error('quota') ?></p>
                    </fieldset>

                    <div class="step-nav">
                        <span></span>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 2 ====================== -->
                <fieldset class="step" data-step="2">
                    <legend>Personal details</legend>

                    <div class="grid two">
                        <div class="field">
                            <label for="full_name">Full name <small>(as in SSLC/10th marks card)</small> <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" maxlength="60" required
                                   value="<?= e(old('full_name')) ?>">
                            <p class="err" data-for="full_name"><?= error('full_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="dob">Date of birth <span class="req">*</span></label>
                            <input type="date" id="dob" name="dob" required value="<?= e(old('dob')) ?>">
                            <output id="age_out" class="hint"></output>
                            <p class="err" data-for="dob"><?= error('dob') ?></p>
                        </div>
                    </div>

                    <div class="grid two">
                        <fieldset class="radio-group">
                            <legend>Gender <span class="req">*</span></legend>
                            <?php foreach (GENDERS as $g): ?>
                                <label class="radio">
                                    <input type="radio" name="gender" value="<?= e($g) ?>" <?= old('gender') === $g ? 'checked' : '' ?> required>
                                    <span><?= e($g) ?></span>
                                </label>
                            <?php endforeach; ?>
                            <p class="err" data-for="gender"><?= error('gender') ?></p>
                        </fieldset>

                        <div class="field">
                            <label for="blood_group">Blood group</label>
                            <select id="blood_group" name="blood_group">
                                <option value="">&mdash; Optional &mdash;</option>
                                <?php foreach (BLOOD_GROUPS as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('blood_group') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="blood_group"><?= error('blood_group') ?></p>
                        </div>
                    </div>

                    <div class="grid three">
                        <div class="field">
                            <label for="nationality">Nationality <span class="req">*</span></label>
                            <select id="nationality" name="nationality" required>
                                <?php
                                $natOpts = ['Indian', 'Other'];
                                $currentNat = old('nationality', 'Indian');
                                foreach ($natOpts as $n): ?>
                                    <option value="<?= e($n) ?>" <?= $currentNat === $n ? 'selected' : '' ?>><?= e($n) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="nationality"><?= error('nationality') ?></p>
                        </div>

                        <div class="field">
                            <label for="category">Category <span class="req">*</span></label>
                            <select id="category" name="category" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (CATEGORIES as $c): ?>
                                    <option value="<?= e($c) ?>" <?= old('category') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="category"><?= error('category') ?></p>
                        </div>

                        <div class="field">
                            <label for="mother_tongue">Mother tongue</label>
                            <input type="text" id="mother_tongue" name="mother_tongue" maxlength="40"
                                   value="<?= e(old('mother_tongue')) ?>">
                            <p class="err" data-for="mother_tongue"><?= error('mother_tongue') ?></p>
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 3 ====================== -->
                <fieldset class="step" data-step="3">
                    <legend>Contact details</legend>

                    <div class="grid two">
                        <div class="field">
                            <label for="email">E-mail <span class="req">*</span></label>
                            <input type="email" id="email" name="email" maxlength="120" required
                                   value="<?= e(old('email')) ?>">
                            <p class="err" data-for="email"><?= error('email') ?></p>
                        </div>
                        <div class="field">
                            <label for="mobile">Mobile number <span class="req">*</span></label>
                            <input type="tel" id="mobile" name="mobile" inputmode="numeric" maxlength="10" required
                                   placeholder="10 digits, starts with 6-9"
                                   value="<?= e(old('mobile')) ?>">
                            <p class="err" data-for="mobile"><?= error('mobile') ?></p>
                        </div>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label for="alt_mobile">Alternate mobile</label>
                            <input type="tel" id="alt_mobile" name="alt_mobile" inputmode="numeric" maxlength="10"
                                   value="<?= e(old('alt_mobile')) ?>">
                            <p class="err" data-for="alt_mobile"><?= error('alt_mobile') ?></p>
                        </div>
                        <div class="field">
                            <label for="pin">PIN code <span class="req">*</span></label>
                            <input type="text" id="pin" name="pin" inputmode="numeric" maxlength="6" required
                                   value="<?= e(old('pin')) ?>">
                            <p class="err" data-for="pin"><?= error('pin') ?></p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="permanent_addr">Permanent address <span class="req">*</span></label>
                        <textarea id="permanent_addr" name="permanent_addr" rows="3" maxlength="200" required><?= e(old('permanent_addr')) ?></textarea>
                        <p class="err" data-for="permanent_addr"><?= error('permanent_addr') ?></p>
                    </div>

                    <label class="checkbox">
                        <input type="checkbox" id="same_as_permanent" name="same_as_permanent" value="1"
                               <?= old('same_as_permanent') === '1' ? 'checked' : '' ?>>
                        <span>Current address is the same as permanent address</span>
                    </label>

                    <div class="field">
                        <label for="current_addr">Current address <span class="req">*</span></label>
                        <textarea id="current_addr" name="current_addr" rows="3" maxlength="200" required><?= e(old('current_addr')) ?></textarea>
                        <p class="err" data-for="current_addr"><?= error('current_addr') ?></p>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label for="city">City <span class="req">*</span></label>
                            <input type="text" id="city" name="city" maxlength="40" required
                                   value="<?= e(old('city')) ?>">
                            <p class="err" data-for="city"><?= error('city') ?></p>
                        </div>
                        <div class="field">
                            <label for="state">State <span class="req">*</span></label>
                            <select id="state" name="state" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php
                                $currentState = old('state', 'Karnataka');
                                foreach (STATES as $s): ?>
                                    <option value="<?= e($s) ?>" <?= $currentState === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="state"><?= error('state') ?></p>
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 4 ====================== -->
                <fieldset class="step" data-step="4">
                    <legend>Parent / guardian details</legend>

                    <div class="grid two">
                        <div class="field">
                            <label for="father_name">Father's name <span class="req">*</span></label>
                            <input type="text" id="father_name" name="father_name" maxlength="60" required
                                   value="<?= e(old('father_name')) ?>">
                            <p class="err" data-for="father_name"><?= error('father_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="father_occupation">Father's occupation <span class="req">*</span></label>
                            <input type="text" id="father_occupation" name="father_occupation" maxlength="40" required
                                   value="<?= e(old('father_occupation')) ?>">
                            <p class="err" data-for="father_occupation"><?= error('father_occupation') ?></p>
                        </div>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label for="mother_name">Mother's name <span class="req">*</span></label>
                            <input type="text" id="mother_name" name="mother_name" maxlength="60" required
                                   value="<?= e(old('mother_name')) ?>">
                            <p class="err" data-for="mother_name"><?= error('mother_name') ?></p>
                        </div>
                        <div class="field">
                            <label for="mother_occupation">Mother's occupation</label>
                            <input type="text" id="mother_occupation" name="mother_occupation" maxlength="40"
                                   value="<?= e(old('mother_occupation')) ?>">
                            <p class="err" data-for="mother_occupation"><?= error('mother_occupation') ?></p>
                        </div>
                    </div>

                    <div class="grid two">
                        <div class="field">
                            <label for="guardian_mobile">Guardian's mobile <span class="req">*</span></label>
                            <input type="tel" id="guardian_mobile" name="guardian_mobile" inputmode="numeric" maxlength="10" required
                                   value="<?= e(old('guardian_mobile')) ?>">
                            <p class="err" data-for="guardian_mobile"><?= error('guardian_mobile') ?></p>
                        </div>
                        <div class="field">
                            <label for="income">Annual family income <span class="req">*</span></label>
                            <select id="income" name="income" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (INCOME_BANDS as $i): ?>
                                    <option value="<?= e($i) ?>" <?= old('income') === $i ? 'selected' : '' ?>><?= e($i) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="income"><?= error('income') ?></p>
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 5 ====================== -->
                <fieldset class="step" data-step="5">
                    <legend>Academic details</legend>

                    <h3 class="sub-h">Class X</h3>
                    <div class="grid two">
                        <div class="field">
                            <label for="x_board">Board <span class="req">*</span></label>
                            <select id="x_board" name="x_board" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BOARDS_X as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('x_board') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="x_board"><?= error('x_board') ?></p>
                        </div>
                        <div class="field">
                            <label for="x_school">School name <span class="req">*</span></label>
                            <input type="text" id="x_school" name="x_school" maxlength="80" required
                                   value="<?= e(old('x_school')) ?>">
                            <p class="err" data-for="x_school"><?= error('x_school') ?></p>
                        </div>
                    </div>
                    <div class="grid two">
                        <div class="field">
                            <label for="x_year">Year of passing <span class="req">*</span></label>
                            <select id="x_year" name="x_year" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach ($xYears as $y): ?>
                                    <option value="<?= e((string) $y) ?>" <?= old('x_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="x_year"><?= error('x_year') ?></p>
                        </div>
                        <div class="field">
                            <label for="x_percent">Percentage <span class="req">*</span></label>
                            <input type="number" id="x_percent" name="x_percent" min="35" max="100" step="0.01" required
                                   value="<?= e(old('x_percent')) ?>">
                            <p class="err" data-for="x_percent"><?= error('x_percent') ?></p>
                        </div>
                    </div>

                    <h3 class="sub-h">Class XII / PUC</h3>
                    <div class="grid two">
                        <div class="field">
                            <label for="xii_board">Board <span class="req">*</span></label>
                            <select id="xii_board" name="xii_board" required>
                                <option value="">&mdash; Select &mdash;</option>
                                <?php foreach (BOARDS_XII as $b): ?>
                                    <option value="<?= e($b) ?>" <?= old('xii_board') === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="err" data-for="xii_board"><?= error('xii_board') ?></p>
                        </div>
                        <div class="field">
                            <label for="xii_college">College name <span class="req">*</span></label>
                            <input type="text" id="xii_college" name="xii_college" maxlength="80" required
                                   value="<?= e(old('xii_college')) ?>">
                            <p class="err" data-for="xii_college"><?= error('xii_college') ?></p>
                        </div>
                    </div>
                    <div class="field">
                        <label for="xii_year">Year of passing <span class="req">*</span></label>
                        <select id="xii_year" name="xii_year" required>
                            <option value="">&mdash; Select &mdash;</option>
                            <?php foreach ($xiiYears as $y): ?>
                                <option value="<?= e((string) $y) ?>" <?= old('xii_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="err" data-for="xii_year"><?= error('xii_year') ?></p>
                    </div>

                    <table class="marks-table" id="pcm-table">
                        <caption>Physics, Chemistry, Mathematics</caption>
                        <thead>
                            <tr>
                                <th scope="col">Subject</th>
                                <th scope="col">Marks obtained</th>
                                <th scope="col">Maximum marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Physics</th>
                                <td><input type="number" name="phy_obt" min="0" max="200" step="0.01" required value="<?= e(old('phy_obt')) ?>"></td>
                                <td><input type="number" name="phy_max" min="1" max="200" step="1" required value="<?= e(old('phy_max', '100')) ?>"></td>
                            </tr>
                            <tr>
                                <th scope="row">Chemistry</th>
                                <td><input type="number" name="chem_obt" min="0" max="200" step="0.01" required value="<?= e(old('chem_obt')) ?>"></td>
                                <td><input type="number" name="chem_max" min="1" max="200" step="1" required value="<?= e(old('chem_max', '100')) ?>"></td>
                            </tr>
                            <tr>
                                <th scope="row">Mathematics</th>
                                <td><input type="number" name="math_obt" min="0" max="200" step="0.01" required value="<?= e(old('math_obt')) ?>"></td>
                                <td><input type="number" name="math_max" min="1" max="200" step="1" required value="<?= e(old('math_max', '100')) ?>"></td>
                            </tr>
                            <tr class="total-row">
                                <th scope="row">PCM total / %</th>
                                <td colspan="2">
                                    <output id="pcm_total_out">0 / 0</output>
                                    &nbsp;<strong id="pcm_pct_out">(0.00%)</strong>
                                    <span id="pcm_warning" class="warn" hidden>Minimum 45% PCM is normally required.</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="err" data-for="phy_obt"><?= error('phy_obt') ?></p>
                    <p class="err" data-for="chem_obt"><?= error('chem_obt') ?></p>
                    <p class="err" data-for="math_obt"><?= error('math_obt') ?></p>

                    <div id="exam-block" class="exam-block" hidden>
                        <h3 class="sub-h">Entrance exam</h3>
                        <div class="grid three">
                            <div class="field">
                                <label for="exam_name_display">Exam</label>
                                <input type="text" id="exam_name_display" readonly value="">
                            </div>
                            <div class="field">
                                <label for="exam_roll">Registration / roll number <span class="req exam-req">*</span></label>
                                <input type="text" id="exam_roll" name="exam_roll" maxlength="15"
                                       value="<?= e(old('exam_roll')) ?>">
                                <p class="err" data-for="exam_roll"><?= error('exam_roll') ?></p>
                            </div>
                            <div class="field">
                                <label for="exam_year">Year <span class="req exam-req">*</span></label>
                                <select id="exam_year" name="exam_year">
                                    <option value="">&mdash; Select &mdash;</option>
                                    <?php foreach ($examYears as $y): ?>
                                        <option value="<?= e((string) $y) ?>" <?= old('exam_year') === (string) $y ? 'selected' : '' ?>><?= e((string) $y) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="err" data-for="exam_year"><?= error('exam_year') ?></p>
                            </div>
                        </div>
                        <div class="field">
                            <label for="exam_score">Rank / score <span class="req exam-req">*</span></label>
                            <input type="number" id="exam_score" name="exam_score" min="1" step="1"
                                   value="<?= e(old('exam_score')) ?>">
                            <p class="err" data-for="exam_score"><?= error('exam_score') ?></p>
                        </div>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 6 ====================== -->
                <fieldset class="step" data-step="6">
                    <legend>Documents and additional information</legend>

                    <div class="grid two">
                        <div class="field">
                            <label for="photo">Passport photo <span class="req">*</span></label>
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png" required>
                            <p class="hint">JPG or PNG, up to 1 MB, between 200&times;250 and 2000&times;2500 pixels.</p>
                            <img id="photo_preview" class="preview" alt="" hidden>
                            <p class="err" data-for="photo"><?= error('photo') ?></p>
                        </div>
                        <div class="field">
                            <label for="signature">Signature</label>
                            <input type="file" id="signature" name="signature" accept="image/jpeg,image/png">
                            <p class="hint">JPG or PNG, up to 500 KB.</p>
                            <p class="err" data-for="signature"><?= error('signature') ?></p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="markscard">Class XII marks card</label>
                        <input type="file" id="markscard" name="markscard" accept="application/pdf,image/jpeg,image/png">
                        <p class="hint">PDF, JPG or PNG, up to 2 MB. Only the file name and size will be shown.</p>
                        <p class="err" data-for="markscard"><?= error('markscard') ?></p>
                    </div>

                    <div class="grid two">
                        <fieldset class="radio-group">
                            <legend>Hostel required <span class="req">*</span></legend>
                            <label class="radio"><input type="radio" name="hostel" value="Yes" <?= old('hostel') === 'Yes' ? 'checked' : '' ?> required><span>Yes</span></label>
                            <label class="radio"><input type="radio" name="hostel" value="No"  <?= old('hostel') === 'No'  ? 'checked' : '' ?>><span>No</span></label>
                            <p class="err" data-for="hostel"><?= error('hostel') ?></p>
                        </fieldset>
                        <fieldset class="radio-group">
                            <legend>Transport required <span class="req">*</span></legend>
                            <label class="radio"><input type="radio" name="transport" value="Yes" <?= old('transport') === 'Yes' ? 'checked' : '' ?> required><span>Yes</span></label>
                            <label class="radio"><input type="radio" name="transport" value="No"  <?= old('transport') === 'No'  ? 'checked' : '' ?>><span>No</span></label>
                            <p class="err" data-for="transport"><?= error('transport') ?></p>
                        </fieldset>
                    </div>

                    <fieldset class="checkbox-group">
                        <legend>Extra-curriculars</legend>
                        <?php $oldEc = old_array('extra_curriculars'); foreach (EXTRA_CURRICULARS as $ec): ?>
                            <label class="checkbox">
                                <input type="checkbox" name="extra_curriculars[]" value="<?= e($ec) ?>"
                                       <?= in_array($ec, $oldEc, true) ? 'checked' : '' ?>>
                                <span><?= e($ec) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <div class="field">
                        <label for="sop">Statement of purpose <span class="req">*</span></label>
                        <textarea id="sop" name="sop" rows="4" minlength="50" maxlength="300" required><?= e(old('sop')) ?></textarea>
                        <p class="hint"><span id="sop_count">0</span>/300 characters (minimum 50)</p>
                        <p class="err" data-for="sop"><?= error('sop') ?></p>
                    </div>

                    <div class="field">
                        <label for="heard_from">How did you hear about us?</label>
                        <select id="heard_from" name="heard_from">
                            <option value="">&mdash; Optional &mdash;</option>
                            <?php foreach (HEARD_FROM as $h): ?>
                                <option value="<?= e($h) ?>" <?= old('heard_from') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </fieldset>

                <!-- ====================== STEP 7 ====================== -->
                <fieldset class="step" data-step="7">
                    <legend>Review and declaration</legend>

                    <div id="review-panel" class="review-panel" aria-live="polite">
                        <p class="hint">Review your entries. Use an <em>Edit</em> link to go back to a section.</p>
                    </div>

                    <div class="declaration">
                        <label class="checkbox">
                            <input type="checkbox" id="declaration" name="declaration" value="1" required>
                            <span>I declare that the information given above is true and complete to the best of my knowledge.</span>
                        </label>
                        <p class="err" data-for="declaration"><?= error('declaration') ?></p>
                    </div>

                    <div class="field captcha-field">
                        <label for="captcha">Human check: what is <strong><?= e((string) $captchaA) ?> + <?= e((string) $captchaB) ?></strong>? <span class="req">*</span></label>
                        <input type="text" id="captcha" name="captcha" inputmode="numeric" maxlength="3" required>
                        <p class="err" data-for="captcha"><?= error('captcha') ?></p>
                    </div>

                    <div class="step-nav">
                        <button type="button" class="btn btn-ghost back-btn">Back</button>
                        <button type="submit" id="submit-btn" class="btn btn-primary" disabled>Submit Application</button>
                    </div>
                </fieldset>

            </form>
        </section>
    </div>

    <footer class="site-footer">
        &copy; <?= e(date('Y')) ?> <?= e(COLLEGE_NAME) ?>. Built for Web Technology Assignment 2.
    </footer>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    // Server-side data the client code needs (whitelisted, non-sensitive).
    window.APP_DATA = {
        quotaToExam: {
            'Government (KCET)': 'KCET',
            'COMEDK':            'COMEDK',
            'Management':        'Management (JEE Main or none)'
        },
        branches: <?= json_encode(array_values(BRANCHES), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    };
</script>
<script src="assets/js/app.js"></script>

</body>
</html>
<?php
// Clear flash AFTER the page renders so a refresh does not keep showing errors.
clear_flash();
?>
