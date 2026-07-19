@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column gap-6">
        <div>
            <h1 class="text-gray-900 fw-bold fs-3 mb-1">Editar usuario</h1>
            <div class="text-muted fw-semibold fs-7">{{ $usuario->email }}</div>
        </div>

        <div class="card card-flush">
            <div class="card-body">
                <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                    @include('admin.usuarios._form', ['method' => 'PUT'])
                </form>
            </div>
        </div>
    </div>
@endsection
