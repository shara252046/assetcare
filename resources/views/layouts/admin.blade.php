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

/* ---------- Navbar ---------- */
.navbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px 32px;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--card-border);position:sticky;top:0;z-index:100}
.nav-brand{display:flex;align-items:center;gap:12px;font-size:21px;font-weight:700}
.logo-box{background:linear-gradient(135deg,#3b82f6,#8b5cf6);padding:8px 10px;border-radius:10px;font-size:18px;color:#fff;box-shadow:0 0 15px var(--blue-glow)}
.nav-links{display:flex;gap:4px;align-items:center;flex-wrap:wrap}
.nav-links a{padding:7px 13px;border-radius:30px;font-size:13px;color:var(--text-muted);border:1px solid transparent}
.nav-links a:hover{color:var(--text-main);background:var(--table-hover);border-color:var(--card-border)}
.nav-links a.active{background:rgba(59,130,246,.15);color:#3b82f6;border-color:rgba(59,130,246,.3)}
.nav-tools{display:flex;align-items:center;gap:6px;margin-left:6px}
.theme-btn{background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);padding:7px 12px;border-radius:10px;cursor:pointer;font-size:15px}
.menu-btn{display:none;background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);width:42px;height:42px;border-radius:10px;font-size:20px;line-height:1;cursor:pointer;align-items:center;justify-content:center}

/* ---------- Search ---------- */
.nav-search{position:relative;flex:0 1 270px}
.nav-search form{margin:0}
.nav-search input{padding:9px 14px 9px 36px;border-radius:30px;font-size:13px}
.nav-search .ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;pointer-events:none}
.search-box{display:none;position:absolute;top:calc(100% + 8px);left:0;width:400px;max-width:92vw;max-height:70vh;overflow-y:auto;background:var(--bg-color);border:1px solid var(--card-border);border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.25);z-index:200}
.sb-head{font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);padding:12px 16px 4px;font-weight:600}
.sb-item{display:block;padding:9px 16px;font-size:13px}
.sb-item:hover{background:var(--table-hover)}
.sb-item b{display:block;font-weight:600}
.sb-item small{color:var(--text-muted);font-size:12px}
.sb-empty{padding:18px 16px;color:var(--text-muted);font-size:13px}
.sb-all{display:block;text-align:center;padding:12px;font-size:13px;color:#3b82f6;font-weight:600;border-top:1px solid var(--card-border)}
.kbd{position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:11px;color:var(--text-muted);border:1px solid var(--card-border);border-radius:6px;padding:0 6px;pointer-events:none}

/* ---------- Layout ---------- */
.container{max-width:1300px;margin:32px auto;padding:0 20px}
.header-title{margin-bottom:24px;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px}
.header-title h1{font-size:26px;font-weight:600;margin-bottom:4px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.header-title p,.muted{color:var(--text-muted);font-size:14px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.row form{margin:0}
.alert{padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:14px;border:1px solid}
.alert-ok{background:rgba(16,185,129,.1);border-color:rgba(16,185,129,.3);color:#059669}
.alert-err{background:rgba(239,68,68,.1);border-color:rgba(239,68,68,.3);color:#ef4444}
.alert-warn{background:rgba(245,158,11,.1);border-color:rgba(245,158,11,.3);color:#d97706}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px;margin-bottom:24px}
.stat-card{display:block;background:var(--card-bg);border:1px solid var(--card-border);border-radius:18px;padding:20px;position:relative;overflow:hidden;transition:.3s}
a.stat-card:hover{transform:translateY(-4px);border-color:rgba(59,130,246,.4)}
.stat-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:4px;background:#3b82f6}
.stat-card.green::before{background:#10b981}.stat-card.orange::before{background:#f59e0b}.stat-card.purple::before{background:#a855f7}.stat-card.red::before{background:#ef4444}
.stat-title{font-size:13px;color:var(--text-muted);font-weight:500;margin-bottom:8px}
.stat-value{font-size:28px;font-weight:700}
.stat-sub{font-size:12px;color:var(--text-muted);margin-top:4px}
.grid-2{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(380px,100%),1fr));gap:22px;margin-bottom:24px;align-items:start}
.panel{background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:24px;margin-bottom:24px}
.grid-2 .panel{margin-bottom:0}
.panel-title{font-size:17px;font-weight:600;margin-bottom:6px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.panel-desc{font-size:13px;color:var(--text-muted);margin-bottom:18px;line-height:1.6}
.dot{width:8px;height:8px;border-radius:50%;display:inline-block}
.dot-blue{background:#3b82f6;box-shadow:0 0 10px #3b82f6}.dot-green{background:#10b981;box-shadow:0 0 10px #10b981}.dot-red{background:#ef4444;box-shadow:0 0 10px #ef4444}
.empty-msg{text-align:center;color:var(--text-muted);padding:20px;font-size:14px}
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;text-align:left}
th{font-size:12px;text-transform:uppercase;color:var(--text-muted);font-weight:600;padding:12px 14px;border-bottom:1px solid var(--card-border);white-space:nowrap}
th.sortable{cursor:pointer;user-select:none}
th.sortable:hover{color:var(--text-main)}
th .arr{font-size:10px;margin-left:5px;color:#3b82f6}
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
.bg-purple{background:rgba(168,85,247,.15);color:#a855f7;border:1px solid rgba(168,85,247,.3)}
label{display:block;font-size:13px;color:var(--text-muted);font-weight:500;margin:14px 0 6px}
.form-row{display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end}
.fg{display:flex;flex-direction:column;flex:1;min-width:160px}
.fg label{margin:0 0 6px}
input,select,textarea{width:100%;padding:11px 13px;border-radius:10px;background:var(--input-bg);border:1px solid var(--input-border);color:var(--text-main);font-family:inherit;font-size:14px;transition:.2s}
input:focus,select:focus,textarea:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2)}
input[type=checkbox]{width:auto}
.btn{padding:11px 22px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;border:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:.25s}
.btn-primary{background:#3b82f6;color:#fff;box-shadow:0 4px 15px var(--blue-glow)}.btn-primary:hover{background:#2563eb;transform:translateY(-2px)}
.btn-green{background:#10b981;color:#fff}.btn-green:hover{background:#059669;transform:translateY(-2px)}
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

/* ---------- Tablet / Phone ---------- */
@media(max-width:1100px){
    .navbar{padding:12px 16px;gap:10px}
    .nav-brand{order:1;font-size:19px}
    .logo-box{padding:6px 8px;font-size:16px}
    .menu-btn{display:inline-flex;order:2;margin-left:auto}
    .nav-search{order:3;flex:1 1 100%}
    .nav-links{order:4;flex:1 1 100%;display:none;flex-direction:column;align-items:stretch;gap:4px;padding:6px 0 4px}
    .nav-links.open{display:flex}
    .nav-links a{padding:12px 14px;border-radius:12px;font-size:15px}
    .nav-tools{margin:8px 0 0;padding-top:12px;border-top:1px solid var(--card-border)}
}
@media(max-width:768px){
    .container{margin:18px auto;padding:0 14px}
    .panel{padding:18px;border-radius:16px}
    .header-title h1{font-size:22px}
    .stats-grid{grid-template-columns:repeat(2,1fr);gap:12px}
    .stat-card{padding:16px}
    .stat-value{font-size:23px}
    .grid-2{grid-template-columns:1fr}
    .fg{min-width:100%}
    .kv{grid-template-columns:100px 1fr}
    .btn{padding:10px 16px}
    th,td{padding:10px 10px}
}


/* ---------- Profile menu ---------- */
.user-menu{position:relative}
.user-btn{display:flex;align-items:center;gap:8px;background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);padding:4px 12px 4px 4px;border-radius:30px;cursor:pointer;font-size:13px;font-weight:500}
.user-btn:hover{border-color:rgba(59,130,246,.5)}
.avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;display:grid;place-items:center;font-size:12px;font-weight:700;flex-shrink:0}
.user-pop{display:none;position:absolute;right:0;top:calc(100% + 10px);width:300px;background:var(--bg-color);border:1px solid var(--card-border);border-radius:16px;box-shadow:0 18px 40px rgba(0,0,0,.28);z-index:200;overflow:hidden}
.user-pop.open{display:block}
.up-head{display:flex;gap:12px;align-items:center;padding:18px;border-bottom:1px solid var(--card-border)}
.up-head .avatar{width:46px;height:46px;font-size:17px}
.up-head b{display:block;font-size:15px}
.up-head small{color:var(--text-muted);font-size:12px;word-break:break-all}
.up-body{padding:10px 18px}
.up-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;font-size:13px}
.up-row span:first-child{color:var(--text-muted)}
.up-links{padding:6px 10px;border-top:1px solid var(--card-border)}
.up-links a{display:block;padding:9px 8px;border-radius:8px;font-size:13px;color:var(--text-main)}
.up-links a:hover{background:var(--table-hover)}
.up-foot{padding:12px 18px;border-top:1px solid var(--card-border)}
.up-foot .btn{width:100%}
@media(max-width:1100px){
    .nav-tools{flex-direction:column;align-items:stretch;gap:10px}
    .user-btn{display:none}
    .user-menu{width:100%}
    .user-pop{display:block;position:static;width:100%;box-shadow:none;border-radius:14px}
}


</style>
@stack('styles')
</head>
<body>
@php
    $nav = [
        ['dashboard', 'Dashboard', 'dashboard'],
        ['admin.home', 'Assets & Tickets', 'admin.home|assets.*|tickets.*|search'],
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
    <a href="{{ route('dashboard') }}" class="nav-brand"><span class="logo-box">⚡</span> AssetCare</a>

    <div class="nav-search">
        <form method="GET" action="{{ route('search') }}" autocomplete="off">
            <span class="ico">🔍</span>
            <input type="search" name="q" id="navSearch" data-url="{{ route('search.suggest') }}" placeholder="Search asset, code, ticket..." value="{{ request()->routeIs('search') ? request('q') : '' }}" maxlength="60">
            <span class="kbd">/</span>
        </form>
        <div class="search-box" id="searchBox"></div>
    </div>

    <button type="button" class="menu-btn" id="menuBtn" aria-label="Menu" aria-expanded="false">☰</button>

    <div class="nav-links" id="navLinks">
        @foreach ($nav as [$route, $label, $pattern])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...explode('|', $pattern)) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach

                <div class="nav-tools">
            <button id="theme-toggle" class="theme-btn" title="Toggle Theme" type="button">🌙</button>

            @php
                $u = auth()->user();
                $initials = collect(preg_split('/\s+/', trim($u->name)))->take(2)
                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
            @endphp
            <div class="user-menu" id="userMenu">
                <button type="button" class="user-btn" id="userBtn" aria-expanded="false" aria-haspopup="true">
                    <span class="avatar">{{ $initials }}</span>
                    <span>{{ \Illuminate\Support\Str::limit($u->name, 14) }}</span>
                    <span style="font-size:10px">▾</span>
                </button>

                <div class="user-pop" id="userPop">
                    <div class="up-head">
                        <span class="avatar">{{ $initials }}</span>
                        <div>
                            <b>{{ $u->name }}</b>
                            <small>{{ $u->email }}</small>
                        </div>
                    </div>

                    <div class="up-body">
                        <div class="up-row"><span>Role</span><span class="badge bg-blue">{{ ucfirst($u->role ?? 'admin') }}</span></div>
                        <div class="up-row"><span>Member since</span><b>{{ $u->created_at?->format('d M Y') ?? '—' }}</b></div>
                        <div class="up-row"><span>Today</span><b>{{ now()->format('d M Y') }}</b></div>
                    </div>

                    <div class="up-links">
                        @if (Route::has('import.index'))
                            <a href="{{ route('import.index') }}">📥 Bulk import assets</a>
                            <a href="{{ route('export.assets') }}">📤 Export assets (CSV)</a>
                            <a href="{{ route('export.tickets') }}">📤 Export tickets (CSV)</a>
                        @endif
                    </div>

                    <div class="up-foot">
                        <form method="POST" action="{{ route('logout') }}" style="margin:0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    @if (session('ok'))<div class="alert alert-ok">✅ {{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="alert alert-err">⚠️ {{ $errors->first() }}</div>@endif

    @yield('content')
</div>

<script>
// ---------- Theme toggle ----------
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

// ---------- Mobile menu ----------
(function(){
    var btn=document.getElementById('menuBtn'),links=document.getElementById('navLinks');
    if(!btn||!links){return;}
    function setOpen(open){
        links.classList.toggle('open',open);
        btn.setAttribute('aria-expanded',open?'true':'false');
        btn.textContent=open?'✕':'☰';
    }
    btn.addEventListener('click',function(){setOpen(!links.classList.contains('open'));});
    links.addEventListener('click',function(e){if(e.target.closest('a')){setOpen(false);}});
    window.addEventListener('resize',function(){if(window.innerWidth>1100){setOpen(false);}});
})();

// ---------- Live search dropdown ----------
(function(){
    var input=document.getElementById('navSearch'),box=document.getElementById('searchBox');
    if(!input||!box){return;}
    var timer=null,ctrl=null;

    function hide(){box.style.display='none';box.textContent='';}
    function head(t){var d=document.createElement('div');d.className='sb-head';d.textContent=t;box.appendChild(d);}
    function item(title,sub,href){
        var a=document.createElement('a');a.className='sb-item';a.href=href;
        var b=document.createElement('b');b.textContent=title;
        var s=document.createElement('small');s.textContent=sub;
        a.appendChild(b);a.appendChild(s);box.appendChild(a);
    }
    function render(d,q){
        box.textContent='';
        if(!d.assets.length&&!d.tickets.length){
            var e=document.createElement('div');e.className='sb-empty';e.textContent='No results for "'+q+'"';
            box.appendChild(e);box.style.display='block';return;
        }
        if(d.assets.length){head('Assets');d.assets.forEach(function(a){item(a.code+' · '+a.name,(a.location||'No location')+' · '+a.status,a.url);});}
        if(d.tickets.length){head('Tickets');d.tickets.forEach(function(t){item(t.ticket_no+' · '+t.asset,t.issue,t.url);});}
        var all=document.createElement('a');all.className='sb-all';
        all.href=input.form.action+'?q='+encodeURIComponent(q);all.textContent='See all results →';
        box.appendChild(all);box.style.display='block';
    }

    input.addEventListener('input',function(){
        var q=input.value.trim();clearTimeout(timer);
        if(q.length<2){hide();return;}
        timer=setTimeout(function(){
            if(ctrl){ctrl.abort();}
            ctrl=new AbortController();
            fetch(input.dataset.url+'?q='+encodeURIComponent(q),{headers:{'Accept':'application/json'},signal:ctrl.signal,credentials:'same-origin'})
                .then(function(r){return r.ok?r.json():null;})
                .then(function(d){if(d&&input.value.trim()===q){render(d,q);}})
                .catch(function(){});
        },250);
    });
    input.addEventListener('focus',function(){if(box.childNodes.length){box.style.display='block';}});
    input.addEventListener('keydown',function(e){if(e.key==='Escape'){hide();input.blur();}});
    document.addEventListener('click',function(e){if(!e.target.closest('.nav-search')){hide();}});
    document.addEventListener('keydown',function(e){
        if(e.key==='/'&&!/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)){e.preventDefault();input.focus();}
    });
})();

// ---------- Click-to-sort for every table ----------
(function(){
    var MON={jan:0,feb:1,mar:2,apr:3,may:4,jun:5,jul:6,aug:7,sep:8,oct:9,nov:10,dec:11};
    var ORDER={
        'open':0,'in progress':1,'resolved':2,
        'critical':0,'high':1,'medium':2,'low':3,
        'purchased':0,'received':1,'in use':2,'under maintenance':3,'retired':4,'disposed':5
    };

    function cellValue(td){
        if(td.dataset.v!==undefined){return td.dataset.v.trim();}
        var f=td.querySelector('input:not([type=hidden]),select');
        return (f?f.value:td.textContent).trim();
    }
    function parse(v){
        if(v===''||v==='—'||v==='-'){return {e:true};}
        var lc=v.toLowerCase();
        if(ORDER.hasOwnProperty(lc)){return {n:ORDER[lc]};}
        var m=v.match(/^(\d{1,2}) ([A-Za-z]{3}) (\d{4})$/);
        if(m&&MON[m[2].toLowerCase()]!==undefined){return {n:new Date(+m[3],MON[m[2].toLowerCase()],+m[1]).getTime()};}
        if(/^\d{4}-\d{2}-\d{2}$/.test(v)){return {n:Date.parse(v)};}
        var num=v.replace(/[৳,%\s]/g,'').replace(/[A-Za-z]+$/,'');
        if(num!==''&&!isNaN(num)){return {n:parseFloat(num)};}
        return {s:lc};
    }
    function cmp(a,b){
        if(a.n!==undefined&&b.n!==undefined){return a.n-b.n;}
        if(a.n!==undefined){return -1;}
        if(b.n!==undefined){return 1;}
        return a.s.localeCompare(b.s,undefined,{numeric:true});
    }

    document.querySelectorAll('table').forEach(function(table){
        var tbody=table.tBodies[0],head=table.tHead;
        if(!tbody||!head){return;}
        head.querySelectorAll('th').forEach(function(th){
            var label=th.textContent.trim().toLowerCase();
            if(label===''||label==='action'){return;}
            th.classList.add('sortable');
            th.title='Click to sort';
            var arr=document.createElement('span');arr.className='arr';th.appendChild(arr);
            var dir=1;

            th.addEventListener('click',function(){
                var rows=Array.prototype.filter.call(tbody.rows,function(r){return !r.querySelector('td[colspan]');});
                if(rows.length<2){return;}
                var idx=th.cellIndex;
                var keyed=rows.map(function(r,i){return {r:r,i:i,v:parse(cellValue(r.cells[idx]))};});
                keyed.sort(function(x,y){
                    if(x.v.e&&y.v.e){return x.i-y.i;}
                    if(x.v.e){return 1;}
                    if(y.v.e){return -1;}
                    return (cmp(x.v,y.v)*dir)||(x.i-y.i);
                });
                keyed.forEach(function(k){tbody.appendChild(k.r);});
                head.querySelectorAll('.arr').forEach(function(a){a.textContent='';});
                arr.textContent=dir===1?'▲':'▼';
                dir=-dir;
            });
        });
    });
})();
</script>

<script>
// ---------- Profile menu ----------
(function(){
    var btn=document.getElementById('userBtn'),pop=document.getElementById('userPop');
    if(!btn||!pop){return;}
    function setOpen(o){pop.classList.toggle('open',o);btn.setAttribute('aria-expanded',o?'true':'false');}
    btn.addEventListener('click',function(e){e.stopPropagation();setOpen(!pop.classList.contains('open'));});
    document.addEventListener('click',function(e){if(!e.target.closest('#userMenu')){setOpen(false);}});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'){setOpen(false);}});
})();
</script>

@stack('scripts')
</body>
</html>