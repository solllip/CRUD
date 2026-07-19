{{--
    Archivo: resources/views/admin/formularios/show.blade.php
    Tipo: Vista administrativa
    Proposito: Muestra el detalle de un envio de formulario.
    Variables principales: $submission, $labels
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Formulario de {{ $submission->typeLabel() }}</h4>
                <div class="text-muted">{{ $submission->created_at?->format('d/m/Y H:i') }}</div>
            </div>
            <a href="{{ route('admin.forms.index') }}" class="btn btn-light">Volver</a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row g-4">
                    @foreach(($submission->payload ?: []) as $field => $value)
                        <div class="col-md-6 {{ in_array($field, ['mensaje', 'descripcion']) ? 'col-md-12' : '' }}">
                            <div class="fw-bold mb-1">{{ $labels[$field] ?? ucfirst(str_replace('_', ' ', $field)) }}</div>
                            <div class="text-gray-700" style="white-space: pre-line;">{{ $value ?: 'Sin dato' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
