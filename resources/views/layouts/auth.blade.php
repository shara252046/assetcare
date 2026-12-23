<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AssetCare – @yield('title')</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',sans-serif}
body{background:#f1f5f9;min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px;background-image:radial-gradient(circle at 15% 20%,rgba(59,130,246,.10),transparent 30%),radial-gradient(circle at 85% 80%,rgba(139,92,246,.10),transparent 30%)}
.auth-card{display:flex;width:920px;max-width:100%;min-height:580px;background:#fff;border-radius:22px;box-shadow:0 20px 50px rgba(15,23,42,.12);overflow:hidden}

.auth-banner{flex:1;background:linear-gradient(135deg,#1e3a8a,#2563eb 55%,#7c3aed);color:#fff;padding:44px;display:flex;flex-direction:column;justify-content:center;position:relative;overflow:hidden}
.auth-banner::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.08);top:-100px;right:-90px}
.auth-banner>*{position:relative}
.brand{display:flex;align-items:center;gap:10px;font-size:26px;font-weight:700;margin-bottom:18px}
.brand span{background:rgba(255,255,255,.2);padding:6px 10px;border-radius:10px;font-size:20px}
.auth-banner p{font-size:15px;line-height:1.7;opacity:.92;margin-bottom:24px}
.auth-banner ul{list-style:none}
.auth-banner li{font-size:14px;padding:7px 0 7px 28px;position:relative;opacity:.95}
.auth-banner li::before{content:'✓';position:absolute;left:0;width:20px;height:20px;border-radius:50%;background:rgba(255,255,255,.2);font-size:11px;display:grid;place-items:center;top:9px}

.auth-box{flex:1;padding:46px;display:flex;flex-direction:column;justify-content:center}
.auth-box h2{color:#0f172a;font-size:24px;margin-bottom:6px}
.subtitle{color:#64748b;font-size:14px;margin-bottom:22px;line-height:1.6}
.back-home{display:inline-block;margin-bottom:16px;font-size:13px;color:#64748b;text-decoration:none;font-weight:500}
.back-home:hover{color:#2563eb}

.role-switch{display:flex;gap:6px;padding:5px;margin-bottom:22px;background:#f1f5f9;border-radius:12px}
.role-switch button{flex:1;border:none;background:transparent;padding:10px 12px;border-radius:9px;font-size:14px;font-weight:600;color:#64748b;cursor:pointer;transition:.2s}
.role-switch button.active{background:#2563eb;color:#fff;box-shadow:0 4px 10px rgba(37,99,235,.3)}

.form-group{margin-bottom:18px}
.form-group label{display:block;color:#475569;font-size:13px;font-weight:600;margin-bottom:7px}
.form-group input{width:100%;padding:12px 15px;border:1px solid #cbd5e1;border-radius:10px;font-size:15px;background:#f8fafc;color:#0f172a;transition:.25s}
.form-group input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.1)}
.form-group input[readonly]{background:#eef2f7;color:#64748b}
.pw-wrap{position:relative}
.pw-wrap input{padding-right:70px}
.pw-toggle{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;padding:6px 8px}
.hint-text{font-size:12px;color:#64748b;margin-top:6px}

.forgot-row{display:flex;justify-content:flex-end;margin:-6px 0 14px;min-height:20px}
.link{color:#2563eb;font-size:13px;font-weight:600;text-decoration:none}
.link:hover{text-decoration:underline}
.hint{font-size:12px;color:#64748b}

.btn-login{width:100%;padding:14px;background:linear-gradient(135deg,#2563eb,#4f46e5);color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:600;cursor:pointer;transition:.25s;margin-top:6px}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(37,99,235,.3)}
.error-msg{background:#fef2f2;color:#dc2626;padding:11px 14px;border-radius:10px;font-size:14px;margin-bottom:18px;border:1px solid #fecaca}
.ok-msg{background:#f0fdf4;color:#15803d;padding:11px 14px;border-radius:10px;font-size:14px;margin-bottom:18px;border:1px solid #bbf7d0;line-height:1.6}
.center-link{text-align:center;margin-top:18px}

@media(max-width:768px){
    .auth-banner{display:none}
    .auth-card{min-height:0}
    .auth-box{padding:30px 24px}
}
</style>
</head>
<body>
<div class="auth-card">
    <div class="auth-banner">
        <div class="brand"><span>⚡</span> AssetCare</div>
        <p>Smart asset and maintenance management. Track assets, tickets, vendors, budget and warranty in one place.</p>
        <ul>
            <li>QR based issue reporting</li>
            <li>Automatic maintenance tickets</li>
            <li>SLA, downtime and budget tracking</li>
        </ul>
    </div>

    <div class="auth-box">
        @yield('content')
    </div>
</div>

<script>
// Show / Hide password
document.querySelectorAll('.pw-toggle').forEach(function(btn){
    btn.addEventListener('click',function(){
        var input=document.getElementById(btn.dataset.target);
        var show=input.type==='password';
        input.type=show?'text':'password';
        btn.textContent=show?'Hide':'Show';
    });
});
</script>
@stack('scripts')
</body>
</html>