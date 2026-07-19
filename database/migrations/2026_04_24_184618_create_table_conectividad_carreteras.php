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
        Schema::create('conectividad_carreteras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conectividad_id')
                    ->constrained('conectividades')
                    ->cascadeOnDelete();

            $table->string('color'); // hex
            $table->string('empresa');

            $table->integer('orden')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_conectividad_carreteras');
    }
};
