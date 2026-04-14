<?php

namespace App\Http\Controllers\Validaciones;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use App\Models\Validacion;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ValidacionController extends Controller
{
    public function show(Expediente $expediente)
    {
        $expediente->load([
            'documentos.tipo',
            'documentos.versionVigente',
            'ultimaValidacion.validador',
        ]);

        $historial = Validacion::query()
            ->where('expediente_id', $expediente->id)
            ->with(['validador', 'revertidaPor'])
            ->latest('id')
            ->get();

        return Inertia::render('Expedientes/Validaciones/Show', [
            'expediente' => $expediente,
            'historial' => $historial,
        ]);
    }

    public function aprobar(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $request->validate([
            'comentario' => ['nullable', 'string', 'max:2000'],
        ]);

        $validacion = Validacion::create([
            'expediente_id' => $expediente->id,
            'validador_id' => Auth::id(),
            'decision' => 'APROBADO',
            'comentario' => $request->input('comentario'),
        ]);

        $expediente->update([
            'validacion_estado' => 'APROBADO',
            'validado_en' => now(),
            'validado_por' => Auth::id(),
            'bloqueado' => true,
            'bloqueado_en' => now(),
            'bloqueado_por' => Auth::id(),
            'ultima_actividad_at' => now(),
        ]);

        AuditLogger::log('validaciones.aprobar', $validacion, $expediente->id, [
            'comentario' => $validacion->comentario,
        ]);

        NotificationService::validacionRegistrada(
            $expediente,
            'APROBADO',
            $request->user()->name,
            $request->input('comentario')
        );

        return back()->with('success', 'Expediente aprobado y bloqueado.');
    }

    public function rechazar(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $request->validate([
            'comentario' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $validacion = Validacion::create([
            'expediente_id' => $expediente->id,
            'validador_id' => Auth::id(),
            'decision' => 'RECHAZADO',
            'comentario' => $request->input('comentario'),
        ]);

        $expediente->update([
            'validacion_estado' => 'RECHAZADO',
            'validado_en' => now(),
            'validado_por' => Auth::id(),
            'bloqueado' => true,
            'bloqueado_en' => now(),
            'bloqueado_por' => Auth::id(),
            'ultima_actividad_at' => now(),
        ]);

        AuditLogger::log('validaciones.rechazar', $validacion, $expediente->id, [
            'comentario' => $validacion->comentario,
        ]);

        NotificationService::validacionRegistrada(
            $expediente,
            'RECHAZADO',
            $request->user()->name,
            $request->input('comentario')
        );

        return back()->with('success', 'Expediente rechazado y bloqueado.');
    }

    public function revertir(Request $request, Expediente $expediente)
    {
        if (! (bool) $expediente->bloqueado) {
            abort(403, 'El expediente no esta bloqueado. No se puede revertir.');
        }

        $request->validate([
            'motivo' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $last = Validacion::query()
            ->where('expediente_id', $expediente->id)
            ->where('revertida', false)
            ->latest('id')
            ->first();

        if ($last) {
            $last->update([
                'revertida' => true,
                'revertida_en' => now(),
                'revertida_por' => Auth::id(),
                'revertida_motivo' => $request->input('motivo'),
            ]);

            AuditLogger::log('validaciones.revertir', $last, $expediente->id, [
                'motivo' => $request->input('motivo'),
            ]);
        } else {
            AuditLogger::log('validaciones.revertir_sin_validacion', null, $expediente->id, [
                'motivo' => $request->input('motivo'),
            ]);
        }

        $expediente->update([
            'validacion_estado' => 'PENDIENTE',
            'validado_en' => null,
            'validado_por' => null,
            'bloqueado' => false,
            'bloqueado_en' => null,
            'bloqueado_por' => null,
            'ultima_actividad_at' => now(),
        ]);

        return back()->with('success', 'Validacion revertida. El expediente quedo desbloqueado.');
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }
}
