<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Expediente;
use App\Models\ExpedienteEstado;
use App\Models\ExpedienteHistorialEstado;
use App\Models\ExpedienteTipo;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpedienteFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(CatalogSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-test@test.com',
            'password' => 'Password123!',
        ]);
        $this->admin->assignRole('Admin');
    }

    public function test_can_create_expediente(): void
    {
        $tipo = ExpedienteTipo::where('activo', true)->first();

        $response = $this->actingAs($this->admin)->post(route('expedientes.store'), [
            'expediente_tipo_id' => $tipo->id,
            'nombre_comercial' => 'TestPharma',
            'nombre_generico' => 'Paracetamol',
            'concentracion' => '500 mg',
            'forma_farmaceutica' => 'Comprimido',
            'tipo_tramite' => 'inscripcion',
            'cliente' => 'Lab Test S.A.',
            'proveedor' => 'Fabricante Test',
            'solicitante' => 'Solicitante de Prueba',
            'entidad' => 'Entidad de Prueba',
            'fecha_ingreso' => now()->format('Y-m-d'),
            'referencia' => 'REF-TEST-001',
            'descripcion' => 'Expediente de prueba para test.',
            'responsable_user_id' => $this->admin->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('expedientes', [
            'nombre_comercial' => 'TestPharma',
            'cliente' => 'Lab Test S.A.',
            'solicitante' => 'Solicitante de Prueba',
        ]);
    }

    public function test_can_change_estado(): void
    {
        $expediente = $this->crearExpediente();
        $nuevoEstado = ExpedienteEstado::where('codigo', 'EN_REVISION')->first();

        $response = $this->actingAs($this->admin)->put(
            route('expedientes.estado', $expediente->id),
            [
                'estado_id' => $nuevoEstado->id,
                'comentario' => 'Cambio de estado desde test.',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $expediente->refresh();
        $this->assertEquals($nuevoEstado->id, $expediente->estado_id);

        // Verificar que se creó entrada en historial de estados
        $this->assertDatabaseHas('expediente_historial_estados', [
            'expediente_id' => $expediente->id,
            'estado_id' => $nuevoEstado->id,
            'comentario' => 'Cambio de estado desde test.',
        ]);
    }

    public function test_blocked_expediente_rejects_changes(): void
    {
        $expediente = $this->crearExpediente();

        // Bloquear el expediente
        $expediente->update([
            'bloqueado' => true,
            'bloqueado_en' => now(),
            'bloqueado_por' => $this->admin->id,
            'validacion_estado' => 'APROBADO',
        ]);

        $nuevoEstado = ExpedienteEstado::where('codigo', 'EN_REVISION')->first();

        // Intentar cambiar estado en expediente bloqueado
        $response = $this->actingAs($this->admin)->put(
            route('expedientes.estado', $expediente->id),
            [
                'estado_id' => $nuevoEstado->id,
                'comentario' => 'No debería funcionar.',
            ]
        );

        $response->assertStatus(403);

        // Intentar editar expediente bloqueado
        $response = $this->actingAs($this->admin)->get(
            route('expedientes.edit', $expediente->id)
        );

        $response->assertStatus(403);

        // Intentar actualizar expediente bloqueado
        $response = $this->actingAs($this->admin)->put(
            route('expedientes.update', $expediente->id),
            [
                'expediente_tipo_id' => $expediente->expediente_tipo_id,
                'nombre_comercial' => 'Otro Producto',
                'nombre_generico' => 'Otro Generico',
                'concentracion' => '200 mg',
                'forma_farmaceutica' => 'Capsula',
                'tipo_tramite' => 'inscripcion',
                'cliente' => 'Otro Cliente',
                'proveedor' => 'Otro Proveedor',
                'solicitante' => 'Nuevo nombre',
            ]
        );

        $response->assertStatus(403);
    }

    public function test_audit_log_created_on_actions(): void
    {
        $this->assertDatabaseCount('audit_logs', 0);

        $expediente = $this->crearExpediente();

        // La creación del expediente debería haber generado un audit log
        $this->assertDatabaseHas('audit_logs', [
            'accion' => 'expedientes.crear',
            'expediente_id' => $expediente->id,
            'actor_id' => $this->admin->id,
        ]);

        // Cambiar estado y verificar nuevo audit log
        $nuevoEstado = ExpedienteEstado::where('codigo', 'EN_REVISION')->first();

        $this->actingAs($this->admin)->put(
            route('expedientes.estado', $expediente->id),
            [
                'estado_id' => $nuevoEstado->id,
                'comentario' => 'Para verificar audit log.',
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'accion' => 'expedientes.cambiar_estado',
            'expediente_id' => $expediente->id,
            'actor_id' => $this->admin->id,
        ]);

        // Verificar que hay al menos 2 registros de audit
        $count = AuditLog::where('expediente_id', $expediente->id)->count();
        $this->assertGreaterThanOrEqual(2, $count);
    }

    /**
     * Helper para crear un expediente de prueba y retornarlo.
     */
    private function crearExpediente(): Expediente
    {
        $tipo = ExpedienteTipo::where('activo', true)->first();

        $this->actingAs($this->admin)->post(route('expedientes.store'), [
            'expediente_tipo_id' => $tipo->id,
            'nombre_comercial' => 'Producto Test',
            'nombre_generico' => 'Principio Activo Test',
            'concentracion' => '100 mg',
            'forma_farmaceutica' => 'Tableta',
            'tipo_tramite' => 'inscripcion',
            'cliente' => 'Cliente Test',
            'proveedor' => 'Proveedor Test',
            'solicitante' => 'Solicitante Test',
            'entidad' => 'Entidad Test',
            'fecha_ingreso' => now()->format('Y-m-d'),
            'responsable_user_id' => $this->admin->id,
        ]);

        return Expediente::latest('id')->first();
    }
}
