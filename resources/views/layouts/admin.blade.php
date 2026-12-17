<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AssetCare – @yield('title')</title>
<script>(function(){try{if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg-color:#f1f5f9;--card-bg:#fff;--card-border:#e2e8f0;--text-main:#0f172a;--text-muted:#64748b;--nav-bg:rgba(255,255,255,.9);--table-hover:#f8fafc;--input-bg:#f8fafc;--input-border:#cbd5e1;--blue-glow:rgba(59,130,246,.2);--progress-bg:#e2e8f0}
[data-theme="dark"]{--bg-color:#0b0f19;--card-bg:rgba(255,255,255,.03);--card-border:rgba(255,255,255,.08);--text-main:#f8fafc;--text-muted:#94a3b8;--nav-bg:rgba(11,15,25,.8);--table-hover:rgba(255,255,255,.02);--input-bg:rgba(0,0,0,.2);--input-border:rgba(255,255,255,.1);--blue-glow:rgba(59,130,246,.5);--progress-bg:rgba(255,255,255,.1)}
[data-theme="dark"] option{background:#0f172a;color:#f8fafc}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:var(--bg-color);color:var(--text-main);min-height:100vh;transition:background-color .3s,color .3s;background-image:radial-gradient(circle at 15% 50%,rgba(59,130,246,.05),transparent 25%),radial-gradient(circle at 85% 30%,rgba(168,85,247,.05),transparent 25%)}
a{text-decoration:none;color:inherit}
.navbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px 32px;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--card-border);position:sticky;top:0;z-index:100}
.nav-brand{display:flex;align-items:center;gap:12px;font-size:21px;font-weight:700}
.logo-box{background:linear-gradient(135deg,#3b82f6,#8b5cf6);padding:8px 10px;border-radius:10px;font-size:18px;color:#fff;box-shadow:0 0 15px var(--blue-glow)}
.nav-links{display:flex;gap:4px;align-items:center;flex-wrap:wrap}
.nav-links a{padding:7px 13px;border-radius:30px;font-size:13px;color:var(--text-muted);border:1px solid transparent}
.nav-links a:hover{color:var(--text-main);background:var(--table-hover);border-color:var(--card-border)}
.nav-links a.active{background:rgba(59,130,246,.15);color:#3b82f6;border-color:rgba(59,130,246,.3)}
.theme-btn{background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);padding:7px 12px;border-radius:10px;cursor:pointer;font-size:15px;margin-left:8px}
.container{max-width:1300px;margin:32px auto;padding:0 20px}
.header-title{margin-bottom:24px;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px}
.header-title h1{font-size:26px;font-weight:600;margin-bottom:4px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.header-title p,.muted{color:var(--text-muted);font-size:14px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.row form{margin:0}
.alert{padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:14px;border:1px solid}
.alert-ok{background:rgba(16,185,129,.1);border-color:rgba(16,185,129,.3);color:#059669}
.alert-err{background:rgba(239,68,68,.1);border-color:rgba(239,68,68,.3);color:#ef4444}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px;margin-bottom:24px}
.stat-card{background:var(--card-bg);border:1px solid var(--card-border);border-radius:18px;padding:20px;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:4px;background:#3b82f6}
.stat-card.green::before{background:#10b981}.stat-card.orange::before{background:#f59e0b}.stat-card.purple::before{background:#a855f7}.stat-card.red::before{background:#ef4444}
.stat-title{font-size:13px;color:var(--text-muted);font-weight:500;margin-bottom:8px}
.stat-value{font-size:28px;font-weight:700}
.stat-sub{font-size:12px;color:var(--text-muted);margin-top:4px}
.grid-2{display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:22px;margin-bottom:24px;align-items:start}
.panel{background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:24px;margin-bottom:24px}
.grid-2 .panel{margin-bottom:0}
.panel-title{font-size:17px;font-weight:600;margin-bottom:6px;display:flex;justify-content:space-between;align-items:center;gap:10px}
.panel-desc{font-size:13px;color:var(--text-muted);margin-bottom:18px;line-height:1.6}
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;text-align:left}
th{font-size:12px;text-transform:uppercase;color:var(--text-muted);font-weight:600;padding:12px 14px;border-bottom:1px solid var(--card-border);white-space:nowrap}
td{padding:13px 14px;font-size:14px;border-bottom:1px solid var(--card-border);vertical-align:middle}
tr:last-child td{border-bottom:none}
tbody tr:hover td{background:var(--table-hover)}
td.empty{text-align:center;color:var(--text-muted);padding:30px}
.badge{padding:4px 10px;border-radius:20px;font-size:12px;font-weight:500;display:inline-block;white-space:nowrap}
.bg-red{background:rgba(239,68,68,.15);color:#ef4444;border:1px solid rgba(239,68,68,.3)}
.bg-yellow{background:rgba(245,158,11,.15);color:#d97706;border:1px solid rgba(245,158,11,.3)}
.bg-green{background:rgba(16,185,129,.15);color:#059669;border:1px solid rgba(16,185,129,.3)}
.bg-blue{background:rgba(59,130,246,.15);color:#2563eb;border:1px solid rgba(59,130,246,.3)}
.bg-gray{background:rgba(100,116,139,.15);color:#64748b;border:1px solid rgba(100,116,139,.3)}
label{display:block;font-size:13px;color:var(--text-muted);font-weight:500;margin:14px 0 6px}
.form-row{display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end}
.fg{display:flex;flex-direction:column;flex:1;min-width:160px}
.fg label{margin:0 0 6px}
input,select,textarea{width:100%;padding:11px 13px;border-radius:10px;background:var(--input-bg);border:1px solid var(--input-border);color:var(--text-main);font-family:inherit;font-size:14px;transition:.2s}
input:focus,select:focus,textarea:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2)}
input[type=checkbox]{width:auto}
.btn{padding:11px 22px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;border:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:.25s}
.btn-primary{background:#3b82f6;color:#fff;box-shadow:0 4px 15px var(--blue-glow)}.btn-primary:hover{background:#2563eb;transform:translateY(-2px)}
.btn-outline{background:transparent;color:var(--text-main);border:1px solid var(--card-border)}.btn-outline:hover{background:var(--table-hover)}
.btn-danger{background:#ef4444;color:#fff}.btn-danger:hover{background:#dc2626}
.btn-sm{padding:7px 14px;font-size:13px}
.kv{display:grid;grid-template-columns:130px 1fr;gap:12px 10px;font-size:14px}
.kv b{color:var(--text-muted);font-weight:500}
.bar{height:8px;background:var(--progress-bg);border-radius:10px;overflow:hidden;min-width:90px}
.bar>i{display:block;height:100%;border-radius:10px}
.bar .r{background:#ef4444}.bar .y{background:#f59e0b}.bar .g{background:#10b981}.bar .b{background:#3b82f6}.bar .p{background:#a855f7}
.stepper{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:6px}
.step{padding:6px 12px;border-radius:20px;font-size:12px;border:1px solid var(--card-border);color:var(--text-muted)}
.step.done{background:rgba(16,185,129,.12);color:#059669;border-color:rgba(16,185,129,.3)}
.step.on{background:#3b82f6;color:#fff;border-color:#3b82f6;font-weight:600}
.timeline{list-style:none;border-left:2px solid var(--card-border);margin-left:6px;padding-left:18px}
.timeline li{position:relative;padding-bottom:16px;font-size:13px}
.timeline li::before{content:'';position:absolute;left:-25px;top:4px;width:10px;height:10px;border-radius:50%;background:#3b82f6}
.check{display:flex;align-items:center;gap:10px;margin:10px 0;font-size:14px;color:var(--text-main);font-weight:400;cursor:pointer}
.photos{display:flex;gap:14px;flex-wrap:wrap}
.photos figure{flex:1;min-width:180px}
.photos img{width:100%;max-height:240px;object-fit:cover;border-radius:12px;border:1px solid var(--card-border)}
.photos figcaption{font-size:12px;color:var(--text-muted);margin-bottom:6px}
.lnk{color:#3b82f6;font-weight:500}.lnk:hover{text-decoration:underline}
@media(max-width:768px){.navbar{padding:12px}.grid-2{grid-template-columns:1fr}}
</style>
</head>
<body>
@php
    $nav = [
        ['dashboard', 'Dashboard', 'dashboard'],
        ['admin.home', 'Assets & Tickets', 'admin.home|assets.*|tickets.*'],
        ['vendors.index', 'Vendors', 'vendors.*'],
        ['budget.index', 'Budget', 'budget.*'],
        ['downtime.index', 'Downtime', 'downtime.*'],
        ['depreciation.index', 'Depreciation', 'depreciation.*'],
        ['warranty.index', 'Warranty', 'warranty.*'],
        ['maintenance.index', 'Maintenance', 'maintenance.*'],
        ['technicians.index', 'Technicians', 'technicians.*'],
    ];
@endphp
<nav class="navbar">
    <div class="nav-brand"><span class="logo-box">⚡</span> AssetCare</div>
    <div class="nav-links">
        @foreach ($nav as [$route, $label, $pattern])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...explode('|', $pattern)) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
        <button id="theme-toggle" class="theme-btn" title="Toggle Theme">🌙</button>
        <form method="POST" action="{{ route('logout') }}" style="margin:0 0 0 6px">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm" style="border-radius:30px">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    @if (session('ok'))<div class="alert alert-ok">✅ {{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="alert alert-err">⚠️ {{ $errors->first() }}</div>@endif

    @yield('content')
</div>

<script>
(function(){
    var btn=document.getElementById('theme-toggle'),root=document.documentElement;
    function paint(){btn.textContent=root.getAttribute('data-theme')==='dark'?'☀️':'🌙';}
    btn.addEventListener('click',function(){
        var dark=root.getAttribute('data-theme')==='dark';
        if(dark){root.removeAttribute('data-theme');}else{root.setAttribute('data-theme','dark');}
        try{localStorage.setItem('theme',dark?'light':'dark');}catch(e){}
        paint();
    });
    paint();
})();
</script>
</body>
</html>