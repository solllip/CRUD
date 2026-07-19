<?php

namespace App\Http\Controllers;

use App\Models\Conectividad;
use App\Models\ConectividadAerea;
use App\Models\ConectividadCarretera;
use App\Models\ConectividadMaritima;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Administra la información de conectividad marítima, aérea y carretera.
 */
class ConectividadController extends Controller
{
    /**
     * Muestra el formulario de conectividad y asegura registros base por tipo.
     */
    public function edit(): View
    {
        $maritima = Conectividad::firstOrCreate(['tipo' => 'maritima']);
        $aerea = Conectividad::firstOrCreate(['tipo' => 'aerea']);
        $carretera = Conectividad::firstOrCreate(['tipo' => 'carretera']);

        $maritima->load('maritimas');
        $aerea->load('aereas');
        $carretera->load('carreteras');

        return view('admin.conectividad.edit', compact(
            'maritima',
            'aerea',
            'carretera'
        ));
    }

    /**
     * Actualiza tablas de conectividad y datos globales por tipo.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        $maritima = Conectividad::where('tipo', 'maritima')->first();
        $idsMaritima = [];
        if (!empty($request->linea_maritima)) {
            foreach ($request->linea_maritima as $i => $linea) {
                $id = $request->id_maritima[$i] ?? null;
                $item = $id
                    ? ConectividadMaritima::find($id)
                    : new ConectividadMaritima();

                if (!$item) {
                    $item = new ConectividadMaritima();
                }

                $item->conectividad_id = $maritima->id;
                $item->linea = $linea;
                $item->ruta = $request->ruta_maritima[$i] ?? '';
                $item->frecuencia = $request->frecuencia_maritima[$i] ?? '';
                $item->duracion = $request->duracion_maritima[$i] ?? '';
                $item->orden = $i;

                $item->save();

                $idsMaritima[] = $item->id;
            }
        }

        if (!empty($idsMaritima)) {
            $maritima->maritimas()->whereNotIn('id', $idsMaritima)->delete();
        }

        $aerea = Conectividad::where('tipo', 'aerea')->first();
        $idsAerea = [];
        if (!empty($request->mercado_aerea)) {
            foreach ($request->mercado_aerea as $i => $mercado) {
                $id = $request->id_aerea[$i] ?? null;
                $item = $id
                    ? ConectividadAerea::find($id)
                    : new ConectividadAerea();

                if (!$item) {
                    $item = new ConectividadAerea();
                }

                if (isset($request->logo_aerea[$i]) && $request->logo_aerea[$i] instanceof UploadedFile) {
                    $item->logo = $request->logo_aerea[$i]->store('aereas', 'public');
                }

                $item->conectividad_id = $aerea->id;
                $item->mercado = $mercado;
                $item->ruta = $request->ruta_aerea[$i] ?? '';
                $item->duracion = $request->duracion_aerea[$i] ?? '';
                $item->aerolinea = $request->aerolinea_aerea[$i] ?? '';
                $item->orden = $i;

                $item->save();

                $idsAerea[] = $item->id;
            }
        }

        if (!empty($idsAerea)) {
            $aerea->aereas()->whereNotIn('id', $idsAerea)->delete();
        }

        $carretera = Conectividad::where('tipo', 'carretera')->first();
        $idsCarretera = [];
        if (!empty($request->empresa_carretera)) {
            foreach ($request->empresa_carretera as $i => $empresa) {
                $id = $request->id_carretera[$i] ?? null;
                $item = $id
                    ? ConectividadCarretera::find($id)
                    : new ConectividadCarretera();

                if (!$item) {
                    $item = new ConectividadCarretera();
                }

                $item->conectividad_id = $carretera->id;
                $item->empresa = $empresa;
                $item->color = $request->color_carretera[$i] ?? '#000000';
                $item->orden = $i;

                $item->save();

                $idsCarretera[] = $item->id;
            }
        }

        if (!empty($idsCarretera)) {
            $carretera->carreteras()->whereNotIn('id', $idsCarretera)->delete();
        }

        $dataMaritima = array_filter([
            'titulo' => $request->titulo_maritima,
            'descripcion' => $request->descripcion_maritima,
        ]);

        if ($request->hasFile('imagen_maritima')) {
            $dataMaritima['imagen'] = $request->file('imagen_maritima')->store('conectividad', 'public');
        }
        $maritima->update($dataMaritima);

        $dataAerea = array_filter([
            'titulo' => $request->titulo_aerea,
            'descripcion' => $request->descripcion_aerea,
        ]);

        if ($request->hasFile('imagen_aerea')) {
            $dataAerea['imagen'] = $request->file('imagen_aerea')->store('conectividad', 'public');
        }
        $aerea->update($dataAerea);

        $dataCarretera = array_filter([
            'titulo' => $request->titulo_carretera,
            'descripcion' => $request->descripcion_carretera,
        ]);

        if ($request->hasFile('imagen_carretera')) {
            $dataCarretera['imagen'] = $request->file('imagen_carretera')->store('conectividad', 'public');
        }
        $carretera->update($dataCarretera);

        return back()->with('ok', 'Datos actualizados correctamente');
    }

    /**
     * Actualiza el orden de elementos de una tabla de conectividad.
     *
     * @param Request $request Tipo y orden de los elementos.
     */
    public function orden(Request $request): JsonResponse
    {
        $tipo = $request->tipo;
        $orden = $request->orden;

        switch ($tipo) {

            case 'maritima':
                $model = ConectividadMaritima::class;
                break;

            case 'aerea':
                $model = ConectividadAerea::class;
                break;

            case 'carretera':
                $model = ConectividadCarretera::class;
                break;

            default:
                return response()->json(['error' => 'Tipo inválido'], 400);
        }

        foreach ($orden as $item) {
            $model::where('id', $item['id'])
                ->update(['orden' => $item['orden']]);
        }

        return response()->json(['ok' => true]);
    }
}
