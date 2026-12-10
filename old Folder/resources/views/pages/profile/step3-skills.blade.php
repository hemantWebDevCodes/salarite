<section class="step-panel" data-step="3">
    <div class="form-layout">
        <div class="form-main">
            <div class="form-card-heading">
                <div class="heading-icon"><i class="bi bi-stars"></i></div>
                <div><h2>Skills</h2><p>Add your skills, certifications and languages. Press Enter or comma to add.</p></div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Key skills / tools <span class="text-danger">*</span></label>
                    <div class="tag-input" data-required>
                        <input type="hidden" name="key_skills" value="{{ old('key_skills') }}">
                        <input type="text" class="tag-text" placeholder="e.g. PHP, Laravel, jQuery, MySQL">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Functional skills</label>
                    <div class="tag-input">
                        <input type="hidden" name="functional_skills" value="{{ old('functional_skills') }}">
                        <input type="text" class="tag-text" placeholder="e.g. API Development, Testing">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Certifications</label>
                    <div class="tag-input">
                        <input type="hidden" name="certifications" value="{{ old('certifications') }}">
                        <input type="text" class="tag-text" placeholder="e.g. AWS Cloud Practitioner">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Languages <span class="text-danger">*</span></label>
                    <div class="tag-input" data-required>
                        <input type="hidden" name="languages" value="{{ old('languages') }}">
                        <input type="text" class="tag-text" placeholder="e.g. Hindi, English">
                    </div>
                </div>
            </div>
        </div>

        @include('pages.profile._aside', ['icon' => 'bi-stars', 'tip' => 'Add at least 5 relevant skills. Recruiters search profiles using these keywords.'])
    </div>

    <div class="form-actions">
        <button type="button" class="btn btn-prev"><i class="bi bi-arrow-left me-2"></i>Previous Step</button>
        <button type="button" class="btn btn-primary btn-next">Proceed to Next Step <i class="bi bi-arrow-right ms-2"></i></button>
    </div>
</section>
