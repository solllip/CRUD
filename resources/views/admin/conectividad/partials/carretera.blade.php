{{--
    Archivo: resources/views/admin/conectividad/partials/carretera.blade.php
    Tipo: Vista parcial
    Proposito: Provee un fragmento reutilizable para la seccion 'Carretera'.
    Variables principales: $carretera, $item
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Tabla Carretera</h4>
        <button type="button" class="btn btn-sm btn-primary" onclick="addRow('carretera')">
            + Agregar
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-rounded table-striped">
                <thead>
                    <tr>
                        <th>Color</th>
                        <th>Empresa</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="carretera-body">
                    @foreach($carretera->carreteras as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="d-none"> <input type="hidden" name="id_carretera[]" value="{{ $item->id }}"> </td>
                        <td> <input type="color" name="color_carretera[]" value="{{ $item->color }}"> </td>
                        <td> <input name="empresa_carretera[]" class="form-control" value="{{ $item->empresa }}"> </td>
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

