/* AUTO SLIDE for the scrolling rows (reviews, blogs, grid sliders). Moves one card every 4 seconds and goes back
   to the start at the end. Pauses on hover / touch / focus, waits while off screen, off for reduced-motion users. */
const calm = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('.hm-sl-track, .hm-bl-track, [data-gs]:not([data-gs-autoplay]) .gs-track').forEach((track) => {
    if (calm.matches) return;
    const root = track.closest('section') || track.parentElement;
    let hover = false, focus = false, touchUntil = 0, visible = false;

    root.addEventListener('mouseenter', () => { hover = true; });
    root.addEventListener('mouseleave', () => { hover = false; });
    root.addEventListener('focusin', (e) => { focus = e.target.matches(':focus-visible'); });
    root.addEventListener('focusout', () => { focus = false; });
    ['touchstart', 'touchend'].forEach((ev) => root.addEventListener(ev, () => { touchUntil = Date.now() + 6000; }, { passive: true }));
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(track);

    setInterval(() => {
        const max = track.scrollWidth - track.clientWidth;
        if (hover || focus || !visible || document.hidden || Date.now() < touchUntil || max <= 4) return;
        const card = [...track.children].find((c) => !c.hidden);
        if (!card) return;
        const step = card.offsetWidth + (parseFloat(getComputedStyle(track).columnGap) || 0);
        if (track.scrollLeft >= max - 4) track.scrollTo({ left: 0, behavior: 'smooth' });
        else track.scrollBy({ left: step, behavior: 'smooth' });
    }, 4000);
});
