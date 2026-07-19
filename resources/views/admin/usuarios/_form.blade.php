@csrf

@if ($method !== 'POST')
    @method($method)
@endif

<div class="row g-6">
    <div class="col-md-6">
        <label class="required form-label">Nombre</label>
        <input name="name" class="form-control form-control-solid @error('name') is-invalid @enderror"
            value="{{ old('name', $usuario->name) }}" required>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="required form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control form-control-solid @error('email') is-invalid @enderror"
            value="{{ old('email', $usuario->email) }}" required>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="{{ $usuario->exists ? '' : 'required' }} form-label">Contraseña</label>
        <input type="password" name="password"
            class="form-control form-control-solid @error('password') is-invalid @enderror"
            autocomplete="new-password" {{ $usuario->exists ? '' : 'required' }}>
        @if ($usuario->exists)
            <div class="form-text">Déjala vacía para conservar la contraseña actual.</div>
        @endif
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="{{ $usuario->exists ? '' : 'required' }} form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" class="form-control form-control-solid"
            autocomplete="new-password" {{ $usuario->exists ? '' : 'required' }}>
    </div>
</div>

<div class="d-flex justify-content-end gap-3 pt-8">
    <a href="{{ route('usuarios.index') }}" class="btn btn-light">Cancelar</a>
    <button class="btn btn-invest">Guardar</button>
</div>
