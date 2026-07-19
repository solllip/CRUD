{{--
    Archivo: resources/views/layouts/app.blade.php
    Tipo: Plantilla de maquetacion
    Proposito: Define la estructura base de la interfaz para la seccion 'App'.
    Variables principales: $site_languages_active, $siteTranslateLanguages
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Invest In Yucatan')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/layout.css') }}">
</head>

<body>
    <div id="google_translate_element" style="display:none"></div>
    @yield('content')

    <x-site-footer />
    @php($siteTranslateLanguages = $site_languages_active ?? ['es', 'en', 'fr', 'de', 'zh-CN'])
    <script>
        window.siteTranslateLanguages = @json($siteTranslateLanguages);
        window.googleTranslateElementInit = function () {
            new google.translate.TranslateElement({ pageLanguage: 'es', autoDisplay: false, includedLanguages: window.siteTranslateLanguages.join(',') }, 'google_translate_element');
            const domains = () => {
                const h = location.hostname.split('.');
                const list = new Set(['', location.hostname, '.' + location.hostname]);
                for (let i = 0; i < h.length - 1; i++) {
                    const d = h.slice(i).join('.');
                    list.add(d);
                    list.add('.' + d);
                }
                return [...list];
            };
            const write = (lang) => {
                const v = '/es/' + lang;
                domains().forEach(d => {
                    document.cookie = 'googtrans=' + v + ';path=/;SameSite=Lax' + (d ? ';domain=' + d : '');
                });
                localStorage.setItem('googtrans', v);
                sessionStorage.setItem('googtrans', v);
            };
            const clear = () => {
                domains().forEach(d => {
                    document.cookie = 'googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/;SameSite=Lax' + (d ? ';domain=' + d : '');
                });
                localStorage.removeItem('googtrans');
                sessionStorage.removeItem('googtrans');
            };
            const read = () => {
                const m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
                const v = m ? decodeURIComponent(m[1]) : (localStorage.getItem('googtrans') || sessionStorage.getItem('googtrans'));
                if (!v) return 'es';
                const p = v.split('/');
                return p[p.length - 1] || 'es';
            };
            const sync = (lang) => document.querySelectorAll('.js-translate-selector').forEach(s => s.value = lang);
            const apply = (lang) => {
                if (lang === 'es') {
                    clear();
                    write('es');
                } else {
                    write(lang);
                }
                sync(lang);
                const cleanUrl = location.pathname + location.search;
                location.replace(cleanUrl);
            };
            const current = read();
            sync(window.siteTranslateLanguages.includes(current) ? current : 'es');
            document.querySelectorAll('.js-translate-selector').forEach(s => s.addEventListener('change', e => apply(e.target.value)));
        };
    </script>
    <script>
        (() => {
            const hideGoogleBar = () => {
                document.querySelectorAll('iframe.goog-te-banner-frame, iframe.goog-te-menu-frame, iframe.goog-te-balloon-frame').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.skiptranslate, .goog-te-banner-frame, .goog-te-balloon-frame, .goog-tooltip, .goog-tooltip:hover, .goog-text-highlight').forEach(el => el.style.display = 'none');
                document.documentElement.style.top = '0px';
                document.body.style.top = '0px';
                document.body.style.position = 'static';
            };
            new MutationObserver(hideGoogleBar).observe(document.documentElement, { childList: true, subtree: true, attributes: true });
            setInterval(hideGoogleBar, 500);
            hideGoogleBar();
        })();
    </script>

    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>

</html>