@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column gap-6">
        <div>
            <h1 class="text-gray-900 fw-bold fs-3 mb-1">Nuevo usuario</h1>
            <div class="text-muted fw-semibold fs-7">Crea una cuenta con acceso al panel administrativo</div>
        </div>

        <div class="card card-flush">
            <div class="card-body">
                <form method="POST" action="{{ route('usuarios.store') }}">
                    @include('admin.usuarios._form', ['method' => 'POST'])
                </form>
            </div>
        </div>
    </div>
@endsection
