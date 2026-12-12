@extends('layouts.employer')
@section('title', 'Employer registration | Salarite')

@php
    // Apne links yahan daaliye
    $dashboardUrl = route('employer.dashboard');
    $termsUrl = '#';

    $steps = [
        1 => ['Provisional Information', 'Your contact details', 'bi-person-vcard'],
        2 => ['Registration', 'GST or PAN', 'bi-patch-check'],
        3 => ['Company Logo', 'Logo and submit', 'bi-image'],
    ];
@endphp

@section('content')
<div id="employer" data-start="{{ $start }}" data-done="{{ implode(',', $done) }}">

    <section class="emp-banner">
        <span class="emp-banner-ic"><i class="bi bi-buildings" aria-hidden="true"></i></span>
        <div class="emp-banner-text">
            <h1>Set up your employer account</h1>
            <p>Three short steps to start hiring on Salarite.</p>
        </div>
        <div class="emp-progress">
            <span id="stepCount">{{ $submitted ? 'Submitted' : 'Step '.$start.' of 3' }}</span>
            <div class="emp-bar" aria-hidden="true"><i id="stepBar" style="width: {{ $submitted ? 100 : round(count($done) / 3 * 100) }}%"></i></div>
        </div>
    </section>

    <div class="emp-grid">
        <aside class="emp-side">
            {{-- Stepper --}}
            <nav class="module emp-stepper" aria-label="Registration steps">
                <ol class="emp-steps">
                    @foreach ($steps as $n => $step)
                        @php $isDone = in_array($n, $done, true); @endphp
                        <li class="{{ $isDone ? 'done' : '' }} {{ !$submitted && $n === $start ? 'active' : '' }}" data-step="{{ $n }}" data-icon="{{ $step[2] }}">
                            <button type="button" class="emp-step">
                                <span class="emp-dot"><i class="bi {{ $isDone && ($submitted || $n !== $start) ? 'bi-check-lg' : $step[2] }}" aria-hidden="true"></i></span>
                                <span class="emp-step-text">
                                    <strong>{{ $step[0] }}</strong>
                                    <small>{{ $step[1] }}</small>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ol>
            </nav>

            {{-- Live preview of what is being filled --}}
            <div class="module emp-preview">
                <span class="emp-preview-title">Company preview</span>
                <div class="emp-preview-logo" id="pvLogo" data-default="{{ asset('images/company-default-1.svg') }}">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Company logo">
                    @else
                        <img src="{{ asset('images/company-default-1.svg') }}" alt="Company logo">
                    @endif
                </div>
                <strong id="pvName">Your company name</strong>
                <span class="emp-status" id="pvStatus">Not verified yet</span>
                <ul>
                    <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span id="pvAddress">Address comes from GST</span></li>
                    <li><i class="bi bi-envelope" aria-hidden="true"></i><span id="pvEmail">Official email</span></li>
                    <li><i class="bi bi-phone" aria-hidden="true"></i><span id="pvPhone">Mobile number</span></li>
                </ul>
            </div>
        </aside>

        <div class="emp-main">
            @include('components.employer.onboarding-company-preview')
            @include('components.employer.onboarding-registration-fields')
            @include('components.employer.onboarding-logo-upload')

            <section class="module emp-submitted {{ $submitted ? 'show' : '' }}" id="submittedCard">
                <span class="emp-tick"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                <h2>Your company details are submitted</h2>
                <p>Thank you for registering with Salarite.</p>
                <div class="emp-done-actions">
                    <button type="button" class="btn btn-prev js-edit-back"><i class="bi bi-arrow-left"></i> Back</button>
                    <a href="{{ $dashboardUrl }}" class="btn btn-primary js-dashboard">Go to Dashboard <i class="bi bi-arrow-right"></i></a>
                </div>
            </section>
        </div>
    </div>

    @include('components.employer.onboarding-success-modal')
</div>
@endsection
