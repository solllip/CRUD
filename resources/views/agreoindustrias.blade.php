{{--
    Archivo: resources/views/agreoindustrias.blade.php
    Tipo: Vista publica
    Proposito: Renderiza la vista publica de 'Agreoindustrias' para el sitio web.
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
					<p class="title-t1">agroindustria</p>
					<h1 class="hero__title color-white">
						Cadena de valor <br> de talla global
					</h1>
					<p class="hero__description color-white">
						Invertir en nuestro sector agroalimentario significa integrarse a un ecosistema maduro que domina
						todo el proceso: desde la cosecha en tierras fértiles hasta la exportación a los mercados más
						rentables de Norteamérica.
					</p>
				</div>

				<div class="hero__image-container">
					<img class="hero__image" src="{{ asset('/assets/img/agroindustrias/hero.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="discover " aria-label="Descubre Yucatan">
			<div class="container discover__container">

				<img class="discover__mark" aria-hidden="true" src="{{ asset('assets/img/logos/Isotipo.svg') }}" alt=""
					srcset="">

				<h2 class="discover__title">
					De la tierra a la
					<span>industria</span>
				</h2>

				<div class="discover__text">
					<p class="p-20">
						Contamos con una sólida base agrícola especializada en cítricos (naranja, limón), maíz y hortalizas.
						Esta materia prima alimenta directamente a nuestra industria de transformación para la elaboración
						de harinas, aceites vegetales, condimentos y alimentos procesados de alto valor agregado.
					</p>


				</div>
			</div>
		</section>


		<section class="industrial">
			<div class="container">

				
				<div class="card main">
					<div class="icon"><img class="hero__image" src="{{ asset('/assets/img/agroindustrias/icon.png') }}"
							alt="Icono de agroindustria"></div>
					<p>
						Procesamiento industrial con exportación directa a Asia, Europa y Norteamérica.
					</p>
				</div>

				
				<div class="grid">
					<div class="card">
						<div class="icon">
							<img class="hero__image" src="{{ asset('/assets/img/agroindustrias/icon.png') }}"
								alt="Icono de agroindustria">
						</div>
						<p>
							Principal exportador de cerdo de México hacia Japón y China.
						</p>
					</div>

					<div class="card">
						<div class="icon">
							<img class="hero__image" src="{{ asset('/assets/img/agroindustrias/icon.png') }}"
								alt="Icono de agroindustria">
						</div>
						<p>
							Talento industrial y empresas tractoras de escala global consolidadas.
						</p>
					</div>

					<div class="card">
						<div class="icon">
							<img class="hero__image" src="{{ asset('/assets/img/agroindustrias/icon.png') }}"
								alt="Icono de agroindustria">
						</div>
						<p>
							Acceso logístico directo a Norteamérica, Europa y el Caribe.
						</p>
					</div>
				</div>

			</div>
			<div class="container t-center">
				<a href="#" class="btn btn--primary mt-20 t-center">
					conoce los incentivos
					<span class="btn__icon" aria-hidden="true">&rarr;</span>
				</a>
			</div>
		</section>

		<section class="connectivity mt-20" aria-label="Conectividad estrategica">
			<div class="connectivity__canvas connectivity__canvas-agroindustria" style="background-image: linear-gradient(180deg, rgba(23, 20, 32, 0.22) 0%, rgba(8, 15, 22, 0.46) 100%), url(../img/agroindustrias/bg-test.jpg) !important">
				<article class="connectivity__panel connectivity__panel-template">
					<h2 class="connectivity__title">Alcance internacional</h2>
					<p class="connectivity__text p-20">
						La producción abastece industrias de gran escala —panificación, cervecerías, cadenas de alimentos—
						con presencia dominante en CDMX, Jalisco y Baja California. En el mercado internacional, el acceso
						vía Puerto Progreso conecta directamente con la Costa Este de EE.UU., Canadá, el Caribe y
						Centroamérica. La miel de Yucatán lidera exportaciones hacia Alemania.
					</p>

					<section class="stats">
						<div class="stats__grid">

							<div class="stats__card">
								<h3 class="stats__number">+80</h3>
								<h4 class="stats__title">Empresas agroindustriales</h4>
								<p class="stats__text">Procesamiento y transformación de alimentos.</p>
							</div>

							<div class="stats__card">
								<h3 class="stats__number">+20,000</h3>
								<h4 class="stats__title">Trabajadores directos</h4>
								<p class="stats__text">Base laboral industrial del sector.</p>
							</div>

							<div class="stats__card">
								<h3 class="stats__number">#1</h3>
								<h4 class="stats__title">Exportador porcícola</h4>
								<p class="stats__text">Carne de cerdo hacia Japón y China.</p>
							</div>

						</div>
					</section>
				</article>
			</div>
		</section>
		<x-caroucel />
	</main>
@endsection

