@extends('layouts.app')
@section('title', $title . ' | Salarite')

{{-- Saved Jobs aur Applied Jobs: candidate dashboard pages (filters nahi, sirf grid / list) --}}

@push('styles')
    @vite('resources/css/pages/jobs-listing.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/jobs-listing.js')
@endpush

@section('content')
<div class="jobs-page jobs-page--dashboard" id="jobsPage" data-list="{{ $list }}" data-jobs-url="{{ route('jobs.index') }}">
    <div class="jobs-layout">
    <div class="jobs-results">
        <div class="jobs-heading">
            <h1>{{ $title }}</h1>
            <div class="jobs-tools-row"><div class="jobs-view-toggle" role="group" aria-label="Choose listing view"><button type="button" data-view="grid" aria-label="Grid view" aria-pressed="false"><i class="bi bi-grid"></i></button><button type="button" class="is-active" data-view="list" aria-label="List view" aria-pressed="true"><i class="bi bi-list-ul"></i></button></div></div>
        </div>

        <div class="jobs-results-head">
            <h2>{{ $subtitle }}</h2>
            <p class="jobs-count"><span class="js-job-count">{{ count($jobs) }}</span> {{ $countLabel }}</p>
        </div>

        <div class="jobs-grid is-list" id="jobsGrid" @if(!count($jobs)) style="display:none" @endif>
            @foreach($jobs as $job)
                <x-jobs.job-card :job="$job" :saved="in_array($job['id'], $savedIds)" :applied="in_array($job['id'], $appliedIds)" />
            @endforeach
        </div>

        <div class="jobs-empty" id="jobsEmpty" @if(count($jobs)) hidden @endif>
            <div><i class="bi {{ $emptyIcon }}"></i></div>
            <h3>{{ $emptyTitle }}</h3>
            <p>{{ $emptyText }}</p>
            <a class="btn btn-outline-primary" href="{{ route('jobs.index', ['from' => 'dashboard']) }}">Browse jobs</a>
        </div>
    </div>
    </div>
</div>
@endsection
