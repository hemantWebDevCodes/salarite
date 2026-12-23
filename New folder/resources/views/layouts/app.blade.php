<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salarite | Profile')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

    {{-- CSS + JS dono entry yahin load honi chahiye --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @include('components.header')

    {{-- Jobs page: @section('hide_sidebar', '1') => candidate sidebar nahi aata, sirf us page ka filter/sort sidebar dikhta hai --}}
    @php($showSidebar = ! $__env->hasSection('hide_sidebar'))
    <div class="app-shell {{ $showSidebar ? '' : 'app-shell--full' }}">
        @if ($showSidebar)
            @include('components.sidebar')
            <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        @endif
        <main class="main-content">@yield('content')</main>
    </div>

    @include('components.footer')
    @include('components.contact-fab')
    @stack('scripts')
</body>
</html>
