{{--
    Home section: "Blogs & Career Insights" - filter tabs + 3 article cards (slides sideways when there are more).
    PLACE: after <x-home.registration-cta />.   Add a post = add one row to $posts below (cover image goes in public/images/home/blog/).
    Style: resources/css/pages/home.css -> block "BLOG INSIGHTS" (classes start with hm-bl)
--}}
@php
    $blogUrl = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');

    // tab label => key used in the posts below
    $tabs = ['all' => 'All Posts', 'freelancing' => 'Freelancing', 'job-market' => 'Job Market', 'part-time' => 'Part-Time', 'career-tips' => 'Career Tips'];

    // [tab key, label on the card, colour, minutes, title, short text, cover image, slug]   (cover = file in public/images/home/blog/)
    $posts = [
        ['freelancing', 'Freelancing', '#7c3aed', 5, '10 Best Freelance Hiring Websites in India to Find Remote Work',
         'Discover high-paying platforms for Indian freelancers to secure international and domestic gigs.', 'freelance.jpg', 'best-freelance-hiring-websites-in-india'],
        ['job-market', 'Market Trends', '#2e86a6', 6, 'Jaipur Job Market Trends: What Freshers & Professionals Need to Know?',
         'An in-depth guide to emerging industries, recruitment patterns, and top careers in Rajasthan.', 'jaipur.jpg', 'jaipur-job-market-trends'],
        ['part-time', 'Part-Time', '#e5586b', 4, 'Online Part-Time Jobs in Jaipur for Students and Housewives',
         'Flexible hybrid and work-from-home options to earn extra income on your own schedule.', 'parttime.jpg', 'online-part-time-jobs-in-jaipur'],
        ['career-tips', 'Career Tips', '#e08a1e', 5, 'How to Choose the Right Software Company in Jaipur as a Fresher?',
         'A simple guide for freshers starting an IT career: what to look for before you pick your first software company.', '../job-search.png', 'how-to-choose-the-right-software-company-in-jaipur-as-a-fresher'],
    ];
@endphp
<section class="hm-section hm-bl" aria-labelledby="hmBlTitle">
    <div class="hm-wrap">
        <header class="hm-bl-head">
            <div class="hm-bl-intro">
                <h2 class="hm-title hm-bl-title" id="hmBlTitle">Blogs &amp; <em>Career Insights</em></h2>
            </div>
            <div class="hm-bl-side">
                <div class="hm-bl-tabs" role="tablist" aria-label="Filter articles">
                    @foreach ($tabs as $key => $label)
                        <button type="button" class="hm-bl-tab {{ $loop->first ? 'is-active' : '' }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-tab="{{ $key }}">{{ $label }}</button>
                    @endforeach
                </div>
                <x-home.btn :href="$blogUrl">View All Articles</x-home.btn>
            </div>
        </header>

        <div class="hm-bl-viewport">
            <ul class="hm-bl-track" id="hmBlTrack">
                @foreach ($posts as [$tab, $label, $color, $min, $title, $text, $img, $slug])
                    <li class="hm-bl-card" data-tab="{{ $tab }}" style="--c: {{ $color }}">
                        <a class="hm-bl-media" href="{{ $blogUrl }}/{{ $slug }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset('images/home/blog/' . $img) }}" width="355" height="209" alt="" loading="lazy" decoding="async">
                        </a>
                        <div class="hm-bl-body">
                            <p class="hm-bl-meta"><span class="hm-bl-tag">{{ $label }}</span></p>
                            <h3 class="hm-bl-card-title"><a href="{{ $blogUrl }}/{{ $slug }}">{{ $title }}</a></h3>
                            <div class="hm-bl-foot">
                                <a class="hm-bl-read" href="{{ $blogUrl }}/{{ $slug }}">Read Article <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                <span class="hm-bl-time"><i class="bi bi-clock" aria-hidden="true"></i>{{ $min }} min read</span>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="hm-bl-empty" id="hmBlEmpty" hidden>New articles in this topic are coming soon.</p>
        </div>

        <div class="hm-bl-dots" id="hmBlDots" role="group" aria-label="Article pages"></div>
    </div>
</section>

@push('scripts')
<script>
/* Blog section: tab filter + dots for the sideways slider */
(() => {
    const sec = document.querySelector('.hm-bl');
    if (!sec) return;
    const track = sec.querySelector('#hmBlTrack'), dots = sec.querySelector('#hmBlDots'), empty = sec.querySelector('#hmBlEmpty');
    const tabs = [...sec.querySelectorAll('.hm-bl-tab')], cards = [...track.children];
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* one dot per "page" = per cards (3 desktop / 2 tablet / 1 phone) */
    const metrics = () => {
        const vis = cards.filter((c) => !c.hidden);
        if (!vis.length) return { n: 0, per: 1, step: 1 };
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0, w = vis[0].offsetWidth;
        const per = Math.max(1, Math.round((track.clientWidth + gap) / (w + gap)));
        return { n: vis.length, per, step: per * (w + gap) };
    };
    const buildDots = () => {
        dots.innerHTML = '';
        const m = metrics(), pages = Math.ceil(m.n / m.per);
        dots.hidden = pages < 2;
        for (let i = 0; i < pages; i++) {
            const b = document.createElement('button');
            b.type = 'button'; b.className = 'hm-bl-dot'; b.setAttribute('aria-label', 'Go to page ' + (i + 1));
            b.addEventListener('click', () => track.scrollTo({ left: i * metrics().step, behavior: calm ? 'auto' : 'smooth' }));
            dots.appendChild(b);
        }
        markDot();
    };
    const markDot = () => {
        const i = Math.round(track.scrollLeft / Math.max(metrics().step, 1));
        [...dots.children].forEach((d, k) => d.classList.toggle('is-active', k === i));
    };

    tabs.forEach((t) => t.addEventListener('click', () => {
        tabs.forEach((x) => { x.classList.toggle('is-active', x === t); x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
        let shown = 0;
        cards.forEach((c) => {
            const on = t.dataset.tab === 'all' || c.dataset.tab === t.dataset.tab;
            c.hidden = !on; if (on) { shown++; c.classList.remove('is-in'); void c.offsetWidth; c.classList.add('is-in'); }
        });
        empty.hidden = shown > 0;
        track.scrollTo({ left: 0 });
        buildDots();
    }));

    track.addEventListener('scroll', markDot, { passive: true });
    addEventListener('resize', buildDots);
    buildDots();
})();
</script>
@endpush