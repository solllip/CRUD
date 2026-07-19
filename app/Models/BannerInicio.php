<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de banners rotativos de la página de inicio.
 *
 * @property int $id
 * @property int $posicion
 * @property string|null $imagen
 * @property string|null $link
 * @property string|null $titulo
 * @property string|null $descripcion
 * @property string|null $texto_boton
 * @property string|null $color_fondo
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class BannerInicio extends Model
{
    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'banner_inicios';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'posicion',
        'imagen',
        'link',
        'titulo',
        'descripcion',
        'texto_boton',
        'color_fondo',
        'user_id'
    ];
}
