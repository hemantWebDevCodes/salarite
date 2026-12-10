<section class="step-panel active" data-step="1">
    <div class="form-layout">
        <div class="form-main">
            <div class="form-card-heading">
                <div class="heading-icon"><i class="bi bi-person-vcard"></i></div>
                <div><h2>Personal Details</h2><p>Fill your basic information.</p></div>
            </div>

            {{-- Resume autofill --}}
            <div class="resume-drop" id="resumeDrop" data-url="{{ route('profile.parse-resume') }}">
                <div class="drop-icon"><i class="bi bi-magic"></i></div>
                <div class="drop-text">
                    <strong>Save time: autofill from your resume</strong>
                    <span>Upload a PDF or DOCX (max 2 MB). We fill what we can find, you review and correct.</span>
                </div>
                <label for="resume" class="btn btn-primary btn-sm mb-0" id="resumeBtn"><i class="bi bi-upload me-1"></i>Upload resume</label>
                <input type="file" id="resume" name="resume" accept=".pdf,.docx" hidden>
            </div>
            <div class="resume-info d-none" id="resumeInfo">
                <span><i class="bi bi-file-earmark-text me-2"></i><span class="file-name"></span></span>
                <button type="button" class="btn btn-sm btn-light text-danger" id="resumeRemove">Remove file</button>
            </div>
            <div id="autofillStatus" class="mb-3" aria-live="polite"></div>

            <div class="mb-4">
                <label class="form-label d-block">Work Status <span class="text-danger">*</span></label>
                <div class="pill-group">
                    <label class="pill"><input type="radio" name="work_status" value="fresher" {{ old('work_status') === 'fresher' ? 'checked' : '' }}> <i class="bi bi-mortarboard"></i> Fresher</label>
                    <label class="pill"><input type="radio" name="work_status" value="experienced" {{ old('work_status', 'experienced') === 'experienced' ? 'checked' : '' }}> <i class="bi bi-briefcase"></i> Experienced</label>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label>
                    <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="Enter your full name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                    <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">Phone <span class="text-danger">*</span></label>
                    <input class="form-control" type="tel" id="phone" name="phone" value="{{ old('phone') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit mobile number" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="whatsapp">WhatsApp number</label>
                    <input class="form-control" type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit WhatsApp number">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="dob">Date of birth <span class="text-danger">*</span></label>
                    <input class="form-control" type="date" id="dob" name="dob" value="{{ old('dob') }}" max="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="">Please select</option>
                        @foreach (['Male', 'Female', 'Other'] as $g)
                            <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="marital_status">Marital status</label>
                    <select class="form-select" id="marital_status" name="marital_status">
                        <option value="">Please select</option>
                        @foreach (['Single', 'Married', 'Divorced', 'Widowed'] as $s)
                            <option value="{{ $s }}" @selected(old('marital_status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="about">About</label>
                    <textarea class="form-control" id="about" name="about" rows="3" placeholder="Write a short introduction about yourself">{{ old('about') }}</textarea>
                </div>
            </div>

            <h5 class="sub-heading">Permanent Address</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="address_line1">Address line 1 <span class="text-danger">*</span></label>
                    <input class="form-control" id="address_line1" name="address_line1" value="{{ old('address_line1') }}" placeholder="House no, street" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="address_line2">Address line 2</label>
                    <input class="form-control" id="address_line2" name="address_line2" value="{{ old('address_line2') }}" placeholder="Area, landmark">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="pincode">Pincode <span class="text-danger">*</span></label>
                    <input class="form-control" id="pincode" name="pincode" value="{{ old('pincode') }}" pattern="[0-9]{6}" maxlength="6" placeholder="6 digit pincode" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="state">State <span class="text-danger">*</span></label>
                    <input class="form-control" id="state" name="state" value="{{ old('state') }}" placeholder="State" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="city">City <span class="text-danger">*</span></label>
                    <input class="form-control" id="city" name="city" value="{{ old('city') }}" placeholder="City" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="linkedin">LinkedIn profile</label>
                    <input class="form-control" type="url" id="linkedin" name="linkedin" value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/your-profile">
                </div>
            </div>
        </div>

        @include('pages.profile._aside', ['icon' => 'bi-person-vcard', 'tip' => 'Keep your contact details up to date so recruiters can reach you quickly.'])
    </div>

    <div class="form-actions">
        <span></span>
        <button type="button" class="btn btn-primary btn-next">Proceed to Next Step <i class="bi bi-arrow-right ms-2"></i></button>
    </div>
</section>
