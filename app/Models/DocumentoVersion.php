<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoVersion extends Model
{
    protected $table = 'documento_versiones';

    protected $fillable = [
        'expediente_documento_id',
        'version',
        'archivo_path',
        'archivo_nombre',
        'mime',
        'tamano',
        'hash',
        'vigente',
        'comentario',
        'subido_por',
    ];

    protected $casts = [
        'vigente' => 'boolean',
        'tamano' => 'integer',
        'version' => 'integer',
    ];

    public function expedienteDocumento(): BelongsTo
    {
        return $this->belongsTo(ExpedienteDocumento::class, 'expediente_documento_id');
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}
