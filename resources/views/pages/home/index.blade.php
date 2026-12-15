@extends('layouts.app')
@section('title', 'Salarite | Find Your Dream Job in Start-ups and MSMEs')

{{-- Home page: no candidate sidebar. Sections are in components/home/*  (order here = order on the page) --}}
@section('hide_sidebar', '1')

@section('content')
<div class="home">
    <x-home.dream-job-search />
    <x-home.why-salarite />
</div>
@endsection
