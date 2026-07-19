{{--
	Archivo: resources/views/admin/layouts/header/navbar.blade.php
	Tipo: Plantilla de maquetacion
	Proposito: Define la estructura base de la interfaz para la seccion 'Navbar'.
	Variables principales: Ninguna variable dinamica requerida de forma explicita.
	Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="app-navbar flex-grow-1 justify-content-end" id="kt_app_header_navbar">
	<div class="app-navbar-item d-flex align-items-stretch flex-lg-grow-1">

		<div id="kt_header_search" class="header-search d-flex align-items-center w-lg-350px"
			data-kt-search-keypress="true" data-kt-search-min-length="2" data-kt-search-enter="enter"
			data-kt-search-layout="menu" data-kt-search-responsive="true" data-kt-menu-trigger="auto"
			data-kt-menu-permanent="true" data-kt-menu-placement="bottom-start">

			<div data-kt-search-element="toggle" class="search-toggle-mobile d-flex d-lg-none align-items-center">
				<div class="d-flex">
					<i class="ki-outline ki-magnifier fs-1 fs-1"></i>
				</div>
			</div>


			<form data-kt-search-element="form" class="d-none d-lg-block w-100 position-relative mb-5 mb-lg-0"
				autocomplete="off">

				<input type="hidden" />


				<i
					class="ki-outline ki-magnifier search-icon fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-5"></i>


				<input type="text" class="search-input form-control form-control border h-lg-45px ps-13" name="search"
					value="" placeholder="Search..." data-kt-search-element="input" />


				<span class="search-spinner position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-5"
					data-kt-search-element="spinner">
					<span class="spinner-border h-15px w-15px align-middle text-gray-500"></span>
				</span>


				<span
					class="search-reset btn btn-flush btn-active-color-primary position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-4"
					data-kt-search-element="clear">
					<i class="ki-outline ki-cross fs-2 fs-lg-1 me-0"></i>
				</span>

			</form>


			<div data-kt-search-element="content"
				class="menu menu-sub menu-sub-dropdown py-7 px-7 overflow-hidden w-300px w-md-350px">

				<div data-kt-search-element="wrapper">

					<div data-kt-search-element="results" class="d-none">

						<div class="scroll-y mh-200px mh-lg-350px">

							<h3 class="fs-5 text-muted m-0 pb-5" data-kt-search-element="category-title">Users</h3>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<img src="/metronic/assets/media/avatars/300-6.jpg" alt="" />
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Karina Clark</span>
									<span class="fs-7 fw-semibold text-muted">Marketing Manager</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<img src="/metronic/assets/media/avatars/300-2.jpg" alt="" />
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Olivia Bold</span>
									<span class="fs-7 fw-semibold text-muted">Software Engineer</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<img src="/metronic/assets/media/avatars/300-9.jpg" alt="" />
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Ana Clark</span>
									<span class="fs-7 fw-semibold text-muted">UI/UX Designer</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<img src="/metronic/assets/media/avatars/300-14.jpg" alt="" />
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Nick Pitola</span>
									<span class="fs-7 fw-semibold text-muted">Art Director</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<img src="/metronic/assets/media/avatars/300-11.jpg" alt="" />
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Edward Kulnic</span>
									<span class="fs-7 fw-semibold text-muted">System Administrator</span>
								</div>

							</a>


							<h3 class="fs-5 text-muted m-0 pt-5 pb-5" data-kt-search-element="category-title">Customers
							</h3>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<img class="w-20px h-20px"
											src="/metronic/assets/media/svg/brand-logos/volicity-9.svg" alt="" />
									</span>
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Company Rbranding</span>
									<span class="fs-7 fw-semibold text-muted">UI Design</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<img class="w-20px h-20px" src="/metronic/assets/media/svg/brand-logos/tvit.svg"
											alt="" />
									</span>
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Company Re-branding</span>
									<span class="fs-7 fw-semibold text-muted">Web Development</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<img class="w-20px h-20px" src="/metronic/assets/media/svg/misc/infography.svg"
											alt="" />
									</span>
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Business Analytics App</span>
									<span class="fs-7 fw-semibold text-muted">Administration</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<img class="w-20px h-20px" src="/metronic/assets/media/svg/brand-logos/leaf.svg"
											alt="" />
									</span>
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">EcoLeaf App Launch</span>
									<span class="fs-7 fw-semibold text-muted">Marketing</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<img class="w-20px h-20px"
											src="/metronic/assets/media/svg/brand-logos/tower.svg" alt="" />
									</span>
								</div>


								<div class="d-flex flex-column justify-content-start fw-semibold">
									<span class="fs-6 fw-semibold">Tower Group Website</span>
									<span class="fs-7 fw-semibold text-muted">Google Adwords</span>
								</div>

							</a>


							<h3 class="fs-5 text-muted m-0 pt-5 pb-5" data-kt-search-element="category-title">Projects
							</h3>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<i class="ki-outline ki-notepad fs-2 text-primary"></i>
									</span>
								</div>


								<div class="d-flex flex-column">
									<span class="fs-6 fw-semibold">Si-Fi Project by AU Themes</span>
									<span class="fs-7 fw-semibold text-muted">#45670</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<i class="ki-outline ki-frame fs-2 text-primary"></i>
									</span>
								</div>


								<div class="d-flex flex-column">
									<span class="fs-6 fw-semibold">Shopix Mobile App Planning</span>
									<span class="fs-7 fw-semibold text-muted">#45690</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<i class="ki-outline ki-message-text-2 fs-2 text-primary"></i>
									</span>
								</div>


								<div class="d-flex flex-column">
									<span class="fs-6 fw-semibold">Finance Monitoring SAAS Discussion</span>
									<span class="fs-7 fw-semibold text-muted">#21090</span>
								</div>

							</a>


							<a href="#" class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">

								<div class="symbol symbol-40px me-4">
									<span class="symbol-label bg-light">
										<i class="ki-outline ki-profile-circle fs-2 text-primary"></i>
									</span>
								</div>


								<div class="d-flex flex-column">
									<span class="fs-6 fw-semibold">Dashboard Analitics Launch</span>
									<span class="fs-7 fw-semibold text-muted">#34560</span>
								</div>

							</a>

						</div>

					</div>



					<div data-kt-search-element="empty" class="text-center d-none">

						<div class="pt-10 pb-10">
							<i class="ki-outline ki-search-list fs-4x opacity-50"></i>
						</div>


						<div class="pb-15 fw-semibold">
							<h3 class="text-gray-600 fs-5 mb-2">No se encontraron resultados</h3>
							<div class="text-muted fs-7">Intente con palabras mas exactas</div>
						</div>

					</div>

				</div>


				<form data-kt-search-element="advanced-options-form" class="pt-1 d-none">

					<h3 class="fw-semibold text-gray-900 mb-7">Advanced Search</h3>


					<div class="mb-5">
						<input type="text" class="form-control form-control-sm form-control-solid"
							placeholder="Contains the word" name="query" />
					</div>


					<div class="mb-5">

						<div class="nav-group nav-group-fluid">

							<label>
								<input type="radio" class="btn-check" name="type" value="has" checked="checked" />
								<span class="btn btn-sm btn-color-muted btn-active btn-active-primary">All</span>
							</label>


							<label>
								<input type="radio" class="btn-check" name="type" value="users" />
								<span class="btn btn-sm btn-color-muted btn-active btn-active-primary px-4">Users</span>
							</label>


							<label>
								<input type="radio" class="btn-check" name="type" value="orders" />
								<span
									class="btn btn-sm btn-color-muted btn-active btn-active-primary px-4">Orders</span>
							</label>


							<label>
								<input type="radio" class="btn-check" name="type" value="projects" />
								<span
									class="btn btn-sm btn-color-muted btn-active btn-active-primary px-4">Projects</span>
							</label>

						</div>

					</div>


					<div class="mb-5">
						<input type="text" name="assignedto" class="form-control form-control-sm form-control-solid"
							placeholder="Assigned to" value="" />
					</div>


					<div class="mb-5">
						<input type="text" name="collaborators" class="form-control form-control-sm form-control-solid"
							placeholder="Collaborators" value="" />
					</div>


					<div class="mb-5">

						<div class="nav-group nav-group-fluid">

							<label>
								<input type="radio" class="btn-check" name="attachment" value="has" checked="checked" />
								<span class="btn btn-sm btn-color-muted btn-active btn-active-primary">Has
									attachment</span>
							</label>


							<label>
								<input type="radio" class="btn-check" name="attachment" value="any" />
								<span class="btn btn-sm btn-color-muted btn-active btn-active-primary px-4">Any</span>
							</label>

						</div>

					</div>


					<div class="mb-5">
						<select name="timezone" aria-label="Select a Timezone" data-control="select2"
							data-dropdown-parent="#kt_header_search" data-placeholder="date_period"
							class="form-select form-select-sm form-select-solid">
							<option value="next">Within the next</option>
							<option value="last">Within the last</option>
							<option value="between">Between</option>
							<option value="on">On</option>
						</select>
					</div>


					<div class="row mb-8">

						<div class="col-6">
							<input type="number" name="date_number"
								class="form-control form-control-sm form-control-solid" placeholder="Lenght" value="" />
						</div>


						<div class="col-6">
							<select name="date_typer" aria-label="Select a Timezone" data-control="select2"
								data-dropdown-parent="#kt_header_search" data-placeholder="Period"
								class="form-select form-select-sm form-select-solid">
								<option value="days">Days</option>
								<option value="weeks">Weeks</option>
								<option value="months">Months</option>
								<option value="years">Years</option>
							</select>
						</div>

					</div>


					<div class="d-flex justify-content-end">
						<button type="reset" class="btn btn-sm btn-light fw-bold btn-active-light-primary me-2"
							data-kt-search-element="advanced-options-form-cancel">Cancel</button>
						<a href="utilities/search/horizontal.html" class="btn btn-sm fw-bold btn-primary"
							data-kt-search-element="advanced-options-form-search">Search</a>
					</div>

				</form>


				<form data-kt-search-element="preferences" class="pt-1 d-none">

					<h3 class="fw-semibold text-gray-900 mb-7">Search Preferences</h3>


					<div class="pb-4 border-bottom">
						<label
							class="form-check form-switch form-switch-sm form-check-custom form-check-solid flex-stack">
							<span class="form-check-label text-gray-700 fs-6 fw-semibold ms-0 me-2">Projects</span>
							<input class="form-check-input" type="checkbox" value="1" checked="checked" />
						</label>
					</div>


					<div class="py-4 border-bottom">
						<label
							class="form-check form-switch form-switch-sm form-check-custom form-check-solid flex-stack">
							<span class="form-check-label text-gray-700 fs-6 fw-semibold ms-0 me-2">Targets</span>
							<input class="form-check-input" type="checkbox" value="1" checked="checked" />
						</label>
					</div>


					<div class="py-4 border-bottom">
						<label
							class="form-check form-switch form-switch-sm form-check-custom form-check-solid flex-stack">
							<span class="form-check-label text-gray-700 fs-6 fw-semibold ms-0 me-2">Affiliate
								Programs</span>
							<input class="form-check-input" type="checkbox" value="1" />
						</label>
					</div>


					<div class="py-4 border-bottom">
						<label
							class="form-check form-switch form-switch-sm form-check-custom form-check-solid flex-stack">
							<span class="form-check-label text-gray-700 fs-6 fw-semibold ms-0 me-2">Referrals</span>
							<input class="form-check-input" type="checkbox" value="1" checked="checked" />
						</label>
					</div>


					<div class="py-4 border-bottom">
						<label
							class="form-check form-switch form-switch-sm form-check-custom form-check-solid flex-stack">
							<span class="form-check-label text-gray-700 fs-6 fw-semibold ms-0 me-2">Users</span>
							<input class="form-check-input" type="checkbox" value="1" />
						</label>
					</div>


					<div class="d-flex justify-content-end pt-7">
						<button type="reset" class="btn btn-sm btn-light fw-bold btn-active-light-primary me-2"
							data-kt-search-element="preferences-dismiss">Cancel</button>
						<button type="submit" class="btn btn-sm fw-bold btn-primary">Save Changes</button>
					</div>

				</form>

			</div>

		</div>

	</div>

	<div class="app-navbar-item ms-2 ms-lg-6" id="kt_header_user_menu_toggle">

		<div class="cursor-pointer symbol symbol-circle symbol-30px symbol-lg-45px"
			data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
			data-kt-menu-placement="bottom-end">
			<span class="fw-bold">
				{{ auth()->user()->name }}
			</span>
		</div>

		<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
			data-kt-menu="true">

			<div class="menu-item px-5">
				<a href="{{ route('usuarios.profile') }}" class="menu-link px-5">
					Mi usuario
				</a>
			</div>

			<div class="menu-item px-5">
				<form method="POST" action="{{ route('logout') }}">
					@csrf

					<button type="submit" class="menu-link px-5 btn btn-link text-start w-100">
						Cerrar sesión
					</button>
				</form>
			</div>

		</div>


	</div>


	<div class="app-navbar-item ms-2 ms-lg-6 me-lg-6">

		<form method="POST" action="{{ route('logout') }}">
			@csrf
			<button type="submit"
				class="btn btn-icon btn-custom btn-color-gray-600 btn-active-color-primary w-35px h-35px w-md-40px h-md-40px">
				<i class="ki-outline ki-exit-right fs-1"></i>
			</button>
		</form>

	</div>


	<div class="app-navbar-item ms-2 ms-lg-6 ms-n2 me-3 d-flex d-lg-none">
		<div class="btn btn-icon btn-custom btn-color-gray-600 btn-active-color-primary w-35px h-35px w-md-40px h-md-40px"
			id="kt_app_aside_mobile_toggle">
			<form method="POST" action="{{ route('logout') }}">
				@csrf
				<button type="submit" class="menu-link px-5 btn btn-link text-start w-100">
					<i class="ki-outline ki-burger-menu-2 fs-2"></i>
				</button>
			</form>

		</div>
	</div>

</div>
