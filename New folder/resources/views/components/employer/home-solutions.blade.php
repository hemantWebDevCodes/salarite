{{--
    EMPLOYER HOME: "Our Solutions" - 7 services in a slider (Splide). Card = picture, tag, title, 4-line text, "Read more" (opens a popup with the full text).
    Style: resources/css/pages/employer-home.css (eh-sol*)   |   Slider + popup: resources/js/pages/employer-solutions.js
    Pictures: drop a file named after the service in public/images/employer/solutions/  (talent-acquisition.svg, job-posting.svg, virtual-hr.svg,
              hr-documentation.svg, campus-recruitment.svg, intern-hiring.svg, training-needs.svg  - .svg, .png or .webp). No file = icon tile is shown.
    To add / change a service: edit the $solutions list (one entry each).
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';
    $join = $link('employer.registration');      // TODO: point each service to its own page when those pages exist

    // slug (= picture file name), icon, colour class, tag, title, full text, [3 key points], link
    $solutions = [
        ['talent-acquisition', 'bi-people', 'is-violet', 'Popular', 'Talent Acquisition Support',
            'Identify and attract top-tier candidates with confidence. Our dedicated team uses proven strategies, advanced technology, and industry expertise to help you hire smarter and faster. From sourcing and screening to shortlisting, we focus on delivering the right people for the right roles. With a strong talent pipeline built around your culture and goals, we ensure your organisation achieves long-term growth, stability, and measurable business success.',
            ['Sourcing and screening', 'Shortlisting of the right people', 'A talent pipeline built around your culture'], $join],
        ['job-posting', 'bi-megaphone', 'is-blue', 'Dedicated support', 'Job Posting',
            'Maximise the impact of your hiring by showcasing opportunities to a wide and diverse audience across India. We optimise postings to improve visibility and attract skilled professionals who meet your needs. By targeting the right channels, your vacancies reach qualified candidates faster, saving valuable time and effort. With a seamless process that enhances both reach and quality, we help you connect with talent perfectly suited for your growing team.',
            ['Postings optimised for visibility', 'Targeted channels, qualified reach', 'Fill roles faster, save time and effort'], $link('employer.jobs.create')],
        ['virtual-hr', 'bi-headset', 'is-teal', 'Full service', 'Virtual HR',
            'Virtual HR gives your organisation access to a dedicated, experienced professional who manages all essential HR functions remotely. From recruitment, onboarding, and compliance to policies, and employee engagement, every process is handled with efficiency. Unlike AI tools or generic software, Virtual HR offers personalised guidance and expertise tailored to your business needs. This cost-effective solution ensures smooth HR operations without the overhead of maintaining a full in-house HR department.',
            ['Recruitment and onboarding', 'Policies and compliance', 'Employee engagement'], $link('employer.virtual-hr')],
        ['hr-documentation', 'bi-file-earmark-text', 'is-amber', 'Paperwork', 'HR Documentation',
            'Streamline your hiring process with our comprehensive HR documentation support. From preparing offer letters to seamless employee onboarding, we ensure every step is handled with accuracy and care. Our service reduces administrative workload, improves compliance, and creates a smooth start for new hires. With efficient documentation, your organisation builds a professional foundation for long-term success and employee satisfaction.',
            ['Offer letters and onboarding', 'Less administrative workload', 'Better compliance'], $join],
        ['campus-recruitment', 'bi-mortarboard', 'is-rose', 'Fresh talent', 'Campus Recruitment',
            'Campus recruitment helps organisations tap into the potential of fresh graduates and young talent from leading institutions. Our structured programs are designed to connect you with enthusiastic students who bring creativity, energy, and innovative ideas to the workplace. From planning and coordination to conducting drives, we ensure a seamless process. This approach builds a steady pipeline of skilled professionals aligned with your company’s culture and long-term growth objectives.',
            ['Planning and coordination', 'Conducting campus drives', 'A steady pipeline of fresh talent'], $join],
        ['intern-hiring', 'bi-person-workspace', 'is-indigo', 'Early careers', 'Intern Hiring',
            'Intern hiring enables organisations to onboard motivated individuals eager to learn, contribute, and grow. Through a structured selection process, we help you find interns who can add value to projects and daily operations. Interns bring fresh perspectives, enthusiasm, and adaptability, often becoming future full-time employees. With proper mentoring and guidance, they not only gain practical experience but also enhance your organisation’s productivity and long-term talent development strategy.',
            ['Structured selection process', 'Interns ready to contribute', 'Future full-time talent'], $join],
        ['training-needs', 'bi-graph-up-arrow', 'is-green', 'Upskilling', 'Training Needs',
            'Identifying and addressing training needs is essential for developing a skilled, high-performing workforce. We assess gaps in knowledge, behaviour, and competencies across teams to design tailored training programs. These sessions are aimed at improving employee efficiency, leadership skills, compliance awareness, and overall engagement. By investing in continuous learning, your organisation strengthens its talent pool, drives productivity, and ensures employees are prepared to meet future challenges with confidence and competence.',
            ['Skill and behaviour gap review', 'Tailored training programs', 'Stronger, future-ready teams'], $join],
    ];

    // picture for a service, if the file exists
    $picture = function (string $slug) {
        foreach (['svg', 'png', 'webp', 'jpg'] as $ext) {
            if (file_exists(public_path("images/employer/solutions/{$slug}.{$ext}"))) {
                return asset("images/employer/solutions/{$slug}.{$ext}");
            }
        }
        return null;
    };
@endphp
<section class="hm-section eh-sol" id="solutions" aria-labelledby="ehSolTitle">
    <div class="hm-wrap">
        <header class="hm-head eh-sol-head">
            <p class="hm-badge"><span><i class="bi bi-stars" aria-hidden="true"></i> What we offer</span></p>
            <h2 class="hm-title" id="ehSolTitle">Our <em>Solutions</em></h2>
            <p class="hm-sub">Comprehensive HR, recruitment, and training solutions designed to help your business grow faster.</p>
        </header>

        <div class="splide eh-sol-slider js-sol-slider" aria-label="Our solutions">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach ($solutions as [$slug, $icon, $tone, $tag, $title, $text, $points, $href])
                        @php $img = $picture($slug); @endphp
                        <li class="splide__slide">
                            <article class="eh-sol-card {{ $tone }}">
                                <div class="eh-sol-top">
                                    @if ($img)
                                        <img class="eh-sol-pic" src="{{ $img }}" alt="" loading="lazy" width="190" height="150">
                                    @else
                                        <span class="eh-sol-ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                                    @endif
                                    <span class="eh-sol-tag">{{ $tag }}</span>
                                </div>
                                <h3>{{ $title }}</h3>
                                <p class="eh-sol-sum">{{ $text }}</p>
                                <button type="button" class="eh-sol-more" data-bs-toggle="modal" data-bs-target="#ehSolModal"
                                        data-title="{{ $title }}" data-text="{{ $text }}" data-points='@json($points)' data-href="{{ $href }}" data-icon="{{ $icon }}">
                                    Read more <i class="bi bi-arrow-right" aria-hidden="true"></i><span class="visually-hidden"> about {{ $title }}</span>
                                </button>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="eh-sol-ctrl" aria-label="Slider controls">
            <button type="button" class="eh-sol-arrow" data-sol-prev aria-label="Previous solutions"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
            <button type="button" class="eh-sol-arrow" data-sol-next aria-label="Next solutions"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
        </div>
    </div>

    {{-- one popup for all cards, filled by js/pages/employer-solutions.js --}}
    <div class="modal fade eh-sol-modal" id="ehSolModal" tabindex="-1" aria-labelledby="ehSolModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="eh-sm-head">
                    <span class="eh-sm-ic" aria-hidden="true"><i class="bi"></i></span>
                    <h3 id="ehSolModalTitle"></h3>
                    <button type="button" class="eh-sm-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </div>
                <div class="eh-sm-body">
                    <p class="eh-sm-text"></p>
                    <ul class="eh-sm-pts"></ul>
                    <x-home.btn href="#" class="eh-sm-cta">Get started</x-home.btn>
                </div>
            </div>
        </div>
    </div>
</section>
