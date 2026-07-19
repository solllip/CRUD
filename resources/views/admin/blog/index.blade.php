{{--
    Archivo: resources/views/admin/blog/index.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Index'.
    Variables principales: $post, $posts
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Blog</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.blog.settings.edit') }}" class="btn btn-light-primary">Configurar portada</a>
                <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">Nueva entrada</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Slug</th>
                                <th>Fecha</th>
                                <th>Publicado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>{{ $post->title }}</td>
                                    <td>{{ $post->slug }}</td>
                                    <td>{{ optional($post->published_at)->format('Y-m-d') }}</td>
                                    <td>{{ $post->is_published ? 'Sí' : 'No' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.blog.edit', $post) }}"
                                            class="btn btn-sm btn-light-primary">Editar</a>
                                        <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light-danger"
                                                onclick="return confirm('¿Eliminar entrada?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Sin entradas</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection