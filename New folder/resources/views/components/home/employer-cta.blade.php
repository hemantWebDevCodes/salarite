{{--
    Home section 6: employer call-to-action banner (dark gradient card, sits just above the footer).
    Style: resources/css/pages/home.css (.hm-cta)
--}}
<section class="hm-section hm-cta-sec" aria-labelledby="hmCtaTitle">
    <div class="hm-wrap">
        <div class="hm-cta">
            <div>
                <h2 id="hmCtaTitle">Hiring? Reach the right talent faster.</h2>
                <p>Register your company and connect with job seekers who fit your start-up or MSME.</p>
            </div>
            <img class="hm-cta-art" src="{{ asset('images/rocket.svg') }}" width="76" height="130" alt="">
            <div class="hm-cta-actions">
                <a class="hm-btn hm-btn--light" href="{{ route('employer.registration') }}">Register now <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                <a class="hm-btn hm-btn--ghost" href="{{ route('jobs.index') }}">Browse jobs</a>
            </div>
        </div>
    </div>
</section>
