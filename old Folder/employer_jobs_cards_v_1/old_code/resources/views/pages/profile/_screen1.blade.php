@php
    // WhatsApp: "same as phone" is ticked when nothing else was saved or both numbers match
    $waSame = $v('whatsapp_same') !== '' ? (bool) $v('whatsapp_same') : ($v('whatsapp') === '' || $v('whatsapp') === $v('phone'));
@endphp
<section class="screen" id="s1" data-save="{{ route('profile.quick', 1) }}">
    <div class="screen-body">
        {{-- Resume remains at the beginning for resume parsing/autofill --}}
        <div class="resume-drop module" id="resumeDrop" data-url="{{ route('profile.parse-resume') }}">
            <div class="drop-icon"><i class="bi bi-magic"></i></div>
            <div class="drop-text"><strong>Save time: autofill from your resume</strong><span>Upload a PDF or DOCX (max 2 MB). We will fill the details we can find.</span></div>
            <label for="resume" class="btn btn-primary btn-sm mb-0" id="resumeBtn"><i class="bi bi-upload me-1"></i>Upload resume</label>
            <input type="file" id="resume" name="resume" accept=".pdf,.docx" hidden>
        </div>
        <div class="resume-info d-none" id="resumeInfo"><span><i class="bi bi-file-earmark-text me-2"></i><span class="file-name"></span></span><button type="button" class="btn btn-sm btn-light text-danger" id="resumeRemove">Remove file</button></div>
        <div id="autofillStatus" aria-live="polite"></div>

        <div class="pair-row">
        <div class="module">
            <div class="module-head"><span class="module-ic"><i class="bi bi-person-badge"></i></span><div><h2>Personal Information</h2><p>Share your basic details so recruiters can connect with you.</p></div></div>
            <div class="row g-3">
                <div class="col-md-6 field"><label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label><input class="form-control" id="full_name" name="full_name" value="{{ $v('full_name') }}" placeholder="Your full name" required></div>
                <div class="col-md-6 field"><label class="form-label" for="email">Email address <span class="text-danger">*</span></label><input class="form-control" type="email" id="email" name="email" value="{{ $v('email') }}" placeholder="name@example.com" required></div>
                <div class="col-md-6 field"><label class="form-label" for="phone">Phone number <span class="text-danger">*</span></label><input class="form-control" type="tel" id="phone" name="phone" value="{{ $v('phone') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit mobile number" required></div>
                <div class="col-md-6 field whatsapp-field">
                    <label class="form-label" for="whatsapp">WhatsApp number</label>
                    <input class="form-control" type="tel" id="whatsapp" name="whatsapp" value="{{ $v('whatsapp') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit WhatsApp number">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="whatsapp_same" name="whatsapp_same" value="1" @checked($waSame)>
                        <label class="form-check-label" for="whatsapp_same">Same as my phone number</label>
                    </div>
                </div>
                <div class="col-md-4 field"><label class="form-label" for="dob">Date of birth</label><input class="form-control" type="date" id="dob" name="dob" value="{{ $v('dob') }}" max="{{ date('Y-m-d') }}"></div>
                <div class="col-md-4 field"><label class="form-label" for="gender">Gender</label><select class="form-select" id="gender" name="gender"><option value="">Please select</option>@foreach (['Male','Female','Other'] as $g)<option value="{{ $g }}" @selected($v('gender') === $g)>{{ $g }}</option>@endforeach</select></div>
                <div class="col-md-4 field"><label class="form-label" for="marital_status">Marital status</label><select class="form-select" id="marital_status" name="marital_status"><option value="">Please select</option>@foreach (['Single','Married','Divorced','Widowed'] as $m)<option value="{{ $m }}" @selected($v('marital_status') === $m)>{{ $m }}</option>@endforeach</select></div>
                <div class="col-md-6 field"><label class="form-label" for="linkedin">LinkedIn profile</label><input class="form-control" type="url" id="linkedin" name="linkedin" value="{{ $v('linkedin') }}" placeholder="https://linkedin.com/in/your-profile"></div>
                <div class="col-md-6 field"><label class="form-label" for="github">GitHub profile</label><input class="form-control" type="url" id="github" name="github" value="{{ $v('github') }}" placeholder="https://github.com/your-username"></div>
                <div class="col-12 field"><label class="form-label" for="about">About</label><textarea class="form-control" id="about" name="about" rows="3" maxlength="1000" placeholder="Write a short introduction about yourself">{{ $v('about') }}</textarea></div>
            </div>
        </div>
        <div class="module">
            <div class="module-head"><span class="module-ic"><i class="bi bi-geo-alt"></i></span><div><h2>Permanent Address</h2><p>Your current residential address.</p></div></div>
            <div class="row g-3">
                <div class="col-md-6 field"><label class="form-label" for="address_line1">Address line 1</label><input class="form-control" id="address_line1" name="address_line1" value="{{ $v('address_line1') }}" placeholder="House / flat, street"></div>
                <div class="col-md-6 field"><label class="form-label" for="address_line2">Address line 2</label><input class="form-control" id="address_line2" name="address_line2" value="{{ $v('address_line2') }}" placeholder="Area / landmark"></div>
                <div class="col-md-4 field"><label class="form-label" for="pincode">Pincode</label><input class="form-control" id="pincode" name="pincode" value="{{ $v('pincode') }}" pattern="[0-9]{6}" maxlength="6" placeholder="6 digit pincode"></div>
                <div class="col-md-4 field"><label class="form-label" for="state">State</label><input class="form-control" id="state" name="state" value="{{ $v('state') }}" placeholder="State"></div>
                <div class="col-md-4 field"><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" value="{{ $v('city') }}" placeholder="City"></div>
                <div class="col-md-6 field"><label class="form-label" for="address_current_location">Current location</label><input class="form-control" id="address_current_location" name="address_current_location" value="{{ $v('current_location') }}" placeholder="City, state"></div>
            </div>
        </div>
        </div>{{-- /pair-row --}}
    </div>
</section>