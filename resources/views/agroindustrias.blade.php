{{--
    Archivo: resources/views/agroindustrias.blade.php
    Tipo: Vista publica
    Proposito: Renderiza la vista publica de 'Agroindustrias' para el sitio web.
    Variables principales: $content, $i, $sector
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', $sector->title . ' - Invest In Yucatan')

@php
    /**
     * Agrupa únicamente las ventajas competitivas configuradas para que la vista
     * publique solo los bloques con contenido y pueda distribuirlos por fila.
     */
    $competitiveAdvantages = collect(range(1, 6))
        ->map(function ($index) use ($content) {
            $icon = $content["sec2_card{$index}_icon"] ?? null;
            $paragraph = trim((string) ($content["sec2_card{$index}_paragraph"] ?? ''));

            if ($icon === null && $paragraph === '') {
                return null;
            }

            return [
                'icon' => $icon,
                'paragraph' => $paragraph,
            ];
        })
        ->filter()
        ->values();

    $advantagesCount = $competitiveAdvantages->count();
    $advantagesGridSpans = match ($advantagesCount) {
        1 => [12],
        2 => [6, 6],
        3 => [4, 4, 4],
        4 => [4, 4, 4, 12],
        5 => [4, 4, 4, 6, 6],
        default => array_fill(0, max($advantagesCount, 0), 4),
    };

    $showCompetitiveButton = (bool) ($content['sec2_button_show'] ?? (!empty($content['sec2_button_text']) || !empty($content['sec2_button_url'])));
    $carouselImages = collect($content['carousel_images'] ?? [])
        ->filter(fn ($path) => is_string($path) && $path !== '')
        ->values();
@endphp

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/incentivos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aeroespacial.css') }}">
    <x-site-header :transparente="true" :letras="false" :logo="false" />

    <main>
        <section class="hero bg-121212" id="hero">
            <div class="container hero__content">
                <div class="hero__copy">
                    <p class="title-t1">{{ $content['hero_top_text'] ?? '' }}</p>
                    <h1 class="hero__title color-white">{!! nl2br(e($content['hero_title'] ?? $sector->title)) !!}</h1>
                    <p class="hero__description color-white">{{ $content['hero_paragraph'] ?? '' }}</p>
                </div>
                <div class="hero__image-container">
                    @if(!empty($content['hero_image']))
                        <img class="hero__image" src="{{ asset('storage/' . $content['hero_image']) }}"
                            alt="{{ $sector->title }}">
                    @endif
                </div>
            </div>
        </section>
        <section class="discover" aria-label="Descubre Yucatan">
            <div class="container discover__container">
                @if(!empty($content['discover_logo_image']))
                    <img class="discover__mark" aria-hidden="true" src="{{ asset('storage/'.$content['discover_logo_image']) }}" alt="">
                @endif
                <h2 class="discover__title">
                    {{ $content['discover_title'] ?? '' }}
                    <span>{{ $content['discover_title_span'] ?? '' }}</span>
                </h2>
                <div class="discover__text">
                    <p class="p-20">{{ $content['discover_paragraph'] ?? '' }}</p>
                </div>
            </div>
        </section>
        <section class="industrial">
            @if($advantagesCount > 0)
                <div class="container">
                    <div class="grid grid--advantages grid--advantages-{{ $advantagesCount }}">
                        @foreach($competitiveAdvantages as $index => $advantage)
                            <div class="card advantage-card advantage-card--span-{{ $advantagesGridSpans[$index] ?? 4 }}">
                                <div class="icon">
                                    @if(!empty($advantage['icon']))
                                        <img class="hero__image" src="{{ asset('storage/' . $advantage['icon']) }}" alt="">
                                    @endif
                                </div>
                                <p>{{ $advantage['paragraph'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($showCompetitiveButton && (!empty($content['sec2_button_text']) || !empty($content['sec2_button_url'])))
                <div class="container t-center">
                    <a href="{{ $content['sec2_button_url'] ?? '#' }}" class="btn btn--primary mt-20 t-center">
                        {{ $content['sec2_button_text'] ?? 'Ver más' }}
                        <span class="btn__icon" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif
        </section>
        <section class="connectivity mt-20" aria-label="{{ $sector->title }}">
            <div class="connectivity__canvas connectivity__canvas-agroindustria" @if(!empty($content['connectivity_bg_image']))style="background-image:linear-gradient(180deg,rgba(23,20,32,.22) 0%,rgba(8,15,22,.46) 100%),url('{{ asset('storage/'.$content['connectivity_bg_image']) }}') !important"@endif>
                <article class="connectivity__panel connectivity__panel-template">
                    <h2 class="connectivity__title">{{ $content['sec3_title'] ?? '' }}</h2>
                    <p class="connectivity__text p-20 mb-20">{{ $content['sec3_paragraph'] ?? '' }}</p>
                    <section class="stats">
                        <div class="stats__grid">
                            @for($i = 1; $i <= 3; $i++)
                                <div class="stats__card">
                                    <h4 class="stats__title title-sectores">{{ $content["sec4_card{$i}_title"] ?? '' }}</h4>
                                    <h5 class="stats__title color-white subtitle-sectores">{{ $content["sec4_card{$i}_subtitle"] ?? '' }}</h5>
                                    <p class="stats__text">{{ $content["sec4_card{$i}_text"] ?? '' }}</p>
                                </div>
                            @endfor
                        </div>
                    </section>
                </article>
            </div>
        </section>
        @if($sector->show_carousel && $carouselImages->isNotEmpty())
            <x-caroucel :images="$carouselImages->all()" />
        @endif
    </main>
@endsection

