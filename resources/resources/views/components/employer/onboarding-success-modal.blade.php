{{-- Thank you popup, opens after Submit --}}
<button type="button" id="empDoneOpen" data-bs-toggle="modal" data-bs-target="#modal-employer-done" hidden></button>
<div class="modal fade emp-modal" id="modal-employer-done" tabindex="-1" aria-labelledby="empDoneTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <span class="emp-tick"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                <h2 id="empDoneTitle">Thank you!</h2>
                <p><strong id="empDoneName">Your company</strong>, your details have been submitted.</p>
                <a href="{{ $dashboardUrl }}" class="btn btn-primary w-100 js-dashboard">Go to Dashboard <i class="bi bi-arrow-right"></i></a>
                <button type="button" class="btn btn-prev w-100 mt-2 js-edit-back" data-bs-dismiss="modal"><i class="bi bi-arrow-left"></i> Back</button>
            </div>
        </div>
    </div>
</div>
