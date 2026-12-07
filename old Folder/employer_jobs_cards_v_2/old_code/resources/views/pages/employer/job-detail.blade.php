@extends('layouts.employer')
@section('title', $job['title'].' | Salarite')
@section('bodyClass', 'emp-dash')

@php
    // Apne page ke link yahan daaliye
    $editUrl = '#';
    $responsesUrl = '#';
    $leadsUrl = '#';

    $salary = '₹'.$job['salary_min'].' - ₹'.$job['salary_max'].' per month';
    $posted = \Illuminate\Support\Carbon::parse($job['posted_at'])->diffForHumans();
    $isDraft = $job['status'] === 'draft';
    $skills = $job['skills'] ?? [];
    $sections = $job['description'] ?? [];
@endphp

@section('content')
<div class="app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board jd">
        <a class="jd-back" href="{{ route('employer.dashboard') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Job List</a>

        {{-- Hero --}}
        <section class="jd-hero" aria-label="Job summary">
            <div class="jd-hero-top">
                <span class="jc-logo jd-logo" aria-hidden="true">{{ mb_strtoupper(mb_substr($job['title'], 0, 1)) }}</span>
                <div class="jd-hero-text">
                    <p class="jd-ago"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $posted }}</p>
                    <h1>{{ $job['title'] }}</h1>
                    <p class="jc-sub">
                        <span><i class="bi bi-building" aria-hidden="true"></i>{{ $job['company'] }}</span>
                        @if (!empty($job['location']))<span><i class="bi bi-geo-alt" aria-hidden="true"></i>Location: {{ $job['location'] }}</span>@endif
                        @if (!empty($job['industry']))<span><i class="bi bi-buildings" aria-hidden="true"></i>Industry: {{ $job['industry'] }}</span>@endif
                    </p>
                </div>
                <a class="jc-edit" href="{{ $editUrl }}"><i class="bi bi-pencil-fill" aria-hidden="true"></i> Edit Job</a>
            </div>

            @unless ($isDraft)
                <div class="jc-tiles">
                    <a class="jc-tile t-app" href="{{ $responsesUrl }}">
                        <span class="jc-tile-ic"><i class="bi bi-file-earmark-person-fill" aria-hidden="true"></i></span>
                        <span class="jc-tile-text"><strong>{{ number_format($job['responses']) }}</strong><b>Applications</b><small>From Candidates</small></span>
                        <i class="bi bi-arrow-up-right jc-tile-go" aria-hidden="true"></i>
                    </a>
                    <a class="jc-tile t-rel" href="{{ $leadsUrl }}">
                        <span class="jc-tile-ic"><i class="bi bi-bullseye" aria-hidden="true"></i></span>
                        <span class="jc-tile-text"><strong>{{ number_format($job['hot_leads']) }}</strong><b>Relevant</b><small>Match your job post</small></span>
                        <i class="bi bi-arrow-up-right jc-tile-go" aria-hidden="true"></i>
                    </a>
                </div>
            @endunless
        </section>

        <div class="jd-cols">
            <div class="jd-main">
                @if (count($skills))
                    <section class="jd-card">
                        <h2>Skills</h2>
                        <ul class="jd-chips">
                            @foreach ($skills as $s)<li>{{ $s }}</li>@endforeach
                        </ul>
                    </section>
                @endif

                @foreach ($sections as $sec)
                    <section class="jd-card">
                        <h2>{{ $sec['title'] }}</h2>
                        @if (!empty($sec['text']))<p>{{ $sec['text'] }}</p>@endif
                        @if (!empty($sec['items']))
                            <ul class="jd-list">
                                @foreach ($sec['items'] as $item)<li>{{ $item }}</li>@endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>

            <aside class="jd-side jd-card" aria-label="Job overview">
                <h2>Job overview</h2>
                <div class="jd-salary"><span>Salary</span><strong>{{ $salary }}</strong></div>
                <dl class="jd-ov">
                    @if (!empty($job['vacancies']))<div><dt>Vacancies</dt><dd>{{ $job['vacancies'] }}</dd></div>@endif
                    @if (!empty($job['job_type']))<div><dt>Job Type</dt><dd>{{ $job['job_type'] }}</dd></div>@endif
                    @if (!empty($job['experience']))<div><dt>Experience</dt><dd>{{ $job['experience'] }}</dd></div>@endif
                    @if (!empty($job['education']))<div><dt>Education</dt><dd>{{ $job['education'] }}</dd></div>@endif
                    @if (!empty($job['english']))<div><dt>English</dt><dd>{{ $job['english'] }}</dd></div>@endif
                </dl>
            </aside>
        </div>
    </div>
</div>
@endsection
