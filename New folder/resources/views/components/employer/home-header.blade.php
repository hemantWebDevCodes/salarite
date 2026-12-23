{{--
    PUBLIC EMPLOYER header (employer home page only). Links and look follow the approved design.
    The candidate header (components/header.blade.php) and the logged-in employer header
    (components/employer/header.blade.php) are NOT changed.
    Style: resources/css/pages/employer-home.css (classes start with eh-)
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';

    // label, href, active?  (Blog / Be a Trainer / Login have no route yet -> '#')
    $nav = [
        ['Home',        route('employer.home'),      request()->routeIs('employer.home')],
        ['Post a Job',  $link('employer.jobs.create'), false],
        ['Pricing',     $link('employer.plans'),     false],
        ['Blog',        '#',                          false],
        ['Be a Trainer', '#',                         false],
        ['HR Services', $link('employer.virtual-hr'), false],
    ];
@endphp
<header class="eh-header" id="siteHeader">
    <div class="eh-bar">
        <a class="eh-brand" href="{{ route('employer.home') }}" aria-label="Salarite employer home">
            <img src="{{ asset('images/salarite-logo.svg') }}" width="40" height="40" alt="">
            <span class="eh-brand-text">SALARITE</span>
        </a>

        <button class="eh-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#ehNav" aria-controls="ehNav" aria-expanded="false" aria-label="Toggle menu">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <div class="collapse eh-collapse" id="ehNav">
            <ul class="eh-nav" aria-label="Main">
                @foreach ($nav as [$label, $href, $active])
                    <li><a class="eh-link {{ $active ? 'active' : '' }}" href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $label }}</a></li>
                @endforeach
            </ul>

            <span class="eh-sep" aria-hidden="true"></span>

            <div class="eh-actions">
                <a class="eh-cand" href="{{ route('home') }}"><i class="bi bi-briefcase-fill" aria-hidden="true"></i>For Candidates</a>
                <a class="eh-login" href="#">Login</a>
                <a class="eh-register" href="{{ $link('employer.registration') }}">Register <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</header>
