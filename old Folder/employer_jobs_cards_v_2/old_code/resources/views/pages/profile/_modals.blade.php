{{-- Certificates --}}
<div class="modal fade" id="modal-certificates" tabindex="-1" aria-hidden="true" data-section="certificates" data-save="{{ route('profile.section', 'certificates') }}">
    <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-patch-check"></i> Certificates</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <p class="text-muted">Press Enter to add each certificate.</p>
            <div class="tag-input"><input type="hidden" name="certifications" value="{{ $v('certifications') }}"><input type="text" class="tag-text" aria-label="Certificates" placeholder="e.g. AWS Cloud Practitioner"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-prev" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary btn-save-section">Save</button></div>
    </div></div>
</div>
