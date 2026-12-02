{{-- Step 2: GST or PAN --}}
@php
    $type = $data['reg_type'] ?? 'gst';
    $verified = !empty($gst);
@endphp
<form class="module emp-screen {{ !$submitted && $start === 2 ? 'show' : '' }}" data-step="2" action="{{ route('employer.save', 2) }}" method="post" enctype="multipart/form-data" novalidate>
    <div class="module-head">
        <span class="module-ic"><i class="bi bi-patch-check" aria-hidden="true"></i></span>
        <div><h2>Registration</h2><p>Verify your company with GST or PAN.</p></div>
    </div>

    <div class="emp-body">
        <div class="emp-alert" role="alert" hidden></div>

        <fieldset class="emp-choices">
            <legend class="visually-hidden">Registration type</legend>
            <label class="emp-choice">
                <input type="radio" name="reg_type" value="gst" @checked($type === 'gst')>
                <span class="emp-choice-ic"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                <span><strong>I have GST</strong><small>Company details fill automatically</small></span>
                <i class="bi bi-check-circle-fill emp-choice-tick" aria-hidden="true"></i>
            </label>
            <label class="emp-choice">
                <input type="radio" name="reg_type" value="pan" @checked($type === 'pan')>
                <span class="emp-choice-ic"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                <span><strong>I have PAN</strong><small>Upload your PAN card</small></span>
                <i class="bi bi-check-circle-fill emp-choice-tick" aria-hidden="true"></i>
            </label>
        </fieldset>

        {{-- GST --}}
        <div class="emp-panel {{ $type === 'gst' ? 'show' : '' }}" data-panel="gst">
            <div class="field">
                <label class="form-label" for="gst_number">GST number <span class="text-danger">*</span></label>
                <div class="emp-gst-row">
                    <div class="input-icon"><i class="bi bi-receipt" aria-hidden="true"></i><input class="form-control" id="gst_number" name="gst_number" value="{{ $gst['gst_number'] ?? '' }}" maxlength="15" placeholder="e.g. 08ABCDE1234F1Z5" autocomplete="off" spellcheck="false" aria-describedby="gstMsg"></div>
                    <button type="button" class="btn btn-primary {{ $verified ? 'is-verified' : '' }}" id="verifyGst" data-url="{{ route('employer.verify-gst') }}" @disabled($verified)>
                        @if ($verified)
                            <i class="bi bi-check-lg"></i> Verified
                        @else
                            Verify
                        @endif
                    </button>
                </div>
                <p class="emp-msg" id="gstMsg" aria-live="polite">15 characters, as printed on your GST certificate.</p>
            </div>

            <div class="emp-verified {{ $verified ? 'show' : '' }}" id="gstResult">
                <div class="emp-verified-head">
                    <span><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Details from GST</span>
                    <button type="button" class="btn btn-link" id="gstChange">Change number</button>
                </div>
                <dl>
                    <div><dt>Legal name</dt><dd data-gst="legal_name">{{ $gst['legal_name'] ?? '' }}</dd></div>
                    <div><dt>Trade name</dt><dd data-gst="trade_name">{{ $gst['trade_name'] ?? '' }}</dd></div>
                    <div><dt>Address line 1</dt><dd data-gst="address_line1">{{ $gst['address_line1'] ?? '' }}</dd></div>
                    <div><dt>Address line 2</dt><dd data-gst="address_line2">{{ $gst['address_line2'] ?? '' }}</dd></div>
                </dl>
            </div>
        </div>

        {{-- PAN --}}
        <div class="emp-panel {{ $type === 'pan' ? 'show' : '' }}" data-panel="pan">
            <span class="form-label d-block">PAN card <span class="text-danger">*</span></span>
            <div class="emp-upload {{ !empty($data['pan_name']) ? 'has-file' : '' }}" data-types="jpg,jpeg,png,pdf" data-saved="{{ $data['pan_name'] ?? '' }}">
                <label class="emp-drop">
                    <input type="file" class="visually-hidden" name="pan_file" accept=".jpg,.jpeg,.png,.pdf">
                    <span class="emp-drop-ic"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                    <strong>Drop your PAN card here, or <u>choose a file</u></strong>
                    <small>JPG, PNG or PDF, max 2 MB</small>
                </label>
                <div class="emp-file">
                    <span class="emp-thumb"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
                    <span class="emp-file-text"><strong class="emp-file-name">{{ $data['pan_name'] ?? '' }}</strong><small class="emp-file-size">Uploaded</small></span>
                    <button type="button" class="btn btn-sm btn-light text-danger emp-file-remove"><i class="bi bi-trash"></i> Remove</button>
                </div>
                <p class="emp-msg" aria-live="polite"></p>
            </div>
        </div>
    </div>

    <div class="emp-foot">
        <button type="button" class="btn btn-prev emp-back"><i class="bi bi-arrow-left"></i> Back</button>
        <button type="submit" class="btn btn-primary emp-next">Save &amp; Continue <i class="bi bi-arrow-right"></i></button>
    </div>
</form>
