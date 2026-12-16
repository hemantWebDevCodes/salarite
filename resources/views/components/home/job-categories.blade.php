{{--
    Home section 3: "Explore jobs by category" - one-row slider with arrows (js/shared/category-slider.js).
    Style: resources/css/pages/home.css (.hm-cats-sec, .hm-cats, .hm-cat)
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
        <header class="hm-head">
            <h2 class="hm-title" id="hmCatsTitle">Browse by category</h2>
            <p class="hm-sub">Pick a field you love and see who is hiring right now.</p>
        </header>

        <div class="hm-cats splide js-cat-slider" role="region" aria-label="Job categories">
            <div class="splide__track">
        <ul class="splide__list">
            @foreach ($categories as [$label, $icon, $tone, $note])
                <li class="splide__slide">
                    <a class="hm-cat" href="{{ route('jobs.index', ['q' => $label]) }}">
                        <span class="hm-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <span class="hm-cat-text">
                            <strong>{{ $label }}</strong>
                            <small>{{ $note }}</small>
                        </span>
                    </a>
                </li>
            @endforeach
</ul>
            </div>
        </div>

        <p class="hm-more"><a class="hm-link" href="{{ route('jobs.index') }}">Browse all jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>

        <x-home.hiring-banner />
    </div>
</section>
