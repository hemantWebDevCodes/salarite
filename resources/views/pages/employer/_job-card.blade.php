@php
    // Apne job pages ke link yahan daaliye ($job['id'] ke saath)
    $viewUrl = '#';
    $applicationsUrl = '#';
    $editUrl = '#';
    $duplicateUrl = '#';
    $repostUrl = '#';
    $closeUrl = '#';

    $status = $job['status'];
    $isDraft = $status === 'draft';
    $isLive = $status === 'live';
    $isExpired = $status === 'expired';
    $count = (int) $job['applications'];

    // optional numbers: the card hides them when your data does not have them
    $views = $job['views'] ?? null;
    $daysLeft = $job['days_left'] ?? null;
    $isNew = ! empty($job['is_new']);

    // "1,00,000 - 3,00,000"  ->  "₹1,00,000 – ₹3,00,000"
    $salary = trim((string) $job['salary']) !== '' ? '₹'.str_replace(' - ', ' – ₹', $job['salary']) : null;

    // first 3 skills, the rest become "+N"
    $skills = array_values($job['skills']);
    $shownSkills = array_slice($skills, 0, 3);
    $moreSkills = max(0, count($skills) - 3);

    $statusText = ['live' => 'Live', 'expired' => 'Expired', 'draft' => 'Draft'][$status] ?? ucfirst($status);

    // closing soon = 7 days or less
    $closingSoon = $isLive && $daysLeft !== null && $daysLeft <= 7;
    $daysPercent = $daysLeft !== null ? max(6, min(100, round($daysLeft / 30 * 100))) : 0;
@endphp
<article class="module emp-job is-{{ $status }}" style="--i: {{ $i ?? 0 }}">
    <header class="emp-job-head">
        <span class="emp-job-logo">
            @if ($account['logo_url'])
                <img src="{{ $account['logo_url'] }}" alt="">
            @else
                <img class="is-default" src="{{ asset('images/company-default-'.(((int) ($job['id'] ?? 0)) % 6 + 1).'.svg') }}" alt="">
            @endif
        </span>
        <div class="emp-job-title">
            <h2>
                <a href="{{ $isDraft ? $editUrl : $viewUrl }}">{{ $job['title'] }}</a>
                @if ($isNew)
                    <span class="emp-new">New</span>
                @endif
            </h2>
            <p class="emp-job-company">{{ $account['company_name'] }}</p>
        </div>
        <span class="emp-job-time">{{ $job['posted'] }}</span>
    </header>

    <ul class="emp-tags" aria-label="Job details">
        <li class="emp-tag status {{ $status }}">{{ $statusText }}</li>
        <li class="emp-tag type">{{ $job['job_type'] }}</li>
        <li class="emp-tag exp">{{ $job['experience'] }}</li>
    </ul>

    <div class="emp-info">
        <p class="emp-info-row">
            <span class="emp-info-ic"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
            <span>{{ $job['location'] !== '' ? $job['location'] : 'Location not added' }}</span>
        </p>
        <p class="emp-info-row">
            <span class="emp-info-ic"><i class="bi bi-currency-rupee" aria-hidden="true"></i></span>
            <span>{{ $salary ?? 'Salary not added' }}@if ($salary) <small>/ year</small>@endif</span>
        </p>

        @if (count($skills) > 0)
            <ul class="emp-skills" aria-label="Skills">
                @foreach ($shownSkills as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
                @if ($moreSkills > 0)
                    <li class="more">+{{ $moreSkills }}</li>
                @endif
            </ul>
        @endif

        <div class="emp-metrics">
            <div class="emp-metric">
                <span>Openings</span>
                <strong>{{ $job['vacancies'] }}</strong>
            </div>
            @if ($views !== null)
                <div class="emp-metric">
                    <span>Views</span>
                    <strong>{{ number_format($views) }}</strong>
                </div>
            @endif
            @if (! $isDraft)
                <div class="emp-metric">
                    <span>Applicants</span>
                    @if ($count > 0)
                        <strong class="emp-people">
                            <span class="emp-avatars" aria-hidden="true">
                                @for ($a = 0; $a < min(3, $count); $a++)
                                    <i class="av{{ $a + 1 }}"><span class="bi bi-person-fill"></span></i>
                                @endfor
                            </span>
                            {{ $count }}
                        </strong>
                    @else
                        <strong class="emp-none">None yet</strong>
                    @endif
                </div>
            @endif
        </div>

        @if ($isLive && $daysLeft !== null)
            <div class="emp-closing {{ $closingSoon ? 'soon' : '' }}">
                <span><i class="bi bi-hourglass-split" aria-hidden="true"></i> {{ $daysLeft === 0 ? 'Closes today' : 'Closes in '.$daysLeft.($daysLeft === 1 ? ' day' : ' days') }}</span>
                <div class="emp-bar" role="img" aria-label="{{ $daysLeft }} days left"><i style="width: {{ $daysPercent }}%"></i></div>
            </div>
        @endif
    </div>

    <footer class="emp-job-foot">
        <div class="dropdown dropup">
            <button class="emp-icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions for {{ $job['title'] }}">
                <i class="bi bi-three-dots" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu emp-actions-list">
                @if ($isDraft)
                    <li><a class="dropdown-item" href="{{ $editUrl }}"><i class="bi bi-pencil-square" aria-hidden="true"></i> Continue editing</a></li>
                    <li><a class="dropdown-item" href="{{ $duplicateUrl }}"><i class="bi bi-files" aria-hidden="true"></i> Duplicate</a></li>
                @else
                    <li><a class="dropdown-item" href="{{ $viewUrl }}"><i class="bi bi-eye" aria-hidden="true"></i> View details</a></li>
                    @if ($isExpired)
                        <li><a class="dropdown-item" href="{{ $repostUrl }}"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Repost job</a></li>
                    @else
                        <li><a class="dropdown-item" href="{{ $editUrl }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit job</a></li>
                    @endif
                    <li><a class="dropdown-item" href="{{ $duplicateUrl }}"><i class="bi bi-files" aria-hidden="true"></i> Duplicate</a></li>
                    <li><button class="dropdown-item js-copy-link" type="button" data-url="{{ $viewUrl }}"><i class="bi bi-link-45deg" aria-hidden="true"></i> <span>Copy job link</span></button></li>
                    @if ($isLive)
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item danger" href="{{ $closeUrl }}"><i class="bi bi-x-circle" aria-hidden="true"></i> Close job</a></li>
                    @endif
                @endif
            </ul>
        </div>

        @if ($isDraft)
            <a class="btn emp-cta" href="{{ $editUrl }}"><i class="bi bi-pencil-square" aria-hidden="true"></i> Continue editing <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        @elseif ($count > 0)
            <a class="btn emp-cta" href="{{ $applicationsUrl }}"><i class="bi bi-people" aria-hidden="true"></i> View Applications <span class="emp-cta-count">{{ $count }}</span></a>
        @else
            <a class="btn emp-cta" href="{{ $viewUrl }}"><i class="bi bi-eye" aria-hidden="true"></i> View Details <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        @endif
    </footer>
</article>
