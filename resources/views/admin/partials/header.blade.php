{{--
    Archivo: resources/views/admin/partials/header.blade.php
    Tipo: Vista parcial
    Proposito: Provee un fragmento reutilizable para la seccion 'Header'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div id="kt_app_header" class="app-header  d-flex flex-column flex-stack ">

    <div class="d-flex flex-stack flex-grow-1">

        @include('admin.layouts.header.logo')
        @include('admin.layouts.header.navbar')
    </div>


    <div class="app-header-separator">

    </div>

</div>