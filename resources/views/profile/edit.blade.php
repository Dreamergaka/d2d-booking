{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <strong>Edit Profile</strong>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', auth()->user()->name ?? '') }}"
                            class="form-control"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone', auth()->user()->phone ?? '') }}"
                            class="form-control"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
