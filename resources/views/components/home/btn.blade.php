{{-- ONE button for the home page ("Register Now", "View All Articles", ...): <x-home.btn :href="route('jobs.index')">Browse jobs</x-home.btn>
     Look: css/pages/home.css -> .hm-btn + .hm-btn--pill. Change it there and every button changes. --}}
@props(['href' => '#'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'hm-btn hm-btn--pill']) }}>
    <span>{{ $slot }}</span>
    <span class="hm-btn-ic" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
</a>
