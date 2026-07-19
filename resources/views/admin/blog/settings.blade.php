{{--
    Archivo: resources/views/admin/blog/settings.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Settings'.
    Variables principales: $settings
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Portada del Blog</h4>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-light">Volver</a>
        </div>
        <form method="POST" action="{{ route('admin.blog.settings.update') }}">
            @csrf
            <div class="card mb-5">
                <div class="card-header">
                    <h4 class="pt-4 mb-0">Encabezado</h4>
                </div>
                <div class="card-body row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Título principal</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $settings->title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Título resaltado</label>
                        <input type="text" name="highlight" class="form-control"
                            value="{{ old('highlight', $settings->highlight) }}">
                    </div>
                </div>
            </div>
            <div class="text-end">
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
@endsection