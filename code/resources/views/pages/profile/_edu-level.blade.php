<div class="edu-block">
    <div class="entry-top"><span class="entry-number">{{ $title }}</span></div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Course</label>
            <input class="form-control" name="{{ $key }}[course]" value="{{ old($key . '.course', data_get($profile ?? [], $key . '.course')) }}" placeholder="e.g. B.Tech, MCA">
        </div>
        <div class="col-md-6">
            <label class="form-label">Specialization</label>
            <input class="form-control" name="{{ $key }}[specialization]" value="{{ old($key . '.specialization', data_get($profile ?? [], $key . '.specialization')) }}" placeholder="e.g. Computer Science">
        </div>
        <div class="col-md-6">
            <label class="form-label">Medium</label>
            <select class="form-select" name="{{ $key }}[medium]">
                <option value="">Please select</option>
                @foreach ($mediums as $m)<option value="{{ $m }}" @selected(old($key . '.medium', data_get($profile ?? [], $key . '.medium')) === $m)>{{ $m }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">University / Institute</label>
            <input class="form-control" name="{{ $key }}[university]" value="{{ old($key . '.university', data_get($profile ?? [], $key . '.university')) }}" placeholder="University or college name">
        </div>
        <div class="col-md-4">
            <label class="form-label">Course type</label>
            <select class="form-select" name="{{ $key }}[course_type]">
                <option value="">Please select</option>
                @foreach (['Regular', 'Non Regular', 'Distance'] as $t)<option value="{{ $t }}" @selected(old($key . '.course_type', data_get($profile ?? [], $key . '.course_type')) === $t)>{{ $t }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Starting year</label>
            <input class="form-control" type="month" name="{{ $key }}[start_year]" value="{{ old($key . '.start_year', data_get($profile ?? [], $key . '.start_year')) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Passing year</label>
            <input class="form-control" type="month" name="{{ $key }}[pass_year]" value="{{ old($key . '.pass_year', data_get($profile ?? [], $key . '.pass_year')) }}">
        </div>
    </div>
</div>
