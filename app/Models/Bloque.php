<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo contenedor de bloques de contenido para la portada.
 *
 * @property int $id
 * @property string $titulo
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Bloque extends Model
{
    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'bloques';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = ['titulo', 'slug'];

    /**
     * Obtiene los ítems asociados ordenados por posición.
     */
    public function items(): HasMany
    {
        return $this->hasMany(BloqueItem::class)->orderBy('orden');
    }
}
