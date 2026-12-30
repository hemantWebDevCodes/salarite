@extends('layouts.app')
@section('title', 'Job Listings | Salarite')

{{-- Entry point: candidate sidebar link = /jobs?from=dashboard (candidate sidebar + filter row)
                  header "Jobs" link     = /jobs                (candidate sidebar hidden, left Filter & sort sidebar) --}}
@php
    $fromDashboard = request()->query('from') === 'dashboard';
@endphp
@unless($fromDashboard)
    @section('hide_sidebar', '1')
@endunless

@push('styles')
    @vite('resources/css/pages/jobs-listing.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/jobs-listing.js')
@endpush

@section('content')
@php
$sortOptions=['recent'=>'Newest first','salary_desc'=>'Salary: high to low','salary_asc'=>'Salary: low to high','vacancies'=>'Most vacancies'];
$experienceOptions=[['Fresher',0,0.99],['1–3 yrs',1,3],['3–5 yrs',3,5],['5–10 yrs',5,10],['10+ yrs',10,99]];
$salaryOptions=[100000=>'₹1L',200000=>'₹2L',300000=>'₹3L',500000=>'₹5L',800000=>'₹8L',1000000=>'₹10L',1500000=>'₹15L'];
$jobTypes=['Full Time','Part Time','Internship','Contract'];
$locations=collect($jobs)->pluck('location')->unique()->values();
@endphp
<div class="jobs-page {{ $fromDashboard ? 'jobs-page--dashboard' : 'jobs-page--browse' }}" id="jobsPage">
    <div class="jobs-layout">
    <div class="jobs-results">
        <div class="jobs-heading">
            <h1>Job Listings</h1>
            <div class="jobs-tools-row"><button type="button" class="jobs-filter-toggle" id="openFilters" aria-controls="filterPanel" aria-expanded="false"><i class="bi bi-sliders"></i> Filters <span class="jf-badge" id="toolbarCount" hidden>0</span></button><div class="jobs-view-toggle" role="group" aria-label="Choose listing view"><button type="button" data-view="grid" aria-label="Grid view" aria-pressed="false"><i class="bi bi-grid"></i></button><button type="button" class="is-active" data-view="list" aria-label="List view" aria-pressed="true"><i class="bi bi-list-ul"></i></button></div></div>
        </div>

        {{-- Filters: desktop = ek row (pill dropdowns), tablet / mobile = slide-in drawer (Filters button) --}}
        <div class="jf-backdrop" id="jfBackdrop"></div>
        <aside class="jf-panel" id="filterPanel" aria-label="Filter and sort jobs">
            <div class="jf-head">
                <h2>Filter &amp; sort</h2>
                <button type="button" class="jf-clear" id="clearAll" hidden>Clear all (<span id="activeCount">0</span>)</button>
                <button type="button" class="jf-close" id="closeFilters" aria-label="Close filters"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="jf-body">
                {{-- 1. Sort by (single choice) --}}
                <div class="jf-pop jf-pop--sort" data-pop="sort">
                    <button type="button" class="jf-pop-btn" aria-expanded="false" aria-haspopup="true"><span class="jf-pop-label" id="sortLabel">{{ reset($sortOptions) }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                    <div class="jf-pop-body">
                        <section class="jf-sort" aria-labelledby="jfSortTitle">
                            <h3 class="jf-title" id="jfSortTitle">Sort by</h3>
                            <div class="jf-sort-box">
                                <div class="jf-chips" data-group="sort" role="group" aria-label="Sort by">
                                @foreach($sortOptions as $value => $label)
                                    <button type="button" class="jf-chip {{ $loop->first ? 'is-on' : '' }}" data-value="{{ $value }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
                                @endforeach
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                {{-- 2. Keyword --}}
                <section class="jf-group jf-group--inline"><label class="jf-title" for="jobSearch">Keyword</label><input type="search" class="jf-input" id="jobSearch" placeholder="Job title or company" autocomplete="off"></section>
                {{-- 3. Location --}}
                <section class="jf-group jf-group--inline"><label class="jf-title" for="locationFilter">Location</label>
                    <select class="jf-input jf-select" id="locationFilter">
                        <option value="">All locations</option>
                        @foreach($locations as $location)
                            <option value="{{ $location }}">{{ $location }}</option>
                        @endforeach
                    </select>
                </section>
                {{-- 4. Experience --}}
                <div class="jf-pop" data-pop="exp">
                    <button type="button" class="jf-pop-btn" aria-expanded="false" aria-haspopup="true"><span class="jf-pop-label">Experience</span><b class="jf-pop-count" hidden></b><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                    <div class="jf-pop-body">
                        <section class="jf-group"><h3 class="jf-title">Experience</h3>
                            <div class="jf-chips" data-group="exp" role="group" aria-label="Experience">
                            @foreach($experienceOptions as [$label, $min, $max])
                                <button type="button" class="jf-chip" data-value="{{ $label }}" data-min="{{ $min }}" data-max="{{ $max }}" aria-pressed="false">{{ $label }}</button>
                            @endforeach
                            </div>
                        </section>
                    </div>
                </div>
                {{-- 5. Skills: comma / Enter / paste / focus-out se tag banta hai (multiple skills) --}}
                <div class="jf-pop" data-pop="skills">
                    <button type="button" class="jf-pop-btn" aria-expanded="false" aria-haspopup="true"><span class="jf-pop-label">Skills</span><b class="jf-pop-count" hidden></b><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                    <div class="jf-pop-body jf-pop-body--wide">
                        <section class="jf-group"><label class="jf-title" for="skillSearch">Skills</label>
                            <div class="jf-input jf-tagbox" id="skillBox">
                                <div class="jf-chips jf-skill-tags" data-group="skills" role="group" aria-label="Selected skills"></div>
                                <input type="text" id="skillSearch" class="jf-tagbox-input" placeholder="Add skills, separated by comma" autocomplete="off" maxlength="80" enterkeyhint="done">
                            </div>
                        </section>
                    </div>
                </div>
                {{-- 6. Annual salary: min + max ek hi row me --}}
                <div class="jf-pop" data-pop="salary">
                    <button type="button" class="jf-pop-btn" aria-expanded="false" aria-haspopup="true"><span class="jf-pop-label">Salary</span><b class="jf-pop-count" hidden></b><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                    <div class="jf-pop-body jf-pop-body--wide">
                        <section class="jf-group"><h3 class="jf-title">Annual salary (INR)</h3>
                            <div class="jf-two">
                                <select class="jf-input jf-select" id="salaryMin" aria-label="Minimum annual salary"><option value="">Min</option>@foreach($salaryOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
                                <select class="jf-input jf-select" id="salaryMax" aria-label="Maximum annual salary"><option value="">Max</option>@foreach($salaryOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select>
                            </div>
                        </section>
                    </div>
                </div>
                {{-- 7. Job type --}}
                <div class="jf-pop" data-pop="type">
                    <button type="button" class="jf-pop-btn" aria-expanded="false" aria-haspopup="true"><span class="jf-pop-label">Job type</span><b class="jf-pop-count" hidden></b><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                    <div class="jf-pop-body">
                        <section class="jf-group"><h3 class="jf-title">Job type</h3>
                            <div class="jf-chips" data-group="type" role="group" aria-label="Job type">
                            @foreach($jobTypes as $type)
                                <button type="button" class="jf-chip" data-value="{{ $type }}" aria-pressed="false">{{ $type }}</button>
                            @endforeach
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <div class="jf-foot">
                <button type="button" class="btn btn-outline-primary" id="resetFilters">Reset</button>
                <button type="button" class="btn btn-primary" id="applyFilters">Show jobs</button>
            </div>
        </aside>

        <div class="jobs-results-head">
            <h2>Recommended jobs</h2>
            <p class="jobs-count"><span id="resultCount">{{ count($jobs) }}</span> opportunities available</p>
        </div>
    <div class="jobs-grid is-list" id="jobsGrid">
    @foreach($jobs as $job)
        <x-jobs.job-card :job="$job" :saved="in_array($job['id'], $savedIds)" :applied="in_array($job['id'], $appliedIds)" />
    @endforeach
    </div>
    <div class="jobs-empty" id="jobsEmpty" hidden><div><i class="bi bi-search"></i></div><h3>No jobs found</h3><p>Try changing your search or filters to see more opportunities.</p><button class="btn btn-outline-primary" type="button" id="emptyReset">Clear filters</button></div>
    <div class="jobs-pagination"><span>Showing <strong id="showingCount">{{ count($jobs) }}</strong> of {{ count($jobs) }} jobs</span><div><button type="button" disabled aria-label="Previous page"><i class="bi bi-chevron-left"></i></button><button type="button" class="current">1</button><button type="button" disabled aria-label="Next page"><i class="bi bi-chevron-right"></i></button></div></div>
    </div>
    </div>
    <p class="jobs-demo-note"><i class="bi bi-info-circle"></i> Sample job listings for UI preview. Connect your jobs API/database to display live openings.</p>
</div>
@endsection
