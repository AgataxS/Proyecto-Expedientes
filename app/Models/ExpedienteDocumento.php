<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExpedienteDocumento extends Model
{
    protected $table = 'expediente_documentos';

    protected $fillable = [
        'expediente_id',
        'documento_tipo_id',
        'estado',
        'requerido',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'requerido' => 'boolean',
    ];

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(DocumentoTipo::class, 'documento_tipo_id');
    }

    public function versiones(): HasMany
    {
        return $this->hasMany(DocumentoVersion::class, 'expediente_documento_id')->orderByDesc('version');
    }

    public function versionVigente(): HasOne
    {
        return $this->hasOne(DocumentoVersion::class, 'expediente_documento_id')->where('vigente', true);
    }
}
