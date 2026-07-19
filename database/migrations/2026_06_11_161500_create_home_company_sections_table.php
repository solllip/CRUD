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
        Schema::create('home_company_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('Las empresas ya están aquí.');
            $table->string('title')->default('El siguiente movimiento puede ser el tuyo.');
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->timestamps();
        });

        Schema::create('home_company_logos', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('home_company_slides', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('logo')->nullable();
            $table->string('text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_company_slides');
        Schema::dropIfExists('home_company_logos');
        Schema::dropIfExists('home_company_sections');
    }
};
