/* Home page search: styled dropdown for the 3 <select> fields (job title, location, experience).
   The native <select> stays in the form (fallback without JS); this only draws a nicer control on top of it.
     - plain select            -> button + option list (pick only)
     - select[data-combo]      -> text input + option list: user can TYPE any text (it is what gets submitted)
                                  or pick a suggestion. Typing filters the list, so a long list (many locations) needs no scrolling.
   Markup: components/home/dream-job-search.blade.php (.hm-field > select)   Style: css/pages/home.css (.hm-dd-*) */
const fields = document.querySelectorAll('.hm-search .hm-field');
let openField = null;

function closeMenu(refocus = false) {
    if (!openField) return;
    const { ctl, menu } = openField.dd;
    menu.hidden = true;
    ctl.setAttribute('aria-expanded', 'false');
    ctl.removeAttribute('aria-activedescendant');
    openField.classList.remove('is-open', 'is-up');
    if (refocus) ctl.focus();
    openField = null;
}

fields.forEach((field, n) => {
    const select = field.querySelector('select');
    if (!select) return;

    const combo = select.hasAttribute('data-combo');
    const placeholder = select.options[0] ? select.options[0].text : '';
    const anyText = select.dataset.any || placeholder;
    const id = `hmDd${n}`;

    // ----- the visible control: <input> (combo) or <button> (pick only) -----
    let ctl;
    if (combo) {
        ctl = document.createElement('input');
        ctl.type = 'text';
        ctl.className = 'hm-dd-btn hm-dd-input';
        ctl.placeholder = placeholder;
        ctl.autocomplete = 'off';
        ctl.spellcheck = false;
        ctl.enterKeyHint = 'search';
        ctl.setAttribute('role', 'combobox');
        ctl.setAttribute('aria-autocomplete', 'list');
        ctl.name = select.name;               // the typed text is what the form submits ...
        select.removeAttribute('name');       // ... so the hidden select must not submit a second value
    } else {
        ctl = document.createElement('button');
        ctl.type = 'button';
        ctl.className = 'hm-dd-btn';
        ctl.setAttribute('aria-haspopup', 'listbox');
    }
    ctl.setAttribute('aria-expanded', 'false');
    ctl.setAttribute('aria-controls', `${id}-list`);
    ctl.setAttribute('aria-label', select.getAttribute('aria-label') || placeholder);

    const menu = document.createElement('ul');
    menu.className = 'hm-dd-menu';
    menu.id = `${id}-list`;
    menu.setAttribute('role', 'listbox');
    menu.hidden = true;

    // combo: an empty input already means "any", so the "Any ..." row is only needed for the pick-only button
    const items = [...select.options].filter((o) => !(combo && o.value === '')).map((o) => {
        const li = document.createElement('li');
        li.className = 'hm-dd-opt' + (o.value === '' ? ' is-any' : '');
        li.id = `${id}-o${o.index}`;
        li.setAttribute('role', 'option');
        li.dataset.index = o.index;
        li.innerHTML = '<span></span><i class="bi bi-check-lg" aria-hidden="true"></i>';
        li.firstChild.textContent = o.value === '' ? anyText : o.text;
        menu.appendChild(li);
        return li;
    });

    let empty = null;                          // "no match" row (combo only)
    if (combo) {
        empty = document.createElement('li');
        empty.className = 'hm-dd-empty';
        empty.setAttribute('role', 'presentation');
        empty.hidden = true;
        menu.appendChild(empty);
    }

    const visible = () => items.filter((li) => !li.hidden);
    const textOf = (li) => li.firstChild.textContent;
    let active = null;

    function paint() {
        if (combo) {
            const v = ctl.value.trim().toLowerCase();
            field.classList.toggle('has-value', v !== '');
            items.forEach((li) => li.setAttribute('aria-selected', String(v !== '' && textOf(li).toLowerCase() === v)));
        } else {
            const o = select.options[select.selectedIndex];
            ctl.textContent = o && o.value !== '' ? o.text : placeholder;
            field.classList.toggle('has-value', !!(o && o.value !== ''));
            items.forEach((li) => li.setAttribute('aria-selected', String(Number(li.dataset.index) === select.selectedIndex)));
        }
    }

    function highlight(li) {
        active = li;
        items.forEach((x) => x.classList.toggle('is-active', x === li));
        if (!li) { ctl.removeAttribute('aria-activedescendant'); return; }
        ctl.setAttribute('aria-activedescendant', li.id);
        // scroll only inside the menu (scrollIntoView could also move the whole page)
        if (li.offsetTop < menu.scrollTop) menu.scrollTop = li.offsetTop - 8;
        else if (li.offsetTop + li.offsetHeight > menu.scrollTop + menu.clientHeight) menu.scrollTop = li.offsetTop + li.offsetHeight - menu.clientHeight + 8;
    }
    function move(step) {
        const v = visible();
        if (!v.length) return;
        let i = v.indexOf(active);
        i = i < 0 ? (step > 0 ? 0 : v.length - 1) : Math.max(0, Math.min(v.length - 1, i + step));
        highlight(v[i]);
    }

    // combo: show only the suggestions that match the typed text (starts-with first, then contains)
    function filter() {
        const q = ctl.value.trim().toLowerCase();
        const exact = items.some((li) => textOf(li).toLowerCase() === q);
        const show = !q || exact;              // nothing typed, or a full suggestion is already in the box: show the whole list
        const rank = (li) => { const t = textOf(li).toLowerCase(); return t.startsWith(q) ? 0 : t.includes(q) ? 1 : 2; };
        items.forEach((li) => { li.hidden = !show && rank(li) === 2; });
        if (!show) {
            [...items].sort((a, b) => rank(a) - rank(b) || a.dataset.index - b.dataset.index).forEach((li) => menu.insertBefore(li, empty));
        } else {
            [...items].sort((a, b) => a.dataset.index - b.dataset.index).forEach((li) => menu.insertBefore(li, empty));
        }
        const none = !show && !visible().length;
        empty.hidden = !none;
        if (none) empty.textContent = `No match. Press Enter to search "${ctl.value.trim()}"`;
        menu.scrollTop = 0;
    }

    function choose(li) {
        const i = Number(li.dataset.index);
        select.selectedIndex = i;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        if (combo) ctl.value = select.options[i].text;
        paint();
        closeMenu(true);
    }
    function open() {
        if (openField === field) return;
        closeMenu();
        if (combo) filter();
        menu.hidden = false;
        field.classList.add('is-open');
        ctl.setAttribute('aria-expanded', 'true');
        // opens downwards; only flips up when there is clearly no room below (and more room above)
        const r = field.getBoundingClientRect();
        const below = window.innerHeight - r.bottom, above = r.top;
        field.classList.toggle('is-up', below < 180 && above > below);
        openField = field;
        field.dd = { ctl, menu };
        highlight(combo ? null : items[select.selectedIndex]);   // combo: nothing highlighted, so Enter searches the typed text
    }

    if (combo) {
        ctl.addEventListener('focus', open);
        ctl.addEventListener('click', open);
        ctl.addEventListener('input', () => {
            if (openField !== field) open();
            filter();
            highlight(null);
            paint();
        });
        ctl.addEventListener('keydown', (e) => {
            const isOpen = openField === field;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!isOpen) open();
                move(e.key === 'ArrowDown' ? 1 : -1);
            } else if (e.key === 'Enter') {
                if (isOpen && active) { e.preventDefault(); choose(active); }   // picked a suggestion with the arrows
                else closeMenu();                                               // otherwise the form submits the typed text
            } else if (e.key === 'Escape' && isOpen) { e.preventDefault(); closeMenu(); }
            else if (e.key === 'Tab' && isOpen) closeMenu();
        });
    } else {
        ctl.addEventListener('click', () => (openField === field ? closeMenu() : open()));
        ctl.addEventListener('keydown', (e) => {
            const isOpen = openField === field;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!isOpen) open(); else move(e.key === 'ArrowDown' ? 1 : -1);
            } else if (e.key === 'Home' && isOpen) { e.preventDefault(); highlight(items[0]); }
            else if (e.key === 'End' && isOpen) { e.preventDefault(); highlight(items[items.length - 1]); }
            else if ((e.key === 'Enter' || e.key === ' ') && isOpen) { e.preventDefault(); if (active) choose(active); }
            else if (e.key === 'Escape' && isOpen) { e.preventDefault(); closeMenu(true); }
            else if (e.key === 'Tab' && isOpen) closeMenu();
            else if (e.key.length === 1 && /\S/.test(e.key)) {      // type a letter: jump to the next option starting with it
                const k = e.key.toLowerCase();
                const from = (isOpen && active ? items.indexOf(active) : select.selectedIndex) + 1;
                const hit = items.map((_, i) => items[(i + from) % items.length])
                    .find((li) => textOf(li).trim().toLowerCase().startsWith(k) && select.options[li.dataset.index].value !== '');
                if (hit) { if (!isOpen) open(); highlight(hit); }
            }
        });
    }

    menu.addEventListener('mousedown', (e) => e.preventDefault());   // keep focus on the control
    menu.addEventListener('click', (e) => {
        const li = e.target.closest('.hm-dd-opt');
        if (li) choose(li);
    });
    menu.addEventListener('mousemove', (e) => {
        const li = e.target.closest('.hm-dd-opt');
        if (li && li !== active) highlight(li);
    });

    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    field.classList.add('is-enhanced');
    select.after(ctl);
    field.appendChild(menu);
    if (combo) {
        const o = select.options[select.selectedIndex];
        if (o && o.value !== '') ctl.value = o.text;                // a value that was already chosen (e.g. old input)
    }
    paint();
});

document.addEventListener('click', (e) => { if (openField && !openField.contains(e.target)) closeMenu(); });
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(true); });
window.addEventListener('resize', () => closeMenu());