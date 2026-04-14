<?php

namespace App\Http\Controllers\Expedientes;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Expediente;
use App\Models\ExpedienteAnalista;
use App\Models\ExpedienteHistorialEstado;
use Inertia\Inertia;

class HistorialController extends Controller
{
    public function show(Expediente $expediente)
    {
        $historial = ExpedienteHistorialEstado::query()
            ->where('expediente_id', $expediente->id)
            ->with(['estado', 'user'])
            ->latest('id')
            ->get();

        $actividad = AuditLog::query()
            ->where('expediente_id', $expediente->id)
            ->with('actor:id,name,email')
            ->orderByDesc('created_at')
            ->paginate(50);

        return Inertia::render('Expedientes/Historial/Show', [
            'expediente' => $expediente,
            'historial' => $historial,
            'actividad' => $actividad,
        ]);
    }

    public function trazabilidad(Expediente $expediente)
    {
        $expediente->load([
            'tipo', 'estado', 'responsable:id,name,email',
            'asignaciones.usuario:id,name,email',
            'asignaciones.asignadoPor:id,name,email',
            'analistas.usuario:id,name,email',
            'analistas.asignadoPor:id,name,email',
        ]);

        $historialEstados = ExpedienteHistorialEstado::query()
            ->where('expediente_id', $expediente->id)
            ->with(['estado', 'user:id,name,email'])
            ->orderBy('created_at')
            ->get();

        $actividad = AuditLog::query()
            ->where('expediente_id', $expediente->id)
            ->with('actor:id,name,email')
            ->orderByDesc('created_at')
            ->paginate(100);

        $totalEventos = AuditLog::where('expediente_id', $expediente->id)->count();
        $eventosPorTipo = AuditLog::where('expediente_id', $expediente->id)
            ->selectRaw("
                CASE
                    WHEN accion LIKE 'documentos.%' OR accion LIKE 'documento.%' THEN 'documentos'
                    WHEN accion LIKE 'evaluaciones.%' OR accion LIKE 'evaluacion.%' OR accion LIKE 'observaciones.%' THEN 'evaluaciones'
                    WHEN accion LIKE 'armados.%' OR accion LIKE 'armado.%' THEN 'armados'
                    WHEN accion LIKE 'validaciones.%' OR accion LIKE 'validacion.%' THEN 'validaciones'
                    WHEN accion LIKE 'analistas.%' THEN 'analistas'
                    WHEN accion LIKE 'expedientes.%' OR accion LIKE 'expediente.%' THEN 'expedientes'
                    ELSE 'otros'
                END as categoria,
                COUNT(*) as total
            ")
            ->groupByRaw("
                CASE
                    WHEN accion LIKE 'documentos.%' OR accion LIKE 'documento.%' THEN 'documentos'
                    WHEN accion LIKE 'evaluaciones.%' OR accion LIKE 'evaluacion.%' OR accion LIKE 'observaciones.%' THEN 'evaluaciones'
                    WHEN accion LIKE 'armados.%' OR accion LIKE 'armado.%' THEN 'armados'
                    WHEN accion LIKE 'validaciones.%' OR accion LIKE 'validacion.%' THEN 'validaciones'
                    WHEN accion LIKE 'analistas.%' THEN 'analistas'
                    WHEN accion LIKE 'expedientes.%' OR accion LIKE 'expediente.%' THEN 'expedientes'
                    ELSE 'otros'
                END
            ")
            ->pluck('total', 'categoria')
            ->toArray();

        return Inertia::render('Expedientes/Trazabilidad/Show', [
            'expediente' => $expediente,
            'historialEstados' => $historialEstados,
            'actividad' => $actividad,
            'stats' => [
                'totalEventos' => $totalEventos,
                'porCategoria' => $eventosPorTipo,
                'totalEstados' => $historialEstados->count(),
                'totalAsignaciones' => $expediente->asignaciones->count(),
                'totalAnalistas' => $expediente->analistas->count(),
            ],
        ]);
    }
}
