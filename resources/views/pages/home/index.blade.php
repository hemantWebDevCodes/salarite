@extends('layouts.app')
@section('title', 'Salarite | Find Your Dream Job in Start-ups and MSMEs')

{{-- Home page: no candidate sidebar. Each section is its own component in components/home/* and has its OWN background
     (see css/pages/home.css), so the page reads as separate blocks. Order here = order on the page:
       1. dream-job-search  hero + search + job-card visual (lavender gradient)
       2. trusted-by        partner logo slider             (white)
       3. job-categories    category bento grid             (tinted)
       4. featured-jobs     latest openings                 (white)
       5. why-salarite      3 steps                         (tinted)
       6. registration-cta  "Join our talented pool" banner (white)
       7. academic-partners colleges we partner with        (white)
       8. blog-insights     blogs & career insights         (white, faint grid)
       9. testimonials      what our candidates say         (gradient)
      10. faq               frequently asked questions      (white)                         --}}
@section('hide_sidebar', '1')

@section('content')
<div class="home">
    <x-home.dream-job-search />
    <x-home.trusted-by />
    <x-home.job-categories />
    <x-home.featured-jobs />
    <x-home.why-salarite />
    <x-home.registration-cta />
    <x-home.academic-partners />
    <x-home.blog-insights />
    <x-home.testimonials />
    <x-home.faq />
</div>
@endsection