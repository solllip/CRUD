<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Provee búsqueda rápida de accesos dentro del panel administrativo.
 */
class SearchController extends Controller
{
    /**
     * Filtra secciones administrativas por título y palabras clave.
     *
     * @param Request $request Consulta de búsqueda.
     * @return Collection<int, array<string, mixed>>
     */
    public function search(Request $request): Collection
    {
        $q = strtolower($request->q);

        $resultados = collect([
            [
                'title' => 'Hero Inicio',
                'route' => route('hero.edit'),
                'keywords' => ['inicio', 'home', 'principal']
            ],
            [
                'title' => 'Banners',
                'route' => route('banner.edit'),
                'keywords' => ['banner inicio', 'cta']
            ],
            [
                'title' => 'Conectividad',
                'route' => route('conectividad.edit'),
                'keywords' => ['logistica', 'puertos', 'transporte', 'envios']
            ],
            [
                'title' => 'Indicadores',
                'route' => route('indicadores.edit'),
                'keywords' => ['matriculados', 'educacion superior', 'stem']
            ],
            [
                'title' => 'Beneficios',
                'route' => route('beneficios.edit'),
                'keywords' => ['seguridad y certeza', 'conexion internacional', 'talento']
            ],
            [
                'title' => 'Empresas en Inicio',
                'route' => route('home-companies.edit'),
                'keywords' => ['empresas', 'logos', 'carousel', 'carrusel']
            ],
            [
                'title' => 'Intermodalidad',
                'route' => route('bloques.edit', 'intermodalidad'),
                'keywords' => ['transporte', 'logistica', 'conexion']
            ],
            [
                'title' => 'Conectividad Internacional',
                'route' => route('bloques.edit', 'conectividad-internacional'),
                'keywords' => ['comercio exterio', 'comercio interior']
            ],
            [
                'title' => 'Tren Maya',
                'route' => route('bloques.edit', 'contexion-tren-maya'),
                'keywords' => ['tren', 'maya', 'ferrocarril']
            ],
            [
                'title' => 'Infraestructura',
                'route' => route('bloques.edit', 'proyectos-de-infraestructura'),
                'keywords' => ['corredor']
            ],
            [
                'title' => 'Sectores',
                'route' => route('sectores.index'),
                'keywords' => ['sector', 'agroindustria', 'aeroespacial']
            ],
            [
                'title' => 'Blog',
                'route' => route('admin.blog.index'),
                'keywords' => ['noticias', 'articulos', 'blog']
            ],
            [
                'title' => 'Ajustes de Idiomas',
                'route' => route('admin.settings.languages.edit'),
                'keywords' => ['idiomas', 'traduccion', 'google translate']
            ],
        ]);

        return $resultados
            ->filter(function ($item) use ($q) {

                $q = strtolower($q);

                $titleMatch = str_contains(strtolower($item['title']), $q);

                $keywordMatch = collect($item['keywords'] ?? [])
                    ->contains(fn($k) => str_contains(strtolower($k), $q));

                return $titleMatch || $keywordMatch;
            })
            ->values();
    }
}
