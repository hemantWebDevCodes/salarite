@include('pages.profile._finish')

{{-- Asks before the work status is changed --}}
<button type="button" id="wsOpen" data-bs-toggle="modal" data-bs-target="#modal-ws" hidden></button>
<div class="modal fade" id="modal-ws" tabindex="-1" aria-labelledby="wsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm-confirm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="ws-ic"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span>
                <h5 id="wsTitle">Change work status?</h5>
                <p>Are you sure you want to change your work status to <strong id="wsNew">Fresher</strong>? The employment details you entered for <strong id="wsOld">Experience</strong> will be cleared. Your personal details, skills and education stay as they are.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-prev" data-bs-dismiss="modal">No, keep it</button>
                    <button type="button" class="btn btn-primary" id="wsConfirm">Yes, change</button>
                </div>
            </div>
        </div>
    </div>
</div>
