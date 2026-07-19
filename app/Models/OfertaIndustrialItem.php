<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfertaIndustrialItem extends Model
{
    protected $fillable = [
        'oferta_industrial_section_id',
        'valor',
        'titulo',
        'descripcion',
        'icono',
        'categoria',
        'boton_texto',
        'boton_url',
        'columnas',
        'orden',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(OfertaIndustrialSection::class, 'oferta_industrial_section_id');
    }
}
