<?php

namespace App\Services;

use App\Models\Expediente;
use App\Models\ExpedienteHistorialEstado;
use Illuminate\Support\Facades\Auth;

class ExpedienteHistorialService
{
    // Registra un cambio de estado en el historial
    public static function registrar(Expediente $expediente, int $estadoId, ?string $comentario = null): ExpedienteHistorialEstado
    {
        return ExpedienteHistorialEstado::create([
            'expediente_id' => $expediente->id,
            'estado_id' => $estadoId,
            'user_id' => Auth::id(),
            'comentario' => $comentario,
        ]);
    }
}
