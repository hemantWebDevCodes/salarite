@extends('layouts.employer')
@section('title', 'Post a Job | Salarite')
@section('bodyClass', 'emp-dash sp-page jf-page')

@php
    use App\Services\JobFormOptions as O;

    $err = fn (string $k) => $errors->first($k);
    $has = fn (string $k) => $errors->has($k) ? 'has-error' : '';
    $selected = fn ($name, $value) => (string) old($name) === (string) $value ? 'selected' : '';
    $checked = fn ($name, $value) => in_array($value, (array) old($name, []), true) ? 'checked' : '';
    $skills = (array) old('skills', []);
@endphp

@section('content')
<div class="jf-wrap">
    <a class="sp-back" href="{{ route('employer.dashboard') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Job Listings</a>

    <header class="jf-head">
        <div>
            <span class="sp-eyebrow"><i class="bi bi-briefcase-fill" aria-hidden="true"></i> New job</span>
            <h1>Job Posting</h1>
            <p>Fill in the details below. Fields marked <i class="jf-req">*</i> are required to post.</p>
        </div>
        <div class="jf-head-side">
            @if ($isSample)<span class="sp-sample">Sample data</span>@endif
            @if ($slots['remaining'] !== null)
                <a class="jf-slots" href="{{ route('employer.plans', ['tab' => 'job-posting']) }}" title="Get more jobs">
                    <i class="bi bi-ticket-perforated" aria-hidden="true"></i>
                    <span><b>{{ $slots['remaining'] }}</b> of {{ $slots['total'] }} job posts left</span>
                </a>
            @endif
        </div>
    </header>

    @if ($errors->any())
        <div class="sp-flash is-error" role="alert"><i class="bi bi-exclamation-circle-fill"></i><span>Please fix the highlighted fields and try again.</span></div>
    @endif

    <form id="jobForm" class="jf-form" method="POST" action="{{ route('employer.jobs.store') }}" novalidate>
        @csrf

        <div class="jf-grid">

            {{-- 1. Job basics --}}
            <section class="jf-card" data-card="basics" data-weight="30" aria-labelledby="jfBasics">
                <header class="jf-card-head">
                    <span class="jf-card-ic"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
                    <div><h2 id="jfBasics">Job basics</h2><p>What are you hiring for?</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field is-full {{ $has('job_for') }}" data-req data-kind="checks" data-section="basics" data-msg="Choose at least one">
                        <span class="jf-label" id="jfForLabel">Job for <i class="jf-req">*</i></span>
                        <div class="jf-chips" role="group" aria-labelledby="jfForLabel">
                            @foreach (O::JOB_FOR as $key => $label)
                                <label class="jf-chip"><input type="checkbox" name="job_for[]" value="{{ $key }}" {{ $checked('job_for', $key) }}><span>{{ $label }}</span></label>
                            @endforeach
                        </div>
                        <p class="jf-err" data-err>{{ $err('job_for') }}</p>
                    </div>

                    <div class="jf-field is-full {{ $has('title') }}" data-req data-section="basics" data-msg="Enter a job title">
                        <label for="jfTitle">Job title <i class="jf-req">*</i></label>
                        <input id="jfTitle" name="title" type="text" list="jfTitles" maxlength="120" value="{{ old('title') }}" placeholder="e.g. Sales Executive" autocomplete="off">
                        <datalist id="jfTitles">@foreach (O::titleSuggestions() as $o)<option value="{{ $o }}">@endforeach</datalist>
                        <p class="jf-err" data-err>{{ $err('title') }}</p>
                    </div>

                    <div class="jf-field {{ $has('employment_type') }}" data-req data-section="basics" data-msg="Select employment type">
                        <label for="jfEmployment">Employment type <i class="jf-req">*</i></label>
                        <select id="jfEmployment" name="employment_type">
                            <option value="">Please select</option>
                            @foreach (O::employmentTypes() as $o)<option value="{{ $o }}" {{ $selected('employment_type', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('employment_type') }}</p>
                    </div>

                    <div class="jf-field {{ $has('workplace_type') }}" data-req data-section="basics" data-msg="Select workplace type">
                        <label for="jfWorkplace">Workplace type <i class="jf-req">*</i></label>
                        <select id="jfWorkplace" name="workplace_type">
                            <option value="">Please select</option>
                            @foreach (O::workplaceTypes() as $o)<option value="{{ $o }}" {{ $selected('workplace_type', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('workplace_type') }}</p>
                    </div>

                    <div class="jf-field {{ $has('vacancies') }}" data-req data-section="basics" data-msg="Enter number of vacancies">
                        <label for="jfVacancies">No. of vacancies <i class="jf-req">*</i></label>
                        <input id="jfVacancies" name="vacancies" type="number" min="1" max="999" inputmode="numeric" value="{{ old('vacancies') }}" placeholder="e.g. 2">
                        <p class="jf-err" data-err>{{ $err('vacancies') }}</p>
                    </div>

                    <div class="jf-field {{ $has('phone') }}" data-req data-section="basics" data-msg="Enter a contact number">
                        <label for="jfPhone">Contact number <i class="jf-req">*</i></label>
                        <div class="jf-affix"><span>+91</span><input id="jfPhone" name="phone" type="tel" inputmode="numeric" maxlength="10" value="{{ old('phone') }}" placeholder="10-digit mobile number" autocomplete="tel-national"></div>
                        <p class="jf-err" data-err>{{ $err('phone') }}</p>
                    </div>
                </div>
            </section>

            {{-- 2. Role and skills --}}
            <section class="jf-card" data-card="role" data-weight="20" aria-labelledby="jfRole">
                <header class="jf-card-head">
                    <span class="jf-card-ic is-blue"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                    <div><h2 id="jfRole">Role and skills</h2><p>Help the right candidates find this job.</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field {{ $has('role') }}" data-req data-section="role" data-msg="Select a job role">
                        <label for="jfJobRole">Job role <i class="jf-req">*</i></label>
                        <select id="jfJobRole" name="role">
                            <option value="">Please select</option>
                            @foreach (O::roles() as $o)<option value="{{ $o }}" {{ $selected('role', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('role') }}</p>
                    </div>
                    <div class="jf-field {{ $has('functional_area') }}" data-req data-section="role" data-msg="Select a functional area">
                        <label for="jfArea">Functional area <i class="jf-req">*</i></label>
                        <select id="jfArea" name="functional_area">
                            <option value="">Please select</option>
                            @foreach (O::functionalAreas() as $o)<option value="{{ $o }}" {{ $selected('functional_area', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('functional_area') }}</p>
                    </div>
                    <div class="jf-field {{ $has('industry') }}" data-req data-section="role" data-msg="Select your industry">
                        <label for="jfIndustry">Employer industry <i class="jf-req">*</i></label>
                        <select id="jfIndustry" name="industry">
                            <option value="">Please select</option>
                            @foreach (O::industries() as $o)<option value="{{ $o }}" {{ $selected('industry', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('industry') }}</p>
                    </div>
                    <div class="jf-field {{ $has('qualification') }}" data-req data-section="role" data-msg="Select a qualification">
                        <label for="jfQual">Qualification <i class="jf-req">*</i></label>
                        <select id="jfQual" name="qualification">
                            <option value="">Please select</option>
                            @foreach (O::qualifications() as $o)<option value="{{ $o }}" {{ $selected('qualification', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                        <p class="jf-err" data-err>{{ $err('qualification') }}</p>
                    </div>
                    <div class="jf-field is-full {{ $has('skills') }}" data-req data-kind="tags" data-section="role" data-msg="Add at least one skill">
                        <label for="jfSkillInput">Key skills <i class="jf-req">*</i></label>
                        <div class="jf-tags" data-tags data-name="skills[]" data-max="15">
                            <div class="jf-tags-box">
                                @foreach ($skills as $skill)
                                    <span class="jf-tag"><b>{{ $skill }}</b><button type="button" aria-label="Remove {{ $skill }}"><i class="bi bi-x" aria-hidden="true"></i></button><input type="hidden" name="skills[]" value="{{ $skill }}"></span>
                                @endforeach
                                <input id="jfSkillInput" type="text" list="jfSkills" maxlength="40" placeholder="Type a skill and press Enter" autocomplete="off">
                            </div>
                        </div>
                        <datalist id="jfSkills">@foreach (O::skillSuggestions() as $o)<option value="{{ $o }}">@endforeach</datalist>
                        <p class="jf-hint">Add up to 15 skills. Press Enter or comma after each one.</p>
                        <p class="jf-err" data-err>{{ $err('skills') }}</p>
                    </div>
                </div>
            </section>

            {{-- 3. Description (full width) --}}
            <section class="jf-card is-wide" data-card="desc" data-weight="20" aria-labelledby="jfDesc">
                <header class="jf-card-head">
                    <span class="jf-card-ic is-green"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                    <div><h2 id="jfDesc">Job description</h2><p>Describe the role, responsibilities and what makes it a good place to work.</p></div>
                </header>
                <div class="jf-upload" id="jfUpload" data-url="{{ route('employer.jobs.parse-document') }}" data-token="{{ csrf_token() }}">
                    <input type="file" id="jfDocFile" accept=".pdf,.docx,.txt,application/pdf,text/plain,application/vnd.openxmlformats-officedocument.wordprocessingml.document" hidden>
                    <label class="jf-drop" for="jfDocFile" tabindex="0">
                        <span class="jf-drop-ic"><i class="bi bi-cloud-arrow-up-fill" aria-hidden="true"></i></span>
                        <span class="jf-drop-text"><b>Upload a document</b><small>PDF, DOCX or TXT, up to 4 MB. Its text will appear in the description below.</small></span>
                        <span class="jf-drop-btn">Choose file</span>
                    </label>
                    <div class="jf-doc" id="jfDocInfo" hidden>
                        <i class="bi bi-file-earmark-text-fill" aria-hidden="true"></i>
                        <span id="jfDocName"></span>
                        <button type="button" id="jfDocClear" aria-label="Remove the uploaded document"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                    </div>
                    <p class="jf-err" id="jfDocErr" role="alert"></p>
                </div>

                <div class="jf-field {{ $has('description') }}" data-req data-kind="editor" data-section="desc" data-msg="Write at least 30 characters about the job">
                    <div class="jf-editor" id="jfEditor">
                        <div class="jf-toolbar" role="toolbar" aria-label="Formatting">
                            <button type="button" data-cmd="bold" title="Bold" aria-label="Bold"><i class="bi bi-type-bold"></i></button>
                            <button type="button" data-cmd="italic" title="Italic" aria-label="Italic"><i class="bi bi-type-italic"></i></button>
                            <button type="button" data-cmd="underline" title="Underline" aria-label="Underline"><i class="bi bi-type-underline"></i></button>
                            <span class="jf-sep"></span>
                            <button type="button" data-cmd="insertUnorderedList" title="Bullet list" aria-label="Bullet list"><i class="bi bi-list-ul"></i></button>
                            <button type="button" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list"><i class="bi bi-list-ol"></i></button>
                            <span class="jf-sep"></span>
                            <button type="button" data-cmd="createLink" title="Add link" aria-label="Add link"><i class="bi bi-link-45deg"></i></button>
                            <button type="button" data-cmd="removeFormat" title="Clear formatting" aria-label="Clear formatting"><i class="bi bi-eraser"></i></button>
                            <span class="jf-count" id="jfCount">0 characters</span>
                        </div>
                        <div class="jf-editable" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Job description"
                             data-placeholder="Example: We are looking for a Sales Executive to grow our customer base..."></div>
                    </div>
                    <textarea name="description" id="jfDescription" hidden>{{ old('description') }}</textarea>
                    <p class="jf-err" data-err>{{ $err('description') }}</p>
                </div>
            </section>

            {{-- 4. Experience and salary --}}
            <section class="jf-card" data-card="exp" data-weight="12" aria-labelledby="jfExp">
                <header class="jf-card-head">
                    <span class="jf-card-ic is-orange"><i class="bi bi-currency-rupee" aria-hidden="true"></i></span>
                    <div><h2 id="jfExp">Experience and salary</h2><p>Set the range you are comfortable with.</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field is-full jf-exp" data-exp data-section="exp">
                        <span class="jf-label">Experience required</span>
                        <div class="jf-range">
                            <div class="jf-pair">
                                <small>Minimum</small>
                                <div class="jf-duo">
                                    <select name="exp_min_years" aria-label="Minimum years">
                                        <option value="">Years</option>@foreach (O::years() as $o)<option value="{{ $o }}" {{ $selected('exp_min_years', $o) }}>{{ $o }} yr</option>@endforeach
                                    </select>
                                    <select name="exp_min_months" aria-label="Minimum months">
                                        <option value="">Months</option>@foreach (O::months() as $o)<option value="{{ $o }}" {{ $selected('exp_min_months', $o) }}>{{ $o }} mo</option>@endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="jf-pair">
                                <small>Maximum</small>
                                <div class="jf-duo">
                                    <select name="exp_max_years" aria-label="Maximum years">
                                        <option value="">Years</option>@foreach (O::years() as $o)<option value="{{ $o }}" {{ $selected('exp_max_years', $o) }}>{{ $o }} yr</option>@endforeach
                                    </select>
                                    <select name="exp_max_months" aria-label="Maximum months">
                                        <option value="">Months</option>@foreach (O::months() as $o)<option value="{{ $o }}" {{ $selected('exp_max_months', $o) }}>{{ $o }} mo</option>@endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <p class="jf-hint" data-exp-note hidden>Not needed for Intern or Fresher jobs.</p>
                        <p class="jf-err" data-err></p>
                    </div>

                    <div class="jf-field {{ $has('salary_min') }}" data-req data-section="exp" data-msg="Enter minimum salary">
                        <label for="jfSalMin">Min annual salary <i class="jf-req">*</i></label>
                        <div class="jf-affix"><span>₹</span><input id="jfSalMin" name="salary_min" type="number" min="0" step="1000" inputmode="numeric" value="{{ old('salary_min') }}" placeholder="e.g. 300000"></div>
                        <p class="jf-err" data-err>{{ $err('salary_min') }}</p>
                    </div>
                    <div class="jf-field {{ $has('salary_max') }}" data-req data-section="exp" data-msg="Enter maximum salary">
                        <label for="jfSalMax">Max annual salary <i class="jf-req">*</i></label>
                        <div class="jf-affix"><span>₹</span><input id="jfSalMax" name="salary_max" type="number" min="0" step="1000" inputmode="numeric" value="{{ old('salary_max') }}" placeholder="e.g. 500000"></div>
                        <p class="jf-err" data-err>{{ $err('salary_max') }}</p>
                    </div>
                    <p class="jf-hint is-full" data-salary-words></p>
                </div>
            </section>

            {{-- 5. Location --}}
            <section class="jf-card" data-card="loc" data-weight="10" aria-labelledby="jfLoc">
                <header class="jf-card-head">
                    <span class="jf-card-ic is-pink"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <div><h2 id="jfLoc">Location and hiring</h2><p>Where will the person work?</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field is-full {{ $has('location') }}" data-req data-section="loc" data-msg="Enter the job location">
                        <label for="jfLocation">Job location <i class="jf-req">*</i></label>
                        <div class="jf-loc" data-loc data-options="{{ json_encode(O::cities()) }}">
                            <i class="bi bi-geo-alt jf-loc-ic" aria-hidden="true"></i>
                            <input id="jfLocation" name="location" type="text" role="combobox" aria-expanded="false" aria-controls="jfLocList" aria-autocomplete="list"
                                   maxlength="120" value="{{ old('location') }}" placeholder="Select or type any location" autocomplete="off">
                            <button type="button" class="jf-loc-toggle" aria-label="Show locations" tabindex="-1"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                            <ul class="jf-loc-list" id="jfLocList" role="listbox" hidden></ul>
                        </div>
                        <p class="jf-hint">Pick a city from the list, or type any other location and press Enter.</p>
                        <p class="jf-err" data-err>{{ $err('location') }}</p>
                    </div>
                    <label class="jf-switch is-full">
                        <input type="checkbox" name="female_pref" value="1" {{ old('female_pref') ? 'checked' : '' }}>
                        <span class="jf-switch-ui" aria-hidden="true"></span>
                        <span class="jf-switch-text"><b>Prefer hiring female candidates</b><small>Female applicants will be highlighted to you.</small></span>
                    </label>
                    <label class="jf-switch is-full">
                        <input type="checkbox" name="show_salary" value="1" {{ old('show_salary', '1') ? 'checked' : '' }}>
                        <span class="jf-switch-ui" aria-hidden="true"></span>
                        <span class="jf-switch-text"><b>Show salary to candidates</b><small>Jobs that show salary usually get more applications.</small></span>
                    </label>
                    <label class="jf-switch is-full">
                        <input type="checkbox" name="show_contact" value="1" {{ old('show_contact') ? 'checked' : '' }}>
                        <span class="jf-switch-ui" aria-hidden="true"></span>
                        <span class="jf-switch-text"><b>Show contact information to candidates</b><small>Candidates can see your contact number on the job.</small></span>
                    </label>
                </div>
            </section>

            {{-- 6. Desired candidate: profile --}}
            <section class="jf-card" data-card="cand" data-weight="4" aria-labelledby="jfCand">
                <header class="jf-card-head">
                    <span class="jf-card-ic"><i class="bi bi-person-check" aria-hidden="true"></i></span>
                    <div><h2 id="jfCand">Desired candidate</h2><p>Optional. Helps us suggest better matches.</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field">
                        <label for="jfCandIndustry">Preferred industry</label>
                        <select id="jfCandIndustry" name="cand_industry">
                            <option value="">Any industry</option>
                            @foreach (O::industries() as $o)<option value="{{ $o }}" {{ $selected('cand_industry', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                    </div>
                    <div class="jf-field">
                        <label for="jfCandRole">Preferred job role</label>
                        <select id="jfCandRole" name="cand_role">
                            <option value="">Any role</option>
                            @foreach (O::roles() as $o)<option value="{{ $o }}" {{ $selected('cand_role', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                    </div>
                    <div class="jf-field">
                        <label for="jfCandArea">Preferred functional area</label>
                        <select id="jfCandArea" name="cand_functional_area">
                            <option value="">Any area</option>
                            @foreach (O::functionalAreas() as $o)<option value="{{ $o }}" {{ $selected('cand_functional_area', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                    </div>
                    <div class="jf-field">
                        <label for="jfCandQual">Desired qualification</label>
                        <select id="jfCandQual" name="cand_qualification">
                            <option value="">Any qualification</option>
                            @foreach (O::qualifications() as $o)<option value="{{ $o }}" {{ $selected('cand_qualification', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                    </div>
                    <div class="jf-field is-full">
                        <label for="jfNotice">Notice period</label>
                        <select id="jfNotice" name="notice_period">
                            <option value="">Any notice period</option>
                            @foreach (O::noticePeriods() as $o)<option value="{{ $o }}" {{ $selected('notice_period', $o) }}>{{ $o }}</option>@endforeach
                        </select>
                    </div>
                </div>
            </section>

            {{-- 7. Desired candidate: experience, salary, location --}}
            <section class="jf-card" data-card="cand2" data-weight="4" aria-labelledby="jfCand2">
                <header class="jf-card-head">
                    <span class="jf-card-ic is-blue"><i class="bi bi-sliders" aria-hidden="true"></i></span>
                    <div><h2 id="jfCand2">Candidate range and location</h2><p>Optional. Where should candidates be from?</p></div>
                </header>
                <div class="jf-fields">
                    <div class="jf-field is-full" data-section="cand">
                        <span class="jf-label">Candidate experience</span>
                        <div class="jf-range">
                            <div class="jf-pair"><small>Minimum</small>
                                <div class="jf-duo">
                                    <select name="cand_exp_min_years" aria-label="Minimum years"><option value="">Years</option>@foreach (O::years() as $o)<option value="{{ $o }}" {{ $selected('cand_exp_min_years', $o) }}>{{ $o }} yr</option>@endforeach</select>
                                    <select name="cand_exp_min_months" aria-label="Minimum months"><option value="">Months</option>@foreach (O::months() as $o)<option value="{{ $o }}" {{ $selected('cand_exp_min_months', $o) }}>{{ $o }} mo</option>@endforeach</select>
                                </div>
                            </div>
                            <div class="jf-pair"><small>Maximum</small>
                                <div class="jf-duo">
                                    <select name="cand_exp_max_years" aria-label="Maximum years"><option value="">Years</option>@foreach (O::years() as $o)<option value="{{ $o }}" {{ $selected('cand_exp_max_years', $o) }}>{{ $o }} yr</option>@endforeach</select>
                                    <select name="cand_exp_max_months" aria-label="Maximum months"><option value="">Months</option>@foreach (O::months() as $o)<option value="{{ $o }}" {{ $selected('cand_exp_max_months', $o) }}>{{ $o }} mo</option>@endforeach</select>
                                </div>
                            </div>
                        </div>
                        <p class="jf-err" data-err></p>
                    </div>
                    <div class="jf-field {{ $has('cand_salary_min') }}">
                        <label for="jfCSalMin">Min annual salary</label>
                        <div class="jf-affix"><span>₹</span><input id="jfCSalMin" name="cand_salary_min" type="number" min="0" step="1000" inputmode="numeric" value="{{ old('cand_salary_min') }}" placeholder="Optional"></div>
                    </div>
                    <div class="jf-field {{ $has('cand_salary_max') }}" data-section="cand">
                        <label for="jfCSalMax">Max annual salary</label>
                        <div class="jf-affix"><span>₹</span><input id="jfCSalMax" name="cand_salary_max" type="number" min="0" step="1000" inputmode="numeric" value="{{ old('cand_salary_max') }}" placeholder="Optional"></div>
                        <p class="jf-err" data-err>{{ $err('cand_salary_max') }}</p>
                    </div>
                    <div class="jf-field is-full">
                        <div class="jf-label-row">
                            <span class="jf-label" id="jfCLoc">Candidate location <em id="jfCLocCount"></em></span>
                            <span class="jf-mini-actions">
                                <button type="button" id="jfLocAll">Select all</button>
                                <button type="button" id="jfLocNone">Deselect all</button>
                            </span>
                        </div>
                        <div class="jf-chips is-small" id="jfCLocChips" role="group" aria-labelledby="jfCLoc">
                            @foreach (O::cities() as $o)
                                <label class="jf-chip"><input type="checkbox" name="cand_locations[]" value="{{ $o }}" {{ $checked('cand_locations', $o) }}><span>{{ $o }}</span></label>
                            @endforeach
                            {{-- locations typed by the employer that are not in the list above (kept after a failed submit) --}}
                            @foreach (array_diff((array) old('cand_locations', []), O::cities()) as $o)
                                <label class="jf-chip"><input type="checkbox" name="cand_locations[]" value="{{ $o }}" checked><span>{{ $o }}</span></label>
                            @endforeach
                        </div>
                        <div class="jf-addloc">
                            <i class="bi bi-plus-circle" aria-hidden="true"></i>
                            <input type="text" id="jfCLocNew" maxlength="60" placeholder="Add any other location, e.g. Kota" autocomplete="off" aria-label="Add another candidate location">
                            <button type="button" id="jfCLocAdd" class="sp-btn sp-btn-soft">Add</button>
                        </div>
                    </div>
                </div>
            </section>

        </div>

        {{-- sticky action bar --}}
        <div class="jf-bar" role="region" aria-label="Form actions">
            <div class="jf-progress">
                <div class="jf-progress-text"><b id="jfPct">0%</b><span id="jfPctText">complete</span></div>
                <div class="jf-meter" role="progressbar" aria-label="Form completion" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><i id="jfMeter" style="width:0%"></i></div>
            </div>
            <ul class="jf-checklist" id="jfChecklist" aria-label="Sections">
                <li data-check="basics">Basics</li>
                <li data-check="role">Role</li>
                <li data-check="desc">Description</li>
                <li data-check="exp">Salary</li>
                <li data-check="loc">Location</li>
            </ul>
            <div class="jf-actions">
                <a class="sp-btn sp-btn-ghost" href="{{ route('employer.dashboard') }}"><span>Cancel</span></a>
                <button type="submit" name="action" value="draft" class="sp-btn sp-btn-soft" aria-label="Save draft"><i class="bi bi-bookmark"></i><span>Save draft</span></button>
                <button type="button" class="sp-btn sp-btn-soft" data-bs-toggle="modal" data-bs-target="#jfPreview" aria-label="Preview"><i class="bi bi-eye"></i><span>Preview</span></button>
                <button type="submit" name="action" value="post" class="sp-btn sp-btn-primary"><i class="bi bi-send"></i> Post job</button>
            </div>
        </div>
    </form>
</div>

{{-- preview popup: filled by the employer job-form script --}}
<div class="modal fade sp-modal jf-preview" id="jfPreview" tabindex="-1" aria-labelledby="jfPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="sp-modal-accent"></div>
            <div class="modal-header">
                <div class="sp-modal-heading">
                    <span class="sp-modal-icon"><i class="bi bi-eye"></i></span>
                    <div><span class="sp-modal-kicker">Job preview</span><h2 class="modal-title" id="jfPreviewTitle">Untitled job</h2></div>
                </div>
                <button type="button" class="sp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body" id="jfPreviewBody"></div>
            <div class="modal-footer">
                <span class="jf-preview-note">This is how your job details will read.</span>
                <button type="button" class="sp-btn sp-btn-primary" data-bs-dismiss="modal">Back to editing</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/employer/job-form.js')
@endpush
