{{-- "We are hiring" banner, included inside job-categories. Style: css/pages/home.css (.hm-hire) --}}
        <div class="hm-hire">
            <img class="hm-hire-art" src="{{ asset('images/home/hiring-megaphone.svg') }}" alt="" aria-hidden="true" loading="lazy">
            <h2 class="hm-hire-title" id="hmHireTitle"><small>We are</small> Hiring</h2>
            <p class="hm-hire-text">Let’s <strong>Work</strong> Together<br>&amp; <strong>Explore</strong> Opportunities</p>
            <a class="btn btn-primary hm-hire-btn" href="{{ route('jobs.index') }}"><i class="bi bi-check-circle" aria-hidden="true"></i> Apply now</a>
            <img class="hm-hire-art hm-hire-art--end" src="{{ asset('images/home/hiring-interview.svg') }}" alt="" aria-hidden="true" loading="lazy">
        </div>
