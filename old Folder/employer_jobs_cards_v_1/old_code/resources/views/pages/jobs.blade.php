@extends('layouts.app')
@section('title', 'Jobs | Salarite')

@section('content')
<div class="jobs-page">
    <section class="module jobs-head">
        <div class="module-head">
            <span class="module-ic"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
            <div><h2>Jobs for you</h2><p>Start-ups and MSMEs hiring right now.</p></div>
        </div>
        <form class="jobs-search" action="{{ route('jobs.index') }}" method="get" role="search">
            <div class="input-icon"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" type="search" name="q" value="{{ $q }}" placeholder="Search title, company, city or skill" aria-label="Search jobs"></div>
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </section>

    <div class="jobs-grid">
        @forelse ($jobs as $job)
            <article class="module job-item">
                <header>
                    <span class="job-logo">{{ mb_strtoupper(mb_substr($job['company'], 0, 1)) }}</span>
                    <div class="job-title">
                        <h3>{{ $job['title'] }}</h3>
                        <p>{{ $job['company'] }}</p>
                    </div>
                    <span class="job-time">{{ $job['posted'] }}</span>
                </header>
                <ul class="job-tags">
                    <li>{{ $job['type'] }}</li><li>{{ $job['mode'] }}</li><li>{{ $job['experience'] }}</li>
                </ul>
                <p class="job-meta"><i class="bi bi-geo-alt"></i> {{ $job['location'] }} <span>·</span> <i class="bi bi-currency-rupee"></i> {{ $job['salary'] }}</p>
                <div class="job-skills">
                    @foreach ($job['skills'] as $skill)<span>{{ $skill }}</span>@endforeach
                </div>
                <a href="#" class="btn btn-primary btn-sm w-100">Apply now <i class="bi bi-arrow-right ms-1"></i></a>
            </article>
        @empty
            <section class="module job-empty">
                <i class="bi bi-inbox"></i>
                <h3>No jobs match your search</h3>
                <a class="btn btn-outline-primary" href="{{ route('jobs.index') }}">Clear search</a>
            </section>
        @endforelse
    </div>
</div>
@endsection
