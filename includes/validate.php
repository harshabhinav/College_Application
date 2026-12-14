<?php
declare(strict_types=1);

/**
 * Server-side validation for every field defined in the PRD.
 *
 * Every rule that the browser enforces with jQuery is re-checked here.
 * The server-side result is the authoritative one.
 *
 * All functions return a string error message, or an empty string if the
 * value is acceptable. validate_application() runs them all and returns
 * [cleaned, errors].
 */

/** Trim, collapse inner whitespace, keep UTF-8 safe. */
function clean_text(?string $s): string
{
    $s = (string) ($s ?? '');
    $s = preg_replace('/\s+/u', ' ', $s) ?? '';
    return trim($s);
}

/** Whitelist check for selects / radios. */
function v_in(string $label, string $value, array $allowed): string
{
    if ($value === '') {
        return $label . ' is required.';
    }
    if (!in_array($value, $allowed, true)) {
        return $label . ' has an invalid value.';
    }
    return '';
}

function v_name(string $label, string $value, int $min = 3, int $max = 60): string
{
    if ($value === '') {
        return $label . ' is required.';
    }
    $len = mb_strlen($value);
    if ($len < $min || $len > $max) {
        return $label . " must be $min-$max characters.";
    }
    // Letters, spaces, dots and apostrophes only.
    if (!preg_match("/^[A-Za-z][A-Za-z .'\-]{" . ($min - 1) . ",}$/u", $value)) {
        return $label . ' may only contain letters, spaces, dots and apostrophes.';
    }
    return '';
}

function v_text(string $label, string $value, int $min, int $max, bool $required = true): string
{
    if ($value === '') {
        return $required ? $label . ' is required.' : '';
    }
    $len = mb_strlen($value);
    if ($len < $min || $len > $max) {
        return $label . " must be $min-$max characters.";
    }
    return '';
}

function v_letters(string $label, string $value, bool $required = false): string
{
    if ($value === '') {
        return $required ? $label . ' is required.' : '';
    }
    if (!preg_match('/^[A-Za-z][A-Za-z \-]*$/u', $value)) {
        return $label . ' may only contain letters and spaces.';
    }
    return '';
}

function v_email(string $value): string
{
    if ($value === '') {
        return 'E-mail is required.';
    }
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return 'E-mail is not a valid address.';
    }
    if (mb_strlen($value) > 120) {
        return 'E-mail is too long.';
    }
    return '';
}

function v_mobile(string $label, string $value, bool $required = true): string
{
    if ($value === '') {
        return $required ? $label . ' is required.' : '';
    }
    if (!preg_match('/^[6-9][0-9]{9}$/', $value)) {
        return $label . ' must be a 10-digit Indian mobile starting with 6-9.';
    }
    return '';
}

function v_pin(string $value): string
{
    if ($value === '') {
        return 'PIN code is required.';
    }
    if (!preg_match('/^[1-9][0-9]{5}$/', $value)) {
        return 'PIN code must be 6 digits and must not start with 0.';
    }
    return '';
}

function v_dob(string $value, ?int &$age = null): string
{
    if ($value === '') {
        return 'Date of birth is required.';
    }
    $d = DateTimeImmutable::createFromFormat('Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if (!$d || ($errors['warning_count'] ?? 0) || ($errors['error_count'] ?? 0)) {
        return 'Date of birth is not a valid date.';
    }
    $today = new DateTimeImmutable('today');
    if ($d > $today) {
        return 'Date of birth cannot be in the future.';
    }
    $age = (int) $today->diff($d)->y;
    if ($age < 16 || $age > 30) {
        return 'Applicant age must be between 16 and 30 years.';
    }
    return '';
}

/** Percentage field with two decimals, within a range. */
function v_percentage(string $label, string $value, float $min = 35.0, float $max = 100.0): string
{
    if ($value === '') {
        return $label . ' is required.';
    }
    if (!is_numeric($value)) {
        return $label . ' must be a number.';
    }
    $n = (float) $value;
    if ($n < $min || $n > $max) {
        return $label . " must be between $min and $max.";
    }
    return '';
}

/** Positive integer. */
function v_pos_int(string $label, string $value): string
{
    if ($value === '') {
        return $label . ' is required.';
    }
    if (!ctype_digit($value) || (int) $value <= 0) {
        return $label . ' must be a positive whole number.';
    }
    return '';
}

/** Subject marks: obtained <= maximum, both non-negative numbers. */
function v_subject(string $label, string $obtainedRaw, string $maxRaw, float &$obtained, float &$max): string
{
    if ($obtainedRaw === '' || $maxRaw === '') {
        return $label . ' marks are required.';
    }
    if (!is_numeric($obtainedRaw) || !is_numeric($maxRaw)) {
        return $label . ' marks must be numbers.';
    }
    $obtained = (float) $obtainedRaw;
    $max      = (float) $maxRaw;
    if ($max <= 0 || $max > 200) {
        return $label . ' maximum must be between 1 and 200.';
    }
    if ($obtained < 0 || $obtained > $max) {
        return $label . ' obtained marks must be between 0 and the maximum.';
    }
    return '';
}

/** Upload validator. Returns [error, info]. info has size, mime, name, data-uri on success. */
function v_upload(string $label, string $field, array $allowedMimes, int $maxBytes, bool $required, bool $checkImage = false): array
{
    $info = [];
    if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE)) {
        return [$required ? $label . ' is required.' : '', $info];
    }

    $file = $_FILES[$field];
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return [$label . ' is larger than the allowed size.', $info];
        case UPLOAD_ERR_PARTIAL:
            return [$label . ' was only partially uploaded. Try again.', $info];
        case UPLOAD_ERR_NO_TMP_DIR:
        case UPLOAD_ERR_CANT_WRITE:
        case UPLOAD_ERR_EXTENSION:
        default:
            return [$label . ' could not be processed on the server.', $info];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return [$label . ' upload is not valid.', $info];
    }

    if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
        return [$label . ' must be smaller than ' . fmt_bytes($maxBytes) . '.', $info];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = $finfo ? (finfo_file($finfo, $file['tmp_name']) ?: '') : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    if (!in_array($mime, $allowedMimes, true)) {
        return [$label . ' must be one of: ' . implode(', ', $allowedMimes) . '.', $info];
    }

    if ($checkImage) {
        $size = @getimagesize($file['tmp_name']);
        if (!$size) {
            return [$label . ' is not a readable image.', $info];
        }
        [$w, $h] = $size;
        if ($w < PHOTO_MIN_WIDTH || $h < PHOTO_MIN_HEIGHT
            || $w > PHOTO_MAX_WIDTH || $h > PHOTO_MAX_HEIGHT) {
            return [
                $label . ' dimensions must be between '
                . PHOTO_MIN_WIDTH . 'x' . PHOTO_MIN_HEIGHT . ' and '
                . PHOTO_MAX_WIDTH . 'x' . PHOTO_MAX_HEIGHT . ' pixels.',
                $info,
            ];
        }
        $info['width']  = $w;
        $info['height'] = $h;
    }

    $data = @file_get_contents($file['tmp_name']);
    if ($data === false) {
        return [$label . ' could not be read on the server.', $info];
    }

    $info['name']     = basename((string) $file['name']);
    $info['size']     = (int) $file['size'];
    $info['mime']     = $mime;
    $info['data_uri'] = 'data:' . $mime . ';base64,' . base64_encode($data);

    return ['', $info];
}

/**
 * Master validator. Reads $_POST and $_FILES, returns [cleaned, errors].
 * `cleaned` is a safe dictionary ready to put into $_SESSION.
 */
function validate_application(): array
{
    $e = []; // error messages, keyed by field name
    $c = []; // cleaned values

    // --- Step 1: programme ---
    $c['institute']  = clean_text($_POST['institute'] ?? '');
    $c['programme']  = clean_text($_POST['programme'] ?? '');
    $c['branch1']    = clean_text($_POST['branch1']   ?? '');
    $c['branch2']    = clean_text($_POST['branch2']   ?? '');
    $c['branch3']    = clean_text($_POST['branch3']   ?? '');
    $c['quota']      = clean_text($_POST['quota']     ?? '');

    if ($msg = v_in('Institute', $c['institute'], INSTITUTES)) {
        $e['institute'] = $msg;
    }
    if ($c['programme'] !== 'Bachelor of Engineering') {
        $e['programme'] = 'Programme must be Bachelor of Engineering.';
    }
    if ($msg = v_in('Branch 1st preference', $c['branch1'], BRANCHES)) { $e['branch1'] = $msg; }
    if ($msg = v_in('Branch 2nd preference', $c['branch2'], BRANCHES)) { $e['branch2'] = $msg; }
    if ($c['branch3'] !== '' && !in_array($c['branch3'], BRANCHES, true)) {
        $e['branch3'] = 'Branch 3rd preference has an invalid value.';
    }
    if (!isset($e['branch1']) && !isset($e['branch2']) && $c['branch1'] === $c['branch2']) {
        $e['branch2'] = '2nd preference must differ from 1st preference.';
    }
    if ($c['branch3'] !== '' && ($c['branch3'] === $c['branch1'] || $c['branch3'] === $c['branch2'])) {
        $e['branch3'] = '3rd preference must differ from 1st and 2nd preferences.';
    }
    if ($msg = v_in('Admission quota', $c['quota'], QUOTAS)) { $e['quota'] = $msg; }

    // --- Step 2: personal ---
    $c['full_name']     = clean_text($_POST['full_name']     ?? '');
    $c['dob']           = clean_text($_POST['dob']           ?? '');
    $c['gender']        = clean_text($_POST['gender']        ?? '');
    $c['blood_group']   = clean_text($_POST['blood_group']   ?? '');
    $c['nationality']   = clean_text($_POST['nationality']   ?? '');
    $c['category']      = clean_text($_POST['category']      ?? '');
    $c['mother_tongue'] = clean_text($_POST['mother_tongue'] ?? '');

    if ($msg = v_name('Full name', $c['full_name']))             { $e['full_name'] = $msg; }
    if ($msg = v_dob($c['dob'], $age))                           { $e['dob'] = $msg; }
    $c['age'] = $age ?? null;
    if ($msg = v_in('Gender', $c['gender'], GENDERS))            { $e['gender'] = $msg; }
    if ($c['blood_group'] !== '' && !in_array($c['blood_group'], BLOOD_GROUPS, true)) {
        $e['blood_group'] = 'Blood group has an invalid value.';
    }
    if ($c['nationality'] === '') {
        $e['nationality'] = 'Nationality is required.';
    } elseif (mb_strlen($c['nationality']) > 40
              || !preg_match('/^[A-Za-z][A-Za-z \-]*$/u', $c['nationality'])) {
        $e['nationality'] = 'Nationality may only contain letters.';
    }
    if ($msg = v_in('Category', $c['category'], CATEGORIES))     { $e['category'] = $msg; }
    if ($msg = v_letters('Mother tongue', $c['mother_tongue'], false)) {
        $e['mother_tongue'] = $msg;
    }

    // --- Step 3: contact ---
    $c['email']            = clean_text($_POST['email']            ?? '');
    $c['mobile']           = clean_text($_POST['mobile']           ?? '');
    $c['alt_mobile']       = clean_text($_POST['alt_mobile']       ?? '');
    $c['permanent_addr']   = clean_text($_POST['permanent_addr']   ?? '');
    $c['same_as_permanent'] = isset($_POST['same_as_permanent']) ? '1' : '';
    $c['current_addr']     = clean_text($_POST['current_addr']     ?? '');
    $c['city']             = clean_text($_POST['city']             ?? '');
    $c['state']            = clean_text($_POST['state']            ?? '');
    $c['pin']              = clean_text($_POST['pin']              ?? '');

    if ($msg = v_email($c['email']))                              { $e['email'] = $msg; }
    if ($msg = v_mobile('Mobile number', $c['mobile']))           { $e['mobile'] = $msg; }
    if ($msg = v_mobile('Alternate mobile', $c['alt_mobile'], false)) {
        $e['alt_mobile'] = $msg;
    }
    if ($msg = v_text('Permanent address', $c['permanent_addr'], 10, 200)) {
        $e['permanent_addr'] = $msg;
    }
    if ($c['same_as_permanent'] === '1' && !isset($e['permanent_addr'])) {
        $c['current_addr'] = $c['permanent_addr'];
    }
    if ($msg = v_text('Current address', $c['current_addr'], 10, 200)) {
        $e['current_addr'] = $msg;
    }
    if ($msg = v_text('City', $c['city'], 2, 40)) {
        $e['city'] = $msg;
    } elseif (!preg_match("/^[A-Za-z][A-Za-z .\-']*$/u", $c['city'])) {
        $e['city'] = 'City may only contain letters, spaces, dots and hyphens.';
    }
    if ($msg = v_in('State', $c['state'], STATES))                { $e['state'] = $msg; }
    if ($msg = v_pin($c['pin']))                                  { $e['pin'] = $msg; }

    // --- Step 4: parent / guardian ---
    $c['father_name']       = clean_text($_POST['father_name']       ?? '');
    $c['father_occupation'] = clean_text($_POST['father_occupation'] ?? '');
    $c['mother_name']       = clean_text($_POST['mother_name']       ?? '');
    $c['mother_occupation'] = clean_text($_POST['mother_occupation'] ?? '');
    $c['guardian_mobile']   = clean_text($_POST['guardian_mobile']   ?? '');
    $c['income']            = clean_text($_POST['income']            ?? '');

    if ($msg = v_name("Father's name", $c['father_name']))               { $e['father_name'] = $msg; }
    if ($msg = v_text("Father's occupation", $c['father_occupation'], 2, 40)) {
        $e['father_occupation'] = $msg;
    }
    if ($msg = v_name("Mother's name", $c['mother_name']))               { $e['mother_name'] = $msg; }
    if ($msg = v_text("Mother's occupation", $c['mother_occupation'], 2, 40, false)) {
        $e['mother_occupation'] = $msg;
    }
    if ($msg = v_mobile("Guardian's mobile", $c['guardian_mobile']))     { $e['guardian_mobile'] = $msg; }
    if ($msg = v_in('Annual family income', $c['income'], INCOME_BANDS)) { $e['income'] = $msg; }

    // --- Step 5: academics ---
    $c['x_board']         = clean_text($_POST['x_board']         ?? '');
    $c['x_school']        = clean_text($_POST['x_school']        ?? '');
    $c['x_year']          = clean_text($_POST['x_year']          ?? '');
    $c['x_percent']       = clean_text($_POST['x_percent']       ?? '');

    if ($msg = v_in('Class X board', $c['x_board'], BOARDS_X))       { $e['x_board'] = $msg; }
    if ($msg = v_text('Class X school name', $c['x_school'], 3, 80)) { $e['x_school'] = $msg; }

    $thisYear = (int) date('Y');
    $xYears   = range($thisYear, $thisYear - 7);
    if ($msg = v_in('Class X year of passing', $c['x_year'], array_map('strval', $xYears))) {
        $e['x_year'] = $msg;
    }
    if ($msg = v_percentage('Class X percentage', $c['x_percent']))      { $e['x_percent'] = $msg; }

    $c['xii_board']  = clean_text($_POST['xii_board']  ?? '');
    $c['xii_college'] = clean_text($_POST['xii_college'] ?? '');
    $c['xii_year']   = clean_text($_POST['xii_year']   ?? '');

    if ($msg = v_in('Class XII board', $c['xii_board'], BOARDS_XII))         { $e['xii_board'] = $msg; }
    if ($msg = v_text('Class XII college name', $c['xii_college'], 3, 80))   { $e['xii_college'] = $msg; }

    $xiiYears = range($thisYear, $thisYear - 5);
    if ($msg = v_in('Class XII year of passing', $c['xii_year'], array_map('strval', $xiiYears))) {
        $e['xii_year'] = $msg;
    }
    if (!isset($e['x_year']) && !isset($e['xii_year'])
        && (int) $c['xii_year'] < (int) $c['x_year'] + 2) {
        $e['xii_year'] = 'Class XII year must be at least two years after Class X.';
    }

    // PCM subjects
    $phyObt = $phyMax = $chemObt = $chemMax = $mathObt = $mathMax = 0.0;
    $msg = v_subject('Physics',
        (string) ($_POST['phy_obt']  ?? ''),
        (string) ($_POST['phy_max']  ?? '100'),
        $phyObt,  $phyMax);
    if ($msg) { $e['phy_obt'] = $msg; }

    $msg = v_subject('Chemistry',
        (string) ($_POST['chem_obt'] ?? ''),
        (string) ($_POST['chem_max'] ?? '100'),
        $chemObt, $chemMax);
    if ($msg) { $e['chem_obt'] = $msg; }

    $msg = v_subject('Mathematics',
        (string) ($_POST['math_obt'] ?? ''),
        (string) ($_POST['math_max'] ?? '100'),
        $mathObt, $mathMax);
    if ($msg) { $e['math_obt'] = $msg; }

    $c['phy_obt']  = $phyObt;  $c['phy_max']  = $phyMax;
    $c['chem_obt'] = $chemObt; $c['chem_max'] = $chemMax;
    $c['math_obt'] = $mathObt; $c['math_max'] = $mathMax;

    // Server-authoritative PCM total and percentage.
    $totObt = $phyObt + $chemObt + $mathObt;
    $totMax = $phyMax + $chemMax + $mathMax;
    $pcmPct = $totMax > 0 ? round(($totObt / $totMax) * 100, 2) : 0.0;
    $c['pcm_total_obt']  = $totObt;
    $c['pcm_total_max']  = $totMax;
    $c['pcm_percentage'] = $pcmPct;
    $c['pcm_warning']    = ($pcmPct > 0 && $pcmPct < 45)
        ? 'Minimum 45% PCM is normally required.'
        : '';

    // Entrance exam (conditional on quota)
    $examName = match ($c['quota']) {
        'Government (KCET)' => 'KCET',
        'COMEDK'            => 'COMEDK',
        'Management'        => 'Management (JEE Main or none)',
        default             => '',
    };
    $c['exam_name']   = $examName;
    $c['exam_roll']   = clean_text($_POST['exam_roll']   ?? '');
    $c['exam_year']   = clean_text($_POST['exam_year']   ?? '');
    $c['exam_score']  = clean_text($_POST['exam_score']  ?? '');

    $examRequired = ($c['quota'] === 'Government (KCET)' || $c['quota'] === 'COMEDK');
    if ($examRequired) {
        if ($c['exam_roll'] === '' || !preg_match('/^[A-Za-z0-9]{6,15}$/', $c['exam_roll'])) {
            $e['exam_roll'] = 'Registration/roll number must be 6-15 letters or digits.';
        }
        $examYears = [$thisYear, $thisYear - 1];
        if ($msg = v_in('Entrance exam year', $c['exam_year'], array_map('strval', $examYears))) {
            $e['exam_year'] = $msg;
        }
        if ($msg = v_pos_int('Entrance exam rank/score', $c['exam_score'])) {
            $e['exam_score'] = $msg;
        }
    }

    // --- Step 6: documents + extras ---
    [$errPhoto, $photoInfo] = v_upload(
        'Passport photo', 'photo',
        ['image/jpeg', 'image/png'],
        PHOTO_MAX_BYTES, true, true
    );
    if ($errPhoto) { $e['photo'] = $errPhoto; }
    $c['photo'] = $photoInfo;

    [$errSig, $sigInfo] = v_upload(
        'Signature', 'signature',
        ['image/jpeg', 'image/png'],
        SIGNATURE_MAX_BYTES, false, false
    );
    if ($errSig) { $e['signature'] = $errSig; }
    $c['signature'] = $sigInfo;

    [$errMc, $mcInfo] = v_upload(
        'Marks card', 'markscard',
        ['application/pdf', 'image/jpeg', 'image/png'],
        MARKSCARD_MAX_BYTES, false, false
    );
    if ($errMc) { $e['markscard'] = $errMc; }
    // Marks card is NOT kept as a data URI on the page. Only the file name and size are shown.
    $c['markscard'] = $mcInfo
        ? ['name' => $mcInfo['name'] ?? '', 'size' => $mcInfo['size'] ?? 0, 'mime' => $mcInfo['mime'] ?? '']
        : [];

    $c['hostel']    = clean_text($_POST['hostel']    ?? '');
    $c['transport'] = clean_text($_POST['transport'] ?? '');
    if (!in_array($c['hostel'], ['Yes', 'No'], true)) {
        $e['hostel'] = 'Hostel required is required.';
    }
    if (!in_array($c['transport'], ['Yes', 'No'], true)) {
        $e['transport'] = 'Transport required is required.';
    }

    $ec = $_POST['extra_curriculars'] ?? [];
    if (!is_array($ec)) { $ec = []; }
    $c['extra_curriculars'] = array_values(array_intersect($ec, EXTRA_CURRICULARS));

    $c['sop'] = clean_text($_POST['sop'] ?? '');
    if ($msg = v_text('Statement of purpose', $c['sop'], 50, 300)) {
        $e['sop'] = $msg;
    }

    $c['heard_from'] = clean_text($_POST['heard_from'] ?? '');
    if ($c['heard_from'] !== '' && !in_array($c['heard_from'], HEARD_FROM, true)) {
        $e['heard_from'] = 'How did you hear about us has an invalid value.';
    }

    // --- Step 7: declaration ---
    $c['declaration'] = isset($_POST['declaration']) ? '1' : '';
    if ($c['declaration'] !== '1') {
        $e['declaration'] = 'You must accept the declaration before submitting.';
    }

    if (!captcha_check($_POST['captcha'] ?? null)) {
        $e['captcha'] = 'Human-check answer is incorrect.';
    }

    return [$c, $e];
}
