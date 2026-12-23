@extends('layouts.auth')
@section('title', 'Login')

@section('content')
@php $isTech = request('as') === 'technician'; @endphp

<a href="{{ route('landing') }}" class="back-home">← Back to Home</a>
<h2>Welcome back</h2>
<p class="subtitle" id="roleHint">{{ $isTech ? 'Sign in as Technician' : 'Sign in as Admin' }}</p>

<div class="role-switch" id="roleSwitch">
    <button type="button" data-role="admin" class="{{ $isTech ? '' : 'active' }}">Admin</button>
    <button type="button" data-role="technician" class="{{ $isTech ? 'active' : '' }}">Technician</button>
</div>

@if (session('status'))
    <div class="ok-msg">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="error-msg">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="hidden" name="login_as" id="loginAs" value="{{ $isTech ? 'technician' : 'admin' }}">

    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required autofocus autocomplete="username">
    </div>

    <div class="form-group">
        <label for="pw">Password</label>
        <div class="pw-wrap">
            <input type="password" id="pw" name="password" placeholder="Enter your password" required autocomplete="current-password">
            <button type="button" class="pw-toggle" data-target="pw">Show</button>
        </div>
    </div>

    <div class="forgot-row">
        <a href="{{ route('password.request') }}" id="forgotLink" class="link" @if ($isTech) hidden @endif>Forgot password?</a>
        <span id="techHint" class="hint" @if (! $isTech) hidden @endif>Forgot your password? Ask your admin to reset it.</span>
    </div>

    <button type="submit" class="btn-login">Sign In</button>
</form>
@endsection

@push('scripts')
<script>
(function(){
    var buttons=document.querySelectorAll('#roleSwitch button');
    var loginAs=document.getElementById('loginAs');
    var hint=document.getElementById('roleHint');
    var forgot=document.getElementById('forgotLink');
    var techHint=document.getElementById('techHint');

    buttons.forEach(function(btn){
        btn.addEventListener('click',function(){
            buttons.forEach(function(b){b.classList.remove('active');});
            btn.classList.add('active');
            var role=btn.dataset.role;
            loginAs.value=role;
            hint.textContent=role==='technician'?'Sign in as Technician':'Sign in as Admin';
            forgot.hidden=role==='technician';
            techHint.hidden=role!=='technician';
        });
    });
})();
</script>
@endpush