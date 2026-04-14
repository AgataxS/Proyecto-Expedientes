<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expediente_historial_estados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expediente_id')->constrained('expedientes')->cascadeOnDelete();
            $table->foreignId('estado_id')->constrained('expediente_estados');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('comentario', 500)->nullable();
            $table->timestamps();

            $table->index(['expediente_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expediente_historial_estados');
    }
};
