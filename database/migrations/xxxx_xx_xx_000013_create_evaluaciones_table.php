<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('evaluador_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('estado', 20)->default('ABIERTA');
            $table->string('resultado_global', 20)->nullable();
            $table->text('comentario_general')->nullable();

            $table->timestamp('cerrado_en')->nullable();
            $table->timestamps();

            $table->index(['expediente_id', 'estado']);
            $table->index('evaluador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones');
    }
};
