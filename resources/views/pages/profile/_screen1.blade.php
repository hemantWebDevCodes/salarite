<section class="screen" id="s1" data-save="{{ route('profile.quick', 1) }}">
    <div class="screen-body">
        {{-- Resume autofill --}}
        <div class="resume-drop module" id="resumeDrop" data-url="{{ route('profile.parse-resume') }}">
            <div class="drop-icon"><i class="bi bi-magic"></i></div>
            <div class="drop-text">
                <strong>Skip typing: upload your resume</strong>
                <span>PDF or DOCX, max 2 MB. We fill your details, you just check them.</span>
            </div>
            <label for="resume" class="btn btn-primary btn-sm mb-0" id="resumeBtn"><i class="bi bi-upload me-1"></i>Upload resume</label>
            <input type="file" id="resume" name="resume" accept=".pdf,.docx" hidden>
        </div>
        <div class="resume-info d-none" id="resumeInfo">
            <span><i class="bi bi-file-earmark-text me-2"></i><span class="file-name"></span></span>
            <button type="button" class="btn btn-sm btn-light text-danger" id="resumeRemove">Remove file</button>
        </div>
        <div id="autofillStatus" aria-live="polite"></div>

        <div class="module">
            <div class="module-head">
                <span class="module-ic"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                <div><h2>Personal details</h2><p>Recruiters use these to contact you.</p></div>
            </div>
        <div class="row g-3">
            <div class="col-md-6 field">
                <label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-person" aria-hidden="true"></i><input class="form-control" id="full_name" name="full_name" value="{{ $v('full_name') }}" placeholder="Your name" autocomplete="name" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="phone">Mobile number <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-phone" aria-hidden="true"></i><input class="form-control" type="tel" id="phone" name="phone" value="{{ $v('phone') }}" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit number" autocomplete="tel-national" inputmode="numeric" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-envelope" aria-hidden="true"></i><input class="form-control" type="email" id="email" name="email" value="{{ $v('email') }}" placeholder="Email address" autocomplete="email" required></div>
            </div>
            <div class="col-md-6 field">
                <label class="form-label" for="city">Current city <span class="text-danger">*</span></label>
                <div class="input-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i><input class="form-control" id="city" name="city" value="{{ $v('city') }}" placeholder="e.g. Jaipur" autocomplete="address-level2" required></div>
            </div>
        </div>
        </div>
    </div>
</section>
