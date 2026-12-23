@extends('layouts.admin')
@section('title', 'Downtime')
@section('content')
@php
    $max = max(1, $r['rows']->max(fn ($x) => $x['planned'] + $x['unplanned']));
@endphp

<div class="header-title">
    <div>
        <h1>⏱️ Asset Downtime Tracking</h1>
        <p>Unplanned = issue reports · Planned = scheduled maintenance. Based on ticket open → resolved time.</p>
    </div>
    <div class="row">
        @foreach ([7 => '7 days', 30 => '30 days', 90 => '90 days', 365 => '1 year'] as $d => $label)
            <a href="{{ route('downtime.index', ['days' => $d]) }}" class="btn btn-sm {{ $r['days'] === $d ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card green"><div class="stat-title">Asset Availability</div><div class="stat-value">{{ $r['availability'] }}%</div></div>
    <div class="stat-card red"><div class="stat-title">Unplanned Downtime</div><div class="stat-value">{{ $r['unplannedTotal'] }} h</div></div>
    <div class="stat-card purple"><div class="stat-title">Planned Downtime</div><div class="stat-value">{{ $r['plannedTotal'] }} h</div></div>
    <div class="stat-card orange"><div class="stat-title">Incidents</div><div class="stat-value">{{ $r['incidents'] }}</div></div>
</div>

<div class="panel">
    <div class="panel-title">🔥 Most Problematic Assets</div>
    <div style="margin-top:14px">
        @if ($r['problematic']->isEmpty())
            <p class="muted">🎉 No unplanned downtime in this period.</p>
        @else
            @foreach ($r['problematic'] as $row)
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--card-border);font-size:14px">
                    <a class="lnk" href="{{ route('assets.details', $row['asset']->code) }}">{{ $row['asset']->name }} ({{ $row['asset']->code }})</a>
                    <span><b>{{ $row['unplanned'] }} h</b> · {{ $row['incidents'] }} incident(s)</span>
                </div>
            @endforeach
        @endif
    </div>
</div>

<div class="panel">
    <div class="panel-title">📊 Downtime by Asset (last {{ $r['days'] }} days)</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead>
                <tr>
                    <th>Asset</th><th>Planned (h)</th><th>Unplanned (h)</th>
                    <th style="width:28%">Planned vs Unplanned</th><th>Incidents</th><th>Availability</th>
                </tr>
            </thead>
            <tbody>
                @if ($r['rows']->isEmpty())
                    <tr><td colspan="6" class="empty">No assets</td></tr>
                @else
                    @foreach ($r['rows'] as $row)
                        @php
                            $plannedW = $row['planned'] / $max * 100;
                            $unplannedW = $row['unplanned'] / $max * 100;
                            $availClass = $row['availability'] >= 95 ? 'bg-green' : ($row['availability'] >= 85 ? 'bg-yellow' : 'bg-red');
                        @endphp
                        <tr>
                            <td>
                                <a class="lnk" href="{{ route('assets.details', $row['asset']->code) }}">{{ $row['asset']->name }}</a>
                                <span class="muted">({{ $row['asset']->code }})</span>
                            </td>
                            <td>{{ $row['planned'] }}</td>
                            <td>{{ $row['unplanned'] }}</td>
                            <td>
                                <div class="bar" style="display:flex">
                                    <i class="p" style="width: {{ $plannedW }}%"></i>
                                    <i class="r" style="width: {{ $unplannedW }}%"></i>
                                </div>
                            </td>
                            <td>{{ $row['incidents'] }}</td>
                            <td><span class="badge {{ $availClass }}">{{ $row['availability'] }}%</span></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <p class="muted" style="margin-top:12px">🟣 Planned &nbsp; 🔴 Unplanned</p>
</div>
@endsection