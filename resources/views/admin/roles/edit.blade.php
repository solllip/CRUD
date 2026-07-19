@extends('admin.layouts.app')

@section('content')
    @php($isBaseRole = in_array($role->name, ['administrador', 'visualizador'], true))

    <div class="d-flex flex-column gap-6">
        <div>
            <h1 class="text-gray-900 fw-bold fs-3 mb-1">Editar rol</h1>
            <div class="text-muted fw-semibold fs-7">{{ ucfirst($role->name) }}</div>
        </div>

        <div class="card card-flush">
            <div class="card-body">
                <form method="POST" action="{{ route('roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="required form-label">Nombre</label>
                        <input name="name" class="form-control form-control-solid @error('name') is-invalid @enderror"
                            value="{{ old('name', $role->name) }}" required @readonly($isBaseRole)>
                        @if ($isBaseRole)
                            <div class="form-text">Este rol base conserva su nombre y permisos definidos por el sistema.</div>
                        @endif
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <label class="form-label">Permisos</label>
                    <div class="row g-3">
                        @foreach ($permissions as $permission)
                            <div class="col-md-4">
                                <label class="form-check form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" @checked(in_array($permission->name, old('permissions', $rolePermissions), true)) @disabled($isBaseRole)>
                                    <span class="form-check-label">{{ $permission->name }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end gap-3 pt-8">
                        <a href="{{ route('usuarios.index', ['tab' => 'roles']) }}" class="btn btn-light">Cancelar</a>
                        <button class="btn btn-invest">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
