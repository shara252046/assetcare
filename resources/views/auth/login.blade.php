<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AssetCare – Login</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background-color: #f8fafc; height: 100vh; display: flex; justify-content: center; align-items: center; }
    .login-container { display: flex; width: 900px; max-width: 95%; height: 550px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
    
    /* Left Banner */
    .login-banner { flex: 1; background: linear-gradient(135deg, #1e3a8a, #2563eb, #3b82f6); color: #fff; padding: 40px; display: flex; flex-direction: column; justify-content: center; position: relative; overflow: hidden; }
    .login-banner h1 { font-size: 36px; margin-bottom: 15px; position: relative; z-index: 1; }
    .login-banner p { font-size: 16px; line-height: 1.6; opacity: 0.9; position: relative; z-index: 1; }
    
    /* Form Box */
    .login-form-box { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
    .login-form-box h2 { color: #1e293b; font-size: 24px; margin-bottom: 8px; }
    .login-form-box p.subtitle { color: #64748b; font-size: 14px; margin-bottom: 22px; }

    /* Role Switch Buttons */
    .role-switch { display: flex; gap: 6px; padding: 5px; margin-bottom: 24px; background: #f1f5f9; border-radius: 12px; }
    .role-switch button { flex: 1; border: none; background: transparent; padding: 10px 12px; border-radius: 9px; font-family: inherit; font-size: 14px; font-weight: 600; color: #64748b; cursor: pointer; transition: all 0.2s; }
    .role-switch button.active { background: #2563eb; color: #fff; box-shadow: 0 4px 10px rgba(37,99,235,0.3); }

    /* Inputs */
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; color: #475569; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
    .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 15px; background: #f8fafc; transition: all 0.3s; }
    .form-group input:focus { outline: none; border-color: #2563eb; background: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
    
    .btn-login { width: 100%; padding: 14px; background: #2563eb; color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
    .btn-login:hover { background: #1d4ed8; }
    .error-msg { background: #fef2f2; color: #dc2626; padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; text-align: center; border: 1px solid #fecaca; }
.back-home { display: inline-block; margin-bottom: 18px; font-size: 14px; color: #64748b; text-decoration: none; font-weight: 500; }
.back-home:hover { color: #2563eb; }
    @media (max-width: 768px) { .login-banner { display: none; } .login-container { height: auto; } .login-form-box { padding: 30px; } }
</style>
</head>
<body>

<div class="login-container">
    <div class="login-banner">
        <h1>AssetCare</h1>
        <p>Smart Asset & Maintenance Tracker with Predictive Reminders. Manage your assets, tickets, and maintenance all in one place.</p>
    </div>

    <div class="login-form-box">
        <a href="{{ route('landing') }}" class="back-home">← Back to Home</a>
        <h2>Welcome Back</h2>
        <p class="subtitle" id="roleHint">Please sign in to your account</p>

        <!-- Role Switch Buttons -->
        <div class="role-switch" id="roleSwitch">
            <button type="button" data-role="admin" class="{{ request('as') === 'technician' ? '' : 'active' }}">Admin</button>
            <button type="button" data-role="technician" class="{{ request('as') === 'technician' ? 'active' : '' }}">Technician</button>
        </div>

        @if ($errors->any())
            <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" id="loginForm" action="{{ route('login') }}">
            @csrf
            <!-- Hidden field for login_as -->
            <input type="hidden" name="login_as" id="loginAs" value="{{ request('as') === 'technician' ? 'technician' : 'admin' }}">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>
    </div>
</div>

<script>
    const roleSwitch = document.getElementById('roleSwitch');
    const loginAs = document.getElementById('loginAs');
    const roleHint = document.getElementById('roleHint');

    if (roleSwitch) {
        const buttons = roleSwitch.querySelectorAll('button');
        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                buttons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const role = this.getAttribute('data-role');
                loginAs.value = role;
                roleHint.textContent = role === 'technician' ? 'Sign in as Technician' : 'Sign in as Admin';
            });
        });
    }
</script>
</body>
</html>