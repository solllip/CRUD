{{--
	Archivo: resources/views/admin/layouts/sidebar/menu.blade.php
	Tipo: Plantilla de maquetacion
	Proposito: Define la estructura base de la interfaz para la seccion 'Menu'.
	Variables principales: Ninguna variable dinamica requerida de forma explicita.
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false"
	class="menu-orange app-sidebar-menu-primary menu menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-arrow-gray-500 menu-bullet-gray-500 menu-arrow-gray-500 menu-state-bg fw-semibold px-3 mb-5">

	@php
		$homeMenuActive = request()->routeIs(
			'hero.*',
			'banner.*',
			'conectividad.*',
			'indicadores.*',
			'bloques.*',
			'beneficios.*',
			'home-companies.*'
		);
	@endphp

	<div data-kt-menu-trigger="click" class="menu-item {{ $homeMenuActive ? 'here show' : '' }} menu-accordion">

		<span class="menu-link {{ $homeMenuActive ? 'active' : '' }}">
			<span class="menu-icon">
				<i class="ki-outline ki-home-2 fs-2"></i>
			</span>
			<span class="menu-title">inicio</span>
			<span class="menu-arrow"></span>
		</span>


		<div class="menu-sub menu-sub-accordion">

			<div class="menu-item">

				<a class="menu-link {{ request()->routeIs('hero.edit') ? 'active' : '' }}"
					href="{{ route('hero.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-slider fs-3"> <span class="path1"></span> <span class="path2"></span>
							<span class="path3"></span> <span class="path4"></span> </i>
					</span>
					<span class="menu-title"> Hero Inicio</span>
				</a>

			</div>


			<div class="menu-item">

				<a class="menu-link {{ request()->routeIs('banner.edit') ? 'active' : '' }}"
					href="{{ route('banner.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-abstract-26 fs-3"> <span class="path1"></span> <span
								class="path2"></span> </i>
					</span>
					<span class="menu-title">Banners</span>
				</a>

			</div>


			<div class="menu-item">

				<a class="menu-link {{ request()->routeIs('conectividad.*') ? 'active' : '' }}"
					href="{{ route('conectividad.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-fasten fs-3"> <span class="path1"></span> <span class="path2"></span>
						</i>
					</span>
					<span class="menu-title">Conectividad</span>
				</a>

			</div>


			<div class="menu-item">

				<a class="menu-link py-3 {{ request()->routeIs('indicadores.*') ? 'active' : '' }}"
					href="{{ route('indicadores.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-chart-line-star fs-3"> <span class="path1"></span> <span
								class="path2"></span> <span class="path3"></span> </i>
					</span>
					<span class="menu-title">Indicadores</span>
				</a>

			</div>


			<div class="menu-item" data-kt-menu-trigger="hover" data-kt-menu-placement="right-start">

				<a href="#" class="menu-link py-3 {{ request()->routeIs('bloques.edit') ? 'active' : '' }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-chart-simple-2 fs-3"><span class="path1"></span><span
								class="path2"></span><span class="path3"></span><span class="path4"></span></i>
					</span>
					<span class="menu-title">Bloques de Datos</span>
					<span class="menu-arrow"></span>
				</a>



				<div class="menu-sub menu-sub-dropdown p-3 w-200px">

					<div class="menu-item">
						<a href="{{ route('bloques.edit', 'intermodalidad') }}"
							class="menu-link px-1 py-3 {{ request()->routeIs('bloques.edit') && request()->route('slug') == 'intermodalidad' ? 'active' : '' }}">
							<span class="menu-bullet me-0">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Intermodalidad</span>
						</a>
					</div>



					<div class="menu-item">
						<a href="{{ route('bloques.edit', 'conectividad-internacional') }}"
							class="menu-link px-1 py-3 {{ request()->routeIs('bloques.edit') && request()->route('slug') == 'conectividad-internacional' ? 'active' : '' }}">
							<span class="menu-bullet me-0">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Conectividad Internacional</span>
						</a>
					</div>



					<div class="menu-item">
						<a href="{{ route('bloques.edit', 'contexion-tren-maya') }}"
							class="menu-link px-1 py-3 {{ request()->routeIs('bloques.edit') && request()->route('slug') == 'contexion-tren-maya' ? 'active' : '' }}">
							<span class="menu-bullet me-0">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Conexiones Tren Maya</span>
						</a>
					</div>


					<div class="menu-item">
						<a href="{{ route('bloques.edit', 'proyectos-de-infraestructura') }}"
							class="menu-link px-1 py-3 
																	{{ request()->routeIs('bloques.edit') && request()->route('slug') == 'proyectos-de-infraestructura' ? 'active' : '' }}">
							<span class="menu-bullet me-0">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Proyectos Infraestructura</span>
						</a>
					</div>

				</div>

			</div>


			<div class="menu-item">

				<a class="menu-link {{ request()->routeIs('beneficios.*') ? 'active' : '' }}"
					href="{{ route('beneficios.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-check-circle fs-3"> <span class="path1"></span> <span
								class="path2"></span> </i>
					</span>
					<span class="menu-title">Beneficios</span>
				</a>

			</div>

			<div class="menu-item">
				<a class="menu-link {{ request()->routeIs('home-companies.*') ? 'active' : '' }}"
					href="{{ route('home-companies.edit') }}">
					<span class="menu-icon">
						<i class="ki-duotone ki-shop fs-3"><span class="path1"></span><span
								class="path2"></span></i>
					</span>
					<span class="menu-title">Empresas</span>
				</a>
			</div>
		</div>


	</div>

	<div class="menu-item">
		<a class="menu-link {{ request()->routeIs('sectores.*') ? 'active' : '' }}"
			href="{{ route('sectores.index') }}">
			<span class="menu-icon">
				<i class="ki-duotone ki-abstract-28 fs-3"><span class="path1"></span><span class="path2"></span></i>
			</span>
			<span class="menu-title">Sectores</span>
		</a>
	</div>

	<div class="menu-item">
		<a class="menu-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}"
			href="{{ route('admin.blog.index') }}">
			<span class="menu-icon">
				<i class="ki-duotone ki-notepad-edit fs-3"><span class="path1"></span><span class="path2"></span></i>
			</span>
			<span class="menu-title">Blog</span>
		</a>
	</div>

	<div class="menu-item">
		<a class="menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
			href="{{ route('admin.settings.languages.edit') }}">
			<span class="menu-icon">
				<i class="ki-duotone ki-gear fs-3"><span class="path1"></span><span class="path2"></span></i>
			</span>
			<span class="menu-title">Ajustes</span>
		</a>
	</div>

	<div class="menu-item">
		<a class="menu-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
			href="{{ route('usuarios.index') }}">
			<span class="menu-icon">
				<i class="ki-duotone ki-profile-user fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
			</span>
			<span class="menu-title">Usuarios</span>
		</a>
	</div>

</div>
