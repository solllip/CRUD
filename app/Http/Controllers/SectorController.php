<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Gestiona la administración de sectores en el panel.
 */
class SectorController extends Controller
{
    private const TEXT_FIELDS = [
        'hero_top_text',
        'hero_title',
        'hero_paragraph',
        'discover_title',
        'discover_title_span',
        'discover_paragraph',
        'sec2_card1_paragraph',
        'sec2_card2_paragraph',
        'sec2_card3_paragraph',
        'sec2_card4_paragraph',
        'sec2_card5_paragraph',
        'sec2_card6_paragraph',
        'sec2_button_text',
        'sec2_button_url',
        'sec3_title',
        'sec3_paragraph',
        'sec4_card1_title',
        'sec4_card1_subtitle',
        'sec4_card1_text',
        'sec4_card2_title',
        'sec4_card2_subtitle',
        'sec4_card2_text',
        'sec4_card3_title',
        'sec4_card3_subtitle',
        'sec4_card3_text',
    ];

    private const IMAGE_FIELDS = [
        'hero_image',
        'discover_logo_image',
        'sec2_card1_icon',
        'sec2_card2_icon',
        'sec2_card3_icon',
        'sec2_card4_icon',
        'sec2_card5_icon',
        'sec2_card6_icon',
        'connectivity_bg_image',
    ];

    private const CAROUSEL_MAX_ITEMS = 12;

    /**
     * Lista los sectores registrados.
     */
    public function index(): View
    {
        $sectors = Sector::latest()->get();
        return view('admin.sectores.index', compact('sectors'));
    }

    /**
     * Muestra el formulario de creación de un sector.
     */
    public function create(): View
    {
        return view('admin.sectores.create', ['sector' => new Sector()]);
    }

    /**
     * Crea un nuevo sector.
     *
     * @param Request $request Datos del formulario.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRequest($request);
        $sector = Sector::create($data);
        $this->syncContent($request, $sector);
        return redirect()->route('sectores.index')->with('ok', 'Sector creado');
    }

    /**
     * Muestra el formulario de edición de un sector.
     *
     * @param Sector $sector Sector a editar.
     */
    public function edit(Sector $sector): View
    {
        return view('admin.sectores.edit', compact('sector'));
    }

    /**
     * Actualiza un sector existente.
     *
     * @param Request $request Datos del formulario.
     * @param Sector $sector Sector a actualizar.
     */
    public function update(Request $request, Sector $sector): RedirectResponse
    {
        $data = $this->validateRequest($request, $sector);
        $sector->update($data);
        $this->syncContent($request, $sector);
        return back()->with('ok', 'Sector actualizado');
    }

    /**
     * Elimina un sector.
     *
     * @param Sector $sector Sector a eliminar.
     */
    public function destroy(Sector $sector): RedirectResponse
    {
        $sector->delete();
        return back()->with('ok', 'Sector eliminado');
    }

    /**
     * Valida y normaliza los datos base de sector.
     *
     * @param Request $request Datos del formulario.
     * @param Sector|null $sector Sector existente cuando aplica.
     * @return array<string, mixed>
     */
    private function validateRequest(Request $request, ?Sector $sector = null): array
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title')) ?: 'sector-'.Str::lower(Str::random(8));
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'menu_background_image' => ['nullable', 'image', 'max:4096'],
            'is_public' => ['nullable', 'boolean'],
            'show_carousel' => ['nullable', 'boolean'],
            'sec2_cards_count' => ['nullable', 'integer', 'min:1', 'max:6'],
            'sec2_button_show' => ['nullable', 'boolean'],
            'carousel_slots' => ['nullable', 'array', 'max:'.self::CAROUSEL_MAX_ITEMS],
            'carousel_slots.*' => ['nullable', 'integer', 'min:0'],
            'carousel_existing_images' => ['nullable', 'array'],
            'carousel_existing_images.*' => ['nullable', 'string'],
            'carousel_images' => ['nullable', 'array'],
            'carousel_images.*' => ['nullable', 'image', 'max:4096'],
            ...collect(self::TEXT_FIELDS)->mapWithKeys(fn ($field) => [$field => ['nullable', 'string']])->all(),
            ...collect(self::IMAGE_FIELDS)->mapWithKeys(fn ($field) => [$field => ['nullable', 'image', 'max:4096']])->all(),
        ]);

        validator(
            ['slug' => $slug],
            ['slug' => [Rule::unique('sectors', 'slug')->ignore($sector?->id)]]
        )->validate();

        $validated['slug'] = $slug;
        $validated['is_public'] = $request->boolean('is_public');
        $validated['show_carousel'] = $request->boolean('show_carousel');
        unset($validated['content']);
        foreach (self::TEXT_FIELDS as $field) {
            unset($validated[$field]);
        }
        foreach (self::IMAGE_FIELDS as $field) {
            unset($validated[$field]);
        }
        unset($validated['sec2_cards_count']);
        unset($validated['sec2_button_show']);
        unset($validated['carousel_slots']);
        unset($validated['carousel_existing_images']);
        unset($validated['carousel_images']);

        if ($request->hasFile('menu_background_image')) {
            $validated['menu_background_image'] = $request->file('menu_background_image')->store('sectores', 'public');
        }

        return $validated;
    }

    /**
     * Sincroniza el contenido dinámico de textos e imágenes del sector.
     *
     * @param Request $request Datos del formulario.
     * @param Sector $sector Sector a sincronizar.
     */
    private function syncContent(Request $request, Sector $sector): void
    {
        $content = $sector->content ?? [];
        $activeCardsCount = max(1, min(6, (int) $request->input('sec2_cards_count', 1)));

        foreach (self::TEXT_FIELDS as $field) {
            $content[$field] = $request->input($field, '');
        }

        // Permite controlar si el CTA de la sección de ventajas competitivas
        // se renderiza o permanece oculto en la vista pública.
        $content['sec2_button_show'] = $request->boolean('sec2_button_show');

        foreach (self::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {
                $content[$field] = $request->file($field)->store('sectores', 'public');
            }
        }

        // Las tarjetas ocultas por el administrador se limpian para que el front
        // siga renderizando únicamente las ventajas activas.
        if ($activeCardsCount < 6) {
            foreach (range($activeCardsCount + 1, 6) as $cardIndex) {
                $content["sec2_card{$cardIndex}_paragraph"] = '';
                $content["sec2_card{$cardIndex}_icon"] = null;
            }
        }

        $content['carousel_images'] = $this->syncCarouselImages(
            $request,
            collect($content['carousel_images'] ?? [])
                ->filter(fn ($path) => is_string($path) && $path !== '')
                ->values()
                ->all()
        );

        $sector->update(['content' => $content]);
    }

    /**
     * Sincroniza la galería del carrusel por sector.
     *
     * @param Request $request Datos del formulario.
     * @param array<int, string> $currentImages Imágenes persistidas previamente.
     * @return array<int, string>
     */
    private function syncCarouselImages(Request $request, array $currentImages): array
    {
        $slots = collect($request->input('carousel_slots', []))
            ->map(fn ($slot) => (string) $slot)
            ->filter(fn ($slot) => $slot !== '')
            ->unique()
            ->take(self::CAROUSEL_MAX_ITEMS)
            ->values();

        $existingImages = collect($request->input('carousel_existing_images', []))
            ->mapWithKeys(fn ($path, $slot) => [(string) $slot => is_string($path) ? $path : null]);

        $uploadedImages = collect($request->file('carousel_images', []));
        $carouselImages = [];

        foreach ($slots as $slot) {
            $uploadedImage = $uploadedImages->get($slot);
            $existingImage = $existingImages->get($slot);

            if ($uploadedImage !== null) {
                $carouselImages[] = $uploadedImage->store('sectores', 'public');
                continue;
            }

            if (is_string($existingImage) && $existingImage !== '') {
                $carouselImages[] = $existingImage;
            }
        }

        $removedImages = array_values(array_diff($currentImages, $carouselImages));

        if ($removedImages !== []) {
            Storage::disk('public')->delete($removedImages);
        }

        return array_values(array_unique($carouselImages));
    }
}
