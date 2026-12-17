@extends('layouts.admin')
@section('title', 'Depreciation')
@section('content')
<div class="header-title">
    <div><h1>📉 Depreciation & Replacement Planning</h1>
        <p>Straight-line depreciation. Replacement advice uses asset age, useful life and total repair cost.</p></div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Total Purchase Value</div><div class="stat-value">৳ {{ number_format($totalCost, 0) }}</div></div>
    <div class="stat-card green"><div class="stat-title">Current Book Value</div><div class="stat-value">৳ {{ number_format($totalBook, 0) }}</div></div>
    <div class="stat-card orange"><div class="stat-title">Total Depreciation</div><div class="stat-value">৳ {{ number_format($totalCost - $totalBook, 0) }}</div></div>
    <div class="stat-card red"><div class="stat-title">Need Replacement</div><div class="stat-value">{{ $replaceCount }}</div>
        @if ($missingCount)<div class="stat-sub">{{ $missingCount }} asset(s) missing price / life data</div>@endif</div>
</div>

<div class="panel">
    <div class="panel-title">📋 Asset Value Report</div>
    <div class="table-responsive" style="margin-top:12px"><table>
        <thead><tr><th>Asset</th><th>Age</th><th>Purchase</th><th>Life</th><th>Annual Dep.</th><th>Book Value</th><th>Repair Cost</th><th>Advice</th></tr></thead>
        <tbody>
        @forelse ($assets as $a)
            @php($adv = $a->replacementAdvice())
            <tr>
                <td><a class="lnk" href="{{ route('assets.details', $a->code) }}">{{ $a->name }}</a> <span class="muted">({{ $a->code }})</span></td>
                <td>{{ $a->ageInYears() !== null ? number_format($a->ageInYears(), 1) . ' y' : '—' }}</td>
                <td>{{ $a->purchase_price ? '৳ ' . number_format((float) $a->purchase_price, 0) : '—' }}</td>
                <td>{{ $a->useful_life_years ? $a->useful_life_years . ' y' : '—' }}</td>
                <td>{{ $a->annualDepreciation() !== null ? '৳ ' . number_format($a->annualDepreciation(), 0) : '—' }}</td>
                <td><b>{{ $a->bookValue() !== null ? '৳ ' . number_format($a->bookValue(), 0) : '—' }}</b></td>
                <td>৳ {{ number_format($a->repairCost(), 0) }}</td>
                <td>@if ($adv)<span class="badge {{ $adv[1] }}">{{ $adv[0] }}</span>@else<a class="lnk" href="{{ route('assets.details', $a->code) }}">Add details</a>@endif</td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No assets</td></tr>
        @endforelse
        </tbody></table></div>
</div>
@endsection