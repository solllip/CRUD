{{--
Archivo: resources/views/index.blade.php
Tipo: Vista publica
Proposito: Renderiza la vista publica de 'Index' para el sitio web.
Variables principales: $activeTab, $aerea, $b1, $b2, $b3, $b4, $b5, $banner1, $banner1ColorFondo, $banner3,
$banner3ColorFondo, $banners, $beneficios, $bloques, $carretera, $cfg, $col, $conectividadAltInicial, $conectividades,
$conectividadFallbackImage, $conectividadImagenInicial, $conectividadInternacional, $conectividadItems,
$conectividadPrimerItem, $hero, $i, $i1, $i2, $i3, $i4, $i5, $indicadores, $intermodalidad, $intermodalidadAltInicial,
$intermodalidadFallbackImage, $intermodalidadImagenInicial, $intermodalidadItems, $intermodalidadPrimerItem, $item,
$itemImage, $k, $loop, $maritima, $mercadoCompetitivos, $model, $proyectosAltInicial, $proyectosFallbackImage,
$proyectosImagenInicial, $proyectosInfraestructura, $proyectosItems, $proyectosPrimerItem, $tabConfig, $tren,
$trenAltInicial, $trenFallbackImage, $trenImagenInicial, $trenItems, $trenPrimerItem, $type
Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

@extends('layouts.app')

@section('title', 'Incentivos - Invest In Yucatan')

@section('content')

	<x-site-header :transparente="true" :letras="false" :logo="false" />
	<main>
		<section class="hero" id="hero">
			<video class="hero__video" autoplay muted loop playsinline preload="metadata">
				<source src="{{ asset('assets/video/BG.mp4') }}" type="video/mp4">
			</video>

			<div class="hero__overlay" aria-hidden="true"></div>
			<div class="hero__pattern" aria-hidden="true"></div>

			<div class="container hero__content">
				<div class="hero__copy">
					<h1 class="hero__title">
						{!! nl2br(e($hero->titulo ?? 'Your next strategic move starts here')) !!}
					</h1>
					<div class="hero__description">
						{!! $hero->descripcion ?? 'Descripción por defecto' !!}
					</div>
					@if($hero && $hero->video_url)
						<a href="{{ $hero->video_url }}" class="btn btn--primary" target="_blank">
							Ver video
							<span class="btn__icon">&rarr;</span>
						</a>
					@endif
				</div>

				<article class="hero-card pt-20" aria-label="Invierte en Yucatan">
					<a href="#" class="hero-card__link bg-general-oscuro">
						<img class="hero-card__icon" src="{{ asset('assets/img/home/iconos/arrow.svg') }}" alt="" srcset="">
						<div class="hero-card__body">
							<h2 class="hero-card__title">Invierte en Yucatan</h2>

						</div>

						<img class="hero-card__media" aria-hidden="true"
							src="{{ asset('assets/img/home/img-card-hero.png') }}" alt="" srcset="">
					</a>
				</article>
			</div>
		</section>

		<section class="discover" aria-label="Descubre Yucatan">
			<div class="container discover__container">

				<img class="discover__mark" aria-hidden="true" src="{{ asset('assets/img/logos/Isotipo.svg') }}" alt=""
					srcset="">

				<h2 class="discover__title">
					La ubicación correcta <br>
					<span>cambia toda la ecuación.</span>
				</h2>

				<div class="discover__text">
					<p class="p-20">
						Yucatán se ha consolidado como un destino competitivo para la inversión por su posición geográfica,
						su entorno de estabilidad y su infraestructura logística en evolución. La expansión del Puerto de
						Progreso, la conexión del Tren Maya de carga y el desarrollo de nuevos corredores industriales
						fortalecen su papel como nodo logístico e industrial de nueva generación.
					</p>

				</div>
			</div>
		</section>

		<section class="location" aria-label="Ubicacion de Yucatan">
			<div class="container">
				<div class="location__canvas" data-home-location-globe
					data-fallback-map="{{ asset('assets/img/home/yucatan-en-mundo.png') }}">
					<div class="location__panel">
						<div class="location__actions" aria-label="Controles del mapa">
							<button class="location-map-btn location-map-btn--primary" type="button" data-globe-focus disabled>
								<span class="location-map-btn__spinner" aria-hidden="true"></span>
								<span data-globe-focus-text>Cargando mapa</span>
							</button>
							<button class="location-map-btn" type="button" data-globe-reset hidden>
								Vista mundial
							</button>
						</div>
					</div>

					<div class="location__globe-shell">
						<img class="location__map location__map--fallback"
							src="{{ asset('assets/img/home/yucatan-en-mundo.png') }}" alt="Mapa de ubicacion de Yucatan">
						<div class="location__globe" aria-label="Globo interactivo con rutas desde Yucatan"
							role="img" data-globe-stage></div>
						<div class="location__map-controls" aria-label="Zoom del mapa">
							<button class="location-zoom-btn" type="button" data-globe-zoom-in aria-label="Acercar mapa">+</button>
							<button class="location-zoom-btn" type="button" data-globe-zoom-out aria-label="Alejar mapa">-</button>
						</div>
						<p class="location__hint">Arrastra y acerca el mapa.</p>
					</div>

					<noscript>
						<img class="location__map" src="{{ asset('assets/img/home/yucatan-en-mundo.png') }}"
							alt="Mapa de ubicacion de Yucatan">
					</noscript>
				</div>

				<div class="location__stats">
					<a href="/oferta-industrial">
						<article class="location-stat bg-naranja-claro">
							<h3 class="location-stat__title p-35">Ubicación </h3>
							<p class="location-stat__text p-24">Estratégica</p>
						</article>
					</a>

					<article class="location-stat bg-naranja-claro">
						<h3 class="location-stat__title p-35">Conexión directa</h3>
						<p class="location-stat__text p-24">con Norte America y el Caribe</p>
					</article>
					<article class="location-stat bg-naranja-claro">
						<h3 class="location-stat__title p-35">Entorno confiable</h3>
						<p class="location-stat__text p-24">para invertir y hacer negocios</p>
					</article>
				</div>
			</div>
		</section>
		<script src="{{ asset('assets/js/home-location-globe.js') }}?v={{ filemtime(public_path('assets/js/home-location-globe.js')) }}" defer></script>

		<section class="attractive-place" aria-label="Un lugar atractivo para invertir en Mexico">
			<div class="container">
				<div class="attractive-place__header">
					<h2 class="attractive-place__title">
						Certeza para operar. <br>
						<span>Espacio para crecer.</span>
					</h2>
					<p class="attractive-place__text mb-100">
						Paz, estabilidad e infraestructura estratégica para proyectos productivos con visión de largo plazo.
						Yucatán ofrece fundamentos claros para la inversión: un entorno de paz, una red logística en
						fortalecimiento y una visión territorial que acompaña el crecimiento industrial, comercial y
						tecnológico.
					</p>
				</div>

				<div class="attractive-grid">
					<article class="attractive-card">
						<img class="attractive-card__image"
							src="{{ asset('assets/img/home/cards/ventajas competitivas.jpg') }}"
							alt="Ventajas competitivas">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Ventajas competitivas</h3>
							<a href="#" class="btn btn--primary">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image"
							src="{{ asset('assets/img/home/cards/conectividad y logistica.jpg') }}"
							alt="Conectividad y logistica">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Conectividad y logistica</h3>
							<a href="#" class="btn btn--primary">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/home/cards/talento humano.jpg') }}"
							alt="Talento humano">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Talento humano</h3>
							<a href="#" class="btn btn--primary">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/home/cards/infraestructura.jpg') }}"
							alt="Infraestructura">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Infraestructura</h3>
							<a href="#" class="btn btn--primary">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/home/cards/energia.jpg') }}"
							alt="Energia">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Energia</h3>
							<a href="#" class="btn btn--primary">
								Ver más
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>
				</div>
			</div>
		</section>

		<section class="gateway bg-general" aria-label="VENTAJAS COMPETITIVAS">
			<div class="gateway__layout">
				<div class="gateway__content">
					<span class="gateway__eyebrow">VENTAJAS COMPETITIVAS</span>
					<h2 class="gateway__title">
						Uno de los estados más seguros
					</h2>
					<p class="gateway__text">
						Yucatán lidera en seguridad y competitividad a nivel nacional, destacándose en múltiples
						indicadores clave.
					</p>

					<p class="gateway__text">
						Mérida, su capital, es reconocida como la ciudad más
						segura de América Latina y la segunda de todo el continente americano, solo después de Québec.
					</p>

					<img class="icon-gateway" src="{{ asset('/assets/img/home/iconos/indice de paz mexico.png') }}" alt=""
						srcset="">
				</div>

				<div class="gateway__media d-sm-none">
					<img class="gateway__image" src="{{ asset('/assets/img/home/seccion 5.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="attractive-place" aria-label="Competitividad líder en el sureste">
			<div class="container">
				<div class="attractive-place__header">
					<h2 class="attractive-place__title">
						La certeza también es una <br>
						<span>ventaja competitiva</span>
					</h2>
					<p class="attractive-place__text">
						Yucatán ofrece un entorno de paz, estabilidad y confianza institucional para operar con mejor
						previsibilidad. La competitividad del estado no depende de una sola variable. Aquí se combinan paz
						pública, visión de largo plazo, acompañamiento institucional y una narrativa de crecimiento basada
						en infraestructura, talento y conectividad.
					</p>

				</div>

				<div class="attractive-grid-4">
					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/home/cards2/1er lugar en paz.jpg') }}"
							alt="1er lugar Nacional en paz">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Estado más pacífico de México</h3>
							<img src="{{ asset('assets/img/home/cards2/1.png') }}" alt="1er lugar Nacional en paz"
								width="150px">
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image" src="{{ asset('assets/img/home/cards2/negocios.jpg') }}"
							alt="1er lugar para hacer negocios">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Condiciones favorables para la inversión</h3>
							<img src="{{ asset('assets/img/home/cards2/2.png') }}" alt="1er lugar para hacer negocios"
								width="130px">
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image"
							src="{{ asset('assets/img/home/cards2/seguridad juridica.jpg') }}"
							alt="1er lugar en seguridad jurídica">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Entorno de confianza para operar</h3>
							<img src="{{ asset('assets/img/home/cards2/3.png') }}" alt="1er lugar en seguridad jurídica"
								width="100px">
						</div>
					</article>

					<article class="attractive-card">
						<img class="attractive-card__image"
							src="{{ asset('assets/img/home/cards2/competividad laboral.jpg') }}"
							alt="1er lugar en competitividad laboral del sureste">
						<div class="attractive-card__overlay"></div>
						<div class="attractive-card__content">
							<h3 class="attractive-card__title p-30">Visión institucional de largo plazo
							</h3>
							<img src="{{ asset('assets/img/home/cards2/4.png') }}" alt="1er lugar Nacional en paz"
								width="100px">
						</div>
					</article>
				</div>
			</div>
		</section>

		<section class="incentives" aria-label="Incentivos financieros para tu empresa banner 1">
			<div class="container">
				@php
					$mercadoCompetitivos = $banners[2] ?? null;
					$banner1 = $banners[1] ?? null;
					$banner1ColorFondo = ($banner1 && preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', (string) $banner1->color_fondo))
						? $banner1->color_fondo
						: null;
				@endphp
				<article class="incentives-card bg-general" @if($banner1ColorFondo)
				style="background-color: {{ $banner1ColorFondo }} !important;" @endif>
					<div class="incentives-card__content">
						<img class="incentives-card__plus" aria-hidden="true"
							src="{{ asset('assets/img/home/iconos/plus.svg') }}" alt="Banner 1" srcset="">
						<h2 class="incentives-card__title color-white">
							{!! nl2br(e($banner1?->titulo ?? '')) !!}
						</h2>
						<p class="incentives-card__text color-white">
							{!! nl2br(e($banner1?->descripcion ?? '')) !!}
						</p>
						@if(!empty($banner1?->link) || !empty($banner1?->texto_boton))
							<a href="{{ $banner1?->link ?? '#' }}" class="btn btn--incentives">
								{{ $banner1?->texto_boton ?: 'Ver más' }}
								<span class="btn__icon" aria-hidden="true">&rarr;</span>
							</a>
						@endif
					</div>

					<div class="incentives-card__media">
						<div class="incentives-card__media-cut">
							<img class="incentives-card__image"
								src="{{ !empty($banner1?->imagen) ? asset('storage/' . $banner1->imagen) : asset('assets/img/home/Section 13.png') }}"
								alt="{{ $banner1?->titulo ?: 'Banner 1' }}">
						</div>
					</div>
				</article>
			</div>
		</section>

		<section class="connectivity" aria-label="Conectividad estrategica">
			<div class="connectivity__canvas">
				<article class="connectivity__panel">
					<h2 class="connectivity__title">
						{{ $mercadoCompetitivos->titulo ?? 'Mercado competitivos' }}
					</h2>
					<div class="connectivity__text-rich">
						{!! $mercadoCompetitivos->descripcion ?? '' !!}
					</div>
				</article>

				<nav class="connectivity__tabs" aria-label="Tipos de conectividad">
					@php
						$maritima = $conectividades['maritima'] ?? null;
						$aerea = $conectividades['aerea'] ?? null;
						$carretera = $conectividades['carretera'] ?? null;
						$tabConfig = [
							'maritima' => ['label' => 'Conectividad Marítima', 'icon' => asset('assets/img/home/iconos/Conectividad1.svg'), 'model' => $maritima, 'rows' => $maritima?->maritimas ?? collect(), 'columns' => [['label' => 'Lineas navieras', 'key' => 'linea'], ['label' => 'Ruta', 'key' => 'ruta'], ['label' => 'Frecuencia', 'key' => 'frecuencia'], ['label' => 'Duracion', 'key' => 'duracion']], 'empty' => 'Sin rutas marítimas'],
							'aerea' => ['label' => 'Conectividad aérea', 'icon' => asset('assets/img/home/iconos/Conectividad2.svg'), 'model' => $aerea, 'rows' => $aerea?->aereas ?? collect(), 'columns' => [['label' => 'Mercado', 'key' => 'mercado'], ['label' => 'Ruta', 'key' => 'ruta'], ['label' => 'Duracion', 'key' => 'duracion'], ['label' => 'Aerolínea', 'key' => 'aerolinea'], ['label' => 'Logo', 'key' => 'logo']], 'empty' => 'Sin rutas aéreas'],
							'carretera' => ['label' => 'Conectividad ferroviaria y carretera', 'icon' => asset('assets/img/home/iconos/Conectividad3.svg'), 'model' => $carretera, 'rows' => $carretera?->carreteras ?? collect(), 'columns' => [['label' => 'Color', 'key' => 'color'], ['label' => 'Empresa', 'key' => 'empresa']], 'empty' => 'Sin empresas registradas'],
						];
						$activeTab = collect(array_keys($tabConfig))->first(function ($k) use ($tabConfig) {
							return $tabConfig[$k]['model'];
						}) ?? 'maritima';
					@endphp
					@foreach($tabConfig as $type => $cfg)
						<a href="#" class="connectivity__tab {{ $type === $activeTab ? 'connectivity__tab--active' : '' }}"
							data-connectivity-tab="{{ $type }}">
							{{ $cfg['label'] }}
							<img class="connectivity__icon" src="{{ $cfg['icon'] }}" alt="">
						</a>
					@endforeach
				</nav>
			</div>
		</section>
		@foreach($tabConfig as $type => $cfg)
			@php
				$model = $cfg['model'];
			@endphp
			<section class="shipping-network" data-connectivity-panel="{{ $type }}" @if($type !== $activeTab) hidden @endif
				aria-label="{{ $model->titulo ?? $cfg['label'] }}">
				<div class="shipping-network__layout">
					<div class="shipping-network__content bg-F6F6F6">
						<h2 class="shipping-network__title">{{ $model->titulo ?? $cfg['label'] }}</h2>
						<p class="shipping-network__text p-20">{{ $model->descripcion ?? '' }}</p>
						<table class="shipping-network__table" aria-label="{{ $cfg['label'] }}">
							<thead>
								<tr>
									@foreach($cfg['columns'] as $col)
										<th>
											@if($col['key'] !== 'logo')
												{{ $col['label'] }}
											@endif
										</th>
									@endforeach
								</tr>
							</thead>
							<tbody>
								@forelse($cfg['rows'] as $item)
									<tr>
										@foreach($cfg['columns'] as $col)
											<td>
												@if($col['key'] === 'logo' && !empty($item->logo))
													<img src="{{ asset('storage/' . $item->logo) }}" alt=""
														style="max-height:32px;max-width:120px;object-fit:contain;">
												@elseif($col['key'] === 'color')
													<span
														style="display:inline-block;width:18px;height:18px;border-radius:3px;background:{{ $item->color }};"></span>
													{{ $item->color }}
												@else
													{{ $item->{$col['key']} }}
												@endif
											</td>
										@endforeach
									</tr>
								@empty
									<tr>
										<td colspan="{{ count($cfg['columns']) }}">{{ $cfg['empty'] }}</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
					<div class="shipping-network__map-wrap">
						<img class="shipping-network__map"
							src="{{ $model && $model->imagen ? asset('storage/' . $model->imagen) : asset('assets/img/home/mapa.png') }}"
							alt="{{ $model->titulo ?? $cfg['label'] }}">
					</div>
				</div>
			</section>
		@endforeach
		<script>
			(() => {
				const tabs = Array.from(document.querySelectorAll('[data-connectivity-tab]'));
				const panels = Array.from(document.querySelectorAll('[data-connectivity-panel]'));
				if (!tabs.length || !panels.length) return;
				const setActive = type => {
					tabs.forEach(t => t.classList.toggle('connectivity__tab--active', t.dataset.connectivityTab === type));
					panels.forEach(p => p.hidden = p.dataset.connectivityPanel !== type);
				};
				tabs.forEach(t => t.addEventListener('click', e => {
					e.preventDefault();
					setActive(t.dataset.connectivityTab);
				}));
			})();
		</script>

		<section class="workforce" aria-label="Fuerza laboral en Yucatan">
			<div class="container text-center">
				<h2 class="workforce__title">
					<span class="">Talento listo</span> <br> para la industria que viene</span>
				</h2>
				<p class="attractive-place__text text-center">
					Una base joven, especializada y adaptable para sectores estratégicos. Yucatán cuenta con una red amplia
					de instituciones de educación superior, una matrícula relevante y una base sólida de estudiantes en
					áreas STEM. Esa combinación permite presentar al estado como una plataforma de talento conectada con
					manufactura, logística, tecnología y servicios especializados.
				</p>

				@php
					$i1 = $indicadores[0] ?? null;
					$i2 = $indicadores[1] ?? null;
					$i3 = $indicadores[2] ?? null;
					$i4 = $indicadores[3] ?? null;
					$i5 = $indicadores[4] ?? null;
				@endphp
				<div class="workforce__grid workforce__grid--top mt-20">
					@if($i1)
						<article class="workforce-card bg-naranja-claro">
							<h3 class="workforce-card__value">{{ $i1->prefijo }}{{ number_format($i1->numero) }}</h3>
							<p class="workforce-card__label">{{ $i1->titulo }}</p>
						</article>
					@endif
					@if($i2)
						<article class="workforce-card bg-naranja-claro">
							<h3 class="workforce-card__value">{{ $i2->prefijo }}{{ number_format($i2->numero) }}</h3>
							<p class="workforce-card__label">{{ $i2->titulo }}</p>
						</article>
					@endif
					@if($i3)
						<article class="workforce-card bg-naranja-claro">
							<h3 class="workforce-card__value">{{ $i3->prefijo }}{{ number_format($i3->numero) }}</h3>
							<p class="workforce-card__label">{{ $i3->titulo }}</p>
						</article>
					@endif
				</div>

				<div class="workforce__grid workforce__grid--bottom-1 ">
					@if($i4)
						<article class="workforce-card bg-naranja-claro">
							<h3 class="workforce-card__value">Nuevas Universidades</h3>
							<p class="workforce-card__label">{{ $i4->titulo }}</p>
						</article>
					@endif

				</div>
			</div>
		</section>


		<section class="siidetey" aria-label="Sistema de investigacion e innovacion de Yucatan">
			<div class="container">
				<h2 class="workforce__title">
					Innovación con<span> infraestructura real</span>
				</h2>


				<p class="siidetey__intro p-20">
					Investigación, desarrollo tecnológico y colaboración institucional para impulsar sectores de mayor
					valor. El SIIDETEY y el Parque Científico y Tecnológico de Yucatán fortalecen un ecosistema que conecta
					academia, investigación y desarrollo regional con una visión práctica y productiva.
				</p>

				<div class="siidetey__logos" aria-label="Instituciones participantes">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/1.png') }}"
						alt="Institucion participante 1">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/2.png') }}"
						alt="Institucion participante 2">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/3.png') }}"
						alt="Institucion participante 3">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/4.png') }}"
						alt="Institucion participante 4">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/5.png') }}"
						alt="Institucion participante 5">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/6.png') }}"
						alt="Institucion participante 6">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/7.png') }}"
						alt="Institucion participante 7">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/8.png') }}"
						alt="Institucion participante 8">
					<img class="siidetey__logo" src="{{ asset('assets/img/home/iconos/ibero.png') }}"
						alt="Institucion participante 8">
				</div>

				<div class="siidetey__cards">
					<article class="siidetey-card bg-naranja-claro">
						<h3 class="siidetey-card__title p-30">17 Instituciones activas, publicas y privadas</h3>
						<p class="siidetey-card__text p-20">
							Areas clave: energias renovables, biotecnologia, bioenergia,
							geointeligencia, etnohistoria, materiales sustentables,
							germoplasma, fitoterapia, neurociencia, inteligencia artificial,
							ciberseguridad, computacion cientifica, geointeligencia y mas.
						</p>
					</article>

					<article class="siidetey-card bg-naranja-claro">
						<h3 class="siidetey-card__title p-30">Parque Cientifico y Tecnologico de Yucatan</h3>
						<p class="siidetey-card__text p-20">
							A 28 km de Merida y a 31 km de Progreso. <br>
							171 hectareas con infraestructura de primer nivel.
						</p>
					</article>
				</div>
			</div>
		</section>

		<section class="industry-needs" aria-label="Respondiendo a las
												necesidades de la industria">
			<div class="container">
				<h2 class="industry-needs__title">
					Menos curva de adaptación. <br>
					<span>Más talento que sí embona.</span>
				</h2>
				<p class="siidetey__intro p-20">
					Formación dual, flexibilidad académica y capacitación orientada a necesidades reales de la industria. El
					valor aquí no es solo la disponibilidad de talento, sino su pertinencia: formación dual, programas
					técnicos, capacitación en empresa y trayectorias alineadas con el mundo productivo.
				</p>


				<div class="industry-needs__cards">
					<article class="industry-needs-card bg-naranja-claro">
						<span class="industry-needs-card__icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
								<path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7" />
								<path d="M4 8.5h16v9H4z" />
								<path d="M4 12h16" />
								<path d="M10.5 12v2h3v-2" />
							</svg>
						</span>
						<h3 class="industry-needs-card__title p-30">Universidades con Formacion Dual</h3>
					</article>

					<article class="industry-needs-card bg-naranja-claro">
						<span class="industry-needs-card__icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
								<path d="M2.5 9.5 12 5l9.5 4.5L12 14z" />
								<path d="M6.5 12v3.2L12 18l5.5-2.8V12" />
								<path d="M21.5 9.5V14" />
							</svg>
						</span>
						<h3 class="industry-needs-card__title p-30">Flexibilidad Academica</h3>
					</article>

					<article class="industry-needs-card bg-naranja-claro">
						<span class="industry-needs-card__icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
								<path d="M5 4.5h9.5a1.5 1.5 0 0 1 1.5 1.5v13H6.5A1.5 1.5 0 0 1 5 17.5z" />
								<path d="M16 6.5h3v13h-9.5" />
								<path d="M8 8h5" />
							</svg>
						</span>
						<h3 class="industry-needs-card__title p-30">Programas de capacitacion <a
								href="https://icatey.yucatan.gob.mx/" target="_blank">ICATEY</a> y <a
								href="https://www.conalepyucatan.edu.mx/" target="_blank">CONALEP</a></h3>
					</article>
				</div>



				<div class="industry-needs__timeline">
					<div class="industry-needs__labels industry-needs__labels--top">
						<p class="industry-needs__label industry-needs__label--1 p-20">Adaptacion gradual en
							universidades
						</p>
						<p class="industry-needs__label industry-needs__label--3 p-20">Evolucion de los programas de
							estudio,
							incorporando contenido probado</p>
						<p class="industry-needs__label industry-needs__label--5 p-20	">El estudiante se gradua y
							continua
							trabajando para la empresa como empleado</p>
					</div>

					<div class="industry-needs__track" aria-hidden="true">
						<span class="industry-needs__dot" style="--dot-pos: 6%;"></span>
						<span class="industry-needs__dot" style="--dot-pos: 30%;"></span>
						<span class="industry-needs__dot" style="--dot-pos: 54%;"></span>
						<span class="industry-needs__dot" style="--dot-pos: 78%;"></span>
						<span class="industry-needs__arrow"></span>
					</div>

					<div class="industry-needs__labels industry-needs__labels--bottom">
						<p class="industry-needs__label industry-needs__label--2 p-20">Itinerarios de aprendizaje
							guiados
							por
							las empresas</p>
						<p class="industry-needs__label industry-needs__label--4 p-20">Capacitacion presencial en las
							empresas</p>
					</div>
				</div>
			</div>
		</section>

		<section class="incentives incentives--dark" aria-label="Incentivos financieros para tu empresa">
			<div class="container">
				@php
					$banner3 = $banners[3] ?? null;
					$banner3ColorFondo = ($banner3 && preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', (string) $banner3->color_fondo))
						? $banner3->color_fondo
						: null;
				@endphp
				<article class="incentives-card bg-general" @if($banner3ColorFondo)
				style="background-color: {{ $banner3ColorFondo }} !important;" @endif>
					<div class="incentives-card__content">
						<img class="incentives-card__plus" aria-hidden="true"
							src="{{ asset('assets/img/home/iconos/plus.svg') }}" alt="Incentivos financieros" srcset="">
						<h2 class="incentives-card__title color-white">
							{!! nl2br(e($banner3?->titulo ?? '¿Buscas incentivos financieros para tu empresa?')) !!}
						</h2>
						<p class="incentives-card__text color-white">
							{!! nl2br(e($banner3?->descripcion ?? 'Conoce nuestros incentivos y haz que tu negocio crezca en Yucatan')) !!}
						</p>
						<a href="{{ $banner3?->link ?? '#' }}" class="btn btn--incentives">
							{{ $banner3?->texto_boton ?: 'Ver Incentivos' }}
							<span class="btn__icon" aria-hidden="true">&rarr;</span>
						</a>
					</div>

					<div class="incentives-card__media">
						<div class="incentives-card__media-cut">
							<img class="incentives-card__image"
								src="{{ !empty($banner3?->imagen) ? asset('storage/' . $banner3->imagen) : asset('assets/img/home/Section 13.png') }}"
								alt="{{ $banner3?->titulo ?: 'Puerto y gruas de carga' }}">
						</div>
					</div>
				</article>
			</div>
		</section>

		<section class="gateway bg-general" aria-label="Infraestructura de Yucatan">
			<div class="gateway__layout">
				<div class="gateway__content">
					<span class="gateway__eyebrow">Infraestructura</span>
					<h2 class="gateway__title p-90 w-300 mw-600">
						La Puerta de
						Yucatán al
						mundo
					</h2>
					<p class="gateway__text">
						Estamos construyendo el hub comercial y turístico más competitivo de la región. A través de un
						ambicioso proyecto de expansión, estamos multiplicando nuestra capacidad operativa, profundizando
						nuestros canales y abriendo nuestras puertas a los mercados internacionales más exigentes.
					</p>
				</div>

				<div class="gateway__media d-sm-none">
					<img class="gateway__image" src="{{ asset('assets/img/home/seccion 14.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="port-modernization d-none " aria-label="Modernizacion del Puerto de Progreso">
			<div class="container">
				<div class="port-modernization__layout">
					<div class="port-modernization__content">
						<h2 class="port-modernization__title">
							Modernizacion del Puerto
							de Progreso
						</h2>
						<p class="port-modernization__text">
							La ampliacion y modernizacion del Puerto Progreso consolidara Yucatan como un Hub
							logistico estrategico, optimizando su capacidad de carga, atrayendo industrias de alto
							valor y fortaleciendo su competitividad en mercados globales.
						</p>

						<table class="port-modernization__table" aria-label="Comparativa de modernizacion del puerto">
							<thead>
								<tr>
									<th class="p-14">Estatus</th>
									<th class="p-14">Longitud (m)</th>
									<th class="p-14">Profundidad Dragado (m)</th>
									<th class="p-14">Calado (m)</th>
									<th class="p-14">Anchura (m)</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td class="p-16">Actual</td>
									<td class="p-16">7,400</td>
									<td class="p-16">11.75</td>
									<td class="p-16">9.75</td>
									<td class="p-16">150</td>
								</tr>
								<tr>
									<td class="p-16">Expansion</td>
									<td class="p-16">8,100</td>
									<td class="p-16">13.30</td>
									<td class="p-16">11</td>
									<td class="p-16">180</td>
								</tr>
							</tbody>
						</table>

						<div class="port-modernization__result">
							<article class="port-stat">
								<h3 class="port-stat__title p-20">Actual</h3>
								<p class="port-stat__value p-50">34</p>
								<p class="port-stat__unit p-20">Hectareas</p>
							</article>
							<span class="port-modernization__operator">+</span>
							<article class="port-stat">
								<h3 class="port-stat__title p-20">Expansion</h3>
								<p class="port-stat__value p-50">80</p>
								<p class="port-stat__unit p-20">Hectareas</p>
							</article>
							<span class="port-modernization__operator">&rsaquo;</span>
							<article class="port-stat">
								<h3 class="port-stat__title p-20">Resultado</h3>
								<p class="port-stat__value p-50">114</p>
								<p class="port-stat__unit p-20">Hectareas</p>
							</article>
						</div>
					</div>

					<div class="port-modernization__media">
						<img class="port-modernization__image" src="{{ asset('assets/img/home/seccion 15.png') }}"
							alt="Plano de modernizacion del puerto">
					</div>
				</div>
			</div>
		</section>

		@php
			$intermodalidad = $bloques['intermodalidad'] ?? null;
			$tren = $bloques['contexion-tren-maya'] ?? null;
			$conectividadInternacional = $bloques['conectividad-internacional'] ?? null;
			$proyectosInfraestructura = $bloques['proyectos-de-infraestructura'] ?? null;
		@endphp
		<section class="cargo-types mt-100" aria-label="Intermodalidad que cambia la escala">
			@php
				$intermodalidadItems = ($intermodalidad?->items ?? collect())->values();
				$intermodalidadFallbackImage = asset('assets/img/home/seccion 16.jpg');
				$intermodalidadPrimerItem = $intermodalidadItems->first();
				$intermodalidadImagenInicial = !empty($intermodalidadPrimerItem?->imagen)
					? asset('storage/' . $intermodalidadPrimerItem->imagen)
					: $intermodalidadFallbackImage;
				$intermodalidadAltInicial = $intermodalidadPrimerItem?->titulo ?: 'Intermodalidad';
			@endphp
			<div class="container">
				<div class="cargo-types__layout" data-cargo-switcher>
					<div class="cargo-types__content">
						<h2 class="cargo-types__title"><span>Intermodalidad</span> que cambia la escala
							del estado</h2>
						<p class="cargo-types__intro">
							La conexión con el Tren Maya de carga fortalece el movimiento industrial y la competitividad
							territorial.
							Yucatán se posiciona como una plataforma intermodal para industria, distribución y expansión
							productiva.
						</p>

						<div class="cargo-types__drops">
							@forelse($intermodalidadItems as $item)
								@php
									$itemImage = !empty($item->imagen) ? asset('storage/' . $item->imagen) : $intermodalidadFallbackImage;
								@endphp
								<article class="cargo-drop {{ $loop->first ? 'cargo-drop--active' : '' }}" data-cargo-drop
									data-cargo-image="{{ $itemImage }}" data-cargo-alt="{{ $item->titulo }}">
									<h3 class="cargo-drop__tiitle" data-cargo-trigger role="button" tabindex="0"
										aria-expanded="{{ $loop->first ? 'true' : 'false' }}" style="cursor: pointer;">
										{{ $item->titulo }}
									</h3>
									@if(!empty($item->descripcion))
										<p class="cargo-drop__info">{!! nl2br(e($item->descripcion)) !!}</p>
									@endif
								</article>
							@empty
								<article class="cargo-drop cargo-drop--active">
									<h3 class="cargo-drop__tiitle">Sin bloques cargados</h3>
									<p class="cargo-drop__info">Agrega elementos en /adminSETY/bloques/intermodalidad.</p>
								</article>
							@endforelse
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ $intermodalidadImagenInicial }}"
							alt="{{ $intermodalidadAltInicial }}" data-cargo-main-image>
					</div>
				</div>
			</div>
		</section>
		<script>
			document.addEventListener('DOMContentLoaded', () => {
				const sections = Array.from(document.querySelectorAll('[data-cargo-switcher]'));
				if (!sections.length) return;

				const keyHandler = (event, callback) => {
					if (event.key === 'Enter' || event.key === ' ') {
						event.preventDefault();
						callback();
					}
				};

				sections.forEach(section => {
					const drops = Array.from(section.querySelectorAll('[data-cargo-drop]'));
					const image = section.querySelector('[data-cargo-main-image]');
					if (!drops.length || !image) return;

					const setActive = (activeDrop) => {
						drops.forEach(drop => {
							const isActive = drop === activeDrop;
							drop.classList.toggle('cargo-drop--active', isActive);

							const trigger = drop.querySelector('[data-cargo-trigger]');
							if (trigger) {
								trigger.setAttribute('aria-expanded', isActive ? 'true' : 'false');
							}
						});

						const nextImage = activeDrop.dataset.cargoImage || '';
						const nextAlt = activeDrop.dataset.cargoAlt || image.alt;
						if (nextImage) image.src = nextImage;
						image.alt = nextAlt;
					};

					drops.forEach(drop => {
						const trigger = drop.querySelector('[data-cargo-trigger]');
						if (!trigger) return;

						trigger.addEventListener('click', () => setActive(drop));
						trigger.addEventListener('keydown', (event) => keyHandler(event, () => setActive(drop)));
					});
				});
			});
		</script>

		<section class="cargo-types" aria-label="Tipos de carga">
			@php
				$conectividadItems = ($conectividadInternacional?->items ?? collect())->values();
				$conectividadFallbackImage = asset('assets/img/home/seccion 17.png');
				$conectividadPrimerItem = $conectividadItems->first();
				$conectividadImagenInicial = !empty($conectividadPrimerItem?->imagen)
					? asset('storage/' . $conectividadPrimerItem->imagen)
					: $conectividadFallbackImage;
				$conectividadAltInicial = $conectividadPrimerItem?->titulo ?: 'Conectividad internacional';
			@endphp
			<div class="container">
				<div class="cargo-types__layout" data-cargo-switcher>
					<div class="cargo-types__content">
						<h2 class="cargo-types__title">Conectividad <span>Internacional</span></h2>
						<p class="cargo-types__intro">
							La conectividad del Puerto de Progreso es de suma importancia logística a nivel nacional e
							internacional, destacando por su doble vocación: comercial y turística.
						</p>

						<div class="cargo-types__drops">
							@forelse($conectividadItems as $item)
								@php
									$itemImage = !empty($item->imagen) ? asset('storage/' . $item->imagen) : $conectividadFallbackImage;
								@endphp
								<article class="cargo-drop {{ $loop->first ? 'cargo-drop--active' : '' }}" data-cargo-drop
									data-cargo-image="{{ $itemImage }}" data-cargo-alt="{{ $item->titulo }}">
									<h3 class="cargo-drop__tiitle" data-cargo-trigger role="button" tabindex="0"
										aria-expanded="{{ $loop->first ? 'true' : 'false' }}" style="cursor: pointer;">
										{{ $item->titulo }}
									</h3>
									@if(!empty($item->descripcion))
										<p class="cargo-drop__info">{!! nl2br(e($item->descripcion)) !!}</p>
									@endif
								</article>
							@empty
								<article class="cargo-drop cargo-drop--active">
									<h3 class="cargo-drop__tiitle">Sin bloques cargados</h3>
									<p class="cargo-drop__info">Agrega elementos en
										/adminSETY/bloques/conectividad-internacional.</p>
								</article>
							@endforelse
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ $conectividadImagenInicial }}"
							alt="{{ $conectividadAltInicial }}" data-cargo-main-image>
					</div>
				</div>
			</div>
		</section>

		<section class="cargo-types" aria-label="Tipos de carga">
			@php
				$trenItems = ($tren?->items ?? collect())->values();
				$trenFallbackImage = asset('assets/img/home/seccion 18.jpg');
				$trenPrimerItem = $trenItems->first();
				$trenImagenInicial = !empty($trenPrimerItem?->imagen)
					? asset('storage/' . $trenPrimerItem->imagen)
					: $trenFallbackImage;
				$trenAltInicial = $trenPrimerItem?->titulo ?: 'Conexión con el Tren Maya';
			@endphp
			<div class="container">
				<div class="cargo-types__layout" data-cargo-switcher>
					<div class="cargo-types__content">
						<h2 class="cargo-types__title">Conexión con el<span> Tren Maya</span></h2>
						<p class="cargo-types__intro">
							Con la integración del sistema de carga del Tren Maya, Yucatán deja de ser solo un destino
							turístico y de servicios para consolidarse como el hub logístico intermodal más competitivo
							del sureste de México.
						</p>

						<div class="cargo-types__drops">
							@forelse($trenItems as $item)
								@php
									$itemImage = !empty($item->imagen) ? asset('storage/' . $item->imagen) : $trenFallbackImage;
								@endphp
								<article class="cargo-drop {{ $loop->first ? 'cargo-drop--active' : '' }}" data-cargo-drop
									data-cargo-image="{{ $itemImage }}" data-cargo-alt="{{ $item->titulo }}">
									<h3 class="cargo-drop__tiitle" data-cargo-trigger role="button" tabindex="0"
										aria-expanded="{{ $loop->first ? 'true' : 'false' }}" style="cursor: pointer;">
										{{ $item->titulo }}
									</h3>
									@if(!empty($item->descripcion))
										<p class="cargo-drop__info">{!! nl2br(e($item->descripcion)) !!}</p>
									@endif
								</article>
							@empty
								<article class="cargo-drop cargo-drop--active">
									<h3 class="cargo-drop__tiitle">Sin bloques cargados</h3>
									<p class="cargo-drop__info">Agrega elementos en /adminSETY/bloques/contexion-tren-maya.</p>
								</article>
							@endforelse
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ $trenImagenInicial }}" alt="{{ $trenAltInicial }}"
							data-cargo-main-image>
					</div>
				</div>
			</div>
		</section>

		<section class="cargo-types" aria-label="Tipos de carga">
			@php
				$proyectosItems = ($proyectosInfraestructura?->items ?? collect())->values();
				$proyectosFallbackImage = asset('assets/img/home/seccion 19.png');
				$proyectosPrimerItem = $proyectosItems->first();
				$proyectosImagenInicial = !empty($proyectosPrimerItem?->imagen)
					? asset('storage/' . $proyectosPrimerItem->imagen)
					: $proyectosFallbackImage;
				$proyectosAltInicial = $proyectosPrimerItem?->titulo ?: 'Proyectos de infraestructura';
			@endphp
			<div class="container">
				<div class="cargo-types__layout" data-cargo-switcher>
					<div class="cargo-types__content">
						<h2 class="cargo-types__title">Localización de <span>proyectos de infraestructura</span></h2>
						<div class="cargo-types__drops">
							@forelse($proyectosItems as $item)
								@php
									$itemImage = !empty($item->imagen) ? asset('storage/' . $item->imagen) : $proyectosFallbackImage;
								@endphp
								<article class="cargo-drop {{ $loop->first ? 'cargo-drop--active' : '' }}" data-cargo-drop
									data-cargo-image="{{ $itemImage }}" data-cargo-alt="{{ $item->titulo }}">
									<h3 class="cargo-drop__tiitle" data-cargo-trigger role="button" tabindex="0"
										aria-expanded="{{ $loop->first ? 'true' : 'false' }}" style="cursor: pointer;">
										{{ $item->titulo }}
									</h3>
									@if(!empty($item->descripcion))
										<p class="cargo-drop__info">{!! nl2br(e($item->descripcion)) !!}</p>
									@endif
								</article>
							@empty
								<article class="cargo-drop cargo-drop--active">
									<h3 class="cargo-drop__tiitle">Sin bloques cargados</h3>
									<p class="cargo-drop__info">Agrega elementos en
										/adminSETY/bloques/proyectos-de-infraestructura.</p>
								</article>
							@endforelse
						</div>
					</div>

					<div class="cargo-types__media">
						<img class="cargo-types__image" src="{{ $proyectosImagenInicial }}" alt="{{ $proyectosAltInicial }}"
							data-cargo-main-image>
					</div>
				</div>
			</div>
		</section>

		<section class="workforce" aria-label="Beneficios  de invertir en Yucatán">
			@php
				$b1 = $beneficios[0] ?? null;
				$b2 = $beneficios[1] ?? null;
				$b3 = $beneficios[2] ?? null;
				$b4 = $beneficios[3] ?? null;
				$b5 = $beneficios[4] ?? null;
			@endphp

			<div class="container">
				<h2 class="workforce__title">
					Beneficios <span>de invertir en Yucatán</span>
				</h2>

				<div class="workforce__grid workforce__grid--top">
					<article class="workforce-card bg-naranja-claro">
						<img class="workforce-card__img" src="{{ asset('storage/' . $b1->imagen) }}"
							alt="Seguridad y certeza jurídica">
						<p class="workforce-card__label">{{ $b1->titulo }}</p>
						<p class="workforce-card__description">{{ $b1->descripcion }}</p>
					</article>
					<article class="workforce-card bg-naranja-claro">
						<img class="workforce-card__img" src="{{ asset('/assets/img/home/iconos/Beneficios/2.svg') }}"
							alt="Seguridad y certeza jurídica">
						<p class="workforce-card__label">Conexión internacional</p>
						<p class="workforce-card__description">Enfoque en el desarrollo de talento especializado en
							sectores estratégicos</p>
					</article>
					<article class="workforce-card bg-naranja-claro">
						<img class="workforce-card__img" src="{{ asset('/assets/img/home/iconos/Beneficios/3.svg') }}"
							alt="Seguridad y certeza jurídica">
						<p class="workforce-card__label">Talento especializado</p>
						<p class="workforce-card__description">Enfoque en el desarrollo de talento especializado en
							sectores estratégicos</p>
					</article>
				</div>

				<div class="workforce__grid workforce__grid--bottom">
					<article class="workforce-card bg-naranja-claro">
						<img class="workforce-card__img" src="{{ asset('/assets/img/home/iconos/Beneficios/4.svg') }}"
							alt="Seguridad y certeza jurídica">
						<p class="workforce-card__label">Plataforma intermodal</p>
						<p class="workforce-card__description">Mejora la conectividad en la región, para mayor
							movimiento de carga industrial.</p>
					</article>
					<article class="workforce-card bg-naranja-claro">
						<img class="workforce-card__img" src="{{ asset('/assets/img/home/iconos/Beneficios/5.svg') }}"
							alt="Seguridad y certeza jurídica">
						<p class="workforce-card__label">Red de infraestructura productiva</p>
						<p class="workforce-card__description">Parques y corredores industriales para beneficiar múltiples
							sectores
							múltiples sectores</p>
					</article>
				</div>
			</div>
		</section>

		<section class="gateway bg-general mb-100" aria-label="ENERGÍA E INFRAESTRUCTURA">
			<div class="gateway__layout">
				<div class="gateway__content">
					<span class="gateway__eyebrow">ENERGÍA E INFRAESTRUCTURA</span>
					<h2 class="gateway__title p-90 w-300 mw-600">
						Energía para crecer con menos fricción
					</h2>
					<p class="gateway__text">
						Capacidad eléctrica, expansión de gas natural y alto potencial solar para acompañar una nueva etapa
						industrial.
						Yucatán fortalece sus condiciones para el crecimiento industrial con una narrativa basada en
						infraestructura energética, disponibilidad territorial y visión de largo plazo.
					</p>
				</div>

				<div class="gateway__media d-sm-none">
					<img class="gateway__image" src="{{ asset('assets/img/home/seccion 20.png') }}"
						alt="Infraestructura maritima de Yucatan">
				</div>
			</div>
		</section>

		<section class="attractive-place" aria-label="Seguridad para la creciente demanda">
			<div class="container">
				<div class="attractive-place__header-seguridad">
					<h2 class="attractive-place__title">
						Seguridad para la <br>
						<span>creciente demanda</span>
					</h2>
					<p class="attractive-place__text">
						Al cierre de 2025, la capacidad instalada superó los 3,970 MW, resultando en un excedente de
						generación energética con el fin de cubrir la demanda futura del estado.
					</p>
				</div>
			</div>

			<div class="container seguridad-img">
				<div class="cargo-types__layout invertido">
					<div>
						<img src="{{ asset('assets/img/home/seccion 21-a.png') }}" alt="">
					</div>

					<div>
						<img src="{{ asset('assets/img/home/seccion 21-b.png') }}" alt="">
					</div>
				</div>
			</div>
		</section>

		<section class="attractive-place" aria-label="Capacidad ampliada de gas natural">
			<div class="container">
				<div class="attractive-place__header-seguridad">
					<h2 class="attractive-place__title">
						Capacidad ampliada de
						<span>gas natural</span>
					</h2>
					<p class="attractive-place__text">
						Con un gasoducto de 24”, se aseguran las necesidades de gas natural del estado.
					</p>

				</div>
			</div>

			<div class="container seguridad-img">
				<div class="capacity__layout">
					<div>
						<img src="{{ asset('assets/img/home/seccion 22-a.png') }}" alt="Estacion de combustible de carga">

					</div>

					<div>
						<img src="{{ asset('assets/img/home/seccion 22-b.png') }}" alt="Estacion de combustible de carga">
					</div>
				</div>
			</div>
		</section>

		<section class="attractive-place" aria-label="Industria">
			@php
				$companySection = $homeCompanySection;
				$companyEyebrow = $companySection?->eyebrow ?: 'Las empresas ya están aquí.';
				$companyTitle = $companySection?->title ?: 'El siguiente movimiento puede ser el tuyo.';
				$companyButtonText = $companySection?->button_text ?: 'Ver más empresas';
				$companyButtonUrl = $companySection?->button_url ?: '#';
				$companyLogos = $homeCompanyLogos->isNotEmpty()
					? $homeCompanyLogos->map(fn($logo) => [
						'name' => $logo->name ?: 'empresa',
						'image' => $logo->imageUrl(),
					])->filter(fn($logo) => !empty($logo['image']))->values()
					: collect(range(1, 20))->map(fn($i) => [
						'name' => 'empresa',
						'image' => asset('assets/img/home/principales empresas/' . $i . '.png'),
					]);
				$companySlides = $homeCompanySlides->isNotEmpty()
					? $homeCompanySlides->map(fn($slide) => [
						'image' => $slide->imageUrl() ?: asset('assets/img/home/seccion 23.png'),
						'logo' => $slide->logoUrl(),
						'text' => $slide->text ?: '',
					])->values()
					: collect([
						[
							'image' => asset('assets/img/home/seccion 23.png'),
							'logo' => asset('assets/img/logos/logo.svg'),
							'text' => 'Planta Productora',
						],
					]);
			@endphp
			<div class="container seguridad-img">
				<div class="industrias-principales invertido">

					<div class="industria__left">
						<span class="gateway__eyebrow">{{ $companyEyebrow }}</span>

						<h2 class="industria__title p-50">
							{{ $companyTitle }}
						</h2>

						<div class="container-img">
							@foreach($companyLogos as $logo)
								<div class="logo-item">
									<img src="{{ $logo['image'] }}" alt="{{ $logo['name'] }}">
								</div>
							@endforeach
						</div>

						<a href="{{ $companyButtonUrl }}" class="btn btn--primary industria__btn">
							{{ $companyButtonText }}
							<span class="btn__icon">&rarr;</span>
						</a>
					</div>

					<div class="industria__right">
						<div class="industry-carousel" data-industry-carousel>
							<div class="industry-carousel__track">
								@foreach($companySlides as $slide)
									<article class="industry-carousel__slide {{ $loop->first ? 'is-active' : '' }}"
										data-industry-slide>
										<img class="industry-carousel__image" src="{{ $slide['image'] }}"
											alt="{{ $slide['text'] ?: 'Empresa instalada en Yucatán' }}">
										<div class="industry-carousel__caption">
											<div class="industry-carousel__brand">
												@if(!empty($slide['logo']))
													<img class="industry-carousel__logo" src="{{ $slide['logo'] }}" alt="">
												@endif
											</div>
											<p class="industry-carousel__text">{{ $slide['text'] }}</p>
										</div>
									</article>
								@endforeach
							</div>
							@if($companySlides->count() > 1)
								<button class="industry-carousel__arrow industry-carousel__arrow--prev" type="button"
									data-industry-prev aria-label="Slide anterior">&lsaquo;</button>
								<button class="industry-carousel__arrow industry-carousel__arrow--next" type="button"
									data-industry-next aria-label="Slide siguiente">&rsaquo;</button>
							@endif
						</div>
					</div>

				</div>
			</div>
		</section>
		<script>
			document.addEventListener('DOMContentLoaded', () => {
				document.querySelectorAll('[data-industry-carousel]').forEach(carousel => {
					const slides = Array.from(carousel.querySelectorAll('[data-industry-slide]'));
					const prev = carousel.querySelector('[data-industry-prev]');
					const next = carousel.querySelector('[data-industry-next]');
					let active = slides.findIndex(slide => slide.classList.contains('is-active'));
					if (active < 0) active = 0;
					const show = index => {
						if (!slides.length) return;
						active = (index + slides.length) % slides.length;
						slides.forEach((slide, i) => slide.classList.toggle('is-active', i === active));
					};
					prev?.addEventListener('click', () => show(active - 1));
					next?.addEventListener('click', () => show(active + 1));
					show(active);
				});
			});
		</script>
	</main>
@endsection
