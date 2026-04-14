<?php

namespace App\Http\Controllers\Expedientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expedientes\ChangeEstadoRequest;
use App\Http\Requests\Expedientes\StoreExpedienteRequest;
use App\Http\Requests\Expedientes\UpdateExpedienteRequest;
use App\Models\AuditLog;
use App\Models\Evaluacion;
use App\Models\Expediente;
use App\Models\ExpedienteAsignacion;
use App\Models\ExpedienteEstado;
use App\Models\ExpedienteHistorialEstado;
use App\Models\ExpedienteTipo;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ExpedienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:expedientes.ver')->only(['index', 'show']);
        $this->middleware('permission:expedientes.crear')->only(['create', 'store']);
        $this->middleware('permission:expedientes.actualizar')->only(['edit', 'update']);
        $this->middleware('permission:expedientes.cambiar_estado')->only(['changeEstado']);
        $this->middleware('permission:expedientes.eliminar')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $driver = DB::connection()->getDriverName();
        $likeOp = $driver === 'pgsql' ? 'ilike' : 'like';

        $expedientes = Expediente::query()
            ->with(['tipo:id,nombre', 'estado:id,codigo,nombre,color,es_final', 'responsable:id,name'])
            ->when($q !== '', function ($query) use ($q, $likeOp) {
                $query->where(function ($sub) use ($q, $likeOp) {
                    $sub->where('codigo', $likeOp, "%{$q}%")
                        ->orWhere('nombre_comercial', $likeOp, "%{$q}%")
                        ->orWhere('cliente', $likeOp, "%{$q}%")
                        ->orWhere('solicitante', $likeOp, "%{$q}%")
                        ->orWhere('entidad', $likeOp, "%{$q}%")
                        ->orWhere('referencia', $likeOp, "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Expedientes/Index', [
            'filters' => ['q' => $q],
            'expedientes' => $expedientes,
        ]);
    }

    public function create()
    {
        return Inertia::render('Expedientes/Create', [
            'tipos' => ExpedienteTipo::query()
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(['id', 'nombre']),
            'analistas' => \App\Models\User::query()
                ->select(['id', 'name', 'email'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreExpedienteRequest $request)
    {
        $data = $request->validated();

        $estadoInicial = ExpedienteEstado::query()
            ->where('codigo', 'BORRADOR')
            ->first()
            ?? ExpedienteEstado::query()->orderBy('orden')->first();

        if (!$estadoInicial) {
            return back()->with('error', 'No existen estados de expediente. Ejecute el seeder de catalogos.');
        }

        $userId = $request->user()?->id;
        $responsableId = $data['responsable_user_id'] ?? $userId;

        $expediente = DB::transaction(function () use ($data, $estadoInicial, $userId, $responsableId) {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'pgsql') {
                $numero = (int) DB::selectOne("SELECT nextval('expedientes_numero_seq') AS n")->n;
            } else {
                $numero = ((int) DB::table('expedientes')->max('numero')) + 1;
            }

            $exp = new Expediente();

            $exp->fill([
                'numero' => $numero,
                'expediente_tipo_id' => $data['expediente_tipo_id'],
                'estado_id' => $estadoInicial->id,
                'nombre_comercial' => $data['nombre_comercial'],
                'nombre_generico' => $data['nombre_generico'],
                'concentracion' => $data['concentracion'],
                'forma_farmaceutica' => $data['forma_farmaceutica'],
                'tipo_tramite' => $data['tipo_tramite'],
                'cliente' => $data['cliente'],
                'proveedor' => $data['proveedor'],
                'solicitante' => $data['solicitante'],
                'entidad' => $data['entidad'] ?? null,
                'fecha_ingreso' => now()->toDateString(),
                'referencia' => $data['referencia'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'responsable_user_id' => $responsableId,
                'asignado_desde' => $responsableId ? now() : null,
                'ultima_actividad_at' => now(),
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $exp->save();
            $exp->refresh();

            if (!$exp->codigo) {
                $exp->codigo = $exp->makeCodigo();
            }

            $exp->save();

            ExpedienteHistorialEstado::create([
                'expediente_id' => $exp->id,
                'estado_id' => $exp->estado_id,
                'user_id' => $userId,
                'comentario' => 'Creacion de expediente.',
            ]);

            if ($responsableId) {
                ExpedienteAsignacion::create([
                    'expediente_id' => $exp->id,
                    'asignado_a' => $responsableId,
                    'asignado_por' => $userId,
                    'motivo' => 'Asignacion inicial al crear expediente.',
                    'fecha_inicio' => now(),
                    'activo' => true,
                ]);
            }

            return $exp;
        });

        AuditLogger::log('expedientes.crear', $expediente, $expediente->id, [
            'codigo' => $expediente->codigo,
            'nombre_comercial' => $expediente->nombre_comercial,
            'tipo_tramite' => $expediente->tipo_tramite,
            'cliente' => $expediente->cliente,
            'responsable_user_id' => $responsableId,
        ]);

        NotificationService::expedienteCreado($expediente, $request->user()->name);

        return redirect()
            ->route('expedientes.show', $expediente->id)
            ->with('success', 'Expediente creado correctamente.');
    }

    public function show(Expediente $expediente)
    {
        $expediente->load([
            'tipo:id,nombre',
            'estado:id,codigo,nombre,color,es_final',
            'responsable:id,name,email',
            'historialEstados.estado:id,codigo,nombre',
            'historialEstados.user:id,name,email',
            'asignaciones.usuario:id,name,email',
            'asignaciones.asignadoPor:id,name,email',
            'analistas.usuario:id,name,email,telefono',
            'analistas.asignadoPor:id,name',
            'documentos.tipo:id,nombre',
            'documentos.versionVigente',
            'ultimaValidacion.validador:id,name,email',
            'ultimoArmado',
        ]);

        $totalDocs = $expediente->documentos->count();
        $docsRecibidos = $expediente->documentos->where('estado', 'RECIBIDO')->count();
        $docsPendientes = $totalDocs - $docsRecibidos;

        $obsStats = DB::table('evaluacion_observaciones as eo')
            ->join('evaluacion_documentos as ed', 'eo.evaluacion_documento_id', '=', 'ed.id')
            ->join('evaluaciones as ev', 'ed.evaluacion_id', '=', 'ev.id')
            ->where('ev.expediente_id', $expediente->id)
            ->selectRaw("
                count(*) as total,
                count(case when eo.estado = 'PENDIENTE' then 1 end) as pendientes,
                count(case when eo.estado = 'SUBSANADA' then 1 end) as subsanadas,
                count(case when eo.estado = 'CERRADA' then 1 end) as cerradas
            ")
            ->first();

        $actividadTimeline = AuditLog::query()
            ->where('expediente_id', $expediente->id)
            ->with('actor:id,name,email')
            ->orderByDesc('created_at')
            ->limit(30)
            ->get(['id', 'actor_id', 'accion', 'entidad_type', 'entidad_id', 'data', 'created_at']);

        $evaluacionActiva = Evaluacion::query()
            ->where('expediente_id', $expediente->id)
            ->latest()
            ->first(['id', 'estado', 'resultado_global', 'evaluador_id', 'cerrado_en', 'created_at']);

        if ($evaluacionActiva) {
            $evaluacionActiva->load('evaluador:id,name');
        }

        $usuariosDisponibles = \App\Models\User::query()
            ->select(['id', 'name', 'email'])
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        return Inertia::render('Expedientes/Show', [
            'expediente' => $expediente,
            'estados' => ExpedienteEstado::query()
                ->orderBy('orden')
                ->get(['id', 'codigo', 'nombre', 'color', 'es_final']),
            'docStats' => [
                'total' => $totalDocs,
                'recibidos' => $docsRecibidos,
                'pendientes' => $docsPendientes,
            ],
            'obsStats' => $obsStats,
            'actividadTimeline' => $actividadTimeline,
            'evaluacionActiva' => $evaluacionActiva,
            'usuariosDisponibles' => $usuariosDisponibles,
            'modulosAnalista' => \App\Models\ExpedienteAnalista::MODULOS,
        ]);
    }

    public function edit(Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $expediente->load(['estado:id,nombre', 'responsable:id,name']);

        return Inertia::render('Expedientes/Edit', [
            'expediente' => [
                'id' => $expediente->id,
                'codigo' => $expediente->codigo,
                'expediente_tipo_id' => $expediente->expediente_tipo_id,
                'nombre_comercial' => $expediente->nombre_comercial,
                'nombre_generico' => $expediente->nombre_generico,
                'concentracion' => $expediente->concentracion,
                'forma_farmaceutica' => $expediente->forma_farmaceutica,
                'tipo_tramite' => $expediente->tipo_tramite,
                'cliente' => $expediente->cliente,
                'proveedor' => $expediente->proveedor,
                'solicitante' => $expediente->solicitante,
                'entidad' => $expediente->entidad,
                'fecha_ingreso' => optional($expediente->fecha_ingreso)->format('Y-m-d'),
                'referencia' => $expediente->referencia,
                'descripcion' => $expediente->descripcion,
                'responsable_user_id' => $expediente->responsable_user_id,
                'bloqueado' => (bool) $expediente->bloqueado,
                'estado' => $expediente->estado,
                'responsable' => $expediente->responsable,
            ],
            'tipos' => ExpedienteTipo::query()
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(['id', 'nombre']),
            'analistas' => \App\Models\User::query()
                ->select(['id', 'name', 'email'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(UpdateExpedienteRequest $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $data = $request->validated();
        $userId = $request->user()?->id;

        $nuevoResponsable = $data['responsable_user_id'] ?? $expediente->responsable_user_id;
        $responsableCambio = (int) $nuevoResponsable !== (int) $expediente->responsable_user_id;

        DB::transaction(function () use ($expediente, $data, $userId, $nuevoResponsable, $responsableCambio) {
            $expediente->fill([
                'expediente_tipo_id' => $data['expediente_tipo_id'],
                'nombre_comercial' => $data['nombre_comercial'],
                'nombre_generico' => $data['nombre_generico'],
                'concentracion' => $data['concentracion'],
                'forma_farmaceutica' => $data['forma_farmaceutica'],
                'tipo_tramite' => $data['tipo_tramite'],
                'cliente' => $data['cliente'],
                'proveedor' => $data['proveedor'],
                'solicitante' => $data['solicitante'],
                'entidad' => $data['entidad'] ?? null,
                'referencia' => $data['referencia'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'responsable_user_id' => $nuevoResponsable,
                'updated_by' => $userId,
                'ultima_actividad_at' => now(),
            ]);

            if ($responsableCambio) {
                $expediente->asignado_desde = now();

                ExpedienteAsignacion::query()
                    ->where('expediente_id', $expediente->id)
                    ->where('activo', true)
                    ->update([
                        'activo' => false,
                        'fecha_fin' => now(),
                    ]);

                if ($nuevoResponsable) {
                    ExpedienteAsignacion::create([
                        'expediente_id' => $expediente->id,
                        'asignado_a' => $nuevoResponsable,
                        'asignado_por' => $userId,
                        'motivo' => 'Reasignacion al actualizar expediente.',
                        'fecha_inicio' => now(),
                        'activo' => true,
                    ]);
                }
            }

            $expediente->save();
        });

        AuditLogger::log('expedientes.actualizar', $expediente, $expediente->id, [
            'campos' => array_keys($data),
            'responsable_cambio' => $responsableCambio,
        ]);

        if ($responsableCambio && $nuevoResponsable) {
            $nuevoUser = \App\Models\User::find($nuevoResponsable);
            if ($nuevoUser) {
                NotificationService::expedienteAsignado(
                    $expediente,
                    $nuevoUser,
                    $request->user()->name,
                    'Reasignacion al actualizar expediente.'
                );
            }
        }

        return redirect()
            ->route('expedientes.show', $expediente->id)
            ->with('success', 'Expediente actualizado correctamente.');
    }

    public function changeEstado(ChangeEstadoRequest $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $data = $request->validated();
        $userId = $request->user()?->id;

        $expediente->load('estado:id,es_final');

        if ((bool) ($expediente->estado?->es_final)) {
            return redirect()
                ->route('expedientes.show', $expediente->id)
                ->with('error', 'El expediente esta en un estado final y no puede cambiar.');
        }

        if ((int) $expediente->estado_id === (int) $data['estado_id']) {
            return redirect()
                ->route('expedientes.show', $expediente->id)
                ->with('error', 'El expediente ya se encuentra en ese estado.');
        }

        $nuevoEstado = ExpedienteEstado::query()->find($data['estado_id']);
        if (!$nuevoEstado) {
            return redirect()
                ->route('expedientes.show', $expediente->id)
                ->with('error', 'Estado no encontrado.');
        }

        DB::transaction(function () use ($expediente, $nuevoEstado, $userId, $data) {
            $estadoAnterior = $expediente->estado_id;

            $expediente->estado_id = $nuevoEstado->id;
            $expediente->updated_by = $userId;
            $expediente->ultima_actividad_at = now();
            $expediente->save();

            ExpedienteHistorialEstado::create([
                'expediente_id' => $expediente->id,
                'estado_id' => $nuevoEstado->id,
                'user_id' => $userId,
                'comentario' => $data['comentario'] ?? null,
            ]);

            AuditLogger::log('expedientes.cambiar_estado', $expediente, $expediente->id, [
                'estado_anterior_id' => $estadoAnterior,
                'estado_nuevo_id' => $nuevoEstado->id,
                'comentario' => $data['comentario'] ?? null,
            ]);
        });

        $expediente->load(['estado', 'responsable']);

        NotificationService::expedienteEstadoCambiado(
            $expediente,
            $expediente->estado?->nombre ?? '',
            $nuevoEstado->nombre,
            $data['comentario'] ?? null,
            $request->user()->name
        );

        return redirect()
            ->route('expedientes.show', $expediente->id)
            ->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $id = $expediente->id;
        $codigo = $expediente->codigo;

        $expediente->delete();

        AuditLogger::log('expedientes.eliminar', null, $id, [
            'codigo' => $codigo,
        ]);

        return redirect()
            ->route('expedientes.index')
            ->with('success', 'Expediente eliminado correctamente.');
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }
}
