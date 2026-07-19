{{--
    Archivo: resources/views/admin/sectores/index.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Index'.
    Variables principales: $sector, $sectors
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Sectores</h4>
            <a href="{{ route('sectores.create') }}" class="btn btn-primary">Nuevo sector</a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Slug</th>
                                <th>Público</th>
                                <th>Carrusel</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sectors as $sector)
                                <tr>
                                    <td>{{ $sector->title }}</td>
                                    <td>{{ $sector->slug }}</td>
                                    <td>{{ $sector->is_public ? 'Sí' : 'No' }}</td>
                                    <td>{{ $sector->show_carousel ? 'Sí' : 'No' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('sectores.edit', $sector) }}"
                                            class="btn btn-sm btn-light-primary">Editar</a>
                                        <form method="POST" action="{{ route('sectores.destroy', $sector) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light-danger"
                                                onclick="return confirm('¿Eliminar sector?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Sin sectores</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection