@extends('layouts.app')
@section('title', $job['title'].' | Salarite')

{{-- Candidate job detail: design employer ke job-detail page wala (Edit Job / stats ke bina) --}}
@if($back === 'browse')
    @section('hide_sidebar', '1')
@endif

@push('styles')
    @vite('resources/css/pages/jobs-listing.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/jobs-listing.js')
@endpush

@section('content')
<div class="jobs-page" id="jobsPage">
    <div class="jd" data-id="{{ $job['id'] }}" data-share="{{ route('jobs.show', $job['id']) }}">
        <a class="jd-back" href="{{ $backUrl }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $backLabel }}</a>

        <section class="jd-hero" aria-label="Job summary">
            <div class="jd-hero-top">
                <span class="jc-logo jd-logo" aria-hidden="true"><i class="bi {{ $job['icon'] }}"></i></span>
                <div class="jd-hero-text">
                    <p class="jd-ago"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $job['posted'] }}</p>
                    <h1>{{ $job['title'] }}</h1>
                    <p class="jc-sub">
                        <span><i class="bi bi-building" aria-hidden="true"></i>{{ $job['company'] }}</span>
                        <span><i class="bi bi-geo-alt" aria-hidden="true"></i>Location: {{ $job['location'] }}</span>
                        <span><i class="bi bi-buildings" aria-hidden="true"></i>Industry: {{ $job['industry'] }}</span>
                    </p>
                </div>
            </div>
            <div class="jd-actions">
                <button type="button" class="btn btn-primary btn-apply" data-job="{{ $job['title'] }}" data-url="{{ route('jobs.apply', $job['id']) }}" @disabled($applied)>{{ $applied ? 'Applied' : 'Apply now' }}</button>
                <button class="job-icon-btn save-job {{ $saved ? 'is-saved' : '' }}" type="button" aria-label="Save {{ $job['title'] }}" aria-pressed="{{ $saved ? 'true' : 'false' }}" title="{{ $saved ? 'Remove saved job' : 'Save job' }}" data-url="{{ route('jobs.save', $job['id']) }}"><i class="bi bi-bookmark"></i></button>
                <div class="share-wrap"><button class="job-icon-btn share-job" type="button" aria-label="Share {{ $job['title'] }}" title="Share job" aria-expanded="false"><i class="bi bi-share"></i></button><div class="share-menu" hidden><button type="button" class="copy-job"><i class="bi bi-link-45deg"></i> Copy job link</button><button type="button" class="share-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</button><button type="button" class="share-linkedin"><i class="bi bi-linkedin"></i> LinkedIn</button><button type="button" class="share-email"><i class="bi bi-envelope"></i> Email</button></div></div>
            </div>
        </section>

        <div class="jd-cols">
            <div class="jd-main">
                <section class="jd-card">
                    <h2>Skills</h2>
                    <ul class="jd-chips">
                        @foreach($job['skills'] as $skill)<li>{{ $skill }}</li>@endforeach
                    </ul>
                </section>

                @foreach($job['description'] as $section)
                    <section class="jd-card">
                        <h2>{{ $section['title'] }}</h2>
                        @if(!empty($section['text']))<p>{{ $section['text'] }}</p>@endif
                        @if(!empty($section['items']))
                            <ul class="jd-list">
                                @foreach($section['items'] as $item)<li>{{ $item }}</li>@endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>

            <aside class="jd-side jd-card" aria-label="Job overview">
                <h2>Job overview</h2>
                <div class="jd-salary"><span>Salary</span><strong>{{ $job['salary'] }}</strong></div>
                <dl class="jd-ov">
                    <div><dt>Vacancies</dt><dd>{{ $job['vacancies'] }}</dd></div>
                    <div><dt>Job Type</dt><dd>{{ $job['type'] }}</dd></div>
                    <div><dt>Work mode</dt><dd>{{ $job['work'] }}</dd></div>
                    <div><dt>Experience</dt><dd>{{ $job['level'] }}</dd></div>
                </dl>
            </aside>
        </div>
    </div>
</div>
@endsection
