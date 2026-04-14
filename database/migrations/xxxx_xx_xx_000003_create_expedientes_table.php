<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('CREATE SEQUENCE IF NOT EXISTS expedientes_numero_seq START 1;');
        }

        Schema::create('expedientes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('numero')->unique();
            $table->string('codigo', 30)->unique()->nullable();

            $table->foreignId('expediente_tipo_id')->constrained('expediente_tipos');
            $table->foreignId('estado_id')->constrained('expediente_estados');

            // Datos del producto
            $table->string('nombre_comercial', 200);
            $table->string('nombre_generico', 200);
            $table->string('concentracion', 100);
            $table->string('forma_farmaceutica', 150);
            $table->string('tipo_tramite', 20)->default('inscripcion');

            // Datos operativos
            $table->string('cliente', 200);
            $table->string('proveedor', 200);
            $table->string('solicitante', 160);
            $table->string('entidad', 160)->nullable();
            $table->date('fecha_ingreso');
            $table->string('referencia', 190)->nullable();
            $table->text('descripcion')->nullable();

            $table->foreignId('responsable_user_id')->nullable()->constrained('users');
            $table->timestamp('asignado_desde')->nullable();

            $table->string('validacion_estado', 20)->default('PENDIENTE');
            $table->timestamp('validado_en')->nullable();
            $table->foreignId('validado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->boolean('bloqueado')->default(false);
            $table->timestamp('bloqueado_en')->nullable();
            $table->foreignId('bloqueado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->timestamp('ultima_actividad_at')->nullable();

            $table->index(['estado_id', 'expediente_tipo_id']);
            $table->index('responsable_user_id');
            $table->index('solicitante');
            $table->index('cliente');
            $table->index('nombre_comercial');
            $table->index('codigo');
            $table->index('fecha_ingreso');
            $table->index('ultima_actividad_at');
            $table->index(['validacion_estado', 'bloqueado'], 'expedientes_validacion_bloqueo_idx');
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE expedientes ALTER COLUMN numero SET DEFAULT nextval('expedientes_numero_seq');");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expedientes');

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP SEQUENCE IF EXISTS expedientes_numero_seq;');
        }
    }
};
