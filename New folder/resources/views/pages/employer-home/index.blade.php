@extends('layouts.app')
@section('title', 'Salarite for Employers | Hire Smarter. Manage Better. Grow Faster.')

{{-- EMPLOYER home page (public). Same header / footer / theme as the candidate site (layouts/app).
     The wrapper also has the .home class so the shared home sections and buttons (home.css) look identical.
     The candidate home is pages/home/index.blade.php at "/".  Order here = order on the page:
       1. home-hero       hero (lavender gradient)
       2. trusted-by      companies logo slider  (shared with the candidate home)
       3. home-why        "Why Choose Salarite?" Virtual HR card + benefit cards (tinted)
       4. home-steps      "Hire in 3 Steps" (white)
       5. home-solutions  "Our Solutions" slider, 7 services (tinted)
       6. home-recruitment "Streamline Recruitment with Expert Support", 4 cards (lavender band)
       7. home-plans      "Choose Your Plan", job posting plans from PlanCatalog (light blue; shows sample plans until the database is connected)   --}}
@section('hide_sidebar', '1')

@section('content')
<div class="home eh-page">
    <x-employer.home-hero />
    <x-employer.home-register />
    <x-home.trusted-by />
    <x-employer.home-why />
    <x-employer.home-steps />
    <x-employer.home-solutions />
    <x-employer.home-recruitment />
    <x-employer.home-plans />
    <x-employer.home-benefits />
    <x-employer.home-testimonials />
    <x-employer.home-connect />
    <x-employer.home-blogs />
    <x-employer.home-faq />
</div>
@endsection
