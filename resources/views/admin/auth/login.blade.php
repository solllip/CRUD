@extends('admin.layouts.auth')

@section('title', 'Iniciar sesión | Invest')

@section('content')
    <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
        <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
            <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-15 pb-lg-20">
                <form method="POST" action="{{ route('login.post') }}" class="form w-100" novalidate>
                    @csrf

                    <div class="text-center mb-11">
                        <h1 class="text-gray-900 fw-bolder mb-3">Iniciar sesión</h1>
                        <div class="text-gray-500 fw-semibold fs-6">Ingresa al panel administrativo</div>
                    </div>

                    <div class="d-grid mb-8">
                        <a href="{{ route('google.redirect') }}" class="btn btn-flex btn-light btn-lg w-100">
                            <img alt="Google" src="{{ asset('/metronic/assets/media/svg/brand-logos/google-icon.svg') }}"
                                class="h-20px me-3" />
                            Continuar con Google
                        </a>
                    </div>

                    <div class="separator separator-content my-10">
                        <span class="w-125px text-gray-500 fw-semibold fs-7">O con correo</span>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center mb-5">
                            <i class="ki-outline ki-check-circle fs-2 me-3"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    <div class="fv-row mb-8">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico"
                            autocomplete="username" class="form-control bg-transparent @error('email') is-invalid @enderror"
                            required autofocus />
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="fv-row mb-3">
                        <input type="password" name="password" placeholder="Contraseña"
                            autocomplete="current-password"
                            class="form-control bg-transparent @error('password') is-invalid @enderror" required />
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-check-sm form-check-custom form-check-solid mb-8">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label" for="remember_me">Recuérdame</label>
                    </div>

                    <div class="d-grid mb-10">
                        <button type="submit" class="btn btn-invest">
                            <span class="indicator-label">Enviar código</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="d-flex flex-stack px-lg-10">
                <button class="btn btn-flex btn-link btn-color-gray-700 btn-active-color-primary rotate fs-base">
                    <img class="w-20px h-20px rounded me-3" src="/metronic/assets/media/flags/mexico.svg" alt="MX" />
                    <span class="me-1">Español (MX)</span>
                </button>
            </div>
        </div>
    </div>
@endsection
