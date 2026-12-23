{{--
    ONE shared review slider for the candidate and employer pages (edit $stories here, both pages change): 3 cards per page on desktop, 2 tablet, 1 phone; arrows + dots appear when there are more stories than fit.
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
        ['Smriti Vyas', 'Owner, RK Vyas Industryz Private Limited',
         'We’ve been using Salarite’s Virtual HR services for a few months, and the experience has been excellent. The HR experts are knowledgeable, responsive, and truly understand the challenges MSMEs face. They’ve helped us streamline our processes and focus more on business growth instead of daily HR hassles.',
         null, null, null],
        ['Vaibhav Dhawan', 'MD, Taurus Spice Mills',
         'Salarite’s Virtual HR service has been a huge support for our organization. Their team handles everything from employee onboarding to daily HR coordination with complete professionalism. It has saved us both time and cost while keeping our HR operations organized and compliant. Highly satisfied with their service!',
         null, null, 'images/home/partner-taurus.png'],
        ['Umesh Johari', 'Owner, The Money Express',
         'As the owner of The Money Express, I’m impressed with Salarite\'s hiring ecosystem. We needed top-notch Telecallers and Relationship Managers, and Salarite delivered beyond our expectations. Their intuitive platform and exceptional candidate pool stood out. We\'ve seen significant improvement in the quality of our hires and overall team performance. Salarite has become an indispensable part of our growth strategy.',
         null, null, null],
        ['Rolika Singh', 'Director, Arena Animation – Jaipur',
         'Salarite revolutionized our hiring at Arena Animation, saving us time in finding Admin, HR, and Educational Consultant roles. The candidate quality was exceptional, and we filled positions faster than ever. Their user-friendly platform and responsive support made the process smooth. Salarite is our go-to solution for building strong teams quickly.',
         null, null, null],
    ];
@endphp
{{-- keeps the arrows beside the cards instead of over the text --}}
<style>@media (min-width: 768px) { .hm-ts .hm-sl-viewport { padding-inline: 54px; } }</style>
<section class="hm-section hm-ts" data-snap-slider aria-labelledby="hmTsTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <p class="hm-badge"><span><i class="bi bi-chat-quote-fill" aria-hidden="true"></i> Success Stories</span></p>
            <h2 class="hm-title" id="hmTsTitle">What People <em>Say</em> About Us</h2>
            <p class="hm-sub">Real experiences from candidates and employers who use Salarite.</p>
        </header>

        <div class="hm-sl-viewport">
            <button type="button" class="hm-sl-arrow hm-sl-prev" aria-label="Previous stories"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
            <ul class="hm-sl-track">
            @foreach ($stories as [$name, $role, $text, $city, $industry, $photo])
                <li class="hm-sl-item">
                    <figure class="hm-ts-card">
                        <i class="bi bi-quote hm-ts-quote" aria-hidden="true"></i>
                        <span class="hm-ts-avatar" aria-hidden="true">
                            @if ($photo)<img src="{{ asset(str_contains($photo, '/') ? $photo : 'images/home/people/' . $photo) }}" width="66" height="66" alt="" loading="lazy">@else<i class="bi bi-person-fill"></i>@endif
                        </span>
                        <figcaption>
                            <h3 class="hm-ts-name">{{ $name }}</h3>
                            <p class="hm-ts-role">{{ $role }}</p>
                        </figcaption>
                        <p class="hm-ts-stars" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<i class="bi bi-star-fill" aria-hidden="true"></i>@endfor</p>
                        <blockquote class="hm-ts-text"@unless ($city) style="-webkit-line-clamp: 7" @endunless>&ldquo;{{ $text }}&rdquo;</blockquote>
                        @if ($city)
                            <p class="hm-ts-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $city }} &bull; {{ $industry }}</p>
                        @endif
                    </figure>
                </li>
            @endforeach
            </ul>
            <button type="button" class="hm-sl-arrow hm-sl-next" aria-label="Next stories"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </div>

        <div class="hm-sl-dots" role="group" aria-label="Story pages"></div>
    </div>
</section>
