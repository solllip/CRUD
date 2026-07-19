<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use Illuminate\Contracts\View\View;

/**
 * Entrega vistas públicas para el catálogo de sectores.
 */
class SectorFrontController extends Controller
{
    /**
     * Lista los sectores públicos disponibles.
     */
    public function index(): View
    {
        $sectors = Sector::where('is_public', true)->orderBy('title')->get();
        return view('sectores.index', compact('sectors'));
    }

    /**
     * Muestra el detalle público de un sector por su slug.
     *
     * @param string $slug Identificador amigable del sector.
     */
    public function show(string $slug): View
    {
        $sector = Sector::where('slug', $slug)->where('is_public', true)->firstOrFail();
        return view('agroindustrias', ['sector' => $sector, 'content' => $sector->content ?? []]);
    }
}
