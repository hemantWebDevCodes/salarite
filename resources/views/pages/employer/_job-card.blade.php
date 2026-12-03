@php
    // Apne job pages ke link yahan daaliye ($job['id'] ke saath)
    $viewUrl = '#';
    $editUrl = '#';
    $responsesUrl = '#';
    $leadsUrl = '#';
    $candidatesUrl = '#';
    $duplicateUrl = '#';
    $hideUrl = '#';

    $status = $job['status'];
    $isDraft = $status === 'draft';
    $labels = ['active' => 'Activated', 'inactive' => 'Not Active', 'review' => 'Under Review', 'rejected' => 'Rejected', 'hidden' => 'Hidden', 'draft' => 'Draft'];

    // "₹30000 - ₹50000 per month"
    $salary = '₹'.$job['salary_min'].' - ₹'.$job['salary_max'].' per month';
    // line under the title: experience | education | english | salary | type
    $meta = array_filter([$job['experience'], $job['education'], $job['english'], $salary, $job['job_type']]);
@endphp
<article class="emp-listing is-{{ $status }}" style="--i: {{ $i ?? 0 }}">
    <div class="el-top">
        <div class="el-title">
            <h2><a href="{{ $isDraft ? $editUrl : $viewUrl }}">{{ $job['title'] }}</a></h2>
            <span class="el-badge {{ $status }}">{{ $labels[$status] ?? ucfirst($status) }}</span>
        </div>
        <a class="el-edit" href="{{ $editUrl }}"><i class="bi bi-pencil-fill" aria-hidden="true"></i> Edit Job</a>
    </div>

    <p class="el-company">{{ $job['company'] }} <i class="el-dot" aria-hidden="true"></i> {{ $job['location'] }} <i class="el-dot" aria-hidden="true"></i> {{ $job['phone'] }}</p>

    <ul class="el-meta" aria-label="Job details">
        @foreach ($meta as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>

    @if ($isDraft)
        <div class="el-draft">
            <span><i class="bi bi-pencil-square" aria-hidden="true"></i> This job is saved as a draft. Finish it to start getting candidates.</span>
            <a class="btn btn-outline-primary" href="{{ $editUrl }}">Continue editing <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    @else
        <div class="el-stats">
            <a class="el-stat s-resp" href="{{ $responsesUrl }}">
                <span class="el-stat-ic"><i class="bi bi-chat-dots-fill" aria-hidden="true"></i></span>
                <span class="el-stat-text"><strong>{{ number_format($job['responses']) }} Responses</strong><small>From Candidates</small></span>
                <i class="bi bi-arrow-right el-arrow" aria-hidden="true"></i>
            </a>
            <a class="el-stat s-hot" href="{{ $leadsUrl }}">
                <span class="el-stat-ic"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span class="el-stat-text"><strong>{{ number_format($job['hot_leads']) }} Hot Leads</strong><small>Match your job post</small></span>
                <i class="bi bi-arrow-right el-arrow" aria-hidden="true"></i>
            </a>
            <a class="el-stat s-db" href="{{ $candidatesUrl }}">
                <span class="el-stat-ic"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                <span class="el-stat-text"><strong>{{ number_format($job['candidates']) }} Candidates @if ($job['candidates'] > 0)<i class="el-live" aria-label="New"></i>@endif</strong><small>Available in Database</small></span>
                <i class="bi bi-arrow-right el-arrow" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    <div class="el-foot">
        <div class="el-posted">
            <p>Posted on: {{ date('jS F y', strtotime($job['posted_at'])) }}</p>
            <p>Posted by: {{ $job['posted_by'] }}</p>
        </div>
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
</article>
