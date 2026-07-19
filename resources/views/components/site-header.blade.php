{{--
    Archivo: resources/views/components/site-header.blade.php
    Tipo: Componente reutilizable
    Proposito: Renderiza el componente 'Site Header' para su reutilizacion en multiples vistas.
    Variables principales: $letras, $logo, $transparente
    Nota:
    * Props:
    * - transparente (bool): Si el fondo del encabezado es transparente. Por defecto: true.
    * - letras (bool): Si el texto del encabezado es claro. Por defecto: true.
    * - logo (bool): Si el logo del encabezado es claro. Por defecto: true.
    *
    * El componente ajusta su apariencia según las props y el estado de desplazamiento de la página.

    * Ejemplo de uso:
    <x-site-header :transparente="false" :letras="false" :logo="false" />
--}}

@props(['transparente' => true, 'letras' => true, 'logo' => true])

@php
    /**
     * El menú de sectores se alimenta desde el encabezado para que pueda
     * desplegarse sobre cualquier vista pública sin redirigir a `/sectores`.
     */
    $headerSectors = \App\Models\Sector::query()
        ->where('is_public', true)
        ->orderBy('title')
        ->get(['title', 'slug', 'menu_background_image']);
@endphp

<header class="site-header" id="siteHeader" data-transparente="{{ $transparente ? 'true' : 'false' }}"
    data-letras="{{ $letras ? 'true' : 'false' }}" data-logo="{{ $logo ? 'true' : 'false' }}">
    <div class="container site-header__inner">
        <a href="/" class="brand" aria-label="Invest In Yucatan">
            <img src="{{ asset('assets/img/logos/logo.svg') }}" alt="Invest In Yucatan"
                class="brand__logo brand__logo--light">
            <img src="{{ asset('assets/img/logos/logo-black.svg') }}" alt="Invest In Yucatan"
                class="brand__logo brand__logo--dark">
        </a>

        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Abrir menu" aria-controls="mainNav"
            aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav" aria-label="Navegacion principal">
            <a href="{{ url('/') }}" class="main-nav__link">Inicio</a>
            <a href="{{ url('/incentivos') }}" class="main-nav__link">Invest in Yucatan</a>
            @if ($headerSectors->isNotEmpty())
                <div class="main-nav__item main-nav__item--sectors" id="sectorMenuContainer">
                    <button class="main-nav__button" id="sectorMenuTrigger" type="button" aria-expanded="false"
                        aria-controls="sectorMenuPanel" aria-haspopup="true">
                        <span>Sectores</span>
                        <span class="main-nav__caret" aria-hidden="true"></span>
                    </button>
                </div>
            @else
                <a href="{{ route('sectores.public.index') }}" class="main-nav__link">Sectores</a>
            @endif
            <a href="{{ route('blog.index') }}" class="main-nav__link">Noticias</a>
            <a href="{{ url('/contacto') }}" class="main-nav__link">Contacto</a>
            <x-language-selector id="headerLanguageSelector" />
            <a href="#" class="btn btn--header">
                Incentivos
                <span class="btn__icon" aria-hidden="true">&rarr;</span>
            </a>
        </nav>
    </div>

    @if ($headerSectors->isNotEmpty())
        <div class="sector-menu" id="sectorMenuPanel" aria-hidden="true">
            <div class="container">
                <div class="sector-menu__grid">
                    @foreach ($headerSectors as $sector)
                        @php($sectorImage = $sector->menu_background_image ? asset('storage/' . $sector->menu_background_image) : null)
                        <a href="{{ route('sectores.public.show', $sector->slug) }}"
                            class="sector-menu__card {{ $sectorImage ? 'sector-menu__card--with-image' : '' }}"
                            @if ($sectorImage) style="--sector-card-image: url('{{ $sectorImage }}');" @endif>
                            <span class="sector-menu__title">{{ $sector->title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</header>

<script>
    (() => {
        const header = document.getElementById("siteHeader");
        const menuToggle = document.getElementById("menuToggle");
        const nav = document.getElementById("mainNav");
        const sectorMenuContainer = document.getElementById("sectorMenuContainer");
        const sectorMenuTrigger = document.getElementById("sectorMenuTrigger");
        const sectorMenuPanel = document.getElementById("sectorMenuPanel");
        const desktopMenuQuery = window.matchMedia("(min-width: 1025px)");

        const transparente = header.dataset.transparente === 'true';
        const letras = header.dataset.letras === 'true';
        const logo = header.dataset.logo === 'true';
        let isSectorMenuPinned = false;
        let sectorMenuCloseTimer = null;

        if (!transparente) {
            header.classList.add('is-scrolled');
        }
        if (letras) {
            header.classList.add('force-black-text');
        } else {
            header.classList.add('force-white-text');
        }
        if (logo) {
            header.classList.add('force-black-logo');
        } else {
            header.classList.add('force-light-logo');
        }

        const syncHeader = () => {
            const threshold = 12;
            const isScrolled = window.scrollY > threshold;
            // Solo aplicar el toggle de is-scrolled si transparente es true
            if (transparente) {
                header.classList.toggle("is-scrolled", isScrolled);
            }
        };

        /**
         * El menú maneja dos modos:
         * - preview: se abre por hover y se cierra al salir del contenedor.
         * - pinned: se abre por click y permanece visible hasta otro click o elegir un sector.
         */
        const clearSectorMenuCloseTimer = () => {
            if (sectorMenuCloseTimer) {
                window.clearTimeout(sectorMenuCloseTimer);
                sectorMenuCloseTimer = null;
            }
        };

        const setSectorMenuState = (isVisible, pinned = false) => {
            if (!sectorMenuContainer || !sectorMenuTrigger || !sectorMenuPanel) {
                return;
            }

            isSectorMenuPinned = pinned;
            header.classList.toggle("sector-menu-visible", isVisible);
            sectorMenuContainer.classList.toggle("is-open", isVisible);
            sectorMenuContainer.classList.toggle("is-pinned", pinned);
            sectorMenuTrigger.setAttribute("aria-expanded", String(isVisible));
            sectorMenuPanel.setAttribute("aria-hidden", String(!isVisible));
        };

        const openSectorMenu = (pinned = false) => {
            clearSectorMenuCloseTimer();
            setSectorMenuState(true, pinned);
        };

        const closeSectorMenu = (force = false) => {
            clearSectorMenuCloseTimer();

            if (isSectorMenuPinned && !force) {
                return;
            }

            setSectorMenuState(false, false);
        };

        const scheduleSectorMenuClose = () => {
            clearSectorMenuCloseTimer();

            if (!desktopMenuQuery.matches || isSectorMenuPinned) {
                return;
            }

            sectorMenuCloseTimer = window.setTimeout(() => {
                closeSectorMenu(true);
            }, 80);
        };

        if (menuToggle && nav) {
            menuToggle.addEventListener("click", () => {
                const isOpen = header.classList.toggle("menu-open");
                menuToggle.setAttribute("aria-expanded", String(isOpen));

                if (!isOpen) {
                    closeSectorMenu(true);
                }
            });

            nav.querySelectorAll("a").forEach((link) => {
                link.addEventListener("click", () => {
                    closeSectorMenu(true);
                    header.classList.remove("menu-open");
                    menuToggle.setAttribute("aria-expanded", "false");
                });
            });
        }

        if (sectorMenuContainer && sectorMenuTrigger && sectorMenuPanel) {
            const handleSectorMenuFocusOut = (event) => {
                if (isSectorMenuPinned) {
                    return;
                }

                const nextTarget = event.relatedTarget;

                if (nextTarget && (sectorMenuContainer.contains(nextTarget) || sectorMenuPanel.contains(nextTarget))) {
                    return;
                }

                closeSectorMenu(true);
            };

            sectorMenuContainer.addEventListener("mouseenter", () => {
                if (desktopMenuQuery.matches) {
                    openSectorMenu(isSectorMenuPinned);
                }
            });

            sectorMenuContainer.addEventListener("mouseleave", () => {
                scheduleSectorMenuClose();
            });

            sectorMenuPanel.addEventListener("mouseenter", () => {
                if (desktopMenuQuery.matches) {
                    clearSectorMenuCloseTimer();
                    openSectorMenu(isSectorMenuPinned);
                }
            });

            sectorMenuPanel.addEventListener("mouseleave", () => {
                scheduleSectorMenuClose();
            });

            sectorMenuTrigger.addEventListener("click", () => {
                const isVisible = header.classList.contains("sector-menu-visible");

                if (isVisible && isSectorMenuPinned) {
                    closeSectorMenu(true);
                    return;
                }

                openSectorMenu(true);
            });

            sectorMenuTrigger.addEventListener("focus", () => {
                if (desktopMenuQuery.matches) {
                    openSectorMenu(isSectorMenuPinned);
                }
            });

            sectorMenuContainer.addEventListener("focusout", handleSectorMenuFocusOut);
            sectorMenuPanel.addEventListener("focusout", handleSectorMenuFocusOut);

            sectorMenuPanel.querySelectorAll(".sector-menu__card").forEach((link) => {
                link.addEventListener("click", () => {
                    closeSectorMenu(true);
                    header.classList.remove("menu-open");
                    menuToggle?.setAttribute("aria-expanded", "false");
                });
            });

            desktopMenuQuery.addEventListener("change", () => {
                closeSectorMenu(true);
            });

            document.addEventListener("keydown", (event) => {
                if (event.key === "Escape") {
                    closeSectorMenu(true);
                }
            });
        }

        window.addEventListener("resize", syncHeader);
        window.addEventListener("scroll", syncHeader, { passive: true });
        syncHeader();
    })();
</script>
