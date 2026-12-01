@php $job = $job ?? []; @endphp
<div class="employment-entry">
    <div class="entry-top">
        <span class="entry-number">Company</span>
        <button type="button" class="remove-entry btn btn-sm btn-light text-danger" aria-label="Remove"><i class="bi bi-trash"></i></button>
    </div>
    <div class="row g-3">
        <div class="col-lg-6">
            <label class="form-label">Industry</label>
            <select class="form-select" name="employment[{{ $i }}][industry]">
                <option value="">Please select</option>
                @foreach ($industries as $ind)<option value="{{ $ind }}" @selected(($job['industry'] ?? '') === $ind)>{{ $ind }}</option>@endforeach
            </select>
        </div>
        <div class="col-lg-6">
            <label class="form-label">Company</label>
            <input class="form-control" name="employment[{{ $i }}][company]" value="{{ $job['company'] ?? '' }}" placeholder="e.g. Dream11">
        </div>
        <div class="col-lg-6">
            <label class="form-label">Job role</label>
            <input class="form-control" name="employment[{{ $i }}][role]" value="{{ $job['role'] ?? '' }}" placeholder="e.g. Laravel Developer">
        </div>
        <div class="col-lg-6">
            <label class="form-label">Work location</label>
            <input class="form-control" name="employment[{{ $i }}][location]" value="{{ $job['location'] ?? '' }}" placeholder="City, state">
        </div>
        <div class="col-md-6">
            <label class="form-label">Start date</label>
            <input class="form-control start-date" type="date" name="employment[{{ $i }}][start_date]" value="{{ $job['start_date'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">End date</label>
            <input class="form-control end-date" type="date" name="employment[{{ $i }}][end_date]" value="{{ $job['end_date'] ?? '' }}">
            <div class="form-check mt-2">
                <input class="form-check-input current-job" type="checkbox" name="employment[{{ $i }}][is_current]" value="1" @checked(!empty($job['is_current']))>
                <label class="form-check-label">I currently work here</label>
            </div>
        </div>
    </div>
</div>
