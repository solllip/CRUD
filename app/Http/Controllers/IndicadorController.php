<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use App\Models\IndicadorTimeline;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Administra los indicadores y su línea de tiempo.
 */
class IndicadorController extends Controller
{
    /**
     * Muestra el formulario de indicadores y asegura registros mínimos.
     */
    public function edit(): View
    {
        $indicadores = Indicador::orderBy('orden')->get();

        if ($indicadores->count() < 5) {
            for ($i = $indicadores->count(); $i < 5; $i++) {
                Indicador::create([
                    'prefijo' => '+',
                    'numero' => 0,
                    'titulo' => '',
                    'orden' => $i
                ]);
            }
            $indicadores = Indicador::orderBy('orden')->get();
        }

        $timeline = IndicadorTimeline::firstOrCreate([]);

        return view('admin.indicadores.edit', compact(
            'indicadores',
            'timeline'
        ));
    }

    /**
     * Actualiza indicadores y recursos gráficos de la línea de tiempo.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        foreach ($request->numero as $i => $numero) {

            $indicador = Indicador::find($request->id[$i]);

            $indicador->update([
                'prefijo' => $request->prefijo[$i],
                'numero' => $numero,
                'titulo' => $request->titulo[$i],
                'orden' => $i
            ]);
        }

        $timeline = IndicadorTimeline::first();

        if ($request->hasFile('horizontal')) {
            $timeline->imagen_horizontal = $request->file('horizontal')->store('indicadores', 'public');
        }

        if ($request->hasFile('vertical')) {
            $timeline->imagen_vertical = $request->file('vertical')->store('indicadores', 'public');
        }

        if ($request->hasFile('mobile')) {
            $timeline->imagen_mobile = $request->file('mobile')->store('indicadores', 'public');
        }

        $timeline->save();

        return back()->with('ok', 'Indicadores actualizados');
    }
}
