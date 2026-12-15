{{--
    Home section: "Find Your Dream Job" headline, 3 highlight cards, job search bar, trusted-by logos.
    .hm-hero = first screen (headline -> search bar only, fills the viewport); the logo strip comes after it, on scroll.
    Job title + location dropdowns have data-combo = user can type OR pick (js/pages/home-select.js).
    Style: resources/css/pages/home.css  (classes start with hm-)   |   Logos: public/images/home/
--}}
@php
    // [small label, bootstrap icon, icon colour class, logo file, logo alt, logo width, logo height]
    $highlights = [
        ['Incubated at',   'bi-rocket-takeoff-fill', 'is-violet', 'incubator-istart.png',      'iSTART',               146, 48],
        ['Top 20 Startup', 'bi-trophy-fill',         'is-gold',   'top-startup-tie-women.png', 'TiE Women',            136, 50],
        ['Presenting at',  'bi-briefcase-fill',      'is-blue'  , 'presenting-ciie.png',       'CII Entrepreneurship Council', 82, 54],
    ];

    // [image url, alt, width, height]  -> shown in the reusable <x-logo-slider>
    $partners = collect([
        ['partner-rena.png',    'Rena Technologies',   136, 52],
        ['partner-precise.png', 'Precise Automation',  130, 84],
        ['partner-sarvam.png',  'Sarvam Mart',         112, 64],
        ['partner-taurus.png',  'Taurus Spices Mills', 130, 65],
        ['partner-aavas.png',   'Aavas Financiers',    138, 55],
        ['partner-smc.png',     'SMC Finance',         134, 49],
    ])->map(fn ($p) => [asset('images/home/' . $p[0]), $p[1], $p[2], $p[3]])->all();

    // Intro video (opens in a modal; the file is only downloaded when the person clicks play)
    $howItWorksVideo = 'https://salarite.com/how_it_works.mp4';

    $titles = ['Frontend Developer', 'Laravel Developer', 'React Developer', 'PHP Developer', 'UI/UX Designer', 'Junior Web Developer'];
    $locations = ['Jaipur, Rajasthan', 'Remote', 'Delhi NCR', 'Mumbai', 'Bengaluru', 'Pune'];
    $experience = ['Fresher', '1–3 years', '3–5 years', '5–10 years', '10+ years'];
@endphp
<section class="hm-section hm-dream" aria-labelledby="hmDreamTitle">
    <div class="hm-wrap">
      <div class="hm-hero">
        <p class="hm-badge hm-badge--lg"><span><svg class="hm-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5C12.9 8.2 15.8 11.1 22.5 12 15.8 12.9 12.9 15.8 12 22.5 11.1 15.8 8.2 12.9 1.5 12 8.2 11.1 11.1 8.2 12 1.5Z"/></svg> Spark Your Future</span></p>
        <h1 class="hm-title hm-title--xl" id="hmDreamTitle">Find Your <em>Dream Job</em> in Start-ups and MSMEs</h1>
        <p class="hm-lead">Where employers gain access to the best-fit talent pool, and job seekers connect with desired job opportunities.</p>

        <div class="hm-features">
            @foreach ($highlights as [$label, $icon, $tone, $logo, $alt, $w, $h])
                <a class="hm-feature" href="#">
                    <span class="hm-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                    <span class="hm-feature-text">
                        <span class="hm-feature-label">{{ $label }}</span>
                        <img src="{{ asset('images/home/' . $logo) }}" alt="{{ $alt }}" width="{{ $w }}" height="{{ $h }}" loading="lazy">
                    </span>
                    <span class="hm-go" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </a>
            @endforeach
        </div>

        <div class="hm-how">
            <button type="button" class="hm-how-btn" data-bs-toggle="modal" data-bs-target="#howItWorksModal" aria-haspopup="dialog">
                <span class="hm-how-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                How It Works?
            </button>
        </div>

        <form class="hm-search" method="GET" action="{{ route('jobs.index') }}" role="search" aria-label="Search jobs">
            <div class="hm-field">
                <i class="bi bi-briefcase-fill hm-field-ic" aria-hidden="true"></i>
                <select name="q" aria-label="Job title" data-any="Any job title" data-combo>
                    <option value="">Job Title</option>
                    @foreach ($titles as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
                </select>
                <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
            </div>
            <div class="hm-field">
                <i class="bi bi-geo-alt-fill hm-field-ic" aria-hidden="true"></i>
                <select name="location" aria-label="Location" data-any="Any location" data-combo>
                    <option value="">Location</option>
                    @foreach ($locations as $l)<option value="{{ $l }}">{{ $l }}</option>@endforeach
                </select>
                <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
            </div>
            <div class="hm-field">
                <i class="bi bi-star-fill hm-field-ic" aria-hidden="true"></i>
                <select name="experience" aria-label="Experience" data-any="Any experience">
                    <option value="">Experience</option>
                    @foreach ($experience as $e)<option value="{{ $e }}">{{ $e }}</option>@endforeach
                </select>
                <i class="bi bi-chevron-down hm-field-chev" aria-hidden="true"></i>
            </div>
            <button class="hm-search-btn" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search Jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </form>
      </div>
        <x-logo-slider :items="$partners" label="Companies that trust Salarite" />
    </div>
</section>

{{-- Modal lives at the end of <body> (stack "scripts"), not inside .home, so the backdrop never covers it --}}
@push('scripts')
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