<?php

namespace App\Http\Controllers\Expedientes;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use App\Models\ExpedienteAnalista;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AnalistaController extends Controller
{
    public function asignar(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'modulo' => ['required', 'string', 'in:'.implode(',', array_keys(ExpedienteAnalista::MODULOS))],
            'tarea' => ['required', 'string', 'max:255'],
            'plazo_dias' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $yaExiste = ExpedienteAnalista::query()
            ->where('expediente_id', $expediente->id)
            ->where('user_id', $data['user_id'])
            ->where('modulo', $data['modulo'])
            ->whereIn('estado', ['PENDIENTE', 'EN_PROGRESO'])
            ->exists();

        if ($yaExiste) {
            return back()->with('error', 'Este analista ya tiene asignado ese modulo en este expediente.');
        }

        $plazoDias = !empty($data['plazo_dias']) ? (int) $data['plazo_dias'] : null;
        $fechaLimite = $plazoDias ? now()->addDays($plazoDias) : null;

        $analista = ExpedienteAnalista::create([
            'expediente_id' => $expediente->id,
            'user_id' => $data['user_id'],
            'asignado_por' => $request->user()->id,
            'modulo' => $data['modulo'],
            'tarea' => $data['tarea'],
            'plazo_dias' => $plazoDias,
            'fecha_limite' => $fechaLimite,
            'estado' => 'PENDIENTE',
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        AuditLogger::log('analistas.asignar', $analista, $expediente->id, [
            'user_id' => $data['user_id'],
            'modulo' => $data['modulo'],
            'tarea' => $data['tarea'],
        ]);

        $usuario = User::find($data['user_id']);
        if ($usuario) {
            NotificationService::analistaAsignado(
                $expediente,
                $usuario,
                $data['modulo'],
                $data['tarea'],
                $request->user()->name
            );
        }

        return back()->with('success', 'Analista asignado correctamente.');
    }

    public function completar(Request $request, Expediente $expediente, ExpedienteAnalista $analista)
    {
        $this->assertNoBloqueado($expediente);

        if ($analista->expediente_id !== $expediente->id) {
            abort(404);
        }

        if ($analista->estado === 'COMPLETADO') {
            return back()->with('error', 'Esta tarea ya fue completada.');
        }

        $data = $request->validate([
            'comentario' => ['nullable', 'string', 'max:2000'],
        ]);

        $analista->update([
            'estado' => 'COMPLETADO',
            'completado_en' => now(),
            'comentario_completado' => $data['comentario'] ?? null,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        AuditLogger::log('analistas.completar', $analista, $expediente->id, [
            'tarea' => $analista->tarea,
            'user_id' => $analista->user_id,
        ]);

        NotificationService::analistaCompleto(
            $expediente,
            $analista->usuario->name ?? 'Analista',
            $analista->modulo ?? 'DOCUMENTOS',
            $analista->tarea
        );

        $totalAnalistas = ExpedienteAnalista::where('expediente_id', $expediente->id)->count();
        $completados = ExpedienteAnalista::where('expediente_id', $expediente->id)
            ->where('estado', 'COMPLETADO')
            ->count();

        if ($totalAnalistas > 0 && $totalAnalistas === $completados) {
            NotificationService::expedienteListoParaRevision(
                $expediente,
                $totalAnalistas
            );
        }

        return back()->with('success', 'Tarea marcada como completada.');
    }

    public function revocar(Request $request, Expediente $expediente, ExpedienteAnalista $analista)
    {
        $this->assertNoBloqueado($expediente);

        if ($analista->expediente_id !== $expediente->id) {
            abort(404);
        }

        $userName = $analista->usuario->name ?? 'Desconocido';
        $tarea = $analista->tarea;

        AuditLogger::log('analistas.revocar', $analista, $expediente->id, [
            'user_id' => $analista->user_id,
            'tarea' => $tarea,
        ]);

        $analista->delete();

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', "Asignacion de {$userName} revocada.");
    }

    public function decidir(Request $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $data = $request->validate([
            'decision' => ['required', 'in:APROBADO,RECHAZADO'],
            'comentario' => ['nullable', 'string', 'max:2000'],
        ]);

        $expediente->update([
            'ultima_actividad_at' => now(),
        ]);

        AuditLogger::log('analistas.decision_final', $expediente, $expediente->id, [
            'decision' => $data['decision'],
            'comentario' => $data['comentario'] ?? null,
        ]);

        $analistas = ExpedienteAnalista::query()
            ->where('expediente_id', $expediente->id)
            ->with('usuario')
            ->get();

        $nombresAnalistas = $analistas->map(fn ($a) => $a->usuario->name ?? 'N/A')->toArray();

        foreach ($analistas as $a) {
            if ($a->usuario) {
                NotificationService::decisionFinalExpediente(
                    $expediente,
                    $data['decision'],
                    $a->usuario,
                    $nombresAnalistas,
                    $request->user()->name,
                    $data['comentario'] ?? null
                );
            }
        }

        $label = $data['decision'] === 'APROBADO' ? 'aprobado' : 'rechazado';

        return back()->with('success', "Expediente {$label}. Se notifico a todos los analistas involucrados.");
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }
}
