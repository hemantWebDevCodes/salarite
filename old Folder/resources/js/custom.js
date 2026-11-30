import $ from 'jquery';

$(function () {
    /* =========================================================
       Mobile sidebar
    ========================================================= */
    $('#sidebarToggle, #sidebarBackdrop').on('click', function () {
        $('#appSidebar').toggleClass('open');
        $('#sidebarBackdrop').toggleClass('show', $('#appSidebar').hasClass('open'));
    });

    const $form = $('#profileForm');
    if (!$form.length) return;

    const $panels = $form.find('.step-panel');
    const $steps = $('#stepper .step');
    const lastIndex = $panels.length - 1;
    let current = 0;

    /* =========================================================
       Wizard navigation
    ========================================================= */
    function show(i, scroll = true) {
        current = i;
        $panels.removeClass('active').eq(i).addClass('active');
        $steps.each(function (idx) {
            $(this).toggleClass('active', idx === i).toggleClass('completed', idx < i);
        });
        $('#stepCount').text(i + 1);
        history.replaceState(null, '', '#step-' + (i + 1));
        if (scroll) window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validatePanel(i) {
        const $p = $panels.eq(i);
        let ok = true;

        $p.find('input, select, textarea').filter(':not(:disabled)').filter(':visible').each(function () {
            const valid = this.checkValidity();
            $(this).toggleClass('is-invalid', !valid);
            if (!valid) ok = false;
        });

        $p.find('.tag-input[data-required]:visible').each(function () {
            const empty = !$(this).find('input[type=hidden]').val();
            $(this).toggleClass('is-invalid', empty);
            if (empty) ok = false;
        });

        // previous employment: end date >= start date
        $p.find('.employment-entry:visible').each(function () {
            const start = $(this).find('.start-date').val();
            const $end = $(this).find('.end-date');
            if (start && $end.val() && $end.val() < start) {
                $end.addClass('is-invalid');
                ok = false;
            }
        });

        // terms checkbox message
        $p.find('.step-alert').remove();
        if (!ok) {
            $p.find('.form-main').prepend(
                '<div class="alert alert-danger step-alert"><i class="bi bi-exclamation-circle me-2"></i>Please fill all highlighted fields correctly.</div>'
            );
            const el = $p.find('.is-invalid:visible').get(0);
            if (el) {
                el.scrollIntoView({ block: 'center', behavior: 'smooth' });
                if (el.focus) el.focus({ preventScroll: true });
            }
        }
        return ok;
    }

    $form.on('click', '.btn-next', function () {
        if (validatePanel(current)) show(current + 1);
    });

    $form.on('click', '.btn-prev', function () {
        if (current > 0) show(current - 1);
    });

    // Top stepper click
    $('#stepper').on('click', '.step', function () {
        const target = $(this).index();
        if (target <= current) return show(target);

        for (let i = current; i < target; i++) {
            show(i, false);
            if (!validatePanel(i)) return; // yahin ruk jao, error dikhao
        }
        show(target);
    });

    // Enter key = next step (last step pe submit)
    $form.on('submit', function (e) {
        if (current < lastIndex) {
            e.preventDefault();
            $form.find('.step-panel.active .btn-next').trigger('click');
            return;
        }
        for (let i = 0; i <= lastIndex; i++) {
            show(i, false);
            if (!validatePanel(i)) {
                e.preventDefault();
                return;
            }
        }
        show(lastIndex, false);
    });

    // invalid class hatao jab user sahi value de
    $form.on('input change', '.is-invalid', function () {
        if (this.checkValidity && this.checkValidity()) $(this).removeClass('is-invalid');
    });

    /* =========================================================
       Step 1: Work status  /  Step 2: employed toggle
    ========================================================= */
    function setEnabled($scope, enabled) {
        $scope.toggle(enabled).find('input, select, textarea').prop('disabled', !enabled);
    }

    function applyEmployed() {
        setEnabled($('.if-employed'), $('#currently_employed').val() === '1');
    }

    function applyWorkStatus() {
        const fresher = $('input[name=work_status]:checked').val() === 'fresher';
        if (fresher) {
            $('#currently_employed').val('0');
            $('#experience_years').val(0);
            $('#experience_months').val(0);
        }
        setEnabled($('#prevEmployment'), !fresher);
        applyEmployed();
        refreshCards();
    }

    $('input[name=work_status]').on('change', applyWorkStatus);
    $('#currently_employed').on('change', applyEmployed);

    /* =========================================================
       Step 2: Add / remove previous employment
    ========================================================= */
    let nextIndex = $('#employmentList .employment-entry').length;

    function refreshCards() {
        const count = $('#employmentList .employment-entry').length;
        $('#employmentList .employment-entry').each(function (idx) {
            $(this).find('.entry-number').text('Company ' + (idx + 1));
            $(this).find('.remove-entry').prop('disabled', count <= 1);
        });
    }

    $('#addEmployment').on('click', function () {
        const html = $('#employmentTpl').html().replace(/__INDEX__/g, nextIndex++);
        $('#employmentList').append(html);
        refreshCards();
        $('#employmentList .employment-entry:last').find('input:first').trigger('focus');
    });

    $(document).on('click', '.remove-entry', function () {
        $(this).closest('.employment-entry').remove();
        refreshCards();
    });

    $(document).on('change', '.current-job', function () {
        const $end = $(this).closest('.employment-entry').find('.end-date');
        $end.prop('disabled', this.checked);
        if (this.checked) $end.val('').removeClass('is-invalid');
    });

    /* =========================================================
       Step 3: Tag inputs (skills, languages...)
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

        $box.on('click', () => $txt.trigger('focus'));
        render();
    });

    /* =========================================================
       Step 1: Resume upload
    ========================================================= */
    $('#resume').on('change', function () {
        const f = this.files[0];
        const $info = $('#resumeInfo');
        if (!f) return $info.addClass('d-none');
        if (f.size > 2 * 1024 * 1024) {
            alert('Resume must be 2 MB or less.');
            this.value = '';
            return $info.addClass('d-none');
        }
        $info.removeClass('d-none').find('.file-name').text(f.name + ' (' + (f.size / 1024 / 1024).toFixed(2) + ' MB)');
    });
    $('#resumeRemove').on('click', function () {
        $('#resume').val('');
        $('#resumeInfo').addClass('d-none');
    });

    /* =========================================================
       Init
    ========================================================= */
    applyWorkStatus();
    refreshCards();

    const m = /^#step-(\d+)$/.exec(location.hash);
    show(m && +m[1] >= 1 && +m[1] <= $panels.length ? +m[1] - 1 : 0, false);
});
