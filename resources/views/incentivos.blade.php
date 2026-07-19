{{--
	Archivo: resources/views/incentivos.blade.php
	Tipo: Vista publica
	Proposito: Renderiza la vista publica de 'Incentivos' para el sitio web.
	Variables principales: Ninguna variable dinamica requerida de forma explicita.
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Incentivos - Invest In Yucatan')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/incentivos.css') }}">

	<x-site-header :transparente="true" :letras="true" :logo="true" />
	<main>
		<section class="hero" id="hero">
			<div class="container hero__content">
				<div class="hero__copy">
					<h1 class="hero__title">
						Un lugar <br>
						atractivo para <br>
						invertir
					</h1>
					<p class="hero__description">
						Yucatán se ha convertido en uno de los destinos más atractivos para invertir en México gracias a su
						combinación única de seguridad, estabilidad y crecimiento sostenido. Hoy Yucatán recibe más de
						10,000 contenedores al mes en el puerto de progreso.
					</p>
					<a href="#" class="btn btn--primary">
						¿Quieres incentivos personalizados?
						<span class="btn__icon" aria-hidden="true">&rarr;</span>
					</a>
				</div>

				<div class="hero__image-container">
					<img class="hero__image d-sm-none" src="{{ asset('/assets/img/incentivos/hero.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="discover" aria-label="Descubre Yucatan">
			<div class="container">

				<div class="incentivos__container">
					<img class="discover__mark" aria-hidden="true" src="{{ asset('assets/img/logos/Isotipo.svg') }}" alt=""
						srcset="">

					<h2 class="discover__title">
						Descubre los diferentes tipos de <br>
						<span>incentivos que tenemos para ti</span>
					</h2>
				</div>
				<div class="attractive-grid">
					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/incentivos/card 1.jpg') }}"
							alt="Ventajas competitivas">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="incentivos-card__title p-30">Impuesto Estatal sobre la Nómina (ISN)</h3>
							<a href="#" class="btn btn--primary btn--white">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/incentivos/card 2.jpg') }}"
							alt="Conectividad y logistica">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="incentivos-card__title p-30">Apoyo para el desarrollo de talento</h3>
							<a href="#" class="btn btn--primary btn--white">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/incentivos/card 3.jpg') }}"
							alt="Talento humano">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="incentivos-card__title p-30">Facilitación Institucional e Infraestructura (Soft
								Landing)</h3>
							<a href="#" class="btn btn--primary btn--white">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>
				</div>
			</div>
		</section>

		<section class="cargo-types" aria-label="Exención del impuesto sobre la nómina">
			<div class="container">
				<div class="cargo-types__layout">
					<div class="cargo-types__content">
						<p class="title-t1">Impuesto Estatal sobre la nómina</p>
						<h2 class="cargo-types__title"> <span>Exención </span> del impuesto sobre la nómina</h2>
						<p class="description__intro p-18">
							De conformidad con el Artículo 27 A de la Ley General de Hacienda del Estado de Yucatán, las
							empresas pueden acceder a una exención del 100% del Impuesto Sobre Nómina durante su primer año
							de operaciones en el estado.
						</p>
						<p class="description__intro p-18">
							Este incentivo permite reducir los costos laborales iniciales y facilitar la fase de arranque y
							consolidación de nuevas
							operaciones.
						</p>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ asset('assets/img/incentivos/seccion 3.jpg') }}"
							alt="Exención del impuesto sobre la nómina">
					</div>
				</div>
			</div>
		</section>

		<section class="cargo-types bg-F6F6F6 pt-100" aria-label="Exención del impuesto sobre la nómina">
			<div class="container">
				<div class="cargo-types__layout">
					<div class="cargo-types__content">
						<p class="title-t1">Apoyo para el desarrollo de talento</p>
						<h2 class="cargo-types__title"> <span>Atracción y desarrollo </span>de talento</h2>
						<p class="description__intro p-18">
							El Gobierno del Estado de Yucatán ofrece mecanismos de apoyo para la atracción, formación y
							escalamiento de talento, facilitando la conformación de equipos operativos para empresas del
							sector de servicios.
						</p>

						<div class="cargo-types__drops">
							<article class="cargo-drop">
								<h3 class="cargo-drop__tiitle">Reclutamiento y vinculación de talento</h3>
								<p class="cargo-drop__info">
								</p>
							</article>

							<article class="cargo-drop">
								<h3 class="cargo-drop__tiitle">Programas de capacitación subsidiados</h3>
							</article>

							<article class="cargo-drop">
								<h3 class="cargo-drop__tiitle">Apoyo de contratación masiva</h3>
							</article>
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ asset('assets/img/incentivos/seccion 4.jpg') }}"
							alt="Exención del impuesto sobre la nómina">
					</div>
				</div>
			</div>
		</section>

		<section class="cargo-types pt-100" aria-label="Puesta en marcha de proyectos de inversión.">
			<div class="container">
				<div class="cargo-types__layout">
					<div class="cargo-types__content">
						<p class="title-t1">Facilitación Institucional e Infraestructura (Soft Landing)</p>
						<h2 class="cargo-types__title"> <span>Puesta en marcha </span>de proyectos de inversión.</h2>
						<p class="description__intro p-18">
							El Gobierno del Estado brinda acompañamiento institucional para facilitar la instalación y
							puesta en marcha de nuevos proyectos de inversión.
						</p>

						<div class="cargo-types__drops">
							<article class="cargo-drop">
								<h3 class="cargo-drop__tiitle">Coordinación interinstitucional</h3>
								<p class="cargo-drop__info">
								</p>
							</article>

							<article class="cargo-drop">
								<h3 class="cargo-drop__tiitle">Asistencia en la selección de sitio</h3>
							</article>
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ asset('assets/img/incentivos/seccion 5.jpg') }}"
							alt="Exención del impuesto sobre la nómina">
					</div>
				</div>
			</div>
		</section>



		<section class="form-section">
			<div class="form-section__overlay"></div>

			<div class="container form-section__container">
				<div class="form-section__header">
					<h2 class="form-section__title">
						¿Cuál incentivo es mejor<br>para tu negocio?
					</h2>

					<p class="form-section__description">
						El Gobierno del Estado de Yucatán, a través de la Secretaría de Economía y Trabajo, invita al sector
						empresarial a compartir propuestas e iniciativas que puedan integrarse a la Estrategia de Promoción
						y Atracción de Inversiones 2026.
					</p>

					<p class="form-section__description">
						Su participación permitirá fortalecer la colaboración público-privada para potenciar la presencia de
						Yucatán en ferias, misiones económicas y proyectos estratégicos de inversión nacional e
						internacional.
					</p>
				</div>

				<div class="form-card">
					<p class="form-card__intro">
						Por favor, completa el siguiente formulario con la información más detallada posible.
					</p>

					<form method="POST" action="">
						@csrf

						<div class="form-grid">
							<div class="form-group full">
								<label>Nombre</label>
								<input type="text" name="nombre" placeholder="Escribe tu nombre y apellidos">
							</div>

							<div class="form-group">
								<label>Teléfono</label>
								<input type="text" name="telefono" placeholder="Escribe tu teléfono">
							</div>

							<div class="form-group">
								<label>Cargo</label>
								<input type="text" name="cargo" placeholder="Escribe tu cargo">
							</div>

							<div class="form-group full">
								<label>Correo electrónico</label>
								<input type="email" name="email" placeholder="Escribe tu correo electrónico">
							</div>

							<div class="form-group">
								<label>Sector de la empresa</label>
								<select name="sector">
									<option>Selecciona una opción</option>
								</select>
							</div>

							<div class="form-group">
								<label>Tipo de proyecto</label>
								<select name="tipo_proyecto">
									<option>Selecciona una opción</option>
								</select>
							</div>

							<div class="form-group">
								<label>Etapa del proyecto</label>
								<select name="etapa">
									<option>Selecciona una opción</option>
								</select>
							</div>

							<div class="form-group">
								<label>Municipio o zona de interés</label>
								<select name="zona">
									<option>Selecciona una opción</option>
								</select>
							</div>

							<div class="form-group">
								<label>Monto estimado de inversión</label>
								<select name="monto">
									<option>Menos de $1M USD</option>
								</select>
							</div>

							<div class="form-group">
								<label>Empleos estimados a generar</label>
								<select name="empleos">
									<option>1-10</option>
								</select>
							</div>

							<div class="form-group full">
								<label>Describe brevemente tu proyecto</label>
								<textarea name="descripcion" placeholder="Escribe la descripción de tu proyecto"></textarea>
							</div>
						</div>

						<button class="btn btn--primary form-submit">
							Enviar →
						</button>
					</form>
				</div>
			</div>
		</section>
	</main>
@endsection