@extends('layouts.guest')

@section('title', 'Login')
@section('subtitle', 'Welcome back! Sign in to continue')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember" style="font-size:0.9rem;color:var(--text-secondary);">Remember me</label>
        </div>
        <button type="submit" class="btn btn-accent mb-3">Sign In</button>
        <div class="text-center" style="font-size:0.9rem;">
            <a href="{{ route('password.request') }}" style="color:var(--text-secondary);text-decoration:none;">Forgot password?</a>
            <span style="color:var(--border-color);margin:0 0.5rem;">|</span>
            <a href="{{ route('register') }}" style="color:var(--accent);text-decoration:none;font-weight:600;">Create account</a>
        </div>
    </form>
@endsection
