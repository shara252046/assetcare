<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AssetCare – Smart Asset & Maintenance Management</title>
<meta name="description" content="Track assets, automate maintenance, manage tickets, vendors, budget and warranty from one smart dashboard.">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E⚡%3C/text%3E%3C/svg%3E">
<script>(function(){try{if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
    --bg:#f8fafc;--bg-alt:#eef2f7;--card:#ffffff;--border:#e2e8f0;
    --text:#0f172a;--muted:#64748b;--nav:rgba(255,255,255,.85);
    --primary:#3b82f6;--primary-dark:#2563eb;--violet:#8b5cf6;
    --glow:rgba(59,130,246,.25);--shadow:0 20px 50px rgba(15,23,42,.10);
}
[data-theme="dark"]{
    --bg:#0b0f19;--bg-alt:#0f1524;--card:rgba(255,255,255,.04);--border:rgba(255,255,255,.09);
    --text:#f8fafc;--muted:#94a3b8;--nav:rgba(11,15,25,.8);
    --glow:rgba(59,130,246,.45);--shadow:0 20px 50px rgba(0,0,0,.45);
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{background:var(--bg);color:var(--text);line-height:1.6;overflow-x:hidden;transition:background-color .3s,color .3s}
a{text-decoration:none;color:inherit}
.wrap{max-width:1200px;margin:0 auto;padding:0 24px}

/* ---------- Buttons ---------- */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 28px;border-radius:12px;font-size:15px;font-weight:600;border:1px solid transparent;cursor:pointer;transition:.25s}
.btn-primary{background:linear-gradient(135deg,var(--primary),var(--violet));color:#fff;box-shadow:0 8px 24px var(--glow)}
.btn-primary:hover{transform:translateY(-3px);box-shadow:0 12px 30px var(--glow)}
.btn-ghost{background:var(--card);color:var(--text);border-color:var(--border)}
.btn-ghost:hover{transform:translateY(-3px);border-color:var(--primary)}
.btn-sm{padding:9px 20px;font-size:14px;border-radius:10px}

/* ---------- Navbar ---------- */
.nav{position:fixed;top:0;left:0;right:0;z-index:100;background:var(--nav);backdrop-filter:blur(14px);border-bottom:1px solid var(--border)}
.nav .wrap{display:flex;align-items:center;justify-content:space-between;height:70px}
.brand{display:flex;align-items:center;gap:10px;font-size:22px;font-weight:700}
.logo{background:linear-gradient(135deg,var(--primary),var(--violet));color:#fff;padding:7px 10px;border-radius:10px;font-size:17px;box-shadow:0 0 16px var(--glow)}
.nav-links{display:flex;align-items:center;gap:6px}
.nav-links a.link{padding:8px 16px;border-radius:30px;font-size:14px;color:var(--muted);transition:.2s}
.nav-links a.link:hover{color:var(--text);background:var(--bg-alt)}
.nav-actions{display:flex;align-items:center;gap:10px}
.icon-btn{background:var(--card);border:1px solid var(--border);color:var(--text);width:40px;height:40px;border-radius:10px;cursor:pointer;font-size:16px}
.menu-btn{display:none}

/* ---------- Hero ---------- */
.hero{position:relative;padding:150px 0 90px;overflow:hidden}
.hero::before,.hero::after{content:'';position:absolute;border-radius:50%;filter:blur(90px);z-index:0}
.hero::before{width:480px;height:480px;background:rgba(59,130,246,.22);top:-120px;left:-120px}
.hero::after{width:420px;height:420px;background:rgba(139,92,246,.2);bottom:-120px;right:-80px}
.hero .wrap{position:relative;z-index:1;display:grid;grid-template-columns:1.05fr 1fr;gap:56px;align-items:center}
.pill{display:inline-flex;align-items:center;gap:8px;padding:7px 16px;border-radius:30px;font-size:13px;font-weight:500;background:rgba(59,130,246,.12);color:var(--primary);border:1px solid rgba(59,130,246,.3);margin-bottom:22px}
.pill i{width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 10px #10b981;display:inline-block}
.hero h1{font-size:54px;line-height:1.15;font-weight:800;letter-spacing:-1px;margin-bottom:20px}
.grad{background:linear-gradient(135deg,var(--primary),var(--violet));-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p.lead{font-size:18px;color:var(--muted);max-width:540px;margin-bottom:34px}
.hero-cta{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:34px}
.trust{display:flex;gap:26px;flex-wrap:wrap;color:var(--muted);font-size:14px}
.trust span::before{content:'✓';color:#10b981;font-weight:700;margin-right:8px}

/* ---------- Dashboard mockup ---------- */
.mock-wrap{position:relative}
.mock{background:var(--card);border:1px solid var(--border);border-radius:20px;box-shadow:var(--shadow);overflow:hidden;animation:float 6s ease-in-out infinite}
.mock-bar{display:flex;align-items:center;gap:7px;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--bg-alt)}
.mock-bar i{width:11px;height:11px;border-radius:50%;display:inline-block}
.mock-bar i:nth-child(1){background:#ef4444}.mock-bar i:nth-child(2){background:#f59e0b}.mock-bar i:nth-child(3){background:#10b981}
.mock-bar span{margin-left:10px;font-size:12px;color:var(--muted)}
.mock-body{padding:20px}
.tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px}
.tile{border:1px solid var(--border);border-radius:14px;padding:14px;position:relative;overflow:hidden}
.tile::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--primary)}
.tile.g::before{background:#10b981}.tile.o::before{background:#f59e0b}
.tile small{display:block;font-size:11px;color:var(--muted)}
.tile b{font-size:24px}
.chart{border:1px solid var(--border);border-radius:14px;padding:16px;margin-bottom:16px}
.chart small{font-size:12px;color:var(--muted)}
.bars{display:flex;align-items:flex-end;gap:10px;height:90px;margin-top:10px}
.bars span{flex:1;border-radius:6px 6px 0 0;background:linear-gradient(180deg,var(--primary),var(--violet));opacity:.9;transform-origin:bottom;animation:grow 1.2s ease both}
.rows .r{display:flex;justify-content:space-between;align-items:center;padding:10px 4px;border-bottom:1px solid var(--border);font-size:13px}
.rows .r:last-child{border-bottom:none}
.tag{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.t-red{background:rgba(239,68,68,.15);color:#ef4444}.t-yel{background:rgba(245,158,11,.15);color:#d97706}.t-grn{background:rgba(16,185,129,.15);color:#059669}
.float-card{position:absolute;background:var(--card);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow);padding:12px 16px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px;animation:float 5s ease-in-out infinite}
.float-card.a{left:-30px;bottom:60px;animation-delay:-2s}
.float-card.b{right:-18px;top:-18px;animation-delay:-1s}
.float-card em{font-style:normal;font-size:20px}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes grow{from{transform:scaleY(0)}to{transform:scaleY(1)}}

/* ---------- Stats ---------- */
.stats{padding:10px 0 70px}
.stats .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.stat{background:var(--card);border:1px solid var(--border);border-radius:18px;padding:24px;text-align:center}
.stat b{display:block;font-size:34px;font-weight:800}
.stat span{font-size:14px;color:var(--muted)}

/* ---------- Sections ---------- */
section.block{padding:90px 0}
section.alt{background:var(--bg-alt)}
.head{text-align:center;max-width:680px;margin:0 auto 54px}
.eyebrow{display:inline-block;font-size:13px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--primary);margin-bottom:10px}
.head h2{font-size:38px;font-weight:700;line-height:1.25;margin-bottom:14px}
.head p{color:var(--muted);font-size:16px}

/* ---------- Features ---------- */
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:28px;transition:.3s;position:relative;overflow:hidden}
.card:hover{transform:translateY(-8px);border-color:rgba(59,130,246,.5);box-shadow:var(--shadow)}
.ico{width:54px;height:54px;border-radius:14px;display:grid;place-items:center;font-size:25px;margin-bottom:18px;background:linear-gradient(135deg,rgba(59,130,246,.18),rgba(139,92,246,.18))}
.card h3{font-size:18px;margin-bottom:8px}
.card p{font-size:14px;color:var(--muted)}

/* ---------- Steps ---------- */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;position:relative}
.step{text-align:center;padding:10px}
.num{width:64px;height:64px;border-radius:50%;margin:0 auto 18px;display:grid;place-items:center;font-size:24px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--primary),var(--violet));box-shadow:0 8px 24px var(--glow)}
.step h3{font-size:17px;margin-bottom:6px}
.step p{font-size:14px;color:var(--muted)}

/* ---------- Roles ---------- */
.roles{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.role{background:var(--card);border:1px solid var(--border);border-radius:22px;padding:30px}
.role .badge{display:inline-block;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;margin-bottom:16px;background:rgba(59,130,246,.12);color:var(--primary)}
.role h3{font-size:21px;margin-bottom:14px}
.role ul{list-style:none}
.role li{font-size:14px;color:var(--muted);padding:6px 0 6px 26px;position:relative}
.role li::before{content:'✓';position:absolute;left:0;color:#10b981;font-weight:700}

/* ---------- CTA ---------- */
.cta{padding:80px 0}
.cta-box{background:linear-gradient(135deg,#1e3a8a,#2563eb 50%,#7c3aed);border-radius:28px;padding:64px 40px;text-align:center;color:#fff;position:relative;overflow:hidden}
.cta-box::before{content:'';position:absolute;width:360px;height:360px;border-radius:50%;background:rgba(255,255,255,.08);top:-140px;right:-100px}
.cta-box h2{font-size:36px;font-weight:700;margin-bottom:12px;position:relative}
.cta-box p{opacity:.9;margin-bottom:30px;font-size:17px;position:relative}
.cta-box .btn{background:#fff;color:#1e3a8a;position:relative}
.cta-box .btn:hover{transform:translateY(-3px)}
.cta-links{margin-top:18px;font-size:14px;opacity:.9;position:relative}
.cta-links a{text-decoration:underline}

/* ---------- Footer ---------- */
footer{border-top:1px solid var(--border);padding:34px 0;color:var(--muted);font-size:14px}
footer .wrap{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px}
footer .links{display:flex;gap:20px}
footer a:hover{color:var(--primary)}

/* ---------- Reveal animation ---------- */
[data-reveal]{opacity:0;transform:translateY(30px);transition:opacity .7s ease,transform .7s ease}
[data-reveal].show{opacity:1;transform:none}

/* ---------- Responsive ---------- */
@media(max-width:980px){
    .hero{padding-top:120px}
    .hero .wrap{grid-template-columns:1fr;gap:50px}
    .hero h1{font-size:40px}
    .features,.roles{grid-template-columns:repeat(2,1fr)}
    .steps{grid-template-columns:repeat(2,1fr)}
    .stats .grid{grid-template-columns:repeat(2,1fr)}
    .float-card.a{left:0}.float-card.b{right:0}
}
@media(max-width:720px){
    .menu-btn{display:inline-block}
    .nav-links{position:absolute;top:70px;left:0;right:0;flex-direction:column;align-items:stretch;gap:0;background:var(--bg);border-bottom:1px solid var(--border);padding:10px 24px 18px;display:none}
    .nav-links.open{display:flex}
    .nav-links a.link{padding:12px 6px;border-radius:0;border-bottom:1px solid var(--border)}
    .hero h1{font-size:34px}
    .features,.roles,.steps{grid-template-columns:1fr}
    .head h2,.cta-box h2{font-size:28px}
    .cta-box{padding:46px 22px}
    .float-card{display:none}
    footer .wrap{flex-direction:column;text-align:center}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}[data-reveal]{opacity:1;transform:none}}
</style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<header class="nav">
    <div class="wrap">
        <a href="#top" class="brand"><span class="logo">⚡</span> AssetCare</a>

        <nav class="nav-links" id="navLinks">
            <a class="link" href="#features">Features</a>
            <a class="link" href="#how">How it works</a>
            <a class="link" href="#roles">Who uses it</a>
        </nav>

        <div class="nav-actions">
            <button class="icon-btn" id="themeBtn" title="Toggle theme" type="button">🌙</button>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Open Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
            @endauth
            <button class="icon-btn menu-btn" id="menuBtn" type="button" title="Menu">☰</button>
        </div>
    </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero" id="top">
    <div class="wrap">
        <div data-reveal>
            <span class="pill"><i></i> Smart Asset & Maintenance Tracker</span>
            <h1>Manage every asset. <span class="grad">Never miss a service.</span></h1>
            <p class="lead">Track assets with QR codes, automate maintenance tickets, monitor warranty, control budget and let smart insights tell you what needs attention, all from one dashboard.</p>

            <div class="hero-cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Open Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login to Dashboard →</a>
                @endauth
                <a href="#features" class="btn btn-ghost">Explore Features</a>
            </div>

            <div class="trust">
                <span>QR based issue reporting</span>
                <span>Auto maintenance tickets</span>
                <span>Warranty email alerts</span>
            </div>
        </div>

        <!-- Dashboard preview -->
        <div class="mock-wrap" data-reveal>
            <div class="float-card b"><em>🔔</em> Warranty ends in 7 days</div>
            <div class="mock">
                <div class="mock-bar"><i></i><i></i><i></i><span>assetcare / dashboard</span></div>
                <div class="mock-body">
                    <div class="tiles">
                        <div class="tile"><small>Total Assets</small><b>128</b></div>
                        <div class="tile o"><small>Open Tickets</small><b>9</b></div>
                        <div class="tile g"><small>Availability</small><b>97%</b></div>
                    </div>

                    <div class="chart">
                        <small>Maintenance cost · last 7 months</small>
                        <div class="bars">
                            <span style="height:35%"></span>
                            <span style="height:55%"></span>
                            <span style="height:42%"></span>
                            <span style="height:70%"></span>
                            <span style="height:50%"></span>
                            <span style="height:85%"></span>
                            <span style="height:62%"></span>
                        </div>
                    </div>

                    <div class="rows">
                        <div class="r"><span>T-101 · AC not cooling</span><span class="tag t-red">High</span></div>
                        <div class="r"><span>T-102 · Printer service due</span><span class="tag t-yel">In Progress</span></div>
                        <div class="r"><span>T-103 · Laptop checkup</span><span class="tag t-grn">Resolved</span></div>
                    </div>
                </div>
            </div>
            <div class="float-card a"><em>✅</em> SLA met · 1h 20m</div>
        </div>
    </div>
</section>

<!-- ================= STATS ================= -->
<section class="stats">
    <div class="wrap">
        <div class="grid" data-reveal>
            <div class="stat"><b class="grad">12+</b><span>Powerful modules</span></div>
            <div class="stat"><b class="grad">QR</b><span>Instant issue reporting</span></div>
            <div class="stat"><b class="grad">Daily</b><span>Automatic maintenance check</span></div>
            <div class="stat"><b class="grad">2 Roles</b><span>Admin & Technician portals</span></div>
        </div>
    </div>
</section>

<!-- ================= FEATURES ================= -->
<section class="block alt" id="features">
    <div class="wrap">
        <div class="head" data-reveal>
            <span class="eyebrow">Features</span>
            <h2>Everything you need to keep assets running</h2>
            <p>From purchase to disposal, AssetCare tracks the full journey of every asset and helps you decide what to do next.</p>
        </div>

        <div class="features">
            <div class="card" data-reveal><div class="ico">📱</div><h3>QR Code Issue Reporting</h3><p>Every asset gets a QR code. Anyone can scan it and report a problem with a photo, no login needed.</p></div>
            <div class="card" data-reveal><div class="ico">🛠️</div><h3>Auto Maintenance Tickets</h3><p>Set a service interval once. When the due date arrives, a ticket is created automatically every day at 7 AM.</p></div>
            <div class="card" data-reveal><div class="ico">🛡️</div><h3>Warranty Alerts</h3><p>Get an email 30 days before a warranty expires, so you never lose free repairs again.</p></div>
            <div class="card" data-reveal><div class="ico">🔄</div><h3>Asset Lifecycle</h3><p>Follow each asset from Purchased to In Use, Under Maintenance, Retired and Disposed, with full history.</p></div>
            <div class="card" data-reveal><div class="ico">🏢</div><h3>Vendor Management</h3><p>Keep supplier and service provider contacts, agreements and past service records in one place.</p></div>
            <div class="card" data-reveal><div class="ico">✅</div><h3>Maintenance Checklists</h3><p>Technicians complete a checklist before closing a job, so no step is skipped. Add before and after photos.</p></div>
            <div class="card" data-reveal><div class="ico">⏳</div><h3>SLA & Priority</h3><p>Critical, High, Medium and Low priorities with target resolution times and live breach tracking.</p></div>
            <div class="card" data-reveal><div class="ico">💰</div><h3>Budget Planning</h3><p>Set a monthly maintenance budget and see spending, remaining amount and asset-wise expenses.</p></div>
            <div class="card" data-reveal><div class="ico">⏱️</div><h3>Downtime Tracking</h3><p>Know how long each asset was unavailable, planned vs unplanned, and which ones fail again and again.</p></div>
            <div class="card" data-reveal><div class="ico">📉</div><h3>Depreciation & Replacement</h3><p>See the current book value of every asset and get a replacement suggestion before repair cost gets too high.</p></div>
            <div class="card" data-reveal><div class="ico">🧠</div><h3>Smart Insights</h3><p>The dashboard warns you about repeated repairs, upcoming services and rising costs, using your own data.</p></div>
            <div class="card" data-reveal><div class="ico">👷</div><h3>Technician Portal</h3><p>Technicians log in, see only their tickets, update status, add notes and cost from any device.</p></div>
        </div>
    </div>
</section>

<!-- ================= HOW IT WORKS ================= -->
<section class="block" id="how">
    <div class="wrap">
        <div class="head" data-reveal>
            <span class="eyebrow">How it works</span>
            <h2>From a broken AC to a fixed one in four steps</h2>
            <p>A simple flow that your whole team can follow from day one.</p>
        </div>

        <div class="steps">
            <div class="step" data-reveal><div class="num">1</div><h3>Add & label assets</h3><p>Add an asset and print its QR code. Stick it on the device.</p></div>
            <div class="step" data-reveal><div class="num">2</div><h3>Scan & report</h3><p>Anyone scans the QR and submits the issue in seconds.</p></div>
            <div class="step" data-reveal><div class="num">3</div><h3>Assign & fix</h3><p>Admin assigns a technician who follows the checklist and updates the ticket.</p></div>
            <div class="step" data-reveal><div class="num">4</div><h3>Track & improve</h3><p>History, cost, downtime and insights update automatically.</p></div>
        </div>
    </div>
</section>

<!-- ================= ROLES ================= -->
<section class="block alt" id="roles">
    <div class="wrap">
        <div class="head" data-reveal>
            <span class="eyebrow">Who uses it</span>
            <h2>Built for everyone in the workflow</h2>
            <p>Each person sees only what they need.</p>
        </div>

        <div class="roles">
            <div class="role" data-reveal>
                <span class="badge">Admin</span>
                <h3>Full control</h3>
                <ul>
                    <li>Dashboard with live insights</li>
                    <li>Assets, vendors and technicians</li>
                    <li>Maintenance schedule and budget</li>
                    <li>Warranty, downtime and depreciation</li>
                </ul>
            </div>
            <div class="role" data-reveal>
                <span class="badge">Technician</span>
                <h3>Focused workspace</h3>
                <ul>
                    <li>Sees only assigned tickets</li>
                    <li>Checklist, notes and cost entry</li>
                    <li>Before and after photo upload</li>
                    <li>Works from phone or laptop</li>
                </ul>
            </div>
            <div class="role" data-reveal>
                <span class="badge">Anyone (no login)</span>
                <h3>Report in seconds</h3>
                <ul>
                    <li>Scan the asset QR code</li>
                    <li>Describe the problem</li>
                    <li>Attach a photo</li>
                    <li>Get a ticket number instantly</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta">
    <div class="wrap">
        <div class="cta-box" data-reveal>
            <h2>Ready to take control of your assets?</h2>
            <p>Sign in and see your whole inventory, tickets and maintenance in one place.</p>
            @auth
                <a href="{{ route('dashboard') }}" class="btn">Open Dashboard →</a>
            @else
                <a href="{{ route('login') }}" class="btn">Login Now →</a>
                <div class="cta-links">Technician? <a href="{{ route('login', ['as' => 'technician']) }}">Login here</a></div>
            @endauth
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="wrap">
        <div class="brand" style="font-size:18px"><span class="logo" style="font-size:14px">⚡</span> AssetCare</div>
        <div class="links">
            <a href="#features">Features</a>
            <a href="#how">How it works</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
        <div>© {{ date('Y') }} AssetCare. All rights reserved.</div>
    </div>
</footer>

<script>
(function () {
    var root = document.documentElement;
    var themeBtn = document.getElementById('themeBtn');

    function paint() { themeBtn.textContent = root.getAttribute('data-theme') === 'dark' ? '☀️' : '🌙'; }
    themeBtn.addEventListener('click', function () {
        var dark = root.getAttribute('data-theme') === 'dark';
        if (dark) { root.removeAttribute('data-theme'); } else { root.setAttribute('data-theme', 'dark'); }
        try { localStorage.setItem('theme', dark ? 'light' : 'dark'); } catch (e) {}
        paint();
    });
    paint();

    // Mobile menu
    var links = document.getElementById('navLinks');
    document.getElementById('menuBtn').addEventListener('click', function () { links.classList.toggle('open'); });
    links.addEventListener('click', function (e) { if (e.target.tagName === 'A') { links.classList.remove('open'); } });

    // Scroll reveal
    var items = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el, i) { el.style.transitionDelay = (i % 3) * 80 + 'ms'; io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('show'); });
    }
})();
</script>
</body>
</html>