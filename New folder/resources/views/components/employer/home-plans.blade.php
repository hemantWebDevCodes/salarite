{{-- EMPLOYER HOME plans: the same tabbed screen as "View All Plans" (cards: components/employer/plan-card.blade.php). --}}
@php
    $sample = app()->environment('local') || (bool) config('employer.show_sample');
    $tabs = \App\Http\Controllers\Employer\PlansController::TABS;
    $tab = 'job-posting';
    $plans = [
        'job-posting' => \App\Services\PlanCatalog::jobPlans($sample),
        'virtual-hr' => \App\Services\PlanCatalog::consultPlans('virtual-hr', $sample),
        'hr-strategy' => \App\Services\PlanCatalog::consultPlans('hr-strategy', $sample),
    ];
    $account = ['support_phone' => config('employer.support_phone', '+91 8905987208')];
    $kinds = ['job-posting' => 'job', 'virtual-hr' => 'consult', 'hr-strategy' => 'consult'];
    $services = ['job-posting' => 'Job Posting', 'virtual-hr' => 'Virtual HR', 'hr-strategy' => 'HR Strategy & Setup'];
    $intro = [
        'job-posting' => 'Pick a plan and start posting jobs right away.',
        'virtual-hr' => 'A dedicated HR partner sized for your team.',
        'hr-strategy' => 'Policies, structure and processes built for your company.',
    ];
@endphp
<section class="hm-section sp-page" id="plans" aria-labelledby="ehPlTitle">
<div class="sp-wrap">
    <section class="sp-plans-hero">
        <span class="sp-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Plans and pricing</span>
        <h2 id="ehPlTitle">Explore Our Plans</h2>
        <p>Simple plans for every stage of your hiring and HR journey.</p>
        @if ($sample)<span class="sp-sample">Sample data</span>@endif
    </section>

    @if (session('status'))
        <div class="sp-flash" role="status"><i class="bi bi-info-circle-fill"></i><span>{{ session('status') }}</span></div>
    @endif
    @if ($errors->has('plan_id') || $errors->has('action'))
        <div class="sp-flash is-error" role="alert"><i class="bi bi-exclamation-circle-fill"></i><span>Something went wrong. Please try again.</span></div>
    @endif

    <div class="sp-tabs" role="tablist" aria-label="Plan categories" id="spTabs">
        @foreach ($tabs as $key => $t)
            <button type="button" class="sp-tab {{ $tab === $key ? 'is-active' : '' }}" role="tab" id="tab-{{ $key }}"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}" aria-controls="panel-{{ $key }}"
                    tabindex="{{ $tab === $key ? '0' : '-1' }}" data-tab="{{ $key }}">
                <i class="bi {{ $t[1] }}" aria-hidden="true"></i><span>{{ $t[0] }}</span>
            </button>
        @endforeach
    </div>

    @foreach ($tabs as $key => $t)
        <section class="sp-panel" role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" @if ($tab !== $key) hidden @endif>
            <p class="sp-panel-intro">{{ $intro[$key] }}</p>

            @if (count($plans[$key]))
                <div class="sp-plan-grid {{ $kinds[$key] === 'job' ? 'is-job' : '' }}">
                    @foreach ($plans[$key] as $plan)
                        @include('components.employer.plan-card', ['plan' => $plan, 'kind' => $kinds[$key], 'service' => $services[$key]])
                    @endforeach
                </div>
            @else
                <div class="sp-empty">
                    <span class="sp-empty-ic"><i class="bi {{ $t[1] }}" aria-hidden="true"></i></span>
                    <h3>No ready-made plans listed yet</h3>
                    <p>{{ $services[$key] }} is arranged around your needs. Share your number and our team will suggest the right package.</p>
                    <button type="button" class="sp-btn sp-btn-primary"
                            data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="{{ $services[$key] }}">
                        <i class="bi bi-telephone-outbound"></i> Request a Call Back
                    </button>
                </div>
            @endif
        </section>
    @endforeach

    <section class="sp-custom">
        <span class="sp-custom-ic"><i class="bi bi-sliders" aria-hidden="true"></i></span>
        <div>
            <h2>Want a customised plan?</h2>
            <p>Tell us what you need and we will build a plan around it.</p>
        </div>
        <div class="sp-custom-actions">
            <a class="sp-custom-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $account['support_phone']) }}"><i class="bi bi-telephone-fill"></i> {{ $account['support_phone'] }}</a>
            <button type="button" class="sp-btn sp-btn-primary"
                    data-bs-toggle="modal" data-bs-target="#spCallbackModal" data-service="Job Posting">
                <i class="bi bi-telephone-outbound"></i> Request a Call Back
            </button>
        </div>
    </section>
</div>
</section>

@include('components.employer.purchase-callback-modal')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var list = document.getElementById('spTabs');
    if (!list) return;
    var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));

    function show(tab, focus) {
        tabs.forEach(function (t) {
            var on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
        if (focus) tab.focus();
        try {
            var url = new URL(window.location.href);
            url.searchParams.set('tab', tab.getAttribute('data-tab'));
            window.history.replaceState(null, '', url);
        } catch (e) {}
    }

    tabs.forEach(function (tab, i) {
        tab.addEventListener('click', function () { show(tab, false); });
        tab.addEventListener('keydown', function (e) {
            var next = null;
            if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
            if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
            if (e.key === 'Home') next = tabs[0];
            if (e.key === 'End') next = tabs[tabs.length - 1];
            if (next) { e.preventDefault(); show(next, true); }
        });
    });
});
</script>
@endpush
