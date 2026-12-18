@extends('layouts.app')
@section('title', 'Salarite | Find Your Dream Job in Start-ups and MSMEs')

{{-- Home page: no candidate sidebar. Each section is its own component in components/home/* and has its OWN background
     (see css/pages/home.css), so the page reads as separate blocks. Order here = order on the page:
       1. dream-job-search  hero + search + job-card visual (lavender gradient)
       2. trusted-by        partner logo slider             (white)
       3. job-categories    category bento grid             (tinted)
       4. featured-jobs     latest openings                 (white)
       5. why-salarite      3 steps                         (tinted)
       6. employer-cta      post-a-job banner               (white)                         --}}
@section('hide_sidebar', '1')

@section('content')
<div class="home">
    <x-home.dream-job-search />
    <x-home.trusted-by />
    <x-home.job-categories />
    <x-home.featured-jobs />
    <x-home.why-salarite />
    <x-home.employer-cta />
</div>
@endsection
