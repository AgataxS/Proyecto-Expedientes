<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpedienteHistorialEstado extends Model
{
    protected $table = 'expediente_historial_estados';

    protected $fillable = [
        'expediente_id',
        'estado_id',
        'user_id',
        'comentario',
    ];

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(ExpedienteEstado::class, 'estado_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
