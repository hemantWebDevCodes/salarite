/* Floating call + chat buttons. Chat = tap a common question -> get the answer (questions live in components/contact-fab.blade.php) */
(() => {
    const root = document.getElementById('contactFab');
    if (!root) return;

    const panel = root.querySelector('#cfPanel');
    const toggle = root.querySelector('#cfToggle');
    const closeBtn = root.querySelector('#cfClose');
    const body = root.querySelector('#cfBody');
    const chips = root.querySelector('#cfChips');
    const badge = root.querySelector('.cf-badge');
    let data = { faqs: [], welcome: '' };
    try { data = JSON.parse(root.querySelector('#cfData').textContent); } catch (e) { /* keep defaults */ }

    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let started = false, busy = false;

    const scrollDown = () => { body.scrollTo({ top: body.scrollHeight, behavior: calm ? 'auto' : 'smooth' }); };

    const bubble = (who, text, link) => {
        const el = document.createElement('div');
        el.className = 'cf-msg cf-msg--' + who;
        const p = document.createElement('p');
        p.textContent = text;
        el.appendChild(p);
        if (link && link[0] && link[1]) {
            const a = document.createElement('a');
            a.className = 'cf-link';
            a.href = link[1];
            a.textContent = link[0];
            el.appendChild(a);
        }
        body.appendChild(el);
        scrollDown();
        return el;
    };

    const typing = () => {
        const el = document.createElement('div');
        el.className = 'cf-msg cf-msg--bot cf-typing';
        el.setAttribute('aria-label', 'Typing');
        el.innerHTML = '<span></span><span></span><span></span>';
        body.appendChild(el);
        scrollDown();
        return el;
    };

    const ask = (faq) => {
        if (busy) return;
        busy = true;
        bubble('me', faq[0]);
        const t = typing();
        setTimeout(() => {
            t.remove();
            bubble('bot', faq[1], [faq[2], faq[3]]);
            busy = false;
        }, calm ? 0 : 700);
    };

    data.faqs.forEach((faq) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'cf-chip';
        b.textContent = faq[0];
        b.addEventListener('click', () => ask(faq));
        chips.appendChild(b);
    });

    const open = () => {
        panel.hidden = false;
        requestAnimationFrame(() => root.classList.add('is-open'));
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Close chat');
        if (badge) badge.hidden = true;
        if (!started) { started = true; bubble('bot', data.welcome); }
        setTimeout(scrollDown, 50);
    };
    const close = () => {
        root.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open chat');
        setTimeout(() => { if (!root.classList.contains('is-open')) panel.hidden = true; }, calm ? 0 : 250);
    };

    toggle.addEventListener('click', () => (root.classList.contains('is-open') ? close() : open()));
    closeBtn.addEventListener('click', () => { close(); toggle.focus(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && root.classList.contains('is-open')) { close(); toggle.focus(); } });
})();
