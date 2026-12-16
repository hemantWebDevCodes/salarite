@extends('layouts.app')
@section('title', 'Salarite | Find Your Dream Job in Start-ups and MSMEs')

{{-- Home page: no candidate sidebar. Each section is its own component in components/home/* and has its OWN background
     (see css/pages/home.css), so the page reads as separate blocks. Order here = order on the page:
       1. dream-job-search  hero + search            (lavender gradient)
       2. trusted-by        partner logo slider      (white)
       3. job-categories    category pills           (tinted)
       4. why-salarite      3 step cards             (white)                                     --}}
@section('hide_sidebar', '1')

@section('content')
<div class="home">
    <x-home.dream-job-search />
    <x-home.trusted-by />
    <x-home.job-categories />
    <x-home.why-salarite />
</div>
@endsection
