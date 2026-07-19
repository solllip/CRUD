<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo de detalle de conectividad marítima.
 *
 * @property int $id
 * @property int $conectividad_id
 * @property string|null $linea
 * @property string|null $ruta
 * @property string|null $frecuencia
 * @property string|null $duracion
 * @property int $orden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ConectividadMaritima extends Model
{
    use HasFactory;

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conectividad_id',
        'linea',
        'ruta',
        'frecuencia',
        'duracion',
        'orden'
    ];

    /**
     * Obtiene el bloque global de conectividad al que pertenece.
     */
    public function conectividad(): BelongsTo
    {
        return $this->belongsTo(Conectividad::class);
    }
}
