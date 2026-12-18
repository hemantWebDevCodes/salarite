@extends('layouts.app')
@section('title', 'Set up your profile | Salarite')

@php
    // Dummy lists: real project me DB / API se aayengi
    $industries = ['IT Services & Consulting', 'Fintech / Payments', 'E-commerce', 'EdTech', 'Healthcare', 'Banking & Finance', 'Manufacturing', 'Media & Entertainment', 'Other'];
    $functionalAreas = ['Software Development', 'UI/UX Design', 'Quality Assurance', 'Internationalization (i18n) Services', 'Data Science', 'Sales & Business Development', 'Human Resources', 'Customer Support'];
    $jobTypes = ['Work from Office', 'Work from home', 'Hybrid'];
    $employmentTypes = ['Full Time', 'Part Time', 'Internship', 'Freelance', 'Contract'];
    $mediums = ['English', 'Hindi', 'Other'];
    $boards = ['Rajasthan Board of Secondary Education (RBSE)', 'CBSE', 'ICSE', 'Other State Board'];
    $suggestCities = ['Jaipur', 'Delhi NCR', 'Remote', 'Bengaluru', 'Mumbai', 'Pune', 'Hyderabad'];

    // "Find your Dream Job" button: apne jobs page ka link yahan daaliye, e.g. route('jobs.index')
    $jobsUrl = url('/jobs');

    // value helper: old input first, then saved draft
    $v = fn ($key, $default = '') => old($key, $profile[$key] ?? $default);
@endphp

@section('content')
@php
    // Hero text for each step (same list is in profile-wizard.js)
    $heads = [
        1 => ['Personal Details', 'Let recruiters know who you are.', 'About 1 min', 25],
        2 => ['Employment Details', 'Tell us about your current status and experience.', 'About 2 min', 50],
        3 => ['Education', 'Share your academic background.', 'About 1 min', 75],
        4 => ['Review and Complete', 'Review your profile and finish setup.', 'Almost done', 100],
    ];
    [$title, $sub, $eta, $barWidth] = $heads[$start];
@endphp
<div class="profile-page" id="wizard" data-start="{{ $start }}">

<section class="wizard-hero" id="hero" data-step="{{ $start }}">

    {{-- Profile score ring (only visible on step 3) --}}
    <div class="score-ring" id="ring" style="--p: {{ $strength }}">
        <div>
            <strong id="pct">{{ $strength }}%</strong>
            <span class="visually-hidden">Profile strength</span>
        </div>
    </div>

    <div class="hero-body">

        {{-- Top information --}}
        <div class="hero-top">
            <span class="mini-eta" id="eta">
                <i class="bi bi-clock"></i>
                {{ $eta }}
            </span>
        </div>

        {{-- Title --}}
        <h1 id="heroTitle">{{ $title }}</h1>

        {{-- Description --}}
        <p id="heroSub">{{ $sub }}</p>

        {{-- Timeline --}}
        <nav class="mini-steps" id="miniSteps" aria-label="Profile steps">

            @foreach ([1 => 'Personal Details', 2 => 'Employment Details', 3 => 'Education', 4 => 'Review and Complete'] as $n => $label)

                <button
                    type="button"
                    class="mini-step {{ $n === $start ? 'active' : ($n < $start ? 'done' : '') }}"
                    data-step="{{ $n }}"
                    @if ($n === $start)
                        aria-current="step"
                    @endif
                >

                    <span class="dot">
                        @if ($n < $start)
                            <i class="bi bi-check-lg"></i>
                        @else
                            {{ $n }}
                        @endif
                    </span>

                    <span class="mini-label">
                        {{ $label }}
                    </span>

                </button>

            @endforeach

        </nav>

        {{-- Step 3 buttons --}}
        <div class="hero-actions">

            <button type="button" class="btn btn-primary" id="doneJobsBtn">
                <i class="bi bi-rocket-takeoff"></i>
                Finish profile
            </button>

            <button type="button" class="btn btn-outline-primary" id="doneBackBtn">
                <i class="bi bi-arrow-left"></i>
                Back
            </button>

        </div>

    </div>

</section>

    <div class="wizard-card {{ $start === 4 ? 'd-none' : '' }}" id="wizardCard" data-step="{{ $start }}">
        @include('components.profile.personal-details')
        @include('components.profile.employment-details')
        @include('components.profile.education-section')

        <div class="form-actions module">
            <button type="button" class="btn btn-prev" id="backBtn"><i class="bi bi-arrow-left"></i> Back</button>
            <div class="actions-right">
                <button type="button" class="btn btn-reset" id="resetFormBtn"><i class="bi bi-arrow-counterclockwise"></i> Reset Form</button>
                <a href="#" class="skip-link" id="skipBtn">Skip for now</a>
                <button type="button" class="btn btn-primary" id="nextBtn" data-jobs="{{ $jobsUrl }}">Continue <i class="bi bi-arrow-right"></i></button>
            </div>
        </div>

        {{-- Quick tip --}}
        <aside class="tip-card module">
            <div class="tip-main">
                <img src="{{ asset('images/aside.svg') }}" width="320" height="260" alt="">
                <div>
                    <strong><i class="bi bi-lightbulb"></i> Quick tip</strong>
                    <p id="tipText">Upload your resume and we will fill most details for you.</p>
                </div>
            </div>
            <ul class="tip-points">
                <li><i class="bi bi-check-lg" aria-hidden="true"></i> Better job matches</li>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i> Easy for recruiters to read</li>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i> You can edit it any time</li>
            </ul>
        </aside>
    </div>

    @include('components.profile.profile-completion')

    @include('components.profile.profile-modals')

    @include('components.profile.profile-review-actions')
</div>
@endsection

@push('scripts')
    @vite('resources/js/pages/profile-wizard.js')
@endpush
