{{--
    Home section 5: "Why Salarite is the right way to find the perfect job?" - heading + 3 step cards.
    Style: resources/css/pages/home.css  (classes start with hm-)
--}}
@php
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
        <header class="hm-head">
            <p class="hm-badge"><span>Why Choose Salarite</span></p>
            <h2 class="hm-title" id="hmWhyTitle">Why <em>Salarite</em> is the right Way to find the <em>perfect Job?</em></h2>
            <p class="hm-sub">Three simple steps from signing up to your next offer.</p>
        </header>

        <ol class="hm-steps">
            @foreach ($steps as [$title, $icon, $text, $cta, $href, $tone])
                <li class="hm-step">
                    <span class="hm-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                    <div>
                        <span class="hm-step-no">Step 0{{ $loop->iteration }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <a class="hm-link" href="{{ $href }}">{{ $cta }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
