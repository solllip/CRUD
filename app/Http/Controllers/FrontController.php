<?php

namespace App\Http\Controllers;

use App\Models\BannerInicio;
use App\Models\Beneficio;
use App\Models\Bloque;
use App\Models\Conectividad;
use App\Models\HeroInicio;
use App\Models\HomeCompanyLogo;
use App\Models\HomeCompanySection;
use App\Models\HomeCompanySlide;
use App\Models\Indicador;
use App\Models\IndicadorTimeline;
use Illuminate\Contracts\View\View;

/**
 * Construye los datos de la página principal pública.
 */
class FrontController extends Controller
{
    /**
     * Renderiza la portada con contenido dinámico del CMS.
     */
    public function index(): View
    {
        $hero = HeroInicio::first();

        $banners = BannerInicio::orderBy('posicion')
            ->get()
            ->keyBy('posicion');

        $conectividades = Conectividad::with([
            'maritimas',
            'aereas',
            'carreteras'
        ])
        ->get()
        ->keyBy('tipo');

        $indicadores = Indicador::orderBy('orden')->get();
        $timeline = IndicadorTimeline::first();
        $beneficios = Beneficio::orderBy('orden')->get();
        $homeCompanySection = HomeCompanySection::first();
        $homeCompanyLogos = HomeCompanyLogo::orderBy('sort_order')->get();
        $homeCompanySlides = HomeCompanySlide::orderBy('sort_order')->get();
        $slugsInicio = [
            'intermodalidad',
            'conectividad-internacional',
            'contexion-tren-maya',
            'proyectos-de-infraestructura',
        ];

        $bloques = Bloque::with('items')
            ->whereIn('slug', $slugsInicio)
            ->get()
            ->keyBy('slug');

        return view('index', compact(
            'hero',
            'banners',
            'conectividades',
            'indicadores',
            'timeline',
            'beneficios',
            'bloques',
            'homeCompanySection',
            'homeCompanyLogos',
            'homeCompanySlides'
        ));
    }
}
