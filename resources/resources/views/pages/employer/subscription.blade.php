@extends('layouts.employer')
@section('title', 'My Subscription | Salarite')
@section('bodyClass', 'emp-dash sp-page')

@php
    $job = $subs['job-posting'];
    $activeCount = count(array_filter($subs, fn ($s) => $s['active']));
    $used = ($job['total'] ?? 0) - ($job['remaining'] ?? 0);
    $usedPct = ($job['total'] ?? 0) > 0 ? min(100, max(0, round($used / $job['total'] * 100))) : 0;
    $expiring = $job['days_left'] !== null && $job['days_left'] <= 15;
    $pages = ['virtual-hr' => route('employer.virtual-hr'), 'hr-strategy' => route('employer.hr-strategy')];
    $tones = ['virtual-hr' => 'is-violet', 'hr-strategy' => 'is-blue'];
@endphp

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board sp-board">
        <section class="sp-head">
            <div>
                <span class="sp-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Employer account</span>
                <h1>My Subscription</h1>
                <p>Manage your plans, usage and renewals in one place.</p>
            </div>
            <a class="sp-btn sp-btn-primary" href="{{ route('employer.plans') }}"><i class="bi bi-grid-3x3-gap"></i> View All Plans</a>
        </section>

        @if (session('status'))
            <div class="sp-flash" role="status"><i class="bi bi-check-circle-fill"></i><span>{{ session('status') }}</span></div>
        @endif

        {{-- summary --}}
        <section class="emp-kpis sp-kpis" aria-label="Summary">
            <div class="emp-kpi c-purple">
                <span class="emp-kpi-ic"><i class="bi bi-patch-check-fill" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-kpi-label">Active services</span>
                    <strong>{{ str_pad((string) $activeCount, 2, '0', STR_PAD_LEFT) }} <small>of {{ count($subs) }}</small></strong>
                </div>
            </div>
            <div class="emp-kpi c-green">
                <span class="emp-kpi-ic"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-kpi-label">Job slots left</span>
                    <strong>{{ $job['remaining'] !== null ? str_pad((string) $job['remaining'], 2, '0', STR_PAD_LEFT) : '—' }} @if ($job['total'] !== null)<small>of {{ $job['total'] }}</small>@endif</strong>
                </div>
            </div>
            <div class="emp-kpi {{ $expiring ? 'c-orange' : 'c-blue' }}">
                <span class="emp-kpi-ic"><i class="bi bi-calendar-check-fill" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-kpi-label">Job plan valid until</span>
                    <strong class="is-date">{{ $job['valid_label'] ?? '—' }}</strong>
                    @if ($job['days_left'] !== null)<span class="emp-kpi-note">{{ $job['days_left'] }} days left</span>@endif
                </div>
            </div>
        </section>

        <section class="sp-svc-grid" aria-label="Your services">
            {{-- Job Posting --}}
            <article class="sp-svc is-active">
                <div class="sp-svc-top">
                    <span class="sp-svc-icon"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></span>
                    @if ($job['active'])
                        <span class="sp-pill is-ok"><i></i> Active</span>
                    @else
                        <span class="sp-pill">No data yet</span>
                    @endif
                </div>
                <h2>Job Posting</h2>
                <p class="sp-svc-sub">Post openings and manage applicants.</p>

                <div class="sp-usage">
                    <div class="sp-usage-row">
                        <span>Jobs used</span>
                        <b>{{ $job['total'] !== null ? $used.' of '.$job['total'] : '—' }}</b>
                    </div>
                    <div class="sp-meter" role="progressbar" aria-label="Jobs used" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $usedPct }}">
                        <i style="width: {{ $usedPct }}%"></i>
                    </div>
                </div>

                <dl class="sp-facts">
                    <div><dt><i class="bi bi-collection" aria-hidden="true"></i> Total jobs</dt><dd>{{ $job['total'] ?? '—' }}</dd></div>
                    <div><dt><i class="bi bi-hourglass-split" aria-hidden="true"></i> Remaining jobs</dt><dd>{{ $job['remaining'] ?? '—' }}</dd></div>
                    <div><dt><i class="bi bi-calendar-check" aria-hidden="true"></i> Valid until</dt><dd>{{ $job['valid_label'] ?? 'Not available' }}</dd></div>
                </dl>

                <div class="sp-svc-actions">
                    <a class="sp-btn sp-btn-primary" href="{{ route('employer.plans', ['tab' => 'job-posting']) }}"><i class="bi bi-plus-circle"></i> Get More Jobs</a>
                    <a class="sp-btn sp-btn-ghost" href="{{ route('employer.dashboard') }}">Manage jobs</a>
                </div>
            </article>

            {{-- Virtual HR, HR Strategy & Setup --}}
            @foreach ($services as $svc)
                @php $key = $svc['key']; $name = \App\Services\PlanCatalog::SERVICE_NAMES[$key]; $sub = $subs[$key]; @endphp
                <article class="sp-svc">
                    <div class="sp-svc-top">
                        <span class="sp-svc-icon {{ $tones[$key] }}"><i class="bi {{ $svc['icon'] }}" aria-hidden="true"></i></span>
                        @if ($sub['active'])
                            <span class="sp-pill is-ok"><i></i> Active</span>
                        @else
                            <span class="sp-pill">Not subscribed</span>
                        @endif
                    </div>
                    <h2>{{ $svc['title'] }}</h2>
                    <p class="sp-svc-sub">{{ $svc['tagline'] }}</p>

                    <ul class="sp-checks is-compact">
                        @foreach (array_slice($svc['points'], 0, 3) as $point)
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>

                    <dl class="sp-facts">
                        <div><dt><i class="bi bi-calendar-event" aria-hidden="true"></i> Valid until</dt><dd>{{ $sub['valid_label'] ?? 'N/A' }}</dd></div>
                    </dl>

                    <div class="sp-svc-actions">
                        <button type="button" class="sp-btn sp-btn-primary"
                                data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="{{ $name }}">
                            <i class="bi bi-cart3"></i> Get Plan
                        </button>
                        <a class="sp-btn sp-btn-ghost" href="{{ $pages[$key] }}">Learn more</a>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="sp-note">
            <span class="sp-note-ic"><i class="bi bi-headset" aria-hidden="true"></i></span>
            <p>Not sure which service fits? Select <strong>Get Plan</strong> and our team will call you, or reach us at
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $account['support_phone']) }}">{{ $account['support_phone'] }}</a>.</p>
            <a class="sp-link" href="{{ route('employer.plans') }}">Compare all plans <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </section>
    </div>
</div>

@include('components.employer.purchase-callback-modal')
@endsection
