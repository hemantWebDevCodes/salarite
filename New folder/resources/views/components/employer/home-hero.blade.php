{{--
    EMPLOYER HOME: hero. Copy + job-post search + CTAs (left), photo with floating "post your job" card (right).
    Style: resources/css/pages/employer-home.css (classes start with eh-)
    Photo: public/images/employer/hero-team.jpg  (swap for a higher-res photo any time, same file name)
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';

    // TODO: sample figure from the design. Replace with the real employer count before going live.
    $employerCount = '1,000+';
    // TODO: point to the real demo booking page / calendar link.
    $demoUrl = '#book-demo';
@endphp
<section class="eh-hero" aria-labelledby="ehTitle">
    <div class="eh-wrap">
        <div class="eh-copy">
            <p class="eh-tag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>For Employers</p>

            <h1 class="eh-title" id="ehTitle">
                <span>Hire Smarter.</span>
                <span>Manage Better.</span>
                <span class="eh-title-grad">Grow Faster.</span>
            </h1>

            <p class="eh-lead">Salarite gives employers a single platform for recruitment, training, compliance, and employee management. Featuring Virtual HR&nbsp;&mdash;<br class="d-none d-xl-inline"> a dedicated remote HR professional.</p>

            <div class="eh-ctas">
                <x-home.btn :href="$link('employer.registration')">Get Started Free</x-home.btn>
                <a class="eh-demo" href="{{ $demoUrl }}">
                    <span class="eh-demo-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    <span>Book a <u>Demo</u></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="eh-visual">
            <figure class="eh-photo">
                <img src="{{ asset('images/employer/hero-team.jpg') }}" width="638" height="357" alt="Two colleagues smiling while reviewing candidates on a laptop" fetchpriority="high" decoding="async">
            </figure>

            <div class="eh-card">
                <div class="eh-card-main">
                    <svg class="eh-rocket" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
                        <defs>
                            <linearGradient id="ehRocketG" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
                                <stop offset="0" stop-color="#8b6bff"/><stop offset="1" stop-color="#4a2de0"/>
                            </linearGradient>
                        </defs>
                        <g transform="rotate(40 32 32)">
                            <path d="M32 3c10.500 8 14.500 20 12 36H20C17.500 23 21.500 11 32 3z" fill="url(#ehRocketG)"/>
                            <circle cx="32" cy="22" r="5.500" fill="#fff"/><circle cx="32" cy="22" r="3" fill="#cfc3ff"/>
                            <path d="M20 31l-9 11 9-1.500zM44 31l9 11-9-1.500z" fill="#6f4df0"/>
                            <path d="M25 41h14l-3 5h-8z" fill="#4a2de0"/>
                            <path d="M28 47c0 5 1.500 9 4 12 2.500-3 4-7 4-12z" fill="#fbbf24"/>
                        </g>
                    </svg>
                    <div class="eh-card-copy">
                        <h2>Looking to hire? Let&rsquo;s make it easy.<br><span>Post your job instantly!</span></h2>
                        <p>Accelerate your hiring with AI-powered matchmaking and expert human shortlisting.</p>
                    </div>
                </div>
                <p class="eh-card-foot"><i class="bi bi-people-fill" aria-hidden="true"></i><span>Join <strong>{{ $employerCount }}</strong> employers &bull; Limited-time offer today!</span></p>
            </div>
        </div>
    </div>
</section>
