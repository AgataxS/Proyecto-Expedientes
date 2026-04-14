<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Armado extends Model
{
    protected $table = 'armados';

    protected $fillable = [
        'expediente_id',
        'generado_por',
        'estado',
        'archivo_path',
        'archivo_nombre',
        'tamano',
        'hash',
        'generado_en',
    ];

    protected $casts = [
        'tamano' => 'integer',
        'generado_en' => 'datetime',
    ];

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function generadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generado_por');
    }
}
