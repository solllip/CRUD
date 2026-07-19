{{--
    Archivo: resources/views/components/language-selector.blade.php
    Tipo: Componente reutilizable
    Proposito: Renderiza el componente 'Language Selector' para su reutilizacion en multiples vistas.
    Variables principales: $code, $id, $site_languages_active, $site_languages_all
    Nota: se utiliza en el header y footer
--}}

@props(['id' => 'lang-selector'])
<select id="{{ $id }}" class="js-translate-selector main-nav__link">
    @foreach(($site_languages_active ?? ['es', 'en', 'fr', 'de', 'zh-CN']) as $code)
        <option value="{{ $code }}">{{ ($site_languages_all ?? [])[$code] ?? $code }}</option>
    @endforeach
</select>