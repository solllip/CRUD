<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banner_inicios', function (Blueprint $table) {
            if (!Schema::hasColumn('banner_inicios', 'texto_boton')) {
                $table->string('texto_boton')->nullable()->after('descripcion');
            }

            if (!Schema::hasColumn('banner_inicios', 'color_fondo')) {
                $table->string('color_fondo', 20)->nullable()->after('texto_boton');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banner_inicios', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('banner_inicios', 'texto_boton')) {
                $columnsToDrop[] = 'texto_boton';
            }

            if (Schema::hasColumn('banner_inicios', 'color_fondo')) {
                $columnsToDrop[] = 'color_fondo';
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
