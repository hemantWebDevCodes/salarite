{{-- EMPLOYER "Get Connected Now": details -> OTP -> done. Backend: Employer/LeadController (add your SMS provider there). --}}
@php
    $ready = \Illuminate\Support\Facades\Route::has('employer.lead.verify');
    $phone = config('employer.support_phone', '+91 8905987208');
    // [name, label, type, autocomplete, required, icon, placeholder]
    $fields = [
        ['organisation', 'Organisation name', 'text',  'organization',  true,  'bi-building',  'e.g., Salarite Corp'],
        ['website',      'Website (optional)', 'text', 'url',           false, 'bi-globe2',    'www.yourcompany.com'],
        ['name',         'Your name',         'text',  'name',          true,  'bi-person',    'e.g., Alex Johnson'],
        ['location',     'Location',          'text',  'address-level2', true, 'bi-geo-alt',   'e.g., Jaipur'],
        ['email',        'Work email',        'email', 'email',         true,  'bi-envelope',  'alex@work.com'],
        ['phone',        'Mobile number',     'tel',   'tel-national',  true,  'bi-telephone', '10-digit mobile number'],
    ];
@endphp
<section class="hm-section eh-cn" id="connect" aria-labelledby="ehCnTitle">
    <div class="hm-wrap eh-cn-box">
        <div class="eh-cn-copy">
            <h2 class="hm-title" id="ehCnTitle">Get Connected <em>Now</em></h2>
            <p>Easiest way to build your best-fit team! Connect with us for an effortless hiring process!</p>
            <a class="eh-cn-call" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i><span><small>Prefer to talk?</small>{{ $phone }}</span>
            </a>
        </div>

        <div class="eh-cn-panel" id="ehCn" data-send="{{ $ready ? route('employer.lead.otp') : '' }}" data-verify="{{ $ready ? route('employer.lead.verify') : '' }}">
            {{-- step 1: details --}}
            <form class="eh-cn-form" data-step="1">
                @foreach ($fields as [$key, $label, $type, $auto, $required, $icon, $hint])
                    <label>
                        <span class="eh-label">{{ $label }}</span>
                        <span class="eh-input">
                            <i class="bi {{ $icon }}" aria-hidden="true"></i>
                            <input type="{{ $type }}" name="{{ $key }}" placeholder="{{ $hint }}" autocomplete="{{ $auto }}" @if ($required) required @endif
                                   @if ($key === 'phone') inputmode="numeric" maxlength="10" pattern="[6-9][0-9]{9}" title="10-digit mobile number" @endif>
                        </span>
                    </label>
                @endforeach
                <p class="eh-cn-msg" role="alert" hidden></p>
                <button type="submit" class="eh-cn-btn">Send OTP <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                <p class="eh-cn-note"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i> We will send a 6-digit OTP to verify your number.</p>
            </form>

            {{-- step 2: OTP --}}
            <form class="eh-cn-step" data-step="2" hidden>
                <h3>Verify your number</h3>
                <p>Enter the 6-digit OTP sent to <b data-phone></b></p>
                <div class="eh-cn-otp">
                    @for ($i = 1; $i <= 6; $i++)
                        <input type="text" inputmode="numeric" maxlength="1" aria-label="OTP digit {{ $i }}" @if ($i === 1) autocomplete="one-time-code" @endif>
                    @endfor
                </div>
                <p class="eh-cn-test" hidden></p>
                <p class="eh-cn-msg" role="alert" hidden></p>
                <button type="submit" class="eh-cn-btn">Verify &amp; Submit</button>
                <div class="eh-cn-links">
                    <button type="button" data-back>Change number</button>
                    <button type="button" data-resend disabled>Resend OTP</button>
                </div>
            </form>

            {{-- step 3: done --}}
            <div class="eh-cn-step eh-cn-done" data-step="3" hidden tabindex="-1">
                <i class="bi bi-check-lg" aria-hidden="true"></i>
                <h3>Thank you!</h3>
                <p>Your number is verified. Our team will contact you soon.</p>
                <button type="button" class="eh-cn-btn" data-restart>Send another request</button>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(() => {
    const root = document.getElementById('ehCn');
    if (!root) return;
    const [details, verify, done] = root.querySelectorAll('[data-step]');
    const boxes = [...verify.querySelectorAll('.eh-cn-otp input')];
    const resend = verify.querySelector('[data-resend]');
    let timer;

    const go = (el) => [details, verify, done].forEach((s) => { s.hidden = s !== el; });
    const say = (step, text) => { const m = step.querySelector('.eh-cn-msg'); m.textContent = text || ''; m.hidden = !text; };

    const post = async (url, body) => {
        if (!url) throw new Error('The form is not connected yet. Please call us.');
        const res = await fetch(url, {
            method: 'POST', body,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(res.status === 419 ? 'The page has expired. Please refresh it.' : data.message || 'Something went wrong. Please try again.');
        return data;
    };

    const busy = async (step, button, work) => {
        say(step);
        button.disabled = true;
        try { await work(); } catch (e) { say(step, e.message); }
        button.disabled = false;
    };

    const countdown = (secs) => {
        clearInterval(timer);
        const tick = () => {
            resend.disabled = secs > 0;
            resend.textContent = secs > 0 ? `Resend OTP in ${secs}s` : 'Resend OTP';
            if (secs-- <= 0) clearInterval(timer);
        };
        tick();
        timer = setInterval(tick, 1000);
    };

    const sendOtp = async () => {
        const data = await post(root.dataset.send, new FormData(details));
        boxes.forEach((b) => { b.value = ''; });
        verify.querySelector('[data-phone]').textContent = '+91 ' + details.phone.value;
        const test = verify.querySelector('.eh-cn-test');
        test.hidden = !data.test_otp;
        test.textContent = data.test_otp ? `Local testing only. Your OTP is ${data.test_otp}` : '';
        go(verify);
        boxes[0].focus();
        countdown(data.wait || 30);
    };

    details.addEventListener('submit', (e) => { e.preventDefault(); busy(details, details.querySelector('.eh-cn-btn'), sendOtp); });
    resend.addEventListener('click', async () => {
        say(verify);
        resend.disabled = true;
        try { await sendOtp(); } catch (e) { say(verify, e.message); resend.disabled = false; }
    });

    const fill = (from, text) => {
        const digits = text.replace(/\D/g, '').slice(0, 6 - from);
        [...digits].forEach((d, i) => { boxes[from + i].value = d; });
        boxes[Math.min(from + digits.length, 5)].focus();
    };
    boxes.forEach((box, i) => {
        box.addEventListener('input', () => { const v = box.value; box.value = ''; fill(i, v); });
        box.addEventListener('paste', (e) => { e.preventDefault(); fill(i, e.clipboardData.getData('text')); });
        box.addEventListener('keydown', (e) => { if (e.key === 'Backspace' && !box.value && i) { boxes[i - 1].value = ''; boxes[i - 1].focus(); } });
    });

    verify.addEventListener('submit', (e) => {
        e.preventDefault();
        const otp = boxes.map((b) => b.value).join('');
        if (otp.length < 6) return say(verify, 'Please enter all 6 digits.');
        busy(verify, verify.querySelector('.eh-cn-btn'), async () => {
            const body = new FormData();
            body.append('otp', otp);
            await post(root.dataset.verify, body);
            clearInterval(timer);
            go(done);
            done.focus();
        });
    });

    verify.querySelector('[data-back]').addEventListener('click', () => { clearInterval(timer); go(details); details.phone.focus(); });
    done.querySelector('[data-restart]').addEventListener('click', () => { details.reset(); go(details); });
})();
</script>
@endpush
