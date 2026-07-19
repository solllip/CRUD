<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('facebook_url')->nullable()->after('enabled_languages');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('phone', 50)->nullable()->after('instagram_url');
            $table->string('email')->nullable()->after('phone');
            $table->json('form_recipient_emails')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'facebook_url',
                'instagram_url',
                'phone',
                'email',
                'form_recipient_emails',
            ]);
        });
    }
};
