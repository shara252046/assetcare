@extends('layouts.admin')
@section('title', 'Warranty')
@section('content')
<div class="panel">
    <div class="panel-title">🛡️ Warranty Tracker</div>
    <p class="panel-desc">Assets expiring within 30 days are shown as "Expiring soon". An email alert is sent every day at 8 AM. Sorted: Expired → Expiring soon → OK. Click any column header to re-sort.</p>

    <div class="table-responsive">
        <table>
            <thead><tr><th>Code</th><th>Asset</th><th>Warranty Ends</th><th>Remaining</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($assets as $a)
                @php $d = $a->daysLeft(); @endphp
                <tr>
                    <td><b>{{ $a->code }}</b></td>
                    <td><a class="lnk" href="{{ route('assets.history', $a->code) }}">{{ $a->name }}</a></td>
                    <td data-v="{{ $a->warranty_end->format('Y-m-d') }}">{{ $a->warranty_end->format('d M Y') }}</td>
                    <td data-v="{{ $d }}">{{ $d < 0 ? 'Expired ' . abs($d) . ' days ago' : $d . ' Days' }}</td>
                    <td data-v="{{ $d }}">
                        @if ($d < 0)<span class="badge bg-red">Expired</span>
                        @elseif ($d <= 30)<span class="badge bg-yellow">Expiring soon</span>
                        @else<span class="badge bg-green">OK</span>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No assets with a warranty date</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($noWarranty->count())
    <div class="panel">
        <div class="panel-title">⚠️ No Warranty Date</div>
        <p class="panel-desc" style="margin-bottom:0">{{ $noWarranty->pluck('code')->implode(', ') }}</p>
    </div>
@endif
@endsection