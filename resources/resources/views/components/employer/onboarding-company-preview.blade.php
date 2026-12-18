{{-- Step 1: provisional information --}}
<form class="module emp-screen {{ !$submitted && $start === 1 ? 'show' : '' }}" data-step="1" action="{{ route('employer.save', 1) }}" method="post" novalidate>
    <div class="module-head">
        <span class="module-ic"><i class="bi bi-buildings" aria-hidden="true"></i></span>
        <div><h2>Provisional Information</h2><p>Enter your organisation and contact details.</p></div>
    </div>

    <div class="emp-body">
        <div class="emp-alert" role="alert" hidden></div>
        <div class="emp-form-fields">
            <div class="field">
                <label class="form-label" for="employer_type">Employer Type <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-building" aria-hidden="true"></i>
                    <select class="form-select" id="employer_type" name="employer_type" required>
                        <option value="">Please select</option>
                        @foreach ([
                            'Sole Proprietorship', 'Partnership', 'Limited Liability Partnership',
                            'Private Limited Companies', 'Public Limited Companies', 'One-Person Companies',
                            'Section 8 Company', 'Joint-Venture Company', 'Non-Government Organization (NGO)'
                        ] as $employerType)
                            <option value="{{ $employerType }}" @selected(($data['employer_type'] ?? '') === $employerType)>{{ $employerType }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="form-label" for="website">Website</label>
                <div class="input-icon"><i class="bi bi-globe" aria-hidden="true"></i><input class="form-control" type="url" id="website" name="website" value="{{ $data['website'] ?? '' }}" placeholder="https://www.example.com" maxlength="255"></div>
            </div>
            <div class="field">
                <label class="form-label" for="company_name">Organisation Name <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-buildings" aria-hidden="true"></i><input class="form-control" id="company_name" name="company_name" value="{{ $data['company_name'] ?? '' }}" placeholder="Enter organisation name" maxlength="150" autocomplete="organization" required></div>
            </div>
            <div class="field">
                <label class="form-label" for="contact_name">Name of the Contact Person <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-person" aria-hidden="true"></i><input class="form-control" id="contact_name" name="contact_name" value="{{ $data['contact_name'] ?? '' }}" placeholder="Enter contact person name" maxlength="150" autocomplete="name" required></div>
            </div>
            <div class="field">
                <label class="form-label" for="phone">Contact Number <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-phone" aria-hidden="true"></i><input class="form-control" type="tel" id="phone" name="phone" value="{{ $data['phone'] ?? '' }}" pattern="[0-9]{10}" placeholder="10 digit mobile number" inputmode="numeric" autocomplete="tel-national" required></div>
            </div>
            <div class="field">
                <label class="form-label" for="pincode">Pincode <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <select class="form-select" id="pincode" name="pincode" required>
                        <option value="">Please select</option>
                        <option value="302017" @selected(($data['pincode'] ?? '302017') === '302017')>302017</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="form-label" for="locality">Locality <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-geo" aria-hidden="true"></i>
                    <select class="form-select" id="locality" name="locality" required>
                        <option value="">Please select locality</option>
                        @foreach (['Dantli', 'MREC Jaipur', 'Malviya Nagar (Jaipur)', 'Jagatpura'] as $locality)
                            <option value="{{ $locality }}" @selected(($data['locality'] ?? '') === $locality)>{{ $locality }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="form-label" for="city">City <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-buildings" aria-hidden="true"></i><input class="form-control" id="city" name="city" value="{{ $data['city'] ?? 'Jaipur' }}" placeholder="Enter city" maxlength="100" required></div>
            </div>
            <div class="field">
                <label class="form-label" for="email">Email ID (Any) <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-envelope" aria-hidden="true"></i><input class="form-control" type="email" id="email" name="email" value="{{ $data['email'] ?? '' }}" placeholder="Enter email address" maxlength="255" autocomplete="email" required></div>
            </div>
        </div>
    </div>

    <div class="emp-foot">
        <button type="submit" class="btn btn-primary emp-next">Save &amp; Continue <i class="bi bi-arrow-right"></i></button>
    </div>
</form>
