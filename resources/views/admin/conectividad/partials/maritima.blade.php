{{--
    Archivo: resources/views/admin/conectividad/partials/maritima.blade.php
    Tipo: Vista parcial
    Proposito: Provee un fragmento reutilizable para la seccion 'Maritima'.
    Variables principales: $item, $maritima
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Tabla Marítima</h4>

        <button type="button" class="btn btn-sm btn-primary" onclick="addRow('maritima')">
            + Agregar
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-rounded table-striped gy-5 gs-5">
                <thead>
                    <tr>
                        <th>Línea</th>
                        <th>Ruta</th>
                        <th>Frecuencia</th>
                        <th>Duración</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="maritima-body">
                @foreach($maritima->maritimas as $item)
                <tr data-id="{{ $item->id }}">
                    <td class="d-none"> <input type="hidden" name="id_maritima[]" value="{{ $item->id }}"> </td>
                    <td><input name="linea_maritima[]" class="form-control" value="{{ $item->linea }}"></td>
                    <td><input name="ruta_maritima[]" class="form-control" value="{{ $item->ruta }}"></td>
                    <td><input name="frecuencia_maritima[]" class="form-control" value="{{ $item->frecuencia }}"></td>
                    <td><input name="duracion_maritima[]" class="form-control" value="{{ $item->duracion }}"></td>

                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="ki-duotone ki-abstract-14 fs-2 handle cursor-move">
                                <i class="path1"></i>
                                <i class="path2"></i>
                            </i>
                             <button type="button" onclick="removeRow(this)" class="btn btn-sm btn-light-danger">
                                <i class="ki-duotone ki-trash fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                    <span class="path5"></span>
                                </i>
                            </button>
                            
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

