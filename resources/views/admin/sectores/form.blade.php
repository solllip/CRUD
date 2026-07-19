{{--
    Archivo: resources/views/admin/sectores/form.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Form'.
    Variables principales: $content, $i, $sector
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@php
    $content = is_array($sector->content ?? null) ? $sector->content : [];

    $buttonVisibleOld = old('sec2_button_show');
    $buttonVisible = $buttonVisibleOld !== null
        ? (bool) $buttonVisibleOld
        : (bool) ($content['sec2_button_show'] ?? (!empty($content['sec2_button_text']) || !empty($content['sec2_button_url'])));

    $oldCardsCount = old('sec2_cards_count');
    $lastConfiguredAdvantage = 0;

    foreach (range(1, 6) as $index) {
        $hasParagraph = !empty(trim((string) ($content["sec2_card{$index}_paragraph"] ?? '')));
        $hasIcon = !empty($content["sec2_card{$index}_icon"] ?? null);

        if ($hasParagraph || $hasIcon) {
            $lastConfiguredAdvantage = $index;
        }
    }

    $initialCardsCount = $oldCardsCount !== null
        ? max(1, min(6, (int) $oldCardsCount))
        : max(1, $lastConfiguredAdvantage);

    $storedCarouselImages = [];

    foreach (($content['carousel_images'] ?? []) as $imagePath) {
        if (is_string($imagePath) && $imagePath !== '') {
            $storedCarouselImages[] = $imagePath;
        }
    }

    $carouselItems = [];
    $oldCarouselSlots = old('carousel_slots');
    $oldCarouselExistingImages = old('carousel_existing_images');

    if (is_array($oldCarouselSlots)) {
        foreach ($oldCarouselSlots as $slot) {
            $slotKey = (string) $slot;

            if ($slotKey === '') {
                continue;
            }

            $carouselItems[$slotKey] = is_array($oldCarouselExistingImages) ? ($oldCarouselExistingImages[$slotKey] ?? null) : null;
        }
    } else {
        foreach ($storedCarouselImages as $index => $imagePath) {
            $carouselItems[(string) $index] = $imagePath;
        }
    }

    $carouselItems = is_array($carouselItems) ? $carouselItems : [];
    $carouselItemsSafe = $carouselItems;
    $carouselNextIndex = empty($carouselItemsSafe)
        ? 0
        : (max(array_map('intval', array_keys($carouselItemsSafe))) + 1);
@endphp

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">1. Datos básicos</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $sector->title) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $sector->slug) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Imagen de fondo para menú</label>
            <input type="file" name="menu_background_image" class="form-control">
            @if($sector->menu_background_image)
                <img src="{{ asset('storage/' . $sector->menu_background_image) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_public" id="is_public" value="1" {{ old('is_public', $sector->is_public ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_public">Visible al público</label>
            </div>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="show_carousel" id="show_carousel" value="1" {{ old('show_carousel', $sector->show_carousel ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="show_carousel">Mostrar carrusel</label>
            </div>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">2. Carrusel de empresas</h4>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4 mb-6">
            <div>
                <h5 class="mb-1">Imágenes del carrusel por sector</h5>
                <p class="text-muted mb-0">
                    Agrega o elimina logos para este sector. Solo se publican las imágenes visibles al guardar.
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge badge-light-primary fs-7 fw-semibold px-4 py-3" data-sector-carousel-counter>
                    {{ collect($carouselItemsSafe)->count() }} imágenes
                </span>
                <button type="button" class="btn btn-primary btn-sm" data-sector-carousel-add>
                    Agregar imagen
                </button>
            </div>
        </div>

        <div class="sector-carousel-manager" data-sector-carousel-manager data-next-index="{{ $carouselNextIndex }}" data-max-items="12">
            <div class="alert alert-light-info d-flex align-items-start gap-3 mb-6">
                <i class="ki-outline ki-information-4 fs-2 text-info mt-1"></i>
                <div class="text-gray-700">
                    Puedes dejar el carrusel vacío o cargar hasta 12 imágenes por sector.
                </div>
            </div>

            <div class="row g-4" data-sector-carousel-list>
                @foreach($carouselItemsSafe as $slot => $imagePath)
                    <div class="col-xl-3 col-md-4 col-sm-6" data-sector-carousel-card data-slot-index="{{ $slot }}">
                        <div class="card shadow-sm border h-100">
                            <div class="card-header min-h-auto py-4 border-0">
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div>
                                        <span class="badge badge-light-primary mb-2">Imagen</span>
                                        <h5 class="mb-0">Slot {{ (int) $slot + 1 }}</h5>
                                    </div>
                                    <button type="button" class="btn btn-icon btn-sm btn-light-danger" data-sector-carousel-remove>
                                        <i class="ki-outline ki-trash fs-2"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <input type="hidden" name="carousel_slots[]" value="{{ $slot }}">
                                <input type="hidden" name="carousel_existing_images[{{ $slot }}]" value="{{ $imagePath ?? '' }}">

                                <label class="form-label">Logo</label>
                                <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded border js-item-image-preview" style="height:120px;">
                                        @if(!empty($imagePath))
                                            <img src="{{ asset('storage/' . $imagePath) }}" class="w-100 h-100 rounded border" style="object-fit:contain;" alt="">
                                        @else
                                            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                                <i class="ki-outline ki-picture fs-2 mb-2"></i>
                                                <span class="fs-8">Seleccionar imagen</span>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="file" name="carousel_images[{{ $slot }}]" class="d-none js-item-image-input" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <template data-sector-carousel-template>
                <div class="col-xl-3 col-md-4 col-sm-6" data-sector-carousel-card data-slot-index="__INDEX__">
                    <div class="card shadow-sm border h-100">
                        <div class="card-header min-h-auto py-4 border-0">
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <div>
                                    <span class="badge badge-light-primary mb-2">Imagen</span>
                                    <h5 class="mb-0">Slot __NUMBER__</h5>
                                </div>
                                <button type="button" class="btn btn-icon btn-sm btn-light-danger" data-sector-carousel-remove>
                                    <i class="ki-outline ki-trash fs-2"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <input type="hidden" name="carousel_slots[]" value="__INDEX__">
                            <input type="hidden" name="carousel_existing_images[__INDEX__]" value="">

                            <label class="form-label">Logo</label>
                            <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">
                                <div class="bg-light d-flex flex-column align-items-center justify-content-center rounded border js-item-image-preview text-muted" style="height:120px;">
                                    <i class="ki-outline ki-picture fs-2 mb-2"></i>
                                    <span class="fs-8">Seleccionar imagen</span>
                                </div>
                                <input type="file" name="carousel_images[__INDEX__]" class="d-none js-item-image-input" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">3. Sección Hero</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-4">
            <label class="form-label">Texto superior</label>
            <input type="text" name="hero_top_text" class="form-control"
                value="{{ old('hero_top_text', $content['hero_top_text'] ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Título</label>
            <input type="text" name="hero_title" class="form-control"
                value="{{ old('hero_title', $content['hero_title'] ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Imagen principal</label>
            <input type="file" name="hero_image" class="form-control">
            @if(!empty($content['hero_image']))
                <img src="{{ asset('storage/' . $content['hero_image']) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-12">
            <label class="form-label">Párrafo</label>
            <textarea name="hero_paragraph" class="form-control"
                rows="3">{{ old('hero_paragraph', $content['hero_paragraph'] ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">4. Segunda sección (Discover)</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-4">
            <label class="form-label">Imagen logo</label>
            <input type="file" name="discover_logo_image" class="form-control">
            @if(!empty($content['discover_logo_image']))
                <img src="{{ asset('storage/' . $content['discover_logo_image']) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">Título</label>
            <input type="text" name="discover_title" class="form-control"
                value="{{ old('discover_title', $content['discover_title'] ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Título resaltado</label>
            <input type="text" name="discover_title_span" class="form-control"
                value="{{ old('discover_title_span', $content['discover_title_span'] ?? '') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Párrafo</label>
            <textarea name="discover_paragraph" class="form-control"
                rows="4">{{ old('discover_paragraph', $content['discover_paragraph'] ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header border-0 pt-6">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4 w-100">
            <div>
                <h4 class="mb-1">5. Tercera sección (Cards + botón)</h4>
                <p class="text-muted mb-0">
                    Administra de forma visual entre 1 y 6 ventajas competitivas sin afectar el frontend.
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge badge-light-primary fs-7 fw-semibold px-4 py-3" data-sector-advantages-counter>
                    {{ $initialCardsCount }} / 6 ventajas
                </span>
                <button type="button" class="btn btn-light-primary btn-sm" data-sector-advantages-remove>
                    Quitar
                </button>
                <button type="button" class="btn btn-primary btn-sm" data-sector-advantages-add>
                    Agregar
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="sector-advantages-manager" data-sector-advantages-manager data-min-items="1" data-max-items="6">
            <input type="hidden" name="sec2_cards_count" value="{{ $initialCardsCount }}" data-sector-advantages-count-input>

            <div class="alert alert-light-info d-flex align-items-start gap-3 mb-6">
                <i class="ki-outline ki-information-4 fs-2 text-info mt-1"></i>
                <div class="text-gray-700">
                    Usa <strong>Agregar</strong> y <strong>Quitar</strong> para controlar cuántas ventajas se muestran.
                    Los bloques ocultos no se publican al guardar.
                </div>
            </div>

            <div class="row g-4">
                @for($i = 1; $i <= 6; $i++)
                    @php($hasIcon = !empty($content["sec2_card{$i}_icon"] ?? null))
                    @php($cardVisible = $i <= $initialCardsCount)
                    <div class="col-xl-4 col-md-6" data-sector-advantage-card data-card-index="{{ $i }}"
                        @if(!$cardVisible) style="display:none;" @endif>
                        <div class="card shadow-sm border sector-advantage-card h-100">
                            <div class="card-header min-h-auto py-4 border-0">
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div>
                                        <span class="badge badge-light-primary mb-2">Ventaja {{ $i }}</span>
                                        <h5 class="mb-0">Card {{ $i }}</h5>
                                    </div>
                                    <span class="text-muted fs-8">Ícono + texto</span>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <label class="form-label">Ícono</label>
                                <div class="sector-advantage-upload mb-4">
                                    <div class="cursor-pointer js-item-image-picker sector-advantage-upload__picker"
                                        onclick="this.querySelector('input').click()">
                                        <div class="sector-advantage-upload__preview bg-light rounded border js-item-image-preview">
                                            @if($hasIcon)
                                                <img src="{{ asset('storage/' . $content["sec2_card{$i}_icon"]) }}"
                                                    class="w-100 h-100 rounded border" style="object-fit:cover;" alt="">
                                            @else
                                                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                                    <i class="ki-outline ki-picture fs-2 mb-2"></i>
                                                    <span class="fs-8">Seleccionar imagen</span>
                                                </div>
                                            @endif
                                        </div>
                                        <input type="file" name="sec2_card{{ $i }}_icon"
                                            class="d-none js-item-image-input" accept="image/*">
                                    </div>
                                </div>

                                <label class="form-label">Párrafo</label>
                                <textarea name="sec2_card{{ $i }}_paragraph" class="form-control" rows="4"
                                    placeholder="Describe la ventaja competitiva {{ $i }}">{{ old("sec2_card{$i}_paragraph", $content["sec2_card{$i}_paragraph"] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <label class="form-label">Texto botón</label>
                <input type="text" name="sec2_button_text" class="form-control"
                    value="{{ old('sec2_button_text', $content['sec2_button_text'] ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">URL botón</label>
                <input type="text" name="sec2_button_url" class="form-control"
                    value="{{ old('sec2_button_url', $content['sec2_button_url'] ?? '') }}">
            </div>
            <div class="col-12">
                <div class="form-check form-switch form-check-custom form-check-solid">
                    <input class="form-check-input" type="checkbox" name="sec2_button_show" id="sec2_button_show" value="1"
                        {{ $buttonVisible ? 'checked' : '' }}>
                    <label class="form-check-label" for="sec2_button_show">Mostrar botón</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">6. Cuarta sección (Connectivity)</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-4">
            <label class="form-label">Imagen de fondo</label>
            <input type="file" name="connectivity_bg_image" class="form-control">
            @if(!empty($content['connectivity_bg_image']))
                <img src="{{ asset('storage/' . $content['connectivity_bg_image']) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">Título</label>
            <input type="text" name="sec3_title" class="form-control"
                value="{{ old('sec3_title', $content['sec3_title'] ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Párrafo</label>
            <textarea name="sec3_paragraph" class="form-control"
                rows="3">{{ old('sec3_paragraph', $content['sec3_paragraph'] ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">7. Quinta sección (3 cards)</h4>
    </div>
    <div class="card-body row g-4">
        @for($i = 1; $i <= 3; $i++)
            <div class="col-md-4">
                <label class="form-label">Card {{ $i }} Título</label>
                <input type="text" name="sec4_card{{ $i }}_title" class="form-control mb-2"
                    value="{{ old("sec4_card{$i}_title", $content["sec4_card{$i}_title"] ?? '') }}">
                <label class="form-label">Card {{ $i }} Subtítulo</label>
                <input type="text" name="sec4_card{{ $i }}_subtitle" class="form-control mb-2"
                    value="{{ old("sec4_card{$i}_subtitle", $content["sec4_card{$i}_subtitle"] ?? '') }}">
                <label class="form-label">Card {{ $i }} Texto</label>
                <textarea name="sec4_card{{ $i }}_text" class="form-control"
                    rows="3">{{ old("sec4_card{$i}_text", $content["sec4_card{$i}_text"] ?? '') }}</textarea>
            </div>
        @endfor
    </div>
</div>

<div class="text-end">
    <button class="btn btn-primary">Guardar</button>
</div>
