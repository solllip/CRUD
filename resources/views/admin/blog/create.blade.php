{{--
    Archivo: resources/views/admin/blog/create.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Create'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Nueva entrada</h4>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-light">Volver</a>
    </div>
    <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.blog.form')
    </form>
</div>
@endsection
