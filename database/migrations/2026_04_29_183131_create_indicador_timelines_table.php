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
        Schema::create('indicador_timelines', function (Blueprint $table) {
            $table->id();

            $table->string('imagen_horizontal')->nullable();
            $table->string('imagen_vertical')->nullable();
            $table->string('imagen_mobile')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicador_timelines');
    }
};
