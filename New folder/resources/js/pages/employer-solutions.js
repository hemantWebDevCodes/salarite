/* Employer home "Our Solutions": slider (Splide) + "Read more" popup. Markup: components/employer/home-solutions.blade.php
   Style: css/pages/employer-home.css (.eh-sol*). Arrows sit under the slider. */
import Splide from '@splidejs/splide';

document.querySelectorAll('.js-sol-slider').forEach((el) => {
    const section = el.closest('.eh-sol');
    const prev = section.querySelector('[data-sol-prev]');
    const next = section.querySelector('[data-sol-next]');

    const splide = new Splide(el, {
        perPage: 3,
        perMove: 1,
        rewind: true,
        autoplay: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        interval: 4000,
        pauseOnHover: true,
        pauseOnFocus: true,
        gap: 20,
        arrows: false,
        pagination: false,
        speed: 500,
        easing: 'cubic-bezier(.22,.8,.24,1)',
        breakpoints: {
            991: { perPage: 2 },
            639: { perPage: 1, gap: 14, padding: { right: '12%' } },
        },
    });

    const sync = () => {
        prev.disabled = splide.index <= 0;
        next.disabled = splide.index >= splide.Components.Controller.getEnd();
    };
    prev.addEventListener('click', () => splide.go('<'));
    next.addEventListener('click', () => splide.go('>'));
    splide.on('mounted move resized updated', sync);
    splide.mount();
    sync();

    /* popup: copy the card's data into the one shared modal */
    const modal = section.querySelector('#ehSolModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', (e) => {
            const b = e.relatedTarget;
            if (!b) return;
            modal.querySelector('#ehSolModalTitle').textContent = b.dataset.title;
            modal.querySelector('.eh-sm-text').textContent = b.dataset.text;
            modal.querySelector('.eh-sm-ic i').className = 'bi ' + b.dataset.icon;
            const list = modal.querySelector('.eh-sm-pts');
            list.textContent = '';
            let points = [];
            try { points = JSON.parse(b.dataset.points || '[]'); } catch (err) { /* no points */ }
            points.forEach((p) => {
                const li = document.createElement('li');
                li.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i>';
                li.append(p);
                list.appendChild(li);
            });
            modal.querySelector('.eh-sm-cta').setAttribute('href', b.dataset.href || '#');
        });
    }
});

/* Popups must sit directly under <body>, otherwise Bootstrap's dark backdrop covers them and they look disabled.
   The display:contents wrapper keeps the page's CSS classes / colours working. */
document.querySelectorAll('.eh-page .modal').forEach((modal) => {
    const wrap = document.createElement('div');
    wrap.className = 'home eh-page sp-page';
    wrap.style.display = 'contents';
    wrap.appendChild(modal);
    document.body.appendChild(wrap);
});
