@extends('layouts.app')

@section('title', 'Register')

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
                <i class="fas fa-user-plus"></i> Register
            </h5>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Full Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password"
                           class="form-control"
                           name="password_confirmation" required>
                </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input id="phone" type="text"
                           class="form-control @error('phone') is-invalid @enderror"
                           name="phone" value="{{ old('phone') }}">
                    @error('phone')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label for="role" class="form-label">Register As</label>
                    <select id="role"
                            class="form-select @error('role') is-invalid @enderror"
                            name="role" required>
                        <option value="">Select Role</option>
                        <option value="passenger" {{ old('role') === 'passenger' ? 'selected' : '' }}>Passenger</option>
                        <option value="driver" {{ old('role') === 'driver' ? 'selected' : '' }}>Driver</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-user-plus"></i> Register
                </button>

                <div class="text-center mt-3">
                    Already have an account?
                    <a href="{{ route('login') }}" class="auth-link">Login here</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
