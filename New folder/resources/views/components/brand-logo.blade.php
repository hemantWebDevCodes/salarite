{{--
    Salarite logo (header + footer, candidate + employer - sab jagah yahi).

    Logo file baad me yahan daalo (koi bhi ek extension chalega: svg / png / webp):
        public/images/logo.png        -> header ke liye (dark / colour logo)
        public/images/logo-white.png  -> footer ke liye (white logo, dark purple background par)

    File na mile to neeche ka text-logo fallback dikhta hai, kuch tootta nahi.

    Props: variant = dark | light, href, label
--}}
@props(['variant' => 'dark', 'href' => null, 'label' => 'Salarite home'])
@php
    $variant = $variant === 'light' ? 'light' : 'dark';
    $base    = $variant === 'light' ? 'logo-white' : 'logo';
    $src     = null;

    foreach (['svg', 'png', 'webp'] as $ext) {
        $path = public_path("images/{$base}.{$ext}");
        if (is_file($path)) {
            $src = asset("images/{$base}.{$ext}") . '?v=' . filemtime($path);
            break;
        }
    }
@endphp
<a href="{{ $href ?? url('/') }}" {{ $attributes->class(['sl-logo', "sl-logo--{$variant}"]) }} aria-label="{{ $label }}">
    @if ($src)
        <img class="sl-logo-img" src="{{ $src }}" alt="Salarite" decoding="async">
    @else
        <span class="sl-logo-text" aria-hidden="true">SALARITE<sup>&reg;</sup></span>
    @endif
</a>
