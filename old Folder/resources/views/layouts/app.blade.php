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

    <div class="app-shell">
        @include('components.sidebar')
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        <main class="main-content">@yield('content')</main>
    </div>

    @include('components.footer')
    @stack('scripts')
</body>
</html>
