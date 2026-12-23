{{--
    EMPLOYER HOME: hero. Left: copy, buttons and stats. Middle: illustration. Right: card with two working tabs
    ("Employer Enquiry" / "Sign In"). Tabs are switched by the small script at the bottom of this file (no build needed).
    Style: resources/css/pages/employer-home.css (classes start with eh-). Illustration: public/images/employer/hero-illustration.webp
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';

    // TODO: sample figure from the design. Replace with the real employer count before going live.
    $employerCount = '1,000+';
    // TODO: point to the real demo booking page / calendar link.
    $demoUrl = '#book-demo';
    // TODO: sample figures from the design. Replace with real numbers before going live.
    $stats = [['bi-people-fill', $employerCount, 'Employers Hiring'], ['bi-briefcase-fill', '100K+', 'Active Candidates'], ['bi-lightning-charge-fill', '20-Min', 'First Match']];

    // TODO: connect the enquiry form. Create a POST route named employer.enquiry.store
    //       (fields: name, email, phone, company, requirement, message). Until it exists the form only reloads this page.
    $enquiryOn = $has('employer.enquiry.store');
    // TODO: Sign In tab posts to the employer login route when the project has one (employer.login, else login).
    $loginRoute = $has('employer.login') ? 'employer.login' : ($has('login') ? 'login' : null);
    $forgotUrl  = $has('password.request') ? route('password.request') : '#';
    $needs = ['Tech / IT', 'HR', 'Sales', 'Marketing', 'Operations', 'Finance', 'Other'];
@endphp
<section class="eh-hero" aria-labelledby="ehTitle">
    <div class="eh-wrap">
        <div class="eh-top">
            <p class="eh-tag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>For Employers</p>

            <h1 class="eh-title" id="ehTitle">
                <span>Hire Smarter.</span>
                <span>Manage Better.</span>
                <span class="eh-title-grad">Grow Faster.</span>
            </h1>

            <p class="eh-lead">Salarite gives employers a single platform for recruitment, training, compliance, and employee management. Featuring Virtual HR&nbsp;&mdash; a dedicated remote HR professional.</p>
        </div>

        <div class="eh-art" aria-hidden="true">
            <img src="{{ asset('images/employer/hero-illustration.webp') }}" width="921" height="693" alt="" fetchpriority="high" decoding="async">
        </div>

        <div class="eh-bottom">
            <div class="eh-ctas">
                <x-home.btn :href="$link('employer.registration')">Get Started Free</x-home.btn>
                <a class="eh-demo" href="{{ $demoUrl }}">
                    <span class="eh-demo-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    <span>Book a <u>Demo</u></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <ul class="eh-stats">
                @foreach ($stats as [$icon, $num, $label])
                    <li>
                        <span class="eh-stat-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <span class="eh-stat-tx"><strong>{{ $num }}</strong><span>{{ $label }}</span></span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="eh-visual" id="ehCard">
            <div class="eh-card">
                <div class="eh-tabs" role="tablist" aria-label="Employer enquiry or sign in">
                    <button class="eh-tab is-active" type="button" role="tab" id="ehTabEnquiry" aria-selected="true" aria-controls="ehPanelEnquiry" data-eh-tab="enquiry"><i class="bi bi-envelope-fill" aria-hidden="true"></i>Employer Enquiry</button>
                    <button class="eh-tab" type="button" role="tab" id="ehTabSignin" aria-selected="false" aria-controls="ehPanelSignin" tabindex="-1" data-eh-tab="signin"><i class="bi bi-person-fill" aria-hidden="true"></i>Sign In</button>
                </div>

                <div class="eh-panels">
                    {{-- ===== tab 1: enquiry ===== --}}
                    <form class="eh-panel is-active" id="ehPanelEnquiry" role="tabpanel" aria-labelledby="ehTabEnquiry" method="{{ $enquiryOn ? 'POST' : 'GET' }}" action="{{ $enquiryOn ? route('employer.enquiry.store') : '#ehCard' }}">
                        @if ($enquiryOn) @csrf @endif
                        <div class="eh-form-head">
                            <h2 class="eh-form-title">Have a question? We&rsquo;re here to help!</h2>
                            <p class="eh-form-sub">Fill out the form and our team will get back to you shortly.</p>
                        </div>

                        <div class="eh-form-row">
                            <label class="eh-field">
                                <span class="eh-label">Full Name</span>
                                <span class="eh-input"><i class="bi bi-person-fill" aria-hidden="true"></i><input type="text" name="name" placeholder="e.g., Alex Johnson" autocomplete="name" required></span>
                            </label>
                            <label class="eh-field">
                                <span class="eh-label">Work Email</span>
                                <span class="eh-input"><i class="bi bi-envelope-fill" aria-hidden="true"></i><input type="email" name="email" placeholder="alex@work.com" autocomplete="email" required></span>
                            </label>
                        </div>
                        <div class="eh-form-row">
                            <label class="eh-field">
                                <span class="eh-label">Phone Number</span>
                                <span class="eh-input"><i class="bi bi-telephone-fill" aria-hidden="true"></i><input type="tel" name="phone" placeholder="+91 98765 43210" autocomplete="tel" required></span>
                            </label>
                            <label class="eh-field">
                                <span class="eh-label">Company Name</span>
                                <span class="eh-input"><i class="bi bi-building-fill" aria-hidden="true"></i><input type="text" name="company" placeholder="e.g., Salarite Corp" autocomplete="organization" required></span>
                            </label>
                        </div>
                        <label class="eh-field">
                            <span class="eh-label">Hiring Requirement</span>
                            <span class="eh-input"><i class="bi bi-tag-fill" aria-hidden="true"></i>
                                <select name="requirement" required>
                                    <option value="" selected disabled>Select hiring needs (e.g., Tech, HR, Sales...)</option>
                                    @foreach ($needs as $need)
                                        <option value="{{ $need }}">{{ $need }}</option>
                                    @endforeach
                                </select>
                                <i class="bi bi-chevron-down eh-caret" aria-hidden="true"></i>
                            </span>
                        </label>

                        <label class="eh-field eh-msg-field">
                            <span class="eh-label">Message / Comments <em>(optional)</em></span>
                            <span class="eh-input eh-input--area"><textarea name="message" rows="2" placeholder="Tell us what you are looking for..."></textarea></span>
                        </label>

                        <button class="eh-form-btn" type="submit"><i class="bi bi-send-fill" aria-hidden="true"></i>Submit Enquiry<i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                        <p class="eh-form-foot"><i class="bi bi-lock-fill" aria-hidden="true"></i>100% secure &amp; private. Our team responds within 2 hours.</p>
                    </form>

                    {{-- ===== tab 2: sign in ===== --}}
                    <form class="eh-panel" id="ehPanelSignin" role="tabpanel" aria-labelledby="ehTabSignin" inert method="POST" action="{{ $loginRoute ? route($loginRoute) : '#ehCard' }}" @unless ($loginRoute) data-eh-pending @endunless>
                        @if ($loginRoute) @csrf @endif
                        <div class="eh-form-head">
                            <h2 class="eh-form-title">Welcome back!</h2>
                            <p class="eh-form-sub">Sign in to post jobs, review candidates and manage your team.</p>
                        </div>

                        <label class="eh-field">
                            <span class="eh-label">Email or Phone</span>
                            <span class="eh-input"><i class="bi bi-person-fill" aria-hidden="true"></i><input type="text" name="login" placeholder="you@work.com" autocomplete="username" required></span>
                        </label>
                        <label class="eh-field">
                            <span class="eh-label eh-label--row">Password <a href="{{ $forgotUrl }}">Forgot password?</a></span>
                            <span class="eh-input"><i class="bi bi-lock-fill" aria-hidden="true"></i><input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                                <button class="eh-eye" type="button" aria-label="Show password" data-eh-eye><i class="bi bi-eye" aria-hidden="true"></i></button>
                            </span>
                        </label>

                        <label class="eh-check"><input type="checkbox" name="remember" value="1"><span>Keep me signed in</span></label>

                        <ul class="eh-perks">
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Post jobs in minutes</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Verified candidates</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Virtual HR support</li>
                        </ul>

                        <button class="eh-form-btn" type="submit"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Sign In</button>
                        <p class="eh-form-foot eh-form-foot--link">New to Salarite? <a href="{{ $link('employer.registration') }}">Register as an employer <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var card = document.getElementById('ehCard');
    if (!card) return;
    var tabs = [].slice.call(card.querySelectorAll('[data-eh-tab]'));
    var panels = { enquiry: document.getElementById('ehPanelEnquiry'), signin: document.getElementById('ehPanelSignin') };

    function show(name, focus) {
        tabs.forEach(function (t) {
            var on = t.getAttribute('data-eh-tab') === name;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            if (on && focus) t.focus();
        });
        Object.keys(panels).forEach(function (k) {
            var on = k === name;
            panels[k].inert = !on;
            panels[k].classList.toggle('is-active', on);
        });
    }
    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { show(t.getAttribute('data-eh-tab')); });
        t.addEventListener('keydown', function (e) {          /* arrow keys move between tabs */
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            e.preventDefault();
            show(tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length].getAttribute('data-eh-tab'), true);
        });
    });
    if (location.hash === '#signin') show('signin');


    var eye = card.querySelector('[data-eh-eye]');
    if (eye) eye.addEventListener('click', function () {
        var input = eye.parentNode.querySelector('input'), show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        eye.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        eye.firstElementChild.className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
    });

    /* until the login route exists the form must not send a password anywhere */
    var pending = card.querySelector('[data-eh-pending]');
    if (pending) pending.addEventListener('submit', function (e) { e.preventDefault(); });
})();
</script>
