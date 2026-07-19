{{--
	Archivo: resources/views/oferta-industrial.blade.php
	Tipo: Vista publica
	Proposito: Renderiza la vista publica de 'Oferta Industrial' para el sitio web.
	Variables principales: Ninguna variable dinamica requerida de forma explicita.
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Incentivos - Invest In Yucatan')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/oferta.css') }}">
	<x-site-header :transparente="true" :letras="false" :logo="false" />
	<main>

		<section class="hero" id="hero">
			<div class="hero__bg" style="background-image: url('{{ asset("assets/img/oferta/hero.jpg") }}');"></div>

			<div class="hero__overlay" aria-hidden="true"></div>
			<div class="hero__pattern" aria-hidden="true"></div>

			<div class="container hero__content">
				<div class="hero__copy">
					<h1 class="hero__title">
						Oferta industrial y ubicación<br>
						estratégica para la inversión
					</h1>
					<p class="hero__description">
						El estado cuenta con infraestructura industrial y condiciones territoriales que permiten la
						instalación y expansión de proyectos productivos, en su entorno de estabilidad, conectividad y
						desarrollo planificado.
					</p>
				</div>


			</div>
		</section>

		<section class="discover pb-0" aria-label="Descubre Yucatan">
			<div class="container discover__container">

				<img class="discover__mark" aria-hidden="true" src="{{ asset('assets/img/logos/Isotipo.svg') }}" alt=""
					srcset="">

				<h2 class="discover__title">
					Gran red de
					<span>infraestructura</span>
				</h2>

				<div class="discover__text">
					<p class="p-20">
						Yucatán cuenta con una infraestructura industrial integrada por parques industriales, parques
						logísticos , naves industriales y espacios productivos, así como reservas de suelo con vocación
						industrial.
					</p>
					<p class="p-20">
						Esta infraestructura se desarrolla en distintos puntos del territorio y se articula con proyectos
						estratégicos del Renacimiento Maya, orientados a mejorar la conectividad, la disponibilidad de
						servicios y las condiciones para el desarrollo industrial.
					</p>
				</div>
			</div>
		</section>

		<section class="workforce" aria-label="Fuerza laboral en Yucatan">
			<div class="container">

				<div class="workforce__grid workforce__grid--top">
					<article class="workforce-card">
						<h3 class="workforce-card__value">+12</h3>
						<p class="workforce-card__label">Parques industriales</p>
					</article>
					<article class="workforce-card">
						<h3 class="workforce-card__value">+10</h3>
						<p class="workforce-card__label">Polos del bienestar</p>
					</article>
					<article class="workforce-card">
						<h3 class="workforce-card__value">+1,200 m2</h3>
						<p class="workforce-card__label">Espacios industriales </p>
					</article>
				</div>
			</div>
		</section>

		<section class="map-section">
			<img src="{{ asset('assets/img/oferta/map.jpg') }}" alt="Mapa Yucatán" class="map-section__img">
		</section>


		<section class="incentives incentives--dark mt-100" aria-label="Incentivos financieros para tu empresa">
			<div class="container">
				<article class="incentives-card">
					<div class="incentives-card__content">
						<img class="incentives-card__plus" aria-hidden="true"
							src="{{ asset('assets/img/home/iconos/plus.svg') }}" alt="Incentivos financieros" srcset="">
						<h2 class="incentives-card__title">
							&iquest;Buscas incentivos financieros para tu empresa?
						</h2>
						<p class="incentives-card__text">
							Conoce nuestros incentivos y haz que tu negocio crezca en Yucatan
						</p>
						<a href="#" class="btn btn--incentives">
							Ver Incentivos
							<span class="btn__icon" aria-hidden="true">&rarr;</span>
						</a>
					</div>

					<div class="incentives-card__media">
						<div class="incentives-card__media-cut">
							<img class="incentives-card__image" src="{{ asset('assets/img/home/Section 13.png') }}"
								alt="Puerto y gruas de carga">
						</div>
					</div>
				</article>
			</div>
		</section>
	</main>
@endsection