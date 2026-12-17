@extends('layouts.admin')
@section('title', $ticket->ticket_no)
@section('content')
@php
    [$slaText, $slaClass] = $ticket->slaState();
    $statusClass = ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$ticket->status] ?? 'bg-gray';
    $prioClass = ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$ticket->priority] ?? 'bg-blue';
    $photos = array_filter(['Reported photo' => $ticket->photo, 'Before' => $ticket->before_photo, 'After' => $ticket->after_photo]);
@endphp
<div class="header-title">
    <div><h1>{{ $ticket->ticket_no }} <span class="badge {{ $statusClass }}">{{ $ticket->status }}</span>
        <span class="badge {{ $slaClass }}">⏳ {{ $slaText }}</span></h1>
        <p>Ticket details & work update</p></div>
    <a href="{{ route('admin.home') }}" class="btn btn-outline">← All Tickets</a>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">🎫 Ticket Information</div>
        <div class="kv" style="margin-top:16px">
            <b>Asset</b><span><a class="lnk" href="{{ route('assets.details', $ticket->asset->code) }}">{{ $ticket->asset->name }} ({{ $ticket->asset->code }})</a></span>
            <b>Issue</b><span>{{ $ticket->issue }}</span>
            <b>Priority</b><span><span class="badge {{ $prioClass }}">{{ $ticket->priority }}</span></span>
            <b>Reporter</b><span>{{ $ticket->reporter }}</span>
            <b>Type</b><span>{{ $ticket->source === 'Maintenance' ? 'Maintenance (Auto)' : 'QR Issue Report' }}</span>
            <b>Created</b><span>{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
            <b>SLA Due</b><span>{{ $ticket->due_at?->format('d M Y, h:i A') ?? '—' }}</span>
            <b>Technician</b><span>{{ $ticket->technician?->name ?? 'Unassigned' }}</span>
            <b>Vendor</b><span>{{ $ticket->vendor?->name ?? '—' }}</span>
            <b>Downtime</b><span>{{ $ticket->downtimeHours() }} h {{ $ticket->status === 'Resolved' ? '' : '(running)' }}</span>
            @if ($ticket->resolved_at)<b>Resolved</b><span>{{ $ticket->resolved_at->format('d M Y, h:i A') }}</span>@endif
            @if ($ticket->cost !== null)<b>Cost</b><span>৳ {{ number_format((float) $ticket->cost, 2) }}</span>@endif
        </div>
    </div>

    <div class="panel">
        <div class="panel-title">🛠️ Work Update</div>
        <form method="POST" action="{{ route('tickets.update', $ticket->id) }}">
            @csrf @method('PATCH')

            <label>Assign Technician</label>
            <select name="technician_id">
                <option value="">— Unassigned —</option>
                @foreach ($technicians as $tech)
                    <option value="{{ $tech->id }}" @selected((int) old('technician_id', $ticket->technician_id) === $tech->id)>{{ $tech->name }}</option>
                @endforeach
            </select>

            <label>External Vendor (optional)</label>
            <select name="vendor_id">
                <option value="">— None —</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->id }}" @selected((int) old('vendor_id', $ticket->vendor_id) === $v->id)>{{ $v->name }}{{ $v->company ? ' · ' . $v->company : '' }}</option>
                @endforeach
            </select>

            <div class="form-row" style="margin-top:0">
                <div class="fg"><label style="margin-top:14px">Priority (sets SLA)</label>
                    <select name="priority">
                        @foreach (\App\Models\Ticket::PRIORITIES as $p)
                            <option @selected(old('priority', $ticket->priority) === $p)>{{ $p }}</option>
                        @endforeach
                    </select></div>
                <div class="fg"><label style="margin-top:14px">Status</label>
                    <select name="status">
                        @foreach (['Open', 'In Progress', 'Resolved'] as $st)
                            <option @selected(old('status', $ticket->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select></div>
            </div>

            @if ($ticket->checklist->isNotEmpty())
                <label>Maintenance Checklist ({{ $ticket->checklist->where('is_done', true)->count() }}/{{ $ticket->checklist->count() }})</label>
                <input type="hidden" name="checklist_submitted" value="1">
                @foreach ($ticket->checklist as $c)
                    <label class="check"><input type="checkbox" name="checklist[]" value="{{ $c->id }}" @checked($c->is_done)> {{ $c->label }}</label>
                @endforeach
            @endif

            <label>Work Note</label>
            <textarea name="technician_note" rows="4" maxlength="1000">{{ old('technician_note', $ticket->technician_note) }}</textarea>

            <label>Cost (৳)</label>
            <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $ticket->cost) }}">

            <button class="btn btn-primary" style="margin-top:20px">Save Changes</button>

            @if ($technicians->isEmpty())
                <p class="muted" style="margin-top:10px">No technicians yet. Add one on the <a class="lnk" href="{{ route('technicians.index') }}">Technicians page</a>.</p>
            @endif
        </form>
    </div>
</div>

@if ($photos)
<div class="panel">
    <div class="panel-title">📷 Photos</div>
    <div class="photos" style="margin-top:14px">
        @foreach ($photos as $label => $path)
            <figure><figcaption>{{ $label }}</figcaption>
                <a href="{{ asset('storage/' . $path) }}" target="_blank"><img src="{{ asset('storage/' . $path) }}" alt="{{ $label }}"></a></figure>
        @endforeach
    </div>
</div>
@endif
@endsection