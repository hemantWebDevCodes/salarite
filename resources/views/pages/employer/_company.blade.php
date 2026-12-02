{{-- Step 1: provisional information --}}
<form class="module emp-screen {{ !$submitted && $start === 1 ? 'show' : '' }}" data-step="1" action="{{ route('employer.save', 1) }}" method="post" novalidate>
    <div class="module-head">
        <span class="module-ic"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
        <div><h2>Provisional Information</h2><p>Who should we contact about your company?</p></div>
    </div>

    <div class="emp-body">
        <div class="emp-alert" role="alert" hidden></div>
        <div class="row g-3">
            <div class="col-12 field">
                <label class="form-label" for="company_name">Company name <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-building" aria-hidden="true"></i><input class="form-control" id="company_name" name="company_name" value="{{ $data['company_name'] ?? '' }}" placeholder="Registered company name" maxlength="150" autocomplete="organization" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="contact_name">Contact person <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-person" aria-hidden="true"></i><input class="form-control" id="contact_name" name="contact_name" value="{{ $data['contact_name'] ?? '' }}" placeholder="Full name" maxlength="150" autocomplete="name" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="designation">Designation</label>
                <div class="input-icon"><i class="bi bi-briefcase" aria-hidden="true"></i><input class="form-control" id="designation" name="designation" value="{{ $data['designation'] ?? '' }}" placeholder="e.g. HR Manager" maxlength="100" autocomplete="organization-title"></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="email">Official email <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-envelope" aria-hidden="true"></i><input class="form-control" type="email" id="email" name="email" value="{{ $data['email'] ?? '' }}" placeholder="name@company.com" maxlength="255" autocomplete="email" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="phone">Mobile number <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-phone" aria-hidden="true"></i><input class="form-control" type="tel" id="phone" name="phone" value="{{ $data['phone'] ?? '' }}" pattern="[0-9]{10}" placeholder="10 digit number" inputmode="numeric" autocomplete="tel-national" required></div>
            </div>
        </div>
    </div>

    <div class="emp-foot">
        <button type="submit" class="btn btn-primary emp-next">Save &amp; Continue <i class="bi bi-arrow-right"></i></button>
    </div>
</form>
