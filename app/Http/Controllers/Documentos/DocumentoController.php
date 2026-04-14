<?php

namespace App\Http\Controllers\Documentos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Documentos\StoreDocumentoRequest;
use App\Http\Requests\Documentos\StoreDocumentoVersionRequest;
use App\Models\DocumentoTipo;
use App\Models\DocumentoVersion;
use App\Models\Expediente;
use App\Models\ExpedienteDocumento;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:documentos.ver')->only(['index']);
        $this->middleware('permission:documentos.subir')->only(['store']);
        $this->middleware('permission:documentos.versionar')->only(['storeVersion']);
        $this->middleware('permission:documentos.descargar')->only(['download']);
        $this->middleware('permission:documentos.eliminar')->only(['destroyVersion']);
    }

    public function index(Expediente $expediente)
    {
        $expediente->load([
            'tipo:id,nombre',
            'estado:id,codigo,nombre',
            'documentos.tipo:id,nombre',
            'documentos.versionVigente',
            'documentos.versiones',
        ]);

        $tipos = DocumentoTipo::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('Expedientes/Documentos/Index', [
            'expediente' => [
                'id' => $expediente->id,
                'codigo' => $expediente->codigo,
                'solicitante' => $expediente->solicitante,
                'tipo' => $expediente->tipo,
                'estado' => $expediente->estado,
                'bloqueado' => (bool) $expediente->bloqueado,
                'validacion_estado' => $expediente->validacion_estado,
            ],
            'tipos' => $tipos,
            'documentos' => $expediente->documentos,
        ]);
    }

    public function store(StoreDocumentoRequest $request, Expediente $expediente)
    {
        $this->assertNoBloqueado($expediente);

        $data = $request->validated();
        $userId = $request->user()?->id;

        $archivo = $request->file('archivo');
        $hash = hash_file('sha256', $archivo->getRealPath());

        $version = DB::transaction(function () use ($data, $expediente, $userId, $archivo, $hash) {
            $doc = ExpedienteDocumento::query()->firstOrCreate(
                [
                    'expediente_id' => $expediente->id,
                    'documento_tipo_id' => $data['documento_tipo_id'],
                ],
                [
                    'estado' => 'PENDIENTE',
                    'requerido' => (bool)($data['requerido'] ?? false),
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]
            );

            return $this->crearNuevaVersion($doc, $archivo, $userId, $data['comentario'] ?? null, $hash);
        });

        AuditLogger::log('documentos.subir', $version, $expediente->id, [
            'expediente_documento_id' => $version->expediente_documento_id,
            'version' => $version->version,
            'nombre' => $version->archivo_nombre,
            'hash' => $version->hash,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        $tipoNombre = DocumentoTipo::find($data['documento_tipo_id'])?->nombre ?? 'Documento';
        NotificationService::documentoSubido(
            $expediente,
            $tipoNombre,
            $request->user()->name,
            $version->version
        );

        return back()->with('success', 'Documento subido correctamente.');
    }

    public function storeVersion(StoreDocumentoVersionRequest $request, Expediente $expediente, ExpedienteDocumento $expediente_documento)
    {
        if ((int) $expediente_documento->expediente_id !== (int) $expediente->id) {
            abort(404);
        }

        $this->assertNoBloqueado($expediente);

        $data = $request->validated();
        $userId = $request->user()?->id;

        $archivo = $request->file('archivo');
        $hash = hash_file('sha256', $archivo->getRealPath());

        $version = DB::transaction(function () use ($expediente_documento, $archivo, $userId, $data, $hash) {
            return $this->crearNuevaVersion($expediente_documento, $archivo, $userId, $data['comentario'] ?? null, $hash);
        });

        AuditLogger::log('documentos.versionar', $version, $expediente->id, [
            'expediente_documento_id' => $version->expediente_documento_id,
            'version' => $version->version,
            'nombre' => $version->archivo_nombre,
            'hash' => $version->hash,
        ]);

        $expediente->update(['ultima_actividad_at' => now()]);

        $expediente_documento->loadMissing('tipo');
        NotificationService::documentoSubido(
            $expediente,
            $expediente_documento->tipo?->nombre ?? 'Documento',
            $request->user()->name,
            $version->version
        );

        return back()->with('success', 'Nueva version subida correctamente.');
    }

    public function download(Request $request, DocumentoVersion $version)
    {
        $version->load('expedienteDocumento.expediente');

        $path = $version->archivo_path;
        if (!Storage::disk('public')->exists($path)) {
            return back()->with('error', 'El archivo no existe en almacenamiento.');
        }

        $filename = $version->archivo_nombre ?: ('documento_v' . $version->version);

        AuditLogger::log('documentos.descargar', $version, $version->expedienteDocumento?->expediente_id, [
            'expediente_documento_id' => $version->expediente_documento_id,
            'version' => $version->version,
        ]);

        return Storage::disk('public')->download($path, $filename);
    }

    public function destroyVersion(Request $request, DocumentoVersion $version)
    {
        $version->load('expedienteDocumento.expediente');

        $expediente = $version->expedienteDocumento?->expediente;
        if (!$expediente) {
            abort(404);
        }

        $this->assertNoBloqueado($expediente);

        DB::transaction(function () use ($version) {
            $doc = $version->expedienteDocumento;

            Storage::disk('public')->delete($version->archivo_path);

            $wasVigente = (bool) $version->vigente;
            $deletedVersion = $version->version;
            $version->delete();

            if ($wasVigente) {
                $ultimo = DocumentoVersion::query()
                    ->where('expediente_documento_id', $doc->id)
                    ->orderByDesc('version')
                    ->first();

                if ($ultimo) {
                    DocumentoVersion::query()
                        ->where('expediente_documento_id', $doc->id)
                        ->update(['vigente' => false]);

                    $ultimo->vigente = true;
                    $ultimo->save();
                }
            }

            $count = DocumentoVersion::query()
                ->where('expediente_documento_id', $doc->id)
                ->count();

            if ($count === 0) {
                $doc->estado = 'PENDIENTE';
                $doc->save();
            }

            AuditLogger::log('documentos.eliminar_version', null, $doc->expediente_id, [
                'expediente_documento_id' => $doc->id,
                'version_eliminada' => $deletedVersion,
                'quedaron_versiones' => $count,
            ]);
        });

        $expediente->update(['ultima_actividad_at' => now()]);

        return back()->with('success', 'Version eliminada correctamente.');
    }

    private function assertNoBloqueado(Expediente $expediente): void
    {
        if ((bool) $expediente->bloqueado) {
            abort(403, 'El expediente esta bloqueado por validacion.');
        }
    }

    private function crearNuevaVersion(
        ExpedienteDocumento $doc,
        $archivo,
        ?int $userId,
        ?string $comentario,
        ?string $hash
    ): DocumentoVersion {
        $doc = ExpedienteDocumento::query()->lockForUpdate()->find($doc->id);

        $max = DocumentoVersion::query()
            ->where('expediente_documento_id', $doc->id)
            ->max('version');

        $nextVersion = ((int) $max) + 1;

        $dir = "expedientes/{$doc->expediente_id}/documentos/{$doc->id}";
        $ext = $archivo->getClientOriginalExtension() ?: 'bin';

        $safeName = preg_replace('/[^a-zA-Z0-9\.\-\_ ]+/', '', (string) $archivo->getClientOriginalName());
        $filename = "v{$nextVersion}_" . now()->format('Ymd_His') . '.' . $ext;

        $path = Storage::disk('public')->putFileAs($dir, $archivo, $filename);

        DocumentoVersion::query()
            ->where('expediente_documento_id', $doc->id)
            ->update(['vigente' => false]);

        $version = DocumentoVersion::create([
            'expediente_documento_id' => $doc->id,
            'version' => $nextVersion,
            'archivo_path' => $path,
            'archivo_nombre' => $safeName !== '' ? $safeName : $filename,
            'mime' => $archivo->getClientMimeType(),
            'tamano' => (int) $archivo->getSize(),
            'hash' => $hash,
            'vigente' => true,
            'comentario' => $comentario,
            'subido_por' => $userId,
        ]);

        $doc->estado = 'RECIBIDO';
        $doc->updated_by = $userId;
        $doc->save();

        return $version;
    }
}
