@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-key"></i> Permissions</h4>
        @can('manage permissions')
        <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> New Permission
        </a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Permission Name</th>
                        <th>Used In Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $perm)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-secondary fs-6">{{ $perm->name }}</span></td>
                        <td>
                            @forelse($perm->roles as $role)
                                <span class="badge bg-dark">{{ $role->name }}</span>
                            @empty
                                <span class="text-muted small">Not assigned</span>
                            @endforelse
                        </td>
                        <td>
                            @can('manage permissions')
                            <form action="{{ route('permissions.destroy', $perm) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete permission: {{ $perm->name }}?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No permissions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection