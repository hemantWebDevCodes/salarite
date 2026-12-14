@extends('layouts.app')
@section('title', 'Job Listings | Salarite')
@section('hide_sidebar', '1')

@push('styles')
    @vite('resources/css/pages/jobs-listing.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/jobs-listing.js')
@endpush

@section('content')
@php
$jobs = [
['id'=>1,'exp_min'=>1,'exp_max'=>3,'sal_min'=>400000,'sal_max'=>700000,'days'=>2,'vacancies'=>5,'title'=>'Frontend Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹4L – 7L / year','posted'=>'2 days ago','level'=>'1–3 years','skills'=>['React.js','JavaScript','CSS','Bootstrap'],'description'=>'Build responsive web interfaces and work closely with the product team.','icon'=>'bi-code-slash','tone'=>'violet'],
['id'=>2,'exp_min'=>2,'exp_max'=>4,'sal_min'=>500000,'sal_max'=>800000,'days'=>3,'vacancies'=>3,'title'=>'Laravel Developer','type'=>'Full Time','work'=>'Remote','location'=>'Remote','salary'=>'₹5L – 8L / year','posted'=>'3 days ago','level'=>'2–4 years','skills'=>['Laravel','PHP','MySQL','REST API'],'description'=>'Develop and maintain scalable Laravel applications and APIs.','icon'=>'bi-layers','tone'=>'rose'],
['id'=>3,'exp_min'=>0,'exp_max'=>0,'sal_min'=>144000,'sal_max'=>216000,'days'=>5,'vacancies'=>10,'title'=>'React Developer (Intern)','type'=>'Internship','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹12K – 18K / month','posted'=>'5 days ago','level'=>'Fresher','skills'=>['React.js','JavaScript','Redux'],'description'=>'Learn and contribute to real-world React features with the development team.','icon'=>'bi-braces','tone'=>'cyan'],
['id'=>4,'exp_min'=>1,'exp_max'=>2,'sal_min'=>300000,'sal_max'=>500000,'days'=>7,'vacancies'=>2,'title'=>'PHP Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹3L – 5L / year','posted'=>'1 week ago','level'=>'1–2 years','skills'=>['PHP','Laravel','MySQL'],'description'=>'Work on backend modules, database operations and application improvements.','icon'=>'bi-filetype-php','tone'=>'blue'],
['id'=>5,'exp_min'=>2,'exp_max'=>3,'sal_min'=>300000,'sal_max'=>480000,'days'=>7,'vacancies'=>1,'title'=>'UI/UX Designer','type'=>'Contract','work'=>'Remote','location'=>'Remote','salary'=>'₹25K – 40K / month','posted'=>'1 week ago','level'=>'2–3 years','skills'=>['Figma','Wireframing','Prototyping'],'description'=>'Create clear user journeys, wireframes and polished product interfaces.','icon'=>'bi-palette','tone'=>'orange'],
['id'=>6,'exp_min'=>0,'exp_max'=>0,'sal_min'=>180000,'sal_max'=>264000,'days'=>14,'vacancies'=>4,'title'=>'Junior Web Developer','type'=>'Part Time','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹15K – 22K / month','posted'=>'2 weeks ago','level'=>'Fresher','skills'=>['HTML','CSS','JavaScript'],'description'=>'Assist with website development, testing and ongoing content updates.','icon'=>'bi-window','tone'=>'green'],
];
$sortOptions=['recent'=>'Newest first','salary_desc'=>'Salary: high to low','salary_asc'=>'Salary: low to high','vacancies'=>'Most vacancies'];
$experienceOptions=[['Fresher',0,0.99],['1–3 yrs',1,3],['3–5 yrs',3,5],['5–10 yrs',5,10],['10+ yrs',10,99]];
$salaryOptions=[100000=>'₹1L',200000=>'₹2L',300000=>'₹3L',500000=>'₹5L',800000=>'₹8L',1000000=>'₹10L',1500000=>'₹15L'];
$jobTypes=['Full Time','Part Time','Internship','Contract'];
$workModes=collect($jobs)->pluck('work')->unique()->values();
$locations=collect($jobs)->pluck('location')->unique()->values();
$allSkills=collect($jobs)->pluck('skills')->flatten()->countBy()->sortDesc()->keys();
@endphp
<div class="jobs-page" id="jobsPage">
    <div class="jobs-layout">
    <div class="jf-backdrop" id="jfBackdrop"></div>
    <aside class="jf-panel" id="filterPanel" aria-label="Filter and sort jobs">
        <div class="jf-head">
            <h2>Filter &amp; sort</h2>
            <button type="button" class="jf-clear" id="clearAll" hidden>Clear all (<span id="activeCount">0</span>)</button>
            <button type="button" class="jf-close" id="closeFilters" aria-label="Close filters"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="jf-body">
            <section class="jf-sort" aria-labelledby="jfSortTitle">
                <label id="jfSortTitle" class="jf-title" for="sortBy">Sort by</label>
                <div class="jf-field"><i class="bi bi-arrow-down-up"></i><select class="jf-input jf-select" id="sortBy">
                @foreach($sortOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
                </select></div>
            </section>
            <section class="jf-group"><label class="jf-title" for="jobSearch">Keyword</label><div class="jf-field"><i class="bi bi-search"></i><input type="search" class="jf-input" id="jobSearch" placeholder="Job title, skill or location" autocomplete="off"></div></section>
            <section class="jf-group"><label class="jf-title" for="locationFilter">Location</label>
                <div class="jf-field jf-combo"><i class="bi bi-geo-alt"></i>
                    <input type="search" class="jf-input" id="locationFilter" placeholder="Search city or area" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="locationList" data-options='@json($locations)'>
                    <button type="button" class="jf-field-x" id="locationClear" aria-label="Clear location" hidden><i class="bi bi-x-lg"></i></button>
                    <ul class="jf-dd-menu jf-suggest" id="locationList" role="listbox" hidden></ul>
                </div>
            </section>
            <section class="jf-group"><label class="jf-title" for="workFilter">Work mode</label>
                <div class="jf-field"><i class="bi bi-laptop"></i><select class="jf-input jf-select" id="workFilter">
                    <option value="all">Any work mode</option>
                    <option value="On-site">On-site (work from office)</option>
                    <option value="Remote">Remote (work from home)</option>
                    <option value="Hybrid">Hybrid (office + home)</option>
                </select></div>
            </section>
            <section class="jf-group"><label class="jf-title" for="postedFilter">Date posted</label>
                <div class="jf-field"><i class="bi bi-calendar3"></i><select class="jf-input jf-select" id="postedFilter">
                    <option value="">Any time</option>
                    <option value="3">Last 3 days</option>
                    <option value="7">Last 7 days</option>
                    <option value="14">Last 14 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="custom">Custom date range</option>
                </select></div>
                <div class="jf-dates" id="customDates" hidden>
                    <div class="jf-col"><span class="jf-sub">Posted from</span><div class="jf-field"><i class="bi bi-calendar-event"></i><input type="date" class="jf-input" id="dateFrom" aria-label="Posted from"></div></div>
                    <div class="jf-col"><span class="jf-sub">Posted until</span><div class="jf-field"><i class="bi bi-calendar-check"></i><input type="date" class="jf-input" id="dateTo" aria-label="Posted until"></div></div>
                </div>
            </section>
            <section class="jf-group"><label class="jf-title" for="openingsFilter">Openings</label>
                <div class="jf-field"><i class="bi bi-people"></i><select class="jf-input jf-select" id="openingsFilter"><option value="">Any number of openings</option><option value="2">2+ openings</option><option value="3">3+ openings</option><option value="5">5+ openings</option></select></div>
            </section>
            <section class="jf-group"><h3 class="jf-title">Experience</h3>
                <div class="jf-chips" data-group="exp" role="group" aria-label="Experience">
                @foreach($experienceOptions as [$label, $min, $max])
                    <button type="button" class="jf-chip" data-value="{{ $label }}" data-min="{{ $min }}" data-max="{{ $max }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
                </div>
            </section>
            <section class="jf-group"><h3 class="jf-title">Annual salary (INR)</h3>
                <div class="jf-two">
                    <div class="jf-field"><i class="bi bi-currency-rupee"></i><select class="jf-input jf-select" id="salaryMin" aria-label="Minimum annual salary"><option value="">Minimum salary</option>@foreach($salaryOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
                    <div class="jf-field"><i class="bi bi-currency-rupee"></i><select class="jf-input jf-select" id="salaryMax" aria-label="Maximum annual salary"><option value="">Maximum salary</option>@foreach($salaryOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
                </div>
            </section>
            <section class="jf-group"><label class="jf-title" for="skillSearch">Skills</label>
                <div class="jf-field"><i class="bi bi-search"></i><input type="search" class="jf-input" id="skillSearch" placeholder="Search skills" autocomplete="off"></div>
                <div class="jf-chips" data-group="skills" role="group" aria-label="Skills">
                @foreach($allSkills as $skill)
                    <button type="button" class="jf-chip" data-value="{{ $skill }}" aria-pressed="false">{{ $skill }}</button>
                @endforeach
                </div>
                <p class="jf-note" id="skillEmpty" hidden>No matching skills.</p>
            </section>
            <section class="jf-group"><h3 class="jf-title">Job type</h3>
                <div class="jf-chips" data-group="type" role="group" aria-label="Job type">
                @foreach($jobTypes as $type)
                    <button type="button" class="jf-chip" data-value="{{ $type }}" aria-pressed="false">{{ $type }}</button>
                @endforeach
                </div>
            </section>
        </div>
        <div class="jf-foot">
            <button type="button" class="btn btn-outline-primary" id="resetFilters">Reset</button>
            <button type="button" class="btn btn-primary" id="applyFilters">Show jobs</button>
        </div>
    </aside>
    <div class="jobs-results">
    <div class="jobs-heading"><div><span class="jobs-eyebrow"><i class="bi bi-briefcase"></i> CAREER OPPORTUNITIES</span><h1>Job Listings</h1><p>Find opportunities that match your skills and career goals.</p></div><div class="jobs-heading-note"><i class="bi bi-lightning-charge-fill"></i><span>New opportunities added regularly</span></div></div>
    <div class="jobs-results-head"><div><h2>Recommended jobs</h2><p><span id="resultCount">{{ count($jobs) }}</span> opportunities available</p></div><div class="jobs-head-tools"><button type="button" class="jobs-filter-toggle" id="openFilters" aria-controls="filterPanel" aria-expanded="false"><i class="bi bi-sliders"></i> Filters <span class="jf-badge" id="toolbarCount" hidden>0</span></button><div class="jobs-view-toggle" role="group" aria-label="Choose listing view"><button type="button" class="is-active" data-view="grid" aria-label="Grid view"><i class="bi bi-grid"></i></button><button type="button" data-view="list" aria-label="List view"><i class="bi bi-list-ul"></i></button></div></div></div>
    <div class="jobs-grid" id="jobsGrid">
    @foreach($jobs as $job)
        <article class="job-card" data-title="{{ strtolower($job['title']) }}" data-type="{{ $job['type'] }}" data-work="{{ $job['work'] }}" data-location="{{ $job['location'] }}" data-search="{{ strtolower($job['title'].' '.$job['description'].' '.implode(' ', $job['skills']).' '.$job['location'].' '.$job['type'].' '.$job['work'].' '.$job['level']) }}" data-id="{{ $job['id'] }}" data-skills="{{ strtolower(implode('|', $job['skills'])) }}" data-exp-min="{{ $job['exp_min'] }}" data-exp-max="{{ $job['exp_max'] }}" data-sal-min="{{ $job['sal_min'] }}" data-sal-max="{{ $job['sal_max'] }}" data-days="{{ $job['days'] }}" data-vac="{{ $job['vacancies'] }}">
            <div class="job-card-top"><div class="job-icon {{ $job['tone'] }}"><i class="bi {{ $job['icon'] }}"></i></div><div class="job-main-info"><div class="job-title-line"><h3>{{ $job['title'] }}</h3><span class="job-status"><i></i> Active</span></div><div class="job-meta"><span><i class="bi bi-geo-alt"></i>{{ $job['location'] }}</span><span><i class="bi bi-briefcase"></i>{{ $job['type'] }}</span><span><i class="bi bi-clock"></i>{{ $job['posted'] }}</span></div></div><div class="job-actions"><button class="job-icon-btn save-job" type="button" aria-label="Save {{ $job['title'] }}" title="Save job"><i class="bi bi-bookmark"></i></button><div class="share-wrap"><button class="job-icon-btn share-job" type="button" aria-label="Share {{ $job['title'] }}" title="Share job" aria-expanded="false"><i class="bi bi-share"></i></button><div class="share-menu" hidden><button type="button" class="copy-job"><i class="bi bi-link-45deg"></i> Copy job link</button><button type="button" class="share-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</button><button type="button" class="share-linkedin"><i class="bi bi-linkedin"></i> LinkedIn</button><button type="button" class="share-email"><i class="bi bi-envelope"></i> Email</button></div></div></div></div>
            <p class="job-description">{{ $job['description'] }}</p><div class="job-tags">@foreach($job['skills'] as $skill)<span>{{ $skill }}</span>@endforeach<small>{{ $job['level'] }}</small></div>
            <div class="job-card-bottom"><div class="job-salary"><i class="bi bi-wallet2"></i><span>{{ $job['salary'] }}</span></div><button type="button" class="btn btn-primary btn-apply" data-job="{{ $job['title'] }}">Apply Now <i class="bi bi-arrow-right"></i></button></div>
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
