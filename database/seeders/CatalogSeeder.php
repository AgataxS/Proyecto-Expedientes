<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpedienteTipo;
use App\Models\ExpedienteEstado;
use App\Models\DocumentoTipo;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Registro sanitario', 'descripcion' => 'Trámite de registro sanitario de producto', 'activo' => true],
            ['nombre' => 'Renovación',          'descripcion' => 'Renovación de registro vigente',            'activo' => true],
            ['nombre' => 'Modificación',        'descripcion' => 'Cambios/actualizaciones de registro',       'activo' => true],
            ['nombre' => 'Certificación',       'descripcion' => 'Certificaciones y constancias',            'activo' => true],
        ];

        foreach ($tipos as $t) {
            ExpedienteTipo::updateOrCreate(['nombre' => $t['nombre']], $t);
        }

        $estados = [
            ['codigo' => 'BORRADOR',      'nombre' => 'Borrador',       'orden' => 1, 'color' => 'gray',   'es_final' => false],
            ['codigo' => 'EN_REVISION',    'nombre' => 'En revisión',    'orden' => 2, 'color' => 'blue',   'es_final' => false],
            ['codigo' => 'OBSERVADO',      'nombre' => 'Observado',      'orden' => 3, 'color' => 'amber',  'es_final' => false],
            ['codigo' => 'EN_VALIDACION',  'nombre' => 'En validación',  'orden' => 4, 'color' => 'indigo', 'es_final' => false],
            ['codigo' => 'APROBADO',       'nombre' => 'Aprobado',       'orden' => 5, 'color' => 'green',  'es_final' => true],
            ['codigo' => 'RECHAZADO',      'nombre' => 'Rechazado',      'orden' => 6, 'color' => 'red',    'es_final' => true],
        ];

        foreach ($estados as $e) {
            ExpedienteEstado::updateOrCreate(['codigo' => $e['codigo']], $e);
        }

        $docs = [
            ['nombre' => 'Solicitud',                   'descripcion' => 'Formulario/solicitud del trámite', 'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Comprobante de pago',         'descripcion' => 'Recibo o constancia de pago',      'activo' => true, 'extensiones' => ['pdf','jpg','png']],
            ['nombre' => 'Ficha técnica',               'descripcion' => 'Ficha técnica del producto',        'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Rotulado',                    'descripcion' => 'Etiquetado/rotulado',               'activo' => true, 'extensiones' => ['pdf','jpg','png']],
            ['nombre' => 'Certificado de análisis',     'descripcion' => 'COA o equivalente',                'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Poder / Representación',      'descripcion' => 'Carta poder o representación',      'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Acta / Resolución',           'descripcion' => 'Acta o resolución administrativa',  'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Informe técnico',             'descripcion' => 'Informe emitido por el área',       'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Nota de subsanación',         'descripcion' => 'Respuesta a observaciones',         'activo' => true, 'extensiones' => ['pdf']],
            ['nombre' => 'Otros anexos',                'descripcion' => 'Anexos complementarios',            'activo' => true, 'extensiones' => ['pdf','jpg','png']],
        ];

        foreach ($docs as $d) {
            DocumentoTipo::updateOrCreate(['nombre' => $d['nombre']], $d);
        }
    }
}
