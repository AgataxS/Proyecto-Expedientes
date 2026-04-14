<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\EvaluacionObservacion;
use App\Models\Expediente;
use App\Models\ExpedienteEstado;
use App\Models\ExpedienteHistorialEstado;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReporteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reportes.ver');
    }

    public function index(Request $request)
    {
        $data = $this->obtenerDatosReporte();

        return Inertia::render('Reportes/Index', $data);
    }

    public function exportPdf()
    {
        $data = $this->obtenerDatosReporte();
        $data['fechaGeneracion'] = now()->setTimezone('America/La_Paz')->format('d/m/Y H:i');

        $pdf = Pdf::loadView('reportes.pdf', $data)->setPaper('a4');

        return $pdf->download('reporte-expedientes-' . now()->format('Y-m-d') . '.pdf');
    }

    // Datos compartidos entre vista web y PDF
    private function obtenerDatosReporte(): array
    {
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

        $porResponsable = User::query()
            ->join('expedientes', 'expedientes.responsable_user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(expedientes.id) as total')
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total')
            ->get();

        $tiempoPorEstado = $this->calcularTiempoPromedioEstados();

        $observacionesPorEstado = EvaluacionObservacion::query()
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get()
            ->keyBy('estado');

        $observaciones = [
            'PENDIENTE' => (int) ($observacionesPorEstado->get('PENDIENTE')?->total ?? 0),
            'SUBSANADA' => (int) ($observacionesPorEstado->get('SUBSANADA')?->total ?? 0),
            'CERRADA' => (int) ($observacionesPorEstado->get('CERRADA')?->total ?? 0),
        ];

        $sinResponsable = Expediente::query()
            ->whereNull('responsable_user_id')
            ->count();

        $bloqueados = Expediente::where('bloqueado', true)->count();
        $activos = Expediente::where('bloqueado', false)->count();
        $totalExpedientes = $bloqueados + $activos;

        return [
            'porEstado' => $porEstado,
            'porResponsable' => $porResponsable,
            'tiempoPorEstado' => $tiempoPorEstado,
            'observaciones' => $observaciones,
            'sinResponsable' => $sinResponsable,
            'bloqueados' => $bloqueados,
            'activos' => $activos,
            'totalExpedientes' => $totalExpedientes,
        ];
    }

    // Tiempo promedio en dias que los expedientes pasan en cada estado
    private function calcularTiempoPromedioEstados(): array
    {
        $historial = ExpedienteHistorialEstado::query()
            ->select('expediente_id', 'estado_id', 'created_at')
            ->orderBy('expediente_id')
            ->orderBy('id')
            ->get();

        $duraciones = [];

        $grouped = $historial->groupBy('expediente_id');

        foreach ($grouped as $expedienteId => $registros) {
            $registros = $registros->values();

            for ($i = 0; $i < $registros->count(); $i++) {
                $current = $registros[$i];
                $next = $registros[$i + 1] ?? null;

                if ($next) {
                    $start = $current->created_at;
                    $end = $next->created_at;
                    $days = $start->diffInHours($end) / 24;
                } else {
                    $days = $current->created_at->diffInHours(now()) / 24;
                }

                $estadoId = $current->estado_id;
                if (!isset($duraciones[$estadoId])) {
                    $duraciones[$estadoId] = [];
                }
                $duraciones[$estadoId][] = round($days, 2);
            }
        }

        $estados = ExpedienteEstado::query()
            ->orderBy('orden')
            ->get(['id', 'codigo', 'nombre', 'color', 'orden']);

        $resultado = [];

        foreach ($estados as $estado) {
            $values = $duraciones[$estado->id] ?? [];
            $count = count($values);
            $promedio = $count > 0 ? round(array_sum($values) / $count, 1) : 0;

            $resultado[] = [
                'id' => $estado->id,
                'codigo' => $estado->codigo,
                'nombre' => $estado->nombre,
                'color' => $estado->color,
                'promedio_dias' => $promedio,
                'total_transiciones' => $count,
            ];
        }

        return $resultado;
    }
}
