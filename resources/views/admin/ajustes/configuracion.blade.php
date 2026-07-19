{{--
    Archivo: resources/views/admin/ajustes/configuracion.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la configuracion de contacto, redes sociales y correos receptores.
    Variables principales: $setting
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Ajustes de configuración</h4>
            <a href="{{ route('admin.settings.languages.edit') }}" class="btn btn-light-primary">Idiomas</a>
        </div>

        <form method="POST" action="{{ route('admin.settings.configuration.update') }}">
            @csrf

            <div class="card mb-5">
                <div class="card-header">
                    <h4 class="pt-4 mb-0">Información pública de contacto</h4>
                </div>
                <div class="card-body row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Link de Facebook</label>
                        <input type="url" name="facebook_url" class="form-control @error('facebook_url') is-invalid @enderror"
                            value="{{ old('facebook_url', $setting->facebook_url) }}" placeholder="https://facebook.com/...">
                        @error('facebook_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Link de Instagram</label>
                        <input type="url" name="instagram_url" class="form-control @error('instagram_url') is-invalid @enderror"
                            value="{{ old('instagram_url', $setting->instagram_url) }}" placeholder="https://instagram.com/...">
                        @error('instagram_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Número de teléfono</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $setting->phone) }}" placeholder="999 999 9999">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Correo electrónico público</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $setting->email) }}" placeholder="info@investinyucatan.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card mb-5">
                <div class="card-header">
                    <h4 class="pt-4 mb-0">Correos receptores de formularios</h4>
                </div>
                <div class="card-body">
                    <label class="form-label">Correos que recibirán contacto e incentivos</label>
                    <textarea name="form_recipient_emails" rows="5"
                        class="form-control @error('form_recipient_emails') is-invalid @enderror"
                        placeholder="correo1@dominio.com&#10;correo2@dominio.com">{{ old('form_recipient_emails', implode("\n", $setting->form_recipient_emails ?: [])) }}</textarea>
                    <div class="form-text">Puedes separar varios correos con saltos de línea, comas o punto y coma.</div>
                    @error('form_recipient_emails')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @can('modificar ajustes')
                <div class="text-end">
                    <button class="btn btn-primary">Guardar</button>
                </div>
            @endcan
        </form>
    </div>
@endsection
