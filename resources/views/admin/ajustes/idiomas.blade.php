{{--
    Archivo: resources/views/admin/ajustes/idiomas.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Idiomas'.
    Variables principales: $active, $code, $label, $languages
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Ajustes de idiomas</h4>
        </div>
        <form method="POST" action="{{ route('admin.settings.languages.update') }}">
            @csrf
            <div class="card mb-5">
                <div class="card-header">
                    <h4 class="pt-4 mb-0">Idiomas disponibles</h4>
                </div>
                <div class="card-body row g-4">
                    @foreach($languages as $code => $label)
                        <div class="col-md-4">
                            <div class="form-check">
                                @if($code === 'es')
                                    <input type="hidden" name="enabled_languages[]" value="es">
                                @endif
                                <input class="form-check-input" type="checkbox" name="enabled_languages[]" id="lang_{{ $code }}"
                                    value="{{ $code }}" {{ in_array($code, $active) ? 'checked' : '' }} {{ $code === 'es' ? 'disabled' : '' }}>
                                <label class="form-check-label" for="lang_{{ $code }}">{{ $label }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="text-end">
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
@endsection