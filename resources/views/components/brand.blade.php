{{-- Salarite logo (icon + name). Candidate and employer header dono yahi use karte hain.
     Logo badalna ho to sirf public/images/salarite-logo.svg replace karein. Optional: $href --}}
<a class="hd-brand" href="{{ $href ?? url('/') }}" aria-label="Salarite home">
    <img src="{{ asset('images/salarite-logo.svg') }}" alt="" width="34" height="34">
    <span>Salarite</span>
</a>
