@extends('layouts.admin')
@section('title', 'Technicians')
@section('content')

<div class="panel">
    <div class="panel-title">
        <span>🔍 Search Technicians & Their Work</span>
    </div>
    <p class="panel-desc">Search by technician name, phone, email, or by the work: asset name or code (e.g. <b>AC</b>, <b>AC-01</b>), location, category, ticket number or problem.</p>
    <form method="GET" action="{{ route('technicians.index') }}" class="form-row">
        <div class="fg" style="flex:4">
            <input type="search" name="q" value="{{ $q }}" maxlength="60" placeholder="e.g. Rahim, AC, AC-01, Room 101, Printer, not cooling...">
        </div>
        <button class="btn btn-primary" style="height:44px">Search</button>
        @if ($q !== '')
            <a href="{{ route('technicians.index') }}" class="btn btn-outline" style="height:44px">Clear</a>
        @endif
    </form>
</div>

@if ($q !== '')
    <div class="panel">
        <div class="panel-title">
            <span>🔎 Results for "{{ $q }}" <span class="badge bg-blue">{{ $technicians->count() }} technician(s)</span></span>
        </div>

        @if ($technicians->isEmpty())
            <p class="empty-msg">No technician or work found for "{{ $q }}".</p>
        @else
            @foreach ($technicians as $t)
                @php $m = $matches->get($t->id, collect()); @endphp
                <div style="border:1px solid var(--card-border);border-radius:14px;padding:18px;margin-top:14px">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                        <div>
                            <a class="lnk" href="{{ route('technicians.show', $t) }}" style="font-size:17px"><b>{{ $t->name }}</b></a>
                            <div class="muted">{{ $t->phone ?? 'No phone' }} · {{ $t->email ?? 'No email' }}</div>
                        </div>
                        <div class="row">
                            <span class="badge bg-yellow">{{ $t->open_count }} open</span>
                            <span class="badge bg-gray">{{ $t->total_count }} total</span>
                            <a class="btn btn-outline btn-sm" href="{{ route('technicians.show', ['technician' => $t->id, 'q' => $q]) }}">View details →</a>
                        </div>
                    </div>

                    @if ($m->isNotEmpty())
                        <div class="table-responsive" style="margin-top:12px">
                            <table>
                                <thead><tr><th>Ticket</th><th>Asset</th><th>Problem</th><th>Status</th><th>Date</th></tr></thead>
                                <tbody>
                                    @foreach ($m->take(5) as $tk)
                                        <tr>
                                            <td><a class="lnk" href="{{ route('tickets.show', $tk->id) }}">{{ $tk->ticket_no }}</a></td>
                                            <td>{{ $tk->asset?->name }} <span class="muted">({{ $tk->asset?->code }})</span></td>
                                            <td>{{ $tk->issue }}</td>
                                            <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$tk->status] ?? 'bg-gray' }}">{{ $tk->status }}</span></td>
                                            <td>{{ $tk->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($m->count() > 5)
                            <p class="muted" style="margin-top:10px">+ {{ $m->count() - 5 }} more matching ticket(s). Open details to see all.</p>
                        @endif
                    @else
                        <p class="muted" style="margin-top:10px">Matched by name / contact information.</p>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
@endif

<div class="panel">
    <div class="panel-title">
        <span>👷 Add New Technician</span>
        <a href="{{ route('tech.login') }}" target="_blank" class="btn btn-outline btn-sm">🔑 Tech Login Page</a>
    </div>
    <form method="POST" action="{{ route('technicians.store') }}" class="form-row" style="margin-top:14px">
        @csrf
        <div class="fg" style="flex:2"><input name="name" placeholder="Technician Name" maxlength="60" required value="{{ old('name') }}"></div>
        <div class="fg"><input name="phone" placeholder="Phone (optional)" maxlength="30" value="{{ old('phone') }}"></div>
        <div class="fg" style="flex:2"><input type="email" name="email" placeholder="Login Email" maxlength="100" value="{{ old('email') }}"></div>
        <div class="fg"><input type="password" name="password" placeholder="Password (min 6)" minlength="6"></div>
        <button class="btn btn-primary" style="height:44px">➕ Add</button>
    </form>
</div>

<div class="panel">
    <div class="panel-title">📋 Technician List @if ($q !== '')<span class="badge bg-blue">filtered</span>@endif</div>
    <div class="table-responsive" style="margin-top:12px">
        <table>
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Login (Email & Password)</th><th>Active / Total</th><th style="text-align:right">Action</th></tr>
            </thead>
            <tbody>
                @if ($technicians->isEmpty())
                    <tr><td colspan="5" class="empty">👷 {{ $q !== '' ? 'No technician matches your search' : 'No technician yet' }}</td></tr>
                @else
                    @foreach ($technicians as $t)
                        <tr>
                            <td><a class="lnk" href="{{ route('technicians.show', $t) }}"><b>{{ $t->name }}</b></a></td>
                            <td>{{ $t->phone ?? '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('technicians.credentials', $t->id) }}" class="row" style="flex-wrap:nowrap">
                                    @csrf @method('PATCH')
                                    <input type="email" name="email" placeholder="Email" maxlength="100" required value="{{ $t->email }}" style="width:180px;padding:8px 10px;font-size:13px">
                                    <input type="password" name="password" placeholder="{{ $t->password ? 'New Password' : 'Set Password' }}" minlength="6" required style="width:150px;padding:8px 10px;font-size:13px">
                                    <button class="btn btn-primary btn-sm">Save</button>
                                </form>
                            </td>
                            <td><span class="badge bg-yellow">{{ $t->open_count }}</span> <span class="muted">/ {{ $t->total_count }}</span></td>
                            <td style="text-align:right">
                                <a class="btn btn-outline btn-sm" href="{{ route('technicians.show', $t) }}">Details</a>
                                <form method="POST" action="{{ route('technicians.destroy', $t->id) }}" onsubmit="return confirm('Delete this technician? Their tickets will become Unassigned.')" style="display:inline-block">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection