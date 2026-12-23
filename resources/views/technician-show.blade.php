@extends('layouts.admin')
@section('title', $tech->name)
@section('content')
@php
    $cOpen = $counts->get('Open', 0);
    $cProg = $counts->get('In Progress', 0);
    $cDone = $counts->get('Resolved', 0);
    $cAll = $counts->sum();
    $filtering = $q !== '' || $status;
@endphp

<div class="header-title">
    <div>
        <h1>👷 {{ $tech->name }}</h1>
        <p>{{ $tech->phone ?? 'No phone' }} · {{ $tech->email ?? 'No email' }} · Joined {{ $tech->created_at->format('d M Y') }}</p>
    </div>
    <a href="{{ route('technicians.index') }}" class="btn btn-outline">← All Technicians</a>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Total Tickets</div><div class="stat-value">{{ $cAll }}</div></div>
    <div class="stat-card red"><div class="stat-title">Open</div><div class="stat-value">{{ $cOpen }}</div></div>
    <div class="stat-card orange"><div class="stat-title">In Progress</div><div class="stat-value">{{ $cProg }}</div></div>
    <div class="stat-card green"><div class="stat-title">Resolved</div><div class="stat-value">{{ $cDone }}</div></div>
    <div class="stat-card purple"><div class="stat-title">Total Work Cost</div><div class="stat-value">৳ {{ number_format($totalCost, 0) }}</div></div>
    <div class="stat-card"><div class="stat-title">Avg. Resolve Time</div><div class="stat-value">{{ $avgHours !== null ? $avgHours . ' h' : '—' }}</div></div>
    <div class="stat-card green"><div class="stat-title">SLA Met</div><div class="stat-value">{{ $slaPct !== null ? $slaPct . '%' : '—' }}</div></div>
</div>

<div class="panel">
    <div class="panel-title">🔍 Search this technician's work</div>
    <form method="GET" action="{{ route('technicians.show', $tech) }}" class="form-row" style="margin-top:12px">
        <div class="fg" style="flex:4">
            <input type="search" name="q" value="{{ $q }}" maxlength="60" placeholder="Asset name, code (AC-01), location, ticket no or problem...">
        </div>
        <div class="fg" style="max-width:190px">
            <select name="status" onchange="this.form.submit()">
                <option value="">All status</option>
                @foreach (['Open', 'In Progress', 'Resolved'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary" style="height:44px">Search</button>
        @if ($filtering)
            <a href="{{ route('technicians.show', $tech) }}" class="btn btn-outline" style="height:44px">Clear</a>
        @endif
    </form>
</div>

<div class="panel">
    <div class="panel-title">📦 Assets worked on <span class="badge bg-blue">{{ $assets->count() }}</span></div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead><tr><th>Asset</th><th>Category</th><th>Location</th><th>Tickets</th><th>Open</th><th>Cost</th><th>Last Work</th></tr></thead>
            <tbody>
                @if ($assets->isEmpty())
                    <tr><td colspan="7" class="empty">No asset work found</td></tr>
                @else
                    @foreach ($assets as $row)
                        <tr>
                            <td>
                                <a class="lnk" href="{{ route('assets.details', $row['asset']->code) }}">{{ $row['asset']->name }}</a>
                                <span class="muted">({{ $row['asset']->code }})</span>
                            </td>
                            <td>{{ $row['asset']->category }}</td>
                            <td>{{ $row['asset']->location ?? '—' }}</td>
                            <td><b>{{ $row['total'] }}</b></td>
                            <td>
                                @if ($row['open'] > 0)<span class="badge bg-yellow">{{ $row['open'] }}</span>@else<span class="muted">0</span>@endif
                            </td>
                            <td>৳ {{ number_format($row['cost'], 0) }}</td>
                            <td>{{ $row['last']->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-title">
        <span>🎫 Tickets <span class="badge bg-blue">{{ $tickets->count() }}</span></span>
        @if ($filtering)<span class="muted">Filtered · total {{ $cAll }}</span>@endif
    </div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead><tr><th>ID</th><th>Asset</th><th>Problem</th><th>Priority</th><th>SLA</th><th>Status</th><th>Cost</th><th>Date</th></tr></thead>
            <tbody>
                @if ($tickets->isEmpty())
                    <tr><td colspan="8" class="empty">No tickets found</td></tr>
                @else
                    @foreach ($tickets as $t)
                        @php [$slaText, $slaClass] = $t->slaState(); @endphp
                        <tr>
                            <td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                            <td>{{ $t->asset?->name }} <span class="muted">({{ $t->asset?->code }})</span></td>
                            <td>{{ $t->issue }}</td>
                            <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                            <td><span class="badge {{ $slaClass }}">{{ $slaText }}</span></td>
                            <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$t->status] ?? 'bg-gray' }}">{{ $t->status }}</span></td>
                            <td>{{ $t->cost !== null ? '৳ ' . number_format((float) $t->cost, 0) : '—' }}</td>
                            <td>{{ $t->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection