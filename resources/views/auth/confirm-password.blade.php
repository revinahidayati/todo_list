@extends('layouts.guest')

@section('title', 'Confirm Password')
@section('subtitle', 'Please confirm your password before continuing')

@section('content')
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-accent mb-3">Confirm Password</button>
    </form>
@endsection
