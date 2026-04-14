<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documento_versiones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('expediente_documento_id')->constrained('expediente_documentos')->cascadeOnDelete();

            $table->unsignedInteger('version')->default(1);

            $table->string('archivo_path', 500);
            $table->string('archivo_nombre', 255);
            $table->string('mime', 120)->nullable();
            $table->unsignedBigInteger('tamano')->default(0);
            $table->string('hash', 64)->nullable();

            $table->boolean('vigente')->default(true);
            $table->string('comentario', 500)->nullable();

            $table->foreignId('subido_por')->nullable()->constrained('users');

            $table->timestamps();

            $table->unique(['expediente_documento_id', 'version']);
            $table->index(['expediente_documento_id', 'vigente']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documento_versiones');
    }
};
