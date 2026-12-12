{{--
    Four summary cards, used on the job card (Grid + List), on "View Details" and on the applications page:
    Applications | Relevant | Valid till | Shortlisted
    Needs: $job   Optional: $current ('all' | 'relevant' | 'shortlisted') to highlight the open list.
--}}
@php
    $current = $current ?? null;
    $responsesUrl = route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'all']);
    $leadsUrl = route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'relevant']);
    $shortlistUrl = route('employer.jobs.applications', ['id' => $job['id'], 'scope' => 'shortlisted']);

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
<div class="jc-strip" role="group" aria-label="Job summary">
    <a class="jc-cell c-app {{ $current === 'all' ? 'is-current' : '' }}" href="{{ $responsesUrl }}" title="View all applications">
        <span class="jc-top">
            <span class="jc-ci"><i class="bi bi-file-earmark-person-fill" aria-hidden="true"></i></span>
            <span class="jc-k">Applications</span>
            <span class="jc-go" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </span>
        <strong class="jc-n">{{ number_format($job['responses']) }}</strong>
        <span class="jc-cap">Candidates applied</span>
    </a>
    <a class="jc-cell c-rel {{ $current === 'relevant' ? 'is-current' : '' }}" href="{{ $leadsUrl }}" title="See relevant applicants">
        <span class="jc-top">
            <span class="jc-ci"><i class="bi bi-person-check-fill" aria-hidden="true"></i></span>
            <span class="jc-k">Relevant</span>
            <span class="jc-go" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </span>
        <strong class="jc-n">{{ number_format($job['hot_leads']) }}</strong>
        <span class="jc-cap">Matching your job</span>
    </a>
    <div class="jc-cell c-valid {{ $leftClass }}">
        <span class="jc-top">
            <span class="jc-ci"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            <span class="jc-k">Valid till</span>
        </span>
        <strong class="jc-d">{{ $validOn ?? '—' }}</strong>
        @if ($leftText !== '')
            <span class="jc-cap jc-left"><i aria-hidden="true"></i>{{ $leftText }}</span>
        @endif
    </div>
    <a class="jc-cell c-short {{ $current === 'shortlisted' ? 'is-current' : '' }}" href="{{ $shortlistUrl }}" title="See shortlisted candidates">
        <span class="jc-top">
            <span class="jc-ci"><i class="bi bi-star-fill" aria-hidden="true"></i></span>
            <span class="jc-k">Shortlisted</span>
            <span class="jc-go" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </span>
        <strong class="jc-n">{{ number_format($job['shortlisted'] ?? 0) }}</strong>
        <span class="jc-cap">Candidates shortlisted</span>
    </a>
</div>
