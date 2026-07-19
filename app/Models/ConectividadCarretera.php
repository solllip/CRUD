<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo de detalle de conectividad carretera.
 *
 * @property int $id
 * @property int $conectividad_id
 * @property string|null $color
 * @property string|null $empresa
 * @property int $orden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ConectividadCarretera extends Model
{
    use HasFactory;

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conectividad_id',
        'color',
        'empresa',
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
