{{--
    EMPLOYER HOME: "Choose Your Plan" - job posting plans, shown after "Streamline Recruitment with Expert Support".
    Plans come from App\Services\PlanCatalog::jobPlans() (same data as View All Plans). While that returns nothing
    (no database yet) the plans in $fallback below are shown, so the section is never empty.  TODO: delete $fallback once the DB is connected.
    Desktop = 3 cards. Tablet / phone = the common <x-grid-slider> with AUTO SLIDE (autoplay="4").
    Style: css/pages/employer-home.css (eh-pl*, eh-plan*)
--}}
@php
    $sample = app()->environment('local') || (bool) config('employer.show_sample');
    $plans  = \App\Services\PlanCatalog::jobPlans($sample);
    $fromCatalog = count($plans) > 0;

    if (! $fromCatalog) {
        // TODO: remove when PlanCatalog::jobPlans() reads the database. Values are the plans currently on the live site.
        $fallbackSpecs = fn (string $validity, int $jobs) => [
            ['bi-calendar3', 'Validity', $validity],
            ['bi-briefcase', 'No. of jobs', (string) $jobs],
            ['bi-people', 'User access', 'Unlimited'],
            ['bi-clock-history', 'Job active for', '30 days from posting'],
        ];
        $plans = [
            ['id' => 1, 'name' => 'QuickHire', 'price' => 2999, 'mrp' => 4999,  'featured' => false, 'specs' => $fallbackSpecs('1 Month', 2)],
            ['id' => 2, 'name' => 'SwiftHire', 'price' => 4999, 'mrp' => 9999,  'featured' => true,  'specs' => $fallbackSpecs('2 Months', 4)],
            ['id' => 3, 'name' => 'PowerHire', 'price' => 6249, 'mrp' => 12499, 'featured' => false, 'specs' => $fallbackSpecs('3 Months', 5)],
        ];
    }
    $register = \Illuminate\Support\Facades\Route::has('employer.registration') ? route('employer.registration') : '#';
    $phone  = config('employer.support_phone', '+91 8905987208');
    $canCheckout = \Illuminate\Support\Facades\Route::has('employer.plans.checkout');
    $allPlans = \Illuminate\Support\Facades\Route::has('employer.plans') ? route('employer.plans') : '#';
@endphp
@if (count($plans))
<section class="hm-section eh-pl" id="plans" aria-labelledby="ehPlTitle">
    <div class="hm-wrap">
        <header class="hm-head">
            <h2 class="hm-title" id="ehPlTitle">Choose Your <em>Plan</em></h2>
            <p class="hm-sub">Pick a plan and start posting jobs right away.</p>
        </header>

        <x-grid-slider class="eh-pl-grid" label="Job posting plans" :cols="3" :cols-md="3" slide="58%" slide-xs="84%" :autoplay="4">
            @foreach ($plans as $plan)
                @php
                    $pct  = \App\Services\PlanCatalog::discount($plan);
                    $free = (float) $plan['price'] <= 0;
                @endphp
                <li>
                    {{-- same card as View All Plans in the dashboard (employer/plan-card.blade.php) --}}
                    <article class="eh-plan {{ ! empty($plan['featured']) ? 'is-featured' : '' }}">
                        @if (! empty($plan['featured']))
                            <span class="eh-plan-flag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Most popular</span>
                        @endif

                        <header class="eh-plan-head">
                            <h3>{{ $plan['name'] }}</h3>
                            @if ($pct > 0)<span class="eh-plan-off">{{ $pct }}% OFF</span>@endif
                        </header>

                        <div class="eh-plan-price" aria-label="Price">
                            @if ($free)
                                <strong>Free</strong>
                            @else
                                <small>₹</small><strong>{{ \App\Services\PlanCatalog::inr($plan['price']) }}</strong>
                            @endif
                            @if ($pct > 0)<s>₹{{ \App\Services\PlanCatalog::inr($plan['mrp']) }}</s>@endif
                        </div>

                        <ul class="eh-plan-specs">
                            @foreach ($plan['specs'] as $spec)
                                <li><i class="bi {{ $spec[0] }}" aria-hidden="true"></i><span>{{ $spec[1] }}</span><b>{{ $spec[2] }}</b></li>
                            @endforeach
                        </ul>

                        @if ($fromCatalog)
                            <form class="eh-plan-actions" method="POST" action="{{ $canCheckout ? route('employer.plans.checkout') : '#' }}">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
                                <button type="submit" name="action" value="cart" class="eh-plan-btn is-soft"><i class="bi bi-cart3" aria-hidden="true"></i> Add To Cart</button>
                                <button type="submit" name="action" value="buy" class="eh-plan-btn is-primary">Buy Now</button>
                            </form>
                        @else
                            {{-- no database plans yet: send the visitor to register first --}}
                            <div class="eh-plan-actions">
                                <a class="eh-plan-btn is-soft" href="{{ $register }}"><i class="bi bi-cart3" aria-hidden="true"></i> Add To Cart</a>
                                <a class="eh-plan-btn is-primary" href="{{ $register }}">Buy Now</a>
                            </div>
                        @endif
                    </article>
                </li>
            @endforeach
        </x-grid-slider>

        <div class="eh-pl-all"><x-home.btn :href="$allPlans">View All Plans</x-home.btn></div>

        <p class="eh-pl-call">Want a Customized Plan? <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><i class="bi bi-telephone-fill" aria-hidden="true"></i> Contact us at {{ $phone }}</a></p>
    </div>
</section>
@endif
