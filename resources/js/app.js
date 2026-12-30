// CSS yahan import NAHI karna - wo app.css me @import se aa raha hai
// aur layout me @vite(['resources/css/app.css', 'resources/js/app.js']) se load hota hai.

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import './shared/footer';
import './shared/logo-slider';
import './shared/category-slider';
import './shared/grid-slider';
import './shared/contact-fab';
import './pages/home-video';
import './pages/home-select';
import './pages/home-jobs-tabs';
import './pages/home-slider';
import './pages/home-partners';
import './pages/employer-solutions';
import './shared/auto-slide';

/* header: .is-top while the page is not scrolled (home page uses it to show the hero behind the header) */
const siteHeader = document.getElementById('siteHeader');
if (siteHeader) {
    const markTop = () => siteHeader.classList.toggle('is-top', window.scrollY < 8);
    window.addEventListener('scroll', markTop, { passive: true });
    markTop();
}

/* sidebar ki height CSS ko do, taaki desktop par aakhri content dikhte hi wo fix ho jaye */
const sideObserver = new ResizeObserver((entries) => {
    entries.forEach(({ target }) => target.style.setProperty('--side-h', `${target.offsetHeight}px`));
});
document.querySelectorAll('.sidebar').forEach((el) => sideObserver.observe(el));