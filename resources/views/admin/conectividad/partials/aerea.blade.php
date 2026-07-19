{{--
    Archivo: resources/views/admin/conectividad/partials/aerea.blade.php
    Tipo: Vista parcial
    Proposito: Provee un fragmento reutilizable para la seccion 'Aerea'.
    Variables principales: $aerea, $item
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Tabla Aérea</h4>
        <button type="button" class="btn btn-sm btn-primary" onclick="addRow('aerea')">
            + Agregar
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-rounded table-striped">
                <thead>
                    <tr>
                        <th>Mercado</th>
                        <th>Ruta</th>
                        <th>Duración</th>
                        <th >Aerolínea</th>
                        <th>Logo</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="aerea-body">
                    @foreach($aerea->aereas as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="d-none"> <input type="hidden" name="id_aerea[]" value="{{ $item->id }}"> </td>
                        <td><input name="mercado_aerea[]" class="form-control" value="{{ $item->mercado }}"></td>
                        <td><input name="ruta_aerea[]" class="form-control" value="{{ $item->ruta }}"></td>
                        <td><input name="duracion_aerea[]" class="form-control" value="{{ $item->duracion }}"></td>
                        <td><input name="aerolinea_aerea[]" class="form-control" value="{{ $item->aerolinea }}"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="background:black" class="position-relative cursor-pointer logo-upload" onclick="this.querySelector('input').click()">
                                    @if($item->logo)
                                        <img src="{{ asset('storage/'.$item->logo) }}"
                                            class=" border"
                                            style=" height:50px; width:100px; object-fit:contain;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded border"
                                            style="width:60px; height:60px;">
                                            <i class="ki-outline ki-image fs-2 text-muted"></i>
                                        </div>
                                    @endif
                                    <input type="file" name="logo_aerea[]" class="d-none">

                                </div>
                                <i class="ki-outline ki-pencil fs-3 text-muted cursor-pointer"
                                onclick="this.previousElementSibling.querySelector('input').click()"></i>

                            </div>
                        </td>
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

