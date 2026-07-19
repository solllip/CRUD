{{--
    Archivo: resources/views/admin/bloques/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $bloque, $item
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

<div class="container">

    <form method="POST" action="{{ route('bloques.update', $bloque->slug) }}" enctype="multipart/form-data">
        @csrf

        <div class="card mb-5">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $bloque->titulo }}</h4>

                <button type="button" class="btn btn-primary btn-sm" onclick="addRow('bloques')">
                    + Agregar
                </button>
            </div>

            <div class="card-body">

                <div id="items-container">

                    @foreach($bloque->items as $item)
                    <div class="row mb-4 item-row" data-id="{{ $item->id }}">

                        <input type="hidden" name="id_item[]" value="{{ $item->id }}">

                        
                        <div class="col-md-3">
                            <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">

                                @if($item->imagen)
                                    <img src="{{ asset('storage/'.$item->imagen) }}"
                                         class="w-100 rounded border mb-2 js-item-image-preview"
                                         style="height:120px; object-fit:cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded border js-item-image-preview"
                                         style="height:120px;">
                                        <i class="ki-outline ki-image fs-2"></i>
                                    </div>
                                @endif

                                <input type="file" name="imagen_item[]" class="d-none js-item-image-input" accept="image/*">
                            </div>
                        </div>

                        
                        <div class="col-md-8">
                            <input name="titulo_item[]" class="form-control mb-2"
                                   placeholder="Título"
                                   value="{{ $item->titulo }}">

                            <textarea name="descripcion_item[]"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Descripción">{{ $item->descripcion }}</textarea>
                        </div>

                        
                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                            <button type="button" class="btn btn-light-danger btn-sm" onclick="removeItemRow(this)">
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
                    @endforeach

                </div>

            </div>
        </div>

        <div class="text-end">
            <button class="btn btn-primary">Guardar</button>
        </div>

    </form>

</div>

@endsection

