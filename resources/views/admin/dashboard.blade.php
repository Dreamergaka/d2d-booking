@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
{{-- PAGE HEADER --}}
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-1 d-flex align-items-center">
            <i class="fa-solid fa-gauge me-2"></i>
            Admin Dashboard
        </h2>
        <p class="text-muted mb-0">
            Manage all users (passengers, drivers, admins) from one place.
        </p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        {{-- ARCHIVE BUTTON --}}
        <a href="{{ route('admin.archive.index') }}" class="btn btn-info me-2">
            <i class="fas fa-archive me-1"></i> View Archives
        </a>
        <span class="badge bg-dark">
            <i class="fas fa-shield-alt me-1"></i>
            Admin: {{ Auth::user()->name }}
        </span>
    </div>
</div>

{{-- TOP SUMMARY CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted text-uppercase small mb-1">Passengers</div>
                    <div class="h4 mb-0">{{ $passengers->count() }}</div>
                    <small class="text-muted">Total registered passengers</small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-user-friends text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    @php
        $onlineDrivers = $drivers->where('is_available', true)->count();
        $archivedCount = \App\Models\ArchivedUser::count();
    @endphp

    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted text-uppercase small mb-1">Drivers</div>
                    <div class="h4 mb-0">{{ $drivers->count() }}</div>
                    <small class="text-muted">
                        @if($onlineDrivers > 0)
                            {{ $onlineDrivers }} currently available
                        @else
                            No drivers marked as available
                        @endif
                    </small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-car-side text-success fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted text-uppercase small mb-1">Admins</div>
                    <div class="h4 mb-0">{{ $admins->count() }}</div>
                    <small class="text-muted">Users with admin privileges</small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-user-shield text-danger fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ARCHIVE CARD --}}
    <div class="col-md-3">
        <a href="{{ route('admin.archive.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 bg-light">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted text-uppercase small mb-1">Archives</div>
                        <div class="h4 mb-0">{{ $archivedCount }}</div>
                        <small class="text-muted">Archived users</small>
                    </div>
                    <div class="rounded-circle bg-white p-3">
                        <i class="fas fa-archive text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- BULK ACTIONS --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Select users and use archive for safe deletion
                    </small>
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="archiveSelected()">
                            <i class="fas fa-archive me-1"></i> Archive Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PASSENGERS TABLE --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-user-friends me-1 text-primary"></i> Passengers</strong>
            <span class="badge bg-primary ms-2">{{ $passengers->count() }}</span>
        </div>
        <small class="text-muted d-none d-md-inline">List of all registered passengers</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox" id="selectAllPassengers" class="form-check-input">
                        </th>
                        <th style="width:70px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th style="width:120px;">Role</th>
                        <th style="width:140px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($passengers as $user)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input user-checkbox" value="{{ $user->id }}" data-user-type="passenger">
                            </td>
                            <td class="text-muted">#{{ $user->id }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td>
                                <span class="badge bg-info text-dark">Passenger</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-outline-warning"
                                       title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    {{-- ARCHIVE BUTTON INSTEAD OF DELETE --}}
                                    <form action="{{ route('admin.users.archive', $user) }}"
                                          method="POST"
                                          class="d-inline archive-form"
                                          onsubmit="return confirm('Archive this passenger? Data will be saved in archives.');">
                                        @csrf
                                        <input type="hidden" name="reason" value="Manual archive by admin">
                                        <button type="submit"
                                                class="btn btn-outline-danger"
                                                title="Archive">
                                            <i class="fa fa-archive"></i>
                                        </button>
                                    </form>
                                    {{-- KEEP OLD DELETE FOR COMPATIBILITY --}}
                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Permanently delete this passenger? This cannot be undone!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-outline-dark"
                                                title="Permanent Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No passengers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DRIVERS TABLE --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-car-side me-1 text-success"></i> Drivers</strong>
            <span class="badge bg-success ms-2">{{ $drivers->count() }}</span>
        </div>
        <small class="text-muted d-none d-md-inline">Manage driver accounts and vehicles</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox" id="selectAllDrivers" class="form-check-input">
                        </th>
                        <th style="width:70px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Plate #</th>
                        <th style="width:120px;">Role</th>
                        <th style="width:140px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($drivers as $user)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input user-checkbox" value="{{ $user->id }}" data-user-type="driver">
                            </td>
                            <td class="text-muted">#{{ $user->id }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td>{{ $user->vehicle_type ?? '—' }}</td>
                            <td>{{ $user->plate_number ?? '—' }}</td>
                            <td>
                                <span class="badge bg-success">Driver</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-outline-warning"
                                       title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    {{-- ARCHIVE BUTTON INSTEAD OF DELETE --}}
                                    <form action="{{ route('admin.users.archive', $user) }}"
                                          method="POST"
                                          class="d-inline archive-form"
                                          onsubmit="return confirm('Archive this driver? Data will be saved in archives.');">
                                        @csrf
                                        <input type="hidden" name="reason" value="Manual archive by admin">
                                        <button type="submit"
                                                class="btn btn-outline-danger"
                                                title="Archive">
                                            <i class="fa fa-archive"></i>
                                        </button>
                                    </form>
                                    {{-- KEEP OLD DELETE FOR COMPATIBILITY --}}
                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Permanently delete this driver? This cannot be undone!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-outline-dark"
                                                title="Permanent Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No drivers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ADMINS TABLE --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-user-shield me-1 text-danger"></i> Admins</strong>
            <span class="badge bg-danger ms-2">{{ $admins->count() }}</span>
        </div>
        <small class="text-muted d-none d-md-inline">Accounts with full access</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th style="width:120px;">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $user)
                        <tr>
                            <td class="text-muted">#{{ $user->id }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td>
                                <span class="badge bg-dark">Admin</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No admins found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- BULK ARCHIVE FORM --}}
<form id="bulkArchiveForm" action="{{ route('admin.users.bulk-archive') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="ids" id="bulkArchiveIds">
    <input type="hidden" name="reason" id="bulkArchiveReason" value="Bulk archive operation">
</form>
@endsection

@push('scripts')
<script>
// Select all checkboxes
document.getElementById('selectAllPassengers')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('#passengersTable .user-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

document.getElementById('selectAllDrivers')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('#driversTable .user-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

// Bulk archive function
function archiveSelected() {
    const selectedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
    const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        alert('Please select at least one user to archive.');
        return;
    }
    
    const reason = prompt('Enter reason for archiving these users:', 'Bulk archive operation');
    if (reason === null) return; // User cancelled
    
    if (confirm(`Archive ${selectedIds.length} selected users? Data will be saved in archives.`)) {
        document.getElementById('bulkArchiveIds').value = selectedIds.join(',');
        document.getElementById('bulkArchiveReason').value = reason;
        document.getElementById('bulkArchiveForm').submit();
    }
}

// Archive with reason for individual forms
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.archive-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const userName = this.closest('tr').querySelector('.fw-semibold').textContent;
            const userType = this.closest('tr').querySelector('.badge').textContent.toLowerCase();
            
            const reason = prompt(`Enter reason for archiving ${userType} "${userName}":`, 'Manual archive by admin');
            if (reason !== null) {
                this.querySelector('input[name="reason"]').value = reason;
                this.submit();
            }
        });
    });
});
</script>
@endpush