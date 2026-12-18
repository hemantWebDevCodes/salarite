{{-- Opens after the rocket launch (see "Finish" in profile-wizard.js) --}}
<button type="button" id="finishOpen" data-bs-toggle="modal" data-bs-target="#modal-finish" hidden></button>
<div class="modal fade modal-finish" id="modal-finish" tabindex="-1" aria-labelledby="finishTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="finish-top">
                <span class="spark s1"></span><span class="spark s2"></span><span class="spark s3"></span><span class="spark s4"></span><span class="spark s5"></span>
                <img src="{{ asset('images/rocket.svg') }}" width="76" height="130" alt="">
            </div>
            <div class="modal-body text-center">
                <h2 id="finishTitle">Congratulations<span id="finishName"></span>!</h2>
                <p class="finish-thanks">Thank you for completing your profile.</p>
                <p class="finish-sub">Your next opportunity is waiting. Start exploring jobs in start-ups and MSMEs.</p>
                <span class="finish-score"><i class="bi bi-patch-check"></i> Profile strength <strong id="finishScore">0%</strong></span>
                <a href="{{ $jobsUrl }}" class="btn btn-primary btn-lg w-100 btn-dream" id="dreamJobBtn">Find your Dream Job <i class="bi bi-arrow-right"></i></a>
                <button type="button" class="btn btn-link finish-later" data-bs-dismiss="modal">Add more details</button>
            </div>
        </div>
    </div>
</div>
