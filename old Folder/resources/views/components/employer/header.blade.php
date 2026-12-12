<header class="topbar">
    @php($supportPhone = $account['support_phone'] ?? config('employer.support_phone'))
    <div class="topbar-inner">
        <div class="d-flex align-items-center gap-3">
            {{-- dashboard menu button, only on phone and tablet --}}
            <button class="icon-btn emp-menu" type="button" id="empMenu" aria-label="Open menu" aria-controls="empSidebar" aria-expanded="false"><i class="bi bi-list" aria-hidden="true"></i></button>
            <a class="brand brand-logo" href="{{ route('employer.dashboard') }}" aria-label="Salarite employer home">
                <img src="{{ asset('images/logo.png') }}" alt="Salarite">
            </a>
            <span class="emp-badge"><i class="bi bi-buildings" aria-hidden="true"></i> For Employers</span>
        </div>

        {{-- Apne links yahan lagaiye --}}
        <div class="topbar-actions">
            @if (session()->has('employer_cart_plan'))
                <a class="emp-top-link emp-cart-link" href="{{ route('employer.cart') }}" aria-label="View employer cart">
                    <i class="bi bi-cart3" aria-hidden="true"></i><span>Cart</span>
                    <span class="emp-cart-count">1</span>
                </a>
            @endif
            <a class="emp-top-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone) }}" aria-label="Call support"><i class="bi bi-question-circle" aria-hidden="true"></i><span>Help</span></a>
            <a class="emp-top-link" href="#" aria-label="Logout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Logout</span></a>
        </div>
    </div>
</header>
