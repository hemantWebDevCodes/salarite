{{--
    Home section: job category pills + "Why Salarite is the right way to find the perfect job?" + 3 step cards.
    Style: resources/css/pages/home.css  (classes start with hm-)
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

    // [title, icon, text, link label, link, icon colour class]
    $steps = [
        ['Create your Profile', 'bi-person',
         'Craft a captivating profile of your skills, accomplishments, and aspirations that leaves a lasting impression on employers and unlocks endless possibilities for your career.',
         'Get Started', route('profile.show'), 'is-violet'],
        ['Apply For Jobs', 'bi-briefcase-fill',
         'With just a few clicks, take charge of your career and apply for your dream job! We empower you to actively pursue exciting job opportunities that align with your goals.',
         'Browse Jobs', route('jobs.index'), 'is-blue'],
        ['Connect with Career Counselor', 'bi-headset',
         'Get rid of the career dilemma by having meaningful conversations with our career counselors. Whether you need assistance or seek tailored advice, our dedicated team is just a call away.',
         'Talk to Counselor', '#services', 'is-teal'],
    ];
@endphp
<section class="hm-section hm-why" aria-labelledby="hmWhyTitle">
    <div class="hm-wrap">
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

        <p class="hm-badge"><span>Why Choose Salarite</span></p>
        <h2 class="hm-title" id="hmWhyTitle">Why <em>Salarite</em> is the right Way to find the <em>perfect Job?</em></h2>

        <div class="hm-steps">
            @foreach ($steps as [$title, $icon, $text, $cta, $href, $tone])
                <article class="hm-step">
                    <header class="hm-step-head">
                        <span class="hm-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <h3>{{ $title }}</h3>
                    </header>
                    <p>{{ $text }}</p>
                    <a class="hm-step-cta" href="{{ $href }}">{{ $cta }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    <span class="hm-go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                </article>
            @endforeach
        </div>
    </div>
</section>
