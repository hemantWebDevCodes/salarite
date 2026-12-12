@extends('layouts.app')
@section('title', 'Job Listings | Salarite')

@push('styles')
    @vite('resources/css/pages/jobs-listing.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/jobs-listing.js')
@endpush

@section('content')
@php
$jobs = [
['id'=>1,'title'=>'Frontend Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹4L – 7L / year','posted'=>'2 days ago','level'=>'1–3 years','skills'=>['React.js','JavaScript','CSS','Bootstrap'],'description'=>'Build responsive web interfaces and work closely with the product team.','icon'=>'bi-code-slash','tone'=>'violet'],
['id'=>2,'title'=>'Laravel Developer','type'=>'Full Time','work'=>'Remote','location'=>'Remote','salary'=>'₹5L – 8L / year','posted'=>'3 days ago','level'=>'2–4 years','skills'=>['Laravel','PHP','MySQL','REST API'],'description'=>'Develop and maintain scalable Laravel applications and APIs.','icon'=>'bi-layers','tone'=>'rose'],
['id'=>3,'title'=>'React Developer (Intern)','type'=>'Internship','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹12K – 18K / month','posted'=>'5 days ago','level'=>'Fresher','skills'=>['React.js','JavaScript','Redux'],'description'=>'Learn and contribute to real-world React features with the development team.','icon'=>'bi-braces','tone'=>'cyan'],
['id'=>4,'title'=>'PHP Developer','type'=>'Full Time','work'=>'On-site','location'=>'Jaipur, Rajasthan','salary'=>'₹3L – 5L / year','posted'=>'1 week ago','level'=>'1–2 years','skills'=>['PHP','Laravel','MySQL'],'description'=>'Work on backend modules, database operations and application improvements.','icon'=>'bi-filetype-php','tone'=>'blue'],
['id'=>5,'title'=>'UI/UX Designer','type'=>'Contract','work'=>'Remote','location'=>'Remote','salary'=>'₹25K – 40K / month','posted'=>'1 week ago','level'=>'2–3 years','skills'=>['Figma','Wireframing','Prototyping'],'description'=>'Create clear user journeys, wireframes and polished product interfaces.','icon'=>'bi-palette','tone'=>'orange'],
['id'=>6,'title'=>'Junior Web Developer','type'=>'Part Time','work'=>'Hybrid','location'=>'Jaipur, Rajasthan','salary'=>'₹15K – 22K / month','posted'=>'2 weeks ago','level'=>'Fresher','skills'=>['HTML','CSS','JavaScript'],'description'=>'Assist with website development, testing and ongoing content updates.','icon'=>'bi-window','tone'=>'green'],
];
@endphp
<div class="jobs-page" id="jobsPage">
    <div class="jobs-heading"><div><span class="jobs-eyebrow"><i class="bi bi-briefcase"></i> CAREER OPPORTUNITIES</span><h1>Job Listings</h1><p>Find opportunities that match your skills and career goals.</p></div><div class="jobs-heading-note"><i class="bi bi-lightning-charge-fill"></i><span>New opportunities added regularly</span></div></div>
    <section class="jobs-search-panel" aria-label="Search and filter jobs">
        <div class="jobs-search-box"><i class="bi bi-search"></i><input type="search" id="jobSearch" placeholder="Search job title or skills..." aria-label="Search jobs"><kbd>⌕</kbd></div>
        <div class="jobs-filter-row">
            <label class="jobs-filter"><span>Job Type</span><select id="typeFilter" aria-label="Filter by job type"><option value="all">All types</option><option>Full Time</option><option>Part Time</option><option>Internship</option><option>Contract</option></select></label>
            <label class="jobs-filter"><span>Work Mode</span><select id="workFilter" aria-label="Filter by work mode"><option value="all">All modes</option><option>On-site</option><option>Remote</option><option>Hybrid</option></select></label>
            <label class="jobs-filter"><span>Location</span><select id="locationFilter" aria-label="Filter by location"><option value="all">All locations</option><option value="Jaipur, Rajasthan">Jaipur</option><option value="Remote">Remote</option></select></label>
            <label class="jobs-filter jobs-sort"><span>Sort by</span><select id="sortFilter" aria-label="Sort jobs"><option value="recent">Newest first</option><option value="title">Job title</option></select></label>
            <button class="jobs-reset" id="resetFilters" type="button"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
        </div>
        <div class="jobs-quick-filters" role="group" aria-label="Quick job filters"><button class="quick-chip is-active" data-quick="all" type="button">All Jobs <span>{{ count($jobs) }}</span></button><button class="quick-chip" data-quick="Full Time" type="button">Full Time</button><button class="quick-chip" data-quick="Internship" type="button">Internship</button><button class="quick-chip" data-quick="Remote" type="button">Remote</button><div class="jobs-view-toggle" role="group" aria-label="Choose listing view"><button type="button" class="is-active" data-view="grid" aria-label="Grid view"><i class="bi bi-grid"></i></button><button type="button" data-view="list" aria-label="List view"><i class="bi bi-list-ul"></i></button></div></div>
    </section>
    <div class="jobs-results-head"><div><h2>Recommended jobs</h2><p><span id="resultCount">{{ count($jobs) }}</span> opportunities available</p></div><span class="jobs-live"><i></i> Updated recently</span></div>
    <div class="jobs-grid" id="jobsGrid">
    @foreach($jobs as $job)
        <article class="job-card" data-title="{{ strtolower($job['title']) }}" data-type="{{ $job['type'] }}" data-work="{{ $job['work'] }}" data-location="{{ $job['location'] }}" data-search="{{ strtolower($job['title'].' '.$job['description'].' '.implode(' ', $job['skills'])) }}" data-id="{{ $job['id'] }}">
            <div class="job-card-top"><div class="job-icon {{ $job['tone'] }}"><i class="bi {{ $job['icon'] }}"></i></div><div class="job-main-info"><div class="job-title-line"><h3>{{ $job['title'] }}</h3><span class="job-status"><i></i> Active</span></div><div class="job-meta"><span><i class="bi bi-geo-alt"></i>{{ $job['location'] }}</span><span><i class="bi bi-briefcase"></i>{{ $job['type'] }}</span><span><i class="bi bi-clock"></i>{{ $job['posted'] }}</span></div></div><div class="job-actions"><button class="job-icon-btn save-job" type="button" aria-label="Save {{ $job['title'] }}" title="Save job"><i class="bi bi-bookmark"></i></button><div class="share-wrap"><button class="job-icon-btn share-job" type="button" aria-label="Share {{ $job['title'] }}" title="Share job" aria-expanded="false"><i class="bi bi-share"></i></button><div class="share-menu" hidden><button type="button" class="copy-job"><i class="bi bi-link-45deg"></i> Copy job link</button><button type="button" class="share-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</button><button type="button" class="share-linkedin"><i class="bi bi-linkedin"></i> LinkedIn</button><button type="button" class="share-email"><i class="bi bi-envelope"></i> Email</button></div></div></div></div>
            <p class="job-description">{{ $job['description'] }}</p><div class="job-tags">@foreach($job['skills'] as $skill)<span>{{ $skill }}</span>@endforeach<small>{{ $job['level'] }}</small></div>
            <div class="job-card-bottom"><div class="job-salary"><i class="bi bi-wallet2"></i><span>{{ $job['salary'] }}</span></div><button type="button" class="btn btn-primary btn-apply" data-job="{{ $job['title'] }}">Apply Now <i class="bi bi-arrow-right"></i></button></div>
        </article>
    @endforeach
    </div>
    <div class="jobs-empty" id="jobsEmpty" hidden><div><i class="bi bi-search"></i></div><h3>No jobs found</h3><p>Try changing your search or filters to see more opportunities.</p><button class="btn btn-outline-primary" type="button" id="emptyReset">Clear filters</button></div>
    <div class="jobs-pagination"><span>Showing <strong id="showingCount">{{ count($jobs) }}</strong> of {{ count($jobs) }} jobs</span><div><button type="button" disabled aria-label="Previous page"><i class="bi bi-chevron-left"></i></button><button type="button" class="current">1</button><button type="button" disabled aria-label="Next page"><i class="bi bi-chevron-right"></i></button></div></div>
    <p class="jobs-demo-note"><i class="bi bi-info-circle"></i> Sample job listings for UI preview. Connect your jobs API/database to display live openings.</p>
</div>
@endsection
