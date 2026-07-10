@extends('layouts.guest')

@section('title', 'Forgot Password')
@section('subtitle', 'Enter your email to reset your password')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" style="border-radius:10px;font-size:0.9rem;">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-accent mb-3">Send Reset Link</button>
        <div class="text-center">
            <a href="{{ route('login') }}" style="color:var(--accent);text-decoration:none;font-weight:600;">
                <i class="bi bi-arrow-left"></i> Back to login
            </a>
        </div>
    </form>
@endsection
