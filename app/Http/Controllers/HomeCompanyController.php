<?php

namespace App\Http\Controllers;

use App\Models\HomeCompanyLogo;
use App\Models\HomeCompanySection;
use App\Models\HomeCompanySlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Administra la sección de empresas mostrada al final del inicio.
 */
class HomeCompanyController extends Controller
{
    /**
     * Muestra el formulario de edición.
     */
    public function edit(): View
    {
        $section = HomeCompanySection::firstOrCreate([], [
            'eyebrow' => 'Las empresas ya están aquí.',
            'title' => 'El siguiente movimiento puede ser el tuyo.',
            'button_text' => 'Ver más empresas',
            'button_url' => '#',
        ]);

        $logos = HomeCompanyLogo::orderBy('sort_order')->get();
        $slides = HomeCompanySlide::orderBy('sort_order')->get();

        return view('admin.home-companies.edit', compact('section', 'logos', 'slides'));
    }

    /**
     * Actualiza la sección completa.
     *
     * @param Request $request Datos del formulario.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'section.eyebrow' => 'nullable|string|max:255',
            'section.title' => 'required|string|max:255',
            'section.button_text' => 'nullable|string|max:255',
            'section.button_url' => 'nullable|string|max:2048',
            'logos' => 'nullable|array',
            'logos.id' => 'nullable|array',
            'logos.id.*' => 'nullable|integer',
            'logos.name' => 'nullable|array',
            'logos.name.*' => 'nullable|string|max:255',
            'logos.image' => 'nullable|array',
            'logos.image.*' => 'nullable|image|max:4096',
            'slides' => 'nullable|array',
            'slides.id' => 'nullable|array',
            'slides.id.*' => 'nullable|integer',
            'slides.text' => 'nullable|array',
            'slides.text.*' => 'nullable|string|max:255',
            'slides.image' => 'nullable|array',
            'slides.image.*' => 'nullable|image|max:8192',
            'slides.logo' => 'nullable|array',
            'slides.logo.*' => 'nullable|image|max:4096',
        ]);

        HomeCompanySection::firstOrCreate([])->update([
            'eyebrow' => $data['section']['eyebrow'] ?? '',
            'title' => $data['section']['title'],
            'button_text' => $data['section']['button_text'] ?? null,
            'button_url' => $data['section']['button_url'] ?? null,
        ]);

        $this->syncLogos($request);
        $this->syncSlides($request);

        return back()->with('ok', 'Sección de empresas actualizada correctamente');
    }

    /**
     * Sincroniza logos ordenables.
     */
    private function syncLogos(Request $request): void
    {
        $idsActuales = [];
        $ids = $request->input('logos.id', []);
        $names = $request->input('logos.name', []);

        foreach ($names as $index => $name) {
            $id = $ids[$index] ?? null;
            $logo = $id ? HomeCompanyLogo::find($id) : new HomeCompanyLogo();
            if (!$logo) {
                continue;
            }

            $image = $request->file("logos.image.$index");
            $hasImage = !empty($logo->image);
            $name = trim((string) $name);

            if ($name === '' && !$image && !$hasImage) {
                continue;
            }

            if ($image instanceof UploadedFile) {
                $logo->image = $image->store('home-companies/logos', 'public');
            }

            $logo->name = $name;
            $logo->sort_order = $index;
            $logo->save();

            $idsActuales[] = $logo->id;
        }

        HomeCompanyLogo::whereNotIn('id', $idsActuales)->delete();
    }

    /**
     * Sincroniza slides ordenables.
     */
    private function syncSlides(Request $request): void
    {
        $idsActuales = [];
        $ids = $request->input('slides.id', []);
        $texts = $request->input('slides.text', []);

        foreach ($texts as $index => $text) {
            $id = $ids[$index] ?? null;
            $slide = $id ? HomeCompanySlide::find($id) : new HomeCompanySlide();
            if (!$slide) {
                continue;
            }

            $image = $request->file("slides.image.$index");
            $logo = $request->file("slides.logo.$index");
            $hasMedia = !empty($slide->image) || !empty($slide->logo);
            $text = trim((string) $text);

            if ($text === '' && !$image && !$logo && !$hasMedia) {
                continue;
            }

            if ($image instanceof UploadedFile) {
                $slide->image = $image->store('home-companies/slides', 'public');
            }

            if ($logo instanceof UploadedFile) {
                $slide->logo = $logo->store('home-companies/slide-logos', 'public');
            }

            $slide->text = $text;
            $slide->sort_order = $index;
            $slide->save();

            $idsActuales[] = $slide->id;
        }

        HomeCompanySlide::whereNotIn('id', $idsActuales)->delete();
    }
}
