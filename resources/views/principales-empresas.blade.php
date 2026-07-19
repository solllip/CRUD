{{--
    Archivo: resources/views/principales-empresas.blade.php
    Tipo: Vista publica
    Proposito: Muestra la pagina de principales empresas con una imagen administrable.
    Variables principales: $section
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Principales empresas - Invest In Yucatan')

@section('content')
    <x-site-header :transparente="false" :letras="true" :logo="true" />

    <main class="companies-page">
        <section class="companies-page__hero" aria-label="Principales empresas operando en Yucatan">
            <div class="container companies-page__container">
                <h1 class="companies-page__title">
                    Conoce las principales<br>
                    <span>empresas operando en Yucatán</span>
                </h1>

                <a href="{{ url('/') }}" class="companies-page__back">
                    <span aria-hidden="true">&larr;</span>
                    Regresar
                </a>

                <div class="companies-page__image-wrap">
                    @if($section?->pageImageUrl())
                        <img class="companies-page__image" src="{{ $section->pageImageUrl() }}"
                            alt="Principales empresas operando en Yucatán">
                    @else
                        <div class="companies-page__empty">
                            Imagen de principales empresas pendiente de cargar.
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection
