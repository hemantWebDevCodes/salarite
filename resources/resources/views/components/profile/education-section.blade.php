@php
    $hasUg = !empty(array_filter((array) ($profile['ug'] ?? [])));
    $hasPg = !empty(array_filter((array) ($profile['pg'] ?? [])));
@endphp
<section class="screen" id="s3" data-save="{{ route('profile.section', 'education') }}">
 <div class="screen-body">
  <div class="module">
   <div class="module-head"><span class="module-ic"><i class="bi bi-mortarboard"></i></span><div><h2>High School Details</h2><p>Add your 10th / 12th details first.</p></div></div>
   <div class="row g-3">
    <div class="col-md-6 field"><label class="form-label" for="hs_board">Education board</label><select class="form-select" id="hs_board" name="hs_board"><option value="">Please select</option>@foreach($boards as $b)<option value="{{ $b }}" @selected($v('hs_board')===$b)>{{ $b }}</option>@endforeach</select></div>
    <div class="col-md-3 field"><label class="form-label" for="hs_medium">Medium</label><select class="form-select" id="hs_medium" name="hs_medium"><option value="">Please select</option>@foreach($mediums as $m)<option value="{{ $m }}" @selected($v('hs_medium')===$m)>{{ $m }}</option>@endforeach</select></div>
    <div class="col-md-3 field"><label class="form-label" for="hs_passing_year">Passing month & year</label><input class="form-control" type="month" id="hs_passing_year" name="hs_passing_year" value="{{ $v('hs_passing_year') }}"></div>
   </div>
  </div>

  <div class="pair-row edu-pair">
   <div class="module edu-level" id="ugCard">
    <div class="module-head"><span class="module-ic"><i class="bi bi-book"></i></span><div><h2>Graduation (UG)</h2><p>Bachelor's degree or diploma.</p></div></div>
    <div class="form-check edu-toggle-row"><input class="form-check-input edu-toggle" type="checkbox" id="add_ug" name="add_ug" value="1" data-target="#ugFields" @checked($hasUg)><label class="form-check-label" for="add_ug">I have completed / am pursuing UG</label></div>
    <div id="ugFields" class="edu-fields {{ $hasUg ? '' : 'd-none' }}">
     @include('components.profile.education-level-fields', ['key' => 'ug', 'title' => 'UG Details'])
    </div>
   </div>
   <div class="module edu-level" id="pgCard">
    <div class="module-head"><span class="module-ic"><i class="bi bi-journal-bookmark"></i></span><div><h2>Post Graduation (PG)</h2><p>Master's degree or higher.</p></div></div>
    <div class="form-check edu-toggle-row"><input class="form-check-input edu-toggle" type="checkbox" id="add_pg" name="add_pg" value="1" data-target="#pgFields" @checked($hasPg)><label class="form-check-label" for="add_pg">I have completed / am pursuing PG</label></div>
    <div id="pgFields" class="edu-fields {{ $hasPg ? '' : 'd-none' }}">
     @include('components.profile.education-level-fields', ['key' => 'pg', 'title' => 'PG Details'])
    </div>
   </div>
  </div>
 </div>
</section>
