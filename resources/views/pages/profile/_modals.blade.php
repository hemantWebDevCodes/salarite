{{-- Skills --}}
<div class="modal fade" id="modal-skills" tabindex="-1" aria-hidden="true" data-section="skills" data-save="{{ route('profile.section', 'skills') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-lightning-charge"></i> Skills</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <p class="text-muted">Press Enter or comma to add each item.</p>
            <div class="field mb-3"><label class="form-label" for="key_skills_text">Key skills / tools</label><div class="tag-input"><input type="hidden" name="key_skills" value="{{ $v('key_skills') }}"><input type="text" class="tag-text" id="key_skills_text" placeholder="e.g. PHP, Laravel, jQuery, MySQL"></div></div>
            <div class="field mb-3"><label class="form-label" for="functional_skills_text">Functional skills</label><div class="tag-input"><input type="hidden" name="functional_skills" value="{{ $v('functional_skills') }}"><input type="text" class="tag-text" id="functional_skills_text" placeholder="e.g. API development, Testing"></div></div>
            <div class="field mb-3"><label class="form-label" for="languages_text">Languages</label><div class="tag-input"><input type="hidden" name="languages" value="{{ $v('languages') }}"><input type="text" class="tag-text" id="languages_text" placeholder="e.g. Hindi, English"></div></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>

{{-- Education --}}
<div class="modal fade" id="modal-education" tabindex="-1" aria-hidden="true" data-section="education" data-save="{{ route('profile.section', 'education') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-mortarboard"></i> Education</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <p class="text-muted">Add your highest qualification first. Other levels are optional.</p>
            <h6 class="sub-heading mt-0">High school</h6>
            <div class="row g-3">
                <div class="col-md-6 field">
                    <label class="form-label" for="hs_board">Education board</label>
                    <select class="form-select" id="hs_board" name="hs_board">
                        <option value="">Please select</option>
                        @foreach ($boards as $b)<option value="{{ $b }}" @selected($v('hs_board') === $b)>{{ $b }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3 field">
                    <label class="form-label" for="hs_medium">Medium</label>
                    <select class="form-select" id="hs_medium" name="hs_medium">
                        <option value="">Please select</option>
                        @foreach ($mediums as $m)<option value="{{ $m }}" @selected($v('hs_medium') === $m)>{{ $m }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3 field">
                    <label class="form-label" for="hs_passing_year">Passing year</label>
                    <input class="form-control" type="month" id="hs_passing_year" name="hs_passing_year" value="{{ $v('hs_passing_year') }}">
                </div>
            </div>
            <h6 class="sub-heading">Graduation</h6>
            @include('pages.profile._edu-level', ['key' => 'ug', 'title' => 'UG details'])
            <h6 class="sub-heading">Post graduation</h6>
            @include('pages.profile._edu-level', ['key' => 'pg', 'title' => 'PG details'])
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>

{{-- Personal details --}}
<div class="modal fade" id="modal-personal" tabindex="-1" aria-hidden="true" data-section="personal" data-save="{{ route('profile.section', 'personal') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-vcard"></i> Personal details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-4 field">
                    <label class="form-label" for="dob">Date of birth</label>
                    <input class="form-control" type="date" id="dob" name="dob" value="{{ $v('dob') }}" max="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4 field">
                    <label class="form-label" for="gender">Gender</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="">Please select</option>
                        @foreach (['Male', 'Female', 'Other'] as $g)<option value="{{ $g }}" @selected($v('gender') === $g)>{{ $g }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4 field">
                    <label class="form-label" for="marital_status">Marital status</label>
                    <select class="form-select" id="marital_status" name="marital_status">
                        <option value="">Please select</option>
                        @foreach (['Single', 'Married', 'Divorced', 'Widowed'] as $s)<option value="{{ $s }}" @selected($v('marital_status') === $s)>{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 field">
                    <label class="form-label" for="whatsapp">WhatsApp number</label>
                    <input class="form-control" type="tel" id="whatsapp" name="whatsapp" value="{{ $v('whatsapp') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit number">
                </div>
                <div class="col-md-6 field">
                    <label class="form-label" for="linkedin">LinkedIn profile</label>
                    <input class="form-control" type="url" id="linkedin" name="linkedin" value="{{ $v('linkedin') }}" placeholder="https://linkedin.com/in/your-profile">
                </div>
                <div class="col-12 field">
                    <label class="form-label" for="about">About you</label>
                    <textarea class="form-control" id="about" name="about" rows="3" placeholder="A short introduction">{{ $v('about') }}</textarea>
                </div>
            </div>
            <h6 class="sub-heading">Permanent address</h6>
            <div class="row g-3">
                <div class="col-md-6 field"><label class="form-label" for="address_line1">Address line 1</label><input class="form-control" id="address_line1" name="address_line1" value="{{ $v('address_line1') }}"></div>
                <div class="col-md-6 field"><label class="form-label" for="address_line2">Address line 2</label><input class="form-control" id="address_line2" name="address_line2" value="{{ $v('address_line2') }}"></div>
                <div class="col-md-6 field"><label class="form-label" for="pincode">Pincode</label><input class="form-control" id="pincode" name="pincode" value="{{ $v('pincode') }}" pattern="[0-9]{6}" maxlength="6"></div>
                <div class="col-md-6 field"><label class="form-label" for="state">State</label><input class="form-control" id="state" name="state" value="{{ $v('state') }}"></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>

{{-- More work details --}}
<div class="modal fade" id="modal-workextra" tabindex="-1" aria-hidden="true" data-section="workextra" data-save="{{ route('profile.section', 'workextra') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-briefcase"></i> More work details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6 field">
                    <label class="form-label" for="industry">Industry</label>
                    <select class="form-select" id="industry" name="industry">
                        <option value="">Please select</option>
                        @foreach ($industries as $ind)<option value="{{ $ind }}" @selected($v('industry') === $ind)>{{ $ind }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 field">
                    <label class="form-label" for="functional_area">Functional area</label>
                    <select class="form-select" id="functional_area" name="functional_area">
                        <option value="">Please select</option>
                        @foreach ($functionalAreas as $f)<option value="{{ $f }}" @selected($v('functional_area') === $f)>{{ $f }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 field"><label class="form-label" for="annual_salary">Annual salary (INR)</label><input class="form-control" type="number" min="0" id="annual_salary" name="annual_salary" value="{{ $v('annual_salary') }}"></div>
                <div class="col-md-6 field"><label class="form-label" for="preferred_salary">Preferred annual salary (INR)</label><input class="form-control" type="number" min="0" id="preferred_salary" name="preferred_salary" value="{{ $v('preferred_salary') }}"></div>
                <div class="col-md-6 field">
                    <label class="form-label" for="job_type">Preferred job type</label>
                    <select class="form-select" id="job_type" name="job_type">
                        <option value="">Please select</option>
                        @foreach ($jobTypes as $j)<option value="{{ $j }}" @selected($v('job_type') === $j)>{{ $j }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 field">
                    <label class="form-label" for="employment_type">Preferred employment type</label>
                    <select class="form-select" id="employment_type" name="employment_type">
                        <option value="">Please select</option>
                        @foreach ($employmentTypes as $e)<option value="{{ $e }}" @selected($v('employment_type') === $e)>{{ $e }}</option>@endforeach
                    </select>
                </div>
            </div>

            <div class="section-title-row mt-4">
                <div><h6 class="mb-0">Work history</h6><p>Add your current and earlier companies.</p></div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="addEmployment"><i class="bi bi-plus-lg me-1"></i> Add More</button>
            </div>
            <div id="employmentList">
                @php $jobs = $profile['employment'] ?? [[]]; if (!$jobs) { $jobs = [[]]; } @endphp
                @foreach ($jobs as $idx => $job)
                    @include('pages.profile._employment-entry', ['i' => $idx, 'job' => $job])
                @endforeach
            </div>
            <template id="employmentTpl">
                @include('pages.profile._employment-entry', ['i' => '__INDEX__', 'job' => []])
            </template>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>

{{-- Certificates --}}
<div class="modal fade" id="modal-certificates" tabindex="-1" aria-hidden="true" data-section="certificates" data-save="{{ route('profile.section', 'certificates') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-patch-check"></i> Certificates</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <p class="text-muted">Press Enter to add each certificate.</p>
            <div class="tag-input"><input type="hidden" name="certifications" value="{{ $v('certifications') }}"><input type="text" class="tag-text" aria-label="Certificates" placeholder="e.g. AWS Cloud Practitioner"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>
