/*!
 * College Application Portal — client-side logic.
 *
 * Uses jQuery for the 7-step wizard, the review panel, show/hide of
 * conditional blocks, and inline validation. Uses vanilla JS for FileReader
 * (photo preview) and Date (live age).
 *
 * Viva note: every rule here is also enforced in PHP (includes/validate.php).
 * The browser does it for comfort and immediate feedback; the server does it
 * for correctness. The server is authoritative.
 */

(function ($) {
    'use strict';

    // ---- State ---------------------------------------------------------------
    var totalSteps     = 7;
    var currentStep    = 1;
    var formDirty      = false;
    var $form          = $('#app-form');
    var $steps         = $('.step');
    var $stepItems     = $('.step-item');
    var $progress      = $('#form-progress');
    var $submitBtn     = $('#submit-btn');
    var $declaration   = $('#declaration');

    // ---- Helpers -------------------------------------------------------------
    function fieldByName(name) {
        return $form.find('[name="' + name + '"]').first();
    }

    function showError($field, message) {
        var $wrap = $field.closest('.field, .radio-group, .checkbox-group');
        $wrap.addClass('is-invalid').removeClass('is-valid');
        var name = $field.attr('name') || $field.attr('id') || '';
        $form.find('.err[data-for="' + name + '"]').text(message);
    }

    function clearError($field) {
        var $wrap = $field.closest('.field, .radio-group, .checkbox-group');
        $wrap.removeClass('is-invalid').addClass('is-valid');
        var name = $field.attr('name') || $field.attr('id') || '';
        $form.find('.err[data-for="' + name + '"]').text('');
    }

    function clearAllErrors($scope) {
        $scope.find('.err').text('');
        $scope.find('.is-invalid').removeClass('is-invalid');
    }

    // ---- Wizard navigation ---------------------------------------------------
    function goToStep(n) {
        if (n < 1) { n = 1; }
        if (n > totalSteps) { n = totalSteps; }
        currentStep = n;
        $steps.removeClass('is-active');
        $steps.filter('[data-step="' + n + '"]').addClass('is-active');

        $stepItems.each(function () {
            var s = parseInt($(this).data('step'), 10);
            $(this).toggleClass('is-active', s === n)
                   .toggleClass('is-done', s < n);
        });

        $progress.val(n);

        if (n === 7) { renderReview(); }

        // Focus the first field of this step and scroll to top of card.
        $('html, body').animate({ scrollTop: $form.offset().top - 20 }, 180);
        var $first = $steps.filter('.is-active').find('input, select, textarea').filter(':visible').first();
        if ($first.length) { $first.trigger('focus'); }
    }

    $stepItems.on('click', function () {
        var target = parseInt($(this).data('step'), 10);
        // Only let the user jump BACK to a completed step freely; moving
        // forward must pass validation one step at a time.
        if (target < currentStep) {
            goToStep(target);
        }
    });

    $('.next-btn').on('click', function () {
        var $activeStep = $steps.filter('.is-active');
        if (validateStep($activeStep)) {
            goToStep(currentStep + 1);
        } else {
            $activeStep.addClass('shake');
            setTimeout(function () { $activeStep.removeClass('shake'); }, 300);
            var $firstBad = $activeStep.find('.is-invalid').first().find('input, select, textarea').first();
            if ($firstBad.length) { $firstBad.trigger('focus'); }
        }
    });

    $('.back-btn').on('click', function () { goToStep(currentStep - 1); });

    // Allow Enter on single-line inputs to act as Next (but not on textareas).
    $form.on('keydown', 'input:not([type="file"])', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $steps.filter('.is-active').find('.next-btn, button[type="submit"]:not(:disabled)').first().trigger('click');
        }
    });

    // ---- Individual field validators ----------------------------------------
    var V = {
        required: function (v)  { return v !== '' && v != null; },
        name:     function (v)  { return /^[A-Za-z][A-Za-z .'\-]{2,59}$/.test(v); },
        letters:  function (v)  { return v === '' || /^[A-Za-z][A-Za-z \-]*$/.test(v); },
        email:    function (v)  { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) && v.length <= 120; },
        mobile:   function (v)  { return /^[6-9]\d{9}$/.test(v); },
        pin:      function (v)  { return /^[1-9]\d{5}$/.test(v); },
        posInt:   function (v)  { return /^[1-9]\d*$/.test(v); },
        rollNo:   function (v)  { return /^[A-Za-z0-9]{6,15}$/.test(v); },
        length:   function (v, min, max) { return v.length >= min && v.length <= max; }
    };

    // Validate the currently visible step. Returns true on pass.
    function validateStep($step) {
        clearAllErrors($step);
        var ok = true;
        var step = parseInt($step.data('step'), 10);

        function fail($f, msg) { ok = false; showError($f, msg); }

        // Required native inputs/selects.
        $step.find('[required]').each(function () {
            var $f = $(this);
            var v = ($f.val() || '').toString().trim();
            if ($f.attr('type') === 'radio') {
                var name = $f.attr('name');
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

        // Field-specific rules by step.
        if (step === 1) {
            var b1 = fieldByName('branch1').val();
            var b2 = fieldByName('branch2').val();
            var b3 = fieldByName('branch3').val();
            if (b1 && b2 && b1 === b2) { fail(fieldByName('branch2'), '2nd preference must differ from 1st.'); }
            if (b3 && (b3 === b1 || b3 === b2)) {
                fail(fieldByName('branch3'), '3rd preference must differ from 1st and 2nd.');
            }
        }

        if (step === 2) {
            var $name = fieldByName('full_name');
            if (!V.name($name.val().trim())) {
                fail($name, 'Use letters, spaces, dots and apostrophes (3-60 chars).');
            }
            var $dob = fieldByName('dob');
            var age = computeAge($dob.val());
            if (age === null) {
                fail($dob, 'Enter a valid date of birth.');
            } else if (age < 16 || age > 30) {
                fail($dob, 'Applicant age must be between 16 and 30 years.');
            }
            var $mt = fieldByName('mother_tongue');
            if (!V.letters($mt.val().trim())) {
                fail($mt, 'Letters and spaces only.');
            }
        }

        if (step === 3) {
            var $email = fieldByName('email');
            if (!V.email($email.val().trim())) {
                fail($email, 'Enter a valid e-mail address.');
            }
            var $m = fieldByName('mobile');
            if (!V.mobile($m.val().trim())) {
                fail($m, 'Must be 10 digits, starting with 6-9.');
            }
            var $alt = fieldByName('alt_mobile');
            var altVal = $alt.val().trim();
            if (altVal !== '' && !V.mobile(altVal)) {
                fail($alt, 'Must be 10 digits, starting with 6-9.');
            }
            var $pin = fieldByName('pin');
            if (!V.pin($pin.val().trim())) {
                fail($pin, 'Must be 6 digits, cannot start with 0.');
            }
            var $pa = fieldByName('permanent_addr');
            if (!V.length($pa.val().trim(), 10, 200)) { fail($pa, '10-200 characters.'); }
            var $ca = fieldByName('current_addr');
            if (!V.length($ca.val().trim(), 10, 200)) { fail($ca, '10-200 characters.'); }
            var $city = fieldByName('city');
            if (!V.length($city.val().trim(), 2, 40)) { fail($city, '2-40 characters.'); }
        }

        if (step === 4) {
            [['father_name', "Father's name"],
             ['mother_name', "Mother's name"]].forEach(function (pair) {
                var $f = fieldByName(pair[0]);
                if (!V.name($f.val().trim())) {
                    fail($f, pair[1] + ' format is invalid.');
                }
            });
            var $gm = fieldByName('guardian_mobile');
            if (!V.mobile($gm.val().trim())) {
                fail($gm, 'Must be 10 digits, starting with 6-9.');
            }
            var $fo = fieldByName('father_occupation');
            if (!V.length($fo.val().trim(), 2, 40)) { fail($fo, '2-40 characters.'); }
        }

        if (step === 5) {
            var $xp = fieldByName('x_percent');
            var xp = parseFloat($xp.val());
            if (isNaN(xp) || xp < 35 || xp > 100) { fail($xp, 'Must be between 35.00 and 100.00.'); }

            var xY = parseInt(fieldByName('x_year').val(), 10);
            var xiiY = parseInt(fieldByName('xii_year').val(), 10);
            if (!isNaN(xY) && !isNaN(xiiY) && xiiY < xY + 2) {
                fail(fieldByName('xii_year'), 'Must be at least two years after Class X.');
            }

            // PCM subjects
            ['phy', 'chem', 'math'].forEach(function (p) {
                var obt = parseFloat(fieldByName(p + '_obt').val());
                var max = parseFloat(fieldByName(p + '_max').val());
                if (isNaN(obt) || isNaN(max) || max <= 0 || obt < 0 || obt > max) {
                    fail(fieldByName(p + '_obt'), 'Obtained must be between 0 and the maximum.');
                }
            });

            // Entrance exam (conditional).
            var quota = $form.find('input[name="quota"]:checked').val();
            if (quota === 'Government (KCET)' || quota === 'COMEDK') {
                var $roll = fieldByName('exam_roll');
                var $yr   = fieldByName('exam_year');
                var $sc   = fieldByName('exam_score');
                if (!V.rollNo($roll.val().trim())) {
                    fail($roll, '6-15 letters or digits.');
                }
                if (!$yr.val()) {
                    fail($yr, 'Select a year.');
                }
                if (!V.posInt($sc.val().trim())) {
                    fail($sc, 'Positive whole number.');
                }
            }
        }

        if (step === 6) {
            var $photo = fieldByName('photo');
            if ($photo[0].files.length) {
                var f = $photo[0].files[0];
                if (f.size > 1024 * 1024) { fail($photo, 'Photo must be at most 1 MB.'); }
                if (!/^image\/(jpeg|png)$/.test(f.type)) { fail($photo, 'Photo must be JPG or PNG.'); }
            }
            var $sig = fieldByName('signature');
            if ($sig[0].files.length) {
                var fs = $sig[0].files[0];
                if (fs.size > 512 * 1024) { fail($sig, 'Signature must be at most 500 KB.'); }
                if (!/^image\/(jpeg|png)$/.test(fs.type)) { fail($sig, 'Signature must be JPG or PNG.'); }
            }
            var $mc = fieldByName('markscard');
            if ($mc[0].files.length) {
                var fm = $mc[0].files[0];
                if (fm.size > 2 * 1024 * 1024) { fail($mc, 'Marks card must be at most 2 MB.'); }
                if (!/^(application\/pdf|image\/jpeg|image\/png)$/.test(fm.type)) {
                    fail($mc, 'Marks card must be PDF, JPG or PNG.');
                }
            }
            var $sop = fieldByName('sop');
            if (!V.length($sop.val().trim(), 50, 300)) { fail($sop, '50-300 characters.'); }
        }

        if (step === 7) {
            if (!$declaration.prop('checked')) {
                fail($declaration, 'Please accept the declaration.');
            }
            var $cap = fieldByName('captcha');
            if (!/^\d+$/.test(($cap.val() || '').trim())) {
                fail($cap, 'Please enter a number.');
            }
        }

        return ok;
    }

    // ---- Branch preferences: hide options already picked earlier ------------
    function refreshBranchOptions() {
        var picked = {
            branch1: fieldByName('branch1').val(),
            branch2: fieldByName('branch2').val(),
            branch3: fieldByName('branch3').val()
        };

        $('.branch-select').each(function () {
            var $sel = $(this);
            var name = $sel.attr('name');
            var current = $sel.val();
            $sel.find('option').each(function () {
                var v = $(this).attr('value');
                if (!v) { return; }
                var hide = false;
                if (name === 'branch2' && v === picked.branch1) { hide = true; }
                if (name === 'branch3' && (v === picked.branch1 || v === picked.branch2)) { hide = true; }
                $(this).prop('disabled', hide && v !== current).toggle(!hide || v === current);
            });
        });
    }
    $('.branch-select').on('change', refreshBranchOptions);
    refreshBranchOptions();

    // ---- Live age ----------------------------------------------------------
    function computeAge(iso) {
        if (!iso) { return null; }
        var d = new Date(iso + 'T00:00:00');
        if (isNaN(d.getTime())) { return null; }
        var today = new Date();
        if (d > today) { return null; }
        var age = today.getFullYear() - d.getFullYear();
        var m = today.getMonth() - d.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < d.getDate())) { age--; }
        return age;
    }
    $('#dob').on('change input', function () {
        var age = computeAge($(this).val());
        $('#age_out').text(age === null ? '' : 'Age: ' + age + ' years');
    }).trigger('change');

    // ---- Same-as-permanent address copy-and-lock ---------------------------
    $('#same_as_permanent').on('change', function () {
        var $ca = $('#current_addr');
        if ($(this).is(':checked')) {
            $ca.val($('#permanent_addr').val()).prop('readonly', true);
        } else {
            $ca.prop('readonly', false);
        }
    });
    $('#permanent_addr').on('input', function () {
        if ($('#same_as_permanent').is(':checked')) {
            $('#current_addr').val($(this).val());
        }
    });

    // ---- Entrance-exam block switches by quota -----------------------------
    function updateExamBlock() {
        var quota = $form.find('input[name="quota"]:checked').val() || '';
        var examName = window.APP_DATA.quotaToExam[quota] || '';
        $('#exam_name_display').val(examName);

        var show = (quota === 'Government (KCET)' || quota === 'COMEDK');
        $('#exam-block').stop(true, true).slideToggle(show ? 150 : 0);

        $('#exam_roll, #exam_year, #exam_score').prop('required', show);
        $('.exam-req').toggle(show);
    }
    $form.on('change', 'input[name="quota"]', updateExamBlock);
    updateExamBlock();

    // ---- Live PCM total + percentage + warning -----------------------------
    function updatePcm() {
        var o = 0, m = 0;
        ['phy', 'chem', 'math'].forEach(function (p) {
            var obt = parseFloat(fieldByName(p + '_obt').val());
            var max = parseFloat(fieldByName(p + '_max').val());
            if (!isNaN(obt)) { o += obt; }
            if (!isNaN(max)) { m += max; }
        });
        var pct = m > 0 ? (o / m) * 100 : 0;
        $('#pcm_total_out').text(o.toFixed(2) + ' / ' + m.toFixed(0));
        $('#pcm_pct_out').text('(' + pct.toFixed(2) + '%)');
        $('#pcm_warning').prop('hidden', !(m > 0 && pct < 45));
    }
    $('#pcm-table').on('input change', 'input', updatePcm);
    updatePcm();

    // ---- Photo preview -----------------------------------------------------
    $('#photo').on('change', function () {
        var $preview = $('#photo_preview');
        var f = this.files[0];
        if (!f) { $preview.attr('hidden', true).attr('src', ''); return; }
        if (!/^image\/(jpeg|png)$/.test(f.type) || f.size > 1024 * 1024) {
            $preview.attr('hidden', true).attr('src', '');
            showError($(this), 'Invalid file. JPG/PNG, up to 1 MB.');
            return;
        }
        var reader = new FileReader();
        reader.onload = function (e) {
            $preview.attr('src', e.target.result).attr('hidden', false);
        };
        reader.readAsDataURL(f);
        clearError($(this));
    });

    // ---- SOP character count ----------------------------------------------
    $('#sop').on('input', function () {
        $('#sop_count').text($(this).val().length);
    }).trigger('input');

    // ---- Declaration enables Submit ---------------------------------------
    $declaration.on('change', function () {
        $submitBtn.prop('disabled', !$(this).prop('checked'));
    });

    // ---- Inline validation on blur ----------------------------------------
    $form.on('blur', 'input, select, textarea', function () {
        var $f = $(this);
        if (!$f.is(':visible')) { return; }
        // Re-validating the whole step on every blur keeps things simple and
        // keeps cross-field rules (branches, XII year) honest.
        var $step = $f.closest('.step');
        if ($step.hasClass('is-active')) { validateStep($step); }
    });

    // ---- Dirty-form guard --------------------------------------------------
    $form.on('input change', function () { formDirty = true; });
    window.addEventListener('beforeunload', function (e) {
        if (formDirty && !$form.data('submitting')) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // ---- Final submit ------------------------------------------------------
    $form.on('submit', function (e) {
        // Validate every step before letting it go through.
        var allOk = true;
        for (var i = 1; i <= totalSteps; i++) {
            var $s = $steps.filter('[data-step="' + i + '"]');
            if (!validateStep($s)) {
                allOk = false;
                goToStep(i);
                break;
            }
        }
        if (!allOk) {
            e.preventDefault();
            return;
        }
        $form.data('submitting', true);
        $submitBtn.prop('disabled', true).text('Submitting...');
    });

    // ---- Review panel ------------------------------------------------------
    function reviewRow(label, value) {
        if (value === '' || value == null) { value = '-'; }
        return '<dt>' + label + '</dt><dd>' + $('<div>').text(value).html() + '</dd>';
    }

    function val(name) {
        var $f = $form.find('[name="' + name + '"]');
        if (!$f.length) { return ''; }
        if ($f.first().attr('type') === 'radio') {
            return ($form.find('input[name="' + name + '"]:checked').val() || '');
        }
        if ($f.first().attr('type') === 'checkbox' && $f.length > 1) {
            var out = [];
            $f.each(function () { if ($(this).prop('checked')) { out.push($(this).val()); } });
            return out.join(', ');
        }
        return ($f.val() || '').toString();
    }

    function renderReview() {
        var $panel = $('#review-panel');
        var html = '';

        function section(title, step, rows) {
            html += '<div class="review-section"><h4>' + title +
                    ' <a href="#" data-goto="' + step + '">Edit</a></h4><dl>';
            rows.forEach(function (r) { html += reviewRow(r[0], r[1]); });
            html += '</dl></div>';
        }

        var branches = [val('branch1'), val('branch2'), val('branch3')]
            .filter(function (x) { return x; }).map(function (x, i) { return (i + 1) + '. ' + x; }).join('  ');

        section('Programme', 1, [
            ['Institute',       val('institute')],
            ['Programme',       val('programme')],
            ['Branches',        branches],
            ['Admission quota', val('quota')]
        ]);

        section('Personal', 2, [
            ['Full name',     val('full_name')],
            ['Date of birth', val('dob')],
            ['Gender',        val('gender')],
            ['Blood group',   val('blood_group')],
            ['Nationality',   val('nationality')],
            ['Category',      val('category')],
            ['Mother tongue', val('mother_tongue')]
        ]);

        section('Contact', 3, [
            ['E-mail',             val('email')],
            ['Mobile',             val('mobile')],
            ['Alternate mobile',   val('alt_mobile')],
            ['Permanent address',  val('permanent_addr')],
            ['Current address',    val('current_addr')],
            ['City / State / PIN', val('city') + ', ' + val('state') + ' - ' + val('pin')]
        ]);

        section('Parent / guardian', 4, [
            ["Father's name",       val('father_name')],
            ["Father's occupation", val('father_occupation')],
            ["Mother's name",       val('mother_name')],
            ["Mother's occupation", val('mother_occupation')],
            ["Guardian's mobile",   val('guardian_mobile')],
            ['Annual family income', val('income')]
        ]);

        var o = 0, m = 0;
        ['phy', 'chem', 'math'].forEach(function (p) {
            var obt = parseFloat(val(p + '_obt'));
            var max = parseFloat(val(p + '_max'));
            if (!isNaN(obt)) { o += obt; }
            if (!isNaN(max)) { m += max; }
        });
        var pct = m > 0 ? (o / m * 100).toFixed(2) : '0.00';

        var examRows = [];
        var quota = val('quota');
        if (quota === 'Government (KCET)' || quota === 'COMEDK') {
            examRows = [
                ['Exam',   window.APP_DATA.quotaToExam[quota] || ''],
                ['Roll',   val('exam_roll')],
                ['Year',   val('exam_year')],
                ['Score',  val('exam_score')]
            ];
        }

        section('Academic', 5, [
            ['Class X',   val('x_board') + ' / ' + val('x_school') + ' / ' + val('x_year') + ' / ' + val('x_percent') + '%'],
            ['Class XII', val('xii_board') + ' / ' + val('xii_college') + ' / ' + val('xii_year')],
            ['Physics',   val('phy_obt')   + ' / ' + val('phy_max')],
            ['Chemistry', val('chem_obt')  + ' / ' + val('chem_max')],
            ['Mathematics', val('math_obt')+ ' / ' + val('math_max')],
            ['PCM aggregate', o.toFixed(2) + ' / ' + m.toFixed(0) + '  (' + pct + '%)']
        ].concat(examRows));

        var photoInfo = $('#photo')[0].files.length
            ? $('#photo')[0].files[0].name + ' (' + ($('#photo')[0].files[0].size / 1024).toFixed(1) + ' KB)'
            : 'Not uploaded';
        var sigInfo = $('#signature')[0].files.length
            ? $('#signature')[0].files[0].name + ' (' + ($('#signature')[0].files[0].size / 1024).toFixed(1) + ' KB)'
            : 'Not uploaded';
        var mcInfo = $('#markscard')[0].files.length
            ? $('#markscard')[0].files[0].name + ' (' + ($('#markscard')[0].files[0].size / 1024).toFixed(1) + ' KB)'
            : 'Not uploaded';

        section('Documents & additional', 6, [
            ['Passport photo',      photoInfo],
            ['Signature',           sigInfo],
            ['Marks card',          mcInfo],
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

    // ---- A little shake animation when Next is blocked ---------------------
    $('<style>')
        .text('.shake{animation: shake 0.3s ease} @keyframes shake{10%,90%{transform:translateX(-1px)}20%,80%{transform:translateX(2px)}30%,50%,70%{transform:translateX(-4px)}40%,60%{transform:translateX(4px)}}')
        .appendTo('head');

    // Initialise step 1
    goToStep(1);

})(jQuery);
