import $ from 'jquery';

$(function () {
    const $page = $('.emp-app-page');
    if (!$page.length) return;

    const $panel = $('#candidateDetailPanel');
    const mobile = () => window.matchMedia('(max-width: 991.98px)').matches;

    let sheetOpen = false;

    function lockPage(on) {
        $('body').toggleClass('emp-app-lock', on);
    }

    // Phone/tablet: close the full-screen detail sheet and show the candidate cards again.
    function closeSheet() {
        sheetOpen = false;
        $panel.removeClass('is-open');
        lockPage(false);
    }

    function selectCandidate(id) {
        const $detail = $('[data-candidate-detail="' + id + '"]');
        const $card = $('[data-candidate-card="' + id + '"]');
        if (!$detail.length || !$card.length) return;
        $('[data-candidate-detail]').prop('hidden', true);
        $detail.prop('hidden', false);
        $('[data-candidate-card]').removeClass('is-selected');
        $card.addClass('is-selected');
        $panel.removeClass('is-empty').addClass('has-selection is-open');

        const url = new URL(window.location.href);
        url.searchParams.set('candidate', id);

        if (mobile()) {
            // Full screen sheet; add a history entry so the phone's Back button closes it.
            if (!sheetOpen) window.history.pushState({ empDetail: true }, '', url);
            else window.history.replaceState({ empDetail: true }, '', url);
            sheetOpen = true;
            lockPage(true);
            $detail.find('.emp-app-detail-scroll')[0].scrollTop = 0;
            $panel[0].scrollTop = 0;
            window.scrollTo({ top: 0, behavior: 'auto' });
        } else {
            window.history.replaceState({}, '', url);
        }
    }

    $(document).on('click', '[data-open-candidate]', function () {
        selectCandidate($(this).data('open-candidate'));
    });
    $(document).on('click', '[data-candidate-card]', function (e) {
        if ($(e.target).closest('button, a, form').length) return;
        selectCandidate($(this).data('candidate-card'));
    });
    $('#closeCandidateDetails').on('click', function () {
        if (!mobile()) { $panel.removeClass('is-open'); return; }
        if (sheetOpen && window.history.state && window.history.state.empDetail) window.history.back();
        else closeSheet();
    });
    window.addEventListener('popstate', function () {
        if (sheetOpen) closeSheet();
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && sheetOpen) $('#closeCandidateDetails').trigger('click');
    });

    $(document).on('click', '.emp-app-detail-tabs a', function (e) {
        e.preventDefault();
        const $link = $(this);
        $link.addClass('active').siblings().removeClass('active');
        const target = $($link.attr('href'));
        if (target.length) target[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    $(document).on('click', '.emp-candidate-save', function () {
        const saved = $(this).toggleClass('is-saved').hasClass('is-saved');
        $(this).attr('aria-pressed', saved ? 'true' : 'false');
    });
    $(document).on('click', '.emp-candidate-share', async function () {
        const $card = $(this).closest('.emp-candidate-card');
        const name = $card.find('h3').text().trim();
        const shareData = { title: 'Candidate profile', text: `Candidate: ${name}`, url: window.location.href };
        if (navigator.share) {
            try { await navigator.share(shareData); } catch (e) { /* user cancelled */ }
        } else if (navigator.clipboard) {
            try { await navigator.clipboard.writeText(`${shareData.text} - ${shareData.url}`); window.alert('Candidate link copied.'); }
            catch (e) { window.prompt('Copy candidate link:', shareData.url); }
        } else {
            window.prompt('Copy candidate link:', shareData.url);
        }
    });

    // Desktop shows the split view by default. On phones details open after View Details.
    if (mobile()) $panel.removeClass('is-open');
    else $panel.addClass('is-open');
    $(window).on('resize', function () {
        if (!mobile()) { sheetOpen = false; lockPage(false); $panel.addClass('is-open'); }
        else if (!sheetOpen) $panel.removeClass('is-open');
    });
});
