<?php

namespace App\Http\Controllers\Evaluaciones;

use App\Http\Controllers\Controller;
use App\Models\Evaluacion;
use App\Models\EvaluacionDocumento;
use App\Models\EvaluacionObservacion;
use App\Models\Expediente;
use App\Models\ExpedienteDocumento;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PDF;

class EvaluacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:evaluaciones.ver')->only(['show', 'exportPdf']);
        $this->middleware('permission:evaluaciones.crear')->only(['store']);
        $this->middleware('permission:evaluaciones.cerrar')->only(['cerrar']);

        $this->middleware('permission:observaciones.crear')->only(['storeObservacion']);
        $this->middleware('permission:observaciones.actualizar')->only(['updateObservacion']);
        $this->middleware('permission:subsanaciones.crear')->only(['subsanarObservacion']);
        $this->middleware('permission:observaciones.cerrar')->only(['cerrarObservacion']);
    }

    public function show(Expediente $expediente)
    {
        $expediente->load([
            'documentos.tipo',
            'documentos.versionVigente',
            'documentos.versiones',
        ]);

        $evaluacion = Evaluacion::query()
            ->where('expediente_id', $expediente->id)
            ->where('estado', 'ABIERTA')
            ->with([
                'documentos.expedienteDocumento.tipo',
                'documentos.expedienteDocumento.versionVigente',
                'documentos.versionEvaluada',
                'documentos.observaciones',
            ])
            ->latest('id')
            ->first();

        $evaluaciones = Evaluacion::query()
            ->where('expediente_id', $expediente->id)
            ->with('evaluador:id,name')
            ->latest('id')
            ->get(['id', 'expediente_id', 'evaluador_id', 'estado', 'resultado_global', 'cerrado_en', 'created_at']);

        return Inertia::render('Expedientes/Evaluaciones/Show', [
            'expediente' => $expediente,
            'evaluacion' => $evaluacion,
            'evaluaciones' => $evaluaciones,
            'bloqueado' => (bool) $expediente->bloqueado,
            'validacion_estado' => $expediente->validacion_estado,
        ]);
    }

    public function store(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $evaluacion = null;

        try {
            $evaluacion = DB::transaction(function () use ($expediente) {
                $existe = Evaluacion::query()
                    ->where('expediente_id', $expediente->id)
                    ->where('estado', 'ABIERTA')
                    ->lockForUpdate()
                    ->exists();

                if ($existe) {
                    return null;
                }

                $eval = Evaluacion::create([
                    'expediente_id' => $expediente->id,
                    'evaluador_id' => Auth::id(),
                    'estado' => 'ABIERTA',
                ]);

                $docs = ExpedienteDocumento::query()
                    ->where('expediente_id', $expediente->id)
                    ->with('versionVigente')
                    ->get();

                foreach ($docs as $doc) {
                    EvaluacionDocumento::firstOrCreate(
                        [
                            'evaluacion_id' => $eval->id,
                            'expediente_documento_id' => $doc->id,
                        ],
                        [
                            'documento_version_id' => $doc->versionVigente?->id,
                            'resultado' => 'PENDIENTE',
                        ]
                    );
                }

                return $eval;
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['evaluacion' => 'No se pudo crear la evaluacion. Intente nuevamente.']);
        }

        if (!$evaluacion) {
            return back()->withErrors(['evaluacion' => 'Ya existe una evaluacion abierta para este expediente.']);
        }

        AuditLogger::log('evaluaciones.crear', $evaluacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return redirect()->route('expedientes.evaluaciones.show', $expediente);
    }

    public function storeObservacion(Request $request, Expediente $expediente, Evaluacion $evaluacion, ExpedienteDocumento $expediente_documento)
    {
        $this->assertRelacion($expediente, $evaluacion);
        $this->assertNoBloqueado($expediente);
        $this->assertEvaluacionAbierta($evaluacion);

        if ((int) $expediente_documento->expediente_id !== (int) $expediente->id) {
            abort(404);
        }

        $request->validate([
            'criterio' => ['nullable', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'min:5'],
        ]);

        $observacion = DB::transaction(function () use ($request, $evaluacion, $expediente_documento) {
            $evalDoc = EvaluacionDocumento::query()
                ->where('evaluacion_id', $evaluacion->id)
                ->where('expediente_documento_id', $expediente_documento->id)
                ->first();

            if (!$evalDoc) {
                $expediente_documento->load('versionVigente');

                $evalDoc = EvaluacionDocumento::create([
                    'evaluacion_id' => $evaluacion->id,
                    'expediente_documento_id' => $expediente_documento->id,
                    'documento_version_id' => $expediente_documento->versionVigente?->id,
                    'resultado' => 'PENDIENTE',
                ]);
            }

            $obs = EvaluacionObservacion::create([
                'evaluacion_documento_id' => $evalDoc->id,
                'criterio' => $request->input('criterio'),
                'descripcion' => $request->input('descripcion'),
                'estado' => 'PENDIENTE',
                'creado_por' => Auth::id(),
            ]);

            $this->recalcularResultadoDocumento($evalDoc);

            return $obs;
        });

        AuditLogger::log('observaciones.crear', $observacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
            'expediente_documento_id' => $expediente_documento->id,
            'observacion_id' => $observacion->id,
            'estado' => $observacion->estado,
        ]);

        NotificationService::observacionCreada(
            $expediente,
            $request->input('criterio', ''),
            $request->user()->name
        );

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Observacion registrada.');
    }

    public function updateObservacion(Request $request, Expediente $expediente, Evaluacion $evaluacion, EvaluacionObservacion $observacion)
    {
        $this->assertRelacion($expediente, $evaluacion);
        $this->assertNoBloqueado($expediente);
        $this->assertEvaluacionAbierta($evaluacion);

        $observacion->loadMissing('evaluacionDocumento');
        $this->assertObservacionPertenece($evaluacion, $observacion);

        $request->validate([
            'criterio' => ['nullable', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'min:5'],
        ]);

        DB::transaction(function () use ($request, $observacion) {
            $observacion->update([
                'criterio' => $request->input('criterio'),
                'descripcion' => $request->input('descripcion'),
            ]);

            $this->recalcularResultadoDocumento($observacion->evaluacionDocumento);
        });

        AuditLogger::log('observaciones.actualizar', $observacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
            'observacion_id' => $observacion->id,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Observacion actualizada.');
    }

    public function subsanarObservacion(Request $request, Expediente $expediente, Evaluacion $evaluacion, EvaluacionObservacion $observacion)
    {
        $this->assertRelacion($expediente, $evaluacion);
        $this->assertNoBloqueado($expediente);
        $this->assertEvaluacionAbierta($evaluacion);

        $observacion->loadMissing('evaluacionDocumento');
        $this->assertObservacionPertenece($evaluacion, $observacion);

        $request->validate([
            'respuesta' => ['required', 'string', 'min:3'],
        ]);

        if (!in_array($observacion->estado, ['PENDIENTE', 'SUBSANADA'], true)) {
            return back()->withErrors(['observacion' => 'Esta observacion no se puede subsanar en su estado actual.']);
        }

        DB::transaction(function () use ($request, $observacion) {
            $observacion->update([
                'estado' => 'SUBSANADA',
                'respuesta' => $request->input('respuesta'),
                'subsanado_por' => Auth::id(),
                'subsanado_en' => now(),
            ]);

            $this->recalcularResultadoDocumento($observacion->evaluacionDocumento);
        });

        AuditLogger::log('observaciones.subsanar', $observacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
            'observacion_id' => $observacion->id,
            'estado' => $observacion->estado,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Observacion subsanada.');
    }

    public function cerrarObservacion(Expediente $expediente, Evaluacion $evaluacion, EvaluacionObservacion $observacion)
    {
        $this->assertRelacion($expediente, $evaluacion);
        $this->assertNoBloqueado($expediente);
        $this->assertEvaluacionAbierta($evaluacion);

        $observacion->loadMissing('evaluacionDocumento');
        $this->assertObservacionPertenece($evaluacion, $observacion);

        if ($observacion->estado !== 'SUBSANADA') {
            return back()->withErrors(['observacion' => 'Solo se puede cerrar una observacion que este subsanada.']);
        }

        DB::transaction(function () use ($observacion) {
            $observacion->update([
                'estado' => 'CERRADA',
                'cerrado_por' => Auth::id(),
                'cerrado_en' => now(),
            ]);

            $this->recalcularResultadoDocumento($observacion->evaluacionDocumento);
        });

        AuditLogger::log('observaciones.cerrar', $observacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
            'observacion_id' => $observacion->id,
            'estado' => $observacion->estado,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Observacion cerrada.');
    }

    public function cerrar(Request $request, Expediente $expediente, Evaluacion $evaluacion)
    {
        $this->assertRelacion($expediente, $evaluacion);
        $this->assertNoBloqueado($expediente);
        $this->assertEvaluacionAbierta($evaluacion);

        $request->validate([
            'comentario_general' => ['nullable', 'string', 'max:2000'],
            'forzar_resultado' => ['nullable', 'in:APROBADO,OBSERVADO,RECHAZADO'],
        ]);

        $evaluacion->load(['documentos.observaciones']);

        $tienePendientes = $evaluacion->documentos->contains(function ($d) {
            return $d->observaciones->whereIn('estado', ['PENDIENTE', 'SUBSANADA'])->count() > 0;
        });

        $resultado = $tienePendientes ? 'OBSERVADO' : 'APROBADO';

        if ($request->filled('forzar_resultado')) {
            $resultado = $request->input('forzar_resultado');
        }

        DB::transaction(function () use ($evaluacion, $request, $resultado) {
            foreach ($evaluacion->documentos as $d) {
                $this->recalcularResultadoDocumento($d);
            }

            $evaluacion->update([
                'estado' => 'CERRADA',
                'resultado_global' => $resultado,
                'comentario_general' => $request->input('comentario_general'),
                'cerrado_en' => now(),
            ]);
        });

        AuditLogger::log('evaluaciones.cerrar', $evaluacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
            'resultado_global' => $evaluacion->resultado_global,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return redirect()->route('expedientes.evaluaciones.show', $expediente)
            ->with('success', 'Evaluacion cerrada correctamente.');
    }

    public function exportPdf(Expediente $expediente, Evaluacion $evaluacion)
    {
        $this->assertRelacion($expediente, $evaluacion);

        $evaluacion->load([
            'documentos.expedienteDocumento.tipo',
            'documentos.observaciones',
            'evaluador',
        ]);

        $expediente->load('tipo');

        $categoriaMap = [
            'Solicitud' => 'A',
            'Comprobante de pago' => 'A',
            'Poder / Representación' => 'A',
            'Acta / Resolución' => 'A',
            'Ficha técnica' => 'B',
            'Rotulado' => 'B',
            'Otros anexos' => 'B',
            'Certificado de análisis' => 'C',
            'Informe técnico' => 'C',
            'Nota de subsanación' => 'D',
        ];

        $categorias = ['A' => [], 'B' => [], 'C' => [], 'D' => []];

        foreach ($evaluacion->documentos as $evalDoc) {
            $tipoNombre = $evalDoc->expedienteDocumento->tipo->nombre ?? '';
            $cat = $categoriaMap[$tipoNombre] ?? 'D';

            $obs = $evalDoc->observaciones->map(fn ($o) => [
                'criterio' => $o->criterio,
                'descripcion' => $o->descripcion,
                'estado' => $o->estado,
            ])->all();

            if (count($obs) > 0) {
                $categorias[$cat][] = [
                    'nombre' => $tipoNombre,
                    'resultado' => $evalDoc->resultado,
                    'observaciones' => $obs,
                ];
            }
        }

        $data = [
            'expediente' => $expediente,
            'evaluacion' => $evaluacion,
            'categorias' => $categorias,
            'generado_en' => now(),
        ];

        $pdf = PDF::loadView('pdfs.evaluacion', $data)->setPaper('a4');

        $fileName = 'EVALUACION_' . ($expediente->codigo ?? ('EXP_' . $expediente->id))
            . '_' . now()->format('Ymd_His') . '.pdf';

        AuditLogger::log('evaluaciones.exportar_pdf', $evaluacion, $expediente->id, [
            'evaluacion_id' => $evaluacion->id,
        ]);

        return $pdf->stream($fileName);
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }

    private function assertRelacion(Expediente $expediente, Evaluacion $evaluacion): void
    {
        if ((int) $evaluacion->expediente_id !== (int) $expediente->id) {
            abort(404);
        }
    }

    private function assertEvaluacionAbierta(Evaluacion $evaluacion): void
    {
        if ($evaluacion->estado !== 'ABIERTA') {
            abort(403, 'La evaluacion ya esta cerrada.');
        }
    }

    private function assertObservacionPertenece(Evaluacion $evaluacion, EvaluacionObservacion $observacion): void
    {
        $observacion->loadMissing('evaluacionDocumento');

        $evalId = $observacion->evaluacionDocumento?->evaluacion_id;

        if (!$evalId || (int) $evalId !== (int) $evaluacion->id) {
            abort(404);
        }
    }

    private function recalcularResultadoDocumento(EvaluacionDocumento $evalDoc): void
    {
        $evalDoc->loadMissing('observaciones');

        $pendientes = $evalDoc->observaciones->where('estado', 'PENDIENTE')->count();
        $subsanadas = $evalDoc->observaciones->where('estado', 'SUBSANADA')->count();

        if (($pendientes + $subsanadas) > 0) {
            $evalDoc->update(['resultado' => 'OBSERVADO']);
            return;
        }

        $evalDoc->update(['resultado' => 'APROBADO']);
    }
}
