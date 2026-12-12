$(function () {
    let step = 1;
    const $panels = $('.emp-step-panel');
    function renderStep(n) {
        step = n;
        $panels.removeClass('active').hide();
        $('[data-panel="' + n + '"]').addClass('active').fadeIn(120);
        $('.emp-step').each(function () {
            const $item = $(this), num = Number($item.data('step'));
            $item.removeClass('active completed');
            if (num === n) $item.addClass('active');
            if (num < n) {
                $item.addClass('completed');
                $item.find('.emp-step-circle').html('<i class="bi bi-check-lg"></i>');
            } else $item.find('.emp-step-circle').text(num);
        });
        $('html, body').animate({ scrollTop: $('.emp-page-heading').offset().top - 8 }, 160);
    }
    $('.emp-next').on('click', function () {
        if (step === 1) {
            const form = document.getElementById('employerRegistrationUi');
            const panel = document.querySelector('[data-panel="1"]');
            const required = panel.querySelectorAll('[required]');
            for (const field of required) {
                if (!field.checkValidity()) { field.reportValidity(); return; }
            }
        }
        if (step < 3) renderStep(step + 1);
    });
    $('.emp-prev').on('click', function () { if (step > 1) renderStep(step - 1); });
    $('input[name="registrationType"]').on('change', function () {
        $('.emp-choice').removeClass('selected');
        $(this).closest('.emp-choice').addClass('selected');
        const gst = this.value === 'gst';
        $('.emp-gst-panel').toggleClass('d-none', !gst);
        $('.emp-pan-panel').toggleClass('d-none', gst);
    });
    $('#companyLogo').on('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            alert('Please choose a logo under 2 MB.');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) { $('#empLogoPreview').removeClass('d-none').html('<img src="' + e.target.result + '" alt="Company logo preview">'); };
        reader.readAsDataURL(file);
    });
    $('#empMenuToggle').on('click', function () { $('.emp-sidebar').toggleClass('open'); $('#empBackdrop').toggleClass('show'); });
    $('#empBackdrop').on('click', function () { $('.emp-sidebar').removeClass('open'); $(this).removeClass('show'); });
    $('#employerRegistrationUi').on('submit', function (e) {
        e.preventDefault();
        const terms = this.querySelector('[data-panel="3"] input[type="checkbox"]');
        if (terms && !terms.checked) { terms.reportValidity(); return; }
        alert('UI prototype only — ready to connect to your Laravel backend.');
    });
    renderStep(1);
});