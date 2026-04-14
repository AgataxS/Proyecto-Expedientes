<?php

namespace App\Http\Controllers\Armados;

use App\Http\Controllers\Controller;
use App\Models\Armado;
use App\Models\Expediente;
use App\Models\ExpedienteDocumento;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use PDF;

class ArmadoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:armados.ver')->only(['show']);
        $this->middleware('permission:armados.generar_pdf')->only(['generar']);
        $this->middleware('permission:armados.descargar_pdf')->only(['download']);
        $this->middleware('permission:armados.eliminar_pdf')->only(['destroy']);
    }

    public function show(Expediente $expediente)
    {
        $expediente->load(['documentos.tipo', 'documentos.versionVigente']);

        $documentos = $expediente->documentos->map(function ($d) {
            return [
                'id' => $d->id,
                'estado' => $d->estado,
                'requerido' => (bool) $d->requerido,
                'tipo' => $d->tipo ? ['id' => $d->tipo->id, 'nombre' => $d->tipo->nombre] : null,
                'version_vigente' => $d->versionVigente ? [
                    'id' => $d->versionVigente->id,
                    'version' => $d->versionVigente->version,
                    'archivo_nombre' => $d->versionVigente->archivo_nombre,
                    'archivo_path' => $d->versionVigente->archivo_path,
                    'mime' => $d->versionVigente->mime,
                    'tamano' => $d->versionVigente->tamano,
                    'vigente' => (bool) $d->versionVigente->vigente,
                ] : null,
            ];
        })->values();

        $armados = Armado::query()
            ->where('expediente_id', $expediente->id)
            ->latest('id')
            ->get();

        return Inertia::render('Expedientes/Armado/Show', [
            'expediente' => $expediente,
            'documentos' => $documentos,
            'armados' => $armados,
            'bloqueado' => (bool) $expediente->bloqueado,
            'validacion_estado' => $expediente->validacion_estado,
        ]);
    }

    public function generar(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $request->validate([
            'documento_ids' => ['nullable', 'array'],
            'documento_ids.*' => ['integer'],
        ]);

        $expediente->load(['tipo', 'estado', 'responsable:id,name', 'documentos.tipo', 'documentos.versionVigente']);

        $ids = collect($request->input('documento_ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter()
            ->values();

        if ($ids->isEmpty()) {
            $ids = $expediente->documentos
                ->filter(fn ($d) => (bool) $d->versionVigente)
                ->pluck('id')
                ->values();
        }

        $docs = ExpedienteDocumento::query()
            ->where('expediente_id', $expediente->id)
            ->whereIn('id', $ids)
            ->with(['tipo', 'versionVigente'])
            ->get()
            ->filter(fn ($d) => (bool) $d->versionVigente)
            ->values();

        if ($docs->isEmpty()) {
            return back()->withErrors([
                'armado' => 'No hay documentos seleccionados con version vigente para generar el armado.',
            ]);
        }

        $data = [
            'expediente' => $expediente,
            'documentos' => $docs,
            'generado_por' => Auth::user(),
            'generado_en' => now(),
        ];

        $pdf = PDF::loadView('pdfs.armado', $data)->setPaper('a4');

        $fileName = 'ARMADO_' . ($expediente->codigo ?? ('EXP_' . $expediente->id)) . '_' . now()->format('Ymd_His') . '.pdf';
        $dir = 'armados/' . ($expediente->codigo ?? ('expediente_' . $expediente->id));
        $path = $dir . '/' . $fileName;

        Storage::disk('public')->put($path, $pdf->output());

        $full = Storage::disk('public')->path($path);
        $size = @filesize($full) ?: 0;

        $hash = null;
        try {
            $hash = hash_file('sha256', $full);
        } catch (\Throwable $e) {
        }

        $armado = Armado::create([
            'expediente_id' => $expediente->id,
            'generado_por' => Auth::id(),
            'estado' => 'GENERADO',
            'archivo_path' => $path,
            'archivo_nombre' => $fileName,
            'tamano' => $size,
            'hash' => $hash,
            'generado_en' => now(),
        ]);

        AuditLogger::log('armados.generar', $armado, $expediente->id, [
            'armado_id' => $armado->id,
            'archivo_nombre' => $armado->archivo_nombre,
            'tamano' => $armado->tamano,
            'hash' => $armado->hash,
            'documento_ids' => $docs->pluck('id')->values()->all(),
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        NotificationService::armadoGenerado(
            $expediente,
            Auth::user()->name,
            $docs->count()
        );

        return redirect()
            ->route('expedientes.armado.show', $expediente)
            ->with('success', 'Armado generado correctamente.');
    }

    public function download(Expediente $expediente, Armado $armado)
    {
        if ((int) $armado->expediente_id !== (int) $expediente->id) {
            abort(404);
        }

        $path = $armado->archivo_path;

        if (!Storage::disk('public')->exists($path)) {
            return back()->withErrors(['armado' => 'El archivo del armado no existe o fue movido.']);
        }

        AuditLogger::log('armados.descargar', $armado, $expediente->id, [
            'armado_id' => $armado->id,
            'archivo_nombre' => $armado->archivo_nombre,
        ]);

        return Storage::disk('public')->download($path, $armado->archivo_nombre);
    }

    public function destroy(Expediente $expediente, Armado $armado)
    {
        if ((int) $armado->expediente_id !== (int) $expediente->id) {
            abort(404);
        }

        $this->assertNoBloqueado($expediente);

        $archivo = $armado->archivo_path;
        $armadoId = $armado->id;

        try {
            Storage::disk('public')->delete($archivo);
        } catch (\Throwable $e) {
        }

        $armado->delete();

        AuditLogger::log('armados.eliminar', null, $expediente->id, [
            'armado_id' => $armadoId,
            'archivo_path' => $archivo,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Armado eliminado.');
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }
}
