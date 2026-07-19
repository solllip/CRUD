{{--
    Archivo: resources/views/admin/indicadores/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $i, $indicadores, $item, $timeline
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

<div class="container">

    <form method="POST" action="{{ route('indicadores.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="card mb-5">
            <div class="card-header">
                <h4 class="mb-0 mt-2">Indicadores</h4>
            </div>

            <div class="card-body">

                
                <div class="row mb-2 text-muted fw-bold fs-7">
                    <div class="col-md-2">Símbolo</div>
                    <div class="col-md-3">Dato Numérico</div>
                    <div class="col-md-7">Descripción</div>
                </div>

                @foreach($indicadores as $i => $item)
                <div class="row mb-3 align-items-center">

                    <input type="hidden" name="id[]" value="{{ $item->id }}">

                    <div class="col-md-2">
                        <input name="prefijo[]" class="form-control text-center"
                            value="{{ $item->prefijo }}" placeholder="+">
                    </div>

                    <div class="col-md-3">
                        <input name="numero[]" class="form-control"
                            value="{{ $item->numero }}" type="number">
                    </div>

                    <div class="col-md-7">
                        <input name="titulo[]" class="form-control"
                            value="{{ $item->titulo }}">
                    </div>

                </div>
                @endforeach

            </div>
</div>

        
        <div class="card mb-5">
            <div class="card-header">
                <h4 class="mb-0 mt-2">Línea del tiempo</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">
                        <label>Horizontal</label>
                        <input type="file" name="horizontal" class="form-control">
                        @if($timeline->imagen_horizontal)
                            <img src="{{ asset('storage/'.$timeline->imagen_horizontal) }}" class="mt-2 w-100">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label>Vertical</label>
                        <input type="file" name="vertical" class="form-control">
                        @if($timeline->imagen_vertical)
                            <img src="{{ asset('storage/'.$timeline->imagen_vertical) }}" class="mt-2 w-100">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label>Mobile</label>
                        <input type="file" name="mobile" class="form-control">
                        @if($timeline->imagen_mobile)
                            <img src="{{ asset('storage/'.$timeline->imagen_mobile) }}" class="mt-2 w-100">
                        @endif
                    </div>

                </div>

            </div>
        </div>

        <div class="text-end">
            <button class="btn btn-primary">Guardar</button>
        </div>

    </form>

</div>

@endsection

