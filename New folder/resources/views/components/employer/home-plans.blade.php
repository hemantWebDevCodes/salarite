{{--
    EMPLOYER HOME: "Choose Your Plan" - job posting plans (same data as View All Plans: App\Services\PlanCatalog::jobPlans()).
    Desktop = 3 cards side by side. Tablet / phone = the common <x-grid-slider> with AUTO SLIDE (autoplay="4").
    Buttons post to the same employer.plans.checkout route the dashboard cards use. Style: css/pages/employer-home.css (eh-pl*).
    Section hides itself when there are no plans (production, until PlanCatalog::jobPlans() reads the database).
--}}
@php
    $sample = app()->environment('local') || (bool) config('employer.show_sample');
    $plans  = \App\Services\PlanCatalog::jobPlans($sample);
    $phone  = config('employer.support_phone', '+91 8905987208');
    $canCheckout = \Illuminate\Support\Facades\Route::has('employer.plans.checkout');
    $allPlans = \Illuminate\Support\Facades\Route::has('employer.plans') ? route('employer.plans') : '#';
@endphp
@if (count($plans))
<section class="hm-section eh-pl" id="plans" aria-labelledby="ehPlTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <h2 class="hm-title" id="ehPlTitle">Choose Your <em>Plan</em></h2>
        </header>

        <x-grid-slider class="eh-pl-grid" label="Job posting plans" :cols="3" :cols-md="3" slide="58%" slide-xs="84%" :autoplay="4">
            @foreach ($plans as $plan)
                @php
                    $pct   = \App\Services\PlanCatalog::discount($plan);
                    $free  = (float) $plan['price'] <= 0;
                    $specs = collect($plan['specs'])->pluck(2)->all();   // [validity, jobs, user access, job stays active]
                @endphp
                <li>
                    <article class="eh-plan {{ ! empty($plan['featured']) ? 'is-featured' : '' }}">
                        @if ($pct > 0)<span class="eh-plan-off" aria-label="{{ $pct }} percent off">{{ $pct }}%<br>OFF</span>@endif

                        <header class="eh-plan-head">
                            <h3>{{ $plan['name'] }}</h3>
                            <div class="eh-plan-price" aria-label="Price">
                                @if ($free)
                                    <strong>Free</strong>
                                @else
                                    <sup>₹</sup><strong>{{ \App\Services\PlanCatalog::inr($plan['price']) }}</strong>
                                @endif
                                @if ($pct > 0)<s>{{ \App\Services\PlanCatalog::inr($plan['mrp']) }}</s>@endif
                            </div>
                        </header>

                        <ul class="eh-plan-rows">
                            <li>Validity: {{ $specs[0] ?? '-' }}</li>
                            <li>No of Jobs: {{ $specs[1] ?? '-' }}</li>
                            <li>{{ $specs[2] ?? 'Unlimited' }} user Access</li>
                            <li>Job will be active {{ $specs[3] ?? '30 days from the date of posting' }}</li>
                        </ul>

                        <form class="eh-plan-actions" method="POST" action="{{ $canCheckout ? route('employer.plans.checkout') : '#' }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
                            <button type="submit" name="action" value="cart" class="eh-plan-btn">Add To Cart</button>
                            <button type="submit" name="action" value="buy" class="eh-plan-btn">Buy Now</button>
                        </form>
                    </article>
                </li>
            @endforeach
        </x-grid-slider>

        <div class="eh-pl-all"><x-home.btn :href="$allPlans">View All Plans</x-home.btn></div>

        <p class="eh-pl-call">Want a Customized Plan? <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><i class="bi bi-telephone-fill" aria-hidden="true"></i> Contact us at {{ $phone }}</a></p>
    </div>
</section>
@endif
