@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-gear"></i> Assign Roles: <strong>{{ $user->name }}</strong></span>
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">

                    {{-- User Info --}}
                    <div class="mb-3 p-3 bg-light rounded">
                        <p class="mb-1"><i class="bi bi-person me-1"></i> <strong>{{ $user->name }}</strong></p>
                        <p class="mb-1"><i class="bi bi-envelope me-1"></i> {{ $user->email }}</p>
                        <p class="mb-0"><i class="bi bi-shield me-1"></i>
                            Current Roles:
                            @forelse($user->roles as $r)
                                <span class="badge bg-dark">{{ $r->name }}</span>
                            @empty
                                <span class="text-muted">None</span>
                            @endforelse
                        </p>
                    </div>

                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold">Assign Roles</label>
                            <div class="border rounded p-3">
                                @forelse($roles as $role)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="roles[]"
                                        value="{{ $role->name }}"
                                        id="role_{{ $role->id }}"
                                        {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                    <label class="form-check-label d-flex align-items-center gap-2" for="role_{{ $role->id }}">
                                        <span class="badge bg-dark">{{ $role->name }}</span>
                                        <small class="text-muted">
                                            ({{ $role->permissions->pluck('name')->join(', ') ?: 'no permissions' }})
                                        </small>
                                    </label>
                                </div>
                                @empty
                                    <p class="text-muted mb-0">No roles available.</p>
                                @endforelse
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-save"></i> Update Roles
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection