{{--
    EMPLOYER HOME: "Hire in 3 Steps" - three steps joined by dashed lines.
    Style: resources/css/pages/employer-home.css (eh-steps / eh-st). Section look = other home sections (.hm-section / .hm-head / .hm-title).
--}}
@php
    // [icon, title, text]
    $steps = [
        ['bi-person-plus', 'Register with us',                          'Just share your official email ID or GST number & it’s done.'],
        ['bi-envelope',    'Complete verification',                     'Just click on the link shared at your given email ID.'],
        ['bi-check-lg',    'Start using the services with RM support',  'That’s it! You can now start using our services as per your needs.'],
    ];
@endphp
<section class="hm-section eh-steps" id="how-it-works" aria-labelledby="ehStepsTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <h2 class="hm-title" id="ehStepsTitle">Hire in <em>3 Steps</em></h2>
        </header>

        <ol class="eh-st-list">
            @foreach ($steps as $i => [$icon, $title, $text])
                <li class="eh-st">
                    <div class="eh-st-card">
                        <span class="eh-st-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <p class="eh-st-no">Step {{ $i + 1 }}</p>
                        <h3>{{ $title }}</h3>
                        <p class="eh-st-text">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
