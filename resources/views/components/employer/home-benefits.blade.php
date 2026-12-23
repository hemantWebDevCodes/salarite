{{-- Benefits of Salarite Virtual HR: illustration card left, 2x2 benefit cards + wide ecosystem card right. No tabs. --}}
@php
    $cards = [
        ['bi-person',           'Dedicated human',    'Not AI, Not a Bot',                'A real person working for you, dedicated to your success.'],
        ['bi-wallet2',          'No hiring overhead', 'Affordable HR Expertise',          'Get professional HR support without the hiring overhead.'],
        ['bi-lightning-charge', 'Fits your size',     'Flexible Engagement Models',       'Right-sized HR support - aligned to your business size & needs.'],
        ['bi-lock',             'SLA & NDA',          'Confidential & Secure Operations', 'Backed by SLAs and NDAs for complete peace of mind.'],
    ];
    $services = ['Virtual HR', 'Onboarding', 'HR Policies', 'Documentation Support', 'Trainings', 'Compliance', 'Hiring'];
@endphp

<section class="hm-section eh-bn" id="benefits">
    <div class="hm-wrap eh-bn-wrap">
        <header class="eh-bn-head">
            <span class="eh-bn-badge"><i class="bi bi-stars" aria-hidden="true"></i> The Salarite Advantage</span>
            <h2 class="hm-title">Benefits of Salarite <em>Virtual HR</em></h2>
            <p>A dedicated human HR expert backed by our complete HR platform.</p>
        </header>

        <div class="eh-bn-grid">
            <div class="eh-bn-box eh-bn-art">
                <h3>Virtual HR in Action</h3>
                <img src="{{ asset('images/employer/virtual-hr-benefits.webp') }}" alt="Virtual HR manager: dedicated, affordable, flexible, secure, complete platform" width="933" height="767" loading="lazy" decoding="async">
            </div>

            <ul class="eh-bn-list">
                @foreach ($cards as [$icon, $tag, $title, $text])
                    <li class="eh-bn-box eh-bn-card">
                        <div class="eh-bn-top">
                            <span class="eh-bn-ic"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
                            <span class="eh-bn-tag">{{ $tag }}</span>
                        </div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </li>
                @endforeach

                <li class="eh-bn-box eh-bn-eco">
                    <span class="eh-bn-ic eh-bn-ic--lg"><i class="bi bi-grid" aria-hidden="true"></i></span>
                    <div>
                        <h3>Complete HR Ecosystem</h3>
                        <p>Everything below, all in one platform.</p>
                        <ul>
                            @foreach ($services as $service)
                                <li>{{ $service }}</li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
