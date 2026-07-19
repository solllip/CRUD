<?php

namespace App\Http\Controllers;

use App\Models\Bloque;
use App\Models\BloqueItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class IncentivoController extends Controller
{
    private const BLOQUES = [
        'incentivos-talento' => [
            'titulo' => 'Atracción y desarrollo de talento',
            'items' => [
                'Reclutamiento y vinculación de talento',
                'Programas de capacitación subsidiados',
                'Apoyo de contratación masiva',
            ],
        ],
        'incentivos-puesta-en-marcha' => [
            'titulo' => 'Puesta en marcha de proyectos de inversión',
            'items' => [
                'Coordinación interinstitucional',
                'Asistencia en la selección de sitio',
            ],
        ],
    ];

    public function index(): View
    {
        $incentivoBloques = $this->bloques();

        return view('incentivos', compact('incentivoBloques'));
    }

    public function edit(): View
    {
        $incentivoBloques = $this->bloques();

        return view('admin.incentivos.edit', compact('incentivoBloques'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bloques' => ['nullable', 'array'],
            'bloques.*' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
            'items.*.id' => ['nullable', 'array'],
            'items.*.id.*' => ['nullable', 'integer'],
            'items.*.titulo' => ['nullable', 'array'],
            'items.*.titulo.*' => ['nullable', 'string', 'max:255'],
            'items.*.descripcion' => ['nullable', 'array'],
            'items.*.descripcion.*' => ['nullable', 'string'],
            'items.*.imagen' => ['nullable', 'array'],
            'items.*.imagen.*' => ['nullable', 'image', 'max:4096'],
        ]);

        foreach (($data['bloques'] ?? []) as $slug) {
            if (!isset(self::BLOQUES[$slug])) {
                continue;
            }

            $bloque = Bloque::where('slug', $slug)->first();

            if (!$bloque) {
                continue;
            }

            $idsActuales = [];
            $itemsData = $data['items'][$slug] ?? [];
            $titulos = $itemsData['titulo'] ?? [];
            $descripciones = $itemsData['descripcion'] ?? [];
            $ids = $itemsData['id'] ?? [];

            foreach ($titulos as $i => $titulo) {
                $titulo = trim((string) $titulo);
                $descripcion = trim((string) ($descripciones[$i] ?? ''));
                $id = $ids[$i] ?? null;
                $imagenNueva = $request->file("items.$slug.imagen.$i");
                $item = $id ? $bloque->items()->whereKey($id)->first() : new BloqueItem();

                if (!$item) {
                    continue;
                }

                $tieneImagen = !empty($item->imagen);
                $vacio = $titulo === '' && $descripcion === '' && !$imagenNueva && !$tieneImagen;

                if ($vacio) {
                    continue;
                }

                if ($imagenNueva instanceof UploadedFile) {
                    $item->imagen = $imagenNueva->store('incentivos', 'public');
                }

                $item->bloque_id = $bloque->id;
                $item->titulo = $titulo;
                $item->descripcion = $descripcion;
                $item->orden = $i;
                $item->save();

                $idsActuales[] = $item->id;
            }

            $bloque->items()->whereNotIn('id', $idsActuales)->delete();
        }

        return back()->with('ok', 'Incentivos actualizados correctamente');
    }

    private function bloques()
    {
        $this->ensureDefaults();

        return Bloque::with('items')
            ->whereIn('slug', array_keys(self::BLOQUES))
            ->get()
            ->keyBy('slug');
    }

    private function ensureDefaults(): void
    {
        foreach (self::BLOQUES as $slug => $config) {
            $bloque = Bloque::firstOrCreate(
                ['slug' => $slug],
                ['titulo' => $config['titulo']]
            );

            if (!$bloque->wasRecentlyCreated) {
                continue;
            }

            foreach ($config['items'] as $orden => $titulo) {
                $bloque->items()->create([
                    'titulo' => $titulo,
                    'descripcion' => '',
                    'imagen' => null,
                    'orden' => $orden,
                ]);
            }
        }
    }
}
