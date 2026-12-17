@extends('layouts.admin')
@section('title', $vendor->name)
@section('content')
@php([$aText, $aClass] = $vendor->agreementState())
<div class="header-title">
    <div><h1>{{ $vendor->name }} <span class="badge {{ $aClass }}">{{ $aText }}</span></h1>
        <p>{{ $vendor->company }} {{ $vendor->trade ? '· ' . $vendor->trade : '' }}</p></div>
    <a href="{{ route('vendors.index') }}" class="btn btn-outline">← All Vendors</a>
</div>

<div class="panel">
    <div class="panel-title">✏️ Vendor Details</div>
    <form method="POST" action="{{ route('vendors.update', $vendor) }}" style="margin-top:16px">
        @csrf @method('PATCH')
        @include('vendors._form', ['v' => $vendor])
        <div class="row" style="margin-top:18px">
            <button class="btn btn-primary">Save Changes</button>
        </div>
    </form>
    <form method="POST" action="{{ route('vendors.destroy', $vendor) }}" onsubmit="return confirm('Delete this vendor? Linked assets and tickets will stay, without a vendor.')" style="margin-top:12px">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm">Delete Vendor</button>
    </form>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">📦 Assets supplied ({{ $assets->count() }})</div>
        <div class="table-responsive" style="margin-top:12px"><table>
            <thead><tr><th>Code</th><th>Asset</th><th>Purchased</th></tr></thead>
            <tbody>
            @forelse ($assets as $a)
                <tr><td><b>{{ $a->code }}</b></td><td><a class="lnk" href="{{ route('assets.details', $a->code) }}">{{ $a->name }}</a></td>
                    <td>{{ $a->purchase_date?->format('d M Y') ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">No assets linked</td></tr>
            @endforelse
            </tbody></table></div>
    </div>

    <div class="panel">
        <div class="panel-title">🛠️ Previous service records ({{ $tickets->count() }})</div>
        <div class="table-responsive" style="margin-top:12px"><table>
            <thead><tr><th>Ticket</th><th>Asset</th><th>Status</th><th>Cost</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                <tr><td><a class="lnk" href="{{ route('tickets.show', $t->id) }}">{{ $t->ticket_no }}</a></td>
                    <td>{{ $t->asset?->name }}</td>
                    <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$t->status] ?? 'bg-gray' }}">{{ $t->status }}</span></td>
                    <td>{{ $t->cost !== null ? '৳ ' . number_format((float) $t->cost, 2) : '—' }}</td></tr>
            @empty
                <tr><td colspan="4" class="empty">No service records yet</td></tr>
            @endforelse
            </tbody></table></div>
    </div>
</div>
@endsection