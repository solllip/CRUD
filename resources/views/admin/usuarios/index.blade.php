@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column gap-6">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div>
                <h1 class="text-gray-900 fw-bold fs-3 mb-1">Usuarios</h1>
                <div class="text-muted fw-semibold fs-7">Administra los accesos al panel de Invest</div>
            </div>

            <a href="{{ route('usuarios.create') }}" class="btn btn-invest">
                <i class="ki-outline ki-plus fs-2"></i>
                Nuevo usuario
            </a>
        </div>

        <div class="card card-flush">
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-user-search class="form-control form-control-solid w-250px ps-12"
                            placeholder="Buscar usuario">
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5" data-users-table>
                        <thead>
                            <tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase gs-0">
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Google</th>
                                <th>Creado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600">
                            @forelse ($usuarios as $usuario)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-circle symbol-45px me-5">
                                                @if ($usuario->google_avatar_url)
                                                    <img src="{{ $usuario->google_avatar_url }}" alt="{{ $usuario->name }}"
                                                        style="object-fit: cover;">
                                                @else
                                                    <div class="symbol-label bg-light-primary text-primary fw-bold">
                                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($usuario->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                                    class="text-gray-900 text-hover-primary fw-bold">{{ $usuario->name }}</a>
                                                @if ($usuario->is(auth()->user()))
                                                    <div class="badge badge-light-info mt-1">Tu usuario</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        @if ($usuario->google_id)
                                            <span class="badge badge-light-success">Vinculado</span>
                                        @else
                                            <span class="badge badge-light">Sin vincular</span>
                                        @endif
                                    </td>
                                    <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('usuarios.edit', $usuario) }}"
                                            class="btn btn-icon btn-light btn-active-light-primary btn-sm me-1">
                                            <i class="ki-outline ki-pencil fs-2"></i>
                                        </a>

                                        @if (! $usuario->is(auth()->user()))
                                            <button type="button" class="btn btn-icon btn-light btn-active-light-danger btn-sm"
                                                onclick="openDeleteModal({{ $usuario->id }}, @js($usuario->name))">
                                                <i class="ki-outline ki-trash fs-2"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-10 text-muted">Sin usuarios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-6">{{ $usuarios->links() }}</div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="modalDeleteUser">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="deleteUserForm">
                    @csrf
                    @method('DELETE')

                    <div class="modal-header">
                        <h3 class="modal-title">Eliminar usuario</h3>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2"
                            data-bs-dismiss="modal" aria-label="Cerrar">
                            <i class="ki-outline ki-cross fs-1"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <p id="deleteUserText" class="mb-0">¿Estás seguro de eliminar este usuario?</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-danger">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.querySelector('[data-users-table]');
            const search = document.querySelector('[data-user-search]');

            if (!table || !search) return;

            search.addEventListener('input', function () {
                const needle = search.value.toLowerCase();

                table.querySelectorAll('tbody tr').forEach(function (row) {
                    row.style.display = row.textContent.toLowerCase().includes(needle) ? '' : 'none';
                });
            });
        });
    </script>
@endpush
