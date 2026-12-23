{{--
    EMPLOYER HOME: "Why Choose Salarite?"  - Virtual HR card (left) + 4 benefit cards (right).
    Style: resources/css/pages/employer-home.css (eh-why / eh-vhr / eh-wy). Button = common <x-home.btn>.
--}}
@php
    // [icon, title, text]
    $benefits = [
        ['bi-person-plus',      'Hire top talent',            'Attracting and hiring the right people for your team.'],
        ['bi-shield-check',     'Onboarding and compliance',  'Onboarding, HR policies, documentation support, trainings and compliance, handled seamlessly.'],
        ['bi-heart',            'Engagement and retention',   'Engaging employees and improving retention.'],
        ['bi-folder-minus',     'Documents in one place',     'Managing all HR documentation in one place.'],
    ];
    $tags = ['Onboarding', 'HR policies', 'Trainings', 'Compliance'];
@endphp
<section class="hm-section eh-why" id="why" aria-labelledby="ehWhyTitle">
    <div class="hm-wrap eh-why-grid">
        <div class="eh-vhr">
            <span class="eh-vhr-ic" aria-hidden="true"><i class="bi bi-headset"></i></span>
            <h3>Meet your Virtual HR</h3>
            <p>What truly sets us apart: a real human HR professional who works remotely for you, ensuring your people and processes are always managed with care and expertise.</p>
            <ul class="eh-vhr-tags">
                @foreach ($tags as $tag)<li>{{ $tag }}</li>@endforeach
            </ul>
            {{-- TODO: point to the real demo booking page / calendar link --}}
            <x-home.btn href="#book-demo">Book a Demo</x-home.btn>
        </div>

        <div class="eh-why-copy">
            <h2 class="hm-title" id="ehWhyTitle">Why Choose <em>Salarite?</em></h2>
            <p class="hm-sub">Recruiting the right people and managing HR operations can be complex. Salarite simplifies the process by combining technology with human expertise.</p>

            <ul class="eh-why-list">
                @foreach ($benefits as [$icon, $title, $text])
                    <li class="eh-wy">
                        <span class="eh-wy-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
