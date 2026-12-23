@extends('layouts.admin')
@section('title', 'Dashboard')

@push('styles')
<style>
.action-bar{display:flex;gap:14px;margin-bottom:24px;flex-wrap:wrap}
.action-bar form{margin:0}
.chart-container{display:flex;align-items:center;justify-content:space-around;flex-wrap:wrap;gap:20px;margin-top:14px}
.donut-svg{width:160px;height:160px}
.legend-list{display:flex;flex-direction:column;gap:12px}
.legend-item{display:flex;align-items:center;justify-content:space-between;font-size:14px;min-width:130px;gap:14px}
.sw{width:12px;height:12px;border-radius:4px;display:inline-block;margin-right:8px}
.p-row{display:flex;justify-content:space-between;margin:14px 0 8px;font-size:14px}
</style>
@endpush

@section('content')
@php
    $palette = ['AC' => '#3b82f6', 'Computer' => '#10b981', 'Printer' => '#f59e0b', 'Vehicle' => '#a855f7'];
    $totalAssets = max($stats['total'], 1);
    $totalTickets = max($ticketCounts->sum(), 1);
    $offset = 0;
@endphp

<div class="header-title">
    <div>
        <h1>System Overview 📊</h1>
        <p>{{ now()->format('l, d M Y') }} · Real-time insights of your assets</p>
    </div>
</div>

<div class="stats-grid">
    <a class="stat-card" href="{{ route('admin.home') }}">
        <div class="stat-title">Total Assets</div><div class="stat-value">{{ $stats['total'] }}</div>
    </a>
    <a class="stat-card orange" href="{{ route('admin.home') }}">
        <div class="stat-title">Open Tickets</div><div class="stat-value">{{ $stats['open'] }}</div>
    </a>
    <a class="stat-card red" href="{{ route('maintenance.index') }}">
        <div class="stat-title">Overdue Maintenance</div><div class="stat-value">{{ $stats['overdue'] }}</div>
    </a>
    <a class="stat-card purple" href="{{ route('warranty.index') }}">
        <div class="stat-title">Warranty Expiring</div><div class="stat-value">{{ $stats['warranty'] }}</div>
    </a>
</div>

<div class="action-bar">
    <a class="btn btn-primary" href="{{ route('admin.home') }}">➕ Add New Asset</a>
    <a class="btn btn-outline" href="{{ route('maintenance.index') }}">🗓️ Schedule Maintenance</a>
    <a class="btn btn-outline" href="{{ route('vendors.index') }}">🏢 Vendors</a>
    <a class="btn btn-outline" href="{{ route('budget.index') }}">💰 Budget</a>
    <form method="POST" action="{{ route('maintenance.run') }}">
        @csrf
        <button class="btn btn-green">⚙️ Run Maintenance Check</button>
    </form>
</div>

@include('partials.insights')

<div class="grid-2" style="margin-bottom:24px">
    <div class="panel">
        <div class="panel-title"><span><span class="dot dot-blue"></span> Asset Overview</span></div>
        <div class="chart-container">
            <svg class="donut-svg" viewBox="0 0 42 42">
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="var(--progress-bg)" stroke-width="6"></circle>
                @foreach ($byCategory as $cat => $n)
                    @php $len = $n / $totalAssets * 100; @endphp
                    <circle cx="21" cy="21" r="15.915" fill="none" stroke="{{ $palette[$cat] ?? '#64748b' }}" stroke-width="6" pathLength="100" stroke-dasharray="{{ round($len, 2) }} {{ round(100 - $len, 2) }}" stroke-dashoffset="{{ round(-$offset, 2) }}" transform="rotate(-90 21 21)"></circle>
                    @php $offset += $len; @endphp
                @endforeach
                <text x="21" y="22" text-anchor="middle" style="font-size:8px;font-weight:700;fill:var(--text-main)">{{ $stats['total'] }}</text>
                <text x="21" y="26.5" text-anchor="middle" style="font-size:2.6px;fill:var(--text-muted)">Assets</text>
            </svg>
            <div class="legend-list">
                @forelse ($byCategory as $cat => $n)
                    <div class="legend-item">
                        <span><span class="sw" @style(['background: ' . ($palette[$cat] ?? '#64748b')])></span>{{ $cat }}</span>
                        <b>{{ $n }}</b>
                    </div>
                @empty
                    <p class="empty-msg">No Assets Found</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title"><span><span class="dot dot-green"></span> Ticket Status</span></div>
        @foreach (['Open' => 'r', 'In Progress' => 'y', 'Resolved' => 'g'] as $st => $cls)
            @php $n = $ticketCounts->get($st, 0); @endphp
            <div class="p-row"><span>{{ $st }}</span><b>{{ $n }}</b></div>
            <div class="bar"><i class="{{ $cls }}" @style(['width: ' . ($n / $totalTickets * 100) . '%'])></i></div>
        @endforeach
        <p class="muted" style="margin-top:16px">Total Tickets: <b>{{ $ticketCounts->sum() }}</b></p>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px">
    <div class="panel">
        <div class="panel-title"><span><span class="dot dot-green"></span> Upcoming Maintenance</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Asset</th><th>Due Date</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($upcoming as $a)
                    @php $d = $a->serviceDaysLeft(); @endphp
                    <tr>
                        <td><a class="lnk" href="{{ route('assets.details', $a->code) }}">{{ $a->name }}</a></td>
                        <td>{{ $a->next_service_date->format('d M Y') }}</td>
                        <td>
                            @if ($d < 0)<span class="badge bg-red">Overdue</span>
                            @elseif ($d <= 7)<span class="badge bg-yellow">{{ $d }} days left</span>
                            @else<span class="badge bg-green">{{ $d }} days left</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">📭 No Schedules</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title"><span><span class="dot dot-red"></span> Warranty Alerts (30 Days)</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Asset</th><th>Ends On</th><th>Remaining</th></tr></thead>
                <tbody>
                @forelse ($expiring as $a)
                    @php $wd = $a->daysLeft(); @endphp
                    <tr>
                        <td><a class="lnk" href="{{ route('assets.details', $a->code) }}">{{ $a->name }}</a></td>
                        <td>{{ $a->warranty_end->format('d M Y') }}</td>
                        <td><span class="badge {{ $wd <= 7 ? 'bg-red' : 'bg-yellow' }}">{{ $wd }} days left</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">🎉 No Expiring Warranties</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title"><span><span class="dot dot-blue"></span> Recent Tickets</span></div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>ID</th><th>Asset</th><th>Issue</th><th>Priority</th><th>SLA</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse ($recent as $t)
                @php [$slaText, $slaClass] = $t->slaState(); @endphp
                <tr>
                    <td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                    <td>{{ $t->asset->name }}</td>
                    <td>{{ $t->issue }}</td>
                    <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                    <td><span class="badge {{ $slaClass }}">{{ $slaText }}</span></td>
                    <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$t->status] ?? 'bg-blue' }}">{{ $t->status }}</span></td>
                    <td>{{ $t->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">🎫 No Tickets Found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection