<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';

boot_session();

/**
 * Formatted acknowledgement page.
 * Reads $_SESSION['application'] written by submit.php.
 * If someone opens this URL directly without submitting, show a friendly message.
 */

// "Start a new application" link posts here to clear the session block.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'reset') {
    unset($_SESSION['application']);
    header('Location: index.php', true, 303);
    exit;
}

$a = $_SESSION['application'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(COLLEGE_NAME) ?> &mdash; Application acknowledgement</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="success-body">

<div class="demo-banner no-print" role="note">
    Academic assignment demo &mdash; data is not stored and nothing has been sent anywhere.
</div>

<header class="site-header print-header">
    <div class="container header-row">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10L12 4 2 10l10 6 10-6z"></path>
                    <path d="M6 12v5c3 2 9 2 12 0v-5"></path>
                </svg>
            </div>
            <div>
                <div class="brand-name"><?= e($a['institute'] ?? COLLEGE_NAME) ?></div>
                <div class="brand-sub">Application acknowledgement &middot; Academic year <?= e(ACADEMIC_YEAR) ?></div>
            </div>
        </div>
    </div>
</header>

<main class="container app-main">

<?php if (!$a): ?>
    <div class="banner banner-error no-print" role="alert">
        No application found in this session. If you just submitted, please go back and try again.
    </div>
    <p class="no-print"><a class="btn btn-primary" href="index.php">Open the application form</a></p>
<?php else: ?>

    <section class="ack-banner" role="status">
        <div class="ack-tick" aria-hidden="true">&#10003;</div>
        <div>
            <h1 class="ack-title">Application submitted successfully</h1>
            <p class="ack-meta">
                Application number <strong><?= e($a['application_number']) ?></strong>
                &middot; Submitted on <?= e($a['submitted_at']) ?>
            </p>
        </div>
    </section>

    <section class="applicant-card">
        <?php if (!empty($a['photo']['data_uri'])): ?>
            <img class="photo" src="<?= e($a['photo']['data_uri']) ?>" alt="Applicant passport photo">
        <?php else: ?>
            <div class="photo photo-placeholder" aria-hidden="true">No photo</div>
        <?php endif; ?>
        <div class="applicant-info">
            <div class="applicant-name"><?= e($a['full_name']) ?></div>
            <div class="applicant-row"><span>Applied to</span><strong><?= e($a['institute'] ?? '') ?></strong></div>
            <div class="applicant-row"><span>Programme</span><strong><?= e($a['programme']) ?></strong></div>
            <div class="applicant-row"><span>Branch preferences</span>
                <strong>
                    1. <?= e($a['branch1']) ?><br>
                    2. <?= e($a['branch2']) ?>
                    <?= $a['branch3'] !== '' ? '<br>3. ' . e($a['branch3']) : '' ?>
                </strong>
            </div>
            <div class="applicant-row"><span>Admission quota</span><strong><?= e($a['quota']) ?></strong></div>
        </div>
    </section>

    <section class="card">
        <h2>Personal details</h2>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Full name</th><td><?= e($a['full_name']) ?></td></tr>
                <tr><th scope="row">Date of birth</th><td><?= e(fmt_date($a['dob'])) ?> (<?= e((string) $a['age']) ?> years)</td></tr>
                <tr><th scope="row">Gender</th><td><?= e($a['gender']) ?></td></tr>
                <tr><th scope="row">Blood group</th><td><?= e($a['blood_group'] ?: '-') ?></td></tr>
                <tr><th scope="row">Nationality</th><td><?= e($a['nationality']) ?></td></tr>
                <tr><th scope="row">Category</th><td><?= e($a['category']) ?></td></tr>
                <tr><th scope="row">Mother tongue</th><td><?= e($a['mother_tongue'] ?: '-') ?></td></tr>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Contact details</h2>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">E-mail</th><td><?= e($a['email']) ?></td></tr>
                <tr><th scope="row">Mobile</th><td>+91 <?= e($a['mobile']) ?></td></tr>
                <tr><th scope="row">Alternate mobile</th><td><?= $a['alt_mobile'] !== '' ? '+91 ' . e($a['alt_mobile']) : '-' ?></td></tr>
                <tr><th scope="row">Permanent address</th><td><?= nl2br(e($a['permanent_addr'])) ?></td></tr>
                <tr><th scope="row">Current address</th><td><?= nl2br(e($a['current_addr'])) ?></td></tr>
                <tr><th scope="row">City</th><td><?= e($a['city']) ?></td></tr>
                <tr><th scope="row">State</th><td><?= e($a['state']) ?></td></tr>
                <tr><th scope="row">PIN code</th><td><?= e($a['pin']) ?></td></tr>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Parent / guardian details</h2>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Father's name</th><td><?= e($a['father_name']) ?></td></tr>
                <tr><th scope="row">Father's occupation</th><td><?= e($a['father_occupation']) ?></td></tr>
                <tr><th scope="row">Mother's name</th><td><?= e($a['mother_name']) ?></td></tr>
                <tr><th scope="row">Mother's occupation</th><td><?= e($a['mother_occupation'] ?: '-') ?></td></tr>
                <tr><th scope="row">Guardian's mobile</th><td>+91 <?= e($a['guardian_mobile']) ?></td></tr>
                <tr><th scope="row">Annual family income</th><td><?= e($a['income']) ?></td></tr>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Academic details</h2>
        <h3 class="sub-h">Class X</h3>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Board</th><td><?= e($a['x_board']) ?></td></tr>
                <tr><th scope="row">School</th><td><?= e($a['x_school']) ?></td></tr>
                <tr><th scope="row">Year of passing</th><td><?= e((string) $a['x_year']) ?></td></tr>
                <tr><th scope="row">Percentage</th><td><?= e(number_format((float) $a['x_percent'], 2)) ?>%</td></tr>
            </tbody>
        </table>

        <h3 class="sub-h">Class XII / PUC</h3>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Board</th><td><?= e($a['xii_board']) ?></td></tr>
                <tr><th scope="row">College</th><td><?= e($a['xii_college']) ?></td></tr>
                <tr><th scope="row">Year of passing</th><td><?= e((string) $a['xii_year']) ?></td></tr>
            </tbody>
        </table>

        <table class="data-table marks-table">
            <caption>Physics, Chemistry, Mathematics</caption>
            <thead>
                <tr><th>Subject</th><th>Obtained</th><th>Maximum</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Physics</th><td><?= e(number_format((float) $a['phy_obt'], 2)) ?></td><td><?= e(number_format((float) $a['phy_max'], 0)) ?></td></tr>
                <tr><th scope="row">Chemistry</th><td><?= e(number_format((float) $a['chem_obt'], 2)) ?></td><td><?= e(number_format((float) $a['chem_max'], 0)) ?></td></tr>
                <tr><th scope="row">Mathematics</th><td><?= e(number_format((float) $a['math_obt'], 2)) ?></td><td><?= e(number_format((float) $a['math_max'], 0)) ?></td></tr>
                <tr class="total-row">
                    <th scope="row">Total</th>
                    <td><strong><?= e(number_format((float) $a['pcm_total_obt'], 2)) ?></strong></td>
                    <td><strong><?= e(number_format((float) $a['pcm_total_max'], 0)) ?></strong></td>
                </tr>
                <tr class="total-row">
                    <th scope="row">PCM aggregate</th>
                    <td colspan="2"><strong><?= e(number_format((float) $a['pcm_percentage'], 2)) ?>%</strong></td>
                </tr>
            </tbody>
        </table>
        <?php if ($a['pcm_warning'] !== ''): ?>
            <p class="warn"><?= e($a['pcm_warning']) ?></p>
        <?php endif; ?>

        <?php if ($a['exam_name'] !== ''): ?>
            <h3 class="sub-h">Entrance exam</h3>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Exam</th><td><?= e($a['exam_name']) ?></td></tr>
                    <?php if ($a['exam_roll'] !== ''): ?>
                        <tr><th scope="row">Roll number</th><td><?= e($a['exam_roll']) ?></td></tr>
                        <tr><th scope="row">Year</th><td><?= e((string) $a['exam_year']) ?></td></tr>
                        <tr><th scope="row">Rank / score</th><td><?= e((string) $a['exam_score']) ?></td></tr>
                    <?php else: ?>
                        <tr><td colspan="2" class="hint">Not provided (not required for this quota).</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Additional information</h2>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Hostel required</th><td><?= e($a['hostel']) ?></td></tr>
                <tr><th scope="row">Transport required</th><td><?= e($a['transport']) ?></td></tr>
                <tr>
                    <th scope="row">Extra-curriculars</th>
                    <td><?= $a['extra_curriculars'] ? e(implode(', ', $a['extra_curriculars'])) : '-' ?></td>
                </tr>
                <tr><th scope="row">Heard about us via</th><td><?= e($a['heard_from'] ?: '-') ?></td></tr>
            </tbody>
        </table>
        <h3 class="sub-h">Statement of purpose</h3>
        <blockquote class="sop"><?= nl2br(e($a['sop'])) ?></blockquote>
    </section>

    <section class="card">
        <h2>Documents received</h2>
        <table class="data-table">
            <tbody>
                <tr>
                    <th scope="row">Passport photo</th>
                    <td>
                        <?= e($a['photo']['name'] ?? '-') ?>
                        <?php if (!empty($a['photo']['size'])): ?>
                            (<?= e(fmt_bytes((int) $a['photo']['size'])) ?>)
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Signature</th>
                    <td>
                        <?php if (!empty($a['signature']['name'])): ?>
                            <?= e($a['signature']['name']) ?>
                            (<?= e(fmt_bytes((int) $a['signature']['size'])) ?>)
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Marks card</th>
                    <td>
                        <?php if (!empty($a['markscard']['name'])): ?>
                            <?= e($a['markscard']['name']) ?>
                            (<?= e(fmt_bytes((int) $a['markscard']['size'])) ?>)
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="card declaration-card">
        <h2>Declaration</h2>
        <p>The applicant has declared that the information given is true and complete to the best of their knowledge.</p>
    </section>

    <section class="actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">Print acknowledgement</button>
        <form method="post" action="success.php" style="display:inline">
            <input type="hidden" name="action" value="reset">
            <button type="submit" class="btn btn-ghost">Start a new application</button>
        </form>
    </section>
<?php endif; ?>

    <footer class="site-footer">
        &copy; <?= e(date('Y')) ?> <?= e(COLLEGE_NAME) ?>. Built for Web Technology Assignment 2.
    </footer>
</main>

</body>
</html>
