/* HOME "Latest Jobs": category tabs that filter the job cards (no reload).
   Markup: components/home/featured-jobs.blade.php   Style: css/pages/home.css (hm-jt, hm-jb)
   Each card <li data-cat="..."> is shown when its category matches the active tab ("all" shows everything). */
document.querySelectorAll('[data-jobs-tabs]').forEach((root) => {
    const tabs = [...root.querySelectorAll('.hm-jt-tab')];
    const items = [...root.querySelectorAll('.gs-track > li')];
    const track = root.querySelector('.gs-track');
    const empty = root.querySelector('.hm-jt-empty');
    const name = root.querySelector('[data-jt-name]');

    const select = (tab, focus) => {
        const cat = tab.dataset.cat;
        tabs.forEach((t) => {
            const on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
        });
        let shown = 0;
        items.forEach((li) => {
            const show = cat === 'all' || li.dataset.cat === cat;
            li.hidden = !show;
            if (show) shown++;
        });
        if (empty) { empty.hidden = shown > 0; if (name) name.textContent = tab.textContent.trim(); }
        if (track) { track.scrollLeft = 0; track.dispatchEvent(new Event('scroll')); }   /* tell the phone slider to recount its dots */
        if (focus) tab.focus();
        if (focus || tab.offsetParent) tab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    };

    tabs.forEach((t) => t.addEventListener('click', () => select(t)));
    root.querySelector('.hm-jt-bar').addEventListener('keydown', (e) => {
        const i = tabs.indexOf(document.activeElement);
        if (i < 0) return;
        let n = -1;
        if (e.key === 'ArrowRight') n = (i + 1) % tabs.length;
        else if (e.key === 'ArrowLeft') n = (i - 1 + tabs.length) % tabs.length;
        else if (e.key === 'Home') n = 0;
        else if (e.key === 'End') n = tabs.length - 1;
        if (n < 0) return;
        e.preventDefault();
        select(tabs[n], true);
    });
});
