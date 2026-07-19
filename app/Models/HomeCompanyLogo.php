<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Logo de empresa mostrado en la sección final de inicio.
 */
class HomeCompanyLogo extends Model
{
    /**
     * Campos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'image',
        'sort_order',
    ];

    /**
     * URL publica del logo.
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
}
