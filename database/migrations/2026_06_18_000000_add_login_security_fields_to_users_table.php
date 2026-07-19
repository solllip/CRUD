<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega a usuarios los campos necesarios para Google login y doble factor.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('email_verified_at');
            $table->string('google_avatar_url')->nullable()->after('google_id');
            $table->string('two_factor_code')->nullable()->after('remember_token');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
        });
    }

    /**
     * Elimina los campos de seguridad agregados por esta migración.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_id',
                'google_avatar_url',
                'two_factor_code',
                'two_factor_expires_at',
            ]);
        });
    }
};
