<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluacion_documentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evaluacion_id')->constrained('evaluaciones')->cascadeOnDelete();
            $table->foreignId('expediente_documento_id')->constrained('expediente_documentos')->cascadeOnDelete();
            $table->foreignId('documento_version_id')->nullable()->constrained('documento_versiones')->nullOnDelete();

            $table->string('resultado', 20)->default('PENDIENTE');
            $table->string('comentario', 500)->nullable();

            $table->timestamps();

            $table->unique(['evaluacion_id', 'expediente_documento_id']);
            $table->index(['evaluacion_id', 'resultado']);
            $table->index('expediente_documento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluacion_documentos');
    }
};
