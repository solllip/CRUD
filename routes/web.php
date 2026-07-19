<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BannerInicioController;
use App\Http\Controllers\BeneficioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogFrontController;
use App\Http\Controllers\BloqueController;
use App\Http\Controllers\ConectividadController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HeroInicioController;
use App\Http\Controllers\HomeCompanyController;
use App\Http\Controllers\IndicadorController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\SectorFrontController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\UserController;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index']);
Route::get('/incentivos', function () {
    return view('incentivos');
});
Route::get('/oferta-industrial', function () {
    return view('oferta-industrial');
})->name('oferta-industrial');

Route::get('/aeroespacial', function () {
    return view('aeroespacial');
})->name('aeroespacial');

Route::get('/agreoindustrias', function () {
    return view('agreoindustrias');
})->name('agreoindustrias');

Route::get('/blog', [BlogFrontController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogFrontController::class, 'show'])->name('blog.show');
Route::get('/blog-article', function () {
    $first = BlogPost::where('is_published', true)->orderByDesc('published_at')->orderByDesc('id')->first();

    return $first ? redirect()->route('blog.show', $first->slug) : redirect()->route('blog.index');
})->name('blog.article');
Route::get('/sectores', [SectorFrontController::class, 'index'])->name('sectores.public.index');
Route::get('/sectores/{slug}', [SectorFrontController::class, 'show'])->name('sectores.public.show');

// Rutas para el panel de administración
Route::prefix('adminSETY')->group(function () {

    // LOGIN
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/login/verificar', [LoginController::class, 'showTwoFactorForm'])->name('login.two-factor');
    Route::post('/login/verificar', [LoginController::class, 'verifyTwoFactor'])->name('login.two-factor.verify');
    Route::post('/login/reenviar-codigo', [LoginController::class, 'resendTwoFactorCode'])->name('login.two-factor.resend');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

    Route::middleware(['auth'])->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard.index');
        })->name('dashboard.index');

        Route::get('hero-inicio', [HeroInicioController::class, 'edit'])->name('hero.edit');
        Route::post('hero-inicio', [HeroInicioController::class, 'update'])->name('hero.update');

        Route::get('banner-inicio', [BannerInicioController::class, 'edit'])->name('banner.edit');
        Route::post('banner-inicio', [BannerInicioController::class, 'update'])->name('banner.update');

        Route::get('conectividad', [ConectividadController::class, 'edit'])->name('conectividad.edit');
        Route::post('conectividad', [ConectividadController::class, 'update'])->name('conectividad.update');
        Route::post('conectividad/orden', [ConectividadController::class, 'orden'])->name('conectividad.orden');

        Route::get('indicadores', [IndicadorController::class, 'edit'])->name('indicadores.edit');
        Route::post('indicadores', [IndicadorController::class, 'update'])->name('indicadores.update');

        Route::get('bloques/{slug}', [BloqueController::class, 'edit'])->name('bloques.edit');
        Route::post('bloques/{slug}', [BloqueController::class, 'update'])->name('bloques.update');

        Route::get('beneficios', [BeneficioController::class, 'edit'])->name('beneficios.edit');
        Route::post('beneficios', [BeneficioController::class, 'update'])->name('beneficios.update');
        Route::get('empresas-inicio', [HomeCompanyController::class, 'edit'])->name('home-companies.edit');
        Route::post('empresas-inicio', [HomeCompanyController::class, 'update'])->name('home-companies.update');
        Route::resource('sectores', SectorController::class)->parameters(['sectores' => 'sector'])->except('show');
        Route::get('blog', [BlogController::class, 'index'])->name('admin.blog.index');
        Route::get('blog/create', [BlogController::class, 'create'])->name('admin.blog.create');
        Route::post('blog', [BlogController::class, 'store'])->name('admin.blog.store');
        Route::get('blog/settings', [BlogController::class, 'settingsEdit'])->name('admin.blog.settings.edit');
        Route::post('blog/settings', [BlogController::class, 'settingsUpdate'])->name('admin.blog.settings.update');
        Route::get('blog/{blog}/edit', [BlogController::class, 'edit'])->name('admin.blog.edit');
        Route::put('blog/{blog}', [BlogController::class, 'update'])->name('admin.blog.update');
        Route::delete('blog/{blog}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');
        Route::get('ajustes/idiomas', [SiteSettingController::class, 'editLanguages'])->name('admin.settings.languages.edit');
        Route::post('ajustes/idiomas', [SiteSettingController::class, 'updateLanguages'])->name('admin.settings.languages.update');

        Route::get('search', [SearchController::class, 'search']);

        Route::get('perfil', [UserController::class, 'profile'])->name('usuarios.profile');
        Route::put('perfil', [UserController::class, 'updateProfile'])->name('usuarios.profile.update');
        Route::get('usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
        Route::post('usuarios', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('usuarios/{usuario}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
        Route::delete('usuarios/{usuario}', [UserController::class, 'destroy'])->name('usuarios.destroy');

        Route::post('/logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect('/adminSETY/login');
        })->name('logout');

    }); // END AUTH

});

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');
