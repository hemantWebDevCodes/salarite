{{--
    REUSABLE "grid on desktop, swipe slider on phones" strip.   CSS: css/shared/grid-slider.css   JS: js/shared/grid-slider.js

        <x-grid-slider label="Companies" :cols="6" :cols-md="3" slide="44%">
            <li>...</li>
            <li>...</li>
        </x-grid-slider>

    Props
        label     accessible name of the strip
        cols      columns on screens >= 1200px
        cols-md   columns on 768-1199px
        cols-sm   columns on 768-991px (default: same as cols-md)
        slide     card width on a phone (% of the strip), default 46% (about 2 cards visible)
        slide-xs  card width under 480px, default 62% (about 1.5 cards visible)
        autoplay  seconds between automatic slides while it is a slider (phone); 0 = off (default). Pauses on touch / hover / focus.
    The slot must be <li> items. Give the strip your own class for the look: <x-grid-slider class="my-strip">
--}}
@props(['label' => 'Items', 'cols' => 4, 'colsMd' => 2, 'colsSm' => null, 'slide' => '46%', 'slideXs' => '62%', 'autoplay' => 0])
@php
    $vars = '--gs-cols:' . (int) $cols . ';--gs-cols-md:' . (int) $colsMd . ';--gs-cols-sm:' . (int) ($colsSm ?? $colsMd) . ';--gs-slide:' . $slide . ';--gs-slide-xs:' . $slideXs;
@endphp
<div {{ $attributes->class(['gs'])->merge(['style' => $vars, 'data-gs' => '', 'data-gs-autoplay' => (int) $autoplay ?: null, 'role' => 'region', 'aria-roledescription' => 'carousel', 'aria-label' => $label]) }}>
    <ul class="gs-track" role="list">
        {{ $slot }}
    </ul>
</div>
