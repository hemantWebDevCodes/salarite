/* Shared jQuery helpers used by candidate and employer entry points. */
import $ from 'jquery';

const SalariteUI = (window.SalariteUI = window.SalariteUI || {});

SalariteUI.trim = function (value) {
    return String(value == null ? '' : value).trim();
};

SalariteUI.bindAutoSubmit = function (selector) {
    $(document).on('change.salariteAutoSubmit', selector, function () {
        if (this.form) this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit();
    });
};

SalariteUI.focusFirstInvalid = function (root) {
    const $root = $(root || document);
    const $target = $root.find('.is-invalid, [aria-invalid="true"]').filter(':visible').first();
    if ($target.length) $target.trigger('focus');
    return $target;
};

SalariteUI.setExpanded = function (trigger, expanded) {
    $(trigger).attr('aria-expanded', Boolean(expanded) ? 'true' : 'false');
};

/* Mobile / tablet sidebar drawer: candidate (#sidebarToggle) aur employer (#empMenu) dono yahi use karte hain.
   SalariteUI.bindSidebar({ toggle: '#empMenu', sidebar: '#empSidebar', backdrop: '#empBackdrop' }); */
SalariteUI.bindSidebar = function (opt) {
    const $sidebar = $(opt.sidebar);
    if (!$sidebar.length) return;
    const $toggle = $(opt.toggle);
    const $backdrop = $(opt.backdrop);

    function set(open) {
        $sidebar.toggleClass('open', open);
        $backdrop.toggleClass('show', open);
        $toggle.attr('aria-expanded', open ? 'true' : 'false');
    }

    $toggle.add($backdrop).on('click', () => set(!$sidebar.hasClass('open')));
    $(document).on('keydown', (e) => { if (e.key === 'Escape') set(false); });
    // desktop par aate hi drawer band
    window.matchMedia('(min-width: 992px)').addEventListener('change', (e) => { if (e.matches) set(false); });
};

export default SalariteUI;
