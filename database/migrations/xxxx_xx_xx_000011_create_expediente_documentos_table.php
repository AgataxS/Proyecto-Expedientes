<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expediente_documentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('documento_tipo_id')->constrained('documento_tipos');

            $table->string('estado', 20)->default('PENDIENTE');
            $table->boolean('requerido')->default(false);

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();

            $table->unique(['expediente_id', 'documento_tipo_id']);
            $table->index(['expediente_id', 'estado']);
            $table->index('documento_tipo_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expediente_documentos');
    }
};
