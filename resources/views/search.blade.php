@extends('layouts.admin')
@section('title', 'Search')
@section('content')

<div class="header-title">
    <div>
        <h1>🔍 Search</h1>
        <p>Find any asset by code, name, brand, serial number, location, category or status. Tickets by number or problem.</p>
    </div>
</div>

<div class="panel">
    <form method="GET" action="{{ route('search') }}" class="form-row">
        <div class="fg" style="flex:4">
            <input type="search" name="q" value="{{ $q }}" placeholder="e.g. AC-01, Dell, Room 101, Printer, Retired..." maxlength="60" autofocus>
        </div>
        <button class="btn btn-primary" style="height:44px">Search</button>
        @if ($q !== '')
            <a href="{{ route('search') }}" class="btn btn-outline" style="height:44px">Clear</a>
        @endif
    </form>
</div>

@if ($q === '')
    <div class="panel"><p class="empty-msg">Type something above to search your assets and tickets.</p></div>
@else
    <div class="panel">
        <div class="panel-title">
            <span>📦 Assets <span class="badge bg-blue">{{ $assets->count() }}</span></span>
        </div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead>
                    <tr><th>Code</th><th>Asset</th><th>Category</th><th>Location</th><th>Status</th><th>Next Service</th><th>Open Tickets</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @if ($assets->isEmpty())
                        <tr><td colspan="8" class="empty">No assets found for "{{ $q }}"</td></tr>
                    @else
                        @foreach ($assets as $a)
                            <tr>
                                <td><b>{{ $a->code }}</b></td>
                                <td>
                                    {{ $a->name }}
                                    @if ($a->brand)<div class="muted">{{ $a->brand }}{{ $a->serial_number ? ' · SN ' . $a->serial_number : '' }}</div>@endif
                                </td>
                                <td>{{ $a->category }}</td>
                                <td>{{ $a->location ?? '—' }}</td>
                                <td><span class="badge {{ $a->statusClass() }}">{{ $a->status }}</span></td>
                                <td>{{ $a->next_service_date?->format('d M Y') ?? '—' }}</td>
                                <td>
                                    @if ($a->open_tickets > 0)
                                        <span class="badge bg-red">{{ $a->open_tickets }}</span>
                                    @else
                                        <span class="muted">0</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-outline btn-sm" href="{{ route('assets.details', $a->code) }}">Details</a>
                                    <a class="btn btn-outline btn-sm" href="{{ route('assets.history', $a->code) }}">History</a>
                                </td>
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
        </div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead>
                    <tr><th>ID</th><th>Asset</th><th>Issue</th><th>Priority</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @if ($tickets->isEmpty())
                        <tr><td colspan="6" class="empty">No tickets found for "{{ $q }}"</td></tr>
                    @else
                        @foreach ($tickets as $t)
                            <tr>
                                <td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                                <td>{{ $t->asset?->name }} <span class="muted">({{ $t->asset?->code }})</span></td>
                                <td>{{ $t->issue }}</td>
                                <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                                <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$t->status] ?? 'bg-gray' }}">{{ $t->status }}</span></td>
                                <td>{{ $t->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection