@php $job = $job ?? []; @endphp
<div class="employment-entry">
    <div class="entry-top">
        <span class="entry-number">Company</span>
        <button type="button" class="remove-entry btn btn-sm btn-light text-danger" aria-label="Remove"><i class="bi bi-trash"></i></button>
    </div>
    <div class="row g-3">
        <div class="col-lg-6 field">
            <label class="form-label" for="emp-{{ $i }}-industry">Industry</label>
            <select id="emp-{{ $i }}-industry" class="form-select" name="employment[{{ $i }}][industry]">
                <option value="">Please select</option>
                @foreach ($industries as $ind)<option value="{{ $ind }}" @selected(($job['industry'] ?? '') === $ind)>{{ $ind }}</option>@endforeach
            </select>
        </div>
        <div class="col-lg-6 field">
            <label class="form-label" for="emp-{{ $i }}-company">Company</label>
            <input id="emp-{{ $i }}-company" class="form-control" name="employment[{{ $i }}][company]" value="{{ $job['company'] ?? '' }}" placeholder="e.g. Dream11">
        </div>
        <div class="col-lg-6 field">
            <label class="form-label" for="emp-{{ $i }}-role">Job role</label>
            <input id="emp-{{ $i }}-role" class="form-control" name="employment[{{ $i }}][role]" value="{{ $job['role'] ?? '' }}" placeholder="e.g. Laravel Developer">
        </div>
        <div class="col-lg-6 field">
            <label class="form-label" for="emp-{{ $i }}-location">Work location</label>
            <input id="emp-{{ $i }}-location" class="form-control" name="employment[{{ $i }}][location]" value="{{ $job['location'] ?? '' }}" placeholder="City, state">
        </div>
        <div class="col-md-6 field">
            <label class="form-label" for="emp-{{ $i }}-start_date">Start date</label>
            <input id="emp-{{ $i }}-start_date" class="form-control start-date" type="month" name="employment[{{ $i }}][start_date]" value="{{ $job['start_date'] ?? '' }}">
        </div>
        <div class="col-md-6 field">
            <label class="form-label" for="emp-{{ $i }}-end_date">End date</label>
            <input id="emp-{{ $i }}-end_date" class="form-control end-date" type="month" name="employment[{{ $i }}][end_date]" value="{{ $job['end_date'] ?? '' }}">
            <div class="form-check mt-2">
                <input class="form-check-input current-job" id="emp-{{ $i }}-current" type="checkbox" name="employment[{{ $i }}][is_current]" value="1" @checked(!empty($job['is_current']))>
                <label class="form-check-label" for="emp-{{ $i }}-current">I currently work here</label>
            </div>
        </div>
    </div>
</div>
