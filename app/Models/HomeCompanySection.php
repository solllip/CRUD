<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Configuración textual de la sección de empresas en inicio.
 */
class HomeCompanySection extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'eyebrow',
        'title',
        'button_text',
        'button_url',
    ];
}
