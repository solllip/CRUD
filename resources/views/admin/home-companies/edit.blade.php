{{--
    Archivo: resources/views/admin/home-companies/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Administra la sección de empresas de la portada.
    Variables principales: $section, $logos, $slides
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <form method="POST" action="{{ route('home-companies.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="card mb-5">
                <div class="card-header">
                    <h4 class="mb-0">Empresas en inicio</h4>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label">Texto superior</label>
                            <input type="text" name="section[eyebrow]" class="form-control"
                                value="{{ old('section.eyebrow', $section->eyebrow) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Título</label>
                            <input type="text" name="section[title]" class="form-control"
                                value="{{ old('section.title', $section->title) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Texto del botón</label>
                            <input type="text" name="section[button_text]" class="form-control"
                                value="{{ old('section.button_text', $section->button_text) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">URL del botón</label>
                            <input type="text" name="section[button_url]" class="form-control"
                                value="{{ old('section.button_url', $section->button_url) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-5" data-company-list="logos">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">Logos de empresas</h4>
                        <p class="text-muted mb-0">Arrastra para cambiar el orden.</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-company-add="logos">+ Agregar logo</button>
                </div>

                <div class="card-body">
                    <div class="d-flex flex-column gap-4" data-company-items="logos">
                        @foreach($logos as $index => $logo)
                            <div class="border rounded p-4 company-admin-item" data-company-item>
                                <input type="hidden" name="logos[id][]" value="{{ $logo->id }}">
                                <div class="row g-4 align-items-center">
                                    <div class="col-auto">
                                        <span class="btn btn-icon btn-light cursor-move" data-company-handle>
                                            <i class="ki-duotone ki-arrow-mix fs-2"><span class="path1"></span><span class="path2"></span></i>
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        @if($logo->imageUrl())
                                            <img src="{{ $logo->imageUrl() }}" class="w-100 rounded border bg-white p-3"
                                                style="height:80px; object-fit:contain;" alt="{{ $logo->name }}">
                                        @else
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                style="height:80px;">
                                                <i class="ki-outline ki-image fs-2"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Nombre</label>
                                        <input type="text" name="logos[name][]" class="form-control" value="{{ $logo->name }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Logo</label>
                                        <input type="file" name="logos[image][]" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <button type="button" class="btn btn-light-danger btn-sm" data-company-remove>
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-5" data-company-list="slides">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">Carrusel</h4>
                        <p class="text-muted mb-0">Cada slide tiene imagen, logo y texto independiente.</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-company-add="slides">+ Agregar slide</button>
                </div>

                <div class="card-body">
                    <div class="d-flex flex-column gap-4" data-company-items="slides">
                        @foreach($slides as $index => $slide)
                            <div class="border rounded p-4 company-admin-item" data-company-item>
                                <input type="hidden" name="slides[id][]" value="{{ $slide->id }}">
                                <div class="row g-4 align-items-center">
                                    <div class="col-auto">
                                        <span class="btn btn-icon btn-light cursor-move" data-company-handle>
                                            <i class="ki-duotone ki-arrow-mix fs-2"><span class="path1"></span><span class="path2"></span></i>
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        @if($slide->imageUrl())
                                            <img src="{{ $slide->imageUrl() }}" class="w-100 rounded border"
                                                style="height:120px; object-fit:cover;" alt="">
                                        @else
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                style="height:120px;">
                                                <i class="ki-outline ki-image fs-2"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        @if($slide->logoUrl())
                                            <img src="{{ $slide->logoUrl() }}" class="w-100 rounded border bg-white p-3"
                                                style="height:80px; object-fit:contain;" alt="">
                                        @else
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                style="height:80px;">
                                                <i class="ki-outline ki-image fs-2"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Imagen del slide</label>
                                        <input type="file" name="slides[image][]" class="form-control mb-3" accept="image/*">
                                        <label class="form-label">Logo del slide</label>
                                        <input type="file" name="slides[logo][]" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Texto</label>
                                        <input type="text" name="slides[text][]" class="form-control" value="{{ $slide->text }}">
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <button type="button" class="btn btn-light-danger btn-sm" data-company-remove>
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>

    <template data-company-template="logos">
        <div class="border rounded p-4 company-admin-item" data-company-item>
            <input type="hidden" name="logos[id][]" value="">
            <div class="row g-4 align-items-center">
                <div class="col-auto">
                    <span class="btn btn-icon btn-light cursor-move" data-company-handle>
                        <i class="ki-duotone ki-arrow-mix fs-2"><span class="path1"></span><span class="path2"></span></i>
                    </span>
                </div>
                <div class="col-md-2">
                    <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="height:80px;">
                        <i class="ki-outline ki-image fs-2"></i>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="logos[name][]" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Logo</label>
                    <input type="file" name="logos[image][]" class="form-control" accept="image/*">
                </div>
                <div class="col-auto ms-auto">
                    <button type="button" class="btn btn-light-danger btn-sm" data-company-remove>Eliminar</button>
                </div>
            </div>
        </div>
    </template>

    <template data-company-template="slides">
        <div class="border rounded p-4 company-admin-item" data-company-item>
            <input type="hidden" name="slides[id][]" value="">
            <div class="row g-4 align-items-center">
                <div class="col-auto">
                    <span class="btn btn-icon btn-light cursor-move" data-company-handle>
                        <i class="ki-duotone ki-arrow-mix fs-2"><span class="path1"></span><span class="path2"></span></i>
                    </span>
                </div>
                <div class="col-md-3">
                    <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="height:120px;">
                        <i class="ki-outline ki-image fs-2"></i>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="height:80px;">
                        <i class="ki-outline ki-image fs-2"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Imagen del slide</label>
                    <input type="file" name="slides[image][]" class="form-control mb-3" accept="image/*">
                    <label class="form-label">Logo del slide</label>
                    <input type="file" name="slides[logo][]" class="form-control" accept="image/*">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Texto</label>
                    <input type="text" name="slides[text][]" class="form-control">
                </div>
                <div class="col-auto ms-auto">
                    <button type="button" class="btn btn-light-danger btn-sm" data-company-remove>Eliminar</button>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-company-list]').forEach(function (manager) {
                const type = manager.dataset.companyList;
                const list = manager.querySelector('[data-company-items="' + type + '"]');
                const addButton = document.querySelector('[data-company-add="' + type + '"]');
                const template = document.querySelector('[data-company-template="' + type + '"]');

                if (!list || !addButton || !template) return;

                if (window.Sortable) {
                    window.Sortable.create(list, {
                        animation: 150,
                        handle: '[data-company-handle]'
                    });
                }

                addButton.addEventListener('click', function () {
                    list.insertAdjacentHTML('beforeend', template.innerHTML);
                });

                list.addEventListener('click', function (event) {
                    const button = event.target.closest('[data-company-remove]');
                    if (!button) return;

                    button.closest('[data-company-item]').remove();
                });
            });
        });
    </script>
@endpush
