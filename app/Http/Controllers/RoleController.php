<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('usuarios.index', ['tab' => 'roles']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()
            ->route('usuarios.index', ['tab' => 'roles'])
            ->with('ok', 'Rol creado correctamente');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.edit', [
            'role' => $role->load('permissions'),
            'permissions' => Permission::orderBy('name')->get(),
            'rolePermissions' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        if (! in_array($role->name, ['administrador', 'visualizador'], true)) {
            $role->update(['name' => $data['name']]);
            $role->syncPermissions($data['permissions'] ?? []);
        } elseif ($role->name === 'administrador') {
            $role->syncPermissions(Permission::all());
        } else {
            $role->syncPermissions([
                'ver inicio',
                'ver incentivos',
                'ver oferta industrial',
                'ver sectores',
                'ver blog',
                'ver formularios',
                'ver ajustes',
            ]);
        }

        return redirect()
            ->route('usuarios.index', ['tab' => 'roles'])
            ->with('ok', 'Rol actualizado correctamente');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if (in_array($role->name, ['administrador', 'visualizador'], true)) {
            return back()->with('error', 'No puedes eliminar los roles base del sistema');
        }

        $role->delete();

        return redirect()
            ->route('usuarios.index', ['tab' => 'roles'])
            ->with('ok', 'Rol eliminado correctamente');
    }
}
