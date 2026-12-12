@extends('layouts.employer')
@section('title', 'Applications | '.$job['title'].' | Salarite')
@section('bodyClass', 'emp-dash emp-app-page')

@php
    $scopeLabels = ['all' => 'All Applicants', 'relevant' => 'Relevant', 'shortlisted' => 'Shortlisted', 'hold' => 'On Hold', 'rejected' => 'Rejected'];
    $statusLabels = ['applied' => 'Applied', 'shortlisted' => 'Shortlisted', 'hold' => 'On Hold', 'rejected' => 'Rejected'];
    $selectedId = $selected['id'] ?? null;
@endphp

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <main class="main-content emp-board emp-app-board">
        <a class="emp-app-back" href="{{ route('employer.dashboard') }}"><i class="bi bi-arrow-left"></i> Back to Job Listings</a>

        <section class="emp-app-job-card" aria-label="Job and application summary">
          <section class="emp-app-job-head">
            <div class="emp-app-job-icon"><i class="bi bi-briefcase-fill"></i></div>
            <div class="emp-app-job-copy">
                <span class="emp-app-eyebrow">APPLICATIONS FOR</span>
                <h1>{{ $job['title'] }}</h1>
                <p><span><i class="bi bi-geo-alt"></i>{{ $job['location'] }}</span><span><i class="bi bi-briefcase"></i>{{ $job['job_type'] }}</span><span><i class="bi bi-calendar3"></i>Posted {{ \Illuminate\Support\Carbon::parse($job['posted_at'])->format('d M Y') }}</span></p>
            </div>
        </section>

        {{-- Top cards: Applications | Relevant | Valid till | Shortlisted (click to filter the list) --}}
          <section class="emp-app-strip" aria-label="Application summary">
              @include('components.employer.job-summary-stats', ['job' => $job, 'current' => in_array($scope, ['all','relevant','shortlisted'], true) ? $scope : null])
          </section>
        </section>

        @if (session('application_status_message'))
            <div class="alert alert-success emp-app-alert" role="status"><i class="bi bi-check-circle"></i> {{ session('application_status_message') }}</div>
        @endif

        <section class="emp-app-workspace" id="candidateWorkspace">
            <div class="emp-app-list-column">
                <div class="emp-app-title-row">
                    <div><h2>Applicants</h2><p>Review people who applied for this job</p></div>
                    <span class="emp-app-sample-label"><i class="bi bi-info-circle"></i> {{ $isSample ? 'Demo records' : 'Applications' }}</span>
                </div>

                <nav class="emp-app-tabs" aria-label="Applicant filters">
                    @foreach ($scopeLabels as $key => $label)
                        <a href="{{ route('employer.jobs.applications', ['id' => $job['id'], 'scope' => $key, 'q' => $search ?: null, 'status' => 'all']) }}" class="{{ $scope === $key ? 'active' : '' }}">
                            {{ $label }} <span>{{ $counts[$key] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>

                <form class="emp-app-filters" method="GET" action="{{ route('employer.jobs.applications', $job['id']) }}">
                    <input type="hidden" name="scope" value="{{ $scope }}">
                    <label class="emp-app-search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $search }}" placeholder="Search by candidate name or skill..." aria-label="Search applicants"></label>
                    <select name="status" aria-label="Filter by application status" onchange="this.form.submit()">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All statuses</option>
                        <option value="applied" {{ $statusFilter === 'applied' ? 'selected' : '' }}>Applied</option>
                        <option value="shortlisted" {{ $statusFilter === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="hold" {{ $statusFilter === 'hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <button class="emp-app-filter-btn" type="submit"><i class="bi bi-search"></i><span>Search</span></button>
                </form>

                <div class="emp-app-candidate-list" id="candidateList">
                    @forelse ($candidates as $candidate)
                        <article class="emp-candidate-card {{ $selectedId === $candidate['id'] ? 'is-selected' : '' }}" data-candidate-card="{{ $candidate['id'] }}">
                            <div class="emp-candidate-avatar">{{ mb_strtoupper(mb_substr($candidate['name'], 0, 1)) }}</div>
                            <div class="emp-candidate-main">
                                <div class="emp-candidate-name-row"><h3>{{ $candidate['name'] }}</h3>
                                    @if ($candidate['relevant'])<span class="emp-candidate-relevant"><i class="bi bi-check-circle-fill"></i> Relevant</span>@endif
                                    <span class="emp-candidate-status status-{{ $candidate['status'] }}">{{ $statusLabels[$candidate['status']] ?? 'Applied' }}</span>
                                    <span class="emp-candidate-match" title="Profile match"><i class="bi bi-bullseye"></i>{{ $candidate['match_score'] }}% match</span>
                                </div>
                                <p class="emp-candidate-role">{{ $candidate['role'] }} <span>•</span> {{ $candidate['experience'] }}</p>
                                <div class="emp-candidate-meta"><span><i class="bi bi-geo-alt"></i>{{ $candidate['location'] }}</span><span><i class="bi bi-mortarboard"></i>{{ $candidate['education'] }}</span><span><i class="bi bi-calendar-check"></i>{{ $candidate['applied'] }}</span></div>
                                <div class="emp-candidate-skills">
                                    @foreach (array_slice($candidate['skills'], 0, 3) as $skill)<span>{{ $skill }}</span>@endforeach
                                    @if (count($candidate['skills']) > 3)<small>+{{ count($candidate['skills']) - 3 }}</small>@endif
                                </div>
                            </div>
                            <div class="emp-candidate-card-actions">
                                <button type="button" class="emp-candidate-save" aria-label="Save {{ $candidate['name'] }}" title="Save candidate"><i class="bi bi-bookmark"></i></button>
                                <button type="button" class="emp-candidate-share" aria-label="Share {{ $candidate['name'] }}" title="Share candidate"><i class="bi bi-share"></i></button>
                                <button type="button" class="emp-candidate-view" data-open-candidate="{{ $candidate['id'] }}">View Details <i class="bi bi-arrow-right"></i></button>
                            </div>
                        </article>
                    @empty
                        <div class="emp-app-empty"><span><i class="bi bi-people"></i></span><h3>No applicants found</h3><p>Try another tab or clear your search and filters.</p><a href="{{ route('employer.jobs.applications', $job['id']) }}">Clear filters</a></div>
                    @endforelse
                </div>
                <div class="emp-app-list-footer"><span>Showing <strong>{{ count($candidates) }}</strong> demo applicant records</span><span>For this job only</span></div>
            </div>

            <aside class="emp-app-detail-panel {{ $selected ? 'has-selection' : 'is-empty' }}" id="candidateDetailPanel" aria-label="Candidate details" aria-live="polite">
                <div class="emp-app-detail-header"><div><span>PROFILE PREVIEW</span><h2>Candidate Details</h2></div><button type="button" class="emp-app-close" id="closeCandidateDetails" aria-label="Close candidate details"><i class="bi bi-x-lg"></i></button></div>
                @if ($selected)
                    @foreach ($candidates as $candidate)
                        <section class="emp-app-detail-content" data-candidate-detail="{{ $candidate['id'] }}" {{ $selectedId === $candidate['id'] ? '' : 'hidden' }}>
                            <div class="emp-app-profile-top">
                                <div class="emp-candidate-avatar large">{{ mb_strtoupper(mb_substr($candidate['name'], 0, 1)) }}</div>
                                <div class="emp-app-profile-name"><h3>{{ $candidate['name'] }}</h3><p>{{ $candidate['role'] }}</p><span class="emp-candidate-status status-{{ $candidate['status'] }}">{{ $statusLabels[$candidate['status']] ?? 'Applied' }}</span></div>
                            </div>
                            <div class="emp-app-action-row">
                                @foreach (['shortlisted' => ['Shortlist','bi-bookmark-check'], 'hold' => ['Hold','bi-pause-circle'], 'rejected' => ['Reject','bi-x-circle']] as $action => $meta)
                                    <form method="POST" action="{{ route('employer.applications.status', ['id' => $job['id'], 'candidateId' => $candidate['id']]) }}">
                                        @csrf<input type="hidden" name="status" value="{{ $action }}"><input type="hidden" name="scope" value="{{ $scope }}">
                                        <button type="submit" class="emp-app-action action-{{ $action }} {{ $candidate['status'] === $action ? 'is-current' : '' }}"><i class="bi {{ $meta[1] }}"></i>{{ $meta[0] }}</button>
                                    </form>
                                @endforeach
                            </div>
                            <div class="emp-app-detail-tabs"><a href="#about-{{ $candidate['id'] }}" class="active">Overview</a><a href="#experience-{{ $candidate['id'] }}">Experience</a><a href="#education-{{ $candidate['id'] }}">Education</a></div>
                            <div class="emp-app-detail-scroll">
                                <section class="emp-app-detail-section" id="about-{{ $candidate['id'] }}"><h4>About Candidate</h4><p>{{ $candidate['about'] }}</p></section>
                                <section class="emp-app-detail-section"><h4>Basic Information</h4><dl class="emp-app-info-list"><div><dt><i class="bi bi-briefcase"></i> Experience</dt><dd>{{ $candidate['experience'] }}</dd></div><div><dt><i class="bi bi-mortarboard"></i> Education</dt><dd>{{ $candidate['education'] }}</dd></div><div><dt><i class="bi bi-geo-alt"></i> Location</dt><dd>{{ $candidate['location'] }}</dd></div><div><dt><i class="bi bi-currency-rupee"></i> Expected Salary</dt><dd>{{ $candidate['salary'] }}</dd></div><div><dt><i class="bi bi-calendar-check"></i> Applied</dt><dd>{{ $candidate['applied'] }}</dd></div></dl></section>
                                <section class="emp-app-detail-section" id="experience-{{ $candidate['id'] }}"><h4>Previous Employment</h4><div class="emp-app-timeline"><span class="emp-app-timeline-dot"></span><div><strong>{{ $candidate['designation'] }}</strong><p>{{ $candidate['company'] }}</p><small>{{ $candidate['from'] }} – {{ $candidate['to'] }}</small></div></div></section>
                                <section class="emp-app-detail-section" id="education-{{ $candidate['id'] }}"><h4>Education</h4><div class="emp-app-timeline"><span class="emp-app-timeline-dot"></span><div><strong>{{ $candidate['degree'] }}</strong><p>{{ $candidate['college'] }}</p><small>{{ $candidate['education_from'] }} – {{ $candidate['education_to'] }}</small></div></div></section>
                                <section class="emp-app-detail-section"><h4>Skills</h4><div class="emp-app-detail-skills">@foreach ($candidate['skills'] as $skill)<span>{{ $skill }}</span>@endforeach</div></section>
                                <section class="emp-app-detail-section"><h4>Contact Information</h4><div class="emp-app-contact"><span><i class="bi bi-envelope"></i>{{ $candidate['email'] }}</span><span><i class="bi bi-telephone"></i>{{ $candidate['phone'] }}</span></div></section>
                                <section class="emp-app-detail-section"><h4>Resume</h4><div class="emp-app-resume"><i class="bi bi-file-earmark-pdf"></i><span>Resume file not connected in demo data</span></div></section>
                            </div>
                            <div class="emp-app-contact-footer"><a href="mailto:{{ $candidate['email'] }}"><i class="bi bi-envelope"></i> Contact Candidate</a></div>
                        </section>
                    @endforeach
                @else
                    <div class="emp-app-no-selection"><i class="bi bi-person-lines-fill"></i><h3>Select an applicant</h3><p>Choose a candidate from the list to view their complete profile.</p></div>
                @endif
            </aside>
        </section>
        <p class="emp-app-demo-note"><i class="bi bi-info-circle"></i> This ZIP currently contains sample job data. Applicant profiles and status updates are demo data stored in the session; connect your applications database and resume storage for production.</p>
    </main>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/employer/applications.js'])
@endpush
