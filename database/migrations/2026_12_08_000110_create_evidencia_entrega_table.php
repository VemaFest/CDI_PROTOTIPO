<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('evidencia_entrega', function (Blueprint $table) {
            $table->unsignedBigInteger('id_regalo')->primary();
            $table->text('ruta_foto');
            $table->dateTime('fecha_carga');
            $table->unsignedBigInteger('id_usuario_carga');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_usuario_carga'], 'ix_evidencia_entrega_id_usuario_carga');
            $table->foreign(['id_regalo'], 'evidencia_entrega_id_regalo_foreign')->references(['id_regalo'])->on('regalo')->restrictOnDelete();
            $table->foreign(['id_usuario_carga'], 'evidencia_entrega_id_usuario_carga_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidencia_entrega');
    }
};
