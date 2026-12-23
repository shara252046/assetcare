@extends('layouts.auth')
@section('title', 'Reset password')

@section('content')
<a href="{{ route('login') }}" class="back-home">← Back to Login</a>
<h2>Choose a new password</h2>
<p class="subtitle">Use at least 8 characters with letters and numbers.</p>

@if ($errors->any())
    <div class="error-msg">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required readonly autocomplete="username">
    </div>

    <div class="form-group">
        <label for="pw1">New Password</label>
        <div class="pw-wrap">
            <input type="password" id="pw1" name="password" required minlength="8" autofocus autocomplete="new-password">
            <button type="button" class="pw-toggle" data-target="pw1">Show</button>
        </div>
        <div class="hint-text">Minimum 8 characters, with letters and numbers.</div>
    </div>

    <div class="form-group">
        <label for="pw2">Confirm New Password</label>
        <div class="pw-wrap">
            <input type="password" id="pw2" name="password_confirmation" required minlength="8" autocomplete="new-password">
            <button type="button" class="pw-toggle" data-target="pw2">Show</button>
        </div>
    </div>

    <button type="submit" class="btn-login">Reset password</button>
</form>
@endsection