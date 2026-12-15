/* =========================================================
   LOGO SLIDER (reusable)  -  Splide.js + AutoScroll extension (third-party, no manual slider code)
   Markup: resources/views/components/logo-slider.blade.php  (<x-logo-slider>)
   Style:  resources/css/shared/logo-slider.css
   Har  .js-logo-slider  apne aap slider ban jata hai, naya JS likhne ki zarurat nahi.
   Install once:  npm i @splidejs/splide @splidejs/splide-extension-auto-scroll
========================================================= */
import Splide from '@splidejs/splide';
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';

document.querySelectorAll('.js-logo-slider').forEach((el) => {
    // less-motion users: no auto slide, they scroll the strip by hand
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const speed = Number(el.dataset.speed) || 1;                 // pixels per frame (bigger = faster)

    new Splide(el, {
        type: calm ? 'slide' : 'loop',                            // loop = endless
        autoWidth: true,                                          // every logo card keeps its own width (css)
        gap: 22,
        breakpoints: { 767: { gap: 14 } },
        arrows: false,
        pagination: false,
        drag: 'free',
        clones: 6,
        autoScroll: calm ? false : {
            speed: el.dataset.direction === 'right' ? -speed : speed,
            pauseOnHover: true,
            pauseOnFocus: true,
        },
    }).mount(calm ? {} : { AutoScroll });
});
