@extends('admin.layouts.auth')

@section('title', 'Verificar acceso | Invest')

@section('content')
    <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
        <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
            <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-15 pb-lg-20">
                <form method="POST" action="{{ route('login.two-factor.verify') }}" class="form w-100" novalidate>
                    @csrf

                    <div class="text-center mb-11">
                        <h1 class="text-gray-900 fw-bolder mb-3">Verificación de acceso</h1>
                        <div class="text-gray-500 fw-semibold fs-6">
                            Escribe el código de 8 caracteres que enviamos a tu correo.
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center mb-5">
                            <i class="ki-outline ki-check-circle fs-2 me-3"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    <div class="fv-row mb-8">
                        <input type="text" name="code" placeholder="Código de verificación"
                            autocomplete="one-time-code" maxlength="8"
                            class="form-control form-control-lg bg-transparent text-center text-uppercase tracking-wide @error('code') is-invalid @enderror"
                            required autofocus />
                        @error('code')
                            <div class="invalid-feedback d-block text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mb-8">
                        <button type="submit" class="btn btn-invest">
                            <span class="indicator-label">Verificar e ingresar</span>
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('login.two-factor.resend') }}" class="text-center">
                    @csrf
                    <button type="submit" class="btn btn-link link-primary fw-semibold p-0">
                        Reenviar código
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
