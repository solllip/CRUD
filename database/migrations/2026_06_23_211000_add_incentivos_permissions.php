<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        $now = now();

        foreach (['ver incentivos', 'modificar incentivos'] as $permission) {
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
                ->whereIn('name', ['ver incentivos', 'modificar incentivos'])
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
                ->where('name', 'ver incentivos')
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        DB::table('permissions')
            ->whereIn('name', ['ver incentivos', 'modificar incentivos'])
            ->where('guard_name', 'web')
            ->delete();
    }
};
