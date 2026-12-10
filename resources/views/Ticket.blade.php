<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AssetCare – {{ $ticket->ticket_no }}</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

:root {
    --bg-color: #f1f5f9;
    --card-bg: #ffffff;
    --card-border: #e2e8f0;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --nav-bg: rgba(255, 255, 255, 0.9);
    --table-hover: #f8fafc;
    --input-bg: #f8fafc;
    --input-border: #cbd5e1;
    --blue-glow: rgba(59, 130, 246, 0.2);
}

[data-theme="dark"] {
    --bg-color: #0b0f19;
    --card-bg: rgba(255, 255, 255, 0.03);
    --card-border: rgba(255, 255, 255, 0.08);
    --text-main: #f8fafc;
    --text-muted: #94a3b8;
    --nav-bg: rgba(11, 15, 25, 0.8);
    --table-hover: rgba(255, 255, 255, 0.02);
    --input-bg: rgba(0, 0, 0, 0.2);
    --input-border: rgba(255, 255, 255, 0.1);
    --blue-glow: rgba(59, 130, 246, 0.5);
}

* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

body {
    background-color: var(--bg-color);
    color: var(--text-main);
    min-height: 100vh;
    transition: background-color 0.3s, color 0.3s;
    background-image: radial-gradient(circle at 15% 50%, rgba(59, 130, 246, 0.05), transparent 25%),
                      radial-gradient(circle at 85% 30%, rgba(168, 85, 247, 0.05), transparent 25%);
}

a { text-decoration: none; color: inherit; }
a:hover { text-decoration: none; }

/* ---------- Navbar ---------- */
.navbar {
    display: flex; justify-content: space-between; align-items: center;
    padding: 20px 40px; background: var(--nav-bg); backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--card-border); position: sticky; top: 0; z-index: 100;
}
.nav-brand { display: flex; align-items: center; gap: 12px; font-size: 22px; font-weight: 700; }
.nav-brand .logo-box { background: linear-gradient(135deg, #3b82f6, #8b5cf6); padding: 8px 10px; border-radius: 10px; font-size: 18px; color: #fff; box-shadow: 0 0 15px var(--blue-glow); }
.nav-links { display: flex; gap: 10px; align-items: center; }
.nav-links a { padding: 8px 18px; border-radius: 30px; font-size: 14px; color: var(--text-muted); border: 1px solid transparent; }
.nav-links a:hover { color: var(--text-main); background: var(--table-hover); border-color: var(--card-border); }
.theme-btn { background: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-main); padding: 8px 14px; border-radius: 10px; cursor: pointer; font-size: 16px; margin-left: 15px; }

/* ---------- Main Layout ---------- */
.container { max-width: 1300px; margin: 40px auto; padding: 0 20px; }
.header-title { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 15px; }
.header-title h1 { font-size: 26px; font-weight: 600; margin-bottom: 5px; display: flex; align-items: center; gap: 12px; }
.header-title p { color: var(--text-muted); font-size: 14px; }

/* ---------- Panels ---------- */
.grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; margin-bottom: 25px; }
.panel { background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 24px; backdrop-filter: blur(10px); }
.panel-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

/* ---------- Info Grid ---------- */
.kv { display: grid; grid-template-columns: 120px 1fr; gap: 12px 10px; font-size: 14px; }
.kv b { color: var(--text-muted); font-weight: 500; }
.kv span { color: var(--text-main); font-weight: 500; }

/* ---------- Forms ---------- */
label { display: block; font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 15px; margin-bottom: 6px; }
input, select, textarea {
    width: 100%; padding: 12px 15px; border-radius: 10px;
    background: var(--input-bg); border: 1px solid var(--input-border);
    color: var(--text-main); font-family: inherit; font-size: 14px; transition: 0.2s;
}
input:focus, select:focus, textarea:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.2); }
textarea { resize: vertical; }

/* ---------- Buttons ---------- */
.btn { padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: 0.3s; }
.btn-primary { background: #3b82f6; color: white; box-shadow: 0 4px 15px var(--blue-glow); }
.btn-primary:hover { background: #2563eb; transform: translateY(-2px); }
.btn-outline { background: transparent; color: var(--text-main); border: 1px solid var(--card-border); }
.btn-outline:hover { background: var(--table-hover); }

/* ---------- Badges ---------- */
.badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
.bg-red { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }
.bg-yellow { background: rgba(245, 158, 11, 0.15); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.3); }
.bg-green { background: rgba(16, 185, 129, 0.15); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3); }
.bg-blue { background: rgba(59, 130, 246, 0.15); color: #2563eb; border: 1px solid rgba(59, 130, 246, 0.3); }

.alert-success { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #059669; padding: 15px; border-radius: 12px; margin-bottom: 20px; }
.alert-error { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 15px; border-radius: 12px; margin-bottom: 20px; }

@media(max-width: 768px) {
    .navbar { flex-direction: column; gap: 15px; padding: 15px; }
    .nav-links { width: 100%; overflow-x: auto; padding-bottom: 5px; }
    .header-title { flex-direction: column; align-items: flex-start; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-brand">
        <span class="logo-box">⚡</span> AssetCare
    </div>
    <div class="nav-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.home') }}">Assets & Tickets</a>
        <a href="{{ route('warranty.index') }}">Warranty</a>
        <a href="{{ route('maintenance.index') }}">Maintenance</a>
        <a href="{{ route('technicians.index') }}">Technicians</a>
        <button id="theme-toggle" class="theme-btn" title="Toggle Theme">🌙</button>
         <form method="POST" action="{{ route('tech.logout') }}">@csrf<button class="btn btn-outline btn-sm" type="submit">Logout</button></form>
    </div>
</nav>

<div class="container">
    <!-- Alerts -->
    @if (session('ok'))
        <div class="alert-success">✅ {{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-error">⚠️ {{ $errors->first() }}</div>
    @endif

    <!-- Header -->
    <div class="header-title">
        <div>
            <h1>
                {{ $ticket->ticket_no }}
                <span class="badge {{ ['Open' => 'bg-red', 'In Progress' => 'bg-yellow', 'Resolved' => 'bg-green'][$ticket->status] ?? 'bg-blue' }}">
                    {{ $ticket->status }}
                </span>
            </h1>
            <p>Ticket Details & Work Update</p>
        </div>
        <a href="{{ route('admin.home') }}" class="btn btn-outline">← All Ticket</a>
    </div>

    <!-- Main Grid -->
    <div class="grid-2">
        
        <!-- Ticket Info Panel -->
        <div class="panel">
            <div class="panel-title">🎫 Ticket Information</div>
            <div class="kv">
                <b>Asset</b><span>{{ $ticket->asset->name }} ({{ $ticket->asset->code }})</span>
                <b>Issue</b><span>{{ $ticket->issue }}</span>
                <b>Priority</b>
                <span>
                    <span class="badge {{ ['High' => 'bg-red', 'Medium' => 'bg-yellow', 'Low' => 'bg-blue'][$ticket->priority] ?? 'bg-blue' }}">
                        {{ $ticket->priority }}
                    </span>
                </span>
                <b>Reporter</b><span>{{ $ticket->reporter }}</span>
                <b>Type</b><span>{{ $ticket->source === 'Maintenance' ? 'Maintenance (Auto)' : 'QR Issue Report' }}</span>
                <b>Created</b><span>{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
                <b>Technician</b><span>{{ $ticket->technician?->name ?? 'Unassigned' }}</span>
                @if ($ticket->resolved_at)
                    <b>Resolved</b><span>{{ $ticket->resolved_at->format('d M Y, h:i A') }}</span>
                @endif
                @if ($ticket->cost !== null)
                    <b>Cost</b><span>{{ number_format((float) $ticket->cost, 2) }}</span>
                @endif
            </div>
        </div>

        <!-- Work Update Panel -->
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

                <label>Status</label>
                <select name="status">
                    @foreach (['Open', 'In Progress', 'Resolved'] as $s)
                        <option @selected(old('status', $ticket->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>

                <label>Work Note</label>
                <textarea name="technician_note" rows="4" maxlength="1000">{{ old('technician_note', $ticket->technician_note) }}</textarea>

                <label>Cost</label>
                <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $ticket->cost) }}">

                <p style="margin-top: 20px;">
                    <button class="btn btn-primary">Save Changes</button>
                </p>

                @if ($technicians->isEmpty())
                    <p style="margin-top: 10px; font-size: 13px; color: var(--text-muted);">
                         No Technicians available. Please add one on the <a href="{{ route('technicians.index') }}" style="color: #3b82f6;">Technicians Page</a> first
                    </p>
                @endif
            </form>
        </div>

    </div>
</div>

<script>
    const themeBtn = document.getElementById('theme-toggle');
    const htmlTag = document.documentElement;
    
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        htmlTag.setAttribute('data-theme', savedTheme);
        themeBtn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    }

    themeBtn.addEventListener('click', () => {
        const currentTheme = htmlTag.getAttribute('data-theme');
        if (currentTheme === 'dark') {
            htmlTag.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            themeBtn.textContent = '🌙';
        } else {
            htmlTag.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            themeBtn.textContent = '☀️';
        }
    });
</script>
</body>
</html>