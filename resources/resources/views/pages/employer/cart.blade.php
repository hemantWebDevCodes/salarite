@extends('layouts.employer')
@section('title', 'Cart | Salarite')
@section('bodyClass', 'emp-dash sp-page ct-page')

@php
    use App\Services\PlanCatalog as P;

    $money = fn ($n) => '₹'.number_format((float) $n, 2);
@endphp

@section('content')
<div class="ct-wrap">
    <a class="sp-back" href="{{ route('employer.plans', ['tab' => 'job-posting']) }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Explore more plans</a>

    <header class="ct-head">
        <span class="sp-eyebrow"><i class="bi bi-cart3" aria-hidden="true"></i> Checkout</span>
        <h1>Your Cart</h1>
        <p>Review your plan, apply a coupon and pay securely.</p>
    </header>

    @if (session('status'))
        <div class="sp-flash" role="status"><i class="bi bi-check-circle-fill"></i><span>{{ session('status') }}</span></div>
    @endif

    @if (! $plan)
        {{-- empty cart --}}
        <section class="ct-empty">
            <span class="ct-empty-ic"><i class="bi bi-cart-x" aria-hidden="true"></i></span>
            <h2>Your cart is empty</h2>
            <p>Pick a job posting plan and it will show up here.</p>
            <a class="sp-btn sp-btn-primary sp-btn-lg" href="{{ route('employer.plans', ['tab' => 'job-posting']) }}"><i class="bi bi-grid-3x3-gap"></i> Explore plans</a>
        </section>
    @else
        <div class="ct-grid">
            {{-- left: plan in cart --}}
            <div class="ct-main">
                <section class="ct-item" aria-label="Plan in your cart">
                    <span class="ct-item-ic"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></span>
                    <div class="ct-item-body">
                        <div class="ct-item-top">
                            <div>
                                <h2>{{ $plan['name'] }}</h2>
                                <span class="ct-chip"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Job Posting plan</span>
                            </div>
                            <div class="ct-price" aria-label="Price">
                                <strong>{{ $money($plan['price']) }}</strong>
                                @if ($bill['percent'] > 0)
                                    <s>{{ $money($plan['mrp']) }}</s>
                                    <em class="ct-off">{{ $bill['percent'] }}% OFF</em>
                                @endif
                            </div>
                        </div>

                        <ul class="ct-specs">
                            @foreach ($plan['specs'] as $spec)
                                <li><i class="bi {{ $spec[0] }}" aria-hidden="true"></i><span>{{ $spec[1] }}</span><b>{{ $spec[2] }}</b></li>
                            @endforeach
                        </ul>

                        <form method="POST" action="{{ route('employer.cart.remove') }}" class="ct-item-actions">
                            @csrf
                            <button type="submit" class="ct-remove"><i class="bi bi-trash3" aria-hidden="true"></i> Remove</button>
                        </form>
                    </div>
                </section>

                <a class="sp-btn sp-btn-soft ct-back" href="{{ route('employer.plans', ['tab' => 'job-posting']) }}"><i class="bi bi-arrow-left"></i> Explore More Plans</a>
            </div>

            {{-- right: coupon + price breakup --}}
            <aside class="ct-side" aria-label="Order summary">
                <section class="ct-card">
                    <h2 class="ct-card-title"><i class="bi bi-ticket-perforated" aria-hidden="true"></i> Coupon code</h2>
                    <form method="POST" action="{{ route('employer.cart.coupon') }}" class="ct-coupon" novalidate>
                        @csrf
                        <div class="ct-coupon-row">
                            <input type="text" name="coupon" value="{{ old('coupon') }}" maxlength="30" placeholder="XXXX XXXX" autocomplete="off" aria-label="Coupon code" class="{{ $errors->has('coupon') ? 'is-invalid' : '' }}">
                            <button type="submit" class="sp-btn sp-btn-dark">Apply</button>
                        </div>
                        @error('coupon')<p class="ct-coupon-err"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</p>@enderror
                    </form>
                </section>

                <section class="ct-card">
                    <h2 class="ct-card-title"><i class="bi bi-receipt" aria-hidden="true"></i> Price details</h2>
                    <dl class="ct-bill">
                        <div><dt>Sub total</dt><dd>{{ $money($bill['sub_total']) }}</dd></div>
                        <div class="is-save"><dt>Discount</dt><dd>− {{ $money($bill['discount']) }}</dd></div>
                        <div><dt>GST (18%)</dt><dd>{{ $money($bill['gst']) }}</dd></div>
                        <div class="is-total"><dt>Total</dt><dd>{{ $money($bill['total']) }}</dd></div>
                    </dl>

                    @if ($bill['discount'] > 0)
                        <p class="ct-saving"><i class="bi bi-piggy-bank-fill" aria-hidden="true"></i> You are saving {{ $money($bill['discount']) }} on this plan.</p>
                    @endif

                    <form method="POST" action="{{ route('employer.plans.checkout') }}">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
                        <button type="submit" name="action" value="buy" class="sp-btn sp-btn-primary sp-btn-lg ct-pay"><i class="bi bi-lock-fill"></i> Checkout</button>
                    </form>
                    <p class="ct-secure"><i class="bi bi-shield-check" aria-hidden="true"></i> Secure payment. Your details are safe.</p>
                </section>
            </aside>
        </div>
    @endif
</div>
@endsection
