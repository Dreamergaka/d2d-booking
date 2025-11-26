@extends('layouts.app')

@section('title', 'Archive Management')

@section('content')
<div class="container-fluid">
    {{-- PAGE HEADER --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-1 d-flex align-items-center">
                <i class="fas fa-archive me-2"></i>
                Archive Management
            </h2>
            <p class="text-muted mb-0">
                Manage archived users and restore if needed.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-1">Total Archived</div>
                    <div class="h3 mb-0">{{ $archivedUsers->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-1">Passengers</div>
                    <div class="h3 mb-0 text-info">{{ $archivedUsers->where('user_type', 'passenger')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-1">Drivers</div>
                    <div class="h3 mb-0 text-success">{{ $archivedUsers->where('user_type', 'driver')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-1">Admins</div>
                    <div class="h3 mb-0 text-danger">{{ $archivedUsers->where('user_type', 'admin')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ARCHIVED USERS TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong><i class="fas fa-history me-1"></i> Archived Users</strong>
                <span class="badge bg-secondary ms-2">{{ $archivedUsers->total() }}</span>
            </div>
            <small class="text-muted">Data is kept for 30 days before automatic permanent deletion</small>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Original ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Archived By</th>
                            <th>Archived At</th>
                            <th>Reason</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($archivedUsers as $archived)
                            <tr>
                                <td class="text-muted">#{{ $archived->original_user_id }}</td>
                                <td class="fw-semibold">{{ $archived->user_name }}</td>
                                <td>{{ $archived->user_email }}</td>
                                <td>
                                    @if($archived->user_type == 'passenger')
                                        <span class="badge bg-info">Passenger</span>
                                    @elseif($archived->user_type == 'driver')
                                        <span class="badge bg-success">Driver</span>
                                    @else
                                        <span class="badge bg-dark">Admin</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">Admin #{{ $archived->archived_by }}</small>
                                </td>
                                <td>
                                    <small>{{ $archived->archived_at->format('M d, Y h:i A') }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $archived->reason ?? 'No reason provided' }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" 
                                                class="btn btn-outline-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#restoreModal{{ $archived->id }}"
                                                title="Restore">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $archived->id }}"
                                                title="Permanent Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    {{-- Restore Modal --}}
                                    <div class="modal fade" id="restoreModal{{ $archived->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Restore User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to restore <strong>{{ $archived->user_name }}</strong>?</p>
                                                    <p class="text-muted small">This will move the user back to active users.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="{{ route('admin.archive.restore', $archived->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success">Yes, Restore</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Delete Modal --}}
                                    <div class="modal fade" id="deleteModal{{ $archived->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-danger">Permanent Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="text-danger"><strong>Warning:</strong> This action cannot be undone!</p>
                                                    <p>Are you sure you want to permanently delete <strong>{{ $archived->user_name }}</strong> from archive?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="{{ route('admin.archive.permanent-delete', $archived->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Permanently Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-archive fa-2x mb-3 d-block"></i>
                                    No archived users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($archivedUsers->hasPages())
            <div class="card-footer">
                {{ $archivedUsers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection