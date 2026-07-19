@extends('admin.layout')

@section('title', 'Admin login')

@section('content')
<div class="auth">
    <div class="auth-card">
        <p class="brand" style="color: var(--brand); margin-bottom: .35rem;">{{ config('app.name') }}</p>
        <h1 style="font-size: 1.4rem; margin-bottom: .25rem;">Admin console</h1>
        <p class="muted" style="margin-top: 0;">Session login for operators with admin roles.</p>

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', 'test@example.com') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" value="password" required>

            <label style="display:flex; gap:.4rem; align-items:center; margin-top: .9rem;">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <div style="margin-top: 1.1rem;">
                <button class="btn" type="submit">Sign in</button>
            </div>
        </form>
    </div>
</div>
@endsection
