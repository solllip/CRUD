{{--
    Archivo: resources/views/admin/oferta-industrial/edit.blade.php
    Tipo: Vista administrativa
    Proposito: Administra el contenido de la pagina Oferta Industrial.
--}}

@extends('admin.layouts.app')

@section('content')
    @php
        $sectionLabels = [
            'hero' => 'Hero',
            'red_industrial' => 'Una red industrial conectada',
            'ubicaciones' => 'Ubicaciones estratégicas y mapa',
            'espacios' => 'Tipos de espacio',
            'conectividad' => 'Conectividad',
            'cta' => 'Bloque final de contacto',
        ];
        $itemLabels = [
            'red_industrial' => 'Indicadores',
            'ubicaciones' => 'Tabs del mapa',
            'espacios' => 'Cards de espacios',
            'conectividad' => 'Cards de conectividad',
        ];
        $iconOptions = [
            '' => 'Sin icono',
            'building' => 'Edificio',
            'warehouse' => 'Nave',
            'map' => 'Mapa',
            'network' => 'Red',
            'truck' => 'Camión',
            'port' => 'Puerto',
            'plane' => 'Avión',
            'road' => 'Carretera',
        ];
    @endphp

    <form method="POST" action="{{ route('admin.oferta-industrial.update') }}" enctype="multipart/form-data">
        @csrf

        @foreach($sections as $section)
            <div class="card mb-7">
                <div class="card-header">
                    <div class="card-title">
                        <h2>{{ $sectionLabels[$section->clave] ?? $section->clave }}</h2>
                    </div>
                    @if(isset($itemLabels[$section->clave]))
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-primary" data-oferta-add="{{ $section->clave }}">
                                + Agregar
                            </button>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label class="form-label">Título / parte principal</label>
                            <input type="text" name="sections[{{ $section->clave }}][titulo]" class="form-control"
                                value="{{ old("sections.{$section->clave}.titulo", $section->titulo) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Título resaltado / segunda línea</label>
                            <input type="text" name="sections[{{ $section->clave }}][titulo_resaltado]" class="form-control"
                                value="{{ old("sections.{$section->clave}.titulo_resaltado", $section->titulo_resaltado) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtítulo</label>
                            <textarea name="sections[{{ $section->clave }}][subtitulo]" class="form-control"
                                rows="3">{{ old("sections.{$section->clave}.subtitulo", $section->subtitulo) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Descripción</label>
                            <textarea name="sections[{{ $section->clave }}][descripcion]" class="form-control"
                                rows="3">{{ old("sections.{$section->clave}.descripcion", $section->descripcion) }}</textarea>
                        </div>

                        @if(in_array($section->clave, ['hero', 'ubicaciones', 'cta'], true))
                            <div class="col-md-4">
                                <label class="form-label">Imagen</label>
                                @if($section->imageUrl())
                                    <img src="{{ $section->imageUrl() }}" class="d-block w-100 rounded border mb-3"
                                        style="height: 150px; object-fit: cover;" alt="">
                                @endif
                                <input type="file" name="section_images[{{ $section->clave }}]" class="form-control" accept="image/*">
                            </div>
                        @endif

                        @if(in_array($section->clave, ['hero', 'cta'], true))
                            <div class="col-md-4">
                                <label class="form-label">Botón principal</label>
                                <input type="text" name="sections[{{ $section->clave }}][boton_primario_texto]" class="form-control mb-2"
                                    placeholder="Texto"
                                    value="{{ old("sections.{$section->clave}.boton_primario_texto", $section->boton_primario_texto) }}">
                                <input type="text" name="sections[{{ $section->clave }}][boton_primario_url]" class="form-control"
                                    placeholder="URL"
                                    value="{{ old("sections.{$section->clave}.boton_primario_url", $section->boton_primario_url) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Botón secundario</label>
                                <input type="text" name="sections[{{ $section->clave }}][boton_secundario_texto]" class="form-control mb-2"
                                    placeholder="Texto"
                                    value="{{ old("sections.{$section->clave}.boton_secundario_texto", $section->boton_secundario_texto) }}">
                                <input type="text" name="sections[{{ $section->clave }}][boton_secundario_url]" class="form-control"
                                    placeholder="URL"
                                    value="{{ old("sections.{$section->clave}.boton_secundario_url", $section->boton_secundario_url) }}">
                            </div>
                        @endif
                    </div>

                    @if(isset($itemLabels[$section->clave]))
                        <div class="separator my-8"></div>
                        <h4 class="mb-5">{{ $itemLabels[$section->clave] }}</h4>
                        <div class="oferta-items" data-oferta-items="{{ $section->clave }}">
                            @foreach($section->items as $item)
                                <div class="border rounded p-4 mb-4 oferta-item-row">
                                    <input type="hidden" name="items[{{ $section->clave }}][id][]" value="{{ $item->id }}">
                                    <div class="row g-4 align-items-start">
                                        <div class="col-md-2">
                                            <label class="form-label">Valor</label>
                                            <input type="text" name="items[{{ $section->clave }}][valor][]" class="form-control"
                                                value="{{ $item->valor }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Título</label>
                                            <input type="text" name="items[{{ $section->clave }}][titulo][]" class="form-control"
                                                value="{{ $item->titulo }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Descripción</label>
                                            <textarea name="items[{{ $section->clave }}][descripcion][]" class="form-control"
                                                rows="2">{{ $item->descripcion }}</textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Icono</label>
                                            <select name="items[{{ $section->clave }}][icono][]" class="form-select">
                                                @foreach($iconOptions as $value => $label)
                                                    <option value="{{ $value }}" @selected($item->icono === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Categoría</label>
                                            <input type="text" name="items[{{ $section->clave }}][categoria][]" class="form-control"
                                                value="{{ $item->categoria }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Texto botón</label>
                                            <input type="text" name="items[{{ $section->clave }}][boton_texto][]" class="form-control"
                                                value="{{ $item->boton_texto }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">URL botón</label>
                                            <input type="text" name="items[{{ $section->clave }}][boton_url][]" class="form-control"
                                                value="{{ $item->boton_url }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Columnas</label>
                                            <select name="items[{{ $section->clave }}][columnas][]" class="form-select">
                                                <option value="1" @selected($item->columnas == 1)>1</option>
                                                <option value="2" @selected($item->columnas == 2)>2</option>
                                            </select>
                                        </div>
                                        <div class="col-md-1 pt-8">
                                            <button type="button" class="btn btn-light-danger btn-sm" data-oferta-remove>
                                                <i class="ki-duotone ki-trash"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        @can('modificar oferta industrial')
            <div class="text-end">
                <button class="btn btn-primary">Guardar cambios</button>
            </div>
        @endcan
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const addButton = event.target.closest('[data-oferta-add]');
            const removeButton = event.target.closest('[data-oferta-remove]');

            if (removeButton) {
                removeButton.closest('.oferta-item-row').remove();
                return;
            }

            if (!addButton) return;

            const key = addButton.dataset.ofertaAdd;
            const container = document.querySelector(`[data-oferta-items="${key}"]`);
            if (!container) return;

            const options = @json($iconOptions);
            const optionHtml = Object.entries(options)
                .map(([value, label]) => `<option value="${value}">${label}</option>`)
                .join('');

            container.insertAdjacentHTML('beforeend', `
                <div class="border rounded p-4 mb-4 oferta-item-row">
                    <input type="hidden" name="items[${key}][id][]" value="">
                    <div class="row g-4 align-items-start">
                        <div class="col-md-2">
                            <label class="form-label">Valor</label>
                            <input type="text" name="items[${key}][valor][]" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="items[${key}][titulo][]" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Descripción</label>
                            <textarea name="items[${key}][descripcion][]" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Icono</label>
                            <select name="items[${key}][icono][]" class="form-select">${optionHtml}</select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" name="items[${key}][categoria][]" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Texto botón</label>
                            <input type="text" name="items[${key}][boton_texto][]" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">URL botón</label>
                            <input type="text" name="items[${key}][boton_url][]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Columnas</label>
                            <select name="items[${key}][columnas][]" class="form-select">
                                <option value="1">1</option>
                                <option value="2">2</option>
                            </select>
                        </div>
                        <div class="col-md-1 pt-8">
                            <button type="button" class="btn btn-light-danger btn-sm" data-oferta-remove>
                                <i class="ki-duotone ki-trash"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                            </button>
                        </div>
                    </div>
                </div>
            `);
        });
    </script>
@endpush
