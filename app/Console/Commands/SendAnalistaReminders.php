<?php

namespace App\Console\Commands;

use App\Models\ExpedienteAnalista;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendAnalistaReminders extends Command
{
    protected $signature = 'analistas:recordatorios';
    protected $description = 'Envia recordatorios a analistas con tareas proximas a vencer (2 dias, 1 dia, hoy)';

    public function handle(): int
    {
        $hoy = Carbon::today();

        $tareas = ExpedienteAnalista::query()
            ->whereNotNull('fecha_limite')
            ->whereIn('estado', ['PENDIENTE', 'EN_PROGRESO'])
            ->whereBetween('fecha_limite', [$hoy, $hoy->copy()->addDays(2)->endOfDay()])
            ->with(['expediente', 'usuario'])
            ->get();

        if ($tareas->isEmpty()) {
            $this->info('No hay tareas con plazos proximos.');
            return 0;
        }

        $enviados = 0;

        foreach ($tareas as $tarea) {
            if (! $tarea->usuario || ! $tarea->expediente) {
                continue;
            }

            $diasRestantes = (int) $hoy->diffInDays(Carbon::parse($tarea->fecha_limite)->startOfDay(), false);

            if ($diasRestantes < 0) {
                continue;
            }

            NotificationService::recordatorioTarea(
                $tarea->expediente,
                $tarea->usuario,
                $tarea->modulo ?? 'DOCUMENTOS',
                $tarea->tarea,
                $diasRestantes
            );

            $enviados++;

            $label = match (true) {
                $diasRestantes === 0 => 'HOY',
                $diasRestantes === 1 => '1 dia',
                default => "{$diasRestantes} dias",
            };

            $this->line("  {$tarea->usuario->name} - {$tarea->tarea} ({$label})");
        }

        $this->info("Recordatorios enviados: {$enviados}");

        return 0;
    }
}
