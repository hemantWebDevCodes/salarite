/* Page scroll ke saath sidebar ka neeche wala hissa (.side-scroll) bhi scroll hota hai,
   profile upar fixed rehta hai. Layout / CSS: shared/common.css (section 1b). */
const body = document.querySelector('.sidebar .side-scroll');

if (body) {
    const desktop = window.matchMedia('(min-width: 992px)');
    let last = window.scrollY;

    window.addEventListener('scroll', () => {
        const delta = window.scrollY - last;
        last = window.scrollY;
        if (desktop.matches) body.scrollTop += delta;
    }, { passive: true });
}
