<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('evidencia_seguimiento', function (Blueprint $table) {
            $table->id('id_evidencia_seguimiento');
            $table->string('nombre', 150);
            $table->text('ruta_archivo');
            $table->dateTime('fecha_carga');
            $table->unsignedBigInteger('id_usuario_carga');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_usuario_carga'], 'ix_evidencia_seguimiento_id_usuario_carga');
            $table->foreign(['id_usuario_carga'], 'evidencia_seguimiento_id_usuario_carga_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidencia_seguimiento');
    }
};
