<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluacion extends Model
{
    protected $table = 'evaluaciones';

    protected $fillable = [
        'expediente_id',
        'evaluador_id',
        'estado',
        'resultado_global',
        'comentario_general',
        'cerrado_en',
    ];

    protected $casts = [
        'cerrado_en' => 'datetime',
    ];

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function evaluador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluador_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(EvaluacionDocumento::class, 'evaluacion_id');
    }
}
