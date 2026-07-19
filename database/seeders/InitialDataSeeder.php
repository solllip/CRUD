<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BannerInicio;
use App\Models\Beneficio;
use App\Models\Bloque;
use App\Models\BloqueItem;
use App\Models\Conectividad;
use App\Models\ConectividadAerea;
use App\Models\ConectividadCarretera;
use App\Models\ConectividadMaritima;
use App\Models\Indicador;
use App\Models\IndicadorTimeline;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        // ========================
        // BANNERS
        // ========================
        BannerInicio::insert([
            ['posicion' => 1, 'imagen' => null, 'link' => null],
            ['posicion' => 2, 'imagen' => null, 'link' => null],
            ['posicion' => 3, 'imagen' => null, 'link' => null],
        ]);

        // ========================
        // BENEFICIOS
        // ========================
        for ($i = 0; $i < 5; $i++) {
            Beneficio::create([
                'titulo' => 'Beneficio ' . ($i + 1),
                'descripcion' => 'Descripción del beneficio',
                'imagen' => null,
                'orden' => $i
            ]);
        }

        // ========================
        // BLOQUES
        // ========================
        $bloques = [
            'contexion-tren-maya' => 'Tipos Conexion Tren Maya',
            'intermodalidad' => 'Intermodalidad',
            'conectividad-internacional' => 'Conectividad internacional',
            'proyectos-de-infraestructura' => 'Proyectos de infraestructura',
        ];

        foreach ($bloques as $slug => $titulo) {
            $bloque = Bloque::firstOrCreate(
                ['slug' => $slug],
                ['titulo' => $titulo]
            );

            if ($bloque->wasRecentlyCreated) {
                BloqueItem::create([
                    'bloque_id' => $bloque->id,
                    'titulo' => 'Elemento 1',
                    'descripcion' => 'Descripción del elemento',
                    'imagen' => null,
                    'orden' => 0
                ]);
            }
        }

        // ========================
        // CONECTIVIDAD
        // ========================
        Conectividad::insert([
            [
                'tipo' => 'maritima',
                'titulo' => 'Conexión de talla internacional',
                'descripcion' => 'Rutas marítimas estratégicas',
                'imagen' => null
            ],
            [
                'tipo' => 'aerea',
                'titulo' => 'Conectividad aérea',
                'descripcion' => 'Acceso a destinos nacionales e internacionales',
                'imagen' => null
            ],
            [
                'tipo' => 'carretera',
                'titulo' => 'Intermodalidad',
                'descripcion' => 'Conexión carretera estratégica',
                'imagen' => null
            ],
        ]);
        ConectividadAerea::insert([
            [
                'conectividad_id' => 2,
                'mercado' => 'Sur de los estados Unidos',
                'ruta' => 'Houston ,TX',
                'duracion' => '2H 10 Min',
                'aerolinea' => 'United Airlines',
                'logo' => null,
                'orden' => 0
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Sur de los estados Unidos',
                'ruta' => 'Dallas,TX',
                'duracion' => '2H 10 Min',
                'aerolinea' => 'American Airlines',
                'logo' => null,
                'orden' => 1
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Sureste de los estados Unidos',
                'ruta' => 'Miami, FL',
                'duracion' => '1H 40 Min',
                'aerolinea' => 'American Airlines',
                'logo' => null,
                'orden' => 2
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Sureste de los estados Unidos',
                'ruta' => 'Orlando, FL',
                'duracion' => '2H',
                'aerolinea' => 'Viva',
                'logo' => null,
                'orden' => 3
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Sureste de los estados Unidos',
                'ruta' => 'Los Ángeles, CA',
                'duracion' => '4H 50 Min',
                'aerolinea' => 'Viva',
                'logo' => null,
                'orden' => 4
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Canadá',
                'ruta' => 'Toronto, CAD',
                'duracion' => '8H',
                'aerolinea' => 'Westjet',
                'logo' => null,
                'orden' => 5
            ],
            [
                'conectividad_id' => 2,
                'mercado' => 'Guatemala',
                'ruta' => 'Guatemala, GUA',
                'duracion' => 'Semanal',
                'aerolinea' => 'TagAirlines',
                'logo' => null,
                'orden' => 6
            ],
        ]);

        ConectividadCarretera::insert([
            ['conectividad_id' => 3, 'color' => '#8e893f', 'empresa' => 'Ferrocarril Mexicano S.A de C.V.', 'orden' => 0],
            ['conectividad_id' => 3, 'color' => '#01afc7', 'empresa' => 'Kansas City Southern de Mexico S.A. de C.V.', 'orden' => 1],
            ['conectividad_id' => 3, 'color' => '#872426', 'empresa' => 'Ferrosur S.A. de C.V.', 'orden' => 2],
            ['conectividad_id' => 3, 'color' => '#1e9a2d', 'empresa' => 'Ferrocarril del Istmo de Tehuantepec S.A. de C.V.', 'orden' => 3],
            ['conectividad_id' => 3, 'color' => '#fb0076', 'empresa' => 'Ferrocarril y terminal del Valle de México', 'orden' => 4],
            ['conectividad_id' => 3, 'color' => '#2e26fb', 'empresa' => 'Línea Cohahuila Durango S.A. de C.V.', 'orden' => 5],
        ]);

        ConectividadMaritima::insert([
            ['conectividad_id' => 1, 'linea' => 'Linea peninsular', 'ruta' => 'Houston, TX', 'frecuencia' => '15 Dias', 'duracion' => '48 Horas', 'orden' => 0],
            ['conectividad_id' => 1, 'linea' => 'Linea peninsular', 'ruta' => 'Panama City, FL', 'frecuencia' => '2 por semana', 'duracion' => '48 Horas', 'orden' => 1],
            ['conectividad_id' => 1, 'linea' => 'Linea peninsular', 'ruta' => 'Tampa, FL', 'frecuencia' => 'Semanal', 'duracion' => '48 Horas', 'orden' => 2],
            ['conectividad_id' => 1, 'linea' => 'MSC', 'ruta' => 'Jacksonville, FL', 'frecuencia' => 'Semanal', 'duracion' => '48 Horas', 'orden' => 3],
            ['conectividad_id' => 1, 'linea' => 'MSC', 'ruta' => 'New York, NY', 'frecuencia' => 'Semanal', 'duracion' => '48 Horas', 'orden' => 4],
            ['conectividad_id' => 1, 'linea' => 'MSC', 'ruta' => 'Montreal, CA', 'frecuencia' => 'Semanal', 'duracion' => '48 Horas', 'orden' => 5],
        ]);

        // ========================
        // INDICADORES
        // ========================

        Indicador::insert([
            [
                'prefijo' => null,
                'numero' => 93345,
                'titulo' => 'Matriculados',
                'orden' => 0
            ],
            [
                'prefijo' => '+',
                'numero' => 130,
                'titulo' => 'Instituciones de Educación Superior',
                'orden' => 1
            ],
            [
                'prefijo' => null,
                'numero' => 32839,
                'titulo' => 'Matriculados en áreas de STEM',
                'orden' => 2
            ],
            [
                'prefijo' => '+',
                'numero' => 4,
                'titulo' => 'Nuevas Universidades Públicas',
                'orden' => 3
            ],
            [
                'prefijo' => '+',
                'numero' => 2,
                'titulo' => 'Universidades Privadas',
                'orden' => 4
            ],
        ]);
        IndicadorTimeline::create([
            'imagen_horizontal' => null,
            'imagen_vertical' => null,
            'imagen_mobile' => null,
        ]);
    }
}