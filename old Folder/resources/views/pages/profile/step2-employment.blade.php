<section class="step-panel" data-step="2">
    <div class="form-layout">
        <div class="form-main">
            <div class="form-card-heading">
                <div class="heading-icon"><i class="bi bi-briefcase-fill"></i></div>
                <div><h2>Employment Details</h2><p>Tell us about your work experience and current employment status.</p></div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-lg-4 col-md-6">
                    <label class="form-label" for="currently_employed">Currently employed</label>
                    <select class="form-select" id="currently_employed" name="currently_employed">
                        <option value="1" @selected(old('currently_employed', '1') === '1')>Yes</option>
                        <option value="0" @selected(old('currently_employed') === '0')>No</option>
                    </select>
                    <div class="form-text">Are you currently employed?</div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label" for="experience_years">Total experience year <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input class="form-control" style="border-radius:10px 0 0 10px" type="number" min="0" max="60" id="experience_years" name="experience_years" value="{{ old('experience_years', 0) }}" required>
                        <span class="input-group-text">Years</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label" for="experience_months">Total experience month</label>
                    <select class="form-select" id="experience_months" name="experience_months">
                        @for ($m = 0; $m < 12; $m++)
                            <option value="{{ $m }}" @selected((int) old('experience_months', 0) === $m)>{{ $m }} {{ $m === 1 ? 'month' : 'months' }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- Sirf "Currently employed = Yes" ho tab dikhega --}}
            <div class="if-employed">
                <div class="row g-3 mb-2">
                    <div class="col-lg-6">
                        <label class="form-label" for="company">Company <span class="text-danger">*</span></label>
                        <input class="form-control" id="company" name="company" value="{{ old('company') }}" placeholder="Current company" required>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="industry">Industry <span class="text-danger">*</span></label>
                        <select class="form-select" id="industry" name="industry" required>
                            <option value="">Please select</option>
                            @foreach ($industries as $ind)<option value="{{ $ind }}" @selected(old('industry') === $ind)>{{ $ind }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="job_role">Job role <span class="text-danger">*</span></label>
                        <input class="form-control" id="job_role" name="job_role" value="{{ old('job_role') }}" placeholder="e.g. UI/UX Designer" required>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="functional_area">Functional area</label>
                        <select class="form-select" id="functional_area" name="functional_area">
                            <option value="">Please select</option>
                            @foreach ($functionalAreas as $f)<option value="{{ $f }}" @selected(old('functional_area') === $f)>{{ $f }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="current_location">Current location <span class="text-danger">*</span></label>
                        <select class="form-select" id="current_location" name="current_location" required>
                            <option value="">Please select</option>
                            @foreach ($locations as $l)<option value="{{ $l }}" @selected(old('current_location') === $l)>{{ $l }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="current_sub_location">Current sub-location</label>
                        <select class="form-select" id="current_sub_location" name="current_sub_location">
                            <option value="">Please select</option>
                            @foreach ($locations as $l)<option value="{{ $l }}" @selected(old('current_sub_location') === $l)>{{ $l }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="annual_salary">Annual salary (INR)</label>
                        <input class="form-control" type="number" min="0" id="annual_salary" name="annual_salary" value="{{ old('annual_salary') }}" placeholder="e.g. 600000">
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="notice_period">Notice period</label>
                        <select class="form-select" id="notice_period" name="notice_period">
                            <option value="">Please select</option>
                            @foreach ($noticePeriods as $n)<option value="{{ $n }}" @selected(old('notice_period') === $n)>{{ $n }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="current_employment_status">Current employment status</label>
                        <select class="form-select" id="current_employment_status" name="current_employment_status">
                            @foreach ($empStatus as $s)<option value="{{ $s }}" @selected(old('current_employment_status') === $s)>{{ $s }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label" for="current_job_type">Current job type</label>
                        <select class="form-select" id="current_job_type" name="current_job_type">
                            @foreach ($jobTypes as $j)<option value="{{ $j }}" @selected(old('current_job_type') === $j)>{{ $j }}</option>@endforeach
                        </select>
                    </div>
                </div>
            </div>

            <h5 class="sub-heading">Preferences</h5>
            <div class="row g-3">
                <div class="col-lg-6">
                    <label class="form-label" for="preferred_industry">Preferred industry <span class="text-danger">*</span></label>
                    <select class="form-select" id="preferred_industry" name="preferred_industry" required>
                        <option value="">Please select</option>
                        @foreach ($industries as $ind)<option value="{{ $ind }}" @selected(old('preferred_industry') === $ind)>{{ $ind }}</option>@endforeach
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="form-label" for="preferred_location">Preferred location <span class="text-danger">*</span></label>
                    <select class="form-select" id="preferred_location" name="preferred_location" required>
                        <option value="">Please select</option>
                        @foreach ($locations as $l)<option value="{{ $l }}" @selected(old('preferred_location') === $l)>{{ $l }}</option>@endforeach
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="form-label" for="preferred_salary">Preferred annual salary (INR)</label>
                    <input class="form-control" type="number" min="0" id="preferred_salary" name="preferred_salary" value="{{ old('preferred_salary') }}" placeholder="e.g. 800000">
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label" for="desired_employment_status">Desired employment status</label>
                    <select class="form-select" id="desired_employment_status" name="desired_employment_status">
                        @foreach ($empStatus as $s)<option value="{{ $s }}" @selected(old('desired_employment_status') === $s)>{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label" for="desired_job_type">Desired job type</label>
                    <select class="form-select" id="desired_job_type" name="desired_job_type">
                        @foreach ($jobTypes as $j)<option value="{{ $j }}" @selected(old('desired_job_type') === $j)>{{ $j }}</option>@endforeach
                    </select>
                </div>
            </div>

            {{-- Previous employment (Add More) --}}
            <div id="prevEmployment" class="mt-4">
                <div class="section-title-row">
                    <div><h3>Previous Employment Details <span class="text-danger">*</span></h3><p>Add your previous companies.</p></div>
                    <button type="button" class="btn btn-outline-primary" id="addEmployment"><i class="bi bi-plus-lg me-1"></i> Add More</button>
                </div>
                <div id="employmentList">
                    @include('pages.profile._employment-entry', ['i' => 0])
                </div>
                <template id="employmentTpl">
                    @include('pages.profile._employment-entry', ['i' => '__INDEX__'])
                </template>
            </div>
        </div>

        @include('pages.profile._aside', ['icon' => 'bi-briefcase', 'tip' => 'Provide accurate employment details to get relevant job matches.'])
    </div>

    <div class="form-actions">
        <button type="button" class="btn btn-prev"><i class="bi bi-arrow-left me-2"></i>Previous Step</button>
        <button type="button" class="btn btn-primary btn-next">Proceed to Next Step <i class="bi bi-arrow-right ms-2"></i></button>
    </div>
</section>
