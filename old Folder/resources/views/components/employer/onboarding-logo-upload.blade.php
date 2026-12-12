{{-- Step 3: logo, referral code, terms --}}
<form class="module emp-screen {{ !$submitted && $start === 3 ? 'show' : '' }}" data-step="3" action="{{ route('employer.save', 3) }}" method="post" enctype="multipart/form-data" novalidate>
    <div class="module-head">
        <span class="module-ic"><i class="bi bi-image" aria-hidden="true"></i></span>
        <div><h2>Company Logo</h2><p>Candidates see this on your job posts.</p></div>
    </div>

    <div class="emp-body">
        <div class="emp-alert" role="alert" hidden></div>

        <span class="form-label d-block">Logo <span class="text-danger">*</span></span>
        <div class="emp-upload emp-upload-logo {{ $logoUrl ? 'has-file' : '' }}" data-types="jpg,jpeg,png" data-saved="{{ $data['logo_name'] ?? '' }}">
            <label class="emp-drop">
                <input type="file" class="visually-hidden" name="logo" accept=".jpg,.jpeg,.png">
                <span class="emp-drop-ic"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                <strong>Drop your logo here, or <u>choose a file</u></strong>
                <small>JPG or PNG, max 2 MB</small>
            </label>
            <div class="emp-file">
                <span class="emp-thumb">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="">
                    @else
                        <i class="bi bi-image" aria-hidden="true"></i>
                    @endif
                </span>
                <span class="emp-file-text"><strong class="emp-file-name">{{ $data['logo_name'] ?? '' }}</strong><small class="emp-file-size">Uploaded</small></span>
                <button type="button" class="btn btn-sm btn-light text-danger emp-file-remove"><i class="bi bi-trash"></i> Remove</button>
            </div>
            <p class="emp-msg" aria-live="polite"></p>
        </div>

        <div class="field mt-3">
            <label class="form-label" for="referral_code">Have a referral code? <span class="text-muted fw-normal">(optional)</span></label>
            <div class="input-icon"><i class="bi bi-gift" aria-hidden="true"></i><input class="form-control" id="referral_code" name="referral_code" value="{{ $referral }}" placeholder="Enter code" maxlength="30" autocomplete="off" {{ $referralLocked ? 'readonly' : '' }}></div>
            @if ($referralLocked)
                <p class="emp-msg">Added from your invite link.</p>
            @endif
        </div>

        <div class="form-check emp-terms">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
            <label class="form-check-label" for="terms">I agree to the <a href="{{ $termsUrl }}" target="_blank" rel="noopener">terms and conditions</a>.</label>
        </div>
    </div>

    <div class="emp-foot">
        <button type="button" class="btn btn-prev emp-back"><i class="bi bi-arrow-left"></i> Back</button>
        <button type="submit" class="btn btn-primary emp-next"><i class="bi bi-rocket-takeoff"></i> Submit</button>
    </div>
</form>
