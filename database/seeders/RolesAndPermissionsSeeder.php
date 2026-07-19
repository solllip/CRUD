<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $viewPermissions = [
            'ver inicio',
            'ver incentivos',
            'ver oferta industrial',
            'ver sectores',
            'ver blog',
            'ver formularios',
            'ver ajustes',
        ];

        $modifyPermissions = [
            'modificar inicio',
            'modificar incentivos',
            'modificar oferta industrial',
            'modificar blog y entradas',
            'modificar ajustes',
            'modificar sectores',
        ];

        foreach ([...$viewPermissions, ...$modifyPermissions] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('administrador', 'web');
        $viewer = Role::findOrCreate('visualizador', 'web');

        $admin->syncPermissions(Permission::all());
        $viewer->syncPermissions($viewPermissions);

        User::doesntHave('roles')->get()->each->assignRole('administrador');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
