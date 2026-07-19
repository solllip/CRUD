<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo de contenido principal (Hero) de la portada.
 *
 * @property int $id
 * @property string $titulo
 * @property string $descripcion
 * @property string|null $video_url
 * @property string|null $banner_image
 * @property string|null $banner_link
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class HeroInicio extends Model
{
    use HasFactory;

    /**
     * Tabla asociada.
     *
     * @var string
     */
    protected $table = 'hero_inicios';

    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'video_url',
        'banner_image',
        'banner_link',
        'user_id'
    ];

    /**
     * Obtiene el usuario que realizó la última actualización.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
