{{--
    Home section 1 (HERO): headline + search + popular searches (left), vector illustration (right).
    Job title + location dropdowns have data-combo = user can type OR pick (js/pages/home-select.js).
    Style: resources/css/pages/home.css  (classes start with hm-)
    Order of sections: dream-job-search -> trusted-by -> job-categories -> featured-jobs -> why-salarite -> employer-cta
--}}
@php

    // Intro video (opens in a modal; the file is only downloaded when the person clicks play)
    $howItWorksVideo = 'https://salarite.com/how_it_works.mp4';

    $titles = ['Accountant', 'Business Development Executive', 'Field Sales Executive', 'Marketing Manager', 'Relationship Manager', 'HR Executive'];
    $locations = ['Jaipur, Rajasthan', 'Ranchi, Jharkhand', 'Remote', 'Delhi NCR', 'Mumbai', 'Bengaluru'];
    $experience = ['Fresher', '1–3 years', '3–5 years', '5–10 years', '10+ years'];
    // Left-side pills = links to the jobs page. label, icon, colour, x/y position (% of the art box), query params.
    // TODO: confirm the 'type' filter name with the jobs controller (Full-Time / Part-Time); the rest use filters that already exist.
    $pills = [
        ['Intern',      'bi-mortarboard-fill', '#2fb3b5', '50.36%', '2.54%',  ['q' => 'Intern']],
        ['Fresher',     'bi-stars',            '#9b6fd6', '24.70%', '19.20%', ['experience' => 'Fresher']],
        ['Experienced', 'bi-briefcase-fill',   '#1f3d7a', '3.36%',  '37.32%', ['q' => 'Experienced']],
        ['Full-Time',   'bi-clock-fill',       '#2f6fe0', '25.90%', '55.43%', ['type' => 'full-time']],
        ['Remote',      'bi-house-door-fill',  '#2fa36f', '14.39%', '73.55%', ['location' => 'Remote']],
        ['Part-Time',   'bi-stopwatch-fill',   '#6c71d9', '46.76%', '88.22%', ['type' => 'part-time']],
    ];
    // TODO: sample figures from the design. Replace with real counts before going live.
    $stats = [
        ['bi-people-fill', '70K+', 'Active Job Seekers'],
        ['bi-building', '200+', 'Trusted Employers'],
        ['bi-graph-up-arrow', '100K+', 'Jobs Posted'],
    ];
@endphp
<section class="hm-section hm-dream" aria-labelledby="hmDreamTitle">
    <div class="hm-wrap hm-hero">
        <div class="hm-hero-copy">
            <h1 class="hm-title hm-title--xl" id="hmDreamTitle">Find Your <em>Dream Job</em> in Start-ups and <span class="hm-title-end">MSMEs</span></h1>
            <p class="hm-lead">Where employers gain access to the best-fit talent pool, and job seekers connect with desired job opportunities.</p>

            <form class="hm-search" method="GET" action="{{ route('jobs.index') }}" role="search" aria-label="Search jobs">
                <div class="hm-field">
                    <i class="bi bi-search hm-field-ic" aria-hidden="true"></i>
                    <select name="q" aria-label="Job title" data-any="Any job title" data-combo>
                        <option value="">Job title</option>
                        @foreach ($titles as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
                    </select>
                    <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
                </div>
                <div class="hm-field">
                    <i class="bi bi-geo-alt hm-field-ic" aria-hidden="true"></i>
                    <select name="location" aria-label="Location" data-any="Any location" data-combo>
                        <option value="">City or remote</option>
                        @foreach ($locations as $l)<option value="{{ $l }}">{{ $l }}</option>@endforeach
                    </select>
                    <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
                </div>
                <div class="hm-field">
                    <i class="bi bi-bar-chart-line hm-field-ic" aria-hidden="true"></i>
                    <select name="experience" aria-label="Experience" data-any="Any experience">
                        <option value="">Experience</option>
                        @foreach ($experience as $e)<option value="{{ $e }}">{{ $e }}</option>@endforeach
                    </select>
                    <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
                </div>
                <button class="hm-search-btn" type="submit">Find Jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            </form>

            <ul class="hm-stats">
                @foreach ($stats as [$icon, $num, $label])
                    <li><span class="hm-stat-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span><span><strong data-count="{{ (int) $num }}" data-suffix="{{ preg_replace('/^\d+/', '', $num) }}">{{ $num }}</strong><small>{{ $label }}</small></span></li>
                @endforeach
            </ul>

            <div class="hm-top">
                <p class="hm-badge"><span><svg class="hm-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C13.8 3.2 22.5 8.5 22 12C22.5 15.5 15.5 22.5 12 22C8.5 22.5 1.5 15.5 2 12C1.5 8.5 10.2 3.2 12 2"/></svg> Spark Your Future</span></p>
                <button type="button" class="hm-how-btn" data-bs-toggle="modal" data-bs-target="#howItWorksModal" aria-haspopup="dialog">
                    <span class="hm-how-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    How it works
                </button>
            </div>
        </div>

        {{-- Illustration only (decorative). Two art pieces on the sides of the centred copy (bubbles+line left, man right):
             hero-man.webp (floats up/down), hero-bubbles.webp (static pills) and an SVG dotted line (flows).
             All CSS, no video/JS. Style: css/pages/home.css -> "hero art" block. --}}
        <div class="hm-stage">
            {{-- LEFT: soft icons + flowing dotted line + job-type pills (pills are plain HTML, change the words here) --}}
            <div class="hm-art hm-art--bubbles">
                {{-- soft decorations (sparkles, chat, clipboard, magnifier, trend arrows): drawn in SVG, no image file needed --}}
                <svg class="hm-art-deco" viewBox="202 101 417 552" focusable="false" aria-hidden="true">
                    <defs>
                        <path id="hmSpark" d="M0-1C.08-.32.32-.08 1 0C.32.08.08.32 0 1C-.08.32-.32.08-1 0C-.32-.08-.08-.32 0-1Z"/>
                    </defs>
                    {{-- gold sparkles + small blue sparkle + dots --}}
                    <use href="#hmSpark" transform="translate(334 157) scale(15)" fill="#f6b73c"/>
                    <use href="#hmSpark" transform="translate(478 327) scale(8)" fill="#f6b73c"/>
                    <use href="#hmSpark" transform="translate(497 357) scale(14)" fill="#f6b73c"/>
                    <use href="#hmSpark" transform="translate(293 271) scale(8)" fill="#8fb4ee"/>
                    <circle cx="438" cy="374" r="5" fill="#b6a8ee"/>
                    <circle cx="317" cy="582" r="5" fill="#7c5fd6"/>
                    {{-- little ticks + purple trend arrow (top right) --}}
                    <g transform="translate(64 -12)" stroke="#b3aadf" stroke-width="2.4" stroke-linecap="round" fill="none">
                        <path d="M455 216l10-6"/><path d="M458 227l12-2"/>
                    </g>
                    <g transform="translate(46 -11)" fill="none" stroke="#8a5cd8" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M514 192l16-17 16 9 20-22"/><path d="M563 162h-13M563 162v13"/>
                    </g>
                    {{-- green trend arrow (bottom) --}}
                    <g transform="translate(56 -10)" fill="none" stroke="#2fa38c" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M258 632l14-13 12 8 18-18"/><path d="M304 609h-12M304 609v12"/>
                    </g>
                    {{-- chat bubble (outline) --}}
                    <g transform="translate(267 238) scale(.72) translate(-243 -266)" fill="#f4f1ff" stroke="#b9b3d8" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
                        <path d="M216 244h46a8 8 0 0 1 8 8v22a8 8 0 0 1-8 8h-24l-12 11v-11h-10a8 8 0 0 1-8-8v-22a8 8 0 0 1 8-8z"/>
                        <path d="M222 258h34M222 270h22" fill="none" stroke="#c9c4e3"/>
                    </g>
                    {{-- clipboard --}}
                    <g transform="translate(247 437) scale(.85) translate(-239 -475)">
                        <g transform="rotate(-8 240 475)">
                            <rect x="218" y="448" width="42" height="54" rx="7" fill="#f4f1ff" stroke="#b9b3d8" stroke-width="3"/>
                            <rect x="231" y="442" width="16" height="12" rx="4" fill="#fff" stroke="#b9b3d8" stroke-width="3"/>
                            <path d="M227 468h24M227 478h24M227 488h15" stroke="#c9c4e3" stroke-width="2.6" stroke-linecap="round"/>
                        </g>
                    </g>
                    {{-- magnifier --}}
                    <g transform="translate(24 -44)" fill="none" stroke="#b9b3d8" stroke-width="3.4" stroke-linecap="round">
                        <circle cx="474" cy="548" r="15" fill="#f4f1ff"/><path d="M485 560l14 15"/>
                    </g>
                </svg>
                <svg class="hm-art-line" viewBox="202 101 417 552" focusable="false" aria-hidden="true">
                <defs>
                    <linearGradient id="hmLineGrad" gradientUnits="userSpaceOnUse" x1="0" y1="101" x2="0" y2="653">
                        <stop offset="0" stop-color="#2fb3b5"/><stop offset=".2" stop-color="#9b6fd6"/><stop offset=".4" stop-color="#1f3d7a"/>
                        <stop offset=".6" stop-color="#2f6fe0"/><stop offset=".8" stop-color="#2fa36f"/><stop offset="1" stop-color="#6c71d9"/>
                    </linearGradient>
                </defs>
                <path d="M387 150C386.0 152.2 380.8 158.5 381 163C381.2 167.5 384.5 173.5 388 177C391.5 180.5 397.0 182.3 402 184C407.0 185.7 412.8 186.5 418 187C423.2 187.5 427.8 186.8 433 187C438.2 187.2 443.8 187.3 449 188C454.2 188.7 459.2 189.3 464 191C468.8 192.7 473.7 194.7 478 198C482.3 201.3 487.0 206.7 490 211C493.0 215.3 494.8 219.0 496 224C497.2 229.0 497.5 235.7 497 241C496.5 246.3 495.2 251.5 493 256C490.8 260.5 487.8 264.3 484 268C480.2 271.7 474.7 275.5 470 278C465.3 280.5 461.0 281.8 456 283C451.0 284.2 445.3 284.7 440 285C434.7 285.3 429.3 285.0 424 285C418.7 285.0 413.2 284.8 408 285C402.8 285.2 398.0 285.0 393 286C388.0 287.0 382.7 289.0 378 291C373.3 293.0 367.2 296.8 365 298"/>
                <path d="M320 372C318.2 373.3 312.8 376.7 309 380C305.2 383.3 300.3 387.7 297 392C293.7 396.3 291.0 401.2 289 406C287.0 410.8 285.8 415.8 285 421C284.2 426.2 283.7 432.0 284 437C284.3 442.0 285.2 446.3 287 451C288.8 455.7 291.7 460.8 295 465C298.3 469.2 302.7 473.0 307 476C311.3 479.0 316.2 481.3 321 483C325.8 484.7 330.8 485.3 336 486C341.2 486.7 346.8 486.8 352 487C357.2 487.2 361.8 487.2 367 487C372.2 486.8 377.7 486.0 383 486C388.3 486.0 393.7 486.3 399 487C404.3 487.7 410.0 488.7 415 490C420.0 491.3 424.3 492.7 429 495C433.7 497.3 438.8 500.5 443 504C447.2 507.5 450.8 511.7 454 516C457.2 520.3 459.8 525.2 462 530C464.2 534.8 466.0 540.0 467 545C468.0 550.0 468.0 555.2 468 560C468.0 564.8 467.2 571.7 467 574"/>
                </svg>
                @foreach ($pills as [$label, $icon, $color, $x, $y, $query])
                    <a class="hm-pill" href="{{ route('jobs.index', $query) }}" style="--x:{{ $x }};--y:{{ $y }};--c:{{ $color }}"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
                @endforeach
            </div>
            {{-- RIGHT: man + woman (floats up/down) --}}
            <div class="hm-art hm-art--man" aria-hidden="true">
                <img class="hm-art-man" src="{{ asset('images/home/hero-couple.png') }}" width="840" height="797" alt="" fetchpriority="high" decoding="async">
                {{-- hover spots drawn over the picture (cap, briefcase, Fresher, Career): they glow when the mouse is on them --}}
                <span class="hm-hot hm-hot--cap"></span>
                <span class="hm-hot hm-hot--case"></span>
                <span class="hm-hot hm-hot--fresher"></span>
                <span class="hm-hot hm-hot--career"></span>
            </div>
        </div>
    </div>
</section>

{{-- Modal lives at the end of <body> (stack "scripts"), not inside .home, so the backdrop never covers it --}}
@push('scripts')
<script>
/* Hero stats: count up once when they scroll into view (skipped for reduced motion) */
(() => {
    const nums = document.querySelectorAll('.hm-stats [data-count]');
    if (!nums.length || matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    const run = (el) => {
        const end = +el.dataset.count, suffix = el.dataset.suffix || '', t0 = performance.now(), dur = 1400;
        const tick = (t) => {
            const k = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - k, 3);
            el.textContent = Math.round(end * e) + suffix;
            if (k < 1) requestAnimationFrame(tick);
        };
        el.textContent = '0' + suffix;
        requestAnimationFrame(tick);
    };
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (en.isIntersecting) { run(en.target); io.unobserve(en.target); }
    }), { threshold: .6 });
    nums.forEach((n) => io.observe(n));
})();
</script>
<div class="modal fade hm-video-modal" id="howItWorksModal" tabindex="-1" aria-labelledby="howItWorksTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <h2 class="visually-hidden" id="howItWorksTitle">How Salarite works</h2>
            <button type="button" class="btn-close btn-close-white hm-video-close" data-bs-dismiss="modal" aria-label="Close video"></button>
            <div class="ratio ratio-16x9">
                <video controls playsinline preload="none" data-src="{{ $howItWorksVideo }}">
                    Your browser cannot play this video. <a href="{{ $howItWorksVideo }}">Open the video</a>.
                </video>
            </div>
        </div>
    </div>
</div>
@endpush