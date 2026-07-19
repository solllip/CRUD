<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de indicadores numéricos mostrados en inicio.
 *
 * @property int $id
 * @property string|null $prefijo
 * @property int|float|string|null $numero
 * @property string|null $titulo
 * @property int $orden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class Indicador extends Model
{
    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'indicadores';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prefijo',
        'numero',
        'titulo',
        'orden'
    ];
}
