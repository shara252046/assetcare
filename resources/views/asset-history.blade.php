@extends('layouts.admin')
@section('title', $asset->name . ' History')
@section('content')
@php $sd = $asset->serviceDaysLeft(); @endphp
<div class="header-title">
    <div>
        <h1>{{ $asset->name }} <span class="muted">({{ $asset->code }})</span> <span class="badge {{ $asset->statusClass() }}">{{ $asset->status }}</span></h1>
        <p>Service history & real-time asset information</p>
    </div>
    <div class="row">
        <button onclick="window.print()" class="btn btn-outline" type="button">🖨️ Print</button>
        <a href="{{ route('assets.details', $asset->code) }}" class="btn btn-outline">🗂️ Details</a>
        <a href="{{ route('admin.home') }}" class="btn btn-primary">← All Assets</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Completed Jobs</div><div class="stat-value">{{ $history->count() }}</div></div>
    <div class="stat-card green"><div class="stat-title">Total Cost</div><div class="stat-value">৳ {{ number_format($totalCost, 2) }}</div></div>
    <div class="stat-card orange"><div class="stat-title">Last Service</div><div class="stat-value" style="font-size:20px">{{ $asset->last_service_date?->format('d M Y') ?? '—' }}</div></div>
    <div class="stat-card purple"><div class="stat-title">Next Service Due</div>
        <div class="stat-value" style="font-size:20px">{{ $asset->next_service_date?->format('d M Y') ?? '—' }}</div>
        @if ($sd !== null)
            <div style="margin-top:8px">
                @if ($sd < 0)<span class="badge bg-red">Overdue</span>
                @elseif ($sd <= 7)<span class="badge bg-yellow">Due in {{ $sd }} days</span>
                @else<span class="badge bg-green">{{ $sd }} days later</span>@endif
            </div>
        @endif
    </div>
</div>

<div class="panel">
    <div class="panel-title">📦 Asset Information</div>
    <div class="kv" style="margin-top:14px">
        <b>Category</b><span>{{ $asset->category }}</span>
        <b>Location</b><span>{{ $asset->location ?? '—' }}</span>
        <b>Vendor</b><span>{{ $asset->vendor?->name ?? '—' }}</span>
        <b>Warranty End</b>
        <span>
            {{ $asset->warranty_end ? $asset->warranty_end->format('d M Y') : '—' }}
            @if ($asset->warranty_end)
                @php $wd = $asset->daysLeft(); @endphp
                @if ($wd < 0)<span class="badge bg-red">Expired</span>
                @elseif ($wd <= 30)<span class="badge bg-yellow">{{ $wd }} days left</span>
                @else<span class="badge bg-green">OK</span>@endif
            @endif
        </span>
        <b>Service Interval</b><span>{{ $asset->service_interval_days ? $asset->service_interval_days . ' Days' : '—' }}</span>
    </div>
</div>

<div class="panel">
    <div class="panel-title">🚨 Open Tickets</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead><tr><th>ID</th><th>Issue</th><th>Priority</th><th>SLA</th><th>Technician</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($open as $t)
                @php [$slaText, $slaClass] = $t->slaState(); @endphp
                <tr>
                    <td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                    <td>{{ $t->issue }}</td>
                    <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                    <td><span class="badge {{ $slaClass }}">{{ $slaText }}</span></td>
                    <td>{{ $t->technician?->name ?? 'Unassigned' }}</td>
                    <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow'][$t->status] ?? 'bg-blue' }}">{{ $t->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No open tickets at the moment.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-title">📜 Service History (Completed Jobs)</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead><tr><th>Date</th><th>Ticket</th><th>Type</th><th>Issue</th><th>Technician</th><th>Vendor</th><th>Note</th><th>Cost</th></tr></thead>
            <tbody>
            @forelse ($history as $t)
                <tr>
                    <td>{{ ($t->resolved_at ?? $t->updated_at)->format('d M Y') }}</td>
                    <td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                    <td>@if ($t->source === 'Maintenance')<span class="badge bg-purple">Maintenance</span>@else<span class="badge bg-blue">Issue</span>@endif</td>
                    <td>{{ $t->issue }}</td>
                    <td>{{ $t->technician?->name ?? '—' }}</td>
                    <td>{{ $t->vendor?->name ?? '—' }}</td>
                    <td>{{ $t->technician_note ?? '—' }}</td>
                    <td><b>{{ $t->cost !== null ? '৳ ' . number_format((float) $t->cost, 2) : '—' }}</b></td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No service history yet. Resolved tickets will appear here.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="text-align:right;margin-top:18px;font-size:18px;font-weight:700;border-top:2px solid var(--card-border);padding-top:14px">
        Total Cost: ৳ {{ number_format($totalCost, 2) }}
    </div>
</div>
@endsection