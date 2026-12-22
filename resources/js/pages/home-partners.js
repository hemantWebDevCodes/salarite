/* Academic partners: click a college card -> show its banner above. Markup: components/home/academic-partners.blade.php */
document.querySelectorAll('[data-partners]').forEach((root) => {
    /* cards slide in one after another when the section scrolls into view (nothing is hidden if JS is off) */
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.add('is-armed');
        new IntersectionObserver((e, io) => { if (e.some((x) => x.isIntersecting)) { root.classList.add('is-in'); io.disconnect(); } }, { threshold: .25 }).observe(root.querySelector('.hm-ap-list'));
    }
    const cards = [...root.querySelectorAll('[data-partner]')];
    const panels = [...root.querySelectorAll('[data-panel]')];
    const show = (i) => {
        cards.forEach((c) => { const on = c.dataset.partner === String(i); c.classList.toggle('is-active', on); c.setAttribute('aria-selected', on ? 'true' : 'false'); });
        panels.forEach((p) => {
            const on = p.dataset.panel === String(i);
            p.hidden = !on;
            p.classList.toggle('is-active', on);
        });
    };
    cards.forEach((c) => {
        c.addEventListener('click', () => show(c.dataset.partner));
        c.addEventListener('keydown', (e) => {                      /* arrow keys move between colleges */
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            const i = (cards.indexOf(c) + (e.key === 'ArrowRight' ? 1 : -1) + cards.length) % cards.length;
            cards[i].focus(); show(i);
        });
    });
});
