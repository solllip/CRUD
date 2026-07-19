{{--
	Archivo: resources/views/blog.blade.php
	Tipo: Vista publica
	Proposito: Renderiza la vista publica de 'Blog' para el sitio web.
	Variables principales: $post, $posts, $settings
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Blog - Invest In Yucatan')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/blog.css') }}">

	<x-site-header :transparente="false" :letras="true" :logo="true" />

	<main>
		<section class="blog-section">
			<div class="container">
				<div class="blog-header">
					<h2 class="blog-title">
						{{ $settings->title ?? 'Conoce las últimas noticias' }}<br>
						<span>{{ $settings->highlight ?? 'sobre Yucatán' }}</span>
					</h2>
				</div>

				<div class="blog-grid">
					@foreach ($posts as $post)
						<a href="{{ route('blog.show', $post->slug) }}">
							<article class="blog-card">
								<div class="blog-card__image">
									<img src="{{ $post->card_image ? asset('storage/' . $post->card_image) : ($post->hero_image ? asset('storage/' . $post->hero_image) : 'https://picsum.photos/800/400?' . $post->id) }}"
										alt="{{ $post->title }}">
								</div>
								<div class="blog-card__content bg-naranja-oscuro">
									<h3 class="blog-card__title">{{ $post->title }}</h3>
									<p class="blog-card__text">{{ $post->card_excerpt }}</p>
								</div>
							</article>
						</a>
					@endforeach
				</div>
			</div>
		</section>
	</main>
@endsection