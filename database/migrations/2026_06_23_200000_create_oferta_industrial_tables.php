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
        Schema::create('oferta_industrial_sections', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->string('titulo')->nullable();
            $table->string('titulo_resaltado')->nullable();
            $table->text('subtitulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->string('boton_primario_texto')->nullable();
            $table->string('boton_primario_url')->nullable();
            $table->string('boton_secundario_texto')->nullable();
            $table->string('boton_secundario_url')->nullable();
            $table->unsignedInteger('orden')->default(0);
            $table->timestamps();
        });

        Schema::create('oferta_industrial_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_industrial_section_id')
                ->constrained('oferta_industrial_sections')
                ->cascadeOnDelete();
            $table->string('valor')->nullable();
            $table->string('titulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->string('categoria')->nullable();
            $table->string('boton_texto')->nullable();
            $table->string('boton_url')->nullable();
            $table->unsignedTinyInteger('columnas')->default(1);
            $table->unsignedInteger('orden')->default(0);
            $table->timestamps();
        });

        if (Schema::hasTable('permissions')) {
            $now = now();

            foreach (['ver oferta industrial', 'modificar oferta industrial'] as $permission) {
                DB::table('permissions')->updateOrInsert(
                    ['name' => $permission, 'guard_name' => 'web'],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }

            $admin = Schema::hasTable('roles')
                ? DB::table('roles')->where('name', 'administrador')->where('guard_name', 'web')->first()
                : null;
            $viewer = Schema::hasTable('roles')
                ? DB::table('roles')->where('name', 'visualizador')->where('guard_name', 'web')->first()
                : null;

            if ($admin) {
                $permissionIds = DB::table('permissions')
                    ->whereIn('name', ['ver oferta industrial', 'modificar oferta industrial'])
                    ->where('guard_name', 'web')
                    ->pluck('id');

                foreach ($permissionIds as $permissionId) {
                    DB::table('role_has_permissions')->updateOrInsert([
                        'permission_id' => $permissionId,
                        'role_id' => $admin->id,
                    ]);
                }
            }

            if ($viewer) {
                $viewPermissionId = DB::table('permissions')
                    ->where('name', 'ver oferta industrial')
                    ->where('guard_name', 'web')
                    ->value('id');

                if ($viewPermissionId) {
                    DB::table('role_has_permissions')->updateOrInsert([
                        'permission_id' => $viewPermissionId,
                        'role_id' => $viewer->id,
                    ]);
                }
            }

            app('cache')
                ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
                ->forget(config('permission.cache.key'));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oferta_industrial_items');
        Schema::dropIfExists('oferta_industrial_sections');

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')
                ->whereIn('name', ['ver oferta industrial', 'modificar oferta industrial'])
                ->where('guard_name', 'web')
                ->delete();
        }
    }
};
