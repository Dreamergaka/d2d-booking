@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-container">

    {{-- Logo sa labas ng box, nasa taas pa rin --}}
    <div class="text-center mb-3">
        <img src="{{ asset('images/logo.png') }}" alt="RIDOVA Logo"
             class="navbar-logo"
             style="height:220px;">
    </div>

    <div class="card auth-card">
        <div class="card-header text-center">
            <h5 class="mb-0">
                <i class="fas fa-sign-in-alt"></i> Login
            </h5>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Login failed.</strong> Please check your credentials.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>

                <div class="text-center">
                    <p>Don't have an account?
                        <a href="{{ route('register') }}" class="auth-link">Register here</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
