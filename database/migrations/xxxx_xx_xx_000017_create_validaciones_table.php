<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('validaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('validador_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('decision', 20);
            $table->text('comentario')->nullable();

            $table->boolean('revertida')->default(false);
            $table->timestamp('revertida_en')->nullable();
            $table->foreignId('revertida_por')->nullable()->constrained('users')->nullOnDelete();
            $table->string('revertida_motivo', 500)->nullable();

            $table->timestamps();

            $table->index(['expediente_id', 'decision']);
            $table->index(['expediente_id', 'revertida']);
            $table->index('validador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validaciones');
    }
};
