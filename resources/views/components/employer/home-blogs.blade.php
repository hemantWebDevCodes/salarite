{{-- EMPLOYER blogs only: own content and images, same design as the candidate blogs.
     Row = [tab, label, colour, minutes, title, text, image, slug]. Add a post = add one row. --}}
@php
    $blogUrl = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');

    // [tab key, label on the card, colour, minutes, title, short text, cover image, slug]   (cover = file in public/images/home/blog/)
    $posts = [
        ['employer', '', '#7c3aed', 0, '8 Expert Strategies for Recruiters to overcome Hiring Difficulties',
         '', 'https://salarite.com/storage/blogs/cc8qcLvBSpMxvrmwCPG5TyOO1XX0NL9i8AIWm3PM.jpg', '8-expert-strategies-for-recruiters-to-overcome-hiring-difficulties'],
        ['employer', '', '#2e86a6', 0, 'Emotional Intelligence in Hiring: The Secret Ingredient for Team Success',
         '', 'https://salarite.com/storage/blogs/e2sAbnqmuHnURcOk2q66uoWEK5Na6jnJxot0AD2J.jpg', 'emotional-intelligence-in-hiring-the-secret-ingredient-for-team-success'],
        ['employer', '', '#e5586b', 0, 'Balancing Technology and Human Touch in the Hiring Process',
         '', 'https://salarite.com/storage/blogs/ZsyNqfGSeM8iKcGTb9HrXBmT1Z9wsrWLkwIfvlcF.jpg', 'balancing-technology-and-human-touch-in-the-hiring-process'],
        ['employer', '', '#e08a1e', 0, 'The Importance of Employee Training and Choosing the Right Training Method',
         '', 'https://salarite.com/storage/blogs/UYBWuIjisFIyP4fZTLQdUu19M4Hl9RPONdm2R52G.jpg', 'the-importance-of-employee-training-and-choosing-the-right-training-method'],
    ];
@endphp
<style>.eh-bl .hm-bl-media img { object-fit: contain; background: #fff; }</style>
<section class="hm-section hm-bl eh-bl" aria-labelledby="hmBlTitle">
    <div class="hm-wrap">
        <header class="hm-bl-head">
            <div class="hm-bl-intro">
                <h2 class="hm-title hm-bl-title" id="hmBlTitle">Blogs &amp; <em>Hiring Insights</em></h2>
            </div>
            <div class="hm-bl-side">
                <x-home.btn :href="$blogUrl">View All Articles</x-home.btn>
            </div>
        </header>

        <div class="hm-bl-viewport">
            <ul class="hm-bl-track" id="hmBlTrack">
                @foreach ($posts as [$tab, $label, $color, $min, $title, $text, $img, $slug])
                    <li class="hm-bl-card" data-tab="{{ $tab }}" style="--c: {{ $color }}">
                        <a class="hm-bl-media" href="{{ $blogUrl }}/{{ $slug }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ $img }}" width="355" height="209" alt="" loading="lazy" decoding="async">
                        </a>
                        <div class="hm-bl-body">
                            <h3 class="hm-bl-card-title"><a href="{{ $blogUrl }}/{{ $slug }}">{{ $title }}</a></h3>
                            <div class="hm-bl-foot">
                                <a class="hm-bl-read" href="{{ $blogUrl }}/{{ $slug }}">Read Article <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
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