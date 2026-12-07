<header class="topbar">
    <div class="topbar-inner">
        <div class="d-flex align-items-center gap-2">
            <button class="icon-btn d-lg-none" type="button" id="sidebarToggle" aria-label="Open menu"><i class="bi bi-list"></i></button>
            <a class="brand" href="#" aria-label="Salarite">SALARITE<sup>&reg;</sup></a>
        </div>

        <nav class="top-nav nav nav-pills flex-nowrap d-none d-lg-flex" aria-label="Main">
            <a class="nav-link" href="{{ route('profile.show') }}"><i class="bi bi-house-door"></i><span>Home</span></a>
            <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}"><i class="bi bi-briefcase"></i><span>Jobs</span></a>
            <a class="nav-link" href="#"><i class="bi bi-buildings"></i><span>Services</span></a>
            <a class="nav-link" href="#"><i class="bi bi-bookmark"></i><span>Applications</span></a>
        </nav>

        <div class="topbar-actions">
            <button class="icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="notification-dot">3</span></button>
            <button class="profile-button" type="button" aria-label="Account">
                <img class="avatar-img js-avatar" src="{{ asset('images/avatar.svg') }}" alt="Profile photo">
                <i class="bi bi-chevron-down d-none d-sm-inline"></i>
            </button>
        </div>
    </div>
</header>
