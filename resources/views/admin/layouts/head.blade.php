{{--
    Archivo: resources/views/admin/layouts/head.blade.php
    Tipo: Plantilla de maquetacion
    Proposito: Define la estructura base de la interfaz para la seccion 'Head'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<head>
    <meta charset="utf-8" />
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="/metronic/assets/media/logos/favicon.ico" />

    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" rel="stylesheet" />

    <link href="{{ asset('metronic/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('metronic/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css">
    @vite(['resources/css/admin.css'])
</head>