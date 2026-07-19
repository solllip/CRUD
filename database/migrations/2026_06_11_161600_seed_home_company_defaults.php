<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!DB::table('home_company_sections')->exists()) {
            DB::table('home_company_sections')->insert([
                'eyebrow' => 'Las empresas ya están aquí.',
                'title' => 'El siguiente movimiento puede ser el tuyo.',
                'button_text' => 'Ver más empresas',
                'button_url' => '#',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (DB::table('home_company_logos')->count() === 0) {
            $logos = [];

            for ($i = 1; $i <= 20; $i++) {
                $logos[] = [
                    'name' => 'Empresa ' . $i,
                    'image' => 'assets/img/home/principales empresas/' . $i . '.png',
                    'sort_order' => $i - 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('home_company_logos')->insert($logos);
        }

        if (DB::table('home_company_slides')->count() === 0) {
            DB::table('home_company_slides')->insert([
                'image' => 'assets/img/home/seccion 23.png',
                'logo' => 'assets/img/logos/logo.svg',
                'text' => 'Planta Productora',
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('home_company_slides')->where('image', 'assets/img/home/seccion 23.png')->delete();
        DB::table('home_company_logos')->where('image', 'like', 'assets/img/home/principales empresas/%')->delete();
        DB::table('home_company_sections')->where('title', 'El siguiente movimiento puede ser el tuyo.')->delete();
    }
};
