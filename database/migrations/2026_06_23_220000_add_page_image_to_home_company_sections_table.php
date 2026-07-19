<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('home_company_sections', function (Blueprint $table) {
            $table->string('page_image')->nullable();
        });

        DB::table('home_company_sections')
            ->where(function ($query) {
                $query->whereNull('button_url')->orWhere('button_url', '#');
            })
            ->update(['button_url' => '/principales-empresas']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_company_sections', function (Blueprint $table) {
            $table->dropColumn('page_image');
        });
    }
};
