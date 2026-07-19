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
            $table->string('titulo')->nullable()->after('link');
            $table->text('descripcion')->nullable()->after('titulo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banner_inicios', function (Blueprint $table) {
            $table->dropColumn(['titulo', 'descripcion']);
        });
    }
};
