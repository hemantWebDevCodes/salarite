{{--
    EMPLOYER HOME: "Streamline Recruitment with Expert Support" - 4 recruitment services on a lavender band.
    Desktop = 4 columns, tablet = 2, phone = swipe slider (common <x-grid-slider>, css/shared/grid-slider.css).
    Style: resources/css/pages/employer-home.css (eh-rec*). Change a service: edit the $services list below.
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';
    $join = $link('employer.registration');      // TODO: point each service to its own page when those pages exist

    // icon, colour class, title, text, link
    $services = [
        ['bi-people',          'is-green',  'Talent Acquisition Support', 'We specialize in talent acquisition, providing your business with comprehensive solutions to identify, attract, and acquire the best-suited candidates for their specific needs.', $join],
        ['bi-clipboard-check', 'is-violet', 'Job Posting',                'We provide comprehensive job posting services, empowering your organization with a powerful platform to showcase your job openings and attract top talent.', $link('employer.jobs.create')],
        ['bi-mortarboard',     'is-amber',  'Campus Recruitment',         'We offer top-notch campus hiring services, connecting your organization with top talent from universities and colleges to cultivate a pipeline of promising young professionals.', $join],
        ['bi-briefcase',       'is-blue',   'Intern Hiring',              'We bridge the gap between your organization and bright young minds, facilitating connections that bring fresh perspectives and innovative ideas to fuel your organization’s growth.', $join],
    ];
@endphp
<section class="hm-section eh-rec" id="recruitment" aria-labelledby="ehRecTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <h2 class="hm-title" id="ehRecTitle">Streamline Recruitment with <em>Expert Support</em></h2>
        </header>

        <x-grid-slider class="eh-rec-grid" label="Recruitment services" :cols="4" :cols-md="2" slide="46%" slide-xs="82%">
            @foreach ($services as [$icon, $tone, $title, $text, $href])
                <li>
                    <article class="eh-rec-card {{ $tone }}">
                        <span class="eh-rec-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <a class="eh-rec-link" href="{{ $href }}">Learn more <i class="bi bi-arrow-right" aria-hidden="true"></i><span class="visually-hidden"> about {{ $title }}</span></a>
                    </article>
                </li>
            @endforeach
        </x-grid-slider>
    </div>
</section>
