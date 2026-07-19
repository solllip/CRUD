<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Administra la configuración global del sitio.
 */
class SiteSettingController extends Controller
{
    /**
     * Muestra el formulario de idiomas habilitados.
     */
    public function editLanguages(): View
    {
        $setting = SiteSetting::firstOrCreate([], ['enabled_languages' => array_keys(SiteSetting::LANGUAGES)]);
        $active = $setting->enabled_languages ?: array_keys(SiteSetting::LANGUAGES);
        $languages = SiteSetting::LANGUAGES;
        return view('admin.ajustes.idiomas', compact('setting', 'active', 'languages'));
    }

    /**
     * Actualiza los idiomas habilitados para el sitio.
     *
     * @param Request $request Datos del formulario de idiomas.
     */
    public function updateLanguages(Request $request): RedirectResponse
    {
        $valid = array_keys(SiteSetting::LANGUAGES);
        $data = $request->validate(['enabled_languages' => ['nullable', 'array'], 'enabled_languages.*' => ['string', 'in:'.implode(',', $valid)]]);
        $enabled = array_values(array_unique(array_merge(['es'], $data['enabled_languages'] ?? [])));
        SiteSetting::firstOrCreate([])->update(['enabled_languages' => $enabled ?: $valid]);
        return back()->with('ok', 'Idiomas actualizados');
    }
}
