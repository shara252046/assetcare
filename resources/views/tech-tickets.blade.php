<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Tickets – AssetCare</title>
<script>(function(){try{if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg-color:#f1f5f9;--card-bg:#fff;--card-border:#e2e8f0;--text-main:#0f172a;--text-muted:#64748b;--nav-bg:rgba(255,255,255,.92);--input-bg:#fff;--table-hover:#f8fafc;--blue-glow:rgba(59,130,246,.25)}
[data-theme="dark"]{color-scheme:dark;--bg-color:#0b0f19;--card-bg:rgba(255,255,255,.04);--card-border:rgba(255,255,255,.09);--text-main:#f8fafc;--text-muted:#94a3b8;--nav-bg:rgba(11,15,25,.85);--input-bg:rgba(255,255,255,.06);--table-hover:rgba(255,255,255,.03);--blue-glow:rgba(59,130,246,.5)}
[data-theme="dark"] option{background:#0f172a;color:#f8fafc}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:var(--bg-color);color:var(--text-main);min-height:100vh;background-image:radial-gradient(circle at 15% 50%,rgba(59,130,246,.05),transparent 25%),radial-gradient(circle at 85% 30%,rgba(168,85,247,.05),transparent 25%)}
a{text-decoration:none;color:inherit}
.navbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:16px 32px;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--card-border);position:sticky;top:0;z-index:100}
.nav-brand{display:flex;align-items:center;gap:12px;font-size:21px;font-weight:700}
.role{font-size:12px;font-weight:500;padding:3px 10px;border-radius:20px;background:rgba(59,130,246,.15);color:#3b82f6;border:1px solid rgba(59,130,246,.3)}
.logo-box{background:linear-gradient(135deg,#3b82f6,#8b5cf6);padding:8px 10px;border-radius:10px;font-size:18px;color:#fff}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.row form{margin:0}
.muted{color:var(--text-muted);font-size:13px}
.theme-btn{background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);padding:8px 14px;border-radius:10px;cursor:pointer;font-size:16px}
.container{max-width:1200px;margin:34px auto;padding:0 20px}
.header-title{margin-bottom:24px}
.header-title h1{font-size:27px;font-weight:600;margin-bottom:4px}
.header-title p{color:var(--text-muted);font-size:14px}
.alert{padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:14px;border:1px solid}
.alert-ok{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.3);color:#059669}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;margin-bottom:24px}
.stat-card{display:block;background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:20px;position:relative;overflow:hidden;transition:.25s}
.stat-card:hover{transform:translateY(-4px)}
.stat-card.active{border-color:#3b82f6;box-shadow:0 0 0 2px rgba(59,130,246,.3)}
.stat-card::before{content:'';position:absolute;inset:0;opacity:.15;pointer-events:none}
.stat-card.red::before{background:radial-gradient(circle at top right,#ef4444,transparent 70%)}
.stat-card.orange::before{background:radial-gradient(circle at top right,#f97316,transparent 70%)}
.stat-card.green::before{background:radial-gradient(circle at top right,#10b981,transparent 70%)}
.stat-card.blue::before{background:radial-gradient(circle at top right,#3b82f6,transparent 70%)}
.stat-title{font-size:14px;color:var(--text-muted);font-weight:500;position:relative}
.stat-value{font-size:34px;font-weight:700;margin-top:4px;position:relative}
.panel{background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:24px;margin-bottom:24px}
.panel-title{font-size:16px;font-weight:600;margin-bottom:6px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.search-row{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.search-wrap{position:relative;flex:1;min-width:230px}
.search-wrap span{position:absolute;left:14px;top:50%;transform:translateY(-50%);pointer-events:none}
input,select{width:100%;padding:12px 14px;border-radius:12px;font-size:14px;background:var(--input-bg);color:var(--text-main);border:1px solid var(--card-border);outline:none;transition:.2s}
.search-wrap input{padding-left:40px}
input:focus,select:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2)}
.select-wrap{width:170px}
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;text-align:left}
th{font-size:12px;text-transform:uppercase;color:var(--text-muted);font-weight:600;padding:12px 14px;border-bottom:1px solid var(--card-border);white-space:nowrap}
td{padding:13px 14px;font-size:14px;border-bottom:1px solid var(--card-border);vertical-align:middle}
tr:last-child td{border-bottom:none}
tbody tr:hover td{background:var(--table-hover)}
td.empty-msg{text-align:center;color:var(--text-muted);padding:30px}
.badge{padding:4px 11px;border-radius:20px;font-size:12px;font-weight:500;display:inline-block;white-space:nowrap}
.bg-red{background:rgba(239,68,68,.15);color:#ef4444;border:1px solid rgba(239,68,68,.3)}
.bg-yellow{background:rgba(245,158,11,.15);color:#d97706;border:1px solid rgba(245,158,11,.3)}
.bg-green{background:rgba(16,185,129,.15);color:#059669;border:1px solid rgba(16,185,129,.3)}
.bg-blue{background:rgba(59,130,246,.15);color:#2563eb;border:1px solid rgba(59,130,246,.3)}
.btn{padding:11px 22px;border-radius:12px;font-size:14px;font-weight:500;cursor:pointer;border:none;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.btn-primary{background:#3b82f6;color:#fff;box-shadow:0 4px 15px var(--blue-glow)}
.btn-outline{background:transparent;color:var(--text-main);border:1px solid var(--card-border)}
.btn-sm{padding:7px 14px;font-size:13px;border-radius:10px}
@media(max-width:768px){.navbar{padding:14px}.select-wrap{width:100%}}
</style>
</head>
<body>
@php
    $cOpen = $counts->get('Open', 0);
    $cProg = $counts->get('In Progress', 0);
    $cDone = $counts->get('Resolved', 0);
    $cAll = $counts->sum();
    $filtering = $q !== '' || $status;
@endphp
<header class="navbar">
    <div class="nav-brand"><span class="logo-box">⚡</span> AssetCare <span class="role">Technician</span></div>
    <div class="row">
        <span class="muted">👤 {{ $tech->name }}</span>
        <button type="button" class="theme-btn" id="themeBtn" title="Toggle theme">🌙</button>
        <form method="POST" action="{{ route('tech.logout') }}">@csrf<button class="btn btn-outline btn-sm" type="submit">Logout</button></form>
    </div>
</header>

<div class="container">
    @if (session('ok'))<div class="alert alert-ok">✅ {{ session('ok') }}</div>@endif

    <div class="header-title">
        <h1>My Tickets</h1>
        <p>{{ now()->format('l, d M Y') }} · All work assigned to you</p>
    </div>

    <div class="stats-grid">
        <a class="stat-card blue {{ ! $status ? 'active' : '' }}" href="{{ route('tech.tickets', array_filter(['q' => $q])) }}">
            <div class="stat-title">All</div><div class="stat-value">{{ $cAll }}</div>
        </a>
        <a class="stat-card red {{ $status === 'Open' ? 'active' : '' }}" href="{{ route('tech.tickets', array_filter(['q' => $q, 'status' => 'Open'])) }}">
            <div class="stat-title">Open</div><div class="stat-value">{{ $cOpen }}</div>
        </a>
        <a class="stat-card orange {{ $status === 'In Progress' ? 'active' : '' }}" href="{{ route('tech.tickets', array_filter(['q' => $q, 'status' => 'In Progress'])) }}">
            <div class="stat-title">In Progress</div><div class="stat-value">{{ $cProg }}</div>
        </a>
        <a class="stat-card green {{ $status === 'Resolved' ? 'active' : '' }}" href="{{ route('tech.tickets', array_filter(['q' => $q, 'status' => 'Resolved'])) }}">
            <div class="stat-title">Resolved</div><div class="stat-value">{{ $cDone }}</div>
        </a>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('tech.tickets') }}" class="search-row">
            <div class="search-wrap">
                <span>🔍</span>
                <input type="search" id="techSearch" name="q" value="{{ $q }}" maxlength="60" placeholder="Search by asset name, code, location, ticket no or problem..." autocomplete="off">
            </div>
            <div class="select-wrap">
                <select name="status" onchange="this.form.submit()">
                    <option value="">All status</option>
                    @foreach (['Open', 'In Progress', 'Resolved'] as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Search</button>
            @if ($filtering)
                <a class="btn btn-outline" href="{{ route('tech.tickets') }}">Clear</a>
            @endif
        </form>
    </div>

    <div class="panel">
        <div class="panel-title">
            <span>Assigned Tickets</span>
            <span class="muted">Showing {{ $tickets->count() }} of {{ $cAll }}</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>ID</th><th>Asset</th><th>Location</th><th>Problem</th><th>Priority</th><th>Status</th><th>Date</th><th></th></tr>
                </thead>
                <tbody>
                    @if ($tickets->isEmpty())
                        <tr>
                            <td colspan="8" class="empty-msg">
                                @if ($filtering)
                                    🔎 No ticket matches your search.
                                @else
                                    📭 No tickets have been assigned to you yet
                                @endif
                            </td>
                        </tr>
                    @else
                        @foreach ($tickets as $t)
                            <tr>
                                <td><b>{{ $t->ticket_no }}</b></td>
                                <td>{{ $t->asset->name }} <span class="muted">({{ $t->asset->code }})</span></td>
                                <td>{{ $t->asset->location ?? '—' }}</td>
                                <td>{{ $t->issue }}</td>
                                <td><span class="badge {{ ['Critical' => 'bg-red', 'High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$t->priority] ?? 'bg-blue' }}">{{ $t->priority }}</span></td>
                                <td><span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$t->status] ?? 'bg-blue' }}">{{ $t->status }}</span></td>
                                <td>{{ $t->created_at->format('d M Y') }}</td>
                                <td><a class="btn btn-outline btn-sm" href="{{ route('tech.ticket', $t->id) }}">Open →</a></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function(){
    var root=document.documentElement,btn=document.getElementById('themeBtn');
    function paint(){btn.textContent=root.getAttribute('data-theme')==='dark'?'☀️':'🌙';}
    btn.addEventListener('click',function(){
        var dark=root.getAttribute('data-theme')==='dark';
        if(dark){root.removeAttribute('data-theme');}else{root.setAttribute('data-theme','dark');}
        try{localStorage.setItem('theme',dark?'light':'dark');}catch(e){}
        paint();
    });
    paint();

    // "/" chaple search box e cursor jabe
    var s=document.getElementById('techSearch');
    document.addEventListener('keydown',function(e){
        if(e.key==='/'&&!/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)){e.preventDefault();s.focus();}
    });
})();
</script>
</body>
</html>