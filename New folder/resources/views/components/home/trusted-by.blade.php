{{--
    Home section 2: "Companies that trust Salarite".
    Endless auto-sliding logo strip (reusable <x-logo-slider>: Splide + AutoScroll, pauses on hover, drag to scroll).
    Style: css/pages/home.css (.hm-trust .ls)   |   Slider: components/logo-slider.blade.php + js/shared/logo-slider.js
    Logos live in public/images/home. To add one: put the file there and add a line to $partners.
--}}
@php
    // [image file in public/images/home, alt, width, height]
    $partners = [
        ['partner-rena.png',    'Rena Technologies',   136, 52],
        ['partner-precise.png', 'Precise Automation',  130, 84],
        ['partner-sarvam.png',  'Sarvam Mart',         112, 64],
        ['partner-taurus.png',  'Taurus Spices Mills', 130, 65],
        ['partner-aavas.png',   'Aavas Financiers',    138, 55],
        ['partner-smc.png',     'SMC Finance',         134, 49],
        ['Hdfc-Sales-Logo.png', 'HDFC Sales', 150, 50],
        ['Piramal-Logo.png', 'Piramal Capital & Housing Finance', 150, 50],
        ['Indostar-Logo.png', 'IndoStar', 150, 50],
        ['Cli-Logo.png', 'Clix', 128, 30],
        ['Savtantra-Logo.png', 'Svatantra', 150, 50],
    ];

    // <x-logo-slider> wants [image url, alt, width, height]
    $logos = array_map(fn ($p) => [asset('images/home/' . $p[0]), $p[1], $p[2], $p[3]], $partners);
@endphp
<section class="hm-section hm-trust" aria-labelledby="hmTrustTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <p class="hm-tr-badge"><span><i class="bi bi-shield-fill-check" aria-hidden="true"></i> Trusted by Leading Companies</span></p>
            <h2 class="hm-title" id="hmTrustTitle">Companies That Trust <em>Salarite</em></h2>
            <p class="hm-sub">Join the growing list of forward-thinking companies that hire with Salarite.</p>
        </header>

        <x-logo-slider class="hm-tr-strip" :items="$logos" :speed="0.8" label="Companies that trust Salarite" />
    </div>
</section>
