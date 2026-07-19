{{--
    Archivo: resources/views/sectores/index.blade.php
    Tipo: Vista publica
    Proposito: Renderiza la vista publica de 'Index' para el sitio web.
    Variables principales: $sector, $sectors
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Sectores - Invest In Yucatan')

@section('content')
    <x-site-header :transparente="false" :letras="true" :logo="true" />
    <main class="container py-5">
        <h1 class="mb-4">Sectores</h1>
        <div class="row g-4">
            @forelse($sectors as $sector)
                <div class="col-md-4">
                    <a href="{{ route('sectores.public.show', $sector->slug) }}"
                        class="d-block border rounded p-3 text-decoration-none text-dark">
                        @if($sector->menu_background_image)
                            <img src="{{ asset('storage/' . $sector->menu_background_image) }}" alt="{{ $sector->title }}"
                                class="w-100 rounded mb-3" style="height:180px;object-fit:cover;">
                        @endif
                        <h2 class="h5 mb-0">{{ $sector->title }}</h2>
                    </a>
                </div>
            @empty
                <p>No hay sectores disponibles.</p>
            @endforelse
        </div>
    </main>
@endsection