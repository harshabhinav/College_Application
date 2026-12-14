<?php
declare(strict_types=1);
/**
 * Application Receipt view.
 * Rendered directly as the POST response (stateless, Vercel-safe).
 *
 * Receives $a (cleaned application array from validate_application()).
 */

$degreeCfg = cat_degree($a['degree']);
$selectedBranches = array_values(array_filter([$a['branch1'], $a['branch2'], $a['branch3']], fn($b) => $b !== ''));
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(PORTAL_NAME) ?> &mdash; Application Receipt <?= e($a['application_number']) ?></title>
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/style.css">
</head>
<body class="success-body">

<div class="demo-banner no-print" role="note">
    Academic assignment demo &middot; sample colleges &middot; nothing is stored or sent.
</div>

<header class="site-header print-header">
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
                <span class="brand-sub">Application Receipt &middot; <?= e(ACADEMIC_YEAR) ?></span>
            </span>
        </a>
    </div>
</header>

<main class="container app-main">

    <section class="ack-banner" role="status">
        <svg class="ack-tick" viewBox="0 0 52 52" width="52" height="52" aria-hidden="true">
            <circle class="ack-tick-circle" cx="26" cy="26" r="24" fill="none"/>
            <path class="ack-tick-check" d="M14 27l8 8 16-18" fill="none"/>
        </svg>
        <div>
            <h1 class="ack-title">Application submitted successfully</h1>
            <p class="ack-meta">
                Application number <strong class="mono"><?= e($a['application_number']) ?></strong><br>
                Submitted on <?= e($a['submitted_at']) ?>
            </p>
            <p class="ack-note">Keep this application number for your records. If you refresh the page your browser may ask to resubmit &mdash; don't; <a href="/">start a new application</a> instead.</p>
        </div>
    </section>

    <section class="applicant-card">
        <?php if (!empty($a['photo']['data_uri'])): ?>
            <img class="photo" src="<?= e($a['photo']['data_uri']) ?>" alt="Applicant passport photo">
        <?php else: ?>
            <div class="photo photo-placeholder">No photo</div>
        <?php endif; ?>
        <div class="applicant-info">
            <div class="applicant-name"><?= e($a['full_name']) ?></div>
            <div class="applicant-chips">
                <span class="info-chip"><?= e($degreeCfg['full'] ?? $a['degree']) ?></span>
                <?php foreach ($selectedBranches as $i => $b): ?>
                    <span class="info-chip info-chip-outlined"><?= ($i + 1) ?>. <?= e($b) ?></span>
                <?php endforeach; ?>
                <span class="info-chip info-chip-accent"><?= e($a['quota']) ?></span>
            </div>
        </div>
    </section>

    <section class="card">
        <h2>Colleges applied to</h2>
        <p class="hint">Sample colleges for an academic demo. Each college has its own reference number.</p>
        <table class="data-table colleges-table">
            <thead>
                <tr><th>#</th><th>College</th><th>City</th><th>Branch(es) offered</th><th>Reference #</th></tr>
            </thead>
            <tbody>
                <?php foreach ($a['college_ids'] as $idx => $cid):
                    $col = cat_college($cid);
                    if (!$col) { continue; }
                    $offered = array_values(array_intersect($col['offers'][$a['degree']] ?? [], $selectedBranches));
                    $ref = $a['application_number'] . '-C' . ($idx + 1);
                ?>
                    <tr>
                        <td><strong><?= ($idx + 1) ?></strong></td>
                        <td>
                            <strong><?= e($col['name']) ?></strong>
                            <div class="small-meta"><?= e($col['type']) ?></div>
                        </td>
                        <td><?= e($col['city']) ?></td>
                        <td><?= e(implode(', ', $offered)) ?></td>
                        <td class="mono"><?= e($ref) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <div class="grid-2">
        <section class="card">
            <h2>Personal</h2>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Full name</th><td><?= e($a['full_name']) ?></td></tr>
                    <tr><th scope="row">Date of birth</th><td><?= e(fmt_date($a['dob'])) ?> (<?= e((string) $a['age']) ?> years)</td></tr>
                    <tr><th scope="row">Gender</th><td><?= e($a['gender']) ?></td></tr>
                    <tr><th scope="row">Blood group</th><td><?= e($a['blood_group'] ?: '—') ?></td></tr>
                    <tr><th scope="row">Nationality</th><td><?= e($a['nationality']) ?></td></tr>
                    <tr><th scope="row">Category</th><td><?= e($a['category']) ?></td></tr>
                    <tr><th scope="row">Mother tongue</th><td><?= e($a['mother_tongue'] ?: '—') ?></td></tr>
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Contact</h2>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">E-mail</th><td><?= e($a['email']) ?></td></tr>
                    <tr><th scope="row">Mobile</th><td>+91 <?= e($a['mobile']) ?></td></tr>
                    <tr><th scope="row">Alternate mobile</th><td><?= $a['alt_mobile'] !== '' ? '+91 ' . e($a['alt_mobile']) : '—' ?></td></tr>
                    <tr><th scope="row">Permanent address</th><td><?= nl2br(e($a['permanent_addr'])) ?></td></tr>
                    <tr><th scope="row">Current address</th><td><?= nl2br(e($a['current_addr'])) ?></td></tr>
                    <tr><th scope="row">City</th><td><?= e($a['city']) ?></td></tr>
                    <tr><th scope="row">State</th><td><?= e($a['state']) ?></td></tr>
                    <tr><th scope="row">PIN code</th><td><?= e($a['pin']) ?></td></tr>
                </tbody>
            </table>
        </section>
    </div>

    <section class="card">
        <h2>Parent / guardian</h2>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Father's name</th><td><?= e($a['father_name']) ?></td></tr>
                <tr><th scope="row">Father's occupation</th><td><?= e($a['father_occupation']) ?></td></tr>
                <tr><th scope="row">Mother's name</th><td><?= e($a['mother_name']) ?></td></tr>
                <tr><th scope="row">Mother's occupation</th><td><?= e($a['mother_occupation'] ?: '—') ?></td></tr>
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
                <tr><th scope="row">Year</th><td><?= e((string) $a['x_year']) ?></td></tr>
                <tr><th scope="row">Percentage</th><td><?= e(number_format((float) $a['x_percent'], 2)) ?>%</td></tr>
            </tbody>
        </table>

        <h3 class="sub-h">Class XII / PUC</h3>
        <table class="data-table">
            <tbody>
                <tr><th scope="row">Board</th><td><?= e($a['xii_board']) ?></td></tr>
                <tr><th scope="row">College</th><td><?= e($a['xii_college']) ?></td></tr>
                <tr><th scope="row">Year</th><td><?= e((string) $a['xii_year']) ?></td></tr>
                <?php if ($a['academic_block'] === 'stream'): ?>
                    <tr><th scope="row">Stream</th><td><?= e($a['xii_stream'] ?? '') ?></td></tr>
                    <tr><th scope="row">Percentage</th><td><?= e(number_format((float) ($a['xii_percent'] ?? 0), 2)) ?>%</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($a['academic_block'] === 'pcm'): ?>
            <table class="data-table marks-table">
                <caption>Physics, Chemistry, Mathematics</caption>
                <thead><tr><th>Subject</th><th>Obtained</th><th>Maximum</th></tr></thead>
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
        <?php endif; ?>

        <?php if (!empty($a['xii_warning'])): ?>
            <p class="warn"><?= e($a['xii_warning']) ?></p>
        <?php endif; ?>

        <?php if (!empty($degreeCfg['needs_grad'])): ?>
            <h3 class="sub-h">Graduation</h3>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Degree</th><td><?= e($a['grad_degree'] ?? '') ?></td></tr>
                    <tr><th scope="row">University</th><td><?= e($a['grad_university'] ?? '') ?></td></tr>
                    <tr><th scope="row">College</th><td><?= e($a['grad_college'] ?? '') ?></td></tr>
                    <tr><th scope="row">Year</th><td><?= e((string) ($a['grad_year'] ?? '')) ?></td></tr>
                    <tr><th scope="row">Percentage / CGPA %</th><td><?= e(number_format((float) ($a['grad_percent'] ?? 0), 2)) ?>%</td></tr>
                    <?php if ($a['degree'] === 'MTECH'): ?>
                        <tr><th scope="row">Branch studied</th><td><?= e($a['grad_branch'] ?? '') ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php if (!empty($a['grad_warning'])): ?>
                <p class="warn"><?= e($a['grad_warning']) ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($a['exam_name']) && $a['exam_name'] !== 'None'): ?>
            <h3 class="sub-h">Entrance exam</h3>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Exam</th><td><?= e($a['exam_name']) ?></td></tr>
                    <tr><th scope="row">Roll number</th><td><?= e($a['exam_roll']) ?></td></tr>
                    <tr><th scope="row">Year</th><td><?= e((string) $a['exam_year']) ?></td></tr>
                    <tr><th scope="row">Rank / score</th><td><?= e((string) $a['exam_score']) ?></td></tr>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <div class="grid-2">
        <section class="card">
            <h2>Additional</h2>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Hostel required</th><td><?= e($a['hostel']) ?></td></tr>
                    <tr><th scope="row">Transport required</th><td><?= e($a['transport']) ?></td></tr>
                    <tr><th scope="row">Extra-curriculars</th><td><?= $a['extra_curriculars'] ? e(implode(', ', $a['extra_curriculars'])) : '—' ?></td></tr>
                    <tr><th scope="row">Heard about us via</th><td><?= e($a['heard_from'] ?: '—') ?></td></tr>
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Documents received</h2>
            <table class="data-table">
                <tbody>
                    <tr><th scope="row">Passport photo</th><td><?= e($a['photo']['name'] ?? '-') ?><?= !empty($a['photo']['size']) ? ' (' . e(fmt_bytes((int) $a['photo']['size'])) . ')' : '' ?></td></tr>
                    <tr><th scope="row">Signature</th><td><?= !empty($a['signature']['name']) ? e($a['signature']['name']) . ' (' . e(fmt_bytes((int) $a['signature']['size'])) . ')' : '—' ?></td></tr>
                    <tr><th scope="row">Marks card</th><td><?= !empty($a['markscard']['name']) ? e($a['markscard']['name']) . ' (' . e(fmt_bytes((int) $a['markscard']['size'])) . ')' : '—' ?></td></tr>
                </tbody>
            </table>
        </section>
    </div>

    <section class="card">
        <h2>Statement of purpose</h2>
        <blockquote class="sop"><?= nl2br(e($a['sop'])) ?></blockquote>
    </section>

    <section class="card declaration-card">
        <h2>Declaration</h2>
        <p>The applicant has declared that the information given is true and complete to the best of their knowledge.</p>
    </section>

    <section class="actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">Print receipt</button>
        <a href="/" class="btn btn-ghost">New application</a>
    </section>

    <footer class="site-footer">
        &copy; <?= e(date('Y')) ?> <?= e(PORTAL_NAME) ?>. Built for Web Technology Assignment 2.
    </footer>
</main>

</body>
</html>
