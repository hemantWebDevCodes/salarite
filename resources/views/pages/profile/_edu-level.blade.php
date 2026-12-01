<div class="edu-block">
    <div class="entry-top"><span class="entry-number">{{ $title }}</span></div>
    <div class="row g-3">
        <div class="col-md-6 field">
            <label class="form-label" for="edu-{{ $key }}-course">Course</label>
            <input id="edu-{{ $key }}-course" class="form-control" name="{{ $key }}[course]" value="{{ old($key . '.course', data_get($profile ?? [], $key . '.course')) }}" placeholder="e.g. B.Tech, MCA">
        </div>
        <div class="col-md-6 field">
            <label class="form-label" for="edu-{{ $key }}-specialization">Specialization</label>
            <input id="edu-{{ $key }}-specialization" class="form-control" name="{{ $key }}[specialization]" value="{{ old($key . '.specialization', data_get($profile ?? [], $key . '.specialization')) }}" placeholder="e.g. Computer Science">
        </div>
        <div class="col-md-6 field">
            <label class="form-label" for="edu-{{ $key }}-medium">Medium</label>
            <select id="edu-{{ $key }}-medium" class="form-select" name="{{ $key }}[medium]">
                <option value="">Please select</option>
                @foreach ($mediums as $m)<option value="{{ $m }}" @selected(old($key . '.medium', data_get($profile ?? [], $key . '.medium')) === $m)>{{ $m }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6 field">
            <label class="form-label" for="edu-{{ $key }}-university">University / Institute</label>
            <input id="edu-{{ $key }}-university" class="form-control" name="{{ $key }}[university]" value="{{ old($key . '.university', data_get($profile ?? [], $key . '.university')) }}" placeholder="University or college name">
        </div>
        <div class="col-md-4 field">
            <label class="form-label" for="edu-{{ $key }}-course_type">Course type</label>
            <select id="edu-{{ $key }}-course_type" class="form-select" name="{{ $key }}[course_type]">
                <option value="">Please select</option>
                @foreach (['Regular', 'Non Regular', 'Distance'] as $t)<option value="{{ $t }}" @selected(old($key . '.course_type', data_get($profile ?? [], $key . '.course_type')) === $t)>{{ $t }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4 field">
            <label class="form-label" for="edu-{{ $key }}-start_year">Starting year</label>
            <input id="edu-{{ $key }}-start_year" class="form-control" type="month" name="{{ $key }}[start_year]" value="{{ old($key . '.start_year', data_get($profile ?? [], $key . '.start_year')) }}">
        </div>
        <div class="col-md-4 field">
            <label class="form-label" for="edu-{{ $key }}-pass_year">Passing year</label>
            <input id="edu-{{ $key }}-pass_year" class="form-control" type="month" name="{{ $key }}[pass_year]" value="{{ old($key . '.pass_year', data_get($profile ?? [], $key . '.pass_year')) }}">
        </div>
    </div>
</div>
