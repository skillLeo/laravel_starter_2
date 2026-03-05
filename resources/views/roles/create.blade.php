@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shield-plus"></i> Create New Role</span>
                    <a href="{{ route('roles.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Role Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="e.g. editor, manager">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Assign Permissions</label>
                            <div class="border rounded p-3">
                                {{-- Select All --}}
                                <div class="form-check mb-2 border-bottom pb-2">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label fw-bold text-primary" for="selectAll">
                                        Select All
                                    </label>
                                </div>
                                <div class="row">
                                    @foreach($permissions as $perm)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input perm-check" type="checkbox"
                                                name="permissions[]"
                                                value="{{ $perm->name }}"
                                                id="perm_{{ $perm->id }}"
                                                {{ in_array($perm->name, old('permissions', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $perm->id }}">
                                                {{ $perm->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save"></i> Create Role
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('selectAll').addEventListener('change', function () {
        document.querySelectorAll('.perm-check').forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection