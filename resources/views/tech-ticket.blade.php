<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ticket – AssetCare</title>
<script>
(function () {
    try {
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    } catch (e) {}
})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg-color:#f1f5f9;--card-bg:#ffffff;--card-border:#e2e8f0;--text-main:#0f172a;--text-muted:#64748b;--nav-bg:rgba(255,255,255,.92);--input-bg:#ffffff;--table-hover:#f8fafc;--blue-glow:rgba(59,130,246,.25);--green-glow:rgba(16,185,129,.25);--red-glow:rgba(239,68,68,.25);--link:#2563eb}
[data-theme="dark"]{color-scheme:dark;--bg-color:#0b0f19;--card-bg:rgba(255,255,255,.04);--card-border:rgba(255,255,255,.09);--text-main:#f8fafc;--text-muted:#94a3b8;--nav-bg:rgba(11,15,25,.85);--input-bg:rgba(255,255,255,.06);--table-hover:rgba(255,255,255,.03);--blue-glow:rgba(59,130,246,.5);--green-glow:rgba(16,185,129,.5);--red-glow:rgba(239,68,68,.5);--link:#60a5fa}
[data-theme="dark"] option{background:#0f172a;color:#f8fafc}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins','Hind Siliguri','Nirmala UI','Segoe UI',sans-serif}
body{background-color:var(--bg-color);color:var(--text-main);min-height:100vh;transition:background-color .3s,color .3s;background-image:radial-gradient(circle at 15% 50%,rgba(59,130,246,.05),transparent 25%),radial-gradient(circle at 85% 30%,rgba(168,85,247,.05),transparent 25%)}
a{text-decoration:none;color:inherit;transition:.3s}
a.lnk{color:var(--link);font-weight:500}a.lnk:hover{text-decoration:underline}
.navbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:16px 40px;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--card-border);position:sticky;top:0;z-index:100}
.nav-brand{display:flex;align-items:center;gap:12px;font-size:21px;font-weight:700;letter-spacing:1px}
.nav-brand .role{font-size:12px;font-weight:500;letter-spacing:0;padding:3px 10px;border-radius:20px;background:rgba(59,130,246,.15);color:#3b82f6;border:1px solid rgba(59,130,246,.3)}
.logo-box{background:linear-gradient(135deg,#3b82f6,#8b5cf6);padding:8px 10px;border-radius:10px;font-size:18px;color:#fff;box-shadow:0 0 15px var(--blue-glow)}
.nav-links{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.nav-links a{padding:8px 18px;border-radius:30px;font-size:14px;color:var(--text-muted);border:1px solid transparent}
.nav-links a:hover{color:var(--text-main);background:var(--table-hover);border-color:var(--card-border)}
.nav-links a.active{background:rgba(59,130,246,.15);color:#3b82f6;border-color:rgba(59,130,246,.3)}
.theme-btn{background:var(--card-bg);border:1px solid var(--card-border);color:var(--text-main);padding:8px 14px;border-radius:10px;cursor:pointer;font-size:16px;transition:.3s}
.theme-btn:hover{background:var(--table-hover)}
.theme-fab{position:fixed;right:18px;top:18px;z-index:200}
.container{max-width:1200px;margin:34px auto;padding:0 20px}
.narrow{max-width:430px;margin:12vh auto 0}
.header-title{margin-bottom:24px;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px}
.header-title h1{font-size:27px;font-weight:600;margin-bottom:4px}
.header-title p{color:var(--text-muted);font-size:14px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.row form{margin:0}
.muted{color:var(--text-muted);font-size:13px}
.alert{padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:14px;border:1px solid}
.alert-ok{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.3);color:#059669}
.alert-err{background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.3);color:#dc2626}
[data-theme="dark"] .alert-ok{color:#34d399}[data-theme="dark"] .alert-err{color:#f87171}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-bottom:24px}
.stat-card{background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:22px;position:relative;overflow:hidden;backdrop-filter:blur(10px)}
.stat-card::before{content:'';position:absolute;inset:0;opacity:.15;pointer-events:none}
.stat-card.red::before{background:radial-gradient(circle at top right,#ef4444,transparent 70%)}
.stat-card.orange::before{background:radial-gradient(circle at top right,#f97316,transparent 70%)}
.stat-card.green::before{background:radial-gradient(circle at top right,#10b981,transparent 70%)}
.stat-card.blue::before{background:radial-gradient(circle at top right,#3b82f6,transparent 70%)}
.stat-content{position:relative;z-index:1}
.stat-title{font-size:14px;color:var(--text-muted);font-weight:500}
.stat-value{font-size:36px;font-weight:700;margin-top:6px}
.btn{padding:11px 22px;border-radius:12px;font-size:14px;font-weight:500;cursor:pointer;border:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:.3s;line-height:1.2;text-decoration:none}
.btn-primary{background:#3b82f6;color:#fff;box-shadow:0 4px 15px var(--blue-glow)}.btn-primary:hover{background:#2563eb;transform:translateY(-2px)}
.btn-danger{background:#ef4444;color:#fff;box-shadow:0 4px 15px var(--red-glow)}.btn-danger:hover{background:#dc2626}
.btn-outline{background:transparent;color:var(--text-main);border:1px solid var(--card-border)}.btn-outline:hover{background:var(--table-hover)}
.btn-sm{padding:7px 14px;font-size:13px;border-radius:10px}
.btn-block{width:100%}
.grid-2{display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px;margin-bottom:24px;align-items:start}
.panel{background:var(--card-bg);border:1px solid var(--card-border);border-radius:20px;padding:24px;backdrop-filter:blur(10px);margin-bottom:24px}
.grid-2 .panel{margin-bottom:0}
.panel-title{font-size:16px;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:10px}
.dot{width:8px;height:8px;border-radius:50%;display:inline-block}
.dot-blue{background:#3b82f6;box-shadow:0 0 10px #3b82f6}.dot-green{background:#10b981;box-shadow:0 0 10px #10b981}
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;text-align:left}
th{font-size:12px;text-transform:uppercase;color:var(--text-muted);font-weight:600;padding:12px 14px;border-bottom:1px solid var(--card-border);white-space:nowrap}
td{padding:13px 14px;font-size:14px;border-bottom:1px solid var(--card-border);color:var(--text-main);vertical-align:middle}
tr:last-child td{border-bottom:none}
tbody tr:hover td{background:var(--table-hover)}
td.empty-msg{text-align:center;color:var(--text-muted);padding:26px}
.badge{padding:4px 11px;border-radius:20px;font-size:12px;font-weight:500;display:inline-block;white-space:nowrap}
.bg-red{background:rgba(239,68,68,.15);color:#ef4444;border:1px solid rgba(239,68,68,.3)}
.bg-yellow{background:rgba(245,158,11,.15);color:#d97706;border:1px solid rgba(245,158,11,.3)}
.bg-green{background:rgba(16,185,129,.15);color:#059669;border:1px solid rgba(16,185,129,.3)}
.bg-blue{background:rgba(59,130,246,.15);color:#2563eb;border:1px solid rgba(59,130,246,.3)}
[data-theme="dark"] .bg-yellow{color:#fbbf24}[data-theme="dark"] .bg-green{color:#34d399}[data-theme="dark"] .bg-blue{color:#60a5fa}
label{display:block;font-size:13px;font-weight:500;color:var(--text-muted);margin-top:14px}
input,select,textarea{width:100%;margin-top:6px;padding:10px 12px;border-radius:10px;font-size:14px;background:var(--input-bg);color:var(--text-main);border:1px solid var(--card-border);outline:none;transition:.2s}
input:focus,select:focus,textarea:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2)}
.inline-form{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.inline-form input{width:auto;margin-top:0;min-width:160px;flex:1}
.kv{display:grid;grid-template-columns:130px 1fr;gap:10px 14px;font-size:14px}
.kv b{color:var(--text-muted);font-weight:500}
.thumb{max-width:100%;max-height:260px;border-radius:12px;border:1px solid var(--card-border);margin-top:16px}
.login-card{text-align:center}
.login-card h1{font-size:24px;margin:10px 0 4px}
.login-card form{text-align:left;margin-top:6px}
.login-icon{display:inline-grid;place-items:center;width:56px;height:56px;border-radius:16px;font-size:26px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);box-shadow:0 0 22px var(--blue-glow)}
@media(max-width:768px){.navbar{padding:14px}.grid-2{grid-template-columns:1fr}.kv{grid-template-columns:100px 1fr}.header-title h1{font-size:22px}}
</style>
</head>
<body>
<header class="navbar">
<div class="nav-brand"><span class="logo-box">⚡</span> AssetCare <span class="role">Technician</span></div>
<div class="row">
<span class="muted">👤 {{ $tech->name }}</span>
<button type="button" class="theme-btn js-theme" title="Toggle theme">🌙</button>
<form method="POST" action="{{ route('tech.logout') }}">@csrf<button class="btn btn-outline btn-sm" type="submit">Logout</button></form>
</div>
</header>
<div class="container">

@if (session('ok'))<div class="alert alert-ok">✅ {{ session('ok') }}</div>@endif
@if ($errors->any())<div class="alert alert-err">⚠️ {{ $errors->first() }}</div>@endif

<div class="header-title">
<div>
<h1>{{ $ticket->ticket_no }}
<span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$ticket->status] ?? 'bg-blue' }}">{{ $ticket->status }}</span></h1>
<p><a class="lnk" href="{{ route('tech.tickets') }}">← Back to my Ticket</a></p>
</div>
</div>

<div class="grid-2">

<div class="panel">
<div class="panel-title"><span class="dot dot-blue"></span> Ticket Information</div>
<div class="kv">
<b>Asset</b><span>{{ $ticket->asset->name }} ({{ $ticket->asset->code }})</span>
<b>Location</b><span>{{ $ticket->asset->location ?? '—' }}</span>
<b>Problem</b><span>{{ $ticket->issue }}</span>
<b>Priority</b><span><span class="badge {{ ['High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$ticket->priority] ?? 'bg-blue' }}">{{ $ticket->priority }}</span></span>
<b>Reporter</b><span>{{ $ticket->reporter }}</span>
<b>Created</b><span>{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
@if ($ticket->resolved_at)
<b>Resolved</b><span>{{ $ticket->resolved_at->format('d M Y, h:i A') }}</span>
@endif
</div>
@if (! empty($ticket->photo_path))
<a href="{{ asset('storage/' . $ticket->photo_path) }}" target="_blank"><img class="thumb" src="{{ asset('storage/' . $ticket->photo_path) }}" alt="Issue photo"></a>
@endif
</div>

<div class="panel">
<div class="panel-title"><span class="dot dot-green"></span> Work Update</div>
<form method="POST" action="{{ route('tech.ticket.update', $ticket->id) }}">
@csrf
@method('PATCH')
<label>Status
<select name="status">
@foreach (['Open', 'In Progress', 'Resolved'] as $s)<option @selected(old('status', $ticket->status) === $s)>{{ $s }}</option>@endforeach
</select></label>
<label>Work Note (Reruired to Resolved)
<textarea name="technician_note" rows="5" maxlength="1000">{{ old('technician_note', $ticket->technician_note) }}</textarea></label>
<label>Cost
<input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $ticket->cost) }}"></label>
<br>
<button class="btn btn-primary btn-block" type="submit">Save</button>
</form>
</div>

</div>

</div>
<script>
(function () {
    var root = document.documentElement;
    var buttons = document.querySelectorAll('.js-theme');
    function paint() {
        var dark = root.getAttribute('data-theme') === 'dark';
        for (var i = 0; i < buttons.length; i++) { buttons[i].textContent = dark ? '☀️' : '🌙'; }
    }
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].addEventListener('click', function () {
            var dark = root.getAttribute('data-theme') === 'dark';
            if (dark) { root.removeAttribute('data-theme'); } else { root.setAttribute('data-theme', 'dark'); }
            try { localStorage.setItem('theme', dark ? 'light' : 'dark'); } catch (e) {}
            paint();
        });
    }
    paint();
})();
</script>
</body>
</html>