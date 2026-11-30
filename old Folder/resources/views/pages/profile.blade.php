@extends('layouts.app')
@section('title', 'Complete Your Profile | Salarite')

@php
    // Dummy lists - real project me DB / API se aayengi
    $industries = ['IT Services & Consulting', 'Fintech / Payments', 'E-commerce', 'EdTech', 'Healthcare', 'Banking & Finance', 'Manufacturing', 'Media & Entertainment', 'Other'];
    $functionalAreas = ['Software Development', 'UI/UX Design', 'Quality Assurance', 'Internationalization (i18n) Services', 'Data Science', 'Sales & Business Development', 'Human Resources', 'Customer Support'];
    $locations = ['Jaipur', 'Delhi', 'Shahdara', 'Noida', 'Gurugram', 'Mumbai', 'Pune', 'Bengaluru', 'Hyderabad'];
    $noticePeriods = ['Immediate', '0 - 15 days', '15 - 30 days', '1 - 2 months', '2 - 3 months', 'More than 3 months'];
    $empStatus = ['Full Time', 'Part Time', 'Internship', 'Freelance', 'Contract'];
    $jobTypes = ['Work from Office', 'Work from home', 'Hybrid'];
    $mediums = ['English', 'Hindi', 'Other'];
    $boards = ['Rajasthan Board of Secondary Education (RBSE)', 'CBSE', 'ICSE', 'Other State Board'];
@endphp

@section('content')
<div class="profile-page">

    <section class="page-banner">
        <div>
            <span class="eyebrow">PROFILE SETUP &middot; STEP <span id="stepCount">1</span> OF 4</span>
            <h1>Complete Your Profile</h1>
            <p>Help us know more about you to get better job recommendations.</p>
        </div>
        <div class="banner-art"><i class="bi bi-bullseye"></i></div>
    </section>

    {{-- Clickable stepper --}}
    <div class="stepper" id="stepper">
        <div class="step active"><span class="step-icon"><i class="bi bi-person icon-default"></i><i class="bi bi-check-lg icon-done"></i></span><span>Personal Details</span></div>
        <div class="step"><span class="step-icon"><i class="bi bi-briefcase icon-default"></i><i class="bi bi-check-lg icon-done"></i></span><span>Employment Details</span></div>
        <div class="step"><span class="step-icon"><i class="bi bi-stars icon-default"></i><i class="bi bi-check-lg icon-done"></i></span><span>Skills</span></div>
        <div class="step"><span class="step-icon"><i class="bi bi-mortarboard icon-default"></i><i class="bi bi-check-lg icon-done"></i></span><span>Education</span></div>
    </div>

    <form id="profileForm" method="POST" action="{{ route('profile.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        <div class="form-card">
            @include('pages.profile.step1-personal')
            @include('pages.profile.step2-employment')
            @include('pages.profile.step3-skills')
            @include('pages.profile.step4-education')
        </div>
    </form>
</div>
@endsection
