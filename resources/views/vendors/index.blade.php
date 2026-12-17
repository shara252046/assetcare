@extends('layouts.admin')
@section('title', 'Vendors')
@section('content')
<div class="header-title">
    <div><h1>🏢 Vendors & Service Providers</h1><p>Who supplied and who services your assets, with contact and agreement info.</p></div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Total Vendors</div><div class="stat-value">{{ $vendors->count() }}</div></div>
    <div class="stat-card green"><div class="stat-title">Active Agreements</div>
        <div class="stat-value">{{ $vendors->filter(fn ($v) => $v->agreement_end && $v->agreement_end->gte(today()))->count() }}</div></div>
    <div class="stat-card purple"><div class="stat-title">Services Done</div><div class="stat-value">{{ $vendors->sum('tickets_count') }}</div></div>
</div>

<div class="panel">
    <div class="panel-title">➕ Add Vendor</div>
    <form method="POST" action="{{ route('vendors.store') }}" style="margin-top:16px">
        @csrf
        @include('vendors._form', ['v' => null])
        <button class="btn btn-primary" style="margin-top:18px">Add Vendor</button>
    </form>
</div>

<div class="panel">
    <div class="panel-title">📋 Vendor List</div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>Vendor</th><th>Trade</th><th>Phone</th><th>Email</th><th>Agreement</th><th>Assets</th><th>Services</th></tr></thead>
            <tbody>
            @forelse ($vendors as $v)
                @php([$aText, $aClass] = $v->agreementState())
                <tr>
                    <td><a class="lnk" href="{{ route('vendors.show', $v) }}">{{ $v->name }}</a><div class="muted">{{ $v->company }}</div></td>
                    <td>{{ $v->trade ?? '—' }}</td>
                    <td>{{ $v->phone ?? '—' }}</td>
                    <td>{{ $v->email ?? '—' }}</td>
                    <td><span class="badge {{ $aClass }}">{{ $aText }}</span></td>
                    <td>{{ $v->assets_count }}</td>
                    <td>{{ $v->tickets_count }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No vendors yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection