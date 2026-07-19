{{--
    Archivo: resources/views/admin/dashboard/index.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Index'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('admin.layouts.app')

@section('content')

<div class="row g-5 g-xl-10">

    <div class="col-12">
        <div class="card">
            <div class="card-body text-center p-10">

                <h1 class="fw-bold mb-3">
                    Bienvenido al Panel de Control (SETY - 16/07/2026)
                </h1>

                <p class="text-muted fs-5">
                    Sistema administrativo Invest Yucatán
                </p>

            </div>
        </div>
    </div>

</div>

@endsection

