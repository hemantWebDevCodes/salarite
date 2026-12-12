/* Footer behaviour (candidate + employer): back-to-top button, newsletter double-submit guard. */

function initFooter() {
    initReveal();
    const topBtn = document.querySelector('[data-back-to-top]');

    if (topBtn) {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let ticking = false;

        const sync = () => {
            topBtn.hidden = window.scrollY < 320;
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(sync);
            }
        }, { passive: true });

        topBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        });

        sync();
    }

    document.querySelectorAll('form[data-newsletter]').forEach((form) => {
        const input = form.querySelector('input[type="email"]');
        const button = form.querySelector('button[type="submit"]');
        const message = form.querySelector('.ft-msg');

        form.addEventListener('submit', (event) => {
            const email = input ? input.value.trim() : '';

            if (!input || !input.checkValidity() || email === '') {
                event.preventDefault();
                input.setAttribute('aria-invalid', 'true');
                if (message) {
                    message.textContent = 'Please enter a valid email address.';
                    message.classList.remove('is-ok');
                    message.classList.add('is-error');
                }
                input.focus();
                return;
            }

            if (button) button.disabled = true; // double submit rokne ke liye
        });

        if (input) {
            input.addEventListener('input', () => input.setAttribute('aria-invalid', 'false'));
        }
    });
}

/* Footer ke blocks scroll karke dikhte hi halke se upar aate hain (JS na chale to sab pehle se dikhta hai). */
function initReveal() {
    const root = document.querySelector('.ft-root');
    const items = document.querySelectorAll('.ft-root [data-reveal]');
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!root || !items.length || calm || !('IntersectionObserver' in window)) return;

    root.classList.add('ft-anim');
    items.forEach((el, i) => el.style.setProperty('--ft-d', `${(i % 5) * 70}ms`));

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -4% 0px' });

    items.forEach((el) => io.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFooter);
} else {
    initFooter();
}
