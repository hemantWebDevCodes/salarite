<header class="topbar">
    <div class="topbar-inner">
        <div class="d-flex align-items-center gap-2 public-brand-block">
            <button class="icon-btn d-lg-none" type="button" id="sidebarToggle" aria-label="Open menu"><i class="bi bi-list"></i></button>
            <a class="brand brand-logo" href="{{ route('profile.show') }}" aria-label="Salarite home">
                <img src="{{ asset('images/logo.png') }}" alt="Salarite">
            </a>
        </div>

        <nav class="top-nav nav nav-pills flex-nowrap d-none d-lg-flex" aria-label="Main">
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}"><span>Home</span></a>
            <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}"><span>Jobs</span></a>
            <a class="nav-link" href="{{ route('employer.dashboard') }}"><span>Employers</span></a>
            <a class="nav-link" href="#"><span>Candidates</span></a>
            <a class="nav-link" href="{{ route('employer.plans') }}"><span>Pricing</span></a>
            <a class="nav-link" href="#site-footer"><span>About</span></a>
        </nav>

        <div class="topbar-actions">
            <form class="header-search d-none d-xl-flex" action="{{ route('jobs.index') }}" method="get" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="q" placeholder="Search jobs..." aria-label="Search jobs">
            </form>
            <button class="icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="notification-dot"></span></button>
            <button class="profile-button" type="button" aria-label="Account">
                <img class="avatar-img js-avatar" src="{{ asset('images/avatar.svg') }}" alt="Profile photo">
                <i class="bi bi-chevron-down d-none d-sm-inline"></i>
            </button>
        </div>
    </div>
</header>
