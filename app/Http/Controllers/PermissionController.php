<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('usuarios.index', ['tab' => 'permissions']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        $permission = Permission::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        Role::findByName('administrador')->givePermissionTo($permission);

        return redirect()
            ->route('usuarios.index', ['tab' => 'permissions'])
            ->with('ok', 'Permiso creado correctamente');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $permission->delete();

        return redirect()
            ->route('usuarios.index', ['tab' => 'permissions'])
            ->with('ok', 'Permiso eliminado correctamente');
    }
}
