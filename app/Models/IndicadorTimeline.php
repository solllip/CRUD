<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de recursos gráficos para la sección timeline de indicadores.
 *
 * @property int $id
 * @property string|null $imagen_horizontal
 * @property string|null $imagen_vertical
 * @property string|null $imagen_mobile
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class IndicadorTimeline extends Model
{
    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'indicador_timelines';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'imagen_horizontal',
        'imagen_vertical',
        'imagen_mobile'
    ];
}
