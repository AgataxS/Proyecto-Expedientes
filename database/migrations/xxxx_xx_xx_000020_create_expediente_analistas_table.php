<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expediente_analistas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('asignado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->string('modulo', 50)->default('DOCUMENTOS');
            $table->string('tarea', 255);
            $table->unsignedInteger('plazo_dias')->nullable();
            $table->timestamp('fecha_limite')->nullable();

            $table->string('estado', 20)->default('PENDIENTE');
            $table->timestamp('completado_en')->nullable();
            $table->text('comentario_completado')->nullable();

            $table->timestamps();

            $table->index(['expediente_id', 'estado']);
            $table->index(['user_id', 'estado']);
            $table->index(['expediente_id', 'modulo']);
            $table->index('fecha_limite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expediente_analistas');
    }
};
