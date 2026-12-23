@extends('layouts.employer')
@section('title', 'Users | Salarite')
@section('bodyClass', 'emp-dash')

@php
    $link = function (array $change = []) use ($type, $q, $status) {
        $now = array_merge(['type' => $type, 'q' => $q, 'status' => $status, 'page' => null], $change);
        if ((int) $now['type'] === 2) $now['type'] = null;

        return route('employer.users', array_filter($now, fn ($v) => $v !== null && $v !== ''));
    };
    $pageUrl = fn ($n) => $link(['page' => $n]);
    $isAdmins = $type === 1;
@endphp

@section('content')
<div class="app-shell emp-app-shell">
    @include('components.employer.sidebar')
    <div class="sidebar-backdrop" id="empBackdrop"></div>

    <div class="main-content emp-board">
        <section class="emp-page-head">
            <div>
                <h1>Users</h1>
                <p>Manage admins and employees who can use this account</p>
            </div>
            @if ($isSample)<span class="emp-sample">Sample data</span>@endif
            <button type="button" class="btn btn-primary emp-post" data-bs-toggle="modal" data-bs-target="#newEmployee"><i class="bi bi-plus-lg"></i> Create Employee</button>
        </section>

        @if (session('status'))<div class="tb-flash" role="status"><i class="bi bi-check-circle-fill"></i> {{ session('status') }}</div>@endif

        <section class="tb-card">
            <form class="tb-bar" action="{{ route('employer.users') }}" method="get" role="search">
                @if (! $isAdmins)<input type="hidden" name="type" value="2">@else<input type="hidden" name="type" value="1">@endif
                <div class="tb-tabs" role="tablist">
                    @foreach ($types as $k => $label)
                        <a class="tb-tab {{ $type === $k ? 'active' : '' }}" href="{{ $link(['type' => $k, 'q' => null, 'status' => null]) }}" @if ($type === $k) aria-current="page" @endif>
                            <i class="bi {{ $k === 1 ? 'bi-shield-check' : 'bi-people-fill' }}" aria-hidden="true"></i>{{ $label }} <b>{{ $counts[$k] }}</b>
                        </a>
                    @endforeach
                </div>
                <label class="tb-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{{ $q }}" placeholder="Search name, email or phone" maxlength="60" aria-label="Search users"></label>
                <select class="tb-select js-auto-submit" name="status" aria-label="Status">
                    <option value="">All status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
                <button class="tb-find" type="submit"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Search</span></button>
            </form>

            <div class="tb-wrap">
                <table class="tb">
                    <thead><tr><th>Name</th><th>Email</th><th>Contact Number</th><th>Is Manager</th><th>Status</th><th class="tb-r">Action</th></tr></thead>
                    <tbody>
                        @forelse ($rows as $u)
                            @php($ini = collect(explode(' ', $u['name']))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode(''))
                            <tr>
                                <td data-label="Name"><span class="tb-name"><span class="tb-av av-{{ ($u['id'] % 6) + 1 }}">{{ $ini }}</span><span><b>{{ $u['name'] }}</b><small>{{ $isAdmins ? 'Admin' : 'Employee' }}</small></span></span></td>
                                <td data-label="Email"><a class="tb-mail" href="mailto:{{ $u['email'] }}">{{ $u['email'] }}</a></td>
                                <td data-label="Contact Number">{{ $u['phone'] }}</td>
                                <td data-label="Is Manager">@if ($u['is_manager'])<span class="tb-tag is-yes"><i class="bi bi-person-badge-fill"></i> Manager</span>@else<span class="tb-none">—</span>@endif</td>
                                <td data-label="Status"><span class="tb-pill is-{{ $u['status'] === 'active' ? 'completed' : 'pending' }}"><i></i>{{ ucfirst($u['status']) }}</span></td>
                                <td data-label="Action" class="tb-r"><a class="tb-btn is-view" href="#" aria-label="View {{ $u['name'] }}"><i class="bi bi-eye" aria-hidden="true"></i> View</a></td>
                            </tr>
                        @empty
                            <tr class="tb-empty-row"><td colspan="6">
                                <div class="tb-empty"><span><i class="bi bi-people"></i></span><h2>No users found</h2><p>{{ ($q !== '' || $status !== '') ? 'Try another search, or clear the filters.' : 'Add your first teammate to get started.' }}</p>
                                    @if ($q !== '' || $status !== '')<a class="btn btn-outline-primary" href="{{ $link(['q' => null, 'status' => null]) }}">Clear filters</a>@endif</div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('components.employer.table-pagination')
        </section>
    </div>
</div>

{{-- Create employee --}}
<div class="modal fade tb-modal" id="newEmployee" tabindex="-1" aria-labelledby="newEmployeeTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('employer.users.store') }}" novalidate>
            @csrf
            <div class="modal-header">
                <h2 class="modal-title" id="newEmployeeTitle">Create Employee</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="field"><label class="form-label" for="ue_name">Full name <span class="text-danger">*</span></label>
                    <input class="form-control @error('name') is-invalid @enderror" id="ue_name" name="name" value="{{ old('name') }}" maxlength="80" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="field"><label class="form-label" for="ue_email">Email <span class="text-danger">*</span></label>
                    <input class="form-control @error('email') is-invalid @enderror" type="email" id="ue_email" name="email" value="{{ old('email') }}" maxlength="120" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="field"><label class="form-label" for="ue_phone">Contact number <span class="text-danger">*</span></label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="ue_phone" name="phone" value="{{ old('phone') }}" maxlength="15" inputmode="tel" required>@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <label class="tb-switch"><input type="checkbox" name="is_manager" value="1" @checked(old('is_manager'))><span></span> Make this employee a manager</label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus-fill"></i> Create Employee</button>
            </div>
        </form>
    </div>
</div>
@if ($errors->any())
    @push('scripts')<script>document.addEventListener('DOMContentLoaded',function(){var m=document.getElementById('newEmployee');if(m&&window.bootstrap){new bootstrap.Modal(m).show();}});</script>@endpush
@endif
@endsection
