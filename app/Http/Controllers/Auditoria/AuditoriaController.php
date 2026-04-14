<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'q' => trim((string) $request->get('q', '')),
            'accion' => trim((string) $request->get('accion', '')),
            'entidad' => trim((string) $request->get('entidad', '')),
            'actor' => trim((string) $request->get('actor', '')),
            'expediente_id' => $request->get('expediente_id'),
        ];

        $logs = AuditLog::query()
            ->with(['actor'])
            ->when($filters['accion'] !== '', fn ($q) => $q->where('accion', $filters['accion']))
            ->when($filters['entidad'] !== '', fn ($q) => $q->where('entidad_type', 'like', "%{$filters['entidad']}%"))
            ->when($filters['actor'] !== '', fn ($q) => $q->whereHas('actor', fn ($u) => $u->where('name', 'like', "%{$filters['actor']}%")))
            ->when($filters['expediente_id'], fn ($q) => $q->where('expediente_id', (int) $filters['expediente_id']))
            ->when($filters['q'] !== '', function ($q) use ($filters) {
                $qq = $filters['q'];
                $q->where(function ($w) use ($qq) {
                    $w->where('accion', 'like', "%{$qq}%")
                      ->orWhere('entidad_type', 'like', "%{$qq}%")
                      ->orWhere('entidad_id', 'like', "%{$qq}%");
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Auditoria/Index', [
            'filters' => $filters,
            'logs' => $logs,
        ]);
    }
}
