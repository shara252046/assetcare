@extends('layouts.admin')
@section('title', 'Assets & Tickets')

@push('styles')
<style>
.asset-grid{display:grid;gap:20px;grid-template-columns:repeat(auto-fill,minmax(250px,1fr))}
.asset-card{background:var(--card-bg);border:1px solid var(--card-border);border-radius:16px;padding:20px;text-align:center;transition:.3s}
.asset-card:hover{transform:translateY(-5px);border-color:rgba(59,130,246,.4)}
.qr-img{width:100%;max-width:160px;margin:0 auto 12px;display:block;border-radius:8px;background:#fff;padding:5px}
.asset-name{font-weight:600;font-size:16px;margin-bottom:4px}
.asset-code{font-size:13px;color:var(--text-muted);margin-bottom:8px}
.card-links{display:flex;justify-content:center;gap:14px;margin:12px 0 14px;font-size:13px;flex-wrap:wrap}
.asset-actions{display:flex;flex-direction:column;gap:8px;text-align:left}
.asset-actions form{display:flex;flex-direction:column;gap:8px}
.asset-actions input{padding:8px 10px;font-size:13px}
.status-select{width:auto;padding:6px 10px;font-size:13px;border-radius:8px;cursor:pointer}
@media print{.navbar,.no-print{display:none!important}body{background:#fff;color:#000}.asset-card{break-inside:avoid;border:1px solid #ddd}}
</style>
@endpush

@section('content')
@if ($expiring > 0)
    <div class="alert alert-warn no-print">
        ⚠️ {{ $expiring }} Asset(s) have Warranty expiring within the next 30 days.
        <a href="{{ route('warranty.index') }}" style="text-decoration:underline;font-weight:600;margin-left:8px">View Warranty</a>
    </div>
@endif

<div class="panel no-print">
    <div class="panel-title">
        <span>➕ Add New Asset</span>
        <div class="row">
            <a href="{{ route('import.index') }}" class="btn btn-outline btn-sm">📥 Bulk Import (CSV)</a>
            <a href="{{ route('export.assets') }}" class="btn btn-outline btn-sm">📤 Export Assets</a>
            <a href="{{ route('export.tickets') }}" class="btn btn-outline btn-sm">📤 Export Tickets</a>
        </div>
    </div>
    <form method="POST" action="{{ route('assets.store') }}" class="form-row" style="margin-top:14px">
        @csrf
        <div class="fg" style="flex:2"><label>Asset Name</label><input name="name" placeholder="e.g. Dell Laptop" maxlength="60" required value="{{ old('name') }}"></div>
        <div class="fg"><label>Category</label>
            <select name="category">
                @foreach (['AC', 'Computer', 'Printer', 'Vehicle'] as $cat)<option>{{ $cat }}</option>@endforeach
            </select></div>
        <div class="fg"><label>Warranty End Date</label><input type="date" name="warranty_end" value="{{ old('warranty_end') }}"></div>
        <button class="btn btn-primary" style="height:44px">➕ Add Asset</button>
    </form>
    <p class="muted" style="margin-top:12px">After adding, open <b>🗂️ Details</b> to enter purchase price, date, useful life and vendor.</p>
</div>

<div class="panel">
        <div class="panel-title">
        <span>Assets & QR Codes <span class="badge bg-blue" id="assetCount">{{ $assets->count() }}</span></span>
        <div class="row no-print">
            <input type="search" id="assetFilter" placeholder="🔍 Filter assets..." style="width:240px;padding:8px 14px;font-size:13px">
            <button class="btn btn-outline btn-sm" onclick="window.print()" type="button">🖨️ Print QR Codes</button>
        </div>
    </div>
    <p class="empty-msg" id="assetNone" style="display:none">No assets match your filter.</p>

    <div class="asset-grid" style="margin-top:16px">
        @foreach ($assets as $a)
            <div class="asset-card" data-search="{{ strtolower($a->code . ' ' . $a->name . ' ' . $a->brand . ' ' . $a->location . ' ' . $a->category . ' ' . $a->status) }}">
                <img src="{{ route('assets.qr', $a->code) }}" alt="QR {{ $a->code }}" class="qr-img">
                <div class="asset-name">{{ $a->name }}</div>
                <div class="asset-code">{{ $a->code }}</div>
                <span class="badge {{ $a->statusClass() }}">{{ $a->status }}</span>

                <div class="card-links no-print">
                    <a class="lnk" href="{{ route('assets.history', $a->code) }}">📜 History</a>
                    <a class="lnk" href="{{ route('assets.details', $a->code) }}">🗂️ Details</a>
                </div>

                <div class="asset-actions no-print">
                    <form method="POST" action="{{ route('assets.update', $a->code) }}">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $a->name }}" maxlength="60" required placeholder="Asset Name">
                        <input type="date" name="warranty_end" value="{{ $a->warranty_end?->format('Y-m-d') }}">
                        <button class="btn btn-outline btn-sm">Save Changes</button>
                    </form>
                    <form method="POST" action="{{ route('assets.destroy', $a->code) }}" onsubmit="return confirm('Delete {{ $a->code }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" style="width:100%">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="panel no-print">
    <div class="panel-title">Recent Tickets</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead>
                <tr><th>ID</th><th>Asset</th><th>Issue</th><th>Reporter</th><th>Priority</th><th>SLA</th><th>Technician</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            @forelse ($tickets as $t)
                @php
                    [$slaText, $slaClass] = $t->slaState();
                    $stClass = $t->status === 'Open' ? 'bg-red' : ($t->status === 'In Progress' ? 'bg-yellow' : 'bg-green');
                @endphp
                <tr>
                    <td><b>{{ $t->ticket_no }}</b></td>
                    <td>{{ $t->asset->name }}</td>
                    <td>{{ $t->issue }}</td>
                    <td>{{ $t->reporter }}</td>
                    <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                    <td><span class="badge {{ $slaClass }}">{{ $slaText }}</span></td>
                    <td>{{ $t->technician?->name ?? 'Unassigned' }}</td>
                    <td>
                        <form method="POST" action="{{ route('tickets.update', $t->id) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="status-select {{ $stClass }}">
                                @foreach (['Open', 'In Progress', 'Resolved'] as $s)
                                    <option @selected($t->status === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td><a href="{{ route('tickets.show', $t->id) }}" class="btn btn-outline btn-sm">Details →</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="empty">🎫 No tickets yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>


@push('scripts')
<script>
(function(){
    var input=document.getElementById('assetFilter');
    if(!input){return;}
    var cards=document.querySelectorAll('.asset-card');
    var count=document.getElementById('assetCount');
    var none=document.getElementById('assetNone');

    input.addEventListener('input',function(){
        var q=input.value.trim().toLowerCase(),shown=0;
        cards.forEach(function(c){
            var hit=!q||c.dataset.search.indexOf(q)!==-1;
            c.style.display=hit?'':'none';
            if(hit){shown++;}
        });
        count.textContent=shown;
        none.style.display=shown?'none':'block';
    });
})();
</script>
@endpush

@endsection