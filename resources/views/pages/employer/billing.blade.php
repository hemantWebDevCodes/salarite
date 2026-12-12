@extends('layouts.employer')
@section('title', 'Billing & Payments | Salarite')
@section('bodyClass', 'emp-dash')

@php
    $link = function (array $change = []) use ($tab, $q, $sort, $per) {
        $now = array_merge(['tab' => $tab, 'q' => $q, 'sort' => $sort, 'per' => $per, 'page' => null], $change);
        if ($now['tab'] === 'all') $now['tab'] = null;
        if ($now['sort'] === 'newest') $now['sort'] = null;
        if ((int) $now['per'] === 10) $now['per'] = null;

        return route('employer.billing', array_filter($now, fn ($v) => $v !== null && $v !== ''));
    };
    $pageUrl = fn ($n) => $link(['page' => $n]);
    $money = fn ($n) => '₹'.number_format($n, 2);
    $cards = [
        ['Total Paid', $money($stats['paid']), 'bi-check2-circle', 'c-green'],
        ['Pending Amount', $money($stats['due']), 'bi-hourglass-split', 'c-orange'],
        ['Invoices', str_pad((string) $stats['invoices'], 2, '0', STR_PAD_LEFT), 'bi-receipt', 'c-purple'],
        ['Last Payment', $stats['last'], 'bi-calendar-check-fill', 'c-blue'],
    ];
    $tabIcons = ['all' => 'bi-list-ul', 'completed' => 'bi-check-circle-fill', 'pending' => 'bi-clock-fill'];
@endphp

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board">
        <section class="emp-page-head">
            <div>
                <h1>Billing &amp; Payments</h1>
                <p>Track your invoices, payments and dues</p>
            </div>
            @if ($isSample)<span class="emp-sample">Sample data</span>@endif
        </section>

        @if (session('status'))<div class="tb-flash" role="status"><i class="bi bi-info-circle-fill"></i> {{ session('status') }}</div>@endif

        <section class="emp-kpis tb-kpis" aria-label="Summary">
            @foreach ($cards as $c)
                <div class="emp-kpi {{ $c[3] }}">
                    <span class="emp-kpi-ic"><i class="bi {{ $c[2] }}" aria-hidden="true"></i></span>
                    <div><span class="emp-kpi-label">{{ $c[0] }}</span><strong class="tb-kpi-val">{{ $c[1] }}</strong></div>
                </div>
            @endforeach
        </section>

        <section class="tb-card">
            <form class="tb-bar" action="{{ route('employer.billing') }}" method="get" role="search">
                @if ($tab !== 'all')<input type="hidden" name="tab" value="{{ $tab }}">@endif
                <div class="tb-tabs" role="tablist">
                    @foreach ($tabs as $k => $label)
                        <a class="tb-tab {{ $tab === $k ? 'active' : '' }}" href="{{ $link(['tab' => $k]) }}" @if ($tab === $k) aria-current="page" @endif>
                            <i class="bi {{ $tabIcons[$k] }}" aria-hidden="true"></i>{{ $label }} <b>{{ $counts[$k] }}</b>
                        </a>
                    @endforeach
                </div>
                <label class="tb-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{{ $q }}" placeholder="Search amount, date or invoice" maxlength="60" aria-label="Search invoices"></label>
                <select class="tb-select js-auto-submit" name="sort" aria-label="Sort by">
                    @foreach ($sorts as $k => $label)<option value="{{ $k }}" @selected($sort === $k)>{{ $label }}</option>@endforeach
                </select>
                <select class="tb-select js-auto-submit" name="per" aria-label="Rows per page">
                    @foreach ([10, 20, 50] as $n)<option value="{{ $n }}" @selected($per === $n)>{{ $n }} rows</option>@endforeach
                </select>
                <button class="tb-find" type="submit"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Search</span></button>
            </form>

            <div class="tb-wrap">
                <table class="tb">
                    <thead>
                        <tr><th>Invoice</th><th>Created At</th><th>Amount</th><th>Status</th><th class="tb-r">Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td data-label="Invoice">
                                    <span class="tb-name"><span class="tb-ic"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i></span>
                                        <span><b>{{ $r['order_no'] }}</b><small>{{ $r['name'] }}</small></span></span>
                                </td>
                                <td data-label="Created At"><span class="tb-two"><b>{{ date('j M Y', strtotime($r['created_at'])) }}</b><small>{{ date('h:i A', strtotime($r['created_at'])) }}</small></span></td>
                                <td data-label="Amount"><strong class="tb-amt">₹{{ number_format($r['amount'], 2) }}</strong></td>
                                <td data-label="Status"><span class="tb-pill is-{{ $r['status'] }}"><i></i>{{ ucfirst($r['status']) }}</span></td>
                                <td data-label="Action" class="tb-r">
                                    @if ($r['status'] === 'completed')
                                        <a class="tb-btn is-dl" href="{{ route('employer.billing.invoice', $r['id']) }}"><i class="bi bi-download" aria-hidden="true"></i> Download Invoice</a>
                                    @elseif ($r['status'] === 'pending')
                                        <a class="tb-btn is-pay" href="{{ route('employer.billing.pay', $r['id']) }}"><i class="bi bi-credit-card-2-front" aria-hidden="true"></i> Pay Now</a>
                                    @else
                                        <span class="tb-none">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="tb-empty-row"><td colspan="5">
                                <div class="tb-empty"><span><i class="bi bi-receipt"></i></span><h2>No invoices found</h2><p>{{ ($q !== '' || $tab !== 'all') ? 'Try another search, or clear the filters.' : 'Your invoices will show up here.' }}</p>
                                    @if ($q !== '' || $tab !== 'all')<a class="btn btn-outline-primary" href="{{ route('employer.billing') }}">Clear filters</a>@endif</div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('components.employer.table-pagination')
        </section>
    </div>
</div>
@endsection
