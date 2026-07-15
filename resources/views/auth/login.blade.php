@extends('layouts.app')

@section('content')

<h2>Welcome back</h2>
<p class="subtitle">Sign in to your AfyaConnect account.</p>

{{-- Session status (e.g. password reset link sent) --}}
@if (session('status'))
    <div style="background:#f0faf5;border:1px solid #c6e8d5;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px;">
        {{ session('status') }}
    </div>
@endif

{{-- Login field error (user not found or rate-limited) --}}
@error('login')
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px;">
        {{ $message }}
    </div>
@enderror

<form method="POST" action="{{ route('login') }}">
    @csrf

    {{-- Email or Phone --}}
    <div class="form-group">
        <label for="login">Email or phone number</label>
        <input
            type="text"
            id="login"
            name="login"
            placeholder="name@email.com or +255700000000"
            value="{{ old('login') }}"
            autofocus
            autocomplete="username"
            class="{{ $errors->has('login') ? 'is-invalid' : '' }}"
        >
    </div>

    {{-- Password --}}
    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
        >
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @enderror
    </div>

    {{-- Remember me + Forgot password --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:14px;color:#555;cursor:pointer;font-weight:400;">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                style="width:15px;height:15px;accent-color:#18a258;">
            Remember me
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
               style="color:#18a258;font-size:14px;font-weight:500;text-decoration:none;">
                Forgot password?
            </a>
        @endif
    </div>

    <button type="submit" class="btn-primary">Sign in</button>

</form>

<p class="bottom-link">
    New here? <a href="{{ route('register') }}">Create an account</a>
</p>

@endsection
