{{--
    Archivo: resources/views/admin/layouts/scripts.blade.php
    Tipo: Plantilla de maquetacion
    Proposito: Define la estructura base de la interfaz para la seccion 'Scripts'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<script src="/metronic/assets/plugins/global/plugins.bundle.js"></script>
<script src="/metronic/assets/js/scripts.bundle.js"></script>
@vite(['resources/js/admin.js'])
@stack('scripts')