{{--
    Home section 3: "Browse by category" (split layout).
    LEFT  = gradient banner (vector + title + text + "Apply now").   RIGHT = category cards.
    Cards: laptop / desktop = grid (2 x 4 next to the banner, 4 x 2 below the banner on tablets).
           Phone (< 768px) = swipe slider with dots (reusable <x-grid-slider>).   Under 992px the banner goes on top of the cards.
    Style: css/pages/home.css, block "CATEGORIES SPLIT" (hm-cs)   |   Slider: components/grid-slider.blade.php
    Categories are the same ones shown on salarite.com.
--}}
@php
    // [label, bootstrap icon, icon colour class, short description]
    $categories = [
        ['Remote',              'bi-globe2',           'is-violet', 'Work from anywhere'],
        ['Fresher',             'bi-mortarboard-fill', 'is-violet', 'Start your career'],
        ['Banking and finance', 'bi-bank2',            'is-blue',   'BFSI roles'],
        ['Sales',               'bi-briefcase-fill',   'is-indigo', 'Field & inside sales'],
        ['HR',                  'bi-people-fill',      'is-teal',   'Hire & manage people'],
        ['Marketing',           'bi-megaphone-fill',   'is-pink',   'Brand & growth'],
        ['Accounts',            'bi-percent',          'is-green',  'Finance & accounting'],
        ['IT',                  'bi-laptop',           'is-blue',   'Tech & software'],
    ];
@endphp
<section class="hm-section hm-cats-sec" aria-labelledby="hmCatsTitle">
    <div class="hm-wrap">
        <div class="hm-cs">

            {{-- LEFT: gradient banner --}}
            <aside class="hm-cs-banner">
                <div class="hm-cs-copy">
                    <span class="hm-cs-pill"><i class="bi bi-stars" aria-hidden="true"></i> We are hiring</span>
                    <h2 class="hm-cs-title" id="hmCatsTitle">Find the job that fits <em>your skills</em></h2>
                    <p class="hm-cs-text">Pick a field you love and see which start-ups and MSMEs are hiring right now. Apply in minutes.</p>
                    <a class="hm-cs-apply" href="{{ route('jobs.index') }}">Apply now <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <img class="hm-cs-art" src="{{ asset('images/home/categories-vector.svg') }}" width="360" height="280" alt="" aria-hidden="true" loading="lazy">
            </aside>

            {{-- RIGHT: category cards (grid on desktop, slider on phone) --}}
            <div class="hm-cs-main">
                <x-grid-slider class="hm-cs-grid" label="Job categories" :cols="2" :cols-md="2" :cols-sm="4" slide="52%" slide-xs="68%">
                    @foreach ($categories as [$label, $icon, $tone, $note])
                        <li>
                            <a class="hm-cs-card" href="{{ route('jobs.index', ['q' => $label]) }}">
                                <span class="hm-cs-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                                <span class="hm-cs-go" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                <span class="hm-cs-name">
                                    <strong>{{ $label }}</strong>
                                    <small>{{ $note }}</small>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </x-grid-slider>

                <p class="hm-more"><a class="hm-link" href="{{ route('jobs.index') }}">Browse all jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>
            </div>

        </div>
    </div>
</section>
