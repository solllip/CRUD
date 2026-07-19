<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Gestiona la administración de usuarios del panel.
 *
 * El alta de usuarios se realiza únicamente desde este módulo autenticado.
 * No existe una pantalla pública de registro para proteger el acceso al panel.
 */
class UserController extends Controller
{
    /**
     * Muestra el listado de usuarios del panel.
     */
    public function index(): View
    {
        $usuarios = User::latest()->paginate(12);

        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Muestra el formulario para crear un usuario.
     */
    public function create(): View
    {
        return view('admin.usuarios.create', [
            'usuario' => new User,
        ]);
    }

    /**
     * Crea un nuevo usuario para administración.
     *
     * @param  Request  $request  Datos del nuevo usuario.
     */
    public function store(Request $request): RedirectResponse
    {
        User::create($this->validatedData($request));

        return redirect()
            ->route('usuarios.index')
            ->with('ok', 'Usuario creado correctamente');
    }

    /**
     * Muestra el formulario de edición de un usuario.
     *
     * @param  User  $usuario  Usuario que será editado.
     */
    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Actualiza los datos de un usuario del panel.
     *
     * @param  Request  $request  Datos del formulario de usuario.
     * @param  User  $usuario  Usuario que recibirá los cambios.
     */
    public function update(Request $request, User $usuario): RedirectResponse
    {
        $usuario->update($this->validatedData($request, $usuario));

        return redirect()
            ->route('usuarios.index')
            ->with('ok', 'Usuario actualizado correctamente');
    }

    /**
     * Muestra el formulario del usuario autenticado.
     */
    public function profile(): View
    {
        return view('admin.usuarios.profile', [
            'usuario' => auth()->user(),
        ]);
    }

    /**
     * Actualiza los datos del usuario autenticado.
     *
     * @param  Request  $request  Datos personales y contraseña opcional.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $user->update($this->validatedData($request, $user));

        return back()->with('ok', 'Tu usuario fue actualizado');
    }

    /**
     * Elimina un usuario existente, excepto al usuario autenticado.
     *
     * @param  User  $usuario  Usuario a eliminar.
     */
    public function destroy(User $usuario): RedirectResponse
    {
        if ($usuario->is(auth()->user())) {
            return back()->with('error', 'No puedes eliminar tu propio usuario');
        }

        $usuario->delete();

        return back()->with('ok', 'Usuario eliminado correctamente');
    }

    /**
     * Valida y normaliza los datos compartidos por los formularios de usuario.
     *
     * Si no se envía contraseña al editar, conserva la contraseña actual.
     *
     * @param  Request  $request  Datos enviados desde el formulario.
     * @param  User|null  $usuario  Usuario existente cuando se está editando.
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?User $usuario = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario),],
            'password' => [$usuario ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ]);

        
        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $data;
    }
}
