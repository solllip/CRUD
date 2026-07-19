{{--
    Archivo: resources/views/admin/beneficios/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $beneficios, $i, $item
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

    <div class="container">

        <form method="POST" action="{{ route('beneficios.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="card">

                <div class="card-header">
                    <h4 class="pt-4">Beneficios</h4>
                </div>

                <div class="card-body">

                    @foreach($beneficios as $i => $item)
                        <div class="row mb-5 align-items-center">

                            <input type="hidden" name="id[]" value="{{ $item->id }}">


                            <div class="col-md-1">
                                <div class="cursor-pointer" onclick="this.querySelector('input').click()">

                                    @if($item->imagen)
                                        <img src="{{ asset('storage/' . $item->imagen) }}" class="rounded border mb-2"
                                            style="height:60px; object-fit:cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded border"
                                            style="height:60px;">
                                            <i class="ki-outline ki-image fs-2"></i>
                                        </div>
                                    @endif

                                    <input type="file" name="imagen[]" class="d-none">
                                </div>
                            </div>


                            <div class="col-md-9">

                                <input name="titulo[]" class="form-control mb-2" placeholder="Título"
                                    value="{{ $item->titulo }}">

                                <textarea name="descripcion[]" class="form-control" rows="3"
                                    placeholder="Descripción">{{ $item->descripcion }}</textarea>

                            </div>

                        </div>

                        <div class="separator separator-dashed mb-5"></div>
                    @endforeach

                </div>

            </div>

            <div class="text-end mt-4">
                <button class="btn btn-primary">Guardar</button>
            </div>

        </form>

    </div>

@endsection