// Sign In / Sign Up page: panel slide + OTP flow (bina jQuery)
const card = document.querySelector('.au-card');
const token = document.querySelector('meta[name="csrf-token"]').content;
const resets = [];

async function post(url, body) {
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify(body),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const first = data.errors && Object.values(data.errors)[0][0];
        throw new Error(first || data.message || 'Something went wrong. Please try again.');
    }
    return data;
}

card.querySelectorAll('.au-form').forEach((form) => {
    const mode = form.dataset.mode;
    const panels = [...form.querySelectorAll('[data-step]')];
    const digits = [...form.querySelectorAll('.au-digit')];
    const resend = form.querySelector('[data-resend]');
    const message = form.querySelector('.au-msg');
    const steps = form.closest('.au-pane').querySelectorAll('.au-steps li');
    let step = panels[0].dataset.step;
    let timer;

    const say = (text, error = false) => {
        message.textContent = text;
        message.classList.toggle('is-error', error);
    };

    function go(name) {
        step = name;
        const index = panels.findIndex((p) => p.dataset.step === name);
        panels.forEach((p, i) => (p.hidden = i !== index));
        steps.forEach((li, i) => li.classList.toggle('is-active', i <= index));
    }

    function countdown(seconds) {
        clearInterval(timer);
        const tick = () => {
            resend.disabled = seconds > 0;
            resend.textContent = seconds > 0 ? `Resend in ${seconds}s` : 'Resend Code';
            if (seconds-- <= 0) clearInterval(timer);
        };
        tick();
        timer = setInterval(tick, 1000);
    }

    async function send() {
        const mobile = form.elements.mobile.value;
        if (!/^[6-9]\d{9}$/.test(mobile)) return say('Enter a valid 10-digit mobile number.', true);
        const type = mode === 'signup' ? form.elements.type.value : null;
        const data = await post(card.dataset.send, { mode, mobile, type });
        form.querySelector('[data-number]').textContent = mobile;
        digits.forEach((d) => (d.value = ''));
        go('otp');
        countdown(data.wait);
        say(data.test_otp ? `Local testing OTP: ${data.test_otp}` : 'OTP sent.');
        digits[0].focus();
    }

    async function verify() {
        const otp = digits.map((d) => d.value).join('');
        if (otp.length < 4) return say('Enter all 4 digits.', true);
        const data = await post(card.dataset.verify, { otp });
        say('Verified. Redirecting...');
        window.location.assign(data.redirect);
    }

    // double click / double Enter se do request na jayein
    let busy = false;
    async function run(action) {
        if (busy) return;
        busy = true;
        say('');
        const buttons = form.querySelectorAll('[type="submit"]');
        buttons.forEach((b) => (b.disabled = true));
        try { await action(); } catch (e) { say(e.message, true); }
        buttons.forEach((b) => (b.disabled = false));
        busy = false;
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (step === 'type') {
            go('mobile');
            form.elements.mobile.focus();
            return;
        }
        run(step === 'mobile' ? send : verify);
    });
    resend.addEventListener('click', () => run(send));
    form.querySelectorAll('[data-back]').forEach((button) => button.addEventListener('click', () => {
        go(button.dataset.back);
        say('');
        if (button.dataset.back === 'mobile') form.elements.mobile.focus();
    }));

    form.elements.mobile.addEventListener('input', (e) => { e.target.value = e.target.value.replace(/\D/g, '').slice(0, 10); });

    // typing, paste aur SMS autofill: jitne digit aaye utne boxes me baant do
    const fill = (from, text) => {
        const chars = [...text.replace(/\D/g, '')].slice(0, digits.length - from);
        chars.forEach((c, n) => (digits[from + n].value = c));
        if (chars.length) digits[Math.min(from + chars.length, digits.length - 1)].focus();
    };

    digits.forEach((box, i) => {
        box.addEventListener('focus', () => box.select());
        box.addEventListener('input', () => {
            const text = box.value;
            box.value = '';
            fill(i, text);
        });
        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !box.value && digits[i - 1]) digits[i - 1].focus();
        });
        box.addEventListener('paste', (e) => {
            e.preventDefault();
            fill(0, e.clipboardData.getData('text'));
        });
    });

    // sign up: mobile step par chuna hua type dikhao
    const typeName = form.querySelector('[data-type-name]');
    const showType = () => {
        if (typeName) typeName.textContent = form.querySelector('[name="type"]:checked + .au-type strong').textContent;
    };
    form.addEventListener('change', (e) => { if (e.target.name === 'type') showType(); });

    resets.push(() => { clearInterval(timer); form.reset(); showType(); go(panels[0].dataset.step); say(''); });
});

function show(signup) {
    card.classList.toggle('is-signup', signup);
    card.querySelector('[data-side-title]').textContent = signup ? 'Welcome back!' : 'New to Salarite?';
    card.querySelector('[data-side-text]').textContent = signup
        ? 'Already have an account? Sign in and continue where you left off.'
        : 'Create a free account and start applying to jobs.';
    document.querySelectorAll('[data-auth-link]').forEach((link) => {
        const active = link.dataset.authLink === (signup ? 'signup' : 'signin');
        link.classList.toggle('active', active);
        if (active) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
    });
    card.querySelector('[data-side-button]').textContent = signup ? 'Sign In' : 'Sign Up';
    document.title = `${signup ? 'Sign Up' : 'Sign In'} | Salarite`;
}

card.querySelector('[data-flip]').addEventListener('click', () => {
    const signup = !card.classList.contains('is-signup');
    resets.forEach((reset) => reset());
    show(signup);
    history.pushState(null, '', signup ? card.dataset.signup : card.dataset.signin);
});

window.addEventListener('popstate', () => {
    resets.forEach((reset) => reset());
    show(window.location.href === card.dataset.signup);
});
