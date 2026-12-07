@php
    // Apne links yahan daaliye: [naam, icon, link]
    $menu = [
        ['Job Posting', 'bi-briefcase', route('employer.dashboard')],
        ['HR Strategy & Setup', 'bi-diagram-3', '#'],
        ['Virtual HR', 'bi-headset', '#'],
        ['Billing & Payments', 'bi-credit-card', '#'],
        ['My Subscription', 'bi-stars', '#'],
        ['Users', 'bi-people', '#'],
        ['HRMS', 'bi-grid', '#'],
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

        <nav class="side-links nav nav-pills flex-column" aria-label="My account">
            @foreach ($menu as $i => $item)
                <a class="side-link nav-link {{ $i === 0 ? 'active' : '' }}" href="{{ $item[2] }}"><i class="bi {{ $item[1] }}" aria-hidden="true"></i><span>{{ $item[0] }}</span></a>
            @endforeach
        </nav>

        <div class="side-promo emp-help">
            <span class="emp-help-ic"><i class="bi bi-telephone" aria-hidden="true"></i></span>
            <p>Contact us</p>
            <a href="tel:{{ str_replace(' ', '', $account['support_phone']) }}">{{ $account['support_phone'] }}</a>
        </div>
    </div>
</aside>
