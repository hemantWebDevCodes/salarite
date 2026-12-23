/* Home "Browse by category" slider (Splide). Style: css/pages/home.css (.hm-cats) */
import Splide from '@splidejs/splide';

document.querySelectorAll('.js-cat-slider').forEach((el) => {
    new Splide(el, {
        perPage: 5,
        perMove: 1,
        gap: 24,
        pagination: false,
        rewind: true,
        breakpoints: {
            1199: { perPage: 4, gap: 16 },
            991: { perPage: 3 },
            767: { perPage: 2 },
            575: { perPage: 1 },
        },
    }).mount();
});
