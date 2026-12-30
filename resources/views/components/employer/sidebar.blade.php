@php
    // Apne links yahan daaliye: [naam, icon, link]
    $menu = [
        ['Job Posting', 'bi-briefcase', route('employer.dashboard'), 'employer.dashboard', 'employer.jobs.*'],
        ['HR Strategy & Setup', 'bi-diagram-3', route('employer.hr-strategy'), 'employer.hr-strategy'],
        ['Virtual HR', 'bi-headset', route('employer.virtual-hr'), 'employer.virtual-hr'],
        ['Billing & Payments', 'bi-credit-card', route('employer.billing'), 'employer.billing*'],
        ['My Subscription', 'bi-stars', route('employer.subscription'), 'employer.subscription', 'employer.plans'],
        ['Users', 'bi-people', route('employer.users'), 'employer.users*']
    ];
@endphp
<aside class="sidebar" id="empSidebar" aria-label="My account">
    <div class="side-card card">
        <div class="account-top emp-account">
            <div class="emp-account-logo">
                @if ($account['logo_url'])
                    <img src="{{ $account['logo_url'] }}" alt="Company logo">
                @else
                    <img class="is-default" src="{{ asset('images/company-default-1.svg') }}" alt="Company logo">
                @endif
            </div>
            <div class="account-name">{{ $account['company_name'] }}</div>
            <a class="btn btn-sm btn-outline-primary emp-complete" href="{{ route('employer.register') }}"><i class="bi bi-pencil-square"></i> Complete your profile</a>
        </div>

        {{-- Profile upar fixed; sirf yeh hissa scroll hota hai --}}
        <div class="side-scroll">
            <nav class="side-links nav nav-pills flex-column" aria-label="My account">
                @foreach ($menu as $i => $item)
                    <a class="side-link nav-link {{ request()->routeIs(...array_slice($item, 3)) ? 'active' : '' }}" href="{{ $item[2] }}"><i class="bi {{ $item[1] }}" aria-hidden="true"></i><span>{{ $item[0] }}</span></a>
                @endforeach
            </nav>

            <section class="emp-sidebar-help" aria-label="Contact support">
                <span class="emp-sidebar-help-icon" aria-hidden="true"><i class="bi bi-headset"></i></span>
                <h3>Need Help?</h3>
                <p>Our support team is here to help you.</p>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $account['support_phone']) }}">Contact Support <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </section>
        </div>
    </div>
</aside>
