<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Validacion extends Model
{
    protected $table = 'validaciones';

    protected $fillable = [
        'expediente_id',
        'validador_id',
        'decision',
        'comentario',
        'revertida',
        'revertida_en',
        'revertida_por',
        'revertida_motivo',
    ];

    protected $casts = [
        'revertida' => 'boolean',
        'revertida_en' => 'datetime',
    ];

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validador_id');
    }

    public function revertidaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revertida_por');
    }
}
