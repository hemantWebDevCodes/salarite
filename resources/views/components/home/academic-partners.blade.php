{{--
    Home section: "Academic Partnerships" - big banner on the left, the colleges stacked on the right. Click a college -> its banner shows.
    PLACE: right after <x-home.registration-cta />.
    IMAGES go straight in public/images/home/ . Names: academic-<key>-logo.png and academic-<key>-banner.jpg (a banner file that exists is used automatically,
    a college without a banner file shows a plain themed panel with its logo + name). New college = one more row in $partners.
    Style: css/pages/home.css, block "ACADEMIC PARTNERS" (hm-ap-*)    Script: js/pages/home-partners.js
--}}
@php
    // [name, file key]
    $partners = [
        ['IPS Business School', 'ips'],
        ['International School of Information & Management', 'iiim'],
        ['Shree Kkarni Universe College Jaipur', 'kkarni'],
    ];
    $img = fn ($file) => asset('images/home/' . $file);
    $has = fn ($file) => file_exists(public_path('images/home/' . $file));
@endphp
<section class="hm-section hm-ap" data-partners aria-labelledby="hmApTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <p class="hm-badge"><span><i class="bi bi-mortarboard-fill" aria-hidden="true"></i> Learning Partners</span></p>
            <h2 class="hm-title" id="hmApTitle">Academic <em>Partnerships</em></h2>
            <p class="hm-sub">Colleges and institutes that stand with Salarite to help students step into their careers.</p>
        </header>

        <div class="hm-ap-grid">
            <div class="hm-ap-stage">
                @foreach ($partners as [$name, $key])
                    <figure class="hm-ap-panel {{ $loop->first ? 'is-active' : '' }}" data-panel="{{ $loop->index }}" @if (! $loop->first) hidden @endif>
                        @if ($has("academic-$key-banner.jpg"))
                            <img src="{{ $img("academic-$key-banner.jpg") }}" width="1110" height="347" alt="{{ $name }}" loading="lazy" decoding="async">
                        @else
                            <div class="hm-ap-plain">
                                <span class="hm-ap-plain-logo"><img src="{{ $img("academic-$key-logo.png") }}" alt="" loading="lazy"></span>
                                <figcaption><strong>{{ $name }}</strong><span>Academic partner of Salarite</span></figcaption>
                            </div>
                        @endif
                    </figure>
                @endforeach
            </div>

            <ul class="hm-ap-list" role="tablist" aria-label="Partner colleges">
                @foreach ($partners as [$name, $key])
                    <li style="--i: {{ $loop->index }}">
                        <button type="button" class="hm-ap-card {{ $loop->first ? 'is-active' : '' }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-partner="{{ $loop->index }}">
                            <span class="hm-ap-logo"><img src="{{ $img("academic-$key-logo.png") }}" alt="" loading="lazy"></span>
                            <span class="hm-ap-name">{{ $name }}</span>
                            <i class="bi bi-arrow-right hm-ap-go" aria-hidden="true"></i>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
