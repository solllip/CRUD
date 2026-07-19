<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo de ítems asociados a un bloque de contenido.
 *
 * @property int $id
 * @property int $bloque_id
 * @property string|null $titulo
 * @property string|null $descripcion
 * @property string|null $imagen
 * @property int $orden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class BloqueItem extends Model
{
    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'bloque_items';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bloque_id',
        'titulo',
        'descripcion',
        'imagen',
        'orden'
    ];

    /**
     * Obtiene el bloque padre del ítem.
     */
    public function bloque(): BelongsTo
    {
        return $this->belongsTo(Bloque::class);
    }
}
