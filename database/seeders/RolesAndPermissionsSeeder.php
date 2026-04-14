<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'sistema.acceder',
            'panel_admin.acceder',

            'usuarios.ver', 'usuarios.crear', 'usuarios.actualizar', 'usuarios.eliminar',
            'roles.ver', 'roles.crear', 'roles.actualizar', 'roles.eliminar',
            'permisos.ver', 'permisos.asignar',

            'catalogos.ver', 'catalogos.crear', 'catalogos.actualizar', 'catalogos.eliminar',

            'expedientes.ver', 'expedientes.crear', 'expedientes.actualizar', 'expedientes.eliminar',
            'expedientes.cambiar_estado', 'expedientes.asignar_responsable', 'expedientes.ver_historial',

            'documentos.ver', 'documentos.subir', 'documentos.versionar', 'documentos.descargar', 'documentos.eliminar',

            'evaluaciones.ver', 'evaluaciones.crear', 'evaluaciones.actualizar', 'evaluaciones.cerrar',

            'observaciones.ver', 'observaciones.crear', 'observaciones.actualizar', 'observaciones.cerrar',
            'subsanaciones.crear', 'subsanaciones.ver',

            'validaciones.ver', 'validaciones.aprobar', 'validaciones.rechazar', 'validaciones.revertir',

            'armados.ver', 'armados.generar_pdf', 'armados.descargar_pdf', 'armados.eliminar_pdf',

            'reportes.ver', 'reportes.exportar',

            'auditoria.ver',

            'analistas.ver', 'analistas.asignar', 'analistas.completar', 'analistas.revocar',

            'notificaciones.whatsapp.enviar',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        $admin     = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $operador  = Role::firstOrCreate(['name' => 'Operador', 'guard_name' => 'web']);
        $evaluador = Role::firstOrCreate(['name' => 'Evaluador', 'guard_name' => 'web']);
        $validador = Role::firstOrCreate(['name' => 'Validador', 'guard_name' => 'web']);
        $armador   = Role::firstOrCreate(['name' => 'Armador', 'guard_name' => 'web']);
        $auditor   = Role::firstOrCreate(['name' => 'Auditor', 'guard_name' => 'web']);

        $admin->syncPermissions(
            Permission::query()->where('guard_name', 'web')->pluck('name')->toArray()
        );

        $operador->syncPermissions([
            'sistema.acceder',

            'expedientes.ver', 'expedientes.crear', 'expedientes.actualizar',
            'expedientes.cambiar_estado', 'expedientes.ver_historial',

            'documentos.ver', 'documentos.subir', 'documentos.versionar', 'documentos.descargar',

            'observaciones.ver',
            'subsanaciones.crear', 'subsanaciones.ver',

            'analistas.ver', 'analistas.asignar', 'analistas.revocar',

            'reportes.ver',
            'notificaciones.whatsapp.enviar',
        ]);

        $evaluador->syncPermissions([
            'sistema.acceder',

            'expedientes.ver', 'expedientes.actualizar',
            'expedientes.cambiar_estado', 'expedientes.ver_historial',

            'documentos.ver', 'documentos.descargar',

            'evaluaciones.ver', 'evaluaciones.crear', 'evaluaciones.actualizar', 'evaluaciones.cerrar',

            'observaciones.ver', 'observaciones.crear', 'observaciones.actualizar', 'observaciones.cerrar',
            'subsanaciones.ver',

            'analistas.ver', 'analistas.asignar', 'analistas.completar',

            'reportes.ver',
            'notificaciones.whatsapp.enviar',
        ]);

        $validador->syncPermissions([
            'sistema.acceder',

            'expedientes.ver', 'expedientes.actualizar',
            'expedientes.cambiar_estado', 'expedientes.ver_historial',

            'documentos.ver', 'documentos.descargar',

            'evaluaciones.ver',
            'observaciones.ver',
            'subsanaciones.ver',

            'validaciones.ver', 'validaciones.aprobar', 'validaciones.rechazar',

            'reportes.ver',
            'notificaciones.whatsapp.enviar',
        ]);

        $armador->syncPermissions([
            'sistema.acceder',

            'expedientes.ver', 'expedientes.actualizar',
            'expedientes.ver_historial',

            'documentos.ver', 'documentos.descargar',

            'armados.ver', 'armados.generar_pdf', 'armados.descargar_pdf',

            'reportes.ver',
        ]);

        $auditor->syncPermissions([
            'sistema.acceder',

            'expedientes.ver', 'expedientes.ver_historial',
            'documentos.ver', 'documentos.descargar',
            'evaluaciones.ver',
            'observaciones.ver',
            'subsanaciones.ver',
            'armados.ver', 'armados.descargar_pdf',

            'reportes.ver',
            'auditoria.ver',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
