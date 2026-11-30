import $ from 'jquery';

$(function () {
    /* =========================================================
       Mobile sidebar
    ========================================================= */
    $('#sidebarToggle, #sidebarBackdrop').on('click', function () {
        $('#appSidebar').toggleClass('open');
        $('#sidebarBackdrop').toggleClass('show', $('#appSidebar').hasClass('open'));
    });

    /* =========================================================
       Sidebar profile photo (preview saved in this browser)
    ========================================================= */
    try {
        const saved = localStorage.getItem('salarite_photo');
        if (saved) $('.js-avatar').attr('src', saved);
    } catch (e) { /* storage blocked */ }

    $('#photoInput').on('change', function () {
        const file = this.files && this.files[0];
        if (!file || !file.type.startsWith('image/') || file.size > 2 * 1024 * 1024) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            $('.js-avatar').attr('src', ev.target.result);
            try { localStorage.setItem('salarite_photo', ev.target.result); } catch (e) { /* ignore */ }
        };
        reader.readAsDataURL(file);
    });

    // keep sidebar name in sync with the Full name field
    $(document).on('input', '#full_name', function () {
        $('#accountName').text($.trim(this.value) || 'Your name');
    });

    const $wiz = $('#wizard');
    if (!$wiz.length) return;

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') } });

    /* =========================================================
       Wizard: screen 1 (You) -> screen 2 (Work) -> screen 3 (Done)
    ========================================================= */
    let cur = 1;
    let busy = false;
    const HEADS = {
        1: ["Let's start with you", 'Only 4 details are needed. Everything else can wait.'],
        2: ['Your work', 'Helps us show jobs that fit you.'],
        3: ['Your profile is ready', 'You can apply to jobs right now. Add more to get better matches.'],
    };
    const ETA = { 1: 'About 1 min', 2: '30 seconds left', 3: 'All done' };
    const TIPS = {
        1: 'Upload your resume and we will fill most details for you.',
        2: 'Accurate work details help us match you with the right jobs.',
    };

    function go(n, scroll = true) {
        cur = n;
        $('.screen').removeClass('show').filter('#s' + n).addClass('show');
        $('.mini-step').each(function () {
            const step = +$(this).data('step');
            $(this).toggleClass('active', step === n).toggleClass('done', step < n)
                .attr('aria-current', step === n ? 'step' : null);
            $(this).find('.dot').html(step < n ? '<i class="bi bi-check-lg"></i>' : step);
        });
        $('#hero').attr('data-step', n);
        $('#heroTitle').text(HEADS[n][0]);
        $('#heroSub').text(HEADS[n][1]);
        $('#eta').html('<i class="bi bi-clock"></i> ' + ETA[n]);
        $('#wizardCard').toggleClass('d-none', n === 3);
        if (TIPS[n]) $('#tipText').text(TIPS[n]);
        $('#backBtn').css('visibility', n === 1 ? 'hidden' : 'visible');
        $('#skipBtn').toggle(n === 2);
        $('#nextBtn').html(n === 2
            ? 'Finish <i class="bi bi-check-lg"></i>'
            : 'Continue <i class="bi bi-arrow-right"></i>');
        if (scroll) window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function setBusy(state) {
        busy = state;
        $('#nextBtn, .btn-save-section').prop('disabled', state).toggleClass('is-loading', state);
    }

    /* small "saved" message */
    const $toast = $('<div class="save-toast" role="status" aria-live="polite"><i class="bi bi-check-circle-fill"></i><span></span></div>').appendTo('body');
    let toastTimer;
    function toast(text) {
        $toast.addClass('show').find('span').text(text);
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => $toast.removeClass('show'), 2200);
    }

    /* ---------- field messages ---------- */
    function messageFor(el) {
        const v = el.validity;
        if (v.valueMissing) return 'This field is required.';
        if (el.type === 'email') return 'Enter a valid email address.';
        if (el.id === 'phone' || el.id === 'whatsapp') return 'Enter a 10 digit number.';
        if (el.id === 'pincode') return 'Enter a 6 digit pincode.';
        return el.validationMessage;
    }

    function markField(el, valid) {
        $(el).toggleClass('is-invalid', !valid).attr('aria-invalid', !valid);
        $(el).siblings('.js-msg').remove();
        if (!valid && el.validity && !el.validity.valid) {
            $('<div class="invalid-feedback js-msg"></div>').text(messageFor(el)).insertAfter(el);
        }
    }

    /* ---------- validation (screens and modals) ---------- */
    function validateScope($scope) {
        let ok = true;

        $scope.find('input, select, textarea').filter(':not(:disabled)').filter(':visible').each(function () {
            const valid = this.checkValidity();
            markField(this, valid);
            if (!valid) ok = false;
        });

        $scope.find('.tag-input[data-required]:visible').each(function () {
            const empty = !$(this).find('input[type=hidden]').val();
            $(this).toggleClass('is-invalid', empty);
            if (empty) ok = false;
        });

        $scope.find('.employment-entry:visible').each(function () {
            const start = $(this).find('.start-date').val();
            const $end = $(this).find('.end-date');
            if (start && $end.val() && $end.val() < start) {
                $end.addClass('is-invalid');
                ok = false;
            }
        });

        $scope.find('.step-alert').remove();
        if (!ok) {
            $scope.prepend('<div class="alert alert-danger step-alert"><i class="bi bi-exclamation-circle me-2"></i>Please fill the highlighted fields.</div>');
            const el = $scope.find('.is-invalid:visible').get(0);
            if (el) {
                el.scrollIntoView({ block: 'center', behavior: 'smooth' });
                if (el.focus) el.focus({ preventScroll: true });
            }
        }
        return ok;
    }

    function showServerErrors($scope, xhr) {
        if (xhr.status !== 422) {
            $scope.find('.step-alert').remove();
            $scope.prepend('<div class="alert alert-danger step-alert">Something went wrong. Please try again.</div>');
            return;
        }
        const errors = (xhr.responseJSON && xhr.responseJSON.errors) || {};
        $scope.find('.step-alert').remove();
        let first = null;
        Object.keys(errors).forEach(function (key) {
            const name = key.replace(/\.(\w+)/g, '[$1]');
            $scope.find('[name="' + name + '"]').addClass('is-invalid');
            first = first || errors[key][0];
        });
        $scope.prepend($('<div class="alert alert-danger step-alert"></div>').text(first || 'Please check your details.'));
    }

    /* ---------- save + strength ---------- */
    function updateStrength(res) {
        if (typeof res.strength === 'number') {
            $('#pct').text(res.strength + '%');
            $('#ring').css('--p', res.strength);
        }
        if (Array.isArray(res.done)) {
            $('.boost-card').each(function () {
                const has = res.done.indexOf($(this).data('section')) !== -1;
                $(this).toggleClass('done', has);
                if (has) $(this).removeClass('review');
                $(this).find('.btn-add').html(has
                    ? '<i class="bi bi-pencil"></i> Edit'
                    : '<i class="bi bi-plus-lg"></i> Add now');
            });
            $('#doneCount').text($('.boost-card.done').length + ' of ' + $('.boost-card').length + ' completed');
        }
    }

    function post(url, data, $scope) {
        setBusy(true);
        return $.ajax({ url: url, method: 'POST', data: data })
            .done(updateStrength)
            .done(function () { toast('Saved'); })
            .fail(function (xhr) { showServerErrors($scope, xhr); })
            .always(function () { setBusy(false); });
    }

    // validate + auto-save each screen until we reach target
    function proceed(target) {
        if (busy || cur >= target) return;
        const $screen = $('#s' + cur);
        const $body = $screen.find('.screen-body');
        if (!validateScope($body)) return;
        post($screen.data('save'), $screen.find(':input:not(:disabled)').serialize(), $body).done(function () {
            go(cur + 1);
            proceed(target);
        });
    }

    $('#nextBtn').on('click', function () { proceed(cur + 1); });
    $('#backBtn, #doneBackBtn').on('click', function () { if (cur > 1) go(cur - 1); });

    // "Show me jobs" (set the URL in data-jobs on #nextBtn)
    $('#doneJobsBtn').on('click', function () {
        const url = $('#nextBtn').data('jobs');
        if (url && url !== '#') window.location.href = url;
    });
    $('#skipBtn').on('click', function (e) { e.preventDefault(); go(3); });

    $('#miniSteps').on('click', '.mini-step', function () {
        const target = +$(this).data('step');
        if (target <= cur) go(target);
        else proceed(target);
    });

    // Enter key = Continue (but not inside tag inputs / textareas)
    $wiz.on('keydown', '.screen input:not([type=file]):not(.tag-text)', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#nextBtn').trigger('click');
        }
    });

    // remove the error once the field is valid again
    $wiz.on('input change', '.is-invalid', function () {
        if (this.checkValidity && this.checkValidity()) markField(this, true);
        clearAlert(this);
    });

    // hide the red message box once nothing is left to fix
    function clearAlert(el) {
        const $body = $(el).closest('.screen-body, .modal-body');
        if (!$body.find('.is-invalid').length) $body.find('.step-alert').remove();
    }
    $(document).on('tags:change', '.tag-input', function () { clearAlert(this); });

    // check a filled field as soon as the user leaves it
    $wiz.on('focusout', 'input.form-control', function () {
        if (this.value) markField(this, this.checkValidity());
    });

    // number fields accept digits only; pasted "+91 98765 43210" keeps the last 10 digits
    $wiz.on('input', '#phone, #whatsapp, #pincode', function () {
        const clean = this.value.replace(/\D/g, '');
        if (clean !== this.value) this.value = clean;
    }).on('paste', '#phone, #whatsapp', function (e) {
        const text = (e.originalEvent.clipboardData || window.clipboardData).getData('text');
        const digits = text.replace(/\D/g, '').slice(-10);
        if (!digits) return;
        e.preventDefault();
        this.value = digits;
        $(this).trigger('input').trigger('change');
    });

    /* =========================================================
       Optional cards (modals): save each one by AJAX
    ========================================================= */
    $(document).on('click', '.btn-save-section', function () {
        const $m = $(this).closest('.modal');
        const $body = $m.find('.modal-body');
        if (busy || !validateScope($body)) return;
        post($m.data('save'), $body.find(':input:not(:disabled)').serialize(), $body).done(function () {
            $m.find('.autofilled').removeClass('autofilled');
            $m.find('[data-bs-dismiss="modal"]').first().trigger('click');
        });
    });

    /* =========================================================
       Chips (single select with hidden input) + suggestions
    ========================================================= */
    function setEnabled($scope, enabled) {
        $scope.toggle(enabled).find('input, select, textarea').prop('disabled', !enabled);
    }

    function applyWork() {
        const status = $('input[name=work_status]').val();
        const fresher = status === 'fresher';

        // interns see internship wording on the same fields
        $('#s2 .js-label').each(function () {
            const $l = $(this);
            if (!$l.data('default')) $l.data('default', $l.text());
            $l.text(status === 'intern' ? $l.data('intern') : $l.data('default'));
        });
        if (fresher) {
            $('#experience_years').val('0');
            $('#experience_months').val('0');
        }
        setEnabled($('.exp-only'), !fresher);
    }

    function setChip(name, value) {
        const $g = $('input[type=hidden][name="' + name + '"]').closest('.chip-group');
        $g.find('.chip').removeClass('on').filter(function () { return String($(this).data('value')) === String(value); }).addClass('on');
        $g.find('input[type=hidden]').val(value).trigger('change');
        syncChips();
    }

    /* chips work with the keyboard too */
    function syncChips() {
        $('.chip').each(function () {
            $(this).attr({ role: 'button', tabindex: 0, 'aria-pressed': $(this).hasClass('on') });
        });
    }
    $(document).on('keydown', '.chip', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
        }
    });

    $(document).on('click', '.chip-group .chip[data-value]', function () {
        const $g = $(this).closest('.chip-group');
        $g.find('.chip').removeClass('on');
        $(this).addClass('on');
        $g.find('input[type=hidden]').val($(this).data('value')).trigger('change');
        syncChips();
    });

    $(document).on('change', 'input[name=work_status]', applyWork);

    // suggested cities: click to add, click again to remove
    $(document).on('click', '.suggest-row .chip', function () {
        const $box = $('.tag-input').has('[name=preferred_location]');
        if ($(this).hasClass('on')) $box.trigger('tags:remove', [$(this).data('suggest')]);
        else $box.trigger('tags:set', [$(this).data('suggest'), { added: 0, silent: true }]);
    });

    function syncSuggestions() {
        const chosen = String($('[name=preferred_location]').val() || '').toLowerCase().split(',');
        $('.suggest-row .chip').each(function () {
            const city = String($(this).data('suggest'));
            const on = chosen.indexOf(city.toLowerCase()) !== -1;
            $(this).toggleClass('on', on).attr('aria-pressed', on)
                .empty().append($('<i></i>').addClass('bi me-1 ' + (on ? 'bi-check-lg' : 'bi-plus-lg')), document.createTextNode(city));
        });
    }
    $(document).on('tags:change', '.tag-input', syncSuggestions);

    /* =========================================================
       Previous employment (inside "More work details")
    ========================================================= */
    let nextIndex = $('#employmentList .employment-entry').length;

    function renumber() {
        const count = $('#employmentList .employment-entry').length;
        $('#employmentList .employment-entry').each(function (idx) {
            $(this).find('.entry-number').text('Company ' + (idx + 1));
            $(this).find('.remove-entry').prop('disabled', count <= 1);
        });
    }

    $('#addEmployment').on('click', function () {
        const html = $('#employmentTpl').html().replace(/__INDEX__/g, nextIndex++);
        $('#employmentList').append(html);
        renumber();
    });

    $(document).on('click', '.remove-entry', function () {
        $(this).closest('.employment-entry').remove();
        renumber();
    });

    $(document).on('change', '.current-job', function () {
        const $end = $(this).closest('.employment-entry').find('.end-date');
        $end.prop('disabled', this.checked);
        if (this.checked) $end.val('').removeClass('is-invalid');
    });

    /* =========================================================
       Tag inputs (cities, skills, languages, certificates)
    ========================================================= */
    $('.tag-input').each(function () {
        const $box = $(this);
        const $hid = $box.find('input[type=hidden]');
        const $txt = $box.find('.tag-text');
        let tags = ($hid.val() || '').split(',').map((s) => s.trim()).filter(Boolean);

        function render() {
            $box.find('.tag-chip').remove();
            tags.forEach(function (t, idx) {
                const $btn = $('<button type="button" aria-label="Remove">&times;</button>').on('click', function (e) {
                    e.stopPropagation();
                    tags.splice(idx, 1);
                    render();
                });
                $('<span class="tag-chip"></span>').text(t).append($btn).insertBefore($txt);
            });
            $hid.val(tags.join(','));
            if (tags.length) $box.removeClass('is-invalid');
            $box.trigger('tags:change');
        }

        function add(v) {
            v = (v || '').trim();
            if (v && !tags.some((t) => t.toLowerCase() === v.toLowerCase())) tags.push(v);
            $txt.val('');
            render();
        }

        $txt.on('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                add($txt.val().replace(/,$/, ''));
            } else if (e.key === 'Backspace' && !$txt.val() && tags.length) {
                tags.pop();
                render();
            }
        }).on('blur', function () {
            add($txt.val());
        });

        $box.on('tags:remove', function (e, value) {
            tags = tags.filter((t) => t.toLowerCase() !== String(value).toLowerCase());
            render();
        });

        // programmatic add: $box.trigger('tags:set', ['PHP,Laravel', ctx])
        $box.on('tags:set', function (e, str, ctx) {
            let added = 0;
            String(str || '').split(',').map((x) => x.trim()).filter(Boolean).forEach(function (t) {
                if (!tags.some((x) => x.toLowerCase() === t.toLowerCase())) {
                    tags.push(t);
                    added++;
                }
            });
            if (added) {
                if (!(ctx && ctx.silent)) $box.addClass('autofilled');
                if (ctx) ctx.added += 1;
            }
            render();
        });
        $txt.on('input', () => $box.removeClass('autofilled'));

        $box.on('click', () => $txt.trigger('focus'));
        render();
    });

    /* =========================================================
       Resume upload + autofill
    ========================================================= */
    const $resume = $('#resume');
    const $drop = $('#resumeDrop');

    function setStatus(type, text) {
        const $s = $('#autofillStatus').empty();
        if (!type) return;
        const cls = { loading: 'alert-info', success: 'alert-success', warn: 'alert-warning', error: 'alert-danger' }[type];
        const icon = { loading: '', success: 'bi-check-circle', warn: 'bi-info-circle', error: 'bi-exclamation-circle' }[type];
        const $a = $('<div class="alert mb-0 d-flex align-items-center"></div>').addClass(cls);
        $a.append(type === 'loading'
            ? '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>'
            : '<i class="bi ' + icon + ' me-2"></i>');
        $a.append($('<span></span>').text(text));
        $s.append($a);
    }

    /* ---------------------------------------------------------
       Remember what the resume filled, so a NEW resume can replace it.
       Values the user typed or changed by hand are never touched.
       (kept in sessionStorage so it also works after a page reload)
    --------------------------------------------------------- */
    const AUTO_KEY = 'salarite_autofill_v1';
    let auto = {};
    try { auto = JSON.parse(sessionStorage.getItem(AUTO_KEY) || '{}') || {}; } catch (e) { auto = {}; }
    function saveAuto() {
        try { sessionStorage.setItem(AUTO_KEY, JSON.stringify(auto)); } catch (e) { /* private mode: ignore */ }
    }

    // fill a field when it is empty, or when it still holds the value from the previous resume
    function put(target, value, zeroIsEmpty, track) {
        if (value === undefined || value === null || value === '') return 0;
        const $el = $(target).first();
        if (!$el.length || $el.prop('disabled')) return 0;
        const key = $el.attr('name');
        const cur = String($el.val() ?? '').trim();
        const fromOldResume = !!key && auto[key] !== undefined && auto[key] === cur;
        if (cur !== '' && !fromOldResume && !(zeroIsEmpty && cur === '0')) return 0;
        if ($el.is('select') && !$el.find('option').filter((_, o) => o.value === String(value)).length) return 0;
        $el.val(value).addClass('autofilled').trigger('change');
        if (key && track !== false) auto[key] = String($el.val() ?? '').trim();
        return 1;
    }

    // empty every field that an older resume filled and the user did not change
    function clearOldResume() {
        Object.keys(auto).forEach(function (key) {
            if (key.indexOf('tags:') === 0 || key === '__jobs') return;
            const $el = $('[name="' + key + '"]').first();
            if ($el.length && String($el.val() ?? '').trim() === auto[key]) {
                const noEmpty = $el.is('select') && !$el.find('option[value=""]').length;
                $el.val(noEmpty ? $el.find('option').first().val() : '').removeClass('autofilled').trigger('change');
            }
            delete auto[key];
        });
    }

    /* ---------- work history entries ---------- */
    function entrySig($e) {
        return ['company', 'role', 'location', 'start_date', 'end_date'].map(function (f) {
            return String($e.find('[name$="[' + f + ']"]').val() || '').trim();
        }).join('|') + '|' + ($e.find('.current-job').prop('checked') ? '1' : '0');
    }

    // remove the entries that an older resume added (and the user did not edit)
    function clearOldJobs() {
        const old = auto.__jobs || [];
        $('#employmentList .employment-entry').each(function () {
            const $e = $(this);
            if (old.indexOf(entrySig($e)) === -1) return;
            if ($('#employmentList .employment-entry').length > 1) {
                $e.remove();
            } else {
                $e.find('input.form-control').val('');
                $e.find('select').val('');
                $e.find('.current-job').prop('checked', false).trigger('change');
            }
        });
        auto.__jobs = [];
    }

    // first company entry that is still empty (adds a new one when all are used)
    function freeEntry() {
        let $e = $('#employmentList .employment-entry').filter(function () {
            return !String($(this).find('[name$="[company]"]').val() || '').trim();
        }).first();
        if (!$e.length) {
            $('#addEmployment').trigger('click');
            $e = $('#employmentList .employment-entry').last();
        }
        return $e;
    }

    /* ---------- tag boxes (skills, languages, certificates) ---------- */
    function applyTags(d, ctx) {
        ['key_skills', 'languages', 'certifications'].forEach(function (name) {
            const $box = $('.tag-input').has('[name="' + name + '"]');
            if (!$box.length) return;
            // take away the tags an older resume added, then add the new ones
            (auto['tags:' + name] || []).forEach(function (t) { $box.trigger('tags:remove', [t]); });
            auto['tags:' + name] = [];
            if (!d[name]) return;
            const have = String($box.find('input[type=hidden]').val() || '').toLowerCase().split(',').map(function (x) { return x.trim(); });
            const fresh = String(d[name]).split(',').map(function (x) { return x.trim(); })
                .filter(function (t) { return t && have.indexOf(t.toLowerCase()) === -1; });
            if (fresh.length) {
                $box.trigger('tags:set', [fresh.join(','), ctx]);
                auto['tags:' + name] = fresh;
            }
        });
    }

    function applyAutofill(d) {
        let n = 0;
        if (!d || !Object.keys(d).length) return 0;

        $('.boost-card').removeClass('review');

        if (d.work_status) setChip('work_status', d.work_status);

        // screen 1
        n += put('#full_name', d.full_name);
        n += put('#email', d.email);
        n += put('#phone', d.phone);
        n += put('#city', d.city);

        // screen 2 (current or last company)
        n += put('#experience_years', d.experience_years, true);
        n += put('#experience_months', d.experience_months, true);
        n += put('#company', d.company);
        n += put('#job_role', d.job_role);

        // personal card
        n += put('#linkedin', d.linkedin);
        n += put('#about', d.about);
        n += put('#dob', d.dob);
        n += put('#gender', d.gender);
        n += put('#marital_status', d.marital_status);
        n += put('#address_line1', d.address_line1);
        n += put('#address_line2', d.address_line2);
        n += put('#pincode', d.pincode);
        n += put('#state', d.state);

        // education card
        n += put('#hs_board', d.hs_board);
        n += put('#hs_medium', d.hs_medium);
        n += put('#hs_passing_year', d.hs_passing_year);
        ['ug', 'pg'].forEach(function (k) {
            const e = d[k] || {};
            ['course', 'specialization', 'university', 'start_year', 'pass_year'].forEach(function (f) {
                n += put('[name="' + k + '[' + f + ']"]', e[f]);
            });
        });

        // skills + certificates cards
        const ctx = { added: 0 };
        applyTags(d, ctx);
        n += ctx.added;

        // work history (current company first, with start date and "I currently work here")
        const sigs = [];
        (d.employment || []).forEach(function (job) {
            const $e = freeEntry();
            n += put($e.find('[name$="[company]"]'), job.company, false, false);
            n += put($e.find('[name$="[role]"]'), job.role, false, false);
            n += put($e.find('[name$="[location]"]'), job.location, false, false);
            n += put($e.find('[name$="[start_date]"]'), job.start_date, false, false);
            if (job.is_current) {
                $e.find('.current-job').prop('checked', true).trigger('change');
                n += 1;
            } else {
                n += put($e.find('[name$="[end_date]"]'), job.end_date, false, false);
            }
            sigs.push(entrySig($e));
        });
        auto.__jobs = sigs;
        renumber();

        // tell the user which optional cards were autofilled
        $('.modal').each(function () {
            if ($(this).find('.autofilled').length) {
                $('.boost-card[data-section="' + $(this).data('section') + '"]').addClass('review');
            }
        });

        saveAuto();
        return n;
    }

    let resumeRequestId = 0;
    function parseResume(file) {
        const requestId = ++resumeRequestId;
        const fd = new FormData();
        fd.append('resume', file);
        setStatus('loading', 'Reading your resume...');
        $('#resumeBtn').addClass('disabled');

        $.ajax({ url: $drop.data('url'), method: 'POST', data: fd, processData: false, contentType: false })
            .done(function (res) {
                if (requestId !== resumeRequestId) return;
                if (res.debug && window.console) console.log('[resume debug] text read from the file:', res.debug.text, '| parsed:', res.data);
                const n = applyAutofill(res.data || {});
                if (!n) return setStatus('warn', "We couldn't find details to fill. Please fill the form manually.");
                setStatus('success', 'Autofilled ' + n + ' details. Please check the highlighted fields. Extra details are waiting in the cards on the last screen.');
            })
            .fail(function (xhr) {
                if (requestId !== resumeRequestId) return;
                const j = xhr.responseJSON || {};
                const first = j.errors ? Object.values(j.errors)[0][0] : null;
                setStatus('error', first || j.message || 'Something went wrong. Please fill the form manually.');
            })
            .always(function () { if (requestId === resumeRequestId) $('#resumeBtn').removeClass('disabled'); });
    }

    function handleFile(file) {
        const $info = $('#resumeInfo');
        if (!file) return $info.addClass('d-none');
        if (!/\.(pdf|docx)$/i.test(file.name)) {
            $resume.val('');
            $info.addClass('d-none');
            return setStatus('error', 'Please upload a PDF or DOCX resume.');
        }
        if (file.size > 2 * 1024 * 1024) {
            $resume.val('');
            $info.addClass('d-none');
            return setStatus('error', 'Resume must be 2 MB or less.');
        }
        // Clear previous resume autofill before parsing the newly selected file.
        clearOldResume();
        clearOldJobs();
        ['key_skills', 'languages', 'certifications'].forEach(function (name) {
            const $box = $('.tag-input').has('[name="' + name + '"]');
            (auto['tags:' + name] || []).forEach(function (tag) { $box.trigger('tags:remove', [tag]); });
            auto['tags:' + name] = [];
        });
        saveAuto();
        $('.boost-card').removeClass('review');
        $info.removeClass('d-none').find('.file-name').text(file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)');
        parseResume(file);
    }

    $resume.on('change', function () { handleFile(this.files[0]); });
    $('#resumeRemove').on('click', function () {
        ++resumeRequestId;
        clearOldResume();
        clearOldJobs();
        $resume.val('');
        $('#resumeInfo').addClass('d-none');
        setStatus(null);
    });

    $drop.on('dragover dragenter', function (e) {
        e.preventDefault();
        $drop.addClass('dragover');
    }).on('dragleave drop', function (e) {
        e.preventDefault();
        $drop.removeClass('dragover');
    }).on('drop', function (e) {
        const files = e.originalEvent.dataTransfer.files;
        if (files.length) {
            $resume[0].files = files;
            handleFile(files[0]);
        }
    });

    // highlight goes away once the user edits the field
    $(document).on('input change', '.autofilled', function (e) {
        if (e.originalEvent) $(this).removeClass('autofilled');
    });

    // Reset every onboarding input, tag, dynamically added work entry and resume state.
    $('#resetFormBtn').on('click', function () {
        ++resumeRequestId; // ignore any in-flight resume response
        auto = {};
        try { sessionStorage.removeItem(AUTO_KEY); } catch (e) {}
        $('#resume').val('');
        $('#resumeInfo').addClass('d-none');
        $('#autofillStatus').empty();
        $('#employmentList .employment-entry').not(':first').remove();
        const $firstJob = $('#employmentList .employment-entry').first();
        $firstJob.find('input, select, textarea').val('').removeClass('autofilled is-invalid');
        $firstJob.find('.current-job').prop('checked', false).trigger('change');
        $('#employmentList .employment-entry').find('.js-msg').remove();
        renumber();
        $('input:not([type=file]):not([type=checkbox]):not([type=radio]), select, textarea').each(function () {
            if (this.type === 'hidden') {
                if ($(this).closest('.chip-group').length) this.value = '';
                else if ($(this).closest('.tag-input').length) this.value = '';
            } else if (this.tagName === 'SELECT') {
                this.selectedIndex = 0;
            } else {
                this.value = '';
            }
            $(this).removeClass('autofilled is-invalid').removeAttr('aria-invalid');
        });
        $('.tag-input').each(function () {
            const $box = $(this);
            const $hid = $box.find('input[type=hidden]');
            String($hid.val() || '').split(',').map(function (t) { return t.trim(); }).filter(Boolean).forEach(function (t) { $box.trigger('tags:remove', [t]); });
            $hid.val('');
            $box.find('.tag-text').val('');
            $box.removeClass('autofilled is-invalid');
            $box.trigger('tags:change');
        });
        $('input[type=checkbox], input[type=radio]').prop('checked', false).trigger('change');
        $('.chip-group .chip').removeClass('on');
        setChip('work_status', 'experienced');
        $('.boost-card').removeClass('review');
        $('.js-msg, .step-alert').remove();
        $('#accountName').text('Your name');
        $('#currently_employed').val('1');
        go(1);
        toast('Form reset successfully');
    });

    /* =========================================================
       Init
    ========================================================= */
    applyWork();
    renumber();
    syncChips();
    syncSuggestions();
    go(+$wiz.data('start') || 1, false);
});
