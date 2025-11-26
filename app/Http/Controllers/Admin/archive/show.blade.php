@extends('layouts.app')

@section('title', 'Archive Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-1 d-flex align-items-center">
                <i class="fas fa-archive me-2"></i>
                Archive Details
            </h2>
            <p class="text-muted mb-0">
                Detailed information about archived user.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.archive.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Archives
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <strong>User Information</strong>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Original ID:</strong> #{{ $archivedUser->original_user_id }}</p>
                            <p><strong>Name:</strong> {{ $archivedUser->user_data['name'] ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $archivedUser->user_data['email'] ?? 'N/A' }}</p>
                            <p><strong>Phone:</strong> {{ $archivedUser->user_data['phone'] ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>User Type:</strong> 
                                <span class="badge bg-{{ $archivedUser->user_type == 'passenger' ? 'info' : ($archivedUser->user_type == 'driver' ? 'success' : 'dark') }}">
                                    {{ ucfirst($archivedUser->user_type) }}
                                </span>
                            </p>
                            <p><strong>Archived By:</strong> Admin #{{ $archivedUser->archived_by }}</p>
                            <p><strong>Archived At:</strong> {{ $archivedUser->archived_at->format('M d, Y h:i A') }}</p>
                            <p><strong>Reason:</strong> {{ $archivedUser->reason ?? 'No reason provided' }}</p>
                        </div>
                    </div>

                    @if($archivedUser->user_type == 'driver')
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Driver Information</h6>
                            <p><strong>Vehicle Type:</strong> {{ $archivedUser->user_data['vehicle_type'] ?? 'N/A' }}</p>
                            <p><strong>Plate Number:</strong> {{ $archivedUser->user_data['plate_number'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <strong>Actions</strong>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <form action="{{ route('admin.archive.restore', $archivedUser->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2" 
                                    onclick="return confirm('Restore this user?')">
                                <i class="fas fa-undo me-1"></i> Restore User
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger w-100" 
                                data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-1"></i> Permanent Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Permanent Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone!</p>
                <p>Are you sure you want to permanently delete <strong>{{ $archivedUser->user_data['name'] ?? 'this user' }}</strong> from archive?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.archive.permanent-delete', $archivedUser->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Permanently Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection