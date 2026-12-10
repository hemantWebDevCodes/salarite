<section class="step-panel" data-step="4">
    <div class="form-layout">
        <div class="form-main">
            <div class="form-card-heading">
                <div class="heading-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div><h2>Education</h2><p>Share your academic background.</p></div>
            </div>

            <h5 class="sub-heading mt-0">High School Details</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="hs_board">Education board <span class="text-danger">*</span></label>
                    <select class="form-select" id="hs_board" name="hs_board" required>
                        <option value="">Please select</option>
                        @foreach ($boards as $b)<option value="{{ $b }}" @selected(old('hs_board') === $b)>{{ $b }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="hs_medium">Medium <span class="text-danger">*</span></label>
                    <select class="form-select" id="hs_medium" name="hs_medium" required>
                        <option value="">Please select</option>
                        @foreach ($mediums as $m)<option value="{{ $m }}" @selected(old('hs_medium') === $m)>{{ $m }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="hs_passing_year">Passing year <span class="text-danger">*</span></label>
                    <input class="form-control" type="month" id="hs_passing_year" name="hs_passing_year" value="{{ old('hs_passing_year') }}" required>
                </div>
            </div>

            <h5 class="sub-heading">Graduation Details</h5>
            @include('pages.profile._edu-level', ['key' => 'ug', 'title' => 'UG Details'])

            <h5 class="sub-heading">Post Graduation Details</h5>
            @include('pages.profile._edu-level', ['key' => 'pg', 'title' => 'PG Details'])

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
                <label class="form-check-label" for="terms">I confirm that the information provided above is accurate and true. <span class="text-danger">*</span></label>
            </div>
        </div>

        @include('pages.profile._aside', ['icon' => 'bi-mortarboard', 'tip' => 'Add your highest qualification first. You can edit this anytime from your profile.'])
    </div>

    <div class="form-actions">
        <button type="button" class="btn btn-prev"><i class="bi bi-arrow-left me-2"></i>Previous Step</button>
        <button type="submit" class="btn btn-primary">Save &amp; Continue <i class="bi bi-check2-circle ms-2"></i></button>
    </div>
</section>
