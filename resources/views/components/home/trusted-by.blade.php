{{--
    Home section 2: "Companies that trust Salarite" - auto-sliding partner logos (white band under the hero).
    Style: resources/css/pages/home.css (.hm-trust)   |   Slider: components/logo-slider.blade.php + js/shared/logo-slider.js
--}}
@php
    // [image file in public/images/home, alt, width, height]  -> shown in the reusable <x-logo-slider>
    $partners = collect([
        ['partner-rena.png',    'Rena Technologies',   136, 52],
        ['partner-precise.png', 'Precise Automation',  130, 84],
        ['partner-sarvam.png',  'Sarvam Mart',         112, 64],
        ['partner-taurus.png',  'Taurus Spices Mills', 130, 65],
        ['partner-aavas.png',   'Aavas Financiers',    138, 55],
        ['partner-smc.png',     'SMC Finance',         134, 49],
    ])->map(fn ($p) => [asset('images/home/' . $p[0]), $p[1], $p[2], $p[3]])->all();
@endphp
<section class="hm-section hm-trust" aria-labelledby="hmTrustTitle">
    <div class="hm-wrap">
        <p class="hm-trust-title" id="hmTrustTitle">Companies that trust Salarite</p>
        <x-logo-slider :items="$partners" label="Companies that trust Salarite" />
    </div>
</section>
