/* Shared jQuery helpers used by candidate and employer entry points. */
import $ from 'jquery';

const SalariteUI = (window.SalariteUI = window.SalariteUI || {});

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

export default SalariteUI;
