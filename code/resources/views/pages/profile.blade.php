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

    // value helper: old input first, then saved draft
    $v = fn ($key, $default = '') => old($key, $profile[$key] ?? $default);
@endphp

@section('content')
@php
    // Hero text for each step (same list is in custom.js)
    $heads = [
        1 => ["Let's start with you", 'Only 4 details are needed. Everything else can wait.', 'About 1 min', 25],
        2 => ['Your work', 'Helps us show jobs that fit you.', '30 seconds left', 60],
        3 => ['Your profile is ready', 'You can apply to jobs right now. Add more to get better matches.', 'All done', 100],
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

            @foreach ([1 => 'Personal Details', 2 => 'Employment Details', 3 => 'Review & Complete'] as $n => $label)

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

            <button type="button" class="btn btn-hero" id="doneJobsBtn">
                Show me jobs
                <i class="bi bi-arrow-right"></i>
            </button>

            <button type="button" class="btn btn-hero-outline" id="doneBackBtn">
                <i class="bi bi-arrow-left"></i>
                Back
            </button>

        </div>

    </div>

</section>

    <div class="card form-card wizard-card {{ $start === 3 ? 'd-none' : '' }}" id="wizardCard">
        <div class="row g-4">
            <div class="col-12 col-xl-9">
                @include('pages.profile._screen1')
                @include('pages.profile._screen2')
            </div>

            <aside class="col-xl-3 d-none d-xl-block">
                <div class="tip-card">
                    <img src="{{ asset('images/aside.svg') }}" alt="">
                    <strong><i class="bi bi-lightbulb"></i> Quick tip</strong>
                    <p id="tipText">Upload your resume and we will fill most details for you.</p>
                </div>
            </aside>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-prev" id="backBtn"><i class="bi bi-arrow-left"></i> Back</button>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFormBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset Form</button>
                <a href="#" class="skip-link" id="skipBtn">Skip for now</a>
                <button type="button" class="btn btn-primary" id="nextBtn" data-jobs="#">Continue <i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    @include('pages.profile._done')

    @include('pages.profile._modals')
</div>
@endsection
