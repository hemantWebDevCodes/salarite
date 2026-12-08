// Employer pages ki apni JS (candidate ki custom.js yahan load nahi hoti)
import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap/dist/js/bootstrap.bundle.min.js';

/* Dashboard: menu on phone / tablet, sort + filter */
$(function () {
    const $sidebar = $('#empSidebar');
    if (!$sidebar.length) return;

    function menu(open) {
        $sidebar.toggleClass('open', open);
        $('#empBackdrop').toggleClass('show', open);
        $('#empMenu').attr('aria-expanded', open);
    }

    $('#empMenu').on('click', () => menu(!$sidebar.hasClass('open')));
    $('#empBackdrop').on('click', () => menu(false));
    $(document).on('keydown', (e) => { if (e.key === 'Escape') menu(false); });

    // sort and job type apply as soon as they are changed
    $(document).on('change', '.js-auto-submit', function () { this.form.submit(); });
});

/* Job cards: "Copy job link" in the three dots menu */
$(function () {
    $(document).on('click', '.js-copy-link', function (e) {
        e.preventDefault();
        const $btn = $(this);
        const $label = $btn.find('span');
        const text = $label.text();
        const url = new URL($btn.data('url') || '#', window.location.href).href;

        const done = function () {
            $btn.addClass('copied');
            $label.text('Link copied');
            setTimeout(function () { $btn.removeClass('copied'); $label.text(text); }, 1600);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(done, done);
        } else {
            // plain http (local): fall back to a hidden input
            const $tmp = $('<input>').val(url).css({ position: 'fixed', opacity: 0 }).appendTo('body');
            $tmp[0].select();
            try { document.execCommand('copy'); } catch (err) { /* ignore */ }
            $tmp.remove();
            done();
        }
    });
});

/* Registration */
$(function () {
    const $page = $('#employer');
    if (!$page.length) return;

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') } });

    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const GSTIN = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/;
    const MAX_SIZE = 2 * 1024 * 1024;

    let cur = Number($page.data('start')) || 1;
    let busy = false;
    let submitted = $('#submittedCard').hasClass('show');
    const done = new Set(String($page.attr('data-done') || '').split(',').filter(Boolean).map(Number));

    /* =========================================================
       Steps
    ========================================================= */
    // a step opens only when every step before it is saved
    function canOpen(n) {
        for (let i = 1; i < n; i++) if (!done.has(i)) return false;
        return true;
    }

    function paintSteps() {
        $('.emp-steps li').each(function () {
            const n = Number($(this).data('step'));
            const active = !submitted && n === cur;
            const complete = done.has(n);
            $(this).toggleClass('active', active).toggleClass('done', complete);
            $(this).find('.emp-dot .bi').attr('class', 'bi ' + (complete && !active ? 'bi-check-lg' : $(this).data('icon')));
            $(this).find('.emp-step')
                .prop('disabled', submitted || !canOpen(n))
                .attr('aria-current', active ? 'step' : null);
        });
        $('#stepCount').text(submitted ? 'Submitted' : 'Step ' + cur + ' of 3');
        $('#stepBar').css('width', (submitted ? 100 : Math.round(done.size / 3 * 100)) + '%');
    }

    function go(n) {
        cur = n;
        $('.emp-screen').removeClass('show').filter('[data-step="' + n + '"]').addClass('show');
        paintSteps();
        window.scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' });
    }

    $('.emp-steps').on('click', '.emp-step', function () {
        const n = Number($(this).closest('li').data('step'));
        if (!busy && !submitted && canOpen(n)) go(n);
    });
    $('.emp-back').on('click', function () { if (!busy && cur > 1) go(cur - 1); });

    /* =========================================================
       Field states
    ========================================================= */
    function refreshFilled() {
        $('.emp-screen .field').each(function () {
            const $input = $(this).find('input.form-control');
            const el = $input.get(0);
            $(this).toggleClass('field-filled', !!el && el.value.trim() !== '' && el.checkValidity() &&
                (el.id !== 'gst_number' || GSTIN.test(el.value.toUpperCase())));
        });
    }

    function messageFor(el) {
        if (el.validity.valueMissing) return 'This field is required.';
        if (el.type === 'email') return 'Enter a valid email address.';
        if (el.id === 'phone') return 'Enter a 10 digit mobile number.';
        return el.validationMessage;
    }

    function markField(el, valid, message) {
        const $el = $(el);
        const $field = $el.closest('.field');
        $el.toggleClass('is-invalid', !valid).attr('aria-invalid', !valid);
        $field.find('.js-error').remove();
        if (!valid && message) $('<p class="emp-msg error js-error"></p>').text(message).appendTo($field);
    }

    function showAlert($form, text) {
        const $alert = $form.find('.emp-alert');
        if (!text) return $alert.prop('hidden', true).empty();
        $alert.empty().append('<i class="bi bi-exclamation-circle"></i>', $('<span></span>').text(text)).prop('hidden', false);
    }

    // digits only; a pasted "+91 98765 43210" becomes 9876543210
    $('#phone').on('input', function () {
        let digits = this.value.replace(/\D/g, '');
        if (digits.length === 12 && digits.startsWith('91')) digits = digits.slice(2);
        this.value = digits.slice(0, 10);
    });
    $('#pan_number, #tan_number').on('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });

    $page.on('input change', '.emp-screen .form-control', function () {
        if ($(this).hasClass('is-invalid') && this.checkValidity()) markField(this, true);
        refreshFilled();
        paintPreview();
    });

    /* =========================================================
       GST / PAN
    ========================================================= */
    let verified = $('#gstFields').hasClass('show') ? $('#gst_number').val() : '';

    function regType() { return $('[name=reg_type]:checked').val(); }

    $('[name=reg_type]').on('change', function () {
        $('.emp-panel').removeClass('show').filter('[data-panel="' + this.value + '"]').addClass('show');
        showAlert($(this).closest('form'));
        paintPreview();
    });

    function gstMessage(text, type) {
        $('#gstMsg').removeClass('error ok').addClass(type || '').text(text);
    }

    function resetGst() {
        verified = '';
        $('#gstFields').removeClass('show').find('input').val('');
        $('#verifyGst').removeClass('is-verified').prop('disabled', false).text('Verify');
        gstMessage('15 characters, as printed on your GST certificate.');
        paintPreview();
    }

    $('#gst_number').on('input', function () {
        const value = this.value.toUpperCase().replace(/[^0-9A-Z]/g, '').slice(0, 15);
        if (value !== this.value) this.value = value;
        if (verified && value !== verified) resetGst();
        markField(this, true);
    }).on('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#verifyGst').trigger('click');
        }
    });

    $('#gstChange').on('click', function () {
        resetGst();
        $('#gst_number').trigger('focus').trigger('select');
    });

    $('#verifyGst').on('click', function () {
        const $button = $(this);
        const $input = $('#gst_number');
        const value = $input.val().toUpperCase();
        if (busy) return;
        if (!GSTIN.test(value)) {
            gstMessage('Enter a valid 15 character GST number.', 'error');
            $input.addClass('is-invalid').trigger('focus');
            replay($input, 'shake');
            return;
        }
        busy = true;
        $button.prop('disabled', true).addClass('is-loading').text('Checking');
        $input.prop('readonly', true);
        gstMessage('Checking your GST number...');

        $.ajax({ url: $button.data('url'), method: 'POST', data: { gst_number: value } })
            .done(function (res) {
                verified = value;
                $('#gstFields').find('input[name]').each(function () {
                    const key = this.name;
                    $(this).val(res[key] || '');
                });
                $('#gstFields').addClass('show');
                $button.addClass('is-verified').html('<i class="bi bi-check-lg"></i> Verified');
                gstMessage('GST number verified.', 'ok');
                showAlert($input.closest('form'));
                paintPreview();
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON || {};
                const first = res.errors && Object.values(res.errors)[0];
                gstMessage((first && first[0]) || res.message || 'Could not verify. Please try again.', 'error');
                $button.prop('disabled', false).text('Verify');
            })
            .always(function () {
                busy = false;
                $button.removeClass('is-loading');
                $input.prop('readonly', false);
            });
    });

    /* =========================================================
       Upload boxes (PAN card and logo)
    ========================================================= */
    function replay($el, cls) {
        $el.removeClass(cls);
        $el.each(function () { void this.offsetWidth; });
        $el.addClass(cls);
    }

    function uploadError($box, text) {
        $box.toggleClass('invalid', !!text).find('.emp-msg').toggleClass('error', !!text).text(text || '');
        if (text) replay($box, 'shake');
    }

    function clearUpload($box) {
        $box.removeClass('has-file').attr('data-saved', '').find('input[type=file]').val('');
        const isLogo = $box.hasClass('emp-upload-logo');
        $box.find('.emp-thumb').html('<i class="bi ' + (isLogo ? 'bi-image' : 'bi-file-earmark-text') + '"></i>');
        if (isLogo) $('#pvLogo').html('<img src="' + $('#pvLogo').data('default') + '" alt="Company logo">');
        paintPreview();
    }

    function sizeText(bytes) {
        return bytes < 1024 * 1024 ? Math.max(1, Math.round(bytes / 1024)) + ' KB' : (bytes / 1048576).toFixed(1) + ' MB';
    }

    $('.emp-upload input[type=file]').on('change', function () {
        const $box = $(this).closest('.emp-upload');
        const file = this.files && this.files[0];
        if (!file) return clearUpload($box);

        const types = String($box.data('types')).split(',');
        const ext = file.name.split('.').pop().toLowerCase();
        if (types.indexOf(ext) === -1 || file.size > MAX_SIZE) {
            const message = file.size > MAX_SIZE ? 'The file is larger than 2 MB.' : 'This file type is not allowed.';
            clearUpload($box);
            return uploadError($box, message);
        }

        uploadError($box, '');
        $box.addClass('has-file').find('.emp-file-name').text(file.name);
        $box.find('.emp-file-size').text(sizeText(file.size));

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const $img = $('<img alt="">').attr('src', e.target.result);
                $box.find('.emp-thumb').empty().append($img);
                if ($box.hasClass('emp-upload-logo')) $('#pvLogo').empty().append($img.clone().attr('alt', 'Company logo'));
            };
            reader.readAsDataURL(file);
        } else {
            $box.find('.emp-thumb').html('<i class="bi bi-file-earmark-pdf"></i>');
        }
        paintPreview();
    });

    $('.emp-file-remove').on('click', function () {
        const $box = $(this).closest('.emp-upload');
        clearUpload($box);
        $box.find('input[type=file]').trigger('focus');
    });

    $('.emp-upload')
        .on('dragover dragenter', function (e) { e.preventDefault(); $(this).addClass('over'); })
        .on('dragleave drop', function (e) { e.preventDefault(); $(this).removeClass('over'); })
        .on('drop', function (e) {
            const files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
            if (!files || !files.length) return;
            const input = $(this).find('input[type=file]').get(0);
            input.files = files;
            $(input).trigger('change');
        });

    // a file dropped just outside the box must not replace the page
    $(document).on('dragover drop', function (e) { e.preventDefault(); });

    function hasFile($box) {
        const input = $box.find('input[type=file]').get(0);
        return !!(input.files && input.files.length) || !!$box.attr('data-saved');
    }

    /* =========================================================
       Company preview (left side)
    ========================================================= */
    function setLine(id, value, empty) {
        $(id).text(value || empty).closest('li').toggleClass('filled', !!value);
    }

    function paintPreview() {
        const gstOn = regType() === 'gst' && !!verified;
        const gst = (key) => (gstOn ? $.trim($('#' + key).val() || '') : '');
        const address = [gst('address_line1'), gst('address_line2')].filter(Boolean).join(', ');
        const panOn = regType() === 'pan' && !!$.trim($('#pan_number').val());

        $('#pvName').text(gst('trade_name') || $.trim($('#company_name').val()) || 'Your company name');
        $('#pvStatus').attr('class', 'emp-status' + (gstOn ? ' ok' : panOn ? ' info' : ''))
            .text(gstOn ? 'GST verified' : panOn ? 'PAN added' : 'Not verified yet');
        setLine('#pvAddress', address || [$('#locality').val(), $('#city').val(), $('#pincode').val()].filter(Boolean).join(', '), regType() === 'gst' ? 'Address comes from GST' : 'Address not added');
        setLine('#pvEmail', $.trim($('#email').val()), 'Official email');
        setLine('#pvPhone', $.trim($('#phone').val()), 'Mobile number');
    }

    /* =========================================================
       Save each step
    ========================================================= */
    function validate($form, step) {
        let ok = true;

        const $activeFields = step === 2 ? $form.find('.emp-panel.show') : $form;
        $activeFields.find('input.form-control[required], select.form-select[required]').each(function () {
            const valid = this.checkValidity() && String(this.value || '').trim() !== '';
            markField(this, valid, valid ? '' : (String(this.value || '').trim() === '' ? 'This field is required.' : messageFor(this)));
            if (!valid) ok = false;
        });

        if (step === 2) {
            if (regType() === 'gst') {
                if (!verified || verified !== $('#gst_number').val()) {
                    ok = false;
                    $('#gst_number').addClass('is-invalid');
                    gstMessage('Please verify your GST number first.', 'error');
                }
            } else {
                const pan = String($('#pan_number').val() || '').toUpperCase();
                $('#pan_number').val(pan);
                if (!/^[A-Z]{5}[0-9]{4}[A-Z]$/.test(pan)) {
                    ok = false;
                    markField($('#pan_number').get(0), false, 'Enter a valid PAN number (e.g. ABCDE1234F).');
                }
                const $panBox = $form.find('.emp-upload-pan');
                if ($panBox.length && !hasFile($panBox)) {
                    ok = false;
                    uploadError($panBox, 'Please upload your PAN card.');
                }
            }
        }

        if (step === 3) {
            const $box = $form.find('.emp-upload');
            if (!hasFile($box)) { ok = false; uploadError($box, 'Please upload your company logo.'); }
            const agreed = $('#terms').is(':checked');
            $('.emp-terms').toggleClass('invalid', !agreed);
            if (!agreed) { ok = false; replay($('.emp-terms'), 'shake'); }
        }

        if (!ok) {
            replay($form.find('.is-invalid'), 'shake');
            showAlert($form, 'Please complete the highlighted fields.');
            $form.find('.is-invalid, .invalid input').first().trigger('focus');
        }
        return ok;
    }

    $('#terms').on('change', function () { if (this.checked) $('.emp-terms').removeClass('invalid'); });

    // the red message goes away as soon as the user starts correcting the form
    $('.emp-screen').on('input change', 'input', function () { showAlert($(this).closest('form')); });

    $('.emp-screen').on('submit', function (e) {
        e.preventDefault();
        const form = this;
        const $form = $(form);
        const step = Number($form.data('step'));
        if (busy) return;
        showAlert($form);
        if (!validate($form, step)) return;

        const data = new FormData(form);
        const $next = $form.find('.emp-next');
        busy = true;
        $next.prop('disabled', true).addClass('is-loading');

        $.ajax({ url: form.action, method: 'POST', data: data, processData: false, contentType: false })
            .done(function () {
                done.add(step);
                $form.find('.emp-upload.has-file').each(function () {
                    $(this).attr('data-saved', $(this).find('.emp-file-name').text());
                });
                if (step < 3) go(step + 1);
                else finish();
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON || {};
                const errors = res.errors || {};
                Object.keys(errors).forEach(function (name) {
                    const $field = $form.find('input[name="' + name + '"]');
                    if ($field.hasClass('form-control')) markField($field, false, errors[name][0]);
                });
                const first = Object.values(errors)[0];
                showAlert($form, xhr.status === 422 ? ((first && first[0]) || res.message) : 'Something went wrong. Please try again.');
            })
            .always(function () {
                busy = false;
                $next.prop('disabled', false).removeClass('is-loading');
            });
    });

    /* =========================================================
       Done
    ========================================================= */
    function finish() {
        submitted = true;
        $('.emp-screen').removeClass('show');
        $('#submittedCard').addClass('show');
        paintSteps();
        window.scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' });
        $('#empDoneName').text($('#pvName').text());
        $('#empDoneOpen').get(0).click(); // Bootstrap opens the popup
    }

    // until a dashboard link is set, the button only closes the popup
    $('.js-dashboard').on('click', function (e) {
        if ($(this).attr('href') !== '#') return;
        e.preventDefault();
        const $modal = $(this).closest('.modal');
        if ($modal.length) $modal.find('[data-bs-dismiss="modal"]').first().trigger('click');
    });

    // Back after submit: return to the last step to edit details (modal closes by itself)
    $(document).on('click', '.js-edit-back', function () {
        if (busy) return;
        submitted = false;
        $('#submittedCard').removeClass('show');
        go(3);
    });

    paintSteps();
    refreshFilled();
    paintPreview();
});

// Job cards: 1 per row (List) or 2 per row (Grid); choice is remembered
$(function () {
    const $list = $('#empList');
    if (!$list.length) return;
    const KEY = 'emp-job-cols';
    const apply = (cols) => {
        $list.toggleClass('is-grid', cols === '2');
        $('.emp-view-btn').each(function () {
            const on = String($(this).data('cols')) === cols;
            $(this).toggleClass('active', on).attr('aria-pressed', on);
        });
    };
    let saved = '2';
    try { saved = localStorage.getItem(KEY) || '2'; } catch (e) {}
    apply(saved);
    $(document).on('click', '.emp-view-btn', function () {
        const cols = String($(this).data('cols'));
        apply(cols);
        try { localStorage.setItem(KEY, cols); } catch (e) {}
    });
});

/* Create Job form (only runs on that page) */
import './employer-job-form';
