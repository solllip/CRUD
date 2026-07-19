<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Administra los envíos recibidos desde formularios públicos.
 */
class FormSubmissionController extends Controller
{
    /**
     * Lista los envíos de formularios.
     */
    public function index(Request $request): View
    {
        $type = $request->string('type')->toString();
        $submissions = FormSubmission::query()
            ->when($type, fn ($query) => $query->where('form_type', $type))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $types = FormSubmission::TYPE_LABELS;

        return view('admin.formularios.index', compact('submissions', 'types', 'type'));
    }

    /**
     * Muestra el detalle de un envío.
     */
    public function show(FormSubmission $submission): View
    {
        $labels = FormSubmission::fieldLabels();
        return view('admin.formularios.show', compact('submission', 'labels'));
    }

    /**
     * Elimina un envío.
     */
    public function destroy(FormSubmission $submission): RedirectResponse
    {
        $submission->delete();
        return redirect()->route('admin.forms.index')->with('ok', 'Envío eliminado');
    }
}
