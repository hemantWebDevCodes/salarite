/* GRID SLIDER (reusable). Markup: components/grid-slider.blade.php   Style: css/shared/grid-slider.css
   The CSS decides when the strip is a grid (desktop) or a scrolling slider (phone). This file only adds the dots and
   arrows, and keeps them in sync. It looks at the real scroll width, so on desktop (nothing to scroll) it stays idle. */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function setup(root) {
    const track = root.querySelector('.gs-track');
    if (!track || root.dataset.gsReady) return;
    root.dataset.gsReady = '1';

    const nav = document.createElement('div');
    nav.className = 'gs-nav';
    nav.innerHTML =
        '<button type="button" class="gs-arrow gs-prev" aria-label="Previous"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>' +
        '<div class="gs-dots"></div>' +
        '<button type="button" class="gs-arrow gs-next" aria-label="Next"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>';
    root.appendChild(nav);

    const dots = nav.querySelector('.gs-dots');
    const prev = nav.querySelector('.gs-prev');
    const next = nav.querySelector('.gs-next');
    const behavior = () => (reduceMotion.matches ? 'auto' : 'smooth');
    const maxScroll = () => track.scrollWidth - track.clientWidth;

    const build = (pages) => {
        dots.textContent = '';
        for (let i = 0; i < pages; i++) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'gs-dot';
            b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            b.addEventListener('click', () => track.scrollTo({ left: (i / (pages - 1)) * maxScroll(), behavior: behavior() }));
            dots.appendChild(b);
        }
    };

    const update = () => {
        const max = maxScroll();
        const scrollable = max > 4;
        root.classList.toggle('is-scrollable', scrollable);
        if (!scrollable) return;
        const pages = Math.max(2, Math.ceil(track.scrollWidth / track.clientWidth));
        if (dots.children.length !== pages) build(pages);
        const active = Math.round((track.scrollLeft / max) * (pages - 1));
        [...dots.children].forEach((d, i) => {
            d.classList.toggle('is-active', i === active);
            i === active ? d.setAttribute('aria-current', 'true') : d.removeAttribute('aria-current');
        });
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max - 2;
    };

    let raf = 0;
    track.addEventListener('scroll', () => { cancelAnimationFrame(raf); raf = requestAnimationFrame(update); }, { passive: true });
    prev.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth * 0.85, behavior: behavior() }));
    next.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * 0.85, behavior: behavior() }));
    if ('ResizeObserver' in window) new ResizeObserver(update).observe(track); else window.addEventListener('resize', update);
    update();

    /* optional auto slide (<x-grid-slider autoplay="4">): only while it is a slider, only while visible,
       pauses on hover / touch / focus, goes back to the first card at the end, never runs for reduced-motion users */
    const secs = Number(root.dataset.gsAutoplay) || 0;
    if (secs > 0 && !reduceMotion.matches) {
        let paused = false, visible = false;
        const hold = () => { paused = true; };
        const free = () => { paused = false; };
        ['pointerenter', 'focusin', 'touchstart'].forEach((ev) => root.addEventListener(ev, hold, { passive: true }));
        ['pointerleave', 'focusout', 'touchend'].forEach((ev) => root.addEventListener(ev, () => setTimeout(free, ev === 'touchend' ? 4000 : 0), { passive: true }));
        if ('IntersectionObserver' in window) new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(root); else visible = true;
        setInterval(() => {
            if (paused || !visible || document.hidden || !root.classList.contains('is-scrollable')) return;
            const first = track.firstElementChild;
            const step = first ? first.offsetWidth + (parseFloat(getComputedStyle(track).columnGap) || 0) : track.clientWidth * 0.85;
            if (track.scrollLeft >= maxScroll() - 2) track.scrollTo({ left: 0, behavior: behavior() });
            else track.scrollBy({ left: step, behavior: behavior() });
        }, secs * 1000);
    }
}

document.querySelectorAll('[data-gs]').forEach(setup);
