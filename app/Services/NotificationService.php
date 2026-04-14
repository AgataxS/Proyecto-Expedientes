<?php

namespace App\Services;

use App\Models\Expediente;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    // Normaliza telefono con prefijo 591
    public static function normalizePhone(?string $phone): string
    {
        if (!$phone) {
            return '';
        }

        $phone = preg_replace('/[\s\-\(\)\+]/', '', $phone);
        $phone = ltrim($phone, '0');

        if ($phone === '') {
            return '';
        }

        if (str_starts_with($phone, '591')) {
            return $phone;
        }

        if (preg_match('/^[67]\d{7}$/', $phone)) {
            return '591' . $phone;
        }

        return $phone;
    }

    private static function getAdmin(): ?User
    {
        return User::role('Admin')->first();
    }

    private static function userPayload(?User $user): array
    {
        if (!$user) {
            return [
                'nombre' => 'No disponible',
                'email' => '',
                'telefono' => '',
            ];
        }

        return [
            'nombre' => $user->name ?? 'No disponible',
            'email' => $user->email ?? '',
            'telefono' => static::normalizePhone($user->telefono),
        ];
    }

    private static function expedienteContext(Expediente $expediente): array
    {
        $expediente->load(['tipo', 'estado', 'responsable:id,name,email,telefono']);

        return [
            'expediente_id' => $expediente->id,
            'codigo' => $expediente->codigo,
            'nombre_comercial' => $expediente->nombre_comercial,
            'nombre_generico' => $expediente->nombre_generico,
            'concentracion' => $expediente->concentracion,
            'forma_farmaceutica' => $expediente->forma_farmaceutica,
            'tipo_tramite' => $expediente->tipo_tramite,
            'cliente' => $expediente->cliente,
            'proveedor' => $expediente->proveedor,
            'solicitante' => $expediente->solicitante,
            'entidad' => $expediente->entidad,
            'tipo' => $expediente->tipo?->nombre ?? '—',
            'estado' => $expediente->estado?->nombre ?? '—',
            'validacion' => $expediente->validacion_estado ?? 'PENDIENTE',
            'bloqueado' => (bool) $expediente->bloqueado,
            'responsable' => $expediente->responsable?->name ?? 'Sin asignar',
            'fecha_ingreso' => $expediente->fecha_ingreso,
        ];
    }

    // Envia notificacion via webhook. Falla silenciosamente.
    public static function send(string $evento, string $mensaje, array $datos = [], ?User $destinatario = null): void
    {
        $url = config('services.webhook.url');
        $enabled = config('services.webhook.enabled', false);

        if (!$enabled || !$url) {
            return;
        }

        try {
            $admin = static::getAdmin();

            $payload = [
                'evento' => $evento,
                'mensaje' => $mensaje,
                'timestamp' => now()->toIso8601String(),
                'datos' => $datos,
                'destinatario' => static::userPayload($destinatario ?? $admin),
                'admin' => static::userPayload($admin),
            ];

            Http::timeout(5)->post($url, $payload);
        } catch (\Throwable $e) {
            Log::warning('Notificacion webhook fallo', [
                'evento' => $evento,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public static function expedienteCreado(Expediente $expediente, string $creadoPor): void
    {
        $ctx = static::expedienteContext($expediente);
        $mensaje = "*NUEVO EXPEDIENTE CREADO*\n\n"
            . "Codigo: *{$ctx['codigo']}*\n"
            . "Producto: *{$ctx['nombre_comercial']}* ({$ctx['nombre_generico']})\n"
            . "Concentracion: {$ctx['concentracion']}\n"
            . "Forma: {$ctx['forma_farmaceutica']}\n"
            . "Tramite: {$ctx['tipo_tramite']}\n"
            . "Cliente: {$ctx['cliente']}\n"
            . "Proveedor: {$ctx['proveedor']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$ctx['estado']}\n"
            . "Responsable: {$ctx['responsable']}\n"
            . "Creado por: {$creadoPor}";

        static::send('expediente.creado', $mensaje, $ctx, $expediente->responsable);
    }

    public static function expedienteEstadoCambiado(
        Expediente $expediente,
        string $estadoAnterior,
        string $estadoNuevo,
        ?string $comentario = null,
        ?string $cambiadoPor = null
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['estado_anterior'] = $estadoAnterior;
        $ctx['estado_nuevo'] = $estadoNuevo;
        $ctx['comentario'] = $comentario;

        $mensaje = "*CAMBIO DE ESTADO*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$estadoAnterior} → *{$estadoNuevo}*\n"
            . "Responsable: {$ctx['responsable']}\n";

        if ($cambiadoPor) {
            $mensaje .= "Cambiado por: {$cambiadoPor}\n";
        }
        if ($comentario) {
            $mensaje .= "\nComentario: {$comentario}";
        }

        static::send('expediente.estado_cambiado', $mensaje, $ctx, $expediente->responsable);
    }

    public static function validacionRegistrada(
        Expediente $expediente,
        string $decision,
        string $validador,
        ?string $comentario = null
    ): void {
        $ctx = static::expedienteContext($expediente);
        $emoji = $decision === 'APROBADO' ? '✅' : '❌';
        $ctx['decision'] = $decision;
        $ctx['validador'] = $validador;
        $ctx['comentario'] = $comentario;

        $mensaje = "{$emoji} *VALIDACION: {$decision}*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Decision: *{$decision}*\n"
            . "Validador: {$validador}\n"
            . "Responsable: {$ctx['responsable']}\n";

        if ($comentario) {
            $mensaje .= "\nComentario: {$comentario}";
        }

        static::send('expediente.validacion', $mensaje, $ctx, $expediente->responsable);
    }

    public static function observacionCreada(
        Expediente $expediente,
        string $criterio,
        string $evaluador
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['criterio'] = $criterio;
        $ctx['evaluador'] = $evaluador;

        $mensaje = "*NUEVA OBSERVACION*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$ctx['estado']}\n"
            . "Criterio: \"{$criterio}\"\n"
            . "Evaluador: {$evaluador}\n"
            . "Responsable: {$ctx['responsable']}";

        static::send('expediente.observacion', $mensaje, $ctx, $expediente->responsable);
    }

    public static function expedienteAsignado(
        Expediente $expediente,
        User $nuevoResponsable,
        string $asignadoPor,
        ?string $motivo = null
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['asignado_a'] = $nuevoResponsable->name;
        $ctx['asignado_por'] = $asignadoPor;
        $ctx['motivo'] = $motivo;

        $mensaje = "*EXPEDIENTE ASIGNADO*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$ctx['estado']}\n"
            . "Asignado a: *{$nuevoResponsable->name}*\n"
            . "Asignado por: {$asignadoPor}\n";

        if ($motivo) {
            $mensaje .= "Motivo: {$motivo}";
        }

        static::send('expediente.asignado', $mensaje, $ctx, $nuevoResponsable);
    }

    public static function analistaAsignado(
        Expediente $expediente,
        User $analista,
        string $modulo,
        string $tarea,
        string $asignadoPor
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['analista'] = $analista->name;
        $ctx['modulo'] = $modulo;
        $ctx['tarea'] = $tarea;
        $ctx['asignado_por'] = $asignadoPor;

        $mensaje = "*TAREA ASIGNADA*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Modulo: *{$modulo}*\n"
            . "Tarea: {$tarea}\n"
            . "Analista: *{$analista->name}*\n"
            . "Asignado por: {$asignadoPor}";

        static::send('analista.asignado', $mensaje, $ctx, $analista);
    }

    public static function analistaCompleto(
        Expediente $expediente,
        string $nombreAnalista,
        string $modulo,
        string $tarea
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['analista'] = $nombreAnalista;
        $ctx['modulo'] = $modulo;
        $ctx['tarea'] = $tarea;

        $mensaje = "✅ *TAREA COMPLETADA*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Analista: {$nombreAnalista}\n"
            . "Modulo: {$modulo}\n"
            . "Tarea: {$tarea}";

        static::send('analista.completado', $mensaje, $ctx);
    }

    public static function expedienteListoParaRevision(
        Expediente $expediente,
        int $totalAnalistas
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['total_analistas'] = $totalAnalistas;

        $mensaje = "🔔 *LISTO PARA REVISION FINAL*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$ctx['estado']}\n"
            . "Analistas completados: *{$totalAnalistas}*\n\n"
            . "Todos los analistas han finalizado sus tareas.";

        static::send('expediente.listo_revision', $mensaje, $ctx);
    }

    public static function decisionFinalExpediente(
        Expediente $expediente,
        string $decision,
        User $analista,
        array $nombresAnalistas,
        string $decidePor,
        ?string $comentario = null
    ): void {
        $ctx = static::expedienteContext($expediente);
        $emoji = $decision === 'APROBADO' ? '✅' : '❌';
        $ctx['decision'] = $decision;
        $ctx['decidido_por'] = $decidePor;
        $ctx['analistas'] = $nombresAnalistas;
        $ctx['comentario'] = $comentario;

        $mensaje = "{$emoji} *DECISION FINAL: {$decision}*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Decision: *{$decision}*\n"
            . "Decidido por: {$decidePor}\n\n"
            . "Analistas que participaron:\n";

        foreach ($nombresAnalistas as $nombre) {
            $mensaje .= "• {$nombre}\n";
        }

        if ($comentario) {
            $mensaje .= "\nComentario: {$comentario}";
        }

        static::send('expediente.decision_final', $mensaje, $ctx, $analista);
    }

    public static function documentoSubido(
        Expediente $expediente,
        string $tipoDocumento,
        string $subidoPor,
        int $version = 1
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['documento_tipo'] = $tipoDocumento;
        $ctx['subido_por'] = $subidoPor;
        $ctx['version'] = $version;

        $mensaje = "📄 *DOCUMENTO SUBIDO*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Documento: {$tipoDocumento}\n"
            . "Version: v{$version}\n"
            . "Subido por: {$subidoPor}";

        static::send('documento.subido', $mensaje, $ctx, $expediente->responsable);
    }

    public static function armadoGenerado(
        Expediente $expediente,
        string $generadoPor,
        int $totalDocumentos
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['generado_por'] = $generadoPor;
        $ctx['total_documentos'] = $totalDocumentos;

        $mensaje = "📋 *ARMADO PDF GENERADO*\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Solicitante: {$ctx['solicitante']}\n"
            . "Tipo: {$ctx['tipo']}\n"
            . "Estado: {$ctx['estado']}\n"
            . "Documentos incluidos: {$totalDocumentos}\n"
            . "Generado por: {$generadoPor}";

        static::send('armado.generado', $mensaje, $ctx, $expediente->responsable);
    }

    public static function recordatorioTarea(
        Expediente $expediente,
        User $analista,
        string $modulo,
        string $tarea,
        int $diasRestantes
    ): void {
        $ctx = static::expedienteContext($expediente);
        $ctx['analista'] = $analista->name;
        $ctx['modulo'] = $modulo;
        $ctx['tarea'] = $tarea;
        $ctx['dias_restantes'] = $diasRestantes;

        if ($diasRestantes <= 0) {
            $urgencia = '🔴 *HOY ES EL DIA LIMITE*';
            $detalle = 'El plazo vence *hoy*.';
        } elseif ($diasRestantes === 1) {
            $urgencia = '🟡 *FALTA 1 DIA*';
            $detalle = 'El plazo vence *manana*.';
        } else {
            $urgencia = "🟠 *FALTAN {$diasRestantes} DIAS*";
            $detalle = "El plazo vence en *{$diasRestantes} dias*.";
        }

        $mensaje = "{$urgencia}\n\n"
            . "Expediente: *{$ctx['codigo']}*\n"
            . "Modulo: *{$modulo}*\n"
            . "Tarea: {$tarea}\n"
            . "Analista: *{$analista->name}*\n"
            . "{$detalle}\n"
            . "Responsable: {$ctx['responsable']}";

        static::send('analista.recordatorio', $mensaje, $ctx, $analista);
    }
}
