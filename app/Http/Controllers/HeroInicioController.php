<?php

namespace App\Http\Controllers;

use App\Models\HeroInicio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Administra el contenido principal de la sección Hero en inicio.
 */
class HeroInicioController extends Controller
{
    /**
     * Muestra el formulario de edición del Hero.
     */
    public function edit(): View
    {
        $hero = HeroInicio::first();

        return view('admin.hero.edit', compact('hero'));
    }

    /**
     * Actualiza el contenido del Hero principal.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titulo'        => 'required|string|max:255',
            'descripcion'   => 'required|string',
            'video_url'     => 'nullable|url',
            'banner_link'   => 'nullable|url',
            'banner_image'  => 'nullable|image|max:2048',
        ]);

        $hero = HeroInicio::first();

        if (!$hero) {
            $hero = new HeroInicio();
        }

        if ($request->hasFile('banner_image')) {
            $path = $request->file('banner_image')->store('hero', 'public');
            $data['banner_image'] = $path;
        }

        $data['user_id'] = auth()->id();

        $hero->updateOrCreate(['id' => $hero->id ?? null], $data);

        return back()->with('ok', 'Hero actualizado correctamente');
    }
}
