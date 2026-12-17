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
                <button type="button" class="hm-how-btn" data-bs-toggle="modal" data-bs-target="#howItWorksModal" aria-haspopup="dialog">
                    <span class="hm-how-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    How it works
                </button>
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

        {{-- Illustration only (decorative): vector image --}}
        <div class="hm-stage" aria-hidden="true">
            {{-- File lives in public/home/ (the space and brackets in its name are URL-encoded; renaming it to hero-art.png is cleaner) --}}
            <img src="{{ asset('images/home/' . rawurlencode('Gemini_Generated_Image (3).png')) }}" width="1100" height="629" alt="" fetchpriority="high" decoding="async">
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
