{{--
    Home section 4: "Latest openings" - 4 job cards (same openings as salarite.com home page).
    Replace $jobs with a query, e.g. Job::latest()->take(4)->get().
    Style: resources/css/pages/home.css (.hm-jobs-sec, .hm-job)
--}}
@php
    // [title, company or industry, type, location, salary, icon, colour class]
    $jobs = [
        ['Accountant',                   'Js Financial Services', 'Full Time', 'Jaipur',  '₹2L – 5L / year', 'bi-calculator',   'is-green'],
        ['Business Development Executive', 'Hiring via Salarite',   'Full Time', 'Jaipur',  '₹2L – 4L / year', 'bi-graph-up-arrow', 'is-violet'],
        ['Field Sales Executive',        'Hiring via Salarite',   'Full Time', 'Jaipur',  '₹1L – 5L / year', 'bi-briefcase-fill', 'is-blue'],
        ['Marketing Manager',            'Education',             'Full Time', 'Ranchi',  '₹1L – 3L / year', 'bi-megaphone-fill', 'is-pink'],
    ];
@endphp
<section class="hm-section hm-jobs-sec" aria-labelledby="hmJobsTitle">
    <div class="hm-wrap">
        <header class="hm-head hm-head--row">
            <div>
                <p class="hm-badge"><span>Latest Openings</span></p>
                <h2 class="hm-title" id="hmJobsTitle">Fresh jobs from <em>growing teams</em></h2>
            </div>
            <a class="hm-link" href="{{ route('jobs.index') }}">View more jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </header>

        <div class="hm-jobs">
            @foreach ($jobs as [$title, $company, $type, $place, $salary, $icon, $tone])
                <article class="hm-job">
                    <span class="hm-ic {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                    <div class="hm-job-body">
                        <h3><a class="hm-job-link" href="{{ route('jobs.index', ['q' => $title]) }}">{{ $title }}</a></h3>
                        <p>{{ $company }}</p>
                    </div>
                    <ul class="hm-job-meta">
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $place }}</li>
                        <li><i class="bi bi-clock" aria-hidden="true"></i>{{ $type }}</li>
                        <li><i class="bi bi-cash-stack" aria-hidden="true"></i>{{ $salary }}</li>
                    </ul>
                    <span class="hm-job-apply">Apply <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </article>
            @endforeach
        </div>
    </div>
</section>
