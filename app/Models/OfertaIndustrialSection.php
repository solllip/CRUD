<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class OfertaIndustrialSection extends Model
{
    protected $fillable = [
        'clave',
        'titulo',
        'titulo_resaltado',
        'subtitulo',
        'descripcion',
        'imagen',
        'boton_primario_texto',
        'boton_primario_url',
        'boton_secundario_texto',
        'boton_secundario_url',
        'orden',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OfertaIndustrialItem::class)->orderBy('orden');
    }

    public function imageUrl(): ?string
    {
        if (!$this->imagen) {
            return null;
        }

        if (str_starts_with($this->imagen, 'assets/')) {
            return asset($this->imagen);
        }

        return Storage::url($this->imagen);
    }
}
