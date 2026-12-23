@extends('layouts.admin')
@section('title', 'Maintenance')
@section('content')
<div class="panel">
    <div class="panel-title">🔧 Maintenance Schedule</div>
    <p class="panel-desc">
        Set the Service Interval (e.g. AC = 90 days) and the next Due Date for each asset.
        When the Due Date passes, a ticket is created automatically every day at 7 AM (with a checklist).
        When the ticket is marked "Resolved", the next Due Date updates automatically.
        Retired and Disposed assets are skipped. Sorted by urgency: Overdue first. Click any column header to re-sort.
    </p>

    <form method="POST" action="{{ route('maintenance.run') }}" style="margin-bottom:24px">
        @csrf
        <button class="btn btn-primary">⚙️ Run Maintenance Check Now</button>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Code</th><th>Asset</th><th>Lifecycle</th><th>Interval (Days)</th><th>Last Service</th><th>Next Due</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            @forelse ($assets as $a)
                @php $d = $a->serviceDaysLeft(); @endphp
                <tr>
                    <td><b>{{ $a->code }}</b></td>
                    <td><a class="lnk" href="{{ route('assets.details', $a->code) }}">{{ $a->name }}</a></td>
                    <td><span class="badge {{ $a->statusClass() }}">{{ $a->status }}</span></td>
                    <td><input type="number" name="service_interval_days" min="1" max="3650" value="{{ $a->service_interval_days }}" form="f{{ $a->id }}" style="width:100px" placeholder="e.g. 90"></td>
                    <td data-v="{{ $a->last_service_date?->format('Y-m-d') }}">{{ $a->last_service_date?->format('d M Y') ?? '—' }}</td>
                    <td><input type="date" name="next_service_date" value="{{ $a->next_service_date?->format('Y-m-d') }}" form="f{{ $a->id }}" style="width:150px"></td>
                    <td data-v="{{ $d ?? 999999 }}">
                        @if ($d === null)<span class="muted">No Schedule</span>
                        @elseif ($d < 0)<span class="badge bg-red">Overdue {{ abs($d) }}d</span>
                        @elseif ($d <= 7)<span class="badge bg-yellow">Due in {{ $d }} days</span>
                        @else<span class="badge bg-green">{{ $d }} days later</span>@endif
                    </td>
                    <td>
                        <form id="f{{ $a->id }}" method="POST" action="{{ route('maintenance.update', $a->code) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-primary btn-sm">Save</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No assets found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection