@extends('layouts.admin')
@section('title', $asset->code)
@section('content')
@php
    $advice = $asset->replacementAdvice();
    $steps = \App\Models\Asset::STATUSES;
    $cur = array_search($asset->status, $steps, true);
    $book = $asset->bookValue();
    $age = $asset->ageInYears();
@endphp
<div class="header-title">
    <div><h1>{{ $asset->name }} <span class="muted">({{ $asset->code }})</span>
        <span class="badge {{ $asset->statusClass() }}">{{ $asset->status }}</span></h1>
        <p>Asset registry · lifecycle · depreciation</p></div>
    <div class="row">
        <a class="btn btn-outline" href="{{ route('assets.history', $asset->code) }}">📜 Service History</a>
        <a class="btn btn-primary" href="{{ route('admin.home') }}">← All Assets</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Age</div><div class="stat-value">{{ $age !== null ? number_format($age, 1) . ' yrs' : '—' }}</div></div>
    <div class="stat-card green"><div class="stat-title">Current Book Value</div><div class="stat-value">{{ $book !== null ? '৳ ' . number_format($book, 0) : '—' }}</div>
        <div class="stat-sub">Purchase: {{ $asset->purchase_price ? '৳ ' . number_format((float) $asset->purchase_price, 0) : '—' }}</div></div>
    <div class="stat-card orange"><div class="stat-title">Total Repair Cost</div><div class="stat-value">৳ {{ number_format($asset->repairCost(), 0) }}</div></div>
    <div class="stat-card purple"><div class="stat-title">Replacement Advice</div>
        <div style="margin-top:10px">@if ($advice)<span class="badge {{ $advice[1] }}">{{ $advice[0] }}</span>@else<span class="muted">Add purchase date & useful life</span>@endif</div></div>
</div>

<div class="panel">
    <div class="panel-title">🔄 Lifecycle</div>
    <div class="stepper" style="margin-top:14px">
        @foreach ($steps as $i => $s)
            <div class="step {{ $cur === $i ? 'on' : ($cur !== false && $i < $cur ? 'done' : '') }}">{{ $s }}</div>
        @endforeach
    </div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">🧾 Purchase & Depreciation</div>
        <p class="panel-desc">Straight-line method: (Purchase price − Salvage value) ÷ Useful life.
            @if ($asset->annualDepreciation() !== null) Estimated annual depreciation: <b>৳ {{ number_format($asset->annualDepreciation(), 0) }}</b>. @endif</p>
        <form method="POST" action="{{ route('assets.details.update', $asset->code) }}">
            @csrf @method('PATCH')
            <div class="form-row">
                <div class="fg"><label>Brand</label><input name="brand" maxlength="50" value="{{ old('brand', $asset->brand) }}"></div>
                <div class="fg"><label>Serial Number</label><input name="serial_number" maxlength="80" value="{{ old('serial_number', $asset->serial_number) }}"></div>
            </div>
            <div class="form-row" style="margin-top:14px">
                <div class="fg"><label>Location</label><input name="location" maxlength="100" value="{{ old('location', $asset->location) }}"></div>
                <div class="fg"><label>Supplier (Vendor)</label>
                    <select name="vendor_id"><option value="">— None —</option>
                        @foreach ($vendors as $v)
                            <option value="{{ $v->id }}" @selected((int) old('vendor_id', $asset->vendor_id) === $v->id)>{{ $v->name }}{{ $v->company ? ' · ' . $v->company : '' }}</option>
                        @endforeach
                    </select></div>
            </div>
            <div class="form-row" style="margin-top:14px">
                <div class="fg"><label>Purchase Date</label><input type="date" name="purchase_date" max="{{ today()->toDateString() }}" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}"></div>
                <div class="fg"><label>Purchase Price (৳)</label><input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $asset->purchase_price) }}"></div>
            </div>
            <div class="form-row" style="margin-top:14px">
                <div class="fg"><label>Useful Life (years)</label><input type="number" min="1" max="50" name="useful_life_years" value="{{ old('useful_life_years', $asset->useful_life_years) }}"></div>
                <div class="fg"><label>Salvage Value (৳)</label><input type="number" step="0.01" min="0" name="salvage_value" value="{{ old('salvage_value', $asset->salvage_value) }}"></div>
            </div>
            <button class="btn btn-primary" style="margin-top:18px">Save Details</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-title">🔁 Change Lifecycle Status</div>
        <form method="POST" action="{{ route('assets.status', $asset->code) }}">
            @csrf
            <label>New Status</label>
            <select name="status">
                @foreach ($steps as $s)<option @selected($asset->status === $s)>{{ $s }}</option>@endforeach
            </select>
            <label>Note (optional)</label>
            <input name="note" maxlength="255" placeholder="e.g. Handed over to HR">
            <button class="btn btn-primary" style="margin-top:16px">Update Status</button>
        </form>

        <div class="panel-title" style="margin-top:28px">🕒 Status History</div>
        <ul class="timeline" style="margin-top:14px">
            @forelse ($logs as $l)
                <li><b>{{ $l->from_status ?? 'New' }} → {{ $l->to_status }}</b>
                    <div class="muted">{{ $l->created_at->format('d M Y, h:i A') }} · {{ $l->changed_by ?? 'System' }}{{ $l->note ? ' · ' . $l->note : '' }}</div></li>
            @empty
                <li class="muted">No status changes yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection