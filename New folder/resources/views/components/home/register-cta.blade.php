{{-- Registration CTA ("Grow Your Career"). Place it on the home page with <x-home.register-cta />
     Change the link below if your registration route has another name. --}}
@php
    $registerUrl = \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register');
@endphp

<section class="hm-reg" aria-labelledby="hmRegTitle">
    <div class="hm-reg-card">
        <span class="hm-reg-dots" aria-hidden="true"></span>

        <div class="hm-reg-art" aria-hidden="true">
            <img src="{{ asset('images/home/register-illustration.png') }}" width="571" height="525" alt="" loading="lazy" decoding="async">
        </div>

        <div class="hm-reg-body">
            <span class="hm-reg-badge"><i class="bi bi-rocket-takeoff-fill" aria-hidden="true"></i>Grow Your Career</span>

            <h2 class="hm-reg-title" id="hmRegTitle">Join our talented pool of professionals today and let your <em>career soar</em> to new heights.</h2>

            <p class="hm-reg-text">Don’t settle for anything less than exceptional – take a leap towards success and become part of our vibrant community of talented professionals by applying for a job today.</p>

            <a class="hm-reg-btn" href="{{ $registerUrl }}">
                <span>Register Now</span>
                <span class="hm-reg-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
            </a>

            <ul class="hm-reg-points">
                <li><i class="bi bi-check-lg" aria-hidden="true"></i>100% Free Registration</li>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i>Verified Companies</li>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i>Instant Job Alerts</li>
            </ul>
        </div>
    </div>
</section>
