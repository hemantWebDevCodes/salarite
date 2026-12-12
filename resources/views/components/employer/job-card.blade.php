@php
    // Job detail page ("View Details"). Baaki links apne pages ke hisab se daaliye ($job['id'] ke saath)
    $viewUrl = route('employer.jobs.show', $job['id']);
    $editUrl = '#';
    $responsesUrl = route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'all']);
    $leadsUrl = route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'relevant']);
    $duplicateUrl = '#';
    $hideUrl = '#';

    $status = $job['status'];
    $isDraft = $status === 'draft';
    $labels = ['active' => 'Activated', 'inactive' => 'Not Active', 'review' => 'Under Review', 'rejected' => 'Rejected', 'hidden' => 'Hidden', 'draft' => 'Draft'];

    // "₹30000 - ₹50000 per month"
    $salary = '₹'.$job['salary_min'].' - ₹'.$job['salary_max'].' per month';
    // tags under the salary: experience, education, english, job type (jo bhi job me ho)
    $tags = array_filter([$job['experience'], $job['education'], $job['english'], $job['job_type']]);

    // Posted + Valid till
    $postedOn = date('jS M y', strtotime($job['posted_at']));
    $validRaw = $job['valid_till'] ?? null;
    $validOn = $validRaw ? date('jS M y', strtotime($validRaw)) : null;
    $daysLeft = $validRaw ? (int) floor((strtotime($validRaw) - strtotime(date('Y-m-d'))) / 86400) : null;
    if ($daysLeft === null) {
        $leftText = '';
        $leftClass = '';
    } elseif ($daysLeft < 0) {
        $leftText = 'Expired';
        $leftClass = 'is-expired';
    } elseif ($daysLeft === 0) {
        $leftText = 'Expires today';
        $leftClass = 'is-soon';
    } else {
        $leftText = $daysLeft.' '.($daysLeft === 1 ? 'day' : 'days').' left';
        $leftClass = $daysLeft <= 7 ? 'is-soon' : 'is-ok';
    }
@endphp
<article class="emp-listing jc is-{{ $status }}" style="--i: {{ $i ?? 0 }}">
    <div class="jc-head">
        <span class="jc-logo" aria-hidden="true">{{ mb_strtoupper(mb_substr($job['title'], 0, 1)) }}</span>
        <div class="jc-title">
            <div class="jc-title-row">
                <h2><a href="{{ $isDraft ? $editUrl : $viewUrl }}">{{ $job['title'] }}</a></h2>
                <span class="jc-badge {{ $status }}"><i aria-hidden="true"></i>{{ $labels[$status] ?? ucfirst($status) }}</span>
            </div>
            <p class="jc-sub">
                <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $job['location'] }}</span>
                <span><i class="bi bi-telephone" aria-hidden="true"></i>{{ $job['phone'] }}</span>
                <span class="jc-posted-meta"><i class="bi bi-calendar3" aria-hidden="true"></i>Posted {{ $postedOn }}</span>
            </p>
        </div>

        {{-- View Details + Edit Job + menu. Mobile par sirf icons dikhte hain --}}
        <div class="jc-actions">
            <a class="jc-view" href="{{ $viewUrl }}" title="View Details" aria-label="View details of {{ $job['title'] }}"><i class="bi bi-eye" aria-hidden="true"></i><span class="jc-btn-label">View Details</span></a>
            <a class="jc-edit" href="{{ $editUrl }}" title="Edit Job" aria-label="Edit {{ $job['title'] }}"><i class="bi bi-pencil-fill" aria-hidden="true"></i><span class="jc-btn-label">Edit Job</span></a>
            <div class="dropdown">
                <button class="el-more" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions for {{ $job['title'] }}">
                    <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end emp-actions-list">
                    @if ($isDraft)
                        <li><a class="dropdown-item" href="{{ $editUrl }}"><i class="bi bi-pencil-square" aria-hidden="true"></i> Continue editing</a></li>
                        <li><a class="dropdown-item" href="{{ $duplicateUrl }}"><i class="bi bi-files" aria-hidden="true"></i> Duplicate</a></li>
                    @else
                        <li><a class="dropdown-item" href="{{ $viewUrl }}"><i class="bi bi-eye" aria-hidden="true"></i> View details</a></li>
                        <li><a class="dropdown-item" href="{{ $editUrl }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit job</a></li>
                        <li><a class="dropdown-item" href="{{ $duplicateUrl }}"><i class="bi bi-files" aria-hidden="true"></i> Duplicate</a></li>
                        <li><button class="dropdown-item js-copy-link" type="button" data-url="{{ $viewUrl }}"><i class="bi bi-link-45deg" aria-hidden="true"></i> <span>Copy job link</span></button></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="jc-salary">
        <span class="jc-rs" aria-hidden="true">₹</span>
        <div class="jc-amount"><strong>{{ $salary }}</strong><small>Salary</small></div>
        <ul class="jc-tags" aria-label="Job details">
            @foreach ($tags as $t)
                <li>{{ $t }}</li>
            @endforeach
        </ul>
    </div>

    @if ($isDraft)
        <div class="jc-note">
            <span><i class="bi bi-pencil-square" aria-hidden="true"></i> This job is saved as a draft (saved {{ $postedOn }}). Finish it to start getting candidates.</span>
            <a class="btn btn-outline-primary" href="{{ $editUrl }}">Continue editing <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    @else
        {{-- 4 tiles: View Applications | Relevant | Valid till | Shortlisted --}}
        <div class="jc-strip">
            <a class="jc-cell c-app" href="{{ $responsesUrl }}" title="View applications for this job">
                <span class="jc-top"><span class="jc-ci"><i class="bi bi-people-fill" aria-hidden="true"></i></span><span class="jc-k">View Applications</span><i class="bi bi-arrow-up-right jc-arr" aria-hidden="true"></i></span>
                <strong class="jc-n">{{ number_format($job['responses']) }}</strong>
                <span class="jc-cap">Candidates applied</span>
            </a>
            <a class="jc-cell c-rel" href="{{ $leadsUrl }}" title="View relevant candidates">
                <span class="jc-top"><span class="jc-ci"><i class="bi bi-person-check-fill" aria-hidden="true"></i></span><span class="jc-k">Relevant</span><i class="bi bi-arrow-up-right jc-arr" aria-hidden="true"></i></span>
                <strong class="jc-n">{{ number_format($job['hot_leads']) }}</strong>
                <span class="jc-cap">Matching your job</span>
            </a>
            <div class="jc-cell c-valid {{ $leftClass }}">
                <span class="jc-top"><span class="jc-ci"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span><span class="jc-k">Valid till</span></span>
                <strong class="jc-d">{{ $validOn ?? '—' }}</strong>
                @if ($leftText !== '')<span class="jc-cap jc-left {{ $leftClass }}"><i aria-hidden="true"></i>{{ $leftText }}</span>@endif
            </div>
            <a class="jc-cell c-short" href="{{ route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'shortlisted']) }}" title="View shortlisted candidates">
                <span class="jc-top"><span class="jc-ci"><i class="bi bi-star-fill" aria-hidden="true"></i></span><span class="jc-k">Shortlisted</span><i class="bi bi-arrow-up-right jc-arr" aria-hidden="true"></i></span>
                <strong class="jc-n">{{ number_format($job['shortlisted'] ?? 0) }}</strong>
                <span class="jc-cap">Candidates shortlisted</span>
            </a>
        </div>
    @endif
</article>
