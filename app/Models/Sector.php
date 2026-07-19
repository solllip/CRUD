<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de sector para páginas públicas y administración.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $menu_background_image
 * @property bool $is_public
 * @property bool $show_carousel
 * @property array<string, mixed>|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class Sector extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'menu_background_image',
        'is_public',
        'show_carousel',
        'content',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_public' => 'boolean',
        'show_carousel' => 'boolean',
        'content' => 'array',
    ];
}
