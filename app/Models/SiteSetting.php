<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo para ajustes globales del sitio.
 *
 * @property int $id
 * @property array<int, string>|null $enabled_languages
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class SiteSetting extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = ['enabled_languages'];

    /**
     * Casts de atributos.
     *
     * @var array<string, string>
     */
    protected $casts = ['enabled_languages' => 'array'];

    /**
     * Catálogo de idiomas disponibles.
     *
     * @var array<string, string>
     */
    public const LANGUAGES = [
        'es' => 'Español',
        'en' => 'English',
        'fr' => 'Français',
        'de' => 'Deutsch',
        'zh-CN' => '中文',
    ];

    /**
     * Obtiene los códigos de idiomas activos y válidos.
     *
     * @return array<int, string>
     */
    public static function activeLanguages(): array
    {
        $codes = static::first()?->enabled_languages ?: array_keys(self::LANGUAGES);
        $codes = array_values(array_intersect(array_keys(self::LANGUAGES), $codes));
        return $codes ?: array_keys(self::LANGUAGES);
    }
}
