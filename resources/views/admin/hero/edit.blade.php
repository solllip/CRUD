{{--
    Archivo: resources/views/admin/hero/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $hero
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

    <div id="kt_app_content_container" class="app-container container-fluid">

        <form action="{{ route('hero.update') }}" method="POST" enctype="multipart/form-data"
            class="form d-flex flex-column flex-lg-row gap-7">

            @csrf


            <div class="w-100 w-lg-300px">
                <div class="card card-flush py-4">

                    <div class="card-header">
                        <div class="card-title">
                            <h2>Banner</h2>
                        </div>
                    </div>

                    <div class="card-body text-center pt-0">

                        <div class="mb-3">
                            @if($hero && $hero->banner_image)
                                <img src="{{ asset('storage/' . $hero->banner_image) }}" class="img-fluid rounded mb-3"
                                    style="max-height:150px;">
                            @endif
                        </div>

                        <input type="file" name="banner_image" class="form-control">

                        <div class="text-muted fs-7 mt-2">
                            PNG, JPG o JPEG
                        </div>

                    </div>
                </div>
            </div>


            <div class="flex-row-fluid">

                <div class="card card-flush py-4 mb-7">

                    <div class="card-header">
                        <div class="card-title">
                            <h2>Contenido Hero</h2>
                        </div>
                    </div>

                    <div class="card-body pt-0">


                        <div class="mb-10">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control"
                                value="{{ old('titulo', $hero->titulo ?? '') }}">
                        </div>


                        <div class="mb-10">
                            <label class="form-label">Descripción</label>
                            <textarea id="descripcion-editor" name="descripcion" class="form-control"
                                rows="4">{{ old('descripcion', $hero->descripcion ?? '') }}</textarea>
                        </div>


                        <div class="mb-10">
                            <label class="form-label">URL Video (opcional)</label>
                            <input type="text" name="video_url" class="form-control"
                                value="{{ old('video_url', $hero->video_url ?? '') }}">
                        </div>


                        <div class="mb-10">
                            <label class="form-label">Link del Banner</label>
                            <input type="text" name="banner_link" class="form-control"
                                value="{{ old('banner_link', $hero->banner_link ?? '') }}">
                        </div>

                    </div>

                </div>


                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>
                </div>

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
                selector: '#descripcion-editor',
                menubar: false,
                height: 260,
                plugins: 'lists link',
                toolbar: 'undo redo | bold italic underline | bullist numlist | link | removeformat',
                branding: false
            });
        });
    </script>
@endpush