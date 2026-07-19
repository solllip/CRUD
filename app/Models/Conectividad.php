<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo base de conectividad por tipo (marítima, aérea o carretera).
 *
 * @property int $id
 * @property string $tipo
 * @property string|null $titulo
 * @property string|null $descripcion
 * @property string|null $imagen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Conectividad extends Model
{
    use HasFactory;

    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'conectividades';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tipo',
        'titulo',
        'descripcion',
        'imagen'
    ];

    /**
     * Obtiene los registros de conectividad marítima ordenados.
     */
    public function maritimas(): HasMany
    {
        return $this->hasMany(ConectividadMaritima::class)
            ->orderBy('orden');
    }

    /**
     * Obtiene los registros de conectividad aérea ordenados.
     */
    public function aereas(): HasMany
    {
        return $this->hasMany(ConectividadAerea::class)
            ->orderBy('orden');
    }

    /**
     * Obtiene los registros de conectividad carretera ordenados.
     */
    public function carreteras(): HasMany
    {
        return $this->hasMany(ConectividadCarretera::class)
            ->orderBy('orden');
    }
}
