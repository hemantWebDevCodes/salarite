@extends('layouts.employer')
@section('title', 'Employer dashboard | Salarite')
@section('bodyClass', 'emp-dash')

@php
    // Apne page ke link yahan daaliye
    $postJobUrl = '#';

    $used = $account['job_limit']['used'];
    $total = $account['job_limit']['total'];
    $usedPercent = $total > 0 ? min(100, round($used / $total * 100)) : 0;
    $days = $account['days_left'];
    $filtering = $q !== '' || $status !== 'all';

    // keeps tab, search and filter while moving between pages
    $pageUrl = fn ($n) => route('employer.dashboard', array_filter([
        'tab' => $tab === 'draft' ? 'draft' : null,
        'q' => $q !== '' ? $q : null,
        'status' => $status !== 'all' ? $status : null,
        'page' => $n > 1 ? $n : null,
    ]));
@endphp

@section('content')
<div class="app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board">
        {{-- Heading + main action --}}
        <section class="emp-banner emp-board-head">
            <span class="emp-banner-ic"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
            <div class="emp-banner-text">
                <h1>Job Posting</h1>
                <p>Manage your jobs and see who has applied.</p>
            </div>
            @if ($isSample)
                <span class="emp-sample">Sample data</span>
            @endif
            <a class="btn btn-primary emp-post" href="{{ $postJobUrl }}"><i class="bi bi-plus-lg"></i> Post a Job</a>
        </section>

        {{-- Numbers --}}
        <section class="emp-stats" aria-label="Plan summary">
            <div class="module emp-stat">
                <span class="emp-stat-ic"><i class="bi bi-list-task" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-stat-label">Jobs list</span>
                    <strong data-count="{{ $account['total_jobs'] }}">{{ $account['total_jobs'] }}</strong>
                    <small>Total jobs</small>
                </div>
            </div>
            <div class="module emp-stat">
                <span class="emp-stat-ic"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-stat-label">Job limit</span>
                    <strong>{{ $used }}/{{ $total }}</strong>
                    <div class="emp-bar" role="img" aria-label="{{ $used }} of {{ $total }} used"><i style="width: {{ $usedPercent }}%"></i></div>
                    <small>{{ $total === 0 ? 'No active plan' : ($used >= $total ? 'Limit reached' : ($total - $used).' left') }}</small>
                </div>
            </div>
            <div class="module emp-stat">
                <span class="emp-stat-ic"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                <div>
                    <span class="emp-stat-label">Valid till</span>
                    <strong>{{ $account['valid_till'] ?? '-' }}</strong>
                    <small class="{{ $days !== null && $days <= 7 ? 'warn' : '' }}">{{ $days === null ? 'No active plan' : ($days < 0 ? 'Plan expired' : ($days === 0 ? 'Ends today' : $days.($days === 1 ? ' day left' : ' days left'))) }}</small>
                </div>
            </div>
        </section>

        {{-- Tabs + search --}}
        <section class="module emp-toolbar">
            <nav class="emp-tabs" aria-label="Job lists">
                <a class="{{ $tab === 'posted' ? 'active' : '' }}" href="{{ route('employer.dashboard') }}" @if ($tab === 'posted') aria-current="page" @endif>Job Posting</a>
                <a class="{{ $tab === 'draft' ? 'active' : '' }}" href="{{ route('employer.dashboard', ['tab' => 'draft']) }}" @if ($tab === 'draft') aria-current="page" @endif>Job Draft</a>
            </nav>

            <form class="emp-search" action="{{ route('employer.dashboard') }}" method="get" role="search">
                @if ($tab === 'draft')
                    <input type="hidden" name="tab" value="draft">
                @endif
                <div class="input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control" type="search" name="q" value="{{ $q }}" placeholder="Search title, city or skill" maxlength="100" aria-label="Search jobs">
                </div>
                @if ($tab === 'posted')
                    <select class="form-select" name="status" id="empStatus" aria-label="Job status">
                        <option value="all" @selected($status === 'all')>All status</option>
                        <option value="live" @selected($status === 'live')>Live</option>
                        <option value="expired" @selected($status === 'expired')>Expired</option>
                    </select>
                @endif
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </section>

        {{-- Jobs --}}
        <div class="emp-jobs">
            @foreach ($jobs as $job)
                @include('pages.employer._job-card', ['job' => $job, 'i' => $loop->index])
            @endforeach

            @if (count($jobs) === 0)
                <section class="module emp-empty" style="grid-column: 1 / -1">
                    <span class="emp-banner-ic"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                    @if ($filtering)
                        <h2>No jobs match your search</h2>
                        <p>Try another word or clear the filters.</p>
                        <a class="btn btn-outline-primary" href="{{ route('employer.dashboard', $tab === 'draft' ? ['tab' => 'draft'] : []) }}">Clear search</a>
                    @else
                        <h2>{{ $tab === 'draft' ? 'No job drafts yet' : 'No jobs posted yet' }}</h2>
                        <p>{{ $tab === 'draft' ? 'Jobs you save as draft will show here.' : 'Post your first job to start receiving applications.' }}</p>
                        <a class="btn btn-primary" href="{{ $postJobUrl }}"><i class="bi bi-plus-lg"></i> Post a Job</a>
                    @endif
                </section>
            @endif
        </div>

        @if ($lastPage > 1)
            <nav class="emp-pager" aria-label="Pages">
                @if ($page > 1)
                    <a class="btn btn-sm btn-outline-primary" href="{{ $pageUrl($page - 1) }}"><i class="bi bi-arrow-left"></i> Previous</a>
                @else
                    <span></span>
                @endif
                <span>Page {{ $page }} of {{ $lastPage }}</span>
                @if ($page < $lastPage)
                    <a class="btn btn-sm btn-outline-primary" href="{{ $pageUrl($page + 1) }}">Next <i class="bi bi-arrow-right"></i></a>
                @else
                    <span></span>
                @endif
            </nav>
        @endif
    </div>
</div>
@endsection
