{{--
    Archivo: resources/views/components/site-footer.blade.php
    Tipo: Componente reutilizable
    Proposito: Renderiza el componente 'Site Footer' para su reutilizacion en multiples vistas.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<footer class="site-footer" aria-label="Pie de pagina">
    <div class="container site-footer__top">
        <div class="site-footer__brand">
            <a href="#" aria-label="Invest In Yucatan">
                <img src="{{ asset('assets/img/logos/logo.svg') }}" alt="Invest In Yucatan" class="site-footer__logo">
            </a>
        </div>

        <div class="site-footer__col">
            <h3 class="site-footer__title">Sitio</h3>
            <nav class="site-footer__links" aria-label="Enlaces del sitio">
                <a href="#">Inicio</a>
                <a href="#">¿Por qué invertir en Yucatán?</a>
                <a href="#">Industrias</a>
                <a href="#">Noticias</a>
                <a href="#">Contacto</a>
            </nav>
        </div>

        <div class="site-footer__col">
            <h3 class="site-footer__title">Contacto</h3>
            <div class="site-footer__contact">
                <a href="tel:+529999999999" class="site-footer__contact-item">
                    <span class="site-footer__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
                            <path
                                d="M6.54 5C6.6 5.89 6.75 6.75 7 7.58L5.8 8.78C5.39 7.58 5.13 6.31 5.03 5H6.54ZM16.4 17.02C17.25 17.27 18.11 17.42 19 17.47V18.96C17.69 18.87 16.42 18.61 15.22 18.2L16.4 17.02ZM7.5 3H4C3.45 3 3 3.45 3 4C3 14.49 11.51 23 22 23C22.55 23 23 22.55 23 22V18.51C23 17.96 22.55 17.51 22 17.51C20.76 17.51 19.55 17.31 18.43 16.94C18.33 16.9 18.22 16.89 18.12 16.89C17.86 16.89 17.61 16.99 17.41 17.18L15.21 19.38C12.38 17.93 10.06 15.62 8.62 12.79L10.82 10.59C11.1 10.31 11.18 9.92 11.07 9.57C10.7 8.45 10.5 7.24 10.5 6C10.5 5.45 10.05 5 9.5 5H7.5V3Z" />
                        </svg>
                    </span>
                    999 999 9999
                </a>
                <a href="mailto:info@investinyucatan.com" class="site-footer__contact-item">
                    <span class="site-footer__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
                            <path
                                d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" />
                        </svg>
                    </span>
                    info@investinyucatan.com
                </a>
            </div>
        </div>

        <div class="site-footer__col">
            <h3 class="site-footer__title">Síguenos en:</h3>
            <div class="site-footer__social">
                <a href="#" class="site-footer__social-link" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
                        <path
                            d="M22 12C22 6.49 17.51 2 12 2S2 6.49 2 12C2 16.99 5.66 21.13 10.44 21.88V14.89H7.9V12H10.44V9.8C10.44 7.29 11.93 5.89 14.22 5.89C15.31 5.89 16.45 6.08 16.45 6.08V8.55H15.19C13.95 8.55 13.56 9.31 13.56 10.1V12H16.33L15.89 14.89H13.56V21.88C18.34 21.13 22 16.99 22 12Z" />
                    </svg>
                </a>
                <a href="#" class="site-footer__social-link" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
                        <path
                            d="M7 2C4.24 2 2 4.24 2 7V17C2 19.76 4.24 22 7 22H17C19.76 22 22 19.76 22 17V7C22 4.24 19.76 2 17 2H7ZM18 4C18.55 4 19 4.45 19 5C19 5.55 18.55 6 18 6C17.45 6 17 5.55 17 5C17 4.45 17.45 4 18 4ZM12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <div class="site-footer__meta-left">
            <x-language-selector id="footerLanguageSelector" />
            <span>All Rights Reserved ©2026 Invest In Yucatán</span>
        </div>
        <div class="site-footer__meta-right">
            <a href="#">Políticas de privacidad</a>
            <a href="#">Términos y condiciones</a>
        </div>
    </div>
</footer>