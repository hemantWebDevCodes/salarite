{{--
    REUSABLE auto-sliding logo strip (Splide.js + AutoScroll: endless, pauses on hover, edge fade).
    JS: resources/js/shared/logo-slider.js (auto-starts on every .js-logo-slider)   Style: resources/css/shared/logo-slider.css

    Use anywhere:
        <x-logo-slider :items="$logos" />
        <x-logo-slider :items="$logos" :speed="1.5" direction="right" label="Our clients" />

    $logos = [ [image url, alt text, width, height], ... ]   (width / height are optional)

    Props:
        items      list of logos (see above)
        speed      pixels per frame (bigger = faster), default 1
        direction  left (default) | right
        label      accessible name of the strip
--}}
@props(['items' => [], 'speed' => 1, 'direction' => 'left', 'label' => 'Logos'])
@if (count($items))
<div {{ $attributes->class(['ls', 'splide', 'js-logo-slider']) }} data-speed="{{ (float) $speed }}" data-direction="{{ $direction }}" role="region" aria-label="{{ $label }}">
    <div class="splide__track">
        <ul class="splide__list">
            @foreach ($items as $item)
                @php [$src, $alt, $w, $h] = array_pad($item, 4, null); @endphp
                <li class="splide__slide ls-item">
                    <img src="{{ $src }}" alt="{{ $alt }}" @if ($w) width="{{ $w }}" @endif @if ($h) height="{{ $h }}" @endif loading="lazy" draggable="false">
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
