{{--
    Archivo: resources/views/admin/banner/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $banner, $banners, $colorFondo
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

    <div class="container">

        <form action="{{ route('banner.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-5">

                @foreach($banners as $banner)
                    <div class="col-md-12">

                        <div class="card">

                            <div class="card-body text-center">

                                <h5>{{ $banner->posicion == 2 ? 'Mercado competitivos' : 'Banner ' . $banner->posicion }}</h5>

                                @if($banner->posicion == 2)
                                    <div class="mb-3 text-start">
                                        <label class="form-label">Título</label>
                                        <input type="text" name="banners[{{ $banner->id }}][titulo]" class="form-control"
                                            placeholder="Título de la sección"
                                            value="{{ old('banners.' . $banner->id . '.titulo', $banner->titulo) }}">
                                    </div>

                                    <div class="mb-3 text-start">
                                        <label class="form-label">Descripción</label>
                                        <textarea name="banners[{{ $banner->id }}][descripcion]"
                                            class="form-control js-banner-richtext" rows="6"
                                            placeholder="Texto enriquecido">{{ old('banners.' . $banner->id . '.descripcion', $banner->descripcion) }}</textarea>
                                    </div>
                                @else
                                    @php
                                        $colorFondo = old('banners.' . $banner->id . '.color_fondo', $banner->color_fondo ?: '#0f274f');
                                        if (!preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $colorFondo)) {
                                            $colorFondo = '#0f274f';
                                        }
                                    @endphp

                                    <div class="mb-3">
                                        @if($banner->imagen)
                                            <div style="
                                                            height:250px;
                                                            background-image: url('{{ asset('storage/' . $banner->imagen) }}');
                                                            background-size: contain;
                                                            background-position: center;
                                                            background-repeat: no-repeat;
                                                            border-radius: 8px;
                                                        "></div>
                                        @else
                                            <div class="bg-light p-5">Sin imagen</div>
                                        @endif
                                    </div>


                                    <input type="file" name="banners[{{ $banner->id }}][imagen]" class="form-control mb-3">

                                    <div class="mb-3 text-start">
                                        <label class="form-label">Título</label>
                                        <input type="text" name="banners[{{ $banner->id }}][titulo]" class="form-control"
                                            placeholder="Título del banner"
                                            value="{{ old('banners.' . $banner->id . '.titulo', $banner->titulo) }}">
                                    </div>

                                    <div class="mb-3 text-start">
                                        <label class="form-label">Color de fondo</label>
                                        <input type="color" name="banners[{{ $banner->id }}][color_fondo]"
                                            class="form-control form-control-color" value="{{ $colorFondo }}">
                                    </div>

                                    <div class="mb-3 text-start">
                                        <label class="form-label">Párrafo</label>
                                        <textarea name="banners[{{ $banner->id }}][descripcion]" class="form-control" rows="4"
                                            placeholder="Texto del banner">{{ old('banners.' . $banner->id . '.descripcion', $banner->descripcion) }}</textarea>
                                    </div>

                                    <div class="mb-3 text-start">
                                        <label class="form-label">Texto del botón</label>
                                        <input type="text" name="banners[{{ $banner->id }}][texto_boton]" class="form-control"
                                            placeholder="Ej. Ver incentivos"
                                            value="{{ old('banners.' . $banner->id . '.texto_boton', $banner->texto_boton) }}">
                                    </div>


                                    <input type="text" name="banners[{{ $banner->id }}][link]" class="form-control"
                                        placeholder="URL del botón"
                                        value="{{ old('banners.' . $banner->id . '.link', $banner->link) }}">
                                @endif


                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

            <div class="mt-5 text-end">
                <button class="btn btn-primary">Guardar</button>
            </div>

        </form>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('metronic/assets/plugins/custom/tinymce/tinymce.bundle.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof tinymce === 'undefined') {
                return;
            }

            tinymce.init({
                selector: '.js-banner-richtext',
                menubar: false,
                height: 220,
                plugins: 'lists link',
                toolbar: 'undo redo | bold italic underline | bullist numlist | link | removeformat',
                branding: false
            });
        });
    </script>
@endpush