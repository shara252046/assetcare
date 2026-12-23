@extends('layouts.admin')
@section('title', 'Bulk Import')
@section('content')
@php
    $spec = [
        ['name', 'Yes', 'Dell Laptop', 'Max 60 characters'],
        ['category', 'Yes', 'Computer', 'AC, Computer, Printer or Vehicle'],
        ['brand', 'No', 'Dell', 'Max 50 characters'],
        ['serial_number', 'No', 'SN-1001', 'Must be unique'],
        ['location', 'No', 'Accounts', 'Max 100 characters'],
        ['purchase_date', 'No', '2024-03-15', 'YYYY-MM-DD, not in the future'],
        ['purchase_price', 'No', '65000', 'Number'],
        ['useful_life_years', 'No', '4', 'Whole number, 1 to 50'],
        ['salvage_value', 'No', '5000', 'Number, default 0'],
        ['warranty_end', 'No', '2027-03-15', 'YYYY-MM-DD'],
        ['service_interval_days', 'No', '180', 'Whole number. Next service date is set automatically'],
        ['vendor', 'No', 'Tech Fix Solutions', 'Must already exist on the Vendors page'],
    ];
@endphp

<div class="header-title">
    <div>
        <h1>📥 Bulk Asset Import</h1>
        <p>Add many assets at once from a CSV file. Asset codes (AC-01, PC-02...) are generated automatically.</p>
    </div>
    <a href="{{ route('admin.home') }}" class="btn btn-outline">← Assets</a>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-title">1️⃣ Upload file</div>
        <p class="panel-desc">Download the template, fill it in Excel, then <b>Save As → CSV UTF-8</b>. Max 1000 rows, 2 MB.</p>

        <a href="{{ route('import.template') }}" class="btn btn-outline btn-sm">⬇️ Download template</a>

        <form method="POST" action="{{ route('import.store') }}" enctype="multipart/form-data" style="margin-top:18px">
            @csrf
            <label>CSV file</label>
            <input type="file" name="file" accept=".csv,.txt" required>

            <div class="row" style="margin-top:18px">
                <button class="btn btn-outline" name="mode" value="check">🔎 Check file only</button>
                <button class="btn btn-primary" name="mode" value="import">✅ Import valid rows</button>
            </div>
            <p class="muted" style="margin-top:12px">"Check" shows errors without saving anything. After fixing, choose the file again and click Import. Rows with errors are skipped, valid rows are imported.</p>
        </form>
    </div>

    <div class="panel">
        <div class="panel-title">📋 Columns</div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead><tr><th>Column</th><th>Required</th><th>Example</th><th>Rule</th></tr></thead>
                <tbody>
                    @foreach ($spec as [$col, $req, $ex, $rule])
                        <tr>
                            <td><b>{{ $col }}</b></td>
                            <td>@if ($req === 'Yes')<span class="badge bg-red">Yes</span>@else<span class="muted">No</span>@endif</td>
                            <td>{{ $ex }}</td>
                            <td class="muted">{{ $rule }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if ($report)
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-title">Rows in file</div><div class="stat-value">{{ $report['total'] }}</div></div>
        <div class="stat-card green"><div class="stat-title">Valid</div><div class="stat-value">{{ $report['valid'] }}</div></div>
        <div class="stat-card red"><div class="stat-title">With errors</div><div class="stat-value">{{ $report['invalid'] }}</div></div>
        <div class="stat-card purple"><div class="stat-title">Imported</div><div class="stat-value">{{ $report['created'] }}</div></div>
    </div>

    <div class="panel">
        <div class="panel-title">
            <span>Result @if ($report['mode'] === 'check')<span class="badge bg-yellow">Check only, nothing saved</span>@else<span class="badge bg-green">Imported</span>@endif</span>
        </div>
        <div class="table-responsive" style="margin-top:12px">
            <table>
                <thead><tr><th>Line</th><th>Name</th><th>Category</th><th>Status</th><th>Problem</th></tr></thead>
                <tbody>
                    @foreach ($report['rows'] as $r)
                        <tr>
                            <td>{{ $r['line'] }}</td>
                            <td>{{ $r['name'] }}</td>
                            <td>{{ $r['category'] }}</td>
                            <td>@if ($r['ok'])<span class="badge bg-green">OK</span>@else<span class="badge bg-red">Error</span>@endif</td>
                            <td>{{ implode(' · ', $r['messages']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($report['total'] > count($report['rows']))
            <p class="muted" style="margin-top:12px">Showing first {{ count($report['rows']) }} of {{ $report['total'] }} rows.</p>
        @endif
    </div>
@endif
@endsection