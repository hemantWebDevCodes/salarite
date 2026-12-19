{{--
    Home section: "Join our talented pool" registration banner.
    PLACE IT right AFTER the "Why Salarite" section in the home page, e.g.  <x-home.why-salarite />  then  <x-home.registration-cta />
    Style: resources/css/pages/home.css -> block "REGISTRATION CTA" (classes start with hm-join)
--}}
@php
    $registerUrl = \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register');
    $perks = ['100% Free Registration', 'Verified Companies', 'Instant Job Alerts'];
@endphp
<section class="hm-section hm-join-sec" aria-labelledby="hmJoinTitle">
    <div class="hm-wrap">
        <div class="hm-join">
            <span class="hm-join-dots" aria-hidden="true"></span>

            <div class="hm-join-art" aria-hidden="true">
                <img src="{{ asset('images/home/bria-rmbg3-cutout.png') }}" width="600" height="520" alt="" loading="lazy" decoding="async">
            </div>

            <div class="hm-join-copy">
                <p class="hm-join-badge"><i class="bi bi-rocket-takeoff-fill" aria-hidden="true"></i> Grow Your Career</p>
                <h2 class="hm-join-title" id="hmJoinTitle">Join our talented pool of professionals today and let your <em>career soar</em> to new heights.</h2>
                <p class="hm-join-text">Don't settle for anything less than exceptional – take a leap towards success and become part of our vibrant community of talented professionals by applying for a job today.</p>

                <x-home.btn :href="$registerUrl">Register Now</x-home.btn>

                <ul class="hm-join-perks">
                    @foreach ($perks as $perk)
                        <li><span class="hm-join-tick" aria-hidden="true"><i class="bi bi-check-lg"></i></span>{{ $perk }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
