/* Job card ke actions: grid/list, save, apply, share, view details. */
import $ from 'jquery';

export default function bindJobCards($page) {
    const $grid = $page.find('#jobsGrid');
    const list = $page.data('list'); // 'saved' | 'applied' | undefined (All Jobs)

    const post = (url) => $.ajax({
        url,
        method: 'POST',
        dataType: 'json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    });

    $('[data-view]').on('click', function () {
        $('[data-view]').removeClass('is-active').attr('aria-pressed', 'false');
        $(this).addClass('is-active').attr('aria-pressed', 'true');
        $grid.toggleClass('is-list', $(this).data('view') === 'list');
    });

    // Saved page par unsave karte hi card list se hat jata hai
    function removeCard($card) {
        $card.remove();
        const left = $grid.children('.job-card').length;
        $page.find('.js-job-count').text(left);
        $grid.toggle(left > 0);
        $page.find('#jobsEmpty').prop('hidden', left > 0);
    }

    $(document).on('click', '.save-job', function () {
        const $btn = $(this).prop('disabled', true);
        post($btn.data('url'))
            .done(({ saved }) => {
                $btn.toggleClass('is-saved', saved)
                    .attr({ 'aria-pressed': String(saved), title: saved ? 'Remove saved job' : 'Save job' });
                if (!saved && list === 'saved') removeCard($btn.closest('.job-card'));
            })
            .fail(() => window.alert('Could not update saved jobs. Please refresh and try again.'))
            .always(() => $btn.prop('disabled', false));
    });

    $(document).on('click', '.btn-apply', function () {
        const $btn = $(this);
        if (!window.confirm(`Apply for “${$btn.data('job')}”?`)) return;
        $btn.prop('disabled', true);
        post($btn.data('url'))
            .done(() => $btn.text('Applied'))
            .fail(() => {
                $btn.prop('disabled', false);
                window.alert('Could not apply. Please refresh and try again.');
            });
    });

    $(document).on('click', '.share-job', function (e) {
        e.stopPropagation();
        const $menu = $(this).siblings('.share-menu');
        $('.share-menu').not($menu).prop('hidden', true);
        $menu.prop('hidden', !$menu.prop('hidden'));
        $(this).attr('aria-expanded', String(!$menu.prop('hidden')));
    });
    $(document).on('click', (e) => {
        if (!$(e.target).closest('.share-wrap').length) $('.share-menu').prop('hidden', true);
    });

    function data($card) {
        const title = $card.find('h1, h3').first().text().trim();
        const url = new URL($card.data('share'), window.location.origin);
        return { title, text: `Check out this job opportunity: ${title}`, url: url.toString() };
    }
    const cardData = (el) => data($(el).closest('[data-id]'));

    async function copy(text) {
        try {
            await navigator.clipboard.writeText(text);
            window.alert('Job link copied.');
        } catch (e) {
            window.prompt('Copy this job link:', text);
        }
    }

    $(document).on('click', '.copy-job', function () { copy(cardData(this).url); });
    $(document).on('click', '.share-whatsapp', function () {
        const d = cardData(this);
        window.open(`https://wa.me/?text=${encodeURIComponent(d.text + ' ' + d.url)}`, '_blank', 'noopener');
    });
    $(document).on('click', '.share-linkedin', function () {
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(cardData(this).url)}`, '_blank', 'noopener');
    });
    $(document).on('click', '.share-email', function () {
        const d = cardData(this);
        window.location.href = `mailto:?subject=${encodeURIComponent(d.title)}&body=${encodeURIComponent(d.text + ' ' + d.url)}`;
    });

    $(document).on('click', '.btn-view', function () {
        // back = detail page ka "Back" button kis list par le jaye
        const dashboard = new URLSearchParams(window.location.search).get('from') === 'dashboard';
        const back = list || (dashboard ? 'all' : 'browse');
        window.location.href = `${$(this).data('url')}?back=${back}`;
    });
}
