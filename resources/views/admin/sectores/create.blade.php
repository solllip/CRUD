{{--
    Archivo: resources/views/admin/sectores/create.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Create'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h4 class="mb-4">Nuevo sector</h4>
        <form method="POST" action="{{ route('sectores.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.sectores.form')
        </form>
    </div>
@endsection