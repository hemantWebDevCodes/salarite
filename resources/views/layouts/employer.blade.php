<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salarite | Employer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

    {{-- Employer ki apni CSS + JS (candidate se alag) --}}
    @vite(['resources/css/employer.css', 'resources/js/employer.js'])
    @stack('styles')
</head>
<body class="emp @yield('bodyClass')">
    @include('components.employer.header')

    <main class="emp-shell">@yield('content')</main>

    <footer class="app-footer emp-footer">
        <span>© {{ date('Y') }} Salarite</span>
        <span>Hire the right people, faster</span>
    </footer>
    @stack('scripts')
</body>
</html>
