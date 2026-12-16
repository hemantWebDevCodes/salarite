{{--
    Home section 3: "Explore jobs by category" - category pills (tinted band).
    Style: resources/css/pages/home.css (.hm-cats-sec, .hm-cats, .hm-cat)
--}}
@php
    // [label, bootstrap icon, icon colour class]
    $categories = [
        ['Remote',              'bi-globe2',           'is-white'],
        ['Fresher',             'bi-mortarboard-fill', 'is-violet'],
        ['Banking and finance', 'bi-bank2',            'is-blue'],
        ['Sales',               'bi-briefcase-fill',   'is-indigo'],
        ['HR',                  'bi-people-fill',      'is-teal'],
        ['Marketing',           'bi-megaphone-fill',   'is-violet'],
        ['Accounts',            'bi-percent',          'is-green'],
    ];
@endphp
<section class="hm-section hm-cats-sec" aria-labelledby="hmCatsTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <p class="hm-badge"><span>Job Categories</span></p>
            <h2 class="hm-title" id="hmCatsTitle">Explore jobs by <em>category</em></h2>
        </header>

        <ul class="hm-cats" aria-label="Job categories">
            @foreach ($categories as [$label, $icon, $tone])
                <li>
                    <a class="hm-cat {{ $loop->first ? 'is-active' : '' }}"
                       href="{{ route('jobs.index', ['q' => $label]) }}">
                        <i class="bi {{ $icon }} {{ $loop->first ? '' : $tone }}" aria-hidden="true"></i>
                        <span>{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
