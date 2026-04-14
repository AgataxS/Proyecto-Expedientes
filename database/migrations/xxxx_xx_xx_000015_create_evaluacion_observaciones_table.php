<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluacion_observaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evaluacion_documento_id')->constrained('evaluacion_documentos')->cascadeOnDelete();

            $table->string('criterio', 120)->nullable();
            $table->text('descripcion');

            $table->string('estado', 20)->default('PENDIENTE');
            $table->text('respuesta')->nullable();

            $table->foreignId('creado_por')->constrained('users');
            $table->foreignId('subsanado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('subsanado_en')->nullable();

            $table->foreignId('cerrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cerrado_en')->nullable();

            $table->timestamps();

            $table->index('estado');
            $table->index(['evaluacion_documento_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluacion_observaciones');
    }
};
