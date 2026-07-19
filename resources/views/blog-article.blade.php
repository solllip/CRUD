{{--
	Archivo: resources/views/blog-article.blade.php
	Tipo: Vista publica
	Proposito: Renderiza la vista publica de 'Blog Article' para el sitio web.
	Variables principales: $next, $post, $prev
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Detalle noticia')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/blog.css') }}">
	<x-site-header :transparente="true" :letras="true" :logo="true" />

	<section class="blog-detail">

		<div class="container">
			<div class="blog-detail__hero">
				<img src="{{ $post->hero_image ? asset('storage/' . $post->hero_image) : ($post->card_image ? asset('storage/' . $post->card_image) : 'https://picsum.photos/1400/600?random=' . $post->id) }}"
					alt="{{ $post->title }}">
			</div>

		</div>
		<div class="container blog-detail__container">
			<div class="blog-detail__content">
				<h1 class="blog-detail__title">
					{{ $post->title }}
				</h1>

				<div class="blog-detail__meta">
					<span>{{ optional($post->published_at)->format('d/m/Y') }}</span>
					<span class="divider"></span>
					<span>Fuente: {{ $post->source }}</span>
				</div>

				<a href="{{ route('blog.index') }}" class="blog-detail__back">
					Regresar a las noticias
				</a>

				<hr class="blog-detail__separator">

				<h2 class="blog-detail__subtitle">
					{{ $post->subtitle }}
				</h2>

				{!! $post->body_html !!}

				@if($post->body_image)
					<div class="blog-detail__image">
						<img src="{{ asset('storage/' . $post->body_image) }}" alt="{{ $post->title }}">
					</div>
				@endif

				<div class="blog-detail__nav">
					<a href="{{ $prev ? route('blog.show', $prev->slug) : '#' }}" class="blog-detail__btn">Anterior nota</a>
					<a href="{{ $next ? route('blog.show', $next->slug) : '#' }}" class="blog-detail__btn">Siguiente
						nota</a>
				</div>

			</div>

		</div>
	</section>
@endsection