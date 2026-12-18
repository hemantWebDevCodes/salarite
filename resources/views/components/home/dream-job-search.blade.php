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
    // TODO: sample figures from the design. Replace with real counts before going live.
    $stats = [
        ['bi-people-fill', '10K+', 'Active Job Seekers'],
        ['bi-building', '5K+', 'Trusted Employers'],
        ['bi-graph-up-arrow', '50K+', 'Jobs Posted'],
    ];
@endphp
<section class="hm-section hm-dream" aria-labelledby="hmDreamTitle" style="--hm-art: url('{{ asset('images/home/hero-bg.webp') }}')">
    <div class="hm-wrap hm-hero">
        <div class="hm-hero-copy">
            <div class="hm-top">
                <p class="hm-badge"><span><svg class="hm-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5C12.9 8.2 15.8 11.1 22.5 12 15.8 12.9 12.9 15.8 12 22.5 11.1 15.8 8.2 12.9 1.5 12 8.2 11.1 11.1 8.2 12 1.5Z"/></svg> Spark Your Future</span></p>
                {{-- <button type="button" class="hm-how-btn" data-bs-toggle="modal" data-bs-target="#howItWorksModal" aria-haspopup="dialog">
                    <span class="hm-how-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    How it works
                </button> --}}
            </div>
            <h1 class="hm-title hm-title--xl" id="hmDreamTitle">Find Your <em>Dream Job</em> in Start-ups and MSMEs</h1>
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
        </div>

        {{-- Illustration only (decorative). Two art pieces on the sides of the centred copy (bubbles+line left, man right):
             hero-man.webp (floats up/down), hero-bubbles.webp (static pills) and an SVG dotted line (flows).
             All CSS, no video/JS. Style: css/pages/home.css -> "hero art" block. --}}
        <div class="hm-stage" aria-hidden="true">
            {{-- LEFT: soft icons + flowing dotted line + job-type pills (pills are plain HTML, change the words here) --}}
            <div class="hm-art hm-art--bubbles">
                <img class="hm-art-bubbles" src="{{ asset('images/home/hero-deco.webp') }}" width="417" height="552" alt="" decoding="async">
                <svg class="hm-art-line" viewBox="202 101 417 552" focusable="false">
                <path d="M387 150C386 152 381 159 381 163C382 168 384 174 388 177C391 181 397 183 402 184C407 186 413 186 418 187C423 187 428 187 433 187C438 187 444 187 449 188C455 189 459 190 464 191C469 193 474 195 478 198C483 202 487 206 490 211C493 215 495 219 496 224C497 229 498 236 497 241C497 246 495 251 493 256C491 260 487 265 484 268C480 272 475 275 470 278C466 280 461 282 456 283C451 284 445 284 440 285C435 285 430 285 424 285C419 285 414 285 408 285C403 285 399 285 393 286C388 287 382 289 378 291C373 293 367 297 365 298"/>
                <path d="M320 372C318 373 313 377 309 380C305 384 301 388 297 392C294 397 291 401 289 406C287 410 286 416 285 421C284 426 283 432 284 437C284 442 286 446 287 451C289 456 292 461 295 465C299 469 303 473 307 476C312 479 316 481 321 483C326 485 331 486 336 486C342 487 347 487 352 487C357 487 362 487 367 487C372 487 378 486 383 486C389 486 394 486 399 487C404 488 410 489 415 490C420 491 425 493 429 495C434 498 439 501 443 504C447 508 450 512 454 516C457 520 460 525 462 530C464 535 466 539 467 545C468 550 468 555 468 560C468 565 467 572 467 574"/>
                </svg>
                <span class="hm-pill" style="--x:50.36%;--y:2.54%;--c:#2fb3b5"><i class="bi bi-mortarboard-fill"></i>Intern</span>
                <span class="hm-pill" style="--x:24.70%;--y:19.20%;--c:#9b6fd6"><i class="bi bi-stars"></i>Fresher</span>
                <span class="hm-pill" style="--x:3.36%;--y:37.32%;--c:#1f3d7a"><i class="bi bi-briefcase-fill"></i>Experienced</span>
                <span class="hm-pill" style="--x:25.90%;--y:55.43%;--c:#2f6fe0"><i class="bi bi-clock-fill"></i>Full-Time</span>
                <span class="hm-pill" style="--x:14.39%;--y:73.55%;--c:#2fa36f"><i class="bi bi-house-door-fill"></i>Remote</span>
                <span class="hm-pill" style="--x:46.76%;--y:88.22%;--c:#6c71d9"><i class="bi bi-stopwatch-fill"></i>Part-Time</span>
            </div>
            {{-- RIGHT: man + woman (floats up/down) with audience tags --}}
            <div class="hm-art hm-art--man">
                <span class="hm-blob"></span><span class="hm-ground"></span>
                <img class="hm-art-man" src="{{ asset('images/home/hero-couple.png') }}" width="852" height="558" alt="" fetchpriority="high" decoding="async">
                <span class="hm-tag hm-tag--1" style="--c:#2f6fe0"><i class="bi bi-mortarboard-fill"></i>Students</span>
                <span class="hm-tag hm-tag--2" style="--c:#e0803a"><i class="bi bi-award-fill"></i>Graduates</span>
                <span class="hm-tag hm-tag--3" style="--c:#9b6fd6"><i class="bi bi-stars"></i>Freshers</span>
                <span class="hm-tag hm-tag--4" style="--c:#1f3d7a"><i class="bi bi-briefcase-fill"></i>Professionals</span>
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
