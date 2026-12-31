{{--
    CANDIDATE header. Sirf candidate ke links yahan hain
    (employer ke links resources/views/components/employer/header.blade.php me).
    Style: resources/css/shared/header.css   |   Logo: components/brand-logo.blade.php
--}}
@php
    // guest = Sign In / Sign Up page: account, notification aur sidebar button nahi, sirf public links
    $guest = $guest ?? false;
    $nav = [
        ['Home',         route('home'),         request()->routeIs('home'),         'bi-house'],
        ['Jobs',         route('jobs.index'),   request()->routeIs('jobs.index', 'jobs.show'), 'bi-briefcase'],
        ['Services',     '#services',           false,                                'bi-tools'],
        ['Applications', route('jobs.applied'), request()->routeIs('jobs.applied'), 'bi-file-earmark-text'],
        ['For Employers', route('employer.home'), request()->routeIs('employer.home'),     'bi-buildings'],
    ];
    if ($guest) {
        $nav = array_values(array_filter($nav, fn ($item) => ! in_array($item[0], ['Services', 'Applications'])));
    }
    $authLinks = [
        ['signin', 'Sign In', route('login'), request()->routeIs('login'), 'bi-box-arrow-in-right'],
        ['signup', 'Sign Up', route('candidate.register'), request()->routeIs('candidate.register'), 'bi-person-plus'],
    ];
    // jobs page par candidate sidebar nahi hota, isliye wahan hamburger button bhi nahi dikhta
    $hasSidebar = ! $guest && ! $__env->hasSection('hide_sidebar');
@endphp
<header class="hd" id="siteHeader">
    <div class="hd-bar">
        @if ($hasSidebar)
        <button class="hd-icon hd-menu-btn" type="button" id="sidebarToggle" aria-label="Open menu"><i class="bi bi-list" aria-hidden="true"></i></button>
        @endif

        <x-brand-logo class="hd-logo" variant="dark" :href="route('home')" label="Salarite home" />

        <ul class="hd-nav" aria-label="Main">
            @foreach ($nav as [$label, $href, $active])
                <li><a class="hd-link {{ $active ? 'active' : '' }}" href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>

        <form class="hd-search" role="search" method="GET" action="{{ route('jobs.index') }}">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="q" placeholder="Search jobs..." aria-label="Search jobs" autocomplete="off">
        </form>

        <div class="hd-actions">
            <a class="hd-icon hd-search-link" href="{{ route('jobs.index') }}" aria-label="Search jobs"><i class="bi bi-search" aria-hidden="true"></i></a>

            @if ($guest)
                @foreach ($authLinks as [$key, $label, $href, $active])
                    <a class="hd-link {{ $active ? 'active' : '' }}" href="{{ $href }}" data-auth-link="{{ $key }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach

                {{-- phone / tablet par nav links --}}
                <div class="dropdown hd-only-small">
                    <button class="hd-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open menu"><i class="bi bi-list" aria-hidden="true"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end hd-menu">
                        @foreach ($nav as [$label, $href, $active, $icon])
                            <li><a class="dropdown-item {{ $active ? 'active' : '' }}" href="{{ $href }}"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @else
            <button class="hd-icon" type="button" aria-label="Notifications">
                <i class="bi bi-bell" aria-hidden="true"></i><span class="hd-dot" aria-hidden="true"></span>
            </button>

            <div class="dropdown">
                <button class="hd-profile" type="button" id="candidateProfileMenu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open profile menu">
                    <img class="js-avatar" src="{{ asset('images/avatar.svg') }}" alt="" width="30" height="30">
                    <span class="hd-profile-label">My Account</span>
                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end hd-menu" aria-labelledby="candidateProfileMenu">
                    {{-- phone / tablet par nav links yahin milte hain --}}
                    @foreach ($nav as [$label, $href, $active, $icon])
                        <li class="hd-only-small"><a class="dropdown-item {{ $active ? 'active' : '' }}" href="{{ $href }}"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</a></li>
                    @endforeach
                    <li class="hd-only-small"><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-grid-1x2" aria-hidden="true"></i>Dashboard</a></li>
                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person" aria-hidden="true"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('jobs.index') }}"><i class="bi bi-search" aria-hidden="true"></i>Browse Jobs</a></li>
                    <li><a class="dropdown-item" href="{{ route('jobs.applied') }}"><i class="bi bi-clipboard-check" aria-hidden="true"></i>My Applications</a></li>
                </ul>
            </div>
            @endif
        </div>
    </div>
</header>
