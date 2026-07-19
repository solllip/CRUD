<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Almacena los envíos realizados desde formularios públicos.
 *
 * @property int $id
 * @property string $form_type
 * @property string|null $name
 * @property string|null $company
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $subject
 * @property string|null $message
 * @property array<string, mixed>|null $payload
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class FormSubmission extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_type',
        'name',
        'company',
        'phone',
        'email',
        'subject',
        'message',
        'payload',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = ['payload' => 'array'];

    /**
     * Etiquetas legibles por tipo de formulario.
     *
     * @var array<string, string>
     */
    public const TYPE_LABELS = [
        'contact' => 'Contacto',
        'incentives' => 'Incentivos',
    ];

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->form_type] ?? ucfirst($this->form_type);
    }

    /**
     * Etiquetas legibles para campos guardados en payload.
     *
     * @return array<string, string>
     */
    public static function fieldLabels(): array
    {
        return [
            'nombre' => 'Nombre',
            'empresa' => 'Empresa',
            'telefono' => 'Teléfono',
            'asunto' => 'Asunto',
            'email' => 'Correo electrónico',
            'mensaje' => 'Mensaje',
            'cargo' => 'Cargo',
            'sector' => 'Sector de la empresa',
            'tipo_proyecto' => 'Tipo de proyecto',
            'etapa' => 'Etapa del proyecto',
            'zona' => 'Municipio o zona de interés',
            'monto' => 'Monto estimado de inversión',
            'empleos' => 'Empleos estimados a generar',
            'descripcion' => 'Descripción del proyecto',
        ];
    }
}
