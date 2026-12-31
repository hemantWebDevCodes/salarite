<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mode === 'signup' ? 'Sign Up' : 'Sign In' }} | Salarite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/auth/auth.css', 'resources/js/app.js', 'resources/js/auth/auth.js'])
</head>
<body class="au">
@include('components.header', ['guest' => true])

<main class="au-card {{ $mode === 'signup' ? 'is-signup' : '' }}"
      data-send="{{ route('auth.otp') }}" data-verify="{{ route('auth.verify') }}"
      data-signin="{{ route('login') }}" data-signup="{{ route('candidate.register') }}">

    <div class="au-forms">
        <x-brand-logo class="au-logo" />

        <section class="au-pane au-pane--signin" data-pane="signin" aria-labelledby="au-signin-title">
            <header class="au-head">
                <h1 id="au-signin-title">Sign In</h1>
                <p>Login with your mobile number</p>
            </header>

            <ol class="au-steps" aria-label="Progress">
                <li class="is-active"><span>1</span>Mobile</li>
                <li><span>2</span>OTP</li>
            </ol>

            <form class="au-form" data-mode="signin" novalidate>
                <div data-step="mobile">
                <label class="au-label" for="au-signin-mobile">Mobile Number</label>
                <div class="au-input">
                    <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                    <b>+91</b>
                    <input id="au-signin-mobile" name="mobile" type="tel" inputmode="numeric" maxlength="10" autocomplete="tel-national" placeholder="Enter mobile number">
                </div>
                <button type="submit" class="hm-btn hm-btn--pill au-btn"><span>Send Code</span><span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></button>
                </div>

                <div data-step="otp" hidden>
                <p class="au-sent">Enter the OTP sent to <strong>+91 <span data-number></span></strong></p>
                <div class="au-otp">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 1" autocomplete="one-time-code">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 2">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 3">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 4">
                </div>
                <div class="au-links">
                    <button type="button" class="au-link" data-back="mobile">Change number</button>
                    <button type="button" class="au-link" data-resend disabled>Resend Code</button>
                </div>
                <button type="submit" class="hm-btn hm-btn--pill au-btn"><span>Login</span><span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></button>
                </div>

                <p class="au-msg" role="status" aria-live="polite"></p>
            </form>
        </section>

        <section class="au-pane au-pane--signup" data-pane="signup" aria-labelledby="au-signup-title">
            <header class="au-head">
                <h1 id="au-signup-title">Create your account</h1>
            </header>

            <ol class="au-steps" aria-label="Progress">
                <li class="is-active"><span>1</span>Profile</li>
                <li><span>2</span>Mobile</li>
                <li><span>3</span>OTP</li>
            </ol>

            <form class="au-form" data-mode="signup" novalidate>
                <div data-step="type">
                <fieldset class="au-types">
                    <legend>Which one describes you?</legend>
                    <label>
                        <input type="radio" name="type" value="fresher" checked>
                        <span class="au-type">
                            <i class="bi bi-mortarboard" aria-hidden="true"></i>
                            <span><strong>Fresher</strong><small>Starting my career</small></span>
                        </span>
                    </label>
                    <label>
                        <input type="radio" name="type" value="experienced">
                        <span class="au-type">
                            <i class="bi bi-briefcase" aria-hidden="true"></i>
                            <span><strong>Experienced</strong><small>I have work experience</small></span>
                        </span>
                    </label>
                    <label>
                        <input type="radio" name="type" value="intern">
                        <span class="au-type">
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                            <span><strong>Intern</strong><small>Looking for internship</small></span>
                        </span>
                    </label>
                </fieldset>
                <button type="submit" class="hm-btn hm-btn--pill au-btn"><span>Continue</span><span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></button>
                </div>

                <div data-step="mobile" hidden>
                <p class="au-chosen">Signing up as <strong data-type-name>Fresher</strong> <button type="button" class="au-link" data-back="type">Change</button></p>
                <label class="au-label" for="au-signup-mobile">Mobile Number</label>
                <div class="au-input">
                    <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                    <b>+91</b>
                    <input id="au-signup-mobile" name="mobile" type="tel" inputmode="numeric" maxlength="10" autocomplete="tel-national" placeholder="Enter mobile number">
                </div>
                <button type="submit" class="hm-btn hm-btn--pill au-btn"><span>Send Code</span><span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></button>
                </div>

                <div data-step="otp" hidden>
                <p class="au-sent">Enter the OTP sent to <strong>+91 <span data-number></span></strong></p>
                <div class="au-otp">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 1" autocomplete="one-time-code">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 2">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 3">
                    <input class="au-digit" type="text" inputmode="numeric" aria-label="OTP digit 4">
                </div>
                <div class="au-links">
                    <button type="button" class="au-link" data-back="mobile">Change number</button>
                    <button type="button" class="au-link" data-resend disabled>Resend Code</button>
                </div>
                <button type="submit" class="hm-btn hm-btn--pill au-btn"><span>Submit</span><span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></button>
                </div>

                <p class="au-msg" role="status" aria-live="polite"></p>
            </form>
            <p class="au-privacy">By creating an account, you are agreeing to our <a href="#">Privacy Policy</a>.</p>
        </section>

        <p class="au-employer">Hiring talent? <a href="{{ route('employer.home') }}">Go to Salarite for Employers</a></p>
    </div>

    <aside class="au-side">
        <div class="au-side-text">
            <h2 data-side-title>{{ $mode === 'signup' ? 'Welcome back!' : 'New to Salarite?' }}</h2>
            <p data-side-text>{{ $mode === 'signup' ? 'Already have an account? Sign in and continue where you left off.' : 'Create a free account and start applying to jobs.' }}</p>
            <button type="button" class="hm-btn hm-btn--pill au-flip" data-flip>
                <span data-side-button>{{ $mode === 'signup' ? 'Sign In' : 'Sign Up' }}</span>
                <span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
            </button>
        </div>
        <svg aria-hidden="true" viewBox="0 0 380 240" class="au-art">
<ellipse cx="190" cy="222" rx="180" ry="12" fill="#1F0F66" opacity="0.5"></ellipse>
<g fill="#8B66F0"><path d="M50 176C20 160 6 134 8 116c26 8 42 34 42 60z"></path><path d="M50 172C32 130 36 92 50 70c18 26 18 68 0 102z" fill="#A586FA"></path><path d="M52 176c0-28 18-52 42-58 0 24-14 48-42 58z"></path></g>
<path d="M26 174h50l-7 46H33z" fill="#DED6FF"></path><rect x="23" y="170" width="56" height="10" rx="4" fill="#F4F1FF"></rect>
<rect x="104" y="46" width="208" height="150" rx="12" fill="#7C58E8"></rect>
<rect x="114" y="56" width="188" height="130" rx="6" fill="#F4F2FF"></rect>
<circle cx="198" cy="104" r="32" fill="#D9D0FC"></circle><circle cx="198" cy="95" r="12" fill="#5630C8"></circle><path d="M176 125c4-24 40-24 44 0q-22 18-44 0z" fill="#5630C8"></path>
<rect x="150" y="148" width="96" height="22" rx="11" fill="#FFFFFF" stroke="#CFC4FA" stroke-width="2"></rect>
<g fill="#5630C8"><circle cx="168" cy="159" r="4"></circle><circle cx="183" cy="159" r="4"></circle><circle cx="198" cy="159" r="4"></circle><circle cx="213" cy="159" r="4"></circle><circle cx="228" cy="159" r="4"></circle></g>
<path d="M92 196h232l26 18q2 8-10 8H94q-12 0-10-8z" fill="#9474F5"></path><rect x="178" y="201" width="66" height="8" rx="4" fill="#6846D8"></rect>
<path d="M316 108l40 14v34c0 28-18 44-40 54-22-10-40-26-40-54v-34z" fill="#6E45E2" stroke="#C3B2FF" stroke-width="5" stroke-linejoin="round"></path>
<path d="M298 156l13 13 24-28" fill="none" stroke="#FFFFFF" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M326 58l8-18M338 68l18-12M342 84h20" stroke="#D5C9FF" stroke-width="5" stroke-linecap="round"></path>
</svg>
    </aside>
</main>
</body>
</html>
