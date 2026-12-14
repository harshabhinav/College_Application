/*!
 * CampusConnect — client-side logic (jQuery 3.7).
 * All logic is for convenience. The PHP server re-validates every rule.
 */

(function ($) {
    'use strict';

    // ---------- Catalogue + sticky form state ----------
    const CATALOGUE = JSON.parse(document.getElementById('catalogue').textContent);
    const DEGREES   = CATALOGUE.degrees;
    const COLLEGES  = CATALOGUE.colleges;
    const OLD       = window.APP_OLD || {};

    // ---------- State ----------
    const totalSteps = 7;
    let currentStep  = 1;
    let formDirty    = false;
    const $form      = $('#app-form');
    const $steps     = $('.step');
    const $stepItems = $('.step-item');
    const $progress  = $('#form-progress');
    const $submitBtn = $('#submit-btn');
    const $declaration = $('#declaration');

    const picked = {
        collegeIds: (OLD.college_ids || []).slice(0, 3),
        cityFilter: '',
        searchText: ''
    };

    // ---------- Helpers ----------
    function fieldByName(name) { return $form.find('[name="' + name + '"]').first(); }

    function showError($field, message) {
        const $wrap = $field.closest('.field, .radio-group, .checkbox-group');
        $wrap.addClass('is-invalid').removeClass('is-valid');
        const name = $field.attr('name') || $field.attr('id') || '';
        $form.find('.err[data-for="' + name + '"]').text(message);
    }
    function clearError($field) {
        const $wrap = $field.closest('.field, .radio-group, .checkbox-group');
        $wrap.removeClass('is-invalid');
        const name = $field.attr('name') || $field.attr('id') || '';
        $form.find('.err[data-for="' + name + '"]').text('');
    }
    function clearAllErrors($scope) {
        $scope.find('.err').text('');
        $scope.find('.is-invalid').removeClass('is-invalid');
    }

    function toast(msg) {
        const $t = $('#toast');
        $t.text(msg).prop('hidden', false);
        clearTimeout($t.data('t'));
        $t.data('t', setTimeout(() => $t.prop('hidden', true), 2800));
    }

    const STEP_LABELS = [
        '', 'Let\'s get you started', 'About you', 'How can we reach you?',
        'Parent / guardian', 'Your academics', 'Documents & extras', 'You\'re almost done'
    ];

    // ---------- Wizard navigation ----------
    function goToStep(n) {
        if (n < 1) { n = 1; }
        if (n > totalSteps) { n = totalSteps; }
        currentStep = n;
        $steps.removeClass('is-active');
        $steps.filter('[data-step="' + n + '"]').addClass('is-active');

        $stepItems.each(function () {
            const s = parseInt($(this).data('step'), 10);
            $(this).toggleClass('is-active', s === n)
                   .toggleClass('is-done', s < n);
        });
        $progress.val(n);
        $('#step-eyebrow').text('Step ' + n + ' of ' + totalSteps);
        $('#form-title').text(STEP_LABELS[n]);

        if (n === 7) { renderReview(); }

        $('html, body').animate({ scrollTop: $form.offset().top - 20 }, 180);
        const $first = $steps.filter('.is-active').find('input, select, textarea, button').filter(':visible').first();
        if ($first.length) { $first.trigger('focus'); }
    }

    $stepItems.on('click', function () {
        const target = parseInt($(this).data('step'), 10);
        if (target < currentStep) { goToStep(target); }
    });

    $('.next-btn').on('click', function () {
        const $activeStep = $steps.filter('.is-active');
        if (validateStep($activeStep)) {
            goToStep(currentStep + 1);
        } else {
            $activeStep.addClass('shake');
            setTimeout(() => $activeStep.removeClass('shake'), 300);
            const $firstBad = $activeStep.find('.is-invalid').first().find('input, select, textarea').first();
            if ($firstBad.length) { $firstBad.trigger('focus'); }
        }
    });
    $('.back-btn').on('click', () => goToStep(currentStep - 1));

    $form.on('keydown', 'input:not([type="file"])', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $steps.filter('.is-active').find('.next-btn, button[type="submit"]:not(:disabled)').first().trigger('click');
        }
    });

    // Jump from the error summary to its field.
    $(document).on('click', '.err-list a', function (e) {
        e.preventDefault();
        const field = $(this).data('field');
        const $t = $form.find('[name="' + field + '"]').first();
        if (!$t.length) { return; }
        const $s = $t.closest('.step');
        if ($s.length) { goToStep(parseInt($s.data('step'), 10)); }
        setTimeout(() => $t.trigger('focus'), 200);
    });

    // ---------- Validators ----------
    const V = {
        required: v => v !== '' && v != null,
        name:     v => /^[A-Za-z][A-Za-z .'\-]{2,59}$/.test(v),
        letters:  v => v === '' || /^[A-Za-z][A-Za-z \-]*$/.test(v),
        email:    v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) && v.length <= 120,
        mobile:   v => /^[6-9]\d{9}$/.test(v),
        pin:      v => /^[1-9]\d{5}$/.test(v),
        posInt:   v => /^[1-9]\d*$/.test(v),
        rollNo:   v => /^[A-Za-z0-9]{6,15}$/.test(v),
        length:   (v, min, max) => v.length >= min && v.length <= max
    };

    function validateStep($step) {
        clearAllErrors($step);
        let ok = true;
        const step = parseInt($step.data('step'), 10);
        function fail($f, msg) { ok = false; showError($f, msg); }

        // generic required check — but only for visible inputs
        $step.find('[required]').filter(':visible').each(function () {
            const $f = $(this);
            const v = ($f.val() || '').toString().trim();
            if ($f.attr('type') === 'radio') {
                const name = $f.attr('name');
                if (!$form.find('input[name="' + name + '"]:checked').length) {
                    fail($f, 'Please choose an option.');
                }
            } else if ($f.attr('type') === 'checkbox') {
                if (!$f.prop('checked')) { fail($f, 'This is required.'); }
            } else if ($f.attr('type') === 'file') {
                if (!$f[0].files.length) { fail($f, 'Please choose a file.'); }
            } else if (!V.required(v)) {
                fail($f, 'This field is required.');
            }
        });

        if (!ok) { return false; }

        if (step === 1) {
            const degree = $form.find('input[name="degree"]:checked').val();
            if (!degree) { fail(fieldByName('degree'), 'Please pick a degree.'); return false; }
            const b1 = fieldByName('branch1').val();
            const b2 = fieldByName('branch2').val();
            const b3 = fieldByName('branch3').val();
            if (!b1) { fail(fieldByName('branch1'), 'Please pick a primary branch.'); }
            if (b1 && b2 && b1 === b2) { fail(fieldByName('branch2'), '2nd choice must differ.'); }
            if (b3 && (b3 === b1 || b3 === b2)) { fail(fieldByName('branch3'), '3rd choice must differ.'); }

            if (!picked.collegeIds.length) {
                fail($('#college-list'), 'Please pick at least one college.');
            } else if (picked.collegeIds.length > 3) {
                fail($('#college-list'), 'You can choose at most 3 colleges.');
            }

            const quota = $form.find('input[name="quota"]:checked').val();
            if (!quota) { fail($('#quota-cards'), 'Please pick an admission quota.'); }
        }

        if (step === 2) {
            const $name = fieldByName('full_name');
            if (!V.name($name.val().trim())) {
                fail($name, 'Use letters, spaces, dots and apostrophes (3-60 chars).');
            }
            const $dob = fieldByName('dob');
            const age = computeAge($dob.val());
            if (age === null) { fail($dob, 'Enter a valid date of birth.'); }
            else if (age < 16 || age > 30) { fail($dob, 'Applicant age must be 16-30.'); }

            const $mt = fieldByName('mother_tongue');
            if (!V.letters($mt.val().trim())) { fail($mt, 'Letters and spaces only.'); }
        }

        if (step === 3) {
            const $email = fieldByName('email');
            if (!V.email($email.val().trim())) { fail($email, 'Enter a valid e-mail.'); }
            const $m = fieldByName('mobile');
            if (!V.mobile($m.val().trim())) { fail($m, 'Enter a 10-digit mobile number starting with 6, 7, 8 or 9.'); }
            const $alt = fieldByName('alt_mobile');
            const altVal = $alt.val().trim();
            if (altVal !== '' && !V.mobile(altVal)) { fail($alt, 'Enter a 10-digit mobile number starting with 6, 7, 8 or 9.'); }
            const $pin = fieldByName('pin');
            if (!V.pin($pin.val().trim())) { fail($pin, 'PIN code should be 6 digits.'); }
            const $pa = fieldByName('permanent_addr');
            if (!V.length($pa.val().trim(), 10, 200)) { fail($pa, '10-200 characters.'); }
            const $ca = fieldByName('current_addr');
            if (!V.length($ca.val().trim(), 10, 200)) { fail($ca, '10-200 characters.'); }
            const $city = fieldByName('city');
            if (!V.length($city.val().trim(), 2, 40)) { fail($city, '2-40 characters.'); }
        }

        if (step === 4) {
            [['father_name', "Father's name"], ['mother_name', "Mother's name"]].forEach(([n, l]) => {
                const $f = fieldByName(n);
                if (!V.name($f.val().trim())) { fail($f, l + ' format is invalid.'); }
            });
            const $gm = fieldByName('guardian_mobile');
            if (!V.mobile($gm.val().trim())) { fail($gm, 'Enter a 10-digit mobile number starting with 6-9.'); }
            const $fo = fieldByName('father_occupation');
            if (!V.length($fo.val().trim(), 2, 40)) { fail($fo, '2-40 characters.'); }
        }

        if (step === 5) {
            const $xp = fieldByName('x_percent');
            const xp = parseFloat($xp.val());
            if (isNaN(xp) || xp < 35 || xp > 100) { fail($xp, 'Must be between 35.00 and 100.00.'); }
            const xY = parseInt(fieldByName('x_year').val(), 10);
            const xiiY = parseInt(fieldByName('xii_year').val(), 10);
            if (!isNaN(xY) && !isNaN(xiiY) && xiiY < xY + 2) {
                fail(fieldByName('xii_year'), 'Must be at least two years after Class X.');
            }

            const degreeKey = $form.find('input[name="degree"]:checked').val();
            const degreeCfg = DEGREES[degreeKey] || {};
            if (degreeCfg.academic_block === 'pcm') {
                ['phy', 'chem', 'math'].forEach(p => {
                    const obt = parseFloat(fieldByName(p + '_obt').val());
                    const max = parseFloat(fieldByName(p + '_max').val());
                    if (isNaN(obt) || isNaN(max) || max <= 0 || obt < 0 || obt > max) {
                        fail(fieldByName(p + '_obt'), 'Obtained must be between 0 and the maximum.');
                    }
                });
            } else {
                const $xs = fieldByName('xii_stream');
                if (!$xs.val()) { fail($xs, 'Please pick a stream.'); }
                const $xpct = fieldByName('xii_percent');
                const v = parseFloat($xpct.val());
                if (isNaN(v) || v < 35 || v > 100) { fail($xpct, 'Must be between 35 and 100.'); }
            }

            if (degreeCfg.needs_grad) {
                ['grad_degree','grad_university','grad_college','grad_year'].forEach(n => {
                    const $f = fieldByName(n);
                    if (!($f.val() || '').trim()) { fail($f, 'This field is required.'); }
                });
                const $gp = fieldByName('grad_percent');
                const v = parseFloat($gp.val());
                if (isNaN(v) || v < 35 || v > 100) { fail($gp, 'Must be between 35 and 100.'); }
                if (degreeKey === 'MTECH') {
                    const $gb = fieldByName('grad_branch');
                    if (!($gb.val() || '').trim()) { fail($gb, 'Branch studied is required.'); }
                }
            }

            const exam = fieldByName('exam_name').val();
            if (!exam) { fail(fieldByName('exam_name'), 'Please pick an entrance exam.'); }
            if (exam && exam !== 'None') {
                const $roll = fieldByName('exam_roll');
                const $yr   = fieldByName('exam_year');
                const $sc   = fieldByName('exam_score');
                if (!V.rollNo($roll.val().trim())) { fail($roll, '6-15 letters or digits.'); }
                if (!$yr.val()) { fail($yr, 'Select a year.'); }
                if (!V.posInt($sc.val().trim())) { fail($sc, 'Positive whole number.'); }
            }
        }

        if (step === 6) {
            const $photo = fieldByName('photo');
            if ($photo[0].files.length) {
                const f = $photo[0].files[0];
                if (f.size > 1024 * 1024) { fail($photo, 'Photo must be at most 1 MB.'); }
                if (!/^image\/(jpeg|png)$/.test(f.type)) { fail($photo, 'Photo must be JPG or PNG.'); }
            }
            const $sig = fieldByName('signature');
            if ($sig[0].files.length) {
                const fs = $sig[0].files[0];
                if (fs.size > 512 * 1024) { fail($sig, 'Signature must be at most 500 KB.'); }
                if (!/^image\/(jpeg|png)$/.test(fs.type)) { fail($sig, 'Signature must be JPG or PNG.'); }
            }
            const $mc = fieldByName('markscard');
            if ($mc[0].files.length) {
                const fm = $mc[0].files[0];
                if (fm.size > 1.5 * 1024 * 1024) { fail($mc, 'Marks card must be at most 1.5 MB.'); }
                if (!/^(application\/pdf|image\/jpeg|image\/png)$/.test(fm.type)) {
                    fail($mc, 'Marks card must be PDF, JPG or PNG.');
                }
            }
            const $sop = fieldByName('sop');
            if (!V.length($sop.val().trim(), 50, 300)) { fail($sop, '50-300 characters.'); }
        }

        if (step === 7) {
            if (!$declaration.prop('checked')) { fail($declaration, 'Please accept the declaration.'); }
            const $cap = fieldByName('captcha');
            if (!/^\d+$/.test(($cap.val() || '').trim())) { fail($cap, 'Please enter a number.'); }
        }

        return ok;
    }

    // ---------- Degree → branch / quota / exam cascade ----------
    function onDegreeChange() {
        const key = $form.find('input[name="degree"]:checked').val();
        if (!key) {
            $('#branch-wrap').prop('hidden', true);
            return;
        }
        const cfg = DEGREES[key];
        $('#branch-wrap').prop('hidden', false);

        // Build branch selects.
        ['branch1', 'branch2', 'branch3'].forEach((name, idx) => {
            const $sel = $('#' + name);
            const placeholder = idx === 0 ? '— Select —' : '— Optional —';
            const current = $sel.val();
            $sel.empty().append($('<option>').val('').text(placeholder));
            cfg.branches.forEach(b => $sel.append($('<option>').val(b).text(b)));
            // If only one branch, auto-select on primary.
            if (idx === 0 && cfg.branches.length === 1) {
                $sel.val(cfg.branches[0]);
            } else if (current && cfg.branches.indexOf(current) >= 0) {
                $sel.val(current);
            }
        });

        // Build quota cards.
        const $q = $('#quota-cards').empty();
        cfg.quotas.forEach(qt => {
            $q.append(
                $('<label class="radio-card">').append(
                    $('<input type="radio" name="quota" required>').val(qt).prop('checked', (OLD.quota === qt)),
                    $('<span class="radio-card-inner">').append(
                        $('<span class="radio-card-title">').text(qt)
                    )
                )
            );
        });

        // Build exam options.
        const $ex = $('#exam_name').empty();
        $ex.append($('<option>').val('').text('— Select —'));
        cfg.exams.forEach(x => $ex.append($('<option>').val(x).text(x).prop('selected', OLD.exam_name === x)));

        // Academic blocks on step 5.
        $('#pcm-block').prop('hidden', cfg.academic_block !== 'pcm');
        $('#stream-block').prop('hidden', cfg.academic_block !== 'stream');
        $('#grad-block').prop('hidden', !cfg.needs_grad);
        $('#grad-branch-field').prop('hidden', key !== 'MTECH');
        $('#exam-block').prop('hidden', false);

        // Make hidden fields unrequired so they don't block navigation.
        if (cfg.academic_block === 'pcm') {
            $('#pcm-block').find('input').prop('required', true);
            $('#stream-block').find('input, select').prop('required', false);
        } else {
            $('#pcm-block').find('input').prop('required', false);
            $('#stream-block').find('input, select').prop('required', true);
        }
        $('#grad-block').find('input, select').prop('required', !!cfg.needs_grad);
        $('#grad-branch-field').find('input').prop('required', key === 'MTECH');

        refreshColleges();
        refreshBranchOptions();
        onExamChange();
    }

    $form.on('change', 'input[name="degree"]', function () {
        // Changing degree resets branch and college choices.
        if (picked.collegeIds.length) {
            toast('Branch and college choices were reset.');
        }
        picked.collegeIds = [];
        syncHiddenColleges();
        onDegreeChange();
    });

    // Cascading branch select visibility.
    function refreshBranchOptions() {
        const vals = {
            branch1: $('#branch1').val(),
            branch2: $('#branch2').val(),
            branch3: $('#branch3').val(),
        };
        $('.branch-select').each(function () {
            const $sel = $(this);
            const name = $sel.attr('name');
            const current = $sel.val();
            $sel.find('option').each(function () {
                const v = $(this).attr('value');
                if (!v) { return; }
                let hide = false;
                if (name === 'branch2' && v === vals.branch1) { hide = true; }
                if (name === 'branch3' && (v === vals.branch1 || v === vals.branch2)) { hide = true; }
                $(this).prop('disabled', hide && v !== current);
                $(this).toggle(!hide || v === current);
            });
        });
        refreshColleges(); // branches changed → recompute matching colleges.
    }
    $form.on('change', '.branch-select', refreshBranchOptions);

    // ---------- College picker ----------
    function selectedBranches() {
        return [$('#branch1').val(), $('#branch2').val(), $('#branch3').val()]
            .filter(Boolean);
    }

    function matchingColleges() {
        const key = $form.find('input[name="degree"]:checked').val();
        if (!key) { return []; }
        const branches = selectedBranches();
        return COLLEGES.filter(c => {
            if (!c.offers[key]) { return false; }
            if (branches.length && !c.offers[key].some(b => branches.includes(b))) { return false; }
            if (picked.cityFilter && c.city !== picked.cityFilter) { return false; }
            if (picked.searchText) {
                const q = picked.searchText.toLowerCase();
                if (!c.name.toLowerCase().includes(q) && !c.city.toLowerCase().includes(q)) {
                    return false;
                }
            }
            return true;
        });
    }

    function refreshColleges() {
        // Drop any selected college that no longer qualifies.
        const key = $form.find('input[name="degree"]:checked').val();
        const branches = selectedBranches();
        const stillValid = picked.collegeIds.filter(id => {
            const c = COLLEGES.find(x => x.id === id);
            if (!c || !c.offers[key]) { return false; }
            if (branches.length && !c.offers[key].some(b => branches.includes(b))) { return false; }
            return true;
        });
        if (stillValid.length !== picked.collegeIds.length) {
            picked.collegeIds = stillValid;
            syncHiddenColleges();
            toast('Some colleges were removed because they no longer offer your chosen branches.');
        }

        const list = matchingColleges();
        $('#match-count').text(list.length);
        $('#college-empty').prop('hidden', list.length !== 0);

        const $grid = $('#college-list').empty();
        list.forEach(c => {
            const isSel  = picked.collegeIds.includes(c.id);
            const canSel = isSel || picked.collegeIds.length < 3;
            const offeredHere = (c.offers[key] || []).filter(b => !branches.length || branches.includes(b));
            const feeStr = c.fee ? ('Sample fee ₹' + c.fee[0].toFixed(1) + '-' + c.fee[1].toFixed(1) + ' L / year') : '';

            const $card = $('<button type="button" class="college-card">')
                .toggleClass('is-selected', isSel)
                .toggleClass('is-disabled', !canSel)
                .attr('data-id', c.id)
                .attr('aria-pressed', isSel ? 'true' : 'false');

            if (!canSel) { $card.attr('title', 'You can choose up to 3 colleges.'); }

            $card.append(
                $('<span class="college-badge">').text(isSel ? (picked.collegeIds.indexOf(c.id) + 1) : ''),
                $('<span class="college-name">').text(c.name),
                $('<span class="college-meta">').append(
                    $('<span>').text(c.city),
                    $('<span class="dot">').text('•'),
                    $('<span>').text(c.type)
                ),
                $('<span class="college-offers">').html('<strong>Offers:</strong> ' + offeredHere.join(', ')),
                feeStr ? $('<span class="college-fee">').text(feeStr) : null,
                $('<span class="college-sample">').text('Sample')
            );
            $grid.append($card);
        });

        renderChoicesTray();
    }

    $(document).on('click', '.college-card', function () {
        const $c = $(this);
        if ($c.hasClass('is-disabled')) { toast('You can choose up to 3 colleges.'); return; }
        const id = $c.data('id');
        const i = picked.collegeIds.indexOf(id);
        if (i >= 0) {
            picked.collegeIds.splice(i, 1);
        } else {
            if (picked.collegeIds.length >= 3) { return; }
            picked.collegeIds.push(id);
        }
        syncHiddenColleges();
        refreshColleges();
    });

    function renderChoicesTray() {
        const $list = $('#choices-list').empty();
        if (!picked.collegeIds.length) {
            $list.append('<li class="choices-empty">No colleges picked yet.</li>');
            return;
        }
        picked.collegeIds.forEach((id, idx) => {
            const c = COLLEGES.find(x => x.id === id);
            if (!c) { return; }
            const $li = $('<li>').append(
                $('<span class="choice-num">').text(idx + 1),
                $('<span class="choice-name">').text(c.name + ' — ' + c.city),
                $('<span class="choice-actions">').append(
                    $('<button type="button" aria-label="Move up">').text('↑').prop('disabled', idx === 0).on('click', () => moveChoice(idx, -1)),
                    $('<button type="button" aria-label="Move down">').text('↓').prop('disabled', idx === picked.collegeIds.length - 1).on('click', () => moveChoice(idx, 1)),
                    $('<button type="button" aria-label="Remove">').text('✕').on('click', () => removeChoice(idx))
                )
            );
            $list.append($li);
        });
    }

    function moveChoice(i, delta) {
        const j = i + delta;
        if (j < 0 || j >= picked.collegeIds.length) { return; }
        [picked.collegeIds[i], picked.collegeIds[j]] = [picked.collegeIds[j], picked.collegeIds[i]];
        syncHiddenColleges();
        refreshColleges();
    }
    function removeChoice(i) {
        picked.collegeIds.splice(i, 1);
        syncHiddenColleges();
        refreshColleges();
    }

    function syncHiddenColleges() {
        const $h = $('#college-hidden-inputs').empty();
        picked.collegeIds.forEach(id => {
            $h.append($('<input type="hidden" name="college_ids[]">').val(id));
        });
    }

    $('#college-search').on('input', function () {
        picked.searchText = $(this).val().trim();
        refreshColleges();
    });
    $('#city-chips').on('click', '.chip', function () {
        $('#city-chips .chip').removeClass('is-on');
        $(this).addClass('is-on');
        picked.cityFilter = $(this).data('city');
        refreshColleges();
    });

    // ---------- Exam cascade ----------
    function onExamChange() {
        const v = $('#exam_name').val();
        $('#exam-details').prop('hidden', !v || v === 'None');
        $('#exam_roll, #exam_year, #exam_score').prop('required', v && v !== 'None');
    }
    $(document).on('change', '#exam_name', onExamChange);

    // ---------- Live age ----------
    function computeAge(iso) {
        if (!iso) { return null; }
        const d = new Date(iso + 'T00:00:00');
        if (isNaN(d.getTime())) { return null; }
        const today = new Date();
        if (d > today) { return null; }
        let age = today.getFullYear() - d.getFullYear();
        const m = today.getMonth() - d.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < d.getDate())) { age--; }
        return age;
    }
    $('#dob').on('change input', function () {
        const age = computeAge($(this).val());
        $('#age_out').text(age === null ? '' : 'Age: ' + age + ' years');
    }).trigger('change');

    // ---------- Address copy-and-lock ----------
    $('#same_as_permanent').on('change', function () {
        const $ca = $('#current_addr');
        if ($(this).is(':checked')) {
            $ca.val($('#permanent_addr').val()).prop('readonly', true);
        } else {
            $ca.prop('readonly', false);
        }
    });
    $('#permanent_addr').on('input', function () {
        if ($('#same_as_permanent').is(':checked')) { $('#current_addr').val($(this).val()); }
    });

    // ---------- Live PCM + warning ----------
    function updatePcm() {
        let o = 0, m = 0;
        ['phy', 'chem', 'math'].forEach(p => {
            const obt = parseFloat(fieldByName(p + '_obt').val());
            const max = parseFloat(fieldByName(p + '_max').val());
            if (!isNaN(obt)) { o += obt; }
            if (!isNaN(max)) { m += max; }
        });
        const pct = m > 0 ? (o / m) * 100 : 0;
        $('#pcm_total_out').text(o.toFixed(2) + ' / ' + m.toFixed(0));
        $('#pcm_pct_out').text('(' + pct.toFixed(2) + '%)');
        const $w = $('#pcm_warning');
        if (m > 0 && pct < 45) {
            $w.text('Your PCM total is under 45%. You can still apply, but eligibility may be affected.').prop('hidden', false);
        } else {
            $w.prop('hidden', true);
        }
    }
    $(document).on('input change', '#pcm-table input', updatePcm);

    // ---------- Photo preview ----------
    $('#photo').on('change', function () {
        const $preview = $('#photo_preview');
        const f = this.files[0];
        if (!f) { $preview.attr('hidden', true).attr('src', ''); return; }
        if (!/^image\/(jpeg|png)$/.test(f.type) || f.size > 1024 * 1024) {
            $preview.attr('hidden', true).attr('src', '');
            showError($(this), 'Invalid file. JPG/PNG, up to 1 MB.');
            return;
        }
        const reader = new FileReader();
        reader.onload = e => $preview.attr('src', e.target.result).attr('hidden', false);
        reader.readAsDataURL(f);
        clearError($(this));
    });

    // ---------- SOP character count ----------
    $('#sop').on('input', function () { $('#sop_count').text($(this).val().length); }).trigger('input');

    // ---------- Declaration enables submit ----------
    $declaration.on('change', function () {
        $submitBtn.prop('disabled', !$(this).prop('checked'));
        $('#submit-hint').text($(this).prop('checked') ? '' : 'Tick the declaration to enable Submit.');
    });

    // ---------- Validation on blur / re-validate on input after error ----------
    $form.on('blur', 'input, select, textarea', function () {
        const $f = $(this);
        if (!$f.is(':visible')) { return; }
        const $step = $f.closest('.step');
        if ($step.hasClass('is-active')) { validateStep($step); }
    });
    $form.on('input', '.is-invalid input, .is-invalid select, .is-invalid textarea', function () {
        const $step = $(this).closest('.step');
        if ($step.hasClass('is-active')) { validateStep($step); }
    });

    // ---------- Unsaved-changes guard ----------
    $form.on('input change', function () { formDirty = true; });
    window.addEventListener('beforeunload', function (e) {
        if (formDirty && !$form.data('submitting')) {
            e.preventDefault(); e.returnValue = '';
        }
    });

    // ---------- Final submit ----------
    $form.on('submit', function (e) {
        let allOk = true;
        for (let i = 1; i <= totalSteps; i++) {
            const $s = $steps.filter('[data-step="' + i + '"]');
            if (!validateStep($s)) { allOk = false; goToStep(i); break; }
        }
        if (!allOk) { e.preventDefault(); return; }
        $form.data('submitting', true);
        $submitBtn.prop('disabled', true).text('Submitting...');
    });

    // ---------- Review panel ----------
    function val(name) {
        const $f = $form.find('[name="' + name + '"]');
        if (!$f.length) { return ''; }
        if ($f.first().attr('type') === 'radio') {
            return ($form.find('input[name="' + name + '"]:checked').val() || '');
        }
        if ($f.first().attr('type') === 'checkbox' && $f.length > 1) {
            return $f.filter(':checked').map((_, el) => $(el).val()).get().join(', ');
        }
        return ($f.val() || '').toString();
    }

    function reviewRow(label, value) {
        if (value === '' || value == null) { value = '—'; }
        return '<dt>' + label + '</dt><dd>' + $('<div>').text(value).html() + '</dd>';
    }

    function section(title, step, rows) {
        return '<div class="review-section"><h4>' + title +
               ' <a href="#" data-goto="' + step + '">Edit</a></h4><dl>' +
               rows.map(r => reviewRow(r[0], r[1])).join('') + '</dl></div>';
    }

    function renderReview() {
        const $panel = $('#review-panel');
        let html = '';

        const degreeKey = val('degree');
        const degreeCfg = DEGREES[degreeKey] || {};
        const branches = [val('branch1'), val('branch2'), val('branch3')]
            .filter(Boolean).map((b, i) => (i + 1) + '. ' + b).join('  ');
        const collegeNames = picked.collegeIds.map((id, i) => {
            const c = COLLEGES.find(x => x.id === id);
            return (i + 1) + '. ' + (c ? c.name + ' (' + c.city + ')' : id);
        }).join('; ');

        html += section('Programme', 1, [
            ['Degree',   degreeCfg.full || degreeKey],
            ['Branches', branches],
            ['Colleges', collegeNames],
            ['Quota',    val('quota')]
        ]);

        html += section('Personal', 2, [
            ['Full name',     val('full_name')],
            ['Date of birth', val('dob')],
            ['Gender',        val('gender')],
            ['Blood group',   val('blood_group')],
            ['Nationality',   val('nationality')],
            ['Category',      val('category')],
            ['Mother tongue', val('mother_tongue')]
        ]);

        html += section('Contact', 3, [
            ['E-mail',             val('email')],
            ['Mobile',             val('mobile')],
            ['Alternate mobile',   val('alt_mobile')],
            ['Permanent address',  val('permanent_addr')],
            ['Current address',    val('current_addr')],
            ['City / State / PIN', val('city') + ', ' + val('state') + ' - ' + val('pin')]
        ]);

        html += section('Parent / guardian', 4, [
            ["Father's name",       val('father_name')],
            ["Father's occupation", val('father_occupation')],
            ["Mother's name",       val('mother_name')],
            ["Mother's occupation", val('mother_occupation')],
            ["Guardian's mobile",   val('guardian_mobile')],
            ['Annual family income', val('income')]
        ]);

        const acadRows = [
            ['Class X',   val('x_board') + ' / ' + val('x_school') + ' / ' + val('x_year') + ' / ' + val('x_percent') + '%'],
            ['Class XII', val('xii_board') + ' / ' + val('xii_college') + ' / ' + val('xii_year')]
        ];
        if (degreeCfg.academic_block === 'pcm') {
            let o = 0, m = 0;
            ['phy', 'chem', 'math'].forEach(p => {
                const obt = parseFloat(val(p + '_obt'));
                const max = parseFloat(val(p + '_max'));
                if (!isNaN(obt)) { o += obt; }
                if (!isNaN(max)) { m += max; }
            });
            const pct = m > 0 ? (o / m * 100).toFixed(2) : '0.00';
            acadRows.push(['Physics', val('phy_obt') + ' / ' + val('phy_max')]);
            acadRows.push(['Chemistry', val('chem_obt') + ' / ' + val('chem_max')]);
            acadRows.push(['Mathematics', val('math_obt') + ' / ' + val('math_max')]);
            acadRows.push(['PCM aggregate', o.toFixed(2) + ' / ' + m.toFixed(0) + '  (' + pct + '%)']);
        } else {
            acadRows.push(['Stream', val('xii_stream')]);
            acadRows.push(['XII %', val('xii_percent')]);
        }
        if (degreeCfg.needs_grad) {
            acadRows.push(['Graduation', val('grad_degree') + ' @ ' + val('grad_university') + ' (' + val('grad_year') + ')']);
            acadRows.push(['Graduation %', val('grad_percent')]);
            if (degreeKey === 'MTECH') { acadRows.push(['Branch studied', val('grad_branch')]); }
        }
        const exam = val('exam_name');
        if (exam && exam !== 'None') {
            acadRows.push(['Exam', exam + ' ' + val('exam_year')]);
            acadRows.push(['Roll / Score', val('exam_roll') + ' / ' + val('exam_score')]);
        }
        html += section('Academic', 5, acadRows);

        function fileLabel(id) {
            const f = $('#' + id)[0].files[0];
            return f ? (f.name + ' (' + (f.size / 1024).toFixed(1) + ' KB)') : 'Not uploaded';
        }
        html += section('Documents & additional', 6, [
            ['Passport photo',      fileLabel('photo')],
            ['Signature',           fileLabel('signature')],
            ['Marks card',          fileLabel('markscard')],
            ['Hostel required',     val('hostel')],
            ['Transport required',  val('transport')],
            ['Extra-curriculars',   val('extra_curriculars')],
            ['Statement of purpose', val('sop')],
            ['Heard about us via',  val('heard_from')]
        ]);

        $panel.html(html);
    }

    $('#review-panel').on('click', 'a[data-goto]', function (e) {
        e.preventDefault();
        goToStep(parseInt($(this).data('goto'), 10));
    });

    // ---------- Dark mode ----------
    const themeKey = 'cc-theme';
    function applyTheme(t) { document.documentElement.setAttribute('data-theme', t); }
    try {
        const saved = localStorage.getItem(themeKey);
        if (saved) { applyTheme(saved); }
    } catch (e) {}
    $('#theme-toggle').on('click', function () {
        const cur = document.documentElement.getAttribute('data-theme');
        const next = cur === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        try { localStorage.setItem(themeKey, next); } catch (e) {}
    });

    // ---------- Small shake animation ----------
    $('<style>').text('.shake{animation: shake 0.3s ease} @keyframes shake{10%,90%{transform:translateX(-1px)}20%,80%{transform:translateX(2px)}30%,50%,70%{transform:translateX(-4px)}40%,60%{transform:translateX(4px)}}').appendTo('head');

    // ---------- Init ----------
    // If a degree was sticky (failed submit), rebuild cascading UI from OLD.
    if (OLD.degree) {
        const $r = $form.find('input[name="degree"][value="' + OLD.degree + '"]');
        if ($r.length) { $r.prop('checked', true); }
    }
    onDegreeChange();
    syncHiddenColleges();
    goToStep(1);

})(jQuery);
