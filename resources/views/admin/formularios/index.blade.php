{{--
    Archivo: resources/views/admin/formularios/index.blade.php
    Tipo: Vista administrativa
    Proposito: Lista los envios recibidos desde formularios publicos.
    Variables principales: $submissions, $types, $type
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Formularios</h4>
            <form method="GET" class="d-flex gap-2">
                <select name="type" class="form-select">
                    <option value="">Todos</option>
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-light-primary">Filtrar</button>
            </form>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Formulario</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Fecha</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->typeLabel() }}</td>
                                    <td>{{ $submission->name ?: 'Sin nombre' }}</td>
                                    <td>{{ $submission->email ?: 'Sin correo' }}</td>
                                    <td>{{ $submission->phone ?: 'Sin teléfono' }}</td>
                                    <td>{{ $submission->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.forms.show', $submission) }}" class="btn btn-sm btn-light-primary">Ver</a>
                                        @role('administrador')
                                            <form action="{{ route('admin.forms.destroy', $submission) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-light-danger"
                                                    onclick="return confirm('¿Eliminar envío?')">Eliminar</button>
                                            </form>
                                        @endrole
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Sin envíos</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $submissions->links() }}
            </div>
        </div>
    </div>
@endsection
