<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(string $accion, ?Model $entidad = null, ?int $expedienteId = null, array $data = []): void
    {
        try {
            $req = request();

            AuditLog::create([
                'actor_id' => Auth::id(),
                'accion' => $accion,

                'entidad_type' => $entidad ? get_class($entidad) : null,
                'entidad_id' => $entidad?->getKey(),

                'expediente_id' => $expedienteId,

                'data' => $data ?: null,

                'ip' => $req?->ip(),
                'user_agent' => substr((string)($req?->userAgent() ?? ''), 0, 255) ?: null,
                'ruta' => $req?->path(),
                'metodo' => $req?->method(),
            ]);
        } catch (\Throwable $e) {
            // No interrumpir el flujo si falla
        }
    }
}
