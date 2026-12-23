@extends('layouts.auth')
@section('title', 'Forgot password')

@section('content')
<a href="{{ route('login') }}" class="back-home">← Back to Login</a>
<h2>Forgot your password?</h2>
<p class="subtitle">Enter your admin email address and we will help you choose a new password.</p>

@if (session('dev_link'))
    <div class="ok-msg">
        <b>Reset link is ready.</b><br>
        Local test mode is on, so no email is needed. Click the button to set a new password.
        <a href="{{ session('dev_link') }}" class="btn-login" style="display:block;text-align:center;text-decoration:none;margin-top:12px">Set new password →</a>
    </div>
@endif

@if (session('status'))
    <div class="ok-msg">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="error-msg">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="admin@gmail.com" value="{{ old('email') }}" required autofocus autocomplete="username">
    </div>

    <button type="submit" class="btn-login">Get reset link</button>
</form>

<p class="hint center-link">Technician? Ask your admin to reset your password from the Technicians page.</p>
@endsection