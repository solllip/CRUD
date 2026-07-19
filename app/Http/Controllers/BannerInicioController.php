<?php

namespace App\Http\Controllers;

use App\Models\BannerInicio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Administra los banners del inicio.
 */
class BannerInicioController extends Controller
{
    /**
     * Muestra el formulario de edición y asegura banners base por posición.
     */
    public function edit(): View
    {
        for ($i = 1; $i <= 3; $i++) {
            BannerInicio::firstOrCreate(['posicion' => $i]);
        }

        $banners = BannerInicio::orderBy('posicion')->get();

        return view('admin.banner.edit', compact('banners'));
    }

    /**
     * Actualiza los banners del inicio.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'banners' => 'required|array',
            'banners.*.imagen' => 'nullable|image|max:4096',
            'banners.*.link' => 'nullable|string|max:2048',
            'banners.*.titulo' => 'nullable|string|max:255',
            'banners.*.descripcion' => 'nullable|string',
            'banners.*.texto_boton' => 'nullable|string|max:255',
            'banners.*.color_fondo' => ['nullable', 'regex:/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/'],
        ]);

        foreach ($data['banners'] as $id => $bannerData) {

            $banner = BannerInicio::find($id);

            if (!$banner) {
                continue;
            }

            if ($request->hasFile("banners.$id.imagen")) {
                $path = $request->file("banners.$id.imagen")->store('banners', 'public');
                $banner->imagen = $path;
            }

            $banner->link = $bannerData['link'] ?? null;
            $banner->titulo = $bannerData['titulo'] ?? null;
            $banner->descripcion = $bannerData['descripcion'] ?? null;
            $banner->texto_boton = $bannerData['texto_boton'] ?? null;
            $banner->color_fondo = $bannerData['color_fondo'] ?? null;
            $banner->user_id = auth()->id();

            $banner->save();
        }

        return back()->with('ok', 'Banners actualizados correctamente');
    }
}
