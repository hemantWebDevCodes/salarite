{{-- EMPLOYER register banner: same design as the candidate one, employer text. Shown below the hero. --}}
@php
    $registerUrl = \Illuminate\Support\Facades\Route::has('employer.registration') ? route('employer.registration') : url('/employer-registration');
    $perks = ['Post Jobs Easily', 'Dedicated RM Support', 'Virtual HR Available'];
@endphp
<section class="hm-section hm-join-sec" aria-labelledby="ehJoinTitle">
    <div class="hm-wrap">
        <div class="hm-join">
            <span class="hm-join-dots" aria-hidden="true"></span>

            <div class="hm-join-art" aria-hidden="true">
                <img src="{{ asset('images/home/bria-rmbg3-cutout.png') }}" width="600" height="520" alt="" loading="lazy" decoding="async">
            </div>

            <div class="hm-join-copy">
                <p class="hm-join-badge"><i class="bi bi-rocket-takeoff-fill" aria-hidden="true"></i> Grow Your Team</p>
                <h2 class="hm-join-title" id="ehJoinTitle">Register your company today and <em>build your team</em> with the right talent.</h2>
                <p class="hm-join-text">Post jobs, reach suitable candidates and get expert HR support for your business, all on one platform.</p>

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
