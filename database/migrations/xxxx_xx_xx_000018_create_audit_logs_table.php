<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('accion', 80);
            $table->string('entidad_type', 180)->nullable();
            $table->unsignedBigInteger('entidad_id')->nullable();

            $table->foreignId('expediente_id')->nullable()->constrained('expedientes')->nullOnDelete();

            $table->json('data')->nullable();

            $table->string('ip', 60)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->string('ruta', 255)->nullable();
            $table->string('metodo', 10)->nullable();

            $table->timestamps();

            $table->index(['actor_id']);
            $table->index(['created_at']);
            $table->index(['accion']);
            $table->index(['entidad_type', 'entidad_id']);
            $table->index(['expediente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
