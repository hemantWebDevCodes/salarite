@extends('layouts.employer')
@section('title', 'Job Listings | Salarite')
@section('bodyClass', 'emp-dash')

@php
    // Apne page ke link yahan daaliye
    $postJobUrl = route('employer.jobs.create');

    $filtering = $q !== '' || $type !== '' || $tab !== 'all';

    // builds a link that keeps tab, search, type and sort, and changes only what you pass in
    $link = function (array $change = []) use ($tab, $q, $sort, $type) {
        $now = array_merge(['tab' => $tab, 'q' => $q, 'sort' => $sort, 'type' => $type, 'page' => null], $change);
        if (($now['tab'] ?? 'all') === 'all') $now['tab'] = null;
        if (($now['sort'] ?? 'newest') === 'newest') $now['sort'] = null;

        return route('employer.dashboard', array_filter($now, fn ($v) => $v !== null && $v !== ''));
    };

    // Four summary cards (same as the reference image)
    $cards = [
        ['Active Jobs', $stats['active'], 'bi-briefcase-fill', 'c-purple'],
        ['Drafts', $stats['drafts'], 'bi-file-earmark-text-fill', 'c-blue'],
        ['Total Applications', $stats['applications'], 'bi-people-fill', 'c-green'],
        ['Shortlist', $stats['shortlisted'], 'bi-star-fill', 'c-orange'],
    ];

    // numbered pages: 1 ... 4 5 6 ... 12
    $pages = collect(range(1, $lastPage))->filter(fn ($n) => $n === 1 || $n === $lastPage || abs($n - $page) <= 1)->values();
    $from = $found === 0 ? 0 : ($page - 1) * $perPage + 1;
    $to = min($found, $page * $perPage);
@endphp

@section('content')
<div class="app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board">
        {{-- Heading + main action --}}
        <section class="emp-page-head">
            <div>
                <h1>Job Listings</h1>
                <p>Manage and track all your job openings</p>
            </div>
            @if ($isSample)
                <span class="emp-sample">Sample data</span>
            @endif
            <a class="btn btn-primary emp-post" href="{{ $postJobUrl }}"><i class="bi bi-plus-lg"></i> Create Job</a>
        </section>

        @if (session('status'))
            <div class="tb-flash" role="status"><i class="bi bi-check-circle-fill"></i> {{ session('status') }}</div>
        @endif

        {{-- Four number cards --}}
        <section class="emp-kpis" aria-label="Summary">
            @foreach ($cards as $c)
                <div class="emp-kpi {{ $c[3] }}">
                    <span class="emp-kpi-ic"><i class="bi {{ $c[2] }}" aria-hidden="true"></i></span>
                    <div>
                        <span class="emp-kpi-label">{{ $c[0] }}</span>
                        <strong>{{ str_pad((string) $c[1], 2, '0', STR_PAD_LEFT) }}</strong>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Tabs, search, sort and filter --}}
        <section class="emp-filterbar" aria-label="Find jobs">
            <form class="emp-find" action="{{ route('employer.dashboard') }}" method="get" role="search" id="empFind">
                @if ($tab !== 'all')
                    <input type="hidden" name="tab" value="{{ $tab }}">
                @endif
                <nav class="emp-status-tabs" aria-label="Job status">
                    @foreach ($tabs as $key => $label)
                        <a class="{{ $tab === $key ? 'active' : '' }}" href="{{ $link(['tab' => $key]) }}" @if ($tab === $key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key] }}</span></a>
                    @endforeach
                </nav>
                <div class="emp-find-fields">
                    <div class="input-icon emp-find-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input class="form-control" type="search" name="q" value="{{ $q }}" placeholder="Search job title, city or skill" maxlength="100" aria-label="Search jobs" id="empSearch">
                    </div>
                    <label class="emp-select">
                        <span class="visually-hidden">Job type</span>
                        <select class="form-select js-auto-submit" name="type" aria-label="Job type">
                            <option value="">All job types</option>
                            @foreach ($types as $t)
                                <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="emp-select">
                        <span class="visually-hidden">Sort by</span>
                        <select class="form-select js-auto-submit" name="sort" aria-label="Sort by">
                            @foreach ($sorts as $key => $label)
                                <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="btn btn-primary emp-find-btn" type="submit"><i class="bi bi-search" aria-hidden="true"></i><span>Search</span></button>
                    @if ($filtering)
                        <a class="btn btn-outline-primary emp-find-clear" href="{{ route('employer.dashboard') }}"><i class="bi bi-x-lg" aria-hidden="true"></i><span>Clear</span></a>
                    @endif
                </div>
                <div class="emp-find-footer">
                    <span class="emp-viewbar-text"><b>{{ $found }}</b> {{ $found === 1 ? 'job' : 'jobs' }}</span>
                    <div class="emp-view-toggle" role="group" aria-label="Card layout">
                        <button type="button" class="emp-view-btn" data-cols="1" aria-pressed="false" title="One card per row"><i class="bi bi-view-stacked" aria-hidden="true"></i><span>List</span></button>
                        <button type="button" class="emp-view-btn" data-cols="2" aria-pressed="true" title="Two cards per row"><i class="bi bi-grid-fill" aria-hidden="true"></i><span>Grid</span></button>
                    </div>
                </div>
            </form>
        </section>

        {{-- Jobs --}}
        <div class="emp-list is-grid" id="empList" aria-live="polite">
            @foreach ($jobs as $job)
                @include('components.employer.job-card', ['job' => $job, 'i' => $loop->index])
            @endforeach

            @if (count($jobs) === 0)
                <section class="emp-listing emp-empty">
                    <span class="emp-banner-ic"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                    @if ($filtering)
                        <h2>No jobs match your search</h2>
                        <p>Try another word, or clear the search and filters.</p>
                        <a class="btn btn-outline-primary" href="{{ route('employer.dashboard') }}">Clear search</a>
                    @else
                        <h2>No jobs posted yet</h2>
                        <p>Post your first job to start receiving applications.</p>
                        <a class="btn btn-primary" href="{{ $postJobUrl }}"><i class="bi bi-plus-lg"></i> Create Job</a>
                    @endif
                </section>
            @endif
        </div>

        @if ($found > 0)
            <nav class="emp-pager" aria-label="Pages">
                <span class="emp-pager-text">Showing {{ $from }}–{{ $to }} of {{ $found }}</span>
                @if ($lastPage > 1)
                    <div class="emp-pages">
                        @if ($page > 1)
                            <a class="emp-page" href="{{ $link(['page' => $page - 1]) }}" aria-label="Previous page"><i class="bi bi-chevron-left"></i></a>
                        @else
                            <span class="emp-page off" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                        @endif
                        @foreach ($pages as $n)
                            @if (! $loop->first && $n - $pages[$loop->index - 1] > 1)
                                <span class="emp-page gap" aria-hidden="true">…</span>
                            @endif
                            <a class="emp-page {{ $n === $page ? 'active' : '' }}" href="{{ $link(['page' => $n]) }}" @if ($n === $page) aria-current="page" @endif>{{ $n }}</a>
                        @endforeach
                        @if ($page < $lastPage)
                            <a class="emp-page" href="{{ $link(['page' => $page + 1]) }}" aria-label="Next page"><i class="bi bi-chevron-right"></i></a>
                        @else
                            <span class="emp-page off" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                        @endif
                    </div>
                @endif
            </nav>
        @endif
    </div>
</div>
@endsection
