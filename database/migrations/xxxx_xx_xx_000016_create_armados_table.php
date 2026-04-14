<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('armados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('generado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->string('estado', 20)->default('GENERADO');
            $table->string('archivo_path', 500);
            $table->string('archivo_nombre', 255);
            $table->unsignedBigInteger('tamano')->default(0);
            $table->string('hash', 64)->nullable();

            $table->timestamp('generado_en')->nullable();
            $table->timestamps();

            $table->index(['expediente_id', 'estado']);
            $table->index('generado_en');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armados');
    }
};
