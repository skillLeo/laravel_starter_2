@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Welcome Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Welcome, {{ auth()->user()->name }} 👋</h4>
        <span class="badge bg-dark fs-6">{{ auth()->user()->getRoleNames()->first() ?? 'No Role' }}</span>
    </div>

    {{-- Stats Cards — only show to users who have relevant permissions --}}
    <div class="row g-3 mb-4">

        @can('manage users')
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Users</h6>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
                <div class="card-footer">
                    <a href="{{ route('users.index') }}" class="text-white text-decoration-none small">
                        View all users →
                    </a>
                </div>
            </div>
        </div>
        @endcan

        @can('manage roles')
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Roles</h6>
                        <h2 class="mb-0">{{ $totalRoles }}</h2>
                    </div>
                    <i class="bi bi-shield-lock fs-1 opacity-50"></i>
                </div>
                <div class="card-footer">
                    <a href="{{ route('roles.index') }}" class="text-white text-decoration-none small">
                        Manage roles →
                    </a>
                </div>
            </div>
        </div>
        @endcan

        @can('manage permissions')
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Permissions</h6>
                        <h2 class="mb-0">{{ $totalPermissions }}</h2>
                    </div>
                    <i class="bi bi-key fs-1 opacity-50"></i>
                </div>
                <div class="card-footer">
                    <a href="{{ route('permissions.index') }}" class="text-white text-decoration-none small">
                        View permissions →
                    </a>
                </div>
            </div>
        </div>
        @endcan

    </div>

    {{-- Quick Action Cards --}}
    <div class="row g-3 mb-4">

        @can('manage users')
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-people me-1"></i> User Management
                </div>
                <div class="card-body">
                    <p class="text-muted small">View all users, assign or change their roles.</p>
                    <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-right-circle me-1"></i> Go to Users
                    </a>
                </div>
            </div>
        </div>
        @endcan

        @can('manage roles')
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-shield-lock me-1"></i> Role & Permission Management
                </div>
                <div class="card-body">
                    <p class="text-muted small">Create roles, assign permissions to each role.</p>
                    <a href="{{ route('roles.index') }}" class="btn btn-success btn-sm me-2">
                        <i class="bi bi-arrow-right-circle me-1"></i> Go to Roles
                    </a>
                    <a href="{{ route('roles.create') }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> New Role
                    </a>
                </div>
            </div>
        </div>
        @endcan

    </div>

    {{-- Recent Users Table — only for users who can manage users --}}
    @can('manage users')
    <div class="card">
        <div class="card-header bg-white fw-bold d-flex justify-content-between">
            <span><i class="bi bi-clock-history me-1"></i> Recent Users</span>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->getRoleNames()->count())
                                <span class="badge bg-dark">{{ $user->getRoleNames()->first() }}</span>
                            @else
                                <span class="badge bg-secondary">No Role</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endcan

    {{-- Regular user sees only a simple welcome card --}}
    @cannot('manage users')
    @cannot('manage roles')
    @cannot('manage permissions')
    <div class="card">
        <div class="card-header">Your Account</div>
        <div class="card-body">
            <p>You are logged in as <strong>{{ auth()->user()->name }}</strong>.</p>
            <p class="mb-1"><strong>Your permissions:</strong></p>
            @forelse(auth()->user()->getAllPermissions() as $perm)
                <span class="badge bg-secondary me-1">{{ $perm->name }}</span>
            @empty
                <span class="text-muted">No permissions assigned.</span>
            @endforelse
        </div>
    </div>
    @endcannot
    @endcannot
    @endcannot

</div>
@endsection