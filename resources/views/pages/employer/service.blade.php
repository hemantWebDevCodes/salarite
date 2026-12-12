{{-- Virtual HR and HR Strategy & Setup. Text comes from PlanCatalog::service(), plans from PlanCatalog::consultPlans(). --}}
@extends('layouts.employer')
@section('title', $service['title'].' | Salarite')
@section('bodyClass', 'emp-dash sp-page')

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board sp-board">
        @if (session('status'))
            <div class="sp-flash" role="status"><i class="bi bi-check-circle-fill"></i><span>{{ session('status') }}</span></div>
        @endif

        {{-- hero --}}
        <section class="sp-hero">
            <div class="sp-hero-copy">
                <span class="sp-eyebrow"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i> {{ $service['eyebrow'] }}</span>
                <h1>{{ $service['title'] }}</h1>
                <p>{{ $service['tagline'] }}</p>
                <div class="sp-hero-actions">
                    <button type="button" class="sp-btn sp-btn-primary sp-btn-lg"
                            data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="{{ $serviceName }}">
                        <i class="bi bi-telephone-outbound"></i> Request a Call Back
                    </button>
                    <a class="sp-btn sp-btn-white sp-btn-lg" href="#plans"><i class="bi bi-grid-3x3-gap"></i> See plans</a>
                </div>
            </div>

            <aside class="sp-hero-card" aria-label="Your status">
                <div class="sp-hero-card-top">
                    <span class="sp-svc-icon"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i></span>
                    @if ($sub['active'])
                        <span class="sp-pill is-ok"><i></i> Active</span>
                    @else
                        <span class="sp-pill">Not subscribed</span>
                    @endif
                </div>
                <ul class="sp-checks">
                    @foreach ($service['points'] as $point)
                        <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $point }}</span></li>
                    @endforeach
                </ul>
                <div class="sp-hero-card-foot">
                    <span>Valid until</span><b>{{ $sub['valid_label'] ?? 'N/A' }}</b>
                </div>
            </aside>
        </section>

        {{-- what is included --}}
        <section class="sp-section" aria-labelledby="spFeatures">
            <div class="sp-section-head">
                <h2 id="spFeatures">{{ $service['features_title'] }}</h2>
            </div>
            <div class="sp-feature-grid">
                @foreach ($service['features'] as $f)
                    <article class="sp-feature">
                        <span class="sp-feature-ic"><i class="bi {{ $f[0] }}" aria-hidden="true"></i></span>
                        <h3>{{ $f[1] }}</h3>
                        <p>{{ $f[2] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- how it works --}}
        <section class="sp-section" aria-labelledby="spSteps">
            <div class="sp-section-head">
                <h2 id="spSteps">{{ $service['steps_title'] }}</h2>
            </div>
            <ol class="sp-steps" style="--steps: {{ count($service['steps']) }}">
                @foreach ($service['steps'] as $i => $step)
                    <li>
                        <span class="sp-step-no">{{ $i + 1 }}</span>
                        <h3>{{ $step[0] }}</h3>
                        <p>{{ $step[1] }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- plans --}}
        <section class="sp-section" id="plans" aria-labelledby="spPlans">
            <div class="sp-section-head">
                <div>
                    <h2 id="spPlans">{{ $service['plans_title'] }}</h2>
                    <p>{{ $service['plans_text'] }}</p>
                </div>
                @if ($isSample)<span class="sp-sample">Sample data</span>@endif
            </div>

            @if (count($plans))
                <div class="sp-plan-grid">
                    @foreach ($plans as $plan)
                        @include('components.employer.plan-card', ['plan' => $plan, 'kind' => 'consult', 'service' => $serviceName])
                    @endforeach
                </div>
            @else
                <div class="sp-empty">
                    <span class="sp-empty-ic"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                    <h3>Plans are tailored for you</h3>
                    <p>Tell us what you need and our team will suggest the right {{ $service['title'] }} package.</p>
                    <button type="button" class="sp-btn sp-btn-primary"
                            data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="{{ $serviceName }}">
                        <i class="bi bi-telephone-outbound"></i> Request a Call Back
                    </button>
                </div>
            @endif
        </section>

        {{-- faq --}}
        <section class="sp-section" aria-labelledby="spFaq">
            <div class="sp-section-head"><h2 id="spFaq">Frequently asked questions</h2></div>
            <div class="sp-faq">
                @foreach ($service['faqs'] as $faq)
                    <details name="spFaq" @if ($loop->first) open @endif>
                        <summary><span>{{ $faq[0] }}</span><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- closing call to action --}}
        <section class="sp-cta">
            <div>
                <h2>{{ $service['cta_title'] }}</h2>
                <p>{{ $service['cta_text'] }}</p>
            </div>
            <div class="sp-cta-actions">
                <button type="button" class="sp-btn sp-btn-white sp-btn-lg"
                        data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="{{ $serviceName }}">
                    <i class="bi bi-telephone-outbound"></i> Get a Call Back
                </button>
                <a class="sp-cta-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $account['support_phone']) }}"><i class="bi bi-telephone"></i> {{ $account['support_phone'] }}</a>
            </div>
        </section>
    </div>
</div>

@include('components.employer.purchase-callback-modal')
@endsection
