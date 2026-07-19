<?php

namespace App\Http\Controllers;

use App\Models\Beneficio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Administra los beneficios mostrados en la portada.
 */
class BeneficioController extends Controller
{
    /**
     * Muestra el formulario de beneficios y asegura registros mínimos.
     */
    public function edit(): View
    {
        $beneficios = Beneficio::orderBy('orden')->get();

        if ($beneficios->count() < 5) {
            for ($i = $beneficios->count(); $i < 5; $i++) {
                Beneficio::create([
                    'titulo' => '',
                    'descripcion' => '',
                    'orden' => $i
                ]);
            }

            $beneficios = Beneficio::orderBy('orden')->get();
        }

        return view('admin.beneficios.edit', compact('beneficios'));
    }

    /**
     * Actualiza los beneficios existentes.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        foreach ($request->titulo as $i => $titulo) {

            $beneficio = Beneficio::find($request->id[$i]);

            if (
                isset($request->imagen[$i]) &&
                $request->imagen[$i] instanceof UploadedFile
            ) {
                $beneficio->imagen = $request->imagen[$i]->store('beneficios', 'public');
            }

            $beneficio->update([
                'titulo' => $titulo,
                'descripcion' => $request->descripcion[$i] ?? '',
                'orden' => $i
            ]);
        }

        return back()->with('ok', 'Beneficios actualizados');
    }
}
