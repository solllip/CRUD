<?php

namespace App\Http\Controllers;

use App\Models\OfertaIndustrialItem;
use App\Models\OfertaIndustrialSection;
use App\Support\OfertaIndustrialDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class OfertaIndustrialController extends Controller
{
    public function index(): View
    {
        $sections = $this->sections();

        return view('oferta-industrial', compact('sections'));
    }

    public function edit(): View
    {
        $sections = $this->sections();

        return view('admin.oferta-industrial.edit', compact('sections'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sections' => ['nullable', 'array'],
            'sections.*.titulo' => ['nullable', 'string', 'max:255'],
            'sections.*.titulo_resaltado' => ['nullable', 'string', 'max:255'],
            'sections.*.subtitulo' => ['nullable', 'string'],
            'sections.*.descripcion' => ['nullable', 'string'],
            'sections.*.boton_primario_texto' => ['nullable', 'string', 'max:255'],
            'sections.*.boton_primario_url' => ['nullable', 'string', 'max:255'],
            'sections.*.boton_secundario_texto' => ['nullable', 'string', 'max:255'],
            'sections.*.boton_secundario_url' => ['nullable', 'string', 'max:255'],
            'section_images' => ['nullable', 'array'],
            'section_images.*' => ['nullable', 'image', 'max:4096'],
            'items' => ['nullable', 'array'],
            'items.*.id' => ['nullable', 'array'],
            'items.*.id.*' => ['nullable', 'integer'],
            'items.*.valor' => ['nullable', 'array'],
            'items.*.valor.*' => ['nullable', 'string', 'max:255'],
            'items.*.titulo' => ['nullable', 'array'],
            'items.*.titulo.*' => ['nullable', 'string', 'max:255'],
            'items.*.descripcion' => ['nullable', 'array'],
            'items.*.descripcion.*' => ['nullable', 'string'],
            'items.*.icono' => ['nullable', 'array'],
            'items.*.icono.*' => ['nullable', 'string', 'max:255'],
            'items.*.categoria' => ['nullable', 'array'],
            'items.*.categoria.*' => ['nullable', 'string', 'max:255'],
            'items.*.boton_texto' => ['nullable', 'array'],
            'items.*.boton_texto.*' => ['nullable', 'string', 'max:255'],
            'items.*.boton_url' => ['nullable', 'array'],
            'items.*.boton_url.*' => ['nullable', 'string', 'max:255'],
            'items.*.columnas' => ['nullable', 'array'],
            'items.*.columnas.*' => ['nullable', 'integer', 'min:1', 'max:2'],
        ]);

        $this->ensureDefaults();

        foreach (($data['sections'] ?? []) as $clave => $sectionData) {
            $section = OfertaIndustrialSection::where('clave', $clave)->first();

            if (!$section) {
                continue;
            }

            $image = $request->file("section_images.$clave");

            if ($image instanceof UploadedFile) {
                $sectionData['imagen'] = $image->store('oferta-industrial', 'public');
            }

            $section->update($sectionData);
        }

        foreach (($data['items'] ?? []) as $clave => $itemsData) {
            $section = OfertaIndustrialSection::where('clave', $clave)->first();

            if (!$section) {
                continue;
            }

            $idsActuales = [];
            $total = max(array_map('count', array_filter($itemsData, 'is_array')) ?: [0]);

            for ($i = 0; $i < $total; $i++) {
                $payload = [
                    'valor' => trim((string) ($itemsData['valor'][$i] ?? '')),
                    'titulo' => trim((string) ($itemsData['titulo'][$i] ?? '')),
                    'descripcion' => trim((string) ($itemsData['descripcion'][$i] ?? '')),
                    'icono' => trim((string) ($itemsData['icono'][$i] ?? '')),
                    'categoria' => trim((string) ($itemsData['categoria'][$i] ?? '')),
                    'boton_texto' => trim((string) ($itemsData['boton_texto'][$i] ?? '')),
                    'boton_url' => trim((string) ($itemsData['boton_url'][$i] ?? '')),
                    'columnas' => (int) ($itemsData['columnas'][$i] ?? 1),
                    'orden' => ($i + 1) * 10,
                ];

                $vacio = $payload['valor'] === ''
                    && $payload['titulo'] === ''
                    && $payload['descripcion'] === ''
                    && $payload['boton_texto'] === '';

                if ($vacio) {
                    continue;
                }

                $id = $itemsData['id'][$i] ?? null;
                $item = $id ? $section->items()->whereKey($id)->first() : new OfertaIndustrialItem();

                if (!$item) {
                    continue;
                }

                $payload['oferta_industrial_section_id'] = $section->id;
                $item->fill($payload)->save();
                $idsActuales[] = $item->id;
            }

            $section->items()->whereNotIn('id', $idsActuales)->delete();
        }

        return back()->with('ok', 'Oferta industrial actualizada correctamente');
    }

    private function sections()
    {
        $this->ensureDefaults();

        return OfertaIndustrialSection::with('items')
            ->orderBy('orden')
            ->get()
            ->keyBy('clave');
    }

    private function ensureDefaults(): void
    {
        foreach (OfertaIndustrialDefaults::sections() as $clave => $sectionData) {
            $items = $sectionData['items'] ?? [];
            unset($sectionData['items']);

            $section = OfertaIndustrialSection::firstOrCreate(
                ['clave' => $clave],
                $sectionData
            );

            if (!$section->wasRecentlyCreated) {
                continue;
            }

            foreach ($items as $itemData) {
                $section->items()->create($itemData);
            }
        }
    }
}
