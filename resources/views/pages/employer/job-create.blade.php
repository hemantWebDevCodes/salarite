@extends('layouts.employer')
@section('title', 'Create a Job | Salarite')
@section('bodyClass', 'emp-dash emp-jobform-page')

@php
    $steps = [
        1 => ['Job Details', 'What is the job about?', 'bi-briefcase-fill'],
        2 => ['Desired Candidate', 'Who are you looking for?', 'bi-person-check-fill'],
        3 => ['Job Scheduling', 'Visibility and review', 'bi-calendar2-check-fill'],
    ];
    $oldFor = (array) old('job_for', []);
    $hasErrors = $errors->any();
@endphp

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board">
        <div class="jf-wrap">
            <a class="jf-back" href="{{ route('employer.dashboard') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Job Listings</a>

            <section class="emp-page-head">
                <div>
                    <h1>Create a Job</h1>
                    <p>Fill in the details in 3 quick steps and reach qualified candidates.</p>
                </div>
            </section>

            {{-- Stepper --}}
            <nav class="jf-stepper" aria-label="Job posting steps" id="jfStepper">
                <span class="jf-progress" aria-hidden="true"><i id="jfBar"></i></span>
                @foreach ($steps as $n => $s)
                    <button type="button" class="jf-step" data-step-btn="{{ $n }}">
                        <span class="jf-step-dot"><i class="bi {{ $s[2] }}" aria-hidden="true"></i><em class="jf-step-check"><i class="bi bi-check-lg" aria-hidden="true"></i></em></span>
                        <span class="jf-step-text"><small>Step {{ $n }}</small><strong>{{ $s[0] }}</strong></span>
                    </button>
                @endforeach
            </nav>

            @if ($hasErrors)
                <div class="jf-alert" role="alert"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Please correct the highlighted fields and try again.</div>
            @endif

            <form id="jobForm" method="POST" action="{{ route('employer.jobs.store') }}" novalidate data-has-errors="{{ $hasErrors ? 1 : 0 }}">
                @csrf

                {{-- ============ STEP 1: JOB DETAILS ============ --}}
                <section class="jf-card" data-step-panel="1" aria-labelledby="jf-h1">
                    <header class="jf-card-head">
                        <span class="jf-card-ic"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></span>
                        <div><h2 id="jf-h1" tabindex="-1">Job Details</h2><p>Basic information candidates will see first.</p></div>
                    </header>

                    <div class="jf-body">
                        <h3 class="jf-sec">Basics</h3>
                        <div class="jf-grid">
                            <div class="jf-field is-full" data-field="job_for" data-kind="group" data-required data-msg="Choose at least one option">
                                <span class="jf-label" id="lbl-jobfor">Job for <b aria-hidden="true">*</b></span>
                                <div class="jf-chips" role="group" aria-labelledby="lbl-jobfor">
                                    @foreach ([['Experience', 'bi-briefcase'], ['Intern', 'bi-mortarboard'], ['Fresher', 'bi-stars']] as $c)
                                        <label class="jf-chip">
                                            <input type="checkbox" name="job_for[]" value="{{ $c[0] }}" @checked(in_array($c[0], $oldFor, true))>
                                            <span><i class="bi {{ $c[1] }}" aria-hidden="true"></i> {{ $c[0] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('job_for')<p class="jf-error">{{ $message }}</p>@enderror
                            </div>

                            @include('pages.employer._jf-combo', ['name' => 'title', 'label' => 'Job title', 'options' => $opt['titles'], 'multi' => false, 'allowNew' => true, 'required' => true, 'full' => true, 'placeholder' => 'e.g. Laravel Developer'])
                            @include('pages.employer._jf-select', ['name' => 'employment_type', 'label' => 'Employment type', 'options' => $opt['employment'], 'required' => true])
                            @include('pages.employer._jf-select', ['name' => 'workplace_type', 'label' => 'Workplace type', 'options' => $opt['workplace'], 'required' => true])
                            <div class="jf-field" data-field="phone">
                                <label class="jf-label" for="f-phone">Contact phone</label>
                                <input class="form-control" id="f-phone" name="phone" type="tel" inputmode="tel" maxlength="16" autocomplete="tel" value="{{ old('phone') }}" placeholder="Phone number">
                                @error('phone')<p class="jf-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="jf-field" data-field="vacancy" data-required>
                                <label class="jf-label" for="f-vacancy">No. of vacancies <b aria-hidden="true">*</b></label>
                                <input class="form-control" id="f-vacancy" name="vacancy" type="number" inputmode="numeric" min="1" max="9999" value="{{ old('vacancy') }}" placeholder="e.g. 3">
                                @error('vacancy')<p class="jf-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h3 class="jf-sec">Description</h3>
                        <div class="jf-grid">
                            <div class="jf-field is-full" data-field="description" data-kind="editor" data-required data-msg="Add a description (at least 20 characters)">
                                <span class="jf-label" id="lbl-desc">Job description <b aria-hidden="true">*</b></span>
                                <div class="jf-editor">
                                    <div class="jf-toolbar" role="toolbar" aria-label="Formatting">
                                        <button type="button" data-cmd="undo" aria-label="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                                        <button type="button" data-cmd="redo" aria-label="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                                        <span class="jf-tb-sep"></span>
                                        <select data-block aria-label="Text style"><option value="p">Paragraph</option><option value="h3">Heading</option></select>
                                        <span class="jf-tb-sep"></span>
                                        <button type="button" data-cmd="bold" aria-label="Bold"><i class="bi bi-type-bold"></i></button>
                                        <button type="button" data-cmd="italic" aria-label="Italic"><i class="bi bi-type-italic"></i></button>
                                        <span class="jf-tb-sep"></span>
                                        <button type="button" data-cmd="insertUnorderedList" aria-label="Bulleted list"><i class="bi bi-list-ul"></i></button>
                                        <button type="button" data-cmd="insertOrderedList" aria-label="Numbered list"><i class="bi bi-list-ol"></i></button>
                                        <button type="button" data-cmd="outdent" aria-label="Decrease indent"><i class="bi bi-text-indent-right"></i></button>
                                        <button type="button" data-cmd="indent" aria-label="Increase indent"><i class="bi bi-text-indent-left"></i></button>
                                        <span class="jf-tb-sep"></span>
                                        <button type="button" data-link aria-label="Insert link"><i class="bi bi-link-45deg"></i></button>
                                    </div>
                                    <div class="jf-editor-area" id="jfEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="lbl-desc" data-placeholder="Describe the role, responsibilities and what makes it a great opportunity..."></div>
                                    <textarea name="description" id="jfDescription" hidden>{{ old('description') }}</textarea>
                                </div>
                                @error('description')<p class="jf-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h3 class="jf-sec">Requirements</h3>
                        <div class="jf-grid">
                            @include('pages.employer._jf-combo', ['name' => 'skills', 'label' => 'Key skills', 'options' => $opt['skills'], 'allowNew' => true, 'required' => true, 'full' => true, 'placeholder' => 'Type a skill and press Enter'])
                            @include('pages.employer._jf-select', ['name' => 'min_exp_years', 'label' => 'Min experience (years)', 'options' => $opt['years']])
                            @include('pages.employer._jf-select', ['name' => 'max_exp_years', 'label' => 'Max experience (years)', 'options' => $opt['years']])
                            @include('pages.employer._jf-select', ['name' => 'min_exp_months', 'label' => 'Min experience (months)', 'options' => $opt['months']])
                            @include('pages.employer._jf-select', ['name' => 'max_exp_months', 'label' => 'Max experience (months)', 'options' => $opt['months']])
                            @include('pages.employer._jf-select', ['name' => 'min_salary', 'label' => 'Min annual fixed salary (INR)', 'options' => $opt['salary']])
                            @include('pages.employer._jf-select', ['name' => 'max_salary', 'label' => 'Max annual fixed salary (INR)', 'options' => $opt['salary']])
                        </div>

                        <h3 class="jf-sec">Role &amp; company</h3>
                        <div class="jf-grid">
                            @include('pages.employer._jf-combo', ['name' => 'location', 'label' => 'Location', 'options' => $opt['locations'], 'required' => true, 'placeholder' => 'Search city'])
                            @include('pages.employer._jf-combo', ['name' => 'industry', 'label' => 'Employer industry', 'options' => $opt['industries'], 'multi' => false])
                            @include('pages.employer._jf-combo', ['name' => 'job_role', 'label' => 'Job role', 'options' => $opt['roles'], 'multi' => false])
                            @include('pages.employer._jf-combo', ['name' => 'functional_area', 'label' => 'Functional area', 'options' => $opt['areas'], 'multi' => false])
                            @include('pages.employer._jf-combo', ['name' => 'qualification', 'label' => 'Qualification', 'options' => $opt['qualifications'], 'full' => true, 'placeholder' => 'Select qualifications'])

                            <label class="jf-switch-row is-full">
                                <span class="jf-switch-ic"><i class="bi bi-gender-female" aria-hidden="true"></i></span>
                                <span class="jf-switch-copy"><strong>Prefer hiring female candidates</strong><small>Female candidates will be highlighted for this job.</small></span>
                                <span class="jf-switch"><input type="checkbox" name="prefer_female" value="1" @checked(old('prefer_female'))><i></i></span>
                            </label>
                        </div>
                    </div>
                </section>

                {{-- ============ STEP 2: DESIRED CANDIDATE ============ --}}
                <section class="jf-card" data-step-panel="2" aria-labelledby="jf-h2" hidden>
                    <header class="jf-card-head">
                        <span class="jf-card-ic"><i class="bi bi-person-check-fill" aria-hidden="true"></i></span>
                        <div><h2 id="jf-h2" tabindex="-1">Desired Candidate Details</h2><p>Tell us who fits best so we can show you relevant applicants.</p></div>
                    </header>

                    <div class="jf-body">
                        <h3 class="jf-sec">Profile</h3>
                        <div class="jf-grid">
                            @include('pages.employer._jf-combo', ['name' => 'pref_industry', 'label' => 'Preferred industry', 'options' => $opt['industries'], 'multi' => false])
                            @include('pages.employer._jf-combo', ['name' => 'pref_job_role', 'label' => 'Job role', 'options' => $opt['roles'], 'multi' => false])
                            @include('pages.employer._jf-combo', ['name' => 'pref_area', 'label' => 'Preferred functional area', 'options' => $opt['areas'], 'multi' => false])
                            @include('pages.employer._jf-select', ['name' => 'notice_period', 'label' => 'Notice period', 'options' => $opt['notice']])
                        </div>

                        <h3 class="jf-sec">Experience &amp; salary</h3>
                        <div class="jf-grid">
                            @include('pages.employer._jf-select', ['name' => 'pref_min_exp_years', 'label' => 'Min experience (years)', 'options' => $opt['years']])
                            @include('pages.employer._jf-select', ['name' => 'pref_min_exp_months', 'label' => 'Min experience (months)', 'options' => $opt['months']])
                            @include('pages.employer._jf-select', ['name' => 'pref_max_exp_years', 'label' => 'Max experience (years)', 'options' => $opt['years']])
                            @include('pages.employer._jf-select', ['name' => 'pref_max_exp_months', 'label' => 'Max experience (months)', 'options' => $opt['months']])
                            @include('pages.employer._jf-select', ['name' => 'pref_min_salary', 'label' => 'Min annual fixed salary (INR)', 'options' => $opt['salary']])
                            @include('pages.employer._jf-select', ['name' => 'pref_max_salary', 'label' => 'Max annual fixed salary (INR)', 'options' => $opt['salary']])
                        </div>

                        <h3 class="jf-sec">Education &amp; location</h3>
                        <div class="jf-grid">
                            <div class="jf-field is-full" data-field="desired_qualification">
                                <label class="jf-label" for="f-desired_qualification">Desired qualification</label>
                                <input class="form-control" id="f-desired_qualification" name="desired_qualification" type="text" maxlength="120" value="{{ old('desired_qualification') }}" placeholder="e.g. B.Tech / BCA in Computer Science">
                            </div>
                            @include('pages.employer._jf-combo', ['name' => 'candidate_locations', 'label' => 'Candidate location', 'options' => $opt['locations'], 'full' => true, 'bulk' => true, 'placeholder' => 'Search city'])
                        </div>
                    </div>
                </section>

                {{-- ============ STEP 3: JOB SCHEDULING ============ --}}
                <section class="jf-card" data-step-panel="3" aria-labelledby="jf-h3" hidden>
                    <header class="jf-card-head">
                        <span class="jf-card-ic"><i class="bi bi-calendar2-check-fill" aria-hidden="true"></i></span>
                        <div><h2 id="jf-h3" tabindex="-1">Job Scheduling</h2><p>Choose what candidates can see, then review your job before posting.</p></div>
                    </header>

                    <div class="jf-body">
                        <div class="jf-two">
                            <div class="jf-subcard">
                                <h3 class="jf-sec is-first">Visibility</h3>
                                <label class="jf-switch-row">
                                    <span class="jf-switch-ic"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                                    <span class="jf-switch-copy"><strong>Show contact information</strong><small>Show your contact details to candidates.</small></span>
                                    <span class="jf-switch"><input type="checkbox" name="show_contact" value="1" @checked(old('show_contact'))><i></i></span>
                                </label>
                                <label class="jf-switch-row">
                                    <span class="jf-switch-ic"><i class="bi bi-currency-rupee" aria-hidden="true"></i></span>
                                    <span class="jf-switch-copy"><strong>Show salary details</strong><small>Display the salary range on the job post.</small></span>
                                    <span class="jf-switch"><input type="checkbox" name="show_salary" value="1" @checked(old('show_salary'))><i></i></span>
                                </label>
                            </div>

                            <div class="jf-subcard">
                                <h3 class="jf-sec is-first">Job summary</h3>
                                <dl class="jf-summary" id="jfSummary" aria-live="polite"></dl>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Action bar --}}
                <div class="jf-actions" id="jfActions">
                    <button type="button" class="btn btn-outline-primary" data-prev data-only="2,3"><i class="bi bi-arrow-left" aria-hidden="true"></i> Previous</button>
                    <button type="submit" name="action" value="draft" class="btn jf-btn-ghost" formnovalidate>Save as draft</button>
                    <span class="jf-spacer"></span>
                    <button type="button" class="btn btn-outline-primary" data-preview data-only="3"><i class="bi bi-eye" aria-hidden="true"></i> Job Preview</button>
                    <button type="button" class="btn btn-primary" data-next data-only="1,2">Next step <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <button type="submit" name="action" value="post" class="btn btn-primary" data-only="3"><i class="bi bi-send-fill" aria-hidden="true"></i> Post Job</button>
                </div>
            </form>
        </div>
    </div>
</div>

<dialog class="jf-dialog" id="jfPreview" aria-labelledby="jfPreviewTitle">
    <div class="jf-dialog-head"><h2 id="jfPreviewTitle">Job Preview</h2><button type="button" class="jf-dialog-x" data-close-preview aria-label="Close preview"><i class="bi bi-x-lg"></i></button></div>
    <div class="jf-dialog-body" id="jfPreviewBody"></div>
</dialog>
@endsection
