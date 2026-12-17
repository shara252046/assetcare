@extends('layouts.admin')
@section('title', 'Budget')
@section('content')
@php
    $barClass = fn ($p) => $p >= 100 ? 'r' : ($p >= 80 ? 'y' : 'g');
@endphp

<div class="header-title">
    <div>
        <h1>💰 Maintenance Budget</h1>
        <p>Set a monthly budget and track real spending from resolved tickets.</p>
    </div>
    <div class="row">
        <a class="btn btn-outline btn-sm" href="{{ route('budget.index', ['year' => $s['year'] - 1]) }}">← {{ $s['year'] - 1 }}</a>
        <b>{{ $s['year'] }}</b>
        <a class="btn btn-outline btn-sm" href="{{ route('budget.index', ['year' => $s['year'] + 1]) }}">{{ $s['year'] + 1 }} →</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-title">Monthly Budget</div>
        <div class="stat-value">৳ {{ number_format($s['monthly'], 0) }}</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-title">Yearly Budget</div>
        <div class="stat-value">৳ {{ number_format($s['yearly'], 0) }}</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-title">Total Repair Cost ({{ $s['year'] }})</div>
        <div class="stat-value">৳ {{ number_format($s['spentYear'], 0) }}</div>
    </div>
    <div class="stat-card {{ $s['remainingYear'] < 0 ? 'red' : 'green' }}">
        <div class="stat-title">Remaining (Year)</div>
        <div class="stat-value">৳ {{ number_format($s['remainingYear'], 0) }}</div>
    </div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">⚙️ Set Monthly Budget</div>
        <form method="POST" action="{{ route('budget.save') }}" style="margin-top:14px">
            @csrf
            <input type="hidden" name="year" value="{{ $s['year'] }}">
            <label>Monthly maintenance budget for {{ $s['year'] }} (৳)</label>
            <input type="number" step="0.01" min="0" name="monthly_amount" required value="{{ old('monthly_amount', $s['monthly']) }}">
            <button class="btn btn-primary" style="margin-top:16px">Save Budget</button>
        </form>
    </div>

    @if ($s['isCurrentYear'])
        <div class="panel">
            <div class="panel-title">📅 This Month ({{ now()->format('F') }})</div>

            @if ($s['monthly'] > 0)
                @php($p = $s['percentMonth'])
                <div style="display:flex;justify-content:space-between;margin:16px 0 8px;font-size:14px">
                    <span>Spent <b>৳ {{ number_format($s['spentMonth'], 0) }}</b></span>
                    <span>{{ $p }}% used</span>
                </div>
                <div class="bar"><i class="{{ $barClass($p) }}" @style(['width: ' . min(100, $p) . '%'])></i></div>
                <p style="margin-top:14px;font-size:22px;font-weight:700">
                    ৳ {{ number_format($s['remainingMonth'], 0) }} <span class="muted">remaining</span>
                </p>
            @else
                <p class="panel-desc" style="margin-top:14px">Set a monthly budget to see the remaining amount.</p>
            @endif
        </div>
    @endif
</div>

<div class="panel">
    <div class="panel-title">📈 Month by Month</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Spent</th>
                    <th>Budget</th>
                    <th>Remaining</th>
                    <th style="width:25%">Usage</th>
                </tr>
            </thead>
            <tbody>
                @for ($m = 1; $m <= 12; $m++)
                    @php
                        $spent = $s['months'][$m];
                        $pp = $s['monthly'] > 0 ? (int) round($spent / $s['monthly'] * 100) : 0;
                    @endphp
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::create($s['year'], $m, 1)->format('F') }}</td>
                        <td>৳ {{ number_format($spent, 0) }}</td>
                        <td>৳ {{ number_format($s['monthly'], 0) }}</td>
                        <td>{{ $s['monthly'] > 0 ? '৳ ' . number_format($s['monthly'] - $spent, 0) : '—' }}</td>
                        <td>
                            <div class="bar"><i class="{{ $barClass($pp) }}" @style(['width: ' . min(100, $pp) . '%'])></i></div>
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">🧰 Asset-wise Expenses (Top 10)</div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead><tr><th>Asset</th><th>Total Cost</th></tr></thead>
                <tbody>
                    @forelse ($s['byAsset'] as $row)
                        <tr>
                            <td>
                                <a class="lnk" href="{{ route('assets.details', $row['asset']->code) }}">{{ $row['asset']->name }}</a>
                                <span class="muted">({{ $row['asset']->code }})</span>
                            </td>
                            <td><b>৳ {{ number_format($row['total'], 0) }}</b></td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="empty">No expenses recorded</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title">🗂️ Category-wise Expenses</div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead><tr><th>Category</th><th>Total Cost</th></tr></thead>
                <tbody>
                    @forelse ($s['byCategory'] as $cat => $total)
                        <tr>
                            <td>{{ $cat }}</td>
                            <td><b>৳ {{ number_format($total, 0) }}</b></td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="empty">No expenses recorded</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection