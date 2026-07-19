{{--
    Archivo: resources/views/admin/sectores/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $sector
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Editar sector</h4>
            <a href="{{ route('sectores.index') }}" class="btn btn-light">Volver</a>
        </div>
        <form method="POST" action="{{ route('sectores.update', $sector) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.sectores.form')
        </form>
    </div>
@endsection