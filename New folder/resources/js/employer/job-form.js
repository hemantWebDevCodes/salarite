/* Create Job form: tag input, description editor, live validation, progress and preview.
   Plain JavaScript. Runs only on the page that has #jobForm. */
(function () {
    var form = document.getElementById('jobForm');
    if (!form) return;

    var $ = function (s, r) { return (r || form).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || form).querySelectorAll(s)); };

    var submitting = false;
    var dirty = false;

    /* ---------- skills: tag input ---------- */
    $$('[data-tags]').forEach(function (box) {
        var name = box.getAttribute('data-name');
        var max = parseInt(box.getAttribute('data-max'), 10) || 20;
        var inner = $('.jf-tags-box', box);
        var input = $('input[type="text"]', box);

        function values() { return $$('.jf-tag b', box).map(function (b) { return b.textContent.toLowerCase(); }); }

        function bindRemove(tag) {
            $('button', tag).addEventListener('click', function () { tag.remove(); input.focus(); changed(); });
        }
        $$('.jf-tag', box).forEach(bindRemove);

        function add(raw) {
            var v = raw.replace(/\s+/g, ' ').trim();
            if (!v || values().indexOf(v.toLowerCase()) !== -1 || $$('.jf-tag', box).length >= max) return;
            var tag = document.createElement('span');
            tag.className = 'jf-tag';
            var b = document.createElement('b'); b.textContent = v;
            var btn = document.createElement('button'); btn.type = 'button'; btn.setAttribute('aria-label', 'Remove ' + v);
            btn.innerHTML = '<i class="bi bi-x" aria-hidden="true"></i>';
            var hid = document.createElement('input'); hid.type = 'hidden'; hid.name = name; hid.value = v;
            tag.appendChild(b); tag.appendChild(btn); tag.appendChild(hid);
            inner.insertBefore(tag, input);
            bindRemove(tag);
            changed();
        }

        function flush() { input.value.split(',').forEach(add); input.value = ''; }

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); flush(); }
            if (e.key === 'Backspace' && !input.value) { var t = $$('.jf-tag', box).pop(); if (t) { t.remove(); changed(); } }
        });
        input.addEventListener('change', flush);   // picking a suggestion from the list
        input.addEventListener('blur', flush);
        inner.addEventListener('click', function (e) { if (e.target === inner) input.focus(); });
    });

    /* ---------- description editor ---------- */
    var editable = $('.jf-editable');
    var textarea = $('#jfDescription');
    var counter = $('#jfCount');
    var ALLOWED = { P: 1, BR: 1, B: 1, STRONG: 1, I: 1, EM: 1, U: 1, UL: 1, OL: 1, LI: 1, A: 1, DIV: 1 };

    function sanitize(html) {
        var doc = new DOMParser().parseFromString('<div>' + html + '</div>', 'text/html');
        (function walk(node) {
            Array.prototype.slice.call(node.childNodes).forEach(function (n) {
                if (n.nodeType === 8) { n.remove(); return; }
                if (n.nodeType !== 1) return;
                if (n.tagName === 'SCRIPT' || n.tagName === 'STYLE') { n.remove(); return; }
                walk(n);
                if (!ALLOWED[n.tagName]) {
                    while (n.firstChild) n.parentNode.insertBefore(n.firstChild, n);
                    n.remove();
                    return;
                }
                Array.prototype.slice.call(n.attributes).forEach(function (a) {
                    var keep = n.tagName === 'A' && a.name === 'href' && /^(https?:|mailto:)/i.test(a.value);
                    if (!keep) n.removeAttribute(a.name);
                });
                if (n.tagName === 'A') { n.setAttribute('target', '_blank'); n.setAttribute('rel', 'noopener'); }
            });
        })(doc.body.firstChild);
        return doc.body.firstChild.innerHTML;
    }
    function editorText() { return (editable.textContent || '').replace(/\s+/g, ' ').trim(); }
    function syncEditor() {
        textarea.value = editorText() ? sanitize(editable.innerHTML) : '';
        counter.textContent = editorText().length + ' characters';
    }
    if (textarea.value) editable.innerHTML = sanitize(textarea.value.replace(/\n/g, '<br>'));
    syncEditor();

    editable.addEventListener('input', function () { syncEditor(); changed(); });
    editable.addEventListener('paste', function (e) {            // paste as plain text only
        e.preventDefault();
        var text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });
    $$('.jf-toolbar [data-cmd]').forEach(function (btn) {
        btn.addEventListener('mousedown', function (e) { e.preventDefault(); });   // keep the text selection
        btn.addEventListener('click', function () {
            var cmd = btn.getAttribute('data-cmd');
            editable.focus();
            if (cmd === 'createLink') {
                var url = window.prompt('Link address (https://...)');
                if (!url || !/^(https?:\/\/|mailto:)/i.test(url)) return;
                document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            syncEditor(); changed();
        });
    });

    /* ---------- candidate locations: select / deselect all + add any other location ---------- */
    var locWrap = $('#jfCLocChips');
    function locBoxes() { return $$('input[name="cand_locations[]"]'); }   // read live: custom chips are added later
    function locCount() {
        var n = locBoxes().filter(function (b) { return b.checked; }).length;
        $('#jfCLocCount').textContent = n ? '(' + n + ' selected)' : '';
    }
    $('#jfLocAll').addEventListener('click', function () { locBoxes().forEach(function (b) { b.checked = true; }); locCount(); changed(); });
    $('#jfLocNone').addEventListener('click', function () { locBoxes().forEach(function (b) { b.checked = false; }); locCount(); changed(); });
    locWrap.addEventListener('change', locCount);

    var newLoc = $('#jfCLocNew');
    function addCandLocation() {
        var v = newLoc.value.replace(/\s+/g, ' ').trim();
        if (!v) return;
        var existing = locBoxes().filter(function (b) { return b.value.toLowerCase() === v.toLowerCase(); })[0];
        if (existing) { existing.checked = true; }           // already there: just select it
        else {
            var label = document.createElement('label'); label.className = 'jf-chip is-new';
            var box = document.createElement('input'); box.type = 'checkbox'; box.name = 'cand_locations[]'; box.value = v; box.checked = true;
            var span = document.createElement('span'); span.textContent = v;
            label.appendChild(box); label.appendChild(span);
            locWrap.appendChild(label);
        }
        newLoc.value = '';
        locCount(); changed();
    }
    $('#jfCLocAdd').addEventListener('click', addCandLocation);
    newLoc.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); addCandLocation(); } });
    locCount();

    /* ---------- job location: pick from the list or type any location ---------- */
    (function () {
        var box = $('[data-loc]');
        if (!box) return;
        var input = $('input', box), list = $('.jf-loc-list', box), toggle = $('.jf-loc-toggle', box);
        var options = [];
        try { options = JSON.parse(box.getAttribute('data-options')) || []; } catch (e) {}
        var active = -1;

        function items() { return $$('li[role="option"]', list); }
        function setActive(i) {
            var its = items();
            its.forEach(function (li) { li.classList.remove('is-active'); li.setAttribute('aria-selected', 'false'); });
            active = its.length ? (i + its.length) % its.length : -1;
            if (active >= 0) { its[active].classList.add('is-active'); its[active].setAttribute('aria-selected', 'true'); its[active].scrollIntoView({ block: 'nearest' }); }
        }
        function open() { list.hidden = false; box.classList.add('is-open'); input.setAttribute('aria-expanded', 'true'); }
        function close() { list.hidden = true; box.classList.remove('is-open'); input.setAttribute('aria-expanded', 'false'); active = -1; }
        function choose(v) { input.value = v; close(); input.dispatchEvent(new Event('change', { bubbles: true })); changed(); }

        function render(filter) {
            var q = (filter || '').trim().toLowerCase();
            list.textContent = '';
            var shown = options.filter(function (o) { return !q || o.toLowerCase().indexOf(q) !== -1; });
            shown.forEach(function (o) {
                var li = document.createElement('li'); li.setAttribute('role', 'option'); li.textContent = o;
                if (o.toLowerCase() === input.value.trim().toLowerCase()) li.classList.add('is-picked');
                li.addEventListener('mousedown', function (e) { e.preventDefault(); choose(o); });
                list.appendChild(li);
            });
            var typed = (filter || '').trim();
            if (typed && !options.some(function (o) { return o.toLowerCase() === typed.toLowerCase(); })) {   // any other location
                var add = document.createElement('li'); add.setAttribute('role', 'option'); add.className = 'is-custom';
                add.innerHTML = '<i class="bi bi-plus-circle" aria-hidden="true"></i><span></span>';
                add.lastChild.textContent = 'Use “' + typed + '”';
                add.addEventListener('mousedown', function (e) { e.preventDefault(); choose(typed); });
                list.appendChild(add);
            }
            if (!list.children.length) { var none = document.createElement('li'); none.className = 'is-empty'; none.textContent = 'Start typing a location'; list.appendChild(none); }
            active = -1;
        }

        input.addEventListener('focus', function () { render(''); open(); });          // show the full list on focus
        input.addEventListener('input', function () { render(input.value); open(); });
        input.addEventListener('blur', function () { input.value = input.value.replace(/\s+/g, ' ').trim(); close(); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); if (list.hidden) { render(''); open(); } setActive(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
            else if (e.key === 'Escape') { close(); }
            else if (e.key === 'Enter') {
                e.preventDefault();                                                   // Enter never submits the form from this box
                var its = items();
                if (active >= 0 && its[active]) { its[active].dispatchEvent(new MouseEvent('mousedown', { bubbles: true, cancelable: true })); }
                else if (input.value.trim()) { choose(input.value.trim()); }
            }
        });
        toggle.addEventListener('mousedown', function (e) {
            e.preventDefault();
            if (list.hidden) { input.focus(); render(''); open(); } else { close(); }
        });
    })();

    /* ---------- upload a document: its text goes into the Job description ---------- */
    (function () {
        var box = $('#jfUpload');
        if (!box) return;
        var file = $('#jfDocFile'), info = $('#jfDocInfo'), nameEl = $('#jfDocName'), err = $('#jfDocErr'), drop = $('.jf-drop', box);
        var busy = false;

        function esc(t) { return t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
        // plain text -> simple HTML: blank line = new paragraph, lines starting with - * or a bullet = list
        function toHtml(text) {
            var out = [], list = [];
            function flush() { if (list.length) { out.push('<ul>' + list.join('') + '</ul>'); list = []; } }
            text.replace(/\r/g, '').split('\n').forEach(function (raw) {
                var line = raw.trim();
                if (!line) { flush(); return; }
                var m = line.match(/^(?:[-*\u2022\u25CF\u25AA]|\d+[.)])\s+(.*)$/);
                if (m) { list.push('<li>' + esc(m[1]) + '</li>'); return; }
                flush(); out.push('<p>' + esc(line) + '</p>');
            });
            flush();
            return out.join('');
        }
        function fail(msg) { err.textContent = msg; box.classList.add('has-error'); }
        function reset() { err.textContent = ''; box.classList.remove('has-error'); }

        function send(f) {
            if (busy) return;
            reset();
            if (!/\.(pdf|docx|txt)$/i.test(f.name)) { fail('Please upload a PDF, DOCX or TXT file.'); return; }
            if (f.size > 4 * 1024 * 1024) { fail('File must be 4 MB or less.'); return; }

            // asked before overwriting what the employer already typed
            if (editorText() && !window.confirm('This will replace the description you have written. Continue?')) { file.value = ''; return; }

            busy = true; box.classList.add('is-busy'); drop.querySelector('.jf-drop-btn').textContent = 'Reading...';
            var fd = new FormData(); fd.append('document', f);
            fetch(box.getAttribute('data-url'), { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': box.getAttribute('data-token'), 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; }); })
                .then(function (res) {
                    if (!res.ok || !res.j.success) {
                        var m = res.j && (res.j.message || (res.j.errors && res.j.errors.document && res.j.errors.document[0]));
                        fail(m || 'We could not read this file. Please try another one.');
                        return;
                    }
                    editable.innerHTML = sanitize(toHtml(res.j.text));
                    syncEditor(); changed();
                    nameEl.textContent = res.j.name || f.name;
                    info.hidden = false;
                    var f2 = editable.closest('.jf-field'); if (f2) show(f2, '');
                })
                .catch(function () { fail('Upload failed. Please check your connection and try again.'); })
                .then(function () { busy = false; box.classList.remove('is-busy'); drop.querySelector('.jf-drop-btn').textContent = 'Choose file'; file.value = ''; });
        }

        file.addEventListener('change', function () { if (file.files[0]) send(file.files[0]); });
        drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); file.click(); } });
        ['dragenter', 'dragover'].forEach(function (n) { drop.addEventListener(n, function (e) { e.preventDefault(); box.classList.add('is-over'); }); });
        ['dragleave', 'drop'].forEach(function (n) { drop.addEventListener(n, function (e) { e.preventDefault(); box.classList.remove('is-over'); }); });
        drop.addEventListener('drop', function (e) { var f = e.dataTransfer && e.dataTransfer.files[0]; if (f) send(f); });
        $('#jfDocClear').addEventListener('click', function () { info.hidden = true; nameEl.textContent = ''; reset(); });
    })();

    /* ---------- experience only matters for "Experience" jobs ---------- */
    var expField = $('[data-exp]');
    function syncExp() {
        var picked = $$('input[name="job_for[]"]:checked').map(function (c) { return c.value; });
        var off = picked.length > 0 && picked.indexOf('experience') === -1;
        $$('select', expField).forEach(function (s) { s.disabled = off; });
        expField.classList.toggle('is-off', off);
        $('[data-exp-note]', expField).hidden = !off;
    }
    $$('input[name="job_for[]"]').forEach(function (c) { c.addEventListener('change', syncExp); });
    syncExp();

    /* ---------- contact number: digits only ---------- */
    var phone = $('#jfPhone');
    phone.addEventListener('input', function () { phone.value = phone.value.replace(/\D/g, '').slice(0, 10); });

    /* ---------- salary in words (helps avoid a missing zero) ---------- */
    function inr(n) { return n.toLocaleString('en-IN'); }
    function words(n) {
        if (n >= 10000000) return (n / 10000000).toFixed(2).replace(/\.?0+$/, '') + ' Cr';
        if (n >= 100000) return (n / 100000).toFixed(2).replace(/\.?0+$/, '') + ' Lakh';
        return inr(n);
    }
    function salaryNote() {
        var a = parseInt($('#jfSalMin').value, 10), b = parseInt($('#jfSalMax').value, 10);
        var el = $('[data-salary-words]');
        el.textContent = (a >= 0 && b >= 0) ? 'That is ₹' + words(a) + ' to ₹' + words(b) + ' per year.' : '';
    }

    /* ---------- validation ---------- */
    function totalMonths(prefix, which) {
        var y = $('[name="' + prefix + which + '_years"]').value, m = $('[name="' + prefix + which + '_months"]').value;
        if (y === '' && m === '') return null;
        return (parseInt(y || 0, 10) * 12) + parseInt(m || 0, 10);
    }

    function fieldError(f) {
        var kind = f.getAttribute('data-kind') || 'value';
        var msg = f.getAttribute('data-msg') || 'This field is required';
        if (kind === 'checks') return $$('input:checked', f).length ? '' : msg;
        if (kind === 'tags') return $$('.jf-tag', f).length ? '' : msg;
        if (kind === 'editor') return editorText().length >= 30 ? '' : msg;
        var c = $('input:not([type="hidden"]), select', f);
        if (!c || c.disabled) return '';
        var v = c.value.trim();
        if (!v) return msg;
        if (c.name === 'phone' && !/^[6-9]\d{9}$/.test(v)) return 'Enter a valid 10-digit mobile number';
        if (c.name === 'vacancies' && (+v < 1 || +v > 999)) return 'Enter a number from 1 to 999';
        return '';
    }

    // range checks that are not "required": returns [fieldElement, message] or null
    function rangeErrors() {
        var out = [];
        [['salary_min', 'salary_max'], ['cand_salary_min', 'cand_salary_max']].forEach(function (p) {
            var a = $('[name="' + p[0] + '"]').value, b = $('[name="' + p[1] + '"]').value;
            if (a !== '' && b !== '' && +b < +a) out.push([$('[name="' + p[1] + '"]').closest('.jf-field'), 'Maximum salary must be at least the minimum']);
        });
        [['', 'exp'], ['cand_', 'cand_exp']].forEach(function (p) {
            var prefix = p[1] + '_';
            var lo = totalMonths(prefix, 'min'), hi = totalMonths(prefix, 'max');
            if (lo !== null && hi !== null && hi < lo && !$('[name="' + prefix + 'max_years"]').disabled) {
                out.push([$('[name="' + prefix + 'max_years"]').closest('.jf-field'), 'Maximum experience must be at least the minimum']);
            }
        });
        return out;
    }

    function show(f, text) {
        var e = $('[data-err]', f);
        if (e) e.textContent = text;
        f.classList.toggle('has-error', !!text);
    }

    function validate(draftOnly) {
        var bad = [];
        $$('.jf-field:not([data-req])').forEach(function (f) { if ($('[data-err]', f)) show(f, ''); });
        $$('.jf-field[data-req]').forEach(function (f) {
            var isTitle = f.querySelector('[name="title"]');
            if (draftOnly && !isTitle) { show(f, ''); return; }
            var t = fieldError(f);
            show(f, t);
            if (t) bad.push(f);
        });
        if (!draftOnly) {
            rangeErrors().forEach(function (r) { show(r[0], r[1]); if (bad.indexOf(r[0]) === -1) bad.push(r[0]); });
        }
        return bad;
    }

    /* ---------- progress ----------
       Every card has its own share (data-weight on the card, Job basics has the biggest).
       A card gives its full share when all its fields are done, or part of it for the fields done so far.
       Cards with required fields count those; optional cards count the fields that are filled. */
    var checklist = {};
    $$('#jfChecklist [data-check]').forEach(function (li) { checklist[li.getAttribute('data-check')] = li; });
    var cards = $$('.jf-card[data-card]');

    function filled(f) {
        if ($('[type="checkbox"]', f)) return !!$('input:checked', f);
        if ($('.jf-tags-box', f)) return !!$('.jf-tag', f);
        var c = $('input:not([type="hidden"]), select', f);
        return !!(c && !c.disabled && c.value.trim() !== '');
    }

    // share of one card that is done, 0 to 1
    function cardRatio(card) {
        var req = $$('.jf-field[data-req]', card);
        if (req.length) return req.filter(function (f) { return fieldError(f) === ''; }).length / req.length;
        var all = $$('.jf-field', card).filter(function (f) { return $('input, select', f); });
        return all.length ? all.filter(filled).length / all.length : 0;
    }

    function progress() {
        var total = 0, got = 0;
        cards.forEach(function (card) {
            var w = parseFloat(card.getAttribute('data-weight')) || 0;
            var r = cardRatio(card);
            total += w; got += w * r;
            var li = checklist[card.getAttribute('data-card')];
            if (li) li.classList.toggle('is-done', r === 1);
        });
        var pct = total ? Math.round(got / total * 100) : 0;
        $('#jfPct').textContent = pct + '%';
        $('#jfPctText').textContent = pct === 100 ? 'ready to post' : 'complete';
        $('#jfMeter').style.width = pct + '%';
        $('.jf-meter').setAttribute('aria-valuenow', pct);
    }

    var timer;
    function changed() { dirty = true; clearTimeout(timer); timer = setTimeout(function () { progress(); salaryNote(); }, 80); }

    // re-check a field that already shows an error, so the message disappears as soon as it is fixed
    function recheck(e) {
        var f = e.target.closest && e.target.closest('.jf-field');
        if (f && f.classList.contains('has-error')) {
            if (f.hasAttribute('data-req')) show(f, fieldError(f));
            else { var r = rangeErrors().filter(function (x) { return x[0] === f; })[0]; show(f, r ? r[1] : ''); }
        }
        changed();
    }
    form.addEventListener('input', recheck);
    form.addEventListener('change', recheck);

    form.addEventListener('submit', function (e) {
        var draft = e.submitter && e.submitter.value === 'draft';
        syncEditor();
        var bad = validate(draft);
        if (bad.length) {
            e.preventDefault();
            var first = bad[0];
            first.scrollIntoView({ behavior: 'smooth', block: 'center' });
            var focusable = $('input:not([type="hidden"]), select, [contenteditable]', first);
            if (focusable) setTimeout(function () { focusable.focus({ preventScroll: true }); }, 250);
            return;
        }
        submitting = true;
    });

    window.addEventListener('beforeunload', function (e) {
        if (dirty && !submitting) { e.preventDefault(); e.returnValue = ''; }
    });

    /* ---------- preview popup ---------- */
    var modal = document.getElementById('jfPreview');
    function val(n) { var el = $('[name="' + n + '"]'); return el ? el.value.trim() : ''; }
    function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }

    function expText(prefix) {
        var lo = totalMonths(prefix, 'min'), hi = totalMonths(prefix, 'max');
        function f(m) { var y = Math.floor(m / 12), mo = m % 12; return (y ? y + ' yr' : '') + (y && mo ? ' ' : '') + (mo ? mo + ' mo' : (y ? '' : '0')); }
        if (lo === null && hi === null) return '';
        if (lo !== null && hi !== null) return f(lo) + ' to ' + f(hi);
        return lo !== null ? 'From ' + f(lo) : 'Up to ' + f(hi);
    }

    function row(label, value) {
        if (!value) return null;
        var r = el('div', 'jf-pv-row'); r.appendChild(el('small', '', label)); r.appendChild(el('b', '', value)); return r;
    }

    if (modal) modal.addEventListener('show.bs.modal', function () {
        syncEditor();
        var body = $('#jfPreviewBody', document);
        body.textContent = '';
        document.getElementById('jfPreviewTitle').textContent = val('title') || 'Untitled job';

        var tags = el('div', 'jf-pv-tags');
        [val('employment_type'), val('workplace_type'), val('location')].forEach(function (t) { if (t) tags.appendChild(el('span', '', t)); });
        $$('input[name="job_for[]"]:checked').forEach(function (c) { tags.appendChild(el('span', 'is-alt', c.nextElementSibling.textContent)); });
        if (tags.children.length) body.appendChild(tags);

        var salary = (val('salary_min') && val('salary_max')) ? '₹' + words(+val('salary_min')) + ' to ₹' + words(+val('salary_max')) + ' per year' : '';
        var grid = el('div', 'jf-pv-grid');
        [row('Salary', salary), row('Experience', expText('exp_') ? expText('exp_') : ''), row('Vacancies', val('vacancies')),
         row('Role', val('role')), row('Functional area', val('functional_area')), row('Industry', val('industry')),
         row('Qualification', val('qualification')), row('Contact', val('phone') ? '+91 ' + val('phone') : '')]
            .forEach(function (r) { if (r) grid.appendChild(r); });
        body.appendChild(grid);

        var skills = $$('.jf-tag b').map(function (b) { return b.textContent; });
        if (skills.length) {
            body.appendChild(el('h3', 'jf-pv-h', 'Key skills'));
            var sk = el('div', 'jf-pv-tags'); skills.forEach(function (s) { sk.appendChild(el('span', '', s)); }); body.appendChild(sk);
        }

        body.appendChild(el('h3', 'jf-pv-h', 'Job description'));
        var d = el('div', 'jf-pv-desc');
        if (editorText()) d.innerHTML = sanitize(editable.innerHTML); else d.appendChild(el('em', '', 'No description yet.'));
        body.appendChild(d);

        var cand = [row('Preferred industry', val('cand_industry')), row('Preferred role', val('cand_role')), row('Functional area', val('cand_functional_area')),
            row('Qualification', val('cand_qualification')), row('Notice period', val('notice_period')), row('Experience', expText('cand_exp_')),
            row('Locations', $$('input[name="cand_locations[]"]:checked').map(function (c) { return c.value; }).join(', '))].filter(Boolean);
        if (cand.length) {
            body.appendChild(el('h3', 'jf-pv-h', 'Desired candidate'));
            var g2 = el('div', 'jf-pv-grid'); cand.forEach(function (r) { g2.appendChild(r); }); body.appendChild(g2);
        }
    });

    /* first paint: show errors the server sent, then progress */
    progress(); salaryNote();
    var firstErr = $('.jf-field.has-error');
    if (firstErr) firstErr.scrollIntoView({ block: 'center' });
})();
