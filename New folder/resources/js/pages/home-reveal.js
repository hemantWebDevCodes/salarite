/* HOME: cards fade up one after another when they scroll into view. Style: css/pages/home.css, block "CARD LOOK" (.hm-rv).
   Also gives each card an index (--i) so the travelling border light of neighbouring cards is out of step.
   Without JS (or with reduced motion) nothing is hidden. */
const cards = document.querySelectorAll('.hm-tr-card, .hm-cs-card, .hm-jc');
const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

cards.forEach((el) => {
    const group = el.closest('.gs-track');
    const items = group ? [...group.children] : [];
    const own = el.closest('li') || el;
    el.style.setProperty('--i', Math.max(0, items.indexOf(own)) % 8);
});

if (!calm && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            const el = e.target;
            io.unobserve(el);
            el.classList.add('is-in');
            setTimeout(() => el.classList.remove('hm-rv', 'is-in'), 1100);   /* hand the card's own hover transitions back */
        });
    }, { threshold: 0.15 });
    cards.forEach((el) => { el.classList.add('hm-rv'); io.observe(el); });
}
