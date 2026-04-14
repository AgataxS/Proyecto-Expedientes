<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluacionObservacion extends Model
{
    protected $table = 'evaluacion_observaciones';

    protected $fillable = [
        'evaluacion_documento_id',
        'criterio',
        'descripcion',
        'estado',
        'respuesta',
        'creado_por',
        'subsanado_por',
        'subsanado_en',
        'cerrado_por',
        'cerrado_en',
    ];

    protected $casts = [
        'subsanado_en' => 'datetime',
        'cerrado_en' => 'datetime',
    ];

    public function evaluacionDocumento(): BelongsTo
    {
        return $this->belongsTo(EvaluacionDocumento::class, 'evaluacion_documento_id');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function subsanadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subsanado_por');
    }

    public function cerradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }
}
