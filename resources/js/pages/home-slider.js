/* ONE slider script for every sideways card row on the home page (blogs, testimonials, ...).
   Markup: <section data-snap-slider> ... <ul class="hm-sl-track"><li class="hm-sl-item">..</li></ul> ... <div class="hm-sl-dots"></div>
   Optional: .hm-sl-prev / .hm-sl-next arrows, .hm-sl-empty message, and tab buttons [data-sl-tab="key"] that show only items with data-tab="key" ("all" = everything).
   Cards per page + gap = CSS vars --sl-per / --sl-gap (css/pages/home.css, block "SHARED SLIDER"). */
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-snap-slider]').forEach((root) => {
    const track = root.querySelector('.hm-sl-track');
    const dots = root.querySelector('.hm-sl-dots');
    const prev = root.querySelector('.hm-sl-prev');
    const next = root.querySelector('.hm-sl-next');
    const empty = root.querySelector('.hm-sl-empty');
    const tabs = [...root.querySelectorAll('[data-sl-tab]')];
    if (!track) return;

    const shown = () => [...track.children].filter((c) => !c.hidden);
    const metrics = () => {
        const list = shown();
        if (!list.length) return { n: 0, per: 1, step: 1 };
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0, w = list[0].offsetWidth;
        const per = Math.max(1, Math.round((track.clientWidth + gap) / (w + gap)));
        return { n: list.length, per, step: per * (w + gap) };
    };
    const goTo = (page) => track.scrollTo({ left: page * metrics().step, behavior: calm ? 'auto' : 'smooth' });

    const mark = () => {
        const m = metrics(), page = Math.round(track.scrollLeft / Math.max(m.step, 1)), pages = Math.ceil(m.n / m.per);
        if (dots) [...dots.children].forEach((d, k) => d.classList.toggle('is-active', k === page));
        if (prev) prev.disabled = page <= 0;
        if (next) next.disabled = page >= pages - 1;
    };
    const build = () => {
        const m = metrics(), pages = Math.ceil(m.n / m.per);
        if (dots) {
            dots.innerHTML = '';
            dots.hidden = pages < 2;
            for (let i = 0; i < pages; i++) {
                const b = document.createElement('button');
                b.type = 'button'; b.className = 'hm-sl-dot'; b.setAttribute('aria-label', 'Go to page ' + (i + 1));
                b.addEventListener('click', () => goTo(i));
                dots.appendChild(b);
            }
        }
        [prev, next].forEach((a) => { if (a) a.hidden = pages < 2; });
        mark();
    };

    tabs.forEach((t) => t.addEventListener('click', () => {
        tabs.forEach((x) => { x.classList.toggle('is-active', x === t); x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
        let count = 0;
        [...track.children].forEach((c) => {
            const on = t.dataset.slTab === 'all' || c.dataset.tab === t.dataset.slTab;
            c.hidden = !on;
            if (on) { count++; c.classList.remove('is-in'); void c.offsetWidth; c.classList.add('is-in'); }
        });
        if (empty) empty.hidden = count > 0;
        track.scrollTo({ left: 0 });
        build();
    }));

    prev?.addEventListener('click', () => goTo(Math.round(track.scrollLeft / metrics().step) - 1));
    next?.addEventListener('click', () => goTo(Math.round(track.scrollLeft / metrics().step) + 1));
    track.addEventListener('scroll', mark, { passive: true });
    addEventListener('resize', build);
    build();
});
