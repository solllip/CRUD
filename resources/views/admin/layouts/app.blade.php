{{--
    Archivo: resources/views/admin/layouts/app.blade.php
    Tipo: Plantilla de maquetacion
    Proposito: Define la estructura base de la interfaz para la seccion 'App'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<!DOCTYPE html>
<html lang="en">
@include('admin.layouts.head')

<body id="kt_app_body" class="app-default">

    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">


        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">


            @include('admin.partials.header')


            <div class="app-wrapper d-flex flex-row flex-column-fluid" id="kt_app_wrapper">


                @include('admin.partials.sidebar')


                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">


                    <div class="d-flex flex-column flex-column-fluid">


                        <div id="kt_app_content" class="app-content flex-column-fluid">

                            <div id="kt_app_content_container" class="app-container container-fluid">


                                @yield('content')

                            </div>

                        </div>


                    </div>



                    @include('admin.partials.footer')

                </div>


            </div>


        </div>


    </div>

    @include('admin.partials.toasts')
    @include('admin.layouts.scripts')
    @stack('scripts')

</body>

</html>
