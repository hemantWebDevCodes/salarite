/* Scroll reveal: blocks rise in softly the first time they come into view. Styles live in css/animations.css.
   Add a block to the list below (or give it data-fx-reveal) to animate it. */
import $ from 'jquery';

const SELECTOR = [
    '.sp-head', '.sp-plans-hero', '.sp-tabs', '.sp-hero-copy', '.sp-hero-card', '.sp-section-head',
    '.sp-kpi', '.sp-svc', '.sp-note', '.sp-feature', '.sp-steps li', '.sp-plan', '.sp-faq details',
    '.sp-cta', '.sp-custom', '.sp-empty', '.jf-head', '.jf-card', '.jf-bar', '.ct-card', '.ct-item',
    '[data-fx-reveal]',
].join(',');

$(function () {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const $items = $(SELECTOR);
    if (!$items.length) return;

    // stagger: position among the neighbours that are revealed together (max 6 steps)
    $items.each(function () {
        const idx = $(this).parent().children(SELECTOR).index(this);
        this.style.setProperty('--fx-i', Math.min(Math.max(idx, 0), 6));
    }).addClass('fx-pre');

    const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            io.unobserve(entry.target);
            $(entry.target)
                .removeClass('fx-pre').addClass('fx-go')
                .on('animationend.fx', function (e) {
                    if (e.target !== this) return;           // ignore the icon wiggle etc. inside
                    $(this).removeClass('fx-go').off('animationend.fx');
                });
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

    $items.each(function () { io.observe(this); });
});
