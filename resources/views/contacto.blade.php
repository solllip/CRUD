{{--
	Archivo: resources/views/contacto.blade.php
	Tipo: Vista publica
	Proposito: Renderiza la vista publica de 'Contacto' para el sitio web.
	Variables principales: Ninguna variable dinamica requerida de forma explicita.
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Contacto - Invest In Yucatan')

@section('content')
	<link rel="stylesheet" href="{{ asset('assets/css/contacto.css') }}">

	<x-site-header :transparente="true" :letras="false" :logo="false" />
	<main>
		<section class="contact-section bg-general">
			<div class="contact-section__overlay"></div>

			<div class="container contact-section__container">
				<div class="contact-grid">
					<div class="contact-info">
						<div class="contact-info__head pt-20">
							<h2 class="contact-section__title">Estamos para escucharte</h2>
							<p class="contact-section__description">
								Envíanos un mensaje o contáctate con nosotros usando los datos de contacto de abajo. Nuestra
								prioridad es ayudarte a solucionar tus dudas.
							</p>
						</div>

						<div class="contact-data">
							<div class="contact-card bg-general-oscuro">
								<span class="contact-card__title">Teléfono</span>
								<p class="contact-card__value">999 999 9999</p>
							</div>

							<div class="contact-card bg-general-oscuro">
								<span class="contact-card__title">Teléfono</span>
								<p class="contact-card__value">999 999 9999</p>
							</div>

							<div class="contact-card contact-card--wide bg-general-oscuro">
								<span class="contact-card__title">Correo</span>
								<p class="contact-card__value">hola@investinyucatan.com</p>
							</div>
						</div>
					</div>

					<div class="form-card bg-general-oscuro">
						<form method="POST" action="" class="bg-general-oscuro">
							@csrf
							<div class="form-grid ">
								<div class="form-group">
									<label>Nombre</label>
									<input type="text" name="nombre" placeholder="Escribe tu nombre">
								</div>

								<div class="form-group">
									<label>Empresa</label>
									<input type="text" name="empresa" placeholder="Escribe tu empresa">
								</div>

								<div class="form-group">
									<label>Teléfono</label>
									<input type="text" name="telefono" placeholder="Escribe tu teléfono">
								</div>

								<div class="form-group">
									<label>Asunto</label>
									<input type="text" name="asunto" placeholder="Escribe el asunto">
								</div>

								<div class="form-group full">
									<label>Correo electrónico</label>
									<input type="email" name="email" placeholder="Escribe tu correo electrónico">
								</div>

								<div class="form-group full">
									<label>Mensaje</label>
									<textarea name="mensaje" placeholder="Escribe tu mensaje"></textarea>
								</div>
							</div>
							<button class="btn btn--primary form-submit">Enviar →</button>
						</form>
					</div>
				</div>
			</div>
		</section>
	</main>
@endsection