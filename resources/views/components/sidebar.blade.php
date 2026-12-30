@php
    // Work Status (profile step 2): intern => "Internships", fresher / experienced => "Jobs"
    $workStatus  = $sidebarProfile['work_status'] ?? ($profile['work_status'] ?? '');
    $isIntern    = $workStatus === 'intern';
    $appliedText = $isIntern ? 'Applied Internships' : 'Applied Jobs';
    $savedText   = $isIntern ? 'Saved Internships'   : 'Saved Jobs';
    $sideName    = $sidebarProfile['full_name'] ?? ($profile['full_name'] ?? 'Your name');
@endphp
<aside class="sidebar" id="appSidebar">
    <div class="side-card card">
        {{-- Profile --}}
        <div class="account-top d-flex align-items-center gap-3">
            <div class="account-photo">
                <img class="js-avatar" src="{{ asset('images/avatar.svg') }}" alt="Profile photo">
                <label class="photo-edit" for="photoInput" title="Change photo"><i class="bi bi-camera-fill"></i></label>
                <input type="file" id="photoInput" accept="image/*" hidden>
            </div>
            <div class="account-info">
            <div class="account-name" id="accountName">{{ $sideName }}</div>
            <span class="account-sub">Candidate</span>
            </div>
        </div>

        {{-- Profile upar fixed; sirf yeh hissa scroll hota hai --}}
        <div class="side-scroll">
            {{-- Links --}}
            <nav class="side-links nav nav-pills flex-column">
                <a class="side-link nav-link {{ request()->routeIs('profile.show') ? 'active' : '' }}" href="{{ route('profile.show') }}"><i class="bi bi-person-fill"></i><span>My Profile</span></a>
                <a class="side-link nav-link {{ request()->routeIs('jobs.index', 'jobs.show') ? 'active' : '' }}" href="{{ route('jobs.index', ['from' => 'dashboard']) }}"><i class="bi bi-briefcase-fill"></i><span>All Jobs</span></a>
                <a class="side-link nav-link {{ request()->routeIs('jobs.applied') ? 'active' : '' }}" href="{{ route('jobs.applied') }}"><i class="bi bi-clipboard-check"></i><span class="js-applied-label">{{ $appliedText }}</span></a>
                <a class="side-link nav-link {{ request()->routeIs('jobs.saved') ? 'active' : '' }}" href="{{ route('jobs.saved') }}"><i class="bi bi-bookmark"></i><span class="js-saved-label">{{ $savedText }}</span></a>
                <a class="side-link nav-link" href="#"><i class="bi bi-bell"></i><span>Notifications</span></a>
                <a class="side-link nav-link" href="#"><i class="bi bi-gear"></i><span>Settings</span></a>
                <a class="side-link nav-link logout" href="#"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
            </nav>

            {{-- Image section: the rocket is its own image, it flies away when the profile is finished --}}
            <div class="side-promo">
                <div class="promo-scene">
                    <img class="career-img" src="{{ asset('images/career-bg.svg') }}" alt="">
                    <img class="promo-rocket" id="sideRocket" src="{{ asset('images/rocket.svg') }}" alt="" width="76" height="130">
                </div>
                <h6>Grow your career faster</h6>
                <p>Explore top job opportunities today.</p>
                <a href="#" class="btn btn-primary btn-sm w-100">Browse Jobs <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</aside>
