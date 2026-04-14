<?php

namespace App\Http\Controllers;

use App\Models\Armado;
use App\Models\AuditLog;
use App\Models\Evaluacion;
use App\Models\EvaluacionObservacion;
use App\Models\Expediente;
use App\Models\ExpedienteDocumento;
use App\Models\ExpedienteEstado;
use App\Models\ExpedienteTipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalExpedientes = Expediente::count();

        $kpis = [
            'total_expedientes' => $totalExpedientes,
            'bloqueados' => Expediente::where('bloqueado', true)->count(),
            'pendientes_validacion' => Expediente::where('validacion_estado', 'PENDIENTE')->count(),
            'aprobados' => Expediente::where('validacion_estado', 'APROBADO')->count(),
            'rechazados' => Expediente::where('validacion_estado', 'RECHAZADO')->count(),

            'documentos_pendientes' => ExpedienteDocumento::where('estado', 'PENDIENTE')->count(),
            'documentos_recibidos' => ExpedienteDocumento::where('estado', 'RECIBIDO')->count(),

            'evaluaciones_abiertas' => Evaluacion::where('estado', 'ABIERTA')->count(),

            'obs_pendientes' => EvaluacionObservacion::where('estado', 'PENDIENTE')->count(),
            'obs_subsanadas' => EvaluacionObservacion::where('estado', 'SUBSANADA')->count(),
        ];

        $porEstado = ExpedienteEstado::query()
            ->leftJoin('expedientes', 'expedientes.estado_id', '=', 'expediente_estados.id')
            ->select(
                'expediente_estados.id',
                'expediente_estados.codigo',
                'expediente_estados.nombre',
                'expediente_estados.color',
                'expediente_estados.orden',
                DB::raw('COUNT(expedientes.id) as total')
            )
            ->groupBy(
                'expediente_estados.id',
                'expediente_estados.codigo',
                'expediente_estados.nombre',
                'expediente_estados.color',
                'expediente_estados.orden'
            )
            ->orderBy('expediente_estados.orden')
            ->get();

        $porTipo = ExpedienteTipo::query()
            ->leftJoin('expedientes', 'expedientes.expediente_tipo_id', '=', 'expediente_tipos.id')
            ->select(
                'expediente_tipos.id',
                'expediente_tipos.nombre',
                'expediente_tipos.activo',
                DB::raw('COUNT(expedientes.id) as total')
            )
            ->groupBy('expediente_tipos.id', 'expediente_tipos.nombre', 'expediente_tipos.activo')
            ->orderBy('expediente_tipos.nombre')
            ->get();

        $recientes = Expediente::query()
            ->with([
                'tipo:id,nombre',
                'estado:id,nombre,color',
                'responsable:id,name',
            ])
            ->latest('id')
            ->take(10)
            ->get([
                'id',
                'codigo',
                'numero',
                'expediente_tipo_id',
                'estado_id',
                'solicitante',
                'entidad',
                'fecha_ingreso',
                'responsable_user_id',
                'validacion_estado',
                'bloqueado',
                'created_at',
            ]);

        $armadosRecientes = Armado::query()
            ->with(['expediente:id,codigo', 'generadoPor:id,name'])
            ->latest('id')
            ->take(6)
            ->get([
                'id',
                'expediente_id',
                'generado_por',
                'estado',
                'archivo_nombre',
                'tamano',
                'generado_en',
                'created_at',
            ]);

        $puedeVerAuditoria = $request->user()?->can('auditoria.ver') ?? false;

        $actividad = [];
        if ($puedeVerAuditoria) {
            $actividad = AuditLog::query()
                ->with(['actor:id,name', 'expediente:id,codigo'])
                ->latest('id')
                ->take(15)
                ->get([
                    'id',
                    'actor_id',
                    'accion',
                    'entidad_type',
                    'entidad_id',
                    'expediente_id',
                    'data',
                    'created_at',
                ]);
        }

        $userId = $request->user()?->id;

        $miCargaExpedientes = Expediente::query()
            ->where('responsable_user_id', $userId)
            ->with([
                'tipo:id,nombre',
                'estado:id,nombre,color,codigo',
            ])
            ->orderByDesc('ultima_actividad_at')
            ->take(20)
            ->get([
                'id',
                'codigo',
                'numero',
                'expediente_tipo_id',
                'estado_id',
                'solicitante',
                'entidad',
                'validacion_estado',
                'bloqueado',
                'ultima_actividad_at',
                'created_at',
                'responsable_user_id',
            ]);

        $miCargaPorEstado = ExpedienteEstado::query()
            ->leftJoin('expedientes', function ($join) use ($userId) {
                $join->on('expedientes.estado_id', '=', 'expediente_estados.id')
                    ->where('expedientes.responsable_user_id', '=', $userId);
            })
            ->select(
                'expediente_estados.id',
                'expediente_estados.nombre',
                'expediente_estados.color',
                'expediente_estados.codigo',
                'expediente_estados.orden',
                DB::raw('COUNT(expedientes.id) as total')
            )
            ->groupBy(
                'expediente_estados.id',
                'expediente_estados.nombre',
                'expediente_estados.color',
                'expediente_estados.codigo',
                'expediente_estados.orden'
            )
            ->orderBy('expediente_estados.orden')
            ->get();

        $miActividadReciente = AuditLog::query()
            ->where('actor_id', $userId)
            ->with(['expediente:id,codigo'])
            ->latest('id')
            ->take(10)
            ->get([
                'id',
                'actor_id',
                'accion',
                'entidad_type',
                'entidad_id',
                'expediente_id',
                'data',
                'created_at',
            ]);

        return Inertia::render('Dashboard', [
            'kpis' => $kpis,
            'porEstado' => $porEstado,
            'porTipo' => $porTipo,
            'recientes' => $recientes,
            'armadosRecientes' => $armadosRecientes,
            'actividad' => $actividad,
            'puedeVerAuditoria' => $puedeVerAuditoria,
            'miCargaExpedientes' => $miCargaExpedientes,
            'miCargaPorEstado' => $miCargaPorEstado,
            'miActividadReciente' => $miActividadReciente,
        ]);
    }
}
