{{--
    Archivo: resources/views/admin/partials/toasts.blade.php
    Tipo: Vista parcial
    Proposito: Provee un fragmento reutilizable para la seccion 'Toasts'.
    Variables principales: $error, $errors
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="position-fixed top-0 end-0 p-3 z-index-3">


    @if(session('ok'))
        <div class="toast show mb-3" role="alert">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Éxito</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                {{ session('ok') }}
            </div>
        </div>
    @endif


    @if(session('error'))
        <div class="toast show mb-3" role="alert">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                {{ session('error') }}
            </div>
        </div>
    @endif


    @if ($errors->any())
        <div class="toast show mb-3" role="alert">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Errores</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

</div>