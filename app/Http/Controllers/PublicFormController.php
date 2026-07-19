<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Recibe y almacena los formularios públicos del sitio.
 */
class PublicFormController extends Controller
{
    /**
     * Guarda el formulario de contacto.
     */
    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'empresa' => ['nullable', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'asunto' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'mensaje' => ['required', 'string', 'max:5000'],
        ]);

        $submission = FormSubmission::create([
            'form_type' => 'contact',
            'name' => $data['nombre'],
            'company' => $data['empresa'] ?? null,
            'phone' => $data['telefono'],
            'email' => $data['email'],
            'subject' => $data['asunto'],
            'message' => $data['mensaje'],
            'payload' => $data,
        ]);

        $this->notifyRecipients($submission);

        return back()->with('ok', 'Gracias, recibimos tu mensaje.');
    }

    /**
     * Guarda el formulario de incentivos.
     */
    public function incentives(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'tipo_proyecto' => ['required', 'string', 'max:255'],
            'etapa' => ['required', 'string', 'max:255'],
            'zona' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'string', 'max:255'],
            'empleos' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:5000'],
        ]);

        $submission = FormSubmission::create([
            'form_type' => 'incentives',
            'name' => $data['nombre'],
            'phone' => $data['telefono'],
            'email' => $data['email'],
            'subject' => 'Solicitud de incentivos',
            'message' => $data['descripcion'],
            'payload' => $data,
        ]);

        $this->notifyRecipients($submission);

        return back()->with('ok', 'Gracias, recibimos tu solicitud de incentivos.');
    }

    /**
     * Envía notificación a los correos configurados sin bloquear el guardado.
     */
    private function notifyRecipients(FormSubmission $submission): void
    {
        $recipients = SiteSetting::current()->recipientEmails();

        if (! $recipients) {
            return;
        }

        try {
            Mail::send('emails.forms.submission', ['submission' => $submission], function ($message) use ($recipients, $submission) {
                $message
                    ->to($recipients)
                    ->subject('Nuevo formulario de '.$submission->typeLabel());

                if (filter_var($submission->email, FILTER_VALIDATE_EMAIL)) {
                    $message->replyTo($submission->email, $submission->name);
                }
            });
        } catch (\Throwable $exception) {
            Log::error('No se pudo enviar notificación de formulario', [
                'submission_id' => $submission->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
