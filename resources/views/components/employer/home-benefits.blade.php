{{-- Benefits of Salarite Virtual HR: big illustration left (public/images/employer/virtual-hr-benefits.webp), 5 benefit cards right. --}}
@php
    $items = [
        ['bi-person',           'Not AI, Not a Bot',               'A real person working for you, dedicated to your success.'],
        ['bi-wallet2',          'Affordable HR Expertise',         'Get professional HR support without the hiring overhead.'],
        ['bi-lightning-charge', 'Flexible Engagement Models',      'Right-sized HR support - aligned to your business size & needs.'],
        ['bi-lock',             'Confidential & Secure Operations','Backed by SLAs and NDAs for complete peace of mind.'],
        ['bi-grid',             'Complete HR Ecosystem',           'Virtual HR + Onboarding + HR Policies + Documentation Support + Trainings + Compliance + Hiring — all in one platform.'],
    ];
@endphp

<section class="hm-section eh-bn" id="benefits">
    <div class="hm-wrap">
        <header class="hm-head">
            <h2 class="hm-title">Benefits of Salarite <em>Virtual HR</em></h2>
        </header>

        <div class="eh-bn-grid">
            <div class="eh-bn-art" aria-hidden="true">
                <img src="{{ asset('images/employer/virtual-hr-benefits.webp') }}" alt="" width="800" height="586" loading="lazy" decoding="async">
            </div>

            <ul class="eh-bn-list">
                @foreach ($items as [$icon, $title, $text])
                    <li class="eh-bn-card">
                        <span class="eh-bn-ic"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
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
