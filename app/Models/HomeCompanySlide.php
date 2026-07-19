<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Slide del carrusel de empresas en la portada.
 */
class HomeCompanySlide extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'logo',
        'text',
        'sort_order',
    ];

    /**
     * URL publica de la imagen principal.
     */
    public function imageUrl(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return str_starts_with($this->image, 'assets/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    /**
     * URL publica del logo del slide.
     */
    public function logoUrl(): ?string
    {
        if (empty($this->logo)) {
            return null;
        }

        return str_starts_with($this->logo, 'assets/')
            ? asset($this->logo)
            : asset('storage/' . $this->logo);
    }
}
