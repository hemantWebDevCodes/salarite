{{--
    One plan card.
    $plan     : array from App\Services\PlanCatalog
    $kind     : 'job' (Add To Cart / Buy Now) or 'consult' (Inquiry Now -> callback popup)
    $service  : service name for the callback popup, e.g. "Virtual HR" (consult only)
--}}
@php
    $pct = \App\Services\PlanCatalog::discount($plan);
    $free = (float) $plan['price'] <= 0;
@endphp
<article class="sp-plan {{ ! empty($plan['featured']) ? 'is-featured' : '' }}">
    @if (! empty($plan['featured']))
        <span class="sp-plan-flag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Most popular</span>
    @endif

    <header class="sp-plan-head">
        <div class="sp-plan-name">
            <h3>{{ $plan['name'] }}</h3>
            @if (! empty($plan['tag']))<span class="sp-tag">{{ $plan['tag'] }}</span>@endif
        </div>
        @if ($pct > 0)<span class="sp-off">{{ $pct }}% OFF</span>@endif
    </header>

    <div class="sp-price" aria-label="Price">
        @if ($free)
            <strong>Free</strong>
        @else
            <small>₹</small><strong>{{ \App\Services\PlanCatalog::inr($plan['price']) }}</strong>
        @endif
        @if ($pct > 0)<s>₹{{ \App\Services\PlanCatalog::inr($plan['mrp']) }}</s>@endif
    </div>

    @if ($kind === 'job')
        <ul class="sp-specs">
            @foreach ($plan['specs'] as $spec)
                <li><i class="bi {{ $spec[0] }}" aria-hidden="true"></i><span>{{ $spec[1] }}</span><b>{{ $spec[2] }}</b></li>
            @endforeach
        </ul>

        <form class="sp-plan-actions" method="POST" action="{{ route('employer.plans.checkout') }}">
            @csrf
            <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
            <button type="submit" name="action" value="cart" class="sp-btn sp-btn-soft"><i class="bi bi-cart3"></i> Add To Cart</button>
            <button type="submit" name="action" value="buy" class="sp-btn sp-btn-primary">Buy Now</button>
        </form>
    @else
        <ul class="sp-checks">
            @foreach ($plan['features'] as $feature)
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $feature }}</span></li>
            @endforeach
        </ul>

        <div class="sp-plan-actions is-single">
            <button type="button" class="sp-btn sp-btn-primary"
                    data-bs-toggle="modal" data-bs-target="#spCallbackModal"
                    data-service="{{ $service }}" data-plan-name="{{ $plan['name'] }}">
                <i class="bi bi-chat-dots"></i> Inquiry Now
            </button>
        </div>
    @endif
</article>
