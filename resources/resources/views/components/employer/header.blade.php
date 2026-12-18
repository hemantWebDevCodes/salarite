{{--
    EMPLOYER header. Sirf employer ke links yahan hain
    (candidate ke links resources/views/components/header.blade.php me).
    Style: resources/css/shared/header.css   |   Logo: components/brand-logo.blade.php
--}}
@php
    $supportPhone = $account['support_phone'] ?? config('employer.support_phone');
    $hasCart      = (bool) session()->get('employer_cart_plan');

    $nav = [
        ['Job Listings', route('employer.dashboard'),    request()->routeIs('employer.dashboard', 'employer.jobs.*')],
        ['Plans',        route('employer.plans'),        request()->routeIs('employer.plans')],
        ['Subscription', route('employer.subscription'), request()->routeIs('employer.subscription')],
        ['Post a Job', route('employer.jobs.create'), request()->routeIs('employer.jobs.create')],
    ];
@endphp
<header class="hd hd-employer" id="siteHeader">
    <div class="hd-bar">
        <button class="hd-icon hd-menu-btn" type="button" id="empMenu" aria-label="Open menu" aria-controls="empSidebar" aria-expanded="false"><i class="bi bi-list" aria-hidden="true"></i></button>

        <x-brand-logo class="hd-logo" variant="dark" :href="route('employer.dashboard')" label="Salarite employer dashboard" />
        <span class="hd-tag"><i class="bi bi-buildings" aria-hidden="true"></i>For Employers</span>

        <ul class="hd-nav" aria-label="Employer navigation">
            @foreach ($nav as [$label, $href, $active])
                <li><a class="hd-link {{ $active ? 'active' : '' }}" href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>

        <div class="hd-actions">
            <a class="hd-icon hd-cart-btn {{ request()->routeIs('employer.cart') ? 'is-active' : '' }}" href="{{ route('employer.cart') }}" aria-label="Employer cart" title="Cart">
                <i class="bi bi-cart3" aria-hidden="true"></i>
                @if ($hasCart)<span class="hd-badge">1</span>@endif
            </a>
            <a class="hd-icon" href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone) }}" aria-label="Call support" title="Help"><i class="bi bi-question-circle" aria-hidden="true"></i></a>

            <div class="dropdown">
                <button class="hd-profile" type="button" id="employerAccountMenu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open account menu">
                    <span class="hd-profile-ic"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                    <span class="hd-profile-label">Account</span>
                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end hd-menu" aria-labelledby="employerAccountMenu">
                    {{-- phone / tablet par nav links yahin milte hain --}}
                    @foreach ($nav as [$label, $href, $active])
                        <li class="hd-only-small"><a class="dropdown-item {{ $active ? 'active' : '' }}" href="{{ $href }}"><i class="bi bi-chevron-right" aria-hidden="true"></i>{{ $label }}</a></li>
                    @endforeach
                    <li class="hd-only-small"><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item {{ request()->routeIs('employer.dashboard') ? 'active' : '' }}" href="{{ route('employer.dashboard') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i>Dashboard</a></li>
                    <li><a class="dropdown-item" href="{{ route('employer.register') }}"><i class="bi bi-pencil-square" aria-hidden="true"></i>Complete your profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('employer.billing') }}"><i class="bi bi-credit-card" aria-hidden="true"></i>Billing &amp; Payments</a></li>
                    <li><a class="dropdown-item" href="{{ route('employer.users') }}"><i class="bi bi-people" aria-hidden="true"></i>Users</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>
