{{--
    Archivo: resources/views/admin/conectividad/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Edit'.
    Variables principales: $aerea, $carretera, $maritima
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-5">Conectividad</h2>

    <form method="POST" action="{{ route('conectividad.update') }}" enctype="multipart/form-data">
        @csrf

        
        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#tab_maritima">Marítima</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab_aerea">Aérea</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab_carretera">Carretera</a>
            </li>
        </ul>

        <div class="tab-content">

            
            
            
            <div class="tab-pane fade show active" id="tab_maritima">

                <div class="card mb-5">
                    <div class="card-body">

                        <h4 class="mb-4">Información general</h4>

                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="titulo_maritima" class="form-control"
                                   value="{{ $maritima->titulo }}">
                        </div>

                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion_maritima" class="form-control" rows="3">{{ $maritima->descripcion }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Imagen</label>
                            <input type="file" name="imagen_maritima" class="form-control">

                            @if($maritima->imagen)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/'.$maritima->imagen) }}"
                                         style="max-width: 100%; height: 150px; object-fit: contain;">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                @include('admin.conectividad.partials.maritima')

            </div>

            
            
            
            <div class="tab-pane fade" id="tab_aerea">

                <div class="card mb-5">
                    <div class="card-body">

                        <h4 class="mb-4">Información general</h4>

                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="titulo_aerea" class="form-control"
                                   value="{{ $aerea->titulo }}">
                        </div>

                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion_aerea" class="form-control" rows="3">
                                {{ $aerea->descripcion }}
                            </textarea>
                        </div>

                        <div class="mb-3">
                            <label>Imagen</label>
                            <input type="file" name="imagen_aerea" class="form-control">

                            @if($aerea->imagen)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/'.$aerea->imagen) }}"
                                         style="max-width: 100%; height: 150px; object-fit: contain;">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                @include('admin.conectividad.partials.aerea')

            </div>

            
            
            
            <div class="tab-pane fade" id="tab_carretera">

                <div class="card mb-5">
                    <div class="card-body">

                        <h4 class="mb-4">Información general</h4>

                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="titulo_carretera" class="form-control"
                                   value="{{ $carretera->titulo }}">
                        </div>

                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion_carretera" class="form-control" rows="3">
                                {{ $carretera->descripcion }}
                            </textarea>
                        </div>

                        <div class="mb-3">
                            <label>Imagen</label>
                            <input type="file" name="imagen_carretera" class="form-control">

                            @if($carretera->imagen)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/'.$carretera->imagen) }}"
                                         style="max-width: 100%; height: 150px; object-fit: contain;">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                @include('admin.conectividad.partials.carretera')

            </div>

        </div>

        <div class="mt-5 text-end">
            <button type="submit" class="btn btn-primary">Guardar todo</button>
        </div>

    </form>

</div>

@endsection

