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
$jobs = [
['id'=>1,'company'=>'TechNova Solutions','exp_min'=>1,'exp_max'=>3,'sal_min'=>400000,'sal_max'=>700000,'days'=>2,'vacancies'=>5,'title'=>'Frontend Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹4L – 7L / year','posted'=>'2 days ago','level'=>'1–3 years','skills'=>['React.js','JavaScript','CSS','Bootstrap'],'icon'=>'bi-code-slash','tone'=>'violet'],
['id'=>2,'company'=>'CodeCraft Labs','exp_min'=>2,'exp_max'=>4,'sal_min'=>500000,'sal_max'=>800000,'days'=>3,'vacancies'=>3,'title'=>'Laravel Developer','type'=>'Full Time','work'=>'Remote','location'=>'Remote','salary'=>'₹5L – 8L / year','posted'=>'3 days ago','level'=>'2–4 years','skills'=>['Laravel','PHP','MySQL','REST API'],'icon'=>'bi-layers','tone'=>'rose'],
['id'=>3,'company'=>'PixelWorks Studio','exp_min'=>0,'exp_max'=>0,'sal_min'=>144000,'sal_max'=>216000,'days'=>5,'vacancies'=>10,'title'=>'React Developer (Intern)','type'=>'Internship','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹12K – 18K / month','posted'=>'5 days ago','level'=>'Fresher','skills'=>['React.js','JavaScript','Redux'],'icon'=>'bi-braces','tone'=>'cyan'],
['id'=>4,'company'=>'Webzy Infotech','exp_min'=>1,'exp_max'=>2,'sal_min'=>300000,'sal_max'=>500000,'days'=>7,'vacancies'=>2,'title'=>'PHP Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹3L – 5L / year','posted'=>'1 week ago','level'=>'1–2 years','skills'=>['PHP','Laravel','MySQL'],'icon'=>'bi-filetype-php','tone'=>'blue'],
['id'=>5,'company'=>'DesignHive Creative','exp_min'=>2,'exp_max'=>3,'sal_min'=>300000,'sal_max'=>480000,'days'=>7,'vacancies'=>1,'title'=>'UI/UX Designer','type'=>'Contract','work'=>'Remote','location'=>'Remote','salary'=>'₹25K – 40K / month','posted'=>'1 week ago','level'=>'2–3 years','skills'=>['Figma','Wireframing','Prototyping'],'icon'=>'bi-palette','tone'=>'orange'],
['id'=>6,'company'=>'BrightPath Digital','exp_min'=>0,'exp_max'=>0,'sal_min'=>180000,'sal_max'=>264000,'days'=>14,'vacancies'=>4,'title'=>'Junior Web Developer','type'=>'Part Time','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹15K – 22K / month','posted'=>'2 weeks ago','level'=>'Fresher','skills'=>['HTML','CSS','JavaScript'],'icon'=>'bi-window','tone'=>'green'],
];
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
        <article class="job-card" data-title="{{ strtolower($job['title']) }}" data-type="{{ $job['type'] }}" data-work="{{ $job['work'] }}" data-location="{{ $job['location'] }}" data-search="{{ strtolower($job['title'].' '.$job['company'].' '.implode(' ', $job['skills']).' '.$job['location'].' '.$job['type'].' '.$job['work'].' '.$job['level']) }}" data-id="{{ $job['id'] }}" data-skills="{{ strtolower(implode('|', $job['skills'])) }}" data-exp-min="{{ $job['exp_min'] }}" data-exp-max="{{ $job['exp_max'] }}" data-sal-min="{{ $job['sal_min'] }}" data-sal-max="{{ $job['sal_max'] }}" data-days="{{ $job['days'] }}" data-vac="{{ $job['vacancies'] }}">
            <div class="job-card-top"><div class="job-icon"><i class="bi {{ $job['icon'] }}"></i></div><div class="job-main-info"><div class="job-title-line"><h3>{{ $job['title'] }}</h3>@php($status = $job['status'] ?? 'Active')<span class="job-status {{ strtolower($status) === 'active' ? '' : 'is-inactive' }}"><i></i> {{ $status }}</span></div><p class="job-company">{{ $job['company'] }}</p><div class="job-meta"><span>{{ $job['location'] }}</span><span>{{ $job['type'] }}</span><span>{{ $job['posted'] }}</span></div></div><div class="job-actions"><button class="job-icon-btn save-job" type="button" aria-label="Save {{ $job['title'] }}" title="Save job"><i class="bi bi-bookmark"></i></button><div class="share-wrap"><button class="job-icon-btn share-job" type="button" aria-label="Share {{ $job['title'] }}" title="Share job" aria-expanded="false"><i class="bi bi-share"></i></button><div class="share-menu" hidden><button type="button" class="copy-job"><i class="bi bi-link-45deg"></i> Copy job link</button><button type="button" class="share-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</button><button type="button" class="share-linkedin"><i class="bi bi-linkedin"></i> LinkedIn</button><button type="button" class="share-email"><i class="bi bi-envelope"></i> Email</button></div></div></div></div>
            <div class="job-tags">@foreach(array_slice($job['skills'], 0, 4) as $skill)<span>{{ $skill }}</span>@endforeach @if(count($job['skills']) > 4)<span class="job-tag-more" title="{{ implode(', ', array_slice($job['skills'], 4)) }}">+{{ count($job['skills']) - 4 }}</span>@endif</div>
            <div class="job-card-bottom">
                <div class="job-figures"><div class="job-salary">{{ $job['salary'] }}</div><div class="job-vacancy">{{ $job['level'] }} <i></i> {{ $job['vacancies'] }} {{ \Illuminate\Support\Str::plural('opening', $job['vacancies']) }}</div></div>
                <div class="job-card-btns"><button type="button" class="btn btn-outline-primary btn-view" data-job-id="{{ $job['id'] }}" data-job="{{ $job['title'] }}" aria-label="View details" title="View details"><i class="bi bi-eye" aria-hidden="true"></i><span class="btn-txt">View details</span></button><button type="button" class="btn btn-primary btn-apply" data-job="{{ $job['title'] }}">Apply now</button></div>
            </div>
        </article>
    @endforeach
    </div>
    <div class="jobs-empty" id="jobsEmpty" hidden><div><i class="bi bi-search"></i></div><h3>No jobs found</h3><p>Try changing your search or filters to see more opportunities.</p><button class="btn btn-outline-primary" type="button" id="emptyReset">Clear filters</button></div>
    <div class="jobs-pagination"><span>Showing <strong id="showingCount">{{ count($jobs) }}</strong> of {{ count($jobs) }} jobs</span><div><button type="button" disabled aria-label="Previous page"><i class="bi bi-chevron-left"></i></button><button type="button" class="current">1</button><button type="button" disabled aria-label="Next page"><i class="bi bi-chevron-right"></i></button></div></div>
    </div>
    </div>
    <p class="jobs-demo-note"><i class="bi bi-info-circle"></i> Sample job listings for UI preview. Connect your jobs API/database to display live openings.</p>
</div>
@endsection
