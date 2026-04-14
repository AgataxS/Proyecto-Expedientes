<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ExpedienteAnalista extends Model
{
    public const MODULOS = [
        'DOCUMENTOS' => 'Documentos',
        'EVALUACION' => 'Evaluacion',
        'ARMADO' => 'Armado PDF',
        'VALIDACION' => 'Validacion',
    ];

    protected $fillable = [
        'expediente_id',
        'user_id',
        'asignado_por',
        'modulo',
        'tarea',
        'plazo_dias',
        'fecha_limite',
        'estado',
        'completado_en',
        'comentario_completado',
    ];

    protected $casts = [
        'completado_en' => 'datetime',
        'fecha_limite' => 'datetime',
    ];

    protected $appends = ['semaforo'];

    public function getSemaforoAttribute(): string
    {
        if ($this->estado === 'COMPLETADO') {
            return 'completado';
        }

        if (! $this->fecha_limite) {
            return 'sin_plazo';
        }

        $ahora = Carbon::now();
        $limite = Carbon::parse($this->fecha_limite);
        $diasRestantes = $ahora->diffInDays($limite, false);

        if ($diasRestantes < 0) {
            return 'rojo';
        }

        if ($diasRestantes <= 2) {
            return 'amarillo';
        }

        return 'verde';
    }

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }
}
