<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluacionDocumento extends Model
{
    protected $table = 'evaluacion_documentos';

    protected $fillable = [
        'evaluacion_id',
        'expediente_documento_id',
        'documento_version_id',
        'resultado',
        'comentario',
    ];

    public function evaluacion(): BelongsTo
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }

    public function expedienteDocumento(): BelongsTo
    {
        return $this->belongsTo(ExpedienteDocumento::class, 'expediente_documento_id');
    }

    public function versionEvaluada(): BelongsTo
    {
        return $this->belongsTo(DocumentoVersion::class, 'documento_version_id');
    }

    public function observaciones(): HasMany
    {
        return $this->hasMany(EvaluacionObservacion::class, 'evaluacion_documento_id')->latest('id');
    }
}
