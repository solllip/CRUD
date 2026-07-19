{{--
    Archivo: resources/views/admin/layouts/sidebar/teams.blade.php
    Tipo: Plantilla de maquetacion
    Proposito: Define la estructura base de la interfaz para la seccion 'Teams'.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="app-sidebar-menu-secondary menu menu-rounded menu-column px-3">

    <div class="menu-item menu-labels">
        <div class="menu-content d-flex flex-stack fw-bold text-gray-600 text-uppercase fs-7">
            <span class="menu-heading ps-1">
                Labels
            </span>

            <a class="menu-btn ps-2" href="/metronic/?page=authentication/layouts/corporate/sign-in">
                <i class="ki-outline ki-plus-square fs-2 text-success"></i>
            </a>

        </div>
    </div>


    <div class="app-sidebar-separator separator mx-4 mt-2 mb-2"></div>




    <div class="menu-item">

        <a class="menu-link" href="/metronic/?page=apps/projects/project">

            <span class="menu-icon ps-2">
                <span class="bullet bullet-dot h-10px w-10px bg-primary">
                </span>
            </span>


            <span class="menu-title text-gray-700 fw-bold fs-6">
                Google Ads </span>


            <span class="menu-badge">
                <span class="badge badge-secondary">
                    6 </span>
            </span>

        </a>

    </div>




    <div class="menu-item">

        <a class="menu-link" href="/metronic/?page=apps/projects/project">

            <span class="menu-icon ps-2">
                <span class="bullet bullet-dot h-10px w-10px bg-success">
                </span>
            </span>


            <span class="menu-title text-gray-700 fw-bold fs-6">
                AirStoke App </span>


            <span class="menu-badge">
                <span class="badge badge-secondary">
                    2 </span>
            </span>

        </a>

    </div>




    <div class="menu-item">

        <a class="menu-link" href="/metronic/?page=apps/projects/project">

            <span class="menu-icon ps-2">
                <span class="bullet bullet-dot h-10px w-10px bg-warning">
                </span>
            </span>


            <span class="menu-title text-gray-700 fw-bold fs-6">
                Internal Tasks </span>


            <span class="menu-badge">
                <span class="badge badge-secondary">
                    37 </span>
            </span>

        </a>

    </div>




    <div class="menu-item">

        <a class="menu-link" href="/metronic/?page=apps/projects/project">

            <span class="menu-icon ps-2">
                <span class="bullet bullet-dot h-10px w-10px bg-danger">
                </span>
            </span>


            <span class="menu-title text-gray-700 fw-bold fs-6">
                Fitnes App </span>


            <span class="menu-badge">
                <span class="badge badge-secondary">
                    4 </span>
            </span>

        </a>

    </div>



    <div class="menu-inner flex-column collapse" id="kt_app_sidebar_menu_projects_collapse">


        <div class="menu-item">

            <a class="menu-link" href="/metronic/?page=apps/projects/project">

                <span class="menu-icon ps-2">
                    <span class="bullet bullet-dot h-10px w-10px bg-info">
                    </span>
                </span>


                <span class="menu-title text-gray-700 fw-bold fs-6">
                    Oppo CRM </span>


                <span class="menu-badge">
                    <span class="badge badge-secondary">
                        12 </span>
                </span>

            </a>

        </div>




        <div class="menu-item">

            <a class="menu-link" href="/metronic/?page=apps/projects/project">

                <span class="menu-icon ps-2">
                    <span class="bullet bullet-dot h-10px w-10px bg-warning">
                    </span>
                </span>


                <span class="menu-title text-gray-700 fw-bold fs-6">
                    Finance Dispatch </span>


                <span class="menu-badge">
                    <span class="badge badge-secondary">
                        25 </span>
                </span>

            </a>

        </div>

    </div>



    <div class="menu-item">

        <a class="menu-link menu-collapse-toggle toggle collapsible collapsed" data-bs-toggle="collapse"
            href="#kt_app_sidebar_menu_projects_collapse" data-kt-toggle-text="Show less">
            <span class="menu-icon ps-2">
                <i class="ki-outline ki-down toggle-off fs-4 text-gray-700 me-0"></i> <i
                    class="ki-outline ki-up toggle-on fs-4 text-gray-700 me-0"></i> </span>

            <span class="menu-title text-gray-600 fw-semibold" data-kt-toggle-text-target="true">
                Show more
            </span>

        </a>

    </div>

</div>