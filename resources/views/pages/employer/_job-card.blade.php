@php
    // Job detail page ("View Details"). Baaki links apne pages ke hisab se daaliye ($job['id'] ke saath)
    $viewUrl = route('employer.jobs.show', $job['id']);
    $editUrl = '#';
    $responsesUrl = '#';
    $leadsUrl = '#';
    $duplicateUrl = '#';
    $hideUrl = '#';

    $status = $job['status'];
    $isDraft = $status === 'draft';
    $labels = ['active' => 'Activated', 'inactive' => 'Not Active', 'review' => 'Under Review', 'rejected' => 'Rejected', 'hidden' => 'Hidden', 'draft' => 'Draft'];

    // "₹30000 - ₹50000 per month"
    $salary = '₹'.$job['salary_min'].' - ₹'.$job['salary_max'].' per month';
    // tags under the salary: experience, education, english, job type (jo bhi job me ho)
    $tags = array_filter([$job['experience'], $job['education'], $job['english'], $job['job_type']]);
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
                <span><i class="bi bi-building" aria-hidden="true"></i>{{ $job['company'] }}</span>
                <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $job['location'] }}</span>
                <span><i class="bi bi-telephone" aria-hidden="true"></i>{{ $job['phone'] }}</span>
            </p>
        </div>
        <a class="jc-edit" href="{{ $editUrl }}"><i class="bi bi-pencil-fill" aria-hidden="true"></i> Edit Job</a>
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
            <span><i class="bi bi-pencil-square" aria-hidden="true"></i> This job is saved as a draft. Finish it to start getting candidates.</span>
            <a class="btn btn-outline-primary" href="{{ $editUrl }}">Continue editing <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    @else
        <div class="jc-tiles">
            <a class="jc-tile t-app" href="{{ $responsesUrl }}">
                <span class="jc-tile-ic"><i class="bi bi-file-earmark-person-fill" aria-hidden="true"></i></span>
                <span class="jc-tile-text"><strong>{{ number_format($job['responses']) }}</strong><b>Applications</b><small>From Candidates</small></span>
                <i class="bi bi-arrow-up-right jc-tile-go" aria-hidden="true"></i>
            </a>
            <a class="jc-tile t-rel" href="{{ $leadsUrl }}">
                <span class="jc-tile-ic"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span class="jc-tile-text"><strong>{{ number_format($job['hot_leads']) }}</strong><b>Relevant</b><small>Match your job post</small></span>
                <i class="bi bi-arrow-up-right jc-tile-go" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    <div class="jc-foot">
        <div class="jc-posted">
            <p>Posted on: {{ date('jS F y', strtotime($job['posted_at'])) }}</p>
            <p>Posted by: {{ $job['posted_by'] }}</p>
        </div>
        <div class="jc-foot-actions">
            <a class="jc-view" href="{{ $viewUrl }}">View Details <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            <div class="dropdown dropup">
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
                        @if ($status !== 'hidden' && $status !== 'rejected')
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item danger" href="{{ $hideUrl }}"><i class="bi bi-eye-slash" aria-hidden="true"></i> Hide job</a></li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
    </div>
</article>
