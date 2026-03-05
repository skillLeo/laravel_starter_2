@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-pencil-square"></i> Edit Role: <strong>{{ $role->name }}</strong></span>
                    <a href="{{ route('roles.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.update', $role) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold">Permissions</label>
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
                                                {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $perm->id }}">
                                                {{ $perm->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-save"></i> Update Role
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const checks = document.querySelectorAll('.perm-check');
    const selectAll = document.getElementById('selectAll');
    selectAll.checked = [...checks].every(c => c.checked);
    selectAll.addEventListener('change', function () {
        checks.forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection