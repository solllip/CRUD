<?php

namespace App\Http\Controllers;

use App\Models\Bloque;
use App\Models\BloqueItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Gestiona bloques de contenido dinámico y sus ítems.
 */
class BloqueController extends Controller
{
    /**
     * Muestra el formulario de edición de un bloque por slug.
     *
     * @param string $slug Identificador del bloque.
     */
    public function edit(string $slug): View
    {
        $bloque = Bloque::firstOrCreate(
            ['slug' => $slug],
            ['titulo' => ucfirst(str_replace('-', ' ', $slug))]
        );

        $bloque->load('items');

        return view('admin.bloques.edit', compact('bloque'));
    }

    /**
     * Actualiza el bloque y sincroniza sus ítems.
     *
     * @param Request $request Datos del formulario.
     * @param string $slug Identificador del bloque.
     */
    public function update(Request $request, string $slug): RedirectResponse
    {
        $bloque = Bloque::where('slug', $slug)->firstOrFail();

        $request->validate([
            'id_item' => 'nullable|array',
            'id_item.*' => 'nullable|integer',
            'titulo_item' => 'nullable|array',
            'titulo_item.*' => 'nullable|string|max:255',
            'descripcion_item' => 'nullable|array',
            'descripcion_item.*' => 'nullable|string',
            'imagen_item' => 'nullable|array',
            'imagen_item.*' => 'nullable|image|max:4096',
        ]);

        $idsActuales = [];
        $titulos = $request->input('titulo_item', []);
        $descripciones = $request->input('descripcion_item', []);
        $ids = $request->input('id_item', []);

        if (!empty($titulos)) {
            foreach ($titulos as $i => $titulo) {
                $titulo = trim((string) $titulo);
                $descripcion = trim((string) ($descripciones[$i] ?? ''));
                $id = $ids[$i] ?? null;
                $imagenNueva = $request->file("imagen_item.$i");

                if ($id) {
                    $item = $bloque->items()->whereKey($id)->first();
                } else {
                    $item = null;
                }

                if (!$item && $id) {
                    continue;
                }
                if (!$item) {
                    $item = new BloqueItem();
                }

                $tieneImagen = !empty($item->imagen);
                $vacio = $titulo === '' && $descripcion === '' && !$imagenNueva && !$tieneImagen;
                if ($vacio) {
                    continue;
                }

                if ($imagenNueva instanceof UploadedFile) {
                    $item->imagen = $imagenNueva->store('bloques', 'public');
                }

                $item->bloque_id = $bloque->id;
                $item->titulo = $titulo;
                $item->descripcion = $descripcion;
                $item->orden = $i;

                $item->save();

                $idsActuales[] = $item->id;
            }
        }

        $bloque->items()->whereNotIn('id', $idsActuales)->delete();

        return back()->with('ok', 'Bloque actualizado correctamente');
    }
}
