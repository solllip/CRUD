{{--
    Archivo: resources/views/admin/incentivos/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Administra los dropdowns de contenido de la pagina Incentivos.
--}}

@extends('admin.layouts.app')

@section('content')
    <form method="POST" action="{{ route('admin.incentivos.update') }}" enctype="multipart/form-data">
        @csrf

        @foreach($incentivoBloques as $bloque)
            <div class="card mb-7">
                <input type="hidden" name="bloques[]" value="{{ $bloque->slug }}">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ $bloque->titulo }}</h4>

                    @can('modificar incentivos')
                        <button type="button" class="btn btn-primary btn-sm" data-incentivo-add="{{ $bloque->slug }}">
                            + Agregar drop
                        </button>
                    @endcan
                </div>

                <div class="card-body">
                    <div data-incentivo-items="{{ $bloque->slug }}">
                        @foreach($bloque->items as $item)
                            <div class="row mb-5 item-row" data-id="{{ $item->id }}">
                                <input type="hidden" name="items[{{ $bloque->slug }}][id][]" value="{{ $item->id }}">

                                <div class="col-md-3">
                                    <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">
                                        @if($item->imagen)
                                            <img src="{{ asset('storage/' . $item->imagen) }}"
                                                class="w-100 rounded border mb-2 js-item-image-preview"
                                                style="height: 120px; object-fit: cover;" alt="">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded border js-item-image-preview"
                                                style="height: 120px;">
                                                <i class="ki-outline ki-image fs-2"></i>
                                            </div>
                                        @endif

                                        <input type="file" name="items[{{ $bloque->slug }}][imagen][]" class="d-none js-item-image-input" accept="image/*">
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <input name="items[{{ $bloque->slug }}][titulo][]" class="form-control mb-2"
                                        placeholder="Título" value="{{ $item->titulo }}">

                                    <textarea name="items[{{ $bloque->slug }}][descripcion][]" class="form-control"
                                        rows="3" placeholder="Descripción">{{ $item->descripcion }}</textarea>
                                </div>

                                @can('modificar incentivos')
                                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                                        <button type="button" class="btn btn-light-danger btn-sm" data-incentivo-remove>
                                            <i class="ki-duotone ki-trash">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i>
                                        </button>
                                    </div>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        @can('modificar incentivos')
            <div class="text-end">
                <button class="btn btn-primary">Guardar cambios</button>
            </div>
        @endcan
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const removeButton = event.target.closest('[data-incentivo-remove]');
            const addButton = event.target.closest('[data-incentivo-add]');

            if (removeButton) {
                removeButton.closest('.item-row').remove();
                return;
            }

            if (!addButton) return;

            const slug = addButton.dataset.incentivoAdd;
            const container = document.querySelector(`[data-incentivo-items="${slug}"]`);

            if (!container) return;

            container.insertAdjacentHTML('beforeend', `
                <div class="row mb-5 item-row">
                    <input type="hidden" name="items[${slug}][id][]" value="">

                    <div class="col-md-3">
                        <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">
                            <div class="bg-light d-flex align-items-center justify-content-center rounded border js-item-image-preview" style="height: 120px;">
                                <i class="ki-outline ki-image fs-2"></i>
                            </div>
                            <input type="file" name="items[${slug}][imagen][]" class="d-none js-item-image-input" accept="image/*">
                        </div>
                    </div>

                    <div class="col-md-8">
                        <input name="items[${slug}][titulo][]" class="form-control mb-2" placeholder="Título">
                        <textarea name="items[${slug}][descripcion][]" class="form-control" rows="3" placeholder="Descripción"></textarea>
                    </div>

                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-light-danger btn-sm" data-incentivo-remove>
                            <i class="ki-duotone ki-trash">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>
                        </button>
                    </div>
                </div>
            `);
        });
    </script>
@endpush
