{{--
    Archivo: resources/views/aeroespacial.blade.php
    Tipo: Vista publica
    Proposito: Renderiza la vista publica de 'Aeroespacial' para el sitio web.
    Variables principales: Ninguna variable dinamica requerida de forma explicita.
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Incentivos - Invest In Yucatan')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/incentivos.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/aeroespacial.css') }}">

	<x-site-header :transparente="true" :letras="false" :logo="false" />
	<main>
		<section class="hero bg-121212" id="hero">
			<div class="container hero__content">
				<div class="hero__copy">
					<p class="title-t1">Impuesto Estatal sobre la nómina</p>
					<h1 class="hero__title color-white">
						Precisión que <br> conecta al <br> mundo
					</h1>
					<p class="hero__description color-white">
						El sector aeroespacial de Yucatán está consolidándose dentro de una cadena de valor altamente
						especializada, donde la ingeniería de precisión, los procesos certificados y la manufactura avanzada
						convergen para abastecer a los principales mercados de Norteamérica y el resto del mundo. Desde el
						diseño y acabado de componentes críticos hasta su integración en sistemas aeronáuticos, el estado
						ofrece talento calificado, estándares internacionales y una ubicación estratégica que facilita la
						conexión eficiente con Norteamérica, Europa y América Latina.
					</p>
				</div>

				<div class="hero__image-container">
					<img class="hero__image" src="{{ asset('/assets/img/aeroespacial/hero.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="discover pb-0" aria-label="Descubre Yucatan">
			<div class="container discover__container">

				<img class="discover__mark" aria-hidden="true" src="{{ asset('assets/img/logos/Isotipo.svg') }}" alt=""
					srcset="">

				<h2 class="discover__title">
					Ventajas competitivas
					<span></span>
				</h2>

				<div class="discover__text">
					<p class="p-20">
						Yucatán se consolida como un destino emergente y competitivo para la industria aeroespacial al
						combinar talento especializado certificado bajo estándares internacionales, capacidades avanzadas de
						manufactura de precisión y una ubicación estratégica que optimiza la conexión con mercados clave en
						Norteamérica, Europa y América Latina. Este ecosistema se fortalece con un entorno de seguridad,
						estabilidad institucional y una estrecha vinculación entre gobierno, academia e industria,
						facilitando la integración a cadenas globales de suministro y la atracción de inversiones de
						empresas líderes, posicionando al estado como un hub en crecimiento dentro de segmentos de alto
						valor agregado. 
					</p>

					<a href="#" class="btn btn--primary mt-20">
						Incentivos
						<span class="btn__icon" aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>
		</section>
		<x-caroucel />
	</main>
@endsection

