{{--
    Home section: "What Our Candidates Say" - customer stories slider: 3 cards per page on desktop, 2 tablet, 1 phone; arrows + dots appear when there are more stories than fit.
    Slider code is shared: js/pages/home-slider.js (CSS block "SHARED SLIDER").
    PLACE: after <x-home.blog-insights />.  Add a story = add one row to $stories.
    'photo' => null shows the default person icon; put a file in public/images/home/people/ and write its name to show a real photo.
    Style: resources/css/pages/home.css -> block "TESTIMONIALS" (classes start with hm-ts)
--}}
@php
    // [name, job title + company, story, city, industry, photo]
    $stories = [
        ['Surrendra Kumar', 'Sr. Relationship Manager, SMC Finance',
         'With 8 years of experience, I was searching for a Senior Relationship Manager role. Thanks to Salarite, I found the perfect job in Chandigarh! Their algorithm-based job search connected me with SMC Global Finance, and their expert team provided great support throughout the process. I\'m grateful to Salarite for aligning my career with my goals.',
         'Chandigarh', 'Financial Services', null],
        ['Kapil Joshi', 'Portfolio Manager, ICICI Home Finance Ltd.',
         'Salarite has been a game-changer in my career! Their algorithm-based job search matched me with ICICI Home Finance, aligning perfectly with my career goals. The career counsellors provided valuable insights and interview preparation support, boosting my confidence. Salarite is the go-to platform for career growth.',
         'Jaipur', 'Banking & Finance', null],
        ['Priya Sharma', 'Senior Software Engineer, Tech Mahindra',
         'The personalized guidance on Salarite helped me land my dream role! The platform understood my skill set and linked me directly with recruiters looking for specialized talent. The resume optimization and interview feedback gave me the edge I needed. Highly recommend Salarite for anyone looking to scale their career!',
         'Delhi NCR', 'IT & Software', null],
    ];
@endphp
<section class="hm-section hm-ts" data-snap-slider aria-labelledby="hmTsTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <p class="hm-badge"><span><i class="bi bi-chat-quote-fill" aria-hidden="true"></i> Success Stories</span></p>
            <h2 class="hm-title" id="hmTsTitle">What Our <em>Candidates</em> Say</h2>
            <p class="hm-sub">Real experiences from professionals who found their dream job through Salarite.</p>
        </header>

        <div class="hm-sl-viewport">
            <button type="button" class="hm-sl-arrow hm-sl-prev" aria-label="Previous stories"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
            <ul class="hm-sl-track">
            @foreach ($stories as [$name, $role, $text, $city, $industry, $photo])
                <li class="hm-sl-item">
                    <figure class="hm-ts-card">
                        <i class="bi bi-quote hm-ts-quote" aria-hidden="true"></i>
                        <span class="hm-ts-avatar" aria-hidden="true">
                            @if ($photo)<img src="{{ asset('images/home/people/' . $photo) }}" width="66" height="66" alt="" loading="lazy">@else<i class="bi bi-person-fill"></i>@endif
                        </span>
                        <figcaption>
                            <h3 class="hm-ts-name">{{ $name }}</h3>
                            <p class="hm-ts-role">{{ $role }}</p>
                        </figcaption>
                        <p class="hm-ts-stars" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<i class="bi bi-star-fill" aria-hidden="true"></i>@endfor</p>
                        <blockquote class="hm-ts-text">&ldquo;{{ $text }}&rdquo;</blockquote>
                        <p class="hm-ts-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $city }} &bull; {{ $industry }}</p>
                    </figure>
                </li>
            @endforeach
            </ul>
            <button type="button" class="hm-sl-arrow hm-sl-next" aria-label="Next stories"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </div>

        <div class="hm-sl-dots" role="group" aria-label="Story pages"></div>
    </div>
</section>
