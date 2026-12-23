@php
    $ws = $v('work_status', 'experienced');
    $employed = (string) $v('currently_employed', '1');
    $industries = $industries ?? ['IT Services & Consulting','Analytics / KPO / Research','BPO / Call Centre','Electronic Components / Semiconductors','Electronics Manufacturing','Fintech / Payments','E-commerce','Banking & Finance','Healthcare','Education / EdTech','Other'];
    $functionalAreas = $functionalAreas ?? ['Software Development','Quality Assurance / Testing','Data Science / Analytics','UI / UX Design','Technical Support','Customer Support','Sales / Business Development','Human Resources','Operations','Research'];
    $locations = $locations ?? ($suggestCities ?? ['Jaipur','Delhi NCR','Bengaluru','Mumbai','Pune','Hyderabad','Remote']);
    $jobTypes = $jobTypes ?? ['Work from Office','Work from Home','Hybrid'];
    $empStatus = $empStatus ?? ['Full Time','Part Time','Internship','Freelance','Contract'];
    $noticePeriods = $noticePeriods ?? ['Immediate','15 days','30 days','45 days','60 days','90 days'];
@endphp
<section class="screen" id="s2" data-save="{{ route('profile.quick', 2) }}">
 <div class="screen-body">
  <div class="module">
   <div class="module-head"><span class="module-ic"><i class="bi bi-person-workspace"></i></span><div><h2>Work Status</h2><p>Select the option that best describes your current career stage.</p></div></div>
   <div class="field"><label class="form-label d-block">I am <span class="text-danger">*</span></label><div class="chip-group work-status-group">
    <input type="hidden" name="work_status" value="{{ $ws }}">
    <span class="chip {{ $ws === 'fresher' ? 'on' : '' }}" data-value="fresher">Fresher</span><span class="chip {{ $ws === 'experienced' ? 'on' : '' }}" data-value="experienced">Experienced</span><span class="chip {{ $ws === 'intern' ? 'on' : '' }}" data-value="intern">Intern</span>
   </div></div>
  </div>

  <div class="pair-row" id="workPair">
  <div class="module" id="employmentCommon">
   <div class="module-head"><span class="module-ic"><i class="bi bi-briefcase"></i></span><div><h2 id="workDetailsHeading">Employment Details</h2><p id="workDetailsSub">Tell us about your current employment and job preferences.</p></div></div>
   <div class="row g-3">
    <div class="col-md-6 field work-employed-field"><label class="form-label" for="currently_employed">Currently employed?</label><select class="form-select" id="currently_employed" name="currently_employed"><option value="1" @selected($employed === '1')>Yes</option><option value="0" @selected($employed === '0')>No</option></select></div>
    <div class="col-md-3 field experience-total"><label class="form-label" for="experience_years">Total experience (years)</label><select class="form-select" id="experience_years" name="experience_years">@for($y=0;$y<=40;$y++)<option value="{{ $y }}" @selected((int)$v('experience_years',0)===$y)>{{ $y }} {{ $y===1?'year':'years' }}</option>@endfor</select></div>
    <div class="col-md-3 field experience-total"><label class="form-label" for="experience_months">Total experience (months)</label><select class="form-select" id="experience_months" name="experience_months">@for($m=0;$m<12;$m++)<option value="{{ $m }}" @selected((int)$v('experience_months',0)===$m)>{{ $m }} {{ $m===1?'month':'months' }}</option>@endfor</select></div>
    <div class="col-md-6 field intern-work-status" style="{{ $ws === 'intern' ? '' : 'display:none' }}">
     <label class="form-label" for="intern_work_status">Work status <span class="text-danger">*</span></label>
     <select class="form-select" id="intern_work_status" name="intern_work_status" {{ $ws === 'intern' ? 'required' : 'disabled' }}>
      <option value="">Select work status</option>
      <option value="fresher" @selected($v('intern_work_status') === 'fresher')>Fresher</option>
      <option value="experienced" @selected($v('intern_work_status') === 'experienced')>Experienced</option>
     </select>
    </div>
   </div>
   <div class="row g-3 mt-1 current-employed-fields">
    <div class="col-md-6 field"><label class="form-label" for="company">Company</label><input class="form-control" id="company" name="company" value="{{ $v('company') }}" placeholder="Current company"></div>
    <div class="col-md-6 field"><label class="form-label" for="industry">Industry</label><select class="form-select" id="industry" name="industry"><option value="">Please select</option>@foreach($industries as $ind)<option value="{{ $ind }}" @selected($v('industry')===$ind)>{{ $ind }}</option>@endforeach</select></div>
    <div class="col-md-6 field"><label class="form-label" for="job_role">Job role</label><input class="form-control" id="job_role" name="job_role" value="{{ $v('job_role') }}" placeholder="e.g. Software Developer"></div>
    <div class="col-md-6 field"><label class="form-label" for="annual_salary">Annual salary (INR)</label><input class="form-control" type="number" min="0" id="annual_salary" name="annual_salary" value="{{ $v('annual_salary') }}" placeholder="e.g. 600000"></div>
    <div class="col-md-6 field intern-current-only"><label class="form-label" for="annual_stipend">Annual stipend (INR)</label><input class="form-control" type="number" min="0" id="annual_stipend" name="annual_stipend" value="{{ $v('annual_stipend') }}"></div>
    <div class="col-md-6 field"><label class="form-label" for="current_employment_status">Current employment status</label><select class="form-select" id="current_employment_status" name="current_employment_status"><option value="">Please select</option>@foreach($empStatus as $s)<option value="{{ $s }}" @selected($v('current_employment_status')===$s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-6 field"><label class="form-label" for="current_job_type">Current job type</label><select class="form-select" id="current_job_type" name="current_job_type"><option value="">Please select</option>@foreach($jobTypes as $j)<option value="{{ $j }}" @selected($v('current_job_type')===$j)>{{ $j }}</option>@endforeach</select></div>
   </div>
  </div>

  <div class="module" id="workSkills">
   <div class="module-head"><span class="module-ic"><i class="bi bi-stars"></i></span><div><h2>Skills</h2><p>Type a skill and press Enter or comma to add it.</p></div></div>
   <div class="skills-stack">
    <div class="field"><label class="form-label" for="key_skills_text">Key skills / tools</label><div class="tag-input"><input type="hidden" name="key_skills" value="{{ $v('key_skills') }}"><input type="text" class="tag-text" id="key_skills_text" placeholder="e.g. PHP, Laravel, React, MySQL"></div></div>
    <div class="field"><label class="form-label" for="functional_skills_text">Additional skills</label><div class="tag-input"><input type="hidden" name="functional_skills" value="{{ $v('functional_skills') }}"><input type="text" class="tag-text" id="functional_skills_text" placeholder="e.g. API Development, Communication"></div></div>
    <div class="field"><label class="form-label" for="languages_text">Languages</label><div class="tag-input"><input type="hidden" name="languages" value="{{ $v('languages') }}"><input type="text" class="tag-text" id="languages_text" placeholder="e.g. Hindi, English"></div></div>
   </div>
  </div>
  </div>

  <div class="module" id="jobPreferences">
   <div class="module-head"><span class="module-ic"><i class="bi bi-bullseye"></i></span><div><h2 id="prefHeading">Job Preferences</h2><p>What kind of job are you looking for next?</p></div></div>
   <div class="row g-3">
    <div class="col-md-4 field"><label class="form-label" for="functional_area">Functional area</label><select class="form-select" id="functional_area" name="functional_area"><option value="">Please select</option>@foreach($functionalAreas as $f)<option value="{{ $f }}" @selected($v('functional_area')===$f)>{{ $f }}</option>@endforeach</select></div>
    <div class="col-md-4 field"><label class="form-label" for="preferred_industry">Preferred industry</label><select class="form-select" id="preferred_industry" name="preferred_industry"><option value="">Please select</option>@foreach($industries as $ind)<option value="{{ $ind }}" @selected($v('preferred_industry')===$ind)>{{ $ind }}</option>@endforeach</select></div>
    <div class="col-md-4 field"><label class="form-label" for="preferred_location">Preferred location</label><select class="form-select" id="preferred_location" name="preferred_location"><option value="">Please select</option>@foreach($locations as $l)<option value="{{ $l }}" @selected($v('preferred_location')===$l)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4 field preferred-salary-field"><label class="form-label" for="preferred_salary">Preferred annual salary (INR)</label><input class="form-control" type="number" min="0" id="preferred_salary" name="preferred_salary" value="{{ $v('preferred_salary') }}"></div>
    <div class="col-md-4 field intern-preferred-stipend"><label class="form-label" for="preferred_stipend">Preferred stipend (INR)</label><input class="form-control" type="number" min="0" id="preferred_stipend" name="preferred_stipend" value="{{ $v('preferred_stipend') }}"></div>
    <div class="col-md-4 field"><label class="form-label" for="notice_period">Notice period / Availability</label><select class="form-select" id="notice_period" name="notice_period"><option value="">Please select</option>@foreach($noticePeriods as $n)<option value="{{ $n }}" @selected($v('notice_period')===$n)>{{ $n }}</option>@endforeach</select></div>
    <div class="col-md-4 field"><label class="form-label" for="desired_employment_status">Desired employment status</label><select class="form-select" id="desired_employment_status" name="desired_employment_status"><option value="">Please select</option>@foreach($empStatus as $s)<option value="{{ $s }}" @selected($v('desired_employment_status')===$s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-4 field"><label class="form-label" for="desired_job_type">Desired job type</label><select class="form-select" id="desired_job_type" name="desired_job_type"><option value="">Please select</option>@foreach($jobTypes as $j)<option value="{{ $j }}" @selected($v('desired_job_type')===$j)>{{ $j }}</option>@endforeach</select></div>
   </div>
   <div class="row g-3 mt-1 intern-info-fields">
    <div class="col-md-4 field"><label class="form-label" for="preferred_internship_role">Preferred internship role</label><input class="form-control" id="preferred_internship_role" name="preferred_internship_role" value="{{ $v('preferred_internship_role') }}"></div>
    <div class="col-md-4 field"><label class="form-label" for="preferred_department">Preferred department</label><input class="form-control" id="preferred_department" name="preferred_department" value="{{ $v('preferred_department') }}"></div>
    <div class="col-md-4 field"><label class="form-label" for="internship_duration">Internship duration</label><select class="form-select" id="internship_duration" name="internship_duration"><option value="">Please select</option>@foreach(['1 month','2 months','3 months','6 months','12 months','Flexible'] as $d)<option value="{{ $d }}" @selected($v('internship_duration')===$d)>{{ $d }}</option>@endforeach</select></div>
    <div class="col-md-4 field"><label class="form-label" for="availability">Availability</label><select class="form-select" id="availability" name="availability"><option value="">Please select</option>@foreach(['Immediately','Within 15 days','Within 30 days','Flexible'] as $a)<option value="{{ $a }}" @selected($v('availability')===$a)>{{ $a }}</option>@endforeach</select></div>
   </div>
  </div>

  <div class="module previous-work-toggle">
   <div class="form-check"><input class="form-check-input" type="checkbox" id="has_previous_experience" name="has_previous_experience" value="1" @checked($v('has_previous_experience'))><label class="form-check-label" for="has_previous_experience">I have previous employment / internship experience</label></div>
   <div class="form-text">Select this if you want to add earlier companies or internships.</div>
  </div>
  <div class="module previous-employment-fields" id="previousEmploymentFields">
   <div class="section-title-row"><div><h3 id="previousEmploymentHeading">Previous Employment Details</h3><p>Add your previous companies or internships. You can add more than one.</p></div><button type="button" class="btn btn-outline-primary" id="addEmployment"><i class="bi bi-plus-lg me-1"></i> Add More</button></div>
   <div id="employmentList">@php $jobs = $profile['employment'] ?? []; $jobs = array_values(array_filter($jobs, fn ($job) => collect($job)->contains(fn ($value) => filled($value)))); if (!$jobs) $jobs = [[]]; @endphp @foreach($jobs as $idx=>$job) @include('components.profile.employment-entry',['i'=>$idx,'job'=>$job]) @endforeach</div>
   <template id="employmentTpl">@include('components.profile.employment-entry',['i'=>'__INDEX__','job'=>[]])</template>
  </div>
 </div>
</section>