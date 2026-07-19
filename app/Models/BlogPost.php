<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de publicación del blog institucional.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $card_image
 * @property string|null $hero_image
 * @property string|null $body_image
 * @property string|null $card_excerpt
 * @property string|null $subtitle
 * @property string|null $source
 * @property string|null $body_html
 * @property bool $is_published
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class BlogPost extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'card_image',
        'hero_image',
        'body_image',
        'card_excerpt',
        'subtitle',
        'source',
        'body_html',
        'is_published',
        'published_at',
    ];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
