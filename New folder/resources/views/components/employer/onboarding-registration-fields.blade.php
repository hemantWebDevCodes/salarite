{{-- Step 2: GST or PAN registration --}}
@php
    $type = $data['reg_type'] ?? 'gst';
    $verified = !empty($gst['gst_number']);
@endphp
<form class="module emp-screen {{ !$submitted && $start === 2 ? 'show' : '' }}" data-step="2" action="{{ route('employer.save', 2) }}" method="post" enctype="multipart/form-data" novalidate>
    <div class="module-head">
        <span class="module-ic"><i class="bi bi-patch-check" aria-hidden="true"></i></span>
        <div><h2>Business Registration</h2><p>Select your registration type and add the required details.</p></div>
    </div>

    <div class="emp-body">
        <div class="emp-alert" role="alert" hidden></div>
        <fieldset class="emp-choices">
            <legend class="visually-hidden">Registration type</legend>
            <label class="emp-choice">
                <input type="radio" name="reg_type" value="gst" @checked($type === 'gst')>
                <span class="emp-choice-ic"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                <span><strong>I have GST</strong><small>Verify GST and provide business details</small></span>
                <i class="bi bi-check-circle-fill emp-choice-tick" aria-hidden="true"></i>
            </label>
            <label class="emp-choice">
                <input type="radio" name="reg_type" value="pan" @checked($type === 'pan')>
                <span class="emp-choice-ic"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                <span><strong>I have PAN</strong><small>Provide PAN and optional registration details</small></span>
                <i class="bi bi-check-circle-fill emp-choice-tick" aria-hidden="true"></i>
            </label>
        </fieldset>

        <div class="emp-panel {{ $type === 'gst' ? 'show' : '' }}" data-panel="gst">
            <div class="field">
                <label class="form-label" for="gst_number">GST Number <span class="text-danger">*</span></label>
                <div class="emp-gst-row">
                    <div class="input-icon"><i class="bi bi-receipt" aria-hidden="true"></i><input class="form-control" id="gst_number" name="gst_number" value="{{ $gst['gst_number'] ?? '' }}" maxlength="15" placeholder="Enter 15 character GST number" autocomplete="off" spellcheck="false" aria-describedby="gstMsg"></div>
                    <button type="button" class="btn btn-primary {{ $verified ? 'is-verified' : '' }}" id="verifyGst" data-url="{{ route('employer.verify-gst') }}" @disabled($verified)>
                        @if ($verified)<i class="bi bi-check-lg"></i> Verified @else Verify @endif
                    </button>
                </div>
                <p class="emp-msg" id="gstMsg" aria-live="polite">Enter your GST number and verify it to load the business details.</p>
            </div>
            <div class="emp-gst-details {{ $verified ? 'show' : '' }}" id="gstFields">
                <div class="field"><label class="form-label" for="legal_name">Legal Name <span class="text-danger">*</span></label><input class="form-control" id="legal_name" name="legal_name" value="{{ $gst['legal_name'] ?? ($data['legal_name'] ?? '') }}" placeholder="Legal name" required></div>
                <div class="field"><label class="form-label" for="trade_name">Trade Name</label><input class="form-control" id="trade_name" name="trade_name" value="{{ $gst['trade_name'] ?? ($data['trade_name'] ?? '') }}" placeholder="Trade name"></div>
                <div class="field"><label class="form-label" for="address_line1">Address Line 1 <span class="text-danger">*</span></label><input class="form-control" id="address_line1" name="address_line1" value="{{ $gst['address_line1'] ?? ($data['address_line1'] ?? '') }}" placeholder="Building, street, area" required></div>
                <div class="field"><label class="form-label" for="address_line2">Address Line 2</label><input class="form-control" id="address_line2" name="address_line2" value="{{ $gst['address_line2'] ?? ($data['address_line2'] ?? '') }}" placeholder="Landmark, locality, city"></div>
            </div>
        </div>

        <div class="emp-panel {{ $type === 'pan' ? 'show' : '' }}" data-panel="pan">
            <div class="emp-pan-fields">
                <div class="field"><label class="form-label" for="pan_number">PAN <span class="text-danger">*</span></label><input class="form-control" id="pan_number" name="pan_number" value="{{ $data['pan_number'] ?? '' }}" maxlength="10" placeholder="ABCDE1234F" autocomplete="off" required></div>
                <div class="field"><label class="form-label" for="tan_number">TAN <span class="text-muted fw-normal">(Optional)</span></label><input class="form-control" id="tan_number" name="tan_number" value="{{ $data['tan_number'] ?? '' }}" maxlength="10" placeholder="Enter TAN number"></div>
                <div class="field"><label class="form-label" for="udyog_aadhar">Udyog Aadhar <span class="text-muted fw-normal">(Optional)</span></label><input class="form-control" id="udyog_aadhar" name="udyog_aadhar" value="{{ $data['udyog_aadhar'] ?? '' }}" maxlength="30" placeholder="Enter Udyog Aadhar"></div>
                <div class="emp-pan-upload-field">
                    <span class="form-label d-block">Upload PAN card <span class="text-danger">*</span></span>
                    <div class="emp-upload emp-upload-pan {{ !empty($data['pan_document_path']) ? 'has-file' : '' }}" data-types="pdf,jpg,jpeg,png" data-saved="{{ $data['pan_document_name'] ?? '' }}">
                        <label class="emp-drop">
                            <input type="file" class="visually-hidden" name="pan_document" accept=".pdf,.jpg,.jpeg,.png">
                            <span class="emp-drop-ic"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                            <span class="emp-drop-text"><strong>Drop your PAN card here, or <u>choose a file</u></strong>
                            <small>PDF, JPG or PNG, max 2 MB</small></span>
                        </label>
                        <div class="emp-file">
                            <span class="emp-thumb"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
                            <span class="emp-file-text"><strong class="emp-file-name">{{ $data['pan_document_name'] ?? '' }}</strong><small class="emp-file-size">Uploaded</small></span>
                            <button type="button" class="btn btn-sm btn-light text-danger emp-file-remove"><i class="bi bi-trash"></i> Remove</button>
                        </div>
                        <p class="emp-msg" aria-live="polite"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="emp-foot">
        <button type="button" class="btn btn-prev emp-back"><i class="bi bi-arrow-left"></i> Back</button>
        <button type="submit" class="btn btn-primary emp-next">Save &amp; Continue <i class="bi bi-arrow-right"></i></button>
    </div>
</form>
