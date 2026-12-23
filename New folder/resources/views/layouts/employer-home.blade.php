<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salarite | For Employers')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

    {{-- Same bundle as the candidate site (bootstrap, icons, footer JS). Employer home styles live in css/pages/employer-home.css (eh-*). --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="eh-body">
    @include('components.employer.home-header')

    <main class="eh-main">@yield('content')</main>

    @include('components.footer', [
        'footerMessage' => 'Hire the right people, faster',
    ])
    @include('components.contact-fab')
    @stack('scripts')
</body>
</html>
